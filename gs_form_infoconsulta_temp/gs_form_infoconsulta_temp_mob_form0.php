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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("" . $_SESSION['nombre_pac'] . ""); } else { echo strip_tags("" . $_SESSION['nombre_pac'] . ""); } ?></TITLE>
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
<?php
$miniCalendarFA = $this->jqueryFAFile('calendar');
if ('' != $miniCalendarFA) {
?>
<style type="text/css">
.css_read_off_fecha button {
	background-color: transparent;
	border: 0;
	padding: 0
}
.css_read_off_fecha_incap button {
	background-color: transparent;
	border: 0;
	padding: 0
}
</style>
<?php
}
?>
<link rel="stylesheet" href="<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/select2/css/select2.min.css" type="text/css" />
<script type="text/javascript" src="<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/select2/js/select2.full.min.js"></script>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>scInput.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.scInput.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.scInput2.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.fieldSelection.js"></SCRIPT>
 <?php
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_calendar.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_calendar<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_btngrp.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_btngrp<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" media="screen" />
<?php
   include_once("../_lib/css/" . $this->Ini->str_schema_all . "_tab.php");
 }
?>
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>gs_form_infoconsulta_temp/gs_form_infoconsulta_temp_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("gs_form_infoconsulta_temp_mob_sajax_js.php");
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
    nm_sumario = "[<?php echo substr($this->Ini->Nm_lang['lang_othr_smry_info'], strpos($this->Ini->Nm_lang['lang_othr_smry_info'], "?final?")) ?>]";
    nm_sumario = nm_sumario.replace("?final?", reg_qtd);
    nm_sumario = nm_sumario.replace("?total?", reg_tot);
    if (reg_qtd < 1) {
        nm_sumario = "";
    }
    if (document.getElementById("sc_b_summary_b")) document.getElementById("sc_b_summary_b").innerHTML = nm_sumario;
}

 function CERRAR_INFO() {
  parent.document.getElementById('cerrar_info').click();
  
  
 } // CERRAR_INFO
<?php

include_once('gs_form_infoconsulta_temp_mob_jquery.php');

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

  $(".scBtnGrpText").mouseover(function() { $(this).addClass("scBtnGrpTextOver"); }).mouseout(function() { $(this).removeClass("scBtnGrpTextOver"); });
     $(".scBtnGrpClick").mouseup(function(){
          event.preventDefault();
          if(event.target !== event.currentTarget) return;
          if($(this).find("a").prop('href') != '')
          {
              $(this).find("a").click();
          }
          else
          {
              eval($(this).find("a").prop('onclick'));
          }
  });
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
   function SC_btn_grp_text() {
      $(".scBtnGrpText").mouseover(function() { $(this).addClass("scBtnGrpTextOver"); }).mouseout(function() { $(this).removeClass("scBtnGrpTextOver"); });
   };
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


  $(".sc-ui-autocomp-departamento", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "departamento" != sId ? sId.substr(12) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_gs_form_infoconsulta_temp_mob_event_departamento_onchange) { do_ajax_gs_form_infoconsulta_temp_mob_event_departamento_onchange(sRow); }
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
     url: "gs_form_infoconsulta_temp_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_departamento",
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
    var sId = $(this).attr("id").substr(6), sRow = 'departamento' != sId ? sId.substr(12) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'departamento' != sId ? sId.substr(12) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_departamento", elem).on("focus", function() {
    $("#id_sc_field_departamento").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_departamento").trigger("blur");
  });

  $(".sc-ui-autocomp-ciudad", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "ciudad" != sId ? sId.substr(6) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_gs_form_infoconsulta_temp_mob_event_ciudad_onchange) { do_ajax_gs_form_infoconsulta_temp_mob_event_ciudad_onchange(sRow); }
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
     url: "gs_form_infoconsulta_temp_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_ciudad?@?departamento?#?" + scAjaxGetFieldText("departamento") + "",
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
    var sId = $(this).attr("id").substr(6), sRow = 'ciudad' != sId ? sId.substr(6) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'ciudad' != sId ? sId.substr(6) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_ciudad", elem).on("focus", function() {
    $("#id_sc_field_ciudad").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_ciudad").trigger("blur");
  });

  $(".sc-ui-autocomp-id_portafolio", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "id_portafolio" != sId ? sId.substr(13) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_gs_form_infoconsulta_temp_mob_event_id_portafolio_onchange) { do_ajax_gs_form_infoconsulta_temp_mob_event_id_portafolio_onchange(sRow); }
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
     url: "gs_form_infoconsulta_temp_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_id_portafolio",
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
    var sId = $(this).attr("id").substr(6), sRow = 'id_portafolio' != sId ? sId.substr(13) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'id_portafolio' != sId ? sId.substr(13) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_id_portafolio", elem).on("focus", function() {
    $("#id_sc_field_id_portafolio").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_id_portafolio").trigger("blur");
  });

  $(".sc-ui-autocomp-convenio", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "convenio" != sId ? sId.substr(8) : "";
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
   minimumInputLength: 3,
   language: {
    inputTooShort: function() {
     return "<?php echo sprintf($this->Ini->Nm_lang['lang_autocomp_tooshort'], 3) ?>";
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
    url: "gs_form_infoconsulta_temp_mob.php",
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
      nmgp_parms: "NM_ajax_opcao?#?autocomp_convenio",
      script_case_init: document.F2.script_case_init.value
     }
     return query;
    }
   }
  }).on("change", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("change");
  }).on("select2:open", function(e) {
   var sId = $(this).attr("id").substr(6), sRow = "convenio" != sId ? sId.substr(8) : "";
   sc_gs_form_infoconsulta_temp_mob_convenio_onfocus("id_sc_field_" + sId, sRow);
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
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['recarga'];
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
    $remove_border = '';
    $vertical_center = '';
?>
<body class="scFormPage" style="<?php echo $remove_margin . $str_iframe_body . $vertical_center; ?>">
<?php

if (isset($_SESSION['scriptcase']['gs_form_infoconsulta_temp']['error_buffer']) && '' != $_SESSION['scriptcase']['gs_form_infoconsulta_temp']['error_buffer'])
{
    echo $_SESSION['scriptcase']['gs_form_infoconsulta_temp']['error_buffer'];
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
 include_once("gs_form_infoconsulta_temp_mob_js0.php");
?>
<script type="text/javascript"> 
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
               action="gs_form_infoconsulta_temp_mob.php" 
               target="_self">
<input type="hidden" name="nmgp_url_saida" value="">
<?php
if ('novo' == $this->nmgp_opcao || 'incluir' == $this->nmgp_opcao)
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['insert_validation'] = md5(time() . rand(1, 99999));
?>
<input type="hidden" name="nmgp_ins_valid" value="<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['insert_validation']; ?>">
<?php
}
?>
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
<input type="hidden" name="id_consulta" value="<?php  echo $this->form_encode_input($this->id_consulta) ?>">
<input type="hidden" name="_sc_force_mobile" id="sc-id-mobile-control" value="" />
<?php
$_SESSION['scriptcase']['error_span_title']['gs_form_infoconsulta_temp_mob'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['gs_form_infoconsulta_temp_mob'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
<tr><td>
<?php
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['run_iframe'] != "R")
{
    $NM_btn = false;
      if ($this->nmgp_botoes['qsearch'] == "on" && $opcao_botoes != "novo")
      {
          $OPC_cmp = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['fast_search'][0] : "";
          $OPC_arg = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['fast_search'][1] : "";
          $OPC_dat = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['fast_search'][2] : "";
          $stateSearchIconClose  = 'none';
          $stateSearchIconSearch = '';
          if(!empty($OPC_dat))
          {
              $stateSearchIconClose  = '';
              $stateSearchIconSearch = 'none';
          }
?> 
           <script type="text/javascript">var change_fast_t = "";</script>
          <input id='fast_search_f0_t' type="hidden" name="nmgp_fast_search_t" value="SC_all_Cmp">
          <select id='cond_fast_search_f0_t' class="scFormToolbarInput" style="vertical-align: middle;display:none;" name="nmgp_cond_fast_search_t" onChange="change_fast_t = 'CH';">
<?php 
          $OPC_sel = ("qp" == $OPC_arg) ? " selected" : "";
           echo "           <option value='qp'" . $OPC_sel . ">" . $this->Ini->Nm_lang['lang_srch_like'] . "</option>";
?> 
          </select>
          <span id="quicksearchph_t" class="scFormToolbarInput" style='display: inline-block; vertical-align: inherit'>
              <span>
                  <input type="text" id="SC_fast_search_t" class="scFormToolbarInputText" style="border-width: 0px;;" name="nmgp_arg_fast_search_t" value="<?php echo $this->form_encode_input($OPC_dat) ?>" size="10" onChange="change_fast_t = 'CH';" alt="{maxLength: 255}" placeholder="<?php echo $this->Ini->Nm_lang['lang_othr_qk_watermark'] ?>">&nbsp;
                  <img style="display: <?php echo $stateSearchIconSearch ?>; "  id="SC_fast_search_submit_t" class='css_toolbar_obj_qs_search_img' src="<?php echo $this->Ini->path_botoes ?>/<?php echo $this->Ini->Img_qs_search; ?>" onclick="scQuickSearchSubmit_t();">
                  <img style="display: <?php echo $stateSearchIconClose ?>; " id="SC_fast_search_close_t" class='css_toolbar_obj_qs_search_img' src="<?php echo $this->Ini->path_botoes ?>/<?php echo $this->Ini->Img_qs_clean; ?>" onclick="document.getElementById('SC_fast_search_t').value = '__Clear_Fast__'; nm_move('fast_search', 't');">
              </span>
          </span>  </div>
  <?php
      }
        $sCondStyle = ($this->nmgp_botoes['new'] != 'off' || $this->nmgp_botoes['insert'] != 'off' || $this->nmgp_botoes['exit'] != 'off' || $this->nmgp_botoes['update'] != 'off' || $this->nmgp_botoes['delete'] != 'off' || $this->nmgp_botoes['copy'] != 'off') ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "group_group_2", "scBtnGrpShow('group_2_t')", "scBtnGrpShow('group_2_t')", "sc_btgp_btn_group_2_t", "", "" . $this->Ini->Nm_lang['lang_btns_options'] . "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "" . $this->Ini->Nm_lang['lang_btns_options'] . "", "", "", "__sc_grp__");?>
 
<?php
        $NM_btn = true;
echo nmButtonGroupTableOutput($this->arr_buttons, "group_group_2", 'group_2', 't', '', 'ini');
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['new'] == "on") ? '' : 'display: none;';
?>
         <div class="scBtnGrpText scBtnGrpClick"  style="<?php echo $sCondStyle; ?>" id="gbl_sc_b_new_t">
<?php echo nmButtonOutput($this->arr_buttons, "bnovo", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_new_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-7", "", "group_2");?>
  </div>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!$this->Embutida_call || $this->sc_evento == "novo" || $this->sc_evento == "insert" || $this->sc_evento == "incluir")) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on") ? '' : 'display: none;';
?>
         <div class="scBtnGrpText scBtnGrpClick"  style="<?php echo $sCondStyle; ?>" id="gbl_sc_b_ins_t">
<?php echo nmButtonOutput($this->arr_buttons, "bincluir", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_ins_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-8", "", "group_2");?>
  </div>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!$this->Embutida_call || $this->sc_evento == "novo" || $this->sc_evento == "insert" || $this->sc_evento == "incluir")) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on" && $this->nmgp_botoes['cancel'] == "on") && ($this->nm_flag_saida_novo != "S" || $this->nmgp_botoes['exit'] != "on") ? '' : 'display: none;';
?>
         <div class="scBtnGrpText scBtnGrpClick"  style="<?php echo $sCondStyle; ?>" id="gbl_sc_b_sai_t">
<?php echo nmButtonOutput($this->arr_buttons, "bcancelar", "scBtnFn_sys_format_cnl()", "scBtnFn_sys_format_cnl()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-9", "", "group_2");?>
  </div>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['update'] == "on") ? '' : 'display: none;';
?>
         <div class="scBtnGrpText scBtnGrpClick"  style="<?php echo $sCondStyle; ?>" id="gbl_sc_b_upd_t">
<?php echo nmButtonOutput($this->arr_buttons, "balterar", "scBtnFn_sys_format_alt()", "scBtnFn_sys_format_alt()", "sc_b_upd_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-10", "", "group_2");?>
  </div>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['delete'] == "on") ? '' : 'display: none;';
?>
         <div class="scBtnGrpText scBtnGrpClick"  style="<?php echo $sCondStyle; ?>" id="gbl_sc_b_del_t">
<?php echo nmButtonOutput($this->arr_buttons, "bexcluir", "scBtnFn_sys_format_exc()", "scBtnFn_sys_format_exc()", "sc_b_del_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-11", "", "group_2");?>
  </div>
 
<?php
        $NM_btn = true;
    }
        $sCondStyle = '';
?>
         <div class="scBtnGrpText scBtnGrpClick"  style="<?php echo $sCondStyle; ?>" id="gbl_sys_separator">
 </td></tr><tr><td class="scBtnGrpBackground">
  </div>
 
<?php
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['copy'] == "on") ? '' : 'display: none;';
?>
         <div class="scBtnGrpText scBtnGrpClick"  style="<?php echo $sCondStyle; ?>" id="gbl_sc_b_clone_t">
<?php echo nmButtonOutput($this->arr_buttons, "bcopy", "scBtnFn_sys_format_copy()", "scBtnFn_sys_format_copy()", "sc_b_clone_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-13", "", "group_2");?>
  </div>
 
<?php
        $NM_btn = true;
    }
echo nmButtonGroupTableOutput($this->arr_buttons, "", '', '', '', 'fim');
    if ('' != $this->url_webhelp) {
        $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bhelp", "scBtnFn_sys_format_hlp()", "scBtnFn_sys_format_hlp()", "sc_b_hlp_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && ($nm_apl_dependente != 1 || $this->nm_Start_new) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['run_iframe'] != "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = (($this->nm_flag_saida_novo == "S" || ($this->nm_Start_new && !$this->aba_iframe)) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-14", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['run_iframe'] == "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = ($this->nm_flag_saida_novo == "S" && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-15", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-16", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-17", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-18", "", "");?>
 
<?php
        $NM_btn = true;
    }
?> 
     </td> 
     <td nowrap align="center" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
?> 
     </td> 
     <td nowrap align="right" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['run_iframe'] != "R")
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
       echo "<div id=\"sc-ui-empty-form\" class=\"scFormPageText\" style=\"padding: 10px; text-align: center; font-weight: bold" . ($this->nmgp_form_empty ? '' : '; display: none') . "\">";
       echo $this->Ini->Nm_lang['lang_errm_empt'];
       echo "</div>";
  if ($this->nmgp_form_empty)
  {
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['empty_filter'] = true;
       }
  }
?>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_0"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_0" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">Información del Servicio</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['modalidad_servicios']))
   {
       $this->nm_new_label['modalidad_servicios'] = "Modalidad Servicios";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $modalidad_servicios = $this->modalidad_servicios;
   $sStyleHidden_modalidad_servicios = '';
   if (isset($this->nmgp_cmp_hidden['modalidad_servicios']) && $this->nmgp_cmp_hidden['modalidad_servicios'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['modalidad_servicios']);
       $sStyleHidden_modalidad_servicios = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_modalidad_servicios = 'display: none;';
   $sStyleReadInp_modalidad_servicios = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['modalidad_servicios']) && $this->nmgp_cmp_readonly['modalidad_servicios'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['modalidad_servicios']);
       $sStyleReadLab_modalidad_servicios = '';
       $sStyleReadInp_modalidad_servicios = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['modalidad_servicios']) && $this->nmgp_cmp_hidden['modalidad_servicios'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="modalidad_servicios" value="<?php echo $this->form_encode_input($this->modalidad_servicios) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_modalidad_servicios_line" id="hidden_field_data_modalidad_servicios" style="<?php echo $sStyleHidden_modalidad_servicios; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_modalidad_servicios_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_modalidad_servicios_label" style=""><span id="id_label_modalidad_servicios"><?php echo $this->nm_new_label['modalidad_servicios']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['php_cmp_required']['modalidad_servicios']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['php_cmp_required']['modalidad_servicios'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["modalidad_servicios"]) &&  $this->nmgp_cmp_readonly["modalidad_servicios"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_modalidad_servicios']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_modalidad_servicios'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_modalidad_servicios']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_modalidad_servicios'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_modalidad_servicios']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_modalidad_servicios'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_modalidad_servicios']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_modalidad_servicios'] = array(); 
    }

   $old_value_id_portafolio = $this->id_portafolio;
   $old_value_convenio = $this->convenio;
   $old_value_departamento = $this->departamento;
   $old_value_ciudad = $this->ciudad;
   $this->nm_tira_formatacao();


   $unformatted_value_id_portafolio = $this->id_portafolio;
   $unformatted_value_convenio = $this->convenio;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_ciudad = $this->ciudad;

   $lab_tipo_consulta_val_str = "''";
   if (!empty($this->lab_tipo_consulta))
   {
       if (is_array($this->lab_tipo_consulta))
       {
           $Tmp_array = $this->lab_tipo_consulta;
       }
       else
       {
           $Tmp_array = explode(";", $this->lab_tipo_consulta);
       }
       $lab_tipo_consulta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lab_tipo_consulta_val_str)
          {
             $lab_tipo_consulta_val_str .= ", ";
          }
          $lab_tipo_consulta_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $lab_aptitud_especifica_val_str = "''";
   if (!empty($this->lab_aptitud_especifica))
   {
       if (is_array($this->lab_aptitud_especifica))
       {
           $Tmp_array = $this->lab_aptitud_especifica;
       }
       else
       {
           $Tmp_array = explode(";", $this->lab_aptitud_especifica);
       }
       $lab_aptitud_especifica_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lab_aptitud_especifica_val_str)
          {
             $lab_aptitud_especifica_val_str .= ", ";
          }
          $lab_aptitud_especifica_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $lab_paraclinicos_val_str = "''";
   if (!empty($this->lab_paraclinicos))
   {
       if (is_array($this->lab_paraclinicos))
       {
           $Tmp_array = $this->lab_paraclinicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->lab_paraclinicos);
       }
       $lab_paraclinicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lab_paraclinicos_val_str)
          {
             $lab_paraclinicos_val_str .= ", ";
          }
          $lab_paraclinicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_modalidad, modalidad  FROM gs_list_modalidad_servicio  ORDER BY modalidad";

   $this->id_portafolio = $old_value_id_portafolio;
   $this->convenio = $old_value_convenio;
   $this->departamento = $old_value_departamento;
   $this->ciudad = $old_value_ciudad;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_modalidad_servicios'][] = $rs->fields[0];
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
   $modalidad_servicios_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->modalidad_servicios_1))
          {
              foreach ($this->modalidad_servicios_1 as $tmp_modalidad_servicios)
              {
                  if (trim($tmp_modalidad_servicios) === trim($cadaselect[1])) { $modalidad_servicios_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->modalidad_servicios) === trim($cadaselect[1])) { $modalidad_servicios_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="modalidad_servicios" value="<?php echo $this->form_encode_input($modalidad_servicios) . "\">" . $modalidad_servicios_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_modalidad_servicios();
   $x = 0 ; 
   $modalidad_servicios_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->modalidad_servicios_1))
          {
              foreach ($this->modalidad_servicios_1 as $tmp_modalidad_servicios)
              {
                  if (trim($tmp_modalidad_servicios) === trim($cadaselect[1])) { $modalidad_servicios_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->modalidad_servicios) === trim($cadaselect[1])) { $modalidad_servicios_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($modalidad_servicios_look))
          {
              $modalidad_servicios_look = $this->modalidad_servicios;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_modalidad_servicios\" class=\"css_modalidad_servicios_line\" style=\"" .  $sStyleReadLab_modalidad_servicios . "\">" . $this->form_format_readonly("modalidad_servicios", $this->form_encode_input($modalidad_servicios_look)) . "</span><span id=\"id_read_off_modalidad_servicios\" class=\"css_read_off_modalidad_servicios" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_modalidad_servicios . "\">";
   echo " <span id=\"idAjaxSelect_modalidad_servicios\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_modalidad_servicios_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_modalidad_servicios\" name=\"modalidad_servicios\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_modalidad_servicios'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->modalidad_servicios) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->modalidad_servicios)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_modalidad_servicios_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_modalidad_servicios_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['grupo_servicios']))
   {
       $this->nm_new_label['grupo_servicios'] = "Grupo Servicios";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $grupo_servicios = $this->grupo_servicios;
   $sStyleHidden_grupo_servicios = '';
   if (isset($this->nmgp_cmp_hidden['grupo_servicios']) && $this->nmgp_cmp_hidden['grupo_servicios'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['grupo_servicios']);
       $sStyleHidden_grupo_servicios = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_grupo_servicios = 'display: none;';
   $sStyleReadInp_grupo_servicios = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['grupo_servicios']) && $this->nmgp_cmp_readonly['grupo_servicios'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['grupo_servicios']);
       $sStyleReadLab_grupo_servicios = '';
       $sStyleReadInp_grupo_servicios = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['grupo_servicios']) && $this->nmgp_cmp_hidden['grupo_servicios'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="grupo_servicios" value="<?php echo $this->form_encode_input($this->grupo_servicios) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_grupo_servicios_line" id="hidden_field_data_grupo_servicios" style="<?php echo $sStyleHidden_grupo_servicios; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_grupo_servicios_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_grupo_servicios_label" style=""><span id="id_label_grupo_servicios"><?php echo $this->nm_new_label['grupo_servicios']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['php_cmp_required']['grupo_servicios']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['php_cmp_required']['grupo_servicios'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["grupo_servicios"]) &&  $this->nmgp_cmp_readonly["grupo_servicios"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_grupo_servicios']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_grupo_servicios'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_grupo_servicios']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_grupo_servicios'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_grupo_servicios']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_grupo_servicios'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_grupo_servicios']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_grupo_servicios'] = array(); 
    }

   $old_value_id_portafolio = $this->id_portafolio;
   $old_value_convenio = $this->convenio;
   $old_value_departamento = $this->departamento;
   $old_value_ciudad = $this->ciudad;
   $this->nm_tira_formatacao();


   $unformatted_value_id_portafolio = $this->id_portafolio;
   $unformatted_value_convenio = $this->convenio;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_ciudad = $this->ciudad;

   $lab_tipo_consulta_val_str = "''";
   if (!empty($this->lab_tipo_consulta))
   {
       if (is_array($this->lab_tipo_consulta))
       {
           $Tmp_array = $this->lab_tipo_consulta;
       }
       else
       {
           $Tmp_array = explode(";", $this->lab_tipo_consulta);
       }
       $lab_tipo_consulta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lab_tipo_consulta_val_str)
          {
             $lab_tipo_consulta_val_str .= ", ";
          }
          $lab_tipo_consulta_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $lab_aptitud_especifica_val_str = "''";
   if (!empty($this->lab_aptitud_especifica))
   {
       if (is_array($this->lab_aptitud_especifica))
       {
           $Tmp_array = $this->lab_aptitud_especifica;
       }
       else
       {
           $Tmp_array = explode(";", $this->lab_aptitud_especifica);
       }
       $lab_aptitud_especifica_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lab_aptitud_especifica_val_str)
          {
             $lab_aptitud_especifica_val_str .= ", ";
          }
          $lab_aptitud_especifica_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $lab_paraclinicos_val_str = "''";
   if (!empty($this->lab_paraclinicos))
   {
       if (is_array($this->lab_paraclinicos))
       {
           $Tmp_array = $this->lab_paraclinicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->lab_paraclinicos);
       }
       $lab_paraclinicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lab_paraclinicos_val_str)
          {
             $lab_paraclinicos_val_str .= ", ";
          }
          $lab_paraclinicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_grupo, grupo  FROM gs_list_grupo_servicios  ORDER BY grupo";

   $this->id_portafolio = $old_value_id_portafolio;
   $this->convenio = $old_value_convenio;
   $this->departamento = $old_value_departamento;
   $this->ciudad = $old_value_ciudad;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_grupo_servicios'][] = $rs->fields[0];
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
   $grupo_servicios_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->grupo_servicios_1))
          {
              foreach ($this->grupo_servicios_1 as $tmp_grupo_servicios)
              {
                  if (trim($tmp_grupo_servicios) === trim($cadaselect[1])) { $grupo_servicios_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->grupo_servicios) === trim($cadaselect[1])) { $grupo_servicios_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="grupo_servicios" value="<?php echo $this->form_encode_input($grupo_servicios) . "\">" . $grupo_servicios_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_grupo_servicios();
   $x = 0 ; 
   $grupo_servicios_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->grupo_servicios_1))
          {
              foreach ($this->grupo_servicios_1 as $tmp_grupo_servicios)
              {
                  if (trim($tmp_grupo_servicios) === trim($cadaselect[1])) { $grupo_servicios_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->grupo_servicios) === trim($cadaselect[1])) { $grupo_servicios_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($grupo_servicios_look))
          {
              $grupo_servicios_look = $this->grupo_servicios;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_grupo_servicios\" class=\"css_grupo_servicios_line\" style=\"" .  $sStyleReadLab_grupo_servicios . "\">" . $this->form_format_readonly("grupo_servicios", $this->form_encode_input($grupo_servicios_look)) . "</span><span id=\"id_read_off_grupo_servicios\" class=\"css_read_off_grupo_servicios" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_grupo_servicios . "\">";
   echo " <span id=\"idAjaxSelect_grupo_servicios\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_grupo_servicios_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_grupo_servicios\" name=\"grupo_servicios\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_grupo_servicios'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->grupo_servicios) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->grupo_servicios)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_grupo_servicios_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_grupo_servicios_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['codigo_servicios']))
   {
       $this->nm_new_label['codigo_servicios'] = "Código Servicio";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $codigo_servicios = $this->codigo_servicios;
   $sStyleHidden_codigo_servicios = '';
   if (isset($this->nmgp_cmp_hidden['codigo_servicios']) && $this->nmgp_cmp_hidden['codigo_servicios'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['codigo_servicios']);
       $sStyleHidden_codigo_servicios = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_codigo_servicios = 'display: none;';
   $sStyleReadInp_codigo_servicios = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['codigo_servicios']) && $this->nmgp_cmp_readonly['codigo_servicios'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['codigo_servicios']);
       $sStyleReadLab_codigo_servicios = '';
       $sStyleReadInp_codigo_servicios = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['codigo_servicios']) && $this->nmgp_cmp_hidden['codigo_servicios'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="codigo_servicios" value="<?php echo $this->form_encode_input($this->codigo_servicios) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_codigo_servicios_line" id="hidden_field_data_codigo_servicios" style="<?php echo $sStyleHidden_codigo_servicios; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_codigo_servicios_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_codigo_servicios_label" style=""><span id="id_label_codigo_servicios"><?php echo $this->nm_new_label['codigo_servicios']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['php_cmp_required']['codigo_servicios']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['php_cmp_required']['codigo_servicios'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["codigo_servicios"]) &&  $this->nmgp_cmp_readonly["codigo_servicios"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_codigo_servicios']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_codigo_servicios'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_codigo_servicios']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_codigo_servicios'] = array(); 
}
if ($this->grupo_servicios != "")
{ 
   $this->nm_clear_val("grupo_servicios");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_codigo_servicios']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_codigo_servicios'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_codigo_servicios']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_codigo_servicios'] = array(); 
    }

   $old_value_id_portafolio = $this->id_portafolio;
   $old_value_convenio = $this->convenio;
   $old_value_departamento = $this->departamento;
   $old_value_ciudad = $this->ciudad;
   $this->nm_tira_formatacao();


   $unformatted_value_id_portafolio = $this->id_portafolio;
   $unformatted_value_convenio = $this->convenio;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_ciudad = $this->ciudad;

   $nm_comando = "SELECT id_servicios, servicio FROM gs_list_servicios  WHERE grupo_servicios = '$this->grupo_servicios' ORDER BY id_servicios";

   $this->id_portafolio = $old_value_id_portafolio;
   $this->convenio = $old_value_convenio;
   $this->departamento = $old_value_departamento;
   $this->ciudad = $old_value_ciudad;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_codigo_servicios'][] = $rs->fields[0];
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
} 
   $x = 0; 
   $codigo_servicios_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->codigo_servicios_1))
          {
              foreach ($this->codigo_servicios_1 as $tmp_codigo_servicios)
              {
                  if (trim($tmp_codigo_servicios) === trim($cadaselect[1])) { $codigo_servicios_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->codigo_servicios) === trim($cadaselect[1])) { $codigo_servicios_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="codigo_servicios" value="<?php echo $this->form_encode_input($codigo_servicios) . "\">" . $codigo_servicios_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_codigo_servicios();
   $x = 0 ; 
   $codigo_servicios_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->codigo_servicios_1))
          {
              foreach ($this->codigo_servicios_1 as $tmp_codigo_servicios)
              {
                  if (trim($tmp_codigo_servicios) === trim($cadaselect[1])) { $codigo_servicios_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->codigo_servicios) === trim($cadaselect[1])) { $codigo_servicios_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($codigo_servicios_look))
          {
              $codigo_servicios_look = $this->codigo_servicios;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_codigo_servicios\" class=\"css_codigo_servicios_line\" style=\"" .  $sStyleReadLab_codigo_servicios . "\">" . $this->form_format_readonly("codigo_servicios", $this->form_encode_input($codigo_servicios_look)) . "</span><span id=\"id_read_off_codigo_servicios\" class=\"css_read_off_codigo_servicios" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_codigo_servicios . "\">";
   echo " <span id=\"idAjaxSelect_codigo_servicios\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_codigo_servicios_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_codigo_servicios\" name=\"codigo_servicios\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_codigo_servicios'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->codigo_servicios) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->codigo_servicios)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_codigo_servicios_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_codigo_servicios_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['id_portafolio']))
    {
        $this->nm_new_label['id_portafolio'] = "Servicio Médico";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $id_portafolio = $this->id_portafolio;
   $sStyleHidden_id_portafolio = '';
   if (isset($this->nmgp_cmp_hidden['id_portafolio']) && $this->nmgp_cmp_hidden['id_portafolio'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['id_portafolio']);
       $sStyleHidden_id_portafolio = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_id_portafolio = 'display: none;';
   $sStyleReadInp_id_portafolio = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['id_portafolio']) && $this->nmgp_cmp_readonly['id_portafolio'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['id_portafolio']);
       $sStyleReadLab_id_portafolio = '';
       $sStyleReadInp_id_portafolio = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['id_portafolio']) && $this->nmgp_cmp_hidden['id_portafolio'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="id_portafolio" value="<?php echo $this->form_encode_input($id_portafolio) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_id_portafolio_line" id="hidden_field_data_id_portafolio" style="<?php echo $sStyleHidden_id_portafolio; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_id_portafolio_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_id_portafolio_label" style=""><span id="id_label_id_portafolio"><?php echo $this->nm_new_label['id_portafolio']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['php_cmp_required']['id_portafolio']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['php_cmp_required']['id_portafolio'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["id_portafolio"]) &&  $this->nmgp_cmp_readonly["id_portafolio"] == "on") { 

 ?>
<input type="hidden" name="id_portafolio" value="<?php echo $this->form_encode_input($id_portafolio) . "\">" . $id_portafolio . ""; ?>
<?php } else { ?>

<?php
$aRecData['id_portafolio'] = $this->id_portafolio;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_id_portafolio']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_id_portafolio'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_id_portafolio']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_id_portafolio'] = array(); 
    }

   $old_value_id_portafolio = $this->id_portafolio;
   $old_value_convenio = $this->convenio;
   $old_value_departamento = $this->departamento;
   $old_value_ciudad = $this->ciudad;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("id_portafolio");

   $unformatted_value_id_portafolio = $this->id_portafolio;
   $unformatted_value_convenio = $this->convenio;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_ciudad = $this->ciudad;

   $nm_comando = "SELECT idarticulo, nombre FROM articulo WHERE (art_module =373 and estado=0) AND idarticulo = " . substr($this->Db->qstr($this->id_portafolio), 1, -1) . " ORDER BY nombre";

   $this->id_portafolio = $old_value_id_portafolio;
   $this->convenio = $old_value_convenio;
   $this->departamento = $old_value_departamento;
   $this->ciudad = $old_value_ciudad;

   if ('' != $this->id_portafolio)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_id_portafolio'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_id_portafolio])) ? $aLookup[0][$unformatted_value_id_portafolio] : $this->id_portafolio;
$id_portafolio_look = (isset($aLookup[0][$unformatted_value_id_portafolio])) ? $aLookup[0][$unformatted_value_id_portafolio] : $this->id_portafolio;
?>
<span id="id_read_on_id_portafolio" class="sc-ui-readonly-id_portafolio css_id_portafolio_line" style="<?php echo $sStyleReadLab_id_portafolio; ?>"><?php echo $this->form_format_readonly("id_portafolio", str_replace("<", "&lt;", $id_portafolio_look)); ?></span><span id="id_read_off_id_portafolio" class="css_read_off_id_portafolio<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_id_portafolio; ?>">
 <input class="sc-js-input scFormObjectOdd css_id_portafolio_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_id_portafolio" type=text name="id_portafolio" value="<?php echo $this->form_encode_input($id_portafolio) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['id_portafolio']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['id_portafolio']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['id_portafolio']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['id_portafolio'] = $this->id_portafolio;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_id_portafolio']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_id_portafolio'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_id_portafolio']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_id_portafolio'] = array(); 
    }

   $old_value_id_portafolio = $this->id_portafolio;
   $old_value_convenio = $this->convenio;
   $old_value_departamento = $this->departamento;
   $old_value_ciudad = $this->ciudad;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("id_portafolio");

   $unformatted_value_id_portafolio = $this->id_portafolio;
   $unformatted_value_convenio = $this->convenio;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_ciudad = $this->ciudad;

   $nm_comando = "SELECT idarticulo, nombre FROM articulo WHERE (art_module =373 and estado=0) AND idarticulo = " . substr($this->Db->qstr($this->id_portafolio), 1, -1) . " ORDER BY nombre";

   $this->id_portafolio = $old_value_id_portafolio;
   $this->convenio = $old_value_convenio;
   $this->departamento = $old_value_departamento;
   $this->ciudad = $old_value_ciudad;

   if ('' != $this->id_portafolio)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_id_portafolio'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_id_portafolio])) ? $aLookup[0][$unformatted_value_id_portafolio] : '';
$id_portafolio_look = (isset($aLookup[0][$unformatted_value_id_portafolio])) ? $aLookup[0][$unformatted_value_id_portafolio] : '';
?>
<input type="text" id="id_ac_id_portafolio" name="id_portafolio_autocomp" class="scFormObjectOdd sc-ui-autocomp-id_portafolio css_id_portafolio_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="30" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['id_portafolio']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['id_portafolio']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['id_portafolio']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_id_portafolio_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_id_portafolio_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_id_portafolio_dumb = ('' == $sStyleHidden_id_portafolio) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_id_portafolio_dumb" style="<?php echo $sStyleHidden_id_portafolio_dumb; ?>"></TD>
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
   if (!isset($this->nm_new_label['finalidad_consulta']))
   {
       $this->nm_new_label['finalidad_consulta'] = "Finalidad de la Consulta";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $finalidad_consulta = $this->finalidad_consulta;
   $sStyleHidden_finalidad_consulta = '';
   if (isset($this->nmgp_cmp_hidden['finalidad_consulta']) && $this->nmgp_cmp_hidden['finalidad_consulta'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['finalidad_consulta']);
       $sStyleHidden_finalidad_consulta = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_finalidad_consulta = 'display: none;';
   $sStyleReadInp_finalidad_consulta = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['finalidad_consulta']) && $this->nmgp_cmp_readonly['finalidad_consulta'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['finalidad_consulta']);
       $sStyleReadLab_finalidad_consulta = '';
       $sStyleReadInp_finalidad_consulta = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['finalidad_consulta']) && $this->nmgp_cmp_hidden['finalidad_consulta'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="finalidad_consulta" value="<?php echo $this->form_encode_input($this->finalidad_consulta) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_finalidad_consulta_line" id="hidden_field_data_finalidad_consulta" style="<?php echo $sStyleHidden_finalidad_consulta; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_finalidad_consulta_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_finalidad_consulta_label" style=""><span id="id_label_finalidad_consulta"><?php echo $this->nm_new_label['finalidad_consulta']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['php_cmp_required']['finalidad_consulta']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['php_cmp_required']['finalidad_consulta'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["finalidad_consulta"]) &&  $this->nmgp_cmp_readonly["finalidad_consulta"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_finalidad_consulta']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_finalidad_consulta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_finalidad_consulta']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_finalidad_consulta'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_finalidad_consulta']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_finalidad_consulta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_finalidad_consulta']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_finalidad_consulta'] = array(); 
    }

   $old_value_id_portafolio = $this->id_portafolio;
   $old_value_convenio = $this->convenio;
   $old_value_departamento = $this->departamento;
   $old_value_ciudad = $this->ciudad;
   $this->nm_tira_formatacao();


   $unformatted_value_id_portafolio = $this->id_portafolio;
   $unformatted_value_convenio = $this->convenio;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_ciudad = $this->ciudad;

   $lab_tipo_consulta_val_str = "''";
   if (!empty($this->lab_tipo_consulta))
   {
       if (is_array($this->lab_tipo_consulta))
       {
           $Tmp_array = $this->lab_tipo_consulta;
       }
       else
       {
           $Tmp_array = explode(";", $this->lab_tipo_consulta);
       }
       $lab_tipo_consulta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lab_tipo_consulta_val_str)
          {
             $lab_tipo_consulta_val_str .= ", ";
          }
          $lab_tipo_consulta_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $lab_aptitud_especifica_val_str = "''";
   if (!empty($this->lab_aptitud_especifica))
   {
       if (is_array($this->lab_aptitud_especifica))
       {
           $Tmp_array = $this->lab_aptitud_especifica;
       }
       else
       {
           $Tmp_array = explode(";", $this->lab_aptitud_especifica);
       }
       $lab_aptitud_especifica_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lab_aptitud_especifica_val_str)
          {
             $lab_aptitud_especifica_val_str .= ", ";
          }
          $lab_aptitud_especifica_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $lab_paraclinicos_val_str = "''";
   if (!empty($this->lab_paraclinicos))
   {
       if (is_array($this->lab_paraclinicos))
       {
           $Tmp_array = $this->lab_paraclinicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->lab_paraclinicos);
       }
       $lab_paraclinicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lab_paraclinicos_val_str)
          {
             $lab_paraclinicos_val_str .= ", ";
          }
          $lab_paraclinicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_finalidadconsulta, finalidad  FROM gs_list_finalidadconsulta  ORDER BY id_finalidadconsulta";

   $this->id_portafolio = $old_value_id_portafolio;
   $this->convenio = $old_value_convenio;
   $this->departamento = $old_value_departamento;
   $this->ciudad = $old_value_ciudad;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_finalidad_consulta'][] = $rs->fields[0];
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
   $finalidad_consulta_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->finalidad_consulta_1))
          {
              foreach ($this->finalidad_consulta_1 as $tmp_finalidad_consulta)
              {
                  if (trim($tmp_finalidad_consulta) === trim($cadaselect[1])) { $finalidad_consulta_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->finalidad_consulta) === trim($cadaselect[1])) { $finalidad_consulta_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="finalidad_consulta" value="<?php echo $this->form_encode_input($finalidad_consulta) . "\">" . $finalidad_consulta_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_finalidad_consulta();
   $x = 0 ; 
   $finalidad_consulta_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->finalidad_consulta_1))
          {
              foreach ($this->finalidad_consulta_1 as $tmp_finalidad_consulta)
              {
                  if (trim($tmp_finalidad_consulta) === trim($cadaselect[1])) { $finalidad_consulta_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->finalidad_consulta) === trim($cadaselect[1])) { $finalidad_consulta_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($finalidad_consulta_look))
          {
              $finalidad_consulta_look = $this->finalidad_consulta;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_finalidad_consulta\" class=\"css_finalidad_consulta_line\" style=\"" .  $sStyleReadLab_finalidad_consulta . "\">" . $this->form_format_readonly("finalidad_consulta", $this->form_encode_input($finalidad_consulta_look)) . "</span><span id=\"id_read_off_finalidad_consulta\" class=\"css_read_off_finalidad_consulta" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_finalidad_consulta . "\">";
   echo " <span id=\"idAjaxSelect_finalidad_consulta\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_finalidad_consulta_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_finalidad_consulta\" name=\"finalidad_consulta\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_finalidad_consulta'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->finalidad_consulta) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->finalidad_consulta)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_finalidad_consulta_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_finalidad_consulta_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['causa_externa']))
   {
       $this->nm_new_label['causa_externa'] = "Causa Externa";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $causa_externa = $this->causa_externa;
   $sStyleHidden_causa_externa = '';
   if (isset($this->nmgp_cmp_hidden['causa_externa']) && $this->nmgp_cmp_hidden['causa_externa'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['causa_externa']);
       $sStyleHidden_causa_externa = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_causa_externa = 'display: none;';
   $sStyleReadInp_causa_externa = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['causa_externa']) && $this->nmgp_cmp_readonly['causa_externa'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['causa_externa']);
       $sStyleReadLab_causa_externa = '';
       $sStyleReadInp_causa_externa = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['causa_externa']) && $this->nmgp_cmp_hidden['causa_externa'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="causa_externa" value="<?php echo $this->form_encode_input($this->causa_externa) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_causa_externa_line" id="hidden_field_data_causa_externa" style="<?php echo $sStyleHidden_causa_externa; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_causa_externa_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_causa_externa_label" style=""><span id="id_label_causa_externa"><?php echo $this->nm_new_label['causa_externa']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['php_cmp_required']['causa_externa']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['php_cmp_required']['causa_externa'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["causa_externa"]) &&  $this->nmgp_cmp_readonly["causa_externa"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_causa_externa']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_causa_externa'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_causa_externa']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_causa_externa'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_causa_externa']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_causa_externa'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_causa_externa']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_causa_externa'] = array(); 
    }

   $old_value_id_portafolio = $this->id_portafolio;
   $old_value_convenio = $this->convenio;
   $old_value_departamento = $this->departamento;
   $old_value_ciudad = $this->ciudad;
   $this->nm_tira_formatacao();


   $unformatted_value_id_portafolio = $this->id_portafolio;
   $unformatted_value_convenio = $this->convenio;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_ciudad = $this->ciudad;

   $nm_comando = "SELECT id_causaexternas, causa_externa  FROM gs_list_causaexterna  WHERE ver_2 = 1 ORDER BY id_causaexternas";

   $this->id_portafolio = $old_value_id_portafolio;
   $this->convenio = $old_value_convenio;
   $this->departamento = $old_value_departamento;
   $this->ciudad = $old_value_ciudad;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_causa_externa'][] = $rs->fields[0];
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
   $causa_externa_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->causa_externa_1))
          {
              foreach ($this->causa_externa_1 as $tmp_causa_externa)
              {
                  if (trim($tmp_causa_externa) === trim($cadaselect[1])) { $causa_externa_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->causa_externa) === trim($cadaselect[1])) { $causa_externa_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="causa_externa" value="<?php echo $this->form_encode_input($causa_externa) . "\">" . $causa_externa_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_causa_externa();
   $x = 0 ; 
   $causa_externa_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->causa_externa_1))
          {
              foreach ($this->causa_externa_1 as $tmp_causa_externa)
              {
                  if (trim($tmp_causa_externa) === trim($cadaselect[1])) { $causa_externa_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->causa_externa) === trim($cadaselect[1])) { $causa_externa_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($causa_externa_look))
          {
              $causa_externa_look = $this->causa_externa;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_causa_externa\" class=\"css_causa_externa_line\" style=\"" .  $sStyleReadLab_causa_externa . "\">" . $this->form_format_readonly("causa_externa", $this->form_encode_input($causa_externa_look)) . "</span><span id=\"id_read_off_causa_externa\" class=\"css_read_off_causa_externa" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_causa_externa . "\">";
   echo " <span id=\"idAjaxSelect_causa_externa\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_causa_externa_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_causa_externa\" name=\"causa_externa\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_causa_externa'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->causa_externa) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->causa_externa)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_causa_externa_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_causa_externa_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['convenio']))
    {
        $this->nm_new_label['convenio'] = "Convenio";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $convenio = $this->convenio;
   $sStyleHidden_convenio = '';
   if (isset($this->nmgp_cmp_hidden['convenio']) && $this->nmgp_cmp_hidden['convenio'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['convenio']);
       $sStyleHidden_convenio = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_convenio = 'display: none;';
   $sStyleReadInp_convenio = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['convenio']) && $this->nmgp_cmp_readonly['convenio'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['convenio']);
       $sStyleReadLab_convenio = '';
       $sStyleReadInp_convenio = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['convenio']) && $this->nmgp_cmp_hidden['convenio'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="convenio" value="<?php echo $this->form_encode_input($convenio) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_convenio_line" id="hidden_field_data_convenio" style="<?php echo $sStyleHidden_convenio; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_convenio_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_convenio_label" style=""><span id="id_label_convenio"><?php echo $this->nm_new_label['convenio']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['php_cmp_required']['convenio']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['php_cmp_required']['convenio'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["convenio"]) &&  $this->nmgp_cmp_readonly["convenio"] == "on") { 

 ?>
<input type="hidden" name="convenio" value="<?php echo $this->form_encode_input($convenio) . "\">" . $convenio . ""; ?>
<?php } else { ?>

<?php
$aRecData['convenio'] = $this->convenio;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_convenio']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_convenio'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_convenio']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_convenio'] = array(); 
    }

   $old_value_id_portafolio = $this->id_portafolio;
   $old_value_convenio = $this->convenio;
   $old_value_departamento = $this->departamento;
   $old_value_ciudad = $this->ciudad;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("convenio");

   $unformatted_value_id_portafolio = $this->id_portafolio;
   $unformatted_value_convenio = $this->convenio;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_ciudad = $this->ciudad;

   $lab_tipo_consulta_val_str = "''";
   if (!empty($this->lab_tipo_consulta))
   {
       if (is_array($this->lab_tipo_consulta))
       {
           $Tmp_array = $this->lab_tipo_consulta;
       }
       else
       {
           $Tmp_array = explode(";", $this->lab_tipo_consulta);
       }
       $lab_tipo_consulta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lab_tipo_consulta_val_str)
          {
             $lab_tipo_consulta_val_str .= ", ";
          }
          $lab_tipo_consulta_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $lab_aptitud_especifica_val_str = "''";
   if (!empty($this->lab_aptitud_especifica))
   {
       if (is_array($this->lab_aptitud_especifica))
       {
           $Tmp_array = $this->lab_aptitud_especifica;
       }
       else
       {
           $Tmp_array = explode(";", $this->lab_aptitud_especifica);
       }
       $lab_aptitud_especifica_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lab_aptitud_especifica_val_str)
          {
             $lab_aptitud_especifica_val_str .= ", ";
          }
          $lab_aptitud_especifica_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $lab_paraclinicos_val_str = "''";
   if (!empty($this->lab_paraclinicos))
   {
       if (is_array($this->lab_paraclinicos))
       {
           $Tmp_array = $this->lab_paraclinicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->lab_paraclinicos);
       }
       $lab_paraclinicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lab_paraclinicos_val_str)
          {
             $lab_paraclinicos_val_str .= ", ";
          }
          $lab_paraclinicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_cliente, razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->convenio), 1, -1) . " ORDER BY razon_social";

   $this->id_portafolio = $old_value_id_portafolio;
   $this->convenio = $old_value_convenio;
   $this->departamento = $old_value_departamento;
   $this->ciudad = $old_value_ciudad;

   if ('' != $this->convenio)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_convenio'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_convenio])) ? $aLookup[0][$unformatted_value_convenio] : $this->convenio;
$convenio_look = (isset($aLookup[0][$unformatted_value_convenio])) ? $aLookup[0][$unformatted_value_convenio] : $this->convenio;
?>
<span id="id_read_on_convenio" class="sc-ui-readonly-convenio css_convenio_line" style="<?php echo $sStyleReadLab_convenio; ?>"><?php echo $this->form_format_readonly("convenio", str_replace("<", "&lt;", $convenio_look)); ?></span><span id="id_read_off_convenio" class="css_read_off_convenio<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_convenio; ?>">
 <input class="sc-js-input scFormObjectOdd css_convenio_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_convenio" type=text name="convenio" value="<?php echo $this->form_encode_input($convenio) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['convenio']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['convenio']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['convenio']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['convenio'] = $this->convenio;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_convenio']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_convenio'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_convenio']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_convenio'] = array(); 
    }

   $old_value_id_portafolio = $this->id_portafolio;
   $old_value_convenio = $this->convenio;
   $old_value_departamento = $this->departamento;
   $old_value_ciudad = $this->ciudad;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("convenio");

   $unformatted_value_id_portafolio = $this->id_portafolio;
   $unformatted_value_convenio = $this->convenio;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_ciudad = $this->ciudad;

   $lab_tipo_consulta_val_str = "''";
   if (!empty($this->lab_tipo_consulta))
   {
       if (is_array($this->lab_tipo_consulta))
       {
           $Tmp_array = $this->lab_tipo_consulta;
       }
       else
       {
           $Tmp_array = explode(";", $this->lab_tipo_consulta);
       }
       $lab_tipo_consulta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lab_tipo_consulta_val_str)
          {
             $lab_tipo_consulta_val_str .= ", ";
          }
          $lab_tipo_consulta_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $lab_aptitud_especifica_val_str = "''";
   if (!empty($this->lab_aptitud_especifica))
   {
       if (is_array($this->lab_aptitud_especifica))
       {
           $Tmp_array = $this->lab_aptitud_especifica;
       }
       else
       {
           $Tmp_array = explode(";", $this->lab_aptitud_especifica);
       }
       $lab_aptitud_especifica_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lab_aptitud_especifica_val_str)
          {
             $lab_aptitud_especifica_val_str .= ", ";
          }
          $lab_aptitud_especifica_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $lab_paraclinicos_val_str = "''";
   if (!empty($this->lab_paraclinicos))
   {
       if (is_array($this->lab_paraclinicos))
       {
           $Tmp_array = $this->lab_paraclinicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->lab_paraclinicos);
       }
       $lab_paraclinicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lab_paraclinicos_val_str)
          {
             $lab_paraclinicos_val_str .= ", ";
          }
          $lab_paraclinicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_cliente, razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->convenio), 1, -1) . " ORDER BY razon_social";

   $this->id_portafolio = $old_value_id_portafolio;
   $this->convenio = $old_value_convenio;
   $this->departamento = $old_value_departamento;
   $this->ciudad = $old_value_ciudad;

   if ('' != $this->convenio)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_convenio'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_convenio])) ? $aLookup[0][$unformatted_value_convenio] : '';
$convenio_look = (isset($aLookup[0][$unformatted_value_convenio])) ? $aLookup[0][$unformatted_value_convenio] : '';
?>
<select id="id_ac_convenio" class="scFormObjectOdd sc-ui-autocomp-convenio css_convenio_obj"><?php if ('' != $unformatted_value_convenio) { ?><option value="<?php echo $unformatted_value_convenio ?>" selected><?php echo $sAutocompValue ?></option><?php } ?></select></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_convenio_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_convenio_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['numero_autorizacion']))
    {
        $this->nm_new_label['numero_autorizacion'] = "Numero de Autorización";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $numero_autorizacion = $this->numero_autorizacion;
   $sStyleHidden_numero_autorizacion = '';
   if (isset($this->nmgp_cmp_hidden['numero_autorizacion']) && $this->nmgp_cmp_hidden['numero_autorizacion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['numero_autorizacion']);
       $sStyleHidden_numero_autorizacion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_numero_autorizacion = 'display: none;';
   $sStyleReadInp_numero_autorizacion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['numero_autorizacion']) && $this->nmgp_cmp_readonly['numero_autorizacion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['numero_autorizacion']);
       $sStyleReadLab_numero_autorizacion = '';
       $sStyleReadInp_numero_autorizacion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['numero_autorizacion']) && $this->nmgp_cmp_hidden['numero_autorizacion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="numero_autorizacion" value="<?php echo $this->form_encode_input($numero_autorizacion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_numero_autorizacion_line" id="hidden_field_data_numero_autorizacion" style="<?php echo $sStyleHidden_numero_autorizacion; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_numero_autorizacion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_numero_autorizacion_label" style=""><span id="id_label_numero_autorizacion"><?php echo $this->nm_new_label['numero_autorizacion']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["numero_autorizacion"]) &&  $this->nmgp_cmp_readonly["numero_autorizacion"] == "on") { 

 ?>
<input type="hidden" name="numero_autorizacion" value="<?php echo $this->form_encode_input($numero_autorizacion) . "\">" . $numero_autorizacion . ""; ?>
<?php } else { ?>
<span id="id_read_on_numero_autorizacion" class="sc-ui-readonly-numero_autorizacion css_numero_autorizacion_line" style="<?php echo $sStyleReadLab_numero_autorizacion; ?>"><?php echo $this->form_format_readonly("numero_autorizacion", $this->form_encode_input($this->numero_autorizacion)); ?></span><span id="id_read_off_numero_autorizacion" class="css_read_off_numero_autorizacion<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_numero_autorizacion; ?>">
 <input class="sc-js-input scFormObjectOdd css_numero_autorizacion_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_numero_autorizacion" type=text name="numero_autorizacion" value="<?php echo $this->form_encode_input($numero_autorizacion) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_numero_autorizacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_numero_autorizacion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['tipo_usuario']))
   {
       $this->nm_new_label['tipo_usuario'] = "Tipo de usuario";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tipo_usuario = $this->tipo_usuario;
   $sStyleHidden_tipo_usuario = '';
   if (isset($this->nmgp_cmp_hidden['tipo_usuario']) && $this->nmgp_cmp_hidden['tipo_usuario'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tipo_usuario']);
       $sStyleHidden_tipo_usuario = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tipo_usuario = 'display: none;';
   $sStyleReadInp_tipo_usuario = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tipo_usuario']) && $this->nmgp_cmp_readonly['tipo_usuario'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tipo_usuario']);
       $sStyleReadLab_tipo_usuario = '';
       $sStyleReadInp_tipo_usuario = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tipo_usuario']) && $this->nmgp_cmp_hidden['tipo_usuario'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="tipo_usuario" value="<?php echo $this->form_encode_input($this->tipo_usuario) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tipo_usuario_line" id="hidden_field_data_tipo_usuario" style="<?php echo $sStyleHidden_tipo_usuario; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tipo_usuario_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tipo_usuario_label" style=""><span id="id_label_tipo_usuario"><?php echo $this->nm_new_label['tipo_usuario']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['php_cmp_required']['tipo_usuario']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['php_cmp_required']['tipo_usuario'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_usuario"]) &&  $this->nmgp_cmp_readonly["tipo_usuario"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_tipo_usuario']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_tipo_usuario'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_tipo_usuario']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_tipo_usuario'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_tipo_usuario']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_tipo_usuario'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_tipo_usuario']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_tipo_usuario'] = array(); 
    }

   $old_value_id_portafolio = $this->id_portafolio;
   $old_value_convenio = $this->convenio;
   $old_value_departamento = $this->departamento;
   $old_value_ciudad = $this->ciudad;
   $this->nm_tira_formatacao();


   $unformatted_value_id_portafolio = $this->id_portafolio;
   $unformatted_value_convenio = $this->convenio;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_ciudad = $this->ciudad;

   $lab_tipo_consulta_val_str = "''";
   if (!empty($this->lab_tipo_consulta))
   {
       if (is_array($this->lab_tipo_consulta))
       {
           $Tmp_array = $this->lab_tipo_consulta;
       }
       else
       {
           $Tmp_array = explode(";", $this->lab_tipo_consulta);
       }
       $lab_tipo_consulta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lab_tipo_consulta_val_str)
          {
             $lab_tipo_consulta_val_str .= ", ";
          }
          $lab_tipo_consulta_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $lab_aptitud_especifica_val_str = "''";
   if (!empty($this->lab_aptitud_especifica))
   {
       if (is_array($this->lab_aptitud_especifica))
       {
           $Tmp_array = $this->lab_aptitud_especifica;
       }
       else
       {
           $Tmp_array = explode(";", $this->lab_aptitud_especifica);
       }
       $lab_aptitud_especifica_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lab_aptitud_especifica_val_str)
          {
             $lab_aptitud_especifica_val_str .= ", ";
          }
          $lab_aptitud_especifica_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $lab_paraclinicos_val_str = "''";
   if (!empty($this->lab_paraclinicos))
   {
       if (is_array($this->lab_paraclinicos))
       {
           $Tmp_array = $this->lab_paraclinicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->lab_paraclinicos);
       }
       $lab_paraclinicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lab_paraclinicos_val_str)
          {
             $lab_paraclinicos_val_str .= ", ";
          }
          $lab_paraclinicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_ripstipous, tipo_usuario  FROM gs_list_tipo_usuario  ORDER BY codigo_fev";

   $this->id_portafolio = $old_value_id_portafolio;
   $this->convenio = $old_value_convenio;
   $this->departamento = $old_value_departamento;
   $this->ciudad = $old_value_ciudad;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_tipo_usuario'][] = $rs->fields[0];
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
   $tipo_usuario_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tipo_usuario_1))
          {
              foreach ($this->tipo_usuario_1 as $tmp_tipo_usuario)
              {
                  if (trim($tmp_tipo_usuario) === trim($cadaselect[1])) { $tipo_usuario_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tipo_usuario) === trim($cadaselect[1])) { $tipo_usuario_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="tipo_usuario" value="<?php echo $this->form_encode_input($tipo_usuario) . "\">" . $tipo_usuario_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_tipo_usuario();
   $x = 0 ; 
   $tipo_usuario_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tipo_usuario_1))
          {
              foreach ($this->tipo_usuario_1 as $tmp_tipo_usuario)
              {
                  if (trim($tmp_tipo_usuario) === trim($cadaselect[1])) { $tipo_usuario_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tipo_usuario) === trim($cadaselect[1])) { $tipo_usuario_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($tipo_usuario_look))
          {
              $tipo_usuario_look = $this->tipo_usuario;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_tipo_usuario\" class=\"css_tipo_usuario_line\" style=\"" .  $sStyleReadLab_tipo_usuario . "\">" . $this->form_format_readonly("tipo_usuario", $this->form_encode_input($tipo_usuario_look)) . "</span><span id=\"id_read_off_tipo_usuario\" class=\"css_read_off_tipo_usuario" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_tipo_usuario . "\">";
   echo " <span id=\"idAjaxSelect_tipo_usuario\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_tipo_usuario_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_tipo_usuario\" name=\"tipo_usuario\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_tipo_usuario'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->tipo_usuario) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->tipo_usuario)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipo_usuario_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_usuario_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['cobertura_plan_beneficios']))
   {
       $this->nm_new_label['cobertura_plan_beneficios'] = "Cobertura Plan de Beneficios";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cobertura_plan_beneficios = $this->cobertura_plan_beneficios;
   $sStyleHidden_cobertura_plan_beneficios = '';
   if (isset($this->nmgp_cmp_hidden['cobertura_plan_beneficios']) && $this->nmgp_cmp_hidden['cobertura_plan_beneficios'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cobertura_plan_beneficios']);
       $sStyleHidden_cobertura_plan_beneficios = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cobertura_plan_beneficios = 'display: none;';
   $sStyleReadInp_cobertura_plan_beneficios = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cobertura_plan_beneficios']) && $this->nmgp_cmp_readonly['cobertura_plan_beneficios'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cobertura_plan_beneficios']);
       $sStyleReadLab_cobertura_plan_beneficios = '';
       $sStyleReadInp_cobertura_plan_beneficios = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cobertura_plan_beneficios']) && $this->nmgp_cmp_hidden['cobertura_plan_beneficios'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="cobertura_plan_beneficios" value="<?php echo $this->form_encode_input($this->cobertura_plan_beneficios) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cobertura_plan_beneficios_line" id="hidden_field_data_cobertura_plan_beneficios" style="<?php echo $sStyleHidden_cobertura_plan_beneficios; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cobertura_plan_beneficios_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cobertura_plan_beneficios_label" style=""><span id="id_label_cobertura_plan_beneficios"><?php echo $this->nm_new_label['cobertura_plan_beneficios']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['php_cmp_required']['cobertura_plan_beneficios']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['php_cmp_required']['cobertura_plan_beneficios'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cobertura_plan_beneficios"]) &&  $this->nmgp_cmp_readonly["cobertura_plan_beneficios"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_cobertura_plan_beneficios']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_cobertura_plan_beneficios'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_cobertura_plan_beneficios']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_cobertura_plan_beneficios'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_cobertura_plan_beneficios']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_cobertura_plan_beneficios'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_cobertura_plan_beneficios']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_cobertura_plan_beneficios'] = array(); 
    }

   $old_value_id_portafolio = $this->id_portafolio;
   $old_value_convenio = $this->convenio;
   $old_value_departamento = $this->departamento;
   $old_value_ciudad = $this->ciudad;
   $this->nm_tira_formatacao();


   $unformatted_value_id_portafolio = $this->id_portafolio;
   $unformatted_value_convenio = $this->convenio;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_ciudad = $this->ciudad;

   $lab_tipo_consulta_val_str = "''";
   if (!empty($this->lab_tipo_consulta))
   {
       if (is_array($this->lab_tipo_consulta))
       {
           $Tmp_array = $this->lab_tipo_consulta;
       }
       else
       {
           $Tmp_array = explode(";", $this->lab_tipo_consulta);
       }
       $lab_tipo_consulta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lab_tipo_consulta_val_str)
          {
             $lab_tipo_consulta_val_str .= ", ";
          }
          $lab_tipo_consulta_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $lab_aptitud_especifica_val_str = "''";
   if (!empty($this->lab_aptitud_especifica))
   {
       if (is_array($this->lab_aptitud_especifica))
       {
           $Tmp_array = $this->lab_aptitud_especifica;
       }
       else
       {
           $Tmp_array = explode(";", $this->lab_aptitud_especifica);
       }
       $lab_aptitud_especifica_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lab_aptitud_especifica_val_str)
          {
             $lab_aptitud_especifica_val_str .= ", ";
          }
          $lab_aptitud_especifica_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $lab_paraclinicos_val_str = "''";
   if (!empty($this->lab_paraclinicos))
   {
       if (is_array($this->lab_paraclinicos))
       {
           $Tmp_array = $this->lab_paraclinicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->lab_paraclinicos);
       }
       $lab_paraclinicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lab_paraclinicos_val_str)
          {
             $lab_paraclinicos_val_str .= ", ";
          }
          $lab_paraclinicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_cobertura, cobertura  FROM gs_list_cobertura  ORDER BY id_cobertura";

   $this->id_portafolio = $old_value_id_portafolio;
   $this->convenio = $old_value_convenio;
   $this->departamento = $old_value_departamento;
   $this->ciudad = $old_value_ciudad;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_cobertura_plan_beneficios'][] = $rs->fields[0];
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
   $cobertura_plan_beneficios_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->cobertura_plan_beneficios_1))
          {
              foreach ($this->cobertura_plan_beneficios_1 as $tmp_cobertura_plan_beneficios)
              {
                  if (trim($tmp_cobertura_plan_beneficios) === trim($cadaselect[1])) { $cobertura_plan_beneficios_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->cobertura_plan_beneficios) === trim($cadaselect[1])) { $cobertura_plan_beneficios_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="cobertura_plan_beneficios" value="<?php echo $this->form_encode_input($cobertura_plan_beneficios) . "\">" . $cobertura_plan_beneficios_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_cobertura_plan_beneficios();
   $x = 0 ; 
   $cobertura_plan_beneficios_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->cobertura_plan_beneficios_1))
          {
              foreach ($this->cobertura_plan_beneficios_1 as $tmp_cobertura_plan_beneficios)
              {
                  if (trim($tmp_cobertura_plan_beneficios) === trim($cadaselect[1])) { $cobertura_plan_beneficios_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->cobertura_plan_beneficios) === trim($cadaselect[1])) { $cobertura_plan_beneficios_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($cobertura_plan_beneficios_look))
          {
              $cobertura_plan_beneficios_look = $this->cobertura_plan_beneficios;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_cobertura_plan_beneficios\" class=\"css_cobertura_plan_beneficios_line\" style=\"" .  $sStyleReadLab_cobertura_plan_beneficios . "\">" . $this->form_format_readonly("cobertura_plan_beneficios", $this->form_encode_input($cobertura_plan_beneficios_look)) . "</span><span id=\"id_read_off_cobertura_plan_beneficios\" class=\"css_read_off_cobertura_plan_beneficios" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_cobertura_plan_beneficios . "\">";
   echo " <span id=\"idAjaxSelect_cobertura_plan_beneficios\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_cobertura_plan_beneficios_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_cobertura_plan_beneficios\" name=\"cobertura_plan_beneficios\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_cobertura_plan_beneficios'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->cobertura_plan_beneficios) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->cobertura_plan_beneficios)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cobertura_plan_beneficios_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cobertura_plan_beneficios_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['numero_contrato']))
    {
        $this->nm_new_label['numero_contrato'] = "Numero Contrato";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $numero_contrato = $this->numero_contrato;
   $sStyleHidden_numero_contrato = '';
   if (isset($this->nmgp_cmp_hidden['numero_contrato']) && $this->nmgp_cmp_hidden['numero_contrato'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['numero_contrato']);
       $sStyleHidden_numero_contrato = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_numero_contrato = 'display: none;';
   $sStyleReadInp_numero_contrato = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['numero_contrato']) && $this->nmgp_cmp_readonly['numero_contrato'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['numero_contrato']);
       $sStyleReadLab_numero_contrato = '';
       $sStyleReadInp_numero_contrato = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['numero_contrato']) && $this->nmgp_cmp_hidden['numero_contrato'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="numero_contrato" value="<?php echo $this->form_encode_input($numero_contrato) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_numero_contrato_line" id="hidden_field_data_numero_contrato" style="<?php echo $sStyleHidden_numero_contrato; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_numero_contrato_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_numero_contrato_label" style=""><span id="id_label_numero_contrato"><?php echo $this->nm_new_label['numero_contrato']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["numero_contrato"]) &&  $this->nmgp_cmp_readonly["numero_contrato"] == "on") { 

 ?>
<input type="hidden" name="numero_contrato" value="<?php echo $this->form_encode_input($numero_contrato) . "\">" . $numero_contrato . ""; ?>
<?php } else { ?>
<span id="id_read_on_numero_contrato" class="sc-ui-readonly-numero_contrato css_numero_contrato_line" style="<?php echo $sStyleReadLab_numero_contrato; ?>"><?php echo $this->form_format_readonly("numero_contrato", $this->form_encode_input($this->numero_contrato)); ?></span><span id="id_read_off_numero_contrato" class="css_read_off_numero_contrato<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_numero_contrato; ?>">
 <input class="sc-js-input scFormObjectOdd css_numero_contrato_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_numero_contrato" type=text name="numero_contrato" value="<?php echo $this->form_encode_input($numero_contrato) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=50 alt="{datatype: 'text', maxLength: 50, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_numero_contrato_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_numero_contrato_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['numero_poliza']))
    {
        $this->nm_new_label['numero_poliza'] = "Numero Poliza";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $numero_poliza = $this->numero_poliza;
   $sStyleHidden_numero_poliza = '';
   if (isset($this->nmgp_cmp_hidden['numero_poliza']) && $this->nmgp_cmp_hidden['numero_poliza'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['numero_poliza']);
       $sStyleHidden_numero_poliza = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_numero_poliza = 'display: none;';
   $sStyleReadInp_numero_poliza = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['numero_poliza']) && $this->nmgp_cmp_readonly['numero_poliza'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['numero_poliza']);
       $sStyleReadLab_numero_poliza = '';
       $sStyleReadInp_numero_poliza = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['numero_poliza']) && $this->nmgp_cmp_hidden['numero_poliza'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="numero_poliza" value="<?php echo $this->form_encode_input($numero_poliza) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_numero_poliza_line" id="hidden_field_data_numero_poliza" style="<?php echo $sStyleHidden_numero_poliza; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_numero_poliza_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_numero_poliza_label" style=""><span id="id_label_numero_poliza"><?php echo $this->nm_new_label['numero_poliza']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["numero_poliza"]) &&  $this->nmgp_cmp_readonly["numero_poliza"] == "on") { 

 ?>
<input type="hidden" name="numero_poliza" value="<?php echo $this->form_encode_input($numero_poliza) . "\">" . $numero_poliza . ""; ?>
<?php } else { ?>
<span id="id_read_on_numero_poliza" class="sc-ui-readonly-numero_poliza css_numero_poliza_line" style="<?php echo $sStyleReadLab_numero_poliza; ?>"><?php echo $this->form_format_readonly("numero_poliza", $this->form_encode_input($this->numero_poliza)); ?></span><span id="id_read_off_numero_poliza" class="css_read_off_numero_poliza<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_numero_poliza; ?>">
 <input class="sc-js-input scFormObjectOdd css_numero_poliza_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_numero_poliza" type=text name="numero_poliza" value="<?php echo $this->form_encode_input($numero_poliza) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=50 alt="{datatype: 'text', maxLength: 50, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_numero_poliza_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_numero_poliza_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_numero_poliza_dumb = ('' == $sStyleHidden_numero_poliza) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_numero_poliza_dumb" style="<?php echo $sStyleHidden_numero_poliza_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_2"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_2"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_2" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">Lugar de la Consulta</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['departamento']))
    {
        $this->nm_new_label['departamento'] = "Departamento";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $departamento = $this->departamento;
   $sStyleHidden_departamento = '';
   if (isset($this->nmgp_cmp_hidden['departamento']) && $this->nmgp_cmp_hidden['departamento'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['departamento']);
       $sStyleHidden_departamento = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_departamento = 'display: none;';
   $sStyleReadInp_departamento = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['departamento']) && $this->nmgp_cmp_readonly['departamento'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['departamento']);
       $sStyleReadLab_departamento = '';
       $sStyleReadInp_departamento = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['departamento']) && $this->nmgp_cmp_hidden['departamento'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="departamento" value="<?php echo $this->form_encode_input($departamento) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_departamento_line" id="hidden_field_data_departamento" style="<?php echo $sStyleHidden_departamento; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_departamento_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_departamento_label" style=""><span id="id_label_departamento"><?php echo $this->nm_new_label['departamento']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['php_cmp_required']['departamento']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['php_cmp_required']['departamento'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["departamento"]) &&  $this->nmgp_cmp_readonly["departamento"] == "on") { 

 ?>
<input type="hidden" name="departamento" value="<?php echo $this->form_encode_input($departamento) . "\">" . $departamento . ""; ?>
<?php } else { ?>

<?php
$aRecData['departamento'] = $this->departamento;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_departamento']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_departamento'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_departamento']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_departamento'] = array(); 
    }

   $old_value_id_portafolio = $this->id_portafolio;
   $old_value_convenio = $this->convenio;
   $old_value_departamento = $this->departamento;
   $old_value_ciudad = $this->ciudad;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("departamento");

   $unformatted_value_id_portafolio = $this->id_portafolio;
   $unformatted_value_convenio = $this->convenio;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_ciudad = $this->ciudad;

   $lab_tipo_consulta_val_str = "''";
   if (!empty($this->lab_tipo_consulta))
   {
       if (is_array($this->lab_tipo_consulta))
       {
           $Tmp_array = $this->lab_tipo_consulta;
       }
       else
       {
           $Tmp_array = explode(";", $this->lab_tipo_consulta);
       }
       $lab_tipo_consulta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lab_tipo_consulta_val_str)
          {
             $lab_tipo_consulta_val_str .= ", ";
          }
          $lab_tipo_consulta_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $lab_aptitud_especifica_val_str = "''";
   if (!empty($this->lab_aptitud_especifica))
   {
       if (is_array($this->lab_aptitud_especifica))
       {
           $Tmp_array = $this->lab_aptitud_especifica;
       }
       else
       {
           $Tmp_array = explode(";", $this->lab_aptitud_especifica);
       }
       $lab_aptitud_especifica_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lab_aptitud_especifica_val_str)
          {
             $lab_aptitud_especifica_val_str .= ", ";
          }
          $lab_aptitud_especifica_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $lab_paraclinicos_val_str = "''";
   if (!empty($this->lab_paraclinicos))
   {
       if (is_array($this->lab_paraclinicos))
       {
           $Tmp_array = $this->lab_paraclinicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->lab_paraclinicos);
       }
       $lab_paraclinicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lab_paraclinicos_val_str)
          {
             $lab_paraclinicos_val_str .= ", ";
          }
          $lab_paraclinicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT iddepartamento, nombre FROM departamento WHERE iddepartamento = " . substr($this->Db->qstr($this->departamento), 1, -1) . " ORDER BY nombre";

   $this->id_portafolio = $old_value_id_portafolio;
   $this->convenio = $old_value_convenio;
   $this->departamento = $old_value_departamento;
   $this->ciudad = $old_value_ciudad;

   if ('' != $this->departamento)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_departamento'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_departamento])) ? $aLookup[0][$unformatted_value_departamento] : $this->departamento;
$departamento_look = (isset($aLookup[0][$unformatted_value_departamento])) ? $aLookup[0][$unformatted_value_departamento] : $this->departamento;
?>
<span id="id_read_on_departamento" class="sc-ui-readonly-departamento css_departamento_line" style="<?php echo $sStyleReadLab_departamento; ?>"><?php echo $this->form_format_readonly("departamento", str_replace("<", "&lt;", $departamento_look)); ?></span><span id="id_read_off_departamento" class="css_read_off_departamento<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_departamento; ?>">
 <input class="sc-js-input scFormObjectOdd css_departamento_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_departamento" type=text name="departamento" value="<?php echo $this->form_encode_input($departamento) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['departamento']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['departamento']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['departamento']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['departamento'] = $this->departamento;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_departamento']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_departamento'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_departamento']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_departamento'] = array(); 
    }

   $old_value_id_portafolio = $this->id_portafolio;
   $old_value_convenio = $this->convenio;
   $old_value_departamento = $this->departamento;
   $old_value_ciudad = $this->ciudad;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("departamento");

   $unformatted_value_id_portafolio = $this->id_portafolio;
   $unformatted_value_convenio = $this->convenio;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_ciudad = $this->ciudad;

   $lab_tipo_consulta_val_str = "''";
   if (!empty($this->lab_tipo_consulta))
   {
       if (is_array($this->lab_tipo_consulta))
       {
           $Tmp_array = $this->lab_tipo_consulta;
       }
       else
       {
           $Tmp_array = explode(";", $this->lab_tipo_consulta);
       }
       $lab_tipo_consulta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lab_tipo_consulta_val_str)
          {
             $lab_tipo_consulta_val_str .= ", ";
          }
          $lab_tipo_consulta_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $lab_aptitud_especifica_val_str = "''";
   if (!empty($this->lab_aptitud_especifica))
   {
       if (is_array($this->lab_aptitud_especifica))
       {
           $Tmp_array = $this->lab_aptitud_especifica;
       }
       else
       {
           $Tmp_array = explode(";", $this->lab_aptitud_especifica);
       }
       $lab_aptitud_especifica_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lab_aptitud_especifica_val_str)
          {
             $lab_aptitud_especifica_val_str .= ", ";
          }
          $lab_aptitud_especifica_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $lab_paraclinicos_val_str = "''";
   if (!empty($this->lab_paraclinicos))
   {
       if (is_array($this->lab_paraclinicos))
       {
           $Tmp_array = $this->lab_paraclinicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->lab_paraclinicos);
       }
       $lab_paraclinicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lab_paraclinicos_val_str)
          {
             $lab_paraclinicos_val_str .= ", ";
          }
          $lab_paraclinicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT iddepartamento, nombre FROM departamento WHERE iddepartamento = " . substr($this->Db->qstr($this->departamento), 1, -1) . " ORDER BY nombre";

   $this->id_portafolio = $old_value_id_portafolio;
   $this->convenio = $old_value_convenio;
   $this->departamento = $old_value_departamento;
   $this->ciudad = $old_value_ciudad;

   if ('' != $this->departamento)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_departamento'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_departamento])) ? $aLookup[0][$unformatted_value_departamento] : '';
$departamento_look = (isset($aLookup[0][$unformatted_value_departamento])) ? $aLookup[0][$unformatted_value_departamento] : '';
?>
<input type="text" id="id_ac_departamento" name="departamento_autocomp" class="scFormObjectOdd sc-ui-autocomp-departamento css_departamento_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="30" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['departamento']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['departamento']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['departamento']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_departamento_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_departamento_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ciudad']))
    {
        $this->nm_new_label['ciudad'] = "Ciudad";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ciudad = $this->ciudad;
   $sStyleHidden_ciudad = '';
   if (isset($this->nmgp_cmp_hidden['ciudad']) && $this->nmgp_cmp_hidden['ciudad'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ciudad']);
       $sStyleHidden_ciudad = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ciudad = 'display: none;';
   $sStyleReadInp_ciudad = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ciudad']) && $this->nmgp_cmp_readonly['ciudad'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ciudad']);
       $sStyleReadLab_ciudad = '';
       $sStyleReadInp_ciudad = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ciudad']) && $this->nmgp_cmp_hidden['ciudad'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ciudad" value="<?php echo $this->form_encode_input($ciudad) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ciudad_line" id="hidden_field_data_ciudad" style="<?php echo $sStyleHidden_ciudad; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ciudad_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ciudad_label" style=""><span id="id_label_ciudad"><?php echo $this->nm_new_label['ciudad']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['php_cmp_required']['ciudad']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['php_cmp_required']['ciudad'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ciudad"]) &&  $this->nmgp_cmp_readonly["ciudad"] == "on") { 

 ?>
<input type="hidden" name="ciudad" value="<?php echo $this->form_encode_input($ciudad) . "\">" . $ciudad . ""; ?>
<?php } else { ?>

<?php
$aRecData['ciudad'] = $this->ciudad;
$aLookup = array();
if ($this->departamento != "")
{ 
   $this->nm_clear_val("departamento");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_ciudad']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_ciudad'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_ciudad']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_ciudad'] = array(); 
    }

   $old_value_id_portafolio = $this->id_portafolio;
   $old_value_convenio = $this->convenio;
   $old_value_departamento = $this->departamento;
   $old_value_ciudad = $this->ciudad;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("ciudad");

   $unformatted_value_id_portafolio = $this->id_portafolio;
   $unformatted_value_convenio = $this->convenio;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_ciudad = $this->ciudad;

   $nm_comando = "SELECT idmunicipios, nombremunicipio FROM municipio WHERE (iddepartamento = $this->departamento) AND idmunicipios = " . substr($this->Db->qstr($this->ciudad), 1, -1) . " ORDER BY nombremunicipio";

   $this->id_portafolio = $old_value_id_portafolio;
   $this->convenio = $old_value_convenio;
   $this->departamento = $old_value_departamento;
   $this->ciudad = $old_value_ciudad;

   if ('' != $this->ciudad)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_ciudad'][] = $rs->fields[0];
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
} 
$sAutocompValue = (isset($aLookup[0][$unformatted_value_ciudad])) ? $aLookup[0][$unformatted_value_ciudad] : $this->ciudad;
$ciudad_look = (isset($aLookup[0][$unformatted_value_ciudad])) ? $aLookup[0][$unformatted_value_ciudad] : $this->ciudad;
?>
<span id="id_read_on_ciudad" class="sc-ui-readonly-ciudad css_ciudad_line" style="<?php echo $sStyleReadLab_ciudad; ?>"><?php echo $this->form_format_readonly("ciudad", str_replace("<", "&lt;", $ciudad_look)); ?></span><span id="id_read_off_ciudad" class="css_read_off_ciudad<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_ciudad; ?>">
 <input class="sc-js-input scFormObjectOdd css_ciudad_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_ciudad" type=text name="ciudad" value="<?php echo $this->form_encode_input($ciudad) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 20, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['ciudad']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['ciudad']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['ciudad']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['ciudad'] = $this->ciudad;
$aLookup = array();
if ($this->departamento != "")
{ 
   $this->nm_clear_val("departamento");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_ciudad']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_ciudad'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_ciudad']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_ciudad'] = array(); 
    }

   $old_value_id_portafolio = $this->id_portafolio;
   $old_value_convenio = $this->convenio;
   $old_value_departamento = $this->departamento;
   $old_value_ciudad = $this->ciudad;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("ciudad");

   $unformatted_value_id_portafolio = $this->id_portafolio;
   $unformatted_value_convenio = $this->convenio;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_ciudad = $this->ciudad;

   $nm_comando = "SELECT idmunicipios, nombremunicipio FROM municipio WHERE (iddepartamento = $this->departamento) AND idmunicipios = " . substr($this->Db->qstr($this->ciudad), 1, -1) . " ORDER BY nombremunicipio";

   $this->id_portafolio = $old_value_id_portafolio;
   $this->convenio = $old_value_convenio;
   $this->departamento = $old_value_departamento;
   $this->ciudad = $old_value_ciudad;

   if ('' != $this->ciudad)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_ciudad'][] = $rs->fields[0];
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
} 
$sAutocompValue = (isset($aLookup[0][$unformatted_value_ciudad])) ? $aLookup[0][$unformatted_value_ciudad] : '';
$ciudad_look = (isset($aLookup[0][$unformatted_value_ciudad])) ? $aLookup[0][$unformatted_value_ciudad] : '';
?>
<input type="text" id="id_ac_ciudad" name="ciudad_autocomp" class="scFormObjectOdd sc-ui-autocomp-ciudad css_ciudad_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="30" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 20, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['ciudad']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['ciudad']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['ciudad']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ciudad_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ciudad_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_ciudad_dumb = ('' == $sStyleHidden_ciudad) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_ciudad_dumb" style="<?php echo $sStyleHidden_ciudad_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont">Información del Acompañante</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['nombre_ac']))
    {
        $this->nm_new_label['nombre_ac'] = "Nombre Acompañante";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $nombre_ac = $this->nombre_ac;
   $sStyleHidden_nombre_ac = '';
   if (isset($this->nmgp_cmp_hidden['nombre_ac']) && $this->nmgp_cmp_hidden['nombre_ac'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['nombre_ac']);
       $sStyleHidden_nombre_ac = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_nombre_ac = 'display: none;';
   $sStyleReadInp_nombre_ac = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['nombre_ac']) && $this->nmgp_cmp_readonly['nombre_ac'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['nombre_ac']);
       $sStyleReadLab_nombre_ac = '';
       $sStyleReadInp_nombre_ac = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['nombre_ac']) && $this->nmgp_cmp_hidden['nombre_ac'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="nombre_ac" value="<?php echo $this->form_encode_input($nombre_ac) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_nombre_ac_line" id="hidden_field_data_nombre_ac" style="<?php echo $sStyleHidden_nombre_ac; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_nombre_ac_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_nombre_ac_label" style=""><span id="id_label_nombre_ac"><?php echo $this->nm_new_label['nombre_ac']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['php_cmp_required']['nombre_ac']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['php_cmp_required']['nombre_ac'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["nombre_ac"]) &&  $this->nmgp_cmp_readonly["nombre_ac"] == "on") { 

 ?>
<input type="hidden" name="nombre_ac" value="<?php echo $this->form_encode_input($nombre_ac) . "\">" . $nombre_ac . ""; ?>
<?php } else { ?>
<span id="id_read_on_nombre_ac" class="sc-ui-readonly-nombre_ac css_nombre_ac_line" style="<?php echo $sStyleReadLab_nombre_ac; ?>"><?php echo $this->form_format_readonly("nombre_ac", $this->form_encode_input($this->nombre_ac)); ?></span><span id="id_read_off_nombre_ac" class="css_read_off_nombre_ac<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_nombre_ac; ?>">
 <input class="sc-js-input scFormObjectOdd css_nombre_ac_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_nombre_ac" type=text name="nombre_ac" value="<?php echo $this->form_encode_input($nombre_ac) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=40"; } ?> maxlength=40 alt="{datatype: 'text', maxLength: 40, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_nombre_ac_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_nombre_ac_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['parentesco_ac']))
    {
        $this->nm_new_label['parentesco_ac'] = "Parentesco";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $parentesco_ac = $this->parentesco_ac;
   $sStyleHidden_parentesco_ac = '';
   if (isset($this->nmgp_cmp_hidden['parentesco_ac']) && $this->nmgp_cmp_hidden['parentesco_ac'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['parentesco_ac']);
       $sStyleHidden_parentesco_ac = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_parentesco_ac = 'display: none;';
   $sStyleReadInp_parentesco_ac = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['parentesco_ac']) && $this->nmgp_cmp_readonly['parentesco_ac'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['parentesco_ac']);
       $sStyleReadLab_parentesco_ac = '';
       $sStyleReadInp_parentesco_ac = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['parentesco_ac']) && $this->nmgp_cmp_hidden['parentesco_ac'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="parentesco_ac" value="<?php echo $this->form_encode_input($parentesco_ac) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_parentesco_ac_line" id="hidden_field_data_parentesco_ac" style="<?php echo $sStyleHidden_parentesco_ac; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_parentesco_ac_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_parentesco_ac_label" style=""><span id="id_label_parentesco_ac"><?php echo $this->nm_new_label['parentesco_ac']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['php_cmp_required']['parentesco_ac']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['php_cmp_required']['parentesco_ac'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["parentesco_ac"]) &&  $this->nmgp_cmp_readonly["parentesco_ac"] == "on") { 

 ?>
<input type="hidden" name="parentesco_ac" value="<?php echo $this->form_encode_input($parentesco_ac) . "\">" . $parentesco_ac . ""; ?>
<?php } else { ?>
<span id="id_read_on_parentesco_ac" class="sc-ui-readonly-parentesco_ac css_parentesco_ac_line" style="<?php echo $sStyleReadLab_parentesco_ac; ?>"><?php echo $this->form_format_readonly("parentesco_ac", $this->form_encode_input($this->parentesco_ac)); ?></span><span id="id_read_off_parentesco_ac" class="css_read_off_parentesco_ac<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_parentesco_ac; ?>">
 <input class="sc-js-input scFormObjectOdd css_parentesco_ac_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_parentesco_ac" type=text name="parentesco_ac" value="<?php echo $this->form_encode_input($parentesco_ac) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_parentesco_ac_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_parentesco_ac_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['responsable_ac']))
    {
        $this->nm_new_label['responsable_ac'] = "Responsable del paciente";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $responsable_ac = $this->responsable_ac;
   $sStyleHidden_responsable_ac = '';
   if (isset($this->nmgp_cmp_hidden['responsable_ac']) && $this->nmgp_cmp_hidden['responsable_ac'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['responsable_ac']);
       $sStyleHidden_responsable_ac = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_responsable_ac = 'display: none;';
   $sStyleReadInp_responsable_ac = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['responsable_ac']) && $this->nmgp_cmp_readonly['responsable_ac'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['responsable_ac']);
       $sStyleReadLab_responsable_ac = '';
       $sStyleReadInp_responsable_ac = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['responsable_ac']) && $this->nmgp_cmp_hidden['responsable_ac'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="responsable_ac" value="<?php echo $this->form_encode_input($responsable_ac) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_responsable_ac_line" id="hidden_field_data_responsable_ac" style="<?php echo $sStyleHidden_responsable_ac; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_responsable_ac_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_responsable_ac_label" style=""><span id="id_label_responsable_ac"><?php echo $this->nm_new_label['responsable_ac']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['php_cmp_required']['responsable_ac']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['php_cmp_required']['responsable_ac'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["responsable_ac"]) &&  $this->nmgp_cmp_readonly["responsable_ac"] == "on") { 

 if ("1" == $this->responsable_ac) { $responsable_ac_look = "SI";} 
 if ("2" == $this->responsable_ac) { $responsable_ac_look = "NO";} 
?>
<input type="hidden" name="responsable_ac" value="<?php echo $this->form_encode_input($responsable_ac) . "\">" . $responsable_ac_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->responsable_ac) { $responsable_ac_look = "SI";} 
 if ("2" == $this->responsable_ac) { $responsable_ac_look = "NO";} 
?>
<span id="id_read_on_responsable_ac"  class="css_responsable_ac_line" style="<?php echo $sStyleReadLab_responsable_ac; ?>"><?php echo $this->form_format_readonly("responsable_ac", $this->form_encode_input($responsable_ac_look)); ?></span><span id="id_read_off_responsable_ac" class="css_read_off_responsable_ac css_responsable_ac_line" style="<?php echo $sStyleReadInp_responsable_ac; ?>"><div id="idAjaxRadio_responsable_ac" style="display: inline-block"  class="css_responsable_ac_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_responsable_ac_line"><?php $tempOptionId = "id-opt-responsable_ac" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-responsable_ac sc-ui-radio-responsable_ac" type=radio name="responsable_ac" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_responsable_ac'][] = '1'; ?>
<?php  if ("1" == $this->responsable_ac)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">SI</label></TD>
  <TD class="scFormDataFontOdd css_responsable_ac_line"><?php $tempOptionId = "id-opt-responsable_ac" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-responsable_ac sc-ui-radio-responsable_ac" type=radio name="responsable_ac" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_responsable_ac'][] = '2'; ?>
<?php  if ("2" == $this->responsable_ac)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">NO</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_responsable_ac_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_responsable_ac_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['telefono_ac']))
    {
        $this->nm_new_label['telefono_ac'] = "Teléfono Acompañante";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $telefono_ac = $this->telefono_ac;
   $sStyleHidden_telefono_ac = '';
   if (isset($this->nmgp_cmp_hidden['telefono_ac']) && $this->nmgp_cmp_hidden['telefono_ac'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['telefono_ac']);
       $sStyleHidden_telefono_ac = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_telefono_ac = 'display: none;';
   $sStyleReadInp_telefono_ac = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['telefono_ac']) && $this->nmgp_cmp_readonly['telefono_ac'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['telefono_ac']);
       $sStyleReadLab_telefono_ac = '';
       $sStyleReadInp_telefono_ac = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['telefono_ac']) && $this->nmgp_cmp_hidden['telefono_ac'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="telefono_ac" value="<?php echo $this->form_encode_input($telefono_ac) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_telefono_ac_line" id="hidden_field_data_telefono_ac" style="<?php echo $sStyleHidden_telefono_ac; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_telefono_ac_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_telefono_ac_label" style=""><span id="id_label_telefono_ac"><?php echo $this->nm_new_label['telefono_ac']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['php_cmp_required']['telefono_ac']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['php_cmp_required']['telefono_ac'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["telefono_ac"]) &&  $this->nmgp_cmp_readonly["telefono_ac"] == "on") { 

 ?>
<input type="hidden" name="telefono_ac" value="<?php echo $this->form_encode_input($telefono_ac) . "\">" . $telefono_ac . ""; ?>
<?php } else { ?>
<span id="id_read_on_telefono_ac" class="sc-ui-readonly-telefono_ac css_telefono_ac_line" style="<?php echo $sStyleReadLab_telefono_ac; ?>"><?php echo $this->form_format_readonly("telefono_ac", $this->form_encode_input($this->telefono_ac)); ?></span><span id="id_read_off_telefono_ac" class="css_read_off_telefono_ac<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_telefono_ac; ?>">
 <input class="sc-js-input scFormObjectOdd css_telefono_ac_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_telefono_ac" type=text name="telefono_ac" value="<?php echo $this->form_encode_input($telefono_ac) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_telefono_ac_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_telefono_ac_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['nombre_responsable']))
    {
        $this->nm_new_label['nombre_responsable'] = "Nombre Responsable";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $nombre_responsable = $this->nombre_responsable;
   $sStyleHidden_nombre_responsable = '';
   if (isset($this->nmgp_cmp_hidden['nombre_responsable']) && $this->nmgp_cmp_hidden['nombre_responsable'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['nombre_responsable']);
       $sStyleHidden_nombre_responsable = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_nombre_responsable = 'display: none;';
   $sStyleReadInp_nombre_responsable = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['nombre_responsable']) && $this->nmgp_cmp_readonly['nombre_responsable'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['nombre_responsable']);
       $sStyleReadLab_nombre_responsable = '';
       $sStyleReadInp_nombre_responsable = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['nombre_responsable']) && $this->nmgp_cmp_hidden['nombre_responsable'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="nombre_responsable" value="<?php echo $this->form_encode_input($nombre_responsable) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_nombre_responsable_line" id="hidden_field_data_nombre_responsable" style="<?php echo $sStyleHidden_nombre_responsable; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_nombre_responsable_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_nombre_responsable_label" style=""><span id="id_label_nombre_responsable"><?php echo $this->nm_new_label['nombre_responsable']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['php_cmp_required']['nombre_responsable']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['php_cmp_required']['nombre_responsable'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["nombre_responsable"]) &&  $this->nmgp_cmp_readonly["nombre_responsable"] == "on") { 

 ?>
<input type="hidden" name="nombre_responsable" value="<?php echo $this->form_encode_input($nombre_responsable) . "\">" . $nombre_responsable . ""; ?>
<?php } else { ?>
<span id="id_read_on_nombre_responsable" class="sc-ui-readonly-nombre_responsable css_nombre_responsable_line" style="<?php echo $sStyleReadLab_nombre_responsable; ?>"><?php echo $this->form_format_readonly("nombre_responsable", $this->form_encode_input($this->nombre_responsable)); ?></span><span id="id_read_off_nombre_responsable" class="css_read_off_nombre_responsable<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_nombre_responsable; ?>">
 <input class="sc-js-input scFormObjectOdd css_nombre_responsable_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_nombre_responsable" type=text name="nombre_responsable" value="<?php echo $this->form_encode_input($nombre_responsable) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=50 alt="{datatype: 'text', maxLength: 50, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_nombre_responsable_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_nombre_responsable_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['parentesco_resp']))
    {
        $this->nm_new_label['parentesco_resp'] = "Parentesco";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $parentesco_resp = $this->parentesco_resp;
   $sStyleHidden_parentesco_resp = '';
   if (isset($this->nmgp_cmp_hidden['parentesco_resp']) && $this->nmgp_cmp_hidden['parentesco_resp'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['parentesco_resp']);
       $sStyleHidden_parentesco_resp = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_parentesco_resp = 'display: none;';
   $sStyleReadInp_parentesco_resp = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['parentesco_resp']) && $this->nmgp_cmp_readonly['parentesco_resp'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['parentesco_resp']);
       $sStyleReadLab_parentesco_resp = '';
       $sStyleReadInp_parentesco_resp = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['parentesco_resp']) && $this->nmgp_cmp_hidden['parentesco_resp'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="parentesco_resp" value="<?php echo $this->form_encode_input($parentesco_resp) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_parentesco_resp_line" id="hidden_field_data_parentesco_resp" style="<?php echo $sStyleHidden_parentesco_resp; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_parentesco_resp_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_parentesco_resp_label" style=""><span id="id_label_parentesco_resp"><?php echo $this->nm_new_label['parentesco_resp']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['php_cmp_required']['parentesco_resp']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['php_cmp_required']['parentesco_resp'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["parentesco_resp"]) &&  $this->nmgp_cmp_readonly["parentesco_resp"] == "on") { 

 ?>
<input type="hidden" name="parentesco_resp" value="<?php echo $this->form_encode_input($parentesco_resp) . "\">" . $parentesco_resp . ""; ?>
<?php } else { ?>
<span id="id_read_on_parentesco_resp" class="sc-ui-readonly-parentesco_resp css_parentesco_resp_line" style="<?php echo $sStyleReadLab_parentesco_resp; ?>"><?php echo $this->form_format_readonly("parentesco_resp", $this->form_encode_input($this->parentesco_resp)); ?></span><span id="id_read_off_parentesco_resp" class="css_read_off_parentesco_resp<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_parentesco_resp; ?>">
 <input class="sc-js-input scFormObjectOdd css_parentesco_resp_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_parentesco_resp" type=text name="parentesco_resp" value="<?php echo $this->form_encode_input($parentesco_resp) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_parentesco_resp_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_parentesco_resp_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['tel_responsable']))
    {
        $this->nm_new_label['tel_responsable'] = "Teléfono";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tel_responsable = $this->tel_responsable;
   $sStyleHidden_tel_responsable = '';
   if (isset($this->nmgp_cmp_hidden['tel_responsable']) && $this->nmgp_cmp_hidden['tel_responsable'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tel_responsable']);
       $sStyleHidden_tel_responsable = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tel_responsable = 'display: none;';
   $sStyleReadInp_tel_responsable = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tel_responsable']) && $this->nmgp_cmp_readonly['tel_responsable'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tel_responsable']);
       $sStyleReadLab_tel_responsable = '';
       $sStyleReadInp_tel_responsable = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tel_responsable']) && $this->nmgp_cmp_hidden['tel_responsable'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="tel_responsable" value="<?php echo $this->form_encode_input($tel_responsable) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tel_responsable_line" id="hidden_field_data_tel_responsable" style="<?php echo $sStyleHidden_tel_responsable; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tel_responsable_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tel_responsable_label" style=""><span id="id_label_tel_responsable"><?php echo $this->nm_new_label['tel_responsable']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['php_cmp_required']['tel_responsable']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['php_cmp_required']['tel_responsable'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tel_responsable"]) &&  $this->nmgp_cmp_readonly["tel_responsable"] == "on") { 

 ?>
<input type="hidden" name="tel_responsable" value="<?php echo $this->form_encode_input($tel_responsable) . "\">" . $tel_responsable . ""; ?>
<?php } else { ?>
<span id="id_read_on_tel_responsable" class="sc-ui-readonly-tel_responsable css_tel_responsable_line" style="<?php echo $sStyleReadLab_tel_responsable; ?>"><?php echo $this->form_format_readonly("tel_responsable", $this->form_encode_input($this->tel_responsable)); ?></span><span id="id_read_off_tel_responsable" class="css_read_off_tel_responsable<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_tel_responsable; ?>">
 <input class="sc-js-input scFormObjectOdd css_tel_responsable_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_tel_responsable" type=text name="tel_responsable" value="<?php echo $this->form_encode_input($tel_responsable) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=12"; } ?> maxlength=12 alt="{datatype: 'text', maxLength: 12, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tel_responsable_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tel_responsable_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_tel_responsable_dumb = ('' == $sStyleHidden_tel_responsable) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_tel_responsable_dumb" style="<?php echo $sStyleHidden_tel_responsable_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_4"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_4"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_4" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">Medicina Laboral</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['lab_tipo_consulta']))
   {
       $this->nm_new_label['lab_tipo_consulta'] = "Propósito de la Consulta";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $lab_tipo_consulta = $this->lab_tipo_consulta;
   $sStyleHidden_lab_tipo_consulta = '';
   if (isset($this->nmgp_cmp_hidden['lab_tipo_consulta']) && $this->nmgp_cmp_hidden['lab_tipo_consulta'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['lab_tipo_consulta']);
       $sStyleHidden_lab_tipo_consulta = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_lab_tipo_consulta = 'display: none;';
   $sStyleReadInp_lab_tipo_consulta = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['lab_tipo_consulta']) && $this->nmgp_cmp_readonly['lab_tipo_consulta'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['lab_tipo_consulta']);
       $sStyleReadLab_lab_tipo_consulta = '';
       $sStyleReadInp_lab_tipo_consulta = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['lab_tipo_consulta']) && $this->nmgp_cmp_hidden['lab_tipo_consulta'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="lab_tipo_consulta" value="<?php echo $this->form_encode_input($this->lab_tipo_consulta) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->lab_tipo_consulta_1 = explode(";", trim($this->lab_tipo_consulta));
  } 
  else
  {
      if (empty($this->lab_tipo_consulta))
      {
          $this->lab_tipo_consulta_1 = array(); 
      } 
      else
      {
          $this->lab_tipo_consulta_1 = $this->lab_tipo_consulta; 
          $this->lab_tipo_consulta= ""; 
          foreach ($this->lab_tipo_consulta_1 as $cada_lab_tipo_consulta)
          {
             if (!empty($this->lab_tipo_consulta))
             {
                 $this->lab_tipo_consulta.= ";"; 
             } 
             $this->lab_tipo_consulta.= $cada_lab_tipo_consulta; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_lab_tipo_consulta_line" id="hidden_field_data_lab_tipo_consulta" style="<?php echo $sStyleHidden_lab_tipo_consulta; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_lab_tipo_consulta_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_lab_tipo_consulta_label" style=""><span id="id_label_lab_tipo_consulta"><?php echo $this->nm_new_label['lab_tipo_consulta']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["lab_tipo_consulta"]) &&  $this->nmgp_cmp_readonly["lab_tipo_consulta"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_lab_tipo_consulta']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_lab_tipo_consulta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_lab_tipo_consulta']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_lab_tipo_consulta'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_lab_tipo_consulta']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_lab_tipo_consulta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_lab_tipo_consulta']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_lab_tipo_consulta'] = array(); 
    }

   $old_value_id_portafolio = $this->id_portafolio;
   $old_value_convenio = $this->convenio;
   $old_value_departamento = $this->departamento;
   $old_value_ciudad = $this->ciudad;
   $this->nm_tira_formatacao();


   $unformatted_value_id_portafolio = $this->id_portafolio;
   $unformatted_value_convenio = $this->convenio;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_ciudad = $this->ciudad;

   $lab_tipo_consulta_val_str = "''";
   if (!empty($this->lab_tipo_consulta))
   {
       if (is_array($this->lab_tipo_consulta))
       {
           $Tmp_array = $this->lab_tipo_consulta;
       }
       else
       {
           $Tmp_array = explode(";", $this->lab_tipo_consulta);
       }
       $lab_tipo_consulta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lab_tipo_consulta_val_str)
          {
             $lab_tipo_consulta_val_str .= ", ";
          }
          $lab_tipo_consulta_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $lab_aptitud_especifica_val_str = "''";
   if (!empty($this->lab_aptitud_especifica))
   {
       if (is_array($this->lab_aptitud_especifica))
       {
           $Tmp_array = $this->lab_aptitud_especifica;
       }
       else
       {
           $Tmp_array = explode(";", $this->lab_aptitud_especifica);
       }
       $lab_aptitud_especifica_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lab_aptitud_especifica_val_str)
          {
             $lab_aptitud_especifica_val_str .= ", ";
          }
          $lab_aptitud_especifica_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $lab_paraclinicos_val_str = "''";
   if (!empty($this->lab_paraclinicos))
   {
       if (is_array($this->lab_paraclinicos))
       {
           $Tmp_array = $this->lab_paraclinicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->lab_paraclinicos);
       }
       $lab_paraclinicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lab_paraclinicos_val_str)
          {
             $lab_paraclinicos_val_str .= ", ";
          }
          $lab_paraclinicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_proposito, proposito  FROM gs_list_lab_propositoconsulta  ORDER BY id_proposito";

   $this->id_portafolio = $old_value_id_portafolio;
   $this->convenio = $old_value_convenio;
   $this->departamento = $old_value_departamento;
   $this->ciudad = $old_value_ciudad;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_lab_tipo_consulta'][] = $rs->fields[0];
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
   $lab_tipo_consulta_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->lab_tipo_consulta_1))
          {
              foreach ($this->lab_tipo_consulta_1 as $tmp_lab_tipo_consulta)
              {
                  if (trim($tmp_lab_tipo_consulta) === trim($cadaselect[1])) { $lab_tipo_consulta_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->lab_tipo_consulta) === trim($cadaselect[1])) { $lab_tipo_consulta_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="lab_tipo_consulta" value="<?php echo $this->form_encode_input($lab_tipo_consulta) . "\">" . $lab_tipo_consulta_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_lab_tipo_consulta();
   $x = 0 ; 
   $lab_tipo_consulta_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->lab_tipo_consulta_1))
          {
              foreach ($this->lab_tipo_consulta_1 as $tmp_lab_tipo_consulta)
              {
                  if (trim($tmp_lab_tipo_consulta) === trim($cadaselect[1])) { $lab_tipo_consulta_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->lab_tipo_consulta) === trim($cadaselect[1])) { $lab_tipo_consulta_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_lab_tipo_consulta\" class=\"css_lab_tipo_consulta_line\" style=\"" .  $sStyleReadLab_lab_tipo_consulta . "\">" . $this->form_format_readonly("lab_tipo_consulta", $this->form_encode_input($lab_tipo_consulta_look)) . "</span><span id=\"id_read_off_lab_tipo_consulta\" class=\"css_read_off_lab_tipo_consulta css_lab_tipo_consulta_line\" style=\"" . $sStyleReadInp_lab_tipo_consulta . "\">";
   echo "<div id=\"idAjaxCheckbox_lab_tipo_consulta\" class=\"css_lab_tipo_consulta_line\" style=\"display: inline-block\">\r\n";
   $y = 0 ; 
   echo "<table cellspacing=0 cellpadding=0 border=0>\r\n";
   echo " <tr>\r\n";
   unset($cadacheck); 
   while (!empty($todo[$x])) 
   {
          $cadacheck = explode("?#?", $todo[$x]) ; 
          if ($y == 6)
          {
              echo " </tr>\r\n";
              echo " <tr>\r\n";
              $y = 0;
          }
          echo "  <td class=\"scFormDataFontOdd  css_lab_tipo_consulta_line\">\r\n";
          $tempOptionId = "id-opt-lab_tipo_consulta-" . $x;
          echo "      <input type=checkbox id=\"" . $tempOptionId . "\" class=\"sc-ui-checkbox-lab_tipo_consulta sc-ui-checkbox-lab_tipo_consulta\" name=\"lab_tipo_consulta[]\" value=\"$cadacheck[1]\"" ; 
          foreach ($this->lab_tipo_consulta_1 as $Dados)
          {
              if ($Dados === $cadacheck[1])
              {
                  echo " checked" ; 
                  break;
              }
          }
          if (strtoupper($cadacheck[2]) == "S") 
          {
              if (empty($this->lab_tipo_consulta)) 
              {
                  echo " checked" ; 
              } 
          } 
          echo "  onClick=\"\" >" ; 
          echo "<label for=\"" . $tempOptionId . "\">" . $cadacheck[0] . "</label>";
          $x++ ; 
          $y++ ; 
          echo "  </td>\r\n";
   } 
   echo " </tr>\r\n";
   echo "</table>";
   echo "</div>\r\n";
   echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_lab_tipo_consulta_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_lab_tipo_consulta_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['lab_aptitud_especifica']))
   {
       $this->nm_new_label['lab_aptitud_especifica'] = "Aptitudes Específicas";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $lab_aptitud_especifica = $this->lab_aptitud_especifica;
   $sStyleHidden_lab_aptitud_especifica = '';
   if (isset($this->nmgp_cmp_hidden['lab_aptitud_especifica']) && $this->nmgp_cmp_hidden['lab_aptitud_especifica'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['lab_aptitud_especifica']);
       $sStyleHidden_lab_aptitud_especifica = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_lab_aptitud_especifica = 'display: none;';
   $sStyleReadInp_lab_aptitud_especifica = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['lab_aptitud_especifica']) && $this->nmgp_cmp_readonly['lab_aptitud_especifica'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['lab_aptitud_especifica']);
       $sStyleReadLab_lab_aptitud_especifica = '';
       $sStyleReadInp_lab_aptitud_especifica = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['lab_aptitud_especifica']) && $this->nmgp_cmp_hidden['lab_aptitud_especifica'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="lab_aptitud_especifica" value="<?php echo $this->form_encode_input($this->lab_aptitud_especifica) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->lab_aptitud_especifica_1 = explode(";", trim($this->lab_aptitud_especifica));
  } 
  else
  {
      if (empty($this->lab_aptitud_especifica))
      {
          $this->lab_aptitud_especifica_1 = array(); 
      } 
      else
      {
          $this->lab_aptitud_especifica_1 = $this->lab_aptitud_especifica; 
          $this->lab_aptitud_especifica= ""; 
          foreach ($this->lab_aptitud_especifica_1 as $cada_lab_aptitud_especifica)
          {
             if (!empty($this->lab_aptitud_especifica))
             {
                 $this->lab_aptitud_especifica.= ";"; 
             } 
             $this->lab_aptitud_especifica.= $cada_lab_aptitud_especifica; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_lab_aptitud_especifica_line" id="hidden_field_data_lab_aptitud_especifica" style="<?php echo $sStyleHidden_lab_aptitud_especifica; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_lab_aptitud_especifica_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_lab_aptitud_especifica_label" style=""><span id="id_label_lab_aptitud_especifica"><?php echo $this->nm_new_label['lab_aptitud_especifica']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["lab_aptitud_especifica"]) &&  $this->nmgp_cmp_readonly["lab_aptitud_especifica"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_lab_aptitud_especifica']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_lab_aptitud_especifica'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_lab_aptitud_especifica']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_lab_aptitud_especifica'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_lab_aptitud_especifica']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_lab_aptitud_especifica'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_lab_aptitud_especifica']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_lab_aptitud_especifica'] = array(); 
    }

   $old_value_id_portafolio = $this->id_portafolio;
   $old_value_convenio = $this->convenio;
   $old_value_departamento = $this->departamento;
   $old_value_ciudad = $this->ciudad;
   $this->nm_tira_formatacao();


   $unformatted_value_id_portafolio = $this->id_portafolio;
   $unformatted_value_convenio = $this->convenio;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_ciudad = $this->ciudad;

   $lab_tipo_consulta_val_str = "''";
   if (!empty($this->lab_tipo_consulta))
   {
       if (is_array($this->lab_tipo_consulta))
       {
           $Tmp_array = $this->lab_tipo_consulta;
       }
       else
       {
           $Tmp_array = explode(";", $this->lab_tipo_consulta);
       }
       $lab_tipo_consulta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lab_tipo_consulta_val_str)
          {
             $lab_tipo_consulta_val_str .= ", ";
          }
          $lab_tipo_consulta_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $lab_aptitud_especifica_val_str = "''";
   if (!empty($this->lab_aptitud_especifica))
   {
       if (is_array($this->lab_aptitud_especifica))
       {
           $Tmp_array = $this->lab_aptitud_especifica;
       }
       else
       {
           $Tmp_array = explode(";", $this->lab_aptitud_especifica);
       }
       $lab_aptitud_especifica_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lab_aptitud_especifica_val_str)
          {
             $lab_aptitud_especifica_val_str .= ", ";
          }
          $lab_aptitud_especifica_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $lab_paraclinicos_val_str = "''";
   if (!empty($this->lab_paraclinicos))
   {
       if (is_array($this->lab_paraclinicos))
       {
           $Tmp_array = $this->lab_paraclinicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->lab_paraclinicos);
       }
       $lab_paraclinicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lab_paraclinicos_val_str)
          {
             $lab_paraclinicos_val_str .= ", ";
          }
          $lab_paraclinicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_especifica, tarea  FROM gs_list_lab_aptitudespecifica  ORDER BY id_especifica";

   $this->id_portafolio = $old_value_id_portafolio;
   $this->convenio = $old_value_convenio;
   $this->departamento = $old_value_departamento;
   $this->ciudad = $old_value_ciudad;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_lab_aptitud_especifica'][] = $rs->fields[0];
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
   $lab_aptitud_especifica_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->lab_aptitud_especifica_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  $lab_aptitud_especifica_look .= $cadaselect[0] . "&nbsp;";
                  break;
              }
          }
          $x++; 
   }

?>
<input type="hidden" name="lab_aptitud_especifica" value="<?php echo $this->form_encode_input($lab_aptitud_especifica) . "\">" . $lab_aptitud_especifica_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_lab_aptitud_especifica();
   $x = 0 ; 
   $lab_aptitud_especifica_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->lab_aptitud_especifica_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  $lab_aptitud_especifica_look .= $cadaselect[0] . "<br>";
                  break;
              }
          }
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_lab_aptitud_especifica\" class=\"css_lab_aptitud_especifica_line\" style=\"" .  $sStyleReadLab_lab_aptitud_especifica . "\">" . $this->form_format_readonly("lab_aptitud_especifica", $this->form_encode_input($lab_aptitud_especifica_look)) . "</span><span id=\"id_read_off_lab_aptitud_especifica\" class=\"css_read_off_lab_aptitud_especifica css_lab_aptitud_especifica_line\" style=\"" . $sStyleReadInp_lab_aptitud_especifica . "\">";
   echo "<div id=\"idAjaxCheckbox_lab_aptitud_especifica\" class=\"css_lab_aptitud_especifica_line\" style=\"display: inline-block\">\r\n";
   $y = 0 ; 
   echo "<table cellspacing=0 cellpadding=0 border=0>\r\n";
   echo " <tr>\r\n";
   unset($cadacheck); 
   while (!empty($todo[$x])) 
   {
          $cadacheck = explode("?#?", $todo[$x]) ; 
          if ($y == 4)
          {
              echo " </tr>\r\n";
              echo " <tr>\r\n";
              $y = 0;
          }
          echo "  <td class=\"scFormDataFontOdd  css_lab_aptitud_especifica_line\">\r\n";
          $tempOptionId = "id-opt-lab_aptitud_especifica-" . $x;
          echo "      <input type=checkbox id=\"" . $tempOptionId . "\" class=\"sc-ui-checkbox-lab_aptitud_especifica sc-ui-checkbox-lab_aptitud_especifica\" name=\"lab_aptitud_especifica[]\" value=\"$cadacheck[1]\"" ; 
          foreach ($this->lab_aptitud_especifica_1 as $Dados)
          {
              if ($Dados === $cadacheck[1])
              {
                  echo " checked" ; 
                  break;
              }
          }
          if (strtoupper($cadacheck[2]) == "S") 
          {
              if (empty($this->lab_aptitud_especifica)) 
              {
                  echo " checked" ; 
              } 
          } 
          echo "  onClick=\"\" >" ; 
          echo "<label for=\"" . $tempOptionId . "\">" . $cadacheck[0] . "</label>";
          $x++ ; 
          $y++ ; 
          echo "  </td>\r\n";
   } 
   echo " </tr>\r\n";
   echo "</table>";
   echo "</div>\r\n";
   echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_lab_aptitud_especifica_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_lab_aptitud_especifica_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['lab_paraclinicos']))
   {
       $this->nm_new_label['lab_paraclinicos'] = "Paraclínicos ordenados por el cliente";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $lab_paraclinicos = $this->lab_paraclinicos;
   $sStyleHidden_lab_paraclinicos = '';
   if (isset($this->nmgp_cmp_hidden['lab_paraclinicos']) && $this->nmgp_cmp_hidden['lab_paraclinicos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['lab_paraclinicos']);
       $sStyleHidden_lab_paraclinicos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_lab_paraclinicos = 'display: none;';
   $sStyleReadInp_lab_paraclinicos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['lab_paraclinicos']) && $this->nmgp_cmp_readonly['lab_paraclinicos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['lab_paraclinicos']);
       $sStyleReadLab_lab_paraclinicos = '';
       $sStyleReadInp_lab_paraclinicos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['lab_paraclinicos']) && $this->nmgp_cmp_hidden['lab_paraclinicos'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="lab_paraclinicos" value="<?php echo $this->form_encode_input($this->lab_paraclinicos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->lab_paraclinicos_1 = explode(";", trim($this->lab_paraclinicos));
  } 
  else
  {
      if (empty($this->lab_paraclinicos))
      {
          $this->lab_paraclinicos_1 = array(); 
      } 
      else
      {
          $this->lab_paraclinicos_1 = $this->lab_paraclinicos; 
          $this->lab_paraclinicos= ""; 
          foreach ($this->lab_paraclinicos_1 as $cada_lab_paraclinicos)
          {
             if (!empty($this->lab_paraclinicos))
             {
                 $this->lab_paraclinicos.= ";"; 
             } 
             $this->lab_paraclinicos.= $cada_lab_paraclinicos; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_lab_paraclinicos_line" id="hidden_field_data_lab_paraclinicos" style="<?php echo $sStyleHidden_lab_paraclinicos; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_lab_paraclinicos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_lab_paraclinicos_label" style=""><span id="id_label_lab_paraclinicos"><?php echo $this->nm_new_label['lab_paraclinicos']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["lab_paraclinicos"]) &&  $this->nmgp_cmp_readonly["lab_paraclinicos"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_lab_paraclinicos']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_lab_paraclinicos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_lab_paraclinicos']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_lab_paraclinicos'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_lab_paraclinicos']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_lab_paraclinicos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_lab_paraclinicos']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_lab_paraclinicos'] = array(); 
    }

   $old_value_id_portafolio = $this->id_portafolio;
   $old_value_convenio = $this->convenio;
   $old_value_departamento = $this->departamento;
   $old_value_ciudad = $this->ciudad;
   $this->nm_tira_formatacao();


   $unformatted_value_id_portafolio = $this->id_portafolio;
   $unformatted_value_convenio = $this->convenio;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_ciudad = $this->ciudad;

   $lab_tipo_consulta_val_str = "''";
   if (!empty($this->lab_tipo_consulta))
   {
       if (is_array($this->lab_tipo_consulta))
       {
           $Tmp_array = $this->lab_tipo_consulta;
       }
       else
       {
           $Tmp_array = explode(";", $this->lab_tipo_consulta);
       }
       $lab_tipo_consulta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lab_tipo_consulta_val_str)
          {
             $lab_tipo_consulta_val_str .= ", ";
          }
          $lab_tipo_consulta_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $lab_aptitud_especifica_val_str = "''";
   if (!empty($this->lab_aptitud_especifica))
   {
       if (is_array($this->lab_aptitud_especifica))
       {
           $Tmp_array = $this->lab_aptitud_especifica;
       }
       else
       {
           $Tmp_array = explode(";", $this->lab_aptitud_especifica);
       }
       $lab_aptitud_especifica_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lab_aptitud_especifica_val_str)
          {
             $lab_aptitud_especifica_val_str .= ", ";
          }
          $lab_aptitud_especifica_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $lab_paraclinicos_val_str = "''";
   if (!empty($this->lab_paraclinicos))
   {
       if (is_array($this->lab_paraclinicos))
       {
           $Tmp_array = $this->lab_paraclinicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->lab_paraclinicos);
       }
       $lab_paraclinicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lab_paraclinicos_val_str)
          {
             $lab_paraclinicos_val_str .= ", ";
          }
          $lab_paraclinicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_paraclinicos, paraclinico  FROM gs_list_paraclinicos_lab  ORDER BY id_paraclinicos";

   $this->id_portafolio = $old_value_id_portafolio;
   $this->convenio = $old_value_convenio;
   $this->departamento = $old_value_departamento;
   $this->ciudad = $old_value_ciudad;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_lab_paraclinicos'][] = $rs->fields[0];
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
   $lab_paraclinicos_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->lab_paraclinicos_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  $lab_paraclinicos_look .= $cadaselect[0] . "&nbsp;";
                  break;
              }
          }
          $x++; 
   }

?>
<input type="hidden" name="lab_paraclinicos" value="<?php echo $this->form_encode_input($lab_paraclinicos) . "\">" . $lab_paraclinicos_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_lab_paraclinicos();
   $x = 0 ; 
   $lab_paraclinicos_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->lab_paraclinicos_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  $lab_paraclinicos_look .= $cadaselect[0] . "<br>";
                  break;
              }
          }
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_lab_paraclinicos\" class=\"css_lab_paraclinicos_line\" style=\"" .  $sStyleReadLab_lab_paraclinicos . "\">" . $this->form_format_readonly("lab_paraclinicos", $this->form_encode_input($lab_paraclinicos_look)) . "</span><span id=\"id_read_off_lab_paraclinicos\" class=\"css_read_off_lab_paraclinicos css_lab_paraclinicos_line\" style=\"" . $sStyleReadInp_lab_paraclinicos . "\">";
   echo "<div id=\"idAjaxCheckbox_lab_paraclinicos\" class=\"css_lab_paraclinicos_line\" style=\"display: inline-block\">\r\n";
   $y = 0 ; 
   echo "<table cellspacing=0 cellpadding=0 border=0>\r\n";
   echo " <tr>\r\n";
   unset($cadacheck); 
   while (!empty($todo[$x])) 
   {
          $cadacheck = explode("?#?", $todo[$x]) ; 
          if ($y == 7)
          {
              echo " </tr>\r\n";
              echo " <tr>\r\n";
              $y = 0;
          }
          echo "  <td class=\"scFormDataFontOdd  css_lab_paraclinicos_line\">\r\n";
          $tempOptionId = "id-opt-lab_paraclinicos-" . $x;
          echo "      <input type=checkbox id=\"" . $tempOptionId . "\" class=\"sc-ui-checkbox-lab_paraclinicos sc-ui-checkbox-lab_paraclinicos\" name=\"lab_paraclinicos[]\" value=\"$cadacheck[1]\"" ; 
          foreach ($this->lab_paraclinicos_1 as $Dados)
          {
              if ($Dados === $cadacheck[1])
              {
                  echo " checked" ; 
                  break;
              }
          }
          if (strtoupper($cadacheck[2]) == "S") 
          {
              if (empty($this->lab_paraclinicos)) 
              {
                  echo " checked" ; 
              } 
          } 
          echo "  onClick=\"\" >" ; 
          echo "<label for=\"" . $tempOptionId . "\">" . $cadacheck[0] . "</label>";
          $x++ ; 
          $y++ ; 
          echo "  </td>\r\n";
   } 
   echo " </tr>\r\n";
   echo "</table>";
   echo "</div>\r\n";
   echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_lab_paraclinicos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_lab_paraclinicos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_lab_paraclinicos_dumb = ('' == $sStyleHidden_lab_paraclinicos) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_lab_paraclinicos_dumb" style="<?php echo $sStyleHidden_lab_paraclinicos_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_5"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_5"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_5" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['lab_cargo']))
    {
        $this->nm_new_label['lab_cargo'] = "Cargo que ocupa, ocupó o va a ocupar";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $lab_cargo = $this->lab_cargo;
   $sStyleHidden_lab_cargo = '';
   if (isset($this->nmgp_cmp_hidden['lab_cargo']) && $this->nmgp_cmp_hidden['lab_cargo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['lab_cargo']);
       $sStyleHidden_lab_cargo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_lab_cargo = 'display: none;';
   $sStyleReadInp_lab_cargo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['lab_cargo']) && $this->nmgp_cmp_readonly['lab_cargo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['lab_cargo']);
       $sStyleReadLab_lab_cargo = '';
       $sStyleReadInp_lab_cargo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['lab_cargo']) && $this->nmgp_cmp_hidden['lab_cargo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="lab_cargo" value="<?php echo $this->form_encode_input($lab_cargo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_lab_cargo_line" id="hidden_field_data_lab_cargo" style="<?php echo $sStyleHidden_lab_cargo; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_lab_cargo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_lab_cargo_label" style=""><span id="id_label_lab_cargo"><?php echo $this->nm_new_label['lab_cargo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["lab_cargo"]) &&  $this->nmgp_cmp_readonly["lab_cargo"] == "on") { 

 ?>
<input type="hidden" name="lab_cargo" value="<?php echo $this->form_encode_input($lab_cargo) . "\">" . $lab_cargo . ""; ?>
<?php } else { ?>
<span id="id_read_on_lab_cargo" class="sc-ui-readonly-lab_cargo css_lab_cargo_line" style="<?php echo $sStyleReadLab_lab_cargo; ?>"><?php echo $this->form_format_readonly("lab_cargo", $this->form_encode_input($this->lab_cargo)); ?></span><span id="id_read_off_lab_cargo" class="css_read_off_lab_cargo<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_lab_cargo; ?>">
 <input class="sc-js-input scFormObjectOdd css_lab_cargo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_lab_cargo" type=text name="lab_cargo" value="<?php echo $this->form_encode_input($lab_cargo) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=100 alt="{datatype: 'text', maxLength: 100, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_lab_cargo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_lab_cargo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['lab_empresa']))
   {
       $this->nm_new_label['lab_empresa'] = "Empresa donde trabajó, trabaja o trabajará";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $lab_empresa = $this->lab_empresa;
   $sStyleHidden_lab_empresa = '';
   if (isset($this->nmgp_cmp_hidden['lab_empresa']) && $this->nmgp_cmp_hidden['lab_empresa'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['lab_empresa']);
       $sStyleHidden_lab_empresa = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_lab_empresa = 'display: none;';
   $sStyleReadInp_lab_empresa = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['lab_empresa']) && $this->nmgp_cmp_readonly['lab_empresa'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['lab_empresa']);
       $sStyleReadLab_lab_empresa = '';
       $sStyleReadInp_lab_empresa = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['lab_empresa']) && $this->nmgp_cmp_hidden['lab_empresa'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="lab_empresa" value="<?php echo $this->form_encode_input($this->lab_empresa) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_lab_empresa_line" id="hidden_field_data_lab_empresa" style="<?php echo $sStyleHidden_lab_empresa; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_lab_empresa_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_lab_empresa_label" style=""><span id="id_label_lab_empresa"><?php echo $this->nm_new_label['lab_empresa']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["lab_empresa"]) &&  $this->nmgp_cmp_readonly["lab_empresa"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_lab_empresa']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_lab_empresa'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_lab_empresa']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_lab_empresa'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_lab_empresa']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_lab_empresa'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_lab_empresa']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_lab_empresa'] = array(); 
    }

   $old_value_id_portafolio = $this->id_portafolio;
   $old_value_convenio = $this->convenio;
   $old_value_departamento = $this->departamento;
   $old_value_ciudad = $this->ciudad;
   $this->nm_tira_formatacao();


   $unformatted_value_id_portafolio = $this->id_portafolio;
   $unformatted_value_convenio = $this->convenio;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_ciudad = $this->ciudad;

   $lab_tipo_consulta_val_str = "''";
   if (!empty($this->lab_tipo_consulta))
   {
       if (is_array($this->lab_tipo_consulta))
       {
           $Tmp_array = $this->lab_tipo_consulta;
       }
       else
       {
           $Tmp_array = explode(";", $this->lab_tipo_consulta);
       }
       $lab_tipo_consulta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lab_tipo_consulta_val_str)
          {
             $lab_tipo_consulta_val_str .= ", ";
          }
          $lab_tipo_consulta_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $lab_aptitud_especifica_val_str = "''";
   if (!empty($this->lab_aptitud_especifica))
   {
       if (is_array($this->lab_aptitud_especifica))
       {
           $Tmp_array = $this->lab_aptitud_especifica;
       }
       else
       {
           $Tmp_array = explode(";", $this->lab_aptitud_especifica);
       }
       $lab_aptitud_especifica_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lab_aptitud_especifica_val_str)
          {
             $lab_aptitud_especifica_val_str .= ", ";
          }
          $lab_aptitud_especifica_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $lab_paraclinicos_val_str = "''";
   if (!empty($this->lab_paraclinicos))
   {
       if (is_array($this->lab_paraclinicos))
       {
           $Tmp_array = $this->lab_paraclinicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->lab_paraclinicos);
       }
       $lab_paraclinicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lab_paraclinicos_val_str)
          {
             $lab_paraclinicos_val_str .= ", ";
          }
          $lab_paraclinicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_empresa, Nombre  FROM gs_lab_empresa  ORDER BY Nombre";

   $this->id_portafolio = $old_value_id_portafolio;
   $this->convenio = $old_value_convenio;
   $this->departamento = $old_value_departamento;
   $this->ciudad = $old_value_ciudad;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_lab_empresa'][] = $rs->fields[0];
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
   $lab_empresa_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->lab_empresa_1))
          {
              foreach ($this->lab_empresa_1 as $tmp_lab_empresa)
              {
                  if (trim($tmp_lab_empresa) === trim($cadaselect[1])) { $lab_empresa_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->lab_empresa) === trim($cadaselect[1])) { $lab_empresa_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="lab_empresa" value="<?php echo $this->form_encode_input($lab_empresa) . "\">" . $lab_empresa_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_lab_empresa();
   $x = 0 ; 
   $lab_empresa_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->lab_empresa_1))
          {
              foreach ($this->lab_empresa_1 as $tmp_lab_empresa)
              {
                  if (trim($tmp_lab_empresa) === trim($cadaselect[1])) { $lab_empresa_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->lab_empresa) === trim($cadaselect[1])) { $lab_empresa_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($lab_empresa_look))
          {
              $lab_empresa_look = $this->lab_empresa;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_lab_empresa\" class=\"css_lab_empresa_line\" style=\"" .  $sStyleReadLab_lab_empresa . "\">" . $this->form_format_readonly("lab_empresa", $this->form_encode_input($lab_empresa_look)) . "</span><span id=\"id_read_off_lab_empresa\" class=\"css_read_off_lab_empresa" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_lab_empresa . "\">";
   echo " <span id=\"idAjaxSelect_lab_empresa\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_lab_empresa_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_lab_empresa\" name=\"lab_empresa\" size=\"7\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lookup_lab_empresa'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->lab_empresa) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->lab_empresa)) 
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
   if (isset($this->Ini->sc_lig_md5["gs_form_lab_empresa"]) && $this->Ini->sc_lig_md5["gs_form_lab_empresa"] == "S") {
       $Parms_Lig  = "nm_evt_ret_edit*scindo_ajax_gs_form_infoconsulta_temp_mob_lkpedt_refresh_lab_empresa*scoutnmgp_url_saida*scin*scoutsc_redir_atualiz*scinok*scout";
       $Md5_Lig    = "@SC_par@" . $this->form_encode_input($this->Ini->sc_page) . "@SC_par@gs_form_infoconsulta_temp_mob@SC_par@" . md5($Parms_Lig);
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['Lig_Md5'][md5($Parms_Lig)] = $Parms_Lig;
   } else {
       $Md5_Lig  = "nm_evt_ret_edit*scindo_ajax_gs_form_infoconsulta_temp_mob_lkpedt_refresh_lab_empresa*scoutnmgp_url_saida*scin*scoutsc_redir_atualiz*scinok*scout";
   }
 ?><?php echo nmButtonOutput($this->arr_buttons, "bform_lookuplink", "nm_submit_cap('" . $this->Ini->link_gs_form_lab_empresa_edit. "', '" . $Md5_Lig . "')", "nm_submit_cap('" . $this->Ini->link_gs_form_lab_empresa_edit. "', '" . $Md5_Lig . "')", "fldedt_lab_empresa", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php    echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_lab_empresa_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_lab_empresa_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </td></tr></table>
   </tr>
</TABLE></div><!-- bloco_f -->
</td></tr>
<tr id="sc-id-required-row"><td class="scFormPageText">
<span class="scFormRequiredOddColor">* <?php echo $this->Ini->Nm_lang['lang_othr_reqr']; ?></span>
</td></tr> 
<tr><td>
<?php
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['run_iframe'] != "R")
{
    $NM_btn = false;
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['first'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "binicio", "scBtnFn_sys_format_ini()", "scBtnFn_sys_format_ini()", "sc_b_ini_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-19", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['back'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bretorna", "scBtnFn_sys_format_ret()", "scBtnFn_sys_format_ret()", "sc_b_ret_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-20", "", "");?>
 
<?php
        $NM_btn = true;
    }
if ($opcao_botoes != "novo" && $this->nmgp_botoes['summary'] == "on")
{
?> 
     <span nowrap id="sc_b_summary_b" class="scFormToolbarPadding"></span> 
<?php 
}
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['forward'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bavanca", "scBtnFn_sys_format_ava()", "scBtnFn_sys_format_ava()", "sc_b_avc_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-21", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['last'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bfinal", "scBtnFn_sys_format_fim()", "scBtnFn_sys_format_fim()", "sc_b_fim_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-22", "", "");?>
 
<?php
        $NM_btn = true;
    }
?> 
     </td> 
     <td nowrap align="center" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
?> 
     </td> 
     <td nowrap align="right" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['run_iframe'] != "R")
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
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['run_iframe'] != "F") { if ('parcial' == $this->form_paginacao) {?><script>summary_atualiza(<?php echo ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['reg_start'] + 1). ", " . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['reg_qtd'] . ", " . ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['total'] + 1)?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['run_iframe'] != "F") { if ('total' == $this->form_paginacao) {?><script>summary_atualiza(1, <?php echo $this->sc_max_reg . ", " . $this->sc_max_reg?>);</script><?php }} ?>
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
  $nm_sc_blocos_da_pag = array(0,1,2,3,4,5);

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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("gs_form_infoconsulta_temp_mob");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("gs_form_infoconsulta_temp_mob");
 parent.scAjaxDetailHeight("gs_form_infoconsulta_temp_mob", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("gs_form_infoconsulta_temp_mob", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("gs_form_infoconsulta_temp_mob", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['sc_modal'])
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
	function scBtnFn_copiar_primera_consulta() {
		if ($("#sc_copiar_primera_consulta_top").length && $("#sc_copiar_primera_consulta_top").is(":visible")) {
			sc_btn_copiar_primera_consulta()
			 return;
		}
	}
	function scBtnFn_preconfiguracion() {
		if ($("#sc_preconfiguracion_top").length && $("#sc_preconfiguracion_top").is(":visible")) {
			sc_btn_preconfiguracion()
			 return;
		}
	}
	function scBtnFn_sys_format_ini() {
		if ($("#sc_b_ini_b.sc-unique-btn-1").length && $("#sc_b_ini_b.sc-unique-btn-1").is(":visible")) {
			nm_move ('inicio');
			 return;
		}
		if ($("#sc_b_ini_b.sc-unique-btn-19").length && $("#sc_b_ini_b.sc-unique-btn-19").is(":visible")) {
			nm_move ('inicio');
			 return;
		}
	}
	function scBtnFn_sys_format_ret() {
		if ($("#sc_b_ret_b.sc-unique-btn-2").length && $("#sc_b_ret_b.sc-unique-btn-2").is(":visible")) {
			nm_move ('retorna');
			 return;
		}
		if ($("#sc_b_ret_b.sc-unique-btn-20").length && $("#sc_b_ret_b.sc-unique-btn-20").is(":visible")) {
			nm_move ('retorna');
			 return;
		}
	}
	function scBtnFn_sys_format_ava() {
		if ($("#sc_b_avc_b.sc-unique-btn-3").length && $("#sc_b_avc_b.sc-unique-btn-3").is(":visible")) {
			nm_move ('avanca');
			 return;
		}
		if ($("#sc_b_avc_b.sc-unique-btn-21").length && $("#sc_b_avc_b.sc-unique-btn-21").is(":visible")) {
			nm_move ('avanca');
			 return;
		}
	}
	function scBtnFn_sys_format_fim() {
		if ($("#sc_b_fim_b.sc-unique-btn-4").length && $("#sc_b_fim_b.sc-unique-btn-4").is(":visible")) {
			nm_move ('final');
			 return;
		}
		if ($("#sc_b_fim_b.sc-unique-btn-22").length && $("#sc_b_fim_b.sc-unique-btn-22").is(":visible")) {
			nm_move ('final');
			 return;
		}
	}
	function scBtnFn_sys_format_alt() {
		if ($("#sc_b_upd_b.sc-unique-btn-5").length && $("#sc_b_upd_b.sc-unique-btn-5").is(":visible")) {
			nm_atualiza ('alterar');
			 return;
		}
		if ($("#sc_b_upd_t.sc-unique-btn-10").length && $("#sc_b_upd_t.sc-unique-btn-10").is(":visible")) {
			nm_atualiza ('alterar');
			 return;
		}
	}
	function scBtnFn_sys_format_sai_modal() {
		if ($("#sc_b_sai_b.sc-unique-btn-6").length && $("#sc_b_sai_b.sc-unique-btn-6").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
	}
	function scBtnFn_sys_format_inc() {
		if ($("#sc_b_new_t.sc-unique-btn-7").length && $("#sc_b_new_t.sc-unique-btn-7").is(":visible")) {
			nm_move ('novo');
			 return;
		}
		if ($("#sc_b_ins_t.sc-unique-btn-8").length && $("#sc_b_ins_t.sc-unique-btn-8").is(":visible")) {
			nm_atualiza ('incluir');
			 return;
		}
	}
	function scBtnFn_sys_format_cnl() {
		if ($("#sc_b_sai_t.sc-unique-btn-9").length && $("#sc_b_sai_t.sc-unique-btn-9").is(":visible")) {
			<?php echo $this->NM_cancel_insert_new ?> document.F5.submit();
			 return;
		}
	}
	function scBtnFn_sys_format_exc() {
		if ($("#sc_b_del_t.sc-unique-btn-11").length && $("#sc_b_del_t.sc-unique-btn-11").is(":visible")) {
			nm_atualiza ('excluir');
			 return;
		}
	}
	function scBtnFn_sys_separator() {
		if ($("#sys_separator.sc-unique-btn-12").length && $("#sys_separator.sc-unique-btn-12").is(":visible")) {
			return false;
			 return;
		}
	}
	function scBtnFn_sys_format_copy() {
		if ($("#sc_b_clone_t.sc-unique-btn-13").length && $("#sc_b_clone_t.sc-unique-btn-13").is(":visible")) {
			nm_move ('clone');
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
		if ($("#sc_b_sai_t.sc-unique-btn-14").length && $("#sc_b_sai_t.sc-unique-btn-14").is(":visible")) {
			scFormClose_F5('<?php echo $nm_url_saida; ?>');
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-15").length && $("#sc_b_sai_t.sc-unique-btn-15").is(":visible")) {
			scFormClose_F5('<?php echo $nm_url_saida; ?>');
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-16").length && $("#sc_b_sai_t.sc-unique-btn-16").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-17").length && $("#sc_b_sai_t.sc-unique-btn-17").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-18").length && $("#sc_b_sai_t.sc-unique-btn-18").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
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
$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_infoconsulta_temp_mob']['buttonStatus'] = $this->nmgp_botoes;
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
