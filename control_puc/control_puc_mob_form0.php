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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("Nueva cuenta"); } else { echo strip_tags("Nueva cuenta"); } ?></TITLE>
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
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>scInput.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.scInput.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.scInput2.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.fieldSelection.js"></SCRIPT>
 <?php
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>control_puc/control_puc_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("control_puc_mob_sajax_js.php");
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

 function mensaje(texto) {
  //alert(texto);
  $.alert({
  	title: 'Advertencia',
  	content: texto,
  	useBootstrap: false,
  	boxWidth: '30%',
  	autoClose: 'confirm|2500'
  });
 } // mensaje

 function nm_field_disabled(Fields, Opt) {
  opcao = "<?php if ($GLOBALS["erro_incl"] == 1) {echo "novo";} else {echo $this->nmgp_opcao;} ?>";
  if (opcao == "novo" && Opt == "U") {
      return;
  }
  if (opcao != "novo" && Opt == "I") {
      return;
  }
  Field = Fields.split(";");
  for (i=0; i < Field.length; i++)
  {
     F_temp = Field[i].split("=");
     F_name = F_temp[0];
     F_opc  = (F_temp[1] && ("disabled" == F_temp[1] || "true" == F_temp[1])) ? true : false;
     if (F_name == "auxiliar_actual")
     {
        $('input[name="auxiliar_actual"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="auxiliar_actual"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="auxiliar_actual"]').removeClass("scFormInputDisabled");
        }
     }
  }
 } // nm_field_disabled
<?php

include_once('control_puc_mob_jquery.php');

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

  scJQElementsAdd('');

  scJQGeneralAdd();

  sc_form_onload();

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
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['recarga'];
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
    $remove_border = '';
    $vertical_center = '';
?>
<body class="scFormPage" style="<?php echo $remove_margin . $str_iframe_body . $vertical_center; ?>">
<?php

if (isset($_SESSION['scriptcase']['control_puc']['error_buffer']) && '' != $_SESSION['scriptcase']['control_puc']['error_buffer'])
{
    echo $_SESSION['scriptcase']['control_puc']['error_buffer'];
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
 include_once("control_puc_mob_js0.php");
?>
<script type="text/javascript"> 
nmdg_enter_tab = true;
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
               action="control_puc_mob.php" 
               onsubmit="return false;" 
               target="_self">
<input type="hidden" name="nm_form_submit" value="1">
<input type="hidden" name="nmgp_idioma_novo" value="">
<input type="hidden" name="nmgp_schema_f" value="">
<input type="hidden" name="nmgp_url_saida" value="<?php echo $this->form_encode_input($nmgp_url_saida); ?>">
<input type="hidden" name="bok" value="OK">
<input type="hidden" name="nmgp_opcao" value="">
<input type="hidden" name="nmgp_ancora" value="">
<input type="hidden" name="nmgp_num_form" value="<?php  echo $this->form_encode_input($nmgp_num_form); ?>">
<input type="hidden" name="nmgp_parms" value="">
<input type="hidden" name="script_case_init" value="<?php  echo $this->form_encode_input($this->Ini->sc_page); ?>">
<input type="hidden" name="NM_cancel_return_new" value="<?php echo $this->NM_cancel_return_new ?>">
<input type="hidden" name="csrf_token" value="<?php echo $this->scCsrfGetToken() ?>" />
<input type="hidden" name="_sc_force_mobile" id="sc-id-mobile-control" value="" />
<?php
$_SESSION['scriptcase']['error_span_title']['control_puc_mob'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['control_puc_mob'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['dashboard_info']['maximized']))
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
        	<td id="lin1_col1" class="scFormHeaderFont"><span><?php if ($this->nmgp_opcao == "novo") { echo "Nueva cuenta"; } else { echo "Nueva cuenta"; } ?></span></td>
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
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
    $NM_btn = false;
?>
     </td> 
     <td nowrap align="center" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
        $sCondStyle = ($this->nmgp_botoes['ok'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bok", "scBtnFn_sys_format_ok()", "scBtnFn_sys_format_ok()", "sub_form_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-4", "", "");?>
 
<?php
        $NM_btn = true;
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
?>
       
<?php
           if (($nm_apl_dependente != 1) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['dashboard_info']['under_dashboard'])) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['nm_run_menu']) || $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['nm_run_menu'] != 1))) {
        $sCondStyle = ($this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "Bsair_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-5", "", "");?>
 
<?php
        $NM_btn = true;
    }
?>
       
<?php
           if (($nm_apl_dependente == 1) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = ($this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "Bsair_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-6", "", "");?>
 
<?php
        $NM_btn = true;
    }
?>
          </td></tr> 
   </table> 
   </td></tr></table> 
<?php
if (!$NM_btn && isset($NM_ult_sep))
{
    echo "    <script language=\"javascript\">";
    echo "      document.getElementById('" .  $NM_ult_sep . "').style.display='none';";
    echo "    </script>";
}
unset($NM_ult_sep);
?>
</td></tr> 
<tr><td>
<?php
       echo "<div id=\"sc-ui-empty-form\" class=\"scFormPageText\" style=\"padding: 10px; text-align: center; font-weight: bold" . ($this->nmgp_form_empty ? '' : '; display: none') . "\">";
       echo $this->Ini->Nm_lang['lang_errm_empt'];
       echo "</div>";
  if ($this->nmgp_form_empty)
  {
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['empty_filter'] = true;
       }
  }
?>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_0"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_0" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['c_complementaria']))
    {
        $this->nm_new_label['c_complementaria'] = "C. Complementaria";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $c_complementaria = $this->c_complementaria;
   $sStyleHidden_c_complementaria = '';
   if (isset($this->nmgp_cmp_hidden['c_complementaria']) && $this->nmgp_cmp_hidden['c_complementaria'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['c_complementaria']);
       $sStyleHidden_c_complementaria = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_c_complementaria = 'display: none;';
   $sStyleReadInp_c_complementaria = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['c_complementaria']) && $this->nmgp_cmp_readonly['c_complementaria'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['c_complementaria']);
       $sStyleReadLab_c_complementaria = '';
       $sStyleReadInp_c_complementaria = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['c_complementaria']) && $this->nmgp_cmp_hidden['c_complementaria'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="c_complementaria" value="<?php echo $this->form_encode_input($c_complementaria) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_c_complementaria_line" id="hidden_field_data_c_complementaria" style="<?php echo $sStyleHidden_c_complementaria; ?>"> <span class="scFormLabelOddFormat css_c_complementaria_label" style=""><span id="id_label_c_complementaria"><?php echo $this->nm_new_label['c_complementaria']; ?></span></span><br><input type="hidden" name="c_complementaria" value="<?php echo $this->form_encode_input($c_complementaria); ?>"><span id="id_ajax_label_c_complementaria"><?php echo nl2br($c_complementaria); ?></span>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['numero_subcuenta']))
    {
        $this->nm_new_label['numero_subcuenta'] = "Numero subcuenta";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $numero_subcuenta = $this->numero_subcuenta;
   $sStyleHidden_numero_subcuenta = '';
   if (isset($this->nmgp_cmp_hidden['numero_subcuenta']) && $this->nmgp_cmp_hidden['numero_subcuenta'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['numero_subcuenta']);
       $sStyleHidden_numero_subcuenta = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_numero_subcuenta = 'display: none;';
   $sStyleReadInp_numero_subcuenta = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['numero_subcuenta']) && $this->nmgp_cmp_readonly['numero_subcuenta'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['numero_subcuenta']);
       $sStyleReadLab_numero_subcuenta = '';
       $sStyleReadInp_numero_subcuenta = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['numero_subcuenta']) && $this->nmgp_cmp_hidden['numero_subcuenta'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="numero_subcuenta" value="<?php echo $this->form_encode_input($numero_subcuenta) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_numero_subcuenta_line" id="hidden_field_data_numero_subcuenta" style="<?php echo $sStyleHidden_numero_subcuenta; ?>"> <span class="scFormLabelOddFormat css_numero_subcuenta_label" style=""><span id="id_label_numero_subcuenta"><?php echo $this->nm_new_label['numero_subcuenta']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['php_cmp_required']['numero_subcuenta']) || $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['php_cmp_required']['numero_subcuenta'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["numero_subcuenta"]) &&  $this->nmgp_cmp_readonly["numero_subcuenta"] == "on") { 

 ?>
<input type="hidden" name="numero_subcuenta" value="<?php echo $this->form_encode_input($numero_subcuenta) . "\">" . $numero_subcuenta . ""; ?>
<?php } else { ?>
<span id="id_read_on_numero_subcuenta" class="sc-ui-readonly-numero_subcuenta css_numero_subcuenta_line" style="<?php echo $sStyleReadLab_numero_subcuenta; ?>"><?php echo $this->form_format_readonly("numero_subcuenta", $this->form_encode_input($this->numero_subcuenta)); ?></span><span id="id_read_off_numero_subcuenta" class="css_read_off_numero_subcuenta<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_numero_subcuenta; ?>">
 <input class="sc-js-input scFormObjectOdd css_numero_subcuenta_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_numero_subcuenta" type=text name="numero_subcuenta" value="<?php echo $this->form_encode_input($numero_subcuenta) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> maxlength=6 alt="{datatype: 'text', maxLength: 6, allowedChars: '<?php echo $this->allowedCharsCharset("0123456789") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['auxiliar_actual']))
    {
        $this->nm_new_label['auxiliar_actual'] = "Ultimo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $auxiliar_actual = $this->auxiliar_actual;
   $sStyleHidden_auxiliar_actual = '';
   if (isset($this->nmgp_cmp_hidden['auxiliar_actual']) && $this->nmgp_cmp_hidden['auxiliar_actual'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['auxiliar_actual']);
       $sStyleHidden_auxiliar_actual = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_auxiliar_actual = 'display: none;';
   $sStyleReadInp_auxiliar_actual = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['auxiliar_actual']) && $this->nmgp_cmp_readonly['auxiliar_actual'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['auxiliar_actual']);
       $sStyleReadLab_auxiliar_actual = '';
       $sStyleReadInp_auxiliar_actual = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['auxiliar_actual']) && $this->nmgp_cmp_hidden['auxiliar_actual'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="auxiliar_actual" value="<?php echo $this->form_encode_input($auxiliar_actual) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_auxiliar_actual_line" id="hidden_field_data_auxiliar_actual" style="<?php echo $sStyleHidden_auxiliar_actual; ?>"> <span class="scFormLabelOddFormat css_auxiliar_actual_label" style=""><span id="id_label_auxiliar_actual"><?php echo $this->nm_new_label['auxiliar_actual']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["auxiliar_actual"]) &&  $this->nmgp_cmp_readonly["auxiliar_actual"] == "on") { 

 ?>
<input type="hidden" name="auxiliar_actual" value="<?php echo $this->form_encode_input($auxiliar_actual) . "\">" . $auxiliar_actual . ""; ?>
<?php } else { ?>
<span id="id_read_on_auxiliar_actual" class="sc-ui-readonly-auxiliar_actual css_auxiliar_actual_line" style="<?php echo $sStyleReadLab_auxiliar_actual; ?>"><?php echo $this->form_format_readonly("auxiliar_actual", $this->form_encode_input($this->auxiliar_actual)); ?></span><span id="id_read_off_auxiliar_actual" class="css_read_off_auxiliar_actual<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_auxiliar_actual; ?>">
 <input class="sc-js-input scFormObjectOdd css_auxiliar_actual_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_auxiliar_actual" type=text name="auxiliar_actual" value="<?php echo $this->form_encode_input($auxiliar_actual) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['numero_nuevo']))
    {
        $this->nm_new_label['numero_nuevo'] = "Nuevo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $numero_nuevo = $this->numero_nuevo;
   $sStyleHidden_numero_nuevo = '';
   if (isset($this->nmgp_cmp_hidden['numero_nuevo']) && $this->nmgp_cmp_hidden['numero_nuevo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['numero_nuevo']);
       $sStyleHidden_numero_nuevo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_numero_nuevo = 'display: none;';
   $sStyleReadInp_numero_nuevo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['numero_nuevo']) && $this->nmgp_cmp_readonly['numero_nuevo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['numero_nuevo']);
       $sStyleReadLab_numero_nuevo = '';
       $sStyleReadInp_numero_nuevo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['numero_nuevo']) && $this->nmgp_cmp_hidden['numero_nuevo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="numero_nuevo" value="<?php echo $this->form_encode_input($numero_nuevo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_numero_nuevo_line" id="hidden_field_data_numero_nuevo" style="<?php echo $sStyleHidden_numero_nuevo; ?>"> <span class="scFormLabelOddFormat css_numero_nuevo_label" style=""><span id="id_label_numero_nuevo"><?php echo $this->nm_new_label['numero_nuevo']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['php_cmp_required']['numero_nuevo']) || $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['php_cmp_required']['numero_nuevo'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["numero_nuevo"]) &&  $this->nmgp_cmp_readonly["numero_nuevo"] == "on") { 

 ?>
<input type="hidden" name="numero_nuevo" value="<?php echo $this->form_encode_input($numero_nuevo) . "\">" . $numero_nuevo . ""; ?>
<?php } else { ?>
<span id="id_read_on_numero_nuevo" class="sc-ui-readonly-numero_nuevo css_numero_nuevo_line" style="<?php echo $sStyleReadLab_numero_nuevo; ?>"><?php echo $this->form_format_readonly("numero_nuevo", $this->form_encode_input($this->numero_nuevo)); ?></span><span id="id_read_off_numero_nuevo" class="css_read_off_numero_nuevo<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_numero_nuevo; ?>">
 <input class="sc-js-input scFormObjectOdd css_numero_nuevo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_numero_nuevo" type=text name="numero_nuevo" value="<?php echo $this->form_encode_input($numero_nuevo) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=3"; } ?> maxlength=3 alt="{datatype: 'text', maxLength: 3, allowedChars: '<?php echo $this->allowedCharsCharset("0123456789") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['puc_naturaleza']))
    {
        $this->nm_new_label['puc_naturaleza'] = "Naturaleza";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $puc_naturaleza = $this->puc_naturaleza;
   $sStyleHidden_puc_naturaleza = '';
   if (isset($this->nmgp_cmp_hidden['puc_naturaleza']) && $this->nmgp_cmp_hidden['puc_naturaleza'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['puc_naturaleza']);
       $sStyleHidden_puc_naturaleza = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_puc_naturaleza = 'display: none;';
   $sStyleReadInp_puc_naturaleza = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['puc_naturaleza']) && $this->nmgp_cmp_readonly['puc_naturaleza'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['puc_naturaleza']);
       $sStyleReadLab_puc_naturaleza = '';
       $sStyleReadInp_puc_naturaleza = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['puc_naturaleza']) && $this->nmgp_cmp_hidden['puc_naturaleza'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="puc_naturaleza" value="<?php echo $this->form_encode_input($puc_naturaleza) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_puc_naturaleza_line" id="hidden_field_data_puc_naturaleza" style="<?php echo $sStyleHidden_puc_naturaleza; ?>"> <span class="scFormLabelOddFormat css_puc_naturaleza_label" style=""><span id="id_label_puc_naturaleza"><?php echo $this->nm_new_label['puc_naturaleza']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['php_cmp_required']['puc_naturaleza']) || $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['php_cmp_required']['puc_naturaleza'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["puc_naturaleza"]) &&  $this->nmgp_cmp_readonly["puc_naturaleza"] == "on") { 

 if ("1" == $this->puc_naturaleza) { $puc_naturaleza_look = "DEBITO";} 
 if ("2" == $this->puc_naturaleza) { $puc_naturaleza_look = "CREDITO";} 
?>
<input type="hidden" name="puc_naturaleza" value="<?php echo $this->form_encode_input($puc_naturaleza) . "\">" . $puc_naturaleza_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->puc_naturaleza) { $puc_naturaleza_look = "DEBITO";} 
 if ("2" == $this->puc_naturaleza) { $puc_naturaleza_look = "CREDITO";} 
?>
<span id="id_read_on_puc_naturaleza"  class="css_puc_naturaleza_line" style="<?php echo $sStyleReadLab_puc_naturaleza; ?>"><?php echo $this->form_format_readonly("puc_naturaleza", $this->form_encode_input($puc_naturaleza_look)); ?></span><span id="id_read_off_puc_naturaleza" class="css_read_off_puc_naturaleza css_puc_naturaleza_line" style="<?php echo $sStyleReadInp_puc_naturaleza; ?>"><div id="idAjaxRadio_puc_naturaleza" style="display: inline-block"  class="css_puc_naturaleza_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_puc_naturaleza_line"><?php $tempOptionId = "id-opt-puc_naturaleza" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-puc_naturaleza sc-ui-radio-puc_naturaleza sc-js-input" type=radio name="puc_naturaleza" value="1"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['Lookup_puc_naturaleza'][] = '1'; ?>
<?php  if ("1" == $this->puc_naturaleza)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">DEBITO</label></TD>
  <TD class="scFormDataFontOdd css_puc_naturaleza_line"><?php $tempOptionId = "id-opt-puc_naturaleza" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-puc_naturaleza sc-ui-radio-puc_naturaleza sc-js-input" type=radio name="puc_naturaleza" value="2"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['Lookup_puc_naturaleza'][] = '2'; ?>
<?php  if ("2" == $this->puc_naturaleza)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">CREDITO</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_puc_naturaleza_dumb = ('' == $sStyleHidden_puc_naturaleza) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_puc_naturaleza_dumb" style="<?php echo $sStyleHidden_puc_naturaleza_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_1"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_1"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_1" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['puc_descripcion']))
    {
        $this->nm_new_label['puc_descripcion'] = "Descripción";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $puc_descripcion = $this->puc_descripcion;
   $sStyleHidden_puc_descripcion = '';
   if (isset($this->nmgp_cmp_hidden['puc_descripcion']) && $this->nmgp_cmp_hidden['puc_descripcion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['puc_descripcion']);
       $sStyleHidden_puc_descripcion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_puc_descripcion = 'display: none;';
   $sStyleReadInp_puc_descripcion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['puc_descripcion']) && $this->nmgp_cmp_readonly['puc_descripcion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['puc_descripcion']);
       $sStyleReadLab_puc_descripcion = '';
       $sStyleReadInp_puc_descripcion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['puc_descripcion']) && $this->nmgp_cmp_hidden['puc_descripcion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="puc_descripcion" value="<?php echo $this->form_encode_input($puc_descripcion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_puc_descripcion_line" id="hidden_field_data_puc_descripcion" style="<?php echo $sStyleHidden_puc_descripcion; ?>"> <span class="scFormLabelOddFormat css_puc_descripcion_label" style=""><span id="id_label_puc_descripcion"><?php echo $this->nm_new_label['puc_descripcion']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['php_cmp_required']['puc_descripcion']) || $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['php_cmp_required']['puc_descripcion'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["puc_descripcion"]) &&  $this->nmgp_cmp_readonly["puc_descripcion"] == "on") { 

 ?>
<input type="hidden" name="puc_descripcion" value="<?php echo $this->form_encode_input($puc_descripcion) . "\">" . $puc_descripcion . ""; ?>
<?php } else { ?>
<span id="id_read_on_puc_descripcion" class="sc-ui-readonly-puc_descripcion css_puc_descripcion_line" style="<?php echo $sStyleReadLab_puc_descripcion; ?>"><?php echo $this->form_format_readonly("puc_descripcion", $this->form_encode_input($this->puc_descripcion)); ?></span><span id="id_read_off_puc_descripcion" class="css_read_off_puc_descripcion<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_puc_descripcion; ?>">
 <input class="sc-js-input scFormObjectOdd css_puc_descripcion_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_puc_descripcion" type=text name="puc_descripcion" value="<?php echo $this->form_encode_input($puc_descripcion) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> maxlength=255 alt="{datatype: 'text', maxLength: 255, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: 'upper', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['estado_result']))
    {
        $this->nm_new_label['estado_result'] = "Presentar en estado de resultado";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $estado_result = $this->estado_result;
   $sStyleHidden_estado_result = '';
   if (isset($this->nmgp_cmp_hidden['estado_result']) && $this->nmgp_cmp_hidden['estado_result'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['estado_result']);
       $sStyleHidden_estado_result = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_estado_result = 'display: none;';
   $sStyleReadInp_estado_result = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['estado_result']) && $this->nmgp_cmp_readonly['estado_result'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['estado_result']);
       $sStyleReadLab_estado_result = '';
       $sStyleReadInp_estado_result = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['estado_result']) && $this->nmgp_cmp_hidden['estado_result'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="estado_result" value="<?php echo $this->form_encode_input($estado_result) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_estado_result_line" id="hidden_field_data_estado_result" style="<?php echo $sStyleHidden_estado_result; ?>"> <span class="scFormLabelOddFormat css_estado_result_label" style=""><span id="id_label_estado_result"><?php echo $this->nm_new_label['estado_result']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['php_cmp_required']['estado_result']) || $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['php_cmp_required']['estado_result'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["estado_result"]) &&  $this->nmgp_cmp_readonly["estado_result"] == "on") { 

 if ("1" == $this->estado_result) { $estado_result_look = "SI";} 
 if ("0" == $this->estado_result) { $estado_result_look = "NO";} 
?>
<input type="hidden" name="estado_result" value="<?php echo $this->form_encode_input($estado_result) . "\">" . $estado_result_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->estado_result) { $estado_result_look = "SI";} 
 if ("0" == $this->estado_result) { $estado_result_look = "NO";} 
?>
<span id="id_read_on_estado_result"  class="css_estado_result_line" style="<?php echo $sStyleReadLab_estado_result; ?>"><?php echo $this->form_format_readonly("estado_result", $this->form_encode_input($estado_result_look)); ?></span><span id="id_read_off_estado_result" class="css_read_off_estado_result css_estado_result_line" style="<?php echo $sStyleReadInp_estado_result; ?>"><div id="idAjaxRadio_estado_result" style="display: inline-block"  class="css_estado_result_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_estado_result_line"><?php $tempOptionId = "id-opt-estado_result" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-estado_result sc-ui-radio-estado_result sc-js-input" type=radio name="estado_result" value="1"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['Lookup_estado_result'][] = '1'; ?>
<?php  if ("1" == $this->estado_result)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">SI</label></TD>
  <TD class="scFormDataFontOdd css_estado_result_line"><?php $tempOptionId = "id-opt-estado_result" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-estado_result sc-ui-radio-estado_result sc-js-input" type=radio name="estado_result" value="0"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['Lookup_estado_result'][] = '0'; ?>
<?php  if ("0" == $this->estado_result)  { echo " checked" ;} ?><?php  if (empty($this->estado_result)) { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">NO</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['relleno']))
    {
        $this->nm_new_label['relleno'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $relleno = $this->relleno;
   $sStyleHidden_relleno = '';
   if (isset($this->nmgp_cmp_hidden['relleno']) && $this->nmgp_cmp_hidden['relleno'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['relleno']);
       $sStyleHidden_relleno = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_relleno = 'display: none;';
   $sStyleReadInp_relleno = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['relleno']) && $this->nmgp_cmp_readonly['relleno'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['relleno']);
       $sStyleReadLab_relleno = '';
       $sStyleReadInp_relleno = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['relleno']) && $this->nmgp_cmp_hidden['relleno'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="relleno" value="<?php echo $this->form_encode_input($relleno) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_relleno_line" id="hidden_field_data_relleno" style="<?php echo $sStyleHidden_relleno; ?>"> <span class="scFormLabelOddFormat css_relleno_label" style=""><span id="id_label_relleno"><?php echo $this->nm_new_label['relleno']; ?></span></span><br><input type="hidden" name="relleno" value="<?php echo $this->form_encode_input($relleno); ?>"><span id="id_ajax_label_relleno"><?php echo nl2br($relleno); ?></span>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ica']))
    {
        $this->nm_new_label['ica'] = "Aplica para pago de ICA ?";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ica = $this->ica;
   $sStyleHidden_ica = '';
   if (isset($this->nmgp_cmp_hidden['ica']) && $this->nmgp_cmp_hidden['ica'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ica']);
       $sStyleHidden_ica = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ica = 'display: none;';
   $sStyleReadInp_ica = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ica']) && $this->nmgp_cmp_readonly['ica'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ica']);
       $sStyleReadLab_ica = '';
       $sStyleReadInp_ica = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ica']) && $this->nmgp_cmp_hidden['ica'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ica" value="<?php echo $this->form_encode_input($ica) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ica_line" id="hidden_field_data_ica" style="<?php echo $sStyleHidden_ica; ?>"> <span class="scFormLabelOddFormat css_ica_label" style=""><span id="id_label_ica"><?php echo $this->nm_new_label['ica']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['php_cmp_required']['ica']) || $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['php_cmp_required']['ica'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ica"]) &&  $this->nmgp_cmp_readonly["ica"] == "on") { 

 if ("1" == $this->ica) { $ica_look = "SI";} 
 if ("0" == $this->ica) { $ica_look = "NO";} 
?>
<input type="hidden" name="ica" value="<?php echo $this->form_encode_input($ica) . "\">" . $ica_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->ica) { $ica_look = "SI";} 
 if ("0" == $this->ica) { $ica_look = "NO";} 
?>
<span id="id_read_on_ica"  class="css_ica_line" style="<?php echo $sStyleReadLab_ica; ?>"><?php echo $this->form_format_readonly("ica", $this->form_encode_input($ica_look)); ?></span><span id="id_read_off_ica" class="css_read_off_ica css_ica_line" style="<?php echo $sStyleReadInp_ica; ?>"><div id="idAjaxRadio_ica" style="display: inline-block"  class="css_ica_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_ica_line"><?php $tempOptionId = "id-opt-ica" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-ica sc-ui-radio-ica sc-js-input" type=radio name="ica" value="1"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['Lookup_ica'][] = '1'; ?>
<?php  if ("1" == $this->ica)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">SI</label></TD>
  <TD class="scFormDataFontOdd css_ica_line"><?php $tempOptionId = "id-opt-ica" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-ica sc-ui-radio-ica sc-js-input" type=radio name="ica" value="0"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['Lookup_ica'][] = '0'; ?>
<?php  if ("0" == $this->ica)  { echo " checked" ;} ?><?php  if (empty($this->ica)) { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">NO</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_ica_dumb = ('' == $sStyleHidden_ica) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_ica_dumb" style="<?php echo $sStyleHidden_ica_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_2"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_2"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_2" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['puc_clase']))
    {
        $this->nm_new_label['puc_clase'] = "Clase";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $puc_clase = $this->puc_clase;
   $sStyleHidden_puc_clase = '';
   if (isset($this->nmgp_cmp_hidden['puc_clase']) && $this->nmgp_cmp_hidden['puc_clase'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['puc_clase']);
       $sStyleHidden_puc_clase = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_puc_clase = 'display: none;';
   $sStyleReadInp_puc_clase = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['puc_clase']) && $this->nmgp_cmp_readonly['puc_clase'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['puc_clase']);
       $sStyleReadLab_puc_clase = '';
       $sStyleReadInp_puc_clase = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['puc_clase']) && $this->nmgp_cmp_hidden['puc_clase'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="puc_clase" value="<?php echo $this->form_encode_input($puc_clase) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_puc_clase_line" id="hidden_field_data_puc_clase" style="<?php echo $sStyleHidden_puc_clase; ?>"> <span class="scFormLabelOddFormat css_puc_clase_label" style=""><span id="id_label_puc_clase"><?php echo $this->nm_new_label['puc_clase']; ?></span></span><br><span id="id_ajax_label_puc_clase"><?php echo $puc_clase?></span>
<input type="hidden" name="puc_clase" value="<?php echo $this->form_encode_input($puc_clase); ?>">
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['puc_clase_existe']))
    {
        $this->nm_new_label['puc_clase_existe'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $puc_clase_existe = $this->puc_clase_existe;
   $sStyleHidden_puc_clase_existe = '';
   if (isset($this->nmgp_cmp_hidden['puc_clase_existe']) && $this->nmgp_cmp_hidden['puc_clase_existe'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['puc_clase_existe']);
       $sStyleHidden_puc_clase_existe = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_puc_clase_existe = 'display: none;';
   $sStyleReadInp_puc_clase_existe = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['puc_clase_existe']) && $this->nmgp_cmp_readonly['puc_clase_existe'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['puc_clase_existe']);
       $sStyleReadLab_puc_clase_existe = '';
       $sStyleReadInp_puc_clase_existe = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['puc_clase_existe']) && $this->nmgp_cmp_hidden['puc_clase_existe'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="puc_clase_existe" value="<?php echo $this->form_encode_input($puc_clase_existe) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_puc_clase_existe_line" id="hidden_field_data_puc_clase_existe" style="<?php echo $sStyleHidden_puc_clase_existe; ?>"> <span class="scFormLabelOddFormat css_puc_clase_existe_label" style=""><span id="id_label_puc_clase_existe"><?php echo $this->nm_new_label['puc_clase_existe']; ?></span></span><br><span id="id_ajax_label_puc_clase_existe"><?php echo $puc_clase_existe?></span>
<input type="hidden" name="puc_clase_existe" value="<?php echo $this->form_encode_input($puc_clase_existe); ?>">
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['puc_clase_numero']))
    {
        $this->nm_new_label['puc_clase_numero'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $puc_clase_numero = $this->puc_clase_numero;
   $sStyleHidden_puc_clase_numero = '';
   if (isset($this->nmgp_cmp_hidden['puc_clase_numero']) && $this->nmgp_cmp_hidden['puc_clase_numero'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['puc_clase_numero']);
       $sStyleHidden_puc_clase_numero = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_puc_clase_numero = 'display: none;';
   $sStyleReadInp_puc_clase_numero = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['puc_clase_numero']) && $this->nmgp_cmp_readonly['puc_clase_numero'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['puc_clase_numero']);
       $sStyleReadLab_puc_clase_numero = '';
       $sStyleReadInp_puc_clase_numero = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['puc_clase_numero']) && $this->nmgp_cmp_hidden['puc_clase_numero'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="puc_clase_numero" value="<?php echo $this->form_encode_input($puc_clase_numero) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_puc_clase_numero_line" id="hidden_field_data_puc_clase_numero" style="<?php echo $sStyleHidden_puc_clase_numero; ?>"> <span class="scFormLabelOddFormat css_puc_clase_numero_label" style=""><span id="id_label_puc_clase_numero"><?php echo $this->nm_new_label['puc_clase_numero']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['php_cmp_required']['puc_clase_numero']) || $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['php_cmp_required']['puc_clase_numero'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["puc_clase_numero"]) &&  $this->nmgp_cmp_readonly["puc_clase_numero"] == "on") { 

 ?>
<input type="hidden" name="puc_clase_numero" value="<?php echo $this->form_encode_input($puc_clase_numero) . "\">" . $puc_clase_numero . ""; ?>
<?php } else { ?>
<span id="id_read_on_puc_clase_numero" class="sc-ui-readonly-puc_clase_numero css_puc_clase_numero_line" style="<?php echo $sStyleReadLab_puc_clase_numero; ?>"><?php echo $this->form_format_readonly("puc_clase_numero", $this->form_encode_input($this->puc_clase_numero)); ?></span><span id="id_read_off_puc_clase_numero" class="css_read_off_puc_clase_numero<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_puc_clase_numero; ?>">
 <input class="sc-js-input scFormObjectOdd css_puc_clase_numero_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_puc_clase_numero" type=text name="puc_clase_numero" value="<?php echo $this->form_encode_input($puc_clase_numero) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=35"; } ?> maxlength=255 alt="{datatype: 'text', maxLength: 255, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: 'upper', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['puc_nat_clase']))
    {
        $this->nm_new_label['puc_nat_clase'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $puc_nat_clase = $this->puc_nat_clase;
   $sStyleHidden_puc_nat_clase = '';
   if (isset($this->nmgp_cmp_hidden['puc_nat_clase']) && $this->nmgp_cmp_hidden['puc_nat_clase'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['puc_nat_clase']);
       $sStyleHidden_puc_nat_clase = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_puc_nat_clase = 'display: none;';
   $sStyleReadInp_puc_nat_clase = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['puc_nat_clase']) && $this->nmgp_cmp_readonly['puc_nat_clase'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['puc_nat_clase']);
       $sStyleReadLab_puc_nat_clase = '';
       $sStyleReadInp_puc_nat_clase = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['puc_nat_clase']) && $this->nmgp_cmp_hidden['puc_nat_clase'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="puc_nat_clase" value="<?php echo $this->form_encode_input($puc_nat_clase) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_puc_nat_clase_line" id="hidden_field_data_puc_nat_clase" style="<?php echo $sStyleHidden_puc_nat_clase; ?>"> <span class="scFormLabelOddFormat css_puc_nat_clase_label" style=""><span id="id_label_puc_nat_clase"><?php echo $this->nm_new_label['puc_nat_clase']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['php_cmp_required']['puc_nat_clase']) || $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['php_cmp_required']['puc_nat_clase'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["puc_nat_clase"]) &&  $this->nmgp_cmp_readonly["puc_nat_clase"] == "on") { 

 if ("1" == $this->puc_nat_clase) { $puc_nat_clase_look = "DEBITO";} 
 if ("2" == $this->puc_nat_clase) { $puc_nat_clase_look = "CREDITO";} 
?>
<input type="hidden" name="puc_nat_clase" value="<?php echo $this->form_encode_input($puc_nat_clase) . "\">" . $puc_nat_clase_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->puc_nat_clase) { $puc_nat_clase_look = "DEBITO";} 
 if ("2" == $this->puc_nat_clase) { $puc_nat_clase_look = "CREDITO";} 
?>
<span id="id_read_on_puc_nat_clase"  class="css_puc_nat_clase_line" style="<?php echo $sStyleReadLab_puc_nat_clase; ?>"><?php echo $this->form_format_readonly("puc_nat_clase", $this->form_encode_input($puc_nat_clase_look)); ?></span><span id="id_read_off_puc_nat_clase" class="css_read_off_puc_nat_clase css_puc_nat_clase_line" style="<?php echo $sStyleReadInp_puc_nat_clase; ?>"><div id="idAjaxRadio_puc_nat_clase" style="display: inline-block"  class="css_puc_nat_clase_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_puc_nat_clase_line"><?php $tempOptionId = "id-opt-puc_nat_clase" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-puc_nat_clase sc-ui-radio-puc_nat_clase sc-js-input" type=radio name="puc_nat_clase" value="1"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['Lookup_puc_nat_clase'][] = '1'; ?>
<?php  if ("1" == $this->puc_nat_clase)  { echo " checked" ;} ?>  onClick="do_ajax_control_puc_mob_event_puc_nat_clase_onclick();" ><label for="<?php echo $tempOptionId ?>">DEBITO</label></TD>
  <TD class="scFormDataFontOdd css_puc_nat_clase_line"><?php $tempOptionId = "id-opt-puc_nat_clase" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-puc_nat_clase sc-ui-radio-puc_nat_clase sc-js-input" type=radio name="puc_nat_clase" value="2"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['Lookup_puc_nat_clase'][] = '2'; ?>
<?php  if ("2" == $this->puc_nat_clase)  { echo " checked" ;} ?>  onClick="do_ajax_control_puc_mob_event_puc_nat_clase_onclick();" ><label for="<?php echo $tempOptionId ?>">CREDITO</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['puc_grupo']))
    {
        $this->nm_new_label['puc_grupo'] = "Grupo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $puc_grupo = $this->puc_grupo;
   $sStyleHidden_puc_grupo = '';
   if (isset($this->nmgp_cmp_hidden['puc_grupo']) && $this->nmgp_cmp_hidden['puc_grupo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['puc_grupo']);
       $sStyleHidden_puc_grupo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_puc_grupo = 'display: none;';
   $sStyleReadInp_puc_grupo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['puc_grupo']) && $this->nmgp_cmp_readonly['puc_grupo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['puc_grupo']);
       $sStyleReadLab_puc_grupo = '';
       $sStyleReadInp_puc_grupo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['puc_grupo']) && $this->nmgp_cmp_hidden['puc_grupo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="puc_grupo" value="<?php echo $this->form_encode_input($puc_grupo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_puc_grupo_line" id="hidden_field_data_puc_grupo" style="<?php echo $sStyleHidden_puc_grupo; ?>"> <span class="scFormLabelOddFormat css_puc_grupo_label" style=""><span id="id_label_puc_grupo"><?php echo $this->nm_new_label['puc_grupo']; ?></span></span><br><span id="id_ajax_label_puc_grupo"><?php echo $puc_grupo?></span>
<input type="hidden" name="puc_grupo" value="<?php echo $this->form_encode_input($puc_grupo); ?>">
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['puc_grupo_existe']))
    {
        $this->nm_new_label['puc_grupo_existe'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $puc_grupo_existe = $this->puc_grupo_existe;
   $sStyleHidden_puc_grupo_existe = '';
   if (isset($this->nmgp_cmp_hidden['puc_grupo_existe']) && $this->nmgp_cmp_hidden['puc_grupo_existe'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['puc_grupo_existe']);
       $sStyleHidden_puc_grupo_existe = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_puc_grupo_existe = 'display: none;';
   $sStyleReadInp_puc_grupo_existe = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['puc_grupo_existe']) && $this->nmgp_cmp_readonly['puc_grupo_existe'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['puc_grupo_existe']);
       $sStyleReadLab_puc_grupo_existe = '';
       $sStyleReadInp_puc_grupo_existe = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['puc_grupo_existe']) && $this->nmgp_cmp_hidden['puc_grupo_existe'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="puc_grupo_existe" value="<?php echo $this->form_encode_input($puc_grupo_existe) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_puc_grupo_existe_line" id="hidden_field_data_puc_grupo_existe" style="<?php echo $sStyleHidden_puc_grupo_existe; ?>"> <span class="scFormLabelOddFormat css_puc_grupo_existe_label" style=""><span id="id_label_puc_grupo_existe"><?php echo $this->nm_new_label['puc_grupo_existe']; ?></span></span><br><span id="id_ajax_label_puc_grupo_existe"><?php echo $puc_grupo_existe?></span>
<input type="hidden" name="puc_grupo_existe" value="<?php echo $this->form_encode_input($puc_grupo_existe); ?>">
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['puc_grupo_numero']))
    {
        $this->nm_new_label['puc_grupo_numero'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $puc_grupo_numero = $this->puc_grupo_numero;
   $sStyleHidden_puc_grupo_numero = '';
   if (isset($this->nmgp_cmp_hidden['puc_grupo_numero']) && $this->nmgp_cmp_hidden['puc_grupo_numero'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['puc_grupo_numero']);
       $sStyleHidden_puc_grupo_numero = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_puc_grupo_numero = 'display: none;';
   $sStyleReadInp_puc_grupo_numero = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['puc_grupo_numero']) && $this->nmgp_cmp_readonly['puc_grupo_numero'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['puc_grupo_numero']);
       $sStyleReadLab_puc_grupo_numero = '';
       $sStyleReadInp_puc_grupo_numero = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['puc_grupo_numero']) && $this->nmgp_cmp_hidden['puc_grupo_numero'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="puc_grupo_numero" value="<?php echo $this->form_encode_input($puc_grupo_numero) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_puc_grupo_numero_line" id="hidden_field_data_puc_grupo_numero" style="<?php echo $sStyleHidden_puc_grupo_numero; ?>"> <span class="scFormLabelOddFormat css_puc_grupo_numero_label" style=""><span id="id_label_puc_grupo_numero"><?php echo $this->nm_new_label['puc_grupo_numero']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['php_cmp_required']['puc_grupo_numero']) || $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['php_cmp_required']['puc_grupo_numero'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["puc_grupo_numero"]) &&  $this->nmgp_cmp_readonly["puc_grupo_numero"] == "on") { 

 ?>
<input type="hidden" name="puc_grupo_numero" value="<?php echo $this->form_encode_input($puc_grupo_numero) . "\">" . $puc_grupo_numero . ""; ?>
<?php } else { ?>
<span id="id_read_on_puc_grupo_numero" class="sc-ui-readonly-puc_grupo_numero css_puc_grupo_numero_line" style="<?php echo $sStyleReadLab_puc_grupo_numero; ?>"><?php echo $this->form_format_readonly("puc_grupo_numero", $this->form_encode_input($this->puc_grupo_numero)); ?></span><span id="id_read_off_puc_grupo_numero" class="css_read_off_puc_grupo_numero<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_puc_grupo_numero; ?>">
 <input class="sc-js-input scFormObjectOdd css_puc_grupo_numero_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_puc_grupo_numero" type=text name="puc_grupo_numero" value="<?php echo $this->form_encode_input($puc_grupo_numero) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=35"; } ?> maxlength=255 alt="{datatype: 'text', maxLength: 255, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: 'upper', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['puc_nat_grupo']))
    {
        $this->nm_new_label['puc_nat_grupo'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $puc_nat_grupo = $this->puc_nat_grupo;
   $sStyleHidden_puc_nat_grupo = '';
   if (isset($this->nmgp_cmp_hidden['puc_nat_grupo']) && $this->nmgp_cmp_hidden['puc_nat_grupo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['puc_nat_grupo']);
       $sStyleHidden_puc_nat_grupo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_puc_nat_grupo = 'display: none;';
   $sStyleReadInp_puc_nat_grupo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['puc_nat_grupo']) && $this->nmgp_cmp_readonly['puc_nat_grupo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['puc_nat_grupo']);
       $sStyleReadLab_puc_nat_grupo = '';
       $sStyleReadInp_puc_nat_grupo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['puc_nat_grupo']) && $this->nmgp_cmp_hidden['puc_nat_grupo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="puc_nat_grupo" value="<?php echo $this->form_encode_input($puc_nat_grupo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_puc_nat_grupo_line" id="hidden_field_data_puc_nat_grupo" style="<?php echo $sStyleHidden_puc_nat_grupo; ?>"> <span class="scFormLabelOddFormat css_puc_nat_grupo_label" style=""><span id="id_label_puc_nat_grupo"><?php echo $this->nm_new_label['puc_nat_grupo']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['php_cmp_required']['puc_nat_grupo']) || $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['php_cmp_required']['puc_nat_grupo'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["puc_nat_grupo"]) &&  $this->nmgp_cmp_readonly["puc_nat_grupo"] == "on") { 

 if ("1" == $this->puc_nat_grupo) { $puc_nat_grupo_look = "DEBITO";} 
 if ("2" == $this->puc_nat_grupo) { $puc_nat_grupo_look = "CREDITO";} 
?>
<input type="hidden" name="puc_nat_grupo" value="<?php echo $this->form_encode_input($puc_nat_grupo) . "\">" . $puc_nat_grupo_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->puc_nat_grupo) { $puc_nat_grupo_look = "DEBITO";} 
 if ("2" == $this->puc_nat_grupo) { $puc_nat_grupo_look = "CREDITO";} 
?>
<span id="id_read_on_puc_nat_grupo"  class="css_puc_nat_grupo_line" style="<?php echo $sStyleReadLab_puc_nat_grupo; ?>"><?php echo $this->form_format_readonly("puc_nat_grupo", $this->form_encode_input($puc_nat_grupo_look)); ?></span><span id="id_read_off_puc_nat_grupo" class="css_read_off_puc_nat_grupo css_puc_nat_grupo_line" style="<?php echo $sStyleReadInp_puc_nat_grupo; ?>"><div id="idAjaxRadio_puc_nat_grupo" style="display: inline-block"  class="css_puc_nat_grupo_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_puc_nat_grupo_line"><?php $tempOptionId = "id-opt-puc_nat_grupo" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-puc_nat_grupo sc-ui-radio-puc_nat_grupo sc-js-input" type=radio name="puc_nat_grupo" value="1"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['Lookup_puc_nat_grupo'][] = '1'; ?>
<?php  if ("1" == $this->puc_nat_grupo)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">DEBITO</label></TD>
  <TD class="scFormDataFontOdd css_puc_nat_grupo_line"><?php $tempOptionId = "id-opt-puc_nat_grupo" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-puc_nat_grupo sc-ui-radio-puc_nat_grupo sc-js-input" type=radio name="puc_nat_grupo" value="2"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['Lookup_puc_nat_grupo'][] = '2'; ?>
<?php  if ("2" == $this->puc_nat_grupo)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">CREDITO</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['puc_cuenta']))
    {
        $this->nm_new_label['puc_cuenta'] = "Cuenta";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $puc_cuenta = $this->puc_cuenta;
   $sStyleHidden_puc_cuenta = '';
   if (isset($this->nmgp_cmp_hidden['puc_cuenta']) && $this->nmgp_cmp_hidden['puc_cuenta'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['puc_cuenta']);
       $sStyleHidden_puc_cuenta = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_puc_cuenta = 'display: none;';
   $sStyleReadInp_puc_cuenta = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['puc_cuenta']) && $this->nmgp_cmp_readonly['puc_cuenta'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['puc_cuenta']);
       $sStyleReadLab_puc_cuenta = '';
       $sStyleReadInp_puc_cuenta = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['puc_cuenta']) && $this->nmgp_cmp_hidden['puc_cuenta'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="puc_cuenta" value="<?php echo $this->form_encode_input($puc_cuenta) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_puc_cuenta_line" id="hidden_field_data_puc_cuenta" style="<?php echo $sStyleHidden_puc_cuenta; ?>"> <span class="scFormLabelOddFormat css_puc_cuenta_label" style=""><span id="id_label_puc_cuenta"><?php echo $this->nm_new_label['puc_cuenta']; ?></span></span><br><span id="id_ajax_label_puc_cuenta"><?php echo $puc_cuenta?></span>
<input type="hidden" name="puc_cuenta" value="<?php echo $this->form_encode_input($puc_cuenta); ?>">
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['puc_cuenta_existe']))
    {
        $this->nm_new_label['puc_cuenta_existe'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $puc_cuenta_existe = $this->puc_cuenta_existe;
   $sStyleHidden_puc_cuenta_existe = '';
   if (isset($this->nmgp_cmp_hidden['puc_cuenta_existe']) && $this->nmgp_cmp_hidden['puc_cuenta_existe'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['puc_cuenta_existe']);
       $sStyleHidden_puc_cuenta_existe = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_puc_cuenta_existe = 'display: none;';
   $sStyleReadInp_puc_cuenta_existe = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['puc_cuenta_existe']) && $this->nmgp_cmp_readonly['puc_cuenta_existe'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['puc_cuenta_existe']);
       $sStyleReadLab_puc_cuenta_existe = '';
       $sStyleReadInp_puc_cuenta_existe = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['puc_cuenta_existe']) && $this->nmgp_cmp_hidden['puc_cuenta_existe'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="puc_cuenta_existe" value="<?php echo $this->form_encode_input($puc_cuenta_existe) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_puc_cuenta_existe_line" id="hidden_field_data_puc_cuenta_existe" style="<?php echo $sStyleHidden_puc_cuenta_existe; ?>"> <span class="scFormLabelOddFormat css_puc_cuenta_existe_label" style=""><span id="id_label_puc_cuenta_existe"><?php echo $this->nm_new_label['puc_cuenta_existe']; ?></span></span><br><span id="id_ajax_label_puc_cuenta_existe"><?php echo $puc_cuenta_existe?></span>
<input type="hidden" name="puc_cuenta_existe" value="<?php echo $this->form_encode_input($puc_cuenta_existe); ?>">
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['puc_cuenta_numero']))
    {
        $this->nm_new_label['puc_cuenta_numero'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $puc_cuenta_numero = $this->puc_cuenta_numero;
   $sStyleHidden_puc_cuenta_numero = '';
   if (isset($this->nmgp_cmp_hidden['puc_cuenta_numero']) && $this->nmgp_cmp_hidden['puc_cuenta_numero'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['puc_cuenta_numero']);
       $sStyleHidden_puc_cuenta_numero = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_puc_cuenta_numero = 'display: none;';
   $sStyleReadInp_puc_cuenta_numero = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['puc_cuenta_numero']) && $this->nmgp_cmp_readonly['puc_cuenta_numero'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['puc_cuenta_numero']);
       $sStyleReadLab_puc_cuenta_numero = '';
       $sStyleReadInp_puc_cuenta_numero = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['puc_cuenta_numero']) && $this->nmgp_cmp_hidden['puc_cuenta_numero'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="puc_cuenta_numero" value="<?php echo $this->form_encode_input($puc_cuenta_numero) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_puc_cuenta_numero_line" id="hidden_field_data_puc_cuenta_numero" style="<?php echo $sStyleHidden_puc_cuenta_numero; ?>"> <span class="scFormLabelOddFormat css_puc_cuenta_numero_label" style=""><span id="id_label_puc_cuenta_numero"><?php echo $this->nm_new_label['puc_cuenta_numero']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['php_cmp_required']['puc_cuenta_numero']) || $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['php_cmp_required']['puc_cuenta_numero'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["puc_cuenta_numero"]) &&  $this->nmgp_cmp_readonly["puc_cuenta_numero"] == "on") { 

 ?>
<input type="hidden" name="puc_cuenta_numero" value="<?php echo $this->form_encode_input($puc_cuenta_numero) . "\">" . $puc_cuenta_numero . ""; ?>
<?php } else { ?>
<span id="id_read_on_puc_cuenta_numero" class="sc-ui-readonly-puc_cuenta_numero css_puc_cuenta_numero_line" style="<?php echo $sStyleReadLab_puc_cuenta_numero; ?>"><?php echo $this->form_format_readonly("puc_cuenta_numero", $this->form_encode_input($this->puc_cuenta_numero)); ?></span><span id="id_read_off_puc_cuenta_numero" class="css_read_off_puc_cuenta_numero<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_puc_cuenta_numero; ?>">
 <input class="sc-js-input scFormObjectOdd css_puc_cuenta_numero_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_puc_cuenta_numero" type=text name="puc_cuenta_numero" value="<?php echo $this->form_encode_input($puc_cuenta_numero) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=35"; } ?> maxlength=255 alt="{datatype: 'text', maxLength: 255, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: 'upper', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['puc_nat_cuenta']))
    {
        $this->nm_new_label['puc_nat_cuenta'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $puc_nat_cuenta = $this->puc_nat_cuenta;
   $sStyleHidden_puc_nat_cuenta = '';
   if (isset($this->nmgp_cmp_hidden['puc_nat_cuenta']) && $this->nmgp_cmp_hidden['puc_nat_cuenta'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['puc_nat_cuenta']);
       $sStyleHidden_puc_nat_cuenta = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_puc_nat_cuenta = 'display: none;';
   $sStyleReadInp_puc_nat_cuenta = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['puc_nat_cuenta']) && $this->nmgp_cmp_readonly['puc_nat_cuenta'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['puc_nat_cuenta']);
       $sStyleReadLab_puc_nat_cuenta = '';
       $sStyleReadInp_puc_nat_cuenta = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['puc_nat_cuenta']) && $this->nmgp_cmp_hidden['puc_nat_cuenta'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="puc_nat_cuenta" value="<?php echo $this->form_encode_input($puc_nat_cuenta) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_puc_nat_cuenta_line" id="hidden_field_data_puc_nat_cuenta" style="<?php echo $sStyleHidden_puc_nat_cuenta; ?>"> <span class="scFormLabelOddFormat css_puc_nat_cuenta_label" style=""><span id="id_label_puc_nat_cuenta"><?php echo $this->nm_new_label['puc_nat_cuenta']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['php_cmp_required']['puc_nat_cuenta']) || $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['php_cmp_required']['puc_nat_cuenta'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["puc_nat_cuenta"]) &&  $this->nmgp_cmp_readonly["puc_nat_cuenta"] == "on") { 

 if ("1" == $this->puc_nat_cuenta) { $puc_nat_cuenta_look = "DEBITO";} 
 if ("2" == $this->puc_nat_cuenta) { $puc_nat_cuenta_look = "CREDITO";} 
?>
<input type="hidden" name="puc_nat_cuenta" value="<?php echo $this->form_encode_input($puc_nat_cuenta) . "\">" . $puc_nat_cuenta_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->puc_nat_cuenta) { $puc_nat_cuenta_look = "DEBITO";} 
 if ("2" == $this->puc_nat_cuenta) { $puc_nat_cuenta_look = "CREDITO";} 
?>
<span id="id_read_on_puc_nat_cuenta"  class="css_puc_nat_cuenta_line" style="<?php echo $sStyleReadLab_puc_nat_cuenta; ?>"><?php echo $this->form_format_readonly("puc_nat_cuenta", $this->form_encode_input($puc_nat_cuenta_look)); ?></span><span id="id_read_off_puc_nat_cuenta" class="css_read_off_puc_nat_cuenta css_puc_nat_cuenta_line" style="<?php echo $sStyleReadInp_puc_nat_cuenta; ?>"><div id="idAjaxRadio_puc_nat_cuenta" style="display: inline-block"  class="css_puc_nat_cuenta_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_puc_nat_cuenta_line"><?php $tempOptionId = "id-opt-puc_nat_cuenta" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-puc_nat_cuenta sc-ui-radio-puc_nat_cuenta sc-js-input" type=radio name="puc_nat_cuenta" value="1"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['Lookup_puc_nat_cuenta'][] = '1'; ?>
<?php  if ("1" == $this->puc_nat_cuenta)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">DEBITO</label></TD>
  <TD class="scFormDataFontOdd css_puc_nat_cuenta_line"><?php $tempOptionId = "id-opt-puc_nat_cuenta" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-puc_nat_cuenta sc-ui-radio-puc_nat_cuenta sc-js-input" type=radio name="puc_nat_cuenta" value="2"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['Lookup_puc_nat_cuenta'][] = '2'; ?>
<?php  if ("2" == $this->puc_nat_cuenta)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">CREDITO</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['puc_subcuenta']))
    {
        $this->nm_new_label['puc_subcuenta'] = "Subcuenta";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $puc_subcuenta = $this->puc_subcuenta;
   $sStyleHidden_puc_subcuenta = '';
   if (isset($this->nmgp_cmp_hidden['puc_subcuenta']) && $this->nmgp_cmp_hidden['puc_subcuenta'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['puc_subcuenta']);
       $sStyleHidden_puc_subcuenta = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_puc_subcuenta = 'display: none;';
   $sStyleReadInp_puc_subcuenta = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['puc_subcuenta']) && $this->nmgp_cmp_readonly['puc_subcuenta'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['puc_subcuenta']);
       $sStyleReadLab_puc_subcuenta = '';
       $sStyleReadInp_puc_subcuenta = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['puc_subcuenta']) && $this->nmgp_cmp_hidden['puc_subcuenta'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="puc_subcuenta" value="<?php echo $this->form_encode_input($puc_subcuenta) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_puc_subcuenta_line" id="hidden_field_data_puc_subcuenta" style="<?php echo $sStyleHidden_puc_subcuenta; ?>"> <span class="scFormLabelOddFormat css_puc_subcuenta_label" style=""><span id="id_label_puc_subcuenta"><?php echo $this->nm_new_label['puc_subcuenta']; ?></span></span><br><span id="id_ajax_label_puc_subcuenta"><?php echo $puc_subcuenta?></span>
<input type="hidden" name="puc_subcuenta" value="<?php echo $this->form_encode_input($puc_subcuenta); ?>">
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['puc_subcuenta_existe']))
    {
        $this->nm_new_label['puc_subcuenta_existe'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $puc_subcuenta_existe = $this->puc_subcuenta_existe;
   $sStyleHidden_puc_subcuenta_existe = '';
   if (isset($this->nmgp_cmp_hidden['puc_subcuenta_existe']) && $this->nmgp_cmp_hidden['puc_subcuenta_existe'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['puc_subcuenta_existe']);
       $sStyleHidden_puc_subcuenta_existe = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_puc_subcuenta_existe = 'display: none;';
   $sStyleReadInp_puc_subcuenta_existe = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['puc_subcuenta_existe']) && $this->nmgp_cmp_readonly['puc_subcuenta_existe'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['puc_subcuenta_existe']);
       $sStyleReadLab_puc_subcuenta_existe = '';
       $sStyleReadInp_puc_subcuenta_existe = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['puc_subcuenta_existe']) && $this->nmgp_cmp_hidden['puc_subcuenta_existe'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="puc_subcuenta_existe" value="<?php echo $this->form_encode_input($puc_subcuenta_existe) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_puc_subcuenta_existe_line" id="hidden_field_data_puc_subcuenta_existe" style="<?php echo $sStyleHidden_puc_subcuenta_existe; ?>"> <span class="scFormLabelOddFormat css_puc_subcuenta_existe_label" style=""><span id="id_label_puc_subcuenta_existe"><?php echo $this->nm_new_label['puc_subcuenta_existe']; ?></span></span><br><span id="id_ajax_label_puc_subcuenta_existe"><?php echo $puc_subcuenta_existe?></span>
<input type="hidden" name="puc_subcuenta_existe" value="<?php echo $this->form_encode_input($puc_subcuenta_existe); ?>">
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['puc_subcuenta_numero']))
    {
        $this->nm_new_label['puc_subcuenta_numero'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $puc_subcuenta_numero = $this->puc_subcuenta_numero;
   $sStyleHidden_puc_subcuenta_numero = '';
   if (isset($this->nmgp_cmp_hidden['puc_subcuenta_numero']) && $this->nmgp_cmp_hidden['puc_subcuenta_numero'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['puc_subcuenta_numero']);
       $sStyleHidden_puc_subcuenta_numero = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_puc_subcuenta_numero = 'display: none;';
   $sStyleReadInp_puc_subcuenta_numero = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['puc_subcuenta_numero']) && $this->nmgp_cmp_readonly['puc_subcuenta_numero'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['puc_subcuenta_numero']);
       $sStyleReadLab_puc_subcuenta_numero = '';
       $sStyleReadInp_puc_subcuenta_numero = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['puc_subcuenta_numero']) && $this->nmgp_cmp_hidden['puc_subcuenta_numero'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="puc_subcuenta_numero" value="<?php echo $this->form_encode_input($puc_subcuenta_numero) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_puc_subcuenta_numero_line" id="hidden_field_data_puc_subcuenta_numero" style="<?php echo $sStyleHidden_puc_subcuenta_numero; ?>"> <span class="scFormLabelOddFormat css_puc_subcuenta_numero_label" style=""><span id="id_label_puc_subcuenta_numero"><?php echo $this->nm_new_label['puc_subcuenta_numero']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['php_cmp_required']['puc_subcuenta_numero']) || $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['php_cmp_required']['puc_subcuenta_numero'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["puc_subcuenta_numero"]) &&  $this->nmgp_cmp_readonly["puc_subcuenta_numero"] == "on") { 

 ?>
<input type="hidden" name="puc_subcuenta_numero" value="<?php echo $this->form_encode_input($puc_subcuenta_numero) . "\">" . $puc_subcuenta_numero . ""; ?>
<?php } else { ?>
<span id="id_read_on_puc_subcuenta_numero" class="sc-ui-readonly-puc_subcuenta_numero css_puc_subcuenta_numero_line" style="<?php echo $sStyleReadLab_puc_subcuenta_numero; ?>"><?php echo $this->form_format_readonly("puc_subcuenta_numero", $this->form_encode_input($this->puc_subcuenta_numero)); ?></span><span id="id_read_off_puc_subcuenta_numero" class="css_read_off_puc_subcuenta_numero<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_puc_subcuenta_numero; ?>">
 <input class="sc-js-input scFormObjectOdd css_puc_subcuenta_numero_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_puc_subcuenta_numero" type=text name="puc_subcuenta_numero" value="<?php echo $this->form_encode_input($puc_subcuenta_numero) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=35"; } ?> maxlength=255 alt="{datatype: 'text', maxLength: 255, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: 'upper', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['puc_nat_subcuenta']))
    {
        $this->nm_new_label['puc_nat_subcuenta'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $puc_nat_subcuenta = $this->puc_nat_subcuenta;
   $sStyleHidden_puc_nat_subcuenta = '';
   if (isset($this->nmgp_cmp_hidden['puc_nat_subcuenta']) && $this->nmgp_cmp_hidden['puc_nat_subcuenta'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['puc_nat_subcuenta']);
       $sStyleHidden_puc_nat_subcuenta = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_puc_nat_subcuenta = 'display: none;';
   $sStyleReadInp_puc_nat_subcuenta = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['puc_nat_subcuenta']) && $this->nmgp_cmp_readonly['puc_nat_subcuenta'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['puc_nat_subcuenta']);
       $sStyleReadLab_puc_nat_subcuenta = '';
       $sStyleReadInp_puc_nat_subcuenta = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['puc_nat_subcuenta']) && $this->nmgp_cmp_hidden['puc_nat_subcuenta'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="puc_nat_subcuenta" value="<?php echo $this->form_encode_input($puc_nat_subcuenta) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_puc_nat_subcuenta_line" id="hidden_field_data_puc_nat_subcuenta" style="<?php echo $sStyleHidden_puc_nat_subcuenta; ?>"> <span class="scFormLabelOddFormat css_puc_nat_subcuenta_label" style=""><span id="id_label_puc_nat_subcuenta"><?php echo $this->nm_new_label['puc_nat_subcuenta']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['php_cmp_required']['puc_nat_subcuenta']) || $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['php_cmp_required']['puc_nat_subcuenta'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["puc_nat_subcuenta"]) &&  $this->nmgp_cmp_readonly["puc_nat_subcuenta"] == "on") { 

 if ("1" == $this->puc_nat_subcuenta) { $puc_nat_subcuenta_look = "DEBITO";} 
 if ("2" == $this->puc_nat_subcuenta) { $puc_nat_subcuenta_look = "CREDITO";} 
?>
<input type="hidden" name="puc_nat_subcuenta" value="<?php echo $this->form_encode_input($puc_nat_subcuenta) . "\">" . $puc_nat_subcuenta_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->puc_nat_subcuenta) { $puc_nat_subcuenta_look = "DEBITO";} 
 if ("2" == $this->puc_nat_subcuenta) { $puc_nat_subcuenta_look = "CREDITO";} 
?>
<span id="id_read_on_puc_nat_subcuenta"  class="css_puc_nat_subcuenta_line" style="<?php echo $sStyleReadLab_puc_nat_subcuenta; ?>"><?php echo $this->form_format_readonly("puc_nat_subcuenta", $this->form_encode_input($puc_nat_subcuenta_look)); ?></span><span id="id_read_off_puc_nat_subcuenta" class="css_read_off_puc_nat_subcuenta css_puc_nat_subcuenta_line" style="<?php echo $sStyleReadInp_puc_nat_subcuenta; ?>"><div id="idAjaxRadio_puc_nat_subcuenta" style="display: inline-block"  class="css_puc_nat_subcuenta_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_puc_nat_subcuenta_line"><?php $tempOptionId = "id-opt-puc_nat_subcuenta" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-puc_nat_subcuenta sc-ui-radio-puc_nat_subcuenta sc-js-input" type=radio name="puc_nat_subcuenta" value="1"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['Lookup_puc_nat_subcuenta'][] = '1'; ?>
<?php  if ("1" == $this->puc_nat_subcuenta)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">DEBITO</label></TD>
  <TD class="scFormDataFontOdd css_puc_nat_subcuenta_line"><?php $tempOptionId = "id-opt-puc_nat_subcuenta" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-puc_nat_subcuenta sc-ui-radio-puc_nat_subcuenta sc-js-input" type=radio name="puc_nat_subcuenta" value="2"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['Lookup_puc_nat_subcuenta'][] = '2'; ?>
<?php  if ("2" == $this->puc_nat_subcuenta)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">CREDITO</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_puc_nat_subcuenta_dumb = ('' == $sStyleHidden_puc_nat_subcuenta) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_puc_nat_subcuenta_dumb" style="<?php echo $sStyleHidden_puc_nat_subcuenta_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont">Lista de auxiliares</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['lista_auxiliares']))
    {
        $this->nm_new_label['lista_auxiliares'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $lista_auxiliares = $this->lista_auxiliares;
   $sStyleHidden_lista_auxiliares = '';
   if (isset($this->nmgp_cmp_hidden['lista_auxiliares']) && $this->nmgp_cmp_hidden['lista_auxiliares'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['lista_auxiliares']);
       $sStyleHidden_lista_auxiliares = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_lista_auxiliares = 'display: none;';
   $sStyleReadInp_lista_auxiliares = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['lista_auxiliares']) && $this->nmgp_cmp_readonly['lista_auxiliares'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['lista_auxiliares']);
       $sStyleReadLab_lista_auxiliares = '';
       $sStyleReadInp_lista_auxiliares = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['lista_auxiliares']) && $this->nmgp_cmp_hidden['lista_auxiliares'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="lista_auxiliares" value="<?php echo $this->form_encode_input($lista_auxiliares) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_lista_auxiliares_line" id="hidden_field_data_lista_auxiliares" style="<?php echo $sStyleHidden_lista_auxiliares; ?>"> <span class="scFormLabelOddFormat css_lista_auxiliares_label" style=""><span id="id_label_lista_auxiliares"><?php echo $this->nm_new_label['lista_auxiliares']; ?></span></span><br><span id="id_ajax_label_lista_auxiliares"><?php echo $lista_auxiliares?></span>
<input type="hidden" name="lista_auxiliares" value="<?php echo $this->form_encode_input($lista_auxiliares); ?>">
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } ?>
   </td></tr></table>
   </tr>
</TABLE></div><!-- bloco_f -->
</td></tr>
<tr id="sc-id-required-row"><td class="scFormPageText">
<span class="scFormRequiredOddColor">* <?php echo $this->Ini->Nm_lang['lang_othr_reqr']; ?></span>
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
  $nm_sc_blocos_da_pag = array(0,1,2,3);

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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("control_puc_mob");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("control_puc_mob");
 parent.scAjaxDetailHeight("control_puc_mob", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("control_puc_mob", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("control_puc_mob", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['sc_modal'])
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
	function scBtnFn_sys_format_ok() {
		if ($("#sub_form_t.sc-unique-btn-1").length && $("#sub_form_t.sc-unique-btn-1").is(":visible")) {
			nm_atualiza('alterar');
			 return;
		}
		if ($("#sub_form_t.sc-unique-btn-4").length && $("#sub_form_t.sc-unique-btn-4").is(":visible")) {
			nm_atualiza('alterar');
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
		if ($("#Bsair_t.sc-unique-btn-2").length && $("#Bsair_t.sc-unique-btn-2").is(":visible")) {
			nm_saida_glo(); return false;
			 return;
		}
		if ($("#Bsair_t.sc-unique-btn-3").length && $("#Bsair_t.sc-unique-btn-3").is(":visible")) {
			nm_saida_glo(); return false;
			 return;
		}
		if ($("#Bsair_t.sc-unique-btn-5").length && $("#Bsair_t.sc-unique-btn-5").is(":visible")) {
			nm_saida_glo(); return false;
			 return;
		}
		if ($("#Bsair_t.sc-unique-btn-6").length && $("#Bsair_t.sc-unique-btn-6").is(":visible")) {
			nm_saida_glo(); return false;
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
$_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['buttonStatus'] = $this->nmgp_botoes;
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
