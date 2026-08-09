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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>gs_form_osteomuscular/gs_form_osteomuscular_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("gs_form_osteomuscular_mob_sajax_js.php");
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

include_once('gs_form_osteomuscular_mob_jquery.php');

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
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['recarga'];
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
    $remove_border = '';
    $vertical_center = '';
?>
<body class="scFormPage" style="<?php echo $remove_margin . $str_iframe_body . $vertical_center; ?>">
<?php

if (isset($_SESSION['scriptcase']['gs_form_osteomuscular']['error_buffer']) && '' != $_SESSION['scriptcase']['gs_form_osteomuscular']['error_buffer'])
{
    echo $_SESSION['scriptcase']['gs_form_osteomuscular']['error_buffer'];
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
 include_once("gs_form_osteomuscular_mob_js0.php");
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
               action="gs_form_osteomuscular_mob.php" 
               target="_self">
<input type="hidden" name="nmgp_url_saida" value="">
<?php
if ('novo' == $this->nmgp_opcao || 'incluir' == $this->nmgp_opcao)
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['insert_validation'] = md5(time() . rand(1, 99999));
?>
<input type="hidden" name="nmgp_ins_valid" value="<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['insert_validation']; ?>">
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
<input type="hidden" name="id_osteomuscular" value="<?php  echo $this->form_encode_input($this->id_osteomuscular) ?>">
<input type="hidden" name="_sc_force_mobile" id="sc-id-mobile-control" value="" />
<?php
$_SESSION['scriptcase']['error_span_title']['gs_form_osteomuscular_mob'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['gs_form_osteomuscular_mob'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['run_iframe'] != "R")
{
    $NM_btn = false;
      if ($this->nmgp_botoes['qsearch'] == "on" && $opcao_botoes != "novo")
      {
          $OPC_cmp = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['fast_search'][0] : "";
          $OPC_arg = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['fast_search'][1] : "";
          $OPC_dat = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['fast_search'][2] : "";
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
<?php echo nmButtonOutput($this->arr_buttons, "bnovo", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_new_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-9", "", "group_2");?>
  </div>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!$this->Embutida_call || $this->sc_evento == "novo" || $this->sc_evento == "insert" || $this->sc_evento == "incluir")) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on") ? '' : 'display: none;';
?>
         <div class="scBtnGrpText scBtnGrpClick"  style="<?php echo $sCondStyle; ?>" id="gbl_sc_b_ins_t">
<?php echo nmButtonOutput($this->arr_buttons, "bincluir", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_ins_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-10", "", "group_2");?>
  </div>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!$this->Embutida_call || $this->sc_evento == "novo" || $this->sc_evento == "insert" || $this->sc_evento == "incluir")) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on" && $this->nmgp_botoes['cancel'] == "on") && ($this->nm_flag_saida_novo != "S" || $this->nmgp_botoes['exit'] != "on") ? '' : 'display: none;';
?>
         <div class="scBtnGrpText scBtnGrpClick"  style="<?php echo $sCondStyle; ?>" id="gbl_sc_b_sai_t">
<?php echo nmButtonOutput($this->arr_buttons, "bcancelar", "scBtnFn_sys_format_cnl()", "scBtnFn_sys_format_cnl()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-11", "", "group_2");?>
  </div>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['update'] == "on") ? '' : 'display: none;';
?>
         <div class="scBtnGrpText scBtnGrpClick"  style="<?php echo $sCondStyle; ?>" id="gbl_sc_b_upd_t">
<?php echo nmButtonOutput($this->arr_buttons, "balterar", "scBtnFn_sys_format_alt()", "scBtnFn_sys_format_alt()", "sc_b_upd_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-12", "", "group_2");?>
  </div>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['delete'] == "on") ? '' : 'display: none;';
?>
         <div class="scBtnGrpText scBtnGrpClick"  style="<?php echo $sCondStyle; ?>" id="gbl_sc_b_del_t">
<?php echo nmButtonOutput($this->arr_buttons, "bexcluir", "scBtnFn_sys_format_exc()", "scBtnFn_sys_format_exc()", "sc_b_del_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-13", "", "group_2");?>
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
<?php echo nmButtonOutput($this->arr_buttons, "bcopy", "scBtnFn_sys_format_copy()", "scBtnFn_sys_format_copy()", "sc_b_clone_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-15", "", "group_2");?>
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
    if (($opcao_botoes == "novo") && (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && ($nm_apl_dependente != 1 || $this->nm_Start_new) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['run_iframe'] != "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = (($this->nm_flag_saida_novo == "S" || ($this->nm_Start_new && !$this->aba_iframe)) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-16", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['run_iframe'] == "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = ($this->nm_flag_saida_novo == "S" && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-17", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-18", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-19", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-20", "", "");?>
 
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['empty_filter'] = true;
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
       <TD align="" valign="" class="scFormBlockFont">ANTECEDENTES DE EXPOSICIÓN A FACTORES DE RIESGO EN EMPRESAS ANTERIORES</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['antecedentes_osteo']))
   {
       $this->nm_new_label['antecedentes_osteo'] = "";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $antecedentes_osteo = $this->antecedentes_osteo;
   $sStyleHidden_antecedentes_osteo = '';
   if (isset($this->nmgp_cmp_hidden['antecedentes_osteo']) && $this->nmgp_cmp_hidden['antecedentes_osteo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['antecedentes_osteo']);
       $sStyleHidden_antecedentes_osteo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_antecedentes_osteo = 'display: none;';
   $sStyleReadInp_antecedentes_osteo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['antecedentes_osteo']) && $this->nmgp_cmp_readonly['antecedentes_osteo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['antecedentes_osteo']);
       $sStyleReadLab_antecedentes_osteo = '';
       $sStyleReadInp_antecedentes_osteo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['antecedentes_osteo']) && $this->nmgp_cmp_hidden['antecedentes_osteo'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="antecedentes_osteo" value="<?php echo $this->form_encode_input($this->antecedentes_osteo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->antecedentes_osteo_1 = explode(";", trim($this->antecedentes_osteo));
  } 
  else
  {
      if (empty($this->antecedentes_osteo))
      {
          $this->antecedentes_osteo_1 = array(); 
      } 
      else
      {
          $this->antecedentes_osteo_1 = $this->antecedentes_osteo; 
          $this->antecedentes_osteo= ""; 
          foreach ($this->antecedentes_osteo_1 as $cada_antecedentes_osteo)
          {
             if (!empty($this->antecedentes_osteo))
             {
                 $this->antecedentes_osteo.= ";"; 
             } 
             $this->antecedentes_osteo.= $cada_antecedentes_osteo; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_antecedentes_osteo_line" id="hidden_field_data_antecedentes_osteo" style="<?php echo $sStyleHidden_antecedentes_osteo; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_antecedentes_osteo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_antecedentes_osteo_label" style=""><span id="id_label_antecedentes_osteo"><?php echo $this->nm_new_label['antecedentes_osteo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["antecedentes_osteo"]) &&  $this->nmgp_cmp_readonly["antecedentes_osteo"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_antecedentes_osteo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_antecedentes_osteo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_antecedentes_osteo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_antecedentes_osteo'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_antecedentes_osteo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_antecedentes_osteo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_antecedentes_osteo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_antecedentes_osteo'] = array(); 
    }
   $antecedentes_osteo_val_str = "''";
   if (!empty($this->antecedentes_osteo))
   {
       if (is_array($this->antecedentes_osteo))
       {
           $Tmp_array = $this->antecedentes_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_osteo);
       }
       $antecedentes_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_osteo_val_str)
          {
             $antecedentes_osteo_val_str .= ", ";
          }
          $antecedentes_osteo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_carga_val_str = "''";
   if (!empty($this->antecedentes_carga))
   {
       if (is_array($this->antecedentes_carga))
       {
           $Tmp_array = $this->antecedentes_carga;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_carga);
       }
       $antecedentes_carga_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_carga_val_str)
          {
             $antecedentes_carga_val_str .= ", ";
          }
          $antecedentes_carga_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $sintomas_val_str = "''";
   if (!empty($this->sintomas))
   {
       if (is_array($this->sintomas))
       {
           $Tmp_array = $this->sintomas;
       }
       else
       {
           $Tmp_array = explode(";", $this->sintomas);
       }
       $sintomas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sintomas_val_str)
          {
             $sintomas_val_str .= ", ";
          }
          $sintomas_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_antecedentes, antecedente  FROM gs_list_antecedentes  ORDER BY id_antecedentes ASC";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_antecedentes_osteo'][] = $rs->fields[0];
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
   $antecedentes_osteo_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->antecedentes_osteo_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  $antecedentes_osteo_look .= $cadaselect[0] . "&nbsp;";
                  break;
              }
          }
          $x++; 
   }

?>
<input type="hidden" name="antecedentes_osteo" value="<?php echo $this->form_encode_input($antecedentes_osteo) . "\">" . $antecedentes_osteo_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_antecedentes_osteo();
   $x = 0 ; 
   $antecedentes_osteo_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->antecedentes_osteo_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  $antecedentes_osteo_look .= $cadaselect[0] . "<br>";
                  break;
              }
          }
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_antecedentes_osteo\" class=\"css_antecedentes_osteo_line\" style=\"" .  $sStyleReadLab_antecedentes_osteo . "\">" . $this->form_format_readonly("antecedentes_osteo", $this->form_encode_input($antecedentes_osteo_look)) . "</span><span id=\"id_read_off_antecedentes_osteo\" class=\"css_read_off_antecedentes_osteo css_antecedentes_osteo_line\" style=\"" . $sStyleReadInp_antecedentes_osteo . "\">";
   echo "<div id=\"idAjaxCheckbox_antecedentes_osteo\" class=\"css_antecedentes_osteo_line\" style=\"display: inline-block\">\r\n";
   $y = 0 ; 
   echo "<table cellspacing=0 cellpadding=0 border=0>\r\n";
   echo " <tr>\r\n";
   unset($cadacheck); 
   while (!empty($todo[$x])) 
   {
          $cadacheck = explode("?#?", $todo[$x]) ; 
          if ($y == 5)
          {
              echo " </tr>\r\n";
              echo " <tr>\r\n";
              $y = 0;
          }
          echo "  <td class=\"scFormDataFontOdd  css_antecedentes_osteo_line\">\r\n";
          $tempOptionId = "id-opt-antecedentes_osteo-" . $x;
          echo "      <input type=checkbox id=\"" . $tempOptionId . "\" class=\"sc-ui-checkbox-antecedentes_osteo sc-ui-checkbox-antecedentes_osteo\" name=\"antecedentes_osteo[]\" value=\"$cadacheck[1]\"" ; 
          foreach ($this->antecedentes_osteo_1 as $Dados)
          {
              if ($Dados === $cadacheck[1])
              {
                  echo " checked" ; 
                  break;
              }
          }
          if (strtoupper($cadacheck[2]) == "S") 
          {
              if (empty($this->antecedentes_osteo)) 
              {
                  echo " checked" ; 
              } 
          } 
          echo "  onClick=\"\" >" ; 
          echo "<label for=\"" . $tempOptionId . "\">" . $cadacheck[0] . "</label>";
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_antecedentes_osteo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_antecedentes_osteo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['antecedentes_carga']))
   {
       $this->nm_new_label['antecedentes_carga'] = "Manipulación de Cargas";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $antecedentes_carga = $this->antecedentes_carga;
   $sStyleHidden_antecedentes_carga = '';
   if (isset($this->nmgp_cmp_hidden['antecedentes_carga']) && $this->nmgp_cmp_hidden['antecedentes_carga'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['antecedentes_carga']);
       $sStyleHidden_antecedentes_carga = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_antecedentes_carga = 'display: none;';
   $sStyleReadInp_antecedentes_carga = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['antecedentes_carga']) && $this->nmgp_cmp_readonly['antecedentes_carga'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['antecedentes_carga']);
       $sStyleReadLab_antecedentes_carga = '';
       $sStyleReadInp_antecedentes_carga = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['antecedentes_carga']) && $this->nmgp_cmp_hidden['antecedentes_carga'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="antecedentes_carga" value="<?php echo $this->form_encode_input($this->antecedentes_carga) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->antecedentes_carga_1 = explode(";", trim($this->antecedentes_carga));
  } 
  else
  {
      if (empty($this->antecedentes_carga))
      {
          $this->antecedentes_carga_1 = array(); 
      } 
      else
      {
          $this->antecedentes_carga_1 = $this->antecedentes_carga; 
          $this->antecedentes_carga= ""; 
          foreach ($this->antecedentes_carga_1 as $cada_antecedentes_carga)
          {
             if (!empty($this->antecedentes_carga))
             {
                 $this->antecedentes_carga.= ";"; 
             } 
             $this->antecedentes_carga.= $cada_antecedentes_carga; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_antecedentes_carga_line" id="hidden_field_data_antecedentes_carga" style="<?php echo $sStyleHidden_antecedentes_carga; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_antecedentes_carga_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_antecedentes_carga_label" style=""><span id="id_label_antecedentes_carga"><?php echo $this->nm_new_label['antecedentes_carga']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["antecedentes_carga"]) &&  $this->nmgp_cmp_readonly["antecedentes_carga"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_antecedentes_carga']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_antecedentes_carga'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_antecedentes_carga']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_antecedentes_carga'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_antecedentes_carga']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_antecedentes_carga'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_antecedentes_carga']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_antecedentes_carga'] = array(); 
    }
   $antecedentes_osteo_val_str = "''";
   if (!empty($this->antecedentes_osteo))
   {
       if (is_array($this->antecedentes_osteo))
       {
           $Tmp_array = $this->antecedentes_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_osteo);
       }
       $antecedentes_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_osteo_val_str)
          {
             $antecedentes_osteo_val_str .= ", ";
          }
          $antecedentes_osteo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_carga_val_str = "''";
   if (!empty($this->antecedentes_carga))
   {
       if (is_array($this->antecedentes_carga))
       {
           $Tmp_array = $this->antecedentes_carga;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_carga);
       }
       $antecedentes_carga_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_carga_val_str)
          {
             $antecedentes_carga_val_str .= ", ";
          }
          $antecedentes_carga_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $sintomas_val_str = "''";
   if (!empty($this->sintomas))
   {
       if (is_array($this->sintomas))
       {
           $Tmp_array = $this->sintomas;
       }
       else
       {
           $Tmp_array = explode(";", $this->sintomas);
       }
       $sintomas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sintomas_val_str)
          {
             $sintomas_val_str .= ", ";
          }
          $sintomas_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_manejo, manejo  FROM gs_list_manejo_carga  ORDER BY id_manejo ASC";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_antecedentes_carga'][] = $rs->fields[0];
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
   $antecedentes_carga_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->antecedentes_carga_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  $antecedentes_carga_look .= $cadaselect[0] . "&nbsp;";
                  break;
              }
          }
          $x++; 
   }

?>
<input type="hidden" name="antecedentes_carga" value="<?php echo $this->form_encode_input($antecedentes_carga) . "\">" . $antecedentes_carga_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_antecedentes_carga();
   $x = 0 ; 
   $antecedentes_carga_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->antecedentes_carga_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  $antecedentes_carga_look .= $cadaselect[0] . "<br>";
                  break;
              }
          }
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_antecedentes_carga\" class=\"css_antecedentes_carga_line\" style=\"" .  $sStyleReadLab_antecedentes_carga . "\">" . $this->form_format_readonly("antecedentes_carga", $this->form_encode_input($antecedentes_carga_look)) . "</span><span id=\"id_read_off_antecedentes_carga\" class=\"css_read_off_antecedentes_carga css_antecedentes_carga_line\" style=\"" . $sStyleReadInp_antecedentes_carga . "\">";
   echo "<div id=\"idAjaxCheckbox_antecedentes_carga\" class=\"css_antecedentes_carga_line\" style=\"display: inline-block\">\r\n";
   $y = 0 ; 
   echo "<table cellspacing=0 cellpadding=0 border=0>\r\n";
   echo " <tr>\r\n";
   unset($cadacheck); 
   while (!empty($todo[$x])) 
   {
          $cadacheck = explode("?#?", $todo[$x]) ; 
          if ($y == 6)
          {
              echo " </tr>\r\n";
              echo " <tr>\r\n";
              $y = 0;
          }
          echo "  <td class=\"scFormDataFontOdd  css_antecedentes_carga_line\">\r\n";
          $tempOptionId = "id-opt-antecedentes_carga-" . $x;
          echo "      <input type=checkbox id=\"" . $tempOptionId . "\" class=\"sc-ui-checkbox-antecedentes_carga sc-ui-checkbox-antecedentes_carga\" name=\"antecedentes_carga[]\" value=\"$cadacheck[1]\"" ; 
          foreach ($this->antecedentes_carga_1 as $Dados)
          {
              if ($Dados === $cadacheck[1])
              {
                  echo " checked" ; 
                  break;
              }
          }
          if (strtoupper($cadacheck[2]) == "S") 
          {
              if (empty($this->antecedentes_carga)) 
              {
                  echo " checked" ; 
              } 
          } 
          echo "  onClick=\"\" >" ; 
          echo "<label for=\"" . $tempOptionId . "\">" . $cadacheck[0] . "</label>";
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_antecedentes_carga_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_antecedentes_carga_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['antecedentes_otros']))
    {
        $this->nm_new_label['antecedentes_otros'] = "Otros Antecedentes";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $antecedentes_otros = $this->antecedentes_otros;
   $sStyleHidden_antecedentes_otros = '';
   if (isset($this->nmgp_cmp_hidden['antecedentes_otros']) && $this->nmgp_cmp_hidden['antecedentes_otros'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['antecedentes_otros']);
       $sStyleHidden_antecedentes_otros = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_antecedentes_otros = 'display: none;';
   $sStyleReadInp_antecedentes_otros = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['antecedentes_otros']) && $this->nmgp_cmp_readonly['antecedentes_otros'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['antecedentes_otros']);
       $sStyleReadLab_antecedentes_otros = '';
       $sStyleReadInp_antecedentes_otros = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['antecedentes_otros']) && $this->nmgp_cmp_hidden['antecedentes_otros'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="antecedentes_otros" value="<?php echo $this->form_encode_input($antecedentes_otros) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_antecedentes_otros_line" id="hidden_field_data_antecedentes_otros" style="<?php echo $sStyleHidden_antecedentes_otros; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_antecedentes_otros_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_antecedentes_otros_label" style=""><span id="id_label_antecedentes_otros"><?php echo $this->nm_new_label['antecedentes_otros']; ?></span></span><br>
<?php
$antecedentes_otros_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($antecedentes_otros));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["antecedentes_otros"]) &&  $this->nmgp_cmp_readonly["antecedentes_otros"] == "on") { 

 ?>
<input type="hidden" name="antecedentes_otros" value="<?php echo $this->form_encode_input($antecedentes_otros) . "\">" . $antecedentes_otros_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_antecedentes_otros" class="sc-ui-readonly-antecedentes_otros css_antecedentes_otros_line" style="<?php echo $sStyleReadLab_antecedentes_otros; ?>"><?php echo $this->form_format_readonly("antecedentes_otros", $this->form_encode_input($antecedentes_otros_val)); ?></span><span id="id_read_off_antecedentes_otros" class="css_read_off_antecedentes_otros<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_antecedentes_otros; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_antecedentes_otros_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="antecedentes_otros" id="id_sc_field_antecedentes_otros" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $antecedentes_otros; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_antecedentes_otros_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_antecedentes_otros_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_antecedentes_otros_dumb = ('' == $sStyleHidden_antecedentes_otros) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_antecedentes_otros_dumb" style="<?php echo $sStyleHidden_antecedentes_otros_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont">SINTOMAS Y PARTE CORPORAL AFECTADOS</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['sintomas']))
   {
       $this->nm_new_label['sintomas'] = "";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $sintomas = $this->sintomas;
   $sStyleHidden_sintomas = '';
   if (isset($this->nmgp_cmp_hidden['sintomas']) && $this->nmgp_cmp_hidden['sintomas'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['sintomas']);
       $sStyleHidden_sintomas = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_sintomas = 'display: none;';
   $sStyleReadInp_sintomas = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['sintomas']) && $this->nmgp_cmp_readonly['sintomas'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['sintomas']);
       $sStyleReadLab_sintomas = '';
       $sStyleReadInp_sintomas = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['sintomas']) && $this->nmgp_cmp_hidden['sintomas'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="sintomas" value="<?php echo $this->form_encode_input($this->sintomas) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->sintomas_1 = explode(";", trim($this->sintomas));
  } 
  else
  {
      if (empty($this->sintomas))
      {
          $this->sintomas_1 = array(); 
      } 
      else
      {
          $this->sintomas_1 = $this->sintomas; 
          $this->sintomas= ""; 
          foreach ($this->sintomas_1 as $cada_sintomas)
          {
             if (!empty($this->sintomas))
             {
                 $this->sintomas.= ";"; 
             } 
             $this->sintomas.= $cada_sintomas; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_sintomas_line" id="hidden_field_data_sintomas" style="<?php echo $sStyleHidden_sintomas; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_sintomas_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_sintomas_label" style=""><span id="id_label_sintomas"><?php echo $this->nm_new_label['sintomas']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["sintomas"]) &&  $this->nmgp_cmp_readonly["sintomas"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_sintomas']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_sintomas'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_sintomas']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_sintomas'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_sintomas']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_sintomas'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_sintomas']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_sintomas'] = array(); 
    }
   $antecedentes_osteo_val_str = "''";
   if (!empty($this->antecedentes_osteo))
   {
       if (is_array($this->antecedentes_osteo))
       {
           $Tmp_array = $this->antecedentes_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_osteo);
       }
       $antecedentes_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_osteo_val_str)
          {
             $antecedentes_osteo_val_str .= ", ";
          }
          $antecedentes_osteo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_carga_val_str = "''";
   if (!empty($this->antecedentes_carga))
   {
       if (is_array($this->antecedentes_carga))
       {
           $Tmp_array = $this->antecedentes_carga;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_carga);
       }
       $antecedentes_carga_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_carga_val_str)
          {
             $antecedentes_carga_val_str .= ", ";
          }
          $antecedentes_carga_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $sintomas_val_str = "''";
   if (!empty($this->sintomas))
   {
       if (is_array($this->sintomas))
       {
           $Tmp_array = $this->sintomas;
       }
       else
       {
           $Tmp_array = explode(";", $this->sintomas);
       }
       $sintomas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sintomas_val_str)
          {
             $sintomas_val_str .= ", ";
          }
          $sintomas_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_sintomas, sintoma  FROM gs_list_sintomas  ORDER BY id_sintomas ASC";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_sintomas'][] = $rs->fields[0];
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
   $sintomas_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->sintomas_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  $sintomas_look .= $cadaselect[0] . "&nbsp;";
                  break;
              }
          }
          $x++; 
   }

?>
<input type="hidden" name="sintomas" value="<?php echo $this->form_encode_input($sintomas) . "\">" . $sintomas_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_sintomas();
   $x = 0 ; 
   $sintomas_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->sintomas_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  $sintomas_look .= $cadaselect[0] . "<br>";
                  break;
              }
          }
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_sintomas\" class=\"css_sintomas_line\" style=\"" .  $sStyleReadLab_sintomas . "\">" . $this->form_format_readonly("sintomas", $this->form_encode_input($sintomas_look)) . "</span><span id=\"id_read_off_sintomas\" class=\"css_read_off_sintomas css_sintomas_line\" style=\"" . $sStyleReadInp_sintomas . "\">";
   echo "<div id=\"idAjaxCheckbox_sintomas\" class=\"css_sintomas_line\" style=\"display: inline-block\">\r\n";
   $y = 0 ; 
   echo "<table cellspacing=0 cellpadding=0 border=0>\r\n";
   echo " <tr>\r\n";
   unset($cadacheck); 
   while (!empty($todo[$x])) 
   {
          $cadacheck = explode("?#?", $todo[$x]) ; 
          if ($y == 4)
          {
              echo " </tr>\r\n";
              echo " <tr>\r\n";
              $y = 0;
          }
          echo "  <td class=\"scFormDataFontOdd  css_sintomas_line\">\r\n";
          $tempOptionId = "id-opt-sintomas-" . $x;
          echo "      <input type=checkbox id=\"" . $tempOptionId . "\" class=\"sc-ui-checkbox-sintomas sc-ui-checkbox-sintomas\" name=\"sintomas[]\" value=\"$cadacheck[1]\"" ; 
          foreach ($this->sintomas_1 as $Dados)
          {
              if ($Dados === $cadacheck[1])
              {
                  echo " checked" ; 
                  break;
              }
          }
          if (strtoupper($cadacheck[2]) == "S") 
          {
              if (empty($this->sintomas)) 
              {
                  echo " checked" ; 
              } 
          } 
          echo "  onClick=\"\" >" ; 
          echo "<label for=\"" . $tempOptionId . "\">" . $cadacheck[0] . "</label>";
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_sintomas_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_sintomas_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['sintomas_otros']))
    {
        $this->nm_new_label['sintomas_otros'] = "Otros Síntomas";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $sintomas_otros = $this->sintomas_otros;
   $sStyleHidden_sintomas_otros = '';
   if (isset($this->nmgp_cmp_hidden['sintomas_otros']) && $this->nmgp_cmp_hidden['sintomas_otros'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['sintomas_otros']);
       $sStyleHidden_sintomas_otros = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_sintomas_otros = 'display: none;';
   $sStyleReadInp_sintomas_otros = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['sintomas_otros']) && $this->nmgp_cmp_readonly['sintomas_otros'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['sintomas_otros']);
       $sStyleReadLab_sintomas_otros = '';
       $sStyleReadInp_sintomas_otros = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['sintomas_otros']) && $this->nmgp_cmp_hidden['sintomas_otros'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="sintomas_otros" value="<?php echo $this->form_encode_input($sintomas_otros) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_sintomas_otros_line" id="hidden_field_data_sintomas_otros" style="<?php echo $sStyleHidden_sintomas_otros; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_sintomas_otros_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_sintomas_otros_label" style=""><span id="id_label_sintomas_otros"><?php echo $this->nm_new_label['sintomas_otros']; ?></span></span><br>
<?php
$sintomas_otros_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($sintomas_otros));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["sintomas_otros"]) &&  $this->nmgp_cmp_readonly["sintomas_otros"] == "on") { 

 ?>
<input type="hidden" name="sintomas_otros" value="<?php echo $this->form_encode_input($sintomas_otros) . "\">" . $sintomas_otros_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_sintomas_otros" class="sc-ui-readonly-sintomas_otros css_sintomas_otros_line" style="<?php echo $sStyleReadLab_sintomas_otros; ?>"><?php echo $this->form_format_readonly("sintomas_otros", $this->form_encode_input($sintomas_otros_val)); ?></span><span id="id_read_off_sintomas_otros" class="css_read_off_sintomas_otros<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_sintomas_otros; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_sintomas_otros_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="sintomas_otros" id="id_sc_field_sintomas_otros" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $sintomas_otros; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_sintomas_otros_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_sintomas_otros_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_sintomas_otros_dumb = ('' == $sStyleHidden_sintomas_otros) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_sintomas_otros_dumb" style="<?php echo $sStyleHidden_sintomas_otros_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont">EXAMEN FISICO</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['fuerza']))
    {
        $this->nm_new_label['fuerza'] = "Fuerza";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fuerza = $this->fuerza;
   $sStyleHidden_fuerza = '';
   if (isset($this->nmgp_cmp_hidden['fuerza']) && $this->nmgp_cmp_hidden['fuerza'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fuerza']);
       $sStyleHidden_fuerza = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fuerza = 'display: none;';
   $sStyleReadInp_fuerza = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fuerza']) && $this->nmgp_cmp_readonly['fuerza'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fuerza']);
       $sStyleReadLab_fuerza = '';
       $sStyleReadInp_fuerza = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fuerza']) && $this->nmgp_cmp_hidden['fuerza'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fuerza" value="<?php echo $this->form_encode_input($fuerza) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fuerza_line" id="hidden_field_data_fuerza" style="<?php echo $sStyleHidden_fuerza; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fuerza_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fuerza_label" style=""><span id="id_label_fuerza"><?php echo $this->nm_new_label['fuerza']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fuerza"]) &&  $this->nmgp_cmp_readonly["fuerza"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_fuerza']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_fuerza'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_fuerza']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_fuerza'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_fuerza']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_fuerza'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_fuerza']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_fuerza'] = array(); 
    }
   $antecedentes_osteo_val_str = "''";
   if (!empty($this->antecedentes_osteo))
   {
       if (is_array($this->antecedentes_osteo))
       {
           $Tmp_array = $this->antecedentes_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_osteo);
       }
       $antecedentes_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_osteo_val_str)
          {
             $antecedentes_osteo_val_str .= ", ";
          }
          $antecedentes_osteo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_carga_val_str = "''";
   if (!empty($this->antecedentes_carga))
   {
       if (is_array($this->antecedentes_carga))
       {
           $Tmp_array = $this->antecedentes_carga;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_carga);
       }
       $antecedentes_carga_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_carga_val_str)
          {
             $antecedentes_carga_val_str .= ", ";
          }
          $antecedentes_carga_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $sintomas_val_str = "''";
   if (!empty($this->sintomas))
   {
       if (is_array($this->sintomas))
       {
           $Tmp_array = $this->sintomas;
       }
       else
       {
           $Tmp_array = explode(";", $this->sintomas);
       }
       $sintomas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sintomas_val_str)
          {
             $sintomas_val_str .= ", ";
          }
          $sintomas_val_str .= "'$Tmp_val_cmp'";
       }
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_fuerza'][] = $rs->fields[0];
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
   $fuerza_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->fuerza_1))
          {
              foreach ($this->fuerza_1 as $tmp_fuerza)
              {
                  if (trim($tmp_fuerza) === trim($cadaselect[1])) { $fuerza_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->fuerza) === trim($cadaselect[1])) { $fuerza_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="fuerza" value="<?php echo $this->form_encode_input($fuerza) . "\">" . $fuerza_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_fuerza();
   $x = 0 ; 
   $fuerza_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->fuerza_1))
          {
              foreach ($this->fuerza_1 as $tmp_fuerza)
              {
                  if (trim($tmp_fuerza) === trim($cadaselect[1])) { $fuerza_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->fuerza) === trim($cadaselect[1])) { $fuerza_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_fuerza\" class=\"css_fuerza_line\" style=\"" .  $sStyleReadLab_fuerza . "\">" . $this->form_format_readonly("fuerza", $this->form_encode_input($fuerza_look)) . "</span><span id=\"id_read_off_fuerza\" class=\"css_read_off_fuerza css_fuerza_line\" style=\"" . $sStyleReadInp_fuerza . "\">";
   echo "<div id=\"idAjaxRadio_fuerza\" class=\"css_fuerza_line\" style=\"display: inline-block\">\r\n";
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
          echo "  <td class=\"scFormDataFontOdd css_fuerza_line\">\r\n";
          $tempOptionId = "id-opt-fuerza-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"fuerza\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-fuerza sc-ui-radio-fuerza\"";
          if (trim($this->fuerza) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->fuerza)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fuerza_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fuerza_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['fuerza_obs']))
    {
        $this->nm_new_label['fuerza_obs'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fuerza_obs = $this->fuerza_obs;
   $sStyleHidden_fuerza_obs = '';
   if (isset($this->nmgp_cmp_hidden['fuerza_obs']) && $this->nmgp_cmp_hidden['fuerza_obs'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fuerza_obs']);
       $sStyleHidden_fuerza_obs = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fuerza_obs = 'display: none;';
   $sStyleReadInp_fuerza_obs = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fuerza_obs']) && $this->nmgp_cmp_readonly['fuerza_obs'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fuerza_obs']);
       $sStyleReadLab_fuerza_obs = '';
       $sStyleReadInp_fuerza_obs = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fuerza_obs']) && $this->nmgp_cmp_hidden['fuerza_obs'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fuerza_obs" value="<?php echo $this->form_encode_input($fuerza_obs) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fuerza_obs_line" id="hidden_field_data_fuerza_obs" style="<?php echo $sStyleHidden_fuerza_obs; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fuerza_obs_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fuerza_obs_label" style=""><span id="id_label_fuerza_obs"><?php echo $this->nm_new_label['fuerza_obs']; ?></span></span><br>
<?php
$fuerza_obs_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($fuerza_obs));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fuerza_obs"]) &&  $this->nmgp_cmp_readonly["fuerza_obs"] == "on") { 

 ?>
<input type="hidden" name="fuerza_obs" value="<?php echo $this->form_encode_input($fuerza_obs) . "\">" . $fuerza_obs_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_fuerza_obs" class="sc-ui-readonly-fuerza_obs css_fuerza_obs_line" style="<?php echo $sStyleReadLab_fuerza_obs; ?>"><?php echo $this->form_format_readonly("fuerza_obs", $this->form_encode_input($fuerza_obs_val)); ?></span><span id="id_read_off_fuerza_obs" class="css_read_off_fuerza_obs<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fuerza_obs; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_fuerza_obs_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="fuerza_obs" id="id_sc_field_fuerza_obs" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $fuerza_obs; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fuerza_obs_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fuerza_obs_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['sensibilidad']))
    {
        $this->nm_new_label['sensibilidad'] = "Sensibilidad";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $sensibilidad = $this->sensibilidad;
   $sStyleHidden_sensibilidad = '';
   if (isset($this->nmgp_cmp_hidden['sensibilidad']) && $this->nmgp_cmp_hidden['sensibilidad'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['sensibilidad']);
       $sStyleHidden_sensibilidad = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_sensibilidad = 'display: none;';
   $sStyleReadInp_sensibilidad = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['sensibilidad']) && $this->nmgp_cmp_readonly['sensibilidad'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['sensibilidad']);
       $sStyleReadLab_sensibilidad = '';
       $sStyleReadInp_sensibilidad = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['sensibilidad']) && $this->nmgp_cmp_hidden['sensibilidad'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="sensibilidad" value="<?php echo $this->form_encode_input($sensibilidad) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_sensibilidad_line" id="hidden_field_data_sensibilidad" style="<?php echo $sStyleHidden_sensibilidad; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_sensibilidad_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_sensibilidad_label" style=""><span id="id_label_sensibilidad"><?php echo $this->nm_new_label['sensibilidad']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["sensibilidad"]) &&  $this->nmgp_cmp_readonly["sensibilidad"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_sensibilidad']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_sensibilidad'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_sensibilidad']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_sensibilidad'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_sensibilidad']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_sensibilidad'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_sensibilidad']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_sensibilidad'] = array(); 
    }
   $antecedentes_osteo_val_str = "''";
   if (!empty($this->antecedentes_osteo))
   {
       if (is_array($this->antecedentes_osteo))
       {
           $Tmp_array = $this->antecedentes_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_osteo);
       }
       $antecedentes_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_osteo_val_str)
          {
             $antecedentes_osteo_val_str .= ", ";
          }
          $antecedentes_osteo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_carga_val_str = "''";
   if (!empty($this->antecedentes_carga))
   {
       if (is_array($this->antecedentes_carga))
       {
           $Tmp_array = $this->antecedentes_carga;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_carga);
       }
       $antecedentes_carga_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_carga_val_str)
          {
             $antecedentes_carga_val_str .= ", ";
          }
          $antecedentes_carga_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $sintomas_val_str = "''";
   if (!empty($this->sintomas))
   {
       if (is_array($this->sintomas))
       {
           $Tmp_array = $this->sintomas;
       }
       else
       {
           $Tmp_array = explode(";", $this->sintomas);
       }
       $sintomas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sintomas_val_str)
          {
             $sintomas_val_str .= ", ";
          }
          $sintomas_val_str .= "'$Tmp_val_cmp'";
       }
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_sensibilidad'][] = $rs->fields[0];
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
   $sensibilidad_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->sensibilidad_1))
          {
              foreach ($this->sensibilidad_1 as $tmp_sensibilidad)
              {
                  if (trim($tmp_sensibilidad) === trim($cadaselect[1])) { $sensibilidad_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->sensibilidad) === trim($cadaselect[1])) { $sensibilidad_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="sensibilidad" value="<?php echo $this->form_encode_input($sensibilidad) . "\">" . $sensibilidad_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_sensibilidad();
   $x = 0 ; 
   $sensibilidad_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->sensibilidad_1))
          {
              foreach ($this->sensibilidad_1 as $tmp_sensibilidad)
              {
                  if (trim($tmp_sensibilidad) === trim($cadaselect[1])) { $sensibilidad_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->sensibilidad) === trim($cadaselect[1])) { $sensibilidad_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_sensibilidad\" class=\"css_sensibilidad_line\" style=\"" .  $sStyleReadLab_sensibilidad . "\">" . $this->form_format_readonly("sensibilidad", $this->form_encode_input($sensibilidad_look)) . "</span><span id=\"id_read_off_sensibilidad\" class=\"css_read_off_sensibilidad css_sensibilidad_line\" style=\"" . $sStyleReadInp_sensibilidad . "\">";
   echo "<div id=\"idAjaxRadio_sensibilidad\" class=\"css_sensibilidad_line\" style=\"display: inline-block\">\r\n";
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
          echo "  <td class=\"scFormDataFontOdd css_sensibilidad_line\">\r\n";
          $tempOptionId = "id-opt-sensibilidad-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"sensibilidad\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-sensibilidad sc-ui-radio-sensibilidad\"";
          if (trim($this->sensibilidad) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->sensibilidad)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_sensibilidad_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_sensibilidad_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['sensibilidad_obs']))
    {
        $this->nm_new_label['sensibilidad_obs'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $sensibilidad_obs = $this->sensibilidad_obs;
   $sStyleHidden_sensibilidad_obs = '';
   if (isset($this->nmgp_cmp_hidden['sensibilidad_obs']) && $this->nmgp_cmp_hidden['sensibilidad_obs'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['sensibilidad_obs']);
       $sStyleHidden_sensibilidad_obs = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_sensibilidad_obs = 'display: none;';
   $sStyleReadInp_sensibilidad_obs = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['sensibilidad_obs']) && $this->nmgp_cmp_readonly['sensibilidad_obs'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['sensibilidad_obs']);
       $sStyleReadLab_sensibilidad_obs = '';
       $sStyleReadInp_sensibilidad_obs = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['sensibilidad_obs']) && $this->nmgp_cmp_hidden['sensibilidad_obs'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="sensibilidad_obs" value="<?php echo $this->form_encode_input($sensibilidad_obs) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_sensibilidad_obs_line" id="hidden_field_data_sensibilidad_obs" style="<?php echo $sStyleHidden_sensibilidad_obs; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_sensibilidad_obs_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_sensibilidad_obs_label" style=""><span id="id_label_sensibilidad_obs"><?php echo $this->nm_new_label['sensibilidad_obs']; ?></span></span><br>
<?php
$sensibilidad_obs_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($sensibilidad_obs));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["sensibilidad_obs"]) &&  $this->nmgp_cmp_readonly["sensibilidad_obs"] == "on") { 

 ?>
<input type="hidden" name="sensibilidad_obs" value="<?php echo $this->form_encode_input($sensibilidad_obs) . "\">" . $sensibilidad_obs_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_sensibilidad_obs" class="sc-ui-readonly-sensibilidad_obs css_sensibilidad_obs_line" style="<?php echo $sStyleReadLab_sensibilidad_obs; ?>"><?php echo $this->form_format_readonly("sensibilidad_obs", $this->form_encode_input($sensibilidad_obs_val)); ?></span><span id="id_read_off_sensibilidad_obs" class="css_read_off_sensibilidad_obs<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_sensibilidad_obs; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_sensibilidad_obs_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="sensibilidad_obs" id="id_sc_field_sensibilidad_obs" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $sensibilidad_obs; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_sensibilidad_obs_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_sensibilidad_obs_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['motilidad']))
    {
        $this->nm_new_label['motilidad'] = "Motilidad";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $motilidad = $this->motilidad;
   $sStyleHidden_motilidad = '';
   if (isset($this->nmgp_cmp_hidden['motilidad']) && $this->nmgp_cmp_hidden['motilidad'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['motilidad']);
       $sStyleHidden_motilidad = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_motilidad = 'display: none;';
   $sStyleReadInp_motilidad = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['motilidad']) && $this->nmgp_cmp_readonly['motilidad'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['motilidad']);
       $sStyleReadLab_motilidad = '';
       $sStyleReadInp_motilidad = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['motilidad']) && $this->nmgp_cmp_hidden['motilidad'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="motilidad" value="<?php echo $this->form_encode_input($motilidad) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_motilidad_line" id="hidden_field_data_motilidad" style="<?php echo $sStyleHidden_motilidad; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_motilidad_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_motilidad_label" style=""><span id="id_label_motilidad"><?php echo $this->nm_new_label['motilidad']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["motilidad"]) &&  $this->nmgp_cmp_readonly["motilidad"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_motilidad']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_motilidad'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_motilidad']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_motilidad'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_motilidad']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_motilidad'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_motilidad']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_motilidad'] = array(); 
    }
   $antecedentes_osteo_val_str = "''";
   if (!empty($this->antecedentes_osteo))
   {
       if (is_array($this->antecedentes_osteo))
       {
           $Tmp_array = $this->antecedentes_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_osteo);
       }
       $antecedentes_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_osteo_val_str)
          {
             $antecedentes_osteo_val_str .= ", ";
          }
          $antecedentes_osteo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_carga_val_str = "''";
   if (!empty($this->antecedentes_carga))
   {
       if (is_array($this->antecedentes_carga))
       {
           $Tmp_array = $this->antecedentes_carga;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_carga);
       }
       $antecedentes_carga_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_carga_val_str)
          {
             $antecedentes_carga_val_str .= ", ";
          }
          $antecedentes_carga_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $sintomas_val_str = "''";
   if (!empty($this->sintomas))
   {
       if (is_array($this->sintomas))
       {
           $Tmp_array = $this->sintomas;
       }
       else
       {
           $Tmp_array = explode(";", $this->sintomas);
       }
       $sintomas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sintomas_val_str)
          {
             $sintomas_val_str .= ", ";
          }
          $sintomas_val_str .= "'$Tmp_val_cmp'";
       }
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_motilidad'][] = $rs->fields[0];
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
   $motilidad_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->motilidad_1))
          {
              foreach ($this->motilidad_1 as $tmp_motilidad)
              {
                  if (trim($tmp_motilidad) === trim($cadaselect[1])) { $motilidad_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->motilidad) === trim($cadaselect[1])) { $motilidad_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="motilidad" value="<?php echo $this->form_encode_input($motilidad) . "\">" . $motilidad_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_motilidad();
   $x = 0 ; 
   $motilidad_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->motilidad_1))
          {
              foreach ($this->motilidad_1 as $tmp_motilidad)
              {
                  if (trim($tmp_motilidad) === trim($cadaselect[1])) { $motilidad_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->motilidad) === trim($cadaselect[1])) { $motilidad_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_motilidad\" class=\"css_motilidad_line\" style=\"" .  $sStyleReadLab_motilidad . "\">" . $this->form_format_readonly("motilidad", $this->form_encode_input($motilidad_look)) . "</span><span id=\"id_read_off_motilidad\" class=\"css_read_off_motilidad css_motilidad_line\" style=\"" . $sStyleReadInp_motilidad . "\">";
   echo "<div id=\"idAjaxRadio_motilidad\" class=\"css_motilidad_line\" style=\"display: inline-block\">\r\n";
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
          echo "  <td class=\"scFormDataFontOdd css_motilidad_line\">\r\n";
          $tempOptionId = "id-opt-motilidad-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"motilidad\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-motilidad sc-ui-radio-motilidad\"";
          if (trim($this->motilidad) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->motilidad)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_motilidad_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_motilidad_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['motilidad_obs']))
    {
        $this->nm_new_label['motilidad_obs'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $motilidad_obs = $this->motilidad_obs;
   $sStyleHidden_motilidad_obs = '';
   if (isset($this->nmgp_cmp_hidden['motilidad_obs']) && $this->nmgp_cmp_hidden['motilidad_obs'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['motilidad_obs']);
       $sStyleHidden_motilidad_obs = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_motilidad_obs = 'display: none;';
   $sStyleReadInp_motilidad_obs = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['motilidad_obs']) && $this->nmgp_cmp_readonly['motilidad_obs'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['motilidad_obs']);
       $sStyleReadLab_motilidad_obs = '';
       $sStyleReadInp_motilidad_obs = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['motilidad_obs']) && $this->nmgp_cmp_hidden['motilidad_obs'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="motilidad_obs" value="<?php echo $this->form_encode_input($motilidad_obs) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_motilidad_obs_line" id="hidden_field_data_motilidad_obs" style="<?php echo $sStyleHidden_motilidad_obs; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_motilidad_obs_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_motilidad_obs_label" style=""><span id="id_label_motilidad_obs"><?php echo $this->nm_new_label['motilidad_obs']; ?></span></span><br>
<?php
$motilidad_obs_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($motilidad_obs));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["motilidad_obs"]) &&  $this->nmgp_cmp_readonly["motilidad_obs"] == "on") { 

 ?>
<input type="hidden" name="motilidad_obs" value="<?php echo $this->form_encode_input($motilidad_obs) . "\">" . $motilidad_obs_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_motilidad_obs" class="sc-ui-readonly-motilidad_obs css_motilidad_obs_line" style="<?php echo $sStyleReadLab_motilidad_obs; ?>"><?php echo $this->form_format_readonly("motilidad_obs", $this->form_encode_input($motilidad_obs_val)); ?></span><span id="id_read_off_motilidad_obs" class="css_read_off_motilidad_obs<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_motilidad_obs; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_motilidad_obs_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="motilidad_obs" id="id_sc_field_motilidad_obs" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $motilidad_obs; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_motilidad_obs_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_motilidad_obs_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['marcha']))
    {
        $this->nm_new_label['marcha'] = "Marcha";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $marcha = $this->marcha;
   $sStyleHidden_marcha = '';
   if (isset($this->nmgp_cmp_hidden['marcha']) && $this->nmgp_cmp_hidden['marcha'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['marcha']);
       $sStyleHidden_marcha = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_marcha = 'display: none;';
   $sStyleReadInp_marcha = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['marcha']) && $this->nmgp_cmp_readonly['marcha'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['marcha']);
       $sStyleReadLab_marcha = '';
       $sStyleReadInp_marcha = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['marcha']) && $this->nmgp_cmp_hidden['marcha'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="marcha" value="<?php echo $this->form_encode_input($marcha) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_marcha_line" id="hidden_field_data_marcha" style="<?php echo $sStyleHidden_marcha; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_marcha_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_marcha_label" style=""><span id="id_label_marcha"><?php echo $this->nm_new_label['marcha']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["marcha"]) &&  $this->nmgp_cmp_readonly["marcha"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_marcha']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_marcha'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_marcha']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_marcha'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_marcha']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_marcha'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_marcha']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_marcha'] = array(); 
    }
   $antecedentes_osteo_val_str = "''";
   if (!empty($this->antecedentes_osteo))
   {
       if (is_array($this->antecedentes_osteo))
       {
           $Tmp_array = $this->antecedentes_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_osteo);
       }
       $antecedentes_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_osteo_val_str)
          {
             $antecedentes_osteo_val_str .= ", ";
          }
          $antecedentes_osteo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_carga_val_str = "''";
   if (!empty($this->antecedentes_carga))
   {
       if (is_array($this->antecedentes_carga))
       {
           $Tmp_array = $this->antecedentes_carga;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_carga);
       }
       $antecedentes_carga_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_carga_val_str)
          {
             $antecedentes_carga_val_str .= ", ";
          }
          $antecedentes_carga_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $sintomas_val_str = "''";
   if (!empty($this->sintomas))
   {
       if (is_array($this->sintomas))
       {
           $Tmp_array = $this->sintomas;
       }
       else
       {
           $Tmp_array = explode(";", $this->sintomas);
       }
       $sintomas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sintomas_val_str)
          {
             $sintomas_val_str .= ", ";
          }
          $sintomas_val_str .= "'$Tmp_val_cmp'";
       }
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_marcha'][] = $rs->fields[0];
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
   $marcha_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->marcha_1))
          {
              foreach ($this->marcha_1 as $tmp_marcha)
              {
                  if (trim($tmp_marcha) === trim($cadaselect[1])) { $marcha_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->marcha) === trim($cadaselect[1])) { $marcha_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="marcha" value="<?php echo $this->form_encode_input($marcha) . "\">" . $marcha_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_marcha();
   $x = 0 ; 
   $marcha_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->marcha_1))
          {
              foreach ($this->marcha_1 as $tmp_marcha)
              {
                  if (trim($tmp_marcha) === trim($cadaselect[1])) { $marcha_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->marcha) === trim($cadaselect[1])) { $marcha_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_marcha\" class=\"css_marcha_line\" style=\"" .  $sStyleReadLab_marcha . "\">" . $this->form_format_readonly("marcha", $this->form_encode_input($marcha_look)) . "</span><span id=\"id_read_off_marcha\" class=\"css_read_off_marcha css_marcha_line\" style=\"" . $sStyleReadInp_marcha . "\">";
   echo "<div id=\"idAjaxRadio_marcha\" class=\"css_marcha_line\" style=\"display: inline-block\">\r\n";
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
          echo "  <td class=\"scFormDataFontOdd css_marcha_line\">\r\n";
          $tempOptionId = "id-opt-marcha-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"marcha\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-marcha sc-ui-radio-marcha\"";
          if (trim($this->marcha) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->marcha)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_marcha_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_marcha_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['marcha_obs']))
    {
        $this->nm_new_label['marcha_obs'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $marcha_obs = $this->marcha_obs;
   $sStyleHidden_marcha_obs = '';
   if (isset($this->nmgp_cmp_hidden['marcha_obs']) && $this->nmgp_cmp_hidden['marcha_obs'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['marcha_obs']);
       $sStyleHidden_marcha_obs = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_marcha_obs = 'display: none;';
   $sStyleReadInp_marcha_obs = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['marcha_obs']) && $this->nmgp_cmp_readonly['marcha_obs'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['marcha_obs']);
       $sStyleReadLab_marcha_obs = '';
       $sStyleReadInp_marcha_obs = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['marcha_obs']) && $this->nmgp_cmp_hidden['marcha_obs'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="marcha_obs" value="<?php echo $this->form_encode_input($marcha_obs) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_marcha_obs_line" id="hidden_field_data_marcha_obs" style="<?php echo $sStyleHidden_marcha_obs; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_marcha_obs_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_marcha_obs_label" style=""><span id="id_label_marcha_obs"><?php echo $this->nm_new_label['marcha_obs']; ?></span></span><br>
<?php
$marcha_obs_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($marcha_obs));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["marcha_obs"]) &&  $this->nmgp_cmp_readonly["marcha_obs"] == "on") { 

 ?>
<input type="hidden" name="marcha_obs" value="<?php echo $this->form_encode_input($marcha_obs) . "\">" . $marcha_obs_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_marcha_obs" class="sc-ui-readonly-marcha_obs css_marcha_obs_line" style="<?php echo $sStyleReadLab_marcha_obs; ?>"><?php echo $this->form_format_readonly("marcha_obs", $this->form_encode_input($marcha_obs_val)); ?></span><span id="id_read_off_marcha_obs" class="css_read_off_marcha_obs<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_marcha_obs; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_marcha_obs_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="marcha_obs" id="id_sc_field_marcha_obs" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $marcha_obs; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_marcha_obs_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_marcha_obs_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['columna']))
    {
        $this->nm_new_label['columna'] = "Columna Vertebral";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $columna = $this->columna;
   $sStyleHidden_columna = '';
   if (isset($this->nmgp_cmp_hidden['columna']) && $this->nmgp_cmp_hidden['columna'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['columna']);
       $sStyleHidden_columna = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_columna = 'display: none;';
   $sStyleReadInp_columna = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['columna']) && $this->nmgp_cmp_readonly['columna'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['columna']);
       $sStyleReadLab_columna = '';
       $sStyleReadInp_columna = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['columna']) && $this->nmgp_cmp_hidden['columna'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="columna" value="<?php echo $this->form_encode_input($columna) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_columna_line" id="hidden_field_data_columna" style="<?php echo $sStyleHidden_columna; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_columna_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_columna_label" style=""><span id="id_label_columna"><?php echo $this->nm_new_label['columna']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["columna"]) &&  $this->nmgp_cmp_readonly["columna"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_columna']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_columna'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_columna']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_columna'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_columna']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_columna'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_columna']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_columna'] = array(); 
    }
   $antecedentes_osteo_val_str = "''";
   if (!empty($this->antecedentes_osteo))
   {
       if (is_array($this->antecedentes_osteo))
       {
           $Tmp_array = $this->antecedentes_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_osteo);
       }
       $antecedentes_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_osteo_val_str)
          {
             $antecedentes_osteo_val_str .= ", ";
          }
          $antecedentes_osteo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_carga_val_str = "''";
   if (!empty($this->antecedentes_carga))
   {
       if (is_array($this->antecedentes_carga))
       {
           $Tmp_array = $this->antecedentes_carga;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_carga);
       }
       $antecedentes_carga_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_carga_val_str)
          {
             $antecedentes_carga_val_str .= ", ";
          }
          $antecedentes_carga_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $sintomas_val_str = "''";
   if (!empty($this->sintomas))
   {
       if (is_array($this->sintomas))
       {
           $Tmp_array = $this->sintomas;
       }
       else
       {
           $Tmp_array = explode(";", $this->sintomas);
       }
       $sintomas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sintomas_val_str)
          {
             $sintomas_val_str .= ", ";
          }
          $sintomas_val_str .= "'$Tmp_val_cmp'";
       }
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_columna'][] = $rs->fields[0];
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
   $columna_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->columna_1))
          {
              foreach ($this->columna_1 as $tmp_columna)
              {
                  if (trim($tmp_columna) === trim($cadaselect[1])) { $columna_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->columna) === trim($cadaselect[1])) { $columna_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="columna" value="<?php echo $this->form_encode_input($columna) . "\">" . $columna_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_columna();
   $x = 0 ; 
   $columna_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->columna_1))
          {
              foreach ($this->columna_1 as $tmp_columna)
              {
                  if (trim($tmp_columna) === trim($cadaselect[1])) { $columna_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->columna) === trim($cadaselect[1])) { $columna_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_columna\" class=\"css_columna_line\" style=\"" .  $sStyleReadLab_columna . "\">" . $this->form_format_readonly("columna", $this->form_encode_input($columna_look)) . "</span><span id=\"id_read_off_columna\" class=\"css_read_off_columna css_columna_line\" style=\"" . $sStyleReadInp_columna . "\">";
   echo "<div id=\"idAjaxRadio_columna\" class=\"css_columna_line\" style=\"display: inline-block\">\r\n";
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
          echo "  <td class=\"scFormDataFontOdd css_columna_line\">\r\n";
          $tempOptionId = "id-opt-columna-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"columna\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-columna sc-ui-radio-columna\"";
          if (trim($this->columna) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->columna)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_columna_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_columna_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['columna_obs']))
    {
        $this->nm_new_label['columna_obs'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $columna_obs = $this->columna_obs;
   $sStyleHidden_columna_obs = '';
   if (isset($this->nmgp_cmp_hidden['columna_obs']) && $this->nmgp_cmp_hidden['columna_obs'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['columna_obs']);
       $sStyleHidden_columna_obs = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_columna_obs = 'display: none;';
   $sStyleReadInp_columna_obs = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['columna_obs']) && $this->nmgp_cmp_readonly['columna_obs'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['columna_obs']);
       $sStyleReadLab_columna_obs = '';
       $sStyleReadInp_columna_obs = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['columna_obs']) && $this->nmgp_cmp_hidden['columna_obs'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="columna_obs" value="<?php echo $this->form_encode_input($columna_obs) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_columna_obs_line" id="hidden_field_data_columna_obs" style="<?php echo $sStyleHidden_columna_obs; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_columna_obs_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_columna_obs_label" style=""><span id="id_label_columna_obs"><?php echo $this->nm_new_label['columna_obs']; ?></span></span><br>
<?php
$columna_obs_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($columna_obs));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["columna_obs"]) &&  $this->nmgp_cmp_readonly["columna_obs"] == "on") { 

 ?>
<input type="hidden" name="columna_obs" value="<?php echo $this->form_encode_input($columna_obs) . "\">" . $columna_obs_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_columna_obs" class="sc-ui-readonly-columna_obs css_columna_obs_line" style="<?php echo $sStyleReadLab_columna_obs; ?>"><?php echo $this->form_format_readonly("columna_obs", $this->form_encode_input($columna_obs_val)); ?></span><span id="id_read_off_columna_obs" class="css_read_off_columna_obs<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_columna_obs; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_columna_obs_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="columna_obs" id="id_sc_field_columna_obs" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $columna_obs; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_columna_obs_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_columna_obs_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['reflejos']))
    {
        $this->nm_new_label['reflejos'] = "Reflejos OT";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $reflejos = $this->reflejos;
   $sStyleHidden_reflejos = '';
   if (isset($this->nmgp_cmp_hidden['reflejos']) && $this->nmgp_cmp_hidden['reflejos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['reflejos']);
       $sStyleHidden_reflejos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_reflejos = 'display: none;';
   $sStyleReadInp_reflejos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['reflejos']) && $this->nmgp_cmp_readonly['reflejos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['reflejos']);
       $sStyleReadLab_reflejos = '';
       $sStyleReadInp_reflejos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['reflejos']) && $this->nmgp_cmp_hidden['reflejos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="reflejos" value="<?php echo $this->form_encode_input($reflejos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_reflejos_line" id="hidden_field_data_reflejos" style="<?php echo $sStyleHidden_reflejos; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_reflejos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_reflejos_label" style=""><span id="id_label_reflejos"><?php echo $this->nm_new_label['reflejos']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["reflejos"]) &&  $this->nmgp_cmp_readonly["reflejos"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_reflejos']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_reflejos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_reflejos']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_reflejos'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_reflejos']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_reflejos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_reflejos']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_reflejos'] = array(); 
    }
   $antecedentes_osteo_val_str = "''";
   if (!empty($this->antecedentes_osteo))
   {
       if (is_array($this->antecedentes_osteo))
       {
           $Tmp_array = $this->antecedentes_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_osteo);
       }
       $antecedentes_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_osteo_val_str)
          {
             $antecedentes_osteo_val_str .= ", ";
          }
          $antecedentes_osteo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_carga_val_str = "''";
   if (!empty($this->antecedentes_carga))
   {
       if (is_array($this->antecedentes_carga))
       {
           $Tmp_array = $this->antecedentes_carga;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_carga);
       }
       $antecedentes_carga_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_carga_val_str)
          {
             $antecedentes_carga_val_str .= ", ";
          }
          $antecedentes_carga_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $sintomas_val_str = "''";
   if (!empty($this->sintomas))
   {
       if (is_array($this->sintomas))
       {
           $Tmp_array = $this->sintomas;
       }
       else
       {
           $Tmp_array = explode(";", $this->sintomas);
       }
       $sintomas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sintomas_val_str)
          {
             $sintomas_val_str .= ", ";
          }
          $sintomas_val_str .= "'$Tmp_val_cmp'";
       }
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_reflejos'][] = $rs->fields[0];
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
   $reflejos_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->reflejos_1))
          {
              foreach ($this->reflejos_1 as $tmp_reflejos)
              {
                  if (trim($tmp_reflejos) === trim($cadaselect[1])) { $reflejos_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->reflejos) === trim($cadaselect[1])) { $reflejos_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="reflejos" value="<?php echo $this->form_encode_input($reflejos) . "\">" . $reflejos_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_reflejos();
   $x = 0 ; 
   $reflejos_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->reflejos_1))
          {
              foreach ($this->reflejos_1 as $tmp_reflejos)
              {
                  if (trim($tmp_reflejos) === trim($cadaselect[1])) { $reflejos_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->reflejos) === trim($cadaselect[1])) { $reflejos_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_reflejos\" class=\"css_reflejos_line\" style=\"" .  $sStyleReadLab_reflejos . "\">" . $this->form_format_readonly("reflejos", $this->form_encode_input($reflejos_look)) . "</span><span id=\"id_read_off_reflejos\" class=\"css_read_off_reflejos css_reflejos_line\" style=\"" . $sStyleReadInp_reflejos . "\">";
   echo "<div id=\"idAjaxRadio_reflejos\" class=\"css_reflejos_line\" style=\"display: inline-block\">\r\n";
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
          echo "  <td class=\"scFormDataFontOdd css_reflejos_line\">\r\n";
          $tempOptionId = "id-opt-reflejos-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"reflejos\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-reflejos sc-ui-radio-reflejos\"";
          if (trim($this->reflejos) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->reflejos)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_reflejos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_reflejos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['reflejos_obs']))
    {
        $this->nm_new_label['reflejos_obs'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $reflejos_obs = $this->reflejos_obs;
   $sStyleHidden_reflejos_obs = '';
   if (isset($this->nmgp_cmp_hidden['reflejos_obs']) && $this->nmgp_cmp_hidden['reflejos_obs'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['reflejos_obs']);
       $sStyleHidden_reflejos_obs = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_reflejos_obs = 'display: none;';
   $sStyleReadInp_reflejos_obs = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['reflejos_obs']) && $this->nmgp_cmp_readonly['reflejos_obs'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['reflejos_obs']);
       $sStyleReadLab_reflejos_obs = '';
       $sStyleReadInp_reflejos_obs = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['reflejos_obs']) && $this->nmgp_cmp_hidden['reflejos_obs'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="reflejos_obs" value="<?php echo $this->form_encode_input($reflejos_obs) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_reflejos_obs_line" id="hidden_field_data_reflejos_obs" style="<?php echo $sStyleHidden_reflejos_obs; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_reflejos_obs_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_reflejos_obs_label" style=""><span id="id_label_reflejos_obs"><?php echo $this->nm_new_label['reflejos_obs']; ?></span></span><br>
<?php
$reflejos_obs_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($reflejos_obs));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["reflejos_obs"]) &&  $this->nmgp_cmp_readonly["reflejos_obs"] == "on") { 

 ?>
<input type="hidden" name="reflejos_obs" value="<?php echo $this->form_encode_input($reflejos_obs) . "\">" . $reflejos_obs_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_reflejos_obs" class="sc-ui-readonly-reflejos_obs css_reflejos_obs_line" style="<?php echo $sStyleReadLab_reflejos_obs; ?>"><?php echo $this->form_format_readonly("reflejos_obs", $this->form_encode_input($reflejos_obs_val)); ?></span><span id="id_read_off_reflejos_obs" class="css_read_off_reflejos_obs<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_reflejos_obs; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_reflejos_obs_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="reflejos_obs" id="id_sc_field_reflejos_obs" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $reflejos_obs; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_reflejos_obs_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_reflejos_obs_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_reflejos_obs_dumb = ('' == $sStyleHidden_reflejos_obs) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_reflejos_obs_dumb" style="<?php echo $sStyleHidden_reflejos_obs_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont">MANIOBRAS ESPECIALES</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['tinel_manos']))
    {
        $this->nm_new_label['tinel_manos'] = "Tinel Manos";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tinel_manos = $this->tinel_manos;
   $sStyleHidden_tinel_manos = '';
   if (isset($this->nmgp_cmp_hidden['tinel_manos']) && $this->nmgp_cmp_hidden['tinel_manos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tinel_manos']);
       $sStyleHidden_tinel_manos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tinel_manos = 'display: none;';
   $sStyleReadInp_tinel_manos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tinel_manos']) && $this->nmgp_cmp_readonly['tinel_manos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tinel_manos']);
       $sStyleReadLab_tinel_manos = '';
       $sStyleReadInp_tinel_manos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tinel_manos']) && $this->nmgp_cmp_hidden['tinel_manos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="tinel_manos" value="<?php echo $this->form_encode_input($tinel_manos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tinel_manos_line" id="hidden_field_data_tinel_manos" style="<?php echo $sStyleHidden_tinel_manos; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tinel_manos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tinel_manos_label" style=""><span id="id_label_tinel_manos"><?php echo $this->nm_new_label['tinel_manos']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tinel_manos"]) &&  $this->nmgp_cmp_readonly["tinel_manos"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_tinel_manos']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_tinel_manos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_tinel_manos']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_tinel_manos'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_tinel_manos']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_tinel_manos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_tinel_manos']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_tinel_manos'] = array(); 
    }
   $antecedentes_osteo_val_str = "''";
   if (!empty($this->antecedentes_osteo))
   {
       if (is_array($this->antecedentes_osteo))
       {
           $Tmp_array = $this->antecedentes_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_osteo);
       }
       $antecedentes_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_osteo_val_str)
          {
             $antecedentes_osteo_val_str .= ", ";
          }
          $antecedentes_osteo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_carga_val_str = "''";
   if (!empty($this->antecedentes_carga))
   {
       if (is_array($this->antecedentes_carga))
       {
           $Tmp_array = $this->antecedentes_carga;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_carga);
       }
       $antecedentes_carga_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_carga_val_str)
          {
             $antecedentes_carga_val_str .= ", ";
          }
          $antecedentes_carga_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $sintomas_val_str = "''";
   if (!empty($this->sintomas))
   {
       if (is_array($this->sintomas))
       {
           $Tmp_array = $this->sintomas;
       }
       else
       {
           $Tmp_array = explode(";", $this->sintomas);
       }
       $sintomas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sintomas_val_str)
          {
             $sintomas_val_str .= ", ";
          }
          $sintomas_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_positivo, resultado FROM gs_list_positivo  ORDER BY id_positivo";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_tinel_manos'][] = $rs->fields[0];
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
   $tinel_manos_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tinel_manos_1))
          {
              foreach ($this->tinel_manos_1 as $tmp_tinel_manos)
              {
                  if (trim($tmp_tinel_manos) === trim($cadaselect[1])) { $tinel_manos_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tinel_manos) === trim($cadaselect[1])) { $tinel_manos_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="tinel_manos" value="<?php echo $this->form_encode_input($tinel_manos) . "\">" . $tinel_manos_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_tinel_manos();
   $x = 0 ; 
   $tinel_manos_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tinel_manos_1))
          {
              foreach ($this->tinel_manos_1 as $tmp_tinel_manos)
              {
                  if (trim($tmp_tinel_manos) === trim($cadaselect[1])) { $tinel_manos_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tinel_manos) === trim($cadaselect[1])) { $tinel_manos_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_tinel_manos\" class=\"css_tinel_manos_line\" style=\"" .  $sStyleReadLab_tinel_manos . "\">" . $this->form_format_readonly("tinel_manos", $this->form_encode_input($tinel_manos_look)) . "</span><span id=\"id_read_off_tinel_manos\" class=\"css_read_off_tinel_manos css_tinel_manos_line\" style=\"" . $sStyleReadInp_tinel_manos . "\">";
   echo "<div id=\"idAjaxRadio_tinel_manos\" class=\"css_tinel_manos_line\" style=\"display: inline-block\">\r\n";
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
          echo "  <td class=\"scFormDataFontOdd css_tinel_manos_line\">\r\n";
          $tempOptionId = "id-opt-tinel_manos-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"tinel_manos\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-tinel_manos sc-ui-radio-tinel_manos\"";
          if (trim($this->tinel_manos) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->tinel_manos)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tinel_manos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tinel_manos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['tinelmanos_obs']))
    {
        $this->nm_new_label['tinelmanos_obs'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tinelmanos_obs = $this->tinelmanos_obs;
   $sStyleHidden_tinelmanos_obs = '';
   if (isset($this->nmgp_cmp_hidden['tinelmanos_obs']) && $this->nmgp_cmp_hidden['tinelmanos_obs'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tinelmanos_obs']);
       $sStyleHidden_tinelmanos_obs = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tinelmanos_obs = 'display: none;';
   $sStyleReadInp_tinelmanos_obs = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tinelmanos_obs']) && $this->nmgp_cmp_readonly['tinelmanos_obs'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tinelmanos_obs']);
       $sStyleReadLab_tinelmanos_obs = '';
       $sStyleReadInp_tinelmanos_obs = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tinelmanos_obs']) && $this->nmgp_cmp_hidden['tinelmanos_obs'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="tinelmanos_obs" value="<?php echo $this->form_encode_input($tinelmanos_obs) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tinelmanos_obs_line" id="hidden_field_data_tinelmanos_obs" style="<?php echo $sStyleHidden_tinelmanos_obs; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tinelmanos_obs_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tinelmanos_obs_label" style=""><span id="id_label_tinelmanos_obs"><?php echo $this->nm_new_label['tinelmanos_obs']; ?></span></span><br>
<?php
$tinelmanos_obs_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($tinelmanos_obs));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tinelmanos_obs"]) &&  $this->nmgp_cmp_readonly["tinelmanos_obs"] == "on") { 

 ?>
<input type="hidden" name="tinelmanos_obs" value="<?php echo $this->form_encode_input($tinelmanos_obs) . "\">" . $tinelmanos_obs_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_tinelmanos_obs" class="sc-ui-readonly-tinelmanos_obs css_tinelmanos_obs_line" style="<?php echo $sStyleReadLab_tinelmanos_obs; ?>"><?php echo $this->form_format_readonly("tinelmanos_obs", $this->form_encode_input($tinelmanos_obs_val)); ?></span><span id="id_read_off_tinelmanos_obs" class="css_read_off_tinelmanos_obs<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_tinelmanos_obs; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_tinelmanos_obs_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="tinelmanos_obs" id="id_sc_field_tinelmanos_obs" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $tinelmanos_obs; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tinelmanos_obs_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tinelmanos_obs_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['phanel_manos']))
    {
        $this->nm_new_label['phanel_manos'] = "Phanel Manos";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $phanel_manos = $this->phanel_manos;
   $sStyleHidden_phanel_manos = '';
   if (isset($this->nmgp_cmp_hidden['phanel_manos']) && $this->nmgp_cmp_hidden['phanel_manos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['phanel_manos']);
       $sStyleHidden_phanel_manos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_phanel_manos = 'display: none;';
   $sStyleReadInp_phanel_manos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['phanel_manos']) && $this->nmgp_cmp_readonly['phanel_manos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['phanel_manos']);
       $sStyleReadLab_phanel_manos = '';
       $sStyleReadInp_phanel_manos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['phanel_manos']) && $this->nmgp_cmp_hidden['phanel_manos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="phanel_manos" value="<?php echo $this->form_encode_input($phanel_manos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_phanel_manos_line" id="hidden_field_data_phanel_manos" style="<?php echo $sStyleHidden_phanel_manos; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_phanel_manos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_phanel_manos_label" style=""><span id="id_label_phanel_manos"><?php echo $this->nm_new_label['phanel_manos']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["phanel_manos"]) &&  $this->nmgp_cmp_readonly["phanel_manos"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_phanel_manos']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_phanel_manos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_phanel_manos']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_phanel_manos'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_phanel_manos']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_phanel_manos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_phanel_manos']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_phanel_manos'] = array(); 
    }
   $antecedentes_osteo_val_str = "''";
   if (!empty($this->antecedentes_osteo))
   {
       if (is_array($this->antecedentes_osteo))
       {
           $Tmp_array = $this->antecedentes_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_osteo);
       }
       $antecedentes_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_osteo_val_str)
          {
             $antecedentes_osteo_val_str .= ", ";
          }
          $antecedentes_osteo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_carga_val_str = "''";
   if (!empty($this->antecedentes_carga))
   {
       if (is_array($this->antecedentes_carga))
       {
           $Tmp_array = $this->antecedentes_carga;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_carga);
       }
       $antecedentes_carga_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_carga_val_str)
          {
             $antecedentes_carga_val_str .= ", ";
          }
          $antecedentes_carga_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $sintomas_val_str = "''";
   if (!empty($this->sintomas))
   {
       if (is_array($this->sintomas))
       {
           $Tmp_array = $this->sintomas;
       }
       else
       {
           $Tmp_array = explode(";", $this->sintomas);
       }
       $sintomas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sintomas_val_str)
          {
             $sintomas_val_str .= ", ";
          }
          $sintomas_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_positivo, resultado FROM gs_list_positivo  ORDER BY id_positivo";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_phanel_manos'][] = $rs->fields[0];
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
   $phanel_manos_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->phanel_manos_1))
          {
              foreach ($this->phanel_manos_1 as $tmp_phanel_manos)
              {
                  if (trim($tmp_phanel_manos) === trim($cadaselect[1])) { $phanel_manos_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->phanel_manos) === trim($cadaselect[1])) { $phanel_manos_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="phanel_manos" value="<?php echo $this->form_encode_input($phanel_manos) . "\">" . $phanel_manos_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_phanel_manos();
   $x = 0 ; 
   $phanel_manos_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->phanel_manos_1))
          {
              foreach ($this->phanel_manos_1 as $tmp_phanel_manos)
              {
                  if (trim($tmp_phanel_manos) === trim($cadaselect[1])) { $phanel_manos_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->phanel_manos) === trim($cadaselect[1])) { $phanel_manos_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_phanel_manos\" class=\"css_phanel_manos_line\" style=\"" .  $sStyleReadLab_phanel_manos . "\">" . $this->form_format_readonly("phanel_manos", $this->form_encode_input($phanel_manos_look)) . "</span><span id=\"id_read_off_phanel_manos\" class=\"css_read_off_phanel_manos css_phanel_manos_line\" style=\"" . $sStyleReadInp_phanel_manos . "\">";
   echo "<div id=\"idAjaxRadio_phanel_manos\" class=\"css_phanel_manos_line\" style=\"display: inline-block\">\r\n";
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
          echo "  <td class=\"scFormDataFontOdd css_phanel_manos_line\">\r\n";
          $tempOptionId = "id-opt-phanel_manos-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"phanel_manos\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-phanel_manos sc-ui-radio-phanel_manos\"";
          if (trim($this->phanel_manos) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->phanel_manos)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_phanel_manos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_phanel_manos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['phanelmanos_obs']))
    {
        $this->nm_new_label['phanelmanos_obs'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $phanelmanos_obs = $this->phanelmanos_obs;
   $sStyleHidden_phanelmanos_obs = '';
   if (isset($this->nmgp_cmp_hidden['phanelmanos_obs']) && $this->nmgp_cmp_hidden['phanelmanos_obs'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['phanelmanos_obs']);
       $sStyleHidden_phanelmanos_obs = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_phanelmanos_obs = 'display: none;';
   $sStyleReadInp_phanelmanos_obs = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['phanelmanos_obs']) && $this->nmgp_cmp_readonly['phanelmanos_obs'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['phanelmanos_obs']);
       $sStyleReadLab_phanelmanos_obs = '';
       $sStyleReadInp_phanelmanos_obs = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['phanelmanos_obs']) && $this->nmgp_cmp_hidden['phanelmanos_obs'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="phanelmanos_obs" value="<?php echo $this->form_encode_input($phanelmanos_obs) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_phanelmanos_obs_line" id="hidden_field_data_phanelmanos_obs" style="<?php echo $sStyleHidden_phanelmanos_obs; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_phanelmanos_obs_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_phanelmanos_obs_label" style=""><span id="id_label_phanelmanos_obs"><?php echo $this->nm_new_label['phanelmanos_obs']; ?></span></span><br>
<?php
$phanelmanos_obs_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($phanelmanos_obs));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["phanelmanos_obs"]) &&  $this->nmgp_cmp_readonly["phanelmanos_obs"] == "on") { 

 ?>
<input type="hidden" name="phanelmanos_obs" value="<?php echo $this->form_encode_input($phanelmanos_obs) . "\">" . $phanelmanos_obs_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_phanelmanos_obs" class="sc-ui-readonly-phanelmanos_obs css_phanelmanos_obs_line" style="<?php echo $sStyleReadLab_phanelmanos_obs; ?>"><?php echo $this->form_format_readonly("phanelmanos_obs", $this->form_encode_input($phanelmanos_obs_val)); ?></span><span id="id_read_off_phanelmanos_obs" class="css_read_off_phanelmanos_obs<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_phanelmanos_obs; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_phanelmanos_obs_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="phanelmanos_obs" id="id_sc_field_phanelmanos_obs" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $phanelmanos_obs; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_phanelmanos_obs_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_phanelmanos_obs_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['filkestein']))
    {
        $this->nm_new_label['filkestein'] = "Filkestein";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $filkestein = $this->filkestein;
   $sStyleHidden_filkestein = '';
   if (isset($this->nmgp_cmp_hidden['filkestein']) && $this->nmgp_cmp_hidden['filkestein'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['filkestein']);
       $sStyleHidden_filkestein = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_filkestein = 'display: none;';
   $sStyleReadInp_filkestein = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['filkestein']) && $this->nmgp_cmp_readonly['filkestein'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['filkestein']);
       $sStyleReadLab_filkestein = '';
       $sStyleReadInp_filkestein = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['filkestein']) && $this->nmgp_cmp_hidden['filkestein'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="filkestein" value="<?php echo $this->form_encode_input($filkestein) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_filkestein_line" id="hidden_field_data_filkestein" style="<?php echo $sStyleHidden_filkestein; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_filkestein_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_filkestein_label" style=""><span id="id_label_filkestein"><?php echo $this->nm_new_label['filkestein']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["filkestein"]) &&  $this->nmgp_cmp_readonly["filkestein"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_filkestein']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_filkestein'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_filkestein']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_filkestein'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_filkestein']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_filkestein'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_filkestein']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_filkestein'] = array(); 
    }
   $antecedentes_osteo_val_str = "''";
   if (!empty($this->antecedentes_osteo))
   {
       if (is_array($this->antecedentes_osteo))
       {
           $Tmp_array = $this->antecedentes_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_osteo);
       }
       $antecedentes_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_osteo_val_str)
          {
             $antecedentes_osteo_val_str .= ", ";
          }
          $antecedentes_osteo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_carga_val_str = "''";
   if (!empty($this->antecedentes_carga))
   {
       if (is_array($this->antecedentes_carga))
       {
           $Tmp_array = $this->antecedentes_carga;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_carga);
       }
       $antecedentes_carga_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_carga_val_str)
          {
             $antecedentes_carga_val_str .= ", ";
          }
          $antecedentes_carga_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $sintomas_val_str = "''";
   if (!empty($this->sintomas))
   {
       if (is_array($this->sintomas))
       {
           $Tmp_array = $this->sintomas;
       }
       else
       {
           $Tmp_array = explode(";", $this->sintomas);
       }
       $sintomas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sintomas_val_str)
          {
             $sintomas_val_str .= ", ";
          }
          $sintomas_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_positivo, resultado FROM gs_list_positivo  ORDER BY id_positivo";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_filkestein'][] = $rs->fields[0];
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
   $filkestein_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->filkestein_1))
          {
              foreach ($this->filkestein_1 as $tmp_filkestein)
              {
                  if (trim($tmp_filkestein) === trim($cadaselect[1])) { $filkestein_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->filkestein) === trim($cadaselect[1])) { $filkestein_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="filkestein" value="<?php echo $this->form_encode_input($filkestein) . "\">" . $filkestein_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_filkestein();
   $x = 0 ; 
   $filkestein_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->filkestein_1))
          {
              foreach ($this->filkestein_1 as $tmp_filkestein)
              {
                  if (trim($tmp_filkestein) === trim($cadaselect[1])) { $filkestein_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->filkestein) === trim($cadaselect[1])) { $filkestein_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_filkestein\" class=\"css_filkestein_line\" style=\"" .  $sStyleReadLab_filkestein . "\">" . $this->form_format_readonly("filkestein", $this->form_encode_input($filkestein_look)) . "</span><span id=\"id_read_off_filkestein\" class=\"css_read_off_filkestein css_filkestein_line\" style=\"" . $sStyleReadInp_filkestein . "\">";
   echo "<div id=\"idAjaxRadio_filkestein\" class=\"css_filkestein_line\" style=\"display: inline-block\">\r\n";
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
          echo "  <td class=\"scFormDataFontOdd css_filkestein_line\">\r\n";
          $tempOptionId = "id-opt-filkestein-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"filkestein\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-filkestein sc-ui-radio-filkestein\"";
          if (trim($this->filkestein) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->filkestein)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_filkestein_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_filkestein_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['filkestein_obs']))
    {
        $this->nm_new_label['filkestein_obs'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $filkestein_obs = $this->filkestein_obs;
   $sStyleHidden_filkestein_obs = '';
   if (isset($this->nmgp_cmp_hidden['filkestein_obs']) && $this->nmgp_cmp_hidden['filkestein_obs'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['filkestein_obs']);
       $sStyleHidden_filkestein_obs = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_filkestein_obs = 'display: none;';
   $sStyleReadInp_filkestein_obs = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['filkestein_obs']) && $this->nmgp_cmp_readonly['filkestein_obs'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['filkestein_obs']);
       $sStyleReadLab_filkestein_obs = '';
       $sStyleReadInp_filkestein_obs = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['filkestein_obs']) && $this->nmgp_cmp_hidden['filkestein_obs'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="filkestein_obs" value="<?php echo $this->form_encode_input($filkestein_obs) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_filkestein_obs_line" id="hidden_field_data_filkestein_obs" style="<?php echo $sStyleHidden_filkestein_obs; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_filkestein_obs_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_filkestein_obs_label" style=""><span id="id_label_filkestein_obs"><?php echo $this->nm_new_label['filkestein_obs']; ?></span></span><br>
<?php
$filkestein_obs_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($filkestein_obs));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["filkestein_obs"]) &&  $this->nmgp_cmp_readonly["filkestein_obs"] == "on") { 

 ?>
<input type="hidden" name="filkestein_obs" value="<?php echo $this->form_encode_input($filkestein_obs) . "\">" . $filkestein_obs_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_filkestein_obs" class="sc-ui-readonly-filkestein_obs css_filkestein_obs_line" style="<?php echo $sStyleReadLab_filkestein_obs; ?>"><?php echo $this->form_format_readonly("filkestein_obs", $this->form_encode_input($filkestein_obs_val)); ?></span><span id="id_read_off_filkestein_obs" class="css_read_off_filkestein_obs<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_filkestein_obs; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_filkestein_obs_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="filkestein_obs" id="id_sc_field_filkestein_obs" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $filkestein_obs; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_filkestein_obs_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_filkestein_obs_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['hombros']))
    {
        $this->nm_new_label['hombros'] = "Maniobras para Hombros";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $hombros = $this->hombros;
   $sStyleHidden_hombros = '';
   if (isset($this->nmgp_cmp_hidden['hombros']) && $this->nmgp_cmp_hidden['hombros'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['hombros']);
       $sStyleHidden_hombros = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_hombros = 'display: none;';
   $sStyleReadInp_hombros = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['hombros']) && $this->nmgp_cmp_readonly['hombros'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['hombros']);
       $sStyleReadLab_hombros = '';
       $sStyleReadInp_hombros = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['hombros']) && $this->nmgp_cmp_hidden['hombros'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="hombros" value="<?php echo $this->form_encode_input($hombros) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_hombros_line" id="hidden_field_data_hombros" style="<?php echo $sStyleHidden_hombros; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_hombros_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_hombros_label" style=""><span id="id_label_hombros"><?php echo $this->nm_new_label['hombros']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["hombros"]) &&  $this->nmgp_cmp_readonly["hombros"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_hombros']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_hombros'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_hombros']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_hombros'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_hombros']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_hombros'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_hombros']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_hombros'] = array(); 
    }
   $antecedentes_osteo_val_str = "''";
   if (!empty($this->antecedentes_osteo))
   {
       if (is_array($this->antecedentes_osteo))
       {
           $Tmp_array = $this->antecedentes_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_osteo);
       }
       $antecedentes_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_osteo_val_str)
          {
             $antecedentes_osteo_val_str .= ", ";
          }
          $antecedentes_osteo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_carga_val_str = "''";
   if (!empty($this->antecedentes_carga))
   {
       if (is_array($this->antecedentes_carga))
       {
           $Tmp_array = $this->antecedentes_carga;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_carga);
       }
       $antecedentes_carga_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_carga_val_str)
          {
             $antecedentes_carga_val_str .= ", ";
          }
          $antecedentes_carga_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $sintomas_val_str = "''";
   if (!empty($this->sintomas))
   {
       if (is_array($this->sintomas))
       {
           $Tmp_array = $this->sintomas;
       }
       else
       {
           $Tmp_array = explode(";", $this->sintomas);
       }
       $sintomas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sintomas_val_str)
          {
             $sintomas_val_str .= ", ";
          }
          $sintomas_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_positivo, resultado FROM gs_list_positivo  ORDER BY id_positivo";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_hombros'][] = $rs->fields[0];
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
   $hombros_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->hombros_1))
          {
              foreach ($this->hombros_1 as $tmp_hombros)
              {
                  if (trim($tmp_hombros) === trim($cadaselect[1])) { $hombros_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->hombros) === trim($cadaselect[1])) { $hombros_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="hombros" value="<?php echo $this->form_encode_input($hombros) . "\">" . $hombros_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_hombros();
   $x = 0 ; 
   $hombros_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->hombros_1))
          {
              foreach ($this->hombros_1 as $tmp_hombros)
              {
                  if (trim($tmp_hombros) === trim($cadaselect[1])) { $hombros_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->hombros) === trim($cadaselect[1])) { $hombros_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_hombros\" class=\"css_hombros_line\" style=\"" .  $sStyleReadLab_hombros . "\">" . $this->form_format_readonly("hombros", $this->form_encode_input($hombros_look)) . "</span><span id=\"id_read_off_hombros\" class=\"css_read_off_hombros css_hombros_line\" style=\"" . $sStyleReadInp_hombros . "\">";
   echo "<div id=\"idAjaxRadio_hombros\" class=\"css_hombros_line\" style=\"display: inline-block\">\r\n";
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
          echo "  <td class=\"scFormDataFontOdd css_hombros_line\">\r\n";
          $tempOptionId = "id-opt-hombros-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"hombros\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-hombros sc-ui-radio-hombros\"";
          if (trim($this->hombros) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->hombros)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_hombros_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_hombros_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['hombros_obs']))
    {
        $this->nm_new_label['hombros_obs'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $hombros_obs = $this->hombros_obs;
   $sStyleHidden_hombros_obs = '';
   if (isset($this->nmgp_cmp_hidden['hombros_obs']) && $this->nmgp_cmp_hidden['hombros_obs'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['hombros_obs']);
       $sStyleHidden_hombros_obs = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_hombros_obs = 'display: none;';
   $sStyleReadInp_hombros_obs = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['hombros_obs']) && $this->nmgp_cmp_readonly['hombros_obs'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['hombros_obs']);
       $sStyleReadLab_hombros_obs = '';
       $sStyleReadInp_hombros_obs = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['hombros_obs']) && $this->nmgp_cmp_hidden['hombros_obs'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="hombros_obs" value="<?php echo $this->form_encode_input($hombros_obs) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_hombros_obs_line" id="hidden_field_data_hombros_obs" style="<?php echo $sStyleHidden_hombros_obs; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_hombros_obs_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_hombros_obs_label" style=""><span id="id_label_hombros_obs"><?php echo $this->nm_new_label['hombros_obs']; ?></span></span><br>
<?php
$hombros_obs_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($hombros_obs));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["hombros_obs"]) &&  $this->nmgp_cmp_readonly["hombros_obs"] == "on") { 

 ?>
<input type="hidden" name="hombros_obs" value="<?php echo $this->form_encode_input($hombros_obs) . "\">" . $hombros_obs_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_hombros_obs" class="sc-ui-readonly-hombros_obs css_hombros_obs_line" style="<?php echo $sStyleReadLab_hombros_obs; ?>"><?php echo $this->form_format_readonly("hombros_obs", $this->form_encode_input($hombros_obs_val)); ?></span><span id="id_read_off_hombros_obs" class="css_read_off_hombros_obs<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_hombros_obs; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_hombros_obs_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="hombros_obs" id="id_sc_field_hombros_obs" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $hombros_obs; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_hombros_obs_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_hombros_obs_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['rodillas_cajon']))
    {
        $this->nm_new_label['rodillas_cajon'] = "Signo del Cajón Rodillas";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $rodillas_cajon = $this->rodillas_cajon;
   $sStyleHidden_rodillas_cajon = '';
   if (isset($this->nmgp_cmp_hidden['rodillas_cajon']) && $this->nmgp_cmp_hidden['rodillas_cajon'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['rodillas_cajon']);
       $sStyleHidden_rodillas_cajon = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_rodillas_cajon = 'display: none;';
   $sStyleReadInp_rodillas_cajon = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['rodillas_cajon']) && $this->nmgp_cmp_readonly['rodillas_cajon'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['rodillas_cajon']);
       $sStyleReadLab_rodillas_cajon = '';
       $sStyleReadInp_rodillas_cajon = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['rodillas_cajon']) && $this->nmgp_cmp_hidden['rodillas_cajon'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="rodillas_cajon" value="<?php echo $this->form_encode_input($rodillas_cajon) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_rodillas_cajon_line" id="hidden_field_data_rodillas_cajon" style="<?php echo $sStyleHidden_rodillas_cajon; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_rodillas_cajon_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_rodillas_cajon_label" style=""><span id="id_label_rodillas_cajon"><?php echo $this->nm_new_label['rodillas_cajon']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["rodillas_cajon"]) &&  $this->nmgp_cmp_readonly["rodillas_cajon"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_rodillas_cajon']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_rodillas_cajon'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_rodillas_cajon']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_rodillas_cajon'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_rodillas_cajon']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_rodillas_cajon'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_rodillas_cajon']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_rodillas_cajon'] = array(); 
    }
   $antecedentes_osteo_val_str = "''";
   if (!empty($this->antecedentes_osteo))
   {
       if (is_array($this->antecedentes_osteo))
       {
           $Tmp_array = $this->antecedentes_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_osteo);
       }
       $antecedentes_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_osteo_val_str)
          {
             $antecedentes_osteo_val_str .= ", ";
          }
          $antecedentes_osteo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_carga_val_str = "''";
   if (!empty($this->antecedentes_carga))
   {
       if (is_array($this->antecedentes_carga))
       {
           $Tmp_array = $this->antecedentes_carga;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_carga);
       }
       $antecedentes_carga_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_carga_val_str)
          {
             $antecedentes_carga_val_str .= ", ";
          }
          $antecedentes_carga_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $sintomas_val_str = "''";
   if (!empty($this->sintomas))
   {
       if (is_array($this->sintomas))
       {
           $Tmp_array = $this->sintomas;
       }
       else
       {
           $Tmp_array = explode(";", $this->sintomas);
       }
       $sintomas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sintomas_val_str)
          {
             $sintomas_val_str .= ", ";
          }
          $sintomas_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_positivo, resultado FROM gs_list_positivo  ORDER BY id_positivo";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_rodillas_cajon'][] = $rs->fields[0];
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
   $rodillas_cajon_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->rodillas_cajon_1))
          {
              foreach ($this->rodillas_cajon_1 as $tmp_rodillas_cajon)
              {
                  if (trim($tmp_rodillas_cajon) === trim($cadaselect[1])) { $rodillas_cajon_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->rodillas_cajon) === trim($cadaselect[1])) { $rodillas_cajon_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="rodillas_cajon" value="<?php echo $this->form_encode_input($rodillas_cajon) . "\">" . $rodillas_cajon_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_rodillas_cajon();
   $x = 0 ; 
   $rodillas_cajon_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->rodillas_cajon_1))
          {
              foreach ($this->rodillas_cajon_1 as $tmp_rodillas_cajon)
              {
                  if (trim($tmp_rodillas_cajon) === trim($cadaselect[1])) { $rodillas_cajon_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->rodillas_cajon) === trim($cadaselect[1])) { $rodillas_cajon_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_rodillas_cajon\" class=\"css_rodillas_cajon_line\" style=\"" .  $sStyleReadLab_rodillas_cajon . "\">" . $this->form_format_readonly("rodillas_cajon", $this->form_encode_input($rodillas_cajon_look)) . "</span><span id=\"id_read_off_rodillas_cajon\" class=\"css_read_off_rodillas_cajon css_rodillas_cajon_line\" style=\"" . $sStyleReadInp_rodillas_cajon . "\">";
   echo "<div id=\"idAjaxRadio_rodillas_cajon\" class=\"css_rodillas_cajon_line\" style=\"display: inline-block\">\r\n";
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
          echo "  <td class=\"scFormDataFontOdd css_rodillas_cajon_line\">\r\n";
          $tempOptionId = "id-opt-rodillas_cajon-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"rodillas_cajon\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-rodillas_cajon sc-ui-radio-rodillas_cajon\"";
          if (trim($this->rodillas_cajon) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->rodillas_cajon)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_rodillas_cajon_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_rodillas_cajon_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['rodillascajon_obs']))
    {
        $this->nm_new_label['rodillascajon_obs'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $rodillascajon_obs = $this->rodillascajon_obs;
   $sStyleHidden_rodillascajon_obs = '';
   if (isset($this->nmgp_cmp_hidden['rodillascajon_obs']) && $this->nmgp_cmp_hidden['rodillascajon_obs'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['rodillascajon_obs']);
       $sStyleHidden_rodillascajon_obs = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_rodillascajon_obs = 'display: none;';
   $sStyleReadInp_rodillascajon_obs = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['rodillascajon_obs']) && $this->nmgp_cmp_readonly['rodillascajon_obs'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['rodillascajon_obs']);
       $sStyleReadLab_rodillascajon_obs = '';
       $sStyleReadInp_rodillascajon_obs = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['rodillascajon_obs']) && $this->nmgp_cmp_hidden['rodillascajon_obs'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="rodillascajon_obs" value="<?php echo $this->form_encode_input($rodillascajon_obs) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_rodillascajon_obs_line" id="hidden_field_data_rodillascajon_obs" style="<?php echo $sStyleHidden_rodillascajon_obs; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_rodillascajon_obs_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_rodillascajon_obs_label" style=""><span id="id_label_rodillascajon_obs"><?php echo $this->nm_new_label['rodillascajon_obs']; ?></span></span><br>
<?php
$rodillascajon_obs_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($rodillascajon_obs));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["rodillascajon_obs"]) &&  $this->nmgp_cmp_readonly["rodillascajon_obs"] == "on") { 

 ?>
<input type="hidden" name="rodillascajon_obs" value="<?php echo $this->form_encode_input($rodillascajon_obs) . "\">" . $rodillascajon_obs_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_rodillascajon_obs" class="sc-ui-readonly-rodillascajon_obs css_rodillascajon_obs_line" style="<?php echo $sStyleReadLab_rodillascajon_obs; ?>"><?php echo $this->form_format_readonly("rodillascajon_obs", $this->form_encode_input($rodillascajon_obs_val)); ?></span><span id="id_read_off_rodillascajon_obs" class="css_read_off_rodillascajon_obs<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_rodillascajon_obs; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_rodillascajon_obs_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="rodillascajon_obs" id="id_sc_field_rodillascajon_obs" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $rodillascajon_obs; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_rodillascajon_obs_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_rodillascajon_obs_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['rodillas_bostezo']))
    {
        $this->nm_new_label['rodillas_bostezo'] = "Signo del Bostezo Rodillas";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $rodillas_bostezo = $this->rodillas_bostezo;
   $sStyleHidden_rodillas_bostezo = '';
   if (isset($this->nmgp_cmp_hidden['rodillas_bostezo']) && $this->nmgp_cmp_hidden['rodillas_bostezo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['rodillas_bostezo']);
       $sStyleHidden_rodillas_bostezo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_rodillas_bostezo = 'display: none;';
   $sStyleReadInp_rodillas_bostezo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['rodillas_bostezo']) && $this->nmgp_cmp_readonly['rodillas_bostezo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['rodillas_bostezo']);
       $sStyleReadLab_rodillas_bostezo = '';
       $sStyleReadInp_rodillas_bostezo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['rodillas_bostezo']) && $this->nmgp_cmp_hidden['rodillas_bostezo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="rodillas_bostezo" value="<?php echo $this->form_encode_input($rodillas_bostezo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_rodillas_bostezo_line" id="hidden_field_data_rodillas_bostezo" style="<?php echo $sStyleHidden_rodillas_bostezo; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_rodillas_bostezo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_rodillas_bostezo_label" style=""><span id="id_label_rodillas_bostezo"><?php echo $this->nm_new_label['rodillas_bostezo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["rodillas_bostezo"]) &&  $this->nmgp_cmp_readonly["rodillas_bostezo"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_rodillas_bostezo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_rodillas_bostezo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_rodillas_bostezo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_rodillas_bostezo'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_rodillas_bostezo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_rodillas_bostezo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_rodillas_bostezo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_rodillas_bostezo'] = array(); 
    }
   $antecedentes_osteo_val_str = "''";
   if (!empty($this->antecedentes_osteo))
   {
       if (is_array($this->antecedentes_osteo))
       {
           $Tmp_array = $this->antecedentes_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_osteo);
       }
       $antecedentes_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_osteo_val_str)
          {
             $antecedentes_osteo_val_str .= ", ";
          }
          $antecedentes_osteo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_carga_val_str = "''";
   if (!empty($this->antecedentes_carga))
   {
       if (is_array($this->antecedentes_carga))
       {
           $Tmp_array = $this->antecedentes_carga;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_carga);
       }
       $antecedentes_carga_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_carga_val_str)
          {
             $antecedentes_carga_val_str .= ", ";
          }
          $antecedentes_carga_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $sintomas_val_str = "''";
   if (!empty($this->sintomas))
   {
       if (is_array($this->sintomas))
       {
           $Tmp_array = $this->sintomas;
       }
       else
       {
           $Tmp_array = explode(";", $this->sintomas);
       }
       $sintomas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sintomas_val_str)
          {
             $sintomas_val_str .= ", ";
          }
          $sintomas_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_positivo, resultado FROM gs_list_positivo  ORDER BY id_positivo";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_rodillas_bostezo'][] = $rs->fields[0];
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
   $rodillas_bostezo_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->rodillas_bostezo_1))
          {
              foreach ($this->rodillas_bostezo_1 as $tmp_rodillas_bostezo)
              {
                  if (trim($tmp_rodillas_bostezo) === trim($cadaselect[1])) { $rodillas_bostezo_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->rodillas_bostezo) === trim($cadaselect[1])) { $rodillas_bostezo_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="rodillas_bostezo" value="<?php echo $this->form_encode_input($rodillas_bostezo) . "\">" . $rodillas_bostezo_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_rodillas_bostezo();
   $x = 0 ; 
   $rodillas_bostezo_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->rodillas_bostezo_1))
          {
              foreach ($this->rodillas_bostezo_1 as $tmp_rodillas_bostezo)
              {
                  if (trim($tmp_rodillas_bostezo) === trim($cadaselect[1])) { $rodillas_bostezo_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->rodillas_bostezo) === trim($cadaselect[1])) { $rodillas_bostezo_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_rodillas_bostezo\" class=\"css_rodillas_bostezo_line\" style=\"" .  $sStyleReadLab_rodillas_bostezo . "\">" . $this->form_format_readonly("rodillas_bostezo", $this->form_encode_input($rodillas_bostezo_look)) . "</span><span id=\"id_read_off_rodillas_bostezo\" class=\"css_read_off_rodillas_bostezo css_rodillas_bostezo_line\" style=\"" . $sStyleReadInp_rodillas_bostezo . "\">";
   echo "<div id=\"idAjaxRadio_rodillas_bostezo\" class=\"css_rodillas_bostezo_line\" style=\"display: inline-block\">\r\n";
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
          echo "  <td class=\"scFormDataFontOdd css_rodillas_bostezo_line\">\r\n";
          $tempOptionId = "id-opt-rodillas_bostezo-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"rodillas_bostezo\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-rodillas_bostezo sc-ui-radio-rodillas_bostezo\"";
          if (trim($this->rodillas_bostezo) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->rodillas_bostezo)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_rodillas_bostezo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_rodillas_bostezo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['rodillasostezo_obs']))
    {
        $this->nm_new_label['rodillasostezo_obs'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $rodillasostezo_obs = $this->rodillasostezo_obs;
   $sStyleHidden_rodillasostezo_obs = '';
   if (isset($this->nmgp_cmp_hidden['rodillasostezo_obs']) && $this->nmgp_cmp_hidden['rodillasostezo_obs'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['rodillasostezo_obs']);
       $sStyleHidden_rodillasostezo_obs = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_rodillasostezo_obs = 'display: none;';
   $sStyleReadInp_rodillasostezo_obs = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['rodillasostezo_obs']) && $this->nmgp_cmp_readonly['rodillasostezo_obs'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['rodillasostezo_obs']);
       $sStyleReadLab_rodillasostezo_obs = '';
       $sStyleReadInp_rodillasostezo_obs = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['rodillasostezo_obs']) && $this->nmgp_cmp_hidden['rodillasostezo_obs'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="rodillasostezo_obs" value="<?php echo $this->form_encode_input($rodillasostezo_obs) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_rodillasostezo_obs_line" id="hidden_field_data_rodillasostezo_obs" style="<?php echo $sStyleHidden_rodillasostezo_obs; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_rodillasostezo_obs_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_rodillasostezo_obs_label" style=""><span id="id_label_rodillasostezo_obs"><?php echo $this->nm_new_label['rodillasostezo_obs']; ?></span></span><br>
<?php
$rodillasostezo_obs_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($rodillasostezo_obs));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["rodillasostezo_obs"]) &&  $this->nmgp_cmp_readonly["rodillasostezo_obs"] == "on") { 

 ?>
<input type="hidden" name="rodillasostezo_obs" value="<?php echo $this->form_encode_input($rodillasostezo_obs) . "\">" . $rodillasostezo_obs_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_rodillasostezo_obs" class="sc-ui-readonly-rodillasostezo_obs css_rodillasostezo_obs_line" style="<?php echo $sStyleReadLab_rodillasostezo_obs; ?>"><?php echo $this->form_format_readonly("rodillasostezo_obs", $this->form_encode_input($rodillasostezo_obs_val)); ?></span><span id="id_read_off_rodillasostezo_obs" class="css_read_off_rodillasostezo_obs<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_rodillasostezo_obs; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_rodillasostezo_obs_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="rodillasostezo_obs" id="id_sc_field_rodillasostezo_obs" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $rodillasostezo_obs; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_rodillasostezo_obs_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_rodillasostezo_obs_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['lasegue']))
    {
        $this->nm_new_label['lasegue'] = "Signo de Lasegue";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $lasegue = $this->lasegue;
   $sStyleHidden_lasegue = '';
   if (isset($this->nmgp_cmp_hidden['lasegue']) && $this->nmgp_cmp_hidden['lasegue'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['lasegue']);
       $sStyleHidden_lasegue = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_lasegue = 'display: none;';
   $sStyleReadInp_lasegue = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['lasegue']) && $this->nmgp_cmp_readonly['lasegue'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['lasegue']);
       $sStyleReadLab_lasegue = '';
       $sStyleReadInp_lasegue = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['lasegue']) && $this->nmgp_cmp_hidden['lasegue'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="lasegue" value="<?php echo $this->form_encode_input($lasegue) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_lasegue_line" id="hidden_field_data_lasegue" style="<?php echo $sStyleHidden_lasegue; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_lasegue_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_lasegue_label" style=""><span id="id_label_lasegue"><?php echo $this->nm_new_label['lasegue']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["lasegue"]) &&  $this->nmgp_cmp_readonly["lasegue"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_lasegue']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_lasegue'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_lasegue']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_lasegue'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_lasegue']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_lasegue'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_lasegue']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_lasegue'] = array(); 
    }
   $antecedentes_osteo_val_str = "''";
   if (!empty($this->antecedentes_osteo))
   {
       if (is_array($this->antecedentes_osteo))
       {
           $Tmp_array = $this->antecedentes_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_osteo);
       }
       $antecedentes_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_osteo_val_str)
          {
             $antecedentes_osteo_val_str .= ", ";
          }
          $antecedentes_osteo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_carga_val_str = "''";
   if (!empty($this->antecedentes_carga))
   {
       if (is_array($this->antecedentes_carga))
       {
           $Tmp_array = $this->antecedentes_carga;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_carga);
       }
       $antecedentes_carga_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_carga_val_str)
          {
             $antecedentes_carga_val_str .= ", ";
          }
          $antecedentes_carga_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $sintomas_val_str = "''";
   if (!empty($this->sintomas))
   {
       if (is_array($this->sintomas))
       {
           $Tmp_array = $this->sintomas;
       }
       else
       {
           $Tmp_array = explode(";", $this->sintomas);
       }
       $sintomas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sintomas_val_str)
          {
             $sintomas_val_str .= ", ";
          }
          $sintomas_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_positivo, resultado FROM gs_list_positivo  ORDER BY id_positivo";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_lasegue'][] = $rs->fields[0];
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
   $lasegue_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->lasegue_1))
          {
              foreach ($this->lasegue_1 as $tmp_lasegue)
              {
                  if (trim($tmp_lasegue) === trim($cadaselect[1])) { $lasegue_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->lasegue) === trim($cadaselect[1])) { $lasegue_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="lasegue" value="<?php echo $this->form_encode_input($lasegue) . "\">" . $lasegue_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_lasegue();
   $x = 0 ; 
   $lasegue_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->lasegue_1))
          {
              foreach ($this->lasegue_1 as $tmp_lasegue)
              {
                  if (trim($tmp_lasegue) === trim($cadaselect[1])) { $lasegue_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->lasegue) === trim($cadaselect[1])) { $lasegue_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_lasegue\" class=\"css_lasegue_line\" style=\"" .  $sStyleReadLab_lasegue . "\">" . $this->form_format_readonly("lasegue", $this->form_encode_input($lasegue_look)) . "</span><span id=\"id_read_off_lasegue\" class=\"css_read_off_lasegue css_lasegue_line\" style=\"" . $sStyleReadInp_lasegue . "\">";
   echo "<div id=\"idAjaxRadio_lasegue\" class=\"css_lasegue_line\" style=\"display: inline-block\">\r\n";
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
          echo "  <td class=\"scFormDataFontOdd css_lasegue_line\">\r\n";
          $tempOptionId = "id-opt-lasegue-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"lasegue\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-lasegue sc-ui-radio-lasegue\"";
          if (trim($this->lasegue) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->lasegue)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_lasegue_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_lasegue_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['lasegue_obs']))
    {
        $this->nm_new_label['lasegue_obs'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $lasegue_obs = $this->lasegue_obs;
   $sStyleHidden_lasegue_obs = '';
   if (isset($this->nmgp_cmp_hidden['lasegue_obs']) && $this->nmgp_cmp_hidden['lasegue_obs'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['lasegue_obs']);
       $sStyleHidden_lasegue_obs = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_lasegue_obs = 'display: none;';
   $sStyleReadInp_lasegue_obs = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['lasegue_obs']) && $this->nmgp_cmp_readonly['lasegue_obs'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['lasegue_obs']);
       $sStyleReadLab_lasegue_obs = '';
       $sStyleReadInp_lasegue_obs = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['lasegue_obs']) && $this->nmgp_cmp_hidden['lasegue_obs'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="lasegue_obs" value="<?php echo $this->form_encode_input($lasegue_obs) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_lasegue_obs_line" id="hidden_field_data_lasegue_obs" style="<?php echo $sStyleHidden_lasegue_obs; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_lasegue_obs_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_lasegue_obs_label" style=""><span id="id_label_lasegue_obs"><?php echo $this->nm_new_label['lasegue_obs']; ?></span></span><br>
<?php
$lasegue_obs_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($lasegue_obs));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["lasegue_obs"]) &&  $this->nmgp_cmp_readonly["lasegue_obs"] == "on") { 

 ?>
<input type="hidden" name="lasegue_obs" value="<?php echo $this->form_encode_input($lasegue_obs) . "\">" . $lasegue_obs_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_lasegue_obs" class="sc-ui-readonly-lasegue_obs css_lasegue_obs_line" style="<?php echo $sStyleReadLab_lasegue_obs; ?>"><?php echo $this->form_format_readonly("lasegue_obs", $this->form_encode_input($lasegue_obs_val)); ?></span><span id="id_read_off_lasegue_obs" class="css_read_off_lasegue_obs<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_lasegue_obs; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_lasegue_obs_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="lasegue_obs" id="id_sc_field_lasegue_obs" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $lasegue_obs; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_lasegue_obs_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_lasegue_obs_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_lasegue_obs_dumb = ('' == $sStyleHidden_lasegue_obs) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_lasegue_obs_dumb" style="<?php echo $sStyleHidden_lasegue_obs_dumb; ?>"></TD>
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
    if (!isset($this->nm_new_label['resultado_examen']))
    {
        $this->nm_new_label['resultado_examen'] = "Resultado Examen";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $resultado_examen = $this->resultado_examen;
   $sStyleHidden_resultado_examen = '';
   if (isset($this->nmgp_cmp_hidden['resultado_examen']) && $this->nmgp_cmp_hidden['resultado_examen'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['resultado_examen']);
       $sStyleHidden_resultado_examen = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_resultado_examen = 'display: none;';
   $sStyleReadInp_resultado_examen = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['resultado_examen']) && $this->nmgp_cmp_readonly['resultado_examen'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['resultado_examen']);
       $sStyleReadLab_resultado_examen = '';
       $sStyleReadInp_resultado_examen = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['resultado_examen']) && $this->nmgp_cmp_hidden['resultado_examen'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="resultado_examen" value="<?php echo $this->form_encode_input($resultado_examen) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_resultado_examen_line" id="hidden_field_data_resultado_examen" style="<?php echo $sStyleHidden_resultado_examen; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_resultado_examen_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_resultado_examen_label" style=""><span id="id_label_resultado_examen"><?php echo $this->nm_new_label['resultado_examen']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["resultado_examen"]) &&  $this->nmgp_cmp_readonly["resultado_examen"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_resultado_examen']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_resultado_examen'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_resultado_examen']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_resultado_examen'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_resultado_examen']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_resultado_examen'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_resultado_examen']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_resultado_examen'] = array(); 
    }
   $antecedentes_osteo_val_str = "''";
   if (!empty($this->antecedentes_osteo))
   {
       if (is_array($this->antecedentes_osteo))
       {
           $Tmp_array = $this->antecedentes_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_osteo);
       }
       $antecedentes_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_osteo_val_str)
          {
             $antecedentes_osteo_val_str .= ", ";
          }
          $antecedentes_osteo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_carga_val_str = "''";
   if (!empty($this->antecedentes_carga))
   {
       if (is_array($this->antecedentes_carga))
       {
           $Tmp_array = $this->antecedentes_carga;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_carga);
       }
       $antecedentes_carga_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_carga_val_str)
          {
             $antecedentes_carga_val_str .= ", ";
          }
          $antecedentes_carga_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $sintomas_val_str = "''";
   if (!empty($this->sintomas))
   {
       if (is_array($this->sintomas))
       {
           $Tmp_array = $this->sintomas;
       }
       else
       {
           $Tmp_array = explode(";", $this->sintomas);
       }
       $sintomas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sintomas_val_str)
          {
             $sintomas_val_str .= ", ";
          }
          $sintomas_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_normalidad, estado FROM gs_list_normalidad  ORDER BY id_normalidad ASC";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['Lookup_resultado_examen'][] = $rs->fields[0];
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
   $resultado_examen_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->resultado_examen_1))
          {
              foreach ($this->resultado_examen_1 as $tmp_resultado_examen)
              {
                  if (trim($tmp_resultado_examen) === trim($cadaselect[1])) { $resultado_examen_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->resultado_examen) === trim($cadaselect[1])) { $resultado_examen_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="resultado_examen" value="<?php echo $this->form_encode_input($resultado_examen) . "\">" . $resultado_examen_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_resultado_examen();
   $x = 0 ; 
   $resultado_examen_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->resultado_examen_1))
          {
              foreach ($this->resultado_examen_1 as $tmp_resultado_examen)
              {
                  if (trim($tmp_resultado_examen) === trim($cadaselect[1])) { $resultado_examen_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->resultado_examen) === trim($cadaselect[1])) { $resultado_examen_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_resultado_examen\" class=\"css_resultado_examen_line\" style=\"" .  $sStyleReadLab_resultado_examen . "\">" . $this->form_format_readonly("resultado_examen", $this->form_encode_input($resultado_examen_look)) . "</span><span id=\"id_read_off_resultado_examen\" class=\"css_read_off_resultado_examen css_resultado_examen_line\" style=\"" . $sStyleReadInp_resultado_examen . "\">";
   echo "<div id=\"idAjaxRadio_resultado_examen\" class=\"css_resultado_examen_line\" style=\"display: inline-block\">\r\n";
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
          echo "  <td class=\"scFormDataFontOdd css_resultado_examen_line\">\r\n";
          $tempOptionId = "id-opt-resultado_examen-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"resultado_examen\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-resultado_examen sc-ui-radio-resultado_examen\"";
          if (trim($this->resultado_examen) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->resultado_examen)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_resultado_examen_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_resultado_examen_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_resultado_examen_dumb = ('' == $sStyleHidden_resultado_examen) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_resultado_examen_dumb" style="<?php echo $sStyleHidden_resultado_examen_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont">OBSERVACIONES</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['observaciones']))
    {
        $this->nm_new_label['observaciones'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $observaciones = $this->observaciones;
   $sStyleHidden_observaciones = '';
   if (isset($this->nmgp_cmp_hidden['observaciones']) && $this->nmgp_cmp_hidden['observaciones'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['observaciones']);
       $sStyleHidden_observaciones = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_observaciones = 'display: none;';
   $sStyleReadInp_observaciones = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['observaciones']) && $this->nmgp_cmp_readonly['observaciones'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['observaciones']);
       $sStyleReadLab_observaciones = '';
       $sStyleReadInp_observaciones = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['observaciones']) && $this->nmgp_cmp_hidden['observaciones'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="observaciones" value="<?php echo $this->form_encode_input($observaciones) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_observaciones_line" id="hidden_field_data_observaciones" style="<?php echo $sStyleHidden_observaciones; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_observaciones_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_observaciones_label" style=""><span id="id_label_observaciones"><?php echo $this->nm_new_label['observaciones']; ?></span></span><br>
<?php
$observaciones_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($observaciones));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["observaciones"]) &&  $this->nmgp_cmp_readonly["observaciones"] == "on") { 

 ?>
<input type="hidden" name="observaciones" value="<?php echo $this->form_encode_input($observaciones) . "\">" . $observaciones_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_observaciones" class="sc-ui-readonly-observaciones css_observaciones_line" style="<?php echo $sStyleReadLab_observaciones; ?>"><?php echo $this->form_format_readonly("observaciones", $this->form_encode_input($observaciones_val)); ?></span><span id="id_read_off_observaciones" class="css_read_off_observaciones<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_observaciones; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_observaciones_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="observaciones" id="id_sc_field_observaciones" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 100, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $observaciones; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_observaciones_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_observaciones_text"></span></td></tr></table></td></tr></table> </TD>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['run_iframe'] != "R")
{
    $NM_btn = false;
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['first'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "binicio", "scBtnFn_sys_format_ini()", "scBtnFn_sys_format_ini()", "sc_b_ini_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-21", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['back'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bretorna", "scBtnFn_sys_format_ret()", "scBtnFn_sys_format_ret()", "sc_b_ret_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-22", "", "");?>
 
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
       <?php echo nmButtonOutput($this->arr_buttons, "bavanca", "scBtnFn_sys_format_ava()", "scBtnFn_sys_format_ava()", "sc_b_avc_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-23", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['last'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bfinal", "scBtnFn_sys_format_fim()", "scBtnFn_sys_format_fim()", "sc_b_fim_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-24", "", "");?>
 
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['run_iframe'] != "R")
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
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['run_iframe'] != "F") { if ('parcial' == $this->form_paginacao) {?><script>summary_atualiza(<?php echo ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['reg_start'] + 1). ", " . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['reg_qtd'] . ", " . ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['total'] + 1)?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['run_iframe'] != "F") { if ('total' == $this->form_paginacao) {?><script>summary_atualiza(1, <?php echo $this->sc_max_reg . ", " . $this->sc_max_reg?>);</script><?php }} ?>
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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("gs_form_osteomuscular_mob");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("gs_form_osteomuscular_mob");
 parent.scAjaxDetailHeight("gs_form_osteomuscular_mob", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("gs_form_osteomuscular_mob", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("gs_form_osteomuscular_mob", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['sc_modal'])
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
	function scBtnFn_sys_format_hlp() {
		if ($("#sc_b_hlp_t").length && $("#sc_b_hlp_t").is(":visible")) {
			window.open('<?php echo $this->url_webhelp; ?>', '', 'resizable, scrollbars'); 
			 return;
		}
	}
	function scBtnFn_sys_format_sai() {
		if ($("#sc_b_sai_t.sc-unique-btn-1").length && $("#sc_b_sai_t.sc-unique-btn-1").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-2").length && $("#sc_b_sai_t.sc-unique-btn-2").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-3").length && $("#sc_b_sai_t.sc-unique-btn-3").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-16").length && $("#sc_b_sai_t.sc-unique-btn-16").is(":visible")) {
			scFormClose_F5('<?php echo $nm_url_saida; ?>');
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-17").length && $("#sc_b_sai_t.sc-unique-btn-17").is(":visible")) {
			scFormClose_F5('<?php echo $nm_url_saida; ?>');
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-18").length && $("#sc_b_sai_t.sc-unique-btn-18").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-19").length && $("#sc_b_sai_t.sc-unique-btn-19").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-20").length && $("#sc_b_sai_t.sc-unique-btn-20").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
	}
	function scBtnFn_sys_format_ini() {
		if ($("#sc_b_ini_b.sc-unique-btn-4").length && $("#sc_b_ini_b.sc-unique-btn-4").is(":visible")) {
			nm_move ('inicio');
			 return;
		}
		if ($("#sc_b_ini_b.sc-unique-btn-21").length && $("#sc_b_ini_b.sc-unique-btn-21").is(":visible")) {
			nm_move ('inicio');
			 return;
		}
	}
	function scBtnFn_sys_format_ret() {
		if ($("#sc_b_ret_b.sc-unique-btn-5").length && $("#sc_b_ret_b.sc-unique-btn-5").is(":visible")) {
			nm_move ('retorna');
			 return;
		}
		if ($("#sc_b_ret_b.sc-unique-btn-22").length && $("#sc_b_ret_b.sc-unique-btn-22").is(":visible")) {
			nm_move ('retorna');
			 return;
		}
	}
	function scBtnFn_sys_format_ava() {
		if ($("#sc_b_avc_b.sc-unique-btn-6").length && $("#sc_b_avc_b.sc-unique-btn-6").is(":visible")) {
			nm_move ('avanca');
			 return;
		}
		if ($("#sc_b_avc_b.sc-unique-btn-23").length && $("#sc_b_avc_b.sc-unique-btn-23").is(":visible")) {
			nm_move ('avanca');
			 return;
		}
	}
	function scBtnFn_sys_format_fim() {
		if ($("#sc_b_fim_b.sc-unique-btn-7").length && $("#sc_b_fim_b.sc-unique-btn-7").is(":visible")) {
			nm_move ('final');
			 return;
		}
		if ($("#sc_b_fim_b.sc-unique-btn-24").length && $("#sc_b_fim_b.sc-unique-btn-24").is(":visible")) {
			nm_move ('final');
			 return;
		}
	}
	function scBtnFn_sys_format_alt() {
		if ($("#sc_b_upd_b.sc-unique-btn-8").length && $("#sc_b_upd_b.sc-unique-btn-8").is(":visible")) {
			nm_atualiza ('alterar');
			 return;
		}
		if ($("#sc_b_upd_t.sc-unique-btn-12").length && $("#sc_b_upd_t.sc-unique-btn-12").is(":visible")) {
			nm_atualiza ('alterar');
			 return;
		}
	}
	function scBtnFn_sys_format_inc() {
		if ($("#sc_b_new_t.sc-unique-btn-9").length && $("#sc_b_new_t.sc-unique-btn-9").is(":visible")) {
			nm_move ('novo');
			 return;
		}
		if ($("#sc_b_ins_t.sc-unique-btn-10").length && $("#sc_b_ins_t.sc-unique-btn-10").is(":visible")) {
			nm_atualiza ('incluir');
			 return;
		}
	}
	function scBtnFn_sys_format_cnl() {
		if ($("#sc_b_sai_t.sc-unique-btn-11").length && $("#sc_b_sai_t.sc-unique-btn-11").is(":visible")) {
			<?php echo $this->NM_cancel_insert_new ?> document.F5.submit();
			 return;
		}
	}
	function scBtnFn_sys_format_exc() {
		if ($("#sc_b_del_t.sc-unique-btn-13").length && $("#sc_b_del_t.sc-unique-btn-13").is(":visible")) {
			nm_atualiza ('excluir');
			 return;
		}
	}
	function scBtnFn_sys_separator() {
		if ($("#sys_separator.sc-unique-btn-14").length && $("#sys_separator.sc-unique-btn-14").is(":visible")) {
			return false;
			 return;
		}
	}
	function scBtnFn_sys_format_copy() {
		if ($("#sc_b_clone_t.sc-unique-btn-15").length && $("#sc_b_clone_t.sc-unique-btn-15").is(":visible")) {
			nm_move ('clone');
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
$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_osteomuscular_mob']['buttonStatus'] = $this->nmgp_botoes;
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
