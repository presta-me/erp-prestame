<?php
class form_asientos_detalle_causacion_form extends form_asientos_detalle_causacion_apl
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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmi_titl'] . " - asientos_detalle"); } else { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmu_titl'] . " - asientos_detalle"); } ?></TITLE>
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
if ($this->Embutida_form && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['sc_modal'] && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['sc_redir_atualiz']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['sc_redir_atualiz'] == 'ok')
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>form_asientos_detalle_causacion/form_asientos_detalle_causacion_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("form_asientos_detalle_causacion_sajax_js.php");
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

include_once('form_asientos_detalle_causacion_jquery.php');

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

  var iSeq_cuenta_ = $(".sc-ui-autocomp-cuenta_", elem).attr("id").substr(13);

  $(".sc-ui-autocomp-cuenta_", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "cuenta_" != sId ? sId.substr(7) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_form_asientos_detalle_causacion_event_cuenta__onchange) { do_ajax_form_asientos_detalle_causacion_event_cuenta__onchange(sRow); }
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
     url: "form_asientos_detalle_causacion.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_cuenta_",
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
   focus: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'cuenta_' != sId ? sId.substr(7) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'cuenta_' != sId ? sId.substr(7) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    nm_check_insert(sRow);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_cuenta_", elem).on("focus", function() {
    $("#id_sc_field_cuenta_").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_cuenta_").trigger("blur");
  });
  var iSeq_tercero_ = $(".sc-ui-autocomp-tercero_", elem).attr("id").substr(14);

  $(".sc-ui-autocomp-tercero_", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "tercero_" != sId ? sId.substr(8) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_form_asientos_detalle_causacion_event_tercero__onchange) { do_ajax_form_asientos_detalle_causacion_event_tercero__onchange(sRow); }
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
     url: "form_asientos_detalle_causacion.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_tercero_",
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
   focus: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'tercero_' != sId ? sId.substr(8) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'tercero_' != sId ? sId.substr(8) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    nm_check_insert(sRow);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_tercero_", elem).on("focus", function() {
    $("#id_sc_field_tercero_").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_tercero_").trigger("blur");
  });
}
</script>
</HEAD>
<?php
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['recarga'];
}
if ('novo' == $opcao_botoes && $this->Embutida_form)
{
    $opcao_botoes = 'inicio';
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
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
 include_once("form_asientos_detalle_causacion_js0.php");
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
$_SESSION['scriptcase']['error_span_title']['form_asientos_detalle_causacion'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['form_asientos_detalle_causacion'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['dashboard_info']['maximized']))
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
        	<td id="lin1_col1" class="scFormHeaderFont"><span><?php if ($this->nmgp_opcao == "novo") { echo "" . $this->Ini->Nm_lang['lang_othr_frmi_titl'] . " - asientos_detalle"; } else { echo "" . $this->Ini->Nm_lang['lang_othr_frmu_titl'] . " - asientos_detalle"; } ?></span></td>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['run_iframe'] != "R")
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
       <?php echo nmButtonOutput($this->arr_buttons, "balterar", "scBtnFn_sys_format_alt()", "scBtnFn_sys_format_alt()", "sc_b_upd_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + S)", "sc-unique-btn-5", "", "");?>
 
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
    if (($opcao_botoes == "novo") && (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && ($nm_apl_dependente != 1 || $this->nm_Start_new) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['run_iframe'] != "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = (($this->nm_flag_saida_novo == "S" || ($this->nm_Start_new && !$this->aba_iframe)) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-6", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['run_iframe'] == "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = ($this->nm_flag_saida_novo == "S" && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-7", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-8", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-9", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-10", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['empty_filter'] = true;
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
   if (!isset($this->nmgp_cmp_hidden['idt_']))
   {
       $this->nmgp_cmp_hidden['idt_'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['id_maestro_']))
   {
       $this->nmgp_cmp_hidden['id_maestro_'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['centrocosto_']))
   {
       $this->nmgp_cmp_hidden['centrocosto_'] = 'off';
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
   <?php if (isset($this->nmgp_cmp_hidden['id_maestro_']) && $this->nmgp_cmp_hidden['id_maestro_'] == 'off') { $sStyleHidden_id_maestro_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['id_maestro_']) || $this->nmgp_cmp_hidden['id_maestro_'] == 'on') {
      if (!isset($this->nm_new_label['id_maestro_'])) {
          $this->nm_new_label['id_maestro_'] = "Id Maestro"; } ?>

    <TD class="scFormLabelOddMult css_id_maestro__label" id="hidden_field_label_id_maestro_" style="<?php echo $sStyleHidden_id_maestro_; ?>" > <?php echo $this->nm_new_label['id_maestro_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['cuenta_']) && $this->nmgp_cmp_hidden['cuenta_'] == 'off') { $sStyleHidden_cuenta_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['cuenta_']) || $this->nmgp_cmp_hidden['cuenta_'] == 'on') {
      if (!isset($this->nm_new_label['cuenta_'])) {
          $this->nm_new_label['cuenta_'] = "Cuenta"; } ?>

    <TD class="scFormLabelOddMult css_cuenta__label" id="hidden_field_label_cuenta_" style="<?php echo $sStyleHidden_cuenta_; ?>" > <?php echo $this->nm_new_label['cuenta_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['new_']) && $this->nmgp_cmp_hidden['new_'] == 'off') { $sStyleHidden_new_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['new_']) || $this->nmgp_cmp_hidden['new_'] == 'on') {
      if (!isset($this->nm_new_label['new_'])) {
          $this->nm_new_label['new_'] = ""; } ?>

    <TD class="scFormLabelOddMult css_new__label" id="hidden_field_label_new_" style="<?php echo $sStyleHidden_new_; ?>" > <?php echo $this->nm_new_label['new_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['subcentro_']) && $this->nmgp_cmp_hidden['subcentro_'] == 'off') { $sStyleHidden_subcentro_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['subcentro_']) || $this->nmgp_cmp_hidden['subcentro_'] == 'on') {
      if (!isset($this->nm_new_label['subcentro_'])) {
          $this->nm_new_label['subcentro_'] = "Subcentro"; } ?>

    <TD class="scFormLabelOddMult css_subcentro__label" id="hidden_field_label_subcentro_" style="<?php echo $sStyleHidden_subcentro_; ?>" > <?php echo $this->nm_new_label['subcentro_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['tercero_']) && $this->nmgp_cmp_hidden['tercero_'] == 'off') { $sStyleHidden_tercero_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['tercero_']) || $this->nmgp_cmp_hidden['tercero_'] == 'on') {
      if (!isset($this->nm_new_label['tercero_'])) {
          $this->nm_new_label['tercero_'] = "Tercero"; } ?>

    <TD class="scFormLabelOddMult css_tercero__label" id="hidden_field_label_tercero_" style="<?php echo $sStyleHidden_tercero_; ?>" > <?php echo $this->nm_new_label['tercero_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['debito_']) && $this->nmgp_cmp_hidden['debito_'] == 'off') { $sStyleHidden_debito_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['debito_']) || $this->nmgp_cmp_hidden['debito_'] == 'on') {
      if (!isset($this->nm_new_label['debito_'])) {
          $this->nm_new_label['debito_'] = "Debito"; } ?>

    <TD class="scFormLabelOddMult css_debito__label" id="hidden_field_label_debito_" style="<?php echo $sStyleHidden_debito_; ?>" > <?php echo $this->nm_new_label['debito_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['credito_']) && $this->nmgp_cmp_hidden['credito_'] == 'off') { $sStyleHidden_credito_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['credito_']) || $this->nmgp_cmp_hidden['credito_'] == 'on') {
      if (!isset($this->nm_new_label['credito_'])) {
          $this->nm_new_label['credito_'] = "Credito"; } ?>

    <TD class="scFormLabelOddMult css_credito__label" id="hidden_field_label_credito_" style="<?php echo $sStyleHidden_credito_; ?>" > <?php echo $this->nm_new_label['credito_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['centrocosto_']) && $this->nmgp_cmp_hidden['centrocosto_'] == 'off') { $sStyleHidden_centrocosto_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['centrocosto_']) || $this->nmgp_cmp_hidden['centrocosto_'] == 'on') {
      if (!isset($this->nm_new_label['centrocosto_'])) {
          $this->nm_new_label['centrocosto_'] = "Centro de costo"; } ?>

    <TD class="scFormLabelOddMult css_centrocosto__label" id="hidden_field_label_centrocosto_" style="<?php echo $sStyleHidden_centrocosto_; ?>" > <?php echo $this->nm_new_label['centrocosto_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['concepto_rete_']) && $this->nmgp_cmp_hidden['concepto_rete_'] == 'off') { $sStyleHidden_concepto_rete_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['concepto_rete_']) || $this->nmgp_cmp_hidden['concepto_rete_'] == 'on') {
      if (!isset($this->nm_new_label['concepto_rete_'])) {
          $this->nm_new_label['concepto_rete_'] = "Tipo Retención"; } ?>

    <TD class="scFormLabelOddMult css_concepto_rete__label" id="hidden_field_label_concepto_rete_" style="<?php echo $sStyleHidden_concepto_rete_; ?>" > <?php echo $this->nm_new_label['concepto_rete_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['concepto_iva_']) && $this->nmgp_cmp_hidden['concepto_iva_'] == 'off') { $sStyleHidden_concepto_iva_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['concepto_iva_']) || $this->nmgp_cmp_hidden['concepto_iva_'] == 'on') {
      if (!isset($this->nm_new_label['concepto_iva_'])) {
          $this->nm_new_label['concepto_iva_'] = "Concepto IVA"; } ?>

    <TD class="scFormLabelOddMult css_concepto_iva__label" id="hidden_field_label_concepto_iva_" style="<?php echo $sStyleHidden_concepto_iva_; ?>" > <?php echo $this->nm_new_label['concepto_iva_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['base_']) && $this->nmgp_cmp_hidden['base_'] == 'off') { $sStyleHidden_base_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['base_']) || $this->nmgp_cmp_hidden['base_'] == 'on') {
      if (!isset($this->nm_new_label['base_'])) {
          $this->nm_new_label['base_'] = "Base"; } ?>

    <TD class="scFormLabelOddMult css_base__label" id="hidden_field_label_base_" style="<?php echo $sStyleHidden_base_; ?>" > <?php echo $this->nm_new_label['base_'] ?> </TD>
   <?php } ?>

   <?php if ((!isset($this->nmgp_cmp_hidden['idt_']) || $this->nmgp_cmp_hidden['idt_'] == 'on') && ((isset($this->Embutida_form) && $this->Embutida_form) || ($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir"))) { 
      if (!isset($this->nm_new_label['idt_'])) {
          $this->nm_new_label['idt_'] = "Idt"; } ?>

    <TD class="scFormLabelOddMult css_idt__label" id="hidden_field_label_idt_" style="<?php echo $sStyleHidden_idt_; ?>" > <?php echo $this->nm_new_label['idt_'] ?> </TD>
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
       $iStart = sizeof($this->form_vert_form_asientos_detalle_causacion);
       $guarda_nmgp_opcao = $this->nmgp_opcao;
       $guarda_form_vert_form_asientos_detalle_causacion = $this->form_vert_form_asientos_detalle_causacion;
       $this->nmgp_opcao = 'novo';
   } 
   if ($this->Embutida_form && empty($this->form_vert_form_asientos_detalle_causacion))
   {
       $sc_seq_vert = 0;
   }
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['idt_']))
           {
               $this->nmgp_cmp_readonly['idt_'] = 'on';
           }
   foreach ($this->form_vert_form_asientos_detalle_causacion as $sc_seq_vert => $sc_lixo)
   {
       $this->loadRecordState($sc_seq_vert);
       $this->consecutivo_tipo_mov_ = $this->form_vert_form_asientos_detalle_causacion[$sc_seq_vert]['consecutivo_tipo_mov_'];
       if (isset($this->Embutida_ronly) && $this->Embutida_ronly && !$Line_Add)
       {
           $this->nmgp_cmp_readonly['id_maestro_'] = true;
           $this->nmgp_cmp_readonly['cuenta_'] = true;
           $this->nmgp_cmp_readonly['new_'] = true;
           $this->nmgp_cmp_readonly['subcentro_'] = true;
           $this->nmgp_cmp_readonly['tercero_'] = true;
           $this->nmgp_cmp_readonly['debito_'] = true;
           $this->nmgp_cmp_readonly['credito_'] = true;
           $this->nmgp_cmp_readonly['centrocosto_'] = true;
           $this->nmgp_cmp_readonly['concepto_rete_'] = true;
           $this->nmgp_cmp_readonly['concepto_iva_'] = true;
           $this->nmgp_cmp_readonly['base_'] = true;
           $this->nmgp_cmp_readonly['idt_'] = true;
       }
       elseif ($Line_Add)
       {
           if (!isset($this->nmgp_cmp_readonly['id_maestro_']) || $this->nmgp_cmp_readonly['id_maestro_'] != "on") {$this->nmgp_cmp_readonly['id_maestro_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['cuenta_']) || $this->nmgp_cmp_readonly['cuenta_'] != "on") {$this->nmgp_cmp_readonly['cuenta_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['new_']) || $this->nmgp_cmp_readonly['new_'] != "on") {$this->nmgp_cmp_readonly['new_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['subcentro_']) || $this->nmgp_cmp_readonly['subcentro_'] != "on") {$this->nmgp_cmp_readonly['subcentro_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['tercero_']) || $this->nmgp_cmp_readonly['tercero_'] != "on") {$this->nmgp_cmp_readonly['tercero_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['debito_']) || $this->nmgp_cmp_readonly['debito_'] != "on") {$this->nmgp_cmp_readonly['debito_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['credito_']) || $this->nmgp_cmp_readonly['credito_'] != "on") {$this->nmgp_cmp_readonly['credito_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['centrocosto_']) || $this->nmgp_cmp_readonly['centrocosto_'] != "on") {$this->nmgp_cmp_readonly['centrocosto_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['concepto_rete_']) || $this->nmgp_cmp_readonly['concepto_rete_'] != "on") {$this->nmgp_cmp_readonly['concepto_rete_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['concepto_iva_']) || $this->nmgp_cmp_readonly['concepto_iva_'] != "on") {$this->nmgp_cmp_readonly['concepto_iva_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['base_']) || $this->nmgp_cmp_readonly['base_'] != "on") {$this->nmgp_cmp_readonly['base_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['idt_']) || $this->nmgp_cmp_readonly['idt_'] != "on") {$this->nmgp_cmp_readonly['idt_'] = false;}
       }
            if (isset($this->form_vert_form_preenchimento[$sc_seq_vert])) {
              foreach ($this->form_vert_form_preenchimento[$sc_seq_vert] as $sCmpNome => $mCmpVal)
              {
                  eval("\$this->" . $sCmpNome . " = \$mCmpVal;");
              }
            }
        $this->id_maestro_ = $this->form_vert_form_asientos_detalle_causacion[$sc_seq_vert]['id_maestro_']; 
       $id_maestro_ = $this->id_maestro_; 
       if (!isset($this->nmgp_cmp_hidden['id_maestro_']))
       {
           $this->nmgp_cmp_hidden['id_maestro_'] = 'off';
       }
       $sStyleHidden_id_maestro_ = '';
       if (isset($sCheckRead_id_maestro_))
       {
           unset($sCheckRead_id_maestro_);
       }
       if (isset($this->nmgp_cmp_readonly['id_maestro_']))
       {
           $sCheckRead_id_maestro_ = $this->nmgp_cmp_readonly['id_maestro_'];
       }
       if (isset($this->nmgp_cmp_hidden['id_maestro_']) && $this->nmgp_cmp_hidden['id_maestro_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['id_maestro_']);
           $sStyleHidden_id_maestro_ = 'display: none;';
       }
       $bTestReadOnly_id_maestro_ = true;
       $sStyleReadLab_id_maestro_ = 'display: none;';
       $sStyleReadInp_id_maestro_ = '';
       if (isset($this->nmgp_cmp_readonly['id_maestro_']) && $this->nmgp_cmp_readonly['id_maestro_'] == 'on')
       {
           $bTestReadOnly_id_maestro_ = false;
           unset($this->nmgp_cmp_readonly['id_maestro_']);
           $sStyleReadLab_id_maestro_ = '';
           $sStyleReadInp_id_maestro_ = 'display: none;';
       }
       $this->cuenta_ = $this->form_vert_form_asientos_detalle_causacion[$sc_seq_vert]['cuenta_']; 
       $cuenta_ = $this->cuenta_; 
       $sStyleHidden_cuenta_ = '';
       if (isset($sCheckRead_cuenta_))
       {
           unset($sCheckRead_cuenta_);
       }
       if (isset($this->nmgp_cmp_readonly['cuenta_']))
       {
           $sCheckRead_cuenta_ = $this->nmgp_cmp_readonly['cuenta_'];
       }
       if (isset($this->nmgp_cmp_hidden['cuenta_']) && $this->nmgp_cmp_hidden['cuenta_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['cuenta_']);
           $sStyleHidden_cuenta_ = 'display: none;';
       }
       $bTestReadOnly_cuenta_ = true;
       $sStyleReadLab_cuenta_ = 'display: none;';
       $sStyleReadInp_cuenta_ = '';
       if (isset($this->nmgp_cmp_readonly['cuenta_']) && $this->nmgp_cmp_readonly['cuenta_'] == 'on')
       {
           $bTestReadOnly_cuenta_ = false;
           unset($this->nmgp_cmp_readonly['cuenta_']);
           $sStyleReadLab_cuenta_ = '';
           $sStyleReadInp_cuenta_ = 'display: none;';
       }
       $this->new_ = $this->form_vert_form_asientos_detalle_causacion[$sc_seq_vert]['new_']; 
       $new_ = $this->new_; 
       $sStyleHidden_new_ = '';
       if (isset($sCheckRead_new_))
       {
           unset($sCheckRead_new_);
       }
       if (isset($this->nmgp_cmp_readonly['new_']))
       {
           $sCheckRead_new_ = $this->nmgp_cmp_readonly['new_'];
       }
       if (isset($this->nmgp_cmp_hidden['new_']) && $this->nmgp_cmp_hidden['new_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['new_']);
           $sStyleHidden_new_ = 'display: none;';
       }
       $bTestReadOnly_new_ = true;
       $sStyleReadLab_new_ = 'display: none;';
       $sStyleReadInp_new_ = '';
       if (isset($this->nmgp_cmp_readonly['new_']) && $this->nmgp_cmp_readonly['new_'] == 'on')
       {
           $bTestReadOnly_new_ = false;
           unset($this->nmgp_cmp_readonly['new_']);
           $sStyleReadLab_new_ = '';
           $sStyleReadInp_new_ = 'display: none;';
       }
       $this->subcentro_ = $this->form_vert_form_asientos_detalle_causacion[$sc_seq_vert]['subcentro_']; 
       $subcentro_ = $this->subcentro_; 
       $sStyleHidden_subcentro_ = '';
       if (isset($sCheckRead_subcentro_))
       {
           unset($sCheckRead_subcentro_);
       }
       if (isset($this->nmgp_cmp_readonly['subcentro_']))
       {
           $sCheckRead_subcentro_ = $this->nmgp_cmp_readonly['subcentro_'];
       }
       if (isset($this->nmgp_cmp_hidden['subcentro_']) && $this->nmgp_cmp_hidden['subcentro_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['subcentro_']);
           $sStyleHidden_subcentro_ = 'display: none;';
       }
       $bTestReadOnly_subcentro_ = true;
       $sStyleReadLab_subcentro_ = 'display: none;';
       $sStyleReadInp_subcentro_ = '';
       if (isset($this->nmgp_cmp_readonly['subcentro_']) && $this->nmgp_cmp_readonly['subcentro_'] == 'on')
       {
           $bTestReadOnly_subcentro_ = false;
           unset($this->nmgp_cmp_readonly['subcentro_']);
           $sStyleReadLab_subcentro_ = '';
           $sStyleReadInp_subcentro_ = 'display: none;';
       }
       $this->tercero_ = $this->form_vert_form_asientos_detalle_causacion[$sc_seq_vert]['tercero_']; 
       $tercero_ = $this->tercero_; 
       $sStyleHidden_tercero_ = '';
       if (isset($sCheckRead_tercero_))
       {
           unset($sCheckRead_tercero_);
       }
       if (isset($this->nmgp_cmp_readonly['tercero_']))
       {
           $sCheckRead_tercero_ = $this->nmgp_cmp_readonly['tercero_'];
       }
       if (isset($this->nmgp_cmp_hidden['tercero_']) && $this->nmgp_cmp_hidden['tercero_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['tercero_']);
           $sStyleHidden_tercero_ = 'display: none;';
       }
       $bTestReadOnly_tercero_ = true;
       $sStyleReadLab_tercero_ = 'display: none;';
       $sStyleReadInp_tercero_ = '';
       if (isset($this->nmgp_cmp_readonly['tercero_']) && $this->nmgp_cmp_readonly['tercero_'] == 'on')
       {
           $bTestReadOnly_tercero_ = false;
           unset($this->nmgp_cmp_readonly['tercero_']);
           $sStyleReadLab_tercero_ = '';
           $sStyleReadInp_tercero_ = 'display: none;';
       }
       $this->debito_ = $this->form_vert_form_asientos_detalle_causacion[$sc_seq_vert]['debito_']; 
       $debito_ = $this->debito_; 
       $sStyleHidden_debito_ = '';
       if (isset($sCheckRead_debito_))
       {
           unset($sCheckRead_debito_);
       }
       if (isset($this->nmgp_cmp_readonly['debito_']))
       {
           $sCheckRead_debito_ = $this->nmgp_cmp_readonly['debito_'];
       }
       if (isset($this->nmgp_cmp_hidden['debito_']) && $this->nmgp_cmp_hidden['debito_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['debito_']);
           $sStyleHidden_debito_ = 'display: none;';
       }
       $bTestReadOnly_debito_ = true;
       $sStyleReadLab_debito_ = 'display: none;';
       $sStyleReadInp_debito_ = '';
       if (isset($this->nmgp_cmp_readonly['debito_']) && $this->nmgp_cmp_readonly['debito_'] == 'on')
       {
           $bTestReadOnly_debito_ = false;
           unset($this->nmgp_cmp_readonly['debito_']);
           $sStyleReadLab_debito_ = '';
           $sStyleReadInp_debito_ = 'display: none;';
       }
       $this->credito_ = $this->form_vert_form_asientos_detalle_causacion[$sc_seq_vert]['credito_']; 
       $credito_ = $this->credito_; 
       $sStyleHidden_credito_ = '';
       if (isset($sCheckRead_credito_))
       {
           unset($sCheckRead_credito_);
       }
       if (isset($this->nmgp_cmp_readonly['credito_']))
       {
           $sCheckRead_credito_ = $this->nmgp_cmp_readonly['credito_'];
       }
       if (isset($this->nmgp_cmp_hidden['credito_']) && $this->nmgp_cmp_hidden['credito_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['credito_']);
           $sStyleHidden_credito_ = 'display: none;';
       }
       $bTestReadOnly_credito_ = true;
       $sStyleReadLab_credito_ = 'display: none;';
       $sStyleReadInp_credito_ = '';
       if (isset($this->nmgp_cmp_readonly['credito_']) && $this->nmgp_cmp_readonly['credito_'] == 'on')
       {
           $bTestReadOnly_credito_ = false;
           unset($this->nmgp_cmp_readonly['credito_']);
           $sStyleReadLab_credito_ = '';
           $sStyleReadInp_credito_ = 'display: none;';
       }
       $this->centrocosto_ = $this->form_vert_form_asientos_detalle_causacion[$sc_seq_vert]['centrocosto_']; 
       $centrocosto_ = $this->centrocosto_; 
       if (!isset($this->nmgp_cmp_hidden['centrocosto_']))
       {
           $this->nmgp_cmp_hidden['centrocosto_'] = 'off';
       }
       $sStyleHidden_centrocosto_ = '';
       if (isset($sCheckRead_centrocosto_))
       {
           unset($sCheckRead_centrocosto_);
       }
       if (isset($this->nmgp_cmp_readonly['centrocosto_']))
       {
           $sCheckRead_centrocosto_ = $this->nmgp_cmp_readonly['centrocosto_'];
       }
       if (isset($this->nmgp_cmp_hidden['centrocosto_']) && $this->nmgp_cmp_hidden['centrocosto_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['centrocosto_']);
           $sStyleHidden_centrocosto_ = 'display: none;';
       }
       $bTestReadOnly_centrocosto_ = true;
       $sStyleReadLab_centrocosto_ = 'display: none;';
       $sStyleReadInp_centrocosto_ = '';
       if (isset($this->nmgp_cmp_readonly['centrocosto_']) && $this->nmgp_cmp_readonly['centrocosto_'] == 'on')
       {
           $bTestReadOnly_centrocosto_ = false;
           unset($this->nmgp_cmp_readonly['centrocosto_']);
           $sStyleReadLab_centrocosto_ = '';
           $sStyleReadInp_centrocosto_ = 'display: none;';
       }
       $this->concepto_rete_ = $this->form_vert_form_asientos_detalle_causacion[$sc_seq_vert]['concepto_rete_']; 
       $concepto_rete_ = $this->concepto_rete_; 
       $sStyleHidden_concepto_rete_ = '';
       if (isset($sCheckRead_concepto_rete_))
       {
           unset($sCheckRead_concepto_rete_);
       }
       if (isset($this->nmgp_cmp_readonly['concepto_rete_']))
       {
           $sCheckRead_concepto_rete_ = $this->nmgp_cmp_readonly['concepto_rete_'];
       }
       if (isset($this->nmgp_cmp_hidden['concepto_rete_']) && $this->nmgp_cmp_hidden['concepto_rete_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['concepto_rete_']);
           $sStyleHidden_concepto_rete_ = 'display: none;';
       }
       $bTestReadOnly_concepto_rete_ = true;
       $sStyleReadLab_concepto_rete_ = 'display: none;';
       $sStyleReadInp_concepto_rete_ = '';
       if (isset($this->nmgp_cmp_readonly['concepto_rete_']) && $this->nmgp_cmp_readonly['concepto_rete_'] == 'on')
       {
           $bTestReadOnly_concepto_rete_ = false;
           unset($this->nmgp_cmp_readonly['concepto_rete_']);
           $sStyleReadLab_concepto_rete_ = '';
           $sStyleReadInp_concepto_rete_ = 'display: none;';
       }
       $this->concepto_iva_ = $this->form_vert_form_asientos_detalle_causacion[$sc_seq_vert]['concepto_iva_']; 
       $concepto_iva_ = $this->concepto_iva_; 
       $sStyleHidden_concepto_iva_ = '';
       if (isset($sCheckRead_concepto_iva_))
       {
           unset($sCheckRead_concepto_iva_);
       }
       if (isset($this->nmgp_cmp_readonly['concepto_iva_']))
       {
           $sCheckRead_concepto_iva_ = $this->nmgp_cmp_readonly['concepto_iva_'];
       }
       if (isset($this->nmgp_cmp_hidden['concepto_iva_']) && $this->nmgp_cmp_hidden['concepto_iva_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['concepto_iva_']);
           $sStyleHidden_concepto_iva_ = 'display: none;';
       }
       $bTestReadOnly_concepto_iva_ = true;
       $sStyleReadLab_concepto_iva_ = 'display: none;';
       $sStyleReadInp_concepto_iva_ = '';
       if (isset($this->nmgp_cmp_readonly['concepto_iva_']) && $this->nmgp_cmp_readonly['concepto_iva_'] == 'on')
       {
           $bTestReadOnly_concepto_iva_ = false;
           unset($this->nmgp_cmp_readonly['concepto_iva_']);
           $sStyleReadLab_concepto_iva_ = '';
           $sStyleReadInp_concepto_iva_ = 'display: none;';
       }
       $this->base_ = $this->form_vert_form_asientos_detalle_causacion[$sc_seq_vert]['base_']; 
       $base_ = $this->base_; 
       $sStyleHidden_base_ = '';
       if (isset($sCheckRead_base_))
       {
           unset($sCheckRead_base_);
       }
       if (isset($this->nmgp_cmp_readonly['base_']))
       {
           $sCheckRead_base_ = $this->nmgp_cmp_readonly['base_'];
       }
       if (isset($this->nmgp_cmp_hidden['base_']) && $this->nmgp_cmp_hidden['base_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['base_']);
           $sStyleHidden_base_ = 'display: none;';
       }
       $bTestReadOnly_base_ = true;
       $sStyleReadLab_base_ = 'display: none;';
       $sStyleReadInp_base_ = '';
       if (isset($this->nmgp_cmp_readonly['base_']) && $this->nmgp_cmp_readonly['base_'] == 'on')
       {
           $bTestReadOnly_base_ = false;
           unset($this->nmgp_cmp_readonly['base_']);
           $sStyleReadLab_base_ = '';
           $sStyleReadInp_base_ = 'display: none;';
       }
       $this->idt_ = $this->form_vert_form_asientos_detalle_causacion[$sc_seq_vert]['idt_']; 
       $idt_ = $this->idt_; 
       if (!isset($this->nmgp_cmp_hidden['idt_']))
       {
           $this->nmgp_cmp_hidden['idt_'] = 'off';
       }
       $sStyleHidden_idt_ = '';
       if (isset($sCheckRead_idt_))
       {
           unset($sCheckRead_idt_);
       }
       if (isset($this->nmgp_cmp_readonly['idt_']))
       {
           $sCheckRead_idt_ = $this->nmgp_cmp_readonly['idt_'];
       }
       if (isset($this->nmgp_cmp_hidden['idt_']) && $this->nmgp_cmp_hidden['idt_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['idt_']);
           $sStyleHidden_idt_ = 'display: none;';
       }
       $bTestReadOnly_idt_ = true;
       $sStyleReadLab_idt_ = 'display: none;';
       $sStyleReadInp_idt_ = '';
       if (/*($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir") || */(isset($this->nmgp_cmp_readonly["idt_"]) &&  $this->nmgp_cmp_readonly["idt_"] == "on"))
       {
           $bTestReadOnly_idt_ = false;
           unset($this->nmgp_cmp_readonly['idt_']);
           $sStyleReadLab_idt_ = '';
           $sStyleReadInp_idt_ = 'display: none;';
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
<?php echo nmButtonOutput($this->arr_buttons, "bmd_novo", "do_ajax_form_asientos_detalle_causacion_add_new_line(" . $sc_seq_vert . ")", "do_ajax_form_asientos_detalle_causacion_add_new_line(" . $sc_seq_vert . ")", "sc_new_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php }?>
<?php
  $Style_add_line = (!$Line_Add) ? "display: none" : "";
?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_cancelar", "do_ajax_form_asientos_detalle_causacion_cancel_insert(" . $sc_seq_vert . ")", "do_ajax_form_asientos_detalle_causacion_cancel_insert(" . $sc_seq_vert . ")", "sc_canceli_line_" . $sc_seq_vert . "", "", "", "" . $Style_add_line . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_cancelar", "do_ajax_form_asientos_detalle_causacion_cancel_update(" . $sc_seq_vert . ")", "do_ajax_form_asientos_detalle_causacion_cancel_update(" . $sc_seq_vert . ")", "sc_cancelu_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 </TD>
   <?php }?>
   <?php if (isset($this->nmgp_cmp_hidden['id_maestro_']) && $this->nmgp_cmp_hidden['id_maestro_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="id_maestro_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($id_maestro_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_id_maestro__line" id="hidden_field_data_id_maestro_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_id_maestro_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_id_maestro__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_id_maestro_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["id_maestro_"]) &&  $this->nmgp_cmp_readonly["id_maestro_"] == "on") { 

 ?>
<input type="hidden" name="id_maestro_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($id_maestro_) . "\">" . $id_maestro_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_id_maestro_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-id_maestro_<?php echo $sc_seq_vert ?> css_id_maestro__line" style="<?php echo $sStyleReadLab_id_maestro_; ?>"><?php echo $this->form_format_readonly("id_maestro_", $this->form_encode_input($this->id_maestro_)); ?></span><span id="id_read_off_id_maestro_<?php echo $sc_seq_vert ?>" class="css_read_off_id_maestro_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_id_maestro_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_id_maestro__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_id_maestro_<?php echo $sc_seq_vert ?>" type=text name="id_maestro_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($id_maestro_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['id_maestro_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['id_maestro_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['id_maestro_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_id_maestro_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_id_maestro_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['cuenta_']) && $this->nmgp_cmp_hidden['cuenta_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cuenta_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cuenta_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_cuenta__line" id="hidden_field_data_cuenta_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_cuenta_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_cuenta__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_cuenta_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cuenta_"]) &&  $this->nmgp_cmp_readonly["cuenta_"] == "on") { 

 ?>
<input type="hidden" name="cuenta_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cuenta_) . "\">" . $cuenta_ . ""; ?>
<?php } else { ?>

<?php
$aRecData['cuenta_'] = $this->cuenta_;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['Lookup_cuenta_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['Lookup_cuenta_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['Lookup_cuenta_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['Lookup_cuenta_'] = array(); 
    }

   $old_value_id_maestro_ = $this->id_maestro_;
   $old_value_cuenta_ = $this->cuenta_;
   $old_value_tercero_ = $this->tercero_;
   $old_value_debito_ = $this->debito_;
   $old_value_credito_ = $this->credito_;
   $old_value_centrocosto_ = $this->centrocosto_;
   $old_value_base_ = $this->base_;
   $old_value_idt_ = $this->idt_;
   $this->nm_tira_formatacao();

   $this->cuenta_ = $aRecData['cuenta_'];
   $this->nm_clear_val("cuenta_");
   $aRecData['cuenta_'] = $this->cuenta_;

   $unformatted_value_id_maestro_ = $this->id_maestro_;
   $unformatted_value_cuenta_ = $this->cuenta_;
   $unformatted_value_tercero_ = $this->tercero_;
   $unformatted_value_debito_ = $this->debito_;
   $unformatted_value_credito_ = $this->credito_;
   $unformatted_value_centrocosto_ = $this->centrocosto_;
   $unformatted_value_base_ = $this->base_;
   $unformatted_value_idt_ = $this->idt_;

   $nm_comando = "SELECT id_puc, concat(cuenta_cmp,cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9 and tipo=" . $_SESSION['tip_puc'] . " " . $_SESSION['tip_niif'] . ") AND id_puc = " . $aRecData['cuenta_'] . " ORDER BY id_puc";

   $this->id_maestro_ = $old_value_id_maestro_;
   $this->cuenta_ = $old_value_cuenta_;
   $this->tercero_ = $old_value_tercero_;
   $this->debito_ = $old_value_debito_;
   $this->credito_ = $old_value_credito_;
   $this->centrocosto_ = $old_value_centrocosto_;
   $this->base_ = $old_value_base_;
   $this->idt_ = $old_value_idt_;

   if ('' != $aRecData['cuenta_'])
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['Lookup_cuenta_'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_cuenta_])) ? $aLookup[0][$unformatted_value_cuenta_] : $this->cuenta_;
$cuenta__look = (isset($aLookup[0][$unformatted_value_cuenta_])) ? $aLookup[0][$unformatted_value_cuenta_] : $this->cuenta_;
?>
<span id="id_read_on_cuenta_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-cuenta_<?php echo $sc_seq_vert ?> css_cuenta__line" style="<?php echo $sStyleReadLab_cuenta_; ?>"><?php echo $this->form_format_readonly("cuenta_", str_replace("<", "&lt;", $cuenta__look)); ?></span><span id="id_read_off_cuenta_<?php echo $sc_seq_vert ?>" class="css_read_off_cuenta_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cuenta_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_cuenta__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_cuenta_<?php echo $sc_seq_vert ?>" type=text name="cuenta_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cuenta_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '', thousandsFormat: <?php echo $this->field_config['cuenta_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cuenta_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['cuenta_'] = $this->cuenta_;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['Lookup_cuenta_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['Lookup_cuenta_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['Lookup_cuenta_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['Lookup_cuenta_'] = array(); 
    }

   $old_value_id_maestro_ = $this->id_maestro_;
   $old_value_cuenta_ = $this->cuenta_;
   $old_value_tercero_ = $this->tercero_;
   $old_value_debito_ = $this->debito_;
   $old_value_credito_ = $this->credito_;
   $old_value_centrocosto_ = $this->centrocosto_;
   $old_value_base_ = $this->base_;
   $old_value_idt_ = $this->idt_;
   $this->nm_tira_formatacao();

   $this->cuenta_ = $aRecData['cuenta_'];
   $this->nm_clear_val("cuenta_");
   $aRecData['cuenta_'] = $this->cuenta_;

   $unformatted_value_id_maestro_ = $this->id_maestro_;
   $unformatted_value_cuenta_ = $this->cuenta_;
   $unformatted_value_tercero_ = $this->tercero_;
   $unformatted_value_debito_ = $this->debito_;
   $unformatted_value_credito_ = $this->credito_;
   $unformatted_value_centrocosto_ = $this->centrocosto_;
   $unformatted_value_base_ = $this->base_;
   $unformatted_value_idt_ = $this->idt_;

   $nm_comando = "SELECT id_puc, concat(cuenta_cmp,cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9 and tipo=" . $_SESSION['tip_puc'] . " " . $_SESSION['tip_niif'] . ") AND id_puc = " . $aRecData['cuenta_'] . " ORDER BY id_puc";

   $this->id_maestro_ = $old_value_id_maestro_;
   $this->cuenta_ = $old_value_cuenta_;
   $this->tercero_ = $old_value_tercero_;
   $this->debito_ = $old_value_debito_;
   $this->credito_ = $old_value_credito_;
   $this->centrocosto_ = $old_value_centrocosto_;
   $this->base_ = $old_value_base_;
   $this->idt_ = $old_value_idt_;

   if ('' != $aRecData['cuenta_'])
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['Lookup_cuenta_'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_cuenta_])) ? $aLookup[0][$unformatted_value_cuenta_] : '';
$cuenta__look = (isset($aLookup[0][$unformatted_value_cuenta_])) ? $aLookup[0][$unformatted_value_cuenta_] : '';
?>
<input type="text" id="id_ac_cuenta_<?php echo $sc_seq_vert; ?>" name="cuenta_<?php echo $sc_seq_vert; ?>_autocomp" class="scFormObjectOddMult sc-ui-autocomp-cuenta_ css_cuenta__obj<?php echo $this->classes_100perc_fields['input'] ?>" size="30" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '', thousandsFormat: <?php echo $this->field_config['cuenta_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cuenta_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cuenta_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cuenta_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['new_']) && $this->nmgp_cmp_hidden['new_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="new_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($new_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_new__line" id="hidden_field_data_new_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_new_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_new__line" style="vertical-align: top;padding: 0px"><?php
          if (!is_file($this->Ini->root  . $this->Ini->path_imag_cab . "/scriptcase__NM__ico__NM__form_red_add_16.png"))
          { 
              $new_ = "&nbsp;" ;  
          } 
          else 
          { 
              if ($this->Ini->Export_img_zip) {
                  $this->Ini->Img_export_zip[] = $this->Ini->root . $this->Ini->path_imag_cab . "/scriptcase__NM__ico__NM__form_red_add_16.png";
                  $new_ = "<img border=\"0\" src=\"scriptcase__NM__ico__NM__form_red_add_16.png\"/>" ; 
              }
              else {
                  $new_ = "<img border=\"0\" src=\"" . $this->Ini->path_imag_cab . "/scriptcase__NM__ico__NM__form_red_add_16.png\"/>" ; 
              }
          } 
?>
<span id="id_imghtml_new_<?php echo $sc_seq_vert; ?>"><a href="javascript:nm_gp_submit('<?php echo $this->Ini->link_control_puc_edit . "', '$this->nm_location', 'NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout', '', '_blank', '0', '0', 'control_puc')\"><font color=\"" . $this->Ini->cor_link_dados . "\">" . $new_ ; ?></font></a></span>
<?php if ($bTestReadOnly_new_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["new_"]) &&  $this->nmgp_cmp_readonly["new_"] == "on") { 

 ?>
<input type="hidden" name="new_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($new_) . "\">" . $new_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_new_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-new_<?php echo $sc_seq_vert ?> css_new__line" style="<?php echo $sStyleReadLab_new_; ?>"><?php echo $this->form_format_readonly("new_", $this->form_encode_input($this->new_)); ?></span><span id="id_read_off_new_<?php echo $sc_seq_vert ?>" class="css_read_off_new_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_new_; ?>"></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_new_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_new_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['subcentro_']) && $this->nmgp_cmp_hidden['subcentro_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="subcentro_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($this->subcentro_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_subcentro__line" id="hidden_field_data_subcentro_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_subcentro_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_subcentro__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_subcentro_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["subcentro_"]) &&  $this->nmgp_cmp_readonly["subcentro_"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['Lookup_subcentro_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['Lookup_subcentro_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['Lookup_subcentro_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['Lookup_subcentro_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['Lookup_subcentro_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['Lookup_subcentro_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['Lookup_subcentro_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['Lookup_subcentro_'] = array(); 
    }

   $old_value_id_maestro_ = $this->id_maestro_;
   $old_value_cuenta_ = $this->cuenta_;
   $old_value_tercero_ = $this->tercero_;
   $old_value_debito_ = $this->debito_;
   $old_value_credito_ = $this->credito_;
   $old_value_centrocosto_ = $this->centrocosto_;
   $old_value_base_ = $this->base_;
   $old_value_idt_ = $this->idt_;
   $this->nm_tira_formatacao();


   $unformatted_value_id_maestro_ = $this->id_maestro_;
   $unformatted_value_cuenta_ = $this->cuenta_;
   $unformatted_value_tercero_ = $this->tercero_;
   $unformatted_value_debito_ = $this->debito_;
   $unformatted_value_credito_ = $this->credito_;
   $unformatted_value_centrocosto_ = $this->centrocosto_;
   $unformatted_value_base_ = $this->base_;
   $unformatted_value_idt_ = $this->idt_;

   $nm_comando = "select SC.id, concat(SC.codigo,'  ',SC.nombre,' - ',COALESCE((SELECT CC.razonsocial FROM centrocostos as CC WHERE CC.codigoempresa=SC.id_sede),'CC')) FROM empresa_subcentrocosto as SC WHERE SC.estado = 0";

   $this->id_maestro_ = $old_value_id_maestro_;
   $this->cuenta_ = $old_value_cuenta_;
   $this->tercero_ = $old_value_tercero_;
   $this->debito_ = $old_value_debito_;
   $this->credito_ = $old_value_credito_;
   $this->centrocosto_ = $old_value_centrocosto_;
   $this->base_ = $old_value_base_;
   $this->idt_ = $old_value_idt_;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['Lookup_subcentro_'][] = $rs->fields[0];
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
   $subcentro__look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->subcentro__1))
          {
              foreach ($this->subcentro__1 as $tmp_subcentro_)
              {
                  if (trim($tmp_subcentro_) === trim($cadaselect[1])) { $subcentro__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->subcentro_) === trim($cadaselect[1])) { $subcentro__look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="subcentro_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($subcentro_) . "\">" . $subcentro__look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_subcentro_();
   $x = 0 ; 
   $subcentro__look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->subcentro__1))
          {
              foreach ($this->subcentro__1 as $tmp_subcentro_)
              {
                  if (trim($tmp_subcentro_) === trim($cadaselect[1])) { $subcentro__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->subcentro_) === trim($cadaselect[1])) { $subcentro__look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($subcentro__look))
          {
              $subcentro__look = $this->subcentro_;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_subcentro_" . $sc_seq_vert . "\" class=\"css_subcentro__line\" style=\"" .  $sStyleReadLab_subcentro_ . "\">" . $this->form_format_readonly("subcentro_", $this->form_encode_input($subcentro__look)) . "</span><span id=\"id_read_off_subcentro_" . $sc_seq_vert . "\" class=\"css_read_off_subcentro_" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_subcentro_ . "\">";
   echo " <span id=\"idAjaxSelect_subcentro_" .  $sc_seq_vert . "\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOddMult css_subcentro__obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_subcentro_" . $sc_seq_vert . "\" name=\"subcentro_" . $sc_seq_vert . "\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['Lookup_subcentro_'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->subcentro_) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->subcentro_)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_subcentro_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_subcentro_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['tercero_']) && $this->nmgp_cmp_hidden['tercero_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="tercero_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($tercero_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_tercero__line" id="hidden_field_data_tercero_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_tercero_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_tercero__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_tercero_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tercero_"]) &&  $this->nmgp_cmp_readonly["tercero_"] == "on") { 

 ?>
<input type="hidden" name="tercero_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($tercero_) . "\">" . $tercero_ . ""; ?>
<?php } else { ?>

<?php
$aRecData['tercero_'] = $this->tercero_;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['Lookup_tercero_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['Lookup_tercero_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['Lookup_tercero_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['Lookup_tercero_'] = array(); 
    }

   $old_value_id_maestro_ = $this->id_maestro_;
   $old_value_cuenta_ = $this->cuenta_;
   $old_value_tercero_ = $this->tercero_;
   $old_value_debito_ = $this->debito_;
   $old_value_credito_ = $this->credito_;
   $old_value_centrocosto_ = $this->centrocosto_;
   $old_value_base_ = $this->base_;
   $old_value_idt_ = $this->idt_;
   $this->nm_tira_formatacao();

   $this->tercero_ = $aRecData['tercero_'];
   $this->nm_clear_val("tercero_");
   $aRecData['tercero_'] = $this->tercero_;

   $unformatted_value_id_maestro_ = $this->id_maestro_;
   $unformatted_value_cuenta_ = $this->cuenta_;
   $unformatted_value_tercero_ = $this->tercero_;
   $unformatted_value_debito_ = $this->debito_;
   $unformatted_value_credito_ = $this->credito_;
   $unformatted_value_centrocosto_ = $this->centrocosto_;
   $unformatted_value_base_ = $this->base_;
   $unformatted_value_idt_ = $this->idt_;

   $nm_comando = "SELECT id, concat(razonsocial,' - ',identificacion) FROM terceros WHERE id = " . $aRecData['tercero_'] . " ORDER BY razonsocial";

   $this->id_maestro_ = $old_value_id_maestro_;
   $this->cuenta_ = $old_value_cuenta_;
   $this->tercero_ = $old_value_tercero_;
   $this->debito_ = $old_value_debito_;
   $this->credito_ = $old_value_credito_;
   $this->centrocosto_ = $old_value_centrocosto_;
   $this->base_ = $old_value_base_;
   $this->idt_ = $old_value_idt_;

   if ('' != $aRecData['tercero_'])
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['Lookup_tercero_'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_tercero_])) ? $aLookup[0][$unformatted_value_tercero_] : $this->tercero_;
$tercero__look = (isset($aLookup[0][$unformatted_value_tercero_])) ? $aLookup[0][$unformatted_value_tercero_] : $this->tercero_;
?>
<span id="id_read_on_tercero_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-tercero_<?php echo $sc_seq_vert ?> css_tercero__line" style="<?php echo $sStyleReadLab_tercero_; ?>"><?php echo $this->form_format_readonly("tercero_", str_replace("<", "&lt;", $tercero__look)); ?></span><span id="id_read_off_tercero_<?php echo $sc_seq_vert ?>" class="css_read_off_tercero_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_tercero_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_tercero__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_tercero_<?php echo $sc_seq_vert ?>" type=text name="tercero_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($tercero_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['tercero_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['tercero_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['tercero_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['tercero_'] = $this->tercero_;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['Lookup_tercero_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['Lookup_tercero_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['Lookup_tercero_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['Lookup_tercero_'] = array(); 
    }

   $old_value_id_maestro_ = $this->id_maestro_;
   $old_value_cuenta_ = $this->cuenta_;
   $old_value_tercero_ = $this->tercero_;
   $old_value_debito_ = $this->debito_;
   $old_value_credito_ = $this->credito_;
   $old_value_centrocosto_ = $this->centrocosto_;
   $old_value_base_ = $this->base_;
   $old_value_idt_ = $this->idt_;
   $this->nm_tira_formatacao();

   $this->tercero_ = $aRecData['tercero_'];
   $this->nm_clear_val("tercero_");
   $aRecData['tercero_'] = $this->tercero_;

   $unformatted_value_id_maestro_ = $this->id_maestro_;
   $unformatted_value_cuenta_ = $this->cuenta_;
   $unformatted_value_tercero_ = $this->tercero_;
   $unformatted_value_debito_ = $this->debito_;
   $unformatted_value_credito_ = $this->credito_;
   $unformatted_value_centrocosto_ = $this->centrocosto_;
   $unformatted_value_base_ = $this->base_;
   $unformatted_value_idt_ = $this->idt_;

   $nm_comando = "SELECT id, concat(razonsocial,' - ',identificacion) FROM terceros WHERE id = " . $aRecData['tercero_'] . " ORDER BY razonsocial";

   $this->id_maestro_ = $old_value_id_maestro_;
   $this->cuenta_ = $old_value_cuenta_;
   $this->tercero_ = $old_value_tercero_;
   $this->debito_ = $old_value_debito_;
   $this->credito_ = $old_value_credito_;
   $this->centrocosto_ = $old_value_centrocosto_;
   $this->base_ = $old_value_base_;
   $this->idt_ = $old_value_idt_;

   if ('' != $aRecData['tercero_'])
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['Lookup_tercero_'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_tercero_])) ? $aLookup[0][$unformatted_value_tercero_] : '';
$tercero__look = (isset($aLookup[0][$unformatted_value_tercero_])) ? $aLookup[0][$unformatted_value_tercero_] : '';
?>
<input type="text" id="id_ac_tercero_<?php echo $sc_seq_vert; ?>" name="tercero_<?php echo $sc_seq_vert; ?>_autocomp" class="scFormObjectOddMult sc-ui-autocomp-tercero_ css_tercero__obj<?php echo $this->classes_100perc_fields['input'] ?>" size="40" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['tercero_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['tercero_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['tercero_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tercero_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tercero_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['debito_']) && $this->nmgp_cmp_hidden['debito_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="debito_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($debito_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_debito__line" id="hidden_field_data_debito_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_debito_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_debito__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_debito_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["debito_"]) &&  $this->nmgp_cmp_readonly["debito_"] == "on") { 

 ?>
<input type="hidden" name="debito_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($debito_) . "\">" . $debito_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_debito_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-debito_<?php echo $sc_seq_vert ?> css_debito__line" style="<?php echo $sStyleReadLab_debito_; ?>"><?php echo $this->form_format_readonly("debito_", $this->form_encode_input($this->debito_)); ?></span><span id="id_read_off_debito_<?php echo $sc_seq_vert ?>" class="css_read_off_debito_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_debito_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_debito__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_debito_<?php echo $sc_seq_vert ?>" type=text name="debito_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($debito_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['debito_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['debito_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['debito_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['debito_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_debito_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_debito_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['credito_']) && $this->nmgp_cmp_hidden['credito_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="credito_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($credito_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_credito__line" id="hidden_field_data_credito_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_credito_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_credito__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_credito_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["credito_"]) &&  $this->nmgp_cmp_readonly["credito_"] == "on") { 

 ?>
<input type="hidden" name="credito_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($credito_) . "\">" . $credito_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_credito_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-credito_<?php echo $sc_seq_vert ?> css_credito__line" style="<?php echo $sStyleReadLab_credito_; ?>"><?php echo $this->form_format_readonly("credito_", $this->form_encode_input($this->credito_)); ?></span><span id="id_read_off_credito_<?php echo $sc_seq_vert ?>" class="css_read_off_credito_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_credito_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_credito__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_credito_<?php echo $sc_seq_vert ?>" type=text name="credito_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($credito_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['credito_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['credito_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['credito_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['credito_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_credito_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_credito_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['centrocosto_']) && $this->nmgp_cmp_hidden['centrocosto_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="centrocosto_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($centrocosto_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_centrocosto__line" id="hidden_field_data_centrocosto_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_centrocosto_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_centrocosto__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_centrocosto_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["centrocosto_"]) &&  $this->nmgp_cmp_readonly["centrocosto_"] == "on") { 

 ?>
<input type="hidden" name="centrocosto_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($centrocosto_) . "\">" . $centrocosto_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_centrocosto_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-centrocosto_<?php echo $sc_seq_vert ?> css_centrocosto__line" style="<?php echo $sStyleReadLab_centrocosto_; ?>"><?php echo $this->form_format_readonly("centrocosto_", $this->form_encode_input($this->centrocosto_)); ?></span><span id="id_read_off_centrocosto_<?php echo $sc_seq_vert ?>" class="css_read_off_centrocosto_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_centrocosto_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_centrocosto__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_centrocosto_<?php echo $sc_seq_vert ?>" type=text name="centrocosto_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($centrocosto_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['centrocosto_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['centrocosto_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['centrocosto_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_centrocosto_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_centrocosto_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['concepto_rete_']) && $this->nmgp_cmp_hidden['concepto_rete_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="concepto_rete_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($this->concepto_rete_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_concepto_rete__line" id="hidden_field_data_concepto_rete_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_concepto_rete_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_concepto_rete__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_concepto_rete_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["concepto_rete_"]) &&  $this->nmgp_cmp_readonly["concepto_rete_"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['Lookup_concepto_rete_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['Lookup_concepto_rete_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['Lookup_concepto_rete_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['Lookup_concepto_rete_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['Lookup_concepto_rete_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['Lookup_concepto_rete_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['Lookup_concepto_rete_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['Lookup_concepto_rete_'] = array(); 
    }

   $old_value_id_maestro_ = $this->id_maestro_;
   $old_value_cuenta_ = $this->cuenta_;
   $old_value_tercero_ = $this->tercero_;
   $old_value_debito_ = $this->debito_;
   $old_value_credito_ = $this->credito_;
   $old_value_centrocosto_ = $this->centrocosto_;
   $old_value_base_ = $this->base_;
   $old_value_idt_ = $this->idt_;
   $this->nm_tira_formatacao();


   $unformatted_value_id_maestro_ = $this->id_maestro_;
   $unformatted_value_cuenta_ = $this->cuenta_;
   $unformatted_value_tercero_ = $this->tercero_;
   $unformatted_value_debito_ = $this->debito_;
   $unformatted_value_credito_ = $this->credito_;
   $unformatted_value_centrocosto_ = $this->centrocosto_;
   $unformatted_value_base_ = $this->base_;
   $unformatted_value_idt_ = $this->idt_;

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

   $this->id_maestro_ = $old_value_id_maestro_;
   $this->cuenta_ = $old_value_cuenta_;
   $this->tercero_ = $old_value_tercero_;
   $this->debito_ = $old_value_debito_;
   $this->credito_ = $old_value_credito_;
   $this->centrocosto_ = $old_value_centrocosto_;
   $this->base_ = $old_value_base_;
   $this->idt_ = $old_value_idt_;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['Lookup_concepto_rete_'][] = $rs->fields[0];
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
   $concepto_rete__look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->concepto_rete__1))
          {
              foreach ($this->concepto_rete__1 as $tmp_concepto_rete_)
              {
                  if (trim($tmp_concepto_rete_) === trim($cadaselect[1])) { $concepto_rete__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->concepto_rete_) === trim($cadaselect[1])) { $concepto_rete__look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="concepto_rete_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($concepto_rete_) . "\">" . $concepto_rete__look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_concepto_rete_();
   $x = 0 ; 
   $concepto_rete__look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->concepto_rete__1))
          {
              foreach ($this->concepto_rete__1 as $tmp_concepto_rete_)
              {
                  if (trim($tmp_concepto_rete_) === trim($cadaselect[1])) { $concepto_rete__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->concepto_rete_) === trim($cadaselect[1])) { $concepto_rete__look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($concepto_rete__look))
          {
              $concepto_rete__look = $this->concepto_rete_;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_concepto_rete_" . $sc_seq_vert . "\" class=\"css_concepto_rete__line\" style=\"" .  $sStyleReadLab_concepto_rete_ . "\">" . $this->form_format_readonly("concepto_rete_", $this->form_encode_input($concepto_rete__look)) . "</span><span id=\"id_read_off_concepto_rete_" . $sc_seq_vert . "\" class=\"css_read_off_concepto_rete_" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_concepto_rete_ . "\">";
   echo " <span id=\"idAjaxSelect_concepto_rete_" .  $sc_seq_vert . "\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOddMult css_concepto_rete__obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_concepto_rete_" . $sc_seq_vert . "\" name=\"concepto_rete_" . $sc_seq_vert . "\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['Lookup_concepto_rete_'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->concepto_rete_) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->concepto_rete_)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_concepto_rete_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_concepto_rete_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['concepto_iva_']) && $this->nmgp_cmp_hidden['concepto_iva_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="concepto_iva_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($this->concepto_iva_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_concepto_iva__line" id="hidden_field_data_concepto_iva_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_concepto_iva_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_concepto_iva__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_concepto_iva_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["concepto_iva_"]) &&  $this->nmgp_cmp_readonly["concepto_iva_"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['Lookup_concepto_iva_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['Lookup_concepto_iva_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['Lookup_concepto_iva_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['Lookup_concepto_iva_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['Lookup_concepto_iva_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['Lookup_concepto_iva_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['Lookup_concepto_iva_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['Lookup_concepto_iva_'] = array(); 
    }

   $old_value_id_maestro_ = $this->id_maestro_;
   $old_value_cuenta_ = $this->cuenta_;
   $old_value_tercero_ = $this->tercero_;
   $old_value_debito_ = $this->debito_;
   $old_value_credito_ = $this->credito_;
   $old_value_centrocosto_ = $this->centrocosto_;
   $old_value_base_ = $this->base_;
   $old_value_idt_ = $this->idt_;
   $this->nm_tira_formatacao();


   $unformatted_value_id_maestro_ = $this->id_maestro_;
   $unformatted_value_cuenta_ = $this->cuenta_;
   $unformatted_value_tercero_ = $this->tercero_;
   $unformatted_value_debito_ = $this->debito_;
   $unformatted_value_credito_ = $this->credito_;
   $unformatted_value_centrocosto_ = $this->centrocosto_;
   $unformatted_value_base_ = $this->base_;
   $unformatted_value_idt_ = $this->idt_;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id, porcentaje + ' ' + descripcion  FROM tabla_iva  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id, concat(porcentaje,' ', descripcion)  FROM tabla_iva  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id, porcentaje&' '&descripcion  FROM tabla_iva  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id, porcentaje||' '||descripcion  FROM tabla_iva  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id, porcentaje + ' ' + descripcion  FROM tabla_iva  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id, porcentaje||' '||descripcion  FROM tabla_iva  ORDER BY porcentaje, descripcion";
   }
   else
   {
       $nm_comando = "SELECT id, porcentaje||' '||descripcion  FROM tabla_iva  ORDER BY porcentaje, descripcion";
   }

   $this->id_maestro_ = $old_value_id_maestro_;
   $this->cuenta_ = $old_value_cuenta_;
   $this->tercero_ = $old_value_tercero_;
   $this->debito_ = $old_value_debito_;
   $this->credito_ = $old_value_credito_;
   $this->centrocosto_ = $old_value_centrocosto_;
   $this->base_ = $old_value_base_;
   $this->idt_ = $old_value_idt_;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['Lookup_concepto_iva_'][] = $rs->fields[0];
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
   $concepto_iva__look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->concepto_iva__1))
          {
              foreach ($this->concepto_iva__1 as $tmp_concepto_iva_)
              {
                  if (trim($tmp_concepto_iva_) === trim($cadaselect[1])) { $concepto_iva__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->concepto_iva_) === trim($cadaselect[1])) { $concepto_iva__look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="concepto_iva_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($concepto_iva_) . "\">" . $concepto_iva__look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_concepto_iva_();
   $x = 0 ; 
   $concepto_iva__look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->concepto_iva__1))
          {
              foreach ($this->concepto_iva__1 as $tmp_concepto_iva_)
              {
                  if (trim($tmp_concepto_iva_) === trim($cadaselect[1])) { $concepto_iva__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->concepto_iva_) === trim($cadaselect[1])) { $concepto_iva__look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($concepto_iva__look))
          {
              $concepto_iva__look = $this->concepto_iva_;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_concepto_iva_" . $sc_seq_vert . "\" class=\"css_concepto_iva__line\" style=\"" .  $sStyleReadLab_concepto_iva_ . "\">" . $this->form_format_readonly("concepto_iva_", $this->form_encode_input($concepto_iva__look)) . "</span><span id=\"id_read_off_concepto_iva_" . $sc_seq_vert . "\" class=\"css_read_off_concepto_iva_" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_concepto_iva_ . "\">";
   echo " <span id=\"idAjaxSelect_concepto_iva_" .  $sc_seq_vert . "\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOddMult css_concepto_iva__obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_concepto_iva_" . $sc_seq_vert . "\" name=\"concepto_iva_" . $sc_seq_vert . "\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['Lookup_concepto_iva_'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->concepto_iva_) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->concepto_iva_)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_concepto_iva_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_concepto_iva_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['base_']) && $this->nmgp_cmp_hidden['base_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="base_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($base_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_base__line" id="hidden_field_data_base_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_base_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_base__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_base_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["base_"]) &&  $this->nmgp_cmp_readonly["base_"] == "on") { 

 ?>
<input type="hidden" name="base_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($base_) . "\">" . $base_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_base_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-base_<?php echo $sc_seq_vert ?> css_base__line" style="<?php echo $sStyleReadLab_base_; ?>"><?php echo $this->form_format_readonly("base_", $this->form_encode_input($this->base_)); ?></span><span id="id_read_off_base_<?php echo $sc_seq_vert ?>" class="css_read_off_base_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_base_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_base__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_base_<?php echo $sc_seq_vert ?>" type=text name="base_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($base_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=13"; } ?> alt="{datatype: 'decimal', maxLength: 13, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['base_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['base_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['base_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['base_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_base_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_base_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['idt_']) && $this->nmgp_cmp_hidden['idt_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="idt_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($idt_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php if ((isset($this->Embutida_form) && $this->Embutida_form) || ($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir")) { ?>

    <TD class="scFormDataOddMult css_idt__line" id="hidden_field_data_idt_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_idt_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_idt__line" style="vertical-align: top;padding: 0px"><span id="id_read_on_idt_<?php echo $sc_seq_vert ?>" class="css_idt__line" style="<?php echo $sStyleReadLab_idt_; ?>"><?php echo $this->form_format_readonly("idt_", $this->form_encode_input($this->idt_)); ?></span><span id="id_read_off_idt_<?php echo $sc_seq_vert ?>" class="css_read_off_idt_" style="<?php echo $sStyleReadInp_idt_; ?>"><input type="hidden" id="id_sc_field_idt_<?php echo $sc_seq_vert ?>" name="idt_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($idt_) . "\">"?>
<span id="id_ajax_label_idt_<?php echo $sc_seq_vert; ?>"><?php echo nl2br($idt_); ?></span>
</span></span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_idt_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_idt_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>
<?php }?>





   </tr>
<?php   
        if (isset($sCheckRead_id_maestro_))
       {
           $this->nmgp_cmp_readonly['id_maestro_'] = $sCheckRead_id_maestro_;
       }
       if ('display: none;' == $sStyleHidden_id_maestro_)
       {
           $this->nmgp_cmp_hidden['id_maestro_'] = 'off';
       }
       if (isset($sCheckRead_cuenta_))
       {
           $this->nmgp_cmp_readonly['cuenta_'] = $sCheckRead_cuenta_;
       }
       if ('display: none;' == $sStyleHidden_cuenta_)
       {
           $this->nmgp_cmp_hidden['cuenta_'] = 'off';
       }
       if (isset($sCheckRead_new_))
       {
           $this->nmgp_cmp_readonly['new_'] = $sCheckRead_new_;
       }
       if ('display: none;' == $sStyleHidden_new_)
       {
           $this->nmgp_cmp_hidden['new_'] = 'off';
       }
       if (isset($sCheckRead_subcentro_))
       {
           $this->nmgp_cmp_readonly['subcentro_'] = $sCheckRead_subcentro_;
       }
       if ('display: none;' == $sStyleHidden_subcentro_)
       {
           $this->nmgp_cmp_hidden['subcentro_'] = 'off';
       }
       if (isset($sCheckRead_tercero_))
       {
           $this->nmgp_cmp_readonly['tercero_'] = $sCheckRead_tercero_;
       }
       if ('display: none;' == $sStyleHidden_tercero_)
       {
           $this->nmgp_cmp_hidden['tercero_'] = 'off';
       }
       if (isset($sCheckRead_debito_))
       {
           $this->nmgp_cmp_readonly['debito_'] = $sCheckRead_debito_;
       }
       if ('display: none;' == $sStyleHidden_debito_)
       {
           $this->nmgp_cmp_hidden['debito_'] = 'off';
       }
       if (isset($sCheckRead_credito_))
       {
           $this->nmgp_cmp_readonly['credito_'] = $sCheckRead_credito_;
       }
       if ('display: none;' == $sStyleHidden_credito_)
       {
           $this->nmgp_cmp_hidden['credito_'] = 'off';
       }
       if (isset($sCheckRead_centrocosto_))
       {
           $this->nmgp_cmp_readonly['centrocosto_'] = $sCheckRead_centrocosto_;
       }
       if ('display: none;' == $sStyleHidden_centrocosto_)
       {
           $this->nmgp_cmp_hidden['centrocosto_'] = 'off';
       }
       if (isset($sCheckRead_concepto_rete_))
       {
           $this->nmgp_cmp_readonly['concepto_rete_'] = $sCheckRead_concepto_rete_;
       }
       if ('display: none;' == $sStyleHidden_concepto_rete_)
       {
           $this->nmgp_cmp_hidden['concepto_rete_'] = 'off';
       }
       if (isset($sCheckRead_concepto_iva_))
       {
           $this->nmgp_cmp_readonly['concepto_iva_'] = $sCheckRead_concepto_iva_;
       }
       if ('display: none;' == $sStyleHidden_concepto_iva_)
       {
           $this->nmgp_cmp_hidden['concepto_iva_'] = 'off';
       }
       if (isset($sCheckRead_base_))
       {
           $this->nmgp_cmp_readonly['base_'] = $sCheckRead_base_;
       }
       if ('display: none;' == $sStyleHidden_base_)
       {
           $this->nmgp_cmp_hidden['base_'] = 'off';
       }
       if (isset($sCheckRead_idt_))
       {
           $this->nmgp_cmp_readonly['idt_'] = $sCheckRead_idt_;
       }
       if ('display: none;' == $sStyleHidden_idt_)
       {
           $this->nmgp_cmp_hidden['idt_'] = 'off';
       }

   }
   if ($Line_Add) 
   { 
       $this->New_Line = ob_get_contents();
       ob_end_clean();
       $this->nmgp_opcao = $guarda_nmgp_opcao;
       $this->form_vert_form_asientos_detalle_causacion = $guarda_form_vert_form_asientos_detalle_causacion;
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
<tr id="sc-id-required-row"><td class="scFormPageText">
<span class="scFormRequiredOddColorMult">* <?php echo $this->Ini->Nm_lang['lang_othr_reqr']; ?></span>
</td></tr> 
<tr><td>
<?php
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['run_iframe'] != "R")
{
    $NM_btn = false;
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
?> 
     </td> 
     <td nowrap align="center" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
    if (($opcao_botoes != "novo") && ('total' != $this->form_paginacao)) {
        $sCondStyle = ($this->nmgp_botoes['first'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "binicio", "scBtnFn_sys_format_ini()", "scBtnFn_sys_format_ini()", "sc_b_ini_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Shift + &#8592;)", "sc-unique-btn-11", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && ('total' != $this->form_paginacao)) {
        $sCondStyle = ($this->nmgp_botoes['back'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bretorna", "scBtnFn_sys_format_ret()", "scBtnFn_sys_format_ret()", "sc_b_ret_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + &#8592;)", "sc-unique-btn-12", "", "");?>
 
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
       <?php echo nmButtonOutput($this->arr_buttons, "bavanca", "scBtnFn_sys_format_ava()", "scBtnFn_sys_format_ava()", "sc_b_avc_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + &#8594;)", "sc-unique-btn-13", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && ('total' != $this->form_paginacao)) {
        $sCondStyle = ($this->nmgp_botoes['last'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bfinal", "scBtnFn_sys_format_fim()", "scBtnFn_sys_format_fim()", "sc_b_fim_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Shift + &#8594;)", "sc-unique-btn-14", "", "");?>
 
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
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['run_iframe'] != "R")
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
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['run_iframe'] != "F") { if ('parcial' == $this->form_paginacao) {?><script>summary_atualiza(<?php echo ($_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['reg_start'] + 1). ", " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['reg_qtd'] . ", " . ($_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['total'] + 1)?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['run_iframe'] != "F") { if ('total' == $this->form_paginacao) {?><script>summary_atualiza(1, <?php echo $this->sc_max_reg . ", " . $this->sc_max_reg?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['run_iframe'] != "F") { ?><script>navpage_atualiza('<?php echo $this->SC_nav_page ?>');</script><?php } ?>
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
if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['run_modal']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['run_modal'])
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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("form_asientos_detalle_causacion");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("form_asientos_detalle_causacion");
 parent.scAjaxDetailHeight("form_asientos_detalle_causacion", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("form_asientos_detalle_causacion", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("form_asientos_detalle_causacion", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['sc_modal'])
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
			do_ajax_form_asientos_detalle_causacion_add_new_line(); return false;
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
	function scBtnFn_sys_format_hlp() {
		if ($("#sc_b_hlp_t").length && $("#sc_b_hlp_t").is(":visible")) {
			window.open('<?php echo $this->url_webhelp; ?>', '', 'resizable, scrollbars'); 
			 return;
		}
	}
	function scBtnFn_sys_format_sai() {
		if ($("#sc_b_sai_t.sc-unique-btn-6").length && $("#sc_b_sai_t.sc-unique-btn-6").is(":visible")) {
			scFormClose_F5('<?php echo $nm_url_saida; ?>');
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-7").length && $("#sc_b_sai_t.sc-unique-btn-7").is(":visible")) {
			scFormClose_F5('<?php echo $nm_url_saida; ?>');
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-8").length && $("#sc_b_sai_t.sc-unique-btn-8").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-9").length && $("#sc_b_sai_t.sc-unique-btn-9").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-10").length && $("#sc_b_sai_t.sc-unique-btn-10").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
	}
	function scBtnFn_sys_GridPermiteSeq() {
		if ($("#brec_b").length && $("#brec_b").is(":visible")) {
			nm_navpage(document.F1.nmgp_rec_b.value, 'P'); document.F1.nmgp_rec_b.value = '';
			 return;
		}
	}
	function scBtnFn_sys_format_ini() {
		if ($("#sc_b_ini_b.sc-unique-btn-11").length && $("#sc_b_ini_b.sc-unique-btn-11").is(":visible")) {
			nm_move ('inicio');
			 return;
		}
	}
	function scBtnFn_sys_format_ret() {
		if ($("#sc_b_ret_b.sc-unique-btn-12").length && $("#sc_b_ret_b.sc-unique-btn-12").is(":visible")) {
			nm_move ('retorna');
			 return;
		}
	}
	function scBtnFn_sys_format_ava() {
		if ($("#sc_b_avc_b.sc-unique-btn-13").length && $("#sc_b_avc_b.sc-unique-btn-13").is(":visible")) {
			nm_move ('avanca');
			 return;
		}
	}
	function scBtnFn_sys_format_fim() {
		if ($("#sc_b_fim_b.sc-unique-btn-14").length && $("#sc_b_fim_b.sc-unique-btn-14").is(":visible")) {
			nm_move ('final');
			 return;
		}
	}
</script>
<?php
$_SESSION['sc_session'][$this->Ini->sc_page]['form_asientos_detalle_causacion']['buttonStatus'] = $this->nmgp_botoes;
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
