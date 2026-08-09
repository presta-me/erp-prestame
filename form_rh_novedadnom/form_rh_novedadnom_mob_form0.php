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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmi_titl'] . " - NOVEDAD"); } else { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmu_titl'] . " - NOVEDAD"); } ?></TITLE>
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
.css_read_off_finicio button {
	background-color: transparent;
	border: 0;
	padding: 0
}
.css_read_off_fecha_inicio button {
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
 <style type="text/css">
  .scSpin_cant_recurrente_obj {
   border: 0 !important;
   margin: 0 20px 0 0 !important;
  }
 </style>
<link rel="stylesheet" href="<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/select2/css/select2.min.css" type="text/css" />
<script type="text/javascript" src="<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/select2/js/select2.full.min.js"></script>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>scInput.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.scInput.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.scInput2.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.fieldSelection.js"></SCRIPT>
 <?php
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>form_rh_novedadnom/form_rh_novedadnom_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("form_rh_novedadnom_mob_sajax_js.php");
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
function navpage_atualiza(str_navpage)
{
    if (document.getElementById("sc_b_navpage_b")) document.getElementById("sc_b_navpage_b").innerHTML = str_navpage;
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
     if (F_name == "cant_recurrente")
     {
        $('input[name="cant_recurrente"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="cant_recurrente"]').addClass("scFormInputDisabled");
            $("#id_sc_field_cant_recurrente").spinner("disable");
        }
        else {
            $('input[name="cant_recurrente"]').removeClass("scFormInputDisabled");
            $("#id_sc_field_cant_recurrente").spinner("enable");
        }
     }
     if (F_name == "tipo")
     {
        $('input[name="tipo"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="tipo"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="tipo"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "descuento")
     {
        $('select[name="descuento"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('select[name="descuento"]').addClass("scFormInputDisabled");
        }
        else {
            $('select[name="descuento"]').removeClass("scFormInputDisabled");
        }
     }
  }
 } // nm_field_disabled
<?php

include_once('form_rh_novedadnom_mob_jquery.php');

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

<?php
if ('' == $this->scFormFocusErrorName)
{
?>
  scFocusField('empleado');

<?php
}
?>
  addAutocomplete(this);

  $("#hidden_bloco_1,#hidden_bloco_2").each(function() {
   $(this.rows[0]).bind("click", {block: this}, toggleBlock)
                  .mouseover(function() { $(this).css("cursor", "pointer"); })
                  .mouseout(function() { $(this).css("cursor", ""); });
  });

  sc_form_onload();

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
    "hidden_bloco_1": true,
    "hidden_bloco_2": true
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


  $(".sc-ui-autocomp-empleado", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "empleado" != sId ? sId.substr(8) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_form_rh_novedadnom_mob_event_empleado_onchange) { do_ajax_form_rh_novedadnom_mob_event_empleado_onchange(sRow); }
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
     url: "form_rh_novedadnom_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_empleado",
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
    var sId = $(this).attr("id").substr(6), sRow = 'empleado' != sId ? sId.substr(8) : '';
    if ("" == $(this).val()) {
     do_ajax_form_rh_novedadnom_mob_event_empleado_onchange(sRow);
    }
   },
   focus: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'empleado' != sId ? sId.substr(8) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'empleado' != sId ? sId.substr(8) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    do_ajax_form_rh_novedadnom_mob_event_empleado_onchange(sRow);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_empleado", elem).on("focus", function() {
    $("#id_sc_field_empleado").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_empleado").trigger("blur");
  });

  $(".sc-ui-autocomp-novedad", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "novedad" != sId ? sId.substr(7) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_form_rh_novedadnom_mob_event_novedad_onchange) { do_ajax_form_rh_novedadnom_mob_event_novedad_onchange(sRow); }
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
     url: "form_rh_novedadnom_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_novedad",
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
    var sId = $(this).attr("id").substr(6), sRow = 'novedad' != sId ? sId.substr(7) : '';
    if ("" == $(this).val()) {
     do_ajax_form_rh_novedadnom_mob_event_novedad_onchange(sRow);
    }
   },
   focus: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'novedad' != sId ? sId.substr(7) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'novedad' != sId ? sId.substr(7) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    do_ajax_form_rh_novedadnom_mob_event_novedad_onchange(sRow);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_novedad", elem).on("focus", function() {
    $("#id_sc_field_novedad").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_novedad").trigger("blur");
  });
}
</script>
</HEAD>
<?php
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['recarga'];
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
    $remove_border = '';
    $vertical_center = '';
?>
<body class="scFormPage" style="<?php echo $remove_margin . $str_iframe_body . $vertical_center; ?>">
<?php

if (isset($_SESSION['scriptcase']['form_rh_novedadnom']['error_buffer']) && '' != $_SESSION['scriptcase']['form_rh_novedadnom']['error_buffer'])
{
    echo $_SESSION['scriptcase']['form_rh_novedadnom']['error_buffer'];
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
 include_once("form_rh_novedadnom_mob_js0.php");
?>
<script type="text/javascript"> 
nmdg_enter_tab = true;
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
               action="form_rh_novedadnom_mob.php" 
               onsubmit="return false;" 
               target="_self">
<input type="hidden" name="nmgp_url_saida" value="">
<?php
if ('novo' == $this->nmgp_opcao || 'incluir' == $this->nmgp_opcao)
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['insert_validation'] = md5(time() . rand(1, 99999));
?>
<input type="hidden" name="nmgp_ins_valid" value="<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['insert_validation']; ?>">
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
<input type="hidden" name="id_novedadnom" value="<?php  echo $this->form_encode_input($this->id_novedadnom) ?>">
<input type="hidden" name="_sc_force_mobile" id="sc-id-mobile-control" value="" />
<?php
$_SESSION['scriptcase']['error_span_title']['form_rh_novedadnom_mob'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['form_rh_novedadnom_mob'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['dashboard_info']['maximized']))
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
        	<td id="lin1_col1" class="scFormHeaderFont"><span><?php if ($this->nmgp_opcao == "novo") { echo "" . $this->Ini->Nm_lang['lang_othr_frmi_titl'] . " - NOVEDAD"; } else { echo "" . $this->Ini->Nm_lang['lang_othr_frmu_titl'] . " - NOVEDAD"; } ?></span></td>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['run_iframe'] != "R")
{
    $NM_btn = false;
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['delete'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bexcluir", "scBtnFn_sys_format_exc()", "scBtnFn_sys_format_exc()", "sc_b_del_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Delete)", "sc-unique-btn-15", "", "");?>
 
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
       <?php echo nmButtonOutput($this->arr_buttons, "bnovo", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_new_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Enter)", "sc-unique-btn-16", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!$this->Embutida_call || $this->sc_evento == "novo" || $this->sc_evento == "insert" || $this->sc_evento == "incluir")) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bincluir", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_ins_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Enter)", "sc-unique-btn-17", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!$this->Embutida_call || $this->sc_evento == "novo" || $this->sc_evento == "insert" || $this->sc_evento == "incluir")) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on" && $this->nmgp_botoes['cancel'] == "on") && ($this->nm_flag_saida_novo != "S" || $this->nmgp_botoes['exit'] != "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bcancelar", "scBtnFn_sys_format_cnl()", "scBtnFn_sys_format_cnl()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Escape)", "sc-unique-btn-18", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['update'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "balterar", "scBtnFn_sys_format_alt()", "scBtnFn_sys_format_alt()", "sc_b_upd_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + S)", "sc-unique-btn-19", "", "");?>
 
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
    if (($opcao_botoes == "novo") && (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && ($nm_apl_dependente != 1 || $this->nm_Start_new) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['run_iframe'] != "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = (($this->nm_flag_saida_novo == "S" || ($this->nm_Start_new && !$this->aba_iframe)) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-20", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['run_iframe'] == "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = ($this->nm_flag_saida_novo == "S" && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-21", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-22", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-23", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-24", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['empty_filter'] = true;
       }
  }
?>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_0"><!-- bloco_c -->
<?php
   if (!isset($this->nmgp_cmp_hidden['id_hija']))
   {
       $this->nmgp_cmp_hidden['id_hija'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['numcuota']))
   {
       $this->nmgp_cmp_hidden['numcuota'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['vtotal']))
   {
       $this->nmgp_cmp_hidden['vtotal'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['saldonovedad']))
   {
       $this->nmgp_cmp_hidden['saldonovedad'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['novliquidada']))
   {
       $this->nmgp_cmp_hidden['novliquidada'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['diasdinerovaca']))
   {
       $this->nmgp_cmp_hidden['diasdinerovaca'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['factor_in']))
   {
       $this->nmgp_cmp_hidden['factor_in'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['creada_por']))
   {
       $this->nmgp_cmp_hidden['creada_por'] = 'off';
   }
?>
<TABLE align="center" id="hidden_bloco_0" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['fnovedad']))
    {
        $this->nm_new_label['fnovedad'] = "Fecha Ingreso novedad";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fnovedad = $this->fnovedad;
   $sStyleHidden_fnovedad = '';
   if (isset($this->nmgp_cmp_hidden['fnovedad']) && $this->nmgp_cmp_hidden['fnovedad'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fnovedad']);
       $sStyleHidden_fnovedad = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fnovedad = 'display: none;';
   $sStyleReadInp_fnovedad = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fnovedad']) && $this->nmgp_cmp_readonly['fnovedad'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fnovedad']);
       $sStyleReadLab_fnovedad = '';
       $sStyleReadInp_fnovedad = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fnovedad']) && $this->nmgp_cmp_hidden['fnovedad'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fnovedad" value="<?php echo $this->form_encode_input($fnovedad) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fnovedad_line" id="hidden_field_data_fnovedad" style="<?php echo $sStyleHidden_fnovedad; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fnovedad_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fnovedad_label" style=""><span id="id_label_fnovedad"><?php echo $this->nm_new_label['fnovedad']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['php_cmp_required']['fnovedad']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['php_cmp_required']['fnovedad'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fnovedad"]) &&  $this->nmgp_cmp_readonly["fnovedad"] == "on") { 

 ?>
<input type="hidden" name="fnovedad" value="<?php echo $this->form_encode_input($fnovedad) . "\">" . $fnovedad . ""; ?>
<?php } else { ?>
<span id="id_read_on_fnovedad" class="sc-ui-readonly-fnovedad css_fnovedad_line" style="<?php echo $sStyleReadLab_fnovedad; ?>"><?php echo $this->form_format_readonly("fnovedad", $this->form_encode_input($fnovedad)); ?></span><span id="id_read_off_fnovedad" class="css_read_off_fnovedad<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fnovedad; ?>"><?php
$tmp_form_data = $this->field_config['fnovedad']['date_format'];
$tmp_form_data = str_replace('aaaa', 'yyyy', $tmp_form_data);
$tmp_form_data = str_replace('dd'  , $this->Ini->Nm_lang['lang_othr_date_days'], $tmp_form_data);
$tmp_form_data = str_replace('mm'  , $this->Ini->Nm_lang['lang_othr_date_mnth'], $tmp_form_data);
$tmp_form_data = str_replace('yyyy', $this->Ini->Nm_lang['lang_othr_date_year'], $tmp_form_data);
$tmp_form_data = str_replace('hh'  , $this->Ini->Nm_lang['lang_othr_date_hour'], $tmp_form_data);
$tmp_form_data = str_replace('ii'  , $this->Ini->Nm_lang['lang_othr_date_mint'], $tmp_form_data);
$tmp_form_data = str_replace('ss'  , $this->Ini->Nm_lang['lang_othr_date_scnd'], $tmp_form_data);
$tmp_form_data = str_replace(';'   , ' '                                       , $tmp_form_data);
?>

 <input class="sc-js-input scFormObjectOdd css_fnovedad_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_fnovedad" type=text name="fnovedad" value="<?php echo $this->form_encode_input($fnovedad) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fnovedad']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fnovedad']['date_format']; ?>', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fnovedad_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fnovedad_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['empleado']))
    {
        $this->nm_new_label['empleado'] = "Empleado";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $empleado = $this->empleado;
   $sStyleHidden_empleado = '';
   if (isset($this->nmgp_cmp_hidden['empleado']) && $this->nmgp_cmp_hidden['empleado'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['empleado']);
       $sStyleHidden_empleado = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_empleado = 'display: none;';
   $sStyleReadInp_empleado = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['empleado']) && $this->nmgp_cmp_readonly['empleado'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['empleado']);
       $sStyleReadLab_empleado = '';
       $sStyleReadInp_empleado = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['empleado']) && $this->nmgp_cmp_hidden['empleado'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="empleado" value="<?php echo $this->form_encode_input($empleado) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_empleado_line" id="hidden_field_data_empleado" style="<?php echo $sStyleHidden_empleado; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_empleado_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_empleado_label" style=""><span id="id_label_empleado"><?php echo $this->nm_new_label['empleado']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['php_cmp_required']['empleado']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['php_cmp_required']['empleado'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["empleado"]) &&  $this->nmgp_cmp_readonly["empleado"] == "on") { 

 ?>
<input type="hidden" name="empleado" value="<?php echo $this->form_encode_input($empleado) . "\">" . $empleado . ""; ?>
<?php } else { ?>

<?php
$aRecData['empleado'] = $this->empleado;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['Lookup_empleado']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['Lookup_empleado'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['Lookup_empleado']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['Lookup_empleado'] = array(); 
    }

   $old_value_fnovedad = $this->fnovedad;
   $old_value_empleado = $this->empleado;
   $old_value_novedad = $this->novedad;
   $old_value_finicio = $this->finicio;
   $old_value_cant_recurrente = $this->cant_recurrente;
   $old_value_fecha_inicio = $this->fecha_inicio;
   $old_value_fecha_fin = $this->fecha_fin;
   $old_value_cantidad = $this->cantidad;
   $old_value_vcuota = $this->vcuota;
   $old_value_numcuota = $this->numcuota;
   $old_value_vtotal = $this->vtotal;
   $old_value_saldonovedad = $this->saldonovedad;
   $old_value_diasdinerovaca = $this->diasdinerovaca;
   $old_value_factor_in = $this->factor_in;
   $old_value_id_hija = $this->id_hija;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("empleado");

   $unformatted_value_fnovedad = $this->fnovedad;
   $unformatted_value_empleado = $this->empleado;
   $unformatted_value_novedad = $this->novedad;
   $unformatted_value_finicio = $this->finicio;
   $unformatted_value_cant_recurrente = $this->cant_recurrente;
   $unformatted_value_fecha_inicio = $this->fecha_inicio;
   $unformatted_value_fecha_fin = $this->fecha_fin;
   $unformatted_value_cantidad = $this->cantidad;
   $unformatted_value_vcuota = $this->vcuota;
   $unformatted_value_numcuota = $this->numcuota;
   $unformatted_value_vtotal = $this->vtotal;
   $unformatted_value_saldonovedad = $this->saldonovedad;
   $unformatted_value_diasdinerovaca = $this->diasdinerovaca;
   $unformatted_value_factor_in = $this->factor_in;
   $unformatted_value_id_hija = $this->id_hija;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_t, id_empleado + ' ' + primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido FROM empleados WHERE (activo=1) AND id_t = " . substr($this->Db->qstr($this->empleado), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_t, concat(id_empleado, ' ',primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ', segundo_apellido) FROM empleados WHERE (activo=1) AND id_t = " . substr($this->Db->qstr($this->empleado), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_t, id_empleado&' '&primer_nombre&' '&segundo_nombre&' '&primer_apellido&' '&segundo_apellido FROM empleados WHERE (activo=1) AND id_t = " . substr($this->Db->qstr($this->empleado), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_t, id_empleado||' '||primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE (activo=1) AND id_t = " . substr($this->Db->qstr($this->empleado), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_t, id_empleado + ' ' + primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido FROM empleados WHERE (activo=1) AND id_t = " . substr($this->Db->qstr($this->empleado), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_t, id_empleado||' '||primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE (activo=1) AND id_t = " . substr($this->Db->qstr($this->empleado), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   else
   {
       $nm_comando = "SELECT id_t, id_empleado||' '||primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE (activo=1) AND id_t = " . substr($this->Db->qstr($this->empleado), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }

   $this->fnovedad = $old_value_fnovedad;
   $this->empleado = $old_value_empleado;
   $this->novedad = $old_value_novedad;
   $this->finicio = $old_value_finicio;
   $this->cant_recurrente = $old_value_cant_recurrente;
   $this->fecha_inicio = $old_value_fecha_inicio;
   $this->fecha_fin = $old_value_fecha_fin;
   $this->cantidad = $old_value_cantidad;
   $this->vcuota = $old_value_vcuota;
   $this->numcuota = $old_value_numcuota;
   $this->vtotal = $old_value_vtotal;
   $this->saldonovedad = $old_value_saldonovedad;
   $this->diasdinerovaca = $old_value_diasdinerovaca;
   $this->factor_in = $old_value_factor_in;
   $this->id_hija = $old_value_id_hija;

   if ('' != $this->empleado && '' != $this->empleado && '' != $this->empleado && '' != $this->empleado && '' != $this->empleado && '' != $this->empleado && '' != $this->empleado)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['Lookup_empleado'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_empleado])) ? $aLookup[0][$unformatted_value_empleado] : $this->empleado;
$empleado_look = (isset($aLookup[0][$unformatted_value_empleado])) ? $aLookup[0][$unformatted_value_empleado] : $this->empleado;
?>
<span id="id_read_on_empleado" class="sc-ui-readonly-empleado css_empleado_line" style="<?php echo $sStyleReadLab_empleado; ?>"><?php echo $this->form_format_readonly("empleado", str_replace("<", "&lt;", $empleado_look)); ?></span><span id="id_read_off_empleado" class="css_read_off_empleado<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_empleado; ?>">
 <input class="sc-js-input scFormObjectOdd css_empleado_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_empleado" type=text name="empleado" value="<?php echo $this->form_encode_input($empleado) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=30"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 30, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['empleado']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['empleado']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['empleado']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['empleado'] = $this->empleado;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['Lookup_empleado']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['Lookup_empleado'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['Lookup_empleado']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['Lookup_empleado'] = array(); 
    }

   $old_value_fnovedad = $this->fnovedad;
   $old_value_empleado = $this->empleado;
   $old_value_novedad = $this->novedad;
   $old_value_finicio = $this->finicio;
   $old_value_cant_recurrente = $this->cant_recurrente;
   $old_value_fecha_inicio = $this->fecha_inicio;
   $old_value_fecha_fin = $this->fecha_fin;
   $old_value_cantidad = $this->cantidad;
   $old_value_vcuota = $this->vcuota;
   $old_value_numcuota = $this->numcuota;
   $old_value_vtotal = $this->vtotal;
   $old_value_saldonovedad = $this->saldonovedad;
   $old_value_diasdinerovaca = $this->diasdinerovaca;
   $old_value_factor_in = $this->factor_in;
   $old_value_id_hija = $this->id_hija;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("empleado");

   $unformatted_value_fnovedad = $this->fnovedad;
   $unformatted_value_empleado = $this->empleado;
   $unformatted_value_novedad = $this->novedad;
   $unformatted_value_finicio = $this->finicio;
   $unformatted_value_cant_recurrente = $this->cant_recurrente;
   $unformatted_value_fecha_inicio = $this->fecha_inicio;
   $unformatted_value_fecha_fin = $this->fecha_fin;
   $unformatted_value_cantidad = $this->cantidad;
   $unformatted_value_vcuota = $this->vcuota;
   $unformatted_value_numcuota = $this->numcuota;
   $unformatted_value_vtotal = $this->vtotal;
   $unformatted_value_saldonovedad = $this->saldonovedad;
   $unformatted_value_diasdinerovaca = $this->diasdinerovaca;
   $unformatted_value_factor_in = $this->factor_in;
   $unformatted_value_id_hija = $this->id_hija;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_t, id_empleado + ' ' + primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido FROM empleados WHERE (activo=1) AND id_t = " . substr($this->Db->qstr($this->empleado), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_t, concat(id_empleado, ' ',primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ', segundo_apellido) FROM empleados WHERE (activo=1) AND id_t = " . substr($this->Db->qstr($this->empleado), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_t, id_empleado&' '&primer_nombre&' '&segundo_nombre&' '&primer_apellido&' '&segundo_apellido FROM empleados WHERE (activo=1) AND id_t = " . substr($this->Db->qstr($this->empleado), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_t, id_empleado||' '||primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE (activo=1) AND id_t = " . substr($this->Db->qstr($this->empleado), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_t, id_empleado + ' ' + primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido FROM empleados WHERE (activo=1) AND id_t = " . substr($this->Db->qstr($this->empleado), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_t, id_empleado||' '||primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE (activo=1) AND id_t = " . substr($this->Db->qstr($this->empleado), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   else
   {
       $nm_comando = "SELECT id_t, id_empleado||' '||primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE (activo=1) AND id_t = " . substr($this->Db->qstr($this->empleado), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }

   $this->fnovedad = $old_value_fnovedad;
   $this->empleado = $old_value_empleado;
   $this->novedad = $old_value_novedad;
   $this->finicio = $old_value_finicio;
   $this->cant_recurrente = $old_value_cant_recurrente;
   $this->fecha_inicio = $old_value_fecha_inicio;
   $this->fecha_fin = $old_value_fecha_fin;
   $this->cantidad = $old_value_cantidad;
   $this->vcuota = $old_value_vcuota;
   $this->numcuota = $old_value_numcuota;
   $this->vtotal = $old_value_vtotal;
   $this->saldonovedad = $old_value_saldonovedad;
   $this->diasdinerovaca = $old_value_diasdinerovaca;
   $this->factor_in = $old_value_factor_in;
   $this->id_hija = $old_value_id_hija;

   if ('' != $this->empleado && '' != $this->empleado && '' != $this->empleado && '' != $this->empleado && '' != $this->empleado && '' != $this->empleado && '' != $this->empleado)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['Lookup_empleado'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_empleado])) ? $aLookup[0][$unformatted_value_empleado] : '';
$empleado_look = (isset($aLookup[0][$unformatted_value_empleado])) ? $aLookup[0][$unformatted_value_empleado] : '';
?>
<input type="text" id="id_ac_empleado" name="empleado_autocomp" class="scFormObjectOdd sc-ui-autocomp-empleado sc-js-input css_empleado_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="45" value="<?php echo $sAutocompValue; ?>" alt="{type: 'checkbox', enterTab: true}" /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_empleado_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_empleado_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['multicentro']))
   {
       $this->nm_new_label['multicentro'] = "Subcentro de costos";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $multicentro = $this->multicentro;
   $sStyleHidden_multicentro = '';
   if (isset($this->nmgp_cmp_hidden['multicentro']) && $this->nmgp_cmp_hidden['multicentro'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['multicentro']);
       $sStyleHidden_multicentro = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_multicentro = 'display: none;';
   $sStyleReadInp_multicentro = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['multicentro']) && $this->nmgp_cmp_readonly['multicentro'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['multicentro']);
       $sStyleReadLab_multicentro = '';
       $sStyleReadInp_multicentro = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['multicentro']) && $this->nmgp_cmp_hidden['multicentro'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="multicentro" value="<?php echo $this->form_encode_input($this->multicentro) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_multicentro_line" id="hidden_field_data_multicentro" style="<?php echo $sStyleHidden_multicentro; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_multicentro_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_multicentro_label" style=""><span id="id_label_multicentro"><?php echo $this->nm_new_label['multicentro']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["multicentro"]) &&  $this->nmgp_cmp_readonly["multicentro"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['Lookup_multicentro']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['Lookup_multicentro'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['Lookup_multicentro']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['Lookup_multicentro'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['Lookup_multicentro']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['Lookup_multicentro'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['Lookup_multicentro']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['Lookup_multicentro'] = array(); 
    }

   $old_value_fnovedad = $this->fnovedad;
   $old_value_empleado = $this->empleado;
   $old_value_novedad = $this->novedad;
   $old_value_finicio = $this->finicio;
   $old_value_cant_recurrente = $this->cant_recurrente;
   $old_value_fecha_inicio = $this->fecha_inicio;
   $old_value_fecha_fin = $this->fecha_fin;
   $old_value_cantidad = $this->cantidad;
   $old_value_vcuota = $this->vcuota;
   $old_value_numcuota = $this->numcuota;
   $old_value_vtotal = $this->vtotal;
   $old_value_saldonovedad = $this->saldonovedad;
   $old_value_diasdinerovaca = $this->diasdinerovaca;
   $old_value_factor_in = $this->factor_in;
   $old_value_id_hija = $this->id_hija;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fnovedad = $this->fnovedad;
   $unformatted_value_empleado = $this->empleado;
   $unformatted_value_novedad = $this->novedad;
   $unformatted_value_finicio = $this->finicio;
   $unformatted_value_cant_recurrente = $this->cant_recurrente;
   $unformatted_value_fecha_inicio = $this->fecha_inicio;
   $unformatted_value_fecha_fin = $this->fecha_fin;
   $unformatted_value_cantidad = $this->cantidad;
   $unformatted_value_vcuota = $this->vcuota;
   $unformatted_value_numcuota = $this->numcuota;
   $unformatted_value_vtotal = $this->vtotal;
   $unformatted_value_saldonovedad = $this->saldonovedad;
   $unformatted_value_diasdinerovaca = $this->diasdinerovaca;
   $unformatted_value_factor_in = $this->factor_in;
   $unformatted_value_id_hija = $this->id_hija;

   $nm_comando = "SELECT id, concat(codigo,'  ', nombre)  FROM empresa_subcentrocosto  ORDER BY nombre, codigo";

   $this->fnovedad = $old_value_fnovedad;
   $this->empleado = $old_value_empleado;
   $this->novedad = $old_value_novedad;
   $this->finicio = $old_value_finicio;
   $this->cant_recurrente = $old_value_cant_recurrente;
   $this->fecha_inicio = $old_value_fecha_inicio;
   $this->fecha_fin = $old_value_fecha_fin;
   $this->cantidad = $old_value_cantidad;
   $this->vcuota = $old_value_vcuota;
   $this->numcuota = $old_value_numcuota;
   $this->vtotal = $old_value_vtotal;
   $this->saldonovedad = $old_value_saldonovedad;
   $this->diasdinerovaca = $old_value_diasdinerovaca;
   $this->factor_in = $old_value_factor_in;
   $this->id_hija = $old_value_id_hija;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['Lookup_multicentro'][] = $rs->fields[0];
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
   $multicentro_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->multicentro_1))
          {
              foreach ($this->multicentro_1 as $tmp_multicentro)
              {
                  if (trim($tmp_multicentro) === trim($cadaselect[1])) { $multicentro_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->multicentro) === trim($cadaselect[1])) { $multicentro_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="multicentro" value="<?php echo $this->form_encode_input($multicentro) . "\">" . $multicentro_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_multicentro();
   $x = 0 ; 
   $multicentro_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->multicentro_1))
          {
              foreach ($this->multicentro_1 as $tmp_multicentro)
              {
                  if (trim($tmp_multicentro) === trim($cadaselect[1])) { $multicentro_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->multicentro) === trim($cadaselect[1])) { $multicentro_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($multicentro_look))
          {
              $multicentro_look = $this->multicentro;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_multicentro\" class=\"css_multicentro_line\" style=\"" .  $sStyleReadLab_multicentro . "\">" . $this->form_format_readonly("multicentro", $this->form_encode_input($multicentro_look)) . "</span><span id=\"id_read_off_multicentro\" class=\"css_read_off_multicentro" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_multicentro . "\">";
   echo " <span id=\"idAjaxSelect_multicentro\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_multicentro_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_multicentro\" name=\"multicentro\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['Lookup_multicentro'][] = '0'; 
   echo "  <option value=\"0\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->multicentro) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->multicentro)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_multicentro_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_multicentro_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['novedad']))
    {
        $this->nm_new_label['novedad'] = "Novedad";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $novedad = $this->novedad;
   $sStyleHidden_novedad = '';
   if (isset($this->nmgp_cmp_hidden['novedad']) && $this->nmgp_cmp_hidden['novedad'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['novedad']);
       $sStyleHidden_novedad = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_novedad = 'display: none;';
   $sStyleReadInp_novedad = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['novedad']) && $this->nmgp_cmp_readonly['novedad'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['novedad']);
       $sStyleReadLab_novedad = '';
       $sStyleReadInp_novedad = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['novedad']) && $this->nmgp_cmp_hidden['novedad'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="novedad" value="<?php echo $this->form_encode_input($novedad) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_novedad_line" id="hidden_field_data_novedad" style="<?php echo $sStyleHidden_novedad; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_novedad_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_novedad_label" style=""><span id="id_label_novedad"><?php echo $this->nm_new_label['novedad']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['php_cmp_required']['novedad']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['php_cmp_required']['novedad'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["novedad"]) &&  $this->nmgp_cmp_readonly["novedad"] == "on") { 

 ?>
<input type="hidden" name="novedad" value="<?php echo $this->form_encode_input($novedad) . "\">" . $novedad . ""; ?>
<?php } else { ?>

<?php
$aRecData['novedad'] = $this->novedad;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['Lookup_novedad']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['Lookup_novedad'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['Lookup_novedad']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['Lookup_novedad'] = array(); 
    }

   $old_value_fnovedad = $this->fnovedad;
   $old_value_empleado = $this->empleado;
   $old_value_novedad = $this->novedad;
   $old_value_finicio = $this->finicio;
   $old_value_cant_recurrente = $this->cant_recurrente;
   $old_value_fecha_inicio = $this->fecha_inicio;
   $old_value_fecha_fin = $this->fecha_fin;
   $old_value_cantidad = $this->cantidad;
   $old_value_vcuota = $this->vcuota;
   $old_value_numcuota = $this->numcuota;
   $old_value_vtotal = $this->vtotal;
   $old_value_saldonovedad = $this->saldonovedad;
   $old_value_diasdinerovaca = $this->diasdinerovaca;
   $old_value_factor_in = $this->factor_in;
   $old_value_id_hija = $this->id_hija;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("novedad");

   $unformatted_value_fnovedad = $this->fnovedad;
   $unformatted_value_empleado = $this->empleado;
   $unformatted_value_novedad = $this->novedad;
   $unformatted_value_finicio = $this->finicio;
   $unformatted_value_cant_recurrente = $this->cant_recurrente;
   $unformatted_value_fecha_inicio = $this->fecha_inicio;
   $unformatted_value_fecha_fin = $this->fecha_fin;
   $unformatted_value_cantidad = $this->cantidad;
   $unformatted_value_vcuota = $this->vcuota;
   $unformatted_value_numcuota = $this->numcuota;
   $unformatted_value_vtotal = $this->vtotal;
   $unformatted_value_saldonovedad = $this->saldonovedad;
   $unformatted_value_diasdinerovaca = $this->diasdinerovaca;
   $unformatted_value_factor_in = $this->factor_in;
   $unformatted_value_id_hija = $this->id_hija;

   $nm_comando = "SELECT idnovedades, nombre FROM rh_novedades WHERE idnovedades = " . substr($this->Db->qstr($this->novedad), 1, -1) . " ORDER BY nombre";

   $this->fnovedad = $old_value_fnovedad;
   $this->empleado = $old_value_empleado;
   $this->novedad = $old_value_novedad;
   $this->finicio = $old_value_finicio;
   $this->cant_recurrente = $old_value_cant_recurrente;
   $this->fecha_inicio = $old_value_fecha_inicio;
   $this->fecha_fin = $old_value_fecha_fin;
   $this->cantidad = $old_value_cantidad;
   $this->vcuota = $old_value_vcuota;
   $this->numcuota = $old_value_numcuota;
   $this->vtotal = $old_value_vtotal;
   $this->saldonovedad = $old_value_saldonovedad;
   $this->diasdinerovaca = $old_value_diasdinerovaca;
   $this->factor_in = $old_value_factor_in;
   $this->id_hija = $old_value_id_hija;

   if ('' != $this->novedad)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['Lookup_novedad'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_novedad])) ? $aLookup[0][$unformatted_value_novedad] : $this->novedad;
$novedad_look = (isset($aLookup[0][$unformatted_value_novedad])) ? $aLookup[0][$unformatted_value_novedad] : $this->novedad;
?>
<span id="id_read_on_novedad" class="sc-ui-readonly-novedad css_novedad_line" style="<?php echo $sStyleReadLab_novedad; ?>"><?php echo $this->form_format_readonly("novedad", str_replace("<", "&lt;", $novedad_look)); ?></span><span id="id_read_off_novedad" class="css_read_off_novedad<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_novedad; ?>">
 <input class="sc-js-input scFormObjectOdd css_novedad_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_novedad" type=text name="novedad" value="<?php echo $this->form_encode_input($novedad) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['novedad']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['novedad']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['novedad']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['novedad'] = $this->novedad;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['Lookup_novedad']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['Lookup_novedad'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['Lookup_novedad']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['Lookup_novedad'] = array(); 
    }

   $old_value_fnovedad = $this->fnovedad;
   $old_value_empleado = $this->empleado;
   $old_value_novedad = $this->novedad;
   $old_value_finicio = $this->finicio;
   $old_value_cant_recurrente = $this->cant_recurrente;
   $old_value_fecha_inicio = $this->fecha_inicio;
   $old_value_fecha_fin = $this->fecha_fin;
   $old_value_cantidad = $this->cantidad;
   $old_value_vcuota = $this->vcuota;
   $old_value_numcuota = $this->numcuota;
   $old_value_vtotal = $this->vtotal;
   $old_value_saldonovedad = $this->saldonovedad;
   $old_value_diasdinerovaca = $this->diasdinerovaca;
   $old_value_factor_in = $this->factor_in;
   $old_value_id_hija = $this->id_hija;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("novedad");

   $unformatted_value_fnovedad = $this->fnovedad;
   $unformatted_value_empleado = $this->empleado;
   $unformatted_value_novedad = $this->novedad;
   $unformatted_value_finicio = $this->finicio;
   $unformatted_value_cant_recurrente = $this->cant_recurrente;
   $unformatted_value_fecha_inicio = $this->fecha_inicio;
   $unformatted_value_fecha_fin = $this->fecha_fin;
   $unformatted_value_cantidad = $this->cantidad;
   $unformatted_value_vcuota = $this->vcuota;
   $unformatted_value_numcuota = $this->numcuota;
   $unformatted_value_vtotal = $this->vtotal;
   $unformatted_value_saldonovedad = $this->saldonovedad;
   $unformatted_value_diasdinerovaca = $this->diasdinerovaca;
   $unformatted_value_factor_in = $this->factor_in;
   $unformatted_value_id_hija = $this->id_hija;

   $nm_comando = "SELECT idnovedades, nombre FROM rh_novedades WHERE idnovedades = " . substr($this->Db->qstr($this->novedad), 1, -1) . " ORDER BY nombre";

   $this->fnovedad = $old_value_fnovedad;
   $this->empleado = $old_value_empleado;
   $this->novedad = $old_value_novedad;
   $this->finicio = $old_value_finicio;
   $this->cant_recurrente = $old_value_cant_recurrente;
   $this->fecha_inicio = $old_value_fecha_inicio;
   $this->fecha_fin = $old_value_fecha_fin;
   $this->cantidad = $old_value_cantidad;
   $this->vcuota = $old_value_vcuota;
   $this->numcuota = $old_value_numcuota;
   $this->vtotal = $old_value_vtotal;
   $this->saldonovedad = $old_value_saldonovedad;
   $this->diasdinerovaca = $old_value_diasdinerovaca;
   $this->factor_in = $old_value_factor_in;
   $this->id_hija = $old_value_id_hija;

   if ('' != $this->novedad)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['Lookup_novedad'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_novedad])) ? $aLookup[0][$unformatted_value_novedad] : '';
$novedad_look = (isset($aLookup[0][$unformatted_value_novedad])) ? $aLookup[0][$unformatted_value_novedad] : '';
?>
<input type="text" id="id_ac_novedad" name="novedad_autocomp" class="scFormObjectOdd sc-ui-autocomp-novedad sc-js-input css_novedad_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="45" value="<?php echo $sAutocompValue; ?>" alt="{type: 'checkbox', enterTab: true}" /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_novedad_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_novedad_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['pagar_nom']))
   {
       $this->nm_new_label['pagar_nom'] = "Pagar en :";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $pagar_nom = $this->pagar_nom;
   $sStyleHidden_pagar_nom = '';
   if (isset($this->nmgp_cmp_hidden['pagar_nom']) && $this->nmgp_cmp_hidden['pagar_nom'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['pagar_nom']);
       $sStyleHidden_pagar_nom = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_pagar_nom = 'display: none;';
   $sStyleReadInp_pagar_nom = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['pagar_nom']) && $this->nmgp_cmp_readonly['pagar_nom'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['pagar_nom']);
       $sStyleReadLab_pagar_nom = '';
       $sStyleReadInp_pagar_nom = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['pagar_nom']) && $this->nmgp_cmp_hidden['pagar_nom'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="pagar_nom" value="<?php echo $this->form_encode_input($this->pagar_nom) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_pagar_nom_line" id="hidden_field_data_pagar_nom" style="<?php echo $sStyleHidden_pagar_nom; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_pagar_nom_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_pagar_nom_label" style=""><span id="id_label_pagar_nom"><?php echo $this->nm_new_label['pagar_nom']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["pagar_nom"]) &&  $this->nmgp_cmp_readonly["pagar_nom"] == "on") { 

$pagar_nom_look = "";
 if ($this->pagar_nom == "0") { $pagar_nom_look .= "NOMINA" ;} 
 if ($this->pagar_nom == "1") { $pagar_nom_look .= "PRIMA" ;} 
 if (empty($pagar_nom_look)) { $pagar_nom_look = $this->pagar_nom; }
?>
<input type="hidden" name="pagar_nom" value="<?php echo $this->form_encode_input($pagar_nom) . "\">" . $pagar_nom_look . ""; ?>
<?php } else { ?>
<?php

$pagar_nom_look = "";
 if ($this->pagar_nom == "0") { $pagar_nom_look .= "NOMINA" ;} 
 if ($this->pagar_nom == "1") { $pagar_nom_look .= "PRIMA" ;} 
 if (empty($pagar_nom_look)) { $pagar_nom_look = $this->pagar_nom; }
?>
<span id="id_read_on_pagar_nom" class="css_pagar_nom_line"  style="<?php echo $sStyleReadLab_pagar_nom; ?>"><?php echo $this->form_format_readonly("pagar_nom", $this->form_encode_input($pagar_nom_look)); ?></span><span id="id_read_off_pagar_nom" class="css_read_off_pagar_nom<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_pagar_nom; ?>">
 <span id="idAjaxSelect_pagar_nom" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOdd css_pagar_nom_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_pagar_nom" name="pagar_nom" size="1" alt="{type: 'select', enterTab: true}">
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['Lookup_pagar_nom'][] = ''; ?>
 <option value=""></option>
 <option  value="0" <?php  if ($this->pagar_nom == "0") { echo " selected" ;} ?><?php  if (empty($this->pagar_nom)) { echo " selected" ;} ?>>NOMINA</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['Lookup_pagar_nom'][] = '0'; ?>
 <option  value="1" <?php  if ($this->pagar_nom == "1") { echo " selected" ;} ?>>PRIMA</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['Lookup_pagar_nom'][] = '1'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_pagar_nom_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_pagar_nom_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['observ']))
    {
        $this->nm_new_label['observ'] = "Observación";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $observ = $this->observ;
   $sStyleHidden_observ = '';
   if (isset($this->nmgp_cmp_hidden['observ']) && $this->nmgp_cmp_hidden['observ'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['observ']);
       $sStyleHidden_observ = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_observ = 'display: none;';
   $sStyleReadInp_observ = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['observ']) && $this->nmgp_cmp_readonly['observ'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['observ']);
       $sStyleReadLab_observ = '';
       $sStyleReadInp_observ = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['observ']) && $this->nmgp_cmp_hidden['observ'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="observ" value="<?php echo $this->form_encode_input($observ) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_observ_line" id="hidden_field_data_observ" style="<?php echo $sStyleHidden_observ; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_observ_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_observ_label" style=""><span id="id_label_observ"><?php echo $this->nm_new_label['observ']; ?></span></span><br>
<?php
$observ_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($observ));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["observ"]) &&  $this->nmgp_cmp_readonly["observ"] == "on") { 

 ?>
<input type="hidden" name="observ" value="<?php echo $this->form_encode_input($observ) . "\">" . $observ_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_observ" class="sc-ui-readonly-observ css_observ_line" style="<?php echo $sStyleReadLab_observ; ?>"><?php echo $this->form_format_readonly("observ", $this->form_encode_input($observ_val)); ?></span><span id="id_read_off_observ" class="css_read_off_observ<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_observ; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_observ_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="observ" id="id_sc_field_observ" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $observ; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_observ_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_observ_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['finicio']))
    {
        $this->nm_new_label['finicio'] = "Fecha liquidación de la novedad";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $finicio = $this->finicio;
   $sStyleHidden_finicio = '';
   if (isset($this->nmgp_cmp_hidden['finicio']) && $this->nmgp_cmp_hidden['finicio'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['finicio']);
       $sStyleHidden_finicio = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_finicio = 'display: none;';
   $sStyleReadInp_finicio = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['finicio']) && $this->nmgp_cmp_readonly['finicio'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['finicio']);
       $sStyleReadLab_finicio = '';
       $sStyleReadInp_finicio = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['finicio']) && $this->nmgp_cmp_hidden['finicio'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="finicio" value="<?php echo $this->form_encode_input($finicio) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_finicio_line" id="hidden_field_data_finicio" style="<?php echo $sStyleHidden_finicio; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_finicio_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_finicio_label" style=""><span id="id_label_finicio"><?php echo $this->nm_new_label['finicio']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['php_cmp_required']['finicio']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['php_cmp_required']['finicio'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["finicio"]) &&  $this->nmgp_cmp_readonly["finicio"] == "on") { 

 ?>
<input type="hidden" name="finicio" value="<?php echo $this->form_encode_input($finicio) . "\">" . $finicio . ""; ?>
<?php } else { ?>
<span id="id_read_on_finicio" class="sc-ui-readonly-finicio css_finicio_line" style="<?php echo $sStyleReadLab_finicio; ?>"><?php echo $this->form_format_readonly("finicio", $this->form_encode_input($finicio)); ?></span><span id="id_read_off_finicio" class="css_read_off_finicio<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_finicio; ?>"><?php
$tmp_form_data = $this->field_config['finicio']['date_format'];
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

 <input class="sc-js-input scFormObjectOdd css_finicio_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_finicio" type=text name="finicio" value="<?php echo $this->form_encode_input($finicio) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['finicio']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['finicio']['date_format']; ?>', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_finicio_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_finicio_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['tipo']))
    {
        $this->nm_new_label['tipo'] = "Tipo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tipo = $this->tipo;
   $sStyleHidden_tipo = '';
   if (isset($this->nmgp_cmp_hidden['tipo']) && $this->nmgp_cmp_hidden['tipo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tipo']);
       $sStyleHidden_tipo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tipo = 'display: none;';
   $sStyleReadInp_tipo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tipo']) && $this->nmgp_cmp_readonly['tipo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tipo']);
       $sStyleReadLab_tipo = '';
       $sStyleReadInp_tipo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tipo']) && $this->nmgp_cmp_hidden['tipo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="tipo" value="<?php echo $this->form_encode_input($tipo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tipo_line" id="hidden_field_data_tipo" style="<?php echo $sStyleHidden_tipo; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tipo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tipo_label" style=""><span id="id_label_tipo"><?php echo $this->nm_new_label['tipo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo"]) &&  $this->nmgp_cmp_readonly["tipo"] == "on") { 

 if ("1" == $this->tipo) { $tipo_look = "Recurrente";} 
 if ("2" == $this->tipo) { $tipo_look = "No Recurrente";} 
?>
<input type="hidden" name="tipo" value="<?php echo $this->form_encode_input($tipo) . "\">" . $tipo_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->tipo) { $tipo_look = "Recurrente";} 
 if ("2" == $this->tipo) { $tipo_look = "No Recurrente";} 
?>
<span id="id_read_on_tipo"  class="css_tipo_line" style="<?php echo $sStyleReadLab_tipo; ?>"><?php echo $this->form_format_readonly("tipo", $this->form_encode_input($tipo_look)); ?></span><span id="id_read_off_tipo" class="css_read_off_tipo css_tipo_line" style="<?php echo $sStyleReadInp_tipo; ?>"><div id="idAjaxRadio_tipo" style="display: inline-block"  class="css_tipo_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_tipo_line"><?php $tempOptionId = "id-opt-tipo" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-tipo sc-ui-radio-tipo sc-js-input" type=radio name="tipo" value="1"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['Lookup_tipo'][] = '1'; ?>
<?php  if ("1" == $this->tipo)  { echo " checked" ;} ?>  onClick="do_ajax_form_rh_novedadnom_mob_event_tipo_onclick();" ><label for="<?php echo $tempOptionId ?>">Recurrente</label></TD>
  <TD class="scFormDataFontOdd css_tipo_line"><?php $tempOptionId = "id-opt-tipo" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-tipo sc-ui-radio-tipo sc-js-input" type=radio name="tipo" value="2"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['Lookup_tipo'][] = '2'; ?>
<?php  if ("2" == $this->tipo)  { echo " checked" ;} ?><?php  if (empty($this->tipo)) { echo " checked" ;} ?>  onClick="do_ajax_form_rh_novedadnom_mob_event_tipo_onclick();" ><label for="<?php echo $tempOptionId ?>">No Recurrente</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cant_recurrente']))
    {
        $this->nm_new_label['cant_recurrente'] = "Cant. Recurrente";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cant_recurrente = $this->cant_recurrente;
   $sStyleHidden_cant_recurrente = '';
   if (isset($this->nmgp_cmp_hidden['cant_recurrente']) && $this->nmgp_cmp_hidden['cant_recurrente'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cant_recurrente']);
       $sStyleHidden_cant_recurrente = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cant_recurrente = 'display: none;';
   $sStyleReadInp_cant_recurrente = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cant_recurrente']) && $this->nmgp_cmp_readonly['cant_recurrente'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cant_recurrente']);
       $sStyleReadLab_cant_recurrente = '';
       $sStyleReadInp_cant_recurrente = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cant_recurrente']) && $this->nmgp_cmp_hidden['cant_recurrente'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cant_recurrente" value="<?php echo $this->form_encode_input($cant_recurrente) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cant_recurrente_line" id="hidden_field_data_cant_recurrente" style="<?php echo $sStyleHidden_cant_recurrente; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cant_recurrente_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cant_recurrente_label" style=""><span id="id_label_cant_recurrente"><?php echo $this->nm_new_label['cant_recurrente']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cant_recurrente"]) &&  $this->nmgp_cmp_readonly["cant_recurrente"] == "on") { 

 ?>
<input type="hidden" name="cant_recurrente" value="<?php echo $this->form_encode_input($cant_recurrente) . "\">" . $cant_recurrente . ""; ?>
<?php } else { ?>
<span id="id_read_on_cant_recurrente" class="sc-ui-readonly-cant_recurrente css_cant_recurrente_line" style="<?php echo $sStyleReadLab_cant_recurrente; ?>"><?php echo $this->form_format_readonly("cant_recurrente", $this->form_encode_input($this->cant_recurrente)); ?></span><span id="id_read_off_cant_recurrente" class="css_read_off_cant_recurrente<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cant_recurrente; ?>">
 <input class="sc-js-input scFormObjectOdd scFormObjectOddSpin scSpin_cant_recurrente_obj css_cant_recurrente_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_cant_recurrente" type=text name="cant_recurrente" value="<?php echo $this->form_encode_input($cant_recurrente) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cant_recurrente']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cant_recurrente']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cant_recurrente']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
<span class="scFormPopupBubble" style="display: inline-block"><span class="scFormPopupTrigger"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "return false;", "return false;", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span><table class="scFormPopup"><tbody><?php
if (isset($_SESSION['scriptcase']['reg_conf']['html_dir']) && $_SESSION['scriptcase']['reg_conf']['html_dir'] == " DIR='RTL'") {
?>
<tr><td class="scFormPopupTopRight scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopLeft scFormPopupCorner"></td></tr><tr><td class="scFormPopupRight"></td><td class="scFormPopupContent">Cantidad de novedades recurrentes a crear.</td><td class="scFormPopupLeft"></td></tr><tr><td class="scFormPopupBottomRight scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomLeft scFormPopupCorner"></td></tr><?php
} else {
?>
<tr><td class="scFormPopupTopLeft scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopRight scFormPopupCorner"></td></tr><tr><td class="scFormPopupLeft"></td><td class="scFormPopupContent">Cantidad de novedades recurrentes a crear.</td><td class="scFormPopupRight"></td></tr><tr><td class="scFormPopupBottomLeft scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomRight scFormPopupCorner"></td></tr><?php
}
?>
</tbody></table></span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cant_recurrente_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cant_recurrente_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['descuento']))
   {
       $this->nm_new_label['descuento'] = "Aplicar en:";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $descuento = $this->descuento;
   $sStyleHidden_descuento = '';
   if (isset($this->nmgp_cmp_hidden['descuento']) && $this->nmgp_cmp_hidden['descuento'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['descuento']);
       $sStyleHidden_descuento = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_descuento = 'display: none;';
   $sStyleReadInp_descuento = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['descuento']) && $this->nmgp_cmp_readonly['descuento'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['descuento']);
       $sStyleReadLab_descuento = '';
       $sStyleReadInp_descuento = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['descuento']) && $this->nmgp_cmp_hidden['descuento'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="descuento" value="<?php echo $this->form_encode_input($this->descuento) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_descuento_line" id="hidden_field_data_descuento" style="<?php echo $sStyleHidden_descuento; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_descuento_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_descuento_label" style=""><span id="id_label_descuento"><?php echo $this->nm_new_label['descuento']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["descuento"]) &&  $this->nmgp_cmp_readonly["descuento"] == "on") { 

$descuento_look = "";
 if ($this->descuento == "1") { $descuento_look .= "Primera Quincena" ;} 
 if ($this->descuento == "2") { $descuento_look .= "Segunda Quincena" ;} 
 if ($this->descuento == "3") { $descuento_look .= "Ambas" ;} 
 if (empty($descuento_look)) { $descuento_look = $this->descuento; }
?>
<input type="hidden" name="descuento" value="<?php echo $this->form_encode_input($descuento) . "\">" . $descuento_look . ""; ?>
<?php } else { ?>
<?php

$descuento_look = "";
 if ($this->descuento == "1") { $descuento_look .= "Primera Quincena" ;} 
 if ($this->descuento == "2") { $descuento_look .= "Segunda Quincena" ;} 
 if ($this->descuento == "3") { $descuento_look .= "Ambas" ;} 
 if (empty($descuento_look)) { $descuento_look = $this->descuento; }
?>
<span id="id_read_on_descuento" class="css_descuento_line"  style="<?php echo $sStyleReadLab_descuento; ?>"><?php echo $this->form_format_readonly("descuento", $this->form_encode_input($descuento_look)); ?></span><span id="id_read_off_descuento" class="css_read_off_descuento<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_descuento; ?>">
 <span id="idAjaxSelect_descuento" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOdd css_descuento_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_descuento" name="descuento" size="1" alt="{type: 'select', enterTab: true}">
 <option  value="1" <?php  if ($this->descuento == "1") { echo " selected" ;} ?>>Primera Quincena</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['Lookup_descuento'][] = '1'; ?>
 <option  value="2" <?php  if ($this->descuento == "2") { echo " selected" ;} ?>>Segunda Quincena</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['Lookup_descuento'][] = '2'; ?>
 <option  value="3" <?php  if ($this->descuento == "3") { echo " selected" ;} ?>>Ambas</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['Lookup_descuento'][] = '3'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_descuento_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_descuento_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_descuento_dumb = ('' == $sStyleHidden_descuento) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_descuento_dumb" style="<?php echo $sStyleHidden_descuento_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf1\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>APLICA PARA  NOVEDADES DE DIAS<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['fecha_inicio']))
    {
        $this->nm_new_label['fecha_inicio'] = "Fecha Inicio ";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fecha_inicio = $this->fecha_inicio;
   $sStyleHidden_fecha_inicio = '';
   if (isset($this->nmgp_cmp_hidden['fecha_inicio']) && $this->nmgp_cmp_hidden['fecha_inicio'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fecha_inicio']);
       $sStyleHidden_fecha_inicio = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fecha_inicio = 'display: none;';
   $sStyleReadInp_fecha_inicio = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fecha_inicio']) && $this->nmgp_cmp_readonly['fecha_inicio'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fecha_inicio']);
       $sStyleReadLab_fecha_inicio = '';
       $sStyleReadInp_fecha_inicio = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fecha_inicio']) && $this->nmgp_cmp_hidden['fecha_inicio'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fecha_inicio" value="<?php echo $this->form_encode_input($fecha_inicio) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fecha_inicio_line" id="hidden_field_data_fecha_inicio" style="<?php echo $sStyleHidden_fecha_inicio; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fecha_inicio_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fecha_inicio_label" style=""><span id="id_label_fecha_inicio"><?php echo $this->nm_new_label['fecha_inicio']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fecha_inicio"]) &&  $this->nmgp_cmp_readonly["fecha_inicio"] == "on") { 

 ?>
<input type="hidden" name="fecha_inicio" value="<?php echo $this->form_encode_input($fecha_inicio) . "\">" . $fecha_inicio . ""; ?>
<?php } else { ?>
<span id="id_read_on_fecha_inicio" class="sc-ui-readonly-fecha_inicio css_fecha_inicio_line" style="<?php echo $sStyleReadLab_fecha_inicio; ?>"><?php echo $this->form_format_readonly("fecha_inicio", $this->form_encode_input($fecha_inicio)); ?></span><span id="id_read_off_fecha_inicio" class="css_read_off_fecha_inicio<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fecha_inicio; ?>"><?php
$tmp_form_data = $this->field_config['fecha_inicio']['date_format'];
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

 <input class="sc-js-input scFormObjectOdd css_fecha_inicio_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_fecha_inicio" type=text name="fecha_inicio" value="<?php echo $this->form_encode_input($fecha_inicio) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fecha_inicio']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fecha_inicio']['date_format']; ?>', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fecha_inicio_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_inicio_text"></span></td></tr></table></td></tr></table> </TD>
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
        $this->nm_new_label['fecha_fin'] = "Fecha Fin";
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

    <TD class="scFormDataOdd css_fecha_fin_line" id="hidden_field_data_fecha_fin" style="<?php echo $sStyleHidden_fecha_fin; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fecha_fin_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fecha_fin_label" style=""><span id="id_label_fecha_fin"><?php echo $this->nm_new_label['fecha_fin']; ?></span></span><br>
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
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fecha_fin']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fecha_fin']['date_format']; ?>', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fecha_fin_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_fin_text"></span></td></tr></table></td></tr></table> </TD>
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
   <a name="bloco_2"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_2"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_2" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf2\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>VALORES NOVEDAD<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cantidad']))
    {
        $this->nm_new_label['cantidad'] = "Cantidad: Horas / Días";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cantidad = $this->cantidad;
   $sStyleHidden_cantidad = '';
   if (isset($this->nmgp_cmp_hidden['cantidad']) && $this->nmgp_cmp_hidden['cantidad'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cantidad']);
       $sStyleHidden_cantidad = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cantidad = 'display: none;';
   $sStyleReadInp_cantidad = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cantidad']) && $this->nmgp_cmp_readonly['cantidad'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cantidad']);
       $sStyleReadLab_cantidad = '';
       $sStyleReadInp_cantidad = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cantidad']) && $this->nmgp_cmp_hidden['cantidad'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cantidad" value="<?php echo $this->form_encode_input($cantidad) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cantidad_line" id="hidden_field_data_cantidad" style="<?php echo $sStyleHidden_cantidad; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cantidad_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cantidad_label" style=""><span id="id_label_cantidad"><?php echo $this->nm_new_label['cantidad']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cantidad"]) &&  $this->nmgp_cmp_readonly["cantidad"] == "on") { 

 ?>
<input type="hidden" name="cantidad" value="<?php echo $this->form_encode_input($cantidad) . "\">" . $cantidad . ""; ?>
<?php } else { ?>
<span id="id_read_on_cantidad" class="sc-ui-readonly-cantidad css_cantidad_line" style="<?php echo $sStyleReadLab_cantidad; ?>"><?php echo $this->form_format_readonly("cantidad", $this->form_encode_input($this->cantidad)); ?></span><span id="id_read_off_cantidad" class="css_read_off_cantidad<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cantidad; ?>">
 <input class="sc-js-input scFormObjectOdd css_cantidad_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_cantidad" type=text name="cantidad" value="<?php echo $this->form_encode_input($cantidad) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['cantidad']['symbol_dec']); ?>', thousandsSep: '', thousandsFormat: <?php echo $this->field_config['cantidad']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cantidad']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
<span style="display: inline-block"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "nm_mostra_mens('cantidad')", "nm_mostra_mens('cantidad')", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cantidad_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cantidad_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['vcuota']))
    {
        $this->nm_new_label['vcuota'] = "Valor novedad";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $vcuota = $this->vcuota;
   $sStyleHidden_vcuota = '';
   if (isset($this->nmgp_cmp_hidden['vcuota']) && $this->nmgp_cmp_hidden['vcuota'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['vcuota']);
       $sStyleHidden_vcuota = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_vcuota = 'display: none;';
   $sStyleReadInp_vcuota = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['vcuota']) && $this->nmgp_cmp_readonly['vcuota'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['vcuota']);
       $sStyleReadLab_vcuota = '';
       $sStyleReadInp_vcuota = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['vcuota']) && $this->nmgp_cmp_hidden['vcuota'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="vcuota" value="<?php echo $this->form_encode_input($vcuota) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_vcuota_line" id="hidden_field_data_vcuota" style="<?php echo $sStyleHidden_vcuota; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_vcuota_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_vcuota_label" style=""><span id="id_label_vcuota"><?php echo $this->nm_new_label['vcuota']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["vcuota"]) &&  $this->nmgp_cmp_readonly["vcuota"] == "on") { 

 ?>
<input type="hidden" name="vcuota" value="<?php echo $this->form_encode_input($vcuota) . "\">" . $vcuota . ""; ?>
<?php } else { ?>
<span id="id_read_on_vcuota" class="sc-ui-readonly-vcuota css_vcuota_line" style="<?php echo $sStyleReadLab_vcuota; ?>"><?php echo $this->form_format_readonly("vcuota", $this->form_encode_input($this->vcuota)); ?></span><span id="id_read_off_vcuota" class="css_read_off_vcuota<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_vcuota; ?>">
 <input class="sc-js-input scFormObjectOdd css_vcuota_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_vcuota" type=text name="vcuota" value="<?php echo $this->form_encode_input($vcuota) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['vcuota']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['vcuota']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['vcuota']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['vcuota']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_vcuota_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_vcuota_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['numcuota']))
    {
        $this->nm_new_label['numcuota'] = "Numero de cuotas";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $numcuota = $this->numcuota;
   if (!isset($this->nmgp_cmp_hidden['numcuota']))
   {
       $this->nmgp_cmp_hidden['numcuota'] = 'off';
   }
   $sStyleHidden_numcuota = '';
   if (isset($this->nmgp_cmp_hidden['numcuota']) && $this->nmgp_cmp_hidden['numcuota'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['numcuota']);
       $sStyleHidden_numcuota = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_numcuota = 'display: none;';
   $sStyleReadInp_numcuota = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['numcuota']) && $this->nmgp_cmp_readonly['numcuota'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['numcuota']);
       $sStyleReadLab_numcuota = '';
       $sStyleReadInp_numcuota = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['numcuota']) && $this->nmgp_cmp_hidden['numcuota'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="numcuota" value="<?php echo $this->form_encode_input($numcuota) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_numcuota_line" id="hidden_field_data_numcuota" style="<?php echo $sStyleHidden_numcuota; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_numcuota_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_numcuota_label" style=""><span id="id_label_numcuota"><?php echo $this->nm_new_label['numcuota']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["numcuota"]) &&  $this->nmgp_cmp_readonly["numcuota"] == "on") { 

 ?>
<input type="hidden" name="numcuota" value="<?php echo $this->form_encode_input($numcuota) . "\">" . $numcuota . ""; ?>
<?php } else { ?>
<span id="id_read_on_numcuota" class="sc-ui-readonly-numcuota css_numcuota_line" style="<?php echo $sStyleReadLab_numcuota; ?>"><?php echo $this->form_format_readonly("numcuota", $this->form_encode_input($this->numcuota)); ?></span><span id="id_read_off_numcuota" class="css_read_off_numcuota<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_numcuota; ?>">
 <input class="sc-js-input scFormObjectOdd css_numcuota_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_numcuota" type=text name="numcuota" value="<?php echo $this->form_encode_input($numcuota) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['numcuota']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['numcuota']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['numcuota']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_numcuota_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_numcuota_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['vtotal']))
    {
        $this->nm_new_label['vtotal'] = "Valor Total";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $vtotal = $this->vtotal;
   if (!isset($this->nmgp_cmp_hidden['vtotal']))
   {
       $this->nmgp_cmp_hidden['vtotal'] = 'off';
   }
   $sStyleHidden_vtotal = '';
   if (isset($this->nmgp_cmp_hidden['vtotal']) && $this->nmgp_cmp_hidden['vtotal'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['vtotal']);
       $sStyleHidden_vtotal = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_vtotal = 'display: none;';
   $sStyleReadInp_vtotal = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['vtotal']) && $this->nmgp_cmp_readonly['vtotal'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['vtotal']);
       $sStyleReadLab_vtotal = '';
       $sStyleReadInp_vtotal = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['vtotal']) && $this->nmgp_cmp_hidden['vtotal'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="vtotal" value="<?php echo $this->form_encode_input($vtotal) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_vtotal_line" id="hidden_field_data_vtotal" style="<?php echo $sStyleHidden_vtotal; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_vtotal_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_vtotal_label" style=""><span id="id_label_vtotal"><?php echo $this->nm_new_label['vtotal']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["vtotal"]) &&  $this->nmgp_cmp_readonly["vtotal"] == "on") { 

 ?>
<input type="hidden" name="vtotal" value="<?php echo $this->form_encode_input($vtotal) . "\">" . $vtotal . ""; ?>
<?php } else { ?>
<span id="id_read_on_vtotal" class="sc-ui-readonly-vtotal css_vtotal_line" style="<?php echo $sStyleReadLab_vtotal; ?>"><?php echo $this->form_format_readonly("vtotal", $this->form_encode_input($this->vtotal)); ?></span><span id="id_read_off_vtotal" class="css_read_off_vtotal<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_vtotal; ?>">
 <input class="sc-js-input scFormObjectOdd css_vtotal_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_vtotal" type=text name="vtotal" value="<?php echo $this->form_encode_input($vtotal) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['vtotal']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['vtotal']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['vtotal']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['vtotal']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_vtotal_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_vtotal_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['saldonovedad']))
    {
        $this->nm_new_label['saldonovedad'] = "Saldo novedad";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $saldonovedad = $this->saldonovedad;
   if (!isset($this->nmgp_cmp_hidden['saldonovedad']))
   {
       $this->nmgp_cmp_hidden['saldonovedad'] = 'off';
   }
   $sStyleHidden_saldonovedad = '';
   if (isset($this->nmgp_cmp_hidden['saldonovedad']) && $this->nmgp_cmp_hidden['saldonovedad'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['saldonovedad']);
       $sStyleHidden_saldonovedad = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_saldonovedad = 'display: none;';
   $sStyleReadInp_saldonovedad = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['saldonovedad']) && $this->nmgp_cmp_readonly['saldonovedad'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['saldonovedad']);
       $sStyleReadLab_saldonovedad = '';
       $sStyleReadInp_saldonovedad = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['saldonovedad']) && $this->nmgp_cmp_hidden['saldonovedad'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="saldonovedad" value="<?php echo $this->form_encode_input($saldonovedad) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_saldonovedad_line" id="hidden_field_data_saldonovedad" style="<?php echo $sStyleHidden_saldonovedad; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_saldonovedad_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_saldonovedad_label" style=""><span id="id_label_saldonovedad"><?php echo $this->nm_new_label['saldonovedad']; ?></span></span><br><input type="hidden" name="saldonovedad" value="<?php echo $this->form_encode_input($saldonovedad); ?>"><span id="id_ajax_label_saldonovedad"><?php echo nl2br($saldonovedad); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_saldonovedad_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_saldonovedad_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['novliquidada']))
    {
        $this->nm_new_label['novliquidada'] = "Nov. liquidada";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $novliquidada = $this->novliquidada;
   if (!isset($this->nmgp_cmp_hidden['novliquidada']))
   {
       $this->nmgp_cmp_hidden['novliquidada'] = 'off';
   }
   $sStyleHidden_novliquidada = '';
   if (isset($this->nmgp_cmp_hidden['novliquidada']) && $this->nmgp_cmp_hidden['novliquidada'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['novliquidada']);
       $sStyleHidden_novliquidada = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_novliquidada = 'display: none;';
   $sStyleReadInp_novliquidada = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['novliquidada']) && $this->nmgp_cmp_readonly['novliquidada'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['novliquidada']);
       $sStyleReadLab_novliquidada = '';
       $sStyleReadInp_novliquidada = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['novliquidada']) && $this->nmgp_cmp_hidden['novliquidada'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="novliquidada" value="<?php echo $this->form_encode_input($novliquidada) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_novliquidada_line" id="hidden_field_data_novliquidada" style="<?php echo $sStyleHidden_novliquidada; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_novliquidada_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_novliquidada_label" style=""><span id="id_label_novliquidada"><?php echo $this->nm_new_label['novliquidada']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["novliquidada"]) &&  $this->nmgp_cmp_readonly["novliquidada"] == "on") { 

 if ("1" == $this->novliquidada) { $novliquidada_look = "SI";} 
 if ("0" == $this->novliquidada) { $novliquidada_look = "NO";} 
?>
<input type="hidden" name="novliquidada" value="<?php echo $this->form_encode_input($novliquidada) . "\">" . $novliquidada_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->novliquidada) { $novliquidada_look = "SI";} 
 if ("0" == $this->novliquidada) { $novliquidada_look = "NO";} 
?>
<span id="id_read_on_novliquidada"  class="css_novliquidada_line" style="<?php echo $sStyleReadLab_novliquidada; ?>"><?php echo $this->form_format_readonly("novliquidada", $this->form_encode_input($novliquidada_look)); ?></span><span id="id_read_off_novliquidada" class="css_read_off_novliquidada css_novliquidada_line" style="<?php echo $sStyleReadInp_novliquidada; ?>"><div id="idAjaxRadio_novliquidada" style="display: inline-block"  class="css_novliquidada_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_novliquidada_line"><?php $tempOptionId = "id-opt-novliquidada" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-novliquidada sc-ui-radio-novliquidada sc-js-input" type=radio name="novliquidada" value="1"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['Lookup_novliquidada'][] = '1'; ?>
<?php  if ("1" == $this->novliquidada)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">SI</label></TD>
  <TD class="scFormDataFontOdd css_novliquidada_line"><?php $tempOptionId = "id-opt-novliquidada" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-novliquidada sc-ui-radio-novliquidada sc-js-input" type=radio name="novliquidada" value="0"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['Lookup_novliquidada'][] = '0'; ?>
<?php  if ("0" == $this->novliquidada)  { echo " checked" ;} ?><?php  if (empty($this->novliquidada)) { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">NO</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_novliquidada_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_novliquidada_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['diasdinerovaca']))
    {
        $this->nm_new_label['diasdinerovaca'] = "Diasdinerovaca";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $diasdinerovaca = $this->diasdinerovaca;
   if (!isset($this->nmgp_cmp_hidden['diasdinerovaca']))
   {
       $this->nmgp_cmp_hidden['diasdinerovaca'] = 'off';
   }
   $sStyleHidden_diasdinerovaca = '';
   if (isset($this->nmgp_cmp_hidden['diasdinerovaca']) && $this->nmgp_cmp_hidden['diasdinerovaca'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['diasdinerovaca']);
       $sStyleHidden_diasdinerovaca = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_diasdinerovaca = 'display: none;';
   $sStyleReadInp_diasdinerovaca = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['diasdinerovaca']) && $this->nmgp_cmp_readonly['diasdinerovaca'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['diasdinerovaca']);
       $sStyleReadLab_diasdinerovaca = '';
       $sStyleReadInp_diasdinerovaca = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['diasdinerovaca']) && $this->nmgp_cmp_hidden['diasdinerovaca'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="diasdinerovaca" value="<?php echo $this->form_encode_input($diasdinerovaca) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_diasdinerovaca_line" id="hidden_field_data_diasdinerovaca" style="<?php echo $sStyleHidden_diasdinerovaca; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_diasdinerovaca_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_diasdinerovaca_label" style=""><span id="id_label_diasdinerovaca"><?php echo $this->nm_new_label['diasdinerovaca']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["diasdinerovaca"]) &&  $this->nmgp_cmp_readonly["diasdinerovaca"] == "on") { 

 ?>
<input type="hidden" name="diasdinerovaca" value="<?php echo $this->form_encode_input($diasdinerovaca) . "\">" . $diasdinerovaca . ""; ?>
<?php } else { ?>
<span id="id_read_on_diasdinerovaca" class="sc-ui-readonly-diasdinerovaca css_diasdinerovaca_line" style="<?php echo $sStyleReadLab_diasdinerovaca; ?>"><?php echo $this->form_format_readonly("diasdinerovaca", $this->form_encode_input($this->diasdinerovaca)); ?></span><span id="id_read_off_diasdinerovaca" class="css_read_off_diasdinerovaca<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_diasdinerovaca; ?>">
 <input class="sc-js-input scFormObjectOdd css_diasdinerovaca_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_diasdinerovaca" type=text name="diasdinerovaca" value="<?php echo $this->form_encode_input($diasdinerovaca) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=2"; } ?> alt="{datatype: 'integer', maxLength: 2, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['diasdinerovaca']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['diasdinerovaca']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['diasdinerovaca']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_diasdinerovaca_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_diasdinerovaca_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['creada_por']))
    {
        $this->nm_new_label['creada_por'] = "Creada Por";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $creada_por = $this->creada_por;
   if (!isset($this->nmgp_cmp_hidden['creada_por']))
   {
       $this->nmgp_cmp_hidden['creada_por'] = 'off';
   }
   $sStyleHidden_creada_por = '';
   if (isset($this->nmgp_cmp_hidden['creada_por']) && $this->nmgp_cmp_hidden['creada_por'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['creada_por']);
       $sStyleHidden_creada_por = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_creada_por = 'display: none;';
   $sStyleReadInp_creada_por = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['creada_por']) && $this->nmgp_cmp_readonly['creada_por'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['creada_por']);
       $sStyleReadLab_creada_por = '';
       $sStyleReadInp_creada_por = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['creada_por']) && $this->nmgp_cmp_hidden['creada_por'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="creada_por" value="<?php echo $this->form_encode_input($creada_por) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_creada_por_line" id="hidden_field_data_creada_por" style="<?php echo $sStyleHidden_creada_por; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_creada_por_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_creada_por_label" style=""><span id="id_label_creada_por"><?php echo $this->nm_new_label['creada_por']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["creada_por"]) &&  $this->nmgp_cmp_readonly["creada_por"] == "on") { 

 ?>
<input type="hidden" name="creada_por" value="<?php echo $this->form_encode_input($creada_por) . "\">" . $creada_por . ""; ?>
<?php } else { ?>
<span id="id_read_on_creada_por" class="sc-ui-readonly-creada_por css_creada_por_line" style="<?php echo $sStyleReadLab_creada_por; ?>"><?php echo $this->form_format_readonly("creada_por", $this->form_encode_input($this->creada_por)); ?></span><span id="id_read_off_creada_por" class="css_read_off_creada_por<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_creada_por; ?>">
 <input class="sc-js-input scFormObjectOdd css_creada_por_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_creada_por" type=text name="creada_por" value="<?php echo $this->form_encode_input($creada_por) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=50 alt="{datatype: 'text', maxLength: 50, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_creada_por_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_creada_por_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['factor_in']))
    {
        $this->nm_new_label['factor_in'] = "Factor In";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $factor_in = $this->factor_in;
   if (!isset($this->nmgp_cmp_hidden['factor_in']))
   {
       $this->nmgp_cmp_hidden['factor_in'] = 'off';
   }
   $sStyleHidden_factor_in = '';
   if (isset($this->nmgp_cmp_hidden['factor_in']) && $this->nmgp_cmp_hidden['factor_in'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['factor_in']);
       $sStyleHidden_factor_in = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_factor_in = 'display: none;';
   $sStyleReadInp_factor_in = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['factor_in']) && $this->nmgp_cmp_readonly['factor_in'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['factor_in']);
       $sStyleReadLab_factor_in = '';
       $sStyleReadInp_factor_in = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['factor_in']) && $this->nmgp_cmp_hidden['factor_in'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="factor_in" value="<?php echo $this->form_encode_input($factor_in) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_factor_in_line" id="hidden_field_data_factor_in" style="<?php echo $sStyleHidden_factor_in; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_factor_in_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_factor_in_label" style=""><span id="id_label_factor_in"><?php echo $this->nm_new_label['factor_in']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["factor_in"]) &&  $this->nmgp_cmp_readonly["factor_in"] == "on") { 

 ?>
<input type="hidden" name="factor_in" value="<?php echo $this->form_encode_input($factor_in) . "\">" . $factor_in . ""; ?>
<?php } else { ?>
<span id="id_read_on_factor_in" class="sc-ui-readonly-factor_in css_factor_in_line" style="<?php echo $sStyleReadLab_factor_in; ?>"><?php echo $this->form_format_readonly("factor_in", $this->form_encode_input($this->factor_in)); ?></span><span id="id_read_off_factor_in" class="css_read_off_factor_in<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_factor_in; ?>">
 <input class="sc-js-input scFormObjectOdd css_factor_in_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_factor_in" type=text name="factor_in" value="<?php echo $this->form_encode_input($factor_in) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['factor_in']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['factor_in']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['factor_in']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['factor_in']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_factor_in_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_factor_in_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['id_hija']))
    {
        $this->nm_new_label['id_hija'] = "Id Hija";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $id_hija = $this->id_hija;
   if (!isset($this->nmgp_cmp_hidden['id_hija']))
   {
       $this->nmgp_cmp_hidden['id_hija'] = 'off';
   }
   $sStyleHidden_id_hija = '';
   if (isset($this->nmgp_cmp_hidden['id_hija']) && $this->nmgp_cmp_hidden['id_hija'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['id_hija']);
       $sStyleHidden_id_hija = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_id_hija = 'display: none;';
   $sStyleReadInp_id_hija = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['id_hija']) && $this->nmgp_cmp_readonly['id_hija'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['id_hija']);
       $sStyleReadLab_id_hija = '';
       $sStyleReadInp_id_hija = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['id_hija']) && $this->nmgp_cmp_hidden['id_hija'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="id_hija" value="<?php echo $this->form_encode_input($id_hija) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_id_hija_line" id="hidden_field_data_id_hija" style="<?php echo $sStyleHidden_id_hija; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_id_hija_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_id_hija_label" style=""><span id="id_label_id_hija"><?php echo $this->nm_new_label['id_hija']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["id_hija"]) &&  $this->nmgp_cmp_readonly["id_hija"] == "on") { 

 ?>
<input type="hidden" name="id_hija" value="<?php echo $this->form_encode_input($id_hija) . "\">" . $id_hija . ""; ?>
<?php } else { ?>
<span id="id_read_on_id_hija" class="sc-ui-readonly-id_hija css_id_hija_line" style="<?php echo $sStyleReadLab_id_hija; ?>"><?php echo $this->form_format_readonly("id_hija", $this->form_encode_input($this->id_hija)); ?></span><span id="id_read_off_id_hija" class="css_read_off_id_hija<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_id_hija; ?>">
 <input class="sc-js-input scFormObjectOdd css_id_hija_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_id_hija" type=text name="id_hija" value="<?php echo $this->form_encode_input($id_hija) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['id_hija']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['id_hija']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['id_hija']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_id_hija_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_id_hija_text"></span></td></tr></table></td></tr></table> </TD>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['run_iframe'] != "R")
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
?> 
     </td> 
     <td nowrap align="center" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['first'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "binicio", "scBtnFn_sys_format_ini()", "scBtnFn_sys_format_ini()", "sc_b_ini_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Shift + &#8592;)", "sc-unique-btn-25", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['back'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bretorna", "scBtnFn_sys_format_ret()", "scBtnFn_sys_format_ret()", "sc_b_ret_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + &#8592;)", "sc-unique-btn-26", "", "");?>
 
<?php
        $NM_btn = true;
    }
if ($opcao_botoes != "novo" && $this->nmgp_botoes['navpage'] == "on")
{
?> 
     <span nowrap id="sc_b_navpage_b" class="scFormToolbarPadding"></span> 
<?php 
}
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['forward'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bavanca", "scBtnFn_sys_format_ava()", "scBtnFn_sys_format_ava()", "sc_b_avc_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + &#8594;)", "sc-unique-btn-27", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['last'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bfinal", "scBtnFn_sys_format_fim()", "scBtnFn_sys_format_fim()", "sc_b_fim_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Shift + &#8594;)", "sc-unique-btn-28", "", "");?>
 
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['run_iframe'] != "R")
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
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['run_iframe'] != "F") { if ('parcial' == $this->form_paginacao) {?><script>summary_atualiza(<?php echo ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['reg_start'] + 1). ", " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['reg_qtd'] . ", " . ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['total'] + 1)?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['run_iframe'] != "F") { if ('total' == $this->form_paginacao) {?><script>summary_atualiza(1, <?php echo $this->sc_max_reg . ", " . $this->sc_max_reg?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['run_iframe'] != "F") { ?><script>navpage_atualiza('<?php echo $this->SC_nav_page ?>');</script><?php } ?>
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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("form_rh_novedadnom_mob");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("form_rh_novedadnom_mob");
 parent.scAjaxDetailHeight("form_rh_novedadnom_mob", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("form_rh_novedadnom_mob", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("form_rh_novedadnom_mob", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['sc_modal'])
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
	function scBtnFn_sys_format_exc() {
		if ($("#sc_b_del_t.sc-unique-btn-1").length && $("#sc_b_del_t.sc-unique-btn-1").is(":visible")) {
			nm_atualiza ('excluir');
			 return;
		}
		if ($("#sc_b_del_t.sc-unique-btn-15").length && $("#sc_b_del_t.sc-unique-btn-15").is(":visible")) {
			nm_atualiza ('excluir');
			 return;
		}
	}
	function scBtnFn_sys_format_inc() {
		if ($("#sc_b_new_t.sc-unique-btn-2").length && $("#sc_b_new_t.sc-unique-btn-2").is(":visible")) {
			nm_move ('novo');
			 return;
		}
		if ($("#sc_b_ins_t.sc-unique-btn-3").length && $("#sc_b_ins_t.sc-unique-btn-3").is(":visible")) {
			nm_atualiza ('incluir');
			 return;
		}
		if ($("#sc_b_new_t.sc-unique-btn-16").length && $("#sc_b_new_t.sc-unique-btn-16").is(":visible")) {
			nm_move ('novo');
			 return;
		}
		if ($("#sc_b_ins_t.sc-unique-btn-17").length && $("#sc_b_ins_t.sc-unique-btn-17").is(":visible")) {
			nm_atualiza ('incluir');
			 return;
		}
	}
	function scBtnFn_sys_format_cnl() {
		if ($("#sc_b_sai_t.sc-unique-btn-4").length && $("#sc_b_sai_t.sc-unique-btn-4").is(":visible")) {
			<?php echo $this->NM_cancel_insert_new ?> document.F5.submit();
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-18").length && $("#sc_b_sai_t.sc-unique-btn-18").is(":visible")) {
			<?php echo $this->NM_cancel_insert_new ?> document.F5.submit();
			 return;
		}
	}
	function scBtnFn_sys_format_alt() {
		if ($("#sc_b_upd_t.sc-unique-btn-5").length && $("#sc_b_upd_t.sc-unique-btn-5").is(":visible")) {
			nm_atualiza ('alterar');
			 return;
		}
		if ($("#sc_b_upd_t.sc-unique-btn-19").length && $("#sc_b_upd_t.sc-unique-btn-19").is(":visible")) {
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
		if ($("#sc_b_sai_t.sc-unique-btn-20").length && $("#sc_b_sai_t.sc-unique-btn-20").is(":visible")) {
			scFormClose_F5('<?php echo $nm_url_saida; ?>');
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-21").length && $("#sc_b_sai_t.sc-unique-btn-21").is(":visible")) {
			scFormClose_F5('<?php echo $nm_url_saida; ?>');
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-22").length && $("#sc_b_sai_t.sc-unique-btn-22").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-23").length && $("#sc_b_sai_t.sc-unique-btn-23").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-24").length && $("#sc_b_sai_t.sc-unique-btn-24").is(":visible")) {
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
		if ($("#sc_b_ini_b.sc-unique-btn-25").length && $("#sc_b_ini_b.sc-unique-btn-25").is(":visible")) {
			nm_move ('inicio');
			 return;
		}
	}
	function scBtnFn_sys_format_ret() {
		if ($("#sc_b_ret_b.sc-unique-btn-12").length && $("#sc_b_ret_b.sc-unique-btn-12").is(":visible")) {
			nm_move ('retorna');
			 return;
		}
		if ($("#sc_b_ret_b.sc-unique-btn-26").length && $("#sc_b_ret_b.sc-unique-btn-26").is(":visible")) {
			nm_move ('retorna');
			 return;
		}
	}
	function scBtnFn_sys_format_ava() {
		if ($("#sc_b_avc_b.sc-unique-btn-13").length && $("#sc_b_avc_b.sc-unique-btn-13").is(":visible")) {
			nm_move ('avanca');
			 return;
		}
		if ($("#sc_b_avc_b.sc-unique-btn-27").length && $("#sc_b_avc_b.sc-unique-btn-27").is(":visible")) {
			nm_move ('avanca');
			 return;
		}
	}
	function scBtnFn_sys_format_fim() {
		if ($("#sc_b_fim_b.sc-unique-btn-14").length && $("#sc_b_fim_b.sc-unique-btn-14").is(":visible")) {
			nm_move ('final');
			 return;
		}
		if ($("#sc_b_fim_b.sc-unique-btn-28").length && $("#sc_b_fim_b.sc-unique-btn-28").is(":visible")) {
			nm_move ('final');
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
$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedadnom_mob']['buttonStatus'] = $this->nmgp_botoes;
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
