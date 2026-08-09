<?php
class form_indicador_vta_detalle_form extends form_indicador_vta_detalle_apl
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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmi_titl'] . " - indicador_vta_detalle"); } else { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmu_titl'] . " - indicador_vta_detalle"); } ?></TITLE>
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
if ($this->Embutida_form && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['sc_modal'] && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['sc_redir_atualiz']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['sc_redir_atualiz'] == 'ok')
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
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>scInput.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.scInput.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.scInput2.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.fieldSelection.js"></SCRIPT>
 <?php
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>form_indicador_vta_detalle/form_indicador_vta_detalle_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("form_indicador_vta_detalle_sajax_js.php");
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

include_once('form_indicador_vta_detalle_jquery.php');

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
<script type="text/javascript" src="../_lib/lib/js/hotkeys.inc.js"></script>
<script type="text/javascript" src="../_lib/lib/js/hotkeys_setup.js"></script>
<script type="text/javascript" src="../_lib/lib/js/frameControl.js"></script>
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
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['recarga'];
}
if ('novo' == $opcao_botoes && $this->Embutida_form)
{
    $opcao_botoes = 'inicio';
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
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
 include_once("form_indicador_vta_detalle_js0.php");
?>
<script type="text/javascript"> 
nmdg_enter_tab = true;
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
               onsubmit="return false;" 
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
$_SESSION['scriptcase']['error_span_title']['form_indicador_vta_detalle'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['form_indicador_vta_detalle'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['dashboard_info']['maximized']))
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
        	<td id="lin1_col1" class="scFormHeaderFont"><span><?php if ($this->nmgp_opcao == "novo") { echo "" . $this->Ini->Nm_lang['lang_othr_frmi_titl'] . " - indicador_vta_detalle"; } else { echo "" . $this->Ini->Nm_lang['lang_othr_frmu_titl'] . " - indicador_vta_detalle"; } ?></span></td>
            <td id="lin1_col2" class="scFormHeaderFont"><span></span></td>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['run_iframe'] != "R")
{
    $NM_btn = false;
?> 
     </td> 
     <td nowrap align="center" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
    if ($this->Embutida_form) {
        $sCondStyle = ($this->nmgp_botoes['new'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bnovo", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_new_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Enter)", "sc-unique-btn-1", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!isset($this->Grid_editavel) || !$this->Grid_editavel) && (!$this->Embutida_form) && (!$this->Embutida_call || $this->Embutida_multi)) {
        $sCondStyle = ($this->nmgp_botoes['new'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bnovo", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_new_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Enter)", "sc-unique-btn-2", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!isset($this->Grid_editavel) || !$this->Grid_editavel) && (!$this->Embutida_form) && (!$this->Embutida_call || $this->Embutida_multi)) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bincluir", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_ins_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Enter)", "sc-unique-btn-3", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!$this->Embutida_call || $this->sc_evento == "novo" || $this->sc_evento == "insert" || $this->sc_evento == "incluir")) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on" && $this->nmgp_botoes['cancel'] == "on") && ($this->nm_flag_saida_novo != "S" || $this->nmgp_botoes['exit'] != "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bcancelar", "scBtnFn_sys_format_cnl()", "scBtnFn_sys_format_cnl()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Escape)", "sc-unique-btn-4", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!isset($this->Grid_editavel) || !$this->Grid_editavel) && (!$this->Embutida_form) && (!$this->Embutida_call || $this->Embutida_multi)) {
        $sCondStyle = ($this->nmgp_botoes['update'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "balterarsel", "scBtnFn_sys_format_alt()", "scBtnFn_sys_format_alt()", "sc_b_upd_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + S)", "sc-unique-btn-5", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['delete'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bexcluirsel", "scBtnFn_sys_format_exc()", "scBtnFn_sys_format_exc()", "sc_b_del_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Delete)", "sc-unique-btn-6", "", "");?>
 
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
       <?php echo nmButtonOutput($this->arr_buttons, "bhelp", "scBtnFn_sys_format_hlp()", "scBtnFn_sys_format_hlp()", "sc_b_hlp_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (F1)", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && ($nm_apl_dependente != 1 || $this->nm_Start_new) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['run_iframe'] != "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = (($this->nm_flag_saida_novo == "S" || ($this->nm_Start_new && !$this->aba_iframe)) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-7", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['run_iframe'] == "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = ($this->nm_flag_saida_novo == "S" && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-8", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ((!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-9", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ((!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-10", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ((!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-11", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['empty_filter'] = true;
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
   if (!isset($this->nmgp_cmp_hidden['idmaestro_']))
   {
       $this->nmgp_cmp_hidden['idmaestro_'] = 'off';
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


       if (!$this->Embutida_form && $this->nmgp_opcao != "novo" && ($this->nmgp_botoes['delete'] == "on" || $this->nmgp_botoes['update'] == "on")) { $Col_span = " colspan=2"; }
    if (!$this->Embutida_form && $this->nmgp_opcao == "novo") { $Col_span = " colspan=2"; }
 ?>

    <TD class="scFormLabelOddMult" <?php echo $Col_span ?>> &nbsp; </TD>
   
   <?php if ($this->Embutida_form && $this->nmgp_botoes['insert'] == "on") {?>
    <TD class="scFormLabelOddMult"  width="10">  </TD>
   <?php }?>
   <?php if ($this->Embutida_form && $this->nmgp_botoes['insert'] != "on") {?>
    <TD class="scFormLabelOddMult"  width="10"> &nbsp; </TD>
   <?php }?>
   <?php if (isset($this->nmgp_cmp_hidden['idmaestro_']) && $this->nmgp_cmp_hidden['idmaestro_'] == 'off') { $sStyleHidden_idmaestro_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['idmaestro_']) || $this->nmgp_cmp_hidden['idmaestro_'] == 'on') {
      if (!isset($this->nm_new_label['idmaestro_'])) {
          $this->nm_new_label['idmaestro_'] = "Idmaestro"; } ?>

    <TD class="scFormLabelOddMult css_idmaestro__label" id="hidden_field_label_idmaestro_" style="<?php echo $sStyleHidden_idmaestro_; ?>" > <?php echo $this->nm_new_label['idmaestro_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['ene_']) && $this->nmgp_cmp_hidden['ene_'] == 'off') { $sStyleHidden_ene_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['ene_']) || $this->nmgp_cmp_hidden['ene_'] == 'on') {
      if (!isset($this->nm_new_label['ene_'])) {
          $this->nm_new_label['ene_'] = "Ene"; } ?>

    <TD class="scFormLabelOddMult css_ene__label" id="hidden_field_label_ene_" style="<?php echo $sStyleHidden_ene_; ?>" > <?php echo $this->nm_new_label['ene_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['feb_']) && $this->nmgp_cmp_hidden['feb_'] == 'off') { $sStyleHidden_feb_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['feb_']) || $this->nmgp_cmp_hidden['feb_'] == 'on') {
      if (!isset($this->nm_new_label['feb_'])) {
          $this->nm_new_label['feb_'] = "Feb"; } ?>

    <TD class="scFormLabelOddMult css_feb__label" id="hidden_field_label_feb_" style="<?php echo $sStyleHidden_feb_; ?>" > <?php echo $this->nm_new_label['feb_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['mar_']) && $this->nmgp_cmp_hidden['mar_'] == 'off') { $sStyleHidden_mar_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['mar_']) || $this->nmgp_cmp_hidden['mar_'] == 'on') {
      if (!isset($this->nm_new_label['mar_'])) {
          $this->nm_new_label['mar_'] = "Mar"; } ?>

    <TD class="scFormLabelOddMult css_mar__label" id="hidden_field_label_mar_" style="<?php echo $sStyleHidden_mar_; ?>" > <?php echo $this->nm_new_label['mar_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['abr_']) && $this->nmgp_cmp_hidden['abr_'] == 'off') { $sStyleHidden_abr_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['abr_']) || $this->nmgp_cmp_hidden['abr_'] == 'on') {
      if (!isset($this->nm_new_label['abr_'])) {
          $this->nm_new_label['abr_'] = "Abr"; } ?>

    <TD class="scFormLabelOddMult css_abr__label" id="hidden_field_label_abr_" style="<?php echo $sStyleHidden_abr_; ?>" > <?php echo $this->nm_new_label['abr_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['may_']) && $this->nmgp_cmp_hidden['may_'] == 'off') { $sStyleHidden_may_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['may_']) || $this->nmgp_cmp_hidden['may_'] == 'on') {
      if (!isset($this->nm_new_label['may_'])) {
          $this->nm_new_label['may_'] = "May"; } ?>

    <TD class="scFormLabelOddMult css_may__label" id="hidden_field_label_may_" style="<?php echo $sStyleHidden_may_; ?>" > <?php echo $this->nm_new_label['may_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['jun_']) && $this->nmgp_cmp_hidden['jun_'] == 'off') { $sStyleHidden_jun_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['jun_']) || $this->nmgp_cmp_hidden['jun_'] == 'on') {
      if (!isset($this->nm_new_label['jun_'])) {
          $this->nm_new_label['jun_'] = "Jun"; } ?>

    <TD class="scFormLabelOddMult css_jun__label" id="hidden_field_label_jun_" style="<?php echo $sStyleHidden_jun_; ?>" > <?php echo $this->nm_new_label['jun_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['jul_']) && $this->nmgp_cmp_hidden['jul_'] == 'off') { $sStyleHidden_jul_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['jul_']) || $this->nmgp_cmp_hidden['jul_'] == 'on') {
      if (!isset($this->nm_new_label['jul_'])) {
          $this->nm_new_label['jul_'] = "Jul"; } ?>

    <TD class="scFormLabelOddMult css_jul__label" id="hidden_field_label_jul_" style="<?php echo $sStyleHidden_jul_; ?>" > <?php echo $this->nm_new_label['jul_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['ago_']) && $this->nmgp_cmp_hidden['ago_'] == 'off') { $sStyleHidden_ago_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['ago_']) || $this->nmgp_cmp_hidden['ago_'] == 'on') {
      if (!isset($this->nm_new_label['ago_'])) {
          $this->nm_new_label['ago_'] = "Ago"; } ?>

    <TD class="scFormLabelOddMult css_ago__label" id="hidden_field_label_ago_" style="<?php echo $sStyleHidden_ago_; ?>" > <?php echo $this->nm_new_label['ago_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['sep_']) && $this->nmgp_cmp_hidden['sep_'] == 'off') { $sStyleHidden_sep_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['sep_']) || $this->nmgp_cmp_hidden['sep_'] == 'on') {
      if (!isset($this->nm_new_label['sep_'])) {
          $this->nm_new_label['sep_'] = "Sep"; } ?>

    <TD class="scFormLabelOddMult css_sep__label" id="hidden_field_label_sep_" style="<?php echo $sStyleHidden_sep_; ?>" > <?php echo $this->nm_new_label['sep_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['oct_']) && $this->nmgp_cmp_hidden['oct_'] == 'off') { $sStyleHidden_oct_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['oct_']) || $this->nmgp_cmp_hidden['oct_'] == 'on') {
      if (!isset($this->nm_new_label['oct_'])) {
          $this->nm_new_label['oct_'] = "Oct"; } ?>

    <TD class="scFormLabelOddMult css_oct__label" id="hidden_field_label_oct_" style="<?php echo $sStyleHidden_oct_; ?>" > <?php echo $this->nm_new_label['oct_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['nov_']) && $this->nmgp_cmp_hidden['nov_'] == 'off') { $sStyleHidden_nov_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['nov_']) || $this->nmgp_cmp_hidden['nov_'] == 'on') {
      if (!isset($this->nm_new_label['nov_'])) {
          $this->nm_new_label['nov_'] = "Nov"; } ?>

    <TD class="scFormLabelOddMult css_nov__label" id="hidden_field_label_nov_" style="<?php echo $sStyleHidden_nov_; ?>" > <?php echo $this->nm_new_label['nov_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['dic_']) && $this->nmgp_cmp_hidden['dic_'] == 'off') { $sStyleHidden_dic_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['dic_']) || $this->nmgp_cmp_hidden['dic_'] == 'on') {
      if (!isset($this->nm_new_label['dic_'])) {
          $this->nm_new_label['dic_'] = "Dic"; } ?>

    <TD class="scFormLabelOddMult css_dic__label" id="hidden_field_label_dic_" style="<?php echo $sStyleHidden_dic_; ?>" > <?php echo $this->nm_new_label['dic_'] ?> </TD>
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
   if ($Line_Add) 
   { 
       ob_start();
       $iStart = sizeof($this->form_vert_form_indicador_vta_detalle);
       $guarda_nmgp_opcao = $this->nmgp_opcao;
       $guarda_form_vert_form_indicador_vta_detalle = $this->form_vert_form_indicador_vta_detalle;
       $this->nmgp_opcao = 'novo';
   } 
   if ($this->Embutida_form && empty($this->form_vert_form_indicador_vta_detalle))
   {
       $sc_seq_vert = 0;
   }
   foreach ($this->form_vert_form_indicador_vta_detalle as $sc_seq_vert => $sc_lixo)
   {
       $this->loadRecordState($sc_seq_vert);
       $this->id_indi_ = $this->form_vert_form_indicador_vta_detalle[$sc_seq_vert]['id_indi_'];
       if (isset($this->Embutida_ronly) && $this->Embutida_ronly && !$Line_Add)
       {
           $this->nmgp_cmp_readonly['idmaestro_'] = true;
           $this->nmgp_cmp_readonly['ene_'] = true;
           $this->nmgp_cmp_readonly['feb_'] = true;
           $this->nmgp_cmp_readonly['mar_'] = true;
           $this->nmgp_cmp_readonly['abr_'] = true;
           $this->nmgp_cmp_readonly['may_'] = true;
           $this->nmgp_cmp_readonly['jun_'] = true;
           $this->nmgp_cmp_readonly['jul_'] = true;
           $this->nmgp_cmp_readonly['ago_'] = true;
           $this->nmgp_cmp_readonly['sep_'] = true;
           $this->nmgp_cmp_readonly['oct_'] = true;
           $this->nmgp_cmp_readonly['nov_'] = true;
           $this->nmgp_cmp_readonly['dic_'] = true;
       }
       elseif ($Line_Add)
       {
           if (!isset($this->nmgp_cmp_readonly['idmaestro_']) || $this->nmgp_cmp_readonly['idmaestro_'] != "on") {$this->nmgp_cmp_readonly['idmaestro_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['ene_']) || $this->nmgp_cmp_readonly['ene_'] != "on") {$this->nmgp_cmp_readonly['ene_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['feb_']) || $this->nmgp_cmp_readonly['feb_'] != "on") {$this->nmgp_cmp_readonly['feb_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['mar_']) || $this->nmgp_cmp_readonly['mar_'] != "on") {$this->nmgp_cmp_readonly['mar_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['abr_']) || $this->nmgp_cmp_readonly['abr_'] != "on") {$this->nmgp_cmp_readonly['abr_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['may_']) || $this->nmgp_cmp_readonly['may_'] != "on") {$this->nmgp_cmp_readonly['may_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['jun_']) || $this->nmgp_cmp_readonly['jun_'] != "on") {$this->nmgp_cmp_readonly['jun_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['jul_']) || $this->nmgp_cmp_readonly['jul_'] != "on") {$this->nmgp_cmp_readonly['jul_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['ago_']) || $this->nmgp_cmp_readonly['ago_'] != "on") {$this->nmgp_cmp_readonly['ago_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['sep_']) || $this->nmgp_cmp_readonly['sep_'] != "on") {$this->nmgp_cmp_readonly['sep_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['oct_']) || $this->nmgp_cmp_readonly['oct_'] != "on") {$this->nmgp_cmp_readonly['oct_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['nov_']) || $this->nmgp_cmp_readonly['nov_'] != "on") {$this->nmgp_cmp_readonly['nov_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['dic_']) || $this->nmgp_cmp_readonly['dic_'] != "on") {$this->nmgp_cmp_readonly['dic_'] = false;}
       }
              foreach ($this->form_vert_form_preenchimento[$sc_seq_vert] as $sCmpNome => $mCmpVal)
              {
                  eval("\$this->" . $sCmpNome . " = \$mCmpVal;");
              }
        $this->idmaestro_ = $this->form_vert_form_indicador_vta_detalle[$sc_seq_vert]['idmaestro_']; 
       $idmaestro_ = $this->idmaestro_; 
       if (!isset($this->nmgp_cmp_hidden['idmaestro_']))
       {
           $this->nmgp_cmp_hidden['idmaestro_'] = 'off';
       }
       $sStyleHidden_idmaestro_ = '';
       if (isset($sCheckRead_idmaestro_))
       {
           unset($sCheckRead_idmaestro_);
       }
       if (isset($this->nmgp_cmp_readonly['idmaestro_']))
       {
           $sCheckRead_idmaestro_ = $this->nmgp_cmp_readonly['idmaestro_'];
       }
       if (isset($this->nmgp_cmp_hidden['idmaestro_']) && $this->nmgp_cmp_hidden['idmaestro_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['idmaestro_']);
           $sStyleHidden_idmaestro_ = 'display: none;';
       }
       $bTestReadOnly_idmaestro_ = true;
       $sStyleReadLab_idmaestro_ = 'display: none;';
       $sStyleReadInp_idmaestro_ = '';
       if (isset($this->nmgp_cmp_readonly['idmaestro_']) && $this->nmgp_cmp_readonly['idmaestro_'] == 'on')
       {
           $bTestReadOnly_idmaestro_ = false;
           unset($this->nmgp_cmp_readonly['idmaestro_']);
           $sStyleReadLab_idmaestro_ = '';
           $sStyleReadInp_idmaestro_ = 'display: none;';
       }
       $this->ene_ = $this->form_vert_form_indicador_vta_detalle[$sc_seq_vert]['ene_']; 
       $ene_ = $this->ene_; 
       $sStyleHidden_ene_ = '';
       if (isset($sCheckRead_ene_))
       {
           unset($sCheckRead_ene_);
       }
       if (isset($this->nmgp_cmp_readonly['ene_']))
       {
           $sCheckRead_ene_ = $this->nmgp_cmp_readonly['ene_'];
       }
       if (isset($this->nmgp_cmp_hidden['ene_']) && $this->nmgp_cmp_hidden['ene_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['ene_']);
           $sStyleHidden_ene_ = 'display: none;';
       }
       $bTestReadOnly_ene_ = true;
       $sStyleReadLab_ene_ = 'display: none;';
       $sStyleReadInp_ene_ = '';
       if (isset($this->nmgp_cmp_readonly['ene_']) && $this->nmgp_cmp_readonly['ene_'] == 'on')
       {
           $bTestReadOnly_ene_ = false;
           unset($this->nmgp_cmp_readonly['ene_']);
           $sStyleReadLab_ene_ = '';
           $sStyleReadInp_ene_ = 'display: none;';
       }
       $this->feb_ = $this->form_vert_form_indicador_vta_detalle[$sc_seq_vert]['feb_']; 
       $feb_ = $this->feb_; 
       $sStyleHidden_feb_ = '';
       if (isset($sCheckRead_feb_))
       {
           unset($sCheckRead_feb_);
       }
       if (isset($this->nmgp_cmp_readonly['feb_']))
       {
           $sCheckRead_feb_ = $this->nmgp_cmp_readonly['feb_'];
       }
       if (isset($this->nmgp_cmp_hidden['feb_']) && $this->nmgp_cmp_hidden['feb_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['feb_']);
           $sStyleHidden_feb_ = 'display: none;';
       }
       $bTestReadOnly_feb_ = true;
       $sStyleReadLab_feb_ = 'display: none;';
       $sStyleReadInp_feb_ = '';
       if (isset($this->nmgp_cmp_readonly['feb_']) && $this->nmgp_cmp_readonly['feb_'] == 'on')
       {
           $bTestReadOnly_feb_ = false;
           unset($this->nmgp_cmp_readonly['feb_']);
           $sStyleReadLab_feb_ = '';
           $sStyleReadInp_feb_ = 'display: none;';
       }
       $this->mar_ = $this->form_vert_form_indicador_vta_detalle[$sc_seq_vert]['mar_']; 
       $mar_ = $this->mar_; 
       $sStyleHidden_mar_ = '';
       if (isset($sCheckRead_mar_))
       {
           unset($sCheckRead_mar_);
       }
       if (isset($this->nmgp_cmp_readonly['mar_']))
       {
           $sCheckRead_mar_ = $this->nmgp_cmp_readonly['mar_'];
       }
       if (isset($this->nmgp_cmp_hidden['mar_']) && $this->nmgp_cmp_hidden['mar_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['mar_']);
           $sStyleHidden_mar_ = 'display: none;';
       }
       $bTestReadOnly_mar_ = true;
       $sStyleReadLab_mar_ = 'display: none;';
       $sStyleReadInp_mar_ = '';
       if (isset($this->nmgp_cmp_readonly['mar_']) && $this->nmgp_cmp_readonly['mar_'] == 'on')
       {
           $bTestReadOnly_mar_ = false;
           unset($this->nmgp_cmp_readonly['mar_']);
           $sStyleReadLab_mar_ = '';
           $sStyleReadInp_mar_ = 'display: none;';
       }
       $this->abr_ = $this->form_vert_form_indicador_vta_detalle[$sc_seq_vert]['abr_']; 
       $abr_ = $this->abr_; 
       $sStyleHidden_abr_ = '';
       if (isset($sCheckRead_abr_))
       {
           unset($sCheckRead_abr_);
       }
       if (isset($this->nmgp_cmp_readonly['abr_']))
       {
           $sCheckRead_abr_ = $this->nmgp_cmp_readonly['abr_'];
       }
       if (isset($this->nmgp_cmp_hidden['abr_']) && $this->nmgp_cmp_hidden['abr_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['abr_']);
           $sStyleHidden_abr_ = 'display: none;';
       }
       $bTestReadOnly_abr_ = true;
       $sStyleReadLab_abr_ = 'display: none;';
       $sStyleReadInp_abr_ = '';
       if (isset($this->nmgp_cmp_readonly['abr_']) && $this->nmgp_cmp_readonly['abr_'] == 'on')
       {
           $bTestReadOnly_abr_ = false;
           unset($this->nmgp_cmp_readonly['abr_']);
           $sStyleReadLab_abr_ = '';
           $sStyleReadInp_abr_ = 'display: none;';
       }
       $this->may_ = $this->form_vert_form_indicador_vta_detalle[$sc_seq_vert]['may_']; 
       $may_ = $this->may_; 
       $sStyleHidden_may_ = '';
       if (isset($sCheckRead_may_))
       {
           unset($sCheckRead_may_);
       }
       if (isset($this->nmgp_cmp_readonly['may_']))
       {
           $sCheckRead_may_ = $this->nmgp_cmp_readonly['may_'];
       }
       if (isset($this->nmgp_cmp_hidden['may_']) && $this->nmgp_cmp_hidden['may_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['may_']);
           $sStyleHidden_may_ = 'display: none;';
       }
       $bTestReadOnly_may_ = true;
       $sStyleReadLab_may_ = 'display: none;';
       $sStyleReadInp_may_ = '';
       if (isset($this->nmgp_cmp_readonly['may_']) && $this->nmgp_cmp_readonly['may_'] == 'on')
       {
           $bTestReadOnly_may_ = false;
           unset($this->nmgp_cmp_readonly['may_']);
           $sStyleReadLab_may_ = '';
           $sStyleReadInp_may_ = 'display: none;';
       }
       $this->jun_ = $this->form_vert_form_indicador_vta_detalle[$sc_seq_vert]['jun_']; 
       $jun_ = $this->jun_; 
       $sStyleHidden_jun_ = '';
       if (isset($sCheckRead_jun_))
       {
           unset($sCheckRead_jun_);
       }
       if (isset($this->nmgp_cmp_readonly['jun_']))
       {
           $sCheckRead_jun_ = $this->nmgp_cmp_readonly['jun_'];
       }
       if (isset($this->nmgp_cmp_hidden['jun_']) && $this->nmgp_cmp_hidden['jun_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['jun_']);
           $sStyleHidden_jun_ = 'display: none;';
       }
       $bTestReadOnly_jun_ = true;
       $sStyleReadLab_jun_ = 'display: none;';
       $sStyleReadInp_jun_ = '';
       if (isset($this->nmgp_cmp_readonly['jun_']) && $this->nmgp_cmp_readonly['jun_'] == 'on')
       {
           $bTestReadOnly_jun_ = false;
           unset($this->nmgp_cmp_readonly['jun_']);
           $sStyleReadLab_jun_ = '';
           $sStyleReadInp_jun_ = 'display: none;';
       }
       $this->jul_ = $this->form_vert_form_indicador_vta_detalle[$sc_seq_vert]['jul_']; 
       $jul_ = $this->jul_; 
       $sStyleHidden_jul_ = '';
       if (isset($sCheckRead_jul_))
       {
           unset($sCheckRead_jul_);
       }
       if (isset($this->nmgp_cmp_readonly['jul_']))
       {
           $sCheckRead_jul_ = $this->nmgp_cmp_readonly['jul_'];
       }
       if (isset($this->nmgp_cmp_hidden['jul_']) && $this->nmgp_cmp_hidden['jul_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['jul_']);
           $sStyleHidden_jul_ = 'display: none;';
       }
       $bTestReadOnly_jul_ = true;
       $sStyleReadLab_jul_ = 'display: none;';
       $sStyleReadInp_jul_ = '';
       if (isset($this->nmgp_cmp_readonly['jul_']) && $this->nmgp_cmp_readonly['jul_'] == 'on')
       {
           $bTestReadOnly_jul_ = false;
           unset($this->nmgp_cmp_readonly['jul_']);
           $sStyleReadLab_jul_ = '';
           $sStyleReadInp_jul_ = 'display: none;';
       }
       $this->ago_ = $this->form_vert_form_indicador_vta_detalle[$sc_seq_vert]['ago_']; 
       $ago_ = $this->ago_; 
       $sStyleHidden_ago_ = '';
       if (isset($sCheckRead_ago_))
       {
           unset($sCheckRead_ago_);
       }
       if (isset($this->nmgp_cmp_readonly['ago_']))
       {
           $sCheckRead_ago_ = $this->nmgp_cmp_readonly['ago_'];
       }
       if (isset($this->nmgp_cmp_hidden['ago_']) && $this->nmgp_cmp_hidden['ago_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['ago_']);
           $sStyleHidden_ago_ = 'display: none;';
       }
       $bTestReadOnly_ago_ = true;
       $sStyleReadLab_ago_ = 'display: none;';
       $sStyleReadInp_ago_ = '';
       if (isset($this->nmgp_cmp_readonly['ago_']) && $this->nmgp_cmp_readonly['ago_'] == 'on')
       {
           $bTestReadOnly_ago_ = false;
           unset($this->nmgp_cmp_readonly['ago_']);
           $sStyleReadLab_ago_ = '';
           $sStyleReadInp_ago_ = 'display: none;';
       }
       $this->sep_ = $this->form_vert_form_indicador_vta_detalle[$sc_seq_vert]['sep_']; 
       $sep_ = $this->sep_; 
       $sStyleHidden_sep_ = '';
       if (isset($sCheckRead_sep_))
       {
           unset($sCheckRead_sep_);
       }
       if (isset($this->nmgp_cmp_readonly['sep_']))
       {
           $sCheckRead_sep_ = $this->nmgp_cmp_readonly['sep_'];
       }
       if (isset($this->nmgp_cmp_hidden['sep_']) && $this->nmgp_cmp_hidden['sep_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['sep_']);
           $sStyleHidden_sep_ = 'display: none;';
       }
       $bTestReadOnly_sep_ = true;
       $sStyleReadLab_sep_ = 'display: none;';
       $sStyleReadInp_sep_ = '';
       if (isset($this->nmgp_cmp_readonly['sep_']) && $this->nmgp_cmp_readonly['sep_'] == 'on')
       {
           $bTestReadOnly_sep_ = false;
           unset($this->nmgp_cmp_readonly['sep_']);
           $sStyleReadLab_sep_ = '';
           $sStyleReadInp_sep_ = 'display: none;';
       }
       $this->oct_ = $this->form_vert_form_indicador_vta_detalle[$sc_seq_vert]['oct_']; 
       $oct_ = $this->oct_; 
       $sStyleHidden_oct_ = '';
       if (isset($sCheckRead_oct_))
       {
           unset($sCheckRead_oct_);
       }
       if (isset($this->nmgp_cmp_readonly['oct_']))
       {
           $sCheckRead_oct_ = $this->nmgp_cmp_readonly['oct_'];
       }
       if (isset($this->nmgp_cmp_hidden['oct_']) && $this->nmgp_cmp_hidden['oct_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['oct_']);
           $sStyleHidden_oct_ = 'display: none;';
       }
       $bTestReadOnly_oct_ = true;
       $sStyleReadLab_oct_ = 'display: none;';
       $sStyleReadInp_oct_ = '';
       if (isset($this->nmgp_cmp_readonly['oct_']) && $this->nmgp_cmp_readonly['oct_'] == 'on')
       {
           $bTestReadOnly_oct_ = false;
           unset($this->nmgp_cmp_readonly['oct_']);
           $sStyleReadLab_oct_ = '';
           $sStyleReadInp_oct_ = 'display: none;';
       }
       $this->nov_ = $this->form_vert_form_indicador_vta_detalle[$sc_seq_vert]['nov_']; 
       $nov_ = $this->nov_; 
       $sStyleHidden_nov_ = '';
       if (isset($sCheckRead_nov_))
       {
           unset($sCheckRead_nov_);
       }
       if (isset($this->nmgp_cmp_readonly['nov_']))
       {
           $sCheckRead_nov_ = $this->nmgp_cmp_readonly['nov_'];
       }
       if (isset($this->nmgp_cmp_hidden['nov_']) && $this->nmgp_cmp_hidden['nov_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['nov_']);
           $sStyleHidden_nov_ = 'display: none;';
       }
       $bTestReadOnly_nov_ = true;
       $sStyleReadLab_nov_ = 'display: none;';
       $sStyleReadInp_nov_ = '';
       if (isset($this->nmgp_cmp_readonly['nov_']) && $this->nmgp_cmp_readonly['nov_'] == 'on')
       {
           $bTestReadOnly_nov_ = false;
           unset($this->nmgp_cmp_readonly['nov_']);
           $sStyleReadLab_nov_ = '';
           $sStyleReadInp_nov_ = 'display: none;';
       }
       $this->dic_ = $this->form_vert_form_indicador_vta_detalle[$sc_seq_vert]['dic_']; 
       $dic_ = $this->dic_; 
       $sStyleHidden_dic_ = '';
       if (isset($sCheckRead_dic_))
       {
           unset($sCheckRead_dic_);
       }
       if (isset($this->nmgp_cmp_readonly['dic_']))
       {
           $sCheckRead_dic_ = $this->nmgp_cmp_readonly['dic_'];
       }
       if (isset($this->nmgp_cmp_hidden['dic_']) && $this->nmgp_cmp_hidden['dic_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['dic_']);
           $sStyleHidden_dic_ = 'display: none;';
       }
       $bTestReadOnly_dic_ = true;
       $sStyleReadLab_dic_ = 'display: none;';
       $sStyleReadInp_dic_ = '';
       if (isset($this->nmgp_cmp_readonly['dic_']) && $this->nmgp_cmp_readonly['dic_'] == 'on')
       {
           $bTestReadOnly_dic_ = false;
           unset($this->nmgp_cmp_readonly['dic_']);
           $sStyleReadLab_dic_ = '';
           $sStyleReadInp_dic_ = 'display: none;';
       }

       $nm_cor_fun_vert = ($nm_cor_fun_vert == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
       $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);

       $sHideNewLine = '';
?>   
   <tr id="idVertRow<?php echo $sc_seq_vert; ?>"<?php echo $sHideNewLine; ?>>


   
    <TD class="scFormDataOddMult"  id="hidden_field_data_sc_seq<?php echo $sc_seq_vert; ?>" > <?php echo $sc_seq_vert; ?> </TD>
   
   <?php if (!$this->Embutida_form && $this->nmgp_opcao != "novo" && ($this->nmgp_botoes['delete'] == "on" || $this->nmgp_botoes['update'] == "on")) {?>
    <TD class="scFormDataOddMult" > 
<input type="checkbox" name="sc_check_vert[<?php echo $sc_seq_vert ?>]" value="<?php echo $sc_seq_vert . "\""; if (in_array($sc_seq_vert, $sc_check_excl)) { echo " checked";} ?> onclick="if (this.checked) {sc_quant_excl++; } else {sc_quant_excl--; }" class="sc-js-input" alt="{type: 'checkbox', enterTab: true}"> </TD>
   <?php }?>
   <?php if (!$this->Embutida_form && $this->nmgp_opcao == "novo") {?>
    <TD class="scFormDataOddMult" > 
<input type="checkbox" name="sc_check_vert[<?php echo $sc_seq_vert ?>]" value="<?php echo $sc_seq_vert . "\"" ; if (in_array($sc_seq_vert, $sc_check_incl) || !empty($this->nm_todas_criticas)) { echo " checked ";} ?> class="sc-js-input" alt="{type: 'checkbox', enterTab: true}"> </TD>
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
<?php echo nmButtonOutput($this->arr_buttons, "bmd_novo", "do_ajax_form_indicador_vta_detalle_add_new_line(" . $sc_seq_vert . ")", "do_ajax_form_indicador_vta_detalle_add_new_line(" . $sc_seq_vert . ")", "sc_new_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php }?>
<?php
  $Style_add_line = (!$Line_Add) ? "display: none" : "";
?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_cancelar", "do_ajax_form_indicador_vta_detalle_cancel_insert(" . $sc_seq_vert . ")", "do_ajax_form_indicador_vta_detalle_cancel_insert(" . $sc_seq_vert . ")", "sc_canceli_line_" . $sc_seq_vert . "", "", "", "" . $Style_add_line . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_cancelar", "do_ajax_form_indicador_vta_detalle_cancel_update(" . $sc_seq_vert . ")", "do_ajax_form_indicador_vta_detalle_cancel_update(" . $sc_seq_vert . ")", "sc_cancelu_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 </TD>
   <?php }?>
   <?php if (isset($this->nmgp_cmp_hidden['idmaestro_']) && $this->nmgp_cmp_hidden['idmaestro_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="idmaestro_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($idmaestro_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_idmaestro__line" id="hidden_field_data_idmaestro_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_idmaestro_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_idmaestro__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_idmaestro_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["idmaestro_"]) &&  $this->nmgp_cmp_readonly["idmaestro_"] == "on") { 

 ?>
<input type="hidden" name="idmaestro_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($idmaestro_) . "\">" . $idmaestro_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_idmaestro_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-idmaestro_<?php echo $sc_seq_vert ?> css_idmaestro__line" style="<?php echo $sStyleReadLab_idmaestro_; ?>"><?php echo $this->idmaestro_; ?></span><span id="id_read_off_idmaestro_<?php echo $sc_seq_vert ?>" class="css_read_off_idmaestro_" style="white-space: nowrap;<?php echo $sStyleReadInp_idmaestro_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_idmaestro__obj" style="" id="id_sc_field_idmaestro_<?php echo $sc_seq_vert ?>" type=text name="idmaestro_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($idmaestro_) ?>"
 size=11 alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['idmaestro_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['idmaestro_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['idmaestro_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_idmaestro_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_idmaestro_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['ene_']) && $this->nmgp_cmp_hidden['ene_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ene_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($ene_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_ene__line" id="hidden_field_data_ene_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_ene_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_ene__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_ene_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ene_"]) &&  $this->nmgp_cmp_readonly["ene_"] == "on") { 

 ?>
<input type="hidden" name="ene_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($ene_) . "\">" . $ene_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_ene_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-ene_<?php echo $sc_seq_vert ?> css_ene__line" style="<?php echo $sStyleReadLab_ene_; ?>"><?php echo $this->ene_; ?></span><span id="id_read_off_ene_<?php echo $sc_seq_vert ?>" class="css_read_off_ene_" style="white-space: nowrap;<?php echo $sStyleReadInp_ene_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_ene__obj" style="" id="id_sc_field_ene_<?php echo $sc_seq_vert ?>" type=text name="ene_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($ene_) ?>"
 size=12 alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['ene_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['ene_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['ene_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['ene_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ene_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ene_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['feb_']) && $this->nmgp_cmp_hidden['feb_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="feb_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($feb_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_feb__line" id="hidden_field_data_feb_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_feb_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_feb__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_feb_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["feb_"]) &&  $this->nmgp_cmp_readonly["feb_"] == "on") { 

 ?>
<input type="hidden" name="feb_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($feb_) . "\">" . $feb_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_feb_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-feb_<?php echo $sc_seq_vert ?> css_feb__line" style="<?php echo $sStyleReadLab_feb_; ?>"><?php echo $this->feb_; ?></span><span id="id_read_off_feb_<?php echo $sc_seq_vert ?>" class="css_read_off_feb_" style="white-space: nowrap;<?php echo $sStyleReadInp_feb_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_feb__obj" style="" id="id_sc_field_feb_<?php echo $sc_seq_vert ?>" type=text name="feb_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($feb_) ?>"
 size=11 alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['feb_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['feb_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['feb_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['feb_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_feb_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_feb_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['mar_']) && $this->nmgp_cmp_hidden['mar_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="mar_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($mar_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_mar__line" id="hidden_field_data_mar_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_mar_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_mar__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_mar_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["mar_"]) &&  $this->nmgp_cmp_readonly["mar_"] == "on") { 

 ?>
<input type="hidden" name="mar_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($mar_) . "\">" . $mar_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_mar_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-mar_<?php echo $sc_seq_vert ?> css_mar__line" style="<?php echo $sStyleReadLab_mar_; ?>"><?php echo $this->mar_; ?></span><span id="id_read_off_mar_<?php echo $sc_seq_vert ?>" class="css_read_off_mar_" style="white-space: nowrap;<?php echo $sStyleReadInp_mar_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_mar__obj" style="" id="id_sc_field_mar_<?php echo $sc_seq_vert ?>" type=text name="mar_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($mar_) ?>"
 size=11 alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['mar_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['mar_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['mar_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['mar_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_mar_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_mar_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['abr_']) && $this->nmgp_cmp_hidden['abr_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="abr_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($abr_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_abr__line" id="hidden_field_data_abr_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_abr_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_abr__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_abr_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["abr_"]) &&  $this->nmgp_cmp_readonly["abr_"] == "on") { 

 ?>
<input type="hidden" name="abr_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($abr_) . "\">" . $abr_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_abr_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-abr_<?php echo $sc_seq_vert ?> css_abr__line" style="<?php echo $sStyleReadLab_abr_; ?>"><?php echo $this->abr_; ?></span><span id="id_read_off_abr_<?php echo $sc_seq_vert ?>" class="css_read_off_abr_" style="white-space: nowrap;<?php echo $sStyleReadInp_abr_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_abr__obj" style="" id="id_sc_field_abr_<?php echo $sc_seq_vert ?>" type=text name="abr_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($abr_) ?>"
 size=12 alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['abr_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['abr_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['abr_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['abr_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_abr_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_abr_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['may_']) && $this->nmgp_cmp_hidden['may_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="may_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($may_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_may__line" id="hidden_field_data_may_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_may_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_may__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_may_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["may_"]) &&  $this->nmgp_cmp_readonly["may_"] == "on") { 

 ?>
<input type="hidden" name="may_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($may_) . "\">" . $may_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_may_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-may_<?php echo $sc_seq_vert ?> css_may__line" style="<?php echo $sStyleReadLab_may_; ?>"><?php echo $this->may_; ?></span><span id="id_read_off_may_<?php echo $sc_seq_vert ?>" class="css_read_off_may_" style="white-space: nowrap;<?php echo $sStyleReadInp_may_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_may__obj" style="" id="id_sc_field_may_<?php echo $sc_seq_vert ?>" type=text name="may_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($may_) ?>"
 size=12 alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['may_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['may_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['may_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['may_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_may_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_may_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['jun_']) && $this->nmgp_cmp_hidden['jun_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="jun_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($jun_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_jun__line" id="hidden_field_data_jun_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_jun_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_jun__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_jun_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["jun_"]) &&  $this->nmgp_cmp_readonly["jun_"] == "on") { 

 ?>
<input type="hidden" name="jun_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($jun_) . "\">" . $jun_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_jun_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-jun_<?php echo $sc_seq_vert ?> css_jun__line" style="<?php echo $sStyleReadLab_jun_; ?>"><?php echo $this->jun_; ?></span><span id="id_read_off_jun_<?php echo $sc_seq_vert ?>" class="css_read_off_jun_" style="white-space: nowrap;<?php echo $sStyleReadInp_jun_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_jun__obj" style="" id="id_sc_field_jun_<?php echo $sc_seq_vert ?>" type=text name="jun_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($jun_) ?>"
 size=12 alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['jun_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['jun_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['jun_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['jun_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_jun_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_jun_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['jul_']) && $this->nmgp_cmp_hidden['jul_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="jul_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($jul_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_jul__line" id="hidden_field_data_jul_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_jul_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_jul__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_jul_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["jul_"]) &&  $this->nmgp_cmp_readonly["jul_"] == "on") { 

 ?>
<input type="hidden" name="jul_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($jul_) . "\">" . $jul_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_jul_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-jul_<?php echo $sc_seq_vert ?> css_jul__line" style="<?php echo $sStyleReadLab_jul_; ?>"><?php echo $this->jul_; ?></span><span id="id_read_off_jul_<?php echo $sc_seq_vert ?>" class="css_read_off_jul_" style="white-space: nowrap;<?php echo $sStyleReadInp_jul_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_jul__obj" style="" id="id_sc_field_jul_<?php echo $sc_seq_vert ?>" type=text name="jul_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($jul_) ?>"
 size=12 alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['jul_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['jul_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['jul_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['jul_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_jul_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_jul_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['ago_']) && $this->nmgp_cmp_hidden['ago_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ago_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($ago_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_ago__line" id="hidden_field_data_ago_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_ago_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_ago__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_ago_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ago_"]) &&  $this->nmgp_cmp_readonly["ago_"] == "on") { 

 ?>
<input type="hidden" name="ago_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($ago_) . "\">" . $ago_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_ago_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-ago_<?php echo $sc_seq_vert ?> css_ago__line" style="<?php echo $sStyleReadLab_ago_; ?>"><?php echo $this->ago_; ?></span><span id="id_read_off_ago_<?php echo $sc_seq_vert ?>" class="css_read_off_ago_" style="white-space: nowrap;<?php echo $sStyleReadInp_ago_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_ago__obj" style="" id="id_sc_field_ago_<?php echo $sc_seq_vert ?>" type=text name="ago_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($ago_) ?>"
 size=12 alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['ago_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['ago_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['ago_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['ago_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ago_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ago_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['sep_']) && $this->nmgp_cmp_hidden['sep_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="sep_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($sep_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_sep__line" id="hidden_field_data_sep_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_sep_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_sep__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_sep_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["sep_"]) &&  $this->nmgp_cmp_readonly["sep_"] == "on") { 

 ?>
<input type="hidden" name="sep_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($sep_) . "\">" . $sep_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_sep_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-sep_<?php echo $sc_seq_vert ?> css_sep__line" style="<?php echo $sStyleReadLab_sep_; ?>"><?php echo $this->sep_; ?></span><span id="id_read_off_sep_<?php echo $sc_seq_vert ?>" class="css_read_off_sep_" style="white-space: nowrap;<?php echo $sStyleReadInp_sep_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_sep__obj" style="" id="id_sc_field_sep_<?php echo $sc_seq_vert ?>" type=text name="sep_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($sep_) ?>"
 size=12 alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['sep_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['sep_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['sep_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['sep_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_sep_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_sep_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['oct_']) && $this->nmgp_cmp_hidden['oct_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="oct_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($oct_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_oct__line" id="hidden_field_data_oct_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_oct_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_oct__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_oct_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["oct_"]) &&  $this->nmgp_cmp_readonly["oct_"] == "on") { 

 ?>
<input type="hidden" name="oct_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($oct_) . "\">" . $oct_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_oct_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-oct_<?php echo $sc_seq_vert ?> css_oct__line" style="<?php echo $sStyleReadLab_oct_; ?>"><?php echo $this->oct_; ?></span><span id="id_read_off_oct_<?php echo $sc_seq_vert ?>" class="css_read_off_oct_" style="white-space: nowrap;<?php echo $sStyleReadInp_oct_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_oct__obj" style="" id="id_sc_field_oct_<?php echo $sc_seq_vert ?>" type=text name="oct_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($oct_) ?>"
 size=12 alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['oct_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['oct_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['oct_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['oct_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_oct_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_oct_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['nov_']) && $this->nmgp_cmp_hidden['nov_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="nov_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($nov_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_nov__line" id="hidden_field_data_nov_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_nov_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_nov__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_nov_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["nov_"]) &&  $this->nmgp_cmp_readonly["nov_"] == "on") { 

 ?>
<input type="hidden" name="nov_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($nov_) . "\">" . $nov_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_nov_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-nov_<?php echo $sc_seq_vert ?> css_nov__line" style="<?php echo $sStyleReadLab_nov_; ?>"><?php echo $this->nov_; ?></span><span id="id_read_off_nov_<?php echo $sc_seq_vert ?>" class="css_read_off_nov_" style="white-space: nowrap;<?php echo $sStyleReadInp_nov_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_nov__obj" style="" id="id_sc_field_nov_<?php echo $sc_seq_vert ?>" type=text name="nov_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($nov_) ?>"
 size=12 alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['nov_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['nov_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['nov_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['nov_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_nov_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_nov_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['dic_']) && $this->nmgp_cmp_hidden['dic_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="dic_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($dic_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_dic__line" id="hidden_field_data_dic_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_dic_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_dic__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_dic_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["dic_"]) &&  $this->nmgp_cmp_readonly["dic_"] == "on") { 

 ?>
<input type="hidden" name="dic_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($dic_) . "\">" . $dic_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_dic_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-dic_<?php echo $sc_seq_vert ?> css_dic__line" style="<?php echo $sStyleReadLab_dic_; ?>"><?php echo $this->dic_; ?></span><span id="id_read_off_dic_<?php echo $sc_seq_vert ?>" class="css_read_off_dic_" style="white-space: nowrap;<?php echo $sStyleReadInp_dic_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_dic__obj" style="" id="id_sc_field_dic_<?php echo $sc_seq_vert ?>" type=text name="dic_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($dic_) ?>"
 size=12 alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['dic_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['dic_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['dic_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['dic_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_dic_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_dic_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





   </tr>
<?php   
        if (isset($sCheckRead_idmaestro_))
       {
           $this->nmgp_cmp_readonly['idmaestro_'] = $sCheckRead_idmaestro_;
       }
       if ('display: none;' == $sStyleHidden_idmaestro_)
       {
           $this->nmgp_cmp_hidden['idmaestro_'] = 'off';
       }
       if (isset($sCheckRead_ene_))
       {
           $this->nmgp_cmp_readonly['ene_'] = $sCheckRead_ene_;
       }
       if ('display: none;' == $sStyleHidden_ene_)
       {
           $this->nmgp_cmp_hidden['ene_'] = 'off';
       }
       if (isset($sCheckRead_feb_))
       {
           $this->nmgp_cmp_readonly['feb_'] = $sCheckRead_feb_;
       }
       if ('display: none;' == $sStyleHidden_feb_)
       {
           $this->nmgp_cmp_hidden['feb_'] = 'off';
       }
       if (isset($sCheckRead_mar_))
       {
           $this->nmgp_cmp_readonly['mar_'] = $sCheckRead_mar_;
       }
       if ('display: none;' == $sStyleHidden_mar_)
       {
           $this->nmgp_cmp_hidden['mar_'] = 'off';
       }
       if (isset($sCheckRead_abr_))
       {
           $this->nmgp_cmp_readonly['abr_'] = $sCheckRead_abr_;
       }
       if ('display: none;' == $sStyleHidden_abr_)
       {
           $this->nmgp_cmp_hidden['abr_'] = 'off';
       }
       if (isset($sCheckRead_may_))
       {
           $this->nmgp_cmp_readonly['may_'] = $sCheckRead_may_;
       }
       if ('display: none;' == $sStyleHidden_may_)
       {
           $this->nmgp_cmp_hidden['may_'] = 'off';
       }
       if (isset($sCheckRead_jun_))
       {
           $this->nmgp_cmp_readonly['jun_'] = $sCheckRead_jun_;
       }
       if ('display: none;' == $sStyleHidden_jun_)
       {
           $this->nmgp_cmp_hidden['jun_'] = 'off';
       }
       if (isset($sCheckRead_jul_))
       {
           $this->nmgp_cmp_readonly['jul_'] = $sCheckRead_jul_;
       }
       if ('display: none;' == $sStyleHidden_jul_)
       {
           $this->nmgp_cmp_hidden['jul_'] = 'off';
       }
       if (isset($sCheckRead_ago_))
       {
           $this->nmgp_cmp_readonly['ago_'] = $sCheckRead_ago_;
       }
       if ('display: none;' == $sStyleHidden_ago_)
       {
           $this->nmgp_cmp_hidden['ago_'] = 'off';
       }
       if (isset($sCheckRead_sep_))
       {
           $this->nmgp_cmp_readonly['sep_'] = $sCheckRead_sep_;
       }
       if ('display: none;' == $sStyleHidden_sep_)
       {
           $this->nmgp_cmp_hidden['sep_'] = 'off';
       }
       if (isset($sCheckRead_oct_))
       {
           $this->nmgp_cmp_readonly['oct_'] = $sCheckRead_oct_;
       }
       if ('display: none;' == $sStyleHidden_oct_)
       {
           $this->nmgp_cmp_hidden['oct_'] = 'off';
       }
       if (isset($sCheckRead_nov_))
       {
           $this->nmgp_cmp_readonly['nov_'] = $sCheckRead_nov_;
       }
       if ('display: none;' == $sStyleHidden_nov_)
       {
           $this->nmgp_cmp_hidden['nov_'] = 'off';
       }
       if (isset($sCheckRead_dic_))
       {
           $this->nmgp_cmp_readonly['dic_'] = $sCheckRead_dic_;
       }
       if ('display: none;' == $sStyleHidden_dic_)
       {
           $this->nmgp_cmp_hidden['dic_'] = 'off';
       }

   }
   if ($Line_Add) 
   { 
       $this->New_Line = ob_get_contents();
       ob_end_clean();
       $this->nmgp_opcao = $guarda_nmgp_opcao;
       $this->form_vert_form_indicador_vta_detalle = $guarda_form_vert_form_indicador_vta_detalle;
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
if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['run_modal']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['run_modal'])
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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("form_indicador_vta_detalle");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("form_indicador_vta_detalle");
 parent.scAjaxDetailHeight("form_indicador_vta_detalle", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("form_indicador_vta_detalle", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("form_indicador_vta_detalle", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['sc_modal'])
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
			do_ajax_form_indicador_vta_detalle_add_new_line(); return false;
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
	function scBtnFn_sys_format_cnl() {
		if ($("#sc_b_sai_t.sc-unique-btn-4").length && $("#sc_b_sai_t.sc-unique-btn-4").is(":visible")) {
			<?php echo $this->NM_cancel_insert_new ?> document.F5.submit();
			 return;
		}
	}
	function scBtnFn_sys_format_alt() {
		if ($("#sc_b_upd_t.sc-unique-btn-5").length && $("#sc_b_upd_t.sc-unique-btn-5").is(":visible")) {
			nm_atualiza ('alterar');
			 return;
		}
	}
	function scBtnFn_sys_format_exc() {
		if ($("#sc_b_del_t.sc-unique-btn-6").length && $("#sc_b_del_t.sc-unique-btn-6").is(":visible")) {
			nm_atualiza ('excluir');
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
		if ($("#sc_b_sai_t.sc-unique-btn-7").length && $("#sc_b_sai_t.sc-unique-btn-7").is(":visible")) {
			document.F5.action='<?php echo $nm_url_saida; ?>'; document.F5.submit();
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-8").length && $("#sc_b_sai_t.sc-unique-btn-8").is(":visible")) {
			document.F5.action='<?php echo $nm_url_saida; ?>'; document.F5.submit();
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-9").length && $("#sc_b_sai_t.sc-unique-btn-9").is(":visible")) {
			document.F6.action='<?php echo $nm_url_saida; ?>'; document.F6.submit(); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-10").length && $("#sc_b_sai_t.sc-unique-btn-10").is(":visible")) {
			document.F6.action='<?php echo $nm_url_saida; ?>'; document.F6.submit(); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-11").length && $("#sc_b_sai_t.sc-unique-btn-11").is(":visible")) {
			document.F6.action='<?php echo $nm_url_saida; ?>'; document.F6.submit(); return false;
			 return;
		}
	}
</script>
<?php
$_SESSION['sc_session'][$this->Ini->sc_page]['form_indicador_vta_detalle']['buttonStatus'] = $this->nmgp_botoes;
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
