<?php
class form_bancos_detalle_form extends form_bancos_detalle_apl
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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmi_titl'] . " - bancos_detalle"); } else { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmu_titl'] . " - bancos_detalle"); } ?></TITLE>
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
if ($this->Embutida_form && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['sc_modal'] && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['sc_redir_atualiz']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['sc_redir_atualiz'] == 'ok')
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>form_bancos_detalle/form_bancos_detalle_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("form_bancos_detalle_sajax_js.php");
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

include_once('form_bancos_detalle_jquery.php');

?>
var applicationKeys = "";
applicationKeys += "ctrl+shift+right";
applicationKeys += ",";
applicationKeys += "ctrl+shift+left";
applicationKeys += ",";
applicationKeys += "ctrl+right";
applicationKeys += ",";
applicationKeys += "ctrl+left";
applicationKeys += ",";
applicationKeys += "alt+q";
applicationKeys += ",";
applicationKeys += "escape";
applicationKeys += ",";
applicationKeys += "ctrl+enter";
applicationKeys += ",";
applicationKeys += "ctrl+s";
applicationKeys += ",";
applicationKeys += "ctrl+delete";
applicationKeys += ",";
applicationKeys += "f1";
applicationKeys += ",";
applicationKeys += "ctrl+shift+c";

var hotkeyList = "";

function execHotKey(e, h) {
    var hotkey_fired = false;
  switch (true) {
    case (["ctrl+shift+right"].indexOf(h.key) > -1):
      hotkey_fired = process_hotkeys("sys_format_fim");
      break;
    case (["ctrl+shift+left"].indexOf(h.key) > -1):
      hotkey_fired = process_hotkeys("sys_format_ini");
      break;
    case (["ctrl+right"].indexOf(h.key) > -1):
      hotkey_fired = process_hotkeys("sys_format_ava");
      break;
    case (["ctrl+left"].indexOf(h.key) > -1):
      hotkey_fired = process_hotkeys("sys_format_ret");
      break;
    case (["alt+q"].indexOf(h.key) > -1):
      hotkey_fired = process_hotkeys("sys_format_sai");
      break;
    case (["escape"].indexOf(h.key) > -1):
      hotkey_fired = process_hotkeys("sys_format_cnl");
      break;
    case (["ctrl+enter"].indexOf(h.key) > -1):
      hotkey_fired = process_hotkeys("sys_format_inc");
      break;
    case (["ctrl+s"].indexOf(h.key) > -1):
      hotkey_fired = process_hotkeys("sys_format_alt");
      break;
    case (["ctrl+delete"].indexOf(h.key) > -1):
      hotkey_fired = process_hotkeys("sys_format_exc");
      break;
    case (["f1"].indexOf(h.key) > -1):
      hotkey_fired = process_hotkeys("sys_format_webh");
      break;
    case (["ctrl+shift+c"].indexOf(h.key) > -1):
      hotkey_fired = process_hotkeys("sys_format_copy");
      break;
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
  if (hotkey == "sys_format_fim") {
    if (typeof scBtnFn_sys_format_fim !== "undefined" && typeof scBtnFn_sys_format_fim === "function") {
      scBtnFn_sys_format_fim();
        return true;
    }
  }
  if (hotkey == "sys_format_ini") {
    if (typeof scBtnFn_sys_format_ini !== "undefined" && typeof scBtnFn_sys_format_ini === "function") {
      scBtnFn_sys_format_ini();
        return true;
    }
  }
  if (hotkey == "sys_format_ava") {
    if (typeof scBtnFn_sys_format_ava !== "undefined" && typeof scBtnFn_sys_format_ava === "function") {
      scBtnFn_sys_format_ava();
        return true;
    }
  }
  if (hotkey == "sys_format_ret") {
    if (typeof scBtnFn_sys_format_ret !== "undefined" && typeof scBtnFn_sys_format_ret === "function") {
      scBtnFn_sys_format_ret();
        return true;
    }
  }
  if (hotkey == "sys_format_sai") {
    if (typeof scBtnFn_sys_format_sai !== "undefined" && typeof scBtnFn_sys_format_sai === "function") {
      scBtnFn_sys_format_sai();
        return true;
    }
  }
  if (hotkey == "sys_format_cnl") {
    if (typeof scBtnFn_sys_format_cnl !== "undefined" && typeof scBtnFn_sys_format_cnl === "function") {
      scBtnFn_sys_format_cnl();
        return true;
    }
  }
  if (hotkey == "sys_format_inc") {
    if (typeof scBtnFn_sys_format_inc !== "undefined" && typeof scBtnFn_sys_format_inc === "function") {
      scBtnFn_sys_format_inc();
        return true;
    }
  }
  if (hotkey == "sys_format_alt") {
    if (typeof scBtnFn_sys_format_alt !== "undefined" && typeof scBtnFn_sys_format_alt === "function") {
      scBtnFn_sys_format_alt();
        return true;
    }
  }
  if (hotkey == "sys_format_exc") {
    if (typeof scBtnFn_sys_format_exc !== "undefined" && typeof scBtnFn_sys_format_exc === "function") {
      scBtnFn_sys_format_exc();
        return true;
    }
  }
  if (hotkey == "sys_format_webh") {
    if (typeof scBtnFn_sys_format_webh !== "undefined" && typeof scBtnFn_sys_format_webh === "function") {
      scBtnFn_sys_format_webh();
        return true;
    }
  }
  if (hotkey == "sys_format_copy") {
    if (typeof scBtnFn_sys_format_copy !== "undefined" && typeof scBtnFn_sys_format_copy === "function") {
      scBtnFn_sys_format_copy();
        return true;
    }
  }
    return false;
}

 var Dyn_Ini  = true;
 $(function() {


  scJQGeneralAdd();

  scJQPopupAdd('');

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
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['recarga'];
}
if ('novo' == $opcao_botoes && $this->Embutida_form)
{
    $opcao_botoes = 'inicio';
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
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
<script type="text/javascript" src="<?php  echo $this->Ini->path_js . "/nm_rpc.js" ?>"> 
</script> 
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
 include_once("form_bancos_detalle_js0.php");
?>
<script type="text/javascript" src="<?php  echo $this->Ini->path_js . "/nm_rpc.js" ?>"> 
</script> 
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
$_SESSION['scriptcase']['error_span_title']['form_bancos_detalle'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['form_bancos_detalle'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
<tr><td>
<?php
  if ($this->nmgp_form_empty)
  {
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['empty_filter'] = true;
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
   if (!isset($this->nmgp_cmp_hidden['id_banco_det_']))
   {
       $this->nmgp_cmp_hidden['id_banco_det_'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['id_bancos_']))
   {
       $this->nmgp_cmp_hidden['id_bancos_'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['documento_']))
   {
       $this->nmgp_cmp_hidden['documento_'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['band_']))
   {
       $this->nmgp_cmp_hidden['band_'] = 'off';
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

    <TD class="scFormLabelOddMult" <?php echo $Col_span ?>> &nbsp; </TD>
   
   <?php if ($this->Embutida_form && $this->nmgp_botoes['insert'] == "on") {?>
    <TD class="scFormLabelOddMult"  width="10">  </TD>
   <?php }?>
   <?php if ($this->Embutida_form && $this->nmgp_botoes['insert'] != "on") {?>
    <TD class="scFormLabelOddMult"  width="10"> &nbsp; </TD>
   <?php }?>
   <?php if (isset($this->nmgp_cmp_hidden['tip_pago_']) && $this->nmgp_cmp_hidden['tip_pago_'] == 'off') { $sStyleHidden_tip_pago_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['tip_pago_']) || $this->nmgp_cmp_hidden['tip_pago_'] == 'on') {
      if (!isset($this->nm_new_label['tip_pago_'])) {
          $this->nm_new_label['tip_pago_'] = "Abono a:"; } ?>

    <TD class="scFormLabelOddMult css_tip_pago__label" id="hidden_field_label_tip_pago_" style="<?php echo $sStyleHidden_tip_pago_; ?>" > <?php echo $this->nm_new_label['tip_pago_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['doc_']) && $this->nmgp_cmp_hidden['doc_'] == 'off') { $sStyleHidden_doc_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['doc_']) || $this->nmgp_cmp_hidden['doc_'] == 'on') {
      if (!isset($this->nm_new_label['doc_'])) {
          $this->nm_new_label['doc_'] = "Doc."; } ?>

    <TD class="scFormLabelOddMult css_doc__label" id="hidden_field_label_doc_" style="<?php echo $sStyleHidden_doc_; ?>" > <?php echo $this->nm_new_label['doc_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['fecha_vence_']) && $this->nmgp_cmp_hidden['fecha_vence_'] == 'off') { $sStyleHidden_fecha_vence_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['fecha_vence_']) || $this->nmgp_cmp_hidden['fecha_vence_'] == 'on') {
      if (!isset($this->nm_new_label['fecha_vence_'])) {
          $this->nm_new_label['fecha_vence_'] = "Fec.Vence"; } ?>

    <TD class="scFormLabelOddMult css_fecha_vence__label" id="hidden_field_label_fecha_vence_" style="<?php echo $sStyleHidden_fecha_vence_; ?>" > <?php echo $this->nm_new_label['fecha_vence_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['saldo_pendiente_']) && $this->nmgp_cmp_hidden['saldo_pendiente_'] == 'off') { $sStyleHidden_saldo_pendiente_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['saldo_pendiente_']) || $this->nmgp_cmp_hidden['saldo_pendiente_'] == 'on') {
      if (!isset($this->nm_new_label['saldo_pendiente_'])) {
          $this->nm_new_label['saldo_pendiente_'] = "Saldo actual"; } ?>

    <TD class="scFormLabelOddMult css_saldo_pendiente__label" id="hidden_field_label_saldo_pendiente_" style="<?php echo $sStyleHidden_saldo_pendiente_; ?>" > <?php echo $this->nm_new_label['saldo_pendiente_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['intereses_']) && $this->nmgp_cmp_hidden['intereses_'] == 'off') { $sStyleHidden_intereses_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['intereses_']) || $this->nmgp_cmp_hidden['intereses_'] == 'on') {
      if (!isset($this->nm_new_label['intereses_'])) {
          $this->nm_new_label['intereses_'] = "Intereses"; } ?>

    <TD class="scFormLabelOddMult css_intereses__label" id="hidden_field_label_intereses_" style="<?php echo $sStyleHidden_intereses_; ?>" > <?php echo $this->nm_new_label['intereses_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['mora_']) && $this->nmgp_cmp_hidden['mora_'] == 'off') { $sStyleHidden_mora_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['mora_']) || $this->nmgp_cmp_hidden['mora_'] == 'on') {
      if (!isset($this->nm_new_label['mora_'])) {
          $this->nm_new_label['mora_'] = "Mora"; } ?>

    <TD class="scFormLabelOddMult css_mora__label" id="hidden_field_label_mora_" style="<?php echo $sStyleHidden_mora_; ?>" > <?php echo $this->nm_new_label['mora_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['tipo_rete_']) && $this->nmgp_cmp_hidden['tipo_rete_'] == 'off') { $sStyleHidden_tipo_rete_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['tipo_rete_']) || $this->nmgp_cmp_hidden['tipo_rete_'] == 'on') {
      if (!isset($this->nm_new_label['tipo_rete_'])) {
          $this->nm_new_label['tipo_rete_'] = "Tipo Retencion"; } ?>

    <TD class="scFormLabelOddMult css_tipo_rete__label" id="hidden_field_label_tipo_rete_" style="<?php echo $sStyleHidden_tipo_rete_; ?>" > <?php echo $this->nm_new_label['tipo_rete_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['vlr_retefuente_']) && $this->nmgp_cmp_hidden['vlr_retefuente_'] == 'off') { $sStyleHidden_vlr_retefuente_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['vlr_retefuente_']) || $this->nmgp_cmp_hidden['vlr_retefuente_'] == 'on') {
      if (!isset($this->nm_new_label['vlr_retefuente_'])) {
          $this->nm_new_label['vlr_retefuente_'] = "Retefuente"; } ?>

    <TD class="scFormLabelOddMult css_vlr_retefuente__label" id="hidden_field_label_vlr_retefuente_" style="<?php echo $sStyleHidden_vlr_retefuente_; ?>" > <?php echo $this->nm_new_label['vlr_retefuente_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['vlr_reteiva_']) && $this->nmgp_cmp_hidden['vlr_reteiva_'] == 'off') { $sStyleHidden_vlr_reteiva_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['vlr_reteiva_']) || $this->nmgp_cmp_hidden['vlr_reteiva_'] == 'on') {
      if (!isset($this->nm_new_label['vlr_reteiva_'])) {
          $this->nm_new_label['vlr_reteiva_'] = "Reteiva"; } ?>

    <TD class="scFormLabelOddMult css_vlr_reteiva__label" id="hidden_field_label_vlr_reteiva_" style="<?php echo $sStyleHidden_vlr_reteiva_; ?>" > <?php echo $this->nm_new_label['vlr_reteiva_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['vlr_reteica_']) && $this->nmgp_cmp_hidden['vlr_reteica_'] == 'off') { $sStyleHidden_vlr_reteica_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['vlr_reteica_']) || $this->nmgp_cmp_hidden['vlr_reteica_'] == 'on') {
      if (!isset($this->nm_new_label['vlr_reteica_'])) {
          $this->nm_new_label['vlr_reteica_'] = "Reteica"; } ?>

    <TD class="scFormLabelOddMult css_vlr_reteica__label" id="hidden_field_label_vlr_reteica_" style="<?php echo $sStyleHidden_vlr_reteica_; ?>" > <?php echo $this->nm_new_label['vlr_reteica_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['retegarantia_']) && $this->nmgp_cmp_hidden['retegarantia_'] == 'off') { $sStyleHidden_retegarantia_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['retegarantia_']) || $this->nmgp_cmp_hidden['retegarantia_'] == 'on') {
      if (!isset($this->nm_new_label['retegarantia_'])) {
          $this->nm_new_label['retegarantia_'] = "Retegarantia"; } ?>

    <TD class="scFormLabelOddMult css_retegarantia__label" id="hidden_field_label_retegarantia_" style="<?php echo $sStyleHidden_retegarantia_; ?>" > <?php echo $this->nm_new_label['retegarantia_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['vlr_abono_']) && $this->nmgp_cmp_hidden['vlr_abono_'] == 'off') { $sStyleHidden_vlr_abono_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['vlr_abono_']) || $this->nmgp_cmp_hidden['vlr_abono_'] == 'on') {
      if (!isset($this->nm_new_label['vlr_abono_'])) {
          $this->nm_new_label['vlr_abono_'] = "Vlr Abono"; } ?>

    <TD class="scFormLabelOddMult css_vlr_abono__label" id="hidden_field_label_vlr_abono_" style="<?php echo $sStyleHidden_vlr_abono_; ?>" > <?php echo $this->nm_new_label['vlr_abono_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['vlr_dscto_']) && $this->nmgp_cmp_hidden['vlr_dscto_'] == 'off') { $sStyleHidden_vlr_dscto_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['vlr_dscto_']) || $this->nmgp_cmp_hidden['vlr_dscto_'] == 'on') {
      if (!isset($this->nm_new_label['vlr_dscto_'])) {
          $this->nm_new_label['vlr_dscto_'] = "Dscto"; } ?>

    <TD class="scFormLabelOddMult css_vlr_dscto__label" id="hidden_field_label_vlr_dscto_" style="<?php echo $sStyleHidden_vlr_dscto_; ?>" > <?php echo $this->nm_new_label['vlr_dscto_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['concepto_dscto_']) && $this->nmgp_cmp_hidden['concepto_dscto_'] == 'off') { $sStyleHidden_concepto_dscto_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['concepto_dscto_']) || $this->nmgp_cmp_hidden['concepto_dscto_'] == 'on') {
      if (!isset($this->nm_new_label['concepto_dscto_'])) {
          $this->nm_new_label['concepto_dscto_'] = ""; } ?>

    <TD class="scFormLabelOddMult css_concepto_dscto__label" id="hidden_field_label_concepto_dscto_" style="<?php echo $sStyleHidden_concepto_dscto_; ?>" > <?php echo $this->nm_new_label['concepto_dscto_'] ?><span class="scFormPopupBubble sc-help-in-header" style="display: inline-block"><span class="scFormPopupTrigger"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "return false;", "return false;", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span><style type="text/css">.sc-help-in-header > span > a > img { opacity: 100}</style><table class="scFormPopup"><tbody><?php
if (isset($_SESSION['scriptcase']['reg_conf']['html_dir']) && $_SESSION['scriptcase']['reg_conf']['html_dir'] == " DIR='RTL'") {
?>
<tr><td class="scFormPopupTopRight scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopLeft scFormPopupCorner"></td></tr><tr><td class="scFormPopupRight"></td><td class="scFormPopupContent">Insertar concepto del descuento</td><td class="scFormPopupLeft"></td></tr><tr><td class="scFormPopupBottomRight scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomLeft scFormPopupCorner"></td></tr><?php
} else {
?>
<tr><td class="scFormPopupTopLeft scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopRight scFormPopupCorner"></td></tr><tr><td class="scFormPopupLeft"></td><td class="scFormPopupContent">Insertar concepto del descuento</td><td class="scFormPopupRight"></td></tr><tr><td class="scFormPopupBottomLeft scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomRight scFormPopupCorner"></td></tr><?php
}
?>
</tbody></table></span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['ajuste_peso_']) && $this->nmgp_cmp_hidden['ajuste_peso_'] == 'off') { $sStyleHidden_ajuste_peso_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['ajuste_peso_']) || $this->nmgp_cmp_hidden['ajuste_peso_'] == 'on') {
      if (!isset($this->nm_new_label['ajuste_peso_'])) {
          $this->nm_new_label['ajuste_peso_'] = "Val. Ajuste"; } ?>

    <TD class="scFormLabelOddMult css_ajuste_peso__label" id="hidden_field_label_ajuste_peso_" style="<?php echo $sStyleHidden_ajuste_peso_; ?>" > <?php echo $this->nm_new_label['ajuste_peso_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['neg_pos_']) && $this->nmgp_cmp_hidden['neg_pos_'] == 'off') { $sStyleHidden_neg_pos_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['neg_pos_']) || $this->nmgp_cmp_hidden['neg_pos_'] == 'on') {
      if (!isset($this->nm_new_label['neg_pos_'])) {
          $this->nm_new_label['neg_pos_'] = "Ajuste Peso"; } ?>

    <TD class="scFormLabelOddMult css_neg_pos__label" id="hidden_field_label_neg_pos_" style="<?php echo $sStyleHidden_neg_pos_; ?>" > <?php echo $this->nm_new_label['neg_pos_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['vlr_total_']) && $this->nmgp_cmp_hidden['vlr_total_'] == 'off') { $sStyleHidden_vlr_total_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['vlr_total_']) || $this->nmgp_cmp_hidden['vlr_total_'] == 'on') {
      if (!isset($this->nm_new_label['vlr_total_'])) {
          $this->nm_new_label['vlr_total_'] = "Total"; } ?>

    <TD class="scFormLabelOddMult css_vlr_total__label" id="hidden_field_label_vlr_total_" style="<?php echo $sStyleHidden_vlr_total_; ?>" > <?php echo $this->nm_new_label['vlr_total_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['band_']) && $this->nmgp_cmp_hidden['band_'] == 'off') { $sStyleHidden_band_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['band_']) || $this->nmgp_cmp_hidden['band_'] == 'on') {
      if (!isset($this->nm_new_label['band_'])) {
          $this->nm_new_label['band_'] = "Band"; } ?>

    <TD class="scFormLabelOddMult css_band__label" id="hidden_field_label_band_" style="<?php echo $sStyleHidden_band_; ?>" > <?php echo $this->nm_new_label['band_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['id_bancos_']) && $this->nmgp_cmp_hidden['id_bancos_'] == 'off') { $sStyleHidden_id_bancos_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['id_bancos_']) || $this->nmgp_cmp_hidden['id_bancos_'] == 'on') {
      if (!isset($this->nm_new_label['id_bancos_'])) {
          $this->nm_new_label['id_bancos_'] = "Id Bancos"; } ?>

    <TD class="scFormLabelOddMult css_id_bancos__label" id="hidden_field_label_id_bancos_" style="<?php echo $sStyleHidden_id_bancos_; ?>" > <?php echo $this->nm_new_label['id_bancos_'] ?> </TD>
   <?php } ?>

   <?php if ((!isset($this->nmgp_cmp_hidden['id_banco_det_']) || $this->nmgp_cmp_hidden['id_banco_det_'] == 'on') && ((isset($this->Embutida_form) && $this->Embutida_form) || ($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir"))) { 
      if (!isset($this->nm_new_label['id_banco_det_'])) {
          $this->nm_new_label['id_banco_det_'] = "Id Banco Det"; } ?>

    <TD class="scFormLabelOddMult css_id_banco_det__label" id="hidden_field_label_id_banco_det_" style="<?php echo $sStyleHidden_id_banco_det_; ?>" > <?php echo $this->nm_new_label['id_banco_det_'] ?> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['documento_']) && $this->nmgp_cmp_hidden['documento_'] == 'off') { $sStyleHidden_documento_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['documento_']) || $this->nmgp_cmp_hidden['documento_'] == 'on') {
      if (!isset($this->nm_new_label['documento_'])) {
          $this->nm_new_label['documento_'] = "Factura"; } ?>

    <TD class="scFormLabelOddMult css_documento__label" id="hidden_field_label_documento_" style="<?php echo $sStyleHidden_documento_; ?>" > <?php echo $this->nm_new_label['documento_'] ?> </TD>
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
       $iStart = sizeof($this->form_vert_form_bancos_detalle);
       $guarda_nmgp_opcao = $this->nmgp_opcao;
       $guarda_form_vert_form_bancos_detalle = $this->form_vert_form_bancos_detalle;
       $this->nmgp_opcao = 'novo';
   } 
   if ($this->Embutida_form && empty($this->form_vert_form_bancos_detalle))
   {
       $sc_seq_vert = 0;
   }
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['id_banco_det_']))
           {
               $this->nmgp_cmp_readonly['id_banco_det_'] = 'on';
           }
   foreach ($this->form_vert_form_bancos_detalle as $sc_seq_vert => $sc_lixo)
   {
       $this->loadRecordState($sc_seq_vert);
       $this->perdidadpp_ = $this->form_vert_form_bancos_detalle[$sc_seq_vert]['perdidadpp_'];
       if (isset($this->Embutida_ronly) && $this->Embutida_ronly && !$Line_Add)
       {
           $this->nmgp_cmp_readonly['tip_pago_'] = true;
           $this->nmgp_cmp_readonly['doc_'] = true;
           $this->nmgp_cmp_readonly['fecha_vence_'] = true;
           $this->nmgp_cmp_readonly['saldo_pendiente_'] = true;
           $this->nmgp_cmp_readonly['intereses_'] = true;
           $this->nmgp_cmp_readonly['mora_'] = true;
           $this->nmgp_cmp_readonly['tipo_rete_'] = true;
           $this->nmgp_cmp_readonly['vlr_retefuente_'] = true;
           $this->nmgp_cmp_readonly['vlr_reteiva_'] = true;
           $this->nmgp_cmp_readonly['vlr_reteica_'] = true;
           $this->nmgp_cmp_readonly['retegarantia_'] = true;
           $this->nmgp_cmp_readonly['vlr_abono_'] = true;
           $this->nmgp_cmp_readonly['vlr_dscto_'] = true;
           $this->nmgp_cmp_readonly['concepto_dscto_'] = true;
           $this->nmgp_cmp_readonly['ajuste_peso_'] = true;
           $this->nmgp_cmp_readonly['neg_pos_'] = true;
           $this->nmgp_cmp_readonly['vlr_total_'] = true;
           $this->nmgp_cmp_readonly['band_'] = true;
           $this->nmgp_cmp_readonly['id_bancos_'] = true;
           $this->nmgp_cmp_readonly['id_banco_det_'] = true;
           $this->nmgp_cmp_readonly['documento_'] = true;
       }
       elseif ($Line_Add)
       {
           if (!isset($this->nmgp_cmp_readonly['tip_pago_']) || $this->nmgp_cmp_readonly['tip_pago_'] != "on") {$this->nmgp_cmp_readonly['tip_pago_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['doc_']) || $this->nmgp_cmp_readonly['doc_'] != "on") {$this->nmgp_cmp_readonly['doc_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['fecha_vence_']) || $this->nmgp_cmp_readonly['fecha_vence_'] != "on") {$this->nmgp_cmp_readonly['fecha_vence_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['saldo_pendiente_']) || $this->nmgp_cmp_readonly['saldo_pendiente_'] != "on") {$this->nmgp_cmp_readonly['saldo_pendiente_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['intereses_']) || $this->nmgp_cmp_readonly['intereses_'] != "on") {$this->nmgp_cmp_readonly['intereses_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['mora_']) || $this->nmgp_cmp_readonly['mora_'] != "on") {$this->nmgp_cmp_readonly['mora_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['tipo_rete_']) || $this->nmgp_cmp_readonly['tipo_rete_'] != "on") {$this->nmgp_cmp_readonly['tipo_rete_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['vlr_retefuente_']) || $this->nmgp_cmp_readonly['vlr_retefuente_'] != "on") {$this->nmgp_cmp_readonly['vlr_retefuente_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['vlr_reteiva_']) || $this->nmgp_cmp_readonly['vlr_reteiva_'] != "on") {$this->nmgp_cmp_readonly['vlr_reteiva_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['vlr_reteica_']) || $this->nmgp_cmp_readonly['vlr_reteica_'] != "on") {$this->nmgp_cmp_readonly['vlr_reteica_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['retegarantia_']) || $this->nmgp_cmp_readonly['retegarantia_'] != "on") {$this->nmgp_cmp_readonly['retegarantia_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['vlr_abono_']) || $this->nmgp_cmp_readonly['vlr_abono_'] != "on") {$this->nmgp_cmp_readonly['vlr_abono_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['vlr_dscto_']) || $this->nmgp_cmp_readonly['vlr_dscto_'] != "on") {$this->nmgp_cmp_readonly['vlr_dscto_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['concepto_dscto_']) || $this->nmgp_cmp_readonly['concepto_dscto_'] != "on") {$this->nmgp_cmp_readonly['concepto_dscto_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['ajuste_peso_']) || $this->nmgp_cmp_readonly['ajuste_peso_'] != "on") {$this->nmgp_cmp_readonly['ajuste_peso_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['neg_pos_']) || $this->nmgp_cmp_readonly['neg_pos_'] != "on") {$this->nmgp_cmp_readonly['neg_pos_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['vlr_total_']) || $this->nmgp_cmp_readonly['vlr_total_'] != "on") {$this->nmgp_cmp_readonly['vlr_total_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['band_']) || $this->nmgp_cmp_readonly['band_'] != "on") {$this->nmgp_cmp_readonly['band_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['id_bancos_']) || $this->nmgp_cmp_readonly['id_bancos_'] != "on") {$this->nmgp_cmp_readonly['id_bancos_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['id_banco_det_']) || $this->nmgp_cmp_readonly['id_banco_det_'] != "on") {$this->nmgp_cmp_readonly['id_banco_det_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['documento_']) || $this->nmgp_cmp_readonly['documento_'] != "on") {$this->nmgp_cmp_readonly['documento_'] = false;}
       }
            if (isset($this->form_vert_form_preenchimento[$sc_seq_vert])) {
              foreach ($this->form_vert_form_preenchimento[$sc_seq_vert] as $sCmpNome => $mCmpVal)
              {
                  eval("\$this->" . $sCmpNome . " = \$mCmpVal;");
              }
            }
        $this->tip_pago_ = $this->form_vert_form_bancos_detalle[$sc_seq_vert]['tip_pago_']; 
       $tip_pago_ = $this->tip_pago_; 
       $sStyleHidden_tip_pago_ = '';
       if (isset($sCheckRead_tip_pago_))
       {
           unset($sCheckRead_tip_pago_);
       }
       if (isset($this->nmgp_cmp_readonly['tip_pago_']))
       {
           $sCheckRead_tip_pago_ = $this->nmgp_cmp_readonly['tip_pago_'];
       }
       if (isset($this->nmgp_cmp_hidden['tip_pago_']) && $this->nmgp_cmp_hidden['tip_pago_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['tip_pago_']);
           $sStyleHidden_tip_pago_ = 'display: none;';
       }
       $bTestReadOnly_tip_pago_ = true;
       $sStyleReadLab_tip_pago_ = 'display: none;';
       $sStyleReadInp_tip_pago_ = '';
       if (isset($this->nmgp_cmp_readonly['tip_pago_']) && $this->nmgp_cmp_readonly['tip_pago_'] == 'on')
       {
           $bTestReadOnly_tip_pago_ = false;
           unset($this->nmgp_cmp_readonly['tip_pago_']);
           $sStyleReadLab_tip_pago_ = '';
           $sStyleReadInp_tip_pago_ = 'display: none;';
       }
       $this->doc_ = $this->form_vert_form_bancos_detalle[$sc_seq_vert]['doc_']; 
       $doc_ = $this->doc_; 
       $sStyleHidden_doc_ = '';
       if (isset($sCheckRead_doc_))
       {
           unset($sCheckRead_doc_);
       }
       if (isset($this->nmgp_cmp_readonly['doc_']))
       {
           $sCheckRead_doc_ = $this->nmgp_cmp_readonly['doc_'];
       }
       if (isset($this->nmgp_cmp_hidden['doc_']) && $this->nmgp_cmp_hidden['doc_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['doc_']);
           $sStyleHidden_doc_ = 'display: none;';
       }
       $bTestReadOnly_doc_ = true;
       $sStyleReadLab_doc_ = 'display: none;';
       $sStyleReadInp_doc_ = '';
       if (isset($this->nmgp_cmp_readonly['doc_']) && $this->nmgp_cmp_readonly['doc_'] == 'on')
       {
           $bTestReadOnly_doc_ = false;
           unset($this->nmgp_cmp_readonly['doc_']);
           $sStyleReadLab_doc_ = '';
           $sStyleReadInp_doc_ = 'display: none;';
       }
       $this->fecha_vence_ = $this->form_vert_form_bancos_detalle[$sc_seq_vert]['fecha_vence_']; 
       $fecha_vence_ = $this->fecha_vence_; 
       $sStyleHidden_fecha_vence_ = '';
       if (isset($sCheckRead_fecha_vence_))
       {
           unset($sCheckRead_fecha_vence_);
       }
       if (isset($this->nmgp_cmp_readonly['fecha_vence_']))
       {
           $sCheckRead_fecha_vence_ = $this->nmgp_cmp_readonly['fecha_vence_'];
       }
       if (isset($this->nmgp_cmp_hidden['fecha_vence_']) && $this->nmgp_cmp_hidden['fecha_vence_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['fecha_vence_']);
           $sStyleHidden_fecha_vence_ = 'display: none;';
       }
       $bTestReadOnly_fecha_vence_ = true;
       $sStyleReadLab_fecha_vence_ = 'display: none;';
       $sStyleReadInp_fecha_vence_ = '';
       if (isset($this->nmgp_cmp_readonly['fecha_vence_']) && $this->nmgp_cmp_readonly['fecha_vence_'] == 'on')
       {
           $bTestReadOnly_fecha_vence_ = false;
           unset($this->nmgp_cmp_readonly['fecha_vence_']);
           $sStyleReadLab_fecha_vence_ = '';
           $sStyleReadInp_fecha_vence_ = 'display: none;';
       }
       $this->saldo_pendiente_ = $this->form_vert_form_bancos_detalle[$sc_seq_vert]['saldo_pendiente_']; 
       $saldo_pendiente_ = $this->saldo_pendiente_; 
       $sStyleHidden_saldo_pendiente_ = '';
       if (isset($sCheckRead_saldo_pendiente_))
       {
           unset($sCheckRead_saldo_pendiente_);
       }
       if (isset($this->nmgp_cmp_readonly['saldo_pendiente_']))
       {
           $sCheckRead_saldo_pendiente_ = $this->nmgp_cmp_readonly['saldo_pendiente_'];
       }
       if (isset($this->nmgp_cmp_hidden['saldo_pendiente_']) && $this->nmgp_cmp_hidden['saldo_pendiente_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['saldo_pendiente_']);
           $sStyleHidden_saldo_pendiente_ = 'display: none;';
       }
       $bTestReadOnly_saldo_pendiente_ = true;
       $sStyleReadLab_saldo_pendiente_ = 'display: none;';
       $sStyleReadInp_saldo_pendiente_ = '';
       if (isset($this->nmgp_cmp_readonly['saldo_pendiente_']) && $this->nmgp_cmp_readonly['saldo_pendiente_'] == 'on')
       {
           $bTestReadOnly_saldo_pendiente_ = false;
           unset($this->nmgp_cmp_readonly['saldo_pendiente_']);
           $sStyleReadLab_saldo_pendiente_ = '';
           $sStyleReadInp_saldo_pendiente_ = 'display: none;';
       }
       $this->intereses_ = $this->form_vert_form_bancos_detalle[$sc_seq_vert]['intereses_']; 
       $intereses_ = $this->intereses_; 
       $sStyleHidden_intereses_ = '';
       if (isset($sCheckRead_intereses_))
       {
           unset($sCheckRead_intereses_);
       }
       if (isset($this->nmgp_cmp_readonly['intereses_']))
       {
           $sCheckRead_intereses_ = $this->nmgp_cmp_readonly['intereses_'];
       }
       if (isset($this->nmgp_cmp_hidden['intereses_']) && $this->nmgp_cmp_hidden['intereses_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['intereses_']);
           $sStyleHidden_intereses_ = 'display: none;';
       }
       $bTestReadOnly_intereses_ = true;
       $sStyleReadLab_intereses_ = 'display: none;';
       $sStyleReadInp_intereses_ = '';
       if (isset($this->nmgp_cmp_readonly['intereses_']) && $this->nmgp_cmp_readonly['intereses_'] == 'on')
       {
           $bTestReadOnly_intereses_ = false;
           unset($this->nmgp_cmp_readonly['intereses_']);
           $sStyleReadLab_intereses_ = '';
           $sStyleReadInp_intereses_ = 'display: none;';
       }
       $this->mora_ = $this->form_vert_form_bancos_detalle[$sc_seq_vert]['mora_']; 
       $mora_ = $this->mora_; 
       $sStyleHidden_mora_ = '';
       if (isset($sCheckRead_mora_))
       {
           unset($sCheckRead_mora_);
       }
       if (isset($this->nmgp_cmp_readonly['mora_']))
       {
           $sCheckRead_mora_ = $this->nmgp_cmp_readonly['mora_'];
       }
       if (isset($this->nmgp_cmp_hidden['mora_']) && $this->nmgp_cmp_hidden['mora_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['mora_']);
           $sStyleHidden_mora_ = 'display: none;';
       }
       $bTestReadOnly_mora_ = true;
       $sStyleReadLab_mora_ = 'display: none;';
       $sStyleReadInp_mora_ = '';
       if (isset($this->nmgp_cmp_readonly['mora_']) && $this->nmgp_cmp_readonly['mora_'] == 'on')
       {
           $bTestReadOnly_mora_ = false;
           unset($this->nmgp_cmp_readonly['mora_']);
           $sStyleReadLab_mora_ = '';
           $sStyleReadInp_mora_ = 'display: none;';
       }
       $this->tipo_rete_ = $this->form_vert_form_bancos_detalle[$sc_seq_vert]['tipo_rete_']; 
       $tipo_rete_ = $this->tipo_rete_; 
       $sStyleHidden_tipo_rete_ = '';
       if (isset($sCheckRead_tipo_rete_))
       {
           unset($sCheckRead_tipo_rete_);
       }
       if (isset($this->nmgp_cmp_readonly['tipo_rete_']))
       {
           $sCheckRead_tipo_rete_ = $this->nmgp_cmp_readonly['tipo_rete_'];
       }
       if (isset($this->nmgp_cmp_hidden['tipo_rete_']) && $this->nmgp_cmp_hidden['tipo_rete_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['tipo_rete_']);
           $sStyleHidden_tipo_rete_ = 'display: none;';
       }
       $bTestReadOnly_tipo_rete_ = true;
       $sStyleReadLab_tipo_rete_ = 'display: none;';
       $sStyleReadInp_tipo_rete_ = '';
       if (isset($this->nmgp_cmp_readonly['tipo_rete_']) && $this->nmgp_cmp_readonly['tipo_rete_'] == 'on')
       {
           $bTestReadOnly_tipo_rete_ = false;
           unset($this->nmgp_cmp_readonly['tipo_rete_']);
           $sStyleReadLab_tipo_rete_ = '';
           $sStyleReadInp_tipo_rete_ = 'display: none;';
       }
       $this->vlr_retefuente_ = $this->form_vert_form_bancos_detalle[$sc_seq_vert]['vlr_retefuente_']; 
       $vlr_retefuente_ = $this->vlr_retefuente_; 
       $sStyleHidden_vlr_retefuente_ = '';
       if (isset($sCheckRead_vlr_retefuente_))
       {
           unset($sCheckRead_vlr_retefuente_);
       }
       if (isset($this->nmgp_cmp_readonly['vlr_retefuente_']))
       {
           $sCheckRead_vlr_retefuente_ = $this->nmgp_cmp_readonly['vlr_retefuente_'];
       }
       if (isset($this->nmgp_cmp_hidden['vlr_retefuente_']) && $this->nmgp_cmp_hidden['vlr_retefuente_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['vlr_retefuente_']);
           $sStyleHidden_vlr_retefuente_ = 'display: none;';
       }
       $bTestReadOnly_vlr_retefuente_ = true;
       $sStyleReadLab_vlr_retefuente_ = 'display: none;';
       $sStyleReadInp_vlr_retefuente_ = '';
       if (isset($this->nmgp_cmp_readonly['vlr_retefuente_']) && $this->nmgp_cmp_readonly['vlr_retefuente_'] == 'on')
       {
           $bTestReadOnly_vlr_retefuente_ = false;
           unset($this->nmgp_cmp_readonly['vlr_retefuente_']);
           $sStyleReadLab_vlr_retefuente_ = '';
           $sStyleReadInp_vlr_retefuente_ = 'display: none;';
       }
       $this->vlr_reteiva_ = $this->form_vert_form_bancos_detalle[$sc_seq_vert]['vlr_reteiva_']; 
       $vlr_reteiva_ = $this->vlr_reteiva_; 
       $sStyleHidden_vlr_reteiva_ = '';
       if (isset($sCheckRead_vlr_reteiva_))
       {
           unset($sCheckRead_vlr_reteiva_);
       }
       if (isset($this->nmgp_cmp_readonly['vlr_reteiva_']))
       {
           $sCheckRead_vlr_reteiva_ = $this->nmgp_cmp_readonly['vlr_reteiva_'];
       }
       if (isset($this->nmgp_cmp_hidden['vlr_reteiva_']) && $this->nmgp_cmp_hidden['vlr_reteiva_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['vlr_reteiva_']);
           $sStyleHidden_vlr_reteiva_ = 'display: none;';
       }
       $bTestReadOnly_vlr_reteiva_ = true;
       $sStyleReadLab_vlr_reteiva_ = 'display: none;';
       $sStyleReadInp_vlr_reteiva_ = '';
       if (isset($this->nmgp_cmp_readonly['vlr_reteiva_']) && $this->nmgp_cmp_readonly['vlr_reteiva_'] == 'on')
       {
           $bTestReadOnly_vlr_reteiva_ = false;
           unset($this->nmgp_cmp_readonly['vlr_reteiva_']);
           $sStyleReadLab_vlr_reteiva_ = '';
           $sStyleReadInp_vlr_reteiva_ = 'display: none;';
       }
       $this->vlr_reteica_ = $this->form_vert_form_bancos_detalle[$sc_seq_vert]['vlr_reteica_']; 
       $vlr_reteica_ = $this->vlr_reteica_; 
       $sStyleHidden_vlr_reteica_ = '';
       if (isset($sCheckRead_vlr_reteica_))
       {
           unset($sCheckRead_vlr_reteica_);
       }
       if (isset($this->nmgp_cmp_readonly['vlr_reteica_']))
       {
           $sCheckRead_vlr_reteica_ = $this->nmgp_cmp_readonly['vlr_reteica_'];
       }
       if (isset($this->nmgp_cmp_hidden['vlr_reteica_']) && $this->nmgp_cmp_hidden['vlr_reteica_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['vlr_reteica_']);
           $sStyleHidden_vlr_reteica_ = 'display: none;';
       }
       $bTestReadOnly_vlr_reteica_ = true;
       $sStyleReadLab_vlr_reteica_ = 'display: none;';
       $sStyleReadInp_vlr_reteica_ = '';
       if (isset($this->nmgp_cmp_readonly['vlr_reteica_']) && $this->nmgp_cmp_readonly['vlr_reteica_'] == 'on')
       {
           $bTestReadOnly_vlr_reteica_ = false;
           unset($this->nmgp_cmp_readonly['vlr_reteica_']);
           $sStyleReadLab_vlr_reteica_ = '';
           $sStyleReadInp_vlr_reteica_ = 'display: none;';
       }
       $this->retegarantia_ = $this->form_vert_form_bancos_detalle[$sc_seq_vert]['retegarantia_']; 
       $retegarantia_ = $this->retegarantia_; 
       $sStyleHidden_retegarantia_ = '';
       if (isset($sCheckRead_retegarantia_))
       {
           unset($sCheckRead_retegarantia_);
       }
       if (isset($this->nmgp_cmp_readonly['retegarantia_']))
       {
           $sCheckRead_retegarantia_ = $this->nmgp_cmp_readonly['retegarantia_'];
       }
       if (isset($this->nmgp_cmp_hidden['retegarantia_']) && $this->nmgp_cmp_hidden['retegarantia_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['retegarantia_']);
           $sStyleHidden_retegarantia_ = 'display: none;';
       }
       $bTestReadOnly_retegarantia_ = true;
       $sStyleReadLab_retegarantia_ = 'display: none;';
       $sStyleReadInp_retegarantia_ = '';
       if (isset($this->nmgp_cmp_readonly['retegarantia_']) && $this->nmgp_cmp_readonly['retegarantia_'] == 'on')
       {
           $bTestReadOnly_retegarantia_ = false;
           unset($this->nmgp_cmp_readonly['retegarantia_']);
           $sStyleReadLab_retegarantia_ = '';
           $sStyleReadInp_retegarantia_ = 'display: none;';
       }
       $this->vlr_abono_ = $this->form_vert_form_bancos_detalle[$sc_seq_vert]['vlr_abono_']; 
       $vlr_abono_ = $this->vlr_abono_; 
       $sStyleHidden_vlr_abono_ = '';
       if (isset($sCheckRead_vlr_abono_))
       {
           unset($sCheckRead_vlr_abono_);
       }
       if (isset($this->nmgp_cmp_readonly['vlr_abono_']))
       {
           $sCheckRead_vlr_abono_ = $this->nmgp_cmp_readonly['vlr_abono_'];
       }
       if (isset($this->nmgp_cmp_hidden['vlr_abono_']) && $this->nmgp_cmp_hidden['vlr_abono_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['vlr_abono_']);
           $sStyleHidden_vlr_abono_ = 'display: none;';
       }
       $bTestReadOnly_vlr_abono_ = true;
       $sStyleReadLab_vlr_abono_ = 'display: none;';
       $sStyleReadInp_vlr_abono_ = '';
       if (isset($this->nmgp_cmp_readonly['vlr_abono_']) && $this->nmgp_cmp_readonly['vlr_abono_'] == 'on')
       {
           $bTestReadOnly_vlr_abono_ = false;
           unset($this->nmgp_cmp_readonly['vlr_abono_']);
           $sStyleReadLab_vlr_abono_ = '';
           $sStyleReadInp_vlr_abono_ = 'display: none;';
       }
       $this->vlr_dscto_ = $this->form_vert_form_bancos_detalle[$sc_seq_vert]['vlr_dscto_']; 
       $vlr_dscto_ = $this->vlr_dscto_; 
       $sStyleHidden_vlr_dscto_ = '';
       if (isset($sCheckRead_vlr_dscto_))
       {
           unset($sCheckRead_vlr_dscto_);
       }
       if (isset($this->nmgp_cmp_readonly['vlr_dscto_']))
       {
           $sCheckRead_vlr_dscto_ = $this->nmgp_cmp_readonly['vlr_dscto_'];
       }
       if (isset($this->nmgp_cmp_hidden['vlr_dscto_']) && $this->nmgp_cmp_hidden['vlr_dscto_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['vlr_dscto_']);
           $sStyleHidden_vlr_dscto_ = 'display: none;';
       }
       $bTestReadOnly_vlr_dscto_ = true;
       $sStyleReadLab_vlr_dscto_ = 'display: none;';
       $sStyleReadInp_vlr_dscto_ = '';
       if (isset($this->nmgp_cmp_readonly['vlr_dscto_']) && $this->nmgp_cmp_readonly['vlr_dscto_'] == 'on')
       {
           $bTestReadOnly_vlr_dscto_ = false;
           unset($this->nmgp_cmp_readonly['vlr_dscto_']);
           $sStyleReadLab_vlr_dscto_ = '';
           $sStyleReadInp_vlr_dscto_ = 'display: none;';
       }
       $this->concepto_dscto_ = $this->form_vert_form_bancos_detalle[$sc_seq_vert]['concepto_dscto_']; 
       $concepto_dscto_ = $this->concepto_dscto_; 
       $sStyleHidden_concepto_dscto_ = '';
       if (isset($sCheckRead_concepto_dscto_))
       {
           unset($sCheckRead_concepto_dscto_);
       }
       if (isset($this->nmgp_cmp_readonly['concepto_dscto_']))
       {
           $sCheckRead_concepto_dscto_ = $this->nmgp_cmp_readonly['concepto_dscto_'];
       }
       if (isset($this->nmgp_cmp_hidden['concepto_dscto_']) && $this->nmgp_cmp_hidden['concepto_dscto_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['concepto_dscto_']);
           $sStyleHidden_concepto_dscto_ = 'display: none;';
       }
       $bTestReadOnly_concepto_dscto_ = true;
       $sStyleReadLab_concepto_dscto_ = 'display: none;';
       $sStyleReadInp_concepto_dscto_ = '';
       if (isset($this->nmgp_cmp_readonly['concepto_dscto_']) && $this->nmgp_cmp_readonly['concepto_dscto_'] == 'on')
       {
           $bTestReadOnly_concepto_dscto_ = false;
           unset($this->nmgp_cmp_readonly['concepto_dscto_']);
           $sStyleReadLab_concepto_dscto_ = '';
           $sStyleReadInp_concepto_dscto_ = 'display: none;';
       }
       $this->ajuste_peso_ = $this->form_vert_form_bancos_detalle[$sc_seq_vert]['ajuste_peso_']; 
       $ajuste_peso_ = $this->ajuste_peso_; 
       $sStyleHidden_ajuste_peso_ = '';
       if (isset($sCheckRead_ajuste_peso_))
       {
           unset($sCheckRead_ajuste_peso_);
       }
       if (isset($this->nmgp_cmp_readonly['ajuste_peso_']))
       {
           $sCheckRead_ajuste_peso_ = $this->nmgp_cmp_readonly['ajuste_peso_'];
       }
       if (isset($this->nmgp_cmp_hidden['ajuste_peso_']) && $this->nmgp_cmp_hidden['ajuste_peso_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['ajuste_peso_']);
           $sStyleHidden_ajuste_peso_ = 'display: none;';
       }
       $bTestReadOnly_ajuste_peso_ = true;
       $sStyleReadLab_ajuste_peso_ = 'display: none;';
       $sStyleReadInp_ajuste_peso_ = '';
       if (isset($this->nmgp_cmp_readonly['ajuste_peso_']) && $this->nmgp_cmp_readonly['ajuste_peso_'] == 'on')
       {
           $bTestReadOnly_ajuste_peso_ = false;
           unset($this->nmgp_cmp_readonly['ajuste_peso_']);
           $sStyleReadLab_ajuste_peso_ = '';
           $sStyleReadInp_ajuste_peso_ = 'display: none;';
       }
       $this->neg_pos_ = $this->form_vert_form_bancos_detalle[$sc_seq_vert]['neg_pos_']; 
       $neg_pos_ = $this->neg_pos_; 
       $sStyleHidden_neg_pos_ = '';
       if (isset($sCheckRead_neg_pos_))
       {
           unset($sCheckRead_neg_pos_);
       }
       if (isset($this->nmgp_cmp_readonly['neg_pos_']))
       {
           $sCheckRead_neg_pos_ = $this->nmgp_cmp_readonly['neg_pos_'];
       }
       if (isset($this->nmgp_cmp_hidden['neg_pos_']) && $this->nmgp_cmp_hidden['neg_pos_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['neg_pos_']);
           $sStyleHidden_neg_pos_ = 'display: none;';
       }
       $bTestReadOnly_neg_pos_ = true;
       $sStyleReadLab_neg_pos_ = 'display: none;';
       $sStyleReadInp_neg_pos_ = '';
       if (isset($this->nmgp_cmp_readonly['neg_pos_']) && $this->nmgp_cmp_readonly['neg_pos_'] == 'on')
       {
           $bTestReadOnly_neg_pos_ = false;
           unset($this->nmgp_cmp_readonly['neg_pos_']);
           $sStyleReadLab_neg_pos_ = '';
           $sStyleReadInp_neg_pos_ = 'display: none;';
       }
       $this->vlr_total_ = $this->form_vert_form_bancos_detalle[$sc_seq_vert]['vlr_total_']; 
       $vlr_total_ = $this->vlr_total_; 
       $sStyleHidden_vlr_total_ = '';
       if (isset($sCheckRead_vlr_total_))
       {
           unset($sCheckRead_vlr_total_);
       }
       if (isset($this->nmgp_cmp_readonly['vlr_total_']))
       {
           $sCheckRead_vlr_total_ = $this->nmgp_cmp_readonly['vlr_total_'];
       }
       if (isset($this->nmgp_cmp_hidden['vlr_total_']) && $this->nmgp_cmp_hidden['vlr_total_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['vlr_total_']);
           $sStyleHidden_vlr_total_ = 'display: none;';
       }
       $bTestReadOnly_vlr_total_ = true;
       $sStyleReadLab_vlr_total_ = 'display: none;';
       $sStyleReadInp_vlr_total_ = '';
       if (isset($this->nmgp_cmp_readonly['vlr_total_']) && $this->nmgp_cmp_readonly['vlr_total_'] == 'on')
       {
           $bTestReadOnly_vlr_total_ = false;
           unset($this->nmgp_cmp_readonly['vlr_total_']);
           $sStyleReadLab_vlr_total_ = '';
           $sStyleReadInp_vlr_total_ = 'display: none;';
       }
       $this->band_ = $this->form_vert_form_bancos_detalle[$sc_seq_vert]['band_']; 
       $band_ = $this->band_; 
       if (!isset($this->nmgp_cmp_hidden['band_']))
       {
           $this->nmgp_cmp_hidden['band_'] = 'off';
       }
       $sStyleHidden_band_ = '';
       if (isset($sCheckRead_band_))
       {
           unset($sCheckRead_band_);
       }
       if (isset($this->nmgp_cmp_readonly['band_']))
       {
           $sCheckRead_band_ = $this->nmgp_cmp_readonly['band_'];
       }
       if (isset($this->nmgp_cmp_hidden['band_']) && $this->nmgp_cmp_hidden['band_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['band_']);
           $sStyleHidden_band_ = 'display: none;';
       }
       $bTestReadOnly_band_ = true;
       $sStyleReadLab_band_ = 'display: none;';
       $sStyleReadInp_band_ = '';
       if (isset($this->nmgp_cmp_readonly['band_']) && $this->nmgp_cmp_readonly['band_'] == 'on')
       {
           $bTestReadOnly_band_ = false;
           unset($this->nmgp_cmp_readonly['band_']);
           $sStyleReadLab_band_ = '';
           $sStyleReadInp_band_ = 'display: none;';
       }
       $this->id_bancos_ = $this->form_vert_form_bancos_detalle[$sc_seq_vert]['id_bancos_']; 
       $id_bancos_ = $this->id_bancos_; 
       if (!isset($this->nmgp_cmp_hidden['id_bancos_']))
       {
           $this->nmgp_cmp_hidden['id_bancos_'] = 'off';
       }
       $sStyleHidden_id_bancos_ = '';
       if (isset($sCheckRead_id_bancos_))
       {
           unset($sCheckRead_id_bancos_);
       }
       if (isset($this->nmgp_cmp_readonly['id_bancos_']))
       {
           $sCheckRead_id_bancos_ = $this->nmgp_cmp_readonly['id_bancos_'];
       }
       if (isset($this->nmgp_cmp_hidden['id_bancos_']) && $this->nmgp_cmp_hidden['id_bancos_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['id_bancos_']);
           $sStyleHidden_id_bancos_ = 'display: none;';
       }
       $bTestReadOnly_id_bancos_ = true;
       $sStyleReadLab_id_bancos_ = 'display: none;';
       $sStyleReadInp_id_bancos_ = '';
       if (isset($this->nmgp_cmp_readonly['id_bancos_']) && $this->nmgp_cmp_readonly['id_bancos_'] == 'on')
       {
           $bTestReadOnly_id_bancos_ = false;
           unset($this->nmgp_cmp_readonly['id_bancos_']);
           $sStyleReadLab_id_bancos_ = '';
           $sStyleReadInp_id_bancos_ = 'display: none;';
       }
       $this->id_banco_det_ = $this->form_vert_form_bancos_detalle[$sc_seq_vert]['id_banco_det_']; 
       $id_banco_det_ = $this->id_banco_det_; 
       if (!isset($this->nmgp_cmp_hidden['id_banco_det_']))
       {
           $this->nmgp_cmp_hidden['id_banco_det_'] = 'off';
       }
       $sStyleHidden_id_banco_det_ = '';
       if (isset($sCheckRead_id_banco_det_))
       {
           unset($sCheckRead_id_banco_det_);
       }
       if (isset($this->nmgp_cmp_readonly['id_banco_det_']))
       {
           $sCheckRead_id_banco_det_ = $this->nmgp_cmp_readonly['id_banco_det_'];
       }
       if (isset($this->nmgp_cmp_hidden['id_banco_det_']) && $this->nmgp_cmp_hidden['id_banco_det_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['id_banco_det_']);
           $sStyleHidden_id_banco_det_ = 'display: none;';
       }
       $bTestReadOnly_id_banco_det_ = true;
       $sStyleReadLab_id_banco_det_ = 'display: none;';
       $sStyleReadInp_id_banco_det_ = '';
       if (/*($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir") || */(isset($this->nmgp_cmp_readonly["id_banco_det_"]) &&  $this->nmgp_cmp_readonly["id_banco_det_"] == "on"))
       {
           $bTestReadOnly_id_banco_det_ = false;
           unset($this->nmgp_cmp_readonly['id_banco_det_']);
           $sStyleReadLab_id_banco_det_ = '';
           $sStyleReadInp_id_banco_det_ = 'display: none;';
       }
       $this->documento_ = $this->form_vert_form_bancos_detalle[$sc_seq_vert]['documento_']; 
       $documento_ = $this->documento_; 
       if (!isset($this->nmgp_cmp_hidden['documento_']))
       {
           $this->nmgp_cmp_hidden['documento_'] = 'off';
       }
       $sStyleHidden_documento_ = '';
       if (isset($sCheckRead_documento_))
       {
           unset($sCheckRead_documento_);
       }
       if (isset($this->nmgp_cmp_readonly['documento_']))
       {
           $sCheckRead_documento_ = $this->nmgp_cmp_readonly['documento_'];
       }
       if (isset($this->nmgp_cmp_hidden['documento_']) && $this->nmgp_cmp_hidden['documento_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['documento_']);
           $sStyleHidden_documento_ = 'display: none;';
       }
       $bTestReadOnly_documento_ = true;
       $sStyleReadLab_documento_ = 'display: none;';
       $sStyleReadInp_documento_ = '';
       if (isset($this->nmgp_cmp_readonly['documento_']) && $this->nmgp_cmp_readonly['documento_'] == 'on')
       {
           $bTestReadOnly_documento_ = false;
           unset($this->nmgp_cmp_readonly['documento_']);
           $sStyleReadLab_documento_ = '';
           $sStyleReadInp_documento_ = 'display: none;';
       }

       $this->lookup_fecha_vence_($look_rpc_fecha_vence_);
       $look_rpc_fecha_vence_ =  str_replace('<', '&lt;', $look_rpc_fecha_vence_);
       $nm_cor_fun_vert = (isset($nm_cor_fun_vert) && $nm_cor_fun_vert == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
       $nm_img_fun_cel  = (isset($nm_img_fun_cel)  && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);

       $sHideNewLine = '';
?>   
   <tr id="idVertRow<?php echo $sc_seq_vert; ?>"<?php echo $sHideNewLine; ?>>


   
    <TD class="scFormDataOddMult"  id="hidden_field_data_sc_seq<?php echo $sc_seq_vert; ?>" > <?php echo $sc_seq_vert; ?> </TD>
   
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
<?php echo nmButtonOutput($this->arr_buttons, "bmd_novo", "do_ajax_form_bancos_detalle_add_new_line(" . $sc_seq_vert . ")", "do_ajax_form_bancos_detalle_add_new_line(" . $sc_seq_vert . ")", "sc_new_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php }?>
<?php
  $Style_add_line = (!$Line_Add) ? "display: none" : "";
?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_cancelar", "do_ajax_form_bancos_detalle_cancel_insert(" . $sc_seq_vert . ")", "do_ajax_form_bancos_detalle_cancel_insert(" . $sc_seq_vert . ")", "sc_canceli_line_" . $sc_seq_vert . "", "", "", "" . $Style_add_line . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_cancelar", "do_ajax_form_bancos_detalle_cancel_update(" . $sc_seq_vert . ")", "do_ajax_form_bancos_detalle_cancel_update(" . $sc_seq_vert . ")", "sc_cancelu_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 </TD>
   <?php }?>
   <?php if (isset($this->nmgp_cmp_hidden['tip_pago_']) && $this->nmgp_cmp_hidden['tip_pago_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="tip_pago_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($this->tip_pago_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_tip_pago__line" id="hidden_field_data_tip_pago_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_tip_pago_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_tip_pago__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_tip_pago_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tip_pago_"]) &&  $this->nmgp_cmp_readonly["tip_pago_"] == "on") { 

$tip_pago__look = "";
 if ($this->tip_pago_ == "0") { $tip_pago__look .= "Cuota Futura" ;} 
 if ($this->tip_pago_ == "1") { $tip_pago__look .= "Capital" ;} 
 if (empty($tip_pago__look)) { $tip_pago__look = $this->tip_pago_; }
?>
<input type="hidden" name="tip_pago_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($tip_pago_) . "\">" . $tip_pago__look . ""; ?>
<?php } else { ?>
<?php

$tip_pago__look = "";
 if ($this->tip_pago_ == "0") { $tip_pago__look .= "Cuota Futura" ;} 
 if ($this->tip_pago_ == "1") { $tip_pago__look .= "Capital" ;} 
 if (empty($tip_pago__look)) { $tip_pago__look = $this->tip_pago_; }
?>
<span id="id_read_on_tip_pago_<?php echo $sc_seq_vert ; ?>" class="css_tip_pago__line"  style="<?php echo $sStyleReadLab_tip_pago_; ?>"><?php echo $this->form_format_readonly("tip_pago_", $this->form_encode_input($tip_pago__look)); ?></span><span id="id_read_off_tip_pago_<?php echo $sc_seq_vert ; ?>" class="css_read_off_tip_pago_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_tip_pago_; ?>">
 <span id="idAjaxSelect_tip_pago_<?php echo $sc_seq_vert ?>" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOddMult css_tip_pago__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_tip_pago_<?php echo $sc_seq_vert ?>" name="tip_pago_<?php echo $sc_seq_vert ?>" size="1" alt="{type: 'select', enterTab: false}">
 <option  value="0" <?php  if ($this->tip_pago_ == "0") { echo " selected" ;} ?>>Cuota Futura</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['Lookup_tip_pago_'][] = '0'; ?>
 <option  value="1" <?php  if ($this->tip_pago_ == "1") { echo " selected" ;} ?><?php  if (empty($this->tip_pago_)) { echo " selected" ;} ?>>Capital</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['Lookup_tip_pago_'][] = '1'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tip_pago_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tip_pago_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['doc_']) && $this->nmgp_cmp_hidden['doc_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="doc_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($doc_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_doc__line" id="hidden_field_data_doc_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_doc_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_doc__line" style="vertical-align: top;padding: 0px"><input type="hidden" name="doc_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($doc_); ?>"><span id="id_ajax_label_doc_<?php echo $sc_seq_vert; ?>"><?php echo nl2br($doc_); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_doc_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_doc_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['fecha_vence_']) && $this->nmgp_cmp_hidden['fecha_vence_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fecha_vence_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($fecha_vence_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_fecha_vence__line" id="hidden_field_data_fecha_vence_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_fecha_vence_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_fecha_vence__line" style="vertical-align: top;padding: 0px"><input type="hidden" name="fecha_vence_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($fecha_vence_); ?>"><span id="id_ajax_label_fecha_vence_<?php echo $sc_seq_vert; ?>"><?php echo nl2br($fecha_vence_); ?></span>
<?php
$tmp_form_data = $this->field_config['fecha_vence_']['date_format'];
$tmp_form_data = str_replace('aaaa', 'yyyy', $tmp_form_data);
$tmp_form_data = str_replace('dd'  , $this->Ini->Nm_lang['lang_othr_date_days'], $tmp_form_data);
$tmp_form_data = str_replace('mm'  , $this->Ini->Nm_lang['lang_othr_date_mnth'], $tmp_form_data);
$tmp_form_data = str_replace('yyyy', $this->Ini->Nm_lang['lang_othr_date_year'], $tmp_form_data);
$tmp_form_data = str_replace('hh'  , $this->Ini->Nm_lang['lang_othr_date_hour'], $tmp_form_data);
$tmp_form_data = str_replace('ii'  , $this->Ini->Nm_lang['lang_othr_date_mint'], $tmp_form_data);
$tmp_form_data = str_replace('ss'  , $this->Ini->Nm_lang['lang_othr_date_scnd'], $tmp_form_data);
$tmp_form_data = str_replace(';'   , ' '                                       , $tmp_form_data);
?>
 <SPAN id="id_lookup_fecha_vence_<?php echo $sc_seq_vert ?>"><?php echo $look_rpc_fecha_vence_; ?></SPAN></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fecha_vence_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_vence_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['saldo_pendiente_']) && $this->nmgp_cmp_hidden['saldo_pendiente_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="saldo_pendiente_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($saldo_pendiente_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_saldo_pendiente__line" id="hidden_field_data_saldo_pendiente_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_saldo_pendiente_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_saldo_pendiente__line" style="vertical-align: top;padding: 0px"><input type="hidden" name="saldo_pendiente_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($saldo_pendiente_); ?>"><span id="id_ajax_label_saldo_pendiente_<?php echo $sc_seq_vert; ?>"><?php echo nl2br($saldo_pendiente_); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_saldo_pendiente_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_saldo_pendiente_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['intereses_']) && $this->nmgp_cmp_hidden['intereses_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="intereses_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($intereses_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_intereses__line" id="hidden_field_data_intereses_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_intereses_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_intereses__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_intereses_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["intereses_"]) &&  $this->nmgp_cmp_readonly["intereses_"] == "on") { 

 ?>
<input type="hidden" name="intereses_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($intereses_) . "\">" . $intereses_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_intereses_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-intereses_<?php echo $sc_seq_vert ?> css_intereses__line" style="<?php echo $sStyleReadLab_intereses_; ?>"><?php echo $this->form_format_readonly("intereses_", $this->form_encode_input($this->intereses_)); ?></span><span id="id_read_off_intereses_<?php echo $sc_seq_vert ?>" class="css_read_off_intereses_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_intereses_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_intereses__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_intereses_<?php echo $sc_seq_vert ?>" type=text name="intereses_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($intereses_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['intereses_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['intereses_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['intereses_']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['intereses_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_intereses_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_intereses_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['mora_']) && $this->nmgp_cmp_hidden['mora_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="mora_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($mora_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_mora__line" id="hidden_field_data_mora_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_mora_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_mora__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_mora_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["mora_"]) &&  $this->nmgp_cmp_readonly["mora_"] == "on") { 

 ?>
<input type="hidden" name="mora_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($mora_) . "\">" . $mora_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_mora_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-mora_<?php echo $sc_seq_vert ?> css_mora__line" style="<?php echo $sStyleReadLab_mora_; ?>"><?php echo $this->form_format_readonly("mora_", $this->form_encode_input($this->mora_)); ?></span><span id="id_read_off_mora_<?php echo $sc_seq_vert ?>" class="css_read_off_mora_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_mora_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_mora__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_mora_<?php echo $sc_seq_vert ?>" type=text name="mora_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($mora_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['mora_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['mora_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['mora_']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['mora_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_mora_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_mora_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['tipo_rete_']) && $this->nmgp_cmp_hidden['tipo_rete_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="tipo_rete_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($this->tipo_rete_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_tipo_rete__line" id="hidden_field_data_tipo_rete_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_tipo_rete_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_tipo_rete__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_tipo_rete_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_rete_"]) &&  $this->nmgp_cmp_readonly["tipo_rete_"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['Lookup_tipo_rete_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['Lookup_tipo_rete_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['Lookup_tipo_rete_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['Lookup_tipo_rete_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['Lookup_tipo_rete_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['Lookup_tipo_rete_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['Lookup_tipo_rete_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['Lookup_tipo_rete_'] = array(); 
    }

   $old_value_fecha_vence_ = $this->fecha_vence_;
   $old_value_saldo_pendiente_ = $this->saldo_pendiente_;
   $old_value_intereses_ = $this->intereses_;
   $old_value_mora_ = $this->mora_;
   $old_value_vlr_retefuente_ = $this->vlr_retefuente_;
   $old_value_vlr_reteiva_ = $this->vlr_reteiva_;
   $old_value_vlr_reteica_ = $this->vlr_reteica_;
   $old_value_retegarantia_ = $this->retegarantia_;
   $old_value_vlr_abono_ = $this->vlr_abono_;
   $old_value_vlr_dscto_ = $this->vlr_dscto_;
   $old_value_ajuste_peso_ = $this->ajuste_peso_;
   $old_value_vlr_total_ = $this->vlr_total_;
   $old_value_band_ = $this->band_;
   $old_value_id_bancos_ = $this->id_bancos_;
   $old_value_id_banco_det_ = $this->id_banco_det_;
   $old_value_documento_ = $this->documento_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_vence_ = $this->fecha_vence_;
   $unformatted_value_saldo_pendiente_ = $this->saldo_pendiente_;
   $unformatted_value_intereses_ = $this->intereses_;
   $unformatted_value_mora_ = $this->mora_;
   $unformatted_value_vlr_retefuente_ = $this->vlr_retefuente_;
   $unformatted_value_vlr_reteiva_ = $this->vlr_reteiva_;
   $unformatted_value_vlr_reteica_ = $this->vlr_reteica_;
   $unformatted_value_retegarantia_ = $this->retegarantia_;
   $unformatted_value_vlr_abono_ = $this->vlr_abono_;
   $unformatted_value_vlr_dscto_ = $this->vlr_dscto_;
   $unformatted_value_ajuste_peso_ = $this->ajuste_peso_;
   $unformatted_value_vlr_total_ = $this->vlr_total_;
   $unformatted_value_band_ = $this->band_;
   $unformatted_value_id_bancos_ = $this->id_bancos_;
   $unformatted_value_id_banco_det_ = $this->id_banco_det_;
   $unformatted_value_documento_ = $this->documento_;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id, porcentaje + ' ' + descripcion  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id, concat(porcentaje,' ', descripcion)  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id, porcentaje&' '&descripcion  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id, porcentaje||' '||descripcion  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id, porcentaje + ' ' + descripcion  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id, porcentaje||' '||descripcion  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }
   else
   {
       $nm_comando = "SELECT id, porcentaje||' '||descripcion  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }

   $this->fecha_vence_ = $old_value_fecha_vence_;
   $this->saldo_pendiente_ = $old_value_saldo_pendiente_;
   $this->intereses_ = $old_value_intereses_;
   $this->mora_ = $old_value_mora_;
   $this->vlr_retefuente_ = $old_value_vlr_retefuente_;
   $this->vlr_reteiva_ = $old_value_vlr_reteiva_;
   $this->vlr_reteica_ = $old_value_vlr_reteica_;
   $this->retegarantia_ = $old_value_retegarantia_;
   $this->vlr_abono_ = $old_value_vlr_abono_;
   $this->vlr_dscto_ = $old_value_vlr_dscto_;
   $this->ajuste_peso_ = $old_value_ajuste_peso_;
   $this->vlr_total_ = $old_value_vlr_total_;
   $this->band_ = $old_value_band_;
   $this->id_bancos_ = $old_value_id_bancos_;
   $this->id_banco_det_ = $old_value_id_banco_det_;
   $this->documento_ = $old_value_documento_;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['Lookup_tipo_rete_'][] = $rs->fields[0];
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
   $tipo_rete__look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tipo_rete__1))
          {
              foreach ($this->tipo_rete__1 as $tmp_tipo_rete_)
              {
                  if (trim($tmp_tipo_rete_) === trim($cadaselect[1])) { $tipo_rete__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tipo_rete_) === trim($cadaselect[1])) { $tipo_rete__look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="tipo_rete_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($tipo_rete_) . "\">" . $tipo_rete__look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_tipo_rete_();
   $x = 0 ; 
   $tipo_rete__look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tipo_rete__1))
          {
              foreach ($this->tipo_rete__1 as $tmp_tipo_rete_)
              {
                  if (trim($tmp_tipo_rete_) === trim($cadaselect[1])) { $tipo_rete__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tipo_rete_) === trim($cadaselect[1])) { $tipo_rete__look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($tipo_rete__look))
          {
              $tipo_rete__look = $this->tipo_rete_;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_tipo_rete_" . $sc_seq_vert . "\" class=\"css_tipo_rete__line\" style=\"" .  $sStyleReadLab_tipo_rete_ . "\">" . $this->form_format_readonly("tipo_rete_", $this->form_encode_input($tipo_rete__look)) . "</span><span id=\"id_read_off_tipo_rete_" . $sc_seq_vert . "\" class=\"css_read_off_tipo_rete_" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_tipo_rete_ . "\">";
   echo " <span id=\"idAjaxSelect_tipo_rete_" .  $sc_seq_vert . "\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOddMult css_tipo_rete__obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_tipo_rete_" . $sc_seq_vert . "\" name=\"tipo_rete_" . $sc_seq_vert . "\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['Lookup_tipo_rete_'][] = '0'; 
   echo "  <option value=\"0\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->tipo_rete_) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->tipo_rete_)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipo_rete_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_rete_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['vlr_retefuente_']) && $this->nmgp_cmp_hidden['vlr_retefuente_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="vlr_retefuente_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($vlr_retefuente_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_vlr_retefuente__line" id="hidden_field_data_vlr_retefuente_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_vlr_retefuente_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_vlr_retefuente__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_vlr_retefuente_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["vlr_retefuente_"]) &&  $this->nmgp_cmp_readonly["vlr_retefuente_"] == "on") { 

 ?>
<input type="hidden" name="vlr_retefuente_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($vlr_retefuente_) . "\">" . $vlr_retefuente_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_vlr_retefuente_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-vlr_retefuente_<?php echo $sc_seq_vert ?> css_vlr_retefuente__line" style="<?php echo $sStyleReadLab_vlr_retefuente_; ?>"><?php echo $this->form_format_readonly("vlr_retefuente_", $this->form_encode_input($this->vlr_retefuente_)); ?></span><span id="id_read_off_vlr_retefuente_<?php echo $sc_seq_vert ?>" class="css_read_off_vlr_retefuente_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_vlr_retefuente_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_vlr_retefuente__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_vlr_retefuente_<?php echo $sc_seq_vert ?>" type=text name="vlr_retefuente_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($vlr_retefuente_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10%"; } ?> alt="{datatype: 'currency', currencySymbol: '<?php echo $this->field_config['vlr_retefuente_']['symbol_mon']; ?>', currencyPosition: '<?php echo ((1 == $this->field_config['vlr_retefuente_']['format_pos'] || 3 == $this->field_config['vlr_retefuente_']['format_pos']) ? 'left' : 'right'); ?>', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['vlr_retefuente_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['vlr_retefuente_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['vlr_retefuente_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['vlr_retefuente_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_vlr_retefuente_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_vlr_retefuente_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['vlr_reteiva_']) && $this->nmgp_cmp_hidden['vlr_reteiva_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="vlr_reteiva_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($vlr_reteiva_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_vlr_reteiva__line" id="hidden_field_data_vlr_reteiva_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_vlr_reteiva_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_vlr_reteiva__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_vlr_reteiva_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["vlr_reteiva_"]) &&  $this->nmgp_cmp_readonly["vlr_reteiva_"] == "on") { 

 ?>
<input type="hidden" name="vlr_reteiva_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($vlr_reteiva_) . "\">" . $vlr_reteiva_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_vlr_reteiva_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-vlr_reteiva_<?php echo $sc_seq_vert ?> css_vlr_reteiva__line" style="<?php echo $sStyleReadLab_vlr_reteiva_; ?>"><?php echo $this->form_format_readonly("vlr_reteiva_", $this->form_encode_input($this->vlr_reteiva_)); ?></span><span id="id_read_off_vlr_reteiva_<?php echo $sc_seq_vert ?>" class="css_read_off_vlr_reteiva_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_vlr_reteiva_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_vlr_reteiva__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_vlr_reteiva_<?php echo $sc_seq_vert ?>" type=text name="vlr_reteiva_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($vlr_reteiva_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10%"; } ?> alt="{datatype: 'currency', currencySymbol: '<?php echo $this->field_config['vlr_reteiva_']['symbol_mon']; ?>', currencyPosition: '<?php echo ((1 == $this->field_config['vlr_reteiva_']['format_pos'] || 3 == $this->field_config['vlr_reteiva_']['format_pos']) ? 'left' : 'right'); ?>', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['vlr_reteiva_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['vlr_reteiva_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['vlr_reteiva_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['vlr_reteiva_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_vlr_reteiva_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_vlr_reteiva_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['vlr_reteica_']) && $this->nmgp_cmp_hidden['vlr_reteica_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="vlr_reteica_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($vlr_reteica_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_vlr_reteica__line" id="hidden_field_data_vlr_reteica_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_vlr_reteica_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_vlr_reteica__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_vlr_reteica_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["vlr_reteica_"]) &&  $this->nmgp_cmp_readonly["vlr_reteica_"] == "on") { 

 ?>
<input type="hidden" name="vlr_reteica_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($vlr_reteica_) . "\">" . $vlr_reteica_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_vlr_reteica_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-vlr_reteica_<?php echo $sc_seq_vert ?> css_vlr_reteica__line" style="<?php echo $sStyleReadLab_vlr_reteica_; ?>"><?php echo $this->form_format_readonly("vlr_reteica_", $this->form_encode_input($this->vlr_reteica_)); ?></span><span id="id_read_off_vlr_reteica_<?php echo $sc_seq_vert ?>" class="css_read_off_vlr_reteica_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_vlr_reteica_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_vlr_reteica__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_vlr_reteica_<?php echo $sc_seq_vert ?>" type=text name="vlr_reteica_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($vlr_reteica_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10%"; } ?> alt="{datatype: 'currency', currencySymbol: '<?php echo $this->field_config['vlr_reteica_']['symbol_mon']; ?>', currencyPosition: '<?php echo ((1 == $this->field_config['vlr_reteica_']['format_pos'] || 3 == $this->field_config['vlr_reteica_']['format_pos']) ? 'left' : 'right'); ?>', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['vlr_reteica_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['vlr_reteica_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['vlr_reteica_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['vlr_reteica_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_vlr_reteica_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_vlr_reteica_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['retegarantia_']) && $this->nmgp_cmp_hidden['retegarantia_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="retegarantia_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($retegarantia_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_retegarantia__line" id="hidden_field_data_retegarantia_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_retegarantia_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_retegarantia__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_retegarantia_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["retegarantia_"]) &&  $this->nmgp_cmp_readonly["retegarantia_"] == "on") { 

 ?>
<input type="hidden" name="retegarantia_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($retegarantia_) . "\">" . $retegarantia_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_retegarantia_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-retegarantia_<?php echo $sc_seq_vert ?> css_retegarantia__line" style="<?php echo $sStyleReadLab_retegarantia_; ?>"><?php echo $this->form_format_readonly("retegarantia_", $this->form_encode_input($this->retegarantia_)); ?></span><span id="id_read_off_retegarantia_<?php echo $sc_seq_vert ?>" class="css_read_off_retegarantia_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_retegarantia_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_retegarantia__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_retegarantia_<?php echo $sc_seq_vert ?>" type=text name="retegarantia_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($retegarantia_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['retegarantia_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['retegarantia_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['retegarantia_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['retegarantia_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_retegarantia_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_retegarantia_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['vlr_abono_']) && $this->nmgp_cmp_hidden['vlr_abono_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="vlr_abono_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($vlr_abono_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_vlr_abono__line" id="hidden_field_data_vlr_abono_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_vlr_abono_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_vlr_abono__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_vlr_abono_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["vlr_abono_"]) &&  $this->nmgp_cmp_readonly["vlr_abono_"] == "on") { 

 ?>
<input type="hidden" name="vlr_abono_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($vlr_abono_) . "\">" . $vlr_abono_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_vlr_abono_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-vlr_abono_<?php echo $sc_seq_vert ?> css_vlr_abono__line" style="<?php echo $sStyleReadLab_vlr_abono_; ?>"><?php echo $this->form_format_readonly("vlr_abono_", $this->form_encode_input($this->vlr_abono_)); ?></span><span id="id_read_off_vlr_abono_<?php echo $sc_seq_vert ?>" class="css_read_off_vlr_abono_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_vlr_abono_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_vlr_abono__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_vlr_abono_<?php echo $sc_seq_vert ?>" type=text name="vlr_abono_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($vlr_abono_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=15%"; } ?> alt="{datatype: 'currency', currencySymbol: '<?php echo $this->field_config['vlr_abono_']['symbol_mon']; ?>', currencyPosition: '<?php echo ((1 == $this->field_config['vlr_abono_']['format_pos'] || 3 == $this->field_config['vlr_abono_']['format_pos']) ? 'left' : 'right'); ?>', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['vlr_abono_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['vlr_abono_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['vlr_abono_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['vlr_abono_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_vlr_abono_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_vlr_abono_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['vlr_dscto_']) && $this->nmgp_cmp_hidden['vlr_dscto_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="vlr_dscto_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($vlr_dscto_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_vlr_dscto__line" id="hidden_field_data_vlr_dscto_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_vlr_dscto_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_vlr_dscto__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_vlr_dscto_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["vlr_dscto_"]) &&  $this->nmgp_cmp_readonly["vlr_dscto_"] == "on") { 

 ?>
<input type="hidden" name="vlr_dscto_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($vlr_dscto_) . "\">" . $vlr_dscto_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_vlr_dscto_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-vlr_dscto_<?php echo $sc_seq_vert ?> css_vlr_dscto__line" style="<?php echo $sStyleReadLab_vlr_dscto_; ?>"><?php echo $this->form_format_readonly("vlr_dscto_", $this->form_encode_input($this->vlr_dscto_)); ?></span><span id="id_read_off_vlr_dscto_<?php echo $sc_seq_vert ?>" class="css_read_off_vlr_dscto_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_vlr_dscto_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_vlr_dscto__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_vlr_dscto_<?php echo $sc_seq_vert ?>" type=text name="vlr_dscto_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($vlr_dscto_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10%"; } ?> alt="{datatype: 'currency', currencySymbol: '<?php echo $this->field_config['vlr_dscto_']['symbol_mon']; ?>', currencyPosition: '<?php echo ((1 == $this->field_config['vlr_dscto_']['format_pos'] || 3 == $this->field_config['vlr_dscto_']['format_pos']) ? 'left' : 'right'); ?>', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['vlr_dscto_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['vlr_dscto_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['vlr_dscto_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['vlr_dscto_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_vlr_dscto_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_vlr_dscto_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['concepto_dscto_']) && $this->nmgp_cmp_hidden['concepto_dscto_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="concepto_dscto_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($concepto_dscto_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_concepto_dscto__line" id="hidden_field_data_concepto_dscto_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_concepto_dscto_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_concepto_dscto__line" style="vertical-align: top;padding: 0px"><?php
          if (!is_file($this->Ini->root  . $this->Ini->path_imag_cab . "/sys__NM__bg__NM__List (1).png"))
          { 
              $concepto_dscto_ = "&nbsp;" ;  
          } 
          else 
          { 
              if ($this->Ini->Export_img_zip) {
                  $this->Ini->Img_export_zip[] = $this->Ini->root . $this->Ini->path_imag_cab . "/sys__NM__bg__NM__List (1).png";
                  $concepto_dscto_ = "<img border=\"0\" src=\"sys__NM__bg__NM__List (1).png\"/>" ; 
              }
              else {
                  $concepto_dscto_ = "<img border=\"0\" src=\"" . $this->Ini->path_imag_cab . "/sys__NM__bg__NM__List (1).png\"/>" ; 
              }
          } 
?>
<span id="id_imghtml_concepto_dscto_<?php echo $sc_seq_vert; ?>"><a href="javascript:nm_gp_submit('<?php echo $this->Ini->link_form_bancos_items_descuento_edit . "', '$this->nm_location', 'banco_mas*scin" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dados_form'][$sc_seq_vert]['id_banco_det_'] . "*scouttipo_ingreso_dscto*scinB*scoutNM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout', '', '_self', '0', '0', 'form_bancos_items_descuento')\"><font color=\"" . $this->Ini->cor_link_dados . "\">" . $concepto_dscto_ ; ?></font></a></span>
<?php if ($bTestReadOnly_concepto_dscto_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["concepto_dscto_"]) &&  $this->nmgp_cmp_readonly["concepto_dscto_"] == "on") { 

 ?>
<input type="hidden" name="concepto_dscto_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($concepto_dscto_) . "\">" . $concepto_dscto_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_concepto_dscto_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-concepto_dscto_<?php echo $sc_seq_vert ?> css_concepto_dscto__line" style="<?php echo $sStyleReadLab_concepto_dscto_; ?>"><?php echo $this->form_format_readonly("concepto_dscto_", $this->form_encode_input($this->concepto_dscto_)); ?></span><span id="id_read_off_concepto_dscto_<?php echo $sc_seq_vert ?>" class="css_read_off_concepto_dscto_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_concepto_dscto_; ?>"></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_concepto_dscto_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_concepto_dscto_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['ajuste_peso_']) && $this->nmgp_cmp_hidden['ajuste_peso_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ajuste_peso_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($ajuste_peso_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_ajuste_peso__line" id="hidden_field_data_ajuste_peso_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_ajuste_peso_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_ajuste_peso__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_ajuste_peso_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ajuste_peso_"]) &&  $this->nmgp_cmp_readonly["ajuste_peso_"] == "on") { 

 ?>
<input type="hidden" name="ajuste_peso_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($ajuste_peso_) . "\">" . $ajuste_peso_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_ajuste_peso_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-ajuste_peso_<?php echo $sc_seq_vert ?> css_ajuste_peso__line" style="<?php echo $sStyleReadLab_ajuste_peso_; ?>"><?php echo $this->form_format_readonly("ajuste_peso_", $this->form_encode_input($this->ajuste_peso_)); ?></span><span id="id_read_off_ajuste_peso_<?php echo $sc_seq_vert ?>" class="css_read_off_ajuste_peso_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_ajuste_peso_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_ajuste_peso__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_ajuste_peso_<?php echo $sc_seq_vert ?>" type=text name="ajuste_peso_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($ajuste_peso_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10%"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['ajuste_peso_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['ajuste_peso_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['ajuste_peso_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['ajuste_peso_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ajuste_peso_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ajuste_peso_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['neg_pos_']) && $this->nmgp_cmp_hidden['neg_pos_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="neg_pos_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($this->neg_pos_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_neg_pos__line" id="hidden_field_data_neg_pos_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_neg_pos_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_neg_pos__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_neg_pos_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["neg_pos_"]) &&  $this->nmgp_cmp_readonly["neg_pos_"] == "on") { 

$neg_pos__look = "";
 if ($this->neg_pos_ == "1") { $neg_pos__look .= "(-)" ;} 
 if ($this->neg_pos_ == "2") { $neg_pos__look .= "(+)" ;} 
 if (empty($neg_pos__look)) { $neg_pos__look = $this->neg_pos_; }
?>
<input type="hidden" name="neg_pos_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($neg_pos_) . "\">" . $neg_pos__look . ""; ?>
<?php } else { ?>
<?php

$neg_pos__look = "";
 if ($this->neg_pos_ == "1") { $neg_pos__look .= "(-)" ;} 
 if ($this->neg_pos_ == "2") { $neg_pos__look .= "(+)" ;} 
 if (empty($neg_pos__look)) { $neg_pos__look = $this->neg_pos_; }
?>
<span id="id_read_on_neg_pos_<?php echo $sc_seq_vert ; ?>" class="css_neg_pos__line"  style="<?php echo $sStyleReadLab_neg_pos_; ?>"><?php echo $this->form_format_readonly("neg_pos_", $this->form_encode_input($neg_pos__look)); ?></span><span id="id_read_off_neg_pos_<?php echo $sc_seq_vert ; ?>" class="css_read_off_neg_pos_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_neg_pos_; ?>">
 <span id="idAjaxSelect_neg_pos_<?php echo $sc_seq_vert ?>" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOddMult css_neg_pos__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_neg_pos_<?php echo $sc_seq_vert ?>" name="neg_pos_<?php echo $sc_seq_vert ?>" size="1" alt="{type: 'select', enterTab: false}">
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['Lookup_neg_pos_'][] = '0'; ?>
 <option value="0"></option>
 <option  value="1" <?php  if ($this->neg_pos_ == "1") { echo " selected" ;} ?>>(-)</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['Lookup_neg_pos_'][] = '1'; ?>
 <option  value="2" <?php  if ($this->neg_pos_ == "2") { echo " selected" ;} ?>>(+)</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['Lookup_neg_pos_'][] = '2'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_neg_pos_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_neg_pos_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['vlr_total_']) && $this->nmgp_cmp_hidden['vlr_total_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="vlr_total_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($vlr_total_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_vlr_total__line" id="hidden_field_data_vlr_total_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_vlr_total_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_vlr_total__line" style="vertical-align: top;padding: 0px"><input type="hidden" name="vlr_total_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($vlr_total_); ?>"><span id="id_ajax_label_vlr_total_<?php echo $sc_seq_vert; ?>"><?php echo nl2br($vlr_total_); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_vlr_total_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_vlr_total_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['band_']) && $this->nmgp_cmp_hidden['band_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="band_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($band_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_band__line" id="hidden_field_data_band_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_band_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_band__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_band_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["band_"]) &&  $this->nmgp_cmp_readonly["band_"] == "on") { 

 ?>
<input type="hidden" name="band_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($band_) . "\">" . $band_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_band_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-band_<?php echo $sc_seq_vert ?> css_band__line" style="<?php echo $sStyleReadLab_band_; ?>"><?php echo $this->form_format_readonly("band_", $this->form_encode_input($this->band_)); ?></span><span id="id_read_off_band_<?php echo $sc_seq_vert ?>" class="css_read_off_band_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_band_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_band__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_band_<?php echo $sc_seq_vert ?>" type=text name="band_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($band_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=3"; } ?> alt="{datatype: 'integer', maxLength: 3, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['band_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['band_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['band_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_band_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_band_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['id_bancos_']) && $this->nmgp_cmp_hidden['id_bancos_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="id_bancos_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($id_bancos_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_id_bancos__line" id="hidden_field_data_id_bancos_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_id_bancos_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_id_bancos__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_id_bancos_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["id_bancos_"]) &&  $this->nmgp_cmp_readonly["id_bancos_"] == "on") { 

 ?>
<input type="hidden" name="id_bancos_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($id_bancos_) . "\">" . $id_bancos_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_id_bancos_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-id_bancos_<?php echo $sc_seq_vert ?> css_id_bancos__line" style="<?php echo $sStyleReadLab_id_bancos_; ?>"><?php echo $this->form_format_readonly("id_bancos_", $this->form_encode_input($this->id_bancos_)); ?></span><span id="id_read_off_id_bancos_<?php echo $sc_seq_vert ?>" class="css_read_off_id_bancos_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_id_bancos_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_id_bancos__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_id_bancos_<?php echo $sc_seq_vert ?>" type=text name="id_bancos_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($id_bancos_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '', thousandsFormat: <?php echo $this->field_config['id_bancos_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['id_bancos_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_id_bancos_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_id_bancos_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['id_banco_det_']) && $this->nmgp_cmp_hidden['id_banco_det_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="id_banco_det_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($id_banco_det_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php if ((isset($this->Embutida_form) && $this->Embutida_form) || ($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir")) { ?>

    <TD class="scFormDataOddMult css_id_banco_det__line" id="hidden_field_data_id_banco_det_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_id_banco_det_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_id_banco_det__line" style="vertical-align: top;padding: 0px"><span id="id_read_on_id_banco_det_<?php echo $sc_seq_vert ?>" class="css_id_banco_det__line" style="<?php echo $sStyleReadLab_id_banco_det_; ?>"><?php echo $this->form_format_readonly("id_banco_det_", $this->form_encode_input($this->id_banco_det_)); ?></span><span id="id_read_off_id_banco_det_<?php echo $sc_seq_vert ?>" class="css_read_off_id_banco_det_" style="<?php echo $sStyleReadInp_id_banco_det_; ?>"><input type="hidden" id="id_sc_field_id_banco_det_<?php echo $sc_seq_vert ?>" name="id_banco_det_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($id_banco_det_) . "\">"?>
<span id="id_ajax_label_id_banco_det_<?php echo $sc_seq_vert; ?>"><?php echo nl2br($id_banco_det_); ?></span>
</span></span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_id_banco_det_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_id_banco_det_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>
<?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['documento_']) && $this->nmgp_cmp_hidden['documento_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="documento_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($documento_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_documento__line" id="hidden_field_data_documento_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_documento_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_documento__line" style="vertical-align: top;padding: 0px"><input type="hidden" name="documento_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($documento_); ?>"><span id="id_ajax_label_documento_<?php echo $sc_seq_vert; ?>"><?php echo nl2br($documento_); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_documento_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_documento_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





   </tr>
<?php   
        if (isset($sCheckRead_tip_pago_))
       {
           $this->nmgp_cmp_readonly['tip_pago_'] = $sCheckRead_tip_pago_;
       }
       if ('display: none;' == $sStyleHidden_tip_pago_)
       {
           $this->nmgp_cmp_hidden['tip_pago_'] = 'off';
       }
       if (isset($sCheckRead_doc_))
       {
           $this->nmgp_cmp_readonly['doc_'] = $sCheckRead_doc_;
       }
       if ('display: none;' == $sStyleHidden_doc_)
       {
           $this->nmgp_cmp_hidden['doc_'] = 'off';
       }
       if (isset($sCheckRead_fecha_vence_))
       {
           $this->nmgp_cmp_readonly['fecha_vence_'] = $sCheckRead_fecha_vence_;
       }
       if ('display: none;' == $sStyleHidden_fecha_vence_)
       {
           $this->nmgp_cmp_hidden['fecha_vence_'] = 'off';
       }
       if (isset($sCheckRead_saldo_pendiente_))
       {
           $this->nmgp_cmp_readonly['saldo_pendiente_'] = $sCheckRead_saldo_pendiente_;
       }
       if ('display: none;' == $sStyleHidden_saldo_pendiente_)
       {
           $this->nmgp_cmp_hidden['saldo_pendiente_'] = 'off';
       }
       if (isset($sCheckRead_intereses_))
       {
           $this->nmgp_cmp_readonly['intereses_'] = $sCheckRead_intereses_;
       }
       if ('display: none;' == $sStyleHidden_intereses_)
       {
           $this->nmgp_cmp_hidden['intereses_'] = 'off';
       }
       if (isset($sCheckRead_mora_))
       {
           $this->nmgp_cmp_readonly['mora_'] = $sCheckRead_mora_;
       }
       if ('display: none;' == $sStyleHidden_mora_)
       {
           $this->nmgp_cmp_hidden['mora_'] = 'off';
       }
       if (isset($sCheckRead_tipo_rete_))
       {
           $this->nmgp_cmp_readonly['tipo_rete_'] = $sCheckRead_tipo_rete_;
       }
       if ('display: none;' == $sStyleHidden_tipo_rete_)
       {
           $this->nmgp_cmp_hidden['tipo_rete_'] = 'off';
       }
       if (isset($sCheckRead_vlr_retefuente_))
       {
           $this->nmgp_cmp_readonly['vlr_retefuente_'] = $sCheckRead_vlr_retefuente_;
       }
       if ('display: none;' == $sStyleHidden_vlr_retefuente_)
       {
           $this->nmgp_cmp_hidden['vlr_retefuente_'] = 'off';
       }
       if (isset($sCheckRead_vlr_reteiva_))
       {
           $this->nmgp_cmp_readonly['vlr_reteiva_'] = $sCheckRead_vlr_reteiva_;
       }
       if ('display: none;' == $sStyleHidden_vlr_reteiva_)
       {
           $this->nmgp_cmp_hidden['vlr_reteiva_'] = 'off';
       }
       if (isset($sCheckRead_vlr_reteica_))
       {
           $this->nmgp_cmp_readonly['vlr_reteica_'] = $sCheckRead_vlr_reteica_;
       }
       if ('display: none;' == $sStyleHidden_vlr_reteica_)
       {
           $this->nmgp_cmp_hidden['vlr_reteica_'] = 'off';
       }
       if (isset($sCheckRead_retegarantia_))
       {
           $this->nmgp_cmp_readonly['retegarantia_'] = $sCheckRead_retegarantia_;
       }
       if ('display: none;' == $sStyleHidden_retegarantia_)
       {
           $this->nmgp_cmp_hidden['retegarantia_'] = 'off';
       }
       if (isset($sCheckRead_vlr_abono_))
       {
           $this->nmgp_cmp_readonly['vlr_abono_'] = $sCheckRead_vlr_abono_;
       }
       if ('display: none;' == $sStyleHidden_vlr_abono_)
       {
           $this->nmgp_cmp_hidden['vlr_abono_'] = 'off';
       }
       if (isset($sCheckRead_vlr_dscto_))
       {
           $this->nmgp_cmp_readonly['vlr_dscto_'] = $sCheckRead_vlr_dscto_;
       }
       if ('display: none;' == $sStyleHidden_vlr_dscto_)
       {
           $this->nmgp_cmp_hidden['vlr_dscto_'] = 'off';
       }
       if (isset($sCheckRead_concepto_dscto_))
       {
           $this->nmgp_cmp_readonly['concepto_dscto_'] = $sCheckRead_concepto_dscto_;
       }
       if ('display: none;' == $sStyleHidden_concepto_dscto_)
       {
           $this->nmgp_cmp_hidden['concepto_dscto_'] = 'off';
       }
       if (isset($sCheckRead_ajuste_peso_))
       {
           $this->nmgp_cmp_readonly['ajuste_peso_'] = $sCheckRead_ajuste_peso_;
       }
       if ('display: none;' == $sStyleHidden_ajuste_peso_)
       {
           $this->nmgp_cmp_hidden['ajuste_peso_'] = 'off';
       }
       if (isset($sCheckRead_neg_pos_))
       {
           $this->nmgp_cmp_readonly['neg_pos_'] = $sCheckRead_neg_pos_;
       }
       if ('display: none;' == $sStyleHidden_neg_pos_)
       {
           $this->nmgp_cmp_hidden['neg_pos_'] = 'off';
       }
       if (isset($sCheckRead_vlr_total_))
       {
           $this->nmgp_cmp_readonly['vlr_total_'] = $sCheckRead_vlr_total_;
       }
       if ('display: none;' == $sStyleHidden_vlr_total_)
       {
           $this->nmgp_cmp_hidden['vlr_total_'] = 'off';
       }
       if (isset($sCheckRead_band_))
       {
           $this->nmgp_cmp_readonly['band_'] = $sCheckRead_band_;
       }
       if ('display: none;' == $sStyleHidden_band_)
       {
           $this->nmgp_cmp_hidden['band_'] = 'off';
       }
       if (isset($sCheckRead_id_bancos_))
       {
           $this->nmgp_cmp_readonly['id_bancos_'] = $sCheckRead_id_bancos_;
       }
       if ('display: none;' == $sStyleHidden_id_bancos_)
       {
           $this->nmgp_cmp_hidden['id_bancos_'] = 'off';
       }
       if (isset($sCheckRead_id_banco_det_))
       {
           $this->nmgp_cmp_readonly['id_banco_det_'] = $sCheckRead_id_banco_det_;
       }
       if ('display: none;' == $sStyleHidden_id_banco_det_)
       {
           $this->nmgp_cmp_hidden['id_banco_det_'] = 'off';
       }
       if (isset($sCheckRead_documento_))
       {
           $this->nmgp_cmp_readonly['documento_'] = $sCheckRead_documento_;
       }
       if ('display: none;' == $sStyleHidden_documento_)
       {
           $this->nmgp_cmp_hidden['documento_'] = 'off';
       }

   }
   if ($Line_Add) 
   { 
       $this->New_Line = ob_get_contents();
       ob_end_clean();
       $this->nmgp_opcao = $guarda_nmgp_opcao;
       $this->form_vert_form_bancos_detalle = $guarda_form_vert_form_bancos_detalle;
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
<?php
if (isset($this->NMSC_modal) && $this->NMSC_modal == "ok") {
?>
</td></tr> 
<tr><td>
<?php
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['run_iframe'] != "R")
{
    $NM_btn = false;
    if (isset($this->NMSC_modal) && $this->NMSC_modal == "ok") {
        $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai_modal()", "scBtnFn_sys_format_sai_modal()", "sc_b_sai_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-1", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['run_iframe'] != "R")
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
<?php
}
?>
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
if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['run_modal']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['run_modal'])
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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("form_bancos_detalle");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("form_bancos_detalle");
 parent.scAjaxDetailHeight("form_bancos_detalle", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("form_bancos_detalle", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("form_bancos_detalle", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['sc_modal'])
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
	function scBtnFn_sys_format_sai_modal() {
		if ($("#sc_b_sai_b.sc-unique-btn-1").length && $("#sc_b_sai_b.sc-unique-btn-1").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
	}
</script>
<?php
$_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['buttonStatus'] = $this->nmgp_botoes;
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
