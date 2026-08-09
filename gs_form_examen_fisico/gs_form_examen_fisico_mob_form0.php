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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("" . $_SESSION['nom_paciente'] . ""); } else { echo strip_tags("" . $_SESSION['nom_paciente'] . ""); } ?></TITLE>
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>gs_form_examen_fisico/gs_form_examen_fisico_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("gs_form_examen_fisico_mob_sajax_js.php");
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

include_once('gs_form_examen_fisico_mob_jquery.php');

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
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['recarga'];
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
    $remove_border = '';
    $vertical_center = '';
?>
<body class="scFormPage" style="<?php echo $remove_margin . $str_iframe_body . $vertical_center; ?>">
<?php

if (isset($_SESSION['scriptcase']['gs_form_examen_fisico']['error_buffer']) && '' != $_SESSION['scriptcase']['gs_form_examen_fisico']['error_buffer'])
{
    echo $_SESSION['scriptcase']['gs_form_examen_fisico']['error_buffer'];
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
 include_once("gs_form_examen_fisico_mob_js0.php");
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
               action="gs_form_examen_fisico_mob.php" 
               target="_self">
<input type="hidden" name="nmgp_url_saida" value="">
<?php
if ('novo' == $this->nmgp_opcao || 'incluir' == $this->nmgp_opcao)
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['insert_validation'] = md5(time() . rand(1, 99999));
?>
<input type="hidden" name="nmgp_ins_valid" value="<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['insert_validation']; ?>">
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
$_SESSION['scriptcase']['error_span_title']['gs_form_examen_fisico_mob'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['gs_form_examen_fisico_mob'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['run_iframe'] != "R")
{
    $NM_btn = false;
      if ($this->nmgp_botoes['qsearch'] == "on" && $opcao_botoes != "novo")
      {
          $OPC_cmp = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['fast_search'][0] : "";
          $OPC_arg = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['fast_search'][1] : "";
          $OPC_dat = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['fast_search'][2] : "";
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
    if (($opcao_botoes == "novo") && (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && ($nm_apl_dependente != 1 || $this->nm_Start_new) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['run_iframe'] != "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = (($this->nm_flag_saida_novo == "S" || ($this->nm_Start_new && !$this->aba_iframe)) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-16", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['run_iframe'] == "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = ($this->nm_flag_saida_novo == "S" && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-17", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-18", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-19", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['empty_filter'] = true;
       }
  }
?>
<script type="text/javascript">
var pag_ativa = "gs_form_examen_fisico_mob_form0";
</script>
<ul class="scTabLine sc-ui-page-tab-line">
<?php
    $this->tabCssClass = array(
        'gs_form_examen_fisico_mob_form0' => array(
            'title' => "Examen Fisico",
            'class' => $nmgp_num_form == "gs_form_examen_fisico_mob_form0" ? "scTabActive" : "scTabInactive",
        ),
        'gs_form_examen_fisico_mob_form1' => array(
            'title' => "Examen de Alturas",
            'class' => $nmgp_num_form == "gs_form_examen_fisico_mob_form1" ? "scTabActive" : "scTabInactive",
        ),
        'gs_form_examen_fisico_mob_form2' => array(
            'title' => "Examen Osteomuscular",
            'class' => $nmgp_num_form == "gs_form_examen_fisico_mob_form2" ? "scTabActive" : "scTabInactive",
        ),
    );
        if (!empty($this->Ini->nm_hidden_pages)) {
                foreach ($this->Ini->nm_hidden_pages as $pageName => $pageStatus) {
                        if ('Examen Fisico' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['gs_form_examen_fisico_mob_form0']['class'] = 'scTabInactive';
                        }
                        if ('Examen de Alturas' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['gs_form_examen_fisico_mob_form1']['class'] = 'scTabInactive';
                        }
                        if ('Examen Osteomuscular' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['gs_form_examen_fisico_mob_form2']['class'] = 'scTabInactive';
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
    $css_celula = $this->tabCssClass["gs_form_examen_fisico_mob_form0"]['class'];
?>
   <li id="id_gs_form_examen_fisico_mob_form0" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('gs_form_examen_fisico_mob_form0')">
     Examen Fisico
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["gs_form_examen_fisico_mob_form1"]['class'];
?>
   <li id="id_gs_form_examen_fisico_mob_form1" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('gs_form_examen_fisico_mob_form1')">
     Examen de Alturas
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["gs_form_examen_fisico_mob_form2"]['class'];
?>
   <li id="id_gs_form_examen_fisico_mob_form2" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('gs_form_examen_fisico_mob_form2')">
     Examen Osteomuscular
    </a>
   </li>
</ul>
<div style='clear:both'></div>
</td></tr> 
<tr><td style="padding: 0px">
<div id="gs_form_examen_fisico_mob_form0" style='display: none; width: 1px; height: 0px; overflow: scroll'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_0"><!-- bloco_c -->
<?php
   if (!isset($this->nmgp_cmp_hidden['id_examenfisico']))
   {
       $this->nmgp_cmp_hidden['id_examenfisico'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['consulta']))
   {
       $this->nmgp_cmp_hidden['consulta'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['control']))
   {
       $this->nmgp_cmp_hidden['control'] = 'off';
   }
?>
<TABLE align="center" id="hidden_bloco_0" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">Signos VItales</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['sv_presion_sistolica']))
    {
        $this->nm_new_label['sv_presion_sistolica'] = "Presión sistólica (mm/Hg)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $sv_presion_sistolica = $this->sv_presion_sistolica;
   $sStyleHidden_sv_presion_sistolica = '';
   if (isset($this->nmgp_cmp_hidden['sv_presion_sistolica']) && $this->nmgp_cmp_hidden['sv_presion_sistolica'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['sv_presion_sistolica']);
       $sStyleHidden_sv_presion_sistolica = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_sv_presion_sistolica = 'display: none;';
   $sStyleReadInp_sv_presion_sistolica = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['sv_presion_sistolica']) && $this->nmgp_cmp_readonly['sv_presion_sistolica'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['sv_presion_sistolica']);
       $sStyleReadLab_sv_presion_sistolica = '';
       $sStyleReadInp_sv_presion_sistolica = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['sv_presion_sistolica']) && $this->nmgp_cmp_hidden['sv_presion_sistolica'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="sv_presion_sistolica" value="<?php echo $this->form_encode_input($sv_presion_sistolica) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_sv_presion_sistolica_line" id="hidden_field_data_sv_presion_sistolica" style="<?php echo $sStyleHidden_sv_presion_sistolica; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_sv_presion_sistolica_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_sv_presion_sistolica_label" style=""><span id="id_label_sv_presion_sistolica"><?php echo $this->nm_new_label['sv_presion_sistolica']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['php_cmp_required']['sv_presion_sistolica']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['php_cmp_required']['sv_presion_sistolica'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["sv_presion_sistolica"]) &&  $this->nmgp_cmp_readonly["sv_presion_sistolica"] == "on") { 

 ?>
<input type="hidden" name="sv_presion_sistolica" value="<?php echo $this->form_encode_input($sv_presion_sistolica) . "\">" . $sv_presion_sistolica . ""; ?>
<?php } else { ?>
<span id="id_read_on_sv_presion_sistolica" class="sc-ui-readonly-sv_presion_sistolica css_sv_presion_sistolica_line" style="<?php echo $sStyleReadLab_sv_presion_sistolica; ?>"><?php echo $this->form_format_readonly("sv_presion_sistolica", $this->form_encode_input($this->sv_presion_sistolica)); ?></span><span id="id_read_off_sv_presion_sistolica" class="css_read_off_sv_presion_sistolica<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_sv_presion_sistolica; ?>">
 <input class="sc-js-input scFormObjectOdd css_sv_presion_sistolica_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_sv_presion_sistolica" type=text name="sv_presion_sistolica" value="<?php echo $this->form_encode_input($sv_presion_sistolica) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['sv_presion_sistolica']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['sv_presion_sistolica']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['sv_presion_sistolica']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_sv_presion_sistolica_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_sv_presion_sistolica_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['sv_presion_diastolica']))
    {
        $this->nm_new_label['sv_presion_diastolica'] = "Presión diastólica (mm/Hg)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $sv_presion_diastolica = $this->sv_presion_diastolica;
   $sStyleHidden_sv_presion_diastolica = '';
   if (isset($this->nmgp_cmp_hidden['sv_presion_diastolica']) && $this->nmgp_cmp_hidden['sv_presion_diastolica'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['sv_presion_diastolica']);
       $sStyleHidden_sv_presion_diastolica = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_sv_presion_diastolica = 'display: none;';
   $sStyleReadInp_sv_presion_diastolica = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['sv_presion_diastolica']) && $this->nmgp_cmp_readonly['sv_presion_diastolica'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['sv_presion_diastolica']);
       $sStyleReadLab_sv_presion_diastolica = '';
       $sStyleReadInp_sv_presion_diastolica = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['sv_presion_diastolica']) && $this->nmgp_cmp_hidden['sv_presion_diastolica'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="sv_presion_diastolica" value="<?php echo $this->form_encode_input($sv_presion_diastolica) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_sv_presion_diastolica_line" id="hidden_field_data_sv_presion_diastolica" style="<?php echo $sStyleHidden_sv_presion_diastolica; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_sv_presion_diastolica_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_sv_presion_diastolica_label" style=""><span id="id_label_sv_presion_diastolica"><?php echo $this->nm_new_label['sv_presion_diastolica']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['php_cmp_required']['sv_presion_diastolica']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['php_cmp_required']['sv_presion_diastolica'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["sv_presion_diastolica"]) &&  $this->nmgp_cmp_readonly["sv_presion_diastolica"] == "on") { 

 ?>
<input type="hidden" name="sv_presion_diastolica" value="<?php echo $this->form_encode_input($sv_presion_diastolica) . "\">" . $sv_presion_diastolica . ""; ?>
<?php } else { ?>
<span id="id_read_on_sv_presion_diastolica" class="sc-ui-readonly-sv_presion_diastolica css_sv_presion_diastolica_line" style="<?php echo $sStyleReadLab_sv_presion_diastolica; ?>"><?php echo $this->form_format_readonly("sv_presion_diastolica", $this->form_encode_input($this->sv_presion_diastolica)); ?></span><span id="id_read_off_sv_presion_diastolica" class="css_read_off_sv_presion_diastolica<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_sv_presion_diastolica; ?>">
 <input class="sc-js-input scFormObjectOdd css_sv_presion_diastolica_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_sv_presion_diastolica" type=text name="sv_presion_diastolica" value="<?php echo $this->form_encode_input($sv_presion_diastolica) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['sv_presion_diastolica']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['sv_presion_diastolica']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['sv_presion_diastolica']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_sv_presion_diastolica_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_sv_presion_diastolica_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['sv_frec_respiratoria']))
    {
        $this->nm_new_label['sv_frec_respiratoria'] = "Frecuencia respiratoria";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $sv_frec_respiratoria = $this->sv_frec_respiratoria;
   $sStyleHidden_sv_frec_respiratoria = '';
   if (isset($this->nmgp_cmp_hidden['sv_frec_respiratoria']) && $this->nmgp_cmp_hidden['sv_frec_respiratoria'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['sv_frec_respiratoria']);
       $sStyleHidden_sv_frec_respiratoria = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_sv_frec_respiratoria = 'display: none;';
   $sStyleReadInp_sv_frec_respiratoria = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['sv_frec_respiratoria']) && $this->nmgp_cmp_readonly['sv_frec_respiratoria'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['sv_frec_respiratoria']);
       $sStyleReadLab_sv_frec_respiratoria = '';
       $sStyleReadInp_sv_frec_respiratoria = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['sv_frec_respiratoria']) && $this->nmgp_cmp_hidden['sv_frec_respiratoria'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="sv_frec_respiratoria" value="<?php echo $this->form_encode_input($sv_frec_respiratoria) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_sv_frec_respiratoria_line" id="hidden_field_data_sv_frec_respiratoria" style="<?php echo $sStyleHidden_sv_frec_respiratoria; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_sv_frec_respiratoria_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_sv_frec_respiratoria_label" style=""><span id="id_label_sv_frec_respiratoria"><?php echo $this->nm_new_label['sv_frec_respiratoria']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['php_cmp_required']['sv_frec_respiratoria']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['php_cmp_required']['sv_frec_respiratoria'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["sv_frec_respiratoria"]) &&  $this->nmgp_cmp_readonly["sv_frec_respiratoria"] == "on") { 

 ?>
<input type="hidden" name="sv_frec_respiratoria" value="<?php echo $this->form_encode_input($sv_frec_respiratoria) . "\">" . $sv_frec_respiratoria . ""; ?>
<?php } else { ?>
<span id="id_read_on_sv_frec_respiratoria" class="sc-ui-readonly-sv_frec_respiratoria css_sv_frec_respiratoria_line" style="<?php echo $sStyleReadLab_sv_frec_respiratoria; ?>"><?php echo $this->form_format_readonly("sv_frec_respiratoria", $this->form_encode_input($this->sv_frec_respiratoria)); ?></span><span id="id_read_off_sv_frec_respiratoria" class="css_read_off_sv_frec_respiratoria<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_sv_frec_respiratoria; ?>">
 <input class="sc-js-input scFormObjectOdd css_sv_frec_respiratoria_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_sv_frec_respiratoria" type=text name="sv_frec_respiratoria" value="<?php echo $this->form_encode_input($sv_frec_respiratoria) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['sv_frec_respiratoria']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['sv_frec_respiratoria']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['sv_frec_respiratoria']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_sv_frec_respiratoria_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_sv_frec_respiratoria_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['sv_frec_cardiaca']))
    {
        $this->nm_new_label['sv_frec_cardiaca'] = "Frecuencia cardiaca";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $sv_frec_cardiaca = $this->sv_frec_cardiaca;
   $sStyleHidden_sv_frec_cardiaca = '';
   if (isset($this->nmgp_cmp_hidden['sv_frec_cardiaca']) && $this->nmgp_cmp_hidden['sv_frec_cardiaca'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['sv_frec_cardiaca']);
       $sStyleHidden_sv_frec_cardiaca = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_sv_frec_cardiaca = 'display: none;';
   $sStyleReadInp_sv_frec_cardiaca = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['sv_frec_cardiaca']) && $this->nmgp_cmp_readonly['sv_frec_cardiaca'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['sv_frec_cardiaca']);
       $sStyleReadLab_sv_frec_cardiaca = '';
       $sStyleReadInp_sv_frec_cardiaca = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['sv_frec_cardiaca']) && $this->nmgp_cmp_hidden['sv_frec_cardiaca'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="sv_frec_cardiaca" value="<?php echo $this->form_encode_input($sv_frec_cardiaca) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_sv_frec_cardiaca_line" id="hidden_field_data_sv_frec_cardiaca" style="<?php echo $sStyleHidden_sv_frec_cardiaca; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_sv_frec_cardiaca_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_sv_frec_cardiaca_label" style=""><span id="id_label_sv_frec_cardiaca"><?php echo $this->nm_new_label['sv_frec_cardiaca']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['php_cmp_required']['sv_frec_cardiaca']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['php_cmp_required']['sv_frec_cardiaca'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["sv_frec_cardiaca"]) &&  $this->nmgp_cmp_readonly["sv_frec_cardiaca"] == "on") { 

 ?>
<input type="hidden" name="sv_frec_cardiaca" value="<?php echo $this->form_encode_input($sv_frec_cardiaca) . "\">" . $sv_frec_cardiaca . ""; ?>
<?php } else { ?>
<span id="id_read_on_sv_frec_cardiaca" class="sc-ui-readonly-sv_frec_cardiaca css_sv_frec_cardiaca_line" style="<?php echo $sStyleReadLab_sv_frec_cardiaca; ?>"><?php echo $this->form_format_readonly("sv_frec_cardiaca", $this->form_encode_input($this->sv_frec_cardiaca)); ?></span><span id="id_read_off_sv_frec_cardiaca" class="css_read_off_sv_frec_cardiaca<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_sv_frec_cardiaca; ?>">
 <input class="sc-js-input scFormObjectOdd css_sv_frec_cardiaca_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_sv_frec_cardiaca" type=text name="sv_frec_cardiaca" value="<?php echo $this->form_encode_input($sv_frec_cardiaca) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['sv_frec_cardiaca']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['sv_frec_cardiaca']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['sv_frec_cardiaca']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_sv_frec_cardiaca_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_sv_frec_cardiaca_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>
<?php
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['id_examenfisico']))
           {
               $this->nmgp_cmp_readonly['id_examenfisico'] = 'on';
           }
?>


   <?php
    if (!isset($this->nm_new_label['sv_temperatura']))
    {
        $this->nm_new_label['sv_temperatura'] = "Temperatura  (ºC)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $sv_temperatura = $this->sv_temperatura;
   $sStyleHidden_sv_temperatura = '';
   if (isset($this->nmgp_cmp_hidden['sv_temperatura']) && $this->nmgp_cmp_hidden['sv_temperatura'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['sv_temperatura']);
       $sStyleHidden_sv_temperatura = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_sv_temperatura = 'display: none;';
   $sStyleReadInp_sv_temperatura = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['sv_temperatura']) && $this->nmgp_cmp_readonly['sv_temperatura'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['sv_temperatura']);
       $sStyleReadLab_sv_temperatura = '';
       $sStyleReadInp_sv_temperatura = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['sv_temperatura']) && $this->nmgp_cmp_hidden['sv_temperatura'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="sv_temperatura" value="<?php echo $this->form_encode_input($sv_temperatura) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_sv_temperatura_line" id="hidden_field_data_sv_temperatura" style="<?php echo $sStyleHidden_sv_temperatura; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_sv_temperatura_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_sv_temperatura_label" style=""><span id="id_label_sv_temperatura"><?php echo $this->nm_new_label['sv_temperatura']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['php_cmp_required']['sv_temperatura']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['php_cmp_required']['sv_temperatura'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["sv_temperatura"]) &&  $this->nmgp_cmp_readonly["sv_temperatura"] == "on") { 

 ?>
<input type="hidden" name="sv_temperatura" value="<?php echo $this->form_encode_input($sv_temperatura) . "\">" . $sv_temperatura . ""; ?>
<?php } else { ?>
<span id="id_read_on_sv_temperatura" class="sc-ui-readonly-sv_temperatura css_sv_temperatura_line" style="<?php echo $sStyleReadLab_sv_temperatura; ?>"><?php echo $this->form_format_readonly("sv_temperatura", $this->form_encode_input($this->sv_temperatura)); ?></span><span id="id_read_off_sv_temperatura" class="css_read_off_sv_temperatura<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_sv_temperatura; ?>">
 <input class="sc-js-input scFormObjectOdd css_sv_temperatura_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_sv_temperatura" type=text name="sv_temperatura" value="<?php echo $this->form_encode_input($sv_temperatura) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=4"; } ?> alt="{datatype: 'decimal', maxLength: 4, precision: 1, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['sv_temperatura']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['sv_temperatura']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['sv_temperatura']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['sv_temperatura']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_sv_temperatura_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_sv_temperatura_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['id_examenfisico']))
    {
        $this->nm_new_label['id_examenfisico'] = "Id Examenfisico";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $id_examenfisico = $this->id_examenfisico;
   if (!isset($this->nmgp_cmp_hidden['id_examenfisico']))
   {
       $this->nmgp_cmp_hidden['id_examenfisico'] = 'off';
   }
   $sStyleHidden_id_examenfisico = '';
   if (isset($this->nmgp_cmp_hidden['id_examenfisico']) && $this->nmgp_cmp_hidden['id_examenfisico'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['id_examenfisico']);
       $sStyleHidden_id_examenfisico = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_id_examenfisico = 'display: none;';
   $sStyleReadInp_id_examenfisico = '';
   if (/*($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir") || */(isset($this->nmgp_cmp_readonly["id_examenfisico"]) &&  $this->nmgp_cmp_readonly["id_examenfisico"] == "on"))
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['id_examenfisico']);
       $sStyleReadLab_id_examenfisico = '';
       $sStyleReadInp_id_examenfisico = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['id_examenfisico']) && $this->nmgp_cmp_hidden['id_examenfisico'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="id_examenfisico" value="<?php echo $this->form_encode_input($id_examenfisico) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php if ((isset($this->Embutida_form) && $this->Embutida_form) || ($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir")) { ?>

    <TD class="scFormDataOdd css_id_examenfisico_line" id="hidden_field_data_id_examenfisico" style="<?php echo $sStyleHidden_id_examenfisico; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_id_examenfisico_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_id_examenfisico_label" style=""><span id="id_label_id_examenfisico"><?php echo $this->nm_new_label['id_examenfisico']; ?></span></span><br><span id="id_read_on_id_examenfisico" class="css_id_examenfisico_line" style="<?php echo $sStyleReadLab_id_examenfisico; ?>"><?php echo $this->form_format_readonly("id_examenfisico", $this->form_encode_input($this->id_examenfisico)); ?></span><span id="id_read_off_id_examenfisico" class="css_read_off_id_examenfisico" style="<?php echo $sStyleReadInp_id_examenfisico; ?>"><input type="hidden" name="id_examenfisico" value="<?php echo $this->form_encode_input($id_examenfisico) . "\">"?><span id="id_ajax_label_id_examenfisico"><?php echo nl2br($id_examenfisico); ?></span>
</span></span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_id_examenfisico_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_id_examenfisico_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }
      else
      {
         $sc_hidden_no--;
      }
?>
<?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_id_examenfisico_dumb = ('' == $sStyleHidden_id_examenfisico) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_id_examenfisico_dumb" style="<?php echo $sStyleHidden_id_examenfisico_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont">Talla y Peso</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['typ_peso']))
    {
        $this->nm_new_label['typ_peso'] = "Peso (Kg)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $typ_peso = $this->typ_peso;
   $sStyleHidden_typ_peso = '';
   if (isset($this->nmgp_cmp_hidden['typ_peso']) && $this->nmgp_cmp_hidden['typ_peso'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['typ_peso']);
       $sStyleHidden_typ_peso = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_typ_peso = 'display: none;';
   $sStyleReadInp_typ_peso = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['typ_peso']) && $this->nmgp_cmp_readonly['typ_peso'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['typ_peso']);
       $sStyleReadLab_typ_peso = '';
       $sStyleReadInp_typ_peso = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['typ_peso']) && $this->nmgp_cmp_hidden['typ_peso'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="typ_peso" value="<?php echo $this->form_encode_input($typ_peso) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_typ_peso_line" id="hidden_field_data_typ_peso" style="<?php echo $sStyleHidden_typ_peso; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_typ_peso_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_typ_peso_label" style=""><span id="id_label_typ_peso"><?php echo $this->nm_new_label['typ_peso']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['php_cmp_required']['typ_peso']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['php_cmp_required']['typ_peso'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["typ_peso"]) &&  $this->nmgp_cmp_readonly["typ_peso"] == "on") { 

 ?>
<input type="hidden" name="typ_peso" value="<?php echo $this->form_encode_input($typ_peso) . "\">" . $typ_peso . ""; ?>
<?php } else { ?>
<span id="id_read_on_typ_peso" class="sc-ui-readonly-typ_peso css_typ_peso_line" style="<?php echo $sStyleReadLab_typ_peso; ?>"><?php echo $this->form_format_readonly("typ_peso", $this->form_encode_input($this->typ_peso)); ?></span><span id="id_read_off_typ_peso" class="css_read_off_typ_peso<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_typ_peso; ?>">
 <input class="sc-js-input scFormObjectOdd css_typ_peso_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_typ_peso" type=text name="typ_peso" value="<?php echo $this->form_encode_input($typ_peso) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=5"; } ?> alt="{datatype: 'decimal', maxLength: 5, precision: 1, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['typ_peso']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['typ_peso']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['typ_peso']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['typ_peso']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_typ_peso_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_typ_peso_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['typ_talla']))
    {
        $this->nm_new_label['typ_talla'] = "Talla (cm)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $typ_talla = $this->typ_talla;
   $sStyleHidden_typ_talla = '';
   if (isset($this->nmgp_cmp_hidden['typ_talla']) && $this->nmgp_cmp_hidden['typ_talla'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['typ_talla']);
       $sStyleHidden_typ_talla = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_typ_talla = 'display: none;';
   $sStyleReadInp_typ_talla = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['typ_talla']) && $this->nmgp_cmp_readonly['typ_talla'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['typ_talla']);
       $sStyleReadLab_typ_talla = '';
       $sStyleReadInp_typ_talla = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['typ_talla']) && $this->nmgp_cmp_hidden['typ_talla'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="typ_talla" value="<?php echo $this->form_encode_input($typ_talla) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_typ_talla_line" id="hidden_field_data_typ_talla" style="<?php echo $sStyleHidden_typ_talla; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_typ_talla_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_typ_talla_label" style=""><span id="id_label_typ_talla"><?php echo $this->nm_new_label['typ_talla']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['php_cmp_required']['typ_talla']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['php_cmp_required']['typ_talla'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["typ_talla"]) &&  $this->nmgp_cmp_readonly["typ_talla"] == "on") { 

 ?>
<input type="hidden" name="typ_talla" value="<?php echo $this->form_encode_input($typ_talla) . "\">" . $typ_talla . ""; ?>
<?php } else { ?>
<span id="id_read_on_typ_talla" class="sc-ui-readonly-typ_talla css_typ_talla_line" style="<?php echo $sStyleReadLab_typ_talla; ?>"><?php echo $this->form_format_readonly("typ_talla", $this->form_encode_input($this->typ_talla)); ?></span><span id="id_read_off_typ_talla" class="css_read_off_typ_talla<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_typ_talla; ?>">
 <input class="sc-js-input scFormObjectOdd css_typ_talla_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_typ_talla" type=text name="typ_talla" value="<?php echo $this->form_encode_input($typ_talla) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=4"; } ?> alt="{datatype: 'integer', maxLength: 4, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['typ_talla']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['typ_talla']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['typ_talla']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_typ_talla_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_typ_talla_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['typ_imc']))
    {
        $this->nm_new_label['typ_imc'] = "IMC (Kg/m2)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $typ_imc = $this->typ_imc;
   $sStyleHidden_typ_imc = '';
   if (isset($this->nmgp_cmp_hidden['typ_imc']) && $this->nmgp_cmp_hidden['typ_imc'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['typ_imc']);
       $sStyleHidden_typ_imc = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_typ_imc = 'display: none;';
   $sStyleReadInp_typ_imc = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['typ_imc']) && $this->nmgp_cmp_readonly['typ_imc'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['typ_imc']);
       $sStyleReadLab_typ_imc = '';
       $sStyleReadInp_typ_imc = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['typ_imc']) && $this->nmgp_cmp_hidden['typ_imc'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="typ_imc" value="<?php echo $this->form_encode_input($typ_imc) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_typ_imc_line" id="hidden_field_data_typ_imc" style="<?php echo $sStyleHidden_typ_imc; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_typ_imc_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_typ_imc_label" style=""><span id="id_label_typ_imc"><?php echo $this->nm_new_label['typ_imc']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['php_cmp_required']['typ_imc']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['php_cmp_required']['typ_imc'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["typ_imc"]) &&  $this->nmgp_cmp_readonly["typ_imc"] == "on") { 

 ?>
<input type="hidden" name="typ_imc" value="<?php echo $this->form_encode_input($typ_imc) . "\">" . $typ_imc . ""; ?>
<?php } else { ?>
<span id="id_read_on_typ_imc" class="sc-ui-readonly-typ_imc css_typ_imc_line" style="<?php echo $sStyleReadLab_typ_imc; ?>"><?php echo $this->form_format_readonly("typ_imc", $this->form_encode_input($this->typ_imc)); ?></span><span id="id_read_off_typ_imc" class="css_read_off_typ_imc<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_typ_imc; ?>">
 <input class="sc-js-input scFormObjectOdd css_typ_imc_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_typ_imc" type=text name="typ_imc" value="<?php echo $this->form_encode_input($typ_imc) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=4"; } ?> alt="{datatype: 'decimal', maxLength: 4, precision: 1, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['typ_imc']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['typ_imc']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['typ_imc']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['typ_imc']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_typ_imc_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_typ_imc_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['typ_perimetro_abdominal']))
    {
        $this->nm_new_label['typ_perimetro_abdominal'] = "Perímetro abdominal";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $typ_perimetro_abdominal = $this->typ_perimetro_abdominal;
   $sStyleHidden_typ_perimetro_abdominal = '';
   if (isset($this->nmgp_cmp_hidden['typ_perimetro_abdominal']) && $this->nmgp_cmp_hidden['typ_perimetro_abdominal'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['typ_perimetro_abdominal']);
       $sStyleHidden_typ_perimetro_abdominal = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_typ_perimetro_abdominal = 'display: none;';
   $sStyleReadInp_typ_perimetro_abdominal = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['typ_perimetro_abdominal']) && $this->nmgp_cmp_readonly['typ_perimetro_abdominal'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['typ_perimetro_abdominal']);
       $sStyleReadLab_typ_perimetro_abdominal = '';
       $sStyleReadInp_typ_perimetro_abdominal = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['typ_perimetro_abdominal']) && $this->nmgp_cmp_hidden['typ_perimetro_abdominal'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="typ_perimetro_abdominal" value="<?php echo $this->form_encode_input($typ_perimetro_abdominal) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_typ_perimetro_abdominal_line" id="hidden_field_data_typ_perimetro_abdominal" style="<?php echo $sStyleHidden_typ_perimetro_abdominal; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_typ_perimetro_abdominal_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_typ_perimetro_abdominal_label" style=""><span id="id_label_typ_perimetro_abdominal"><?php echo $this->nm_new_label['typ_perimetro_abdominal']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['php_cmp_required']['typ_perimetro_abdominal']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['php_cmp_required']['typ_perimetro_abdominal'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["typ_perimetro_abdominal"]) &&  $this->nmgp_cmp_readonly["typ_perimetro_abdominal"] == "on") { 

 ?>
<input type="hidden" name="typ_perimetro_abdominal" value="<?php echo $this->form_encode_input($typ_perimetro_abdominal) . "\">" . $typ_perimetro_abdominal . ""; ?>
<?php } else { ?>
<span id="id_read_on_typ_perimetro_abdominal" class="sc-ui-readonly-typ_perimetro_abdominal css_typ_perimetro_abdominal_line" style="<?php echo $sStyleReadLab_typ_perimetro_abdominal; ?>"><?php echo $this->form_format_readonly("typ_perimetro_abdominal", $this->form_encode_input($this->typ_perimetro_abdominal)); ?></span><span id="id_read_off_typ_perimetro_abdominal" class="css_read_off_typ_perimetro_abdominal<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_typ_perimetro_abdominal; ?>">
 <input class="sc-js-input scFormObjectOdd css_typ_perimetro_abdominal_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_typ_perimetro_abdominal" type=text name="typ_perimetro_abdominal" value="<?php echo $this->form_encode_input($typ_perimetro_abdominal) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=5"; } ?> alt="{datatype: 'decimal', maxLength: 5, precision: 1, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['typ_perimetro_abdominal']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['typ_perimetro_abdominal']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['typ_perimetro_abdominal']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['typ_perimetro_abdominal']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_typ_perimetro_abdominal_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_typ_perimetro_abdominal_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['typ_interpretacion']))
    {
        $this->nm_new_label['typ_interpretacion'] = "Interpretación";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $typ_interpretacion = $this->typ_interpretacion;
   $sStyleHidden_typ_interpretacion = '';
   if (isset($this->nmgp_cmp_hidden['typ_interpretacion']) && $this->nmgp_cmp_hidden['typ_interpretacion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['typ_interpretacion']);
       $sStyleHidden_typ_interpretacion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_typ_interpretacion = 'display: none;';
   $sStyleReadInp_typ_interpretacion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['typ_interpretacion']) && $this->nmgp_cmp_readonly['typ_interpretacion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['typ_interpretacion']);
       $sStyleReadLab_typ_interpretacion = '';
       $sStyleReadInp_typ_interpretacion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['typ_interpretacion']) && $this->nmgp_cmp_hidden['typ_interpretacion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="typ_interpretacion" value="<?php echo $this->form_encode_input($typ_interpretacion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_typ_interpretacion_line" id="hidden_field_data_typ_interpretacion" style="<?php echo $sStyleHidden_typ_interpretacion; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_typ_interpretacion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_typ_interpretacion_label" style=""><span id="id_label_typ_interpretacion"><?php echo $this->nm_new_label['typ_interpretacion']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['php_cmp_required']['typ_interpretacion']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['php_cmp_required']['typ_interpretacion'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php
$typ_interpretacion_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($typ_interpretacion));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["typ_interpretacion"]) &&  $this->nmgp_cmp_readonly["typ_interpretacion"] == "on") { 

 ?>
<input type="hidden" name="typ_interpretacion" value="<?php echo $this->form_encode_input($typ_interpretacion) . "\">" . $typ_interpretacion_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_typ_interpretacion" class="sc-ui-readonly-typ_interpretacion css_typ_interpretacion_line" style="<?php echo $sStyleReadLab_typ_interpretacion; ?>"><?php echo $this->form_format_readonly("typ_interpretacion", $this->form_encode_input($typ_interpretacion_val)); ?></span><span id="id_read_off_typ_interpretacion" class="css_read_off_typ_interpretacion<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_typ_interpretacion; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_typ_interpretacion_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="typ_interpretacion" id="id_sc_field_typ_interpretacion" rows="2" cols="20"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $typ_interpretacion; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_typ_interpretacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_typ_interpretacion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['typ_lateralidad_dominante']))
    {
        $this->nm_new_label['typ_lateralidad_dominante'] = "Lateralidad dominante";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $typ_lateralidad_dominante = $this->typ_lateralidad_dominante;
   $sStyleHidden_typ_lateralidad_dominante = '';
   if (isset($this->nmgp_cmp_hidden['typ_lateralidad_dominante']) && $this->nmgp_cmp_hidden['typ_lateralidad_dominante'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['typ_lateralidad_dominante']);
       $sStyleHidden_typ_lateralidad_dominante = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_typ_lateralidad_dominante = 'display: none;';
   $sStyleReadInp_typ_lateralidad_dominante = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['typ_lateralidad_dominante']) && $this->nmgp_cmp_readonly['typ_lateralidad_dominante'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['typ_lateralidad_dominante']);
       $sStyleReadLab_typ_lateralidad_dominante = '';
       $sStyleReadInp_typ_lateralidad_dominante = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['typ_lateralidad_dominante']) && $this->nmgp_cmp_hidden['typ_lateralidad_dominante'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="typ_lateralidad_dominante" value="<?php echo $this->form_encode_input($typ_lateralidad_dominante) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_typ_lateralidad_dominante_line" id="hidden_field_data_typ_lateralidad_dominante" style="<?php echo $sStyleHidden_typ_lateralidad_dominante; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_typ_lateralidad_dominante_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_typ_lateralidad_dominante_label" style=""><span id="id_label_typ_lateralidad_dominante"><?php echo $this->nm_new_label['typ_lateralidad_dominante']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['php_cmp_required']['typ_lateralidad_dominante']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['php_cmp_required']['typ_lateralidad_dominante'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["typ_lateralidad_dominante"]) &&  $this->nmgp_cmp_readonly["typ_lateralidad_dominante"] == "on") { 

 if ("Derecha" == $this->typ_lateralidad_dominante) { $typ_lateralidad_dominante_look = "Derecha";} 
 if ("Izquierda" == $this->typ_lateralidad_dominante) { $typ_lateralidad_dominante_look = "Izquierda";} 
?>
<input type="hidden" name="typ_lateralidad_dominante" value="<?php echo $this->form_encode_input($typ_lateralidad_dominante) . "\">" . $typ_lateralidad_dominante_look . ""; ?>
<?php } else { ?>

<?php

 if ("Derecha" == $this->typ_lateralidad_dominante) { $typ_lateralidad_dominante_look = "Derecha";} 
 if ("Izquierda" == $this->typ_lateralidad_dominante) { $typ_lateralidad_dominante_look = "Izquierda";} 
?>
<span id="id_read_on_typ_lateralidad_dominante"  class="css_typ_lateralidad_dominante_line" style="<?php echo $sStyleReadLab_typ_lateralidad_dominante; ?>"><?php echo $this->form_format_readonly("typ_lateralidad_dominante", $this->form_encode_input($typ_lateralidad_dominante_look)); ?></span><span id="id_read_off_typ_lateralidad_dominante" class="css_read_off_typ_lateralidad_dominante css_typ_lateralidad_dominante_line" style="<?php echo $sStyleReadInp_typ_lateralidad_dominante; ?>"><div id="idAjaxRadio_typ_lateralidad_dominante" style="display: inline-block"  class="css_typ_lateralidad_dominante_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_typ_lateralidad_dominante_line"><?php $tempOptionId = "id-opt-typ_lateralidad_dominante" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-typ_lateralidad_dominante sc-ui-radio-typ_lateralidad_dominante" type=radio name="typ_lateralidad_dominante" value="Derecha"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['Lookup_typ_lateralidad_dominante'][] = 'Derecha'; ?>
<?php  if ("Derecha" == $this->typ_lateralidad_dominante)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Derecha</label></TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_typ_lateralidad_dominante_line"><?php $tempOptionId = "id-opt-typ_lateralidad_dominante" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-typ_lateralidad_dominante sc-ui-radio-typ_lateralidad_dominante" type=radio name="typ_lateralidad_dominante" value="Izquierda"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['Lookup_typ_lateralidad_dominante'][] = 'Izquierda'; ?>
<?php  if ("Izquierda" == $this->typ_lateralidad_dominante)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Izquierda</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_typ_lateralidad_dominante_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_typ_lateralidad_dominante_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_typ_lateralidad_dominante_dumb = ('' == $sStyleHidden_typ_lateralidad_dominante) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_typ_lateralidad_dominante_dumb" style="<?php echo $sStyleHidden_typ_lateralidad_dominante_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont">Cabeza</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cabeza_cuero_cabelludo']))
    {
        $this->nm_new_label['cabeza_cuero_cabelludo'] = "Cuero cabelludo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cabeza_cuero_cabelludo = $this->cabeza_cuero_cabelludo;
   $sStyleHidden_cabeza_cuero_cabelludo = '';
   if (isset($this->nmgp_cmp_hidden['cabeza_cuero_cabelludo']) && $this->nmgp_cmp_hidden['cabeza_cuero_cabelludo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cabeza_cuero_cabelludo']);
       $sStyleHidden_cabeza_cuero_cabelludo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cabeza_cuero_cabelludo = 'display: none;';
   $sStyleReadInp_cabeza_cuero_cabelludo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cabeza_cuero_cabelludo']) && $this->nmgp_cmp_readonly['cabeza_cuero_cabelludo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cabeza_cuero_cabelludo']);
       $sStyleReadLab_cabeza_cuero_cabelludo = '';
       $sStyleReadInp_cabeza_cuero_cabelludo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cabeza_cuero_cabelludo']) && $this->nmgp_cmp_hidden['cabeza_cuero_cabelludo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cabeza_cuero_cabelludo" value="<?php echo $this->form_encode_input($cabeza_cuero_cabelludo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cabeza_cuero_cabelludo_line" id="hidden_field_data_cabeza_cuero_cabelludo" style="<?php echo $sStyleHidden_cabeza_cuero_cabelludo; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cabeza_cuero_cabelludo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cabeza_cuero_cabelludo_label" style=""><span id="id_label_cabeza_cuero_cabelludo"><?php echo $this->nm_new_label['cabeza_cuero_cabelludo']; ?></span></span><br>
<?php
$cabeza_cuero_cabelludo_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($cabeza_cuero_cabelludo));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cabeza_cuero_cabelludo"]) &&  $this->nmgp_cmp_readonly["cabeza_cuero_cabelludo"] == "on") { 

 ?>
<input type="hidden" name="cabeza_cuero_cabelludo" value="<?php echo $this->form_encode_input($cabeza_cuero_cabelludo) . "\">" . $cabeza_cuero_cabelludo_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_cabeza_cuero_cabelludo" class="sc-ui-readonly-cabeza_cuero_cabelludo css_cabeza_cuero_cabelludo_line" style="<?php echo $sStyleReadLab_cabeza_cuero_cabelludo; ?>"><?php echo $this->form_format_readonly("cabeza_cuero_cabelludo", $this->form_encode_input($cabeza_cuero_cabelludo_val)); ?></span><span id="id_read_off_cabeza_cuero_cabelludo" class="css_read_off_cabeza_cuero_cabelludo<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cabeza_cuero_cabelludo; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_cabeza_cuero_cabelludo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="cabeza_cuero_cabelludo" id="id_sc_field_cabeza_cuero_cabelludo" rows="2" cols="20"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $cabeza_cuero_cabelludo; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cabeza_cuero_cabelludo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cabeza_cuero_cabelludo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cabeza_otro']))
    {
        $this->nm_new_label['cabeza_otro'] = "Otros";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cabeza_otro = $this->cabeza_otro;
   $sStyleHidden_cabeza_otro = '';
   if (isset($this->nmgp_cmp_hidden['cabeza_otro']) && $this->nmgp_cmp_hidden['cabeza_otro'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cabeza_otro']);
       $sStyleHidden_cabeza_otro = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cabeza_otro = 'display: none;';
   $sStyleReadInp_cabeza_otro = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cabeza_otro']) && $this->nmgp_cmp_readonly['cabeza_otro'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cabeza_otro']);
       $sStyleReadLab_cabeza_otro = '';
       $sStyleReadInp_cabeza_otro = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cabeza_otro']) && $this->nmgp_cmp_hidden['cabeza_otro'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cabeza_otro" value="<?php echo $this->form_encode_input($cabeza_otro) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cabeza_otro_line" id="hidden_field_data_cabeza_otro" style="<?php echo $sStyleHidden_cabeza_otro; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cabeza_otro_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cabeza_otro_label" style=""><span id="id_label_cabeza_otro"><?php echo $this->nm_new_label['cabeza_otro']; ?></span></span><br>
<?php
$cabeza_otro_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($cabeza_otro));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cabeza_otro"]) &&  $this->nmgp_cmp_readonly["cabeza_otro"] == "on") { 

 ?>
<input type="hidden" name="cabeza_otro" value="<?php echo $this->form_encode_input($cabeza_otro) . "\">" . $cabeza_otro_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_cabeza_otro" class="sc-ui-readonly-cabeza_otro css_cabeza_otro_line" style="<?php echo $sStyleReadLab_cabeza_otro; ?>"><?php echo $this->form_format_readonly("cabeza_otro", $this->form_encode_input($cabeza_otro_val)); ?></span><span id="id_read_off_cabeza_otro" class="css_read_off_cabeza_otro<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cabeza_otro; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_cabeza_otro_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="cabeza_otro" id="id_sc_field_cabeza_otro" rows="2" cols="20"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $cabeza_otro; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cabeza_otro_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cabeza_otro_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_cabeza_otro_dumb = ('' == $sStyleHidden_cabeza_otro) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_cabeza_otro_dumb" style="<?php echo $sStyleHidden_cabeza_otro_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont">Ojos</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ojos_escleras']))
    {
        $this->nm_new_label['ojos_escleras'] = "Escleras color";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ojos_escleras = $this->ojos_escleras;
   $sStyleHidden_ojos_escleras = '';
   if (isset($this->nmgp_cmp_hidden['ojos_escleras']) && $this->nmgp_cmp_hidden['ojos_escleras'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ojos_escleras']);
       $sStyleHidden_ojos_escleras = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ojos_escleras = 'display: none;';
   $sStyleReadInp_ojos_escleras = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ojos_escleras']) && $this->nmgp_cmp_readonly['ojos_escleras'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ojos_escleras']);
       $sStyleReadLab_ojos_escleras = '';
       $sStyleReadInp_ojos_escleras = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ojos_escleras']) && $this->nmgp_cmp_hidden['ojos_escleras'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ojos_escleras" value="<?php echo $this->form_encode_input($ojos_escleras) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ojos_escleras_line" id="hidden_field_data_ojos_escleras" style="<?php echo $sStyleHidden_ojos_escleras; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ojos_escleras_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ojos_escleras_label" style=""><span id="id_label_ojos_escleras"><?php echo $this->nm_new_label['ojos_escleras']; ?></span></span><br>
<?php
$ojos_escleras_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($ojos_escleras));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ojos_escleras"]) &&  $this->nmgp_cmp_readonly["ojos_escleras"] == "on") { 

 ?>
<input type="hidden" name="ojos_escleras" value="<?php echo $this->form_encode_input($ojos_escleras) . "\">" . $ojos_escleras_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_ojos_escleras" class="sc-ui-readonly-ojos_escleras css_ojos_escleras_line" style="<?php echo $sStyleReadLab_ojos_escleras; ?>"><?php echo $this->form_format_readonly("ojos_escleras", $this->form_encode_input($ojos_escleras_val)); ?></span><span id="id_read_off_ojos_escleras" class="css_read_off_ojos_escleras<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_ojos_escleras; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_ojos_escleras_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="ojos_escleras" id="id_sc_field_ojos_escleras" rows="2" cols="20"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $ojos_escleras; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ojos_escleras_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ojos_escleras_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ojos_estrabismo']))
    {
        $this->nm_new_label['ojos_estrabismo'] = "Estrabismo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ojos_estrabismo = $this->ojos_estrabismo;
   $sStyleHidden_ojos_estrabismo = '';
   if (isset($this->nmgp_cmp_hidden['ojos_estrabismo']) && $this->nmgp_cmp_hidden['ojos_estrabismo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ojos_estrabismo']);
       $sStyleHidden_ojos_estrabismo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ojos_estrabismo = 'display: none;';
   $sStyleReadInp_ojos_estrabismo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ojos_estrabismo']) && $this->nmgp_cmp_readonly['ojos_estrabismo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ojos_estrabismo']);
       $sStyleReadLab_ojos_estrabismo = '';
       $sStyleReadInp_ojos_estrabismo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ojos_estrabismo']) && $this->nmgp_cmp_hidden['ojos_estrabismo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ojos_estrabismo" value="<?php echo $this->form_encode_input($ojos_estrabismo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ojos_estrabismo_line" id="hidden_field_data_ojos_estrabismo" style="<?php echo $sStyleHidden_ojos_estrabismo; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ojos_estrabismo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ojos_estrabismo_label" style=""><span id="id_label_ojos_estrabismo"><?php echo $this->nm_new_label['ojos_estrabismo']; ?></span></span><br>
<?php
$ojos_estrabismo_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($ojos_estrabismo));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ojos_estrabismo"]) &&  $this->nmgp_cmp_readonly["ojos_estrabismo"] == "on") { 

 ?>
<input type="hidden" name="ojos_estrabismo" value="<?php echo $this->form_encode_input($ojos_estrabismo) . "\">" . $ojos_estrabismo_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_ojos_estrabismo" class="sc-ui-readonly-ojos_estrabismo css_ojos_estrabismo_line" style="<?php echo $sStyleReadLab_ojos_estrabismo; ?>"><?php echo $this->form_format_readonly("ojos_estrabismo", $this->form_encode_input($ojos_estrabismo_val)); ?></span><span id="id_read_off_ojos_estrabismo" class="css_read_off_ojos_estrabismo<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_ojos_estrabismo; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_ojos_estrabismo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="ojos_estrabismo" id="id_sc_field_ojos_estrabismo" rows="2" cols="20"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $ojos_estrabismo; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ojos_estrabismo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ojos_estrabismo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ojos_hiperemia']))
    {
        $this->nm_new_label['ojos_hiperemia'] = "Hiperemia conjuntival";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ojos_hiperemia = $this->ojos_hiperemia;
   $sStyleHidden_ojos_hiperemia = '';
   if (isset($this->nmgp_cmp_hidden['ojos_hiperemia']) && $this->nmgp_cmp_hidden['ojos_hiperemia'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ojos_hiperemia']);
       $sStyleHidden_ojos_hiperemia = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ojos_hiperemia = 'display: none;';
   $sStyleReadInp_ojos_hiperemia = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ojos_hiperemia']) && $this->nmgp_cmp_readonly['ojos_hiperemia'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ojos_hiperemia']);
       $sStyleReadLab_ojos_hiperemia = '';
       $sStyleReadInp_ojos_hiperemia = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ojos_hiperemia']) && $this->nmgp_cmp_hidden['ojos_hiperemia'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ojos_hiperemia" value="<?php echo $this->form_encode_input($ojos_hiperemia) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ojos_hiperemia_line" id="hidden_field_data_ojos_hiperemia" style="<?php echo $sStyleHidden_ojos_hiperemia; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ojos_hiperemia_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ojos_hiperemia_label" style=""><span id="id_label_ojos_hiperemia"><?php echo $this->nm_new_label['ojos_hiperemia']; ?></span></span><br>
<?php
$ojos_hiperemia_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($ojos_hiperemia));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ojos_hiperemia"]) &&  $this->nmgp_cmp_readonly["ojos_hiperemia"] == "on") { 

 ?>
<input type="hidden" name="ojos_hiperemia" value="<?php echo $this->form_encode_input($ojos_hiperemia) . "\">" . $ojos_hiperemia_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_ojos_hiperemia" class="sc-ui-readonly-ojos_hiperemia css_ojos_hiperemia_line" style="<?php echo $sStyleReadLab_ojos_hiperemia; ?>"><?php echo $this->form_format_readonly("ojos_hiperemia", $this->form_encode_input($ojos_hiperemia_val)); ?></span><span id="id_read_off_ojos_hiperemia" class="css_read_off_ojos_hiperemia<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_ojos_hiperemia; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_ojos_hiperemia_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="ojos_hiperemia" id="id_sc_field_ojos_hiperemia" rows="2" cols="20"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $ojos_hiperemia; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ojos_hiperemia_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ojos_hiperemia_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ojos_pupilas']))
    {
        $this->nm_new_label['ojos_pupilas'] = "Pupilas - Normoreactivas a la luz";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ojos_pupilas = $this->ojos_pupilas;
   $sStyleHidden_ojos_pupilas = '';
   if (isset($this->nmgp_cmp_hidden['ojos_pupilas']) && $this->nmgp_cmp_hidden['ojos_pupilas'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ojos_pupilas']);
       $sStyleHidden_ojos_pupilas = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ojos_pupilas = 'display: none;';
   $sStyleReadInp_ojos_pupilas = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ojos_pupilas']) && $this->nmgp_cmp_readonly['ojos_pupilas'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ojos_pupilas']);
       $sStyleReadLab_ojos_pupilas = '';
       $sStyleReadInp_ojos_pupilas = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ojos_pupilas']) && $this->nmgp_cmp_hidden['ojos_pupilas'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ojos_pupilas" value="<?php echo $this->form_encode_input($ojos_pupilas) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ojos_pupilas_line" id="hidden_field_data_ojos_pupilas" style="<?php echo $sStyleHidden_ojos_pupilas; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ojos_pupilas_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ojos_pupilas_label" style=""><span id="id_label_ojos_pupilas"><?php echo $this->nm_new_label['ojos_pupilas']; ?></span></span><br>
<?php
$ojos_pupilas_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($ojos_pupilas));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ojos_pupilas"]) &&  $this->nmgp_cmp_readonly["ojos_pupilas"] == "on") { 

 ?>
<input type="hidden" name="ojos_pupilas" value="<?php echo $this->form_encode_input($ojos_pupilas) . "\">" . $ojos_pupilas_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_ojos_pupilas" class="sc-ui-readonly-ojos_pupilas css_ojos_pupilas_line" style="<?php echo $sStyleReadLab_ojos_pupilas; ?>"><?php echo $this->form_format_readonly("ojos_pupilas", $this->form_encode_input($ojos_pupilas_val)); ?></span><span id="id_read_off_ojos_pupilas" class="css_read_off_ojos_pupilas<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_ojos_pupilas; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_ojos_pupilas_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="ojos_pupilas" id="id_sc_field_ojos_pupilas" rows="2" cols="20"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $ojos_pupilas; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ojos_pupilas_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ojos_pupilas_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ojos_otro']))
    {
        $this->nm_new_label['ojos_otro'] = " Otros";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ojos_otro = $this->ojos_otro;
   $sStyleHidden_ojos_otro = '';
   if (isset($this->nmgp_cmp_hidden['ojos_otro']) && $this->nmgp_cmp_hidden['ojos_otro'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ojos_otro']);
       $sStyleHidden_ojos_otro = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ojos_otro = 'display: none;';
   $sStyleReadInp_ojos_otro = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ojos_otro']) && $this->nmgp_cmp_readonly['ojos_otro'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ojos_otro']);
       $sStyleReadLab_ojos_otro = '';
       $sStyleReadInp_ojos_otro = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ojos_otro']) && $this->nmgp_cmp_hidden['ojos_otro'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ojos_otro" value="<?php echo $this->form_encode_input($ojos_otro) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ojos_otro_line" id="hidden_field_data_ojos_otro" style="<?php echo $sStyleHidden_ojos_otro; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ojos_otro_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ojos_otro_label" style=""><span id="id_label_ojos_otro"><?php echo $this->nm_new_label['ojos_otro']; ?></span></span><br>
<?php
$ojos_otro_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($ojos_otro));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ojos_otro"]) &&  $this->nmgp_cmp_readonly["ojos_otro"] == "on") { 

 ?>
<input type="hidden" name="ojos_otro" value="<?php echo $this->form_encode_input($ojos_otro) . "\">" . $ojos_otro_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_ojos_otro" class="sc-ui-readonly-ojos_otro css_ojos_otro_line" style="<?php echo $sStyleReadLab_ojos_otro; ?>"><?php echo $this->form_format_readonly("ojos_otro", $this->form_encode_input($ojos_otro_val)); ?></span><span id="id_read_off_ojos_otro" class="css_read_off_ojos_otro<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_ojos_otro; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_ojos_otro_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="ojos_otro" id="id_sc_field_ojos_otro" rows="2" cols="20"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $ojos_otro; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ojos_otro_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ojos_otro_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_ojos_otro_dumb = ('' == $sStyleHidden_ojos_otro) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_ojos_otro_dumb" style="<?php echo $sStyleHidden_ojos_otro_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont">Oidos</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['oidos_exam_externo']))
    {
        $this->nm_new_label['oidos_exam_externo'] = "Examen externo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $oidos_exam_externo = $this->oidos_exam_externo;
   $sStyleHidden_oidos_exam_externo = '';
   if (isset($this->nmgp_cmp_hidden['oidos_exam_externo']) && $this->nmgp_cmp_hidden['oidos_exam_externo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['oidos_exam_externo']);
       $sStyleHidden_oidos_exam_externo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_oidos_exam_externo = 'display: none;';
   $sStyleReadInp_oidos_exam_externo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['oidos_exam_externo']) && $this->nmgp_cmp_readonly['oidos_exam_externo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['oidos_exam_externo']);
       $sStyleReadLab_oidos_exam_externo = '';
       $sStyleReadInp_oidos_exam_externo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['oidos_exam_externo']) && $this->nmgp_cmp_hidden['oidos_exam_externo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="oidos_exam_externo" value="<?php echo $this->form_encode_input($oidos_exam_externo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_oidos_exam_externo_line" id="hidden_field_data_oidos_exam_externo" style="<?php echo $sStyleHidden_oidos_exam_externo; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_oidos_exam_externo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_oidos_exam_externo_label" style=""><span id="id_label_oidos_exam_externo"><?php echo $this->nm_new_label['oidos_exam_externo']; ?></span></span><br>
<?php
$oidos_exam_externo_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($oidos_exam_externo));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["oidos_exam_externo"]) &&  $this->nmgp_cmp_readonly["oidos_exam_externo"] == "on") { 

 ?>
<input type="hidden" name="oidos_exam_externo" value="<?php echo $this->form_encode_input($oidos_exam_externo) . "\">" . $oidos_exam_externo_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_oidos_exam_externo" class="sc-ui-readonly-oidos_exam_externo css_oidos_exam_externo_line" style="<?php echo $sStyleReadLab_oidos_exam_externo; ?>"><?php echo $this->form_format_readonly("oidos_exam_externo", $this->form_encode_input($oidos_exam_externo_val)); ?></span><span id="id_read_off_oidos_exam_externo" class="css_read_off_oidos_exam_externo<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_oidos_exam_externo; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_oidos_exam_externo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="oidos_exam_externo" id="id_sc_field_oidos_exam_externo" rows="2" cols="20"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $oidos_exam_externo; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_oidos_exam_externo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_oidos_exam_externo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['oidos_timpanos']))
    {
        $this->nm_new_label['oidos_timpanos'] = "Tímpanos";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $oidos_timpanos = $this->oidos_timpanos;
   $sStyleHidden_oidos_timpanos = '';
   if (isset($this->nmgp_cmp_hidden['oidos_timpanos']) && $this->nmgp_cmp_hidden['oidos_timpanos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['oidos_timpanos']);
       $sStyleHidden_oidos_timpanos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_oidos_timpanos = 'display: none;';
   $sStyleReadInp_oidos_timpanos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['oidos_timpanos']) && $this->nmgp_cmp_readonly['oidos_timpanos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['oidos_timpanos']);
       $sStyleReadLab_oidos_timpanos = '';
       $sStyleReadInp_oidos_timpanos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['oidos_timpanos']) && $this->nmgp_cmp_hidden['oidos_timpanos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="oidos_timpanos" value="<?php echo $this->form_encode_input($oidos_timpanos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_oidos_timpanos_line" id="hidden_field_data_oidos_timpanos" style="<?php echo $sStyleHidden_oidos_timpanos; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_oidos_timpanos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_oidos_timpanos_label" style=""><span id="id_label_oidos_timpanos"><?php echo $this->nm_new_label['oidos_timpanos']; ?></span></span><br>
<?php
$oidos_timpanos_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($oidos_timpanos));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["oidos_timpanos"]) &&  $this->nmgp_cmp_readonly["oidos_timpanos"] == "on") { 

 ?>
<input type="hidden" name="oidos_timpanos" value="<?php echo $this->form_encode_input($oidos_timpanos) . "\">" . $oidos_timpanos_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_oidos_timpanos" class="sc-ui-readonly-oidos_timpanos css_oidos_timpanos_line" style="<?php echo $sStyleReadLab_oidos_timpanos; ?>"><?php echo $this->form_format_readonly("oidos_timpanos", $this->form_encode_input($oidos_timpanos_val)); ?></span><span id="id_read_off_oidos_timpanos" class="css_read_off_oidos_timpanos<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_oidos_timpanos; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_oidos_timpanos_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="oidos_timpanos" id="id_sc_field_oidos_timpanos" rows="2" cols="20"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $oidos_timpanos; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_oidos_timpanos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_oidos_timpanos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['oidos_otro']))
    {
        $this->nm_new_label['oidos_otro'] = "Otros";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $oidos_otro = $this->oidos_otro;
   $sStyleHidden_oidos_otro = '';
   if (isset($this->nmgp_cmp_hidden['oidos_otro']) && $this->nmgp_cmp_hidden['oidos_otro'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['oidos_otro']);
       $sStyleHidden_oidos_otro = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_oidos_otro = 'display: none;';
   $sStyleReadInp_oidos_otro = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['oidos_otro']) && $this->nmgp_cmp_readonly['oidos_otro'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['oidos_otro']);
       $sStyleReadLab_oidos_otro = '';
       $sStyleReadInp_oidos_otro = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['oidos_otro']) && $this->nmgp_cmp_hidden['oidos_otro'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="oidos_otro" value="<?php echo $this->form_encode_input($oidos_otro) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_oidos_otro_line" id="hidden_field_data_oidos_otro" style="<?php echo $sStyleHidden_oidos_otro; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_oidos_otro_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_oidos_otro_label" style=""><span id="id_label_oidos_otro"><?php echo $this->nm_new_label['oidos_otro']; ?></span></span><br>
<?php
$oidos_otro_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($oidos_otro));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["oidos_otro"]) &&  $this->nmgp_cmp_readonly["oidos_otro"] == "on") { 

 ?>
<input type="hidden" name="oidos_otro" value="<?php echo $this->form_encode_input($oidos_otro) . "\">" . $oidos_otro_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_oidos_otro" class="sc-ui-readonly-oidos_otro css_oidos_otro_line" style="<?php echo $sStyleReadLab_oidos_otro; ?>"><?php echo $this->form_format_readonly("oidos_otro", $this->form_encode_input($oidos_otro_val)); ?></span><span id="id_read_off_oidos_otro" class="css_read_off_oidos_otro<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_oidos_otro; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_oidos_otro_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="oidos_otro" id="id_sc_field_oidos_otro" rows="2" cols="20"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $oidos_otro; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_oidos_otro_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_oidos_otro_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_oidos_otro_dumb = ('' == $sStyleHidden_oidos_otro) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_oidos_otro_dumb" style="<?php echo $sStyleHidden_oidos_otro_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont">Nariz</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['nariz_tabique']))
    {
        $this->nm_new_label['nariz_tabique'] = "Tabique";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $nariz_tabique = $this->nariz_tabique;
   $sStyleHidden_nariz_tabique = '';
   if (isset($this->nmgp_cmp_hidden['nariz_tabique']) && $this->nmgp_cmp_hidden['nariz_tabique'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['nariz_tabique']);
       $sStyleHidden_nariz_tabique = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_nariz_tabique = 'display: none;';
   $sStyleReadInp_nariz_tabique = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['nariz_tabique']) && $this->nmgp_cmp_readonly['nariz_tabique'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['nariz_tabique']);
       $sStyleReadLab_nariz_tabique = '';
       $sStyleReadInp_nariz_tabique = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['nariz_tabique']) && $this->nmgp_cmp_hidden['nariz_tabique'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="nariz_tabique" value="<?php echo $this->form_encode_input($nariz_tabique) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_nariz_tabique_line" id="hidden_field_data_nariz_tabique" style="<?php echo $sStyleHidden_nariz_tabique; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_nariz_tabique_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_nariz_tabique_label" style=""><span id="id_label_nariz_tabique"><?php echo $this->nm_new_label['nariz_tabique']; ?></span></span><br>
<?php
$nariz_tabique_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($nariz_tabique));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["nariz_tabique"]) &&  $this->nmgp_cmp_readonly["nariz_tabique"] == "on") { 

 ?>
<input type="hidden" name="nariz_tabique" value="<?php echo $this->form_encode_input($nariz_tabique) . "\">" . $nariz_tabique_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_nariz_tabique" class="sc-ui-readonly-nariz_tabique css_nariz_tabique_line" style="<?php echo $sStyleReadLab_nariz_tabique; ?>"><?php echo $this->form_format_readonly("nariz_tabique", $this->form_encode_input($nariz_tabique_val)); ?></span><span id="id_read_off_nariz_tabique" class="css_read_off_nariz_tabique<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_nariz_tabique; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_nariz_tabique_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="nariz_tabique" id="id_sc_field_nariz_tabique" rows="2" cols="20"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $nariz_tabique; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_nariz_tabique_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_nariz_tabique_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['nariz_rinorrea']))
    {
        $this->nm_new_label['nariz_rinorrea'] = "Rinorrea";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $nariz_rinorrea = $this->nariz_rinorrea;
   $sStyleHidden_nariz_rinorrea = '';
   if (isset($this->nmgp_cmp_hidden['nariz_rinorrea']) && $this->nmgp_cmp_hidden['nariz_rinorrea'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['nariz_rinorrea']);
       $sStyleHidden_nariz_rinorrea = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_nariz_rinorrea = 'display: none;';
   $sStyleReadInp_nariz_rinorrea = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['nariz_rinorrea']) && $this->nmgp_cmp_readonly['nariz_rinorrea'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['nariz_rinorrea']);
       $sStyleReadLab_nariz_rinorrea = '';
       $sStyleReadInp_nariz_rinorrea = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['nariz_rinorrea']) && $this->nmgp_cmp_hidden['nariz_rinorrea'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="nariz_rinorrea" value="<?php echo $this->form_encode_input($nariz_rinorrea) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_nariz_rinorrea_line" id="hidden_field_data_nariz_rinorrea" style="<?php echo $sStyleHidden_nariz_rinorrea; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_nariz_rinorrea_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_nariz_rinorrea_label" style=""><span id="id_label_nariz_rinorrea"><?php echo $this->nm_new_label['nariz_rinorrea']; ?></span></span><br>
<?php
$nariz_rinorrea_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($nariz_rinorrea));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["nariz_rinorrea"]) &&  $this->nmgp_cmp_readonly["nariz_rinorrea"] == "on") { 

 ?>
<input type="hidden" name="nariz_rinorrea" value="<?php echo $this->form_encode_input($nariz_rinorrea) . "\">" . $nariz_rinorrea_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_nariz_rinorrea" class="sc-ui-readonly-nariz_rinorrea css_nariz_rinorrea_line" style="<?php echo $sStyleReadLab_nariz_rinorrea; ?>"><?php echo $this->form_format_readonly("nariz_rinorrea", $this->form_encode_input($nariz_rinorrea_val)); ?></span><span id="id_read_off_nariz_rinorrea" class="css_read_off_nariz_rinorrea<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_nariz_rinorrea; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_nariz_rinorrea_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="nariz_rinorrea" id="id_sc_field_nariz_rinorrea" rows="2" cols="20"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $nariz_rinorrea; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_nariz_rinorrea_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_nariz_rinorrea_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['nariz_sangrado']))
    {
        $this->nm_new_label['nariz_sangrado'] = "Sangrado (epistaxis)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $nariz_sangrado = $this->nariz_sangrado;
   $sStyleHidden_nariz_sangrado = '';
   if (isset($this->nmgp_cmp_hidden['nariz_sangrado']) && $this->nmgp_cmp_hidden['nariz_sangrado'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['nariz_sangrado']);
       $sStyleHidden_nariz_sangrado = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_nariz_sangrado = 'display: none;';
   $sStyleReadInp_nariz_sangrado = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['nariz_sangrado']) && $this->nmgp_cmp_readonly['nariz_sangrado'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['nariz_sangrado']);
       $sStyleReadLab_nariz_sangrado = '';
       $sStyleReadInp_nariz_sangrado = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['nariz_sangrado']) && $this->nmgp_cmp_hidden['nariz_sangrado'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="nariz_sangrado" value="<?php echo $this->form_encode_input($nariz_sangrado) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_nariz_sangrado_line" id="hidden_field_data_nariz_sangrado" style="<?php echo $sStyleHidden_nariz_sangrado; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_nariz_sangrado_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_nariz_sangrado_label" style=""><span id="id_label_nariz_sangrado"><?php echo $this->nm_new_label['nariz_sangrado']; ?></span></span><br>
<?php
$nariz_sangrado_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($nariz_sangrado));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["nariz_sangrado"]) &&  $this->nmgp_cmp_readonly["nariz_sangrado"] == "on") { 

 ?>
<input type="hidden" name="nariz_sangrado" value="<?php echo $this->form_encode_input($nariz_sangrado) . "\">" . $nariz_sangrado_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_nariz_sangrado" class="sc-ui-readonly-nariz_sangrado css_nariz_sangrado_line" style="<?php echo $sStyleReadLab_nariz_sangrado; ?>"><?php echo $this->form_format_readonly("nariz_sangrado", $this->form_encode_input($nariz_sangrado_val)); ?></span><span id="id_read_off_nariz_sangrado" class="css_read_off_nariz_sangrado<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_nariz_sangrado; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_nariz_sangrado_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="nariz_sangrado" id="id_sc_field_nariz_sangrado" rows="2" cols="20"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $nariz_sangrado; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_nariz_sangrado_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_nariz_sangrado_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['nariz_otro']))
    {
        $this->nm_new_label['nariz_otro'] = "Otros";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $nariz_otro = $this->nariz_otro;
   $sStyleHidden_nariz_otro = '';
   if (isset($this->nmgp_cmp_hidden['nariz_otro']) && $this->nmgp_cmp_hidden['nariz_otro'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['nariz_otro']);
       $sStyleHidden_nariz_otro = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_nariz_otro = 'display: none;';
   $sStyleReadInp_nariz_otro = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['nariz_otro']) && $this->nmgp_cmp_readonly['nariz_otro'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['nariz_otro']);
       $sStyleReadLab_nariz_otro = '';
       $sStyleReadInp_nariz_otro = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['nariz_otro']) && $this->nmgp_cmp_hidden['nariz_otro'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="nariz_otro" value="<?php echo $this->form_encode_input($nariz_otro) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_nariz_otro_line" id="hidden_field_data_nariz_otro" style="<?php echo $sStyleHidden_nariz_otro; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_nariz_otro_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_nariz_otro_label" style=""><span id="id_label_nariz_otro"><?php echo $this->nm_new_label['nariz_otro']; ?></span></span><br>
<?php
$nariz_otro_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($nariz_otro));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["nariz_otro"]) &&  $this->nmgp_cmp_readonly["nariz_otro"] == "on") { 

 ?>
<input type="hidden" name="nariz_otro" value="<?php echo $this->form_encode_input($nariz_otro) . "\">" . $nariz_otro_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_nariz_otro" class="sc-ui-readonly-nariz_otro css_nariz_otro_line" style="<?php echo $sStyleReadLab_nariz_otro; ?>"><?php echo $this->form_format_readonly("nariz_otro", $this->form_encode_input($nariz_otro_val)); ?></span><span id="id_read_off_nariz_otro" class="css_read_off_nariz_otro<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_nariz_otro; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_nariz_otro_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="nariz_otro" id="id_sc_field_nariz_otro" rows="2" cols="20"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $nariz_otro; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_nariz_otro_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_nariz_otro_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_nariz_otro_dumb = ('' == $sStyleHidden_nariz_otro) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_nariz_otro_dumb" style="<?php echo $sStyleHidden_nariz_otro_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont">Boca</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['boca_mucosa_oral']))
    {
        $this->nm_new_label['boca_mucosa_oral'] = "Mucosa oral";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $boca_mucosa_oral = $this->boca_mucosa_oral;
   $sStyleHidden_boca_mucosa_oral = '';
   if (isset($this->nmgp_cmp_hidden['boca_mucosa_oral']) && $this->nmgp_cmp_hidden['boca_mucosa_oral'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['boca_mucosa_oral']);
       $sStyleHidden_boca_mucosa_oral = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_boca_mucosa_oral = 'display: none;';
   $sStyleReadInp_boca_mucosa_oral = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['boca_mucosa_oral']) && $this->nmgp_cmp_readonly['boca_mucosa_oral'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['boca_mucosa_oral']);
       $sStyleReadLab_boca_mucosa_oral = '';
       $sStyleReadInp_boca_mucosa_oral = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['boca_mucosa_oral']) && $this->nmgp_cmp_hidden['boca_mucosa_oral'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="boca_mucosa_oral" value="<?php echo $this->form_encode_input($boca_mucosa_oral) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_boca_mucosa_oral_line" id="hidden_field_data_boca_mucosa_oral" style="<?php echo $sStyleHidden_boca_mucosa_oral; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_boca_mucosa_oral_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_boca_mucosa_oral_label" style=""><span id="id_label_boca_mucosa_oral"><?php echo $this->nm_new_label['boca_mucosa_oral']; ?></span></span><br>
<?php
$boca_mucosa_oral_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($boca_mucosa_oral));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["boca_mucosa_oral"]) &&  $this->nmgp_cmp_readonly["boca_mucosa_oral"] == "on") { 

 ?>
<input type="hidden" name="boca_mucosa_oral" value="<?php echo $this->form_encode_input($boca_mucosa_oral) . "\">" . $boca_mucosa_oral_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_boca_mucosa_oral" class="sc-ui-readonly-boca_mucosa_oral css_boca_mucosa_oral_line" style="<?php echo $sStyleReadLab_boca_mucosa_oral; ?>"><?php echo $this->form_format_readonly("boca_mucosa_oral", $this->form_encode_input($boca_mucosa_oral_val)); ?></span><span id="id_read_off_boca_mucosa_oral" class="css_read_off_boca_mucosa_oral<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_boca_mucosa_oral; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_boca_mucosa_oral_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="boca_mucosa_oral" id="id_sc_field_boca_mucosa_oral" rows="2" cols="20"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $boca_mucosa_oral; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_boca_mucosa_oral_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_boca_mucosa_oral_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['boca_dentadura']))
    {
        $this->nm_new_label['boca_dentadura'] = "Dentadura";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $boca_dentadura = $this->boca_dentadura;
   $sStyleHidden_boca_dentadura = '';
   if (isset($this->nmgp_cmp_hidden['boca_dentadura']) && $this->nmgp_cmp_hidden['boca_dentadura'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['boca_dentadura']);
       $sStyleHidden_boca_dentadura = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_boca_dentadura = 'display: none;';
   $sStyleReadInp_boca_dentadura = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['boca_dentadura']) && $this->nmgp_cmp_readonly['boca_dentadura'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['boca_dentadura']);
       $sStyleReadLab_boca_dentadura = '';
       $sStyleReadInp_boca_dentadura = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['boca_dentadura']) && $this->nmgp_cmp_hidden['boca_dentadura'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="boca_dentadura" value="<?php echo $this->form_encode_input($boca_dentadura) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_boca_dentadura_line" id="hidden_field_data_boca_dentadura" style="<?php echo $sStyleHidden_boca_dentadura; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_boca_dentadura_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_boca_dentadura_label" style=""><span id="id_label_boca_dentadura"><?php echo $this->nm_new_label['boca_dentadura']; ?></span></span><br>
<?php
$boca_dentadura_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($boca_dentadura));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["boca_dentadura"]) &&  $this->nmgp_cmp_readonly["boca_dentadura"] == "on") { 

 ?>
<input type="hidden" name="boca_dentadura" value="<?php echo $this->form_encode_input($boca_dentadura) . "\">" . $boca_dentadura_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_boca_dentadura" class="sc-ui-readonly-boca_dentadura css_boca_dentadura_line" style="<?php echo $sStyleReadLab_boca_dentadura; ?>"><?php echo $this->form_format_readonly("boca_dentadura", $this->form_encode_input($boca_dentadura_val)); ?></span><span id="id_read_off_boca_dentadura" class="css_read_off_boca_dentadura<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_boca_dentadura; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_boca_dentadura_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="boca_dentadura" id="id_sc_field_boca_dentadura" rows="2" cols="20"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $boca_dentadura; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_boca_dentadura_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_boca_dentadura_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['boca_otro']))
    {
        $this->nm_new_label['boca_otro'] = "Otros";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $boca_otro = $this->boca_otro;
   $sStyleHidden_boca_otro = '';
   if (isset($this->nmgp_cmp_hidden['boca_otro']) && $this->nmgp_cmp_hidden['boca_otro'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['boca_otro']);
       $sStyleHidden_boca_otro = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_boca_otro = 'display: none;';
   $sStyleReadInp_boca_otro = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['boca_otro']) && $this->nmgp_cmp_readonly['boca_otro'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['boca_otro']);
       $sStyleReadLab_boca_otro = '';
       $sStyleReadInp_boca_otro = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['boca_otro']) && $this->nmgp_cmp_hidden['boca_otro'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="boca_otro" value="<?php echo $this->form_encode_input($boca_otro) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_boca_otro_line" id="hidden_field_data_boca_otro" style="<?php echo $sStyleHidden_boca_otro; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_boca_otro_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_boca_otro_label" style=""><span id="id_label_boca_otro"><?php echo $this->nm_new_label['boca_otro']; ?></span></span><br>
<?php
$boca_otro_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($boca_otro));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["boca_otro"]) &&  $this->nmgp_cmp_readonly["boca_otro"] == "on") { 

 ?>
<input type="hidden" name="boca_otro" value="<?php echo $this->form_encode_input($boca_otro) . "\">" . $boca_otro_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_boca_otro" class="sc-ui-readonly-boca_otro css_boca_otro_line" style="<?php echo $sStyleReadLab_boca_otro; ?>"><?php echo $this->form_format_readonly("boca_otro", $this->form_encode_input($boca_otro_val)); ?></span><span id="id_read_off_boca_otro" class="css_read_off_boca_otro<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_boca_otro; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_boca_otro_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="boca_otro" id="id_sc_field_boca_otro" rows="2" cols="20"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $boca_otro; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_boca_otro_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_boca_otro_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_boca_otro_dumb = ('' == $sStyleHidden_boca_otro) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_boca_otro_dumb" style="<?php echo $sStyleHidden_boca_otro_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont">Cuello</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cuello_movilidad']))
    {
        $this->nm_new_label['cuello_movilidad'] = "Movilidad";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cuello_movilidad = $this->cuello_movilidad;
   $sStyleHidden_cuello_movilidad = '';
   if (isset($this->nmgp_cmp_hidden['cuello_movilidad']) && $this->nmgp_cmp_hidden['cuello_movilidad'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cuello_movilidad']);
       $sStyleHidden_cuello_movilidad = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cuello_movilidad = 'display: none;';
   $sStyleReadInp_cuello_movilidad = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cuello_movilidad']) && $this->nmgp_cmp_readonly['cuello_movilidad'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cuello_movilidad']);
       $sStyleReadLab_cuello_movilidad = '';
       $sStyleReadInp_cuello_movilidad = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cuello_movilidad']) && $this->nmgp_cmp_hidden['cuello_movilidad'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cuello_movilidad" value="<?php echo $this->form_encode_input($cuello_movilidad) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cuello_movilidad_line" id="hidden_field_data_cuello_movilidad" style="<?php echo $sStyleHidden_cuello_movilidad; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cuello_movilidad_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cuello_movilidad_label" style=""><span id="id_label_cuello_movilidad"><?php echo $this->nm_new_label['cuello_movilidad']; ?></span></span><br>
<?php
$cuello_movilidad_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($cuello_movilidad));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cuello_movilidad"]) &&  $this->nmgp_cmp_readonly["cuello_movilidad"] == "on") { 

 ?>
<input type="hidden" name="cuello_movilidad" value="<?php echo $this->form_encode_input($cuello_movilidad) . "\">" . $cuello_movilidad_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_cuello_movilidad" class="sc-ui-readonly-cuello_movilidad css_cuello_movilidad_line" style="<?php echo $sStyleReadLab_cuello_movilidad; ?>"><?php echo $this->form_format_readonly("cuello_movilidad", $this->form_encode_input($cuello_movilidad_val)); ?></span><span id="id_read_off_cuello_movilidad" class="css_read_off_cuello_movilidad<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cuello_movilidad; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_cuello_movilidad_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="cuello_movilidad" id="id_sc_field_cuello_movilidad" rows="2" cols="20"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $cuello_movilidad; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cuello_movilidad_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cuello_movilidad_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cuello_masas']))
    {
        $this->nm_new_label['cuello_masas'] = "Masas";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cuello_masas = $this->cuello_masas;
   $sStyleHidden_cuello_masas = '';
   if (isset($this->nmgp_cmp_hidden['cuello_masas']) && $this->nmgp_cmp_hidden['cuello_masas'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cuello_masas']);
       $sStyleHidden_cuello_masas = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cuello_masas = 'display: none;';
   $sStyleReadInp_cuello_masas = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cuello_masas']) && $this->nmgp_cmp_readonly['cuello_masas'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cuello_masas']);
       $sStyleReadLab_cuello_masas = '';
       $sStyleReadInp_cuello_masas = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cuello_masas']) && $this->nmgp_cmp_hidden['cuello_masas'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cuello_masas" value="<?php echo $this->form_encode_input($cuello_masas) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cuello_masas_line" id="hidden_field_data_cuello_masas" style="<?php echo $sStyleHidden_cuello_masas; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cuello_masas_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cuello_masas_label" style=""><span id="id_label_cuello_masas"><?php echo $this->nm_new_label['cuello_masas']; ?></span></span><br>
<?php
$cuello_masas_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($cuello_masas));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cuello_masas"]) &&  $this->nmgp_cmp_readonly["cuello_masas"] == "on") { 

 ?>
<input type="hidden" name="cuello_masas" value="<?php echo $this->form_encode_input($cuello_masas) . "\">" . $cuello_masas_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_cuello_masas" class="sc-ui-readonly-cuello_masas css_cuello_masas_line" style="<?php echo $sStyleReadLab_cuello_masas; ?>"><?php echo $this->form_format_readonly("cuello_masas", $this->form_encode_input($cuello_masas_val)); ?></span><span id="id_read_off_cuello_masas" class="css_read_off_cuello_masas<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cuello_masas; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_cuello_masas_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="cuello_masas" id="id_sc_field_cuello_masas" rows="2" cols="20"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $cuello_masas; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cuello_masas_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cuello_masas_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cuello_adenopatias']))
    {
        $this->nm_new_label['cuello_adenopatias'] = "Adenopatias";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cuello_adenopatias = $this->cuello_adenopatias;
   $sStyleHidden_cuello_adenopatias = '';
   if (isset($this->nmgp_cmp_hidden['cuello_adenopatias']) && $this->nmgp_cmp_hidden['cuello_adenopatias'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cuello_adenopatias']);
       $sStyleHidden_cuello_adenopatias = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cuello_adenopatias = 'display: none;';
   $sStyleReadInp_cuello_adenopatias = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cuello_adenopatias']) && $this->nmgp_cmp_readonly['cuello_adenopatias'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cuello_adenopatias']);
       $sStyleReadLab_cuello_adenopatias = '';
       $sStyleReadInp_cuello_adenopatias = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cuello_adenopatias']) && $this->nmgp_cmp_hidden['cuello_adenopatias'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cuello_adenopatias" value="<?php echo $this->form_encode_input($cuello_adenopatias) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cuello_adenopatias_line" id="hidden_field_data_cuello_adenopatias" style="<?php echo $sStyleHidden_cuello_adenopatias; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cuello_adenopatias_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cuello_adenopatias_label" style=""><span id="id_label_cuello_adenopatias"><?php echo $this->nm_new_label['cuello_adenopatias']; ?></span></span><br>
<?php
$cuello_adenopatias_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($cuello_adenopatias));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cuello_adenopatias"]) &&  $this->nmgp_cmp_readonly["cuello_adenopatias"] == "on") { 

 ?>
<input type="hidden" name="cuello_adenopatias" value="<?php echo $this->form_encode_input($cuello_adenopatias) . "\">" . $cuello_adenopatias_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_cuello_adenopatias" class="sc-ui-readonly-cuello_adenopatias css_cuello_adenopatias_line" style="<?php echo $sStyleReadLab_cuello_adenopatias; ?>"><?php echo $this->form_format_readonly("cuello_adenopatias", $this->form_encode_input($cuello_adenopatias_val)); ?></span><span id="id_read_off_cuello_adenopatias" class="css_read_off_cuello_adenopatias<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cuello_adenopatias; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_cuello_adenopatias_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="cuello_adenopatias" id="id_sc_field_cuello_adenopatias" rows="2" cols="20"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $cuello_adenopatias; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cuello_adenopatias_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cuello_adenopatias_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cuello_ing_yugular']))
    {
        $this->nm_new_label['cuello_ing_yugular'] = "Ingurgitación yugular";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cuello_ing_yugular = $this->cuello_ing_yugular;
   $sStyleHidden_cuello_ing_yugular = '';
   if (isset($this->nmgp_cmp_hidden['cuello_ing_yugular']) && $this->nmgp_cmp_hidden['cuello_ing_yugular'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cuello_ing_yugular']);
       $sStyleHidden_cuello_ing_yugular = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cuello_ing_yugular = 'display: none;';
   $sStyleReadInp_cuello_ing_yugular = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cuello_ing_yugular']) && $this->nmgp_cmp_readonly['cuello_ing_yugular'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cuello_ing_yugular']);
       $sStyleReadLab_cuello_ing_yugular = '';
       $sStyleReadInp_cuello_ing_yugular = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cuello_ing_yugular']) && $this->nmgp_cmp_hidden['cuello_ing_yugular'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cuello_ing_yugular" value="<?php echo $this->form_encode_input($cuello_ing_yugular) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cuello_ing_yugular_line" id="hidden_field_data_cuello_ing_yugular" style="<?php echo $sStyleHidden_cuello_ing_yugular; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cuello_ing_yugular_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cuello_ing_yugular_label" style=""><span id="id_label_cuello_ing_yugular"><?php echo $this->nm_new_label['cuello_ing_yugular']; ?></span></span><br>
<?php
$cuello_ing_yugular_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($cuello_ing_yugular));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cuello_ing_yugular"]) &&  $this->nmgp_cmp_readonly["cuello_ing_yugular"] == "on") { 

 ?>
<input type="hidden" name="cuello_ing_yugular" value="<?php echo $this->form_encode_input($cuello_ing_yugular) . "\">" . $cuello_ing_yugular_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_cuello_ing_yugular" class="sc-ui-readonly-cuello_ing_yugular css_cuello_ing_yugular_line" style="<?php echo $sStyleReadLab_cuello_ing_yugular; ?>"><?php echo $this->form_format_readonly("cuello_ing_yugular", $this->form_encode_input($cuello_ing_yugular_val)); ?></span><span id="id_read_off_cuello_ing_yugular" class="css_read_off_cuello_ing_yugular<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cuello_ing_yugular; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_cuello_ing_yugular_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="cuello_ing_yugular" id="id_sc_field_cuello_ing_yugular" rows="2" cols="20"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $cuello_ing_yugular; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cuello_ing_yugular_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cuello_ing_yugular_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cuello_otro']))
    {
        $this->nm_new_label['cuello_otro'] = "Otros";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cuello_otro = $this->cuello_otro;
   $sStyleHidden_cuello_otro = '';
   if (isset($this->nmgp_cmp_hidden['cuello_otro']) && $this->nmgp_cmp_hidden['cuello_otro'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cuello_otro']);
       $sStyleHidden_cuello_otro = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cuello_otro = 'display: none;';
   $sStyleReadInp_cuello_otro = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cuello_otro']) && $this->nmgp_cmp_readonly['cuello_otro'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cuello_otro']);
       $sStyleReadLab_cuello_otro = '';
       $sStyleReadInp_cuello_otro = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cuello_otro']) && $this->nmgp_cmp_hidden['cuello_otro'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cuello_otro" value="<?php echo $this->form_encode_input($cuello_otro) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cuello_otro_line" id="hidden_field_data_cuello_otro" style="<?php echo $sStyleHidden_cuello_otro; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cuello_otro_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cuello_otro_label" style=""><span id="id_label_cuello_otro"><?php echo $this->nm_new_label['cuello_otro']; ?></span></span><br>
<?php
$cuello_otro_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($cuello_otro));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cuello_otro"]) &&  $this->nmgp_cmp_readonly["cuello_otro"] == "on") { 

 ?>
<input type="hidden" name="cuello_otro" value="<?php echo $this->form_encode_input($cuello_otro) . "\">" . $cuello_otro_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_cuello_otro" class="sc-ui-readonly-cuello_otro css_cuello_otro_line" style="<?php echo $sStyleReadLab_cuello_otro; ?>"><?php echo $this->form_format_readonly("cuello_otro", $this->form_encode_input($cuello_otro_val)); ?></span><span id="id_read_off_cuello_otro" class="css_read_off_cuello_otro<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cuello_otro; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_cuello_otro_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="cuello_otro" id="id_sc_field_cuello_otro" rows="2" cols="20"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $cuello_otro; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cuello_otro_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cuello_otro_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_cuello_otro_dumb = ('' == $sStyleHidden_cuello_otro) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_cuello_otro_dumb" style="<?php echo $sStyleHidden_cuello_otro_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont">Tórax</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['torax_expansion']))
    {
        $this->nm_new_label['torax_expansion'] = "Expansión torácica";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $torax_expansion = $this->torax_expansion;
   $sStyleHidden_torax_expansion = '';
   if (isset($this->nmgp_cmp_hidden['torax_expansion']) && $this->nmgp_cmp_hidden['torax_expansion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['torax_expansion']);
       $sStyleHidden_torax_expansion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_torax_expansion = 'display: none;';
   $sStyleReadInp_torax_expansion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['torax_expansion']) && $this->nmgp_cmp_readonly['torax_expansion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['torax_expansion']);
       $sStyleReadLab_torax_expansion = '';
       $sStyleReadInp_torax_expansion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['torax_expansion']) && $this->nmgp_cmp_hidden['torax_expansion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="torax_expansion" value="<?php echo $this->form_encode_input($torax_expansion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_torax_expansion_line" id="hidden_field_data_torax_expansion" style="<?php echo $sStyleHidden_torax_expansion; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_torax_expansion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_torax_expansion_label" style=""><span id="id_label_torax_expansion"><?php echo $this->nm_new_label['torax_expansion']; ?></span></span><br>
<?php
$torax_expansion_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($torax_expansion));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["torax_expansion"]) &&  $this->nmgp_cmp_readonly["torax_expansion"] == "on") { 

 ?>
<input type="hidden" name="torax_expansion" value="<?php echo $this->form_encode_input($torax_expansion) . "\">" . $torax_expansion_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_torax_expansion" class="sc-ui-readonly-torax_expansion css_torax_expansion_line" style="<?php echo $sStyleReadLab_torax_expansion; ?>"><?php echo $this->form_format_readonly("torax_expansion", $this->form_encode_input($torax_expansion_val)); ?></span><span id="id_read_off_torax_expansion" class="css_read_off_torax_expansion<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_torax_expansion; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_torax_expansion_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="torax_expansion" id="id_sc_field_torax_expansion" rows="2" cols="20"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $torax_expansion; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_torax_expansion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_torax_expansion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['torax_ganglios']))
    {
        $this->nm_new_label['torax_ganglios'] = "Ganglios axilares";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $torax_ganglios = $this->torax_ganglios;
   $sStyleHidden_torax_ganglios = '';
   if (isset($this->nmgp_cmp_hidden['torax_ganglios']) && $this->nmgp_cmp_hidden['torax_ganglios'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['torax_ganglios']);
       $sStyleHidden_torax_ganglios = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_torax_ganglios = 'display: none;';
   $sStyleReadInp_torax_ganglios = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['torax_ganglios']) && $this->nmgp_cmp_readonly['torax_ganglios'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['torax_ganglios']);
       $sStyleReadLab_torax_ganglios = '';
       $sStyleReadInp_torax_ganglios = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['torax_ganglios']) && $this->nmgp_cmp_hidden['torax_ganglios'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="torax_ganglios" value="<?php echo $this->form_encode_input($torax_ganglios) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_torax_ganglios_line" id="hidden_field_data_torax_ganglios" style="<?php echo $sStyleHidden_torax_ganglios; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_torax_ganglios_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_torax_ganglios_label" style=""><span id="id_label_torax_ganglios"><?php echo $this->nm_new_label['torax_ganglios']; ?></span></span><br>
<?php
$torax_ganglios_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($torax_ganglios));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["torax_ganglios"]) &&  $this->nmgp_cmp_readonly["torax_ganglios"] == "on") { 

 ?>
<input type="hidden" name="torax_ganglios" value="<?php echo $this->form_encode_input($torax_ganglios) . "\">" . $torax_ganglios_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_torax_ganglios" class="sc-ui-readonly-torax_ganglios css_torax_ganglios_line" style="<?php echo $sStyleReadLab_torax_ganglios; ?>"><?php echo $this->form_format_readonly("torax_ganglios", $this->form_encode_input($torax_ganglios_val)); ?></span><span id="id_read_off_torax_ganglios" class="css_read_off_torax_ganglios<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_torax_ganglios; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_torax_ganglios_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="torax_ganglios" id="id_sc_field_torax_ganglios" rows="2" cols="20"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $torax_ganglios; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_torax_ganglios_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_torax_ganglios_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['torax_mamas']))
    {
        $this->nm_new_label['torax_mamas'] = "Mamas y pezón";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $torax_mamas = $this->torax_mamas;
   $sStyleHidden_torax_mamas = '';
   if (isset($this->nmgp_cmp_hidden['torax_mamas']) && $this->nmgp_cmp_hidden['torax_mamas'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['torax_mamas']);
       $sStyleHidden_torax_mamas = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_torax_mamas = 'display: none;';
   $sStyleReadInp_torax_mamas = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['torax_mamas']) && $this->nmgp_cmp_readonly['torax_mamas'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['torax_mamas']);
       $sStyleReadLab_torax_mamas = '';
       $sStyleReadInp_torax_mamas = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['torax_mamas']) && $this->nmgp_cmp_hidden['torax_mamas'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="torax_mamas" value="<?php echo $this->form_encode_input($torax_mamas) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_torax_mamas_line" id="hidden_field_data_torax_mamas" style="<?php echo $sStyleHidden_torax_mamas; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_torax_mamas_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_torax_mamas_label" style=""><span id="id_label_torax_mamas"><?php echo $this->nm_new_label['torax_mamas']; ?></span></span><br>
<?php
$torax_mamas_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($torax_mamas));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["torax_mamas"]) &&  $this->nmgp_cmp_readonly["torax_mamas"] == "on") { 

 ?>
<input type="hidden" name="torax_mamas" value="<?php echo $this->form_encode_input($torax_mamas) . "\">" . $torax_mamas_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_torax_mamas" class="sc-ui-readonly-torax_mamas css_torax_mamas_line" style="<?php echo $sStyleReadLab_torax_mamas; ?>"><?php echo $this->form_format_readonly("torax_mamas", $this->form_encode_input($torax_mamas_val)); ?></span><span id="id_read_off_torax_mamas" class="css_read_off_torax_mamas<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_torax_mamas; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_torax_mamas_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="torax_mamas" id="id_sc_field_torax_mamas" rows="2" cols="20"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $torax_mamas; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_torax_mamas_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_torax_mamas_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['torax_otro']))
    {
        $this->nm_new_label['torax_otro'] = "Otros";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $torax_otro = $this->torax_otro;
   $sStyleHidden_torax_otro = '';
   if (isset($this->nmgp_cmp_hidden['torax_otro']) && $this->nmgp_cmp_hidden['torax_otro'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['torax_otro']);
       $sStyleHidden_torax_otro = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_torax_otro = 'display: none;';
   $sStyleReadInp_torax_otro = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['torax_otro']) && $this->nmgp_cmp_readonly['torax_otro'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['torax_otro']);
       $sStyleReadLab_torax_otro = '';
       $sStyleReadInp_torax_otro = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['torax_otro']) && $this->nmgp_cmp_hidden['torax_otro'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="torax_otro" value="<?php echo $this->form_encode_input($torax_otro) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_torax_otro_line" id="hidden_field_data_torax_otro" style="<?php echo $sStyleHidden_torax_otro; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_torax_otro_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_torax_otro_label" style=""><span id="id_label_torax_otro"><?php echo $this->nm_new_label['torax_otro']; ?></span></span><br>
<?php
$torax_otro_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($torax_otro));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["torax_otro"]) &&  $this->nmgp_cmp_readonly["torax_otro"] == "on") { 

 ?>
<input type="hidden" name="torax_otro" value="<?php echo $this->form_encode_input($torax_otro) . "\">" . $torax_otro_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_torax_otro" class="sc-ui-readonly-torax_otro css_torax_otro_line" style="<?php echo $sStyleReadLab_torax_otro; ?>"><?php echo $this->form_format_readonly("torax_otro", $this->form_encode_input($torax_otro_val)); ?></span><span id="id_read_off_torax_otro" class="css_read_off_torax_otro<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_torax_otro; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_torax_otro_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="torax_otro" id="id_sc_field_torax_otro" rows="2" cols="20"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $torax_otro; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_torax_otro_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_torax_otro_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_torax_otro_dumb = ('' == $sStyleHidden_torax_otro) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_torax_otro_dumb" style="<?php echo $sStyleHidden_torax_otro_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont">Cardio Pulmonar</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cardio_ruidos']))
    {
        $this->nm_new_label['cardio_ruidos'] = "Ruidos Cardiacos";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cardio_ruidos = $this->cardio_ruidos;
   $sStyleHidden_cardio_ruidos = '';
   if (isset($this->nmgp_cmp_hidden['cardio_ruidos']) && $this->nmgp_cmp_hidden['cardio_ruidos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cardio_ruidos']);
       $sStyleHidden_cardio_ruidos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cardio_ruidos = 'display: none;';
   $sStyleReadInp_cardio_ruidos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cardio_ruidos']) && $this->nmgp_cmp_readonly['cardio_ruidos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cardio_ruidos']);
       $sStyleReadLab_cardio_ruidos = '';
       $sStyleReadInp_cardio_ruidos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cardio_ruidos']) && $this->nmgp_cmp_hidden['cardio_ruidos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cardio_ruidos" value="<?php echo $this->form_encode_input($cardio_ruidos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cardio_ruidos_line" id="hidden_field_data_cardio_ruidos" style="<?php echo $sStyleHidden_cardio_ruidos; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cardio_ruidos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cardio_ruidos_label" style=""><span id="id_label_cardio_ruidos"><?php echo $this->nm_new_label['cardio_ruidos']; ?></span></span><br>
<?php
$cardio_ruidos_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($cardio_ruidos));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cardio_ruidos"]) &&  $this->nmgp_cmp_readonly["cardio_ruidos"] == "on") { 

 ?>
<input type="hidden" name="cardio_ruidos" value="<?php echo $this->form_encode_input($cardio_ruidos) . "\">" . $cardio_ruidos_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_cardio_ruidos" class="sc-ui-readonly-cardio_ruidos css_cardio_ruidos_line" style="<?php echo $sStyleReadLab_cardio_ruidos; ?>"><?php echo $this->form_format_readonly("cardio_ruidos", $this->form_encode_input($cardio_ruidos_val)); ?></span><span id="id_read_off_cardio_ruidos" class="css_read_off_cardio_ruidos<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cardio_ruidos; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_cardio_ruidos_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="cardio_ruidos" id="id_sc_field_cardio_ruidos" rows="2" cols="20"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $cardio_ruidos; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cardio_ruidos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cardio_ruidos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cardio_auscultacion']))
    {
        $this->nm_new_label['cardio_auscultacion'] = "Auscultacion pulmonar";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cardio_auscultacion = $this->cardio_auscultacion;
   $sStyleHidden_cardio_auscultacion = '';
   if (isset($this->nmgp_cmp_hidden['cardio_auscultacion']) && $this->nmgp_cmp_hidden['cardio_auscultacion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cardio_auscultacion']);
       $sStyleHidden_cardio_auscultacion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cardio_auscultacion = 'display: none;';
   $sStyleReadInp_cardio_auscultacion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cardio_auscultacion']) && $this->nmgp_cmp_readonly['cardio_auscultacion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cardio_auscultacion']);
       $sStyleReadLab_cardio_auscultacion = '';
       $sStyleReadInp_cardio_auscultacion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cardio_auscultacion']) && $this->nmgp_cmp_hidden['cardio_auscultacion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cardio_auscultacion" value="<?php echo $this->form_encode_input($cardio_auscultacion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cardio_auscultacion_line" id="hidden_field_data_cardio_auscultacion" style="<?php echo $sStyleHidden_cardio_auscultacion; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cardio_auscultacion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cardio_auscultacion_label" style=""><span id="id_label_cardio_auscultacion"><?php echo $this->nm_new_label['cardio_auscultacion']; ?></span></span><br>
<?php
$cardio_auscultacion_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($cardio_auscultacion));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cardio_auscultacion"]) &&  $this->nmgp_cmp_readonly["cardio_auscultacion"] == "on") { 

 ?>
<input type="hidden" name="cardio_auscultacion" value="<?php echo $this->form_encode_input($cardio_auscultacion) . "\">" . $cardio_auscultacion_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_cardio_auscultacion" class="sc-ui-readonly-cardio_auscultacion css_cardio_auscultacion_line" style="<?php echo $sStyleReadLab_cardio_auscultacion; ?>"><?php echo $this->form_format_readonly("cardio_auscultacion", $this->form_encode_input($cardio_auscultacion_val)); ?></span><span id="id_read_off_cardio_auscultacion" class="css_read_off_cardio_auscultacion<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cardio_auscultacion; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_cardio_auscultacion_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="cardio_auscultacion" id="id_sc_field_cardio_auscultacion" rows="2" cols="20"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $cardio_auscultacion; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cardio_auscultacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cardio_auscultacion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cardio_otros']))
    {
        $this->nm_new_label['cardio_otros'] = "Otros";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cardio_otros = $this->cardio_otros;
   $sStyleHidden_cardio_otros = '';
   if (isset($this->nmgp_cmp_hidden['cardio_otros']) && $this->nmgp_cmp_hidden['cardio_otros'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cardio_otros']);
       $sStyleHidden_cardio_otros = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cardio_otros = 'display: none;';
   $sStyleReadInp_cardio_otros = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cardio_otros']) && $this->nmgp_cmp_readonly['cardio_otros'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cardio_otros']);
       $sStyleReadLab_cardio_otros = '';
       $sStyleReadInp_cardio_otros = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cardio_otros']) && $this->nmgp_cmp_hidden['cardio_otros'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cardio_otros" value="<?php echo $this->form_encode_input($cardio_otros) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cardio_otros_line" id="hidden_field_data_cardio_otros" style="<?php echo $sStyleHidden_cardio_otros; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cardio_otros_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cardio_otros_label" style=""><span id="id_label_cardio_otros"><?php echo $this->nm_new_label['cardio_otros']; ?></span></span><br>
<?php
$cardio_otros_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($cardio_otros));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cardio_otros"]) &&  $this->nmgp_cmp_readonly["cardio_otros"] == "on") { 

 ?>
<input type="hidden" name="cardio_otros" value="<?php echo $this->form_encode_input($cardio_otros) . "\">" . $cardio_otros_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_cardio_otros" class="sc-ui-readonly-cardio_otros css_cardio_otros_line" style="<?php echo $sStyleReadLab_cardio_otros; ?>"><?php echo $this->form_format_readonly("cardio_otros", $this->form_encode_input($cardio_otros_val)); ?></span><span id="id_read_off_cardio_otros" class="css_read_off_cardio_otros<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cardio_otros; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_cardio_otros_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="cardio_otros" id="id_sc_field_cardio_otros" rows="2" cols="20"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $cardio_otros; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cardio_otros_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cardio_otros_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_cardio_otros_dumb = ('' == $sStyleHidden_cardio_otros) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_cardio_otros_dumb" style="<?php echo $sStyleHidden_cardio_otros_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_10"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_10"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_10" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">Abdomen</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['abdomen_inspeccion']))
    {
        $this->nm_new_label['abdomen_inspeccion'] = "Inspección";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $abdomen_inspeccion = $this->abdomen_inspeccion;
   $sStyleHidden_abdomen_inspeccion = '';
   if (isset($this->nmgp_cmp_hidden['abdomen_inspeccion']) && $this->nmgp_cmp_hidden['abdomen_inspeccion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['abdomen_inspeccion']);
       $sStyleHidden_abdomen_inspeccion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_abdomen_inspeccion = 'display: none;';
   $sStyleReadInp_abdomen_inspeccion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['abdomen_inspeccion']) && $this->nmgp_cmp_readonly['abdomen_inspeccion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['abdomen_inspeccion']);
       $sStyleReadLab_abdomen_inspeccion = '';
       $sStyleReadInp_abdomen_inspeccion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['abdomen_inspeccion']) && $this->nmgp_cmp_hidden['abdomen_inspeccion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="abdomen_inspeccion" value="<?php echo $this->form_encode_input($abdomen_inspeccion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_abdomen_inspeccion_line" id="hidden_field_data_abdomen_inspeccion" style="<?php echo $sStyleHidden_abdomen_inspeccion; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_abdomen_inspeccion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_abdomen_inspeccion_label" style=""><span id="id_label_abdomen_inspeccion"><?php echo $this->nm_new_label['abdomen_inspeccion']; ?></span></span><br>
<?php
$abdomen_inspeccion_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($abdomen_inspeccion));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["abdomen_inspeccion"]) &&  $this->nmgp_cmp_readonly["abdomen_inspeccion"] == "on") { 

 ?>
<input type="hidden" name="abdomen_inspeccion" value="<?php echo $this->form_encode_input($abdomen_inspeccion) . "\">" . $abdomen_inspeccion_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_abdomen_inspeccion" class="sc-ui-readonly-abdomen_inspeccion css_abdomen_inspeccion_line" style="<?php echo $sStyleReadLab_abdomen_inspeccion; ?>"><?php echo $this->form_format_readonly("abdomen_inspeccion", $this->form_encode_input($abdomen_inspeccion_val)); ?></span><span id="id_read_off_abdomen_inspeccion" class="css_read_off_abdomen_inspeccion<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_abdomen_inspeccion; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_abdomen_inspeccion_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="abdomen_inspeccion" id="id_sc_field_abdomen_inspeccion" rows="2" cols="20"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $abdomen_inspeccion; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_abdomen_inspeccion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_abdomen_inspeccion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['abdomen_palpacion']))
    {
        $this->nm_new_label['abdomen_palpacion'] = "Palpación";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $abdomen_palpacion = $this->abdomen_palpacion;
   $sStyleHidden_abdomen_palpacion = '';
   if (isset($this->nmgp_cmp_hidden['abdomen_palpacion']) && $this->nmgp_cmp_hidden['abdomen_palpacion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['abdomen_palpacion']);
       $sStyleHidden_abdomen_palpacion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_abdomen_palpacion = 'display: none;';
   $sStyleReadInp_abdomen_palpacion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['abdomen_palpacion']) && $this->nmgp_cmp_readonly['abdomen_palpacion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['abdomen_palpacion']);
       $sStyleReadLab_abdomen_palpacion = '';
       $sStyleReadInp_abdomen_palpacion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['abdomen_palpacion']) && $this->nmgp_cmp_hidden['abdomen_palpacion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="abdomen_palpacion" value="<?php echo $this->form_encode_input($abdomen_palpacion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_abdomen_palpacion_line" id="hidden_field_data_abdomen_palpacion" style="<?php echo $sStyleHidden_abdomen_palpacion; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_abdomen_palpacion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_abdomen_palpacion_label" style=""><span id="id_label_abdomen_palpacion"><?php echo $this->nm_new_label['abdomen_palpacion']; ?></span></span><br>
<?php
$abdomen_palpacion_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($abdomen_palpacion));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["abdomen_palpacion"]) &&  $this->nmgp_cmp_readonly["abdomen_palpacion"] == "on") { 

 ?>
<input type="hidden" name="abdomen_palpacion" value="<?php echo $this->form_encode_input($abdomen_palpacion) . "\">" . $abdomen_palpacion_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_abdomen_palpacion" class="sc-ui-readonly-abdomen_palpacion css_abdomen_palpacion_line" style="<?php echo $sStyleReadLab_abdomen_palpacion; ?>"><?php echo $this->form_format_readonly("abdomen_palpacion", $this->form_encode_input($abdomen_palpacion_val)); ?></span><span id="id_read_off_abdomen_palpacion" class="css_read_off_abdomen_palpacion<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_abdomen_palpacion; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_abdomen_palpacion_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="abdomen_palpacion" id="id_sc_field_abdomen_palpacion" rows="2" cols="20"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $abdomen_palpacion; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_abdomen_palpacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_abdomen_palpacion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['abdomen_auscultacion']))
    {
        $this->nm_new_label['abdomen_auscultacion'] = "Auscultación";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $abdomen_auscultacion = $this->abdomen_auscultacion;
   $sStyleHidden_abdomen_auscultacion = '';
   if (isset($this->nmgp_cmp_hidden['abdomen_auscultacion']) && $this->nmgp_cmp_hidden['abdomen_auscultacion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['abdomen_auscultacion']);
       $sStyleHidden_abdomen_auscultacion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_abdomen_auscultacion = 'display: none;';
   $sStyleReadInp_abdomen_auscultacion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['abdomen_auscultacion']) && $this->nmgp_cmp_readonly['abdomen_auscultacion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['abdomen_auscultacion']);
       $sStyleReadLab_abdomen_auscultacion = '';
       $sStyleReadInp_abdomen_auscultacion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['abdomen_auscultacion']) && $this->nmgp_cmp_hidden['abdomen_auscultacion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="abdomen_auscultacion" value="<?php echo $this->form_encode_input($abdomen_auscultacion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_abdomen_auscultacion_line" id="hidden_field_data_abdomen_auscultacion" style="<?php echo $sStyleHidden_abdomen_auscultacion; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_abdomen_auscultacion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_abdomen_auscultacion_label" style=""><span id="id_label_abdomen_auscultacion"><?php echo $this->nm_new_label['abdomen_auscultacion']; ?></span></span><br>
<?php
$abdomen_auscultacion_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($abdomen_auscultacion));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["abdomen_auscultacion"]) &&  $this->nmgp_cmp_readonly["abdomen_auscultacion"] == "on") { 

 ?>
<input type="hidden" name="abdomen_auscultacion" value="<?php echo $this->form_encode_input($abdomen_auscultacion) . "\">" . $abdomen_auscultacion_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_abdomen_auscultacion" class="sc-ui-readonly-abdomen_auscultacion css_abdomen_auscultacion_line" style="<?php echo $sStyleReadLab_abdomen_auscultacion; ?>"><?php echo $this->form_format_readonly("abdomen_auscultacion", $this->form_encode_input($abdomen_auscultacion_val)); ?></span><span id="id_read_off_abdomen_auscultacion" class="css_read_off_abdomen_auscultacion<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_abdomen_auscultacion; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_abdomen_auscultacion_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="abdomen_auscultacion" id="id_sc_field_abdomen_auscultacion" rows="2" cols="20"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $abdomen_auscultacion; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_abdomen_auscultacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_abdomen_auscultacion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['abdomen_otros']))
    {
        $this->nm_new_label['abdomen_otros'] = "Otros";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $abdomen_otros = $this->abdomen_otros;
   $sStyleHidden_abdomen_otros = '';
   if (isset($this->nmgp_cmp_hidden['abdomen_otros']) && $this->nmgp_cmp_hidden['abdomen_otros'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['abdomen_otros']);
       $sStyleHidden_abdomen_otros = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_abdomen_otros = 'display: none;';
   $sStyleReadInp_abdomen_otros = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['abdomen_otros']) && $this->nmgp_cmp_readonly['abdomen_otros'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['abdomen_otros']);
       $sStyleReadLab_abdomen_otros = '';
       $sStyleReadInp_abdomen_otros = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['abdomen_otros']) && $this->nmgp_cmp_hidden['abdomen_otros'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="abdomen_otros" value="<?php echo $this->form_encode_input($abdomen_otros) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_abdomen_otros_line" id="hidden_field_data_abdomen_otros" style="<?php echo $sStyleHidden_abdomen_otros; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_abdomen_otros_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_abdomen_otros_label" style=""><span id="id_label_abdomen_otros"><?php echo $this->nm_new_label['abdomen_otros']; ?></span></span><br>
<?php
$abdomen_otros_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($abdomen_otros));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["abdomen_otros"]) &&  $this->nmgp_cmp_readonly["abdomen_otros"] == "on") { 

 ?>
<input type="hidden" name="abdomen_otros" value="<?php echo $this->form_encode_input($abdomen_otros) . "\">" . $abdomen_otros_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_abdomen_otros" class="sc-ui-readonly-abdomen_otros css_abdomen_otros_line" style="<?php echo $sStyleReadLab_abdomen_otros; ?>"><?php echo $this->form_format_readonly("abdomen_otros", $this->form_encode_input($abdomen_otros_val)); ?></span><span id="id_read_off_abdomen_otros" class="css_read_off_abdomen_otros<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_abdomen_otros; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_abdomen_otros_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="abdomen_otros" id="id_sc_field_abdomen_otros" rows="2" cols="20"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $abdomen_otros; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_abdomen_otros_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_abdomen_otros_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_abdomen_otros_dumb = ('' == $sStyleHidden_abdomen_otros) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_abdomen_otros_dumb" style="<?php echo $sStyleHidden_abdomen_otros_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_11"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_11"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_11" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">Genitales</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['genitales_externos']))
    {
        $this->nm_new_label['genitales_externos'] = "Genitales externos";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $genitales_externos = $this->genitales_externos;
   $sStyleHidden_genitales_externos = '';
   if (isset($this->nmgp_cmp_hidden['genitales_externos']) && $this->nmgp_cmp_hidden['genitales_externos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['genitales_externos']);
       $sStyleHidden_genitales_externos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_genitales_externos = 'display: none;';
   $sStyleReadInp_genitales_externos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['genitales_externos']) && $this->nmgp_cmp_readonly['genitales_externos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['genitales_externos']);
       $sStyleReadLab_genitales_externos = '';
       $sStyleReadInp_genitales_externos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['genitales_externos']) && $this->nmgp_cmp_hidden['genitales_externos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="genitales_externos" value="<?php echo $this->form_encode_input($genitales_externos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_genitales_externos_line" id="hidden_field_data_genitales_externos" style="<?php echo $sStyleHidden_genitales_externos; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_genitales_externos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_genitales_externos_label" style=""><span id="id_label_genitales_externos"><?php echo $this->nm_new_label['genitales_externos']; ?></span></span><br>
<?php
$genitales_externos_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($genitales_externos));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["genitales_externos"]) &&  $this->nmgp_cmp_readonly["genitales_externos"] == "on") { 

 ?>
<input type="hidden" name="genitales_externos" value="<?php echo $this->form_encode_input($genitales_externos) . "\">" . $genitales_externos_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_genitales_externos" class="sc-ui-readonly-genitales_externos css_genitales_externos_line" style="<?php echo $sStyleReadLab_genitales_externos; ?>"><?php echo $this->form_format_readonly("genitales_externos", $this->form_encode_input($genitales_externos_val)); ?></span><span id="id_read_off_genitales_externos" class="css_read_off_genitales_externos<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_genitales_externos; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_genitales_externos_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="genitales_externos" id="id_sc_field_genitales_externos" rows="2" cols="20"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $genitales_externos; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_genitales_externos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_genitales_externos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['genitales_tacto']))
    {
        $this->nm_new_label['genitales_tacto'] = "Tacto vaginal";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $genitales_tacto = $this->genitales_tacto;
   $sStyleHidden_genitales_tacto = '';
   if (isset($this->nmgp_cmp_hidden['genitales_tacto']) && $this->nmgp_cmp_hidden['genitales_tacto'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['genitales_tacto']);
       $sStyleHidden_genitales_tacto = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_genitales_tacto = 'display: none;';
   $sStyleReadInp_genitales_tacto = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['genitales_tacto']) && $this->nmgp_cmp_readonly['genitales_tacto'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['genitales_tacto']);
       $sStyleReadLab_genitales_tacto = '';
       $sStyleReadInp_genitales_tacto = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['genitales_tacto']) && $this->nmgp_cmp_hidden['genitales_tacto'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="genitales_tacto" value="<?php echo $this->form_encode_input($genitales_tacto) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_genitales_tacto_line" id="hidden_field_data_genitales_tacto" style="<?php echo $sStyleHidden_genitales_tacto; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_genitales_tacto_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_genitales_tacto_label" style=""><span id="id_label_genitales_tacto"><?php echo $this->nm_new_label['genitales_tacto']; ?></span></span><br>
<?php
$genitales_tacto_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($genitales_tacto));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["genitales_tacto"]) &&  $this->nmgp_cmp_readonly["genitales_tacto"] == "on") { 

 ?>
<input type="hidden" name="genitales_tacto" value="<?php echo $this->form_encode_input($genitales_tacto) . "\">" . $genitales_tacto_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_genitales_tacto" class="sc-ui-readonly-genitales_tacto css_genitales_tacto_line" style="<?php echo $sStyleReadLab_genitales_tacto; ?>"><?php echo $this->form_format_readonly("genitales_tacto", $this->form_encode_input($genitales_tacto_val)); ?></span><span id="id_read_off_genitales_tacto" class="css_read_off_genitales_tacto<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_genitales_tacto; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_genitales_tacto_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="genitales_tacto" id="id_sc_field_genitales_tacto" rows="2" cols="20"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $genitales_tacto; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_genitales_tacto_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_genitales_tacto_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['genitales_otro']))
    {
        $this->nm_new_label['genitales_otro'] = "Otros";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $genitales_otro = $this->genitales_otro;
   $sStyleHidden_genitales_otro = '';
   if (isset($this->nmgp_cmp_hidden['genitales_otro']) && $this->nmgp_cmp_hidden['genitales_otro'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['genitales_otro']);
       $sStyleHidden_genitales_otro = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_genitales_otro = 'display: none;';
   $sStyleReadInp_genitales_otro = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['genitales_otro']) && $this->nmgp_cmp_readonly['genitales_otro'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['genitales_otro']);
       $sStyleReadLab_genitales_otro = '';
       $sStyleReadInp_genitales_otro = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['genitales_otro']) && $this->nmgp_cmp_hidden['genitales_otro'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="genitales_otro" value="<?php echo $this->form_encode_input($genitales_otro) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_genitales_otro_line" id="hidden_field_data_genitales_otro" style="<?php echo $sStyleHidden_genitales_otro; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_genitales_otro_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_genitales_otro_label" style=""><span id="id_label_genitales_otro"><?php echo $this->nm_new_label['genitales_otro']; ?></span></span><br>
<?php
$genitales_otro_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($genitales_otro));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["genitales_otro"]) &&  $this->nmgp_cmp_readonly["genitales_otro"] == "on") { 

 ?>
<input type="hidden" name="genitales_otro" value="<?php echo $this->form_encode_input($genitales_otro) . "\">" . $genitales_otro_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_genitales_otro" class="sc-ui-readonly-genitales_otro css_genitales_otro_line" style="<?php echo $sStyleReadLab_genitales_otro; ?>"><?php echo $this->form_format_readonly("genitales_otro", $this->form_encode_input($genitales_otro_val)); ?></span><span id="id_read_off_genitales_otro" class="css_read_off_genitales_otro<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_genitales_otro; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_genitales_otro_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="genitales_otro" id="id_sc_field_genitales_otro" rows="2" cols="20"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $genitales_otro; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_genitales_otro_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_genitales_otro_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_genitales_otro_dumb = ('' == $sStyleHidden_genitales_otro) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_genitales_otro_dumb" style="<?php echo $sStyleHidden_genitales_otro_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_12"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_12"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_12" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">Osteomuscular</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['osteomus_articulaciones']))
    {
        $this->nm_new_label['osteomus_articulaciones'] = "Articulaciones";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $osteomus_articulaciones = $this->osteomus_articulaciones;
   $sStyleHidden_osteomus_articulaciones = '';
   if (isset($this->nmgp_cmp_hidden['osteomus_articulaciones']) && $this->nmgp_cmp_hidden['osteomus_articulaciones'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['osteomus_articulaciones']);
       $sStyleHidden_osteomus_articulaciones = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_osteomus_articulaciones = 'display: none;';
   $sStyleReadInp_osteomus_articulaciones = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['osteomus_articulaciones']) && $this->nmgp_cmp_readonly['osteomus_articulaciones'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['osteomus_articulaciones']);
       $sStyleReadLab_osteomus_articulaciones = '';
       $sStyleReadInp_osteomus_articulaciones = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['osteomus_articulaciones']) && $this->nmgp_cmp_hidden['osteomus_articulaciones'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="osteomus_articulaciones" value="<?php echo $this->form_encode_input($osteomus_articulaciones) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_osteomus_articulaciones_line" id="hidden_field_data_osteomus_articulaciones" style="<?php echo $sStyleHidden_osteomus_articulaciones; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_osteomus_articulaciones_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_osteomus_articulaciones_label" style=""><span id="id_label_osteomus_articulaciones"><?php echo $this->nm_new_label['osteomus_articulaciones']; ?></span></span><br>
<?php
$osteomus_articulaciones_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($osteomus_articulaciones));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["osteomus_articulaciones"]) &&  $this->nmgp_cmp_readonly["osteomus_articulaciones"] == "on") { 

 ?>
<input type="hidden" name="osteomus_articulaciones" value="<?php echo $this->form_encode_input($osteomus_articulaciones) . "\">" . $osteomus_articulaciones_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_osteomus_articulaciones" class="sc-ui-readonly-osteomus_articulaciones css_osteomus_articulaciones_line" style="<?php echo $sStyleReadLab_osteomus_articulaciones; ?>"><?php echo $this->form_format_readonly("osteomus_articulaciones", $this->form_encode_input($osteomus_articulaciones_val)); ?></span><span id="id_read_off_osteomus_articulaciones" class="css_read_off_osteomus_articulaciones<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_osteomus_articulaciones; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_osteomus_articulaciones_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="osteomus_articulaciones" id="id_sc_field_osteomus_articulaciones" rows="2" cols="20"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $osteomus_articulaciones; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_osteomus_articulaciones_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_osteomus_articulaciones_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['osteomus_otro']))
    {
        $this->nm_new_label['osteomus_otro'] = "Otro";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $osteomus_otro = $this->osteomus_otro;
   $sStyleHidden_osteomus_otro = '';
   if (isset($this->nmgp_cmp_hidden['osteomus_otro']) && $this->nmgp_cmp_hidden['osteomus_otro'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['osteomus_otro']);
       $sStyleHidden_osteomus_otro = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_osteomus_otro = 'display: none;';
   $sStyleReadInp_osteomus_otro = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['osteomus_otro']) && $this->nmgp_cmp_readonly['osteomus_otro'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['osteomus_otro']);
       $sStyleReadLab_osteomus_otro = '';
       $sStyleReadInp_osteomus_otro = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['osteomus_otro']) && $this->nmgp_cmp_hidden['osteomus_otro'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="osteomus_otro" value="<?php echo $this->form_encode_input($osteomus_otro) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_osteomus_otro_line" id="hidden_field_data_osteomus_otro" style="<?php echo $sStyleHidden_osteomus_otro; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_osteomus_otro_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_osteomus_otro_label" style=""><span id="id_label_osteomus_otro"><?php echo $this->nm_new_label['osteomus_otro']; ?></span></span><br>
<?php
$osteomus_otro_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($osteomus_otro));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["osteomus_otro"]) &&  $this->nmgp_cmp_readonly["osteomus_otro"] == "on") { 

 ?>
<input type="hidden" name="osteomus_otro" value="<?php echo $this->form_encode_input($osteomus_otro) . "\">" . $osteomus_otro_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_osteomus_otro" class="sc-ui-readonly-osteomus_otro css_osteomus_otro_line" style="<?php echo $sStyleReadLab_osteomus_otro; ?>"><?php echo $this->form_format_readonly("osteomus_otro", $this->form_encode_input($osteomus_otro_val)); ?></span><span id="id_read_off_osteomus_otro" class="css_read_off_osteomus_otro<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_osteomus_otro; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_osteomus_otro_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="osteomus_otro" id="id_sc_field_osteomus_otro" rows="2" cols="20"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $osteomus_otro; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_osteomus_otro_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_osteomus_otro_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_osteomus_otro_dumb = ('' == $sStyleHidden_osteomus_otro) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_osteomus_otro_dumb" style="<?php echo $sStyleHidden_osteomus_otro_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_13"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_13"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_13" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">Piel</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['piel_faneras']))
    {
        $this->nm_new_label['piel_faneras'] = "Piel y faneras";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $piel_faneras = $this->piel_faneras;
   $sStyleHidden_piel_faneras = '';
   if (isset($this->nmgp_cmp_hidden['piel_faneras']) && $this->nmgp_cmp_hidden['piel_faneras'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['piel_faneras']);
       $sStyleHidden_piel_faneras = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_piel_faneras = 'display: none;';
   $sStyleReadInp_piel_faneras = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['piel_faneras']) && $this->nmgp_cmp_readonly['piel_faneras'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['piel_faneras']);
       $sStyleReadLab_piel_faneras = '';
       $sStyleReadInp_piel_faneras = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['piel_faneras']) && $this->nmgp_cmp_hidden['piel_faneras'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="piel_faneras" value="<?php echo $this->form_encode_input($piel_faneras) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_piel_faneras_line" id="hidden_field_data_piel_faneras" style="<?php echo $sStyleHidden_piel_faneras; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_piel_faneras_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_piel_faneras_label" style=""><span id="id_label_piel_faneras"><?php echo $this->nm_new_label['piel_faneras']; ?></span></span><br>
<?php
$piel_faneras_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($piel_faneras));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["piel_faneras"]) &&  $this->nmgp_cmp_readonly["piel_faneras"] == "on") { 

 ?>
<input type="hidden" name="piel_faneras" value="<?php echo $this->form_encode_input($piel_faneras) . "\">" . $piel_faneras_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_piel_faneras" class="sc-ui-readonly-piel_faneras css_piel_faneras_line" style="<?php echo $sStyleReadLab_piel_faneras; ?>"><?php echo $this->form_format_readonly("piel_faneras", $this->form_encode_input($piel_faneras_val)); ?></span><span id="id_read_off_piel_faneras" class="css_read_off_piel_faneras<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_piel_faneras; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_piel_faneras_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="piel_faneras" id="id_sc_field_piel_faneras" rows="2" cols="20"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $piel_faneras; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_piel_faneras_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_piel_faneras_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['piel_otro']))
    {
        $this->nm_new_label['piel_otro'] = "Otros";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $piel_otro = $this->piel_otro;
   $sStyleHidden_piel_otro = '';
   if (isset($this->nmgp_cmp_hidden['piel_otro']) && $this->nmgp_cmp_hidden['piel_otro'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['piel_otro']);
       $sStyleHidden_piel_otro = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_piel_otro = 'display: none;';
   $sStyleReadInp_piel_otro = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['piel_otro']) && $this->nmgp_cmp_readonly['piel_otro'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['piel_otro']);
       $sStyleReadLab_piel_otro = '';
       $sStyleReadInp_piel_otro = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['piel_otro']) && $this->nmgp_cmp_hidden['piel_otro'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="piel_otro" value="<?php echo $this->form_encode_input($piel_otro) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_piel_otro_line" id="hidden_field_data_piel_otro" style="<?php echo $sStyleHidden_piel_otro; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_piel_otro_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_piel_otro_label" style=""><span id="id_label_piel_otro"><?php echo $this->nm_new_label['piel_otro']; ?></span></span><br>
<?php
$piel_otro_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($piel_otro));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["piel_otro"]) &&  $this->nmgp_cmp_readonly["piel_otro"] == "on") { 

 ?>
<input type="hidden" name="piel_otro" value="<?php echo $this->form_encode_input($piel_otro) . "\">" . $piel_otro_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_piel_otro" class="sc-ui-readonly-piel_otro css_piel_otro_line" style="<?php echo $sStyleReadLab_piel_otro; ?>"><?php echo $this->form_format_readonly("piel_otro", $this->form_encode_input($piel_otro_val)); ?></span><span id="id_read_off_piel_otro" class="css_read_off_piel_otro<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_piel_otro; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_piel_otro_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="piel_otro" id="id_sc_field_piel_otro" rows="2" cols="20"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $piel_otro; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_piel_otro_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_piel_otro_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_piel_otro_dumb = ('' == $sStyleHidden_piel_otro) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_piel_otro_dumb" style="<?php echo $sStyleHidden_piel_otro_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_14"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_14"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_14" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">Neurológico</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['neuro_fuerza']))
    {
        $this->nm_new_label['neuro_fuerza'] = "Fuerza muscular";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $neuro_fuerza = $this->neuro_fuerza;
   $sStyleHidden_neuro_fuerza = '';
   if (isset($this->nmgp_cmp_hidden['neuro_fuerza']) && $this->nmgp_cmp_hidden['neuro_fuerza'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['neuro_fuerza']);
       $sStyleHidden_neuro_fuerza = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_neuro_fuerza = 'display: none;';
   $sStyleReadInp_neuro_fuerza = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['neuro_fuerza']) && $this->nmgp_cmp_readonly['neuro_fuerza'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['neuro_fuerza']);
       $sStyleReadLab_neuro_fuerza = '';
       $sStyleReadInp_neuro_fuerza = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['neuro_fuerza']) && $this->nmgp_cmp_hidden['neuro_fuerza'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="neuro_fuerza" value="<?php echo $this->form_encode_input($neuro_fuerza) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_neuro_fuerza_line" id="hidden_field_data_neuro_fuerza" style="<?php echo $sStyleHidden_neuro_fuerza; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_neuro_fuerza_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_neuro_fuerza_label" style=""><span id="id_label_neuro_fuerza"><?php echo $this->nm_new_label['neuro_fuerza']; ?></span></span><br>
<?php
$neuro_fuerza_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($neuro_fuerza));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["neuro_fuerza"]) &&  $this->nmgp_cmp_readonly["neuro_fuerza"] == "on") { 

 ?>
<input type="hidden" name="neuro_fuerza" value="<?php echo $this->form_encode_input($neuro_fuerza) . "\">" . $neuro_fuerza_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_neuro_fuerza" class="sc-ui-readonly-neuro_fuerza css_neuro_fuerza_line" style="<?php echo $sStyleReadLab_neuro_fuerza; ?>"><?php echo $this->form_format_readonly("neuro_fuerza", $this->form_encode_input($neuro_fuerza_val)); ?></span><span id="id_read_off_neuro_fuerza" class="css_read_off_neuro_fuerza<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_neuro_fuerza; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_neuro_fuerza_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="neuro_fuerza" id="id_sc_field_neuro_fuerza" rows="2" cols="20"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $neuro_fuerza; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_neuro_fuerza_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_neuro_fuerza_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['neuro_sensibilidad']))
    {
        $this->nm_new_label['neuro_sensibilidad'] = "Sensibilidad";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $neuro_sensibilidad = $this->neuro_sensibilidad;
   $sStyleHidden_neuro_sensibilidad = '';
   if (isset($this->nmgp_cmp_hidden['neuro_sensibilidad']) && $this->nmgp_cmp_hidden['neuro_sensibilidad'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['neuro_sensibilidad']);
       $sStyleHidden_neuro_sensibilidad = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_neuro_sensibilidad = 'display: none;';
   $sStyleReadInp_neuro_sensibilidad = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['neuro_sensibilidad']) && $this->nmgp_cmp_readonly['neuro_sensibilidad'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['neuro_sensibilidad']);
       $sStyleReadLab_neuro_sensibilidad = '';
       $sStyleReadInp_neuro_sensibilidad = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['neuro_sensibilidad']) && $this->nmgp_cmp_hidden['neuro_sensibilidad'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="neuro_sensibilidad" value="<?php echo $this->form_encode_input($neuro_sensibilidad) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_neuro_sensibilidad_line" id="hidden_field_data_neuro_sensibilidad" style="<?php echo $sStyleHidden_neuro_sensibilidad; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_neuro_sensibilidad_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_neuro_sensibilidad_label" style=""><span id="id_label_neuro_sensibilidad"><?php echo $this->nm_new_label['neuro_sensibilidad']; ?></span></span><br>
<?php
$neuro_sensibilidad_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($neuro_sensibilidad));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["neuro_sensibilidad"]) &&  $this->nmgp_cmp_readonly["neuro_sensibilidad"] == "on") { 

 ?>
<input type="hidden" name="neuro_sensibilidad" value="<?php echo $this->form_encode_input($neuro_sensibilidad) . "\">" . $neuro_sensibilidad_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_neuro_sensibilidad" class="sc-ui-readonly-neuro_sensibilidad css_neuro_sensibilidad_line" style="<?php echo $sStyleReadLab_neuro_sensibilidad; ?>"><?php echo $this->form_format_readonly("neuro_sensibilidad", $this->form_encode_input($neuro_sensibilidad_val)); ?></span><span id="id_read_off_neuro_sensibilidad" class="css_read_off_neuro_sensibilidad<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_neuro_sensibilidad; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_neuro_sensibilidad_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="neuro_sensibilidad" id="id_sc_field_neuro_sensibilidad" rows="2" cols="20"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $neuro_sensibilidad; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_neuro_sensibilidad_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_neuro_sensibilidad_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['neuro_otro']))
    {
        $this->nm_new_label['neuro_otro'] = "Otros";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $neuro_otro = $this->neuro_otro;
   $sStyleHidden_neuro_otro = '';
   if (isset($this->nmgp_cmp_hidden['neuro_otro']) && $this->nmgp_cmp_hidden['neuro_otro'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['neuro_otro']);
       $sStyleHidden_neuro_otro = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_neuro_otro = 'display: none;';
   $sStyleReadInp_neuro_otro = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['neuro_otro']) && $this->nmgp_cmp_readonly['neuro_otro'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['neuro_otro']);
       $sStyleReadLab_neuro_otro = '';
       $sStyleReadInp_neuro_otro = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['neuro_otro']) && $this->nmgp_cmp_hidden['neuro_otro'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="neuro_otro" value="<?php echo $this->form_encode_input($neuro_otro) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_neuro_otro_line" id="hidden_field_data_neuro_otro" style="<?php echo $sStyleHidden_neuro_otro; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_neuro_otro_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_neuro_otro_label" style=""><span id="id_label_neuro_otro"><?php echo $this->nm_new_label['neuro_otro']; ?></span></span><br>
<?php
$neuro_otro_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($neuro_otro));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["neuro_otro"]) &&  $this->nmgp_cmp_readonly["neuro_otro"] == "on") { 

 ?>
<input type="hidden" name="neuro_otro" value="<?php echo $this->form_encode_input($neuro_otro) . "\">" . $neuro_otro_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_neuro_otro" class="sc-ui-readonly-neuro_otro css_neuro_otro_line" style="<?php echo $sStyleReadLab_neuro_otro; ?>"><?php echo $this->form_format_readonly("neuro_otro", $this->form_encode_input($neuro_otro_val)); ?></span><span id="id_read_off_neuro_otro" class="css_read_off_neuro_otro<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_neuro_otro; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_neuro_otro_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="neuro_otro" id="id_sc_field_neuro_otro" rows="2" cols="20"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $neuro_otro; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_neuro_otro_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_neuro_otro_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_neuro_otro_dumb = ('' == $sStyleHidden_neuro_otro) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_neuro_otro_dumb" style="<?php echo $sStyleHidden_neuro_otro_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_15"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_15"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_15" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">Extremidades</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['extrem_inspeccion']))
    {
        $this->nm_new_label['extrem_inspeccion'] = "Inspección";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $extrem_inspeccion = $this->extrem_inspeccion;
   $sStyleHidden_extrem_inspeccion = '';
   if (isset($this->nmgp_cmp_hidden['extrem_inspeccion']) && $this->nmgp_cmp_hidden['extrem_inspeccion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['extrem_inspeccion']);
       $sStyleHidden_extrem_inspeccion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_extrem_inspeccion = 'display: none;';
   $sStyleReadInp_extrem_inspeccion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['extrem_inspeccion']) && $this->nmgp_cmp_readonly['extrem_inspeccion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['extrem_inspeccion']);
       $sStyleReadLab_extrem_inspeccion = '';
       $sStyleReadInp_extrem_inspeccion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['extrem_inspeccion']) && $this->nmgp_cmp_hidden['extrem_inspeccion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="extrem_inspeccion" value="<?php echo $this->form_encode_input($extrem_inspeccion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_extrem_inspeccion_line" id="hidden_field_data_extrem_inspeccion" style="<?php echo $sStyleHidden_extrem_inspeccion; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_extrem_inspeccion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_extrem_inspeccion_label" style=""><span id="id_label_extrem_inspeccion"><?php echo $this->nm_new_label['extrem_inspeccion']; ?></span></span><br>
<?php
$extrem_inspeccion_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($extrem_inspeccion));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["extrem_inspeccion"]) &&  $this->nmgp_cmp_readonly["extrem_inspeccion"] == "on") { 

 ?>
<input type="hidden" name="extrem_inspeccion" value="<?php echo $this->form_encode_input($extrem_inspeccion) . "\">" . $extrem_inspeccion_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_extrem_inspeccion" class="sc-ui-readonly-extrem_inspeccion css_extrem_inspeccion_line" style="<?php echo $sStyleReadLab_extrem_inspeccion; ?>"><?php echo $this->form_format_readonly("extrem_inspeccion", $this->form_encode_input($extrem_inspeccion_val)); ?></span><span id="id_read_off_extrem_inspeccion" class="css_read_off_extrem_inspeccion<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_extrem_inspeccion; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_extrem_inspeccion_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="extrem_inspeccion" id="id_sc_field_extrem_inspeccion" rows="2" cols="20"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $extrem_inspeccion; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_extrem_inspeccion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_extrem_inspeccion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['extrem_deformidad']))
    {
        $this->nm_new_label['extrem_deformidad'] = "Deformidad";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $extrem_deformidad = $this->extrem_deformidad;
   $sStyleHidden_extrem_deformidad = '';
   if (isset($this->nmgp_cmp_hidden['extrem_deformidad']) && $this->nmgp_cmp_hidden['extrem_deformidad'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['extrem_deformidad']);
       $sStyleHidden_extrem_deformidad = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_extrem_deformidad = 'display: none;';
   $sStyleReadInp_extrem_deformidad = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['extrem_deformidad']) && $this->nmgp_cmp_readonly['extrem_deformidad'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['extrem_deformidad']);
       $sStyleReadLab_extrem_deformidad = '';
       $sStyleReadInp_extrem_deformidad = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['extrem_deformidad']) && $this->nmgp_cmp_hidden['extrem_deformidad'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="extrem_deformidad" value="<?php echo $this->form_encode_input($extrem_deformidad) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_extrem_deformidad_line" id="hidden_field_data_extrem_deformidad" style="<?php echo $sStyleHidden_extrem_deformidad; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_extrem_deformidad_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_extrem_deformidad_label" style=""><span id="id_label_extrem_deformidad"><?php echo $this->nm_new_label['extrem_deformidad']; ?></span></span><br>
<?php
$extrem_deformidad_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($extrem_deformidad));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["extrem_deformidad"]) &&  $this->nmgp_cmp_readonly["extrem_deformidad"] == "on") { 

 ?>
<input type="hidden" name="extrem_deformidad" value="<?php echo $this->form_encode_input($extrem_deformidad) . "\">" . $extrem_deformidad_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_extrem_deformidad" class="sc-ui-readonly-extrem_deformidad css_extrem_deformidad_line" style="<?php echo $sStyleReadLab_extrem_deformidad; ?>"><?php echo $this->form_format_readonly("extrem_deformidad", $this->form_encode_input($extrem_deformidad_val)); ?></span><span id="id_read_off_extrem_deformidad" class="css_read_off_extrem_deformidad<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_extrem_deformidad; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_extrem_deformidad_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="extrem_deformidad" id="id_sc_field_extrem_deformidad" rows="2" cols="20"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $extrem_deformidad; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_extrem_deformidad_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_extrem_deformidad_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['extrem_edemas']))
    {
        $this->nm_new_label['extrem_edemas'] = " Edemas";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $extrem_edemas = $this->extrem_edemas;
   $sStyleHidden_extrem_edemas = '';
   if (isset($this->nmgp_cmp_hidden['extrem_edemas']) && $this->nmgp_cmp_hidden['extrem_edemas'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['extrem_edemas']);
       $sStyleHidden_extrem_edemas = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_extrem_edemas = 'display: none;';
   $sStyleReadInp_extrem_edemas = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['extrem_edemas']) && $this->nmgp_cmp_readonly['extrem_edemas'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['extrem_edemas']);
       $sStyleReadLab_extrem_edemas = '';
       $sStyleReadInp_extrem_edemas = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['extrem_edemas']) && $this->nmgp_cmp_hidden['extrem_edemas'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="extrem_edemas" value="<?php echo $this->form_encode_input($extrem_edemas) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_extrem_edemas_line" id="hidden_field_data_extrem_edemas" style="<?php echo $sStyleHidden_extrem_edemas; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_extrem_edemas_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_extrem_edemas_label" style=""><span id="id_label_extrem_edemas"><?php echo $this->nm_new_label['extrem_edemas']; ?></span></span><br>
<?php
$extrem_edemas_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($extrem_edemas));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["extrem_edemas"]) &&  $this->nmgp_cmp_readonly["extrem_edemas"] == "on") { 

 ?>
<input type="hidden" name="extrem_edemas" value="<?php echo $this->form_encode_input($extrem_edemas) . "\">" . $extrem_edemas_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_extrem_edemas" class="sc-ui-readonly-extrem_edemas css_extrem_edemas_line" style="<?php echo $sStyleReadLab_extrem_edemas; ?>"><?php echo $this->form_format_readonly("extrem_edemas", $this->form_encode_input($extrem_edemas_val)); ?></span><span id="id_read_off_extrem_edemas" class="css_read_off_extrem_edemas<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_extrem_edemas; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_extrem_edemas_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="extrem_edemas" id="id_sc_field_extrem_edemas" rows="2" cols="20"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $extrem_edemas; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_extrem_edemas_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_extrem_edemas_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['extrem_otros']))
    {
        $this->nm_new_label['extrem_otros'] = "Otros";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $extrem_otros = $this->extrem_otros;
   $sStyleHidden_extrem_otros = '';
   if (isset($this->nmgp_cmp_hidden['extrem_otros']) && $this->nmgp_cmp_hidden['extrem_otros'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['extrem_otros']);
       $sStyleHidden_extrem_otros = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_extrem_otros = 'display: none;';
   $sStyleReadInp_extrem_otros = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['extrem_otros']) && $this->nmgp_cmp_readonly['extrem_otros'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['extrem_otros']);
       $sStyleReadLab_extrem_otros = '';
       $sStyleReadInp_extrem_otros = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['extrem_otros']) && $this->nmgp_cmp_hidden['extrem_otros'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="extrem_otros" value="<?php echo $this->form_encode_input($extrem_otros) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_extrem_otros_line" id="hidden_field_data_extrem_otros" style="<?php echo $sStyleHidden_extrem_otros; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_extrem_otros_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_extrem_otros_label" style=""><span id="id_label_extrem_otros"><?php echo $this->nm_new_label['extrem_otros']; ?></span></span><br>
<?php
$extrem_otros_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($extrem_otros));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["extrem_otros"]) &&  $this->nmgp_cmp_readonly["extrem_otros"] == "on") { 

 ?>
<input type="hidden" name="extrem_otros" value="<?php echo $this->form_encode_input($extrem_otros) . "\">" . $extrem_otros_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_extrem_otros" class="sc-ui-readonly-extrem_otros css_extrem_otros_line" style="<?php echo $sStyleReadLab_extrem_otros; ?>"><?php echo $this->form_format_readonly("extrem_otros", $this->form_encode_input($extrem_otros_val)); ?></span><span id="id_read_off_extrem_otros" class="css_read_off_extrem_otros<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_extrem_otros; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_extrem_otros_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="extrem_otros" id="id_sc_field_extrem_otros" rows="2" cols="20"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $extrem_otros; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_extrem_otros_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_extrem_otros_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_extrem_otros_dumb = ('' == $sStyleHidden_extrem_otros) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_extrem_otros_dumb" style="<?php echo $sStyleHidden_extrem_otros_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_16"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_16"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_16" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">Otros Hallazgos</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['otros_hallazgos']))
    {
        $this->nm_new_label['otros_hallazgos'] = "Otros Hallazgos";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $otros_hallazgos = $this->otros_hallazgos;
   $sStyleHidden_otros_hallazgos = '';
   if (isset($this->nmgp_cmp_hidden['otros_hallazgos']) && $this->nmgp_cmp_hidden['otros_hallazgos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['otros_hallazgos']);
       $sStyleHidden_otros_hallazgos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_otros_hallazgos = 'display: none;';
   $sStyleReadInp_otros_hallazgos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['otros_hallazgos']) && $this->nmgp_cmp_readonly['otros_hallazgos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['otros_hallazgos']);
       $sStyleReadLab_otros_hallazgos = '';
       $sStyleReadInp_otros_hallazgos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['otros_hallazgos']) && $this->nmgp_cmp_hidden['otros_hallazgos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="otros_hallazgos" value="<?php echo $this->form_encode_input($otros_hallazgos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_otros_hallazgos_line" id="hidden_field_data_otros_hallazgos" style="<?php echo $sStyleHidden_otros_hallazgos; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_otros_hallazgos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_otros_hallazgos_label" style=""><span id="id_label_otros_hallazgos"><?php echo $this->nm_new_label['otros_hallazgos']; ?></span></span><br>
<?php
$otros_hallazgos_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($otros_hallazgos));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["otros_hallazgos"]) &&  $this->nmgp_cmp_readonly["otros_hallazgos"] == "on") { 

 ?>
<input type="hidden" name="otros_hallazgos" value="<?php echo $this->form_encode_input($otros_hallazgos) . "\">" . $otros_hallazgos_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_otros_hallazgos" class="sc-ui-readonly-otros_hallazgos css_otros_hallazgos_line" style="<?php echo $sStyleReadLab_otros_hallazgos; ?>"><?php echo $this->form_format_readonly("otros_hallazgos", $this->form_encode_input($otros_hallazgos_val)); ?></span><span id="id_read_off_otros_hallazgos" class="css_read_off_otros_hallazgos<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_otros_hallazgos; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_otros_hallazgos_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="otros_hallazgos" id="id_sc_field_otros_hallazgos" rows="2" cols="20"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $otros_hallazgos; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_otros_hallazgos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_otros_hallazgos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['consulta']))
    {
        $this->nm_new_label['consulta'] = "Consulta";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $consulta = $this->consulta;
   if (!isset($this->nmgp_cmp_hidden['consulta']))
   {
       $this->nmgp_cmp_hidden['consulta'] = 'off';
   }
   $sStyleHidden_consulta = '';
   if (isset($this->nmgp_cmp_hidden['consulta']) && $this->nmgp_cmp_hidden['consulta'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['consulta']);
       $sStyleHidden_consulta = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_consulta = 'display: none;';
   $sStyleReadInp_consulta = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['consulta']) && $this->nmgp_cmp_readonly['consulta'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['consulta']);
       $sStyleReadLab_consulta = '';
       $sStyleReadInp_consulta = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['consulta']) && $this->nmgp_cmp_hidden['consulta'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="consulta" value="<?php echo $this->form_encode_input($consulta) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_consulta_line" id="hidden_field_data_consulta" style="<?php echo $sStyleHidden_consulta; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_consulta_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_consulta_label" style=""><span id="id_label_consulta"><?php echo $this->nm_new_label['consulta']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["consulta"]) &&  $this->nmgp_cmp_readonly["consulta"] == "on") { 

 ?>
<input type="hidden" name="consulta" value="<?php echo $this->form_encode_input($consulta) . "\">" . $consulta . ""; ?>
<?php } else { ?>
<span id="id_read_on_consulta" class="sc-ui-readonly-consulta css_consulta_line" style="<?php echo $sStyleReadLab_consulta; ?>"><?php echo $this->form_format_readonly("consulta", $this->form_encode_input($this->consulta)); ?></span><span id="id_read_off_consulta" class="css_read_off_consulta<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_consulta; ?>">
 <input class="sc-js-input scFormObjectOdd css_consulta_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_consulta" type=text name="consulta" value="<?php echo $this->form_encode_input($consulta) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['consulta']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['consulta']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['consulta']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_consulta_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_consulta_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['control']))
    {
        $this->nm_new_label['control'] = "Control";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $control = $this->control;
   if (!isset($this->nmgp_cmp_hidden['control']))
   {
       $this->nmgp_cmp_hidden['control'] = 'off';
   }
   $sStyleHidden_control = '';
   if (isset($this->nmgp_cmp_hidden['control']) && $this->nmgp_cmp_hidden['control'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['control']);
       $sStyleHidden_control = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_control = 'display: none;';
   $sStyleReadInp_control = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['control']) && $this->nmgp_cmp_readonly['control'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['control']);
       $sStyleReadLab_control = '';
       $sStyleReadInp_control = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['control']) && $this->nmgp_cmp_hidden['control'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="control" value="<?php echo $this->form_encode_input($control) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_control_line" id="hidden_field_data_control" style="<?php echo $sStyleHidden_control; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_control_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_control_label" style=""><span id="id_label_control"><?php echo $this->nm_new_label['control']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["control"]) &&  $this->nmgp_cmp_readonly["control"] == "on") { 

 ?>
<input type="hidden" name="control" value="<?php echo $this->form_encode_input($control) . "\">" . $control . ""; ?>
<?php } else { ?>
<span id="id_read_on_control" class="sc-ui-readonly-control css_control_line" style="<?php echo $sStyleReadLab_control; ?>"><?php echo $this->form_format_readonly("control", $this->form_encode_input($this->control)); ?></span><span id="id_read_off_control" class="css_read_off_control<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_control; ?>">
 <input class="sc-js-input scFormObjectOdd css_control_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_control" type=text name="control" value="<?php echo $this->form_encode_input($control) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['control']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['control']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['control']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_control_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_control_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
