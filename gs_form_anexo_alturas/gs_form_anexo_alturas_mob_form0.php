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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("" . $_SESSION['nombre_p'] . ""); } else { echo strip_tags("" . $_SESSION['nombre_p'] . ""); } ?></TITLE>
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
<link rel="stylesheet" href="<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/select2/css/select2.min.css" type="text/css" />
<script type="text/javascript" src="<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/select2/js/select2.full.min.js"></script>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>scInput.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.scInput.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.scInput2.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.fieldSelection.js"></SCRIPT>
 <?php
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_btngrp.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_btngrp<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" media="screen" />
<?php
   include_once("../_lib/css/" . $this->Ini->str_schema_all . "_tab.php");
 }
?>
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>gs_form_anexo_alturas/gs_form_anexo_alturas_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("gs_form_anexo_alturas_mob_sajax_js.php");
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

include_once('gs_form_anexo_alturas_mob_jquery.php');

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
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['recarga'];
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
    $remove_border = '';
    $vertical_center = '';
?>
<body class="scFormPage" style="<?php echo $remove_margin . $str_iframe_body . $vertical_center; ?>">
<?php

if (isset($_SESSION['scriptcase']['gs_form_anexo_alturas']['error_buffer']) && '' != $_SESSION['scriptcase']['gs_form_anexo_alturas']['error_buffer'])
{
    echo $_SESSION['scriptcase']['gs_form_anexo_alturas']['error_buffer'];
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
 include_once("gs_form_anexo_alturas_mob_js0.php");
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
               action="gs_form_anexo_alturas_mob.php" 
               target="_self">
<input type="hidden" name="nmgp_url_saida" value="">
<?php
if ('novo' == $this->nmgp_opcao || 'incluir' == $this->nmgp_opcao)
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['insert_validation'] = md5(time() . rand(1, 99999));
?>
<input type="hidden" name="nmgp_ins_valid" value="<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['insert_validation']; ?>">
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
<input type="hidden" name="id_alturas" value="<?php  echo $this->form_encode_input($this->id_alturas) ?>">
<input type="hidden" name="_sc_force_mobile" id="sc-id-mobile-control" value="" />
<?php
$_SESSION['scriptcase']['error_span_title']['gs_form_anexo_alturas_mob'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['gs_form_anexo_alturas_mob'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['run_iframe'] != "R")
{
    $NM_btn = false;
      if ($this->nmgp_botoes['qsearch'] == "on" && $opcao_botoes != "novo")
      {
          $OPC_cmp = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['fast_search'][0] : "";
          $OPC_arg = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['fast_search'][1] : "";
          $OPC_dat = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['fast_search'][2] : "";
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
    if (($opcao_botoes == "novo") && (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && ($nm_apl_dependente != 1 || $this->nm_Start_new) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['run_iframe'] != "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = (($this->nm_flag_saida_novo == "S" || ($this->nm_Start_new && !$this->aba_iframe)) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-14", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['run_iframe'] == "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = ($this->nm_flag_saida_novo == "S" && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-15", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-16", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-17", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['empty_filter'] = true;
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
       <TD align="" valign="" class="scFormBlockFont">Antecedentes Personales</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ante_hta']))
    {
        $this->nm_new_label['ante_hta'] = "HTA";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ante_hta = $this->ante_hta;
   $sStyleHidden_ante_hta = '';
   if (isset($this->nmgp_cmp_hidden['ante_hta']) && $this->nmgp_cmp_hidden['ante_hta'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ante_hta']);
       $sStyleHidden_ante_hta = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ante_hta = 'display: none;';
   $sStyleReadInp_ante_hta = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ante_hta']) && $this->nmgp_cmp_readonly['ante_hta'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ante_hta']);
       $sStyleReadLab_ante_hta = '';
       $sStyleReadInp_ante_hta = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ante_hta']) && $this->nmgp_cmp_hidden['ante_hta'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ante_hta" value="<?php echo $this->form_encode_input($ante_hta) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ante_hta_line" id="hidden_field_data_ante_hta" style="<?php echo $sStyleHidden_ante_hta; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ante_hta_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ante_hta_label" style=""><span id="id_label_ante_hta"><?php echo $this->nm_new_label['ante_hta']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ante_hta"]) &&  $this->nmgp_cmp_readonly["ante_hta"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_hta']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_hta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_hta']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_hta'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_hta']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_hta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_hta']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_hta'] = array(); 
    }
   $nm_comando = "SELECT id_sino, seleccion  FROM gs_list_sino  ORDER BY id_sino";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_hta'][] = $rs->fields[0];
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
   $ante_hta_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->ante_hta_1))
          {
              foreach ($this->ante_hta_1 as $tmp_ante_hta)
              {
                  if (trim($tmp_ante_hta) === trim($cadaselect[1])) { $ante_hta_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->ante_hta) === trim($cadaselect[1])) { $ante_hta_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="ante_hta" value="<?php echo $this->form_encode_input($ante_hta) . "\">" . $ante_hta_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_ante_hta();
   $x = 0 ; 
   $ante_hta_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->ante_hta_1))
          {
              foreach ($this->ante_hta_1 as $tmp_ante_hta)
              {
                  if (trim($tmp_ante_hta) === trim($cadaselect[1])) { $ante_hta_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->ante_hta) === trim($cadaselect[1])) { $ante_hta_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_ante_hta\" class=\"css_ante_hta_line\" style=\"" .  $sStyleReadLab_ante_hta . "\">" . $this->form_format_readonly("ante_hta", $this->form_encode_input($ante_hta_look)) . "</span><span id=\"id_read_off_ante_hta\" class=\"css_read_off_ante_hta css_ante_hta_line\" style=\"" . $sStyleReadInp_ante_hta . "\">";
   echo "<div id=\"idAjaxRadio_ante_hta\" class=\"css_ante_hta_line\" style=\"display: inline-block\">\r\n";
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
          echo "  <td class=\"scFormDataFontOdd css_ante_hta_line\">\r\n";
          $tempOptionId = "id-opt-ante_hta-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"ante_hta\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-ante_hta sc-ui-radio-ante_hta\"";
          if (trim($this->ante_hta) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->ante_hta)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ante_hta_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ante_hta_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ante_hipoglicemia']))
    {
        $this->nm_new_label['ante_hipoglicemia'] = "Hipoglicemia";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ante_hipoglicemia = $this->ante_hipoglicemia;
   $sStyleHidden_ante_hipoglicemia = '';
   if (isset($this->nmgp_cmp_hidden['ante_hipoglicemia']) && $this->nmgp_cmp_hidden['ante_hipoglicemia'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ante_hipoglicemia']);
       $sStyleHidden_ante_hipoglicemia = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ante_hipoglicemia = 'display: none;';
   $sStyleReadInp_ante_hipoglicemia = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ante_hipoglicemia']) && $this->nmgp_cmp_readonly['ante_hipoglicemia'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ante_hipoglicemia']);
       $sStyleReadLab_ante_hipoglicemia = '';
       $sStyleReadInp_ante_hipoglicemia = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ante_hipoglicemia']) && $this->nmgp_cmp_hidden['ante_hipoglicemia'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ante_hipoglicemia" value="<?php echo $this->form_encode_input($ante_hipoglicemia) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ante_hipoglicemia_line" id="hidden_field_data_ante_hipoglicemia" style="<?php echo $sStyleHidden_ante_hipoglicemia; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ante_hipoglicemia_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ante_hipoglicemia_label" style=""><span id="id_label_ante_hipoglicemia"><?php echo $this->nm_new_label['ante_hipoglicemia']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ante_hipoglicemia"]) &&  $this->nmgp_cmp_readonly["ante_hipoglicemia"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_hipoglicemia']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_hipoglicemia'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_hipoglicemia']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_hipoglicemia'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_hipoglicemia']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_hipoglicemia'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_hipoglicemia']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_hipoglicemia'] = array(); 
    }
   $nm_comando = "SELECT id_sino, seleccion  FROM gs_list_sino  ORDER BY id_sino";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_hipoglicemia'][] = $rs->fields[0];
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
   $ante_hipoglicemia_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->ante_hipoglicemia_1))
          {
              foreach ($this->ante_hipoglicemia_1 as $tmp_ante_hipoglicemia)
              {
                  if (trim($tmp_ante_hipoglicemia) === trim($cadaselect[1])) { $ante_hipoglicemia_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->ante_hipoglicemia) === trim($cadaselect[1])) { $ante_hipoglicemia_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="ante_hipoglicemia" value="<?php echo $this->form_encode_input($ante_hipoglicemia) . "\">" . $ante_hipoglicemia_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_ante_hipoglicemia();
   $x = 0 ; 
   $ante_hipoglicemia_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->ante_hipoglicemia_1))
          {
              foreach ($this->ante_hipoglicemia_1 as $tmp_ante_hipoglicemia)
              {
                  if (trim($tmp_ante_hipoglicemia) === trim($cadaselect[1])) { $ante_hipoglicemia_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->ante_hipoglicemia) === trim($cadaselect[1])) { $ante_hipoglicemia_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_ante_hipoglicemia\" class=\"css_ante_hipoglicemia_line\" style=\"" .  $sStyleReadLab_ante_hipoglicemia . "\">" . $this->form_format_readonly("ante_hipoglicemia", $this->form_encode_input($ante_hipoglicemia_look)) . "</span><span id=\"id_read_off_ante_hipoglicemia\" class=\"css_read_off_ante_hipoglicemia css_ante_hipoglicemia_line\" style=\"" . $sStyleReadInp_ante_hipoglicemia . "\">";
   echo "<div id=\"idAjaxRadio_ante_hipoglicemia\" class=\"css_ante_hipoglicemia_line\" style=\"display: inline-block\">\r\n";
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
          echo "  <td class=\"scFormDataFontOdd css_ante_hipoglicemia_line\">\r\n";
          $tempOptionId = "id-opt-ante_hipoglicemia-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"ante_hipoglicemia\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-ante_hipoglicemia sc-ui-radio-ante_hipoglicemia\"";
          if (trim($this->ante_hipoglicemia) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->ante_hipoglicemia)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ante_hipoglicemia_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ante_hipoglicemia_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ante_dislipidemia']))
    {
        $this->nm_new_label['ante_dislipidemia'] = "Dislipidemia";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ante_dislipidemia = $this->ante_dislipidemia;
   $sStyleHidden_ante_dislipidemia = '';
   if (isset($this->nmgp_cmp_hidden['ante_dislipidemia']) && $this->nmgp_cmp_hidden['ante_dislipidemia'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ante_dislipidemia']);
       $sStyleHidden_ante_dislipidemia = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ante_dislipidemia = 'display: none;';
   $sStyleReadInp_ante_dislipidemia = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ante_dislipidemia']) && $this->nmgp_cmp_readonly['ante_dislipidemia'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ante_dislipidemia']);
       $sStyleReadLab_ante_dislipidemia = '';
       $sStyleReadInp_ante_dislipidemia = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ante_dislipidemia']) && $this->nmgp_cmp_hidden['ante_dislipidemia'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ante_dislipidemia" value="<?php echo $this->form_encode_input($ante_dislipidemia) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ante_dislipidemia_line" id="hidden_field_data_ante_dislipidemia" style="<?php echo $sStyleHidden_ante_dislipidemia; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ante_dislipidemia_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ante_dislipidemia_label" style=""><span id="id_label_ante_dislipidemia"><?php echo $this->nm_new_label['ante_dislipidemia']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ante_dislipidemia"]) &&  $this->nmgp_cmp_readonly["ante_dislipidemia"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_dislipidemia']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_dislipidemia'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_dislipidemia']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_dislipidemia'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_dislipidemia']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_dislipidemia'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_dislipidemia']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_dislipidemia'] = array(); 
    }
   $nm_comando = "SELECT id_sino, seleccion  FROM gs_list_sino  ORDER BY id_sino";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_dislipidemia'][] = $rs->fields[0];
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
   $ante_dislipidemia_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->ante_dislipidemia_1))
          {
              foreach ($this->ante_dislipidemia_1 as $tmp_ante_dislipidemia)
              {
                  if (trim($tmp_ante_dislipidemia) === trim($cadaselect[1])) { $ante_dislipidemia_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->ante_dislipidemia) === trim($cadaselect[1])) { $ante_dislipidemia_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="ante_dislipidemia" value="<?php echo $this->form_encode_input($ante_dislipidemia) . "\">" . $ante_dislipidemia_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_ante_dislipidemia();
   $x = 0 ; 
   $ante_dislipidemia_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->ante_dislipidemia_1))
          {
              foreach ($this->ante_dislipidemia_1 as $tmp_ante_dislipidemia)
              {
                  if (trim($tmp_ante_dislipidemia) === trim($cadaselect[1])) { $ante_dislipidemia_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->ante_dislipidemia) === trim($cadaselect[1])) { $ante_dislipidemia_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_ante_dislipidemia\" class=\"css_ante_dislipidemia_line\" style=\"" .  $sStyleReadLab_ante_dislipidemia . "\">" . $this->form_format_readonly("ante_dislipidemia", $this->form_encode_input($ante_dislipidemia_look)) . "</span><span id=\"id_read_off_ante_dislipidemia\" class=\"css_read_off_ante_dislipidemia css_ante_dislipidemia_line\" style=\"" . $sStyleReadInp_ante_dislipidemia . "\">";
   echo "<div id=\"idAjaxRadio_ante_dislipidemia\" class=\"css_ante_dislipidemia_line\" style=\"display: inline-block\">\r\n";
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
          echo "  <td class=\"scFormDataFontOdd css_ante_dislipidemia_line\">\r\n";
          $tempOptionId = "id-opt-ante_dislipidemia-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"ante_dislipidemia\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-ante_dislipidemia sc-ui-radio-ante_dislipidemia\"";
          if (trim($this->ante_dislipidemia) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->ante_dislipidemia)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ante_dislipidemia_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ante_dislipidemia_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ante_sconvulsivo']))
    {
        $this->nm_new_label['ante_sconvulsivo'] = "Sindrome Convulsivo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ante_sconvulsivo = $this->ante_sconvulsivo;
   $sStyleHidden_ante_sconvulsivo = '';
   if (isset($this->nmgp_cmp_hidden['ante_sconvulsivo']) && $this->nmgp_cmp_hidden['ante_sconvulsivo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ante_sconvulsivo']);
       $sStyleHidden_ante_sconvulsivo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ante_sconvulsivo = 'display: none;';
   $sStyleReadInp_ante_sconvulsivo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ante_sconvulsivo']) && $this->nmgp_cmp_readonly['ante_sconvulsivo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ante_sconvulsivo']);
       $sStyleReadLab_ante_sconvulsivo = '';
       $sStyleReadInp_ante_sconvulsivo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ante_sconvulsivo']) && $this->nmgp_cmp_hidden['ante_sconvulsivo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ante_sconvulsivo" value="<?php echo $this->form_encode_input($ante_sconvulsivo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ante_sconvulsivo_line" id="hidden_field_data_ante_sconvulsivo" style="<?php echo $sStyleHidden_ante_sconvulsivo; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ante_sconvulsivo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ante_sconvulsivo_label" style=""><span id="id_label_ante_sconvulsivo"><?php echo $this->nm_new_label['ante_sconvulsivo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ante_sconvulsivo"]) &&  $this->nmgp_cmp_readonly["ante_sconvulsivo"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_sconvulsivo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_sconvulsivo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_sconvulsivo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_sconvulsivo'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_sconvulsivo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_sconvulsivo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_sconvulsivo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_sconvulsivo'] = array(); 
    }
   $nm_comando = "SELECT id_sino, seleccion  FROM gs_list_sino  ORDER BY id_sino";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_sconvulsivo'][] = $rs->fields[0];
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
   $ante_sconvulsivo_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->ante_sconvulsivo_1))
          {
              foreach ($this->ante_sconvulsivo_1 as $tmp_ante_sconvulsivo)
              {
                  if (trim($tmp_ante_sconvulsivo) === trim($cadaselect[1])) { $ante_sconvulsivo_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->ante_sconvulsivo) === trim($cadaselect[1])) { $ante_sconvulsivo_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="ante_sconvulsivo" value="<?php echo $this->form_encode_input($ante_sconvulsivo) . "\">" . $ante_sconvulsivo_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_ante_sconvulsivo();
   $x = 0 ; 
   $ante_sconvulsivo_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->ante_sconvulsivo_1))
          {
              foreach ($this->ante_sconvulsivo_1 as $tmp_ante_sconvulsivo)
              {
                  if (trim($tmp_ante_sconvulsivo) === trim($cadaselect[1])) { $ante_sconvulsivo_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->ante_sconvulsivo) === trim($cadaselect[1])) { $ante_sconvulsivo_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_ante_sconvulsivo\" class=\"css_ante_sconvulsivo_line\" style=\"" .  $sStyleReadLab_ante_sconvulsivo . "\">" . $this->form_format_readonly("ante_sconvulsivo", $this->form_encode_input($ante_sconvulsivo_look)) . "</span><span id=\"id_read_off_ante_sconvulsivo\" class=\"css_read_off_ante_sconvulsivo css_ante_sconvulsivo_line\" style=\"" . $sStyleReadInp_ante_sconvulsivo . "\">";
   echo "<div id=\"idAjaxRadio_ante_sconvulsivo\" class=\"css_ante_sconvulsivo_line\" style=\"display: inline-block\">\r\n";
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
          echo "  <td class=\"scFormDataFontOdd css_ante_sconvulsivo_line\">\r\n";
          $tempOptionId = "id-opt-ante_sconvulsivo-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"ante_sconvulsivo\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-ante_sconvulsivo sc-ui-radio-ante_sconvulsivo\"";
          if (trim($this->ante_sconvulsivo) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->ante_sconvulsivo)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ante_sconvulsivo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ante_sconvulsivo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ante_svertiginoso']))
    {
        $this->nm_new_label['ante_svertiginoso'] = "Sindrome Vertiginoso";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ante_svertiginoso = $this->ante_svertiginoso;
   $sStyleHidden_ante_svertiginoso = '';
   if (isset($this->nmgp_cmp_hidden['ante_svertiginoso']) && $this->nmgp_cmp_hidden['ante_svertiginoso'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ante_svertiginoso']);
       $sStyleHidden_ante_svertiginoso = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ante_svertiginoso = 'display: none;';
   $sStyleReadInp_ante_svertiginoso = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ante_svertiginoso']) && $this->nmgp_cmp_readonly['ante_svertiginoso'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ante_svertiginoso']);
       $sStyleReadLab_ante_svertiginoso = '';
       $sStyleReadInp_ante_svertiginoso = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ante_svertiginoso']) && $this->nmgp_cmp_hidden['ante_svertiginoso'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ante_svertiginoso" value="<?php echo $this->form_encode_input($ante_svertiginoso) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ante_svertiginoso_line" id="hidden_field_data_ante_svertiginoso" style="<?php echo $sStyleHidden_ante_svertiginoso; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ante_svertiginoso_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ante_svertiginoso_label" style=""><span id="id_label_ante_svertiginoso"><?php echo $this->nm_new_label['ante_svertiginoso']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ante_svertiginoso"]) &&  $this->nmgp_cmp_readonly["ante_svertiginoso"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_svertiginoso']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_svertiginoso'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_svertiginoso']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_svertiginoso'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_svertiginoso']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_svertiginoso'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_svertiginoso']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_svertiginoso'] = array(); 
    }
   $nm_comando = "SELECT id_sino, seleccion  FROM gs_list_sino  ORDER BY id_sino";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_svertiginoso'][] = $rs->fields[0];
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
   $ante_svertiginoso_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->ante_svertiginoso_1))
          {
              foreach ($this->ante_svertiginoso_1 as $tmp_ante_svertiginoso)
              {
                  if (trim($tmp_ante_svertiginoso) === trim($cadaselect[1])) { $ante_svertiginoso_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->ante_svertiginoso) === trim($cadaselect[1])) { $ante_svertiginoso_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="ante_svertiginoso" value="<?php echo $this->form_encode_input($ante_svertiginoso) . "\">" . $ante_svertiginoso_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_ante_svertiginoso();
   $x = 0 ; 
   $ante_svertiginoso_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->ante_svertiginoso_1))
          {
              foreach ($this->ante_svertiginoso_1 as $tmp_ante_svertiginoso)
              {
                  if (trim($tmp_ante_svertiginoso) === trim($cadaselect[1])) { $ante_svertiginoso_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->ante_svertiginoso) === trim($cadaselect[1])) { $ante_svertiginoso_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_ante_svertiginoso\" class=\"css_ante_svertiginoso_line\" style=\"" .  $sStyleReadLab_ante_svertiginoso . "\">" . $this->form_format_readonly("ante_svertiginoso", $this->form_encode_input($ante_svertiginoso_look)) . "</span><span id=\"id_read_off_ante_svertiginoso\" class=\"css_read_off_ante_svertiginoso css_ante_svertiginoso_line\" style=\"" . $sStyleReadInp_ante_svertiginoso . "\">";
   echo "<div id=\"idAjaxRadio_ante_svertiginoso\" class=\"css_ante_svertiginoso_line\" style=\"display: inline-block\">\r\n";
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
          echo "  <td class=\"scFormDataFontOdd css_ante_svertiginoso_line\">\r\n";
          $tempOptionId = "id-opt-ante_svertiginoso-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"ante_svertiginoso\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-ante_svertiginoso sc-ui-radio-ante_svertiginoso\"";
          if (trim($this->ante_svertiginoso) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->ante_svertiginoso)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ante_svertiginoso_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ante_svertiginoso_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ante_defvision']))
    {
        $this->nm_new_label['ante_defvision'] = "Defectos de Visión";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ante_defvision = $this->ante_defvision;
   $sStyleHidden_ante_defvision = '';
   if (isset($this->nmgp_cmp_hidden['ante_defvision']) && $this->nmgp_cmp_hidden['ante_defvision'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ante_defvision']);
       $sStyleHidden_ante_defvision = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ante_defvision = 'display: none;';
   $sStyleReadInp_ante_defvision = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ante_defvision']) && $this->nmgp_cmp_readonly['ante_defvision'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ante_defvision']);
       $sStyleReadLab_ante_defvision = '';
       $sStyleReadInp_ante_defvision = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ante_defvision']) && $this->nmgp_cmp_hidden['ante_defvision'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ante_defvision" value="<?php echo $this->form_encode_input($ante_defvision) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ante_defvision_line" id="hidden_field_data_ante_defvision" style="<?php echo $sStyleHidden_ante_defvision; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ante_defvision_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ante_defvision_label" style=""><span id="id_label_ante_defvision"><?php echo $this->nm_new_label['ante_defvision']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ante_defvision"]) &&  $this->nmgp_cmp_readonly["ante_defvision"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_defvision']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_defvision'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_defvision']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_defvision'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_defvision']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_defvision'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_defvision']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_defvision'] = array(); 
    }
   $nm_comando = "SELECT id_sino, seleccion  FROM gs_list_sino  ORDER BY id_sino";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_defvision'][] = $rs->fields[0];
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
   $ante_defvision_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->ante_defvision_1))
          {
              foreach ($this->ante_defvision_1 as $tmp_ante_defvision)
              {
                  if (trim($tmp_ante_defvision) === trim($cadaselect[1])) { $ante_defvision_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->ante_defvision) === trim($cadaselect[1])) { $ante_defvision_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="ante_defvision" value="<?php echo $this->form_encode_input($ante_defvision) . "\">" . $ante_defvision_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_ante_defvision();
   $x = 0 ; 
   $ante_defvision_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->ante_defvision_1))
          {
              foreach ($this->ante_defvision_1 as $tmp_ante_defvision)
              {
                  if (trim($tmp_ante_defvision) === trim($cadaselect[1])) { $ante_defvision_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->ante_defvision) === trim($cadaselect[1])) { $ante_defvision_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_ante_defvision\" class=\"css_ante_defvision_line\" style=\"" .  $sStyleReadLab_ante_defvision . "\">" . $this->form_format_readonly("ante_defvision", $this->form_encode_input($ante_defvision_look)) . "</span><span id=\"id_read_off_ante_defvision\" class=\"css_read_off_ante_defvision css_ante_defvision_line\" style=\"" . $sStyleReadInp_ante_defvision . "\">";
   echo "<div id=\"idAjaxRadio_ante_defvision\" class=\"css_ante_defvision_line\" style=\"display: inline-block\">\r\n";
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
          echo "  <td class=\"scFormDataFontOdd css_ante_defvision_line\">\r\n";
          $tempOptionId = "id-opt-ante_defvision-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"ante_defvision\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-ante_defvision sc-ui-radio-ante_defvision\"";
          if (trim($this->ante_defvision) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->ante_defvision)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ante_defvision_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ante_defvision_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ante_defauditiva']))
    {
        $this->nm_new_label['ante_defauditiva'] = "Ante Defauditiva";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ante_defauditiva = $this->ante_defauditiva;
   $sStyleHidden_ante_defauditiva = '';
   if (isset($this->nmgp_cmp_hidden['ante_defauditiva']) && $this->nmgp_cmp_hidden['ante_defauditiva'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ante_defauditiva']);
       $sStyleHidden_ante_defauditiva = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ante_defauditiva = 'display: none;';
   $sStyleReadInp_ante_defauditiva = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ante_defauditiva']) && $this->nmgp_cmp_readonly['ante_defauditiva'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ante_defauditiva']);
       $sStyleReadLab_ante_defauditiva = '';
       $sStyleReadInp_ante_defauditiva = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ante_defauditiva']) && $this->nmgp_cmp_hidden['ante_defauditiva'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ante_defauditiva" value="<?php echo $this->form_encode_input($ante_defauditiva) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ante_defauditiva_line" id="hidden_field_data_ante_defauditiva" style="<?php echo $sStyleHidden_ante_defauditiva; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ante_defauditiva_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ante_defauditiva_label" style=""><span id="id_label_ante_defauditiva"><?php echo $this->nm_new_label['ante_defauditiva']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ante_defauditiva"]) &&  $this->nmgp_cmp_readonly["ante_defauditiva"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_defauditiva']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_defauditiva'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_defauditiva']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_defauditiva'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_defauditiva']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_defauditiva'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_defauditiva']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_defauditiva'] = array(); 
    }
   $nm_comando = "SELECT id_sino, seleccion  FROM gs_list_sino  ORDER BY id_sino";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_defauditiva'][] = $rs->fields[0];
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
   $ante_defauditiva_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->ante_defauditiva_1))
          {
              foreach ($this->ante_defauditiva_1 as $tmp_ante_defauditiva)
              {
                  if (trim($tmp_ante_defauditiva) === trim($cadaselect[1])) { $ante_defauditiva_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->ante_defauditiva) === trim($cadaselect[1])) { $ante_defauditiva_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="ante_defauditiva" value="<?php echo $this->form_encode_input($ante_defauditiva) . "\">" . $ante_defauditiva_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_ante_defauditiva();
   $x = 0 ; 
   $ante_defauditiva_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->ante_defauditiva_1))
          {
              foreach ($this->ante_defauditiva_1 as $tmp_ante_defauditiva)
              {
                  if (trim($tmp_ante_defauditiva) === trim($cadaselect[1])) { $ante_defauditiva_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->ante_defauditiva) === trim($cadaselect[1])) { $ante_defauditiva_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_ante_defauditiva\" class=\"css_ante_defauditiva_line\" style=\"" .  $sStyleReadLab_ante_defauditiva . "\">" . $this->form_format_readonly("ante_defauditiva", $this->form_encode_input($ante_defauditiva_look)) . "</span><span id=\"id_read_off_ante_defauditiva\" class=\"css_read_off_ante_defauditiva css_ante_defauditiva_line\" style=\"" . $sStyleReadInp_ante_defauditiva . "\">";
   echo "<div id=\"idAjaxRadio_ante_defauditiva\" class=\"css_ante_defauditiva_line\" style=\"display: inline-block\">\r\n";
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
          echo "  <td class=\"scFormDataFontOdd css_ante_defauditiva_line\">\r\n";
          $tempOptionId = "id-opt-ante_defauditiva-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"ante_defauditiva\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-ante_defauditiva sc-ui-radio-ante_defauditiva\"";
          if (trim($this->ante_defauditiva) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->ante_defauditiva)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ante_defauditiva_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ante_defauditiva_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ante_fobialturas']))
    {
        $this->nm_new_label['ante_fobialturas'] = "Fobia a las Alturas";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ante_fobialturas = $this->ante_fobialturas;
   $sStyleHidden_ante_fobialturas = '';
   if (isset($this->nmgp_cmp_hidden['ante_fobialturas']) && $this->nmgp_cmp_hidden['ante_fobialturas'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ante_fobialturas']);
       $sStyleHidden_ante_fobialturas = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ante_fobialturas = 'display: none;';
   $sStyleReadInp_ante_fobialturas = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ante_fobialturas']) && $this->nmgp_cmp_readonly['ante_fobialturas'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ante_fobialturas']);
       $sStyleReadLab_ante_fobialturas = '';
       $sStyleReadInp_ante_fobialturas = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ante_fobialturas']) && $this->nmgp_cmp_hidden['ante_fobialturas'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ante_fobialturas" value="<?php echo $this->form_encode_input($ante_fobialturas) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ante_fobialturas_line" id="hidden_field_data_ante_fobialturas" style="<?php echo $sStyleHidden_ante_fobialturas; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ante_fobialturas_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ante_fobialturas_label" style=""><span id="id_label_ante_fobialturas"><?php echo $this->nm_new_label['ante_fobialturas']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ante_fobialturas"]) &&  $this->nmgp_cmp_readonly["ante_fobialturas"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_fobialturas']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_fobialturas'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_fobialturas']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_fobialturas'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_fobialturas']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_fobialturas'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_fobialturas']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_fobialturas'] = array(); 
    }
   $nm_comando = "SELECT id_sino, seleccion  FROM gs_list_sino  ORDER BY id_sino";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_fobialturas'][] = $rs->fields[0];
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
   $ante_fobialturas_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->ante_fobialturas_1))
          {
              foreach ($this->ante_fobialturas_1 as $tmp_ante_fobialturas)
              {
                  if (trim($tmp_ante_fobialturas) === trim($cadaselect[1])) { $ante_fobialturas_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->ante_fobialturas) === trim($cadaselect[1])) { $ante_fobialturas_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="ante_fobialturas" value="<?php echo $this->form_encode_input($ante_fobialturas) . "\">" . $ante_fobialturas_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_ante_fobialturas();
   $x = 0 ; 
   $ante_fobialturas_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->ante_fobialturas_1))
          {
              foreach ($this->ante_fobialturas_1 as $tmp_ante_fobialturas)
              {
                  if (trim($tmp_ante_fobialturas) === trim($cadaselect[1])) { $ante_fobialturas_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->ante_fobialturas) === trim($cadaselect[1])) { $ante_fobialturas_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_ante_fobialturas\" class=\"css_ante_fobialturas_line\" style=\"" .  $sStyleReadLab_ante_fobialturas . "\">" . $this->form_format_readonly("ante_fobialturas", $this->form_encode_input($ante_fobialturas_look)) . "</span><span id=\"id_read_off_ante_fobialturas\" class=\"css_read_off_ante_fobialturas css_ante_fobialturas_line\" style=\"" . $sStyleReadInp_ante_fobialturas . "\">";
   echo "<div id=\"idAjaxRadio_ante_fobialturas\" class=\"css_ante_fobialturas_line\" style=\"display: inline-block\">\r\n";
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
          echo "  <td class=\"scFormDataFontOdd css_ante_fobialturas_line\">\r\n";
          $tempOptionId = "id-opt-ante_fobialturas-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"ante_fobialturas\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-ante_fobialturas sc-ui-radio-ante_fobialturas\"";
          if (trim($this->ante_fobialturas) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->ante_fobialturas)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ante_fobialturas_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ante_fobialturas_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ante_psiquiatricos']))
    {
        $this->nm_new_label['ante_psiquiatricos'] = "Antecedentes Psiquiátricos";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ante_psiquiatricos = $this->ante_psiquiatricos;
   $sStyleHidden_ante_psiquiatricos = '';
   if (isset($this->nmgp_cmp_hidden['ante_psiquiatricos']) && $this->nmgp_cmp_hidden['ante_psiquiatricos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ante_psiquiatricos']);
       $sStyleHidden_ante_psiquiatricos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ante_psiquiatricos = 'display: none;';
   $sStyleReadInp_ante_psiquiatricos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ante_psiquiatricos']) && $this->nmgp_cmp_readonly['ante_psiquiatricos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ante_psiquiatricos']);
       $sStyleReadLab_ante_psiquiatricos = '';
       $sStyleReadInp_ante_psiquiatricos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ante_psiquiatricos']) && $this->nmgp_cmp_hidden['ante_psiquiatricos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ante_psiquiatricos" value="<?php echo $this->form_encode_input($ante_psiquiatricos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ante_psiquiatricos_line" id="hidden_field_data_ante_psiquiatricos" style="<?php echo $sStyleHidden_ante_psiquiatricos; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ante_psiquiatricos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ante_psiquiatricos_label" style=""><span id="id_label_ante_psiquiatricos"><?php echo $this->nm_new_label['ante_psiquiatricos']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ante_psiquiatricos"]) &&  $this->nmgp_cmp_readonly["ante_psiquiatricos"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_psiquiatricos']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_psiquiatricos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_psiquiatricos']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_psiquiatricos'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_psiquiatricos']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_psiquiatricos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_psiquiatricos']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_psiquiatricos'] = array(); 
    }
   $nm_comando = "SELECT id_sino, seleccion  FROM gs_list_sino  ORDER BY id_sino";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_ante_psiquiatricos'][] = $rs->fields[0];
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
   $ante_psiquiatricos_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->ante_psiquiatricos_1))
          {
              foreach ($this->ante_psiquiatricos_1 as $tmp_ante_psiquiatricos)
              {
                  if (trim($tmp_ante_psiquiatricos) === trim($cadaselect[1])) { $ante_psiquiatricos_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->ante_psiquiatricos) === trim($cadaselect[1])) { $ante_psiquiatricos_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="ante_psiquiatricos" value="<?php echo $this->form_encode_input($ante_psiquiatricos) . "\">" . $ante_psiquiatricos_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_ante_psiquiatricos();
   $x = 0 ; 
   $ante_psiquiatricos_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->ante_psiquiatricos_1))
          {
              foreach ($this->ante_psiquiatricos_1 as $tmp_ante_psiquiatricos)
              {
                  if (trim($tmp_ante_psiquiatricos) === trim($cadaselect[1])) { $ante_psiquiatricos_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->ante_psiquiatricos) === trim($cadaselect[1])) { $ante_psiquiatricos_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_ante_psiquiatricos\" class=\"css_ante_psiquiatricos_line\" style=\"" .  $sStyleReadLab_ante_psiquiatricos . "\">" . $this->form_format_readonly("ante_psiquiatricos", $this->form_encode_input($ante_psiquiatricos_look)) . "</span><span id=\"id_read_off_ante_psiquiatricos\" class=\"css_read_off_ante_psiquiatricos css_ante_psiquiatricos_line\" style=\"" . $sStyleReadInp_ante_psiquiatricos . "\">";
   echo "<div id=\"idAjaxRadio_ante_psiquiatricos\" class=\"css_ante_psiquiatricos_line\" style=\"display: inline-block\">\r\n";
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
          echo "  <td class=\"scFormDataFontOdd css_ante_psiquiatricos_line\">\r\n";
          $tempOptionId = "id-opt-ante_psiquiatricos-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"ante_psiquiatricos\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-ante_psiquiatricos sc-ui-radio-ante_psiquiatricos\"";
          if (trim($this->ante_psiquiatricos) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->ante_psiquiatricos)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ante_psiquiatricos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ante_psiquiatricos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_ante_psiquiatricos_dumb = ('' == $sStyleHidden_ante_psiquiatricos) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_ante_psiquiatricos_dumb" style="<?php echo $sStyleHidden_ante_psiquiatricos_dumb; ?>"></TD>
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
    if (!isset($this->nm_new_label['ante_otros']))
    {
        $this->nm_new_label['ante_otros'] = "Otros";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ante_otros = $this->ante_otros;
   $sStyleHidden_ante_otros = '';
   if (isset($this->nmgp_cmp_hidden['ante_otros']) && $this->nmgp_cmp_hidden['ante_otros'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ante_otros']);
       $sStyleHidden_ante_otros = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ante_otros = 'display: none;';
   $sStyleReadInp_ante_otros = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ante_otros']) && $this->nmgp_cmp_readonly['ante_otros'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ante_otros']);
       $sStyleReadLab_ante_otros = '';
       $sStyleReadInp_ante_otros = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ante_otros']) && $this->nmgp_cmp_hidden['ante_otros'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ante_otros" value="<?php echo $this->form_encode_input($ante_otros) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ante_otros_line" id="hidden_field_data_ante_otros" style="<?php echo $sStyleHidden_ante_otros; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ante_otros_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ante_otros_label" style=""><span id="id_label_ante_otros"><?php echo $this->nm_new_label['ante_otros']; ?></span></span><br>
<?php
$ante_otros_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($ante_otros));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ante_otros"]) &&  $this->nmgp_cmp_readonly["ante_otros"] == "on") { 

 ?>
<input type="hidden" name="ante_otros" value="<?php echo $this->form_encode_input($ante_otros) . "\">" . $ante_otros_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_ante_otros" class="sc-ui-readonly-ante_otros css_ante_otros_line" style="<?php echo $sStyleReadLab_ante_otros; ?>"><?php echo $this->form_format_readonly("ante_otros", $this->form_encode_input($ante_otros_val)); ?></span><span id="id_read_off_ante_otros" class="css_read_off_ante_otros<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_ante_otros; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_ante_otros_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="ante_otros" id="id_sc_field_ante_otros" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $ante_otros; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ante_otros_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ante_otros_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_ante_otros_dumb = ('' == $sStyleHidden_ante_otros) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_ante_otros_dumb" style="<?php echo $sStyleHidden_ante_otros_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont">Resultados Exámenes Complementarios</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['exa_osteomuscular']))
    {
        $this->nm_new_label['exa_osteomuscular'] = "Examen Osteomuscular";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $exa_osteomuscular = $this->exa_osteomuscular;
   $sStyleHidden_exa_osteomuscular = '';
   if (isset($this->nmgp_cmp_hidden['exa_osteomuscular']) && $this->nmgp_cmp_hidden['exa_osteomuscular'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['exa_osteomuscular']);
       $sStyleHidden_exa_osteomuscular = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_exa_osteomuscular = 'display: none;';
   $sStyleReadInp_exa_osteomuscular = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['exa_osteomuscular']) && $this->nmgp_cmp_readonly['exa_osteomuscular'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['exa_osteomuscular']);
       $sStyleReadLab_exa_osteomuscular = '';
       $sStyleReadInp_exa_osteomuscular = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['exa_osteomuscular']) && $this->nmgp_cmp_hidden['exa_osteomuscular'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="exa_osteomuscular" value="<?php echo $this->form_encode_input($exa_osteomuscular) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_exa_osteomuscular_line" id="hidden_field_data_exa_osteomuscular" style="<?php echo $sStyleHidden_exa_osteomuscular; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_exa_osteomuscular_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_exa_osteomuscular_label" style=""><span id="id_label_exa_osteomuscular"><?php echo $this->nm_new_label['exa_osteomuscular']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["exa_osteomuscular"]) &&  $this->nmgp_cmp_readonly["exa_osteomuscular"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_exa_osteomuscular']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_exa_osteomuscular'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_exa_osteomuscular']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_exa_osteomuscular'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_exa_osteomuscular']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_exa_osteomuscular'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_exa_osteomuscular']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_exa_osteomuscular'] = array(); 
    }
   $nm_comando = "SELECT id_normalidad, estado  FROM gs_list_normalidad  ORDER BY id_normalidad";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_exa_osteomuscular'][] = $rs->fields[0];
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
   $exa_osteomuscular_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->exa_osteomuscular_1))
          {
              foreach ($this->exa_osteomuscular_1 as $tmp_exa_osteomuscular)
              {
                  if (trim($tmp_exa_osteomuscular) === trim($cadaselect[1])) { $exa_osteomuscular_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->exa_osteomuscular) === trim($cadaselect[1])) { $exa_osteomuscular_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="exa_osteomuscular" value="<?php echo $this->form_encode_input($exa_osteomuscular) . "\">" . $exa_osteomuscular_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_exa_osteomuscular();
   $x = 0 ; 
   $exa_osteomuscular_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->exa_osteomuscular_1))
          {
              foreach ($this->exa_osteomuscular_1 as $tmp_exa_osteomuscular)
              {
                  if (trim($tmp_exa_osteomuscular) === trim($cadaselect[1])) { $exa_osteomuscular_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->exa_osteomuscular) === trim($cadaselect[1])) { $exa_osteomuscular_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_exa_osteomuscular\" class=\"css_exa_osteomuscular_line\" style=\"" .  $sStyleReadLab_exa_osteomuscular . "\">" . $this->form_format_readonly("exa_osteomuscular", $this->form_encode_input($exa_osteomuscular_look)) . "</span><span id=\"id_read_off_exa_osteomuscular\" class=\"css_read_off_exa_osteomuscular css_exa_osteomuscular_line\" style=\"" . $sStyleReadInp_exa_osteomuscular . "\">";
   echo "<div id=\"idAjaxRadio_exa_osteomuscular\" class=\"css_exa_osteomuscular_line\" style=\"display: inline-block\">\r\n";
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
          echo "  <td class=\"scFormDataFontOdd css_exa_osteomuscular_line\">\r\n";
          $tempOptionId = "id-opt-exa_osteomuscular-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"exa_osteomuscular\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-exa_osteomuscular sc-ui-radio-exa_osteomuscular\"";
          if (trim($this->exa_osteomuscular) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->exa_osteomuscular)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_exa_osteomuscular_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_exa_osteomuscular_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['exa_vestibular']))
    {
        $this->nm_new_label['exa_vestibular'] = "Examen Vestibular";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $exa_vestibular = $this->exa_vestibular;
   $sStyleHidden_exa_vestibular = '';
   if (isset($this->nmgp_cmp_hidden['exa_vestibular']) && $this->nmgp_cmp_hidden['exa_vestibular'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['exa_vestibular']);
       $sStyleHidden_exa_vestibular = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_exa_vestibular = 'display: none;';
   $sStyleReadInp_exa_vestibular = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['exa_vestibular']) && $this->nmgp_cmp_readonly['exa_vestibular'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['exa_vestibular']);
       $sStyleReadLab_exa_vestibular = '';
       $sStyleReadInp_exa_vestibular = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['exa_vestibular']) && $this->nmgp_cmp_hidden['exa_vestibular'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="exa_vestibular" value="<?php echo $this->form_encode_input($exa_vestibular) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_exa_vestibular_line" id="hidden_field_data_exa_vestibular" style="<?php echo $sStyleHidden_exa_vestibular; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_exa_vestibular_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_exa_vestibular_label" style=""><span id="id_label_exa_vestibular"><?php echo $this->nm_new_label['exa_vestibular']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["exa_vestibular"]) &&  $this->nmgp_cmp_readonly["exa_vestibular"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_exa_vestibular']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_exa_vestibular'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_exa_vestibular']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_exa_vestibular'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_exa_vestibular']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_exa_vestibular'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_exa_vestibular']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_exa_vestibular'] = array(); 
    }
   $nm_comando = "SELECT id_normalidad, estado  FROM gs_list_normalidad  ORDER BY id_normalidad";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_exa_vestibular'][] = $rs->fields[0];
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
   $exa_vestibular_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->exa_vestibular_1))
          {
              foreach ($this->exa_vestibular_1 as $tmp_exa_vestibular)
              {
                  if (trim($tmp_exa_vestibular) === trim($cadaselect[1])) { $exa_vestibular_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->exa_vestibular) === trim($cadaselect[1])) { $exa_vestibular_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="exa_vestibular" value="<?php echo $this->form_encode_input($exa_vestibular) . "\">" . $exa_vestibular_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_exa_vestibular();
   $x = 0 ; 
   $exa_vestibular_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->exa_vestibular_1))
          {
              foreach ($this->exa_vestibular_1 as $tmp_exa_vestibular)
              {
                  if (trim($tmp_exa_vestibular) === trim($cadaselect[1])) { $exa_vestibular_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->exa_vestibular) === trim($cadaselect[1])) { $exa_vestibular_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_exa_vestibular\" class=\"css_exa_vestibular_line\" style=\"" .  $sStyleReadLab_exa_vestibular . "\">" . $this->form_format_readonly("exa_vestibular", $this->form_encode_input($exa_vestibular_look)) . "</span><span id=\"id_read_off_exa_vestibular\" class=\"css_read_off_exa_vestibular css_exa_vestibular_line\" style=\"" . $sStyleReadInp_exa_vestibular . "\">";
   echo "<div id=\"idAjaxRadio_exa_vestibular\" class=\"css_exa_vestibular_line\" style=\"display: inline-block\">\r\n";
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
          echo "  <td class=\"scFormDataFontOdd css_exa_vestibular_line\">\r\n";
          $tempOptionId = "id-opt-exa_vestibular-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"exa_vestibular\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-exa_vestibular sc-ui-radio-exa_vestibular\"";
          if (trim($this->exa_vestibular) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->exa_vestibular)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_exa_vestibular_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_exa_vestibular_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['exa_complementarios']))
    {
        $this->nm_new_label['exa_complementarios'] = "Exámenes Complementarios";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $exa_complementarios = $this->exa_complementarios;
   $sStyleHidden_exa_complementarios = '';
   if (isset($this->nmgp_cmp_hidden['exa_complementarios']) && $this->nmgp_cmp_hidden['exa_complementarios'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['exa_complementarios']);
       $sStyleHidden_exa_complementarios = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_exa_complementarios = 'display: none;';
   $sStyleReadInp_exa_complementarios = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['exa_complementarios']) && $this->nmgp_cmp_readonly['exa_complementarios'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['exa_complementarios']);
       $sStyleReadLab_exa_complementarios = '';
       $sStyleReadInp_exa_complementarios = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['exa_complementarios']) && $this->nmgp_cmp_hidden['exa_complementarios'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="exa_complementarios" value="<?php echo $this->form_encode_input($exa_complementarios) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_exa_complementarios_line" id="hidden_field_data_exa_complementarios" style="<?php echo $sStyleHidden_exa_complementarios; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_exa_complementarios_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_exa_complementarios_label" style=""><span id="id_label_exa_complementarios"><?php echo $this->nm_new_label['exa_complementarios']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["exa_complementarios"]) &&  $this->nmgp_cmp_readonly["exa_complementarios"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_exa_complementarios']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_exa_complementarios'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_exa_complementarios']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_exa_complementarios'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_exa_complementarios']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_exa_complementarios'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_exa_complementarios']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_exa_complementarios'] = array(); 
    }
   $nm_comando = "SELECT id_normalidad, estado  FROM gs_list_normalidad  ORDER BY id_normalidad";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_exa_complementarios'][] = $rs->fields[0];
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
   $exa_complementarios_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->exa_complementarios_1))
          {
              foreach ($this->exa_complementarios_1 as $tmp_exa_complementarios)
              {
                  if (trim($tmp_exa_complementarios) === trim($cadaselect[1])) { $exa_complementarios_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->exa_complementarios) === trim($cadaselect[1])) { $exa_complementarios_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="exa_complementarios" value="<?php echo $this->form_encode_input($exa_complementarios) . "\">" . $exa_complementarios_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_exa_complementarios();
   $x = 0 ; 
   $exa_complementarios_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->exa_complementarios_1))
          {
              foreach ($this->exa_complementarios_1 as $tmp_exa_complementarios)
              {
                  if (trim($tmp_exa_complementarios) === trim($cadaselect[1])) { $exa_complementarios_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->exa_complementarios) === trim($cadaselect[1])) { $exa_complementarios_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_exa_complementarios\" class=\"css_exa_complementarios_line\" style=\"" .  $sStyleReadLab_exa_complementarios . "\">" . $this->form_format_readonly("exa_complementarios", $this->form_encode_input($exa_complementarios_look)) . "</span><span id=\"id_read_off_exa_complementarios\" class=\"css_read_off_exa_complementarios css_exa_complementarios_line\" style=\"" . $sStyleReadInp_exa_complementarios . "\">";
   echo "<div id=\"idAjaxRadio_exa_complementarios\" class=\"css_exa_complementarios_line\" style=\"display: inline-block\">\r\n";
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
          echo "  <td class=\"scFormDataFontOdd css_exa_complementarios_line\">\r\n";
          $tempOptionId = "id-opt-exa_complementarios-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"exa_complementarios\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-exa_complementarios sc-ui-radio-exa_complementarios\"";
          if (trim($this->exa_complementarios) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->exa_complementarios)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_exa_complementarios_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_exa_complementarios_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['exa_paraclinicos']))
    {
        $this->nm_new_label['exa_paraclinicos'] = "Exámenes Paraclinicos";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $exa_paraclinicos = $this->exa_paraclinicos;
   $sStyleHidden_exa_paraclinicos = '';
   if (isset($this->nmgp_cmp_hidden['exa_paraclinicos']) && $this->nmgp_cmp_hidden['exa_paraclinicos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['exa_paraclinicos']);
       $sStyleHidden_exa_paraclinicos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_exa_paraclinicos = 'display: none;';
   $sStyleReadInp_exa_paraclinicos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['exa_paraclinicos']) && $this->nmgp_cmp_readonly['exa_paraclinicos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['exa_paraclinicos']);
       $sStyleReadLab_exa_paraclinicos = '';
       $sStyleReadInp_exa_paraclinicos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['exa_paraclinicos']) && $this->nmgp_cmp_hidden['exa_paraclinicos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="exa_paraclinicos" value="<?php echo $this->form_encode_input($exa_paraclinicos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_exa_paraclinicos_line" id="hidden_field_data_exa_paraclinicos" style="<?php echo $sStyleHidden_exa_paraclinicos; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_exa_paraclinicos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_exa_paraclinicos_label" style=""><span id="id_label_exa_paraclinicos"><?php echo $this->nm_new_label['exa_paraclinicos']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["exa_paraclinicos"]) &&  $this->nmgp_cmp_readonly["exa_paraclinicos"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_exa_paraclinicos']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_exa_paraclinicos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_exa_paraclinicos']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_exa_paraclinicos'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_exa_paraclinicos']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_exa_paraclinicos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_exa_paraclinicos']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_exa_paraclinicos'] = array(); 
    }
   $nm_comando = "SELECT id_normalidad, estado  FROM gs_list_normalidad  ORDER BY id_normalidad";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_exa_paraclinicos'][] = $rs->fields[0];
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
   $exa_paraclinicos_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->exa_paraclinicos_1))
          {
              foreach ($this->exa_paraclinicos_1 as $tmp_exa_paraclinicos)
              {
                  if (trim($tmp_exa_paraclinicos) === trim($cadaselect[1])) { $exa_paraclinicos_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->exa_paraclinicos) === trim($cadaselect[1])) { $exa_paraclinicos_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="exa_paraclinicos" value="<?php echo $this->form_encode_input($exa_paraclinicos) . "\">" . $exa_paraclinicos_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_exa_paraclinicos();
   $x = 0 ; 
   $exa_paraclinicos_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->exa_paraclinicos_1))
          {
              foreach ($this->exa_paraclinicos_1 as $tmp_exa_paraclinicos)
              {
                  if (trim($tmp_exa_paraclinicos) === trim($cadaselect[1])) { $exa_paraclinicos_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->exa_paraclinicos) === trim($cadaselect[1])) { $exa_paraclinicos_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_exa_paraclinicos\" class=\"css_exa_paraclinicos_line\" style=\"" .  $sStyleReadLab_exa_paraclinicos . "\">" . $this->form_format_readonly("exa_paraclinicos", $this->form_encode_input($exa_paraclinicos_look)) . "</span><span id=\"id_read_off_exa_paraclinicos\" class=\"css_read_off_exa_paraclinicos css_exa_paraclinicos_line\" style=\"" . $sStyleReadInp_exa_paraclinicos . "\">";
   echo "<div id=\"idAjaxRadio_exa_paraclinicos\" class=\"css_exa_paraclinicos_line\" style=\"display: inline-block\">\r\n";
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
          echo "  <td class=\"scFormDataFontOdd css_exa_paraclinicos_line\">\r\n";
          $tempOptionId = "id-opt-exa_paraclinicos-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"exa_paraclinicos\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-exa_paraclinicos sc-ui-radio-exa_paraclinicos\"";
          if (trim($this->exa_paraclinicos) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->exa_paraclinicos)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_exa_paraclinicos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_exa_paraclinicos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_exa_paraclinicos_dumb = ('' == $sStyleHidden_exa_paraclinicos) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_exa_paraclinicos_dumb" style="<?php echo $sStyleHidden_exa_paraclinicos_dumb; ?>"></TD>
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
    if (!isset($this->nm_new_label['exa_otros']))
    {
        $this->nm_new_label['exa_otros'] = "Otros";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $exa_otros = $this->exa_otros;
   $sStyleHidden_exa_otros = '';
   if (isset($this->nmgp_cmp_hidden['exa_otros']) && $this->nmgp_cmp_hidden['exa_otros'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['exa_otros']);
       $sStyleHidden_exa_otros = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_exa_otros = 'display: none;';
   $sStyleReadInp_exa_otros = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['exa_otros']) && $this->nmgp_cmp_readonly['exa_otros'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['exa_otros']);
       $sStyleReadLab_exa_otros = '';
       $sStyleReadInp_exa_otros = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['exa_otros']) && $this->nmgp_cmp_hidden['exa_otros'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="exa_otros" value="<?php echo $this->form_encode_input($exa_otros) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_exa_otros_line" id="hidden_field_data_exa_otros" style="<?php echo $sStyleHidden_exa_otros; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_exa_otros_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_exa_otros_label" style=""><span id="id_label_exa_otros"><?php echo $this->nm_new_label['exa_otros']; ?></span></span><br>
<?php
$exa_otros_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($exa_otros));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["exa_otros"]) &&  $this->nmgp_cmp_readonly["exa_otros"] == "on") { 

 ?>
<input type="hidden" name="exa_otros" value="<?php echo $this->form_encode_input($exa_otros) . "\">" . $exa_otros_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_exa_otros" class="sc-ui-readonly-exa_otros css_exa_otros_line" style="<?php echo $sStyleReadLab_exa_otros; ?>"><?php echo $this->form_format_readonly("exa_otros", $this->form_encode_input($exa_otros_val)); ?></span><span id="id_read_off_exa_otros" class="css_read_off_exa_otros<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_exa_otros; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_exa_otros_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="exa_otros" id="id_sc_field_exa_otros" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $exa_otros; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_exa_otros_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_exa_otros_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_exa_otros_dumb = ('' == $sStyleHidden_exa_otros) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_exa_otros_dumb" style="<?php echo $sStyleHidden_exa_otros_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont">Concepto de Aptitud Física</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['concepto_aptitud']))
    {
        $this->nm_new_label['concepto_aptitud'] = "Concepto  de Aptitud Psicofísica";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $concepto_aptitud = $this->concepto_aptitud;
   $sStyleHidden_concepto_aptitud = '';
   if (isset($this->nmgp_cmp_hidden['concepto_aptitud']) && $this->nmgp_cmp_hidden['concepto_aptitud'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['concepto_aptitud']);
       $sStyleHidden_concepto_aptitud = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_concepto_aptitud = 'display: none;';
   $sStyleReadInp_concepto_aptitud = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['concepto_aptitud']) && $this->nmgp_cmp_readonly['concepto_aptitud'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['concepto_aptitud']);
       $sStyleReadLab_concepto_aptitud = '';
       $sStyleReadInp_concepto_aptitud = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['concepto_aptitud']) && $this->nmgp_cmp_hidden['concepto_aptitud'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="concepto_aptitud" value="<?php echo $this->form_encode_input($concepto_aptitud) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_concepto_aptitud_line" id="hidden_field_data_concepto_aptitud" style="<?php echo $sStyleHidden_concepto_aptitud; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_concepto_aptitud_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["concepto_aptitud"]) &&  $this->nmgp_cmp_readonly["concepto_aptitud"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_concepto_aptitud']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_concepto_aptitud'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_concepto_aptitud']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_concepto_aptitud'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_concepto_aptitud']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_concepto_aptitud'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_concepto_aptitud']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_concepto_aptitud'] = array(); 
    }
   $nm_comando = "SELECT id_concepto, concepto  FROM gs_list_concepto_alturas  ORDER BY id_concepto";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['Lookup_concepto_aptitud'][] = $rs->fields[0];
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
   $concepto_aptitud_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->concepto_aptitud_1))
          {
              foreach ($this->concepto_aptitud_1 as $tmp_concepto_aptitud)
              {
                  if (trim($tmp_concepto_aptitud) === trim($cadaselect[1])) { $concepto_aptitud_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->concepto_aptitud) === trim($cadaselect[1])) { $concepto_aptitud_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="concepto_aptitud" value="<?php echo $this->form_encode_input($concepto_aptitud) . "\">" . $concepto_aptitud_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_concepto_aptitud();
   $x = 0 ; 
   $concepto_aptitud_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->concepto_aptitud_1))
          {
              foreach ($this->concepto_aptitud_1 as $tmp_concepto_aptitud)
              {
                  if (trim($tmp_concepto_aptitud) === trim($cadaselect[1])) { $concepto_aptitud_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->concepto_aptitud) === trim($cadaselect[1])) { $concepto_aptitud_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_concepto_aptitud\" class=\"css_concepto_aptitud_line\" style=\"" .  $sStyleReadLab_concepto_aptitud . "\">" . $this->form_format_readonly("concepto_aptitud", $this->form_encode_input($concepto_aptitud_look)) . "</span><span id=\"id_read_off_concepto_aptitud\" class=\"css_read_off_concepto_aptitud css_concepto_aptitud_line\" style=\"" . $sStyleReadInp_concepto_aptitud . "\">";
   echo "<div id=\"idAjaxRadio_concepto_aptitud\" class=\"css_concepto_aptitud_line\" style=\"display: inline-block\">\r\n";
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
          echo "  <td class=\"scFormDataFontOdd css_concepto_aptitud_line\">\r\n";
          $tempOptionId = "id-opt-concepto_aptitud-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"concepto_aptitud\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-concepto_aptitud sc-ui-radio-concepto_aptitud\"";
          if (trim($this->concepto_aptitud) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->concepto_aptitud)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_concepto_aptitud_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_concepto_aptitud_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_concepto_aptitud_dumb = ('' == $sStyleHidden_concepto_aptitud) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_concepto_aptitud_dumb" style="<?php echo $sStyleHidden_concepto_aptitud_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont">Restricciones Médico Ocupacionales</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['restricciones']))
    {
        $this->nm_new_label['restricciones'] = "Restricciones Médico Ocupacionales";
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

    <TD class="scFormDataOdd css_restricciones_line" id="hidden_field_data_restricciones" style="<?php echo $sStyleHidden_restricciones; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_restricciones_line" style="vertical-align: top;padding: 0px">
<?php
$restricciones_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($restricciones));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["restricciones"]) &&  $this->nmgp_cmp_readonly["restricciones"] == "on") { 

 ?>
<input type="hidden" name="restricciones" value="<?php echo $this->form_encode_input($restricciones) . "\">" . $restricciones_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_restricciones" class="sc-ui-readonly-restricciones css_restricciones_line" style="<?php echo $sStyleReadLab_restricciones; ?>"><?php echo $this->form_format_readonly("restricciones", $this->form_encode_input($restricciones_val)); ?></span><span id="id_read_off_restricciones" class="css_read_off_restricciones<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_restricciones; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_restricciones_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="restricciones" id="id_sc_field_restricciones" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $restricciones; ?>
</textarea>
</span><?php } ?>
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
   <a name="bloco_6"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_6"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_6" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">Recomendaciones / Observaciones Generales</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['recomendaciones']))
    {
        $this->nm_new_label['recomendaciones'] = "Recomendaciones";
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
<tr><td>
<?php
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['run_iframe'] != "R")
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['run_iframe'] != "R")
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
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['run_iframe'] != "F") { if ('parcial' == $this->form_paginacao) {?><script>summary_atualiza(<?php echo ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['reg_start'] + 1). ", " . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['reg_qtd'] . ", " . ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['total'] + 1)?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['run_iframe'] != "F") { if ('total' == $this->form_paginacao) {?><script>summary_atualiza(1, <?php echo $this->sc_max_reg . ", " . $this->sc_max_reg?>);</script><?php }} ?>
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
  $nm_sc_blocos_da_pag = array(0,1,2,3,4,5,6);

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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("gs_form_anexo_alturas_mob");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("gs_form_anexo_alturas_mob");
 parent.scAjaxDetailHeight("gs_form_anexo_alturas_mob", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("gs_form_anexo_alturas_mob", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("gs_form_anexo_alturas_mob", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['sc_modal'])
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
$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_anexo_alturas_mob']['buttonStatus'] = $this->nmgp_botoes;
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
