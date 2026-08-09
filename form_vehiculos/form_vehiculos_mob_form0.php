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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmi_titl'] . " vehiculos"); } else { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmu_titl'] . " vehiculos"); } ?></TITLE>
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
  var sc_img_mupload_pending = '<?php echo $this->Ini->path_icones; ?>/<?php echo $this->Ini->Img_mupload_pending; ?>';
  var sc_img_mupload_finished = '<?php echo $this->Ini->path_icones; ?>/<?php echo $this->Ini->Img_mupload_finished; ?>';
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
.css_read_off_fecha_exp button {
	background-color: transparent;
	border: 0;
	padding: 0
}
.css_read_off_fecha_compra button {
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_progressbar.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_progressbar<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" />
<?php
   include_once("../_lib/css/" . $this->Ini->str_schema_all . "_tab.php");
 }
?>
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>form_vehiculos/form_vehiculos_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("form_vehiculos_mob_sajax_js.php");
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
<?php

include_once('form_vehiculos_mob_jquery.php');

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

  $('#SC_fast_search_t').keyup(function(e) {
   scQuickSearchKeyUp('t', e);
  });

  addAutocomplete(this);

  $("#hidden_bloco_1").each(function() {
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
     if ($('#t').length>0) {
         scQuickSearchKeyUp('t', null);
     }
   });
   function scQuickSearchSubmit_t() {
     nm_move('fast_search', 't');
   }

   function scQuickSearchKeyUp(sPos, e) {
     if (null != e) {
       var keyPressed = e.charCode || e.keyCode || e.which;
       if (13 == keyPressed) {
         if ('t' == sPos) scQuickSearchSubmit_t();
       }
       else
       {
           $('#SC_fast_search_submit_'+sPos).show();
       }
     }
   }
   function nm_gp_submit_qsearch(pos)
   {
        nm_move('fast_search', pos);
   }
   function nm_gp_open_qsearch_div(pos)
   {
        if($('#SC_fast_search_dropdown_' + pos).hasClass('fa-caret-down'))
        {
            if(($('#quicksearchph_' + pos).offset().top+$('#id_qs_div_' + pos).height()+10) >= $(document).height())
            {
                $('#id_qs_div_' + pos).offset({top:($('#quicksearchph_' + pos).offset().top-($('#quicksearchph_' + pos).height()/2)-$('#id_qs_div_' + pos).height()-4)});
            }

            nm_gp_open_qsearch_div_store_temp(pos);
            $('#SC_fast_search_dropdown_' + pos).removeClass('fa-caret-down').addClass('fa-caret-up');
        }
        else
        {
            $('#SC_fast_search_dropdown_' + pos).removeClass('fa-caret-up').addClass('fa-caret-down');
        }
        $('#id_qs_div_' + pos).toggle();
   }

   var tmp_qs_arr_fields = [], tmp_qs_arr_cond = "";
   function nm_gp_open_qsearch_div_store_temp(pos)
   {
        tmp_qs_arr_fields = [], tmp_qs_str_cond = "";

        if($('#fast_search_f0_' + pos).prop('type') == 'select-multiple')
        {
            tmp_qs_arr_fields = $('#fast_search_f0_' + pos).val();
        }
        else
        {
            tmp_qs_arr_fields.push($('#fast_search_f0_' + pos).val());
        }

        tmp_qs_str_cond = $('#cond_fast_search_f0_' + pos).val();
   }

   function nm_gp_cancel_qsearch_div_store_temp(pos)
   {
        $('#fast_search_f0_' + pos).val('');
        $("#fast_search_f0_" + pos + " option").prop('selected', false);
        for(it=0; it<tmp_qs_arr_fields.length; it++)
        {
            $("#fast_search_f0_" + pos + " option[value='"+ tmp_qs_arr_fields[it] +"']").prop('selected', true);
        }
        $("#fast_search_f0_" + pos).change();
        tmp_qs_arr_fields = [];

        $('#cond_fast_search_f0_' + pos).val(tmp_qs_str_cond);
        $('#cond_fast_search_f0_' + pos).change();
        tmp_qs_str_cond = "";

        nm_gp_open_qsearch_div(pos);
   } if($(".sc-ui-block-control").length) {
  preloadBlock = new Image();
  preloadBlock.src = "<?php echo $this->Ini->path_icones; ?>/" + sc_blockExp;
 }

 var show_block = {
    "hidden_bloco_1": true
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
    if ("hidden_bloco_2" == block_id) {
      scAjaxDetailHeight("form_documentos_vehiculos", "600");
    }
    if ("hidden_bloco_3" == block_id) {
      scAjaxDetailHeight("form_servic_produc_vehiculo", $($("#nmsc_iframe_liga_form_servic_produc_vehiculo")[0].contentWindow.document).innerHeight());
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


  $(".sc-ui-autocomp-proveedor", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "proveedor" != sId ? sId.substr(9) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_form_vehiculos_mob_event_proveedor_onchange) { do_ajax_form_vehiculos_mob_event_proveedor_onchange(sRow); }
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
     url: "form_vehiculos_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_proveedor",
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
    var sId = $(this).attr("id").substr(6), sRow = 'proveedor' != sId ? sId.substr(9) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'proveedor' != sId ? sId.substr(9) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_proveedor", elem).on("focus", function() {
    $("#id_sc_field_proveedor").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_proveedor").trigger("blur");
  });

  $(".sc-ui-autocomp-propietario", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "propietario" != sId ? sId.substr(11) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_form_vehiculos_mob_event_propietario_onchange) { do_ajax_form_vehiculos_mob_event_propietario_onchange(sRow); }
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
     url: "form_vehiculos_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_propietario",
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
    var sId = $(this).attr("id").substr(6), sRow = 'propietario' != sId ? sId.substr(11) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'propietario' != sId ? sId.substr(11) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_propietario", elem).on("focus", function() {
    $("#id_sc_field_propietario").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_propietario").trigger("blur");
  });
}
</script>
</HEAD>
<?php
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['recarga'];
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
    $remove_border = '';
    $vertical_center = '';
?>
<body class="scFormPage" style="<?php echo $remove_margin . $str_iframe_body . $vertical_center; ?>">
<?php

if (isset($_SESSION['scriptcase']['form_vehiculos']['error_buffer']) && '' != $_SESSION['scriptcase']['form_vehiculos']['error_buffer'])
{
    echo $_SESSION['scriptcase']['form_vehiculos']['error_buffer'];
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
 include_once("form_vehiculos_mob_js0.php");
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
               action="form_vehiculos_mob.php" 
               target="_self">
<input type="hidden" name="nmgp_url_saida" value="">
<?php
if ('novo' == $this->nmgp_opcao || 'incluir' == $this->nmgp_opcao)
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['insert_validation'] = md5(time() . rand(1, 99999));
?>
<input type="hidden" name="nmgp_ins_valid" value="<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['insert_validation']; ?>">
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
<input type="hidden" name="id_vehiculo" value="<?php  echo $this->form_encode_input($this->id_vehiculo) ?>">
<input type="hidden" name="_sc_force_mobile" id="sc-id-mobile-control" value="" />
<?php
$_SESSION['scriptcase']['error_span_title']['form_vehiculos_mob'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['form_vehiculos_mob'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['dashboard_info']['maximized']))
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
        	<td id="lin1_col1" class="scFormHeaderFont"><span><?php if ($this->nmgp_opcao == "novo") { echo "" . $this->Ini->Nm_lang['lang_othr_frmi_titl'] . " vehiculos"; } else { echo "" . $this->Ini->Nm_lang['lang_othr_frmu_titl'] . " vehiculos"; } ?></span></td>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['run_iframe'] != "R")
{
    $NM_btn = false;
      if ($this->nmgp_botoes['qsearch'] == "on" && $opcao_botoes != "novo")
      {
          $OPC_cmp = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['fast_search'][0] : "";
          $OPC_arg = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['fast_search'][1] : "";
          $OPC_dat = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['fast_search'][2] : "";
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
?> 
     </td> 
     <td nowrap align="center" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['new'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bnovo", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_new_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Enter)", "sc-unique-btn-11", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!$this->Embutida_call || $this->sc_evento == "novo" || $this->sc_evento == "insert" || $this->sc_evento == "incluir")) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bincluir", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_ins_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Enter)", "sc-unique-btn-12", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!$this->Embutida_call || $this->sc_evento == "novo" || $this->sc_evento == "insert" || $this->sc_evento == "incluir")) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on" && $this->nmgp_botoes['cancel'] == "on") && ($this->nm_flag_saida_novo != "S" || $this->nmgp_botoes['exit'] != "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bcancelar", "scBtnFn_sys_format_cnl()", "scBtnFn_sys_format_cnl()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Escape)", "sc-unique-btn-13", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['update'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "balterar", "scBtnFn_sys_format_alt()", "scBtnFn_sys_format_alt()", "sc_b_upd_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + S)", "sc-unique-btn-14", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['delete'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bexcluir", "scBtnFn_sys_format_exc()", "scBtnFn_sys_format_exc()", "sc_b_del_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Delete)", "sc-unique-btn-15", "", "");?>
 
<?php
        $NM_btn = true;
    }
?> 
     </td> 
     <td nowrap align="right" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
    if (($opcao_botoes != "novo") && ($opcao_botoes != "novo")) {
        $sCondStyle = ($this->nmgp_botoes['volver'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "volver", "scBtnFn_volver()", "scBtnFn_volver()", "sc_volver_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && ($opcao_botoes != "novo")) {
        $sCondStyle = ($this->nmgp_botoes['volver'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "volver", "scBtnFn_volver()", "scBtnFn_volver()", "sc_volver_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['empty_filter'] = true;
       }
  }
?>
<script type="text/javascript">
var pag_ativa = "form_vehiculos_mob_form0";
</script>
<ul class="scTabLine sc-ui-page-tab-line">
<?php
    $this->tabCssClass = array(
        'form_vehiculos_mob_form0' => array(
            'title' => "DATOS BASICOS",
            'class' => $nmgp_num_form == "form_vehiculos_mob_form0" ? "scTabActive" : "scTabInactive",
        ),
        'form_vehiculos_mob_form1' => array(
            'title' => "DOCUMENTOS LEGALES",
            'class' => $nmgp_num_form == "form_vehiculos_mob_form1" ? "scTabActive" : "scTabInactive",
        ),
        'form_vehiculos_mob_form2' => array(
            'title' => "SERVICIOS/ARTÍCULOS",
            'class' => $nmgp_num_form == "form_vehiculos_mob_form2" ? "scTabActive" : "scTabInactive",
        ),
        'form_vehiculos_mob_form3' => array(
            'title' => "SUBIR ARCHIVOS ",
            'class' => $nmgp_num_form == "form_vehiculos_mob_form3" ? "scTabActive" : "scTabInactive",
        ),
    );
        if (!empty($this->Ini->nm_hidden_pages)) {
                foreach ($this->Ini->nm_hidden_pages as $pageName => $pageStatus) {
                        if ('DATOS BASICOS' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_vehiculos_mob_form0']['class'] = 'scTabInactive';
                        }
                        if ('DOCUMENTOS LEGALES' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_vehiculos_mob_form1']['class'] = 'scTabInactive';
                        }
                        if ('SERVICIOS/ARTÍCULOS' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_vehiculos_mob_form2']['class'] = 'scTabInactive';
                        }
                        if ('SUBIR ARCHIVOS ' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_vehiculos_mob_form3']['class'] = 'scTabInactive';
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
    $css_celula = $this->tabCssClass["form_vehiculos_mob_form0"]['class'];
?>
   <li id="id_form_vehiculos_mob_form0" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_vehiculos_mob_form0')">
     DATOS BASICOS
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_vehiculos_mob_form1"]['class'];
?>
   <li id="id_form_vehiculos_mob_form1" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_vehiculos_mob_form1')">
     DOCUMENTOS LEGALES
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_vehiculos_mob_form2"]['class'];
?>
   <li id="id_form_vehiculos_mob_form2" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_vehiculos_mob_form2')">
     SERVICIOS/ARTÍCULOS
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_vehiculos_mob_form3"]['class'];
?>
   <li id="id_form_vehiculos_mob_form3" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_vehiculos_mob_form3')">
     SUBIR ARCHIVOS 
    </a>
   </li>
</ul>
<div style='clear:both'></div>
</td></tr> 
<tr><td style="padding: 0px">
<div id="form_vehiculos_mob_form0" style='display: none; width: 1px; height: 0px; overflow: scroll'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_0"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_0" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['estado']))
   {
       $this->nm_new_label['estado'] = "Estado";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $estado = $this->estado;
   $sStyleHidden_estado = '';
   if (isset($this->nmgp_cmp_hidden['estado']) && $this->nmgp_cmp_hidden['estado'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['estado']);
       $sStyleHidden_estado = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_estado = 'display: none;';
   $sStyleReadInp_estado = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['estado']) && $this->nmgp_cmp_readonly['estado'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['estado']);
       $sStyleReadLab_estado = '';
       $sStyleReadInp_estado = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['estado']) && $this->nmgp_cmp_hidden['estado'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="estado" value="<?php echo $this->form_encode_input($this->estado) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_estado_line" id="hidden_field_data_estado" style="<?php echo $sStyleHidden_estado; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_estado_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_estado_label" style=""><span id="id_label_estado"><?php echo $this->nm_new_label['estado']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['php_cmp_required']['estado']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['php_cmp_required']['estado'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["estado"]) &&  $this->nmgp_cmp_readonly["estado"] == "on") { 

$estado_look = "";
 if ($this->estado == "1") { $estado_look .= "Disponible" ;} 
 if ($this->estado == "2") { $estado_look .= "Operación" ;} 
 if ($this->estado == "3") { $estado_look .= "	 No Disponible Falla Mecánica" ;} 
 if ($this->estado == "4") { $estado_look .= "	 No Disponible Accidente" ;} 
 if ($this->estado == "5") { $estado_look .= "No Disponible Inmovilización" ;} 
 if ($this->estado == "6") { $estado_look .= "No disponible doc. Legal" ;} 
 if ($this->estado == "7") { $estado_look .= "Inactivo" ;} 
 if (empty($estado_look)) { $estado_look = $this->estado; }
?>
<input type="hidden" name="estado" value="<?php echo $this->form_encode_input($estado) . "\">" . $estado_look . ""; ?>
<?php } else { ?>
<?php

$estado_look = "";
 if ($this->estado == "1") { $estado_look .= "Disponible" ;} 
 if ($this->estado == "2") { $estado_look .= "Operación" ;} 
 if ($this->estado == "3") { $estado_look .= "	 No Disponible Falla Mecánica" ;} 
 if ($this->estado == "4") { $estado_look .= "	 No Disponible Accidente" ;} 
 if ($this->estado == "5") { $estado_look .= "No Disponible Inmovilización" ;} 
 if ($this->estado == "6") { $estado_look .= "No disponible doc. Legal" ;} 
 if ($this->estado == "7") { $estado_look .= "Inactivo" ;} 
 if (empty($estado_look)) { $estado_look = $this->estado; }
?>
<span id="id_read_on_estado" class="css_estado_line"  style="<?php echo $sStyleReadLab_estado; ?>"><?php echo $this->form_format_readonly("estado", $this->form_encode_input($estado_look)); ?></span><span id="id_read_off_estado" class="css_read_off_estado<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_estado; ?>">
 <span id="idAjaxSelect_estado" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOdd css_estado_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_estado" name="estado" size="1" alt="{type: 'select', enterTab: false}">
 <option  value="1" <?php  if ($this->estado == "1") { echo " selected" ;} ?>>Disponible</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_estado'][] = '1'; ?>
 <option  value="2" <?php  if ($this->estado == "2") { echo " selected" ;} ?>>Operación</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_estado'][] = '2'; ?>
 <option  value="3" <?php  if ($this->estado == "3") { echo " selected" ;} ?>>	 No Disponible Falla Mecánica</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_estado'][] = '3'; ?>
 <option  value="4" <?php  if ($this->estado == "4") { echo " selected" ;} ?>>	 No Disponible Accidente</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_estado'][] = '4'; ?>
 <option  value="5" <?php  if ($this->estado == "5") { echo " selected" ;} ?>>No Disponible Inmovilización</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_estado'][] = '5'; ?>
 <option  value="6" <?php  if ($this->estado == "6") { echo " selected" ;} ?>>No disponible doc. Legal</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_estado'][] = '6'; ?>
 <option  value="7" <?php  if ($this->estado == "7") { echo " selected" ;} ?>>Inactivo</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_estado'][] = '7'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_estado_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_estado_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['empresa_subcentrocosto_id']))
   {
       $this->nm_new_label['empresa_subcentrocosto_id'] = "Subcentro de costo";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $empresa_subcentrocosto_id = $this->empresa_subcentrocosto_id;
   $sStyleHidden_empresa_subcentrocosto_id = '';
   if (isset($this->nmgp_cmp_hidden['empresa_subcentrocosto_id']) && $this->nmgp_cmp_hidden['empresa_subcentrocosto_id'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['empresa_subcentrocosto_id']);
       $sStyleHidden_empresa_subcentrocosto_id = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_empresa_subcentrocosto_id = 'display: none;';
   $sStyleReadInp_empresa_subcentrocosto_id = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['empresa_subcentrocosto_id']) && $this->nmgp_cmp_readonly['empresa_subcentrocosto_id'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['empresa_subcentrocosto_id']);
       $sStyleReadLab_empresa_subcentrocosto_id = '';
       $sStyleReadInp_empresa_subcentrocosto_id = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['empresa_subcentrocosto_id']) && $this->nmgp_cmp_hidden['empresa_subcentrocosto_id'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="empresa_subcentrocosto_id" value="<?php echo $this->form_encode_input($this->empresa_subcentrocosto_id) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_empresa_subcentrocosto_id_line" id="hidden_field_data_empresa_subcentrocosto_id" style="<?php echo $sStyleHidden_empresa_subcentrocosto_id; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_empresa_subcentrocosto_id_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_empresa_subcentrocosto_id_label" style=""><span id="id_label_empresa_subcentrocosto_id"><?php echo $this->nm_new_label['empresa_subcentrocosto_id']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["empresa_subcentrocosto_id"]) &&  $this->nmgp_cmp_readonly["empresa_subcentrocosto_id"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_empresa_subcentrocosto_id']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_empresa_subcentrocosto_id'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_empresa_subcentrocosto_id']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_empresa_subcentrocosto_id'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_empresa_subcentrocosto_id']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_empresa_subcentrocosto_id'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_empresa_subcentrocosto_id']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_empresa_subcentrocosto_id'] = array(); 
    }

   $old_value_licencia_transito = $this->licencia_transito;
   $old_value_fecha_exp = $this->fecha_exp;
   $old_value_modelo = $this->modelo;
   $old_value_cilindraje = $this->cilindraje;
   $old_value_kilometraje = $this->kilometraje;
   $old_value_fecha_compra = $this->fecha_compra;
   $old_value_proveedor = $this->proveedor;
   $old_value_propietario = $this->propietario;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_licencia_transito = $this->licencia_transito;
   $unformatted_value_fecha_exp = $this->fecha_exp;
   $unformatted_value_modelo = $this->modelo;
   $unformatted_value_cilindraje = $this->cilindraje;
   $unformatted_value_kilometraje = $this->kilometraje;
   $unformatted_value_fecha_compra = $this->fecha_compra;
   $unformatted_value_proveedor = $this->proveedor;
   $unformatted_value_propietario = $this->propietario;

   $nm_comando = "SELECT id, nombre  FROM empresa_subcentrocosto  WHERE 1 " . $_SESSION['busqueda'] . " ORDER BY nombre";

   $this->licencia_transito = $old_value_licencia_transito;
   $this->fecha_exp = $old_value_fecha_exp;
   $this->modelo = $old_value_modelo;
   $this->cilindraje = $old_value_cilindraje;
   $this->kilometraje = $old_value_kilometraje;
   $this->fecha_compra = $old_value_fecha_compra;
   $this->proveedor = $old_value_proveedor;
   $this->propietario = $old_value_propietario;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_empresa_subcentrocosto_id'][] = $rs->fields[0];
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
   $empresa_subcentrocosto_id_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->empresa_subcentrocosto_id_1))
          {
              foreach ($this->empresa_subcentrocosto_id_1 as $tmp_empresa_subcentrocosto_id)
              {
                  if (trim($tmp_empresa_subcentrocosto_id) === trim($cadaselect[1])) { $empresa_subcentrocosto_id_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->empresa_subcentrocosto_id) === trim($cadaselect[1])) { $empresa_subcentrocosto_id_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="empresa_subcentrocosto_id" value="<?php echo $this->form_encode_input($empresa_subcentrocosto_id) . "\">" . $empresa_subcentrocosto_id_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_empresa_subcentrocosto_id();
   $x = 0 ; 
   $empresa_subcentrocosto_id_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->empresa_subcentrocosto_id_1))
          {
              foreach ($this->empresa_subcentrocosto_id_1 as $tmp_empresa_subcentrocosto_id)
              {
                  if (trim($tmp_empresa_subcentrocosto_id) === trim($cadaselect[1])) { $empresa_subcentrocosto_id_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->empresa_subcentrocosto_id) === trim($cadaselect[1])) { $empresa_subcentrocosto_id_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($empresa_subcentrocosto_id_look))
          {
              $empresa_subcentrocosto_id_look = $this->empresa_subcentrocosto_id;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_empresa_subcentrocosto_id\" class=\"css_empresa_subcentrocosto_id_line\" style=\"" .  $sStyleReadLab_empresa_subcentrocosto_id . "\">" . $this->form_format_readonly("empresa_subcentrocosto_id", $this->form_encode_input($empresa_subcentrocosto_id_look)) . "</span><span id=\"id_read_off_empresa_subcentrocosto_id\" class=\"css_read_off_empresa_subcentrocosto_id" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_empresa_subcentrocosto_id . "\">";
   echo " <span id=\"idAjaxSelect_empresa_subcentrocosto_id\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_empresa_subcentrocosto_id_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_empresa_subcentrocosto_id\" name=\"empresa_subcentrocosto_id\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_empresa_subcentrocosto_id'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;","Elija una opción") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->empresa_subcentrocosto_id) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->empresa_subcentrocosto_id)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_empresa_subcentrocosto_id_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_empresa_subcentrocosto_id_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['licencia_transito']))
    {
        $this->nm_new_label['licencia_transito'] = "Licencia Transito No.";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $licencia_transito = $this->licencia_transito;
   $sStyleHidden_licencia_transito = '';
   if (isset($this->nmgp_cmp_hidden['licencia_transito']) && $this->nmgp_cmp_hidden['licencia_transito'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['licencia_transito']);
       $sStyleHidden_licencia_transito = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_licencia_transito = 'display: none;';
   $sStyleReadInp_licencia_transito = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['licencia_transito']) && $this->nmgp_cmp_readonly['licencia_transito'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['licencia_transito']);
       $sStyleReadLab_licencia_transito = '';
       $sStyleReadInp_licencia_transito = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['licencia_transito']) && $this->nmgp_cmp_hidden['licencia_transito'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="licencia_transito" value="<?php echo $this->form_encode_input($licencia_transito) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_licencia_transito_line" id="hidden_field_data_licencia_transito" style="<?php echo $sStyleHidden_licencia_transito; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_licencia_transito_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_licencia_transito_label" style=""><span id="id_label_licencia_transito"><?php echo $this->nm_new_label['licencia_transito']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['php_cmp_required']['licencia_transito']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['php_cmp_required']['licencia_transito'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["licencia_transito"]) &&  $this->nmgp_cmp_readonly["licencia_transito"] == "on") { 

 ?>
<input type="hidden" name="licencia_transito" value="<?php echo $this->form_encode_input($licencia_transito) . "\">" . $licencia_transito . ""; ?>
<?php } else { ?>
<span id="id_read_on_licencia_transito" class="sc-ui-readonly-licencia_transito css_licencia_transito_line" style="<?php echo $sStyleReadLab_licencia_transito; ?>"><?php echo $this->form_format_readonly("licencia_transito", $this->form_encode_input($this->licencia_transito)); ?></span><span id="id_read_off_licencia_transito" class="css_read_off_licencia_transito<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_licencia_transito; ?>">
 <input class="sc-js-input scFormObjectOdd css_licencia_transito_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_licencia_transito" type=text name="licencia_transito" value="<?php echo $this->form_encode_input($licencia_transito) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=30"; } ?> alt="{datatype: 'integer', maxLength: 30, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['licencia_transito']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['licencia_transito']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['licencia_transito']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_licencia_transito_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_licencia_transito_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['fecha_exp']))
    {
        $this->nm_new_label['fecha_exp'] = "Fecha expedición licencia";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fecha_exp = $this->fecha_exp;
   $sStyleHidden_fecha_exp = '';
   if (isset($this->nmgp_cmp_hidden['fecha_exp']) && $this->nmgp_cmp_hidden['fecha_exp'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fecha_exp']);
       $sStyleHidden_fecha_exp = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fecha_exp = 'display: none;';
   $sStyleReadInp_fecha_exp = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fecha_exp']) && $this->nmgp_cmp_readonly['fecha_exp'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fecha_exp']);
       $sStyleReadLab_fecha_exp = '';
       $sStyleReadInp_fecha_exp = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fecha_exp']) && $this->nmgp_cmp_hidden['fecha_exp'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fecha_exp" value="<?php echo $this->form_encode_input($fecha_exp) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fecha_exp_line" id="hidden_field_data_fecha_exp" style="<?php echo $sStyleHidden_fecha_exp; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fecha_exp_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fecha_exp_label" style=""><span id="id_label_fecha_exp"><?php echo $this->nm_new_label['fecha_exp']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['php_cmp_required']['fecha_exp']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['php_cmp_required']['fecha_exp'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fecha_exp"]) &&  $this->nmgp_cmp_readonly["fecha_exp"] == "on") { 

 ?>
<input type="hidden" name="fecha_exp" value="<?php echo $this->form_encode_input($fecha_exp) . "\">" . $fecha_exp . ""; ?>
<?php } else { ?>
<span id="id_read_on_fecha_exp" class="sc-ui-readonly-fecha_exp css_fecha_exp_line" style="<?php echo $sStyleReadLab_fecha_exp; ?>"><?php echo $this->form_format_readonly("fecha_exp", $this->form_encode_input($fecha_exp)); ?></span><span id="id_read_off_fecha_exp" class="css_read_off_fecha_exp<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fecha_exp; ?>"><?php
$tmp_form_data = $this->field_config['fecha_exp']['date_format'];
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

 <input class="sc-js-input scFormObjectOdd css_fecha_exp_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_fecha_exp" type=text name="fecha_exp" value="<?php echo $this->form_encode_input($fecha_exp) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fecha_exp']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fecha_exp']['date_format']; ?>', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fecha_exp_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_exp_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['placa']))
    {
        $this->nm_new_label['placa'] = "Placa";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $placa = $this->placa;
   $sStyleHidden_placa = '';
   if (isset($this->nmgp_cmp_hidden['placa']) && $this->nmgp_cmp_hidden['placa'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['placa']);
       $sStyleHidden_placa = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_placa = 'display: none;';
   $sStyleReadInp_placa = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['placa']) && $this->nmgp_cmp_readonly['placa'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['placa']);
       $sStyleReadLab_placa = '';
       $sStyleReadInp_placa = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['placa']) && $this->nmgp_cmp_hidden['placa'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="placa" value="<?php echo $this->form_encode_input($placa) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_placa_line" id="hidden_field_data_placa" style="<?php echo $sStyleHidden_placa; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_placa_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_placa_label" style=""><span id="id_label_placa"><?php echo $this->nm_new_label['placa']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['php_cmp_required']['placa']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['php_cmp_required']['placa'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["placa"]) &&  $this->nmgp_cmp_readonly["placa"] == "on") { 

 ?>
<input type="hidden" name="placa" value="<?php echo $this->form_encode_input($placa) . "\">" . $placa . ""; ?>
<?php } else { ?>
<span id="id_read_on_placa" class="sc-ui-readonly-placa css_placa_line" style="<?php echo $sStyleReadLab_placa; ?>"><?php echo $this->form_format_readonly("placa", $this->form_encode_input($this->placa)); ?></span><span id="id_read_off_placa" class="css_read_off_placa<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_placa; ?>">
 <input class="sc-js-input scFormObjectOdd css_placa_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_placa" type=text name="placa" value="<?php echo $this->form_encode_input($placa) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> maxlength=100 alt="{datatype: 'text', maxLength: 100, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: 'upper', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_placa_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_placa_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['marca']))
   {
       $this->nm_new_label['marca'] = "Marca";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $marca = $this->marca;
   $sStyleHidden_marca = '';
   if (isset($this->nmgp_cmp_hidden['marca']) && $this->nmgp_cmp_hidden['marca'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['marca']);
       $sStyleHidden_marca = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_marca = 'display: none;';
   $sStyleReadInp_marca = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['marca']) && $this->nmgp_cmp_readonly['marca'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['marca']);
       $sStyleReadLab_marca = '';
       $sStyleReadInp_marca = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['marca']) && $this->nmgp_cmp_hidden['marca'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="marca" value="<?php echo $this->form_encode_input($this->marca) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_marca_line" id="hidden_field_data_marca" style="<?php echo $sStyleHidden_marca; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_marca_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_marca_label" style=""><span id="id_label_marca"><?php echo $this->nm_new_label['marca']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['php_cmp_required']['marca']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['php_cmp_required']['marca'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["marca"]) &&  $this->nmgp_cmp_readonly["marca"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_marca']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_marca'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_marca']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_marca'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_marca']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_marca'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_marca']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_marca'] = array(); 
    }

   $old_value_licencia_transito = $this->licencia_transito;
   $old_value_fecha_exp = $this->fecha_exp;
   $old_value_modelo = $this->modelo;
   $old_value_cilindraje = $this->cilindraje;
   $old_value_kilometraje = $this->kilometraje;
   $old_value_fecha_compra = $this->fecha_compra;
   $old_value_proveedor = $this->proveedor;
   $old_value_propietario = $this->propietario;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_licencia_transito = $this->licencia_transito;
   $unformatted_value_fecha_exp = $this->fecha_exp;
   $unformatted_value_modelo = $this->modelo;
   $unformatted_value_cilindraje = $this->cilindraje;
   $unformatted_value_kilometraje = $this->kilometraje;
   $unformatted_value_fecha_compra = $this->fecha_compra;
   $unformatted_value_proveedor = $this->proveedor;
   $unformatted_value_propietario = $this->propietario;

   $nm_comando = "SELECT id_marcas, marca  FROM marcas  ORDER BY marca";

   $this->licencia_transito = $old_value_licencia_transito;
   $this->fecha_exp = $old_value_fecha_exp;
   $this->modelo = $old_value_modelo;
   $this->cilindraje = $old_value_cilindraje;
   $this->kilometraje = $old_value_kilometraje;
   $this->fecha_compra = $old_value_fecha_compra;
   $this->proveedor = $old_value_proveedor;
   $this->propietario = $old_value_propietario;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_marca'][] = $rs->fields[0];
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
   $marca_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->marca_1))
          {
              foreach ($this->marca_1 as $tmp_marca)
              {
                  if (trim($tmp_marca) === trim($cadaselect[1])) { $marca_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->marca) === trim($cadaselect[1])) { $marca_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="marca" value="<?php echo $this->form_encode_input($marca) . "\">" . $marca_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_marca();
   $x = 0 ; 
   $marca_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->marca_1))
          {
              foreach ($this->marca_1 as $tmp_marca)
              {
                  if (trim($tmp_marca) === trim($cadaselect[1])) { $marca_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->marca) === trim($cadaselect[1])) { $marca_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($marca_look))
          {
              $marca_look = $this->marca;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_marca\" class=\"css_marca_line\" style=\"" .  $sStyleReadLab_marca . "\">" . $this->form_format_readonly("marca", $this->form_encode_input($marca_look)) . "</span><span id=\"id_read_off_marca\" class=\"css_read_off_marca" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_marca . "\">";
   echo " <span id=\"idAjaxSelect_marca\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_marca_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_marca\" name=\"marca\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_marca'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->marca) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->marca)) 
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
   if (isset($this->Ini->sc_lig_md5["fl_form_marcas"]) && $this->Ini->sc_lig_md5["fl_form_marcas"] == "S") {
       $Parms_Lig  = "nm_evt_ret_edit*scindo_ajax_form_vehiculos_mob_lkpedt_refresh_marca*scoutnmgp_url_saida*scinmodal*scoutnmgp_outra_jan*scintrue*scoutsc_redir_atualiz*scinok*scout";
       $Md5_Lig    = "@SC_par@" . $this->form_encode_input($this->Ini->sc_page) . "@SC_par@form_vehiculos_mob@SC_par@" . md5($Parms_Lig);
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lig_Md5'][md5($Parms_Lig)] = $Parms_Lig;
   } else {
       $Md5_Lig  = "nm_evt_ret_edit*scindo_ajax_form_vehiculos_mob_lkpedt_refresh_marca*scoutnmgp_url_saida*scinmodal*scoutnmgp_outra_jan*scintrue*scoutsc_redir_atualiz*scinok*scout";
   }
 ?><?php echo nmButtonOutput($this->arr_buttons, "bform_lookuplink", "", "", "fldedt_marca", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "thickbox", "" . $this->Ini->link_fl_form_marcas_edit . "?script_case_init=" . $this->Ini->sc_page . "&nmgp_parms=" . $Md5_Lig . "&SC_lig_apl_orig=form_vehiculos_mob&KeepThis=true&TB_iframe=true&height=500&width=800&modal=true", "");?>
<?php    echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_marca_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_marca_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['linea']))
    {
        $this->nm_new_label['linea'] = "Linea";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $linea = $this->linea;
   $sStyleHidden_linea = '';
   if (isset($this->nmgp_cmp_hidden['linea']) && $this->nmgp_cmp_hidden['linea'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['linea']);
       $sStyleHidden_linea = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_linea = 'display: none;';
   $sStyleReadInp_linea = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['linea']) && $this->nmgp_cmp_readonly['linea'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['linea']);
       $sStyleReadLab_linea = '';
       $sStyleReadInp_linea = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['linea']) && $this->nmgp_cmp_hidden['linea'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="linea" value="<?php echo $this->form_encode_input($linea) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_linea_line" id="hidden_field_data_linea" style="<?php echo $sStyleHidden_linea; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_linea_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_linea_label" style=""><span id="id_label_linea"><?php echo $this->nm_new_label['linea']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["linea"]) &&  $this->nmgp_cmp_readonly["linea"] == "on") { 

 ?>
<input type="hidden" name="linea" value="<?php echo $this->form_encode_input($linea) . "\">" . $linea . ""; ?>
<?php } else { ?>
<span id="id_read_on_linea" class="sc-ui-readonly-linea css_linea_line" style="<?php echo $sStyleReadLab_linea; ?>"><?php echo $this->form_format_readonly("linea", $this->form_encode_input($this->linea)); ?></span><span id="id_read_off_linea" class="css_read_off_linea<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_linea; ?>">
 <input class="sc-js-input scFormObjectOdd css_linea_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_linea" type=text name="linea" value="<?php echo $this->form_encode_input($linea) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=50 alt="{datatype: 'text', maxLength: 50, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_linea_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_linea_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['modelo']))
    {
        $this->nm_new_label['modelo'] = "Modelo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $modelo = $this->modelo;
   $sStyleHidden_modelo = '';
   if (isset($this->nmgp_cmp_hidden['modelo']) && $this->nmgp_cmp_hidden['modelo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['modelo']);
       $sStyleHidden_modelo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_modelo = 'display: none;';
   $sStyleReadInp_modelo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['modelo']) && $this->nmgp_cmp_readonly['modelo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['modelo']);
       $sStyleReadLab_modelo = '';
       $sStyleReadInp_modelo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['modelo']) && $this->nmgp_cmp_hidden['modelo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="modelo" value="<?php echo $this->form_encode_input($modelo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_modelo_line" id="hidden_field_data_modelo" style="<?php echo $sStyleHidden_modelo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_modelo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_modelo_label" style=""><span id="id_label_modelo"><?php echo $this->nm_new_label['modelo']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['php_cmp_required']['modelo']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['php_cmp_required']['modelo'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["modelo"]) &&  $this->nmgp_cmp_readonly["modelo"] == "on") { 

 ?>
<input type="hidden" name="modelo" value="<?php echo $this->form_encode_input($modelo) . "\">" . $modelo . ""; ?>
<?php } else { ?>
<?php
    $old_modelo = $this->modelo;
    nmgp_Form_Datas($this->modelo, $this->field_config['modelo']['date_format'], $this->field_config['modelo']['date_sep']);
?>
<span id="id_read_on_modelo" class="css_modelo_line" style="<?php echo $sStyleReadLab_modelo; ?>"><?php echo $this->form_format_readonly("modelo", $this->form_encode_input($this->modelo)); ?></span><span id="id_read_off_modelo" class="css_read_off_modelo<?php echo $this->classes_100perc_fields['span_input'] ?>" style="<?php echo $sStyleReadInp_modelo; ?>"><?php
    $this->modelo = $old_modelo;
?>
<?php
    $s_date_info_pos  = strtolower(str_replace('aaaa', 'yyyy', $this->field_config['modelo']['date_format']));
    $i_date_pos_day   = strpos($s_date_info_pos, 'dd');
    $i_date_pos_month = strpos($s_date_info_pos, 'mm');
    $i_date_pos_year  = strpos($s_date_info_pos, 'yyyy');
    $i_arr_date_pos   = array($i_date_pos_day => 'd', $i_date_pos_month => 'm', $i_date_pos_year => 'y');
    ksort($i_arr_date_pos);
    $old_modelo = $this->modelo;
    nmgp_Form_Datas($this->modelo, $this->field_config['modelo']['date_format'], $this->field_config['modelo']['date_sep']);
?>
<?php
    foreach ($i_arr_date_pos as $IX => $Part_date)
    {
        if ($Part_date == "d")
        {
?>
<select class="sc-js-input scFormObjectOdd css_modelo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" name="modelo_dia" id="id_sc_field_modelo_dia">
  <option value="01"<?php  if (substr($this->modelo, $i_date_pos_day, 2) == "01") { echo " selected" ;} ?>>01</option>
  <option value="02"<?php  if (substr($this->modelo, $i_date_pos_day, 2) == "02") { echo " selected" ;} ?>>02</option>
  <option value="03"<?php  if (substr($this->modelo, $i_date_pos_day, 2) == "03") { echo " selected" ;} ?>>03</option>
  <option value="04"<?php  if (substr($this->modelo, $i_date_pos_day, 2) == "04") { echo " selected" ;} ?>>04</option>
  <option value="05"<?php  if (substr($this->modelo, $i_date_pos_day, 2) == "05") { echo " selected" ;} ?>>05</option>
  <option value="06"<?php  if (substr($this->modelo, $i_date_pos_day, 2) == "06") { echo " selected" ;} ?>>06</option>
  <option value="07"<?php  if (substr($this->modelo, $i_date_pos_day, 2) == "07") { echo " selected" ;} ?>>07</option>
  <option value="08"<?php  if (substr($this->modelo, $i_date_pos_day, 2) == "08") { echo " selected" ;} ?>>08</option>
  <option value="09"<?php  if (substr($this->modelo, $i_date_pos_day, 2) == "09") { echo " selected" ;} ?>>09</option>
  <option value="10"<?php  if (substr($this->modelo, $i_date_pos_day, 2) == "10") { echo " selected" ;} ?>>10</option>
  <option value="11"<?php  if (substr($this->modelo, $i_date_pos_day, 2) == "11") { echo " selected" ;} ?>>11</option>
  <option value="12"<?php  if (substr($this->modelo, $i_date_pos_day, 2) == "12") { echo " selected" ;} ?>>12</option>
  <option value="13"<?php  if (substr($this->modelo, $i_date_pos_day, 2) == "13") { echo " selected" ;} ?>>13</option>
  <option value="14"<?php  if (substr($this->modelo, $i_date_pos_day, 2) == "14") { echo " selected" ;} ?>>14</option>
  <option value="15"<?php  if (substr($this->modelo, $i_date_pos_day, 2) == "15") { echo " selected" ;} ?>>15</option>
  <option value="16"<?php  if (substr($this->modelo, $i_date_pos_day, 2) == "16") { echo " selected" ;} ?>>16</option>
  <option value="17"<?php  if (substr($this->modelo, $i_date_pos_day, 2) == "17") { echo " selected" ;} ?>>17</option>
  <option value="18"<?php  if (substr($this->modelo, $i_date_pos_day, 2) == "18") { echo " selected" ;} ?>>18</option>
  <option value="19"<?php  if (substr($this->modelo, $i_date_pos_day, 2) == "19") { echo " selected" ;} ?>>19</option>
  <option value="20"<?php  if (substr($this->modelo, $i_date_pos_day, 2) == "20") { echo " selected" ;} ?>>20</option>
  <option value="21"<?php  if (substr($this->modelo, $i_date_pos_day, 2) == "21") { echo " selected" ;} ?>>21</option>
  <option value="22"<?php  if (substr($this->modelo, $i_date_pos_day, 2) == "22") { echo " selected" ;} ?>>22</option>
  <option value="23"<?php  if (substr($this->modelo, $i_date_pos_day, 2) == "23") { echo " selected" ;} ?>>23</option>
  <option value="24"<?php  if (substr($this->modelo, $i_date_pos_day, 2) == "24") { echo " selected" ;} ?>>24</option>
  <option value="25"<?php  if (substr($this->modelo, $i_date_pos_day, 2) == "25") { echo " selected" ;} ?>>25</option>
  <option value="26"<?php  if (substr($this->modelo, $i_date_pos_day, 2) == "26") { echo " selected" ;} ?>>26</option>
  <option value="27"<?php  if (substr($this->modelo, $i_date_pos_day, 2) == "27") { echo " selected" ;} ?>>27</option>
  <option value="28"<?php  if (substr($this->modelo, $i_date_pos_day, 2) == "28") { echo " selected" ;} ?>>28</option>
  <option value="29"<?php  if (substr($this->modelo, $i_date_pos_day, 2) == "29") { echo " selected" ;} ?>>29</option>
  <option value="30"<?php  if (substr($this->modelo, $i_date_pos_day, 2) == "30") { echo " selected" ;} ?>>30</option>
  <option value="31"<?php  if (substr($this->modelo, $i_date_pos_day, 2) == "31") { echo " selected" ;} ?>>31</option>
</select>
<?php
        }
        if ($Part_date == "m")
        {
?>
<select class="sc-js-input scFormObjectOdd css_modelo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" name="modelo_mes" id="id_sc_field_modelo_mes">
  <option value="01"<?php  if (substr($this->modelo, $i_date_pos_month, 2) == "01") { echo " selected" ;} ?>>01</option>
  <option value="02"<?php  if (substr($this->modelo, $i_date_pos_month, 2) == "02") { echo " selected" ;} ?>>02</option>
  <option value="03"<?php  if (substr($this->modelo, $i_date_pos_month, 2) == "03") { echo " selected" ;} ?>>03</option>
  <option value="04"<?php  if (substr($this->modelo, $i_date_pos_month, 2) == "04") { echo " selected" ;} ?>>04</option>
  <option value="05"<?php  if (substr($this->modelo, $i_date_pos_month, 2) == "05") { echo " selected" ;} ?>>05</option>
  <option value="06"<?php  if (substr($this->modelo, $i_date_pos_month, 2) == "06") { echo " selected" ;} ?>>06</option>
  <option value="07"<?php  if (substr($this->modelo, $i_date_pos_month, 2) == "07") { echo " selected" ;} ?>>07</option>
  <option value="08"<?php  if (substr($this->modelo, $i_date_pos_month, 2) == "08") { echo " selected" ;} ?>>08</option>
  <option value="09"<?php  if (substr($this->modelo, $i_date_pos_month, 2) == "09") { echo " selected" ;} ?>>09</option>
  <option value="10"<?php  if (substr($this->modelo, $i_date_pos_month, 2) == "10") { echo " selected" ;} ?>>10</option>
  <option value="11"<?php  if (substr($this->modelo, $i_date_pos_month, 2) == "11") { echo " selected" ;} ?>>11</option>
  <option value="12"<?php  if (substr($this->modelo, $i_date_pos_month, 2) == "12") { echo " selected" ;} ?>>12</option>
</select>
<?php
        }
        if ($Part_date == "y")
        {
?>
<select class="sc-js-input scFormObjectOdd css_modelo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" name="modelo_ano" id="id_sc_field_modelo_ano">
<?php
  $Combo_ano_ini = 2000;
  $Combo_ano_end = date('Y') + 5;
  for ($I_ano = $Combo_ano_ini; $I_ano <= $Combo_ano_end; $I_ano++)
  {
?>
  <option value="<?php echo $I_ano; ?>"<?php  if (substr($this->modelo, $i_date_pos_year, 4) == $I_ano) { echo " selected" ;} ?>><?php echo $I_ano; ?></option>
<?php
  }
?>
</select>
<?php
        }
    }
?>
<?php
     $this->modelo = $old_modelo;
?>
<?php  } ?>
</span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_modelo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_modelo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cilindraje']))
    {
        $this->nm_new_label['cilindraje'] = "Cilindraje";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cilindraje = $this->cilindraje;
   $sStyleHidden_cilindraje = '';
   if (isset($this->nmgp_cmp_hidden['cilindraje']) && $this->nmgp_cmp_hidden['cilindraje'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cilindraje']);
       $sStyleHidden_cilindraje = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cilindraje = 'display: none;';
   $sStyleReadInp_cilindraje = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cilindraje']) && $this->nmgp_cmp_readonly['cilindraje'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cilindraje']);
       $sStyleReadLab_cilindraje = '';
       $sStyleReadInp_cilindraje = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cilindraje']) && $this->nmgp_cmp_hidden['cilindraje'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cilindraje" value="<?php echo $this->form_encode_input($cilindraje) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cilindraje_line" id="hidden_field_data_cilindraje" style="<?php echo $sStyleHidden_cilindraje; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cilindraje_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cilindraje_label" style=""><span id="id_label_cilindraje"><?php echo $this->nm_new_label['cilindraje']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['php_cmp_required']['cilindraje']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['php_cmp_required']['cilindraje'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cilindraje"]) &&  $this->nmgp_cmp_readonly["cilindraje"] == "on") { 

 ?>
<input type="hidden" name="cilindraje" value="<?php echo $this->form_encode_input($cilindraje) . "\">" . $cilindraje . ""; ?>
<?php } else { ?>
<span id="id_read_on_cilindraje" class="sc-ui-readonly-cilindraje css_cilindraje_line" style="<?php echo $sStyleReadLab_cilindraje; ?>"><?php echo $this->form_format_readonly("cilindraje", $this->form_encode_input($this->cilindraje)); ?></span><span id="id_read_off_cilindraje" class="css_read_off_cilindraje<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cilindraje; ?>">
 <input class="sc-js-input scFormObjectOdd css_cilindraje_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_cilindraje" type=text name="cilindraje" value="<?php echo $this->form_encode_input($cilindraje) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cilindraje']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cilindraje']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cilindraje']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cilindraje_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cilindraje_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['tipo_conbustible']))
   {
       $this->nm_new_label['tipo_conbustible'] = "Tipo de combustible";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tipo_conbustible = $this->tipo_conbustible;
   $sStyleHidden_tipo_conbustible = '';
   if (isset($this->nmgp_cmp_hidden['tipo_conbustible']) && $this->nmgp_cmp_hidden['tipo_conbustible'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tipo_conbustible']);
       $sStyleHidden_tipo_conbustible = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tipo_conbustible = 'display: none;';
   $sStyleReadInp_tipo_conbustible = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tipo_conbustible']) && $this->nmgp_cmp_readonly['tipo_conbustible'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tipo_conbustible']);
       $sStyleReadLab_tipo_conbustible = '';
       $sStyleReadInp_tipo_conbustible = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tipo_conbustible']) && $this->nmgp_cmp_hidden['tipo_conbustible'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="tipo_conbustible" value="<?php echo $this->form_encode_input($this->tipo_conbustible) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tipo_conbustible_line" id="hidden_field_data_tipo_conbustible" style="<?php echo $sStyleHidden_tipo_conbustible; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tipo_conbustible_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tipo_conbustible_label" style=""><span id="id_label_tipo_conbustible"><?php echo $this->nm_new_label['tipo_conbustible']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['php_cmp_required']['tipo_conbustible']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['php_cmp_required']['tipo_conbustible'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_conbustible"]) &&  $this->nmgp_cmp_readonly["tipo_conbustible"] == "on") { 

$tipo_conbustible_look = "";
 if ($this->tipo_conbustible == "1") { $tipo_conbustible_look .= "Gasolina" ;} 
 if ($this->tipo_conbustible == "2") { $tipo_conbustible_look .= "Gas" ;} 
 if ($this->tipo_conbustible == "3") { $tipo_conbustible_look .= "Diésel" ;} 
 if ($this->tipo_conbustible == "4") { $tipo_conbustible_look .= "Eléctrico" ;} 
 if ($this->tipo_conbustible == "5") { $tipo_conbustible_look .= "Híbrido (gasoilina - eléctrico)" ;} 
 if ($this->tipo_conbustible == "6") { $tipo_conbustible_look .= "Híbrido (gasolina - gas)" ;} 
 if (empty($tipo_conbustible_look)) { $tipo_conbustible_look = $this->tipo_conbustible; }
?>
<input type="hidden" name="tipo_conbustible" value="<?php echo $this->form_encode_input($tipo_conbustible) . "\">" . $tipo_conbustible_look . ""; ?>
<?php } else { ?>
<?php

$tipo_conbustible_look = "";
 if ($this->tipo_conbustible == "1") { $tipo_conbustible_look .= "Gasolina" ;} 
 if ($this->tipo_conbustible == "2") { $tipo_conbustible_look .= "Gas" ;} 
 if ($this->tipo_conbustible == "3") { $tipo_conbustible_look .= "Diésel" ;} 
 if ($this->tipo_conbustible == "4") { $tipo_conbustible_look .= "Eléctrico" ;} 
 if ($this->tipo_conbustible == "5") { $tipo_conbustible_look .= "Híbrido (gasoilina - eléctrico)" ;} 
 if ($this->tipo_conbustible == "6") { $tipo_conbustible_look .= "Híbrido (gasolina - gas)" ;} 
 if (empty($tipo_conbustible_look)) { $tipo_conbustible_look = $this->tipo_conbustible; }
?>
<span id="id_read_on_tipo_conbustible" class="css_tipo_conbustible_line"  style="<?php echo $sStyleReadLab_tipo_conbustible; ?>"><?php echo $this->form_format_readonly("tipo_conbustible", $this->form_encode_input($tipo_conbustible_look)); ?></span><span id="id_read_off_tipo_conbustible" class="css_read_off_tipo_conbustible<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_tipo_conbustible; ?>">
 <span id="idAjaxSelect_tipo_conbustible" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOdd css_tipo_conbustible_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_tipo_conbustible" name="tipo_conbustible" size="1" alt="{type: 'select', enterTab: false}">
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_tipo_conbustible'][] = '0'; ?>
 <option value="0">Elija una opción</option>
 <option  value="1" <?php  if ($this->tipo_conbustible == "1") { echo " selected" ;} ?>>Gasolina</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_tipo_conbustible'][] = '1'; ?>
 <option  value="2" <?php  if ($this->tipo_conbustible == "2") { echo " selected" ;} ?>>Gas</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_tipo_conbustible'][] = '2'; ?>
 <option  value="3" <?php  if ($this->tipo_conbustible == "3") { echo " selected" ;} ?>>Diésel</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_tipo_conbustible'][] = '3'; ?>
 <option  value="4" <?php  if ($this->tipo_conbustible == "4") { echo " selected" ;} ?>>Eléctrico</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_tipo_conbustible'][] = '4'; ?>
 <option  value="5" <?php  if ($this->tipo_conbustible == "5") { echo " selected" ;} ?>>Híbrido (gasoilina - eléctrico)</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_tipo_conbustible'][] = '5'; ?>
 <option  value="6" <?php  if ($this->tipo_conbustible == "6") { echo " selected" ;} ?>>Híbrido (gasolina - gas)</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_tipo_conbustible'][] = '6'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipo_conbustible_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_conbustible_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['color']))
   {
       $this->nm_new_label['color'] = "Color";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $color = $this->color;
   $sStyleHidden_color = '';
   if (isset($this->nmgp_cmp_hidden['color']) && $this->nmgp_cmp_hidden['color'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['color']);
       $sStyleHidden_color = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_color = 'display: none;';
   $sStyleReadInp_color = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['color']) && $this->nmgp_cmp_readonly['color'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['color']);
       $sStyleReadLab_color = '';
       $sStyleReadInp_color = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['color']) && $this->nmgp_cmp_hidden['color'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="color" value="<?php echo $this->form_encode_input($this->color) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_color_line" id="hidden_field_data_color" style="<?php echo $sStyleHidden_color; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_color_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_color_label" style=""><span id="id_label_color"><?php echo $this->nm_new_label['color']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["color"]) &&  $this->nmgp_cmp_readonly["color"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_color']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_color'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_color']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_color'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_color']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_color'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_color']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_color'] = array(); 
    }

   $old_value_licencia_transito = $this->licencia_transito;
   $old_value_fecha_exp = $this->fecha_exp;
   $old_value_modelo = $this->modelo;
   $old_value_cilindraje = $this->cilindraje;
   $old_value_kilometraje = $this->kilometraje;
   $old_value_fecha_compra = $this->fecha_compra;
   $old_value_proveedor = $this->proveedor;
   $old_value_propietario = $this->propietario;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_licencia_transito = $this->licencia_transito;
   $unformatted_value_fecha_exp = $this->fecha_exp;
   $unformatted_value_modelo = $this->modelo;
   $unformatted_value_cilindraje = $this->cilindraje;
   $unformatted_value_kilometraje = $this->kilometraje;
   $unformatted_value_fecha_compra = $this->fecha_compra;
   $unformatted_value_proveedor = $this->proveedor;
   $unformatted_value_propietario = $this->propietario;

   $nm_comando = "SELECT id, nombre  FROM colores  ORDER BY nombre";

   $this->licencia_transito = $old_value_licencia_transito;
   $this->fecha_exp = $old_value_fecha_exp;
   $this->modelo = $old_value_modelo;
   $this->cilindraje = $old_value_cilindraje;
   $this->kilometraje = $old_value_kilometraje;
   $this->fecha_compra = $old_value_fecha_compra;
   $this->proveedor = $old_value_proveedor;
   $this->propietario = $old_value_propietario;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_color'][] = $rs->fields[0];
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
   $color_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->color_1))
          {
              foreach ($this->color_1 as $tmp_color)
              {
                  if (trim($tmp_color) === trim($cadaselect[1])) { $color_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->color) === trim($cadaselect[1])) { $color_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="color" value="<?php echo $this->form_encode_input($color) . "\">" . $color_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_color();
   $x = 0 ; 
   $color_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->color_1))
          {
              foreach ($this->color_1 as $tmp_color)
              {
                  if (trim($tmp_color) === trim($cadaselect[1])) { $color_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->color) === trim($cadaselect[1])) { $color_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($color_look))
          {
              $color_look = $this->color;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_color\" class=\"css_color_line\" style=\"" .  $sStyleReadLab_color . "\">" . $this->form_format_readonly("color", $this->form_encode_input($color_look)) . "</span><span id=\"id_read_off_color\" class=\"css_read_off_color" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_color . "\">";
   echo " <span id=\"idAjaxSelect_color\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_color_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_color\" name=\"color\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_color'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;","Elija una opción") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->color) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->color)) 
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
   if (isset($this->Ini->sc_lig_md5["fl_form_colores"]) && $this->Ini->sc_lig_md5["fl_form_colores"] == "S") {
       $Parms_Lig  = "nm_evt_ret_edit*scindo_ajax_form_vehiculos_mob_lkpedt_refresh_color*scoutnmgp_url_saida*scinmodal*scoutnmgp_outra_jan*scintrue*scoutsc_redir_atualiz*scinok*scout";
       $Md5_Lig    = "@SC_par@" . $this->form_encode_input($this->Ini->sc_page) . "@SC_par@form_vehiculos_mob@SC_par@" . md5($Parms_Lig);
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lig_Md5'][md5($Parms_Lig)] = $Parms_Lig;
   } else {
       $Md5_Lig  = "nm_evt_ret_edit*scindo_ajax_form_vehiculos_mob_lkpedt_refresh_color*scoutnmgp_url_saida*scinmodal*scoutnmgp_outra_jan*scintrue*scoutsc_redir_atualiz*scinok*scout";
   }
 ?><?php echo nmButtonOutput($this->arr_buttons, "bform_lookuplink", "", "", "fldedt_color", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "thickbox", "" . $this->Ini->link_fl_form_colores_edit . "?script_case_init=" . $this->Ini->sc_page . "&nmgp_parms=" . $Md5_Lig . "&SC_lig_apl_orig=form_vehiculos_mob&KeepThis=true&TB_iframe=true&height=500&width=800&modal=true", "");?>
<?php    echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_color_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_color_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['motor']))
    {
        $this->nm_new_label['motor'] = "Motor";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $motor = $this->motor;
   $sStyleHidden_motor = '';
   if (isset($this->nmgp_cmp_hidden['motor']) && $this->nmgp_cmp_hidden['motor'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['motor']);
       $sStyleHidden_motor = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_motor = 'display: none;';
   $sStyleReadInp_motor = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['motor']) && $this->nmgp_cmp_readonly['motor'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['motor']);
       $sStyleReadLab_motor = '';
       $sStyleReadInp_motor = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['motor']) && $this->nmgp_cmp_hidden['motor'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="motor" value="<?php echo $this->form_encode_input($motor) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_motor_line" id="hidden_field_data_motor" style="<?php echo $sStyleHidden_motor; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_motor_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_motor_label" style=""><span id="id_label_motor"><?php echo $this->nm_new_label['motor']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['php_cmp_required']['motor']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['php_cmp_required']['motor'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["motor"]) &&  $this->nmgp_cmp_readonly["motor"] == "on") { 

 ?>
<input type="hidden" name="motor" value="<?php echo $this->form_encode_input($motor) . "\">" . $motor . ""; ?>
<?php } else { ?>
<span id="id_read_on_motor" class="sc-ui-readonly-motor css_motor_line" style="<?php echo $sStyleReadLab_motor; ?>"><?php echo $this->form_format_readonly("motor", $this->form_encode_input($this->motor)); ?></span><span id="id_read_off_motor" class="css_read_off_motor<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_motor; ?>">
 <input class="sc-js-input scFormObjectOdd css_motor_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_motor" type=text name="motor" value="<?php echo $this->form_encode_input($motor) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=100 alt="{datatype: 'text', maxLength: 100, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: 'upper', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_motor_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_motor_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['chasis']))
    {
        $this->nm_new_label['chasis'] = "Chasis";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $chasis = $this->chasis;
   $sStyleHidden_chasis = '';
   if (isset($this->nmgp_cmp_hidden['chasis']) && $this->nmgp_cmp_hidden['chasis'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['chasis']);
       $sStyleHidden_chasis = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_chasis = 'display: none;';
   $sStyleReadInp_chasis = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['chasis']) && $this->nmgp_cmp_readonly['chasis'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['chasis']);
       $sStyleReadLab_chasis = '';
       $sStyleReadInp_chasis = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['chasis']) && $this->nmgp_cmp_hidden['chasis'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="chasis" value="<?php echo $this->form_encode_input($chasis) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_chasis_line" id="hidden_field_data_chasis" style="<?php echo $sStyleHidden_chasis; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_chasis_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_chasis_label" style=""><span id="id_label_chasis"><?php echo $this->nm_new_label['chasis']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['php_cmp_required']['chasis']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['php_cmp_required']['chasis'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["chasis"]) &&  $this->nmgp_cmp_readonly["chasis"] == "on") { 

 ?>
<input type="hidden" name="chasis" value="<?php echo $this->form_encode_input($chasis) . "\">" . $chasis . ""; ?>
<?php } else { ?>
<span id="id_read_on_chasis" class="sc-ui-readonly-chasis css_chasis_line" style="<?php echo $sStyleReadLab_chasis; ?>"><?php echo $this->form_format_readonly("chasis", $this->form_encode_input($this->chasis)); ?></span><span id="id_read_off_chasis" class="css_read_off_chasis<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_chasis; ?>">
 <input class="sc-js-input scFormObjectOdd css_chasis_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_chasis" type=text name="chasis" value="<?php echo $this->form_encode_input($chasis) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=100 alt="{datatype: 'text', maxLength: 100, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: 'upper', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_chasis_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_chasis_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['kilometraje']))
    {
        $this->nm_new_label['kilometraje'] = "Kilometraje";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $kilometraje = $this->kilometraje;
   $sStyleHidden_kilometraje = '';
   if (isset($this->nmgp_cmp_hidden['kilometraje']) && $this->nmgp_cmp_hidden['kilometraje'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['kilometraje']);
       $sStyleHidden_kilometraje = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_kilometraje = 'display: none;';
   $sStyleReadInp_kilometraje = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['kilometraje']) && $this->nmgp_cmp_readonly['kilometraje'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['kilometraje']);
       $sStyleReadLab_kilometraje = '';
       $sStyleReadInp_kilometraje = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['kilometraje']) && $this->nmgp_cmp_hidden['kilometraje'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="kilometraje" value="<?php echo $this->form_encode_input($kilometraje) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_kilometraje_line" id="hidden_field_data_kilometraje" style="<?php echo $sStyleHidden_kilometraje; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_kilometraje_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_kilometraje_label" style=""><span id="id_label_kilometraje"><?php echo $this->nm_new_label['kilometraje']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['php_cmp_required']['kilometraje']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['php_cmp_required']['kilometraje'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["kilometraje"]) &&  $this->nmgp_cmp_readonly["kilometraje"] == "on") { 

 ?>
<input type="hidden" name="kilometraje" value="<?php echo $this->form_encode_input($kilometraje) . "\">" . $kilometraje . ""; ?>
<?php } else { ?>
<span id="id_read_on_kilometraje" class="sc-ui-readonly-kilometraje css_kilometraje_line" style="<?php echo $sStyleReadLab_kilometraje; ?>"><?php echo $this->form_format_readonly("kilometraje", $this->form_encode_input($this->kilometraje)); ?></span><span id="id_read_off_kilometraje" class="css_read_off_kilometraje<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_kilometraje; ?>">
 <input class="sc-js-input scFormObjectOdd css_kilometraje_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_kilometraje" type=text name="kilometraje" value="<?php echo $this->form_encode_input($kilometraje) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['kilometraje']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['kilometraje']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['kilometraje']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_kilometraje_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_kilometraje_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_kilometraje_dumb = ('' == $sStyleHidden_kilometraje) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_kilometraje_dumb" style="<?php echo $sStyleHidden_kilometraje_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont" style="color: #FFFFFF"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf1\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;color: #FFFFFF; \" class=\"scFormBlockAlign\">"; } ?>DATOS DE COMPRA<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['fecha_compra']))
    {
        $this->nm_new_label['fecha_compra'] = "Fecha Compra";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fecha_compra = $this->fecha_compra;
   $sStyleHidden_fecha_compra = '';
   if (isset($this->nmgp_cmp_hidden['fecha_compra']) && $this->nmgp_cmp_hidden['fecha_compra'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fecha_compra']);
       $sStyleHidden_fecha_compra = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fecha_compra = 'display: none;';
   $sStyleReadInp_fecha_compra = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fecha_compra']) && $this->nmgp_cmp_readonly['fecha_compra'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fecha_compra']);
       $sStyleReadLab_fecha_compra = '';
       $sStyleReadInp_fecha_compra = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fecha_compra']) && $this->nmgp_cmp_hidden['fecha_compra'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fecha_compra" value="<?php echo $this->form_encode_input($fecha_compra) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fecha_compra_line" id="hidden_field_data_fecha_compra" style="<?php echo $sStyleHidden_fecha_compra; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fecha_compra_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fecha_compra_label" style=""><span id="id_label_fecha_compra"><?php echo $this->nm_new_label['fecha_compra']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fecha_compra"]) &&  $this->nmgp_cmp_readonly["fecha_compra"] == "on") { 

 ?>
<input type="hidden" name="fecha_compra" value="<?php echo $this->form_encode_input($fecha_compra) . "\">" . $fecha_compra . ""; ?>
<?php } else { ?>
<span id="id_read_on_fecha_compra" class="sc-ui-readonly-fecha_compra css_fecha_compra_line" style="<?php echo $sStyleReadLab_fecha_compra; ?>"><?php echo $this->form_format_readonly("fecha_compra", $this->form_encode_input($fecha_compra)); ?></span><span id="id_read_off_fecha_compra" class="css_read_off_fecha_compra<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fecha_compra; ?>"><?php
$tmp_form_data = $this->field_config['fecha_compra']['date_format'];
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

 <input class="sc-js-input scFormObjectOdd css_fecha_compra_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_fecha_compra" type=text name="fecha_compra" value="<?php echo $this->form_encode_input($fecha_compra) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fecha_compra']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fecha_compra']['date_format']; ?>', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fecha_compra_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_compra_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['proveedor']))
    {
        $this->nm_new_label['proveedor'] = "Proveedor - Vehiculo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $proveedor = $this->proveedor;
   $sStyleHidden_proveedor = '';
   if (isset($this->nmgp_cmp_hidden['proveedor']) && $this->nmgp_cmp_hidden['proveedor'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['proveedor']);
       $sStyleHidden_proveedor = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_proveedor = 'display: none;';
   $sStyleReadInp_proveedor = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['proveedor']) && $this->nmgp_cmp_readonly['proveedor'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['proveedor']);
       $sStyleReadLab_proveedor = '';
       $sStyleReadInp_proveedor = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['proveedor']) && $this->nmgp_cmp_hidden['proveedor'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="proveedor" value="<?php echo $this->form_encode_input($proveedor) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_proveedor_line" id="hidden_field_data_proveedor" style="<?php echo $sStyleHidden_proveedor; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_proveedor_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_proveedor_label" style=""><span id="id_label_proveedor"><?php echo $this->nm_new_label['proveedor']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["proveedor"]) &&  $this->nmgp_cmp_readonly["proveedor"] == "on") { 

 ?>
<input type="hidden" name="proveedor" value="<?php echo $this->form_encode_input($proveedor) . "\">" . $proveedor . ""; ?>
<?php } else { ?>

<?php
$aRecData['proveedor'] = $this->proveedor;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_proveedor']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_proveedor'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_proveedor']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_proveedor'] = array(); 
    }

   $old_value_licencia_transito = $this->licencia_transito;
   $old_value_fecha_exp = $this->fecha_exp;
   $old_value_modelo = $this->modelo;
   $old_value_cilindraje = $this->cilindraje;
   $old_value_kilometraje = $this->kilometraje;
   $old_value_fecha_compra = $this->fecha_compra;
   $old_value_proveedor = $this->proveedor;
   $old_value_propietario = $this->propietario;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("proveedor");

   $unformatted_value_licencia_transito = $this->licencia_transito;
   $unformatted_value_fecha_exp = $this->fecha_exp;
   $unformatted_value_modelo = $this->modelo;
   $unformatted_value_cilindraje = $this->cilindraje;
   $unformatted_value_kilometraje = $this->kilometraje;
   $unformatted_value_fecha_compra = $this->fecha_compra;
   $unformatted_value_proveedor = $this->proveedor;
   $unformatted_value_propietario = $this->propietario;

   $nm_comando = "SELECT idproveedores, razon_social FROM proveedores WHERE idproveedores = " . substr($this->Db->qstr($this->proveedor), 1, -1) . " ORDER BY razon_social";

   $this->licencia_transito = $old_value_licencia_transito;
   $this->fecha_exp = $old_value_fecha_exp;
   $this->modelo = $old_value_modelo;
   $this->cilindraje = $old_value_cilindraje;
   $this->kilometraje = $old_value_kilometraje;
   $this->fecha_compra = $old_value_fecha_compra;
   $this->proveedor = $old_value_proveedor;
   $this->propietario = $old_value_propietario;

   if ('' != $this->proveedor)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_proveedor'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_proveedor])) ? $aLookup[0][$unformatted_value_proveedor] : $this->proveedor;
$proveedor_look = (isset($aLookup[0][$unformatted_value_proveedor])) ? $aLookup[0][$unformatted_value_proveedor] : $this->proveedor;
?>
<span id="id_read_on_proveedor" class="sc-ui-readonly-proveedor css_proveedor_line" style="<?php echo $sStyleReadLab_proveedor; ?>"><?php echo $this->form_format_readonly("proveedor", str_replace("<", "&lt;", $proveedor_look)); ?></span><span id="id_read_off_proveedor" class="css_read_off_proveedor<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_proveedor; ?>">
 <input class="sc-js-input scFormObjectOdd css_proveedor_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_proveedor" type=text name="proveedor" value="<?php echo $this->form_encode_input($proveedor) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['proveedor']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['proveedor']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['proveedor']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['proveedor'] = $this->proveedor;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_proveedor']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_proveedor'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_proveedor']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_proveedor'] = array(); 
    }

   $old_value_licencia_transito = $this->licencia_transito;
   $old_value_fecha_exp = $this->fecha_exp;
   $old_value_modelo = $this->modelo;
   $old_value_cilindraje = $this->cilindraje;
   $old_value_kilometraje = $this->kilometraje;
   $old_value_fecha_compra = $this->fecha_compra;
   $old_value_proveedor = $this->proveedor;
   $old_value_propietario = $this->propietario;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("proveedor");

   $unformatted_value_licencia_transito = $this->licencia_transito;
   $unformatted_value_fecha_exp = $this->fecha_exp;
   $unformatted_value_modelo = $this->modelo;
   $unformatted_value_cilindraje = $this->cilindraje;
   $unformatted_value_kilometraje = $this->kilometraje;
   $unformatted_value_fecha_compra = $this->fecha_compra;
   $unformatted_value_proveedor = $this->proveedor;
   $unformatted_value_propietario = $this->propietario;

   $nm_comando = "SELECT idproveedores, razon_social FROM proveedores WHERE idproveedores = " . substr($this->Db->qstr($this->proveedor), 1, -1) . " ORDER BY razon_social";

   $this->licencia_transito = $old_value_licencia_transito;
   $this->fecha_exp = $old_value_fecha_exp;
   $this->modelo = $old_value_modelo;
   $this->cilindraje = $old_value_cilindraje;
   $this->kilometraje = $old_value_kilometraje;
   $this->fecha_compra = $old_value_fecha_compra;
   $this->proveedor = $old_value_proveedor;
   $this->propietario = $old_value_propietario;

   if ('' != $this->proveedor)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_proveedor'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_proveedor])) ? $aLookup[0][$unformatted_value_proveedor] : '';
$proveedor_look = (isset($aLookup[0][$unformatted_value_proveedor])) ? $aLookup[0][$unformatted_value_proveedor] : '';
?>
<input type="text" id="id_ac_proveedor" name="proveedor_autocomp" class="scFormObjectOdd sc-ui-autocomp-proveedor css_proveedor_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="30" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['proveedor']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['proveedor']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['proveedor']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_proveedor_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_proveedor_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['tipo_equipo']))
   {
       $this->nm_new_label['tipo_equipo'] = "Tipo Equipo";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tipo_equipo = $this->tipo_equipo;
   $sStyleHidden_tipo_equipo = '';
   if (isset($this->nmgp_cmp_hidden['tipo_equipo']) && $this->nmgp_cmp_hidden['tipo_equipo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tipo_equipo']);
       $sStyleHidden_tipo_equipo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tipo_equipo = 'display: none;';
   $sStyleReadInp_tipo_equipo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tipo_equipo']) && $this->nmgp_cmp_readonly['tipo_equipo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tipo_equipo']);
       $sStyleReadLab_tipo_equipo = '';
       $sStyleReadInp_tipo_equipo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tipo_equipo']) && $this->nmgp_cmp_hidden['tipo_equipo'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="tipo_equipo" value="<?php echo $this->form_encode_input($this->tipo_equipo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tipo_equipo_line" id="hidden_field_data_tipo_equipo" style="<?php echo $sStyleHidden_tipo_equipo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tipo_equipo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tipo_equipo_label" style=""><span id="id_label_tipo_equipo"><?php echo $this->nm_new_label['tipo_equipo']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['php_cmp_required']['tipo_equipo']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['php_cmp_required']['tipo_equipo'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_equipo"]) &&  $this->nmgp_cmp_readonly["tipo_equipo"] == "on") { 

$tipo_equipo_look = "";
 if ($this->tipo_equipo == "1") { $tipo_equipo_look .= "PROPIO" ;} 
 if ($this->tipo_equipo == "2") { $tipo_equipo_look .= "ADMINISTRADO" ;} 
 if (empty($tipo_equipo_look)) { $tipo_equipo_look = $this->tipo_equipo; }
?>
<input type="hidden" name="tipo_equipo" value="<?php echo $this->form_encode_input($tipo_equipo) . "\">" . $tipo_equipo_look . ""; ?>
<?php } else { ?>
<?php

$tipo_equipo_look = "";
 if ($this->tipo_equipo == "1") { $tipo_equipo_look .= "PROPIO" ;} 
 if ($this->tipo_equipo == "2") { $tipo_equipo_look .= "ADMINISTRADO" ;} 
 if (empty($tipo_equipo_look)) { $tipo_equipo_look = $this->tipo_equipo; }
?>
<span id="id_read_on_tipo_equipo" class="css_tipo_equipo_line"  style="<?php echo $sStyleReadLab_tipo_equipo; ?>"><?php echo $this->form_format_readonly("tipo_equipo", $this->form_encode_input($tipo_equipo_look)); ?></span><span id="id_read_off_tipo_equipo" class="css_read_off_tipo_equipo<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_tipo_equipo; ?>">
 <span id="idAjaxSelect_tipo_equipo" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOdd css_tipo_equipo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_tipo_equipo" name="tipo_equipo" size="1" alt="{type: 'select', enterTab: false}">
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_tipo_equipo'][] = '0'; ?>
 <option value="0">Elija una opción</option>
 <option  value="1" <?php  if ($this->tipo_equipo == "1") { echo " selected" ;} ?>>PROPIO</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_tipo_equipo'][] = '1'; ?>
 <option  value="2" <?php  if ($this->tipo_equipo == "2") { echo " selected" ;} ?>>ADMINISTRADO</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_tipo_equipo'][] = '2'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipo_equipo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_equipo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['propietario']))
    {
        $this->nm_new_label['propietario'] = "Propietario";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $propietario = $this->propietario;
   $sStyleHidden_propietario = '';
   if (isset($this->nmgp_cmp_hidden['propietario']) && $this->nmgp_cmp_hidden['propietario'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['propietario']);
       $sStyleHidden_propietario = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_propietario = 'display: none;';
   $sStyleReadInp_propietario = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['propietario']) && $this->nmgp_cmp_readonly['propietario'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['propietario']);
       $sStyleReadLab_propietario = '';
       $sStyleReadInp_propietario = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['propietario']) && $this->nmgp_cmp_hidden['propietario'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="propietario" value="<?php echo $this->form_encode_input($propietario) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_propietario_line" id="hidden_field_data_propietario" style="<?php echo $sStyleHidden_propietario; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_propietario_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_propietario_label" style=""><span id="id_label_propietario"><?php echo $this->nm_new_label['propietario']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["propietario"]) &&  $this->nmgp_cmp_readonly["propietario"] == "on") { 

 ?>
<input type="hidden" name="propietario" value="<?php echo $this->form_encode_input($propietario) . "\">" . $propietario . ""; ?>
<?php } else { ?>

<?php
$aRecData['propietario'] = $this->propietario;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_propietario']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_propietario'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_propietario']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_propietario'] = array(); 
    }

   $old_value_licencia_transito = $this->licencia_transito;
   $old_value_fecha_exp = $this->fecha_exp;
   $old_value_modelo = $this->modelo;
   $old_value_cilindraje = $this->cilindraje;
   $old_value_kilometraje = $this->kilometraje;
   $old_value_fecha_compra = $this->fecha_compra;
   $old_value_proveedor = $this->proveedor;
   $old_value_propietario = $this->propietario;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("propietario");

   $unformatted_value_licencia_transito = $this->licencia_transito;
   $unformatted_value_fecha_exp = $this->fecha_exp;
   $unformatted_value_modelo = $this->modelo;
   $unformatted_value_cilindraje = $this->cilindraje;
   $unformatted_value_kilometraje = $this->kilometraje;
   $unformatted_value_fecha_compra = $this->fecha_compra;
   $unformatted_value_proveedor = $this->proveedor;
   $unformatted_value_propietario = $this->propietario;

   $nm_comando = "SELECT id_cliente, TRIM(razon_social) FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->propietario), 1, -1) . " ORDER BY razon_social";

   $this->licencia_transito = $old_value_licencia_transito;
   $this->fecha_exp = $old_value_fecha_exp;
   $this->modelo = $old_value_modelo;
   $this->cilindraje = $old_value_cilindraje;
   $this->kilometraje = $old_value_kilometraje;
   $this->fecha_compra = $old_value_fecha_compra;
   $this->proveedor = $old_value_proveedor;
   $this->propietario = $old_value_propietario;

   if ('' != $this->propietario)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_propietario'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_propietario])) ? $aLookup[0][$unformatted_value_propietario] : $this->propietario;
$propietario_look = (isset($aLookup[0][$unformatted_value_propietario])) ? $aLookup[0][$unformatted_value_propietario] : $this->propietario;
?>
<span id="id_read_on_propietario" class="sc-ui-readonly-propietario css_propietario_line" style="<?php echo $sStyleReadLab_propietario; ?>"><?php echo $this->form_format_readonly("propietario", str_replace("<", "&lt;", $propietario_look)); ?></span><span id="id_read_off_propietario" class="css_read_off_propietario<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_propietario; ?>">
 <input class="sc-js-input scFormObjectOdd css_propietario_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_propietario" type=text name="propietario" value="<?php echo $this->form_encode_input($propietario) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['propietario']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['propietario']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['propietario']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['propietario'] = $this->propietario;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_propietario']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_propietario'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_propietario']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_propietario'] = array(); 
    }

   $old_value_licencia_transito = $this->licencia_transito;
   $old_value_fecha_exp = $this->fecha_exp;
   $old_value_modelo = $this->modelo;
   $old_value_cilindraje = $this->cilindraje;
   $old_value_kilometraje = $this->kilometraje;
   $old_value_fecha_compra = $this->fecha_compra;
   $old_value_proveedor = $this->proveedor;
   $old_value_propietario = $this->propietario;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("propietario");

   $unformatted_value_licencia_transito = $this->licencia_transito;
   $unformatted_value_fecha_exp = $this->fecha_exp;
   $unformatted_value_modelo = $this->modelo;
   $unformatted_value_cilindraje = $this->cilindraje;
   $unformatted_value_kilometraje = $this->kilometraje;
   $unformatted_value_fecha_compra = $this->fecha_compra;
   $unformatted_value_proveedor = $this->proveedor;
   $unformatted_value_propietario = $this->propietario;

   $nm_comando = "SELECT id_cliente, TRIM(razon_social) FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->propietario), 1, -1) . " ORDER BY razon_social";

   $this->licencia_transito = $old_value_licencia_transito;
   $this->fecha_exp = $old_value_fecha_exp;
   $this->modelo = $old_value_modelo;
   $this->cilindraje = $old_value_cilindraje;
   $this->kilometraje = $old_value_kilometraje;
   $this->fecha_compra = $old_value_fecha_compra;
   $this->proveedor = $old_value_proveedor;
   $this->propietario = $old_value_propietario;

   if ('' != $this->propietario)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_vehiculos_mob']['Lookup_propietario'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_propietario])) ? $aLookup[0][$unformatted_value_propietario] : '';
$propietario_look = (isset($aLookup[0][$unformatted_value_propietario])) ? $aLookup[0][$unformatted_value_propietario] : '';
?>
<input type="text" id="id_ac_propietario" name="propietario_autocomp" class="scFormObjectOdd sc-ui-autocomp-propietario css_propietario_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="30" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['propietario']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['propietario']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['propietario']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_propietario_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_propietario_text"></span></td></tr></table></td></tr></table> </TD>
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

    <TD class="scFormDataOdd css_observ_line" id="hidden_field_data_observ" style="<?php echo $sStyleHidden_observ; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_observ_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_observ_label" style=""><span id="id_label_observ"><?php echo $this->nm_new_label['observ']; ?></span></span><br>
<?php
$observ_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($observ));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["observ"]) &&  $this->nmgp_cmp_readonly["observ"] == "on") { 

 ?>
<input type="hidden" name="observ" value="<?php echo $this->form_encode_input($observ) . "\">" . $observ_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_observ" class="sc-ui-readonly-observ css_observ_line" style="<?php echo $sStyleReadLab_observ; ?>"><?php echo $this->form_format_readonly("observ", $this->form_encode_input($observ_val)); ?></span><span id="id_read_off_observ" class="css_read_off_observ<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_observ; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_observ_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="observ" id="id_sc_field_observ" rows="4" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $observ; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_observ_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_observ_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
