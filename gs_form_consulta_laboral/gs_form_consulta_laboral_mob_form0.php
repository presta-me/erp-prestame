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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("" . $_SESSION['nombre_p'] . ""); } else { echo strip_tags("" . $_SESSION['nombre_p'] . ""); } ?></TITLE>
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
.css_read_off_habi_fecha button {
	background-color: transparent;
	border: 0;
	padding: 0
}
.css_read_off_enf_fecha button {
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>gs_form_consulta_laboral/gs_form_consulta_laboral_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("gs_form_consulta_laboral_mob_sajax_js.php");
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

 function DISABLE_BUTTON(id_element) {
  var button = document.getElementById(id_element);
  
  button.onclick = null; // Removes the onclick function
  button.removeAttribute("onclick"); // Removes inline onclick attribute
  button.style.pointerEvents = "none"; // Disables all mouse interactions
  button.style.opacity = "0.5"; // Makes it visually disabled
  button.style.cursor = "not-allowed"; // Changes cursor appearance
  
  console.log("button has been disabled");
  return;
 } // DISABLE_BUTTON

 function DISABLE_FIELD(id_element) {
  var elemento = document.getElementById(id_element);
  	elemento.disabled = true;
  	elemento.style.backgroundColor = "#DCDCDC";
  console.log("Field has been disabled");
  return;
 } // DISABLE_FIELD

 function ENABLE_BUTTON(id_element) {
  var button = document.getElementById(id_element);
  
  button.style.pointerEvents = "auto"; // Re-enable mouse interactions
              button.style.opacity = "1"; // Restore visibility
              button.style.cursor = "pointer"; // Restore cursor
              button.onclick = function() { nm_submit_cap('/scriptcase/app/gestion_erp/gs_grid_cie10/', '@SC_par@4672@SC_par@gs_form_consulta_laboral@SC_par@59714d4ba306321de019fb6a77564a9a'); return false; };
  
  console.log("button has been disabled");
  return;
 } // ENABLE_BUTTON

 function ENABLE_FIELD(id_element) {
  var elemento = document.getElementById(id_element);
  	elemento.disabled = false;
  	elemento.style.backgroundColor = "#D3E4F2";
  console.log("Field has been Enabled");
  return;
 } // ENABLE_FIELD

 function REFRESH_ACCIDENTES() {
  {
  var fram = document.getElementById('nmsc_iframe_liga_gs_form_laboral_accidentes');
  var srcant = fram.src;
  fram.src='';
  fram.src=srcant
  }
  
 } // REFRESH_ACCIDENTES

 function REFRESH_ACTIVIDADES() {
  {
  var fram = document.getElementById('nmsc_iframe_liga_gs_form_laboral_actividad');
  var srcant = fram.src;
  fram.src='';
  fram.src=srcant
  }
  
 } // REFRESH_ACTIVIDADES

 function REFRESH_ENFERMEDADES() {
  {
  var fram = document.getElementById('nmsc_iframe_liga_gs_form_lab_enfermedades');
  var srcant = fram.src;
  fram.src='';
  fram.src=srcant
  }
  
 } // REFRESH_ENFERMEDADES

 function REFRESH_HABITOS() {
  {
  var fram = document.getElementById('nmsc_iframe_liga_gs_form_laboral_habitos');
  var srcant = fram.src;
  fram.src='';
  fram.src=srcant
  }
  
 } // REFRESH_HABITOS
<?php

include_once('gs_form_consulta_laboral_mob_jquery.php');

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

  $("#hidden_bloco_0,#hidden_bloco_6,#hidden_bloco_10,#hidden_bloco_14,#hidden_bloco_16").each(function() {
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
   function SC_btn_grp_text() {
      $(".scBtnGrpText").mouseover(function() { $(this).addClass("scBtnGrpTextOver"); }).mouseout(function() { $(this).removeClass("scBtnGrpTextOver"); });
   };
 if($(".sc-ui-block-control").length) {
  preloadBlock = new Image();
  preloadBlock.src = "<?php echo $this->Ini->path_icones; ?>/" + sc_blockExp;
 }

 var show_block = {
    "hidden_bloco_0": true,
    "hidden_bloco_6": true,
    "hidden_bloco_10": true,
    "hidden_bloco_14": true,
    "hidden_bloco_16": true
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
    if ("hidden_bloco_9" == block_id) {
      scAjaxDetailHeight("gs_form_laboral_accidentes", $($("#nmsc_iframe_liga_gs_form_laboral_accidentes")[0].contentWindow.document).innerHeight());
    }
    if ("hidden_bloco_13" == block_id) {
      scAjaxDetailHeight("gs_form_lab_enfermedades", $($("#nmsc_iframe_liga_gs_form_lab_enfermedades")[0].contentWindow.document).innerHeight());
    }
    if ("hidden_bloco_15" == block_id) {
      scAjaxDetailHeight("gs_form_laboral_actividad", $($("#nmsc_iframe_liga_gs_form_laboral_actividad")[0].contentWindow.document).innerHeight());
    }
    if ("hidden_bloco_17" == block_id) {
      scAjaxDetailHeight("gs_form_laboral_habitos", $($("#nmsc_iframe_liga_gs_form_laboral_habitos")[0].contentWindow.document).innerHeight());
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


  $(".sc-ui-autocomp-enf_descripcion", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "enf_descripcion" != sId ? sId.substr(15) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_gs_form_consulta_laboral_mob_event_enf_descripcion_onchange) { do_ajax_gs_form_consulta_laboral_mob_event_enf_descripcion_onchange(sRow); }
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
     url: "gs_form_consulta_laboral_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_enf_descripcion",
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
    var sId = $(this).attr("id").substr(6), sRow = 'enf_descripcion' != sId ? sId.substr(15) : '';
    if ("" == $(this).val()) {
     do_ajax_gs_form_consulta_laboral_mob_event_enf_descripcion_onchange(sRow);
    }
   },
   focus: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'enf_descripcion' != sId ? sId.substr(15) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'enf_descripcion' != sId ? sId.substr(15) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    do_ajax_gs_form_consulta_laboral_mob_event_enf_descripcion_onchange(sRow);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_enf_descripcion", elem).on("focus", function() {
    $("#id_sc_field_enf_descripcion").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_enf_descripcion").trigger("blur");
  });
}
</script>
</HEAD>
<?php
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['recarga'];
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
    $remove_border = '';
    $vertical_center = '';
?>
<body class="scFormPage" style="<?php echo $remove_margin . $str_iframe_body . $vertical_center; ?>">
<?php

if (isset($_SESSION['scriptcase']['gs_form_consulta_laboral']['error_buffer']) && '' != $_SESSION['scriptcase']['gs_form_consulta_laboral']['error_buffer'])
{
    echo $_SESSION['scriptcase']['gs_form_consulta_laboral']['error_buffer'];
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
 include_once("gs_form_consulta_laboral_mob_js0.php");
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
               action="gs_form_consulta_laboral_mob.php" 
               target="_self">
<input type="hidden" name="nmgp_url_saida" value="">
<?php
if ('novo' == $this->nmgp_opcao || 'incluir' == $this->nmgp_opcao)
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['insert_validation'] = md5(time() . rand(1, 99999));
?>
<input type="hidden" name="nmgp_ins_valid" value="<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['insert_validation']; ?>">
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
<input type="hidden" name="id_riesgos" value="<?php  echo $this->form_encode_input($this->id_riesgos) ?>">
<input type="hidden" name="_sc_force_mobile" id="sc-id-mobile-control" value="" />
<?php
$_SESSION['scriptcase']['error_span_title']['gs_form_consulta_laboral_mob'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['gs_form_consulta_laboral_mob'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
<table id="main_table_form"  align="center" cellpadding=0 cellspacing=0  width="90%">
 <tr>
  <td>
  <div class="scFormBorder" style="<?php echo (isset($remove_border) ? $remove_border : ''); ?>">
   <table width='100%' cellspacing=0 cellpadding=0>
<tr><td>
<?php
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['run_iframe'] != "R")
{
    $NM_btn = false;
      if ($this->nmgp_botoes['qsearch'] == "on" && $opcao_botoes != "novo")
      {
          $OPC_cmp = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['fast_search'][0] : "";
          $OPC_arg = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['fast_search'][1] : "";
          $OPC_dat = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['fast_search'][2] : "";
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
    if (($opcao_botoes == "novo") && (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && ($nm_apl_dependente != 1 || $this->nm_Start_new) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['run_iframe'] != "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = (($this->nm_flag_saida_novo == "S" || ($this->nm_Start_new && !$this->aba_iframe)) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-14", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['run_iframe'] == "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = ($this->nm_flag_saida_novo == "S" && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-15", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-16", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-17", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['empty_filter'] = true;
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf0\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>ELEMENTOS DE PROTECCION PERSONAL<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['epp']))
   {
       $this->nm_new_label['epp'] = "";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $epp = $this->epp;
   $sStyleHidden_epp = '';
   if (isset($this->nmgp_cmp_hidden['epp']) && $this->nmgp_cmp_hidden['epp'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['epp']);
       $sStyleHidden_epp = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_epp = 'display: none;';
   $sStyleReadInp_epp = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['epp']) && $this->nmgp_cmp_readonly['epp'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['epp']);
       $sStyleReadLab_epp = '';
       $sStyleReadInp_epp = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['epp']) && $this->nmgp_cmp_hidden['epp'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="epp" value="<?php echo $this->form_encode_input($this->epp) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->epp_1 = explode(";", trim($this->epp));
  } 
  else
  {
      if (empty($this->epp))
      {
          $this->epp_1 = array(); 
      } 
      else
      {
          $this->epp_1 = $this->epp; 
          $this->epp= ""; 
          foreach ($this->epp_1 as $cada_epp)
          {
             if (!empty($this->epp))
             {
                 $this->epp.= ";"; 
             } 
             $this->epp.= $cada_epp; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_epp_line" id="hidden_field_data_epp" style="<?php echo $sStyleHidden_epp; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_epp_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_epp_label" style=""><span id="id_label_epp"><?php echo $this->nm_new_label['epp']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["epp"]) &&  $this->nmgp_cmp_readonly["epp"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_epp']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_epp'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_epp']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_epp'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_epp']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_epp'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_epp']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_epp'] = array(); 
    }

   $old_value_habi_fecha = $this->habi_fecha;
   $old_value_acci_incap = $this->acci_incap;
   $old_value_enf_fecha = $this->enf_fecha;
   $old_value_enf_descripcion = $this->enf_descripcion;
   $old_value_acti_cantidad = $this->acti_cantidad;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_habi_fecha = $this->habi_fecha;
   $unformatted_value_acci_incap = $this->acci_incap;
   $unformatted_value_enf_fecha = $this->enf_fecha;
   $unformatted_value_enf_descripcion = $this->enf_descripcion;
   $unformatted_value_acti_cantidad = $this->acti_cantidad;

   $fisicos_val_str = "''";
   if (!empty($this->fisicos))
   {
       if (is_array($this->fisicos))
       {
           $Tmp_array = $this->fisicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->fisicos);
       }
       $fisicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $fisicos_val_str)
          {
             $fisicos_val_str .= ", ";
          }
          $fisicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $biologicos_val_str = "''";
   if (!empty($this->biologicos))
   {
       if (is_array($this->biologicos))
       {
           $Tmp_array = $this->biologicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->biologicos);
       }
       $biologicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $biologicos_val_str)
          {
             $biologicos_val_str .= ", ";
          }
          $biologicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $biomecanicos_val_str = "''";
   if (!empty($this->biomecanicos))
   {
       if (is_array($this->biomecanicos))
       {
           $Tmp_array = $this->biomecanicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->biomecanicos);
       }
       $biomecanicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $biomecanicos_val_str)
          {
             $biomecanicos_val_str .= ", ";
          }
          $biomecanicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $quimicos_val_str = "''";
   if (!empty($this->quimicos))
   {
       if (is_array($this->quimicos))
       {
           $Tmp_array = $this->quimicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->quimicos);
       }
       $quimicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $quimicos_val_str)
          {
             $quimicos_val_str .= ", ";
          }
          $quimicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $psicosociales_val_str = "''";
   if (!empty($this->psicosociales))
   {
       if (is_array($this->psicosociales))
       {
           $Tmp_array = $this->psicosociales;
       }
       else
       {
           $Tmp_array = explode(";", $this->psicosociales);
       }
       $psicosociales_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $psicosociales_val_str)
          {
             $psicosociales_val_str .= ", ";
          }
          $psicosociales_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $epp_val_str = "''";
   if (!empty($this->epp))
   {
       if (is_array($this->epp))
       {
           $Tmp_array = $this->epp;
       }
       else
       {
           $Tmp_array = explode(";", $this->epp);
       }
       $epp_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $epp_val_str)
          {
             $epp_val_str .= ", ";
          }
          $epp_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $enf_laborales_val_str = "";
   if (!empty($this->enf_laborales))
   {
       if (is_array($this->enf_laborales))
       {
           $Tmp_array = $this->enf_laborales;
       }
       else
       {
           $Tmp_array = explode(";", $this->enf_laborales);
       }
       $enf_laborales_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $enf_laborales_val_str)
          {
             $enf_laborales_val_str .= ", ";
          }
          $enf_laborales_val_str .= $Tmp_val_cmp;
       }
   }
   $acc_laborales_val_str = "";
   if (!empty($this->acc_laborales))
   {
       if (is_array($this->acc_laborales))
       {
           $Tmp_array = $this->acc_laborales;
       }
       else
       {
           $Tmp_array = explode(";", $this->acc_laborales);
       }
       $acc_laborales_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $acc_laborales_val_str)
          {
             $acc_laborales_val_str .= ", ";
          }
          $acc_laborales_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id_epp, epp  FROM gs_list_epp  ORDER BY id_epp";

   $this->habi_fecha = $old_value_habi_fecha;
   $this->acci_incap = $old_value_acci_incap;
   $this->enf_fecha = $old_value_enf_fecha;
   $this->enf_descripcion = $old_value_enf_descripcion;
   $this->acti_cantidad = $old_value_acti_cantidad;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_epp'][] = $rs->fields[0];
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
   $epp_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->epp_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  $epp_look .= $cadaselect[0] . "&nbsp;";
                  break;
              }
          }
          $x++; 
   }

?>
<input type="hidden" name="epp" value="<?php echo $this->form_encode_input($epp) . "\">" . $epp_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_epp();
   $x = 0 ; 
   $epp_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->epp_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  $epp_look .= $cadaselect[0] . "<br>";
                  break;
              }
          }
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_epp\" class=\"css_epp_line\" style=\"" .  $sStyleReadLab_epp . "\">" . $this->form_format_readonly("epp", $this->form_encode_input($epp_look)) . "</span><span id=\"id_read_off_epp\" class=\"css_read_off_epp css_epp_line\" style=\"" . $sStyleReadInp_epp . "\">";
   echo "<div id=\"idAjaxCheckbox_epp\" class=\"css_epp_line\" style=\"display: inline-block\">\r\n";
   $y = 0 ; 
   echo "<table cellspacing=0 cellpadding=0 border=0>\r\n";
   echo " <tr>\r\n";
   unset($cadacheck); 
   while (!empty($todo[$x])) 
   {
          $cadacheck = explode("?#?", $todo[$x]) ; 
          if ($y == 3)
          {
              echo " </tr>\r\n";
              echo " <tr>\r\n";
              $y = 0;
          }
          echo "  <td class=\"scFormDataFontOdd  css_epp_line\">\r\n";
          $tempOptionId = "id-opt-epp-" . $x;
          echo "      <input type=checkbox id=\"" . $tempOptionId . "\" class=\"sc-ui-checkbox-epp sc-ui-checkbox-epp\" name=\"epp[]\" value=\"$cadacheck[1]\"" ; 
          foreach ($this->epp_1 as $Dados)
          {
              if ($Dados === $cadacheck[1])
              {
                  echo " checked" ; 
                  break;
              }
          }
          if (strtoupper($cadacheck[2]) == "S") 
          {
              if (empty($this->epp)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_epp_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_epp_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['epp_observaciones']))
    {
        $this->nm_new_label['epp_observaciones'] = "Observaciones";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $epp_observaciones = $this->epp_observaciones;
   $sStyleHidden_epp_observaciones = '';
   if (isset($this->nmgp_cmp_hidden['epp_observaciones']) && $this->nmgp_cmp_hidden['epp_observaciones'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['epp_observaciones']);
       $sStyleHidden_epp_observaciones = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_epp_observaciones = 'display: none;';
   $sStyleReadInp_epp_observaciones = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['epp_observaciones']) && $this->nmgp_cmp_readonly['epp_observaciones'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['epp_observaciones']);
       $sStyleReadLab_epp_observaciones = '';
       $sStyleReadInp_epp_observaciones = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['epp_observaciones']) && $this->nmgp_cmp_hidden['epp_observaciones'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="epp_observaciones" value="<?php echo $this->form_encode_input($epp_observaciones) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_epp_observaciones_line" id="hidden_field_data_epp_observaciones" style="<?php echo $sStyleHidden_epp_observaciones; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_epp_observaciones_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_epp_observaciones_label" style=""><span id="id_label_epp_observaciones"><?php echo $this->nm_new_label['epp_observaciones']; ?></span></span><br>
<?php
$epp_observaciones_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($epp_observaciones));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["epp_observaciones"]) &&  $this->nmgp_cmp_readonly["epp_observaciones"] == "on") { 

 ?>
<input type="hidden" name="epp_observaciones" value="<?php echo $this->form_encode_input($epp_observaciones) . "\">" . $epp_observaciones_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_epp_observaciones" class="sc-ui-readonly-epp_observaciones css_epp_observaciones_line" style="<?php echo $sStyleReadLab_epp_observaciones; ?>"><?php echo $this->form_format_readonly("epp_observaciones", $this->form_encode_input($epp_observaciones_val)); ?></span><span id="id_read_off_epp_observaciones" class="css_read_off_epp_observaciones<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_epp_observaciones; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_epp_observaciones_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="epp_observaciones" id="id_sc_field_epp_observaciones" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $epp_observaciones; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_epp_observaciones_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_epp_observaciones_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_epp_observaciones_dumb = ('' == $sStyleHidden_epp_observaciones) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_epp_observaciones_dumb" style="<?php echo $sStyleHidden_epp_observaciones_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_1"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_1"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_1" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">RIESGOS LABORALES</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['fisicos']))
   {
       $this->nm_new_label['fisicos'] = "Riesgos Fisicos";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fisicos = $this->fisicos;
   $sStyleHidden_fisicos = '';
   if (isset($this->nmgp_cmp_hidden['fisicos']) && $this->nmgp_cmp_hidden['fisicos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fisicos']);
       $sStyleHidden_fisicos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fisicos = 'display: none;';
   $sStyleReadInp_fisicos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fisicos']) && $this->nmgp_cmp_readonly['fisicos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fisicos']);
       $sStyleReadLab_fisicos = '';
       $sStyleReadInp_fisicos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fisicos']) && $this->nmgp_cmp_hidden['fisicos'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="fisicos" value="<?php echo $this->form_encode_input($this->fisicos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->fisicos_1 = explode(";", trim($this->fisicos));
  } 
  else
  {
      if (empty($this->fisicos))
      {
          $this->fisicos_1 = array(); 
      } 
      else
      {
          $this->fisicos_1 = $this->fisicos; 
          $this->fisicos= ""; 
          foreach ($this->fisicos_1 as $cada_fisicos)
          {
             if (!empty($this->fisicos))
             {
                 $this->fisicos.= ";"; 
             } 
             $this->fisicos.= $cada_fisicos; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_fisicos_line" id="hidden_field_data_fisicos" style="<?php echo $sStyleHidden_fisicos; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fisicos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fisicos_label" style=""><span id="id_label_fisicos"><?php echo $this->nm_new_label['fisicos']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fisicos"]) &&  $this->nmgp_cmp_readonly["fisicos"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_fisicos']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_fisicos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_fisicos']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_fisicos'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_fisicos']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_fisicos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_fisicos']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_fisicos'] = array(); 
    }

   $old_value_habi_fecha = $this->habi_fecha;
   $old_value_acci_incap = $this->acci_incap;
   $old_value_enf_fecha = $this->enf_fecha;
   $old_value_enf_descripcion = $this->enf_descripcion;
   $old_value_acti_cantidad = $this->acti_cantidad;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_habi_fecha = $this->habi_fecha;
   $unformatted_value_acci_incap = $this->acci_incap;
   $unformatted_value_enf_fecha = $this->enf_fecha;
   $unformatted_value_enf_descripcion = $this->enf_descripcion;
   $unformatted_value_acti_cantidad = $this->acti_cantidad;

   $nm_comando = "SELECT id_lista_riesgos, riesgo  FROM gs_list_riesgos  WHERE grupo = 1 ORDER BY id_lista_riesgos";

   $this->habi_fecha = $old_value_habi_fecha;
   $this->acci_incap = $old_value_acci_incap;
   $this->enf_fecha = $old_value_enf_fecha;
   $this->enf_descripcion = $old_value_enf_descripcion;
   $this->acti_cantidad = $old_value_acti_cantidad;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_fisicos'][] = $rs->fields[0];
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
   $fisicos_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->fisicos_1))
          {
              foreach ($this->fisicos_1 as $tmp_fisicos)
              {
                  if (trim($tmp_fisicos) === trim($cadaselect[1])) { $fisicos_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->fisicos) === trim($cadaselect[1])) { $fisicos_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="fisicos" value="<?php echo $this->form_encode_input($fisicos) . "\">" . $fisicos_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_fisicos();
   $x = 0 ; 
   $fisicos_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->fisicos_1))
          {
              foreach ($this->fisicos_1 as $tmp_fisicos)
              {
                  if (trim($tmp_fisicos) === trim($cadaselect[1])) { $fisicos_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->fisicos) === trim($cadaselect[1])) { $fisicos_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_fisicos\" class=\"css_fisicos_line\" style=\"" .  $sStyleReadLab_fisicos . "\">" . $this->form_format_readonly("fisicos", $this->form_encode_input($fisicos_look)) . "</span><span id=\"id_read_off_fisicos\" class=\"css_read_off_fisicos css_fisicos_line\" style=\"" . $sStyleReadInp_fisicos . "\">";
   echo "<div id=\"idAjaxCheckbox_fisicos\" class=\"css_fisicos_line\" style=\"display: inline-block\">\r\n";
   $y = 0 ; 
   echo "<table cellspacing=0 cellpadding=0 border=0>\r\n";
   echo " <tr>\r\n";
   unset($cadacheck); 
   while (!empty($todo[$x])) 
   {
          $cadacheck = explode("?#?", $todo[$x]) ; 
          if ($y == 1)
          {
              echo " </tr>\r\n";
              echo " <tr>\r\n";
              $y = 0;
          }
          echo "  <td class=\"scFormDataFontOdd  css_fisicos_line\">\r\n";
          $tempOptionId = "id-opt-fisicos-" . $x;
          echo "      <input type=checkbox id=\"" . $tempOptionId . "\" class=\"sc-ui-checkbox-fisicos sc-ui-checkbox-fisicos\" name=\"fisicos[]\" value=\"$cadacheck[1]\"" ; 
          foreach ($this->fisicos_1 as $Dados)
          {
              if ($Dados === $cadacheck[1])
              {
                  echo " checked" ; 
                  break;
              }
          }
          if (strtoupper($cadacheck[2]) == "S") 
          {
              if (empty($this->fisicos)) 
              {
                  echo " checked" ; 
              } 
          } 
          echo "  onClick=\"do_ajax_gs_form_consulta_laboral_mob_event_fisicos_onclick();\" >" ; 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fisicos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fisicos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['observaciones_fisicos']))
    {
        $this->nm_new_label['observaciones_fisicos'] = "Observaciones";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $observaciones_fisicos = $this->observaciones_fisicos;
   $sStyleHidden_observaciones_fisicos = '';
   if (isset($this->nmgp_cmp_hidden['observaciones_fisicos']) && $this->nmgp_cmp_hidden['observaciones_fisicos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['observaciones_fisicos']);
       $sStyleHidden_observaciones_fisicos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_observaciones_fisicos = 'display: none;';
   $sStyleReadInp_observaciones_fisicos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['observaciones_fisicos']) && $this->nmgp_cmp_readonly['observaciones_fisicos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['observaciones_fisicos']);
       $sStyleReadLab_observaciones_fisicos = '';
       $sStyleReadInp_observaciones_fisicos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['observaciones_fisicos']) && $this->nmgp_cmp_hidden['observaciones_fisicos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="observaciones_fisicos" value="<?php echo $this->form_encode_input($observaciones_fisicos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_observaciones_fisicos_line" id="hidden_field_data_observaciones_fisicos" style="<?php echo $sStyleHidden_observaciones_fisicos; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_observaciones_fisicos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_observaciones_fisicos_label" style=""><span id="id_label_observaciones_fisicos"><?php echo $this->nm_new_label['observaciones_fisicos']; ?></span></span><br>
<?php
$observaciones_fisicos_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($observaciones_fisicos));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["observaciones_fisicos"]) &&  $this->nmgp_cmp_readonly["observaciones_fisicos"] == "on") { 

 ?>
<input type="hidden" name="observaciones_fisicos" value="<?php echo $this->form_encode_input($observaciones_fisicos) . "\">" . $observaciones_fisicos_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_observaciones_fisicos" class="sc-ui-readonly-observaciones_fisicos css_observaciones_fisicos_line" style="<?php echo $sStyleReadLab_observaciones_fisicos; ?>"><?php echo $this->form_format_readonly("observaciones_fisicos", $this->form_encode_input($observaciones_fisicos_val)); ?></span><span id="id_read_off_observaciones_fisicos" class="css_read_off_observaciones_fisicos<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_observaciones_fisicos; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_observaciones_fisicos_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="observaciones_fisicos" id="id_sc_field_observaciones_fisicos" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $observaciones_fisicos; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_observaciones_fisicos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_observaciones_fisicos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_observaciones_fisicos_dumb = ('' == $sStyleHidden_observaciones_fisicos) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_observaciones_fisicos_dumb" style="<?php echo $sStyleHidden_observaciones_fisicos_dumb; ?>"></TD>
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
   if (!isset($this->nm_new_label['biologicos']))
   {
       $this->nm_new_label['biologicos'] = "Riesgos Biologicos";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $biologicos = $this->biologicos;
   $sStyleHidden_biologicos = '';
   if (isset($this->nmgp_cmp_hidden['biologicos']) && $this->nmgp_cmp_hidden['biologicos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['biologicos']);
       $sStyleHidden_biologicos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_biologicos = 'display: none;';
   $sStyleReadInp_biologicos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['biologicos']) && $this->nmgp_cmp_readonly['biologicos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['biologicos']);
       $sStyleReadLab_biologicos = '';
       $sStyleReadInp_biologicos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['biologicos']) && $this->nmgp_cmp_hidden['biologicos'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="biologicos" value="<?php echo $this->form_encode_input($this->biologicos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->biologicos_1 = explode(";", trim($this->biologicos));
  } 
  else
  {
      if (empty($this->biologicos))
      {
          $this->biologicos_1 = array(); 
      } 
      else
      {
          $this->biologicos_1 = $this->biologicos; 
          $this->biologicos= ""; 
          foreach ($this->biologicos_1 as $cada_biologicos)
          {
             if (!empty($this->biologicos))
             {
                 $this->biologicos.= ";"; 
             } 
             $this->biologicos.= $cada_biologicos; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_biologicos_line" id="hidden_field_data_biologicos" style="<?php echo $sStyleHidden_biologicos; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_biologicos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_biologicos_label" style=""><span id="id_label_biologicos"><?php echo $this->nm_new_label['biologicos']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["biologicos"]) &&  $this->nmgp_cmp_readonly["biologicos"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_biologicos']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_biologicos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_biologicos']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_biologicos'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_biologicos']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_biologicos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_biologicos']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_biologicos'] = array(); 
    }

   $old_value_habi_fecha = $this->habi_fecha;
   $old_value_acci_incap = $this->acci_incap;
   $old_value_enf_fecha = $this->enf_fecha;
   $old_value_enf_descripcion = $this->enf_descripcion;
   $old_value_acti_cantidad = $this->acti_cantidad;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_habi_fecha = $this->habi_fecha;
   $unformatted_value_acci_incap = $this->acci_incap;
   $unformatted_value_enf_fecha = $this->enf_fecha;
   $unformatted_value_enf_descripcion = $this->enf_descripcion;
   $unformatted_value_acti_cantidad = $this->acti_cantidad;

   $nm_comando = "SELECT id_lista_riesgos, riesgo  FROM gs_list_riesgos  WHERE grupo = 2 ORDER BY id_lista_riesgos";

   $this->habi_fecha = $old_value_habi_fecha;
   $this->acci_incap = $old_value_acci_incap;
   $this->enf_fecha = $old_value_enf_fecha;
   $this->enf_descripcion = $old_value_enf_descripcion;
   $this->acti_cantidad = $old_value_acti_cantidad;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_biologicos'][] = $rs->fields[0];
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
   $biologicos_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->biologicos_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  $biologicos_look .= $cadaselect[0] . "&nbsp;";
                  break;
              }
          }
          $x++; 
   }

?>
<input type="hidden" name="biologicos" value="<?php echo $this->form_encode_input($biologicos) . "\">" . $biologicos_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_biologicos();
   $x = 0 ; 
   $biologicos_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->biologicos_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  $biologicos_look .= $cadaselect[0] . "<br>";
                  break;
              }
          }
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_biologicos\" class=\"css_biologicos_line\" style=\"" .  $sStyleReadLab_biologicos . "\">" . $this->form_format_readonly("biologicos", $this->form_encode_input($biologicos_look)) . "</span><span id=\"id_read_off_biologicos\" class=\"css_read_off_biologicos css_biologicos_line\" style=\"" . $sStyleReadInp_biologicos . "\">";
   echo "<div id=\"idAjaxCheckbox_biologicos\" class=\"css_biologicos_line\" style=\"display: inline-block\">\r\n";
   $y = 0 ; 
   echo "<table cellspacing=0 cellpadding=0 border=0>\r\n";
   echo " <tr>\r\n";
   unset($cadacheck); 
   while (!empty($todo[$x])) 
   {
          $cadacheck = explode("?#?", $todo[$x]) ; 
          if ($y == 1)
          {
              echo " </tr>\r\n";
              echo " <tr>\r\n";
              $y = 0;
          }
          echo "  <td class=\"scFormDataFontOdd  css_biologicos_line\">\r\n";
          $tempOptionId = "id-opt-biologicos-" . $x;
          echo "      <input type=checkbox id=\"" . $tempOptionId . "\" class=\"sc-ui-checkbox-biologicos sc-ui-checkbox-biologicos\" name=\"biologicos[]\" value=\"$cadacheck[1]\"" ; 
          foreach ($this->biologicos_1 as $Dados)
          {
              if ($Dados === $cadacheck[1])
              {
                  echo " checked" ; 
                  break;
              }
          }
          if (strtoupper($cadacheck[2]) == "S") 
          {
              if (empty($this->biologicos)) 
              {
                  echo " checked" ; 
              } 
          } 
          echo "  onClick=\"do_ajax_gs_form_consulta_laboral_mob_event_biologicos_onclick();\" >" ; 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_biologicos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_biologicos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['observaciones_biologicos']))
    {
        $this->nm_new_label['observaciones_biologicos'] = "Observaciones";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $observaciones_biologicos = $this->observaciones_biologicos;
   $sStyleHidden_observaciones_biologicos = '';
   if (isset($this->nmgp_cmp_hidden['observaciones_biologicos']) && $this->nmgp_cmp_hidden['observaciones_biologicos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['observaciones_biologicos']);
       $sStyleHidden_observaciones_biologicos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_observaciones_biologicos = 'display: none;';
   $sStyleReadInp_observaciones_biologicos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['observaciones_biologicos']) && $this->nmgp_cmp_readonly['observaciones_biologicos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['observaciones_biologicos']);
       $sStyleReadLab_observaciones_biologicos = '';
       $sStyleReadInp_observaciones_biologicos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['observaciones_biologicos']) && $this->nmgp_cmp_hidden['observaciones_biologicos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="observaciones_biologicos" value="<?php echo $this->form_encode_input($observaciones_biologicos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_observaciones_biologicos_line" id="hidden_field_data_observaciones_biologicos" style="<?php echo $sStyleHidden_observaciones_biologicos; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_observaciones_biologicos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_observaciones_biologicos_label" style=""><span id="id_label_observaciones_biologicos"><?php echo $this->nm_new_label['observaciones_biologicos']; ?></span></span><br>
<?php
$observaciones_biologicos_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($observaciones_biologicos));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["observaciones_biologicos"]) &&  $this->nmgp_cmp_readonly["observaciones_biologicos"] == "on") { 

 ?>
<input type="hidden" name="observaciones_biologicos" value="<?php echo $this->form_encode_input($observaciones_biologicos) . "\">" . $observaciones_biologicos_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_observaciones_biologicos" class="sc-ui-readonly-observaciones_biologicos css_observaciones_biologicos_line" style="<?php echo $sStyleReadLab_observaciones_biologicos; ?>"><?php echo $this->form_format_readonly("observaciones_biologicos", $this->form_encode_input($observaciones_biologicos_val)); ?></span><span id="id_read_off_observaciones_biologicos" class="css_read_off_observaciones_biologicos<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_observaciones_biologicos; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_observaciones_biologicos_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="observaciones_biologicos" id="id_sc_field_observaciones_biologicos" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $observaciones_biologicos; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_observaciones_biologicos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_observaciones_biologicos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_observaciones_biologicos_dumb = ('' == $sStyleHidden_observaciones_biologicos) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_observaciones_biologicos_dumb" style="<?php echo $sStyleHidden_observaciones_biologicos_dumb; ?>"></TD>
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
   if (!isset($this->nm_new_label['biomecanicos']))
   {
       $this->nm_new_label['biomecanicos'] = "Riesgos Biomecanicos";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $biomecanicos = $this->biomecanicos;
   $sStyleHidden_biomecanicos = '';
   if (isset($this->nmgp_cmp_hidden['biomecanicos']) && $this->nmgp_cmp_hidden['biomecanicos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['biomecanicos']);
       $sStyleHidden_biomecanicos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_biomecanicos = 'display: none;';
   $sStyleReadInp_biomecanicos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['biomecanicos']) && $this->nmgp_cmp_readonly['biomecanicos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['biomecanicos']);
       $sStyleReadLab_biomecanicos = '';
       $sStyleReadInp_biomecanicos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['biomecanicos']) && $this->nmgp_cmp_hidden['biomecanicos'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="biomecanicos" value="<?php echo $this->form_encode_input($this->biomecanicos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->biomecanicos_1 = explode(";", trim($this->biomecanicos));
  } 
  else
  {
      if (empty($this->biomecanicos))
      {
          $this->biomecanicos_1 = array(); 
      } 
      else
      {
          $this->biomecanicos_1 = $this->biomecanicos; 
          $this->biomecanicos= ""; 
          foreach ($this->biomecanicos_1 as $cada_biomecanicos)
          {
             if (!empty($this->biomecanicos))
             {
                 $this->biomecanicos.= ";"; 
             } 
             $this->biomecanicos.= $cada_biomecanicos; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_biomecanicos_line" id="hidden_field_data_biomecanicos" style="<?php echo $sStyleHidden_biomecanicos; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_biomecanicos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_biomecanicos_label" style=""><span id="id_label_biomecanicos"><?php echo $this->nm_new_label['biomecanicos']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["biomecanicos"]) &&  $this->nmgp_cmp_readonly["biomecanicos"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_biomecanicos']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_biomecanicos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_biomecanicos']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_biomecanicos'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_biomecanicos']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_biomecanicos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_biomecanicos']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_biomecanicos'] = array(); 
    }

   $old_value_habi_fecha = $this->habi_fecha;
   $old_value_acci_incap = $this->acci_incap;
   $old_value_enf_fecha = $this->enf_fecha;
   $old_value_enf_descripcion = $this->enf_descripcion;
   $old_value_acti_cantidad = $this->acti_cantidad;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_habi_fecha = $this->habi_fecha;
   $unformatted_value_acci_incap = $this->acci_incap;
   $unformatted_value_enf_fecha = $this->enf_fecha;
   $unformatted_value_enf_descripcion = $this->enf_descripcion;
   $unformatted_value_acti_cantidad = $this->acti_cantidad;

   $nm_comando = "SELECT id_lista_riesgos, riesgo  FROM gs_list_riesgos  WHERE grupo = 3 ORDER BY id_lista_riesgos";

   $this->habi_fecha = $old_value_habi_fecha;
   $this->acci_incap = $old_value_acci_incap;
   $this->enf_fecha = $old_value_enf_fecha;
   $this->enf_descripcion = $old_value_enf_descripcion;
   $this->acti_cantidad = $old_value_acti_cantidad;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_biomecanicos'][] = $rs->fields[0];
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
   $biomecanicos_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->biomecanicos_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  $biomecanicos_look .= $cadaselect[0] . "&nbsp;";
                  break;
              }
          }
          $x++; 
   }

?>
<input type="hidden" name="biomecanicos" value="<?php echo $this->form_encode_input($biomecanicos) . "\">" . $biomecanicos_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_biomecanicos();
   $x = 0 ; 
   $biomecanicos_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->biomecanicos_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  $biomecanicos_look .= $cadaselect[0] . "<br>";
                  break;
              }
          }
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_biomecanicos\" class=\"css_biomecanicos_line\" style=\"" .  $sStyleReadLab_biomecanicos . "\">" . $this->form_format_readonly("biomecanicos", $this->form_encode_input($biomecanicos_look)) . "</span><span id=\"id_read_off_biomecanicos\" class=\"css_read_off_biomecanicos css_biomecanicos_line\" style=\"" . $sStyleReadInp_biomecanicos . "\">";
   echo "<div id=\"idAjaxCheckbox_biomecanicos\" class=\"css_biomecanicos_line\" style=\"display: inline-block\">\r\n";
   $y = 0 ; 
   echo "<table cellspacing=0 cellpadding=0 border=0>\r\n";
   echo " <tr>\r\n";
   unset($cadacheck); 
   while (!empty($todo[$x])) 
   {
          $cadacheck = explode("?#?", $todo[$x]) ; 
          if ($y == 1)
          {
              echo " </tr>\r\n";
              echo " <tr>\r\n";
              $y = 0;
          }
          echo "  <td class=\"scFormDataFontOdd  css_biomecanicos_line\">\r\n";
          $tempOptionId = "id-opt-biomecanicos-" . $x;
          echo "      <input type=checkbox id=\"" . $tempOptionId . "\" class=\"sc-ui-checkbox-biomecanicos sc-ui-checkbox-biomecanicos\" name=\"biomecanicos[]\" value=\"$cadacheck[1]\"" ; 
          foreach ($this->biomecanicos_1 as $Dados)
          {
              if ($Dados === $cadacheck[1])
              {
                  echo " checked" ; 
                  break;
              }
          }
          if (strtoupper($cadacheck[2]) == "S") 
          {
              if (empty($this->biomecanicos)) 
              {
                  echo " checked" ; 
              } 
          } 
          echo "  onClick=\"do_ajax_gs_form_consulta_laboral_mob_event_biomecanicos_onclick();\" >" ; 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_biomecanicos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_biomecanicos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['observaciones_biomecanicos']))
    {
        $this->nm_new_label['observaciones_biomecanicos'] = "Observaciones";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $observaciones_biomecanicos = $this->observaciones_biomecanicos;
   $sStyleHidden_observaciones_biomecanicos = '';
   if (isset($this->nmgp_cmp_hidden['observaciones_biomecanicos']) && $this->nmgp_cmp_hidden['observaciones_biomecanicos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['observaciones_biomecanicos']);
       $sStyleHidden_observaciones_biomecanicos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_observaciones_biomecanicos = 'display: none;';
   $sStyleReadInp_observaciones_biomecanicos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['observaciones_biomecanicos']) && $this->nmgp_cmp_readonly['observaciones_biomecanicos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['observaciones_biomecanicos']);
       $sStyleReadLab_observaciones_biomecanicos = '';
       $sStyleReadInp_observaciones_biomecanicos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['observaciones_biomecanicos']) && $this->nmgp_cmp_hidden['observaciones_biomecanicos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="observaciones_biomecanicos" value="<?php echo $this->form_encode_input($observaciones_biomecanicos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_observaciones_biomecanicos_line" id="hidden_field_data_observaciones_biomecanicos" style="<?php echo $sStyleHidden_observaciones_biomecanicos; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_observaciones_biomecanicos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_observaciones_biomecanicos_label" style=""><span id="id_label_observaciones_biomecanicos"><?php echo $this->nm_new_label['observaciones_biomecanicos']; ?></span></span><br>
<?php
$observaciones_biomecanicos_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($observaciones_biomecanicos));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["observaciones_biomecanicos"]) &&  $this->nmgp_cmp_readonly["observaciones_biomecanicos"] == "on") { 

 ?>
<input type="hidden" name="observaciones_biomecanicos" value="<?php echo $this->form_encode_input($observaciones_biomecanicos) . "\">" . $observaciones_biomecanicos_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_observaciones_biomecanicos" class="sc-ui-readonly-observaciones_biomecanicos css_observaciones_biomecanicos_line" style="<?php echo $sStyleReadLab_observaciones_biomecanicos; ?>"><?php echo $this->form_format_readonly("observaciones_biomecanicos", $this->form_encode_input($observaciones_biomecanicos_val)); ?></span><span id="id_read_off_observaciones_biomecanicos" class="css_read_off_observaciones_biomecanicos<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_observaciones_biomecanicos; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_observaciones_biomecanicos_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="observaciones_biomecanicos" id="id_sc_field_observaciones_biomecanicos" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $observaciones_biomecanicos; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_observaciones_biomecanicos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_observaciones_biomecanicos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_observaciones_biomecanicos_dumb = ('' == $sStyleHidden_observaciones_biomecanicos) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_observaciones_biomecanicos_dumb" style="<?php echo $sStyleHidden_observaciones_biomecanicos_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_4"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_4"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_4" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['psicosociales']))
   {
       $this->nm_new_label['psicosociales'] = "Riesgos Psicosociales";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $psicosociales = $this->psicosociales;
   $sStyleHidden_psicosociales = '';
   if (isset($this->nmgp_cmp_hidden['psicosociales']) && $this->nmgp_cmp_hidden['psicosociales'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['psicosociales']);
       $sStyleHidden_psicosociales = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_psicosociales = 'display: none;';
   $sStyleReadInp_psicosociales = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['psicosociales']) && $this->nmgp_cmp_readonly['psicosociales'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['psicosociales']);
       $sStyleReadLab_psicosociales = '';
       $sStyleReadInp_psicosociales = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['psicosociales']) && $this->nmgp_cmp_hidden['psicosociales'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="psicosociales" value="<?php echo $this->form_encode_input($this->psicosociales) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->psicosociales_1 = explode(";", trim($this->psicosociales));
  } 
  else
  {
      if (empty($this->psicosociales))
      {
          $this->psicosociales_1 = array(); 
      } 
      else
      {
          $this->psicosociales_1 = $this->psicosociales; 
          $this->psicosociales= ""; 
          foreach ($this->psicosociales_1 as $cada_psicosociales)
          {
             if (!empty($this->psicosociales))
             {
                 $this->psicosociales.= ";"; 
             } 
             $this->psicosociales.= $cada_psicosociales; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_psicosociales_line" id="hidden_field_data_psicosociales" style="<?php echo $sStyleHidden_psicosociales; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_psicosociales_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_psicosociales_label" style=""><span id="id_label_psicosociales"><?php echo $this->nm_new_label['psicosociales']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['php_cmp_required']['psicosociales']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['php_cmp_required']['psicosociales'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["psicosociales"]) &&  $this->nmgp_cmp_readonly["psicosociales"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_psicosociales']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_psicosociales'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_psicosociales']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_psicosociales'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_psicosociales']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_psicosociales'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_psicosociales']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_psicosociales'] = array(); 
    }

   $old_value_habi_fecha = $this->habi_fecha;
   $old_value_acci_incap = $this->acci_incap;
   $old_value_enf_fecha = $this->enf_fecha;
   $old_value_enf_descripcion = $this->enf_descripcion;
   $old_value_acti_cantidad = $this->acti_cantidad;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_habi_fecha = $this->habi_fecha;
   $unformatted_value_acci_incap = $this->acci_incap;
   $unformatted_value_enf_fecha = $this->enf_fecha;
   $unformatted_value_enf_descripcion = $this->enf_descripcion;
   $unformatted_value_acti_cantidad = $this->acti_cantidad;

   $nm_comando = "SELECT id_lista_riesgos, riesgo  FROM gs_list_riesgos  WHERE grupo = 4 ORDER BY id_lista_riesgos";

   $this->habi_fecha = $old_value_habi_fecha;
   $this->acci_incap = $old_value_acci_incap;
   $this->enf_fecha = $old_value_enf_fecha;
   $this->enf_descripcion = $old_value_enf_descripcion;
   $this->acti_cantidad = $old_value_acti_cantidad;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_psicosociales'][] = $rs->fields[0];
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
   $psicosociales_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->psicosociales_1))
          {
              foreach ($this->psicosociales_1 as $tmp_psicosociales)
              {
                  if (trim($tmp_psicosociales) === trim($cadaselect[1])) { $psicosociales_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->psicosociales) === trim($cadaselect[1])) { $psicosociales_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="psicosociales" value="<?php echo $this->form_encode_input($psicosociales) . "\">" . $psicosociales_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_psicosociales();
   $x = 0 ; 
   $psicosociales_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->psicosociales_1))
          {
              foreach ($this->psicosociales_1 as $tmp_psicosociales)
              {
                  if (trim($tmp_psicosociales) === trim($cadaselect[1])) { $psicosociales_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->psicosociales) === trim($cadaselect[1])) { $psicosociales_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_psicosociales\" class=\"css_psicosociales_line\" style=\"" .  $sStyleReadLab_psicosociales . "\">" . $this->form_format_readonly("psicosociales", $this->form_encode_input($psicosociales_look)) . "</span><span id=\"id_read_off_psicosociales\" class=\"css_read_off_psicosociales css_psicosociales_line\" style=\"" . $sStyleReadInp_psicosociales . "\">";
   echo "<div id=\"idAjaxCheckbox_psicosociales\" class=\"css_psicosociales_line\" style=\"display: inline-block\">\r\n";
   $y = 0 ; 
   echo "<table cellspacing=0 cellpadding=0 border=0>\r\n";
   echo " <tr>\r\n";
   unset($cadacheck); 
   while (!empty($todo[$x])) 
   {
          $cadacheck = explode("?#?", $todo[$x]) ; 
          if ($y == 1)
          {
              echo " </tr>\r\n";
              echo " <tr>\r\n";
              $y = 0;
          }
          echo "  <td class=\"scFormDataFontOdd  css_psicosociales_line\">\r\n";
          $tempOptionId = "id-opt-psicosociales-" . $x;
          echo "      <input type=checkbox id=\"" . $tempOptionId . "\" class=\"sc-ui-checkbox-psicosociales sc-ui-checkbox-psicosociales\" name=\"psicosociales[]\" value=\"$cadacheck[1]\"" ; 
          foreach ($this->psicosociales_1 as $Dados)
          {
              if ($Dados === $cadacheck[1])
              {
                  echo " checked" ; 
                  break;
              }
          }
          if (strtoupper($cadacheck[2]) == "S") 
          {
              if (empty($this->psicosociales)) 
              {
                  echo " checked" ; 
              } 
          } 
          echo "  onClick=\"do_ajax_gs_form_consulta_laboral_mob_event_psicosociales_onclick();\" >" ; 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_psicosociales_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_psicosociales_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['observaciones_psicosocial']))
    {
        $this->nm_new_label['observaciones_psicosocial'] = "Observaciones";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $observaciones_psicosocial = $this->observaciones_psicosocial;
   $sStyleHidden_observaciones_psicosocial = '';
   if (isset($this->nmgp_cmp_hidden['observaciones_psicosocial']) && $this->nmgp_cmp_hidden['observaciones_psicosocial'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['observaciones_psicosocial']);
       $sStyleHidden_observaciones_psicosocial = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_observaciones_psicosocial = 'display: none;';
   $sStyleReadInp_observaciones_psicosocial = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['observaciones_psicosocial']) && $this->nmgp_cmp_readonly['observaciones_psicosocial'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['observaciones_psicosocial']);
       $sStyleReadLab_observaciones_psicosocial = '';
       $sStyleReadInp_observaciones_psicosocial = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['observaciones_psicosocial']) && $this->nmgp_cmp_hidden['observaciones_psicosocial'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="observaciones_psicosocial" value="<?php echo $this->form_encode_input($observaciones_psicosocial) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_observaciones_psicosocial_line" id="hidden_field_data_observaciones_psicosocial" style="<?php echo $sStyleHidden_observaciones_psicosocial; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_observaciones_psicosocial_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_observaciones_psicosocial_label" style=""><span id="id_label_observaciones_psicosocial"><?php echo $this->nm_new_label['observaciones_psicosocial']; ?></span></span><br>
<?php
$observaciones_psicosocial_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($observaciones_psicosocial));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["observaciones_psicosocial"]) &&  $this->nmgp_cmp_readonly["observaciones_psicosocial"] == "on") { 

 ?>
<input type="hidden" name="observaciones_psicosocial" value="<?php echo $this->form_encode_input($observaciones_psicosocial) . "\">" . $observaciones_psicosocial_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_observaciones_psicosocial" class="sc-ui-readonly-observaciones_psicosocial css_observaciones_psicosocial_line" style="<?php echo $sStyleReadLab_observaciones_psicosocial; ?>"><?php echo $this->form_format_readonly("observaciones_psicosocial", $this->form_encode_input($observaciones_psicosocial_val)); ?></span><span id="id_read_off_observaciones_psicosocial" class="css_read_off_observaciones_psicosocial<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_observaciones_psicosocial; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_observaciones_psicosocial_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="observaciones_psicosocial" id="id_sc_field_observaciones_psicosocial" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $observaciones_psicosocial; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_observaciones_psicosocial_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_observaciones_psicosocial_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_observaciones_psicosocial_dumb = ('' == $sStyleHidden_observaciones_psicosocial) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_observaciones_psicosocial_dumb" style="<?php echo $sStyleHidden_observaciones_psicosocial_dumb; ?>"></TD>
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
   if (!isset($this->nm_new_label['quimicos']))
   {
       $this->nm_new_label['quimicos'] = "Riesgos Químicos";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $quimicos = $this->quimicos;
   $sStyleHidden_quimicos = '';
   if (isset($this->nmgp_cmp_hidden['quimicos']) && $this->nmgp_cmp_hidden['quimicos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['quimicos']);
       $sStyleHidden_quimicos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_quimicos = 'display: none;';
   $sStyleReadInp_quimicos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['quimicos']) && $this->nmgp_cmp_readonly['quimicos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['quimicos']);
       $sStyleReadLab_quimicos = '';
       $sStyleReadInp_quimicos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['quimicos']) && $this->nmgp_cmp_hidden['quimicos'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="quimicos" value="<?php echo $this->form_encode_input($this->quimicos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->quimicos_1 = explode(";", trim($this->quimicos));
  } 
  else
  {
      if (empty($this->quimicos))
      {
          $this->quimicos_1 = array(); 
      } 
      else
      {
          $this->quimicos_1 = $this->quimicos; 
          $this->quimicos= ""; 
          foreach ($this->quimicos_1 as $cada_quimicos)
          {
             if (!empty($this->quimicos))
             {
                 $this->quimicos.= ";"; 
             } 
             $this->quimicos.= $cada_quimicos; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_quimicos_line" id="hidden_field_data_quimicos" style="<?php echo $sStyleHidden_quimicos; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_quimicos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_quimicos_label" style=""><span id="id_label_quimicos"><?php echo $this->nm_new_label['quimicos']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['php_cmp_required']['quimicos']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['php_cmp_required']['quimicos'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["quimicos"]) &&  $this->nmgp_cmp_readonly["quimicos"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_quimicos']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_quimicos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_quimicos']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_quimicos'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_quimicos']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_quimicos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_quimicos']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_quimicos'] = array(); 
    }

   $old_value_habi_fecha = $this->habi_fecha;
   $old_value_acci_incap = $this->acci_incap;
   $old_value_enf_fecha = $this->enf_fecha;
   $old_value_enf_descripcion = $this->enf_descripcion;
   $old_value_acti_cantidad = $this->acti_cantidad;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_habi_fecha = $this->habi_fecha;
   $unformatted_value_acci_incap = $this->acci_incap;
   $unformatted_value_enf_fecha = $this->enf_fecha;
   $unformatted_value_enf_descripcion = $this->enf_descripcion;
   $unformatted_value_acti_cantidad = $this->acti_cantidad;

   $nm_comando = "SELECT id_lista_riesgos, riesgo  FROM gs_list_riesgos  WHERE grupo = 5 ORDER BY id_lista_riesgos";

   $this->habi_fecha = $old_value_habi_fecha;
   $this->acci_incap = $old_value_acci_incap;
   $this->enf_fecha = $old_value_enf_fecha;
   $this->enf_descripcion = $old_value_enf_descripcion;
   $this->acti_cantidad = $old_value_acti_cantidad;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_quimicos'][] = $rs->fields[0];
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
   $quimicos_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->quimicos_1))
          {
              foreach ($this->quimicos_1 as $tmp_quimicos)
              {
                  if (trim($tmp_quimicos) === trim($cadaselect[1])) { $quimicos_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->quimicos) === trim($cadaselect[1])) { $quimicos_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="quimicos" value="<?php echo $this->form_encode_input($quimicos) . "\">" . $quimicos_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_quimicos();
   $x = 0 ; 
   $quimicos_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->quimicos_1))
          {
              foreach ($this->quimicos_1 as $tmp_quimicos)
              {
                  if (trim($tmp_quimicos) === trim($cadaselect[1])) { $quimicos_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->quimicos) === trim($cadaselect[1])) { $quimicos_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_quimicos\" class=\"css_quimicos_line\" style=\"" .  $sStyleReadLab_quimicos . "\">" . $this->form_format_readonly("quimicos", $this->form_encode_input($quimicos_look)) . "</span><span id=\"id_read_off_quimicos\" class=\"css_read_off_quimicos css_quimicos_line\" style=\"" . $sStyleReadInp_quimicos . "\">";
   echo "<div id=\"idAjaxCheckbox_quimicos\" class=\"css_quimicos_line\" style=\"display: inline-block\">\r\n";
   $y = 0 ; 
   echo "<table cellspacing=0 cellpadding=0 border=0>\r\n";
   echo " <tr>\r\n";
   unset($cadacheck); 
   while (!empty($todo[$x])) 
   {
          $cadacheck = explode("?#?", $todo[$x]) ; 
          if ($y == 1)
          {
              echo " </tr>\r\n";
              echo " <tr>\r\n";
              $y = 0;
          }
          echo "  <td class=\"scFormDataFontOdd  css_quimicos_line\">\r\n";
          $tempOptionId = "id-opt-quimicos-" . $x;
          echo "      <input type=checkbox id=\"" . $tempOptionId . "\" class=\"sc-ui-checkbox-quimicos sc-ui-checkbox-quimicos\" name=\"quimicos[]\" value=\"$cadacheck[1]\"" ; 
          foreach ($this->quimicos_1 as $Dados)
          {
              if ($Dados === $cadacheck[1])
              {
                  echo " checked" ; 
                  break;
              }
          }
          if (strtoupper($cadacheck[2]) == "S") 
          {
              if (empty($this->quimicos)) 
              {
                  echo " checked" ; 
              } 
          } 
          echo "  onClick=\"do_ajax_gs_form_consulta_laboral_mob_event_quimicos_onclick();\" >" ; 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_quimicos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_quimicos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['observaciones_quimicos']))
    {
        $this->nm_new_label['observaciones_quimicos'] = "Observaciones";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $observaciones_quimicos = $this->observaciones_quimicos;
   $sStyleHidden_observaciones_quimicos = '';
   if (isset($this->nmgp_cmp_hidden['observaciones_quimicos']) && $this->nmgp_cmp_hidden['observaciones_quimicos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['observaciones_quimicos']);
       $sStyleHidden_observaciones_quimicos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_observaciones_quimicos = 'display: none;';
   $sStyleReadInp_observaciones_quimicos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['observaciones_quimicos']) && $this->nmgp_cmp_readonly['observaciones_quimicos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['observaciones_quimicos']);
       $sStyleReadLab_observaciones_quimicos = '';
       $sStyleReadInp_observaciones_quimicos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['observaciones_quimicos']) && $this->nmgp_cmp_hidden['observaciones_quimicos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="observaciones_quimicos" value="<?php echo $this->form_encode_input($observaciones_quimicos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_observaciones_quimicos_line" id="hidden_field_data_observaciones_quimicos" style="<?php echo $sStyleHidden_observaciones_quimicos; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_observaciones_quimicos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_observaciones_quimicos_label" style=""><span id="id_label_observaciones_quimicos"><?php echo $this->nm_new_label['observaciones_quimicos']; ?></span></span><br>
<?php
$observaciones_quimicos_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($observaciones_quimicos));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["observaciones_quimicos"]) &&  $this->nmgp_cmp_readonly["observaciones_quimicos"] == "on") { 

 ?>
<input type="hidden" name="observaciones_quimicos" value="<?php echo $this->form_encode_input($observaciones_quimicos) . "\">" . $observaciones_quimicos_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_observaciones_quimicos" class="sc-ui-readonly-observaciones_quimicos css_observaciones_quimicos_line" style="<?php echo $sStyleReadLab_observaciones_quimicos; ?>"><?php echo $this->form_format_readonly("observaciones_quimicos", $this->form_encode_input($observaciones_quimicos_val)); ?></span><span id="id_read_off_observaciones_quimicos" class="css_read_off_observaciones_quimicos<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_observaciones_quimicos; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_observaciones_quimicos_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="observaciones_quimicos" id="id_sc_field_observaciones_quimicos" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $observaciones_quimicos; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_observaciones_quimicos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_observaciones_quimicos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_observaciones_quimicos_dumb = ('' == $sStyleHidden_observaciones_quimicos) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_observaciones_quimicos_dumb" style="<?php echo $sStyleHidden_observaciones_quimicos_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_6"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_6"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_6" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf6\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>ACCIDENTES LABORALES<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['acc_laborales']))
   {
       $this->nm_new_label['acc_laborales'] = "";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $acc_laborales = $this->acc_laborales;
   $sStyleHidden_acc_laborales = '';
   if (isset($this->nmgp_cmp_hidden['acc_laborales']) && $this->nmgp_cmp_hidden['acc_laborales'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['acc_laborales']);
       $sStyleHidden_acc_laborales = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_acc_laborales = 'display: none;';
   $sStyleReadInp_acc_laborales = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['acc_laborales']) && $this->nmgp_cmp_readonly['acc_laborales'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['acc_laborales']);
       $sStyleReadLab_acc_laborales = '';
       $sStyleReadInp_acc_laborales = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['acc_laborales']) && $this->nmgp_cmp_hidden['acc_laborales'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="acc_laborales" value="<?php echo $this->form_encode_input($this->acc_laborales) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->acc_laborales_1 = explode(";", trim($this->acc_laborales));
  } 
  else
  {
      if (empty($this->acc_laborales))
      {
          $this->acc_laborales_1= array(); 
          $this->acc_laborales= "0";
      } 
      else
      {
          $this->acc_laborales_1= $this->acc_laborales; 
          $this->acc_laborales= ""; 
          foreach ($this->acc_laborales_1 as $cada_acc_laborales)
          {
             if (!empty($acc_laborales))
             {
                 $this->acc_laborales.= ";"; 
             } 
             $this->acc_laborales.= $cada_acc_laborales; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_acc_laborales_line" id="hidden_field_data_acc_laborales" style="<?php echo $sStyleHidden_acc_laborales; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_acc_laborales_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_acc_laborales_label" style=""><span id="id_label_acc_laborales"><?php echo $this->nm_new_label['acc_laborales']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["acc_laborales"]) &&  $this->nmgp_cmp_readonly["acc_laborales"] == "on") { 

$acc_laborales_look = "";
 if ($this->acc_laborales == "1") { $acc_laborales_look .= "Niega / No Refiere" ;} 
 if (empty($acc_laborales_look)) { $acc_laborales_look = $this->acc_laborales; }
?>
<input type="hidden" name="acc_laborales" value="<?php echo $this->form_encode_input($acc_laborales) . "\">" . $acc_laborales_look . ""; ?>
<?php } else { ?>

<?php

$acc_laborales_look = "";
 if ($this->acc_laborales == "1") { $acc_laborales_look .= "Niega / No Refiere" ;} 
 if (empty($acc_laborales_look)) { $acc_laborales_look = $this->acc_laborales; }
?>
<span id="id_read_on_acc_laborales" class="css_acc_laborales_line" style="<?php echo $sStyleReadLab_acc_laborales; ?>"><?php echo $this->form_format_readonly("acc_laborales", $this->form_encode_input($acc_laborales_look)); ?></span><span id="id_read_off_acc_laborales" class="css_read_off_acc_laborales css_acc_laborales_line" style="<?php echo $sStyleReadInp_acc_laborales; ?>"><?php echo "<div id=\"idAjaxCheckbox_acc_laborales\" style=\"display: inline-block\" class=\"css_acc_laborales_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_acc_laborales_line"><?php $tempOptionId = "id-opt-acc_laborales" . $sc_seq_vert . "-1"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-acc_laborales sc-ui-checkbox-acc_laborales" name="acc_laborales[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_acc_laborales'][] = '1'; ?>
<?php  if (in_array("1", $this->acc_laborales_1))  { echo " checked" ;} ?><?php  if (empty($this->acc_laborales)) { echo " checked" ;} ?> onClick="do_ajax_gs_form_consulta_laboral_mob_event_acc_laborales_onclick();" ><label for="<?php echo $tempOptionId ?>">Niega / No Refiere</label></TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_acc_laborales_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_acc_laborales_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_acc_laborales_dumb = ('' == $sStyleHidden_acc_laborales) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_acc_laborales_dumb" style="<?php echo $sStyleHidden_acc_laborales_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_7"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_7"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_7" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['habi_fecha']))
    {
        $this->nm_new_label['habi_fecha'] = "Fecha";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $habi_fecha = $this->habi_fecha;
   $sStyleHidden_habi_fecha = '';
   if (isset($this->nmgp_cmp_hidden['habi_fecha']) && $this->nmgp_cmp_hidden['habi_fecha'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['habi_fecha']);
       $sStyleHidden_habi_fecha = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_habi_fecha = 'display: none;';
   $sStyleReadInp_habi_fecha = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['habi_fecha']) && $this->nmgp_cmp_readonly['habi_fecha'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['habi_fecha']);
       $sStyleReadLab_habi_fecha = '';
       $sStyleReadInp_habi_fecha = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['habi_fecha']) && $this->nmgp_cmp_hidden['habi_fecha'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="habi_fecha" value="<?php echo $this->form_encode_input($habi_fecha) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_habi_fecha_line" id="hidden_field_data_habi_fecha" style="<?php echo $sStyleHidden_habi_fecha; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_habi_fecha_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_habi_fecha_label" style=""><span id="id_label_habi_fecha"><?php echo $this->nm_new_label['habi_fecha']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["habi_fecha"]) &&  $this->nmgp_cmp_readonly["habi_fecha"] == "on") { 

 ?>
<input type="hidden" name="habi_fecha" value="<?php echo $this->form_encode_input($habi_fecha) . "\">" . $habi_fecha . ""; ?>
<?php } else { ?>
<span id="id_read_on_habi_fecha" class="sc-ui-readonly-habi_fecha css_habi_fecha_line" style="<?php echo $sStyleReadLab_habi_fecha; ?>"><?php echo $this->form_format_readonly("habi_fecha", $this->form_encode_input($habi_fecha)); ?></span><span id="id_read_off_habi_fecha" class="css_read_off_habi_fecha<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_habi_fecha; ?>"><?php
$tmp_form_data = $this->field_config['habi_fecha']['date_format'];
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

 <input class="sc-js-input scFormObjectOdd css_habi_fecha_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_habi_fecha" type=text name="habi_fecha" value="<?php echo $this->form_encode_input($habi_fecha) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['habi_fecha']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['habi_fecha']['date_format']; ?>', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_habi_fecha_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_habi_fecha_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['acci_parte']))
    {
        $this->nm_new_label['acci_parte'] = "Parte Afectada";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $acci_parte = $this->acci_parte;
   $sStyleHidden_acci_parte = '';
   if (isset($this->nmgp_cmp_hidden['acci_parte']) && $this->nmgp_cmp_hidden['acci_parte'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['acci_parte']);
       $sStyleHidden_acci_parte = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_acci_parte = 'display: none;';
   $sStyleReadInp_acci_parte = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['acci_parte']) && $this->nmgp_cmp_readonly['acci_parte'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['acci_parte']);
       $sStyleReadLab_acci_parte = '';
       $sStyleReadInp_acci_parte = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['acci_parte']) && $this->nmgp_cmp_hidden['acci_parte'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="acci_parte" value="<?php echo $this->form_encode_input($acci_parte) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_acci_parte_line" id="hidden_field_data_acci_parte" style="<?php echo $sStyleHidden_acci_parte; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_acci_parte_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_acci_parte_label" style=""><span id="id_label_acci_parte"><?php echo $this->nm_new_label['acci_parte']; ?></span></span><br>
<?php
$acci_parte_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($acci_parte));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["acci_parte"]) &&  $this->nmgp_cmp_readonly["acci_parte"] == "on") { 

 ?>
<input type="hidden" name="acci_parte" value="<?php echo $this->form_encode_input($acci_parte) . "\">" . $acci_parte_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_acci_parte" class="sc-ui-readonly-acci_parte css_acci_parte_line" style="<?php echo $sStyleReadLab_acci_parte; ?>"><?php echo $this->form_format_readonly("acci_parte", $this->form_encode_input($acci_parte_val)); ?></span><span id="id_read_off_acci_parte" class="css_read_off_acci_parte<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_acci_parte; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_acci_parte_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="acci_parte" id="id_sc_field_acci_parte" rows="1" cols="10"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $acci_parte; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_acci_parte_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_acci_parte_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['habi_empresa']))
    {
        $this->nm_new_label['habi_empresa'] = "Empresa";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $habi_empresa = $this->habi_empresa;
   $sStyleHidden_habi_empresa = '';
   if (isset($this->nmgp_cmp_hidden['habi_empresa']) && $this->nmgp_cmp_hidden['habi_empresa'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['habi_empresa']);
       $sStyleHidden_habi_empresa = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_habi_empresa = 'display: none;';
   $sStyleReadInp_habi_empresa = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['habi_empresa']) && $this->nmgp_cmp_readonly['habi_empresa'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['habi_empresa']);
       $sStyleReadLab_habi_empresa = '';
       $sStyleReadInp_habi_empresa = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['habi_empresa']) && $this->nmgp_cmp_hidden['habi_empresa'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="habi_empresa" value="<?php echo $this->form_encode_input($habi_empresa) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_habi_empresa_line" id="hidden_field_data_habi_empresa" style="<?php echo $sStyleHidden_habi_empresa; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_habi_empresa_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_habi_empresa_label" style=""><span id="id_label_habi_empresa"><?php echo $this->nm_new_label['habi_empresa']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["habi_empresa"]) &&  $this->nmgp_cmp_readonly["habi_empresa"] == "on") { 

 ?>
<input type="hidden" name="habi_empresa" value="<?php echo $this->form_encode_input($habi_empresa) . "\">" . $habi_empresa . ""; ?>
<?php } else { ?>
<span id="id_read_on_habi_empresa" class="sc-ui-readonly-habi_empresa css_habi_empresa_line" style="<?php echo $sStyleReadLab_habi_empresa; ?>"><?php echo $this->form_format_readonly("habi_empresa", $this->form_encode_input($this->habi_empresa)); ?></span><span id="id_read_off_habi_empresa" class="css_read_off_habi_empresa<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_habi_empresa; ?>">
 <input class="sc-js-input scFormObjectOdd css_habi_empresa_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_habi_empresa" type=text name="habi_empresa" value="<?php echo $this->form_encode_input($habi_empresa) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> maxlength=100 alt="{datatype: 'text', maxLength: 100, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_habi_empresa_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_habi_empresa_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['habi_tipo']))
   {
       $this->nm_new_label['habi_tipo'] = "Tipo";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $habi_tipo = $this->habi_tipo;
   $sStyleHidden_habi_tipo = '';
   if (isset($this->nmgp_cmp_hidden['habi_tipo']) && $this->nmgp_cmp_hidden['habi_tipo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['habi_tipo']);
       $sStyleHidden_habi_tipo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_habi_tipo = 'display: none;';
   $sStyleReadInp_habi_tipo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['habi_tipo']) && $this->nmgp_cmp_readonly['habi_tipo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['habi_tipo']);
       $sStyleReadLab_habi_tipo = '';
       $sStyleReadInp_habi_tipo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['habi_tipo']) && $this->nmgp_cmp_hidden['habi_tipo'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="habi_tipo" value="<?php echo $this->form_encode_input($this->habi_tipo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_habi_tipo_line" id="hidden_field_data_habi_tipo" style="<?php echo $sStyleHidden_habi_tipo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_habi_tipo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_habi_tipo_label" style=""><span id="id_label_habi_tipo"><?php echo $this->nm_new_label['habi_tipo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["habi_tipo"]) &&  $this->nmgp_cmp_readonly["habi_tipo"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_habi_tipo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_habi_tipo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_habi_tipo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_habi_tipo'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_habi_tipo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_habi_tipo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_habi_tipo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_habi_tipo'] = array(); 
    }

   $old_value_habi_fecha = $this->habi_fecha;
   $old_value_acci_incap = $this->acci_incap;
   $old_value_enf_fecha = $this->enf_fecha;
   $old_value_enf_descripcion = $this->enf_descripcion;
   $old_value_acti_cantidad = $this->acti_cantidad;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_habi_fecha = $this->habi_fecha;
   $unformatted_value_acci_incap = $this->acci_incap;
   $unformatted_value_enf_fecha = $this->enf_fecha;
   $unformatted_value_enf_descripcion = $this->enf_descripcion;
   $unformatted_value_acti_cantidad = $this->acti_cantidad;

   $fisicos_val_str = "''";
   if (!empty($this->fisicos))
   {
       if (is_array($this->fisicos))
       {
           $Tmp_array = $this->fisicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->fisicos);
       }
       $fisicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $fisicos_val_str)
          {
             $fisicos_val_str .= ", ";
          }
          $fisicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $biologicos_val_str = "''";
   if (!empty($this->biologicos))
   {
       if (is_array($this->biologicos))
       {
           $Tmp_array = $this->biologicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->biologicos);
       }
       $biologicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $biologicos_val_str)
          {
             $biologicos_val_str .= ", ";
          }
          $biologicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $biomecanicos_val_str = "''";
   if (!empty($this->biomecanicos))
   {
       if (is_array($this->biomecanicos))
       {
           $Tmp_array = $this->biomecanicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->biomecanicos);
       }
       $biomecanicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $biomecanicos_val_str)
          {
             $biomecanicos_val_str .= ", ";
          }
          $biomecanicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $quimicos_val_str = "''";
   if (!empty($this->quimicos))
   {
       if (is_array($this->quimicos))
       {
           $Tmp_array = $this->quimicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->quimicos);
       }
       $quimicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $quimicos_val_str)
          {
             $quimicos_val_str .= ", ";
          }
          $quimicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $psicosociales_val_str = "''";
   if (!empty($this->psicosociales))
   {
       if (is_array($this->psicosociales))
       {
           $Tmp_array = $this->psicosociales;
       }
       else
       {
           $Tmp_array = explode(";", $this->psicosociales);
       }
       $psicosociales_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $psicosociales_val_str)
          {
             $psicosociales_val_str .= ", ";
          }
          $psicosociales_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $epp_val_str = "''";
   if (!empty($this->epp))
   {
       if (is_array($this->epp))
       {
           $Tmp_array = $this->epp;
       }
       else
       {
           $Tmp_array = explode(";", $this->epp);
       }
       $epp_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $epp_val_str)
          {
             $epp_val_str .= ", ";
          }
          $epp_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $enf_laborales_val_str = "";
   if (!empty($this->enf_laborales))
   {
       if (is_array($this->enf_laborales))
       {
           $Tmp_array = $this->enf_laborales;
       }
       else
       {
           $Tmp_array = explode(";", $this->enf_laborales);
       }
       $enf_laborales_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $enf_laborales_val_str)
          {
             $enf_laborales_val_str .= ", ";
          }
          $enf_laborales_val_str .= $Tmp_val_cmp;
       }
   }
   $acc_laborales_val_str = "";
   if (!empty($this->acc_laborales))
   {
       if (is_array($this->acc_laborales))
       {
           $Tmp_array = $this->acc_laborales;
       }
       else
       {
           $Tmp_array = explode(";", $this->acc_laborales);
       }
       $acc_laborales_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $acc_laborales_val_str)
          {
             $acc_laborales_val_str .= ", ";
          }
          $acc_laborales_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id_tipoaccidente, tipo_accidente  FROM gs_list_accidentes  ORDER BY id_tipoaccidente";

   $this->habi_fecha = $old_value_habi_fecha;
   $this->acci_incap = $old_value_acci_incap;
   $this->enf_fecha = $old_value_enf_fecha;
   $this->enf_descripcion = $old_value_enf_descripcion;
   $this->acti_cantidad = $old_value_acti_cantidad;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_habi_tipo'][] = $rs->fields[0];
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
   $habi_tipo_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->habi_tipo_1))
          {
              foreach ($this->habi_tipo_1 as $tmp_habi_tipo)
              {
                  if (trim($tmp_habi_tipo) === trim($cadaselect[1])) { $habi_tipo_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->habi_tipo) === trim($cadaselect[1])) { $habi_tipo_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="habi_tipo" value="<?php echo $this->form_encode_input($habi_tipo) . "\">" . $habi_tipo_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_habi_tipo();
   $x = 0 ; 
   $habi_tipo_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->habi_tipo_1))
          {
              foreach ($this->habi_tipo_1 as $tmp_habi_tipo)
              {
                  if (trim($tmp_habi_tipo) === trim($cadaselect[1])) { $habi_tipo_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->habi_tipo) === trim($cadaselect[1])) { $habi_tipo_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($habi_tipo_look))
          {
              $habi_tipo_look = $this->habi_tipo;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_habi_tipo\" class=\"css_habi_tipo_line\" style=\"" .  $sStyleReadLab_habi_tipo . "\">" . $this->form_format_readonly("habi_tipo", $this->form_encode_input($habi_tipo_look)) . "</span><span id=\"id_read_off_habi_tipo\" class=\"css_read_off_habi_tipo" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_habi_tipo . "\">";
   echo " <span id=\"idAjaxSelect_habi_tipo\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_habi_tipo_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_habi_tipo\" name=\"habi_tipo\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_habi_tipo'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->habi_tipo) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->habi_tipo)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_habi_tipo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_habi_tipo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['habi_secuelas']))
    {
        $this->nm_new_label['habi_secuelas'] = "Secuelas";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $habi_secuelas = $this->habi_secuelas;
   $sStyleHidden_habi_secuelas = '';
   if (isset($this->nmgp_cmp_hidden['habi_secuelas']) && $this->nmgp_cmp_hidden['habi_secuelas'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['habi_secuelas']);
       $sStyleHidden_habi_secuelas = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_habi_secuelas = 'display: none;';
   $sStyleReadInp_habi_secuelas = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['habi_secuelas']) && $this->nmgp_cmp_readonly['habi_secuelas'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['habi_secuelas']);
       $sStyleReadLab_habi_secuelas = '';
       $sStyleReadInp_habi_secuelas = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['habi_secuelas']) && $this->nmgp_cmp_hidden['habi_secuelas'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="habi_secuelas" value="<?php echo $this->form_encode_input($habi_secuelas) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_habi_secuelas_line" id="hidden_field_data_habi_secuelas" style="<?php echo $sStyleHidden_habi_secuelas; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_habi_secuelas_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_habi_secuelas_label" style=""><span id="id_label_habi_secuelas"><?php echo $this->nm_new_label['habi_secuelas']; ?></span></span><br>
<?php
$habi_secuelas_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($habi_secuelas));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["habi_secuelas"]) &&  $this->nmgp_cmp_readonly["habi_secuelas"] == "on") { 

 ?>
<input type="hidden" name="habi_secuelas" value="<?php echo $this->form_encode_input($habi_secuelas) . "\">" . $habi_secuelas_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_habi_secuelas" class="sc-ui-readonly-habi_secuelas css_habi_secuelas_line" style="<?php echo $sStyleReadLab_habi_secuelas; ?>"><?php echo $this->form_format_readonly("habi_secuelas", $this->form_encode_input($habi_secuelas_val)); ?></span><span id="id_read_off_habi_secuelas" class="css_read_off_habi_secuelas<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_habi_secuelas; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_habi_secuelas_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="habi_secuelas" id="id_sc_field_habi_secuelas" rows="1" cols="10"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $habi_secuelas; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_habi_secuelas_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_habi_secuelas_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['acci_incap']))
    {
        $this->nm_new_label['acci_incap'] = "Dias Incapacidad";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $acci_incap = $this->acci_incap;
   $sStyleHidden_acci_incap = '';
   if (isset($this->nmgp_cmp_hidden['acci_incap']) && $this->nmgp_cmp_hidden['acci_incap'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['acci_incap']);
       $sStyleHidden_acci_incap = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_acci_incap = 'display: none;';
   $sStyleReadInp_acci_incap = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['acci_incap']) && $this->nmgp_cmp_readonly['acci_incap'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['acci_incap']);
       $sStyleReadLab_acci_incap = '';
       $sStyleReadInp_acci_incap = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['acci_incap']) && $this->nmgp_cmp_hidden['acci_incap'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="acci_incap" value="<?php echo $this->form_encode_input($acci_incap) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_acci_incap_line" id="hidden_field_data_acci_incap" style="<?php echo $sStyleHidden_acci_incap; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_acci_incap_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_acci_incap_label" style=""><span id="id_label_acci_incap"><?php echo $this->nm_new_label['acci_incap']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["acci_incap"]) &&  $this->nmgp_cmp_readonly["acci_incap"] == "on") { 

 ?>
<input type="hidden" name="acci_incap" value="<?php echo $this->form_encode_input($acci_incap) . "\">" . $acci_incap . ""; ?>
<?php } else { ?>
<span id="id_read_on_acci_incap" class="sc-ui-readonly-acci_incap css_acci_incap_line" style="<?php echo $sStyleReadLab_acci_incap; ?>"><?php echo $this->form_format_readonly("acci_incap", $this->form_encode_input($this->acci_incap)); ?></span><span id="id_read_off_acci_incap" class="css_read_off_acci_incap<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_acci_incap; ?>">
 <input class="sc-js-input scFormObjectOdd css_acci_incap_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_acci_incap" type=text name="acci_incap" value="<?php echo $this->form_encode_input($acci_incap) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'integer', maxLength: 20, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['acci_incap']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['acci_incap']['symbol_fmt']; ?>, allowNegative: true, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['acci_incap']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_acci_incap_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_acci_incap_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['habi_reportado']))
    {
        $this->nm_new_label['habi_reportado'] = "Reportado ARL";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $habi_reportado = $this->habi_reportado;
   $sStyleHidden_habi_reportado = '';
   if (isset($this->nmgp_cmp_hidden['habi_reportado']) && $this->nmgp_cmp_hidden['habi_reportado'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['habi_reportado']);
       $sStyleHidden_habi_reportado = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_habi_reportado = 'display: none;';
   $sStyleReadInp_habi_reportado = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['habi_reportado']) && $this->nmgp_cmp_readonly['habi_reportado'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['habi_reportado']);
       $sStyleReadLab_habi_reportado = '';
       $sStyleReadInp_habi_reportado = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['habi_reportado']) && $this->nmgp_cmp_hidden['habi_reportado'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="habi_reportado" value="<?php echo $this->form_encode_input($habi_reportado) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_habi_reportado_line" id="hidden_field_data_habi_reportado" style="<?php echo $sStyleHidden_habi_reportado; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_habi_reportado_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_habi_reportado_label" style=""><span id="id_label_habi_reportado"><?php echo $this->nm_new_label['habi_reportado']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["habi_reportado"]) &&  $this->nmgp_cmp_readonly["habi_reportado"] == "on") { 

 if ("1" == $this->habi_reportado) { $habi_reportado_look = "Si";} 
 if ("2" == $this->habi_reportado) { $habi_reportado_look = "No";} 
?>
<input type="hidden" name="habi_reportado" value="<?php echo $this->form_encode_input($habi_reportado) . "\">" . $habi_reportado_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->habi_reportado) { $habi_reportado_look = "Si";} 
 if ("2" == $this->habi_reportado) { $habi_reportado_look = "No";} 
?>
<span id="id_read_on_habi_reportado"  class="css_habi_reportado_line" style="<?php echo $sStyleReadLab_habi_reportado; ?>"><?php echo $this->form_format_readonly("habi_reportado", $this->form_encode_input($habi_reportado_look)); ?></span><span id="id_read_off_habi_reportado" class="css_read_off_habi_reportado css_habi_reportado_line" style="<?php echo $sStyleReadInp_habi_reportado; ?>"><div id="idAjaxRadio_habi_reportado" style="display: inline-block"  class="css_habi_reportado_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_habi_reportado_line"><?php $tempOptionId = "id-opt-habi_reportado" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-habi_reportado sc-ui-radio-habi_reportado" type=radio name="habi_reportado" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_habi_reportado'][] = '1'; ?>
<?php  if ("1" == $this->habi_reportado)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Si</label></TD>
  <TD class="scFormDataFontOdd css_habi_reportado_line"><?php $tempOptionId = "id-opt-habi_reportado" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-habi_reportado sc-ui-radio-habi_reportado" type=radio name="habi_reportado" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_habi_reportado'][] = '2'; ?>
<?php  if ("2" == $this->habi_reportado)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">No</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_habi_reportado_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_habi_reportado_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['acci_atencion']))
    {
        $this->nm_new_label['acci_atencion'] = "Antención recibida";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $acci_atencion = $this->acci_atencion;
   $sStyleHidden_acci_atencion = '';
   if (isset($this->nmgp_cmp_hidden['acci_atencion']) && $this->nmgp_cmp_hidden['acci_atencion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['acci_atencion']);
       $sStyleHidden_acci_atencion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_acci_atencion = 'display: none;';
   $sStyleReadInp_acci_atencion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['acci_atencion']) && $this->nmgp_cmp_readonly['acci_atencion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['acci_atencion']);
       $sStyleReadLab_acci_atencion = '';
       $sStyleReadInp_acci_atencion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['acci_atencion']) && $this->nmgp_cmp_hidden['acci_atencion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="acci_atencion" value="<?php echo $this->form_encode_input($acci_atencion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_acci_atencion_line" id="hidden_field_data_acci_atencion" style="<?php echo $sStyleHidden_acci_atencion; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_acci_atencion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_acci_atencion_label" style=""><span id="id_label_acci_atencion"><?php echo $this->nm_new_label['acci_atencion']; ?></span></span><br>
<?php
$acci_atencion_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($acci_atencion));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["acci_atencion"]) &&  $this->nmgp_cmp_readonly["acci_atencion"] == "on") { 

 ?>
<input type="hidden" name="acci_atencion" value="<?php echo $this->form_encode_input($acci_atencion) . "\">" . $acci_atencion_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_acci_atencion" class="sc-ui-readonly-acci_atencion css_acci_atencion_line" style="<?php echo $sStyleReadLab_acci_atencion; ?>"><?php echo $this->form_format_readonly("acci_atencion", $this->form_encode_input($acci_atencion_val)); ?></span><span id="id_read_off_acci_atencion" class="css_read_off_acci_atencion<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_acci_atencion; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_acci_atencion_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="acci_atencion" id="id_sc_field_acci_atencion" rows="1" cols="10"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $acci_atencion; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_acci_atencion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_acci_atencion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_acci_atencion_dumb = ('' == $sStyleHidden_acci_atencion) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_acci_atencion_dumb" style="<?php echo $sStyleHidden_acci_atencion_dumb; ?>"></TD>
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
    if (!isset($this->nm_new_label['boton_accidentes']))
    {
        $this->nm_new_label['boton_accidentes'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $boton_accidentes = $this->boton_accidentes;
   $sStyleHidden_boton_accidentes = '';
   if (isset($this->nmgp_cmp_hidden['boton_accidentes']) && $this->nmgp_cmp_hidden['boton_accidentes'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['boton_accidentes']);
       $sStyleHidden_boton_accidentes = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_boton_accidentes = 'display: none;';
   $sStyleReadInp_boton_accidentes = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['boton_accidentes']) && $this->nmgp_cmp_readonly['boton_accidentes'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['boton_accidentes']);
       $sStyleReadLab_boton_accidentes = '';
       $sStyleReadInp_boton_accidentes = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['boton_accidentes']) && $this->nmgp_cmp_hidden['boton_accidentes'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="boton_accidentes" value="<?php echo $this->form_encode_input($boton_accidentes) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_boton_accidentes_line" id="hidden_field_data_boton_accidentes" style="<?php echo $sStyleHidden_boton_accidentes; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_boton_accidentes_line" style="vertical-align: top;padding: 0px"><span id="id_ajax_label_boton_accidentes"><?php echo $boton_accidentes?></span>
<input type="hidden" name="boton_accidentes" value="<?php echo $this->form_encode_input($boton_accidentes); ?>">
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_boton_accidentes_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_boton_accidentes_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_boton_accidentes_dumb = ('' == $sStyleHidden_boton_accidentes) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_boton_accidentes_dumb" style="<?php echo $sStyleHidden_boton_accidentes_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_9"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_9"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_9" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['detalle_accidentes']))
    {
        $this->nm_new_label['detalle_accidentes'] = "detalle_accidentes";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $detalle_accidentes = $this->detalle_accidentes;
   $sStyleHidden_detalle_accidentes = '';
   if (isset($this->nmgp_cmp_hidden['detalle_accidentes']) && $this->nmgp_cmp_hidden['detalle_accidentes'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['detalle_accidentes']);
       $sStyleHidden_detalle_accidentes = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_detalle_accidentes = 'display: none;';
   $sStyleReadInp_detalle_accidentes = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['detalle_accidentes']) && $this->nmgp_cmp_readonly['detalle_accidentes'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['detalle_accidentes']);
       $sStyleReadLab_detalle_accidentes = '';
       $sStyleReadInp_detalle_accidentes = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['detalle_accidentes']) && $this->nmgp_cmp_hidden['detalle_accidentes'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="detalle_accidentes" value="<?php echo $this->form_encode_input($detalle_accidentes) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_detalle_accidentes_line" id="hidden_field_data_detalle_accidentes" style="<?php echo $sStyleHidden_detalle_accidentes; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_detalle_accidentes_line" style="vertical-align: top;padding: 0px">
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_detalle_accidentes'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_detalle_accidentes'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_accidentes_mob_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_detalle_accidentes'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_accidentes_mob_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_accidentes_mob_script_case_init'] ]['gs_form_laboral_accidentes_mob']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_accidentes_mob_script_case_init'] ]['gs_form_laboral_accidentes_mob']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_accidentes_mob_script_case_init'] ]['gs_form_laboral_accidentes_mob']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_accidentes_mob_script_case_init'] ]['gs_form_laboral_accidentes_mob']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_accidentes_mob_script_case_init'] ]['gs_form_laboral_accidentes_mob']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_accidentes_mob_script_case_init'] ]['gs_form_laboral_accidentes_mob']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_accidentes_mob_script_case_init'] ]['gs_form_laboral_accidentes_mob']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_accidentes_mob_script_case_init'] ]['gs_form_laboral_accidentes_mob']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_accidentes_mob_script_case_init'] ]['gs_form_laboral_accidentes_mob']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_accidentes_mob_script_case_init'] ]['gs_form_laboral_accidentes_mob']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_accidentes_mob_script_case_init'] ]['gs_form_laboral_accidentes_mob']['embutida_liga_qtd_reg'] = '10';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_accidentes_mob_script_case_init'] ]['gs_form_laboral_accidentes_mob']['embutida_liga_tp_pag'] = 'parcial';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_accidentes_mob_script_case_init'] ]['gs_form_laboral_accidentes_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_accidentes_mob_script_case_init'] ]['gs_form_laboral_accidentes_mob']['foreign_key']['consulta'] = $this->nmgp_dados_form['consulta'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_accidentes_mob_script_case_init'] ]['gs_form_laboral_accidentes_mob']['foreign_key']['control'] = $this->nmgp_dados_form['control'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_accidentes_mob_script_case_init'] ]['gs_form_laboral_accidentes_mob']['where_filter'] = "consulta = " . $this->nmgp_dados_form['consulta'] . " AND control = " . $this->nmgp_dados_form['control'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_accidentes_mob_script_case_init'] ]['gs_form_laboral_accidentes_mob']['where_detal']  = "consulta = " . $this->nmgp_dados_form['consulta'] . " AND control = " . $this->nmgp_dados_form['control'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_accidentes_mob_script_case_init'] ]['gs_form_consulta_laboral_mob']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_accidentes_mob_script_case_init'] ]['gs_form_laboral_accidentes_mob']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'gs_form_consulta_laboral_mob_empty.htm' : $this->Ini->link_gs_form_laboral_accidentes_mob_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y';
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_accidentes_mob_script_case_init'] ]['gs_form_laboral_accidentes_mob'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_accidentes_mob_script_case_init'] ]['gs_form_laboral_accidentes'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_detalle_accidentes']) && 'nmsc_iframe_liga_gs_form_laboral_accidentes_mob' != $this->Ini->sc_lig_target['C_@scinf_detalle_accidentes'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_detalle_accidentes'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_accidentes_mob_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_detalle_accidentes'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_gs_form_laboral_accidentes_mob"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="100" width="100%" name="nmsc_iframe_liga_gs_form_laboral_accidentes_mob"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_detalle_accidentes_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_detalle_accidentes_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_detalle_accidentes_dumb = ('' == $sStyleHidden_detalle_accidentes) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_detalle_accidentes_dumb" style="<?php echo $sStyleHidden_detalle_accidentes_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_10"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_10"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_10" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf10\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>ENFERMEDADES LABORALES<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['enf_laborales']))
   {
       $this->nm_new_label['enf_laborales'] = "";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $enf_laborales = $this->enf_laborales;
   $sStyleHidden_enf_laborales = '';
   if (isset($this->nmgp_cmp_hidden['enf_laborales']) && $this->nmgp_cmp_hidden['enf_laborales'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['enf_laborales']);
       $sStyleHidden_enf_laborales = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_enf_laborales = 'display: none;';
   $sStyleReadInp_enf_laborales = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['enf_laborales']) && $this->nmgp_cmp_readonly['enf_laborales'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['enf_laborales']);
       $sStyleReadLab_enf_laborales = '';
       $sStyleReadInp_enf_laborales = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['enf_laborales']) && $this->nmgp_cmp_hidden['enf_laborales'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="enf_laborales" value="<?php echo $this->form_encode_input($this->enf_laborales) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->enf_laborales_1 = explode(";", trim($this->enf_laborales));
  } 
  else
  {
      if (empty($this->enf_laborales))
      {
          $this->enf_laborales_1= array(); 
          $this->enf_laborales= "0";
      } 
      else
      {
          $this->enf_laborales_1= $this->enf_laborales; 
          $this->enf_laborales= ""; 
          foreach ($this->enf_laborales_1 as $cada_enf_laborales)
          {
             if (!empty($enf_laborales))
             {
                 $this->enf_laborales.= ";"; 
             } 
             $this->enf_laborales.= $cada_enf_laborales; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_enf_laborales_line" id="hidden_field_data_enf_laborales" style="<?php echo $sStyleHidden_enf_laborales; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_enf_laborales_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_enf_laborales_label" style=""><span id="id_label_enf_laborales"><?php echo $this->nm_new_label['enf_laborales']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["enf_laborales"]) &&  $this->nmgp_cmp_readonly["enf_laborales"] == "on") { 

$enf_laborales_look = "";
 if ($this->enf_laborales == "1") { $enf_laborales_look .= "Niega / No Refiere" ;} 
 if (empty($enf_laborales_look)) { $enf_laborales_look = $this->enf_laborales; }
?>
<input type="hidden" name="enf_laborales" value="<?php echo $this->form_encode_input($enf_laborales) . "\">" . $enf_laborales_look . ""; ?>
<?php } else { ?>

<?php

$enf_laborales_look = "";
 if ($this->enf_laborales == "1") { $enf_laborales_look .= "Niega / No Refiere" ;} 
 if (empty($enf_laborales_look)) { $enf_laborales_look = $this->enf_laborales; }
?>
<span id="id_read_on_enf_laborales" class="css_enf_laborales_line" style="<?php echo $sStyleReadLab_enf_laborales; ?>"><?php echo $this->form_format_readonly("enf_laborales", $this->form_encode_input($enf_laborales_look)); ?></span><span id="id_read_off_enf_laborales" class="css_read_off_enf_laborales css_enf_laborales_line" style="<?php echo $sStyleReadInp_enf_laborales; ?>"><?php echo "<div id=\"idAjaxCheckbox_enf_laborales\" style=\"display: inline-block\" class=\"css_enf_laborales_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_enf_laborales_line"><?php $tempOptionId = "id-opt-enf_laborales" . $sc_seq_vert . "-1"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-enf_laborales sc-ui-checkbox-enf_laborales" name="enf_laborales[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_enf_laborales'][] = '1'; ?>
<?php  if (in_array("1", $this->enf_laborales_1))  { echo " checked" ;} ?><?php  if (empty($this->enf_laborales)) { echo " checked" ;} ?> onClick="do_ajax_gs_form_consulta_laboral_mob_event_enf_laborales_onclick();" ><label for="<?php echo $tempOptionId ?>">Niega / No Refiere</label></TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_enf_laborales_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_enf_laborales_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_enf_laborales_dumb = ('' == $sStyleHidden_enf_laborales) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_enf_laborales_dumb" style="<?php echo $sStyleHidden_enf_laborales_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_11"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_11"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_11" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['enf_fecha']))
    {
        $this->nm_new_label['enf_fecha'] = "Fecha Enfermedad";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $enf_fecha = $this->enf_fecha;
   $sStyleHidden_enf_fecha = '';
   if (isset($this->nmgp_cmp_hidden['enf_fecha']) && $this->nmgp_cmp_hidden['enf_fecha'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['enf_fecha']);
       $sStyleHidden_enf_fecha = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_enf_fecha = 'display: none;';
   $sStyleReadInp_enf_fecha = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['enf_fecha']) && $this->nmgp_cmp_readonly['enf_fecha'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['enf_fecha']);
       $sStyleReadLab_enf_fecha = '';
       $sStyleReadInp_enf_fecha = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['enf_fecha']) && $this->nmgp_cmp_hidden['enf_fecha'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="enf_fecha" value="<?php echo $this->form_encode_input($enf_fecha) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_enf_fecha_line" id="hidden_field_data_enf_fecha" style="<?php echo $sStyleHidden_enf_fecha; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_enf_fecha_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_enf_fecha_label" style=""><span id="id_label_enf_fecha"><?php echo $this->nm_new_label['enf_fecha']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["enf_fecha"]) &&  $this->nmgp_cmp_readonly["enf_fecha"] == "on") { 

 ?>
<input type="hidden" name="enf_fecha" value="<?php echo $this->form_encode_input($enf_fecha) . "\">" . $enf_fecha . ""; ?>
<?php } else { ?>
<span id="id_read_on_enf_fecha" class="sc-ui-readonly-enf_fecha css_enf_fecha_line" style="<?php echo $sStyleReadLab_enf_fecha; ?>"><?php echo $this->form_format_readonly("enf_fecha", $this->form_encode_input($enf_fecha)); ?></span><span id="id_read_off_enf_fecha" class="css_read_off_enf_fecha<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_enf_fecha; ?>"><?php
$tmp_form_data = $this->field_config['enf_fecha']['date_format'];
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

 <input class="sc-js-input scFormObjectOdd css_enf_fecha_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_enf_fecha" type=text name="enf_fecha" value="<?php echo $this->form_encode_input($enf_fecha) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['enf_fecha']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['enf_fecha']['date_format']; ?>', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_enf_fecha_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_enf_fecha_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['enf_cod']))
    {
        $this->nm_new_label['enf_cod'] = "CIE10";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $enf_cod = $this->enf_cod;
   $sStyleHidden_enf_cod = '';
   if (isset($this->nmgp_cmp_hidden['enf_cod']) && $this->nmgp_cmp_hidden['enf_cod'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['enf_cod']);
       $sStyleHidden_enf_cod = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_enf_cod = 'display: none;';
   $sStyleReadInp_enf_cod = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['enf_cod']) && $this->nmgp_cmp_readonly['enf_cod'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['enf_cod']);
       $sStyleReadLab_enf_cod = '';
       $sStyleReadInp_enf_cod = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['enf_cod']) && $this->nmgp_cmp_hidden['enf_cod'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="enf_cod" value="<?php echo $this->form_encode_input($enf_cod) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_enf_cod_line" id="hidden_field_data_enf_cod" style="<?php echo $sStyleHidden_enf_cod; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_enf_cod_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_enf_cod_label" style=""><span id="id_label_enf_cod"><?php echo $this->nm_new_label['enf_cod']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["enf_cod"]) &&  $this->nmgp_cmp_readonly["enf_cod"] == "on") { 

 ?>
<input type="hidden" name="enf_cod" value="<?php echo $this->form_encode_input($enf_cod) . "\">" . $enf_cod . ""; ?>
<?php } else { ?>
<span id="id_read_on_enf_cod" class="sc-ui-readonly-enf_cod css_enf_cod_line" style="<?php echo $sStyleReadLab_enf_cod; ?>"><?php echo $this->form_format_readonly("enf_cod", $this->form_encode_input($this->enf_cod)); ?></span><span id="id_read_off_enf_cod" class="css_read_off_enf_cod<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_enf_cod; ?>">
 <input class="sc-js-input scFormObjectOdd css_enf_cod_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_enf_cod" type=text name="enf_cod" value="<?php echo $this->form_encode_input($enf_cod) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php
   $Sc_iframe_master = ($this->Embutida_call) ? 'nmgp_iframe_ret*scinnmsc_iframe_liga_gs_form_consulta_laboral_mob*scout' : '';
   if (isset($this->Ini->sc_lig_md5["gs_grid_cie10"]) && $this->Ini->sc_lig_md5["gs_grid_cie10"] == "S") {
       $Parms_Lig  = "nmgp_url_saida*scin*scoutnmgp_parms_ret*scinF1,enf_cod,cod4*scoutnm_evt_ret_busca*scinsc_gs_form_consulta_laboral_enf_cod_onchange(this)*scout" . $Sc_iframe_master;
       $Md5_Lig    = "@SC_par@" . $this->form_encode_input($this->Ini->sc_page) . "@SC_par@gs_form_consulta_laboral_mob@SC_par@" . md5($Parms_Lig);
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lig_Md5'][md5($Parms_Lig)] = $Parms_Lig;
   } else {
       $Md5_Lig  = "nmgp_url_saida*scin*scoutnmgp_parms_ret*scinF1,enf_cod,cod4*scoutnm_evt_ret_busca*scinsc_gs_form_consulta_laboral_enf_cod_onchange(this)*scout" . $Sc_iframe_master;
   }
?>

<?php if (!$this->Ini->Export_img_zip) { ?><?php echo nmButtonOutput($this->arr_buttons, "bform_captura", "nm_submit_cap('" . $this->Ini->link_gs_grid_cie10_cons_psq. "', '" . $Md5_Lig . "')", "nm_submit_cap('" . $this->Ini->link_gs_grid_cie10_cons_psq. "', '" . $Md5_Lig . "')", "cap_enf_cod", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php } ?>
<?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_enf_cod_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_enf_cod_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['enf_descripcion']))
    {
        $this->nm_new_label['enf_descripcion'] = "Diagnóstico";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $enf_descripcion = $this->enf_descripcion;
   $sStyleHidden_enf_descripcion = '';
   if (isset($this->nmgp_cmp_hidden['enf_descripcion']) && $this->nmgp_cmp_hidden['enf_descripcion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['enf_descripcion']);
       $sStyleHidden_enf_descripcion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_enf_descripcion = 'display: none;';
   $sStyleReadInp_enf_descripcion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['enf_descripcion']) && $this->nmgp_cmp_readonly['enf_descripcion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['enf_descripcion']);
       $sStyleReadLab_enf_descripcion = '';
       $sStyleReadInp_enf_descripcion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['enf_descripcion']) && $this->nmgp_cmp_hidden['enf_descripcion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="enf_descripcion" value="<?php echo $this->form_encode_input($enf_descripcion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_enf_descripcion_line" id="hidden_field_data_enf_descripcion" style="<?php echo $sStyleHidden_enf_descripcion; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_enf_descripcion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_enf_descripcion_label" style=""><span id="id_label_enf_descripcion"><?php echo $this->nm_new_label['enf_descripcion']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["enf_descripcion"]) &&  $this->nmgp_cmp_readonly["enf_descripcion"] == "on") { 

 ?>
<input type="hidden" name="enf_descripcion" value="<?php echo $this->form_encode_input($enf_descripcion) . "\">" . $enf_descripcion . ""; ?>
<?php } else { ?>

<?php
$aRecData['enf_descripcion'] = $this->enf_descripcion;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_enf_descripcion']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_enf_descripcion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_enf_descripcion']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_enf_descripcion'] = array(); 
    }

   $old_value_habi_fecha = $this->habi_fecha;
   $old_value_acci_incap = $this->acci_incap;
   $old_value_enf_fecha = $this->enf_fecha;
   $old_value_enf_descripcion = $this->enf_descripcion;
   $old_value_acti_cantidad = $this->acti_cantidad;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("enf_descripcion");

   $unformatted_value_habi_fecha = $this->habi_fecha;
   $unformatted_value_acci_incap = $this->acci_incap;
   $unformatted_value_enf_fecha = $this->enf_fecha;
   $unformatted_value_enf_descripcion = $this->enf_descripcion;
   $unformatted_value_acti_cantidad = $this->acti_cantidad;

   $fisicos_val_str = "''";
   if (!empty($this->fisicos))
   {
       if (is_array($this->fisicos))
       {
           $Tmp_array = $this->fisicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->fisicos);
       }
       $fisicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $fisicos_val_str)
          {
             $fisicos_val_str .= ", ";
          }
          $fisicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $biologicos_val_str = "''";
   if (!empty($this->biologicos))
   {
       if (is_array($this->biologicos))
       {
           $Tmp_array = $this->biologicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->biologicos);
       }
       $biologicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $biologicos_val_str)
          {
             $biologicos_val_str .= ", ";
          }
          $biologicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $biomecanicos_val_str = "''";
   if (!empty($this->biomecanicos))
   {
       if (is_array($this->biomecanicos))
       {
           $Tmp_array = $this->biomecanicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->biomecanicos);
       }
       $biomecanicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $biomecanicos_val_str)
          {
             $biomecanicos_val_str .= ", ";
          }
          $biomecanicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $quimicos_val_str = "''";
   if (!empty($this->quimicos))
   {
       if (is_array($this->quimicos))
       {
           $Tmp_array = $this->quimicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->quimicos);
       }
       $quimicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $quimicos_val_str)
          {
             $quimicos_val_str .= ", ";
          }
          $quimicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $psicosociales_val_str = "''";
   if (!empty($this->psicosociales))
   {
       if (is_array($this->psicosociales))
       {
           $Tmp_array = $this->psicosociales;
       }
       else
       {
           $Tmp_array = explode(";", $this->psicosociales);
       }
       $psicosociales_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $psicosociales_val_str)
          {
             $psicosociales_val_str .= ", ";
          }
          $psicosociales_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $epp_val_str = "''";
   if (!empty($this->epp))
   {
       if (is_array($this->epp))
       {
           $Tmp_array = $this->epp;
       }
       else
       {
           $Tmp_array = explode(";", $this->epp);
       }
       $epp_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $epp_val_str)
          {
             $epp_val_str .= ", ";
          }
          $epp_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $enf_laborales_val_str = "";
   if (!empty($this->enf_laborales))
   {
       if (is_array($this->enf_laborales))
       {
           $Tmp_array = $this->enf_laborales;
       }
       else
       {
           $Tmp_array = explode(";", $this->enf_laborales);
       }
       $enf_laborales_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $enf_laborales_val_str)
          {
             $enf_laborales_val_str .= ", ";
          }
          $enf_laborales_val_str .= $Tmp_val_cmp;
       }
   }
   $acc_laborales_val_str = "";
   if (!empty($this->acc_laborales))
   {
       if (is_array($this->acc_laborales))
       {
           $Tmp_array = $this->acc_laborales;
       }
       else
       {
           $Tmp_array = explode(";", $this->acc_laborales);
       }
       $acc_laborales_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $acc_laborales_val_str)
          {
             $acc_laborales_val_str .= ", ";
          }
          $acc_laborales_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id_cie10, desc4 FROM gs_list_cie10 WHERE id_cie10 = " . substr($this->Db->qstr($this->enf_descripcion), 1, -1) . " ORDER BY desc4";

   $this->habi_fecha = $old_value_habi_fecha;
   $this->acci_incap = $old_value_acci_incap;
   $this->enf_fecha = $old_value_enf_fecha;
   $this->enf_descripcion = $old_value_enf_descripcion;
   $this->acti_cantidad = $old_value_acti_cantidad;

   if ('' != $this->enf_descripcion)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_enf_descripcion'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_enf_descripcion])) ? $aLookup[0][$unformatted_value_enf_descripcion] : $this->enf_descripcion;
$enf_descripcion_look = (isset($aLookup[0][$unformatted_value_enf_descripcion])) ? $aLookup[0][$unformatted_value_enf_descripcion] : $this->enf_descripcion;
?>
<span id="id_read_on_enf_descripcion" class="sc-ui-readonly-enf_descripcion css_enf_descripcion_line" style="<?php echo $sStyleReadLab_enf_descripcion; ?>"><?php echo $this->form_format_readonly("enf_descripcion", str_replace("<", "&lt;", $enf_descripcion_look)); ?></span><span id="id_read_off_enf_descripcion" class="css_read_off_enf_descripcion<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_enf_descripcion; ?>">
 <input class="sc-js-input scFormObjectOdd css_enf_descripcion_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_enf_descripcion" type=text name="enf_descripcion" value="<?php echo $this->form_encode_input($enf_descripcion) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 20, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['enf_descripcion']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['enf_descripcion']['symbol_fmt']; ?>, allowNegative: true, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['enf_descripcion']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['enf_descripcion'] = $this->enf_descripcion;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_enf_descripcion']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_enf_descripcion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_enf_descripcion']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_enf_descripcion'] = array(); 
    }

   $old_value_habi_fecha = $this->habi_fecha;
   $old_value_acci_incap = $this->acci_incap;
   $old_value_enf_fecha = $this->enf_fecha;
   $old_value_enf_descripcion = $this->enf_descripcion;
   $old_value_acti_cantidad = $this->acti_cantidad;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("enf_descripcion");

   $unformatted_value_habi_fecha = $this->habi_fecha;
   $unformatted_value_acci_incap = $this->acci_incap;
   $unformatted_value_enf_fecha = $this->enf_fecha;
   $unformatted_value_enf_descripcion = $this->enf_descripcion;
   $unformatted_value_acti_cantidad = $this->acti_cantidad;

   $fisicos_val_str = "''";
   if (!empty($this->fisicos))
   {
       if (is_array($this->fisicos))
       {
           $Tmp_array = $this->fisicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->fisicos);
       }
       $fisicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $fisicos_val_str)
          {
             $fisicos_val_str .= ", ";
          }
          $fisicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $biologicos_val_str = "''";
   if (!empty($this->biologicos))
   {
       if (is_array($this->biologicos))
       {
           $Tmp_array = $this->biologicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->biologicos);
       }
       $biologicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $biologicos_val_str)
          {
             $biologicos_val_str .= ", ";
          }
          $biologicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $biomecanicos_val_str = "''";
   if (!empty($this->biomecanicos))
   {
       if (is_array($this->biomecanicos))
       {
           $Tmp_array = $this->biomecanicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->biomecanicos);
       }
       $biomecanicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $biomecanicos_val_str)
          {
             $biomecanicos_val_str .= ", ";
          }
          $biomecanicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $quimicos_val_str = "''";
   if (!empty($this->quimicos))
   {
       if (is_array($this->quimicos))
       {
           $Tmp_array = $this->quimicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->quimicos);
       }
       $quimicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $quimicos_val_str)
          {
             $quimicos_val_str .= ", ";
          }
          $quimicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $psicosociales_val_str = "''";
   if (!empty($this->psicosociales))
   {
       if (is_array($this->psicosociales))
       {
           $Tmp_array = $this->psicosociales;
       }
       else
       {
           $Tmp_array = explode(";", $this->psicosociales);
       }
       $psicosociales_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $psicosociales_val_str)
          {
             $psicosociales_val_str .= ", ";
          }
          $psicosociales_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $epp_val_str = "''";
   if (!empty($this->epp))
   {
       if (is_array($this->epp))
       {
           $Tmp_array = $this->epp;
       }
       else
       {
           $Tmp_array = explode(";", $this->epp);
       }
       $epp_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $epp_val_str)
          {
             $epp_val_str .= ", ";
          }
          $epp_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $enf_laborales_val_str = "";
   if (!empty($this->enf_laborales))
   {
       if (is_array($this->enf_laborales))
       {
           $Tmp_array = $this->enf_laborales;
       }
       else
       {
           $Tmp_array = explode(";", $this->enf_laborales);
       }
       $enf_laborales_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $enf_laborales_val_str)
          {
             $enf_laborales_val_str .= ", ";
          }
          $enf_laborales_val_str .= $Tmp_val_cmp;
       }
   }
   $acc_laborales_val_str = "";
   if (!empty($this->acc_laborales))
   {
       if (is_array($this->acc_laborales))
       {
           $Tmp_array = $this->acc_laborales;
       }
       else
       {
           $Tmp_array = explode(";", $this->acc_laborales);
       }
       $acc_laborales_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $acc_laborales_val_str)
          {
             $acc_laborales_val_str .= ", ";
          }
          $acc_laborales_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id_cie10, desc4 FROM gs_list_cie10 WHERE id_cie10 = " . substr($this->Db->qstr($this->enf_descripcion), 1, -1) . " ORDER BY desc4";

   $this->habi_fecha = $old_value_habi_fecha;
   $this->acci_incap = $old_value_acci_incap;
   $this->enf_fecha = $old_value_enf_fecha;
   $this->enf_descripcion = $old_value_enf_descripcion;
   $this->acti_cantidad = $old_value_acti_cantidad;

   if ('' != $this->enf_descripcion)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_enf_descripcion'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_enf_descripcion])) ? $aLookup[0][$unformatted_value_enf_descripcion] : '';
$enf_descripcion_look = (isset($aLookup[0][$unformatted_value_enf_descripcion])) ? $aLookup[0][$unformatted_value_enf_descripcion] : '';
?>
<input type="text" id="id_ac_enf_descripcion" name="enf_descripcion_autocomp" class="scFormObjectOdd sc-ui-autocomp-enf_descripcion css_enf_descripcion_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="30" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 20, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['enf_descripcion']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['enf_descripcion']['symbol_fmt']; ?>, allowNegative: true, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['enf_descripcion']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_enf_descripcion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_enf_descripcion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_enf_descripcion_dumb = ('' == $sStyleHidden_enf_descripcion) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_enf_descripcion_dumb" style="<?php echo $sStyleHidden_enf_descripcion_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_12"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_12"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_12" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['boton_enfermedades']))
    {
        $this->nm_new_label['boton_enfermedades'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $boton_enfermedades = $this->boton_enfermedades;
   $sStyleHidden_boton_enfermedades = '';
   if (isset($this->nmgp_cmp_hidden['boton_enfermedades']) && $this->nmgp_cmp_hidden['boton_enfermedades'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['boton_enfermedades']);
       $sStyleHidden_boton_enfermedades = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_boton_enfermedades = 'display: none;';
   $sStyleReadInp_boton_enfermedades = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['boton_enfermedades']) && $this->nmgp_cmp_readonly['boton_enfermedades'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['boton_enfermedades']);
       $sStyleReadLab_boton_enfermedades = '';
       $sStyleReadInp_boton_enfermedades = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['boton_enfermedades']) && $this->nmgp_cmp_hidden['boton_enfermedades'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="boton_enfermedades" value="<?php echo $this->form_encode_input($boton_enfermedades) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_boton_enfermedades_line" id="hidden_field_data_boton_enfermedades" style="<?php echo $sStyleHidden_boton_enfermedades; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_boton_enfermedades_line" style="vertical-align: top;padding: 0px"><span id="id_ajax_label_boton_enfermedades"><?php echo $boton_enfermedades?></span>
<input type="hidden" name="boton_enfermedades" value="<?php echo $this->form_encode_input($boton_enfermedades); ?>">
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_boton_enfermedades_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_boton_enfermedades_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_boton_enfermedades_dumb = ('' == $sStyleHidden_boton_enfermedades) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_boton_enfermedades_dumb" style="<?php echo $sStyleHidden_boton_enfermedades_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_13"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_13"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_13" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['detalle_enfermedades']))
    {
        $this->nm_new_label['detalle_enfermedades'] = "detalle_enfermedades";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $detalle_enfermedades = $this->detalle_enfermedades;
   $sStyleHidden_detalle_enfermedades = '';
   if (isset($this->nmgp_cmp_hidden['detalle_enfermedades']) && $this->nmgp_cmp_hidden['detalle_enfermedades'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['detalle_enfermedades']);
       $sStyleHidden_detalle_enfermedades = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_detalle_enfermedades = 'display: none;';
   $sStyleReadInp_detalle_enfermedades = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['detalle_enfermedades']) && $this->nmgp_cmp_readonly['detalle_enfermedades'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['detalle_enfermedades']);
       $sStyleReadLab_detalle_enfermedades = '';
       $sStyleReadInp_detalle_enfermedades = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['detalle_enfermedades']) && $this->nmgp_cmp_hidden['detalle_enfermedades'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="detalle_enfermedades" value="<?php echo $this->form_encode_input($detalle_enfermedades) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_detalle_enfermedades_line" id="hidden_field_data_detalle_enfermedades" style="<?php echo $sStyleHidden_detalle_enfermedades; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_detalle_enfermedades_line" style="vertical-align: top;padding: 0px">
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_detalle_enfermedades'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_detalle_enfermedades'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_lab_enfermedades_mob_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_detalle_enfermedades'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_lab_enfermedades_mob_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_lab_enfermedades_mob_script_case_init'] ]['gs_form_lab_enfermedades_mob']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_lab_enfermedades_mob_script_case_init'] ]['gs_form_lab_enfermedades_mob']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_lab_enfermedades_mob_script_case_init'] ]['gs_form_lab_enfermedades_mob']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_lab_enfermedades_mob_script_case_init'] ]['gs_form_lab_enfermedades_mob']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_lab_enfermedades_mob_script_case_init'] ]['gs_form_lab_enfermedades_mob']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_lab_enfermedades_mob_script_case_init'] ]['gs_form_lab_enfermedades_mob']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_lab_enfermedades_mob_script_case_init'] ]['gs_form_lab_enfermedades_mob']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_lab_enfermedades_mob_script_case_init'] ]['gs_form_lab_enfermedades_mob']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_lab_enfermedades_mob_script_case_init'] ]['gs_form_lab_enfermedades_mob']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_lab_enfermedades_mob_script_case_init'] ]['gs_form_lab_enfermedades_mob']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_lab_enfermedades_mob_script_case_init'] ]['gs_form_lab_enfermedades_mob']['embutida_liga_qtd_reg'] = '10';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_lab_enfermedades_mob_script_case_init'] ]['gs_form_lab_enfermedades_mob']['embutida_liga_tp_pag'] = 'parcial';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_lab_enfermedades_mob_script_case_init'] ]['gs_form_lab_enfermedades_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_lab_enfermedades_mob_script_case_init'] ]['gs_form_lab_enfermedades_mob']['foreign_key']['consulta'] = $this->nmgp_dados_form['consulta'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_lab_enfermedades_mob_script_case_init'] ]['gs_form_lab_enfermedades_mob']['foreign_key']['control'] = $this->nmgp_dados_form['control'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_lab_enfermedades_mob_script_case_init'] ]['gs_form_lab_enfermedades_mob']['where_filter'] = "consulta = " . $this->nmgp_dados_form['consulta'] . " AND control = " . $this->nmgp_dados_form['control'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_lab_enfermedades_mob_script_case_init'] ]['gs_form_lab_enfermedades_mob']['where_detal']  = "consulta = " . $this->nmgp_dados_form['consulta'] . " AND control = " . $this->nmgp_dados_form['control'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_lab_enfermedades_mob_script_case_init'] ]['gs_form_consulta_laboral_mob']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_lab_enfermedades_mob_script_case_init'] ]['gs_form_lab_enfermedades_mob']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'gs_form_consulta_laboral_mob_empty.htm' : $this->Ini->link_gs_form_lab_enfermedades_mob_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y';
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_lab_enfermedades_mob_script_case_init'] ]['gs_form_lab_enfermedades_mob'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_lab_enfermedades_mob_script_case_init'] ]['gs_form_lab_enfermedades'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_detalle_enfermedades']) && 'nmsc_iframe_liga_gs_form_lab_enfermedades_mob' != $this->Ini->sc_lig_target['C_@scinf_detalle_enfermedades'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_detalle_enfermedades'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_lab_enfermedades_mob_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_detalle_enfermedades'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_gs_form_lab_enfermedades_mob"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="100" width="100%" name="nmsc_iframe_liga_gs_form_lab_enfermedades_mob"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_detalle_enfermedades_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_detalle_enfermedades_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_detalle_enfermedades_dumb = ('' == $sStyleHidden_detalle_enfermedades) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_detalle_enfermedades_dumb" style="<?php echo $sStyleHidden_detalle_enfermedades_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_14"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_14"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_14" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf14\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>ACTIVIDAD FISICA<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['acti_nombre']))
   {
       $this->nm_new_label['acti_nombre'] = "Actividad";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $acti_nombre = $this->acti_nombre;
   $sStyleHidden_acti_nombre = '';
   if (isset($this->nmgp_cmp_hidden['acti_nombre']) && $this->nmgp_cmp_hidden['acti_nombre'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['acti_nombre']);
       $sStyleHidden_acti_nombre = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_acti_nombre = 'display: none;';
   $sStyleReadInp_acti_nombre = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['acti_nombre']) && $this->nmgp_cmp_readonly['acti_nombre'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['acti_nombre']);
       $sStyleReadLab_acti_nombre = '';
       $sStyleReadInp_acti_nombre = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['acti_nombre']) && $this->nmgp_cmp_hidden['acti_nombre'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="acti_nombre" value="<?php echo $this->form_encode_input($this->acti_nombre) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_acti_nombre_line" id="hidden_field_data_acti_nombre" style="<?php echo $sStyleHidden_acti_nombre; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_acti_nombre_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_acti_nombre_label" style=""><span id="id_label_acti_nombre"><?php echo $this->nm_new_label['acti_nombre']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["acti_nombre"]) &&  $this->nmgp_cmp_readonly["acti_nombre"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_acti_nombre']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_acti_nombre'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_acti_nombre']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_acti_nombre'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_acti_nombre']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_acti_nombre'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_acti_nombre']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_acti_nombre'] = array(); 
    }

   $old_value_habi_fecha = $this->habi_fecha;
   $old_value_acci_incap = $this->acci_incap;
   $old_value_enf_fecha = $this->enf_fecha;
   $old_value_enf_descripcion = $this->enf_descripcion;
   $old_value_acti_cantidad = $this->acti_cantidad;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_habi_fecha = $this->habi_fecha;
   $unformatted_value_acci_incap = $this->acci_incap;
   $unformatted_value_enf_fecha = $this->enf_fecha;
   $unformatted_value_enf_descripcion = $this->enf_descripcion;
   $unformatted_value_acti_cantidad = $this->acti_cantidad;

   $fisicos_val_str = "''";
   if (!empty($this->fisicos))
   {
       if (is_array($this->fisicos))
       {
           $Tmp_array = $this->fisicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->fisicos);
       }
       $fisicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $fisicos_val_str)
          {
             $fisicos_val_str .= ", ";
          }
          $fisicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $biologicos_val_str = "''";
   if (!empty($this->biologicos))
   {
       if (is_array($this->biologicos))
       {
           $Tmp_array = $this->biologicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->biologicos);
       }
       $biologicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $biologicos_val_str)
          {
             $biologicos_val_str .= ", ";
          }
          $biologicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $biomecanicos_val_str = "''";
   if (!empty($this->biomecanicos))
   {
       if (is_array($this->biomecanicos))
       {
           $Tmp_array = $this->biomecanicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->biomecanicos);
       }
       $biomecanicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $biomecanicos_val_str)
          {
             $biomecanicos_val_str .= ", ";
          }
          $biomecanicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $quimicos_val_str = "''";
   if (!empty($this->quimicos))
   {
       if (is_array($this->quimicos))
       {
           $Tmp_array = $this->quimicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->quimicos);
       }
       $quimicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $quimicos_val_str)
          {
             $quimicos_val_str .= ", ";
          }
          $quimicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $psicosociales_val_str = "''";
   if (!empty($this->psicosociales))
   {
       if (is_array($this->psicosociales))
       {
           $Tmp_array = $this->psicosociales;
       }
       else
       {
           $Tmp_array = explode(";", $this->psicosociales);
       }
       $psicosociales_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $psicosociales_val_str)
          {
             $psicosociales_val_str .= ", ";
          }
          $psicosociales_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $epp_val_str = "''";
   if (!empty($this->epp))
   {
       if (is_array($this->epp))
       {
           $Tmp_array = $this->epp;
       }
       else
       {
           $Tmp_array = explode(";", $this->epp);
       }
       $epp_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $epp_val_str)
          {
             $epp_val_str .= ", ";
          }
          $epp_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $enf_laborales_val_str = "";
   if (!empty($this->enf_laborales))
   {
       if (is_array($this->enf_laborales))
       {
           $Tmp_array = $this->enf_laborales;
       }
       else
       {
           $Tmp_array = explode(";", $this->enf_laborales);
       }
       $enf_laborales_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $enf_laborales_val_str)
          {
             $enf_laborales_val_str .= ", ";
          }
          $enf_laborales_val_str .= $Tmp_val_cmp;
       }
   }
   $acc_laborales_val_str = "";
   if (!empty($this->acc_laborales))
   {
       if (is_array($this->acc_laborales))
       {
           $Tmp_array = $this->acc_laborales;
       }
       else
       {
           $Tmp_array = explode(";", $this->acc_laborales);
       }
       $acc_laborales_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $acc_laborales_val_str)
          {
             $acc_laborales_val_str .= ", ";
          }
          $acc_laborales_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id_list_actfisica, actividad  FROM gs_list_actifisica  ORDER BY actividad";

   $this->habi_fecha = $old_value_habi_fecha;
   $this->acci_incap = $old_value_acci_incap;
   $this->enf_fecha = $old_value_enf_fecha;
   $this->enf_descripcion = $old_value_enf_descripcion;
   $this->acti_cantidad = $old_value_acti_cantidad;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_acti_nombre'][] = $rs->fields[0];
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
   $acti_nombre_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->acti_nombre_1))
          {
              foreach ($this->acti_nombre_1 as $tmp_acti_nombre)
              {
                  if (trim($tmp_acti_nombre) === trim($cadaselect[1])) { $acti_nombre_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->acti_nombre) === trim($cadaselect[1])) { $acti_nombre_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="acti_nombre" value="<?php echo $this->form_encode_input($acti_nombre) . "\">" . $acti_nombre_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_acti_nombre();
   $x = 0 ; 
   $acti_nombre_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->acti_nombre_1))
          {
              foreach ($this->acti_nombre_1 as $tmp_acti_nombre)
              {
                  if (trim($tmp_acti_nombre) === trim($cadaselect[1])) { $acti_nombre_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->acti_nombre) === trim($cadaselect[1])) { $acti_nombre_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($acti_nombre_look))
          {
              $acti_nombre_look = $this->acti_nombre;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_acti_nombre\" class=\"css_acti_nombre_line\" style=\"" .  $sStyleReadLab_acti_nombre . "\">" . $this->form_format_readonly("acti_nombre", $this->form_encode_input($acti_nombre_look)) . "</span><span id=\"id_read_off_acti_nombre\" class=\"css_read_off_acti_nombre" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_acti_nombre . "\">";
   echo " <span id=\"idAjaxSelect_acti_nombre\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_acti_nombre_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_acti_nombre\" name=\"acti_nombre\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_acti_nombre'][] = '6'; 
   echo "  <option value=\"6\">" . str_replace("<", "&lt;","No Refiere") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->acti_nombre) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->acti_nombre)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_acti_nombre_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_acti_nombre_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['acti_cantidad']))
    {
        $this->nm_new_label['acti_cantidad'] = "Cantidad";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $acti_cantidad = $this->acti_cantidad;
   $sStyleHidden_acti_cantidad = '';
   if (isset($this->nmgp_cmp_hidden['acti_cantidad']) && $this->nmgp_cmp_hidden['acti_cantidad'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['acti_cantidad']);
       $sStyleHidden_acti_cantidad = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_acti_cantidad = 'display: none;';
   $sStyleReadInp_acti_cantidad = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['acti_cantidad']) && $this->nmgp_cmp_readonly['acti_cantidad'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['acti_cantidad']);
       $sStyleReadLab_acti_cantidad = '';
       $sStyleReadInp_acti_cantidad = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['acti_cantidad']) && $this->nmgp_cmp_hidden['acti_cantidad'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="acti_cantidad" value="<?php echo $this->form_encode_input($acti_cantidad) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_acti_cantidad_line" id="hidden_field_data_acti_cantidad" style="<?php echo $sStyleHidden_acti_cantidad; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_acti_cantidad_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_acti_cantidad_label" style=""><span id="id_label_acti_cantidad"><?php echo $this->nm_new_label['acti_cantidad']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["acti_cantidad"]) &&  $this->nmgp_cmp_readonly["acti_cantidad"] == "on") { 

 ?>
<input type="hidden" name="acti_cantidad" value="<?php echo $this->form_encode_input($acti_cantidad) . "\">" . $acti_cantidad . ""; ?>
<?php } else { ?>
<span id="id_read_on_acti_cantidad" class="sc-ui-readonly-acti_cantidad css_acti_cantidad_line" style="<?php echo $sStyleReadLab_acti_cantidad; ?>"><?php echo $this->form_format_readonly("acti_cantidad", $this->form_encode_input($this->acti_cantidad)); ?></span><span id="id_read_off_acti_cantidad" class="css_read_off_acti_cantidad<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_acti_cantidad; ?>">
 <input class="sc-js-input scFormObjectOdd css_acti_cantidad_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_acti_cantidad" type=text name="acti_cantidad" value="<?php echo $this->form_encode_input($acti_cantidad) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=4"; } ?> alt="{datatype: 'integer', maxLength: 20, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['acti_cantidad']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['acti_cantidad']['symbol_fmt']; ?>, allowNegative: true, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['acti_cantidad']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_acti_cantidad_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_acti_cantidad_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['acti_frecuencia']))
    {
        $this->nm_new_label['acti_frecuencia'] = "Frecuencia";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $acti_frecuencia = $this->acti_frecuencia;
   $sStyleHidden_acti_frecuencia = '';
   if (isset($this->nmgp_cmp_hidden['acti_frecuencia']) && $this->nmgp_cmp_hidden['acti_frecuencia'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['acti_frecuencia']);
       $sStyleHidden_acti_frecuencia = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_acti_frecuencia = 'display: none;';
   $sStyleReadInp_acti_frecuencia = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['acti_frecuencia']) && $this->nmgp_cmp_readonly['acti_frecuencia'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['acti_frecuencia']);
       $sStyleReadLab_acti_frecuencia = '';
       $sStyleReadInp_acti_frecuencia = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['acti_frecuencia']) && $this->nmgp_cmp_hidden['acti_frecuencia'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="acti_frecuencia" value="<?php echo $this->form_encode_input($acti_frecuencia) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_acti_frecuencia_line" id="hidden_field_data_acti_frecuencia" style="<?php echo $sStyleHidden_acti_frecuencia; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_acti_frecuencia_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_acti_frecuencia_label" style=""><span id="id_label_acti_frecuencia"><?php echo $this->nm_new_label['acti_frecuencia']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["acti_frecuencia"]) &&  $this->nmgp_cmp_readonly["acti_frecuencia"] == "on") { 

 ?>
<input type="hidden" name="acti_frecuencia" value="<?php echo $this->form_encode_input($acti_frecuencia) . "\">" . $acti_frecuencia . ""; ?>
<?php } else { ?>
<span id="id_read_on_acti_frecuencia" class="sc-ui-readonly-acti_frecuencia css_acti_frecuencia_line" style="<?php echo $sStyleReadLab_acti_frecuencia; ?>"><?php echo $this->form_format_readonly("acti_frecuencia", $this->form_encode_input($this->acti_frecuencia)); ?></span><span id="id_read_off_acti_frecuencia" class="css_read_off_acti_frecuencia<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_acti_frecuencia; ?>">
 <input class="sc-js-input scFormObjectOdd css_acti_frecuencia_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_acti_frecuencia" type=text name="acti_frecuencia" value="<?php echo $this->form_encode_input($acti_frecuencia) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_acti_frecuencia_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_acti_frecuencia_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['acti_observaciones']))
    {
        $this->nm_new_label['acti_observaciones'] = "Observaciones";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $acti_observaciones = $this->acti_observaciones;
   $sStyleHidden_acti_observaciones = '';
   if (isset($this->nmgp_cmp_hidden['acti_observaciones']) && $this->nmgp_cmp_hidden['acti_observaciones'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['acti_observaciones']);
       $sStyleHidden_acti_observaciones = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_acti_observaciones = 'display: none;';
   $sStyleReadInp_acti_observaciones = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['acti_observaciones']) && $this->nmgp_cmp_readonly['acti_observaciones'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['acti_observaciones']);
       $sStyleReadLab_acti_observaciones = '';
       $sStyleReadInp_acti_observaciones = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['acti_observaciones']) && $this->nmgp_cmp_hidden['acti_observaciones'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="acti_observaciones" value="<?php echo $this->form_encode_input($acti_observaciones) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_acti_observaciones_line" id="hidden_field_data_acti_observaciones" style="<?php echo $sStyleHidden_acti_observaciones; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_acti_observaciones_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_acti_observaciones_label" style=""><span id="id_label_acti_observaciones"><?php echo $this->nm_new_label['acti_observaciones']; ?></span></span><br>
<?php
$acti_observaciones_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($acti_observaciones));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["acti_observaciones"]) &&  $this->nmgp_cmp_readonly["acti_observaciones"] == "on") { 

 ?>
<input type="hidden" name="acti_observaciones" value="<?php echo $this->form_encode_input($acti_observaciones) . "\">" . $acti_observaciones_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_acti_observaciones" class="sc-ui-readonly-acti_observaciones css_acti_observaciones_line" style="<?php echo $sStyleReadLab_acti_observaciones; ?>"><?php echo $this->form_format_readonly("acti_observaciones", $this->form_encode_input($acti_observaciones_val)); ?></span><span id="id_read_off_acti_observaciones" class="css_read_off_acti_observaciones<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_acti_observaciones; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_acti_observaciones_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="acti_observaciones" id="id_sc_field_acti_observaciones" rows="2" cols="10"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $acti_observaciones; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_acti_observaciones_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_acti_observaciones_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['boton_actividad']))
    {
        $this->nm_new_label['boton_actividad'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $boton_actividad = $this->boton_actividad;
   $sStyleHidden_boton_actividad = '';
   if (isset($this->nmgp_cmp_hidden['boton_actividad']) && $this->nmgp_cmp_hidden['boton_actividad'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['boton_actividad']);
       $sStyleHidden_boton_actividad = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_boton_actividad = 'display: none;';
   $sStyleReadInp_boton_actividad = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['boton_actividad']) && $this->nmgp_cmp_readonly['boton_actividad'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['boton_actividad']);
       $sStyleReadLab_boton_actividad = '';
       $sStyleReadInp_boton_actividad = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['boton_actividad']) && $this->nmgp_cmp_hidden['boton_actividad'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="boton_actividad" value="<?php echo $this->form_encode_input($boton_actividad) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_boton_actividad_line" id="hidden_field_data_boton_actividad" style="<?php echo $sStyleHidden_boton_actividad; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_boton_actividad_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_boton_actividad_label" style=""><span id="id_label_boton_actividad"><?php echo $this->nm_new_label['boton_actividad']; ?></span></span><br><span id="id_ajax_label_boton_actividad"><?php echo $boton_actividad?></span>
<input type="hidden" name="boton_actividad" value="<?php echo $this->form_encode_input($boton_actividad); ?>">
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_boton_actividad_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_boton_actividad_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_boton_actividad_dumb = ('' == $sStyleHidden_boton_actividad) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_boton_actividad_dumb" style="<?php echo $sStyleHidden_boton_actividad_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_15"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_15"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_15" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['detalle_actividad']))
    {
        $this->nm_new_label['detalle_actividad'] = "detalle_actividad";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $detalle_actividad = $this->detalle_actividad;
   $sStyleHidden_detalle_actividad = '';
   if (isset($this->nmgp_cmp_hidden['detalle_actividad']) && $this->nmgp_cmp_hidden['detalle_actividad'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['detalle_actividad']);
       $sStyleHidden_detalle_actividad = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_detalle_actividad = 'display: none;';
   $sStyleReadInp_detalle_actividad = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['detalle_actividad']) && $this->nmgp_cmp_readonly['detalle_actividad'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['detalle_actividad']);
       $sStyleReadLab_detalle_actividad = '';
       $sStyleReadInp_detalle_actividad = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['detalle_actividad']) && $this->nmgp_cmp_hidden['detalle_actividad'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="detalle_actividad" value="<?php echo $this->form_encode_input($detalle_actividad) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_detalle_actividad_line" id="hidden_field_data_detalle_actividad" style="<?php echo $sStyleHidden_detalle_actividad; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_detalle_actividad_line" style="vertical-align: top;padding: 0px">
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_detalle_actividad'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_detalle_actividad'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_actividad_mob_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_detalle_actividad'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_actividad_mob_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_actividad_mob_script_case_init'] ]['gs_form_laboral_actividad_mob']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_actividad_mob_script_case_init'] ]['gs_form_laboral_actividad_mob']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_actividad_mob_script_case_init'] ]['gs_form_laboral_actividad_mob']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_actividad_mob_script_case_init'] ]['gs_form_laboral_actividad_mob']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_actividad_mob_script_case_init'] ]['gs_form_laboral_actividad_mob']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_actividad_mob_script_case_init'] ]['gs_form_laboral_actividad_mob']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_actividad_mob_script_case_init'] ]['gs_form_laboral_actividad_mob']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_actividad_mob_script_case_init'] ]['gs_form_laboral_actividad_mob']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_actividad_mob_script_case_init'] ]['gs_form_laboral_actividad_mob']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_actividad_mob_script_case_init'] ]['gs_form_laboral_actividad_mob']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_actividad_mob_script_case_init'] ]['gs_form_laboral_actividad_mob']['embutida_liga_qtd_reg'] = '10';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_actividad_mob_script_case_init'] ]['gs_form_laboral_actividad_mob']['embutida_liga_tp_pag'] = 'parcial';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_actividad_mob_script_case_init'] ]['gs_form_laboral_actividad_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_actividad_mob_script_case_init'] ]['gs_form_laboral_actividad_mob']['foreign_key']['consulta'] = $this->nmgp_dados_form['consulta'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_actividad_mob_script_case_init'] ]['gs_form_laboral_actividad_mob']['foreign_key']['control'] = $this->nmgp_dados_form['control'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_actividad_mob_script_case_init'] ]['gs_form_laboral_actividad_mob']['where_filter'] = "consulta = " . $this->nmgp_dados_form['consulta'] . " AND control = " . $this->nmgp_dados_form['control'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_actividad_mob_script_case_init'] ]['gs_form_laboral_actividad_mob']['where_detal']  = "consulta = " . $this->nmgp_dados_form['consulta'] . " AND control = " . $this->nmgp_dados_form['control'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_actividad_mob_script_case_init'] ]['gs_form_consulta_laboral_mob']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_actividad_mob_script_case_init'] ]['gs_form_laboral_actividad_mob']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'gs_form_consulta_laboral_mob_empty.htm' : $this->Ini->link_gs_form_laboral_actividad_mob_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y';
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_actividad_mob_script_case_init'] ]['gs_form_laboral_actividad_mob'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_actividad_mob_script_case_init'] ]['gs_form_laboral_actividad'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_detalle_actividad']) && 'nmsc_iframe_liga_gs_form_laboral_actividad_mob' != $this->Ini->sc_lig_target['C_@scinf_detalle_actividad'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_detalle_actividad'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_actividad_mob_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_detalle_actividad'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_gs_form_laboral_actividad_mob"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="100" width="100%" name="nmsc_iframe_liga_gs_form_laboral_actividad_mob"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_detalle_actividad_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_detalle_actividad_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_detalle_actividad_dumb = ('' == $sStyleHidden_detalle_actividad) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_detalle_actividad_dumb" style="<?php echo $sStyleHidden_detalle_actividad_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_16"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_16"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_16" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf16\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>HABITOS TÓXICOS<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['habi_nombre']))
   {
       $this->nm_new_label['habi_nombre'] = "Hábito";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $habi_nombre = $this->habi_nombre;
   $sStyleHidden_habi_nombre = '';
   if (isset($this->nmgp_cmp_hidden['habi_nombre']) && $this->nmgp_cmp_hidden['habi_nombre'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['habi_nombre']);
       $sStyleHidden_habi_nombre = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_habi_nombre = 'display: none;';
   $sStyleReadInp_habi_nombre = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['habi_nombre']) && $this->nmgp_cmp_readonly['habi_nombre'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['habi_nombre']);
       $sStyleReadLab_habi_nombre = '';
       $sStyleReadInp_habi_nombre = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['habi_nombre']) && $this->nmgp_cmp_hidden['habi_nombre'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="habi_nombre" value="<?php echo $this->form_encode_input($this->habi_nombre) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_habi_nombre_line" id="hidden_field_data_habi_nombre" style="<?php echo $sStyleHidden_habi_nombre; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_habi_nombre_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_habi_nombre_label" style=""><span id="id_label_habi_nombre"><?php echo $this->nm_new_label['habi_nombre']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["habi_nombre"]) &&  $this->nmgp_cmp_readonly["habi_nombre"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_habi_nombre']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_habi_nombre'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_habi_nombre']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_habi_nombre'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_habi_nombre']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_habi_nombre'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_habi_nombre']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_habi_nombre'] = array(); 
    }

   $old_value_habi_fecha = $this->habi_fecha;
   $old_value_acci_incap = $this->acci_incap;
   $old_value_enf_fecha = $this->enf_fecha;
   $old_value_enf_descripcion = $this->enf_descripcion;
   $old_value_acti_cantidad = $this->acti_cantidad;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_habi_fecha = $this->habi_fecha;
   $unformatted_value_acci_incap = $this->acci_incap;
   $unformatted_value_enf_fecha = $this->enf_fecha;
   $unformatted_value_enf_descripcion = $this->enf_descripcion;
   $unformatted_value_acti_cantidad = $this->acti_cantidad;

   $fisicos_val_str = "''";
   if (!empty($this->fisicos))
   {
       if (is_array($this->fisicos))
       {
           $Tmp_array = $this->fisicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->fisicos);
       }
       $fisicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $fisicos_val_str)
          {
             $fisicos_val_str .= ", ";
          }
          $fisicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $biologicos_val_str = "''";
   if (!empty($this->biologicos))
   {
       if (is_array($this->biologicos))
       {
           $Tmp_array = $this->biologicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->biologicos);
       }
       $biologicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $biologicos_val_str)
          {
             $biologicos_val_str .= ", ";
          }
          $biologicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $biomecanicos_val_str = "''";
   if (!empty($this->biomecanicos))
   {
       if (is_array($this->biomecanicos))
       {
           $Tmp_array = $this->biomecanicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->biomecanicos);
       }
       $biomecanicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $biomecanicos_val_str)
          {
             $biomecanicos_val_str .= ", ";
          }
          $biomecanicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $quimicos_val_str = "''";
   if (!empty($this->quimicos))
   {
       if (is_array($this->quimicos))
       {
           $Tmp_array = $this->quimicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->quimicos);
       }
       $quimicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $quimicos_val_str)
          {
             $quimicos_val_str .= ", ";
          }
          $quimicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $psicosociales_val_str = "''";
   if (!empty($this->psicosociales))
   {
       if (is_array($this->psicosociales))
       {
           $Tmp_array = $this->psicosociales;
       }
       else
       {
           $Tmp_array = explode(";", $this->psicosociales);
       }
       $psicosociales_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $psicosociales_val_str)
          {
             $psicosociales_val_str .= ", ";
          }
          $psicosociales_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $epp_val_str = "''";
   if (!empty($this->epp))
   {
       if (is_array($this->epp))
       {
           $Tmp_array = $this->epp;
       }
       else
       {
           $Tmp_array = explode(";", $this->epp);
       }
       $epp_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $epp_val_str)
          {
             $epp_val_str .= ", ";
          }
          $epp_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $enf_laborales_val_str = "";
   if (!empty($this->enf_laborales))
   {
       if (is_array($this->enf_laborales))
       {
           $Tmp_array = $this->enf_laborales;
       }
       else
       {
           $Tmp_array = explode(";", $this->enf_laborales);
       }
       $enf_laborales_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $enf_laborales_val_str)
          {
             $enf_laborales_val_str .= ", ";
          }
          $enf_laborales_val_str .= $Tmp_val_cmp;
       }
   }
   $acc_laborales_val_str = "";
   if (!empty($this->acc_laborales))
   {
       if (is_array($this->acc_laborales))
       {
           $Tmp_array = $this->acc_laborales;
       }
       else
       {
           $Tmp_array = explode(";", $this->acc_laborales);
       }
       $acc_laborales_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $acc_laborales_val_str)
          {
             $acc_laborales_val_str .= ", ";
          }
          $acc_laborales_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id_lista_habitos, habito  FROM gs_list_habitostox  ORDER BY habito";

   $this->habi_fecha = $old_value_habi_fecha;
   $this->acci_incap = $old_value_acci_incap;
   $this->enf_fecha = $old_value_enf_fecha;
   $this->enf_descripcion = $old_value_enf_descripcion;
   $this->acti_cantidad = $old_value_acti_cantidad;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_habi_nombre'][] = $rs->fields[0];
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
   $habi_nombre_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->habi_nombre_1))
          {
              foreach ($this->habi_nombre_1 as $tmp_habi_nombre)
              {
                  if (trim($tmp_habi_nombre) === trim($cadaselect[1])) { $habi_nombre_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->habi_nombre) === trim($cadaselect[1])) { $habi_nombre_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="habi_nombre" value="<?php echo $this->form_encode_input($habi_nombre) . "\">" . $habi_nombre_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_habi_nombre();
   $x = 0 ; 
   $habi_nombre_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->habi_nombre_1))
          {
              foreach ($this->habi_nombre_1 as $tmp_habi_nombre)
              {
                  if (trim($tmp_habi_nombre) === trim($cadaselect[1])) { $habi_nombre_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->habi_nombre) === trim($cadaselect[1])) { $habi_nombre_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($habi_nombre_look))
          {
              $habi_nombre_look = $this->habi_nombre;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_habi_nombre\" class=\"css_habi_nombre_line\" style=\"" .  $sStyleReadLab_habi_nombre . "\">" . $this->form_format_readonly("habi_nombre", $this->form_encode_input($habi_nombre_look)) . "</span><span id=\"id_read_off_habi_nombre\" class=\"css_read_off_habi_nombre" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_habi_nombre . "\">";
   echo " <span id=\"idAjaxSelect_habi_nombre\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_habi_nombre_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_habi_nombre\" name=\"habi_nombre\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['Lookup_habi_nombre'][] = '4'; 
   echo "  <option value=\"4\">" . str_replace("<", "&lt;","Niega / No Refiere") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->habi_nombre) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->habi_nombre)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_habi_nombre_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_habi_nombre_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['habi_cantidad']))
    {
        $this->nm_new_label['habi_cantidad'] = "Cantidad";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $habi_cantidad = $this->habi_cantidad;
   $sStyleHidden_habi_cantidad = '';
   if (isset($this->nmgp_cmp_hidden['habi_cantidad']) && $this->nmgp_cmp_hidden['habi_cantidad'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['habi_cantidad']);
       $sStyleHidden_habi_cantidad = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_habi_cantidad = 'display: none;';
   $sStyleReadInp_habi_cantidad = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['habi_cantidad']) && $this->nmgp_cmp_readonly['habi_cantidad'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['habi_cantidad']);
       $sStyleReadLab_habi_cantidad = '';
       $sStyleReadInp_habi_cantidad = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['habi_cantidad']) && $this->nmgp_cmp_hidden['habi_cantidad'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="habi_cantidad" value="<?php echo $this->form_encode_input($habi_cantidad) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_habi_cantidad_line" id="hidden_field_data_habi_cantidad" style="<?php echo $sStyleHidden_habi_cantidad; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_habi_cantidad_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_habi_cantidad_label" style=""><span id="id_label_habi_cantidad"><?php echo $this->nm_new_label['habi_cantidad']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["habi_cantidad"]) &&  $this->nmgp_cmp_readonly["habi_cantidad"] == "on") { 

 ?>
<input type="hidden" name="habi_cantidad" value="<?php echo $this->form_encode_input($habi_cantidad) . "\">" . $habi_cantidad . ""; ?>
<?php } else { ?>
<span id="id_read_on_habi_cantidad" class="sc-ui-readonly-habi_cantidad css_habi_cantidad_line" style="<?php echo $sStyleReadLab_habi_cantidad; ?>"><?php echo $this->form_format_readonly("habi_cantidad", $this->form_encode_input($this->habi_cantidad)); ?></span><span id="id_read_off_habi_cantidad" class="css_read_off_habi_cantidad<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_habi_cantidad; ?>">
 <input class="sc-js-input scFormObjectOdd css_habi_cantidad_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_habi_cantidad" type=text name="habi_cantidad" value="<?php echo $this->form_encode_input($habi_cantidad) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=4"; } ?> maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_habi_cantidad_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_habi_cantidad_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['habi_frecuencia']))
    {
        $this->nm_new_label['habi_frecuencia'] = "Frecuencia";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $habi_frecuencia = $this->habi_frecuencia;
   $sStyleHidden_habi_frecuencia = '';
   if (isset($this->nmgp_cmp_hidden['habi_frecuencia']) && $this->nmgp_cmp_hidden['habi_frecuencia'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['habi_frecuencia']);
       $sStyleHidden_habi_frecuencia = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_habi_frecuencia = 'display: none;';
   $sStyleReadInp_habi_frecuencia = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['habi_frecuencia']) && $this->nmgp_cmp_readonly['habi_frecuencia'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['habi_frecuencia']);
       $sStyleReadLab_habi_frecuencia = '';
       $sStyleReadInp_habi_frecuencia = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['habi_frecuencia']) && $this->nmgp_cmp_hidden['habi_frecuencia'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="habi_frecuencia" value="<?php echo $this->form_encode_input($habi_frecuencia) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_habi_frecuencia_line" id="hidden_field_data_habi_frecuencia" style="<?php echo $sStyleHidden_habi_frecuencia; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_habi_frecuencia_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_habi_frecuencia_label" style=""><span id="id_label_habi_frecuencia"><?php echo $this->nm_new_label['habi_frecuencia']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["habi_frecuencia"]) &&  $this->nmgp_cmp_readonly["habi_frecuencia"] == "on") { 

 ?>
<input type="hidden" name="habi_frecuencia" value="<?php echo $this->form_encode_input($habi_frecuencia) . "\">" . $habi_frecuencia . ""; ?>
<?php } else { ?>
<span id="id_read_on_habi_frecuencia" class="sc-ui-readonly-habi_frecuencia css_habi_frecuencia_line" style="<?php echo $sStyleReadLab_habi_frecuencia; ?>"><?php echo $this->form_format_readonly("habi_frecuencia", $this->form_encode_input($this->habi_frecuencia)); ?></span><span id="id_read_off_habi_frecuencia" class="css_read_off_habi_frecuencia<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_habi_frecuencia; ?>">
 <input class="sc-js-input scFormObjectOdd css_habi_frecuencia_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_habi_frecuencia" type=text name="habi_frecuencia" value="<?php echo $this->form_encode_input($habi_frecuencia) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_habi_frecuencia_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_habi_frecuencia_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['habi_observaciones']))
    {
        $this->nm_new_label['habi_observaciones'] = "Observaciones";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $habi_observaciones = $this->habi_observaciones;
   $sStyleHidden_habi_observaciones = '';
   if (isset($this->nmgp_cmp_hidden['habi_observaciones']) && $this->nmgp_cmp_hidden['habi_observaciones'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['habi_observaciones']);
       $sStyleHidden_habi_observaciones = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_habi_observaciones = 'display: none;';
   $sStyleReadInp_habi_observaciones = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['habi_observaciones']) && $this->nmgp_cmp_readonly['habi_observaciones'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['habi_observaciones']);
       $sStyleReadLab_habi_observaciones = '';
       $sStyleReadInp_habi_observaciones = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['habi_observaciones']) && $this->nmgp_cmp_hidden['habi_observaciones'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="habi_observaciones" value="<?php echo $this->form_encode_input($habi_observaciones) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_habi_observaciones_line" id="hidden_field_data_habi_observaciones" style="<?php echo $sStyleHidden_habi_observaciones; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_habi_observaciones_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_habi_observaciones_label" style=""><span id="id_label_habi_observaciones"><?php echo $this->nm_new_label['habi_observaciones']; ?></span></span><br>
<?php
$habi_observaciones_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($habi_observaciones));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["habi_observaciones"]) &&  $this->nmgp_cmp_readonly["habi_observaciones"] == "on") { 

 ?>
<input type="hidden" name="habi_observaciones" value="<?php echo $this->form_encode_input($habi_observaciones) . "\">" . $habi_observaciones_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_habi_observaciones" class="sc-ui-readonly-habi_observaciones css_habi_observaciones_line" style="<?php echo $sStyleReadLab_habi_observaciones; ?>"><?php echo $this->form_format_readonly("habi_observaciones", $this->form_encode_input($habi_observaciones_val)); ?></span><span id="id_read_off_habi_observaciones" class="css_read_off_habi_observaciones<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_habi_observaciones; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_habi_observaciones_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="habi_observaciones" id="id_sc_field_habi_observaciones" rows="2" cols="10"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $habi_observaciones; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_habi_observaciones_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_habi_observaciones_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['boton_habitos']))
    {
        $this->nm_new_label['boton_habitos'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $boton_habitos = $this->boton_habitos;
   $sStyleHidden_boton_habitos = '';
   if (isset($this->nmgp_cmp_hidden['boton_habitos']) && $this->nmgp_cmp_hidden['boton_habitos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['boton_habitos']);
       $sStyleHidden_boton_habitos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_boton_habitos = 'display: none;';
   $sStyleReadInp_boton_habitos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['boton_habitos']) && $this->nmgp_cmp_readonly['boton_habitos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['boton_habitos']);
       $sStyleReadLab_boton_habitos = '';
       $sStyleReadInp_boton_habitos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['boton_habitos']) && $this->nmgp_cmp_hidden['boton_habitos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="boton_habitos" value="<?php echo $this->form_encode_input($boton_habitos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_boton_habitos_line" id="hidden_field_data_boton_habitos" style="<?php echo $sStyleHidden_boton_habitos; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_boton_habitos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_boton_habitos_label" style=""><span id="id_label_boton_habitos"><?php echo $this->nm_new_label['boton_habitos']; ?></span></span><br><span id="id_ajax_label_boton_habitos"><?php echo $boton_habitos?></span>
<input type="hidden" name="boton_habitos" value="<?php echo $this->form_encode_input($boton_habitos); ?>">
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_boton_habitos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_boton_habitos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_boton_habitos_dumb = ('' == $sStyleHidden_boton_habitos) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_boton_habitos_dumb" style="<?php echo $sStyleHidden_boton_habitos_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_17"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_17"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_17" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['detalle_habitos']))
    {
        $this->nm_new_label['detalle_habitos'] = "detalle_habitos";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $detalle_habitos = $this->detalle_habitos;
   $sStyleHidden_detalle_habitos = '';
   if (isset($this->nmgp_cmp_hidden['detalle_habitos']) && $this->nmgp_cmp_hidden['detalle_habitos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['detalle_habitos']);
       $sStyleHidden_detalle_habitos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_detalle_habitos = 'display: none;';
   $sStyleReadInp_detalle_habitos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['detalle_habitos']) && $this->nmgp_cmp_readonly['detalle_habitos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['detalle_habitos']);
       $sStyleReadLab_detalle_habitos = '';
       $sStyleReadInp_detalle_habitos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['detalle_habitos']) && $this->nmgp_cmp_hidden['detalle_habitos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="detalle_habitos" value="<?php echo $this->form_encode_input($detalle_habitos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_detalle_habitos_line" id="hidden_field_data_detalle_habitos" style="<?php echo $sStyleHidden_detalle_habitos; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_detalle_habitos_line" style="vertical-align: top;padding: 0px">
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_detalle_habitos'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_detalle_habitos'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_habitos_mob_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_detalle_habitos'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_habitos_mob_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_habitos_mob_script_case_init'] ]['gs_form_laboral_habitos_mob']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_habitos_mob_script_case_init'] ]['gs_form_laboral_habitos_mob']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_habitos_mob_script_case_init'] ]['gs_form_laboral_habitos_mob']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_habitos_mob_script_case_init'] ]['gs_form_laboral_habitos_mob']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_habitos_mob_script_case_init'] ]['gs_form_laboral_habitos_mob']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_habitos_mob_script_case_init'] ]['gs_form_laboral_habitos_mob']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_habitos_mob_script_case_init'] ]['gs_form_laboral_habitos_mob']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_habitos_mob_script_case_init'] ]['gs_form_laboral_habitos_mob']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_habitos_mob_script_case_init'] ]['gs_form_laboral_habitos_mob']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_habitos_mob_script_case_init'] ]['gs_form_laboral_habitos_mob']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_habitos_mob_script_case_init'] ]['gs_form_laboral_habitos_mob']['embutida_liga_qtd_reg'] = '10';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_habitos_mob_script_case_init'] ]['gs_form_laboral_habitos_mob']['embutida_liga_tp_pag'] = 'parcial';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_habitos_mob_script_case_init'] ]['gs_form_laboral_habitos_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_habitos_mob_script_case_init'] ]['gs_form_laboral_habitos_mob']['foreign_key']['consulta'] = $this->nmgp_dados_form['consulta'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_habitos_mob_script_case_init'] ]['gs_form_laboral_habitos_mob']['foreign_key']['control'] = $this->nmgp_dados_form['control'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_habitos_mob_script_case_init'] ]['gs_form_laboral_habitos_mob']['where_filter'] = "consulta = " . $this->nmgp_dados_form['consulta'] . " AND control = " . $this->nmgp_dados_form['control'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_habitos_mob_script_case_init'] ]['gs_form_laboral_habitos_mob']['where_detal']  = "consulta = " . $this->nmgp_dados_form['consulta'] . " AND control = " . $this->nmgp_dados_form['control'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_habitos_mob_script_case_init'] ]['gs_form_consulta_laboral_mob']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_habitos_mob_script_case_init'] ]['gs_form_laboral_habitos_mob']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'gs_form_consulta_laboral_mob_empty.htm' : $this->Ini->link_gs_form_laboral_habitos_mob_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y';
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_habitos_mob_script_case_init'] ]['gs_form_laboral_habitos_mob'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_habitos_mob_script_case_init'] ]['gs_form_laboral_habitos'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_detalle_habitos']) && 'nmsc_iframe_liga_gs_form_laboral_habitos_mob' != $this->Ini->sc_lig_target['C_@scinf_detalle_habitos'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_detalle_habitos'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['gs_form_laboral_habitos_mob_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_detalle_habitos'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_gs_form_laboral_habitos_mob"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="100" width="100%" name="nmsc_iframe_liga_gs_form_laboral_habitos_mob"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_detalle_habitos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_detalle_habitos_text"></span></td></tr></table></td></tr></table> </TD>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['run_iframe'] != "R")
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['run_iframe'] != "R")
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
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['run_iframe'] != "F") { if ('parcial' == $this->form_paginacao) {?><script>summary_atualiza(<?php echo ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['reg_start'] + 1). ", " . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['reg_qtd'] . ", " . ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['total'] + 1)?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['run_iframe'] != "F") { if ('total' == $this->form_paginacao) {?><script>summary_atualiza(1, <?php echo $this->sc_max_reg . ", " . $this->sc_max_reg?>);</script><?php }} ?>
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
  $nm_sc_blocos_da_pag = array(0,1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17);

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
  $nm_sc_blocos_da_pag = array(0,1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17);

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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("gs_form_consulta_laboral_mob");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("gs_form_consulta_laboral_mob");
 parent.scAjaxDetailHeight("gs_form_consulta_laboral_mob", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("gs_form_consulta_laboral_mob", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("gs_form_consulta_laboral_mob", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['sc_modal'])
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
	function scBtnFn_boton_acci() {
		if ($("#sc_boton_acci_top").length && $("#sc_boton_acci_top").is(":visible")) {
			sc_btn_boton_acci()
			 return;
		}
	}
	function scBtnFn_boton_enfe() {
		if ($("#sc_boton_enfe_top").length && $("#sc_boton_enfe_top").is(":visible")) {
			sc_btn_boton_enfe()
			 return;
		}
	}
	function scBtnFn_boton_acti() {
		if ($("#sc_boton_acti_top").length && $("#sc_boton_acti_top").is(":visible")) {
			sc_btn_boton_acti()
			 return;
		}
	}
	function scBtnFn_boton_habi() {
		if ($("#sc_boton_habi_top").length && $("#sc_boton_habi_top").is(":visible")) {
			sc_btn_boton_habi()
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
$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_laboral_mob']['buttonStatus'] = $this->nmgp_botoes;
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
