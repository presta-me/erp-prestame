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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmi_titl'] . ""); } else { echo strip_tags("Libro Auxiliar"); } ?></TITLE>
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
.css_read_off_fecha_ini button {
	background-color: transparent;
	border: 0;
	padding: 0
}
.css_read_off_fecha_fin button {
	background-color: transparent;
	border: 0;
	padding: 0
}
</style>
<?php
}
?>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>scInput.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.scInput.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.scInput2.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.fieldSelection.js"></SCRIPT>
 <?php
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>control_libro_aux/control_libro_aux_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("control_libro_aux_mob_sajax_js.php");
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

include_once('control_libro_aux_mob_jquery.php');

?>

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


  $(".sc-ui-autocomp-cuenta_ini", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "cuenta_ini" != sId ? sId.substr(10) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_control_libro_aux_mob_event_cuenta_ini_onchange) { do_ajax_control_libro_aux_mob_event_cuenta_ini_onchange(sRow); }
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
   minLength: 4,
   source: function (request, response) {
    $.ajax({
     url: "control_libro_aux_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_cuenta_ini",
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
    var sId = $(this).attr("id").substr(6), sRow = 'cuenta_ini' != sId ? sId.substr(10) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'cuenta_ini' != sId ? sId.substr(10) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_cuenta_ini", elem).on("focus", function() {
    $("#id_sc_field_cuenta_ini").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_cuenta_ini").trigger("blur");
  });

  $(".sc-ui-autocomp-terceroo", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "terceroo" != sId ? sId.substr(8) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_control_libro_aux_mob_event_terceroo_onchange) { do_ajax_control_libro_aux_mob_event_terceroo_onchange(sRow); }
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
     url: "control_libro_aux_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_terceroo",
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
    var sId = $(this).attr("id").substr(6), sRow = 'terceroo' != sId ? sId.substr(8) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'terceroo' != sId ? sId.substr(8) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_terceroo", elem).on("focus", function() {
    $("#id_sc_field_terceroo").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_terceroo").trigger("blur");
  });

  $(".sc-ui-autocomp-doc", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "doc" != sId ? sId.substr(3) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_control_libro_aux_mob_event_doc_onchange) { do_ajax_control_libro_aux_mob_event_doc_onchange(sRow); }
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
     url: "control_libro_aux_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_doc",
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
    var sId = $(this).attr("id").substr(6), sRow = 'doc' != sId ? sId.substr(3) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'doc' != sId ? sId.substr(3) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_doc", elem).on("focus", function() {
    $("#id_sc_field_doc").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_doc").trigger("blur");
  });
}
</script>
</HEAD>
<?php
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['recarga'];
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
    $remove_border = '';
    $vertical_center = '';
?>
<body class="scFormPage" style="<?php echo $remove_margin . $str_iframe_body . $vertical_center; ?>">
<?php

if (isset($_SESSION['scriptcase']['control_libro_aux']['error_buffer']) && '' != $_SESSION['scriptcase']['control_libro_aux']['error_buffer'])
{
    echo $_SESSION['scriptcase']['control_libro_aux']['error_buffer'];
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
 include_once("control_libro_aux_mob_js0.php");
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
               action="control_libro_aux_mob.php" 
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
$_SESSION['scriptcase']['error_span_title']['control_libro_aux_mob'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['control_libro_aux_mob'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
<table id="main_table_form"  align="center" cellpadding=0 cellspacing=0  width="33%">
 <tr>
  <td>
  <div class="scFormBorder" style="<?php echo (isset($remove_border) ? $remove_border : ''); ?>">
   <table width='100%' cellspacing=0 cellpadding=0>
<?php
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['dashboard_info']['maximized']))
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
        	<td id="lin1_col1" class="scFormHeaderFont"><span><?php if ($this->nmgp_opcao == "novo") { echo "" . $this->Ini->Nm_lang['lang_othr_frmi_titl'] . ""; } else { echo "Libro Auxiliar"; } ?></span></td>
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['empty_filter'] = true;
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
    if (!isset($this->nm_new_label['nom']))
    {
        $this->nm_new_label['nom'] = "Fecha &nbsp;";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $nom = $this->nom;
   $sStyleHidden_nom = '';
   if (isset($this->nmgp_cmp_hidden['nom']) && $this->nmgp_cmp_hidden['nom'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['nom']);
       $sStyleHidden_nom = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_nom = 'display: none;';
   $sStyleReadInp_nom = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['nom']) && $this->nmgp_cmp_readonly['nom'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['nom']);
       $sStyleReadLab_nom = '';
       $sStyleReadInp_nom = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['nom']) && $this->nmgp_cmp_hidden['nom'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="nom" value="<?php echo $this->form_encode_input($nom) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_nom_line" id="hidden_field_data_nom" style="<?php echo $sStyleHidden_nom; ?>"> <span class="scFormLabelOddFormat css_nom_label" style=""><span id="id_label_nom"><?php echo $this->nm_new_label['nom']; ?></span></span><br><input type="hidden" name="nom" value="<?php echo $this->form_encode_input($nom); ?>"><span id="id_ajax_label_nom"><?php echo nl2br($nom); ?></span>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_nom_dumb = ('' == $sStyleHidden_nom) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_nom_dumb" style="<?php echo $sStyleHidden_nom_dumb; ?>"></TD>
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
   if (!isset($this->nm_new_label['cond']))
   {
       $this->nm_new_label['cond'] = "";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cond = $this->cond;
   $sStyleHidden_cond = '';
   if (isset($this->nmgp_cmp_hidden['cond']) && $this->nmgp_cmp_hidden['cond'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cond']);
       $sStyleHidden_cond = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cond = 'display: none;';
   $sStyleReadInp_cond = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cond']) && $this->nmgp_cmp_readonly['cond'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cond']);
       $sStyleReadLab_cond = '';
       $sStyleReadInp_cond = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cond']) && $this->nmgp_cmp_hidden['cond'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="cond" value="<?php echo $this->form_encode_input($this->cond) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cond_line" id="hidden_field_data_cond" style="<?php echo $sStyleHidden_cond; ?>"> <span class="scFormLabelOddFormat css_cond_label" style=""><span id="id_label_cond"><?php echo $this->nm_new_label['cond']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cond"]) &&  $this->nmgp_cmp_readonly["cond"] == "on") { 

$cond_look = "";
 if ($this->cond == "1") { $cond_look .= "Exactamente Igual" ;} 
 if ($this->cond == "2") { $cond_look .= "Entre" ;} 
 if (empty($cond_look)) { $cond_look = $this->cond; }
?>
<input type="hidden" name="cond" value="<?php echo $this->form_encode_input($cond) . "\">" . $cond_look . ""; ?>
<?php } else { ?>
<?php

$cond_look = "";
 if ($this->cond == "1") { $cond_look .= "Exactamente Igual" ;} 
 if ($this->cond == "2") { $cond_look .= "Entre" ;} 
 if (empty($cond_look)) { $cond_look = $this->cond; }
?>
<span id="id_read_on_cond" class="css_cond_line"  style="<?php echo $sStyleReadLab_cond; ?>"><?php echo $this->form_format_readonly("cond", $this->form_encode_input($cond_look)); ?></span><span id="id_read_off_cond" class="css_read_off_cond<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_cond; ?>">
 <span id="idAjaxSelect_cond" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOdd css_cond_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_cond" name="cond" size="1" alt="{type: 'select', enterTab: false}">
 <option  value="1" <?php  if ($this->cond == "1") { echo " selected" ;} ?>>Exactamente Igual</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_cond'][] = '1'; ?>
 <option  value="2" <?php  if ($this->cond == "2") { echo " selected" ;} ?>>Entre</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_cond'][] = '2'; ?>
 </select></span>
</span><?php  }?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_cond_dumb = ('' == $sStyleHidden_cond) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_cond_dumb" style="<?php echo $sStyleHidden_cond_dumb; ?>"></TD>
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
    if (!isset($this->nm_new_label['fecha_ini']))
    {
        $this->nm_new_label['fecha_ini'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fecha_ini = $this->fecha_ini;
   $sStyleHidden_fecha_ini = '';
   if (isset($this->nmgp_cmp_hidden['fecha_ini']) && $this->nmgp_cmp_hidden['fecha_ini'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fecha_ini']);
       $sStyleHidden_fecha_ini = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fecha_ini = 'display: none;';
   $sStyleReadInp_fecha_ini = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fecha_ini']) && $this->nmgp_cmp_readonly['fecha_ini'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fecha_ini']);
       $sStyleReadLab_fecha_ini = '';
       $sStyleReadInp_fecha_ini = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fecha_ini']) && $this->nmgp_cmp_hidden['fecha_ini'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fecha_ini" value="<?php echo $this->form_encode_input($fecha_ini) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fecha_ini_line" id="hidden_field_data_fecha_ini" style="<?php echo $sStyleHidden_fecha_ini; ?>"> <span class="scFormLabelOddFormat css_fecha_ini_label" style=""><span id="id_label_fecha_ini"><?php echo $this->nm_new_label['fecha_ini']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fecha_ini"]) &&  $this->nmgp_cmp_readonly["fecha_ini"] == "on") { 

 ?>
<input type="hidden" name="fecha_ini" value="<?php echo $this->form_encode_input($fecha_ini) . "\">" . $fecha_ini . ""; ?>
<?php } else { ?>
<span id="id_read_on_fecha_ini" class="sc-ui-readonly-fecha_ini css_fecha_ini_line" style="<?php echo $sStyleReadLab_fecha_ini; ?>"><?php echo $this->form_format_readonly("fecha_ini", $this->form_encode_input($fecha_ini)); ?></span><span id="id_read_off_fecha_ini" class="css_read_off_fecha_ini<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fecha_ini; ?>"><?php
$tmp_form_data = $this->field_config['fecha_ini']['date_format'];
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

 <input class="sc-js-input scFormObjectOdd css_fecha_ini_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_fecha_ini" type=text name="fecha_ini" value="<?php echo $this->form_encode_input($fecha_ini) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fecha_ini']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fecha_ini']['date_format']; ?>', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span>
</span><?php } ?>
 </TD>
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
        $this->nm_new_label['fecha_fin'] = "";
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

    <TD class="scFormDataOdd css_fecha_fin_line" id="hidden_field_data_fecha_fin" style="<?php echo $sStyleHidden_fecha_fin; ?>"> <span class="scFormLabelOddFormat css_fecha_fin_label" style=""><span id="id_label_fecha_fin"><?php echo $this->nm_new_label['fecha_fin']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fecha_fin"]) &&  $this->nmgp_cmp_readonly["fecha_fin"] == "on") { 

 ?>
<input type="hidden" name="fecha_fin" value="<?php echo $this->form_encode_input($fecha_fin) . "\">" . $fecha_fin . ""; ?>
<?php } else { ?>
<span id="id_read_on_fecha_fin" class="sc-ui-readonly-fecha_fin css_fecha_fin_line" style="<?php echo $sStyleReadLab_fecha_fin; ?>"><?php echo $this->form_format_readonly("fecha_fin", $this->form_encode_input($fecha_fin)); ?></span><span id="id_read_off_fecha_fin" class="css_read_off_fecha_fin<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fecha_fin; ?>"><?php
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
<?php
$miniCalendarButton = $this->jqueryButtonText('calendar');
if ('scButton_' == substr($miniCalendarButton[1], 0, 9)) {
    $miniCalendarButton[1] = substr($miniCalendarButton[1], 9);
}
?>
<span class='trigger-picker-<?php echo $miniCalendarButton[1]; ?>' style='display: inherit; width: 100%'>

 <input class="sc-js-input scFormObjectOdd css_fecha_fin_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_fecha_fin" type=text name="fecha_fin" value="<?php echo $this->form_encode_input($fecha_fin) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fecha_fin']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fecha_fin']['date_format']; ?>', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span>
</span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_fecha_fin_dumb = ('' == $sStyleHidden_fecha_fin) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_fecha_fin_dumb" style="<?php echo $sStyleHidden_fecha_fin_dumb; ?>"></TD>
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
    if (!isset($this->nm_new_label['nom2']))
    {
        $this->nm_new_label['nom2'] = "Cuenta";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $nom2 = $this->nom2;
   $sStyleHidden_nom2 = '';
   if (isset($this->nmgp_cmp_hidden['nom2']) && $this->nmgp_cmp_hidden['nom2'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['nom2']);
       $sStyleHidden_nom2 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_nom2 = 'display: none;';
   $sStyleReadInp_nom2 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['nom2']) && $this->nmgp_cmp_readonly['nom2'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['nom2']);
       $sStyleReadLab_nom2 = '';
       $sStyleReadInp_nom2 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['nom2']) && $this->nmgp_cmp_hidden['nom2'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="nom2" value="<?php echo $this->form_encode_input($nom2) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_nom2_line" id="hidden_field_data_nom2" style="<?php echo $sStyleHidden_nom2; ?>"> <span class="scFormLabelOddFormat css_nom2_label" style=""><span id="id_label_nom2"><?php echo $this->nm_new_label['nom2']; ?></span></span><br><input type="hidden" name="nom2" value="<?php echo $this->form_encode_input($nom2); ?>"><span id="id_ajax_label_nom2"><?php echo nl2br($nom2); ?></span>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_nom2_dumb = ('' == $sStyleHidden_nom2) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_nom2_dumb" style="<?php echo $sStyleHidden_nom2_dumb; ?>"></TD>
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
   if (!isset($this->nm_new_label['cond2']))
   {
       $this->nm_new_label['cond2'] = "";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cond2 = $this->cond2;
   $sStyleHidden_cond2 = '';
   if (isset($this->nmgp_cmp_hidden['cond2']) && $this->nmgp_cmp_hidden['cond2'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cond2']);
       $sStyleHidden_cond2 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cond2 = 'display: none;';
   $sStyleReadInp_cond2 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cond2']) && $this->nmgp_cmp_readonly['cond2'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cond2']);
       $sStyleReadLab_cond2 = '';
       $sStyleReadInp_cond2 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cond2']) && $this->nmgp_cmp_hidden['cond2'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="cond2" value="<?php echo $this->form_encode_input($this->cond2) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cond2_line" id="hidden_field_data_cond2" style="<?php echo $sStyleHidden_cond2; ?>"> <span class="scFormLabelOddFormat css_cond2_label" style=""><span id="id_label_cond2"><?php echo $this->nm_new_label['cond2']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cond2"]) &&  $this->nmgp_cmp_readonly["cond2"] == "on") { 

$cond2_look = "";
 if ($this->cond2 == "1") { $cond2_look .= "Exactamente Igual" ;} 
 if ($this->cond2 == "2") { $cond2_look .= "Entre" ;} 
 if (empty($cond2_look)) { $cond2_look = $this->cond2; }
?>
<input type="hidden" name="cond2" value="<?php echo $this->form_encode_input($cond2) . "\">" . $cond2_look . ""; ?>
<?php } else { ?>
<?php

$cond2_look = "";
 if ($this->cond2 == "1") { $cond2_look .= "Exactamente Igual" ;} 
 if ($this->cond2 == "2") { $cond2_look .= "Entre" ;} 
 if (empty($cond2_look)) { $cond2_look = $this->cond2; }
?>
<span id="id_read_on_cond2" class="css_cond2_line"  style="<?php echo $sStyleReadLab_cond2; ?>"><?php echo $this->form_format_readonly("cond2", $this->form_encode_input($cond2_look)); ?></span><span id="id_read_off_cond2" class="css_read_off_cond2<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_cond2; ?>">
 <span id="idAjaxSelect_cond2" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOdd css_cond2_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_cond2" name="cond2" size="1" alt="{type: 'select', enterTab: false}">
 <option  value="1" <?php  if ($this->cond2 == "1") { echo " selected" ;} ?>>Exactamente Igual</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_cond2'][] = '1'; ?>
 <option  value="2" <?php  if ($this->cond2 == "2") { echo " selected" ;} ?>>Entre</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_cond2'][] = '2'; ?>
 </select></span>
</span><?php  }?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_cond2_dumb = ('' == $sStyleHidden_cond2) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_cond2_dumb" style="<?php echo $sStyleHidden_cond2_dumb; ?>"></TD>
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
    if (!isset($this->nm_new_label['cuenta_ini']))
    {
        $this->nm_new_label['cuenta_ini'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cuenta_ini = $this->cuenta_ini;
   $sStyleHidden_cuenta_ini = '';
   if (isset($this->nmgp_cmp_hidden['cuenta_ini']) && $this->nmgp_cmp_hidden['cuenta_ini'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cuenta_ini']);
       $sStyleHidden_cuenta_ini = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cuenta_ini = 'display: none;';
   $sStyleReadInp_cuenta_ini = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cuenta_ini']) && $this->nmgp_cmp_readonly['cuenta_ini'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cuenta_ini']);
       $sStyleReadLab_cuenta_ini = '';
       $sStyleReadInp_cuenta_ini = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cuenta_ini']) && $this->nmgp_cmp_hidden['cuenta_ini'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cuenta_ini" value="<?php echo $this->form_encode_input($cuenta_ini) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cuenta_ini_line" id="hidden_field_data_cuenta_ini" style="<?php echo $sStyleHidden_cuenta_ini; ?>"> <span class="scFormLabelOddFormat css_cuenta_ini_label" style=""><span id="id_label_cuenta_ini"><?php echo $this->nm_new_label['cuenta_ini']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cuenta_ini"]) &&  $this->nmgp_cmp_readonly["cuenta_ini"] == "on") { 

 ?>
<input type="hidden" name="cuenta_ini" value="<?php echo $this->form_encode_input($cuenta_ini) . "\">" . $cuenta_ini . ""; ?>
<?php } else { ?>

<?php
$aRecData['cuenta_ini'] = $this->cuenta_ini;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_cuenta_ini']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_cuenta_ini'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_cuenta_ini']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_cuenta_ini'] = array(); 
    }

   $old_value_fecha_ini = $this->fecha_ini;
   $old_value_fecha_fin = $this->fecha_fin;
   $old_value_terceroo = $this->terceroo;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_ini = $this->fecha_ini;
   $unformatted_value_fecha_fin = $this->fecha_fin;
   $unformatted_value_terceroo = $this->terceroo;

   $nm_comando = "SELECT cuenta, concat(cuenta,' ',descripcion) FROM puc WHERE (cuenta_cmp='') AND cuenta = '" . substr($this->Db->qstr($this->cuenta_ini), 1, -1) . "' ORDER BY cuenta";

   $this->fecha_ini = $old_value_fecha_ini;
   $this->fecha_fin = $old_value_fecha_fin;
   $this->terceroo = $old_value_terceroo;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array($rs->fields[0] => $rs->fields[1]);
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_cuenta_ini'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$this->cuenta_ini])) ? $aLookup[0][$this->cuenta_ini] : $this->cuenta_ini;
$cuenta_ini_look = (isset($aLookup[0][$this->cuenta_ini])) ? $aLookup[0][$this->cuenta_ini] : $this->cuenta_ini;
?>
<span id="id_read_on_cuenta_ini" class="sc-ui-readonly-cuenta_ini css_cuenta_ini_line" style="<?php echo $sStyleReadLab_cuenta_ini; ?>"><?php echo $this->form_format_readonly("cuenta_ini", str_replace("<", "&lt;", $cuenta_ini_look)); ?></span><span id="id_read_off_cuenta_ini" class="css_read_off_cuenta_ini<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cuenta_ini; ?>">
 <input class="sc-js-input scFormObjectOdd css_cuenta_ini_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_cuenta_ini" type=text name="cuenta_ini" value="<?php echo $this->form_encode_input($cuenta_ini) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=12"; } ?> maxlength=9 style="display: none" alt="{datatype: 'text', maxLength: 9, allowedChars: '<?php echo $this->allowedCharsCharset("0123456789") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['cuenta_ini'] = $this->cuenta_ini;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_cuenta_ini']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_cuenta_ini'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_cuenta_ini']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_cuenta_ini'] = array(); 
    }

   $old_value_fecha_ini = $this->fecha_ini;
   $old_value_fecha_fin = $this->fecha_fin;
   $old_value_terceroo = $this->terceroo;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_ini = $this->fecha_ini;
   $unformatted_value_fecha_fin = $this->fecha_fin;
   $unformatted_value_terceroo = $this->terceroo;

   $nm_comando = "SELECT cuenta, concat(cuenta,' ',descripcion) FROM puc WHERE (cuenta_cmp='') AND cuenta = '" . substr($this->Db->qstr($this->cuenta_ini), 1, -1) . "' ORDER BY cuenta";

   $this->fecha_ini = $old_value_fecha_ini;
   $this->fecha_fin = $old_value_fecha_fin;
   $this->terceroo = $old_value_terceroo;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array($rs->fields[0] => $rs->fields[1]);
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_cuenta_ini'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$this->cuenta_ini])) ? $aLookup[0][$this->cuenta_ini] : '';
$cuenta_ini_look = (isset($aLookup[0][$this->cuenta_ini])) ? $aLookup[0][$this->cuenta_ini] : '';
?>
<input type="text" id="id_ac_cuenta_ini" name="cuenta_ini_autocomp" class="scFormObjectOdd sc-ui-autocomp-cuenta_ini css_cuenta_ini_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="12" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'text', maxLength: 9, allowedChars: '<?php echo $this->allowedCharsCharset("0123456789") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cuenta_fin']))
    {
        $this->nm_new_label['cuenta_fin'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cuenta_fin = $this->cuenta_fin;
   $sStyleHidden_cuenta_fin = '';
   if (isset($this->nmgp_cmp_hidden['cuenta_fin']) && $this->nmgp_cmp_hidden['cuenta_fin'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cuenta_fin']);
       $sStyleHidden_cuenta_fin = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cuenta_fin = 'display: none;';
   $sStyleReadInp_cuenta_fin = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cuenta_fin']) && $this->nmgp_cmp_readonly['cuenta_fin'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cuenta_fin']);
       $sStyleReadLab_cuenta_fin = '';
       $sStyleReadInp_cuenta_fin = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cuenta_fin']) && $this->nmgp_cmp_hidden['cuenta_fin'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cuenta_fin" value="<?php echo $this->form_encode_input($cuenta_fin) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cuenta_fin_line" id="hidden_field_data_cuenta_fin" style="<?php echo $sStyleHidden_cuenta_fin; ?>"> <span class="scFormLabelOddFormat css_cuenta_fin_label" style=""><span id="id_label_cuenta_fin"><?php echo $this->nm_new_label['cuenta_fin']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cuenta_fin"]) &&  $this->nmgp_cmp_readonly["cuenta_fin"] == "on") { 

 ?>
<input type="hidden" name="cuenta_fin" value="<?php echo $this->form_encode_input($cuenta_fin) . "\">" . $cuenta_fin . ""; ?>
<?php } else { ?>
<span id="id_read_on_cuenta_fin" class="sc-ui-readonly-cuenta_fin css_cuenta_fin_line" style="<?php echo $sStyleReadLab_cuenta_fin; ?>"><?php echo $this->form_format_readonly("cuenta_fin", $this->form_encode_input($this->cuenta_fin)); ?></span><span id="id_read_off_cuenta_fin" class="css_read_off_cuenta_fin<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cuenta_fin; ?>">
 <input class="sc-js-input scFormObjectOdd css_cuenta_fin_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_cuenta_fin" type=text name="cuenta_fin" value="<?php echo $this->form_encode_input($cuenta_fin) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=12"; } ?> maxlength=9 alt="{datatype: 'text', maxLength: 9, allowedChars: '<?php echo $this->allowedCharsCharset("0123456789") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_cuenta_fin_dumb = ('' == $sStyleHidden_cuenta_fin) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_cuenta_fin_dumb" style="<?php echo $sStyleHidden_cuenta_fin_dumb; ?>"></TD>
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
   if (!isset($this->nm_new_label['centrocostos']))
   {
       $this->nm_new_label['centrocostos'] = "Centro de Costos";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $centrocostos = $this->centrocostos;
   $sStyleHidden_centrocostos = '';
   if (isset($this->nmgp_cmp_hidden['centrocostos']) && $this->nmgp_cmp_hidden['centrocostos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['centrocostos']);
       $sStyleHidden_centrocostos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_centrocostos = 'display: none;';
   $sStyleReadInp_centrocostos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['centrocostos']) && $this->nmgp_cmp_readonly['centrocostos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['centrocostos']);
       $sStyleReadLab_centrocostos = '';
       $sStyleReadInp_centrocostos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['centrocostos']) && $this->nmgp_cmp_hidden['centrocostos'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="centrocostos" value="<?php echo $this->form_encode_input($this->centrocostos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_centrocostos_line" id="hidden_field_data_centrocostos" style="<?php echo $sStyleHidden_centrocostos; ?>"> <span class="scFormLabelOddFormat css_centrocostos_label" style=""><span id="id_label_centrocostos"><?php echo $this->nm_new_label['centrocostos']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["centrocostos"]) &&  $this->nmgp_cmp_readonly["centrocostos"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_centrocostos']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_centrocostos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_centrocostos']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_centrocostos'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_centrocostos']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_centrocostos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_centrocostos']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_centrocostos'] = array(); 
    }

   $old_value_fecha_ini = $this->fecha_ini;
   $old_value_fecha_fin = $this->fecha_fin;
   $old_value_terceroo = $this->terceroo;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_ini = $this->fecha_ini;
   $unformatted_value_fecha_fin = $this->fecha_fin;
   $unformatted_value_terceroo = $this->terceroo;

   $nm_comando = "SELECT codigoempresa, razonsocial  FROM centrocostos ORDER BY razonsocial";

   $this->fecha_ini = $old_value_fecha_ini;
   $this->fecha_fin = $old_value_fecha_fin;
   $this->terceroo = $old_value_terceroo;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_centrocostos'][] = $rs->fields[0];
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
   $centrocostos_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->centrocostos_1))
          {
              foreach ($this->centrocostos_1 as $tmp_centrocostos)
              {
                  if (trim($tmp_centrocostos) === trim($cadaselect[1])) { $centrocostos_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->centrocostos) === trim($cadaselect[1])) { $centrocostos_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="centrocostos" value="<?php echo $this->form_encode_input($centrocostos) . "\">" . $centrocostos_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_centrocostos();
   $x = 0 ; 
   $centrocostos_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->centrocostos_1))
          {
              foreach ($this->centrocostos_1 as $tmp_centrocostos)
              {
                  if (trim($tmp_centrocostos) === trim($cadaselect[1])) { $centrocostos_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->centrocostos) === trim($cadaselect[1])) { $centrocostos_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($centrocostos_look))
          {
              $centrocostos_look = $this->centrocostos;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_centrocostos\" class=\"css_centrocostos_line\" style=\"" .  $sStyleReadLab_centrocostos . "\">" . $this->form_format_readonly("centrocostos", $this->form_encode_input($centrocostos_look)) . "</span><span id=\"id_read_off_centrocostos\" class=\"css_read_off_centrocostos" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_centrocostos . "\">";
   echo " <span id=\"idAjaxSelect_centrocostos\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_centrocostos_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_centrocostos\" name=\"centrocostos\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_centrocostos'][] = '0'; 
   echo "  <option value=\"0\">" . str_replace("<", "&lt;","TODOS") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->centrocostos) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->centrocostos)) 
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
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['subcentt']))
   {
       $this->nm_new_label['subcentt'] = "Subcentro";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $subcentt = $this->subcentt;
   $sStyleHidden_subcentt = '';
   if (isset($this->nmgp_cmp_hidden['subcentt']) && $this->nmgp_cmp_hidden['subcentt'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['subcentt']);
       $sStyleHidden_subcentt = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_subcentt = 'display: none;';
   $sStyleReadInp_subcentt = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['subcentt']) && $this->nmgp_cmp_readonly['subcentt'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['subcentt']);
       $sStyleReadLab_subcentt = '';
       $sStyleReadInp_subcentt = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['subcentt']) && $this->nmgp_cmp_hidden['subcentt'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="subcentt" value="<?php echo $this->form_encode_input($this->subcentt) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_subcentt_line" id="hidden_field_data_subcentt" style="<?php echo $sStyleHidden_subcentt; ?>"> <span class="scFormLabelOddFormat css_subcentt_label" style=""><span id="id_label_subcentt"><?php echo $this->nm_new_label['subcentt']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["subcentt"]) &&  $this->nmgp_cmp_readonly["subcentt"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_subcentt']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_subcentt'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_subcentt']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_subcentt'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_subcentt']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_subcentt'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_subcentt']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_subcentt'] = array(); 
    }

   $old_value_fecha_ini = $this->fecha_ini;
   $old_value_fecha_fin = $this->fecha_fin;
   $old_value_terceroo = $this->terceroo;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_ini = $this->fecha_ini;
   $unformatted_value_fecha_fin = $this->fecha_fin;
   $unformatted_value_terceroo = $this->terceroo;

   $nm_comando = "SELECT id, concat(codigo,' - ',nombre)  FROM empresa_subcentrocosto  where (if($this->centrocostos = 0,id_sede,$this->centrocostos) =  id_sede) ORDER BY nombre";

   $this->fecha_ini = $old_value_fecha_ini;
   $this->fecha_fin = $old_value_fecha_fin;
   $this->terceroo = $old_value_terceroo;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_subcentt'][] = $rs->fields[0];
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
   $subcentt_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->subcentt_1))
          {
              foreach ($this->subcentt_1 as $tmp_subcentt)
              {
                  if (trim($tmp_subcentt) === trim($cadaselect[1])) { $subcentt_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->subcentt) === trim($cadaselect[1])) { $subcentt_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="subcentt" value="<?php echo $this->form_encode_input($subcentt) . "\">" . $subcentt_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_subcentt();
   $x = 0 ; 
   $subcentt_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->subcentt_1))
          {
              foreach ($this->subcentt_1 as $tmp_subcentt)
              {
                  if (trim($tmp_subcentt) === trim($cadaselect[1])) { $subcentt_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->subcentt) === trim($cadaselect[1])) { $subcentt_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($subcentt_look))
          {
              $subcentt_look = $this->subcentt;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_subcentt\" class=\"css_subcentt_line\" style=\"" .  $sStyleReadLab_subcentt . "\">" . $this->form_format_readonly("subcentt", $this->form_encode_input($subcentt_look)) . "</span><span id=\"id_read_off_subcentt\" class=\"css_read_off_subcentt" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_subcentt . "\">";
   echo " <span id=\"idAjaxSelect_subcentt\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_subcentt_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_subcentt\" name=\"subcentt\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_subcentt'][] = '0'; 
   echo "  <option value=\"0\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->subcentt) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->subcentt)) 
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
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['terceroo']))
    {
        $this->nm_new_label['terceroo'] = "Tercero";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $terceroo = $this->terceroo;
   $sStyleHidden_terceroo = '';
   if (isset($this->nmgp_cmp_hidden['terceroo']) && $this->nmgp_cmp_hidden['terceroo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['terceroo']);
       $sStyleHidden_terceroo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_terceroo = 'display: none;';
   $sStyleReadInp_terceroo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['terceroo']) && $this->nmgp_cmp_readonly['terceroo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['terceroo']);
       $sStyleReadLab_terceroo = '';
       $sStyleReadInp_terceroo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['terceroo']) && $this->nmgp_cmp_hidden['terceroo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="terceroo" value="<?php echo $this->form_encode_input($terceroo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_terceroo_line" id="hidden_field_data_terceroo" style="<?php echo $sStyleHidden_terceroo; ?>"> <span class="scFormLabelOddFormat css_terceroo_label" style=""><span id="id_label_terceroo"><?php echo $this->nm_new_label['terceroo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["terceroo"]) &&  $this->nmgp_cmp_readonly["terceroo"] == "on") { 

 ?>
<input type="hidden" name="terceroo" value="<?php echo $this->form_encode_input($terceroo) . "\">" . $terceroo . ""; ?>
<?php } else { ?>

<?php
$aRecData['terceroo'] = $this->terceroo;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_terceroo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_terceroo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_terceroo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_terceroo'] = array(); 
    }

   $old_value_fecha_ini = $this->fecha_ini;
   $old_value_fecha_fin = $this->fecha_fin;
   $old_value_terceroo = $this->terceroo;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("terceroo");

   $unformatted_value_fecha_ini = $this->fecha_ini;
   $unformatted_value_fecha_fin = $this->fecha_fin;
   $unformatted_value_terceroo = $this->terceroo;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id, identificacion + ' - ' + razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->terceroo), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id, concat(identificacion,' - ',razonsocial) FROM terceros WHERE id = " . substr($this->Db->qstr($this->terceroo), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id, identificacion&' - '&razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->terceroo), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id, identificacion||' - '||razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->terceroo), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id, identificacion + ' - ' + razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->terceroo), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id, identificacion||' - '||razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->terceroo), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   else
   {
       $nm_comando = "SELECT id, identificacion||' - '||razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->terceroo), 1, -1) . " ORDER BY identificacion, razonsocial";
   }

   $this->fecha_ini = $old_value_fecha_ini;
   $this->fecha_fin = $old_value_fecha_fin;
   $this->terceroo = $old_value_terceroo;

   if ('' != $this->terceroo && '' != $this->terceroo && '' != $this->terceroo && '' != $this->terceroo && '' != $this->terceroo && '' != $this->terceroo && '' != $this->terceroo)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_terceroo'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_terceroo])) ? $aLookup[0][$unformatted_value_terceroo] : $this->terceroo;
$terceroo_look = (isset($aLookup[0][$unformatted_value_terceroo])) ? $aLookup[0][$unformatted_value_terceroo] : $this->terceroo;
?>
<span id="id_read_on_terceroo" class="sc-ui-readonly-terceroo css_terceroo_line" style="<?php echo $sStyleReadLab_terceroo; ?>"><?php echo $this->form_format_readonly("terceroo", str_replace("<", "&lt;", $terceroo_look)); ?></span><span id="id_read_off_terceroo" class="css_read_off_terceroo<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_terceroo; ?>">
 <input class="sc-js-input scFormObjectOdd css_terceroo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_terceroo" type=text name="terceroo" value="<?php echo $this->form_encode_input($terceroo) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 20, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['terceroo']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['terceroo']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['terceroo']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['terceroo'] = $this->terceroo;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_terceroo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_terceroo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_terceroo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_terceroo'] = array(); 
    }

   $old_value_fecha_ini = $this->fecha_ini;
   $old_value_fecha_fin = $this->fecha_fin;
   $old_value_terceroo = $this->terceroo;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("terceroo");

   $unformatted_value_fecha_ini = $this->fecha_ini;
   $unformatted_value_fecha_fin = $this->fecha_fin;
   $unformatted_value_terceroo = $this->terceroo;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id, identificacion + ' - ' + razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->terceroo), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id, concat(identificacion,' - ',razonsocial) FROM terceros WHERE id = " . substr($this->Db->qstr($this->terceroo), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id, identificacion&' - '&razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->terceroo), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id, identificacion||' - '||razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->terceroo), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id, identificacion + ' - ' + razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->terceroo), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id, identificacion||' - '||razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->terceroo), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   else
   {
       $nm_comando = "SELECT id, identificacion||' - '||razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->terceroo), 1, -1) . " ORDER BY identificacion, razonsocial";
   }

   $this->fecha_ini = $old_value_fecha_ini;
   $this->fecha_fin = $old_value_fecha_fin;
   $this->terceroo = $old_value_terceroo;

   if ('' != $this->terceroo && '' != $this->terceroo && '' != $this->terceroo && '' != $this->terceroo && '' != $this->terceroo && '' != $this->terceroo && '' != $this->terceroo)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_terceroo'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_terceroo])) ? $aLookup[0][$unformatted_value_terceroo] : '';
$terceroo_look = (isset($aLookup[0][$unformatted_value_terceroo])) ? $aLookup[0][$unformatted_value_terceroo] : '';
?>
<input type="text" id="id_ac_terceroo" name="terceroo_autocomp" class="scFormObjectOdd sc-ui-autocomp-terceroo css_terceroo_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="30" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 20, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['terceroo']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['terceroo']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['terceroo']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['tipo_mov']))
   {
       $this->nm_new_label['tipo_mov'] = "Tipo Movimiento";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tipo_mov = $this->tipo_mov;
   $sStyleHidden_tipo_mov = '';
   if (isset($this->nmgp_cmp_hidden['tipo_mov']) && $this->nmgp_cmp_hidden['tipo_mov'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tipo_mov']);
       $sStyleHidden_tipo_mov = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tipo_mov = 'display: none;';
   $sStyleReadInp_tipo_mov = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tipo_mov']) && $this->nmgp_cmp_readonly['tipo_mov'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tipo_mov']);
       $sStyleReadLab_tipo_mov = '';
       $sStyleReadInp_tipo_mov = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tipo_mov']) && $this->nmgp_cmp_hidden['tipo_mov'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="tipo_mov" value="<?php echo $this->form_encode_input($this->tipo_mov) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tipo_mov_line" id="hidden_field_data_tipo_mov" style="<?php echo $sStyleHidden_tipo_mov; ?>"> <span class="scFormLabelOddFormat css_tipo_mov_label" style=""><span id="id_label_tipo_mov"><?php echo $this->nm_new_label['tipo_mov']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_mov"]) &&  $this->nmgp_cmp_readonly["tipo_mov"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_tipo_mov']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_tipo_mov'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_tipo_mov']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_tipo_mov'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_tipo_mov']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_tipo_mov'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_tipo_mov']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_tipo_mov'] = array(); 
    }

   $old_value_fecha_ini = $this->fecha_ini;
   $old_value_fecha_fin = $this->fecha_fin;
   $old_value_terceroo = $this->terceroo;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_ini = $this->fecha_ini;
   $unformatted_value_fecha_fin = $this->fecha_fin;
   $unformatted_value_terceroo = $this->terceroo;

   $nm_comando = "SELECT id, formulario  FROM tipo_formularios  ORDER BY formulario";

   $this->fecha_ini = $old_value_fecha_ini;
   $this->fecha_fin = $old_value_fecha_fin;
   $this->terceroo = $old_value_terceroo;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_tipo_mov'][] = $rs->fields[0];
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
   $tipo_mov_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tipo_mov_1))
          {
              foreach ($this->tipo_mov_1 as $tmp_tipo_mov)
              {
                  if (trim($tmp_tipo_mov) === trim($cadaselect[1])) { $tipo_mov_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tipo_mov) === trim($cadaselect[1])) { $tipo_mov_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="tipo_mov" value="<?php echo $this->form_encode_input($tipo_mov) . "\">" . $tipo_mov_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_tipo_mov();
   $x = 0 ; 
   $tipo_mov_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tipo_mov_1))
          {
              foreach ($this->tipo_mov_1 as $tmp_tipo_mov)
              {
                  if (trim($tmp_tipo_mov) === trim($cadaselect[1])) { $tipo_mov_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tipo_mov) === trim($cadaselect[1])) { $tipo_mov_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($tipo_mov_look))
          {
              $tipo_mov_look = $this->tipo_mov;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_tipo_mov\" class=\"css_tipo_mov_line\" style=\"" .  $sStyleReadLab_tipo_mov . "\">" . $this->form_format_readonly("tipo_mov", $this->form_encode_input($tipo_mov_look)) . "</span><span id=\"id_read_off_tipo_mov\" class=\"css_read_off_tipo_mov" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_tipo_mov . "\">";
   echo " <span id=\"idAjaxSelect_tipo_mov\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_tipo_mov_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_tipo_mov\" name=\"tipo_mov\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_tipo_mov'][] = '0'; 
   echo "  <option value=\"0\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->tipo_mov) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->tipo_mov)) 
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
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['doc']))
    {
        $this->nm_new_label['doc'] = "Documento";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $doc = $this->doc;
   $sStyleHidden_doc = '';
   if (isset($this->nmgp_cmp_hidden['doc']) && $this->nmgp_cmp_hidden['doc'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['doc']);
       $sStyleHidden_doc = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_doc = 'display: none;';
   $sStyleReadInp_doc = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['doc']) && $this->nmgp_cmp_readonly['doc'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['doc']);
       $sStyleReadLab_doc = '';
       $sStyleReadInp_doc = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['doc']) && $this->nmgp_cmp_hidden['doc'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="doc" value="<?php echo $this->form_encode_input($doc) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_doc_line" id="hidden_field_data_doc" style="<?php echo $sStyleHidden_doc; ?>"> <span class="scFormLabelOddFormat css_doc_label" style=""><span id="id_label_doc"><?php echo $this->nm_new_label['doc']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["doc"]) &&  $this->nmgp_cmp_readonly["doc"] == "on") { 

 ?>
<input type="hidden" name="doc" value="<?php echo $this->form_encode_input($doc) . "\">" . $doc . ""; ?>
<?php } else { ?>

<?php
$aRecData['doc'] = $this->doc;
$aLookup = array();
$sAutocompValue = (isset($aLookup[0][$this->doc])) ? $aLookup[0][$this->doc] : $this->doc;
$doc_look = (isset($aLookup[0][$this->doc])) ? $aLookup[0][$this->doc] : $this->doc;
?>
<span id="id_read_on_doc" class="sc-ui-readonly-doc css_doc_line" style="<?php echo $sStyleReadLab_doc; ?>"><?php echo $this->form_format_readonly("doc", str_replace("<", "&lt;", $doc_look)); ?></span><span id="id_read_off_doc" class="css_read_off_doc<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_doc; ?>">
 <input class="sc-js-input scFormObjectOdd css_doc_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_doc" type=text name="doc" value="<?php echo $this->form_encode_input($doc) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> maxlength=20 style="display: none" alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("abcdefghijklmnopqrstuvwxyz0123456789áéíóúàèìòùãõâêîôûäëïöüñýÿ¨´`^~ç .,") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ><input type="text" id="id_ac_doc" name="doc_autocomp" class="scFormObjectOdd sc-ui-autocomp-doc css_doc_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="30" value="<?php echo $this->form_encode_input($this->doc); ?>" alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("abcdefghijklmnopqrstuvwxyz0123456789áéíóúàèìòùãõâêîôûäëïöüñýÿ¨´`^~ç .,") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['fuente_cont']))
   {
       $this->nm_new_label['fuente_cont'] = "Fuente Contable";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fuente_cont = $this->fuente_cont;
   $sStyleHidden_fuente_cont = '';
   if (isset($this->nmgp_cmp_hidden['fuente_cont']) && $this->nmgp_cmp_hidden['fuente_cont'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fuente_cont']);
       $sStyleHidden_fuente_cont = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fuente_cont = 'display: none;';
   $sStyleReadInp_fuente_cont = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fuente_cont']) && $this->nmgp_cmp_readonly['fuente_cont'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fuente_cont']);
       $sStyleReadLab_fuente_cont = '';
       $sStyleReadInp_fuente_cont = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fuente_cont']) && $this->nmgp_cmp_hidden['fuente_cont'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="fuente_cont" value="<?php echo $this->form_encode_input($this->fuente_cont) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fuente_cont_line" id="hidden_field_data_fuente_cont" style="<?php echo $sStyleHidden_fuente_cont; ?>"> <span class="scFormLabelOddFormat css_fuente_cont_label" style=""><span id="id_label_fuente_cont"><?php echo $this->nm_new_label['fuente_cont']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fuente_cont"]) &&  $this->nmgp_cmp_readonly["fuente_cont"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_fuente_cont']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_fuente_cont'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_fuente_cont']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_fuente_cont'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_fuente_cont']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_fuente_cont'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_fuente_cont']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_fuente_cont'] = array(); 
    }

   $old_value_fecha_ini = $this->fecha_ini;
   $old_value_fecha_fin = $this->fecha_fin;
   $old_value_terceroo = $this->terceroo;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_ini = $this->fecha_ini;
   $unformatted_value_fecha_fin = $this->fecha_fin;
   $unformatted_value_terceroo = $this->terceroo;

   $nm_comando = "SELECT id, descripcion  FROM fuentes_contables  ORDER BY descripcion";

   $this->fecha_ini = $old_value_fecha_ini;
   $this->fecha_fin = $old_value_fecha_fin;
   $this->terceroo = $old_value_terceroo;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_fuente_cont'][] = $rs->fields[0];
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
   $fuente_cont_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->fuente_cont_1))
          {
              foreach ($this->fuente_cont_1 as $tmp_fuente_cont)
              {
                  if (trim($tmp_fuente_cont) === trim($cadaselect[1])) { $fuente_cont_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->fuente_cont) === trim($cadaselect[1])) { $fuente_cont_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="fuente_cont" value="<?php echo $this->form_encode_input($fuente_cont) . "\">" . $fuente_cont_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_fuente_cont();
   $x = 0 ; 
   $fuente_cont_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->fuente_cont_1))
          {
              foreach ($this->fuente_cont_1 as $tmp_fuente_cont)
              {
                  if (trim($tmp_fuente_cont) === trim($cadaselect[1])) { $fuente_cont_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->fuente_cont) === trim($cadaselect[1])) { $fuente_cont_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($fuente_cont_look))
          {
              $fuente_cont_look = $this->fuente_cont;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_fuente_cont\" class=\"css_fuente_cont_line\" style=\"" .  $sStyleReadLab_fuente_cont . "\">" . $this->form_format_readonly("fuente_cont", $this->form_encode_input($fuente_cont_look)) . "</span><span id=\"id_read_off_fuente_cont\" class=\"css_read_off_fuente_cont" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_fuente_cont . "\">";
   echo " <span id=\"idAjaxSelect_fuente_cont\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_fuente_cont_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_fuente_cont\" name=\"fuente_cont\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_fuente_cont'][] = '0'; 
   echo "  <option value=\"0\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->fuente_cont) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->fuente_cont)) 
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
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['tipo_puc']))
   {
       $this->nm_new_label['tipo_puc'] = "Tipo Contabilidad";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tipo_puc = $this->tipo_puc;
   $sStyleHidden_tipo_puc = '';
   if (isset($this->nmgp_cmp_hidden['tipo_puc']) && $this->nmgp_cmp_hidden['tipo_puc'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tipo_puc']);
       $sStyleHidden_tipo_puc = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tipo_puc = 'display: none;';
   $sStyleReadInp_tipo_puc = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tipo_puc']) && $this->nmgp_cmp_readonly['tipo_puc'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tipo_puc']);
       $sStyleReadLab_tipo_puc = '';
       $sStyleReadInp_tipo_puc = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tipo_puc']) && $this->nmgp_cmp_hidden['tipo_puc'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="tipo_puc" value="<?php echo $this->form_encode_input($this->tipo_puc) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tipo_puc_line" id="hidden_field_data_tipo_puc" style="<?php echo $sStyleHidden_tipo_puc; ?>"> <span class="scFormLabelOddFormat css_tipo_puc_label" style=""><span id="id_label_tipo_puc"><?php echo $this->nm_new_label['tipo_puc']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_puc"]) &&  $this->nmgp_cmp_readonly["tipo_puc"] == "on") { 

$tipo_puc_look = "";
 if ($this->tipo_puc == "1") { $tipo_puc_look .= "BASICO/FORENSE" ;} 
 if ($this->tipo_puc == "8") { $tipo_puc_look .= "NIFF" ;} 
 if ($this->tipo_puc == "9") { $tipo_puc_look .= "TRIBUTARIA" ;} 
 if (empty($tipo_puc_look)) { $tipo_puc_look = $this->tipo_puc; }
?>
<input type="hidden" name="tipo_puc" value="<?php echo $this->form_encode_input($tipo_puc) . "\">" . $tipo_puc_look . ""; ?>
<?php } else { ?>
<?php

$tipo_puc_look = "";
 if ($this->tipo_puc == "1") { $tipo_puc_look .= "BASICO/FORENSE" ;} 
 if ($this->tipo_puc == "8") { $tipo_puc_look .= "NIFF" ;} 
 if ($this->tipo_puc == "9") { $tipo_puc_look .= "TRIBUTARIA" ;} 
 if (empty($tipo_puc_look)) { $tipo_puc_look = $this->tipo_puc; }
?>
<span id="id_read_on_tipo_puc" class="css_tipo_puc_line"  style="<?php echo $sStyleReadLab_tipo_puc; ?>"><?php echo $this->form_format_readonly("tipo_puc", $this->form_encode_input($tipo_puc_look)); ?></span><span id="id_read_off_tipo_puc" class="css_read_off_tipo_puc<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_tipo_puc; ?>">
 <span id="idAjaxSelect_tipo_puc" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOdd css_tipo_puc_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_tipo_puc" name="tipo_puc" size="1" alt="{type: 'select', enterTab: false}">
 <option  value="1" <?php  if ($this->tipo_puc == "1") { echo " selected" ;} ?>>BASICO/FORENSE</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_tipo_puc'][] = '1'; ?>
 <option  value="8" <?php  if ($this->tipo_puc == "8") { echo " selected" ;} ?>>NIFF</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_tipo_puc'][] = '8'; ?>
 <option  value="9" <?php  if ($this->tipo_puc == "9") { echo " selected" ;} ?>>TRIBUTARIA</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['Lookup_tipo_puc'][] = '9'; ?>
 </select></span>
</span><?php  }?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </td></tr></table>
   </tr>
</TABLE></div><!-- bloco_f -->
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
       <?php echo nmButtonOutput($this->arr_buttons, "bok", "scBtnFn_sys_format_ok()", "scBtnFn_sys_format_ok()", "sub_form_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-4", "", "");?>
 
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
           if (($nm_apl_dependente != 1) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['dashboard_info']['under_dashboard'])) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['nm_run_menu']) || $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['nm_run_menu'] != 1))) {
        $sCondStyle = ($this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "Bsair_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-5", "", "");?>
 
<?php
        $NM_btn = true;
    }
?>
       
<?php
           if (($nm_apl_dependente == 1) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = ($this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "Bsair_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-6", "", "");?>
 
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
<script> 
<?php
  $nm_sc_blocos_da_pag = array(0,1,2,3,4,5,6);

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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("control_libro_aux_mob");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("control_libro_aux_mob");
 parent.scAjaxDetailHeight("control_libro_aux_mob", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("control_libro_aux_mob", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("control_libro_aux_mob", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['sc_modal'])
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
		if ($("#sub_form_b.sc-unique-btn-4").length && $("#sub_form_b.sc-unique-btn-4").is(":visible")) {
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
		if ($("#Bsair_b.sc-unique-btn-5").length && $("#Bsair_b.sc-unique-btn-5").is(":visible")) {
			nm_saida_glo(); return false;
			 return;
		}
		if ($("#Bsair_b.sc-unique-btn-6").length && $("#Bsair_b.sc-unique-btn-6").is(":visible")) {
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
$_SESSION['sc_session'][$this->Ini->sc_page]['control_libro_aux_mob']['buttonStatus'] = $this->nmgp_botoes;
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
