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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("SALIDA DE PARQUEADERO"); } else { echo strip_tags("SALIDA DE PARQUEADERO"); } ?></TITLE>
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
  var sc_css_status_pwd_box = '<?php echo $this->Ini->Css_status_pwd_box; ?>';
  var sc_css_status_pwd_text = '<?php echo $this->Ini->Css_status_pwd_text; ?>';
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
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>scInput.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.scInput.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.scInput2.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.fieldSelection.js"></SCRIPT>
 <?php
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>control_flota_salida_parqueo/control_flota_salida_parqueo_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("control_flota_salida_parqueo_sajax_js.php");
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

include_once('control_flota_salida_parqueo_jquery.php');

?>
var applicationKeys = "";
applicationKeys += "f2";

var hotkeyList = "";

function execHotKey(e, h) {
    var hotkey_fired = false;
  switch (true) {
    case (["f2"].indexOf(h.key) > -1):
      hotkey_fired = process_hotkeys("sys_format_ok");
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
  if (hotkey == "sys_format_ok") {
    if (typeof scBtnFn_sys_format_ok !== "undefined" && typeof scBtnFn_sys_format_ok === "function") {
      scBtnFn_sys_format_ok();
        return true;
    }
  }
    return false;
}

 var Dyn_Ini  = true;
 $(function() {

  scJQElementsAdd('');

  scJQGeneralAdd();

<?php
if ('' == $this->scFormFocusErrorName)
{
?>
  scFocusField('cod');

<?php
}
?>
  addAutocomplete(this);

  $("#hidden_bloco_0,#hidden_bloco_1").each(function() {
   $(this.rows[0]).bind("click", {block: this}, toggleBlock)
                  .mouseover(function() { $(this).css("cursor", "pointer"); })
                  .mouseout(function() { $(this).css("cursor", ""); });
  });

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
    "hidden_bloco_0": true,
    "hidden_bloco_1": true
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

 function addAutocomplete(elem) {


  $(".sc-ui-autocomp-cliente", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "cliente" != sId ? sId.substr(7) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_control_flota_salida_parqueo_event_cliente_onchange) { do_ajax_control_flota_salida_parqueo_event_cliente_onchange(sRow); }
    }
   }
   scEventControl_data[sId]["autocomp"] = false;
  }).on("keydown", function(e) {
   if(e.keyCode == $.ui.keyCode.TAB && $(".ui-autocomplete").filter(":visible").length) {
    e.keyCode = $.ui.keyCode.DOWN;
    $(this).trigger(e);
    e.keyCode = $.ui.keyCode.ENTER;
    $(this).trigger(e);
   }
  }).autocomplete({
   minLength: 1,
   source: function (request, response) {
    $.ajax({
     url: "control_flota_salida_parqueo.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_cliente",
      script_case_init: document.F2.script_case_init.value
     },
     success: function (data) {
      if (data == "ss_time_out") {
          nm_move('novo');
      }
      response(data);
     }
    });
   },
   change: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'cliente' != sId ? sId.substr(7) : '';
    if ("" == $(this).val()) {
     do_ajax_control_flota_salida_parqueo_event_cliente_onchange(sRow);
    }
   },
   focus: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'cliente' != sId ? sId.substr(7) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'cliente' != sId ? sId.substr(7) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    do_ajax_control_flota_salida_parqueo_event_cliente_onchange(sRow);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_cliente", elem).on("focus", function() {
    $("#id_sc_field_cliente").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_cliente").trigger("blur");
  });
}
</script>
</HEAD>
<?php
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo']['recarga'];
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
    $remove_border = '';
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
 include_once("control_flota_salida_parqueo_js0.php");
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
               action="./" 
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
<input type="hidden" name="script_case_session" value="<?php  echo $this->form_encode_input(session_id()); ?>">
<input type="hidden" name="NM_cancel_return_new" value="<?php echo $this->NM_cancel_return_new ?>">
<input type="hidden" name="csrf_token" value="<?php echo $this->scCsrfGetToken() ?>" />
<input type="hidden" name="_sc_force_mobile" id="sc-id-mobile-control" value="" />
<?php
$_SESSION['scriptcase']['error_span_title']['control_flota_salida_parqueo'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['control_flota_salida_parqueo'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
<table id="main_table_form"  align="center" cellpadding=0 cellspacing=0  width="80%">
 <tr>
  <td>
  <div class="scFormBorder" style="<?php echo (isset($remove_border) ? $remove_border : ''); ?>">
   <table width='100%' cellspacing=0 cellpadding=0>
<?php
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo']['dashboard_info']['maximized']))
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
        	<td id="lin1_col1" class="scFormHeaderFont"><span><?php if ($this->nmgp_opcao == "novo") { echo "SALIDA DE PARQUEADERO"; } else { echo "SALIDA DE PARQUEADERO"; } ?></span></td>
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

<?php
           if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['reimprimir_ultima_fact'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "reimprimir_ultima_fact", "scBtnFn_reimprimir_ultima_fact()", "scBtnFn_reimprimir_ultima_fact()", "sc_reimprimir_ultima_fact_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
?>
            </td> 
     <td nowrap align="center" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
        $sCondStyle = ($this->nmgp_botoes['ok'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bok", "scBtnFn_sys_format_ok()", "scBtnFn_sys_format_ok()", "sub_form_t", "", "FACTURAR", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (F2)", "sc-unique-btn-1", "", "");?>
 
<?php
        $NM_btn = true;
?>
            </td> 
     <td nowrap align="right" valign="middle" width="33%" class="scFormToolbarPadding"> 

<?php
           if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['cancelar_facturacion'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "cancelar_facturacion", "scBtnFn_cancelar_facturacion()", "scBtnFn_cancelar_facturacion()", "sc_cancelar_facturacion_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo']['empty_filter'] = true;
       }
  }
?>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="50%" height="">
<div id="div_hidden_bloco_0"><!-- bloco_c -->
<?php
   if (!isset($this->nmgp_cmp_hidden['referencia_anter']))
   {
       $this->nmgp_cmp_hidden['referencia_anter'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['iva_porcentaje']))
   {
       $this->nmgp_cmp_hidden['iva_porcentaje'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['cantidad']))
   {
       $this->nmgp_cmp_hidden['cantidad'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['max_dscto']))
   {
       $this->nmgp_cmp_hidden['max_dscto'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['tipo_vehiculo']))
   {
       $this->nmgp_cmp_hidden['tipo_vehiculo'] = 'off';
   }
?>
<TABLE align="center" id="hidden_bloco_0" class="scFormTable" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf0\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>REGISTRO DEL VEHICULO<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cod']))
    {
        $this->nm_new_label['cod'] = "Código de barra";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   if ('novo' == $this->nmgp_opcao) {
       $this->nmgp_cmp_readonly['cod'] = 'on';
   }
   $cod = $this->cod;
   $sStyleHidden_cod = '';
   if (isset($this->nmgp_cmp_hidden['cod']) && $this->nmgp_cmp_hidden['cod'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cod']);
       $sStyleHidden_cod = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cod = 'display: none;';
   $sStyleReadInp_cod = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cod']) && $this->nmgp_cmp_readonly['cod'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cod']);
       $sStyleReadLab_cod = '';
       $sStyleReadInp_cod = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cod']) && $this->nmgp_cmp_hidden['cod'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cod" value="<?php echo $this->form_encode_input($cod) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cod_line" id="hidden_field_data_cod" style="<?php echo $sStyleHidden_cod; ?>"> <span class="scFormLabelOddFormat css_cod_label"><span id="id_label_cod"><?php echo $this->nm_new_label['cod']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cod"]) &&  $this->nmgp_cmp_readonly["cod"] == "on") { 

 ?>
<input type="hidden" name="cod" value="<?php echo $this->form_encode_input($cod) . "\">" . $cod . ""; ?>
<?php } else { ?>
<span id="id_read_on_cod" class="sc-ui-readonly-cod css_cod_line" style="<?php echo $sStyleReadLab_cod; ?>"><?php echo $this->form_format_readonly("cod", $this->cod); ?></span><span id="id_read_off_cod" class="css_read_off_cod" style="white-space: nowrap;<?php echo $sStyleReadInp_cod; ?>">
 <input class="sc-js-input scFormObjectOdd css_cod_obj" style="" id="id_sc_field_cod" type=text name="cod" value="<?php echo $this->form_encode_input($cod) ?>"
 size=10 maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php
   $Sc_iframe_master = ($this->Embutida_call) ? 'nmgp_iframe_ret*scinnmsc_iframe_liga_control_flota_salida_parqueo*scout' : '';
   if (isset($this->Ini->sc_lig_md5["grid_flota_ing_sal_vehiculo"]) && $this->Ini->sc_lig_md5["grid_flota_ing_sal_vehiculo"] == "S") {
       $Parms_Lig  = "nmgp_url_saida*scinmodal*scoutnmgp_outra_jan*scintrue*scoutnmgp_parms_ret*scinF1,cod,id*scoutnm_evt_ret_busca*scinsc_control_flota_salida_parqueo_cod_onchange(this)*scout" . $Sc_iframe_master;
       $Md5_Lig    = "@SC_par@" . $this->form_encode_input($this->Ini->sc_page) . "@SC_par@control_flota_salida_parqueo@SC_par@" . md5($Parms_Lig);
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo']['Lig_Md5'][md5($Parms_Lig)] = $Parms_Lig;
   } else {
       $Md5_Lig  = "nmgp_url_saida*scinmodal*scoutnmgp_outra_jan*scintrue*scoutnmgp_parms_ret*scinF1,cod,id*scoutnm_evt_ret_busca*scinsc_control_flota_salida_parqueo_cod_onchange(this)*scout" . $Sc_iframe_master;
   }
?>

<?php if (!$this->Ini->Export_img_zip) { ?><?php echo nmButtonOutput($this->arr_buttons, "bform_captura", "scModalCapture('" . $this->Ini->link_grid_flota_ing_sal_vehiculo_cons_psq . "?script_case_init=" . $this->Ini->sc_page . "&script_case_session=" . session_id() . "&nmgp_parms=" . $Md5_Lig . "&SC_lig_apl_orig=control_flota_salida_parqueo&KeepThis=true&TB_iframe=true&height=480&width=780&modal=true')", "scModalCapture('" . $this->Ini->link_grid_flota_ing_sal_vehiculo_cons_psq . "?script_case_init=" . $this->Ini->sc_page . "&script_case_session=" . session_id() . "&nmgp_parms=" . $Md5_Lig . "&SC_lig_apl_orig=control_flota_salida_parqueo&KeepThis=true&TB_iframe=true&height=480&width=780&modal=true')", "cap_cod", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php } ?>
<?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cliente']))
    {
        $this->nm_new_label['cliente'] = "Cliente";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cliente = $this->cliente;
   $sStyleHidden_cliente = '';
   if (isset($this->nmgp_cmp_hidden['cliente']) && $this->nmgp_cmp_hidden['cliente'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cliente']);
       $sStyleHidden_cliente = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cliente = 'display: none;';
   $sStyleReadInp_cliente = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cliente']) && $this->nmgp_cmp_readonly['cliente'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cliente']);
       $sStyleReadLab_cliente = '';
       $sStyleReadInp_cliente = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cliente']) && $this->nmgp_cmp_hidden['cliente'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cliente" value="<?php echo $this->form_encode_input($cliente) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cliente_line" id="hidden_field_data_cliente" style="<?php echo $sStyleHidden_cliente; ?>"> <span class="scFormLabelOddFormat css_cliente_label"><span id="id_label_cliente"><?php echo $this->nm_new_label['cliente']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cliente"]) &&  $this->nmgp_cmp_readonly["cliente"] == "on") { 

 ?>
<input type="hidden" name="cliente" value="<?php echo $this->form_encode_input($cliente) . "\">" . $cliente . ""; ?>
<?php } else { ?>

<?php
$aRecData['cliente'] = $this->cliente;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo']['Lookup_cliente']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo']['Lookup_cliente'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo']['Lookup_cliente']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo']['Lookup_cliente'] = array(); 
    }

   $old_value_cliente = $this->cliente;
   $old_value_monto = $this->monto;
   $old_value_iva = $this->iva;
   $old_value_dscto = $this->dscto;
   $old_value_total = $this->total;
   $old_value_v_pagado = $this->v_pagado;
   $old_value_v_cambio = $this->v_cambio;
   $old_value_iva_porcentaje = $this->iva_porcentaje;
   $old_value_cantidad = $this->cantidad;
   $old_value_max_dscto = $this->max_dscto;
   $old_value_tipo_vehiculo = $this->tipo_vehiculo;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("cliente");

   $unformatted_value_cliente = $this->cliente;
   $unformatted_value_monto = $this->monto;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_dscto = $this->dscto;
   $unformatted_value_total = $this->total;
   $unformatted_value_v_pagado = $this->v_pagado;
   $unformatted_value_v_cambio = $this->v_cambio;
   $unformatted_value_iva_porcentaje = $this->iva_porcentaje;
   $unformatted_value_cantidad = $this->cantidad;
   $unformatted_value_max_dscto = $this->max_dscto;
   $unformatted_value_tipo_vehiculo = $this->tipo_vehiculo;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_cliente, identificacion + ' - ' + razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->cliente), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_cliente, concat(identificacion, ' - ', razon_social) FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->cliente), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_cliente, identificacion&' - '&razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->cliente), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_cliente, identificacion||' - '||razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->cliente), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_cliente, identificacion + ' - ' + razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->cliente), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_cliente, identificacion||' - '||razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->cliente), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   else
   {
       $nm_comando = "SELECT id_cliente, identificacion||' - '||razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->cliente), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }

   $this->cliente = $old_value_cliente;
   $this->monto = $old_value_monto;
   $this->iva = $old_value_iva;
   $this->dscto = $old_value_dscto;
   $this->total = $old_value_total;
   $this->v_pagado = $old_value_v_pagado;
   $this->v_cambio = $old_value_v_cambio;
   $this->iva_porcentaje = $old_value_iva_porcentaje;
   $this->cantidad = $old_value_cantidad;
   $this->max_dscto = $old_value_max_dscto;
   $this->tipo_vehiculo = $old_value_tipo_vehiculo;

   if ('' != $this->cliente && '' != $this->cliente && '' != $this->cliente && '' != $this->cliente && '' != $this->cliente && '' != $this->cliente && '' != $this->cliente)
   {
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array($rs->fields[0] => $rs->fields[1]);
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo']['Lookup_cliente'][] = $rs->fields[0];
              $rs->MoveNext() ; 
       } 
       $rs->Close() ; 
   } 
   elseif ($GLOBALS["NM_ERRO_IBASE"] != 1 && $nm_comando != "")  
   {  
       $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
       exit; 
   } 
   }
   $GLOBALS["NM_ERRO_IBASE"] = 0; 
$sAutocompValue = (isset($aLookup[0][$unformatted_value_cliente])) ? $aLookup[0][$unformatted_value_cliente] : $this->cliente;
$cliente_look = (isset($aLookup[0][$unformatted_value_cliente])) ? $aLookup[0][$unformatted_value_cliente] : $this->cliente;
?>
<span id="id_read_on_cliente" class="sc-ui-readonly-cliente css_cliente_line" style="<?php echo $sStyleReadLab_cliente; ?>"><?php echo $this->form_format_readonly("cliente", str_replace("<", "&lt;", $cliente_look)); ?></span><span id="id_read_off_cliente" class="css_read_off_cliente" style="white-space: nowrap;<?php echo $sStyleReadInp_cliente; ?>">
 <input class="sc-js-input scFormObjectOdd css_cliente_obj" style="display: none;" id="id_sc_field_cliente" type=text name="cliente" value="<?php echo $this->form_encode_input($cliente) ?>"
 size=10 style="display: none" alt="{datatype: 'integer', maxLength: 20, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cliente']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cliente']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cliente']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['cliente'] = $this->cliente;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo']['Lookup_cliente']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo']['Lookup_cliente'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo']['Lookup_cliente']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo']['Lookup_cliente'] = array(); 
    }

   $old_value_cliente = $this->cliente;
   $old_value_monto = $this->monto;
   $old_value_iva = $this->iva;
   $old_value_dscto = $this->dscto;
   $old_value_total = $this->total;
   $old_value_v_pagado = $this->v_pagado;
   $old_value_v_cambio = $this->v_cambio;
   $old_value_iva_porcentaje = $this->iva_porcentaje;
   $old_value_cantidad = $this->cantidad;
   $old_value_max_dscto = $this->max_dscto;
   $old_value_tipo_vehiculo = $this->tipo_vehiculo;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("cliente");

   $unformatted_value_cliente = $this->cliente;
   $unformatted_value_monto = $this->monto;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_dscto = $this->dscto;
   $unformatted_value_total = $this->total;
   $unformatted_value_v_pagado = $this->v_pagado;
   $unformatted_value_v_cambio = $this->v_cambio;
   $unformatted_value_iva_porcentaje = $this->iva_porcentaje;
   $unformatted_value_cantidad = $this->cantidad;
   $unformatted_value_max_dscto = $this->max_dscto;
   $unformatted_value_tipo_vehiculo = $this->tipo_vehiculo;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_cliente, identificacion + ' - ' + razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->cliente), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_cliente, concat(identificacion, ' - ', razon_social) FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->cliente), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_cliente, identificacion&' - '&razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->cliente), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_cliente, identificacion||' - '||razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->cliente), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_cliente, identificacion + ' - ' + razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->cliente), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_cliente, identificacion||' - '||razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->cliente), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   else
   {
       $nm_comando = "SELECT id_cliente, identificacion||' - '||razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->cliente), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }

   $this->cliente = $old_value_cliente;
   $this->monto = $old_value_monto;
   $this->iva = $old_value_iva;
   $this->dscto = $old_value_dscto;
   $this->total = $old_value_total;
   $this->v_pagado = $old_value_v_pagado;
   $this->v_cambio = $old_value_v_cambio;
   $this->iva_porcentaje = $old_value_iva_porcentaje;
   $this->cantidad = $old_value_cantidad;
   $this->max_dscto = $old_value_max_dscto;
   $this->tipo_vehiculo = $old_value_tipo_vehiculo;

   if ('' != $this->cliente && '' != $this->cliente && '' != $this->cliente && '' != $this->cliente && '' != $this->cliente && '' != $this->cliente && '' != $this->cliente)
   {
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array($rs->fields[0] => $rs->fields[1]);
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo']['Lookup_cliente'][] = $rs->fields[0];
              $rs->MoveNext() ; 
       } 
       $rs->Close() ; 
   } 
   elseif ($GLOBALS["NM_ERRO_IBASE"] != 1 && $nm_comando != "")  
   {  
       $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
       exit; 
   } 
   }
   $GLOBALS["NM_ERRO_IBASE"] = 0; 
$sAutocompValue = (isset($aLookup[0][$unformatted_value_cliente])) ? $aLookup[0][$unformatted_value_cliente] : '';
$cliente_look = (isset($aLookup[0][$unformatted_value_cliente])) ? $aLookup[0][$unformatted_value_cliente] : '';
?>
<input type="text" id="id_ac_cliente" name="cliente_autocomp" class="scFormObjectOdd sc-ui-autocomp-cliente sc-js-input css_cliente_obj" size="30" value="<?php echo $sAutocompValue; ?>" alt="{type: 'checkbox', enterTab: true}" />
<?php
   if (isset($this->Ini->sc_lig_md5["form_clientes"]) && $this->Ini->sc_lig_md5["form_clientes"] == "S") {
       $Parms_Lig  = "type_conf*scin1*scoutnm_evt_ret_edit*scindo_ajax_control_flota_salida_parqueo_lkpedt_refresh_cliente*scoutnmgp_url_saida*scinmodal*scoutnmgp_outra_jan*scintrue*scoutsc_redir_atualiz*scinok*scout";
       $Md5_Lig    = "@SC_par@" . $this->form_encode_input($this->Ini->sc_page) . "@SC_par@control_flota_salida_parqueo@SC_par@" . md5($Parms_Lig);
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo']['Lig_Md5'][md5($Parms_Lig)] = $Parms_Lig;
   } else {
       $Md5_Lig  = "type_conf*scin1*scoutnm_evt_ret_edit*scindo_ajax_control_flota_salida_parqueo_lkpedt_refresh_cliente*scoutnmgp_url_saida*scinmodal*scoutnmgp_outra_jan*scintrue*scoutsc_redir_atualiz*scinok*scout";
   }
?>
<?php if (!$this->Ini->Export_img_zip) { ?><?php echo nmButtonOutput($this->arr_buttons, "bform_lookuplink", "", "", "fldedt_cliente", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "thickbox", "" . $this->Ini->link_form_clientes_edit . "?script_case_init=" . $this->Ini->sc_page . "&script_case_session=" . session_id() . "&nmgp_parms=" . $Md5_Lig . "&SC_lig_apl_orig=control_flota_salida_parqueo&KeepThis=true&TB_iframe=true&height=650&width=1200&modal=true", "");?>
<?php } ?></span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['placa']))
    {
        $this->nm_new_label['placa'] = "Placa";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $placa = $this->placa;
   $sStyleHidden_placa = '';
   if (isset($this->nmgp_cmp_hidden['placa']) && $this->nmgp_cmp_hidden['placa'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['placa']);
       $sStyleHidden_placa = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_placa = 'display: none;';
   $sStyleReadInp_placa = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['placa']) && $this->nmgp_cmp_readonly['placa'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['placa']);
       $sStyleReadLab_placa = '';
       $sStyleReadInp_placa = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['placa']) && $this->nmgp_cmp_hidden['placa'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="placa" value="<?php echo $this->form_encode_input($placa) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_placa_line" id="hidden_field_data_placa" style="<?php echo $sStyleHidden_placa; ?>"> <span class="scFormLabelOddFormat css_placa_label"><span id="id_label_placa"><?php echo $this->nm_new_label['placa']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["placa"]) &&  $this->nmgp_cmp_readonly["placa"] == "on") { 

 ?>
<input type="hidden" name="placa" value="<?php echo $this->form_encode_input($placa) . "\">" . $placa . ""; ?>
<?php } else { ?>
<span id="id_read_on_placa" class="sc-ui-readonly-placa css_placa_line" style="<?php echo $sStyleReadLab_placa; ?>"><?php echo $this->form_format_readonly("placa", $this->placa); ?></span><span id="id_read_off_placa" class="css_read_off_placa" style="white-space: nowrap;<?php echo $sStyleReadInp_placa; ?>">
 <input class="sc-js-input scFormObjectOdd css_placa_obj" style="" id="id_sc_field_placa" type=text name="placa" value="<?php echo $this->form_encode_input($placa) ?>"
 size=10 maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ingreso']))
    {
        $this->nm_new_label['ingreso'] = "Fecha  y Hora de Ingreso";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ingreso = $this->ingreso;
   $sStyleHidden_ingreso = '';
   if (isset($this->nmgp_cmp_hidden['ingreso']) && $this->nmgp_cmp_hidden['ingreso'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ingreso']);
       $sStyleHidden_ingreso = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ingreso = 'display: none;';
   $sStyleReadInp_ingreso = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ingreso']) && $this->nmgp_cmp_readonly['ingreso'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ingreso']);
       $sStyleReadLab_ingreso = '';
       $sStyleReadInp_ingreso = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ingreso']) && $this->nmgp_cmp_hidden['ingreso'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ingreso" value="<?php echo $this->form_encode_input($ingreso) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ingreso_line" id="hidden_field_data_ingreso" style="<?php echo $sStyleHidden_ingreso; ?>"> <span class="scFormLabelOddFormat css_ingreso_label"><span id="id_label_ingreso"><?php echo $this->nm_new_label['ingreso']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ingreso"]) &&  $this->nmgp_cmp_readonly["ingreso"] == "on") { 

 ?>
<input type="hidden" name="ingreso" value="<?php echo $this->form_encode_input($ingreso) . "\">" . $ingreso . ""; ?>
<?php } else { ?>
<span id="id_read_on_ingreso" class="sc-ui-readonly-ingreso css_ingreso_line" style="<?php echo $sStyleReadLab_ingreso; ?>"><?php echo $this->form_format_readonly("ingreso", $this->ingreso); ?></span><span id="id_read_off_ingreso" class="css_read_off_ingreso" style="white-space: nowrap;<?php echo $sStyleReadInp_ingreso; ?>">
 <input class="sc-js-input scFormObjectOdd css_ingreso_obj" style="" id="id_sc_field_ingreso" type=text name="ingreso" value="<?php echo $this->form_encode_input($ingreso) ?>"
 size=10 maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['salida']))
    {
        $this->nm_new_label['salida'] = "Fecha y Hora de Salida";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $salida = $this->salida;
   $sStyleHidden_salida = '';
   if (isset($this->nmgp_cmp_hidden['salida']) && $this->nmgp_cmp_hidden['salida'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['salida']);
       $sStyleHidden_salida = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_salida = 'display: none;';
   $sStyleReadInp_salida = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['salida']) && $this->nmgp_cmp_readonly['salida'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['salida']);
       $sStyleReadLab_salida = '';
       $sStyleReadInp_salida = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['salida']) && $this->nmgp_cmp_hidden['salida'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="salida" value="<?php echo $this->form_encode_input($salida) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_salida_line" id="hidden_field_data_salida" style="<?php echo $sStyleHidden_salida; ?>"> <span class="scFormLabelOddFormat css_salida_label"><span id="id_label_salida"><?php echo $this->nm_new_label['salida']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["salida"]) &&  $this->nmgp_cmp_readonly["salida"] == "on") { 

 ?>
<input type="hidden" name="salida" value="<?php echo $this->form_encode_input($salida) . "\">" . $salida . ""; ?>
<?php } else { ?>
<span id="id_read_on_salida" class="sc-ui-readonly-salida css_salida_line" style="<?php echo $sStyleReadLab_salida; ?>"><?php echo $this->form_format_readonly("salida", $this->salida); ?></span><span id="id_read_off_salida" class="css_read_off_salida" style="white-space: nowrap;<?php echo $sStyleReadInp_salida; ?>">
 <input class="sc-js-input scFormObjectOdd css_salida_obj" style="" id="id_sc_field_salida" type=text name="salida" value="<?php echo $this->form_encode_input($salida) ?>"
 size=10 maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['resolucion_venta']))
   {
       $this->nm_new_label['resolucion_venta'] = "Resolución de facturación";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $resolucion_venta = $this->resolucion_venta;
   $sStyleHidden_resolucion_venta = '';
   if (isset($this->nmgp_cmp_hidden['resolucion_venta']) && $this->nmgp_cmp_hidden['resolucion_venta'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['resolucion_venta']);
       $sStyleHidden_resolucion_venta = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_resolucion_venta = 'display: none;';
   $sStyleReadInp_resolucion_venta = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['resolucion_venta']) && $this->nmgp_cmp_readonly['resolucion_venta'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['resolucion_venta']);
       $sStyleReadLab_resolucion_venta = '';
       $sStyleReadInp_resolucion_venta = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['resolucion_venta']) && $this->nmgp_cmp_hidden['resolucion_venta'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="resolucion_venta" value="<?php echo $this->form_encode_input($this->resolucion_venta) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_resolucion_venta_line" id="hidden_field_data_resolucion_venta" style="<?php echo $sStyleHidden_resolucion_venta; ?>"> <span class="scFormLabelOddFormat css_resolucion_venta_label"><span id="id_label_resolucion_venta"><?php echo $this->nm_new_label['resolucion_venta']; ?></span><span class="scFormPopupBubble" style="display: inline-block"><span class="scFormPopupTrigger"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "return false;", "return false;", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span><table class="scFormPopup"><tbody><?php
if (isset($_SESSION['scriptcase']['reg_conf']['html_dir']) && $_SESSION['scriptcase']['reg_conf']['html_dir'] == " DIR='RTL'") {
?>
<tr><td class="scFormPopupTopRight scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopLeft scFormPopupCorner"></td></tr><tr><td class="scFormPopupRight"></td><td class="scFormPopupContent">Dejar vacío para usar resolución por defecto del usuario caja.</td><td class="scFormPopupLeft"></td></tr><tr><td class="scFormPopupBottomRight scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomLeft scFormPopupCorner"></td></tr><?php
} else {
?>
<tr><td class="scFormPopupTopLeft scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopRight scFormPopupCorner"></td></tr><tr><td class="scFormPopupLeft"></td><td class="scFormPopupContent">Dejar vacío para usar resolución por defecto del usuario caja.</td><td class="scFormPopupRight"></td></tr><tr><td class="scFormPopupBottomLeft scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomRight scFormPopupCorner"></td></tr><?php
}
?>
</tbody></table></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["resolucion_venta"]) &&  $this->nmgp_cmp_readonly["resolucion_venta"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo']['Lookup_resolucion_venta']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo']['Lookup_resolucion_venta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo']['Lookup_resolucion_venta']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo']['Lookup_resolucion_venta'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo']['Lookup_resolucion_venta']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo']['Lookup_resolucion_venta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo']['Lookup_resolucion_venta']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo']['Lookup_resolucion_venta'] = array(); 
    }

   $old_value_cliente = $this->cliente;
   $old_value_monto = $this->monto;
   $old_value_iva = $this->iva;
   $old_value_dscto = $this->dscto;
   $old_value_total = $this->total;
   $old_value_v_pagado = $this->v_pagado;
   $old_value_v_cambio = $this->v_cambio;
   $old_value_iva_porcentaje = $this->iva_porcentaje;
   $old_value_cantidad = $this->cantidad;
   $old_value_max_dscto = $this->max_dscto;
   $old_value_tipo_vehiculo = $this->tipo_vehiculo;
   $this->nm_tira_formatacao();


   $unformatted_value_cliente = $this->cliente;
   $unformatted_value_monto = $this->monto;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_dscto = $this->dscto;
   $unformatted_value_total = $this->total;
   $unformatted_value_v_pagado = $this->v_pagado;
   $unformatted_value_v_cambio = $this->v_cambio;
   $unformatted_value_iva_porcentaje = $this->iva_porcentaje;
   $unformatted_value_cantidad = $this->cantidad;
   $unformatted_value_max_dscto = $this->max_dscto;
   $unformatted_value_tipo_vehiculo = $this->tipo_vehiculo;

   $nm_comando = "SELECT id_factp, concat(prefijo,' - ', 			CASE 				WHEN res_electronica = 1 THEN 'ELECTRONICA' 				WHEN res_electronica = 2 THEN 'POS' 				WHEN res_electronica = 4 THEN 'PAPEL' 				ELSE 'COMPUTADOR' 			END ) FROM factura_parametros  WHERE idcentrocosto IN (0," . $_SESSION['usr_centrocostos'] . ") ORDER BY id_factp";

   $this->cliente = $old_value_cliente;
   $this->monto = $old_value_monto;
   $this->iva = $old_value_iva;
   $this->dscto = $old_value_dscto;
   $this->total = $old_value_total;
   $this->v_pagado = $old_value_v_pagado;
   $this->v_cambio = $old_value_v_cambio;
   $this->iva_porcentaje = $old_value_iva_porcentaje;
   $this->cantidad = $old_value_cantidad;
   $this->max_dscto = $old_value_max_dscto;
   $this->tipo_vehiculo = $old_value_tipo_vehiculo;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo']['Lookup_resolucion_venta'][] = $rs->fields[0];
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
   $resolucion_venta_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->resolucion_venta_1))
          {
              foreach ($this->resolucion_venta_1 as $tmp_resolucion_venta)
              {
                  if (trim($tmp_resolucion_venta) === trim($cadaselect[1])) { $resolucion_venta_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->resolucion_venta) === trim($cadaselect[1])) { $resolucion_venta_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="resolucion_venta" value="<?php echo $this->form_encode_input($resolucion_venta) . "\">" . $resolucion_venta_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_resolucion_venta();
   $x = 0 ; 
   $resolucion_venta_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->resolucion_venta_1))
          {
              foreach ($this->resolucion_venta_1 as $tmp_resolucion_venta)
              {
                  if (trim($tmp_resolucion_venta) === trim($cadaselect[1])) { $resolucion_venta_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->resolucion_venta) === trim($cadaselect[1])) { $resolucion_venta_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($resolucion_venta_look))
          {
              $resolucion_venta_look = $this->resolucion_venta;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_resolucion_venta\" class=\"css_resolucion_venta_line\" style=\"" .  $sStyleReadLab_resolucion_venta . "\">" . $this->form_format_readonly("resolucion_venta", $this->form_encode_input($resolucion_venta_look)) . "</span><span id=\"id_read_off_resolucion_venta\" class=\"css_read_off_resolucion_venta\" style=\"white-space: nowrap; " . $sStyleReadInp_resolucion_venta . "\">";
   echo " <span id=\"idAjaxSelect_resolucion_venta\"><select class=\"sc-js-input scFormObjectOdd css_resolucion_venta_obj\" style=\"\" id=\"id_sc_field_resolucion_venta\" name=\"resolucion_venta\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo']['Lookup_resolucion_venta'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->resolucion_venta) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->resolucion_venta)) 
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





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_resolucion_venta_dumb = ('' == $sStyleHidden_resolucion_venta) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_resolucion_venta_dumb" style="<?php echo $sStyleHidden_resolucion_venta_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   <td width="50%" height="">
   <a name="bloco_1"></a>
<div id="div_hidden_bloco_1"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_1" class="scFormTable" width="100%" style="height: 100%;">   <tr>


    <TD colspan="2" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf1\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>CALCULOS<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['tiempo_tra']))
    {
        $this->nm_new_label['tiempo_tra'] = "Tiempo Transcurrido";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tiempo_tra = $this->tiempo_tra;
   $sStyleHidden_tiempo_tra = '';
   if (isset($this->nmgp_cmp_hidden['tiempo_tra']) && $this->nmgp_cmp_hidden['tiempo_tra'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tiempo_tra']);
       $sStyleHidden_tiempo_tra = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tiempo_tra = 'display: none;';
   $sStyleReadInp_tiempo_tra = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tiempo_tra']) && $this->nmgp_cmp_readonly['tiempo_tra'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tiempo_tra']);
       $sStyleReadLab_tiempo_tra = '';
       $sStyleReadInp_tiempo_tra = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tiempo_tra']) && $this->nmgp_cmp_hidden['tiempo_tra'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="tiempo_tra" value="<?php echo $this->form_encode_input($tiempo_tra) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tiempo_tra_line" id="hidden_field_data_tiempo_tra" style="<?php echo $sStyleHidden_tiempo_tra; ?>"> <span class="scFormLabelOddFormat css_tiempo_tra_label"><span id="id_label_tiempo_tra"><?php echo $this->nm_new_label['tiempo_tra']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tiempo_tra"]) &&  $this->nmgp_cmp_readonly["tiempo_tra"] == "on") { 

 ?>
<input type="hidden" name="tiempo_tra" value="<?php echo $this->form_encode_input($tiempo_tra) . "\">" . $tiempo_tra . ""; ?>
<?php } else { ?>
<span id="id_read_on_tiempo_tra" class="sc-ui-readonly-tiempo_tra css_tiempo_tra_line" style="<?php echo $sStyleReadLab_tiempo_tra; ?>"><?php echo $this->form_format_readonly("tiempo_tra", $this->tiempo_tra); ?></span><span id="id_read_off_tiempo_tra" class="css_read_off_tiempo_tra" style="white-space: nowrap;<?php echo $sStyleReadInp_tiempo_tra; ?>">
 <input class="sc-js-input scFormObjectOdd css_tiempo_tra_obj" style="" id="id_sc_field_tiempo_tra" type=text name="tiempo_tra" value="<?php echo $this->form_encode_input($tiempo_tra) ?>"
 size=10 maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
 </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['monto']))
    {
        $this->nm_new_label['monto'] = "Subtotal";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $monto = $this->monto;
   $sStyleHidden_monto = '';
   if (isset($this->nmgp_cmp_hidden['monto']) && $this->nmgp_cmp_hidden['monto'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['monto']);
       $sStyleHidden_monto = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_monto = 'display: none;';
   $sStyleReadInp_monto = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['monto']) && $this->nmgp_cmp_readonly['monto'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['monto']);
       $sStyleReadLab_monto = '';
       $sStyleReadInp_monto = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['monto']) && $this->nmgp_cmp_hidden['monto'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="monto" value="<?php echo $this->form_encode_input($monto) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_monto_line" id="hidden_field_data_monto" style="<?php echo $sStyleHidden_monto; ?>"> <span class="scFormLabelOddFormat css_monto_label"><span id="id_label_monto"><?php echo $this->nm_new_label['monto']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["monto"]) &&  $this->nmgp_cmp_readonly["monto"] == "on") { 

 ?>
<input type="hidden" name="monto" value="<?php echo $this->form_encode_input($monto) . "\">" . $monto . ""; ?>
<?php } else { ?>
<span id="id_read_on_monto" class="sc-ui-readonly-monto css_monto_line" style="<?php echo $sStyleReadLab_monto; ?>"><?php echo $this->form_format_readonly("monto", $this->monto); ?></span><span id="id_read_off_monto" class="css_read_off_monto" style="white-space: nowrap;<?php echo $sStyleReadInp_monto; ?>">
 <input class="sc-js-input scFormObjectOdd css_monto_obj" style="" id="id_sc_field_monto" type=text name="monto" value="<?php echo $this->form_encode_input($monto) ?>"
 size=10 alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['monto']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['monto']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['monto']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: true, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['monto']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_tiempo_tra_dumb = ('' == $sStyleHidden_tiempo_tra) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_tiempo_tra_dumb" style="<?php echo $sStyleHidden_tiempo_tra_dumb; ?>"></TD>
<?php $sStyleHidden_monto_dumb = ('' == $sStyleHidden_monto) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_monto_dumb" style="<?php echo $sStyleHidden_monto_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['tipo_tarifa']))
   {
       $this->nm_new_label['tipo_tarifa'] = "Tipo de tarifa";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tipo_tarifa = $this->tipo_tarifa;
   $sStyleHidden_tipo_tarifa = '';
   if (isset($this->nmgp_cmp_hidden['tipo_tarifa']) && $this->nmgp_cmp_hidden['tipo_tarifa'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tipo_tarifa']);
       $sStyleHidden_tipo_tarifa = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tipo_tarifa = 'display: none;';
   $sStyleReadInp_tipo_tarifa = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tipo_tarifa']) && $this->nmgp_cmp_readonly['tipo_tarifa'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tipo_tarifa']);
       $sStyleReadLab_tipo_tarifa = '';
       $sStyleReadInp_tipo_tarifa = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tipo_tarifa']) && $this->nmgp_cmp_hidden['tipo_tarifa'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="tipo_tarifa" value="<?php echo $this->form_encode_input($this->tipo_tarifa) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tipo_tarifa_line" id="hidden_field_data_tipo_tarifa" style="<?php echo $sStyleHidden_tipo_tarifa; ?>"> <span class="scFormLabelOddFormat css_tipo_tarifa_label"><span id="id_label_tipo_tarifa"><?php echo $this->nm_new_label['tipo_tarifa']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_tarifa"]) &&  $this->nmgp_cmp_readonly["tipo_tarifa"] == "on") { 

$tipo_tarifa_look = "";
 if ($this->tipo_tarifa == "1") { $tipo_tarifa_look .= "Hora" ;} 
 if ($this->tipo_tarifa == "2") { $tipo_tarifa_look .= "Día" ;} 
 if (empty($tipo_tarifa_look)) { $tipo_tarifa_look = $this->tipo_tarifa; }
?>
<input type="hidden" name="tipo_tarifa" value="<?php echo $this->form_encode_input($tipo_tarifa) . "\">" . $tipo_tarifa_look . ""; ?>
<?php } else { ?>
<?php

$tipo_tarifa_look = "";
 if ($this->tipo_tarifa == "1") { $tipo_tarifa_look .= "Hora" ;} 
 if ($this->tipo_tarifa == "2") { $tipo_tarifa_look .= "Día" ;} 
 if (empty($tipo_tarifa_look)) { $tipo_tarifa_look = $this->tipo_tarifa; }
?>
<span id="id_read_on_tipo_tarifa" class="css_tipo_tarifa_line"  style="<?php echo $sStyleReadLab_tipo_tarifa; ?>"><?php echo $this->form_format_readonly("tipo_tarifa", $this->form_encode_input($tipo_tarifa_look)); ?></span><span id="id_read_off_tipo_tarifa" class="css_read_off_tipo_tarifa" style="white-space: nowrap; <?php echo $sStyleReadInp_tipo_tarifa; ?>">
 <span id="idAjaxSelect_tipo_tarifa"><select class="sc-js-input scFormObjectOdd css_tipo_tarifa_obj" style="" id="id_sc_field_tipo_tarifa" name="tipo_tarifa" size="1" alt="{type: 'select', enterTab: true}">
 <option  value="1" <?php  if ($this->tipo_tarifa == "1") { echo " selected" ;} ?>>Hora</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo']['Lookup_tipo_tarifa'][] = '1'; ?>
 <option  value="2" <?php  if ($this->tipo_tarifa == "2") { echo " selected" ;} ?>>Día</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo']['Lookup_tipo_tarifa'][] = '2'; ?>
 </select></span>
</span><?php  }?>
 </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['iva']))
    {
        $this->nm_new_label['iva'] = "IVA";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $iva = $this->iva;
   $sStyleHidden_iva = '';
   if (isset($this->nmgp_cmp_hidden['iva']) && $this->nmgp_cmp_hidden['iva'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['iva']);
       $sStyleHidden_iva = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_iva = 'display: none;';
   $sStyleReadInp_iva = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['iva']) && $this->nmgp_cmp_readonly['iva'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['iva']);
       $sStyleReadLab_iva = '';
       $sStyleReadInp_iva = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['iva']) && $this->nmgp_cmp_hidden['iva'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="iva" value="<?php echo $this->form_encode_input($iva) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_iva_line" id="hidden_field_data_iva" style="<?php echo $sStyleHidden_iva; ?>"> <span class="scFormLabelOddFormat css_iva_label"><span id="id_label_iva"><?php echo $this->nm_new_label['iva']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["iva"]) &&  $this->nmgp_cmp_readonly["iva"] == "on") { 

 ?>
<input type="hidden" name="iva" value="<?php echo $this->form_encode_input($iva) . "\">" . $iva . ""; ?>
<?php } else { ?>
<span id="id_read_on_iva" class="sc-ui-readonly-iva css_iva_line" style="<?php echo $sStyleReadLab_iva; ?>"><?php echo $this->form_format_readonly("iva", $this->iva); ?></span><span id="id_read_off_iva" class="css_read_off_iva" style="white-space: nowrap;<?php echo $sStyleReadInp_iva; ?>">
 <input class="sc-js-input scFormObjectOdd css_iva_obj" style="" id="id_sc_field_iva" type=text name="iva" value="<?php echo $this->form_encode_input($iva) ?>"
 size=10 alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['iva']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['iva']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['iva']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: true, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['iva']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_tipo_tarifa_dumb = ('' == $sStyleHidden_tipo_tarifa) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_tipo_tarifa_dumb" style="<?php echo $sStyleHidden_tipo_tarifa_dumb; ?>"></TD>
<?php $sStyleHidden_iva_dumb = ('' == $sStyleHidden_iva) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_iva_dumb" style="<?php echo $sStyleHidden_iva_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['dscto']))
    {
        $this->nm_new_label['dscto'] = "Descuento";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $dscto = $this->dscto;
   $sStyleHidden_dscto = '';
   if (isset($this->nmgp_cmp_hidden['dscto']) && $this->nmgp_cmp_hidden['dscto'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['dscto']);
       $sStyleHidden_dscto = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_dscto = 'display: none;';
   $sStyleReadInp_dscto = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['dscto']) && $this->nmgp_cmp_readonly['dscto'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['dscto']);
       $sStyleReadLab_dscto = '';
       $sStyleReadInp_dscto = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['dscto']) && $this->nmgp_cmp_hidden['dscto'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="dscto" value="<?php echo $this->form_encode_input($dscto) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_dscto_line" id="hidden_field_data_dscto" style="<?php echo $sStyleHidden_dscto; ?>"> <span class="scFormLabelOddFormat css_dscto_label"><span id="id_label_dscto"><?php echo $this->nm_new_label['dscto']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["dscto"]) &&  $this->nmgp_cmp_readonly["dscto"] == "on") { 

 ?>
<input type="hidden" name="dscto" value="<?php echo $this->form_encode_input($dscto) . "\">" . $dscto . ""; ?>
<?php } else { ?>
<span id="id_read_on_dscto" class="sc-ui-readonly-dscto css_dscto_line" style="<?php echo $sStyleReadLab_dscto; ?>"><?php echo $this->form_format_readonly("dscto", $this->dscto); ?></span><span id="id_read_off_dscto" class="css_read_off_dscto" style="white-space: nowrap;<?php echo $sStyleReadInp_dscto; ?>">
 <input class="sc-js-input scFormObjectOdd css_dscto_obj" style="" id="id_sc_field_dscto" type=text name="dscto" value="<?php echo $this->form_encode_input($dscto) ?>"
 size=10 alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['dscto']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['dscto']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['dscto']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['dscto']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
 </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['total']))
    {
        $this->nm_new_label['total'] = "TOTAL";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $total = $this->total;
   $sStyleHidden_total = '';
   if (isset($this->nmgp_cmp_hidden['total']) && $this->nmgp_cmp_hidden['total'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['total']);
       $sStyleHidden_total = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_total = 'display: none;';
   $sStyleReadInp_total = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['total']) && $this->nmgp_cmp_readonly['total'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['total']);
       $sStyleReadLab_total = '';
       $sStyleReadInp_total = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['total']) && $this->nmgp_cmp_hidden['total'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="total" value="<?php echo $this->form_encode_input($total) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_total_line" id="hidden_field_data_total" style="<?php echo $sStyleHidden_total; ?>"> <span class="scFormLabelOddFormat css_total_label"><span id="id_label_total"><?php echo $this->nm_new_label['total']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["total"]) &&  $this->nmgp_cmp_readonly["total"] == "on") { 

 ?>
<input type="hidden" name="total" value="<?php echo $this->form_encode_input($total) . "\">" . $total . ""; ?>
<?php } else { ?>
<span id="id_read_on_total" class="sc-ui-readonly-total css_total_line" style="<?php echo $sStyleReadLab_total; ?>"><?php echo $this->form_format_readonly("total", $this->total); ?></span><span id="id_read_off_total" class="css_read_off_total" style="white-space: nowrap;<?php echo $sStyleReadInp_total; ?>">
 <input class="sc-js-input scFormObjectOdd css_total_obj" style="" id="id_sc_field_total" type=text name="total" value="<?php echo $this->form_encode_input($total) ?>"
 size=10 alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['total']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['total']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['total']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: true, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['total']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_dscto_dumb = ('' == $sStyleHidden_dscto) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_dscto_dumb" style="<?php echo $sStyleHidden_dscto_dumb; ?>"></TD>
<?php $sStyleHidden_total_dumb = ('' == $sStyleHidden_total) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_total_dumb" style="<?php echo $sStyleHidden_total_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['v_pagado']))
    {
        $this->nm_new_label['v_pagado'] = "Valor Pagado";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $v_pagado = $this->v_pagado;
   $sStyleHidden_v_pagado = '';
   if (isset($this->nmgp_cmp_hidden['v_pagado']) && $this->nmgp_cmp_hidden['v_pagado'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['v_pagado']);
       $sStyleHidden_v_pagado = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_v_pagado = 'display: none;';
   $sStyleReadInp_v_pagado = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['v_pagado']) && $this->nmgp_cmp_readonly['v_pagado'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['v_pagado']);
       $sStyleReadLab_v_pagado = '';
       $sStyleReadInp_v_pagado = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['v_pagado']) && $this->nmgp_cmp_hidden['v_pagado'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="v_pagado" value="<?php echo $this->form_encode_input($v_pagado) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_v_pagado_line" id="hidden_field_data_v_pagado" style="<?php echo $sStyleHidden_v_pagado; ?>"> <span class="scFormLabelOddFormat css_v_pagado_label"><span id="id_label_v_pagado"><?php echo $this->nm_new_label['v_pagado']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo']['php_cmp_required']['v_pagado']) || $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo']['php_cmp_required']['v_pagado'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["v_pagado"]) &&  $this->nmgp_cmp_readonly["v_pagado"] == "on") { 

 ?>
<input type="hidden" name="v_pagado" value="<?php echo $this->form_encode_input($v_pagado) . "\">" . $v_pagado . ""; ?>
<?php } else { ?>
<span id="id_read_on_v_pagado" class="sc-ui-readonly-v_pagado css_v_pagado_line" style="<?php echo $sStyleReadLab_v_pagado; ?>"><?php echo $this->form_format_readonly("v_pagado", $this->v_pagado); ?></span><span id="id_read_off_v_pagado" class="css_read_off_v_pagado" style="white-space: nowrap;<?php echo $sStyleReadInp_v_pagado; ?>">
 <input class="sc-js-input scFormObjectOdd css_v_pagado_obj" style="" id="id_sc_field_v_pagado" type=text name="v_pagado" value="<?php echo $this->form_encode_input($v_pagado) ?>"
 size=10 alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['v_pagado']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['v_pagado']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['v_pagado']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: true, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['v_pagado']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
 </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['v_cambio']))
    {
        $this->nm_new_label['v_cambio'] = "Cambio";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $v_cambio = $this->v_cambio;
   $sStyleHidden_v_cambio = '';
   if (isset($this->nmgp_cmp_hidden['v_cambio']) && $this->nmgp_cmp_hidden['v_cambio'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['v_cambio']);
       $sStyleHidden_v_cambio = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_v_cambio = 'display: none;';
   $sStyleReadInp_v_cambio = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['v_cambio']) && $this->nmgp_cmp_readonly['v_cambio'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['v_cambio']);
       $sStyleReadLab_v_cambio = '';
       $sStyleReadInp_v_cambio = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['v_cambio']) && $this->nmgp_cmp_hidden['v_cambio'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="v_cambio" value="<?php echo $this->form_encode_input($v_cambio) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_v_cambio_line" id="hidden_field_data_v_cambio" style="<?php echo $sStyleHidden_v_cambio; ?>"> <span class="scFormLabelOddFormat css_v_cambio_label"><span id="id_label_v_cambio"><?php echo $this->nm_new_label['v_cambio']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["v_cambio"]) &&  $this->nmgp_cmp_readonly["v_cambio"] == "on") { 

 ?>
<input type="hidden" name="v_cambio" value="<?php echo $this->form_encode_input($v_cambio) . "\">" . $v_cambio . ""; ?>
<?php } else { ?>
<span id="id_read_on_v_cambio" class="sc-ui-readonly-v_cambio css_v_cambio_line" style="<?php echo $sStyleReadLab_v_cambio; ?>"><?php echo $this->form_format_readonly("v_cambio", $this->v_cambio); ?></span><span id="id_read_off_v_cambio" class="css_read_off_v_cambio" style="white-space: nowrap;<?php echo $sStyleReadInp_v_cambio; ?>">
 <input class="sc-js-input scFormObjectOdd css_v_cambio_obj" style="" id="id_sc_field_v_cambio" type=text name="v_cambio" value="<?php echo $this->form_encode_input($v_cambio) ?>"
 size=10 alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['v_cambio']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['v_cambio']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['v_cambio']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: true, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['v_cambio']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_v_pagado_dumb = ('' == $sStyleHidden_v_pagado) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_v_pagado_dumb" style="<?php echo $sStyleHidden_v_pagado_dumb; ?>"></TD>
<?php $sStyleHidden_v_cambio_dumb = ('' == $sStyleHidden_v_cambio) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_v_cambio_dumb" style="<?php echo $sStyleHidden_v_cambio_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['referencia_anter']))
    {
        $this->nm_new_label['referencia_anter'] = "referencia_anter";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $referencia_anter = $this->referencia_anter;
   if (!isset($this->nmgp_cmp_hidden['referencia_anter']))
   {
       $this->nmgp_cmp_hidden['referencia_anter'] = 'off';
   }
   $sStyleHidden_referencia_anter = '';
   if (isset($this->nmgp_cmp_hidden['referencia_anter']) && $this->nmgp_cmp_hidden['referencia_anter'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['referencia_anter']);
       $sStyleHidden_referencia_anter = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_referencia_anter = 'display: none;';
   $sStyleReadInp_referencia_anter = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['referencia_anter']) && $this->nmgp_cmp_readonly['referencia_anter'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['referencia_anter']);
       $sStyleReadLab_referencia_anter = '';
       $sStyleReadInp_referencia_anter = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['referencia_anter']) && $this->nmgp_cmp_hidden['referencia_anter'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="referencia_anter" value="<?php echo $this->form_encode_input($referencia_anter) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_referencia_anter_line" id="hidden_field_data_referencia_anter" style="<?php echo $sStyleHidden_referencia_anter; ?>"> <span class="scFormLabelOddFormat css_referencia_anter_label"><span id="id_label_referencia_anter"><?php echo $this->nm_new_label['referencia_anter']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["referencia_anter"]) &&  $this->nmgp_cmp_readonly["referencia_anter"] == "on") { 

 ?>
<input type="hidden" name="referencia_anter" value="<?php echo $this->form_encode_input($referencia_anter) . "\">" . $referencia_anter . ""; ?>
<?php } else { ?>
<span id="id_read_on_referencia_anter" class="sc-ui-readonly-referencia_anter css_referencia_anter_line" style="<?php echo $sStyleReadLab_referencia_anter; ?>"><?php echo $this->form_format_readonly("referencia_anter", $this->referencia_anter); ?></span><span id="id_read_off_referencia_anter" class="css_read_off_referencia_anter" style="white-space: nowrap;<?php echo $sStyleReadInp_referencia_anter; ?>">
 <input class="sc-js-input scFormObjectOdd css_referencia_anter_obj" style="" id="id_sc_field_referencia_anter" type=text name="referencia_anter" value="<?php echo $this->form_encode_input($referencia_anter) ?>"
 size=10 maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
 </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['iva_porcentaje']))
    {
        $this->nm_new_label['iva_porcentaje'] = "iva_porcentaje";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $iva_porcentaje = $this->iva_porcentaje;
   if (!isset($this->nmgp_cmp_hidden['iva_porcentaje']))
   {
       $this->nmgp_cmp_hidden['iva_porcentaje'] = 'off';
   }
   $sStyleHidden_iva_porcentaje = '';
   if (isset($this->nmgp_cmp_hidden['iva_porcentaje']) && $this->nmgp_cmp_hidden['iva_porcentaje'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['iva_porcentaje']);
       $sStyleHidden_iva_porcentaje = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_iva_porcentaje = 'display: none;';
   $sStyleReadInp_iva_porcentaje = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['iva_porcentaje']) && $this->nmgp_cmp_readonly['iva_porcentaje'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['iva_porcentaje']);
       $sStyleReadLab_iva_porcentaje = '';
       $sStyleReadInp_iva_porcentaje = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['iva_porcentaje']) && $this->nmgp_cmp_hidden['iva_porcentaje'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="iva_porcentaje" value="<?php echo $this->form_encode_input($iva_porcentaje) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_iva_porcentaje_line" id="hidden_field_data_iva_porcentaje" style="<?php echo $sStyleHidden_iva_porcentaje; ?>"> <span class="scFormLabelOddFormat css_iva_porcentaje_label"><span id="id_label_iva_porcentaje"><?php echo $this->nm_new_label['iva_porcentaje']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["iva_porcentaje"]) &&  $this->nmgp_cmp_readonly["iva_porcentaje"] == "on") { 

 ?>
<input type="hidden" name="iva_porcentaje" value="<?php echo $this->form_encode_input($iva_porcentaje) . "\">" . $iva_porcentaje . ""; ?>
<?php } else { ?>
<span id="id_read_on_iva_porcentaje" class="sc-ui-readonly-iva_porcentaje css_iva_porcentaje_line" style="<?php echo $sStyleReadLab_iva_porcentaje; ?>"><?php echo $this->form_format_readonly("iva_porcentaje", $this->iva_porcentaje); ?></span><span id="id_read_off_iva_porcentaje" class="css_read_off_iva_porcentaje" style="white-space: nowrap;<?php echo $sStyleReadInp_iva_porcentaje; ?>">
 <input class="sc-js-input scFormObjectOdd css_iva_porcentaje_obj" style="" id="id_sc_field_iva_porcentaje" type=text name="iva_porcentaje" value="<?php echo $this->form_encode_input($iva_porcentaje) ?>"
 size=10 alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['iva_porcentaje']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['iva_porcentaje']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['iva_porcentaje']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: true, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['iva_porcentaje']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_referencia_anter_dumb = ('' == $sStyleHidden_referencia_anter) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_referencia_anter_dumb" style="<?php echo $sStyleHidden_referencia_anter_dumb; ?>"></TD>
<?php $sStyleHidden_iva_porcentaje_dumb = ('' == $sStyleHidden_iva_porcentaje) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_iva_porcentaje_dumb" style="<?php echo $sStyleHidden_iva_porcentaje_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cantidad']))
    {
        $this->nm_new_label['cantidad'] = "cantidad";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cantidad = $this->cantidad;
   if (!isset($this->nmgp_cmp_hidden['cantidad']))
   {
       $this->nmgp_cmp_hidden['cantidad'] = 'off';
   }
   $sStyleHidden_cantidad = '';
   if (isset($this->nmgp_cmp_hidden['cantidad']) && $this->nmgp_cmp_hidden['cantidad'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cantidad']);
       $sStyleHidden_cantidad = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cantidad = 'display: none;';
   $sStyleReadInp_cantidad = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cantidad']) && $this->nmgp_cmp_readonly['cantidad'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cantidad']);
       $sStyleReadLab_cantidad = '';
       $sStyleReadInp_cantidad = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cantidad']) && $this->nmgp_cmp_hidden['cantidad'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cantidad" value="<?php echo $this->form_encode_input($cantidad) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cantidad_line" id="hidden_field_data_cantidad" style="<?php echo $sStyleHidden_cantidad; ?>"> <span class="scFormLabelOddFormat css_cantidad_label"><span id="id_label_cantidad"><?php echo $this->nm_new_label['cantidad']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cantidad"]) &&  $this->nmgp_cmp_readonly["cantidad"] == "on") { 

 ?>
<input type="hidden" name="cantidad" value="<?php echo $this->form_encode_input($cantidad) . "\">" . $cantidad . ""; ?>
<?php } else { ?>
<span id="id_read_on_cantidad" class="sc-ui-readonly-cantidad css_cantidad_line" style="<?php echo $sStyleReadLab_cantidad; ?>"><?php echo $this->form_format_readonly("cantidad", $this->cantidad); ?></span><span id="id_read_off_cantidad" class="css_read_off_cantidad" style="white-space: nowrap;<?php echo $sStyleReadInp_cantidad; ?>">
 <input class="sc-js-input scFormObjectOdd css_cantidad_obj" style="" id="id_sc_field_cantidad" type=text name="cantidad" value="<?php echo $this->form_encode_input($cantidad) ?>"
 size=10 alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['cantidad']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cantidad']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cantidad']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: true, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cantidad']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
 </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['max_dscto']))
    {
        $this->nm_new_label['max_dscto'] = "max_dscto";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $max_dscto = $this->max_dscto;
   if (!isset($this->nmgp_cmp_hidden['max_dscto']))
   {
       $this->nmgp_cmp_hidden['max_dscto'] = 'off';
   }
   $sStyleHidden_max_dscto = '';
   if (isset($this->nmgp_cmp_hidden['max_dscto']) && $this->nmgp_cmp_hidden['max_dscto'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['max_dscto']);
       $sStyleHidden_max_dscto = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_max_dscto = 'display: none;';
   $sStyleReadInp_max_dscto = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['max_dscto']) && $this->nmgp_cmp_readonly['max_dscto'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['max_dscto']);
       $sStyleReadLab_max_dscto = '';
       $sStyleReadInp_max_dscto = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['max_dscto']) && $this->nmgp_cmp_hidden['max_dscto'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="max_dscto" value="<?php echo $this->form_encode_input($max_dscto) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_max_dscto_line" id="hidden_field_data_max_dscto" style="<?php echo $sStyleHidden_max_dscto; ?>"> <span class="scFormLabelOddFormat css_max_dscto_label"><span id="id_label_max_dscto"><?php echo $this->nm_new_label['max_dscto']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["max_dscto"]) &&  $this->nmgp_cmp_readonly["max_dscto"] == "on") { 

 ?>
<input type="hidden" name="max_dscto" value="<?php echo $this->form_encode_input($max_dscto) . "\">" . $max_dscto . ""; ?>
<?php } else { ?>
<span id="id_read_on_max_dscto" class="sc-ui-readonly-max_dscto css_max_dscto_line" style="<?php echo $sStyleReadLab_max_dscto; ?>"><?php echo $this->form_format_readonly("max_dscto", $this->max_dscto); ?></span><span id="id_read_off_max_dscto" class="css_read_off_max_dscto" style="white-space: nowrap;<?php echo $sStyleReadInp_max_dscto; ?>">
 <input class="sc-js-input scFormObjectOdd css_max_dscto_obj" style="" id="id_sc_field_max_dscto" type=text name="max_dscto" value="<?php echo $this->form_encode_input($max_dscto) ?>"
 size=10 alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['max_dscto']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['max_dscto']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['max_dscto']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: true, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['max_dscto']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_cantidad_dumb = ('' == $sStyleHidden_cantidad) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_cantidad_dumb" style="<?php echo $sStyleHidden_cantidad_dumb; ?>"></TD>
<?php $sStyleHidden_max_dscto_dumb = ('' == $sStyleHidden_max_dscto) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_max_dscto_dumb" style="<?php echo $sStyleHidden_max_dscto_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['tipo_vehiculo']))
    {
        $this->nm_new_label['tipo_vehiculo'] = "tipo_vehiculo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tipo_vehiculo = $this->tipo_vehiculo;
   if (!isset($this->nmgp_cmp_hidden['tipo_vehiculo']))
   {
       $this->nmgp_cmp_hidden['tipo_vehiculo'] = 'off';
   }
   $sStyleHidden_tipo_vehiculo = '';
   if (isset($this->nmgp_cmp_hidden['tipo_vehiculo']) && $this->nmgp_cmp_hidden['tipo_vehiculo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tipo_vehiculo']);
       $sStyleHidden_tipo_vehiculo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tipo_vehiculo = 'display: none;';
   $sStyleReadInp_tipo_vehiculo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tipo_vehiculo']) && $this->nmgp_cmp_readonly['tipo_vehiculo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tipo_vehiculo']);
       $sStyleReadLab_tipo_vehiculo = '';
       $sStyleReadInp_tipo_vehiculo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tipo_vehiculo']) && $this->nmgp_cmp_hidden['tipo_vehiculo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="tipo_vehiculo" value="<?php echo $this->form_encode_input($tipo_vehiculo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tipo_vehiculo_line" id="hidden_field_data_tipo_vehiculo" style="<?php echo $sStyleHidden_tipo_vehiculo; ?>"> <span class="scFormLabelOddFormat css_tipo_vehiculo_label"><span id="id_label_tipo_vehiculo"><?php echo $this->nm_new_label['tipo_vehiculo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_vehiculo"]) &&  $this->nmgp_cmp_readonly["tipo_vehiculo"] == "on") { 

 ?>
<input type="hidden" name="tipo_vehiculo" value="<?php echo $this->form_encode_input($tipo_vehiculo) . "\">" . $tipo_vehiculo . ""; ?>
<?php } else { ?>
<span id="id_read_on_tipo_vehiculo" class="sc-ui-readonly-tipo_vehiculo css_tipo_vehiculo_line" style="<?php echo $sStyleReadLab_tipo_vehiculo; ?>"><?php echo $this->form_format_readonly("tipo_vehiculo", $this->tipo_vehiculo); ?></span><span id="id_read_off_tipo_vehiculo" class="css_read_off_tipo_vehiculo" style="white-space: nowrap;<?php echo $sStyleReadInp_tipo_vehiculo; ?>">
 <input class="sc-js-input scFormObjectOdd css_tipo_vehiculo_obj" style="" id="id_sc_field_tipo_vehiculo" type=text name="tipo_vehiculo" value="<?php echo $this->form_encode_input($tipo_vehiculo) ?>"
 size=10 alt="{datatype: 'integer', maxLength: 20, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['tipo_vehiculo']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['tipo_vehiculo']['symbol_fmt']; ?>, allowNegative: true, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['tipo_vehiculo']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
 </TD>
   <?php }?>

    <TD class="scFormDataOdd" colspan="1" >&nbsp;</TD>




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
  <script>
   function scModalCapture(sUrl)
   {
<?php
   $Parent = ($this->Embutida_call) ? 'parent.' : '';
?>
    <?php echo $Parent ?>tb_show('', sUrl, '');
   }
  </script>

</form> 
<script> 
<?php
  $nm_sc_blocos_da_pag = array(0,1);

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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("control_flota_salida_parqueo");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("control_flota_salida_parqueo");
 parent.scAjaxDetailHeight("control_flota_salida_parqueo", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("control_flota_salida_parqueo", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("control_flota_salida_parqueo", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo']['sc_modal'])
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
	function scBtnFn_reimprimir_ultima_fact() {
		if ($("#sc_reimprimir_ultima_fact_top").length && $("#sc_reimprimir_ultima_fact_top").is(":visible")) {
			sc_btn_reimprimir_ultima_fact()
			 return;
		}
	}
	function scBtnFn_sys_format_ok() {
		if ($("#sub_form_t.sc-unique-btn-1").length && $("#sub_form_t.sc-unique-btn-1").is(":visible")) {
			nm_atualiza('alterar');
			 return;
		}
	}
	function scBtnFn_cancelar_facturacion() {
		if ($("#sc_cancelar_facturacion_top").length && $("#sc_cancelar_facturacion_top").is(":visible")) {
			sc_btn_cancelar_facturacion()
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
$_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo']['buttonStatus'] = $this->nmgp_botoes;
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
