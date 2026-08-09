<?php
class form_config_facturacion_form extends form_config_facturacion_apl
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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("Configuración Facturación Electrónica"); } else { echo strip_tags("Configuración Facturación Electrónica"); } ?></TITLE>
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
if ($this->Embutida_form && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['sc_modal'] && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['sc_redir_atualiz']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['sc_redir_atualiz'] == 'ok')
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>form_config_facturacion/form_config_facturacion_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("form_config_facturacion_sajax_js.php");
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

include_once('form_config_facturacion_jquery.php');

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
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['recarga'];
}
if ('novo' == $opcao_botoes && $this->Embutida_form)
{
    $opcao_botoes = 'inicio';
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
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
 include_once("form_config_facturacion_js0.php");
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
$_SESSION['scriptcase']['error_span_title']['form_config_facturacion'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['form_config_facturacion'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
<table id="main_table_form"  align="center" cellpadding=0 cellspacing=0 >
 <tr>
  <td>
  <div class="scFormBorder" style="<?php echo (isset($remove_border) ? $remove_border : ''); ?>">
   <table width='100%' cellspacing=0 cellpadding=0>
<?php
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['dashboard_info']['maximized']))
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
        	<td id="lin1_col1" class="scFormHeaderFont"><span><?php if ($this->nmgp_opcao == "novo") { echo "Configuración Facturación Electrónica"; } else { echo "Configuración Facturación Electrónica"; } ?></span></td>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['run_iframe'] != "R")
{
    $NM_btn = false;
?> 
     </td> 
     <td nowrap align="center" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
    if ($this->Embutida_form) {
        $sCondStyle = ($this->nmgp_botoes['new'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bnovo", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_new_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-1", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!isset($this->Grid_editavel) || !$this->Grid_editavel) && (!$this->Embutida_form) && (!$this->Embutida_call || $this->Embutida_multi)) {
        $sCondStyle = ($this->nmgp_botoes['new'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bnovo", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_new_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-2", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!isset($this->Grid_editavel) || !$this->Grid_editavel) && (!$this->Embutida_form) && (!$this->Embutida_call || $this->Embutida_multi)) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bincluir", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_ins_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-3", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!isset($this->Grid_editavel) || !$this->Grid_editavel) && (!$this->Embutida_form) && (!$this->Embutida_call || $this->Embutida_multi)) {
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
    if ('' != $this->url_webhelp) {
        $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bhelp", "scBtnFn_sys_format_hlp()", "scBtnFn_sys_format_hlp()", "sc_b_hlp_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ((!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-5", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ((!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-6", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ((!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-7", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['empty_filter'] = true;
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


       if (!$this->Embutida_form && $this->nmgp_opcao == "novo") { $Col_span = " colspan=2"; }
 ?>

    <TD class="scFormLabelOddMult" style="display: none;" <?php echo $Col_span ?>> &nbsp; </TD>
   
   <?php if ($this->Embutida_form && $this->nmgp_botoes['insert'] == "on") {?>
    <TD class="scFormLabelOddMult"  width="10">  </TD>
   <?php }?>
   <?php if ($this->Embutida_form && $this->nmgp_botoes['insert'] != "on") {?>
    <TD class="scFormLabelOddMult"  width="10"> &nbsp; </TD>
   <?php }?>
   <?php if ((!isset($this->nmgp_cmp_hidden['id_']) || $this->nmgp_cmp_hidden['id_'] == 'on') && ((isset($this->Embutida_form) && $this->Embutida_form) || ($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir"))) { 
      if (!isset($this->nm_new_label['id_'])) {
          $this->nm_new_label['id_'] = "Id"; } ?>

    <TD class="scFormLabelOddMult css_id__label" id="hidden_field_label_id_" style="<?php echo $sStyleHidden_id_; ?>" > <?php echo $this->nm_new_label['id_'] ?> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['emproser_']) && $this->nmgp_cmp_hidden['emproser_'] == 'off') { $sStyleHidden_emproser_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['emproser_']) || $this->nmgp_cmp_hidden['emproser_'] == 'on') {
      if (!isset($this->nm_new_label['emproser_'])) {
          $this->nm_new_label['emproser_'] = "Proveedor Tecnológico FEL."; } ?>

    <TD class="scFormLabelOddMult css_emproser__label" id="hidden_field_label_emproser_" style="<?php echo $sStyleHidden_emproser_; ?>" > <?php echo $this->nm_new_label['emproser_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['tokenemp_']) && $this->nmgp_cmp_hidden['tokenemp_'] == 'off') { $sStyleHidden_tokenemp_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['tokenemp_']) || $this->nmgp_cmp_hidden['tokenemp_'] == 'on') {
      if (!isset($this->nm_new_label['tokenemp_'])) {
          $this->nm_new_label['tokenemp_'] = "Token Empresa o account_id"; } ?>

    <TD class="scFormLabelOddMult css_tokenemp__label" id="hidden_field_label_tokenemp_" style="<?php echo $sStyleHidden_tokenemp_; ?>" > <?php echo $this->nm_new_label['tokenemp_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['tokenpass_']) && $this->nmgp_cmp_hidden['tokenpass_'] == 'off') { $sStyleHidden_tokenpass_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['tokenpass_']) || $this->nmgp_cmp_hidden['tokenpass_'] == 'on') {
      if (!isset($this->nm_new_label['tokenpass_'])) {
          $this->nm_new_label['tokenpass_'] = "Token PassWord o auth-token"; } ?>

    <TD class="scFormLabelOddMult css_tokenpass__label" id="hidden_field_label_tokenpass_" style="<?php echo $sStyleHidden_tokenpass_; ?>" > <?php echo $this->nm_new_label['tokenpass_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['prefijo_']) && $this->nmgp_cmp_hidden['prefijo_'] == 'off') { $sStyleHidden_prefijo_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['prefijo_']) || $this->nmgp_cmp_hidden['prefijo_'] == 'on') {
      if (!isset($this->nm_new_label['prefijo_'])) {
          $this->nm_new_label['prefijo_'] = "Prefijo"; } ?>

    <TD class="scFormLabelOddMult css_prefijo__label" id="hidden_field_label_prefijo_" style="<?php echo $sStyleHidden_prefijo_; ?>" > <?php echo $this->nm_new_label['prefijo_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['ambiente_']) && $this->nmgp_cmp_hidden['ambiente_'] == 'off') { $sStyleHidden_ambiente_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['ambiente_']) || $this->nmgp_cmp_hidden['ambiente_'] == 'on') {
      if (!isset($this->nm_new_label['ambiente_'])) {
          $this->nm_new_label['ambiente_'] = "Ambiente Facturacion"; } ?>

    <TD class="scFormLabelOddMult css_ambiente__label" id="hidden_field_label_ambiente_" style="<?php echo $sStyleHidden_ambiente_; ?>" > <?php echo $this->nm_new_label['ambiente_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['nomina_']) && $this->nmgp_cmp_hidden['nomina_'] == 'off') { $sStyleHidden_nomina_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['nomina_']) || $this->nmgp_cmp_hidden['nomina_'] == 'on') {
      if (!isset($this->nm_new_label['nomina_'])) {
          $this->nm_new_label['nomina_'] = "Ambiente Nomina"; } ?>

    <TD class="scFormLabelOddMult css_nomina__label" id="hidden_field_label_nomina_" style="<?php echo $sStyleHidden_nomina_; ?>" > <?php echo $this->nm_new_label['nomina_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['save_']) && $this->nmgp_cmp_hidden['save_'] == 'off') { $sStyleHidden_save_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['save_']) || $this->nmgp_cmp_hidden['save_'] == 'on') {
      if (!isset($this->nm_new_label['save_'])) {
          $this->nm_new_label['save_'] = "SIn Movimientos?"; } ?>

    <TD class="scFormLabelOddMult css_save__label" id="hidden_field_label_save_" style="<?php echo $sStyleHidden_save_; ?>" > <?php echo $this->nm_new_label['save_'] ?> </TD>
   <?php } ?>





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
       $iStart = sizeof($this->form_vert_form_config_facturacion);
       $guarda_nmgp_opcao = $this->nmgp_opcao;
       $guarda_form_vert_form_config_facturacion = $this->form_vert_form_config_facturacion;
       $this->nmgp_opcao = 'novo';
   } 
   if ($this->Embutida_form && empty($this->form_vert_form_config_facturacion))
   {
       $sc_seq_vert = 0;
   }
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['id_']))
           {
               $this->nmgp_cmp_readonly['id_'] = 'on';
           }
   foreach ($this->form_vert_form_config_facturacion as $sc_seq_vert => $sc_lixo)
   {
       $this->loadRecordState($sc_seq_vert);
       if (isset($this->Embutida_ronly) && $this->Embutida_ronly && !$Line_Add)
       {
           $this->nmgp_cmp_readonly['id_'] = true;
           $this->nmgp_cmp_readonly['emproser_'] = true;
           $this->nmgp_cmp_readonly['tokenemp_'] = true;
           $this->nmgp_cmp_readonly['tokenpass_'] = true;
           $this->nmgp_cmp_readonly['prefijo_'] = true;
           $this->nmgp_cmp_readonly['ambiente_'] = true;
           $this->nmgp_cmp_readonly['nomina_'] = true;
           $this->nmgp_cmp_readonly['save_'] = true;
       }
       elseif ($Line_Add)
       {
           if (!isset($this->nmgp_cmp_readonly['id_']) || $this->nmgp_cmp_readonly['id_'] != "on") {$this->nmgp_cmp_readonly['id_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['emproser_']) || $this->nmgp_cmp_readonly['emproser_'] != "on") {$this->nmgp_cmp_readonly['emproser_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['tokenemp_']) || $this->nmgp_cmp_readonly['tokenemp_'] != "on") {$this->nmgp_cmp_readonly['tokenemp_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['tokenpass_']) || $this->nmgp_cmp_readonly['tokenpass_'] != "on") {$this->nmgp_cmp_readonly['tokenpass_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['prefijo_']) || $this->nmgp_cmp_readonly['prefijo_'] != "on") {$this->nmgp_cmp_readonly['prefijo_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['ambiente_']) || $this->nmgp_cmp_readonly['ambiente_'] != "on") {$this->nmgp_cmp_readonly['ambiente_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['nomina_']) || $this->nmgp_cmp_readonly['nomina_'] != "on") {$this->nmgp_cmp_readonly['nomina_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['save_']) || $this->nmgp_cmp_readonly['save_'] != "on") {$this->nmgp_cmp_readonly['save_'] = false;}
       }
            if (isset($this->form_vert_form_preenchimento[$sc_seq_vert])) {
              foreach ($this->form_vert_form_preenchimento[$sc_seq_vert] as $sCmpNome => $mCmpVal)
              {
                  eval("\$this->" . $sCmpNome . " = \$mCmpVal;");
              }
            }
        $this->id_ = $this->form_vert_form_config_facturacion[$sc_seq_vert]['id_']; 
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
       $this->emproser_ = $this->form_vert_form_config_facturacion[$sc_seq_vert]['emproser_']; 
       $emproser_ = $this->emproser_; 
       $sStyleHidden_emproser_ = '';
       if (isset($sCheckRead_emproser_))
       {
           unset($sCheckRead_emproser_);
       }
       if (isset($this->nmgp_cmp_readonly['emproser_']))
       {
           $sCheckRead_emproser_ = $this->nmgp_cmp_readonly['emproser_'];
       }
       if (isset($this->nmgp_cmp_hidden['emproser_']) && $this->nmgp_cmp_hidden['emproser_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['emproser_']);
           $sStyleHidden_emproser_ = 'display: none;';
       }
       $bTestReadOnly_emproser_ = true;
       $sStyleReadLab_emproser_ = 'display: none;';
       $sStyleReadInp_emproser_ = '';
       if (isset($this->nmgp_cmp_readonly['emproser_']) && $this->nmgp_cmp_readonly['emproser_'] == 'on')
       {
           $bTestReadOnly_emproser_ = false;
           unset($this->nmgp_cmp_readonly['emproser_']);
           $sStyleReadLab_emproser_ = '';
           $sStyleReadInp_emproser_ = 'display: none;';
       }
       $this->tokenemp_ = $this->form_vert_form_config_facturacion[$sc_seq_vert]['tokenemp_']; 
       $tokenemp_ = $this->tokenemp_; 
       $sStyleHidden_tokenemp_ = '';
       if (isset($sCheckRead_tokenemp_))
       {
           unset($sCheckRead_tokenemp_);
       }
       if (isset($this->nmgp_cmp_readonly['tokenemp_']))
       {
           $sCheckRead_tokenemp_ = $this->nmgp_cmp_readonly['tokenemp_'];
       }
       if (isset($this->nmgp_cmp_hidden['tokenemp_']) && $this->nmgp_cmp_hidden['tokenemp_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['tokenemp_']);
           $sStyleHidden_tokenemp_ = 'display: none;';
       }
       $bTestReadOnly_tokenemp_ = true;
       $sStyleReadLab_tokenemp_ = 'display: none;';
       $sStyleReadInp_tokenemp_ = '';
       if (isset($this->nmgp_cmp_readonly['tokenemp_']) && $this->nmgp_cmp_readonly['tokenemp_'] == 'on')
       {
           $bTestReadOnly_tokenemp_ = false;
           unset($this->nmgp_cmp_readonly['tokenemp_']);
           $sStyleReadLab_tokenemp_ = '';
           $sStyleReadInp_tokenemp_ = 'display: none;';
       }
       $this->tokenpass_ = $this->form_vert_form_config_facturacion[$sc_seq_vert]['tokenpass_']; 
       $tokenpass_ = $this->tokenpass_; 
       $sStyleHidden_tokenpass_ = '';
       if (isset($sCheckRead_tokenpass_))
       {
           unset($sCheckRead_tokenpass_);
       }
       if (isset($this->nmgp_cmp_readonly['tokenpass_']))
       {
           $sCheckRead_tokenpass_ = $this->nmgp_cmp_readonly['tokenpass_'];
       }
       if (isset($this->nmgp_cmp_hidden['tokenpass_']) && $this->nmgp_cmp_hidden['tokenpass_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['tokenpass_']);
           $sStyleHidden_tokenpass_ = 'display: none;';
       }
       $bTestReadOnly_tokenpass_ = true;
       $sStyleReadLab_tokenpass_ = 'display: none;';
       $sStyleReadInp_tokenpass_ = '';
       if (isset($this->nmgp_cmp_readonly['tokenpass_']) && $this->nmgp_cmp_readonly['tokenpass_'] == 'on')
       {
           $bTestReadOnly_tokenpass_ = false;
           unset($this->nmgp_cmp_readonly['tokenpass_']);
           $sStyleReadLab_tokenpass_ = '';
           $sStyleReadInp_tokenpass_ = 'display: none;';
       }
       $this->prefijo_ = $this->form_vert_form_config_facturacion[$sc_seq_vert]['prefijo_']; 
       $prefijo_ = $this->prefijo_; 
       $sStyleHidden_prefijo_ = '';
       if (isset($sCheckRead_prefijo_))
       {
           unset($sCheckRead_prefijo_);
       }
       if (isset($this->nmgp_cmp_readonly['prefijo_']))
       {
           $sCheckRead_prefijo_ = $this->nmgp_cmp_readonly['prefijo_'];
       }
       if (isset($this->nmgp_cmp_hidden['prefijo_']) && $this->nmgp_cmp_hidden['prefijo_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['prefijo_']);
           $sStyleHidden_prefijo_ = 'display: none;';
       }
       $bTestReadOnly_prefijo_ = true;
       $sStyleReadLab_prefijo_ = 'display: none;';
       $sStyleReadInp_prefijo_ = '';
       if (isset($this->nmgp_cmp_readonly['prefijo_']) && $this->nmgp_cmp_readonly['prefijo_'] == 'on')
       {
           $bTestReadOnly_prefijo_ = false;
           unset($this->nmgp_cmp_readonly['prefijo_']);
           $sStyleReadLab_prefijo_ = '';
           $sStyleReadInp_prefijo_ = 'display: none;';
       }
       $this->ambiente_ = $this->form_vert_form_config_facturacion[$sc_seq_vert]['ambiente_']; 
       $ambiente_ = $this->ambiente_; 
       $sStyleHidden_ambiente_ = '';
       if (isset($sCheckRead_ambiente_))
       {
           unset($sCheckRead_ambiente_);
       }
       if (isset($this->nmgp_cmp_readonly['ambiente_']))
       {
           $sCheckRead_ambiente_ = $this->nmgp_cmp_readonly['ambiente_'];
       }
       if (isset($this->nmgp_cmp_hidden['ambiente_']) && $this->nmgp_cmp_hidden['ambiente_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['ambiente_']);
           $sStyleHidden_ambiente_ = 'display: none;';
       }
       $bTestReadOnly_ambiente_ = true;
       $sStyleReadLab_ambiente_ = 'display: none;';
       $sStyleReadInp_ambiente_ = '';
       if (isset($this->nmgp_cmp_readonly['ambiente_']) && $this->nmgp_cmp_readonly['ambiente_'] == 'on')
       {
           $bTestReadOnly_ambiente_ = false;
           unset($this->nmgp_cmp_readonly['ambiente_']);
           $sStyleReadLab_ambiente_ = '';
           $sStyleReadInp_ambiente_ = 'display: none;';
       }
       $this->nomina_ = $this->form_vert_form_config_facturacion[$sc_seq_vert]['nomina_']; 
       $nomina_ = $this->nomina_; 
       $sStyleHidden_nomina_ = '';
       if (isset($sCheckRead_nomina_))
       {
           unset($sCheckRead_nomina_);
       }
       if (isset($this->nmgp_cmp_readonly['nomina_']))
       {
           $sCheckRead_nomina_ = $this->nmgp_cmp_readonly['nomina_'];
       }
       if (isset($this->nmgp_cmp_hidden['nomina_']) && $this->nmgp_cmp_hidden['nomina_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['nomina_']);
           $sStyleHidden_nomina_ = 'display: none;';
       }
       $bTestReadOnly_nomina_ = true;
       $sStyleReadLab_nomina_ = 'display: none;';
       $sStyleReadInp_nomina_ = '';
       if (isset($this->nmgp_cmp_readonly['nomina_']) && $this->nmgp_cmp_readonly['nomina_'] == 'on')
       {
           $bTestReadOnly_nomina_ = false;
           unset($this->nmgp_cmp_readonly['nomina_']);
           $sStyleReadLab_nomina_ = '';
           $sStyleReadInp_nomina_ = 'display: none;';
       }
       $this->save_ = $this->form_vert_form_config_facturacion[$sc_seq_vert]['save_']; 
       $save_ = $this->save_; 
       $sStyleHidden_save_ = '';
       if (isset($sCheckRead_save_))
       {
           unset($sCheckRead_save_);
       }
       if (isset($this->nmgp_cmp_readonly['save_']))
       {
           $sCheckRead_save_ = $this->nmgp_cmp_readonly['save_'];
       }
       if (isset($this->nmgp_cmp_hidden['save_']) && $this->nmgp_cmp_hidden['save_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['save_']);
           $sStyleHidden_save_ = 'display: none;';
       }
       $bTestReadOnly_save_ = true;
       $sStyleReadLab_save_ = 'display: none;';
       $sStyleReadInp_save_ = '';
       if (isset($this->nmgp_cmp_readonly['save_']) && $this->nmgp_cmp_readonly['save_'] == 'on')
       {
           $bTestReadOnly_save_ = false;
           unset($this->nmgp_cmp_readonly['save_']);
           $sStyleReadLab_save_ = '';
           $sStyleReadInp_save_ = 'display: none;';
       }

       $nm_cor_fun_vert = (isset($nm_cor_fun_vert) && $nm_cor_fun_vert == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
       $nm_img_fun_cel  = (isset($nm_img_fun_cel)  && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);

       $sHideNewLine = '';
?>   
   <tr id="idVertRow<?php echo $sc_seq_vert; ?>"<?php echo $sHideNewLine; ?>>


   
    <TD class="scFormDataOddMult"  id="hidden_field_data_sc_seq<?php echo $sc_seq_vert; ?>"  style="display: none;"> <?php echo $sc_seq_vert; ?> </TD>
   
   <?php if (!$this->Embutida_form && $this->nmgp_opcao == "novo") {?>
    <TD class="scFormDataOddMult" > 
<input type="checkbox" name="sc_check_vert[<?php echo $sc_seq_vert ?>]" value="<?php echo $sc_seq_vert . "\"" ; if (in_array($sc_seq_vert, $sc_check_incl) || !empty($this->nm_todas_criticas)) { echo " checked ";} ?> class="sc-js-input" alt="{type: 'checkbox', enterTab: false}"> </TD>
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
<?php echo nmButtonOutput($this->arr_buttons, "bmd_novo", "do_ajax_form_config_facturacion_add_new_line(" . $sc_seq_vert . ")", "do_ajax_form_config_facturacion_add_new_line(" . $sc_seq_vert . ")", "sc_new_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php }?>
<?php
  $Style_add_line = (!$Line_Add) ? "display: none" : "";
?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_cancelar", "do_ajax_form_config_facturacion_cancel_insert(" . $sc_seq_vert . ")", "do_ajax_form_config_facturacion_cancel_insert(" . $sc_seq_vert . ")", "sc_canceli_line_" . $sc_seq_vert . "", "", "", "" . $Style_add_line . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_cancelar", "do_ajax_form_config_facturacion_cancel_update(" . $sc_seq_vert . ")", "do_ajax_form_config_facturacion_cancel_update(" . $sc_seq_vert . ")", "sc_cancelu_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 </TD>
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

   <?php if (isset($this->nmgp_cmp_hidden['emproser_']) && $this->nmgp_cmp_hidden['emproser_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="emproser_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($this->emproser_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_emproser__line" id="hidden_field_data_emproser_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_emproser_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_emproser__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_emproser_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["emproser_"]) &&  $this->nmgp_cmp_readonly["emproser_"] == "on") { 

$emproser__look = "";
 if ($this->emproser_ == "1") { $emproser__look .= "The Factory HKA " ;} 
 if ($this->emproser_ == "2") { $emproser__look .= "DATAICO" ;} 
 if ($this->emproser_ == "3") { $emproser__look .= "SOENAC API CLOUD" ;} 
 if (empty($emproser__look)) { $emproser__look = $this->emproser_; }
?>
<input type="hidden" name="emproser_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($emproser_) . "\">" . $emproser__look . ""; ?>
<?php } else { ?>
<?php

$emproser__look = "";
 if ($this->emproser_ == "1") { $emproser__look .= "The Factory HKA " ;} 
 if ($this->emproser_ == "2") { $emproser__look .= "DATAICO" ;} 
 if ($this->emproser_ == "3") { $emproser__look .= "SOENAC API CLOUD" ;} 
 if (empty($emproser__look)) { $emproser__look = $this->emproser_; }
?>
<span id="id_read_on_emproser_<?php echo $sc_seq_vert ; ?>" class="css_emproser__line"  style="<?php echo $sStyleReadLab_emproser_; ?>"><?php echo $this->form_format_readonly("emproser_", $this->form_encode_input($emproser__look)); ?></span><span id="id_read_off_emproser_<?php echo $sc_seq_vert ; ?>" class="css_read_off_emproser_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_emproser_; ?>">
 <span id="idAjaxSelect_emproser_<?php echo $sc_seq_vert ?>" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOddMult css_emproser__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_emproser_<?php echo $sc_seq_vert ?>" name="emproser_<?php echo $sc_seq_vert ?>" size="1" alt="{type: 'select', enterTab: false}">
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['Lookup_emproser_'][] = '0'; ?>
 <option value="0"></option>
 <option  value="1" <?php  if ($this->emproser_ == "1") { echo " selected" ;} ?>>The Factory HKA </option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['Lookup_emproser_'][] = '1'; ?>
 <option  value="2" <?php  if ($this->emproser_ == "2") { echo " selected" ;} ?>>DATAICO</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['Lookup_emproser_'][] = '2'; ?>
 <option  value="3" <?php  if ($this->emproser_ == "3") { echo " selected" ;} ?>>SOENAC API CLOUD</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['Lookup_emproser_'][] = '3'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_emproser_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_emproser_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['tokenemp_']) && $this->nmgp_cmp_hidden['tokenemp_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="tokenemp_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($tokenemp_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_tokenemp__line" id="hidden_field_data_tokenemp_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_tokenemp_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_tokenemp__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_tokenemp_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tokenemp_"]) &&  $this->nmgp_cmp_readonly["tokenemp_"] == "on") { 

 ?>
<input type="hidden" name="tokenemp_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($tokenemp_) . "\">" . $tokenemp_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_tokenemp_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-tokenemp_<?php echo $sc_seq_vert ?> css_tokenemp__line" style="<?php echo $sStyleReadLab_tokenemp_; ?>"><?php echo $this->form_format_readonly("tokenemp_", $this->form_encode_input($this->tokenemp_)); ?></span><span id="id_read_off_tokenemp_<?php echo $sc_seq_vert ?>" class="css_read_off_tokenemp_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_tokenemp_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_tokenemp__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_tokenemp_<?php echo $sc_seq_vert ?>" type=text name="tokenemp_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($tokenemp_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=60"; } ?> maxlength=100 alt="{datatype: 'text', maxLength: 100, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tokenemp_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tokenemp_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['tokenpass_']) && $this->nmgp_cmp_hidden['tokenpass_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="tokenpass_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($tokenpass_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_tokenpass__line" id="hidden_field_data_tokenpass_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_tokenpass_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_tokenpass__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_tokenpass_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tokenpass_"]) &&  $this->nmgp_cmp_readonly["tokenpass_"] == "on") { 

 ?>
<input type="hidden" name="tokenpass_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($tokenpass_) . "\">" . $tokenpass_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_tokenpass_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-tokenpass_<?php echo $sc_seq_vert ?> css_tokenpass__line" style="<?php echo $sStyleReadLab_tokenpass_; ?>"><?php echo $this->form_format_readonly("tokenpass_", $this->form_encode_input($this->tokenpass_)); ?></span><span id="id_read_off_tokenpass_<?php echo $sc_seq_vert ?>" class="css_read_off_tokenpass_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_tokenpass_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_tokenpass__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_tokenpass_<?php echo $sc_seq_vert ?>" type=text name="tokenpass_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($tokenpass_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=60"; } ?> maxlength=100 alt="{datatype: 'text', maxLength: 100, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tokenpass_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tokenpass_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['prefijo_']) && $this->nmgp_cmp_hidden['prefijo_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="prefijo_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($this->prefijo_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_prefijo__line" id="hidden_field_data_prefijo_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_prefijo_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_prefijo__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_prefijo_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["prefijo_"]) &&  $this->nmgp_cmp_readonly["prefijo_"] == "on") { 

$prefijo__look = "";
 if ($this->prefijo_ == "1") { $prefijo__look .= "MANUAL CON PREFIJO" ;} 
 if ($this->prefijo_ == "0") { $prefijo__look .= "MANUAL SIN PREFIJO" ;} 
 if (empty($prefijo__look)) { $prefijo__look = $this->prefijo_; }
?>
<input type="hidden" name="prefijo_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($prefijo_) . "\">" . $prefijo__look . ""; ?>
<?php } else { ?>
<?php

$prefijo__look = "";
 if ($this->prefijo_ == "1") { $prefijo__look .= "MANUAL CON PREFIJO" ;} 
 if ($this->prefijo_ == "0") { $prefijo__look .= "MANUAL SIN PREFIJO" ;} 
 if (empty($prefijo__look)) { $prefijo__look = $this->prefijo_; }
?>
<span id="id_read_on_prefijo_<?php echo $sc_seq_vert ; ?>" class="css_prefijo__line"  style="<?php echo $sStyleReadLab_prefijo_; ?>"><?php echo $this->form_format_readonly("prefijo_", $this->form_encode_input($prefijo__look)); ?></span><span id="id_read_off_prefijo_<?php echo $sc_seq_vert ; ?>" class="css_read_off_prefijo_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_prefijo_; ?>">
 <span id="idAjaxSelect_prefijo_<?php echo $sc_seq_vert ?>" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOddMult css_prefijo__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_prefijo_<?php echo $sc_seq_vert ?>" name="prefijo_<?php echo $sc_seq_vert ?>" size="1" alt="{type: 'select', enterTab: false}">
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['Lookup_prefijo_'][] = ''; ?>
 <option value=""></option>
 <option  value="1" <?php  if ($this->prefijo_ == "1") { echo " selected" ;} ?>>MANUAL CON PREFIJO</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['Lookup_prefijo_'][] = '1'; ?>
 <option  value="0" <?php  if ($this->prefijo_ == "0") { echo " selected" ;} ?>>MANUAL SIN PREFIJO</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['Lookup_prefijo_'][] = '0'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_prefijo_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_prefijo_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['ambiente_']) && $this->nmgp_cmp_hidden['ambiente_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="ambiente_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($this->ambiente_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_ambiente__line" id="hidden_field_data_ambiente_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_ambiente_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_ambiente__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_ambiente_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ambiente_"]) &&  $this->nmgp_cmp_readonly["ambiente_"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['Lookup_ambiente_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['Lookup_ambiente_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['Lookup_ambiente_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['Lookup_ambiente_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['Lookup_ambiente_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['Lookup_ambiente_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['Lookup_ambiente_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['Lookup_ambiente_'] = array(); 
    }

   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();


   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT url, descripcion  FROM fel_ambiente  where idmaestro=$this->emproser_ ORDER BY descripcion";

   $this->id_ = $old_value_id_;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['Lookup_ambiente_'][] = $rs->fields[0];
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
   $ambiente__look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->ambiente__1))
          {
              foreach ($this->ambiente__1 as $tmp_ambiente_)
              {
                  if (trim($tmp_ambiente_) === trim($cadaselect[1])) { $ambiente__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->ambiente_) === trim($cadaselect[1])) { $ambiente__look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="ambiente_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($ambiente_) . "\">" . $ambiente__look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_ambiente_();
   $x = 0 ; 
   $ambiente__look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->ambiente__1))
          {
              foreach ($this->ambiente__1 as $tmp_ambiente_)
              {
                  if (trim($tmp_ambiente_) === trim($cadaselect[1])) { $ambiente__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->ambiente_) === trim($cadaselect[1])) { $ambiente__look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($ambiente__look))
          {
              $ambiente__look = $this->ambiente_;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_ambiente_" . $sc_seq_vert . "\" class=\"css_ambiente__line\" style=\"" .  $sStyleReadLab_ambiente_ . "\">" . $this->form_format_readonly("ambiente_", $this->form_encode_input($ambiente__look)) . "</span><span id=\"id_read_off_ambiente_" . $sc_seq_vert . "\" class=\"css_read_off_ambiente_" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_ambiente_ . "\">";
   echo " <span id=\"idAjaxSelect_ambiente_" .  $sc_seq_vert . "\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOddMult css_ambiente__obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_ambiente_" . $sc_seq_vert . "\" name=\"ambiente_" . $sc_seq_vert . "\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['Lookup_ambiente_'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->ambiente_) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->ambiente_)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ambiente_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ambiente_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['nomina_']) && $this->nmgp_cmp_hidden['nomina_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="nomina_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($this->nomina_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_nomina__line" id="hidden_field_data_nomina_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_nomina_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_nomina__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_nomina_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["nomina_"]) &&  $this->nmgp_cmp_readonly["nomina_"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['Lookup_nomina_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['Lookup_nomina_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['Lookup_nomina_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['Lookup_nomina_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['Lookup_nomina_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['Lookup_nomina_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['Lookup_nomina_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['Lookup_nomina_'] = array(); 
    }

   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();


   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT url2, descripcion  FROM fel_ambiente  where idmaestro=$this->emproser_ ORDER BY descripcion";

   $this->id_ = $old_value_id_;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['Lookup_nomina_'][] = $rs->fields[0];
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
   $nomina__look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->nomina__1))
          {
              foreach ($this->nomina__1 as $tmp_nomina_)
              {
                  if (trim($tmp_nomina_) === trim($cadaselect[1])) { $nomina__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->nomina_) === trim($cadaselect[1])) { $nomina__look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="nomina_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($nomina_) . "\">" . $nomina__look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_nomina_();
   $x = 0 ; 
   $nomina__look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->nomina__1))
          {
              foreach ($this->nomina__1 as $tmp_nomina_)
              {
                  if (trim($tmp_nomina_) === trim($cadaselect[1])) { $nomina__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->nomina_) === trim($cadaselect[1])) { $nomina__look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($nomina__look))
          {
              $nomina__look = $this->nomina_;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_nomina_" . $sc_seq_vert . "\" class=\"css_nomina__line\" style=\"" .  $sStyleReadLab_nomina_ . "\">" . $this->form_format_readonly("nomina_", $this->form_encode_input($nomina__look)) . "</span><span id=\"id_read_off_nomina_" . $sc_seq_vert . "\" class=\"css_read_off_nomina_" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_nomina_ . "\">";
   echo " <span id=\"idAjaxSelect_nomina_" .  $sc_seq_vert . "\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOddMult css_nomina__obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_nomina_" . $sc_seq_vert . "\" name=\"nomina_" . $sc_seq_vert . "\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['Lookup_nomina_'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->nomina_) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->nomina_)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_nomina_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_nomina_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['save_']) && $this->nmgp_cmp_hidden['save_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="save_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($this->save_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->save__1 = explode(";", trim($this->save_));
  } 
  else
  {
      if (empty($this->save_))
      {
          $this->save__1= array(); 
          $this->save_= "";
      } 
      else
      {
          $this->save__1= $this->save_; 
          $this->save_= ""; 
          foreach ($this->save__1 as $cada_save_)
          {
             if (!empty($save_))
             {
                 $this->save_.= ";"; 
             } 
             $this->save_.= $cada_save_; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOddMult css_save__line" id="hidden_field_data_save_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_save_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_save__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_save_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["save_"]) &&  $this->nmgp_cmp_readonly["save_"] == "on") { 

$save__look = "";
 if ($this->save_ == "1") { $save__look .= "" ;} 
 if (empty($save__look)) { $save__look = $this->save_; }
?>
<input type="hidden" name="save_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($save_) . "\">" . $save__look . ""; ?>
<?php } else { ?>

<?php

$save__look = "";
 if ($this->save_ == "1") { $save__look .= "" ;} 
 if (empty($save__look)) { $save__look = $this->save_; }
?>
<span id="id_read_on_save_<?php echo $sc_seq_vert ; ?>" class="css_save__line" style="<?php echo $sStyleReadLab_save_; ?>"><?php echo $this->form_format_readonly("save_", $this->form_encode_input($save__look)); ?></span><span id="id_read_off_save_<?php echo $sc_seq_vert ; ?>" class="css_read_off_save_ css_save__line" style="<?php echo $sStyleReadInp_save_; ?>"><?php echo "<div id=\"idAjaxCheckbox_save_" . $sc_seq_vert . "\" style=\"display: inline-block\" class=\"css_save__line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOddMult css_save__line"><?php $tempOptionId = "id-opt-save_" . $sc_seq_vert . "-1"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-save_ sc-ui-checkbox-save_<?php echo $sc_seq_vert ?>" name="save_<?php echo $sc_seq_vert ?>[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['Lookup_save_'][] = '1'; ?>
<?php  if (in_array("1", $this->save__1))  { echo " checked" ;} ?> onClick="nm_check_insert(<?php echo $sc_seq_vert ?>);" ><label for="<?php echo $tempOptionId ?>"></label></TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_save_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_save_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





   </tr>
<?php   
        if (isset($sCheckRead_id_))
       {
           $this->nmgp_cmp_readonly['id_'] = $sCheckRead_id_;
       }
       if ('display: none;' == $sStyleHidden_id_)
       {
           $this->nmgp_cmp_hidden['id_'] = 'off';
       }
       if (isset($sCheckRead_emproser_))
       {
           $this->nmgp_cmp_readonly['emproser_'] = $sCheckRead_emproser_;
       }
       if ('display: none;' == $sStyleHidden_emproser_)
       {
           $this->nmgp_cmp_hidden['emproser_'] = 'off';
       }
       if (isset($sCheckRead_tokenemp_))
       {
           $this->nmgp_cmp_readonly['tokenemp_'] = $sCheckRead_tokenemp_;
       }
       if ('display: none;' == $sStyleHidden_tokenemp_)
       {
           $this->nmgp_cmp_hidden['tokenemp_'] = 'off';
       }
       if (isset($sCheckRead_tokenpass_))
       {
           $this->nmgp_cmp_readonly['tokenpass_'] = $sCheckRead_tokenpass_;
       }
       if ('display: none;' == $sStyleHidden_tokenpass_)
       {
           $this->nmgp_cmp_hidden['tokenpass_'] = 'off';
       }
       if (isset($sCheckRead_prefijo_))
       {
           $this->nmgp_cmp_readonly['prefijo_'] = $sCheckRead_prefijo_;
       }
       if ('display: none;' == $sStyleHidden_prefijo_)
       {
           $this->nmgp_cmp_hidden['prefijo_'] = 'off';
       }
       if (isset($sCheckRead_ambiente_))
       {
           $this->nmgp_cmp_readonly['ambiente_'] = $sCheckRead_ambiente_;
       }
       if ('display: none;' == $sStyleHidden_ambiente_)
       {
           $this->nmgp_cmp_hidden['ambiente_'] = 'off';
       }
       if (isset($sCheckRead_nomina_))
       {
           $this->nmgp_cmp_readonly['nomina_'] = $sCheckRead_nomina_;
       }
       if ('display: none;' == $sStyleHidden_nomina_)
       {
           $this->nmgp_cmp_hidden['nomina_'] = 'off';
       }
       if (isset($sCheckRead_save_))
       {
           $this->nmgp_cmp_readonly['save_'] = $sCheckRead_save_;
       }
       if ('display: none;' == $sStyleHidden_save_)
       {
           $this->nmgp_cmp_hidden['save_'] = 'off';
       }

   }
   if ($Line_Add) 
   { 
       $this->New_Line = ob_get_contents();
       ob_end_clean();
       $this->nmgp_opcao = $guarda_nmgp_opcao;
       $this->form_vert_form_config_facturacion = $guarda_form_vert_form_config_facturacion;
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
if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['run_modal']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['run_modal'])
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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("form_config_facturacion");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("form_config_facturacion");
 parent.scAjaxDetailHeight("form_config_facturacion", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("form_config_facturacion", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("form_config_facturacion", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['sc_modal'])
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
			do_ajax_form_config_facturacion_add_new_line(); return false;
			 return;
		}
		if ($("#sc_b_new_t.sc-unique-btn-2").length && $("#sc_b_new_t.sc-unique-btn-2").is(":visible")) {
			nm_move ('novo');
			 return;
		}
		if ($("#sc_b_ins_t.sc-unique-btn-3").length && $("#sc_b_ins_t.sc-unique-btn-3").is(":visible")) {
			nm_atualiza ('incluir');
			 return;
		}
	}
	function scBtnFn_sys_format_alt() {
		if ($("#sc_b_upd_t.sc-unique-btn-4").length && $("#sc_b_upd_t.sc-unique-btn-4").is(":visible")) {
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
		if ($("#sc_b_sai_t.sc-unique-btn-5").length && $("#sc_b_sai_t.sc-unique-btn-5").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-6").length && $("#sc_b_sai_t.sc-unique-btn-6").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-7").length && $("#sc_b_sai_t.sc-unique-btn-7").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
	}
</script>
<?php
$_SESSION['sc_session'][$this->Ini->sc_page]['form_config_facturacion']['buttonStatus'] = $this->nmgp_botoes;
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
