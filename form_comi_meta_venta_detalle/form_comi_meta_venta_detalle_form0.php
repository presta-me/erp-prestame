<?php
class form_comi_meta_venta_detalle_form extends form_comi_meta_venta_detalle_apl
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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmi_title'] . " comi_meta_venta_detalle"); } else { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmu_title'] . " comi_meta_venta_detalle"); } ?></TITLE>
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
if ($this->Embutida_form && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['sc_modal'] && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['sc_redir_atualiz']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['sc_redir_atualiz'] == 'ok')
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>form_comi_meta_venta_detalle/form_comi_meta_venta_detalle_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("form_comi_meta_venta_detalle_sajax_js.php");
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

include_once('form_comi_meta_venta_detalle_jquery.php');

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

  addAutocomplete(this);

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

 function addAutocomplete(elem) {

  var iSeq_item_articulo_id_ = $(".sc-ui-autocomp-item_articulo_id_", elem).attr("id").substr(23);

  $(".sc-ui-autocomp-item_articulo_id_", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "item_articulo_id_" != sId ? sId.substr(17) : "";
   if ("" == $(this).val()) {
    $("#id_sc_field_" + sId).val("");
   }
   scEventControl_data[sId]["autocomp"] = false;
  }).on("keydown", function(e) {
   if(e.keyCode == $.ui.keyCode.TAB && $(".ui-autocomplete").filter(":visible").length) {
    e.keyCode = $.ui.keyCode.DOWN;
    $(this).trigger(e);
    e.keyCode = $.ui.keyCode.ENTER;
    $(this).trigger(e);
   }
  }).select2({
   minimumInputLength: 1,
   language: {
    inputTooShort: function() {
     return "<?php echo sprintf($this->Ini->Nm_lang['lang_autocomp_tooshort'], 1) ?>";
    },
    noResults: function() {
     return "<?php echo $this->Ini->Nm_lang['lang_autocomp_notfound'] ?>";
    },
    searching: function() {
     return "<?php echo $this->Ini->Nm_lang['lang_autocomp_searching'] ?>";
    }
   },
   width: "150px",
   ajax: {
    url: "form_comi_meta_venta_detalle.php",
    dataType: "json",
    processResults: function (data) {
      if (data == "ss_time_out") {
          nm_move('novo');
      }
      return data;
    },
    data: function (params) {
     var query = {
      term: params.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_item_articulo_id_",
      script_case_init: document.F2.script_case_init.value
     }
     return query;
    }
   }
  }).on("change", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("change");
  }).on("select2:open", function(e) {
   var sId = $(this).attr("id").substr(6), sRow = "item_articulo_id_" != sId ? sId.substr(17) : "";
   sc_form_comi_meta_venta_detalle_item_articulo_id__onfocus("id_sc_field_" + sId, sRow);
  }).on("select2:close", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("blur");
  }).on("select2:select", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).val(e.params.data.id);
  });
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
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['recarga'];
}
if ('novo' == $opcao_botoes && $this->Embutida_form)
{
    $opcao_botoes = 'inicio';
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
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
 include_once("form_comi_meta_venta_detalle_js0.php");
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
$_SESSION['scriptcase']['error_span_title']['form_comi_meta_venta_detalle'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['form_comi_meta_venta_detalle'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dashboard_info']['maximized']))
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
        	<td id="lin1_col1" class="scFormHeaderFont"><span><?php if ($this->nmgp_opcao == "novo") { echo "" . $this->Ini->Nm_lang['lang_othr_frmi_title'] . " comi_meta_venta_detalle"; } else { echo "" . $this->Ini->Nm_lang['lang_othr_frmu_title'] . " comi_meta_venta_detalle"; } ?></span></td>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['run_iframe'] != "R")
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
    if ((!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-5", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ((!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-6", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ((!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-7", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['empty_filter'] = true;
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


       if (!$this->Embutida_form && $this->nmgp_opcao != "novo" && $this->nmgp_botoes['delete'] == "on") { $Col_span = " colspan=2"; }
    if (!$this->Embutida_form && $this->nmgp_opcao == "novo") { $Col_span = " colspan=2"; }
 ?>

    <TD class="scFormLabelOddMult" style="display: none;" <?php echo $Col_span ?>> &nbsp; </TD>
   
   <?php if ($this->Embutida_form && $this->nmgp_botoes['insert'] == "on") {?>
    <TD class="scFormLabelOddMult"  width="10">  </TD>
   <?php }?>
   <?php if ($this->Embutida_form && $this->nmgp_botoes['insert'] != "on") {?>
    <TD class="scFormLabelOddMult"  width="10"> &nbsp; </TD>
   <?php }?>
   <?php if (isset($this->nmgp_cmp_hidden['item_grupo_id_']) && $this->nmgp_cmp_hidden['item_grupo_id_'] == 'off') { $sStyleHidden_item_grupo_id_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['item_grupo_id_']) || $this->nmgp_cmp_hidden['item_grupo_id_'] == 'on') {
      if (!isset($this->nm_new_label['item_grupo_id_'])) {
          $this->nm_new_label['item_grupo_id_'] = "Grupos"; } ?>

    <TD class="scFormLabelOddMult css_item_grupo_id__label" id="hidden_field_label_item_grupo_id_" style="<?php echo $sStyleHidden_item_grupo_id_; ?>" > <?php echo $this->nm_new_label['item_grupo_id_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['item_subgrupo_id_']) && $this->nmgp_cmp_hidden['item_subgrupo_id_'] == 'off') { $sStyleHidden_item_subgrupo_id_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['item_subgrupo_id_']) || $this->nmgp_cmp_hidden['item_subgrupo_id_'] == 'on') {
      if (!isset($this->nm_new_label['item_subgrupo_id_'])) {
          $this->nm_new_label['item_subgrupo_id_'] = "Subgrupos"; } ?>

    <TD class="scFormLabelOddMult css_item_subgrupo_id__label" id="hidden_field_label_item_subgrupo_id_" style="<?php echo $sStyleHidden_item_subgrupo_id_; ?>" > <?php echo $this->nm_new_label['item_subgrupo_id_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['item_articulo_id_']) && $this->nmgp_cmp_hidden['item_articulo_id_'] == 'off') { $sStyleHidden_item_articulo_id_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['item_articulo_id_']) || $this->nmgp_cmp_hidden['item_articulo_id_'] == 'on') {
      if (!isset($this->nm_new_label['item_articulo_id_'])) {
          $this->nm_new_label['item_articulo_id_'] = "Artículos"; } ?>

    <TD class="scFormLabelOddMult css_item_articulo_id__label" id="hidden_field_label_item_articulo_id_" style="<?php echo $sStyleHidden_item_articulo_id_; ?>" > <?php echo $this->nm_new_label['item_articulo_id_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['item_marca_id_']) && $this->nmgp_cmp_hidden['item_marca_id_'] == 'off') { $sStyleHidden_item_marca_id_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['item_marca_id_']) || $this->nmgp_cmp_hidden['item_marca_id_'] == 'on') {
      if (!isset($this->nm_new_label['item_marca_id_'])) {
          $this->nm_new_label['item_marca_id_'] = "Marca"; } ?>

    <TD class="scFormLabelOddMult css_item_marca_id__label" id="hidden_field_label_item_marca_id_" style="<?php echo $sStyleHidden_item_marca_id_; ?>" > <?php echo $this->nm_new_label['item_marca_id_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['rango_id_']) && $this->nmgp_cmp_hidden['rango_id_'] == 'off') { $sStyleHidden_rango_id_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['rango_id_']) || $this->nmgp_cmp_hidden['rango_id_'] == 'on') {
      if (!isset($this->nm_new_label['rango_id_'])) {
          $this->nm_new_label['rango_id_'] = "Rango"; } ?>

    <TD class="scFormLabelOddMult css_rango_id__label" id="hidden_field_label_rango_id_" style="<?php echo $sStyleHidden_rango_id_; ?>" > <?php echo $this->nm_new_label['rango_id_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['enero_']) && $this->nmgp_cmp_hidden['enero_'] == 'off') { $sStyleHidden_enero_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['enero_']) || $this->nmgp_cmp_hidden['enero_'] == 'on') {
      if (!isset($this->nm_new_label['enero_'])) {
          $this->nm_new_label['enero_'] = "Enero"; } ?>

    <TD class="scFormLabelOddMult css_enero__label" id="hidden_field_label_enero_" style="<?php echo $sStyleHidden_enero_; ?>" > <?php echo $this->nm_new_label['enero_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['febrero_']) && $this->nmgp_cmp_hidden['febrero_'] == 'off') { $sStyleHidden_febrero_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['febrero_']) || $this->nmgp_cmp_hidden['febrero_'] == 'on') {
      if (!isset($this->nm_new_label['febrero_'])) {
          $this->nm_new_label['febrero_'] = "Febrero"; } ?>

    <TD class="scFormLabelOddMult css_febrero__label" id="hidden_field_label_febrero_" style="<?php echo $sStyleHidden_febrero_; ?>" > <?php echo $this->nm_new_label['febrero_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['marzo_']) && $this->nmgp_cmp_hidden['marzo_'] == 'off') { $sStyleHidden_marzo_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['marzo_']) || $this->nmgp_cmp_hidden['marzo_'] == 'on') {
      if (!isset($this->nm_new_label['marzo_'])) {
          $this->nm_new_label['marzo_'] = "Marzo"; } ?>

    <TD class="scFormLabelOddMult css_marzo__label" id="hidden_field_label_marzo_" style="<?php echo $sStyleHidden_marzo_; ?>" > <?php echo $this->nm_new_label['marzo_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['abril_']) && $this->nmgp_cmp_hidden['abril_'] == 'off') { $sStyleHidden_abril_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['abril_']) || $this->nmgp_cmp_hidden['abril_'] == 'on') {
      if (!isset($this->nm_new_label['abril_'])) {
          $this->nm_new_label['abril_'] = "Abril"; } ?>

    <TD class="scFormLabelOddMult css_abril__label" id="hidden_field_label_abril_" style="<?php echo $sStyleHidden_abril_; ?>" > <?php echo $this->nm_new_label['abril_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['mayo_']) && $this->nmgp_cmp_hidden['mayo_'] == 'off') { $sStyleHidden_mayo_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['mayo_']) || $this->nmgp_cmp_hidden['mayo_'] == 'on') {
      if (!isset($this->nm_new_label['mayo_'])) {
          $this->nm_new_label['mayo_'] = "Mayo"; } ?>

    <TD class="scFormLabelOddMult css_mayo__label" id="hidden_field_label_mayo_" style="<?php echo $sStyleHidden_mayo_; ?>" > <?php echo $this->nm_new_label['mayo_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['junio_']) && $this->nmgp_cmp_hidden['junio_'] == 'off') { $sStyleHidden_junio_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['junio_']) || $this->nmgp_cmp_hidden['junio_'] == 'on') {
      if (!isset($this->nm_new_label['junio_'])) {
          $this->nm_new_label['junio_'] = "Junio"; } ?>

    <TD class="scFormLabelOddMult css_junio__label" id="hidden_field_label_junio_" style="<?php echo $sStyleHidden_junio_; ?>" > <?php echo $this->nm_new_label['junio_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['julio_']) && $this->nmgp_cmp_hidden['julio_'] == 'off') { $sStyleHidden_julio_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['julio_']) || $this->nmgp_cmp_hidden['julio_'] == 'on') {
      if (!isset($this->nm_new_label['julio_'])) {
          $this->nm_new_label['julio_'] = "Julio"; } ?>

    <TD class="scFormLabelOddMult css_julio__label" id="hidden_field_label_julio_" style="<?php echo $sStyleHidden_julio_; ?>" > <?php echo $this->nm_new_label['julio_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['agosto_']) && $this->nmgp_cmp_hidden['agosto_'] == 'off') { $sStyleHidden_agosto_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['agosto_']) || $this->nmgp_cmp_hidden['agosto_'] == 'on') {
      if (!isset($this->nm_new_label['agosto_'])) {
          $this->nm_new_label['agosto_'] = "Agosto"; } ?>

    <TD class="scFormLabelOddMult css_agosto__label" id="hidden_field_label_agosto_" style="<?php echo $sStyleHidden_agosto_; ?>" > <?php echo $this->nm_new_label['agosto_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['septiembre_']) && $this->nmgp_cmp_hidden['septiembre_'] == 'off') { $sStyleHidden_septiembre_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['septiembre_']) || $this->nmgp_cmp_hidden['septiembre_'] == 'on') {
      if (!isset($this->nm_new_label['septiembre_'])) {
          $this->nm_new_label['septiembre_'] = "Septiembre"; } ?>

    <TD class="scFormLabelOddMult css_septiembre__label" id="hidden_field_label_septiembre_" style="<?php echo $sStyleHidden_septiembre_; ?>" > <?php echo $this->nm_new_label['septiembre_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['octubre_']) && $this->nmgp_cmp_hidden['octubre_'] == 'off') { $sStyleHidden_octubre_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['octubre_']) || $this->nmgp_cmp_hidden['octubre_'] == 'on') {
      if (!isset($this->nm_new_label['octubre_'])) {
          $this->nm_new_label['octubre_'] = "Octubre"; } ?>

    <TD class="scFormLabelOddMult css_octubre__label" id="hidden_field_label_octubre_" style="<?php echo $sStyleHidden_octubre_; ?>" > <?php echo $this->nm_new_label['octubre_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['noviembre_']) && $this->nmgp_cmp_hidden['noviembre_'] == 'off') { $sStyleHidden_noviembre_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['noviembre_']) || $this->nmgp_cmp_hidden['noviembre_'] == 'on') {
      if (!isset($this->nm_new_label['noviembre_'])) {
          $this->nm_new_label['noviembre_'] = "Noviembre"; } ?>

    <TD class="scFormLabelOddMult css_noviembre__label" id="hidden_field_label_noviembre_" style="<?php echo $sStyleHidden_noviembre_; ?>" > <?php echo $this->nm_new_label['noviembre_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['diciembre_']) && $this->nmgp_cmp_hidden['diciembre_'] == 'off') { $sStyleHidden_diciembre_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['diciembre_']) || $this->nmgp_cmp_hidden['diciembre_'] == 'on') {
      if (!isset($this->nm_new_label['diciembre_'])) {
          $this->nm_new_label['diciembre_'] = "Diciembre"; } ?>

    <TD class="scFormLabelOddMult css_diciembre__label" id="hidden_field_label_diciembre_" style="<?php echo $sStyleHidden_diciembre_; ?>" > <?php echo $this->nm_new_label['diciembre_'] ?> </TD>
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
   $sc_hidden_no = 1; $sc_hidden_yes = 0;
   if ($Line_Add) 
   { 
       ob_start();
       $iStart = sizeof($this->form_vert_form_comi_meta_venta_detalle);
       $guarda_nmgp_opcao = $this->nmgp_opcao;
       $guarda_form_vert_form_comi_meta_venta_detalle = $this->form_vert_form_comi_meta_venta_detalle;
       $this->nmgp_opcao = 'novo';
   } 
   if ($this->Embutida_form && empty($this->form_vert_form_comi_meta_venta_detalle))
   {
       $sc_seq_vert = 0;
   }
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['id_']))
           {
               $this->nmgp_cmp_readonly['id_'] = 'on';
           }
   foreach ($this->form_vert_form_comi_meta_venta_detalle as $sc_seq_vert => $sc_lixo)
   {
       $this->loadRecordState($sc_seq_vert);
       $this->maestro_id_ = $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['maestro_id_'];
       if (isset($this->Embutida_ronly) && $this->Embutida_ronly && !$Line_Add)
       {
           $this->nmgp_cmp_readonly['item_grupo_id_'] = true;
           $this->nmgp_cmp_readonly['item_subgrupo_id_'] = true;
           $this->nmgp_cmp_readonly['item_articulo_id_'] = true;
           $this->nmgp_cmp_readonly['item_marca_id_'] = true;
           $this->nmgp_cmp_readonly['rango_id_'] = true;
           $this->nmgp_cmp_readonly['enero_'] = true;
           $this->nmgp_cmp_readonly['febrero_'] = true;
           $this->nmgp_cmp_readonly['marzo_'] = true;
           $this->nmgp_cmp_readonly['abril_'] = true;
           $this->nmgp_cmp_readonly['mayo_'] = true;
           $this->nmgp_cmp_readonly['junio_'] = true;
           $this->nmgp_cmp_readonly['julio_'] = true;
           $this->nmgp_cmp_readonly['agosto_'] = true;
           $this->nmgp_cmp_readonly['septiembre_'] = true;
           $this->nmgp_cmp_readonly['octubre_'] = true;
           $this->nmgp_cmp_readonly['noviembre_'] = true;
           $this->nmgp_cmp_readonly['diciembre_'] = true;
           $this->nmgp_cmp_readonly['id_'] = true;
       }
       elseif ($Line_Add)
       {
           if (!isset($this->nmgp_cmp_readonly['item_grupo_id_']) || $this->nmgp_cmp_readonly['item_grupo_id_'] != "on") {$this->nmgp_cmp_readonly['item_grupo_id_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['item_subgrupo_id_']) || $this->nmgp_cmp_readonly['item_subgrupo_id_'] != "on") {$this->nmgp_cmp_readonly['item_subgrupo_id_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['item_articulo_id_']) || $this->nmgp_cmp_readonly['item_articulo_id_'] != "on") {$this->nmgp_cmp_readonly['item_articulo_id_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['item_marca_id_']) || $this->nmgp_cmp_readonly['item_marca_id_'] != "on") {$this->nmgp_cmp_readonly['item_marca_id_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['rango_id_']) || $this->nmgp_cmp_readonly['rango_id_'] != "on") {$this->nmgp_cmp_readonly['rango_id_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['enero_']) || $this->nmgp_cmp_readonly['enero_'] != "on") {$this->nmgp_cmp_readonly['enero_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['febrero_']) || $this->nmgp_cmp_readonly['febrero_'] != "on") {$this->nmgp_cmp_readonly['febrero_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['marzo_']) || $this->nmgp_cmp_readonly['marzo_'] != "on") {$this->nmgp_cmp_readonly['marzo_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['abril_']) || $this->nmgp_cmp_readonly['abril_'] != "on") {$this->nmgp_cmp_readonly['abril_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['mayo_']) || $this->nmgp_cmp_readonly['mayo_'] != "on") {$this->nmgp_cmp_readonly['mayo_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['junio_']) || $this->nmgp_cmp_readonly['junio_'] != "on") {$this->nmgp_cmp_readonly['junio_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['julio_']) || $this->nmgp_cmp_readonly['julio_'] != "on") {$this->nmgp_cmp_readonly['julio_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['agosto_']) || $this->nmgp_cmp_readonly['agosto_'] != "on") {$this->nmgp_cmp_readonly['agosto_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['septiembre_']) || $this->nmgp_cmp_readonly['septiembre_'] != "on") {$this->nmgp_cmp_readonly['septiembre_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['octubre_']) || $this->nmgp_cmp_readonly['octubre_'] != "on") {$this->nmgp_cmp_readonly['octubre_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['noviembre_']) || $this->nmgp_cmp_readonly['noviembre_'] != "on") {$this->nmgp_cmp_readonly['noviembre_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['diciembre_']) || $this->nmgp_cmp_readonly['diciembre_'] != "on") {$this->nmgp_cmp_readonly['diciembre_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['id_']) || $this->nmgp_cmp_readonly['id_'] != "on") {$this->nmgp_cmp_readonly['id_'] = false;}
       }
            if (isset($this->form_vert_form_preenchimento[$sc_seq_vert])) {
              foreach ($this->form_vert_form_preenchimento[$sc_seq_vert] as $sCmpNome => $mCmpVal)
              {
                  eval("\$this->" . $sCmpNome . " = \$mCmpVal;");
              }
            }
        $this->item_grupo_id_ = $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['item_grupo_id_']; 
       $item_grupo_id_ = $this->item_grupo_id_; 
       $sStyleHidden_item_grupo_id_ = '';
       if (isset($sCheckRead_item_grupo_id_))
       {
           unset($sCheckRead_item_grupo_id_);
       }
       if (isset($this->nmgp_cmp_readonly['item_grupo_id_']))
       {
           $sCheckRead_item_grupo_id_ = $this->nmgp_cmp_readonly['item_grupo_id_'];
       }
       if (isset($this->nmgp_cmp_hidden['item_grupo_id_']) && $this->nmgp_cmp_hidden['item_grupo_id_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['item_grupo_id_']);
           $sStyleHidden_item_grupo_id_ = 'display: none;';
       }
       $bTestReadOnly_item_grupo_id_ = true;
       $sStyleReadLab_item_grupo_id_ = 'display: none;';
       $sStyleReadInp_item_grupo_id_ = '';
       if (isset($this->nmgp_cmp_readonly['item_grupo_id_']) && $this->nmgp_cmp_readonly['item_grupo_id_'] == 'on')
       {
           $bTestReadOnly_item_grupo_id_ = false;
           unset($this->nmgp_cmp_readonly['item_grupo_id_']);
           $sStyleReadLab_item_grupo_id_ = '';
           $sStyleReadInp_item_grupo_id_ = 'display: none;';
       }
       $this->item_subgrupo_id_ = $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['item_subgrupo_id_']; 
       $item_subgrupo_id_ = $this->item_subgrupo_id_; 
       $sStyleHidden_item_subgrupo_id_ = '';
       if (isset($sCheckRead_item_subgrupo_id_))
       {
           unset($sCheckRead_item_subgrupo_id_);
       }
       if (isset($this->nmgp_cmp_readonly['item_subgrupo_id_']))
       {
           $sCheckRead_item_subgrupo_id_ = $this->nmgp_cmp_readonly['item_subgrupo_id_'];
       }
       if (isset($this->nmgp_cmp_hidden['item_subgrupo_id_']) && $this->nmgp_cmp_hidden['item_subgrupo_id_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['item_subgrupo_id_']);
           $sStyleHidden_item_subgrupo_id_ = 'display: none;';
       }
       $bTestReadOnly_item_subgrupo_id_ = true;
       $sStyleReadLab_item_subgrupo_id_ = 'display: none;';
       $sStyleReadInp_item_subgrupo_id_ = '';
       if (isset($this->nmgp_cmp_readonly['item_subgrupo_id_']) && $this->nmgp_cmp_readonly['item_subgrupo_id_'] == 'on')
       {
           $bTestReadOnly_item_subgrupo_id_ = false;
           unset($this->nmgp_cmp_readonly['item_subgrupo_id_']);
           $sStyleReadLab_item_subgrupo_id_ = '';
           $sStyleReadInp_item_subgrupo_id_ = 'display: none;';
       }
       $this->item_articulo_id_ = $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['item_articulo_id_']; 
       $item_articulo_id_ = $this->item_articulo_id_; 
       $sStyleHidden_item_articulo_id_ = '';
       if (isset($sCheckRead_item_articulo_id_))
       {
           unset($sCheckRead_item_articulo_id_);
       }
       if (isset($this->nmgp_cmp_readonly['item_articulo_id_']))
       {
           $sCheckRead_item_articulo_id_ = $this->nmgp_cmp_readonly['item_articulo_id_'];
       }
       if (isset($this->nmgp_cmp_hidden['item_articulo_id_']) && $this->nmgp_cmp_hidden['item_articulo_id_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['item_articulo_id_']);
           $sStyleHidden_item_articulo_id_ = 'display: none;';
       }
       $bTestReadOnly_item_articulo_id_ = true;
       $sStyleReadLab_item_articulo_id_ = 'display: none;';
       $sStyleReadInp_item_articulo_id_ = '';
       if (isset($this->nmgp_cmp_readonly['item_articulo_id_']) && $this->nmgp_cmp_readonly['item_articulo_id_'] == 'on')
       {
           $bTestReadOnly_item_articulo_id_ = false;
           unset($this->nmgp_cmp_readonly['item_articulo_id_']);
           $sStyleReadLab_item_articulo_id_ = '';
           $sStyleReadInp_item_articulo_id_ = 'display: none;';
       }
       $this->item_marca_id_ = $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['item_marca_id_']; 
       $item_marca_id_ = $this->item_marca_id_; 
       $sStyleHidden_item_marca_id_ = '';
       if (isset($sCheckRead_item_marca_id_))
       {
           unset($sCheckRead_item_marca_id_);
       }
       if (isset($this->nmgp_cmp_readonly['item_marca_id_']))
       {
           $sCheckRead_item_marca_id_ = $this->nmgp_cmp_readonly['item_marca_id_'];
       }
       if (isset($this->nmgp_cmp_hidden['item_marca_id_']) && $this->nmgp_cmp_hidden['item_marca_id_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['item_marca_id_']);
           $sStyleHidden_item_marca_id_ = 'display: none;';
       }
       $bTestReadOnly_item_marca_id_ = true;
       $sStyleReadLab_item_marca_id_ = 'display: none;';
       $sStyleReadInp_item_marca_id_ = '';
       if (isset($this->nmgp_cmp_readonly['item_marca_id_']) && $this->nmgp_cmp_readonly['item_marca_id_'] == 'on')
       {
           $bTestReadOnly_item_marca_id_ = false;
           unset($this->nmgp_cmp_readonly['item_marca_id_']);
           $sStyleReadLab_item_marca_id_ = '';
           $sStyleReadInp_item_marca_id_ = 'display: none;';
       }
       $this->rango_id_ = $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['rango_id_']; 
       $rango_id_ = $this->rango_id_; 
       $sStyleHidden_rango_id_ = '';
       if (isset($sCheckRead_rango_id_))
       {
           unset($sCheckRead_rango_id_);
       }
       if (isset($this->nmgp_cmp_readonly['rango_id_']))
       {
           $sCheckRead_rango_id_ = $this->nmgp_cmp_readonly['rango_id_'];
       }
       if (isset($this->nmgp_cmp_hidden['rango_id_']) && $this->nmgp_cmp_hidden['rango_id_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['rango_id_']);
           $sStyleHidden_rango_id_ = 'display: none;';
       }
       $bTestReadOnly_rango_id_ = true;
       $sStyleReadLab_rango_id_ = 'display: none;';
       $sStyleReadInp_rango_id_ = '';
       if (isset($this->nmgp_cmp_readonly['rango_id_']) && $this->nmgp_cmp_readonly['rango_id_'] == 'on')
       {
           $bTestReadOnly_rango_id_ = false;
           unset($this->nmgp_cmp_readonly['rango_id_']);
           $sStyleReadLab_rango_id_ = '';
           $sStyleReadInp_rango_id_ = 'display: none;';
       }
       $this->enero_ = $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['enero_']; 
       $enero_ = $this->enero_; 
       $sStyleHidden_enero_ = '';
       if (isset($sCheckRead_enero_))
       {
           unset($sCheckRead_enero_);
       }
       if (isset($this->nmgp_cmp_readonly['enero_']))
       {
           $sCheckRead_enero_ = $this->nmgp_cmp_readonly['enero_'];
       }
       if (isset($this->nmgp_cmp_hidden['enero_']) && $this->nmgp_cmp_hidden['enero_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['enero_']);
           $sStyleHidden_enero_ = 'display: none;';
       }
       $bTestReadOnly_enero_ = true;
       $sStyleReadLab_enero_ = 'display: none;';
       $sStyleReadInp_enero_ = '';
       if (isset($this->nmgp_cmp_readonly['enero_']) && $this->nmgp_cmp_readonly['enero_'] == 'on')
       {
           $bTestReadOnly_enero_ = false;
           unset($this->nmgp_cmp_readonly['enero_']);
           $sStyleReadLab_enero_ = '';
           $sStyleReadInp_enero_ = 'display: none;';
       }
       $this->febrero_ = $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['febrero_']; 
       $febrero_ = $this->febrero_; 
       $sStyleHidden_febrero_ = '';
       if (isset($sCheckRead_febrero_))
       {
           unset($sCheckRead_febrero_);
       }
       if (isset($this->nmgp_cmp_readonly['febrero_']))
       {
           $sCheckRead_febrero_ = $this->nmgp_cmp_readonly['febrero_'];
       }
       if (isset($this->nmgp_cmp_hidden['febrero_']) && $this->nmgp_cmp_hidden['febrero_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['febrero_']);
           $sStyleHidden_febrero_ = 'display: none;';
       }
       $bTestReadOnly_febrero_ = true;
       $sStyleReadLab_febrero_ = 'display: none;';
       $sStyleReadInp_febrero_ = '';
       if (isset($this->nmgp_cmp_readonly['febrero_']) && $this->nmgp_cmp_readonly['febrero_'] == 'on')
       {
           $bTestReadOnly_febrero_ = false;
           unset($this->nmgp_cmp_readonly['febrero_']);
           $sStyleReadLab_febrero_ = '';
           $sStyleReadInp_febrero_ = 'display: none;';
       }
       $this->marzo_ = $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['marzo_']; 
       $marzo_ = $this->marzo_; 
       $sStyleHidden_marzo_ = '';
       if (isset($sCheckRead_marzo_))
       {
           unset($sCheckRead_marzo_);
       }
       if (isset($this->nmgp_cmp_readonly['marzo_']))
       {
           $sCheckRead_marzo_ = $this->nmgp_cmp_readonly['marzo_'];
       }
       if (isset($this->nmgp_cmp_hidden['marzo_']) && $this->nmgp_cmp_hidden['marzo_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['marzo_']);
           $sStyleHidden_marzo_ = 'display: none;';
       }
       $bTestReadOnly_marzo_ = true;
       $sStyleReadLab_marzo_ = 'display: none;';
       $sStyleReadInp_marzo_ = '';
       if (isset($this->nmgp_cmp_readonly['marzo_']) && $this->nmgp_cmp_readonly['marzo_'] == 'on')
       {
           $bTestReadOnly_marzo_ = false;
           unset($this->nmgp_cmp_readonly['marzo_']);
           $sStyleReadLab_marzo_ = '';
           $sStyleReadInp_marzo_ = 'display: none;';
       }
       $this->abril_ = $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['abril_']; 
       $abril_ = $this->abril_; 
       $sStyleHidden_abril_ = '';
       if (isset($sCheckRead_abril_))
       {
           unset($sCheckRead_abril_);
       }
       if (isset($this->nmgp_cmp_readonly['abril_']))
       {
           $sCheckRead_abril_ = $this->nmgp_cmp_readonly['abril_'];
       }
       if (isset($this->nmgp_cmp_hidden['abril_']) && $this->nmgp_cmp_hidden['abril_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['abril_']);
           $sStyleHidden_abril_ = 'display: none;';
       }
       $bTestReadOnly_abril_ = true;
       $sStyleReadLab_abril_ = 'display: none;';
       $sStyleReadInp_abril_ = '';
       if (isset($this->nmgp_cmp_readonly['abril_']) && $this->nmgp_cmp_readonly['abril_'] == 'on')
       {
           $bTestReadOnly_abril_ = false;
           unset($this->nmgp_cmp_readonly['abril_']);
           $sStyleReadLab_abril_ = '';
           $sStyleReadInp_abril_ = 'display: none;';
       }
       $this->mayo_ = $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['mayo_']; 
       $mayo_ = $this->mayo_; 
       $sStyleHidden_mayo_ = '';
       if (isset($sCheckRead_mayo_))
       {
           unset($sCheckRead_mayo_);
       }
       if (isset($this->nmgp_cmp_readonly['mayo_']))
       {
           $sCheckRead_mayo_ = $this->nmgp_cmp_readonly['mayo_'];
       }
       if (isset($this->nmgp_cmp_hidden['mayo_']) && $this->nmgp_cmp_hidden['mayo_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['mayo_']);
           $sStyleHidden_mayo_ = 'display: none;';
       }
       $bTestReadOnly_mayo_ = true;
       $sStyleReadLab_mayo_ = 'display: none;';
       $sStyleReadInp_mayo_ = '';
       if (isset($this->nmgp_cmp_readonly['mayo_']) && $this->nmgp_cmp_readonly['mayo_'] == 'on')
       {
           $bTestReadOnly_mayo_ = false;
           unset($this->nmgp_cmp_readonly['mayo_']);
           $sStyleReadLab_mayo_ = '';
           $sStyleReadInp_mayo_ = 'display: none;';
       }
       $this->junio_ = $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['junio_']; 
       $junio_ = $this->junio_; 
       $sStyleHidden_junio_ = '';
       if (isset($sCheckRead_junio_))
       {
           unset($sCheckRead_junio_);
       }
       if (isset($this->nmgp_cmp_readonly['junio_']))
       {
           $sCheckRead_junio_ = $this->nmgp_cmp_readonly['junio_'];
       }
       if (isset($this->nmgp_cmp_hidden['junio_']) && $this->nmgp_cmp_hidden['junio_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['junio_']);
           $sStyleHidden_junio_ = 'display: none;';
       }
       $bTestReadOnly_junio_ = true;
       $sStyleReadLab_junio_ = 'display: none;';
       $sStyleReadInp_junio_ = '';
       if (isset($this->nmgp_cmp_readonly['junio_']) && $this->nmgp_cmp_readonly['junio_'] == 'on')
       {
           $bTestReadOnly_junio_ = false;
           unset($this->nmgp_cmp_readonly['junio_']);
           $sStyleReadLab_junio_ = '';
           $sStyleReadInp_junio_ = 'display: none;';
       }
       $this->julio_ = $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['julio_']; 
       $julio_ = $this->julio_; 
       $sStyleHidden_julio_ = '';
       if (isset($sCheckRead_julio_))
       {
           unset($sCheckRead_julio_);
       }
       if (isset($this->nmgp_cmp_readonly['julio_']))
       {
           $sCheckRead_julio_ = $this->nmgp_cmp_readonly['julio_'];
       }
       if (isset($this->nmgp_cmp_hidden['julio_']) && $this->nmgp_cmp_hidden['julio_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['julio_']);
           $sStyleHidden_julio_ = 'display: none;';
       }
       $bTestReadOnly_julio_ = true;
       $sStyleReadLab_julio_ = 'display: none;';
       $sStyleReadInp_julio_ = '';
       if (isset($this->nmgp_cmp_readonly['julio_']) && $this->nmgp_cmp_readonly['julio_'] == 'on')
       {
           $bTestReadOnly_julio_ = false;
           unset($this->nmgp_cmp_readonly['julio_']);
           $sStyleReadLab_julio_ = '';
           $sStyleReadInp_julio_ = 'display: none;';
       }
       $this->agosto_ = $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['agosto_']; 
       $agosto_ = $this->agosto_; 
       $sStyleHidden_agosto_ = '';
       if (isset($sCheckRead_agosto_))
       {
           unset($sCheckRead_agosto_);
       }
       if (isset($this->nmgp_cmp_readonly['agosto_']))
       {
           $sCheckRead_agosto_ = $this->nmgp_cmp_readonly['agosto_'];
       }
       if (isset($this->nmgp_cmp_hidden['agosto_']) && $this->nmgp_cmp_hidden['agosto_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['agosto_']);
           $sStyleHidden_agosto_ = 'display: none;';
       }
       $bTestReadOnly_agosto_ = true;
       $sStyleReadLab_agosto_ = 'display: none;';
       $sStyleReadInp_agosto_ = '';
       if (isset($this->nmgp_cmp_readonly['agosto_']) && $this->nmgp_cmp_readonly['agosto_'] == 'on')
       {
           $bTestReadOnly_agosto_ = false;
           unset($this->nmgp_cmp_readonly['agosto_']);
           $sStyleReadLab_agosto_ = '';
           $sStyleReadInp_agosto_ = 'display: none;';
       }
       $this->septiembre_ = $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['septiembre_']; 
       $septiembre_ = $this->septiembre_; 
       $sStyleHidden_septiembre_ = '';
       if (isset($sCheckRead_septiembre_))
       {
           unset($sCheckRead_septiembre_);
       }
       if (isset($this->nmgp_cmp_readonly['septiembre_']))
       {
           $sCheckRead_septiembre_ = $this->nmgp_cmp_readonly['septiembre_'];
       }
       if (isset($this->nmgp_cmp_hidden['septiembre_']) && $this->nmgp_cmp_hidden['septiembre_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['septiembre_']);
           $sStyleHidden_septiembre_ = 'display: none;';
       }
       $bTestReadOnly_septiembre_ = true;
       $sStyleReadLab_septiembre_ = 'display: none;';
       $sStyleReadInp_septiembre_ = '';
       if (isset($this->nmgp_cmp_readonly['septiembre_']) && $this->nmgp_cmp_readonly['septiembre_'] == 'on')
       {
           $bTestReadOnly_septiembre_ = false;
           unset($this->nmgp_cmp_readonly['septiembre_']);
           $sStyleReadLab_septiembre_ = '';
           $sStyleReadInp_septiembre_ = 'display: none;';
       }
       $this->octubre_ = $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['octubre_']; 
       $octubre_ = $this->octubre_; 
       $sStyleHidden_octubre_ = '';
       if (isset($sCheckRead_octubre_))
       {
           unset($sCheckRead_octubre_);
       }
       if (isset($this->nmgp_cmp_readonly['octubre_']))
       {
           $sCheckRead_octubre_ = $this->nmgp_cmp_readonly['octubre_'];
       }
       if (isset($this->nmgp_cmp_hidden['octubre_']) && $this->nmgp_cmp_hidden['octubre_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['octubre_']);
           $sStyleHidden_octubre_ = 'display: none;';
       }
       $bTestReadOnly_octubre_ = true;
       $sStyleReadLab_octubre_ = 'display: none;';
       $sStyleReadInp_octubre_ = '';
       if (isset($this->nmgp_cmp_readonly['octubre_']) && $this->nmgp_cmp_readonly['octubre_'] == 'on')
       {
           $bTestReadOnly_octubre_ = false;
           unset($this->nmgp_cmp_readonly['octubre_']);
           $sStyleReadLab_octubre_ = '';
           $sStyleReadInp_octubre_ = 'display: none;';
       }
       $this->noviembre_ = $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['noviembre_']; 
       $noviembre_ = $this->noviembre_; 
       $sStyleHidden_noviembre_ = '';
       if (isset($sCheckRead_noviembre_))
       {
           unset($sCheckRead_noviembre_);
       }
       if (isset($this->nmgp_cmp_readonly['noviembre_']))
       {
           $sCheckRead_noviembre_ = $this->nmgp_cmp_readonly['noviembre_'];
       }
       if (isset($this->nmgp_cmp_hidden['noviembre_']) && $this->nmgp_cmp_hidden['noviembre_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['noviembre_']);
           $sStyleHidden_noviembre_ = 'display: none;';
       }
       $bTestReadOnly_noviembre_ = true;
       $sStyleReadLab_noviembre_ = 'display: none;';
       $sStyleReadInp_noviembre_ = '';
       if (isset($this->nmgp_cmp_readonly['noviembre_']) && $this->nmgp_cmp_readonly['noviembre_'] == 'on')
       {
           $bTestReadOnly_noviembre_ = false;
           unset($this->nmgp_cmp_readonly['noviembre_']);
           $sStyleReadLab_noviembre_ = '';
           $sStyleReadInp_noviembre_ = 'display: none;';
       }
       $this->diciembre_ = $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['diciembre_']; 
       $diciembre_ = $this->diciembre_; 
       $sStyleHidden_diciembre_ = '';
       if (isset($sCheckRead_diciembre_))
       {
           unset($sCheckRead_diciembre_);
       }
       if (isset($this->nmgp_cmp_readonly['diciembre_']))
       {
           $sCheckRead_diciembre_ = $this->nmgp_cmp_readonly['diciembre_'];
       }
       if (isset($this->nmgp_cmp_hidden['diciembre_']) && $this->nmgp_cmp_hidden['diciembre_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['diciembre_']);
           $sStyleHidden_diciembre_ = 'display: none;';
       }
       $bTestReadOnly_diciembre_ = true;
       $sStyleReadLab_diciembre_ = 'display: none;';
       $sStyleReadInp_diciembre_ = '';
       if (isset($this->nmgp_cmp_readonly['diciembre_']) && $this->nmgp_cmp_readonly['diciembre_'] == 'on')
       {
           $bTestReadOnly_diciembre_ = false;
           unset($this->nmgp_cmp_readonly['diciembre_']);
           $sStyleReadLab_diciembre_ = '';
           $sStyleReadInp_diciembre_ = 'display: none;';
       }
       $this->id_ = $this->form_vert_form_comi_meta_venta_detalle[$sc_seq_vert]['id_']; 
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

       $nm_cor_fun_vert = (isset($nm_cor_fun_vert) && $nm_cor_fun_vert == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
       $nm_img_fun_cel  = (isset($nm_img_fun_cel)  && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);

       $sHideNewLine = '';
?>   
   <tr id="idVertRow<?php echo $sc_seq_vert; ?>"<?php echo $sHideNewLine; ?>>


   
    <TD class="scFormDataOddMult"  id="hidden_field_data_sc_seq<?php echo $sc_seq_vert; ?>"  style="display: none;"> <?php echo $sc_seq_vert; ?> </TD>
   
   <?php if (!$this->Embutida_form && $this->nmgp_opcao != "novo" && $this->nmgp_botoes['delete'] == "on") {?>
    <TD class="scFormDataOddMult" > 
<input type="checkbox" name="sc_check_vert[<?php echo $sc_seq_vert ?>]" value="<?php echo $sc_seq_vert . "\""; if (in_array($sc_seq_vert, $sc_check_excl)) { echo " checked";} ?> onclick="if (this.checked) {sc_quant_excl++; } else {sc_quant_excl--; }" class="sc-js-input" alt="{type: 'checkbox', enterTab: false}"> </TD>
   <?php }?>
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
<?php echo nmButtonOutput($this->arr_buttons, "bmd_novo", "do_ajax_form_comi_meta_venta_detalle_add_new_line(" . $sc_seq_vert . ")", "do_ajax_form_comi_meta_venta_detalle_add_new_line(" . $sc_seq_vert . ")", "sc_new_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php }?>
<?php
  $Style_add_line = (!$Line_Add) ? "display: none" : "";
?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_cancelar", "do_ajax_form_comi_meta_venta_detalle_cancel_insert(" . $sc_seq_vert . ")", "do_ajax_form_comi_meta_venta_detalle_cancel_insert(" . $sc_seq_vert . ")", "sc_canceli_line_" . $sc_seq_vert . "", "", "", "" . $Style_add_line . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_cancelar", "do_ajax_form_comi_meta_venta_detalle_cancel_update(" . $sc_seq_vert . ")", "do_ajax_form_comi_meta_venta_detalle_cancel_update(" . $sc_seq_vert . ")", "sc_cancelu_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 </TD>
   <?php }?>
   <?php if (isset($this->nmgp_cmp_hidden['item_grupo_id_']) && $this->nmgp_cmp_hidden['item_grupo_id_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="item_grupo_id_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($this->item_grupo_id_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_item_grupo_id__line" id="hidden_field_data_item_grupo_id_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_item_grupo_id_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_item_grupo_id__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_item_grupo_id_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["item_grupo_id_"]) &&  $this->nmgp_cmp_readonly["item_grupo_id_"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_grupo_id_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_grupo_id_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_grupo_id_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_grupo_id_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_grupo_id_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_grupo_id_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_grupo_id_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_grupo_id_'] = array(); 
    }

   $old_value_item_articulo_id_ = $this->item_articulo_id_;
   $old_value_enero_ = $this->enero_;
   $old_value_febrero_ = $this->febrero_;
   $old_value_marzo_ = $this->marzo_;
   $old_value_abril_ = $this->abril_;
   $old_value_mayo_ = $this->mayo_;
   $old_value_junio_ = $this->junio_;
   $old_value_julio_ = $this->julio_;
   $old_value_agosto_ = $this->agosto_;
   $old_value_septiembre_ = $this->septiembre_;
   $old_value_octubre_ = $this->octubre_;
   $old_value_noviembre_ = $this->noviembre_;
   $old_value_diciembre_ = $this->diciembre_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();


   $unformatted_value_item_articulo_id_ = $this->item_articulo_id_;
   $unformatted_value_enero_ = $this->enero_;
   $unformatted_value_febrero_ = $this->febrero_;
   $unformatted_value_marzo_ = $this->marzo_;
   $unformatted_value_abril_ = $this->abril_;
   $unformatted_value_mayo_ = $this->mayo_;
   $unformatted_value_junio_ = $this->junio_;
   $unformatted_value_julio_ = $this->julio_;
   $unformatted_value_agosto_ = $this->agosto_;
   $unformatted_value_septiembre_ = $this->septiembre_;
   $unformatted_value_octubre_ = $this->octubre_;
   $unformatted_value_noviembre_ = $this->noviembre_;
   $unformatted_value_diciembre_ = $this->diciembre_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT idgrupo, nombre  FROM grupo WHERE linea_negocio = '" . $_SESSION['linea_negocio_id'] . "'  ORDER BY nombre";

   $this->item_articulo_id_ = $old_value_item_articulo_id_;
   $this->enero_ = $old_value_enero_;
   $this->febrero_ = $old_value_febrero_;
   $this->marzo_ = $old_value_marzo_;
   $this->abril_ = $old_value_abril_;
   $this->mayo_ = $old_value_mayo_;
   $this->junio_ = $old_value_junio_;
   $this->julio_ = $old_value_julio_;
   $this->agosto_ = $old_value_agosto_;
   $this->septiembre_ = $old_value_septiembre_;
   $this->octubre_ = $old_value_octubre_;
   $this->noviembre_ = $old_value_noviembre_;
   $this->diciembre_ = $old_value_diciembre_;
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_grupo_id_'][] = $rs->fields[0];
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
   $item_grupo_id__look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->item_grupo_id__1))
          {
              foreach ($this->item_grupo_id__1 as $tmp_item_grupo_id_)
              {
                  if (trim($tmp_item_grupo_id_) === trim($cadaselect[1])) { $item_grupo_id__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->item_grupo_id_) === trim($cadaselect[1])) { $item_grupo_id__look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="item_grupo_id_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($item_grupo_id_) . "\">" . $item_grupo_id__look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_item_grupo_id_();
   $x = 0 ; 
   $item_grupo_id__look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->item_grupo_id__1))
          {
              foreach ($this->item_grupo_id__1 as $tmp_item_grupo_id_)
              {
                  if (trim($tmp_item_grupo_id_) === trim($cadaselect[1])) { $item_grupo_id__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->item_grupo_id_) === trim($cadaselect[1])) { $item_grupo_id__look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($item_grupo_id__look))
          {
              $item_grupo_id__look = $this->item_grupo_id_;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_item_grupo_id_" . $sc_seq_vert . "\" class=\"css_item_grupo_id__line\" style=\"" .  $sStyleReadLab_item_grupo_id_ . "\">" . $this->form_format_readonly("item_grupo_id_", $this->form_encode_input($item_grupo_id__look)) . "</span><span id=\"id_read_off_item_grupo_id_" . $sc_seq_vert . "\" class=\"css_read_off_item_grupo_id_" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_item_grupo_id_ . "\">";
   echo " <span id=\"idAjaxSelect_item_grupo_id_" .  $sc_seq_vert . "\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOddMult css_item_grupo_id__obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_item_grupo_id_" . $sc_seq_vert . "\" name=\"item_grupo_id_" . $sc_seq_vert . "\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_grupo_id_'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;","Elija una opción") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->item_grupo_id_) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->item_grupo_id_)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_item_grupo_id_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_item_grupo_id_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['item_subgrupo_id_']) && $this->nmgp_cmp_hidden['item_subgrupo_id_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="item_subgrupo_id_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($this->item_subgrupo_id_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_item_subgrupo_id__line" id="hidden_field_data_item_subgrupo_id_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_item_subgrupo_id_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_item_subgrupo_id__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_item_subgrupo_id_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["item_subgrupo_id_"]) &&  $this->nmgp_cmp_readonly["item_subgrupo_id_"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_subgrupo_id_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_subgrupo_id_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_subgrupo_id_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_subgrupo_id_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_subgrupo_id_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_subgrupo_id_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_subgrupo_id_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_subgrupo_id_'] = array(); 
    }

   $old_value_item_articulo_id_ = $this->item_articulo_id_;
   $old_value_enero_ = $this->enero_;
   $old_value_febrero_ = $this->febrero_;
   $old_value_marzo_ = $this->marzo_;
   $old_value_abril_ = $this->abril_;
   $old_value_mayo_ = $this->mayo_;
   $old_value_junio_ = $this->junio_;
   $old_value_julio_ = $this->julio_;
   $old_value_agosto_ = $this->agosto_;
   $old_value_septiembre_ = $this->septiembre_;
   $old_value_octubre_ = $this->octubre_;
   $old_value_noviembre_ = $this->noviembre_;
   $old_value_diciembre_ = $this->diciembre_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();


   $unformatted_value_item_articulo_id_ = $this->item_articulo_id_;
   $unformatted_value_enero_ = $this->enero_;
   $unformatted_value_febrero_ = $this->febrero_;
   $unformatted_value_marzo_ = $this->marzo_;
   $unformatted_value_abril_ = $this->abril_;
   $unformatted_value_mayo_ = $this->mayo_;
   $unformatted_value_junio_ = $this->junio_;
   $unformatted_value_julio_ = $this->julio_;
   $unformatted_value_agosto_ = $this->agosto_;
   $unformatted_value_septiembre_ = $this->septiembre_;
   $unformatted_value_octubre_ = $this->octubre_;
   $unformatted_value_noviembre_ = $this->noviembre_;
   $unformatted_value_diciembre_ = $this->diciembre_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT idsubgrupo, nombre  FROM subgrupo  WHERE linea_negocio = '" . $_SESSION['linea_negocio_id'] . "' ORDER BY nombre";

   $this->item_articulo_id_ = $old_value_item_articulo_id_;
   $this->enero_ = $old_value_enero_;
   $this->febrero_ = $old_value_febrero_;
   $this->marzo_ = $old_value_marzo_;
   $this->abril_ = $old_value_abril_;
   $this->mayo_ = $old_value_mayo_;
   $this->junio_ = $old_value_junio_;
   $this->julio_ = $old_value_julio_;
   $this->agosto_ = $old_value_agosto_;
   $this->septiembre_ = $old_value_septiembre_;
   $this->octubre_ = $old_value_octubre_;
   $this->noviembre_ = $old_value_noviembre_;
   $this->diciembre_ = $old_value_diciembre_;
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_subgrupo_id_'][] = $rs->fields[0];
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
   $item_subgrupo_id__look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->item_subgrupo_id__1))
          {
              foreach ($this->item_subgrupo_id__1 as $tmp_item_subgrupo_id_)
              {
                  if (trim($tmp_item_subgrupo_id_) === trim($cadaselect[1])) { $item_subgrupo_id__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->item_subgrupo_id_) === trim($cadaselect[1])) { $item_subgrupo_id__look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="item_subgrupo_id_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($item_subgrupo_id_) . "\">" . $item_subgrupo_id__look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_item_subgrupo_id_();
   $x = 0 ; 
   $item_subgrupo_id__look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->item_subgrupo_id__1))
          {
              foreach ($this->item_subgrupo_id__1 as $tmp_item_subgrupo_id_)
              {
                  if (trim($tmp_item_subgrupo_id_) === trim($cadaselect[1])) { $item_subgrupo_id__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->item_subgrupo_id_) === trim($cadaselect[1])) { $item_subgrupo_id__look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($item_subgrupo_id__look))
          {
              $item_subgrupo_id__look = $this->item_subgrupo_id_;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_item_subgrupo_id_" . $sc_seq_vert . "\" class=\"css_item_subgrupo_id__line\" style=\"" .  $sStyleReadLab_item_subgrupo_id_ . "\">" . $this->form_format_readonly("item_subgrupo_id_", $this->form_encode_input($item_subgrupo_id__look)) . "</span><span id=\"id_read_off_item_subgrupo_id_" . $sc_seq_vert . "\" class=\"css_read_off_item_subgrupo_id_" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_item_subgrupo_id_ . "\">";
   echo " <span id=\"idAjaxSelect_item_subgrupo_id_" .  $sc_seq_vert . "\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOddMult css_item_subgrupo_id__obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_item_subgrupo_id_" . $sc_seq_vert . "\" name=\"item_subgrupo_id_" . $sc_seq_vert . "\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_subgrupo_id_'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;","Elija una opción") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->item_subgrupo_id_) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->item_subgrupo_id_)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_item_subgrupo_id_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_item_subgrupo_id_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['item_articulo_id_']) && $this->nmgp_cmp_hidden['item_articulo_id_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="item_articulo_id_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($item_articulo_id_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_item_articulo_id__line" id="hidden_field_data_item_articulo_id_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_item_articulo_id_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_item_articulo_id__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_item_articulo_id_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["item_articulo_id_"]) &&  $this->nmgp_cmp_readonly["item_articulo_id_"] == "on") { 

 ?>
<input type="hidden" name="item_articulo_id_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($item_articulo_id_) . "\">" . $item_articulo_id_ . ""; ?>
<?php } else { ?>

<?php
$aRecData['item_articulo_id_'] = $this->item_articulo_id_;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_articulo_id_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_articulo_id_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_articulo_id_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_articulo_id_'] = array(); 
    }

   $old_value_item_articulo_id_ = $this->item_articulo_id_;
   $old_value_enero_ = $this->enero_;
   $old_value_febrero_ = $this->febrero_;
   $old_value_marzo_ = $this->marzo_;
   $old_value_abril_ = $this->abril_;
   $old_value_mayo_ = $this->mayo_;
   $old_value_junio_ = $this->junio_;
   $old_value_julio_ = $this->julio_;
   $old_value_agosto_ = $this->agosto_;
   $old_value_septiembre_ = $this->septiembre_;
   $old_value_octubre_ = $this->octubre_;
   $old_value_noviembre_ = $this->noviembre_;
   $old_value_diciembre_ = $this->diciembre_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();

   $this->item_articulo_id_ = $aRecData['item_articulo_id_'];
   $this->nm_clear_val("item_articulo_id_");
   $aRecData['item_articulo_id_'] = $this->item_articulo_id_;

   $unformatted_value_item_articulo_id_ = $this->item_articulo_id_;
   $unformatted_value_enero_ = $this->enero_;
   $unformatted_value_febrero_ = $this->febrero_;
   $unformatted_value_marzo_ = $this->marzo_;
   $unformatted_value_abril_ = $this->abril_;
   $unformatted_value_mayo_ = $this->mayo_;
   $unformatted_value_junio_ = $this->junio_;
   $unformatted_value_julio_ = $this->julio_;
   $unformatted_value_agosto_ = $this->agosto_;
   $unformatted_value_septiembre_ = $this->septiembre_;
   $unformatted_value_octubre_ = $this->octubre_;
   $unformatted_value_noviembre_ = $this->noviembre_;
   $unformatted_value_diciembre_ = $this->diciembre_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT idarticulo, CONCAT(referencia_anter, ' - ', nombre) FROM articulo WHERE (centrocost = '" . $_SESSION['linea_negocio_id'] . "') AND idarticulo = " . $aRecData['item_articulo_id_'] . " ORDER BY referencia_anter";

   $this->item_articulo_id_ = $old_value_item_articulo_id_;
   $this->enero_ = $old_value_enero_;
   $this->febrero_ = $old_value_febrero_;
   $this->marzo_ = $old_value_marzo_;
   $this->abril_ = $old_value_abril_;
   $this->mayo_ = $old_value_mayo_;
   $this->junio_ = $old_value_junio_;
   $this->julio_ = $old_value_julio_;
   $this->agosto_ = $old_value_agosto_;
   $this->septiembre_ = $old_value_septiembre_;
   $this->octubre_ = $old_value_octubre_;
   $this->noviembre_ = $old_value_noviembre_;
   $this->diciembre_ = $old_value_diciembre_;
   $this->id_ = $old_value_id_;

   if ('' != $aRecData['item_articulo_id_'])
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_articulo_id_'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_item_articulo_id_])) ? $aLookup[0][$unformatted_value_item_articulo_id_] : $this->item_articulo_id_;
$item_articulo_id__look = (isset($aLookup[0][$unformatted_value_item_articulo_id_])) ? $aLookup[0][$unformatted_value_item_articulo_id_] : $this->item_articulo_id_;
?>
<span id="id_read_on_item_articulo_id_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-item_articulo_id_<?php echo $sc_seq_vert ?> css_item_articulo_id__line" style="<?php echo $sStyleReadLab_item_articulo_id_; ?>"><?php echo $this->form_format_readonly("item_articulo_id_", str_replace("<", "&lt;", $item_articulo_id__look)); ?></span><span id="id_read_off_item_articulo_id_<?php echo $sc_seq_vert ?>" class="css_read_off_item_articulo_id_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_item_articulo_id_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_item_articulo_id__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_item_articulo_id_<?php echo $sc_seq_vert ?>" type=text name="item_articulo_id_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($item_articulo_id_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['item_articulo_id_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['item_articulo_id_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['item_articulo_id_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['item_articulo_id_'] = $this->item_articulo_id_;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_articulo_id_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_articulo_id_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_articulo_id_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_articulo_id_'] = array(); 
    }

   $old_value_item_articulo_id_ = $this->item_articulo_id_;
   $old_value_enero_ = $this->enero_;
   $old_value_febrero_ = $this->febrero_;
   $old_value_marzo_ = $this->marzo_;
   $old_value_abril_ = $this->abril_;
   $old_value_mayo_ = $this->mayo_;
   $old_value_junio_ = $this->junio_;
   $old_value_julio_ = $this->julio_;
   $old_value_agosto_ = $this->agosto_;
   $old_value_septiembre_ = $this->septiembre_;
   $old_value_octubre_ = $this->octubre_;
   $old_value_noviembre_ = $this->noviembre_;
   $old_value_diciembre_ = $this->diciembre_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();

   $this->item_articulo_id_ = $aRecData['item_articulo_id_'];
   $this->nm_clear_val("item_articulo_id_");
   $aRecData['item_articulo_id_'] = $this->item_articulo_id_;

   $unformatted_value_item_articulo_id_ = $this->item_articulo_id_;
   $unformatted_value_enero_ = $this->enero_;
   $unformatted_value_febrero_ = $this->febrero_;
   $unformatted_value_marzo_ = $this->marzo_;
   $unformatted_value_abril_ = $this->abril_;
   $unformatted_value_mayo_ = $this->mayo_;
   $unformatted_value_junio_ = $this->junio_;
   $unformatted_value_julio_ = $this->julio_;
   $unformatted_value_agosto_ = $this->agosto_;
   $unformatted_value_septiembre_ = $this->septiembre_;
   $unformatted_value_octubre_ = $this->octubre_;
   $unformatted_value_noviembre_ = $this->noviembre_;
   $unformatted_value_diciembre_ = $this->diciembre_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT idarticulo, CONCAT(referencia_anter, ' - ', nombre) FROM articulo WHERE (centrocost = '" . $_SESSION['linea_negocio_id'] . "') AND idarticulo = " . $aRecData['item_articulo_id_'] . " ORDER BY referencia_anter";

   $this->item_articulo_id_ = $old_value_item_articulo_id_;
   $this->enero_ = $old_value_enero_;
   $this->febrero_ = $old_value_febrero_;
   $this->marzo_ = $old_value_marzo_;
   $this->abril_ = $old_value_abril_;
   $this->mayo_ = $old_value_mayo_;
   $this->junio_ = $old_value_junio_;
   $this->julio_ = $old_value_julio_;
   $this->agosto_ = $old_value_agosto_;
   $this->septiembre_ = $old_value_septiembre_;
   $this->octubre_ = $old_value_octubre_;
   $this->noviembre_ = $old_value_noviembre_;
   $this->diciembre_ = $old_value_diciembre_;
   $this->id_ = $old_value_id_;

   if ('' != $aRecData['item_articulo_id_'])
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_articulo_id_'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_item_articulo_id_])) ? $aLookup[0][$unformatted_value_item_articulo_id_] : '';
$item_articulo_id__look = (isset($aLookup[0][$unformatted_value_item_articulo_id_])) ? $aLookup[0][$unformatted_value_item_articulo_id_] : '';
?>
<select id="id_ac_item_articulo_id_<?php echo $sc_seq_vert; ?>" class="scFormObjectOddMult sc-ui-autocomp-item_articulo_id_ css_item_articulo_id__obj"><?php if ('' != $unformatted_value_item_articulo_id_) { ?><option value="<?php echo $unformatted_value_item_articulo_id_ ?>" selected><?php echo $sAutocompValue ?></option><?php } ?></select></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_item_articulo_id_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_item_articulo_id_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['item_marca_id_']) && $this->nmgp_cmp_hidden['item_marca_id_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="item_marca_id_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($this->item_marca_id_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_item_marca_id__line" id="hidden_field_data_item_marca_id_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_item_marca_id_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_item_marca_id__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_item_marca_id_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["item_marca_id_"]) &&  $this->nmgp_cmp_readonly["item_marca_id_"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_marca_id_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_marca_id_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_marca_id_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_marca_id_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_marca_id_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_marca_id_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_marca_id_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_marca_id_'] = array(); 
    }

   $old_value_item_articulo_id_ = $this->item_articulo_id_;
   $old_value_enero_ = $this->enero_;
   $old_value_febrero_ = $this->febrero_;
   $old_value_marzo_ = $this->marzo_;
   $old_value_abril_ = $this->abril_;
   $old_value_mayo_ = $this->mayo_;
   $old_value_junio_ = $this->junio_;
   $old_value_julio_ = $this->julio_;
   $old_value_agosto_ = $this->agosto_;
   $old_value_septiembre_ = $this->septiembre_;
   $old_value_octubre_ = $this->octubre_;
   $old_value_noviembre_ = $this->noviembre_;
   $old_value_diciembre_ = $this->diciembre_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();


   $unformatted_value_item_articulo_id_ = $this->item_articulo_id_;
   $unformatted_value_enero_ = $this->enero_;
   $unformatted_value_febrero_ = $this->febrero_;
   $unformatted_value_marzo_ = $this->marzo_;
   $unformatted_value_abril_ = $this->abril_;
   $unformatted_value_mayo_ = $this->mayo_;
   $unformatted_value_junio_ = $this->junio_;
   $unformatted_value_julio_ = $this->julio_;
   $unformatted_value_agosto_ = $this->agosto_;
   $unformatted_value_septiembre_ = $this->septiembre_;
   $unformatted_value_octubre_ = $this->octubre_;
   $unformatted_value_noviembre_ = $this->noviembre_;
   $unformatted_value_diciembre_ = $this->diciembre_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT id_marcas, marca  FROM marcas  ORDER BY marca";

   $this->item_articulo_id_ = $old_value_item_articulo_id_;
   $this->enero_ = $old_value_enero_;
   $this->febrero_ = $old_value_febrero_;
   $this->marzo_ = $old_value_marzo_;
   $this->abril_ = $old_value_abril_;
   $this->mayo_ = $old_value_mayo_;
   $this->junio_ = $old_value_junio_;
   $this->julio_ = $old_value_julio_;
   $this->agosto_ = $old_value_agosto_;
   $this->septiembre_ = $old_value_septiembre_;
   $this->octubre_ = $old_value_octubre_;
   $this->noviembre_ = $old_value_noviembre_;
   $this->diciembre_ = $old_value_diciembre_;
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_marca_id_'][] = $rs->fields[0];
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
   $item_marca_id__look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->item_marca_id__1))
          {
              foreach ($this->item_marca_id__1 as $tmp_item_marca_id_)
              {
                  if (trim($tmp_item_marca_id_) === trim($cadaselect[1])) { $item_marca_id__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->item_marca_id_) === trim($cadaselect[1])) { $item_marca_id__look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="item_marca_id_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($item_marca_id_) . "\">" . $item_marca_id__look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_item_marca_id_();
   $x = 0 ; 
   $item_marca_id__look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->item_marca_id__1))
          {
              foreach ($this->item_marca_id__1 as $tmp_item_marca_id_)
              {
                  if (trim($tmp_item_marca_id_) === trim($cadaselect[1])) { $item_marca_id__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->item_marca_id_) === trim($cadaselect[1])) { $item_marca_id__look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($item_marca_id__look))
          {
              $item_marca_id__look = $this->item_marca_id_;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_item_marca_id_" . $sc_seq_vert . "\" class=\"css_item_marca_id__line\" style=\"" .  $sStyleReadLab_item_marca_id_ . "\">" . $this->form_format_readonly("item_marca_id_", $this->form_encode_input($item_marca_id__look)) . "</span><span id=\"id_read_off_item_marca_id_" . $sc_seq_vert . "\" class=\"css_read_off_item_marca_id_" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_item_marca_id_ . "\">";
   echo " <span id=\"idAjaxSelect_item_marca_id_" .  $sc_seq_vert . "\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOddMult css_item_marca_id__obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_item_marca_id_" . $sc_seq_vert . "\" name=\"item_marca_id_" . $sc_seq_vert . "\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_item_marca_id_'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;","Elija una opción") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->item_marca_id_) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->item_marca_id_)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_item_marca_id_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_item_marca_id_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['rango_id_']) && $this->nmgp_cmp_hidden['rango_id_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="rango_id_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($this->rango_id_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_rango_id__line" id="hidden_field_data_rango_id_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_rango_id_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_rango_id__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_rango_id_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["rango_id_"]) &&  $this->nmgp_cmp_readonly["rango_id_"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_rango_id_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_rango_id_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_rango_id_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_rango_id_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_rango_id_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_rango_id_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_rango_id_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_rango_id_'] = array(); 
    }

   $old_value_item_articulo_id_ = $this->item_articulo_id_;
   $old_value_enero_ = $this->enero_;
   $old_value_febrero_ = $this->febrero_;
   $old_value_marzo_ = $this->marzo_;
   $old_value_abril_ = $this->abril_;
   $old_value_mayo_ = $this->mayo_;
   $old_value_junio_ = $this->junio_;
   $old_value_julio_ = $this->julio_;
   $old_value_agosto_ = $this->agosto_;
   $old_value_septiembre_ = $this->septiembre_;
   $old_value_octubre_ = $this->octubre_;
   $old_value_noviembre_ = $this->noviembre_;
   $old_value_diciembre_ = $this->diciembre_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();


   $unformatted_value_item_articulo_id_ = $this->item_articulo_id_;
   $unformatted_value_enero_ = $this->enero_;
   $unformatted_value_febrero_ = $this->febrero_;
   $unformatted_value_marzo_ = $this->marzo_;
   $unformatted_value_abril_ = $this->abril_;
   $unformatted_value_mayo_ = $this->mayo_;
   $unformatted_value_junio_ = $this->junio_;
   $unformatted_value_julio_ = $this->julio_;
   $unformatted_value_agosto_ = $this->agosto_;
   $unformatted_value_septiembre_ = $this->septiembre_;
   $unformatted_value_octubre_ = $this->octubre_;
   $unformatted_value_noviembre_ = $this->noviembre_;
   $unformatted_value_diciembre_ = $this->diciembre_;
   $unformatted_value_id_ = $this->id_;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id, id + ' - ' + titulo  FROM comi_rangos  ORDER BY id, ' - ', titulo";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id, concat(id, ' - ', titulo)  FROM comi_rangos  ORDER BY id, ' - ', titulo";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id, id&' - '&titulo  FROM comi_rangos  ORDER BY id, ' - ', titulo";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id, id||' - '||titulo  FROM comi_rangos  ORDER BY id, ' - ', titulo";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id, convert(char,id) + ' - ' + titulo  FROM comi_rangos  ORDER BY id, ' - ', titulo";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id, char(id)||' - '||titulo  FROM comi_rangos  ORDER BY id, ' - ', titulo";
   }
   else
   {
       $nm_comando = "SELECT id, id||' - '||titulo  FROM comi_rangos  ORDER BY id, ' - ', titulo";
   }

   $this->item_articulo_id_ = $old_value_item_articulo_id_;
   $this->enero_ = $old_value_enero_;
   $this->febrero_ = $old_value_febrero_;
   $this->marzo_ = $old_value_marzo_;
   $this->abril_ = $old_value_abril_;
   $this->mayo_ = $old_value_mayo_;
   $this->junio_ = $old_value_junio_;
   $this->julio_ = $old_value_julio_;
   $this->agosto_ = $old_value_agosto_;
   $this->septiembre_ = $old_value_septiembre_;
   $this->octubre_ = $old_value_octubre_;
   $this->noviembre_ = $old_value_noviembre_;
   $this->diciembre_ = $old_value_diciembre_;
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_rango_id_'][] = $rs->fields[0];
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
   $rango_id__look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->rango_id__1))
          {
              foreach ($this->rango_id__1 as $tmp_rango_id_)
              {
                  if (trim($tmp_rango_id_) === trim($cadaselect[1])) { $rango_id__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->rango_id_) === trim($cadaselect[1])) { $rango_id__look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="rango_id_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($rango_id_) . "\">" . $rango_id__look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_rango_id_();
   $x = 0 ; 
   $rango_id__look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->rango_id__1))
          {
              foreach ($this->rango_id__1 as $tmp_rango_id_)
              {
                  if (trim($tmp_rango_id_) === trim($cadaselect[1])) { $rango_id__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->rango_id_) === trim($cadaselect[1])) { $rango_id__look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($rango_id__look))
          {
              $rango_id__look = $this->rango_id_;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_rango_id_" . $sc_seq_vert . "\" class=\"css_rango_id__line\" style=\"" .  $sStyleReadLab_rango_id_ . "\">" . $this->form_format_readonly("rango_id_", $this->form_encode_input($rango_id__look)) . "</span><span id=\"id_read_off_rango_id_" . $sc_seq_vert . "\" class=\"css_read_off_rango_id_" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_rango_id_ . "\">";
   echo " <span id=\"idAjaxSelect_rango_id_" .  $sc_seq_vert . "\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOddMult css_rango_id__obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_rango_id_" . $sc_seq_vert . "\" name=\"rango_id_" . $sc_seq_vert . "\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['Lookup_rango_id_'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;","Elija un rango") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->rango_id_) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->rango_id_)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_rango_id_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_rango_id_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['enero_']) && $this->nmgp_cmp_hidden['enero_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="enero_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($enero_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_enero__line" id="hidden_field_data_enero_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_enero_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_enero__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_enero_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["enero_"]) &&  $this->nmgp_cmp_readonly["enero_"] == "on") { 

 ?>
<input type="hidden" name="enero_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($enero_) . "\">" . $enero_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_enero_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-enero_<?php echo $sc_seq_vert ?> css_enero__line" style="<?php echo $sStyleReadLab_enero_; ?>"><?php echo $this->form_format_readonly("enero_", $this->form_encode_input($this->enero_)); ?></span><span id="id_read_off_enero_<?php echo $sc_seq_vert ?>" class="css_read_off_enero_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_enero_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_enero__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_enero_<?php echo $sc_seq_vert ?>" type=text name="enero_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($enero_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['enero_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['enero_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['enero_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['enero_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_enero_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_enero_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['febrero_']) && $this->nmgp_cmp_hidden['febrero_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="febrero_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($febrero_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_febrero__line" id="hidden_field_data_febrero_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_febrero_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_febrero__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_febrero_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["febrero_"]) &&  $this->nmgp_cmp_readonly["febrero_"] == "on") { 

 ?>
<input type="hidden" name="febrero_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($febrero_) . "\">" . $febrero_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_febrero_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-febrero_<?php echo $sc_seq_vert ?> css_febrero__line" style="<?php echo $sStyleReadLab_febrero_; ?>"><?php echo $this->form_format_readonly("febrero_", $this->form_encode_input($this->febrero_)); ?></span><span id="id_read_off_febrero_<?php echo $sc_seq_vert ?>" class="css_read_off_febrero_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_febrero_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_febrero__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_febrero_<?php echo $sc_seq_vert ?>" type=text name="febrero_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($febrero_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['febrero_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['febrero_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['febrero_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['febrero_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_febrero_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_febrero_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['marzo_']) && $this->nmgp_cmp_hidden['marzo_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="marzo_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($marzo_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_marzo__line" id="hidden_field_data_marzo_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_marzo_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_marzo__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_marzo_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["marzo_"]) &&  $this->nmgp_cmp_readonly["marzo_"] == "on") { 

 ?>
<input type="hidden" name="marzo_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($marzo_) . "\">" . $marzo_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_marzo_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-marzo_<?php echo $sc_seq_vert ?> css_marzo__line" style="<?php echo $sStyleReadLab_marzo_; ?>"><?php echo $this->form_format_readonly("marzo_", $this->form_encode_input($this->marzo_)); ?></span><span id="id_read_off_marzo_<?php echo $sc_seq_vert ?>" class="css_read_off_marzo_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_marzo_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_marzo__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_marzo_<?php echo $sc_seq_vert ?>" type=text name="marzo_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($marzo_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['marzo_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['marzo_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['marzo_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['marzo_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_marzo_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_marzo_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['abril_']) && $this->nmgp_cmp_hidden['abril_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="abril_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($abril_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_abril__line" id="hidden_field_data_abril_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_abril_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_abril__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_abril_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["abril_"]) &&  $this->nmgp_cmp_readonly["abril_"] == "on") { 

 ?>
<input type="hidden" name="abril_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($abril_) . "\">" . $abril_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_abril_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-abril_<?php echo $sc_seq_vert ?> css_abril__line" style="<?php echo $sStyleReadLab_abril_; ?>"><?php echo $this->form_format_readonly("abril_", $this->form_encode_input($this->abril_)); ?></span><span id="id_read_off_abril_<?php echo $sc_seq_vert ?>" class="css_read_off_abril_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_abril_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_abril__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_abril_<?php echo $sc_seq_vert ?>" type=text name="abril_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($abril_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['abril_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['abril_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['abril_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['abril_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_abril_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_abril_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['mayo_']) && $this->nmgp_cmp_hidden['mayo_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="mayo_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($mayo_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_mayo__line" id="hidden_field_data_mayo_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_mayo_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_mayo__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_mayo_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["mayo_"]) &&  $this->nmgp_cmp_readonly["mayo_"] == "on") { 

 ?>
<input type="hidden" name="mayo_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($mayo_) . "\">" . $mayo_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_mayo_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-mayo_<?php echo $sc_seq_vert ?> css_mayo__line" style="<?php echo $sStyleReadLab_mayo_; ?>"><?php echo $this->form_format_readonly("mayo_", $this->form_encode_input($this->mayo_)); ?></span><span id="id_read_off_mayo_<?php echo $sc_seq_vert ?>" class="css_read_off_mayo_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_mayo_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_mayo__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_mayo_<?php echo $sc_seq_vert ?>" type=text name="mayo_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($mayo_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['mayo_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['mayo_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['mayo_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['mayo_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_mayo_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_mayo_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['junio_']) && $this->nmgp_cmp_hidden['junio_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="junio_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($junio_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_junio__line" id="hidden_field_data_junio_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_junio_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_junio__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_junio_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["junio_"]) &&  $this->nmgp_cmp_readonly["junio_"] == "on") { 

 ?>
<input type="hidden" name="junio_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($junio_) . "\">" . $junio_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_junio_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-junio_<?php echo $sc_seq_vert ?> css_junio__line" style="<?php echo $sStyleReadLab_junio_; ?>"><?php echo $this->form_format_readonly("junio_", $this->form_encode_input($this->junio_)); ?></span><span id="id_read_off_junio_<?php echo $sc_seq_vert ?>" class="css_read_off_junio_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_junio_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_junio__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_junio_<?php echo $sc_seq_vert ?>" type=text name="junio_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($junio_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['junio_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['junio_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['junio_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['junio_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_junio_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_junio_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['julio_']) && $this->nmgp_cmp_hidden['julio_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="julio_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($julio_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_julio__line" id="hidden_field_data_julio_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_julio_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_julio__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_julio_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["julio_"]) &&  $this->nmgp_cmp_readonly["julio_"] == "on") { 

 ?>
<input type="hidden" name="julio_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($julio_) . "\">" . $julio_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_julio_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-julio_<?php echo $sc_seq_vert ?> css_julio__line" style="<?php echo $sStyleReadLab_julio_; ?>"><?php echo $this->form_format_readonly("julio_", $this->form_encode_input($this->julio_)); ?></span><span id="id_read_off_julio_<?php echo $sc_seq_vert ?>" class="css_read_off_julio_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_julio_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_julio__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_julio_<?php echo $sc_seq_vert ?>" type=text name="julio_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($julio_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['julio_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['julio_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['julio_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['julio_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_julio_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_julio_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['agosto_']) && $this->nmgp_cmp_hidden['agosto_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="agosto_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($agosto_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_agosto__line" id="hidden_field_data_agosto_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_agosto_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_agosto__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_agosto_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["agosto_"]) &&  $this->nmgp_cmp_readonly["agosto_"] == "on") { 

 ?>
<input type="hidden" name="agosto_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($agosto_) . "\">" . $agosto_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_agosto_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-agosto_<?php echo $sc_seq_vert ?> css_agosto__line" style="<?php echo $sStyleReadLab_agosto_; ?>"><?php echo $this->form_format_readonly("agosto_", $this->form_encode_input($this->agosto_)); ?></span><span id="id_read_off_agosto_<?php echo $sc_seq_vert ?>" class="css_read_off_agosto_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_agosto_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_agosto__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_agosto_<?php echo $sc_seq_vert ?>" type=text name="agosto_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($agosto_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['agosto_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['agosto_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['agosto_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['agosto_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_agosto_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_agosto_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['septiembre_']) && $this->nmgp_cmp_hidden['septiembre_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="septiembre_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($septiembre_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_septiembre__line" id="hidden_field_data_septiembre_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_septiembre_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_septiembre__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_septiembre_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["septiembre_"]) &&  $this->nmgp_cmp_readonly["septiembre_"] == "on") { 

 ?>
<input type="hidden" name="septiembre_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($septiembre_) . "\">" . $septiembre_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_septiembre_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-septiembre_<?php echo $sc_seq_vert ?> css_septiembre__line" style="<?php echo $sStyleReadLab_septiembre_; ?>"><?php echo $this->form_format_readonly("septiembre_", $this->form_encode_input($this->septiembre_)); ?></span><span id="id_read_off_septiembre_<?php echo $sc_seq_vert ?>" class="css_read_off_septiembre_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_septiembre_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_septiembre__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_septiembre_<?php echo $sc_seq_vert ?>" type=text name="septiembre_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($septiembre_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['septiembre_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['septiembre_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['septiembre_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['septiembre_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_septiembre_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_septiembre_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['octubre_']) && $this->nmgp_cmp_hidden['octubre_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="octubre_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($octubre_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_octubre__line" id="hidden_field_data_octubre_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_octubre_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_octubre__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_octubre_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["octubre_"]) &&  $this->nmgp_cmp_readonly["octubre_"] == "on") { 

 ?>
<input type="hidden" name="octubre_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($octubre_) . "\">" . $octubre_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_octubre_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-octubre_<?php echo $sc_seq_vert ?> css_octubre__line" style="<?php echo $sStyleReadLab_octubre_; ?>"><?php echo $this->form_format_readonly("octubre_", $this->form_encode_input($this->octubre_)); ?></span><span id="id_read_off_octubre_<?php echo $sc_seq_vert ?>" class="css_read_off_octubre_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_octubre_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_octubre__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_octubre_<?php echo $sc_seq_vert ?>" type=text name="octubre_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($octubre_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['octubre_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['octubre_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['octubre_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['octubre_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_octubre_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_octubre_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['noviembre_']) && $this->nmgp_cmp_hidden['noviembre_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="noviembre_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($noviembre_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_noviembre__line" id="hidden_field_data_noviembre_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_noviembre_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_noviembre__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_noviembre_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["noviembre_"]) &&  $this->nmgp_cmp_readonly["noviembre_"] == "on") { 

 ?>
<input type="hidden" name="noviembre_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($noviembre_) . "\">" . $noviembre_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_noviembre_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-noviembre_<?php echo $sc_seq_vert ?> css_noviembre__line" style="<?php echo $sStyleReadLab_noviembre_; ?>"><?php echo $this->form_format_readonly("noviembre_", $this->form_encode_input($this->noviembre_)); ?></span><span id="id_read_off_noviembre_<?php echo $sc_seq_vert ?>" class="css_read_off_noviembre_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_noviembre_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_noviembre__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_noviembre_<?php echo $sc_seq_vert ?>" type=text name="noviembre_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($noviembre_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['noviembre_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['noviembre_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['noviembre_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['noviembre_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_noviembre_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_noviembre_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['diciembre_']) && $this->nmgp_cmp_hidden['diciembre_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="diciembre_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($diciembre_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_diciembre__line" id="hidden_field_data_diciembre_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_diciembre_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_diciembre__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_diciembre_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["diciembre_"]) &&  $this->nmgp_cmp_readonly["diciembre_"] == "on") { 

 ?>
<input type="hidden" name="diciembre_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($diciembre_) . "\">" . $diciembre_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_diciembre_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-diciembre_<?php echo $sc_seq_vert ?> css_diciembre__line" style="<?php echo $sStyleReadLab_diciembre_; ?>"><?php echo $this->form_format_readonly("diciembre_", $this->form_encode_input($this->diciembre_)); ?></span><span id="id_read_off_diciembre_<?php echo $sc_seq_vert ?>" class="css_read_off_diciembre_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_diciembre_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_diciembre__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_diciembre_<?php echo $sc_seq_vert ?>" type=text name="diciembre_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($diciembre_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['diciembre_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['diciembre_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['diciembre_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['diciembre_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_diciembre_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_diciembre_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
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





   </tr>
<?php   
        if (isset($sCheckRead_item_grupo_id_))
       {
           $this->nmgp_cmp_readonly['item_grupo_id_'] = $sCheckRead_item_grupo_id_;
       }
       if ('display: none;' == $sStyleHidden_item_grupo_id_)
       {
           $this->nmgp_cmp_hidden['item_grupo_id_'] = 'off';
       }
       if (isset($sCheckRead_item_subgrupo_id_))
       {
           $this->nmgp_cmp_readonly['item_subgrupo_id_'] = $sCheckRead_item_subgrupo_id_;
       }
       if ('display: none;' == $sStyleHidden_item_subgrupo_id_)
       {
           $this->nmgp_cmp_hidden['item_subgrupo_id_'] = 'off';
       }
       if (isset($sCheckRead_item_articulo_id_))
       {
           $this->nmgp_cmp_readonly['item_articulo_id_'] = $sCheckRead_item_articulo_id_;
       }
       if ('display: none;' == $sStyleHidden_item_articulo_id_)
       {
           $this->nmgp_cmp_hidden['item_articulo_id_'] = 'off';
       }
       if (isset($sCheckRead_item_marca_id_))
       {
           $this->nmgp_cmp_readonly['item_marca_id_'] = $sCheckRead_item_marca_id_;
       }
       if ('display: none;' == $sStyleHidden_item_marca_id_)
       {
           $this->nmgp_cmp_hidden['item_marca_id_'] = 'off';
       }
       if (isset($sCheckRead_rango_id_))
       {
           $this->nmgp_cmp_readonly['rango_id_'] = $sCheckRead_rango_id_;
       }
       if ('display: none;' == $sStyleHidden_rango_id_)
       {
           $this->nmgp_cmp_hidden['rango_id_'] = 'off';
       }
       if (isset($sCheckRead_enero_))
       {
           $this->nmgp_cmp_readonly['enero_'] = $sCheckRead_enero_;
       }
       if ('display: none;' == $sStyleHidden_enero_)
       {
           $this->nmgp_cmp_hidden['enero_'] = 'off';
       }
       if (isset($sCheckRead_febrero_))
       {
           $this->nmgp_cmp_readonly['febrero_'] = $sCheckRead_febrero_;
       }
       if ('display: none;' == $sStyleHidden_febrero_)
       {
           $this->nmgp_cmp_hidden['febrero_'] = 'off';
       }
       if (isset($sCheckRead_marzo_))
       {
           $this->nmgp_cmp_readonly['marzo_'] = $sCheckRead_marzo_;
       }
       if ('display: none;' == $sStyleHidden_marzo_)
       {
           $this->nmgp_cmp_hidden['marzo_'] = 'off';
       }
       if (isset($sCheckRead_abril_))
       {
           $this->nmgp_cmp_readonly['abril_'] = $sCheckRead_abril_;
       }
       if ('display: none;' == $sStyleHidden_abril_)
       {
           $this->nmgp_cmp_hidden['abril_'] = 'off';
       }
       if (isset($sCheckRead_mayo_))
       {
           $this->nmgp_cmp_readonly['mayo_'] = $sCheckRead_mayo_;
       }
       if ('display: none;' == $sStyleHidden_mayo_)
       {
           $this->nmgp_cmp_hidden['mayo_'] = 'off';
       }
       if (isset($sCheckRead_junio_))
       {
           $this->nmgp_cmp_readonly['junio_'] = $sCheckRead_junio_;
       }
       if ('display: none;' == $sStyleHidden_junio_)
       {
           $this->nmgp_cmp_hidden['junio_'] = 'off';
       }
       if (isset($sCheckRead_julio_))
       {
           $this->nmgp_cmp_readonly['julio_'] = $sCheckRead_julio_;
       }
       if ('display: none;' == $sStyleHidden_julio_)
       {
           $this->nmgp_cmp_hidden['julio_'] = 'off';
       }
       if (isset($sCheckRead_agosto_))
       {
           $this->nmgp_cmp_readonly['agosto_'] = $sCheckRead_agosto_;
       }
       if ('display: none;' == $sStyleHidden_agosto_)
       {
           $this->nmgp_cmp_hidden['agosto_'] = 'off';
       }
       if (isset($sCheckRead_septiembre_))
       {
           $this->nmgp_cmp_readonly['septiembre_'] = $sCheckRead_septiembre_;
       }
       if ('display: none;' == $sStyleHidden_septiembre_)
       {
           $this->nmgp_cmp_hidden['septiembre_'] = 'off';
       }
       if (isset($sCheckRead_octubre_))
       {
           $this->nmgp_cmp_readonly['octubre_'] = $sCheckRead_octubre_;
       }
       if ('display: none;' == $sStyleHidden_octubre_)
       {
           $this->nmgp_cmp_hidden['octubre_'] = 'off';
       }
       if (isset($sCheckRead_noviembre_))
       {
           $this->nmgp_cmp_readonly['noviembre_'] = $sCheckRead_noviembre_;
       }
       if ('display: none;' == $sStyleHidden_noviembre_)
       {
           $this->nmgp_cmp_hidden['noviembre_'] = 'off';
       }
       if (isset($sCheckRead_diciembre_))
       {
           $this->nmgp_cmp_readonly['diciembre_'] = $sCheckRead_diciembre_;
       }
       if ('display: none;' == $sStyleHidden_diciembre_)
       {
           $this->nmgp_cmp_hidden['diciembre_'] = 'off';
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
       $this->form_vert_form_comi_meta_venta_detalle = $guarda_form_vert_form_comi_meta_venta_detalle;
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
if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['run_modal']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['run_modal'])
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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("form_comi_meta_venta_detalle");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("form_comi_meta_venta_detalle");
 parent.scAjaxDetailHeight("form_comi_meta_venta_detalle", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("form_comi_meta_venta_detalle", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("form_comi_meta_venta_detalle", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['sc_modal'])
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
			do_ajax_form_comi_meta_venta_detalle_add_new_line(); return false;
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
$_SESSION['sc_session'][$this->Ini->sc_page]['form_comi_meta_venta_detalle']['buttonStatus'] = $this->nmgp_botoes;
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
