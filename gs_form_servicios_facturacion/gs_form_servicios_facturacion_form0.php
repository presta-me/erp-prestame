<?php
class gs_form_servicios_facturacion_form extends gs_form_servicios_facturacion_apl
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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmi_title'] . " gs_servicios_facturacion"); } else { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmu_title'] . " gs_servicios_facturacion"); } ?></TITLE>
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
if ($this->Embutida_form && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_servicios_facturacion']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_servicios_facturacion']['sc_modal'] && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_servicios_facturacion']['sc_redir_atualiz']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_servicios_facturacion']['sc_redir_atualiz'] == 'ok')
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
<link rel="stylesheet" href="<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/select2/css/select2.min.css" type="text/css" />
<script type="text/javascript" src="<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/select2/js/select2.full.min.js"></script>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>scInput.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.scInput.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.scInput2.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.fieldSelection.js"></SCRIPT>
 <?php
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_servicios_facturacion']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>gs_form_servicios_facturacion/gs_form_servicios_facturacion_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("gs_form_servicios_facturacion_sajax_js.php");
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
function navpage_atualiza(str_navpage)
{
    if (document.getElementById("sc_b_navpage_b")) document.getElementById("sc_b_navpage_b").innerHTML = str_navpage;
}
<?php

include_once('gs_form_servicios_facturacion_jquery.php');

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
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_servicios_facturacion']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_servicios_facturacion']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_servicios_facturacion']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_servicios_facturacion']['recarga'];
}
if ('novo' == $opcao_botoes && $this->Embutida_form)
{
    $opcao_botoes = 'inicio';
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_servicios_facturacion']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_servicios_facturacion']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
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
 include_once("gs_form_servicios_facturacion_js0.php");
?>
<script type="text/javascript"> 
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
$_SESSION['scriptcase']['error_span_title']['gs_form_servicios_facturacion'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['gs_form_servicios_facturacion'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_servicios_facturacion']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_servicios_facturacion']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_servicios_facturacion']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_servicios_facturacion']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_servicios_facturacion']['dashboard_info']['maximized']))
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
        	<td id="lin1_col1" class="scFormHeaderFont"><span><?php if ($this->nmgp_opcao == "novo") { echo "" . $this->Ini->Nm_lang['lang_othr_frmi_title'] . " gs_servicios_facturacion"; } else { echo "" . $this->Ini->Nm_lang['lang_othr_frmu_title'] . " gs_servicios_facturacion"; } ?></span></td>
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
  if ($this->nmgp_form_empty)
  {
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_servicios_facturacion']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_servicios_facturacion']['empty_filter'] = true;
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
   if (!isset($this->nmgp_cmp_hidden['id_servicio_']))
   {
       $this->nmgp_cmp_hidden['id_servicio_'] = 'off';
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


    ?>

    <TD class="scFormLabelOddMult" style="display: none;" <?php echo $Col_span ?>> &nbsp; </TD>
   
   <?php if ($this->Embutida_form && $this->nmgp_botoes['insert'] == "on") {?>
    <TD class="scFormLabelOddMult"  width="10">  </TD>
   <?php }?>
   <?php if ($this->Embutida_form && $this->nmgp_botoes['insert'] != "on") {?>
    <TD class="scFormLabelOddMult"  width="10"> &nbsp; </TD>
   <?php }?>
   <?php if (isset($this->nmgp_cmp_hidden['articulo_']) && $this->nmgp_cmp_hidden['articulo_'] == 'off') { $sStyleHidden_articulo_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['articulo_']) || $this->nmgp_cmp_hidden['articulo_'] == 'on') {
      if (!isset($this->nm_new_label['articulo_'])) {
          $this->nm_new_label['articulo_'] = "Item"; } ?>

    <TD class="scFormLabelOddMult css_articulo__label" id="hidden_field_label_articulo_" style="<?php echo $sStyleHidden_articulo_; ?>" > <?php echo $this->nm_new_label['articulo_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['cant_']) && $this->nmgp_cmp_hidden['cant_'] == 'off') { $sStyleHidden_cant_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['cant_']) || $this->nmgp_cmp_hidden['cant_'] == 'on') {
      if (!isset($this->nm_new_label['cant_'])) {
          $this->nm_new_label['cant_'] = "Cantidad"; } ?>

    <TD class="scFormLabelOddMult css_cant__label" id="hidden_field_label_cant_" style="<?php echo $sStyleHidden_cant_; ?>" > <?php echo $this->nm_new_label['cant_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['precio_venta_']) && $this->nmgp_cmp_hidden['precio_venta_'] == 'off') { $sStyleHidden_precio_venta_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['precio_venta_']) || $this->nmgp_cmp_hidden['precio_venta_'] == 'on') {
      if (!isset($this->nm_new_label['precio_venta_'])) {
          $this->nm_new_label['precio_venta_'] = "Precio Venta"; } ?>

    <TD class="scFormLabelOddMult css_precio_venta__label" id="hidden_field_label_precio_venta_" style="<?php echo $sStyleHidden_precio_venta_; ?>" > <?php echo $this->nm_new_label['precio_venta_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['dscto_apli_']) && $this->nmgp_cmp_hidden['dscto_apli_'] == 'off') { $sStyleHidden_dscto_apli_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['dscto_apli_']) || $this->nmgp_cmp_hidden['dscto_apli_'] == 'on') {
      if (!isset($this->nm_new_label['dscto_apli_'])) {
          $this->nm_new_label['dscto_apli_'] = "Descuento"; } ?>

    <TD class="scFormLabelOddMult css_dscto_apli__label" id="hidden_field_label_dscto_apli_" style="<?php echo $sStyleHidden_dscto_apli_; ?>" > <?php echo $this->nm_new_label['dscto_apli_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['iva_']) && $this->nmgp_cmp_hidden['iva_'] == 'off') { $sStyleHidden_iva_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['iva_']) || $this->nmgp_cmp_hidden['iva_'] == 'on') {
      if (!isset($this->nm_new_label['iva_'])) {
          $this->nm_new_label['iva_'] = "IVA"; } ?>

    <TD class="scFormLabelOddMult css_iva__label" id="hidden_field_label_iva_" style="<?php echo $sStyleHidden_iva_; ?>" > <?php echo $this->nm_new_label['iva_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['preciofinal_']) && $this->nmgp_cmp_hidden['preciofinal_'] == 'off') { $sStyleHidden_preciofinal_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['preciofinal_']) || $this->nmgp_cmp_hidden['preciofinal_'] == 'on') {
      if (!isset($this->nm_new_label['preciofinal_'])) {
          $this->nm_new_label['preciofinal_'] = "Precio Final"; } ?>

    <TD class="scFormLabelOddMult css_preciofinal__label" id="hidden_field_label_preciofinal_" style="<?php echo $sStyleHidden_preciofinal_; ?>" > <?php echo $this->nm_new_label['preciofinal_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if ((!isset($this->nmgp_cmp_hidden['id_servicio_']) || $this->nmgp_cmp_hidden['id_servicio_'] == 'on') && ((isset($this->Embutida_form) && $this->Embutida_form) || ($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir"))) { 
      if (!isset($this->nm_new_label['id_servicio_'])) {
          $this->nm_new_label['id_servicio_'] = "Id Servicio"; } ?>

    <TD class="scFormLabelOddMult css_id_servicio__label" id="hidden_field_label_id_servicio_" style="<?php echo $sStyleHidden_id_servicio_; ?>" > <?php echo $this->nm_new_label['id_servicio_'] ?> </TD>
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
       $iStart = sizeof($this->form_vert_gs_form_servicios_facturacion);
       $guarda_nmgp_opcao = $this->nmgp_opcao;
       $guarda_form_vert_gs_form_servicios_facturacion = $this->form_vert_gs_form_servicios_facturacion;
       $this->nmgp_opcao = 'novo';
   } 
   if ($this->Embutida_form && empty($this->form_vert_gs_form_servicios_facturacion))
   {
       $sc_seq_vert = 0;
   }
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['id_servicio_']))
           {
               $this->nmgp_cmp_readonly['id_servicio_'] = 'on';
           }
   foreach ($this->form_vert_gs_form_servicios_facturacion as $sc_seq_vert => $sc_lixo)
   {
       $this->loadRecordState($sc_seq_vert);
       $this->id_agenda_ = $this->form_vert_gs_form_servicios_facturacion[$sc_seq_vert]['id_agenda_'];
       $this->id_cliente_ = $this->form_vert_gs_form_servicios_facturacion[$sc_seq_vert]['id_cliente_'];
       $this->id_convenio_ = $this->form_vert_gs_form_servicios_facturacion[$sc_seq_vert]['id_convenio_'];
       $this->iva_valor_ = $this->form_vert_gs_form_servicios_facturacion[$sc_seq_vert]['iva_valor_'];
       $this->nombre_ = $this->form_vert_gs_form_servicios_facturacion[$sc_seq_vert]['nombre_'];
       $this->refe_ = $this->form_vert_gs_form_servicios_facturacion[$sc_seq_vert]['refe_'];
       $this->precio_venta_factura_ = $this->form_vert_gs_form_servicios_facturacion[$sc_seq_vert]['precio_venta_factura_'];
       if (isset($this->Embutida_ronly) && $this->Embutida_ronly && !$Line_Add)
       {
           $this->nmgp_cmp_readonly['articulo_'] = true;
           $this->nmgp_cmp_readonly['cant_'] = true;
           $this->nmgp_cmp_readonly['precio_venta_'] = true;
           $this->nmgp_cmp_readonly['dscto_apli_'] = true;
           $this->nmgp_cmp_readonly['iva_'] = true;
           $this->nmgp_cmp_readonly['preciofinal_'] = true;
           $this->nmgp_cmp_readonly['id_servicio_'] = true;
       }
       elseif ($Line_Add)
       {
           if (!isset($this->nmgp_cmp_readonly['articulo_']) || $this->nmgp_cmp_readonly['articulo_'] != "on") {$this->nmgp_cmp_readonly['articulo_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['cant_']) || $this->nmgp_cmp_readonly['cant_'] != "on") {$this->nmgp_cmp_readonly['cant_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['precio_venta_']) || $this->nmgp_cmp_readonly['precio_venta_'] != "on") {$this->nmgp_cmp_readonly['precio_venta_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['dscto_apli_']) || $this->nmgp_cmp_readonly['dscto_apli_'] != "on") {$this->nmgp_cmp_readonly['dscto_apli_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['iva_']) || $this->nmgp_cmp_readonly['iva_'] != "on") {$this->nmgp_cmp_readonly['iva_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['preciofinal_']) || $this->nmgp_cmp_readonly['preciofinal_'] != "on") {$this->nmgp_cmp_readonly['preciofinal_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['id_servicio_']) || $this->nmgp_cmp_readonly['id_servicio_'] != "on") {$this->nmgp_cmp_readonly['id_servicio_'] = false;}
       }
            if (isset($this->form_vert_form_preenchimento[$sc_seq_vert])) {
              foreach ($this->form_vert_form_preenchimento[$sc_seq_vert] as $sCmpNome => $mCmpVal)
              {
                  eval("\$this->" . $sCmpNome . " = \$mCmpVal;");
              }
            }
        $this->articulo_ = $this->form_vert_gs_form_servicios_facturacion[$sc_seq_vert]['articulo_']; 
       $articulo_ = $this->articulo_; 
       $sStyleHidden_articulo_ = '';
       if (isset($sCheckRead_articulo_))
       {
           unset($sCheckRead_articulo_);
       }
       if (isset($this->nmgp_cmp_readonly['articulo_']))
       {
           $sCheckRead_articulo_ = $this->nmgp_cmp_readonly['articulo_'];
       }
       if (isset($this->nmgp_cmp_hidden['articulo_']) && $this->nmgp_cmp_hidden['articulo_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['articulo_']);
           $sStyleHidden_articulo_ = 'display: none;';
       }
       $bTestReadOnly_articulo_ = true;
       $sStyleReadLab_articulo_ = 'display: none;';
       $sStyleReadInp_articulo_ = '';
       if (isset($this->nmgp_cmp_readonly['articulo_']) && $this->nmgp_cmp_readonly['articulo_'] == 'on')
       {
           $bTestReadOnly_articulo_ = false;
           unset($this->nmgp_cmp_readonly['articulo_']);
           $sStyleReadLab_articulo_ = '';
           $sStyleReadInp_articulo_ = 'display: none;';
       }
       $this->cant_ = $this->form_vert_gs_form_servicios_facturacion[$sc_seq_vert]['cant_']; 
       $cant_ = $this->cant_; 
       $sStyleHidden_cant_ = '';
       if (isset($sCheckRead_cant_))
       {
           unset($sCheckRead_cant_);
       }
       if (isset($this->nmgp_cmp_readonly['cant_']))
       {
           $sCheckRead_cant_ = $this->nmgp_cmp_readonly['cant_'];
       }
       if (isset($this->nmgp_cmp_hidden['cant_']) && $this->nmgp_cmp_hidden['cant_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['cant_']);
           $sStyleHidden_cant_ = 'display: none;';
       }
       $bTestReadOnly_cant_ = true;
       $sStyleReadLab_cant_ = 'display: none;';
       $sStyleReadInp_cant_ = '';
       if (isset($this->nmgp_cmp_readonly['cant_']) && $this->nmgp_cmp_readonly['cant_'] == 'on')
       {
           $bTestReadOnly_cant_ = false;
           unset($this->nmgp_cmp_readonly['cant_']);
           $sStyleReadLab_cant_ = '';
           $sStyleReadInp_cant_ = 'display: none;';
       }
       $this->precio_venta_ = $this->form_vert_gs_form_servicios_facturacion[$sc_seq_vert]['precio_venta_']; 
       $precio_venta_ = $this->precio_venta_; 
       $sStyleHidden_precio_venta_ = '';
       if (isset($sCheckRead_precio_venta_))
       {
           unset($sCheckRead_precio_venta_);
       }
       if (isset($this->nmgp_cmp_readonly['precio_venta_']))
       {
           $sCheckRead_precio_venta_ = $this->nmgp_cmp_readonly['precio_venta_'];
       }
       if (isset($this->nmgp_cmp_hidden['precio_venta_']) && $this->nmgp_cmp_hidden['precio_venta_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['precio_venta_']);
           $sStyleHidden_precio_venta_ = 'display: none;';
       }
       $bTestReadOnly_precio_venta_ = true;
       $sStyleReadLab_precio_venta_ = 'display: none;';
       $sStyleReadInp_precio_venta_ = '';
       if (isset($this->nmgp_cmp_readonly['precio_venta_']) && $this->nmgp_cmp_readonly['precio_venta_'] == 'on')
       {
           $bTestReadOnly_precio_venta_ = false;
           unset($this->nmgp_cmp_readonly['precio_venta_']);
           $sStyleReadLab_precio_venta_ = '';
           $sStyleReadInp_precio_venta_ = 'display: none;';
       }
       $this->dscto_apli_ = $this->form_vert_gs_form_servicios_facturacion[$sc_seq_vert]['dscto_apli_']; 
       $dscto_apli_ = $this->dscto_apli_; 
       $sStyleHidden_dscto_apli_ = '';
       if (isset($sCheckRead_dscto_apli_))
       {
           unset($sCheckRead_dscto_apli_);
       }
       if (isset($this->nmgp_cmp_readonly['dscto_apli_']))
       {
           $sCheckRead_dscto_apli_ = $this->nmgp_cmp_readonly['dscto_apli_'];
       }
       if (isset($this->nmgp_cmp_hidden['dscto_apli_']) && $this->nmgp_cmp_hidden['dscto_apli_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['dscto_apli_']);
           $sStyleHidden_dscto_apli_ = 'display: none;';
       }
       $bTestReadOnly_dscto_apli_ = true;
       $sStyleReadLab_dscto_apli_ = 'display: none;';
       $sStyleReadInp_dscto_apli_ = '';
       if (isset($this->nmgp_cmp_readonly['dscto_apli_']) && $this->nmgp_cmp_readonly['dscto_apli_'] == 'on')
       {
           $bTestReadOnly_dscto_apli_ = false;
           unset($this->nmgp_cmp_readonly['dscto_apli_']);
           $sStyleReadLab_dscto_apli_ = '';
           $sStyleReadInp_dscto_apli_ = 'display: none;';
       }
       $this->iva_ = $this->form_vert_gs_form_servicios_facturacion[$sc_seq_vert]['iva_']; 
       $iva_ = $this->iva_; 
       $sStyleHidden_iva_ = '';
       if (isset($sCheckRead_iva_))
       {
           unset($sCheckRead_iva_);
       }
       if (isset($this->nmgp_cmp_readonly['iva_']))
       {
           $sCheckRead_iva_ = $this->nmgp_cmp_readonly['iva_'];
       }
       if (isset($this->nmgp_cmp_hidden['iva_']) && $this->nmgp_cmp_hidden['iva_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['iva_']);
           $sStyleHidden_iva_ = 'display: none;';
       }
       $bTestReadOnly_iva_ = true;
       $sStyleReadLab_iva_ = 'display: none;';
       $sStyleReadInp_iva_ = '';
       if (isset($this->nmgp_cmp_readonly['iva_']) && $this->nmgp_cmp_readonly['iva_'] == 'on')
       {
           $bTestReadOnly_iva_ = false;
           unset($this->nmgp_cmp_readonly['iva_']);
           $sStyleReadLab_iva_ = '';
           $sStyleReadInp_iva_ = 'display: none;';
       }
       $this->preciofinal_ = $this->form_vert_gs_form_servicios_facturacion[$sc_seq_vert]['preciofinal_']; 
       $preciofinal_ = $this->preciofinal_; 
       $sStyleHidden_preciofinal_ = '';
       if (isset($sCheckRead_preciofinal_))
       {
           unset($sCheckRead_preciofinal_);
       }
       if (isset($this->nmgp_cmp_readonly['preciofinal_']))
       {
           $sCheckRead_preciofinal_ = $this->nmgp_cmp_readonly['preciofinal_'];
       }
       if (isset($this->nmgp_cmp_hidden['preciofinal_']) && $this->nmgp_cmp_hidden['preciofinal_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['preciofinal_']);
           $sStyleHidden_preciofinal_ = 'display: none;';
       }
       $bTestReadOnly_preciofinal_ = true;
       $sStyleReadLab_preciofinal_ = 'display: none;';
       $sStyleReadInp_preciofinal_ = '';
       if (isset($this->nmgp_cmp_readonly['preciofinal_']) && $this->nmgp_cmp_readonly['preciofinal_'] == 'on')
       {
           $bTestReadOnly_preciofinal_ = false;
           unset($this->nmgp_cmp_readonly['preciofinal_']);
           $sStyleReadLab_preciofinal_ = '';
           $sStyleReadInp_preciofinal_ = 'display: none;';
       }
       $this->id_servicio_ = $this->form_vert_gs_form_servicios_facturacion[$sc_seq_vert]['id_servicio_']; 
       $id_servicio_ = $this->id_servicio_; 
       if (!isset($this->nmgp_cmp_hidden['id_servicio_']))
       {
           $this->nmgp_cmp_hidden['id_servicio_'] = 'off';
       }
       $sStyleHidden_id_servicio_ = '';
       if (isset($sCheckRead_id_servicio_))
       {
           unset($sCheckRead_id_servicio_);
       }
       if (isset($this->nmgp_cmp_readonly['id_servicio_']))
       {
           $sCheckRead_id_servicio_ = $this->nmgp_cmp_readonly['id_servicio_'];
       }
       if (isset($this->nmgp_cmp_hidden['id_servicio_']) && $this->nmgp_cmp_hidden['id_servicio_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['id_servicio_']);
           $sStyleHidden_id_servicio_ = 'display: none;';
       }
       $bTestReadOnly_id_servicio_ = true;
       $sStyleReadLab_id_servicio_ = 'display: none;';
       $sStyleReadInp_id_servicio_ = '';
       if (/*($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir") || */(isset($this->nmgp_cmp_readonly["id_servicio_"]) &&  $this->nmgp_cmp_readonly["id_servicio_"] == "on"))
       {
           $bTestReadOnly_id_servicio_ = false;
           unset($this->nmgp_cmp_readonly['id_servicio_']);
           $sStyleReadLab_id_servicio_ = '';
           $sStyleReadInp_id_servicio_ = 'display: none;';
       }

       $nm_cor_fun_vert = (isset($nm_cor_fun_vert) && $nm_cor_fun_vert == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
       $nm_img_fun_cel  = (isset($nm_img_fun_cel)  && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);

       $sHideNewLine = '';
?>   
   <tr id="idVertRow<?php echo $sc_seq_vert; ?>"<?php echo $sHideNewLine; ?>>


   
    <TD class="scFormDataOddMult"  id="hidden_field_data_sc_seq<?php echo $sc_seq_vert; ?>"  style="display: none;"> <?php echo $sc_seq_vert; ?> </TD>
   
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
<?php echo nmButtonOutput($this->arr_buttons, "bmd_edit", "mdOpenLine(" . $sc_seq_vert . ")", "mdOpenLine(" . $sc_seq_vert . ")", "sc_open_line_" . $sc_seq_vert . "", "", "", "" . $sDisplayUpdate. "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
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
<?php echo nmButtonOutput($this->arr_buttons, "bmd_edit", "mdOpenLine(" . $sc_seq_vert . ")", "mdOpenLine(" . $sc_seq_vert . ")", "sc_open_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php }?>

<?php if ($this->nmgp_botoes['update'] == "on") {?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_alterar", "findPos(this); nm_atualiza_line('alterar', " . $sc_seq_vert . ")", "findPos(this); nm_atualiza_line('alterar', " . $sc_seq_vert . ")", "sc_upd_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php }?>
<?php }?>
<?php if ($this->nmgp_botoes['insert'] == "on") {?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_novo", "do_ajax_gs_form_servicios_facturacion_add_new_line(" . $sc_seq_vert . ")", "do_ajax_gs_form_servicios_facturacion_add_new_line(" . $sc_seq_vert . ")", "sc_new_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php }?>
<?php
  $Style_add_line = (!$Line_Add) ? "display: none" : "";
?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_cancelar", "do_ajax_gs_form_servicios_facturacion_cancel_insert(" . $sc_seq_vert . ")", "do_ajax_gs_form_servicios_facturacion_cancel_insert(" . $sc_seq_vert . ")", "sc_canceli_line_" . $sc_seq_vert . "", "", "", "" . $Style_add_line . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_cancelar", "do_ajax_gs_form_servicios_facturacion_cancel_update(" . $sc_seq_vert . ")", "do_ajax_gs_form_servicios_facturacion_cancel_update(" . $sc_seq_vert . ")", "sc_cancelu_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 </TD>
   <?php }?>
   <?php if (isset($this->nmgp_cmp_hidden['articulo_']) && $this->nmgp_cmp_hidden['articulo_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="articulo_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($this->articulo_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_articulo__line" id="hidden_field_data_articulo_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_articulo_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_articulo__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_articulo_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["articulo_"]) &&  $this->nmgp_cmp_readonly["articulo_"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_servicios_facturacion']['Lookup_articulo_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_servicios_facturacion']['Lookup_articulo_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_servicios_facturacion']['Lookup_articulo_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_servicios_facturacion']['Lookup_articulo_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_servicios_facturacion']['Lookup_articulo_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_servicios_facturacion']['Lookup_articulo_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_servicios_facturacion']['Lookup_articulo_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_servicios_facturacion']['Lookup_articulo_'] = array(); 
    }

   $old_value_cant_ = $this->cant_;
   $old_value_precio_venta_ = $this->precio_venta_;
   $old_value_dscto_apli_ = $this->dscto_apli_;
   $old_value_iva_ = $this->iva_;
   $old_value_preciofinal_ = $this->preciofinal_;
   $old_value_id_servicio_ = $this->id_servicio_;
   $this->nm_tira_formatacao();


   $unformatted_value_cant_ = $this->cant_;
   $unformatted_value_precio_venta_ = $this->precio_venta_;
   $unformatted_value_dscto_apli_ = $this->dscto_apli_;
   $unformatted_value_iva_ = $this->iva_;
   $unformatted_value_preciofinal_ = $this->preciofinal_;
   $unformatted_value_id_servicio_ = $this->id_servicio_;

   $nm_comando = "SELECT idarticulo, cacteristicas  FROM articulo  WHERE art_module = 373 ORDER BY cacteristicas";

   $this->cant_ = $old_value_cant_;
   $this->precio_venta_ = $old_value_precio_venta_;
   $this->dscto_apli_ = $old_value_dscto_apli_;
   $this->iva_ = $old_value_iva_;
   $this->preciofinal_ = $old_value_preciofinal_;
   $this->id_servicio_ = $old_value_id_servicio_;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_servicios_facturacion']['Lookup_articulo_'][] = $rs->fields[0];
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
   $articulo__look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->articulo__1))
          {
              foreach ($this->articulo__1 as $tmp_articulo_)
              {
                  if (trim($tmp_articulo_) === trim($cadaselect[1])) { $articulo__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->articulo_) === trim($cadaselect[1])) { $articulo__look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="articulo_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($articulo_) . "\">" . $articulo__look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_articulo_();
   $x = 0 ; 
   $articulo__look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->articulo__1))
          {
              foreach ($this->articulo__1 as $tmp_articulo_)
              {
                  if (trim($tmp_articulo_) === trim($cadaselect[1])) { $articulo__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->articulo_) === trim($cadaselect[1])) { $articulo__look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($articulo__look))
          {
              $articulo__look = $this->articulo_;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_articulo_" . $sc_seq_vert . "\" class=\"css_articulo__line\" style=\"" .  $sStyleReadLab_articulo_ . "\">" . $this->form_format_readonly("articulo_", $this->form_encode_input($articulo__look)) . "</span><span id=\"id_read_off_articulo_" . $sc_seq_vert . "\" class=\"css_read_off_articulo_" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_articulo_ . "\">";
   echo " <span id=\"idAjaxSelect_articulo_" .  $sc_seq_vert . "\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOddMult css_articulo__obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_articulo_" . $sc_seq_vert . "\" name=\"articulo_" . $sc_seq_vert . "\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_servicios_facturacion']['Lookup_articulo_'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->articulo_) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->articulo_)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_articulo_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_articulo_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['cant_']) && $this->nmgp_cmp_hidden['cant_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cant_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cant_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_cant__line" id="hidden_field_data_cant_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_cant_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_cant__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_cant_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cant_"]) &&  $this->nmgp_cmp_readonly["cant_"] == "on") { 

 ?>
<input type="hidden" name="cant_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cant_) . "\">" . $cant_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_cant_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-cant_<?php echo $sc_seq_vert ?> css_cant__line" style="<?php echo $sStyleReadLab_cant_; ?>"><?php echo $this->form_format_readonly("cant_", $this->form_encode_input($this->cant_)); ?></span><span id="id_read_off_cant_<?php echo $sc_seq_vert ?>" class="css_read_off_cant_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cant_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_cant__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_cant_<?php echo $sc_seq_vert ?>" type=text name="cant_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cant_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 1, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['cant_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cant_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cant_']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cant_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cant_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cant_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['precio_venta_']) && $this->nmgp_cmp_hidden['precio_venta_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="precio_venta_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($precio_venta_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_precio_venta__line" id="hidden_field_data_precio_venta_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_precio_venta_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_precio_venta__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_precio_venta_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["precio_venta_"]) &&  $this->nmgp_cmp_readonly["precio_venta_"] == "on") { 

 ?>
<input type="hidden" name="precio_venta_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($precio_venta_) . "\">" . $precio_venta_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_precio_venta_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-precio_venta_<?php echo $sc_seq_vert ?> css_precio_venta__line" style="<?php echo $sStyleReadLab_precio_venta_; ?>"><?php echo $this->form_format_readonly("precio_venta_", $this->form_encode_input($this->precio_venta_)); ?></span><span id="id_read_off_precio_venta_<?php echo $sc_seq_vert ?>" class="css_read_off_precio_venta_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_precio_venta_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_precio_venta__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_precio_venta_<?php echo $sc_seq_vert ?>" type=text name="precio_venta_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($precio_venta_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['precio_venta_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['precio_venta_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['precio_venta_']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['precio_venta_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_precio_venta_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_precio_venta_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['dscto_apli_']) && $this->nmgp_cmp_hidden['dscto_apli_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="dscto_apli_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($dscto_apli_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_dscto_apli__line" id="hidden_field_data_dscto_apli_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_dscto_apli_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_dscto_apli__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_dscto_apli_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["dscto_apli_"]) &&  $this->nmgp_cmp_readonly["dscto_apli_"] == "on") { 

 ?>
<input type="hidden" name="dscto_apli_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($dscto_apli_) . "\">" . $dscto_apli_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_dscto_apli_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-dscto_apli_<?php echo $sc_seq_vert ?> css_dscto_apli__line" style="<?php echo $sStyleReadLab_dscto_apli_; ?>"><?php echo $this->form_format_readonly("dscto_apli_", $this->form_encode_input($this->dscto_apli_)); ?></span><span id="id_read_off_dscto_apli_<?php echo $sc_seq_vert ?>" class="css_read_off_dscto_apli_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_dscto_apli_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_dscto_apli__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_dscto_apli_<?php echo $sc_seq_vert ?>" type=text name="dscto_apli_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($dscto_apli_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['dscto_apli_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['dscto_apli_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['dscto_apli_']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['dscto_apli_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_dscto_apli_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_dscto_apli_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['iva_']) && $this->nmgp_cmp_hidden['iva_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="iva_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($iva_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_iva__line" id="hidden_field_data_iva_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_iva_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_iva__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_iva_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["iva_"]) &&  $this->nmgp_cmp_readonly["iva_"] == "on") { 

 ?>
<input type="hidden" name="iva_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($iva_) . "\">" . $iva_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_iva_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-iva_<?php echo $sc_seq_vert ?> css_iva__line" style="<?php echo $sStyleReadLab_iva_; ?>"><?php echo $this->form_format_readonly("iva_", $this->form_encode_input($this->iva_)); ?></span><span id="id_read_off_iva_<?php echo $sc_seq_vert ?>" class="css_read_off_iva_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_iva_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_iva__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_iva_<?php echo $sc_seq_vert ?>" type=text name="iva_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($iva_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['iva_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['iva_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['iva_']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['iva_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_iva_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_iva_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['preciofinal_']) && $this->nmgp_cmp_hidden['preciofinal_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="preciofinal_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($preciofinal_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_preciofinal__line" id="hidden_field_data_preciofinal_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_preciofinal_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_preciofinal__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_preciofinal_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["preciofinal_"]) &&  $this->nmgp_cmp_readonly["preciofinal_"] == "on") { 

 ?>
<input type="hidden" name="preciofinal_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($preciofinal_) . "\">" . $preciofinal_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_preciofinal_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-preciofinal_<?php echo $sc_seq_vert ?> css_preciofinal__line" style="<?php echo $sStyleReadLab_preciofinal_; ?>"><?php echo $this->form_format_readonly("preciofinal_", $this->form_encode_input($this->preciofinal_)); ?></span><span id="id_read_off_preciofinal_<?php echo $sc_seq_vert ?>" class="css_read_off_preciofinal_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_preciofinal_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_preciofinal__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_preciofinal_<?php echo $sc_seq_vert ?>" type=text name="preciofinal_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($preciofinal_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['preciofinal_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['preciofinal_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['preciofinal_']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['preciofinal_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_preciofinal_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_preciofinal_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['id_servicio_']) && $this->nmgp_cmp_hidden['id_servicio_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="id_servicio_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($id_servicio_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php if ((isset($this->Embutida_form) && $this->Embutida_form) || ($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir")) { ?>

    <TD class="scFormDataOddMult css_id_servicio__line" id="hidden_field_data_id_servicio_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_id_servicio_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_id_servicio__line" style="vertical-align: top;padding: 0px"><span id="id_read_on_id_servicio_<?php echo $sc_seq_vert ?>" class="css_id_servicio__line" style="<?php echo $sStyleReadLab_id_servicio_; ?>"><?php echo $this->form_format_readonly("id_servicio_", $this->form_encode_input($this->id_servicio_)); ?></span><span id="id_read_off_id_servicio_<?php echo $sc_seq_vert ?>" class="css_read_off_id_servicio_" style="<?php echo $sStyleReadInp_id_servicio_; ?>"><input type="hidden" id="id_sc_field_id_servicio_<?php echo $sc_seq_vert ?>" name="id_servicio_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($id_servicio_) . "\">"?>
<span id="id_ajax_label_id_servicio_<?php echo $sc_seq_vert; ?>"><?php echo nl2br($id_servicio_); ?></span>
</span></span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_id_servicio_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_id_servicio_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>
<?php }?>





   </tr>
<?php   
        if (isset($sCheckRead_articulo_))
       {
           $this->nmgp_cmp_readonly['articulo_'] = $sCheckRead_articulo_;
       }
       if ('display: none;' == $sStyleHidden_articulo_)
       {
           $this->nmgp_cmp_hidden['articulo_'] = 'off';
       }
       if (isset($sCheckRead_cant_))
       {
           $this->nmgp_cmp_readonly['cant_'] = $sCheckRead_cant_;
       }
       if ('display: none;' == $sStyleHidden_cant_)
       {
           $this->nmgp_cmp_hidden['cant_'] = 'off';
       }
       if (isset($sCheckRead_precio_venta_))
       {
           $this->nmgp_cmp_readonly['precio_venta_'] = $sCheckRead_precio_venta_;
       }
       if ('display: none;' == $sStyleHidden_precio_venta_)
       {
           $this->nmgp_cmp_hidden['precio_venta_'] = 'off';
       }
       if (isset($sCheckRead_dscto_apli_))
       {
           $this->nmgp_cmp_readonly['dscto_apli_'] = $sCheckRead_dscto_apli_;
       }
       if ('display: none;' == $sStyleHidden_dscto_apli_)
       {
           $this->nmgp_cmp_hidden['dscto_apli_'] = 'off';
       }
       if (isset($sCheckRead_iva_))
       {
           $this->nmgp_cmp_readonly['iva_'] = $sCheckRead_iva_;
       }
       if ('display: none;' == $sStyleHidden_iva_)
       {
           $this->nmgp_cmp_hidden['iva_'] = 'off';
       }
       if (isset($sCheckRead_preciofinal_))
       {
           $this->nmgp_cmp_readonly['preciofinal_'] = $sCheckRead_preciofinal_;
       }
       if ('display: none;' == $sStyleHidden_preciofinal_)
       {
           $this->nmgp_cmp_hidden['preciofinal_'] = 'off';
       }
       if (isset($sCheckRead_id_servicio_))
       {
           $this->nmgp_cmp_readonly['id_servicio_'] = $sCheckRead_id_servicio_;
       }
       if ('display: none;' == $sStyleHidden_id_servicio_)
       {
           $this->nmgp_cmp_hidden['id_servicio_'] = 'off';
       }

   }
   if ($Line_Add) 
   { 
       $this->New_Line = ob_get_contents();
       ob_end_clean();
       $this->nmgp_opcao = $guarda_nmgp_opcao;
       $this->form_vert_gs_form_servicios_facturacion = $guarda_form_vert_gs_form_servicios_facturacion;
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_servicios_facturacion']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_servicios_facturacion']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_servicios_facturacion']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_servicios_facturacion']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_servicios_facturacion']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_servicios_facturacion']['run_iframe'] != "R")
{
    $NM_btn = false;
?> 
     </td> 
     <td nowrap align="center" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
    if (($opcao_botoes != "novo") && ('total' != $this->form_paginacao)) {
        $sCondStyle = ($this->nmgp_botoes['back'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bretorna", "scBtnFn_sys_format_ret()", "scBtnFn_sys_format_ret()", "sc_b_ret_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-1", "", "");?>
 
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
       <?php echo nmButtonOutput($this->arr_buttons, "bavanca", "scBtnFn_sys_format_ava()", "scBtnFn_sys_format_ava()", "sc_b_avc_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-2", "", "");?>
 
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
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai_modal()", "scBtnFn_sys_format_sai_modal()", "sc_b_sai_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-3", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_servicios_facturacion']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_servicios_facturacion']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_servicios_facturacion']['run_iframe'] != "R")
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
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_servicios_facturacion']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_servicios_facturacion']['run_iframe'] != "F") { ?><script>navpage_atualiza('<?php echo $this->SC_nav_page ?>');</script><?php } ?>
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
if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_servicios_facturacion']['run_modal']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_servicios_facturacion']['run_modal'])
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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_servicios_facturacion']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_servicios_facturacion']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_servicios_facturacion']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_servicios_facturacion']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_servicios_facturacion']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_servicios_facturacion']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_servicios_facturacion']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_servicios_facturacion']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_servicios_facturacion']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_servicios_facturacion']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_servicios_facturacion']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("gs_form_servicios_facturacion");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("gs_form_servicios_facturacion");
 parent.scAjaxDetailHeight("gs_form_servicios_facturacion", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_servicios_facturacion']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_servicios_facturacion']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("gs_form_servicios_facturacion", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("gs_form_servicios_facturacion", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_servicios_facturacion']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_servicios_facturacion']['sc_modal'])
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
	function scBtnFn_sys_format_ret() {
		if ($("#sc_b_ret_b.sc-unique-btn-1").length && $("#sc_b_ret_b.sc-unique-btn-1").is(":visible")) {
			nm_move ('retorna');
			 return;
		}
	}
	function scBtnFn_sys_format_ava() {
		if ($("#sc_b_avc_b.sc-unique-btn-2").length && $("#sc_b_avc_b.sc-unique-btn-2").is(":visible")) {
			nm_move ('avanca');
			 return;
		}
	}
	function scBtnFn_sys_format_sai_modal() {
		if ($("#sc_b_sai_b.sc-unique-btn-3").length && $("#sc_b_sai_b.sc-unique-btn-3").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
	}
</script>
<?php
$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_servicios_facturacion']['buttonStatus'] = $this->nmgp_botoes;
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
