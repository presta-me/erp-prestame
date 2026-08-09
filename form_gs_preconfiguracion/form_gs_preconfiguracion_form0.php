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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmi_title'] . " gs_preconfiguracion"); } else { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmu_title'] . " gs_preconfiguracion"); } ?></TITLE>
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>form_gs_preconfiguracion/form_gs_preconfiguracion_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("form_gs_preconfiguracion_sajax_js.php");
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

include_once('form_gs_preconfiguracion_jquery.php');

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
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['recarga'];
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
?>
<body class="scFormPage" style="<?php echo $remove_margin . $str_iframe_body; ?>">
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
 include_once("form_gs_preconfiguracion_js0.php");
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
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['insert_validation'] = md5(time() . rand(1, 99999));
?>
<input type="hidden" name="nmgp_ins_valid" value="<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['insert_validation']; ?>">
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
<input type="hidden" name="_sc_force_mobile" id="sc-id-mobile-control" value="" />
<?php
$_SESSION['scriptcase']['error_span_title']['form_gs_preconfiguracion'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['form_gs_preconfiguracion'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['dashboard_info']['maximized']))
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
        	<td id="lin1_col1" class="scFormHeaderFont"><span><?php if ($this->nmgp_opcao == "novo") { echo "" . $this->Ini->Nm_lang['lang_othr_frmi_title'] . " gs_preconfiguracion"; } else { echo "" . $this->Ini->Nm_lang['lang_othr_frmu_title'] . " gs_preconfiguracion"; } ?></span></td>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['run_iframe'] != "R")
{
    $NM_btn = false;
?> 
     </td> 
     <td nowrap align="center" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['new'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bnovo", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_new_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-1", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!$this->Embutida_call || $this->sc_evento == "novo" || $this->sc_evento == "insert" || $this->sc_evento == "incluir")) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bincluir", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_ins_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-2", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!$this->Embutida_call || $this->sc_evento == "novo" || $this->sc_evento == "insert" || $this->sc_evento == "incluir")) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on" && $this->nmgp_botoes['cancel'] == "on") && ($this->nm_flag_saida_novo != "S" || $this->nmgp_botoes['exit'] != "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bcancelar", "scBtnFn_sys_format_cnl()", "scBtnFn_sys_format_cnl()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-3", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['update'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "balterar", "scBtnFn_sys_format_alt()", "scBtnFn_sys_format_alt()", "sc_b_upd_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-4", "", "");?>
 
<?php
        $NM_btn = true;
    }
?> 
     </td> 
     <td nowrap align="right" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['empty_filter'] = true;
       }
  }
?>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_0"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_0" class="scFormTable" width="100%" style="height: 100%;"><?php
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['id_preconfig']))
           {
               $this->nmgp_cmp_readonly['id_preconfig'] = 'on';
           }
?>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['id_preconfig']))
    {
        $this->nm_new_label['id_preconfig'] = "Id Preconfig";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $id_preconfig = $this->id_preconfig;
   $sStyleHidden_id_preconfig = '';
   if (isset($this->nmgp_cmp_hidden['id_preconfig']) && $this->nmgp_cmp_hidden['id_preconfig'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['id_preconfig']);
       $sStyleHidden_id_preconfig = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_id_preconfig = 'display: none;';
   $sStyleReadInp_id_preconfig = '';
   if (/*($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir") || */(isset($this->nmgp_cmp_readonly["id_preconfig"]) &&  $this->nmgp_cmp_readonly["id_preconfig"] == "on"))
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['id_preconfig']);
       $sStyleReadLab_id_preconfig = '';
       $sStyleReadInp_id_preconfig = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['id_preconfig']) && $this->nmgp_cmp_hidden['id_preconfig'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="id_preconfig" value="<?php echo $this->form_encode_input($id_preconfig) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php if ((isset($this->Embutida_form) && $this->Embutida_form) || ($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir")) { ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_id_preconfig_label" id="hidden_field_label_id_preconfig" style="<?php echo $sStyleHidden_id_preconfig; ?>"><span id="id_label_id_preconfig"><?php echo $this->nm_new_label['id_preconfig']; ?></span></TD>
    <TD class="scFormDataOdd css_id_preconfig_line" id="hidden_field_data_id_preconfig" style="<?php echo $sStyleHidden_id_preconfig; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_id_preconfig_line" style="vertical-align: top;padding: 0px"><span id="id_read_on_id_preconfig" class="css_id_preconfig_line" style="<?php echo $sStyleReadLab_id_preconfig; ?>"><?php echo $this->form_encode_input($this->id_preconfig); ?></span><span id="id_read_off_id_preconfig" class="css_read_off_id_preconfig" style="<?php echo $sStyleReadInp_id_preconfig; ?>"><input type="hidden" name="id_preconfig" value="<?php echo $this->form_encode_input($id_preconfig) . "\">"?><span id="id_ajax_label_id_preconfig"><?php echo nl2br($id_preconfig); ?></span>
</span></span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_id_preconfig_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_id_preconfig_text"></span></td></tr></table></td></tr></table></TD>
   <?php }
      else
      {
         $sc_hidden_no--;
      }
?>
<?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['usuario']))
    {
        $this->nm_new_label['usuario'] = "Usuario";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $usuario = $this->usuario;
   $sStyleHidden_usuario = '';
   if (isset($this->nmgp_cmp_hidden['usuario']) && $this->nmgp_cmp_hidden['usuario'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['usuario']);
       $sStyleHidden_usuario = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_usuario = 'display: none;';
   $sStyleReadInp_usuario = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['usuario']) && $this->nmgp_cmp_readonly['usuario'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['usuario']);
       $sStyleReadLab_usuario = '';
       $sStyleReadInp_usuario = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['usuario']) && $this->nmgp_cmp_hidden['usuario'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="usuario" value="<?php echo $this->form_encode_input($usuario) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_usuario_label" id="hidden_field_label_usuario" style="<?php echo $sStyleHidden_usuario; ?>"><span id="id_label_usuario"><?php echo $this->nm_new_label['usuario']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['usuario']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['usuario'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></TD>
    <TD class="scFormDataOdd css_usuario_line" id="hidden_field_data_usuario" style="<?php echo $sStyleHidden_usuario; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_usuario_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["usuario"]) &&  $this->nmgp_cmp_readonly["usuario"] == "on") { 

 ?>
<input type="hidden" name="usuario" value="<?php echo $this->form_encode_input($usuario) . "\">" . $usuario . ""; ?>
<?php } else { ?>
<span id="id_read_on_usuario" class="sc-ui-readonly-usuario css_usuario_line" style="<?php echo $sStyleReadLab_usuario; ?>"><?php echo $this->usuario; ?></span><span id="id_read_off_usuario" class="css_read_off_usuario" style="white-space: nowrap;<?php echo $sStyleReadInp_usuario; ?>">
 <input class="sc-js-input scFormObjectOdd css_usuario_obj" style="" id="id_sc_field_usuario" type=text name="usuario" value="<?php echo $this->form_encode_input($usuario) ?>"
 size=11 alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['usuario']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['usuario']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['usuario']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_usuario_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_usuario_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cod_consulta']))
    {
        $this->nm_new_label['cod_consulta'] = "Cod Consulta";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cod_consulta = $this->cod_consulta;
   $sStyleHidden_cod_consulta = '';
   if (isset($this->nmgp_cmp_hidden['cod_consulta']) && $this->nmgp_cmp_hidden['cod_consulta'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cod_consulta']);
       $sStyleHidden_cod_consulta = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cod_consulta = 'display: none;';
   $sStyleReadInp_cod_consulta = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cod_consulta']) && $this->nmgp_cmp_readonly['cod_consulta'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cod_consulta']);
       $sStyleReadLab_cod_consulta = '';
       $sStyleReadInp_cod_consulta = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cod_consulta']) && $this->nmgp_cmp_hidden['cod_consulta'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cod_consulta" value="<?php echo $this->form_encode_input($cod_consulta) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_cod_consulta_label" id="hidden_field_label_cod_consulta" style="<?php echo $sStyleHidden_cod_consulta; ?>"><span id="id_label_cod_consulta"><?php echo $this->nm_new_label['cod_consulta']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['cod_consulta']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['cod_consulta'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></TD>
    <TD class="scFormDataOdd css_cod_consulta_line" id="hidden_field_data_cod_consulta" style="<?php echo $sStyleHidden_cod_consulta; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cod_consulta_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cod_consulta"]) &&  $this->nmgp_cmp_readonly["cod_consulta"] == "on") { 

 ?>
<input type="hidden" name="cod_consulta" value="<?php echo $this->form_encode_input($cod_consulta) . "\">" . $cod_consulta . ""; ?>
<?php } else { ?>
<span id="id_read_on_cod_consulta" class="sc-ui-readonly-cod_consulta css_cod_consulta_line" style="<?php echo $sStyleReadLab_cod_consulta; ?>"><?php echo $this->cod_consulta; ?></span><span id="id_read_off_cod_consulta" class="css_read_off_cod_consulta" style="white-space: nowrap;<?php echo $sStyleReadInp_cod_consulta; ?>">
 <input class="sc-js-input scFormObjectOdd css_cod_consulta_obj" style="" id="id_sc_field_cod_consulta" type=text name="cod_consulta" value="<?php echo $this->form_encode_input($cod_consulta) ?>"
 size=11 alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cod_consulta']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cod_consulta']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cod_consulta']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cod_consulta_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cod_consulta_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['final_consulta']))
    {
        $this->nm_new_label['final_consulta'] = "Final Consulta";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $final_consulta = $this->final_consulta;
   $sStyleHidden_final_consulta = '';
   if (isset($this->nmgp_cmp_hidden['final_consulta']) && $this->nmgp_cmp_hidden['final_consulta'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['final_consulta']);
       $sStyleHidden_final_consulta = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_final_consulta = 'display: none;';
   $sStyleReadInp_final_consulta = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['final_consulta']) && $this->nmgp_cmp_readonly['final_consulta'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['final_consulta']);
       $sStyleReadLab_final_consulta = '';
       $sStyleReadInp_final_consulta = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['final_consulta']) && $this->nmgp_cmp_hidden['final_consulta'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="final_consulta" value="<?php echo $this->form_encode_input($final_consulta) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_final_consulta_label" id="hidden_field_label_final_consulta" style="<?php echo $sStyleHidden_final_consulta; ?>"><span id="id_label_final_consulta"><?php echo $this->nm_new_label['final_consulta']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['final_consulta']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['final_consulta'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></TD>
    <TD class="scFormDataOdd css_final_consulta_line" id="hidden_field_data_final_consulta" style="<?php echo $sStyleHidden_final_consulta; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_final_consulta_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["final_consulta"]) &&  $this->nmgp_cmp_readonly["final_consulta"] == "on") { 

 ?>
<input type="hidden" name="final_consulta" value="<?php echo $this->form_encode_input($final_consulta) . "\">" . $final_consulta . ""; ?>
<?php } else { ?>
<span id="id_read_on_final_consulta" class="sc-ui-readonly-final_consulta css_final_consulta_line" style="<?php echo $sStyleReadLab_final_consulta; ?>"><?php echo $this->final_consulta; ?></span><span id="id_read_off_final_consulta" class="css_read_off_final_consulta" style="white-space: nowrap;<?php echo $sStyleReadInp_final_consulta; ?>">
 <input class="sc-js-input scFormObjectOdd css_final_consulta_obj" style="" id="id_sc_field_final_consulta" type=text name="final_consulta" value="<?php echo $this->form_encode_input($final_consulta) ?>"
 size=11 alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['final_consulta']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['final_consulta']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['final_consulta']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_final_consulta_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_final_consulta_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['causa_ext']))
    {
        $this->nm_new_label['causa_ext'] = "Causa Ext";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $causa_ext = $this->causa_ext;
   $sStyleHidden_causa_ext = '';
   if (isset($this->nmgp_cmp_hidden['causa_ext']) && $this->nmgp_cmp_hidden['causa_ext'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['causa_ext']);
       $sStyleHidden_causa_ext = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_causa_ext = 'display: none;';
   $sStyleReadInp_causa_ext = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['causa_ext']) && $this->nmgp_cmp_readonly['causa_ext'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['causa_ext']);
       $sStyleReadLab_causa_ext = '';
       $sStyleReadInp_causa_ext = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['causa_ext']) && $this->nmgp_cmp_hidden['causa_ext'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="causa_ext" value="<?php echo $this->form_encode_input($causa_ext) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_causa_ext_label" id="hidden_field_label_causa_ext" style="<?php echo $sStyleHidden_causa_ext; ?>"><span id="id_label_causa_ext"><?php echo $this->nm_new_label['causa_ext']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['causa_ext']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['causa_ext'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></TD>
    <TD class="scFormDataOdd css_causa_ext_line" id="hidden_field_data_causa_ext" style="<?php echo $sStyleHidden_causa_ext; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_causa_ext_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["causa_ext"]) &&  $this->nmgp_cmp_readonly["causa_ext"] == "on") { 

 ?>
<input type="hidden" name="causa_ext" value="<?php echo $this->form_encode_input($causa_ext) . "\">" . $causa_ext . ""; ?>
<?php } else { ?>
<span id="id_read_on_causa_ext" class="sc-ui-readonly-causa_ext css_causa_ext_line" style="<?php echo $sStyleReadLab_causa_ext; ?>"><?php echo $this->causa_ext; ?></span><span id="id_read_off_causa_ext" class="css_read_off_causa_ext" style="white-space: nowrap;<?php echo $sStyleReadInp_causa_ext; ?>">
 <input class="sc-js-input scFormObjectOdd css_causa_ext_obj" style="" id="id_sc_field_causa_ext" type=text name="causa_ext" value="<?php echo $this->form_encode_input($causa_ext) ?>"
 size=11 alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['causa_ext']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['causa_ext']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['causa_ext']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_causa_ext_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_causa_ext_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['depto_consulta']))
   {
       $this->nm_new_label['depto_consulta'] = "Departamento por defecto de la consulta";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $depto_consulta = $this->depto_consulta;
   $sStyleHidden_depto_consulta = '';
   if (isset($this->nmgp_cmp_hidden['depto_consulta']) && $this->nmgp_cmp_hidden['depto_consulta'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['depto_consulta']);
       $sStyleHidden_depto_consulta = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_depto_consulta = 'display: none;';
   $sStyleReadInp_depto_consulta = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['depto_consulta']) && $this->nmgp_cmp_readonly['depto_consulta'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['depto_consulta']);
       $sStyleReadLab_depto_consulta = '';
       $sStyleReadInp_depto_consulta = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['depto_consulta']) && $this->nmgp_cmp_hidden['depto_consulta'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="depto_consulta" value="<?php echo $this->form_encode_input($this->depto_consulta) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_depto_consulta_label" id="hidden_field_label_depto_consulta" style="<?php echo $sStyleHidden_depto_consulta; ?>"><span id="id_label_depto_consulta"><?php echo $this->nm_new_label['depto_consulta']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['depto_consulta']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['depto_consulta'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></TD>
    <TD class="scFormDataOdd css_depto_consulta_line" id="hidden_field_data_depto_consulta" style="<?php echo $sStyleHidden_depto_consulta; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_depto_consulta_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["depto_consulta"]) &&  $this->nmgp_cmp_readonly["depto_consulta"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['Lookup_depto_consulta']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['Lookup_depto_consulta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['Lookup_depto_consulta']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['Lookup_depto_consulta'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['Lookup_depto_consulta']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['Lookup_depto_consulta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['Lookup_depto_consulta']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['Lookup_depto_consulta'] = array(); 
    }

   $old_value_id_preconfig = $this->id_preconfig;
   $old_value_usuario = $this->usuario;
   $old_value_cod_consulta = $this->cod_consulta;
   $old_value_final_consulta = $this->final_consulta;
   $old_value_causa_ext = $this->causa_ext;
   $old_value_depto_contacto = $this->depto_contacto;
   $old_value_muni_contacto = $this->muni_contacto;
   $old_value_dura_consulta = $this->dura_consulta;
   $old_value_finalidad_cx = $this->finalidad_cx;
   $old_value_ambito_cx = $this->ambito_cx;
   $old_value_forma_cx = $this->forma_cx;
   $old_value_ant_enfpropias = $this->ant_enfpropias;
   $old_value_ant_enffami = $this->ant_enffami;
   $old_value_ant_enfpsiquiatricas = $this->ant_enfpsiquiatricas;
   $old_value_ant_medicamentos = $this->ant_medicamentos;
   $old_value_ant_alergias = $this->ant_alergias;
   $old_value_ant_quirurgicos = $this->ant_quirurgicos;
   $old_value_ant_traumaticos = $this->ant_traumaticos;
   $old_value_ant_ginemenarca = $this->ant_ginemenarca;
   $old_value_ant_gineciclos = $this->ant_gineciclos;
   $old_value_ant_fur = $this->ant_fur;
   $old_value_ant_gineplanifica = $this->ant_gineplanifica;
   $old_value_obs_gestaciones = $this->obs_gestaciones;
   $old_value_obs_partos = $this->obs_partos;
   $old_value_obs_cesareas = $this->obs_cesareas;
   $old_value_obs_upn = $this->obs_upn;
   $old_value_obs_hijosvivos = $this->obs_hijosvivos;
   $old_value_otros_fuma = $this->otros_fuma;
   $old_value_otros_psicoactivas = $this->otros_psicoactivas;
   $this->nm_tira_formatacao();


   $unformatted_value_id_preconfig = $this->id_preconfig;
   $unformatted_value_usuario = $this->usuario;
   $unformatted_value_cod_consulta = $this->cod_consulta;
   $unformatted_value_final_consulta = $this->final_consulta;
   $unformatted_value_causa_ext = $this->causa_ext;
   $unformatted_value_depto_contacto = $this->depto_contacto;
   $unformatted_value_muni_contacto = $this->muni_contacto;
   $unformatted_value_dura_consulta = $this->dura_consulta;
   $unformatted_value_finalidad_cx = $this->finalidad_cx;
   $unformatted_value_ambito_cx = $this->ambito_cx;
   $unformatted_value_forma_cx = $this->forma_cx;
   $unformatted_value_ant_enfpropias = $this->ant_enfpropias;
   $unformatted_value_ant_enffami = $this->ant_enffami;
   $unformatted_value_ant_enfpsiquiatricas = $this->ant_enfpsiquiatricas;
   $unformatted_value_ant_medicamentos = $this->ant_medicamentos;
   $unformatted_value_ant_alergias = $this->ant_alergias;
   $unformatted_value_ant_quirurgicos = $this->ant_quirurgicos;
   $unformatted_value_ant_traumaticos = $this->ant_traumaticos;
   $unformatted_value_ant_ginemenarca = $this->ant_ginemenarca;
   $unformatted_value_ant_gineciclos = $this->ant_gineciclos;
   $unformatted_value_ant_fur = $this->ant_fur;
   $unformatted_value_ant_gineplanifica = $this->ant_gineplanifica;
   $unformatted_value_obs_gestaciones = $this->obs_gestaciones;
   $unformatted_value_obs_partos = $this->obs_partos;
   $unformatted_value_obs_cesareas = $this->obs_cesareas;
   $unformatted_value_obs_upn = $this->obs_upn;
   $unformatted_value_obs_hijosvivos = $this->obs_hijosvivos;
   $unformatted_value_otros_fuma = $this->otros_fuma;
   $unformatted_value_otros_psicoactivas = $this->otros_psicoactivas;

   $nm_comando = "SELECT iddepartamento, nombre  FROM departamento  ORDER BY nombre";

   $this->id_preconfig = $old_value_id_preconfig;
   $this->usuario = $old_value_usuario;
   $this->cod_consulta = $old_value_cod_consulta;
   $this->final_consulta = $old_value_final_consulta;
   $this->causa_ext = $old_value_causa_ext;
   $this->depto_contacto = $old_value_depto_contacto;
   $this->muni_contacto = $old_value_muni_contacto;
   $this->dura_consulta = $old_value_dura_consulta;
   $this->finalidad_cx = $old_value_finalidad_cx;
   $this->ambito_cx = $old_value_ambito_cx;
   $this->forma_cx = $old_value_forma_cx;
   $this->ant_enfpropias = $old_value_ant_enfpropias;
   $this->ant_enffami = $old_value_ant_enffami;
   $this->ant_enfpsiquiatricas = $old_value_ant_enfpsiquiatricas;
   $this->ant_medicamentos = $old_value_ant_medicamentos;
   $this->ant_alergias = $old_value_ant_alergias;
   $this->ant_quirurgicos = $old_value_ant_quirurgicos;
   $this->ant_traumaticos = $old_value_ant_traumaticos;
   $this->ant_ginemenarca = $old_value_ant_ginemenarca;
   $this->ant_gineciclos = $old_value_ant_gineciclos;
   $this->ant_fur = $old_value_ant_fur;
   $this->ant_gineplanifica = $old_value_ant_gineplanifica;
   $this->obs_gestaciones = $old_value_obs_gestaciones;
   $this->obs_partos = $old_value_obs_partos;
   $this->obs_cesareas = $old_value_obs_cesareas;
   $this->obs_upn = $old_value_obs_upn;
   $this->obs_hijosvivos = $old_value_obs_hijosvivos;
   $this->otros_fuma = $old_value_otros_fuma;
   $this->otros_psicoactivas = $old_value_otros_psicoactivas;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['Lookup_depto_consulta'][] = $rs->fields[0];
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
   $depto_consulta_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->depto_consulta_1))
          {
              foreach ($this->depto_consulta_1 as $tmp_depto_consulta)
              {
                  if (trim($tmp_depto_consulta) === trim($cadaselect[1])) { $depto_consulta_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->depto_consulta) === trim($cadaselect[1])) { $depto_consulta_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="depto_consulta" value="<?php echo $this->form_encode_input($depto_consulta) . "\">" . $depto_consulta_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_depto_consulta();
   $x = 0 ; 
   $depto_consulta_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->depto_consulta_1))
          {
              foreach ($this->depto_consulta_1 as $tmp_depto_consulta)
              {
                  if (trim($tmp_depto_consulta) === trim($cadaselect[1])) { $depto_consulta_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->depto_consulta) === trim($cadaselect[1])) { $depto_consulta_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($depto_consulta_look))
          {
              $depto_consulta_look = $this->depto_consulta;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_depto_consulta\" class=\"css_depto_consulta_line\" style=\"" .  $sStyleReadLab_depto_consulta . "\">" . $this->form_encode_input($depto_consulta_look) . "</span><span id=\"id_read_off_depto_consulta\" class=\"css_read_off_depto_consulta\" style=\"white-space: nowrap; " . $sStyleReadInp_depto_consulta . "\">";
   echo " <span id=\"idAjaxSelect_depto_consulta\"><select class=\"sc-js-input scFormObjectOdd css_depto_consulta_obj\" style=\"\" id=\"id_sc_field_depto_consulta\" name=\"depto_consulta\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['Lookup_depto_consulta'][] = ''; 
   echo "  <option value=\"\">" . htmlentities(" ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->depto_consulta) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->depto_consulta)) 
              {
                  echo " selected" ;
              } 
           } 
          echo ">" . htmlentities($cadaselect[0]) . "</option>" ; 
          echo "\r" ; 
          $x++ ; 
   }  ; 
   echo " </select></span>" ; 
   echo "\r" ; 
   echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_depto_consulta_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_depto_consulta_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['muni_consulta']))
   {
       $this->nm_new_label['muni_consulta'] = "Municipio por defecto de la consulta";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $muni_consulta = $this->muni_consulta;
   $sStyleHidden_muni_consulta = '';
   if (isset($this->nmgp_cmp_hidden['muni_consulta']) && $this->nmgp_cmp_hidden['muni_consulta'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['muni_consulta']);
       $sStyleHidden_muni_consulta = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_muni_consulta = 'display: none;';
   $sStyleReadInp_muni_consulta = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['muni_consulta']) && $this->nmgp_cmp_readonly['muni_consulta'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['muni_consulta']);
       $sStyleReadLab_muni_consulta = '';
       $sStyleReadInp_muni_consulta = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['muni_consulta']) && $this->nmgp_cmp_hidden['muni_consulta'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="muni_consulta" value="<?php echo $this->form_encode_input($this->muni_consulta) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_muni_consulta_label" id="hidden_field_label_muni_consulta" style="<?php echo $sStyleHidden_muni_consulta; ?>"><span id="id_label_muni_consulta"><?php echo $this->nm_new_label['muni_consulta']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['muni_consulta']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['muni_consulta'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></TD>
    <TD class="scFormDataOdd css_muni_consulta_line" id="hidden_field_data_muni_consulta" style="<?php echo $sStyleHidden_muni_consulta; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_muni_consulta_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["muni_consulta"]) &&  $this->nmgp_cmp_readonly["muni_consulta"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['Lookup_muni_consulta']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['Lookup_muni_consulta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['Lookup_muni_consulta']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['Lookup_muni_consulta'] = array(); 
}
if ($this->depto_consulta != "")
{ 
   $this->nm_clear_val("depto_consulta");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['Lookup_muni_consulta']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['Lookup_muni_consulta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['Lookup_muni_consulta']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['Lookup_muni_consulta'] = array(); 
    }

   $old_value_id_preconfig = $this->id_preconfig;
   $old_value_usuario = $this->usuario;
   $old_value_cod_consulta = $this->cod_consulta;
   $old_value_final_consulta = $this->final_consulta;
   $old_value_causa_ext = $this->causa_ext;
   $old_value_depto_contacto = $this->depto_contacto;
   $old_value_muni_contacto = $this->muni_contacto;
   $old_value_dura_consulta = $this->dura_consulta;
   $old_value_finalidad_cx = $this->finalidad_cx;
   $old_value_ambito_cx = $this->ambito_cx;
   $old_value_forma_cx = $this->forma_cx;
   $old_value_ant_enfpropias = $this->ant_enfpropias;
   $old_value_ant_enffami = $this->ant_enffami;
   $old_value_ant_enfpsiquiatricas = $this->ant_enfpsiquiatricas;
   $old_value_ant_medicamentos = $this->ant_medicamentos;
   $old_value_ant_alergias = $this->ant_alergias;
   $old_value_ant_quirurgicos = $this->ant_quirurgicos;
   $old_value_ant_traumaticos = $this->ant_traumaticos;
   $old_value_ant_ginemenarca = $this->ant_ginemenarca;
   $old_value_ant_gineciclos = $this->ant_gineciclos;
   $old_value_ant_fur = $this->ant_fur;
   $old_value_ant_gineplanifica = $this->ant_gineplanifica;
   $old_value_obs_gestaciones = $this->obs_gestaciones;
   $old_value_obs_partos = $this->obs_partos;
   $old_value_obs_cesareas = $this->obs_cesareas;
   $old_value_obs_upn = $this->obs_upn;
   $old_value_obs_hijosvivos = $this->obs_hijosvivos;
   $old_value_otros_fuma = $this->otros_fuma;
   $old_value_otros_psicoactivas = $this->otros_psicoactivas;
   $this->nm_tira_formatacao();


   $unformatted_value_id_preconfig = $this->id_preconfig;
   $unformatted_value_usuario = $this->usuario;
   $unformatted_value_cod_consulta = $this->cod_consulta;
   $unformatted_value_final_consulta = $this->final_consulta;
   $unformatted_value_causa_ext = $this->causa_ext;
   $unformatted_value_depto_contacto = $this->depto_contacto;
   $unformatted_value_muni_contacto = $this->muni_contacto;
   $unformatted_value_dura_consulta = $this->dura_consulta;
   $unformatted_value_finalidad_cx = $this->finalidad_cx;
   $unformatted_value_ambito_cx = $this->ambito_cx;
   $unformatted_value_forma_cx = $this->forma_cx;
   $unformatted_value_ant_enfpropias = $this->ant_enfpropias;
   $unformatted_value_ant_enffami = $this->ant_enffami;
   $unformatted_value_ant_enfpsiquiatricas = $this->ant_enfpsiquiatricas;
   $unformatted_value_ant_medicamentos = $this->ant_medicamentos;
   $unformatted_value_ant_alergias = $this->ant_alergias;
   $unformatted_value_ant_quirurgicos = $this->ant_quirurgicos;
   $unformatted_value_ant_traumaticos = $this->ant_traumaticos;
   $unformatted_value_ant_ginemenarca = $this->ant_ginemenarca;
   $unformatted_value_ant_gineciclos = $this->ant_gineciclos;
   $unformatted_value_ant_fur = $this->ant_fur;
   $unformatted_value_ant_gineplanifica = $this->ant_gineplanifica;
   $unformatted_value_obs_gestaciones = $this->obs_gestaciones;
   $unformatted_value_obs_partos = $this->obs_partos;
   $unformatted_value_obs_cesareas = $this->obs_cesareas;
   $unformatted_value_obs_upn = $this->obs_upn;
   $unformatted_value_obs_hijosvivos = $this->obs_hijosvivos;
   $unformatted_value_otros_fuma = $this->otros_fuma;
   $unformatted_value_otros_psicoactivas = $this->otros_psicoactivas;

   $nm_comando = "SELECT idmunicipios, nombremunicipio  FROM municipio where iddepartamento=$this->depto_consulta  ORDER BY nombremunicipio";

   $this->id_preconfig = $old_value_id_preconfig;
   $this->usuario = $old_value_usuario;
   $this->cod_consulta = $old_value_cod_consulta;
   $this->final_consulta = $old_value_final_consulta;
   $this->causa_ext = $old_value_causa_ext;
   $this->depto_contacto = $old_value_depto_contacto;
   $this->muni_contacto = $old_value_muni_contacto;
   $this->dura_consulta = $old_value_dura_consulta;
   $this->finalidad_cx = $old_value_finalidad_cx;
   $this->ambito_cx = $old_value_ambito_cx;
   $this->forma_cx = $old_value_forma_cx;
   $this->ant_enfpropias = $old_value_ant_enfpropias;
   $this->ant_enffami = $old_value_ant_enffami;
   $this->ant_enfpsiquiatricas = $old_value_ant_enfpsiquiatricas;
   $this->ant_medicamentos = $old_value_ant_medicamentos;
   $this->ant_alergias = $old_value_ant_alergias;
   $this->ant_quirurgicos = $old_value_ant_quirurgicos;
   $this->ant_traumaticos = $old_value_ant_traumaticos;
   $this->ant_ginemenarca = $old_value_ant_ginemenarca;
   $this->ant_gineciclos = $old_value_ant_gineciclos;
   $this->ant_fur = $old_value_ant_fur;
   $this->ant_gineplanifica = $old_value_ant_gineplanifica;
   $this->obs_gestaciones = $old_value_obs_gestaciones;
   $this->obs_partos = $old_value_obs_partos;
   $this->obs_cesareas = $old_value_obs_cesareas;
   $this->obs_upn = $old_value_obs_upn;
   $this->obs_hijosvivos = $old_value_obs_hijosvivos;
   $this->otros_fuma = $old_value_otros_fuma;
   $this->otros_psicoactivas = $old_value_otros_psicoactivas;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['Lookup_muni_consulta'][] = $rs->fields[0];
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
   $muni_consulta_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->muni_consulta_1))
          {
              foreach ($this->muni_consulta_1 as $tmp_muni_consulta)
              {
                  if (trim($tmp_muni_consulta) === trim($cadaselect[1])) { $muni_consulta_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->muni_consulta) === trim($cadaselect[1])) { $muni_consulta_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="muni_consulta" value="<?php echo $this->form_encode_input($muni_consulta) . "\">" . $muni_consulta_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_muni_consulta();
   $x = 0 ; 
   $muni_consulta_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->muni_consulta_1))
          {
              foreach ($this->muni_consulta_1 as $tmp_muni_consulta)
              {
                  if (trim($tmp_muni_consulta) === trim($cadaselect[1])) { $muni_consulta_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->muni_consulta) === trim($cadaselect[1])) { $muni_consulta_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($muni_consulta_look))
          {
              $muni_consulta_look = $this->muni_consulta;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_muni_consulta\" class=\"css_muni_consulta_line\" style=\"" .  $sStyleReadLab_muni_consulta . "\">" . $this->form_encode_input($muni_consulta_look) . "</span><span id=\"id_read_off_muni_consulta\" class=\"css_read_off_muni_consulta\" style=\"white-space: nowrap; " . $sStyleReadInp_muni_consulta . "\">";
   echo " <span id=\"idAjaxSelect_muni_consulta\"><select class=\"sc-js-input scFormObjectOdd css_muni_consulta_obj\" style=\"\" id=\"id_sc_field_muni_consulta\" name=\"muni_consulta\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['Lookup_muni_consulta'][] = ''; 
   echo "  <option value=\"\">" . htmlentities(" ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->muni_consulta) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->muni_consulta)) 
              {
                  echo " selected" ;
              } 
           } 
          echo ">" . htmlentities($cadaselect[0]) . "</option>" ; 
          echo "\r" ; 
          $x++ ; 
   }  ; 
   echo " </select></span>" ; 
   echo "\r" ; 
   echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_muni_consulta_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_muni_consulta_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['depto_contacto']))
    {
        $this->nm_new_label['depto_contacto'] = "Depto Contacto";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $depto_contacto = $this->depto_contacto;
   $sStyleHidden_depto_contacto = '';
   if (isset($this->nmgp_cmp_hidden['depto_contacto']) && $this->nmgp_cmp_hidden['depto_contacto'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['depto_contacto']);
       $sStyleHidden_depto_contacto = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_depto_contacto = 'display: none;';
   $sStyleReadInp_depto_contacto = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['depto_contacto']) && $this->nmgp_cmp_readonly['depto_contacto'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['depto_contacto']);
       $sStyleReadLab_depto_contacto = '';
       $sStyleReadInp_depto_contacto = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['depto_contacto']) && $this->nmgp_cmp_hidden['depto_contacto'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="depto_contacto" value="<?php echo $this->form_encode_input($depto_contacto) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_depto_contacto_label" id="hidden_field_label_depto_contacto" style="<?php echo $sStyleHidden_depto_contacto; ?>"><span id="id_label_depto_contacto"><?php echo $this->nm_new_label['depto_contacto']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['depto_contacto']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['depto_contacto'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></TD>
    <TD class="scFormDataOdd css_depto_contacto_line" id="hidden_field_data_depto_contacto" style="<?php echo $sStyleHidden_depto_contacto; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_depto_contacto_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["depto_contacto"]) &&  $this->nmgp_cmp_readonly["depto_contacto"] == "on") { 

 ?>
<input type="hidden" name="depto_contacto" value="<?php echo $this->form_encode_input($depto_contacto) . "\">" . $depto_contacto . ""; ?>
<?php } else { ?>
<span id="id_read_on_depto_contacto" class="sc-ui-readonly-depto_contacto css_depto_contacto_line" style="<?php echo $sStyleReadLab_depto_contacto; ?>"><?php echo $this->depto_contacto; ?></span><span id="id_read_off_depto_contacto" class="css_read_off_depto_contacto" style="white-space: nowrap;<?php echo $sStyleReadInp_depto_contacto; ?>">
 <input class="sc-js-input scFormObjectOdd css_depto_contacto_obj" style="" id="id_sc_field_depto_contacto" type=text name="depto_contacto" value="<?php echo $this->form_encode_input($depto_contacto) ?>"
 size=11 alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['depto_contacto']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['depto_contacto']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['depto_contacto']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_depto_contacto_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_depto_contacto_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['muni_contacto']))
    {
        $this->nm_new_label['muni_contacto'] = "Muni Contacto";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $muni_contacto = $this->muni_contacto;
   $sStyleHidden_muni_contacto = '';
   if (isset($this->nmgp_cmp_hidden['muni_contacto']) && $this->nmgp_cmp_hidden['muni_contacto'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['muni_contacto']);
       $sStyleHidden_muni_contacto = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_muni_contacto = 'display: none;';
   $sStyleReadInp_muni_contacto = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['muni_contacto']) && $this->nmgp_cmp_readonly['muni_contacto'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['muni_contacto']);
       $sStyleReadLab_muni_contacto = '';
       $sStyleReadInp_muni_contacto = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['muni_contacto']) && $this->nmgp_cmp_hidden['muni_contacto'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="muni_contacto" value="<?php echo $this->form_encode_input($muni_contacto) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_muni_contacto_label" id="hidden_field_label_muni_contacto" style="<?php echo $sStyleHidden_muni_contacto; ?>"><span id="id_label_muni_contacto"><?php echo $this->nm_new_label['muni_contacto']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['muni_contacto']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['muni_contacto'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></TD>
    <TD class="scFormDataOdd css_muni_contacto_line" id="hidden_field_data_muni_contacto" style="<?php echo $sStyleHidden_muni_contacto; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_muni_contacto_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["muni_contacto"]) &&  $this->nmgp_cmp_readonly["muni_contacto"] == "on") { 

 ?>
<input type="hidden" name="muni_contacto" value="<?php echo $this->form_encode_input($muni_contacto) . "\">" . $muni_contacto . ""; ?>
<?php } else { ?>
<span id="id_read_on_muni_contacto" class="sc-ui-readonly-muni_contacto css_muni_contacto_line" style="<?php echo $sStyleReadLab_muni_contacto; ?>"><?php echo $this->muni_contacto; ?></span><span id="id_read_off_muni_contacto" class="css_read_off_muni_contacto" style="white-space: nowrap;<?php echo $sStyleReadInp_muni_contacto; ?>">
 <input class="sc-js-input scFormObjectOdd css_muni_contacto_obj" style="" id="id_sc_field_muni_contacto" type=text name="muni_contacto" value="<?php echo $this->form_encode_input($muni_contacto) ?>"
 size=11 alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['muni_contacto']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['muni_contacto']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['muni_contacto']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_muni_contacto_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_muni_contacto_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['dura_consulta']))
    {
        $this->nm_new_label['dura_consulta'] = "Dura Consulta";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $dura_consulta = $this->dura_consulta;
   $sStyleHidden_dura_consulta = '';
   if (isset($this->nmgp_cmp_hidden['dura_consulta']) && $this->nmgp_cmp_hidden['dura_consulta'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['dura_consulta']);
       $sStyleHidden_dura_consulta = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_dura_consulta = 'display: none;';
   $sStyleReadInp_dura_consulta = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['dura_consulta']) && $this->nmgp_cmp_readonly['dura_consulta'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['dura_consulta']);
       $sStyleReadLab_dura_consulta = '';
       $sStyleReadInp_dura_consulta = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['dura_consulta']) && $this->nmgp_cmp_hidden['dura_consulta'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="dura_consulta" value="<?php echo $this->form_encode_input($dura_consulta) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_dura_consulta_label" id="hidden_field_label_dura_consulta" style="<?php echo $sStyleHidden_dura_consulta; ?>"><span id="id_label_dura_consulta"><?php echo $this->nm_new_label['dura_consulta']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['dura_consulta']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['dura_consulta'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></TD>
    <TD class="scFormDataOdd css_dura_consulta_line" id="hidden_field_data_dura_consulta" style="<?php echo $sStyleHidden_dura_consulta; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_dura_consulta_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["dura_consulta"]) &&  $this->nmgp_cmp_readonly["dura_consulta"] == "on") { 

 ?>
<input type="hidden" name="dura_consulta" value="<?php echo $this->form_encode_input($dura_consulta) . "\">" . $dura_consulta . ""; ?>
<?php } else { ?>
<span id="id_read_on_dura_consulta" class="sc-ui-readonly-dura_consulta css_dura_consulta_line" style="<?php echo $sStyleReadLab_dura_consulta; ?>"><?php echo $this->dura_consulta; ?></span><span id="id_read_off_dura_consulta" class="css_read_off_dura_consulta" style="white-space: nowrap;<?php echo $sStyleReadInp_dura_consulta; ?>">
 <input class="sc-js-input scFormObjectOdd css_dura_consulta_obj" style="" id="id_sc_field_dura_consulta" type=text name="dura_consulta" value="<?php echo $this->form_encode_input($dura_consulta) ?>"
 size=11 alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['dura_consulta']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['dura_consulta']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['dura_consulta']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_dura_consulta_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_dura_consulta_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['finalidad_cx']))
    {
        $this->nm_new_label['finalidad_cx'] = "Finalidad Cx";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $finalidad_cx = $this->finalidad_cx;
   $sStyleHidden_finalidad_cx = '';
   if (isset($this->nmgp_cmp_hidden['finalidad_cx']) && $this->nmgp_cmp_hidden['finalidad_cx'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['finalidad_cx']);
       $sStyleHidden_finalidad_cx = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_finalidad_cx = 'display: none;';
   $sStyleReadInp_finalidad_cx = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['finalidad_cx']) && $this->nmgp_cmp_readonly['finalidad_cx'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['finalidad_cx']);
       $sStyleReadLab_finalidad_cx = '';
       $sStyleReadInp_finalidad_cx = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['finalidad_cx']) && $this->nmgp_cmp_hidden['finalidad_cx'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="finalidad_cx" value="<?php echo $this->form_encode_input($finalidad_cx) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_finalidad_cx_label" id="hidden_field_label_finalidad_cx" style="<?php echo $sStyleHidden_finalidad_cx; ?>"><span id="id_label_finalidad_cx"><?php echo $this->nm_new_label['finalidad_cx']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['finalidad_cx']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['finalidad_cx'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></TD>
    <TD class="scFormDataOdd css_finalidad_cx_line" id="hidden_field_data_finalidad_cx" style="<?php echo $sStyleHidden_finalidad_cx; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_finalidad_cx_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["finalidad_cx"]) &&  $this->nmgp_cmp_readonly["finalidad_cx"] == "on") { 

 ?>
<input type="hidden" name="finalidad_cx" value="<?php echo $this->form_encode_input($finalidad_cx) . "\">" . $finalidad_cx . ""; ?>
<?php } else { ?>
<span id="id_read_on_finalidad_cx" class="sc-ui-readonly-finalidad_cx css_finalidad_cx_line" style="<?php echo $sStyleReadLab_finalidad_cx; ?>"><?php echo $this->finalidad_cx; ?></span><span id="id_read_off_finalidad_cx" class="css_read_off_finalidad_cx" style="white-space: nowrap;<?php echo $sStyleReadInp_finalidad_cx; ?>">
 <input class="sc-js-input scFormObjectOdd css_finalidad_cx_obj" style="" id="id_sc_field_finalidad_cx" type=text name="finalidad_cx" value="<?php echo $this->form_encode_input($finalidad_cx) ?>"
 size=11 alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['finalidad_cx']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['finalidad_cx']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['finalidad_cx']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_finalidad_cx_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_finalidad_cx_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ambito_cx']))
    {
        $this->nm_new_label['ambito_cx'] = "Ambito Cx";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ambito_cx = $this->ambito_cx;
   $sStyleHidden_ambito_cx = '';
   if (isset($this->nmgp_cmp_hidden['ambito_cx']) && $this->nmgp_cmp_hidden['ambito_cx'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ambito_cx']);
       $sStyleHidden_ambito_cx = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ambito_cx = 'display: none;';
   $sStyleReadInp_ambito_cx = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ambito_cx']) && $this->nmgp_cmp_readonly['ambito_cx'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ambito_cx']);
       $sStyleReadLab_ambito_cx = '';
       $sStyleReadInp_ambito_cx = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ambito_cx']) && $this->nmgp_cmp_hidden['ambito_cx'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ambito_cx" value="<?php echo $this->form_encode_input($ambito_cx) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_ambito_cx_label" id="hidden_field_label_ambito_cx" style="<?php echo $sStyleHidden_ambito_cx; ?>"><span id="id_label_ambito_cx"><?php echo $this->nm_new_label['ambito_cx']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['ambito_cx']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['ambito_cx'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></TD>
    <TD class="scFormDataOdd css_ambito_cx_line" id="hidden_field_data_ambito_cx" style="<?php echo $sStyleHidden_ambito_cx; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ambito_cx_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ambito_cx"]) &&  $this->nmgp_cmp_readonly["ambito_cx"] == "on") { 

 ?>
<input type="hidden" name="ambito_cx" value="<?php echo $this->form_encode_input($ambito_cx) . "\">" . $ambito_cx . ""; ?>
<?php } else { ?>
<span id="id_read_on_ambito_cx" class="sc-ui-readonly-ambito_cx css_ambito_cx_line" style="<?php echo $sStyleReadLab_ambito_cx; ?>"><?php echo $this->ambito_cx; ?></span><span id="id_read_off_ambito_cx" class="css_read_off_ambito_cx" style="white-space: nowrap;<?php echo $sStyleReadInp_ambito_cx; ?>">
 <input class="sc-js-input scFormObjectOdd css_ambito_cx_obj" style="" id="id_sc_field_ambito_cx" type=text name="ambito_cx" value="<?php echo $this->form_encode_input($ambito_cx) ?>"
 size=11 alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['ambito_cx']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['ambito_cx']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['ambito_cx']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ambito_cx_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ambito_cx_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['forma_cx']))
    {
        $this->nm_new_label['forma_cx'] = "Forma Cx";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $forma_cx = $this->forma_cx;
   $sStyleHidden_forma_cx = '';
   if (isset($this->nmgp_cmp_hidden['forma_cx']) && $this->nmgp_cmp_hidden['forma_cx'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['forma_cx']);
       $sStyleHidden_forma_cx = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_forma_cx = 'display: none;';
   $sStyleReadInp_forma_cx = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['forma_cx']) && $this->nmgp_cmp_readonly['forma_cx'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['forma_cx']);
       $sStyleReadLab_forma_cx = '';
       $sStyleReadInp_forma_cx = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['forma_cx']) && $this->nmgp_cmp_hidden['forma_cx'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="forma_cx" value="<?php echo $this->form_encode_input($forma_cx) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_forma_cx_label" id="hidden_field_label_forma_cx" style="<?php echo $sStyleHidden_forma_cx; ?>"><span id="id_label_forma_cx"><?php echo $this->nm_new_label['forma_cx']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['forma_cx']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['forma_cx'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></TD>
    <TD class="scFormDataOdd css_forma_cx_line" id="hidden_field_data_forma_cx" style="<?php echo $sStyleHidden_forma_cx; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_forma_cx_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["forma_cx"]) &&  $this->nmgp_cmp_readonly["forma_cx"] == "on") { 

 ?>
<input type="hidden" name="forma_cx" value="<?php echo $this->form_encode_input($forma_cx) . "\">" . $forma_cx . ""; ?>
<?php } else { ?>
<span id="id_read_on_forma_cx" class="sc-ui-readonly-forma_cx css_forma_cx_line" style="<?php echo $sStyleReadLab_forma_cx; ?>"><?php echo $this->forma_cx; ?></span><span id="id_read_off_forma_cx" class="css_read_off_forma_cx" style="white-space: nowrap;<?php echo $sStyleReadInp_forma_cx; ?>">
 <input class="sc-js-input scFormObjectOdd css_forma_cx_obj" style="" id="id_sc_field_forma_cx" type=text name="forma_cx" value="<?php echo $this->form_encode_input($forma_cx) ?>"
 size=11 alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['forma_cx']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['forma_cx']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['forma_cx']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_forma_cx_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_forma_cx_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ant_enfpropias']))
    {
        $this->nm_new_label['ant_enfpropias'] = "Ant Enfpropias";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ant_enfpropias = $this->ant_enfpropias;
   $sStyleHidden_ant_enfpropias = '';
   if (isset($this->nmgp_cmp_hidden['ant_enfpropias']) && $this->nmgp_cmp_hidden['ant_enfpropias'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ant_enfpropias']);
       $sStyleHidden_ant_enfpropias = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ant_enfpropias = 'display: none;';
   $sStyleReadInp_ant_enfpropias = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ant_enfpropias']) && $this->nmgp_cmp_readonly['ant_enfpropias'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ant_enfpropias']);
       $sStyleReadLab_ant_enfpropias = '';
       $sStyleReadInp_ant_enfpropias = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ant_enfpropias']) && $this->nmgp_cmp_hidden['ant_enfpropias'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ant_enfpropias" value="<?php echo $this->form_encode_input($ant_enfpropias) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_ant_enfpropias_label" id="hidden_field_label_ant_enfpropias" style="<?php echo $sStyleHidden_ant_enfpropias; ?>"><span id="id_label_ant_enfpropias"><?php echo $this->nm_new_label['ant_enfpropias']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['ant_enfpropias']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['ant_enfpropias'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></TD>
    <TD class="scFormDataOdd css_ant_enfpropias_line" id="hidden_field_data_ant_enfpropias" style="<?php echo $sStyleHidden_ant_enfpropias; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ant_enfpropias_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ant_enfpropias"]) &&  $this->nmgp_cmp_readonly["ant_enfpropias"] == "on") { 

 ?>
<input type="hidden" name="ant_enfpropias" value="<?php echo $this->form_encode_input($ant_enfpropias) . "\">" . $ant_enfpropias . ""; ?>
<?php } else { ?>
<span id="id_read_on_ant_enfpropias" class="sc-ui-readonly-ant_enfpropias css_ant_enfpropias_line" style="<?php echo $sStyleReadLab_ant_enfpropias; ?>"><?php echo $this->ant_enfpropias; ?></span><span id="id_read_off_ant_enfpropias" class="css_read_off_ant_enfpropias" style="white-space: nowrap;<?php echo $sStyleReadInp_ant_enfpropias; ?>">
 <input class="sc-js-input scFormObjectOdd css_ant_enfpropias_obj" style="" id="id_sc_field_ant_enfpropias" type=text name="ant_enfpropias" value="<?php echo $this->form_encode_input($ant_enfpropias) ?>"
 size=3 alt="{datatype: 'integer', maxLength: 3, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['ant_enfpropias']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['ant_enfpropias']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['ant_enfpropias']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ant_enfpropias_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ant_enfpropias_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ant_enffami']))
    {
        $this->nm_new_label['ant_enffami'] = "Ant Enffami";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ant_enffami = $this->ant_enffami;
   $sStyleHidden_ant_enffami = '';
   if (isset($this->nmgp_cmp_hidden['ant_enffami']) && $this->nmgp_cmp_hidden['ant_enffami'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ant_enffami']);
       $sStyleHidden_ant_enffami = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ant_enffami = 'display: none;';
   $sStyleReadInp_ant_enffami = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ant_enffami']) && $this->nmgp_cmp_readonly['ant_enffami'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ant_enffami']);
       $sStyleReadLab_ant_enffami = '';
       $sStyleReadInp_ant_enffami = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ant_enffami']) && $this->nmgp_cmp_hidden['ant_enffami'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ant_enffami" value="<?php echo $this->form_encode_input($ant_enffami) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_ant_enffami_label" id="hidden_field_label_ant_enffami" style="<?php echo $sStyleHidden_ant_enffami; ?>"><span id="id_label_ant_enffami"><?php echo $this->nm_new_label['ant_enffami']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['ant_enffami']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['ant_enffami'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></TD>
    <TD class="scFormDataOdd css_ant_enffami_line" id="hidden_field_data_ant_enffami" style="<?php echo $sStyleHidden_ant_enffami; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ant_enffami_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ant_enffami"]) &&  $this->nmgp_cmp_readonly["ant_enffami"] == "on") { 

 ?>
<input type="hidden" name="ant_enffami" value="<?php echo $this->form_encode_input($ant_enffami) . "\">" . $ant_enffami . ""; ?>
<?php } else { ?>
<span id="id_read_on_ant_enffami" class="sc-ui-readonly-ant_enffami css_ant_enffami_line" style="<?php echo $sStyleReadLab_ant_enffami; ?>"><?php echo $this->ant_enffami; ?></span><span id="id_read_off_ant_enffami" class="css_read_off_ant_enffami" style="white-space: nowrap;<?php echo $sStyleReadInp_ant_enffami; ?>">
 <input class="sc-js-input scFormObjectOdd css_ant_enffami_obj" style="" id="id_sc_field_ant_enffami" type=text name="ant_enffami" value="<?php echo $this->form_encode_input($ant_enffami) ?>"
 size=3 alt="{datatype: 'integer', maxLength: 3, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['ant_enffami']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['ant_enffami']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['ant_enffami']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ant_enffami_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ant_enffami_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ant_enfpsiquiatricas']))
    {
        $this->nm_new_label['ant_enfpsiquiatricas'] = "Ant Enfpsiquiatricas";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ant_enfpsiquiatricas = $this->ant_enfpsiquiatricas;
   $sStyleHidden_ant_enfpsiquiatricas = '';
   if (isset($this->nmgp_cmp_hidden['ant_enfpsiquiatricas']) && $this->nmgp_cmp_hidden['ant_enfpsiquiatricas'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ant_enfpsiquiatricas']);
       $sStyleHidden_ant_enfpsiquiatricas = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ant_enfpsiquiatricas = 'display: none;';
   $sStyleReadInp_ant_enfpsiquiatricas = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ant_enfpsiquiatricas']) && $this->nmgp_cmp_readonly['ant_enfpsiquiatricas'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ant_enfpsiquiatricas']);
       $sStyleReadLab_ant_enfpsiquiatricas = '';
       $sStyleReadInp_ant_enfpsiquiatricas = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ant_enfpsiquiatricas']) && $this->nmgp_cmp_hidden['ant_enfpsiquiatricas'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ant_enfpsiquiatricas" value="<?php echo $this->form_encode_input($ant_enfpsiquiatricas) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_ant_enfpsiquiatricas_label" id="hidden_field_label_ant_enfpsiquiatricas" style="<?php echo $sStyleHidden_ant_enfpsiquiatricas; ?>"><span id="id_label_ant_enfpsiquiatricas"><?php echo $this->nm_new_label['ant_enfpsiquiatricas']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['ant_enfpsiquiatricas']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['ant_enfpsiquiatricas'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></TD>
    <TD class="scFormDataOdd css_ant_enfpsiquiatricas_line" id="hidden_field_data_ant_enfpsiquiatricas" style="<?php echo $sStyleHidden_ant_enfpsiquiatricas; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ant_enfpsiquiatricas_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ant_enfpsiquiatricas"]) &&  $this->nmgp_cmp_readonly["ant_enfpsiquiatricas"] == "on") { 

 ?>
<input type="hidden" name="ant_enfpsiquiatricas" value="<?php echo $this->form_encode_input($ant_enfpsiquiatricas) . "\">" . $ant_enfpsiquiatricas . ""; ?>
<?php } else { ?>
<span id="id_read_on_ant_enfpsiquiatricas" class="sc-ui-readonly-ant_enfpsiquiatricas css_ant_enfpsiquiatricas_line" style="<?php echo $sStyleReadLab_ant_enfpsiquiatricas; ?>"><?php echo $this->ant_enfpsiquiatricas; ?></span><span id="id_read_off_ant_enfpsiquiatricas" class="css_read_off_ant_enfpsiquiatricas" style="white-space: nowrap;<?php echo $sStyleReadInp_ant_enfpsiquiatricas; ?>">
 <input class="sc-js-input scFormObjectOdd css_ant_enfpsiquiatricas_obj" style="" id="id_sc_field_ant_enfpsiquiatricas" type=text name="ant_enfpsiquiatricas" value="<?php echo $this->form_encode_input($ant_enfpsiquiatricas) ?>"
 size=3 alt="{datatype: 'integer', maxLength: 3, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['ant_enfpsiquiatricas']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['ant_enfpsiquiatricas']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['ant_enfpsiquiatricas']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ant_enfpsiquiatricas_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ant_enfpsiquiatricas_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ant_medicamentos']))
    {
        $this->nm_new_label['ant_medicamentos'] = "Ant Medicamentos";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ant_medicamentos = $this->ant_medicamentos;
   $sStyleHidden_ant_medicamentos = '';
   if (isset($this->nmgp_cmp_hidden['ant_medicamentos']) && $this->nmgp_cmp_hidden['ant_medicamentos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ant_medicamentos']);
       $sStyleHidden_ant_medicamentos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ant_medicamentos = 'display: none;';
   $sStyleReadInp_ant_medicamentos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ant_medicamentos']) && $this->nmgp_cmp_readonly['ant_medicamentos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ant_medicamentos']);
       $sStyleReadLab_ant_medicamentos = '';
       $sStyleReadInp_ant_medicamentos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ant_medicamentos']) && $this->nmgp_cmp_hidden['ant_medicamentos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ant_medicamentos" value="<?php echo $this->form_encode_input($ant_medicamentos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_ant_medicamentos_label" id="hidden_field_label_ant_medicamentos" style="<?php echo $sStyleHidden_ant_medicamentos; ?>"><span id="id_label_ant_medicamentos"><?php echo $this->nm_new_label['ant_medicamentos']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['ant_medicamentos']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['ant_medicamentos'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></TD>
    <TD class="scFormDataOdd css_ant_medicamentos_line" id="hidden_field_data_ant_medicamentos" style="<?php echo $sStyleHidden_ant_medicamentos; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ant_medicamentos_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ant_medicamentos"]) &&  $this->nmgp_cmp_readonly["ant_medicamentos"] == "on") { 

 ?>
<input type="hidden" name="ant_medicamentos" value="<?php echo $this->form_encode_input($ant_medicamentos) . "\">" . $ant_medicamentos . ""; ?>
<?php } else { ?>
<span id="id_read_on_ant_medicamentos" class="sc-ui-readonly-ant_medicamentos css_ant_medicamentos_line" style="<?php echo $sStyleReadLab_ant_medicamentos; ?>"><?php echo $this->ant_medicamentos; ?></span><span id="id_read_off_ant_medicamentos" class="css_read_off_ant_medicamentos" style="white-space: nowrap;<?php echo $sStyleReadInp_ant_medicamentos; ?>">
 <input class="sc-js-input scFormObjectOdd css_ant_medicamentos_obj" style="" id="id_sc_field_ant_medicamentos" type=text name="ant_medicamentos" value="<?php echo $this->form_encode_input($ant_medicamentos) ?>"
 size=3 alt="{datatype: 'integer', maxLength: 3, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['ant_medicamentos']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['ant_medicamentos']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['ant_medicamentos']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ant_medicamentos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ant_medicamentos_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ant_alergias']))
    {
        $this->nm_new_label['ant_alergias'] = "Ant Alergias";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ant_alergias = $this->ant_alergias;
   $sStyleHidden_ant_alergias = '';
   if (isset($this->nmgp_cmp_hidden['ant_alergias']) && $this->nmgp_cmp_hidden['ant_alergias'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ant_alergias']);
       $sStyleHidden_ant_alergias = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ant_alergias = 'display: none;';
   $sStyleReadInp_ant_alergias = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ant_alergias']) && $this->nmgp_cmp_readonly['ant_alergias'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ant_alergias']);
       $sStyleReadLab_ant_alergias = '';
       $sStyleReadInp_ant_alergias = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ant_alergias']) && $this->nmgp_cmp_hidden['ant_alergias'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ant_alergias" value="<?php echo $this->form_encode_input($ant_alergias) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_ant_alergias_label" id="hidden_field_label_ant_alergias" style="<?php echo $sStyleHidden_ant_alergias; ?>"><span id="id_label_ant_alergias"><?php echo $this->nm_new_label['ant_alergias']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['ant_alergias']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['ant_alergias'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></TD>
    <TD class="scFormDataOdd css_ant_alergias_line" id="hidden_field_data_ant_alergias" style="<?php echo $sStyleHidden_ant_alergias; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ant_alergias_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ant_alergias"]) &&  $this->nmgp_cmp_readonly["ant_alergias"] == "on") { 

 ?>
<input type="hidden" name="ant_alergias" value="<?php echo $this->form_encode_input($ant_alergias) . "\">" . $ant_alergias . ""; ?>
<?php } else { ?>
<span id="id_read_on_ant_alergias" class="sc-ui-readonly-ant_alergias css_ant_alergias_line" style="<?php echo $sStyleReadLab_ant_alergias; ?>"><?php echo $this->ant_alergias; ?></span><span id="id_read_off_ant_alergias" class="css_read_off_ant_alergias" style="white-space: nowrap;<?php echo $sStyleReadInp_ant_alergias; ?>">
 <input class="sc-js-input scFormObjectOdd css_ant_alergias_obj" style="" id="id_sc_field_ant_alergias" type=text name="ant_alergias" value="<?php echo $this->form_encode_input($ant_alergias) ?>"
 size=3 alt="{datatype: 'integer', maxLength: 3, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['ant_alergias']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['ant_alergias']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['ant_alergias']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ant_alergias_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ant_alergias_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ant_quirurgicos']))
    {
        $this->nm_new_label['ant_quirurgicos'] = "Ant Quirurgicos";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ant_quirurgicos = $this->ant_quirurgicos;
   $sStyleHidden_ant_quirurgicos = '';
   if (isset($this->nmgp_cmp_hidden['ant_quirurgicos']) && $this->nmgp_cmp_hidden['ant_quirurgicos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ant_quirurgicos']);
       $sStyleHidden_ant_quirurgicos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ant_quirurgicos = 'display: none;';
   $sStyleReadInp_ant_quirurgicos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ant_quirurgicos']) && $this->nmgp_cmp_readonly['ant_quirurgicos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ant_quirurgicos']);
       $sStyleReadLab_ant_quirurgicos = '';
       $sStyleReadInp_ant_quirurgicos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ant_quirurgicos']) && $this->nmgp_cmp_hidden['ant_quirurgicos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ant_quirurgicos" value="<?php echo $this->form_encode_input($ant_quirurgicos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_ant_quirurgicos_label" id="hidden_field_label_ant_quirurgicos" style="<?php echo $sStyleHidden_ant_quirurgicos; ?>"><span id="id_label_ant_quirurgicos"><?php echo $this->nm_new_label['ant_quirurgicos']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['ant_quirurgicos']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['ant_quirurgicos'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></TD>
    <TD class="scFormDataOdd css_ant_quirurgicos_line" id="hidden_field_data_ant_quirurgicos" style="<?php echo $sStyleHidden_ant_quirurgicos; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ant_quirurgicos_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ant_quirurgicos"]) &&  $this->nmgp_cmp_readonly["ant_quirurgicos"] == "on") { 

 ?>
<input type="hidden" name="ant_quirurgicos" value="<?php echo $this->form_encode_input($ant_quirurgicos) . "\">" . $ant_quirurgicos . ""; ?>
<?php } else { ?>
<span id="id_read_on_ant_quirurgicos" class="sc-ui-readonly-ant_quirurgicos css_ant_quirurgicos_line" style="<?php echo $sStyleReadLab_ant_quirurgicos; ?>"><?php echo $this->ant_quirurgicos; ?></span><span id="id_read_off_ant_quirurgicos" class="css_read_off_ant_quirurgicos" style="white-space: nowrap;<?php echo $sStyleReadInp_ant_quirurgicos; ?>">
 <input class="sc-js-input scFormObjectOdd css_ant_quirurgicos_obj" style="" id="id_sc_field_ant_quirurgicos" type=text name="ant_quirurgicos" value="<?php echo $this->form_encode_input($ant_quirurgicos) ?>"
 size=3 alt="{datatype: 'integer', maxLength: 3, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['ant_quirurgicos']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['ant_quirurgicos']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['ant_quirurgicos']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ant_quirurgicos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ant_quirurgicos_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ant_traumaticos']))
    {
        $this->nm_new_label['ant_traumaticos'] = "Ant Traumaticos";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ant_traumaticos = $this->ant_traumaticos;
   $sStyleHidden_ant_traumaticos = '';
   if (isset($this->nmgp_cmp_hidden['ant_traumaticos']) && $this->nmgp_cmp_hidden['ant_traumaticos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ant_traumaticos']);
       $sStyleHidden_ant_traumaticos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ant_traumaticos = 'display: none;';
   $sStyleReadInp_ant_traumaticos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ant_traumaticos']) && $this->nmgp_cmp_readonly['ant_traumaticos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ant_traumaticos']);
       $sStyleReadLab_ant_traumaticos = '';
       $sStyleReadInp_ant_traumaticos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ant_traumaticos']) && $this->nmgp_cmp_hidden['ant_traumaticos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ant_traumaticos" value="<?php echo $this->form_encode_input($ant_traumaticos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_ant_traumaticos_label" id="hidden_field_label_ant_traumaticos" style="<?php echo $sStyleHidden_ant_traumaticos; ?>"><span id="id_label_ant_traumaticos"><?php echo $this->nm_new_label['ant_traumaticos']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['ant_traumaticos']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['ant_traumaticos'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></TD>
    <TD class="scFormDataOdd css_ant_traumaticos_line" id="hidden_field_data_ant_traumaticos" style="<?php echo $sStyleHidden_ant_traumaticos; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ant_traumaticos_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ant_traumaticos"]) &&  $this->nmgp_cmp_readonly["ant_traumaticos"] == "on") { 

 ?>
<input type="hidden" name="ant_traumaticos" value="<?php echo $this->form_encode_input($ant_traumaticos) . "\">" . $ant_traumaticos . ""; ?>
<?php } else { ?>
<span id="id_read_on_ant_traumaticos" class="sc-ui-readonly-ant_traumaticos css_ant_traumaticos_line" style="<?php echo $sStyleReadLab_ant_traumaticos; ?>"><?php echo $this->ant_traumaticos; ?></span><span id="id_read_off_ant_traumaticos" class="css_read_off_ant_traumaticos" style="white-space: nowrap;<?php echo $sStyleReadInp_ant_traumaticos; ?>">
 <input class="sc-js-input scFormObjectOdd css_ant_traumaticos_obj" style="" id="id_sc_field_ant_traumaticos" type=text name="ant_traumaticos" value="<?php echo $this->form_encode_input($ant_traumaticos) ?>"
 size=3 alt="{datatype: 'integer', maxLength: 3, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['ant_traumaticos']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['ant_traumaticos']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['ant_traumaticos']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ant_traumaticos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ant_traumaticos_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ant_ginemenarca']))
    {
        $this->nm_new_label['ant_ginemenarca'] = "Ant Ginemenarca";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ant_ginemenarca = $this->ant_ginemenarca;
   $sStyleHidden_ant_ginemenarca = '';
   if (isset($this->nmgp_cmp_hidden['ant_ginemenarca']) && $this->nmgp_cmp_hidden['ant_ginemenarca'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ant_ginemenarca']);
       $sStyleHidden_ant_ginemenarca = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ant_ginemenarca = 'display: none;';
   $sStyleReadInp_ant_ginemenarca = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ant_ginemenarca']) && $this->nmgp_cmp_readonly['ant_ginemenarca'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ant_ginemenarca']);
       $sStyleReadLab_ant_ginemenarca = '';
       $sStyleReadInp_ant_ginemenarca = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ant_ginemenarca']) && $this->nmgp_cmp_hidden['ant_ginemenarca'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ant_ginemenarca" value="<?php echo $this->form_encode_input($ant_ginemenarca) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_ant_ginemenarca_label" id="hidden_field_label_ant_ginemenarca" style="<?php echo $sStyleHidden_ant_ginemenarca; ?>"><span id="id_label_ant_ginemenarca"><?php echo $this->nm_new_label['ant_ginemenarca']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['ant_ginemenarca']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['ant_ginemenarca'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></TD>
    <TD class="scFormDataOdd css_ant_ginemenarca_line" id="hidden_field_data_ant_ginemenarca" style="<?php echo $sStyleHidden_ant_ginemenarca; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ant_ginemenarca_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ant_ginemenarca"]) &&  $this->nmgp_cmp_readonly["ant_ginemenarca"] == "on") { 

 ?>
<input type="hidden" name="ant_ginemenarca" value="<?php echo $this->form_encode_input($ant_ginemenarca) . "\">" . $ant_ginemenarca . ""; ?>
<?php } else { ?>
<span id="id_read_on_ant_ginemenarca" class="sc-ui-readonly-ant_ginemenarca css_ant_ginemenarca_line" style="<?php echo $sStyleReadLab_ant_ginemenarca; ?>"><?php echo $this->ant_ginemenarca; ?></span><span id="id_read_off_ant_ginemenarca" class="css_read_off_ant_ginemenarca" style="white-space: nowrap;<?php echo $sStyleReadInp_ant_ginemenarca; ?>">
 <input class="sc-js-input scFormObjectOdd css_ant_ginemenarca_obj" style="" id="id_sc_field_ant_ginemenarca" type=text name="ant_ginemenarca" value="<?php echo $this->form_encode_input($ant_ginemenarca) ?>"
 size=3 alt="{datatype: 'integer', maxLength: 3, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['ant_ginemenarca']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['ant_ginemenarca']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['ant_ginemenarca']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ant_ginemenarca_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ant_ginemenarca_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ant_gineciclos']))
    {
        $this->nm_new_label['ant_gineciclos'] = "Ant Gineciclos";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ant_gineciclos = $this->ant_gineciclos;
   $sStyleHidden_ant_gineciclos = '';
   if (isset($this->nmgp_cmp_hidden['ant_gineciclos']) && $this->nmgp_cmp_hidden['ant_gineciclos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ant_gineciclos']);
       $sStyleHidden_ant_gineciclos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ant_gineciclos = 'display: none;';
   $sStyleReadInp_ant_gineciclos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ant_gineciclos']) && $this->nmgp_cmp_readonly['ant_gineciclos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ant_gineciclos']);
       $sStyleReadLab_ant_gineciclos = '';
       $sStyleReadInp_ant_gineciclos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ant_gineciclos']) && $this->nmgp_cmp_hidden['ant_gineciclos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ant_gineciclos" value="<?php echo $this->form_encode_input($ant_gineciclos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_ant_gineciclos_label" id="hidden_field_label_ant_gineciclos" style="<?php echo $sStyleHidden_ant_gineciclos; ?>"><span id="id_label_ant_gineciclos"><?php echo $this->nm_new_label['ant_gineciclos']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['ant_gineciclos']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['ant_gineciclos'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></TD>
    <TD class="scFormDataOdd css_ant_gineciclos_line" id="hidden_field_data_ant_gineciclos" style="<?php echo $sStyleHidden_ant_gineciclos; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ant_gineciclos_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ant_gineciclos"]) &&  $this->nmgp_cmp_readonly["ant_gineciclos"] == "on") { 

 ?>
<input type="hidden" name="ant_gineciclos" value="<?php echo $this->form_encode_input($ant_gineciclos) . "\">" . $ant_gineciclos . ""; ?>
<?php } else { ?>
<span id="id_read_on_ant_gineciclos" class="sc-ui-readonly-ant_gineciclos css_ant_gineciclos_line" style="<?php echo $sStyleReadLab_ant_gineciclos; ?>"><?php echo $this->ant_gineciclos; ?></span><span id="id_read_off_ant_gineciclos" class="css_read_off_ant_gineciclos" style="white-space: nowrap;<?php echo $sStyleReadInp_ant_gineciclos; ?>">
 <input class="sc-js-input scFormObjectOdd css_ant_gineciclos_obj" style="" id="id_sc_field_ant_gineciclos" type=text name="ant_gineciclos" value="<?php echo $this->form_encode_input($ant_gineciclos) ?>"
 size=3 alt="{datatype: 'integer', maxLength: 3, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['ant_gineciclos']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['ant_gineciclos']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['ant_gineciclos']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ant_gineciclos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ant_gineciclos_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ant_fur']))
    {
        $this->nm_new_label['ant_fur'] = "Ant Fur";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ant_fur = $this->ant_fur;
   $sStyleHidden_ant_fur = '';
   if (isset($this->nmgp_cmp_hidden['ant_fur']) && $this->nmgp_cmp_hidden['ant_fur'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ant_fur']);
       $sStyleHidden_ant_fur = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ant_fur = 'display: none;';
   $sStyleReadInp_ant_fur = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ant_fur']) && $this->nmgp_cmp_readonly['ant_fur'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ant_fur']);
       $sStyleReadLab_ant_fur = '';
       $sStyleReadInp_ant_fur = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ant_fur']) && $this->nmgp_cmp_hidden['ant_fur'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ant_fur" value="<?php echo $this->form_encode_input($ant_fur) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_ant_fur_label" id="hidden_field_label_ant_fur" style="<?php echo $sStyleHidden_ant_fur; ?>"><span id="id_label_ant_fur"><?php echo $this->nm_new_label['ant_fur']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['ant_fur']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['ant_fur'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></TD>
    <TD class="scFormDataOdd css_ant_fur_line" id="hidden_field_data_ant_fur" style="<?php echo $sStyleHidden_ant_fur; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ant_fur_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ant_fur"]) &&  $this->nmgp_cmp_readonly["ant_fur"] == "on") { 

 ?>
<input type="hidden" name="ant_fur" value="<?php echo $this->form_encode_input($ant_fur) . "\">" . $ant_fur . ""; ?>
<?php } else { ?>
<span id="id_read_on_ant_fur" class="sc-ui-readonly-ant_fur css_ant_fur_line" style="<?php echo $sStyleReadLab_ant_fur; ?>"><?php echo $this->ant_fur; ?></span><span id="id_read_off_ant_fur" class="css_read_off_ant_fur" style="white-space: nowrap;<?php echo $sStyleReadInp_ant_fur; ?>">
 <input class="sc-js-input scFormObjectOdd css_ant_fur_obj" style="" id="id_sc_field_ant_fur" type=text name="ant_fur" value="<?php echo $this->form_encode_input($ant_fur) ?>"
 size=3 alt="{datatype: 'integer', maxLength: 3, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['ant_fur']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['ant_fur']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['ant_fur']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ant_fur_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ant_fur_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ant_gineplanifica']))
    {
        $this->nm_new_label['ant_gineplanifica'] = "Ant Gineplanifica";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ant_gineplanifica = $this->ant_gineplanifica;
   $sStyleHidden_ant_gineplanifica = '';
   if (isset($this->nmgp_cmp_hidden['ant_gineplanifica']) && $this->nmgp_cmp_hidden['ant_gineplanifica'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ant_gineplanifica']);
       $sStyleHidden_ant_gineplanifica = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ant_gineplanifica = 'display: none;';
   $sStyleReadInp_ant_gineplanifica = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ant_gineplanifica']) && $this->nmgp_cmp_readonly['ant_gineplanifica'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ant_gineplanifica']);
       $sStyleReadLab_ant_gineplanifica = '';
       $sStyleReadInp_ant_gineplanifica = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ant_gineplanifica']) && $this->nmgp_cmp_hidden['ant_gineplanifica'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ant_gineplanifica" value="<?php echo $this->form_encode_input($ant_gineplanifica) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_ant_gineplanifica_label" id="hidden_field_label_ant_gineplanifica" style="<?php echo $sStyleHidden_ant_gineplanifica; ?>"><span id="id_label_ant_gineplanifica"><?php echo $this->nm_new_label['ant_gineplanifica']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['ant_gineplanifica']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['ant_gineplanifica'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></TD>
    <TD class="scFormDataOdd css_ant_gineplanifica_line" id="hidden_field_data_ant_gineplanifica" style="<?php echo $sStyleHidden_ant_gineplanifica; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ant_gineplanifica_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ant_gineplanifica"]) &&  $this->nmgp_cmp_readonly["ant_gineplanifica"] == "on") { 

 ?>
<input type="hidden" name="ant_gineplanifica" value="<?php echo $this->form_encode_input($ant_gineplanifica) . "\">" . $ant_gineplanifica . ""; ?>
<?php } else { ?>
<span id="id_read_on_ant_gineplanifica" class="sc-ui-readonly-ant_gineplanifica css_ant_gineplanifica_line" style="<?php echo $sStyleReadLab_ant_gineplanifica; ?>"><?php echo $this->ant_gineplanifica; ?></span><span id="id_read_off_ant_gineplanifica" class="css_read_off_ant_gineplanifica" style="white-space: nowrap;<?php echo $sStyleReadInp_ant_gineplanifica; ?>">
 <input class="sc-js-input scFormObjectOdd css_ant_gineplanifica_obj" style="" id="id_sc_field_ant_gineplanifica" type=text name="ant_gineplanifica" value="<?php echo $this->form_encode_input($ant_gineplanifica) ?>"
 size=3 alt="{datatype: 'integer', maxLength: 3, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['ant_gineplanifica']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['ant_gineplanifica']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['ant_gineplanifica']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ant_gineplanifica_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ant_gineplanifica_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['obs_gestaciones']))
    {
        $this->nm_new_label['obs_gestaciones'] = "Obs Gestaciones";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $obs_gestaciones = $this->obs_gestaciones;
   $sStyleHidden_obs_gestaciones = '';
   if (isset($this->nmgp_cmp_hidden['obs_gestaciones']) && $this->nmgp_cmp_hidden['obs_gestaciones'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['obs_gestaciones']);
       $sStyleHidden_obs_gestaciones = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_obs_gestaciones = 'display: none;';
   $sStyleReadInp_obs_gestaciones = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['obs_gestaciones']) && $this->nmgp_cmp_readonly['obs_gestaciones'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['obs_gestaciones']);
       $sStyleReadLab_obs_gestaciones = '';
       $sStyleReadInp_obs_gestaciones = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['obs_gestaciones']) && $this->nmgp_cmp_hidden['obs_gestaciones'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="obs_gestaciones" value="<?php echo $this->form_encode_input($obs_gestaciones) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_obs_gestaciones_label" id="hidden_field_label_obs_gestaciones" style="<?php echo $sStyleHidden_obs_gestaciones; ?>"><span id="id_label_obs_gestaciones"><?php echo $this->nm_new_label['obs_gestaciones']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['obs_gestaciones']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['obs_gestaciones'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></TD>
    <TD class="scFormDataOdd css_obs_gestaciones_line" id="hidden_field_data_obs_gestaciones" style="<?php echo $sStyleHidden_obs_gestaciones; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_obs_gestaciones_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["obs_gestaciones"]) &&  $this->nmgp_cmp_readonly["obs_gestaciones"] == "on") { 

 ?>
<input type="hidden" name="obs_gestaciones" value="<?php echo $this->form_encode_input($obs_gestaciones) . "\">" . $obs_gestaciones . ""; ?>
<?php } else { ?>
<span id="id_read_on_obs_gestaciones" class="sc-ui-readonly-obs_gestaciones css_obs_gestaciones_line" style="<?php echo $sStyleReadLab_obs_gestaciones; ?>"><?php echo $this->obs_gestaciones; ?></span><span id="id_read_off_obs_gestaciones" class="css_read_off_obs_gestaciones" style="white-space: nowrap;<?php echo $sStyleReadInp_obs_gestaciones; ?>">
 <input class="sc-js-input scFormObjectOdd css_obs_gestaciones_obj" style="" id="id_sc_field_obs_gestaciones" type=text name="obs_gestaciones" value="<?php echo $this->form_encode_input($obs_gestaciones) ?>"
 size=3 alt="{datatype: 'integer', maxLength: 3, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['obs_gestaciones']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['obs_gestaciones']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['obs_gestaciones']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_obs_gestaciones_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_obs_gestaciones_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['obs_partos']))
    {
        $this->nm_new_label['obs_partos'] = "Obs Partos";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $obs_partos = $this->obs_partos;
   $sStyleHidden_obs_partos = '';
   if (isset($this->nmgp_cmp_hidden['obs_partos']) && $this->nmgp_cmp_hidden['obs_partos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['obs_partos']);
       $sStyleHidden_obs_partos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_obs_partos = 'display: none;';
   $sStyleReadInp_obs_partos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['obs_partos']) && $this->nmgp_cmp_readonly['obs_partos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['obs_partos']);
       $sStyleReadLab_obs_partos = '';
       $sStyleReadInp_obs_partos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['obs_partos']) && $this->nmgp_cmp_hidden['obs_partos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="obs_partos" value="<?php echo $this->form_encode_input($obs_partos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_obs_partos_label" id="hidden_field_label_obs_partos" style="<?php echo $sStyleHidden_obs_partos; ?>"><span id="id_label_obs_partos"><?php echo $this->nm_new_label['obs_partos']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['obs_partos']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['obs_partos'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></TD>
    <TD class="scFormDataOdd css_obs_partos_line" id="hidden_field_data_obs_partos" style="<?php echo $sStyleHidden_obs_partos; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_obs_partos_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["obs_partos"]) &&  $this->nmgp_cmp_readonly["obs_partos"] == "on") { 

 ?>
<input type="hidden" name="obs_partos" value="<?php echo $this->form_encode_input($obs_partos) . "\">" . $obs_partos . ""; ?>
<?php } else { ?>
<span id="id_read_on_obs_partos" class="sc-ui-readonly-obs_partos css_obs_partos_line" style="<?php echo $sStyleReadLab_obs_partos; ?>"><?php echo $this->obs_partos; ?></span><span id="id_read_off_obs_partos" class="css_read_off_obs_partos" style="white-space: nowrap;<?php echo $sStyleReadInp_obs_partos; ?>">
 <input class="sc-js-input scFormObjectOdd css_obs_partos_obj" style="" id="id_sc_field_obs_partos" type=text name="obs_partos" value="<?php echo $this->form_encode_input($obs_partos) ?>"
 size=3 alt="{datatype: 'integer', maxLength: 3, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['obs_partos']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['obs_partos']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['obs_partos']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_obs_partos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_obs_partos_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['obs_cesareas']))
    {
        $this->nm_new_label['obs_cesareas'] = "Obs Cesareas";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $obs_cesareas = $this->obs_cesareas;
   $sStyleHidden_obs_cesareas = '';
   if (isset($this->nmgp_cmp_hidden['obs_cesareas']) && $this->nmgp_cmp_hidden['obs_cesareas'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['obs_cesareas']);
       $sStyleHidden_obs_cesareas = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_obs_cesareas = 'display: none;';
   $sStyleReadInp_obs_cesareas = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['obs_cesareas']) && $this->nmgp_cmp_readonly['obs_cesareas'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['obs_cesareas']);
       $sStyleReadLab_obs_cesareas = '';
       $sStyleReadInp_obs_cesareas = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['obs_cesareas']) && $this->nmgp_cmp_hidden['obs_cesareas'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="obs_cesareas" value="<?php echo $this->form_encode_input($obs_cesareas) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_obs_cesareas_label" id="hidden_field_label_obs_cesareas" style="<?php echo $sStyleHidden_obs_cesareas; ?>"><span id="id_label_obs_cesareas"><?php echo $this->nm_new_label['obs_cesareas']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['obs_cesareas']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['obs_cesareas'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></TD>
    <TD class="scFormDataOdd css_obs_cesareas_line" id="hidden_field_data_obs_cesareas" style="<?php echo $sStyleHidden_obs_cesareas; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_obs_cesareas_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["obs_cesareas"]) &&  $this->nmgp_cmp_readonly["obs_cesareas"] == "on") { 

 ?>
<input type="hidden" name="obs_cesareas" value="<?php echo $this->form_encode_input($obs_cesareas) . "\">" . $obs_cesareas . ""; ?>
<?php } else { ?>
<span id="id_read_on_obs_cesareas" class="sc-ui-readonly-obs_cesareas css_obs_cesareas_line" style="<?php echo $sStyleReadLab_obs_cesareas; ?>"><?php echo $this->obs_cesareas; ?></span><span id="id_read_off_obs_cesareas" class="css_read_off_obs_cesareas" style="white-space: nowrap;<?php echo $sStyleReadInp_obs_cesareas; ?>">
 <input class="sc-js-input scFormObjectOdd css_obs_cesareas_obj" style="" id="id_sc_field_obs_cesareas" type=text name="obs_cesareas" value="<?php echo $this->form_encode_input($obs_cesareas) ?>"
 size=3 alt="{datatype: 'integer', maxLength: 3, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['obs_cesareas']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['obs_cesareas']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['obs_cesareas']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_obs_cesareas_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_obs_cesareas_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['obs_upn']))
    {
        $this->nm_new_label['obs_upn'] = "Obs Upn";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $obs_upn = $this->obs_upn;
   $sStyleHidden_obs_upn = '';
   if (isset($this->nmgp_cmp_hidden['obs_upn']) && $this->nmgp_cmp_hidden['obs_upn'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['obs_upn']);
       $sStyleHidden_obs_upn = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_obs_upn = 'display: none;';
   $sStyleReadInp_obs_upn = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['obs_upn']) && $this->nmgp_cmp_readonly['obs_upn'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['obs_upn']);
       $sStyleReadLab_obs_upn = '';
       $sStyleReadInp_obs_upn = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['obs_upn']) && $this->nmgp_cmp_hidden['obs_upn'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="obs_upn" value="<?php echo $this->form_encode_input($obs_upn) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_obs_upn_label" id="hidden_field_label_obs_upn" style="<?php echo $sStyleHidden_obs_upn; ?>"><span id="id_label_obs_upn"><?php echo $this->nm_new_label['obs_upn']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['obs_upn']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['obs_upn'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></TD>
    <TD class="scFormDataOdd css_obs_upn_line" id="hidden_field_data_obs_upn" style="<?php echo $sStyleHidden_obs_upn; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_obs_upn_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["obs_upn"]) &&  $this->nmgp_cmp_readonly["obs_upn"] == "on") { 

 ?>
<input type="hidden" name="obs_upn" value="<?php echo $this->form_encode_input($obs_upn) . "\">" . $obs_upn . ""; ?>
<?php } else { ?>
<span id="id_read_on_obs_upn" class="sc-ui-readonly-obs_upn css_obs_upn_line" style="<?php echo $sStyleReadLab_obs_upn; ?>"><?php echo $this->obs_upn; ?></span><span id="id_read_off_obs_upn" class="css_read_off_obs_upn" style="white-space: nowrap;<?php echo $sStyleReadInp_obs_upn; ?>">
 <input class="sc-js-input scFormObjectOdd css_obs_upn_obj" style="" id="id_sc_field_obs_upn" type=text name="obs_upn" value="<?php echo $this->form_encode_input($obs_upn) ?>"
 size=3 alt="{datatype: 'integer', maxLength: 3, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['obs_upn']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['obs_upn']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['obs_upn']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_obs_upn_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_obs_upn_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['obs_hijosvivos']))
    {
        $this->nm_new_label['obs_hijosvivos'] = "Obs Hijosvivos";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $obs_hijosvivos = $this->obs_hijosvivos;
   $sStyleHidden_obs_hijosvivos = '';
   if (isset($this->nmgp_cmp_hidden['obs_hijosvivos']) && $this->nmgp_cmp_hidden['obs_hijosvivos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['obs_hijosvivos']);
       $sStyleHidden_obs_hijosvivos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_obs_hijosvivos = 'display: none;';
   $sStyleReadInp_obs_hijosvivos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['obs_hijosvivos']) && $this->nmgp_cmp_readonly['obs_hijosvivos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['obs_hijosvivos']);
       $sStyleReadLab_obs_hijosvivos = '';
       $sStyleReadInp_obs_hijosvivos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['obs_hijosvivos']) && $this->nmgp_cmp_hidden['obs_hijosvivos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="obs_hijosvivos" value="<?php echo $this->form_encode_input($obs_hijosvivos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_obs_hijosvivos_label" id="hidden_field_label_obs_hijosvivos" style="<?php echo $sStyleHidden_obs_hijosvivos; ?>"><span id="id_label_obs_hijosvivos"><?php echo $this->nm_new_label['obs_hijosvivos']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['obs_hijosvivos']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['obs_hijosvivos'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></TD>
    <TD class="scFormDataOdd css_obs_hijosvivos_line" id="hidden_field_data_obs_hijosvivos" style="<?php echo $sStyleHidden_obs_hijosvivos; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_obs_hijosvivos_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["obs_hijosvivos"]) &&  $this->nmgp_cmp_readonly["obs_hijosvivos"] == "on") { 

 ?>
<input type="hidden" name="obs_hijosvivos" value="<?php echo $this->form_encode_input($obs_hijosvivos) . "\">" . $obs_hijosvivos . ""; ?>
<?php } else { ?>
<span id="id_read_on_obs_hijosvivos" class="sc-ui-readonly-obs_hijosvivos css_obs_hijosvivos_line" style="<?php echo $sStyleReadLab_obs_hijosvivos; ?>"><?php echo $this->obs_hijosvivos; ?></span><span id="id_read_off_obs_hijosvivos" class="css_read_off_obs_hijosvivos" style="white-space: nowrap;<?php echo $sStyleReadInp_obs_hijosvivos; ?>">
 <input class="sc-js-input scFormObjectOdd css_obs_hijosvivos_obj" style="" id="id_sc_field_obs_hijosvivos" type=text name="obs_hijosvivos" value="<?php echo $this->form_encode_input($obs_hijosvivos) ?>"
 size=3 alt="{datatype: 'integer', maxLength: 3, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['obs_hijosvivos']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['obs_hijosvivos']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['obs_hijosvivos']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_obs_hijosvivos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_obs_hijosvivos_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['otros_fuma']))
    {
        $this->nm_new_label['otros_fuma'] = "Otros Fuma";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $otros_fuma = $this->otros_fuma;
   $sStyleHidden_otros_fuma = '';
   if (isset($this->nmgp_cmp_hidden['otros_fuma']) && $this->nmgp_cmp_hidden['otros_fuma'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['otros_fuma']);
       $sStyleHidden_otros_fuma = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_otros_fuma = 'display: none;';
   $sStyleReadInp_otros_fuma = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['otros_fuma']) && $this->nmgp_cmp_readonly['otros_fuma'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['otros_fuma']);
       $sStyleReadLab_otros_fuma = '';
       $sStyleReadInp_otros_fuma = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['otros_fuma']) && $this->nmgp_cmp_hidden['otros_fuma'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="otros_fuma" value="<?php echo $this->form_encode_input($otros_fuma) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_otros_fuma_label" id="hidden_field_label_otros_fuma" style="<?php echo $sStyleHidden_otros_fuma; ?>"><span id="id_label_otros_fuma"><?php echo $this->nm_new_label['otros_fuma']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['otros_fuma']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['otros_fuma'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></TD>
    <TD class="scFormDataOdd css_otros_fuma_line" id="hidden_field_data_otros_fuma" style="<?php echo $sStyleHidden_otros_fuma; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_otros_fuma_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["otros_fuma"]) &&  $this->nmgp_cmp_readonly["otros_fuma"] == "on") { 

 ?>
<input type="hidden" name="otros_fuma" value="<?php echo $this->form_encode_input($otros_fuma) . "\">" . $otros_fuma . ""; ?>
<?php } else { ?>
<span id="id_read_on_otros_fuma" class="sc-ui-readonly-otros_fuma css_otros_fuma_line" style="<?php echo $sStyleReadLab_otros_fuma; ?>"><?php echo $this->otros_fuma; ?></span><span id="id_read_off_otros_fuma" class="css_read_off_otros_fuma" style="white-space: nowrap;<?php echo $sStyleReadInp_otros_fuma; ?>">
 <input class="sc-js-input scFormObjectOdd css_otros_fuma_obj" style="" id="id_sc_field_otros_fuma" type=text name="otros_fuma" value="<?php echo $this->form_encode_input($otros_fuma) ?>"
 size=3 alt="{datatype: 'integer', maxLength: 3, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['otros_fuma']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['otros_fuma']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['otros_fuma']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_otros_fuma_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_otros_fuma_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['otros_psicoactivas']))
    {
        $this->nm_new_label['otros_psicoactivas'] = "Otros Psicoactivas";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $otros_psicoactivas = $this->otros_psicoactivas;
   $sStyleHidden_otros_psicoactivas = '';
   if (isset($this->nmgp_cmp_hidden['otros_psicoactivas']) && $this->nmgp_cmp_hidden['otros_psicoactivas'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['otros_psicoactivas']);
       $sStyleHidden_otros_psicoactivas = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_otros_psicoactivas = 'display: none;';
   $sStyleReadInp_otros_psicoactivas = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['otros_psicoactivas']) && $this->nmgp_cmp_readonly['otros_psicoactivas'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['otros_psicoactivas']);
       $sStyleReadLab_otros_psicoactivas = '';
       $sStyleReadInp_otros_psicoactivas = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['otros_psicoactivas']) && $this->nmgp_cmp_hidden['otros_psicoactivas'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="otros_psicoactivas" value="<?php echo $this->form_encode_input($otros_psicoactivas) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_otros_psicoactivas_label" id="hidden_field_label_otros_psicoactivas" style="<?php echo $sStyleHidden_otros_psicoactivas; ?>"><span id="id_label_otros_psicoactivas"><?php echo $this->nm_new_label['otros_psicoactivas']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['otros_psicoactivas']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['otros_psicoactivas'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></TD>
    <TD class="scFormDataOdd css_otros_psicoactivas_line" id="hidden_field_data_otros_psicoactivas" style="<?php echo $sStyleHidden_otros_psicoactivas; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_otros_psicoactivas_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["otros_psicoactivas"]) &&  $this->nmgp_cmp_readonly["otros_psicoactivas"] == "on") { 

 ?>
<input type="hidden" name="otros_psicoactivas" value="<?php echo $this->form_encode_input($otros_psicoactivas) . "\">" . $otros_psicoactivas . ""; ?>
<?php } else { ?>
<span id="id_read_on_otros_psicoactivas" class="sc-ui-readonly-otros_psicoactivas css_otros_psicoactivas_line" style="<?php echo $sStyleReadLab_otros_psicoactivas; ?>"><?php echo $this->otros_psicoactivas; ?></span><span id="id_read_off_otros_psicoactivas" class="css_read_off_otros_psicoactivas" style="white-space: nowrap;<?php echo $sStyleReadInp_otros_psicoactivas; ?>">
 <input class="sc-js-input scFormObjectOdd css_otros_psicoactivas_obj" style="" id="id_sc_field_otros_psicoactivas" type=text name="otros_psicoactivas" value="<?php echo $this->form_encode_input($otros_psicoactivas) ?>"
 size=3 alt="{datatype: 'integer', maxLength: 3, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['otros_psicoactivas']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['otros_psicoactivas']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['otros_psicoactivas']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_otros_psicoactivas_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_otros_psicoactivas_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['url_telemedicina']))
    {
        $this->nm_new_label['url_telemedicina'] = "Url Telemedicina";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $url_telemedicina = $this->url_telemedicina;
   $sStyleHidden_url_telemedicina = '';
   if (isset($this->nmgp_cmp_hidden['url_telemedicina']) && $this->nmgp_cmp_hidden['url_telemedicina'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['url_telemedicina']);
       $sStyleHidden_url_telemedicina = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_url_telemedicina = 'display: none;';
   $sStyleReadInp_url_telemedicina = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['url_telemedicina']) && $this->nmgp_cmp_readonly['url_telemedicina'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['url_telemedicina']);
       $sStyleReadLab_url_telemedicina = '';
       $sStyleReadInp_url_telemedicina = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['url_telemedicina']) && $this->nmgp_cmp_hidden['url_telemedicina'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="url_telemedicina" value="<?php echo $this->form_encode_input($url_telemedicina) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_url_telemedicina_label" id="hidden_field_label_url_telemedicina" style="<?php echo $sStyleHidden_url_telemedicina; ?>"><span id="id_label_url_telemedicina"><?php echo $this->nm_new_label['url_telemedicina']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['url_telemedicina']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['php_cmp_required']['url_telemedicina'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></TD>
    <TD class="scFormDataOdd css_url_telemedicina_line" id="hidden_field_data_url_telemedicina" style="<?php echo $sStyleHidden_url_telemedicina; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_url_telemedicina_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["url_telemedicina"]) &&  $this->nmgp_cmp_readonly["url_telemedicina"] == "on") { 

 ?>
<input type="hidden" name="url_telemedicina" value="<?php echo $this->form_encode_input($url_telemedicina) . "\">" . $url_telemedicina . ""; ?>
<?php } else { ?>
<span id="id_read_on_url_telemedicina" class="sc-ui-readonly-url_telemedicina css_url_telemedicina_line" style="<?php echo $sStyleReadLab_url_telemedicina; ?>"><?php echo $this->url_telemedicina; ?></span><span id="id_read_off_url_telemedicina" class="css_read_off_url_telemedicina" style="white-space: nowrap;<?php echo $sStyleReadInp_url_telemedicina; ?>">
 <input class="sc-js-input scFormObjectOdd css_url_telemedicina_obj" style="" id="id_sc_field_url_telemedicina" type=text name="url_telemedicina" value="<?php echo $this->form_encode_input($url_telemedicina) ?>"
 size=50 maxlength=100 alt="{datatype: 'text', maxLength: 100, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_url_telemedicina_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_url_telemedicina_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } ?>
   </td></tr></table>
   </tr>
</TABLE></div><!-- bloco_f -->
</td></tr>
<tr id="sc-id-required-row"><td class="scFormPageText">
<span class="scFormRequiredOddColor">* <?php echo $this->Ini->Nm_lang['lang_othr_reqr']; ?></span>
</td></tr> 
<tr><td>
<?php
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['run_iframe'] != "R")
{
    $NM_btn = false;
?> 
     </td> 
     <td nowrap align="center" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['first'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "binicio", "scBtnFn_sys_format_ini()", "scBtnFn_sys_format_ini()", "sc_b_ini_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-5", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['last'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bfinal", "scBtnFn_sys_format_fim()", "scBtnFn_sys_format_fim()", "sc_b_fim_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-6", "", "");?>
 
<?php
        $NM_btn = true;
    }
?> 
     </td> 
     <td nowrap align="right" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
    if (isset($this->NMSC_modal) && $this->NMSC_modal == "ok") {
        $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai_modal()", "scBtnFn_sys_format_sai_modal()", "sc_b_sai_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-7", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['run_iframe'] != "R")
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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("form_gs_preconfiguracion");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("form_gs_preconfiguracion");
 parent.scAjaxDetailHeight("form_gs_preconfiguracion", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("form_gs_preconfiguracion", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("form_gs_preconfiguracion", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['sc_modal'])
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
	function scBtnFn_sys_format_inc() {
		if ($("#sc_b_new_t.sc-unique-btn-1").length && $("#sc_b_new_t.sc-unique-btn-1").is(":visible")) {
			nm_move ('novo');
			 return;
		}
		if ($("#sc_b_ins_t.sc-unique-btn-2").length && $("#sc_b_ins_t.sc-unique-btn-2").is(":visible")) {
			nm_atualiza ('incluir');
			 return;
		}
	}
	function scBtnFn_sys_format_cnl() {
		if ($("#sc_b_sai_t.sc-unique-btn-3").length && $("#sc_b_sai_t.sc-unique-btn-3").is(":visible")) {
			<?php echo $this->NM_cancel_insert_new ?> document.F5.submit();
			 return;
		}
	}
	function scBtnFn_sys_format_alt() {
		if ($("#sc_b_upd_t.sc-unique-btn-4").length && $("#sc_b_upd_t.sc-unique-btn-4").is(":visible")) {
			nm_atualiza ('alterar');
			 return;
		}
	}
	function scBtnFn_sys_format_ini() {
		if ($("#sc_b_ini_b.sc-unique-btn-5").length && $("#sc_b_ini_b.sc-unique-btn-5").is(":visible")) {
			nm_move ('inicio');
			 return;
		}
	}
	function scBtnFn_sys_format_fim() {
		if ($("#sc_b_fim_b.sc-unique-btn-6").length && $("#sc_b_fim_b.sc-unique-btn-6").is(":visible")) {
			nm_move ('final');
			 return;
		}
	}
	function scBtnFn_sys_format_sai_modal() {
		if ($("#sc_b_sai_b.sc-unique-btn-7").length && $("#sc_b_sai_b.sc-unique-btn-7").is(":visible")) {
			document.F6.action='<?php echo $nm_url_saida; ?>'; document.F6.submit(); return false;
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
<span id="sc-id-mobile-in"><?php echo $this->Ini->Nm_lang['lang_version_mobile']; ?></span>
<?php
       }
?>
<?php
$_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['buttonStatus'] = $this->nmgp_botoes;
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
