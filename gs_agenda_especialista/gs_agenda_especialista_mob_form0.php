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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("CITAS MEDICAS"); } else { echo strip_tags("CITAS MEDICAS"); } ?></TITLE>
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
.css_read_off_fecha_asign_req button {
	background-color: transparent;
	border: 0;
	padding: 0
}
.css_read_off_start_date button {
	background-color: transparent;
	border: 0;
	padding: 0
}
.css_read_off_end_date button {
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>gs_agenda_especialista/gs_agenda_especialista_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = true;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("gs_agenda_especialista_mob_sajax_js.php");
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

 function sc_calendar_all_day_click() {
  
 } // sc_calendar_all_day_click

 function sc_calendar_recurrence_change() {
  
 } // sc_calendar_recurrence_change
<?php

include_once('gs_agenda_especialista_mob_jquery.php');

?>

 var Dyn_Ini  = true;
 $(function() {

  scJQElementsAdd('');

  scJQGeneralAdd();

  addAutocomplete(this);

  mainForm = document.getElementById('main_table_form');
  formResize();

  sc_calendar_all_day_click();
  sc_calendar_recurrence_change();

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
 function formResize()
 {
    var formWidth = mainForm.clientWidth,
        formHeight = mainForm.clientHeight,
        windowHeight = $(window.parent).height();
    if (0 == formWidth || 0 == formHeight)
    {
        setTimeout("formResize()", 50);
    }
    else
    {
        if (formHeight > windowHeight - 100)
        {
            formHeight = windowHeight - 100;
        }
        self.parent.tb_resize(formHeight + 50, formWidth + 50);
    }
 }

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


  $(".sc-ui-autocomp-id_paciente", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "id_paciente" != sId ? sId.substr(11) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_gs_agenda_especialista_mob_event_id_paciente_onchange) { do_ajax_gs_agenda_especialista_mob_event_id_paciente_onchange(sRow); }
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
     url: "gs_agenda_especialista_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_id_paciente",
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
    var sId = $(this).attr("id").substr(6), sRow = 'id_paciente' != sId ? sId.substr(11) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'id_paciente' != sId ? sId.substr(11) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_id_paciente", elem).on("focus", function() {
    $("#id_sc_field_id_paciente").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_id_paciente").trigger("blur");
  });
}
</script>
</HEAD>
<?php
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['recarga'];
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
    $remove_border = '';
    $vertical_center = '';
?>
<body class="scFormPage" style="<?php echo $remove_margin . $str_iframe_body . $vertical_center; ?>">
<?php

if (isset($_SESSION['scriptcase']['gs_agenda_especialista']['error_buffer']) && '' != $_SESSION['scriptcase']['gs_agenda_especialista']['error_buffer'])
{
    echo $_SESSION['scriptcase']['gs_agenda_especialista']['error_buffer'];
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
 include_once("gs_agenda_especialista_mob_js0.php");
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
               action="gs_agenda_especialista_mob.php" 
               target="_self">
<input type="hidden" name="nmgp_url_saida" value="">
<?php
if ('novo' == $this->nmgp_opcao || 'incluir' == $this->nmgp_opcao)
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['insert_validation'] = md5(time() . rand(1, 99999));
?>
<input type="hidden" name="nmgp_ins_valid" value="<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['insert_validation']; ?>">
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
<input type="hidden" name="id" value="<?php  echo $this->form_encode_input($this->id) ?>">
<input type="hidden" name="_sc_force_mobile" id="sc-id-mobile-control" value="" />
<?php
$_SESSION['scriptcase']['error_span_title']['gs_agenda_especialista_mob'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['gs_agenda_especialista_mob'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
<table id="main_table_form"  align="center" cellpadding=0 cellspacing=0  width="800">
 <tr>
  <td>
  <div class="scFormBorder" style="<?php echo (isset($remove_border) ? $remove_border : ''); ?>">
   <table width='100%' cellspacing=0 cellpadding=0>
<?php
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['dashboard_info']['maximized']))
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
        	<td id="lin1_col1" class="scFormHeaderFont"><span><?php if ($this->nmgp_opcao == "novo") { echo "CITAS MEDICAS"; } else { echo "CITAS MEDICAS"; } ?></span></td>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['run_iframe'] != "R")
{
    $NM_btn = false;
?> 
     </td> 
     <td nowrap align="center" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
        $sCondStyle = ($this->nmgp_botoes['nuevo_paciente'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "nuevo_paciente", "scBtnFn_nuevo_paciente()", "scBtnFn_nuevo_paciente()", "sc_nuevo_paciente_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['multifecha'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "multifecha", "scBtnFn_multifecha()", "scBtnFn_multifecha()", "sc_multifecha_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
?> 
     </td> 
     <td nowrap align="right" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['empty_filter'] = true;
       }
  }
?>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_0"><!-- bloco_c -->
<?php
   if (!isset($this->nmgp_cmp_hidden['title']))
   {
       $this->nmgp_cmp_hidden['title'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['tipo_agenda']))
   {
       $this->nmgp_cmp_hidden['tipo_agenda'] = 'off';
   }
?>
<TABLE align="center" id="hidden_bloco_0" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">INFORMACION DEL PACIENTE</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['id_paciente']))
    {
        $this->nm_new_label['id_paciente'] = "Paciente";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $id_paciente = $this->id_paciente;
   $sStyleHidden_id_paciente = '';
   if (isset($this->nmgp_cmp_hidden['id_paciente']) && $this->nmgp_cmp_hidden['id_paciente'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['id_paciente']);
       $sStyleHidden_id_paciente = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_id_paciente = 'display: none;';
   $sStyleReadInp_id_paciente = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['id_paciente']) && $this->nmgp_cmp_readonly['id_paciente'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['id_paciente']);
       $sStyleReadLab_id_paciente = '';
       $sStyleReadInp_id_paciente = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['id_paciente']) && $this->nmgp_cmp_hidden['id_paciente'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="id_paciente" value="<?php echo $this->form_encode_input($id_paciente) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_id_paciente_line" id="hidden_field_data_id_paciente" style="<?php echo $sStyleHidden_id_paciente; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_id_paciente_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_id_paciente_label" style=""><span id="id_label_id_paciente"><?php echo $this->nm_new_label['id_paciente']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['php_cmp_required']['id_paciente']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['php_cmp_required']['id_paciente'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["id_paciente"]) &&  $this->nmgp_cmp_readonly["id_paciente"] == "on") { 

 ?>
<input type="hidden" name="id_paciente" value="<?php echo $this->form_encode_input($id_paciente) . "\">" . $id_paciente . ""; ?>
<?php } else { ?>

<?php
$aRecData['id_paciente'] = $this->id_paciente;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_id_paciente']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_id_paciente'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_id_paciente']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_id_paciente'] = array(); 
    }

   $old_value_id_paciente = $this->id_paciente;
   $old_value_fecha_asign_req = $this->fecha_asign_req;
   $old_value_start_date = $this->start_date;
   $old_value_start_time = $this->start_time;
   $old_value_end_time = $this->end_time;
   $old_value_valor_consulta = $this->valor_consulta;
   $old_value_tipo_agenda = $this->tipo_agenda;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("id_paciente");

   $unformatted_value_id_paciente = $this->id_paciente;
   $unformatted_value_fecha_asign_req = $this->fecha_asign_req;
   $unformatted_value_start_date = $this->start_date;
   $unformatted_value_start_time = $this->start_time;
   $unformatted_value_end_time = $this->end_time;
   $unformatted_value_valor_consulta = $this->valor_consulta;
   $unformatted_value_tipo_agenda = $this->tipo_agenda;

   $__calend_all_day___val_str = "''";
   if (!empty($this->__calend_all_day__))
   {
       if (is_array($this->__calend_all_day__))
       {
           $Tmp_array = $this->__calend_all_day__;
       }
       else
       {
           $Tmp_array = explode(";", $this->__calend_all_day__);
       }
       $__calend_all_day___val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $__calend_all_day___val_str)
          {
             $__calend_all_day___val_str .= ", ";
          }
          $__calend_all_day___val_str .= "'$Tmp_val_cmp'";
       }
   }
   $notificar_val_str = "''";
   if (!empty($this->notificar))
   {
       if (is_array($this->notificar))
       {
           $Tmp_array = $this->notificar;
       }
       else
       {
           $Tmp_array = explode(";", $this->notificar);
       }
       $notificar_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $notificar_val_str)
          {
             $notificar_val_str .= ", ";
          }
          $notificar_val_str .= "'$Tmp_val_cmp'";
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_cliente, identificacion + \"-\" + primer_nom + \" \" + segundo_nom + \" \" + primer_apell + \" \" + segundo_apell FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->id_paciente), 1, -1) . " ORDER BY primer_nom, segundo_nom, primer_apell, segundo_apell";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_cliente, concat(identificacion,\"-\",primer_nom,\" \", segundo_nom,\" \", primer_apell,\" \", segundo_apell) FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->id_paciente), 1, -1) . " ORDER BY primer_nom, segundo_nom, primer_apell, segundo_apell";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_cliente, identificacion&\"-\"&primer_nom&\" \"&segundo_nom&\" \"&primer_apell&\" \"&segundo_apell FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->id_paciente), 1, -1) . " ORDER BY primer_nom, segundo_nom, primer_apell, segundo_apell";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_cliente, identificacion||\"-\"||primer_nom||\" \"||segundo_nom||\" \"||primer_apell||\" \"||segundo_apell FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->id_paciente), 1, -1) . " ORDER BY primer_nom, segundo_nom, primer_apell, segundo_apell";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_cliente, identificacion + \"-\" + primer_nom + \" \" + segundo_nom + \" \" + primer_apell + \" \" + segundo_apell FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->id_paciente), 1, -1) . " ORDER BY primer_nom, segundo_nom, primer_apell, segundo_apell";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_cliente, identificacion||\"-\"||primer_nom||\" \"||segundo_nom||\" \"||primer_apell||\" \"||segundo_apell FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->id_paciente), 1, -1) . " ORDER BY primer_nom, segundo_nom, primer_apell, segundo_apell";
   }
   else
   {
       $nm_comando = "SELECT id_cliente, identificacion||\"-\"||primer_nom||\" \"||segundo_nom||\" \"||primer_apell||\" \"||segundo_apell FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->id_paciente), 1, -1) . " ORDER BY primer_nom, segundo_nom, primer_apell, segundo_apell";
   }

   $this->id_paciente = $old_value_id_paciente;
   $this->fecha_asign_req = $old_value_fecha_asign_req;
   $this->start_date = $old_value_start_date;
   $this->start_time = $old_value_start_time;
   $this->end_time = $old_value_end_time;
   $this->valor_consulta = $old_value_valor_consulta;
   $this->tipo_agenda = $old_value_tipo_agenda;

   if ('' != $this->id_paciente && '' != $this->id_paciente && '' != $this->id_paciente && '' != $this->id_paciente && '' != $this->id_paciente && '' != $this->id_paciente && '' != $this->id_paciente)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_id_paciente'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_id_paciente])) ? $aLookup[0][$unformatted_value_id_paciente] : $this->id_paciente;
$id_paciente_look = (isset($aLookup[0][$unformatted_value_id_paciente])) ? $aLookup[0][$unformatted_value_id_paciente] : $this->id_paciente;
?>
<span id="id_read_on_id_paciente" class="sc-ui-readonly-id_paciente css_id_paciente_line" style="<?php echo $sStyleReadLab_id_paciente; ?>"><?php echo $this->form_format_readonly("id_paciente", str_replace("<", "&lt;", $id_paciente_look)); ?></span><span id="id_read_off_id_paciente" class="css_read_off_id_paciente<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_id_paciente; ?>">
 <input class="sc-js-input scFormObjectOdd css_id_paciente_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_id_paciente" type=text name="id_paciente" value="<?php echo $this->form_encode_input($id_paciente) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['id_paciente']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['id_paciente']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['id_paciente']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['id_paciente'] = $this->id_paciente;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_id_paciente']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_id_paciente'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_id_paciente']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_id_paciente'] = array(); 
    }

   $old_value_id_paciente = $this->id_paciente;
   $old_value_fecha_asign_req = $this->fecha_asign_req;
   $old_value_start_date = $this->start_date;
   $old_value_start_time = $this->start_time;
   $old_value_end_time = $this->end_time;
   $old_value_valor_consulta = $this->valor_consulta;
   $old_value_tipo_agenda = $this->tipo_agenda;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("id_paciente");

   $unformatted_value_id_paciente = $this->id_paciente;
   $unformatted_value_fecha_asign_req = $this->fecha_asign_req;
   $unformatted_value_start_date = $this->start_date;
   $unformatted_value_start_time = $this->start_time;
   $unformatted_value_end_time = $this->end_time;
   $unformatted_value_valor_consulta = $this->valor_consulta;
   $unformatted_value_tipo_agenda = $this->tipo_agenda;

   $__calend_all_day___val_str = "''";
   if (!empty($this->__calend_all_day__))
   {
       if (is_array($this->__calend_all_day__))
       {
           $Tmp_array = $this->__calend_all_day__;
       }
       else
       {
           $Tmp_array = explode(";", $this->__calend_all_day__);
       }
       $__calend_all_day___val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $__calend_all_day___val_str)
          {
             $__calend_all_day___val_str .= ", ";
          }
          $__calend_all_day___val_str .= "'$Tmp_val_cmp'";
       }
   }
   $notificar_val_str = "''";
   if (!empty($this->notificar))
   {
       if (is_array($this->notificar))
       {
           $Tmp_array = $this->notificar;
       }
       else
       {
           $Tmp_array = explode(";", $this->notificar);
       }
       $notificar_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $notificar_val_str)
          {
             $notificar_val_str .= ", ";
          }
          $notificar_val_str .= "'$Tmp_val_cmp'";
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_cliente, identificacion + \"-\" + primer_nom + \" \" + segundo_nom + \" \" + primer_apell + \" \" + segundo_apell FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->id_paciente), 1, -1) . " ORDER BY primer_nom, segundo_nom, primer_apell, segundo_apell";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_cliente, concat(identificacion,\"-\",primer_nom,\" \", segundo_nom,\" \", primer_apell,\" \", segundo_apell) FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->id_paciente), 1, -1) . " ORDER BY primer_nom, segundo_nom, primer_apell, segundo_apell";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_cliente, identificacion&\"-\"&primer_nom&\" \"&segundo_nom&\" \"&primer_apell&\" \"&segundo_apell FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->id_paciente), 1, -1) . " ORDER BY primer_nom, segundo_nom, primer_apell, segundo_apell";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_cliente, identificacion||\"-\"||primer_nom||\" \"||segundo_nom||\" \"||primer_apell||\" \"||segundo_apell FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->id_paciente), 1, -1) . " ORDER BY primer_nom, segundo_nom, primer_apell, segundo_apell";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_cliente, identificacion + \"-\" + primer_nom + \" \" + segundo_nom + \" \" + primer_apell + \" \" + segundo_apell FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->id_paciente), 1, -1) . " ORDER BY primer_nom, segundo_nom, primer_apell, segundo_apell";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_cliente, identificacion||\"-\"||primer_nom||\" \"||segundo_nom||\" \"||primer_apell||\" \"||segundo_apell FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->id_paciente), 1, -1) . " ORDER BY primer_nom, segundo_nom, primer_apell, segundo_apell";
   }
   else
   {
       $nm_comando = "SELECT id_cliente, identificacion||\"-\"||primer_nom||\" \"||segundo_nom||\" \"||primer_apell||\" \"||segundo_apell FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->id_paciente), 1, -1) . " ORDER BY primer_nom, segundo_nom, primer_apell, segundo_apell";
   }

   $this->id_paciente = $old_value_id_paciente;
   $this->fecha_asign_req = $old_value_fecha_asign_req;
   $this->start_date = $old_value_start_date;
   $this->start_time = $old_value_start_time;
   $this->end_time = $old_value_end_time;
   $this->valor_consulta = $old_value_valor_consulta;
   $this->tipo_agenda = $old_value_tipo_agenda;

   if ('' != $this->id_paciente && '' != $this->id_paciente && '' != $this->id_paciente && '' != $this->id_paciente && '' != $this->id_paciente && '' != $this->id_paciente && '' != $this->id_paciente)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_id_paciente'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_id_paciente])) ? $aLookup[0][$unformatted_value_id_paciente] : '';
$id_paciente_look = (isset($aLookup[0][$unformatted_value_id_paciente])) ? $aLookup[0][$unformatted_value_id_paciente] : '';
?>
<input type="text" id="id_ac_id_paciente" name="id_paciente_autocomp" class="scFormObjectOdd sc-ui-autocomp-id_paciente css_id_paciente_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="30" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['id_paciente']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['id_paciente']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['id_paciente']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none; position: absolute" id="id_error_display_id_paciente_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_id_paciente_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['title']))
    {
        $this->nm_new_label['title'] = "Cita";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $title = $this->title;
   if (!isset($this->nmgp_cmp_hidden['title']))
   {
       $this->nmgp_cmp_hidden['title'] = 'off';
   }
   $sStyleHidden_title = '';
   if (isset($this->nmgp_cmp_hidden['title']) && $this->nmgp_cmp_hidden['title'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['title']);
       $sStyleHidden_title = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_title = 'display: none;';
   $sStyleReadInp_title = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['title']) && $this->nmgp_cmp_readonly['title'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['title']);
       $sStyleReadLab_title = '';
       $sStyleReadInp_title = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['title']) && $this->nmgp_cmp_hidden['title'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="title" value="<?php echo $this->form_encode_input($title) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_title_line" id="hidden_field_data_title" style="<?php echo $sStyleHidden_title; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_title_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_title_label" style=""><span id="id_label_title"><?php echo $this->nm_new_label['title']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["title"]) &&  $this->nmgp_cmp_readonly["title"] == "on") { 

 ?>
<input type="hidden" name="title" value="<?php echo $this->form_encode_input($title) . "\">" . $title . ""; ?>
<?php } else { ?>
<span id="id_read_on_title" class="sc-ui-readonly-title css_title_line" style="<?php echo $sStyleReadLab_title; ?>"><?php echo $this->form_format_readonly("title", $this->form_encode_input($this->title)); ?></span><span id="id_read_off_title" class="css_read_off_title<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_title; ?>">
 <input class="sc-js-input scFormObjectOdd css_title_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_title" type=text name="title" value="<?php echo $this->form_encode_input($title) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=300 alt="{datatype: 'text', maxLength: 300, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none; position: absolute" id="id_error_display_title_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_title_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_title_dumb = ('' == $sStyleHidden_title) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_title_dumb" style="<?php echo $sStyleHidden_title_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont">INFORMACION DEL ESPECIALISTA</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['tipo_cita']))
   {
       $this->nm_new_label['tipo_cita'] = "Especialidad";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tipo_cita = $this->tipo_cita;
   $sStyleHidden_tipo_cita = '';
   if (isset($this->nmgp_cmp_hidden['tipo_cita']) && $this->nmgp_cmp_hidden['tipo_cita'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tipo_cita']);
       $sStyleHidden_tipo_cita = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tipo_cita = 'display: none;';
   $sStyleReadInp_tipo_cita = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tipo_cita']) && $this->nmgp_cmp_readonly['tipo_cita'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tipo_cita']);
       $sStyleReadLab_tipo_cita = '';
       $sStyleReadInp_tipo_cita = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tipo_cita']) && $this->nmgp_cmp_hidden['tipo_cita'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="tipo_cita" value="<?php echo $this->form_encode_input($this->tipo_cita) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tipo_cita_line" id="hidden_field_data_tipo_cita" style="<?php echo $sStyleHidden_tipo_cita; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tipo_cita_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tipo_cita_label" style=""><span id="id_label_tipo_cita"><?php echo $this->nm_new_label['tipo_cita']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['php_cmp_required']['tipo_cita']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['php_cmp_required']['tipo_cita'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_cita"]) &&  $this->nmgp_cmp_readonly["tipo_cita"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_tipo_cita']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_tipo_cita'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_tipo_cita']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_tipo_cita'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_tipo_cita']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_tipo_cita'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_tipo_cita']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_tipo_cita'] = array(); 
    }

   $old_value_id_paciente = $this->id_paciente;
   $old_value_fecha_asign_req = $this->fecha_asign_req;
   $old_value_start_date = $this->start_date;
   $old_value_start_time = $this->start_time;
   $old_value_end_time = $this->end_time;
   $old_value_valor_consulta = $this->valor_consulta;
   $old_value_tipo_agenda = $this->tipo_agenda;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_id_paciente = $this->id_paciente;
   $unformatted_value_fecha_asign_req = $this->fecha_asign_req;
   $unformatted_value_start_date = $this->start_date;
   $unformatted_value_start_time = $this->start_time;
   $unformatted_value_end_time = $this->end_time;
   $unformatted_value_valor_consulta = $this->valor_consulta;
   $unformatted_value_tipo_agenda = $this->tipo_agenda;

   $__calend_all_day___val_str = "''";
   if (!empty($this->__calend_all_day__))
   {
       if (is_array($this->__calend_all_day__))
       {
           $Tmp_array = $this->__calend_all_day__;
       }
       else
       {
           $Tmp_array = explode(";", $this->__calend_all_day__);
       }
       $__calend_all_day___val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $__calend_all_day___val_str)
          {
             $__calend_all_day___val_str .= ", ";
          }
          $__calend_all_day___val_str .= "'$Tmp_val_cmp'";
       }
   }
   $notificar_val_str = "''";
   if (!empty($this->notificar))
   {
       if (is_array($this->notificar))
       {
           $Tmp_array = $this->notificar;
       }
       else
       {
           $Tmp_array = explode(";", $this->notificar);
       }
       $notificar_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $notificar_val_str)
          {
             $notificar_val_str .= ", ";
          }
          $notificar_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_especialidad, especialidad  FROM gs_list_especialidades  ORDER BY especialidad";

   $this->id_paciente = $old_value_id_paciente;
   $this->fecha_asign_req = $old_value_fecha_asign_req;
   $this->start_date = $old_value_start_date;
   $this->start_time = $old_value_start_time;
   $this->end_time = $old_value_end_time;
   $this->valor_consulta = $old_value_valor_consulta;
   $this->tipo_agenda = $old_value_tipo_agenda;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_tipo_cita'][] = $rs->fields[0];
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
   $tipo_cita_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tipo_cita_1))
          {
              foreach ($this->tipo_cita_1 as $tmp_tipo_cita)
              {
                  if (trim($tmp_tipo_cita) === trim($cadaselect[1])) { $tipo_cita_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tipo_cita) === trim($cadaselect[1])) { $tipo_cita_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="tipo_cita" value="<?php echo $this->form_encode_input($tipo_cita) . "\">" . $tipo_cita_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_tipo_cita();
   $x = 0 ; 
   $tipo_cita_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tipo_cita_1))
          {
              foreach ($this->tipo_cita_1 as $tmp_tipo_cita)
              {
                  if (trim($tmp_tipo_cita) === trim($cadaselect[1])) { $tipo_cita_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tipo_cita) === trim($cadaselect[1])) { $tipo_cita_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($tipo_cita_look))
          {
              $tipo_cita_look = $this->tipo_cita;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_tipo_cita\" class=\"css_tipo_cita_line\" style=\"" .  $sStyleReadLab_tipo_cita . "\">" . $this->form_format_readonly("tipo_cita", $this->form_encode_input($tipo_cita_look)) . "</span><span id=\"id_read_off_tipo_cita\" class=\"css_read_off_tipo_cita" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_tipo_cita . "\">";
   echo " <span id=\"idAjaxSelect_tipo_cita\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_tipo_cita_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_tipo_cita\" name=\"tipo_cita\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_tipo_cita'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->tipo_cita) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->tipo_cita)) 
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
</td><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none; position: absolute" id="id_error_display_tipo_cita_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_cita_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['id_medico']))
   {
       $this->nm_new_label['id_medico'] = "Especialista";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $id_medico = $this->id_medico;
   $sStyleHidden_id_medico = '';
   if (isset($this->nmgp_cmp_hidden['id_medico']) && $this->nmgp_cmp_hidden['id_medico'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['id_medico']);
       $sStyleHidden_id_medico = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_id_medico = 'display: none;';
   $sStyleReadInp_id_medico = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['id_medico']) && $this->nmgp_cmp_readonly['id_medico'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['id_medico']);
       $sStyleReadLab_id_medico = '';
       $sStyleReadInp_id_medico = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['id_medico']) && $this->nmgp_cmp_hidden['id_medico'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="id_medico" value="<?php echo $this->form_encode_input($this->id_medico) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_id_medico_line" id="hidden_field_data_id_medico" style="<?php echo $sStyleHidden_id_medico; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_id_medico_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_id_medico_label" style=""><span id="id_label_id_medico"><?php echo $this->nm_new_label['id_medico']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['php_cmp_required']['id_medico']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['php_cmp_required']['id_medico'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["id_medico"]) &&  $this->nmgp_cmp_readonly["id_medico"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_id_medico']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_id_medico'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_id_medico']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_id_medico'] = array(); 
}
if ($this->tipo_cita != "" && $this->tipo_cita != "")
{ 
   $this->nm_clear_val("tipo_cita");
   $this->nm_clear_val("tipo_cita");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_id_medico']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_id_medico'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_id_medico']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_id_medico'] = array(); 
    }

   $old_value_id_paciente = $this->id_paciente;
   $old_value_fecha_asign_req = $this->fecha_asign_req;
   $old_value_start_date = $this->start_date;
   $old_value_start_time = $this->start_time;
   $old_value_end_time = $this->end_time;
   $old_value_valor_consulta = $this->valor_consulta;
   $old_value_tipo_agenda = $this->tipo_agenda;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_id_paciente = $this->id_paciente;
   $unformatted_value_fecha_asign_req = $this->fecha_asign_req;
   $unformatted_value_start_date = $this->start_date;
   $unformatted_value_start_time = $this->start_time;
   $unformatted_value_end_time = $this->end_time;
   $unformatted_value_valor_consulta = $this->valor_consulta;
   $unformatted_value_tipo_agenda = $this->tipo_agenda;

   $nm_comando = "SELECT login, IF(int_ext = 0,(SELECT CONCAT(primer_nombre,\" \",segundo_nombre,\" \",primer_apellido,\" \",segundo_apellido) FROM empleados WHERE id_t = name),(SELECT razonsocial FROM terceros WHERE id = nom_ext))  FROM sec_users WHERE IF($this->tipo_cita = 1, especialidad_medica != 0 AND active = 'Y', especialidad_medica = $this->tipo_cita AND active = 'Y')";

   $this->id_paciente = $old_value_id_paciente;
   $this->fecha_asign_req = $old_value_fecha_asign_req;
   $this->start_date = $old_value_start_date;
   $this->start_time = $old_value_start_time;
   $this->end_time = $old_value_end_time;
   $this->valor_consulta = $old_value_valor_consulta;
   $this->tipo_agenda = $old_value_tipo_agenda;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_id_medico'][] = $rs->fields[0];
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
   $id_medico_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->id_medico_1))
          {
              foreach ($this->id_medico_1 as $tmp_id_medico)
              {
                  if (trim($tmp_id_medico) === trim($cadaselect[1])) { $id_medico_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->id_medico) === trim($cadaselect[1])) { $id_medico_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="id_medico" value="<?php echo $this->form_encode_input($id_medico) . "\">" . $id_medico_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_id_medico();
   $x = 0 ; 
   $id_medico_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->id_medico_1))
          {
              foreach ($this->id_medico_1 as $tmp_id_medico)
              {
                  if (trim($tmp_id_medico) === trim($cadaselect[1])) { $id_medico_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->id_medico) === trim($cadaselect[1])) { $id_medico_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($id_medico_look))
          {
              $id_medico_look = $this->id_medico;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_id_medico\" class=\"css_id_medico_line\" style=\"" .  $sStyleReadLab_id_medico . "\">" . $this->form_format_readonly("id_medico", $this->form_encode_input($id_medico_look)) . "</span><span id=\"id_read_off_id_medico\" class=\"css_read_off_id_medico" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_id_medico . "\">";
   echo " <span id=\"idAjaxSelect_id_medico\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_id_medico_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_id_medico\" name=\"id_medico\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_id_medico'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->id_medico) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->id_medico)) 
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
</td><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none; position: absolute" id="id_error_display_id_medico_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_id_medico_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['medico_asistente']))
   {
       $this->nm_new_label['medico_asistente'] = "Médico Asistente";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $medico_asistente = $this->medico_asistente;
   $sStyleHidden_medico_asistente = '';
   if (isset($this->nmgp_cmp_hidden['medico_asistente']) && $this->nmgp_cmp_hidden['medico_asistente'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['medico_asistente']);
       $sStyleHidden_medico_asistente = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_medico_asistente = 'display: none;';
   $sStyleReadInp_medico_asistente = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['medico_asistente']) && $this->nmgp_cmp_readonly['medico_asistente'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['medico_asistente']);
       $sStyleReadLab_medico_asistente = '';
       $sStyleReadInp_medico_asistente = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['medico_asistente']) && $this->nmgp_cmp_hidden['medico_asistente'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="medico_asistente" value="<?php echo $this->form_encode_input($this->medico_asistente) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_medico_asistente_line" id="hidden_field_data_medico_asistente" style="<?php echo $sStyleHidden_medico_asistente; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_medico_asistente_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_medico_asistente_label" style=""><span id="id_label_medico_asistente"><?php echo $this->nm_new_label['medico_asistente']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["medico_asistente"]) &&  $this->nmgp_cmp_readonly["medico_asistente"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_medico_asistente']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_medico_asistente'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_medico_asistente']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_medico_asistente'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_medico_asistente']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_medico_asistente'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_medico_asistente']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_medico_asistente'] = array(); 
    }

   $old_value_id_paciente = $this->id_paciente;
   $old_value_fecha_asign_req = $this->fecha_asign_req;
   $old_value_start_date = $this->start_date;
   $old_value_start_time = $this->start_time;
   $old_value_end_time = $this->end_time;
   $old_value_valor_consulta = $this->valor_consulta;
   $old_value_tipo_agenda = $this->tipo_agenda;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_id_paciente = $this->id_paciente;
   $unformatted_value_fecha_asign_req = $this->fecha_asign_req;
   $unformatted_value_start_date = $this->start_date;
   $unformatted_value_start_time = $this->start_time;
   $unformatted_value_end_time = $this->end_time;
   $unformatted_value_valor_consulta = $this->valor_consulta;
   $unformatted_value_tipo_agenda = $this->tipo_agenda;

   $nm_comando = "SELECT login, IF(int_ext = 0,(SELECT CONCAT(primer_nombre,\" \",segundo_nombre,\" \",primer_apellido,\" \",segundo_apellido) FROM empleados WHERE id_t = name),(SELECT razonsocial FROM terceros WHERE id = nom_ext))  FROM sec_users WHERE especialidad_medica != 0 AND active = 'Y'";

   $this->id_paciente = $old_value_id_paciente;
   $this->fecha_asign_req = $old_value_fecha_asign_req;
   $this->start_date = $old_value_start_date;
   $this->start_time = $old_value_start_time;
   $this->end_time = $old_value_end_time;
   $this->valor_consulta = $old_value_valor_consulta;
   $this->tipo_agenda = $old_value_tipo_agenda;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_medico_asistente'][] = $rs->fields[0];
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
   $medico_asistente_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->medico_asistente_1))
          {
              foreach ($this->medico_asistente_1 as $tmp_medico_asistente)
              {
                  if (trim($tmp_medico_asistente) === trim($cadaselect[1])) { $medico_asistente_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->medico_asistente) === trim($cadaselect[1])) { $medico_asistente_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="medico_asistente" value="<?php echo $this->form_encode_input($medico_asistente) . "\">" . $medico_asistente_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_medico_asistente();
   $x = 0 ; 
   $medico_asistente_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->medico_asistente_1))
          {
              foreach ($this->medico_asistente_1 as $tmp_medico_asistente)
              {
                  if (trim($tmp_medico_asistente) === trim($cadaselect[1])) { $medico_asistente_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->medico_asistente) === trim($cadaselect[1])) { $medico_asistente_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($medico_asistente_look))
          {
              $medico_asistente_look = $this->medico_asistente;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_medico_asistente\" class=\"css_medico_asistente_line\" style=\"" .  $sStyleReadLab_medico_asistente . "\">" . $this->form_format_readonly("medico_asistente", $this->form_encode_input($medico_asistente_look)) . "</span><span id=\"id_read_off_medico_asistente\" class=\"css_read_off_medico_asistente" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_medico_asistente . "\">";
   echo " <span id=\"idAjaxSelect_medico_asistente\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_medico_asistente_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_medico_asistente\" name=\"medico_asistente\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_medico_asistente'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->medico_asistente) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->medico_asistente)) 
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
</td><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none; position: absolute" id="id_error_display_medico_asistente_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_medico_asistente_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_medico_asistente_dumb = ('' == $sStyleHidden_medico_asistente) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_medico_asistente_dumb" style="<?php echo $sStyleHidden_medico_asistente_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont">INFORMACION DE LA CONSULTA</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['tele_medicina']))
    {
        $this->nm_new_label['tele_medicina'] = "Modalidad";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tele_medicina = $this->tele_medicina;
   $sStyleHidden_tele_medicina = '';
   if (isset($this->nmgp_cmp_hidden['tele_medicina']) && $this->nmgp_cmp_hidden['tele_medicina'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tele_medicina']);
       $sStyleHidden_tele_medicina = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tele_medicina = 'display: none;';
   $sStyleReadInp_tele_medicina = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tele_medicina']) && $this->nmgp_cmp_readonly['tele_medicina'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tele_medicina']);
       $sStyleReadLab_tele_medicina = '';
       $sStyleReadInp_tele_medicina = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tele_medicina']) && $this->nmgp_cmp_hidden['tele_medicina'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="tele_medicina" value="<?php echo $this->form_encode_input($tele_medicina) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tele_medicina_line" id="hidden_field_data_tele_medicina" style="<?php echo $sStyleHidden_tele_medicina; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tele_medicina_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tele_medicina_label" style=""><span id="id_label_tele_medicina"><?php echo $this->nm_new_label['tele_medicina']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tele_medicina"]) &&  $this->nmgp_cmp_readonly["tele_medicina"] == "on") { 

 if ("0" == $this->tele_medicina) { $tele_medicina_look = "Presencial";} 
 if ("1" == $this->tele_medicina) { $tele_medicina_look = "Telemedicina";} 
?>
<input type="hidden" name="tele_medicina" value="<?php echo $this->form_encode_input($tele_medicina) . "\">" . $tele_medicina_look . ""; ?>
<?php } else { ?>

<?php

 if ("0" == $this->tele_medicina) { $tele_medicina_look = "Presencial";} 
 if ("1" == $this->tele_medicina) { $tele_medicina_look = "Telemedicina";} 
?>
<span id="id_read_on_tele_medicina"  class="css_tele_medicina_line" style="<?php echo $sStyleReadLab_tele_medicina; ?>"><?php echo $this->form_format_readonly("tele_medicina", $this->form_encode_input($tele_medicina_look)); ?></span><span id="id_read_off_tele_medicina" class="css_read_off_tele_medicina css_tele_medicina_line" style="<?php echo $sStyleReadInp_tele_medicina; ?>"><div id="idAjaxRadio_tele_medicina" style="display: inline-block"  class="css_tele_medicina_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_tele_medicina_line"><?php $tempOptionId = "id-opt-tele_medicina" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-tele_medicina sc-ui-radio-tele_medicina" type=radio name="tele_medicina" value="0"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_tele_medicina'][] = '0'; ?>
<?php  if ("0" == $this->tele_medicina)  { echo " checked" ;} ?><?php  if (empty($this->tele_medicina)) { echo " checked" ;} ?>  onClick="do_ajax_gs_agenda_especialista_mob_event_tele_medicina_onclick();" ><label for="<?php echo $tempOptionId ?>">Presencial</label></TD>
  <TD class="scFormDataFontOdd css_tele_medicina_line"><?php $tempOptionId = "id-opt-tele_medicina" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-tele_medicina sc-ui-radio-tele_medicina" type=radio name="tele_medicina" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_tele_medicina'][] = '1'; ?>
<?php  if ("1" == $this->tele_medicina)  { echo " checked" ;} ?>  onClick="do_ajax_gs_agenda_especialista_mob_event_tele_medicina_onclick();" ><label for="<?php echo $tempOptionId ?>">Telemedicina</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none; position: absolute" id="id_error_display_tele_medicina_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tele_medicina_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['tipo_consulta']))
    {
        $this->nm_new_label['tipo_consulta'] = "Tipo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tipo_consulta = $this->tipo_consulta;
   $sStyleHidden_tipo_consulta = '';
   if (isset($this->nmgp_cmp_hidden['tipo_consulta']) && $this->nmgp_cmp_hidden['tipo_consulta'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tipo_consulta']);
       $sStyleHidden_tipo_consulta = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tipo_consulta = 'display: none;';
   $sStyleReadInp_tipo_consulta = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tipo_consulta']) && $this->nmgp_cmp_readonly['tipo_consulta'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tipo_consulta']);
       $sStyleReadLab_tipo_consulta = '';
       $sStyleReadInp_tipo_consulta = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tipo_consulta']) && $this->nmgp_cmp_hidden['tipo_consulta'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="tipo_consulta" value="<?php echo $this->form_encode_input($tipo_consulta) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tipo_consulta_line" id="hidden_field_data_tipo_consulta" style="<?php echo $sStyleHidden_tipo_consulta; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tipo_consulta_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tipo_consulta_label" style=""><span id="id_label_tipo_consulta"><?php echo $this->nm_new_label['tipo_consulta']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['php_cmp_required']['tipo_consulta']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['php_cmp_required']['tipo_consulta'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_consulta"]) &&  $this->nmgp_cmp_readonly["tipo_consulta"] == "on") { 

 if ("1" == $this->tipo_consulta) { $tipo_consulta_look = "Nuevo ingreso";} 
 if ("2" == $this->tipo_consulta) { $tipo_consulta_look = "Control";} 
?>
<input type="hidden" name="tipo_consulta" value="<?php echo $this->form_encode_input($tipo_consulta) . "\">" . $tipo_consulta_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->tipo_consulta) { $tipo_consulta_look = "Nuevo ingreso";} 
 if ("2" == $this->tipo_consulta) { $tipo_consulta_look = "Control";} 
?>
<span id="id_read_on_tipo_consulta"  class="css_tipo_consulta_line" style="<?php echo $sStyleReadLab_tipo_consulta; ?>"><?php echo $this->form_format_readonly("tipo_consulta", $this->form_encode_input($tipo_consulta_look)); ?></span><span id="id_read_off_tipo_consulta" class="css_read_off_tipo_consulta css_tipo_consulta_line" style="<?php echo $sStyleReadInp_tipo_consulta; ?>"><div id="idAjaxRadio_tipo_consulta" style="display: inline-block"  class="css_tipo_consulta_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_tipo_consulta_line"><?php $tempOptionId = "id-opt-tipo_consulta" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-tipo_consulta sc-ui-radio-tipo_consulta" type=radio name="tipo_consulta" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_tipo_consulta'][] = '1'; ?>
<?php  if ("1" == $this->tipo_consulta)  { echo " checked" ;} ?>  onClick="do_ajax_gs_agenda_especialista_mob_event_tipo_consulta_onclick();" ><label for="<?php echo $tempOptionId ?>">Nuevo ingreso</label></TD>
  <TD class="scFormDataFontOdd css_tipo_consulta_line"><?php $tempOptionId = "id-opt-tipo_consulta" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-tipo_consulta sc-ui-radio-tipo_consulta" type=radio name="tipo_consulta" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_tipo_consulta'][] = '2'; ?>
<?php  if ("2" == $this->tipo_consulta)  { echo " checked" ;} ?>  onClick="do_ajax_gs_agenda_especialista_mob_event_tipo_consulta_onclick();" ><label for="<?php echo $tempOptionId ?>">Control</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none; position: absolute" id="id_error_display_tipo_consulta_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_consulta_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['fecha_asign_req']))
    {
        $this->nm_new_label['fecha_asign_req'] = "Fecha Requerida";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fecha_asign_req = $this->fecha_asign_req;
   $sStyleHidden_fecha_asign_req = '';
   if (isset($this->nmgp_cmp_hidden['fecha_asign_req']) && $this->nmgp_cmp_hidden['fecha_asign_req'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fecha_asign_req']);
       $sStyleHidden_fecha_asign_req = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fecha_asign_req = 'display: none;';
   $sStyleReadInp_fecha_asign_req = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fecha_asign_req']) && $this->nmgp_cmp_readonly['fecha_asign_req'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fecha_asign_req']);
       $sStyleReadLab_fecha_asign_req = '';
       $sStyleReadInp_fecha_asign_req = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fecha_asign_req']) && $this->nmgp_cmp_hidden['fecha_asign_req'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fecha_asign_req" value="<?php echo $this->form_encode_input($fecha_asign_req) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fecha_asign_req_line" id="hidden_field_data_fecha_asign_req" style="<?php echo $sStyleHidden_fecha_asign_req; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fecha_asign_req_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fecha_asign_req_label" style=""><span id="id_label_fecha_asign_req"><?php echo $this->nm_new_label['fecha_asign_req']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['php_cmp_required']['fecha_asign_req']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['php_cmp_required']['fecha_asign_req'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fecha_asign_req"]) &&  $this->nmgp_cmp_readonly["fecha_asign_req"] == "on") { 

 ?>
<input type="hidden" name="fecha_asign_req" value="<?php echo $this->form_encode_input($fecha_asign_req) . "\">" . $fecha_asign_req . ""; ?>
<?php } else { ?>
<span id="id_read_on_fecha_asign_req" class="sc-ui-readonly-fecha_asign_req css_fecha_asign_req_line" style="<?php echo $sStyleReadLab_fecha_asign_req; ?>"><?php echo $this->form_format_readonly("fecha_asign_req", $this->form_encode_input($fecha_asign_req)); ?></span><span id="id_read_off_fecha_asign_req" class="css_read_off_fecha_asign_req<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fecha_asign_req; ?>"><?php
$tmp_form_data = $this->field_config['fecha_asign_req']['date_format'];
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

 <input class="sc-js-input scFormObjectOdd css_fecha_asign_req_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_fecha_asign_req" type=text name="fecha_asign_req" value="<?php echo $this->form_encode_input($fecha_asign_req) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fecha_asign_req']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fecha_asign_req']['date_format']; ?>', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span>
</span><?php } ?>
</td><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none; position: absolute" id="id_error_display_fecha_asign_req_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_asign_req_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['start_date']))
    {
        $this->nm_new_label['start_date'] = "Fecha Asignada";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $start_date = $this->start_date;
   $sStyleHidden_start_date = '';
   if (isset($this->nmgp_cmp_hidden['start_date']) && $this->nmgp_cmp_hidden['start_date'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['start_date']);
       $sStyleHidden_start_date = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_start_date = 'display: none;';
   $sStyleReadInp_start_date = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['start_date']) && $this->nmgp_cmp_readonly['start_date'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['start_date']);
       $sStyleReadLab_start_date = '';
       $sStyleReadInp_start_date = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['start_date']) && $this->nmgp_cmp_hidden['start_date'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="start_date" value="<?php echo $this->form_encode_input($start_date) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_start_date_line" id="hidden_field_data_start_date" style="<?php echo $sStyleHidden_start_date; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_start_date_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_start_date_label" style=""><span id="id_label_start_date"><?php echo $this->nm_new_label['start_date']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['php_cmp_required']['start_date']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['php_cmp_required']['start_date'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["start_date"]) &&  $this->nmgp_cmp_readonly["start_date"] == "on") { 

 ?>
<input type="hidden" name="start_date" value="<?php echo $this->form_encode_input($start_date) . "\">" . $start_date . ""; ?>
<?php } else { ?>
<span id="id_read_on_start_date" class="sc-ui-readonly-start_date css_start_date_line" style="<?php echo $sStyleReadLab_start_date; ?>"><?php echo $this->form_format_readonly("start_date", $this->form_encode_input($start_date)); ?></span><span id="id_read_off_start_date" class="css_read_off_start_date<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_start_date; ?>"><?php
$tmp_form_data = $this->field_config['start_date']['date_format'];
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

 <input class="sc-js-input scFormObjectOdd css_start_date_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_start_date" type=text name="start_date" value="<?php echo $this->form_encode_input($start_date) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['start_date']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['start_date']['date_format']; ?>', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span>
</span><?php } ?>
</td><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none; position: absolute" id="id_error_display_start_date_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_start_date_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['start_time']))
    {
        $this->nm_new_label['start_time'] = "Hora Inicio";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $start_time = $this->start_time;
   $sStyleHidden_start_time = '';
   if (isset($this->nmgp_cmp_hidden['start_time']) && $this->nmgp_cmp_hidden['start_time'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['start_time']);
       $sStyleHidden_start_time = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_start_time = 'display: none;';
   $sStyleReadInp_start_time = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['start_time']) && $this->nmgp_cmp_readonly['start_time'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['start_time']);
       $sStyleReadLab_start_time = '';
       $sStyleReadInp_start_time = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['start_time']) && $this->nmgp_cmp_hidden['start_time'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="start_time" value="<?php echo $this->form_encode_input($start_time) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_start_time_line" id="hidden_field_data_start_time" style="<?php echo $sStyleHidden_start_time; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_start_time_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_start_time_label" style=""><span id="id_label_start_time"><?php echo $this->nm_new_label['start_time']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['php_cmp_required']['start_time']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['php_cmp_required']['start_time'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["start_time"]) &&  $this->nmgp_cmp_readonly["start_time"] == "on") { 

 ?>
<input type="hidden" name="start_time" value="<?php echo $this->form_encode_input($start_time) . "\">" . $start_time . ""; ?>
<?php } else { ?>
<span id="id_read_on_start_time" class="sc-ui-readonly-start_time css_start_time_line" style="<?php echo $sStyleReadLab_start_time; ?>"><?php echo $this->form_format_readonly("start_time", $this->form_encode_input($start_time)); ?></span><span id="id_read_off_start_time" class="css_read_off_start_time<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_start_time; ?>"><?php
$tmp_form_data = $this->field_config['start_time']['date_format'];
$tmp_form_data = str_replace('aaaa', 'yyyy', $tmp_form_data);
$tmp_form_data = str_replace('dd'  , $this->Ini->Nm_lang['lang_othr_date_days'], $tmp_form_data);
$tmp_form_data = str_replace('mm'  , $this->Ini->Nm_lang['lang_othr_date_mnth'], $tmp_form_data);
$tmp_form_data = str_replace('yyyy', $this->Ini->Nm_lang['lang_othr_date_year'], $tmp_form_data);
$tmp_form_data = str_replace('hh'  , $this->Ini->Nm_lang['lang_othr_date_hour'], $tmp_form_data);
$tmp_form_data = str_replace('ii'  , $this->Ini->Nm_lang['lang_othr_date_mint'], $tmp_form_data);
$tmp_form_data = str_replace('ss'  , $this->Ini->Nm_lang['lang_othr_date_scnd'], $tmp_form_data);
$tmp_form_data = str_replace(';'   , ' '                                       , $tmp_form_data);
?>

 <input class="sc-js-input scFormObjectOdd css_start_time_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_start_time" type=text name="start_time" value="<?php echo $this->form_encode_input($start_time) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=8"; } ?> alt="{datatype: 'time', timeSep: '<?php echo $this->field_config['start_time']['time_sep']; ?>', timeFormat: '<?php echo $this->field_config['start_time']['date_format']; ?>', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none; position: absolute" id="id_error_display_start_time_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_start_time_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['end_time']))
    {
        $this->nm_new_label['end_time'] = "Hora Final";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $end_time = $this->end_time;
   $sStyleHidden_end_time = '';
   if (isset($this->nmgp_cmp_hidden['end_time']) && $this->nmgp_cmp_hidden['end_time'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['end_time']);
       $sStyleHidden_end_time = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_end_time = 'display: none;';
   $sStyleReadInp_end_time = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['end_time']) && $this->nmgp_cmp_readonly['end_time'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['end_time']);
       $sStyleReadLab_end_time = '';
       $sStyleReadInp_end_time = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['end_time']) && $this->nmgp_cmp_hidden['end_time'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="end_time" value="<?php echo $this->form_encode_input($end_time) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_end_time_line" id="hidden_field_data_end_time" style="<?php echo $sStyleHidden_end_time; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_end_time_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_end_time_label" style=""><span id="id_label_end_time"><?php echo $this->nm_new_label['end_time']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['php_cmp_required']['end_time']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['php_cmp_required']['end_time'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["end_time"]) &&  $this->nmgp_cmp_readonly["end_time"] == "on") { 

 ?>
<input type="hidden" name="end_time" value="<?php echo $this->form_encode_input($end_time) . "\">" . $end_time . ""; ?>
<?php } else { ?>
<span id="id_read_on_end_time" class="sc-ui-readonly-end_time css_end_time_line" style="<?php echo $sStyleReadLab_end_time; ?>"><?php echo $this->form_format_readonly("end_time", $this->form_encode_input($end_time)); ?></span><span id="id_read_off_end_time" class="css_read_off_end_time<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_end_time; ?>"><?php
$tmp_form_data = $this->field_config['end_time']['date_format'];
$tmp_form_data = str_replace('aaaa', 'yyyy', $tmp_form_data);
$tmp_form_data = str_replace('dd'  , $this->Ini->Nm_lang['lang_othr_date_days'], $tmp_form_data);
$tmp_form_data = str_replace('mm'  , $this->Ini->Nm_lang['lang_othr_date_mnth'], $tmp_form_data);
$tmp_form_data = str_replace('yyyy', $this->Ini->Nm_lang['lang_othr_date_year'], $tmp_form_data);
$tmp_form_data = str_replace('hh'  , $this->Ini->Nm_lang['lang_othr_date_hour'], $tmp_form_data);
$tmp_form_data = str_replace('ii'  , $this->Ini->Nm_lang['lang_othr_date_mint'], $tmp_form_data);
$tmp_form_data = str_replace('ss'  , $this->Ini->Nm_lang['lang_othr_date_scnd'], $tmp_form_data);
$tmp_form_data = str_replace(';'   , ' '                                       , $tmp_form_data);
?>

 <input class="sc-js-input scFormObjectOdd css_end_time_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_end_time" type=text name="end_time" value="<?php echo $this->form_encode_input($end_time) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=8"; } ?> alt="{datatype: 'time', timeSep: '<?php echo $this->field_config['end_time']['time_sep']; ?>', timeFormat: '<?php echo $this->field_config['end_time']['date_format']; ?>', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none; position: absolute" id="id_error_display_end_time_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_end_time_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['category']))
   {
       $this->nm_new_label['category'] = "Estado";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $category = $this->category;
   $sStyleHidden_category = '';
   if (isset($this->nmgp_cmp_hidden['category']) && $this->nmgp_cmp_hidden['category'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['category']);
       $sStyleHidden_category = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_category = 'display: none;';
   $sStyleReadInp_category = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['category']) && $this->nmgp_cmp_readonly['category'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['category']);
       $sStyleReadLab_category = '';
       $sStyleReadInp_category = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['category']) && $this->nmgp_cmp_hidden['category'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="category" value="<?php echo $this->form_encode_input($this->category) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_category_line" id="hidden_field_data_category" style="<?php echo $sStyleHidden_category; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_category_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_category_label" style=""><span id="id_label_category"><?php echo $this->nm_new_label['category']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['php_cmp_required']['category']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['php_cmp_required']['category'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["category"]) &&  $this->nmgp_cmp_readonly["category"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_category']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_category'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_category']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_category'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_category']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_category'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_category']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_category'] = array(); 
    }

   $old_value_id_paciente = $this->id_paciente;
   $old_value_fecha_asign_req = $this->fecha_asign_req;
   $old_value_start_date = $this->start_date;
   $old_value_start_time = $this->start_time;
   $old_value_end_time = $this->end_time;
   $old_value_valor_consulta = $this->valor_consulta;
   $old_value_tipo_agenda = $this->tipo_agenda;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_id_paciente = $this->id_paciente;
   $unformatted_value_fecha_asign_req = $this->fecha_asign_req;
   $unformatted_value_start_date = $this->start_date;
   $unformatted_value_start_time = $this->start_time;
   $unformatted_value_end_time = $this->end_time;
   $unformatted_value_valor_consulta = $this->valor_consulta;
   $unformatted_value_tipo_agenda = $this->tipo_agenda;

   $__calend_all_day___val_str = "''";
   if (!empty($this->__calend_all_day__))
   {
       if (is_array($this->__calend_all_day__))
       {
           $Tmp_array = $this->__calend_all_day__;
       }
       else
       {
           $Tmp_array = explode(";", $this->__calend_all_day__);
       }
       $__calend_all_day___val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $__calend_all_day___val_str)
          {
             $__calend_all_day___val_str .= ", ";
          }
          $__calend_all_day___val_str .= "'$Tmp_val_cmp'";
       }
   }
   $notificar_val_str = "''";
   if (!empty($this->notificar))
   {
       if (is_array($this->notificar))
       {
           $Tmp_array = $this->notificar;
       }
       else
       {
           $Tmp_array = explode(";", $this->notificar);
       }
       $notificar_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $notificar_val_str)
          {
             $notificar_val_str .= ", ";
          }
          $notificar_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_estadocita, estado, color  FROM gs_list_estadocita  ORDER BY id_estadocita";

   $this->id_paciente = $old_value_id_paciente;
   $this->fecha_asign_req = $old_value_fecha_asign_req;
   $this->start_date = $old_value_start_date;
   $this->start_time = $old_value_start_time;
   $this->end_time = $old_value_end_time;
   $this->valor_consulta = $old_value_valor_consulta;
   $this->tipo_agenda = $old_value_tipo_agenda;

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
              if (isset($rs->fields[2]))
              {
                  $nmgp_def_dados .= $rs->fields[0] . "?#?N?#?" . $rs->fields[2] . "?@?"; 
              }
              else
              {
                  $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?"; 
              }
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_category'][] = $rs->fields[0];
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
   $category_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->category_1))
          {
              foreach ($this->category_1 as $tmp_category)
              {
                  if (trim($tmp_category) === trim($cadaselect[1])) { $category_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->category) === trim($cadaselect[1])) { $category_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="category" value="<?php echo $this->form_encode_input($category) . "\">" . $category_look . ""; ?>
<?php } else { ?>
<?php

$categoryLookup = array(
        array(
                'label'   => "",
                'value'   => "",
                'default' => false,
                'color'   => false
        )
);

?> 
<?php  
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_category']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_category'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_category']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_category'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_category']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_category'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_category']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_category'] = array(); 
    }

   $old_value_id_paciente = $this->id_paciente;
   $old_value_fecha_asign_req = $this->fecha_asign_req;
   $old_value_start_date = $this->start_date;
   $old_value_start_time = $this->start_time;
   $old_value_end_time = $this->end_time;
   $old_value_valor_consulta = $this->valor_consulta;
   $old_value_tipo_agenda = $this->tipo_agenda;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_id_paciente = $this->id_paciente;
   $unformatted_value_fecha_asign_req = $this->fecha_asign_req;
   $unformatted_value_start_date = $this->start_date;
   $unformatted_value_start_time = $this->start_time;
   $unformatted_value_end_time = $this->end_time;
   $unformatted_value_valor_consulta = $this->valor_consulta;
   $unformatted_value_tipo_agenda = $this->tipo_agenda;

   $__calend_all_day___val_str = "''";
   if (!empty($this->__calend_all_day__))
   {
       if (is_array($this->__calend_all_day__))
       {
           $Tmp_array = $this->__calend_all_day__;
       }
       else
       {
           $Tmp_array = explode(";", $this->__calend_all_day__);
       }
       $__calend_all_day___val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $__calend_all_day___val_str)
          {
             $__calend_all_day___val_str .= ", ";
          }
          $__calend_all_day___val_str .= "'$Tmp_val_cmp'";
       }
   }
   $notificar_val_str = "''";
   if (!empty($this->notificar))
   {
       if (is_array($this->notificar))
       {
           $Tmp_array = $this->notificar;
       }
       else
       {
           $Tmp_array = explode(";", $this->notificar);
       }
       $notificar_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $notificar_val_str)
          {
             $notificar_val_str .= ", ";
          }
          $notificar_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_estadocita, estado, color  FROM gs_list_estadocita  ORDER BY id_estadocita";

   $this->id_paciente = $old_value_id_paciente;
   $this->fecha_asign_req = $old_value_fecha_asign_req;
   $this->start_date = $old_value_start_date;
   $this->start_time = $old_value_start_time;
   $this->end_time = $old_value_end_time;
   $this->valor_consulta = $old_value_valor_consulta;
   $this->tipo_agenda = $old_value_tipo_agenda;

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
              if (isset($rs->fields[2]))
              {
                  $nmgp_def_dados .= $rs->fields[0] . "?#?N?#?" . $rs->fields[2] . "?@?"; 
              }
              else
              {
                  $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?"; 
              }
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_category'][] = $rs->fields[0];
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


$lookupCategories = explode('?@?', $nmgp_def_dados);

foreach ($lookupCategories as $eachLookupCategory) {
        if ('' != trim($eachLookupCategory)) {
                $thisLookupCategory = explode('?#?', $eachLookupCategory);

                $categoryLookup[] = array(
                        'label'   => isset($thisLookupCategory[0]) ? $thisLookupCategory[0]        : '',
                        'value'   => isset($thisLookupCategory[1]) ? $thisLookupCategory[1]        : '',
                        'default' => isset($thisLookupCategory[2]) ? 'S' == $thisLookupCategory[2] : false,
                        'color'   => isset($thisLookupCategory[3]) ? $thisLookupCategory[3]        : ''
                );
        }
}

?>
<script type="text/javascript">
$(function() {
        $("#id-cat-label-category").on("click", function() {
                var inputOffset = $(this).offset();
                $(this).addClass("scFormObjectFocusOdd");
                $("#id-cat-dropdown-category").css({"display": "inline-block", "left": inputOffset.left, "top": inputOffset.top + $(this).outerHeight()}).show();
        });

        $("#id-cat-label-desc-category").on("mouseenter", function() {
                $(this).css("cursor", "default");
        });

        $(".sc-cal-categ-item-category").on("click", function() {
                var oldValue = $("#id_sc_field_category").val();

                $("#id_sc_field_category").val($(this).data("value"));
                $("#id-cat-label-desc-category").html($(this).data("label"));

                if ("" == $(this).data("color")) {
                        $("#id-cat-label-color-category").hide();
                }
                else {
                        $("#id-cat-label-color-category").css("background-color", $(this).data("color")).show();
                }

                $("#id-cat-dropdown-category").hide();
                if ('' == $("#id_sc_field_category").val()) {
                        $("#id-cat-label-empty-category").show();
                        $("#id-cat-label-info-category").hide();
                }
                else {
                        $("#id-cat-label-empty-category").hide();
                        $("#id-cat-label-info-category").show();
                }
        }).on("mouseenter", function() {
                $(".sc-cal-categ-item-category").removeClass("sc-cal-categ-selected");
                $(this).addClass("sc-cal-categ-selected").css("cursor", "default");
        });

        $(document).on("mouseup", function(e) {
                var container = $("#id-cat-dropdown-category");
                if (!container.is(e.target) && container.has(e.target).length === 0) {
                        container.hide();
                        $("#id-cat-label-category").removeClass("scFormObjectFocusOdd");
                }
        });

        var maxWidth = Math.max($("#id-cat-label-category").outerWidth(), $("#id-cat-dropdown-category").outerWidth());
        $("#id-cat-label-category").css("width", maxWidth);
        $("#id-cat-dropdown-category").css("width", maxWidth);
});
</script>

<input type="hidden" name="category" id="id_sc_field_category" value="<?php echo $this->form_encode_input($this->category); ?>" />
<?php

$calCategoryColor  = '';
$calCategoryLabel  = '';
if ('' != $this->category) {
	$displayLabelEmpty = ' style="display: none"';
	$displayLabelDesc  = '';
	foreach ($categoryLookup as $categoryInfo) {
		if (($this->category == $categoryInfo['value'] || $categoryInfo['default'])) {
			$calCategoryColor = ' style="background-color: ' . $categoryInfo['color'] . '"';
			$calCategoryLabel = $categoryInfo['label'];
			break;
		}
	}
}
else {
	$displayLabelEmpty = '';
	$displayLabelDesc  = ' style="display: none"';
	foreach ($categoryLookup as $categoryInfo) {
		if ($categoryInfo['default']) {
			$displayLabelEmpty = ' style="display: none"';
			$displayLabelDesc  = '';
			$calCategoryColor  = ' style="background-color: ' . $categoryInfo['color'] . '"';
			$calCategoryLabel  = $categoryInfo['label'];
			break;
		}
	}
}

?>
<div class="sc-cal-categ"<?php echo $this->classes_100perc_fields['style_category'] ?>>
	<div class="sc-cal-categ-input scFormObjectOdd" id="id-cat-label-category">
		<div class="sc-cal-categ-input-content">
			<span id="id-cat-label-empty-category"<?php echo $displayLabelEmpty; ?>>&nbsp;</span>
			<span id="id-cat-label-info-category"<?php echo $displayLabelDesc; ?>>
				<div class="sc-cal-categ-colorbox" id="id-cat-label-color-category"<?php echo $calCategoryColor; ?>></div>
				<span id="id-cat-label-desc-category"><?php echo $calCategoryLabel; ?></span>
			</span>
		</div>
		<div class="sc-cal-categ-input-caret">&#x25BC;</div>
	</div>
	<div class="sc-cal-categ-dropdown" id="id-cat-dropdown-category">
<?php

$hasSelectedItem = false;
foreach ($categoryLookup as $categoryInfo) {
        $categoryClass = '';
        if (!$hasSelectedItem && ($this->category == $categoryInfo['value'] || $categoryInfo['default'])) {
                $categoryClass   = ' sc-cal-categ-selected';
                $hasSelectedItem = true;
        }
?>
                <div id="id-cat-item-category-<?php echo $categoryInfo['value']; ?>" class="sc-cal-categ-item sc-cal-categ-item-category<?php echo $categoryClass; ?>" data-value="<?php echo $categoryInfo['value']; ?>" data-label="<?php echo $categoryInfo['label']; ?>" data-color="<?php echo $categoryInfo['color']; ?>">
<?php
        if (false !== $categoryInfo['color']) {
?>
                        <div class="sc-cal-categ-colorbox" style="background-color: <?php echo $categoryInfo['color']; ?>"></div>
<?php
        }
?>
                        <?php echo $this->form_encode_input($categoryInfo['label']); ?>
                </div>
<?php
}

?>
        </div>
</div>
<?php  }?>
</td><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none; position: absolute" id="id_error_display_category_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_category_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['remitido_por']))
    {
        $this->nm_new_label['remitido_por'] = "Remitido por";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $remitido_por = $this->remitido_por;
   $sStyleHidden_remitido_por = '';
   if (isset($this->nmgp_cmp_hidden['remitido_por']) && $this->nmgp_cmp_hidden['remitido_por'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['remitido_por']);
       $sStyleHidden_remitido_por = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_remitido_por = 'display: none;';
   $sStyleReadInp_remitido_por = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['remitido_por']) && $this->nmgp_cmp_readonly['remitido_por'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['remitido_por']);
       $sStyleReadLab_remitido_por = '';
       $sStyleReadInp_remitido_por = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['remitido_por']) && $this->nmgp_cmp_hidden['remitido_por'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="remitido_por" value="<?php echo $this->form_encode_input($remitido_por) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_remitido_por_line" id="hidden_field_data_remitido_por" style="<?php echo $sStyleHidden_remitido_por; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_remitido_por_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_remitido_por_label" style=""><span id="id_label_remitido_por"><?php echo $this->nm_new_label['remitido_por']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["remitido_por"]) &&  $this->nmgp_cmp_readonly["remitido_por"] == "on") { 

 ?>
<input type="hidden" name="remitido_por" value="<?php echo $this->form_encode_input($remitido_por) . "\">" . $remitido_por . ""; ?>
<?php } else { ?>
<span id="id_read_on_remitido_por" class="sc-ui-readonly-remitido_por css_remitido_por_line" style="<?php echo $sStyleReadLab_remitido_por; ?>"><?php echo $this->form_format_readonly("remitido_por", $this->form_encode_input($this->remitido_por)); ?></span><span id="id_read_off_remitido_por" class="css_read_off_remitido_por<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_remitido_por; ?>">
 <input class="sc-js-input scFormObjectOdd css_remitido_por_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_remitido_por" type=text name="remitido_por" value="<?php echo $this->form_encode_input($remitido_por) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=50 alt="{datatype: 'text', maxLength: 50, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none; position: absolute" id="id_error_display_remitido_por_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_remitido_por_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_remitido_por_dumb = ('' == $sStyleHidden_remitido_por) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_remitido_por_dumb" style="<?php echo $sStyleHidden_remitido_por_dumb; ?>"></TD>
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
    if (!isset($this->nm_new_label['primera_consulta']))
    {
        $this->nm_new_label['primera_consulta'] = "Seleccione la Primera Consulta";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $primera_consulta = $this->primera_consulta;
   $sStyleHidden_primera_consulta = '';
   if (isset($this->nmgp_cmp_hidden['primera_consulta']) && $this->nmgp_cmp_hidden['primera_consulta'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['primera_consulta']);
       $sStyleHidden_primera_consulta = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_primera_consulta = 'display: none;';
   $sStyleReadInp_primera_consulta = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['primera_consulta']) && $this->nmgp_cmp_readonly['primera_consulta'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['primera_consulta']);
       $sStyleReadLab_primera_consulta = '';
       $sStyleReadInp_primera_consulta = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['primera_consulta']) && $this->nmgp_cmp_hidden['primera_consulta'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="primera_consulta" value="<?php echo $this->form_encode_input($primera_consulta) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_primera_consulta_line" id="hidden_field_data_primera_consulta" style="<?php echo $sStyleHidden_primera_consulta; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_primera_consulta_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_primera_consulta_label" style=""><span id="id_label_primera_consulta"><?php echo $this->nm_new_label['primera_consulta']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["primera_consulta"]) &&  $this->nmgp_cmp_readonly["primera_consulta"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_primera_consulta']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_primera_consulta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_primera_consulta']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_primera_consulta'] = array(); 
}
if ($this->id_paciente != "")
{ 
   $this->nm_clear_val("id_paciente");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_primera_consulta']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_primera_consulta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_primera_consulta']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_primera_consulta'] = array(); 
    }

   $old_value_id_paciente = $this->id_paciente;
   $old_value_fecha_asign_req = $this->fecha_asign_req;
   $old_value_start_date = $this->start_date;
   $old_value_start_time = $this->start_time;
   $old_value_end_time = $this->end_time;
   $old_value_valor_consulta = $this->valor_consulta;
   $old_value_tipo_agenda = $this->tipo_agenda;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_id_paciente = $this->id_paciente;
   $unformatted_value_fecha_asign_req = $this->fecha_asign_req;
   $unformatted_value_start_date = $this->start_date;
   $unformatted_value_start_time = $this->start_time;
   $unformatted_value_end_time = $this->end_time;
   $unformatted_value_valor_consulta = $this->valor_consulta;
   $unformatted_value_tipo_agenda = $this->tipo_agenda;

   $nm_comando = "SELECT id_consulta, CONCAT(DATE(fecha),\" \", motivo_consulta)  FROM gs_consulta WHERE cita in (SELECT id from gs_agenda WHERE id_paciente = $this->id_paciente) AND control = 0 ORDER BY fecha, motivo_consulta";

   $this->id_paciente = $old_value_id_paciente;
   $this->fecha_asign_req = $old_value_fecha_asign_req;
   $this->start_date = $old_value_start_date;
   $this->start_time = $old_value_start_time;
   $this->end_time = $old_value_end_time;
   $this->valor_consulta = $old_value_valor_consulta;
   $this->tipo_agenda = $old_value_tipo_agenda;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_primera_consulta'][] = $rs->fields[0];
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
   $primera_consulta_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->primera_consulta_1))
          {
              foreach ($this->primera_consulta_1 as $tmp_primera_consulta)
              {
                  if (trim($tmp_primera_consulta) === trim($cadaselect[1])) { $primera_consulta_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->primera_consulta) === trim($cadaselect[1])) { $primera_consulta_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="primera_consulta" value="<?php echo $this->form_encode_input($primera_consulta) . "\">" . $primera_consulta_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_primera_consulta();
   $x = 0 ; 
   $primera_consulta_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->primera_consulta_1))
          {
              foreach ($this->primera_consulta_1 as $tmp_primera_consulta)
              {
                  if (trim($tmp_primera_consulta) === trim($cadaselect[1])) { $primera_consulta_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->primera_consulta) === trim($cadaselect[1])) { $primera_consulta_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_primera_consulta\" class=\"css_primera_consulta_line\" style=\"" .  $sStyleReadLab_primera_consulta . "\">" . $this->form_format_readonly("primera_consulta", $this->form_encode_input($primera_consulta_look)) . "</span><span id=\"id_read_off_primera_consulta\" class=\"css_read_off_primera_consulta css_primera_consulta_line\" style=\"" . $sStyleReadInp_primera_consulta . "\">";
   echo "<div id=\"idAjaxRadio_primera_consulta\" class=\"css_primera_consulta_line\" style=\"display: inline-block\">\r\n";
   $y = 0 ; 
   echo "<table cellspacing=0 cellpadding=0 border=0>\r\n";
   echo " <tr>\r\n";
   while (!empty($todo[$x])) 
   {
          $cadaradio = explode("?#?", $todo[$x]) ; 
          if ($cadaradio[1] == "@ ") {$cadaradio[1]= trim($cadaradio[1]); } ; 
          if ($y == 1)
          {
              echo " </tr>\r\n";
              echo " <tr>\r\n";
              $y = 0;
          }
          echo "  <td class=\"scFormDataFontOdd css_primera_consulta_line\">\r\n";
          $tempOptionId = "id-opt-primera_consulta-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"primera_consulta\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-primera_consulta sc-ui-radio-primera_consulta\"";
          if (trim($this->primera_consulta) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->primera_consulta)) 
              { 
                  echo " checked" ; 
              } 
          } 
          echo "  onClick=\"" . $sCheckInsert . "\" >" ; 
          echo "<label for=\"" . $tempOptionId . "\">" . $cadaradio[0] . "</label>";
          $x++ ; 
          $y++ ; 
          echo "  </font></td>\r\n";
   } 
   echo " </tr>\r\n";
   echo "</table>";
   echo "</div>\r\n";
   echo "</span>";
?> 
<?php  }?>
</td><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none; position: absolute" id="id_error_display_primera_consulta_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_primera_consulta_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_primera_consulta_dumb = ('' == $sStyleHidden_primera_consulta) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_primera_consulta_dumb" style="<?php echo $sStyleHidden_primera_consulta_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont">TELEMEDICINA</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['enlace_meets']))
    {
        $this->nm_new_label['enlace_meets'] = "Enlace Meets";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $enlace_meets = $this->enlace_meets;
   $sStyleHidden_enlace_meets = '';
   if (isset($this->nmgp_cmp_hidden['enlace_meets']) && $this->nmgp_cmp_hidden['enlace_meets'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['enlace_meets']);
       $sStyleHidden_enlace_meets = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_enlace_meets = 'display: none;';
   $sStyleReadInp_enlace_meets = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['enlace_meets']) && $this->nmgp_cmp_readonly['enlace_meets'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['enlace_meets']);
       $sStyleReadLab_enlace_meets = '';
       $sStyleReadInp_enlace_meets = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['enlace_meets']) && $this->nmgp_cmp_hidden['enlace_meets'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="enlace_meets" value="<?php echo $this->form_encode_input($enlace_meets) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_enlace_meets_line" id="hidden_field_data_enlace_meets" style="<?php echo $sStyleHidden_enlace_meets; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_enlace_meets_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_enlace_meets_label" style=""><span id="id_label_enlace_meets"><?php echo $this->nm_new_label['enlace_meets']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["enlace_meets"]) &&  $this->nmgp_cmp_readonly["enlace_meets"] == "on") { 

 ?>
<input type="hidden" name="enlace_meets" value="<?php echo $this->form_encode_input($enlace_meets) . "\">" . $enlace_meets . ""; ?>
<?php } else { ?>
<span id="id_read_on_enlace_meets" class="sc-ui-readonly-enlace_meets css_enlace_meets_line" style="<?php echo $sStyleReadLab_enlace_meets; ?>"><?php echo $this->form_format_readonly("enlace_meets", $this->form_encode_input($this->enlace_meets)); ?></span><span id="id_read_off_enlace_meets" class="css_read_off_enlace_meets<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_enlace_meets; ?>">
 <input class="sc-js-input scFormObjectOdd css_enlace_meets_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_enlace_meets" type=text name="enlace_meets" value="<?php echo $this->form_encode_input($enlace_meets) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=100 alt="{datatype: 'text', maxLength: 100, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none; position: absolute" id="id_error_display_enlace_meets_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_enlace_meets_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['valor_consulta']))
    {
        $this->nm_new_label['valor_consulta'] = "Valor de la Consulta";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $valor_consulta = $this->valor_consulta;
   $sStyleHidden_valor_consulta = '';
   if (isset($this->nmgp_cmp_hidden['valor_consulta']) && $this->nmgp_cmp_hidden['valor_consulta'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['valor_consulta']);
       $sStyleHidden_valor_consulta = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_valor_consulta = 'display: none;';
   $sStyleReadInp_valor_consulta = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['valor_consulta']) && $this->nmgp_cmp_readonly['valor_consulta'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['valor_consulta']);
       $sStyleReadLab_valor_consulta = '';
       $sStyleReadInp_valor_consulta = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['valor_consulta']) && $this->nmgp_cmp_hidden['valor_consulta'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="valor_consulta" value="<?php echo $this->form_encode_input($valor_consulta) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_valor_consulta_line" id="hidden_field_data_valor_consulta" style="<?php echo $sStyleHidden_valor_consulta; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_valor_consulta_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_valor_consulta_label" style=""><span id="id_label_valor_consulta"><?php echo $this->nm_new_label['valor_consulta']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["valor_consulta"]) &&  $this->nmgp_cmp_readonly["valor_consulta"] == "on") { 

 ?>
<input type="hidden" name="valor_consulta" value="<?php echo $this->form_encode_input($valor_consulta) . "\">" . $valor_consulta . ""; ?>
<?php } else { ?>
<span id="id_read_on_valor_consulta" class="sc-ui-readonly-valor_consulta css_valor_consulta_line" style="<?php echo $sStyleReadLab_valor_consulta; ?>"><?php echo $this->form_format_readonly("valor_consulta", $this->form_encode_input($this->valor_consulta)); ?></span><span id="id_read_off_valor_consulta" class="css_read_off_valor_consulta<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_valor_consulta; ?>">
 <input class="sc-js-input scFormObjectOdd css_valor_consulta_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_valor_consulta" type=text name="valor_consulta" value="<?php echo $this->form_encode_input($valor_consulta) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['valor_consulta']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['valor_consulta']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['valor_consulta']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
<span class="css_valor_consulta_label scFormDataHelpOdd">&nbsp;Aplica unicamente para consultas de telemedicina para pagos por medios virtuales.
</span></td><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none; position: absolute" id="id_error_display_valor_consulta_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_valor_consulta_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['tipo_agenda']))
    {
        $this->nm_new_label['tipo_agenda'] = "Tipo Agenda";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tipo_agenda = $this->tipo_agenda;
   if (!isset($this->nmgp_cmp_hidden['tipo_agenda']))
   {
       $this->nmgp_cmp_hidden['tipo_agenda'] = 'off';
   }
   $sStyleHidden_tipo_agenda = '';
   if (isset($this->nmgp_cmp_hidden['tipo_agenda']) && $this->nmgp_cmp_hidden['tipo_agenda'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tipo_agenda']);
       $sStyleHidden_tipo_agenda = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tipo_agenda = 'display: none;';
   $sStyleReadInp_tipo_agenda = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tipo_agenda']) && $this->nmgp_cmp_readonly['tipo_agenda'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tipo_agenda']);
       $sStyleReadLab_tipo_agenda = '';
       $sStyleReadInp_tipo_agenda = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tipo_agenda']) && $this->nmgp_cmp_hidden['tipo_agenda'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="tipo_agenda" value="<?php echo $this->form_encode_input($tipo_agenda) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tipo_agenda_line" id="hidden_field_data_tipo_agenda" style="<?php echo $sStyleHidden_tipo_agenda; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tipo_agenda_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tipo_agenda_label" style=""><span id="id_label_tipo_agenda"><?php echo $this->nm_new_label['tipo_agenda']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_agenda"]) &&  $this->nmgp_cmp_readonly["tipo_agenda"] == "on") { 

 ?>
<input type="hidden" name="tipo_agenda" value="<?php echo $this->form_encode_input($tipo_agenda) . "\">" . $tipo_agenda . ""; ?>
<?php } else { ?>
<span id="id_read_on_tipo_agenda" class="sc-ui-readonly-tipo_agenda css_tipo_agenda_line" style="<?php echo $sStyleReadLab_tipo_agenda; ?>"><?php echo $this->form_format_readonly("tipo_agenda", $this->form_encode_input($this->tipo_agenda)); ?></span><span id="id_read_off_tipo_agenda" class="css_read_off_tipo_agenda<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_tipo_agenda; ?>">
 <input class="sc-js-input scFormObjectOdd css_tipo_agenda_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_tipo_agenda" type=text name="tipo_agenda" value="<?php echo $this->form_encode_input($tipo_agenda) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=3"; } ?> alt="{datatype: 'integer', maxLength: 3, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['tipo_agenda']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['tipo_agenda']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['tipo_agenda']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none; position: absolute" id="id_error_display_tipo_agenda_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_agenda_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_tipo_agenda_dumb = ('' == $sStyleHidden_tipo_agenda) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_tipo_agenda_dumb" style="<?php echo $sStyleHidden_tipo_agenda_dumb; ?>"></TD>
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
   if (!isset($this->nm_new_label['notificar']))
   {
       $this->nm_new_label['notificar'] = "Notificar por e_mail";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $notificar = $this->notificar;
   $sStyleHidden_notificar = '';
   if (isset($this->nmgp_cmp_hidden['notificar']) && $this->nmgp_cmp_hidden['notificar'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['notificar']);
       $sStyleHidden_notificar = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_notificar = 'display: none;';
   $sStyleReadInp_notificar = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['notificar']) && $this->nmgp_cmp_readonly['notificar'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['notificar']);
       $sStyleReadLab_notificar = '';
       $sStyleReadInp_notificar = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['notificar']) && $this->nmgp_cmp_hidden['notificar'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="notificar" value="<?php echo $this->form_encode_input($this->notificar) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->notificar_1 = explode(";", trim($this->notificar));
  } 
  else
  {
      if (empty($this->notificar))
      {
          $this->notificar_1= array(); 
          $this->notificar= "";
      } 
      else
      {
          $this->notificar_1= $this->notificar; 
          $this->notificar= ""; 
          foreach ($this->notificar_1 as $cada_notificar)
          {
             if (!empty($notificar))
             {
                 $this->notificar.= ";"; 
             } 
             $this->notificar.= $cada_notificar; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_notificar_line" id="hidden_field_data_notificar" style="<?php echo $sStyleHidden_notificar; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_notificar_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_notificar_label" style=""><span id="id_label_notificar"><?php echo $this->nm_new_label['notificar']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["notificar"]) &&  $this->nmgp_cmp_readonly["notificar"] == "on") { 

$notificar_look = "";
 if ($this->notificar == "1") { $notificar_look .= "" ;} 
 if (empty($notificar_look)) { $notificar_look = $this->notificar; }
?>
<input type="hidden" name="notificar" value="<?php echo $this->form_encode_input($notificar) . "\">" . $notificar_look . ""; ?>
<?php } else { ?>

<?php

$notificar_look = "";
 if ($this->notificar == "1") { $notificar_look .= "" ;} 
 if (empty($notificar_look)) { $notificar_look = $this->notificar; }
?>
<span id="id_read_on_notificar" class="css_notificar_line" style="<?php echo $sStyleReadLab_notificar; ?>"><?php echo $this->form_format_readonly("notificar", $this->form_encode_input($notificar_look)); ?></span><span id="id_read_off_notificar" class="css_read_off_notificar css_notificar_line" style="<?php echo $sStyleReadInp_notificar; ?>"><?php echo "<div id=\"idAjaxCheckbox_notificar\" style=\"display: inline-block\" class=\"css_notificar_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_notificar_line"><?php $tempOptionId = "id-opt-notificar" . $sc_seq_vert . "-1"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-notificar sc-ui-checkbox-notificar" name="notificar[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['Lookup_notificar'][] = '1'; ?>
<?php  if (in_array("1", $this->notificar_1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>"></label></TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none; position: absolute" id="id_error_display_notificar_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_notificar_text"></span></td></tr></table></td></tr></table> </TD>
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
<?php
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['run_iframe'] != "R")
{
    $NM_btn = false;
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['new'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bnovo", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_new_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-9", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!$this->Embutida_call || $this->sc_evento == "novo" || $this->sc_evento == "insert" || $this->sc_evento == "incluir")) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bincluir", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_ins_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-10", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['update'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "balterar", "scBtnFn_sys_format_alt()", "scBtnFn_sys_format_alt()", "sc_b_upd_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-11", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['delete'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bexcluir", "scBtnFn_sys_format_exc()", "scBtnFn_sys_format_exc()", "sc_b_del_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-12", "", "");?>
 
<?php
        $NM_btn = true;
    }
        $sCondStyle = '';
?>
       <?php
if (is_file($this->Ini->root . $this->Ini->path_img_global . $this->Ini->Img_sep_form))
{
    if ($NM_btn)
    {
        $NM_btn = false;
        $NM_ult_sep = "NM_sep_2";
        echo "<img id=\"NM_sep_2\" style=\"vertical-align: middle\" src=\"" . $this->Ini->path_botoes . $this->Ini->Img_sep_form . "\" />";
    }
}
?>
 
<?php
?> 
     </td> 
     <td nowrap align="center" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
?> 
     </td> 
     <td nowrap align="right" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
    if ('' != $this->url_webhelp) {
        $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bhelp", "scBtnFn_sys_format_hlp()", "scBtnFn_sys_format_hlp()", "sc_b_hlp_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ((!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-14", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ((!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-15", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ((!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-16", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['run_iframe'] != "R")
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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("gs_agenda_especialista_mob");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("gs_agenda_especialista_mob");
 parent.scAjaxDetailHeight("gs_agenda_especialista_mob", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("gs_agenda_especialista_mob", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("gs_agenda_especialista_mob", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['sc_modal'])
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
	function scBtnFn_nuevo_paciente() {
		if ($("#sc_nuevo_paciente_top").length && $("#sc_nuevo_paciente_top").is(":visible")) {
			sc_btn_nuevo_paciente()
			 return;
		}
	}
	function scBtnFn_multifecha() {
		if ($("#sc_multifecha_top").length && $("#sc_multifecha_top").is(":visible")) {
			sc_btn_multifecha()
			 return;
		}
	}
	function scBtnFn_sys_format_inc() {
		if ($("#sc_b_new_b.sc-unique-btn-1").length && $("#sc_b_new_b.sc-unique-btn-1").is(":visible")) {
			nm_move ('novo');
			 return;
		}
		if ($("#sc_b_ins_b.sc-unique-btn-2").length && $("#sc_b_ins_b.sc-unique-btn-2").is(":visible")) {
			nm_atualiza ('incluir');
			 return;
		}
		if ($("#sc_b_new_b.sc-unique-btn-9").length && $("#sc_b_new_b.sc-unique-btn-9").is(":visible")) {
			nm_move ('novo');
			 return;
		}
		if ($("#sc_b_ins_b.sc-unique-btn-10").length && $("#sc_b_ins_b.sc-unique-btn-10").is(":visible")) {
			nm_atualiza ('incluir');
			 return;
		}
	}
	function scBtnFn_sys_format_alt() {
		if ($("#sc_b_upd_b.sc-unique-btn-3").length && $("#sc_b_upd_b.sc-unique-btn-3").is(":visible")) {
			nm_atualiza ('alterar');
			 return;
		}
		if ($("#sc_b_upd_b.sc-unique-btn-11").length && $("#sc_b_upd_b.sc-unique-btn-11").is(":visible")) {
			nm_atualiza ('alterar');
			 return;
		}
	}
	function scBtnFn_sys_format_exc() {
		if ($("#sc_b_del_b.sc-unique-btn-4").length && $("#sc_b_del_b.sc-unique-btn-4").is(":visible")) {
			nm_atualiza ('excluir');
			 return;
		}
		if ($("#sc_b_del_b.sc-unique-btn-12").length && $("#sc_b_del_b.sc-unique-btn-12").is(":visible")) {
			nm_atualiza ('excluir');
			 return;
		}
	}
	function scBtnFn_sys_separator() {
		if ($("#sys_separator.sc-unique-btn-5").length && $("#sys_separator.sc-unique-btn-5").is(":visible")) {
			return false;
			 return;
		}
		if ($("#sys_separator.sc-unique-btn-13").length && $("#sys_separator.sc-unique-btn-13").is(":visible")) {
			return false;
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
		if ($("#sc_b_sai_b.sc-unique-btn-6").length && $("#sc_b_sai_b.sc-unique-btn-6").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_b.sc-unique-btn-7").length && $("#sc_b_sai_b.sc-unique-btn-7").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_b.sc-unique-btn-8").length && $("#sc_b_sai_b.sc-unique-btn-8").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_b.sc-unique-btn-14").length && $("#sc_b_sai_b.sc-unique-btn-14").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_b.sc-unique-btn-15").length && $("#sc_b_sai_b.sc-unique-btn-15").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_b.sc-unique-btn-16").length && $("#sc_b_sai_b.sc-unique-btn-16").is(":visible")) {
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
$_SESSION['sc_session'][$this->Ini->sc_page]['gs_agenda_especialista_mob']['buttonStatus'] = $this->nmgp_botoes;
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
