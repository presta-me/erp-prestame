<?php

if (!isset($this->NM_ajax_info['param']['buffer_output']) || !$this->NM_ajax_info['param']['buffer_output'])
{
    $sOBContents = ob_get_contents();
    ob_end_clean();
}

?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

<html<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("" . $_SESSION['nombre_p'] . ""); } else { echo strip_tags("" . $_SESSION['nombre_p'] . ""); } ?></TITLE>
 <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
 <META http-equiv="Expires" content="Fri, Jan 01 1900 00:00:00 GMT"/>
 <META http-equiv="Last-Modified" content="<?php echo gmdate("D, d M Y H:i:s"); ?> GMT"/>
 <META http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate"/>
 <META http-equiv="Cache-Control" content="post-check=0, pre-check=0"/>
 <META http-equiv="Pragma" content="no-cache"/>
 <link rel="shortcut icon" href="../_lib/img/scriptcase__NM__ico__NM__favicon.ico">
<?php
header("X-XSS-Protection: 1; mode=block");
?>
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
 </SCRIPT>
        <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/jquery/js/jquery.js"></SCRIPT>
<input type="hidden" id="sc-mobile-lock" value='true' />
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/jquery/js/jquery-ui.js"></SCRIPT>
 <link rel="stylesheet" href="<?php echo $this->Ini->path_prod ?>/third/jquery/css/smoothness/jquery-ui.css" type="text/css" media="screen" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_sweetalert.css" />
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/sweetalert/sweetalert2.all.min.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/sweetalert/polyfill.min.js"></SCRIPT>
 <script type="text/javascript" src="../_lib/lib/js/frameControl.js"></script>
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>gs_form_lab_paraclinicos/gs_form_lab_paraclinicos_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("gs_form_lab_paraclinicos_mob_sajax_js.php");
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

include_once('gs_form_lab_paraclinicos_mob_jquery.php');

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
<script type="text/javascript" src="../_lib/lib/js/hotkeys.inc.js"></script>
<script type="text/javascript" src="../_lib/lib/js/hotkeys_setup.js"></script>
<script type="text/javascript" src="../_lib/lib/js/frameControl.js"></script>
<script type="text/javascript">
function process_hotkeys(hotkey)
{
    return false;
}

 var scQSInit = true;
 var scQSPos  = {};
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
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['recarga'];
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
?>
<body class="scFormPage" style="<?php echo $remove_margin . $str_iframe_body; ?>">
<?php

if (isset($_SESSION['scriptcase']['gs_form_lab_paraclinicos']['error_buffer']) && '' != $_SESSION['scriptcase']['gs_form_lab_paraclinicos']['error_buffer'])
{
    echo $_SESSION['scriptcase']['gs_form_lab_paraclinicos']['error_buffer'];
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
 include_once("gs_form_lab_paraclinicos_mob_js0.php");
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
               action="gs_form_lab_paraclinicos_mob.php" 
               target="_self">
<input type="hidden" name="nmgp_url_saida" value="">
<?php
if ('novo' == $this->nmgp_opcao || 'incluir' == $this->nmgp_opcao)
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['insert_validation'] = md5(time() . rand(1, 99999));
?>
<input type="hidden" name="nmgp_ins_valid" value="<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['insert_validation']; ?>">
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
<input type="hidden" name="script_case_session" value="<?php  echo $this->form_encode_input(session_id()); ?>">
<input type="hidden" name="NM_cancel_return_new" value="<?php echo $this->NM_cancel_return_new ?>">
<input type="hidden" name="csrf_token" value="<?php echo $this->scCsrfGetToken() ?>" />
<input type="hidden" name="id_labparaclinicos" value="<?php  echo $this->form_encode_input($this->id_labparaclinicos) ?>">
<input type="hidden" name="_sc_force_mobile" id="sc-id-mobile-control" value="" />
<?php
$_SESSION['scriptcase']['error_span_title']['gs_form_lab_paraclinicos_mob'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['gs_form_lab_paraclinicos_mob'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
var scMsgDefTitle = "<?php echo $this->Ini->Nm_lang['lang_usr_lang_othr_msgs_titl']; ?>";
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
<table id="main_table_form"  align="center" cellpadding=0 cellspacing=0 >
 <tr>
  <td>
  <div class="scFormBorder">
   <table width='100%' cellspacing=0 cellpadding=0>
<?php
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['dashboard_info']['maximized']))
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
        	<td id="lin1_col1" class="scFormHeaderFont"><span><?php if ($this->nmgp_opcao == "novo") { echo "" . $_SESSION['nombre_p'] . ""; } else { echo "" . $_SESSION['nombre_p'] . ""; } ?></span></td>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['run_iframe'] != "R")
{
    $NM_btn = false;
      if ($this->nmgp_botoes['qsearch'] == "on" && $opcao_botoes != "novo")
      {
          $OPC_cmp = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['fast_search'][0] : "";
          $OPC_arg = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['fast_search'][1] : "";
          $OPC_dat = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['fast_search'][2] : "";
?> 
           <script type="text/javascript">var change_fast_t = "";</script>
          <input type="hidden" name="nmgp_fast_search_t" value="SC_all_Cmp">
          <input type="hidden" name="nmgp_cond_fast_search_t" value="qp">
          <script type="text/javascript">var scQSInitVal = "<?php echo $OPC_dat ?>";</script>
          <span id="quicksearchph_t">
           <input type="text" id="SC_fast_search_t" class="scFormToolbarInput" style="vertical-align: middle" name="nmgp_arg_fast_search_t" value="<?php echo $this->form_encode_input($OPC_dat) ?>" size="10" onChange="change_fast_t = 'CH';" alt="{maxLength: 255}" placeholder="<?php echo $this->Ini->Nm_lang['lang_othr_qk_watermark'] ?>">
           <img style="position: absolute; display: none; height: 16px; width: 16px" id="SC_fast_search_close_t" src="<?php echo $this->Ini->path_botoes ?>/<?php echo $this->Ini->Img_qs_clean; ?>" onclick="document.getElementById('SC_fast_search_t').value = '__Clear_Fast__'; nm_move('fast_search', 't');">
           <img style="position: absolute; display: none; height: 16px; width: 16px" id="SC_fast_search_submit_t" src="<?php echo $this->Ini->path_botoes ?>/<?php echo $this->Ini->Img_qs_search; ?>" onclick="scQuickSearchSubmit_t();">
          </span>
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
    if (($opcao_botoes == "novo") && (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && ($nm_apl_dependente != 1 || $this->nm_Start_new) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['run_iframe'] != "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = (($this->nm_flag_saida_novo == "S" || ($this->nm_Start_new && !$this->aba_iframe)) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-16", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['run_iframe'] == "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = ($this->nm_flag_saida_novo == "S" && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-17", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-18", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-19", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['empty_filter'] = true;
       }
  }
?>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_0"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_0" class="scFormTable" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">AUDIOMETRIA</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['oido_derecho']))
    {
        $this->nm_new_label['oido_derecho'] = "Oido Derecho";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $oido_derecho = $this->oido_derecho;
   $sStyleHidden_oido_derecho = '';
   if (isset($this->nmgp_cmp_hidden['oido_derecho']) && $this->nmgp_cmp_hidden['oido_derecho'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['oido_derecho']);
       $sStyleHidden_oido_derecho = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_oido_derecho = 'display: none;';
   $sStyleReadInp_oido_derecho = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['oido_derecho']) && $this->nmgp_cmp_readonly['oido_derecho'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['oido_derecho']);
       $sStyleReadLab_oido_derecho = '';
       $sStyleReadInp_oido_derecho = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['oido_derecho']) && $this->nmgp_cmp_hidden['oido_derecho'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="oido_derecho" value="<?php echo $this->form_encode_input($oido_derecho) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_oido_derecho_line" id="hidden_field_data_oido_derecho" style="<?php echo $sStyleHidden_oido_derecho; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_oido_derecho_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_oido_derecho_label"><span id="id_label_oido_derecho"><?php echo $this->nm_new_label['oido_derecho']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["oido_derecho"]) &&  $this->nmgp_cmp_readonly["oido_derecho"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_oido_derecho']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_oido_derecho'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_oido_derecho']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_oido_derecho'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_oido_derecho']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_oido_derecho'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_oido_derecho']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_oido_derecho'] = array(); 
    }
   $nm_comando = "SELECT id_normal, descripcion  FROM gs_list_normal  ORDER BY id_normal";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_oido_derecho'][] = $rs->fields[0];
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
   $oido_derecho_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->oido_derecho_1))
          {
              foreach ($this->oido_derecho_1 as $tmp_oido_derecho)
              {
                  if (trim($tmp_oido_derecho) === trim($cadaselect[1])) { $oido_derecho_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->oido_derecho) === trim($cadaselect[1])) { $oido_derecho_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="oido_derecho" value="<?php echo $this->form_encode_input($oido_derecho) . "\">" . $oido_derecho_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_oido_derecho();
   $x = 0 ; 
   $oido_derecho_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->oido_derecho_1))
          {
              foreach ($this->oido_derecho_1 as $tmp_oido_derecho)
              {
                  if (trim($tmp_oido_derecho) === trim($cadaselect[1])) { $oido_derecho_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->oido_derecho) === trim($cadaselect[1])) { $oido_derecho_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_oido_derecho\" class=\"css_oido_derecho_line\" style=\"" .  $sStyleReadLab_oido_derecho . "\">" . $this->form_encode_input($oido_derecho_look) . "</span><span id=\"id_read_off_oido_derecho\" class=\"css_read_off_oido_derecho css_oido_derecho_line\" style=\"" . $sStyleReadInp_oido_derecho . "\">";
   echo "<div id=\"idAjaxRadio_oido_derecho\" class=\"css_oido_derecho_line\" style=\"display: inline-block\">\r\n";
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
          echo "  <td class=\"scFormDataFontOdd css_oido_derecho_line\">\r\n";
          $tempOptionId = "id-opt-oido_derecho-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"oido_derecho\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-oido_derecho sc-ui-radio-oido_derecho\"";
          if (trim($this->oido_derecho) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->oido_derecho)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_oido_derecho_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_oido_derecho_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['oido_derecho_res']))
    {
        $this->nm_new_label['oido_derecho_res'] = "Resultado";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $oido_derecho_res = $this->oido_derecho_res;
   $sStyleHidden_oido_derecho_res = '';
   if (isset($this->nmgp_cmp_hidden['oido_derecho_res']) && $this->nmgp_cmp_hidden['oido_derecho_res'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['oido_derecho_res']);
       $sStyleHidden_oido_derecho_res = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_oido_derecho_res = 'display: none;';
   $sStyleReadInp_oido_derecho_res = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['oido_derecho_res']) && $this->nmgp_cmp_readonly['oido_derecho_res'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['oido_derecho_res']);
       $sStyleReadLab_oido_derecho_res = '';
       $sStyleReadInp_oido_derecho_res = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['oido_derecho_res']) && $this->nmgp_cmp_hidden['oido_derecho_res'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="oido_derecho_res" value="<?php echo $this->form_encode_input($oido_derecho_res) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_oido_derecho_res_line" id="hidden_field_data_oido_derecho_res" style="<?php echo $sStyleHidden_oido_derecho_res; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_oido_derecho_res_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_oido_derecho_res_label"><span id="id_label_oido_derecho_res"><?php echo $this->nm_new_label['oido_derecho_res']; ?></span></span><br>
<?php
$oido_derecho_res_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($oido_derecho_res));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["oido_derecho_res"]) &&  $this->nmgp_cmp_readonly["oido_derecho_res"] == "on") { 

 ?>
<input type="hidden" name="oido_derecho_res" value="<?php echo $this->form_encode_input($oido_derecho_res) . "\">" . $oido_derecho_res_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_oido_derecho_res" class="sc-ui-readonly-oido_derecho_res css_oido_derecho_res_line" style="<?php echo $sStyleReadLab_oido_derecho_res; ?>"><?php echo $oido_derecho_res_val; ?></span><span id="id_read_off_oido_derecho_res" class="css_read_off_oido_derecho_res" style="white-space: nowrap;<?php echo $sStyleReadInp_oido_derecho_res; ?>">
 <textarea  class="sc-js-input scFormObjectOdd css_oido_derecho_res_obj" style="white-space: pre-wrap;" name="oido_derecho_res" id="id_sc_field_oido_derecho_res" rows="1" cols="25"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $oido_derecho_res; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_oido_derecho_res_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_oido_derecho_res_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['oido_derecho_obs']))
    {
        $this->nm_new_label['oido_derecho_obs'] = "Observaciones";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $oido_derecho_obs = $this->oido_derecho_obs;
   $sStyleHidden_oido_derecho_obs = '';
   if (isset($this->nmgp_cmp_hidden['oido_derecho_obs']) && $this->nmgp_cmp_hidden['oido_derecho_obs'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['oido_derecho_obs']);
       $sStyleHidden_oido_derecho_obs = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_oido_derecho_obs = 'display: none;';
   $sStyleReadInp_oido_derecho_obs = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['oido_derecho_obs']) && $this->nmgp_cmp_readonly['oido_derecho_obs'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['oido_derecho_obs']);
       $sStyleReadLab_oido_derecho_obs = '';
       $sStyleReadInp_oido_derecho_obs = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['oido_derecho_obs']) && $this->nmgp_cmp_hidden['oido_derecho_obs'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="oido_derecho_obs" value="<?php echo $this->form_encode_input($oido_derecho_obs) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_oido_derecho_obs_line" id="hidden_field_data_oido_derecho_obs" style="<?php echo $sStyleHidden_oido_derecho_obs; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_oido_derecho_obs_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_oido_derecho_obs_label"><span id="id_label_oido_derecho_obs"><?php echo $this->nm_new_label['oido_derecho_obs']; ?></span></span><br>
<?php
$oido_derecho_obs_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($oido_derecho_obs));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["oido_derecho_obs"]) &&  $this->nmgp_cmp_readonly["oido_derecho_obs"] == "on") { 

 ?>
<input type="hidden" name="oido_derecho_obs" value="<?php echo $this->form_encode_input($oido_derecho_obs) . "\">" . $oido_derecho_obs_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_oido_derecho_obs" class="sc-ui-readonly-oido_derecho_obs css_oido_derecho_obs_line" style="<?php echo $sStyleReadLab_oido_derecho_obs; ?>"><?php echo $oido_derecho_obs_val; ?></span><span id="id_read_off_oido_derecho_obs" class="css_read_off_oido_derecho_obs" style="white-space: nowrap;<?php echo $sStyleReadInp_oido_derecho_obs; ?>">
 <textarea  class="sc-js-input scFormObjectOdd css_oido_derecho_obs_obj" style="white-space: pre-wrap;" name="oido_derecho_obs" id="id_sc_field_oido_derecho_obs" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $oido_derecho_obs; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_oido_derecho_obs_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_oido_derecho_obs_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['oido_izquierdo']))
    {
        $this->nm_new_label['oido_izquierdo'] = "Oido Izquierdo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $oido_izquierdo = $this->oido_izquierdo;
   $sStyleHidden_oido_izquierdo = '';
   if (isset($this->nmgp_cmp_hidden['oido_izquierdo']) && $this->nmgp_cmp_hidden['oido_izquierdo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['oido_izquierdo']);
       $sStyleHidden_oido_izquierdo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_oido_izquierdo = 'display: none;';
   $sStyleReadInp_oido_izquierdo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['oido_izquierdo']) && $this->nmgp_cmp_readonly['oido_izquierdo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['oido_izquierdo']);
       $sStyleReadLab_oido_izquierdo = '';
       $sStyleReadInp_oido_izquierdo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['oido_izquierdo']) && $this->nmgp_cmp_hidden['oido_izquierdo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="oido_izquierdo" value="<?php echo $this->form_encode_input($oido_izquierdo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_oido_izquierdo_line" id="hidden_field_data_oido_izquierdo" style="<?php echo $sStyleHidden_oido_izquierdo; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_oido_izquierdo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_oido_izquierdo_label"><span id="id_label_oido_izquierdo"><?php echo $this->nm_new_label['oido_izquierdo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["oido_izquierdo"]) &&  $this->nmgp_cmp_readonly["oido_izquierdo"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_oido_izquierdo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_oido_izquierdo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_oido_izquierdo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_oido_izquierdo'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_oido_izquierdo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_oido_izquierdo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_oido_izquierdo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_oido_izquierdo'] = array(); 
    }
   $nm_comando = "SELECT id_normal, descripcion  FROM gs_list_normal ORDER BY id_normal";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_oido_izquierdo'][] = $rs->fields[0];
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
   $oido_izquierdo_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->oido_izquierdo_1))
          {
              foreach ($this->oido_izquierdo_1 as $tmp_oido_izquierdo)
              {
                  if (trim($tmp_oido_izquierdo) === trim($cadaselect[1])) { $oido_izquierdo_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->oido_izquierdo) === trim($cadaselect[1])) { $oido_izquierdo_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="oido_izquierdo" value="<?php echo $this->form_encode_input($oido_izquierdo) . "\">" . $oido_izquierdo_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_oido_izquierdo();
   $x = 0 ; 
   $oido_izquierdo_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->oido_izquierdo_1))
          {
              foreach ($this->oido_izquierdo_1 as $tmp_oido_izquierdo)
              {
                  if (trim($tmp_oido_izquierdo) === trim($cadaselect[1])) { $oido_izquierdo_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->oido_izquierdo) === trim($cadaselect[1])) { $oido_izquierdo_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_oido_izquierdo\" class=\"css_oido_izquierdo_line\" style=\"" .  $sStyleReadLab_oido_izquierdo . "\">" . $this->form_encode_input($oido_izquierdo_look) . "</span><span id=\"id_read_off_oido_izquierdo\" class=\"css_read_off_oido_izquierdo css_oido_izquierdo_line\" style=\"" . $sStyleReadInp_oido_izquierdo . "\">";
   echo "<div id=\"idAjaxRadio_oido_izquierdo\" class=\"css_oido_izquierdo_line\" style=\"display: inline-block\">\r\n";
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
          echo "  <td class=\"scFormDataFontOdd css_oido_izquierdo_line\">\r\n";
          $tempOptionId = "id-opt-oido_izquierdo-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"oido_izquierdo\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-oido_izquierdo sc-ui-radio-oido_izquierdo\"";
          if (trim($this->oido_izquierdo) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->oido_izquierdo)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_oido_izquierdo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_oido_izquierdo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['oido_izquierdo_res']))
    {
        $this->nm_new_label['oido_izquierdo_res'] = "Resultado";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $oido_izquierdo_res = $this->oido_izquierdo_res;
   $sStyleHidden_oido_izquierdo_res = '';
   if (isset($this->nmgp_cmp_hidden['oido_izquierdo_res']) && $this->nmgp_cmp_hidden['oido_izquierdo_res'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['oido_izquierdo_res']);
       $sStyleHidden_oido_izquierdo_res = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_oido_izquierdo_res = 'display: none;';
   $sStyleReadInp_oido_izquierdo_res = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['oido_izquierdo_res']) && $this->nmgp_cmp_readonly['oido_izquierdo_res'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['oido_izquierdo_res']);
       $sStyleReadLab_oido_izquierdo_res = '';
       $sStyleReadInp_oido_izquierdo_res = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['oido_izquierdo_res']) && $this->nmgp_cmp_hidden['oido_izquierdo_res'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="oido_izquierdo_res" value="<?php echo $this->form_encode_input($oido_izquierdo_res) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_oido_izquierdo_res_line" id="hidden_field_data_oido_izquierdo_res" style="<?php echo $sStyleHidden_oido_izquierdo_res; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_oido_izquierdo_res_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_oido_izquierdo_res_label"><span id="id_label_oido_izquierdo_res"><?php echo $this->nm_new_label['oido_izquierdo_res']; ?></span></span><br>
<?php
$oido_izquierdo_res_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($oido_izquierdo_res));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["oido_izquierdo_res"]) &&  $this->nmgp_cmp_readonly["oido_izquierdo_res"] == "on") { 

 ?>
<input type="hidden" name="oido_izquierdo_res" value="<?php echo $this->form_encode_input($oido_izquierdo_res) . "\">" . $oido_izquierdo_res_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_oido_izquierdo_res" class="sc-ui-readonly-oido_izquierdo_res css_oido_izquierdo_res_line" style="<?php echo $sStyleReadLab_oido_izquierdo_res; ?>"><?php echo $oido_izquierdo_res_val; ?></span><span id="id_read_off_oido_izquierdo_res" class="css_read_off_oido_izquierdo_res" style="white-space: nowrap;<?php echo $sStyleReadInp_oido_izquierdo_res; ?>">
 <textarea  class="sc-js-input scFormObjectOdd css_oido_izquierdo_res_obj" style="white-space: pre-wrap;" name="oido_izquierdo_res" id="id_sc_field_oido_izquierdo_res" rows="1" cols="25"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $oido_izquierdo_res; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_oido_izquierdo_res_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_oido_izquierdo_res_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['oido_izquierdo_obs']))
    {
        $this->nm_new_label['oido_izquierdo_obs'] = "Observaciones";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $oido_izquierdo_obs = $this->oido_izquierdo_obs;
   $sStyleHidden_oido_izquierdo_obs = '';
   if (isset($this->nmgp_cmp_hidden['oido_izquierdo_obs']) && $this->nmgp_cmp_hidden['oido_izquierdo_obs'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['oido_izquierdo_obs']);
       $sStyleHidden_oido_izquierdo_obs = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_oido_izquierdo_obs = 'display: none;';
   $sStyleReadInp_oido_izquierdo_obs = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['oido_izquierdo_obs']) && $this->nmgp_cmp_readonly['oido_izquierdo_obs'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['oido_izquierdo_obs']);
       $sStyleReadLab_oido_izquierdo_obs = '';
       $sStyleReadInp_oido_izquierdo_obs = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['oido_izquierdo_obs']) && $this->nmgp_cmp_hidden['oido_izquierdo_obs'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="oido_izquierdo_obs" value="<?php echo $this->form_encode_input($oido_izquierdo_obs) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_oido_izquierdo_obs_line" id="hidden_field_data_oido_izquierdo_obs" style="<?php echo $sStyleHidden_oido_izquierdo_obs; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_oido_izquierdo_obs_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_oido_izquierdo_obs_label"><span id="id_label_oido_izquierdo_obs"><?php echo $this->nm_new_label['oido_izquierdo_obs']; ?></span></span><br>
<?php
$oido_izquierdo_obs_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($oido_izquierdo_obs));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["oido_izquierdo_obs"]) &&  $this->nmgp_cmp_readonly["oido_izquierdo_obs"] == "on") { 

 ?>
<input type="hidden" name="oido_izquierdo_obs" value="<?php echo $this->form_encode_input($oido_izquierdo_obs) . "\">" . $oido_izquierdo_obs_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_oido_izquierdo_obs" class="sc-ui-readonly-oido_izquierdo_obs css_oido_izquierdo_obs_line" style="<?php echo $sStyleReadLab_oido_izquierdo_obs; ?>"><?php echo $oido_izquierdo_obs_val; ?></span><span id="id_read_off_oido_izquierdo_obs" class="css_read_off_oido_izquierdo_obs" style="white-space: nowrap;<?php echo $sStyleReadInp_oido_izquierdo_obs; ?>">
 <textarea  class="sc-js-input scFormObjectOdd css_oido_izquierdo_obs_obj" style="white-space: pre-wrap;" name="oido_izquierdo_obs" id="id_sc_field_oido_izquierdo_obs" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $oido_izquierdo_obs; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_oido_izquierdo_obs_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_oido_izquierdo_obs_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_oido_izquierdo_obs_dumb = ('' == $sStyleHidden_oido_izquierdo_obs) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_oido_izquierdo_obs_dumb" style="<?php echo $sStyleHidden_oido_izquierdo_obs_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_1"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_1"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_1" class="scFormTable" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">VISIOMETRIA</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ojo_derecho']))
    {
        $this->nm_new_label['ojo_derecho'] = "Ojo Derecho";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ojo_derecho = $this->ojo_derecho;
   $sStyleHidden_ojo_derecho = '';
   if (isset($this->nmgp_cmp_hidden['ojo_derecho']) && $this->nmgp_cmp_hidden['ojo_derecho'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ojo_derecho']);
       $sStyleHidden_ojo_derecho = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ojo_derecho = 'display: none;';
   $sStyleReadInp_ojo_derecho = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ojo_derecho']) && $this->nmgp_cmp_readonly['ojo_derecho'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ojo_derecho']);
       $sStyleReadLab_ojo_derecho = '';
       $sStyleReadInp_ojo_derecho = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ojo_derecho']) && $this->nmgp_cmp_hidden['ojo_derecho'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ojo_derecho" value="<?php echo $this->form_encode_input($ojo_derecho) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ojo_derecho_line" id="hidden_field_data_ojo_derecho" style="<?php echo $sStyleHidden_ojo_derecho; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ojo_derecho_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ojo_derecho_label"><span id="id_label_ojo_derecho"><?php echo $this->nm_new_label['ojo_derecho']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ojo_derecho"]) &&  $this->nmgp_cmp_readonly["ojo_derecho"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_ojo_derecho']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_ojo_derecho'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_ojo_derecho']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_ojo_derecho'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_ojo_derecho']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_ojo_derecho'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_ojo_derecho']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_ojo_derecho'] = array(); 
    }
   $nm_comando = "SELECT id_normal, descripcion  FROM gs_list_normal ORDER BY id_normal";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_ojo_derecho'][] = $rs->fields[0];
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
   $ojo_derecho_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->ojo_derecho_1))
          {
              foreach ($this->ojo_derecho_1 as $tmp_ojo_derecho)
              {
                  if (trim($tmp_ojo_derecho) === trim($cadaselect[1])) { $ojo_derecho_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->ojo_derecho) === trim($cadaselect[1])) { $ojo_derecho_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="ojo_derecho" value="<?php echo $this->form_encode_input($ojo_derecho) . "\">" . $ojo_derecho_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_ojo_derecho();
   $x = 0 ; 
   $ojo_derecho_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->ojo_derecho_1))
          {
              foreach ($this->ojo_derecho_1 as $tmp_ojo_derecho)
              {
                  if (trim($tmp_ojo_derecho) === trim($cadaselect[1])) { $ojo_derecho_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->ojo_derecho) === trim($cadaselect[1])) { $ojo_derecho_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_ojo_derecho\" class=\"css_ojo_derecho_line\" style=\"" .  $sStyleReadLab_ojo_derecho . "\">" . $this->form_encode_input($ojo_derecho_look) . "</span><span id=\"id_read_off_ojo_derecho\" class=\"css_read_off_ojo_derecho css_ojo_derecho_line\" style=\"" . $sStyleReadInp_ojo_derecho . "\">";
   echo "<div id=\"idAjaxRadio_ojo_derecho\" class=\"css_ojo_derecho_line\" style=\"display: inline-block\">\r\n";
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
          echo "  <td class=\"scFormDataFontOdd css_ojo_derecho_line\">\r\n";
          $tempOptionId = "id-opt-ojo_derecho-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"ojo_derecho\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-ojo_derecho sc-ui-radio-ojo_derecho\"";
          if (trim($this->ojo_derecho) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->ojo_derecho)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ojo_derecho_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ojo_derecho_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ojo_derecho_res']))
    {
        $this->nm_new_label['ojo_derecho_res'] = "Resultado";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ojo_derecho_res = $this->ojo_derecho_res;
   $sStyleHidden_ojo_derecho_res = '';
   if (isset($this->nmgp_cmp_hidden['ojo_derecho_res']) && $this->nmgp_cmp_hidden['ojo_derecho_res'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ojo_derecho_res']);
       $sStyleHidden_ojo_derecho_res = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ojo_derecho_res = 'display: none;';
   $sStyleReadInp_ojo_derecho_res = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ojo_derecho_res']) && $this->nmgp_cmp_readonly['ojo_derecho_res'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ojo_derecho_res']);
       $sStyleReadLab_ojo_derecho_res = '';
       $sStyleReadInp_ojo_derecho_res = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ojo_derecho_res']) && $this->nmgp_cmp_hidden['ojo_derecho_res'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ojo_derecho_res" value="<?php echo $this->form_encode_input($ojo_derecho_res) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ojo_derecho_res_line" id="hidden_field_data_ojo_derecho_res" style="<?php echo $sStyleHidden_ojo_derecho_res; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ojo_derecho_res_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ojo_derecho_res_label"><span id="id_label_ojo_derecho_res"><?php echo $this->nm_new_label['ojo_derecho_res']; ?></span></span><br>
<?php
$ojo_derecho_res_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($ojo_derecho_res));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ojo_derecho_res"]) &&  $this->nmgp_cmp_readonly["ojo_derecho_res"] == "on") { 

 ?>
<input type="hidden" name="ojo_derecho_res" value="<?php echo $this->form_encode_input($ojo_derecho_res) . "\">" . $ojo_derecho_res_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_ojo_derecho_res" class="sc-ui-readonly-ojo_derecho_res css_ojo_derecho_res_line" style="<?php echo $sStyleReadLab_ojo_derecho_res; ?>"><?php echo $ojo_derecho_res_val; ?></span><span id="id_read_off_ojo_derecho_res" class="css_read_off_ojo_derecho_res" style="white-space: nowrap;<?php echo $sStyleReadInp_ojo_derecho_res; ?>">
 <textarea  class="sc-js-input scFormObjectOdd css_ojo_derecho_res_obj" style="white-space: pre-wrap;" name="ojo_derecho_res" id="id_sc_field_ojo_derecho_res" rows="1" cols="25"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $ojo_derecho_res; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ojo_derecho_res_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ojo_derecho_res_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ojo_derecho_obs']))
    {
        $this->nm_new_label['ojo_derecho_obs'] = "Observaciones";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ojo_derecho_obs = $this->ojo_derecho_obs;
   $sStyleHidden_ojo_derecho_obs = '';
   if (isset($this->nmgp_cmp_hidden['ojo_derecho_obs']) && $this->nmgp_cmp_hidden['ojo_derecho_obs'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ojo_derecho_obs']);
       $sStyleHidden_ojo_derecho_obs = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ojo_derecho_obs = 'display: none;';
   $sStyleReadInp_ojo_derecho_obs = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ojo_derecho_obs']) && $this->nmgp_cmp_readonly['ojo_derecho_obs'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ojo_derecho_obs']);
       $sStyleReadLab_ojo_derecho_obs = '';
       $sStyleReadInp_ojo_derecho_obs = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ojo_derecho_obs']) && $this->nmgp_cmp_hidden['ojo_derecho_obs'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ojo_derecho_obs" value="<?php echo $this->form_encode_input($ojo_derecho_obs) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ojo_derecho_obs_line" id="hidden_field_data_ojo_derecho_obs" style="<?php echo $sStyleHidden_ojo_derecho_obs; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ojo_derecho_obs_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ojo_derecho_obs_label"><span id="id_label_ojo_derecho_obs"><?php echo $this->nm_new_label['ojo_derecho_obs']; ?></span></span><br>
<?php
$ojo_derecho_obs_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($ojo_derecho_obs));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ojo_derecho_obs"]) &&  $this->nmgp_cmp_readonly["ojo_derecho_obs"] == "on") { 

 ?>
<input type="hidden" name="ojo_derecho_obs" value="<?php echo $this->form_encode_input($ojo_derecho_obs) . "\">" . $ojo_derecho_obs_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_ojo_derecho_obs" class="sc-ui-readonly-ojo_derecho_obs css_ojo_derecho_obs_line" style="<?php echo $sStyleReadLab_ojo_derecho_obs; ?>"><?php echo $ojo_derecho_obs_val; ?></span><span id="id_read_off_ojo_derecho_obs" class="css_read_off_ojo_derecho_obs" style="white-space: nowrap;<?php echo $sStyleReadInp_ojo_derecho_obs; ?>">
 <textarea  class="sc-js-input scFormObjectOdd css_ojo_derecho_obs_obj" style="white-space: pre-wrap;" name="ojo_derecho_obs" id="id_sc_field_ojo_derecho_obs" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $ojo_derecho_obs; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ojo_derecho_obs_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ojo_derecho_obs_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ojo_izquierdo']))
    {
        $this->nm_new_label['ojo_izquierdo'] = "Ojo Izquierdo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ojo_izquierdo = $this->ojo_izquierdo;
   $sStyleHidden_ojo_izquierdo = '';
   if (isset($this->nmgp_cmp_hidden['ojo_izquierdo']) && $this->nmgp_cmp_hidden['ojo_izquierdo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ojo_izquierdo']);
       $sStyleHidden_ojo_izquierdo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ojo_izquierdo = 'display: none;';
   $sStyleReadInp_ojo_izquierdo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ojo_izquierdo']) && $this->nmgp_cmp_readonly['ojo_izquierdo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ojo_izquierdo']);
       $sStyleReadLab_ojo_izquierdo = '';
       $sStyleReadInp_ojo_izquierdo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ojo_izquierdo']) && $this->nmgp_cmp_hidden['ojo_izquierdo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ojo_izquierdo" value="<?php echo $this->form_encode_input($ojo_izquierdo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ojo_izquierdo_line" id="hidden_field_data_ojo_izquierdo" style="<?php echo $sStyleHidden_ojo_izquierdo; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ojo_izquierdo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ojo_izquierdo_label"><span id="id_label_ojo_izquierdo"><?php echo $this->nm_new_label['ojo_izquierdo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ojo_izquierdo"]) &&  $this->nmgp_cmp_readonly["ojo_izquierdo"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_ojo_izquierdo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_ojo_izquierdo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_ojo_izquierdo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_ojo_izquierdo'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_ojo_izquierdo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_ojo_izquierdo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_ojo_izquierdo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_ojo_izquierdo'] = array(); 
    }
   $nm_comando = "SELECT id_normal, descripcion  FROM gs_list_normal  ORDER BY id_normal";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_ojo_izquierdo'][] = $rs->fields[0];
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
   $ojo_izquierdo_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->ojo_izquierdo_1))
          {
              foreach ($this->ojo_izquierdo_1 as $tmp_ojo_izquierdo)
              {
                  if (trim($tmp_ojo_izquierdo) === trim($cadaselect[1])) { $ojo_izquierdo_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->ojo_izquierdo) === trim($cadaselect[1])) { $ojo_izquierdo_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="ojo_izquierdo" value="<?php echo $this->form_encode_input($ojo_izquierdo) . "\">" . $ojo_izquierdo_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_ojo_izquierdo();
   $x = 0 ; 
   $ojo_izquierdo_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->ojo_izquierdo_1))
          {
              foreach ($this->ojo_izquierdo_1 as $tmp_ojo_izquierdo)
              {
                  if (trim($tmp_ojo_izquierdo) === trim($cadaselect[1])) { $ojo_izquierdo_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->ojo_izquierdo) === trim($cadaselect[1])) { $ojo_izquierdo_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_ojo_izquierdo\" class=\"css_ojo_izquierdo_line\" style=\"" .  $sStyleReadLab_ojo_izquierdo . "\">" . $this->form_encode_input($ojo_izquierdo_look) . "</span><span id=\"id_read_off_ojo_izquierdo\" class=\"css_read_off_ojo_izquierdo css_ojo_izquierdo_line\" style=\"" . $sStyleReadInp_ojo_izquierdo . "\">";
   echo "<div id=\"idAjaxRadio_ojo_izquierdo\" class=\"css_ojo_izquierdo_line\" style=\"display: inline-block\">\r\n";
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
          echo "  <td class=\"scFormDataFontOdd css_ojo_izquierdo_line\">\r\n";
          $tempOptionId = "id-opt-ojo_izquierdo-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"ojo_izquierdo\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-ojo_izquierdo sc-ui-radio-ojo_izquierdo\"";
          if (trim($this->ojo_izquierdo) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->ojo_izquierdo)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ojo_izquierdo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ojo_izquierdo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ojo_izquierdo_res']))
    {
        $this->nm_new_label['ojo_izquierdo_res'] = "Resultado";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ojo_izquierdo_res = $this->ojo_izquierdo_res;
   $sStyleHidden_ojo_izquierdo_res = '';
   if (isset($this->nmgp_cmp_hidden['ojo_izquierdo_res']) && $this->nmgp_cmp_hidden['ojo_izquierdo_res'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ojo_izquierdo_res']);
       $sStyleHidden_ojo_izquierdo_res = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ojo_izquierdo_res = 'display: none;';
   $sStyleReadInp_ojo_izquierdo_res = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ojo_izquierdo_res']) && $this->nmgp_cmp_readonly['ojo_izquierdo_res'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ojo_izquierdo_res']);
       $sStyleReadLab_ojo_izquierdo_res = '';
       $sStyleReadInp_ojo_izquierdo_res = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ojo_izquierdo_res']) && $this->nmgp_cmp_hidden['ojo_izquierdo_res'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ojo_izquierdo_res" value="<?php echo $this->form_encode_input($ojo_izquierdo_res) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ojo_izquierdo_res_line" id="hidden_field_data_ojo_izquierdo_res" style="<?php echo $sStyleHidden_ojo_izquierdo_res; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ojo_izquierdo_res_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ojo_izquierdo_res_label"><span id="id_label_ojo_izquierdo_res"><?php echo $this->nm_new_label['ojo_izquierdo_res']; ?></span></span><br>
<?php
$ojo_izquierdo_res_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($ojo_izquierdo_res));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ojo_izquierdo_res"]) &&  $this->nmgp_cmp_readonly["ojo_izquierdo_res"] == "on") { 

 ?>
<input type="hidden" name="ojo_izquierdo_res" value="<?php echo $this->form_encode_input($ojo_izquierdo_res) . "\">" . $ojo_izquierdo_res_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_ojo_izquierdo_res" class="sc-ui-readonly-ojo_izquierdo_res css_ojo_izquierdo_res_line" style="<?php echo $sStyleReadLab_ojo_izquierdo_res; ?>"><?php echo $ojo_izquierdo_res_val; ?></span><span id="id_read_off_ojo_izquierdo_res" class="css_read_off_ojo_izquierdo_res" style="white-space: nowrap;<?php echo $sStyleReadInp_ojo_izquierdo_res; ?>">
 <textarea  class="sc-js-input scFormObjectOdd css_ojo_izquierdo_res_obj" style="white-space: pre-wrap;" name="ojo_izquierdo_res" id="id_sc_field_ojo_izquierdo_res" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $ojo_izquierdo_res; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ojo_izquierdo_res_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ojo_izquierdo_res_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ojo_izquierdo_obs']))
    {
        $this->nm_new_label['ojo_izquierdo_obs'] = "Observaciones";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ojo_izquierdo_obs = $this->ojo_izquierdo_obs;
   $sStyleHidden_ojo_izquierdo_obs = '';
   if (isset($this->nmgp_cmp_hidden['ojo_izquierdo_obs']) && $this->nmgp_cmp_hidden['ojo_izquierdo_obs'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ojo_izquierdo_obs']);
       $sStyleHidden_ojo_izquierdo_obs = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ojo_izquierdo_obs = 'display: none;';
   $sStyleReadInp_ojo_izquierdo_obs = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ojo_izquierdo_obs']) && $this->nmgp_cmp_readonly['ojo_izquierdo_obs'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ojo_izquierdo_obs']);
       $sStyleReadLab_ojo_izquierdo_obs = '';
       $sStyleReadInp_ojo_izquierdo_obs = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ojo_izquierdo_obs']) && $this->nmgp_cmp_hidden['ojo_izquierdo_obs'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ojo_izquierdo_obs" value="<?php echo $this->form_encode_input($ojo_izquierdo_obs) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ojo_izquierdo_obs_line" id="hidden_field_data_ojo_izquierdo_obs" style="<?php echo $sStyleHidden_ojo_izquierdo_obs; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ojo_izquierdo_obs_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ojo_izquierdo_obs_label"><span id="id_label_ojo_izquierdo_obs"><?php echo $this->nm_new_label['ojo_izquierdo_obs']; ?></span></span><br>
<?php
$ojo_izquierdo_obs_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($ojo_izquierdo_obs));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ojo_izquierdo_obs"]) &&  $this->nmgp_cmp_readonly["ojo_izquierdo_obs"] == "on") { 

 ?>
<input type="hidden" name="ojo_izquierdo_obs" value="<?php echo $this->form_encode_input($ojo_izquierdo_obs) . "\">" . $ojo_izquierdo_obs_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_ojo_izquierdo_obs" class="sc-ui-readonly-ojo_izquierdo_obs css_ojo_izquierdo_obs_line" style="<?php echo $sStyleReadLab_ojo_izquierdo_obs; ?>"><?php echo $ojo_izquierdo_obs_val; ?></span><span id="id_read_off_ojo_izquierdo_obs" class="css_read_off_ojo_izquierdo_obs" style="white-space: nowrap;<?php echo $sStyleReadInp_ojo_izquierdo_obs; ?>">
 <textarea  class="sc-js-input scFormObjectOdd css_ojo_izquierdo_obs_obj" style="white-space: pre-wrap;" name="ojo_izquierdo_obs" id="id_sc_field_ojo_izquierdo_obs" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $ojo_izquierdo_obs; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ojo_izquierdo_obs_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ojo_izquierdo_obs_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_ojo_izquierdo_obs_dumb = ('' == $sStyleHidden_ojo_izquierdo_obs) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_ojo_izquierdo_obs_dumb" style="<?php echo $sStyleHidden_ojo_izquierdo_obs_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_2"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_2"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_2" class="scFormTable" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">LABORATORIOS</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['hemoglobina']))
    {
        $this->nm_new_label['hemoglobina'] = "Hemoglobina";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $hemoglobina = $this->hemoglobina;
   $sStyleHidden_hemoglobina = '';
   if (isset($this->nmgp_cmp_hidden['hemoglobina']) && $this->nmgp_cmp_hidden['hemoglobina'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['hemoglobina']);
       $sStyleHidden_hemoglobina = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_hemoglobina = 'display: none;';
   $sStyleReadInp_hemoglobina = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['hemoglobina']) && $this->nmgp_cmp_readonly['hemoglobina'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['hemoglobina']);
       $sStyleReadLab_hemoglobina = '';
       $sStyleReadInp_hemoglobina = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['hemoglobina']) && $this->nmgp_cmp_hidden['hemoglobina'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="hemoglobina" value="<?php echo $this->form_encode_input($hemoglobina) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_hemoglobina_line" id="hidden_field_data_hemoglobina" style="<?php echo $sStyleHidden_hemoglobina; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_hemoglobina_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_hemoglobina_label"><span id="id_label_hemoglobina"><?php echo $this->nm_new_label['hemoglobina']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["hemoglobina"]) &&  $this->nmgp_cmp_readonly["hemoglobina"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_hemoglobina']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_hemoglobina'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_hemoglobina']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_hemoglobina'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_hemoglobina']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_hemoglobina'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_hemoglobina']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_hemoglobina'] = array(); 
    }
   $nm_comando = "SELECT id_niveles, descripcion  FROM gs_list_niveles ORDER BY id_niveles";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_hemoglobina'][] = $rs->fields[0];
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
   $hemoglobina_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->hemoglobina_1))
          {
              foreach ($this->hemoglobina_1 as $tmp_hemoglobina)
              {
                  if (trim($tmp_hemoglobina) === trim($cadaselect[1])) { $hemoglobina_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->hemoglobina) === trim($cadaselect[1])) { $hemoglobina_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="hemoglobina" value="<?php echo $this->form_encode_input($hemoglobina) . "\">" . $hemoglobina_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_hemoglobina();
   $x = 0 ; 
   $hemoglobina_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->hemoglobina_1))
          {
              foreach ($this->hemoglobina_1 as $tmp_hemoglobina)
              {
                  if (trim($tmp_hemoglobina) === trim($cadaselect[1])) { $hemoglobina_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->hemoglobina) === trim($cadaselect[1])) { $hemoglobina_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_hemoglobina\" class=\"css_hemoglobina_line\" style=\"" .  $sStyleReadLab_hemoglobina . "\">" . $this->form_encode_input($hemoglobina_look) . "</span><span id=\"id_read_off_hemoglobina\" class=\"css_read_off_hemoglobina css_hemoglobina_line\" style=\"" . $sStyleReadInp_hemoglobina . "\">";
   echo "<div id=\"idAjaxRadio_hemoglobina\" class=\"css_hemoglobina_line\" style=\"display: inline-block\">\r\n";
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
          echo "  <td class=\"scFormDataFontOdd css_hemoglobina_line\">\r\n";
          $tempOptionId = "id-opt-hemoglobina-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"hemoglobina\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-hemoglobina sc-ui-radio-hemoglobina\"";
          if (trim($this->hemoglobina) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->hemoglobina)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_hemoglobina_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_hemoglobina_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['hemoglobina_res']))
    {
        $this->nm_new_label['hemoglobina_res'] = "Resultado";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $hemoglobina_res = $this->hemoglobina_res;
   $sStyleHidden_hemoglobina_res = '';
   if (isset($this->nmgp_cmp_hidden['hemoglobina_res']) && $this->nmgp_cmp_hidden['hemoglobina_res'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['hemoglobina_res']);
       $sStyleHidden_hemoglobina_res = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_hemoglobina_res = 'display: none;';
   $sStyleReadInp_hemoglobina_res = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['hemoglobina_res']) && $this->nmgp_cmp_readonly['hemoglobina_res'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['hemoglobina_res']);
       $sStyleReadLab_hemoglobina_res = '';
       $sStyleReadInp_hemoglobina_res = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['hemoglobina_res']) && $this->nmgp_cmp_hidden['hemoglobina_res'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="hemoglobina_res" value="<?php echo $this->form_encode_input($hemoglobina_res) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_hemoglobina_res_line" id="hidden_field_data_hemoglobina_res" style="<?php echo $sStyleHidden_hemoglobina_res; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_hemoglobina_res_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_hemoglobina_res_label"><span id="id_label_hemoglobina_res"><?php echo $this->nm_new_label['hemoglobina_res']; ?></span></span><br>
<?php
$hemoglobina_res_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($hemoglobina_res));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["hemoglobina_res"]) &&  $this->nmgp_cmp_readonly["hemoglobina_res"] == "on") { 

 ?>
<input type="hidden" name="hemoglobina_res" value="<?php echo $this->form_encode_input($hemoglobina_res) . "\">" . $hemoglobina_res_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_hemoglobina_res" class="sc-ui-readonly-hemoglobina_res css_hemoglobina_res_line" style="<?php echo $sStyleReadLab_hemoglobina_res; ?>"><?php echo $hemoglobina_res_val; ?></span><span id="id_read_off_hemoglobina_res" class="css_read_off_hemoglobina_res" style="white-space: nowrap;<?php echo $sStyleReadInp_hemoglobina_res; ?>">
 <textarea  class="sc-js-input scFormObjectOdd css_hemoglobina_res_obj" style="white-space: pre-wrap;" name="hemoglobina_res" id="id_sc_field_hemoglobina_res" rows="1" cols="25"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $hemoglobina_res; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_hemoglobina_res_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_hemoglobina_res_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['hemoglobina_obs']))
    {
        $this->nm_new_label['hemoglobina_obs'] = "Observaciones";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $hemoglobina_obs = $this->hemoglobina_obs;
   $sStyleHidden_hemoglobina_obs = '';
   if (isset($this->nmgp_cmp_hidden['hemoglobina_obs']) && $this->nmgp_cmp_hidden['hemoglobina_obs'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['hemoglobina_obs']);
       $sStyleHidden_hemoglobina_obs = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_hemoglobina_obs = 'display: none;';
   $sStyleReadInp_hemoglobina_obs = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['hemoglobina_obs']) && $this->nmgp_cmp_readonly['hemoglobina_obs'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['hemoglobina_obs']);
       $sStyleReadLab_hemoglobina_obs = '';
       $sStyleReadInp_hemoglobina_obs = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['hemoglobina_obs']) && $this->nmgp_cmp_hidden['hemoglobina_obs'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="hemoglobina_obs" value="<?php echo $this->form_encode_input($hemoglobina_obs) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_hemoglobina_obs_line" id="hidden_field_data_hemoglobina_obs" style="<?php echo $sStyleHidden_hemoglobina_obs; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_hemoglobina_obs_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_hemoglobina_obs_label"><span id="id_label_hemoglobina_obs"><?php echo $this->nm_new_label['hemoglobina_obs']; ?></span></span><br>
<?php
$hemoglobina_obs_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($hemoglobina_obs));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["hemoglobina_obs"]) &&  $this->nmgp_cmp_readonly["hemoglobina_obs"] == "on") { 

 ?>
<input type="hidden" name="hemoglobina_obs" value="<?php echo $this->form_encode_input($hemoglobina_obs) . "\">" . $hemoglobina_obs_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_hemoglobina_obs" class="sc-ui-readonly-hemoglobina_obs css_hemoglobina_obs_line" style="<?php echo $sStyleReadLab_hemoglobina_obs; ?>"><?php echo $hemoglobina_obs_val; ?></span><span id="id_read_off_hemoglobina_obs" class="css_read_off_hemoglobina_obs" style="white-space: nowrap;<?php echo $sStyleReadInp_hemoglobina_obs; ?>">
 <textarea  class="sc-js-input scFormObjectOdd css_hemoglobina_obs_obj" style="white-space: pre-wrap;" name="hemoglobina_obs" id="id_sc_field_hemoglobina_obs" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $hemoglobina_obs; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_hemoglobina_obs_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_hemoglobina_obs_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['hematocrito']))
    {
        $this->nm_new_label['hematocrito'] = "Hematocrito";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $hematocrito = $this->hematocrito;
   $sStyleHidden_hematocrito = '';
   if (isset($this->nmgp_cmp_hidden['hematocrito']) && $this->nmgp_cmp_hidden['hematocrito'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['hematocrito']);
       $sStyleHidden_hematocrito = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_hematocrito = 'display: none;';
   $sStyleReadInp_hematocrito = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['hematocrito']) && $this->nmgp_cmp_readonly['hematocrito'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['hematocrito']);
       $sStyleReadLab_hematocrito = '';
       $sStyleReadInp_hematocrito = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['hematocrito']) && $this->nmgp_cmp_hidden['hematocrito'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="hematocrito" value="<?php echo $this->form_encode_input($hematocrito) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_hematocrito_line" id="hidden_field_data_hematocrito" style="<?php echo $sStyleHidden_hematocrito; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_hematocrito_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_hematocrito_label"><span id="id_label_hematocrito"><?php echo $this->nm_new_label['hematocrito']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["hematocrito"]) &&  $this->nmgp_cmp_readonly["hematocrito"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_hematocrito']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_hematocrito'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_hematocrito']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_hematocrito'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_hematocrito']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_hematocrito'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_hematocrito']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_hematocrito'] = array(); 
    }
   $nm_comando = "SELECT id_niveles, descripcion  FROM gs_list_niveles ORDER BY id_niveles";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_hematocrito'][] = $rs->fields[0];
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
   $hematocrito_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->hematocrito_1))
          {
              foreach ($this->hematocrito_1 as $tmp_hematocrito)
              {
                  if (trim($tmp_hematocrito) === trim($cadaselect[1])) { $hematocrito_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->hematocrito) === trim($cadaselect[1])) { $hematocrito_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="hematocrito" value="<?php echo $this->form_encode_input($hematocrito) . "\">" . $hematocrito_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_hematocrito();
   $x = 0 ; 
   $hematocrito_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->hematocrito_1))
          {
              foreach ($this->hematocrito_1 as $tmp_hematocrito)
              {
                  if (trim($tmp_hematocrito) === trim($cadaselect[1])) { $hematocrito_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->hematocrito) === trim($cadaselect[1])) { $hematocrito_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_hematocrito\" class=\"css_hematocrito_line\" style=\"" .  $sStyleReadLab_hematocrito . "\">" . $this->form_encode_input($hematocrito_look) . "</span><span id=\"id_read_off_hematocrito\" class=\"css_read_off_hematocrito css_hematocrito_line\" style=\"" . $sStyleReadInp_hematocrito . "\">";
   echo "<div id=\"idAjaxRadio_hematocrito\" class=\"css_hematocrito_line\" style=\"display: inline-block\">\r\n";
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
          echo "  <td class=\"scFormDataFontOdd css_hematocrito_line\">\r\n";
          $tempOptionId = "id-opt-hematocrito-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"hematocrito\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-hematocrito sc-ui-radio-hematocrito\"";
          if (trim($this->hematocrito) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->hematocrito)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_hematocrito_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_hematocrito_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['hematocrito_res']))
    {
        $this->nm_new_label['hematocrito_res'] = "Resultado";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $hematocrito_res = $this->hematocrito_res;
   $sStyleHidden_hematocrito_res = '';
   if (isset($this->nmgp_cmp_hidden['hematocrito_res']) && $this->nmgp_cmp_hidden['hematocrito_res'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['hematocrito_res']);
       $sStyleHidden_hematocrito_res = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_hematocrito_res = 'display: none;';
   $sStyleReadInp_hematocrito_res = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['hematocrito_res']) && $this->nmgp_cmp_readonly['hematocrito_res'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['hematocrito_res']);
       $sStyleReadLab_hematocrito_res = '';
       $sStyleReadInp_hematocrito_res = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['hematocrito_res']) && $this->nmgp_cmp_hidden['hematocrito_res'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="hematocrito_res" value="<?php echo $this->form_encode_input($hematocrito_res) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_hematocrito_res_line" id="hidden_field_data_hematocrito_res" style="<?php echo $sStyleHidden_hematocrito_res; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_hematocrito_res_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_hematocrito_res_label"><span id="id_label_hematocrito_res"><?php echo $this->nm_new_label['hematocrito_res']; ?></span></span><br>
<?php
$hematocrito_res_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($hematocrito_res));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["hematocrito_res"]) &&  $this->nmgp_cmp_readonly["hematocrito_res"] == "on") { 

 ?>
<input type="hidden" name="hematocrito_res" value="<?php echo $this->form_encode_input($hematocrito_res) . "\">" . $hematocrito_res_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_hematocrito_res" class="sc-ui-readonly-hematocrito_res css_hematocrito_res_line" style="<?php echo $sStyleReadLab_hematocrito_res; ?>"><?php echo $hematocrito_res_val; ?></span><span id="id_read_off_hematocrito_res" class="css_read_off_hematocrito_res" style="white-space: nowrap;<?php echo $sStyleReadInp_hematocrito_res; ?>">
 <textarea  class="sc-js-input scFormObjectOdd css_hematocrito_res_obj" style="white-space: pre-wrap;" name="hematocrito_res" id="id_sc_field_hematocrito_res" rows="1" cols="25"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $hematocrito_res; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_hematocrito_res_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_hematocrito_res_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['hematocrito_obs']))
    {
        $this->nm_new_label['hematocrito_obs'] = "Observaciones";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $hematocrito_obs = $this->hematocrito_obs;
   $sStyleHidden_hematocrito_obs = '';
   if (isset($this->nmgp_cmp_hidden['hematocrito_obs']) && $this->nmgp_cmp_hidden['hematocrito_obs'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['hematocrito_obs']);
       $sStyleHidden_hematocrito_obs = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_hematocrito_obs = 'display: none;';
   $sStyleReadInp_hematocrito_obs = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['hematocrito_obs']) && $this->nmgp_cmp_readonly['hematocrito_obs'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['hematocrito_obs']);
       $sStyleReadLab_hematocrito_obs = '';
       $sStyleReadInp_hematocrito_obs = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['hematocrito_obs']) && $this->nmgp_cmp_hidden['hematocrito_obs'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="hematocrito_obs" value="<?php echo $this->form_encode_input($hematocrito_obs) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_hematocrito_obs_line" id="hidden_field_data_hematocrito_obs" style="<?php echo $sStyleHidden_hematocrito_obs; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_hematocrito_obs_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_hematocrito_obs_label"><span id="id_label_hematocrito_obs"><?php echo $this->nm_new_label['hematocrito_obs']; ?></span></span><br>
<?php
$hematocrito_obs_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($hematocrito_obs));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["hematocrito_obs"]) &&  $this->nmgp_cmp_readonly["hematocrito_obs"] == "on") { 

 ?>
<input type="hidden" name="hematocrito_obs" value="<?php echo $this->form_encode_input($hematocrito_obs) . "\">" . $hematocrito_obs_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_hematocrito_obs" class="sc-ui-readonly-hematocrito_obs css_hematocrito_obs_line" style="<?php echo $sStyleReadLab_hematocrito_obs; ?>"><?php echo $hematocrito_obs_val; ?></span><span id="id_read_off_hematocrito_obs" class="css_read_off_hematocrito_obs" style="white-space: nowrap;<?php echo $sStyleReadInp_hematocrito_obs; ?>">
 <textarea  class="sc-js-input scFormObjectOdd css_hematocrito_obs_obj" style="white-space: pre-wrap;" name="hematocrito_obs" id="id_sc_field_hematocrito_obs" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $hematocrito_obs; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_hematocrito_obs_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_hematocrito_obs_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['colesterol']))
    {
        $this->nm_new_label['colesterol'] = "Colesterol";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $colesterol = $this->colesterol;
   $sStyleHidden_colesterol = '';
   if (isset($this->nmgp_cmp_hidden['colesterol']) && $this->nmgp_cmp_hidden['colesterol'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['colesterol']);
       $sStyleHidden_colesterol = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_colesterol = 'display: none;';
   $sStyleReadInp_colesterol = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['colesterol']) && $this->nmgp_cmp_readonly['colesterol'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['colesterol']);
       $sStyleReadLab_colesterol = '';
       $sStyleReadInp_colesterol = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['colesterol']) && $this->nmgp_cmp_hidden['colesterol'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="colesterol" value="<?php echo $this->form_encode_input($colesterol) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_colesterol_line" id="hidden_field_data_colesterol" style="<?php echo $sStyleHidden_colesterol; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_colesterol_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_colesterol_label"><span id="id_label_colesterol"><?php echo $this->nm_new_label['colesterol']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["colesterol"]) &&  $this->nmgp_cmp_readonly["colesterol"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_colesterol']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_colesterol'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_colesterol']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_colesterol'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_colesterol']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_colesterol'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_colesterol']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_colesterol'] = array(); 
    }
   $nm_comando = "SELECT id_normal, descripcion  FROM gs_list_normal  ORDER BY id_normal";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_colesterol'][] = $rs->fields[0];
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
   $colesterol_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->colesterol_1))
          {
              foreach ($this->colesterol_1 as $tmp_colesterol)
              {
                  if (trim($tmp_colesterol) === trim($cadaselect[1])) { $colesterol_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->colesterol) === trim($cadaselect[1])) { $colesterol_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="colesterol" value="<?php echo $this->form_encode_input($colesterol) . "\">" . $colesterol_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_colesterol();
   $x = 0 ; 
   $colesterol_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->colesterol_1))
          {
              foreach ($this->colesterol_1 as $tmp_colesterol)
              {
                  if (trim($tmp_colesterol) === trim($cadaselect[1])) { $colesterol_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->colesterol) === trim($cadaselect[1])) { $colesterol_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_colesterol\" class=\"css_colesterol_line\" style=\"" .  $sStyleReadLab_colesterol . "\">" . $this->form_encode_input($colesterol_look) . "</span><span id=\"id_read_off_colesterol\" class=\"css_read_off_colesterol css_colesterol_line\" style=\"" . $sStyleReadInp_colesterol . "\">";
   echo "<div id=\"idAjaxRadio_colesterol\" class=\"css_colesterol_line\" style=\"display: inline-block\">\r\n";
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
          echo "  <td class=\"scFormDataFontOdd css_colesterol_line\">\r\n";
          $tempOptionId = "id-opt-colesterol-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"colesterol\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-colesterol sc-ui-radio-colesterol\"";
          if (trim($this->colesterol) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->colesterol)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_colesterol_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_colesterol_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['colesterol_res']))
    {
        $this->nm_new_label['colesterol_res'] = "Resultado";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $colesterol_res = $this->colesterol_res;
   $sStyleHidden_colesterol_res = '';
   if (isset($this->nmgp_cmp_hidden['colesterol_res']) && $this->nmgp_cmp_hidden['colesterol_res'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['colesterol_res']);
       $sStyleHidden_colesterol_res = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_colesterol_res = 'display: none;';
   $sStyleReadInp_colesterol_res = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['colesterol_res']) && $this->nmgp_cmp_readonly['colesterol_res'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['colesterol_res']);
       $sStyleReadLab_colesterol_res = '';
       $sStyleReadInp_colesterol_res = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['colesterol_res']) && $this->nmgp_cmp_hidden['colesterol_res'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="colesterol_res" value="<?php echo $this->form_encode_input($colesterol_res) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_colesterol_res_line" id="hidden_field_data_colesterol_res" style="<?php echo $sStyleHidden_colesterol_res; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_colesterol_res_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_colesterol_res_label"><span id="id_label_colesterol_res"><?php echo $this->nm_new_label['colesterol_res']; ?></span></span><br>
<?php
$colesterol_res_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($colesterol_res));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["colesterol_res"]) &&  $this->nmgp_cmp_readonly["colesterol_res"] == "on") { 

 ?>
<input type="hidden" name="colesterol_res" value="<?php echo $this->form_encode_input($colesterol_res) . "\">" . $colesterol_res_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_colesterol_res" class="sc-ui-readonly-colesterol_res css_colesterol_res_line" style="<?php echo $sStyleReadLab_colesterol_res; ?>"><?php echo $colesterol_res_val; ?></span><span id="id_read_off_colesterol_res" class="css_read_off_colesterol_res" style="white-space: nowrap;<?php echo $sStyleReadInp_colesterol_res; ?>">
 <textarea  class="sc-js-input scFormObjectOdd css_colesterol_res_obj" style="white-space: pre-wrap;" name="colesterol_res" id="id_sc_field_colesterol_res" rows="1" cols="25"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $colesterol_res; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_colesterol_res_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_colesterol_res_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['colesterol_obs']))
    {
        $this->nm_new_label['colesterol_obs'] = "Observaciones";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $colesterol_obs = $this->colesterol_obs;
   $sStyleHidden_colesterol_obs = '';
   if (isset($this->nmgp_cmp_hidden['colesterol_obs']) && $this->nmgp_cmp_hidden['colesterol_obs'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['colesterol_obs']);
       $sStyleHidden_colesterol_obs = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_colesterol_obs = 'display: none;';
   $sStyleReadInp_colesterol_obs = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['colesterol_obs']) && $this->nmgp_cmp_readonly['colesterol_obs'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['colesterol_obs']);
       $sStyleReadLab_colesterol_obs = '';
       $sStyleReadInp_colesterol_obs = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['colesterol_obs']) && $this->nmgp_cmp_hidden['colesterol_obs'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="colesterol_obs" value="<?php echo $this->form_encode_input($colesterol_obs) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_colesterol_obs_line" id="hidden_field_data_colesterol_obs" style="<?php echo $sStyleHidden_colesterol_obs; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_colesterol_obs_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_colesterol_obs_label"><span id="id_label_colesterol_obs"><?php echo $this->nm_new_label['colesterol_obs']; ?></span></span><br>
<?php
$colesterol_obs_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($colesterol_obs));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["colesterol_obs"]) &&  $this->nmgp_cmp_readonly["colesterol_obs"] == "on") { 

 ?>
<input type="hidden" name="colesterol_obs" value="<?php echo $this->form_encode_input($colesterol_obs) . "\">" . $colesterol_obs_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_colesterol_obs" class="sc-ui-readonly-colesterol_obs css_colesterol_obs_line" style="<?php echo $sStyleReadLab_colesterol_obs; ?>"><?php echo $colesterol_obs_val; ?></span><span id="id_read_off_colesterol_obs" class="css_read_off_colesterol_obs" style="white-space: nowrap;<?php echo $sStyleReadInp_colesterol_obs; ?>">
 <textarea  class="sc-js-input scFormObjectOdd css_colesterol_obs_obj" style="white-space: pre-wrap;" name="colesterol_obs" id="id_sc_field_colesterol_obs" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $colesterol_obs; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_colesterol_obs_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_colesterol_obs_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['trigliceridos']))
    {
        $this->nm_new_label['trigliceridos'] = "Triglicéridos";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $trigliceridos = $this->trigliceridos;
   $sStyleHidden_trigliceridos = '';
   if (isset($this->nmgp_cmp_hidden['trigliceridos']) && $this->nmgp_cmp_hidden['trigliceridos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['trigliceridos']);
       $sStyleHidden_trigliceridos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_trigliceridos = 'display: none;';
   $sStyleReadInp_trigliceridos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['trigliceridos']) && $this->nmgp_cmp_readonly['trigliceridos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['trigliceridos']);
       $sStyleReadLab_trigliceridos = '';
       $sStyleReadInp_trigliceridos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['trigliceridos']) && $this->nmgp_cmp_hidden['trigliceridos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="trigliceridos" value="<?php echo $this->form_encode_input($trigliceridos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_trigliceridos_line" id="hidden_field_data_trigliceridos" style="<?php echo $sStyleHidden_trigliceridos; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_trigliceridos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_trigliceridos_label"><span id="id_label_trigliceridos"><?php echo $this->nm_new_label['trigliceridos']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["trigliceridos"]) &&  $this->nmgp_cmp_readonly["trigliceridos"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_trigliceridos']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_trigliceridos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_trigliceridos']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_trigliceridos'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_trigliceridos']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_trigliceridos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_trigliceridos']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_trigliceridos'] = array(); 
    }
   $nm_comando = "SELECT id_normal, descripcion  FROM gs_list_normal  ORDER BY id_normal";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_trigliceridos'][] = $rs->fields[0];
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
   $trigliceridos_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->trigliceridos_1))
          {
              foreach ($this->trigliceridos_1 as $tmp_trigliceridos)
              {
                  if (trim($tmp_trigliceridos) === trim($cadaselect[1])) { $trigliceridos_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->trigliceridos) === trim($cadaselect[1])) { $trigliceridos_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="trigliceridos" value="<?php echo $this->form_encode_input($trigliceridos) . "\">" . $trigliceridos_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_trigliceridos();
   $x = 0 ; 
   $trigliceridos_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->trigliceridos_1))
          {
              foreach ($this->trigliceridos_1 as $tmp_trigliceridos)
              {
                  if (trim($tmp_trigliceridos) === trim($cadaselect[1])) { $trigliceridos_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->trigliceridos) === trim($cadaselect[1])) { $trigliceridos_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_trigliceridos\" class=\"css_trigliceridos_line\" style=\"" .  $sStyleReadLab_trigliceridos . "\">" . $this->form_encode_input($trigliceridos_look) . "</span><span id=\"id_read_off_trigliceridos\" class=\"css_read_off_trigliceridos css_trigliceridos_line\" style=\"" . $sStyleReadInp_trigliceridos . "\">";
   echo "<div id=\"idAjaxRadio_trigliceridos\" class=\"css_trigliceridos_line\" style=\"display: inline-block\">\r\n";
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
          echo "  <td class=\"scFormDataFontOdd css_trigliceridos_line\">\r\n";
          $tempOptionId = "id-opt-trigliceridos-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"trigliceridos\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-trigliceridos sc-ui-radio-trigliceridos\"";
          if (trim($this->trigliceridos) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->trigliceridos)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_trigliceridos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_trigliceridos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['trigliceridos_res']))
    {
        $this->nm_new_label['trigliceridos_res'] = "Resultado";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $trigliceridos_res = $this->trigliceridos_res;
   $sStyleHidden_trigliceridos_res = '';
   if (isset($this->nmgp_cmp_hidden['trigliceridos_res']) && $this->nmgp_cmp_hidden['trigliceridos_res'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['trigliceridos_res']);
       $sStyleHidden_trigliceridos_res = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_trigliceridos_res = 'display: none;';
   $sStyleReadInp_trigliceridos_res = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['trigliceridos_res']) && $this->nmgp_cmp_readonly['trigliceridos_res'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['trigliceridos_res']);
       $sStyleReadLab_trigliceridos_res = '';
       $sStyleReadInp_trigliceridos_res = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['trigliceridos_res']) && $this->nmgp_cmp_hidden['trigliceridos_res'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="trigliceridos_res" value="<?php echo $this->form_encode_input($trigliceridos_res) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_trigliceridos_res_line" id="hidden_field_data_trigliceridos_res" style="<?php echo $sStyleHidden_trigliceridos_res; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_trigliceridos_res_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_trigliceridos_res_label"><span id="id_label_trigliceridos_res"><?php echo $this->nm_new_label['trigliceridos_res']; ?></span></span><br>
<?php
$trigliceridos_res_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($trigliceridos_res));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["trigliceridos_res"]) &&  $this->nmgp_cmp_readonly["trigliceridos_res"] == "on") { 

 ?>
<input type="hidden" name="trigliceridos_res" value="<?php echo $this->form_encode_input($trigliceridos_res) . "\">" . $trigliceridos_res_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_trigliceridos_res" class="sc-ui-readonly-trigliceridos_res css_trigliceridos_res_line" style="<?php echo $sStyleReadLab_trigliceridos_res; ?>"><?php echo $trigliceridos_res_val; ?></span><span id="id_read_off_trigliceridos_res" class="css_read_off_trigliceridos_res" style="white-space: nowrap;<?php echo $sStyleReadInp_trigliceridos_res; ?>">
 <textarea  class="sc-js-input scFormObjectOdd css_trigliceridos_res_obj" style="white-space: pre-wrap;" name="trigliceridos_res" id="id_sc_field_trigliceridos_res" rows="1" cols="25"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $trigliceridos_res; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_trigliceridos_res_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_trigliceridos_res_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['trigliceridos_obs']))
    {
        $this->nm_new_label['trigliceridos_obs'] = "Observaciones";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $trigliceridos_obs = $this->trigliceridos_obs;
   $sStyleHidden_trigliceridos_obs = '';
   if (isset($this->nmgp_cmp_hidden['trigliceridos_obs']) && $this->nmgp_cmp_hidden['trigliceridos_obs'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['trigliceridos_obs']);
       $sStyleHidden_trigliceridos_obs = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_trigliceridos_obs = 'display: none;';
   $sStyleReadInp_trigliceridos_obs = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['trigliceridos_obs']) && $this->nmgp_cmp_readonly['trigliceridos_obs'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['trigliceridos_obs']);
       $sStyleReadLab_trigliceridos_obs = '';
       $sStyleReadInp_trigliceridos_obs = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['trigliceridos_obs']) && $this->nmgp_cmp_hidden['trigliceridos_obs'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="trigliceridos_obs" value="<?php echo $this->form_encode_input($trigliceridos_obs) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_trigliceridos_obs_line" id="hidden_field_data_trigliceridos_obs" style="<?php echo $sStyleHidden_trigliceridos_obs; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_trigliceridos_obs_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_trigliceridos_obs_label"><span id="id_label_trigliceridos_obs"><?php echo $this->nm_new_label['trigliceridos_obs']; ?></span></span><br>
<?php
$trigliceridos_obs_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($trigliceridos_obs));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["trigliceridos_obs"]) &&  $this->nmgp_cmp_readonly["trigliceridos_obs"] == "on") { 

 ?>
<input type="hidden" name="trigliceridos_obs" value="<?php echo $this->form_encode_input($trigliceridos_obs) . "\">" . $trigliceridos_obs_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_trigliceridos_obs" class="sc-ui-readonly-trigliceridos_obs css_trigliceridos_obs_line" style="<?php echo $sStyleReadLab_trigliceridos_obs; ?>"><?php echo $trigliceridos_obs_val; ?></span><span id="id_read_off_trigliceridos_obs" class="css_read_off_trigliceridos_obs" style="white-space: nowrap;<?php echo $sStyleReadInp_trigliceridos_obs; ?>">
 <textarea  class="sc-js-input scFormObjectOdd css_trigliceridos_obs_obj" style="white-space: pre-wrap;" name="trigliceridos_obs" id="id_sc_field_trigliceridos_obs" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $trigliceridos_obs; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_trigliceridos_obs_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_trigliceridos_obs_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['hdl']))
    {
        $this->nm_new_label['hdl'] = "HDL";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $hdl = $this->hdl;
   $sStyleHidden_hdl = '';
   if (isset($this->nmgp_cmp_hidden['hdl']) && $this->nmgp_cmp_hidden['hdl'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['hdl']);
       $sStyleHidden_hdl = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_hdl = 'display: none;';
   $sStyleReadInp_hdl = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['hdl']) && $this->nmgp_cmp_readonly['hdl'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['hdl']);
       $sStyleReadLab_hdl = '';
       $sStyleReadInp_hdl = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['hdl']) && $this->nmgp_cmp_hidden['hdl'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="hdl" value="<?php echo $this->form_encode_input($hdl) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_hdl_line" id="hidden_field_data_hdl" style="<?php echo $sStyleHidden_hdl; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_hdl_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_hdl_label"><span id="id_label_hdl"><?php echo $this->nm_new_label['hdl']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["hdl"]) &&  $this->nmgp_cmp_readonly["hdl"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_hdl']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_hdl'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_hdl']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_hdl'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_hdl']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_hdl'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_hdl']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_hdl'] = array(); 
    }
   $nm_comando = "SELECT id_normal, descripcion  FROM gs_list_normal ORDER BY id_normal";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_hdl'][] = $rs->fields[0];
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
   $hdl_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->hdl_1))
          {
              foreach ($this->hdl_1 as $tmp_hdl)
              {
                  if (trim($tmp_hdl) === trim($cadaselect[1])) { $hdl_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->hdl) === trim($cadaselect[1])) { $hdl_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="hdl" value="<?php echo $this->form_encode_input($hdl) . "\">" . $hdl_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_hdl();
   $x = 0 ; 
   $hdl_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->hdl_1))
          {
              foreach ($this->hdl_1 as $tmp_hdl)
              {
                  if (trim($tmp_hdl) === trim($cadaselect[1])) { $hdl_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->hdl) === trim($cadaselect[1])) { $hdl_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_hdl\" class=\"css_hdl_line\" style=\"" .  $sStyleReadLab_hdl . "\">" . $this->form_encode_input($hdl_look) . "</span><span id=\"id_read_off_hdl\" class=\"css_read_off_hdl css_hdl_line\" style=\"" . $sStyleReadInp_hdl . "\">";
   echo "<div id=\"idAjaxRadio_hdl\" class=\"css_hdl_line\" style=\"display: inline-block\">\r\n";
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
          echo "  <td class=\"scFormDataFontOdd css_hdl_line\">\r\n";
          $tempOptionId = "id-opt-hdl-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"hdl\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-hdl sc-ui-radio-hdl\"";
          if (trim($this->hdl) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->hdl)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_hdl_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_hdl_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['hdl_res']))
    {
        $this->nm_new_label['hdl_res'] = "Resultado";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $hdl_res = $this->hdl_res;
   $sStyleHidden_hdl_res = '';
   if (isset($this->nmgp_cmp_hidden['hdl_res']) && $this->nmgp_cmp_hidden['hdl_res'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['hdl_res']);
       $sStyleHidden_hdl_res = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_hdl_res = 'display: none;';
   $sStyleReadInp_hdl_res = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['hdl_res']) && $this->nmgp_cmp_readonly['hdl_res'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['hdl_res']);
       $sStyleReadLab_hdl_res = '';
       $sStyleReadInp_hdl_res = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['hdl_res']) && $this->nmgp_cmp_hidden['hdl_res'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="hdl_res" value="<?php echo $this->form_encode_input($hdl_res) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_hdl_res_line" id="hidden_field_data_hdl_res" style="<?php echo $sStyleHidden_hdl_res; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_hdl_res_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_hdl_res_label"><span id="id_label_hdl_res"><?php echo $this->nm_new_label['hdl_res']; ?></span></span><br>
<?php
$hdl_res_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($hdl_res));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["hdl_res"]) &&  $this->nmgp_cmp_readonly["hdl_res"] == "on") { 

 ?>
<input type="hidden" name="hdl_res" value="<?php echo $this->form_encode_input($hdl_res) . "\">" . $hdl_res_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_hdl_res" class="sc-ui-readonly-hdl_res css_hdl_res_line" style="<?php echo $sStyleReadLab_hdl_res; ?>"><?php echo $hdl_res_val; ?></span><span id="id_read_off_hdl_res" class="css_read_off_hdl_res" style="white-space: nowrap;<?php echo $sStyleReadInp_hdl_res; ?>">
 <textarea  class="sc-js-input scFormObjectOdd css_hdl_res_obj" style="white-space: pre-wrap;" name="hdl_res" id="id_sc_field_hdl_res" rows="1" cols="25"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $hdl_res; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_hdl_res_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_hdl_res_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['hdl_obs']))
    {
        $this->nm_new_label['hdl_obs'] = "Observaciones";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $hdl_obs = $this->hdl_obs;
   $sStyleHidden_hdl_obs = '';
   if (isset($this->nmgp_cmp_hidden['hdl_obs']) && $this->nmgp_cmp_hidden['hdl_obs'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['hdl_obs']);
       $sStyleHidden_hdl_obs = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_hdl_obs = 'display: none;';
   $sStyleReadInp_hdl_obs = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['hdl_obs']) && $this->nmgp_cmp_readonly['hdl_obs'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['hdl_obs']);
       $sStyleReadLab_hdl_obs = '';
       $sStyleReadInp_hdl_obs = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['hdl_obs']) && $this->nmgp_cmp_hidden['hdl_obs'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="hdl_obs" value="<?php echo $this->form_encode_input($hdl_obs) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_hdl_obs_line" id="hidden_field_data_hdl_obs" style="<?php echo $sStyleHidden_hdl_obs; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_hdl_obs_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_hdl_obs_label"><span id="id_label_hdl_obs"><?php echo $this->nm_new_label['hdl_obs']; ?></span></span><br>
<?php
$hdl_obs_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($hdl_obs));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["hdl_obs"]) &&  $this->nmgp_cmp_readonly["hdl_obs"] == "on") { 

 ?>
<input type="hidden" name="hdl_obs" value="<?php echo $this->form_encode_input($hdl_obs) . "\">" . $hdl_obs_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_hdl_obs" class="sc-ui-readonly-hdl_obs css_hdl_obs_line" style="<?php echo $sStyleReadLab_hdl_obs; ?>"><?php echo $hdl_obs_val; ?></span><span id="id_read_off_hdl_obs" class="css_read_off_hdl_obs" style="white-space: nowrap;<?php echo $sStyleReadInp_hdl_obs; ?>">
 <textarea  class="sc-js-input scFormObjectOdd css_hdl_obs_obj" style="white-space: pre-wrap;" name="hdl_obs" id="id_sc_field_hdl_obs" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $hdl_obs; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_hdl_obs_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_hdl_obs_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['glicemia']))
    {
        $this->nm_new_label['glicemia'] = "Glicémia en Ayunas";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $glicemia = $this->glicemia;
   $sStyleHidden_glicemia = '';
   if (isset($this->nmgp_cmp_hidden['glicemia']) && $this->nmgp_cmp_hidden['glicemia'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['glicemia']);
       $sStyleHidden_glicemia = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_glicemia = 'display: none;';
   $sStyleReadInp_glicemia = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['glicemia']) && $this->nmgp_cmp_readonly['glicemia'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['glicemia']);
       $sStyleReadLab_glicemia = '';
       $sStyleReadInp_glicemia = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['glicemia']) && $this->nmgp_cmp_hidden['glicemia'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="glicemia" value="<?php echo $this->form_encode_input($glicemia) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_glicemia_line" id="hidden_field_data_glicemia" style="<?php echo $sStyleHidden_glicemia; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_glicemia_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_glicemia_label"><span id="id_label_glicemia"><?php echo $this->nm_new_label['glicemia']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["glicemia"]) &&  $this->nmgp_cmp_readonly["glicemia"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_glicemia']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_glicemia'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_glicemia']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_glicemia'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_glicemia']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_glicemia'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_glicemia']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_glicemia'] = array(); 
    }
   $nm_comando = "SELECT id_niveles, descripcion  FROM gs_list_niveles  ORDER BY id_niveles";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['Lookup_glicemia'][] = $rs->fields[0];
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
   $glicemia_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->glicemia_1))
          {
              foreach ($this->glicemia_1 as $tmp_glicemia)
              {
                  if (trim($tmp_glicemia) === trim($cadaselect[1])) { $glicemia_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->glicemia) === trim($cadaselect[1])) { $glicemia_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="glicemia" value="<?php echo $this->form_encode_input($glicemia) . "\">" . $glicemia_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_glicemia();
   $x = 0 ; 
   $glicemia_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->glicemia_1))
          {
              foreach ($this->glicemia_1 as $tmp_glicemia)
              {
                  if (trim($tmp_glicemia) === trim($cadaselect[1])) { $glicemia_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->glicemia) === trim($cadaselect[1])) { $glicemia_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_glicemia\" class=\"css_glicemia_line\" style=\"" .  $sStyleReadLab_glicemia . "\">" . $this->form_encode_input($glicemia_look) . "</span><span id=\"id_read_off_glicemia\" class=\"css_read_off_glicemia css_glicemia_line\" style=\"" . $sStyleReadInp_glicemia . "\">";
   echo "<div id=\"idAjaxRadio_glicemia\" class=\"css_glicemia_line\" style=\"display: inline-block\">\r\n";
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
          echo "  <td class=\"scFormDataFontOdd css_glicemia_line\">\r\n";
          $tempOptionId = "id-opt-glicemia-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"glicemia\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-glicemia sc-ui-radio-glicemia\"";
          if (trim($this->glicemia) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->glicemia)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_glicemia_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_glicemia_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['glicemia_res']))
    {
        $this->nm_new_label['glicemia_res'] = "Resultado";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $glicemia_res = $this->glicemia_res;
   $sStyleHidden_glicemia_res = '';
   if (isset($this->nmgp_cmp_hidden['glicemia_res']) && $this->nmgp_cmp_hidden['glicemia_res'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['glicemia_res']);
       $sStyleHidden_glicemia_res = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_glicemia_res = 'display: none;';
   $sStyleReadInp_glicemia_res = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['glicemia_res']) && $this->nmgp_cmp_readonly['glicemia_res'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['glicemia_res']);
       $sStyleReadLab_glicemia_res = '';
       $sStyleReadInp_glicemia_res = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['glicemia_res']) && $this->nmgp_cmp_hidden['glicemia_res'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="glicemia_res" value="<?php echo $this->form_encode_input($glicemia_res) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_glicemia_res_line" id="hidden_field_data_glicemia_res" style="<?php echo $sStyleHidden_glicemia_res; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_glicemia_res_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_glicemia_res_label"><span id="id_label_glicemia_res"><?php echo $this->nm_new_label['glicemia_res']; ?></span></span><br>
<?php
$glicemia_res_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($glicemia_res));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["glicemia_res"]) &&  $this->nmgp_cmp_readonly["glicemia_res"] == "on") { 

 ?>
<input type="hidden" name="glicemia_res" value="<?php echo $this->form_encode_input($glicemia_res) . "\">" . $glicemia_res_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_glicemia_res" class="sc-ui-readonly-glicemia_res css_glicemia_res_line" style="<?php echo $sStyleReadLab_glicemia_res; ?>"><?php echo $glicemia_res_val; ?></span><span id="id_read_off_glicemia_res" class="css_read_off_glicemia_res" style="white-space: nowrap;<?php echo $sStyleReadInp_glicemia_res; ?>">
 <textarea  class="sc-js-input scFormObjectOdd css_glicemia_res_obj" style="white-space: pre-wrap;" name="glicemia_res" id="id_sc_field_glicemia_res" rows="1" cols="25"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $glicemia_res; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_glicemia_res_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_glicemia_res_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['glicemia_obs']))
    {
        $this->nm_new_label['glicemia_obs'] = "Observaciones";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $glicemia_obs = $this->glicemia_obs;
   $sStyleHidden_glicemia_obs = '';
   if (isset($this->nmgp_cmp_hidden['glicemia_obs']) && $this->nmgp_cmp_hidden['glicemia_obs'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['glicemia_obs']);
       $sStyleHidden_glicemia_obs = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_glicemia_obs = 'display: none;';
   $sStyleReadInp_glicemia_obs = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['glicemia_obs']) && $this->nmgp_cmp_readonly['glicemia_obs'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['glicemia_obs']);
       $sStyleReadLab_glicemia_obs = '';
       $sStyleReadInp_glicemia_obs = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['glicemia_obs']) && $this->nmgp_cmp_hidden['glicemia_obs'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="glicemia_obs" value="<?php echo $this->form_encode_input($glicemia_obs) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_glicemia_obs_line" id="hidden_field_data_glicemia_obs" style="<?php echo $sStyleHidden_glicemia_obs; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_glicemia_obs_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_glicemia_obs_label"><span id="id_label_glicemia_obs"><?php echo $this->nm_new_label['glicemia_obs']; ?></span></span><br>
<?php
$glicemia_obs_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($glicemia_obs));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["glicemia_obs"]) &&  $this->nmgp_cmp_readonly["glicemia_obs"] == "on") { 

 ?>
<input type="hidden" name="glicemia_obs" value="<?php echo $this->form_encode_input($glicemia_obs) . "\">" . $glicemia_obs_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_glicemia_obs" class="sc-ui-readonly-glicemia_obs css_glicemia_obs_line" style="<?php echo $sStyleReadLab_glicemia_obs; ?>"><?php echo $glicemia_obs_val; ?></span><span id="id_read_off_glicemia_obs" class="css_read_off_glicemia_obs" style="white-space: nowrap;<?php echo $sStyleReadInp_glicemia_obs; ?>">
 <textarea  class="sc-js-input scFormObjectOdd css_glicemia_obs_obj" style="white-space: pre-wrap;" name="glicemia_obs" id="id_sc_field_glicemia_obs" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $glicemia_obs; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_glicemia_obs_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_glicemia_obs_text"></span></td></tr></table></td></tr></table> </TD>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['run_iframe'] != "R")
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['run_iframe'] != "R")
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
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['run_iframe'] != "F") { if ('parcial' == $this->form_paginacao) {?><script>summary_atualiza(<?php echo ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['reg_start'] + 1). ", " . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['reg_qtd'] . ", " . ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['total'] + 1)?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['run_iframe'] != "F") { if ('total' == $this->form_paginacao) {?><script>summary_atualiza(1, <?php echo $this->sc_max_reg . ", " . $this->sc_max_reg?>);</script><?php }} ?>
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
  $nm_sc_blocos_da_pag = array(0,1,2);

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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("gs_form_lab_paraclinicos_mob");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("gs_form_lab_paraclinicos_mob");
 parent.scAjaxDetailHeight("gs_form_lab_paraclinicos_mob", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("gs_form_lab_paraclinicos_mob", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("gs_form_lab_paraclinicos_mob", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['sc_modal'])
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
			document.F6.action='<?php echo $nm_url_saida; ?>'; document.F6.submit(); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-2").length && $("#sc_b_sai_t.sc-unique-btn-2").is(":visible")) {
			document.F6.action='<?php echo $nm_url_saida; ?>'; document.F6.submit(); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-3").length && $("#sc_b_sai_t.sc-unique-btn-3").is(":visible")) {
			document.F6.action='<?php echo $nm_url_saida; ?>'; document.F6.submit(); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-16").length && $("#sc_b_sai_t.sc-unique-btn-16").is(":visible")) {
			document.F5.action='<?php echo $nm_url_saida; ?>'; document.F5.submit();
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-17").length && $("#sc_b_sai_t.sc-unique-btn-17").is(":visible")) {
			document.F5.action='<?php echo $nm_url_saida; ?>'; document.F5.submit();
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-18").length && $("#sc_b_sai_t.sc-unique-btn-18").is(":visible")) {
			document.F6.action='<?php echo $nm_url_saida; ?>'; document.F6.submit(); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-19").length && $("#sc_b_sai_t.sc-unique-btn-19").is(":visible")) {
			document.F6.action='<?php echo $nm_url_saida; ?>'; document.F6.submit(); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-20").length && $("#sc_b_sai_t.sc-unique-btn-20").is(":visible")) {
			document.F6.action='<?php echo $nm_url_saida; ?>'; document.F6.submit(); return false;
			 return;
		}
	}
	function scBtnFn_sys_format_alt() {
		if ($("#sc_b_upd_b.sc-unique-btn-4").length && $("#sc_b_upd_b.sc-unique-btn-4").is(":visible")) {
			nm_atualiza ('alterar');
			 return;
		}
		if ($("#sc_b_upd_t.sc-unique-btn-12").length && $("#sc_b_upd_t.sc-unique-btn-12").is(":visible")) {
			nm_atualiza ('alterar');
			 return;
		}
	}
	function scBtnFn_sys_format_ini() {
		if ($("#sc_b_ini_b.sc-unique-btn-5").length && $("#sc_b_ini_b.sc-unique-btn-5").is(":visible")) {
			nm_move ('inicio');
			 return;
		}
		if ($("#sc_b_ini_b.sc-unique-btn-21").length && $("#sc_b_ini_b.sc-unique-btn-21").is(":visible")) {
			nm_move ('inicio');
			 return;
		}
	}
	function scBtnFn_sys_format_ret() {
		if ($("#sc_b_ret_b.sc-unique-btn-6").length && $("#sc_b_ret_b.sc-unique-btn-6").is(":visible")) {
			nm_move ('retorna');
			 return;
		}
		if ($("#sc_b_ret_b.sc-unique-btn-22").length && $("#sc_b_ret_b.sc-unique-btn-22").is(":visible")) {
			nm_move ('retorna');
			 return;
		}
	}
	function scBtnFn_sys_format_ava() {
		if ($("#sc_b_avc_b.sc-unique-btn-7").length && $("#sc_b_avc_b.sc-unique-btn-7").is(":visible")) {
			nm_move ('avanca');
			 return;
		}
		if ($("#sc_b_avc_b.sc-unique-btn-23").length && $("#sc_b_avc_b.sc-unique-btn-23").is(":visible")) {
			nm_move ('avanca');
			 return;
		}
	}
	function scBtnFn_sys_format_fim() {
		if ($("#sc_b_fim_b.sc-unique-btn-8").length && $("#sc_b_fim_b.sc-unique-btn-8").is(":visible")) {
			nm_move ('final');
			 return;
		}
		if ($("#sc_b_fim_b.sc-unique-btn-24").length && $("#sc_b_fim_b.sc-unique-btn-24").is(":visible")) {
			nm_move ('final');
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
$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_lab_paraclinicos_mob']['buttonStatus'] = $this->nmgp_botoes;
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
