<?php
class form_flota_planilla_detalle_form extends form_flota_planilla_detalle_apl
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

?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

<html<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmi_title'] . " planilla"); } else { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmu_title'] . " planilla"); } ?></TITLE>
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
<?php
if ($this->Embutida_form && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['sc_modal'] && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['sc_redir_atualiz']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['sc_redir_atualiz'] == 'ok')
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>form_flota_planilla_detalle/form_flota_planilla_detalle_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("form_flota_planilla_detalle_sajax_js.php");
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

include_once('form_flota_planilla_detalle_jquery.php');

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
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['recarga'];
}
if ('novo' == $opcao_botoes && $this->Embutida_form)
{
    $opcao_botoes = 'inicio';
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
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
 include_once("form_flota_planilla_detalle_js0.php");
?>
<script type="text/javascript"> 
  sc_quant_excl = <?php echo count($sc_check_excl); ?>; 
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
<input type="hidden" name="script_case_session" value="<?php  echo $this->form_encode_input(session_id()); ?>">
<input type="hidden" name="NM_cancel_return_new" value="<?php echo $this->NM_cancel_return_new ?>">
<input type="hidden" name="csrf_token" value="<?php echo $this->scCsrfGetToken() ?>" />
<?php
$_SESSION['scriptcase']['error_span_title']['form_flota_planilla_detalle'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['form_flota_planilla_detalle'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
<table id="main_table_form"  align="center" cellpadding=0 cellspacing=0  width="100%">
 <tr>
  <td>
  <div class="scFormBorder">
   <table width='100%' cellspacing=0 cellpadding=0>
<?php
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['dashboard_info']['maximized']))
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
        	<td id="lin1_col1" class="scFormHeaderFont"><span><?php if ($this->nmgp_opcao == "novo") { echo "" . $this->Ini->Nm_lang['lang_othr_frmi_title'] . " planilla"; } else { echo "" . $this->Ini->Nm_lang['lang_othr_frmu_title'] . " planilla"; } ?></span></td>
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['empty_filter'] = true;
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
   if (!isset($this->nmgp_cmp_hidden['maestro_id_']))
   {
       $this->nmgp_cmp_hidden['maestro_id_'] = 'off';
   }
?>
<TABLE align="center" id="hidden_bloco_0" class="scFormTable" width="100%" style="height: 100%;"><?php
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
   <?php if (isset($this->nmgp_cmp_hidden['vehiculo_id_']) && $this->nmgp_cmp_hidden['vehiculo_id_'] == 'off') { $sStyleHidden_vehiculo_id_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['vehiculo_id_']) || $this->nmgp_cmp_hidden['vehiculo_id_'] == 'on') {
      if (!isset($this->nm_new_label['vehiculo_id_'])) {
          $this->nm_new_label['vehiculo_id_'] = "Vehículos"; } ?>

    <TD class="scFormLabelOddMult css_vehiculo_id__label" id="hidden_field_label_vehiculo_id_" style="<?php echo $sStyleHidden_vehiculo_id_; ?>" > <?php echo $this->nm_new_label['vehiculo_id_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['conductor_id_']) && $this->nmgp_cmp_hidden['conductor_id_'] == 'off') { $sStyleHidden_conductor_id_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['conductor_id_']) || $this->nmgp_cmp_hidden['conductor_id_'] == 'on') {
      if (!isset($this->nm_new_label['conductor_id_'])) {
          $this->nm_new_label['conductor_id_'] = "Conductores"; } ?>

    <TD class="scFormLabelOddMult css_conductor_id__label" id="hidden_field_label_conductor_id_" style="<?php echo $sStyleHidden_conductor_id_; ?>" > <?php echo $this->nm_new_label['conductor_id_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['estado_']) && $this->nmgp_cmp_hidden['estado_'] == 'off') { $sStyleHidden_estado_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['estado_']) || $this->nmgp_cmp_hidden['estado_'] == 'on') {
      if (!isset($this->nm_new_label['estado_'])) {
          $this->nm_new_label['estado_'] = "Estado del vehículo"; } ?>

    <TD class="scFormLabelOddMult css_estado__label" id="hidden_field_label_estado_" style="<?php echo $sStyleHidden_estado_; ?>" > <?php echo $this->nm_new_label['estado_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['kilometraje_']) && $this->nmgp_cmp_hidden['kilometraje_'] == 'off') { $sStyleHidden_kilometraje_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['kilometraje_']) || $this->nmgp_cmp_hidden['kilometraje_'] == 'on') {
      if (!isset($this->nm_new_label['kilometraje_'])) {
          $this->nm_new_label['kilometraje_'] = "Kilometraje anterior (km)"; } ?>

    <TD class="scFormLabelOddMult css_kilometraje__label" id="hidden_field_label_kilometraje_" style="<?php echo $sStyleHidden_kilometraje_; ?>" > <?php echo $this->nm_new_label['kilometraje_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['kilometraje_actual_']) && $this->nmgp_cmp_hidden['kilometraje_actual_'] == 'off') { $sStyleHidden_kilometraje_actual_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['kilometraje_actual_']) || $this->nmgp_cmp_hidden['kilometraje_actual_'] == 'on') {
      if (!isset($this->nm_new_label['kilometraje_actual_'])) {
          $this->nm_new_label['kilometraje_actual_'] = "Kilometraje actual (km)"; } ?>

    <TD class="scFormLabelOddMult css_kilometraje_actual__label" id="hidden_field_label_kilometraje_actual_" style="<?php echo $sStyleHidden_kilometraje_actual_; ?>" > <?php echo $this->nm_new_label['kilometraje_actual_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['recorrido_']) && $this->nmgp_cmp_hidden['recorrido_'] == 'off') { $sStyleHidden_recorrido_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['recorrido_']) || $this->nmgp_cmp_hidden['recorrido_'] == 'on') {
      if (!isset($this->nm_new_label['recorrido_'])) {
          $this->nm_new_label['recorrido_'] = "Recorrido (km)"; } ?>

    <TD class="scFormLabelOddMult css_recorrido__label" id="hidden_field_label_recorrido_" style="<?php echo $sStyleHidden_recorrido_; ?>" > <?php echo $this->nm_new_label['recorrido_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['maestro_id_']) && $this->nmgp_cmp_hidden['maestro_id_'] == 'off') { $sStyleHidden_maestro_id_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['maestro_id_']) || $this->nmgp_cmp_hidden['maestro_id_'] == 'on') {
      if (!isset($this->nm_new_label['maestro_id_'])) {
          $this->nm_new_label['maestro_id_'] = "Maestro Id"; } ?>

    <TD class="scFormLabelOddMult css_maestro_id__label" id="hidden_field_label_maestro_id_" style="<?php echo $sStyleHidden_maestro_id_; ?>" > <?php echo $this->nm_new_label['maestro_id_'] ?> </TD>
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
   if ($Line_Add) 
   { 
       ob_start();
       $iStart = sizeof($this->form_vert_form_flota_planilla_detalle);
       $guarda_nmgp_opcao = $this->nmgp_opcao;
       $guarda_form_vert_form_flota_planilla_detalle = $this->form_vert_form_flota_planilla_detalle;
       $this->nmgp_opcao = 'novo';
   } 
   if ($this->Embutida_form && empty($this->form_vert_form_flota_planilla_detalle))
   {
       $sc_seq_vert = 0;
   }
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['id_']))
           {
               $this->nmgp_cmp_readonly['id_'] = 'on';
           }
   foreach ($this->form_vert_form_flota_planilla_detalle as $sc_seq_vert => $sc_lixo)
   {
       $this->loadRecordState($sc_seq_vert);
       $this->exento_tarifa_ = $this->form_vert_form_flota_planilla_detalle[$sc_seq_vert]['exento_tarifa_'];
       if (isset($this->Embutida_ronly) && $this->Embutida_ronly && !$Line_Add)
       {
           $this->nmgp_cmp_readonly['vehiculo_id_'] = true;
           $this->nmgp_cmp_readonly['conductor_id_'] = true;
           $this->nmgp_cmp_readonly['estado_'] = true;
           $this->nmgp_cmp_readonly['kilometraje_'] = true;
           $this->nmgp_cmp_readonly['kilometraje_actual_'] = true;
           $this->nmgp_cmp_readonly['recorrido_'] = true;
           $this->nmgp_cmp_readonly['maestro_id_'] = true;
           $this->nmgp_cmp_readonly['id_'] = true;
       }
       elseif ($Line_Add)
       {
           if (!isset($this->nmgp_cmp_readonly['vehiculo_id_']) || $this->nmgp_cmp_readonly['vehiculo_id_'] != "on") {$this->nmgp_cmp_readonly['vehiculo_id_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['conductor_id_']) || $this->nmgp_cmp_readonly['conductor_id_'] != "on") {$this->nmgp_cmp_readonly['conductor_id_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['estado_']) || $this->nmgp_cmp_readonly['estado_'] != "on") {$this->nmgp_cmp_readonly['estado_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['kilometraje_']) || $this->nmgp_cmp_readonly['kilometraje_'] != "on") {$this->nmgp_cmp_readonly['kilometraje_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['kilometraje_actual_']) || $this->nmgp_cmp_readonly['kilometraje_actual_'] != "on") {$this->nmgp_cmp_readonly['kilometraje_actual_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['recorrido_']) || $this->nmgp_cmp_readonly['recorrido_'] != "on") {$this->nmgp_cmp_readonly['recorrido_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['maestro_id_']) || $this->nmgp_cmp_readonly['maestro_id_'] != "on") {$this->nmgp_cmp_readonly['maestro_id_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['id_']) || $this->nmgp_cmp_readonly['id_'] != "on") {$this->nmgp_cmp_readonly['id_'] = false;}
       }
              foreach ($this->form_vert_form_preenchimento[$sc_seq_vert] as $sCmpNome => $mCmpVal)
              {
                  eval("\$this->" . $sCmpNome . " = \$mCmpVal;");
              }
        $this->vehiculo_id_ = $this->form_vert_form_flota_planilla_detalle[$sc_seq_vert]['vehiculo_id_']; 
       $vehiculo_id_ = $this->vehiculo_id_; 
       $sStyleHidden_vehiculo_id_ = '';
       if (isset($sCheckRead_vehiculo_id_))
       {
           unset($sCheckRead_vehiculo_id_);
       }
       if (isset($this->nmgp_cmp_readonly['vehiculo_id_']))
       {
           $sCheckRead_vehiculo_id_ = $this->nmgp_cmp_readonly['vehiculo_id_'];
       }
       if (isset($this->nmgp_cmp_hidden['vehiculo_id_']) && $this->nmgp_cmp_hidden['vehiculo_id_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['vehiculo_id_']);
           $sStyleHidden_vehiculo_id_ = 'display: none;';
       }
       $bTestReadOnly_vehiculo_id_ = true;
       $sStyleReadLab_vehiculo_id_ = 'display: none;';
       $sStyleReadInp_vehiculo_id_ = '';
       if (isset($this->nmgp_cmp_readonly['vehiculo_id_']) && $this->nmgp_cmp_readonly['vehiculo_id_'] == 'on')
       {
           $bTestReadOnly_vehiculo_id_ = false;
           unset($this->nmgp_cmp_readonly['vehiculo_id_']);
           $sStyleReadLab_vehiculo_id_ = '';
           $sStyleReadInp_vehiculo_id_ = 'display: none;';
       }
       $this->conductor_id_ = $this->form_vert_form_flota_planilla_detalle[$sc_seq_vert]['conductor_id_']; 
       $conductor_id_ = $this->conductor_id_; 
       $sStyleHidden_conductor_id_ = '';
       if (isset($sCheckRead_conductor_id_))
       {
           unset($sCheckRead_conductor_id_);
       }
       if (isset($this->nmgp_cmp_readonly['conductor_id_']))
       {
           $sCheckRead_conductor_id_ = $this->nmgp_cmp_readonly['conductor_id_'];
       }
       if (isset($this->nmgp_cmp_hidden['conductor_id_']) && $this->nmgp_cmp_hidden['conductor_id_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['conductor_id_']);
           $sStyleHidden_conductor_id_ = 'display: none;';
       }
       $bTestReadOnly_conductor_id_ = true;
       $sStyleReadLab_conductor_id_ = 'display: none;';
       $sStyleReadInp_conductor_id_ = '';
       if (isset($this->nmgp_cmp_readonly['conductor_id_']) && $this->nmgp_cmp_readonly['conductor_id_'] == 'on')
       {
           $bTestReadOnly_conductor_id_ = false;
           unset($this->nmgp_cmp_readonly['conductor_id_']);
           $sStyleReadLab_conductor_id_ = '';
           $sStyleReadInp_conductor_id_ = 'display: none;';
       }
       $this->estado_ = $this->form_vert_form_flota_planilla_detalle[$sc_seq_vert]['estado_']; 
       $estado_ = $this->estado_; 
       $sStyleHidden_estado_ = '';
       if (isset($sCheckRead_estado_))
       {
           unset($sCheckRead_estado_);
       }
       if (isset($this->nmgp_cmp_readonly['estado_']))
       {
           $sCheckRead_estado_ = $this->nmgp_cmp_readonly['estado_'];
       }
       if (isset($this->nmgp_cmp_hidden['estado_']) && $this->nmgp_cmp_hidden['estado_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['estado_']);
           $sStyleHidden_estado_ = 'display: none;';
       }
       $bTestReadOnly_estado_ = true;
       $sStyleReadLab_estado_ = 'display: none;';
       $sStyleReadInp_estado_ = '';
       if (isset($this->nmgp_cmp_readonly['estado_']) && $this->nmgp_cmp_readonly['estado_'] == 'on')
       {
           $bTestReadOnly_estado_ = false;
           unset($this->nmgp_cmp_readonly['estado_']);
           $sStyleReadLab_estado_ = '';
           $sStyleReadInp_estado_ = 'display: none;';
       }
       $this->kilometraje_ = $this->form_vert_form_flota_planilla_detalle[$sc_seq_vert]['kilometraje_']; 
       $kilometraje_ = $this->kilometraje_; 
       $sStyleHidden_kilometraje_ = '';
       if (isset($sCheckRead_kilometraje_))
       {
           unset($sCheckRead_kilometraje_);
       }
       if (isset($this->nmgp_cmp_readonly['kilometraje_']))
       {
           $sCheckRead_kilometraje_ = $this->nmgp_cmp_readonly['kilometraje_'];
       }
       if (isset($this->nmgp_cmp_hidden['kilometraje_']) && $this->nmgp_cmp_hidden['kilometraje_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['kilometraje_']);
           $sStyleHidden_kilometraje_ = 'display: none;';
       }
       $bTestReadOnly_kilometraje_ = true;
       $sStyleReadLab_kilometraje_ = 'display: none;';
       $sStyleReadInp_kilometraje_ = '';
       if (isset($this->nmgp_cmp_readonly['kilometraje_']) && $this->nmgp_cmp_readonly['kilometraje_'] == 'on')
       {
           $bTestReadOnly_kilometraje_ = false;
           unset($this->nmgp_cmp_readonly['kilometraje_']);
           $sStyleReadLab_kilometraje_ = '';
           $sStyleReadInp_kilometraje_ = 'display: none;';
       }
       $this->kilometraje_actual_ = $this->form_vert_form_flota_planilla_detalle[$sc_seq_vert]['kilometraje_actual_']; 
       $kilometraje_actual_ = $this->kilometraje_actual_; 
       $sStyleHidden_kilometraje_actual_ = '';
       if (isset($sCheckRead_kilometraje_actual_))
       {
           unset($sCheckRead_kilometraje_actual_);
       }
       if (isset($this->nmgp_cmp_readonly['kilometraje_actual_']))
       {
           $sCheckRead_kilometraje_actual_ = $this->nmgp_cmp_readonly['kilometraje_actual_'];
       }
       if (isset($this->nmgp_cmp_hidden['kilometraje_actual_']) && $this->nmgp_cmp_hidden['kilometraje_actual_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['kilometraje_actual_']);
           $sStyleHidden_kilometraje_actual_ = 'display: none;';
       }
       $bTestReadOnly_kilometraje_actual_ = true;
       $sStyleReadLab_kilometraje_actual_ = 'display: none;';
       $sStyleReadInp_kilometraje_actual_ = '';
       if (isset($this->nmgp_cmp_readonly['kilometraje_actual_']) && $this->nmgp_cmp_readonly['kilometraje_actual_'] == 'on')
       {
           $bTestReadOnly_kilometraje_actual_ = false;
           unset($this->nmgp_cmp_readonly['kilometraje_actual_']);
           $sStyleReadLab_kilometraje_actual_ = '';
           $sStyleReadInp_kilometraje_actual_ = 'display: none;';
       }
       $this->recorrido_ = $this->form_vert_form_flota_planilla_detalle[$sc_seq_vert]['recorrido_']; 
       $recorrido_ = $this->recorrido_; 
       $sStyleHidden_recorrido_ = '';
       if (isset($sCheckRead_recorrido_))
       {
           unset($sCheckRead_recorrido_);
       }
       if (isset($this->nmgp_cmp_readonly['recorrido_']))
       {
           $sCheckRead_recorrido_ = $this->nmgp_cmp_readonly['recorrido_'];
       }
       if (isset($this->nmgp_cmp_hidden['recorrido_']) && $this->nmgp_cmp_hidden['recorrido_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['recorrido_']);
           $sStyleHidden_recorrido_ = 'display: none;';
       }
       $bTestReadOnly_recorrido_ = true;
       $sStyleReadLab_recorrido_ = 'display: none;';
       $sStyleReadInp_recorrido_ = '';
       if (isset($this->nmgp_cmp_readonly['recorrido_']) && $this->nmgp_cmp_readonly['recorrido_'] == 'on')
       {
           $bTestReadOnly_recorrido_ = false;
           unset($this->nmgp_cmp_readonly['recorrido_']);
           $sStyleReadLab_recorrido_ = '';
           $sStyleReadInp_recorrido_ = 'display: none;';
       }
       $this->maestro_id_ = $this->form_vert_form_flota_planilla_detalle[$sc_seq_vert]['maestro_id_']; 
       $maestro_id_ = $this->maestro_id_; 
       if (!isset($this->nmgp_cmp_hidden['maestro_id_']))
       {
           $this->nmgp_cmp_hidden['maestro_id_'] = 'off';
       }
       $sStyleHidden_maestro_id_ = '';
       if (isset($sCheckRead_maestro_id_))
       {
           unset($sCheckRead_maestro_id_);
       }
       if (isset($this->nmgp_cmp_readonly['maestro_id_']))
       {
           $sCheckRead_maestro_id_ = $this->nmgp_cmp_readonly['maestro_id_'];
       }
       if (isset($this->nmgp_cmp_hidden['maestro_id_']) && $this->nmgp_cmp_hidden['maestro_id_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['maestro_id_']);
           $sStyleHidden_maestro_id_ = 'display: none;';
       }
       $bTestReadOnly_maestro_id_ = true;
       $sStyleReadLab_maestro_id_ = 'display: none;';
       $sStyleReadInp_maestro_id_ = '';
       if (isset($this->nmgp_cmp_readonly['maestro_id_']) && $this->nmgp_cmp_readonly['maestro_id_'] == 'on')
       {
           $bTestReadOnly_maestro_id_ = false;
           unset($this->nmgp_cmp_readonly['maestro_id_']);
           $sStyleReadLab_maestro_id_ = '';
           $sStyleReadInp_maestro_id_ = 'display: none;';
       }
       $this->id_ = $this->form_vert_form_flota_planilla_detalle[$sc_seq_vert]['id_']; 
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

       $nm_cor_fun_vert = ($nm_cor_fun_vert == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
       $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);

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
<?php echo nmButtonOutput($this->arr_buttons, "bmd_novo", "do_ajax_form_flota_planilla_detalle_add_new_line(" . $sc_seq_vert . ")", "do_ajax_form_flota_planilla_detalle_add_new_line(" . $sc_seq_vert . ")", "sc_new_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php }?>
<?php
  $Style_add_line = (!$Line_Add) ? "display: none" : "";
?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_cancelar", "do_ajax_form_flota_planilla_detalle_cancel_insert(" . $sc_seq_vert . ")", "do_ajax_form_flota_planilla_detalle_cancel_insert(" . $sc_seq_vert . ")", "sc_canceli_line_" . $sc_seq_vert . "", "", "", "" . $Style_add_line . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_cancelar", "do_ajax_form_flota_planilla_detalle_cancel_update(" . $sc_seq_vert . ")", "do_ajax_form_flota_planilla_detalle_cancel_update(" . $sc_seq_vert . ")", "sc_cancelu_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 </TD>
   <?php }?>
   <?php if (isset($this->nmgp_cmp_hidden['vehiculo_id_']) && $this->nmgp_cmp_hidden['vehiculo_id_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="vehiculo_id_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($this->vehiculo_id_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_vehiculo_id__line" id="hidden_field_data_vehiculo_id_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_vehiculo_id_; ?>"> 
<?php if ($bTestReadOnly_vehiculo_id_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["vehiculo_id_"]) &&  $this->nmgp_cmp_readonly["vehiculo_id_"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['Lookup_vehiculo_id_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['Lookup_vehiculo_id_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['Lookup_vehiculo_id_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['Lookup_vehiculo_id_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['Lookup_vehiculo_id_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['Lookup_vehiculo_id_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['Lookup_vehiculo_id_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['Lookup_vehiculo_id_'] = array(); 
    }

   $old_value_kilometraje_ = $this->kilometraje_;
   $old_value_kilometraje_actual_ = $this->kilometraje_actual_;
   $old_value_recorrido_ = $this->recorrido_;
   $old_value_maestro_id_ = $this->maestro_id_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();


   $unformatted_value_kilometraje_ = $this->kilometraje_;
   $unformatted_value_kilometraje_actual_ = $this->kilometraje_actual_;
   $unformatted_value_recorrido_ = $this->recorrido_;
   $unformatted_value_maestro_id_ = $this->maestro_id_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT id_vehiculo, placa  FROM vehiculos WHERE 1 " . $_SESSION['busqueda2'] . "";

   $this->kilometraje_ = $old_value_kilometraje_;
   $this->kilometraje_actual_ = $old_value_kilometraje_actual_;
   $this->recorrido_ = $old_value_recorrido_;
   $this->maestro_id_ = $old_value_maestro_id_;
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['Lookup_vehiculo_id_'][] = $rs->fields[0];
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
   $vehiculo_id__look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->vehiculo_id__1))
          {
              foreach ($this->vehiculo_id__1 as $tmp_vehiculo_id_)
              {
                  if (trim($tmp_vehiculo_id_) === trim($cadaselect[1])) { $vehiculo_id__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->vehiculo_id_) === trim($cadaselect[1])) { $vehiculo_id__look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="vehiculo_id_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($vehiculo_id_) . "\">" . $vehiculo_id__look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_vehiculo_id_();
   $x = 0 ; 
   $vehiculo_id__look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->vehiculo_id__1))
          {
              foreach ($this->vehiculo_id__1 as $tmp_vehiculo_id_)
              {
                  if (trim($tmp_vehiculo_id_) === trim($cadaselect[1])) { $vehiculo_id__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->vehiculo_id_) === trim($cadaselect[1])) { $vehiculo_id__look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($vehiculo_id__look))
          {
              $vehiculo_id__look = $this->vehiculo_id_;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_vehiculo_id_" . $sc_seq_vert . "\" class=\"css_vehiculo_id__line\" style=\"" .  $sStyleReadLab_vehiculo_id_ . "\">" . $this->form_encode_input($vehiculo_id__look) . "</span><span id=\"id_read_off_vehiculo_id_" . $sc_seq_vert . "\" class=\"css_read_off_vehiculo_id_\" style=\"white-space: nowrap; " . $sStyleReadInp_vehiculo_id_ . "\">";
   echo " <span id=\"idAjaxSelect_vehiculo_id_" .  $sc_seq_vert . "\"><select class=\"sc-js-input scFormObjectOddMult css_vehiculo_id__obj\" style=\"\" id=\"id_sc_field_vehiculo_id_" . $sc_seq_vert . "\" name=\"vehiculo_id_" . $sc_seq_vert . "\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['Lookup_vehiculo_id_'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;","Elija un vehículo") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->vehiculo_id_) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->vehiculo_id_)) 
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
 </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['conductor_id_']) && $this->nmgp_cmp_hidden['conductor_id_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="conductor_id_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($this->conductor_id_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_conductor_id__line" id="hidden_field_data_conductor_id_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_conductor_id_; ?>"> 
<?php if ($bTestReadOnly_conductor_id_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["conductor_id_"]) &&  $this->nmgp_cmp_readonly["conductor_id_"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['Lookup_conductor_id_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['Lookup_conductor_id_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['Lookup_conductor_id_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['Lookup_conductor_id_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['Lookup_conductor_id_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['Lookup_conductor_id_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['Lookup_conductor_id_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['Lookup_conductor_id_'] = array(); 
    }

   $old_value_kilometraje_ = $this->kilometraje_;
   $old_value_kilometraje_actual_ = $this->kilometraje_actual_;
   $old_value_recorrido_ = $this->recorrido_;
   $old_value_maestro_id_ = $this->maestro_id_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();


   $unformatted_value_kilometraje_ = $this->kilometraje_;
   $unformatted_value_kilometraje_actual_ = $this->kilometraje_actual_;
   $unformatted_value_recorrido_ = $this->recorrido_;
   $unformatted_value_maestro_id_ = $this->maestro_id_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT id_cliente, CONCAT(identificacion, ' - ', primer_nom, ' ', primer_apell)  FROM clientes WHERE act_inac = 0 AND conductor = 1 " . $_SESSION['busqueda'] . "  ORDER BY identificacion, ' - ', razon_social";

   $this->kilometraje_ = $old_value_kilometraje_;
   $this->kilometraje_actual_ = $old_value_kilometraje_actual_;
   $this->recorrido_ = $old_value_recorrido_;
   $this->maestro_id_ = $old_value_maestro_id_;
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['Lookup_conductor_id_'][] = $rs->fields[0];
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
   $conductor_id__look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->conductor_id__1))
          {
              foreach ($this->conductor_id__1 as $tmp_conductor_id_)
              {
                  if (trim($tmp_conductor_id_) === trim($cadaselect[1])) { $conductor_id__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->conductor_id_) === trim($cadaselect[1])) { $conductor_id__look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="conductor_id_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($conductor_id_) . "\">" . $conductor_id__look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_conductor_id_();
   $x = 0 ; 
   $conductor_id__look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->conductor_id__1))
          {
              foreach ($this->conductor_id__1 as $tmp_conductor_id_)
              {
                  if (trim($tmp_conductor_id_) === trim($cadaselect[1])) { $conductor_id__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->conductor_id_) === trim($cadaselect[1])) { $conductor_id__look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($conductor_id__look))
          {
              $conductor_id__look = $this->conductor_id_;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_conductor_id_" . $sc_seq_vert . "\" class=\"css_conductor_id__line\" style=\"" .  $sStyleReadLab_conductor_id_ . "\">" . $this->form_encode_input($conductor_id__look) . "</span><span id=\"id_read_off_conductor_id_" . $sc_seq_vert . "\" class=\"css_read_off_conductor_id_\" style=\"white-space: nowrap; " . $sStyleReadInp_conductor_id_ . "\">";
   echo " <span id=\"idAjaxSelect_conductor_id_" .  $sc_seq_vert . "\"><select class=\"sc-js-input scFormObjectOddMult css_conductor_id__obj\" style=\"\" id=\"id_sc_field_conductor_id_" . $sc_seq_vert . "\" name=\"conductor_id_" . $sc_seq_vert . "\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['Lookup_conductor_id_'][] = '0'; 
   echo "  <option value=\"0\">" . str_replace("<", "&lt;","Sin conductor") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->conductor_id_) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->conductor_id_)) 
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
 </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['estado_']) && $this->nmgp_cmp_hidden['estado_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="estado_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($this->estado_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_estado__line" id="hidden_field_data_estado_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_estado_; ?>"> 
<?php if ($bTestReadOnly_estado_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["estado_"]) &&  $this->nmgp_cmp_readonly["estado_"] == "on") { 

$estado__look = "";
 if ($this->estado_ == "1") { $estado__look .= "Disponible" ;} 
 if ($this->estado_ == "2") { $estado__look .= "Operación" ;} 
 if ($this->estado_ == "3") { $estado__look .= "	 No Disponible Falla Mecánica" ;} 
 if ($this->estado_ == "4") { $estado__look .= "	 No Disponible Accidente" ;} 
 if ($this->estado_ == "5") { $estado__look .= "No Disponible Inmovilización" ;} 
 if ($this->estado_ == "6") { $estado__look .= "No disponible doc. Legal" ;} 
 if (empty($estado__look)) { $estado__look = $this->estado_; }
?>
<input type="hidden" name="estado_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($estado_) . "\">" . $estado__look . ""; ?>
<?php } else { ?>
<?php

$estado__look = "";
 if ($this->estado_ == "1") { $estado__look .= "Disponible" ;} 
 if ($this->estado_ == "2") { $estado__look .= "Operación" ;} 
 if ($this->estado_ == "3") { $estado__look .= "	 No Disponible Falla Mecánica" ;} 
 if ($this->estado_ == "4") { $estado__look .= "	 No Disponible Accidente" ;} 
 if ($this->estado_ == "5") { $estado__look .= "No Disponible Inmovilización" ;} 
 if ($this->estado_ == "6") { $estado__look .= "No disponible doc. Legal" ;} 
 if (empty($estado__look)) { $estado__look = $this->estado_; }
?>
<span id="id_read_on_estado_<?php echo $sc_seq_vert ; ?>" class="css_estado__line"  style="<?php echo $sStyleReadLab_estado_; ?>"><?php echo $this->form_encode_input($estado__look); ?></span><span id="id_read_off_estado_<?php echo $sc_seq_vert ; ?>" class="css_read_off_estado_" style="white-space: nowrap; <?php echo $sStyleReadInp_estado_; ?>">
 <span id="idAjaxSelect_estado_<?php echo $sc_seq_vert ?>"><select class="sc-js-input scFormObjectOddMult css_estado__obj" style="" id="id_sc_field_estado_<?php echo $sc_seq_vert ?>" name="estado_<?php echo $sc_seq_vert ?>" size="1" alt="{type: 'select', enterTab: false}">
 <option  value="1" <?php  if ($this->estado_ == "1") { echo " selected" ;} ?>>Disponible</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['Lookup_estado_'][] = '1'; ?>
 <option  value="2" <?php  if ($this->estado_ == "2") { echo " selected" ;} ?>>Operación</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['Lookup_estado_'][] = '2'; ?>
 <option  value="3" <?php  if ($this->estado_ == "3") { echo " selected" ;} ?>>	 No Disponible Falla Mecánica</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['Lookup_estado_'][] = '3'; ?>
 <option  value="4" <?php  if ($this->estado_ == "4") { echo " selected" ;} ?>>	 No Disponible Accidente</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['Lookup_estado_'][] = '4'; ?>
 <option  value="5" <?php  if ($this->estado_ == "5") { echo " selected" ;} ?>>No Disponible Inmovilización</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['Lookup_estado_'][] = '5'; ?>
 <option  value="6" <?php  if ($this->estado_ == "6") { echo " selected" ;} ?>>No disponible doc. Legal</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['Lookup_estado_'][] = '6'; ?>
 </select></span>
</span><?php  }?>
 </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['kilometraje_']) && $this->nmgp_cmp_hidden['kilometraje_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="kilometraje_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($kilometraje_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_kilometraje__line" id="hidden_field_data_kilometraje_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_kilometraje_; ?>"> <input type="hidden" name="kilometraje_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($kilometraje_); ?>"><span id="id_ajax_label_kilometraje_<?php echo $sc_seq_vert; ?>"><?php echo nl2br($kilometraje_); ?></span>
 </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['kilometraje_actual_']) && $this->nmgp_cmp_hidden['kilometraje_actual_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="kilometraje_actual_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($kilometraje_actual_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_kilometraje_actual__line" id="hidden_field_data_kilometraje_actual_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_kilometraje_actual_; ?>"> <input type="hidden" name="kilometraje_actual_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($kilometraje_actual_); ?>"><span id="id_ajax_label_kilometraje_actual_<?php echo $sc_seq_vert; ?>"><?php echo nl2br($kilometraje_actual_); ?></span>
 </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['recorrido_']) && $this->nmgp_cmp_hidden['recorrido_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="recorrido_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($recorrido_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_recorrido__line" id="hidden_field_data_recorrido_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_recorrido_; ?>"> 
<?php if ($bTestReadOnly_recorrido_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["recorrido_"]) &&  $this->nmgp_cmp_readonly["recorrido_"] == "on") { 

 ?>
<input type="hidden" name="recorrido_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($recorrido_) . "\">" . $recorrido_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_recorrido_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-recorrido_<?php echo $sc_seq_vert ?> css_recorrido__line" style="<?php echo $sStyleReadLab_recorrido_; ?>"><?php echo $this->recorrido_; ?></span><span id="id_read_off_recorrido_<?php echo $sc_seq_vert ?>" class="css_read_off_recorrido_" style="white-space: nowrap;<?php echo $sStyleReadInp_recorrido_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_recorrido__obj" style="" id="id_sc_field_recorrido_<?php echo $sc_seq_vert ?>" type=text name="recorrido_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($recorrido_) ?>"
 size=11 alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['recorrido_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['recorrido_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['recorrido_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
 </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['maestro_id_']) && $this->nmgp_cmp_hidden['maestro_id_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="maestro_id_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($maestro_id_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_maestro_id__line" id="hidden_field_data_maestro_id_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_maestro_id_; ?>"> 
<?php if ($bTestReadOnly_maestro_id_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["maestro_id_"]) &&  $this->nmgp_cmp_readonly["maestro_id_"] == "on") { 

 ?>
<input type="hidden" name="maestro_id_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($maestro_id_) . "\">" . $maestro_id_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_maestro_id_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-maestro_id_<?php echo $sc_seq_vert ?> css_maestro_id__line" style="<?php echo $sStyleReadLab_maestro_id_; ?>"><?php echo $this->maestro_id_; ?></span><span id="id_read_off_maestro_id_<?php echo $sc_seq_vert ?>" class="css_read_off_maestro_id_" style="white-space: nowrap;<?php echo $sStyleReadInp_maestro_id_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_maestro_id__obj" style="" id="id_sc_field_maestro_id_<?php echo $sc_seq_vert ?>" type=text name="maestro_id_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($maestro_id_) ?>"
 size=11 alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['maestro_id_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['maestro_id_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['maestro_id_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
 </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['id_']) && $this->nmgp_cmp_hidden['id_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="id_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($id_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php if ((isset($this->Embutida_form) && $this->Embutida_form) || ($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir")) { ?>

    <TD class="scFormDataOddMult css_id__line" id="hidden_field_data_id_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_id_; ?>"> <span id="id_read_on_id_<?php echo $sc_seq_vert ?>" class="css_id__line" style="<?php echo $sStyleReadLab_id_; ?>"><?php echo $this->form_encode_input($this->id_); ?></span><span id="id_read_off_id_<?php echo $sc_seq_vert ?>" class="css_read_off_id_" style="<?php echo $sStyleReadInp_id_; ?>"><input type="hidden" id="id_sc_field_id_<?php echo $sc_seq_vert ?>" name="id_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($id_) . "\">"?>
<span id="id_ajax_label_id_<?php echo $sc_seq_vert; ?>"><?php echo nl2br($id_); ?></span>
</span></span> </TD>
   <?php }?>
<?php }?>





   </tr>
<?php   
        if (isset($sCheckRead_vehiculo_id_))
       {
           $this->nmgp_cmp_readonly['vehiculo_id_'] = $sCheckRead_vehiculo_id_;
       }
       if ('display: none;' == $sStyleHidden_vehiculo_id_)
       {
           $this->nmgp_cmp_hidden['vehiculo_id_'] = 'off';
       }
       if (isset($sCheckRead_conductor_id_))
       {
           $this->nmgp_cmp_readonly['conductor_id_'] = $sCheckRead_conductor_id_;
       }
       if ('display: none;' == $sStyleHidden_conductor_id_)
       {
           $this->nmgp_cmp_hidden['conductor_id_'] = 'off';
       }
       if (isset($sCheckRead_estado_))
       {
           $this->nmgp_cmp_readonly['estado_'] = $sCheckRead_estado_;
       }
       if ('display: none;' == $sStyleHidden_estado_)
       {
           $this->nmgp_cmp_hidden['estado_'] = 'off';
       }
       if (isset($sCheckRead_kilometraje_))
       {
           $this->nmgp_cmp_readonly['kilometraje_'] = $sCheckRead_kilometraje_;
       }
       if ('display: none;' == $sStyleHidden_kilometraje_)
       {
           $this->nmgp_cmp_hidden['kilometraje_'] = 'off';
       }
       if (isset($sCheckRead_kilometraje_actual_))
       {
           $this->nmgp_cmp_readonly['kilometraje_actual_'] = $sCheckRead_kilometraje_actual_;
       }
       if ('display: none;' == $sStyleHidden_kilometraje_actual_)
       {
           $this->nmgp_cmp_hidden['kilometraje_actual_'] = 'off';
       }
       if (isset($sCheckRead_recorrido_))
       {
           $this->nmgp_cmp_readonly['recorrido_'] = $sCheckRead_recorrido_;
       }
       if ('display: none;' == $sStyleHidden_recorrido_)
       {
           $this->nmgp_cmp_hidden['recorrido_'] = 'off';
       }
       if (isset($sCheckRead_maestro_id_))
       {
           $this->nmgp_cmp_readonly['maestro_id_'] = $sCheckRead_maestro_id_;
       }
       if ('display: none;' == $sStyleHidden_maestro_id_)
       {
           $this->nmgp_cmp_hidden['maestro_id_'] = 'off';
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
       $this->form_vert_form_flota_planilla_detalle = $guarda_form_vert_form_flota_planilla_detalle;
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['run_iframe'] != "R")
{
    $NM_btn = false;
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
?> 
     </td> 
     <td nowrap align="center" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
    if (($opcao_botoes != "novo") && ('total' != $this->form_paginacao)) {
        $sCondStyle = ($this->nmgp_botoes['first'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "binicio", "scBtnFn_sys_format_ini()", "scBtnFn_sys_format_ini()", "sc_b_ini_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-1", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && ('total' != $this->form_paginacao)) {
        $sCondStyle = ($this->nmgp_botoes['back'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bretorna", "scBtnFn_sys_format_ret()", "scBtnFn_sys_format_ret()", "sc_b_ret_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-2", "", "");?>
 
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
       <?php echo nmButtonOutput($this->arr_buttons, "bavanca", "scBtnFn_sys_format_ava()", "scBtnFn_sys_format_ava()", "sc_b_avc_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-3", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && ('total' != $this->form_paginacao)) {
        $sCondStyle = ($this->nmgp_botoes['last'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bfinal", "scBtnFn_sys_format_fim()", "scBtnFn_sys_format_fim()", "sc_b_fim_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-4", "", "");?>
 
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
    if (isset($this->NMSC_modal) && $this->NMSC_modal == "ok") {
        $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai_modal()", "scBtnFn_sys_format_sai_modal()", "sc_b_sai_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-5", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['run_iframe'] != "R")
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
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['run_iframe'] != "F") { if ('parcial' == $this->form_paginacao) {?><script>summary_atualiza(<?php echo ($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['reg_start'] + 1). ", " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['reg_qtd'] . ", " . ($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['total'] + 1)?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['run_iframe'] != "F") { if ('total' == $this->form_paginacao) {?><script>summary_atualiza(1, <?php echo $this->sc_max_reg . ", " . $this->sc_max_reg?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['run_iframe'] != "F") { ?><script>navpage_atualiza('<?php echo $this->SC_nav_page ?>');</script><?php } ?>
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
if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['run_modal']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['run_modal'])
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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("form_flota_planilla_detalle");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("form_flota_planilla_detalle");
 parent.scAjaxDetailHeight("form_flota_planilla_detalle", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("form_flota_planilla_detalle", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("form_flota_planilla_detalle", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['sc_modal'])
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
	function scBtnFn_sys_GridPermiteSeq() {
		if ($("#brec_b").length && $("#brec_b").is(":visible")) {
			nm_navpage(document.F1.nmgp_rec_b.value, 'P'); document.F1.nmgp_rec_b.value = '';
			 return;
		}
	}
	function scBtnFn_sys_format_ini() {
		if ($("#sc_b_ini_b.sc-unique-btn-1").length && $("#sc_b_ini_b.sc-unique-btn-1").is(":visible")) {
			nm_move ('inicio');
			 return;
		}
	}
	function scBtnFn_sys_format_ret() {
		if ($("#sc_b_ret_b.sc-unique-btn-2").length && $("#sc_b_ret_b.sc-unique-btn-2").is(":visible")) {
			nm_move ('retorna');
			 return;
		}
	}
	function scBtnFn_sys_format_ava() {
		if ($("#sc_b_avc_b.sc-unique-btn-3").length && $("#sc_b_avc_b.sc-unique-btn-3").is(":visible")) {
			nm_move ('avanca');
			 return;
		}
	}
	function scBtnFn_sys_format_fim() {
		if ($("#sc_b_fim_b.sc-unique-btn-4").length && $("#sc_b_fim_b.sc-unique-btn-4").is(":visible")) {
			nm_move ('final');
			 return;
		}
	}
	function scBtnFn_sys_format_sai_modal() {
		if ($("#sc_b_sai_b.sc-unique-btn-5").length && $("#sc_b_sai_b.sc-unique-btn-5").is(":visible")) {
			document.F6.action='<?php echo $nm_url_saida; ?>'; document.F6.submit(); return false;
			 return;
		}
	}
</script>
<?php
$_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_planilla_detalle']['buttonStatus'] = $this->nmgp_botoes;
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
