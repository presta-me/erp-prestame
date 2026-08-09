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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmi_title'] . " Mantenimiento"); } else { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmu_title'] . " Mantenimiento"); } ?></TITLE>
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
.css_read_off_ingreso button {
	background-color: transparent;
	border: 0;
	padding: 0
}
.css_read_off_salida button {
	background-color: transparent;
	border: 0;
	padding: 0
}
.css_read_off_fecha_creacion button {
	background-color: transparent;
	border: 0;
	padding: 0
}
.css_read_off_fecha_actualizacion button {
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['embutida_pdf']))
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
<?php
   include_once("../_lib/css/" . $this->Ini->str_schema_all . "_tab.php");
 }
?>
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>form_flota_taller_mantenimientos/form_flota_taller_mantenimientos_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("form_flota_taller_mantenimientos_mob_sajax_js.php");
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
     if (F_name == "falla_id")
     {
        $('select[name="falla_id"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('select[name="falla_id"]').addClass("scFormInputDisabled");
        }
        else {
            $('select[name="falla_id"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "vehiculo_kilometraje")
     {
        $('input[name="vehiculo_kilometraje"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="vehiculo_kilometraje"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="vehiculo_kilometraje"]').removeClass("scFormInputDisabled");
        }
     }
  }
 } // nm_field_disabled
<?php

include_once('form_flota_taller_mantenimientos_mob_jquery.php');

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
    if ("hidden_bloco_1" == block_id) {
      scAjaxDetailHeight("form_flota_taller_orden_trabajo", "330");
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


  $(".sc-ui-autocomp-vehiculo_id", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "vehiculo_id" != sId ? sId.substr(11) : "";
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
    url: "form_flota_taller_mantenimientos_mob.php",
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
      nmgp_parms: "NM_ajax_opcao?#?autocomp_vehiculo_id",
      script_case_init: document.F2.script_case_init.value
     }
     return query;
    }
   }
  }).on("change", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("change");
  }).on("select2:open", function(e) {
   var sId = $(this).attr("id").substr(6), sRow = "vehiculo_id" != sId ? sId.substr(11) : "";
   sc_form_flota_taller_mantenimientos_mob_vehiculo_id_onfocus("id_sc_field_" + sId, sRow);
  }).on("select2:close", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("blur");
  }).on("select2:select", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).val(e.params.data.id);
  });

  $(".sc-ui-autocomp-conductor_id", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "conductor_id" != sId ? sId.substr(12) : "";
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
    url: "form_flota_taller_mantenimientos_mob.php",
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
      nmgp_parms: "NM_ajax_opcao?#?autocomp_conductor_id",
      script_case_init: document.F2.script_case_init.value
     }
     return query;
    }
   }
  }).on("change", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("change");
  }).on("select2:open", function(e) {
   var sId = $(this).attr("id").substr(6), sRow = "conductor_id" != sId ? sId.substr(12) : "";
   sc_form_flota_taller_mantenimientos_mob_conductor_id_onfocus("id_sc_field_" + sId, sRow);
  }).on("select2:close", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("blur");
  }).on("select2:select", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).val(e.params.data.id);
  });

  $(".sc-ui-autocomp-mecanico_id", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "mecanico_id" != sId ? sId.substr(11) : "";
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
    url: "form_flota_taller_mantenimientos_mob.php",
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
      nmgp_parms: "NM_ajax_opcao?#?autocomp_mecanico_id",
      script_case_init: document.F2.script_case_init.value
     }
     return query;
    }
   }
  }).on("change", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("change");
  }).on("select2:open", function(e) {
   var sId = $(this).attr("id").substr(6), sRow = "mecanico_id" != sId ? sId.substr(11) : "";
   sc_form_flota_taller_mantenimientos_mob_mecanico_id_onfocus("id_sc_field_" + sId, sRow);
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
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['recarga'];
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
    $remove_border = '';
    $vertical_center = '';
?>
<body class="scFormPage" style="<?php echo $remove_margin . $str_iframe_body . $vertical_center; ?>">
<?php

if (isset($_SESSION['scriptcase']['form_flota_taller_mantenimientos']['error_buffer']) && '' != $_SESSION['scriptcase']['form_flota_taller_mantenimientos']['error_buffer'])
{
    echo $_SESSION['scriptcase']['form_flota_taller_mantenimientos']['error_buffer'];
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
 include_once("form_flota_taller_mantenimientos_mob_js0.php");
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
               action="form_flota_taller_mantenimientos_mob.php" 
               target="_self">
<input type="hidden" name="nmgp_url_saida" value="">
<?php
if ('novo' == $this->nmgp_opcao || 'incluir' == $this->nmgp_opcao)
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['insert_validation'] = md5(time() . rand(1, 99999));
?>
<input type="hidden" name="nmgp_ins_valid" value="<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['insert_validation']; ?>">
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
<input type="hidden" name="_sc_force_mobile" id="sc-id-mobile-control" value="" />
<?php
$_SESSION['scriptcase']['error_span_title']['form_flota_taller_mantenimientos_mob'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['form_flota_taller_mantenimientos_mob'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['dashboard_info']['maximized']))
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
        	<td id="lin1_col1" class="scFormHeaderFont"><span><?php if ($this->nmgp_opcao == "novo") { echo "" . $this->Ini->Nm_lang['lang_othr_frmi_title'] . " Mantenimiento"; } else { echo "" . $this->Ini->Nm_lang['lang_othr_frmu_title'] . " Mantenimiento"; } ?></span></td>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['run_iframe'] != "R")
{
    $NM_btn = false;
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['delete'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bexcluir", "scBtnFn_sys_format_exc()", "scBtnFn_sys_format_exc()", "sc_b_del_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-6", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['reabrir_ot'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "reabrir_ot", "scBtnFn_reabrir_ot()", "scBtnFn_reabrir_ot()", "sc_reabrir_ot_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
?> 
     </td> 
     <td nowrap align="center" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['new'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bnovo", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_new_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-7", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!$this->Embutida_call || $this->sc_evento == "novo" || $this->sc_evento == "insert" || $this->sc_evento == "incluir")) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bincluir", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_ins_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-8", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['update'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "balterar", "scBtnFn_sys_format_alt()", "scBtnFn_sys_format_alt()", "sc_b_upd_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-9", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['cerrar_ot'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "cerrar_ot", "scBtnFn_cerrar_ot()", "scBtnFn_cerrar_ot()", "sc_cerrar_ot_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
?> 
     </td> 
     <td nowrap align="right" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
        $sCondStyle = ($this->nmgp_botoes['volver'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "volver", "scBtnFn_volver()", "scBtnFn_volver()", "sc_volver_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    if (isset($this->NMSC_modal) && $this->NMSC_modal == "ok") {
        $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai_modal()", "scBtnFn_sys_format_sai_modal()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-10", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['empty_filter'] = true;
       }
  }
?>
<script type="text/javascript">
var pag_ativa = "form_flota_taller_mantenimientos_mob_form0";
</script>
<ul class="scTabLine sc-ui-page-tab-line">
<?php
    $this->tabCssClass = array(
        'form_flota_taller_mantenimientos_mob_form0' => array(
            'title' => "INFORMACIÓN GENERAL",
            'class' => $nmgp_num_form == "form_flota_taller_mantenimientos_mob_form0" ? "scTabActive" : "scTabInactive",
        ),
        'form_flota_taller_mantenimientos_mob_form1' => array(
            'title' => "ORDEN DE TRABAJO",
            'class' => $nmgp_num_form == "form_flota_taller_mantenimientos_mob_form1" ? "scTabActive" : "scTabInactive",
        ),
        'form_flota_taller_mantenimientos_mob_form2' => array(
            'title' => "REVISIÓN GENERAL PARA ENTREGA",
            'class' => $nmgp_num_form == "form_flota_taller_mantenimientos_mob_form2" ? "scTabActive" : "scTabInactive",
        ),
    );
        if (!empty($this->Ini->nm_hidden_pages)) {
                foreach ($this->Ini->nm_hidden_pages as $pageName => $pageStatus) {
                        if ('INFORMACIÓN GENERAL' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_flota_taller_mantenimientos_mob_form0']['class'] = 'scTabInactive';
                        }
                        if ('ORDEN DE TRABAJO' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_flota_taller_mantenimientos_mob_form1']['class'] = 'scTabInactive';
                        }
                        if ('REVISIÓN GENERAL PARA ENTREGA' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_flota_taller_mantenimientos_mob_form2']['class'] = 'scTabInactive';
                        }
                }
                $displayingPage = false;
                foreach ($this->tabCssClass as $pageInfo) {
                        if ('scTabActive' == $pageInfo['class']) {
                                $displayingPage = true;
                                break;
                        }
                }
                if (!$displayingPage) {
                        foreach ($this->tabCssClass as $pageForm => $pageInfo) {
                                if (!isset($this->Ini->nm_hidden_pages[ $pageInfo['title'] ]) || 'off' != $this->Ini->nm_hidden_pages[ $pageInfo['title'] ]) {
                                        $this->tabCssClass[$pageForm]['class'] = 'scTabActive';
                                        break;
                                }
                        }
                }
        }
?>
<?php
    $css_celula = $this->tabCssClass["form_flota_taller_mantenimientos_mob_form0"]['class'];
?>
   <li id="id_form_flota_taller_mantenimientos_mob_form0" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_flota_taller_mantenimientos_mob_form0')">
     INFORMACIÓN GENERAL
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_flota_taller_mantenimientos_mob_form1"]['class'];
?>
   <li id="id_form_flota_taller_mantenimientos_mob_form1" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_flota_taller_mantenimientos_mob_form1')">
     ORDEN DE TRABAJO
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_flota_taller_mantenimientos_mob_form2"]['class'];
?>
   <li id="id_form_flota_taller_mantenimientos_mob_form2" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_flota_taller_mantenimientos_mob_form2')">
     REVISIÓN GENERAL PARA ENTREGA
    </a>
   </li>
</ul>
<div style='clear:both'></div>
</td></tr> 
<tr><td style="padding: 0px">
<div id="form_flota_taller_mantenimientos_mob_form0" style='display: none; width: 1px; height: 0px; overflow: scroll'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_0"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_0" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['id']))
           {
               $this->nmgp_cmp_readonly['id'] = 'on';
           }
?>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['id']))
    {
        $this->nm_new_label['id'] = "#";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $id = $this->id;
   $sStyleHidden_id = '';
   if (isset($this->nmgp_cmp_hidden['id']) && $this->nmgp_cmp_hidden['id'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['id']);
       $sStyleHidden_id = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_id = 'display: none;';
   $sStyleReadInp_id = '';
   if (/*($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir") || */(isset($this->nmgp_cmp_readonly["id"]) &&  $this->nmgp_cmp_readonly["id"] == "on"))
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['id']);
       $sStyleReadLab_id = '';
       $sStyleReadInp_id = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['id']) && $this->nmgp_cmp_hidden['id'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="id" value="<?php echo $this->form_encode_input($id) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php if ((isset($this->Embutida_form) && $this->Embutida_form) || ($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir")) { ?>

    <TD class="scFormDataOdd css_id_line" id="hidden_field_data_id" style="<?php echo $sStyleHidden_id; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_id_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_id_label" style=""><span id="id_label_id"><?php echo $this->nm_new_label['id']; ?></span></span><br><span id="id_read_on_id" class="css_id_line" style="<?php echo $sStyleReadLab_id; ?>"><?php echo $this->form_format_readonly("id", $this->form_encode_input($this->id)); ?></span><span id="id_read_off_id" class="css_read_off_id" style="<?php echo $sStyleReadInp_id; ?>"><input type="hidden" name="id" value="<?php echo $this->form_encode_input($id) . "\">"?><span id="id_ajax_label_id"><?php echo nl2br($id); ?></span>
</span></span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_id_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_id_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }
      else
      {
         $sc_hidden_no--;
      }
?>
<?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['falla_id']))
   {
       $this->nm_new_label['falla_id'] = "Falla";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $falla_id = $this->falla_id;
   $sStyleHidden_falla_id = '';
   if (isset($this->nmgp_cmp_hidden['falla_id']) && $this->nmgp_cmp_hidden['falla_id'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['falla_id']);
       $sStyleHidden_falla_id = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_falla_id = 'display: none;';
   $sStyleReadInp_falla_id = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['falla_id']) && $this->nmgp_cmp_readonly['falla_id'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['falla_id']);
       $sStyleReadLab_falla_id = '';
       $sStyleReadInp_falla_id = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['falla_id']) && $this->nmgp_cmp_hidden['falla_id'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="falla_id" value="<?php echo $this->form_encode_input($this->falla_id) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_falla_id_line" id="hidden_field_data_falla_id" style="<?php echo $sStyleHidden_falla_id; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_falla_id_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_falla_id_label" style=""><span id="id_label_falla_id"><?php echo $this->nm_new_label['falla_id']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['php_cmp_required']['falla_id']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['php_cmp_required']['falla_id'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["falla_id"]) &&  $this->nmgp_cmp_readonly["falla_id"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_falla_id']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_falla_id'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_falla_id']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_falla_id'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_falla_id']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_falla_id'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_falla_id']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_falla_id'] = array(); 
    }

   $old_value_id = $this->id;
   $old_value_vehiculo_id = $this->vehiculo_id;
   $old_value_vehiculo_kilometraje = $this->vehiculo_kilometraje;
   $old_value_ingreso = $this->ingreso;
   $old_value_ingreso_hora = $this->ingreso_hora;
   $old_value_salida = $this->salida;
   $old_value_salida_hora = $this->salida_hora;
   $old_value_conductor_id = $this->conductor_id;
   $old_value_mecanico_id = $this->mecanico_id;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_id = $this->id;
   $unformatted_value_vehiculo_id = $this->vehiculo_id;
   $unformatted_value_vehiculo_kilometraje = $this->vehiculo_kilometraje;
   $unformatted_value_ingreso = $this->ingreso;
   $unformatted_value_ingreso_hora = $this->ingreso_hora;
   $unformatted_value_salida = $this->salida;
   $unformatted_value_salida_hora = $this->salida_hora;
   $unformatted_value_conductor_id = $this->conductor_id;
   $unformatted_value_mecanico_id = $this->mecanico_id;

   $nm_comando = "SELECT id, CONCAT(titulo, ' (', periodicidad, ' km)') FROM flota_taller_fallas  ORDER BY titulo";

   $this->id = $old_value_id;
   $this->vehiculo_id = $old_value_vehiculo_id;
   $this->vehiculo_kilometraje = $old_value_vehiculo_kilometraje;
   $this->ingreso = $old_value_ingreso;
   $this->ingreso_hora = $old_value_ingreso_hora;
   $this->salida = $old_value_salida;
   $this->salida_hora = $old_value_salida_hora;
   $this->conductor_id = $old_value_conductor_id;
   $this->mecanico_id = $old_value_mecanico_id;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_falla_id'][] = $rs->fields[0];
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
   $falla_id_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->falla_id_1))
          {
              foreach ($this->falla_id_1 as $tmp_falla_id)
              {
                  if (trim($tmp_falla_id) === trim($cadaselect[1])) { $falla_id_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->falla_id) === trim($cadaselect[1])) { $falla_id_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="falla_id" value="<?php echo $this->form_encode_input($falla_id) . "\">" . $falla_id_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_falla_id();
   $x = 0 ; 
   $falla_id_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->falla_id_1))
          {
              foreach ($this->falla_id_1 as $tmp_falla_id)
              {
                  if (trim($tmp_falla_id) === trim($cadaselect[1])) { $falla_id_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->falla_id) === trim($cadaselect[1])) { $falla_id_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($falla_id_look))
          {
              $falla_id_look = $this->falla_id;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_falla_id\" class=\"css_falla_id_line\" style=\"" .  $sStyleReadLab_falla_id . "\">" . $this->form_format_readonly("falla_id", $this->form_encode_input($falla_id_look)) . "</span><span id=\"id_read_off_falla_id\" class=\"css_read_off_falla_id" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_falla_id . "\">";
   echo " <span id=\"idAjaxSelect_falla_id\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_falla_id_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_falla_id\" name=\"falla_id\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_falla_id'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;","Elija una opción") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->falla_id) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->falla_id)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_falla_id_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_falla_id_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['vehiculo_id']))
    {
        $this->nm_new_label['vehiculo_id'] = "Vehículo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $vehiculo_id = $this->vehiculo_id;
   $sStyleHidden_vehiculo_id = '';
   if (isset($this->nmgp_cmp_hidden['vehiculo_id']) && $this->nmgp_cmp_hidden['vehiculo_id'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['vehiculo_id']);
       $sStyleHidden_vehiculo_id = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_vehiculo_id = 'display: none;';
   $sStyleReadInp_vehiculo_id = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['vehiculo_id']) && $this->nmgp_cmp_readonly['vehiculo_id'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['vehiculo_id']);
       $sStyleReadLab_vehiculo_id = '';
       $sStyleReadInp_vehiculo_id = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['vehiculo_id']) && $this->nmgp_cmp_hidden['vehiculo_id'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="vehiculo_id" value="<?php echo $this->form_encode_input($vehiculo_id) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_vehiculo_id_line" id="hidden_field_data_vehiculo_id" style="<?php echo $sStyleHidden_vehiculo_id; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_vehiculo_id_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_vehiculo_id_label" style=""><span id="id_label_vehiculo_id"><?php echo $this->nm_new_label['vehiculo_id']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['php_cmp_required']['vehiculo_id']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['php_cmp_required']['vehiculo_id'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["vehiculo_id"]) &&  $this->nmgp_cmp_readonly["vehiculo_id"] == "on") { 

 ?>
<input type="hidden" name="vehiculo_id" value="<?php echo $this->form_encode_input($vehiculo_id) . "\">" . $vehiculo_id . ""; ?>
<?php } else { ?>

<?php
$aRecData['vehiculo_id'] = $this->vehiculo_id;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_vehiculo_id']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_vehiculo_id'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_vehiculo_id']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_vehiculo_id'] = array(); 
    }

   $old_value_id = $this->id;
   $old_value_vehiculo_id = $this->vehiculo_id;
   $old_value_vehiculo_kilometraje = $this->vehiculo_kilometraje;
   $old_value_ingreso = $this->ingreso;
   $old_value_ingreso_hora = $this->ingreso_hora;
   $old_value_salida = $this->salida;
   $old_value_salida_hora = $this->salida_hora;
   $old_value_conductor_id = $this->conductor_id;
   $old_value_mecanico_id = $this->mecanico_id;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("vehiculo_id");

   $unformatted_value_id = $this->id;
   $unformatted_value_vehiculo_id = $this->vehiculo_id;
   $unformatted_value_vehiculo_kilometraje = $this->vehiculo_kilometraje;
   $unformatted_value_ingreso = $this->ingreso;
   $unformatted_value_ingreso_hora = $this->ingreso_hora;
   $unformatted_value_salida = $this->salida;
   $unformatted_value_salida_hora = $this->salida_hora;
   $unformatted_value_conductor_id = $this->conductor_id;
   $unformatted_value_mecanico_id = $this->mecanico_id;

   $nm_comando = "SELECT id_vehiculo, placa FROM vehiculos WHERE (1 " . $_SESSION['busqueda'] . ") AND id_vehiculo = " . substr($this->Db->qstr($this->vehiculo_id), 1, -1) . " ORDER BY placa";

   $this->id = $old_value_id;
   $this->vehiculo_id = $old_value_vehiculo_id;
   $this->vehiculo_kilometraje = $old_value_vehiculo_kilometraje;
   $this->ingreso = $old_value_ingreso;
   $this->ingreso_hora = $old_value_ingreso_hora;
   $this->salida = $old_value_salida;
   $this->salida_hora = $old_value_salida_hora;
   $this->conductor_id = $old_value_conductor_id;
   $this->mecanico_id = $old_value_mecanico_id;

   if ('' != $this->vehiculo_id)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_vehiculo_id'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_vehiculo_id])) ? $aLookup[0][$unformatted_value_vehiculo_id] : $this->vehiculo_id;
$vehiculo_id_look = (isset($aLookup[0][$unformatted_value_vehiculo_id])) ? $aLookup[0][$unformatted_value_vehiculo_id] : $this->vehiculo_id;
?>
<span id="id_read_on_vehiculo_id" class="sc-ui-readonly-vehiculo_id css_vehiculo_id_line" style="<?php echo $sStyleReadLab_vehiculo_id; ?>"><?php echo $this->form_format_readonly("vehiculo_id", str_replace("<", "&lt;", $vehiculo_id_look)); ?></span><span id="id_read_off_vehiculo_id" class="css_read_off_vehiculo_id<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_vehiculo_id; ?>">
 <input class="sc-js-input scFormObjectOdd css_vehiculo_id_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_vehiculo_id" type=text name="vehiculo_id" value="<?php echo $this->form_encode_input($vehiculo_id) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['vehiculo_id']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['vehiculo_id']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['vehiculo_id']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['vehiculo_id'] = $this->vehiculo_id;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_vehiculo_id']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_vehiculo_id'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_vehiculo_id']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_vehiculo_id'] = array(); 
    }

   $old_value_id = $this->id;
   $old_value_vehiculo_id = $this->vehiculo_id;
   $old_value_vehiculo_kilometraje = $this->vehiculo_kilometraje;
   $old_value_ingreso = $this->ingreso;
   $old_value_ingreso_hora = $this->ingreso_hora;
   $old_value_salida = $this->salida;
   $old_value_salida_hora = $this->salida_hora;
   $old_value_conductor_id = $this->conductor_id;
   $old_value_mecanico_id = $this->mecanico_id;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("vehiculo_id");

   $unformatted_value_id = $this->id;
   $unformatted_value_vehiculo_id = $this->vehiculo_id;
   $unformatted_value_vehiculo_kilometraje = $this->vehiculo_kilometraje;
   $unformatted_value_ingreso = $this->ingreso;
   $unformatted_value_ingreso_hora = $this->ingreso_hora;
   $unformatted_value_salida = $this->salida;
   $unformatted_value_salida_hora = $this->salida_hora;
   $unformatted_value_conductor_id = $this->conductor_id;
   $unformatted_value_mecanico_id = $this->mecanico_id;

   $nm_comando = "SELECT id_vehiculo, placa FROM vehiculos WHERE (1 " . $_SESSION['busqueda'] . ") AND id_vehiculo = " . substr($this->Db->qstr($this->vehiculo_id), 1, -1) . " ORDER BY placa";

   $this->id = $old_value_id;
   $this->vehiculo_id = $old_value_vehiculo_id;
   $this->vehiculo_kilometraje = $old_value_vehiculo_kilometraje;
   $this->ingreso = $old_value_ingreso;
   $this->ingreso_hora = $old_value_ingreso_hora;
   $this->salida = $old_value_salida;
   $this->salida_hora = $old_value_salida_hora;
   $this->conductor_id = $old_value_conductor_id;
   $this->mecanico_id = $old_value_mecanico_id;

   if ('' != $this->vehiculo_id)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_vehiculo_id'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_vehiculo_id])) ? $aLookup[0][$unformatted_value_vehiculo_id] : '';
$vehiculo_id_look = (isset($aLookup[0][$unformatted_value_vehiculo_id])) ? $aLookup[0][$unformatted_value_vehiculo_id] : '';
?>
<select id="id_ac_vehiculo_id" class="scFormObjectOdd sc-ui-autocomp-vehiculo_id css_vehiculo_id_obj"><?php if ('' != $unformatted_value_vehiculo_id) { ?><option value="<?php echo $unformatted_value_vehiculo_id ?>" selected><?php echo $sAutocompValue ?></option><?php } ?></select></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_vehiculo_id_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_vehiculo_id_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['vehiculo_kilometraje']))
    {
        $this->nm_new_label['vehiculo_kilometraje'] = "Kilometraje del vehículo ";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $vehiculo_kilometraje = $this->vehiculo_kilometraje;
   $sStyleHidden_vehiculo_kilometraje = '';
   if (isset($this->nmgp_cmp_hidden['vehiculo_kilometraje']) && $this->nmgp_cmp_hidden['vehiculo_kilometraje'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['vehiculo_kilometraje']);
       $sStyleHidden_vehiculo_kilometraje = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_vehiculo_kilometraje = 'display: none;';
   $sStyleReadInp_vehiculo_kilometraje = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['vehiculo_kilometraje']) && $this->nmgp_cmp_readonly['vehiculo_kilometraje'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['vehiculo_kilometraje']);
       $sStyleReadLab_vehiculo_kilometraje = '';
       $sStyleReadInp_vehiculo_kilometraje = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['vehiculo_kilometraje']) && $this->nmgp_cmp_hidden['vehiculo_kilometraje'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="vehiculo_kilometraje" value="<?php echo $this->form_encode_input($vehiculo_kilometraje) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_vehiculo_kilometraje_line" id="hidden_field_data_vehiculo_kilometraje" style="<?php echo $sStyleHidden_vehiculo_kilometraje; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_vehiculo_kilometraje_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_vehiculo_kilometraje_label" style=""><span id="id_label_vehiculo_kilometraje"><?php echo $this->nm_new_label['vehiculo_kilometraje']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['php_cmp_required']['vehiculo_kilometraje']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['php_cmp_required']['vehiculo_kilometraje'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["vehiculo_kilometraje"]) &&  $this->nmgp_cmp_readonly["vehiculo_kilometraje"] == "on") { 

 ?>
<input type="hidden" name="vehiculo_kilometraje" value="<?php echo $this->form_encode_input($vehiculo_kilometraje) . "\">" . $vehiculo_kilometraje . ""; ?>
<?php } else { ?>
<span id="id_read_on_vehiculo_kilometraje" class="sc-ui-readonly-vehiculo_kilometraje css_vehiculo_kilometraje_line" style="<?php echo $sStyleReadLab_vehiculo_kilometraje; ?>"><?php echo $this->form_format_readonly("vehiculo_kilometraje", $this->form_encode_input($this->vehiculo_kilometraje)); ?></span><span id="id_read_off_vehiculo_kilometraje" class="css_read_off_vehiculo_kilometraje<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_vehiculo_kilometraje; ?>">
 <input class="sc-js-input scFormObjectOdd css_vehiculo_kilometraje_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_vehiculo_kilometraje" type=text name="vehiculo_kilometraje" value="<?php echo $this->form_encode_input($vehiculo_kilometraje) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['vehiculo_kilometraje']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['vehiculo_kilometraje']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['vehiculo_kilometraje']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_vehiculo_kilometraje_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_vehiculo_kilometraje_text"></span></td></tr></table></td></tr></table> </TD>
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
        $this->nm_new_label['ingreso'] = "Fecha / Hora de ingreso ";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $old_dt_ingreso = $this->ingreso;
   if (strlen($this->ingreso_hora) > 8 ) {$this->ingreso_hora = substr($this->ingreso_hora, 0, 8);}
   $this->ingreso .= ' ' . $this->ingreso_hora;
   $this->ingreso  = trim($this->ingreso);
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

    <TD class="scFormDataOdd css_ingreso_line" id="hidden_field_data_ingreso" style="<?php echo $sStyleHidden_ingreso; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ingreso_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ingreso_label" style=""><span id="id_label_ingreso"><?php echo $this->nm_new_label['ingreso']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['php_cmp_required']['ingreso']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['php_cmp_required']['ingreso'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ingreso"]) &&  $this->nmgp_cmp_readonly["ingreso"] == "on") { 

 ?>
<input type="hidden" name="ingreso" value="<?php echo $this->form_encode_input($ingreso) . "\">" . $ingreso . ""; ?>
<?php } else { ?>
<span id="id_read_on_ingreso" class="sc-ui-readonly-ingreso css_ingreso_line" style="<?php echo $sStyleReadLab_ingreso; ?>"><?php echo $this->form_format_readonly("ingreso", $this->form_encode_input($ingreso)); ?></span><span id="id_read_off_ingreso" class="css_read_off_ingreso<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_ingreso; ?>"><?php
$tmp_form_data = $this->field_config['ingreso']['date_format'];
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

 <input class="sc-js-input scFormObjectOdd css_ingreso_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_ingreso" type=text name="ingreso" value="<?php echo $this->form_encode_input($ingreso) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=18"; } ?> alt="{datatype: 'datetime', dateSep: '<?php echo $this->field_config['ingreso']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['ingreso']['date_format']; ?>', timeSep: '<?php echo $this->field_config['ingreso']['time_sep']; ?>', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ingreso_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ingreso_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>
<?php
   $this->ingreso = $old_dt_ingreso;
?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['salida']))
    {
        $this->nm_new_label['salida'] = "Fecha / Hora de salida";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $old_dt_salida = $this->salida;
   if (strlen($this->salida_hora) > 8 ) {$this->salida_hora = substr($this->salida_hora, 0, 8);}
   $this->salida .= ' ' . $this->salida_hora;
   $this->salida  = trim($this->salida);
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

    <TD class="scFormDataOdd css_salida_line" id="hidden_field_data_salida" style="<?php echo $sStyleHidden_salida; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_salida_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_salida_label" style=""><span id="id_label_salida"><?php echo $this->nm_new_label['salida']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["salida"]) &&  $this->nmgp_cmp_readonly["salida"] == "on") { 

 ?>
<input type="hidden" name="salida" value="<?php echo $this->form_encode_input($salida) . "\">" . $salida . ""; ?>
<?php } else { ?>
<span id="id_read_on_salida" class="sc-ui-readonly-salida css_salida_line" style="<?php echo $sStyleReadLab_salida; ?>"><?php echo $this->form_format_readonly("salida", $this->form_encode_input($salida)); ?></span><span id="id_read_off_salida" class="css_read_off_salida<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_salida; ?>"><?php
$tmp_form_data = $this->field_config['salida']['date_format'];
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

 <input class="sc-js-input scFormObjectOdd css_salida_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_salida" type=text name="salida" value="<?php echo $this->form_encode_input($salida) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=18"; } ?> alt="{datatype: 'datetime', dateSep: '<?php echo $this->field_config['salida']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['salida']['date_format']; ?>', timeSep: '<?php echo $this->field_config['salida']['time_sep']; ?>', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_salida_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_salida_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>
<?php
   $this->salida = $old_dt_salida;
?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['conductor_id']))
    {
        $this->nm_new_label['conductor_id'] = "Conductor";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $conductor_id = $this->conductor_id;
   $sStyleHidden_conductor_id = '';
   if (isset($this->nmgp_cmp_hidden['conductor_id']) && $this->nmgp_cmp_hidden['conductor_id'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['conductor_id']);
       $sStyleHidden_conductor_id = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_conductor_id = 'display: none;';
   $sStyleReadInp_conductor_id = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['conductor_id']) && $this->nmgp_cmp_readonly['conductor_id'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['conductor_id']);
       $sStyleReadLab_conductor_id = '';
       $sStyleReadInp_conductor_id = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['conductor_id']) && $this->nmgp_cmp_hidden['conductor_id'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="conductor_id" value="<?php echo $this->form_encode_input($conductor_id) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_conductor_id_line" id="hidden_field_data_conductor_id" style="<?php echo $sStyleHidden_conductor_id; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_conductor_id_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_conductor_id_label" style=""><span id="id_label_conductor_id"><?php echo $this->nm_new_label['conductor_id']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["conductor_id"]) &&  $this->nmgp_cmp_readonly["conductor_id"] == "on") { 

 ?>
<input type="hidden" name="conductor_id" value="<?php echo $this->form_encode_input($conductor_id) . "\">" . $conductor_id . ""; ?>
<?php } else { ?>

<?php
$aRecData['conductor_id'] = $this->conductor_id;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_conductor_id']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_conductor_id'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_conductor_id']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_conductor_id'] = array(); 
    }

   $old_value_id = $this->id;
   $old_value_vehiculo_id = $this->vehiculo_id;
   $old_value_vehiculo_kilometraje = $this->vehiculo_kilometraje;
   $old_value_ingreso = $this->ingreso;
   $old_value_ingreso_hora = $this->ingreso_hora;
   $old_value_salida = $this->salida;
   $old_value_salida_hora = $this->salida_hora;
   $old_value_conductor_id = $this->conductor_id;
   $old_value_mecanico_id = $this->mecanico_id;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("conductor_id");

   $unformatted_value_id = $this->id;
   $unformatted_value_vehiculo_id = $this->vehiculo_id;
   $unformatted_value_vehiculo_kilometraje = $this->vehiculo_kilometraje;
   $unformatted_value_ingreso = $this->ingreso;
   $unformatted_value_ingreso_hora = $this->ingreso_hora;
   $unformatted_value_salida = $this->salida;
   $unformatted_value_salida_hora = $this->salida_hora;
   $unformatted_value_conductor_id = $this->conductor_id;
   $unformatted_value_mecanico_id = $this->mecanico_id;

   $nm_comando = "SELECT id_cliente, CONCAT(identificacion, ' - ', primer_nom, ' ', primer_apell) FROM clientes WHERE (act_inac = 0 AND conductor = 1) AND id_cliente = " . substr($this->Db->qstr($this->conductor_id), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";

   $this->id = $old_value_id;
   $this->vehiculo_id = $old_value_vehiculo_id;
   $this->vehiculo_kilometraje = $old_value_vehiculo_kilometraje;
   $this->ingreso = $old_value_ingreso;
   $this->ingreso_hora = $old_value_ingreso_hora;
   $this->salida = $old_value_salida;
   $this->salida_hora = $old_value_salida_hora;
   $this->conductor_id = $old_value_conductor_id;
   $this->mecanico_id = $old_value_mecanico_id;

   if ('' != $this->conductor_id)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_conductor_id'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_conductor_id])) ? $aLookup[0][$unformatted_value_conductor_id] : $this->conductor_id;
$conductor_id_look = (isset($aLookup[0][$unformatted_value_conductor_id])) ? $aLookup[0][$unformatted_value_conductor_id] : $this->conductor_id;
?>
<span id="id_read_on_conductor_id" class="sc-ui-readonly-conductor_id css_conductor_id_line" style="<?php echo $sStyleReadLab_conductor_id; ?>"><?php echo $this->form_format_readonly("conductor_id", str_replace("<", "&lt;", $conductor_id_look)); ?></span><span id="id_read_off_conductor_id" class="css_read_off_conductor_id<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_conductor_id; ?>">
 <input class="sc-js-input scFormObjectOdd css_conductor_id_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_conductor_id" type=text name="conductor_id" value="<?php echo $this->form_encode_input($conductor_id) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['conductor_id']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['conductor_id']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['conductor_id']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['conductor_id'] = $this->conductor_id;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_conductor_id']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_conductor_id'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_conductor_id']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_conductor_id'] = array(); 
    }

   $old_value_id = $this->id;
   $old_value_vehiculo_id = $this->vehiculo_id;
   $old_value_vehiculo_kilometraje = $this->vehiculo_kilometraje;
   $old_value_ingreso = $this->ingreso;
   $old_value_ingreso_hora = $this->ingreso_hora;
   $old_value_salida = $this->salida;
   $old_value_salida_hora = $this->salida_hora;
   $old_value_conductor_id = $this->conductor_id;
   $old_value_mecanico_id = $this->mecanico_id;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("conductor_id");

   $unformatted_value_id = $this->id;
   $unformatted_value_vehiculo_id = $this->vehiculo_id;
   $unformatted_value_vehiculo_kilometraje = $this->vehiculo_kilometraje;
   $unformatted_value_ingreso = $this->ingreso;
   $unformatted_value_ingreso_hora = $this->ingreso_hora;
   $unformatted_value_salida = $this->salida;
   $unformatted_value_salida_hora = $this->salida_hora;
   $unformatted_value_conductor_id = $this->conductor_id;
   $unformatted_value_mecanico_id = $this->mecanico_id;

   $nm_comando = "SELECT id_cliente, CONCAT(identificacion, ' - ', primer_nom, ' ', primer_apell) FROM clientes WHERE (act_inac = 0 AND conductor = 1) AND id_cliente = " . substr($this->Db->qstr($this->conductor_id), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";

   $this->id = $old_value_id;
   $this->vehiculo_id = $old_value_vehiculo_id;
   $this->vehiculo_kilometraje = $old_value_vehiculo_kilometraje;
   $this->ingreso = $old_value_ingreso;
   $this->ingreso_hora = $old_value_ingreso_hora;
   $this->salida = $old_value_salida;
   $this->salida_hora = $old_value_salida_hora;
   $this->conductor_id = $old_value_conductor_id;
   $this->mecanico_id = $old_value_mecanico_id;

   if ('' != $this->conductor_id)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_conductor_id'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_conductor_id])) ? $aLookup[0][$unformatted_value_conductor_id] : '';
$conductor_id_look = (isset($aLookup[0][$unformatted_value_conductor_id])) ? $aLookup[0][$unformatted_value_conductor_id] : '';
?>
<select id="id_ac_conductor_id" class="scFormObjectOdd sc-ui-autocomp-conductor_id css_conductor_id_obj"><?php if ('' != $unformatted_value_conductor_id) { ?><option value="<?php echo $unformatted_value_conductor_id ?>" selected><?php echo $sAutocompValue ?></option><?php } ?></select></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_conductor_id_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_conductor_id_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['mecanico_id']))
    {
        $this->nm_new_label['mecanico_id'] = "Mecanico asignado";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $mecanico_id = $this->mecanico_id;
   $sStyleHidden_mecanico_id = '';
   if (isset($this->nmgp_cmp_hidden['mecanico_id']) && $this->nmgp_cmp_hidden['mecanico_id'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['mecanico_id']);
       $sStyleHidden_mecanico_id = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_mecanico_id = 'display: none;';
   $sStyleReadInp_mecanico_id = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['mecanico_id']) && $this->nmgp_cmp_readonly['mecanico_id'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['mecanico_id']);
       $sStyleReadLab_mecanico_id = '';
       $sStyleReadInp_mecanico_id = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['mecanico_id']) && $this->nmgp_cmp_hidden['mecanico_id'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="mecanico_id" value="<?php echo $this->form_encode_input($mecanico_id) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_mecanico_id_line" id="hidden_field_data_mecanico_id" style="<?php echo $sStyleHidden_mecanico_id; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_mecanico_id_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_mecanico_id_label" style=""><span id="id_label_mecanico_id"><?php echo $this->nm_new_label['mecanico_id']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["mecanico_id"]) &&  $this->nmgp_cmp_readonly["mecanico_id"] == "on") { 

 ?>
<input type="hidden" name="mecanico_id" value="<?php echo $this->form_encode_input($mecanico_id) . "\">" . $mecanico_id . ""; ?>
<?php } else { ?>

<?php
$aRecData['mecanico_id'] = $this->mecanico_id;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_mecanico_id']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_mecanico_id'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_mecanico_id']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_mecanico_id'] = array(); 
    }

   $old_value_id = $this->id;
   $old_value_vehiculo_id = $this->vehiculo_id;
   $old_value_vehiculo_kilometraje = $this->vehiculo_kilometraje;
   $old_value_ingreso = $this->ingreso;
   $old_value_ingreso_hora = $this->ingreso_hora;
   $old_value_salida = $this->salida;
   $old_value_salida_hora = $this->salida_hora;
   $old_value_conductor_id = $this->conductor_id;
   $old_value_mecanico_id = $this->mecanico_id;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("mecanico_id");

   $unformatted_value_id = $this->id;
   $unformatted_value_vehiculo_id = $this->vehiculo_id;
   $unformatted_value_vehiculo_kilometraje = $this->vehiculo_kilometraje;
   $unformatted_value_ingreso = $this->ingreso;
   $unformatted_value_ingreso_hora = $this->ingreso_hora;
   $unformatted_value_salida = $this->salida;
   $unformatted_value_salida_hora = $this->salida_hora;
   $unformatted_value_conductor_id = $this->conductor_id;
   $unformatted_value_mecanico_id = $this->mecanico_id;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_t, id_empleado + ' ' + primer_nombre + ' ' + primer_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->mecanico_id), 1, -1) . " ORDER BY id_empleado, ' ', primer_nombre, ' ', primer_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_t, concat(id_empleado, ' ', primer_nombre, ' ', primer_apellido) FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->mecanico_id), 1, -1) . " ORDER BY id_empleado, ' ', primer_nombre, ' ', primer_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_t, id_empleado&' '&primer_nombre&' '&primer_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->mecanico_id), 1, -1) . " ORDER BY id_empleado, ' ', primer_nombre, ' ', primer_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_t, id_empleado||' '||primer_nombre||' '||primer_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->mecanico_id), 1, -1) . " ORDER BY id_empleado, ' ', primer_nombre, ' ', primer_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_t, id_empleado + ' ' + primer_nombre + ' ' + primer_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->mecanico_id), 1, -1) . " ORDER BY id_empleado, ' ', primer_nombre, ' ', primer_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_t, id_empleado||' '||primer_nombre||' '||primer_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->mecanico_id), 1, -1) . " ORDER BY id_empleado, ' ', primer_nombre, ' ', primer_apellido";
   }
   else
   {
       $nm_comando = "SELECT id_t, id_empleado||' '||primer_nombre||' '||primer_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->mecanico_id), 1, -1) . " ORDER BY id_empleado, ' ', primer_nombre, ' ', primer_apellido";
   }

   $this->id = $old_value_id;
   $this->vehiculo_id = $old_value_vehiculo_id;
   $this->vehiculo_kilometraje = $old_value_vehiculo_kilometraje;
   $this->ingreso = $old_value_ingreso;
   $this->ingreso_hora = $old_value_ingreso_hora;
   $this->salida = $old_value_salida;
   $this->salida_hora = $old_value_salida_hora;
   $this->conductor_id = $old_value_conductor_id;
   $this->mecanico_id = $old_value_mecanico_id;

   if ('' != $this->mecanico_id && '' != $this->mecanico_id && '' != $this->mecanico_id && '' != $this->mecanico_id && '' != $this->mecanico_id && '' != $this->mecanico_id && '' != $this->mecanico_id)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_mecanico_id'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_mecanico_id])) ? $aLookup[0][$unformatted_value_mecanico_id] : $this->mecanico_id;
$mecanico_id_look = (isset($aLookup[0][$unformatted_value_mecanico_id])) ? $aLookup[0][$unformatted_value_mecanico_id] : $this->mecanico_id;
?>
<span id="id_read_on_mecanico_id" class="sc-ui-readonly-mecanico_id css_mecanico_id_line" style="<?php echo $sStyleReadLab_mecanico_id; ?>"><?php echo $this->form_format_readonly("mecanico_id", str_replace("<", "&lt;", $mecanico_id_look)); ?></span><span id="id_read_off_mecanico_id" class="css_read_off_mecanico_id<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_mecanico_id; ?>">
 <input class="sc-js-input scFormObjectOdd css_mecanico_id_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_mecanico_id" type=text name="mecanico_id" value="<?php echo $this->form_encode_input($mecanico_id) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['mecanico_id']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['mecanico_id']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['mecanico_id']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['mecanico_id'] = $this->mecanico_id;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_mecanico_id']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_mecanico_id'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_mecanico_id']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_mecanico_id'] = array(); 
    }

   $old_value_id = $this->id;
   $old_value_vehiculo_id = $this->vehiculo_id;
   $old_value_vehiculo_kilometraje = $this->vehiculo_kilometraje;
   $old_value_ingreso = $this->ingreso;
   $old_value_ingreso_hora = $this->ingreso_hora;
   $old_value_salida = $this->salida;
   $old_value_salida_hora = $this->salida_hora;
   $old_value_conductor_id = $this->conductor_id;
   $old_value_mecanico_id = $this->mecanico_id;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("mecanico_id");

   $unformatted_value_id = $this->id;
   $unformatted_value_vehiculo_id = $this->vehiculo_id;
   $unformatted_value_vehiculo_kilometraje = $this->vehiculo_kilometraje;
   $unformatted_value_ingreso = $this->ingreso;
   $unformatted_value_ingreso_hora = $this->ingreso_hora;
   $unformatted_value_salida = $this->salida;
   $unformatted_value_salida_hora = $this->salida_hora;
   $unformatted_value_conductor_id = $this->conductor_id;
   $unformatted_value_mecanico_id = $this->mecanico_id;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_t, id_empleado + ' ' + primer_nombre + ' ' + primer_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->mecanico_id), 1, -1) . " ORDER BY id_empleado, ' ', primer_nombre, ' ', primer_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_t, concat(id_empleado, ' ', primer_nombre, ' ', primer_apellido) FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->mecanico_id), 1, -1) . " ORDER BY id_empleado, ' ', primer_nombre, ' ', primer_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_t, id_empleado&' '&primer_nombre&' '&primer_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->mecanico_id), 1, -1) . " ORDER BY id_empleado, ' ', primer_nombre, ' ', primer_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_t, id_empleado||' '||primer_nombre||' '||primer_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->mecanico_id), 1, -1) . " ORDER BY id_empleado, ' ', primer_nombre, ' ', primer_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_t, id_empleado + ' ' + primer_nombre + ' ' + primer_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->mecanico_id), 1, -1) . " ORDER BY id_empleado, ' ', primer_nombre, ' ', primer_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_t, id_empleado||' '||primer_nombre||' '||primer_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->mecanico_id), 1, -1) . " ORDER BY id_empleado, ' ', primer_nombre, ' ', primer_apellido";
   }
   else
   {
       $nm_comando = "SELECT id_t, id_empleado||' '||primer_nombre||' '||primer_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->mecanico_id), 1, -1) . " ORDER BY id_empleado, ' ', primer_nombre, ' ', primer_apellido";
   }

   $this->id = $old_value_id;
   $this->vehiculo_id = $old_value_vehiculo_id;
   $this->vehiculo_kilometraje = $old_value_vehiculo_kilometraje;
   $this->ingreso = $old_value_ingreso;
   $this->ingreso_hora = $old_value_ingreso_hora;
   $this->salida = $old_value_salida;
   $this->salida_hora = $old_value_salida_hora;
   $this->conductor_id = $old_value_conductor_id;
   $this->mecanico_id = $old_value_mecanico_id;

   if ('' != $this->mecanico_id && '' != $this->mecanico_id && '' != $this->mecanico_id && '' != $this->mecanico_id && '' != $this->mecanico_id && '' != $this->mecanico_id && '' != $this->mecanico_id)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_mecanico_id'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_mecanico_id])) ? $aLookup[0][$unformatted_value_mecanico_id] : '';
$mecanico_id_look = (isset($aLookup[0][$unformatted_value_mecanico_id])) ? $aLookup[0][$unformatted_value_mecanico_id] : '';
?>
<select id="id_ac_mecanico_id" class="scFormObjectOdd sc-ui-autocomp-mecanico_id css_mecanico_id_obj"><?php if ('' != $unformatted_value_mecanico_id) { ?><option value="<?php echo $unformatted_value_mecanico_id ?>" selected><?php echo $sAutocompValue ?></option><?php } ?></select></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_mecanico_id_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_mecanico_id_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
