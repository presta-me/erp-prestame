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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>gs_form_consulta/gs_form_consulta_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("gs_form_consulta_mob_sajax_js.php");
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

 function REFRESH_DETALLE() {
  {
  var fram = document.getElementById('nmsc_iframe_liga_gs_form_diagnostico');
  var srcant = fram.src;
  fram.src='';
  fram.src=srcant
  resizeIframe(consulta);
  }
  
 } // REFRESH_DETALLE
<?php

include_once('gs_form_consulta_mob_jquery.php');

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

  $("#hidden_bloco_6").each(function() {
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
    "hidden_bloco_6": false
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


  $(".sc-ui-autocomp-enf_cie10", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "enf_cie10" != sId ? sId.substr(9) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_gs_form_consulta_mob_event_enf_cie10_onchange) { do_ajax_gs_form_consulta_mob_event_enf_cie10_onchange(sRow); }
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
     url: "gs_form_consulta_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_enf_cie10",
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
    var sId = $(this).attr("id").substr(6), sRow = 'enf_cie10' != sId ? sId.substr(9) : '';
    if ("" == $(this).val()) {
     do_ajax_gs_form_consulta_mob_event_enf_cie10_onchange(sRow);
    }
   },
   focus: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'enf_cie10' != sId ? sId.substr(9) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'enf_cie10' != sId ? sId.substr(9) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    do_ajax_gs_form_consulta_mob_event_enf_cie10_onchange(sRow);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_enf_cie10", elem).on("focus", function() {
    $("#id_sc_field_enf_cie10").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_enf_cie10").trigger("blur");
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
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['recarga'];
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
    $remove_border = '';
    $vertical_center = '';
?>
<body class="scFormPage" style="<?php echo $remove_margin . $str_iframe_body . $vertical_center; ?>">
<?php

if (isset($_SESSION['scriptcase']['gs_form_consulta']['error_buffer']) && '' != $_SESSION['scriptcase']['gs_form_consulta']['error_buffer'])
{
    echo $_SESSION['scriptcase']['gs_form_consulta']['error_buffer'];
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
 include_once("gs_form_consulta_mob_js0.php");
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
               action="gs_form_consulta_mob.php" 
               target="_self">
<input type="hidden" name="nmgp_url_saida" value="">
<?php
if ('novo' == $this->nmgp_opcao || 'incluir' == $this->nmgp_opcao)
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['insert_validation'] = md5(time() . rand(1, 99999));
?>
<input type="hidden" name="nmgp_ins_valid" value="<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['insert_validation']; ?>">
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
$_SESSION['scriptcase']['error_span_title']['gs_form_consulta_mob'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['gs_form_consulta_mob'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['run_iframe'] != "R")
{
    $NM_btn = false;
      if ($this->nmgp_botoes['qsearch'] == "on" && $opcao_botoes != "novo")
      {
          $OPC_cmp = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['fast_search'][0] : "";
          $OPC_arg = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['fast_search'][1] : "";
          $OPC_dat = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['fast_search'][2] : "";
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
    if (($opcao_botoes == "novo") && (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && ($nm_apl_dependente != 1 || $this->nm_Start_new) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['run_iframe'] != "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = (($this->nm_flag_saida_novo == "S" || ($this->nm_Start_new && !$this->aba_iframe)) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-14", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['run_iframe'] == "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = ($this->nm_flag_saida_novo == "S" && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-15", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-16", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-17", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['empty_filter'] = true;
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
    if (!isset($this->nm_new_label['fecha']))
    {
        $this->nm_new_label['fecha'] = "Fecha";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $old_dt_fecha = $this->fecha;
   if (strlen($this->fecha_hora) > 8 ) {$this->fecha_hora = substr($this->fecha_hora, 0, 8);}
   $this->fecha .= ' ' . $this->fecha_hora;
   $this->fecha  = trim($this->fecha);
   $fecha = $this->fecha;
   $sStyleHidden_fecha = '';
   if (isset($this->nmgp_cmp_hidden['fecha']) && $this->nmgp_cmp_hidden['fecha'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fecha']);
       $sStyleHidden_fecha = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fecha = 'display: none;';
   $sStyleReadInp_fecha = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fecha']) && $this->nmgp_cmp_readonly['fecha'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fecha']);
       $sStyleReadLab_fecha = '';
       $sStyleReadInp_fecha = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fecha']) && $this->nmgp_cmp_hidden['fecha'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fecha" value="<?php echo $this->form_encode_input($fecha) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fecha_line" id="hidden_field_data_fecha" style="<?php echo $sStyleHidden_fecha; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fecha_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fecha_label" style=""><span id="id_label_fecha"><?php echo $this->nm_new_label['fecha']; ?></span></span><br><input type="hidden" name="fecha" value="<?php echo $this->form_encode_input($fecha); ?>"><span id="id_ajax_label_fecha"><?php echo nl2br($fecha); ?></span>
<?php
$tmp_form_data = $this->field_config['fecha']['date_format'];
$tmp_form_data = str_replace('aaaa', 'yyyy', $tmp_form_data);
$tmp_form_data = str_replace('dd'  , $this->Ini->Nm_lang['lang_othr_date_days'], $tmp_form_data);
$tmp_form_data = str_replace('mm'  , $this->Ini->Nm_lang['lang_othr_date_mnth'], $tmp_form_data);
$tmp_form_data = str_replace('yyyy', $this->Ini->Nm_lang['lang_othr_date_year'], $tmp_form_data);
$tmp_form_data = str_replace('hh'  , $this->Ini->Nm_lang['lang_othr_date_hour'], $tmp_form_data);
$tmp_form_data = str_replace('ii'  , $this->Ini->Nm_lang['lang_othr_date_mint'], $tmp_form_data);
$tmp_form_data = str_replace('ss'  , $this->Ini->Nm_lang['lang_othr_date_scnd'], $tmp_form_data);
$tmp_form_data = str_replace(';'   , ' '                                       , $tmp_form_data);
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fecha_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>
<?php
   $this->fecha = $old_dt_fecha;
?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['edad']))
    {
        $this->nm_new_label['edad'] = "Edad";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $edad = $this->edad;
   $sStyleHidden_edad = '';
   if (isset($this->nmgp_cmp_hidden['edad']) && $this->nmgp_cmp_hidden['edad'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['edad']);
       $sStyleHidden_edad = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_edad = 'display: none;';
   $sStyleReadInp_edad = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['edad']) && $this->nmgp_cmp_readonly['edad'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['edad']);
       $sStyleReadLab_edad = '';
       $sStyleReadInp_edad = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['edad']) && $this->nmgp_cmp_hidden['edad'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="edad" value="<?php echo $this->form_encode_input($edad) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_edad_line" id="hidden_field_data_edad" style="<?php echo $sStyleHidden_edad; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_edad_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_edad_label" style=""><span id="id_label_edad"><?php echo $this->nm_new_label['edad']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['php_cmp_required']['edad']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['php_cmp_required']['edad'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br><input type="hidden" name="edad" value="<?php echo $this->form_encode_input($edad); ?>"><span id="id_ajax_label_edad"><?php echo nl2br($edad); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_edad_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_edad_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['motivo_consulta']))
    {
        $this->nm_new_label['motivo_consulta'] = "Motivo de Consulta";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $motivo_consulta = $this->motivo_consulta;
   $sStyleHidden_motivo_consulta = '';
   if (isset($this->nmgp_cmp_hidden['motivo_consulta']) && $this->nmgp_cmp_hidden['motivo_consulta'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['motivo_consulta']);
       $sStyleHidden_motivo_consulta = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_motivo_consulta = 'display: none;';
   $sStyleReadInp_motivo_consulta = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['motivo_consulta']) && $this->nmgp_cmp_readonly['motivo_consulta'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['motivo_consulta']);
       $sStyleReadLab_motivo_consulta = '';
       $sStyleReadInp_motivo_consulta = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['motivo_consulta']) && $this->nmgp_cmp_hidden['motivo_consulta'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="motivo_consulta" value="<?php echo $this->form_encode_input($motivo_consulta) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_motivo_consulta_line" id="hidden_field_data_motivo_consulta" style="<?php echo $sStyleHidden_motivo_consulta; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_motivo_consulta_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_motivo_consulta_label" style=""><span id="id_label_motivo_consulta"><?php echo $this->nm_new_label['motivo_consulta']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['php_cmp_required']['motivo_consulta']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['php_cmp_required']['motivo_consulta'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php
$motivo_consulta_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($motivo_consulta));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["motivo_consulta"]) &&  $this->nmgp_cmp_readonly["motivo_consulta"] == "on") { 

 ?>
<input type="hidden" name="motivo_consulta" value="<?php echo $this->form_encode_input($motivo_consulta) . "\">" . $motivo_consulta_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_motivo_consulta" class="sc-ui-readonly-motivo_consulta css_motivo_consulta_line" style="<?php echo $sStyleReadLab_motivo_consulta; ?>"><?php echo $this->form_format_readonly("motivo_consulta", $this->form_encode_input($motivo_consulta_val)); ?></span><span id="id_read_off_motivo_consulta" class="css_read_off_motivo_consulta<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_motivo_consulta; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_motivo_consulta_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="motivo_consulta" id="id_sc_field_motivo_consulta" rows="4" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $motivo_consulta; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_motivo_consulta_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_motivo_consulta_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['enf_actual']))
    {
        $this->nm_new_label['enf_actual'] = "Enfermedad Actual";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $enf_actual = $this->enf_actual;
   $sStyleHidden_enf_actual = '';
   if (isset($this->nmgp_cmp_hidden['enf_actual']) && $this->nmgp_cmp_hidden['enf_actual'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['enf_actual']);
       $sStyleHidden_enf_actual = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_enf_actual = 'display: none;';
   $sStyleReadInp_enf_actual = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['enf_actual']) && $this->nmgp_cmp_readonly['enf_actual'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['enf_actual']);
       $sStyleReadLab_enf_actual = '';
       $sStyleReadInp_enf_actual = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['enf_actual']) && $this->nmgp_cmp_hidden['enf_actual'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="enf_actual" value="<?php echo $this->form_encode_input($enf_actual) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_enf_actual_line" id="hidden_field_data_enf_actual" style="<?php echo $sStyleHidden_enf_actual; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_enf_actual_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_enf_actual_label" style=""><span id="id_label_enf_actual"><?php echo $this->nm_new_label['enf_actual']; ?></span></span><br>
<?php
$enf_actual_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($enf_actual));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["enf_actual"]) &&  $this->nmgp_cmp_readonly["enf_actual"] == "on") { 

 ?>
<input type="hidden" name="enf_actual" value="<?php echo $this->form_encode_input($enf_actual) . "\">" . $enf_actual_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_enf_actual" class="sc-ui-readonly-enf_actual css_enf_actual_line" style="<?php echo $sStyleReadLab_enf_actual; ?>"><?php echo $this->form_format_readonly("enf_actual", $this->form_encode_input($enf_actual_val)); ?></span><span id="id_read_off_enf_actual" class="css_read_off_enf_actual<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_enf_actual; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_enf_actual_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="enf_actual" id="id_sc_field_enf_actual" rows="4" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $enf_actual; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_enf_actual_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_enf_actual_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_enf_actual_dumb = ('' == $sStyleHidden_enf_actual) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_enf_actual_dumb" style="<?php echo $sStyleHidden_enf_actual_dumb; ?>"></TD>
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
   if (!isset($this->nm_new_label['copia_motivo']))
   {
       $this->nm_new_label['copia_motivo'] = "";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $copia_motivo = $this->copia_motivo;
   $sStyleHidden_copia_motivo = '';
   if (isset($this->nmgp_cmp_hidden['copia_motivo']) && $this->nmgp_cmp_hidden['copia_motivo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['copia_motivo']);
       $sStyleHidden_copia_motivo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_copia_motivo = 'display: none;';
   $sStyleReadInp_copia_motivo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['copia_motivo']) && $this->nmgp_cmp_readonly['copia_motivo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['copia_motivo']);
       $sStyleReadLab_copia_motivo = '';
       $sStyleReadInp_copia_motivo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['copia_motivo']) && $this->nmgp_cmp_hidden['copia_motivo'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="copia_motivo" value="<?php echo $this->form_encode_input($this->copia_motivo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->copia_motivo_1 = explode(";", trim($this->copia_motivo));
  } 
  else
  {
      if (empty($this->copia_motivo))
      {
          $this->copia_motivo_1= array(); 
          $this->copia_motivo= "0";
      } 
      else
      {
          $this->copia_motivo_1= $this->copia_motivo; 
          $this->copia_motivo= ""; 
          foreach ($this->copia_motivo_1 as $cada_copia_motivo)
          {
             if (!empty($copia_motivo))
             {
                 $this->copia_motivo.= ";"; 
             } 
             $this->copia_motivo.= $cada_copia_motivo; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_copia_motivo_line" id="hidden_field_data_copia_motivo" style="<?php echo $sStyleHidden_copia_motivo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_copia_motivo_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["copia_motivo"]) &&  $this->nmgp_cmp_readonly["copia_motivo"] == "on") { 

$copia_motivo_look = "";
 if ($this->copia_motivo == "1") { $copia_motivo_look .= "Grabar en la primera consulta" ;} 
 if (empty($copia_motivo_look)) { $copia_motivo_look = $this->copia_motivo; }
?>
<input type="hidden" name="copia_motivo" value="<?php echo $this->form_encode_input($copia_motivo) . "\">" . $copia_motivo_look . ""; ?>
<?php } else { ?>

<?php

$copia_motivo_look = "";
 if ($this->copia_motivo == "1") { $copia_motivo_look .= "Grabar en la primera consulta" ;} 
 if (empty($copia_motivo_look)) { $copia_motivo_look = $this->copia_motivo; }
?>
<span id="id_read_on_copia_motivo" class="css_copia_motivo_line" style="<?php echo $sStyleReadLab_copia_motivo; ?>"><?php echo $this->form_format_readonly("copia_motivo", $this->form_encode_input($copia_motivo_look)); ?></span><span id="id_read_off_copia_motivo" class="css_read_off_copia_motivo css_copia_motivo_line" style="<?php echo $sStyleReadInp_copia_motivo; ?>"><?php echo "<div id=\"idAjaxCheckbox_copia_motivo\" style=\"display: inline-block\" class=\"css_copia_motivo_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_copia_motivo_line"><?php $tempOptionId = "id-opt-copia_motivo" . $sc_seq_vert . "-1"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-copia_motivo sc-ui-checkbox-copia_motivo" name="copia_motivo[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_copia_motivo'][] = '1'; ?>
<?php  if (in_array("1", $this->copia_motivo_1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>">Grabar en la primera consulta</label></TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_copia_motivo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_copia_motivo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_copia_motivo_dumb = ('' == $sStyleHidden_copia_motivo) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_copia_motivo_dumb" style="<?php echo $sStyleHidden_copia_motivo_dumb; ?>"></TD>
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
    if (!isset($this->nm_new_label['origen_enfermedad']))
    {
        $this->nm_new_label['origen_enfermedad'] = "Origen de la Enfermedad";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $origen_enfermedad = $this->origen_enfermedad;
   $sStyleHidden_origen_enfermedad = '';
   if (isset($this->nmgp_cmp_hidden['origen_enfermedad']) && $this->nmgp_cmp_hidden['origen_enfermedad'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['origen_enfermedad']);
       $sStyleHidden_origen_enfermedad = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_origen_enfermedad = 'display: none;';
   $sStyleReadInp_origen_enfermedad = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['origen_enfermedad']) && $this->nmgp_cmp_readonly['origen_enfermedad'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['origen_enfermedad']);
       $sStyleReadLab_origen_enfermedad = '';
       $sStyleReadInp_origen_enfermedad = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['origen_enfermedad']) && $this->nmgp_cmp_hidden['origen_enfermedad'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="origen_enfermedad" value="<?php echo $this->form_encode_input($origen_enfermedad) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_origen_enfermedad_line" id="hidden_field_data_origen_enfermedad" style="<?php echo $sStyleHidden_origen_enfermedad; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_origen_enfermedad_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_origen_enfermedad_label" style=""><span id="id_label_origen_enfermedad"><?php echo $this->nm_new_label['origen_enfermedad']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['php_cmp_required']['origen_enfermedad']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['php_cmp_required']['origen_enfermedad'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["origen_enfermedad"]) &&  $this->nmgp_cmp_readonly["origen_enfermedad"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_origen_enfermedad']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_origen_enfermedad'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_origen_enfermedad']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_origen_enfermedad'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_origen_enfermedad']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_origen_enfermedad'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_origen_enfermedad']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_origen_enfermedad'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha_hora = $this->fecha_hora;
   $old_value_temperatura = $this->temperatura;
   $old_value_saturometria = $this->saturometria;
   $old_value_frec_respiratoria = $this->frec_respiratoria;
   $old_value_frec_cardiaca = $this->frec_cardiaca;
   $old_value_presion_sistolica = $this->presion_sistolica;
   $old_value_presion_diastolica = $this->presion_diastolica;
   $old_value_talla = $this->talla;
   $old_value_peso = $this->peso;
   $old_value_imc = $this->imc;
   $old_value_enf_cie10 = $this->enf_cie10;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_hora = $this->fecha_hora;
   $unformatted_value_temperatura = $this->temperatura;
   $unformatted_value_saturometria = $this->saturometria;
   $unformatted_value_frec_respiratoria = $this->frec_respiratoria;
   $unformatted_value_frec_cardiaca = $this->frec_cardiaca;
   $unformatted_value_presion_sistolica = $this->presion_sistolica;
   $unformatted_value_presion_diastolica = $this->presion_diastolica;
   $unformatted_value_talla = $this->talla;
   $unformatted_value_peso = $this->peso;
   $unformatted_value_imc = $this->imc;
   $unformatted_value_enf_cie10 = $this->enf_cie10;

   $copia_diagnostico_val_str = "''";
   if (!empty($this->copia_diagnostico))
   {
       if (is_array($this->copia_diagnostico))
       {
           $Tmp_array = $this->copia_diagnostico;
       }
       else
       {
           $Tmp_array = explode(";", $this->copia_diagnostico);
       }
       $copia_diagnostico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $copia_diagnostico_val_str)
          {
             $copia_diagnostico_val_str .= ", ";
          }
          $copia_diagnostico_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $copia_motivo_val_str = "''";
   if (!empty($this->copia_motivo))
   {
       if (is_array($this->copia_motivo))
       {
           $Tmp_array = $this->copia_motivo;
       }
       else
       {
           $Tmp_array = explode(";", $this->copia_motivo);
       }
       $copia_motivo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $copia_motivo_val_str)
          {
             $copia_motivo_val_str .= ", ";
          }
          $copia_motivo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $copia_origen_val_str = "''";
   if (!empty($this->copia_origen))
   {
       if (is_array($this->copia_origen))
       {
           $Tmp_array = $this->copia_origen;
       }
       else
       {
           $Tmp_array = explode(";", $this->copia_origen);
       }
       $copia_origen_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $copia_origen_val_str)
          {
             $copia_origen_val_str .= ", ";
          }
          $copia_origen_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_origen, origen  FROM gs_list_origenenfermedad  ORDER BY id_origen";

   $this->fecha = $old_value_fecha;
   $this->fecha_hora = $old_value_fecha_hora;
   $this->temperatura = $old_value_temperatura;
   $this->saturometria = $old_value_saturometria;
   $this->frec_respiratoria = $old_value_frec_respiratoria;
   $this->frec_cardiaca = $old_value_frec_cardiaca;
   $this->presion_sistolica = $old_value_presion_sistolica;
   $this->presion_diastolica = $old_value_presion_diastolica;
   $this->talla = $old_value_talla;
   $this->peso = $old_value_peso;
   $this->imc = $old_value_imc;
   $this->enf_cie10 = $old_value_enf_cie10;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_origen_enfermedad'][] = $rs->fields[0];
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
   $origen_enfermedad_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->origen_enfermedad_1))
          {
              foreach ($this->origen_enfermedad_1 as $tmp_origen_enfermedad)
              {
                  if (trim($tmp_origen_enfermedad) === trim($cadaselect[1])) { $origen_enfermedad_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->origen_enfermedad) === trim($cadaselect[1])) { $origen_enfermedad_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="origen_enfermedad" value="<?php echo $this->form_encode_input($origen_enfermedad) . "\">" . $origen_enfermedad_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_origen_enfermedad();
   $x = 0 ; 
   $origen_enfermedad_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->origen_enfermedad_1))
          {
              foreach ($this->origen_enfermedad_1 as $tmp_origen_enfermedad)
              {
                  if (trim($tmp_origen_enfermedad) === trim($cadaselect[1])) { $origen_enfermedad_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->origen_enfermedad) === trim($cadaselect[1])) { $origen_enfermedad_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_origen_enfermedad\" class=\"css_origen_enfermedad_line\" style=\"" .  $sStyleReadLab_origen_enfermedad . "\">" . $this->form_format_readonly("origen_enfermedad", $this->form_encode_input($origen_enfermedad_look)) . "</span><span id=\"id_read_off_origen_enfermedad\" class=\"css_read_off_origen_enfermedad css_origen_enfermedad_line\" style=\"" . $sStyleReadInp_origen_enfermedad . "\">";
   echo "<div id=\"idAjaxRadio_origen_enfermedad\" class=\"css_origen_enfermedad_line\" style=\"display: inline-block\">\r\n";
   $y = 0 ; 
   echo "<table cellspacing=0 cellpadding=0 border=0>\r\n";
   echo " <tr>\r\n";
   while (!empty($todo[$x])) 
   {
          $cadaradio = explode("?#?", $todo[$x]) ; 
          if ($cadaradio[1] == "@ ") {$cadaradio[1]= trim($cadaradio[1]); } ; 
          if ($y == 5)
          {
              echo " </tr>\r\n";
              echo " <tr>\r\n";
              $y = 0;
          }
          echo "  <td class=\"scFormDataFontOdd css_origen_enfermedad_line\">\r\n";
          $tempOptionId = "id-opt-origen_enfermedad-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"origen_enfermedad\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-origen_enfermedad sc-ui-radio-origen_enfermedad\"";
          if (trim($this->origen_enfermedad) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->origen_enfermedad)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_origen_enfermedad_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_origen_enfermedad_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_origen_enfermedad_dumb = ('' == $sStyleHidden_origen_enfermedad) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_origen_enfermedad_dumb" style="<?php echo $sStyleHidden_origen_enfermedad_dumb; ?>"></TD>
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
   if (!isset($this->nm_new_label['copia_origen']))
   {
       $this->nm_new_label['copia_origen'] = "copia_origen";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $copia_origen = $this->copia_origen;
   $sStyleHidden_copia_origen = '';
   if (isset($this->nmgp_cmp_hidden['copia_origen']) && $this->nmgp_cmp_hidden['copia_origen'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['copia_origen']);
       $sStyleHidden_copia_origen = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_copia_origen = 'display: none;';
   $sStyleReadInp_copia_origen = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['copia_origen']) && $this->nmgp_cmp_readonly['copia_origen'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['copia_origen']);
       $sStyleReadLab_copia_origen = '';
       $sStyleReadInp_copia_origen = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['copia_origen']) && $this->nmgp_cmp_hidden['copia_origen'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="copia_origen" value="<?php echo $this->form_encode_input($this->copia_origen) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->copia_origen_1 = explode(";", trim($this->copia_origen));
  } 
  else
  {
      if (empty($this->copia_origen))
      {
          $this->copia_origen_1= array(); 
          $this->copia_origen= "0";
      } 
      else
      {
          $this->copia_origen_1= $this->copia_origen; 
          $this->copia_origen= ""; 
          foreach ($this->copia_origen_1 as $cada_copia_origen)
          {
             if (!empty($copia_origen))
             {
                 $this->copia_origen.= ";"; 
             } 
             $this->copia_origen.= $cada_copia_origen; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_copia_origen_line" id="hidden_field_data_copia_origen" style="<?php echo $sStyleHidden_copia_origen; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_copia_origen_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["copia_origen"]) &&  $this->nmgp_cmp_readonly["copia_origen"] == "on") { 

$copia_origen_look = "";
 if ($this->copia_origen == "1") { $copia_origen_look .= "Grabar en la primera consulta" ;} 
 if (empty($copia_origen_look)) { $copia_origen_look = $this->copia_origen; }
?>
<input type="hidden" name="copia_origen" value="<?php echo $this->form_encode_input($copia_origen) . "\">" . $copia_origen_look . ""; ?>
<?php } else { ?>

<?php

$copia_origen_look = "";
 if ($this->copia_origen == "1") { $copia_origen_look .= "Grabar en la primera consulta" ;} 
 if (empty($copia_origen_look)) { $copia_origen_look = $this->copia_origen; }
?>
<span id="id_read_on_copia_origen" class="css_copia_origen_line" style="<?php echo $sStyleReadLab_copia_origen; ?>"><?php echo $this->form_format_readonly("copia_origen", $this->form_encode_input($copia_origen_look)); ?></span><span id="id_read_off_copia_origen" class="css_read_off_copia_origen css_copia_origen_line" style="<?php echo $sStyleReadInp_copia_origen; ?>"><?php echo "<div id=\"idAjaxCheckbox_copia_origen\" style=\"display: inline-block\" class=\"css_copia_origen_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_copia_origen_line"><?php $tempOptionId = "id-opt-copia_origen" . $sc_seq_vert . "-1"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-copia_origen sc-ui-checkbox-copia_origen" name="copia_origen[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_copia_origen'][] = '1'; ?>
<?php  if (in_array("1", $this->copia_origen_1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>">Grabar en la primera consulta</label></TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_copia_origen_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_copia_origen_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_copia_origen_dumb = ('' == $sStyleHidden_copia_origen) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_copia_origen_dumb" style="<?php echo $sStyleHidden_copia_origen_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont">Examen Fisico</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['temperatura']))
    {
        $this->nm_new_label['temperatura'] = "Temperatura (°C)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $temperatura = $this->temperatura;
   $sStyleHidden_temperatura = '';
   if (isset($this->nmgp_cmp_hidden['temperatura']) && $this->nmgp_cmp_hidden['temperatura'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['temperatura']);
       $sStyleHidden_temperatura = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_temperatura = 'display: none;';
   $sStyleReadInp_temperatura = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['temperatura']) && $this->nmgp_cmp_readonly['temperatura'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['temperatura']);
       $sStyleReadLab_temperatura = '';
       $sStyleReadInp_temperatura = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['temperatura']) && $this->nmgp_cmp_hidden['temperatura'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="temperatura" value="<?php echo $this->form_encode_input($temperatura) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_temperatura_line" id="hidden_field_data_temperatura" style="<?php echo $sStyleHidden_temperatura; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_temperatura_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_temperatura_label" style=""><span id="id_label_temperatura"><?php echo $this->nm_new_label['temperatura']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["temperatura"]) &&  $this->nmgp_cmp_readonly["temperatura"] == "on") { 

 ?>
<input type="hidden" name="temperatura" value="<?php echo $this->form_encode_input($temperatura) . "\">" . $temperatura . ""; ?>
<?php } else { ?>
<span id="id_read_on_temperatura" class="sc-ui-readonly-temperatura css_temperatura_line" style="<?php echo $sStyleReadLab_temperatura; ?>"><?php echo $this->form_format_readonly("temperatura", $this->form_encode_input($this->temperatura)); ?></span><span id="id_read_off_temperatura" class="css_read_off_temperatura<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_temperatura; ?>">
 <input class="sc-js-input scFormObjectOdd css_temperatura_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_temperatura" type=text name="temperatura" value="<?php echo $this->form_encode_input($temperatura) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=5"; } ?> alt="{datatype: 'decimal', maxLength: 5, precision: 1, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['temperatura']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['temperatura']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['temperatura']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['temperatura']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_temperatura_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_temperatura_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['saturometria']))
    {
        $this->nm_new_label['saturometria'] = "Saturometría (%)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $saturometria = $this->saturometria;
   $sStyleHidden_saturometria = '';
   if (isset($this->nmgp_cmp_hidden['saturometria']) && $this->nmgp_cmp_hidden['saturometria'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['saturometria']);
       $sStyleHidden_saturometria = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_saturometria = 'display: none;';
   $sStyleReadInp_saturometria = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['saturometria']) && $this->nmgp_cmp_readonly['saturometria'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['saturometria']);
       $sStyleReadLab_saturometria = '';
       $sStyleReadInp_saturometria = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['saturometria']) && $this->nmgp_cmp_hidden['saturometria'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="saturometria" value="<?php echo $this->form_encode_input($saturometria) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_saturometria_line" id="hidden_field_data_saturometria" style="<?php echo $sStyleHidden_saturometria; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_saturometria_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_saturometria_label" style=""><span id="id_label_saturometria"><?php echo $this->nm_new_label['saturometria']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["saturometria"]) &&  $this->nmgp_cmp_readonly["saturometria"] == "on") { 

 ?>
<input type="hidden" name="saturometria" value="<?php echo $this->form_encode_input($saturometria) . "\">" . $saturometria . ""; ?>
<?php } else { ?>
<span id="id_read_on_saturometria" class="sc-ui-readonly-saturometria css_saturometria_line" style="<?php echo $sStyleReadLab_saturometria; ?>"><?php echo $this->form_format_readonly("saturometria", $this->form_encode_input($this->saturometria)); ?></span><span id="id_read_off_saturometria" class="css_read_off_saturometria<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_saturometria; ?>">
 <input class="sc-js-input scFormObjectOdd css_saturometria_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_saturometria" type=text name="saturometria" value="<?php echo $this->form_encode_input($saturometria) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=3"; } ?> alt="{datatype: 'integer', maxLength: 3, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['saturometria']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['saturometria']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['saturometria']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_saturometria_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_saturometria_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['frec_respiratoria']))
    {
        $this->nm_new_label['frec_respiratoria'] = "Frecuencia Respiratoria";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $frec_respiratoria = $this->frec_respiratoria;
   $sStyleHidden_frec_respiratoria = '';
   if (isset($this->nmgp_cmp_hidden['frec_respiratoria']) && $this->nmgp_cmp_hidden['frec_respiratoria'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['frec_respiratoria']);
       $sStyleHidden_frec_respiratoria = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_frec_respiratoria = 'display: none;';
   $sStyleReadInp_frec_respiratoria = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['frec_respiratoria']) && $this->nmgp_cmp_readonly['frec_respiratoria'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['frec_respiratoria']);
       $sStyleReadLab_frec_respiratoria = '';
       $sStyleReadInp_frec_respiratoria = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['frec_respiratoria']) && $this->nmgp_cmp_hidden['frec_respiratoria'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="frec_respiratoria" value="<?php echo $this->form_encode_input($frec_respiratoria) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_frec_respiratoria_line" id="hidden_field_data_frec_respiratoria" style="<?php echo $sStyleHidden_frec_respiratoria; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_frec_respiratoria_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_frec_respiratoria_label" style=""><span id="id_label_frec_respiratoria"><?php echo $this->nm_new_label['frec_respiratoria']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["frec_respiratoria"]) &&  $this->nmgp_cmp_readonly["frec_respiratoria"] == "on") { 

 ?>
<input type="hidden" name="frec_respiratoria" value="<?php echo $this->form_encode_input($frec_respiratoria) . "\">" . $frec_respiratoria . ""; ?>
<?php } else { ?>
<span id="id_read_on_frec_respiratoria" class="sc-ui-readonly-frec_respiratoria css_frec_respiratoria_line" style="<?php echo $sStyleReadLab_frec_respiratoria; ?>"><?php echo $this->form_format_readonly("frec_respiratoria", $this->form_encode_input($this->frec_respiratoria)); ?></span><span id="id_read_off_frec_respiratoria" class="css_read_off_frec_respiratoria<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_frec_respiratoria; ?>">
 <input class="sc-js-input scFormObjectOdd css_frec_respiratoria_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_frec_respiratoria" type=text name="frec_respiratoria" value="<?php echo $this->form_encode_input($frec_respiratoria) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=3"; } ?> alt="{datatype: 'integer', maxLength: 3, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['frec_respiratoria']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['frec_respiratoria']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['frec_respiratoria']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_frec_respiratoria_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_frec_respiratoria_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['frec_cardiaca']))
    {
        $this->nm_new_label['frec_cardiaca'] = "Frecuencia Cardiaca";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $frec_cardiaca = $this->frec_cardiaca;
   $sStyleHidden_frec_cardiaca = '';
   if (isset($this->nmgp_cmp_hidden['frec_cardiaca']) && $this->nmgp_cmp_hidden['frec_cardiaca'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['frec_cardiaca']);
       $sStyleHidden_frec_cardiaca = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_frec_cardiaca = 'display: none;';
   $sStyleReadInp_frec_cardiaca = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['frec_cardiaca']) && $this->nmgp_cmp_readonly['frec_cardiaca'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['frec_cardiaca']);
       $sStyleReadLab_frec_cardiaca = '';
       $sStyleReadInp_frec_cardiaca = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['frec_cardiaca']) && $this->nmgp_cmp_hidden['frec_cardiaca'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="frec_cardiaca" value="<?php echo $this->form_encode_input($frec_cardiaca) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_frec_cardiaca_line" id="hidden_field_data_frec_cardiaca" style="<?php echo $sStyleHidden_frec_cardiaca; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_frec_cardiaca_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_frec_cardiaca_label" style=""><span id="id_label_frec_cardiaca"><?php echo $this->nm_new_label['frec_cardiaca']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["frec_cardiaca"]) &&  $this->nmgp_cmp_readonly["frec_cardiaca"] == "on") { 

 ?>
<input type="hidden" name="frec_cardiaca" value="<?php echo $this->form_encode_input($frec_cardiaca) . "\">" . $frec_cardiaca . ""; ?>
<?php } else { ?>
<span id="id_read_on_frec_cardiaca" class="sc-ui-readonly-frec_cardiaca css_frec_cardiaca_line" style="<?php echo $sStyleReadLab_frec_cardiaca; ?>"><?php echo $this->form_format_readonly("frec_cardiaca", $this->form_encode_input($this->frec_cardiaca)); ?></span><span id="id_read_off_frec_cardiaca" class="css_read_off_frec_cardiaca<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_frec_cardiaca; ?>">
 <input class="sc-js-input scFormObjectOdd css_frec_cardiaca_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_frec_cardiaca" type=text name="frec_cardiaca" value="<?php echo $this->form_encode_input($frec_cardiaca) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=3"; } ?> alt="{datatype: 'integer', maxLength: 3, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['frec_cardiaca']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['frec_cardiaca']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['frec_cardiaca']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_frec_cardiaca_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_frec_cardiaca_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['presion_sistolica']))
    {
        $this->nm_new_label['presion_sistolica'] = "Presion Sistólica (mmHg)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $presion_sistolica = $this->presion_sistolica;
   $sStyleHidden_presion_sistolica = '';
   if (isset($this->nmgp_cmp_hidden['presion_sistolica']) && $this->nmgp_cmp_hidden['presion_sistolica'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['presion_sistolica']);
       $sStyleHidden_presion_sistolica = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_presion_sistolica = 'display: none;';
   $sStyleReadInp_presion_sistolica = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['presion_sistolica']) && $this->nmgp_cmp_readonly['presion_sistolica'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['presion_sistolica']);
       $sStyleReadLab_presion_sistolica = '';
       $sStyleReadInp_presion_sistolica = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['presion_sistolica']) && $this->nmgp_cmp_hidden['presion_sistolica'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="presion_sistolica" value="<?php echo $this->form_encode_input($presion_sistolica) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_presion_sistolica_line" id="hidden_field_data_presion_sistolica" style="<?php echo $sStyleHidden_presion_sistolica; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_presion_sistolica_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_presion_sistolica_label" style=""><span id="id_label_presion_sistolica"><?php echo $this->nm_new_label['presion_sistolica']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["presion_sistolica"]) &&  $this->nmgp_cmp_readonly["presion_sistolica"] == "on") { 

 ?>
<input type="hidden" name="presion_sistolica" value="<?php echo $this->form_encode_input($presion_sistolica) . "\">" . $presion_sistolica . ""; ?>
<?php } else { ?>
<span id="id_read_on_presion_sistolica" class="sc-ui-readonly-presion_sistolica css_presion_sistolica_line" style="<?php echo $sStyleReadLab_presion_sistolica; ?>"><?php echo $this->form_format_readonly("presion_sistolica", $this->form_encode_input($this->presion_sistolica)); ?></span><span id="id_read_off_presion_sistolica" class="css_read_off_presion_sistolica<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_presion_sistolica; ?>">
 <input class="sc-js-input scFormObjectOdd css_presion_sistolica_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_presion_sistolica" type=text name="presion_sistolica" value="<?php echo $this->form_encode_input($presion_sistolica) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=3"; } ?> alt="{datatype: 'integer', maxLength: 3, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['presion_sistolica']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['presion_sistolica']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['presion_sistolica']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_presion_sistolica_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_presion_sistolica_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['presion_diastolica']))
    {
        $this->nm_new_label['presion_diastolica'] = "Presion Diastólica (mmHg)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $presion_diastolica = $this->presion_diastolica;
   $sStyleHidden_presion_diastolica = '';
   if (isset($this->nmgp_cmp_hidden['presion_diastolica']) && $this->nmgp_cmp_hidden['presion_diastolica'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['presion_diastolica']);
       $sStyleHidden_presion_diastolica = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_presion_diastolica = 'display: none;';
   $sStyleReadInp_presion_diastolica = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['presion_diastolica']) && $this->nmgp_cmp_readonly['presion_diastolica'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['presion_diastolica']);
       $sStyleReadLab_presion_diastolica = '';
       $sStyleReadInp_presion_diastolica = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['presion_diastolica']) && $this->nmgp_cmp_hidden['presion_diastolica'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="presion_diastolica" value="<?php echo $this->form_encode_input($presion_diastolica) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_presion_diastolica_line" id="hidden_field_data_presion_diastolica" style="<?php echo $sStyleHidden_presion_diastolica; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_presion_diastolica_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_presion_diastolica_label" style=""><span id="id_label_presion_diastolica"><?php echo $this->nm_new_label['presion_diastolica']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["presion_diastolica"]) &&  $this->nmgp_cmp_readonly["presion_diastolica"] == "on") { 

 ?>
<input type="hidden" name="presion_diastolica" value="<?php echo $this->form_encode_input($presion_diastolica) . "\">" . $presion_diastolica . ""; ?>
<?php } else { ?>
<span id="id_read_on_presion_diastolica" class="sc-ui-readonly-presion_diastolica css_presion_diastolica_line" style="<?php echo $sStyleReadLab_presion_diastolica; ?>"><?php echo $this->form_format_readonly("presion_diastolica", $this->form_encode_input($this->presion_diastolica)); ?></span><span id="id_read_off_presion_diastolica" class="css_read_off_presion_diastolica<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_presion_diastolica; ?>">
 <input class="sc-js-input scFormObjectOdd css_presion_diastolica_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_presion_diastolica" type=text name="presion_diastolica" value="<?php echo $this->form_encode_input($presion_diastolica) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=3"; } ?> alt="{datatype: 'integer', maxLength: 3, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['presion_diastolica']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['presion_diastolica']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['presion_diastolica']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_presion_diastolica_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_presion_diastolica_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['talla']))
    {
        $this->nm_new_label['talla'] = "Talla (cm)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $talla = $this->talla;
   $sStyleHidden_talla = '';
   if (isset($this->nmgp_cmp_hidden['talla']) && $this->nmgp_cmp_hidden['talla'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['talla']);
       $sStyleHidden_talla = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_talla = 'display: none;';
   $sStyleReadInp_talla = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['talla']) && $this->nmgp_cmp_readonly['talla'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['talla']);
       $sStyleReadLab_talla = '';
       $sStyleReadInp_talla = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['talla']) && $this->nmgp_cmp_hidden['talla'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="talla" value="<?php echo $this->form_encode_input($talla) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_talla_line" id="hidden_field_data_talla" style="<?php echo $sStyleHidden_talla; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_talla_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_talla_label" style=""><span id="id_label_talla"><?php echo $this->nm_new_label['talla']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["talla"]) &&  $this->nmgp_cmp_readonly["talla"] == "on") { 

 ?>
<input type="hidden" name="talla" value="<?php echo $this->form_encode_input($talla) . "\">" . $talla . ""; ?>
<?php } else { ?>
<span id="id_read_on_talla" class="sc-ui-readonly-talla css_talla_line" style="<?php echo $sStyleReadLab_talla; ?>"><?php echo $this->form_format_readonly("talla", $this->form_encode_input($this->talla)); ?></span><span id="id_read_off_talla" class="css_read_off_talla<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_talla; ?>">
 <input class="sc-js-input scFormObjectOdd css_talla_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_talla" type=text name="talla" value="<?php echo $this->form_encode_input($talla) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=3"; } ?> alt="{datatype: 'integer', maxLength: 3, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['talla']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['talla']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['talla']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_talla_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_talla_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['peso']))
    {
        $this->nm_new_label['peso'] = "Peso (Kg)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $peso = $this->peso;
   $sStyleHidden_peso = '';
   if (isset($this->nmgp_cmp_hidden['peso']) && $this->nmgp_cmp_hidden['peso'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['peso']);
       $sStyleHidden_peso = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_peso = 'display: none;';
   $sStyleReadInp_peso = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['peso']) && $this->nmgp_cmp_readonly['peso'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['peso']);
       $sStyleReadLab_peso = '';
       $sStyleReadInp_peso = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['peso']) && $this->nmgp_cmp_hidden['peso'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="peso" value="<?php echo $this->form_encode_input($peso) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_peso_line" id="hidden_field_data_peso" style="<?php echo $sStyleHidden_peso; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_peso_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_peso_label" style=""><span id="id_label_peso"><?php echo $this->nm_new_label['peso']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["peso"]) &&  $this->nmgp_cmp_readonly["peso"] == "on") { 

 ?>
<input type="hidden" name="peso" value="<?php echo $this->form_encode_input($peso) . "\">" . $peso . ""; ?>
<?php } else { ?>
<span id="id_read_on_peso" class="sc-ui-readonly-peso css_peso_line" style="<?php echo $sStyleReadLab_peso; ?>"><?php echo $this->form_format_readonly("peso", $this->form_encode_input($this->peso)); ?></span><span id="id_read_off_peso" class="css_read_off_peso<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_peso; ?>">
 <input class="sc-js-input scFormObjectOdd css_peso_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_peso" type=text name="peso" value="<?php echo $this->form_encode_input($peso) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=4"; } ?> alt="{datatype: 'decimal', maxLength: 4, precision: 1, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['peso']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['peso']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['peso']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['peso']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_peso_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_peso_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['imc']))
    {
        $this->nm_new_label['imc'] = "IMC (Kg/m2)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $imc = $this->imc;
   $sStyleHidden_imc = '';
   if (isset($this->nmgp_cmp_hidden['imc']) && $this->nmgp_cmp_hidden['imc'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['imc']);
       $sStyleHidden_imc = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_imc = 'display: none;';
   $sStyleReadInp_imc = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['imc']) && $this->nmgp_cmp_readonly['imc'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['imc']);
       $sStyleReadLab_imc = '';
       $sStyleReadInp_imc = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['imc']) && $this->nmgp_cmp_hidden['imc'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="imc" value="<?php echo $this->form_encode_input($imc) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_imc_line" id="hidden_field_data_imc" style="<?php echo $sStyleHidden_imc; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_imc_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_imc_label" style=""><span id="id_label_imc"><?php echo $this->nm_new_label['imc']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["imc"]) &&  $this->nmgp_cmp_readonly["imc"] == "on") { 

 ?>
<input type="hidden" name="imc" value="<?php echo $this->form_encode_input($imc) . "\">" . $imc . ""; ?>
<?php } else { ?>
<span id="id_read_on_imc" class="sc-ui-readonly-imc css_imc_line" style="<?php echo $sStyleReadLab_imc; ?>"><?php echo $this->form_format_readonly("imc", $this->form_encode_input($this->imc)); ?></span><span id="id_read_off_imc" class="css_read_off_imc<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_imc; ?>">
 <input class="sc-js-input scFormObjectOdd css_imc_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_imc" type=text name="imc" value="<?php echo $this->form_encode_input($imc) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=3"; } ?> alt="{datatype: 'decimal', maxLength: 4, precision: 1, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['imc']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['imc']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['imc']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['imc']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_imc_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_imc_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_imc_dumb = ('' == $sStyleHidden_imc) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_imc_dumb" style="<?php echo $sStyleHidden_imc_dumb; ?>"></TD>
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
   if (!isset($this->nm_new_label['plantilla']))
   {
       $this->nm_new_label['plantilla'] = "Hallazgos";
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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_plantilla']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_plantilla'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_plantilla']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_plantilla'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_plantilla']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_plantilla'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_plantilla']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_plantilla'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha_hora = $this->fecha_hora;
   $old_value_temperatura = $this->temperatura;
   $old_value_saturometria = $this->saturometria;
   $old_value_frec_respiratoria = $this->frec_respiratoria;
   $old_value_frec_cardiaca = $this->frec_cardiaca;
   $old_value_presion_sistolica = $this->presion_sistolica;
   $old_value_presion_diastolica = $this->presion_diastolica;
   $old_value_talla = $this->talla;
   $old_value_peso = $this->peso;
   $old_value_imc = $this->imc;
   $old_value_enf_cie10 = $this->enf_cie10;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_hora = $this->fecha_hora;
   $unformatted_value_temperatura = $this->temperatura;
   $unformatted_value_saturometria = $this->saturometria;
   $unformatted_value_frec_respiratoria = $this->frec_respiratoria;
   $unformatted_value_frec_cardiaca = $this->frec_cardiaca;
   $unformatted_value_presion_sistolica = $this->presion_sistolica;
   $unformatted_value_presion_diastolica = $this->presion_diastolica;
   $unformatted_value_talla = $this->talla;
   $unformatted_value_peso = $this->peso;
   $unformatted_value_imc = $this->imc;
   $unformatted_value_enf_cie10 = $this->enf_cie10;

   $nm_comando = "SELECT id_template, nombre  FROM gs_plantillas  WHERE usuario = '" . $_SESSION['usr_login'] . "' AND tipo = 1 ORDER BY nombre";

   $this->fecha = $old_value_fecha;
   $this->fecha_hora = $old_value_fecha_hora;
   $this->temperatura = $old_value_temperatura;
   $this->saturometria = $old_value_saturometria;
   $this->frec_respiratoria = $old_value_frec_respiratoria;
   $this->frec_cardiaca = $old_value_frec_cardiaca;
   $this->presion_sistolica = $old_value_presion_sistolica;
   $this->presion_diastolica = $old_value_presion_diastolica;
   $this->talla = $old_value_talla;
   $this->peso = $old_value_peso;
   $this->imc = $old_value_imc;
   $this->enf_cie10 = $old_value_enf_cie10;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_plantilla'][] = $rs->fields[0];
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
   $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_plantilla'][] = '0'; 
   echo "  <option value=\"0\">" . str_replace("<", "&lt;","Seleccione una plantilla") . "</option>" ; 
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
    if (!isset($this->nm_new_label['hallazgos']))
    {
        $this->nm_new_label['hallazgos'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $hallazgos = $this->hallazgos;
   $sStyleHidden_hallazgos = '';
   if (isset($this->nmgp_cmp_hidden['hallazgos']) && $this->nmgp_cmp_hidden['hallazgos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['hallazgos']);
       $sStyleHidden_hallazgos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_hallazgos = 'display: none;';
   $sStyleReadInp_hallazgos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['hallazgos']) && $this->nmgp_cmp_readonly['hallazgos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['hallazgos']);
       $sStyleReadLab_hallazgos = '';
       $sStyleReadInp_hallazgos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['hallazgos']) && $this->nmgp_cmp_hidden['hallazgos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="hallazgos" value="<?php echo $this->form_encode_input($hallazgos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_hallazgos_line" id="hidden_field_data_hallazgos" style="<?php echo $sStyleHidden_hallazgos; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_hallazgos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_hallazgos_label" style=""><span id="id_label_hallazgos"><?php echo $this->nm_new_label['hallazgos']; ?></span></span><br>
<?php
$hallazgos_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($hallazgos));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["hallazgos"]) &&  $this->nmgp_cmp_readonly["hallazgos"] == "on") { 

 ?>
<input type="hidden" name="hallazgos" value="<?php echo $this->form_encode_input($hallazgos) . "\">" . $hallazgos_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_hallazgos" class="sc-ui-readonly-hallazgos css_hallazgos_line" style="<?php echo $sStyleReadLab_hallazgos; ?>"><?php echo $this->form_format_readonly("hallazgos", $this->form_encode_input($hallazgos_val)); ?></span><span id="id_read_off_hallazgos" class="css_read_off_hallazgos<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_hallazgos; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_hallazgos_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="hallazgos" id="id_sc_field_hallazgos" rows="4" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $hallazgos; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_hallazgos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_hallazgos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_hallazgos_dumb = ('' == $sStyleHidden_hallazgos) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_hallazgos_dumb" style="<?php echo $sStyleHidden_hallazgos_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf6\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_exp . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Revision por Sistemas<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr style=\"display: none;\">"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['sist_osteo']))
    {
        $this->nm_new_label['sist_osteo'] = "Sistema Osteomuscular";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $sist_osteo = $this->sist_osteo;
   $sStyleHidden_sist_osteo = '';
   if (isset($this->nmgp_cmp_hidden['sist_osteo']) && $this->nmgp_cmp_hidden['sist_osteo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['sist_osteo']);
       $sStyleHidden_sist_osteo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_sist_osteo = 'display: none;';
   $sStyleReadInp_sist_osteo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['sist_osteo']) && $this->nmgp_cmp_readonly['sist_osteo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['sist_osteo']);
       $sStyleReadLab_sist_osteo = '';
       $sStyleReadInp_sist_osteo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['sist_osteo']) && $this->nmgp_cmp_hidden['sist_osteo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="sist_osteo" value="<?php echo $this->form_encode_input($sist_osteo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_sist_osteo_line" id="hidden_field_data_sist_osteo" style="<?php echo $sStyleHidden_sist_osteo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_sist_osteo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_sist_osteo_label" style=""><span id="id_label_sist_osteo"><?php echo $this->nm_new_label['sist_osteo']; ?></span></span><br>
<?php
$sist_osteo_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($sist_osteo));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["sist_osteo"]) &&  $this->nmgp_cmp_readonly["sist_osteo"] == "on") { 

 ?>
<input type="hidden" name="sist_osteo" value="<?php echo $this->form_encode_input($sist_osteo) . "\">" . $sist_osteo_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_sist_osteo" class="sc-ui-readonly-sist_osteo css_sist_osteo_line" style="<?php echo $sStyleReadLab_sist_osteo; ?>"><?php echo $this->form_format_readonly("sist_osteo", $this->form_encode_input($sist_osteo_val)); ?></span><span id="id_read_off_sist_osteo" class="css_read_off_sist_osteo<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_sist_osteo; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_sist_osteo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="sist_osteo" id="id_sc_field_sist_osteo" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $sist_osteo; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_sist_osteo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_sist_osteo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr style=\"display: none;\">"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['sist_neuro']))
    {
        $this->nm_new_label['sist_neuro'] = "Sistema Neurológico";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $sist_neuro = $this->sist_neuro;
   $sStyleHidden_sist_neuro = '';
   if (isset($this->nmgp_cmp_hidden['sist_neuro']) && $this->nmgp_cmp_hidden['sist_neuro'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['sist_neuro']);
       $sStyleHidden_sist_neuro = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_sist_neuro = 'display: none;';
   $sStyleReadInp_sist_neuro = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['sist_neuro']) && $this->nmgp_cmp_readonly['sist_neuro'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['sist_neuro']);
       $sStyleReadLab_sist_neuro = '';
       $sStyleReadInp_sist_neuro = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['sist_neuro']) && $this->nmgp_cmp_hidden['sist_neuro'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="sist_neuro" value="<?php echo $this->form_encode_input($sist_neuro) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_sist_neuro_line" id="hidden_field_data_sist_neuro" style="<?php echo $sStyleHidden_sist_neuro; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_sist_neuro_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_sist_neuro_label" style=""><span id="id_label_sist_neuro"><?php echo $this->nm_new_label['sist_neuro']; ?></span></span><br>
<?php
$sist_neuro_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($sist_neuro));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["sist_neuro"]) &&  $this->nmgp_cmp_readonly["sist_neuro"] == "on") { 

 ?>
<input type="hidden" name="sist_neuro" value="<?php echo $this->form_encode_input($sist_neuro) . "\">" . $sist_neuro_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_sist_neuro" class="sc-ui-readonly-sist_neuro css_sist_neuro_line" style="<?php echo $sStyleReadLab_sist_neuro; ?>"><?php echo $this->form_format_readonly("sist_neuro", $this->form_encode_input($sist_neuro_val)); ?></span><span id="id_read_off_sist_neuro" class="css_read_off_sist_neuro<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_sist_neuro; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_sist_neuro_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="sist_neuro" id="id_sc_field_sist_neuro" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $sist_neuro; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_sist_neuro_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_sist_neuro_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr style=\"display: none;\">"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['sist_respiratorio']))
    {
        $this->nm_new_label['sist_respiratorio'] = "Sistema Respiratorio";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $sist_respiratorio = $this->sist_respiratorio;
   $sStyleHidden_sist_respiratorio = '';
   if (isset($this->nmgp_cmp_hidden['sist_respiratorio']) && $this->nmgp_cmp_hidden['sist_respiratorio'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['sist_respiratorio']);
       $sStyleHidden_sist_respiratorio = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_sist_respiratorio = 'display: none;';
   $sStyleReadInp_sist_respiratorio = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['sist_respiratorio']) && $this->nmgp_cmp_readonly['sist_respiratorio'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['sist_respiratorio']);
       $sStyleReadLab_sist_respiratorio = '';
       $sStyleReadInp_sist_respiratorio = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['sist_respiratorio']) && $this->nmgp_cmp_hidden['sist_respiratorio'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="sist_respiratorio" value="<?php echo $this->form_encode_input($sist_respiratorio) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_sist_respiratorio_line" id="hidden_field_data_sist_respiratorio" style="<?php echo $sStyleHidden_sist_respiratorio; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_sist_respiratorio_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_sist_respiratorio_label" style=""><span id="id_label_sist_respiratorio"><?php echo $this->nm_new_label['sist_respiratorio']; ?></span></span><br>
<?php
$sist_respiratorio_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($sist_respiratorio));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["sist_respiratorio"]) &&  $this->nmgp_cmp_readonly["sist_respiratorio"] == "on") { 

 ?>
<input type="hidden" name="sist_respiratorio" value="<?php echo $this->form_encode_input($sist_respiratorio) . "\">" . $sist_respiratorio_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_sist_respiratorio" class="sc-ui-readonly-sist_respiratorio css_sist_respiratorio_line" style="<?php echo $sStyleReadLab_sist_respiratorio; ?>"><?php echo $this->form_format_readonly("sist_respiratorio", $this->form_encode_input($sist_respiratorio_val)); ?></span><span id="id_read_off_sist_respiratorio" class="css_read_off_sist_respiratorio<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_sist_respiratorio; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_sist_respiratorio_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="sist_respiratorio" id="id_sc_field_sist_respiratorio" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $sist_respiratorio; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_sist_respiratorio_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_sist_respiratorio_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr style=\"display: none;\">"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['sist_gastro']))
    {
        $this->nm_new_label['sist_gastro'] = "Sistema Gastrointestinal";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $sist_gastro = $this->sist_gastro;
   $sStyleHidden_sist_gastro = '';
   if (isset($this->nmgp_cmp_hidden['sist_gastro']) && $this->nmgp_cmp_hidden['sist_gastro'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['sist_gastro']);
       $sStyleHidden_sist_gastro = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_sist_gastro = 'display: none;';
   $sStyleReadInp_sist_gastro = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['sist_gastro']) && $this->nmgp_cmp_readonly['sist_gastro'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['sist_gastro']);
       $sStyleReadLab_sist_gastro = '';
       $sStyleReadInp_sist_gastro = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['sist_gastro']) && $this->nmgp_cmp_hidden['sist_gastro'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="sist_gastro" value="<?php echo $this->form_encode_input($sist_gastro) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_sist_gastro_line" id="hidden_field_data_sist_gastro" style="<?php echo $sStyleHidden_sist_gastro; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_sist_gastro_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_sist_gastro_label" style=""><span id="id_label_sist_gastro"><?php echo $this->nm_new_label['sist_gastro']; ?></span></span><br>
<?php
$sist_gastro_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($sist_gastro));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["sist_gastro"]) &&  $this->nmgp_cmp_readonly["sist_gastro"] == "on") { 

 ?>
<input type="hidden" name="sist_gastro" value="<?php echo $this->form_encode_input($sist_gastro) . "\">" . $sist_gastro_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_sist_gastro" class="sc-ui-readonly-sist_gastro css_sist_gastro_line" style="<?php echo $sStyleReadLab_sist_gastro; ?>"><?php echo $this->form_format_readonly("sist_gastro", $this->form_encode_input($sist_gastro_val)); ?></span><span id="id_read_off_sist_gastro" class="css_read_off_sist_gastro<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_sist_gastro; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_sist_gastro_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="sist_gastro" id="id_sc_field_sist_gastro" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $sist_gastro; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_sist_gastro_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_sist_gastro_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr style=\"display: none;\">"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['sist_cardio']))
    {
        $this->nm_new_label['sist_cardio'] = "Sistema Cardiopulmonar";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $sist_cardio = $this->sist_cardio;
   $sStyleHidden_sist_cardio = '';
   if (isset($this->nmgp_cmp_hidden['sist_cardio']) && $this->nmgp_cmp_hidden['sist_cardio'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['sist_cardio']);
       $sStyleHidden_sist_cardio = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_sist_cardio = 'display: none;';
   $sStyleReadInp_sist_cardio = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['sist_cardio']) && $this->nmgp_cmp_readonly['sist_cardio'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['sist_cardio']);
       $sStyleReadLab_sist_cardio = '';
       $sStyleReadInp_sist_cardio = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['sist_cardio']) && $this->nmgp_cmp_hidden['sist_cardio'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="sist_cardio" value="<?php echo $this->form_encode_input($sist_cardio) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_sist_cardio_line" id="hidden_field_data_sist_cardio" style="<?php echo $sStyleHidden_sist_cardio; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_sist_cardio_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_sist_cardio_label" style=""><span id="id_label_sist_cardio"><?php echo $this->nm_new_label['sist_cardio']; ?></span></span><br>
<?php
$sist_cardio_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($sist_cardio));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["sist_cardio"]) &&  $this->nmgp_cmp_readonly["sist_cardio"] == "on") { 

 ?>
<input type="hidden" name="sist_cardio" value="<?php echo $this->form_encode_input($sist_cardio) . "\">" . $sist_cardio_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_sist_cardio" class="sc-ui-readonly-sist_cardio css_sist_cardio_line" style="<?php echo $sStyleReadLab_sist_cardio; ?>"><?php echo $this->form_format_readonly("sist_cardio", $this->form_encode_input($sist_cardio_val)); ?></span><span id="id_read_off_sist_cardio" class="css_read_off_sist_cardio<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_sist_cardio; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_sist_cardio_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="sist_cardio" id="id_sc_field_sist_cardio" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $sist_cardio; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_sist_cardio_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_sist_cardio_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr style=\"display: none;\">"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['sist_endo']))
    {
        $this->nm_new_label['sist_endo'] = "Sistema Endocrino";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $sist_endo = $this->sist_endo;
   $sStyleHidden_sist_endo = '';
   if (isset($this->nmgp_cmp_hidden['sist_endo']) && $this->nmgp_cmp_hidden['sist_endo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['sist_endo']);
       $sStyleHidden_sist_endo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_sist_endo = 'display: none;';
   $sStyleReadInp_sist_endo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['sist_endo']) && $this->nmgp_cmp_readonly['sist_endo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['sist_endo']);
       $sStyleReadLab_sist_endo = '';
       $sStyleReadInp_sist_endo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['sist_endo']) && $this->nmgp_cmp_hidden['sist_endo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="sist_endo" value="<?php echo $this->form_encode_input($sist_endo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_sist_endo_line" id="hidden_field_data_sist_endo" style="<?php echo $sStyleHidden_sist_endo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_sist_endo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_sist_endo_label" style=""><span id="id_label_sist_endo"><?php echo $this->nm_new_label['sist_endo']; ?></span></span><br>
<?php
$sist_endo_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($sist_endo));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["sist_endo"]) &&  $this->nmgp_cmp_readonly["sist_endo"] == "on") { 

 ?>
<input type="hidden" name="sist_endo" value="<?php echo $this->form_encode_input($sist_endo) . "\">" . $sist_endo_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_sist_endo" class="sc-ui-readonly-sist_endo css_sist_endo_line" style="<?php echo $sStyleReadLab_sist_endo; ?>"><?php echo $this->form_format_readonly("sist_endo", $this->form_encode_input($sist_endo_val)); ?></span><span id="id_read_off_sist_endo" class="css_read_off_sist_endo<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_sist_endo; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_sist_endo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="sist_endo" id="id_sc_field_sist_endo" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $sist_endo; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_sist_endo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_sist_endo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr style=\"display: none;\">"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['sist_hema']))
    {
        $this->nm_new_label['sist_hema'] = "Sistema Hematológico";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $sist_hema = $this->sist_hema;
   $sStyleHidden_sist_hema = '';
   if (isset($this->nmgp_cmp_hidden['sist_hema']) && $this->nmgp_cmp_hidden['sist_hema'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['sist_hema']);
       $sStyleHidden_sist_hema = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_sist_hema = 'display: none;';
   $sStyleReadInp_sist_hema = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['sist_hema']) && $this->nmgp_cmp_readonly['sist_hema'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['sist_hema']);
       $sStyleReadLab_sist_hema = '';
       $sStyleReadInp_sist_hema = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['sist_hema']) && $this->nmgp_cmp_hidden['sist_hema'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="sist_hema" value="<?php echo $this->form_encode_input($sist_hema) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_sist_hema_line" id="hidden_field_data_sist_hema" style="<?php echo $sStyleHidden_sist_hema; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_sist_hema_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_sist_hema_label" style=""><span id="id_label_sist_hema"><?php echo $this->nm_new_label['sist_hema']; ?></span></span><br>
<?php
$sist_hema_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($sist_hema));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["sist_hema"]) &&  $this->nmgp_cmp_readonly["sist_hema"] == "on") { 

 ?>
<input type="hidden" name="sist_hema" value="<?php echo $this->form_encode_input($sist_hema) . "\">" . $sist_hema_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_sist_hema" class="sc-ui-readonly-sist_hema css_sist_hema_line" style="<?php echo $sStyleReadLab_sist_hema; ?>"><?php echo $this->form_format_readonly("sist_hema", $this->form_encode_input($sist_hema_val)); ?></span><span id="id_read_off_sist_hema" class="css_read_off_sist_hema<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_sist_hema; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_sist_hema_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="sist_hema" id="id_sc_field_sist_hema" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $sist_hema; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_sist_hema_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_sist_hema_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr style=\"display: none;\">"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['sist_renal']))
    {
        $this->nm_new_label['sist_renal'] = "Sistema Renal";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $sist_renal = $this->sist_renal;
   $sStyleHidden_sist_renal = '';
   if (isset($this->nmgp_cmp_hidden['sist_renal']) && $this->nmgp_cmp_hidden['sist_renal'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['sist_renal']);
       $sStyleHidden_sist_renal = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_sist_renal = 'display: none;';
   $sStyleReadInp_sist_renal = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['sist_renal']) && $this->nmgp_cmp_readonly['sist_renal'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['sist_renal']);
       $sStyleReadLab_sist_renal = '';
       $sStyleReadInp_sist_renal = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['sist_renal']) && $this->nmgp_cmp_hidden['sist_renal'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="sist_renal" value="<?php echo $this->form_encode_input($sist_renal) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_sist_renal_line" id="hidden_field_data_sist_renal" style="<?php echo $sStyleHidden_sist_renal; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_sist_renal_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_sist_renal_label" style=""><span id="id_label_sist_renal"><?php echo $this->nm_new_label['sist_renal']; ?></span></span><br>
<?php
$sist_renal_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($sist_renal));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["sist_renal"]) &&  $this->nmgp_cmp_readonly["sist_renal"] == "on") { 

 ?>
<input type="hidden" name="sist_renal" value="<?php echo $this->form_encode_input($sist_renal) . "\">" . $sist_renal_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_sist_renal" class="sc-ui-readonly-sist_renal css_sist_renal_line" style="<?php echo $sStyleReadLab_sist_renal; ?>"><?php echo $this->form_format_readonly("sist_renal", $this->form_encode_input($sist_renal_val)); ?></span><span id="id_read_off_sist_renal" class="css_read_off_sist_renal<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_sist_renal; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_sist_renal_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="sist_renal" id="id_sc_field_sist_renal" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $sist_renal; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_sist_renal_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_sist_renal_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr style=\"display: none;\">"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['sist_otros']))
    {
        $this->nm_new_label['sist_otros'] = "Otros Sistemas";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $sist_otros = $this->sist_otros;
   $sStyleHidden_sist_otros = '';
   if (isset($this->nmgp_cmp_hidden['sist_otros']) && $this->nmgp_cmp_hidden['sist_otros'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['sist_otros']);
       $sStyleHidden_sist_otros = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_sist_otros = 'display: none;';
   $sStyleReadInp_sist_otros = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['sist_otros']) && $this->nmgp_cmp_readonly['sist_otros'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['sist_otros']);
       $sStyleReadLab_sist_otros = '';
       $sStyleReadInp_sist_otros = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['sist_otros']) && $this->nmgp_cmp_hidden['sist_otros'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="sist_otros" value="<?php echo $this->form_encode_input($sist_otros) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_sist_otros_line" id="hidden_field_data_sist_otros" style="<?php echo $sStyleHidden_sist_otros; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_sist_otros_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_sist_otros_label" style=""><span id="id_label_sist_otros"><?php echo $this->nm_new_label['sist_otros']; ?></span></span><br>
<?php
$sist_otros_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($sist_otros));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["sist_otros"]) &&  $this->nmgp_cmp_readonly["sist_otros"] == "on") { 

 ?>
<input type="hidden" name="sist_otros" value="<?php echo $this->form_encode_input($sist_otros) . "\">" . $sist_otros_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_sist_otros" class="sc-ui-readonly-sist_otros css_sist_otros_line" style="<?php echo $sStyleReadLab_sist_otros; ?>"><?php echo $this->form_format_readonly("sist_otros", $this->form_encode_input($sist_otros_val)); ?></span><span id="id_read_off_sist_otros" class="css_read_off_sist_otros<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_sist_otros; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_sist_otros_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="sist_otros" id="id_sc_field_sist_otros" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $sist_otros; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_sist_otros_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_sist_otros_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_sist_otros_dumb = ('' == $sStyleHidden_sist_otros) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_sist_otros_dumb" style="<?php echo $sStyleHidden_sist_otros_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont">Análisis y Concepto </TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['analisis']))
    {
        $this->nm_new_label['analisis'] = "Analisis y Concepto";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $analisis = $this->analisis;
   $sStyleHidden_analisis = '';
   if (isset($this->nmgp_cmp_hidden['analisis']) && $this->nmgp_cmp_hidden['analisis'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['analisis']);
       $sStyleHidden_analisis = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_analisis = 'display: none;';
   $sStyleReadInp_analisis = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['analisis']) && $this->nmgp_cmp_readonly['analisis'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['analisis']);
       $sStyleReadLab_analisis = '';
       $sStyleReadInp_analisis = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['analisis']) && $this->nmgp_cmp_hidden['analisis'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="analisis" value="<?php echo $this->form_encode_input($analisis) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_analisis_line" id="hidden_field_data_analisis" style="<?php echo $sStyleHidden_analisis; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_analisis_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_analisis_label" style=""><span id="id_label_analisis"><?php echo $this->nm_new_label['analisis']; ?></span></span><br>
<?php
$analisis_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($analisis));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["analisis"]) &&  $this->nmgp_cmp_readonly["analisis"] == "on") { 

 ?>
<input type="hidden" name="analisis" value="<?php echo $this->form_encode_input($analisis) . "\">" . $analisis_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_analisis" class="sc-ui-readonly-analisis css_analisis_line" style="<?php echo $sStyleReadLab_analisis; ?>"><?php echo $this->form_format_readonly("analisis", $this->form_encode_input($analisis_val)); ?></span><span id="id_read_off_analisis" class="css_read_off_analisis<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_analisis; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_analisis_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="analisis" id="id_sc_field_analisis" rows="4" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $analisis; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_analisis_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_analisis_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_analisis_dumb = ('' == $sStyleHidden_analisis) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_analisis_dumb" style="<?php echo $sStyleHidden_analisis_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_8"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_8"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_8" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">Diagnósticos</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cod_cie10']))
    {
        $this->nm_new_label['cod_cie10'] = "Código";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cod_cie10 = $this->cod_cie10;
   $sStyleHidden_cod_cie10 = '';
   if (isset($this->nmgp_cmp_hidden['cod_cie10']) && $this->nmgp_cmp_hidden['cod_cie10'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cod_cie10']);
       $sStyleHidden_cod_cie10 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cod_cie10 = 'display: none;';
   $sStyleReadInp_cod_cie10 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cod_cie10']) && $this->nmgp_cmp_readonly['cod_cie10'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cod_cie10']);
       $sStyleReadLab_cod_cie10 = '';
       $sStyleReadInp_cod_cie10 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cod_cie10']) && $this->nmgp_cmp_hidden['cod_cie10'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cod_cie10" value="<?php echo $this->form_encode_input($cod_cie10) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cod_cie10_line" id="hidden_field_data_cod_cie10" style="<?php echo $sStyleHidden_cod_cie10; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cod_cie10_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cod_cie10_label" style=""><span id="id_label_cod_cie10"><?php echo $this->nm_new_label['cod_cie10']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cod_cie10"]) &&  $this->nmgp_cmp_readonly["cod_cie10"] == "on") { 

 ?>
<input type="hidden" name="cod_cie10" value="<?php echo $this->form_encode_input($cod_cie10) . "\">" . $cod_cie10 . ""; ?>
<?php } else { ?>
<span id="id_read_on_cod_cie10" class="sc-ui-readonly-cod_cie10 css_cod_cie10_line" style="<?php echo $sStyleReadLab_cod_cie10; ?>"><?php echo $this->form_format_readonly("cod_cie10", $this->form_encode_input($this->cod_cie10)); ?></span><span id="id_read_off_cod_cie10" class="css_read_off_cod_cie10<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cod_cie10; ?>">
 <input class="sc-js-input scFormObjectOdd css_cod_cie10_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_cod_cie10" type=text name="cod_cie10" value="<?php echo $this->form_encode_input($cod_cie10) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=5"; } ?> maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php
   $Sc_iframe_master = ($this->Embutida_call) ? 'nmgp_iframe_ret*scinnmsc_iframe_liga_gs_form_consulta_mob*scout' : '';
   if (isset($this->Ini->sc_lig_md5["gs_grid_cie10"]) && $this->Ini->sc_lig_md5["gs_grid_cie10"] == "S") {
       $Parms_Lig  = "nmgp_url_saida*scin*scoutnmgp_parms_ret*scinF1,cod_cie10,cod4*scoutnm_evt_ret_busca*scinsc_gs_form_consulta_cod_cie10_onchange(this)*scout" . $Sc_iframe_master;
       $Md5_Lig    = "@SC_par@" . $this->form_encode_input($this->Ini->sc_page) . "@SC_par@gs_form_consulta_mob@SC_par@" . md5($Parms_Lig);
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lig_Md5'][md5($Parms_Lig)] = $Parms_Lig;
   } else {
       $Md5_Lig  = "nmgp_url_saida*scin*scoutnmgp_parms_ret*scinF1,cod_cie10,cod4*scoutnm_evt_ret_busca*scinsc_gs_form_consulta_cod_cie10_onchange(this)*scout" . $Sc_iframe_master;
   }
?>

<?php if (!$this->Ini->Export_img_zip) { ?><?php echo nmButtonOutput($this->arr_buttons, "bform_captura", "nm_submit_cap('" . $this->Ini->link_gs_grid_cie10_cons_psq. "', '" . $Md5_Lig . "')", "nm_submit_cap('" . $this->Ini->link_gs_grid_cie10_cons_psq. "', '" . $Md5_Lig . "')", "cap_cod_cie10", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php } ?>
<?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cod_cie10_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cod_cie10_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['enf_cie10']))
    {
        $this->nm_new_label['enf_cie10'] = "Enfermedad";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $enf_cie10 = $this->enf_cie10;
   $sStyleHidden_enf_cie10 = '';
   if (isset($this->nmgp_cmp_hidden['enf_cie10']) && $this->nmgp_cmp_hidden['enf_cie10'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['enf_cie10']);
       $sStyleHidden_enf_cie10 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_enf_cie10 = 'display: none;';
   $sStyleReadInp_enf_cie10 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['enf_cie10']) && $this->nmgp_cmp_readonly['enf_cie10'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['enf_cie10']);
       $sStyleReadLab_enf_cie10 = '';
       $sStyleReadInp_enf_cie10 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['enf_cie10']) && $this->nmgp_cmp_hidden['enf_cie10'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="enf_cie10" value="<?php echo $this->form_encode_input($enf_cie10) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_enf_cie10_line" id="hidden_field_data_enf_cie10" style="<?php echo $sStyleHidden_enf_cie10; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_enf_cie10_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_enf_cie10_label" style=""><span id="id_label_enf_cie10"><?php echo $this->nm_new_label['enf_cie10']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["enf_cie10"]) &&  $this->nmgp_cmp_readonly["enf_cie10"] == "on") { 

 ?>
<input type="hidden" name="enf_cie10" value="<?php echo $this->form_encode_input($enf_cie10) . "\">" . $enf_cie10 . ""; ?>
<?php } else { ?>

<?php
$aRecData['enf_cie10'] = $this->enf_cie10;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_enf_cie10']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_enf_cie10'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_enf_cie10']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_enf_cie10'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha_hora = $this->fecha_hora;
   $old_value_temperatura = $this->temperatura;
   $old_value_saturometria = $this->saturometria;
   $old_value_frec_respiratoria = $this->frec_respiratoria;
   $old_value_frec_cardiaca = $this->frec_cardiaca;
   $old_value_presion_sistolica = $this->presion_sistolica;
   $old_value_presion_diastolica = $this->presion_diastolica;
   $old_value_talla = $this->talla;
   $old_value_peso = $this->peso;
   $old_value_imc = $this->imc;
   $old_value_enf_cie10 = $this->enf_cie10;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("enf_cie10");

   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_hora = $this->fecha_hora;
   $unformatted_value_temperatura = $this->temperatura;
   $unformatted_value_saturometria = $this->saturometria;
   $unformatted_value_frec_respiratoria = $this->frec_respiratoria;
   $unformatted_value_frec_cardiaca = $this->frec_cardiaca;
   $unformatted_value_presion_sistolica = $this->presion_sistolica;
   $unformatted_value_presion_diastolica = $this->presion_diastolica;
   $unformatted_value_talla = $this->talla;
   $unformatted_value_peso = $this->peso;
   $unformatted_value_imc = $this->imc;
   $unformatted_value_enf_cie10 = $this->enf_cie10;

   $copia_diagnostico_val_str = "''";
   if (!empty($this->copia_diagnostico))
   {
       if (is_array($this->copia_diagnostico))
       {
           $Tmp_array = $this->copia_diagnostico;
       }
       else
       {
           $Tmp_array = explode(";", $this->copia_diagnostico);
       }
       $copia_diagnostico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $copia_diagnostico_val_str)
          {
             $copia_diagnostico_val_str .= ", ";
          }
          $copia_diagnostico_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $copia_motivo_val_str = "''";
   if (!empty($this->copia_motivo))
   {
       if (is_array($this->copia_motivo))
       {
           $Tmp_array = $this->copia_motivo;
       }
       else
       {
           $Tmp_array = explode(";", $this->copia_motivo);
       }
       $copia_motivo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $copia_motivo_val_str)
          {
             $copia_motivo_val_str .= ", ";
          }
          $copia_motivo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $copia_origen_val_str = "''";
   if (!empty($this->copia_origen))
   {
       if (is_array($this->copia_origen))
       {
           $Tmp_array = $this->copia_origen;
       }
       else
       {
           $Tmp_array = explode(";", $this->copia_origen);
       }
       $copia_origen_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $copia_origen_val_str)
          {
             $copia_origen_val_str .= ", ";
          }
          $copia_origen_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_cie10, desc4 FROM gs_list_cie10 WHERE id_cie10 = " . substr($this->Db->qstr($this->enf_cie10), 1, -1) . " ORDER BY desc4";

   $this->fecha = $old_value_fecha;
   $this->fecha_hora = $old_value_fecha_hora;
   $this->temperatura = $old_value_temperatura;
   $this->saturometria = $old_value_saturometria;
   $this->frec_respiratoria = $old_value_frec_respiratoria;
   $this->frec_cardiaca = $old_value_frec_cardiaca;
   $this->presion_sistolica = $old_value_presion_sistolica;
   $this->presion_diastolica = $old_value_presion_diastolica;
   $this->talla = $old_value_talla;
   $this->peso = $old_value_peso;
   $this->imc = $old_value_imc;
   $this->enf_cie10 = $old_value_enf_cie10;

   if ('' != $this->enf_cie10)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_enf_cie10'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_enf_cie10])) ? $aLookup[0][$unformatted_value_enf_cie10] : $this->enf_cie10;
$enf_cie10_look = (isset($aLookup[0][$unformatted_value_enf_cie10])) ? $aLookup[0][$unformatted_value_enf_cie10] : $this->enf_cie10;
?>
<span id="id_read_on_enf_cie10" class="sc-ui-readonly-enf_cie10 css_enf_cie10_line" style="<?php echo $sStyleReadLab_enf_cie10; ?>"><?php echo $this->form_format_readonly("enf_cie10", str_replace("<", "&lt;", $enf_cie10_look)); ?></span><span id="id_read_off_enf_cie10" class="css_read_off_enf_cie10<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_enf_cie10; ?>">
 <input class="sc-js-input scFormObjectOdd css_enf_cie10_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_enf_cie10" type=text name="enf_cie10" value="<?php echo $this->form_encode_input($enf_cie10) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 20, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['enf_cie10']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['enf_cie10']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['enf_cie10']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['enf_cie10'] = $this->enf_cie10;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_enf_cie10']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_enf_cie10'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_enf_cie10']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_enf_cie10'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha_hora = $this->fecha_hora;
   $old_value_temperatura = $this->temperatura;
   $old_value_saturometria = $this->saturometria;
   $old_value_frec_respiratoria = $this->frec_respiratoria;
   $old_value_frec_cardiaca = $this->frec_cardiaca;
   $old_value_presion_sistolica = $this->presion_sistolica;
   $old_value_presion_diastolica = $this->presion_diastolica;
   $old_value_talla = $this->talla;
   $old_value_peso = $this->peso;
   $old_value_imc = $this->imc;
   $old_value_enf_cie10 = $this->enf_cie10;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("enf_cie10");

   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_hora = $this->fecha_hora;
   $unformatted_value_temperatura = $this->temperatura;
   $unformatted_value_saturometria = $this->saturometria;
   $unformatted_value_frec_respiratoria = $this->frec_respiratoria;
   $unformatted_value_frec_cardiaca = $this->frec_cardiaca;
   $unformatted_value_presion_sistolica = $this->presion_sistolica;
   $unformatted_value_presion_diastolica = $this->presion_diastolica;
   $unformatted_value_talla = $this->talla;
   $unformatted_value_peso = $this->peso;
   $unformatted_value_imc = $this->imc;
   $unformatted_value_enf_cie10 = $this->enf_cie10;

   $copia_diagnostico_val_str = "''";
   if (!empty($this->copia_diagnostico))
   {
       if (is_array($this->copia_diagnostico))
       {
           $Tmp_array = $this->copia_diagnostico;
       }
       else
       {
           $Tmp_array = explode(";", $this->copia_diagnostico);
       }
       $copia_diagnostico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $copia_diagnostico_val_str)
          {
             $copia_diagnostico_val_str .= ", ";
          }
          $copia_diagnostico_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $copia_motivo_val_str = "''";
   if (!empty($this->copia_motivo))
   {
       if (is_array($this->copia_motivo))
       {
           $Tmp_array = $this->copia_motivo;
       }
       else
       {
           $Tmp_array = explode(";", $this->copia_motivo);
       }
       $copia_motivo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $copia_motivo_val_str)
          {
             $copia_motivo_val_str .= ", ";
          }
          $copia_motivo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $copia_origen_val_str = "''";
   if (!empty($this->copia_origen))
   {
       if (is_array($this->copia_origen))
       {
           $Tmp_array = $this->copia_origen;
       }
       else
       {
           $Tmp_array = explode(";", $this->copia_origen);
       }
       $copia_origen_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $copia_origen_val_str)
          {
             $copia_origen_val_str .= ", ";
          }
          $copia_origen_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_cie10, desc4 FROM gs_list_cie10 WHERE id_cie10 = " . substr($this->Db->qstr($this->enf_cie10), 1, -1) . " ORDER BY desc4";

   $this->fecha = $old_value_fecha;
   $this->fecha_hora = $old_value_fecha_hora;
   $this->temperatura = $old_value_temperatura;
   $this->saturometria = $old_value_saturometria;
   $this->frec_respiratoria = $old_value_frec_respiratoria;
   $this->frec_cardiaca = $old_value_frec_cardiaca;
   $this->presion_sistolica = $old_value_presion_sistolica;
   $this->presion_diastolica = $old_value_presion_diastolica;
   $this->talla = $old_value_talla;
   $this->peso = $old_value_peso;
   $this->imc = $old_value_imc;
   $this->enf_cie10 = $old_value_enf_cie10;

   if ('' != $this->enf_cie10)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_enf_cie10'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_enf_cie10])) ? $aLookup[0][$unformatted_value_enf_cie10] : '';
$enf_cie10_look = (isset($aLookup[0][$unformatted_value_enf_cie10])) ? $aLookup[0][$unformatted_value_enf_cie10] : '';
?>
<input type="text" id="id_ac_enf_cie10" name="enf_cie10_autocomp" class="scFormObjectOdd sc-ui-autocomp-enf_cie10 css_enf_cie10_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="30" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 20, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['enf_cie10']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['enf_cie10']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['enf_cie10']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_enf_cie10_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_enf_cie10_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['tipo_diagnostico']))
   {
       $this->nm_new_label['tipo_diagnostico'] = "Tipo Diagnóstico";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tipo_diagnostico = $this->tipo_diagnostico;
   $sStyleHidden_tipo_diagnostico = '';
   if (isset($this->nmgp_cmp_hidden['tipo_diagnostico']) && $this->nmgp_cmp_hidden['tipo_diagnostico'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tipo_diagnostico']);
       $sStyleHidden_tipo_diagnostico = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tipo_diagnostico = 'display: none;';
   $sStyleReadInp_tipo_diagnostico = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tipo_diagnostico']) && $this->nmgp_cmp_readonly['tipo_diagnostico'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tipo_diagnostico']);
       $sStyleReadLab_tipo_diagnostico = '';
       $sStyleReadInp_tipo_diagnostico = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tipo_diagnostico']) && $this->nmgp_cmp_hidden['tipo_diagnostico'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="tipo_diagnostico" value="<?php echo $this->form_encode_input($this->tipo_diagnostico) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tipo_diagnostico_line" id="hidden_field_data_tipo_diagnostico" style="<?php echo $sStyleHidden_tipo_diagnostico; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tipo_diagnostico_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tipo_diagnostico_label" style=""><span id="id_label_tipo_diagnostico"><?php echo $this->nm_new_label['tipo_diagnostico']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_diagnostico"]) &&  $this->nmgp_cmp_readonly["tipo_diagnostico"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_tipo_diagnostico']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_tipo_diagnostico'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_tipo_diagnostico']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_tipo_diagnostico'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_tipo_diagnostico']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_tipo_diagnostico'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_tipo_diagnostico']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_tipo_diagnostico'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha_hora = $this->fecha_hora;
   $old_value_temperatura = $this->temperatura;
   $old_value_saturometria = $this->saturometria;
   $old_value_frec_respiratoria = $this->frec_respiratoria;
   $old_value_frec_cardiaca = $this->frec_cardiaca;
   $old_value_presion_sistolica = $this->presion_sistolica;
   $old_value_presion_diastolica = $this->presion_diastolica;
   $old_value_talla = $this->talla;
   $old_value_peso = $this->peso;
   $old_value_imc = $this->imc;
   $old_value_enf_cie10 = $this->enf_cie10;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_hora = $this->fecha_hora;
   $unformatted_value_temperatura = $this->temperatura;
   $unformatted_value_saturometria = $this->saturometria;
   $unformatted_value_frec_respiratoria = $this->frec_respiratoria;
   $unformatted_value_frec_cardiaca = $this->frec_cardiaca;
   $unformatted_value_presion_sistolica = $this->presion_sistolica;
   $unformatted_value_presion_diastolica = $this->presion_diastolica;
   $unformatted_value_talla = $this->talla;
   $unformatted_value_peso = $this->peso;
   $unformatted_value_imc = $this->imc;
   $unformatted_value_enf_cie10 = $this->enf_cie10;

   $copia_diagnostico_val_str = "''";
   if (!empty($this->copia_diagnostico))
   {
       if (is_array($this->copia_diagnostico))
       {
           $Tmp_array = $this->copia_diagnostico;
       }
       else
       {
           $Tmp_array = explode(";", $this->copia_diagnostico);
       }
       $copia_diagnostico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $copia_diagnostico_val_str)
          {
             $copia_diagnostico_val_str .= ", ";
          }
          $copia_diagnostico_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $copia_motivo_val_str = "''";
   if (!empty($this->copia_motivo))
   {
       if (is_array($this->copia_motivo))
       {
           $Tmp_array = $this->copia_motivo;
       }
       else
       {
           $Tmp_array = explode(";", $this->copia_motivo);
       }
       $copia_motivo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $copia_motivo_val_str)
          {
             $copia_motivo_val_str .= ", ";
          }
          $copia_motivo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $copia_origen_val_str = "''";
   if (!empty($this->copia_origen))
   {
       if (is_array($this->copia_origen))
       {
           $Tmp_array = $this->copia_origen;
       }
       else
       {
           $Tmp_array = explode(";", $this->copia_origen);
       }
       $copia_origen_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $copia_origen_val_str)
          {
             $copia_origen_val_str .= ", ";
          }
          $copia_origen_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_tipodiagnostico, tipo  FROM gs_list_tipodiagnostico  ORDER BY id_tipodiagnostico";

   $this->fecha = $old_value_fecha;
   $this->fecha_hora = $old_value_fecha_hora;
   $this->temperatura = $old_value_temperatura;
   $this->saturometria = $old_value_saturometria;
   $this->frec_respiratoria = $old_value_frec_respiratoria;
   $this->frec_cardiaca = $old_value_frec_cardiaca;
   $this->presion_sistolica = $old_value_presion_sistolica;
   $this->presion_diastolica = $old_value_presion_diastolica;
   $this->talla = $old_value_talla;
   $this->peso = $old_value_peso;
   $this->imc = $old_value_imc;
   $this->enf_cie10 = $old_value_enf_cie10;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_tipo_diagnostico'][] = $rs->fields[0];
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
   $tipo_diagnostico_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tipo_diagnostico_1))
          {
              foreach ($this->tipo_diagnostico_1 as $tmp_tipo_diagnostico)
              {
                  if (trim($tmp_tipo_diagnostico) === trim($cadaselect[1])) { $tipo_diagnostico_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tipo_diagnostico) === trim($cadaselect[1])) { $tipo_diagnostico_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="tipo_diagnostico" value="<?php echo $this->form_encode_input($tipo_diagnostico) . "\">" . $tipo_diagnostico_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_tipo_diagnostico();
   $x = 0 ; 
   $tipo_diagnostico_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tipo_diagnostico_1))
          {
              foreach ($this->tipo_diagnostico_1 as $tmp_tipo_diagnostico)
              {
                  if (trim($tmp_tipo_diagnostico) === trim($cadaselect[1])) { $tipo_diagnostico_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tipo_diagnostico) === trim($cadaselect[1])) { $tipo_diagnostico_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($tipo_diagnostico_look))
          {
              $tipo_diagnostico_look = $this->tipo_diagnostico;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_tipo_diagnostico\" class=\"css_tipo_diagnostico_line\" style=\"" .  $sStyleReadLab_tipo_diagnostico . "\">" . $this->form_format_readonly("tipo_diagnostico", $this->form_encode_input($tipo_diagnostico_look)) . "</span><span id=\"id_read_off_tipo_diagnostico\" class=\"css_read_off_tipo_diagnostico" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_tipo_diagnostico . "\">";
   echo " <span id=\"idAjaxSelect_tipo_diagnostico\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_tipo_diagnostico_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_tipo_diagnostico\" name=\"tipo_diagnostico\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_tipo_diagnostico'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->tipo_diagnostico) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->tipo_diagnostico)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipo_diagnostico_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_diagnostico_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['comentarios']))
    {
        $this->nm_new_label['comentarios'] = "Comentarios";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $comentarios = $this->comentarios;
   $sStyleHidden_comentarios = '';
   if (isset($this->nmgp_cmp_hidden['comentarios']) && $this->nmgp_cmp_hidden['comentarios'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['comentarios']);
       $sStyleHidden_comentarios = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_comentarios = 'display: none;';
   $sStyleReadInp_comentarios = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['comentarios']) && $this->nmgp_cmp_readonly['comentarios'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['comentarios']);
       $sStyleReadLab_comentarios = '';
       $sStyleReadInp_comentarios = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['comentarios']) && $this->nmgp_cmp_hidden['comentarios'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="comentarios" value="<?php echo $this->form_encode_input($comentarios) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_comentarios_line" id="hidden_field_data_comentarios" style="<?php echo $sStyleHidden_comentarios; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_comentarios_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_comentarios_label" style=""><span id="id_label_comentarios"><?php echo $this->nm_new_label['comentarios']; ?></span></span><br>
<?php
$comentarios_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($comentarios));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["comentarios"]) &&  $this->nmgp_cmp_readonly["comentarios"] == "on") { 

 ?>
<input type="hidden" name="comentarios" value="<?php echo $this->form_encode_input($comentarios) . "\">" . $comentarios_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_comentarios" class="sc-ui-readonly-comentarios css_comentarios_line" style="<?php echo $sStyleReadLab_comentarios; ?>"><?php echo $this->form_format_readonly("comentarios", $this->form_encode_input($comentarios_val)); ?></span><span id="id_read_off_comentarios" class="css_read_off_comentarios<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_comentarios; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_comentarios_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="comentarios" id="id_sc_field_comentarios" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $comentarios; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_comentarios_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_comentarios_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['bot_terapps']))
    {
        $this->nm_new_label['bot_terapps'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $bot_terapps = $this->bot_terapps;
   $sStyleHidden_bot_terapps = '';
   if (isset($this->nmgp_cmp_hidden['bot_terapps']) && $this->nmgp_cmp_hidden['bot_terapps'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['bot_terapps']);
       $sStyleHidden_bot_terapps = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_bot_terapps = 'display: none;';
   $sStyleReadInp_bot_terapps = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['bot_terapps']) && $this->nmgp_cmp_readonly['bot_terapps'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['bot_terapps']);
       $sStyleReadLab_bot_terapps = '';
       $sStyleReadInp_bot_terapps = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['bot_terapps']) && $this->nmgp_cmp_hidden['bot_terapps'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="bot_terapps" value="<?php echo $this->form_encode_input($bot_terapps) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_bot_terapps_line" id="hidden_field_data_bot_terapps" style="<?php echo $sStyleHidden_bot_terapps; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_bot_terapps_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_bot_terapps_label" style=""><span id="id_label_bot_terapps"><?php echo $this->nm_new_label['bot_terapps']; ?></span></span><br><span id="id_ajax_label_bot_terapps"><?php echo $bot_terapps?></span>
<input type="hidden" name="bot_terapps" value="<?php echo $this->form_encode_input($bot_terapps); ?>">
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_bot_terapps_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_bot_terapps_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_bot_terapps_dumb = ('' == $sStyleHidden_bot_terapps) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_bot_terapps_dumb" style="<?php echo $sStyleHidden_bot_terapps_dumb; ?>"></TD>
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
    if (!isset($this->nm_new_label['detalle_diag']))
    {
        $this->nm_new_label['detalle_diag'] = "detalle_diag";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $detalle_diag = $this->detalle_diag;
   $sStyleHidden_detalle_diag = '';
   if (isset($this->nmgp_cmp_hidden['detalle_diag']) && $this->nmgp_cmp_hidden['detalle_diag'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['detalle_diag']);
       $sStyleHidden_detalle_diag = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_detalle_diag = 'display: none;';
   $sStyleReadInp_detalle_diag = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['detalle_diag']) && $this->nmgp_cmp_readonly['detalle_diag'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['detalle_diag']);
       $sStyleReadLab_detalle_diag = '';
       $sStyleReadInp_detalle_diag = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['detalle_diag']) && $this->nmgp_cmp_hidden['detalle_diag'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="detalle_diag" value="<?php echo $this->form_encode_input($detalle_diag) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_detalle_diag_line" id="hidden_field_data_detalle_diag" style="<?php echo $sStyleHidden_detalle_diag; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_detalle_diag_line" style="vertical-align: top;padding: 0px">
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_detalle_diag'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_detalle_diag'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['gs_form_diagnostico_mob_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_detalle_diag'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['gs_form_diagnostico_mob_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_diagnostico_mob']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_diagnostico_mob']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_diagnostico_mob']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_diagnostico_mob']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_diagnostico_mob']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_diagnostico_mob']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_diagnostico_mob']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_diagnostico_mob']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_diagnostico_mob']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_diagnostico_mob']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_diagnostico_mob']['embutida_liga_qtd_reg'] = '10';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_diagnostico_mob']['embutida_liga_tp_pag'] = 'parcial';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_diagnostico_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_diagnostico_mob']['foreign_key']['consulta'] = $this->nmgp_dados_form['consulta'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_diagnostico_mob']['foreign_key']['control'] = $this->nmgp_dados_form['control'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_diagnostico_mob']['where_filter'] = "consulta = " . $this->nmgp_dados_form['consulta'] . " AND control = " . $this->nmgp_dados_form['control'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_diagnostico_mob']['where_detal']  = "consulta = " . $this->nmgp_dados_form['consulta'] . " AND control = " . $this->nmgp_dados_form['control'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_consulta_mob']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_diagnostico_mob']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'gs_form_consulta_mob_empty.htm' : $this->Ini->link_gs_form_diagnostico_mob_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y';
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_diagnostico_mob'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_diagnostico'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_detalle_diag']) && 'nmsc_iframe_liga_gs_form_diagnostico_mob' != $this->Ini->sc_lig_target['C_@scinf_detalle_diag'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_detalle_diag'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['gs_form_diagnostico_mob_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_detalle_diag'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_gs_form_diagnostico_mob"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="100" width="100%" name="nmsc_iframe_liga_gs_form_diagnostico_mob"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_detalle_diag_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_detalle_diag_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_detalle_diag_dumb = ('' == $sStyleHidden_detalle_diag) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_detalle_diag_dumb" style="<?php echo $sStyleHidden_detalle_diag_dumb; ?>"></TD>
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
   if (!isset($this->nm_new_label['copia_diagnostico']))
   {
       $this->nm_new_label['copia_diagnostico'] = "copia_diagnostico";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $copia_diagnostico = $this->copia_diagnostico;
   $sStyleHidden_copia_diagnostico = '';
   if (isset($this->nmgp_cmp_hidden['copia_diagnostico']) && $this->nmgp_cmp_hidden['copia_diagnostico'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['copia_diagnostico']);
       $sStyleHidden_copia_diagnostico = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_copia_diagnostico = 'display: none;';
   $sStyleReadInp_copia_diagnostico = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['copia_diagnostico']) && $this->nmgp_cmp_readonly['copia_diagnostico'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['copia_diagnostico']);
       $sStyleReadLab_copia_diagnostico = '';
       $sStyleReadInp_copia_diagnostico = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['copia_diagnostico']) && $this->nmgp_cmp_hidden['copia_diagnostico'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="copia_diagnostico" value="<?php echo $this->form_encode_input($this->copia_diagnostico) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->copia_diagnostico_1 = explode(";", trim($this->copia_diagnostico));
  } 
  else
  {
      if (empty($this->copia_diagnostico))
      {
          $this->copia_diagnostico_1= array(); 
          $this->copia_diagnostico= "0";
      } 
      else
      {
          $this->copia_diagnostico_1= $this->copia_diagnostico; 
          $this->copia_diagnostico= ""; 
          foreach ($this->copia_diagnostico_1 as $cada_copia_diagnostico)
          {
             if (!empty($copia_diagnostico))
             {
                 $this->copia_diagnostico.= ";"; 
             } 
             $this->copia_diagnostico.= $cada_copia_diagnostico; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_copia_diagnostico_line" id="hidden_field_data_copia_diagnostico" style="<?php echo $sStyleHidden_copia_diagnostico; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_copia_diagnostico_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["copia_diagnostico"]) &&  $this->nmgp_cmp_readonly["copia_diagnostico"] == "on") { 

$copia_diagnostico_look = "";
 if ($this->copia_diagnostico == "1") { $copia_diagnostico_look .= "Grabar en la primera consulta" ;} 
 if (empty($copia_diagnostico_look)) { $copia_diagnostico_look = $this->copia_diagnostico; }
?>
<input type="hidden" name="copia_diagnostico" value="<?php echo $this->form_encode_input($copia_diagnostico) . "\">" . $copia_diagnostico_look . ""; ?>
<?php } else { ?>

<?php

$copia_diagnostico_look = "";
 if ($this->copia_diagnostico == "1") { $copia_diagnostico_look .= "Grabar en la primera consulta" ;} 
 if (empty($copia_diagnostico_look)) { $copia_diagnostico_look = $this->copia_diagnostico; }
?>
<span id="id_read_on_copia_diagnostico" class="css_copia_diagnostico_line" style="<?php echo $sStyleReadLab_copia_diagnostico; ?>"><?php echo $this->form_format_readonly("copia_diagnostico", $this->form_encode_input($copia_diagnostico_look)); ?></span><span id="id_read_off_copia_diagnostico" class="css_read_off_copia_diagnostico css_copia_diagnostico_line" style="<?php echo $sStyleReadInp_copia_diagnostico; ?>"><?php echo "<div id=\"idAjaxCheckbox_copia_diagnostico\" style=\"display: inline-block\" class=\"css_copia_diagnostico_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_copia_diagnostico_line"><?php $tempOptionId = "id-opt-copia_diagnostico" . $sc_seq_vert . "-1"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-copia_diagnostico sc-ui-checkbox-copia_diagnostico" name="copia_diagnostico[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['Lookup_copia_diagnostico'][] = '1'; ?>
<?php  if (in_array("1", $this->copia_diagnostico_1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>">Grabar en la primera consulta</label></TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_copia_diagnostico_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_copia_diagnostico_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_copia_diagnostico_dumb = ('' == $sStyleHidden_copia_diagnostico) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_copia_diagnostico_dumb" style="<?php echo $sStyleHidden_copia_diagnostico_dumb; ?>"></TD>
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
    if (!isset($this->nm_new_label['np_inicio_curso']))
    {
        $this->nm_new_label['np_inicio_curso'] = "Inicio y Curso (síntomas):";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $np_inicio_curso = $this->np_inicio_curso;
   $sStyleHidden_np_inicio_curso = '';
   if (isset($this->nmgp_cmp_hidden['np_inicio_curso']) && $this->nmgp_cmp_hidden['np_inicio_curso'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['np_inicio_curso']);
       $sStyleHidden_np_inicio_curso = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_np_inicio_curso = 'display: none;';
   $sStyleReadInp_np_inicio_curso = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['np_inicio_curso']) && $this->nmgp_cmp_readonly['np_inicio_curso'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['np_inicio_curso']);
       $sStyleReadLab_np_inicio_curso = '';
       $sStyleReadInp_np_inicio_curso = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['np_inicio_curso']) && $this->nmgp_cmp_hidden['np_inicio_curso'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="np_inicio_curso" value="<?php echo $this->form_encode_input($np_inicio_curso) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_np_inicio_curso_line" id="hidden_field_data_np_inicio_curso" style="<?php echo $sStyleHidden_np_inicio_curso; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_np_inicio_curso_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_np_inicio_curso_label" style=""><span id="id_label_np_inicio_curso"><?php echo $this->nm_new_label['np_inicio_curso']; ?></span></span><br>
<?php
$np_inicio_curso_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($np_inicio_curso));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["np_inicio_curso"]) &&  $this->nmgp_cmp_readonly["np_inicio_curso"] == "on") { 

 ?>
<input type="hidden" name="np_inicio_curso" value="<?php echo $this->form_encode_input($np_inicio_curso) . "\">" . $np_inicio_curso_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_np_inicio_curso" class="sc-ui-readonly-np_inicio_curso css_np_inicio_curso_line" style="<?php echo $sStyleReadLab_np_inicio_curso; ?>"><?php echo $this->form_format_readonly("np_inicio_curso", $this->form_encode_input($np_inicio_curso_val)); ?></span><span id="id_read_off_np_inicio_curso" class="css_read_off_np_inicio_curso<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_np_inicio_curso; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_np_inicio_curso_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="np_inicio_curso" id="id_sc_field_np_inicio_curso" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $np_inicio_curso; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_np_inicio_curso_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_np_inicio_curso_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['np_episodios']))
    {
        $this->nm_new_label['np_episodios'] = "Episodios previos (inicio y curso síntomas):";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $np_episodios = $this->np_episodios;
   $sStyleHidden_np_episodios = '';
   if (isset($this->nmgp_cmp_hidden['np_episodios']) && $this->nmgp_cmp_hidden['np_episodios'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['np_episodios']);
       $sStyleHidden_np_episodios = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_np_episodios = 'display: none;';
   $sStyleReadInp_np_episodios = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['np_episodios']) && $this->nmgp_cmp_readonly['np_episodios'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['np_episodios']);
       $sStyleReadLab_np_episodios = '';
       $sStyleReadInp_np_episodios = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['np_episodios']) && $this->nmgp_cmp_hidden['np_episodios'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="np_episodios" value="<?php echo $this->form_encode_input($np_episodios) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_np_episodios_line" id="hidden_field_data_np_episodios" style="<?php echo $sStyleHidden_np_episodios; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_np_episodios_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_np_episodios_label" style=""><span id="id_label_np_episodios"><?php echo $this->nm_new_label['np_episodios']; ?></span></span><br>
<?php
$np_episodios_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($np_episodios));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["np_episodios"]) &&  $this->nmgp_cmp_readonly["np_episodios"] == "on") { 

 ?>
<input type="hidden" name="np_episodios" value="<?php echo $this->form_encode_input($np_episodios) . "\">" . $np_episodios_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_np_episodios" class="sc-ui-readonly-np_episodios css_np_episodios_line" style="<?php echo $sStyleReadLab_np_episodios; ?>"><?php echo $this->form_format_readonly("np_episodios", $this->form_encode_input($np_episodios_val)); ?></span><span id="id_read_off_np_episodios" class="css_read_off_np_episodios<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_np_episodios; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_np_episodios_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="np_episodios" id="id_sc_field_np_episodios" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $np_episodios; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_np_episodios_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_np_episodios_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['np_factores']))
    {
        $this->nm_new_label['np_factores'] = "Factores desencadenantes del problema Actual (agravantes y repercusión en su vida social, riesgos para sí o los demás):";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $np_factores = $this->np_factores;
   $sStyleHidden_np_factores = '';
   if (isset($this->nmgp_cmp_hidden['np_factores']) && $this->nmgp_cmp_hidden['np_factores'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['np_factores']);
       $sStyleHidden_np_factores = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_np_factores = 'display: none;';
   $sStyleReadInp_np_factores = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['np_factores']) && $this->nmgp_cmp_readonly['np_factores'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['np_factores']);
       $sStyleReadLab_np_factores = '';
       $sStyleReadInp_np_factores = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['np_factores']) && $this->nmgp_cmp_hidden['np_factores'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="np_factores" value="<?php echo $this->form_encode_input($np_factores) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_np_factores_line" id="hidden_field_data_np_factores" style="<?php echo $sStyleHidden_np_factores; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_np_factores_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_np_factores_label" style=""><span id="id_label_np_factores"><?php echo $this->nm_new_label['np_factores']; ?></span></span><br>
<?php
$np_factores_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($np_factores));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["np_factores"]) &&  $this->nmgp_cmp_readonly["np_factores"] == "on") { 

 ?>
<input type="hidden" name="np_factores" value="<?php echo $this->form_encode_input($np_factores) . "\">" . $np_factores_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_np_factores" class="sc-ui-readonly-np_factores css_np_factores_line" style="<?php echo $sStyleReadLab_np_factores; ?>"><?php echo $this->form_format_readonly("np_factores", $this->form_encode_input($np_factores_val)); ?></span><span id="id_read_off_np_factores" class="css_read_off_np_factores<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_np_factores; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_np_factores_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="np_factores" id="id_sc_field_np_factores" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $np_factores; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_np_factores_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_np_factores_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['np_personalidad']))
    {
        $this->nm_new_label['np_personalidad'] = "¿Cómo podría describir su personalidad?";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $np_personalidad = $this->np_personalidad;
   $sStyleHidden_np_personalidad = '';
   if (isset($this->nmgp_cmp_hidden['np_personalidad']) && $this->nmgp_cmp_hidden['np_personalidad'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['np_personalidad']);
       $sStyleHidden_np_personalidad = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_np_personalidad = 'display: none;';
   $sStyleReadInp_np_personalidad = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['np_personalidad']) && $this->nmgp_cmp_readonly['np_personalidad'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['np_personalidad']);
       $sStyleReadLab_np_personalidad = '';
       $sStyleReadInp_np_personalidad = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['np_personalidad']) && $this->nmgp_cmp_hidden['np_personalidad'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="np_personalidad" value="<?php echo $this->form_encode_input($np_personalidad) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_np_personalidad_line" id="hidden_field_data_np_personalidad" style="<?php echo $sStyleHidden_np_personalidad; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_np_personalidad_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_np_personalidad_label" style=""><span id="id_label_np_personalidad"><?php echo $this->nm_new_label['np_personalidad']; ?></span></span><br>
<?php
$np_personalidad_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($np_personalidad));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["np_personalidad"]) &&  $this->nmgp_cmp_readonly["np_personalidad"] == "on") { 

 ?>
<input type="hidden" name="np_personalidad" value="<?php echo $this->form_encode_input($np_personalidad) . "\">" . $np_personalidad_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_np_personalidad" class="sc-ui-readonly-np_personalidad css_np_personalidad_line" style="<?php echo $sStyleReadLab_np_personalidad; ?>"><?php echo $this->form_format_readonly("np_personalidad", $this->form_encode_input($np_personalidad_val)); ?></span><span id="id_read_off_np_personalidad" class="css_read_off_np_personalidad<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_np_personalidad; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_np_personalidad_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="np_personalidad" id="id_sc_field_np_personalidad" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $np_personalidad; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_np_personalidad_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_np_personalidad_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['np_filosofia']))
    {
        $this->nm_new_label['np_filosofia'] = "¿Cuál es su filosofía de vida?";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $np_filosofia = $this->np_filosofia;
   $sStyleHidden_np_filosofia = '';
   if (isset($this->nmgp_cmp_hidden['np_filosofia']) && $this->nmgp_cmp_hidden['np_filosofia'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['np_filosofia']);
       $sStyleHidden_np_filosofia = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_np_filosofia = 'display: none;';
   $sStyleReadInp_np_filosofia = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['np_filosofia']) && $this->nmgp_cmp_readonly['np_filosofia'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['np_filosofia']);
       $sStyleReadLab_np_filosofia = '';
       $sStyleReadInp_np_filosofia = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['np_filosofia']) && $this->nmgp_cmp_hidden['np_filosofia'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="np_filosofia" value="<?php echo $this->form_encode_input($np_filosofia) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_np_filosofia_line" id="hidden_field_data_np_filosofia" style="<?php echo $sStyleHidden_np_filosofia; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_np_filosofia_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_np_filosofia_label" style=""><span id="id_label_np_filosofia"><?php echo $this->nm_new_label['np_filosofia']; ?></span></span><br>
<?php
$np_filosofia_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($np_filosofia));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["np_filosofia"]) &&  $this->nmgp_cmp_readonly["np_filosofia"] == "on") { 

 ?>
<input type="hidden" name="np_filosofia" value="<?php echo $this->form_encode_input($np_filosofia) . "\">" . $np_filosofia_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_np_filosofia" class="sc-ui-readonly-np_filosofia css_np_filosofia_line" style="<?php echo $sStyleReadLab_np_filosofia; ?>"><?php echo $this->form_format_readonly("np_filosofia", $this->form_encode_input($np_filosofia_val)); ?></span><span id="id_read_off_np_filosofia" class="css_read_off_np_filosofia<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_np_filosofia; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_np_filosofia_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="np_filosofia" id="id_sc_field_np_filosofia" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $np_filosofia; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_np_filosofia_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_np_filosofia_text"></span></td></tr></table></td></tr></table> </TD>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['run_iframe'] != "R")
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['run_iframe'] != "R")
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
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['run_iframe'] != "F") { if ('parcial' == $this->form_paginacao) {?><script>summary_atualiza(<?php echo ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['reg_start'] + 1). ", " . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['reg_qtd'] . ", " . ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['total'] + 1)?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['run_iframe'] != "F") { if ('total' == $this->form_paginacao) {?><script>summary_atualiza(1, <?php echo $this->sc_max_reg . ", " . $this->sc_max_reg?>);</script><?php }} ?>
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
  $nm_sc_blocos_da_pag = array(0,1,2,3,4,5,6,7,8,9,10,11);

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
  $nm_sc_blocos_da_pag = array(0,1,2,3,4,5,6,7,8,9,10,11);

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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("gs_form_consulta_mob");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("gs_form_consulta_mob");
 parent.scAjaxDetailHeight("gs_form_consulta_mob", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("gs_form_consulta_mob", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("gs_form_consulta_mob", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['sc_modal'])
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
	function scBtnFn_boton_diag() {
		if ($("#sc_boton_diag_top").length && $("#sc_boton_diag_top").is(":visible")) {
			sc_btn_boton_diag()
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
$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_mob']['buttonStatus'] = $this->nmgp_botoes;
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
