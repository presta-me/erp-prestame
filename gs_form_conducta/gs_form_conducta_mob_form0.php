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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("" . $_SESSION['nom_paciente'] . ""); } else { echo strip_tags("" . $_SESSION['nom_paciente'] . ""); } ?></TITLE>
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
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/jquery_plugin/timepicker/jquery.ui.timepicker.js"></SCRIPT>
 <link rel="stylesheet" href="<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/timepicker/jquery.ui.timepicker.css" type="text/css" media="screen" />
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
.css_read_off_fecha_incap button {
	background-color: transparent;
	border: 0;
	padding: 0
}
.css_read_off_fecha button {
	background-color: transparent;
	border: 0;
	padding: 0
}
.css_read_off_fecha_control button {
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>gs_form_conducta/gs_form_conducta_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("gs_form_conducta_mob_sajax_js.php");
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

 function REFRESH_IMAGENES() {
  {
  var fram = document.getElementById('nmsc_iframe_liga_gs_form_conducta_imagenes');
  var srcant = fram.src;
  fram.src='';
  fram.src=srcant
  }
  
 } // REFRESH_IMAGENES

 function REFRESH_IMAGENES_1() {
  {
  var fram = document.getElementById('nmsc_iframe_liga_gs_form_conducta_imagenes_1');
  var srcant = fram.src;
  fram.src='';
  fram.src=srcant
  }
 } // REFRESH_IMAGENES_1

 function REFRESH_INTERCONSULTA() {
  {
  var fram = document.getElementById('nmsc_iframe_liga_gs_form_conducta_interconsulta');
  var srcant = fram.src;
  fram.src='';
  fram.src=srcant
  }
  
 } // REFRESH_INTERCONSULTA

 function REFRESH_PARACLINICOS() {
  {
  var fram = document.getElementById('nmsc_iframe_liga_gs_form_conducta_paraclinicos');
  var srcant = fram.src;
  fram.src='';
  fram.src=srcant
  }
 } // REFRESH_PARACLINICOS

 function REFRESH_PRESCRIPCION() {
  {
  var fram = document.getElementById('nmsc_iframe_liga_gs_form_conducta_prescripcion');
  var srcant = fram.src;
  fram.src='';
  fram.src=srcant
  }
  
 } // REFRESH_PRESCRIPCION

 function REFRESH_PROCEDIMIENTOS() {
  {
  var fram = document.getElementById('nmsc_iframe_liga_gs_form_conducta_procedimientos');
  var srcant = fram.src;
  fram.src='';
  fram.src=srcant
  }
  
 } // REFRESH_PROCEDIMIENTOS
<?php

include_once('gs_form_conducta_mob_jquery.php');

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
    if ("hidden_bloco_1" == block_id) {
      scAjaxDetailHeight("gs_form_conducta_imagenes_1", $($("#nmsc_iframe_liga_gs_form_conducta_imagenes_1")[0].contentWindow.document).innerHeight());
    }
  }
 }

 function changeImgName(imgOld, imgNew) {
   var aOld = imgOld.split("/");
   aOld.pop();
   aOld.push(imgNew);
   return aOld.join("/");
 }

 function addAutocomplete(elem) {


  $(".sc-ui-autocomp-intercon_descripcion", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "intercon_descripcion" != sId ? sId.substr(20) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_gs_form_conducta_mob_event_intercon_descripcion_onchange) { do_ajax_gs_form_conducta_mob_event_intercon_descripcion_onchange(sRow); }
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
     url: "gs_form_conducta_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_intercon_descripcion",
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
    var sId = $(this).attr("id").substr(6), sRow = 'intercon_descripcion' != sId ? sId.substr(20) : '';
    if ("" == $(this).val()) {
     do_ajax_gs_form_conducta_mob_event_intercon_descripcion_onchange(sRow);
    }
   },
   focus: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'intercon_descripcion' != sId ? sId.substr(20) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'intercon_descripcion' != sId ? sId.substr(20) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    do_ajax_gs_form_conducta_mob_event_intercon_descripcion_onchange(sRow);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_intercon_descripcion", elem).on("focus", function() {
    $("#id_sc_field_intercon_descripcion").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_intercon_descripcion").trigger("blur");
  });

  $(".sc-ui-autocomp-para_idcups", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "para_idcups" != sId ? sId.substr(11) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_gs_form_conducta_mob_event_para_idcups_onchange) { do_ajax_gs_form_conducta_mob_event_para_idcups_onchange(sRow); }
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
     url: "gs_form_conducta_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_para_idcups",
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
    var sId = $(this).attr("id").substr(6), sRow = 'para_idcups' != sId ? sId.substr(11) : '';
    if ("" == $(this).val()) {
     do_ajax_gs_form_conducta_mob_event_para_idcups_onchange(sRow);
    }
   },
   focus: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'para_idcups' != sId ? sId.substr(11) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'para_idcups' != sId ? sId.substr(11) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    do_ajax_gs_form_conducta_mob_event_para_idcups_onchange(sRow);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_para_idcups", elem).on("focus", function() {
    $("#id_sc_field_para_idcups").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_para_idcups").trigger("blur");
  });

  $(".sc-ui-autocomp-proce_idcups", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "proce_idcups" != sId ? sId.substr(12) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_gs_form_conducta_mob_event_proce_idcups_onchange) { do_ajax_gs_form_conducta_mob_event_proce_idcups_onchange(sRow); }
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
     url: "gs_form_conducta_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_proce_idcups",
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
    var sId = $(this).attr("id").substr(6), sRow = 'proce_idcups' != sId ? sId.substr(12) : '';
    if ("" == $(this).val()) {
     do_ajax_gs_form_conducta_mob_event_proce_idcups_onchange(sRow);
    }
   },
   focus: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'proce_idcups' != sId ? sId.substr(12) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'proce_idcups' != sId ? sId.substr(12) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    do_ajax_gs_form_conducta_mob_event_proce_idcups_onchange(sRow);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_proce_idcups", elem).on("focus", function() {
    $("#id_sc_field_proce_idcups").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_proce_idcups").trigger("blur");
  });

  $(".sc-ui-autocomp-img_idcups", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "img_idcups" != sId ? sId.substr(10) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_gs_form_conducta_mob_event_img_idcups_onchange) { do_ajax_gs_form_conducta_mob_event_img_idcups_onchange(sRow); }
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
     url: "gs_form_conducta_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_img_idcups",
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
    var sId = $(this).attr("id").substr(6), sRow = 'img_idcups' != sId ? sId.substr(10) : '';
    if ("" == $(this).val()) {
     do_ajax_gs_form_conducta_mob_event_img_idcups_onchange(sRow);
    }
   },
   focus: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'img_idcups' != sId ? sId.substr(10) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'img_idcups' != sId ? sId.substr(10) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    do_ajax_gs_form_conducta_mob_event_img_idcups_onchange(sRow);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_img_idcups", elem).on("focus", function() {
    $("#id_sc_field_img_idcups").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_img_idcups").trigger("blur");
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
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['recarga'];
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
    $remove_border = '';
    $vertical_center = '';
?>
<body class="scFormPage" style="<?php echo $remove_margin . $str_iframe_body . $vertical_center; ?>">
<?php

if (isset($_SESSION['scriptcase']['gs_form_conducta']['error_buffer']) && '' != $_SESSION['scriptcase']['gs_form_conducta']['error_buffer'])
{
    echo $_SESSION['scriptcase']['gs_form_conducta']['error_buffer'];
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
 include_once("gs_form_conducta_mob_js0.php");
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
               action="gs_form_conducta_mob.php" 
               target="_self">
<input type="hidden" name="nmgp_url_saida" value="">
<?php
if ('novo' == $this->nmgp_opcao || 'incluir' == $this->nmgp_opcao)
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['insert_validation'] = md5(time() . rand(1, 99999));
?>
<input type="hidden" name="nmgp_ins_valid" value="<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['insert_validation']; ?>">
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
$_SESSION['scriptcase']['error_span_title']['gs_form_conducta_mob'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['gs_form_conducta_mob'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['run_iframe'] != "R")
{
    $NM_btn = false;
      if ($this->nmgp_botoes['qsearch'] == "on" && $opcao_botoes != "novo")
      {
          $OPC_cmp = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['fast_search'][0] : "";
          $OPC_arg = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['fast_search'][1] : "";
          $OPC_dat = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['fast_search'][2] : "";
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
    if (($opcao_botoes == "novo") && (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && ($nm_apl_dependente != 1 || $this->nm_Start_new) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['run_iframe'] != "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = (($this->nm_flag_saida_novo == "S" || ($this->nm_Start_new && !$this->aba_iframe)) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-14", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['run_iframe'] == "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = ($this->nm_flag_saida_novo == "S" && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-15", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-16", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-17", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['empty_filter'] = true;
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
       <TD align="" valign="" class="scFormBlockFont">Imágenes Diagnósticas</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['img_cups']))
    {
        $this->nm_new_label['img_cups'] = "CUPS / SOAT";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $img_cups = $this->img_cups;
   $sStyleHidden_img_cups = '';
   if (isset($this->nmgp_cmp_hidden['img_cups']) && $this->nmgp_cmp_hidden['img_cups'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['img_cups']);
       $sStyleHidden_img_cups = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_img_cups = 'display: none;';
   $sStyleReadInp_img_cups = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['img_cups']) && $this->nmgp_cmp_readonly['img_cups'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['img_cups']);
       $sStyleReadLab_img_cups = '';
       $sStyleReadInp_img_cups = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['img_cups']) && $this->nmgp_cmp_hidden['img_cups'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="img_cups" value="<?php echo $this->form_encode_input($img_cups) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_img_cups_line" id="hidden_field_data_img_cups" style="<?php echo $sStyleHidden_img_cups; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_img_cups_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_img_cups_label" style=""><span id="id_label_img_cups"><?php echo $this->nm_new_label['img_cups']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["img_cups"]) &&  $this->nmgp_cmp_readonly["img_cups"] == "on") { 

 ?>
<input type="hidden" name="img_cups" value="<?php echo $this->form_encode_input($img_cups) . "\">" . $img_cups . ""; ?>
<?php } else { ?>
<span id="id_read_on_img_cups" class="sc-ui-readonly-img_cups css_img_cups_line" style="<?php echo $sStyleReadLab_img_cups; ?>"><?php echo $this->form_format_readonly("img_cups", $this->form_encode_input($this->img_cups)); ?></span><span id="id_read_off_img_cups" class="css_read_off_img_cups<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_img_cups; ?>">
 <input class="sc-js-input scFormObjectOdd css_img_cups_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_img_cups" type=text name="img_cups" value="<?php echo $this->form_encode_input($img_cups) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php
   $Sc_iframe_master = ($this->Embutida_call) ? 'nmgp_iframe_ret*scinnmsc_iframe_liga_gs_form_conducta_mob*scout' : '';
   if (isset($this->Ini->sc_lig_md5["gs_grid_list_cups"]) && $this->Ini->sc_lig_md5["gs_grid_list_cups"] == "S") {
       $Parms_Lig  = "nmgp_url_saida*scin*scoutnmgp_parms_ret*scinF1,img_cups,codigo*scoutnm_evt_ret_busca*scinsc_gs_form_conducta_img_cups_onchange(this)*scout" . $Sc_iframe_master;
       $Md5_Lig    = "@SC_par@" . $this->form_encode_input($this->Ini->sc_page) . "@SC_par@gs_form_conducta_mob@SC_par@" . md5($Parms_Lig);
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['Lig_Md5'][md5($Parms_Lig)] = $Parms_Lig;
   } else {
       $Md5_Lig  = "nmgp_url_saida*scin*scoutnmgp_parms_ret*scinF1,img_cups,codigo*scoutnm_evt_ret_busca*scinsc_gs_form_conducta_img_cups_onchange(this)*scout" . $Sc_iframe_master;
   }
?>

<?php if (!$this->Ini->Export_img_zip) { ?><?php echo nmButtonOutput($this->arr_buttons, "bform_captura", "nm_submit_cap('" . $this->Ini->link_gs_grid_list_cups_cons_psq. "', '" . $Md5_Lig . "')", "nm_submit_cap('" . $this->Ini->link_gs_grid_list_cups_cons_psq. "', '" . $Md5_Lig . "')", "cap_img_cups", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php } ?>
<?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_img_cups_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_img_cups_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['img_idcups']))
    {
        $this->nm_new_label['img_idcups'] = "Descripción";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $img_idcups = $this->img_idcups;
   $sStyleHidden_img_idcups = '';
   if (isset($this->nmgp_cmp_hidden['img_idcups']) && $this->nmgp_cmp_hidden['img_idcups'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['img_idcups']);
       $sStyleHidden_img_idcups = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_img_idcups = 'display: none;';
   $sStyleReadInp_img_idcups = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['img_idcups']) && $this->nmgp_cmp_readonly['img_idcups'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['img_idcups']);
       $sStyleReadLab_img_idcups = '';
       $sStyleReadInp_img_idcups = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['img_idcups']) && $this->nmgp_cmp_hidden['img_idcups'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="img_idcups" value="<?php echo $this->form_encode_input($img_idcups) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_img_idcups_line" id="hidden_field_data_img_idcups" style="<?php echo $sStyleHidden_img_idcups; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_img_idcups_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_img_idcups_label" style=""><span id="id_label_img_idcups"><?php echo $this->nm_new_label['img_idcups']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["img_idcups"]) &&  $this->nmgp_cmp_readonly["img_idcups"] == "on") { 

 ?>
<input type="hidden" name="img_idcups" value="<?php echo $this->form_encode_input($img_idcups) . "\">" . $img_idcups . ""; ?>
<?php } else { ?>

<?php
$aRecData['img_idcups'] = $this->img_idcups;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['Lookup_img_idcups']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['Lookup_img_idcups'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['Lookup_img_idcups']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['Lookup_img_idcups'] = array(); 
    }

   $old_value_img_idcups = $this->img_idcups;
   $old_value_para_idcups = $this->para_idcups;
   $old_value_proce_idcups = $this->proce_idcups;
   $old_value_intercon_descripcion = $this->intercon_descripcion;
   $old_value_dias_incapacidad = $this->dias_incapacidad;
   $old_value_fecha_incap = $this->fecha_incap;
   $old_value_fecha_fin = $this->fecha_fin;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("img_idcups");

   $unformatted_value_img_idcups = $this->img_idcups;
   $unformatted_value_para_idcups = $this->para_idcups;
   $unformatted_value_proce_idcups = $this->proce_idcups;
   $unformatted_value_intercon_descripcion = $this->intercon_descripcion;
   $unformatted_value_dias_incapacidad = $this->dias_incapacidad;
   $unformatted_value_fecha_incap = $this->fecha_incap;
   $unformatted_value_fecha_fin = $this->fecha_fin;

   $nm_comando = "SELECT id_cups, descripcion FROM gs_list_cups WHERE (id_cups > 8409 AND id_cups <= 8964) AND id_cups = " . substr($this->Db->qstr($this->img_idcups), 1, -1) . " ORDER BY frecuencia DESC";

   $this->img_idcups = $old_value_img_idcups;
   $this->para_idcups = $old_value_para_idcups;
   $this->proce_idcups = $old_value_proce_idcups;
   $this->intercon_descripcion = $old_value_intercon_descripcion;
   $this->dias_incapacidad = $old_value_dias_incapacidad;
   $this->fecha_incap = $old_value_fecha_incap;
   $this->fecha_fin = $old_value_fecha_fin;

   if ('' != $this->img_idcups)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['Lookup_img_idcups'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_img_idcups])) ? $aLookup[0][$unformatted_value_img_idcups] : $this->img_idcups;
$img_idcups_look = (isset($aLookup[0][$unformatted_value_img_idcups])) ? $aLookup[0][$unformatted_value_img_idcups] : $this->img_idcups;
?>
<span id="id_read_on_img_idcups" class="sc-ui-readonly-img_idcups css_img_idcups_line" style="<?php echo $sStyleReadLab_img_idcups; ?>"><?php echo $this->form_format_readonly("img_idcups", str_replace("<", "&lt;", $img_idcups_look)); ?></span><span id="id_read_off_img_idcups" class="css_read_off_img_idcups<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_img_idcups; ?>">
 <input class="sc-js-input scFormObjectOdd css_img_idcups_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_img_idcups" type=text name="img_idcups" value="<?php echo $this->form_encode_input($img_idcups) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 20, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['img_idcups']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['img_idcups']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['img_idcups']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['img_idcups'] = $this->img_idcups;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['Lookup_img_idcups']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['Lookup_img_idcups'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['Lookup_img_idcups']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['Lookup_img_idcups'] = array(); 
    }

   $old_value_img_idcups = $this->img_idcups;
   $old_value_para_idcups = $this->para_idcups;
   $old_value_proce_idcups = $this->proce_idcups;
   $old_value_intercon_descripcion = $this->intercon_descripcion;
   $old_value_dias_incapacidad = $this->dias_incapacidad;
   $old_value_fecha_incap = $this->fecha_incap;
   $old_value_fecha_fin = $this->fecha_fin;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("img_idcups");

   $unformatted_value_img_idcups = $this->img_idcups;
   $unformatted_value_para_idcups = $this->para_idcups;
   $unformatted_value_proce_idcups = $this->proce_idcups;
   $unformatted_value_intercon_descripcion = $this->intercon_descripcion;
   $unformatted_value_dias_incapacidad = $this->dias_incapacidad;
   $unformatted_value_fecha_incap = $this->fecha_incap;
   $unformatted_value_fecha_fin = $this->fecha_fin;

   $nm_comando = "SELECT id_cups, descripcion FROM gs_list_cups WHERE (id_cups > 8409 AND id_cups <= 8964) AND id_cups = " . substr($this->Db->qstr($this->img_idcups), 1, -1) . " ORDER BY frecuencia DESC";

   $this->img_idcups = $old_value_img_idcups;
   $this->para_idcups = $old_value_para_idcups;
   $this->proce_idcups = $old_value_proce_idcups;
   $this->intercon_descripcion = $old_value_intercon_descripcion;
   $this->dias_incapacidad = $old_value_dias_incapacidad;
   $this->fecha_incap = $old_value_fecha_incap;
   $this->fecha_fin = $old_value_fecha_fin;

   if ('' != $this->img_idcups)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['Lookup_img_idcups'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_img_idcups])) ? $aLookup[0][$unformatted_value_img_idcups] : '';
$img_idcups_look = (isset($aLookup[0][$unformatted_value_img_idcups])) ? $aLookup[0][$unformatted_value_img_idcups] : '';
?>
<input type="text" id="id_ac_img_idcups" name="img_idcups_autocomp" class="scFormObjectOdd sc-ui-autocomp-img_idcups css_img_idcups_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="30" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 20, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['img_idcups']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['img_idcups']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['img_idcups']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_img_idcups_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_img_idcups_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['img_comentarios']))
    {
        $this->nm_new_label['img_comentarios'] = "Anotaciones";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $img_comentarios = $this->img_comentarios;
   $sStyleHidden_img_comentarios = '';
   if (isset($this->nmgp_cmp_hidden['img_comentarios']) && $this->nmgp_cmp_hidden['img_comentarios'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['img_comentarios']);
       $sStyleHidden_img_comentarios = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_img_comentarios = 'display: none;';
   $sStyleReadInp_img_comentarios = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['img_comentarios']) && $this->nmgp_cmp_readonly['img_comentarios'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['img_comentarios']);
       $sStyleReadLab_img_comentarios = '';
       $sStyleReadInp_img_comentarios = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['img_comentarios']) && $this->nmgp_cmp_hidden['img_comentarios'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="img_comentarios" value="<?php echo $this->form_encode_input($img_comentarios) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_img_comentarios_line" id="hidden_field_data_img_comentarios" style="<?php echo $sStyleHidden_img_comentarios; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_img_comentarios_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_img_comentarios_label" style=""><span id="id_label_img_comentarios"><?php echo $this->nm_new_label['img_comentarios']; ?></span></span><br>
<?php
$img_comentarios_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($img_comentarios));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["img_comentarios"]) &&  $this->nmgp_cmp_readonly["img_comentarios"] == "on") { 

 ?>
<input type="hidden" name="img_comentarios" value="<?php echo $this->form_encode_input($img_comentarios) . "\">" . $img_comentarios_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_img_comentarios" class="sc-ui-readonly-img_comentarios css_img_comentarios_line" style="<?php echo $sStyleReadLab_img_comentarios; ?>"><?php echo $this->form_format_readonly("img_comentarios", $this->form_encode_input($img_comentarios_val)); ?></span><span id="id_read_off_img_comentarios" class="css_read_off_img_comentarios<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_img_comentarios; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_img_comentarios_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="img_comentarios" id="id_sc_field_img_comentarios" rows="1" cols="10"
 alt="{datatype: 'text', maxLength: 32000, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $img_comentarios; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_img_comentarios_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_img_comentarios_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['boton_imagen_1']))
    {
        $this->nm_new_label['boton_imagen_1'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $boton_imagen_1 = $this->boton_imagen_1;
   $sStyleHidden_boton_imagen_1 = '';
   if (isset($this->nmgp_cmp_hidden['boton_imagen_1']) && $this->nmgp_cmp_hidden['boton_imagen_1'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['boton_imagen_1']);
       $sStyleHidden_boton_imagen_1 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_boton_imagen_1 = 'display: none;';
   $sStyleReadInp_boton_imagen_1 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['boton_imagen_1']) && $this->nmgp_cmp_readonly['boton_imagen_1'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['boton_imagen_1']);
       $sStyleReadLab_boton_imagen_1 = '';
       $sStyleReadInp_boton_imagen_1 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['boton_imagen_1']) && $this->nmgp_cmp_hidden['boton_imagen_1'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="boton_imagen_1" value="<?php echo $this->form_encode_input($boton_imagen_1) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_boton_imagen_1_line" id="hidden_field_data_boton_imagen_1" style="<?php echo $sStyleHidden_boton_imagen_1; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_boton_imagen_1_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_boton_imagen_1_label" style=""><span id="id_label_boton_imagen_1"><?php echo $this->nm_new_label['boton_imagen_1']; ?></span></span><br><span id="id_ajax_label_boton_imagen_1"><?php echo $boton_imagen_1?></span>
<input type="hidden" name="boton_imagen_1" value="<?php echo $this->form_encode_input($boton_imagen_1); ?>">
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_boton_imagen_1_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_boton_imagen_1_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_boton_imagen_1_dumb = ('' == $sStyleHidden_boton_imagen_1) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_boton_imagen_1_dumb" style="<?php echo $sStyleHidden_boton_imagen_1_dumb; ?>"></TD>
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
    if (!isset($this->nm_new_label['detalle_imagenes_1']))
    {
        $this->nm_new_label['detalle_imagenes_1'] = "detalle_imagenes_1";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $detalle_imagenes_1 = $this->detalle_imagenes_1;
   $sStyleHidden_detalle_imagenes_1 = '';
   if (isset($this->nmgp_cmp_hidden['detalle_imagenes_1']) && $this->nmgp_cmp_hidden['detalle_imagenes_1'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['detalle_imagenes_1']);
       $sStyleHidden_detalle_imagenes_1 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_detalle_imagenes_1 = 'display: none;';
   $sStyleReadInp_detalle_imagenes_1 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['detalle_imagenes_1']) && $this->nmgp_cmp_readonly['detalle_imagenes_1'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['detalle_imagenes_1']);
       $sStyleReadLab_detalle_imagenes_1 = '';
       $sStyleReadInp_detalle_imagenes_1 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['detalle_imagenes_1']) && $this->nmgp_cmp_hidden['detalle_imagenes_1'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="detalle_imagenes_1" value="<?php echo $this->form_encode_input($detalle_imagenes_1) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_detalle_imagenes_1_line" id="hidden_field_data_detalle_imagenes_1" style="<?php echo $sStyleHidden_detalle_imagenes_1; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_detalle_imagenes_1_line" style="vertical-align: top;padding: 0px">
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_detalle_imagenes_1'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_detalle_imagenes_1'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_imagenes_1_mob_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_detalle_imagenes_1'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_imagenes_1_mob_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_imagenes_1_mob_script_case_init'] ]['gs_form_conducta_imagenes_1_mob']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_imagenes_1_mob_script_case_init'] ]['gs_form_conducta_imagenes_1_mob']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_imagenes_1_mob_script_case_init'] ]['gs_form_conducta_imagenes_1_mob']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_imagenes_1_mob_script_case_init'] ]['gs_form_conducta_imagenes_1_mob']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_imagenes_1_mob_script_case_init'] ]['gs_form_conducta_imagenes_1_mob']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_imagenes_1_mob_script_case_init'] ]['gs_form_conducta_imagenes_1_mob']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_imagenes_1_mob_script_case_init'] ]['gs_form_conducta_imagenes_1_mob']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_imagenes_1_mob_script_case_init'] ]['gs_form_conducta_imagenes_1_mob']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_imagenes_1_mob_script_case_init'] ]['gs_form_conducta_imagenes_1_mob']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_imagenes_1_mob_script_case_init'] ]['gs_form_conducta_imagenes_1_mob']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_imagenes_1_mob_script_case_init'] ]['gs_form_conducta_imagenes_1_mob']['embutida_liga_qtd_reg'] = '10';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_imagenes_1_mob_script_case_init'] ]['gs_form_conducta_imagenes_1_mob']['embutida_liga_tp_pag'] = 'parcial';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_imagenes_1_mob_script_case_init'] ]['gs_form_conducta_imagenes_1_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_imagenes_1_mob_script_case_init'] ]['gs_form_conducta_imagenes_1_mob']['foreign_key']['consulta'] = $this->nmgp_dados_form['consulta'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_imagenes_1_mob_script_case_init'] ]['gs_form_conducta_imagenes_1_mob']['foreign_key']['control'] = $this->nmgp_dados_form['control'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_imagenes_1_mob_script_case_init'] ]['gs_form_conducta_imagenes_1_mob']['where_filter'] = "consulta = " . $this->nmgp_dados_form['consulta'] . " AND control = " . $this->nmgp_dados_form['control'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_imagenes_1_mob_script_case_init'] ]['gs_form_conducta_imagenes_1_mob']['where_detal']  = "consulta = " . $this->nmgp_dados_form['consulta'] . " AND control = " . $this->nmgp_dados_form['control'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_imagenes_1_mob_script_case_init'] ]['gs_form_conducta_mob']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_imagenes_1_mob_script_case_init'] ]['gs_form_conducta_imagenes_1_mob']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'gs_form_conducta_mob_empty.htm' : $this->Ini->link_gs_form_conducta_imagenes_1_mob_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y';
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_imagenes_1_mob_script_case_init'] ]['gs_form_conducta_imagenes_1_mob'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_imagenes_1_mob_script_case_init'] ]['gs_form_conducta_imagenes_1'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_detalle_imagenes_1']) && 'nmsc_iframe_liga_gs_form_conducta_imagenes_1_mob' != $this->Ini->sc_lig_target['C_@scinf_detalle_imagenes_1'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_detalle_imagenes_1'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_imagenes_1_mob_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_detalle_imagenes_1'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_gs_form_conducta_imagenes_1_mob"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="100" width="100%" name="nmsc_iframe_liga_gs_form_conducta_imagenes_1_mob"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_detalle_imagenes_1_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_detalle_imagenes_1_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_detalle_imagenes_1_dumb = ('' == $sStyleHidden_detalle_imagenes_1) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_detalle_imagenes_1_dumb" style="<?php echo $sStyleHidden_detalle_imagenes_1_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont">Exámenes Paraclínicos</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['para_cups']))
    {
        $this->nm_new_label['para_cups'] = "CUPS / SOAT";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $para_cups = $this->para_cups;
   $sStyleHidden_para_cups = '';
   if (isset($this->nmgp_cmp_hidden['para_cups']) && $this->nmgp_cmp_hidden['para_cups'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['para_cups']);
       $sStyleHidden_para_cups = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_para_cups = 'display: none;';
   $sStyleReadInp_para_cups = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['para_cups']) && $this->nmgp_cmp_readonly['para_cups'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['para_cups']);
       $sStyleReadLab_para_cups = '';
       $sStyleReadInp_para_cups = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['para_cups']) && $this->nmgp_cmp_hidden['para_cups'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="para_cups" value="<?php echo $this->form_encode_input($para_cups) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_para_cups_line" id="hidden_field_data_para_cups" style="<?php echo $sStyleHidden_para_cups; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_para_cups_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_para_cups_label" style=""><span id="id_label_para_cups"><?php echo $this->nm_new_label['para_cups']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["para_cups"]) &&  $this->nmgp_cmp_readonly["para_cups"] == "on") { 

 ?>
<input type="hidden" name="para_cups" value="<?php echo $this->form_encode_input($para_cups) . "\">" . $para_cups . ""; ?>
<?php } else { ?>
<span id="id_read_on_para_cups" class="sc-ui-readonly-para_cups css_para_cups_line" style="<?php echo $sStyleReadLab_para_cups; ?>"><?php echo $this->form_format_readonly("para_cups", $this->form_encode_input($this->para_cups)); ?></span><span id="id_read_off_para_cups" class="css_read_off_para_cups<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_para_cups; ?>">
 <input class="sc-js-input scFormObjectOdd css_para_cups_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_para_cups" type=text name="para_cups" value="<?php echo $this->form_encode_input($para_cups) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php
   $Sc_iframe_master = ($this->Embutida_call) ? 'nmgp_iframe_ret*scinnmsc_iframe_liga_gs_form_conducta_mob*scout' : '';
   if (isset($this->Ini->sc_lig_md5["gs_grid_list_cups"]) && $this->Ini->sc_lig_md5["gs_grid_list_cups"] == "S") {
       $Parms_Lig  = "nmgp_url_saida*scin*scoutnmgp_parms_ret*scinF1,para_cups,codigo*scoutnm_evt_ret_busca*scinsc_gs_form_conducta_para_cups_onchange(this)*scout" . $Sc_iframe_master;
       $Md5_Lig    = "@SC_par@" . $this->form_encode_input($this->Ini->sc_page) . "@SC_par@gs_form_conducta_mob@SC_par@" . md5($Parms_Lig);
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['Lig_Md5'][md5($Parms_Lig)] = $Parms_Lig;
   } else {
       $Md5_Lig  = "nmgp_url_saida*scin*scoutnmgp_parms_ret*scinF1,para_cups,codigo*scoutnm_evt_ret_busca*scinsc_gs_form_conducta_para_cups_onchange(this)*scout" . $Sc_iframe_master;
   }
?>

<?php if (!$this->Ini->Export_img_zip) { ?><?php echo nmButtonOutput($this->arr_buttons, "bform_captura", "nm_submit_cap('" . $this->Ini->link_gs_grid_list_cups_cons_psq. "', '" . $Md5_Lig . "')", "nm_submit_cap('" . $this->Ini->link_gs_grid_list_cups_cons_psq. "', '" . $Md5_Lig . "')", "cap_para_cups", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php } ?>
<?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_para_cups_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_para_cups_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['para_idcups']))
    {
        $this->nm_new_label['para_idcups'] = "Descripción";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $para_idcups = $this->para_idcups;
   $sStyleHidden_para_idcups = '';
   if (isset($this->nmgp_cmp_hidden['para_idcups']) && $this->nmgp_cmp_hidden['para_idcups'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['para_idcups']);
       $sStyleHidden_para_idcups = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_para_idcups = 'display: none;';
   $sStyleReadInp_para_idcups = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['para_idcups']) && $this->nmgp_cmp_readonly['para_idcups'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['para_idcups']);
       $sStyleReadLab_para_idcups = '';
       $sStyleReadInp_para_idcups = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['para_idcups']) && $this->nmgp_cmp_hidden['para_idcups'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="para_idcups" value="<?php echo $this->form_encode_input($para_idcups) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_para_idcups_line" id="hidden_field_data_para_idcups" style="<?php echo $sStyleHidden_para_idcups; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_para_idcups_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_para_idcups_label" style=""><span id="id_label_para_idcups"><?php echo $this->nm_new_label['para_idcups']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["para_idcups"]) &&  $this->nmgp_cmp_readonly["para_idcups"] == "on") { 

 ?>
<input type="hidden" name="para_idcups" value="<?php echo $this->form_encode_input($para_idcups) . "\">" . $para_idcups . ""; ?>
<?php } else { ?>

<?php
$aRecData['para_idcups'] = $this->para_idcups;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['Lookup_para_idcups']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['Lookup_para_idcups'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['Lookup_para_idcups']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['Lookup_para_idcups'] = array(); 
    }

   $old_value_img_idcups = $this->img_idcups;
   $old_value_para_idcups = $this->para_idcups;
   $old_value_proce_idcups = $this->proce_idcups;
   $old_value_intercon_descripcion = $this->intercon_descripcion;
   $old_value_dias_incapacidad = $this->dias_incapacidad;
   $old_value_fecha_incap = $this->fecha_incap;
   $old_value_fecha_fin = $this->fecha_fin;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("para_idcups");

   $unformatted_value_img_idcups = $this->img_idcups;
   $unformatted_value_para_idcups = $this->para_idcups;
   $unformatted_value_proce_idcups = $this->proce_idcups;
   $unformatted_value_intercon_descripcion = $this->intercon_descripcion;
   $unformatted_value_dias_incapacidad = $this->dias_incapacidad;
   $unformatted_value_fecha_incap = $this->fecha_incap;
   $unformatted_value_fecha_fin = $this->fecha_fin;

   $enviar_notificacion_val_str = "''";
   if (!empty($this->enviar_notificacion))
   {
       if (is_array($this->enviar_notificacion))
       {
           $Tmp_array = $this->enviar_notificacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->enviar_notificacion);
       }
       $enviar_notificacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $enviar_notificacion_val_str)
          {
             $enviar_notificacion_val_str .= ", ";
          }
          $enviar_notificacion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $tele_medicina_val_str = "''";
   if (!empty($this->tele_medicina))
   {
       if (is_array($this->tele_medicina))
       {
           $Tmp_array = $this->tele_medicina;
       }
       else
       {
           $Tmp_array = explode(";", $this->tele_medicina);
       }
       $tele_medicina_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $tele_medicina_val_str)
          {
             $tele_medicina_val_str .= ", ";
          }
          $tele_medicina_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_cups, descripcion FROM gs_list_cups WHERE (id_cups > 9298 AND id_cups < 11157) AND id_cups = " . substr($this->Db->qstr($this->para_idcups), 1, -1) . " ORDER BY frecuencia DESC";

   $this->img_idcups = $old_value_img_idcups;
   $this->para_idcups = $old_value_para_idcups;
   $this->proce_idcups = $old_value_proce_idcups;
   $this->intercon_descripcion = $old_value_intercon_descripcion;
   $this->dias_incapacidad = $old_value_dias_incapacidad;
   $this->fecha_incap = $old_value_fecha_incap;
   $this->fecha_fin = $old_value_fecha_fin;

   if ('' != $this->para_idcups)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['Lookup_para_idcups'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_para_idcups])) ? $aLookup[0][$unformatted_value_para_idcups] : $this->para_idcups;
$para_idcups_look = (isset($aLookup[0][$unformatted_value_para_idcups])) ? $aLookup[0][$unformatted_value_para_idcups] : $this->para_idcups;
?>
<span id="id_read_on_para_idcups" class="sc-ui-readonly-para_idcups css_para_idcups_line" style="<?php echo $sStyleReadLab_para_idcups; ?>"><?php echo $this->form_format_readonly("para_idcups", str_replace("<", "&lt;", $para_idcups_look)); ?></span><span id="id_read_off_para_idcups" class="css_read_off_para_idcups<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_para_idcups; ?>">
 <input class="sc-js-input scFormObjectOdd css_para_idcups_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_para_idcups" type=text name="para_idcups" value="<?php echo $this->form_encode_input($para_idcups) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 20, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['para_idcups']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['para_idcups']['symbol_fmt']; ?>, allowNegative: true, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['para_idcups']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['para_idcups'] = $this->para_idcups;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['Lookup_para_idcups']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['Lookup_para_idcups'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['Lookup_para_idcups']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['Lookup_para_idcups'] = array(); 
    }

   $old_value_img_idcups = $this->img_idcups;
   $old_value_para_idcups = $this->para_idcups;
   $old_value_proce_idcups = $this->proce_idcups;
   $old_value_intercon_descripcion = $this->intercon_descripcion;
   $old_value_dias_incapacidad = $this->dias_incapacidad;
   $old_value_fecha_incap = $this->fecha_incap;
   $old_value_fecha_fin = $this->fecha_fin;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("para_idcups");

   $unformatted_value_img_idcups = $this->img_idcups;
   $unformatted_value_para_idcups = $this->para_idcups;
   $unformatted_value_proce_idcups = $this->proce_idcups;
   $unformatted_value_intercon_descripcion = $this->intercon_descripcion;
   $unformatted_value_dias_incapacidad = $this->dias_incapacidad;
   $unformatted_value_fecha_incap = $this->fecha_incap;
   $unformatted_value_fecha_fin = $this->fecha_fin;

   $enviar_notificacion_val_str = "''";
   if (!empty($this->enviar_notificacion))
   {
       if (is_array($this->enviar_notificacion))
       {
           $Tmp_array = $this->enviar_notificacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->enviar_notificacion);
       }
       $enviar_notificacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $enviar_notificacion_val_str)
          {
             $enviar_notificacion_val_str .= ", ";
          }
          $enviar_notificacion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $tele_medicina_val_str = "''";
   if (!empty($this->tele_medicina))
   {
       if (is_array($this->tele_medicina))
       {
           $Tmp_array = $this->tele_medicina;
       }
       else
       {
           $Tmp_array = explode(";", $this->tele_medicina);
       }
       $tele_medicina_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $tele_medicina_val_str)
          {
             $tele_medicina_val_str .= ", ";
          }
          $tele_medicina_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_cups, descripcion FROM gs_list_cups WHERE (id_cups > 9298 AND id_cups < 11157) AND id_cups = " . substr($this->Db->qstr($this->para_idcups), 1, -1) . " ORDER BY frecuencia DESC";

   $this->img_idcups = $old_value_img_idcups;
   $this->para_idcups = $old_value_para_idcups;
   $this->proce_idcups = $old_value_proce_idcups;
   $this->intercon_descripcion = $old_value_intercon_descripcion;
   $this->dias_incapacidad = $old_value_dias_incapacidad;
   $this->fecha_incap = $old_value_fecha_incap;
   $this->fecha_fin = $old_value_fecha_fin;

   if ('' != $this->para_idcups)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['Lookup_para_idcups'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_para_idcups])) ? $aLookup[0][$unformatted_value_para_idcups] : '';
$para_idcups_look = (isset($aLookup[0][$unformatted_value_para_idcups])) ? $aLookup[0][$unformatted_value_para_idcups] : '';
?>
<input type="text" id="id_ac_para_idcups" name="para_idcups_autocomp" class="scFormObjectOdd sc-ui-autocomp-para_idcups css_para_idcups_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="30" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 20, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['para_idcups']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['para_idcups']['symbol_fmt']; ?>, allowNegative: true, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['para_idcups']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_para_idcups_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_para_idcups_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['para_comentarios']))
    {
        $this->nm_new_label['para_comentarios'] = "Anotaciones";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $para_comentarios = $this->para_comentarios;
   $sStyleHidden_para_comentarios = '';
   if (isset($this->nmgp_cmp_hidden['para_comentarios']) && $this->nmgp_cmp_hidden['para_comentarios'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['para_comentarios']);
       $sStyleHidden_para_comentarios = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_para_comentarios = 'display: none;';
   $sStyleReadInp_para_comentarios = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['para_comentarios']) && $this->nmgp_cmp_readonly['para_comentarios'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['para_comentarios']);
       $sStyleReadLab_para_comentarios = '';
       $sStyleReadInp_para_comentarios = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['para_comentarios']) && $this->nmgp_cmp_hidden['para_comentarios'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="para_comentarios" value="<?php echo $this->form_encode_input($para_comentarios) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_para_comentarios_line" id="hidden_field_data_para_comentarios" style="<?php echo $sStyleHidden_para_comentarios; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_para_comentarios_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_para_comentarios_label" style=""><span id="id_label_para_comentarios"><?php echo $this->nm_new_label['para_comentarios']; ?></span></span><br>
<?php
$para_comentarios_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($para_comentarios));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["para_comentarios"]) &&  $this->nmgp_cmp_readonly["para_comentarios"] == "on") { 

 ?>
<input type="hidden" name="para_comentarios" value="<?php echo $this->form_encode_input($para_comentarios) . "\">" . $para_comentarios_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_para_comentarios" class="sc-ui-readonly-para_comentarios css_para_comentarios_line" style="<?php echo $sStyleReadLab_para_comentarios; ?>"><?php echo $this->form_format_readonly("para_comentarios", $this->form_encode_input($para_comentarios_val)); ?></span><span id="id_read_off_para_comentarios" class="css_read_off_para_comentarios<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_para_comentarios; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_para_comentarios_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="para_comentarios" id="id_sc_field_para_comentarios" rows="1" cols="10"
 alt="{datatype: 'text', maxLength: 32000, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $para_comentarios; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_para_comentarios_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_para_comentarios_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['boton_para']))
    {
        $this->nm_new_label['boton_para'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $boton_para = $this->boton_para;
   $sStyleHidden_boton_para = '';
   if (isset($this->nmgp_cmp_hidden['boton_para']) && $this->nmgp_cmp_hidden['boton_para'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['boton_para']);
       $sStyleHidden_boton_para = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_boton_para = 'display: none;';
   $sStyleReadInp_boton_para = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['boton_para']) && $this->nmgp_cmp_readonly['boton_para'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['boton_para']);
       $sStyleReadLab_boton_para = '';
       $sStyleReadInp_boton_para = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['boton_para']) && $this->nmgp_cmp_hidden['boton_para'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="boton_para" value="<?php echo $this->form_encode_input($boton_para) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_boton_para_line" id="hidden_field_data_boton_para" style="<?php echo $sStyleHidden_boton_para; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_boton_para_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_boton_para_label" style=""><span id="id_label_boton_para"><?php echo $this->nm_new_label['boton_para']; ?></span></span><br><span id="id_ajax_label_boton_para"><?php echo $boton_para?></span>
<input type="hidden" name="boton_para" value="<?php echo $this->form_encode_input($boton_para); ?>">
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_boton_para_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_boton_para_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_boton_para_dumb = ('' == $sStyleHidden_boton_para) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_boton_para_dumb" style="<?php echo $sStyleHidden_boton_para_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_3"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_3"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_3" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['detalle_paraclinicos']))
    {
        $this->nm_new_label['detalle_paraclinicos'] = "detalle_paraclinicos";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $detalle_paraclinicos = $this->detalle_paraclinicos;
   $sStyleHidden_detalle_paraclinicos = '';
   if (isset($this->nmgp_cmp_hidden['detalle_paraclinicos']) && $this->nmgp_cmp_hidden['detalle_paraclinicos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['detalle_paraclinicos']);
       $sStyleHidden_detalle_paraclinicos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_detalle_paraclinicos = 'display: none;';
   $sStyleReadInp_detalle_paraclinicos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['detalle_paraclinicos']) && $this->nmgp_cmp_readonly['detalle_paraclinicos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['detalle_paraclinicos']);
       $sStyleReadLab_detalle_paraclinicos = '';
       $sStyleReadInp_detalle_paraclinicos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['detalle_paraclinicos']) && $this->nmgp_cmp_hidden['detalle_paraclinicos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="detalle_paraclinicos" value="<?php echo $this->form_encode_input($detalle_paraclinicos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_detalle_paraclinicos_line" id="hidden_field_data_detalle_paraclinicos" style="<?php echo $sStyleHidden_detalle_paraclinicos; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_detalle_paraclinicos_line" style="vertical-align: top;padding: 0px">
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_detalle_paraclinicos'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_detalle_paraclinicos'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_paraclinicos_mob_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_detalle_paraclinicos'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_paraclinicos_mob_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_paraclinicos_mob_script_case_init'] ]['gs_form_conducta_paraclinicos_mob']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_paraclinicos_mob_script_case_init'] ]['gs_form_conducta_paraclinicos_mob']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_paraclinicos_mob_script_case_init'] ]['gs_form_conducta_paraclinicos_mob']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_paraclinicos_mob_script_case_init'] ]['gs_form_conducta_paraclinicos_mob']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_paraclinicos_mob_script_case_init'] ]['gs_form_conducta_paraclinicos_mob']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_paraclinicos_mob_script_case_init'] ]['gs_form_conducta_paraclinicos_mob']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_paraclinicos_mob_script_case_init'] ]['gs_form_conducta_paraclinicos_mob']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_paraclinicos_mob_script_case_init'] ]['gs_form_conducta_paraclinicos_mob']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_paraclinicos_mob_script_case_init'] ]['gs_form_conducta_paraclinicos_mob']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_paraclinicos_mob_script_case_init'] ]['gs_form_conducta_paraclinicos_mob']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_paraclinicos_mob_script_case_init'] ]['gs_form_conducta_paraclinicos_mob']['embutida_liga_qtd_reg'] = '10';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_paraclinicos_mob_script_case_init'] ]['gs_form_conducta_paraclinicos_mob']['embutida_liga_tp_pag'] = 'parcial';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_paraclinicos_mob_script_case_init'] ]['gs_form_conducta_paraclinicos_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_paraclinicos_mob_script_case_init'] ]['gs_form_conducta_paraclinicos_mob']['foreign_key']['consulta'] = $this->nmgp_dados_form['consulta'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_paraclinicos_mob_script_case_init'] ]['gs_form_conducta_paraclinicos_mob']['foreign_key']['control'] = $this->nmgp_dados_form['control'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_paraclinicos_mob_script_case_init'] ]['gs_form_conducta_paraclinicos_mob']['where_filter'] = "consulta = " . $this->nmgp_dados_form['consulta'] . " AND control = " . $this->nmgp_dados_form['control'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_paraclinicos_mob_script_case_init'] ]['gs_form_conducta_paraclinicos_mob']['where_detal']  = "consulta = " . $this->nmgp_dados_form['consulta'] . " AND control = " . $this->nmgp_dados_form['control'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_paraclinicos_mob_script_case_init'] ]['gs_form_conducta_mob']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_paraclinicos_mob_script_case_init'] ]['gs_form_conducta_paraclinicos_mob']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'gs_form_conducta_mob_empty.htm' : $this->Ini->link_gs_form_conducta_paraclinicos_mob_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y';
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_paraclinicos_mob_script_case_init'] ]['gs_form_conducta_paraclinicos_mob'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_paraclinicos_mob_script_case_init'] ]['gs_form_conducta_paraclinicos'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_detalle_paraclinicos']) && 'nmsc_iframe_liga_gs_form_conducta_paraclinicos_mob' != $this->Ini->sc_lig_target['C_@scinf_detalle_paraclinicos'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_detalle_paraclinicos'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_paraclinicos_mob_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_detalle_paraclinicos'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_gs_form_conducta_paraclinicos_mob"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="100" width="100%" name="nmsc_iframe_liga_gs_form_conducta_paraclinicos_mob"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_detalle_paraclinicos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_detalle_paraclinicos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_detalle_paraclinicos_dumb = ('' == $sStyleHidden_detalle_paraclinicos) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_detalle_paraclinicos_dumb" style="<?php echo $sStyleHidden_detalle_paraclinicos_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont">Procedimientos</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['tipo_procedimiento']))
    {
        $this->nm_new_label['tipo_procedimiento'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tipo_procedimiento = $this->tipo_procedimiento;
   $sStyleHidden_tipo_procedimiento = '';
   if (isset($this->nmgp_cmp_hidden['tipo_procedimiento']) && $this->nmgp_cmp_hidden['tipo_procedimiento'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tipo_procedimiento']);
       $sStyleHidden_tipo_procedimiento = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tipo_procedimiento = 'display: none;';
   $sStyleReadInp_tipo_procedimiento = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tipo_procedimiento']) && $this->nmgp_cmp_readonly['tipo_procedimiento'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tipo_procedimiento']);
       $sStyleReadLab_tipo_procedimiento = '';
       $sStyleReadInp_tipo_procedimiento = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tipo_procedimiento']) && $this->nmgp_cmp_hidden['tipo_procedimiento'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="tipo_procedimiento" value="<?php echo $this->form_encode_input($tipo_procedimiento) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tipo_procedimiento_line" id="hidden_field_data_tipo_procedimiento" style="<?php echo $sStyleHidden_tipo_procedimiento; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tipo_procedimiento_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_procedimiento"]) &&  $this->nmgp_cmp_readonly["tipo_procedimiento"] == "on") { 

 if ("1" == $this->tipo_procedimiento) { $tipo_procedimiento_look = "Quirúrgico";} 
 if ("2" == $this->tipo_procedimiento) { $tipo_procedimiento_look = "No Quirúrgico";} 
?>
<input type="hidden" name="tipo_procedimiento" value="<?php echo $this->form_encode_input($tipo_procedimiento) . "\">" . $tipo_procedimiento_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->tipo_procedimiento) { $tipo_procedimiento_look = "Quirúrgico";} 
 if ("2" == $this->tipo_procedimiento) { $tipo_procedimiento_look = "No Quirúrgico";} 
?>
<span id="id_read_on_tipo_procedimiento"  class="css_tipo_procedimiento_line" style="<?php echo $sStyleReadLab_tipo_procedimiento; ?>"><?php echo $this->form_format_readonly("tipo_procedimiento", $this->form_encode_input($tipo_procedimiento_look)); ?></span><span id="id_read_off_tipo_procedimiento" class="css_read_off_tipo_procedimiento css_tipo_procedimiento_line" style="<?php echo $sStyleReadInp_tipo_procedimiento; ?>"><div id="idAjaxRadio_tipo_procedimiento" style="display: inline-block"  class="css_tipo_procedimiento_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_tipo_procedimiento_line"><?php $tempOptionId = "id-opt-tipo_procedimiento" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-tipo_procedimiento sc-ui-radio-tipo_procedimiento" type=radio name="tipo_procedimiento" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['Lookup_tipo_procedimiento'][] = '1'; ?>
<?php  if ("1" == $this->tipo_procedimiento)  { echo " checked" ;} ?><?php  if (empty($this->tipo_procedimiento)) { echo " checked" ;} ?>  onClick="do_ajax_gs_form_conducta_mob_event_tipo_procedimiento_onclick();" ><label for="<?php echo $tempOptionId ?>">Quirúrgico</label></TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_tipo_procedimiento_line"><?php $tempOptionId = "id-opt-tipo_procedimiento" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-tipo_procedimiento sc-ui-radio-tipo_procedimiento" type=radio name="tipo_procedimiento" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['Lookup_tipo_procedimiento'][] = '2'; ?>
<?php  if ("2" == $this->tipo_procedimiento)  { echo " checked" ;} ?>  onClick="do_ajax_gs_form_conducta_mob_event_tipo_procedimiento_onclick();" ><label for="<?php echo $tempOptionId ?>">No Quirúrgico</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipo_procedimiento_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_procedimiento_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_tipo_procedimiento_dumb = ('' == $sStyleHidden_tipo_procedimiento) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_tipo_procedimiento_dumb" style="<?php echo $sStyleHidden_tipo_procedimiento_dumb; ?>"></TD>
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
    if (!isset($this->nm_new_label['proce_codcups']))
    {
        $this->nm_new_label['proce_codcups'] = "CUPS / SOAT";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $proce_codcups = $this->proce_codcups;
   $sStyleHidden_proce_codcups = '';
   if (isset($this->nmgp_cmp_hidden['proce_codcups']) && $this->nmgp_cmp_hidden['proce_codcups'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['proce_codcups']);
       $sStyleHidden_proce_codcups = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_proce_codcups = 'display: none;';
   $sStyleReadInp_proce_codcups = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['proce_codcups']) && $this->nmgp_cmp_readonly['proce_codcups'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['proce_codcups']);
       $sStyleReadLab_proce_codcups = '';
       $sStyleReadInp_proce_codcups = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['proce_codcups']) && $this->nmgp_cmp_hidden['proce_codcups'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="proce_codcups" value="<?php echo $this->form_encode_input($proce_codcups) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_proce_codcups_line" id="hidden_field_data_proce_codcups" style="<?php echo $sStyleHidden_proce_codcups; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_proce_codcups_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_proce_codcups_label" style=""><span id="id_label_proce_codcups"><?php echo $this->nm_new_label['proce_codcups']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["proce_codcups"]) &&  $this->nmgp_cmp_readonly["proce_codcups"] == "on") { 

 ?>
<input type="hidden" name="proce_codcups" value="<?php echo $this->form_encode_input($proce_codcups) . "\">" . $proce_codcups . ""; ?>
<?php } else { ?>
<span id="id_read_on_proce_codcups" class="sc-ui-readonly-proce_codcups css_proce_codcups_line" style="<?php echo $sStyleReadLab_proce_codcups; ?>"><?php echo $this->form_format_readonly("proce_codcups", $this->form_encode_input($this->proce_codcups)); ?></span><span id="id_read_off_proce_codcups" class="css_read_off_proce_codcups<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_proce_codcups; ?>">
 <input class="sc-js-input scFormObjectOdd css_proce_codcups_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_proce_codcups" type=text name="proce_codcups" value="<?php echo $this->form_encode_input($proce_codcups) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php
   $Sc_iframe_master = ($this->Embutida_call) ? 'nmgp_iframe_ret*scinnmsc_iframe_liga_gs_form_conducta_mob*scout' : '';
   if (isset($this->Ini->sc_lig_md5["gs_grid_list_cups"]) && $this->Ini->sc_lig_md5["gs_grid_list_cups"] == "S") {
       $Parms_Lig  = "nmgp_url_saida*scin*scoutnmgp_parms_ret*scinF1,proce_codcups,codigo*scoutnm_evt_ret_busca*scinsc_gs_form_conducta_proce_codcups_onchange(this)*scout" . $Sc_iframe_master;
       $Md5_Lig    = "@SC_par@" . $this->form_encode_input($this->Ini->sc_page) . "@SC_par@gs_form_conducta_mob@SC_par@" . md5($Parms_Lig);
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['Lig_Md5'][md5($Parms_Lig)] = $Parms_Lig;
   } else {
       $Md5_Lig  = "nmgp_url_saida*scin*scoutnmgp_parms_ret*scinF1,proce_codcups,codigo*scoutnm_evt_ret_busca*scinsc_gs_form_conducta_proce_codcups_onchange(this)*scout" . $Sc_iframe_master;
   }
?>

<?php if (!$this->Ini->Export_img_zip) { ?><?php echo nmButtonOutput($this->arr_buttons, "bform_captura", "nm_submit_cap('" . $this->Ini->link_gs_grid_list_cups_cons_psq. "', '" . $Md5_Lig . "')", "nm_submit_cap('" . $this->Ini->link_gs_grid_list_cups_cons_psq. "', '" . $Md5_Lig . "')", "cap_proce_codcups", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php } ?>
<?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_proce_codcups_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_proce_codcups_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['proce_idcups']))
    {
        $this->nm_new_label['proce_idcups'] = "Descripción";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $proce_idcups = $this->proce_idcups;
   $sStyleHidden_proce_idcups = '';
   if (isset($this->nmgp_cmp_hidden['proce_idcups']) && $this->nmgp_cmp_hidden['proce_idcups'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['proce_idcups']);
       $sStyleHidden_proce_idcups = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_proce_idcups = 'display: none;';
   $sStyleReadInp_proce_idcups = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['proce_idcups']) && $this->nmgp_cmp_readonly['proce_idcups'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['proce_idcups']);
       $sStyleReadLab_proce_idcups = '';
       $sStyleReadInp_proce_idcups = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['proce_idcups']) && $this->nmgp_cmp_hidden['proce_idcups'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="proce_idcups" value="<?php echo $this->form_encode_input($proce_idcups) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_proce_idcups_line" id="hidden_field_data_proce_idcups" style="<?php echo $sStyleHidden_proce_idcups; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_proce_idcups_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_proce_idcups_label" style=""><span id="id_label_proce_idcups"><?php echo $this->nm_new_label['proce_idcups']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["proce_idcups"]) &&  $this->nmgp_cmp_readonly["proce_idcups"] == "on") { 

 ?>
<input type="hidden" name="proce_idcups" value="<?php echo $this->form_encode_input($proce_idcups) . "\">" . $proce_idcups . ""; ?>
<?php } else { ?>

<?php
$aRecData['proce_idcups'] = $this->proce_idcups;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['Lookup_proce_idcups']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['Lookup_proce_idcups'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['Lookup_proce_idcups']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['Lookup_proce_idcups'] = array(); 
    }

   $old_value_img_idcups = $this->img_idcups;
   $old_value_para_idcups = $this->para_idcups;
   $old_value_proce_idcups = $this->proce_idcups;
   $old_value_intercon_descripcion = $this->intercon_descripcion;
   $old_value_dias_incapacidad = $this->dias_incapacidad;
   $old_value_fecha_incap = $this->fecha_incap;
   $old_value_fecha_fin = $this->fecha_fin;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("proce_idcups");

   $unformatted_value_img_idcups = $this->img_idcups;
   $unformatted_value_para_idcups = $this->para_idcups;
   $unformatted_value_proce_idcups = $this->proce_idcups;
   $unformatted_value_intercon_descripcion = $this->intercon_descripcion;
   $unformatted_value_dias_incapacidad = $this->dias_incapacidad;
   $unformatted_value_fecha_incap = $this->fecha_incap;
   $unformatted_value_fecha_fin = $this->fecha_fin;

   $enviar_notificacion_val_str = "''";
   if (!empty($this->enviar_notificacion))
   {
       if (is_array($this->enviar_notificacion))
       {
           $Tmp_array = $this->enviar_notificacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->enviar_notificacion);
       }
       $enviar_notificacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $enviar_notificacion_val_str)
          {
             $enviar_notificacion_val_str .= ", ";
          }
          $enviar_notificacion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $tele_medicina_val_str = "''";
   if (!empty($this->tele_medicina))
   {
       if (is_array($this->tele_medicina))
       {
           $Tmp_array = $this->tele_medicina;
       }
       else
       {
           $Tmp_array = explode(";", $this->tele_medicina);
       }
       $tele_medicina_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $tele_medicina_val_str)
          {
             $tele_medicina_val_str .= ", ";
          }
          $tele_medicina_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_cups, descripcion FROM gs_list_cups WHERE (" . $_SESSION['sentencia'] . ") AND id_cups = " . substr($this->Db->qstr($this->proce_idcups), 1, -1) . " ORDER BY frecuencia DESC";

   $this->img_idcups = $old_value_img_idcups;
   $this->para_idcups = $old_value_para_idcups;
   $this->proce_idcups = $old_value_proce_idcups;
   $this->intercon_descripcion = $old_value_intercon_descripcion;
   $this->dias_incapacidad = $old_value_dias_incapacidad;
   $this->fecha_incap = $old_value_fecha_incap;
   $this->fecha_fin = $old_value_fecha_fin;

   if ('' != $this->proce_idcups)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['Lookup_proce_idcups'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_proce_idcups])) ? $aLookup[0][$unformatted_value_proce_idcups] : $this->proce_idcups;
$proce_idcups_look = (isset($aLookup[0][$unformatted_value_proce_idcups])) ? $aLookup[0][$unformatted_value_proce_idcups] : $this->proce_idcups;
?>
<span id="id_read_on_proce_idcups" class="sc-ui-readonly-proce_idcups css_proce_idcups_line" style="<?php echo $sStyleReadLab_proce_idcups; ?>"><?php echo $this->form_format_readonly("proce_idcups", str_replace("<", "&lt;", $proce_idcups_look)); ?></span><span id="id_read_off_proce_idcups" class="css_read_off_proce_idcups<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_proce_idcups; ?>">
 <input class="sc-js-input scFormObjectOdd css_proce_idcups_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_proce_idcups" type=text name="proce_idcups" value="<?php echo $this->form_encode_input($proce_idcups) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 20, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['proce_idcups']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['proce_idcups']['symbol_fmt']; ?>, allowNegative: true, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['proce_idcups']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['proce_idcups'] = $this->proce_idcups;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['Lookup_proce_idcups']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['Lookup_proce_idcups'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['Lookup_proce_idcups']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['Lookup_proce_idcups'] = array(); 
    }

   $old_value_img_idcups = $this->img_idcups;
   $old_value_para_idcups = $this->para_idcups;
   $old_value_proce_idcups = $this->proce_idcups;
   $old_value_intercon_descripcion = $this->intercon_descripcion;
   $old_value_dias_incapacidad = $this->dias_incapacidad;
   $old_value_fecha_incap = $this->fecha_incap;
   $old_value_fecha_fin = $this->fecha_fin;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("proce_idcups");

   $unformatted_value_img_idcups = $this->img_idcups;
   $unformatted_value_para_idcups = $this->para_idcups;
   $unformatted_value_proce_idcups = $this->proce_idcups;
   $unformatted_value_intercon_descripcion = $this->intercon_descripcion;
   $unformatted_value_dias_incapacidad = $this->dias_incapacidad;
   $unformatted_value_fecha_incap = $this->fecha_incap;
   $unformatted_value_fecha_fin = $this->fecha_fin;

   $enviar_notificacion_val_str = "''";
   if (!empty($this->enviar_notificacion))
   {
       if (is_array($this->enviar_notificacion))
       {
           $Tmp_array = $this->enviar_notificacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->enviar_notificacion);
       }
       $enviar_notificacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $enviar_notificacion_val_str)
          {
             $enviar_notificacion_val_str .= ", ";
          }
          $enviar_notificacion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $tele_medicina_val_str = "''";
   if (!empty($this->tele_medicina))
   {
       if (is_array($this->tele_medicina))
       {
           $Tmp_array = $this->tele_medicina;
       }
       else
       {
           $Tmp_array = explode(";", $this->tele_medicina);
       }
       $tele_medicina_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $tele_medicina_val_str)
          {
             $tele_medicina_val_str .= ", ";
          }
          $tele_medicina_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_cups, descripcion FROM gs_list_cups WHERE (" . $_SESSION['sentencia'] . ") AND id_cups = " . substr($this->Db->qstr($this->proce_idcups), 1, -1) . " ORDER BY frecuencia DESC";

   $this->img_idcups = $old_value_img_idcups;
   $this->para_idcups = $old_value_para_idcups;
   $this->proce_idcups = $old_value_proce_idcups;
   $this->intercon_descripcion = $old_value_intercon_descripcion;
   $this->dias_incapacidad = $old_value_dias_incapacidad;
   $this->fecha_incap = $old_value_fecha_incap;
   $this->fecha_fin = $old_value_fecha_fin;

   if ('' != $this->proce_idcups)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['Lookup_proce_idcups'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_proce_idcups])) ? $aLookup[0][$unformatted_value_proce_idcups] : '';
$proce_idcups_look = (isset($aLookup[0][$unformatted_value_proce_idcups])) ? $aLookup[0][$unformatted_value_proce_idcups] : '';
?>
<input type="text" id="id_ac_proce_idcups" name="proce_idcups_autocomp" class="scFormObjectOdd sc-ui-autocomp-proce_idcups css_proce_idcups_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="30" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 20, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['proce_idcups']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['proce_idcups']['symbol_fmt']; ?>, allowNegative: true, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['proce_idcups']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_proce_idcups_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_proce_idcups_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['proce_anotaciones']))
    {
        $this->nm_new_label['proce_anotaciones'] = "Anotaciones";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $proce_anotaciones = $this->proce_anotaciones;
   $sStyleHidden_proce_anotaciones = '';
   if (isset($this->nmgp_cmp_hidden['proce_anotaciones']) && $this->nmgp_cmp_hidden['proce_anotaciones'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['proce_anotaciones']);
       $sStyleHidden_proce_anotaciones = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_proce_anotaciones = 'display: none;';
   $sStyleReadInp_proce_anotaciones = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['proce_anotaciones']) && $this->nmgp_cmp_readonly['proce_anotaciones'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['proce_anotaciones']);
       $sStyleReadLab_proce_anotaciones = '';
       $sStyleReadInp_proce_anotaciones = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['proce_anotaciones']) && $this->nmgp_cmp_hidden['proce_anotaciones'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="proce_anotaciones" value="<?php echo $this->form_encode_input($proce_anotaciones) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_proce_anotaciones_line" id="hidden_field_data_proce_anotaciones" style="<?php echo $sStyleHidden_proce_anotaciones; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_proce_anotaciones_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_proce_anotaciones_label" style=""><span id="id_label_proce_anotaciones"><?php echo $this->nm_new_label['proce_anotaciones']; ?></span></span><br>
<?php
$proce_anotaciones_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($proce_anotaciones));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["proce_anotaciones"]) &&  $this->nmgp_cmp_readonly["proce_anotaciones"] == "on") { 

 ?>
<input type="hidden" name="proce_anotaciones" value="<?php echo $this->form_encode_input($proce_anotaciones) . "\">" . $proce_anotaciones_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_proce_anotaciones" class="sc-ui-readonly-proce_anotaciones css_proce_anotaciones_line" style="<?php echo $sStyleReadLab_proce_anotaciones; ?>"><?php echo $this->form_format_readonly("proce_anotaciones", $this->form_encode_input($proce_anotaciones_val)); ?></span><span id="id_read_off_proce_anotaciones" class="css_read_off_proce_anotaciones<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_proce_anotaciones; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_proce_anotaciones_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="proce_anotaciones" id="id_sc_field_proce_anotaciones" rows="1" cols="10"
 alt="{datatype: 'text', maxLength: 32000, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $proce_anotaciones; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_proce_anotaciones_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_proce_anotaciones_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['boton_proce']))
    {
        $this->nm_new_label['boton_proce'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $boton_proce = $this->boton_proce;
   $sStyleHidden_boton_proce = '';
   if (isset($this->nmgp_cmp_hidden['boton_proce']) && $this->nmgp_cmp_hidden['boton_proce'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['boton_proce']);
       $sStyleHidden_boton_proce = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_boton_proce = 'display: none;';
   $sStyleReadInp_boton_proce = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['boton_proce']) && $this->nmgp_cmp_readonly['boton_proce'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['boton_proce']);
       $sStyleReadLab_boton_proce = '';
       $sStyleReadInp_boton_proce = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['boton_proce']) && $this->nmgp_cmp_hidden['boton_proce'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="boton_proce" value="<?php echo $this->form_encode_input($boton_proce) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_boton_proce_line" id="hidden_field_data_boton_proce" style="<?php echo $sStyleHidden_boton_proce; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_boton_proce_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_boton_proce_label" style=""><span id="id_label_boton_proce"><?php echo $this->nm_new_label['boton_proce']; ?></span></span><br><span id="id_ajax_label_boton_proce"><?php echo $boton_proce?></span>
<input type="hidden" name="boton_proce" value="<?php echo $this->form_encode_input($boton_proce); ?>">
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_boton_proce_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_boton_proce_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_boton_proce_dumb = ('' == $sStyleHidden_boton_proce) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_boton_proce_dumb" style="<?php echo $sStyleHidden_boton_proce_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_6"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_6"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_6" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['detalle_procedimientos']))
    {
        $this->nm_new_label['detalle_procedimientos'] = "detalle_procedimientos";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $detalle_procedimientos = $this->detalle_procedimientos;
   $sStyleHidden_detalle_procedimientos = '';
   if (isset($this->nmgp_cmp_hidden['detalle_procedimientos']) && $this->nmgp_cmp_hidden['detalle_procedimientos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['detalle_procedimientos']);
       $sStyleHidden_detalle_procedimientos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_detalle_procedimientos = 'display: none;';
   $sStyleReadInp_detalle_procedimientos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['detalle_procedimientos']) && $this->nmgp_cmp_readonly['detalle_procedimientos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['detalle_procedimientos']);
       $sStyleReadLab_detalle_procedimientos = '';
       $sStyleReadInp_detalle_procedimientos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['detalle_procedimientos']) && $this->nmgp_cmp_hidden['detalle_procedimientos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="detalle_procedimientos" value="<?php echo $this->form_encode_input($detalle_procedimientos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_detalle_procedimientos_line" id="hidden_field_data_detalle_procedimientos" style="<?php echo $sStyleHidden_detalle_procedimientos; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_detalle_procedimientos_line" style="vertical-align: top;padding: 0px">
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_detalle_procedimientos'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_detalle_procedimientos'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_procedimientos_mob_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_detalle_procedimientos'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_procedimientos_mob_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_procedimientos_mob_script_case_init'] ]['gs_form_conducta_procedimientos_mob']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_procedimientos_mob_script_case_init'] ]['gs_form_conducta_procedimientos_mob']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_procedimientos_mob_script_case_init'] ]['gs_form_conducta_procedimientos_mob']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_procedimientos_mob_script_case_init'] ]['gs_form_conducta_procedimientos_mob']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_procedimientos_mob_script_case_init'] ]['gs_form_conducta_procedimientos_mob']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_procedimientos_mob_script_case_init'] ]['gs_form_conducta_procedimientos_mob']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_procedimientos_mob_script_case_init'] ]['gs_form_conducta_procedimientos_mob']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_procedimientos_mob_script_case_init'] ]['gs_form_conducta_procedimientos_mob']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_procedimientos_mob_script_case_init'] ]['gs_form_conducta_procedimientos_mob']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_procedimientos_mob_script_case_init'] ]['gs_form_conducta_procedimientos_mob']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_procedimientos_mob_script_case_init'] ]['gs_form_conducta_procedimientos_mob']['embutida_liga_qtd_reg'] = '10';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_procedimientos_mob_script_case_init'] ]['gs_form_conducta_procedimientos_mob']['embutida_liga_tp_pag'] = 'parcial';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_procedimientos_mob_script_case_init'] ]['gs_form_conducta_procedimientos_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_procedimientos_mob_script_case_init'] ]['gs_form_conducta_procedimientos_mob']['foreign_key']['consulta'] = $this->nmgp_dados_form['consulta'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_procedimientos_mob_script_case_init'] ]['gs_form_conducta_procedimientos_mob']['foreign_key']['control'] = $this->nmgp_dados_form['control'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_procedimientos_mob_script_case_init'] ]['gs_form_conducta_procedimientos_mob']['where_filter'] = "consulta = " . $this->nmgp_dados_form['consulta'] . " AND control = " . $this->nmgp_dados_form['control'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_procedimientos_mob_script_case_init'] ]['gs_form_conducta_procedimientos_mob']['where_detal']  = "consulta = " . $this->nmgp_dados_form['consulta'] . " AND control = " . $this->nmgp_dados_form['control'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_procedimientos_mob_script_case_init'] ]['gs_form_conducta_mob']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_procedimientos_mob_script_case_init'] ]['gs_form_conducta_procedimientos_mob']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'gs_form_conducta_mob_empty.htm' : $this->Ini->link_gs_form_conducta_procedimientos_mob_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y';
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_procedimientos_mob_script_case_init'] ]['gs_form_conducta_procedimientos_mob'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_procedimientos_mob_script_case_init'] ]['gs_form_conducta_procedimientos'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_detalle_procedimientos']) && 'nmsc_iframe_liga_gs_form_conducta_procedimientos_mob' != $this->Ini->sc_lig_target['C_@scinf_detalle_procedimientos'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_detalle_procedimientos'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_procedimientos_mob_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_detalle_procedimientos'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_gs_form_conducta_procedimientos_mob"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="100" width="100%" name="nmsc_iframe_liga_gs_form_conducta_procedimientos_mob"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_detalle_procedimientos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_detalle_procedimientos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_detalle_procedimientos_dumb = ('' == $sStyleHidden_detalle_procedimientos) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_detalle_procedimientos_dumb" style="<?php echo $sStyleHidden_detalle_procedimientos_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_7"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_7"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_7" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">Interconsulta </TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['intercon_cups']))
    {
        $this->nm_new_label['intercon_cups'] = "CUPS / SOAT";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $intercon_cups = $this->intercon_cups;
   $sStyleHidden_intercon_cups = '';
   if (isset($this->nmgp_cmp_hidden['intercon_cups']) && $this->nmgp_cmp_hidden['intercon_cups'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['intercon_cups']);
       $sStyleHidden_intercon_cups = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_intercon_cups = 'display: none;';
   $sStyleReadInp_intercon_cups = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['intercon_cups']) && $this->nmgp_cmp_readonly['intercon_cups'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['intercon_cups']);
       $sStyleReadLab_intercon_cups = '';
       $sStyleReadInp_intercon_cups = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['intercon_cups']) && $this->nmgp_cmp_hidden['intercon_cups'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="intercon_cups" value="<?php echo $this->form_encode_input($intercon_cups) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_intercon_cups_line" id="hidden_field_data_intercon_cups" style="<?php echo $sStyleHidden_intercon_cups; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_intercon_cups_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_intercon_cups_label" style=""><span id="id_label_intercon_cups"><?php echo $this->nm_new_label['intercon_cups']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["intercon_cups"]) &&  $this->nmgp_cmp_readonly["intercon_cups"] == "on") { 

 ?>
<input type="hidden" name="intercon_cups" value="<?php echo $this->form_encode_input($intercon_cups) . "\">" . $intercon_cups . ""; ?>
<?php } else { ?>
<span id="id_read_on_intercon_cups" class="sc-ui-readonly-intercon_cups css_intercon_cups_line" style="<?php echo $sStyleReadLab_intercon_cups; ?>"><?php echo $this->form_format_readonly("intercon_cups", $this->form_encode_input($this->intercon_cups)); ?></span><span id="id_read_off_intercon_cups" class="css_read_off_intercon_cups<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_intercon_cups; ?>">
 <input class="sc-js-input scFormObjectOdd css_intercon_cups_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_intercon_cups" type=text name="intercon_cups" value="<?php echo $this->form_encode_input($intercon_cups) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php
   $Sc_iframe_master = ($this->Embutida_call) ? 'nmgp_iframe_ret*scinnmsc_iframe_liga_gs_form_conducta_mob*scout' : '';
   if (isset($this->Ini->sc_lig_md5["gs_grid_list_cups"]) && $this->Ini->sc_lig_md5["gs_grid_list_cups"] == "S") {
       $Parms_Lig  = "nmgp_url_saida*scin*scoutnmgp_parms_ret*scinF1,intercon_cups,codigo*scoutnm_evt_ret_busca*scinsc_gs_form_conducta_intercon_cups_onchange(this)*scout" . $Sc_iframe_master;
       $Md5_Lig    = "@SC_par@" . $this->form_encode_input($this->Ini->sc_page) . "@SC_par@gs_form_conducta_mob@SC_par@" . md5($Parms_Lig);
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['Lig_Md5'][md5($Parms_Lig)] = $Parms_Lig;
   } else {
       $Md5_Lig  = "nmgp_url_saida*scin*scoutnmgp_parms_ret*scinF1,intercon_cups,codigo*scoutnm_evt_ret_busca*scinsc_gs_form_conducta_intercon_cups_onchange(this)*scout" . $Sc_iframe_master;
   }
?>

<?php if (!$this->Ini->Export_img_zip) { ?><?php echo nmButtonOutput($this->arr_buttons, "bform_captura", "nm_submit_cap('" . $this->Ini->link_gs_grid_list_cups_cons_psq. "', '" . $Md5_Lig . "')", "nm_submit_cap('" . $this->Ini->link_gs_grid_list_cups_cons_psq. "', '" . $Md5_Lig . "')", "cap_intercon_cups", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php } ?>
<?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_intercon_cups_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_intercon_cups_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['intercon_descripcion']))
    {
        $this->nm_new_label['intercon_descripcion'] = "Descripción";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $intercon_descripcion = $this->intercon_descripcion;
   $sStyleHidden_intercon_descripcion = '';
   if (isset($this->nmgp_cmp_hidden['intercon_descripcion']) && $this->nmgp_cmp_hidden['intercon_descripcion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['intercon_descripcion']);
       $sStyleHidden_intercon_descripcion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_intercon_descripcion = 'display: none;';
   $sStyleReadInp_intercon_descripcion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['intercon_descripcion']) && $this->nmgp_cmp_readonly['intercon_descripcion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['intercon_descripcion']);
       $sStyleReadLab_intercon_descripcion = '';
       $sStyleReadInp_intercon_descripcion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['intercon_descripcion']) && $this->nmgp_cmp_hidden['intercon_descripcion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="intercon_descripcion" value="<?php echo $this->form_encode_input($intercon_descripcion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_intercon_descripcion_line" id="hidden_field_data_intercon_descripcion" style="<?php echo $sStyleHidden_intercon_descripcion; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_intercon_descripcion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_intercon_descripcion_label" style=""><span id="id_label_intercon_descripcion"><?php echo $this->nm_new_label['intercon_descripcion']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["intercon_descripcion"]) &&  $this->nmgp_cmp_readonly["intercon_descripcion"] == "on") { 

 ?>
<input type="hidden" name="intercon_descripcion" value="<?php echo $this->form_encode_input($intercon_descripcion) . "\">" . $intercon_descripcion . ""; ?>
<?php } else { ?>

<?php
$aRecData['intercon_descripcion'] = $this->intercon_descripcion;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['Lookup_intercon_descripcion']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['Lookup_intercon_descripcion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['Lookup_intercon_descripcion']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['Lookup_intercon_descripcion'] = array(); 
    }

   $old_value_img_idcups = $this->img_idcups;
   $old_value_para_idcups = $this->para_idcups;
   $old_value_proce_idcups = $this->proce_idcups;
   $old_value_intercon_descripcion = $this->intercon_descripcion;
   $old_value_dias_incapacidad = $this->dias_incapacidad;
   $old_value_fecha_incap = $this->fecha_incap;
   $old_value_fecha_fin = $this->fecha_fin;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("intercon_descripcion");

   $unformatted_value_img_idcups = $this->img_idcups;
   $unformatted_value_para_idcups = $this->para_idcups;
   $unformatted_value_proce_idcups = $this->proce_idcups;
   $unformatted_value_intercon_descripcion = $this->intercon_descripcion;
   $unformatted_value_dias_incapacidad = $this->dias_incapacidad;
   $unformatted_value_fecha_incap = $this->fecha_incap;
   $unformatted_value_fecha_fin = $this->fecha_fin;

   $enviar_notificacion_val_str = "''";
   if (!empty($this->enviar_notificacion))
   {
       if (is_array($this->enviar_notificacion))
       {
           $Tmp_array = $this->enviar_notificacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->enviar_notificacion);
       }
       $enviar_notificacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $enviar_notificacion_val_str)
          {
             $enviar_notificacion_val_str .= ", ";
          }
          $enviar_notificacion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $tele_medicina_val_str = "''";
   if (!empty($this->tele_medicina))
   {
       if (is_array($this->tele_medicina))
       {
           $Tmp_array = $this->tele_medicina;
       }
       else
       {
           $Tmp_array = explode(";", $this->tele_medicina);
       }
       $tele_medicina_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $tele_medicina_val_str)
          {
             $tele_medicina_val_str .= ", ";
          }
          $tele_medicina_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_cups, descripcion FROM gs_list_cups WHERE (id_cups > 8965 AND id_cups < 9298) AND id_cups = " . substr($this->Db->qstr($this->intercon_descripcion), 1, -1) . " ORDER BY frecuencia DESC";

   $this->img_idcups = $old_value_img_idcups;
   $this->para_idcups = $old_value_para_idcups;
   $this->proce_idcups = $old_value_proce_idcups;
   $this->intercon_descripcion = $old_value_intercon_descripcion;
   $this->dias_incapacidad = $old_value_dias_incapacidad;
   $this->fecha_incap = $old_value_fecha_incap;
   $this->fecha_fin = $old_value_fecha_fin;

   if ('' != $this->intercon_descripcion)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['Lookup_intercon_descripcion'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_intercon_descripcion])) ? $aLookup[0][$unformatted_value_intercon_descripcion] : $this->intercon_descripcion;
$intercon_descripcion_look = (isset($aLookup[0][$unformatted_value_intercon_descripcion])) ? $aLookup[0][$unformatted_value_intercon_descripcion] : $this->intercon_descripcion;
?>
<span id="id_read_on_intercon_descripcion" class="sc-ui-readonly-intercon_descripcion css_intercon_descripcion_line" style="<?php echo $sStyleReadLab_intercon_descripcion; ?>"><?php echo $this->form_format_readonly("intercon_descripcion", str_replace("<", "&lt;", $intercon_descripcion_look)); ?></span><span id="id_read_off_intercon_descripcion" class="css_read_off_intercon_descripcion<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_intercon_descripcion; ?>">
 <input class="sc-js-input scFormObjectOdd css_intercon_descripcion_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_intercon_descripcion" type=text name="intercon_descripcion" value="<?php echo $this->form_encode_input($intercon_descripcion) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 20, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['intercon_descripcion']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['intercon_descripcion']['symbol_fmt']; ?>, allowNegative: true, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['intercon_descripcion']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['intercon_descripcion'] = $this->intercon_descripcion;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['Lookup_intercon_descripcion']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['Lookup_intercon_descripcion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['Lookup_intercon_descripcion']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['Lookup_intercon_descripcion'] = array(); 
    }

   $old_value_img_idcups = $this->img_idcups;
   $old_value_para_idcups = $this->para_idcups;
   $old_value_proce_idcups = $this->proce_idcups;
   $old_value_intercon_descripcion = $this->intercon_descripcion;
   $old_value_dias_incapacidad = $this->dias_incapacidad;
   $old_value_fecha_incap = $this->fecha_incap;
   $old_value_fecha_fin = $this->fecha_fin;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("intercon_descripcion");

   $unformatted_value_img_idcups = $this->img_idcups;
   $unformatted_value_para_idcups = $this->para_idcups;
   $unformatted_value_proce_idcups = $this->proce_idcups;
   $unformatted_value_intercon_descripcion = $this->intercon_descripcion;
   $unformatted_value_dias_incapacidad = $this->dias_incapacidad;
   $unformatted_value_fecha_incap = $this->fecha_incap;
   $unformatted_value_fecha_fin = $this->fecha_fin;

   $enviar_notificacion_val_str = "''";
   if (!empty($this->enviar_notificacion))
   {
       if (is_array($this->enviar_notificacion))
       {
           $Tmp_array = $this->enviar_notificacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->enviar_notificacion);
       }
       $enviar_notificacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $enviar_notificacion_val_str)
          {
             $enviar_notificacion_val_str .= ", ";
          }
          $enviar_notificacion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $tele_medicina_val_str = "''";
   if (!empty($this->tele_medicina))
   {
       if (is_array($this->tele_medicina))
       {
           $Tmp_array = $this->tele_medicina;
       }
       else
       {
           $Tmp_array = explode(";", $this->tele_medicina);
       }
       $tele_medicina_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $tele_medicina_val_str)
          {
             $tele_medicina_val_str .= ", ";
          }
          $tele_medicina_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_cups, descripcion FROM gs_list_cups WHERE (id_cups > 8965 AND id_cups < 9298) AND id_cups = " . substr($this->Db->qstr($this->intercon_descripcion), 1, -1) . " ORDER BY frecuencia DESC";

   $this->img_idcups = $old_value_img_idcups;
   $this->para_idcups = $old_value_para_idcups;
   $this->proce_idcups = $old_value_proce_idcups;
   $this->intercon_descripcion = $old_value_intercon_descripcion;
   $this->dias_incapacidad = $old_value_dias_incapacidad;
   $this->fecha_incap = $old_value_fecha_incap;
   $this->fecha_fin = $old_value_fecha_fin;

   if ('' != $this->intercon_descripcion)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['Lookup_intercon_descripcion'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_intercon_descripcion])) ? $aLookup[0][$unformatted_value_intercon_descripcion] : '';
$intercon_descripcion_look = (isset($aLookup[0][$unformatted_value_intercon_descripcion])) ? $aLookup[0][$unformatted_value_intercon_descripcion] : '';
?>
<input type="text" id="id_ac_intercon_descripcion" name="intercon_descripcion_autocomp" class="scFormObjectOdd sc-ui-autocomp-intercon_descripcion css_intercon_descripcion_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="30" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 20, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['intercon_descripcion']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['intercon_descripcion']['symbol_fmt']; ?>, allowNegative: true, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['intercon_descripcion']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_intercon_descripcion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_intercon_descripcion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['intercon_anotaciones']))
    {
        $this->nm_new_label['intercon_anotaciones'] = "Anotaciones";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $intercon_anotaciones = $this->intercon_anotaciones;
   $sStyleHidden_intercon_anotaciones = '';
   if (isset($this->nmgp_cmp_hidden['intercon_anotaciones']) && $this->nmgp_cmp_hidden['intercon_anotaciones'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['intercon_anotaciones']);
       $sStyleHidden_intercon_anotaciones = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_intercon_anotaciones = 'display: none;';
   $sStyleReadInp_intercon_anotaciones = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['intercon_anotaciones']) && $this->nmgp_cmp_readonly['intercon_anotaciones'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['intercon_anotaciones']);
       $sStyleReadLab_intercon_anotaciones = '';
       $sStyleReadInp_intercon_anotaciones = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['intercon_anotaciones']) && $this->nmgp_cmp_hidden['intercon_anotaciones'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="intercon_anotaciones" value="<?php echo $this->form_encode_input($intercon_anotaciones) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_intercon_anotaciones_line" id="hidden_field_data_intercon_anotaciones" style="<?php echo $sStyleHidden_intercon_anotaciones; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_intercon_anotaciones_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_intercon_anotaciones_label" style=""><span id="id_label_intercon_anotaciones"><?php echo $this->nm_new_label['intercon_anotaciones']; ?></span></span><br>
<?php
$intercon_anotaciones_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($intercon_anotaciones));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["intercon_anotaciones"]) &&  $this->nmgp_cmp_readonly["intercon_anotaciones"] == "on") { 

 ?>
<input type="hidden" name="intercon_anotaciones" value="<?php echo $this->form_encode_input($intercon_anotaciones) . "\">" . $intercon_anotaciones_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_intercon_anotaciones" class="sc-ui-readonly-intercon_anotaciones css_intercon_anotaciones_line" style="<?php echo $sStyleReadLab_intercon_anotaciones; ?>"><?php echo $this->form_format_readonly("intercon_anotaciones", $this->form_encode_input($intercon_anotaciones_val)); ?></span><span id="id_read_off_intercon_anotaciones" class="css_read_off_intercon_anotaciones<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_intercon_anotaciones; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_intercon_anotaciones_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="intercon_anotaciones" id="id_sc_field_intercon_anotaciones" rows="1" cols="10"
 alt="{datatype: 'text', maxLength: 32000, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $intercon_anotaciones; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_intercon_anotaciones_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_intercon_anotaciones_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['boton_intercon']))
    {
        $this->nm_new_label['boton_intercon'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $boton_intercon = $this->boton_intercon;
   $sStyleHidden_boton_intercon = '';
   if (isset($this->nmgp_cmp_hidden['boton_intercon']) && $this->nmgp_cmp_hidden['boton_intercon'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['boton_intercon']);
       $sStyleHidden_boton_intercon = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_boton_intercon = 'display: none;';
   $sStyleReadInp_boton_intercon = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['boton_intercon']) && $this->nmgp_cmp_readonly['boton_intercon'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['boton_intercon']);
       $sStyleReadLab_boton_intercon = '';
       $sStyleReadInp_boton_intercon = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['boton_intercon']) && $this->nmgp_cmp_hidden['boton_intercon'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="boton_intercon" value="<?php echo $this->form_encode_input($boton_intercon) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_boton_intercon_line" id="hidden_field_data_boton_intercon" style="<?php echo $sStyleHidden_boton_intercon; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_boton_intercon_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_boton_intercon_label" style=""><span id="id_label_boton_intercon"><?php echo $this->nm_new_label['boton_intercon']; ?></span></span><br><span id="id_ajax_label_boton_intercon"><?php echo $boton_intercon?></span>
<input type="hidden" name="boton_intercon" value="<?php echo $this->form_encode_input($boton_intercon); ?>">
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_boton_intercon_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_boton_intercon_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_boton_intercon_dumb = ('' == $sStyleHidden_boton_intercon) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_boton_intercon_dumb" style="<?php echo $sStyleHidden_boton_intercon_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_8"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_8"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_8" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['detalle_interconsulta']))
    {
        $this->nm_new_label['detalle_interconsulta'] = "detalle_interconsulta";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $detalle_interconsulta = $this->detalle_interconsulta;
   $sStyleHidden_detalle_interconsulta = '';
   if (isset($this->nmgp_cmp_hidden['detalle_interconsulta']) && $this->nmgp_cmp_hidden['detalle_interconsulta'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['detalle_interconsulta']);
       $sStyleHidden_detalle_interconsulta = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_detalle_interconsulta = 'display: none;';
   $sStyleReadInp_detalle_interconsulta = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['detalle_interconsulta']) && $this->nmgp_cmp_readonly['detalle_interconsulta'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['detalle_interconsulta']);
       $sStyleReadLab_detalle_interconsulta = '';
       $sStyleReadInp_detalle_interconsulta = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['detalle_interconsulta']) && $this->nmgp_cmp_hidden['detalle_interconsulta'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="detalle_interconsulta" value="<?php echo $this->form_encode_input($detalle_interconsulta) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_detalle_interconsulta_line" id="hidden_field_data_detalle_interconsulta" style="<?php echo $sStyleHidden_detalle_interconsulta; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_detalle_interconsulta_line" style="vertical-align: top;padding: 0px">
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_detalle_interconsulta'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_detalle_interconsulta'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_interconsulta_mob_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_detalle_interconsulta'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_interconsulta_mob_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_interconsulta_mob_script_case_init'] ]['gs_form_conducta_interconsulta_mob']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_interconsulta_mob_script_case_init'] ]['gs_form_conducta_interconsulta_mob']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_interconsulta_mob_script_case_init'] ]['gs_form_conducta_interconsulta_mob']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_interconsulta_mob_script_case_init'] ]['gs_form_conducta_interconsulta_mob']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_interconsulta_mob_script_case_init'] ]['gs_form_conducta_interconsulta_mob']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_interconsulta_mob_script_case_init'] ]['gs_form_conducta_interconsulta_mob']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_interconsulta_mob_script_case_init'] ]['gs_form_conducta_interconsulta_mob']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_interconsulta_mob_script_case_init'] ]['gs_form_conducta_interconsulta_mob']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_interconsulta_mob_script_case_init'] ]['gs_form_conducta_interconsulta_mob']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_interconsulta_mob_script_case_init'] ]['gs_form_conducta_interconsulta_mob']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_interconsulta_mob_script_case_init'] ]['gs_form_conducta_interconsulta_mob']['embutida_liga_qtd_reg'] = '10';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_interconsulta_mob_script_case_init'] ]['gs_form_conducta_interconsulta_mob']['embutida_liga_tp_pag'] = 'parcial';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_interconsulta_mob_script_case_init'] ]['gs_form_conducta_interconsulta_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_interconsulta_mob_script_case_init'] ]['gs_form_conducta_interconsulta_mob']['foreign_key']['consulta'] = $this->nmgp_dados_form['consulta'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_interconsulta_mob_script_case_init'] ]['gs_form_conducta_interconsulta_mob']['foreign_key']['control'] = $this->nmgp_dados_form['control'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_interconsulta_mob_script_case_init'] ]['gs_form_conducta_interconsulta_mob']['where_filter'] = "consulta = " . $this->nmgp_dados_form['consulta'] . " AND control = " . $this->nmgp_dados_form['control'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_interconsulta_mob_script_case_init'] ]['gs_form_conducta_interconsulta_mob']['where_detal']  = "consulta = " . $this->nmgp_dados_form['consulta'] . " AND control = " . $this->nmgp_dados_form['control'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_interconsulta_mob_script_case_init'] ]['gs_form_conducta_mob']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_interconsulta_mob_script_case_init'] ]['gs_form_conducta_interconsulta_mob']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'gs_form_conducta_mob_empty.htm' : $this->Ini->link_gs_form_conducta_interconsulta_mob_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y';
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_interconsulta_mob_script_case_init'] ]['gs_form_conducta_interconsulta_mob'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_interconsulta_mob_script_case_init'] ]['gs_form_conducta_interconsulta'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_detalle_interconsulta']) && 'nmsc_iframe_liga_gs_form_conducta_interconsulta_mob' != $this->Ini->sc_lig_target['C_@scinf_detalle_interconsulta'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_detalle_interconsulta'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_interconsulta_mob_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_detalle_interconsulta'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_gs_form_conducta_interconsulta_mob"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="100" width="100%" name="nmsc_iframe_liga_gs_form_conducta_interconsulta_mob"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_detalle_interconsulta_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_detalle_interconsulta_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_detalle_interconsulta_dumb = ('' == $sStyleHidden_detalle_interconsulta) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_detalle_interconsulta_dumb" style="<?php echo $sStyleHidden_detalle_interconsulta_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_9"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_9"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_9" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">Prescripción de Medicamentos</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['prescrip_medicamento']))
    {
        $this->nm_new_label['prescrip_medicamento'] = "Medicamento";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $prescrip_medicamento = $this->prescrip_medicamento;
   $sStyleHidden_prescrip_medicamento = '';
   if (isset($this->nmgp_cmp_hidden['prescrip_medicamento']) && $this->nmgp_cmp_hidden['prescrip_medicamento'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['prescrip_medicamento']);
       $sStyleHidden_prescrip_medicamento = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_prescrip_medicamento = 'display: none;';
   $sStyleReadInp_prescrip_medicamento = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['prescrip_medicamento']) && $this->nmgp_cmp_readonly['prescrip_medicamento'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['prescrip_medicamento']);
       $sStyleReadLab_prescrip_medicamento = '';
       $sStyleReadInp_prescrip_medicamento = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['prescrip_medicamento']) && $this->nmgp_cmp_hidden['prescrip_medicamento'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="prescrip_medicamento" value="<?php echo $this->form_encode_input($prescrip_medicamento) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_prescrip_medicamento_line" id="hidden_field_data_prescrip_medicamento" style="<?php echo $sStyleHidden_prescrip_medicamento; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_prescrip_medicamento_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_prescrip_medicamento_label" style=""><span id="id_label_prescrip_medicamento"><?php echo $this->nm_new_label['prescrip_medicamento']; ?></span></span><br>
<?php
$prescrip_medicamento_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($prescrip_medicamento));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["prescrip_medicamento"]) &&  $this->nmgp_cmp_readonly["prescrip_medicamento"] == "on") { 

 ?>
<input type="hidden" name="prescrip_medicamento" value="<?php echo $this->form_encode_input($prescrip_medicamento) . "\">" . $prescrip_medicamento_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_prescrip_medicamento" class="sc-ui-readonly-prescrip_medicamento css_prescrip_medicamento_line" style="<?php echo $sStyleReadLab_prescrip_medicamento; ?>"><?php echo $this->form_format_readonly("prescrip_medicamento", $this->form_encode_input($prescrip_medicamento_val)); ?></span><span id="id_read_off_prescrip_medicamento" class="css_read_off_prescrip_medicamento<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_prescrip_medicamento; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_prescrip_medicamento_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="prescrip_medicamento" id="id_sc_field_prescrip_medicamento" rows="1" cols="10"
 alt="{datatype: 'text', maxLength: 32000, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $prescrip_medicamento; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_prescrip_medicamento_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_prescrip_medicamento_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['prescrip_dosis']))
    {
        $this->nm_new_label['prescrip_dosis'] = "Dosificación";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $prescrip_dosis = $this->prescrip_dosis;
   $sStyleHidden_prescrip_dosis = '';
   if (isset($this->nmgp_cmp_hidden['prescrip_dosis']) && $this->nmgp_cmp_hidden['prescrip_dosis'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['prescrip_dosis']);
       $sStyleHidden_prescrip_dosis = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_prescrip_dosis = 'display: none;';
   $sStyleReadInp_prescrip_dosis = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['prescrip_dosis']) && $this->nmgp_cmp_readonly['prescrip_dosis'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['prescrip_dosis']);
       $sStyleReadLab_prescrip_dosis = '';
       $sStyleReadInp_prescrip_dosis = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['prescrip_dosis']) && $this->nmgp_cmp_hidden['prescrip_dosis'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="prescrip_dosis" value="<?php echo $this->form_encode_input($prescrip_dosis) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_prescrip_dosis_line" id="hidden_field_data_prescrip_dosis" style="<?php echo $sStyleHidden_prescrip_dosis; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_prescrip_dosis_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_prescrip_dosis_label" style=""><span id="id_label_prescrip_dosis"><?php echo $this->nm_new_label['prescrip_dosis']; ?></span></span><br>
<?php
$prescrip_dosis_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($prescrip_dosis));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["prescrip_dosis"]) &&  $this->nmgp_cmp_readonly["prescrip_dosis"] == "on") { 

 ?>
<input type="hidden" name="prescrip_dosis" value="<?php echo $this->form_encode_input($prescrip_dosis) . "\">" . $prescrip_dosis_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_prescrip_dosis" class="sc-ui-readonly-prescrip_dosis css_prescrip_dosis_line" style="<?php echo $sStyleReadLab_prescrip_dosis; ?>"><?php echo $this->form_format_readonly("prescrip_dosis", $this->form_encode_input($prescrip_dosis_val)); ?></span><span id="id_read_off_prescrip_dosis" class="css_read_off_prescrip_dosis<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_prescrip_dosis; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_prescrip_dosis_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="prescrip_dosis" id="id_sc_field_prescrip_dosis" rows="1" cols="10"
 alt="{datatype: 'text', maxLength: 32000, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $prescrip_dosis; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_prescrip_dosis_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_prescrip_dosis_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['prescrip_anotaciones']))
    {
        $this->nm_new_label['prescrip_anotaciones'] = "Anotaciones";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $prescrip_anotaciones = $this->prescrip_anotaciones;
   $sStyleHidden_prescrip_anotaciones = '';
   if (isset($this->nmgp_cmp_hidden['prescrip_anotaciones']) && $this->nmgp_cmp_hidden['prescrip_anotaciones'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['prescrip_anotaciones']);
       $sStyleHidden_prescrip_anotaciones = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_prescrip_anotaciones = 'display: none;';
   $sStyleReadInp_prescrip_anotaciones = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['prescrip_anotaciones']) && $this->nmgp_cmp_readonly['prescrip_anotaciones'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['prescrip_anotaciones']);
       $sStyleReadLab_prescrip_anotaciones = '';
       $sStyleReadInp_prescrip_anotaciones = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['prescrip_anotaciones']) && $this->nmgp_cmp_hidden['prescrip_anotaciones'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="prescrip_anotaciones" value="<?php echo $this->form_encode_input($prescrip_anotaciones) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_prescrip_anotaciones_line" id="hidden_field_data_prescrip_anotaciones" style="<?php echo $sStyleHidden_prescrip_anotaciones; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_prescrip_anotaciones_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_prescrip_anotaciones_label" style=""><span id="id_label_prescrip_anotaciones"><?php echo $this->nm_new_label['prescrip_anotaciones']; ?></span></span><br>
<?php
$prescrip_anotaciones_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($prescrip_anotaciones));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["prescrip_anotaciones"]) &&  $this->nmgp_cmp_readonly["prescrip_anotaciones"] == "on") { 

 ?>
<input type="hidden" name="prescrip_anotaciones" value="<?php echo $this->form_encode_input($prescrip_anotaciones) . "\">" . $prescrip_anotaciones_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_prescrip_anotaciones" class="sc-ui-readonly-prescrip_anotaciones css_prescrip_anotaciones_line" style="<?php echo $sStyleReadLab_prescrip_anotaciones; ?>"><?php echo $this->form_format_readonly("prescrip_anotaciones", $this->form_encode_input($prescrip_anotaciones_val)); ?></span><span id="id_read_off_prescrip_anotaciones" class="css_read_off_prescrip_anotaciones<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_prescrip_anotaciones; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_prescrip_anotaciones_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="prescrip_anotaciones" id="id_sc_field_prescrip_anotaciones" rows="1" cols="10"
 alt="{datatype: 'text', maxLength: 32000, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $prescrip_anotaciones; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_prescrip_anotaciones_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_prescrip_anotaciones_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['boton_prescrip']))
    {
        $this->nm_new_label['boton_prescrip'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $boton_prescrip = $this->boton_prescrip;
   $sStyleHidden_boton_prescrip = '';
   if (isset($this->nmgp_cmp_hidden['boton_prescrip']) && $this->nmgp_cmp_hidden['boton_prescrip'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['boton_prescrip']);
       $sStyleHidden_boton_prescrip = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_boton_prescrip = 'display: none;';
   $sStyleReadInp_boton_prescrip = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['boton_prescrip']) && $this->nmgp_cmp_readonly['boton_prescrip'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['boton_prescrip']);
       $sStyleReadLab_boton_prescrip = '';
       $sStyleReadInp_boton_prescrip = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['boton_prescrip']) && $this->nmgp_cmp_hidden['boton_prescrip'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="boton_prescrip" value="<?php echo $this->form_encode_input($boton_prescrip) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_boton_prescrip_line" id="hidden_field_data_boton_prescrip" style="<?php echo $sStyleHidden_boton_prescrip; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_boton_prescrip_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_boton_prescrip_label" style=""><span id="id_label_boton_prescrip"><?php echo $this->nm_new_label['boton_prescrip']; ?></span></span><br><span id="id_ajax_label_boton_prescrip"><?php echo $boton_prescrip?></span>
<input type="hidden" name="boton_prescrip" value="<?php echo $this->form_encode_input($boton_prescrip); ?>">
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_boton_prescrip_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_boton_prescrip_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_boton_prescrip_dumb = ('' == $sStyleHidden_boton_prescrip) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_boton_prescrip_dumb" style="<?php echo $sStyleHidden_boton_prescrip_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_10"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_10"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_10" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['detalle_prescripcion']))
    {
        $this->nm_new_label['detalle_prescripcion'] = "detalle_prescripcion";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $detalle_prescripcion = $this->detalle_prescripcion;
   $sStyleHidden_detalle_prescripcion = '';
   if (isset($this->nmgp_cmp_hidden['detalle_prescripcion']) && $this->nmgp_cmp_hidden['detalle_prescripcion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['detalle_prescripcion']);
       $sStyleHidden_detalle_prescripcion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_detalle_prescripcion = 'display: none;';
   $sStyleReadInp_detalle_prescripcion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['detalle_prescripcion']) && $this->nmgp_cmp_readonly['detalle_prescripcion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['detalle_prescripcion']);
       $sStyleReadLab_detalle_prescripcion = '';
       $sStyleReadInp_detalle_prescripcion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['detalle_prescripcion']) && $this->nmgp_cmp_hidden['detalle_prescripcion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="detalle_prescripcion" value="<?php echo $this->form_encode_input($detalle_prescripcion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_detalle_prescripcion_line" id="hidden_field_data_detalle_prescripcion" style="<?php echo $sStyleHidden_detalle_prescripcion; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_detalle_prescripcion_line" style="vertical-align: top;padding: 0px">
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_detalle_prescripcion'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_detalle_prescripcion'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_prescripcion_mob_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_detalle_prescripcion'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_prescripcion_mob_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_prescripcion_mob_script_case_init'] ]['gs_form_conducta_prescripcion_mob']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_prescripcion_mob_script_case_init'] ]['gs_form_conducta_prescripcion_mob']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_prescripcion_mob_script_case_init'] ]['gs_form_conducta_prescripcion_mob']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_prescripcion_mob_script_case_init'] ]['gs_form_conducta_prescripcion_mob']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_prescripcion_mob_script_case_init'] ]['gs_form_conducta_prescripcion_mob']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_prescripcion_mob_script_case_init'] ]['gs_form_conducta_prescripcion_mob']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_prescripcion_mob_script_case_init'] ]['gs_form_conducta_prescripcion_mob']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_prescripcion_mob_script_case_init'] ]['gs_form_conducta_prescripcion_mob']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_prescripcion_mob_script_case_init'] ]['gs_form_conducta_prescripcion_mob']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_prescripcion_mob_script_case_init'] ]['gs_form_conducta_prescripcion_mob']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_prescripcion_mob_script_case_init'] ]['gs_form_conducta_prescripcion_mob']['embutida_liga_qtd_reg'] = '10';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_prescripcion_mob_script_case_init'] ]['gs_form_conducta_prescripcion_mob']['embutida_liga_tp_pag'] = 'parcial';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_prescripcion_mob_script_case_init'] ]['gs_form_conducta_prescripcion_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_prescripcion_mob_script_case_init'] ]['gs_form_conducta_prescripcion_mob']['foreign_key']['consulta'] = $this->nmgp_dados_form['consulta'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_prescripcion_mob_script_case_init'] ]['gs_form_conducta_prescripcion_mob']['foreign_key']['control'] = $this->nmgp_dados_form['control'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_prescripcion_mob_script_case_init'] ]['gs_form_conducta_prescripcion_mob']['where_filter'] = "consulta = " . $this->nmgp_dados_form['consulta'] . " AND control = " . $this->nmgp_dados_form['control'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_prescripcion_mob_script_case_init'] ]['gs_form_conducta_prescripcion_mob']['where_detal']  = "consulta = " . $this->nmgp_dados_form['consulta'] . " AND control = " . $this->nmgp_dados_form['control'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_prescripcion_mob_script_case_init'] ]['gs_form_conducta_mob']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_prescripcion_mob_script_case_init'] ]['gs_form_conducta_prescripcion_mob']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'gs_form_conducta_mob_empty.htm' : $this->Ini->link_gs_form_conducta_prescripcion_mob_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y';
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_prescripcion_mob_script_case_init'] ]['gs_form_conducta_prescripcion_mob'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_prescripcion_mob_script_case_init'] ]['gs_form_conducta_prescripcion'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_detalle_prescripcion']) && 'nmsc_iframe_liga_gs_form_conducta_prescripcion_mob' != $this->Ini->sc_lig_target['C_@scinf_detalle_prescripcion'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_detalle_prescripcion'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['gs_form_conducta_prescripcion_mob_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_detalle_prescripcion'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_gs_form_conducta_prescripcion_mob"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="100" width="100%" name="nmsc_iframe_liga_gs_form_conducta_prescripcion_mob"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_detalle_prescripcion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_detalle_prescripcion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_detalle_prescripcion_dumb = ('' == $sStyleHidden_detalle_prescripcion) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_detalle_prescripcion_dumb" style="<?php echo $sStyleHidden_detalle_prescripcion_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_11"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_11"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_11" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">Recomendaciones</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['plantilla']))
   {
       $this->nm_new_label['plantilla'] = "Plantilla";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $plantilla = $this->plantilla;
   $sStyleHidden_plantilla = '';
   if (isset($this->nmgp_cmp_hidden['plantilla']) && $this->nmgp_cmp_hidden['plantilla'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['plantilla']);
       $sStyleHidden_plantilla = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_plantilla = 'display: none;';
   $sStyleReadInp_plantilla = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['plantilla']) && $this->nmgp_cmp_readonly['plantilla'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['plantilla']);
       $sStyleReadLab_plantilla = '';
       $sStyleReadInp_plantilla = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['plantilla']) && $this->nmgp_cmp_hidden['plantilla'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="plantilla" value="<?php echo $this->form_encode_input($this->plantilla) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_plantilla_line" id="hidden_field_data_plantilla" style="<?php echo $sStyleHidden_plantilla; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_plantilla_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_plantilla_label" style=""><span id="id_label_plantilla"><?php echo $this->nm_new_label['plantilla']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["plantilla"]) &&  $this->nmgp_cmp_readonly["plantilla"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['Lookup_plantilla']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['Lookup_plantilla'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['Lookup_plantilla']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['Lookup_plantilla'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['Lookup_plantilla']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['Lookup_plantilla'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['Lookup_plantilla']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['Lookup_plantilla'] = array(); 
    }

   $old_value_img_idcups = $this->img_idcups;
   $old_value_para_idcups = $this->para_idcups;
   $old_value_proce_idcups = $this->proce_idcups;
   $old_value_intercon_descripcion = $this->intercon_descripcion;
   $old_value_dias_incapacidad = $this->dias_incapacidad;
   $old_value_fecha_incap = $this->fecha_incap;
   $old_value_fecha_fin = $this->fecha_fin;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_img_idcups = $this->img_idcups;
   $unformatted_value_para_idcups = $this->para_idcups;
   $unformatted_value_proce_idcups = $this->proce_idcups;
   $unformatted_value_intercon_descripcion = $this->intercon_descripcion;
   $unformatted_value_dias_incapacidad = $this->dias_incapacidad;
   $unformatted_value_fecha_incap = $this->fecha_incap;
   $unformatted_value_fecha_fin = $this->fecha_fin;

   $nm_comando = "SELECT id_template, nombre  FROM gs_plantillas  WHERE usuario = '" . $_SESSION['usr_login'] . "' AND tipo = 3 ORDER BY nombre";

   $this->img_idcups = $old_value_img_idcups;
   $this->para_idcups = $old_value_para_idcups;
   $this->proce_idcups = $old_value_proce_idcups;
   $this->intercon_descripcion = $old_value_intercon_descripcion;
   $this->dias_incapacidad = $old_value_dias_incapacidad;
   $this->fecha_incap = $old_value_fecha_incap;
   $this->fecha_fin = $old_value_fecha_fin;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['Lookup_plantilla'][] = $rs->fields[0];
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
   $plantilla_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->plantilla_1))
          {
              foreach ($this->plantilla_1 as $tmp_plantilla)
              {
                  if (trim($tmp_plantilla) === trim($cadaselect[1])) { $plantilla_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->plantilla) === trim($cadaselect[1])) { $plantilla_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="plantilla" value="<?php echo $this->form_encode_input($plantilla) . "\">" . $plantilla_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_plantilla();
   $x = 0 ; 
   $plantilla_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->plantilla_1))
          {
              foreach ($this->plantilla_1 as $tmp_plantilla)
              {
                  if (trim($tmp_plantilla) === trim($cadaselect[1])) { $plantilla_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->plantilla) === trim($cadaselect[1])) { $plantilla_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($plantilla_look))
          {
              $plantilla_look = $this->plantilla;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_plantilla\" class=\"css_plantilla_line\" style=\"" .  $sStyleReadLab_plantilla . "\">" . $this->form_format_readonly("plantilla", $this->form_encode_input($plantilla_look)) . "</span><span id=\"id_read_off_plantilla\" class=\"css_read_off_plantilla" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_plantilla . "\">";
   echo " <span id=\"idAjaxSelect_plantilla\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_plantilla_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_plantilla\" name=\"plantilla\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['Lookup_plantilla'][] = '0'; 
   echo "  <option value=\"0\">" . str_replace("<", "&lt;","Seleccione la plantilla") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->plantilla) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->plantilla)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_plantilla_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_plantilla_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['recomendaciones']))
    {
        $this->nm_new_label['recomendaciones'] = "Recomendaciones";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $recomendaciones = $this->recomendaciones;
   $sStyleHidden_recomendaciones = '';
   if (isset($this->nmgp_cmp_hidden['recomendaciones']) && $this->nmgp_cmp_hidden['recomendaciones'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['recomendaciones']);
       $sStyleHidden_recomendaciones = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_recomendaciones = 'display: none;';
   $sStyleReadInp_recomendaciones = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['recomendaciones']) && $this->nmgp_cmp_readonly['recomendaciones'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['recomendaciones']);
       $sStyleReadLab_recomendaciones = '';
       $sStyleReadInp_recomendaciones = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['recomendaciones']) && $this->nmgp_cmp_hidden['recomendaciones'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="recomendaciones" value="<?php echo $this->form_encode_input($recomendaciones) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_recomendaciones_line" id="hidden_field_data_recomendaciones" style="<?php echo $sStyleHidden_recomendaciones; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_recomendaciones_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_recomendaciones_label" style=""><span id="id_label_recomendaciones"><?php echo $this->nm_new_label['recomendaciones']; ?></span></span><br>
<?php
$recomendaciones_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($recomendaciones));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["recomendaciones"]) &&  $this->nmgp_cmp_readonly["recomendaciones"] == "on") { 

 ?>
<input type="hidden" name="recomendaciones" value="<?php echo $this->form_encode_input($recomendaciones) . "\">" . $recomendaciones_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_recomendaciones" class="sc-ui-readonly-recomendaciones css_recomendaciones_line" style="<?php echo $sStyleReadLab_recomendaciones; ?>"><?php echo $this->form_format_readonly("recomendaciones", $this->form_encode_input($recomendaciones_val)); ?></span><span id="id_read_off_recomendaciones" class="css_read_off_recomendaciones<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_recomendaciones; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_recomendaciones_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="recomendaciones" id="id_sc_field_recomendaciones" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $recomendaciones; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_recomendaciones_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_recomendaciones_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_recomendaciones_dumb = ('' == $sStyleHidden_recomendaciones) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_recomendaciones_dumb" style="<?php echo $sStyleHidden_recomendaciones_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_12"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_12"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_12" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">Incapacidad</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['dias_incapacidad']))
    {
        $this->nm_new_label['dias_incapacidad'] = "Dias de incapacidad";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $dias_incapacidad = $this->dias_incapacidad;
   $sStyleHidden_dias_incapacidad = '';
   if (isset($this->nmgp_cmp_hidden['dias_incapacidad']) && $this->nmgp_cmp_hidden['dias_incapacidad'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['dias_incapacidad']);
       $sStyleHidden_dias_incapacidad = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_dias_incapacidad = 'display: none;';
   $sStyleReadInp_dias_incapacidad = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['dias_incapacidad']) && $this->nmgp_cmp_readonly['dias_incapacidad'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['dias_incapacidad']);
       $sStyleReadLab_dias_incapacidad = '';
       $sStyleReadInp_dias_incapacidad = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['dias_incapacidad']) && $this->nmgp_cmp_hidden['dias_incapacidad'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="dias_incapacidad" value="<?php echo $this->form_encode_input($dias_incapacidad) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_dias_incapacidad_line" id="hidden_field_data_dias_incapacidad" style="<?php echo $sStyleHidden_dias_incapacidad; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_dias_incapacidad_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_dias_incapacidad_label" style=""><span id="id_label_dias_incapacidad"><?php echo $this->nm_new_label['dias_incapacidad']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['php_cmp_required']['dias_incapacidad']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['php_cmp_required']['dias_incapacidad'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["dias_incapacidad"]) &&  $this->nmgp_cmp_readonly["dias_incapacidad"] == "on") { 

 ?>
<input type="hidden" name="dias_incapacidad" value="<?php echo $this->form_encode_input($dias_incapacidad) . "\">" . $dias_incapacidad . ""; ?>
<?php } else { ?>
<span id="id_read_on_dias_incapacidad" class="sc-ui-readonly-dias_incapacidad css_dias_incapacidad_line" style="<?php echo $sStyleReadLab_dias_incapacidad; ?>"><?php echo $this->form_format_readonly("dias_incapacidad", $this->form_encode_input($this->dias_incapacidad)); ?></span><span id="id_read_off_dias_incapacidad" class="css_read_off_dias_incapacidad<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_dias_incapacidad; ?>">
 <input class="sc-js-input scFormObjectOdd css_dias_incapacidad_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_dias_incapacidad" type=text name="dias_incapacidad" value="<?php echo $this->form_encode_input($dias_incapacidad) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['dias_incapacidad']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['dias_incapacidad']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['dias_incapacidad']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_dias_incapacidad_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_dias_incapacidad_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['fecha_incap']))
    {
        $this->nm_new_label['fecha_incap'] = "Fecha de Inicio";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fecha_incap = $this->fecha_incap;
   $sStyleHidden_fecha_incap = '';
   if (isset($this->nmgp_cmp_hidden['fecha_incap']) && $this->nmgp_cmp_hidden['fecha_incap'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fecha_incap']);
       $sStyleHidden_fecha_incap = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fecha_incap = 'display: none;';
   $sStyleReadInp_fecha_incap = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fecha_incap']) && $this->nmgp_cmp_readonly['fecha_incap'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fecha_incap']);
       $sStyleReadLab_fecha_incap = '';
       $sStyleReadInp_fecha_incap = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fecha_incap']) && $this->nmgp_cmp_hidden['fecha_incap'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fecha_incap" value="<?php echo $this->form_encode_input($fecha_incap) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fecha_incap_line" id="hidden_field_data_fecha_incap" style="<?php echo $sStyleHidden_fecha_incap; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fecha_incap_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fecha_incap_label" style=""><span id="id_label_fecha_incap"><?php echo $this->nm_new_label['fecha_incap']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fecha_incap"]) &&  $this->nmgp_cmp_readonly["fecha_incap"] == "on") { 

 ?>
<input type="hidden" name="fecha_incap" value="<?php echo $this->form_encode_input($fecha_incap) . "\">" . $fecha_incap . ""; ?>
<?php } else { ?>
<span id="id_read_on_fecha_incap" class="sc-ui-readonly-fecha_incap css_fecha_incap_line" style="<?php echo $sStyleReadLab_fecha_incap; ?>"><?php echo $this->form_format_readonly("fecha_incap", $this->form_encode_input($fecha_incap)); ?></span><span id="id_read_off_fecha_incap" class="css_read_off_fecha_incap<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fecha_incap; ?>"><?php
$tmp_form_data = $this->field_config['fecha_incap']['date_format'];
$tmp_form_data = str_replace('aaaa', 'yyyy', $tmp_form_data);
$tmp_form_data = str_replace('dd'  , $this->Ini->Nm_lang['lang_othr_date_days'], $tmp_form_data);
$tmp_form_data = str_replace('mm'  , $this->Ini->Nm_lang['lang_othr_date_mnth'], $tmp_form_data);
$tmp_form_data = str_replace('yyyy', $this->Ini->Nm_lang['lang_othr_date_year'], $tmp_form_data);
$tmp_form_data = str_replace('hh'  , $this->Ini->Nm_lang['lang_othr_date_hour'], $tmp_form_data);
$tmp_form_data = str_replace('ii'  , $this->Ini->Nm_lang['lang_othr_date_mint'], $tmp_form_data);
$tmp_form_data = str_replace('ss'  , $this->Ini->Nm_lang['lang_othr_date_scnd'], $tmp_form_data);
$tmp_form_data = str_replace(';'   , ' '                                       , $tmp_form_data);
?>
<?php
$miniCalendarButton = $this->jqueryButtonText('calendar');
if ('scButton_' == substr($miniCalendarButton[1], 0, 9)) {
    $miniCalendarButton[1] = substr($miniCalendarButton[1], 9);
}
?>
<span class='trigger-picker-<?php echo $miniCalendarButton[1]; ?>' style='display: inherit; width: 100%'>

 <input class="sc-js-input scFormObjectOdd css_fecha_incap_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_fecha_incap" type=text name="fecha_incap" value="<?php echo $this->form_encode_input($fecha_incap) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fecha_incap']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fecha_incap']['date_format']; ?>', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fecha_incap_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_incap_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['fecha_fin']))
    {
        $this->nm_new_label['fecha_fin'] = "Fecha de terminación";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fecha_fin = $this->fecha_fin;
   $sStyleHidden_fecha_fin = '';
   if (isset($this->nmgp_cmp_hidden['fecha_fin']) && $this->nmgp_cmp_hidden['fecha_fin'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fecha_fin']);
       $sStyleHidden_fecha_fin = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fecha_fin = 'display: none;';
   $sStyleReadInp_fecha_fin = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fecha_fin']) && $this->nmgp_cmp_readonly['fecha_fin'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fecha_fin']);
       $sStyleReadLab_fecha_fin = '';
       $sStyleReadInp_fecha_fin = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fecha_fin']) && $this->nmgp_cmp_hidden['fecha_fin'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fecha_fin" value="<?php echo $this->form_encode_input($fecha_fin) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fecha_fin_line" id="hidden_field_data_fecha_fin" style="<?php echo $sStyleHidden_fecha_fin; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fecha_fin_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fecha_fin_label" style=""><span id="id_label_fecha_fin"><?php echo $this->nm_new_label['fecha_fin']; ?></span></span><br><input type="hidden" name="fecha_fin" value="<?php echo $this->form_encode_input($fecha_fin); ?>"><span id="id_ajax_label_fecha_fin"><?php echo nl2br($fecha_fin); ?></span>
<?php
$tmp_form_data = $this->field_config['fecha_fin']['date_format'];
$tmp_form_data = str_replace('aaaa', 'yyyy', $tmp_form_data);
$tmp_form_data = str_replace('dd'  , $this->Ini->Nm_lang['lang_othr_date_days'], $tmp_form_data);
$tmp_form_data = str_replace('mm'  , $this->Ini->Nm_lang['lang_othr_date_mnth'], $tmp_form_data);
$tmp_form_data = str_replace('yyyy', $this->Ini->Nm_lang['lang_othr_date_year'], $tmp_form_data);
$tmp_form_data = str_replace('hh'  , $this->Ini->Nm_lang['lang_othr_date_hour'], $tmp_form_data);
$tmp_form_data = str_replace('ii'  , $this->Ini->Nm_lang['lang_othr_date_mint'], $tmp_form_data);
$tmp_form_data = str_replace('ss'  , $this->Ini->Nm_lang['lang_othr_date_scnd'], $tmp_form_data);
$tmp_form_data = str_replace(';'   , ' '                                       , $tmp_form_data);
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fecha_fin_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_fin_text"></span></td></tr></table></td></tr></table> </TD>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['run_iframe'] != "R")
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['run_iframe'] != "R")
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
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['run_iframe'] != "F") { if ('parcial' == $this->form_paginacao) {?><script>summary_atualiza(<?php echo ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['reg_start'] + 1). ", " . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['reg_qtd'] . ", " . ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['total'] + 1)?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['run_iframe'] != "F") { if ('total' == $this->form_paginacao) {?><script>summary_atualiza(1, <?php echo $this->sc_max_reg . ", " . $this->sc_max_reg?>);</script><?php }} ?>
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
  $nm_sc_blocos_da_pag = array(0,1,2,3,4,5,6,7,8,9,10,11,12);

  foreach ($this->Ini->nm_hidden_blocos as $bloco => $hidden)
  {
      if ($hidden == "off" && in_array($bloco, $nm_sc_blocos_da_pag))
      {
          echo "document.getElementById('hidden_bloco_" . $bloco . "').style.visibility = 'hidden';";
          if (isset($nm_sc_blocos_aba[$bloco]))
          {
               echo "document.getElementById('id_tabs_" . $nm_sc_blocos_aba[$bloco] . "_" . $bloco . "').style.display = 'none';";
          }
      }
  }
?>
$(window).bind("load", function() {
<?php
  $nm_sc_blocos_da_pag = array(0,1,2,3,4,5,6,7,8,9,10,11,12);

  foreach ($this->Ini->nm_hidden_blocos as $bloco => $hidden)
  {
      if ($hidden == "off" && in_array($bloco, $nm_sc_blocos_da_pag))
      {
          echo "document.getElementById('hidden_bloco_" . $bloco . "').style.display = 'none';";
          echo "document.getElementById('hidden_bloco_" . $bloco . "').style.visibility = '';";
      }
  }
?>
});
</script> 
<script>
<?php
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("gs_form_conducta_mob");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("gs_form_conducta_mob");
 parent.scAjaxDetailHeight("gs_form_conducta_mob", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("gs_form_conducta_mob", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("gs_form_conducta_mob", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['sc_modal'])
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
	function scBtnFn_boton_imag() {
		if ($("#sc_boton_imag_top").length && $("#sc_boton_imag_top").is(":visible")) {
			sc_btn_boton_imag()
			 return;
		}
	}
	function scBtnFn_boton_paracli() {
		if ($("#sc_boton_paracli_top").length && $("#sc_boton_paracli_top").is(":visible")) {
			sc_btn_boton_paracli()
			 return;
		}
	}
	function scBtnFn_boton_procedi() {
		if ($("#sc_boton_procedi_top").length && $("#sc_boton_procedi_top").is(":visible")) {
			sc_btn_boton_procedi()
			 return;
		}
	}
	function scBtnFn_boton_inter() {
		if ($("#sc_boton_inter_top").length && $("#sc_boton_inter_top").is(":visible")) {
			sc_btn_boton_inter()
			 return;
		}
	}
	function scBtnFn_boton_presc() {
		if ($("#sc_boton_presc_top").length && $("#sc_boton_presc_top").is(":visible")) {
			sc_btn_boton_presc()
			 return;
		}
	}
	function scBtnFn_boton_imag_1() {
		if ($("#sc_boton_imag_1_top").length && $("#sc_boton_imag_1_top").is(":visible")) {
			sc_btn_boton_imag_1()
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
$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_conducta_mob']['buttonStatus'] = $this->nmgp_botoes;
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
