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
<?php
$miniCalendarFA = $this->jqueryFAFile('calendar');
if ('' != $miniCalendarFA) {
?>
<style type="text/css">
.css_read_off_gine_fur button {
	background-color: transparent;
	border: 0;
	padding: 0
}
.css_read_off_obs_upn button {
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes']['embutida_pdf']))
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
<?php
   include_once("../_lib/css/" . $this->Ini->str_schema_all . "_tab.php");
 }
?>
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>form_antecedentes/form_antecedentes_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("form_antecedentes_sajax_js.php");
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
<?php

include_once('form_antecedentes_jquery.php');

?>

 var Dyn_Ini  = true;
 $(function() {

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
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes']['recarga'];
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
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
 include_once("form_antecedentes_js0.php");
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
               action="./" 
               target="_self">
<input type="hidden" name="nmgp_url_saida" value="">
<?php
if ('novo' == $this->nmgp_opcao || 'incluir' == $this->nmgp_opcao)
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes']['insert_validation'] = md5(time() . rand(1, 99999));
?>
<input type="hidden" name="nmgp_ins_valid" value="<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes']['insert_validation']; ?>">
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
$_SESSION['scriptcase']['error_span_title']['form_antecedentes'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['form_antecedentes'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
       echo "<div id=\"sc-ui-empty-form\" class=\"scFormPageText\" style=\"padding: 10px; text-align: center; font-weight: bold" . ($this->nmgp_form_empty ? '' : '; display: none') . "\">";
       echo $this->Ini->Nm_lang['lang_errm_empt'];
       echo "</div>";
  if ($this->nmgp_form_empty)
  {
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes']['empty_filter'] = true;
       }
  }
?>
<script type="text/javascript">
var pag_ativa = "form_antecedentes_form0";
</script>
<ul class="scTabLine sc-ui-page-tab-line">
<?php
    $this->tabCssClass = array(
        'form_antecedentes_form0' => array(
            'title' => "MEDICOS",
            'class' => empty($nmgp_num_form) || $nmgp_num_form == "form_antecedentes_form0" ? "scTabActive" : "scTabInactive",
        ),
        'form_antecedentes_form1' => array(
            'title' => "MEDICAMENTOS",
            'class' => $nmgp_num_form == "form_antecedentes_form1" ? "scTabActive" : "scTabInactive",
        ),
        'form_antecedentes_form2' => array(
            'title' => "ALERGIAS",
            'class' => $nmgp_num_form == "form_antecedentes_form2" ? "scTabActive" : "scTabInactive",
        ),
        'form_antecedentes_form3' => array(
            'title' => "QUIRURGICOS",
            'class' => $nmgp_num_form == "form_antecedentes_form3" ? "scTabActive" : "scTabInactive",
        ),
        'form_antecedentes_form4' => array(
            'title' => "TRAUMATICOS",
            'class' => $nmgp_num_form == "form_antecedentes_form4" ? "scTabActive" : "scTabInactive",
        ),
        'form_antecedentes_form5' => array(
            'title' => "GINECOLOGICOS",
            'class' => $nmgp_num_form == "form_antecedentes_form5" ? "scTabActive" : "scTabInactive",
        ),
        'form_antecedentes_form6' => array(
            'title' => "OBSTETRICOS",
            'class' => $nmgp_num_form == "form_antecedentes_form6" ? "scTabActive" : "scTabInactive",
        ),
        'form_antecedentes_form7' => array(
            'title' => "OTROS",
            'class' => $nmgp_num_form == "form_antecedentes_form7" ? "scTabActive" : "scTabInactive",
        ),
        'form_antecedentes_form8' => array(
            'title' => "PULMONAR",
            'class' => $nmgp_num_form == "form_antecedentes_form8" ? "scTabActive" : "scTabInactive",
        ),
        'form_antecedentes_form9' => array(
            'title' => "GASTRO",
            'class' => $nmgp_num_form == "form_antecedentes_form9" ? "scTabActive" : "scTabInactive",
        ),
        'form_antecedentes_form10' => array(
            'title' => "ENDOCRINO",
            'class' => $nmgp_num_form == "form_antecedentes_form10" ? "scTabActive" : "scTabInactive",
        ),
        'form_antecedentes_form11' => array(
            'title' => "HEMATOLOGICO",
            'class' => $nmgp_num_form == "form_antecedentes_form11" ? "scTabActive" : "scTabInactive",
        ),
        'form_antecedentes_form12' => array(
            'title' => "CARDIOVASCULAR",
            'class' => $nmgp_num_form == "form_antecedentes_form12" ? "scTabActive" : "scTabInactive",
        ),
        'form_antecedentes_form13' => array(
            'title' => "RENAL",
            'class' => $nmgp_num_form == "form_antecedentes_form13" ? "scTabActive" : "scTabInactive",
        ),
        'form_antecedentes_form14' => array(
            'title' => "INFECCIONES",
            'class' => $nmgp_num_form == "form_antecedentes_form14" ? "scTabActive" : "scTabInactive",
        ),
        'form_antecedentes_form15' => array(
            'title' => "NEUROLOGICO",
            'class' => $nmgp_num_form == "form_antecedentes_form15" ? "scTabActive" : "scTabInactive",
        ),
        'form_antecedentes_form16' => array(
            'title' => "DIF. ANESTESICAS",
            'class' => $nmgp_num_form == "form_antecedentes_form16" ? "scTabActive" : "scTabInactive",
        ),
        'form_antecedentes_form17' => array(
            'title' => "USO DE DROGAS",
            'class' => $nmgp_num_form == "form_antecedentes_form17" ? "scTabActive" : "scTabInactive",
        ),
        'form_antecedentes_form18' => array(
            'title' => "OPTOMETRIA",
            'class' => $nmgp_num_form == "form_antecedentes_form18" ? "scTabActive" : "scTabInactive",
        ),
    );
        if (!empty($this->Ini->nm_hidden_pages)) {
                foreach ($this->Ini->nm_hidden_pages as $pageName => $pageStatus) {
                        if ('MEDICOS' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_antecedentes_form0']['class'] = 'scTabInactive';
                        }
                        if ('MEDICAMENTOS' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_antecedentes_form1']['class'] = 'scTabInactive';
                        }
                        if ('ALERGIAS' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_antecedentes_form2']['class'] = 'scTabInactive';
                        }
                        if ('QUIRURGICOS' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_antecedentes_form3']['class'] = 'scTabInactive';
                        }
                        if ('TRAUMATICOS' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_antecedentes_form4']['class'] = 'scTabInactive';
                        }
                        if ('GINECOLOGICOS' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_antecedentes_form5']['class'] = 'scTabInactive';
                        }
                        if ('OBSTETRICOS' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_antecedentes_form6']['class'] = 'scTabInactive';
                        }
                        if ('OTROS' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_antecedentes_form7']['class'] = 'scTabInactive';
                        }
                        if ('PULMONAR' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_antecedentes_form8']['class'] = 'scTabInactive';
                        }
                        if ('GASTRO' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_antecedentes_form9']['class'] = 'scTabInactive';
                        }
                        if ('ENDOCRINO' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_antecedentes_form10']['class'] = 'scTabInactive';
                        }
                        if ('HEMATOLOGICO' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_antecedentes_form11']['class'] = 'scTabInactive';
                        }
                        if ('CARDIOVASCULAR' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_antecedentes_form12']['class'] = 'scTabInactive';
                        }
                        if ('RENAL' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_antecedentes_form13']['class'] = 'scTabInactive';
                        }
                        if ('INFECCIONES' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_antecedentes_form14']['class'] = 'scTabInactive';
                        }
                        if ('NEUROLOGICO' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_antecedentes_form15']['class'] = 'scTabInactive';
                        }
                        if ('DIF. ANESTESICAS' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_antecedentes_form16']['class'] = 'scTabInactive';
                        }
                        if ('USO DE DROGAS' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_antecedentes_form17']['class'] = 'scTabInactive';
                        }
                        if ('OPTOMETRIA' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_antecedentes_form18']['class'] = 'scTabInactive';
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
    $css_celula = $this->tabCssClass["form_antecedentes_form0"]['class'];
?>
   <li id="id_form_antecedentes_form0" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_antecedentes_form0')">
     MEDICOS
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_antecedentes_form1"]['class'];
?>
   <li id="id_form_antecedentes_form1" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_antecedentes_form1')">
     MEDICAMENTOS
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_antecedentes_form2"]['class'];
?>
   <li id="id_form_antecedentes_form2" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_antecedentes_form2')">
     ALERGIAS
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_antecedentes_form3"]['class'];
?>
   <li id="id_form_antecedentes_form3" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_antecedentes_form3')">
     QUIRURGICOS
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_antecedentes_form4"]['class'];
?>
   <li id="id_form_antecedentes_form4" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_antecedentes_form4')">
     TRAUMATICOS
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_antecedentes_form5"]['class'];
?>
   <li id="id_form_antecedentes_form5" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_antecedentes_form5')">
     GINECOLOGICOS
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_antecedentes_form6"]['class'];
?>
   <li id="id_form_antecedentes_form6" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_antecedentes_form6')">
     OBSTETRICOS
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_antecedentes_form7"]['class'];
?>
   <li id="id_form_antecedentes_form7" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_antecedentes_form7')">
     OTROS
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_antecedentes_form8"]['class'];
?>
   <li id="id_form_antecedentes_form8" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_antecedentes_form8')">
     PULMONAR
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_antecedentes_form9"]['class'];
?>
   <li id="id_form_antecedentes_form9" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_antecedentes_form9')">
     GASTRO
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_antecedentes_form10"]['class'];
?>
   <li id="id_form_antecedentes_form10" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_antecedentes_form10')">
     ENDOCRINO
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_antecedentes_form11"]['class'];
?>
   <li id="id_form_antecedentes_form11" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_antecedentes_form11')">
     HEMATOLOGICO
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_antecedentes_form12"]['class'];
?>
   <li id="id_form_antecedentes_form12" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_antecedentes_form12')">
     CARDIOVASCULAR
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_antecedentes_form13"]['class'];
?>
   <li id="id_form_antecedentes_form13" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_antecedentes_form13')">
     RENAL
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_antecedentes_form14"]['class'];
?>
   <li id="id_form_antecedentes_form14" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_antecedentes_form14')">
     INFECCIONES
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_antecedentes_form15"]['class'];
?>
   <li id="id_form_antecedentes_form15" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_antecedentes_form15')">
     NEUROLOGICO
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_antecedentes_form16"]['class'];
?>
   <li id="id_form_antecedentes_form16" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_antecedentes_form16')">
     DIF. ANESTESICAS
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_antecedentes_form17"]['class'];
?>
   <li id="id_form_antecedentes_form17" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_antecedentes_form17')">
     USO DE DROGAS
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_antecedentes_form18"]['class'];
?>
   <li id="id_form_antecedentes_form18" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_antecedentes_form18')">
     OPTOMETRIA
    </a>
   </li>
</ul>
<div style='clear:both'></div>
</td></tr> 
<tr><td style="padding: 0px">
<div id="form_antecedentes_form0" style='display: none; width: 1px; height: 0px; overflow: scroll'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_0"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_0" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="2" height="12" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">ENFERMEDADES</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['medicos_enfpropias']))
    {
        $this->nm_new_label['medicos_enfpropias'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $medicos_enfpropias = $this->medicos_enfpropias;
   $sStyleHidden_medicos_enfpropias = '';
   if (isset($this->nmgp_cmp_hidden['medicos_enfpropias']) && $this->nmgp_cmp_hidden['medicos_enfpropias'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['medicos_enfpropias']);
       $sStyleHidden_medicos_enfpropias = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_medicos_enfpropias = 'display: none;';
   $sStyleReadInp_medicos_enfpropias = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['medicos_enfpropias']) && $this->nmgp_cmp_readonly['medicos_enfpropias'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['medicos_enfpropias']);
       $sStyleReadLab_medicos_enfpropias = '';
       $sStyleReadInp_medicos_enfpropias = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['medicos_enfpropias']) && $this->nmgp_cmp_hidden['medicos_enfpropias'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="medicos_enfpropias" value="<?php echo $this->form_encode_input($medicos_enfpropias) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_medicos_enfpropias_line" id="hidden_field_data_medicos_enfpropias" style="<?php echo $sStyleHidden_medicos_enfpropias; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_medicos_enfpropias_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_medicos_enfpropias_label" style=""><span id="id_label_medicos_enfpropias"><?php echo $this->nm_new_label['medicos_enfpropias']; ?></span></span><br>
<?php
$medicos_enfpropias_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($medicos_enfpropias));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["medicos_enfpropias"]) &&  $this->nmgp_cmp_readonly["medicos_enfpropias"] == "on") { 

 ?>
<input type="hidden" name="medicos_enfpropias" value="<?php echo $this->form_encode_input($medicos_enfpropias) . "\">" . $medicos_enfpropias_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_medicos_enfpropias" class="sc-ui-readonly-medicos_enfpropias css_medicos_enfpropias_line" style="<?php echo $sStyleReadLab_medicos_enfpropias; ?>"><?php echo $this->form_format_readonly("medicos_enfpropias", $this->form_encode_input($medicos_enfpropias_val)); ?></span><span id="id_read_off_medicos_enfpropias" class="css_read_off_medicos_enfpropias<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_medicos_enfpropias; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_medicos_enfpropias_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="medicos_enfpropias" id="id_sc_field_medicos_enfpropias" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $medicos_enfpropias; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_medicos_enfpropias_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_medicos_enfpropias_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['hist_enfpropias']))
    {
        $this->nm_new_label['hist_enfpropias'] = "Antecedentes";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $hist_enfpropias = $this->hist_enfpropias;
   $sStyleHidden_hist_enfpropias = '';
   if (isset($this->nmgp_cmp_hidden['hist_enfpropias']) && $this->nmgp_cmp_hidden['hist_enfpropias'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['hist_enfpropias']);
       $sStyleHidden_hist_enfpropias = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_hist_enfpropias = 'display: none;';
   $sStyleReadInp_hist_enfpropias = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['hist_enfpropias']) && $this->nmgp_cmp_readonly['hist_enfpropias'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['hist_enfpropias']);
       $sStyleReadLab_hist_enfpropias = '';
       $sStyleReadInp_hist_enfpropias = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['hist_enfpropias']) && $this->nmgp_cmp_hidden['hist_enfpropias'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="hist_enfpropias" value="<?php echo $this->form_encode_input($hist_enfpropias) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_hist_enfpropias_line" id="hidden_field_data_hist_enfpropias" style="<?php echo $sStyleHidden_hist_enfpropias; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_hist_enfpropias_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_hist_enfpropias_label" style=""><span id="id_label_hist_enfpropias"><?php echo $this->nm_new_label['hist_enfpropias']; ?></span></span><br><input type="hidden" name="hist_enfpropias" value="<?php echo $this->form_encode_input($hist_enfpropias); ?>"><span id="id_ajax_label_hist_enfpropias"><?php echo nl2br($hist_enfpropias); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_hist_enfpropias_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_hist_enfpropias_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_medicos_enfpropias_dumb = ('' == $sStyleHidden_medicos_enfpropias) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_medicos_enfpropias_dumb" style="<?php echo $sStyleHidden_medicos_enfpropias_dumb; ?>"></TD>
<?php $sStyleHidden_hist_enfpropias_dumb = ('' == $sStyleHidden_hist_enfpropias) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_hist_enfpropias_dumb" style="<?php echo $sStyleHidden_hist_enfpropias_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_1"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_1"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_1" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="2" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">ENFERMEDADES FAMILIARES</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['medicos_enffamiliares']))
    {
        $this->nm_new_label['medicos_enffamiliares'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $medicos_enffamiliares = $this->medicos_enffamiliares;
   $sStyleHidden_medicos_enffamiliares = '';
   if (isset($this->nmgp_cmp_hidden['medicos_enffamiliares']) && $this->nmgp_cmp_hidden['medicos_enffamiliares'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['medicos_enffamiliares']);
       $sStyleHidden_medicos_enffamiliares = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_medicos_enffamiliares = 'display: none;';
   $sStyleReadInp_medicos_enffamiliares = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['medicos_enffamiliares']) && $this->nmgp_cmp_readonly['medicos_enffamiliares'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['medicos_enffamiliares']);
       $sStyleReadLab_medicos_enffamiliares = '';
       $sStyleReadInp_medicos_enffamiliares = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['medicos_enffamiliares']) && $this->nmgp_cmp_hidden['medicos_enffamiliares'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="medicos_enffamiliares" value="<?php echo $this->form_encode_input($medicos_enffamiliares) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_medicos_enffamiliares_line" id="hidden_field_data_medicos_enffamiliares" style="<?php echo $sStyleHidden_medicos_enffamiliares; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_medicos_enffamiliares_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_medicos_enffamiliares_label" style=""><span id="id_label_medicos_enffamiliares"><?php echo $this->nm_new_label['medicos_enffamiliares']; ?></span></span><br>
<?php
$medicos_enffamiliares_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($medicos_enffamiliares));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["medicos_enffamiliares"]) &&  $this->nmgp_cmp_readonly["medicos_enffamiliares"] == "on") { 

 ?>
<input type="hidden" name="medicos_enffamiliares" value="<?php echo $this->form_encode_input($medicos_enffamiliares) . "\">" . $medicos_enffamiliares_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_medicos_enffamiliares" class="sc-ui-readonly-medicos_enffamiliares css_medicos_enffamiliares_line" style="<?php echo $sStyleReadLab_medicos_enffamiliares; ?>"><?php echo $this->form_format_readonly("medicos_enffamiliares", $this->form_encode_input($medicos_enffamiliares_val)); ?></span><span id="id_read_off_medicos_enffamiliares" class="css_read_off_medicos_enffamiliares<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_medicos_enffamiliares; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_medicos_enffamiliares_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="medicos_enffamiliares" id="id_sc_field_medicos_enffamiliares" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $medicos_enffamiliares; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_medicos_enffamiliares_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_medicos_enffamiliares_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['hist_enffamiliares']))
    {
        $this->nm_new_label['hist_enffamiliares'] = "Antecedentes";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $hist_enffamiliares = $this->hist_enffamiliares;
   $sStyleHidden_hist_enffamiliares = '';
   if (isset($this->nmgp_cmp_hidden['hist_enffamiliares']) && $this->nmgp_cmp_hidden['hist_enffamiliares'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['hist_enffamiliares']);
       $sStyleHidden_hist_enffamiliares = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_hist_enffamiliares = 'display: none;';
   $sStyleReadInp_hist_enffamiliares = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['hist_enffamiliares']) && $this->nmgp_cmp_readonly['hist_enffamiliares'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['hist_enffamiliares']);
       $sStyleReadLab_hist_enffamiliares = '';
       $sStyleReadInp_hist_enffamiliares = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['hist_enffamiliares']) && $this->nmgp_cmp_hidden['hist_enffamiliares'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="hist_enffamiliares" value="<?php echo $this->form_encode_input($hist_enffamiliares) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_hist_enffamiliares_line" id="hidden_field_data_hist_enffamiliares" style="<?php echo $sStyleHidden_hist_enffamiliares; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_hist_enffamiliares_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_hist_enffamiliares_label" style=""><span id="id_label_hist_enffamiliares"><?php echo $this->nm_new_label['hist_enffamiliares']; ?></span></span><br><input type="hidden" name="hist_enffamiliares" value="<?php echo $this->form_encode_input($hist_enffamiliares); ?>"><span id="id_ajax_label_hist_enffamiliares"><?php echo nl2br($hist_enffamiliares); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_hist_enffamiliares_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_hist_enffamiliares_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_medicos_enffamiliares_dumb = ('' == $sStyleHidden_medicos_enffamiliares) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_medicos_enffamiliares_dumb" style="<?php echo $sStyleHidden_medicos_enffamiliares_dumb; ?>"></TD>
<?php $sStyleHidden_hist_enffamiliares_dumb = ('' == $sStyleHidden_hist_enffamiliares) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_hist_enffamiliares_dumb" style="<?php echo $sStyleHidden_hist_enffamiliares_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_2"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_2"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_2" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="2" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">ANTECEDENTES OCUPACIONALES</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['medicos_ocupacionales']))
    {
        $this->nm_new_label['medicos_ocupacionales'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $medicos_ocupacionales = $this->medicos_ocupacionales;
   $sStyleHidden_medicos_ocupacionales = '';
   if (isset($this->nmgp_cmp_hidden['medicos_ocupacionales']) && $this->nmgp_cmp_hidden['medicos_ocupacionales'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['medicos_ocupacionales']);
       $sStyleHidden_medicos_ocupacionales = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_medicos_ocupacionales = 'display: none;';
   $sStyleReadInp_medicos_ocupacionales = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['medicos_ocupacionales']) && $this->nmgp_cmp_readonly['medicos_ocupacionales'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['medicos_ocupacionales']);
       $sStyleReadLab_medicos_ocupacionales = '';
       $sStyleReadInp_medicos_ocupacionales = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['medicos_ocupacionales']) && $this->nmgp_cmp_hidden['medicos_ocupacionales'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="medicos_ocupacionales" value="<?php echo $this->form_encode_input($medicos_ocupacionales) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_medicos_ocupacionales_line" id="hidden_field_data_medicos_ocupacionales" style="<?php echo $sStyleHidden_medicos_ocupacionales; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_medicos_ocupacionales_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_medicos_ocupacionales_label" style=""><span id="id_label_medicos_ocupacionales"><?php echo $this->nm_new_label['medicos_ocupacionales']; ?></span></span><br>
<?php
$medicos_ocupacionales_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($medicos_ocupacionales));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["medicos_ocupacionales"]) &&  $this->nmgp_cmp_readonly["medicos_ocupacionales"] == "on") { 

 ?>
<input type="hidden" name="medicos_ocupacionales" value="<?php echo $this->form_encode_input($medicos_ocupacionales) . "\">" . $medicos_ocupacionales_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_medicos_ocupacionales" class="sc-ui-readonly-medicos_ocupacionales css_medicos_ocupacionales_line" style="<?php echo $sStyleReadLab_medicos_ocupacionales; ?>"><?php echo $this->form_format_readonly("medicos_ocupacionales", $this->form_encode_input($medicos_ocupacionales_val)); ?></span><span id="id_read_off_medicos_ocupacionales" class="css_read_off_medicos_ocupacionales<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_medicos_ocupacionales; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_medicos_ocupacionales_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="medicos_ocupacionales" id="id_sc_field_medicos_ocupacionales" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $medicos_ocupacionales; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_medicos_ocupacionales_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_medicos_ocupacionales_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['hist_ocupacional']))
    {
        $this->nm_new_label['hist_ocupacional'] = "Antecedentes";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $hist_ocupacional = $this->hist_ocupacional;
   $sStyleHidden_hist_ocupacional = '';
   if (isset($this->nmgp_cmp_hidden['hist_ocupacional']) && $this->nmgp_cmp_hidden['hist_ocupacional'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['hist_ocupacional']);
       $sStyleHidden_hist_ocupacional = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_hist_ocupacional = 'display: none;';
   $sStyleReadInp_hist_ocupacional = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['hist_ocupacional']) && $this->nmgp_cmp_readonly['hist_ocupacional'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['hist_ocupacional']);
       $sStyleReadLab_hist_ocupacional = '';
       $sStyleReadInp_hist_ocupacional = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['hist_ocupacional']) && $this->nmgp_cmp_hidden['hist_ocupacional'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="hist_ocupacional" value="<?php echo $this->form_encode_input($hist_ocupacional) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_hist_ocupacional_line" id="hidden_field_data_hist_ocupacional" style="<?php echo $sStyleHidden_hist_ocupacional; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_hist_ocupacional_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_hist_ocupacional_label" style=""><span id="id_label_hist_ocupacional"><?php echo $this->nm_new_label['hist_ocupacional']; ?></span></span><br><input type="hidden" name="hist_ocupacional" value="<?php echo $this->form_encode_input($hist_ocupacional); ?>"><span id="id_ajax_label_hist_ocupacional"><?php echo nl2br($hist_ocupacional); ?></span>

<?php
$hist_ocupacional_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($hist_ocupacional));

?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_hist_ocupacional_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_hist_ocupacional_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_medicos_ocupacionales_dumb = ('' == $sStyleHidden_medicos_ocupacionales) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_medicos_ocupacionales_dumb" style="<?php echo $sStyleHidden_medicos_ocupacionales_dumb; ?>"></TD>
<?php $sStyleHidden_hist_ocupacional_dumb = ('' == $sStyleHidden_hist_ocupacional) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_hist_ocupacional_dumb" style="<?php echo $sStyleHidden_hist_ocupacional_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_3"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_3"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_3" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="2" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">ENFERMEDADES PSIQUIATRICAS</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['medicos_psiquiatricos']))
    {
        $this->nm_new_label['medicos_psiquiatricos'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $medicos_psiquiatricos = $this->medicos_psiquiatricos;
   $sStyleHidden_medicos_psiquiatricos = '';
   if (isset($this->nmgp_cmp_hidden['medicos_psiquiatricos']) && $this->nmgp_cmp_hidden['medicos_psiquiatricos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['medicos_psiquiatricos']);
       $sStyleHidden_medicos_psiquiatricos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_medicos_psiquiatricos = 'display: none;';
   $sStyleReadInp_medicos_psiquiatricos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['medicos_psiquiatricos']) && $this->nmgp_cmp_readonly['medicos_psiquiatricos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['medicos_psiquiatricos']);
       $sStyleReadLab_medicos_psiquiatricos = '';
       $sStyleReadInp_medicos_psiquiatricos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['medicos_psiquiatricos']) && $this->nmgp_cmp_hidden['medicos_psiquiatricos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="medicos_psiquiatricos" value="<?php echo $this->form_encode_input($medicos_psiquiatricos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_medicos_psiquiatricos_line" id="hidden_field_data_medicos_psiquiatricos" style="<?php echo $sStyleHidden_medicos_psiquiatricos; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_medicos_psiquiatricos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_medicos_psiquiatricos_label" style=""><span id="id_label_medicos_psiquiatricos"><?php echo $this->nm_new_label['medicos_psiquiatricos']; ?></span></span><br>
<?php
$medicos_psiquiatricos_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($medicos_psiquiatricos));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["medicos_psiquiatricos"]) &&  $this->nmgp_cmp_readonly["medicos_psiquiatricos"] == "on") { 

 ?>
<input type="hidden" name="medicos_psiquiatricos" value="<?php echo $this->form_encode_input($medicos_psiquiatricos) . "\">" . $medicos_psiquiatricos_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_medicos_psiquiatricos" class="sc-ui-readonly-medicos_psiquiatricos css_medicos_psiquiatricos_line" style="<?php echo $sStyleReadLab_medicos_psiquiatricos; ?>"><?php echo $this->form_format_readonly("medicos_psiquiatricos", $this->form_encode_input($medicos_psiquiatricos_val)); ?></span><span id="id_read_off_medicos_psiquiatricos" class="css_read_off_medicos_psiquiatricos<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_medicos_psiquiatricos; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_medicos_psiquiatricos_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="medicos_psiquiatricos" id="id_sc_field_medicos_psiquiatricos" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $medicos_psiquiatricos; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_medicos_psiquiatricos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_medicos_psiquiatricos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['hist_enfpsiquiatricas']))
    {
        $this->nm_new_label['hist_enfpsiquiatricas'] = "Antecedentes";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $hist_enfpsiquiatricas = $this->hist_enfpsiquiatricas;
   $sStyleHidden_hist_enfpsiquiatricas = '';
   if (isset($this->nmgp_cmp_hidden['hist_enfpsiquiatricas']) && $this->nmgp_cmp_hidden['hist_enfpsiquiatricas'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['hist_enfpsiquiatricas']);
       $sStyleHidden_hist_enfpsiquiatricas = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_hist_enfpsiquiatricas = 'display: none;';
   $sStyleReadInp_hist_enfpsiquiatricas = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['hist_enfpsiquiatricas']) && $this->nmgp_cmp_readonly['hist_enfpsiquiatricas'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['hist_enfpsiquiatricas']);
       $sStyleReadLab_hist_enfpsiquiatricas = '';
       $sStyleReadInp_hist_enfpsiquiatricas = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['hist_enfpsiquiatricas']) && $this->nmgp_cmp_hidden['hist_enfpsiquiatricas'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="hist_enfpsiquiatricas" value="<?php echo $this->form_encode_input($hist_enfpsiquiatricas) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_hist_enfpsiquiatricas_line" id="hidden_field_data_hist_enfpsiquiatricas" style="<?php echo $sStyleHidden_hist_enfpsiquiatricas; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_hist_enfpsiquiatricas_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_hist_enfpsiquiatricas_label" style=""><span id="id_label_hist_enfpsiquiatricas"><?php echo $this->nm_new_label['hist_enfpsiquiatricas']; ?></span></span><br><input type="hidden" name="hist_enfpsiquiatricas" value="<?php echo $this->form_encode_input($hist_enfpsiquiatricas); ?>"><span id="id_ajax_label_hist_enfpsiquiatricas"><?php echo nl2br($hist_enfpsiquiatricas); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_hist_enfpsiquiatricas_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_hist_enfpsiquiatricas_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
