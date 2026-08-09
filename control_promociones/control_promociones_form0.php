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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmi_titl'] . ""); } else { echo strip_tags("Agregar Productos "); } ?></TITLE>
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
<link rel="stylesheet" href="<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/select2/css/select2.min.css" type="text/css" />
<script type="text/javascript" src="<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/select2/js/select2.full.min.js"></script>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>scInput.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.scInput.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.scInput2.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.fieldSelection.js"></SCRIPT>
 <?php
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_progressbar.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_progressbar<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" />
<?php
   include_once("../_lib/css/" . $this->Ini->str_schema_all . "_tab.php");
 }
?>
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>control_promociones/control_promociones_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("control_promociones_sajax_js.php");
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

include_once('control_promociones_jquery.php');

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

  addAutocomplete(this);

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

 function addAutocomplete(elem) {


  $(".sc-ui-autocomp-dato3", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "dato3" != sId ? sId.substr(5) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_control_promociones_event_dato3_onchange) { do_ajax_control_promociones_event_dato3_onchange(sRow); }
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
   minLength: 3,
   source: function (request, response) {
    $.ajax({
     url: "control_promociones.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_dato3",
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
    var sId = $(this).attr("id").substr(6), sRow = 'dato3' != sId ? sId.substr(5) : '';
    if ("" == $(this).val()) {
     do_ajax_control_promociones_event_dato3_onchange(sRow);
    }
   },
   focus: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'dato3' != sId ? sId.substr(5) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'dato3' != sId ? sId.substr(5) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    do_ajax_control_promociones_event_dato3_onchange(sRow);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_dato3", elem).on("focus", function() {
    $("#id_sc_field_dato3").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_dato3").trigger("blur");
  });

  $(".sc-ui-autocomp-vc_articulos_2", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "vc_articulos_2" != sId ? sId.substr(14) : "";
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
   width: "300px",
   ajax: {
    url: "control_promociones.php",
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
      nmgp_parms: "NM_ajax_opcao?#?autocomp_vc_articulos_2",
      script_case_init: document.F2.script_case_init.value
     }
     return query;
    }
   }
  }).on("change", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("change");
  }).on("select2:open", function(e) {
   var sId = $(this).attr("id").substr(6), sRow = "vc_articulos_2" != sId ? sId.substr(14) : "";
   sc_control_promociones_vc_articulos_2_onfocus("id_sc_field_" + sId, sRow);
  }).on("select2:close", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("blur");
  }).on("select2:select", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).val(e.params.data.id);
  });

  $(".sc-ui-autocomp-vc_articulos_1", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "vc_articulos_1" != sId ? sId.substr(14) : "";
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
   width: "300px",
   ajax: {
    url: "control_promociones.php",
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
      nmgp_parms: "NM_ajax_opcao?#?autocomp_vc_articulos_1",
      script_case_init: document.F2.script_case_init.value
     }
     return query;
    }
   }
  }).on("change", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("change");
  }).on("select2:open", function(e) {
   var sId = $(this).attr("id").substr(6), sRow = "vc_articulos_1" != sId ? sId.substr(14) : "";
   sc_control_promociones_vc_articulos_1_onfocus("id_sc_field_" + sId, sRow);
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
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['recarga'];
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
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
 include_once("control_promociones_js0.php");
?>
<script type="text/javascript"> 
 // Adiciona um elemento
 //----------------------
 function nm_add_sel(sOrig, sDest, fCBack, sRow)
 {
  scMarkFormAsChanged();
  // Recupera objetos
  oOrig = document.F1.elements[sOrig];
  oDest = document.F1.elements[sDest];
  // Varre itens da origem
  for (i = 0; i < oOrig.length; i++)
  {
   // Item na origem selecionado e valido
   if (oOrig.options[i].selected && !oOrig.options[i].disabled)
   {
    // Recupera valores da origem
    sText  = oOrig.options[i].text;
    sValue = oOrig.options[i].value;
    // Cria item no destino
    oDest.options[oDest.length] = new Option(sText, sValue);
    // Desabilita item na origem
    oOrig.options[i].style.color = "#A0A0A0";
    oOrig.options[i].disabled    = true;
    oOrig.options[i].selected    = false;
   }
  }
  // Reset combos
  oOrig.selectedIndex = -1;
  oDest.selectedIndex = -1;
  if (fCBack)
  {
   fCBack(sRow);
  }
 }
 // Adiciona todos os elementos
 //-----------------------------
 function nm_add_all(sOrig, sDest, fCBack, sRow)
 {
  scMarkFormAsChanged();
  // Recupera objetos
  oOrig = document.F1.elements[sOrig];
  oDest = document.F1.elements[sDest];
  // Varre itens da origem
  for (i = 0; i < oOrig.length; i++)
  {
   // Item na origem valido
   if (!oOrig.options[i].disabled)
   {
    // Recupera valores da origem
    sText  = oOrig.options[i].text;
    sValue = oOrig.options[i].value;
    // Cria item no destino
    oDest.options[oDest.length] = new Option(sText, sValue);
    // Desabilita item na origem
    oOrig.options[i].style.color = "#A0A0A0";
    oOrig.options[i].disabled    = true;
    oOrig.options[i].selected    = false;
   }
  }
  // Reset combos
  oOrig.selectedIndex = -1;
  oDest.selectedIndex = -1;
  if (fCBack)
  {
   fCBack(sRow);
  }
 }
 // Remove um elemento
 //--------------------
 function nm_del_sel(sOrig, sDest, fCBack, sRow)
 {
  scMarkFormAsChanged();
  // Recupera objetos
  oOrig = document.F1.elements[sOrig];
  oDest = document.F1.elements[sDest];
  aSel  = new Array();
  atxt  = new Array();
  solt  = new Array();
  j     = 0;
  z     = 0;
  // Remove itens selecionados na origem
  for (i = oOrig.length - 1; i >= 0; i--)
  {
   // Item na origem selecionado
   if (oOrig.options[i].selected)
   {
    aSel[j] = oOrig.options[i].value;
    atxt[j] = oOrig.options[i].text;
    j++;
    oOrig.options[i] = null;
   }
  }
  // Habilita itens no destino
  for (i = 0; i < oDest.length; i++)
  {
   if (oDest.options[i].disabled && in_array(aSel, oDest.options[i].value))
   {
    oDest.options[i].disabled    = false;
    oDest.options[i].style.color = "";
    solt[z] = oDest.options[i].value;
    z++;
   }
  }
  for (i = 0; i < aSel.length; i++)
  {
   if (!in_array(solt, aSel[i]))
   {
    oDest.options[oDest.length] = new Option(atxt[i], aSel[i]);
   }
  }
  // Reset combos
  oOrig.selectedIndex = -1;
  oDest.selectedIndex = -1;
  if (fCBack)
  {
   fCBack(sRow);
  }
 }
 // Remove todos os elementos
 //---------------------------
 function nm_del_all(sOrig, sDest, fCBack, sRow)
 {
  scMarkFormAsChanged();
  // Recupera objetos
  oOrig = document.F1.elements[sOrig];
  oDest = document.F1.elements[sDest];
  aSel  = new Array();
  atxt  = new Array();
  solt  = new Array();
  j     = 0;
  z     = 0;
  // Remove todos os itens na origem
  while (0 < oOrig.length)
  {
   i       = oOrig.length - 1;
   aSel[j] = oOrig.options[i].value;
   atxt[j] = oOrig.options[i].text;
   j++;
   oOrig.options[i] = null;
  }
  // Habilita itens no destino
  for (i = 0; i < oDest.length; i++)
  {
   if (oDest.options[i].disabled && in_array(aSel, oDest.options[i].value))
   {
    oDest.options[i].disabled    = false;
    oDest.options[i].style.color = "";
    solt[z] = oDest.options[i].value;
    z++;
   }
  }
  for (i = 0; i < aSel.length; i++)
  {
   if (!in_array(solt, aSel[i]))
   {
    oDest.options[oDest.length] = new Option(atxt[i], aSel[i]);
   }
  }
  // Reset combos
  oOrig.selectedIndex = -1;
  oDest.selectedIndex = -1;
  if (fCBack)
  {
   fCBack(sRow);
  }
 }
 function nm_sincroniza(sOrig, sDest)
 {
  // Recupera objetos
  oOrig = document.F1.elements[sOrig];
  oDest = document.F1.elements[sDest];
  // Varre itens do destino
  for (i = 0; i < oDest.length; i++)
  {
     dValue = oDest.options[i].value;
     bFound = false;
     for (x = 0; x < oOrig.length && !bFound; x++)
     {
         oValue = oOrig.options[x].value;
         if (dValue == oValue)
         {
             // Desabilita item na origem
             oOrig.options[x].style.color = "#A0A0A0";
             oOrig.options[x].disabled    = true;
             oOrig.options[x].selected    = false;
             bFound = true;
         }
     }
  }
 }
 var nm_quant_pack;
 function nm_pack(sOrig, sDest)
 {
    if (!document.F1.elements[sOrig] || !document.F1.elements[sDest]) return;
    obj_sel = document.F1.elements[sOrig];
    str_val = "";
    nm_quant_pack = 0;
    for (i = 0; i < obj_sel.length; i++)
    {
         if ("" != str_val)
         {
             str_val += "@?@";
             nm_quant_pack++;
         }
         str_val += obj_sel.options[i].value;
    }
    document.F1.elements[sDest].value = str_val;
 }
 function nm_pack_sel(sOrig, sDest)
 {
    if (!document.F1.elements[sOrig] || !document.F1.elements[sDest]) return;
    obj_sel = document.F1.elements[sOrig];
    str_val = "";
    nm_quant_pack = 0;
    for (i = 0; i < obj_sel.length; i++)
    {
         if (obj_sel.options[i].selected)
         {
             if ("" != str_val)
             {
                 str_val += "@?@";
                 nm_quant_pack++;
             }
             str_val += obj_sel.options[i].value;
         }
    }
    document.F1.elements[sDest].value = str_val;
 }
 function nm_del_combo(sOcombo)
 {
  // Recupera objetos
  oOrig = document.F1.elements[sOcombo];
  aSel  = new Array();
  j     = 0;
  // Remove todos os itens na origem
  while (0 < oOrig.length)
  {
   i       = oOrig.length - 1;
   aSel[j] = oOrig.options[i].value;
   j++;
   oOrig.options[i] = null;
  }
 }
 function nm_add_item(sDest, sText, sValue, sSelected)
 {
  oDest = document.F1.elements[sDest];
  oDest.options[oDest.length] = new Option(sText, sValue);
  if (sSelected == 'selected')
  {
      oDest.options[oDest.length -1].selected = true;
  }
 }
 function in_array(aArray, sElem)
 {
  for (iCount = 0; iCount < aArray.length; iCount++)
  {
   if (sElem == aArray[iCount])
   {
    return true;
   }
  }
  return false;
 }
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
<form  name="F1" method="post" enctype="multipart/form-data" 
               action="./" 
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
<input type="hidden" name="upload_file_flag" value="">
<input type="hidden" name="upload_file_check" value="">
<input type="hidden" name="upload_file_name" value="">
<input type="hidden" name="upload_file_temp" value="">
<input type="hidden" name="upload_file_libs" value="">
<input type="hidden" name="upload_file_height" value="">
<input type="hidden" name="upload_file_width" value="">
<input type="hidden" name="upload_file_aspect" value="">
<input type="hidden" name="upload_file_type" value="">
<input type="hidden" name="archivo_plano_salva" value="<?php  echo $this->form_encode_input($this->archivo_plano) ?>">
<input type="hidden" name="archivo_plano_21_salva" value="<?php  echo $this->form_encode_input($this->archivo_plano_21) ?>">
<input type="hidden" name="archivo_plano_costo_salva" value="<?php  echo $this->form_encode_input($this->archivo_plano_costo) ?>">
<input type="hidden" name="vc_archivo_planos_salva" value="<?php  echo $this->form_encode_input($this->vc_archivo_planos) ?>">
<input type="hidden" name="_sc_force_mobile" id="sc-id-mobile-control" value="" />
<?php
$_SESSION['scriptcase']['error_span_title']['control_promociones'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['control_promociones'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['dashboard_info']['maximized']))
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
        	<td id="lin1_col1" class="scFormHeaderFont"><span><?php if ($this->nmgp_opcao == "novo") { echo "" . $this->Ini->Nm_lang['lang_othr_frmi_titl'] . ""; } else { echo "Agregar Productos "; } ?></span></td>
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
       echo "<div id=\"sc-ui-empty-form\" class=\"scFormPageText\" style=\"padding: 10px; text-align: center; font-weight: bold" . ($this->nmgp_form_empty ? '' : '; display: none') . "\">";
       echo $this->Ini->Nm_lang['lang_errm_empt'];
       echo "</div>";
  if ($this->nmgp_form_empty)
  {
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['empty_filter'] = true;
       }
  }
?>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_0"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_0" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><input type="hidden" name="archivo_plano_ul_name" id="id_sc_field_archivo_plano_ul_name" value="<?php echo $this->form_encode_input($this->archivo_plano_ul_name);?>">
<input type="hidden" name="archivo_plano_ul_type" id="id_sc_field_archivo_plano_ul_type" value="<?php echo $this->form_encode_input($this->archivo_plano_ul_type);?>">
<input type="hidden" name="vc_archivo_planos_ul_name" id="id_sc_field_vc_archivo_planos_ul_name" value="<?php echo $this->form_encode_input($this->vc_archivo_planos_ul_name);?>">
<input type="hidden" name="vc_archivo_planos_ul_type" id="id_sc_field_vc_archivo_planos_ul_type" value="<?php echo $this->form_encode_input($this->vc_archivo_planos_ul_type);?>">
<input type="hidden" name="archivo_plano_21_ul_name" id="id_sc_field_archivo_plano_21_ul_name" value="<?php echo $this->form_encode_input($this->archivo_plano_21_ul_name);?>">
<input type="hidden" name="archivo_plano_21_ul_type" id="id_sc_field_archivo_plano_21_ul_type" value="<?php echo $this->form_encode_input($this->archivo_plano_21_ul_type);?>">
<input type="hidden" name="archivo_plano_costo_ul_name" id="id_sc_field_archivo_plano_costo_ul_name" value="<?php echo $this->form_encode_input($this->archivo_plano_costo_ul_name);?>">
<input type="hidden" name="archivo_plano_costo_ul_type" id="id_sc_field_archivo_plano_costo_ul_type" value="<?php echo $this->form_encode_input($this->archivo_plano_costo_ul_type);?>">
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['promocion']))
   {
       $this->nm_new_label['promocion'] = "Promocion";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $promocion = $this->promocion;
   $sStyleHidden_promocion = '';
   if (isset($this->nmgp_cmp_hidden['promocion']) && $this->nmgp_cmp_hidden['promocion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['promocion']);
       $sStyleHidden_promocion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_promocion = 'display: none;';
   $sStyleReadInp_promocion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['promocion']) && $this->nmgp_cmp_readonly['promocion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['promocion']);
       $sStyleReadLab_promocion = '';
       $sStyleReadInp_promocion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['promocion']) && $this->nmgp_cmp_hidden['promocion'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="promocion" value="<?php echo $this->form_encode_input($this->promocion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_promocion_label" id="hidden_field_label_promocion" style="<?php echo $sStyleHidden_promocion; ?>"><span id="id_label_promocion"><?php echo $this->nm_new_label['promocion']; ?></span></TD>
    <TD class="scFormDataOdd css_promocion_line" id="hidden_field_data_promocion" style="<?php echo $sStyleHidden_promocion; ?>">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["promocion"]) &&  $this->nmgp_cmp_readonly["promocion"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_promocion']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_promocion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_promocion']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_promocion'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_promocion']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_promocion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_promocion']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_promocion'] = array(); 
    }

   $old_value_dato3 = $this->dato3;
   $old_value_valdes = $this->valdes;
   $old_value_vc_articulos_1 = $this->vc_articulos_1;
   $old_value_vc_articulos_2 = $this->vc_articulos_2;
   $old_value_vc_articulos_2_valor = $this->vc_articulos_2_valor;
   $this->nm_tira_formatacao();


   $unformatted_value_dato3 = $this->dato3;
   $unformatted_value_valdes = $this->valdes;
   $unformatted_value_vc_articulos_1 = $this->vc_articulos_1;
   $unformatted_value_vc_articulos_2 = $this->vc_articulos_2;
   $unformatted_value_vc_articulos_2_valor = $this->vc_articulos_2_valor;

   $dato1_val_str = "''";
   if (!empty($this->dato1))
   {
       if (is_array($this->dato1))
       {
           $Tmp_array = $this->dato1;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato1);
       }
       $dato1_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato1_val_str)
          {
             $dato1_val_str .= ", ";
          }
          $dato1_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $dato2_val_str = "''";
   if (!empty($this->dato2))
   {
       if (is_array($this->dato2))
       {
           $Tmp_array = $this->dato2;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato2);
       }
       $dato2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato2_val_str)
          {
             $dato2_val_str .= ", ";
          }
          $dato2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $dato_aux_val_str = "''";
   if (!empty($this->dato_aux))
   {
       if (is_array($this->dato_aux))
       {
           $Tmp_array = $this->dato_aux;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato_aux);
       }
       $dato_aux_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato_aux_val_str)
          {
             $dato_aux_val_str .= ", ";
          }
          $dato_aux_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id, descripcion  FROM promociones  ORDER BY descripcion";

   $this->dato3 = $old_value_dato3;
   $this->valdes = $old_value_valdes;
   $this->vc_articulos_1 = $old_value_vc_articulos_1;
   $this->vc_articulos_2 = $old_value_vc_articulos_2;
   $this->vc_articulos_2_valor = $old_value_vc_articulos_2_valor;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_promocion'][] = $rs->fields[0];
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
   $promocion_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->promocion_1))
          {
              foreach ($this->promocion_1 as $tmp_promocion)
              {
                  if (trim($tmp_promocion) === trim($cadaselect[1])) { $promocion_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->promocion) === trim($cadaselect[1])) { $promocion_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="promocion" value="<?php echo $this->form_encode_input($promocion) . "\">" . $promocion_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_promocion();
   $x = 0 ; 
   $promocion_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->promocion_1))
          {
              foreach ($this->promocion_1 as $tmp_promocion)
              {
                  if (trim($tmp_promocion) === trim($cadaselect[1])) { $promocion_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->promocion) === trim($cadaselect[1])) { $promocion_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($promocion_look))
          {
              $promocion_look = $this->promocion;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_promocion\" class=\"css_promocion_line\" style=\"" .  $sStyleReadLab_promocion . "\">" . $this->form_format_readonly("promocion", $this->form_encode_input($promocion_look)) . "</span><span id=\"id_read_off_promocion\" class=\"css_read_off_promocion" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_promocion . "\">";
   echo " <span id=\"idAjaxSelect_promocion\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_promocion_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_promocion\" name=\"promocion\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_promocion'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->promocion) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->promocion)) 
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


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['tip_prom']))
   {
       $this->nm_new_label['tip_prom'] = "Tipo Promocion";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tip_prom = $this->tip_prom;
   $sStyleHidden_tip_prom = '';
   if (isset($this->nmgp_cmp_hidden['tip_prom']) && $this->nmgp_cmp_hidden['tip_prom'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tip_prom']);
       $sStyleHidden_tip_prom = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tip_prom = 'display: none;';
   $sStyleReadInp_tip_prom = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tip_prom']) && $this->nmgp_cmp_readonly['tip_prom'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tip_prom']);
       $sStyleReadLab_tip_prom = '';
       $sStyleReadInp_tip_prom = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tip_prom']) && $this->nmgp_cmp_hidden['tip_prom'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="tip_prom" value="<?php echo $this->form_encode_input($this->tip_prom) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_tip_prom_label" id="hidden_field_label_tip_prom" style="<?php echo $sStyleHidden_tip_prom; ?>"><span id="id_label_tip_prom"><?php echo $this->nm_new_label['tip_prom']; ?></span></TD>
    <TD class="scFormDataOdd css_tip_prom_line" id="hidden_field_data_tip_prom" style="<?php echo $sStyleHidden_tip_prom; ?>">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tip_prom"]) &&  $this->nmgp_cmp_readonly["tip_prom"] == "on") { 

$tip_prom_look = "";
 if ($this->tip_prom == "1") { $tip_prom_look .= "PORCENTAJE" ;} 
 if ($this->tip_prom == "2") { $tip_prom_look .= "OBSEQUIO (COBRO DE IVA)" ;} 
 if ($this->tip_prom == "3") { $tip_prom_look .= "OBSEQUIO SIN IVA" ;} 
 if ($this->tip_prom == "7") { $tip_prom_look .= "2x1" ;} 
 if ($this->tip_prom == "8") { $tip_prom_look .= "VENTAS CRUZADAS" ;} 
 if ($this->tip_prom == "4") { $tip_prom_look .= "MENOR AL COSTO" ;} 
 if ($this->tip_prom == "6") { $tip_prom_look .= "FIDELIZACIÓN PRODUCTOS" ;} 
 if (empty($tip_prom_look)) { $tip_prom_look = $this->tip_prom; }
?>
<input type="hidden" name="tip_prom" value="<?php echo $this->form_encode_input($tip_prom) . "\">" . $tip_prom_look . ""; ?>
<?php } else { ?>
<?php

$tip_prom_look = "";
 if ($this->tip_prom == "1") { $tip_prom_look .= "PORCENTAJE" ;} 
 if ($this->tip_prom == "2") { $tip_prom_look .= "OBSEQUIO (COBRO DE IVA)" ;} 
 if ($this->tip_prom == "3") { $tip_prom_look .= "OBSEQUIO SIN IVA" ;} 
 if ($this->tip_prom == "7") { $tip_prom_look .= "2x1" ;} 
 if ($this->tip_prom == "8") { $tip_prom_look .= "VENTAS CRUZADAS" ;} 
 if ($this->tip_prom == "4") { $tip_prom_look .= "MENOR AL COSTO" ;} 
 if ($this->tip_prom == "6") { $tip_prom_look .= "FIDELIZACIÓN PRODUCTOS" ;} 
 if (empty($tip_prom_look)) { $tip_prom_look = $this->tip_prom; }
?>
<span id="id_read_on_tip_prom" class="css_tip_prom_line"  style="<?php echo $sStyleReadLab_tip_prom; ?>"><?php echo $this->form_format_readonly("tip_prom", $this->form_encode_input($tip_prom_look)); ?></span><span id="id_read_off_tip_prom" class="css_read_off_tip_prom<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_tip_prom; ?>">
 <span id="idAjaxSelect_tip_prom" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOdd css_tip_prom_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_tip_prom" name="tip_prom" size="1" alt="{type: 'select', enterTab: false}">
 <option  value="1" <?php  if ($this->tip_prom == "1") { echo " selected" ;} ?>>PORCENTAJE</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_tip_prom'][] = '1'; ?>
 <option  value="2" <?php  if ($this->tip_prom == "2") { echo " selected" ;} ?>>OBSEQUIO (COBRO DE IVA)</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_tip_prom'][] = '2'; ?>
 <option  value="3" <?php  if ($this->tip_prom == "3") { echo " selected" ;} ?>>OBSEQUIO SIN IVA</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_tip_prom'][] = '3'; ?>
 <option  value="7" <?php  if ($this->tip_prom == "7") { echo " selected" ;} ?>>2x1</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_tip_prom'][] = '7'; ?>
 <option  value="8" <?php  if ($this->tip_prom == "8") { echo " selected" ;} ?>>VENTAS CRUZADAS</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_tip_prom'][] = '8'; ?>
 <option  value="4" <?php  if ($this->tip_prom == "4") { echo " selected" ;} ?>>MENOR AL COSTO</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_tip_prom'][] = '4'; ?>
 <option  value="6" <?php  if ($this->tip_prom == "6") { echo " selected" ;} ?>>FIDELIZACIÓN PRODUCTOS</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_tip_prom'][] = '6'; ?>
 </select></span>
</span><?php  }?>
</TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 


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
   if (!isset($this->nm_new_label['busqueda']))
   {
       $this->nm_new_label['busqueda'] = "Busqueda Articulo";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $busqueda = $this->busqueda;
   $sStyleHidden_busqueda = '';
   if (isset($this->nmgp_cmp_hidden['busqueda']) && $this->nmgp_cmp_hidden['busqueda'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['busqueda']);
       $sStyleHidden_busqueda = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_busqueda = 'display: none;';
   $sStyleReadInp_busqueda = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['busqueda']) && $this->nmgp_cmp_readonly['busqueda'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['busqueda']);
       $sStyleReadLab_busqueda = '';
       $sStyleReadInp_busqueda = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['busqueda']) && $this->nmgp_cmp_hidden['busqueda'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="busqueda" value="<?php echo $this->form_encode_input($this->busqueda) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_busqueda_label" id="hidden_field_label_busqueda" style="<?php echo $sStyleHidden_busqueda; ?>"><span id="id_label_busqueda"><?php echo $this->nm_new_label['busqueda']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['php_cmp_required']['busqueda']) || $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['php_cmp_required']['busqueda'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></TD>
    <TD class="scFormDataOdd css_busqueda_line" id="hidden_field_data_busqueda" style="<?php echo $sStyleHidden_busqueda; ?>">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["busqueda"]) &&  $this->nmgp_cmp_readonly["busqueda"] == "on") { 

$busqueda_look = "";
 if ($this->busqueda == "1") { $busqueda_look .= "CATEGORIAS" ;} 
 if ($this->busqueda == "2") { $busqueda_look .= "SUBCATEGORIA" ;} 
 if ($this->busqueda == "3") { $busqueda_look .= "MARCA" ;} 
 if ($this->busqueda == "4") { $busqueda_look .= "ARTICULO" ;} 
 if ($this->busqueda == "5") { $busqueda_look .= "TODOS" ;} 
 if ($this->busqueda == "6") { $busqueda_look .= "ARCHIVO PLANO" ;} 
 if (empty($busqueda_look)) { $busqueda_look = $this->busqueda; }
?>
<input type="hidden" name="busqueda" value="<?php echo $this->form_encode_input($busqueda) . "\">" . $busqueda_look . ""; ?>
<?php } else { ?>
<?php

$busqueda_look = "";
 if ($this->busqueda == "1") { $busqueda_look .= "CATEGORIAS" ;} 
 if ($this->busqueda == "2") { $busqueda_look .= "SUBCATEGORIA" ;} 
 if ($this->busqueda == "3") { $busqueda_look .= "MARCA" ;} 
 if ($this->busqueda == "4") { $busqueda_look .= "ARTICULO" ;} 
 if ($this->busqueda == "5") { $busqueda_look .= "TODOS" ;} 
 if ($this->busqueda == "6") { $busqueda_look .= "ARCHIVO PLANO" ;} 
 if (empty($busqueda_look)) { $busqueda_look = $this->busqueda; }
?>
<span id="id_read_on_busqueda" class="css_busqueda_line"  style="<?php echo $sStyleReadLab_busqueda; ?>"><?php echo $this->form_format_readonly("busqueda", $this->form_encode_input($busqueda_look)); ?></span><span id="id_read_off_busqueda" class="css_read_off_busqueda<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_busqueda; ?>">
 <span id="idAjaxSelect_busqueda" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOdd css_busqueda_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_busqueda" name="busqueda" size="1" alt="{type: 'select', enterTab: false}">
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_busqueda'][] = '0'; ?>
 <option value="0"></option>
 <option  value="1" <?php  if ($this->busqueda == "1") { echo " selected" ;} ?>>CATEGORIAS</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_busqueda'][] = '1'; ?>
 <option  value="2" <?php  if ($this->busqueda == "2") { echo " selected" ;} ?>>SUBCATEGORIA</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_busqueda'][] = '2'; ?>
 <option  value="3" <?php  if ($this->busqueda == "3") { echo " selected" ;} ?>>MARCA</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_busqueda'][] = '3'; ?>
 <option  value="4" <?php  if ($this->busqueda == "4") { echo " selected" ;} ?>>ARTICULO</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_busqueda'][] = '4'; ?>
 <option  value="5" <?php  if ($this->busqueda == "5") { echo " selected" ;} ?>>TODOS</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_busqueda'][] = '5'; ?>
 <option  value="6" <?php  if ($this->busqueda == "6") { echo " selected" ;} ?>>ARCHIVO PLANO</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_busqueda'][] = '6'; ?>
 </select></span>
</span><?php  }?>
</TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['dato_aux']))
   {
       $this->nm_new_label['dato_aux'] = "Categoria";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $dato_aux = $this->dato_aux;
   $sStyleHidden_dato_aux = '';
   if (isset($this->nmgp_cmp_hidden['dato_aux']) && $this->nmgp_cmp_hidden['dato_aux'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['dato_aux']);
       $sStyleHidden_dato_aux = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_dato_aux = 'display: none;';
   $sStyleReadInp_dato_aux = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['dato_aux']) && $this->nmgp_cmp_readonly['dato_aux'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['dato_aux']);
       $sStyleReadLab_dato_aux = '';
       $sStyleReadInp_dato_aux = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['dato_aux']) && $this->nmgp_cmp_hidden['dato_aux'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="dato_aux" value="<?php echo $this->form_encode_input($this->dato_aux) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php  $this->dato_aux_1 = explode(";", trim($this->dato_aux)) ; ?>
    <TD class="scFormLabelOdd scUiLabelWidthFix css_dato_aux_label" id="hidden_field_label_dato_aux" style="<?php echo $sStyleHidden_dato_aux; ?>"><span id="id_label_dato_aux"><?php echo $this->nm_new_label['dato_aux']; ?></span></TD>
    <TD class="scFormDataOdd css_dato_aux_line" id="hidden_field_data_dato_aux" style="<?php echo $sStyleHidden_dato_aux; ?>">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["dato_aux"]) &&  $this->nmgp_cmp_readonly["dato_aux"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_dato_aux']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_dato_aux'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_dato_aux']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_dato_aux'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_dato_aux']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_dato_aux'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_dato_aux']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_dato_aux'] = array(); 
    }

   $old_value_dato3 = $this->dato3;
   $old_value_valdes = $this->valdes;
   $old_value_vc_articulos_1 = $this->vc_articulos_1;
   $old_value_vc_articulos_2 = $this->vc_articulos_2;
   $old_value_vc_articulos_2_valor = $this->vc_articulos_2_valor;
   $this->nm_tira_formatacao();


   $unformatted_value_dato3 = $this->dato3;
   $unformatted_value_valdes = $this->valdes;
   $unformatted_value_vc_articulos_1 = $this->vc_articulos_1;
   $unformatted_value_vc_articulos_2 = $this->vc_articulos_2;
   $unformatted_value_vc_articulos_2_valor = $this->vc_articulos_2_valor;

   $dato1_val_str = "''";
   if (!empty($this->dato1))
   {
       if (is_array($this->dato1))
       {
           $Tmp_array = $this->dato1;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato1);
       }
       $dato1_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato1_val_str)
          {
             $dato1_val_str .= ", ";
          }
          $dato1_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $dato2_val_str = "''";
   if (!empty($this->dato2))
   {
       if (is_array($this->dato2))
       {
           $Tmp_array = $this->dato2;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato2);
       }
       $dato2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato2_val_str)
          {
             $dato2_val_str .= ", ";
          }
          $dato2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $dato_aux_val_str = "''";
   if (!empty($this->dato_aux))
   {
       if (is_array($this->dato_aux))
       {
           $Tmp_array = $this->dato_aux;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato_aux);
       }
       $dato_aux_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato_aux_val_str)
          {
             $dato_aux_val_str .= ", ";
          }
          $dato_aux_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT idgrupocat, nombre  FROM grupo_categoria  ORDER BY nombre";

   $this->dato3 = $old_value_dato3;
   $this->valdes = $old_value_valdes;
   $this->vc_articulos_1 = $old_value_vc_articulos_1;
   $this->vc_articulos_2 = $old_value_vc_articulos_2;
   $this->vc_articulos_2_valor = $old_value_vc_articulos_2_valor;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_dato_aux'][] = $rs->fields[0];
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
   $dato_aux_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->dato_aux_1))
          {
              foreach ($this->dato_aux_1 as $tmp_dato_aux)
              {
                  if (trim($tmp_dato_aux) === trim($cadaselect[1])) { $dato_aux_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->dato_aux) === trim($cadaselect[1])) { $dato_aux_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="dato_aux" value="<?php echo $this->form_encode_input($dato_aux) . "\">" . $dato_aux_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_dato_aux();
   $x = 0 ; 
   $dato_aux_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->dato_aux_1))
          {
              foreach ($this->dato_aux_1 as $tmp_dato_aux)
              {
                  if (trim($tmp_dato_aux) === trim($cadaselect[1])) { $dato_aux_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->dato_aux) === trim($cadaselect[1])) { $dato_aux_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($dato_aux_look))
          {
              $dato_aux_look = $this->dato_aux;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_dato_aux\" class=\"css_dato_aux_line\" style=\"" .  $sStyleReadLab_dato_aux . "\">" . $this->form_format_readonly("dato_aux", $this->form_encode_input($dato_aux_look)) . "</span><span id=\"id_read_off_dato_aux\" class=\"css_read_off_dato_aux" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_dato_aux . "\">";
   echo "<table style=\"display: inline-block\"><tr><td>" ; 
   echo " <span id=\"idAjaxSelect_dato_aux\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_dato_aux_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_dato_aux\" name=\"dato_aux_orig\" size=\"7\" multiple onDblClick=\"nm_add_sel('dato_aux_orig', 'dato_aux_dest', null);  \" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_dato_aux'][] = '0'; 
   echo "  <option value=\"0\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          foreach ($this->dato_aux_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  echo " disabled=\"disabled\" style=\"color: #A0A0A0\"";
                  break;
              }
          }
          echo ">" . str_replace('<', '&lt;',$cadaselect[0]) . "</option>" ; 
          echo "\r" ; 
          $x++ ; 
   }  ; 
   echo " </select></span>" ; 
   echo "</td>";
   echo "<td align=\"center\">";
   echo "<div class='scBtnPassField' id='dato_aux_all_right'>";
   echo 
        $sCondStyle = '';

        echo nmButtonOutput($this->arr_buttons, "bpassfld_rightall", "nm_add_all('dato_aux_orig', 'dato_aux_dest', null);    return false;", "nm_add_all('dato_aux_orig', 'dato_aux_dest', null);    return false;", "Bbpassfld_rightall", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");
;
   echo "</div>";
   echo "<div class='scBtnPassField'>";
   echo 
        $sCondStyle = '';

        echo nmButtonOutput($this->arr_buttons, "bpassfld_right", "nm_add_sel('dato_aux_orig', 'dato_aux_dest', null);    return false;", "nm_add_sel('dato_aux_orig', 'dato_aux_dest', null);    return false;", "Bbpassfld_righ", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");
;
   echo "</div>";
   echo "<div class='scBtnPassField'>";
   echo 
        $sCondStyle = '';

        echo nmButtonOutput($this->arr_buttons, "bpassfld_left", "nm_del_sel('dato_aux_dest', 'dato_aux_orig', null);    return false;", "nm_del_sel('dato_aux_dest', 'dato_aux_orig', null);    return false;", "Bbpassfld_left", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");
;
   echo "</div>";
   echo "<div class='scBtnPassField' id='dato_aux_all_left'>";
   echo 
        $sCondStyle = '';

        echo nmButtonOutput($this->arr_buttons, "bpassfld_leftall", "nm_del_all('dato_aux_dest', 'dato_aux_orig', null);    return false;", "nm_del_all('dato_aux_dest', 'dato_aux_orig', null);    return false;", "Bbpassfld_leftall", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");
;
   echo "</div>";
   echo "</td>";
   echo "<td>";
   echo " <select class=\"sc-js-input scFormObjectOdd css_dato_aux_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" name=\"dato_aux_dest\"  onBlur=\"scCssBlur(this);\"  onFocus=\"scCssFocus(this);\"  size=7 multiple onDblClick=\"nm_del_sel('dato_aux_dest', 'dato_aux_orig', null);  \" alt=\"{type: 'select', enterTab: false}\">";
   $x = 0 ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->dato_aux_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  echo "  <option value=\"$cadaselect[1]\" selected>" . str_replace('<', '&lt;',$cadaselect[0]) . "</option>"; 
                  break;
              }
          }
          $x++ ; 
   }  ; 
   echo " </select>" ; 
   echo " <input type=\"hidden\" name=\"dato_aux\" value=\"\">" ; 
   echo "</td></tr></table>";
   echo " <script>document.F1.dato_aux_dest.selectedIndex = -1;</script>" ; 
   echo "\r" ; 
   echo "</span>";
?> 
<?php  }?>
</TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['dato1']))
   {
       $this->nm_new_label['dato1'] = "SubCategoria";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $dato1 = $this->dato1;
   $sStyleHidden_dato1 = '';
   if (isset($this->nmgp_cmp_hidden['dato1']) && $this->nmgp_cmp_hidden['dato1'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['dato1']);
       $sStyleHidden_dato1 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_dato1 = 'display: none;';
   $sStyleReadInp_dato1 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['dato1']) && $this->nmgp_cmp_readonly['dato1'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['dato1']);
       $sStyleReadLab_dato1 = '';
       $sStyleReadInp_dato1 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['dato1']) && $this->nmgp_cmp_hidden['dato1'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="dato1" value="<?php echo $this->form_encode_input($this->dato1) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php  $this->dato1_1 = explode(";", trim($this->dato1)) ; ?>
    <TD class="scFormLabelOdd scUiLabelWidthFix css_dato1_label" id="hidden_field_label_dato1" style="<?php echo $sStyleHidden_dato1; ?>"><span id="id_label_dato1"><?php echo $this->nm_new_label['dato1']; ?></span></TD>
    <TD class="scFormDataOdd css_dato1_line" id="hidden_field_data_dato1" style="<?php echo $sStyleHidden_dato1; ?>">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["dato1"]) &&  $this->nmgp_cmp_readonly["dato1"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_dato1']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_dato1'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_dato1']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_dato1'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_dato1']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_dato1'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_dato1']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_dato1'] = array(); 
    }

   $old_value_dato3 = $this->dato3;
   $old_value_valdes = $this->valdes;
   $old_value_vc_articulos_1 = $this->vc_articulos_1;
   $old_value_vc_articulos_2 = $this->vc_articulos_2;
   $old_value_vc_articulos_2_valor = $this->vc_articulos_2_valor;
   $this->nm_tira_formatacao();


   $unformatted_value_dato3 = $this->dato3;
   $unformatted_value_valdes = $this->valdes;
   $unformatted_value_vc_articulos_1 = $this->vc_articulos_1;
   $unformatted_value_vc_articulos_2 = $this->vc_articulos_2;
   $unformatted_value_vc_articulos_2_valor = $this->vc_articulos_2_valor;

   $nm_comando = "SELECT idsubgrupo, nombre  FROM subgrupo  WHERE linea_negocio = " . $_SESSION['usr_empresa'] . " ORDER BY nombre";

   $this->dato3 = $old_value_dato3;
   $this->valdes = $old_value_valdes;
   $this->vc_articulos_1 = $old_value_vc_articulos_1;
   $this->vc_articulos_2 = $old_value_vc_articulos_2;
   $this->vc_articulos_2_valor = $old_value_vc_articulos_2_valor;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_dato1'][] = $rs->fields[0];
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
   $dato1_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->dato1_1))
          {
              foreach ($this->dato1_1 as $tmp_dato1)
              {
                  if (trim($tmp_dato1) === trim($cadaselect[1])) { $dato1_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->dato1) === trim($cadaselect[1])) { $dato1_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="dato1" value="<?php echo $this->form_encode_input($dato1) . "\">" . $dato1_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_dato1();
   $x = 0 ; 
   $dato1_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->dato1_1))
          {
              foreach ($this->dato1_1 as $tmp_dato1)
              {
                  if (trim($tmp_dato1) === trim($cadaselect[1])) { $dato1_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->dato1) === trim($cadaselect[1])) { $dato1_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($dato1_look))
          {
              $dato1_look = $this->dato1;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_dato1\" class=\"css_dato1_line\" style=\"" .  $sStyleReadLab_dato1 . "\">" . $this->form_format_readonly("dato1", $this->form_encode_input($dato1_look)) . "</span><span id=\"id_read_off_dato1\" class=\"css_read_off_dato1" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_dato1 . "\">";
   echo "<table style=\"display: inline-block\"><tr><td>" ; 
   echo " <span id=\"idAjaxSelect_dato1\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_dato1_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_dato1\" name=\"dato1_orig\" size=\"7\" multiple onDblClick=\"nm_add_sel('dato1_orig', 'dato1_dest', null);  \" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          foreach ($this->dato1_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  echo " disabled=\"disabled\" style=\"color: #A0A0A0\"";
                  break;
              }
          }
          echo ">" . str_replace('<', '&lt;',$cadaselect[0]) . "</option>" ; 
          echo "\r" ; 
          $x++ ; 
   }  ; 
   echo " </select></span>" ; 
   echo "</td>";
   echo "<td align=\"center\">";
   echo "<div class='scBtnPassField' id='dato1_all_right'>";
   echo 
        $sCondStyle = '';

        echo nmButtonOutput($this->arr_buttons, "bpassfld_rightall", "nm_add_all('dato1_orig', 'dato1_dest', null);    return false;", "nm_add_all('dato1_orig', 'dato1_dest', null);    return false;", "Bbpassfld_rightall", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");
;
   echo "</div>";
   echo "<div class='scBtnPassField'>";
   echo 
        $sCondStyle = '';

        echo nmButtonOutput($this->arr_buttons, "bpassfld_right", "nm_add_sel('dato1_orig', 'dato1_dest', null);    return false;", "nm_add_sel('dato1_orig', 'dato1_dest', null);    return false;", "Bbpassfld_righ", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");
;
   echo "</div>";
   echo "<div class='scBtnPassField'>";
   echo 
        $sCondStyle = '';

        echo nmButtonOutput($this->arr_buttons, "bpassfld_left", "nm_del_sel('dato1_dest', 'dato1_orig', null);    return false;", "nm_del_sel('dato1_dest', 'dato1_orig', null);    return false;", "Bbpassfld_left", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");
;
   echo "</div>";
   echo "<div class='scBtnPassField' id='dato1_all_left'>";
   echo 
        $sCondStyle = '';

        echo nmButtonOutput($this->arr_buttons, "bpassfld_leftall", "nm_del_all('dato1_dest', 'dato1_orig', null);    return false;", "nm_del_all('dato1_dest', 'dato1_orig', null);    return false;", "Bbpassfld_leftall", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");
;
   echo "</div>";
   echo "</td>";
   echo "<td>";
   echo " <select class=\"sc-js-input scFormObjectOdd css_dato1_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" name=\"dato1_dest\"  onBlur=\"scCssBlur(this);\"  onFocus=\"scCssFocus(this);\"  size=7 multiple onDblClick=\"nm_del_sel('dato1_dest', 'dato1_orig', null);  \" alt=\"{type: 'select', enterTab: false}\">";
   $x = 0 ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->dato1_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  echo "  <option value=\"$cadaselect[1]\" selected>" . str_replace('<', '&lt;',$cadaselect[0]) . "</option>"; 
                  break;
              }
          }
          $x++ ; 
   }  ; 
   echo " </select>" ; 
   echo " <input type=\"hidden\" name=\"dato1\" value=\"\">" ; 
   echo "</td></tr></table>";
   echo " <script>document.F1.dato1_dest.selectedIndex = -1;</script>" ; 
   echo "\r" ; 
   echo "</span>";
?> 
<?php  }?>
</TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['dato2']))
   {
       $this->nm_new_label['dato2'] = "Marca";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $dato2 = $this->dato2;
   $sStyleHidden_dato2 = '';
   if (isset($this->nmgp_cmp_hidden['dato2']) && $this->nmgp_cmp_hidden['dato2'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['dato2']);
       $sStyleHidden_dato2 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_dato2 = 'display: none;';
   $sStyleReadInp_dato2 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['dato2']) && $this->nmgp_cmp_readonly['dato2'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['dato2']);
       $sStyleReadLab_dato2 = '';
       $sStyleReadInp_dato2 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['dato2']) && $this->nmgp_cmp_hidden['dato2'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="dato2" value="<?php echo $this->form_encode_input($this->dato2) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php  $this->dato2_1 = explode(";", trim($this->dato2)) ; ?>
    <TD class="scFormLabelOdd scUiLabelWidthFix css_dato2_label" id="hidden_field_label_dato2" style="<?php echo $sStyleHidden_dato2; ?>"><span id="id_label_dato2"><?php echo $this->nm_new_label['dato2']; ?></span></TD>
    <TD class="scFormDataOdd css_dato2_line" id="hidden_field_data_dato2" style="<?php echo $sStyleHidden_dato2; ?>">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["dato2"]) &&  $this->nmgp_cmp_readonly["dato2"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_dato2']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_dato2'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_dato2']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_dato2'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_dato2']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_dato2'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_dato2']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_dato2'] = array(); 
    }

   $old_value_dato3 = $this->dato3;
   $old_value_valdes = $this->valdes;
   $old_value_vc_articulos_1 = $this->vc_articulos_1;
   $old_value_vc_articulos_2 = $this->vc_articulos_2;
   $old_value_vc_articulos_2_valor = $this->vc_articulos_2_valor;
   $this->nm_tira_formatacao();


   $unformatted_value_dato3 = $this->dato3;
   $unformatted_value_valdes = $this->valdes;
   $unformatted_value_vc_articulos_1 = $this->vc_articulos_1;
   $unformatted_value_vc_articulos_2 = $this->vc_articulos_2;
   $unformatted_value_vc_articulos_2_valor = $this->vc_articulos_2_valor;

   $dato1_val_str = "''";
   if (!empty($this->dato1))
   {
       if (is_array($this->dato1))
       {
           $Tmp_array = $this->dato1;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato1);
       }
       $dato1_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato1_val_str)
          {
             $dato1_val_str .= ", ";
          }
          $dato1_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $dato2_val_str = "''";
   if (!empty($this->dato2))
   {
       if (is_array($this->dato2))
       {
           $Tmp_array = $this->dato2;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato2);
       }
       $dato2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato2_val_str)
          {
             $dato2_val_str .= ", ";
          }
          $dato2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $dato_aux_val_str = "''";
   if (!empty($this->dato_aux))
   {
       if (is_array($this->dato_aux))
       {
           $Tmp_array = $this->dato_aux;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato_aux);
       }
       $dato_aux_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato_aux_val_str)
          {
             $dato_aux_val_str .= ", ";
          }
          $dato_aux_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_marcas, marca  FROM marcas  ORDER BY marca";

   $this->dato3 = $old_value_dato3;
   $this->valdes = $old_value_valdes;
   $this->vc_articulos_1 = $old_value_vc_articulos_1;
   $this->vc_articulos_2 = $old_value_vc_articulos_2;
   $this->vc_articulos_2_valor = $old_value_vc_articulos_2_valor;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_dato2'][] = $rs->fields[0];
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
   $dato2_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->dato2_1))
          {
              foreach ($this->dato2_1 as $tmp_dato2)
              {
                  if (trim($tmp_dato2) === trim($cadaselect[1])) { $dato2_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->dato2) === trim($cadaselect[1])) { $dato2_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="dato2" value="<?php echo $this->form_encode_input($dato2) . "\">" . $dato2_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_dato2();
   $x = 0 ; 
   $dato2_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->dato2_1))
          {
              foreach ($this->dato2_1 as $tmp_dato2)
              {
                  if (trim($tmp_dato2) === trim($cadaselect[1])) { $dato2_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->dato2) === trim($cadaselect[1])) { $dato2_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($dato2_look))
          {
              $dato2_look = $this->dato2;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_dato2\" class=\"css_dato2_line\" style=\"" .  $sStyleReadLab_dato2 . "\">" . $this->form_format_readonly("dato2", $this->form_encode_input($dato2_look)) . "</span><span id=\"id_read_off_dato2\" class=\"css_read_off_dato2" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_dato2 . "\">";
   echo "<table style=\"display: inline-block\"><tr><td>" ; 
   echo " <span id=\"idAjaxSelect_dato2\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_dato2_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_dato2\" name=\"dato2_orig\" size=\"7\" multiple onDblClick=\"nm_add_sel('dato2_orig', 'dato2_dest', null);  \" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          foreach ($this->dato2_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  echo " disabled=\"disabled\" style=\"color: #A0A0A0\"";
                  break;
              }
          }
          echo ">" . str_replace('<', '&lt;',$cadaselect[0]) . "</option>" ; 
          echo "\r" ; 
          $x++ ; 
   }  ; 
   echo " </select></span>" ; 
   echo "</td>";
   echo "<td align=\"center\">";
   echo "<div class='scBtnPassField' id='dato2_all_right'>";
   echo 
        $sCondStyle = '';

        echo nmButtonOutput($this->arr_buttons, "bpassfld_rightall", "nm_add_all('dato2_orig', 'dato2_dest', null);    return false;", "nm_add_all('dato2_orig', 'dato2_dest', null);    return false;", "Bbpassfld_rightall", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");
;
   echo "</div>";
   echo "<div class='scBtnPassField'>";
   echo 
        $sCondStyle = '';

        echo nmButtonOutput($this->arr_buttons, "bpassfld_right", "nm_add_sel('dato2_orig', 'dato2_dest', null);    return false;", "nm_add_sel('dato2_orig', 'dato2_dest', null);    return false;", "Bbpassfld_righ", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");
;
   echo "</div>";
   echo "<div class='scBtnPassField'>";
   echo 
        $sCondStyle = '';

        echo nmButtonOutput($this->arr_buttons, "bpassfld_left", "nm_del_sel('dato2_dest', 'dato2_orig', null);    return false;", "nm_del_sel('dato2_dest', 'dato2_orig', null);    return false;", "Bbpassfld_left", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");
;
   echo "</div>";
   echo "<div class='scBtnPassField' id='dato2_all_left'>";
   echo 
        $sCondStyle = '';

        echo nmButtonOutput($this->arr_buttons, "bpassfld_leftall", "nm_del_all('dato2_dest', 'dato2_orig', null);    return false;", "nm_del_all('dato2_dest', 'dato2_orig', null);    return false;", "Bbpassfld_leftall", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");
;
   echo "</div>";
   echo "</td>";
   echo "<td>";
   echo " <select class=\"sc-js-input scFormObjectOdd css_dato2_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" name=\"dato2_dest\"  onBlur=\"scCssBlur(this);\"  onFocus=\"scCssFocus(this);\"  size=7 multiple onDblClick=\"nm_del_sel('dato2_dest', 'dato2_orig', null);  \" alt=\"{type: 'select', enterTab: false}\">";
   $x = 0 ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->dato2_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  echo "  <option value=\"$cadaselect[1]\" selected>" . str_replace('<', '&lt;',$cadaselect[0]) . "</option>"; 
                  break;
              }
          }
          $x++ ; 
   }  ; 
   echo " </select>" ; 
   echo " <input type=\"hidden\" name=\"dato2\" value=\"\">" ; 
   echo "</td></tr></table>";
   echo " <script>document.F1.dato2_dest.selectedIndex = -1;</script>" ; 
   echo "\r" ; 
   echo "</span>";
?> 
<?php  }?>
</TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['dato3']))
    {
        $this->nm_new_label['dato3'] = "Articulo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $dato3 = $this->dato3;
   $sStyleHidden_dato3 = '';
   if (isset($this->nmgp_cmp_hidden['dato3']) && $this->nmgp_cmp_hidden['dato3'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['dato3']);
       $sStyleHidden_dato3 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_dato3 = 'display: none;';
   $sStyleReadInp_dato3 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['dato3']) && $this->nmgp_cmp_readonly['dato3'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['dato3']);
       $sStyleReadLab_dato3 = '';
       $sStyleReadInp_dato3 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['dato3']) && $this->nmgp_cmp_hidden['dato3'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="dato3" value="<?php echo $this->form_encode_input($dato3) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_dato3_label" id="hidden_field_label_dato3" style="<?php echo $sStyleHidden_dato3; ?>"><span id="id_label_dato3"><?php echo $this->nm_new_label['dato3']; ?></span></TD>
    <TD class="scFormDataOdd css_dato3_line" id="hidden_field_data_dato3" style="<?php echo $sStyleHidden_dato3; ?>">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["dato3"]) &&  $this->nmgp_cmp_readonly["dato3"] == "on") { 

 ?>
<input type="hidden" name="dato3" value="<?php echo $this->form_encode_input($dato3) . "\">" . $dato3 . ""; ?>
<?php } else { ?>

<?php
$aRecData['dato3'] = $this->dato3;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_dato3']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_dato3'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_dato3']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_dato3'] = array(); 
    }

   $old_value_dato3 = $this->dato3;
   $old_value_valdes = $this->valdes;
   $old_value_vc_articulos_1 = $this->vc_articulos_1;
   $old_value_vc_articulos_2 = $this->vc_articulos_2;
   $old_value_vc_articulos_2_valor = $this->vc_articulos_2_valor;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("dato3");

   $unformatted_value_dato3 = $this->dato3;
   $unformatted_value_valdes = $this->valdes;
   $unformatted_value_vc_articulos_1 = $this->vc_articulos_1;
   $unformatted_value_vc_articulos_2 = $this->vc_articulos_2;
   $unformatted_value_vc_articulos_2_valor = $this->vc_articulos_2_valor;

   $dato1_val_str = "''";
   if (!empty($this->dato1))
   {
       if (is_array($this->dato1))
       {
           $Tmp_array = $this->dato1;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato1);
       }
       $dato1_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato1_val_str)
          {
             $dato1_val_str .= ", ";
          }
          $dato1_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $dato2_val_str = "''";
   if (!empty($this->dato2))
   {
       if (is_array($this->dato2))
       {
           $Tmp_array = $this->dato2;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato2);
       }
       $dato2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato2_val_str)
          {
             $dato2_val_str .= ", ";
          }
          $dato2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $dato_aux_val_str = "''";
   if (!empty($this->dato_aux))
   {
       if (is_array($this->dato_aux))
       {
           $Tmp_array = $this->dato_aux;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato_aux);
       }
       $dato_aux_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato_aux_val_str)
          {
             $dato_aux_val_str .= ", ";
          }
          $dato_aux_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT idarticulo, Name_exp_2 FROM buscar_articulos WHERE (1  " . $_SESSION['busqueda3'] . ") AND idarticulo = " . substr($this->Db->qstr($this->dato3), 1, -1) . " ORDER BY Name_exp_2";

   $this->dato3 = $old_value_dato3;
   $this->valdes = $old_value_valdes;
   $this->vc_articulos_1 = $old_value_vc_articulos_1;
   $this->vc_articulos_2 = $old_value_vc_articulos_2;
   $this->vc_articulos_2_valor = $old_value_vc_articulos_2_valor;

   if ('' != $this->dato3)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_dato3'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_dato3])) ? $aLookup[0][$unformatted_value_dato3] : $this->dato3;
$dato3_look = (isset($aLookup[0][$unformatted_value_dato3])) ? $aLookup[0][$unformatted_value_dato3] : $this->dato3;
?>
<span id="id_read_on_dato3" class="sc-ui-readonly-dato3 css_dato3_line" style="<?php echo $sStyleReadLab_dato3; ?>"><?php echo $this->form_format_readonly("dato3", str_replace("<", "&lt;", $dato3_look)); ?></span><span id="id_read_off_dato3" class="css_read_off_dato3<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_dato3; ?>">
 <input class="sc-js-input scFormObjectOdd css_dato3_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_dato3" type=text name="dato3" value="<?php echo $this->form_encode_input($dato3) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 20, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['dato3']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['dato3']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['dato3']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['dato3'] = $this->dato3;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_dato3']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_dato3'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_dato3']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_dato3'] = array(); 
    }

   $old_value_dato3 = $this->dato3;
   $old_value_valdes = $this->valdes;
   $old_value_vc_articulos_1 = $this->vc_articulos_1;
   $old_value_vc_articulos_2 = $this->vc_articulos_2;
   $old_value_vc_articulos_2_valor = $this->vc_articulos_2_valor;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("dato3");

   $unformatted_value_dato3 = $this->dato3;
   $unformatted_value_valdes = $this->valdes;
   $unformatted_value_vc_articulos_1 = $this->vc_articulos_1;
   $unformatted_value_vc_articulos_2 = $this->vc_articulos_2;
   $unformatted_value_vc_articulos_2_valor = $this->vc_articulos_2_valor;

   $dato1_val_str = "''";
   if (!empty($this->dato1))
   {
       if (is_array($this->dato1))
       {
           $Tmp_array = $this->dato1;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato1);
       }
       $dato1_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato1_val_str)
          {
             $dato1_val_str .= ", ";
          }
          $dato1_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $dato2_val_str = "''";
   if (!empty($this->dato2))
   {
       if (is_array($this->dato2))
       {
           $Tmp_array = $this->dato2;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato2);
       }
       $dato2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato2_val_str)
          {
             $dato2_val_str .= ", ";
          }
          $dato2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $dato_aux_val_str = "''";
   if (!empty($this->dato_aux))
   {
       if (is_array($this->dato_aux))
       {
           $Tmp_array = $this->dato_aux;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato_aux);
       }
       $dato_aux_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato_aux_val_str)
          {
             $dato_aux_val_str .= ", ";
          }
          $dato_aux_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT idarticulo, Name_exp_2 FROM buscar_articulos WHERE (1  " . $_SESSION['busqueda3'] . ") AND idarticulo = " . substr($this->Db->qstr($this->dato3), 1, -1) . " ORDER BY Name_exp_2";

   $this->dato3 = $old_value_dato3;
   $this->valdes = $old_value_valdes;
   $this->vc_articulos_1 = $old_value_vc_articulos_1;
   $this->vc_articulos_2 = $old_value_vc_articulos_2;
   $this->vc_articulos_2_valor = $old_value_vc_articulos_2_valor;

   if ('' != $this->dato3)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_dato3'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_dato3])) ? $aLookup[0][$unformatted_value_dato3] : '';
$dato3_look = (isset($aLookup[0][$unformatted_value_dato3])) ? $aLookup[0][$unformatted_value_dato3] : '';
?>
<input type="text" id="id_ac_dato3" name="dato3_autocomp" class="scFormObjectOdd sc-ui-autocomp-dato3 css_dato3_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="30" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 20, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['dato3']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['dato3']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['dato3']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['archivo_plano']))
    {
        $this->nm_new_label['archivo_plano'] = "Archivo plano";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $archivo_plano = $this->archivo_plano;
   $sStyleHidden_archivo_plano = '';
   if (isset($this->nmgp_cmp_hidden['archivo_plano']) && $this->nmgp_cmp_hidden['archivo_plano'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['archivo_plano']);
       $sStyleHidden_archivo_plano = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_archivo_plano = 'display: none;';
   $sStyleReadInp_archivo_plano = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['archivo_plano']) && $this->nmgp_cmp_readonly['archivo_plano'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['archivo_plano']);
       $sStyleReadLab_archivo_plano = '';
       $sStyleReadInp_archivo_plano = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['archivo_plano']) && $this->nmgp_cmp_hidden['archivo_plano'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="archivo_plano" value="<?php echo $this->form_encode_input($archivo_plano) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_archivo_plano_label" id="hidden_field_label_archivo_plano" style="<?php echo $sStyleHidden_archivo_plano; ?>"><span id="id_label_archivo_plano"><?php echo $this->nm_new_label['archivo_plano']; ?></span><span class="css_archivo_plano_label scFormDataHelpOdd">&nbsp;<div class="block_links">
		<a href="../blank_descargar_plantilla_promo/index.php?plantilla_articulo_promo=PLANTILLA_ARTICULO_PROMO.xlsx" style="margin-bottom: 4px;" download>
			Plantilla
		</a>

	</div>
</span></TD>
    <TD class="scFormDataOdd css_archivo_plano_line" id="hidden_field_data_archivo_plano" style="<?php echo $sStyleHidden_archivo_plano; ?>">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["archivo_plano"]) &&  $this->nmgp_cmp_readonly["archivo_plano"] == "on") { 

 ?>
<input type="hidden" name="archivo_plano" value="<?php echo $this->form_encode_input($archivo_plano) . "\"><img id=\"archivo_plano_img_uploading\" style=\"display: none\" border=\"0\" src=\"" . $this->Ini->path_icones . "/scriptcase__NM__ajax_load.gif\" align=\"absmiddle\" /><span id=\"id_ajax_doc_archivo_plano\"><a href=\"javascript:nm_mostra_doc('0', '" . str_replace(array("'", '%'), array("\'", '**Perc**'), substr($sTmpFile_archivo_plano, 3)) . "', 'control_promociones')\">" . $archivo_plano . "</a></span>"; ?>
<?php } else { ?>
<span id="id_read_on_archivo_plano" class="scFormLinkOdd sc-ui-readonly-archivo_plano css_archivo_plano_line" style="<?php echo $sStyleReadLab_archivo_plano; ?>"><?php echo $this->form_format_readonly("archivo_plano", $this->archivo_plano) ?></span><span id="id_read_off_archivo_plano" class="css_read_off_archivo_plano" style="white-space: nowrap;<?php echo $sStyleReadInp_archivo_plano; ?>"><span style="display:inline-block"><span id="sc-id-upload-select-archivo_plano" class="fileinput-button fileinput-button-padding scButton_default">
 <span><?php echo $this->Ini->Nm_lang['lang_select_file'] ?></span>

 <input class="sc-js-input scFormObjectOdd css_archivo_plano_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" title="<?php echo $this->Ini->Nm_lang['lang_select_file'] ?>" type="file" name="archivo_plano[]" id="id_sc_field_archivo_plano" ></span></span>
<?php
   $sCheckInsert = "";
?>
<span id="chk_ajax_img_archivo_plano"<?php if ($this->nmgp_opcao == "novo" || empty($archivo_plano)) { echo " style=\"display: none\""; } ?>> <input type=checkbox name="archivo_plano_limpa" value="<?php echo $archivo_plano_limpa . '" '; if ($archivo_plano_limpa == "S"){echo "checked ";} ?> onclick="this.value = ''; if (this.checked){ this.value = 'S'};<?php echo $sCheckInsert ?>"><?php echo $this->Ini->Nm_lang['lang_btns_dele_hint']; ?> &nbsp;</span><img id="archivo_plano_img_uploading" style="display: none" border="0" src="<?php echo $this->Ini->path_icones; ?>/scriptcase__NM__ajax_load.gif" align="absmiddle" /><span id="id_ajax_doc_archivo_plano"><a href="javascript:nm_mostra_doc('0', '<?php echo str_replace(array("'", '%'), array("\'", '**Perc**'), substr($sTmpFile_archivo_plano, 3)); ?>', 'control_promociones')"><?php echo $archivo_plano ?></a></span><div id="id_img_loader_archivo_plano" class="progress progress-success progress-striped active scProgressBarStart" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" style="display: none"><div class="bar scProgressBarLoading">&nbsp;</div></div><img id="id_ajax_loader_archivo_plano" src="<?php echo $this->Ini->path_icones ?>/scriptcase__NM__ajax_load.gif" style="display: none" /></span><?php } ?>
</TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['valdes']))
    {
        $this->nm_new_label['valdes'] = "Vlr . Redimir";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $valdes = $this->valdes;
   $sStyleHidden_valdes = '';
   if (isset($this->nmgp_cmp_hidden['valdes']) && $this->nmgp_cmp_hidden['valdes'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['valdes']);
       $sStyleHidden_valdes = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_valdes = 'display: none;';
   $sStyleReadInp_valdes = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['valdes']) && $this->nmgp_cmp_readonly['valdes'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['valdes']);
       $sStyleReadLab_valdes = '';
       $sStyleReadInp_valdes = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['valdes']) && $this->nmgp_cmp_hidden['valdes'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="valdes" value="<?php echo $this->form_encode_input($valdes) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_valdes_label" id="hidden_field_label_valdes" style="<?php echo $sStyleHidden_valdes; ?>"><span id="id_label_valdes"><?php echo $this->nm_new_label['valdes']; ?></span></TD>
    <TD class="scFormDataOdd css_valdes_line" id="hidden_field_data_valdes" style="<?php echo $sStyleHidden_valdes; ?>">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["valdes"]) &&  $this->nmgp_cmp_readonly["valdes"] == "on") { 

 ?>
<input type="hidden" name="valdes" value="<?php echo $this->form_encode_input($valdes) . "\">" . $valdes . ""; ?>
<?php } else { ?>
<span id="id_read_on_valdes" class="sc-ui-readonly-valdes css_valdes_line" style="<?php echo $sStyleReadLab_valdes; ?>"><?php echo $this->form_format_readonly("valdes", $this->form_encode_input($this->valdes)); ?></span><span id="id_read_off_valdes" class="css_read_off_valdes<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_valdes; ?>">
 <input class="sc-js-input scFormObjectOdd css_valdes_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_valdes" type=text name="valdes" value="<?php echo $this->form_encode_input($valdes) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'integer', maxLength: 20, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['valdes']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['valdes']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['valdes']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['archivo_plano_21']))
    {
        $this->nm_new_label['archivo_plano_21'] = "Archivo plano";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $archivo_plano_21 = $this->archivo_plano_21;
   $sStyleHidden_archivo_plano_21 = '';
   if (isset($this->nmgp_cmp_hidden['archivo_plano_21']) && $this->nmgp_cmp_hidden['archivo_plano_21'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['archivo_plano_21']);
       $sStyleHidden_archivo_plano_21 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_archivo_plano_21 = 'display: none;';
   $sStyleReadInp_archivo_plano_21 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['archivo_plano_21']) && $this->nmgp_cmp_readonly['archivo_plano_21'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['archivo_plano_21']);
       $sStyleReadLab_archivo_plano_21 = '';
       $sStyleReadInp_archivo_plano_21 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['archivo_plano_21']) && $this->nmgp_cmp_hidden['archivo_plano_21'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="archivo_plano_21" value="<?php echo $this->form_encode_input($archivo_plano_21) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_archivo_plano_21_label" id="hidden_field_label_archivo_plano_21" style="<?php echo $sStyleHidden_archivo_plano_21; ?>"><span id="id_label_archivo_plano_21"><?php echo $this->nm_new_label['archivo_plano_21']; ?></span><span class="css_archivo_plano_21_label scFormDataHelpOdd">&nbsp;<div class="block_links">
		<a href="../blank_descargar_plantilla_promo/index.php?plantilla_articulo_promo=PLANTILLA_ARTICULO_2X1.xlsx" style="margin-bottom: 4px;" download>
			Plantilla
		</a>

	</div>
</span></TD>
    <TD class="scFormDataOdd css_archivo_plano_21_line" id="hidden_field_data_archivo_plano_21" style="<?php echo $sStyleHidden_archivo_plano_21; ?>">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["archivo_plano_21"]) &&  $this->nmgp_cmp_readonly["archivo_plano_21"] == "on") { 

 ?>
<input type="hidden" name="archivo_plano_21" value="<?php echo $this->form_encode_input($archivo_plano_21) . "\"><img id=\"archivo_plano_21_img_uploading\" style=\"display: none\" border=\"0\" src=\"" . $this->Ini->path_icones . "/scriptcase__NM__ajax_load.gif\" align=\"absmiddle\" /><span id=\"id_ajax_doc_archivo_plano_21\"><a href=\"javascript:nm_mostra_doc('2', '" . str_replace(array("'", '%'), array("\'", '**Perc**'), substr($sTmpFile_archivo_plano_21, 3)) . "', 'control_promociones')\">" . $archivo_plano_21 . "</a></span>"; ?>
<?php } else { ?>
<span id="id_read_on_archivo_plano_21" class="scFormLinkOdd sc-ui-readonly-archivo_plano_21 css_archivo_plano_21_line" style="<?php echo $sStyleReadLab_archivo_plano_21; ?>"><?php echo $this->form_format_readonly("archivo_plano_21", $this->archivo_plano_21) ?></span><span id="id_read_off_archivo_plano_21" class="css_read_off_archivo_plano_21" style="white-space: nowrap;<?php echo $sStyleReadInp_archivo_plano_21; ?>"><span style="display:inline-block"><span id="sc-id-upload-select-archivo_plano_21" class="fileinput-button fileinput-button-padding scButton_default">
 <span><?php echo $this->Ini->Nm_lang['lang_select_file'] ?></span>

 <input class="sc-js-input scFormObjectOdd css_archivo_plano_21_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" title="<?php echo $this->Ini->Nm_lang['lang_select_file'] ?>" type="file" name="archivo_plano_21[]" id="id_sc_field_archivo_plano_21" ></span></span>
<?php
   $sCheckInsert = "";
?>
<span id="chk_ajax_img_archivo_plano_21"<?php if ($this->nmgp_opcao == "novo" || empty($archivo_plano_21)) { echo " style=\"display: none\""; } ?>> <input type=checkbox name="archivo_plano_21_limpa" value="<?php echo $archivo_plano_21_limpa . '" '; if ($archivo_plano_21_limpa == "S"){echo "checked ";} ?> onclick="this.value = ''; if (this.checked){ this.value = 'S'};<?php echo $sCheckInsert ?>"><?php echo $this->Ini->Nm_lang['lang_btns_dele_hint']; ?> &nbsp;</span><img id="archivo_plano_21_img_uploading" style="display: none" border="0" src="<?php echo $this->Ini->path_icones; ?>/scriptcase__NM__ajax_load.gif" align="absmiddle" /><span id="id_ajax_doc_archivo_plano_21"><a href="javascript:nm_mostra_doc('2', '<?php echo str_replace(array("'", '%'), array("\'", '**Perc**'), substr($sTmpFile_archivo_plano_21, 3)); ?>', 'control_promociones')"><?php echo $archivo_plano_21 ?></a></span><div id="id_img_loader_archivo_plano_21" class="progress progress-success progress-striped active scProgressBarStart" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" style="display: none"><div class="bar scProgressBarLoading">&nbsp;</div></div><img id="id_ajax_loader_archivo_plano_21" src="<?php echo $this->Ini->path_icones ?>/scriptcase__NM__ajax_load.gif" style="display: none" /></span><?php } ?>
</TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['archivo_plano_costo']))
    {
        $this->nm_new_label['archivo_plano_costo'] = "Archivo plano";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $archivo_plano_costo = $this->archivo_plano_costo;
   $sStyleHidden_archivo_plano_costo = '';
   if (isset($this->nmgp_cmp_hidden['archivo_plano_costo']) && $this->nmgp_cmp_hidden['archivo_plano_costo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['archivo_plano_costo']);
       $sStyleHidden_archivo_plano_costo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_archivo_plano_costo = 'display: none;';
   $sStyleReadInp_archivo_plano_costo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['archivo_plano_costo']) && $this->nmgp_cmp_readonly['archivo_plano_costo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['archivo_plano_costo']);
       $sStyleReadLab_archivo_plano_costo = '';
       $sStyleReadInp_archivo_plano_costo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['archivo_plano_costo']) && $this->nmgp_cmp_hidden['archivo_plano_costo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="archivo_plano_costo" value="<?php echo $this->form_encode_input($archivo_plano_costo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_archivo_plano_costo_label" id="hidden_field_label_archivo_plano_costo" style="<?php echo $sStyleHidden_archivo_plano_costo; ?>"><span id="id_label_archivo_plano_costo"><?php echo $this->nm_new_label['archivo_plano_costo']; ?></span><span class="css_archivo_plano_costo_label scFormDataHelpOdd">&nbsp;<div class="block_links">
		<a href="../blank_descargar_plantilla_promo/index.php?plantilla_articulo_promo=PLANTILLA_ARTICULO_MENOR_AL_COSTO.xlsx" style="margin-bottom: 4px;" download>
			Plantilla
		</a>

	</div>
</span></TD>
    <TD class="scFormDataOdd css_archivo_plano_costo_line" id="hidden_field_data_archivo_plano_costo" style="<?php echo $sStyleHidden_archivo_plano_costo; ?>">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["archivo_plano_costo"]) &&  $this->nmgp_cmp_readonly["archivo_plano_costo"] == "on") { 

 ?>
<input type="hidden" name="archivo_plano_costo" value="<?php echo $this->form_encode_input($archivo_plano_costo) . "\"><img id=\"archivo_plano_costo_img_uploading\" style=\"display: none\" border=\"0\" src=\"" . $this->Ini->path_icones . "/scriptcase__NM__ajax_load.gif\" align=\"absmiddle\" /><span id=\"id_ajax_doc_archivo_plano_costo\"><a href=\"javascript:nm_mostra_doc('3', '" . str_replace(array("'", '%'), array("\'", '**Perc**'), substr($sTmpFile_archivo_plano_costo, 3)) . "', 'control_promociones')\">" . $archivo_plano_costo . "</a></span>"; ?>
<?php } else { ?>
<span id="id_read_on_archivo_plano_costo" class="scFormLinkOdd sc-ui-readonly-archivo_plano_costo css_archivo_plano_costo_line" style="<?php echo $sStyleReadLab_archivo_plano_costo; ?>"><?php echo $this->form_format_readonly("archivo_plano_costo", $this->archivo_plano_costo) ?></span><span id="id_read_off_archivo_plano_costo" class="css_read_off_archivo_plano_costo" style="white-space: nowrap;<?php echo $sStyleReadInp_archivo_plano_costo; ?>"><span style="display:inline-block"><span id="sc-id-upload-select-archivo_plano_costo" class="fileinput-button fileinput-button-padding scButton_default">
 <span><?php echo $this->Ini->Nm_lang['lang_select_file'] ?></span>

 <input class="sc-js-input scFormObjectOdd css_archivo_plano_costo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" title="<?php echo $this->Ini->Nm_lang['lang_select_file'] ?>" type="file" name="archivo_plano_costo[]" id="id_sc_field_archivo_plano_costo" ></span></span>
<?php
   $sCheckInsert = "";
?>
<span id="chk_ajax_img_archivo_plano_costo"<?php if ($this->nmgp_opcao == "novo" || empty($archivo_plano_costo)) { echo " style=\"display: none\""; } ?>> <input type=checkbox name="archivo_plano_costo_limpa" value="<?php echo $archivo_plano_costo_limpa . '" '; if ($archivo_plano_costo_limpa == "S"){echo "checked ";} ?> onclick="this.value = ''; if (this.checked){ this.value = 'S'};<?php echo $sCheckInsert ?>"><?php echo $this->Ini->Nm_lang['lang_btns_dele_hint']; ?> &nbsp;</span><img id="archivo_plano_costo_img_uploading" style="display: none" border="0" src="<?php echo $this->Ini->path_icones; ?>/scriptcase__NM__ajax_load.gif" align="absmiddle" /><span id="id_ajax_doc_archivo_plano_costo"><a href="javascript:nm_mostra_doc('3', '<?php echo str_replace(array("'", '%'), array("\'", '**Perc**'), substr($sTmpFile_archivo_plano_costo, 3)); ?>', 'control_promociones')"><?php echo $archivo_plano_costo ?></a></span><div id="id_img_loader_archivo_plano_costo" class="progress progress-success progress-striped active scProgressBarStart" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" style="display: none"><div class="bar scProgressBarLoading">&nbsp;</div></div><img id="id_ajax_loader_archivo_plano_costo" src="<?php echo $this->Ini->path_icones ?>/scriptcase__NM__ajax_load.gif" style="display: none" /></span><?php } ?>
</TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 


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
    if (!isset($this->nm_new_label['vc_busquedas']))
    {
        $this->nm_new_label['vc_busquedas'] = "Busqueda por";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $vc_busquedas = $this->vc_busquedas;
   $sStyleHidden_vc_busquedas = '';
   if (isset($this->nmgp_cmp_hidden['vc_busquedas']) && $this->nmgp_cmp_hidden['vc_busquedas'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['vc_busquedas']);
       $sStyleHidden_vc_busquedas = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_vc_busquedas = 'display: none;';
   $sStyleReadInp_vc_busquedas = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['vc_busquedas']) && $this->nmgp_cmp_readonly['vc_busquedas'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['vc_busquedas']);
       $sStyleReadLab_vc_busquedas = '';
       $sStyleReadInp_vc_busquedas = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['vc_busquedas']) && $this->nmgp_cmp_hidden['vc_busquedas'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="vc_busquedas" value="<?php echo $this->form_encode_input($vc_busquedas) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_vc_busquedas_label" id="hidden_field_label_vc_busquedas" style="<?php echo $sStyleHidden_vc_busquedas; ?>"><span id="id_label_vc_busquedas"><?php echo $this->nm_new_label['vc_busquedas']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['php_cmp_required']['vc_busquedas']) || $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['php_cmp_required']['vc_busquedas'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></TD>
    <TD class="scFormDataOdd css_vc_busquedas_line" id="hidden_field_data_vc_busquedas" style="<?php echo $sStyleHidden_vc_busquedas; ?>">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["vc_busquedas"]) &&  $this->nmgp_cmp_readonly["vc_busquedas"] == "on") { 

 if ("1" == $this->vc_busquedas) { $vc_busquedas_look = "ARTÍCULO";} 
 if ("2" == $this->vc_busquedas) { $vc_busquedas_look = "ARCHIVO PLANO";} 
?>
<input type="hidden" name="vc_busquedas" value="<?php echo $this->form_encode_input($vc_busquedas) . "\">" . $vc_busquedas_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->vc_busquedas) { $vc_busquedas_look = "ARTÍCULO";} 
 if ("2" == $this->vc_busquedas) { $vc_busquedas_look = "ARCHIVO PLANO";} 
?>
<span id="id_read_on_vc_busquedas"  class="css_vc_busquedas_line" style="<?php echo $sStyleReadLab_vc_busquedas; ?>"><?php echo $this->form_format_readonly("vc_busquedas", $this->form_encode_input($vc_busquedas_look)); ?></span><span id="id_read_off_vc_busquedas" class="css_read_off_vc_busquedas css_vc_busquedas_line" style="<?php echo $sStyleReadInp_vc_busquedas; ?>"><div id="idAjaxRadio_vc_busquedas" style="display: inline-block"  class="css_vc_busquedas_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_vc_busquedas_line"><?php $tempOptionId = "id-opt-vc_busquedas" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-vc_busquedas sc-ui-radio-vc_busquedas" type=radio name="vc_busquedas" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_vc_busquedas'][] = '1'; ?>
<?php  if ("1" == $this->vc_busquedas)  { echo " checked" ;} ?><?php  if (empty($this->vc_busquedas)) { echo " checked" ;} ?>  onClick="do_ajax_control_promociones_event_vc_busquedas_onclick();" ><label for="<?php echo $tempOptionId ?>">ARTÍCULO</label></TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_vc_busquedas_line"><?php $tempOptionId = "id-opt-vc_busquedas" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-vc_busquedas sc-ui-radio-vc_busquedas" type=radio name="vc_busquedas" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_vc_busquedas'][] = '2'; ?>
<?php  if ("2" == $this->vc_busquedas)  { echo " checked" ;} ?>  onClick="do_ajax_control_promociones_event_vc_busquedas_onclick();" ><label for="<?php echo $tempOptionId ?>">ARCHIVO PLANO</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
</TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['vc_articulos_1']))
    {
        $this->nm_new_label['vc_articulos_1'] = "Artículo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $vc_articulos_1 = $this->vc_articulos_1;
   $sStyleHidden_vc_articulos_1 = '';
   if (isset($this->nmgp_cmp_hidden['vc_articulos_1']) && $this->nmgp_cmp_hidden['vc_articulos_1'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['vc_articulos_1']);
       $sStyleHidden_vc_articulos_1 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_vc_articulos_1 = 'display: none;';
   $sStyleReadInp_vc_articulos_1 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['vc_articulos_1']) && $this->nmgp_cmp_readonly['vc_articulos_1'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['vc_articulos_1']);
       $sStyleReadLab_vc_articulos_1 = '';
       $sStyleReadInp_vc_articulos_1 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['vc_articulos_1']) && $this->nmgp_cmp_hidden['vc_articulos_1'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="vc_articulos_1" value="<?php echo $this->form_encode_input($vc_articulos_1) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_vc_articulos_1_label" id="hidden_field_label_vc_articulos_1" style="<?php echo $sStyleHidden_vc_articulos_1; ?>"><span id="id_label_vc_articulos_1"><?php echo $this->nm_new_label['vc_articulos_1']; ?></span><span class="scFormPopupBubble" style="display: inline-block"><span class="scFormPopupTrigger"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "return false;", "return false;", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span><table class="scFormPopup"><tbody><?php
if (isset($_SESSION['scriptcase']['reg_conf']['html_dir']) && $_SESSION['scriptcase']['reg_conf']['html_dir'] == " DIR='RTL'") {
?>
<tr><td class="scFormPopupTopRight scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopLeft scFormPopupCorner"></td></tr><tr><td class="scFormPopupRight"></td><td class="scFormPopupContent">Por la compra de este artículo<br><br />
vende el <b>Artículo a redimir</b><br><br />
a valor especial</td><td class="scFormPopupLeft"></td></tr><tr><td class="scFormPopupBottomRight scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomLeft scFormPopupCorner"></td></tr><?php
} else {
?>
<tr><td class="scFormPopupTopLeft scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopRight scFormPopupCorner"></td></tr><tr><td class="scFormPopupLeft"></td><td class="scFormPopupContent">Por la compra de este artículo<br><br />
vende el <b>Artículo a redimir</b><br><br />
a valor especial</td><td class="scFormPopupRight"></td></tr><tr><td class="scFormPopupBottomLeft scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomRight scFormPopupCorner"></td></tr><?php
}
?>
</tbody></table></span></TD>
    <TD class="scFormDataOdd css_vc_articulos_1_line" id="hidden_field_data_vc_articulos_1" style="<?php echo $sStyleHidden_vc_articulos_1; ?>">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["vc_articulos_1"]) &&  $this->nmgp_cmp_readonly["vc_articulos_1"] == "on") { 

 ?>
<input type="hidden" name="vc_articulos_1" value="<?php echo $this->form_encode_input($vc_articulos_1) . "\">" . $vc_articulos_1 . ""; ?>
<?php } else { ?>

<?php
$aRecData['vc_articulos_1'] = $this->vc_articulos_1;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_vc_articulos_1']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_vc_articulos_1'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_vc_articulos_1']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_vc_articulos_1'] = array(); 
    }

   $old_value_dato3 = $this->dato3;
   $old_value_valdes = $this->valdes;
   $old_value_vc_articulos_1 = $this->vc_articulos_1;
   $old_value_vc_articulos_2 = $this->vc_articulos_2;
   $old_value_vc_articulos_2_valor = $this->vc_articulos_2_valor;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("vc_articulos_1");

   $unformatted_value_dato3 = $this->dato3;
   $unformatted_value_valdes = $this->valdes;
   $unformatted_value_vc_articulos_1 = $this->vc_articulos_1;
   $unformatted_value_vc_articulos_2 = $this->vc_articulos_2;
   $unformatted_value_vc_articulos_2_valor = $this->vc_articulos_2_valor;

   $dato1_val_str = "''";
   if (!empty($this->dato1))
   {
       if (is_array($this->dato1))
       {
           $Tmp_array = $this->dato1;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato1);
       }
       $dato1_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato1_val_str)
          {
             $dato1_val_str .= ", ";
          }
          $dato1_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $dato2_val_str = "''";
   if (!empty($this->dato2))
   {
       if (is_array($this->dato2))
       {
           $Tmp_array = $this->dato2;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato2);
       }
       $dato2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato2_val_str)
          {
             $dato2_val_str .= ", ";
          }
          $dato2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $dato_aux_val_str = "''";
   if (!empty($this->dato_aux))
   {
       if (is_array($this->dato_aux))
       {
           $Tmp_array = $this->dato_aux;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato_aux);
       }
       $dato_aux_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato_aux_val_str)
          {
             $dato_aux_val_str .= ", ";
          }
          $dato_aux_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT idarticulo, Name_exp_2 FROM buscar_articulos WHERE (1  " . $_SESSION['busqueda3'] . ") AND idarticulo = " . substr($this->Db->qstr($this->vc_articulos_1), 1, -1) . " ORDER BY Name_exp_2";

   $this->dato3 = $old_value_dato3;
   $this->valdes = $old_value_valdes;
   $this->vc_articulos_1 = $old_value_vc_articulos_1;
   $this->vc_articulos_2 = $old_value_vc_articulos_2;
   $this->vc_articulos_2_valor = $old_value_vc_articulos_2_valor;

   if ('' != $this->vc_articulos_1)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_vc_articulos_1'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_vc_articulos_1])) ? $aLookup[0][$unformatted_value_vc_articulos_1] : $this->vc_articulos_1;
$vc_articulos_1_look = (isset($aLookup[0][$unformatted_value_vc_articulos_1])) ? $aLookup[0][$unformatted_value_vc_articulos_1] : $this->vc_articulos_1;
?>
<span id="id_read_on_vc_articulos_1" class="sc-ui-readonly-vc_articulos_1 css_vc_articulos_1_line" style="<?php echo $sStyleReadLab_vc_articulos_1; ?>"><?php echo $this->form_format_readonly("vc_articulos_1", str_replace("<", "&lt;", $vc_articulos_1_look)); ?></span><span id="id_read_off_vc_articulos_1" class="css_read_off_vc_articulos_1<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_vc_articulos_1; ?>">
 <input class="sc-js-input scFormObjectOdd css_vc_articulos_1_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_vc_articulos_1" type=text name="vc_articulos_1" value="<?php echo $this->form_encode_input($vc_articulos_1) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 20, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['vc_articulos_1']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['vc_articulos_1']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['vc_articulos_1']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['vc_articulos_1'] = $this->vc_articulos_1;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_vc_articulos_1']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_vc_articulos_1'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_vc_articulos_1']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_vc_articulos_1'] = array(); 
    }

   $old_value_dato3 = $this->dato3;
   $old_value_valdes = $this->valdes;
   $old_value_vc_articulos_1 = $this->vc_articulos_1;
   $old_value_vc_articulos_2 = $this->vc_articulos_2;
   $old_value_vc_articulos_2_valor = $this->vc_articulos_2_valor;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("vc_articulos_1");

   $unformatted_value_dato3 = $this->dato3;
   $unformatted_value_valdes = $this->valdes;
   $unformatted_value_vc_articulos_1 = $this->vc_articulos_1;
   $unformatted_value_vc_articulos_2 = $this->vc_articulos_2;
   $unformatted_value_vc_articulos_2_valor = $this->vc_articulos_2_valor;

   $dato1_val_str = "''";
   if (!empty($this->dato1))
   {
       if (is_array($this->dato1))
       {
           $Tmp_array = $this->dato1;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato1);
       }
       $dato1_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato1_val_str)
          {
             $dato1_val_str .= ", ";
          }
          $dato1_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $dato2_val_str = "''";
   if (!empty($this->dato2))
   {
       if (is_array($this->dato2))
       {
           $Tmp_array = $this->dato2;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato2);
       }
       $dato2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato2_val_str)
          {
             $dato2_val_str .= ", ";
          }
          $dato2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $dato_aux_val_str = "''";
   if (!empty($this->dato_aux))
   {
       if (is_array($this->dato_aux))
       {
           $Tmp_array = $this->dato_aux;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato_aux);
       }
       $dato_aux_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato_aux_val_str)
          {
             $dato_aux_val_str .= ", ";
          }
          $dato_aux_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT idarticulo, Name_exp_2 FROM buscar_articulos WHERE (1  " . $_SESSION['busqueda3'] . ") AND idarticulo = " . substr($this->Db->qstr($this->vc_articulos_1), 1, -1) . " ORDER BY Name_exp_2";

   $this->dato3 = $old_value_dato3;
   $this->valdes = $old_value_valdes;
   $this->vc_articulos_1 = $old_value_vc_articulos_1;
   $this->vc_articulos_2 = $old_value_vc_articulos_2;
   $this->vc_articulos_2_valor = $old_value_vc_articulos_2_valor;

   if ('' != $this->vc_articulos_1)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_vc_articulos_1'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_vc_articulos_1])) ? $aLookup[0][$unformatted_value_vc_articulos_1] : '';
$vc_articulos_1_look = (isset($aLookup[0][$unformatted_value_vc_articulos_1])) ? $aLookup[0][$unformatted_value_vc_articulos_1] : '';
?>
<select id="id_ac_vc_articulos_1" class="scFormObjectOdd sc-ui-autocomp-vc_articulos_1 css_vc_articulos_1_obj"><?php if ('' != $unformatted_value_vc_articulos_1) { ?><option value="<?php echo $unformatted_value_vc_articulos_1 ?>" selected><?php echo $sAutocompValue ?></option><?php } ?></select></span><?php } ?>
</TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['vc_articulos_2']))
    {
        $this->nm_new_label['vc_articulos_2'] = "Artículo a redimir";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $vc_articulos_2 = $this->vc_articulos_2;
   $sStyleHidden_vc_articulos_2 = '';
   if (isset($this->nmgp_cmp_hidden['vc_articulos_2']) && $this->nmgp_cmp_hidden['vc_articulos_2'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['vc_articulos_2']);
       $sStyleHidden_vc_articulos_2 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_vc_articulos_2 = 'display: none;';
   $sStyleReadInp_vc_articulos_2 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['vc_articulos_2']) && $this->nmgp_cmp_readonly['vc_articulos_2'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['vc_articulos_2']);
       $sStyleReadLab_vc_articulos_2 = '';
       $sStyleReadInp_vc_articulos_2 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['vc_articulos_2']) && $this->nmgp_cmp_hidden['vc_articulos_2'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="vc_articulos_2" value="<?php echo $this->form_encode_input($vc_articulos_2) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_vc_articulos_2_label" id="hidden_field_label_vc_articulos_2" style="<?php echo $sStyleHidden_vc_articulos_2; ?>"><span id="id_label_vc_articulos_2"><?php echo $this->nm_new_label['vc_articulos_2']; ?></span><span class="scFormPopupBubble" style="display: inline-block"><span class="scFormPopupTrigger"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "return false;", "return false;", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span><table class="scFormPopup"><tbody><?php
if (isset($_SESSION['scriptcase']['reg_conf']['html_dir']) && $_SESSION['scriptcase']['reg_conf']['html_dir'] == " DIR='RTL'") {
?>
<tr><td class="scFormPopupTopRight scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopLeft scFormPopupCorner"></td></tr><tr><td class="scFormPopupRight"></td><td class="scFormPopupContent">Por la compra del artículo anterior<br><br />
vende este a valor especial</td><td class="scFormPopupLeft"></td></tr><tr><td class="scFormPopupBottomRight scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomLeft scFormPopupCorner"></td></tr><?php
} else {
?>
<tr><td class="scFormPopupTopLeft scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopRight scFormPopupCorner"></td></tr><tr><td class="scFormPopupLeft"></td><td class="scFormPopupContent">Por la compra del artículo anterior<br><br />
vende este a valor especial</td><td class="scFormPopupRight"></td></tr><tr><td class="scFormPopupBottomLeft scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomRight scFormPopupCorner"></td></tr><?php
}
?>
</tbody></table></span></TD>
    <TD class="scFormDataOdd css_vc_articulos_2_line" id="hidden_field_data_vc_articulos_2" style="<?php echo $sStyleHidden_vc_articulos_2; ?>">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["vc_articulos_2"]) &&  $this->nmgp_cmp_readonly["vc_articulos_2"] == "on") { 

 ?>
<input type="hidden" name="vc_articulos_2" value="<?php echo $this->form_encode_input($vc_articulos_2) . "\">" . $vc_articulos_2 . ""; ?>
<?php } else { ?>

<?php
$aRecData['vc_articulos_2'] = $this->vc_articulos_2;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_vc_articulos_2']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_vc_articulos_2'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_vc_articulos_2']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_vc_articulos_2'] = array(); 
    }

   $old_value_dato3 = $this->dato3;
   $old_value_valdes = $this->valdes;
   $old_value_vc_articulos_1 = $this->vc_articulos_1;
   $old_value_vc_articulos_2 = $this->vc_articulos_2;
   $old_value_vc_articulos_2_valor = $this->vc_articulos_2_valor;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("vc_articulos_2");

   $unformatted_value_dato3 = $this->dato3;
   $unformatted_value_valdes = $this->valdes;
   $unformatted_value_vc_articulos_1 = $this->vc_articulos_1;
   $unformatted_value_vc_articulos_2 = $this->vc_articulos_2;
   $unformatted_value_vc_articulos_2_valor = $this->vc_articulos_2_valor;

   $dato1_val_str = "''";
   if (!empty($this->dato1))
   {
       if (is_array($this->dato1))
       {
           $Tmp_array = $this->dato1;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato1);
       }
       $dato1_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato1_val_str)
          {
             $dato1_val_str .= ", ";
          }
          $dato1_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $dato2_val_str = "''";
   if (!empty($this->dato2))
   {
       if (is_array($this->dato2))
       {
           $Tmp_array = $this->dato2;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato2);
       }
       $dato2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato2_val_str)
          {
             $dato2_val_str .= ", ";
          }
          $dato2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $dato_aux_val_str = "''";
   if (!empty($this->dato_aux))
   {
       if (is_array($this->dato_aux))
       {
           $Tmp_array = $this->dato_aux;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato_aux);
       }
       $dato_aux_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato_aux_val_str)
          {
             $dato_aux_val_str .= ", ";
          }
          $dato_aux_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT idarticulo, Name_exp_2 FROM buscar_articulos WHERE (1  " . $_SESSION['busqueda3'] . ") AND idarticulo = " . substr($this->Db->qstr($this->vc_articulos_2), 1, -1) . " ORDER BY Name_exp_2";

   $this->dato3 = $old_value_dato3;
   $this->valdes = $old_value_valdes;
   $this->vc_articulos_1 = $old_value_vc_articulos_1;
   $this->vc_articulos_2 = $old_value_vc_articulos_2;
   $this->vc_articulos_2_valor = $old_value_vc_articulos_2_valor;

   if ('' != $this->vc_articulos_2)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_vc_articulos_2'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_vc_articulos_2])) ? $aLookup[0][$unformatted_value_vc_articulos_2] : $this->vc_articulos_2;
$vc_articulos_2_look = (isset($aLookup[0][$unformatted_value_vc_articulos_2])) ? $aLookup[0][$unformatted_value_vc_articulos_2] : $this->vc_articulos_2;
?>
<span id="id_read_on_vc_articulos_2" class="sc-ui-readonly-vc_articulos_2 css_vc_articulos_2_line" style="<?php echo $sStyleReadLab_vc_articulos_2; ?>"><?php echo $this->form_format_readonly("vc_articulos_2", str_replace("<", "&lt;", $vc_articulos_2_look)); ?></span><span id="id_read_off_vc_articulos_2" class="css_read_off_vc_articulos_2<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_vc_articulos_2; ?>">
 <input class="sc-js-input scFormObjectOdd css_vc_articulos_2_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_vc_articulos_2" type=text name="vc_articulos_2" value="<?php echo $this->form_encode_input($vc_articulos_2) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 20, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['vc_articulos_2']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['vc_articulos_2']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['vc_articulos_2']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['vc_articulos_2'] = $this->vc_articulos_2;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_vc_articulos_2']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_vc_articulos_2'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_vc_articulos_2']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_vc_articulos_2'] = array(); 
    }

   $old_value_dato3 = $this->dato3;
   $old_value_valdes = $this->valdes;
   $old_value_vc_articulos_1 = $this->vc_articulos_1;
   $old_value_vc_articulos_2 = $this->vc_articulos_2;
   $old_value_vc_articulos_2_valor = $this->vc_articulos_2_valor;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("vc_articulos_2");

   $unformatted_value_dato3 = $this->dato3;
   $unformatted_value_valdes = $this->valdes;
   $unformatted_value_vc_articulos_1 = $this->vc_articulos_1;
   $unformatted_value_vc_articulos_2 = $this->vc_articulos_2;
   $unformatted_value_vc_articulos_2_valor = $this->vc_articulos_2_valor;

   $dato1_val_str = "''";
   if (!empty($this->dato1))
   {
       if (is_array($this->dato1))
       {
           $Tmp_array = $this->dato1;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato1);
       }
       $dato1_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato1_val_str)
          {
             $dato1_val_str .= ", ";
          }
          $dato1_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $dato2_val_str = "''";
   if (!empty($this->dato2))
   {
       if (is_array($this->dato2))
       {
           $Tmp_array = $this->dato2;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato2);
       }
       $dato2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato2_val_str)
          {
             $dato2_val_str .= ", ";
          }
          $dato2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $dato_aux_val_str = "''";
   if (!empty($this->dato_aux))
   {
       if (is_array($this->dato_aux))
       {
           $Tmp_array = $this->dato_aux;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato_aux);
       }
       $dato_aux_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato_aux_val_str)
          {
             $dato_aux_val_str .= ", ";
          }
          $dato_aux_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT idarticulo, Name_exp_2 FROM buscar_articulos WHERE (1  " . $_SESSION['busqueda3'] . ") AND idarticulo = " . substr($this->Db->qstr($this->vc_articulos_2), 1, -1) . " ORDER BY Name_exp_2";

   $this->dato3 = $old_value_dato3;
   $this->valdes = $old_value_valdes;
   $this->vc_articulos_1 = $old_value_vc_articulos_1;
   $this->vc_articulos_2 = $old_value_vc_articulos_2;
   $this->vc_articulos_2_valor = $old_value_vc_articulos_2_valor;

   if ('' != $this->vc_articulos_2)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['Lookup_vc_articulos_2'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_vc_articulos_2])) ? $aLookup[0][$unformatted_value_vc_articulos_2] : '';
$vc_articulos_2_look = (isset($aLookup[0][$unformatted_value_vc_articulos_2])) ? $aLookup[0][$unformatted_value_vc_articulos_2] : '';
?>
<select id="id_ac_vc_articulos_2" class="scFormObjectOdd sc-ui-autocomp-vc_articulos_2 css_vc_articulos_2_obj"><?php if ('' != $unformatted_value_vc_articulos_2) { ?><option value="<?php echo $unformatted_value_vc_articulos_2 ?>" selected><?php echo $sAutocompValue ?></option><?php } ?></select></span><?php } ?>
</TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['vc_articulos_2_valor']))
    {
        $this->nm_new_label['vc_articulos_2_valor'] = "Valor del artículo a redimir";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $vc_articulos_2_valor = $this->vc_articulos_2_valor;
   $sStyleHidden_vc_articulos_2_valor = '';
   if (isset($this->nmgp_cmp_hidden['vc_articulos_2_valor']) && $this->nmgp_cmp_hidden['vc_articulos_2_valor'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['vc_articulos_2_valor']);
       $sStyleHidden_vc_articulos_2_valor = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_vc_articulos_2_valor = 'display: none;';
   $sStyleReadInp_vc_articulos_2_valor = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['vc_articulos_2_valor']) && $this->nmgp_cmp_readonly['vc_articulos_2_valor'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['vc_articulos_2_valor']);
       $sStyleReadLab_vc_articulos_2_valor = '';
       $sStyleReadInp_vc_articulos_2_valor = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['vc_articulos_2_valor']) && $this->nmgp_cmp_hidden['vc_articulos_2_valor'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="vc_articulos_2_valor" value="<?php echo $this->form_encode_input($vc_articulos_2_valor) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_vc_articulos_2_valor_label" id="hidden_field_label_vc_articulos_2_valor" style="<?php echo $sStyleHidden_vc_articulos_2_valor; ?>"><span id="id_label_vc_articulos_2_valor"><?php echo $this->nm_new_label['vc_articulos_2_valor']; ?></span><span class="scFormPopupBubble" style="display: inline-block"><span class="scFormPopupTrigger"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "return false;", "return false;", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span><table class="scFormPopup"><tbody><?php
if (isset($_SESSION['scriptcase']['reg_conf']['html_dir']) && $_SESSION['scriptcase']['reg_conf']['html_dir'] == " DIR='RTL'") {
?>
<tr><td class="scFormPopupTopRight scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopLeft scFormPopupCorner"></td></tr><tr><td class="scFormPopupRight"></td><td class="scFormPopupContent">Vende el artículo anterior<br><br />
a este valor especial</td><td class="scFormPopupLeft"></td></tr><tr><td class="scFormPopupBottomRight scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomLeft scFormPopupCorner"></td></tr><?php
} else {
?>
<tr><td class="scFormPopupTopLeft scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopRight scFormPopupCorner"></td></tr><tr><td class="scFormPopupLeft"></td><td class="scFormPopupContent">Vende el artículo anterior<br><br />
a este valor especial</td><td class="scFormPopupRight"></td></tr><tr><td class="scFormPopupBottomLeft scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomRight scFormPopupCorner"></td></tr><?php
}
?>
</tbody></table></span></TD>
    <TD class="scFormDataOdd css_vc_articulos_2_valor_line" id="hidden_field_data_vc_articulos_2_valor" style="<?php echo $sStyleHidden_vc_articulos_2_valor; ?>">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["vc_articulos_2_valor"]) &&  $this->nmgp_cmp_readonly["vc_articulos_2_valor"] == "on") { 

 ?>
<input type="hidden" name="vc_articulos_2_valor" value="<?php echo $this->form_encode_input($vc_articulos_2_valor) . "\">" . $vc_articulos_2_valor . ""; ?>
<?php } else { ?>
<span id="id_read_on_vc_articulos_2_valor" class="sc-ui-readonly-vc_articulos_2_valor css_vc_articulos_2_valor_line" style="<?php echo $sStyleReadLab_vc_articulos_2_valor; ?>"><?php echo $this->form_format_readonly("vc_articulos_2_valor", $this->form_encode_input($this->vc_articulos_2_valor)); ?></span><span id="id_read_off_vc_articulos_2_valor" class="css_read_off_vc_articulos_2_valor<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_vc_articulos_2_valor; ?>">
 <input class="sc-js-input scFormObjectOdd css_vc_articulos_2_valor_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_vc_articulos_2_valor" type=text name="vc_articulos_2_valor" value="<?php echo $this->form_encode_input($vc_articulos_2_valor) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'decimal', maxLength: 20, precision: 0, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['vc_articulos_2_valor']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['vc_articulos_2_valor']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['vc_articulos_2_valor']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: true, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['vc_articulos_2_valor']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['vc_archivo_planos']))
    {
        $this->nm_new_label['vc_archivo_planos'] = "Archivo plano";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $vc_archivo_planos = $this->vc_archivo_planos;
   $sStyleHidden_vc_archivo_planos = '';
   if (isset($this->nmgp_cmp_hidden['vc_archivo_planos']) && $this->nmgp_cmp_hidden['vc_archivo_planos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['vc_archivo_planos']);
       $sStyleHidden_vc_archivo_planos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_vc_archivo_planos = 'display: none;';
   $sStyleReadInp_vc_archivo_planos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['vc_archivo_planos']) && $this->nmgp_cmp_readonly['vc_archivo_planos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['vc_archivo_planos']);
       $sStyleReadLab_vc_archivo_planos = '';
       $sStyleReadInp_vc_archivo_planos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['vc_archivo_planos']) && $this->nmgp_cmp_hidden['vc_archivo_planos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="vc_archivo_planos" value="<?php echo $this->form_encode_input($vc_archivo_planos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_vc_archivo_planos_label" id="hidden_field_label_vc_archivo_planos" style="<?php echo $sStyleHidden_vc_archivo_planos; ?>"><span id="id_label_vc_archivo_planos"><?php echo $this->nm_new_label['vc_archivo_planos']; ?></span><span class="css_vc_archivo_planos_label scFormDataHelpOdd">&nbsp;<div class="block_links">
		<a href="../blank_descargar_plantilla_promo/index.php?plantilla_articulo_promo=PLANTILLA_ARTICULO_CRUZADO.xlsx" style="margin-bottom: 4px;" download>
			Plantilla
		</a>

	</div>
</span></TD>
    <TD class="scFormDataOdd css_vc_archivo_planos_line" id="hidden_field_data_vc_archivo_planos" style="<?php echo $sStyleHidden_vc_archivo_planos; ?>">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["vc_archivo_planos"]) &&  $this->nmgp_cmp_readonly["vc_archivo_planos"] == "on") { 

 ?>
<input type="hidden" name="vc_archivo_planos" value="<?php echo $this->form_encode_input($vc_archivo_planos) . "\"><img id=\"vc_archivo_planos_img_uploading\" style=\"display: none\" border=\"0\" src=\"" . $this->Ini->path_icones . "/scriptcase__NM__ajax_load.gif\" align=\"absmiddle\" /><span id=\"id_ajax_doc_vc_archivo_planos\"><a href=\"javascript:nm_mostra_doc('1', '" . str_replace(array("'", '%'), array("\'", '**Perc**'), substr($sTmpFile_vc_archivo_planos, 3)) . "', 'control_promociones')\">" . $vc_archivo_planos . "</a></span>"; ?>
<?php } else { ?>
<span id="id_read_on_vc_archivo_planos" class="scFormLinkOdd sc-ui-readonly-vc_archivo_planos css_vc_archivo_planos_line" style="<?php echo $sStyleReadLab_vc_archivo_planos; ?>"><?php echo $this->form_format_readonly("vc_archivo_planos", $this->vc_archivo_planos) ?></span><span id="id_read_off_vc_archivo_planos" class="css_read_off_vc_archivo_planos" style="white-space: nowrap;<?php echo $sStyleReadInp_vc_archivo_planos; ?>"><span style="display:inline-block"><span id="sc-id-upload-select-vc_archivo_planos" class="fileinput-button fileinput-button-padding scButton_default">
 <span><?php echo $this->Ini->Nm_lang['lang_select_file'] ?></span>

 <input class="sc-js-input scFormObjectOdd css_vc_archivo_planos_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" title="<?php echo $this->Ini->Nm_lang['lang_select_file'] ?>" type="file" name="vc_archivo_planos[]" id="id_sc_field_vc_archivo_planos" ></span></span>
<?php
   $sCheckInsert = "";
?>
<span id="chk_ajax_img_vc_archivo_planos"<?php if ($this->nmgp_opcao == "novo" || empty($vc_archivo_planos)) { echo " style=\"display: none\""; } ?>> <input type=checkbox name="vc_archivo_planos_limpa" value="<?php echo $vc_archivo_planos_limpa . '" '; if ($vc_archivo_planos_limpa == "S"){echo "checked ";} ?> onclick="this.value = ''; if (this.checked){ this.value = 'S'};<?php echo $sCheckInsert ?>"><?php echo $this->Ini->Nm_lang['lang_btns_dele_hint']; ?> &nbsp;</span><img id="vc_archivo_planos_img_uploading" style="display: none" border="0" src="<?php echo $this->Ini->path_icones; ?>/scriptcase__NM__ajax_load.gif" align="absmiddle" /><span id="id_ajax_doc_vc_archivo_planos"><a href="javascript:nm_mostra_doc('1', '<?php echo str_replace(array("'", '%'), array("\'", '**Perc**'), substr($sTmpFile_vc_archivo_planos, 3)); ?>', 'control_promociones')"><?php echo $vc_archivo_planos ?></a></span><div id="id_img_loader_vc_archivo_planos" class="progress progress-success progress-striped active scProgressBarStart" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" style="display: none"><div class="bar scProgressBarLoading">&nbsp;</div></div><img id="id_ajax_loader_vc_archivo_planos" src="<?php echo $this->Ini->path_icones ?>/scriptcase__NM__ajax_load.gif" style="display: none" /></span><?php } ?>
<div id="id_sc_dragdrop_vc_archivo_planos" class="scFormDataDragNDrop"  style="<?php echo $sStyleReadInp_vc_archivo_planos ?>"><?php echo $this->Ini->Nm_lang['lang_errm_mu_dragfile'] ?></div>
</TD>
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
       <?php echo nmButtonOutput($this->arr_buttons, "bok", "scBtnFn_sys_format_ok()", "scBtnFn_sys_format_ok()", "sub_form_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-1", "", "");?>
 
<?php
        $NM_btn = true;
?>
       
<?php
           if ('' != $this->url_webhelp) {
        $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bhelp", "scBtnFn_sys_format_hlp()", "scBtnFn_sys_format_hlp()", "sc_b_hlp_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
?>
       
<?php
           if (($nm_apl_dependente != 1) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['dashboard_info']['under_dashboard'])) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['nm_run_menu']) || $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['nm_run_menu'] != 1))) {
        $sCondStyle = ($this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "Bsair_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-2", "", "");?>
 
<?php
        $NM_btn = true;
    }
?>
       
<?php
           if (($nm_apl_dependente == 1) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = ($this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "Bsair_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-3", "", "");?>
 
<?php
        $NM_btn = true;
    }
?>
            </td> 
     <td nowrap align="right" valign="middle" width="33%" class="scFormToolbarPadding"> 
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
<?php
      $Tzone = ini_get('date.timezone');
      if (empty($Tzone))
      {
?>
<script> 
  _scAjaxShowMessage({title: '', message: "<?php echo $this->Ini->Nm_lang['lang_errm_tz']; ?>", isModal: false, timeout: 0, showButton: false, buttonLabel: "Ok", topPos: 0, leftPos: 0, width: 0, height: 0, redirUrl: "", redirTarget: "", redirParam: "", showClose: true, showBodyIcon: false, isToast: false, toastPos: ""});
</script> 
<?php
      }
?>
<script> 
<?php
  $nm_sc_blocos_da_pag = array(0,1,2);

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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("control_promociones");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("control_promociones");
 parent.scAjaxDetailHeight("control_promociones", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("control_promociones", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("control_promociones", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['sc_modal'])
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
		if ($("#sub_form_b.sc-unique-btn-1").length && $("#sub_form_b.sc-unique-btn-1").is(":visible")) {
			nm_atualiza('alterar');
			 return;
		}
	}
	function scBtnFn_sys_format_hlp() {
		if ($("#sc_b_hlp_b").length && $("#sc_b_hlp_b").is(":visible")) {
			window.open('<?php echo $this->url_webhelp; ?>', '', 'resizable, scrollbars'); 
			 return;
		}
	}
	function scBtnFn_sys_format_sai() {
		if ($("#Bsair_b.sc-unique-btn-2").length && $("#Bsair_b.sc-unique-btn-2").is(":visible")) {
			nm_saida_glo(); return false;
			 return;
		}
		if ($("#Bsair_b.sc-unique-btn-3").length && $("#Bsair_b.sc-unique-btn-3").is(":visible")) {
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
<span id="sc-id-mobile-in"><?php echo $this->Ini->Nm_lang['lang_version_mobile']; ?></span>
<?php
       }
?>
<iframe id="sc-id-download-iframe" name="sc_name_download_iframe" style="display: none"></iframe>
<?php
$_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['buttonStatus'] = $this->nmgp_botoes;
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
