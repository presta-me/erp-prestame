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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>gs_form_consulta_optometria/gs_form_consulta_optometria_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("gs_form_consulta_optometria_mob_sajax_js.php");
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
  }
  
 } // REFRESH_DETALLE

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
     if (F_name == "av_20_1")
     {
        $('input[name="av_20_1"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="av_20_1"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="av_20_1"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "av_20_2")
     {
        $('input[name="av_20_2"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="av_20_2"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="av_20_2"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "av_20_3")
     {
        $('input[name="av_20_3"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="av_20_3"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="av_20_3"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "av_20_4")
     {
        $('input[name="av_20_4"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="av_20_4"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="av_20_4"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "av_20_5")
     {
        $('input[name="av_20_5"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="av_20_5"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="av_20_5"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "av_20_6")
     {
        $('input[name="av_20_6"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="av_20_6"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="av_20_6"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "av_20_7")
     {
        $('input[name="av_20_7"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="av_20_7"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="av_20_7"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "av_20_8")
     {
        $('input[name="av_20_8"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="av_20_8"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="av_20_8"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "av_20_9")
     {
        $('input[name="av_20_9"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="av_20_9"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="av_20_9"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "av_20_10")
     {
        $('input[name="av_20_10"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="av_20_10"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="av_20_10"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "av_20_11")
     {
        $('input[name="av_20_11"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="av_20_11"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="av_20_11"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "av_20_12")
     {
        $('input[name="av_20_12"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="av_20_12"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="av_20_12"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "av_20_13")
     {
        $('input[name="av_20_13"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="av_20_13"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="av_20_13"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "av_20_14")
     {
        $('input[name="av_20_14"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="av_20_14"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="av_20_14"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "av_20_15")
     {
        $('input[name="av_20_15"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="av_20_15"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="av_20_15"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "av_20_16")
     {
        $('input[name="av_20_16"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="av_20_16"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="av_20_16"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "av_20_17")
     {
        $('input[name="av_20_17"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="av_20_17"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="av_20_17"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "av_20_18")
     {
        $('input[name="av_20_18"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="av_20_18"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="av_20_18"]').removeClass("scFormInputDisabled");
        }
     }
  }
 } // nm_field_disabled
<?php

include_once('gs_form_consulta_optometria_mob_jquery.php');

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


  $(".sc-ui-autocomp-enf_cie10", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "enf_cie10" != sId ? sId.substr(9) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_gs_form_consulta_optometria_mob_event_enf_cie10_onchange) { do_ajax_gs_form_consulta_optometria_mob_event_enf_cie10_onchange(sRow); }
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
     url: "gs_form_consulta_optometria_mob.php",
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
     do_ajax_gs_form_consulta_optometria_mob_event_enf_cie10_onchange(sRow);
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
    do_ajax_gs_form_consulta_optometria_mob_event_enf_cie10_onchange(sRow);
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
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['recarga'];
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
    $remove_border = '';
    $vertical_center = '';
?>
<body class="scFormPage" style="<?php echo $remove_margin . $str_iframe_body . $vertical_center; ?>">
<?php

if (isset($_SESSION['scriptcase']['gs_form_consulta_optometria']['error_buffer']) && '' != $_SESSION['scriptcase']['gs_form_consulta_optometria']['error_buffer'])
{
    echo $_SESSION['scriptcase']['gs_form_consulta_optometria']['error_buffer'];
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
 include_once("gs_form_consulta_optometria_mob_js0.php");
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
               action="gs_form_consulta_optometria_mob.php" 
               target="_self">
<input type="hidden" name="nmgp_url_saida" value="">
<?php
if ('novo' == $this->nmgp_opcao || 'incluir' == $this->nmgp_opcao)
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['insert_validation'] = md5(time() . rand(1, 99999));
?>
<input type="hidden" name="nmgp_ins_valid" value="<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['insert_validation']; ?>">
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
<input type="hidden" name="id_consulta_oft" value="<?php  echo $this->form_encode_input($this->id_consulta_oft) ?>">
<input type="hidden" name="_sc_force_mobile" id="sc-id-mobile-control" value="" />
<?php
$_SESSION['scriptcase']['error_span_title']['gs_form_consulta_optometria_mob'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['gs_form_consulta_optometria_mob'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['run_iframe'] != "R")
{
    $NM_btn = false;
      if ($this->nmgp_botoes['qsearch'] == "on" && $opcao_botoes != "novo")
      {
          $OPC_cmp = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['fast_search'][0] : "";
          $OPC_arg = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['fast_search'][1] : "";
          $OPC_dat = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['fast_search'][2] : "";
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
    if (($opcao_botoes == "novo") && (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && ($nm_apl_dependente != 1 || $this->nm_Start_new) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['run_iframe'] != "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = (($this->nm_flag_saida_novo == "S" || ($this->nm_Start_new && !$this->aba_iframe)) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-14", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['run_iframe'] == "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = ($this->nm_flag_saida_novo == "S" && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-15", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-16", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-17", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['empty_filter'] = true;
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
    if (!isset($this->nm_new_label['rx_en_uso']))
    {
        $this->nm_new_label['rx_en_uso'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $rx_en_uso = $this->rx_en_uso;
   $sStyleHidden_rx_en_uso = '';
   if (isset($this->nmgp_cmp_hidden['rx_en_uso']) && $this->nmgp_cmp_hidden['rx_en_uso'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['rx_en_uso']);
       $sStyleHidden_rx_en_uso = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_rx_en_uso = 'display: none;';
   $sStyleReadInp_rx_en_uso = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['rx_en_uso']) && $this->nmgp_cmp_readonly['rx_en_uso'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['rx_en_uso']);
       $sStyleReadLab_rx_en_uso = '';
       $sStyleReadInp_rx_en_uso = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['rx_en_uso']) && $this->nmgp_cmp_hidden['rx_en_uso'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="rx_en_uso" value="<?php echo $this->form_encode_input($rx_en_uso) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_rx_en_uso_line" id="hidden_field_data_rx_en_uso" style="<?php echo $sStyleHidden_rx_en_uso; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_rx_en_uso_line" style="vertical-align: top;padding: 0px"><span id="id_read_on_rx_en_uso css_rx_en_uso_line" style="<?php echo $sStyleReadLab_rx_en_uso; ?>"><?php echo $fieldContent; ?></span><span id="id_read_off_rx_en_uso" class="css_read_off_rx_en_uso" style="<?php echo $sStyleReadInp_rx_en_uso; ?>"><span id="id_ajax_label_rx_en_uso"><?php echo $rx_en_uso?></span>
</span><input type="hidden" name="rx_en_uso" value="<?php echo $this->form_encode_input($rx_en_uso); ?>">
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_rx_en_uso_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_rx_en_uso_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_rx_en_uso_dumb = ('' == $sStyleHidden_rx_en_uso) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_rx_en_uso_dumb" style="<?php echo $sStyleHidden_rx_en_uso_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont">OJO DERECHO  VL</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['rx_uso_od_esf']))
    {
        $this->nm_new_label['rx_uso_od_esf'] = "ESF";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $rx_uso_od_esf = $this->rx_uso_od_esf;
   $sStyleHidden_rx_uso_od_esf = '';
   if (isset($this->nmgp_cmp_hidden['rx_uso_od_esf']) && $this->nmgp_cmp_hidden['rx_uso_od_esf'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['rx_uso_od_esf']);
       $sStyleHidden_rx_uso_od_esf = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_rx_uso_od_esf = 'display: none;';
   $sStyleReadInp_rx_uso_od_esf = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['rx_uso_od_esf']) && $this->nmgp_cmp_readonly['rx_uso_od_esf'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['rx_uso_od_esf']);
       $sStyleReadLab_rx_uso_od_esf = '';
       $sStyleReadInp_rx_uso_od_esf = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['rx_uso_od_esf']) && $this->nmgp_cmp_hidden['rx_uso_od_esf'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="rx_uso_od_esf" value="<?php echo $this->form_encode_input($rx_uso_od_esf) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_rx_uso_od_esf_line" id="hidden_field_data_rx_uso_od_esf" style="<?php echo $sStyleHidden_rx_uso_od_esf; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_rx_uso_od_esf_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_rx_uso_od_esf_label" style=""><span id="id_label_rx_uso_od_esf"><?php echo $this->nm_new_label['rx_uso_od_esf']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["rx_uso_od_esf"]) &&  $this->nmgp_cmp_readonly["rx_uso_od_esf"] == "on") { 

 ?>
<input type="hidden" name="rx_uso_od_esf" value="<?php echo $this->form_encode_input($rx_uso_od_esf) . "\">" . $rx_uso_od_esf . ""; ?>
<?php } else { ?>
<span id="id_read_on_rx_uso_od_esf" class="sc-ui-readonly-rx_uso_od_esf css_rx_uso_od_esf_line" style="<?php echo $sStyleReadLab_rx_uso_od_esf; ?>"><?php echo $this->form_format_readonly("rx_uso_od_esf", $this->form_encode_input($this->rx_uso_od_esf)); ?></span><span id="id_read_off_rx_uso_od_esf" class="css_read_off_rx_uso_od_esf<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_rx_uso_od_esf; ?>">
 <input class="sc-js-input scFormObjectOdd css_rx_uso_od_esf_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_rx_uso_od_esf" type=text name="rx_uso_od_esf" value="<?php echo $this->form_encode_input($rx_uso_od_esf) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=5"; } ?> alt="{datatype: 'decimal', maxLength: 5, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['rx_uso_od_esf']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['rx_uso_od_esf']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['rx_uso_od_esf']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: true, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['rx_uso_od_esf']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_rx_uso_od_esf_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_rx_uso_od_esf_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['rx_uso_od_cil']))
    {
        $this->nm_new_label['rx_uso_od_cil'] = "CIL";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $rx_uso_od_cil = $this->rx_uso_od_cil;
   $sStyleHidden_rx_uso_od_cil = '';
   if (isset($this->nmgp_cmp_hidden['rx_uso_od_cil']) && $this->nmgp_cmp_hidden['rx_uso_od_cil'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['rx_uso_od_cil']);
       $sStyleHidden_rx_uso_od_cil = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_rx_uso_od_cil = 'display: none;';
   $sStyleReadInp_rx_uso_od_cil = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['rx_uso_od_cil']) && $this->nmgp_cmp_readonly['rx_uso_od_cil'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['rx_uso_od_cil']);
       $sStyleReadLab_rx_uso_od_cil = '';
       $sStyleReadInp_rx_uso_od_cil = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['rx_uso_od_cil']) && $this->nmgp_cmp_hidden['rx_uso_od_cil'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="rx_uso_od_cil" value="<?php echo $this->form_encode_input($rx_uso_od_cil) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_rx_uso_od_cil_line" id="hidden_field_data_rx_uso_od_cil" style="<?php echo $sStyleHidden_rx_uso_od_cil; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_rx_uso_od_cil_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_rx_uso_od_cil_label" style=""><span id="id_label_rx_uso_od_cil"><?php echo $this->nm_new_label['rx_uso_od_cil']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["rx_uso_od_cil"]) &&  $this->nmgp_cmp_readonly["rx_uso_od_cil"] == "on") { 

 ?>
<input type="hidden" name="rx_uso_od_cil" value="<?php echo $this->form_encode_input($rx_uso_od_cil) . "\">" . $rx_uso_od_cil . ""; ?>
<?php } else { ?>
<span id="id_read_on_rx_uso_od_cil" class="sc-ui-readonly-rx_uso_od_cil css_rx_uso_od_cil_line" style="<?php echo $sStyleReadLab_rx_uso_od_cil; ?>"><?php echo $this->form_format_readonly("rx_uso_od_cil", $this->form_encode_input($this->rx_uso_od_cil)); ?></span><span id="id_read_off_rx_uso_od_cil" class="css_read_off_rx_uso_od_cil<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_rx_uso_od_cil; ?>">
 <input class="sc-js-input scFormObjectOdd css_rx_uso_od_cil_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_rx_uso_od_cil" type=text name="rx_uso_od_cil" value="<?php echo $this->form_encode_input($rx_uso_od_cil) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=5"; } ?> alt="{datatype: 'decimal', maxLength: 5, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['rx_uso_od_cil']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['rx_uso_od_cil']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['rx_uso_od_cil']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: true, onlyNegative: true, negativePos: <?php echo (4 == $this->field_config['rx_uso_od_cil']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_rx_uso_od_cil_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_rx_uso_od_cil_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['rx_uso_od_eje']))
    {
        $this->nm_new_label['rx_uso_od_eje'] = "EJE";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $rx_uso_od_eje = $this->rx_uso_od_eje;
   $sStyleHidden_rx_uso_od_eje = '';
   if (isset($this->nmgp_cmp_hidden['rx_uso_od_eje']) && $this->nmgp_cmp_hidden['rx_uso_od_eje'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['rx_uso_od_eje']);
       $sStyleHidden_rx_uso_od_eje = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_rx_uso_od_eje = 'display: none;';
   $sStyleReadInp_rx_uso_od_eje = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['rx_uso_od_eje']) && $this->nmgp_cmp_readonly['rx_uso_od_eje'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['rx_uso_od_eje']);
       $sStyleReadLab_rx_uso_od_eje = '';
       $sStyleReadInp_rx_uso_od_eje = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['rx_uso_od_eje']) && $this->nmgp_cmp_hidden['rx_uso_od_eje'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="rx_uso_od_eje" value="<?php echo $this->form_encode_input($rx_uso_od_eje) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_rx_uso_od_eje_line" id="hidden_field_data_rx_uso_od_eje" style="<?php echo $sStyleHidden_rx_uso_od_eje; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_rx_uso_od_eje_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_rx_uso_od_eje_label" style=""><span id="id_label_rx_uso_od_eje"><?php echo $this->nm_new_label['rx_uso_od_eje']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["rx_uso_od_eje"]) &&  $this->nmgp_cmp_readonly["rx_uso_od_eje"] == "on") { 

 ?>
<input type="hidden" name="rx_uso_od_eje" value="<?php echo $this->form_encode_input($rx_uso_od_eje) . "\">" . $rx_uso_od_eje . ""; ?>
<?php } else { ?>
<span id="id_read_on_rx_uso_od_eje" class="sc-ui-readonly-rx_uso_od_eje css_rx_uso_od_eje_line" style="<?php echo $sStyleReadLab_rx_uso_od_eje; ?>"><?php echo $this->form_format_readonly("rx_uso_od_eje", $this->form_encode_input($this->rx_uso_od_eje)); ?></span><span id="id_read_off_rx_uso_od_eje" class="css_read_off_rx_uso_od_eje<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_rx_uso_od_eje; ?>">
 <input class="sc-js-input scFormObjectOdd css_rx_uso_od_eje_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_rx_uso_od_eje" type=text name="rx_uso_od_eje" value="<?php echo $this->form_encode_input($rx_uso_od_eje) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=5"; } ?> alt="{datatype: 'decimal', maxLength: 5, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['rx_uso_od_eje']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['rx_uso_od_eje']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['rx_uso_od_eje']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['rx_uso_od_eje']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_rx_uso_od_eje_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_rx_uso_od_eje_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['av_20_1']))
    {
        $this->nm_new_label['av_20_1'] = "AV";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $av_20_1 = $this->av_20_1;
   $sStyleHidden_av_20_1 = '';
   if (isset($this->nmgp_cmp_hidden['av_20_1']) && $this->nmgp_cmp_hidden['av_20_1'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['av_20_1']);
       $sStyleHidden_av_20_1 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_av_20_1 = 'display: none;';
   $sStyleReadInp_av_20_1 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['av_20_1']) && $this->nmgp_cmp_readonly['av_20_1'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['av_20_1']);
       $sStyleReadLab_av_20_1 = '';
       $sStyleReadInp_av_20_1 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['av_20_1']) && $this->nmgp_cmp_hidden['av_20_1'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="av_20_1" value="<?php echo $this->form_encode_input($av_20_1) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_av_20_1_line" id="hidden_field_data_av_20_1" style="<?php echo $sStyleHidden_av_20_1; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_av_20_1_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_av_20_1_label" style=""><span id="id_label_av_20_1"><?php echo $this->nm_new_label['av_20_1']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["av_20_1"]) &&  $this->nmgp_cmp_readonly["av_20_1"] == "on") { 

 ?>
<input type="hidden" name="av_20_1" value="<?php echo $this->form_encode_input($av_20_1) . "\">" . $av_20_1 . ""; ?>
<?php } else { ?>
<span id="id_read_on_av_20_1" class="sc-ui-readonly-av_20_1 css_av_20_1_line" style="<?php echo $sStyleReadLab_av_20_1; ?>"><?php echo $this->form_format_readonly("av_20_1", $this->form_encode_input($this->av_20_1)); ?></span><span id="id_read_off_av_20_1" class="css_read_off_av_20_1<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_av_20_1; ?>">
 <input class="sc-js-input scFormObjectOdd css_av_20_1_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_av_20_1" type=text name="av_20_1" value="<?php echo $this->form_encode_input($av_20_1) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=3"; } ?> maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_av_20_1_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_av_20_1_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['rx_uso_od_av']))
    {
        $this->nm_new_label['rx_uso_od_av'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $rx_uso_od_av = $this->rx_uso_od_av;
   $sStyleHidden_rx_uso_od_av = '';
   if (isset($this->nmgp_cmp_hidden['rx_uso_od_av']) && $this->nmgp_cmp_hidden['rx_uso_od_av'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['rx_uso_od_av']);
       $sStyleHidden_rx_uso_od_av = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_rx_uso_od_av = 'display: none;';
   $sStyleReadInp_rx_uso_od_av = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['rx_uso_od_av']) && $this->nmgp_cmp_readonly['rx_uso_od_av'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['rx_uso_od_av']);
       $sStyleReadLab_rx_uso_od_av = '';
       $sStyleReadInp_rx_uso_od_av = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['rx_uso_od_av']) && $this->nmgp_cmp_hidden['rx_uso_od_av'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="rx_uso_od_av" value="<?php echo $this->form_encode_input($rx_uso_od_av) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_rx_uso_od_av_line" id="hidden_field_data_rx_uso_od_av" style="<?php echo $sStyleHidden_rx_uso_od_av; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_rx_uso_od_av_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_rx_uso_od_av_label" style=""><span id="id_label_rx_uso_od_av"><?php echo $this->nm_new_label['rx_uso_od_av']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["rx_uso_od_av"]) &&  $this->nmgp_cmp_readonly["rx_uso_od_av"] == "on") { 

 ?>
<input type="hidden" name="rx_uso_od_av" value="<?php echo $this->form_encode_input($rx_uso_od_av) . "\">" . $rx_uso_od_av . ""; ?>
<?php } else { ?>
<span id="id_read_on_rx_uso_od_av" class="sc-ui-readonly-rx_uso_od_av css_rx_uso_od_av_line" style="<?php echo $sStyleReadLab_rx_uso_od_av; ?>"><?php echo $this->form_format_readonly("rx_uso_od_av", $this->form_encode_input($this->rx_uso_od_av)); ?></span><span id="id_read_off_rx_uso_od_av" class="css_read_off_rx_uso_od_av<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_rx_uso_od_av; ?>">
 <input class="sc-js-input scFormObjectOdd css_rx_uso_od_av_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_rx_uso_od_av" type=text name="rx_uso_od_av" value="<?php echo $this->form_encode_input($rx_uso_od_av) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=2"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['rx_uso_od_av']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['rx_uso_od_av']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['rx_uso_od_av']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_rx_uso_od_av_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_rx_uso_od_av_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_rx_uso_od_av_dumb = ('' == $sStyleHidden_rx_uso_od_av) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_rx_uso_od_av_dumb" style="<?php echo $sStyleHidden_rx_uso_od_av_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont">OJO DERECHO VP</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['rx_uso_od_add']))
    {
        $this->nm_new_label['rx_uso_od_add'] = "ADD";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $rx_uso_od_add = $this->rx_uso_od_add;
   $sStyleHidden_rx_uso_od_add = '';
   if (isset($this->nmgp_cmp_hidden['rx_uso_od_add']) && $this->nmgp_cmp_hidden['rx_uso_od_add'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['rx_uso_od_add']);
       $sStyleHidden_rx_uso_od_add = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_rx_uso_od_add = 'display: none;';
   $sStyleReadInp_rx_uso_od_add = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['rx_uso_od_add']) && $this->nmgp_cmp_readonly['rx_uso_od_add'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['rx_uso_od_add']);
       $sStyleReadLab_rx_uso_od_add = '';
       $sStyleReadInp_rx_uso_od_add = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['rx_uso_od_add']) && $this->nmgp_cmp_hidden['rx_uso_od_add'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="rx_uso_od_add" value="<?php echo $this->form_encode_input($rx_uso_od_add) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_rx_uso_od_add_line" id="hidden_field_data_rx_uso_od_add" style="<?php echo $sStyleHidden_rx_uso_od_add; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_rx_uso_od_add_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_rx_uso_od_add_label" style=""><span id="id_label_rx_uso_od_add"><?php echo $this->nm_new_label['rx_uso_od_add']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["rx_uso_od_add"]) &&  $this->nmgp_cmp_readonly["rx_uso_od_add"] == "on") { 

 ?>
<input type="hidden" name="rx_uso_od_add" value="<?php echo $this->form_encode_input($rx_uso_od_add) . "\">" . $rx_uso_od_add . ""; ?>
<?php } else { ?>
<span id="id_read_on_rx_uso_od_add" class="sc-ui-readonly-rx_uso_od_add css_rx_uso_od_add_line" style="<?php echo $sStyleReadLab_rx_uso_od_add; ?>"><?php echo $this->form_format_readonly("rx_uso_od_add", $this->form_encode_input($this->rx_uso_od_add)); ?></span><span id="id_read_off_rx_uso_od_add" class="css_read_off_rx_uso_od_add<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_rx_uso_od_add; ?>">
 <input class="sc-js-input scFormObjectOdd css_rx_uso_od_add_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_rx_uso_od_add" type=text name="rx_uso_od_add" value="<?php echo $this->form_encode_input($rx_uso_od_add) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=5"; } ?> alt="{datatype: 'decimal', maxLength: 10, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['rx_uso_od_add']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['rx_uso_od_add']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['rx_uso_od_add']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['rx_uso_od_add']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_rx_uso_od_add_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_rx_uso_od_add_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['av_20_2']))
    {
        $this->nm_new_label['av_20_2'] = "AV";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $av_20_2 = $this->av_20_2;
   $sStyleHidden_av_20_2 = '';
   if (isset($this->nmgp_cmp_hidden['av_20_2']) && $this->nmgp_cmp_hidden['av_20_2'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['av_20_2']);
       $sStyleHidden_av_20_2 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_av_20_2 = 'display: none;';
   $sStyleReadInp_av_20_2 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['av_20_2']) && $this->nmgp_cmp_readonly['av_20_2'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['av_20_2']);
       $sStyleReadLab_av_20_2 = '';
       $sStyleReadInp_av_20_2 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['av_20_2']) && $this->nmgp_cmp_hidden['av_20_2'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="av_20_2" value="<?php echo $this->form_encode_input($av_20_2) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_av_20_2_line" id="hidden_field_data_av_20_2" style="<?php echo $sStyleHidden_av_20_2; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_av_20_2_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_av_20_2_label" style=""><span id="id_label_av_20_2"><?php echo $this->nm_new_label['av_20_2']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["av_20_2"]) &&  $this->nmgp_cmp_readonly["av_20_2"] == "on") { 

 ?>
<input type="hidden" name="av_20_2" value="<?php echo $this->form_encode_input($av_20_2) . "\">" . $av_20_2 . ""; ?>
<?php } else { ?>
<span id="id_read_on_av_20_2" class="sc-ui-readonly-av_20_2 css_av_20_2_line" style="<?php echo $sStyleReadLab_av_20_2; ?>"><?php echo $this->form_format_readonly("av_20_2", $this->form_encode_input($this->av_20_2)); ?></span><span id="id_read_off_av_20_2" class="css_read_off_av_20_2<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_av_20_2; ?>">
 <input class="sc-js-input scFormObjectOdd css_av_20_2_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_av_20_2" type=text name="av_20_2" value="<?php echo $this->form_encode_input($av_20_2) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=3"; } ?> maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_av_20_2_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_av_20_2_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['rx_uso_od_av1']))
    {
        $this->nm_new_label['rx_uso_od_av1'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $rx_uso_od_av1 = $this->rx_uso_od_av1;
   $sStyleHidden_rx_uso_od_av1 = '';
   if (isset($this->nmgp_cmp_hidden['rx_uso_od_av1']) && $this->nmgp_cmp_hidden['rx_uso_od_av1'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['rx_uso_od_av1']);
       $sStyleHidden_rx_uso_od_av1 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_rx_uso_od_av1 = 'display: none;';
   $sStyleReadInp_rx_uso_od_av1 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['rx_uso_od_av1']) && $this->nmgp_cmp_readonly['rx_uso_od_av1'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['rx_uso_od_av1']);
       $sStyleReadLab_rx_uso_od_av1 = '';
       $sStyleReadInp_rx_uso_od_av1 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['rx_uso_od_av1']) && $this->nmgp_cmp_hidden['rx_uso_od_av1'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="rx_uso_od_av1" value="<?php echo $this->form_encode_input($rx_uso_od_av1) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_rx_uso_od_av1_line" id="hidden_field_data_rx_uso_od_av1" style="<?php echo $sStyleHidden_rx_uso_od_av1; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_rx_uso_od_av1_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_rx_uso_od_av1_label" style=""><span id="id_label_rx_uso_od_av1"><?php echo $this->nm_new_label['rx_uso_od_av1']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["rx_uso_od_av1"]) &&  $this->nmgp_cmp_readonly["rx_uso_od_av1"] == "on") { 

 ?>
<input type="hidden" name="rx_uso_od_av1" value="<?php echo $this->form_encode_input($rx_uso_od_av1) . "\">" . $rx_uso_od_av1 . ""; ?>
<?php } else { ?>
<span id="id_read_on_rx_uso_od_av1" class="sc-ui-readonly-rx_uso_od_av1 css_rx_uso_od_av1_line" style="<?php echo $sStyleReadLab_rx_uso_od_av1; ?>"><?php echo $this->form_format_readonly("rx_uso_od_av1", $this->form_encode_input($this->rx_uso_od_av1)); ?></span><span id="id_read_off_rx_uso_od_av1" class="css_read_off_rx_uso_od_av1<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_rx_uso_od_av1; ?>">
 <input class="sc-js-input scFormObjectOdd css_rx_uso_od_av1_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_rx_uso_od_av1" type=text name="rx_uso_od_av1" value="<?php echo $this->form_encode_input($rx_uso_od_av1) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=2"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['rx_uso_od_av1']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['rx_uso_od_av1']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['rx_uso_od_av1']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_rx_uso_od_av1_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_rx_uso_od_av1_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_rx_uso_od_av1_dumb = ('' == $sStyleHidden_rx_uso_od_av1) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_rx_uso_od_av1_dumb" style="<?php echo $sStyleHidden_rx_uso_od_av1_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['rx_uso_od_tipo_lente']))
   {
       $this->nm_new_label['rx_uso_od_tipo_lente'] = "TIPO DE LENTE";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $rx_uso_od_tipo_lente = $this->rx_uso_od_tipo_lente;
   $sStyleHidden_rx_uso_od_tipo_lente = '';
   if (isset($this->nmgp_cmp_hidden['rx_uso_od_tipo_lente']) && $this->nmgp_cmp_hidden['rx_uso_od_tipo_lente'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['rx_uso_od_tipo_lente']);
       $sStyleHidden_rx_uso_od_tipo_lente = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_rx_uso_od_tipo_lente = 'display: none;';
   $sStyleReadInp_rx_uso_od_tipo_lente = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['rx_uso_od_tipo_lente']) && $this->nmgp_cmp_readonly['rx_uso_od_tipo_lente'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['rx_uso_od_tipo_lente']);
       $sStyleReadLab_rx_uso_od_tipo_lente = '';
       $sStyleReadInp_rx_uso_od_tipo_lente = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['rx_uso_od_tipo_lente']) && $this->nmgp_cmp_hidden['rx_uso_od_tipo_lente'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="rx_uso_od_tipo_lente" value="<?php echo $this->form_encode_input($this->rx_uso_od_tipo_lente) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_rx_uso_od_tipo_lente_line" id="hidden_field_data_rx_uso_od_tipo_lente" style="<?php echo $sStyleHidden_rx_uso_od_tipo_lente; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_rx_uso_od_tipo_lente_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_rx_uso_od_tipo_lente_label" style=""><span id="id_label_rx_uso_od_tipo_lente"><?php echo $this->nm_new_label['rx_uso_od_tipo_lente']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["rx_uso_od_tipo_lente"]) &&  $this->nmgp_cmp_readonly["rx_uso_od_tipo_lente"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_rx_uso_od_tipo_lente']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_rx_uso_od_tipo_lente'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_rx_uso_od_tipo_lente']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_rx_uso_od_tipo_lente'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_rx_uso_od_tipo_lente']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_rx_uso_od_tipo_lente'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_rx_uso_od_tipo_lente']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_rx_uso_od_tipo_lente'] = array(); 
    }

   $old_value_rx_uso_od_esf = $this->rx_uso_od_esf;
   $old_value_rx_uso_od_cil = $this->rx_uso_od_cil;
   $old_value_rx_uso_od_eje = $this->rx_uso_od_eje;
   $old_value_rx_uso_od_av = $this->rx_uso_od_av;
   $old_value_rx_uso_od_add = $this->rx_uso_od_add;
   $old_value_rx_uso_od_av1 = $this->rx_uso_od_av1;
   $old_value_rx_uso_oi_esf = $this->rx_uso_oi_esf;
   $old_value_rx_uso_oi_cil = $this->rx_uso_oi_cil;
   $old_value_rx_uso_oi_eje = $this->rx_uso_oi_eje;
   $old_value_rx_uso_oi_av = $this->rx_uso_oi_av;
   $old_value_rx_uso_oi_add = $this->rx_uso_oi_add;
   $old_value_rx_uso_oi_av1 = $this->rx_uso_oi_av1;
   $old_value_av_sinrx_od_vl = $this->av_sinrx_od_vl;
   $old_value_av_sinrx_od_vp = $this->av_sinrx_od_vp;
   $old_value_av_sinrx_od_ph = $this->av_sinrx_od_ph;
   $old_value_av_sinrx_oi_vl = $this->av_sinrx_oi_vl;
   $old_value_av_sinrx_oi_vp = $this->av_sinrx_oi_vp;
   $old_value_av_sinrx_oi_ph = $this->av_sinrx_oi_ph;
   $old_value_refraccion_od_esf = $this->refraccion_od_esf;
   $old_value_refraccion_od_cil = $this->refraccion_od_cil;
   $old_value_refraccion_od_eje = $this->refraccion_od_eje;
   $old_value_refraccion_od_av = $this->refraccion_od_av;
   $old_value_refraccion_oi_esf = $this->refraccion_oi_esf;
   $old_value_refraccion_oi_cil = $this->refraccion_oi_cil;
   $old_value_refraccion_oi_eje = $this->refraccion_oi_eje;
   $old_value_refraccion_oi_av = $this->refraccion_oi_av;
   $old_value_rx_final_od_esf = $this->rx_final_od_esf;
   $old_value_rx_final_od_cil = $this->rx_final_od_cil;
   $old_value_rx_final_od_eje = $this->rx_final_od_eje;
   $old_value_rx_final_od_av = $this->rx_final_od_av;
   $old_value_rx_final_od_add = $this->rx_final_od_add;
   $old_value_rx_final_od_av1 = $this->rx_final_od_av1;
   $old_value_dp_od_1 = $this->dp_od_1;
   $old_value_dp_od = $this->dp_od;
   $old_value_rx_final_oi_esf = $this->rx_final_oi_esf;
   $old_value_rx_final_oi_cil = $this->rx_final_oi_cil;
   $old_value_rx_final_oi_eje = $this->rx_final_oi_eje;
   $old_value_rx_final_oi_av = $this->rx_final_oi_av;
   $old_value_rx_final_oi_add = $this->rx_final_oi_add;
   $old_value_rx_final_oi_av1 = $this->rx_final_oi_av1;
   $old_value_dp_oi_1 = $this->dp_oi_1;
   $old_value_dp_oi = $this->dp_oi;
   $old_value_rx_lc_od_esf = $this->rx_lc_od_esf;
   $old_value_rx_lc_od_cil = $this->rx_lc_od_cil;
   $old_value_rx_lc_od_eje = $this->rx_lc_od_eje;
   $old_value_rx_lc_oi_esf = $this->rx_lc_oi_esf;
   $old_value_rx_lc_oi_cil = $this->rx_lc_oi_cil;
   $old_value_rx_lc_oi_eje = $this->rx_lc_oi_eje;
   $old_value_enf_cie10 = $this->enf_cie10;
   $old_value_fecha_control = $this->fecha_control;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_rx_uso_od_esf = $this->rx_uso_od_esf;
   $unformatted_value_rx_uso_od_cil = $this->rx_uso_od_cil;
   $unformatted_value_rx_uso_od_eje = $this->rx_uso_od_eje;
   $unformatted_value_rx_uso_od_av = $this->rx_uso_od_av;
   $unformatted_value_rx_uso_od_add = $this->rx_uso_od_add;
   $unformatted_value_rx_uso_od_av1 = $this->rx_uso_od_av1;
   $unformatted_value_rx_uso_oi_esf = $this->rx_uso_oi_esf;
   $unformatted_value_rx_uso_oi_cil = $this->rx_uso_oi_cil;
   $unformatted_value_rx_uso_oi_eje = $this->rx_uso_oi_eje;
   $unformatted_value_rx_uso_oi_av = $this->rx_uso_oi_av;
   $unformatted_value_rx_uso_oi_add = $this->rx_uso_oi_add;
   $unformatted_value_rx_uso_oi_av1 = $this->rx_uso_oi_av1;
   $unformatted_value_av_sinrx_od_vl = $this->av_sinrx_od_vl;
   $unformatted_value_av_sinrx_od_vp = $this->av_sinrx_od_vp;
   $unformatted_value_av_sinrx_od_ph = $this->av_sinrx_od_ph;
   $unformatted_value_av_sinrx_oi_vl = $this->av_sinrx_oi_vl;
   $unformatted_value_av_sinrx_oi_vp = $this->av_sinrx_oi_vp;
   $unformatted_value_av_sinrx_oi_ph = $this->av_sinrx_oi_ph;
   $unformatted_value_refraccion_od_esf = $this->refraccion_od_esf;
   $unformatted_value_refraccion_od_cil = $this->refraccion_od_cil;
   $unformatted_value_refraccion_od_eje = $this->refraccion_od_eje;
   $unformatted_value_refraccion_od_av = $this->refraccion_od_av;
   $unformatted_value_refraccion_oi_esf = $this->refraccion_oi_esf;
   $unformatted_value_refraccion_oi_cil = $this->refraccion_oi_cil;
   $unformatted_value_refraccion_oi_eje = $this->refraccion_oi_eje;
   $unformatted_value_refraccion_oi_av = $this->refraccion_oi_av;
   $unformatted_value_rx_final_od_esf = $this->rx_final_od_esf;
   $unformatted_value_rx_final_od_cil = $this->rx_final_od_cil;
   $unformatted_value_rx_final_od_eje = $this->rx_final_od_eje;
   $unformatted_value_rx_final_od_av = $this->rx_final_od_av;
   $unformatted_value_rx_final_od_add = $this->rx_final_od_add;
   $unformatted_value_rx_final_od_av1 = $this->rx_final_od_av1;
   $unformatted_value_dp_od_1 = $this->dp_od_1;
   $unformatted_value_dp_od = $this->dp_od;
   $unformatted_value_rx_final_oi_esf = $this->rx_final_oi_esf;
   $unformatted_value_rx_final_oi_cil = $this->rx_final_oi_cil;
   $unformatted_value_rx_final_oi_eje = $this->rx_final_oi_eje;
   $unformatted_value_rx_final_oi_av = $this->rx_final_oi_av;
   $unformatted_value_rx_final_oi_add = $this->rx_final_oi_add;
   $unformatted_value_rx_final_oi_av1 = $this->rx_final_oi_av1;
   $unformatted_value_dp_oi_1 = $this->dp_oi_1;
   $unformatted_value_dp_oi = $this->dp_oi;
   $unformatted_value_rx_lc_od_esf = $this->rx_lc_od_esf;
   $unformatted_value_rx_lc_od_cil = $this->rx_lc_od_cil;
   $unformatted_value_rx_lc_od_eje = $this->rx_lc_od_eje;
   $unformatted_value_rx_lc_oi_esf = $this->rx_lc_oi_esf;
   $unformatted_value_rx_lc_oi_cil = $this->rx_lc_oi_cil;
   $unformatted_value_rx_lc_oi_eje = $this->rx_lc_oi_eje;
   $unformatted_value_enf_cie10 = $this->enf_cie10;
   $unformatted_value_fecha_control = $this->fecha_control;

   $nm_comando = "SELECT id_tipolente, tipo_lente FROM gs_list_opt_tipolente ORDER BY id_tipolente";

   $this->rx_uso_od_esf = $old_value_rx_uso_od_esf;
   $this->rx_uso_od_cil = $old_value_rx_uso_od_cil;
   $this->rx_uso_od_eje = $old_value_rx_uso_od_eje;
   $this->rx_uso_od_av = $old_value_rx_uso_od_av;
   $this->rx_uso_od_add = $old_value_rx_uso_od_add;
   $this->rx_uso_od_av1 = $old_value_rx_uso_od_av1;
   $this->rx_uso_oi_esf = $old_value_rx_uso_oi_esf;
   $this->rx_uso_oi_cil = $old_value_rx_uso_oi_cil;
   $this->rx_uso_oi_eje = $old_value_rx_uso_oi_eje;
   $this->rx_uso_oi_av = $old_value_rx_uso_oi_av;
   $this->rx_uso_oi_add = $old_value_rx_uso_oi_add;
   $this->rx_uso_oi_av1 = $old_value_rx_uso_oi_av1;
   $this->av_sinrx_od_vl = $old_value_av_sinrx_od_vl;
   $this->av_sinrx_od_vp = $old_value_av_sinrx_od_vp;
   $this->av_sinrx_od_ph = $old_value_av_sinrx_od_ph;
   $this->av_sinrx_oi_vl = $old_value_av_sinrx_oi_vl;
   $this->av_sinrx_oi_vp = $old_value_av_sinrx_oi_vp;
   $this->av_sinrx_oi_ph = $old_value_av_sinrx_oi_ph;
   $this->refraccion_od_esf = $old_value_refraccion_od_esf;
   $this->refraccion_od_cil = $old_value_refraccion_od_cil;
   $this->refraccion_od_eje = $old_value_refraccion_od_eje;
   $this->refraccion_od_av = $old_value_refraccion_od_av;
   $this->refraccion_oi_esf = $old_value_refraccion_oi_esf;
   $this->refraccion_oi_cil = $old_value_refraccion_oi_cil;
   $this->refraccion_oi_eje = $old_value_refraccion_oi_eje;
   $this->refraccion_oi_av = $old_value_refraccion_oi_av;
   $this->rx_final_od_esf = $old_value_rx_final_od_esf;
   $this->rx_final_od_cil = $old_value_rx_final_od_cil;
   $this->rx_final_od_eje = $old_value_rx_final_od_eje;
   $this->rx_final_od_av = $old_value_rx_final_od_av;
   $this->rx_final_od_add = $old_value_rx_final_od_add;
   $this->rx_final_od_av1 = $old_value_rx_final_od_av1;
   $this->dp_od_1 = $old_value_dp_od_1;
   $this->dp_od = $old_value_dp_od;
   $this->rx_final_oi_esf = $old_value_rx_final_oi_esf;
   $this->rx_final_oi_cil = $old_value_rx_final_oi_cil;
   $this->rx_final_oi_eje = $old_value_rx_final_oi_eje;
   $this->rx_final_oi_av = $old_value_rx_final_oi_av;
   $this->rx_final_oi_add = $old_value_rx_final_oi_add;
   $this->rx_final_oi_av1 = $old_value_rx_final_oi_av1;
   $this->dp_oi_1 = $old_value_dp_oi_1;
   $this->dp_oi = $old_value_dp_oi;
   $this->rx_lc_od_esf = $old_value_rx_lc_od_esf;
   $this->rx_lc_od_cil = $old_value_rx_lc_od_cil;
   $this->rx_lc_od_eje = $old_value_rx_lc_od_eje;
   $this->rx_lc_oi_esf = $old_value_rx_lc_oi_esf;
   $this->rx_lc_oi_cil = $old_value_rx_lc_oi_cil;
   $this->rx_lc_oi_eje = $old_value_rx_lc_oi_eje;
   $this->enf_cie10 = $old_value_enf_cie10;
   $this->fecha_control = $old_value_fecha_control;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_rx_uso_od_tipo_lente'][] = $rs->fields[0];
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
   $rx_uso_od_tipo_lente_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->rx_uso_od_tipo_lente_1))
          {
              foreach ($this->rx_uso_od_tipo_lente_1 as $tmp_rx_uso_od_tipo_lente)
              {
                  if (trim($tmp_rx_uso_od_tipo_lente) === trim($cadaselect[1])) { $rx_uso_od_tipo_lente_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->rx_uso_od_tipo_lente) === trim($cadaselect[1])) { $rx_uso_od_tipo_lente_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="rx_uso_od_tipo_lente" value="<?php echo $this->form_encode_input($rx_uso_od_tipo_lente) . "\">" . $rx_uso_od_tipo_lente_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_rx_uso_od_tipo_lente();
   $x = 0 ; 
   $rx_uso_od_tipo_lente_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->rx_uso_od_tipo_lente_1))
          {
              foreach ($this->rx_uso_od_tipo_lente_1 as $tmp_rx_uso_od_tipo_lente)
              {
                  if (trim($tmp_rx_uso_od_tipo_lente) === trim($cadaselect[1])) { $rx_uso_od_tipo_lente_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->rx_uso_od_tipo_lente) === trim($cadaselect[1])) { $rx_uso_od_tipo_lente_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($rx_uso_od_tipo_lente_look))
          {
              $rx_uso_od_tipo_lente_look = $this->rx_uso_od_tipo_lente;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_rx_uso_od_tipo_lente\" class=\"css_rx_uso_od_tipo_lente_line\" style=\"" .  $sStyleReadLab_rx_uso_od_tipo_lente . "\">" . $this->form_format_readonly("rx_uso_od_tipo_lente", $this->form_encode_input($rx_uso_od_tipo_lente_look)) . "</span><span id=\"id_read_off_rx_uso_od_tipo_lente\" class=\"css_read_off_rx_uso_od_tipo_lente" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_rx_uso_od_tipo_lente . "\">";
   echo " <span id=\"idAjaxSelect_rx_uso_od_tipo_lente\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_rx_uso_od_tipo_lente_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_rx_uso_od_tipo_lente\" name=\"rx_uso_od_tipo_lente\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_rx_uso_od_tipo_lente'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->rx_uso_od_tipo_lente) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->rx_uso_od_tipo_lente)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_rx_uso_od_tipo_lente_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_rx_uso_od_tipo_lente_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_rx_uso_od_tipo_lente_dumb = ('' == $sStyleHidden_rx_uso_od_tipo_lente) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_rx_uso_od_tipo_lente_dumb" style="<?php echo $sStyleHidden_rx_uso_od_tipo_lente_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont">OJO IZQUIERDO VL</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['rx_uso_oi_esf']))
    {
        $this->nm_new_label['rx_uso_oi_esf'] = "ESF";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $rx_uso_oi_esf = $this->rx_uso_oi_esf;
   $sStyleHidden_rx_uso_oi_esf = '';
   if (isset($this->nmgp_cmp_hidden['rx_uso_oi_esf']) && $this->nmgp_cmp_hidden['rx_uso_oi_esf'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['rx_uso_oi_esf']);
       $sStyleHidden_rx_uso_oi_esf = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_rx_uso_oi_esf = 'display: none;';
   $sStyleReadInp_rx_uso_oi_esf = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['rx_uso_oi_esf']) && $this->nmgp_cmp_readonly['rx_uso_oi_esf'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['rx_uso_oi_esf']);
       $sStyleReadLab_rx_uso_oi_esf = '';
       $sStyleReadInp_rx_uso_oi_esf = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['rx_uso_oi_esf']) && $this->nmgp_cmp_hidden['rx_uso_oi_esf'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="rx_uso_oi_esf" value="<?php echo $this->form_encode_input($rx_uso_oi_esf) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_rx_uso_oi_esf_line" id="hidden_field_data_rx_uso_oi_esf" style="<?php echo $sStyleHidden_rx_uso_oi_esf; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_rx_uso_oi_esf_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_rx_uso_oi_esf_label" style=""><span id="id_label_rx_uso_oi_esf"><?php echo $this->nm_new_label['rx_uso_oi_esf']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["rx_uso_oi_esf"]) &&  $this->nmgp_cmp_readonly["rx_uso_oi_esf"] == "on") { 

 ?>
<input type="hidden" name="rx_uso_oi_esf" value="<?php echo $this->form_encode_input($rx_uso_oi_esf) . "\">" . $rx_uso_oi_esf . ""; ?>
<?php } else { ?>
<span id="id_read_on_rx_uso_oi_esf" class="sc-ui-readonly-rx_uso_oi_esf css_rx_uso_oi_esf_line" style="<?php echo $sStyleReadLab_rx_uso_oi_esf; ?>"><?php echo $this->form_format_readonly("rx_uso_oi_esf", $this->form_encode_input($this->rx_uso_oi_esf)); ?></span><span id="id_read_off_rx_uso_oi_esf" class="css_read_off_rx_uso_oi_esf<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_rx_uso_oi_esf; ?>">
 <input class="sc-js-input scFormObjectOdd css_rx_uso_oi_esf_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_rx_uso_oi_esf" type=text name="rx_uso_oi_esf" value="<?php echo $this->form_encode_input($rx_uso_oi_esf) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=5"; } ?> alt="{datatype: 'decimal', maxLength: 5, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['rx_uso_oi_esf']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['rx_uso_oi_esf']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['rx_uso_oi_esf']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: true, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['rx_uso_oi_esf']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_rx_uso_oi_esf_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_rx_uso_oi_esf_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['rx_uso_oi_cil']))
    {
        $this->nm_new_label['rx_uso_oi_cil'] = "CIL";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $rx_uso_oi_cil = $this->rx_uso_oi_cil;
   $sStyleHidden_rx_uso_oi_cil = '';
   if (isset($this->nmgp_cmp_hidden['rx_uso_oi_cil']) && $this->nmgp_cmp_hidden['rx_uso_oi_cil'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['rx_uso_oi_cil']);
       $sStyleHidden_rx_uso_oi_cil = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_rx_uso_oi_cil = 'display: none;';
   $sStyleReadInp_rx_uso_oi_cil = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['rx_uso_oi_cil']) && $this->nmgp_cmp_readonly['rx_uso_oi_cil'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['rx_uso_oi_cil']);
       $sStyleReadLab_rx_uso_oi_cil = '';
       $sStyleReadInp_rx_uso_oi_cil = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['rx_uso_oi_cil']) && $this->nmgp_cmp_hidden['rx_uso_oi_cil'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="rx_uso_oi_cil" value="<?php echo $this->form_encode_input($rx_uso_oi_cil) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_rx_uso_oi_cil_line" id="hidden_field_data_rx_uso_oi_cil" style="<?php echo $sStyleHidden_rx_uso_oi_cil; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_rx_uso_oi_cil_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_rx_uso_oi_cil_label" style=""><span id="id_label_rx_uso_oi_cil"><?php echo $this->nm_new_label['rx_uso_oi_cil']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["rx_uso_oi_cil"]) &&  $this->nmgp_cmp_readonly["rx_uso_oi_cil"] == "on") { 

 ?>
<input type="hidden" name="rx_uso_oi_cil" value="<?php echo $this->form_encode_input($rx_uso_oi_cil) . "\">" . $rx_uso_oi_cil . ""; ?>
<?php } else { ?>
<span id="id_read_on_rx_uso_oi_cil" class="sc-ui-readonly-rx_uso_oi_cil css_rx_uso_oi_cil_line" style="<?php echo $sStyleReadLab_rx_uso_oi_cil; ?>"><?php echo $this->form_format_readonly("rx_uso_oi_cil", $this->form_encode_input($this->rx_uso_oi_cil)); ?></span><span id="id_read_off_rx_uso_oi_cil" class="css_read_off_rx_uso_oi_cil<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_rx_uso_oi_cil; ?>">
 <input class="sc-js-input scFormObjectOdd css_rx_uso_oi_cil_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_rx_uso_oi_cil" type=text name="rx_uso_oi_cil" value="<?php echo $this->form_encode_input($rx_uso_oi_cil) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=5"; } ?> alt="{datatype: 'decimal', maxLength: 5, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['rx_uso_oi_cil']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['rx_uso_oi_cil']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['rx_uso_oi_cil']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: true, onlyNegative: true, negativePos: <?php echo (4 == $this->field_config['rx_uso_oi_cil']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_rx_uso_oi_cil_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_rx_uso_oi_cil_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['rx_uso_oi_eje']))
    {
        $this->nm_new_label['rx_uso_oi_eje'] = "EJE";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $rx_uso_oi_eje = $this->rx_uso_oi_eje;
   $sStyleHidden_rx_uso_oi_eje = '';
   if (isset($this->nmgp_cmp_hidden['rx_uso_oi_eje']) && $this->nmgp_cmp_hidden['rx_uso_oi_eje'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['rx_uso_oi_eje']);
       $sStyleHidden_rx_uso_oi_eje = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_rx_uso_oi_eje = 'display: none;';
   $sStyleReadInp_rx_uso_oi_eje = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['rx_uso_oi_eje']) && $this->nmgp_cmp_readonly['rx_uso_oi_eje'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['rx_uso_oi_eje']);
       $sStyleReadLab_rx_uso_oi_eje = '';
       $sStyleReadInp_rx_uso_oi_eje = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['rx_uso_oi_eje']) && $this->nmgp_cmp_hidden['rx_uso_oi_eje'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="rx_uso_oi_eje" value="<?php echo $this->form_encode_input($rx_uso_oi_eje) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_rx_uso_oi_eje_line" id="hidden_field_data_rx_uso_oi_eje" style="<?php echo $sStyleHidden_rx_uso_oi_eje; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_rx_uso_oi_eje_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_rx_uso_oi_eje_label" style=""><span id="id_label_rx_uso_oi_eje"><?php echo $this->nm_new_label['rx_uso_oi_eje']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["rx_uso_oi_eje"]) &&  $this->nmgp_cmp_readonly["rx_uso_oi_eje"] == "on") { 

 ?>
<input type="hidden" name="rx_uso_oi_eje" value="<?php echo $this->form_encode_input($rx_uso_oi_eje) . "\">" . $rx_uso_oi_eje . ""; ?>
<?php } else { ?>
<span id="id_read_on_rx_uso_oi_eje" class="sc-ui-readonly-rx_uso_oi_eje css_rx_uso_oi_eje_line" style="<?php echo $sStyleReadLab_rx_uso_oi_eje; ?>"><?php echo $this->form_format_readonly("rx_uso_oi_eje", $this->form_encode_input($this->rx_uso_oi_eje)); ?></span><span id="id_read_off_rx_uso_oi_eje" class="css_read_off_rx_uso_oi_eje<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_rx_uso_oi_eje; ?>">
 <input class="sc-js-input scFormObjectOdd css_rx_uso_oi_eje_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_rx_uso_oi_eje" type=text name="rx_uso_oi_eje" value="<?php echo $this->form_encode_input($rx_uso_oi_eje) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=5"; } ?> alt="{datatype: 'decimal', maxLength: 5, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['rx_uso_oi_eje']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['rx_uso_oi_eje']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['rx_uso_oi_eje']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['rx_uso_oi_eje']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_rx_uso_oi_eje_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_rx_uso_oi_eje_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['av_20_3']))
    {
        $this->nm_new_label['av_20_3'] = "AV";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $av_20_3 = $this->av_20_3;
   $sStyleHidden_av_20_3 = '';
   if (isset($this->nmgp_cmp_hidden['av_20_3']) && $this->nmgp_cmp_hidden['av_20_3'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['av_20_3']);
       $sStyleHidden_av_20_3 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_av_20_3 = 'display: none;';
   $sStyleReadInp_av_20_3 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['av_20_3']) && $this->nmgp_cmp_readonly['av_20_3'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['av_20_3']);
       $sStyleReadLab_av_20_3 = '';
       $sStyleReadInp_av_20_3 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['av_20_3']) && $this->nmgp_cmp_hidden['av_20_3'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="av_20_3" value="<?php echo $this->form_encode_input($av_20_3) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_av_20_3_line" id="hidden_field_data_av_20_3" style="<?php echo $sStyleHidden_av_20_3; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_av_20_3_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_av_20_3_label" style=""><span id="id_label_av_20_3"><?php echo $this->nm_new_label['av_20_3']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["av_20_3"]) &&  $this->nmgp_cmp_readonly["av_20_3"] == "on") { 

 ?>
<input type="hidden" name="av_20_3" value="<?php echo $this->form_encode_input($av_20_3) . "\">" . $av_20_3 . ""; ?>
<?php } else { ?>
<span id="id_read_on_av_20_3" class="sc-ui-readonly-av_20_3 css_av_20_3_line" style="<?php echo $sStyleReadLab_av_20_3; ?>"><?php echo $this->form_format_readonly("av_20_3", $this->form_encode_input($this->av_20_3)); ?></span><span id="id_read_off_av_20_3" class="css_read_off_av_20_3<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_av_20_3; ?>">
 <input class="sc-js-input scFormObjectOdd css_av_20_3_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_av_20_3" type=text name="av_20_3" value="<?php echo $this->form_encode_input($av_20_3) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=3"; } ?> maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_av_20_3_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_av_20_3_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['rx_uso_oi_av']))
    {
        $this->nm_new_label['rx_uso_oi_av'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $rx_uso_oi_av = $this->rx_uso_oi_av;
   $sStyleHidden_rx_uso_oi_av = '';
   if (isset($this->nmgp_cmp_hidden['rx_uso_oi_av']) && $this->nmgp_cmp_hidden['rx_uso_oi_av'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['rx_uso_oi_av']);
       $sStyleHidden_rx_uso_oi_av = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_rx_uso_oi_av = 'display: none;';
   $sStyleReadInp_rx_uso_oi_av = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['rx_uso_oi_av']) && $this->nmgp_cmp_readonly['rx_uso_oi_av'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['rx_uso_oi_av']);
       $sStyleReadLab_rx_uso_oi_av = '';
       $sStyleReadInp_rx_uso_oi_av = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['rx_uso_oi_av']) && $this->nmgp_cmp_hidden['rx_uso_oi_av'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="rx_uso_oi_av" value="<?php echo $this->form_encode_input($rx_uso_oi_av) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_rx_uso_oi_av_line" id="hidden_field_data_rx_uso_oi_av" style="<?php echo $sStyleHidden_rx_uso_oi_av; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_rx_uso_oi_av_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_rx_uso_oi_av_label" style=""><span id="id_label_rx_uso_oi_av"><?php echo $this->nm_new_label['rx_uso_oi_av']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["rx_uso_oi_av"]) &&  $this->nmgp_cmp_readonly["rx_uso_oi_av"] == "on") { 

 ?>
<input type="hidden" name="rx_uso_oi_av" value="<?php echo $this->form_encode_input($rx_uso_oi_av) . "\">" . $rx_uso_oi_av . ""; ?>
<?php } else { ?>
<span id="id_read_on_rx_uso_oi_av" class="sc-ui-readonly-rx_uso_oi_av css_rx_uso_oi_av_line" style="<?php echo $sStyleReadLab_rx_uso_oi_av; ?>"><?php echo $this->form_format_readonly("rx_uso_oi_av", $this->form_encode_input($this->rx_uso_oi_av)); ?></span><span id="id_read_off_rx_uso_oi_av" class="css_read_off_rx_uso_oi_av<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_rx_uso_oi_av; ?>">
 <input class="sc-js-input scFormObjectOdd css_rx_uso_oi_av_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_rx_uso_oi_av" type=text name="rx_uso_oi_av" value="<?php echo $this->form_encode_input($rx_uso_oi_av) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=2"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['rx_uso_oi_av']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['rx_uso_oi_av']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['rx_uso_oi_av']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_rx_uso_oi_av_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_rx_uso_oi_av_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_rx_uso_oi_av_dumb = ('' == $sStyleHidden_rx_uso_oi_av) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_rx_uso_oi_av_dumb" style="<?php echo $sStyleHidden_rx_uso_oi_av_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_5"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_5"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_5" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">OJO IZQUIERDO VP</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['rx_uso_oi_add']))
    {
        $this->nm_new_label['rx_uso_oi_add'] = "ADD";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $rx_uso_oi_add = $this->rx_uso_oi_add;
   $sStyleHidden_rx_uso_oi_add = '';
   if (isset($this->nmgp_cmp_hidden['rx_uso_oi_add']) && $this->nmgp_cmp_hidden['rx_uso_oi_add'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['rx_uso_oi_add']);
       $sStyleHidden_rx_uso_oi_add = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_rx_uso_oi_add = 'display: none;';
   $sStyleReadInp_rx_uso_oi_add = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['rx_uso_oi_add']) && $this->nmgp_cmp_readonly['rx_uso_oi_add'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['rx_uso_oi_add']);
       $sStyleReadLab_rx_uso_oi_add = '';
       $sStyleReadInp_rx_uso_oi_add = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['rx_uso_oi_add']) && $this->nmgp_cmp_hidden['rx_uso_oi_add'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="rx_uso_oi_add" value="<?php echo $this->form_encode_input($rx_uso_oi_add) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_rx_uso_oi_add_line" id="hidden_field_data_rx_uso_oi_add" style="<?php echo $sStyleHidden_rx_uso_oi_add; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_rx_uso_oi_add_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_rx_uso_oi_add_label" style=""><span id="id_label_rx_uso_oi_add"><?php echo $this->nm_new_label['rx_uso_oi_add']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["rx_uso_oi_add"]) &&  $this->nmgp_cmp_readonly["rx_uso_oi_add"] == "on") { 

 ?>
<input type="hidden" name="rx_uso_oi_add" value="<?php echo $this->form_encode_input($rx_uso_oi_add) . "\">" . $rx_uso_oi_add . ""; ?>
<?php } else { ?>
<span id="id_read_on_rx_uso_oi_add" class="sc-ui-readonly-rx_uso_oi_add css_rx_uso_oi_add_line" style="<?php echo $sStyleReadLab_rx_uso_oi_add; ?>"><?php echo $this->form_format_readonly("rx_uso_oi_add", $this->form_encode_input($this->rx_uso_oi_add)); ?></span><span id="id_read_off_rx_uso_oi_add" class="css_read_off_rx_uso_oi_add<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_rx_uso_oi_add; ?>">
 <input class="sc-js-input scFormObjectOdd css_rx_uso_oi_add_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_rx_uso_oi_add" type=text name="rx_uso_oi_add" value="<?php echo $this->form_encode_input($rx_uso_oi_add) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=5"; } ?> alt="{datatype: 'decimal', maxLength: 10, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['rx_uso_oi_add']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['rx_uso_oi_add']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['rx_uso_oi_add']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['rx_uso_oi_add']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_rx_uso_oi_add_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_rx_uso_oi_add_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['av_20_4']))
    {
        $this->nm_new_label['av_20_4'] = "AV";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $av_20_4 = $this->av_20_4;
   $sStyleHidden_av_20_4 = '';
   if (isset($this->nmgp_cmp_hidden['av_20_4']) && $this->nmgp_cmp_hidden['av_20_4'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['av_20_4']);
       $sStyleHidden_av_20_4 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_av_20_4 = 'display: none;';
   $sStyleReadInp_av_20_4 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['av_20_4']) && $this->nmgp_cmp_readonly['av_20_4'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['av_20_4']);
       $sStyleReadLab_av_20_4 = '';
       $sStyleReadInp_av_20_4 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['av_20_4']) && $this->nmgp_cmp_hidden['av_20_4'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="av_20_4" value="<?php echo $this->form_encode_input($av_20_4) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_av_20_4_line" id="hidden_field_data_av_20_4" style="<?php echo $sStyleHidden_av_20_4; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_av_20_4_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_av_20_4_label" style=""><span id="id_label_av_20_4"><?php echo $this->nm_new_label['av_20_4']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["av_20_4"]) &&  $this->nmgp_cmp_readonly["av_20_4"] == "on") { 

 ?>
<input type="hidden" name="av_20_4" value="<?php echo $this->form_encode_input($av_20_4) . "\">" . $av_20_4 . ""; ?>
<?php } else { ?>
<span id="id_read_on_av_20_4" class="sc-ui-readonly-av_20_4 css_av_20_4_line" style="<?php echo $sStyleReadLab_av_20_4; ?>"><?php echo $this->form_format_readonly("av_20_4", $this->form_encode_input($this->av_20_4)); ?></span><span id="id_read_off_av_20_4" class="css_read_off_av_20_4<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_av_20_4; ?>">
 <input class="sc-js-input scFormObjectOdd css_av_20_4_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_av_20_4" type=text name="av_20_4" value="<?php echo $this->form_encode_input($av_20_4) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=3"; } ?> maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_av_20_4_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_av_20_4_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['rx_uso_oi_av1']))
    {
        $this->nm_new_label['rx_uso_oi_av1'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $rx_uso_oi_av1 = $this->rx_uso_oi_av1;
   $sStyleHidden_rx_uso_oi_av1 = '';
   if (isset($this->nmgp_cmp_hidden['rx_uso_oi_av1']) && $this->nmgp_cmp_hidden['rx_uso_oi_av1'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['rx_uso_oi_av1']);
       $sStyleHidden_rx_uso_oi_av1 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_rx_uso_oi_av1 = 'display: none;';
   $sStyleReadInp_rx_uso_oi_av1 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['rx_uso_oi_av1']) && $this->nmgp_cmp_readonly['rx_uso_oi_av1'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['rx_uso_oi_av1']);
       $sStyleReadLab_rx_uso_oi_av1 = '';
       $sStyleReadInp_rx_uso_oi_av1 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['rx_uso_oi_av1']) && $this->nmgp_cmp_hidden['rx_uso_oi_av1'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="rx_uso_oi_av1" value="<?php echo $this->form_encode_input($rx_uso_oi_av1) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_rx_uso_oi_av1_line" id="hidden_field_data_rx_uso_oi_av1" style="<?php echo $sStyleHidden_rx_uso_oi_av1; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_rx_uso_oi_av1_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_rx_uso_oi_av1_label" style=""><span id="id_label_rx_uso_oi_av1"><?php echo $this->nm_new_label['rx_uso_oi_av1']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["rx_uso_oi_av1"]) &&  $this->nmgp_cmp_readonly["rx_uso_oi_av1"] == "on") { 

 ?>
<input type="hidden" name="rx_uso_oi_av1" value="<?php echo $this->form_encode_input($rx_uso_oi_av1) . "\">" . $rx_uso_oi_av1 . ""; ?>
<?php } else { ?>
<span id="id_read_on_rx_uso_oi_av1" class="sc-ui-readonly-rx_uso_oi_av1 css_rx_uso_oi_av1_line" style="<?php echo $sStyleReadLab_rx_uso_oi_av1; ?>"><?php echo $this->form_format_readonly("rx_uso_oi_av1", $this->form_encode_input($this->rx_uso_oi_av1)); ?></span><span id="id_read_off_rx_uso_oi_av1" class="css_read_off_rx_uso_oi_av1<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_rx_uso_oi_av1; ?>">
 <input class="sc-js-input scFormObjectOdd css_rx_uso_oi_av1_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_rx_uso_oi_av1" type=text name="rx_uso_oi_av1" value="<?php echo $this->form_encode_input($rx_uso_oi_av1) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=2"; } ?> alt="{datatype: 'integer', maxLength: 2, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['rx_uso_oi_av1']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['rx_uso_oi_av1']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['rx_uso_oi_av1']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_rx_uso_oi_av1_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_rx_uso_oi_av1_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_rx_uso_oi_av1_dumb = ('' == $sStyleHidden_rx_uso_oi_av1) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_rx_uso_oi_av1_dumb" style="<?php echo $sStyleHidden_rx_uso_oi_av1_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['rx_uso_oi_tipo_lente']))
   {
       $this->nm_new_label['rx_uso_oi_tipo_lente'] = "TIPO DE LENTE";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $rx_uso_oi_tipo_lente = $this->rx_uso_oi_tipo_lente;
   $sStyleHidden_rx_uso_oi_tipo_lente = '';
   if (isset($this->nmgp_cmp_hidden['rx_uso_oi_tipo_lente']) && $this->nmgp_cmp_hidden['rx_uso_oi_tipo_lente'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['rx_uso_oi_tipo_lente']);
       $sStyleHidden_rx_uso_oi_tipo_lente = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_rx_uso_oi_tipo_lente = 'display: none;';
   $sStyleReadInp_rx_uso_oi_tipo_lente = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['rx_uso_oi_tipo_lente']) && $this->nmgp_cmp_readonly['rx_uso_oi_tipo_lente'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['rx_uso_oi_tipo_lente']);
       $sStyleReadLab_rx_uso_oi_tipo_lente = '';
       $sStyleReadInp_rx_uso_oi_tipo_lente = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['rx_uso_oi_tipo_lente']) && $this->nmgp_cmp_hidden['rx_uso_oi_tipo_lente'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="rx_uso_oi_tipo_lente" value="<?php echo $this->form_encode_input($this->rx_uso_oi_tipo_lente) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_rx_uso_oi_tipo_lente_line" id="hidden_field_data_rx_uso_oi_tipo_lente" style="<?php echo $sStyleHidden_rx_uso_oi_tipo_lente; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_rx_uso_oi_tipo_lente_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_rx_uso_oi_tipo_lente_label" style=""><span id="id_label_rx_uso_oi_tipo_lente"><?php echo $this->nm_new_label['rx_uso_oi_tipo_lente']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["rx_uso_oi_tipo_lente"]) &&  $this->nmgp_cmp_readonly["rx_uso_oi_tipo_lente"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_rx_uso_oi_tipo_lente']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_rx_uso_oi_tipo_lente'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_rx_uso_oi_tipo_lente']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_rx_uso_oi_tipo_lente'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_rx_uso_oi_tipo_lente']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_rx_uso_oi_tipo_lente'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_rx_uso_oi_tipo_lente']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_rx_uso_oi_tipo_lente'] = array(); 
    }

   $old_value_rx_uso_od_esf = $this->rx_uso_od_esf;
   $old_value_rx_uso_od_cil = $this->rx_uso_od_cil;
   $old_value_rx_uso_od_eje = $this->rx_uso_od_eje;
   $old_value_rx_uso_od_av = $this->rx_uso_od_av;
   $old_value_rx_uso_od_add = $this->rx_uso_od_add;
   $old_value_rx_uso_od_av1 = $this->rx_uso_od_av1;
   $old_value_rx_uso_oi_esf = $this->rx_uso_oi_esf;
   $old_value_rx_uso_oi_cil = $this->rx_uso_oi_cil;
   $old_value_rx_uso_oi_eje = $this->rx_uso_oi_eje;
   $old_value_rx_uso_oi_av = $this->rx_uso_oi_av;
   $old_value_rx_uso_oi_add = $this->rx_uso_oi_add;
   $old_value_rx_uso_oi_av1 = $this->rx_uso_oi_av1;
   $old_value_av_sinrx_od_vl = $this->av_sinrx_od_vl;
   $old_value_av_sinrx_od_vp = $this->av_sinrx_od_vp;
   $old_value_av_sinrx_od_ph = $this->av_sinrx_od_ph;
   $old_value_av_sinrx_oi_vl = $this->av_sinrx_oi_vl;
   $old_value_av_sinrx_oi_vp = $this->av_sinrx_oi_vp;
   $old_value_av_sinrx_oi_ph = $this->av_sinrx_oi_ph;
   $old_value_refraccion_od_esf = $this->refraccion_od_esf;
   $old_value_refraccion_od_cil = $this->refraccion_od_cil;
   $old_value_refraccion_od_eje = $this->refraccion_od_eje;
   $old_value_refraccion_od_av = $this->refraccion_od_av;
   $old_value_refraccion_oi_esf = $this->refraccion_oi_esf;
   $old_value_refraccion_oi_cil = $this->refraccion_oi_cil;
   $old_value_refraccion_oi_eje = $this->refraccion_oi_eje;
   $old_value_refraccion_oi_av = $this->refraccion_oi_av;
   $old_value_rx_final_od_esf = $this->rx_final_od_esf;
   $old_value_rx_final_od_cil = $this->rx_final_od_cil;
   $old_value_rx_final_od_eje = $this->rx_final_od_eje;
   $old_value_rx_final_od_av = $this->rx_final_od_av;
   $old_value_rx_final_od_add = $this->rx_final_od_add;
   $old_value_rx_final_od_av1 = $this->rx_final_od_av1;
   $old_value_dp_od_1 = $this->dp_od_1;
   $old_value_dp_od = $this->dp_od;
   $old_value_rx_final_oi_esf = $this->rx_final_oi_esf;
   $old_value_rx_final_oi_cil = $this->rx_final_oi_cil;
   $old_value_rx_final_oi_eje = $this->rx_final_oi_eje;
   $old_value_rx_final_oi_av = $this->rx_final_oi_av;
   $old_value_rx_final_oi_add = $this->rx_final_oi_add;
   $old_value_rx_final_oi_av1 = $this->rx_final_oi_av1;
   $old_value_dp_oi_1 = $this->dp_oi_1;
   $old_value_dp_oi = $this->dp_oi;
   $old_value_rx_lc_od_esf = $this->rx_lc_od_esf;
   $old_value_rx_lc_od_cil = $this->rx_lc_od_cil;
   $old_value_rx_lc_od_eje = $this->rx_lc_od_eje;
   $old_value_rx_lc_oi_esf = $this->rx_lc_oi_esf;
   $old_value_rx_lc_oi_cil = $this->rx_lc_oi_cil;
   $old_value_rx_lc_oi_eje = $this->rx_lc_oi_eje;
   $old_value_enf_cie10 = $this->enf_cie10;
   $old_value_fecha_control = $this->fecha_control;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_rx_uso_od_esf = $this->rx_uso_od_esf;
   $unformatted_value_rx_uso_od_cil = $this->rx_uso_od_cil;
   $unformatted_value_rx_uso_od_eje = $this->rx_uso_od_eje;
   $unformatted_value_rx_uso_od_av = $this->rx_uso_od_av;
   $unformatted_value_rx_uso_od_add = $this->rx_uso_od_add;
   $unformatted_value_rx_uso_od_av1 = $this->rx_uso_od_av1;
   $unformatted_value_rx_uso_oi_esf = $this->rx_uso_oi_esf;
   $unformatted_value_rx_uso_oi_cil = $this->rx_uso_oi_cil;
   $unformatted_value_rx_uso_oi_eje = $this->rx_uso_oi_eje;
   $unformatted_value_rx_uso_oi_av = $this->rx_uso_oi_av;
   $unformatted_value_rx_uso_oi_add = $this->rx_uso_oi_add;
   $unformatted_value_rx_uso_oi_av1 = $this->rx_uso_oi_av1;
   $unformatted_value_av_sinrx_od_vl = $this->av_sinrx_od_vl;
   $unformatted_value_av_sinrx_od_vp = $this->av_sinrx_od_vp;
   $unformatted_value_av_sinrx_od_ph = $this->av_sinrx_od_ph;
   $unformatted_value_av_sinrx_oi_vl = $this->av_sinrx_oi_vl;
   $unformatted_value_av_sinrx_oi_vp = $this->av_sinrx_oi_vp;
   $unformatted_value_av_sinrx_oi_ph = $this->av_sinrx_oi_ph;
   $unformatted_value_refraccion_od_esf = $this->refraccion_od_esf;
   $unformatted_value_refraccion_od_cil = $this->refraccion_od_cil;
   $unformatted_value_refraccion_od_eje = $this->refraccion_od_eje;
   $unformatted_value_refraccion_od_av = $this->refraccion_od_av;
   $unformatted_value_refraccion_oi_esf = $this->refraccion_oi_esf;
   $unformatted_value_refraccion_oi_cil = $this->refraccion_oi_cil;
   $unformatted_value_refraccion_oi_eje = $this->refraccion_oi_eje;
   $unformatted_value_refraccion_oi_av = $this->refraccion_oi_av;
   $unformatted_value_rx_final_od_esf = $this->rx_final_od_esf;
   $unformatted_value_rx_final_od_cil = $this->rx_final_od_cil;
   $unformatted_value_rx_final_od_eje = $this->rx_final_od_eje;
   $unformatted_value_rx_final_od_av = $this->rx_final_od_av;
   $unformatted_value_rx_final_od_add = $this->rx_final_od_add;
   $unformatted_value_rx_final_od_av1 = $this->rx_final_od_av1;
   $unformatted_value_dp_od_1 = $this->dp_od_1;
   $unformatted_value_dp_od = $this->dp_od;
   $unformatted_value_rx_final_oi_esf = $this->rx_final_oi_esf;
   $unformatted_value_rx_final_oi_cil = $this->rx_final_oi_cil;
   $unformatted_value_rx_final_oi_eje = $this->rx_final_oi_eje;
   $unformatted_value_rx_final_oi_av = $this->rx_final_oi_av;
   $unformatted_value_rx_final_oi_add = $this->rx_final_oi_add;
   $unformatted_value_rx_final_oi_av1 = $this->rx_final_oi_av1;
   $unformatted_value_dp_oi_1 = $this->dp_oi_1;
   $unformatted_value_dp_oi = $this->dp_oi;
   $unformatted_value_rx_lc_od_esf = $this->rx_lc_od_esf;
   $unformatted_value_rx_lc_od_cil = $this->rx_lc_od_cil;
   $unformatted_value_rx_lc_od_eje = $this->rx_lc_od_eje;
   $unformatted_value_rx_lc_oi_esf = $this->rx_lc_oi_esf;
   $unformatted_value_rx_lc_oi_cil = $this->rx_lc_oi_cil;
   $unformatted_value_rx_lc_oi_eje = $this->rx_lc_oi_eje;
   $unformatted_value_enf_cie10 = $this->enf_cie10;
   $unformatted_value_fecha_control = $this->fecha_control;

   $nm_comando = "SELECT id_tipolente, tipo_lente FROM gs_list_opt_tipolente ORDER BY id_tipolente";

   $this->rx_uso_od_esf = $old_value_rx_uso_od_esf;
   $this->rx_uso_od_cil = $old_value_rx_uso_od_cil;
   $this->rx_uso_od_eje = $old_value_rx_uso_od_eje;
   $this->rx_uso_od_av = $old_value_rx_uso_od_av;
   $this->rx_uso_od_add = $old_value_rx_uso_od_add;
   $this->rx_uso_od_av1 = $old_value_rx_uso_od_av1;
   $this->rx_uso_oi_esf = $old_value_rx_uso_oi_esf;
   $this->rx_uso_oi_cil = $old_value_rx_uso_oi_cil;
   $this->rx_uso_oi_eje = $old_value_rx_uso_oi_eje;
   $this->rx_uso_oi_av = $old_value_rx_uso_oi_av;
   $this->rx_uso_oi_add = $old_value_rx_uso_oi_add;
   $this->rx_uso_oi_av1 = $old_value_rx_uso_oi_av1;
   $this->av_sinrx_od_vl = $old_value_av_sinrx_od_vl;
   $this->av_sinrx_od_vp = $old_value_av_sinrx_od_vp;
   $this->av_sinrx_od_ph = $old_value_av_sinrx_od_ph;
   $this->av_sinrx_oi_vl = $old_value_av_sinrx_oi_vl;
   $this->av_sinrx_oi_vp = $old_value_av_sinrx_oi_vp;
   $this->av_sinrx_oi_ph = $old_value_av_sinrx_oi_ph;
   $this->refraccion_od_esf = $old_value_refraccion_od_esf;
   $this->refraccion_od_cil = $old_value_refraccion_od_cil;
   $this->refraccion_od_eje = $old_value_refraccion_od_eje;
   $this->refraccion_od_av = $old_value_refraccion_od_av;
   $this->refraccion_oi_esf = $old_value_refraccion_oi_esf;
   $this->refraccion_oi_cil = $old_value_refraccion_oi_cil;
   $this->refraccion_oi_eje = $old_value_refraccion_oi_eje;
   $this->refraccion_oi_av = $old_value_refraccion_oi_av;
   $this->rx_final_od_esf = $old_value_rx_final_od_esf;
   $this->rx_final_od_cil = $old_value_rx_final_od_cil;
   $this->rx_final_od_eje = $old_value_rx_final_od_eje;
   $this->rx_final_od_av = $old_value_rx_final_od_av;
   $this->rx_final_od_add = $old_value_rx_final_od_add;
   $this->rx_final_od_av1 = $old_value_rx_final_od_av1;
   $this->dp_od_1 = $old_value_dp_od_1;
   $this->dp_od = $old_value_dp_od;
   $this->rx_final_oi_esf = $old_value_rx_final_oi_esf;
   $this->rx_final_oi_cil = $old_value_rx_final_oi_cil;
   $this->rx_final_oi_eje = $old_value_rx_final_oi_eje;
   $this->rx_final_oi_av = $old_value_rx_final_oi_av;
   $this->rx_final_oi_add = $old_value_rx_final_oi_add;
   $this->rx_final_oi_av1 = $old_value_rx_final_oi_av1;
   $this->dp_oi_1 = $old_value_dp_oi_1;
   $this->dp_oi = $old_value_dp_oi;
   $this->rx_lc_od_esf = $old_value_rx_lc_od_esf;
   $this->rx_lc_od_cil = $old_value_rx_lc_od_cil;
   $this->rx_lc_od_eje = $old_value_rx_lc_od_eje;
   $this->rx_lc_oi_esf = $old_value_rx_lc_oi_esf;
   $this->rx_lc_oi_cil = $old_value_rx_lc_oi_cil;
   $this->rx_lc_oi_eje = $old_value_rx_lc_oi_eje;
   $this->enf_cie10 = $old_value_enf_cie10;
   $this->fecha_control = $old_value_fecha_control;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_rx_uso_oi_tipo_lente'][] = $rs->fields[0];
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
   $rx_uso_oi_tipo_lente_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->rx_uso_oi_tipo_lente_1))
          {
              foreach ($this->rx_uso_oi_tipo_lente_1 as $tmp_rx_uso_oi_tipo_lente)
              {
                  if (trim($tmp_rx_uso_oi_tipo_lente) === trim($cadaselect[1])) { $rx_uso_oi_tipo_lente_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->rx_uso_oi_tipo_lente) === trim($cadaselect[1])) { $rx_uso_oi_tipo_lente_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="rx_uso_oi_tipo_lente" value="<?php echo $this->form_encode_input($rx_uso_oi_tipo_lente) . "\">" . $rx_uso_oi_tipo_lente_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_rx_uso_oi_tipo_lente();
   $x = 0 ; 
   $rx_uso_oi_tipo_lente_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->rx_uso_oi_tipo_lente_1))
          {
              foreach ($this->rx_uso_oi_tipo_lente_1 as $tmp_rx_uso_oi_tipo_lente)
              {
                  if (trim($tmp_rx_uso_oi_tipo_lente) === trim($cadaselect[1])) { $rx_uso_oi_tipo_lente_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->rx_uso_oi_tipo_lente) === trim($cadaselect[1])) { $rx_uso_oi_tipo_lente_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($rx_uso_oi_tipo_lente_look))
          {
              $rx_uso_oi_tipo_lente_look = $this->rx_uso_oi_tipo_lente;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_rx_uso_oi_tipo_lente\" class=\"css_rx_uso_oi_tipo_lente_line\" style=\"" .  $sStyleReadLab_rx_uso_oi_tipo_lente . "\">" . $this->form_format_readonly("rx_uso_oi_tipo_lente", $this->form_encode_input($rx_uso_oi_tipo_lente_look)) . "</span><span id=\"id_read_off_rx_uso_oi_tipo_lente\" class=\"css_read_off_rx_uso_oi_tipo_lente" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_rx_uso_oi_tipo_lente . "\">";
   echo " <span id=\"idAjaxSelect_rx_uso_oi_tipo_lente\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_rx_uso_oi_tipo_lente_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_rx_uso_oi_tipo_lente\" name=\"rx_uso_oi_tipo_lente\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_rx_uso_oi_tipo_lente'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->rx_uso_oi_tipo_lente) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->rx_uso_oi_tipo_lente)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_rx_uso_oi_tipo_lente_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_rx_uso_oi_tipo_lente_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_rx_uso_oi_tipo_lente_dumb = ('' == $sStyleHidden_rx_uso_oi_tipo_lente) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_rx_uso_oi_tipo_lente_dumb" style="<?php echo $sStyleHidden_rx_uso_oi_tipo_lente_dumb; ?>"></TD>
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
    if (!isset($this->nm_new_label['rx_uso_observaciones']))
    {
        $this->nm_new_label['rx_uso_observaciones'] = "Rx Uso Observaciones";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $rx_uso_observaciones = $this->rx_uso_observaciones;
   $sStyleHidden_rx_uso_observaciones = '';
   if (isset($this->nmgp_cmp_hidden['rx_uso_observaciones']) && $this->nmgp_cmp_hidden['rx_uso_observaciones'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['rx_uso_observaciones']);
       $sStyleHidden_rx_uso_observaciones = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_rx_uso_observaciones = 'display: none;';
   $sStyleReadInp_rx_uso_observaciones = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['rx_uso_observaciones']) && $this->nmgp_cmp_readonly['rx_uso_observaciones'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['rx_uso_observaciones']);
       $sStyleReadLab_rx_uso_observaciones = '';
       $sStyleReadInp_rx_uso_observaciones = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['rx_uso_observaciones']) && $this->nmgp_cmp_hidden['rx_uso_observaciones'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="rx_uso_observaciones" value="<?php echo $this->form_encode_input($rx_uso_observaciones) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_rx_uso_observaciones_line" id="hidden_field_data_rx_uso_observaciones" style="<?php echo $sStyleHidden_rx_uso_observaciones; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_rx_uso_observaciones_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_rx_uso_observaciones_label" style=""><span id="id_label_rx_uso_observaciones"><?php echo $this->nm_new_label['rx_uso_observaciones']; ?></span></span><br>
<?php
$rx_uso_observaciones_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($rx_uso_observaciones));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["rx_uso_observaciones"]) &&  $this->nmgp_cmp_readonly["rx_uso_observaciones"] == "on") { 

 ?>
<input type="hidden" name="rx_uso_observaciones" value="<?php echo $this->form_encode_input($rx_uso_observaciones) . "\">" . $rx_uso_observaciones_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_rx_uso_observaciones" class="sc-ui-readonly-rx_uso_observaciones css_rx_uso_observaciones_line" style="<?php echo $sStyleReadLab_rx_uso_observaciones; ?>"><?php echo $this->form_format_readonly("rx_uso_observaciones", $this->form_encode_input($rx_uso_observaciones_val)); ?></span><span id="id_read_off_rx_uso_observaciones" class="css_read_off_rx_uso_observaciones<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_rx_uso_observaciones; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_rx_uso_observaciones_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="rx_uso_observaciones" id="id_sc_field_rx_uso_observaciones" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $rx_uso_observaciones; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_rx_uso_observaciones_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_rx_uso_observaciones_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_rx_uso_observaciones_dumb = ('' == $sStyleHidden_rx_uso_observaciones) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_rx_uso_observaciones_dumb" style="<?php echo $sStyleHidden_rx_uso_observaciones_dumb; ?>"></TD>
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
    if (!isset($this->nm_new_label['av_sin_rx']))
    {
        $this->nm_new_label['av_sin_rx'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $av_sin_rx = $this->av_sin_rx;
   $sStyleHidden_av_sin_rx = '';
   if (isset($this->nmgp_cmp_hidden['av_sin_rx']) && $this->nmgp_cmp_hidden['av_sin_rx'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['av_sin_rx']);
       $sStyleHidden_av_sin_rx = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_av_sin_rx = 'display: none;';
   $sStyleReadInp_av_sin_rx = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['av_sin_rx']) && $this->nmgp_cmp_readonly['av_sin_rx'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['av_sin_rx']);
       $sStyleReadLab_av_sin_rx = '';
       $sStyleReadInp_av_sin_rx = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['av_sin_rx']) && $this->nmgp_cmp_hidden['av_sin_rx'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="av_sin_rx" value="<?php echo $this->form_encode_input($av_sin_rx) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_av_sin_rx_line" id="hidden_field_data_av_sin_rx" style="<?php echo $sStyleHidden_av_sin_rx; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_av_sin_rx_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_av_sin_rx_label" style=""><span id="id_label_av_sin_rx"><?php echo $this->nm_new_label['av_sin_rx']; ?></span></span><br><span id="id_read_on_av_sin_rx css_av_sin_rx_line" style="<?php echo $sStyleReadLab_av_sin_rx; ?>"><?php echo $fieldContent; ?></span><span id="id_read_off_av_sin_rx" class="css_read_off_av_sin_rx" style="<?php echo $sStyleReadInp_av_sin_rx; ?>"><span id="id_ajax_label_av_sin_rx"><?php echo $av_sin_rx?></span>
</span><input type="hidden" name="av_sin_rx" value="<?php echo $this->form_encode_input($av_sin_rx); ?>">
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_av_sin_rx_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_av_sin_rx_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_av_sin_rx_dumb = ('' == $sStyleHidden_av_sin_rx) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_av_sin_rx_dumb" style="<?php echo $sStyleHidden_av_sin_rx_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont">AV OJO DERECHO</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['av_20_5']))
    {
        $this->nm_new_label['av_20_5'] = "AV VL";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $av_20_5 = $this->av_20_5;
   $sStyleHidden_av_20_5 = '';
   if (isset($this->nmgp_cmp_hidden['av_20_5']) && $this->nmgp_cmp_hidden['av_20_5'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['av_20_5']);
       $sStyleHidden_av_20_5 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_av_20_5 = 'display: none;';
   $sStyleReadInp_av_20_5 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['av_20_5']) && $this->nmgp_cmp_readonly['av_20_5'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['av_20_5']);
       $sStyleReadLab_av_20_5 = '';
       $sStyleReadInp_av_20_5 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['av_20_5']) && $this->nmgp_cmp_hidden['av_20_5'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="av_20_5" value="<?php echo $this->form_encode_input($av_20_5) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_av_20_5_line" id="hidden_field_data_av_20_5" style="<?php echo $sStyleHidden_av_20_5; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_av_20_5_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_av_20_5_label" style=""><span id="id_label_av_20_5"><?php echo $this->nm_new_label['av_20_5']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["av_20_5"]) &&  $this->nmgp_cmp_readonly["av_20_5"] == "on") { 

 ?>
<input type="hidden" name="av_20_5" value="<?php echo $this->form_encode_input($av_20_5) . "\">" . $av_20_5 . ""; ?>
<?php } else { ?>
<span id="id_read_on_av_20_5" class="sc-ui-readonly-av_20_5 css_av_20_5_line" style="<?php echo $sStyleReadLab_av_20_5; ?>"><?php echo $this->form_format_readonly("av_20_5", $this->form_encode_input($this->av_20_5)); ?></span><span id="id_read_off_av_20_5" class="css_read_off_av_20_5<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_av_20_5; ?>">
 <input class="sc-js-input scFormObjectOdd css_av_20_5_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_av_20_5" type=text name="av_20_5" value="<?php echo $this->form_encode_input($av_20_5) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=3"; } ?> maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_av_20_5_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_av_20_5_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['av_sinrx_od_vl']))
    {
        $this->nm_new_label['av_sinrx_od_vl'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $av_sinrx_od_vl = $this->av_sinrx_od_vl;
   $sStyleHidden_av_sinrx_od_vl = '';
   if (isset($this->nmgp_cmp_hidden['av_sinrx_od_vl']) && $this->nmgp_cmp_hidden['av_sinrx_od_vl'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['av_sinrx_od_vl']);
       $sStyleHidden_av_sinrx_od_vl = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_av_sinrx_od_vl = 'display: none;';
   $sStyleReadInp_av_sinrx_od_vl = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['av_sinrx_od_vl']) && $this->nmgp_cmp_readonly['av_sinrx_od_vl'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['av_sinrx_od_vl']);
       $sStyleReadLab_av_sinrx_od_vl = '';
       $sStyleReadInp_av_sinrx_od_vl = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['av_sinrx_od_vl']) && $this->nmgp_cmp_hidden['av_sinrx_od_vl'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="av_sinrx_od_vl" value="<?php echo $this->form_encode_input($av_sinrx_od_vl) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_av_sinrx_od_vl_line" id="hidden_field_data_av_sinrx_od_vl" style="<?php echo $sStyleHidden_av_sinrx_od_vl; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_av_sinrx_od_vl_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_av_sinrx_od_vl_label" style=""><span id="id_label_av_sinrx_od_vl"><?php echo $this->nm_new_label['av_sinrx_od_vl']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["av_sinrx_od_vl"]) &&  $this->nmgp_cmp_readonly["av_sinrx_od_vl"] == "on") { 

 ?>
<input type="hidden" name="av_sinrx_od_vl" value="<?php echo $this->form_encode_input($av_sinrx_od_vl) . "\">" . $av_sinrx_od_vl . ""; ?>
<?php } else { ?>
<span id="id_read_on_av_sinrx_od_vl" class="sc-ui-readonly-av_sinrx_od_vl css_av_sinrx_od_vl_line" style="<?php echo $sStyleReadLab_av_sinrx_od_vl; ?>"><?php echo $this->form_format_readonly("av_sinrx_od_vl", $this->form_encode_input($this->av_sinrx_od_vl)); ?></span><span id="id_read_off_av_sinrx_od_vl" class="css_read_off_av_sinrx_od_vl<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_av_sinrx_od_vl; ?>">
 <input class="sc-js-input scFormObjectOdd css_av_sinrx_od_vl_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_av_sinrx_od_vl" type=text name="av_sinrx_od_vl" value="<?php echo $this->form_encode_input($av_sinrx_od_vl) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['av_sinrx_od_vl']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['av_sinrx_od_vl']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['av_sinrx_od_vl']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_av_sinrx_od_vl_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_av_sinrx_od_vl_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['av_20_6']))
    {
        $this->nm_new_label['av_20_6'] = "AV VP";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $av_20_6 = $this->av_20_6;
   $sStyleHidden_av_20_6 = '';
   if (isset($this->nmgp_cmp_hidden['av_20_6']) && $this->nmgp_cmp_hidden['av_20_6'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['av_20_6']);
       $sStyleHidden_av_20_6 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_av_20_6 = 'display: none;';
   $sStyleReadInp_av_20_6 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['av_20_6']) && $this->nmgp_cmp_readonly['av_20_6'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['av_20_6']);
       $sStyleReadLab_av_20_6 = '';
       $sStyleReadInp_av_20_6 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['av_20_6']) && $this->nmgp_cmp_hidden['av_20_6'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="av_20_6" value="<?php echo $this->form_encode_input($av_20_6) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_av_20_6_line" id="hidden_field_data_av_20_6" style="<?php echo $sStyleHidden_av_20_6; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_av_20_6_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_av_20_6_label" style=""><span id="id_label_av_20_6"><?php echo $this->nm_new_label['av_20_6']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["av_20_6"]) &&  $this->nmgp_cmp_readonly["av_20_6"] == "on") { 

 ?>
<input type="hidden" name="av_20_6" value="<?php echo $this->form_encode_input($av_20_6) . "\">" . $av_20_6 . ""; ?>
<?php } else { ?>
<span id="id_read_on_av_20_6" class="sc-ui-readonly-av_20_6 css_av_20_6_line" style="<?php echo $sStyleReadLab_av_20_6; ?>"><?php echo $this->form_format_readonly("av_20_6", $this->form_encode_input($this->av_20_6)); ?></span><span id="id_read_off_av_20_6" class="css_read_off_av_20_6<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_av_20_6; ?>">
 <input class="sc-js-input scFormObjectOdd css_av_20_6_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_av_20_6" type=text name="av_20_6" value="<?php echo $this->form_encode_input($av_20_6) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_av_20_6_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_av_20_6_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['av_sinrx_od_vp']))
    {
        $this->nm_new_label['av_sinrx_od_vp'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $av_sinrx_od_vp = $this->av_sinrx_od_vp;
   $sStyleHidden_av_sinrx_od_vp = '';
   if (isset($this->nmgp_cmp_hidden['av_sinrx_od_vp']) && $this->nmgp_cmp_hidden['av_sinrx_od_vp'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['av_sinrx_od_vp']);
       $sStyleHidden_av_sinrx_od_vp = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_av_sinrx_od_vp = 'display: none;';
   $sStyleReadInp_av_sinrx_od_vp = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['av_sinrx_od_vp']) && $this->nmgp_cmp_readonly['av_sinrx_od_vp'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['av_sinrx_od_vp']);
       $sStyleReadLab_av_sinrx_od_vp = '';
       $sStyleReadInp_av_sinrx_od_vp = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['av_sinrx_od_vp']) && $this->nmgp_cmp_hidden['av_sinrx_od_vp'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="av_sinrx_od_vp" value="<?php echo $this->form_encode_input($av_sinrx_od_vp) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_av_sinrx_od_vp_line" id="hidden_field_data_av_sinrx_od_vp" style="<?php echo $sStyleHidden_av_sinrx_od_vp; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_av_sinrx_od_vp_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_av_sinrx_od_vp_label" style=""><span id="id_label_av_sinrx_od_vp"><?php echo $this->nm_new_label['av_sinrx_od_vp']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["av_sinrx_od_vp"]) &&  $this->nmgp_cmp_readonly["av_sinrx_od_vp"] == "on") { 

 ?>
<input type="hidden" name="av_sinrx_od_vp" value="<?php echo $this->form_encode_input($av_sinrx_od_vp) . "\">" . $av_sinrx_od_vp . ""; ?>
<?php } else { ?>
<span id="id_read_on_av_sinrx_od_vp" class="sc-ui-readonly-av_sinrx_od_vp css_av_sinrx_od_vp_line" style="<?php echo $sStyleReadLab_av_sinrx_od_vp; ?>"><?php echo $this->form_format_readonly("av_sinrx_od_vp", $this->form_encode_input($this->av_sinrx_od_vp)); ?></span><span id="id_read_off_av_sinrx_od_vp" class="css_read_off_av_sinrx_od_vp<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_av_sinrx_od_vp; ?>">
 <input class="sc-js-input scFormObjectOdd css_av_sinrx_od_vp_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_av_sinrx_od_vp" type=text name="av_sinrx_od_vp" value="<?php echo $this->form_encode_input($av_sinrx_od_vp) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['av_sinrx_od_vp']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['av_sinrx_od_vp']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['av_sinrx_od_vp']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_av_sinrx_od_vp_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_av_sinrx_od_vp_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['av_20_7']))
    {
        $this->nm_new_label['av_20_7'] = "AV PH";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $av_20_7 = $this->av_20_7;
   $sStyleHidden_av_20_7 = '';
   if (isset($this->nmgp_cmp_hidden['av_20_7']) && $this->nmgp_cmp_hidden['av_20_7'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['av_20_7']);
       $sStyleHidden_av_20_7 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_av_20_7 = 'display: none;';
   $sStyleReadInp_av_20_7 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['av_20_7']) && $this->nmgp_cmp_readonly['av_20_7'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['av_20_7']);
       $sStyleReadLab_av_20_7 = '';
       $sStyleReadInp_av_20_7 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['av_20_7']) && $this->nmgp_cmp_hidden['av_20_7'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="av_20_7" value="<?php echo $this->form_encode_input($av_20_7) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_av_20_7_line" id="hidden_field_data_av_20_7" style="<?php echo $sStyleHidden_av_20_7; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_av_20_7_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_av_20_7_label" style=""><span id="id_label_av_20_7"><?php echo $this->nm_new_label['av_20_7']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["av_20_7"]) &&  $this->nmgp_cmp_readonly["av_20_7"] == "on") { 

 ?>
<input type="hidden" name="av_20_7" value="<?php echo $this->form_encode_input($av_20_7) . "\">" . $av_20_7 . ""; ?>
<?php } else { ?>
<span id="id_read_on_av_20_7" class="sc-ui-readonly-av_20_7 css_av_20_7_line" style="<?php echo $sStyleReadLab_av_20_7; ?>"><?php echo $this->form_format_readonly("av_20_7", $this->form_encode_input($this->av_20_7)); ?></span><span id="id_read_off_av_20_7" class="css_read_off_av_20_7<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_av_20_7; ?>">
 <input class="sc-js-input scFormObjectOdd css_av_20_7_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_av_20_7" type=text name="av_20_7" value="<?php echo $this->form_encode_input($av_20_7) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_av_20_7_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_av_20_7_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['av_sinrx_od_ph']))
    {
        $this->nm_new_label['av_sinrx_od_ph'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $av_sinrx_od_ph = $this->av_sinrx_od_ph;
   $sStyleHidden_av_sinrx_od_ph = '';
   if (isset($this->nmgp_cmp_hidden['av_sinrx_od_ph']) && $this->nmgp_cmp_hidden['av_sinrx_od_ph'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['av_sinrx_od_ph']);
       $sStyleHidden_av_sinrx_od_ph = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_av_sinrx_od_ph = 'display: none;';
   $sStyleReadInp_av_sinrx_od_ph = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['av_sinrx_od_ph']) && $this->nmgp_cmp_readonly['av_sinrx_od_ph'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['av_sinrx_od_ph']);
       $sStyleReadLab_av_sinrx_od_ph = '';
       $sStyleReadInp_av_sinrx_od_ph = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['av_sinrx_od_ph']) && $this->nmgp_cmp_hidden['av_sinrx_od_ph'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="av_sinrx_od_ph" value="<?php echo $this->form_encode_input($av_sinrx_od_ph) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_av_sinrx_od_ph_line" id="hidden_field_data_av_sinrx_od_ph" style="<?php echo $sStyleHidden_av_sinrx_od_ph; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_av_sinrx_od_ph_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_av_sinrx_od_ph_label" style=""><span id="id_label_av_sinrx_od_ph"><?php echo $this->nm_new_label['av_sinrx_od_ph']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["av_sinrx_od_ph"]) &&  $this->nmgp_cmp_readonly["av_sinrx_od_ph"] == "on") { 

 ?>
<input type="hidden" name="av_sinrx_od_ph" value="<?php echo $this->form_encode_input($av_sinrx_od_ph) . "\">" . $av_sinrx_od_ph . ""; ?>
<?php } else { ?>
<span id="id_read_on_av_sinrx_od_ph" class="sc-ui-readonly-av_sinrx_od_ph css_av_sinrx_od_ph_line" style="<?php echo $sStyleReadLab_av_sinrx_od_ph; ?>"><?php echo $this->form_format_readonly("av_sinrx_od_ph", $this->form_encode_input($this->av_sinrx_od_ph)); ?></span><span id="id_read_off_av_sinrx_od_ph" class="css_read_off_av_sinrx_od_ph<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_av_sinrx_od_ph; ?>">
 <input class="sc-js-input scFormObjectOdd css_av_sinrx_od_ph_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_av_sinrx_od_ph" type=text name="av_sinrx_od_ph" value="<?php echo $this->form_encode_input($av_sinrx_od_ph) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['av_sinrx_od_ph']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['av_sinrx_od_ph']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['av_sinrx_od_ph']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_av_sinrx_od_ph_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_av_sinrx_od_ph_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_av_sinrx_od_ph_dumb = ('' == $sStyleHidden_av_sinrx_od_ph) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_av_sinrx_od_ph_dumb" style="<?php echo $sStyleHidden_av_sinrx_od_ph_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['av_sinrx_od_examen_externo']))
    {
        $this->nm_new_label['av_sinrx_od_examen_externo'] = "EXAMEN EXTERNO OD";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $av_sinrx_od_examen_externo = $this->av_sinrx_od_examen_externo;
   $sStyleHidden_av_sinrx_od_examen_externo = '';
   if (isset($this->nmgp_cmp_hidden['av_sinrx_od_examen_externo']) && $this->nmgp_cmp_hidden['av_sinrx_od_examen_externo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['av_sinrx_od_examen_externo']);
       $sStyleHidden_av_sinrx_od_examen_externo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_av_sinrx_od_examen_externo = 'display: none;';
   $sStyleReadInp_av_sinrx_od_examen_externo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['av_sinrx_od_examen_externo']) && $this->nmgp_cmp_readonly['av_sinrx_od_examen_externo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['av_sinrx_od_examen_externo']);
       $sStyleReadLab_av_sinrx_od_examen_externo = '';
       $sStyleReadInp_av_sinrx_od_examen_externo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['av_sinrx_od_examen_externo']) && $this->nmgp_cmp_hidden['av_sinrx_od_examen_externo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="av_sinrx_od_examen_externo" value="<?php echo $this->form_encode_input($av_sinrx_od_examen_externo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_av_sinrx_od_examen_externo_line" id="hidden_field_data_av_sinrx_od_examen_externo" style="<?php echo $sStyleHidden_av_sinrx_od_examen_externo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_av_sinrx_od_examen_externo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_av_sinrx_od_examen_externo_label" style=""><span id="id_label_av_sinrx_od_examen_externo"><?php echo $this->nm_new_label['av_sinrx_od_examen_externo']; ?></span></span><br>
<?php
$av_sinrx_od_examen_externo_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($av_sinrx_od_examen_externo));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["av_sinrx_od_examen_externo"]) &&  $this->nmgp_cmp_readonly["av_sinrx_od_examen_externo"] == "on") { 

 ?>
<input type="hidden" name="av_sinrx_od_examen_externo" value="<?php echo $this->form_encode_input($av_sinrx_od_examen_externo) . "\">" . $av_sinrx_od_examen_externo_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_av_sinrx_od_examen_externo" class="sc-ui-readonly-av_sinrx_od_examen_externo css_av_sinrx_od_examen_externo_line" style="<?php echo $sStyleReadLab_av_sinrx_od_examen_externo; ?>"><?php echo $this->form_format_readonly("av_sinrx_od_examen_externo", $this->form_encode_input($av_sinrx_od_examen_externo_val)); ?></span><span id="id_read_off_av_sinrx_od_examen_externo" class="css_read_off_av_sinrx_od_examen_externo<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_av_sinrx_od_examen_externo; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_av_sinrx_od_examen_externo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="av_sinrx_od_examen_externo" id="id_sc_field_av_sinrx_od_examen_externo" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $av_sinrx_od_examen_externo; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_av_sinrx_od_examen_externo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_av_sinrx_od_examen_externo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_av_sinrx_od_examen_externo_dumb = ('' == $sStyleHidden_av_sinrx_od_examen_externo) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_av_sinrx_od_examen_externo_dumb" style="<?php echo $sStyleHidden_av_sinrx_od_examen_externo_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont">AV OJO IZQUIERDO</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['av_20_8']))
    {
        $this->nm_new_label['av_20_8'] = "AV VL";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $av_20_8 = $this->av_20_8;
   $sStyleHidden_av_20_8 = '';
   if (isset($this->nmgp_cmp_hidden['av_20_8']) && $this->nmgp_cmp_hidden['av_20_8'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['av_20_8']);
       $sStyleHidden_av_20_8 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_av_20_8 = 'display: none;';
   $sStyleReadInp_av_20_8 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['av_20_8']) && $this->nmgp_cmp_readonly['av_20_8'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['av_20_8']);
       $sStyleReadLab_av_20_8 = '';
       $sStyleReadInp_av_20_8 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['av_20_8']) && $this->nmgp_cmp_hidden['av_20_8'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="av_20_8" value="<?php echo $this->form_encode_input($av_20_8) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_av_20_8_line" id="hidden_field_data_av_20_8" style="<?php echo $sStyleHidden_av_20_8; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_av_20_8_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_av_20_8_label" style=""><span id="id_label_av_20_8"><?php echo $this->nm_new_label['av_20_8']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["av_20_8"]) &&  $this->nmgp_cmp_readonly["av_20_8"] == "on") { 

 ?>
<input type="hidden" name="av_20_8" value="<?php echo $this->form_encode_input($av_20_8) . "\">" . $av_20_8 . ""; ?>
<?php } else { ?>
<span id="id_read_on_av_20_8" class="sc-ui-readonly-av_20_8 css_av_20_8_line" style="<?php echo $sStyleReadLab_av_20_8; ?>"><?php echo $this->form_format_readonly("av_20_8", $this->form_encode_input($this->av_20_8)); ?></span><span id="id_read_off_av_20_8" class="css_read_off_av_20_8<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_av_20_8; ?>">
 <input class="sc-js-input scFormObjectOdd css_av_20_8_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_av_20_8" type=text name="av_20_8" value="<?php echo $this->form_encode_input($av_20_8) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_av_20_8_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_av_20_8_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['av_sinrx_oi_vl']))
    {
        $this->nm_new_label['av_sinrx_oi_vl'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $av_sinrx_oi_vl = $this->av_sinrx_oi_vl;
   $sStyleHidden_av_sinrx_oi_vl = '';
   if (isset($this->nmgp_cmp_hidden['av_sinrx_oi_vl']) && $this->nmgp_cmp_hidden['av_sinrx_oi_vl'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['av_sinrx_oi_vl']);
       $sStyleHidden_av_sinrx_oi_vl = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_av_sinrx_oi_vl = 'display: none;';
   $sStyleReadInp_av_sinrx_oi_vl = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['av_sinrx_oi_vl']) && $this->nmgp_cmp_readonly['av_sinrx_oi_vl'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['av_sinrx_oi_vl']);
       $sStyleReadLab_av_sinrx_oi_vl = '';
       $sStyleReadInp_av_sinrx_oi_vl = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['av_sinrx_oi_vl']) && $this->nmgp_cmp_hidden['av_sinrx_oi_vl'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="av_sinrx_oi_vl" value="<?php echo $this->form_encode_input($av_sinrx_oi_vl) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_av_sinrx_oi_vl_line" id="hidden_field_data_av_sinrx_oi_vl" style="<?php echo $sStyleHidden_av_sinrx_oi_vl; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_av_sinrx_oi_vl_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_av_sinrx_oi_vl_label" style=""><span id="id_label_av_sinrx_oi_vl"><?php echo $this->nm_new_label['av_sinrx_oi_vl']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["av_sinrx_oi_vl"]) &&  $this->nmgp_cmp_readonly["av_sinrx_oi_vl"] == "on") { 

 ?>
<input type="hidden" name="av_sinrx_oi_vl" value="<?php echo $this->form_encode_input($av_sinrx_oi_vl) . "\">" . $av_sinrx_oi_vl . ""; ?>
<?php } else { ?>
<span id="id_read_on_av_sinrx_oi_vl" class="sc-ui-readonly-av_sinrx_oi_vl css_av_sinrx_oi_vl_line" style="<?php echo $sStyleReadLab_av_sinrx_oi_vl; ?>"><?php echo $this->form_format_readonly("av_sinrx_oi_vl", $this->form_encode_input($this->av_sinrx_oi_vl)); ?></span><span id="id_read_off_av_sinrx_oi_vl" class="css_read_off_av_sinrx_oi_vl<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_av_sinrx_oi_vl; ?>">
 <input class="sc-js-input scFormObjectOdd css_av_sinrx_oi_vl_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_av_sinrx_oi_vl" type=text name="av_sinrx_oi_vl" value="<?php echo $this->form_encode_input($av_sinrx_oi_vl) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['av_sinrx_oi_vl']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['av_sinrx_oi_vl']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['av_sinrx_oi_vl']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_av_sinrx_oi_vl_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_av_sinrx_oi_vl_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['av_20_9']))
    {
        $this->nm_new_label['av_20_9'] = "AV VP";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $av_20_9 = $this->av_20_9;
   $sStyleHidden_av_20_9 = '';
   if (isset($this->nmgp_cmp_hidden['av_20_9']) && $this->nmgp_cmp_hidden['av_20_9'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['av_20_9']);
       $sStyleHidden_av_20_9 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_av_20_9 = 'display: none;';
   $sStyleReadInp_av_20_9 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['av_20_9']) && $this->nmgp_cmp_readonly['av_20_9'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['av_20_9']);
       $sStyleReadLab_av_20_9 = '';
       $sStyleReadInp_av_20_9 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['av_20_9']) && $this->nmgp_cmp_hidden['av_20_9'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="av_20_9" value="<?php echo $this->form_encode_input($av_20_9) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_av_20_9_line" id="hidden_field_data_av_20_9" style="<?php echo $sStyleHidden_av_20_9; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_av_20_9_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_av_20_9_label" style=""><span id="id_label_av_20_9"><?php echo $this->nm_new_label['av_20_9']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["av_20_9"]) &&  $this->nmgp_cmp_readonly["av_20_9"] == "on") { 

 ?>
<input type="hidden" name="av_20_9" value="<?php echo $this->form_encode_input($av_20_9) . "\">" . $av_20_9 . ""; ?>
<?php } else { ?>
<span id="id_read_on_av_20_9" class="sc-ui-readonly-av_20_9 css_av_20_9_line" style="<?php echo $sStyleReadLab_av_20_9; ?>"><?php echo $this->form_format_readonly("av_20_9", $this->form_encode_input($this->av_20_9)); ?></span><span id="id_read_off_av_20_9" class="css_read_off_av_20_9<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_av_20_9; ?>">
 <input class="sc-js-input scFormObjectOdd css_av_20_9_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_av_20_9" type=text name="av_20_9" value="<?php echo $this->form_encode_input($av_20_9) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_av_20_9_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_av_20_9_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['av_sinrx_oi_vp']))
    {
        $this->nm_new_label['av_sinrx_oi_vp'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $av_sinrx_oi_vp = $this->av_sinrx_oi_vp;
   $sStyleHidden_av_sinrx_oi_vp = '';
   if (isset($this->nmgp_cmp_hidden['av_sinrx_oi_vp']) && $this->nmgp_cmp_hidden['av_sinrx_oi_vp'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['av_sinrx_oi_vp']);
       $sStyleHidden_av_sinrx_oi_vp = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_av_sinrx_oi_vp = 'display: none;';
   $sStyleReadInp_av_sinrx_oi_vp = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['av_sinrx_oi_vp']) && $this->nmgp_cmp_readonly['av_sinrx_oi_vp'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['av_sinrx_oi_vp']);
       $sStyleReadLab_av_sinrx_oi_vp = '';
       $sStyleReadInp_av_sinrx_oi_vp = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['av_sinrx_oi_vp']) && $this->nmgp_cmp_hidden['av_sinrx_oi_vp'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="av_sinrx_oi_vp" value="<?php echo $this->form_encode_input($av_sinrx_oi_vp) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_av_sinrx_oi_vp_line" id="hidden_field_data_av_sinrx_oi_vp" style="<?php echo $sStyleHidden_av_sinrx_oi_vp; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_av_sinrx_oi_vp_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_av_sinrx_oi_vp_label" style=""><span id="id_label_av_sinrx_oi_vp"><?php echo $this->nm_new_label['av_sinrx_oi_vp']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["av_sinrx_oi_vp"]) &&  $this->nmgp_cmp_readonly["av_sinrx_oi_vp"] == "on") { 

 ?>
<input type="hidden" name="av_sinrx_oi_vp" value="<?php echo $this->form_encode_input($av_sinrx_oi_vp) . "\">" . $av_sinrx_oi_vp . ""; ?>
<?php } else { ?>
<span id="id_read_on_av_sinrx_oi_vp" class="sc-ui-readonly-av_sinrx_oi_vp css_av_sinrx_oi_vp_line" style="<?php echo $sStyleReadLab_av_sinrx_oi_vp; ?>"><?php echo $this->form_format_readonly("av_sinrx_oi_vp", $this->form_encode_input($this->av_sinrx_oi_vp)); ?></span><span id="id_read_off_av_sinrx_oi_vp" class="css_read_off_av_sinrx_oi_vp<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_av_sinrx_oi_vp; ?>">
 <input class="sc-js-input scFormObjectOdd css_av_sinrx_oi_vp_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_av_sinrx_oi_vp" type=text name="av_sinrx_oi_vp" value="<?php echo $this->form_encode_input($av_sinrx_oi_vp) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['av_sinrx_oi_vp']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['av_sinrx_oi_vp']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['av_sinrx_oi_vp']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_av_sinrx_oi_vp_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_av_sinrx_oi_vp_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['av_20_10']))
    {
        $this->nm_new_label['av_20_10'] = "AV PH";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $av_20_10 = $this->av_20_10;
   $sStyleHidden_av_20_10 = '';
   if (isset($this->nmgp_cmp_hidden['av_20_10']) && $this->nmgp_cmp_hidden['av_20_10'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['av_20_10']);
       $sStyleHidden_av_20_10 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_av_20_10 = 'display: none;';
   $sStyleReadInp_av_20_10 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['av_20_10']) && $this->nmgp_cmp_readonly['av_20_10'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['av_20_10']);
       $sStyleReadLab_av_20_10 = '';
       $sStyleReadInp_av_20_10 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['av_20_10']) && $this->nmgp_cmp_hidden['av_20_10'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="av_20_10" value="<?php echo $this->form_encode_input($av_20_10) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_av_20_10_line" id="hidden_field_data_av_20_10" style="<?php echo $sStyleHidden_av_20_10; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_av_20_10_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_av_20_10_label" style=""><span id="id_label_av_20_10"><?php echo $this->nm_new_label['av_20_10']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["av_20_10"]) &&  $this->nmgp_cmp_readonly["av_20_10"] == "on") { 

 ?>
<input type="hidden" name="av_20_10" value="<?php echo $this->form_encode_input($av_20_10) . "\">" . $av_20_10 . ""; ?>
<?php } else { ?>
<span id="id_read_on_av_20_10" class="sc-ui-readonly-av_20_10 css_av_20_10_line" style="<?php echo $sStyleReadLab_av_20_10; ?>"><?php echo $this->form_format_readonly("av_20_10", $this->form_encode_input($this->av_20_10)); ?></span><span id="id_read_off_av_20_10" class="css_read_off_av_20_10<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_av_20_10; ?>">
 <input class="sc-js-input scFormObjectOdd css_av_20_10_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_av_20_10" type=text name="av_20_10" value="<?php echo $this->form_encode_input($av_20_10) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_av_20_10_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_av_20_10_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['av_sinrx_oi_ph']))
    {
        $this->nm_new_label['av_sinrx_oi_ph'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $av_sinrx_oi_ph = $this->av_sinrx_oi_ph;
   $sStyleHidden_av_sinrx_oi_ph = '';
   if (isset($this->nmgp_cmp_hidden['av_sinrx_oi_ph']) && $this->nmgp_cmp_hidden['av_sinrx_oi_ph'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['av_sinrx_oi_ph']);
       $sStyleHidden_av_sinrx_oi_ph = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_av_sinrx_oi_ph = 'display: none;';
   $sStyleReadInp_av_sinrx_oi_ph = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['av_sinrx_oi_ph']) && $this->nmgp_cmp_readonly['av_sinrx_oi_ph'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['av_sinrx_oi_ph']);
       $sStyleReadLab_av_sinrx_oi_ph = '';
       $sStyleReadInp_av_sinrx_oi_ph = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['av_sinrx_oi_ph']) && $this->nmgp_cmp_hidden['av_sinrx_oi_ph'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="av_sinrx_oi_ph" value="<?php echo $this->form_encode_input($av_sinrx_oi_ph) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_av_sinrx_oi_ph_line" id="hidden_field_data_av_sinrx_oi_ph" style="<?php echo $sStyleHidden_av_sinrx_oi_ph; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_av_sinrx_oi_ph_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_av_sinrx_oi_ph_label" style=""><span id="id_label_av_sinrx_oi_ph"><?php echo $this->nm_new_label['av_sinrx_oi_ph']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["av_sinrx_oi_ph"]) &&  $this->nmgp_cmp_readonly["av_sinrx_oi_ph"] == "on") { 

 ?>
<input type="hidden" name="av_sinrx_oi_ph" value="<?php echo $this->form_encode_input($av_sinrx_oi_ph) . "\">" . $av_sinrx_oi_ph . ""; ?>
<?php } else { ?>
<span id="id_read_on_av_sinrx_oi_ph" class="sc-ui-readonly-av_sinrx_oi_ph css_av_sinrx_oi_ph_line" style="<?php echo $sStyleReadLab_av_sinrx_oi_ph; ?>"><?php echo $this->form_format_readonly("av_sinrx_oi_ph", $this->form_encode_input($this->av_sinrx_oi_ph)); ?></span><span id="id_read_off_av_sinrx_oi_ph" class="css_read_off_av_sinrx_oi_ph<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_av_sinrx_oi_ph; ?>">
 <input class="sc-js-input scFormObjectOdd css_av_sinrx_oi_ph_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_av_sinrx_oi_ph" type=text name="av_sinrx_oi_ph" value="<?php echo $this->form_encode_input($av_sinrx_oi_ph) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['av_sinrx_oi_ph']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['av_sinrx_oi_ph']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['av_sinrx_oi_ph']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_av_sinrx_oi_ph_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_av_sinrx_oi_ph_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_av_sinrx_oi_ph_dumb = ('' == $sStyleHidden_av_sinrx_oi_ph) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_av_sinrx_oi_ph_dumb" style="<?php echo $sStyleHidden_av_sinrx_oi_ph_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['av_sinrx_oi_examen_externo']))
    {
        $this->nm_new_label['av_sinrx_oi_examen_externo'] = "EXAMEN EXTERNO OI";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $av_sinrx_oi_examen_externo = $this->av_sinrx_oi_examen_externo;
   $sStyleHidden_av_sinrx_oi_examen_externo = '';
   if (isset($this->nmgp_cmp_hidden['av_sinrx_oi_examen_externo']) && $this->nmgp_cmp_hidden['av_sinrx_oi_examen_externo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['av_sinrx_oi_examen_externo']);
       $sStyleHidden_av_sinrx_oi_examen_externo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_av_sinrx_oi_examen_externo = 'display: none;';
   $sStyleReadInp_av_sinrx_oi_examen_externo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['av_sinrx_oi_examen_externo']) && $this->nmgp_cmp_readonly['av_sinrx_oi_examen_externo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['av_sinrx_oi_examen_externo']);
       $sStyleReadLab_av_sinrx_oi_examen_externo = '';
       $sStyleReadInp_av_sinrx_oi_examen_externo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['av_sinrx_oi_examen_externo']) && $this->nmgp_cmp_hidden['av_sinrx_oi_examen_externo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="av_sinrx_oi_examen_externo" value="<?php echo $this->form_encode_input($av_sinrx_oi_examen_externo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_av_sinrx_oi_examen_externo_line" id="hidden_field_data_av_sinrx_oi_examen_externo" style="<?php echo $sStyleHidden_av_sinrx_oi_examen_externo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_av_sinrx_oi_examen_externo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_av_sinrx_oi_examen_externo_label" style=""><span id="id_label_av_sinrx_oi_examen_externo"><?php echo $this->nm_new_label['av_sinrx_oi_examen_externo']; ?></span></span><br>
<?php
$av_sinrx_oi_examen_externo_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($av_sinrx_oi_examen_externo));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["av_sinrx_oi_examen_externo"]) &&  $this->nmgp_cmp_readonly["av_sinrx_oi_examen_externo"] == "on") { 

 ?>
<input type="hidden" name="av_sinrx_oi_examen_externo" value="<?php echo $this->form_encode_input($av_sinrx_oi_examen_externo) . "\">" . $av_sinrx_oi_examen_externo_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_av_sinrx_oi_examen_externo" class="sc-ui-readonly-av_sinrx_oi_examen_externo css_av_sinrx_oi_examen_externo_line" style="<?php echo $sStyleReadLab_av_sinrx_oi_examen_externo; ?>"><?php echo $this->form_format_readonly("av_sinrx_oi_examen_externo", $this->form_encode_input($av_sinrx_oi_examen_externo_val)); ?></span><span id="id_read_off_av_sinrx_oi_examen_externo" class="css_read_off_av_sinrx_oi_examen_externo<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_av_sinrx_oi_examen_externo; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_av_sinrx_oi_examen_externo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="av_sinrx_oi_examen_externo" id="id_sc_field_av_sinrx_oi_examen_externo" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $av_sinrx_oi_examen_externo; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_av_sinrx_oi_examen_externo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_av_sinrx_oi_examen_externo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_av_sinrx_oi_examen_externo_dumb = ('' == $sStyleHidden_av_sinrx_oi_examen_externo) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_av_sinrx_oi_examen_externo_dumb" style="<?php echo $sStyleHidden_av_sinrx_oi_examen_externo_dumb; ?>"></TD>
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
    if (!isset($this->nm_new_label['av_sinrx_observaciones']))
    {
        $this->nm_new_label['av_sinrx_observaciones'] = "Observaciones AV sin RX";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $av_sinrx_observaciones = $this->av_sinrx_observaciones;
   $sStyleHidden_av_sinrx_observaciones = '';
   if (isset($this->nmgp_cmp_hidden['av_sinrx_observaciones']) && $this->nmgp_cmp_hidden['av_sinrx_observaciones'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['av_sinrx_observaciones']);
       $sStyleHidden_av_sinrx_observaciones = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_av_sinrx_observaciones = 'display: none;';
   $sStyleReadInp_av_sinrx_observaciones = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['av_sinrx_observaciones']) && $this->nmgp_cmp_readonly['av_sinrx_observaciones'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['av_sinrx_observaciones']);
       $sStyleReadLab_av_sinrx_observaciones = '';
       $sStyleReadInp_av_sinrx_observaciones = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['av_sinrx_observaciones']) && $this->nmgp_cmp_hidden['av_sinrx_observaciones'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="av_sinrx_observaciones" value="<?php echo $this->form_encode_input($av_sinrx_observaciones) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_av_sinrx_observaciones_line" id="hidden_field_data_av_sinrx_observaciones" style="<?php echo $sStyleHidden_av_sinrx_observaciones; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_av_sinrx_observaciones_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_av_sinrx_observaciones_label" style=""><span id="id_label_av_sinrx_observaciones"><?php echo $this->nm_new_label['av_sinrx_observaciones']; ?></span></span><br>
<?php
$av_sinrx_observaciones_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($av_sinrx_observaciones));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["av_sinrx_observaciones"]) &&  $this->nmgp_cmp_readonly["av_sinrx_observaciones"] == "on") { 

 ?>
<input type="hidden" name="av_sinrx_observaciones" value="<?php echo $this->form_encode_input($av_sinrx_observaciones) . "\">" . $av_sinrx_observaciones_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_av_sinrx_observaciones" class="sc-ui-readonly-av_sinrx_observaciones css_av_sinrx_observaciones_line" style="<?php echo $sStyleReadLab_av_sinrx_observaciones; ?>"><?php echo $this->form_format_readonly("av_sinrx_observaciones", $this->form_encode_input($av_sinrx_observaciones_val)); ?></span><span id="id_read_off_av_sinrx_observaciones" class="css_read_off_av_sinrx_observaciones<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_av_sinrx_observaciones; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_av_sinrx_observaciones_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="av_sinrx_observaciones" id="id_sc_field_av_sinrx_observaciones" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $av_sinrx_observaciones; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_av_sinrx_observaciones_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_av_sinrx_observaciones_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_av_sinrx_observaciones_dumb = ('' == $sStyleHidden_av_sinrx_observaciones) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_av_sinrx_observaciones_dumb" style="<?php echo $sStyleHidden_av_sinrx_observaciones_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_14"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_14"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_14" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['motilidad_ocular']))
    {
        $this->nm_new_label['motilidad_ocular'] = "MOTILIDAD OCULAR";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $motilidad_ocular = $this->motilidad_ocular;
   $sStyleHidden_motilidad_ocular = '';
   if (isset($this->nmgp_cmp_hidden['motilidad_ocular']) && $this->nmgp_cmp_hidden['motilidad_ocular'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['motilidad_ocular']);
       $sStyleHidden_motilidad_ocular = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_motilidad_ocular = 'display: none;';
   $sStyleReadInp_motilidad_ocular = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['motilidad_ocular']) && $this->nmgp_cmp_readonly['motilidad_ocular'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['motilidad_ocular']);
       $sStyleReadLab_motilidad_ocular = '';
       $sStyleReadInp_motilidad_ocular = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['motilidad_ocular']) && $this->nmgp_cmp_hidden['motilidad_ocular'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="motilidad_ocular" value="<?php echo $this->form_encode_input($motilidad_ocular) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_motilidad_ocular_line" id="hidden_field_data_motilidad_ocular" style="<?php echo $sStyleHidden_motilidad_ocular; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_motilidad_ocular_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_motilidad_ocular_label" style=""><span id="id_label_motilidad_ocular"><?php echo $this->nm_new_label['motilidad_ocular']; ?></span></span><br><span id="id_ajax_label_motilidad_ocular"><?php echo $motilidad_ocular?></span>
<input type="hidden" name="motilidad_ocular" value="<?php echo $this->form_encode_input($motilidad_ocular); ?>">
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_motilidad_ocular_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_motilidad_ocular_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_motilidad_ocular_dumb = ('' == $sStyleHidden_motilidad_ocular) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_motilidad_ocular_dumb" style="<?php echo $sStyleHidden_motilidad_ocular_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_15"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_15"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_15" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">CT</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['moti_ocular_ct_vl']))
    {
        $this->nm_new_label['moti_ocular_ct_vl'] = "VL";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $moti_ocular_ct_vl = $this->moti_ocular_ct_vl;
   $sStyleHidden_moti_ocular_ct_vl = '';
   if (isset($this->nmgp_cmp_hidden['moti_ocular_ct_vl']) && $this->nmgp_cmp_hidden['moti_ocular_ct_vl'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['moti_ocular_ct_vl']);
       $sStyleHidden_moti_ocular_ct_vl = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_moti_ocular_ct_vl = 'display: none;';
   $sStyleReadInp_moti_ocular_ct_vl = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['moti_ocular_ct_vl']) && $this->nmgp_cmp_readonly['moti_ocular_ct_vl'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['moti_ocular_ct_vl']);
       $sStyleReadLab_moti_ocular_ct_vl = '';
       $sStyleReadInp_moti_ocular_ct_vl = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['moti_ocular_ct_vl']) && $this->nmgp_cmp_hidden['moti_ocular_ct_vl'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="moti_ocular_ct_vl" value="<?php echo $this->form_encode_input($moti_ocular_ct_vl) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_moti_ocular_ct_vl_line" id="hidden_field_data_moti_ocular_ct_vl" style="<?php echo $sStyleHidden_moti_ocular_ct_vl; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_moti_ocular_ct_vl_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_moti_ocular_ct_vl_label" style=""><span id="id_label_moti_ocular_ct_vl"><?php echo $this->nm_new_label['moti_ocular_ct_vl']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["moti_ocular_ct_vl"]) &&  $this->nmgp_cmp_readonly["moti_ocular_ct_vl"] == "on") { 

 ?>
<input type="hidden" name="moti_ocular_ct_vl" value="<?php echo $this->form_encode_input($moti_ocular_ct_vl) . "\">" . $moti_ocular_ct_vl . ""; ?>
<?php } else { ?>
<span id="id_read_on_moti_ocular_ct_vl" class="sc-ui-readonly-moti_ocular_ct_vl css_moti_ocular_ct_vl_line" style="<?php echo $sStyleReadLab_moti_ocular_ct_vl; ?>"><?php echo $this->form_format_readonly("moti_ocular_ct_vl", $this->form_encode_input($this->moti_ocular_ct_vl)); ?></span><span id="id_read_off_moti_ocular_ct_vl" class="css_read_off_moti_ocular_ct_vl<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_moti_ocular_ct_vl; ?>">
 <input class="sc-js-input scFormObjectOdd css_moti_ocular_ct_vl_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_moti_ocular_ct_vl" type=text name="moti_ocular_ct_vl" value="<?php echo $this->form_encode_input($moti_ocular_ct_vl) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> maxlength=11 alt="{datatype: 'text', maxLength: 11, allowedChars: '<?php echo $this->allowedCharsCharset("abcdefghijklmnopqrstuvwxyz0123456789áéíóúàèìòùãõâêîôûäëïöüñýÿ¨´`^~ç .,") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_moti_ocular_ct_vl_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_moti_ocular_ct_vl_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['moti_ocular_ct_vp']))
    {
        $this->nm_new_label['moti_ocular_ct_vp'] = "VP";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $moti_ocular_ct_vp = $this->moti_ocular_ct_vp;
   $sStyleHidden_moti_ocular_ct_vp = '';
   if (isset($this->nmgp_cmp_hidden['moti_ocular_ct_vp']) && $this->nmgp_cmp_hidden['moti_ocular_ct_vp'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['moti_ocular_ct_vp']);
       $sStyleHidden_moti_ocular_ct_vp = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_moti_ocular_ct_vp = 'display: none;';
   $sStyleReadInp_moti_ocular_ct_vp = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['moti_ocular_ct_vp']) && $this->nmgp_cmp_readonly['moti_ocular_ct_vp'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['moti_ocular_ct_vp']);
       $sStyleReadLab_moti_ocular_ct_vp = '';
       $sStyleReadInp_moti_ocular_ct_vp = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['moti_ocular_ct_vp']) && $this->nmgp_cmp_hidden['moti_ocular_ct_vp'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="moti_ocular_ct_vp" value="<?php echo $this->form_encode_input($moti_ocular_ct_vp) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_moti_ocular_ct_vp_line" id="hidden_field_data_moti_ocular_ct_vp" style="<?php echo $sStyleHidden_moti_ocular_ct_vp; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_moti_ocular_ct_vp_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_moti_ocular_ct_vp_label" style=""><span id="id_label_moti_ocular_ct_vp"><?php echo $this->nm_new_label['moti_ocular_ct_vp']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["moti_ocular_ct_vp"]) &&  $this->nmgp_cmp_readonly["moti_ocular_ct_vp"] == "on") { 

 ?>
<input type="hidden" name="moti_ocular_ct_vp" value="<?php echo $this->form_encode_input($moti_ocular_ct_vp) . "\">" . $moti_ocular_ct_vp . ""; ?>
<?php } else { ?>
<span id="id_read_on_moti_ocular_ct_vp" class="sc-ui-readonly-moti_ocular_ct_vp css_moti_ocular_ct_vp_line" style="<?php echo $sStyleReadLab_moti_ocular_ct_vp; ?>"><?php echo $this->form_format_readonly("moti_ocular_ct_vp", $this->form_encode_input($this->moti_ocular_ct_vp)); ?></span><span id="id_read_off_moti_ocular_ct_vp" class="css_read_off_moti_ocular_ct_vp<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_moti_ocular_ct_vp; ?>">
 <input class="sc-js-input scFormObjectOdd css_moti_ocular_ct_vp_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_moti_ocular_ct_vp" type=text name="moti_ocular_ct_vp" value="<?php echo $this->form_encode_input($moti_ocular_ct_vp) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> maxlength=11 alt="{datatype: 'text', maxLength: 11, allowedChars: '<?php echo $this->allowedCharsCharset("abcdefghijklmnopqrstuvwxyz0123456789áéíóúàèìòùãõâêîôûäëïöüñýÿ¨´`^~ç .,") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_moti_ocular_ct_vp_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_moti_ocular_ct_vp_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_moti_ocular_ct_vp_dumb = ('' == $sStyleHidden_moti_ocular_ct_vp) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_moti_ocular_ct_vp_dumb" style="<?php echo $sStyleHidden_moti_ocular_ct_vp_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont">PPC</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['moti_ocular_ppc_or']))
    {
        $this->nm_new_label['moti_ocular_ppc_or'] = "O.R";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $moti_ocular_ppc_or = $this->moti_ocular_ppc_or;
   $sStyleHidden_moti_ocular_ppc_or = '';
   if (isset($this->nmgp_cmp_hidden['moti_ocular_ppc_or']) && $this->nmgp_cmp_hidden['moti_ocular_ppc_or'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['moti_ocular_ppc_or']);
       $sStyleHidden_moti_ocular_ppc_or = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_moti_ocular_ppc_or = 'display: none;';
   $sStyleReadInp_moti_ocular_ppc_or = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['moti_ocular_ppc_or']) && $this->nmgp_cmp_readonly['moti_ocular_ppc_or'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['moti_ocular_ppc_or']);
       $sStyleReadLab_moti_ocular_ppc_or = '';
       $sStyleReadInp_moti_ocular_ppc_or = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['moti_ocular_ppc_or']) && $this->nmgp_cmp_hidden['moti_ocular_ppc_or'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="moti_ocular_ppc_or" value="<?php echo $this->form_encode_input($moti_ocular_ppc_or) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_moti_ocular_ppc_or_line" id="hidden_field_data_moti_ocular_ppc_or" style="<?php echo $sStyleHidden_moti_ocular_ppc_or; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_moti_ocular_ppc_or_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_moti_ocular_ppc_or_label" style=""><span id="id_label_moti_ocular_ppc_or"><?php echo $this->nm_new_label['moti_ocular_ppc_or']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["moti_ocular_ppc_or"]) &&  $this->nmgp_cmp_readonly["moti_ocular_ppc_or"] == "on") { 

 ?>
<input type="hidden" name="moti_ocular_ppc_or" value="<?php echo $this->form_encode_input($moti_ocular_ppc_or) . "\">" . $moti_ocular_ppc_or . ""; ?>
<?php } else { ?>
<span id="id_read_on_moti_ocular_ppc_or" class="sc-ui-readonly-moti_ocular_ppc_or css_moti_ocular_ppc_or_line" style="<?php echo $sStyleReadLab_moti_ocular_ppc_or; ?>"><?php echo $this->form_format_readonly("moti_ocular_ppc_or", $this->form_encode_input($this->moti_ocular_ppc_or)); ?></span><span id="id_read_off_moti_ocular_ppc_or" class="css_read_off_moti_ocular_ppc_or<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_moti_ocular_ppc_or; ?>">
 <input class="sc-js-input scFormObjectOdd css_moti_ocular_ppc_or_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_moti_ocular_ppc_or" type=text name="moti_ocular_ppc_or" value="<?php echo $this->form_encode_input($moti_ocular_ppc_or) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> maxlength=11 alt="{datatype: 'text', maxLength: 11, allowedChars: '<?php echo $this->allowedCharsCharset("abcdefghijklmnopqrstuvwxyz0123456789áéíóúàèìòùãõâêîôûäëïöüñýÿ¨´`^~ç .,") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_moti_ocular_ppc_or_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_moti_ocular_ppc_or_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['moti_ocular_ppc_fr']))
    {
        $this->nm_new_label['moti_ocular_ppc_fr'] = "F.R";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $moti_ocular_ppc_fr = $this->moti_ocular_ppc_fr;
   $sStyleHidden_moti_ocular_ppc_fr = '';
   if (isset($this->nmgp_cmp_hidden['moti_ocular_ppc_fr']) && $this->nmgp_cmp_hidden['moti_ocular_ppc_fr'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['moti_ocular_ppc_fr']);
       $sStyleHidden_moti_ocular_ppc_fr = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_moti_ocular_ppc_fr = 'display: none;';
   $sStyleReadInp_moti_ocular_ppc_fr = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['moti_ocular_ppc_fr']) && $this->nmgp_cmp_readonly['moti_ocular_ppc_fr'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['moti_ocular_ppc_fr']);
       $sStyleReadLab_moti_ocular_ppc_fr = '';
       $sStyleReadInp_moti_ocular_ppc_fr = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['moti_ocular_ppc_fr']) && $this->nmgp_cmp_hidden['moti_ocular_ppc_fr'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="moti_ocular_ppc_fr" value="<?php echo $this->form_encode_input($moti_ocular_ppc_fr) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_moti_ocular_ppc_fr_line" id="hidden_field_data_moti_ocular_ppc_fr" style="<?php echo $sStyleHidden_moti_ocular_ppc_fr; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_moti_ocular_ppc_fr_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_moti_ocular_ppc_fr_label" style=""><span id="id_label_moti_ocular_ppc_fr"><?php echo $this->nm_new_label['moti_ocular_ppc_fr']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["moti_ocular_ppc_fr"]) &&  $this->nmgp_cmp_readonly["moti_ocular_ppc_fr"] == "on") { 

 ?>
<input type="hidden" name="moti_ocular_ppc_fr" value="<?php echo $this->form_encode_input($moti_ocular_ppc_fr) . "\">" . $moti_ocular_ppc_fr . ""; ?>
<?php } else { ?>
<span id="id_read_on_moti_ocular_ppc_fr" class="sc-ui-readonly-moti_ocular_ppc_fr css_moti_ocular_ppc_fr_line" style="<?php echo $sStyleReadLab_moti_ocular_ppc_fr; ?>"><?php echo $this->form_format_readonly("moti_ocular_ppc_fr", $this->form_encode_input($this->moti_ocular_ppc_fr)); ?></span><span id="id_read_off_moti_ocular_ppc_fr" class="css_read_off_moti_ocular_ppc_fr<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_moti_ocular_ppc_fr; ?>">
 <input class="sc-js-input scFormObjectOdd css_moti_ocular_ppc_fr_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_moti_ocular_ppc_fr" type=text name="moti_ocular_ppc_fr" value="<?php echo $this->form_encode_input($moti_ocular_ppc_fr) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> maxlength=11 alt="{datatype: 'text', maxLength: 11, allowedChars: '<?php echo $this->allowedCharsCharset("abcdefghijklmnopqrstuvwxyz0123456789áéíóúàèìòùãõâêîôûäëïöüñýÿ¨´`^~ç .,") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_moti_ocular_ppc_fr_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_moti_ocular_ppc_fr_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['moti_ocular_ppc_luz']))
    {
        $this->nm_new_label['moti_ocular_ppc_luz'] = "LUZ";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $moti_ocular_ppc_luz = $this->moti_ocular_ppc_luz;
   $sStyleHidden_moti_ocular_ppc_luz = '';
   if (isset($this->nmgp_cmp_hidden['moti_ocular_ppc_luz']) && $this->nmgp_cmp_hidden['moti_ocular_ppc_luz'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['moti_ocular_ppc_luz']);
       $sStyleHidden_moti_ocular_ppc_luz = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_moti_ocular_ppc_luz = 'display: none;';
   $sStyleReadInp_moti_ocular_ppc_luz = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['moti_ocular_ppc_luz']) && $this->nmgp_cmp_readonly['moti_ocular_ppc_luz'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['moti_ocular_ppc_luz']);
       $sStyleReadLab_moti_ocular_ppc_luz = '';
       $sStyleReadInp_moti_ocular_ppc_luz = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['moti_ocular_ppc_luz']) && $this->nmgp_cmp_hidden['moti_ocular_ppc_luz'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="moti_ocular_ppc_luz" value="<?php echo $this->form_encode_input($moti_ocular_ppc_luz) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_moti_ocular_ppc_luz_line" id="hidden_field_data_moti_ocular_ppc_luz" style="<?php echo $sStyleHidden_moti_ocular_ppc_luz; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_moti_ocular_ppc_luz_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_moti_ocular_ppc_luz_label" style=""><span id="id_label_moti_ocular_ppc_luz"><?php echo $this->nm_new_label['moti_ocular_ppc_luz']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["moti_ocular_ppc_luz"]) &&  $this->nmgp_cmp_readonly["moti_ocular_ppc_luz"] == "on") { 

 ?>
<input type="hidden" name="moti_ocular_ppc_luz" value="<?php echo $this->form_encode_input($moti_ocular_ppc_luz) . "\">" . $moti_ocular_ppc_luz . ""; ?>
<?php } else { ?>
<span id="id_read_on_moti_ocular_ppc_luz" class="sc-ui-readonly-moti_ocular_ppc_luz css_moti_ocular_ppc_luz_line" style="<?php echo $sStyleReadLab_moti_ocular_ppc_luz; ?>"><?php echo $this->form_format_readonly("moti_ocular_ppc_luz", $this->form_encode_input($this->moti_ocular_ppc_luz)); ?></span><span id="id_read_off_moti_ocular_ppc_luz" class="css_read_off_moti_ocular_ppc_luz<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_moti_ocular_ppc_luz; ?>">
 <input class="sc-js-input scFormObjectOdd css_moti_ocular_ppc_luz_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_moti_ocular_ppc_luz" type=text name="moti_ocular_ppc_luz" value="<?php echo $this->form_encode_input($moti_ocular_ppc_luz) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> maxlength=11 alt="{datatype: 'text', maxLength: 11, allowedChars: '<?php echo $this->allowedCharsCharset("abcdefghijklmnopqrstuvwxyz0123456789áéíóúàèìòùãõâêîôûäëïöüñýÿ¨´`^~ç .,") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_moti_ocular_ppc_luz_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_moti_ocular_ppc_luz_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_moti_ocular_ppc_luz_dumb = ('' == $sStyleHidden_moti_ocular_ppc_luz) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_moti_ocular_ppc_luz_dumb" style="<?php echo $sStyleHidden_moti_ocular_ppc_luz_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_17"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_17"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_17" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">DUCCIONES</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ducciones_od']))
    {
        $this->nm_new_label['ducciones_od'] = "OD";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ducciones_od = $this->ducciones_od;
   $sStyleHidden_ducciones_od = '';
   if (isset($this->nmgp_cmp_hidden['ducciones_od']) && $this->nmgp_cmp_hidden['ducciones_od'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ducciones_od']);
       $sStyleHidden_ducciones_od = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ducciones_od = 'display: none;';
   $sStyleReadInp_ducciones_od = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ducciones_od']) && $this->nmgp_cmp_readonly['ducciones_od'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ducciones_od']);
       $sStyleReadLab_ducciones_od = '';
       $sStyleReadInp_ducciones_od = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ducciones_od']) && $this->nmgp_cmp_hidden['ducciones_od'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ducciones_od" value="<?php echo $this->form_encode_input($ducciones_od) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ducciones_od_line" id="hidden_field_data_ducciones_od" style="<?php echo $sStyleHidden_ducciones_od; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ducciones_od_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ducciones_od_label" style=""><span id="id_label_ducciones_od"><?php echo $this->nm_new_label['ducciones_od']; ?></span></span><br>
<?php
$ducciones_od_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($ducciones_od));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ducciones_od"]) &&  $this->nmgp_cmp_readonly["ducciones_od"] == "on") { 

 ?>
<input type="hidden" name="ducciones_od" value="<?php echo $this->form_encode_input($ducciones_od) . "\">" . $ducciones_od_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_ducciones_od" class="sc-ui-readonly-ducciones_od css_ducciones_od_line" style="<?php echo $sStyleReadLab_ducciones_od; ?>"><?php echo $this->form_format_readonly("ducciones_od", $this->form_encode_input($ducciones_od_val)); ?></span><span id="id_read_off_ducciones_od" class="css_read_off_ducciones_od<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_ducciones_od; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_ducciones_od_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="ducciones_od" id="id_sc_field_ducciones_od" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 50, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $ducciones_od; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ducciones_od_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ducciones_od_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ducciones_oi']))
    {
        $this->nm_new_label['ducciones_oi'] = "OI";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ducciones_oi = $this->ducciones_oi;
   $sStyleHidden_ducciones_oi = '';
   if (isset($this->nmgp_cmp_hidden['ducciones_oi']) && $this->nmgp_cmp_hidden['ducciones_oi'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ducciones_oi']);
       $sStyleHidden_ducciones_oi = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ducciones_oi = 'display: none;';
   $sStyleReadInp_ducciones_oi = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ducciones_oi']) && $this->nmgp_cmp_readonly['ducciones_oi'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ducciones_oi']);
       $sStyleReadLab_ducciones_oi = '';
       $sStyleReadInp_ducciones_oi = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ducciones_oi']) && $this->nmgp_cmp_hidden['ducciones_oi'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ducciones_oi" value="<?php echo $this->form_encode_input($ducciones_oi) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ducciones_oi_line" id="hidden_field_data_ducciones_oi" style="<?php echo $sStyleHidden_ducciones_oi; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ducciones_oi_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ducciones_oi_label" style=""><span id="id_label_ducciones_oi"><?php echo $this->nm_new_label['ducciones_oi']; ?></span></span><br>
<?php
$ducciones_oi_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($ducciones_oi));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ducciones_oi"]) &&  $this->nmgp_cmp_readonly["ducciones_oi"] == "on") { 

 ?>
<input type="hidden" name="ducciones_oi" value="<?php echo $this->form_encode_input($ducciones_oi) . "\">" . $ducciones_oi_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_ducciones_oi" class="sc-ui-readonly-ducciones_oi css_ducciones_oi_line" style="<?php echo $sStyleReadLab_ducciones_oi; ?>"><?php echo $this->form_format_readonly("ducciones_oi", $this->form_encode_input($ducciones_oi_val)); ?></span><span id="id_read_off_ducciones_oi" class="css_read_off_ducciones_oi<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_ducciones_oi; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_ducciones_oi_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="ducciones_oi" id="id_sc_field_ducciones_oi" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $ducciones_oi; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ducciones_oi_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ducciones_oi_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_ducciones_oi_dumb = ('' == $sStyleHidden_ducciones_oi) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_ducciones_oi_dumb" style="<?php echo $sStyleHidden_ducciones_oi_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_18"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_18"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_18" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['versiones']))
    {
        $this->nm_new_label['versiones'] = "VERSIONES";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $versiones = $this->versiones;
   $sStyleHidden_versiones = '';
   if (isset($this->nmgp_cmp_hidden['versiones']) && $this->nmgp_cmp_hidden['versiones'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['versiones']);
       $sStyleHidden_versiones = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_versiones = 'display: none;';
   $sStyleReadInp_versiones = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['versiones']) && $this->nmgp_cmp_readonly['versiones'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['versiones']);
       $sStyleReadLab_versiones = '';
       $sStyleReadInp_versiones = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['versiones']) && $this->nmgp_cmp_hidden['versiones'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="versiones" value="<?php echo $this->form_encode_input($versiones) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_versiones_line" id="hidden_field_data_versiones" style="<?php echo $sStyleHidden_versiones; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_versiones_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_versiones_label" style=""><span id="id_label_versiones"><?php echo $this->nm_new_label['versiones']; ?></span></span><br>
<?php
$versiones_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($versiones));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["versiones"]) &&  $this->nmgp_cmp_readonly["versiones"] == "on") { 

 ?>
<input type="hidden" name="versiones" value="<?php echo $this->form_encode_input($versiones) . "\">" . $versiones_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_versiones" class="sc-ui-readonly-versiones css_versiones_line" style="<?php echo $sStyleReadLab_versiones; ?>"><?php echo $this->form_format_readonly("versiones", $this->form_encode_input($versiones_val)); ?></span><span id="id_read_off_versiones" class="css_read_off_versiones<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_versiones; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_versiones_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="versiones" id="id_sc_field_versiones" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $versiones; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_versiones_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_versiones_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_versiones_dumb = ('' == $sStyleHidden_versiones) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_versiones_dumb" style="<?php echo $sStyleHidden_versiones_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_19"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_19"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_19" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['queratometria']))
    {
        $this->nm_new_label['queratometria'] = "QUERATOMETRIA";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $queratometria = $this->queratometria;
   $sStyleHidden_queratometria = '';
   if (isset($this->nmgp_cmp_hidden['queratometria']) && $this->nmgp_cmp_hidden['queratometria'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['queratometria']);
       $sStyleHidden_queratometria = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_queratometria = 'display: none;';
   $sStyleReadInp_queratometria = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['queratometria']) && $this->nmgp_cmp_readonly['queratometria'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['queratometria']);
       $sStyleReadLab_queratometria = '';
       $sStyleReadInp_queratometria = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['queratometria']) && $this->nmgp_cmp_hidden['queratometria'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="queratometria" value="<?php echo $this->form_encode_input($queratometria) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_queratometria_line" id="hidden_field_data_queratometria" style="<?php echo $sStyleHidden_queratometria; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_queratometria_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_queratometria_label" style=""><span id="id_label_queratometria"><?php echo $this->nm_new_label['queratometria']; ?></span></span><br><span id="id_ajax_label_queratometria"><?php echo $queratometria?></span>
<input type="hidden" name="queratometria" value="<?php echo $this->form_encode_input($queratometria); ?>">
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_queratometria_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_queratometria_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_queratometria_dumb = ('' == $sStyleHidden_queratometria) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_queratometria_dumb" style="<?php echo $sStyleHidden_queratometria_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_20"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_20"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_20" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['oftalmoscopia']))
    {
        $this->nm_new_label['oftalmoscopia'] = "OFTALMOSCOPIA";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $oftalmoscopia = $this->oftalmoscopia;
   $sStyleHidden_oftalmoscopia = '';
   if (isset($this->nmgp_cmp_hidden['oftalmoscopia']) && $this->nmgp_cmp_hidden['oftalmoscopia'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['oftalmoscopia']);
       $sStyleHidden_oftalmoscopia = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_oftalmoscopia = 'display: none;';
   $sStyleReadInp_oftalmoscopia = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['oftalmoscopia']) && $this->nmgp_cmp_readonly['oftalmoscopia'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['oftalmoscopia']);
       $sStyleReadLab_oftalmoscopia = '';
       $sStyleReadInp_oftalmoscopia = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['oftalmoscopia']) && $this->nmgp_cmp_hidden['oftalmoscopia'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="oftalmoscopia" value="<?php echo $this->form_encode_input($oftalmoscopia) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_oftalmoscopia_line" id="hidden_field_data_oftalmoscopia" style="<?php echo $sStyleHidden_oftalmoscopia; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_oftalmoscopia_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_oftalmoscopia_label" style=""><span id="id_label_oftalmoscopia"><?php echo $this->nm_new_label['oftalmoscopia']; ?></span></span><br><span id="id_ajax_label_oftalmoscopia"><?php echo $oftalmoscopia?></span>
<input type="hidden" name="oftalmoscopia" value="<?php echo $this->form_encode_input($oftalmoscopia); ?>">
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_oftalmoscopia_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_oftalmoscopia_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_oftalmoscopia_dumb = ('' == $sStyleHidden_oftalmoscopia) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_oftalmoscopia_dumb" style="<?php echo $sStyleHidden_oftalmoscopia_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_21"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_21"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_21" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['queratometria_od']))
    {
        $this->nm_new_label['queratometria_od'] = "OJO DERECHO";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $queratometria_od = $this->queratometria_od;
   $sStyleHidden_queratometria_od = '';
   if (isset($this->nmgp_cmp_hidden['queratometria_od']) && $this->nmgp_cmp_hidden['queratometria_od'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['queratometria_od']);
       $sStyleHidden_queratometria_od = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_queratometria_od = 'display: none;';
   $sStyleReadInp_queratometria_od = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['queratometria_od']) && $this->nmgp_cmp_readonly['queratometria_od'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['queratometria_od']);
       $sStyleReadLab_queratometria_od = '';
       $sStyleReadInp_queratometria_od = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['queratometria_od']) && $this->nmgp_cmp_hidden['queratometria_od'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="queratometria_od" value="<?php echo $this->form_encode_input($queratometria_od) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_queratometria_od_line" id="hidden_field_data_queratometria_od" style="<?php echo $sStyleHidden_queratometria_od; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_queratometria_od_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_queratometria_od_label" style=""><span id="id_label_queratometria_od"><?php echo $this->nm_new_label['queratometria_od']; ?></span></span><br>
<?php
$queratometria_od_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($queratometria_od));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["queratometria_od"]) &&  $this->nmgp_cmp_readonly["queratometria_od"] == "on") { 

 ?>
<input type="hidden" name="queratometria_od" value="<?php echo $this->form_encode_input($queratometria_od) . "\">" . $queratometria_od_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_queratometria_od" class="sc-ui-readonly-queratometria_od css_queratometria_od_line" style="<?php echo $sStyleReadLab_queratometria_od; ?>"><?php echo $this->form_format_readonly("queratometria_od", $this->form_encode_input($queratometria_od_val)); ?></span><span id="id_read_off_queratometria_od" class="css_read_off_queratometria_od<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_queratometria_od; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_queratometria_od_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="queratometria_od" id="id_sc_field_queratometria_od" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $queratometria_od; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_queratometria_od_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_queratometria_od_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['queratometria_oi']))
    {
        $this->nm_new_label['queratometria_oi'] = "OJO IZQUIERDO";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $queratometria_oi = $this->queratometria_oi;
   $sStyleHidden_queratometria_oi = '';
   if (isset($this->nmgp_cmp_hidden['queratometria_oi']) && $this->nmgp_cmp_hidden['queratometria_oi'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['queratometria_oi']);
       $sStyleHidden_queratometria_oi = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_queratometria_oi = 'display: none;';
   $sStyleReadInp_queratometria_oi = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['queratometria_oi']) && $this->nmgp_cmp_readonly['queratometria_oi'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['queratometria_oi']);
       $sStyleReadLab_queratometria_oi = '';
       $sStyleReadInp_queratometria_oi = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['queratometria_oi']) && $this->nmgp_cmp_hidden['queratometria_oi'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="queratometria_oi" value="<?php echo $this->form_encode_input($queratometria_oi) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_queratometria_oi_line" id="hidden_field_data_queratometria_oi" style="<?php echo $sStyleHidden_queratometria_oi; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_queratometria_oi_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_queratometria_oi_label" style=""><span id="id_label_queratometria_oi"><?php echo $this->nm_new_label['queratometria_oi']; ?></span></span><br>
<?php
$queratometria_oi_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($queratometria_oi));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["queratometria_oi"]) &&  $this->nmgp_cmp_readonly["queratometria_oi"] == "on") { 

 ?>
<input type="hidden" name="queratometria_oi" value="<?php echo $this->form_encode_input($queratometria_oi) . "\">" . $queratometria_oi_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_queratometria_oi" class="sc-ui-readonly-queratometria_oi css_queratometria_oi_line" style="<?php echo $sStyleReadLab_queratometria_oi; ?>"><?php echo $this->form_format_readonly("queratometria_oi", $this->form_encode_input($queratometria_oi_val)); ?></span><span id="id_read_off_queratometria_oi" class="css_read_off_queratometria_oi<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_queratometria_oi; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_queratometria_oi_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="queratometria_oi" id="id_sc_field_queratometria_oi" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $queratometria_oi; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_queratometria_oi_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_queratometria_oi_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_queratometria_oi_dumb = ('' == $sStyleHidden_queratometria_oi) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_queratometria_oi_dumb" style="<?php echo $sStyleHidden_queratometria_oi_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_22"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_22"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_22" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['oftalmoscopia_od']))
    {
        $this->nm_new_label['oftalmoscopia_od'] = "OJO DERECHO";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $oftalmoscopia_od = $this->oftalmoscopia_od;
   $sStyleHidden_oftalmoscopia_od = '';
   if (isset($this->nmgp_cmp_hidden['oftalmoscopia_od']) && $this->nmgp_cmp_hidden['oftalmoscopia_od'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['oftalmoscopia_od']);
       $sStyleHidden_oftalmoscopia_od = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_oftalmoscopia_od = 'display: none;';
   $sStyleReadInp_oftalmoscopia_od = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['oftalmoscopia_od']) && $this->nmgp_cmp_readonly['oftalmoscopia_od'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['oftalmoscopia_od']);
       $sStyleReadLab_oftalmoscopia_od = '';
       $sStyleReadInp_oftalmoscopia_od = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['oftalmoscopia_od']) && $this->nmgp_cmp_hidden['oftalmoscopia_od'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="oftalmoscopia_od" value="<?php echo $this->form_encode_input($oftalmoscopia_od) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_oftalmoscopia_od_line" id="hidden_field_data_oftalmoscopia_od" style="<?php echo $sStyleHidden_oftalmoscopia_od; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_oftalmoscopia_od_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_oftalmoscopia_od_label" style=""><span id="id_label_oftalmoscopia_od"><?php echo $this->nm_new_label['oftalmoscopia_od']; ?></span></span><br>
<?php
$oftalmoscopia_od_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($oftalmoscopia_od));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["oftalmoscopia_od"]) &&  $this->nmgp_cmp_readonly["oftalmoscopia_od"] == "on") { 

 ?>
<input type="hidden" name="oftalmoscopia_od" value="<?php echo $this->form_encode_input($oftalmoscopia_od) . "\">" . $oftalmoscopia_od_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_oftalmoscopia_od" class="sc-ui-readonly-oftalmoscopia_od css_oftalmoscopia_od_line" style="<?php echo $sStyleReadLab_oftalmoscopia_od; ?>"><?php echo $this->form_format_readonly("oftalmoscopia_od", $this->form_encode_input($oftalmoscopia_od_val)); ?></span><span id="id_read_off_oftalmoscopia_od" class="css_read_off_oftalmoscopia_od<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_oftalmoscopia_od; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_oftalmoscopia_od_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="oftalmoscopia_od" id="id_sc_field_oftalmoscopia_od" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $oftalmoscopia_od; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_oftalmoscopia_od_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_oftalmoscopia_od_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['oftalmoscopia_oi']))
    {
        $this->nm_new_label['oftalmoscopia_oi'] = "OJO IZQUIERDO";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $oftalmoscopia_oi = $this->oftalmoscopia_oi;
   $sStyleHidden_oftalmoscopia_oi = '';
   if (isset($this->nmgp_cmp_hidden['oftalmoscopia_oi']) && $this->nmgp_cmp_hidden['oftalmoscopia_oi'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['oftalmoscopia_oi']);
       $sStyleHidden_oftalmoscopia_oi = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_oftalmoscopia_oi = 'display: none;';
   $sStyleReadInp_oftalmoscopia_oi = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['oftalmoscopia_oi']) && $this->nmgp_cmp_readonly['oftalmoscopia_oi'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['oftalmoscopia_oi']);
       $sStyleReadLab_oftalmoscopia_oi = '';
       $sStyleReadInp_oftalmoscopia_oi = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['oftalmoscopia_oi']) && $this->nmgp_cmp_hidden['oftalmoscopia_oi'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="oftalmoscopia_oi" value="<?php echo $this->form_encode_input($oftalmoscopia_oi) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_oftalmoscopia_oi_line" id="hidden_field_data_oftalmoscopia_oi" style="<?php echo $sStyleHidden_oftalmoscopia_oi; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_oftalmoscopia_oi_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_oftalmoscopia_oi_label" style=""><span id="id_label_oftalmoscopia_oi"><?php echo $this->nm_new_label['oftalmoscopia_oi']; ?></span></span><br>
<?php
$oftalmoscopia_oi_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($oftalmoscopia_oi));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["oftalmoscopia_oi"]) &&  $this->nmgp_cmp_readonly["oftalmoscopia_oi"] == "on") { 

 ?>
<input type="hidden" name="oftalmoscopia_oi" value="<?php echo $this->form_encode_input($oftalmoscopia_oi) . "\">" . $oftalmoscopia_oi_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_oftalmoscopia_oi" class="sc-ui-readonly-oftalmoscopia_oi css_oftalmoscopia_oi_line" style="<?php echo $sStyleReadLab_oftalmoscopia_oi; ?>"><?php echo $this->form_format_readonly("oftalmoscopia_oi", $this->form_encode_input($oftalmoscopia_oi_val)); ?></span><span id="id_read_off_oftalmoscopia_oi" class="css_read_off_oftalmoscopia_oi<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_oftalmoscopia_oi; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_oftalmoscopia_oi_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="oftalmoscopia_oi" id="id_sc_field_oftalmoscopia_oi" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $oftalmoscopia_oi; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_oftalmoscopia_oi_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_oftalmoscopia_oi_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_oftalmoscopia_oi_dumb = ('' == $sStyleHidden_oftalmoscopia_oi) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_oftalmoscopia_oi_dumb" style="<?php echo $sStyleHidden_oftalmoscopia_oi_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_23"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_23"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_23" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['refraccion']))
    {
        $this->nm_new_label['refraccion'] = "REFRACCION";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $refraccion = $this->refraccion;
   $sStyleHidden_refraccion = '';
   if (isset($this->nmgp_cmp_hidden['refraccion']) && $this->nmgp_cmp_hidden['refraccion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['refraccion']);
       $sStyleHidden_refraccion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_refraccion = 'display: none;';
   $sStyleReadInp_refraccion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['refraccion']) && $this->nmgp_cmp_readonly['refraccion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['refraccion']);
       $sStyleReadLab_refraccion = '';
       $sStyleReadInp_refraccion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['refraccion']) && $this->nmgp_cmp_hidden['refraccion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="refraccion" value="<?php echo $this->form_encode_input($refraccion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_refraccion_line" id="hidden_field_data_refraccion" style="<?php echo $sStyleHidden_refraccion; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_refraccion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_refraccion_label" style=""><span id="id_label_refraccion"><?php echo $this->nm_new_label['refraccion']; ?></span></span><br><span id="id_ajax_label_refraccion"><?php echo $refraccion?></span>
<input type="hidden" name="refraccion" value="<?php echo $this->form_encode_input($refraccion); ?>">
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_refraccion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_refraccion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_refraccion_dumb = ('' == $sStyleHidden_refraccion) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_refraccion_dumb" style="<?php echo $sStyleHidden_refraccion_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_24"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_24"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_24" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">OJO DERECHO  VL</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['refraccion_od_esf']))
    {
        $this->nm_new_label['refraccion_od_esf'] = "ESF";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $refraccion_od_esf = $this->refraccion_od_esf;
   $sStyleHidden_refraccion_od_esf = '';
   if (isset($this->nmgp_cmp_hidden['refraccion_od_esf']) && $this->nmgp_cmp_hidden['refraccion_od_esf'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['refraccion_od_esf']);
       $sStyleHidden_refraccion_od_esf = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_refraccion_od_esf = 'display: none;';
   $sStyleReadInp_refraccion_od_esf = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['refraccion_od_esf']) && $this->nmgp_cmp_readonly['refraccion_od_esf'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['refraccion_od_esf']);
       $sStyleReadLab_refraccion_od_esf = '';
       $sStyleReadInp_refraccion_od_esf = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['refraccion_od_esf']) && $this->nmgp_cmp_hidden['refraccion_od_esf'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="refraccion_od_esf" value="<?php echo $this->form_encode_input($refraccion_od_esf) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_refraccion_od_esf_line" id="hidden_field_data_refraccion_od_esf" style="<?php echo $sStyleHidden_refraccion_od_esf; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_refraccion_od_esf_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_refraccion_od_esf_label" style=""><span id="id_label_refraccion_od_esf"><?php echo $this->nm_new_label['refraccion_od_esf']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["refraccion_od_esf"]) &&  $this->nmgp_cmp_readonly["refraccion_od_esf"] == "on") { 

 ?>
<input type="hidden" name="refraccion_od_esf" value="<?php echo $this->form_encode_input($refraccion_od_esf) . "\">" . $refraccion_od_esf . ""; ?>
<?php } else { ?>
<span id="id_read_on_refraccion_od_esf" class="sc-ui-readonly-refraccion_od_esf css_refraccion_od_esf_line" style="<?php echo $sStyleReadLab_refraccion_od_esf; ?>"><?php echo $this->form_format_readonly("refraccion_od_esf", $this->form_encode_input($this->refraccion_od_esf)); ?></span><span id="id_read_off_refraccion_od_esf" class="css_read_off_refraccion_od_esf<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_refraccion_od_esf; ?>">
 <input class="sc-js-input scFormObjectOdd css_refraccion_od_esf_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_refraccion_od_esf" type=text name="refraccion_od_esf" value="<?php echo $this->form_encode_input($refraccion_od_esf) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=5"; } ?> alt="{datatype: 'decimal', maxLength: 5, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['refraccion_od_esf']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['refraccion_od_esf']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['refraccion_od_esf']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['refraccion_od_esf']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_refraccion_od_esf_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_refraccion_od_esf_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['refraccion_od_cil']))
    {
        $this->nm_new_label['refraccion_od_cil'] = "CIL";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $refraccion_od_cil = $this->refraccion_od_cil;
   $sStyleHidden_refraccion_od_cil = '';
   if (isset($this->nmgp_cmp_hidden['refraccion_od_cil']) && $this->nmgp_cmp_hidden['refraccion_od_cil'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['refraccion_od_cil']);
       $sStyleHidden_refraccion_od_cil = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_refraccion_od_cil = 'display: none;';
   $sStyleReadInp_refraccion_od_cil = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['refraccion_od_cil']) && $this->nmgp_cmp_readonly['refraccion_od_cil'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['refraccion_od_cil']);
       $sStyleReadLab_refraccion_od_cil = '';
       $sStyleReadInp_refraccion_od_cil = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['refraccion_od_cil']) && $this->nmgp_cmp_hidden['refraccion_od_cil'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="refraccion_od_cil" value="<?php echo $this->form_encode_input($refraccion_od_cil) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_refraccion_od_cil_line" id="hidden_field_data_refraccion_od_cil" style="<?php echo $sStyleHidden_refraccion_od_cil; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_refraccion_od_cil_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_refraccion_od_cil_label" style=""><span id="id_label_refraccion_od_cil"><?php echo $this->nm_new_label['refraccion_od_cil']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["refraccion_od_cil"]) &&  $this->nmgp_cmp_readonly["refraccion_od_cil"] == "on") { 

 ?>
<input type="hidden" name="refraccion_od_cil" value="<?php echo $this->form_encode_input($refraccion_od_cil) . "\">" . $refraccion_od_cil . ""; ?>
<?php } else { ?>
<span id="id_read_on_refraccion_od_cil" class="sc-ui-readonly-refraccion_od_cil css_refraccion_od_cil_line" style="<?php echo $sStyleReadLab_refraccion_od_cil; ?>"><?php echo $this->form_format_readonly("refraccion_od_cil", $this->form_encode_input($this->refraccion_od_cil)); ?></span><span id="id_read_off_refraccion_od_cil" class="css_read_off_refraccion_od_cil<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_refraccion_od_cil; ?>">
 <input class="sc-js-input scFormObjectOdd css_refraccion_od_cil_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_refraccion_od_cil" type=text name="refraccion_od_cil" value="<?php echo $this->form_encode_input($refraccion_od_cil) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=5"; } ?> alt="{datatype: 'decimal', maxLength: 5, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['refraccion_od_cil']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['refraccion_od_cil']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['refraccion_od_cil']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['refraccion_od_cil']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_refraccion_od_cil_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_refraccion_od_cil_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['refraccion_od_eje']))
    {
        $this->nm_new_label['refraccion_od_eje'] = "EJE";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $refraccion_od_eje = $this->refraccion_od_eje;
   $sStyleHidden_refraccion_od_eje = '';
   if (isset($this->nmgp_cmp_hidden['refraccion_od_eje']) && $this->nmgp_cmp_hidden['refraccion_od_eje'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['refraccion_od_eje']);
       $sStyleHidden_refraccion_od_eje = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_refraccion_od_eje = 'display: none;';
   $sStyleReadInp_refraccion_od_eje = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['refraccion_od_eje']) && $this->nmgp_cmp_readonly['refraccion_od_eje'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['refraccion_od_eje']);
       $sStyleReadLab_refraccion_od_eje = '';
       $sStyleReadInp_refraccion_od_eje = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['refraccion_od_eje']) && $this->nmgp_cmp_hidden['refraccion_od_eje'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="refraccion_od_eje" value="<?php echo $this->form_encode_input($refraccion_od_eje) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_refraccion_od_eje_line" id="hidden_field_data_refraccion_od_eje" style="<?php echo $sStyleHidden_refraccion_od_eje; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_refraccion_od_eje_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_refraccion_od_eje_label" style=""><span id="id_label_refraccion_od_eje"><?php echo $this->nm_new_label['refraccion_od_eje']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["refraccion_od_eje"]) &&  $this->nmgp_cmp_readonly["refraccion_od_eje"] == "on") { 

 ?>
<input type="hidden" name="refraccion_od_eje" value="<?php echo $this->form_encode_input($refraccion_od_eje) . "\">" . $refraccion_od_eje . ""; ?>
<?php } else { ?>
<span id="id_read_on_refraccion_od_eje" class="sc-ui-readonly-refraccion_od_eje css_refraccion_od_eje_line" style="<?php echo $sStyleReadLab_refraccion_od_eje; ?>"><?php echo $this->form_format_readonly("refraccion_od_eje", $this->form_encode_input($this->refraccion_od_eje)); ?></span><span id="id_read_off_refraccion_od_eje" class="css_read_off_refraccion_od_eje<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_refraccion_od_eje; ?>">
 <input class="sc-js-input scFormObjectOdd css_refraccion_od_eje_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_refraccion_od_eje" type=text name="refraccion_od_eje" value="<?php echo $this->form_encode_input($refraccion_od_eje) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=5"; } ?> alt="{datatype: 'decimal', maxLength: 5, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['refraccion_od_eje']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['refraccion_od_eje']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['refraccion_od_eje']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['refraccion_od_eje']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_refraccion_od_eje_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_refraccion_od_eje_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_refraccion_od_eje_dumb = ('' == $sStyleHidden_refraccion_od_eje) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_refraccion_od_eje_dumb" style="<?php echo $sStyleHidden_refraccion_od_eje_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_25"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_25"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_25" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">OJO DERECHO  VP</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['av_20_11']))
    {
        $this->nm_new_label['av_20_11'] = "AV";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $av_20_11 = $this->av_20_11;
   $sStyleHidden_av_20_11 = '';
   if (isset($this->nmgp_cmp_hidden['av_20_11']) && $this->nmgp_cmp_hidden['av_20_11'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['av_20_11']);
       $sStyleHidden_av_20_11 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_av_20_11 = 'display: none;';
   $sStyleReadInp_av_20_11 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['av_20_11']) && $this->nmgp_cmp_readonly['av_20_11'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['av_20_11']);
       $sStyleReadLab_av_20_11 = '';
       $sStyleReadInp_av_20_11 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['av_20_11']) && $this->nmgp_cmp_hidden['av_20_11'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="av_20_11" value="<?php echo $this->form_encode_input($av_20_11) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_av_20_11_line" id="hidden_field_data_av_20_11" style="<?php echo $sStyleHidden_av_20_11; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_av_20_11_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_av_20_11_label" style=""><span id="id_label_av_20_11"><?php echo $this->nm_new_label['av_20_11']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["av_20_11"]) &&  $this->nmgp_cmp_readonly["av_20_11"] == "on") { 

 ?>
<input type="hidden" name="av_20_11" value="<?php echo $this->form_encode_input($av_20_11) . "\">" . $av_20_11 . ""; ?>
<?php } else { ?>
<span id="id_read_on_av_20_11" class="sc-ui-readonly-av_20_11 css_av_20_11_line" style="<?php echo $sStyleReadLab_av_20_11; ?>"><?php echo $this->form_format_readonly("av_20_11", $this->form_encode_input($this->av_20_11)); ?></span><span id="id_read_off_av_20_11" class="css_read_off_av_20_11<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_av_20_11; ?>">
 <input class="sc-js-input scFormObjectOdd css_av_20_11_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_av_20_11" type=text name="av_20_11" value="<?php echo $this->form_encode_input($av_20_11) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_av_20_11_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_av_20_11_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['refraccion_od_av']))
    {
        $this->nm_new_label['refraccion_od_av'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $refraccion_od_av = $this->refraccion_od_av;
   $sStyleHidden_refraccion_od_av = '';
   if (isset($this->nmgp_cmp_hidden['refraccion_od_av']) && $this->nmgp_cmp_hidden['refraccion_od_av'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['refraccion_od_av']);
       $sStyleHidden_refraccion_od_av = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_refraccion_od_av = 'display: none;';
   $sStyleReadInp_refraccion_od_av = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['refraccion_od_av']) && $this->nmgp_cmp_readonly['refraccion_od_av'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['refraccion_od_av']);
       $sStyleReadLab_refraccion_od_av = '';
       $sStyleReadInp_refraccion_od_av = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['refraccion_od_av']) && $this->nmgp_cmp_hidden['refraccion_od_av'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="refraccion_od_av" value="<?php echo $this->form_encode_input($refraccion_od_av) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_refraccion_od_av_line" id="hidden_field_data_refraccion_od_av" style="<?php echo $sStyleHidden_refraccion_od_av; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_refraccion_od_av_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_refraccion_od_av_label" style=""><span id="id_label_refraccion_od_av"><?php echo $this->nm_new_label['refraccion_od_av']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["refraccion_od_av"]) &&  $this->nmgp_cmp_readonly["refraccion_od_av"] == "on") { 

 ?>
<input type="hidden" name="refraccion_od_av" value="<?php echo $this->form_encode_input($refraccion_od_av) . "\">" . $refraccion_od_av . ""; ?>
<?php } else { ?>
<span id="id_read_on_refraccion_od_av" class="sc-ui-readonly-refraccion_od_av css_refraccion_od_av_line" style="<?php echo $sStyleReadLab_refraccion_od_av; ?>"><?php echo $this->form_format_readonly("refraccion_od_av", $this->form_encode_input($this->refraccion_od_av)); ?></span><span id="id_read_off_refraccion_od_av" class="css_read_off_refraccion_od_av<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_refraccion_od_av; ?>">
 <input class="sc-js-input scFormObjectOdd css_refraccion_od_av_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_refraccion_od_av" type=text name="refraccion_od_av" value="<?php echo $this->form_encode_input($refraccion_od_av) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=2"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['refraccion_od_av']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['refraccion_od_av']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['refraccion_od_av']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_refraccion_od_av_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_refraccion_od_av_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_refraccion_od_av_dumb = ('' == $sStyleHidden_refraccion_od_av) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_refraccion_od_av_dumb" style="<?php echo $sStyleHidden_refraccion_od_av_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_26"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_26"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_26" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['refraccion_od_estatica']))
    {
        $this->nm_new_label['refraccion_od_estatica'] = "ESTATICA";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $refraccion_od_estatica = $this->refraccion_od_estatica;
   $sStyleHidden_refraccion_od_estatica = '';
   if (isset($this->nmgp_cmp_hidden['refraccion_od_estatica']) && $this->nmgp_cmp_hidden['refraccion_od_estatica'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['refraccion_od_estatica']);
       $sStyleHidden_refraccion_od_estatica = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_refraccion_od_estatica = 'display: none;';
   $sStyleReadInp_refraccion_od_estatica = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['refraccion_od_estatica']) && $this->nmgp_cmp_readonly['refraccion_od_estatica'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['refraccion_od_estatica']);
       $sStyleReadLab_refraccion_od_estatica = '';
       $sStyleReadInp_refraccion_od_estatica = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['refraccion_od_estatica']) && $this->nmgp_cmp_hidden['refraccion_od_estatica'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="refraccion_od_estatica" value="<?php echo $this->form_encode_input($refraccion_od_estatica) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_refraccion_od_estatica_line" id="hidden_field_data_refraccion_od_estatica" style="<?php echo $sStyleHidden_refraccion_od_estatica; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_refraccion_od_estatica_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_refraccion_od_estatica_label" style=""><span id="id_label_refraccion_od_estatica"><?php echo $this->nm_new_label['refraccion_od_estatica']; ?></span></span><br>
<?php
$refraccion_od_estatica_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($refraccion_od_estatica));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["refraccion_od_estatica"]) &&  $this->nmgp_cmp_readonly["refraccion_od_estatica"] == "on") { 

 ?>
<input type="hidden" name="refraccion_od_estatica" value="<?php echo $this->form_encode_input($refraccion_od_estatica) . "\">" . $refraccion_od_estatica_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_refraccion_od_estatica" class="sc-ui-readonly-refraccion_od_estatica css_refraccion_od_estatica_line" style="<?php echo $sStyleReadLab_refraccion_od_estatica; ?>"><?php echo $this->form_format_readonly("refraccion_od_estatica", $this->form_encode_input($refraccion_od_estatica_val)); ?></span><span id="id_read_off_refraccion_od_estatica" class="css_read_off_refraccion_od_estatica<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_refraccion_od_estatica; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_refraccion_od_estatica_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="refraccion_od_estatica" id="id_sc_field_refraccion_od_estatica" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $refraccion_od_estatica; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_refraccion_od_estatica_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_refraccion_od_estatica_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_refraccion_od_estatica_dumb = ('' == $sStyleHidden_refraccion_od_estatica) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_refraccion_od_estatica_dumb" style="<?php echo $sStyleHidden_refraccion_od_estatica_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_27"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_27"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_27" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">OJO IZQUIERDO VL</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['refraccion_oi_esf']))
    {
        $this->nm_new_label['refraccion_oi_esf'] = "ESF";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $refraccion_oi_esf = $this->refraccion_oi_esf;
   $sStyleHidden_refraccion_oi_esf = '';
   if (isset($this->nmgp_cmp_hidden['refraccion_oi_esf']) && $this->nmgp_cmp_hidden['refraccion_oi_esf'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['refraccion_oi_esf']);
       $sStyleHidden_refraccion_oi_esf = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_refraccion_oi_esf = 'display: none;';
   $sStyleReadInp_refraccion_oi_esf = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['refraccion_oi_esf']) && $this->nmgp_cmp_readonly['refraccion_oi_esf'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['refraccion_oi_esf']);
       $sStyleReadLab_refraccion_oi_esf = '';
       $sStyleReadInp_refraccion_oi_esf = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['refraccion_oi_esf']) && $this->nmgp_cmp_hidden['refraccion_oi_esf'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="refraccion_oi_esf" value="<?php echo $this->form_encode_input($refraccion_oi_esf) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_refraccion_oi_esf_line" id="hidden_field_data_refraccion_oi_esf" style="<?php echo $sStyleHidden_refraccion_oi_esf; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_refraccion_oi_esf_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_refraccion_oi_esf_label" style=""><span id="id_label_refraccion_oi_esf"><?php echo $this->nm_new_label['refraccion_oi_esf']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["refraccion_oi_esf"]) &&  $this->nmgp_cmp_readonly["refraccion_oi_esf"] == "on") { 

 ?>
<input type="hidden" name="refraccion_oi_esf" value="<?php echo $this->form_encode_input($refraccion_oi_esf) . "\">" . $refraccion_oi_esf . ""; ?>
<?php } else { ?>
<span id="id_read_on_refraccion_oi_esf" class="sc-ui-readonly-refraccion_oi_esf css_refraccion_oi_esf_line" style="<?php echo $sStyleReadLab_refraccion_oi_esf; ?>"><?php echo $this->form_format_readonly("refraccion_oi_esf", $this->form_encode_input($this->refraccion_oi_esf)); ?></span><span id="id_read_off_refraccion_oi_esf" class="css_read_off_refraccion_oi_esf<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_refraccion_oi_esf; ?>">
 <input class="sc-js-input scFormObjectOdd css_refraccion_oi_esf_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_refraccion_oi_esf" type=text name="refraccion_oi_esf" value="<?php echo $this->form_encode_input($refraccion_oi_esf) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=5"; } ?> alt="{datatype: 'decimal', maxLength: 5, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['refraccion_oi_esf']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['refraccion_oi_esf']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['refraccion_oi_esf']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['refraccion_oi_esf']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_refraccion_oi_esf_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_refraccion_oi_esf_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['refraccion_oi_cil']))
    {
        $this->nm_new_label['refraccion_oi_cil'] = "CIL";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $refraccion_oi_cil = $this->refraccion_oi_cil;
   $sStyleHidden_refraccion_oi_cil = '';
   if (isset($this->nmgp_cmp_hidden['refraccion_oi_cil']) && $this->nmgp_cmp_hidden['refraccion_oi_cil'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['refraccion_oi_cil']);
       $sStyleHidden_refraccion_oi_cil = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_refraccion_oi_cil = 'display: none;';
   $sStyleReadInp_refraccion_oi_cil = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['refraccion_oi_cil']) && $this->nmgp_cmp_readonly['refraccion_oi_cil'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['refraccion_oi_cil']);
       $sStyleReadLab_refraccion_oi_cil = '';
       $sStyleReadInp_refraccion_oi_cil = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['refraccion_oi_cil']) && $this->nmgp_cmp_hidden['refraccion_oi_cil'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="refraccion_oi_cil" value="<?php echo $this->form_encode_input($refraccion_oi_cil) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_refraccion_oi_cil_line" id="hidden_field_data_refraccion_oi_cil" style="<?php echo $sStyleHidden_refraccion_oi_cil; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_refraccion_oi_cil_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_refraccion_oi_cil_label" style=""><span id="id_label_refraccion_oi_cil"><?php echo $this->nm_new_label['refraccion_oi_cil']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["refraccion_oi_cil"]) &&  $this->nmgp_cmp_readonly["refraccion_oi_cil"] == "on") { 

 ?>
<input type="hidden" name="refraccion_oi_cil" value="<?php echo $this->form_encode_input($refraccion_oi_cil) . "\">" . $refraccion_oi_cil . ""; ?>
<?php } else { ?>
<span id="id_read_on_refraccion_oi_cil" class="sc-ui-readonly-refraccion_oi_cil css_refraccion_oi_cil_line" style="<?php echo $sStyleReadLab_refraccion_oi_cil; ?>"><?php echo $this->form_format_readonly("refraccion_oi_cil", $this->form_encode_input($this->refraccion_oi_cil)); ?></span><span id="id_read_off_refraccion_oi_cil" class="css_read_off_refraccion_oi_cil<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_refraccion_oi_cil; ?>">
 <input class="sc-js-input scFormObjectOdd css_refraccion_oi_cil_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_refraccion_oi_cil" type=text name="refraccion_oi_cil" value="<?php echo $this->form_encode_input($refraccion_oi_cil) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=5"; } ?> alt="{datatype: 'decimal', maxLength: 5, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['refraccion_oi_cil']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['refraccion_oi_cil']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['refraccion_oi_cil']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['refraccion_oi_cil']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_refraccion_oi_cil_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_refraccion_oi_cil_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['refraccion_oi_eje']))
    {
        $this->nm_new_label['refraccion_oi_eje'] = "EJE";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $refraccion_oi_eje = $this->refraccion_oi_eje;
   $sStyleHidden_refraccion_oi_eje = '';
   if (isset($this->nmgp_cmp_hidden['refraccion_oi_eje']) && $this->nmgp_cmp_hidden['refraccion_oi_eje'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['refraccion_oi_eje']);
       $sStyleHidden_refraccion_oi_eje = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_refraccion_oi_eje = 'display: none;';
   $sStyleReadInp_refraccion_oi_eje = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['refraccion_oi_eje']) && $this->nmgp_cmp_readonly['refraccion_oi_eje'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['refraccion_oi_eje']);
       $sStyleReadLab_refraccion_oi_eje = '';
       $sStyleReadInp_refraccion_oi_eje = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['refraccion_oi_eje']) && $this->nmgp_cmp_hidden['refraccion_oi_eje'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="refraccion_oi_eje" value="<?php echo $this->form_encode_input($refraccion_oi_eje) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_refraccion_oi_eje_line" id="hidden_field_data_refraccion_oi_eje" style="<?php echo $sStyleHidden_refraccion_oi_eje; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_refraccion_oi_eje_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_refraccion_oi_eje_label" style=""><span id="id_label_refraccion_oi_eje"><?php echo $this->nm_new_label['refraccion_oi_eje']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["refraccion_oi_eje"]) &&  $this->nmgp_cmp_readonly["refraccion_oi_eje"] == "on") { 

 ?>
<input type="hidden" name="refraccion_oi_eje" value="<?php echo $this->form_encode_input($refraccion_oi_eje) . "\">" . $refraccion_oi_eje . ""; ?>
<?php } else { ?>
<span id="id_read_on_refraccion_oi_eje" class="sc-ui-readonly-refraccion_oi_eje css_refraccion_oi_eje_line" style="<?php echo $sStyleReadLab_refraccion_oi_eje; ?>"><?php echo $this->form_format_readonly("refraccion_oi_eje", $this->form_encode_input($this->refraccion_oi_eje)); ?></span><span id="id_read_off_refraccion_oi_eje" class="css_read_off_refraccion_oi_eje<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_refraccion_oi_eje; ?>">
 <input class="sc-js-input scFormObjectOdd css_refraccion_oi_eje_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_refraccion_oi_eje" type=text name="refraccion_oi_eje" value="<?php echo $this->form_encode_input($refraccion_oi_eje) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=5"; } ?> alt="{datatype: 'decimal', maxLength: 5, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['refraccion_oi_eje']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['refraccion_oi_eje']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['refraccion_oi_eje']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['refraccion_oi_eje']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_refraccion_oi_eje_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_refraccion_oi_eje_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_refraccion_oi_eje_dumb = ('' == $sStyleHidden_refraccion_oi_eje) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_refraccion_oi_eje_dumb" style="<?php echo $sStyleHidden_refraccion_oi_eje_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_28"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_28"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_28" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">OJO IZQUIERDO VP</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['av_20_12']))
    {
        $this->nm_new_label['av_20_12'] = "AV";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $av_20_12 = $this->av_20_12;
   $sStyleHidden_av_20_12 = '';
   if (isset($this->nmgp_cmp_hidden['av_20_12']) && $this->nmgp_cmp_hidden['av_20_12'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['av_20_12']);
       $sStyleHidden_av_20_12 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_av_20_12 = 'display: none;';
   $sStyleReadInp_av_20_12 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['av_20_12']) && $this->nmgp_cmp_readonly['av_20_12'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['av_20_12']);
       $sStyleReadLab_av_20_12 = '';
       $sStyleReadInp_av_20_12 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['av_20_12']) && $this->nmgp_cmp_hidden['av_20_12'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="av_20_12" value="<?php echo $this->form_encode_input($av_20_12) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_av_20_12_line" id="hidden_field_data_av_20_12" style="<?php echo $sStyleHidden_av_20_12; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_av_20_12_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_av_20_12_label" style=""><span id="id_label_av_20_12"><?php echo $this->nm_new_label['av_20_12']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["av_20_12"]) &&  $this->nmgp_cmp_readonly["av_20_12"] == "on") { 

 ?>
<input type="hidden" name="av_20_12" value="<?php echo $this->form_encode_input($av_20_12) . "\">" . $av_20_12 . ""; ?>
<?php } else { ?>
<span id="id_read_on_av_20_12" class="sc-ui-readonly-av_20_12 css_av_20_12_line" style="<?php echo $sStyleReadLab_av_20_12; ?>"><?php echo $this->form_format_readonly("av_20_12", $this->form_encode_input($this->av_20_12)); ?></span><span id="id_read_off_av_20_12" class="css_read_off_av_20_12<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_av_20_12; ?>">
 <input class="sc-js-input scFormObjectOdd css_av_20_12_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_av_20_12" type=text name="av_20_12" value="<?php echo $this->form_encode_input($av_20_12) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_av_20_12_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_av_20_12_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['refraccion_oi_av']))
    {
        $this->nm_new_label['refraccion_oi_av'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $refraccion_oi_av = $this->refraccion_oi_av;
   $sStyleHidden_refraccion_oi_av = '';
   if (isset($this->nmgp_cmp_hidden['refraccion_oi_av']) && $this->nmgp_cmp_hidden['refraccion_oi_av'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['refraccion_oi_av']);
       $sStyleHidden_refraccion_oi_av = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_refraccion_oi_av = 'display: none;';
   $sStyleReadInp_refraccion_oi_av = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['refraccion_oi_av']) && $this->nmgp_cmp_readonly['refraccion_oi_av'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['refraccion_oi_av']);
       $sStyleReadLab_refraccion_oi_av = '';
       $sStyleReadInp_refraccion_oi_av = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['refraccion_oi_av']) && $this->nmgp_cmp_hidden['refraccion_oi_av'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="refraccion_oi_av" value="<?php echo $this->form_encode_input($refraccion_oi_av) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_refraccion_oi_av_line" id="hidden_field_data_refraccion_oi_av" style="<?php echo $sStyleHidden_refraccion_oi_av; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_refraccion_oi_av_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_refraccion_oi_av_label" style=""><span id="id_label_refraccion_oi_av"><?php echo $this->nm_new_label['refraccion_oi_av']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["refraccion_oi_av"]) &&  $this->nmgp_cmp_readonly["refraccion_oi_av"] == "on") { 

 ?>
<input type="hidden" name="refraccion_oi_av" value="<?php echo $this->form_encode_input($refraccion_oi_av) . "\">" . $refraccion_oi_av . ""; ?>
<?php } else { ?>
<span id="id_read_on_refraccion_oi_av" class="sc-ui-readonly-refraccion_oi_av css_refraccion_oi_av_line" style="<?php echo $sStyleReadLab_refraccion_oi_av; ?>"><?php echo $this->form_format_readonly("refraccion_oi_av", $this->form_encode_input($this->refraccion_oi_av)); ?></span><span id="id_read_off_refraccion_oi_av" class="css_read_off_refraccion_oi_av<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_refraccion_oi_av; ?>">
 <input class="sc-js-input scFormObjectOdd css_refraccion_oi_av_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_refraccion_oi_av" type=text name="refraccion_oi_av" value="<?php echo $this->form_encode_input($refraccion_oi_av) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=2"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['refraccion_oi_av']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['refraccion_oi_av']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['refraccion_oi_av']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_refraccion_oi_av_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_refraccion_oi_av_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_refraccion_oi_av_dumb = ('' == $sStyleHidden_refraccion_oi_av) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_refraccion_oi_av_dumb" style="<?php echo $sStyleHidden_refraccion_oi_av_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_29"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_29"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_29" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['refraccion_oi_estatica']))
    {
        $this->nm_new_label['refraccion_oi_estatica'] = "ESTATICA";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $refraccion_oi_estatica = $this->refraccion_oi_estatica;
   $sStyleHidden_refraccion_oi_estatica = '';
   if (isset($this->nmgp_cmp_hidden['refraccion_oi_estatica']) && $this->nmgp_cmp_hidden['refraccion_oi_estatica'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['refraccion_oi_estatica']);
       $sStyleHidden_refraccion_oi_estatica = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_refraccion_oi_estatica = 'display: none;';
   $sStyleReadInp_refraccion_oi_estatica = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['refraccion_oi_estatica']) && $this->nmgp_cmp_readonly['refraccion_oi_estatica'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['refraccion_oi_estatica']);
       $sStyleReadLab_refraccion_oi_estatica = '';
       $sStyleReadInp_refraccion_oi_estatica = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['refraccion_oi_estatica']) && $this->nmgp_cmp_hidden['refraccion_oi_estatica'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="refraccion_oi_estatica" value="<?php echo $this->form_encode_input($refraccion_oi_estatica) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_refraccion_oi_estatica_line" id="hidden_field_data_refraccion_oi_estatica" style="<?php echo $sStyleHidden_refraccion_oi_estatica; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_refraccion_oi_estatica_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_refraccion_oi_estatica_label" style=""><span id="id_label_refraccion_oi_estatica"><?php echo $this->nm_new_label['refraccion_oi_estatica']; ?></span></span><br>
<?php
$refraccion_oi_estatica_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($refraccion_oi_estatica));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["refraccion_oi_estatica"]) &&  $this->nmgp_cmp_readonly["refraccion_oi_estatica"] == "on") { 

 ?>
<input type="hidden" name="refraccion_oi_estatica" value="<?php echo $this->form_encode_input($refraccion_oi_estatica) . "\">" . $refraccion_oi_estatica_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_refraccion_oi_estatica" class="sc-ui-readonly-refraccion_oi_estatica css_refraccion_oi_estatica_line" style="<?php echo $sStyleReadLab_refraccion_oi_estatica; ?>"><?php echo $this->form_format_readonly("refraccion_oi_estatica", $this->form_encode_input($refraccion_oi_estatica_val)); ?></span><span id="id_read_off_refraccion_oi_estatica" class="css_read_off_refraccion_oi_estatica<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_refraccion_oi_estatica; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_refraccion_oi_estatica_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="refraccion_oi_estatica" id="id_sc_field_refraccion_oi_estatica" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $refraccion_oi_estatica; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_refraccion_oi_estatica_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_refraccion_oi_estatica_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_refraccion_oi_estatica_dumb = ('' == $sStyleHidden_refraccion_oi_estatica) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_refraccion_oi_estatica_dumb" style="<?php echo $sStyleHidden_refraccion_oi_estatica_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_30"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_30"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_30" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">TEST COLOR</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['test_color']))
    {
        $this->nm_new_label['test_color'] = "TEST COLOR";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $test_color = $this->test_color;
   $sStyleHidden_test_color = '';
   if (isset($this->nmgp_cmp_hidden['test_color']) && $this->nmgp_cmp_hidden['test_color'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['test_color']);
       $sStyleHidden_test_color = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_test_color = 'display: none;';
   $sStyleReadInp_test_color = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['test_color']) && $this->nmgp_cmp_readonly['test_color'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['test_color']);
       $sStyleReadLab_test_color = '';
       $sStyleReadInp_test_color = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['test_color']) && $this->nmgp_cmp_hidden['test_color'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="test_color" value="<?php echo $this->form_encode_input($test_color) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_test_color_line" id="hidden_field_data_test_color" style="<?php echo $sStyleHidden_test_color; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_test_color_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_test_color_label" style=""><span id="id_label_test_color"><?php echo $this->nm_new_label['test_color']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["test_color"]) &&  $this->nmgp_cmp_readonly["test_color"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_test_color']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_test_color'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_test_color']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_test_color'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_test_color']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_test_color'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_test_color']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_test_color'] = array(); 
    }

   $old_value_rx_uso_od_esf = $this->rx_uso_od_esf;
   $old_value_rx_uso_od_cil = $this->rx_uso_od_cil;
   $old_value_rx_uso_od_eje = $this->rx_uso_od_eje;
   $old_value_rx_uso_od_av = $this->rx_uso_od_av;
   $old_value_rx_uso_od_add = $this->rx_uso_od_add;
   $old_value_rx_uso_od_av1 = $this->rx_uso_od_av1;
   $old_value_rx_uso_oi_esf = $this->rx_uso_oi_esf;
   $old_value_rx_uso_oi_cil = $this->rx_uso_oi_cil;
   $old_value_rx_uso_oi_eje = $this->rx_uso_oi_eje;
   $old_value_rx_uso_oi_av = $this->rx_uso_oi_av;
   $old_value_rx_uso_oi_add = $this->rx_uso_oi_add;
   $old_value_rx_uso_oi_av1 = $this->rx_uso_oi_av1;
   $old_value_av_sinrx_od_vl = $this->av_sinrx_od_vl;
   $old_value_av_sinrx_od_vp = $this->av_sinrx_od_vp;
   $old_value_av_sinrx_od_ph = $this->av_sinrx_od_ph;
   $old_value_av_sinrx_oi_vl = $this->av_sinrx_oi_vl;
   $old_value_av_sinrx_oi_vp = $this->av_sinrx_oi_vp;
   $old_value_av_sinrx_oi_ph = $this->av_sinrx_oi_ph;
   $old_value_refraccion_od_esf = $this->refraccion_od_esf;
   $old_value_refraccion_od_cil = $this->refraccion_od_cil;
   $old_value_refraccion_od_eje = $this->refraccion_od_eje;
   $old_value_refraccion_od_av = $this->refraccion_od_av;
   $old_value_refraccion_oi_esf = $this->refraccion_oi_esf;
   $old_value_refraccion_oi_cil = $this->refraccion_oi_cil;
   $old_value_refraccion_oi_eje = $this->refraccion_oi_eje;
   $old_value_refraccion_oi_av = $this->refraccion_oi_av;
   $old_value_rx_final_od_esf = $this->rx_final_od_esf;
   $old_value_rx_final_od_cil = $this->rx_final_od_cil;
   $old_value_rx_final_od_eje = $this->rx_final_od_eje;
   $old_value_rx_final_od_av = $this->rx_final_od_av;
   $old_value_rx_final_od_add = $this->rx_final_od_add;
   $old_value_rx_final_od_av1 = $this->rx_final_od_av1;
   $old_value_dp_od_1 = $this->dp_od_1;
   $old_value_dp_od = $this->dp_od;
   $old_value_rx_final_oi_esf = $this->rx_final_oi_esf;
   $old_value_rx_final_oi_cil = $this->rx_final_oi_cil;
   $old_value_rx_final_oi_eje = $this->rx_final_oi_eje;
   $old_value_rx_final_oi_av = $this->rx_final_oi_av;
   $old_value_rx_final_oi_add = $this->rx_final_oi_add;
   $old_value_rx_final_oi_av1 = $this->rx_final_oi_av1;
   $old_value_dp_oi_1 = $this->dp_oi_1;
   $old_value_dp_oi = $this->dp_oi;
   $old_value_rx_lc_od_esf = $this->rx_lc_od_esf;
   $old_value_rx_lc_od_cil = $this->rx_lc_od_cil;
   $old_value_rx_lc_od_eje = $this->rx_lc_od_eje;
   $old_value_rx_lc_oi_esf = $this->rx_lc_oi_esf;
   $old_value_rx_lc_oi_cil = $this->rx_lc_oi_cil;
   $old_value_rx_lc_oi_eje = $this->rx_lc_oi_eje;
   $old_value_enf_cie10 = $this->enf_cie10;
   $old_value_fecha_control = $this->fecha_control;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_rx_uso_od_esf = $this->rx_uso_od_esf;
   $unformatted_value_rx_uso_od_cil = $this->rx_uso_od_cil;
   $unformatted_value_rx_uso_od_eje = $this->rx_uso_od_eje;
   $unformatted_value_rx_uso_od_av = $this->rx_uso_od_av;
   $unformatted_value_rx_uso_od_add = $this->rx_uso_od_add;
   $unformatted_value_rx_uso_od_av1 = $this->rx_uso_od_av1;
   $unformatted_value_rx_uso_oi_esf = $this->rx_uso_oi_esf;
   $unformatted_value_rx_uso_oi_cil = $this->rx_uso_oi_cil;
   $unformatted_value_rx_uso_oi_eje = $this->rx_uso_oi_eje;
   $unformatted_value_rx_uso_oi_av = $this->rx_uso_oi_av;
   $unformatted_value_rx_uso_oi_add = $this->rx_uso_oi_add;
   $unformatted_value_rx_uso_oi_av1 = $this->rx_uso_oi_av1;
   $unformatted_value_av_sinrx_od_vl = $this->av_sinrx_od_vl;
   $unformatted_value_av_sinrx_od_vp = $this->av_sinrx_od_vp;
   $unformatted_value_av_sinrx_od_ph = $this->av_sinrx_od_ph;
   $unformatted_value_av_sinrx_oi_vl = $this->av_sinrx_oi_vl;
   $unformatted_value_av_sinrx_oi_vp = $this->av_sinrx_oi_vp;
   $unformatted_value_av_sinrx_oi_ph = $this->av_sinrx_oi_ph;
   $unformatted_value_refraccion_od_esf = $this->refraccion_od_esf;
   $unformatted_value_refraccion_od_cil = $this->refraccion_od_cil;
   $unformatted_value_refraccion_od_eje = $this->refraccion_od_eje;
   $unformatted_value_refraccion_od_av = $this->refraccion_od_av;
   $unformatted_value_refraccion_oi_esf = $this->refraccion_oi_esf;
   $unformatted_value_refraccion_oi_cil = $this->refraccion_oi_cil;
   $unformatted_value_refraccion_oi_eje = $this->refraccion_oi_eje;
   $unformatted_value_refraccion_oi_av = $this->refraccion_oi_av;
   $unformatted_value_rx_final_od_esf = $this->rx_final_od_esf;
   $unformatted_value_rx_final_od_cil = $this->rx_final_od_cil;
   $unformatted_value_rx_final_od_eje = $this->rx_final_od_eje;
   $unformatted_value_rx_final_od_av = $this->rx_final_od_av;
   $unformatted_value_rx_final_od_add = $this->rx_final_od_add;
   $unformatted_value_rx_final_od_av1 = $this->rx_final_od_av1;
   $unformatted_value_dp_od_1 = $this->dp_od_1;
   $unformatted_value_dp_od = $this->dp_od;
   $unformatted_value_rx_final_oi_esf = $this->rx_final_oi_esf;
   $unformatted_value_rx_final_oi_cil = $this->rx_final_oi_cil;
   $unformatted_value_rx_final_oi_eje = $this->rx_final_oi_eje;
   $unformatted_value_rx_final_oi_av = $this->rx_final_oi_av;
   $unformatted_value_rx_final_oi_add = $this->rx_final_oi_add;
   $unformatted_value_rx_final_oi_av1 = $this->rx_final_oi_av1;
   $unformatted_value_dp_oi_1 = $this->dp_oi_1;
   $unformatted_value_dp_oi = $this->dp_oi;
   $unformatted_value_rx_lc_od_esf = $this->rx_lc_od_esf;
   $unformatted_value_rx_lc_od_cil = $this->rx_lc_od_cil;
   $unformatted_value_rx_lc_od_eje = $this->rx_lc_od_eje;
   $unformatted_value_rx_lc_oi_esf = $this->rx_lc_oi_esf;
   $unformatted_value_rx_lc_oi_cil = $this->rx_lc_oi_cil;
   $unformatted_value_rx_lc_oi_eje = $this->rx_lc_oi_eje;
   $unformatted_value_enf_cie10 = $this->enf_cie10;
   $unformatted_value_fecha_control = $this->fecha_control;

   $nm_comando = "SELECT id_normal, descripcion  FROM gs_list_normal  ORDER BY id_normal";

   $this->rx_uso_od_esf = $old_value_rx_uso_od_esf;
   $this->rx_uso_od_cil = $old_value_rx_uso_od_cil;
   $this->rx_uso_od_eje = $old_value_rx_uso_od_eje;
   $this->rx_uso_od_av = $old_value_rx_uso_od_av;
   $this->rx_uso_od_add = $old_value_rx_uso_od_add;
   $this->rx_uso_od_av1 = $old_value_rx_uso_od_av1;
   $this->rx_uso_oi_esf = $old_value_rx_uso_oi_esf;
   $this->rx_uso_oi_cil = $old_value_rx_uso_oi_cil;
   $this->rx_uso_oi_eje = $old_value_rx_uso_oi_eje;
   $this->rx_uso_oi_av = $old_value_rx_uso_oi_av;
   $this->rx_uso_oi_add = $old_value_rx_uso_oi_add;
   $this->rx_uso_oi_av1 = $old_value_rx_uso_oi_av1;
   $this->av_sinrx_od_vl = $old_value_av_sinrx_od_vl;
   $this->av_sinrx_od_vp = $old_value_av_sinrx_od_vp;
   $this->av_sinrx_od_ph = $old_value_av_sinrx_od_ph;
   $this->av_sinrx_oi_vl = $old_value_av_sinrx_oi_vl;
   $this->av_sinrx_oi_vp = $old_value_av_sinrx_oi_vp;
   $this->av_sinrx_oi_ph = $old_value_av_sinrx_oi_ph;
   $this->refraccion_od_esf = $old_value_refraccion_od_esf;
   $this->refraccion_od_cil = $old_value_refraccion_od_cil;
   $this->refraccion_od_eje = $old_value_refraccion_od_eje;
   $this->refraccion_od_av = $old_value_refraccion_od_av;
   $this->refraccion_oi_esf = $old_value_refraccion_oi_esf;
   $this->refraccion_oi_cil = $old_value_refraccion_oi_cil;
   $this->refraccion_oi_eje = $old_value_refraccion_oi_eje;
   $this->refraccion_oi_av = $old_value_refraccion_oi_av;
   $this->rx_final_od_esf = $old_value_rx_final_od_esf;
   $this->rx_final_od_cil = $old_value_rx_final_od_cil;
   $this->rx_final_od_eje = $old_value_rx_final_od_eje;
   $this->rx_final_od_av = $old_value_rx_final_od_av;
   $this->rx_final_od_add = $old_value_rx_final_od_add;
   $this->rx_final_od_av1 = $old_value_rx_final_od_av1;
   $this->dp_od_1 = $old_value_dp_od_1;
   $this->dp_od = $old_value_dp_od;
   $this->rx_final_oi_esf = $old_value_rx_final_oi_esf;
   $this->rx_final_oi_cil = $old_value_rx_final_oi_cil;
   $this->rx_final_oi_eje = $old_value_rx_final_oi_eje;
   $this->rx_final_oi_av = $old_value_rx_final_oi_av;
   $this->rx_final_oi_add = $old_value_rx_final_oi_add;
   $this->rx_final_oi_av1 = $old_value_rx_final_oi_av1;
   $this->dp_oi_1 = $old_value_dp_oi_1;
   $this->dp_oi = $old_value_dp_oi;
   $this->rx_lc_od_esf = $old_value_rx_lc_od_esf;
   $this->rx_lc_od_cil = $old_value_rx_lc_od_cil;
   $this->rx_lc_od_eje = $old_value_rx_lc_od_eje;
   $this->rx_lc_oi_esf = $old_value_rx_lc_oi_esf;
   $this->rx_lc_oi_cil = $old_value_rx_lc_oi_cil;
   $this->rx_lc_oi_eje = $old_value_rx_lc_oi_eje;
   $this->enf_cie10 = $old_value_enf_cie10;
   $this->fecha_control = $old_value_fecha_control;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_test_color'][] = $rs->fields[0];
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
   $test_color_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->test_color_1))
          {
              foreach ($this->test_color_1 as $tmp_test_color)
              {
                  if (trim($tmp_test_color) === trim($cadaselect[1])) { $test_color_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->test_color) === trim($cadaselect[1])) { $test_color_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="test_color" value="<?php echo $this->form_encode_input($test_color) . "\">" . $test_color_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_test_color();
   $x = 0 ; 
   $test_color_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->test_color_1))
          {
              foreach ($this->test_color_1 as $tmp_test_color)
              {
                  if (trim($tmp_test_color) === trim($cadaselect[1])) { $test_color_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->test_color) === trim($cadaselect[1])) { $test_color_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_test_color\" class=\"css_test_color_line\" style=\"" .  $sStyleReadLab_test_color . "\">" . $this->form_format_readonly("test_color", $this->form_encode_input($test_color_look)) . "</span><span id=\"id_read_off_test_color\" class=\"css_read_off_test_color css_test_color_line\" style=\"" . $sStyleReadInp_test_color . "\">";
   echo "<div id=\"idAjaxRadio_test_color\" class=\"css_test_color_line\" style=\"display: inline-block\">\r\n";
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
          echo "  <td class=\"scFormDataFontOdd css_test_color_line\">\r\n";
          $tempOptionId = "id-opt-test_color-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"test_color\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-test_color sc-ui-radio-test_color\"";
          if (trim($this->test_color) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->test_color)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_test_color_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_test_color_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['test_color_observaciones']))
    {
        $this->nm_new_label['test_color_observaciones'] = "Observaciones";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $test_color_observaciones = $this->test_color_observaciones;
   $sStyleHidden_test_color_observaciones = '';
   if (isset($this->nmgp_cmp_hidden['test_color_observaciones']) && $this->nmgp_cmp_hidden['test_color_observaciones'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['test_color_observaciones']);
       $sStyleHidden_test_color_observaciones = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_test_color_observaciones = 'display: none;';
   $sStyleReadInp_test_color_observaciones = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['test_color_observaciones']) && $this->nmgp_cmp_readonly['test_color_observaciones'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['test_color_observaciones']);
       $sStyleReadLab_test_color_observaciones = '';
       $sStyleReadInp_test_color_observaciones = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['test_color_observaciones']) && $this->nmgp_cmp_hidden['test_color_observaciones'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="test_color_observaciones" value="<?php echo $this->form_encode_input($test_color_observaciones) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_test_color_observaciones_line" id="hidden_field_data_test_color_observaciones" style="<?php echo $sStyleHidden_test_color_observaciones; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_test_color_observaciones_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_test_color_observaciones_label" style=""><span id="id_label_test_color_observaciones"><?php echo $this->nm_new_label['test_color_observaciones']; ?></span></span><br>
<?php
$test_color_observaciones_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($test_color_observaciones));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["test_color_observaciones"]) &&  $this->nmgp_cmp_readonly["test_color_observaciones"] == "on") { 

 ?>
<input type="hidden" name="test_color_observaciones" value="<?php echo $this->form_encode_input($test_color_observaciones) . "\">" . $test_color_observaciones_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_test_color_observaciones" class="sc-ui-readonly-test_color_observaciones css_test_color_observaciones_line" style="<?php echo $sStyleReadLab_test_color_observaciones; ?>"><?php echo $this->form_format_readonly("test_color_observaciones", $this->form_encode_input($test_color_observaciones_val)); ?></span><span id="id_read_off_test_color_observaciones" class="css_read_off_test_color_observaciones<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_test_color_observaciones; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_test_color_observaciones_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="test_color_observaciones" id="id_sc_field_test_color_observaciones" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $test_color_observaciones; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_test_color_observaciones_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_test_color_observaciones_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_test_color_observaciones_dumb = ('' == $sStyleHidden_test_color_observaciones) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_test_color_observaciones_dumb" style="<?php echo $sStyleHidden_test_color_observaciones_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_31"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_31"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_31" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">ESTEROPSIS</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['esteropsis']))
    {
        $this->nm_new_label['esteropsis'] = "ESTEROPSIS";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $esteropsis = $this->esteropsis;
   $sStyleHidden_esteropsis = '';
   if (isset($this->nmgp_cmp_hidden['esteropsis']) && $this->nmgp_cmp_hidden['esteropsis'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['esteropsis']);
       $sStyleHidden_esteropsis = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_esteropsis = 'display: none;';
   $sStyleReadInp_esteropsis = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['esteropsis']) && $this->nmgp_cmp_readonly['esteropsis'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['esteropsis']);
       $sStyleReadLab_esteropsis = '';
       $sStyleReadInp_esteropsis = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['esteropsis']) && $this->nmgp_cmp_hidden['esteropsis'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="esteropsis" value="<?php echo $this->form_encode_input($esteropsis) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_esteropsis_line" id="hidden_field_data_esteropsis" style="<?php echo $sStyleHidden_esteropsis; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_esteropsis_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_esteropsis_label" style=""><span id="id_label_esteropsis"><?php echo $this->nm_new_label['esteropsis']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["esteropsis"]) &&  $this->nmgp_cmp_readonly["esteropsis"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_esteropsis']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_esteropsis'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_esteropsis']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_esteropsis'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_esteropsis']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_esteropsis'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_esteropsis']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_esteropsis'] = array(); 
    }

   $old_value_rx_uso_od_esf = $this->rx_uso_od_esf;
   $old_value_rx_uso_od_cil = $this->rx_uso_od_cil;
   $old_value_rx_uso_od_eje = $this->rx_uso_od_eje;
   $old_value_rx_uso_od_av = $this->rx_uso_od_av;
   $old_value_rx_uso_od_add = $this->rx_uso_od_add;
   $old_value_rx_uso_od_av1 = $this->rx_uso_od_av1;
   $old_value_rx_uso_oi_esf = $this->rx_uso_oi_esf;
   $old_value_rx_uso_oi_cil = $this->rx_uso_oi_cil;
   $old_value_rx_uso_oi_eje = $this->rx_uso_oi_eje;
   $old_value_rx_uso_oi_av = $this->rx_uso_oi_av;
   $old_value_rx_uso_oi_add = $this->rx_uso_oi_add;
   $old_value_rx_uso_oi_av1 = $this->rx_uso_oi_av1;
   $old_value_av_sinrx_od_vl = $this->av_sinrx_od_vl;
   $old_value_av_sinrx_od_vp = $this->av_sinrx_od_vp;
   $old_value_av_sinrx_od_ph = $this->av_sinrx_od_ph;
   $old_value_av_sinrx_oi_vl = $this->av_sinrx_oi_vl;
   $old_value_av_sinrx_oi_vp = $this->av_sinrx_oi_vp;
   $old_value_av_sinrx_oi_ph = $this->av_sinrx_oi_ph;
   $old_value_refraccion_od_esf = $this->refraccion_od_esf;
   $old_value_refraccion_od_cil = $this->refraccion_od_cil;
   $old_value_refraccion_od_eje = $this->refraccion_od_eje;
   $old_value_refraccion_od_av = $this->refraccion_od_av;
   $old_value_refraccion_oi_esf = $this->refraccion_oi_esf;
   $old_value_refraccion_oi_cil = $this->refraccion_oi_cil;
   $old_value_refraccion_oi_eje = $this->refraccion_oi_eje;
   $old_value_refraccion_oi_av = $this->refraccion_oi_av;
   $old_value_rx_final_od_esf = $this->rx_final_od_esf;
   $old_value_rx_final_od_cil = $this->rx_final_od_cil;
   $old_value_rx_final_od_eje = $this->rx_final_od_eje;
   $old_value_rx_final_od_av = $this->rx_final_od_av;
   $old_value_rx_final_od_add = $this->rx_final_od_add;
   $old_value_rx_final_od_av1 = $this->rx_final_od_av1;
   $old_value_dp_od_1 = $this->dp_od_1;
   $old_value_dp_od = $this->dp_od;
   $old_value_rx_final_oi_esf = $this->rx_final_oi_esf;
   $old_value_rx_final_oi_cil = $this->rx_final_oi_cil;
   $old_value_rx_final_oi_eje = $this->rx_final_oi_eje;
   $old_value_rx_final_oi_av = $this->rx_final_oi_av;
   $old_value_rx_final_oi_add = $this->rx_final_oi_add;
   $old_value_rx_final_oi_av1 = $this->rx_final_oi_av1;
   $old_value_dp_oi_1 = $this->dp_oi_1;
   $old_value_dp_oi = $this->dp_oi;
   $old_value_rx_lc_od_esf = $this->rx_lc_od_esf;
   $old_value_rx_lc_od_cil = $this->rx_lc_od_cil;
   $old_value_rx_lc_od_eje = $this->rx_lc_od_eje;
   $old_value_rx_lc_oi_esf = $this->rx_lc_oi_esf;
   $old_value_rx_lc_oi_cil = $this->rx_lc_oi_cil;
   $old_value_rx_lc_oi_eje = $this->rx_lc_oi_eje;
   $old_value_enf_cie10 = $this->enf_cie10;
   $old_value_fecha_control = $this->fecha_control;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_rx_uso_od_esf = $this->rx_uso_od_esf;
   $unformatted_value_rx_uso_od_cil = $this->rx_uso_od_cil;
   $unformatted_value_rx_uso_od_eje = $this->rx_uso_od_eje;
   $unformatted_value_rx_uso_od_av = $this->rx_uso_od_av;
   $unformatted_value_rx_uso_od_add = $this->rx_uso_od_add;
   $unformatted_value_rx_uso_od_av1 = $this->rx_uso_od_av1;
   $unformatted_value_rx_uso_oi_esf = $this->rx_uso_oi_esf;
   $unformatted_value_rx_uso_oi_cil = $this->rx_uso_oi_cil;
   $unformatted_value_rx_uso_oi_eje = $this->rx_uso_oi_eje;
   $unformatted_value_rx_uso_oi_av = $this->rx_uso_oi_av;
   $unformatted_value_rx_uso_oi_add = $this->rx_uso_oi_add;
   $unformatted_value_rx_uso_oi_av1 = $this->rx_uso_oi_av1;
   $unformatted_value_av_sinrx_od_vl = $this->av_sinrx_od_vl;
   $unformatted_value_av_sinrx_od_vp = $this->av_sinrx_od_vp;
   $unformatted_value_av_sinrx_od_ph = $this->av_sinrx_od_ph;
   $unformatted_value_av_sinrx_oi_vl = $this->av_sinrx_oi_vl;
   $unformatted_value_av_sinrx_oi_vp = $this->av_sinrx_oi_vp;
   $unformatted_value_av_sinrx_oi_ph = $this->av_sinrx_oi_ph;
   $unformatted_value_refraccion_od_esf = $this->refraccion_od_esf;
   $unformatted_value_refraccion_od_cil = $this->refraccion_od_cil;
   $unformatted_value_refraccion_od_eje = $this->refraccion_od_eje;
   $unformatted_value_refraccion_od_av = $this->refraccion_od_av;
   $unformatted_value_refraccion_oi_esf = $this->refraccion_oi_esf;
   $unformatted_value_refraccion_oi_cil = $this->refraccion_oi_cil;
   $unformatted_value_refraccion_oi_eje = $this->refraccion_oi_eje;
   $unformatted_value_refraccion_oi_av = $this->refraccion_oi_av;
   $unformatted_value_rx_final_od_esf = $this->rx_final_od_esf;
   $unformatted_value_rx_final_od_cil = $this->rx_final_od_cil;
   $unformatted_value_rx_final_od_eje = $this->rx_final_od_eje;
   $unformatted_value_rx_final_od_av = $this->rx_final_od_av;
   $unformatted_value_rx_final_od_add = $this->rx_final_od_add;
   $unformatted_value_rx_final_od_av1 = $this->rx_final_od_av1;
   $unformatted_value_dp_od_1 = $this->dp_od_1;
   $unformatted_value_dp_od = $this->dp_od;
   $unformatted_value_rx_final_oi_esf = $this->rx_final_oi_esf;
   $unformatted_value_rx_final_oi_cil = $this->rx_final_oi_cil;
   $unformatted_value_rx_final_oi_eje = $this->rx_final_oi_eje;
   $unformatted_value_rx_final_oi_av = $this->rx_final_oi_av;
   $unformatted_value_rx_final_oi_add = $this->rx_final_oi_add;
   $unformatted_value_rx_final_oi_av1 = $this->rx_final_oi_av1;
   $unformatted_value_dp_oi_1 = $this->dp_oi_1;
   $unformatted_value_dp_oi = $this->dp_oi;
   $unformatted_value_rx_lc_od_esf = $this->rx_lc_od_esf;
   $unformatted_value_rx_lc_od_cil = $this->rx_lc_od_cil;
   $unformatted_value_rx_lc_od_eje = $this->rx_lc_od_eje;
   $unformatted_value_rx_lc_oi_esf = $this->rx_lc_oi_esf;
   $unformatted_value_rx_lc_oi_cil = $this->rx_lc_oi_cil;
   $unformatted_value_rx_lc_oi_eje = $this->rx_lc_oi_eje;
   $unformatted_value_enf_cie10 = $this->enf_cie10;
   $unformatted_value_fecha_control = $this->fecha_control;

   $nm_comando = "SELECT id_normal, descripcion  FROM gs_list_normal  ORDER BY id_normal";

   $this->rx_uso_od_esf = $old_value_rx_uso_od_esf;
   $this->rx_uso_od_cil = $old_value_rx_uso_od_cil;
   $this->rx_uso_od_eje = $old_value_rx_uso_od_eje;
   $this->rx_uso_od_av = $old_value_rx_uso_od_av;
   $this->rx_uso_od_add = $old_value_rx_uso_od_add;
   $this->rx_uso_od_av1 = $old_value_rx_uso_od_av1;
   $this->rx_uso_oi_esf = $old_value_rx_uso_oi_esf;
   $this->rx_uso_oi_cil = $old_value_rx_uso_oi_cil;
   $this->rx_uso_oi_eje = $old_value_rx_uso_oi_eje;
   $this->rx_uso_oi_av = $old_value_rx_uso_oi_av;
   $this->rx_uso_oi_add = $old_value_rx_uso_oi_add;
   $this->rx_uso_oi_av1 = $old_value_rx_uso_oi_av1;
   $this->av_sinrx_od_vl = $old_value_av_sinrx_od_vl;
   $this->av_sinrx_od_vp = $old_value_av_sinrx_od_vp;
   $this->av_sinrx_od_ph = $old_value_av_sinrx_od_ph;
   $this->av_sinrx_oi_vl = $old_value_av_sinrx_oi_vl;
   $this->av_sinrx_oi_vp = $old_value_av_sinrx_oi_vp;
   $this->av_sinrx_oi_ph = $old_value_av_sinrx_oi_ph;
   $this->refraccion_od_esf = $old_value_refraccion_od_esf;
   $this->refraccion_od_cil = $old_value_refraccion_od_cil;
   $this->refraccion_od_eje = $old_value_refraccion_od_eje;
   $this->refraccion_od_av = $old_value_refraccion_od_av;
   $this->refraccion_oi_esf = $old_value_refraccion_oi_esf;
   $this->refraccion_oi_cil = $old_value_refraccion_oi_cil;
   $this->refraccion_oi_eje = $old_value_refraccion_oi_eje;
   $this->refraccion_oi_av = $old_value_refraccion_oi_av;
   $this->rx_final_od_esf = $old_value_rx_final_od_esf;
   $this->rx_final_od_cil = $old_value_rx_final_od_cil;
   $this->rx_final_od_eje = $old_value_rx_final_od_eje;
   $this->rx_final_od_av = $old_value_rx_final_od_av;
   $this->rx_final_od_add = $old_value_rx_final_od_add;
   $this->rx_final_od_av1 = $old_value_rx_final_od_av1;
   $this->dp_od_1 = $old_value_dp_od_1;
   $this->dp_od = $old_value_dp_od;
   $this->rx_final_oi_esf = $old_value_rx_final_oi_esf;
   $this->rx_final_oi_cil = $old_value_rx_final_oi_cil;
   $this->rx_final_oi_eje = $old_value_rx_final_oi_eje;
   $this->rx_final_oi_av = $old_value_rx_final_oi_av;
   $this->rx_final_oi_add = $old_value_rx_final_oi_add;
   $this->rx_final_oi_av1 = $old_value_rx_final_oi_av1;
   $this->dp_oi_1 = $old_value_dp_oi_1;
   $this->dp_oi = $old_value_dp_oi;
   $this->rx_lc_od_esf = $old_value_rx_lc_od_esf;
   $this->rx_lc_od_cil = $old_value_rx_lc_od_cil;
   $this->rx_lc_od_eje = $old_value_rx_lc_od_eje;
   $this->rx_lc_oi_esf = $old_value_rx_lc_oi_esf;
   $this->rx_lc_oi_cil = $old_value_rx_lc_oi_cil;
   $this->rx_lc_oi_eje = $old_value_rx_lc_oi_eje;
   $this->enf_cie10 = $old_value_enf_cie10;
   $this->fecha_control = $old_value_fecha_control;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_esteropsis'][] = $rs->fields[0];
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
   $esteropsis_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->esteropsis_1))
          {
              foreach ($this->esteropsis_1 as $tmp_esteropsis)
              {
                  if (trim($tmp_esteropsis) === trim($cadaselect[1])) { $esteropsis_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->esteropsis) === trim($cadaselect[1])) { $esteropsis_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="esteropsis" value="<?php echo $this->form_encode_input($esteropsis) . "\">" . $esteropsis_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_esteropsis();
   $x = 0 ; 
   $esteropsis_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->esteropsis_1))
          {
              foreach ($this->esteropsis_1 as $tmp_esteropsis)
              {
                  if (trim($tmp_esteropsis) === trim($cadaselect[1])) { $esteropsis_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->esteropsis) === trim($cadaselect[1])) { $esteropsis_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_esteropsis\" class=\"css_esteropsis_line\" style=\"" .  $sStyleReadLab_esteropsis . "\">" . $this->form_format_readonly("esteropsis", $this->form_encode_input($esteropsis_look)) . "</span><span id=\"id_read_off_esteropsis\" class=\"css_read_off_esteropsis css_esteropsis_line\" style=\"" . $sStyleReadInp_esteropsis . "\">";
   echo "<div id=\"idAjaxRadio_esteropsis\" class=\"css_esteropsis_line\" style=\"display: inline-block\">\r\n";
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
          echo "  <td class=\"scFormDataFontOdd css_esteropsis_line\">\r\n";
          $tempOptionId = "id-opt-esteropsis-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"esteropsis\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-esteropsis sc-ui-radio-esteropsis\"";
          if (trim($this->esteropsis) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->esteropsis)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_esteropsis_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_esteropsis_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['esteropsis_observaciones']))
    {
        $this->nm_new_label['esteropsis_observaciones'] = "Observaciones";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $esteropsis_observaciones = $this->esteropsis_observaciones;
   $sStyleHidden_esteropsis_observaciones = '';
   if (isset($this->nmgp_cmp_hidden['esteropsis_observaciones']) && $this->nmgp_cmp_hidden['esteropsis_observaciones'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['esteropsis_observaciones']);
       $sStyleHidden_esteropsis_observaciones = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_esteropsis_observaciones = 'display: none;';
   $sStyleReadInp_esteropsis_observaciones = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['esteropsis_observaciones']) && $this->nmgp_cmp_readonly['esteropsis_observaciones'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['esteropsis_observaciones']);
       $sStyleReadLab_esteropsis_observaciones = '';
       $sStyleReadInp_esteropsis_observaciones = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['esteropsis_observaciones']) && $this->nmgp_cmp_hidden['esteropsis_observaciones'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="esteropsis_observaciones" value="<?php echo $this->form_encode_input($esteropsis_observaciones) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_esteropsis_observaciones_line" id="hidden_field_data_esteropsis_observaciones" style="<?php echo $sStyleHidden_esteropsis_observaciones; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_esteropsis_observaciones_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_esteropsis_observaciones_label" style=""><span id="id_label_esteropsis_observaciones"><?php echo $this->nm_new_label['esteropsis_observaciones']; ?></span></span><br>
<?php
$esteropsis_observaciones_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($esteropsis_observaciones));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["esteropsis_observaciones"]) &&  $this->nmgp_cmp_readonly["esteropsis_observaciones"] == "on") { 

 ?>
<input type="hidden" name="esteropsis_observaciones" value="<?php echo $this->form_encode_input($esteropsis_observaciones) . "\">" . $esteropsis_observaciones_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_esteropsis_observaciones" class="sc-ui-readonly-esteropsis_observaciones css_esteropsis_observaciones_line" style="<?php echo $sStyleReadLab_esteropsis_observaciones; ?>"><?php echo $this->form_format_readonly("esteropsis_observaciones", $this->form_encode_input($esteropsis_observaciones_val)); ?></span><span id="id_read_off_esteropsis_observaciones" class="css_read_off_esteropsis_observaciones<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_esteropsis_observaciones; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_esteropsis_observaciones_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="esteropsis_observaciones" id="id_sc_field_esteropsis_observaciones" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $esteropsis_observaciones; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_esteropsis_observaciones_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_esteropsis_observaciones_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_esteropsis_observaciones_dumb = ('' == $sStyleHidden_esteropsis_observaciones) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_esteropsis_observaciones_dumb" style="<?php echo $sStyleHidden_esteropsis_observaciones_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_32"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_32"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_32" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ojo_dominante']))
    {
        $this->nm_new_label['ojo_dominante'] = "OJO DOMINANTE";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ojo_dominante = $this->ojo_dominante;
   $sStyleHidden_ojo_dominante = '';
   if (isset($this->nmgp_cmp_hidden['ojo_dominante']) && $this->nmgp_cmp_hidden['ojo_dominante'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ojo_dominante']);
       $sStyleHidden_ojo_dominante = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ojo_dominante = 'display: none;';
   $sStyleReadInp_ojo_dominante = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ojo_dominante']) && $this->nmgp_cmp_readonly['ojo_dominante'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ojo_dominante']);
       $sStyleReadLab_ojo_dominante = '';
       $sStyleReadInp_ojo_dominante = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ojo_dominante']) && $this->nmgp_cmp_hidden['ojo_dominante'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ojo_dominante" value="<?php echo $this->form_encode_input($ojo_dominante) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ojo_dominante_line" id="hidden_field_data_ojo_dominante" style="<?php echo $sStyleHidden_ojo_dominante; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ojo_dominante_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ojo_dominante_label" style=""><span id="id_label_ojo_dominante"><?php echo $this->nm_new_label['ojo_dominante']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ojo_dominante"]) &&  $this->nmgp_cmp_readonly["ojo_dominante"] == "on") { 

 if ("1" == $this->ojo_dominante) { $ojo_dominante_look = "Derecho";} 
 if ("2" == $this->ojo_dominante) { $ojo_dominante_look = "Izquierdo";} 
?>
<input type="hidden" name="ojo_dominante" value="<?php echo $this->form_encode_input($ojo_dominante) . "\">" . $ojo_dominante_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->ojo_dominante) { $ojo_dominante_look = "Derecho";} 
 if ("2" == $this->ojo_dominante) { $ojo_dominante_look = "Izquierdo";} 
?>
<span id="id_read_on_ojo_dominante"  class="css_ojo_dominante_line" style="<?php echo $sStyleReadLab_ojo_dominante; ?>"><?php echo $this->form_format_readonly("ojo_dominante", $this->form_encode_input($ojo_dominante_look)); ?></span><span id="id_read_off_ojo_dominante" class="css_read_off_ojo_dominante css_ojo_dominante_line" style="<?php echo $sStyleReadInp_ojo_dominante; ?>"><div id="idAjaxRadio_ojo_dominante" style="display: inline-block"  class="css_ojo_dominante_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_ojo_dominante_line"><?php $tempOptionId = "id-opt-ojo_dominante" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-ojo_dominante sc-ui-radio-ojo_dominante" type=radio name="ojo_dominante" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_ojo_dominante'][] = '1'; ?>
<?php  if ("1" == $this->ojo_dominante)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Derecho</label></TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_ojo_dominante_line"><?php $tempOptionId = "id-opt-ojo_dominante" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-ojo_dominante sc-ui-radio-ojo_dominante" type=radio name="ojo_dominante" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_ojo_dominante'][] = '2'; ?>
<?php  if ("2" == $this->ojo_dominante)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Izquierdo</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ojo_dominante_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ojo_dominante_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_ojo_dominante_dumb = ('' == $sStyleHidden_ojo_dominante) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_ojo_dominante_dumb" style="<?php echo $sStyleHidden_ojo_dominante_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_33"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_33"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_33" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['rx_final_lo']))
    {
        $this->nm_new_label['rx_final_lo'] = "RX FINAL LENTES OFTALMICOS";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $rx_final_lo = $this->rx_final_lo;
   $sStyleHidden_rx_final_lo = '';
   if (isset($this->nmgp_cmp_hidden['rx_final_lo']) && $this->nmgp_cmp_hidden['rx_final_lo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['rx_final_lo']);
       $sStyleHidden_rx_final_lo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_rx_final_lo = 'display: none;';
   $sStyleReadInp_rx_final_lo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['rx_final_lo']) && $this->nmgp_cmp_readonly['rx_final_lo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['rx_final_lo']);
       $sStyleReadLab_rx_final_lo = '';
       $sStyleReadInp_rx_final_lo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['rx_final_lo']) && $this->nmgp_cmp_hidden['rx_final_lo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="rx_final_lo" value="<?php echo $this->form_encode_input($rx_final_lo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_rx_final_lo_line" id="hidden_field_data_rx_final_lo" style="<?php echo $sStyleHidden_rx_final_lo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_rx_final_lo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_rx_final_lo_label" style=""><span id="id_label_rx_final_lo"><?php echo $this->nm_new_label['rx_final_lo']; ?></span></span><br><span id="id_ajax_label_rx_final_lo"><?php echo $rx_final_lo?></span>
<input type="hidden" name="rx_final_lo" value="<?php echo $this->form_encode_input($rx_final_lo); ?>">
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_rx_final_lo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_rx_final_lo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_rx_final_lo_dumb = ('' == $sStyleHidden_rx_final_lo) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_rx_final_lo_dumb" style="<?php echo $sStyleHidden_rx_final_lo_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_34"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_34"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_34" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">OJO DERECHO  VL</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['rx_final_od_esf']))
    {
        $this->nm_new_label['rx_final_od_esf'] = "ESF";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $rx_final_od_esf = $this->rx_final_od_esf;
   $sStyleHidden_rx_final_od_esf = '';
   if (isset($this->nmgp_cmp_hidden['rx_final_od_esf']) && $this->nmgp_cmp_hidden['rx_final_od_esf'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['rx_final_od_esf']);
       $sStyleHidden_rx_final_od_esf = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_rx_final_od_esf = 'display: none;';
   $sStyleReadInp_rx_final_od_esf = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['rx_final_od_esf']) && $this->nmgp_cmp_readonly['rx_final_od_esf'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['rx_final_od_esf']);
       $sStyleReadLab_rx_final_od_esf = '';
       $sStyleReadInp_rx_final_od_esf = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['rx_final_od_esf']) && $this->nmgp_cmp_hidden['rx_final_od_esf'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="rx_final_od_esf" value="<?php echo $this->form_encode_input($rx_final_od_esf) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_rx_final_od_esf_line" id="hidden_field_data_rx_final_od_esf" style="<?php echo $sStyleHidden_rx_final_od_esf; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_rx_final_od_esf_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_rx_final_od_esf_label" style=""><span id="id_label_rx_final_od_esf"><?php echo $this->nm_new_label['rx_final_od_esf']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["rx_final_od_esf"]) &&  $this->nmgp_cmp_readonly["rx_final_od_esf"] == "on") { 

 ?>
<input type="hidden" name="rx_final_od_esf" value="<?php echo $this->form_encode_input($rx_final_od_esf) . "\">" . $rx_final_od_esf . ""; ?>
<?php } else { ?>
<span id="id_read_on_rx_final_od_esf" class="sc-ui-readonly-rx_final_od_esf css_rx_final_od_esf_line" style="<?php echo $sStyleReadLab_rx_final_od_esf; ?>"><?php echo $this->form_format_readonly("rx_final_od_esf", $this->form_encode_input($this->rx_final_od_esf)); ?></span><span id="id_read_off_rx_final_od_esf" class="css_read_off_rx_final_od_esf<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_rx_final_od_esf; ?>">
 <input class="sc-js-input scFormObjectOdd css_rx_final_od_esf_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_rx_final_od_esf" type=text name="rx_final_od_esf" value="<?php echo $this->form_encode_input($rx_final_od_esf) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=5"; } ?> alt="{datatype: 'decimal', maxLength: 5, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['rx_final_od_esf']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['rx_final_od_esf']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['rx_final_od_esf']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['rx_final_od_esf']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_rx_final_od_esf_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_rx_final_od_esf_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['rx_final_od_cil']))
    {
        $this->nm_new_label['rx_final_od_cil'] = "CIL";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $rx_final_od_cil = $this->rx_final_od_cil;
   $sStyleHidden_rx_final_od_cil = '';
   if (isset($this->nmgp_cmp_hidden['rx_final_od_cil']) && $this->nmgp_cmp_hidden['rx_final_od_cil'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['rx_final_od_cil']);
       $sStyleHidden_rx_final_od_cil = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_rx_final_od_cil = 'display: none;';
   $sStyleReadInp_rx_final_od_cil = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['rx_final_od_cil']) && $this->nmgp_cmp_readonly['rx_final_od_cil'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['rx_final_od_cil']);
       $sStyleReadLab_rx_final_od_cil = '';
       $sStyleReadInp_rx_final_od_cil = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['rx_final_od_cil']) && $this->nmgp_cmp_hidden['rx_final_od_cil'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="rx_final_od_cil" value="<?php echo $this->form_encode_input($rx_final_od_cil) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_rx_final_od_cil_line" id="hidden_field_data_rx_final_od_cil" style="<?php echo $sStyleHidden_rx_final_od_cil; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_rx_final_od_cil_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_rx_final_od_cil_label" style=""><span id="id_label_rx_final_od_cil"><?php echo $this->nm_new_label['rx_final_od_cil']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["rx_final_od_cil"]) &&  $this->nmgp_cmp_readonly["rx_final_od_cil"] == "on") { 

 ?>
<input type="hidden" name="rx_final_od_cil" value="<?php echo $this->form_encode_input($rx_final_od_cil) . "\">" . $rx_final_od_cil . ""; ?>
<?php } else { ?>
<span id="id_read_on_rx_final_od_cil" class="sc-ui-readonly-rx_final_od_cil css_rx_final_od_cil_line" style="<?php echo $sStyleReadLab_rx_final_od_cil; ?>"><?php echo $this->form_format_readonly("rx_final_od_cil", $this->form_encode_input($this->rx_final_od_cil)); ?></span><span id="id_read_off_rx_final_od_cil" class="css_read_off_rx_final_od_cil<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_rx_final_od_cil; ?>">
 <input class="sc-js-input scFormObjectOdd css_rx_final_od_cil_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_rx_final_od_cil" type=text name="rx_final_od_cil" value="<?php echo $this->form_encode_input($rx_final_od_cil) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=5"; } ?> alt="{datatype: 'decimal', maxLength: 10, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['rx_final_od_cil']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['rx_final_od_cil']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['rx_final_od_cil']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['rx_final_od_cil']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_rx_final_od_cil_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_rx_final_od_cil_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['rx_final_od_eje']))
    {
        $this->nm_new_label['rx_final_od_eje'] = "EJE";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $rx_final_od_eje = $this->rx_final_od_eje;
   $sStyleHidden_rx_final_od_eje = '';
   if (isset($this->nmgp_cmp_hidden['rx_final_od_eje']) && $this->nmgp_cmp_hidden['rx_final_od_eje'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['rx_final_od_eje']);
       $sStyleHidden_rx_final_od_eje = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_rx_final_od_eje = 'display: none;';
   $sStyleReadInp_rx_final_od_eje = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['rx_final_od_eje']) && $this->nmgp_cmp_readonly['rx_final_od_eje'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['rx_final_od_eje']);
       $sStyleReadLab_rx_final_od_eje = '';
       $sStyleReadInp_rx_final_od_eje = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['rx_final_od_eje']) && $this->nmgp_cmp_hidden['rx_final_od_eje'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="rx_final_od_eje" value="<?php echo $this->form_encode_input($rx_final_od_eje) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_rx_final_od_eje_line" id="hidden_field_data_rx_final_od_eje" style="<?php echo $sStyleHidden_rx_final_od_eje; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_rx_final_od_eje_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_rx_final_od_eje_label" style=""><span id="id_label_rx_final_od_eje"><?php echo $this->nm_new_label['rx_final_od_eje']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["rx_final_od_eje"]) &&  $this->nmgp_cmp_readonly["rx_final_od_eje"] == "on") { 

 ?>
<input type="hidden" name="rx_final_od_eje" value="<?php echo $this->form_encode_input($rx_final_od_eje) . "\">" . $rx_final_od_eje . ""; ?>
<?php } else { ?>
<span id="id_read_on_rx_final_od_eje" class="sc-ui-readonly-rx_final_od_eje css_rx_final_od_eje_line" style="<?php echo $sStyleReadLab_rx_final_od_eje; ?>"><?php echo $this->form_format_readonly("rx_final_od_eje", $this->form_encode_input($this->rx_final_od_eje)); ?></span><span id="id_read_off_rx_final_od_eje" class="css_read_off_rx_final_od_eje<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_rx_final_od_eje; ?>">
 <input class="sc-js-input scFormObjectOdd css_rx_final_od_eje_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_rx_final_od_eje" type=text name="rx_final_od_eje" value="<?php echo $this->form_encode_input($rx_final_od_eje) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=5"; } ?> alt="{datatype: 'decimal', maxLength: 5, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['rx_final_od_eje']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['rx_final_od_eje']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['rx_final_od_eje']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['rx_final_od_eje']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_rx_final_od_eje_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_rx_final_od_eje_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['av_20_13']))
    {
        $this->nm_new_label['av_20_13'] = "AV";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $av_20_13 = $this->av_20_13;
   $sStyleHidden_av_20_13 = '';
   if (isset($this->nmgp_cmp_hidden['av_20_13']) && $this->nmgp_cmp_hidden['av_20_13'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['av_20_13']);
       $sStyleHidden_av_20_13 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_av_20_13 = 'display: none;';
   $sStyleReadInp_av_20_13 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['av_20_13']) && $this->nmgp_cmp_readonly['av_20_13'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['av_20_13']);
       $sStyleReadLab_av_20_13 = '';
       $sStyleReadInp_av_20_13 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['av_20_13']) && $this->nmgp_cmp_hidden['av_20_13'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="av_20_13" value="<?php echo $this->form_encode_input($av_20_13) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_av_20_13_line" id="hidden_field_data_av_20_13" style="<?php echo $sStyleHidden_av_20_13; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_av_20_13_line" style="padding: 0px"><span class="scFormLabelOddFormat css_av_20_13_label" style=""><span id="id_label_av_20_13"><?php echo $this->nm_new_label['av_20_13']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["av_20_13"]) &&  $this->nmgp_cmp_readonly["av_20_13"] == "on") { 

 ?>
<input type="hidden" name="av_20_13" value="<?php echo $this->form_encode_input($av_20_13) . "\">" . $av_20_13 . ""; ?>
<?php } else { ?>
<span id="id_read_on_av_20_13" class="sc-ui-readonly-av_20_13 css_av_20_13_line" style="<?php echo $sStyleReadLab_av_20_13; ?>"><?php echo $this->form_format_readonly("av_20_13", $this->form_encode_input($this->av_20_13)); ?></span><span id="id_read_off_av_20_13" class="css_read_off_av_20_13<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_av_20_13; ?>">
 <input class="sc-js-input scFormObjectOdd css_av_20_13_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_av_20_13" type=text name="av_20_13" value="<?php echo $this->form_encode_input($av_20_13) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_av_20_13_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_av_20_13_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['rx_final_od_av']))
    {
        $this->nm_new_label['rx_final_od_av'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $rx_final_od_av = $this->rx_final_od_av;
   $sStyleHidden_rx_final_od_av = '';
   if (isset($this->nmgp_cmp_hidden['rx_final_od_av']) && $this->nmgp_cmp_hidden['rx_final_od_av'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['rx_final_od_av']);
       $sStyleHidden_rx_final_od_av = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_rx_final_od_av = 'display: none;';
   $sStyleReadInp_rx_final_od_av = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['rx_final_od_av']) && $this->nmgp_cmp_readonly['rx_final_od_av'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['rx_final_od_av']);
       $sStyleReadLab_rx_final_od_av = '';
       $sStyleReadInp_rx_final_od_av = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['rx_final_od_av']) && $this->nmgp_cmp_hidden['rx_final_od_av'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="rx_final_od_av" value="<?php echo $this->form_encode_input($rx_final_od_av) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_rx_final_od_av_line" id="hidden_field_data_rx_final_od_av" style="<?php echo $sStyleHidden_rx_final_od_av; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_rx_final_od_av_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_rx_final_od_av_label" style=""><span id="id_label_rx_final_od_av"><?php echo $this->nm_new_label['rx_final_od_av']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["rx_final_od_av"]) &&  $this->nmgp_cmp_readonly["rx_final_od_av"] == "on") { 

 ?>
<input type="hidden" name="rx_final_od_av" value="<?php echo $this->form_encode_input($rx_final_od_av) . "\">" . $rx_final_od_av . ""; ?>
<?php } else { ?>
<span id="id_read_on_rx_final_od_av" class="sc-ui-readonly-rx_final_od_av css_rx_final_od_av_line" style="<?php echo $sStyleReadLab_rx_final_od_av; ?>"><?php echo $this->form_format_readonly("rx_final_od_av", $this->form_encode_input($this->rx_final_od_av)); ?></span><span id="id_read_off_rx_final_od_av" class="css_read_off_rx_final_od_av<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_rx_final_od_av; ?>">
 <input class="sc-js-input scFormObjectOdd css_rx_final_od_av_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_rx_final_od_av" type=text name="rx_final_od_av" value="<?php echo $this->form_encode_input($rx_final_od_av) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=2"; } ?> alt="{datatype: 'integer', maxLength: 2, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['rx_final_od_av']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['rx_final_od_av']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['rx_final_od_av']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_rx_final_od_av_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_rx_final_od_av_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_rx_final_od_av_dumb = ('' == $sStyleHidden_rx_final_od_av) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_rx_final_od_av_dumb" style="<?php echo $sStyleHidden_rx_final_od_av_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_35"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_35"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_35" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">OJO DERECHO  VP</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['rx_final_od_add']))
    {
        $this->nm_new_label['rx_final_od_add'] = "ADD";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $rx_final_od_add = $this->rx_final_od_add;
   $sStyleHidden_rx_final_od_add = '';
   if (isset($this->nmgp_cmp_hidden['rx_final_od_add']) && $this->nmgp_cmp_hidden['rx_final_od_add'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['rx_final_od_add']);
       $sStyleHidden_rx_final_od_add = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_rx_final_od_add = 'display: none;';
   $sStyleReadInp_rx_final_od_add = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['rx_final_od_add']) && $this->nmgp_cmp_readonly['rx_final_od_add'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['rx_final_od_add']);
       $sStyleReadLab_rx_final_od_add = '';
       $sStyleReadInp_rx_final_od_add = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['rx_final_od_add']) && $this->nmgp_cmp_hidden['rx_final_od_add'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="rx_final_od_add" value="<?php echo $this->form_encode_input($rx_final_od_add) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_rx_final_od_add_line" id="hidden_field_data_rx_final_od_add" style="<?php echo $sStyleHidden_rx_final_od_add; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_rx_final_od_add_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_rx_final_od_add_label" style=""><span id="id_label_rx_final_od_add"><?php echo $this->nm_new_label['rx_final_od_add']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["rx_final_od_add"]) &&  $this->nmgp_cmp_readonly["rx_final_od_add"] == "on") { 

 ?>
<input type="hidden" name="rx_final_od_add" value="<?php echo $this->form_encode_input($rx_final_od_add) . "\">" . $rx_final_od_add . ""; ?>
<?php } else { ?>
<span id="id_read_on_rx_final_od_add" class="sc-ui-readonly-rx_final_od_add css_rx_final_od_add_line" style="<?php echo $sStyleReadLab_rx_final_od_add; ?>"><?php echo $this->form_format_readonly("rx_final_od_add", $this->form_encode_input($this->rx_final_od_add)); ?></span><span id="id_read_off_rx_final_od_add" class="css_read_off_rx_final_od_add<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_rx_final_od_add; ?>">
 <input class="sc-js-input scFormObjectOdd css_rx_final_od_add_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_rx_final_od_add" type=text name="rx_final_od_add" value="<?php echo $this->form_encode_input($rx_final_od_add) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=5"; } ?> alt="{datatype: 'decimal', maxLength: 5, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['rx_final_od_add']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['rx_final_od_add']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['rx_final_od_add']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['rx_final_od_add']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_rx_final_od_add_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_rx_final_od_add_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['av_20_14']))
    {
        $this->nm_new_label['av_20_14'] = "AV";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $av_20_14 = $this->av_20_14;
   $sStyleHidden_av_20_14 = '';
   if (isset($this->nmgp_cmp_hidden['av_20_14']) && $this->nmgp_cmp_hidden['av_20_14'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['av_20_14']);
       $sStyleHidden_av_20_14 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_av_20_14 = 'display: none;';
   $sStyleReadInp_av_20_14 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['av_20_14']) && $this->nmgp_cmp_readonly['av_20_14'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['av_20_14']);
       $sStyleReadLab_av_20_14 = '';
       $sStyleReadInp_av_20_14 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['av_20_14']) && $this->nmgp_cmp_hidden['av_20_14'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="av_20_14" value="<?php echo $this->form_encode_input($av_20_14) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_av_20_14_line" id="hidden_field_data_av_20_14" style="<?php echo $sStyleHidden_av_20_14; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_av_20_14_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_av_20_14_label" style=""><span id="id_label_av_20_14"><?php echo $this->nm_new_label['av_20_14']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["av_20_14"]) &&  $this->nmgp_cmp_readonly["av_20_14"] == "on") { 

 ?>
<input type="hidden" name="av_20_14" value="<?php echo $this->form_encode_input($av_20_14) . "\">" . $av_20_14 . ""; ?>
<?php } else { ?>
<span id="id_read_on_av_20_14" class="sc-ui-readonly-av_20_14 css_av_20_14_line" style="<?php echo $sStyleReadLab_av_20_14; ?>"><?php echo $this->form_format_readonly("av_20_14", $this->form_encode_input($this->av_20_14)); ?></span><span id="id_read_off_av_20_14" class="css_read_off_av_20_14<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_av_20_14; ?>">
 <input class="sc-js-input scFormObjectOdd css_av_20_14_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_av_20_14" type=text name="av_20_14" value="<?php echo $this->form_encode_input($av_20_14) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=2"; } ?> maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_av_20_14_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_av_20_14_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['rx_final_od_av1']))
    {
        $this->nm_new_label['rx_final_od_av1'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $rx_final_od_av1 = $this->rx_final_od_av1;
   $sStyleHidden_rx_final_od_av1 = '';
   if (isset($this->nmgp_cmp_hidden['rx_final_od_av1']) && $this->nmgp_cmp_hidden['rx_final_od_av1'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['rx_final_od_av1']);
       $sStyleHidden_rx_final_od_av1 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_rx_final_od_av1 = 'display: none;';
   $sStyleReadInp_rx_final_od_av1 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['rx_final_od_av1']) && $this->nmgp_cmp_readonly['rx_final_od_av1'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['rx_final_od_av1']);
       $sStyleReadLab_rx_final_od_av1 = '';
       $sStyleReadInp_rx_final_od_av1 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['rx_final_od_av1']) && $this->nmgp_cmp_hidden['rx_final_od_av1'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="rx_final_od_av1" value="<?php echo $this->form_encode_input($rx_final_od_av1) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_rx_final_od_av1_line" id="hidden_field_data_rx_final_od_av1" style="<?php echo $sStyleHidden_rx_final_od_av1; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_rx_final_od_av1_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_rx_final_od_av1_label" style=""><span id="id_label_rx_final_od_av1"><?php echo $this->nm_new_label['rx_final_od_av1']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["rx_final_od_av1"]) &&  $this->nmgp_cmp_readonly["rx_final_od_av1"] == "on") { 

 ?>
<input type="hidden" name="rx_final_od_av1" value="<?php echo $this->form_encode_input($rx_final_od_av1) . "\">" . $rx_final_od_av1 . ""; ?>
<?php } else { ?>
<span id="id_read_on_rx_final_od_av1" class="sc-ui-readonly-rx_final_od_av1 css_rx_final_od_av1_line" style="<?php echo $sStyleReadLab_rx_final_od_av1; ?>"><?php echo $this->form_format_readonly("rx_final_od_av1", $this->form_encode_input($this->rx_final_od_av1)); ?></span><span id="id_read_off_rx_final_od_av1" class="css_read_off_rx_final_od_av1<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_rx_final_od_av1; ?>">
 <input class="sc-js-input scFormObjectOdd css_rx_final_od_av1_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_rx_final_od_av1" type=text name="rx_final_od_av1" value="<?php echo $this->form_encode_input($rx_final_od_av1) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=2"; } ?> alt="{datatype: 'integer', maxLength: 2, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['rx_final_od_av1']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['rx_final_od_av1']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['rx_final_od_av1']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_rx_final_od_av1_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_rx_final_od_av1_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_rx_final_od_av1_dumb = ('' == $sStyleHidden_rx_final_od_av1) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_rx_final_od_av1_dumb" style="<?php echo $sStyleHidden_rx_final_od_av1_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_36"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_36"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_36" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">DISTANCIA PUPILAR</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['dp_od_1']))
    {
        $this->nm_new_label['dp_od_1'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $dp_od_1 = $this->dp_od_1;
   $sStyleHidden_dp_od_1 = '';
   if (isset($this->nmgp_cmp_hidden['dp_od_1']) && $this->nmgp_cmp_hidden['dp_od_1'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['dp_od_1']);
       $sStyleHidden_dp_od_1 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_dp_od_1 = 'display: none;';
   $sStyleReadInp_dp_od_1 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['dp_od_1']) && $this->nmgp_cmp_readonly['dp_od_1'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['dp_od_1']);
       $sStyleReadLab_dp_od_1 = '';
       $sStyleReadInp_dp_od_1 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['dp_od_1']) && $this->nmgp_cmp_hidden['dp_od_1'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="dp_od_1" value="<?php echo $this->form_encode_input($dp_od_1) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_dp_od_1_line" id="hidden_field_data_dp_od_1" style="<?php echo $sStyleHidden_dp_od_1; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_dp_od_1_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_dp_od_1_label" style=""><span id="id_label_dp_od_1"><?php echo $this->nm_new_label['dp_od_1']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["dp_od_1"]) &&  $this->nmgp_cmp_readonly["dp_od_1"] == "on") { 

 ?>
<input type="hidden" name="dp_od_1" value="<?php echo $this->form_encode_input($dp_od_1) . "\">" . $dp_od_1 . ""; ?>
<?php } else { ?>
<span id="id_read_on_dp_od_1" class="sc-ui-readonly-dp_od_1 css_dp_od_1_line" style="<?php echo $sStyleReadLab_dp_od_1; ?>"><?php echo $this->form_format_readonly("dp_od_1", $this->form_encode_input($this->dp_od_1)); ?></span><span id="id_read_off_dp_od_1" class="css_read_off_dp_od_1<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_dp_od_1; ?>">
 <input class="sc-js-input scFormObjectOdd css_dp_od_1_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_dp_od_1" type=text name="dp_od_1" value="<?php echo $this->form_encode_input($dp_od_1) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=2"; } ?> alt="{datatype: 'integer', maxLength: 2, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['dp_od_1']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['dp_od_1']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['dp_od_1']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_dp_od_1_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_dp_od_1_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['av_20_15']))
    {
        $this->nm_new_label['av_20_15'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $av_20_15 = $this->av_20_15;
   $sStyleHidden_av_20_15 = '';
   if (isset($this->nmgp_cmp_hidden['av_20_15']) && $this->nmgp_cmp_hidden['av_20_15'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['av_20_15']);
       $sStyleHidden_av_20_15 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_av_20_15 = 'display: none;';
   $sStyleReadInp_av_20_15 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['av_20_15']) && $this->nmgp_cmp_readonly['av_20_15'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['av_20_15']);
       $sStyleReadLab_av_20_15 = '';
       $sStyleReadInp_av_20_15 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['av_20_15']) && $this->nmgp_cmp_hidden['av_20_15'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="av_20_15" value="<?php echo $this->form_encode_input($av_20_15) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_av_20_15_line" id="hidden_field_data_av_20_15" style="<?php echo $sStyleHidden_av_20_15; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_av_20_15_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_av_20_15_label" style=""><span id="id_label_av_20_15"><?php echo $this->nm_new_label['av_20_15']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["av_20_15"]) &&  $this->nmgp_cmp_readonly["av_20_15"] == "on") { 

 ?>
<input type="hidden" name="av_20_15" value="<?php echo $this->form_encode_input($av_20_15) . "\">" . $av_20_15 . ""; ?>
<?php } else { ?>
<span id="id_read_on_av_20_15" class="sc-ui-readonly-av_20_15 css_av_20_15_line" style="<?php echo $sStyleReadLab_av_20_15; ?>"><?php echo $this->form_format_readonly("av_20_15", $this->form_encode_input($this->av_20_15)); ?></span><span id="id_read_off_av_20_15" class="css_read_off_av_20_15<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_av_20_15; ?>">
 <input class="sc-js-input scFormObjectOdd css_av_20_15_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_av_20_15" type=text name="av_20_15" value="<?php echo $this->form_encode_input($av_20_15) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=2"; } ?> maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_av_20_15_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_av_20_15_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['dp_od']))
    {
        $this->nm_new_label['dp_od'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $dp_od = $this->dp_od;
   $sStyleHidden_dp_od = '';
   if (isset($this->nmgp_cmp_hidden['dp_od']) && $this->nmgp_cmp_hidden['dp_od'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['dp_od']);
       $sStyleHidden_dp_od = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_dp_od = 'display: none;';
   $sStyleReadInp_dp_od = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['dp_od']) && $this->nmgp_cmp_readonly['dp_od'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['dp_od']);
       $sStyleReadLab_dp_od = '';
       $sStyleReadInp_dp_od = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['dp_od']) && $this->nmgp_cmp_hidden['dp_od'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="dp_od" value="<?php echo $this->form_encode_input($dp_od) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_dp_od_line" id="hidden_field_data_dp_od" style="<?php echo $sStyleHidden_dp_od; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_dp_od_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_dp_od_label" style=""><span id="id_label_dp_od"><?php echo $this->nm_new_label['dp_od']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["dp_od"]) &&  $this->nmgp_cmp_readonly["dp_od"] == "on") { 

 ?>
<input type="hidden" name="dp_od" value="<?php echo $this->form_encode_input($dp_od) . "\">" . $dp_od . ""; ?>
<?php } else { ?>
<span id="id_read_on_dp_od" class="sc-ui-readonly-dp_od css_dp_od_line" style="<?php echo $sStyleReadLab_dp_od; ?>"><?php echo $this->form_format_readonly("dp_od", $this->form_encode_input($this->dp_od)); ?></span><span id="id_read_off_dp_od" class="css_read_off_dp_od<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_dp_od; ?>">
 <input class="sc-js-input scFormObjectOdd css_dp_od_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_dp_od" type=text name="dp_od" value="<?php echo $this->form_encode_input($dp_od) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=2"; } ?> alt="{datatype: 'integer', maxLength: 2, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['dp_od']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['dp_od']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['dp_od']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_dp_od_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_dp_od_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_dp_od_dumb = ('' == $sStyleHidden_dp_od) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_dp_od_dumb" style="<?php echo $sStyleHidden_dp_od_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_37"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_37"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_37" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">OJO IZQUIERDO VL</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['rx_final_oi_esf']))
    {
        $this->nm_new_label['rx_final_oi_esf'] = "ESF";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $rx_final_oi_esf = $this->rx_final_oi_esf;
   $sStyleHidden_rx_final_oi_esf = '';
   if (isset($this->nmgp_cmp_hidden['rx_final_oi_esf']) && $this->nmgp_cmp_hidden['rx_final_oi_esf'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['rx_final_oi_esf']);
       $sStyleHidden_rx_final_oi_esf = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_rx_final_oi_esf = 'display: none;';
   $sStyleReadInp_rx_final_oi_esf = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['rx_final_oi_esf']) && $this->nmgp_cmp_readonly['rx_final_oi_esf'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['rx_final_oi_esf']);
       $sStyleReadLab_rx_final_oi_esf = '';
       $sStyleReadInp_rx_final_oi_esf = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['rx_final_oi_esf']) && $this->nmgp_cmp_hidden['rx_final_oi_esf'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="rx_final_oi_esf" value="<?php echo $this->form_encode_input($rx_final_oi_esf) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_rx_final_oi_esf_line" id="hidden_field_data_rx_final_oi_esf" style="<?php echo $sStyleHidden_rx_final_oi_esf; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_rx_final_oi_esf_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_rx_final_oi_esf_label" style=""><span id="id_label_rx_final_oi_esf"><?php echo $this->nm_new_label['rx_final_oi_esf']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["rx_final_oi_esf"]) &&  $this->nmgp_cmp_readonly["rx_final_oi_esf"] == "on") { 

 ?>
<input type="hidden" name="rx_final_oi_esf" value="<?php echo $this->form_encode_input($rx_final_oi_esf) . "\">" . $rx_final_oi_esf . ""; ?>
<?php } else { ?>
<span id="id_read_on_rx_final_oi_esf" class="sc-ui-readonly-rx_final_oi_esf css_rx_final_oi_esf_line" style="<?php echo $sStyleReadLab_rx_final_oi_esf; ?>"><?php echo $this->form_format_readonly("rx_final_oi_esf", $this->form_encode_input($this->rx_final_oi_esf)); ?></span><span id="id_read_off_rx_final_oi_esf" class="css_read_off_rx_final_oi_esf<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_rx_final_oi_esf; ?>">
 <input class="sc-js-input scFormObjectOdd css_rx_final_oi_esf_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_rx_final_oi_esf" type=text name="rx_final_oi_esf" value="<?php echo $this->form_encode_input($rx_final_oi_esf) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=5"; } ?> alt="{datatype: 'decimal', maxLength: 5, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['rx_final_oi_esf']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['rx_final_oi_esf']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['rx_final_oi_esf']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['rx_final_oi_esf']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_rx_final_oi_esf_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_rx_final_oi_esf_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['rx_final_oi_cil']))
    {
        $this->nm_new_label['rx_final_oi_cil'] = "CIL";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $rx_final_oi_cil = $this->rx_final_oi_cil;
   $sStyleHidden_rx_final_oi_cil = '';
   if (isset($this->nmgp_cmp_hidden['rx_final_oi_cil']) && $this->nmgp_cmp_hidden['rx_final_oi_cil'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['rx_final_oi_cil']);
       $sStyleHidden_rx_final_oi_cil = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_rx_final_oi_cil = 'display: none;';
   $sStyleReadInp_rx_final_oi_cil = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['rx_final_oi_cil']) && $this->nmgp_cmp_readonly['rx_final_oi_cil'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['rx_final_oi_cil']);
       $sStyleReadLab_rx_final_oi_cil = '';
       $sStyleReadInp_rx_final_oi_cil = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['rx_final_oi_cil']) && $this->nmgp_cmp_hidden['rx_final_oi_cil'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="rx_final_oi_cil" value="<?php echo $this->form_encode_input($rx_final_oi_cil) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_rx_final_oi_cil_line" id="hidden_field_data_rx_final_oi_cil" style="<?php echo $sStyleHidden_rx_final_oi_cil; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_rx_final_oi_cil_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_rx_final_oi_cil_label" style=""><span id="id_label_rx_final_oi_cil"><?php echo $this->nm_new_label['rx_final_oi_cil']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["rx_final_oi_cil"]) &&  $this->nmgp_cmp_readonly["rx_final_oi_cil"] == "on") { 

 ?>
<input type="hidden" name="rx_final_oi_cil" value="<?php echo $this->form_encode_input($rx_final_oi_cil) . "\">" . $rx_final_oi_cil . ""; ?>
<?php } else { ?>
<span id="id_read_on_rx_final_oi_cil" class="sc-ui-readonly-rx_final_oi_cil css_rx_final_oi_cil_line" style="<?php echo $sStyleReadLab_rx_final_oi_cil; ?>"><?php echo $this->form_format_readonly("rx_final_oi_cil", $this->form_encode_input($this->rx_final_oi_cil)); ?></span><span id="id_read_off_rx_final_oi_cil" class="css_read_off_rx_final_oi_cil<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_rx_final_oi_cil; ?>">
 <input class="sc-js-input scFormObjectOdd css_rx_final_oi_cil_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_rx_final_oi_cil" type=text name="rx_final_oi_cil" value="<?php echo $this->form_encode_input($rx_final_oi_cil) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=5"; } ?> alt="{datatype: 'decimal', maxLength: 5, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['rx_final_oi_cil']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['rx_final_oi_cil']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['rx_final_oi_cil']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['rx_final_oi_cil']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_rx_final_oi_cil_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_rx_final_oi_cil_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['rx_final_oi_eje']))
    {
        $this->nm_new_label['rx_final_oi_eje'] = "EJE";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $rx_final_oi_eje = $this->rx_final_oi_eje;
   $sStyleHidden_rx_final_oi_eje = '';
   if (isset($this->nmgp_cmp_hidden['rx_final_oi_eje']) && $this->nmgp_cmp_hidden['rx_final_oi_eje'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['rx_final_oi_eje']);
       $sStyleHidden_rx_final_oi_eje = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_rx_final_oi_eje = 'display: none;';
   $sStyleReadInp_rx_final_oi_eje = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['rx_final_oi_eje']) && $this->nmgp_cmp_readonly['rx_final_oi_eje'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['rx_final_oi_eje']);
       $sStyleReadLab_rx_final_oi_eje = '';
       $sStyleReadInp_rx_final_oi_eje = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['rx_final_oi_eje']) && $this->nmgp_cmp_hidden['rx_final_oi_eje'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="rx_final_oi_eje" value="<?php echo $this->form_encode_input($rx_final_oi_eje) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_rx_final_oi_eje_line" id="hidden_field_data_rx_final_oi_eje" style="<?php echo $sStyleHidden_rx_final_oi_eje; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_rx_final_oi_eje_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_rx_final_oi_eje_label" style=""><span id="id_label_rx_final_oi_eje"><?php echo $this->nm_new_label['rx_final_oi_eje']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["rx_final_oi_eje"]) &&  $this->nmgp_cmp_readonly["rx_final_oi_eje"] == "on") { 

 ?>
<input type="hidden" name="rx_final_oi_eje" value="<?php echo $this->form_encode_input($rx_final_oi_eje) . "\">" . $rx_final_oi_eje . ""; ?>
<?php } else { ?>
<span id="id_read_on_rx_final_oi_eje" class="sc-ui-readonly-rx_final_oi_eje css_rx_final_oi_eje_line" style="<?php echo $sStyleReadLab_rx_final_oi_eje; ?>"><?php echo $this->form_format_readonly("rx_final_oi_eje", $this->form_encode_input($this->rx_final_oi_eje)); ?></span><span id="id_read_off_rx_final_oi_eje" class="css_read_off_rx_final_oi_eje<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_rx_final_oi_eje; ?>">
 <input class="sc-js-input scFormObjectOdd css_rx_final_oi_eje_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_rx_final_oi_eje" type=text name="rx_final_oi_eje" value="<?php echo $this->form_encode_input($rx_final_oi_eje) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=5"; } ?> alt="{datatype: 'decimal', maxLength: 5, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['rx_final_oi_eje']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['rx_final_oi_eje']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['rx_final_oi_eje']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['rx_final_oi_eje']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_rx_final_oi_eje_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_rx_final_oi_eje_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['av_20_16']))
    {
        $this->nm_new_label['av_20_16'] = "AV";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $av_20_16 = $this->av_20_16;
   $sStyleHidden_av_20_16 = '';
   if (isset($this->nmgp_cmp_hidden['av_20_16']) && $this->nmgp_cmp_hidden['av_20_16'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['av_20_16']);
       $sStyleHidden_av_20_16 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_av_20_16 = 'display: none;';
   $sStyleReadInp_av_20_16 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['av_20_16']) && $this->nmgp_cmp_readonly['av_20_16'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['av_20_16']);
       $sStyleReadLab_av_20_16 = '';
       $sStyleReadInp_av_20_16 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['av_20_16']) && $this->nmgp_cmp_hidden['av_20_16'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="av_20_16" value="<?php echo $this->form_encode_input($av_20_16) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_av_20_16_line" id="hidden_field_data_av_20_16" style="<?php echo $sStyleHidden_av_20_16; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_av_20_16_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_av_20_16_label" style=""><span id="id_label_av_20_16"><?php echo $this->nm_new_label['av_20_16']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["av_20_16"]) &&  $this->nmgp_cmp_readonly["av_20_16"] == "on") { 

 ?>
<input type="hidden" name="av_20_16" value="<?php echo $this->form_encode_input($av_20_16) . "\">" . $av_20_16 . ""; ?>
<?php } else { ?>
<span id="id_read_on_av_20_16" class="sc-ui-readonly-av_20_16 css_av_20_16_line" style="<?php echo $sStyleReadLab_av_20_16; ?>"><?php echo $this->form_format_readonly("av_20_16", $this->form_encode_input($this->av_20_16)); ?></span><span id="id_read_off_av_20_16" class="css_read_off_av_20_16<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_av_20_16; ?>">
 <input class="sc-js-input scFormObjectOdd css_av_20_16_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_av_20_16" type=text name="av_20_16" value="<?php echo $this->form_encode_input($av_20_16) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=2"; } ?> maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_av_20_16_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_av_20_16_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['rx_final_oi_av']))
    {
        $this->nm_new_label['rx_final_oi_av'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $rx_final_oi_av = $this->rx_final_oi_av;
   $sStyleHidden_rx_final_oi_av = '';
   if (isset($this->nmgp_cmp_hidden['rx_final_oi_av']) && $this->nmgp_cmp_hidden['rx_final_oi_av'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['rx_final_oi_av']);
       $sStyleHidden_rx_final_oi_av = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_rx_final_oi_av = 'display: none;';
   $sStyleReadInp_rx_final_oi_av = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['rx_final_oi_av']) && $this->nmgp_cmp_readonly['rx_final_oi_av'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['rx_final_oi_av']);
       $sStyleReadLab_rx_final_oi_av = '';
       $sStyleReadInp_rx_final_oi_av = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['rx_final_oi_av']) && $this->nmgp_cmp_hidden['rx_final_oi_av'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="rx_final_oi_av" value="<?php echo $this->form_encode_input($rx_final_oi_av) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_rx_final_oi_av_line" id="hidden_field_data_rx_final_oi_av" style="<?php echo $sStyleHidden_rx_final_oi_av; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_rx_final_oi_av_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_rx_final_oi_av_label" style=""><span id="id_label_rx_final_oi_av"><?php echo $this->nm_new_label['rx_final_oi_av']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["rx_final_oi_av"]) &&  $this->nmgp_cmp_readonly["rx_final_oi_av"] == "on") { 

 ?>
<input type="hidden" name="rx_final_oi_av" value="<?php echo $this->form_encode_input($rx_final_oi_av) . "\">" . $rx_final_oi_av . ""; ?>
<?php } else { ?>
<span id="id_read_on_rx_final_oi_av" class="sc-ui-readonly-rx_final_oi_av css_rx_final_oi_av_line" style="<?php echo $sStyleReadLab_rx_final_oi_av; ?>"><?php echo $this->form_format_readonly("rx_final_oi_av", $this->form_encode_input($this->rx_final_oi_av)); ?></span><span id="id_read_off_rx_final_oi_av" class="css_read_off_rx_final_oi_av<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_rx_final_oi_av; ?>">
 <input class="sc-js-input scFormObjectOdd css_rx_final_oi_av_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_rx_final_oi_av" type=text name="rx_final_oi_av" value="<?php echo $this->form_encode_input($rx_final_oi_av) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=2"; } ?> alt="{datatype: 'integer', maxLength: 2, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['rx_final_oi_av']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['rx_final_oi_av']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['rx_final_oi_av']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_rx_final_oi_av_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_rx_final_oi_av_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_rx_final_oi_av_dumb = ('' == $sStyleHidden_rx_final_oi_av) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_rx_final_oi_av_dumb" style="<?php echo $sStyleHidden_rx_final_oi_av_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_38"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_38"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_38" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">OJO IZQUIERDO VP</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['rx_final_oi_add']))
    {
        $this->nm_new_label['rx_final_oi_add'] = "ADD";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $rx_final_oi_add = $this->rx_final_oi_add;
   $sStyleHidden_rx_final_oi_add = '';
   if (isset($this->nmgp_cmp_hidden['rx_final_oi_add']) && $this->nmgp_cmp_hidden['rx_final_oi_add'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['rx_final_oi_add']);
       $sStyleHidden_rx_final_oi_add = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_rx_final_oi_add = 'display: none;';
   $sStyleReadInp_rx_final_oi_add = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['rx_final_oi_add']) && $this->nmgp_cmp_readonly['rx_final_oi_add'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['rx_final_oi_add']);
       $sStyleReadLab_rx_final_oi_add = '';
       $sStyleReadInp_rx_final_oi_add = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['rx_final_oi_add']) && $this->nmgp_cmp_hidden['rx_final_oi_add'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="rx_final_oi_add" value="<?php echo $this->form_encode_input($rx_final_oi_add) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_rx_final_oi_add_line" id="hidden_field_data_rx_final_oi_add" style="<?php echo $sStyleHidden_rx_final_oi_add; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_rx_final_oi_add_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_rx_final_oi_add_label" style=""><span id="id_label_rx_final_oi_add"><?php echo $this->nm_new_label['rx_final_oi_add']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["rx_final_oi_add"]) &&  $this->nmgp_cmp_readonly["rx_final_oi_add"] == "on") { 

 ?>
<input type="hidden" name="rx_final_oi_add" value="<?php echo $this->form_encode_input($rx_final_oi_add) . "\">" . $rx_final_oi_add . ""; ?>
<?php } else { ?>
<span id="id_read_on_rx_final_oi_add" class="sc-ui-readonly-rx_final_oi_add css_rx_final_oi_add_line" style="<?php echo $sStyleReadLab_rx_final_oi_add; ?>"><?php echo $this->form_format_readonly("rx_final_oi_add", $this->form_encode_input($this->rx_final_oi_add)); ?></span><span id="id_read_off_rx_final_oi_add" class="css_read_off_rx_final_oi_add<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_rx_final_oi_add; ?>">
 <input class="sc-js-input scFormObjectOdd css_rx_final_oi_add_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_rx_final_oi_add" type=text name="rx_final_oi_add" value="<?php echo $this->form_encode_input($rx_final_oi_add) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=5"; } ?> alt="{datatype: 'decimal', maxLength: 5, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['rx_final_oi_add']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['rx_final_oi_add']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['rx_final_oi_add']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['rx_final_oi_add']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_rx_final_oi_add_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_rx_final_oi_add_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['av_20_17']))
    {
        $this->nm_new_label['av_20_17'] = "AV";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $av_20_17 = $this->av_20_17;
   $sStyleHidden_av_20_17 = '';
   if (isset($this->nmgp_cmp_hidden['av_20_17']) && $this->nmgp_cmp_hidden['av_20_17'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['av_20_17']);
       $sStyleHidden_av_20_17 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_av_20_17 = 'display: none;';
   $sStyleReadInp_av_20_17 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['av_20_17']) && $this->nmgp_cmp_readonly['av_20_17'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['av_20_17']);
       $sStyleReadLab_av_20_17 = '';
       $sStyleReadInp_av_20_17 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['av_20_17']) && $this->nmgp_cmp_hidden['av_20_17'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="av_20_17" value="<?php echo $this->form_encode_input($av_20_17) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_av_20_17_line" id="hidden_field_data_av_20_17" style="<?php echo $sStyleHidden_av_20_17; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_av_20_17_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_av_20_17_label" style=""><span id="id_label_av_20_17"><?php echo $this->nm_new_label['av_20_17']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["av_20_17"]) &&  $this->nmgp_cmp_readonly["av_20_17"] == "on") { 

 ?>
<input type="hidden" name="av_20_17" value="<?php echo $this->form_encode_input($av_20_17) . "\">" . $av_20_17 . ""; ?>
<?php } else { ?>
<span id="id_read_on_av_20_17" class="sc-ui-readonly-av_20_17 css_av_20_17_line" style="<?php echo $sStyleReadLab_av_20_17; ?>"><?php echo $this->form_format_readonly("av_20_17", $this->form_encode_input($this->av_20_17)); ?></span><span id="id_read_off_av_20_17" class="css_read_off_av_20_17<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_av_20_17; ?>">
 <input class="sc-js-input scFormObjectOdd css_av_20_17_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_av_20_17" type=text name="av_20_17" value="<?php echo $this->form_encode_input($av_20_17) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=2"; } ?> maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_av_20_17_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_av_20_17_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['rx_final_oi_av1']))
    {
        $this->nm_new_label['rx_final_oi_av1'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $rx_final_oi_av1 = $this->rx_final_oi_av1;
   $sStyleHidden_rx_final_oi_av1 = '';
   if (isset($this->nmgp_cmp_hidden['rx_final_oi_av1']) && $this->nmgp_cmp_hidden['rx_final_oi_av1'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['rx_final_oi_av1']);
       $sStyleHidden_rx_final_oi_av1 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_rx_final_oi_av1 = 'display: none;';
   $sStyleReadInp_rx_final_oi_av1 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['rx_final_oi_av1']) && $this->nmgp_cmp_readonly['rx_final_oi_av1'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['rx_final_oi_av1']);
       $sStyleReadLab_rx_final_oi_av1 = '';
       $sStyleReadInp_rx_final_oi_av1 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['rx_final_oi_av1']) && $this->nmgp_cmp_hidden['rx_final_oi_av1'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="rx_final_oi_av1" value="<?php echo $this->form_encode_input($rx_final_oi_av1) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_rx_final_oi_av1_line" id="hidden_field_data_rx_final_oi_av1" style="<?php echo $sStyleHidden_rx_final_oi_av1; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_rx_final_oi_av1_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_rx_final_oi_av1_label" style=""><span id="id_label_rx_final_oi_av1"><?php echo $this->nm_new_label['rx_final_oi_av1']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["rx_final_oi_av1"]) &&  $this->nmgp_cmp_readonly["rx_final_oi_av1"] == "on") { 

 ?>
<input type="hidden" name="rx_final_oi_av1" value="<?php echo $this->form_encode_input($rx_final_oi_av1) . "\">" . $rx_final_oi_av1 . ""; ?>
<?php } else { ?>
<span id="id_read_on_rx_final_oi_av1" class="sc-ui-readonly-rx_final_oi_av1 css_rx_final_oi_av1_line" style="<?php echo $sStyleReadLab_rx_final_oi_av1; ?>"><?php echo $this->form_format_readonly("rx_final_oi_av1", $this->form_encode_input($this->rx_final_oi_av1)); ?></span><span id="id_read_off_rx_final_oi_av1" class="css_read_off_rx_final_oi_av1<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_rx_final_oi_av1; ?>">
 <input class="sc-js-input scFormObjectOdd css_rx_final_oi_av1_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_rx_final_oi_av1" type=text name="rx_final_oi_av1" value="<?php echo $this->form_encode_input($rx_final_oi_av1) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=2"; } ?> alt="{datatype: 'integer', maxLength: 2, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['rx_final_oi_av1']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['rx_final_oi_av1']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['rx_final_oi_av1']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_rx_final_oi_av1_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_rx_final_oi_av1_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_rx_final_oi_av1_dumb = ('' == $sStyleHidden_rx_final_oi_av1) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_rx_final_oi_av1_dumb" style="<?php echo $sStyleHidden_rx_final_oi_av1_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_39"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_39"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_39" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">DISTANCIA PUPILAR</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['dp_oi_1']))
    {
        $this->nm_new_label['dp_oi_1'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $dp_oi_1 = $this->dp_oi_1;
   $sStyleHidden_dp_oi_1 = '';
   if (isset($this->nmgp_cmp_hidden['dp_oi_1']) && $this->nmgp_cmp_hidden['dp_oi_1'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['dp_oi_1']);
       $sStyleHidden_dp_oi_1 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_dp_oi_1 = 'display: none;';
   $sStyleReadInp_dp_oi_1 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['dp_oi_1']) && $this->nmgp_cmp_readonly['dp_oi_1'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['dp_oi_1']);
       $sStyleReadLab_dp_oi_1 = '';
       $sStyleReadInp_dp_oi_1 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['dp_oi_1']) && $this->nmgp_cmp_hidden['dp_oi_1'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="dp_oi_1" value="<?php echo $this->form_encode_input($dp_oi_1) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_dp_oi_1_line" id="hidden_field_data_dp_oi_1" style="<?php echo $sStyleHidden_dp_oi_1; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_dp_oi_1_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_dp_oi_1_label" style=""><span id="id_label_dp_oi_1"><?php echo $this->nm_new_label['dp_oi_1']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["dp_oi_1"]) &&  $this->nmgp_cmp_readonly["dp_oi_1"] == "on") { 

 ?>
<input type="hidden" name="dp_oi_1" value="<?php echo $this->form_encode_input($dp_oi_1) . "\">" . $dp_oi_1 . ""; ?>
<?php } else { ?>
<span id="id_read_on_dp_oi_1" class="sc-ui-readonly-dp_oi_1 css_dp_oi_1_line" style="<?php echo $sStyleReadLab_dp_oi_1; ?>"><?php echo $this->form_format_readonly("dp_oi_1", $this->form_encode_input($this->dp_oi_1)); ?></span><span id="id_read_off_dp_oi_1" class="css_read_off_dp_oi_1<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_dp_oi_1; ?>">
 <input class="sc-js-input scFormObjectOdd css_dp_oi_1_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_dp_oi_1" type=text name="dp_oi_1" value="<?php echo $this->form_encode_input($dp_oi_1) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=2"; } ?> alt="{datatype: 'integer', maxLength: 2, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['dp_oi_1']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['dp_oi_1']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['dp_oi_1']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_dp_oi_1_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_dp_oi_1_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['av_20_18']))
    {
        $this->nm_new_label['av_20_18'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $av_20_18 = $this->av_20_18;
   $sStyleHidden_av_20_18 = '';
   if (isset($this->nmgp_cmp_hidden['av_20_18']) && $this->nmgp_cmp_hidden['av_20_18'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['av_20_18']);
       $sStyleHidden_av_20_18 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_av_20_18 = 'display: none;';
   $sStyleReadInp_av_20_18 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['av_20_18']) && $this->nmgp_cmp_readonly['av_20_18'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['av_20_18']);
       $sStyleReadLab_av_20_18 = '';
       $sStyleReadInp_av_20_18 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['av_20_18']) && $this->nmgp_cmp_hidden['av_20_18'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="av_20_18" value="<?php echo $this->form_encode_input($av_20_18) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_av_20_18_line" id="hidden_field_data_av_20_18" style="<?php echo $sStyleHidden_av_20_18; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_av_20_18_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_av_20_18_label" style=""><span id="id_label_av_20_18"><?php echo $this->nm_new_label['av_20_18']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["av_20_18"]) &&  $this->nmgp_cmp_readonly["av_20_18"] == "on") { 

 ?>
<input type="hidden" name="av_20_18" value="<?php echo $this->form_encode_input($av_20_18) . "\">" . $av_20_18 . ""; ?>
<?php } else { ?>
<span id="id_read_on_av_20_18" class="sc-ui-readonly-av_20_18 css_av_20_18_line" style="<?php echo $sStyleReadLab_av_20_18; ?>"><?php echo $this->form_format_readonly("av_20_18", $this->form_encode_input($this->av_20_18)); ?></span><span id="id_read_off_av_20_18" class="css_read_off_av_20_18<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_av_20_18; ?>">
 <input class="sc-js-input scFormObjectOdd css_av_20_18_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_av_20_18" type=text name="av_20_18" value="<?php echo $this->form_encode_input($av_20_18) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=2"; } ?> maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_av_20_18_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_av_20_18_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['dp_oi']))
    {
        $this->nm_new_label['dp_oi'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $dp_oi = $this->dp_oi;
   $sStyleHidden_dp_oi = '';
   if (isset($this->nmgp_cmp_hidden['dp_oi']) && $this->nmgp_cmp_hidden['dp_oi'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['dp_oi']);
       $sStyleHidden_dp_oi = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_dp_oi = 'display: none;';
   $sStyleReadInp_dp_oi = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['dp_oi']) && $this->nmgp_cmp_readonly['dp_oi'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['dp_oi']);
       $sStyleReadLab_dp_oi = '';
       $sStyleReadInp_dp_oi = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['dp_oi']) && $this->nmgp_cmp_hidden['dp_oi'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="dp_oi" value="<?php echo $this->form_encode_input($dp_oi) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_dp_oi_line" id="hidden_field_data_dp_oi" style="<?php echo $sStyleHidden_dp_oi; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_dp_oi_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_dp_oi_label" style=""><span id="id_label_dp_oi"><?php echo $this->nm_new_label['dp_oi']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["dp_oi"]) &&  $this->nmgp_cmp_readonly["dp_oi"] == "on") { 

 ?>
<input type="hidden" name="dp_oi" value="<?php echo $this->form_encode_input($dp_oi) . "\">" . $dp_oi . ""; ?>
<?php } else { ?>
<span id="id_read_on_dp_oi" class="sc-ui-readonly-dp_oi css_dp_oi_line" style="<?php echo $sStyleReadLab_dp_oi; ?>"><?php echo $this->form_format_readonly("dp_oi", $this->form_encode_input($this->dp_oi)); ?></span><span id="id_read_off_dp_oi" class="css_read_off_dp_oi<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_dp_oi; ?>">
 <input class="sc-js-input scFormObjectOdd css_dp_oi_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_dp_oi" type=text name="dp_oi" value="<?php echo $this->form_encode_input($dp_oi) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=2"; } ?> alt="{datatype: 'integer', maxLength: 2, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['dp_oi']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['dp_oi']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['dp_oi']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_dp_oi_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_dp_oi_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_dp_oi_dumb = ('' == $sStyleHidden_dp_oi) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_dp_oi_dumb" style="<?php echo $sStyleHidden_dp_oi_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_40"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_40"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_40" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['rx_final_lc']))
    {
        $this->nm_new_label['rx_final_lc'] = "rx_final_lc";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $rx_final_lc = $this->rx_final_lc;
   $sStyleHidden_rx_final_lc = '';
   if (isset($this->nmgp_cmp_hidden['rx_final_lc']) && $this->nmgp_cmp_hidden['rx_final_lc'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['rx_final_lc']);
       $sStyleHidden_rx_final_lc = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_rx_final_lc = 'display: none;';
   $sStyleReadInp_rx_final_lc = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['rx_final_lc']) && $this->nmgp_cmp_readonly['rx_final_lc'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['rx_final_lc']);
       $sStyleReadLab_rx_final_lc = '';
       $sStyleReadInp_rx_final_lc = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['rx_final_lc']) && $this->nmgp_cmp_hidden['rx_final_lc'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="rx_final_lc" value="<?php echo $this->form_encode_input($rx_final_lc) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_rx_final_lc_line" id="hidden_field_data_rx_final_lc" style="<?php echo $sStyleHidden_rx_final_lc; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_rx_final_lc_line" style="vertical-align: top;padding: 0px"><span id="id_read_on_rx_final_lc css_rx_final_lc_line" style="<?php echo $sStyleReadLab_rx_final_lc; ?>"><?php echo $fieldContent; ?></span><span id="id_read_off_rx_final_lc" class="css_read_off_rx_final_lc" style="<?php echo $sStyleReadInp_rx_final_lc; ?>"><span id="id_ajax_label_rx_final_lc"><?php echo $rx_final_lc?></span>
</span><input type="hidden" name="rx_final_lc" value="<?php echo $this->form_encode_input($rx_final_lc); ?>">
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_rx_final_lc_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_rx_final_lc_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_rx_final_lc_dumb = ('' == $sStyleHidden_rx_final_lc) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_rx_final_lc_dumb" style="<?php echo $sStyleHidden_rx_final_lc_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_41"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_41"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_41" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">OJO DERECHO</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['rx_lc_od_esf']))
    {
        $this->nm_new_label['rx_lc_od_esf'] = "ESF";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $rx_lc_od_esf = $this->rx_lc_od_esf;
   $sStyleHidden_rx_lc_od_esf = '';
   if (isset($this->nmgp_cmp_hidden['rx_lc_od_esf']) && $this->nmgp_cmp_hidden['rx_lc_od_esf'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['rx_lc_od_esf']);
       $sStyleHidden_rx_lc_od_esf = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_rx_lc_od_esf = 'display: none;';
   $sStyleReadInp_rx_lc_od_esf = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['rx_lc_od_esf']) && $this->nmgp_cmp_readonly['rx_lc_od_esf'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['rx_lc_od_esf']);
       $sStyleReadLab_rx_lc_od_esf = '';
       $sStyleReadInp_rx_lc_od_esf = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['rx_lc_od_esf']) && $this->nmgp_cmp_hidden['rx_lc_od_esf'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="rx_lc_od_esf" value="<?php echo $this->form_encode_input($rx_lc_od_esf) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_rx_lc_od_esf_line" id="hidden_field_data_rx_lc_od_esf" style="<?php echo $sStyleHidden_rx_lc_od_esf; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_rx_lc_od_esf_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_rx_lc_od_esf_label" style=""><span id="id_label_rx_lc_od_esf"><?php echo $this->nm_new_label['rx_lc_od_esf']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["rx_lc_od_esf"]) &&  $this->nmgp_cmp_readonly["rx_lc_od_esf"] == "on") { 

 ?>
<input type="hidden" name="rx_lc_od_esf" value="<?php echo $this->form_encode_input($rx_lc_od_esf) . "\">" . $rx_lc_od_esf . ""; ?>
<?php } else { ?>
<span id="id_read_on_rx_lc_od_esf" class="sc-ui-readonly-rx_lc_od_esf css_rx_lc_od_esf_line" style="<?php echo $sStyleReadLab_rx_lc_od_esf; ?>"><?php echo $this->form_format_readonly("rx_lc_od_esf", $this->form_encode_input($this->rx_lc_od_esf)); ?></span><span id="id_read_off_rx_lc_od_esf" class="css_read_off_rx_lc_od_esf<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_rx_lc_od_esf; ?>">
 <input class="sc-js-input scFormObjectOdd css_rx_lc_od_esf_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_rx_lc_od_esf" type=text name="rx_lc_od_esf" value="<?php echo $this->form_encode_input($rx_lc_od_esf) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=5"; } ?> alt="{datatype: 'decimal', maxLength: 5, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['rx_lc_od_esf']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['rx_lc_od_esf']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['rx_lc_od_esf']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['rx_lc_od_esf']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_rx_lc_od_esf_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_rx_lc_od_esf_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['rx_lc_od_cil']))
    {
        $this->nm_new_label['rx_lc_od_cil'] = "CIL";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $rx_lc_od_cil = $this->rx_lc_od_cil;
   $sStyleHidden_rx_lc_od_cil = '';
   if (isset($this->nmgp_cmp_hidden['rx_lc_od_cil']) && $this->nmgp_cmp_hidden['rx_lc_od_cil'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['rx_lc_od_cil']);
       $sStyleHidden_rx_lc_od_cil = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_rx_lc_od_cil = 'display: none;';
   $sStyleReadInp_rx_lc_od_cil = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['rx_lc_od_cil']) && $this->nmgp_cmp_readonly['rx_lc_od_cil'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['rx_lc_od_cil']);
       $sStyleReadLab_rx_lc_od_cil = '';
       $sStyleReadInp_rx_lc_od_cil = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['rx_lc_od_cil']) && $this->nmgp_cmp_hidden['rx_lc_od_cil'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="rx_lc_od_cil" value="<?php echo $this->form_encode_input($rx_lc_od_cil) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_rx_lc_od_cil_line" id="hidden_field_data_rx_lc_od_cil" style="<?php echo $sStyleHidden_rx_lc_od_cil; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_rx_lc_od_cil_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_rx_lc_od_cil_label" style=""><span id="id_label_rx_lc_od_cil"><?php echo $this->nm_new_label['rx_lc_od_cil']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["rx_lc_od_cil"]) &&  $this->nmgp_cmp_readonly["rx_lc_od_cil"] == "on") { 

 ?>
<input type="hidden" name="rx_lc_od_cil" value="<?php echo $this->form_encode_input($rx_lc_od_cil) . "\">" . $rx_lc_od_cil . ""; ?>
<?php } else { ?>
<span id="id_read_on_rx_lc_od_cil" class="sc-ui-readonly-rx_lc_od_cil css_rx_lc_od_cil_line" style="<?php echo $sStyleReadLab_rx_lc_od_cil; ?>"><?php echo $this->form_format_readonly("rx_lc_od_cil", $this->form_encode_input($this->rx_lc_od_cil)); ?></span><span id="id_read_off_rx_lc_od_cil" class="css_read_off_rx_lc_od_cil<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_rx_lc_od_cil; ?>">
 <input class="sc-js-input scFormObjectOdd css_rx_lc_od_cil_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_rx_lc_od_cil" type=text name="rx_lc_od_cil" value="<?php echo $this->form_encode_input($rx_lc_od_cil) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=5"; } ?> alt="{datatype: 'decimal', maxLength: 5, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['rx_lc_od_cil']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['rx_lc_od_cil']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['rx_lc_od_cil']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['rx_lc_od_cil']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_rx_lc_od_cil_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_rx_lc_od_cil_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['rx_lc_od_eje']))
    {
        $this->nm_new_label['rx_lc_od_eje'] = "EJE";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $rx_lc_od_eje = $this->rx_lc_od_eje;
   $sStyleHidden_rx_lc_od_eje = '';
   if (isset($this->nmgp_cmp_hidden['rx_lc_od_eje']) && $this->nmgp_cmp_hidden['rx_lc_od_eje'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['rx_lc_od_eje']);
       $sStyleHidden_rx_lc_od_eje = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_rx_lc_od_eje = 'display: none;';
   $sStyleReadInp_rx_lc_od_eje = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['rx_lc_od_eje']) && $this->nmgp_cmp_readonly['rx_lc_od_eje'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['rx_lc_od_eje']);
       $sStyleReadLab_rx_lc_od_eje = '';
       $sStyleReadInp_rx_lc_od_eje = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['rx_lc_od_eje']) && $this->nmgp_cmp_hidden['rx_lc_od_eje'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="rx_lc_od_eje" value="<?php echo $this->form_encode_input($rx_lc_od_eje) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_rx_lc_od_eje_line" id="hidden_field_data_rx_lc_od_eje" style="<?php echo $sStyleHidden_rx_lc_od_eje; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_rx_lc_od_eje_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_rx_lc_od_eje_label" style=""><span id="id_label_rx_lc_od_eje"><?php echo $this->nm_new_label['rx_lc_od_eje']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["rx_lc_od_eje"]) &&  $this->nmgp_cmp_readonly["rx_lc_od_eje"] == "on") { 

 ?>
<input type="hidden" name="rx_lc_od_eje" value="<?php echo $this->form_encode_input($rx_lc_od_eje) . "\">" . $rx_lc_od_eje . ""; ?>
<?php } else { ?>
<span id="id_read_on_rx_lc_od_eje" class="sc-ui-readonly-rx_lc_od_eje css_rx_lc_od_eje_line" style="<?php echo $sStyleReadLab_rx_lc_od_eje; ?>"><?php echo $this->form_format_readonly("rx_lc_od_eje", $this->form_encode_input($this->rx_lc_od_eje)); ?></span><span id="id_read_off_rx_lc_od_eje" class="css_read_off_rx_lc_od_eje<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_rx_lc_od_eje; ?>">
 <input class="sc-js-input scFormObjectOdd css_rx_lc_od_eje_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_rx_lc_od_eje" type=text name="rx_lc_od_eje" value="<?php echo $this->form_encode_input($rx_lc_od_eje) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=5"; } ?> alt="{datatype: 'decimal', maxLength: 5, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['rx_lc_od_eje']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['rx_lc_od_eje']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['rx_lc_od_eje']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['rx_lc_od_eje']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_rx_lc_od_eje_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_rx_lc_od_eje_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_rx_lc_od_eje_dumb = ('' == $sStyleHidden_rx_lc_od_eje) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_rx_lc_od_eje_dumb" style="<?php echo $sStyleHidden_rx_lc_od_eje_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_42"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_42"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_42" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['rx_lc_od_tipolente']))
    {
        $this->nm_new_label['rx_lc_od_tipolente'] = "TIPO DE LENTE";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $rx_lc_od_tipolente = $this->rx_lc_od_tipolente;
   $sStyleHidden_rx_lc_od_tipolente = '';
   if (isset($this->nmgp_cmp_hidden['rx_lc_od_tipolente']) && $this->nmgp_cmp_hidden['rx_lc_od_tipolente'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['rx_lc_od_tipolente']);
       $sStyleHidden_rx_lc_od_tipolente = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_rx_lc_od_tipolente = 'display: none;';
   $sStyleReadInp_rx_lc_od_tipolente = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['rx_lc_od_tipolente']) && $this->nmgp_cmp_readonly['rx_lc_od_tipolente'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['rx_lc_od_tipolente']);
       $sStyleReadLab_rx_lc_od_tipolente = '';
       $sStyleReadInp_rx_lc_od_tipolente = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['rx_lc_od_tipolente']) && $this->nmgp_cmp_hidden['rx_lc_od_tipolente'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="rx_lc_od_tipolente" value="<?php echo $this->form_encode_input($rx_lc_od_tipolente) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_rx_lc_od_tipolente_line" id="hidden_field_data_rx_lc_od_tipolente" style="<?php echo $sStyleHidden_rx_lc_od_tipolente; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_rx_lc_od_tipolente_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_rx_lc_od_tipolente_label" style=""><span id="id_label_rx_lc_od_tipolente"><?php echo $this->nm_new_label['rx_lc_od_tipolente']; ?></span></span><br>
<?php
$rx_lc_od_tipolente_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($rx_lc_od_tipolente));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["rx_lc_od_tipolente"]) &&  $this->nmgp_cmp_readonly["rx_lc_od_tipolente"] == "on") { 

 ?>
<input type="hidden" name="rx_lc_od_tipolente" value="<?php echo $this->form_encode_input($rx_lc_od_tipolente) . "\">" . $rx_lc_od_tipolente_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_rx_lc_od_tipolente" class="sc-ui-readonly-rx_lc_od_tipolente css_rx_lc_od_tipolente_line" style="<?php echo $sStyleReadLab_rx_lc_od_tipolente; ?>"><?php echo $this->form_format_readonly("rx_lc_od_tipolente", $this->form_encode_input($rx_lc_od_tipolente_val)); ?></span><span id="id_read_off_rx_lc_od_tipolente" class="css_read_off_rx_lc_od_tipolente<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_rx_lc_od_tipolente; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_rx_lc_od_tipolente_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="rx_lc_od_tipolente" id="id_sc_field_rx_lc_od_tipolente" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $rx_lc_od_tipolente; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_rx_lc_od_tipolente_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_rx_lc_od_tipolente_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_rx_lc_od_tipolente_dumb = ('' == $sStyleHidden_rx_lc_od_tipolente) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_rx_lc_od_tipolente_dumb" style="<?php echo $sStyleHidden_rx_lc_od_tipolente_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_43"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_43"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_43" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">OJO IZQUIERDO</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['rx_lc_oi_esf']))
    {
        $this->nm_new_label['rx_lc_oi_esf'] = "ESF";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $rx_lc_oi_esf = $this->rx_lc_oi_esf;
   $sStyleHidden_rx_lc_oi_esf = '';
   if (isset($this->nmgp_cmp_hidden['rx_lc_oi_esf']) && $this->nmgp_cmp_hidden['rx_lc_oi_esf'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['rx_lc_oi_esf']);
       $sStyleHidden_rx_lc_oi_esf = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_rx_lc_oi_esf = 'display: none;';
   $sStyleReadInp_rx_lc_oi_esf = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['rx_lc_oi_esf']) && $this->nmgp_cmp_readonly['rx_lc_oi_esf'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['rx_lc_oi_esf']);
       $sStyleReadLab_rx_lc_oi_esf = '';
       $sStyleReadInp_rx_lc_oi_esf = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['rx_lc_oi_esf']) && $this->nmgp_cmp_hidden['rx_lc_oi_esf'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="rx_lc_oi_esf" value="<?php echo $this->form_encode_input($rx_lc_oi_esf) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_rx_lc_oi_esf_line" id="hidden_field_data_rx_lc_oi_esf" style="<?php echo $sStyleHidden_rx_lc_oi_esf; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_rx_lc_oi_esf_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_rx_lc_oi_esf_label" style=""><span id="id_label_rx_lc_oi_esf"><?php echo $this->nm_new_label['rx_lc_oi_esf']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["rx_lc_oi_esf"]) &&  $this->nmgp_cmp_readonly["rx_lc_oi_esf"] == "on") { 

 ?>
<input type="hidden" name="rx_lc_oi_esf" value="<?php echo $this->form_encode_input($rx_lc_oi_esf) . "\">" . $rx_lc_oi_esf . ""; ?>
<?php } else { ?>
<span id="id_read_on_rx_lc_oi_esf" class="sc-ui-readonly-rx_lc_oi_esf css_rx_lc_oi_esf_line" style="<?php echo $sStyleReadLab_rx_lc_oi_esf; ?>"><?php echo $this->form_format_readonly("rx_lc_oi_esf", $this->form_encode_input($this->rx_lc_oi_esf)); ?></span><span id="id_read_off_rx_lc_oi_esf" class="css_read_off_rx_lc_oi_esf<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_rx_lc_oi_esf; ?>">
 <input class="sc-js-input scFormObjectOdd css_rx_lc_oi_esf_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_rx_lc_oi_esf" type=text name="rx_lc_oi_esf" value="<?php echo $this->form_encode_input($rx_lc_oi_esf) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=5"; } ?> alt="{datatype: 'decimal', maxLength: 5, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['rx_lc_oi_esf']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['rx_lc_oi_esf']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['rx_lc_oi_esf']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['rx_lc_oi_esf']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_rx_lc_oi_esf_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_rx_lc_oi_esf_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['rx_lc_oi_cil']))
    {
        $this->nm_new_label['rx_lc_oi_cil'] = "CIL";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $rx_lc_oi_cil = $this->rx_lc_oi_cil;
   $sStyleHidden_rx_lc_oi_cil = '';
   if (isset($this->nmgp_cmp_hidden['rx_lc_oi_cil']) && $this->nmgp_cmp_hidden['rx_lc_oi_cil'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['rx_lc_oi_cil']);
       $sStyleHidden_rx_lc_oi_cil = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_rx_lc_oi_cil = 'display: none;';
   $sStyleReadInp_rx_lc_oi_cil = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['rx_lc_oi_cil']) && $this->nmgp_cmp_readonly['rx_lc_oi_cil'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['rx_lc_oi_cil']);
       $sStyleReadLab_rx_lc_oi_cil = '';
       $sStyleReadInp_rx_lc_oi_cil = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['rx_lc_oi_cil']) && $this->nmgp_cmp_hidden['rx_lc_oi_cil'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="rx_lc_oi_cil" value="<?php echo $this->form_encode_input($rx_lc_oi_cil) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_rx_lc_oi_cil_line" id="hidden_field_data_rx_lc_oi_cil" style="<?php echo $sStyleHidden_rx_lc_oi_cil; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_rx_lc_oi_cil_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_rx_lc_oi_cil_label" style=""><span id="id_label_rx_lc_oi_cil"><?php echo $this->nm_new_label['rx_lc_oi_cil']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["rx_lc_oi_cil"]) &&  $this->nmgp_cmp_readonly["rx_lc_oi_cil"] == "on") { 

 ?>
<input type="hidden" name="rx_lc_oi_cil" value="<?php echo $this->form_encode_input($rx_lc_oi_cil) . "\">" . $rx_lc_oi_cil . ""; ?>
<?php } else { ?>
<span id="id_read_on_rx_lc_oi_cil" class="sc-ui-readonly-rx_lc_oi_cil css_rx_lc_oi_cil_line" style="<?php echo $sStyleReadLab_rx_lc_oi_cil; ?>"><?php echo $this->form_format_readonly("rx_lc_oi_cil", $this->form_encode_input($this->rx_lc_oi_cil)); ?></span><span id="id_read_off_rx_lc_oi_cil" class="css_read_off_rx_lc_oi_cil<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_rx_lc_oi_cil; ?>">
 <input class="sc-js-input scFormObjectOdd css_rx_lc_oi_cil_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_rx_lc_oi_cil" type=text name="rx_lc_oi_cil" value="<?php echo $this->form_encode_input($rx_lc_oi_cil) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=5"; } ?> alt="{datatype: 'decimal', maxLength: 5, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['rx_lc_oi_cil']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['rx_lc_oi_cil']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['rx_lc_oi_cil']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['rx_lc_oi_cil']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_rx_lc_oi_cil_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_rx_lc_oi_cil_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['rx_lc_oi_eje']))
    {
        $this->nm_new_label['rx_lc_oi_eje'] = "EJE";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $rx_lc_oi_eje = $this->rx_lc_oi_eje;
   $sStyleHidden_rx_lc_oi_eje = '';
   if (isset($this->nmgp_cmp_hidden['rx_lc_oi_eje']) && $this->nmgp_cmp_hidden['rx_lc_oi_eje'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['rx_lc_oi_eje']);
       $sStyleHidden_rx_lc_oi_eje = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_rx_lc_oi_eje = 'display: none;';
   $sStyleReadInp_rx_lc_oi_eje = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['rx_lc_oi_eje']) && $this->nmgp_cmp_readonly['rx_lc_oi_eje'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['rx_lc_oi_eje']);
       $sStyleReadLab_rx_lc_oi_eje = '';
       $sStyleReadInp_rx_lc_oi_eje = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['rx_lc_oi_eje']) && $this->nmgp_cmp_hidden['rx_lc_oi_eje'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="rx_lc_oi_eje" value="<?php echo $this->form_encode_input($rx_lc_oi_eje) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_rx_lc_oi_eje_line" id="hidden_field_data_rx_lc_oi_eje" style="<?php echo $sStyleHidden_rx_lc_oi_eje; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_rx_lc_oi_eje_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_rx_lc_oi_eje_label" style=""><span id="id_label_rx_lc_oi_eje"><?php echo $this->nm_new_label['rx_lc_oi_eje']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["rx_lc_oi_eje"]) &&  $this->nmgp_cmp_readonly["rx_lc_oi_eje"] == "on") { 

 ?>
<input type="hidden" name="rx_lc_oi_eje" value="<?php echo $this->form_encode_input($rx_lc_oi_eje) . "\">" . $rx_lc_oi_eje . ""; ?>
<?php } else { ?>
<span id="id_read_on_rx_lc_oi_eje" class="sc-ui-readonly-rx_lc_oi_eje css_rx_lc_oi_eje_line" style="<?php echo $sStyleReadLab_rx_lc_oi_eje; ?>"><?php echo $this->form_format_readonly("rx_lc_oi_eje", $this->form_encode_input($this->rx_lc_oi_eje)); ?></span><span id="id_read_off_rx_lc_oi_eje" class="css_read_off_rx_lc_oi_eje<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_rx_lc_oi_eje; ?>">
 <input class="sc-js-input scFormObjectOdd css_rx_lc_oi_eje_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_rx_lc_oi_eje" type=text name="rx_lc_oi_eje" value="<?php echo $this->form_encode_input($rx_lc_oi_eje) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=5"; } ?> alt="{datatype: 'decimal', maxLength: 5, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['rx_lc_oi_eje']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['rx_lc_oi_eje']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['rx_lc_oi_eje']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['rx_lc_oi_eje']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_rx_lc_oi_eje_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_rx_lc_oi_eje_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_rx_lc_oi_eje_dumb = ('' == $sStyleHidden_rx_lc_oi_eje) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_rx_lc_oi_eje_dumb" style="<?php echo $sStyleHidden_rx_lc_oi_eje_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_44"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_44"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_44" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['rx_lc_oi_tipolente']))
    {
        $this->nm_new_label['rx_lc_oi_tipolente'] = "TIPO DE LENTE";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $rx_lc_oi_tipolente = $this->rx_lc_oi_tipolente;
   $sStyleHidden_rx_lc_oi_tipolente = '';
   if (isset($this->nmgp_cmp_hidden['rx_lc_oi_tipolente']) && $this->nmgp_cmp_hidden['rx_lc_oi_tipolente'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['rx_lc_oi_tipolente']);
       $sStyleHidden_rx_lc_oi_tipolente = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_rx_lc_oi_tipolente = 'display: none;';
   $sStyleReadInp_rx_lc_oi_tipolente = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['rx_lc_oi_tipolente']) && $this->nmgp_cmp_readonly['rx_lc_oi_tipolente'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['rx_lc_oi_tipolente']);
       $sStyleReadLab_rx_lc_oi_tipolente = '';
       $sStyleReadInp_rx_lc_oi_tipolente = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['rx_lc_oi_tipolente']) && $this->nmgp_cmp_hidden['rx_lc_oi_tipolente'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="rx_lc_oi_tipolente" value="<?php echo $this->form_encode_input($rx_lc_oi_tipolente) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_rx_lc_oi_tipolente_line" id="hidden_field_data_rx_lc_oi_tipolente" style="<?php echo $sStyleHidden_rx_lc_oi_tipolente; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_rx_lc_oi_tipolente_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_rx_lc_oi_tipolente_label" style=""><span id="id_label_rx_lc_oi_tipolente"><?php echo $this->nm_new_label['rx_lc_oi_tipolente']; ?></span></span><br>
<?php
$rx_lc_oi_tipolente_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($rx_lc_oi_tipolente));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["rx_lc_oi_tipolente"]) &&  $this->nmgp_cmp_readonly["rx_lc_oi_tipolente"] == "on") { 

 ?>
<input type="hidden" name="rx_lc_oi_tipolente" value="<?php echo $this->form_encode_input($rx_lc_oi_tipolente) . "\">" . $rx_lc_oi_tipolente_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_rx_lc_oi_tipolente" class="sc-ui-readonly-rx_lc_oi_tipolente css_rx_lc_oi_tipolente_line" style="<?php echo $sStyleReadLab_rx_lc_oi_tipolente; ?>"><?php echo $this->form_format_readonly("rx_lc_oi_tipolente", $this->form_encode_input($rx_lc_oi_tipolente_val)); ?></span><span id="id_read_off_rx_lc_oi_tipolente" class="css_read_off_rx_lc_oi_tipolente<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_rx_lc_oi_tipolente; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_rx_lc_oi_tipolente_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="rx_lc_oi_tipolente" id="id_sc_field_rx_lc_oi_tipolente" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $rx_lc_oi_tipolente; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_rx_lc_oi_tipolente_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_rx_lc_oi_tipolente_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_rx_lc_oi_tipolente_dumb = ('' == $sStyleHidden_rx_lc_oi_tipolente) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_rx_lc_oi_tipolente_dumb" style="<?php echo $sStyleHidden_rx_lc_oi_tipolente_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_45"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_45"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_45" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['diagnosticos_label']))
    {
        $this->nm_new_label['diagnosticos_label'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $diagnosticos_label = $this->diagnosticos_label;
   $sStyleHidden_diagnosticos_label = '';
   if (isset($this->nmgp_cmp_hidden['diagnosticos_label']) && $this->nmgp_cmp_hidden['diagnosticos_label'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['diagnosticos_label']);
       $sStyleHidden_diagnosticos_label = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_diagnosticos_label = 'display: none;';
   $sStyleReadInp_diagnosticos_label = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['diagnosticos_label']) && $this->nmgp_cmp_readonly['diagnosticos_label'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['diagnosticos_label']);
       $sStyleReadLab_diagnosticos_label = '';
       $sStyleReadInp_diagnosticos_label = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['diagnosticos_label']) && $this->nmgp_cmp_hidden['diagnosticos_label'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="diagnosticos_label" value="<?php echo $this->form_encode_input($diagnosticos_label) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_diagnosticos_label_line" id="hidden_field_data_diagnosticos_label" style="<?php echo $sStyleHidden_diagnosticos_label; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_diagnosticos_label_line" style="vertical-align: top;padding: 0px"><span id="id_read_on_diagnosticos_label css_diagnosticos_label_line" style="<?php echo $sStyleReadLab_diagnosticos_label; ?>"><?php echo $fieldContent; ?></span><span id="id_read_off_diagnosticos_label" class="css_read_off_diagnosticos_label" style="<?php echo $sStyleReadInp_diagnosticos_label; ?>"><span id="id_ajax_label_diagnosticos_label"><?php echo $diagnosticos_label?></span>
</span><input type="hidden" name="diagnosticos_label" value="<?php echo $this->form_encode_input($diagnosticos_label); ?>">
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_diagnosticos_label_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_diagnosticos_label_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_diagnosticos_label_dumb = ('' == $sStyleHidden_diagnosticos_label) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_diagnosticos_label_dumb" style="<?php echo $sStyleHidden_diagnosticos_label_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_46"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_46"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_46" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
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
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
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
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_enf_cie10']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_enf_cie10'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_enf_cie10']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_enf_cie10'] = array(); 
    }

   $old_value_rx_uso_od_esf = $this->rx_uso_od_esf;
   $old_value_rx_uso_od_cil = $this->rx_uso_od_cil;
   $old_value_rx_uso_od_eje = $this->rx_uso_od_eje;
   $old_value_rx_uso_od_av = $this->rx_uso_od_av;
   $old_value_rx_uso_od_add = $this->rx_uso_od_add;
   $old_value_rx_uso_od_av1 = $this->rx_uso_od_av1;
   $old_value_rx_uso_oi_esf = $this->rx_uso_oi_esf;
   $old_value_rx_uso_oi_cil = $this->rx_uso_oi_cil;
   $old_value_rx_uso_oi_eje = $this->rx_uso_oi_eje;
   $old_value_rx_uso_oi_av = $this->rx_uso_oi_av;
   $old_value_rx_uso_oi_add = $this->rx_uso_oi_add;
   $old_value_rx_uso_oi_av1 = $this->rx_uso_oi_av1;
   $old_value_av_sinrx_od_vl = $this->av_sinrx_od_vl;
   $old_value_av_sinrx_od_vp = $this->av_sinrx_od_vp;
   $old_value_av_sinrx_od_ph = $this->av_sinrx_od_ph;
   $old_value_av_sinrx_oi_vl = $this->av_sinrx_oi_vl;
   $old_value_av_sinrx_oi_vp = $this->av_sinrx_oi_vp;
   $old_value_av_sinrx_oi_ph = $this->av_sinrx_oi_ph;
   $old_value_refraccion_od_esf = $this->refraccion_od_esf;
   $old_value_refraccion_od_cil = $this->refraccion_od_cil;
   $old_value_refraccion_od_eje = $this->refraccion_od_eje;
   $old_value_refraccion_od_av = $this->refraccion_od_av;
   $old_value_refraccion_oi_esf = $this->refraccion_oi_esf;
   $old_value_refraccion_oi_cil = $this->refraccion_oi_cil;
   $old_value_refraccion_oi_eje = $this->refraccion_oi_eje;
   $old_value_refraccion_oi_av = $this->refraccion_oi_av;
   $old_value_rx_final_od_esf = $this->rx_final_od_esf;
   $old_value_rx_final_od_cil = $this->rx_final_od_cil;
   $old_value_rx_final_od_eje = $this->rx_final_od_eje;
   $old_value_rx_final_od_av = $this->rx_final_od_av;
   $old_value_rx_final_od_add = $this->rx_final_od_add;
   $old_value_rx_final_od_av1 = $this->rx_final_od_av1;
   $old_value_dp_od_1 = $this->dp_od_1;
   $old_value_dp_od = $this->dp_od;
   $old_value_rx_final_oi_esf = $this->rx_final_oi_esf;
   $old_value_rx_final_oi_cil = $this->rx_final_oi_cil;
   $old_value_rx_final_oi_eje = $this->rx_final_oi_eje;
   $old_value_rx_final_oi_av = $this->rx_final_oi_av;
   $old_value_rx_final_oi_add = $this->rx_final_oi_add;
   $old_value_rx_final_oi_av1 = $this->rx_final_oi_av1;
   $old_value_dp_oi_1 = $this->dp_oi_1;
   $old_value_dp_oi = $this->dp_oi;
   $old_value_rx_lc_od_esf = $this->rx_lc_od_esf;
   $old_value_rx_lc_od_cil = $this->rx_lc_od_cil;
   $old_value_rx_lc_od_eje = $this->rx_lc_od_eje;
   $old_value_rx_lc_oi_esf = $this->rx_lc_oi_esf;
   $old_value_rx_lc_oi_cil = $this->rx_lc_oi_cil;
   $old_value_rx_lc_oi_eje = $this->rx_lc_oi_eje;
   $old_value_enf_cie10 = $this->enf_cie10;
   $old_value_fecha_control = $this->fecha_control;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("enf_cie10");

   $unformatted_value_rx_uso_od_esf = $this->rx_uso_od_esf;
   $unformatted_value_rx_uso_od_cil = $this->rx_uso_od_cil;
   $unformatted_value_rx_uso_od_eje = $this->rx_uso_od_eje;
   $unformatted_value_rx_uso_od_av = $this->rx_uso_od_av;
   $unformatted_value_rx_uso_od_add = $this->rx_uso_od_add;
   $unformatted_value_rx_uso_od_av1 = $this->rx_uso_od_av1;
   $unformatted_value_rx_uso_oi_esf = $this->rx_uso_oi_esf;
   $unformatted_value_rx_uso_oi_cil = $this->rx_uso_oi_cil;
   $unformatted_value_rx_uso_oi_eje = $this->rx_uso_oi_eje;
   $unformatted_value_rx_uso_oi_av = $this->rx_uso_oi_av;
   $unformatted_value_rx_uso_oi_add = $this->rx_uso_oi_add;
   $unformatted_value_rx_uso_oi_av1 = $this->rx_uso_oi_av1;
   $unformatted_value_av_sinrx_od_vl = $this->av_sinrx_od_vl;
   $unformatted_value_av_sinrx_od_vp = $this->av_sinrx_od_vp;
   $unformatted_value_av_sinrx_od_ph = $this->av_sinrx_od_ph;
   $unformatted_value_av_sinrx_oi_vl = $this->av_sinrx_oi_vl;
   $unformatted_value_av_sinrx_oi_vp = $this->av_sinrx_oi_vp;
   $unformatted_value_av_sinrx_oi_ph = $this->av_sinrx_oi_ph;
   $unformatted_value_refraccion_od_esf = $this->refraccion_od_esf;
   $unformatted_value_refraccion_od_cil = $this->refraccion_od_cil;
   $unformatted_value_refraccion_od_eje = $this->refraccion_od_eje;
   $unformatted_value_refraccion_od_av = $this->refraccion_od_av;
   $unformatted_value_refraccion_oi_esf = $this->refraccion_oi_esf;
   $unformatted_value_refraccion_oi_cil = $this->refraccion_oi_cil;
   $unformatted_value_refraccion_oi_eje = $this->refraccion_oi_eje;
   $unformatted_value_refraccion_oi_av = $this->refraccion_oi_av;
   $unformatted_value_rx_final_od_esf = $this->rx_final_od_esf;
   $unformatted_value_rx_final_od_cil = $this->rx_final_od_cil;
   $unformatted_value_rx_final_od_eje = $this->rx_final_od_eje;
   $unformatted_value_rx_final_od_av = $this->rx_final_od_av;
   $unformatted_value_rx_final_od_add = $this->rx_final_od_add;
   $unformatted_value_rx_final_od_av1 = $this->rx_final_od_av1;
   $unformatted_value_dp_od_1 = $this->dp_od_1;
   $unformatted_value_dp_od = $this->dp_od;
   $unformatted_value_rx_final_oi_esf = $this->rx_final_oi_esf;
   $unformatted_value_rx_final_oi_cil = $this->rx_final_oi_cil;
   $unformatted_value_rx_final_oi_eje = $this->rx_final_oi_eje;
   $unformatted_value_rx_final_oi_av = $this->rx_final_oi_av;
   $unformatted_value_rx_final_oi_add = $this->rx_final_oi_add;
   $unformatted_value_rx_final_oi_av1 = $this->rx_final_oi_av1;
   $unformatted_value_dp_oi_1 = $this->dp_oi_1;
   $unformatted_value_dp_oi = $this->dp_oi;
   $unformatted_value_rx_lc_od_esf = $this->rx_lc_od_esf;
   $unformatted_value_rx_lc_od_cil = $this->rx_lc_od_cil;
   $unformatted_value_rx_lc_od_eje = $this->rx_lc_od_eje;
   $unformatted_value_rx_lc_oi_esf = $this->rx_lc_oi_esf;
   $unformatted_value_rx_lc_oi_cil = $this->rx_lc_oi_cil;
   $unformatted_value_rx_lc_oi_eje = $this->rx_lc_oi_eje;
   $unformatted_value_enf_cie10 = $this->enf_cie10;
   $unformatted_value_fecha_control = $this->fecha_control;

   $nm_comando = "SELECT id_cie10, desc4 FROM gs_list_cie10 WHERE id_cie10 = " . substr($this->Db->qstr($this->enf_cie10), 1, -1) . " ORDER BY desc4";

   $this->rx_uso_od_esf = $old_value_rx_uso_od_esf;
   $this->rx_uso_od_cil = $old_value_rx_uso_od_cil;
   $this->rx_uso_od_eje = $old_value_rx_uso_od_eje;
   $this->rx_uso_od_av = $old_value_rx_uso_od_av;
   $this->rx_uso_od_add = $old_value_rx_uso_od_add;
   $this->rx_uso_od_av1 = $old_value_rx_uso_od_av1;
   $this->rx_uso_oi_esf = $old_value_rx_uso_oi_esf;
   $this->rx_uso_oi_cil = $old_value_rx_uso_oi_cil;
   $this->rx_uso_oi_eje = $old_value_rx_uso_oi_eje;
   $this->rx_uso_oi_av = $old_value_rx_uso_oi_av;
   $this->rx_uso_oi_add = $old_value_rx_uso_oi_add;
   $this->rx_uso_oi_av1 = $old_value_rx_uso_oi_av1;
   $this->av_sinrx_od_vl = $old_value_av_sinrx_od_vl;
   $this->av_sinrx_od_vp = $old_value_av_sinrx_od_vp;
   $this->av_sinrx_od_ph = $old_value_av_sinrx_od_ph;
   $this->av_sinrx_oi_vl = $old_value_av_sinrx_oi_vl;
   $this->av_sinrx_oi_vp = $old_value_av_sinrx_oi_vp;
   $this->av_sinrx_oi_ph = $old_value_av_sinrx_oi_ph;
   $this->refraccion_od_esf = $old_value_refraccion_od_esf;
   $this->refraccion_od_cil = $old_value_refraccion_od_cil;
   $this->refraccion_od_eje = $old_value_refraccion_od_eje;
   $this->refraccion_od_av = $old_value_refraccion_od_av;
   $this->refraccion_oi_esf = $old_value_refraccion_oi_esf;
   $this->refraccion_oi_cil = $old_value_refraccion_oi_cil;
   $this->refraccion_oi_eje = $old_value_refraccion_oi_eje;
   $this->refraccion_oi_av = $old_value_refraccion_oi_av;
   $this->rx_final_od_esf = $old_value_rx_final_od_esf;
   $this->rx_final_od_cil = $old_value_rx_final_od_cil;
   $this->rx_final_od_eje = $old_value_rx_final_od_eje;
   $this->rx_final_od_av = $old_value_rx_final_od_av;
   $this->rx_final_od_add = $old_value_rx_final_od_add;
   $this->rx_final_od_av1 = $old_value_rx_final_od_av1;
   $this->dp_od_1 = $old_value_dp_od_1;
   $this->dp_od = $old_value_dp_od;
   $this->rx_final_oi_esf = $old_value_rx_final_oi_esf;
   $this->rx_final_oi_cil = $old_value_rx_final_oi_cil;
   $this->rx_final_oi_eje = $old_value_rx_final_oi_eje;
   $this->rx_final_oi_av = $old_value_rx_final_oi_av;
   $this->rx_final_oi_add = $old_value_rx_final_oi_add;
   $this->rx_final_oi_av1 = $old_value_rx_final_oi_av1;
   $this->dp_oi_1 = $old_value_dp_oi_1;
   $this->dp_oi = $old_value_dp_oi;
   $this->rx_lc_od_esf = $old_value_rx_lc_od_esf;
   $this->rx_lc_od_cil = $old_value_rx_lc_od_cil;
   $this->rx_lc_od_eje = $old_value_rx_lc_od_eje;
   $this->rx_lc_oi_esf = $old_value_rx_lc_oi_esf;
   $this->rx_lc_oi_cil = $old_value_rx_lc_oi_cil;
   $this->rx_lc_oi_eje = $old_value_rx_lc_oi_eje;
   $this->enf_cie10 = $old_value_enf_cie10;
   $this->fecha_control = $old_value_fecha_control;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_enf_cie10'][] = $rs->fields[0];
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
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_enf_cie10']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_enf_cie10'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_enf_cie10']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_enf_cie10'] = array(); 
    }

   $old_value_rx_uso_od_esf = $this->rx_uso_od_esf;
   $old_value_rx_uso_od_cil = $this->rx_uso_od_cil;
   $old_value_rx_uso_od_eje = $this->rx_uso_od_eje;
   $old_value_rx_uso_od_av = $this->rx_uso_od_av;
   $old_value_rx_uso_od_add = $this->rx_uso_od_add;
   $old_value_rx_uso_od_av1 = $this->rx_uso_od_av1;
   $old_value_rx_uso_oi_esf = $this->rx_uso_oi_esf;
   $old_value_rx_uso_oi_cil = $this->rx_uso_oi_cil;
   $old_value_rx_uso_oi_eje = $this->rx_uso_oi_eje;
   $old_value_rx_uso_oi_av = $this->rx_uso_oi_av;
   $old_value_rx_uso_oi_add = $this->rx_uso_oi_add;
   $old_value_rx_uso_oi_av1 = $this->rx_uso_oi_av1;
   $old_value_av_sinrx_od_vl = $this->av_sinrx_od_vl;
   $old_value_av_sinrx_od_vp = $this->av_sinrx_od_vp;
   $old_value_av_sinrx_od_ph = $this->av_sinrx_od_ph;
   $old_value_av_sinrx_oi_vl = $this->av_sinrx_oi_vl;
   $old_value_av_sinrx_oi_vp = $this->av_sinrx_oi_vp;
   $old_value_av_sinrx_oi_ph = $this->av_sinrx_oi_ph;
   $old_value_refraccion_od_esf = $this->refraccion_od_esf;
   $old_value_refraccion_od_cil = $this->refraccion_od_cil;
   $old_value_refraccion_od_eje = $this->refraccion_od_eje;
   $old_value_refraccion_od_av = $this->refraccion_od_av;
   $old_value_refraccion_oi_esf = $this->refraccion_oi_esf;
   $old_value_refraccion_oi_cil = $this->refraccion_oi_cil;
   $old_value_refraccion_oi_eje = $this->refraccion_oi_eje;
   $old_value_refraccion_oi_av = $this->refraccion_oi_av;
   $old_value_rx_final_od_esf = $this->rx_final_od_esf;
   $old_value_rx_final_od_cil = $this->rx_final_od_cil;
   $old_value_rx_final_od_eje = $this->rx_final_od_eje;
   $old_value_rx_final_od_av = $this->rx_final_od_av;
   $old_value_rx_final_od_add = $this->rx_final_od_add;
   $old_value_rx_final_od_av1 = $this->rx_final_od_av1;
   $old_value_dp_od_1 = $this->dp_od_1;
   $old_value_dp_od = $this->dp_od;
   $old_value_rx_final_oi_esf = $this->rx_final_oi_esf;
   $old_value_rx_final_oi_cil = $this->rx_final_oi_cil;
   $old_value_rx_final_oi_eje = $this->rx_final_oi_eje;
   $old_value_rx_final_oi_av = $this->rx_final_oi_av;
   $old_value_rx_final_oi_add = $this->rx_final_oi_add;
   $old_value_rx_final_oi_av1 = $this->rx_final_oi_av1;
   $old_value_dp_oi_1 = $this->dp_oi_1;
   $old_value_dp_oi = $this->dp_oi;
   $old_value_rx_lc_od_esf = $this->rx_lc_od_esf;
   $old_value_rx_lc_od_cil = $this->rx_lc_od_cil;
   $old_value_rx_lc_od_eje = $this->rx_lc_od_eje;
   $old_value_rx_lc_oi_esf = $this->rx_lc_oi_esf;
   $old_value_rx_lc_oi_cil = $this->rx_lc_oi_cil;
   $old_value_rx_lc_oi_eje = $this->rx_lc_oi_eje;
   $old_value_enf_cie10 = $this->enf_cie10;
   $old_value_fecha_control = $this->fecha_control;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("enf_cie10");

   $unformatted_value_rx_uso_od_esf = $this->rx_uso_od_esf;
   $unformatted_value_rx_uso_od_cil = $this->rx_uso_od_cil;
   $unformatted_value_rx_uso_od_eje = $this->rx_uso_od_eje;
   $unformatted_value_rx_uso_od_av = $this->rx_uso_od_av;
   $unformatted_value_rx_uso_od_add = $this->rx_uso_od_add;
   $unformatted_value_rx_uso_od_av1 = $this->rx_uso_od_av1;
   $unformatted_value_rx_uso_oi_esf = $this->rx_uso_oi_esf;
   $unformatted_value_rx_uso_oi_cil = $this->rx_uso_oi_cil;
   $unformatted_value_rx_uso_oi_eje = $this->rx_uso_oi_eje;
   $unformatted_value_rx_uso_oi_av = $this->rx_uso_oi_av;
   $unformatted_value_rx_uso_oi_add = $this->rx_uso_oi_add;
   $unformatted_value_rx_uso_oi_av1 = $this->rx_uso_oi_av1;
   $unformatted_value_av_sinrx_od_vl = $this->av_sinrx_od_vl;
   $unformatted_value_av_sinrx_od_vp = $this->av_sinrx_od_vp;
   $unformatted_value_av_sinrx_od_ph = $this->av_sinrx_od_ph;
   $unformatted_value_av_sinrx_oi_vl = $this->av_sinrx_oi_vl;
   $unformatted_value_av_sinrx_oi_vp = $this->av_sinrx_oi_vp;
   $unformatted_value_av_sinrx_oi_ph = $this->av_sinrx_oi_ph;
   $unformatted_value_refraccion_od_esf = $this->refraccion_od_esf;
   $unformatted_value_refraccion_od_cil = $this->refraccion_od_cil;
   $unformatted_value_refraccion_od_eje = $this->refraccion_od_eje;
   $unformatted_value_refraccion_od_av = $this->refraccion_od_av;
   $unformatted_value_refraccion_oi_esf = $this->refraccion_oi_esf;
   $unformatted_value_refraccion_oi_cil = $this->refraccion_oi_cil;
   $unformatted_value_refraccion_oi_eje = $this->refraccion_oi_eje;
   $unformatted_value_refraccion_oi_av = $this->refraccion_oi_av;
   $unformatted_value_rx_final_od_esf = $this->rx_final_od_esf;
   $unformatted_value_rx_final_od_cil = $this->rx_final_od_cil;
   $unformatted_value_rx_final_od_eje = $this->rx_final_od_eje;
   $unformatted_value_rx_final_od_av = $this->rx_final_od_av;
   $unformatted_value_rx_final_od_add = $this->rx_final_od_add;
   $unformatted_value_rx_final_od_av1 = $this->rx_final_od_av1;
   $unformatted_value_dp_od_1 = $this->dp_od_1;
   $unformatted_value_dp_od = $this->dp_od;
   $unformatted_value_rx_final_oi_esf = $this->rx_final_oi_esf;
   $unformatted_value_rx_final_oi_cil = $this->rx_final_oi_cil;
   $unformatted_value_rx_final_oi_eje = $this->rx_final_oi_eje;
   $unformatted_value_rx_final_oi_av = $this->rx_final_oi_av;
   $unformatted_value_rx_final_oi_add = $this->rx_final_oi_add;
   $unformatted_value_rx_final_oi_av1 = $this->rx_final_oi_av1;
   $unformatted_value_dp_oi_1 = $this->dp_oi_1;
   $unformatted_value_dp_oi = $this->dp_oi;
   $unformatted_value_rx_lc_od_esf = $this->rx_lc_od_esf;
   $unformatted_value_rx_lc_od_cil = $this->rx_lc_od_cil;
   $unformatted_value_rx_lc_od_eje = $this->rx_lc_od_eje;
   $unformatted_value_rx_lc_oi_esf = $this->rx_lc_oi_esf;
   $unformatted_value_rx_lc_oi_cil = $this->rx_lc_oi_cil;
   $unformatted_value_rx_lc_oi_eje = $this->rx_lc_oi_eje;
   $unformatted_value_enf_cie10 = $this->enf_cie10;
   $unformatted_value_fecha_control = $this->fecha_control;

   $nm_comando = "SELECT id_cie10, desc4 FROM gs_list_cie10 WHERE id_cie10 = " . substr($this->Db->qstr($this->enf_cie10), 1, -1) . " ORDER BY desc4";

   $this->rx_uso_od_esf = $old_value_rx_uso_od_esf;
   $this->rx_uso_od_cil = $old_value_rx_uso_od_cil;
   $this->rx_uso_od_eje = $old_value_rx_uso_od_eje;
   $this->rx_uso_od_av = $old_value_rx_uso_od_av;
   $this->rx_uso_od_add = $old_value_rx_uso_od_add;
   $this->rx_uso_od_av1 = $old_value_rx_uso_od_av1;
   $this->rx_uso_oi_esf = $old_value_rx_uso_oi_esf;
   $this->rx_uso_oi_cil = $old_value_rx_uso_oi_cil;
   $this->rx_uso_oi_eje = $old_value_rx_uso_oi_eje;
   $this->rx_uso_oi_av = $old_value_rx_uso_oi_av;
   $this->rx_uso_oi_add = $old_value_rx_uso_oi_add;
   $this->rx_uso_oi_av1 = $old_value_rx_uso_oi_av1;
   $this->av_sinrx_od_vl = $old_value_av_sinrx_od_vl;
   $this->av_sinrx_od_vp = $old_value_av_sinrx_od_vp;
   $this->av_sinrx_od_ph = $old_value_av_sinrx_od_ph;
   $this->av_sinrx_oi_vl = $old_value_av_sinrx_oi_vl;
   $this->av_sinrx_oi_vp = $old_value_av_sinrx_oi_vp;
   $this->av_sinrx_oi_ph = $old_value_av_sinrx_oi_ph;
   $this->refraccion_od_esf = $old_value_refraccion_od_esf;
   $this->refraccion_od_cil = $old_value_refraccion_od_cil;
   $this->refraccion_od_eje = $old_value_refraccion_od_eje;
   $this->refraccion_od_av = $old_value_refraccion_od_av;
   $this->refraccion_oi_esf = $old_value_refraccion_oi_esf;
   $this->refraccion_oi_cil = $old_value_refraccion_oi_cil;
   $this->refraccion_oi_eje = $old_value_refraccion_oi_eje;
   $this->refraccion_oi_av = $old_value_refraccion_oi_av;
   $this->rx_final_od_esf = $old_value_rx_final_od_esf;
   $this->rx_final_od_cil = $old_value_rx_final_od_cil;
   $this->rx_final_od_eje = $old_value_rx_final_od_eje;
   $this->rx_final_od_av = $old_value_rx_final_od_av;
   $this->rx_final_od_add = $old_value_rx_final_od_add;
   $this->rx_final_od_av1 = $old_value_rx_final_od_av1;
   $this->dp_od_1 = $old_value_dp_od_1;
   $this->dp_od = $old_value_dp_od;
   $this->rx_final_oi_esf = $old_value_rx_final_oi_esf;
   $this->rx_final_oi_cil = $old_value_rx_final_oi_cil;
   $this->rx_final_oi_eje = $old_value_rx_final_oi_eje;
   $this->rx_final_oi_av = $old_value_rx_final_oi_av;
   $this->rx_final_oi_add = $old_value_rx_final_oi_add;
   $this->rx_final_oi_av1 = $old_value_rx_final_oi_av1;
   $this->dp_oi_1 = $old_value_dp_oi_1;
   $this->dp_oi = $old_value_dp_oi;
   $this->rx_lc_od_esf = $old_value_rx_lc_od_esf;
   $this->rx_lc_od_cil = $old_value_rx_lc_od_cil;
   $this->rx_lc_od_eje = $old_value_rx_lc_od_eje;
   $this->rx_lc_oi_esf = $old_value_rx_lc_oi_esf;
   $this->rx_lc_oi_cil = $old_value_rx_lc_oi_cil;
   $this->rx_lc_oi_eje = $old_value_rx_lc_oi_eje;
   $this->enf_cie10 = $old_value_enf_cie10;
   $this->fecha_control = $old_value_fecha_control;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_enf_cie10'][] = $rs->fields[0];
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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_tipo_diagnostico']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_tipo_diagnostico'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_tipo_diagnostico']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_tipo_diagnostico'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_tipo_diagnostico']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_tipo_diagnostico'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_tipo_diagnostico']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_tipo_diagnostico'] = array(); 
    }

   $old_value_rx_uso_od_esf = $this->rx_uso_od_esf;
   $old_value_rx_uso_od_cil = $this->rx_uso_od_cil;
   $old_value_rx_uso_od_eje = $this->rx_uso_od_eje;
   $old_value_rx_uso_od_av = $this->rx_uso_od_av;
   $old_value_rx_uso_od_add = $this->rx_uso_od_add;
   $old_value_rx_uso_od_av1 = $this->rx_uso_od_av1;
   $old_value_rx_uso_oi_esf = $this->rx_uso_oi_esf;
   $old_value_rx_uso_oi_cil = $this->rx_uso_oi_cil;
   $old_value_rx_uso_oi_eje = $this->rx_uso_oi_eje;
   $old_value_rx_uso_oi_av = $this->rx_uso_oi_av;
   $old_value_rx_uso_oi_add = $this->rx_uso_oi_add;
   $old_value_rx_uso_oi_av1 = $this->rx_uso_oi_av1;
   $old_value_av_sinrx_od_vl = $this->av_sinrx_od_vl;
   $old_value_av_sinrx_od_vp = $this->av_sinrx_od_vp;
   $old_value_av_sinrx_od_ph = $this->av_sinrx_od_ph;
   $old_value_av_sinrx_oi_vl = $this->av_sinrx_oi_vl;
   $old_value_av_sinrx_oi_vp = $this->av_sinrx_oi_vp;
   $old_value_av_sinrx_oi_ph = $this->av_sinrx_oi_ph;
   $old_value_refraccion_od_esf = $this->refraccion_od_esf;
   $old_value_refraccion_od_cil = $this->refraccion_od_cil;
   $old_value_refraccion_od_eje = $this->refraccion_od_eje;
   $old_value_refraccion_od_av = $this->refraccion_od_av;
   $old_value_refraccion_oi_esf = $this->refraccion_oi_esf;
   $old_value_refraccion_oi_cil = $this->refraccion_oi_cil;
   $old_value_refraccion_oi_eje = $this->refraccion_oi_eje;
   $old_value_refraccion_oi_av = $this->refraccion_oi_av;
   $old_value_rx_final_od_esf = $this->rx_final_od_esf;
   $old_value_rx_final_od_cil = $this->rx_final_od_cil;
   $old_value_rx_final_od_eje = $this->rx_final_od_eje;
   $old_value_rx_final_od_av = $this->rx_final_od_av;
   $old_value_rx_final_od_add = $this->rx_final_od_add;
   $old_value_rx_final_od_av1 = $this->rx_final_od_av1;
   $old_value_dp_od_1 = $this->dp_od_1;
   $old_value_dp_od = $this->dp_od;
   $old_value_rx_final_oi_esf = $this->rx_final_oi_esf;
   $old_value_rx_final_oi_cil = $this->rx_final_oi_cil;
   $old_value_rx_final_oi_eje = $this->rx_final_oi_eje;
   $old_value_rx_final_oi_av = $this->rx_final_oi_av;
   $old_value_rx_final_oi_add = $this->rx_final_oi_add;
   $old_value_rx_final_oi_av1 = $this->rx_final_oi_av1;
   $old_value_dp_oi_1 = $this->dp_oi_1;
   $old_value_dp_oi = $this->dp_oi;
   $old_value_rx_lc_od_esf = $this->rx_lc_od_esf;
   $old_value_rx_lc_od_cil = $this->rx_lc_od_cil;
   $old_value_rx_lc_od_eje = $this->rx_lc_od_eje;
   $old_value_rx_lc_oi_esf = $this->rx_lc_oi_esf;
   $old_value_rx_lc_oi_cil = $this->rx_lc_oi_cil;
   $old_value_rx_lc_oi_eje = $this->rx_lc_oi_eje;
   $old_value_enf_cie10 = $this->enf_cie10;
   $old_value_fecha_control = $this->fecha_control;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_rx_uso_od_esf = $this->rx_uso_od_esf;
   $unformatted_value_rx_uso_od_cil = $this->rx_uso_od_cil;
   $unformatted_value_rx_uso_od_eje = $this->rx_uso_od_eje;
   $unformatted_value_rx_uso_od_av = $this->rx_uso_od_av;
   $unformatted_value_rx_uso_od_add = $this->rx_uso_od_add;
   $unformatted_value_rx_uso_od_av1 = $this->rx_uso_od_av1;
   $unformatted_value_rx_uso_oi_esf = $this->rx_uso_oi_esf;
   $unformatted_value_rx_uso_oi_cil = $this->rx_uso_oi_cil;
   $unformatted_value_rx_uso_oi_eje = $this->rx_uso_oi_eje;
   $unformatted_value_rx_uso_oi_av = $this->rx_uso_oi_av;
   $unformatted_value_rx_uso_oi_add = $this->rx_uso_oi_add;
   $unformatted_value_rx_uso_oi_av1 = $this->rx_uso_oi_av1;
   $unformatted_value_av_sinrx_od_vl = $this->av_sinrx_od_vl;
   $unformatted_value_av_sinrx_od_vp = $this->av_sinrx_od_vp;
   $unformatted_value_av_sinrx_od_ph = $this->av_sinrx_od_ph;
   $unformatted_value_av_sinrx_oi_vl = $this->av_sinrx_oi_vl;
   $unformatted_value_av_sinrx_oi_vp = $this->av_sinrx_oi_vp;
   $unformatted_value_av_sinrx_oi_ph = $this->av_sinrx_oi_ph;
   $unformatted_value_refraccion_od_esf = $this->refraccion_od_esf;
   $unformatted_value_refraccion_od_cil = $this->refraccion_od_cil;
   $unformatted_value_refraccion_od_eje = $this->refraccion_od_eje;
   $unformatted_value_refraccion_od_av = $this->refraccion_od_av;
   $unformatted_value_refraccion_oi_esf = $this->refraccion_oi_esf;
   $unformatted_value_refraccion_oi_cil = $this->refraccion_oi_cil;
   $unformatted_value_refraccion_oi_eje = $this->refraccion_oi_eje;
   $unformatted_value_refraccion_oi_av = $this->refraccion_oi_av;
   $unformatted_value_rx_final_od_esf = $this->rx_final_od_esf;
   $unformatted_value_rx_final_od_cil = $this->rx_final_od_cil;
   $unformatted_value_rx_final_od_eje = $this->rx_final_od_eje;
   $unformatted_value_rx_final_od_av = $this->rx_final_od_av;
   $unformatted_value_rx_final_od_add = $this->rx_final_od_add;
   $unformatted_value_rx_final_od_av1 = $this->rx_final_od_av1;
   $unformatted_value_dp_od_1 = $this->dp_od_1;
   $unformatted_value_dp_od = $this->dp_od;
   $unformatted_value_rx_final_oi_esf = $this->rx_final_oi_esf;
   $unformatted_value_rx_final_oi_cil = $this->rx_final_oi_cil;
   $unformatted_value_rx_final_oi_eje = $this->rx_final_oi_eje;
   $unformatted_value_rx_final_oi_av = $this->rx_final_oi_av;
   $unformatted_value_rx_final_oi_add = $this->rx_final_oi_add;
   $unformatted_value_rx_final_oi_av1 = $this->rx_final_oi_av1;
   $unformatted_value_dp_oi_1 = $this->dp_oi_1;
   $unformatted_value_dp_oi = $this->dp_oi;
   $unformatted_value_rx_lc_od_esf = $this->rx_lc_od_esf;
   $unformatted_value_rx_lc_od_cil = $this->rx_lc_od_cil;
   $unformatted_value_rx_lc_od_eje = $this->rx_lc_od_eje;
   $unformatted_value_rx_lc_oi_esf = $this->rx_lc_oi_esf;
   $unformatted_value_rx_lc_oi_cil = $this->rx_lc_oi_cil;
   $unformatted_value_rx_lc_oi_eje = $this->rx_lc_oi_eje;
   $unformatted_value_enf_cie10 = $this->enf_cie10;
   $unformatted_value_fecha_control = $this->fecha_control;

   $nm_comando = "SELECT id_tipodiagnostico, tipo  FROM gs_list_tipodiagnostico  ORDER BY id_tipodiagnostico";

   $this->rx_uso_od_esf = $old_value_rx_uso_od_esf;
   $this->rx_uso_od_cil = $old_value_rx_uso_od_cil;
   $this->rx_uso_od_eje = $old_value_rx_uso_od_eje;
   $this->rx_uso_od_av = $old_value_rx_uso_od_av;
   $this->rx_uso_od_add = $old_value_rx_uso_od_add;
   $this->rx_uso_od_av1 = $old_value_rx_uso_od_av1;
   $this->rx_uso_oi_esf = $old_value_rx_uso_oi_esf;
   $this->rx_uso_oi_cil = $old_value_rx_uso_oi_cil;
   $this->rx_uso_oi_eje = $old_value_rx_uso_oi_eje;
   $this->rx_uso_oi_av = $old_value_rx_uso_oi_av;
   $this->rx_uso_oi_add = $old_value_rx_uso_oi_add;
   $this->rx_uso_oi_av1 = $old_value_rx_uso_oi_av1;
   $this->av_sinrx_od_vl = $old_value_av_sinrx_od_vl;
   $this->av_sinrx_od_vp = $old_value_av_sinrx_od_vp;
   $this->av_sinrx_od_ph = $old_value_av_sinrx_od_ph;
   $this->av_sinrx_oi_vl = $old_value_av_sinrx_oi_vl;
   $this->av_sinrx_oi_vp = $old_value_av_sinrx_oi_vp;
   $this->av_sinrx_oi_ph = $old_value_av_sinrx_oi_ph;
   $this->refraccion_od_esf = $old_value_refraccion_od_esf;
   $this->refraccion_od_cil = $old_value_refraccion_od_cil;
   $this->refraccion_od_eje = $old_value_refraccion_od_eje;
   $this->refraccion_od_av = $old_value_refraccion_od_av;
   $this->refraccion_oi_esf = $old_value_refraccion_oi_esf;
   $this->refraccion_oi_cil = $old_value_refraccion_oi_cil;
   $this->refraccion_oi_eje = $old_value_refraccion_oi_eje;
   $this->refraccion_oi_av = $old_value_refraccion_oi_av;
   $this->rx_final_od_esf = $old_value_rx_final_od_esf;
   $this->rx_final_od_cil = $old_value_rx_final_od_cil;
   $this->rx_final_od_eje = $old_value_rx_final_od_eje;
   $this->rx_final_od_av = $old_value_rx_final_od_av;
   $this->rx_final_od_add = $old_value_rx_final_od_add;
   $this->rx_final_od_av1 = $old_value_rx_final_od_av1;
   $this->dp_od_1 = $old_value_dp_od_1;
   $this->dp_od = $old_value_dp_od;
   $this->rx_final_oi_esf = $old_value_rx_final_oi_esf;
   $this->rx_final_oi_cil = $old_value_rx_final_oi_cil;
   $this->rx_final_oi_eje = $old_value_rx_final_oi_eje;
   $this->rx_final_oi_av = $old_value_rx_final_oi_av;
   $this->rx_final_oi_add = $old_value_rx_final_oi_add;
   $this->rx_final_oi_av1 = $old_value_rx_final_oi_av1;
   $this->dp_oi_1 = $old_value_dp_oi_1;
   $this->dp_oi = $old_value_dp_oi;
   $this->rx_lc_od_esf = $old_value_rx_lc_od_esf;
   $this->rx_lc_od_cil = $old_value_rx_lc_od_cil;
   $this->rx_lc_od_eje = $old_value_rx_lc_od_eje;
   $this->rx_lc_oi_esf = $old_value_rx_lc_oi_esf;
   $this->rx_lc_oi_cil = $old_value_rx_lc_oi_cil;
   $this->rx_lc_oi_eje = $old_value_rx_lc_oi_eje;
   $this->enf_cie10 = $old_value_enf_cie10;
   $this->fecha_control = $old_value_fecha_control;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['Lookup_tipo_diagnostico'][] = $rs->fields[0];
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
 <textarea class="sc-js-input scFormObjectOdd css_comentarios_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="comentarios" id="id_sc_field_comentarios" rows="1" cols="10"
 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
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
   <a name="bloco_47"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_47"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_47" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['detalle_diagnostico']))
    {
        $this->nm_new_label['detalle_diagnostico'] = "detalle_diagnostico";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $detalle_diagnostico = $this->detalle_diagnostico;
   $sStyleHidden_detalle_diagnostico = '';
   if (isset($this->nmgp_cmp_hidden['detalle_diagnostico']) && $this->nmgp_cmp_hidden['detalle_diagnostico'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['detalle_diagnostico']);
       $sStyleHidden_detalle_diagnostico = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_detalle_diagnostico = 'display: none;';
   $sStyleReadInp_detalle_diagnostico = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['detalle_diagnostico']) && $this->nmgp_cmp_readonly['detalle_diagnostico'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['detalle_diagnostico']);
       $sStyleReadLab_detalle_diagnostico = '';
       $sStyleReadInp_detalle_diagnostico = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['detalle_diagnostico']) && $this->nmgp_cmp_hidden['detalle_diagnostico'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="detalle_diagnostico" value="<?php echo $this->form_encode_input($detalle_diagnostico) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_detalle_diagnostico_line" id="hidden_field_data_detalle_diagnostico" style="<?php echo $sStyleHidden_detalle_diagnostico; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_detalle_diagnostico_line" style="vertical-align: top;padding: 0px">
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_detalle_diagnostico'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_detalle_diagnostico'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['gs_form_diagnostico_mob_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_detalle_diagnostico'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['gs_form_diagnostico_mob_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_diagnostico_mob']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_diagnostico_mob']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_diagnostico_mob']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_diagnostico_mob']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_diagnostico_mob']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_diagnostico_mob']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_diagnostico_mob']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_diagnostico_mob']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_diagnostico_mob']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_diagnostico_mob']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_diagnostico_mob']['embutida_liga_qtd_reg'] = '10';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_diagnostico_mob']['embutida_liga_tp_pag'] = 'parcial';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_diagnostico_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_diagnostico_mob']['foreign_key']['consulta'] = $this->nmgp_dados_form['consulta'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_diagnostico_mob']['foreign_key']['control'] = $this->nmgp_dados_form['control'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_diagnostico_mob']['where_filter'] = "consulta = " . $this->nmgp_dados_form['consulta'] . " AND control = " . $this->nmgp_dados_form['control'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_diagnostico_mob']['where_detal']  = "consulta = " . $this->nmgp_dados_form['consulta'] . " AND control = " . $this->nmgp_dados_form['control'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_consulta_optometria_mob']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_diagnostico_mob']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'gs_form_consulta_optometria_mob_empty.htm' : $this->Ini->link_gs_form_diagnostico_mob_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y';
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_diagnostico_mob'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['gs_form_diagnostico_mob_script_case_init'] ]['gs_form_diagnostico'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_detalle_diagnostico']) && 'nmsc_iframe_liga_gs_form_diagnostico_mob' != $this->Ini->sc_lig_target['C_@scinf_detalle_diagnostico'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_detalle_diagnostico'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['gs_form_diagnostico_mob_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_detalle_diagnostico'] ?>", "<?php echo $sDetailSrc; ?>");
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_detalle_diagnostico_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_detalle_diagnostico_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_detalle_diagnostico_dumb = ('' == $sStyleHidden_detalle_diagnostico) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_detalle_diagnostico_dumb" style="<?php echo $sStyleHidden_detalle_diagnostico_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_48"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_48"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_48" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['observaciones']))
    {
        $this->nm_new_label['observaciones'] = "Observaciones";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $observaciones = $this->observaciones;
   $sStyleHidden_observaciones = '';
   if (isset($this->nmgp_cmp_hidden['observaciones']) && $this->nmgp_cmp_hidden['observaciones'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['observaciones']);
       $sStyleHidden_observaciones = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_observaciones = 'display: none;';
   $sStyleReadInp_observaciones = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['observaciones']) && $this->nmgp_cmp_readonly['observaciones'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['observaciones']);
       $sStyleReadLab_observaciones = '';
       $sStyleReadInp_observaciones = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['observaciones']) && $this->nmgp_cmp_hidden['observaciones'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="observaciones" value="<?php echo $this->form_encode_input($observaciones) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_observaciones_line" id="hidden_field_data_observaciones" style="<?php echo $sStyleHidden_observaciones; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_observaciones_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_observaciones_label" style=""><span id="id_label_observaciones"><?php echo $this->nm_new_label['observaciones']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['php_cmp_required']['observaciones']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['php_cmp_required']['observaciones'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php
$observaciones_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($observaciones));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["observaciones"]) &&  $this->nmgp_cmp_readonly["observaciones"] == "on") { 

 ?>
<input type="hidden" name="observaciones" value="<?php echo $this->form_encode_input($observaciones) . "\">" . $observaciones_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_observaciones" class="sc-ui-readonly-observaciones css_observaciones_line" style="<?php echo $sStyleReadLab_observaciones; ?>"><?php echo $this->form_format_readonly("observaciones", $this->form_encode_input($observaciones_val)); ?></span><span id="id_read_off_observaciones" class="css_read_off_observaciones<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_observaciones; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_observaciones_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="observaciones" id="id_sc_field_observaciones" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $observaciones; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_observaciones_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_observaciones_text"></span></td></tr></table></td></tr></table> </TD>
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

    <TD class="scFormDataOdd css_recomendaciones_line" id="hidden_field_data_recomendaciones" style="<?php echo $sStyleHidden_recomendaciones; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_recomendaciones_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_recomendaciones_label" style=""><span id="id_label_recomendaciones"><?php echo $this->nm_new_label['recomendaciones']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['php_cmp_required']['recomendaciones']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['php_cmp_required']['recomendaciones'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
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
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['fecha_control']))
    {
        $this->nm_new_label['fecha_control'] = "Fecha Control";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fecha_control = $this->fecha_control;
   $sStyleHidden_fecha_control = '';
   if (isset($this->nmgp_cmp_hidden['fecha_control']) && $this->nmgp_cmp_hidden['fecha_control'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fecha_control']);
       $sStyleHidden_fecha_control = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fecha_control = 'display: none;';
   $sStyleReadInp_fecha_control = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fecha_control']) && $this->nmgp_cmp_readonly['fecha_control'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fecha_control']);
       $sStyleReadLab_fecha_control = '';
       $sStyleReadInp_fecha_control = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fecha_control']) && $this->nmgp_cmp_hidden['fecha_control'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fecha_control" value="<?php echo $this->form_encode_input($fecha_control) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fecha_control_line" id="hidden_field_data_fecha_control" style="<?php echo $sStyleHidden_fecha_control; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fecha_control_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fecha_control_label" style=""><span id="id_label_fecha_control"><?php echo $this->nm_new_label['fecha_control']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fecha_control"]) &&  $this->nmgp_cmp_readonly["fecha_control"] == "on") { 

 ?>
<input type="hidden" name="fecha_control" value="<?php echo $this->form_encode_input($fecha_control) . "\">" . $fecha_control . ""; ?>
<?php } else { ?>
<span id="id_read_on_fecha_control" class="sc-ui-readonly-fecha_control css_fecha_control_line" style="<?php echo $sStyleReadLab_fecha_control; ?>"><?php echo $this->form_format_readonly("fecha_control", $this->form_encode_input($fecha_control)); ?></span><span id="id_read_off_fecha_control" class="css_read_off_fecha_control<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fecha_control; ?>"><?php
$tmp_form_data = $this->field_config['fecha_control']['date_format'];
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

 <input class="sc-js-input scFormObjectOdd css_fecha_control_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_fecha_control" type=text name="fecha_control" value="<?php echo $this->form_encode_input($fecha_control) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fecha_control']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fecha_control']['date_format']; ?>', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span>
&nbsp;<span class="scFormDataHelpOdd"><?php echo $tmp_form_data; ?></span></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fecha_control_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_control_text"></span></td></tr></table></td></tr></table> </TD>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['run_iframe'] != "R")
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['run_iframe'] != "R")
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
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['run_iframe'] != "F") { if ('parcial' == $this->form_paginacao) {?><script>summary_atualiza(<?php echo ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['reg_start'] + 1). ", " . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['reg_qtd'] . ", " . ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['total'] + 1)?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['run_iframe'] != "F") { if ('total' == $this->form_paginacao) {?><script>summary_atualiza(1, <?php echo $this->sc_max_reg . ", " . $this->sc_max_reg?>);</script><?php }} ?>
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
  $nm_sc_blocos_da_pag = array(0,1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33,34,35,36,37,38,39,40,41,42,43,44,45,46,47,48);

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
  $nm_sc_blocos_da_pag = array(0,1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33,34,35,36,37,38,39,40,41,42,43,44,45,46,47,48);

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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("gs_form_consulta_optometria_mob");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("gs_form_consulta_optometria_mob");
 parent.scAjaxDetailHeight("gs_form_consulta_optometria_mob", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("gs_form_consulta_optometria_mob", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("gs_form_consulta_optometria_mob", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['sc_modal'])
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
$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_consulta_optometria_mob']['buttonStatus'] = $this->nmgp_botoes;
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
