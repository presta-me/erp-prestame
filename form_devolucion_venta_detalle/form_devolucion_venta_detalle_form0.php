<?php
class form_devolucion_venta_detalle_form extends form_devolucion_venta_detalle_apl
{
function Form_Init()
{
   global $sc_seq_vert, $nm_apl_dependente, $opcao_botoes, $nm_url_saida; 
?>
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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmi_titl'] . " - cotiza_detalle"); } else { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmu_titl'] . " - cotiza_detalle"); } ?></TITLE>
 <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
 <META http-equiv="Expires" content="Fri, Jan 01 1900 00:00:00 GMT" />
 <META http-equiv="Last-Modified" content="<?php echo gmdate('D, d M Y H:i:s') ?> GMT" />
 <META http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate" />
 <META http-equiv="Cache-Control" content="post-check=0, pre-check=0" />
 <META http-equiv="Pragma" content="no-cache" />
 <link rel="shortcut icon" href="../_lib/img/scriptcase__NM__ico__NM__favicon.ico">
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
<?php
if ($this->Embutida_form && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['sc_modal'] && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['sc_redir_atualiz']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['sc_redir_atualiz'] == 'ok')
{
?>
  var sc_closeChange = true;
<?php
}
else
{
?>
  var sc_closeChange = false;
<?php
}
?>
 </SCRIPT>
        <SCRIPT type="text/javascript" src="../_lib/lib/js/jquery-3.6.0.min.js"></SCRIPT>
<input type="hidden" id="sc-mobile-lock" value='true' />
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/jquery/js/jquery-ui.js"></SCRIPT>
 <link rel="stylesheet" href="<?php echo $this->Ini->path_prod ?>/third/jquery/css/smoothness/jquery-ui.css" type="text/css" media="screen" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_sweetalert.css" />
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/sweetalert/sweetalert2.all.min.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/sweetalert/polyfill.min.js"></SCRIPT>
 <script type="text/javascript" src="<?php echo $this->Ini->url_lib_js ?>frameControl.js"></script>
 <link rel="stylesheet" href="<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/calculator/jquery.calculator.css" type="text/css" media="screen" />
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/jquery_plugin/calculator/jquery.plugin.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/jquery_plugin/calculator/jquery.calculator.js"></SCRIPT>
<?php
switch ($_SESSION['scriptcase']['str_lang']) {
        case 'ca':
        case 'da':
        case 'de':
        case 'es':
        case 'fr':
        case 'hr':
        case 'it':
        case 'nl':
        case 'no':
        case 'pl':
        case 'ru':
//        case 'sr':
        case 'sl':
        case 'uk':
                $tmpCalcLocale = $_SESSION['scriptcase']['str_lang'];
                break;
        case 'pt_br':
                $tmpCalcLocale = 'pt-BR';
                break;
        case 'tr':
                $tmpCalcLocale = 'ar';
                break;
        case 'zh_cn':
                $tmpCalcLocale = 'zh-CN';
                break;
//        case 'zh_hk':
//                $tmpCalcLocale = 'zh-TW';
//                break;
        default:
                $tmpCalcLocale = '';
                break;
}
if ('' != $tmpCalcLocale) {
        echo " <SCRIPT type=\"text/javascript\" src=\"{$this->Ini->path_prod}/third/jquery_plugin/calculator/jquery.calculator-$tmpCalcLocale.js\"></SCRIPT>\r\n";
}
?>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.iframe-transport.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.fileupload.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/jquery_plugin/malsup-blockui/jquery.blockUI.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/jquery_plugin/thickbox/thickbox-compressed.js"></SCRIPT>
 <style type="text/css">
   .scFormLabelOddMult a img[src$='<?php echo $this->Ini->Label_sort_desc ?>'], 
   .scFormLabelOddMult a img[src$='<?php echo $this->Ini->Label_sort_asc ?>']{opacity:1!important;} 
   .scFormLabelOddMult a img{opacity:0;transition:all .2s;} 
   .scFormLabelOddMult:HOVER a img{opacity:1;transition:all .2s;} 
 </style>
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
$miniCalculatorFA = $this->jqueryFAFile('calculator');
if ('' != $miniCalculatorFA) {
?>
<style type="text/css">
.css_read_off_dscto_apli_ button {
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['embutida_pdf']))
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
<?php
   include_once("../_lib/css/" . $this->Ini->str_schema_all . "_tab.php");
 }
?>
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>form_devolucion_venta_detalle/form_devolucion_venta_detalle_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("form_devolucion_venta_detalle_sajax_js.php");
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
    nm_sumario = "[<?php echo $this->Ini->Nm_lang['lang_othr_smry_info']?>]";
    nm_sumario = nm_sumario.replace("?start?", reg_ini);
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

include_once('form_devolucion_venta_detalle_jquery.php');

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


  scJQGeneralAdd();

<?php
if ('' == $this->scFormFocusErrorName)
{
?>
  scFocusField('refe_1');

<?php
}
?>
  $('#SC_fast_search_t').keyup(function(e) {
   scQuickSearchKeyUp('t', e);
  });

  $(document).bind('drop dragover', function (e) {
      e.preventDefault();
  });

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
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['recarga'];
}
if ('novo' == $opcao_botoes && $this->Embutida_form)
{
    $opcao_botoes = 'inicio';
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
    $remove_border = '';
    $vertical_center = '';
?>
<body class="scFormPage" style="<?php echo $remove_margin . $str_iframe_body . $vertical_center; ?>">
<?php

if (!isset($this->NM_ajax_info['param']['buffer_output']) || !$this->NM_ajax_info['param']['buffer_output'])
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
 include_once("form_devolucion_venta_detalle_js0.php");
?>
<script type="text/javascript"> 
nmdg_enter_tab = true;
  sc_quant_excl = <?php if (!isset($sc_check_excl)) {$sc_check_excl = array();} echo count($sc_check_excl); ?>; 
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
               action="./" 
               onsubmit="return false;" 
               target="_self">
<input type="hidden" name="nmgp_url_saida" value="">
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
<?php
$_SESSION['scriptcase']['error_span_title']['form_devolucion_venta_detalle'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['form_devolucion_venta_detalle'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['run_iframe'] != "R")
{
    $NM_btn = false;
      if ($this->nmgp_botoes['qsearch'] == "on" && $opcao_botoes != "novo")
      {
          $OPC_cmp = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['fast_search'][0] : "";
          $OPC_arg = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['fast_search'][1] : "";
          $OPC_dat = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['fast_search'][2] : "";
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
    if (($opcao_botoes == "novo") && (!$this->Embutida_call || $this->sc_evento == "novo" || $this->sc_evento == "insert" || $this->sc_evento == "incluir")) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on" && $this->nmgp_botoes['cancel'] == "on") && ($this->nm_flag_saida_novo != "S" || $this->nmgp_botoes['exit'] != "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bcancelar", "scBtnFn_sys_format_cnl()", "scBtnFn_sys_format_cnl()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Escape)", "sc-unique-btn-1", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!isset($this->Grid_editavel) || !$this->Grid_editavel) && (!$this->Embutida_form) && (!$this->Embutida_call || $this->Embutida_multi)) {
        $sCondStyle = ($this->nmgp_botoes['update'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "balterar", "scBtnFn_sys_format_alt()", "scBtnFn_sys_format_alt()", "sc_b_upd_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + S)", "sc-unique-btn-2", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($this->Embutida_form) {
        $sCondStyle = ($this->nmgp_botoes['new'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bnovo", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_new_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Enter)", "sc-unique-btn-3", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!isset($this->Grid_editavel) || !$this->Grid_editavel) && (!$this->Embutida_form) && (!$this->Embutida_call || $this->Embutida_multi)) {
        $sCondStyle = ($this->nmgp_botoes['new'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bnovo", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_new_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Enter)", "sc-unique-btn-4", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!isset($this->Grid_editavel) || !$this->Grid_editavel) && (!$this->Embutida_form) && (!$this->Embutida_call || $this->Embutida_multi)) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bincluir", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_ins_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Enter)", "sc-unique-btn-5", "", "");?>
 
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
    if (($opcao_botoes == "novo") && (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && ($nm_apl_dependente != 1 || $this->nm_Start_new) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['run_iframe'] != "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = (($this->nm_flag_saida_novo == "S" || ($this->nm_Start_new && !$this->aba_iframe)) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-6", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['run_iframe'] == "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = ($this->nm_flag_saida_novo == "S" && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-7", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-8", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-9", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-10", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['run_iframe'] != "R")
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
  if ($this->nmgp_form_empty)
  {
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['empty_filter'] = true;
       }
       echo "<tr><td>";
  }
?>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_0"><!-- bloco_c -->
     <div id="SC_tab_mult_reg">
<?php
}

function Form_Table($Table_refresh = false)
{
   global $sc_seq_vert, $nm_apl_dependente, $opcao_botoes, $nm_url_saida; 
   if ($Table_refresh) 
   { 
       ob_start();
   }
?>
<?php
   if (!isset($this->nmgp_cmp_hidden['id_devolucion_']))
   {
       $this->nmgp_cmp_hidden['id_devolucion_'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['articulo_']))
   {
       $this->nmgp_cmp_hidden['articulo_'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['id_art_det_factura_']))
   {
       $this->nmgp_cmp_hidden['id_art_det_factura_'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['dsctosiniva_']))
   {
       $this->nmgp_cmp_hidden['dsctosiniva_'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['dscto_por_unidad_']))
   {
       $this->nmgp_cmp_hidden['dscto_por_unidad_'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['grupo_art_']))
   {
       $this->nmgp_cmp_hidden['grupo_art_'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['impo_valor_']))
   {
       $this->nmgp_cmp_hidden['impo_valor_'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['impo_valor2_']))
   {
       $this->nmgp_cmp_hidden['impo_valor2_'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['basepor_']))
   {
       $this->nmgp_cmp_hidden['basepor_'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['utiva_']))
   {
       $this->nmgp_cmp_hidden['utiva_'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['gratis_']))
   {
       $this->nmgp_cmp_hidden['gratis_'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['ivaobs_']))
   {
       $this->nmgp_cmp_hidden['ivaobs_'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['incobs_']))
   {
       $this->nmgp_cmp_hidden['incobs_'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['otrobs_']))
   {
       $this->nmgp_cmp_hidden['otrobs_'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['pre_real_']))
   {
       $this->nmgp_cmp_hidden['pre_real_'] = 'off';
   }
?>
<TABLE align="center" id="hidden_bloco_0" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php
$labelRowCount = 0;
?>
   <tr class="sc-ui-header-row" id="sc-id-fixed-headers-row-<?php echo $labelRowCount++ ?>">
<?php
$orderColName = '';
$orderColOrient = '';
?>
    <script type="text/javascript">
     var orderImgAsc = "<?php echo $this->Ini->path_img_global . "/" . $this->Ini->Label_sort_asc ?>";
     var orderImgDesc = "<?php echo $this->Ini->path_img_global . "/" . $this->Ini->Label_sort_desc ?>";
     var orderImgNone = "<?php echo $this->Ini->path_img_global . "/" . $this->Ini->Label_sort ?>";
     var orderColName = "";
     function scSetOrderColumn(clickedColumn) {
      $(".sc-ui-img-order-column").attr("src", orderImgNone);
      if (clickedColumn != orderColName) {
       orderColName = clickedColumn;
       orderColOrient = orderImgAsc;
      }
      else if ("" != orderColName) {
       orderColOrient = orderColOrient == orderImgAsc ? orderImgDesc : orderImgAsc;
      }
      else {
       orderColName = "";
       orderColOrient = "";
      }
      $("#sc-id-img-order-" + orderColName).attr("src", orderColOrient);
     }
    </script>
<?php
     $Col_span = "";


       if (!$this->Embutida_form && $this->nmgp_opcao != "novo" && $this->nmgp_botoes['delete'] == "on") { $Col_span = " colspan=2"; }
    if (!$this->Embutida_form && $this->nmgp_opcao == "novo") { $Col_span = " colspan=2"; }
 ?>

    <TD class="scFormLabelOddMult" <?php echo $Col_span ?>> &nbsp; </TD>
   
   <?php if ($this->Embutida_form && $this->nmgp_botoes['insert'] == "on") {?>
    <TD class="scFormLabelOddMult"  width="10">  </TD>
   <?php }?>
   <?php if ($this->Embutida_form && $this->nmgp_botoes['insert'] != "on") {?>
    <TD class="scFormLabelOddMult"  width="10"> &nbsp; </TD>
   <?php }?>
   <?php if (isset($this->nmgp_cmp_hidden['refe_']) && $this->nmgp_cmp_hidden['refe_'] == 'off') { $sStyleHidden_refe_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['refe_']) || $this->nmgp_cmp_hidden['refe_'] == 'on') {
      if (!isset($this->nm_new_label['refe_'])) {
          $this->nm_new_label['refe_'] = "Ref."; } ?>

    <TD class="scFormLabelOddMult css_refe__label" id="hidden_field_label_refe_" style="white-space:nowrap;<?php echo $sStyleHidden_refe_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['refe_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['ordem_cmp'] == "refe")
      {
          $orderColName = "refe";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['ordem_ord'] == " desc")
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_desc;
          }
          else
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_asc;
          }
      }
      if (empty($this->Ini->Label_sort_pos))
      {
          $this->Ini->Label_sort_pos = "right_field";
      }
      $prep_link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-refe\" />";
      $link_a = "<a href=\"javascript:nm_move('ordem', 'refe')\" class=\"scFormLabelLink scFormLabelLinkOddMult\"";
      $Css_compl_sort = " style=\"display: flex; flex-direction: row; flex-wrap: nowrap; align-items: center;justify-content:inherit;\"";
      if (empty($nome_img))
      {
          $link_img = nl2br($SC_Label);
          $Css_compl_sort = "";
      }
      elseif ($this->Ini->Label_sort_pos == "right_field")
      {
          $link_img = "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_field")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      elseif ($this->Ini->Label_sort_pos == "right_cell")
      {
          $link_img = "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_cell")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      echo $link_a . $Css_compl_sort . ">" . $link_img . "</a>";
?>
 </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['nombre_']) && $this->nmgp_cmp_hidden['nombre_'] == 'off') { $sStyleHidden_nombre_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['nombre_']) || $this->nmgp_cmp_hidden['nombre_'] == 'on') {
      if (!isset($this->nm_new_label['nombre_'])) {
          $this->nm_new_label['nombre_'] = "Nombre"; } ?>

    <TD class="scFormLabelOddMult css_nombre__label" id="hidden_field_label_nombre_" style="white-space:nowrap;<?php echo $sStyleHidden_nombre_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['nombre_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['ordem_cmp'] == "nombre")
      {
          $orderColName = "nombre";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['ordem_ord'] == " desc")
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_desc;
          }
          else
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_asc;
          }
      }
      if (empty($this->Ini->Label_sort_pos))
      {
          $this->Ini->Label_sort_pos = "right_field";
      }
      $prep_link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-nombre\" />";
      $link_a = "<a href=\"javascript:nm_move('ordem', 'nombre')\" class=\"scFormLabelLink scFormLabelLinkOddMult\"";
      $Css_compl_sort = " style=\"display: flex; flex-direction: row; flex-wrap: nowrap; align-items: center;justify-content:inherit;\"";
      if (empty($nome_img))
      {
          $link_img = nl2br($SC_Label);
          $Css_compl_sort = "";
      }
      elseif ($this->Ini->Label_sort_pos == "right_field")
      {
          $link_img = "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_field")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      elseif ($this->Ini->Label_sort_pos == "right_cell")
      {
          $link_img = "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_cell")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      echo $link_a . $Css_compl_sort . ">" . $link_img . "</a>";
?>
 </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['precio_venta_']) && $this->nmgp_cmp_hidden['precio_venta_'] == 'off') { $sStyleHidden_precio_venta_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['precio_venta_']) || $this->nmgp_cmp_hidden['precio_venta_'] == 'on') {
      if (!isset($this->nm_new_label['precio_venta_'])) {
          $this->nm_new_label['precio_venta_'] = "pvp"; } ?>

    <TD class="scFormLabelOddMult css_precio_venta__label" id="hidden_field_label_precio_venta_" style="white-space:nowrap;<?php echo $sStyleHidden_precio_venta_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['precio_venta_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['ordem_cmp'] == "precio_venta")
      {
          $orderColName = "precio_venta";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['ordem_ord'] == " desc")
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_desc;
          }
          else
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_asc;
          }
      }
      if (empty($this->Ini->Label_sort_pos))
      {
          $this->Ini->Label_sort_pos = "right_field";
      }
      $prep_link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-precio_venta\" />";
      $link_a = "<a href=\"javascript:nm_move('ordem', 'precio_venta')\" class=\"scFormLabelLink scFormLabelLinkOddMult\"";
      $Css_compl_sort = " style=\"display: flex; flex-direction: row; flex-wrap: nowrap; align-items: center;justify-content:inherit;\"";
      if (empty($nome_img))
      {
          $link_img = nl2br($SC_Label);
          $Css_compl_sort = "";
      }
      elseif ($this->Ini->Label_sort_pos == "right_field")
      {
          $link_img = "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_field")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      elseif ($this->Ini->Label_sort_pos == "right_cell")
      {
          $link_img = "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_cell")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      echo $link_a . $Css_compl_sort . ">" . $link_img . "</a>";
?>
 </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['cant_']) && $this->nmgp_cmp_hidden['cant_'] == 'off') { $sStyleHidden_cant_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['cant_']) || $this->nmgp_cmp_hidden['cant_'] == 'on') {
      if (!isset($this->nm_new_label['cant_'])) {
          $this->nm_new_label['cant_'] = "Cant"; } ?>

    <TD class="scFormLabelOddMult css_cant__label" id="hidden_field_label_cant_" style="white-space:nowrap;<?php echo $sStyleHidden_cant_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['cant_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['ordem_cmp'] == "cant")
      {
          $orderColName = "cant";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['ordem_ord'] == " desc")
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_desc;
          }
          else
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_asc;
          }
      }
      if (empty($this->Ini->Label_sort_pos))
      {
          $this->Ini->Label_sort_pos = "right_field";
      }
      $prep_link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-cant\" />";
      $link_a = "<a href=\"javascript:nm_move('ordem', 'cant')\" class=\"scFormLabelLink scFormLabelLinkOddMult\"";
      $Css_compl_sort = " style=\"display: flex; flex-direction: row; flex-wrap: nowrap; align-items: center;justify-content:inherit;\"";
      if (empty($nome_img))
      {
          $link_img = nl2br($SC_Label);
          $Css_compl_sort = "";
      }
      elseif ($this->Ini->Label_sort_pos == "right_field")
      {
          $link_img = "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_field")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      elseif ($this->Ini->Label_sort_pos == "right_cell")
      {
          $link_img = "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_cell")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      echo $link_a . $Css_compl_sort . ">" . $link_img . "</a>";
?>
 </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['dscto_apli_']) && $this->nmgp_cmp_hidden['dscto_apli_'] == 'off') { $sStyleHidden_dscto_apli_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['dscto_apli_']) || $this->nmgp_cmp_hidden['dscto_apli_'] == 'on') {
      if (!isset($this->nm_new_label['dscto_apli_'])) {
          $this->nm_new_label['dscto_apli_'] = "Dscto.($)"; } ?>

    <TD class="scFormLabelOddMult css_dscto_apli__label" id="hidden_field_label_dscto_apli_" style="white-space:nowrap;<?php echo $sStyleHidden_dscto_apli_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['dscto_apli_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['ordem_cmp'] == "dscto_apli")
      {
          $orderColName = "dscto_apli";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['ordem_ord'] == " desc")
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_desc;
          }
          else
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_asc;
          }
      }
      if (empty($this->Ini->Label_sort_pos))
      {
          $this->Ini->Label_sort_pos = "right_field";
      }
      $prep_link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-dscto_apli\" />";
      $link_a = "<a href=\"javascript:nm_move('ordem', 'dscto_apli')\" class=\"scFormLabelLink scFormLabelLinkOddMult\"";
      $Css_compl_sort = " style=\"display: flex; flex-direction: row; flex-wrap: nowrap; align-items: center;justify-content:inherit;\"";
      if (empty($nome_img))
      {
          $link_img = nl2br($SC_Label);
          $Css_compl_sort = "";
      }
      elseif ($this->Ini->Label_sort_pos == "right_field")
      {
          $link_img = "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_field")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      elseif ($this->Ini->Label_sort_pos == "right_cell")
      {
          $link_img = "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_cell")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      echo $link_a . $Css_compl_sort . ">" . $link_img . "</a>";
?>
 </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['iva_valor_']) && $this->nmgp_cmp_hidden['iva_valor_'] == 'off') { $sStyleHidden_iva_valor_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['iva_valor_']) || $this->nmgp_cmp_hidden['iva_valor_'] == 'on') {
      if (!isset($this->nm_new_label['iva_valor_'])) {
          $this->nm_new_label['iva_valor_'] = "IVA"; } ?>

    <TD class="scFormLabelOddMult css_iva_valor__label" id="hidden_field_label_iva_valor_" style="white-space:nowrap;<?php echo $sStyleHidden_iva_valor_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['iva_valor_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['ordem_cmp'] == "iva_valor")
      {
          $orderColName = "iva_valor";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['ordem_ord'] == " desc")
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_desc;
          }
          else
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_asc;
          }
      }
      if (empty($this->Ini->Label_sort_pos))
      {
          $this->Ini->Label_sort_pos = "right_field";
      }
      $prep_link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-iva_valor\" />";
      $link_a = "<a href=\"javascript:nm_move('ordem', 'iva_valor')\" class=\"scFormLabelLink scFormLabelLinkOddMult\"";
      $Css_compl_sort = " style=\"display: flex; flex-direction: row; flex-wrap: nowrap; align-items: center;justify-content:inherit;\"";
      if (empty($nome_img))
      {
          $link_img = nl2br($SC_Label);
          $Css_compl_sort = "";
      }
      elseif ($this->Ini->Label_sort_pos == "right_field")
      {
          $link_img = "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_field")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      elseif ($this->Ini->Label_sort_pos == "right_cell")
      {
          $link_img = "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_cell")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      echo $link_a . $Css_compl_sort . ">" . $link_img . "</a>";
?>
 </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['preciofinal_']) && $this->nmgp_cmp_hidden['preciofinal_'] == 'off') { $sStyleHidden_preciofinal_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['preciofinal_']) || $this->nmgp_cmp_hidden['preciofinal_'] == 'on') {
      if (!isset($this->nm_new_label['preciofinal_'])) {
          $this->nm_new_label['preciofinal_'] = "Vr.final"; } ?>

    <TD class="scFormLabelOddMult css_preciofinal__label" id="hidden_field_label_preciofinal_" style="white-space:nowrap;<?php echo $sStyleHidden_preciofinal_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['preciofinal_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['ordem_cmp'] == "preciofinal")
      {
          $orderColName = "preciofinal";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['ordem_ord'] == " desc")
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_desc;
          }
          else
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_asc;
          }
      }
      if (empty($this->Ini->Label_sort_pos))
      {
          $this->Ini->Label_sort_pos = "right_field";
      }
      $prep_link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-preciofinal\" />";
      $link_a = "<a href=\"javascript:nm_move('ordem', 'preciofinal')\" class=\"scFormLabelLink scFormLabelLinkOddMult\"";
      $Css_compl_sort = " style=\"display: flex; flex-direction: row; flex-wrap: nowrap; align-items: center;justify-content:inherit;\"";
      if (empty($nome_img))
      {
          $link_img = nl2br($SC_Label);
          $Css_compl_sort = "";
      }
      elseif ($this->Ini->Label_sort_pos == "right_field")
      {
          $link_img = "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_field")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      elseif ($this->Ini->Label_sort_pos == "right_cell")
      {
          $link_img = "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_cell")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      echo $link_a . $Css_compl_sort . ">" . $link_img . "</a>";
?>
 </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['articulo_']) && $this->nmgp_cmp_hidden['articulo_'] == 'off') { $sStyleHidden_articulo_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['articulo_']) || $this->nmgp_cmp_hidden['articulo_'] == 'on') {
      if (!isset($this->nm_new_label['articulo_'])) {
          $this->nm_new_label['articulo_'] = "articulo"; } ?>

    <TD class="scFormLabelOddMult css_articulo__label" id="hidden_field_label_articulo_" style="white-space:nowrap;<?php echo $sStyleHidden_articulo_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['articulo_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['ordem_cmp'] == "articulo")
      {
          $orderColName = "articulo";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['ordem_ord'] == " desc")
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_desc;
          }
          else
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_asc;
          }
      }
      if (empty($this->Ini->Label_sort_pos))
      {
          $this->Ini->Label_sort_pos = "right_field";
      }
      $prep_link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-articulo\" />";
      $link_a = "<a href=\"javascript:nm_move('ordem', 'articulo')\" class=\"scFormLabelLink scFormLabelLinkOddMult\"";
      $Css_compl_sort = " style=\"display: flex; flex-direction: row; flex-wrap: nowrap; align-items: center;justify-content:inherit;\"";
      if (empty($nome_img))
      {
          $link_img = nl2br($SC_Label);
          $Css_compl_sort = "";
      }
      elseif ($this->Ini->Label_sort_pos == "right_field")
      {
          $link_img = "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_field")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      elseif ($this->Ini->Label_sort_pos == "right_cell")
      {
          $link_img = "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_cell")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      echo $link_a . $Css_compl_sort . ">" . $link_img . "</a>";
?>
 </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['id_devolucion_']) && $this->nmgp_cmp_hidden['id_devolucion_'] == 'off') { $sStyleHidden_id_devolucion_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['id_devolucion_']) || $this->nmgp_cmp_hidden['id_devolucion_'] == 'on') {
      if (!isset($this->nm_new_label['id_devolucion_'])) {
          $this->nm_new_label['id_devolucion_'] = "Id Devolucion"; } ?>

    <TD class="scFormLabelOddMult css_id_devolucion__label" id="hidden_field_label_id_devolucion_" style="white-space:nowrap;<?php echo $sStyleHidden_id_devolucion_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['id_devolucion_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['ordem_cmp'] == "id_devolucion")
      {
          $orderColName = "id_devolucion";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['ordem_ord'] == " desc")
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_desc;
          }
          else
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_asc;
          }
      }
      if (empty($this->Ini->Label_sort_pos))
      {
          $this->Ini->Label_sort_pos = "right_field";
      }
      $prep_link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-id_devolucion\" />";
      $link_a = "<a href=\"javascript:nm_move('ordem', 'id_devolucion')\" class=\"scFormLabelLink scFormLabelLinkOddMult\"";
      $Css_compl_sort = " style=\"display: flex; flex-direction: row; flex-wrap: nowrap; align-items: center;justify-content:inherit;\"";
      if (empty($nome_img))
      {
          $link_img = nl2br($SC_Label);
          $Css_compl_sort = "";
      }
      elseif ($this->Ini->Label_sort_pos == "right_field")
      {
          $link_img = "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_field")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      elseif ($this->Ini->Label_sort_pos == "right_cell")
      {
          $link_img = "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_cell")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      echo $link_a . $Css_compl_sort . ">" . $link_img . "</a>";
?>
 </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['cant_vendida_']) && $this->nmgp_cmp_hidden['cant_vendida_'] == 'off') { $sStyleHidden_cant_vendida_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['cant_vendida_']) || $this->nmgp_cmp_hidden['cant_vendida_'] == 'on') {
      if (!isset($this->nm_new_label['cant_vendida_'])) {
          $this->nm_new_label['cant_vendida_'] = "Cant. Vendida"; } ?>

    <TD class="scFormLabelOddMult css_cant_vendida__label" id="hidden_field_label_cant_vendida_" style="white-space:nowrap;<?php echo $sStyleHidden_cant_vendida_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['cant_vendida_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['ordem_cmp'] == "cant_vendida")
      {
          $orderColName = "cant_vendida";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['ordem_ord'] == " desc")
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_desc;
          }
          else
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_asc;
          }
      }
      if (empty($this->Ini->Label_sort_pos))
      {
          $this->Ini->Label_sort_pos = "right_field";
      }
      $prep_link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-cant_vendida\" />";
      $link_a = "<a href=\"javascript:nm_move('ordem', 'cant_vendida')\" class=\"scFormLabelLink scFormLabelLinkOddMult\"";
      $Css_compl_sort = " style=\"display: flex; flex-direction: row; flex-wrap: nowrap; align-items: center;justify-content:inherit;\"";
      if (empty($nome_img))
      {
          $link_img = nl2br($SC_Label);
          $Css_compl_sort = "";
      }
      elseif ($this->Ini->Label_sort_pos == "right_field")
      {
          $link_img = "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_field")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      elseif ($this->Ini->Label_sort_pos == "right_cell")
      {
          $link_img = "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_cell")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      echo $link_a . $Css_compl_sort . ">" . $link_img . "</a>";
?>
 </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['codigo_barra_']) && $this->nmgp_cmp_hidden['codigo_barra_'] == 'off') { $sStyleHidden_codigo_barra_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['codigo_barra_']) || $this->nmgp_cmp_hidden['codigo_barra_'] == 'on') {
      if (!isset($this->nm_new_label['codigo_barra_'])) {
          $this->nm_new_label['codigo_barra_'] = "Codigo Barra"; } ?>

    <TD class="scFormLabelOddMult css_codigo_barra__label" id="hidden_field_label_codigo_barra_" style="white-space:nowrap;<?php echo $sStyleHidden_codigo_barra_; ?>" > <?php echo $this->nm_new_label['codigo_barra_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['ser_']) && $this->nmgp_cmp_hidden['ser_'] == 'off') { $sStyleHidden_ser_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['ser_']) || $this->nmgp_cmp_hidden['ser_'] == 'on') {
      if (!isset($this->nm_new_label['ser_'])) {
          $this->nm_new_label['ser_'] = "Captura Serial"; } ?>

    <TD class="scFormLabelOddMult css_ser__label" id="hidden_field_label_ser_" style="white-space:nowrap;<?php echo $sStyleHidden_ser_; ?>" > <?php echo $this->nm_new_label['ser_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['dsctosiniva_']) && $this->nmgp_cmp_hidden['dsctosiniva_'] == 'off') { $sStyleHidden_dsctosiniva_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['dsctosiniva_']) || $this->nmgp_cmp_hidden['dsctosiniva_'] == 'on') {
      if (!isset($this->nm_new_label['dsctosiniva_'])) {
          $this->nm_new_label['dsctosiniva_'] = "Dsctosiniva"; } ?>

    <TD class="scFormLabelOddMult css_dsctosiniva__label" id="hidden_field_label_dsctosiniva_" style="white-space:nowrap;<?php echo $sStyleHidden_dsctosiniva_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['dsctosiniva_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['ordem_cmp'] == "dsctosiniva")
      {
          $orderColName = "dsctosiniva";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['ordem_ord'] == " desc")
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_desc;
          }
          else
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_asc;
          }
      }
      if (empty($this->Ini->Label_sort_pos))
      {
          $this->Ini->Label_sort_pos = "right_field";
      }
      $prep_link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-dsctosiniva\" />";
      $link_a = "<a href=\"javascript:nm_move('ordem', 'dsctosiniva')\" class=\"scFormLabelLink scFormLabelLinkOddMult\"";
      $Css_compl_sort = " style=\"display: flex; flex-direction: row; flex-wrap: nowrap; align-items: center;justify-content:inherit;\"";
      if (empty($nome_img))
      {
          $link_img = nl2br($SC_Label);
          $Css_compl_sort = "";
      }
      elseif ($this->Ini->Label_sort_pos == "right_field")
      {
          $link_img = "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_field")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      elseif ($this->Ini->Label_sort_pos == "right_cell")
      {
          $link_img = "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_cell")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      echo $link_a . $Css_compl_sort . ">" . $link_img . "</a>";
?>
 </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['dscto_por_unidad_']) && $this->nmgp_cmp_hidden['dscto_por_unidad_'] == 'off') { $sStyleHidden_dscto_por_unidad_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['dscto_por_unidad_']) || $this->nmgp_cmp_hidden['dscto_por_unidad_'] == 'on') {
      if (!isset($this->nm_new_label['dscto_por_unidad_'])) {
          $this->nm_new_label['dscto_por_unidad_'] = "Dscto Por Unidad"; } ?>

    <TD class="scFormLabelOddMult css_dscto_por_unidad__label" id="hidden_field_label_dscto_por_unidad_" style="white-space:nowrap;<?php echo $sStyleHidden_dscto_por_unidad_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['dscto_por_unidad_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['ordem_cmp'] == "dscto_por_unidad")
      {
          $orderColName = "dscto_por_unidad";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['ordem_ord'] == " desc")
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_desc;
          }
          else
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_asc;
          }
      }
      if (empty($this->Ini->Label_sort_pos))
      {
          $this->Ini->Label_sort_pos = "right_field";
      }
      $prep_link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-dscto_por_unidad\" />";
      $link_a = "<a href=\"javascript:nm_move('ordem', 'dscto_por_unidad')\" class=\"scFormLabelLink scFormLabelLinkOddMult\"";
      $Css_compl_sort = " style=\"display: flex; flex-direction: row; flex-wrap: nowrap; align-items: center;justify-content:inherit;\"";
      if (empty($nome_img))
      {
          $link_img = nl2br($SC_Label);
          $Css_compl_sort = "";
      }
      elseif ($this->Ini->Label_sort_pos == "right_field")
      {
          $link_img = "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_field")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      elseif ($this->Ini->Label_sort_pos == "right_cell")
      {
          $link_img = "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_cell")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      echo $link_a . $Css_compl_sort . ">" . $link_img . "</a>";
?>
 </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['grupo_art_']) && $this->nmgp_cmp_hidden['grupo_art_'] == 'off') { $sStyleHidden_grupo_art_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['grupo_art_']) || $this->nmgp_cmp_hidden['grupo_art_'] == 'on') {
      if (!isset($this->nm_new_label['grupo_art_'])) {
          $this->nm_new_label['grupo_art_'] = "Grupo Art"; } ?>

    <TD class="scFormLabelOddMult css_grupo_art__label" id="hidden_field_label_grupo_art_" style="white-space:nowrap;<?php echo $sStyleHidden_grupo_art_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['grupo_art_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['ordem_cmp'] == "grupo_art")
      {
          $orderColName = "grupo_art";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['ordem_ord'] == " desc")
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_desc;
          }
          else
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_asc;
          }
      }
      if (empty($this->Ini->Label_sort_pos))
      {
          $this->Ini->Label_sort_pos = "right_field";
      }
      $prep_link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-grupo_art\" />";
      $link_a = "<a href=\"javascript:nm_move('ordem', 'grupo_art')\" class=\"scFormLabelLink scFormLabelLinkOddMult\"";
      $Css_compl_sort = " style=\"display: flex; flex-direction: row; flex-wrap: nowrap; align-items: center;justify-content:inherit;\"";
      if (empty($nome_img))
      {
          $link_img = nl2br($SC_Label);
          $Css_compl_sort = "";
      }
      elseif ($this->Ini->Label_sort_pos == "right_field")
      {
          $link_img = "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_field")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      elseif ($this->Ini->Label_sort_pos == "right_cell")
      {
          $link_img = "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_cell")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      echo $link_a . $Css_compl_sort . ">" . $link_img . "</a>";
?>
 </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['impo_valor_']) && $this->nmgp_cmp_hidden['impo_valor_'] == 'off') { $sStyleHidden_impo_valor_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['impo_valor_']) || $this->nmgp_cmp_hidden['impo_valor_'] == 'on') {
      if (!isset($this->nm_new_label['impo_valor_'])) {
          $this->nm_new_label['impo_valor_'] = "Impo Valor"; } ?>

    <TD class="scFormLabelOddMult css_impo_valor__label" id="hidden_field_label_impo_valor_" style="white-space:nowrap;<?php echo $sStyleHidden_impo_valor_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['impo_valor_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['ordem_cmp'] == "impo_valor")
      {
          $orderColName = "impo_valor";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['ordem_ord'] == " desc")
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_desc;
          }
          else
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_asc;
          }
      }
      if (empty($this->Ini->Label_sort_pos))
      {
          $this->Ini->Label_sort_pos = "right_field";
      }
      $prep_link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-impo_valor\" />";
      $link_a = "<a href=\"javascript:nm_move('ordem', 'impo_valor')\" class=\"scFormLabelLink scFormLabelLinkOddMult\"";
      $Css_compl_sort = " style=\"display: flex; flex-direction: row; flex-wrap: nowrap; align-items: center;justify-content:inherit;\"";
      if (empty($nome_img))
      {
          $link_img = nl2br($SC_Label);
          $Css_compl_sort = "";
      }
      elseif ($this->Ini->Label_sort_pos == "right_field")
      {
          $link_img = "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_field")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      elseif ($this->Ini->Label_sort_pos == "right_cell")
      {
          $link_img = "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_cell")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      echo $link_a . $Css_compl_sort . ">" . $link_img . "</a>";
?>
 </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['impo_valor2_']) && $this->nmgp_cmp_hidden['impo_valor2_'] == 'off') { $sStyleHidden_impo_valor2_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['impo_valor2_']) || $this->nmgp_cmp_hidden['impo_valor2_'] == 'on') {
      if (!isset($this->nm_new_label['impo_valor2_'])) {
          $this->nm_new_label['impo_valor2_'] = "Impo Valor 2"; } ?>

    <TD class="scFormLabelOddMult css_impo_valor2__label" id="hidden_field_label_impo_valor2_" style="white-space:nowrap;<?php echo $sStyleHidden_impo_valor2_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['impo_valor2_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['ordem_cmp'] == "impo_valor2")
      {
          $orderColName = "impo_valor2";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['ordem_ord'] == " desc")
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_desc;
          }
          else
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_asc;
          }
      }
      if (empty($this->Ini->Label_sort_pos))
      {
          $this->Ini->Label_sort_pos = "right_field";
      }
      $prep_link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-impo_valor2\" />";
      $link_a = "<a href=\"javascript:nm_move('ordem', 'impo_valor2')\" class=\"scFormLabelLink scFormLabelLinkOddMult\"";
      $Css_compl_sort = " style=\"display: flex; flex-direction: row; flex-wrap: nowrap; align-items: center;justify-content:inherit;\"";
      if (empty($nome_img))
      {
          $link_img = nl2br($SC_Label);
          $Css_compl_sort = "";
      }
      elseif ($this->Ini->Label_sort_pos == "right_field")
      {
          $link_img = "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_field")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      elseif ($this->Ini->Label_sort_pos == "right_cell")
      {
          $link_img = "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_cell")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      echo $link_a . $Css_compl_sort . ">" . $link_img . "</a>";
?>
 </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['id_art_det_factura_']) && $this->nmgp_cmp_hidden['id_art_det_factura_'] == 'off') { $sStyleHidden_id_art_det_factura_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['id_art_det_factura_']) || $this->nmgp_cmp_hidden['id_art_det_factura_'] == 'on') {
      if (!isset($this->nm_new_label['id_art_det_factura_'])) {
          $this->nm_new_label['id_art_det_factura_'] = "Id Art Det Factura"; } ?>

    <TD class="scFormLabelOddMult css_id_art_det_factura__label" id="hidden_field_label_id_art_det_factura_" style="white-space:nowrap;<?php echo $sStyleHidden_id_art_det_factura_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['id_art_det_factura_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['ordem_cmp'] == "id_art_det_factura")
      {
          $orderColName = "id_art_det_factura";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['ordem_ord'] == " desc")
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_desc;
          }
          else
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_asc;
          }
      }
      if (empty($this->Ini->Label_sort_pos))
      {
          $this->Ini->Label_sort_pos = "right_field";
      }
      $prep_link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-id_art_det_factura\" />";
      $link_a = "<a href=\"javascript:nm_move('ordem', 'id_art_det_factura')\" class=\"scFormLabelLink scFormLabelLinkOddMult\"";
      $Css_compl_sort = " style=\"display: flex; flex-direction: row; flex-wrap: nowrap; align-items: center;justify-content:inherit;\"";
      if (empty($nome_img))
      {
          $link_img = nl2br($SC_Label);
          $Css_compl_sort = "";
      }
      elseif ($this->Ini->Label_sort_pos == "right_field")
      {
          $link_img = "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_field")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      elseif ($this->Ini->Label_sort_pos == "right_cell")
      {
          $link_img = "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_cell")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      echo $link_a . $Css_compl_sort . ">" . $link_img . "</a>";
?>
 </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['basepor_']) && $this->nmgp_cmp_hidden['basepor_'] == 'off') { $sStyleHidden_basepor_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['basepor_']) || $this->nmgp_cmp_hidden['basepor_'] == 'on') {
      if (!isset($this->nm_new_label['basepor_'])) {
          $this->nm_new_label['basepor_'] = "Basepor"; } ?>

    <TD class="scFormLabelOddMult css_basepor__label" id="hidden_field_label_basepor_" style="white-space:nowrap;<?php echo $sStyleHidden_basepor_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['basepor_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['ordem_cmp'] == "basepor")
      {
          $orderColName = "basepor";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['ordem_ord'] == " desc")
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_desc;
          }
          else
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_asc;
          }
      }
      if (empty($this->Ini->Label_sort_pos))
      {
          $this->Ini->Label_sort_pos = "right_field";
      }
      $prep_link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-basepor\" />";
      $link_a = "<a href=\"javascript:nm_move('ordem', 'basepor')\" class=\"scFormLabelLink scFormLabelLinkOddMult\"";
      $Css_compl_sort = " style=\"display: flex; flex-direction: row; flex-wrap: nowrap; align-items: center;justify-content:inherit;\"";
      if (empty($nome_img))
      {
          $link_img = nl2br($SC_Label);
          $Css_compl_sort = "";
      }
      elseif ($this->Ini->Label_sort_pos == "right_field")
      {
          $link_img = "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_field")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      elseif ($this->Ini->Label_sort_pos == "right_cell")
      {
          $link_img = "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_cell")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      echo $link_a . $Css_compl_sort . ">" . $link_img . "</a>";
?>
 </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['utiva_']) && $this->nmgp_cmp_hidden['utiva_'] == 'off') { $sStyleHidden_utiva_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['utiva_']) || $this->nmgp_cmp_hidden['utiva_'] == 'on') {
      if (!isset($this->nm_new_label['utiva_'])) {
          $this->nm_new_label['utiva_'] = "Utiva"; } ?>

    <TD class="scFormLabelOddMult css_utiva__label" id="hidden_field_label_utiva_" style="white-space:nowrap;<?php echo $sStyleHidden_utiva_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['utiva_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['ordem_cmp'] == "utiva")
      {
          $orderColName = "utiva";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['ordem_ord'] == " desc")
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_desc;
          }
          else
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_asc;
          }
      }
      if (empty($this->Ini->Label_sort_pos))
      {
          $this->Ini->Label_sort_pos = "right_field";
      }
      $prep_link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-utiva\" />";
      $link_a = "<a href=\"javascript:nm_move('ordem', 'utiva')\" class=\"scFormLabelLink scFormLabelLinkOddMult\"";
      $Css_compl_sort = " style=\"display: flex; flex-direction: row; flex-wrap: nowrap; align-items: center;justify-content:inherit;\"";
      if (empty($nome_img))
      {
          $link_img = nl2br($SC_Label);
          $Css_compl_sort = "";
      }
      elseif ($this->Ini->Label_sort_pos == "right_field")
      {
          $link_img = "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_field")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      elseif ($this->Ini->Label_sort_pos == "right_cell")
      {
          $link_img = "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_cell")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      echo $link_a . $Css_compl_sort . ">" . $link_img . "</a>";
?>
 </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['gratis_']) && $this->nmgp_cmp_hidden['gratis_'] == 'off') { $sStyleHidden_gratis_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['gratis_']) || $this->nmgp_cmp_hidden['gratis_'] == 'on') {
      if (!isset($this->nm_new_label['gratis_'])) {
          $this->nm_new_label['gratis_'] = "Gratis"; } ?>

    <TD class="scFormLabelOddMult css_gratis__label" id="hidden_field_label_gratis_" style="white-space:nowrap;<?php echo $sStyleHidden_gratis_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['gratis_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['ordem_cmp'] == "gratis")
      {
          $orderColName = "gratis";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['ordem_ord'] == " desc")
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_desc;
          }
          else
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_asc;
          }
      }
      if (empty($this->Ini->Label_sort_pos))
      {
          $this->Ini->Label_sort_pos = "right_field";
      }
      $prep_link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-gratis\" />";
      $link_a = "<a href=\"javascript:nm_move('ordem', 'gratis')\" class=\"scFormLabelLink scFormLabelLinkOddMult\"";
      $Css_compl_sort = " style=\"display: flex; flex-direction: row; flex-wrap: nowrap; align-items: center;justify-content:inherit;\"";
      if (empty($nome_img))
      {
          $link_img = nl2br($SC_Label);
          $Css_compl_sort = "";
      }
      elseif ($this->Ini->Label_sort_pos == "right_field")
      {
          $link_img = "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_field")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      elseif ($this->Ini->Label_sort_pos == "right_cell")
      {
          $link_img = "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_cell")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      echo $link_a . $Css_compl_sort . ">" . $link_img . "</a>";
?>
 </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['ivaobs_']) && $this->nmgp_cmp_hidden['ivaobs_'] == 'off') { $sStyleHidden_ivaobs_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['ivaobs_']) || $this->nmgp_cmp_hidden['ivaobs_'] == 'on') {
      if (!isset($this->nm_new_label['ivaobs_'])) {
          $this->nm_new_label['ivaobs_'] = "Ivaobs"; } ?>

    <TD class="scFormLabelOddMult css_ivaobs__label" id="hidden_field_label_ivaobs_" style="white-space:nowrap;<?php echo $sStyleHidden_ivaobs_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['ivaobs_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['ordem_cmp'] == "ivaobs")
      {
          $orderColName = "ivaobs";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['ordem_ord'] == " desc")
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_desc;
          }
          else
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_asc;
          }
      }
      if (empty($this->Ini->Label_sort_pos))
      {
          $this->Ini->Label_sort_pos = "right_field";
      }
      $prep_link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-ivaobs\" />";
      $link_a = "<a href=\"javascript:nm_move('ordem', 'ivaobs')\" class=\"scFormLabelLink scFormLabelLinkOddMult\"";
      $Css_compl_sort = " style=\"display: flex; flex-direction: row; flex-wrap: nowrap; align-items: center;justify-content:inherit;\"";
      if (empty($nome_img))
      {
          $link_img = nl2br($SC_Label);
          $Css_compl_sort = "";
      }
      elseif ($this->Ini->Label_sort_pos == "right_field")
      {
          $link_img = "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_field")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      elseif ($this->Ini->Label_sort_pos == "right_cell")
      {
          $link_img = "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_cell")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      echo $link_a . $Css_compl_sort . ">" . $link_img . "</a>";
?>
 </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['incobs_']) && $this->nmgp_cmp_hidden['incobs_'] == 'off') { $sStyleHidden_incobs_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['incobs_']) || $this->nmgp_cmp_hidden['incobs_'] == 'on') {
      if (!isset($this->nm_new_label['incobs_'])) {
          $this->nm_new_label['incobs_'] = "Incobs"; } ?>

    <TD class="scFormLabelOddMult css_incobs__label" id="hidden_field_label_incobs_" style="white-space:nowrap;<?php echo $sStyleHidden_incobs_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['incobs_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['ordem_cmp'] == "incobs")
      {
          $orderColName = "incobs";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['ordem_ord'] == " desc")
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_desc;
          }
          else
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_asc;
          }
      }
      if (empty($this->Ini->Label_sort_pos))
      {
          $this->Ini->Label_sort_pos = "right_field";
      }
      $prep_link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-incobs\" />";
      $link_a = "<a href=\"javascript:nm_move('ordem', 'incobs')\" class=\"scFormLabelLink scFormLabelLinkOddMult\"";
      $Css_compl_sort = " style=\"display: flex; flex-direction: row; flex-wrap: nowrap; align-items: center;justify-content:inherit;\"";
      if (empty($nome_img))
      {
          $link_img = nl2br($SC_Label);
          $Css_compl_sort = "";
      }
      elseif ($this->Ini->Label_sort_pos == "right_field")
      {
          $link_img = "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_field")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      elseif ($this->Ini->Label_sort_pos == "right_cell")
      {
          $link_img = "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_cell")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      echo $link_a . $Css_compl_sort . ">" . $link_img . "</a>";
?>
 </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['otrobs_']) && $this->nmgp_cmp_hidden['otrobs_'] == 'off') { $sStyleHidden_otrobs_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['otrobs_']) || $this->nmgp_cmp_hidden['otrobs_'] == 'on') {
      if (!isset($this->nm_new_label['otrobs_'])) {
          $this->nm_new_label['otrobs_'] = "Otrobs"; } ?>

    <TD class="scFormLabelOddMult css_otrobs__label" id="hidden_field_label_otrobs_" style="white-space:nowrap;<?php echo $sStyleHidden_otrobs_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['otrobs_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['ordem_cmp'] == "otrobs")
      {
          $orderColName = "otrobs";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['ordem_ord'] == " desc")
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_desc;
          }
          else
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_asc;
          }
      }
      if (empty($this->Ini->Label_sort_pos))
      {
          $this->Ini->Label_sort_pos = "right_field";
      }
      $prep_link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-otrobs\" />";
      $link_a = "<a href=\"javascript:nm_move('ordem', 'otrobs')\" class=\"scFormLabelLink scFormLabelLinkOddMult\"";
      $Css_compl_sort = " style=\"display: flex; flex-direction: row; flex-wrap: nowrap; align-items: center;justify-content:inherit;\"";
      if (empty($nome_img))
      {
          $link_img = nl2br($SC_Label);
          $Css_compl_sort = "";
      }
      elseif ($this->Ini->Label_sort_pos == "right_field")
      {
          $link_img = "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_field")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      elseif ($this->Ini->Label_sort_pos == "right_cell")
      {
          $link_img = "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_cell")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      echo $link_a . $Css_compl_sort . ">" . $link_img . "</a>";
?>
 </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['pre_real_']) && $this->nmgp_cmp_hidden['pre_real_'] == 'off') { $sStyleHidden_pre_real_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['pre_real_']) || $this->nmgp_cmp_hidden['pre_real_'] == 'on') {
      if (!isset($this->nm_new_label['pre_real_'])) {
          $this->nm_new_label['pre_real_'] = "Pre Real"; } ?>

    <TD class="scFormLabelOddMult css_pre_real__label" id="hidden_field_label_pre_real_" style="white-space:nowrap;<?php echo $sStyleHidden_pre_real_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['pre_real_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['ordem_cmp'] == "pre_real")
      {
          $orderColName = "pre_real";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['ordem_ord'] == " desc")
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_desc;
          }
          else
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_asc;
          }
      }
      if (empty($this->Ini->Label_sort_pos))
      {
          $this->Ini->Label_sort_pos = "right_field";
      }
      $prep_link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-pre_real\" />";
      $link_a = "<a href=\"javascript:nm_move('ordem', 'pre_real')\" class=\"scFormLabelLink scFormLabelLinkOddMult\"";
      $Css_compl_sort = " style=\"display: flex; flex-direction: row; flex-wrap: nowrap; align-items: center;justify-content:inherit;\"";
      if (empty($nome_img))
      {
          $link_img = nl2br($SC_Label);
          $Css_compl_sort = "";
      }
      elseif ($this->Ini->Label_sort_pos == "right_field")
      {
          $link_img = "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_field")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      elseif ($this->Ini->Label_sort_pos == "right_cell")
      {
          $link_img = "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_cell")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      echo $link_a . $Css_compl_sort . ">" . $link_img . "</a>";
?>
 </TD>
   <?php } ?>





    <script type="text/javascript">
     var orderColOrient = "<?php echo $orderColOrient ?>";
     scSetOrderColumn("<?php echo $orderColName ?>");
    </script>
   </tr>
<?php   
} 
function Form_Corpo($Line_Add = false, $Table_refresh = false) 
{ 
   global $sc_seq_vert; 
   $sc_hidden_no = 1; $sc_hidden_yes = 0;
   if ($Line_Add) 
   { 
       ob_start();
       $iStart = sizeof($this->form_vert_form_devolucion_venta_detalle);
       $guarda_nmgp_opcao = $this->nmgp_opcao;
       $guarda_form_vert_form_devolucion_venta_detalle = $this->form_vert_form_devolucion_venta_detalle;
       $this->nmgp_opcao = 'novo';
   } 
   if ($this->Embutida_form && empty($this->form_vert_form_devolucion_venta_detalle))
   {
       $sc_seq_vert = 0;
   }
   foreach ($this->form_vert_form_devolucion_venta_detalle as $sc_seq_vert => $sc_lixo)
   {
       $this->loadRecordState($sc_seq_vert);
       $this->id_ = $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['id_'];
       $this->costo_pro_ = $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['costo_pro_'];
       $this->tipovta_ = $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['tipovta_'];
       $this->costo_proniif_ = $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['costo_proniif_'];
       $this->unidad_ = $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['unidad_'];
       $this->cant_aux_ = $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['cant_aux_'];
       if (isset($this->Embutida_ronly) && $this->Embutida_ronly && !$Line_Add)
       {
           $this->nmgp_cmp_readonly['refe_'] = true;
           $this->nmgp_cmp_readonly['nombre_'] = true;
           $this->nmgp_cmp_readonly['precio_venta_'] = true;
           $this->nmgp_cmp_readonly['cant_'] = true;
           $this->nmgp_cmp_readonly['dscto_apli_'] = true;
           $this->nmgp_cmp_readonly['iva_valor_'] = true;
           $this->nmgp_cmp_readonly['preciofinal_'] = true;
           $this->nmgp_cmp_readonly['articulo_'] = true;
           $this->nmgp_cmp_readonly['id_devolucion_'] = true;
           $this->nmgp_cmp_readonly['cant_vendida_'] = true;
           $this->nmgp_cmp_readonly['codigo_barra_'] = true;
           $this->nmgp_cmp_readonly['ser_'] = true;
           $this->nmgp_cmp_readonly['dsctosiniva_'] = true;
           $this->nmgp_cmp_readonly['dscto_por_unidad_'] = true;
           $this->nmgp_cmp_readonly['grupo_art_'] = true;
           $this->nmgp_cmp_readonly['impo_valor_'] = true;
           $this->nmgp_cmp_readonly['impo_valor2_'] = true;
           $this->nmgp_cmp_readonly['id_art_det_factura_'] = true;
           $this->nmgp_cmp_readonly['basepor_'] = true;
           $this->nmgp_cmp_readonly['utiva_'] = true;
           $this->nmgp_cmp_readonly['gratis_'] = true;
           $this->nmgp_cmp_readonly['ivaobs_'] = true;
           $this->nmgp_cmp_readonly['incobs_'] = true;
           $this->nmgp_cmp_readonly['otrobs_'] = true;
           $this->nmgp_cmp_readonly['pre_real_'] = true;
       }
       elseif ($Line_Add)
       {
           if (!isset($this->nmgp_cmp_readonly['refe_']) || $this->nmgp_cmp_readonly['refe_'] != "on") {$this->nmgp_cmp_readonly['refe_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['nombre_']) || $this->nmgp_cmp_readonly['nombre_'] != "on") {$this->nmgp_cmp_readonly['nombre_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['precio_venta_']) || $this->nmgp_cmp_readonly['precio_venta_'] != "on") {$this->nmgp_cmp_readonly['precio_venta_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['cant_']) || $this->nmgp_cmp_readonly['cant_'] != "on") {$this->nmgp_cmp_readonly['cant_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['dscto_apli_']) || $this->nmgp_cmp_readonly['dscto_apli_'] != "on") {$this->nmgp_cmp_readonly['dscto_apli_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['iva_valor_']) || $this->nmgp_cmp_readonly['iva_valor_'] != "on") {$this->nmgp_cmp_readonly['iva_valor_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['preciofinal_']) || $this->nmgp_cmp_readonly['preciofinal_'] != "on") {$this->nmgp_cmp_readonly['preciofinal_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['articulo_']) || $this->nmgp_cmp_readonly['articulo_'] != "on") {$this->nmgp_cmp_readonly['articulo_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['id_devolucion_']) || $this->nmgp_cmp_readonly['id_devolucion_'] != "on") {$this->nmgp_cmp_readonly['id_devolucion_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['cant_vendida_']) || $this->nmgp_cmp_readonly['cant_vendida_'] != "on") {$this->nmgp_cmp_readonly['cant_vendida_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['codigo_barra_']) || $this->nmgp_cmp_readonly['codigo_barra_'] != "on") {$this->nmgp_cmp_readonly['codigo_barra_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['ser_']) || $this->nmgp_cmp_readonly['ser_'] != "on") {$this->nmgp_cmp_readonly['ser_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['dsctosiniva_']) || $this->nmgp_cmp_readonly['dsctosiniva_'] != "on") {$this->nmgp_cmp_readonly['dsctosiniva_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['dscto_por_unidad_']) || $this->nmgp_cmp_readonly['dscto_por_unidad_'] != "on") {$this->nmgp_cmp_readonly['dscto_por_unidad_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['grupo_art_']) || $this->nmgp_cmp_readonly['grupo_art_'] != "on") {$this->nmgp_cmp_readonly['grupo_art_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['impo_valor_']) || $this->nmgp_cmp_readonly['impo_valor_'] != "on") {$this->nmgp_cmp_readonly['impo_valor_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['impo_valor2_']) || $this->nmgp_cmp_readonly['impo_valor2_'] != "on") {$this->nmgp_cmp_readonly['impo_valor2_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['id_art_det_factura_']) || $this->nmgp_cmp_readonly['id_art_det_factura_'] != "on") {$this->nmgp_cmp_readonly['id_art_det_factura_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['basepor_']) || $this->nmgp_cmp_readonly['basepor_'] != "on") {$this->nmgp_cmp_readonly['basepor_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['utiva_']) || $this->nmgp_cmp_readonly['utiva_'] != "on") {$this->nmgp_cmp_readonly['utiva_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['gratis_']) || $this->nmgp_cmp_readonly['gratis_'] != "on") {$this->nmgp_cmp_readonly['gratis_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['ivaobs_']) || $this->nmgp_cmp_readonly['ivaobs_'] != "on") {$this->nmgp_cmp_readonly['ivaobs_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['incobs_']) || $this->nmgp_cmp_readonly['incobs_'] != "on") {$this->nmgp_cmp_readonly['incobs_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['otrobs_']) || $this->nmgp_cmp_readonly['otrobs_'] != "on") {$this->nmgp_cmp_readonly['otrobs_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['pre_real_']) || $this->nmgp_cmp_readonly['pre_real_'] != "on") {$this->nmgp_cmp_readonly['pre_real_'] = false;}
       }
            if (isset($this->form_vert_form_preenchimento[$sc_seq_vert])) {
              foreach ($this->form_vert_form_preenchimento[$sc_seq_vert] as $sCmpNome => $mCmpVal)
              {
                  eval("\$this->" . $sCmpNome . " = \$mCmpVal;");
              }
            }
        $this->refe_ = $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['refe_']; 
       $refe_ = $this->refe_; 
       $sStyleHidden_refe_ = '';
       if (isset($sCheckRead_refe_))
       {
           unset($sCheckRead_refe_);
       }
       if (isset($this->nmgp_cmp_readonly['refe_']))
       {
           $sCheckRead_refe_ = $this->nmgp_cmp_readonly['refe_'];
       }
       if (isset($this->nmgp_cmp_hidden['refe_']) && $this->nmgp_cmp_hidden['refe_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['refe_']);
           $sStyleHidden_refe_ = 'display: none;';
       }
       $bTestReadOnly_refe_ = true;
       $sStyleReadLab_refe_ = 'display: none;';
       $sStyleReadInp_refe_ = '';
       if (isset($this->nmgp_cmp_readonly['refe_']) && $this->nmgp_cmp_readonly['refe_'] == 'on')
       {
           $bTestReadOnly_refe_ = false;
           unset($this->nmgp_cmp_readonly['refe_']);
           $sStyleReadLab_refe_ = '';
           $sStyleReadInp_refe_ = 'display: none;';
       }
       $this->nombre_ = $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['nombre_']; 
       $nombre_ = $this->nombre_; 
       $sStyleHidden_nombre_ = '';
       if (isset($sCheckRead_nombre_))
       {
           unset($sCheckRead_nombre_);
       }
       if (isset($this->nmgp_cmp_readonly['nombre_']))
       {
           $sCheckRead_nombre_ = $this->nmgp_cmp_readonly['nombre_'];
       }
       if (isset($this->nmgp_cmp_hidden['nombre_']) && $this->nmgp_cmp_hidden['nombre_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['nombre_']);
           $sStyleHidden_nombre_ = 'display: none;';
       }
       $bTestReadOnly_nombre_ = true;
       $sStyleReadLab_nombre_ = 'display: none;';
       $sStyleReadInp_nombre_ = '';
       if (isset($this->nmgp_cmp_readonly['nombre_']) && $this->nmgp_cmp_readonly['nombre_'] == 'on')
       {
           $bTestReadOnly_nombre_ = false;
           unset($this->nmgp_cmp_readonly['nombre_']);
           $sStyleReadLab_nombre_ = '';
           $sStyleReadInp_nombre_ = 'display: none;';
       }
       $this->precio_venta_ = $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['precio_venta_']; 
       $precio_venta_ = $this->precio_venta_; 
       $sStyleHidden_precio_venta_ = '';
       if (isset($sCheckRead_precio_venta_))
       {
           unset($sCheckRead_precio_venta_);
       }
       if (isset($this->nmgp_cmp_readonly['precio_venta_']))
       {
           $sCheckRead_precio_venta_ = $this->nmgp_cmp_readonly['precio_venta_'];
       }
       if (isset($this->nmgp_cmp_hidden['precio_venta_']) && $this->nmgp_cmp_hidden['precio_venta_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['precio_venta_']);
           $sStyleHidden_precio_venta_ = 'display: none;';
       }
       $bTestReadOnly_precio_venta_ = true;
       $sStyleReadLab_precio_venta_ = 'display: none;';
       $sStyleReadInp_precio_venta_ = '';
       if (isset($this->nmgp_cmp_readonly['precio_venta_']) && $this->nmgp_cmp_readonly['precio_venta_'] == 'on')
       {
           $bTestReadOnly_precio_venta_ = false;
           unset($this->nmgp_cmp_readonly['precio_venta_']);
           $sStyleReadLab_precio_venta_ = '';
           $sStyleReadInp_precio_venta_ = 'display: none;';
       }
       $this->cant_ = $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['cant_']; 
       $cant_ = $this->cant_; 
       $sStyleHidden_cant_ = '';
       if (isset($sCheckRead_cant_))
       {
           unset($sCheckRead_cant_);
       }
       if (isset($this->nmgp_cmp_readonly['cant_']))
       {
           $sCheckRead_cant_ = $this->nmgp_cmp_readonly['cant_'];
       }
       if (isset($this->nmgp_cmp_hidden['cant_']) && $this->nmgp_cmp_hidden['cant_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['cant_']);
           $sStyleHidden_cant_ = 'display: none;';
       }
       $bTestReadOnly_cant_ = true;
       $sStyleReadLab_cant_ = 'display: none;';
       $sStyleReadInp_cant_ = '';
       if (isset($this->nmgp_cmp_readonly['cant_']) && $this->nmgp_cmp_readonly['cant_'] == 'on')
       {
           $bTestReadOnly_cant_ = false;
           unset($this->nmgp_cmp_readonly['cant_']);
           $sStyleReadLab_cant_ = '';
           $sStyleReadInp_cant_ = 'display: none;';
       }
       $this->dscto_apli_ = $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['dscto_apli_']; 
       $dscto_apli_ = $this->dscto_apli_; 
       $sStyleHidden_dscto_apli_ = '';
       if (isset($sCheckRead_dscto_apli_))
       {
           unset($sCheckRead_dscto_apli_);
       }
       if (isset($this->nmgp_cmp_readonly['dscto_apli_']))
       {
           $sCheckRead_dscto_apli_ = $this->nmgp_cmp_readonly['dscto_apli_'];
       }
       if (isset($this->nmgp_cmp_hidden['dscto_apli_']) && $this->nmgp_cmp_hidden['dscto_apli_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['dscto_apli_']);
           $sStyleHidden_dscto_apli_ = 'display: none;';
       }
       $bTestReadOnly_dscto_apli_ = true;
       $sStyleReadLab_dscto_apli_ = 'display: none;';
       $sStyleReadInp_dscto_apli_ = '';
       if (isset($this->nmgp_cmp_readonly['dscto_apli_']) && $this->nmgp_cmp_readonly['dscto_apli_'] == 'on')
       {
           $bTestReadOnly_dscto_apli_ = false;
           unset($this->nmgp_cmp_readonly['dscto_apli_']);
           $sStyleReadLab_dscto_apli_ = '';
           $sStyleReadInp_dscto_apli_ = 'display: none;';
       }
       $this->iva_valor_ = $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['iva_valor_']; 
       $iva_valor_ = $this->iva_valor_; 
       $sStyleHidden_iva_valor_ = '';
       if (isset($sCheckRead_iva_valor_))
       {
           unset($sCheckRead_iva_valor_);
       }
       if (isset($this->nmgp_cmp_readonly['iva_valor_']))
       {
           $sCheckRead_iva_valor_ = $this->nmgp_cmp_readonly['iva_valor_'];
       }
       if (isset($this->nmgp_cmp_hidden['iva_valor_']) && $this->nmgp_cmp_hidden['iva_valor_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['iva_valor_']);
           $sStyleHidden_iva_valor_ = 'display: none;';
       }
       $bTestReadOnly_iva_valor_ = true;
       $sStyleReadLab_iva_valor_ = 'display: none;';
       $sStyleReadInp_iva_valor_ = '';
       if (isset($this->nmgp_cmp_readonly['iva_valor_']) && $this->nmgp_cmp_readonly['iva_valor_'] == 'on')
       {
           $bTestReadOnly_iva_valor_ = false;
           unset($this->nmgp_cmp_readonly['iva_valor_']);
           $sStyleReadLab_iva_valor_ = '';
           $sStyleReadInp_iva_valor_ = 'display: none;';
       }
       $this->preciofinal_ = $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['preciofinal_']; 
       $preciofinal_ = $this->preciofinal_; 
       $sStyleHidden_preciofinal_ = '';
       if (isset($sCheckRead_preciofinal_))
       {
           unset($sCheckRead_preciofinal_);
       }
       if (isset($this->nmgp_cmp_readonly['preciofinal_']))
       {
           $sCheckRead_preciofinal_ = $this->nmgp_cmp_readonly['preciofinal_'];
       }
       if (isset($this->nmgp_cmp_hidden['preciofinal_']) && $this->nmgp_cmp_hidden['preciofinal_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['preciofinal_']);
           $sStyleHidden_preciofinal_ = 'display: none;';
       }
       $bTestReadOnly_preciofinal_ = true;
       $sStyleReadLab_preciofinal_ = 'display: none;';
       $sStyleReadInp_preciofinal_ = '';
       if (isset($this->nmgp_cmp_readonly['preciofinal_']) && $this->nmgp_cmp_readonly['preciofinal_'] == 'on')
       {
           $bTestReadOnly_preciofinal_ = false;
           unset($this->nmgp_cmp_readonly['preciofinal_']);
           $sStyleReadLab_preciofinal_ = '';
           $sStyleReadInp_preciofinal_ = 'display: none;';
       }
       $this->articulo_ = $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['articulo_']; 
       $articulo_ = $this->articulo_; 
       if (!isset($this->nmgp_cmp_hidden['articulo_']))
       {
           $this->nmgp_cmp_hidden['articulo_'] = 'off';
       }
       $sStyleHidden_articulo_ = '';
       if (isset($sCheckRead_articulo_))
       {
           unset($sCheckRead_articulo_);
       }
       if (isset($this->nmgp_cmp_readonly['articulo_']))
       {
           $sCheckRead_articulo_ = $this->nmgp_cmp_readonly['articulo_'];
       }
       if (isset($this->nmgp_cmp_hidden['articulo_']) && $this->nmgp_cmp_hidden['articulo_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['articulo_']);
           $sStyleHidden_articulo_ = 'display: none;';
       }
       $bTestReadOnly_articulo_ = true;
       $sStyleReadLab_articulo_ = 'display: none;';
       $sStyleReadInp_articulo_ = '';
       if (isset($this->nmgp_cmp_readonly['articulo_']) && $this->nmgp_cmp_readonly['articulo_'] == 'on')
       {
           $bTestReadOnly_articulo_ = false;
           unset($this->nmgp_cmp_readonly['articulo_']);
           $sStyleReadLab_articulo_ = '';
           $sStyleReadInp_articulo_ = 'display: none;';
       }
       $this->id_devolucion_ = $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['id_devolucion_']; 
       $id_devolucion_ = $this->id_devolucion_; 
       if (!isset($this->nmgp_cmp_hidden['id_devolucion_']))
       {
           $this->nmgp_cmp_hidden['id_devolucion_'] = 'off';
       }
       $sStyleHidden_id_devolucion_ = '';
       if (isset($sCheckRead_id_devolucion_))
       {
           unset($sCheckRead_id_devolucion_);
       }
       if (isset($this->nmgp_cmp_readonly['id_devolucion_']))
       {
           $sCheckRead_id_devolucion_ = $this->nmgp_cmp_readonly['id_devolucion_'];
       }
       if (isset($this->nmgp_cmp_hidden['id_devolucion_']) && $this->nmgp_cmp_hidden['id_devolucion_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['id_devolucion_']);
           $sStyleHidden_id_devolucion_ = 'display: none;';
       }
       $bTestReadOnly_id_devolucion_ = true;
       $sStyleReadLab_id_devolucion_ = 'display: none;';
       $sStyleReadInp_id_devolucion_ = '';
       if (isset($this->nmgp_cmp_readonly['id_devolucion_']) && $this->nmgp_cmp_readonly['id_devolucion_'] == 'on')
       {
           $bTestReadOnly_id_devolucion_ = false;
           unset($this->nmgp_cmp_readonly['id_devolucion_']);
           $sStyleReadLab_id_devolucion_ = '';
           $sStyleReadInp_id_devolucion_ = 'display: none;';
       }
       $this->cant_vendida_ = $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['cant_vendida_']; 
       $cant_vendida_ = $this->cant_vendida_; 
       $sStyleHidden_cant_vendida_ = '';
       if (isset($sCheckRead_cant_vendida_))
       {
           unset($sCheckRead_cant_vendida_);
       }
       if (isset($this->nmgp_cmp_readonly['cant_vendida_']))
       {
           $sCheckRead_cant_vendida_ = $this->nmgp_cmp_readonly['cant_vendida_'];
       }
       if (isset($this->nmgp_cmp_hidden['cant_vendida_']) && $this->nmgp_cmp_hidden['cant_vendida_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['cant_vendida_']);
           $sStyleHidden_cant_vendida_ = 'display: none;';
       }
       $bTestReadOnly_cant_vendida_ = true;
       $sStyleReadLab_cant_vendida_ = 'display: none;';
       $sStyleReadInp_cant_vendida_ = '';
       if (isset($this->nmgp_cmp_readonly['cant_vendida_']) && $this->nmgp_cmp_readonly['cant_vendida_'] == 'on')
       {
           $bTestReadOnly_cant_vendida_ = false;
           unset($this->nmgp_cmp_readonly['cant_vendida_']);
           $sStyleReadLab_cant_vendida_ = '';
           $sStyleReadInp_cant_vendida_ = 'display: none;';
       }
       $this->codigo_barra_ = $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['codigo_barra_']; 
       $codigo_barra_ = $this->codigo_barra_; 
       $sStyleHidden_codigo_barra_ = '';
       if (isset($sCheckRead_codigo_barra_))
       {
           unset($sCheckRead_codigo_barra_);
       }
       if (isset($this->nmgp_cmp_readonly['codigo_barra_']))
       {
           $sCheckRead_codigo_barra_ = $this->nmgp_cmp_readonly['codigo_barra_'];
       }
       if (isset($this->nmgp_cmp_hidden['codigo_barra_']) && $this->nmgp_cmp_hidden['codigo_barra_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['codigo_barra_']);
           $sStyleHidden_codigo_barra_ = 'display: none;';
       }
       $bTestReadOnly_codigo_barra_ = true;
       $sStyleReadLab_codigo_barra_ = 'display: none;';
       $sStyleReadInp_codigo_barra_ = '';
       if (isset($this->nmgp_cmp_readonly['codigo_barra_']) && $this->nmgp_cmp_readonly['codigo_barra_'] == 'on')
       {
           $bTestReadOnly_codigo_barra_ = false;
           unset($this->nmgp_cmp_readonly['codigo_barra_']);
           $sStyleReadLab_codigo_barra_ = '';
           $sStyleReadInp_codigo_barra_ = 'display: none;';
       }
       $this->ser_ = $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['ser_']; 
       $ser_ = $this->ser_; 
       $sStyleHidden_ser_ = '';
       if (isset($sCheckRead_ser_))
       {
           unset($sCheckRead_ser_);
       }
       if (isset($this->nmgp_cmp_readonly['ser_']))
       {
           $sCheckRead_ser_ = $this->nmgp_cmp_readonly['ser_'];
       }
       if (isset($this->nmgp_cmp_hidden['ser_']) && $this->nmgp_cmp_hidden['ser_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['ser_']);
           $sStyleHidden_ser_ = 'display: none;';
       }
       $bTestReadOnly_ser_ = true;
       $sStyleReadLab_ser_ = 'display: none;';
       $sStyleReadInp_ser_ = '';
       if (isset($this->nmgp_cmp_readonly['ser_']) && $this->nmgp_cmp_readonly['ser_'] == 'on')
       {
           $bTestReadOnly_ser_ = false;
           unset($this->nmgp_cmp_readonly['ser_']);
           $sStyleReadLab_ser_ = '';
           $sStyleReadInp_ser_ = 'display: none;';
       }
       $this->dsctosiniva_ = $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['dsctosiniva_']; 
       $dsctosiniva_ = $this->dsctosiniva_; 
       if (!isset($this->nmgp_cmp_hidden['dsctosiniva_']))
       {
           $this->nmgp_cmp_hidden['dsctosiniva_'] = 'off';
       }
       $sStyleHidden_dsctosiniva_ = '';
       if (isset($sCheckRead_dsctosiniva_))
       {
           unset($sCheckRead_dsctosiniva_);
       }
       if (isset($this->nmgp_cmp_readonly['dsctosiniva_']))
       {
           $sCheckRead_dsctosiniva_ = $this->nmgp_cmp_readonly['dsctosiniva_'];
       }
       if (isset($this->nmgp_cmp_hidden['dsctosiniva_']) && $this->nmgp_cmp_hidden['dsctosiniva_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['dsctosiniva_']);
           $sStyleHidden_dsctosiniva_ = 'display: none;';
       }
       $bTestReadOnly_dsctosiniva_ = true;
       $sStyleReadLab_dsctosiniva_ = 'display: none;';
       $sStyleReadInp_dsctosiniva_ = '';
       if (isset($this->nmgp_cmp_readonly['dsctosiniva_']) && $this->nmgp_cmp_readonly['dsctosiniva_'] == 'on')
       {
           $bTestReadOnly_dsctosiniva_ = false;
           unset($this->nmgp_cmp_readonly['dsctosiniva_']);
           $sStyleReadLab_dsctosiniva_ = '';
           $sStyleReadInp_dsctosiniva_ = 'display: none;';
       }
       $this->dscto_por_unidad_ = $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['dscto_por_unidad_']; 
       $dscto_por_unidad_ = $this->dscto_por_unidad_; 
       if (!isset($this->nmgp_cmp_hidden['dscto_por_unidad_']))
       {
           $this->nmgp_cmp_hidden['dscto_por_unidad_'] = 'off';
       }
       $sStyleHidden_dscto_por_unidad_ = '';
       if (isset($sCheckRead_dscto_por_unidad_))
       {
           unset($sCheckRead_dscto_por_unidad_);
       }
       if (isset($this->nmgp_cmp_readonly['dscto_por_unidad_']))
       {
           $sCheckRead_dscto_por_unidad_ = $this->nmgp_cmp_readonly['dscto_por_unidad_'];
       }
       if (isset($this->nmgp_cmp_hidden['dscto_por_unidad_']) && $this->nmgp_cmp_hidden['dscto_por_unidad_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['dscto_por_unidad_']);
           $sStyleHidden_dscto_por_unidad_ = 'display: none;';
       }
       $bTestReadOnly_dscto_por_unidad_ = true;
       $sStyleReadLab_dscto_por_unidad_ = 'display: none;';
       $sStyleReadInp_dscto_por_unidad_ = '';
       if (isset($this->nmgp_cmp_readonly['dscto_por_unidad_']) && $this->nmgp_cmp_readonly['dscto_por_unidad_'] == 'on')
       {
           $bTestReadOnly_dscto_por_unidad_ = false;
           unset($this->nmgp_cmp_readonly['dscto_por_unidad_']);
           $sStyleReadLab_dscto_por_unidad_ = '';
           $sStyleReadInp_dscto_por_unidad_ = 'display: none;';
       }
       $this->grupo_art_ = $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['grupo_art_']; 
       $grupo_art_ = $this->grupo_art_; 
       if (!isset($this->nmgp_cmp_hidden['grupo_art_']))
       {
           $this->nmgp_cmp_hidden['grupo_art_'] = 'off';
       }
       $sStyleHidden_grupo_art_ = '';
       if (isset($sCheckRead_grupo_art_))
       {
           unset($sCheckRead_grupo_art_);
       }
       if (isset($this->nmgp_cmp_readonly['grupo_art_']))
       {
           $sCheckRead_grupo_art_ = $this->nmgp_cmp_readonly['grupo_art_'];
       }
       if (isset($this->nmgp_cmp_hidden['grupo_art_']) && $this->nmgp_cmp_hidden['grupo_art_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['grupo_art_']);
           $sStyleHidden_grupo_art_ = 'display: none;';
       }
       $bTestReadOnly_grupo_art_ = true;
       $sStyleReadLab_grupo_art_ = 'display: none;';
       $sStyleReadInp_grupo_art_ = '';
       if (isset($this->nmgp_cmp_readonly['grupo_art_']) && $this->nmgp_cmp_readonly['grupo_art_'] == 'on')
       {
           $bTestReadOnly_grupo_art_ = false;
           unset($this->nmgp_cmp_readonly['grupo_art_']);
           $sStyleReadLab_grupo_art_ = '';
           $sStyleReadInp_grupo_art_ = 'display: none;';
       }
       $this->impo_valor_ = $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['impo_valor_']; 
       $impo_valor_ = $this->impo_valor_; 
       if (!isset($this->nmgp_cmp_hidden['impo_valor_']))
       {
           $this->nmgp_cmp_hidden['impo_valor_'] = 'off';
       }
       $sStyleHidden_impo_valor_ = '';
       if (isset($sCheckRead_impo_valor_))
       {
           unset($sCheckRead_impo_valor_);
       }
       if (isset($this->nmgp_cmp_readonly['impo_valor_']))
       {
           $sCheckRead_impo_valor_ = $this->nmgp_cmp_readonly['impo_valor_'];
       }
       if (isset($this->nmgp_cmp_hidden['impo_valor_']) && $this->nmgp_cmp_hidden['impo_valor_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['impo_valor_']);
           $sStyleHidden_impo_valor_ = 'display: none;';
       }
       $bTestReadOnly_impo_valor_ = true;
       $sStyleReadLab_impo_valor_ = 'display: none;';
       $sStyleReadInp_impo_valor_ = '';
       if (isset($this->nmgp_cmp_readonly['impo_valor_']) && $this->nmgp_cmp_readonly['impo_valor_'] == 'on')
       {
           $bTestReadOnly_impo_valor_ = false;
           unset($this->nmgp_cmp_readonly['impo_valor_']);
           $sStyleReadLab_impo_valor_ = '';
           $sStyleReadInp_impo_valor_ = 'display: none;';
       }
       $this->impo_valor2_ = $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['impo_valor2_']; 
       $impo_valor2_ = $this->impo_valor2_; 
       if (!isset($this->nmgp_cmp_hidden['impo_valor2_']))
       {
           $this->nmgp_cmp_hidden['impo_valor2_'] = 'off';
       }
       $sStyleHidden_impo_valor2_ = '';
       if (isset($sCheckRead_impo_valor2_))
       {
           unset($sCheckRead_impo_valor2_);
       }
       if (isset($this->nmgp_cmp_readonly['impo_valor2_']))
       {
           $sCheckRead_impo_valor2_ = $this->nmgp_cmp_readonly['impo_valor2_'];
       }
       if (isset($this->nmgp_cmp_hidden['impo_valor2_']) && $this->nmgp_cmp_hidden['impo_valor2_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['impo_valor2_']);
           $sStyleHidden_impo_valor2_ = 'display: none;';
       }
       $bTestReadOnly_impo_valor2_ = true;
       $sStyleReadLab_impo_valor2_ = 'display: none;';
       $sStyleReadInp_impo_valor2_ = '';
       if (isset($this->nmgp_cmp_readonly['impo_valor2_']) && $this->nmgp_cmp_readonly['impo_valor2_'] == 'on')
       {
           $bTestReadOnly_impo_valor2_ = false;
           unset($this->nmgp_cmp_readonly['impo_valor2_']);
           $sStyleReadLab_impo_valor2_ = '';
           $sStyleReadInp_impo_valor2_ = 'display: none;';
       }
       $this->id_art_det_factura_ = $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['id_art_det_factura_']; 
       $id_art_det_factura_ = $this->id_art_det_factura_; 
       if (!isset($this->nmgp_cmp_hidden['id_art_det_factura_']))
       {
           $this->nmgp_cmp_hidden['id_art_det_factura_'] = 'off';
       }
       $sStyleHidden_id_art_det_factura_ = '';
       if (isset($sCheckRead_id_art_det_factura_))
       {
           unset($sCheckRead_id_art_det_factura_);
       }
       if (isset($this->nmgp_cmp_readonly['id_art_det_factura_']))
       {
           $sCheckRead_id_art_det_factura_ = $this->nmgp_cmp_readonly['id_art_det_factura_'];
       }
       if (isset($this->nmgp_cmp_hidden['id_art_det_factura_']) && $this->nmgp_cmp_hidden['id_art_det_factura_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['id_art_det_factura_']);
           $sStyleHidden_id_art_det_factura_ = 'display: none;';
       }
       $bTestReadOnly_id_art_det_factura_ = true;
       $sStyleReadLab_id_art_det_factura_ = 'display: none;';
       $sStyleReadInp_id_art_det_factura_ = '';
       if (isset($this->nmgp_cmp_readonly['id_art_det_factura_']) && $this->nmgp_cmp_readonly['id_art_det_factura_'] == 'on')
       {
           $bTestReadOnly_id_art_det_factura_ = false;
           unset($this->nmgp_cmp_readonly['id_art_det_factura_']);
           $sStyleReadLab_id_art_det_factura_ = '';
           $sStyleReadInp_id_art_det_factura_ = 'display: none;';
       }
       $this->basepor_ = $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['basepor_']; 
       $basepor_ = $this->basepor_; 
       if (!isset($this->nmgp_cmp_hidden['basepor_']))
       {
           $this->nmgp_cmp_hidden['basepor_'] = 'off';
       }
       $sStyleHidden_basepor_ = '';
       if (isset($sCheckRead_basepor_))
       {
           unset($sCheckRead_basepor_);
       }
       if (isset($this->nmgp_cmp_readonly['basepor_']))
       {
           $sCheckRead_basepor_ = $this->nmgp_cmp_readonly['basepor_'];
       }
       if (isset($this->nmgp_cmp_hidden['basepor_']) && $this->nmgp_cmp_hidden['basepor_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['basepor_']);
           $sStyleHidden_basepor_ = 'display: none;';
       }
       $bTestReadOnly_basepor_ = true;
       $sStyleReadLab_basepor_ = 'display: none;';
       $sStyleReadInp_basepor_ = '';
       if (isset($this->nmgp_cmp_readonly['basepor_']) && $this->nmgp_cmp_readonly['basepor_'] == 'on')
       {
           $bTestReadOnly_basepor_ = false;
           unset($this->nmgp_cmp_readonly['basepor_']);
           $sStyleReadLab_basepor_ = '';
           $sStyleReadInp_basepor_ = 'display: none;';
       }
       $this->utiva_ = $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['utiva_']; 
       $utiva_ = $this->utiva_; 
       if (!isset($this->nmgp_cmp_hidden['utiva_']))
       {
           $this->nmgp_cmp_hidden['utiva_'] = 'off';
       }
       $sStyleHidden_utiva_ = '';
       if (isset($sCheckRead_utiva_))
       {
           unset($sCheckRead_utiva_);
       }
       if (isset($this->nmgp_cmp_readonly['utiva_']))
       {
           $sCheckRead_utiva_ = $this->nmgp_cmp_readonly['utiva_'];
       }
       if (isset($this->nmgp_cmp_hidden['utiva_']) && $this->nmgp_cmp_hidden['utiva_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['utiva_']);
           $sStyleHidden_utiva_ = 'display: none;';
       }
       $bTestReadOnly_utiva_ = true;
       $sStyleReadLab_utiva_ = 'display: none;';
       $sStyleReadInp_utiva_ = '';
       if (isset($this->nmgp_cmp_readonly['utiva_']) && $this->nmgp_cmp_readonly['utiva_'] == 'on')
       {
           $bTestReadOnly_utiva_ = false;
           unset($this->nmgp_cmp_readonly['utiva_']);
           $sStyleReadLab_utiva_ = '';
           $sStyleReadInp_utiva_ = 'display: none;';
       }
       $this->gratis_ = $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['gratis_']; 
       $gratis_ = $this->gratis_; 
       if (!isset($this->nmgp_cmp_hidden['gratis_']))
       {
           $this->nmgp_cmp_hidden['gratis_'] = 'off';
       }
       $sStyleHidden_gratis_ = '';
       if (isset($sCheckRead_gratis_))
       {
           unset($sCheckRead_gratis_);
       }
       if (isset($this->nmgp_cmp_readonly['gratis_']))
       {
           $sCheckRead_gratis_ = $this->nmgp_cmp_readonly['gratis_'];
       }
       if (isset($this->nmgp_cmp_hidden['gratis_']) && $this->nmgp_cmp_hidden['gratis_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['gratis_']);
           $sStyleHidden_gratis_ = 'display: none;';
       }
       $bTestReadOnly_gratis_ = true;
       $sStyleReadLab_gratis_ = 'display: none;';
       $sStyleReadInp_gratis_ = '';
       if (isset($this->nmgp_cmp_readonly['gratis_']) && $this->nmgp_cmp_readonly['gratis_'] == 'on')
       {
           $bTestReadOnly_gratis_ = false;
           unset($this->nmgp_cmp_readonly['gratis_']);
           $sStyleReadLab_gratis_ = '';
           $sStyleReadInp_gratis_ = 'display: none;';
       }
       $this->ivaobs_ = $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['ivaobs_']; 
       $ivaobs_ = $this->ivaobs_; 
       if (!isset($this->nmgp_cmp_hidden['ivaobs_']))
       {
           $this->nmgp_cmp_hidden['ivaobs_'] = 'off';
       }
       $sStyleHidden_ivaobs_ = '';
       if (isset($sCheckRead_ivaobs_))
       {
           unset($sCheckRead_ivaobs_);
       }
       if (isset($this->nmgp_cmp_readonly['ivaobs_']))
       {
           $sCheckRead_ivaobs_ = $this->nmgp_cmp_readonly['ivaobs_'];
       }
       if (isset($this->nmgp_cmp_hidden['ivaobs_']) && $this->nmgp_cmp_hidden['ivaobs_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['ivaobs_']);
           $sStyleHidden_ivaobs_ = 'display: none;';
       }
       $bTestReadOnly_ivaobs_ = true;
       $sStyleReadLab_ivaobs_ = 'display: none;';
       $sStyleReadInp_ivaobs_ = '';
       if (isset($this->nmgp_cmp_readonly['ivaobs_']) && $this->nmgp_cmp_readonly['ivaobs_'] == 'on')
       {
           $bTestReadOnly_ivaobs_ = false;
           unset($this->nmgp_cmp_readonly['ivaobs_']);
           $sStyleReadLab_ivaobs_ = '';
           $sStyleReadInp_ivaobs_ = 'display: none;';
       }
       $this->incobs_ = $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['incobs_']; 
       $incobs_ = $this->incobs_; 
       if (!isset($this->nmgp_cmp_hidden['incobs_']))
       {
           $this->nmgp_cmp_hidden['incobs_'] = 'off';
       }
       $sStyleHidden_incobs_ = '';
       if (isset($sCheckRead_incobs_))
       {
           unset($sCheckRead_incobs_);
       }
       if (isset($this->nmgp_cmp_readonly['incobs_']))
       {
           $sCheckRead_incobs_ = $this->nmgp_cmp_readonly['incobs_'];
       }
       if (isset($this->nmgp_cmp_hidden['incobs_']) && $this->nmgp_cmp_hidden['incobs_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['incobs_']);
           $sStyleHidden_incobs_ = 'display: none;';
       }
       $bTestReadOnly_incobs_ = true;
       $sStyleReadLab_incobs_ = 'display: none;';
       $sStyleReadInp_incobs_ = '';
       if (isset($this->nmgp_cmp_readonly['incobs_']) && $this->nmgp_cmp_readonly['incobs_'] == 'on')
       {
           $bTestReadOnly_incobs_ = false;
           unset($this->nmgp_cmp_readonly['incobs_']);
           $sStyleReadLab_incobs_ = '';
           $sStyleReadInp_incobs_ = 'display: none;';
       }
       $this->otrobs_ = $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['otrobs_']; 
       $otrobs_ = $this->otrobs_; 
       if (!isset($this->nmgp_cmp_hidden['otrobs_']))
       {
           $this->nmgp_cmp_hidden['otrobs_'] = 'off';
       }
       $sStyleHidden_otrobs_ = '';
       if (isset($sCheckRead_otrobs_))
       {
           unset($sCheckRead_otrobs_);
       }
       if (isset($this->nmgp_cmp_readonly['otrobs_']))
       {
           $sCheckRead_otrobs_ = $this->nmgp_cmp_readonly['otrobs_'];
       }
       if (isset($this->nmgp_cmp_hidden['otrobs_']) && $this->nmgp_cmp_hidden['otrobs_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['otrobs_']);
           $sStyleHidden_otrobs_ = 'display: none;';
       }
       $bTestReadOnly_otrobs_ = true;
       $sStyleReadLab_otrobs_ = 'display: none;';
       $sStyleReadInp_otrobs_ = '';
       if (isset($this->nmgp_cmp_readonly['otrobs_']) && $this->nmgp_cmp_readonly['otrobs_'] == 'on')
       {
           $bTestReadOnly_otrobs_ = false;
           unset($this->nmgp_cmp_readonly['otrobs_']);
           $sStyleReadLab_otrobs_ = '';
           $sStyleReadInp_otrobs_ = 'display: none;';
       }
       $this->pre_real_ = $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['pre_real_']; 
       $pre_real_ = $this->pre_real_; 
       if (!isset($this->nmgp_cmp_hidden['pre_real_']))
       {
           $this->nmgp_cmp_hidden['pre_real_'] = 'off';
       }
       $sStyleHidden_pre_real_ = '';
       if (isset($sCheckRead_pre_real_))
       {
           unset($sCheckRead_pre_real_);
       }
       if (isset($this->nmgp_cmp_readonly['pre_real_']))
       {
           $sCheckRead_pre_real_ = $this->nmgp_cmp_readonly['pre_real_'];
       }
       if (isset($this->nmgp_cmp_hidden['pre_real_']) && $this->nmgp_cmp_hidden['pre_real_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['pre_real_']);
           $sStyleHidden_pre_real_ = 'display: none;';
       }
       $bTestReadOnly_pre_real_ = true;
       $sStyleReadLab_pre_real_ = 'display: none;';
       $sStyleReadInp_pre_real_ = '';
       if (isset($this->nmgp_cmp_readonly['pre_real_']) && $this->nmgp_cmp_readonly['pre_real_'] == 'on')
       {
           $bTestReadOnly_pre_real_ = false;
           unset($this->nmgp_cmp_readonly['pre_real_']);
           $sStyleReadLab_pre_real_ = '';
           $sStyleReadInp_pre_real_ = 'display: none;';
       }

       $nm_cor_fun_vert = (isset($nm_cor_fun_vert) && $nm_cor_fun_vert == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
       $nm_img_fun_cel  = (isset($nm_img_fun_cel)  && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);

       $sHideNewLine = '';
?>   
   <tr id="idVertRow<?php echo $sc_seq_vert; ?>"<?php echo $sHideNewLine; ?>>


   
    <TD class="scFormDataOddMult"  id="hidden_field_data_sc_seq<?php echo $sc_seq_vert; ?>" > <?php echo $sc_seq_vert; ?> </TD>
   
   <?php if (!$this->Embutida_form && $this->nmgp_opcao != "novo" && $this->nmgp_botoes['delete'] == "on") {?>
    <TD class="scFormDataOddMult" > 
<input type="checkbox" name="sc_check_vert[<?php echo $sc_seq_vert ?>]" value="<?php echo $sc_seq_vert . "\""; if (in_array($sc_seq_vert, $sc_check_excl)) { echo " checked";} ?> onclick="if (this.checked) {sc_quant_excl++; } else {sc_quant_excl--; }" class="sc-js-input" alt="{type: 'checkbox', enterTab: true}"> </TD>
   <?php }?>
   <?php if (!$this->Embutida_form && $this->nmgp_opcao == "novo") {?>
    <TD class="scFormDataOddMult" > 
<input type="checkbox" name="sc_check_vert[<?php echo $sc_seq_vert ?>]" value="<?php echo $sc_seq_vert . "\"" ; if (in_array($sc_seq_vert, $sc_check_incl) || !empty($this->nm_todas_criticas)) { echo " checked ";} ?> class="sc-js-input" alt="{type: 'checkbox', enterTab: true}"> </TD>
   <?php }?>
   <?php if ($this->Embutida_form) {?>
    <TD class="scFormDataOddMult"  id="hidden_field_data_sc_actions<?php echo $sc_seq_vert; ?>" NOWRAP> <?php if ($this->nmgp_opcao != "novo") {
    if ($this->nmgp_botoes['delete'] == "off") {
        $sDisplayDelete = 'display: none';
    }
    else {
        $sDisplayDelete = '';
    }
?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_excluir", "nm_atualiza_line('excluir', " . $sc_seq_vert . ")", "nm_atualiza_line('excluir', " . $sc_seq_vert . ")", "sc_exc_line_" . $sc_seq_vert . "", "", "", "" . $sDisplayDelete. "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php }?>

<?php
if ($this->nmgp_opcao != "novo") {
    if ($this->nmgp_botoes['update'] == "off") {
        $sDisplayUpdate = 'display: none';
    }
    else {
        $sDisplayUpdate = '';
    }
    if ($this->Embutida_ronly) {
?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_edit", "mdOpenLine(" . $sc_seq_vert . ")", "mdOpenLine(" . $sc_seq_vert . ")", "sc_open_line_" . $sc_seq_vert . "", "", "", "" . $sDisplayUpdate. "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php
        $sButDisp = 'display: none';
    }
    else
    {
        $sButDisp = $sDisplayUpdate;
    }
?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_alterar", "findPos(this); nm_atualiza_line('alterar', " . $sc_seq_vert . ")", "findPos(this); nm_atualiza_line('alterar', " . $sc_seq_vert . ")", "sc_upd_line_" . $sc_seq_vert . "", "", "", "" . $sButDisp. "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php
}
?>

<?php if ($this->nmgp_botoes['insert'] == "on" && $this->nmgp_opcao == "novo") {?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_incluir", "findPos(this); nm_atualiza_line('incluir', " . $sc_seq_vert . ")", "findPos(this); nm_atualiza_line('incluir', " . $sc_seq_vert . ")", "sc_ins_line_" . $sc_seq_vert . "", "", "", "display: ''", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php if ($this->nmgp_botoes['delete'] == "on") {?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_excluir", "nm_atualiza_line('excluir', " . $sc_seq_vert . ")", "nm_atualiza_line('excluir', " . $sc_seq_vert . ")", "sc_exc_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php }?>

<?php if ($Line_Add && $this->Embutida_ronly) {?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_edit", "mdOpenLine(" . $sc_seq_vert . ")", "mdOpenLine(" . $sc_seq_vert . ")", "sc_open_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php }?>

<?php if ($this->nmgp_botoes['update'] == "on") {?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_alterar", "findPos(this); nm_atualiza_line('alterar', " . $sc_seq_vert . ")", "findPos(this); nm_atualiza_line('alterar', " . $sc_seq_vert . ")", "sc_upd_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php }?>
<?php }?>
<?php if ($this->nmgp_botoes['insert'] == "on") {?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_novo", "do_ajax_form_devolucion_venta_detalle_add_new_line(" . $sc_seq_vert . ")", "do_ajax_form_devolucion_venta_detalle_add_new_line(" . $sc_seq_vert . ")", "sc_new_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php }?>
<?php
  $Style_add_line = (!$Line_Add) ? "display: none" : "";
?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_cancelar", "do_ajax_form_devolucion_venta_detalle_cancel_insert(" . $sc_seq_vert . ")", "do_ajax_form_devolucion_venta_detalle_cancel_insert(" . $sc_seq_vert . ")", "sc_canceli_line_" . $sc_seq_vert . "", "", "", "" . $Style_add_line . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_cancelar", "do_ajax_form_devolucion_venta_detalle_cancel_update(" . $sc_seq_vert . ")", "do_ajax_form_devolucion_venta_detalle_cancel_update(" . $sc_seq_vert . ")", "sc_cancelu_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 </TD>
   <?php }?>
   <?php if (isset($this->nmgp_cmp_hidden['refe_']) && $this->nmgp_cmp_hidden['refe_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="refe_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($refe_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_refe__line" id="hidden_field_data_refe_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_refe_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_refe__line" style="vertical-align: top;padding: 0px"><input type="hidden" name="refe_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($refe_); ?>"><span id="id_ajax_label_refe_<?php echo $sc_seq_vert; ?>"><?php echo nl2br($refe_); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_refe_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_refe_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['nombre_']) && $this->nmgp_cmp_hidden['nombre_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="nombre_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($nombre_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_nombre__line" id="hidden_field_data_nombre_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_nombre_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_nombre__line" style="vertical-align: top;padding: 0px"><input type="hidden" name="nombre_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($nombre_); ?>"><span id="id_ajax_label_nombre_<?php echo $sc_seq_vert; ?>"><?php echo nl2br($nombre_); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_nombre_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_nombre_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['precio_venta_']) && $this->nmgp_cmp_hidden['precio_venta_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="precio_venta_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($precio_venta_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_precio_venta__line" id="hidden_field_data_precio_venta_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_precio_venta_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%;float:right"><tr><td  class="scFormDataFontOddMult css_precio_venta__line" style="vertical-align: top;padding: 0px"><input type="hidden" name="precio_venta_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($precio_venta_); ?>"><span id="id_ajax_label_precio_venta_<?php echo $sc_seq_vert; ?>"><?php echo nl2br($precio_venta_); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_precio_venta_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_precio_venta_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['cant_']) && $this->nmgp_cmp_hidden['cant_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cant_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cant_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_cant__line" id="hidden_field_data_cant_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_cant_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_cant__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_cant_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cant_"]) &&  $this->nmgp_cmp_readonly["cant_"] == "on") { 

 ?>
<input type="hidden" name="cant_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cant_) . "\">" . $cant_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_cant_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-cant_<?php echo $sc_seq_vert ?> css_cant__line" style="<?php echo $sStyleReadLab_cant_; ?>"><?php echo $this->form_format_readonly("cant_", $this->form_encode_input($this->cant_)); ?></span><span id="id_read_off_cant_<?php echo $sc_seq_vert ?>" class="css_read_off_cant_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cant_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_cant__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_cant_<?php echo $sc_seq_vert ?>" type=text name="cant_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cant_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=5"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 3, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['cant_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cant_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cant_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cant_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cant_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cant_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['dscto_apli_']) && $this->nmgp_cmp_hidden['dscto_apli_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="dscto_apli_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($dscto_apli_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_dscto_apli__line" id="hidden_field_data_dscto_apli_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_dscto_apli_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%;float:right"><tr><td  class="scFormDataFontOddMult css_dscto_apli__line" style="vertical-align: top;padding: 0px"><input type="hidden" name="dscto_apli_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($dscto_apli_); ?>"><span id="id_ajax_label_dscto_apli_<?php echo $sc_seq_vert; ?>"><?php echo nl2br($dscto_apli_); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_dscto_apli_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_dscto_apli_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['iva_valor_']) && $this->nmgp_cmp_hidden['iva_valor_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="iva_valor_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($iva_valor_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_iva_valor__line" id="hidden_field_data_iva_valor_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_iva_valor_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%;float:right"><tr><td  class="scFormDataFontOddMult css_iva_valor__line" style="vertical-align: top;padding: 0px"><input type="hidden" name="iva_valor_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($iva_valor_); ?>"><span id="id_ajax_label_iva_valor_<?php echo $sc_seq_vert; ?>"><?php echo nl2br($iva_valor_); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_iva_valor_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_iva_valor_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['preciofinal_']) && $this->nmgp_cmp_hidden['preciofinal_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="preciofinal_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($preciofinal_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_preciofinal__line" id="hidden_field_data_preciofinal_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_preciofinal_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%;float:right"><tr><td  class="scFormDataFontOddMult css_preciofinal__line" style="vertical-align: top;padding: 0px"><input type="hidden" name="preciofinal_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($preciofinal_); ?>"><span id="id_ajax_label_preciofinal_<?php echo $sc_seq_vert; ?>"><?php echo nl2br($preciofinal_); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_preciofinal_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_preciofinal_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['articulo_']) && $this->nmgp_cmp_hidden['articulo_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="articulo_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($articulo_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_articulo__line" id="hidden_field_data_articulo_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_articulo_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_articulo__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_articulo_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["articulo_"]) &&  $this->nmgp_cmp_readonly["articulo_"] == "on") { 

 ?>
<input type="hidden" name="articulo_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($articulo_) . "\">" . $articulo_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_articulo_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-articulo_<?php echo $sc_seq_vert ?> css_articulo__line" style="<?php echo $sStyleReadLab_articulo_; ?>"><?php echo $this->form_format_readonly("articulo_", $this->form_encode_input($this->articulo_)); ?></span><span id="id_read_off_articulo_<?php echo $sc_seq_vert ?>" class="css_read_off_articulo_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_articulo_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_articulo__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_articulo_<?php echo $sc_seq_vert ?>" type=text name="articulo_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($articulo_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['articulo_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['articulo_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['articulo_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_articulo_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_articulo_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['id_devolucion_']) && $this->nmgp_cmp_hidden['id_devolucion_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="id_devolucion_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($id_devolucion_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_id_devolucion__line" id="hidden_field_data_id_devolucion_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_id_devolucion_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_id_devolucion__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_id_devolucion_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["id_devolucion_"]) &&  $this->nmgp_cmp_readonly["id_devolucion_"] == "on") { 

 ?>
<input type="hidden" name="id_devolucion_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($id_devolucion_) . "\">" . $id_devolucion_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_id_devolucion_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-id_devolucion_<?php echo $sc_seq_vert ?> css_id_devolucion__line" style="<?php echo $sStyleReadLab_id_devolucion_; ?>"><?php echo $this->form_format_readonly("id_devolucion_", $this->form_encode_input($this->id_devolucion_)); ?></span><span id="id_read_off_id_devolucion_<?php echo $sc_seq_vert ?>" class="css_read_off_id_devolucion_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_id_devolucion_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_id_devolucion__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_id_devolucion_<?php echo $sc_seq_vert ?>" type=text name="id_devolucion_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($id_devolucion_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['id_devolucion_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['id_devolucion_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['id_devolucion_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_id_devolucion_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_id_devolucion_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['cant_vendida_']) && $this->nmgp_cmp_hidden['cant_vendida_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cant_vendida_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cant_vendida_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_cant_vendida__line" id="hidden_field_data_cant_vendida_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_cant_vendida_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_cant_vendida__line" style="vertical-align: top;padding: 0px"><input type="hidden" name="cant_vendida_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cant_vendida_); ?>"><span id="id_ajax_label_cant_vendida_<?php echo $sc_seq_vert; ?>"><?php echo nl2br($cant_vendida_); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cant_vendida_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cant_vendida_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['codigo_barra_']) && $this->nmgp_cmp_hidden['codigo_barra_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="codigo_barra_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($codigo_barra_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_codigo_barra__line" id="hidden_field_data_codigo_barra_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_codigo_barra_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_codigo_barra__line" style="vertical-align: top;padding: 0px"><input type="hidden" name="codigo_barra_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($codigo_barra_); ?>"><span id="id_ajax_label_codigo_barra_<?php echo $sc_seq_vert; ?>"><?php echo nl2br($codigo_barra_); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_codigo_barra_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_codigo_barra_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['ser_']) && $this->nmgp_cmp_hidden['ser_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ser_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($ser_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_ser__line" id="hidden_field_data_ser_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_ser_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_ser__line" style="vertical-align: top;padding: 0px"><?php
          if (!is_file($this->Ini->root  . $this->Ini->path_imag_cab . "/scriptcase__NM__ico__NM__barcode_16.png"))
          { 
              $ser_ = "&nbsp;" ;  
          } 
          else 
          { 
              if ($this->Ini->Export_img_zip) {
                  $this->Ini->Img_export_zip[] = $this->Ini->root . $this->Ini->path_imag_cab . "/scriptcase__NM__ico__NM__barcode_16.png";
                  $ser_ = "<img border=\"0\" src=\"scriptcase__NM__ico__NM__barcode_16.png\"/>" ; 
              }
              else {
                  $ser_ = "<img border=\"0\" src=\"" . $this->Ini->path_imag_cab . "/scriptcase__NM__ico__NM__barcode_16.png\"/>" ; 
              }
          } 
?>
<span id="id_imghtml_ser_<?php echo $sc_seq_vert; ?>"><a href="javascript:nm_gp_submit('<?php echo $this->Ini->link_form_cod_barr_devueltos_edit . "', '$this->nm_location', 'ingdevolucion*scin" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_form'][$sc_seq_vert]['id_devolucion_'] . "*scoutingreart*scin" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_form'][$sc_seq_vert]['articulo_'] . "*scoutNM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scoutNMSC_modal*scinok*scoutsc_redir_atualiz*scinok*scoutsc_redir_insert*scinok*scout', '', 'modal', '600', '630', 'form_cod_barr_devueltos')\"><font color=\"" . $this->Ini->cor_link_dados . "\">" . $ser_ ; ?></font></a></span>
<?php if ($bTestReadOnly_ser_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ser_"]) &&  $this->nmgp_cmp_readonly["ser_"] == "on") { 

 ?>
<input type="hidden" name="ser_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($ser_) . "\">" . $ser_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_ser_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-ser_<?php echo $sc_seq_vert ?> css_ser__line" style="<?php echo $sStyleReadLab_ser_; ?>"><?php echo $this->form_format_readonly("ser_", $this->form_encode_input($this->ser_)); ?></span><span id="id_read_off_ser_<?php echo $sc_seq_vert ?>" class="css_read_off_ser_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_ser_; ?>"></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ser_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ser_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['dsctosiniva_']) && $this->nmgp_cmp_hidden['dsctosiniva_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="dsctosiniva_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($dsctosiniva_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_dsctosiniva__line" id="hidden_field_data_dsctosiniva_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_dsctosiniva_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_dsctosiniva__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_dsctosiniva_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["dsctosiniva_"]) &&  $this->nmgp_cmp_readonly["dsctosiniva_"] == "on") { 

 ?>
<input type="hidden" name="dsctosiniva_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($dsctosiniva_) . "\">" . $dsctosiniva_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_dsctosiniva_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-dsctosiniva_<?php echo $sc_seq_vert ?> css_dsctosiniva__line" style="<?php echo $sStyleReadLab_dsctosiniva_; ?>"><?php echo $this->form_format_readonly("dsctosiniva_", $this->form_encode_input($this->dsctosiniva_)); ?></span><span id="id_read_off_dsctosiniva_<?php echo $sc_seq_vert ?>" class="css_read_off_dsctosiniva_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_dsctosiniva_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_dsctosiniva__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_dsctosiniva_<?php echo $sc_seq_vert ?>" type=text name="dsctosiniva_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($dsctosiniva_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['dsctosiniva_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['dsctosiniva_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['dsctosiniva_']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['dsctosiniva_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_dsctosiniva_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_dsctosiniva_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['dscto_por_unidad_']) && $this->nmgp_cmp_hidden['dscto_por_unidad_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="dscto_por_unidad_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($dscto_por_unidad_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_dscto_por_unidad__line" id="hidden_field_data_dscto_por_unidad_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_dscto_por_unidad_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_dscto_por_unidad__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_dscto_por_unidad_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["dscto_por_unidad_"]) &&  $this->nmgp_cmp_readonly["dscto_por_unidad_"] == "on") { 

 ?>
<input type="hidden" name="dscto_por_unidad_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($dscto_por_unidad_) . "\">" . $dscto_por_unidad_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_dscto_por_unidad_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-dscto_por_unidad_<?php echo $sc_seq_vert ?> css_dscto_por_unidad__line" style="<?php echo $sStyleReadLab_dscto_por_unidad_; ?>"><?php echo $this->form_format_readonly("dscto_por_unidad_", $this->form_encode_input($this->dscto_por_unidad_)); ?></span><span id="id_read_off_dscto_por_unidad_<?php echo $sc_seq_vert ?>" class="css_read_off_dscto_por_unidad_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_dscto_por_unidad_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_dscto_por_unidad__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_dscto_por_unidad_<?php echo $sc_seq_vert ?>" type=text name="dscto_por_unidad_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($dscto_por_unidad_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['dscto_por_unidad_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['dscto_por_unidad_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['dscto_por_unidad_']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['dscto_por_unidad_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_dscto_por_unidad_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_dscto_por_unidad_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['grupo_art_']) && $this->nmgp_cmp_hidden['grupo_art_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="grupo_art_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($grupo_art_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_grupo_art__line" id="hidden_field_data_grupo_art_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_grupo_art_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_grupo_art__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_grupo_art_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["grupo_art_"]) &&  $this->nmgp_cmp_readonly["grupo_art_"] == "on") { 

 ?>
<input type="hidden" name="grupo_art_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($grupo_art_) . "\">" . $grupo_art_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_grupo_art_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-grupo_art_<?php echo $sc_seq_vert ?> css_grupo_art__line" style="<?php echo $sStyleReadLab_grupo_art_; ?>"><?php echo $this->form_format_readonly("grupo_art_", $this->form_encode_input($this->grupo_art_)); ?></span><span id="id_read_off_grupo_art_<?php echo $sc_seq_vert ?>" class="css_read_off_grupo_art_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_grupo_art_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_grupo_art__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_grupo_art_<?php echo $sc_seq_vert ?>" type=text name="grupo_art_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($grupo_art_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['grupo_art_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['grupo_art_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['grupo_art_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_grupo_art_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_grupo_art_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['impo_valor_']) && $this->nmgp_cmp_hidden['impo_valor_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="impo_valor_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($impo_valor_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_impo_valor__line" id="hidden_field_data_impo_valor_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_impo_valor_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_impo_valor__line" style="vertical-align: top;padding: 0px"><input type="hidden" name="impo_valor_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($impo_valor_); ?>"><span id="id_ajax_label_impo_valor_<?php echo $sc_seq_vert; ?>"><?php echo nl2br($impo_valor_); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_impo_valor_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_impo_valor_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['impo_valor2_']) && $this->nmgp_cmp_hidden['impo_valor2_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="impo_valor2_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($impo_valor2_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_impo_valor2__line" id="hidden_field_data_impo_valor2_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_impo_valor2_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_impo_valor2__line" style="vertical-align: top;padding: 0px"><input type="hidden" name="impo_valor2_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($impo_valor2_); ?>"><span id="id_ajax_label_impo_valor2_<?php echo $sc_seq_vert; ?>"><?php echo nl2br($impo_valor2_); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_impo_valor2_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_impo_valor2_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['id_art_det_factura_']) && $this->nmgp_cmp_hidden['id_art_det_factura_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="id_art_det_factura_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($id_art_det_factura_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_id_art_det_factura__line" id="hidden_field_data_id_art_det_factura_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_id_art_det_factura_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_id_art_det_factura__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_id_art_det_factura_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["id_art_det_factura_"]) &&  $this->nmgp_cmp_readonly["id_art_det_factura_"] == "on") { 

 ?>
<input type="hidden" name="id_art_det_factura_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($id_art_det_factura_) . "\">" . $id_art_det_factura_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_id_art_det_factura_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-id_art_det_factura_<?php echo $sc_seq_vert ?> css_id_art_det_factura__line" style="<?php echo $sStyleReadLab_id_art_det_factura_; ?>"><?php echo $this->form_format_readonly("id_art_det_factura_", $this->form_encode_input($this->id_art_det_factura_)); ?></span><span id="id_read_off_id_art_det_factura_<?php echo $sc_seq_vert ?>" class="css_read_off_id_art_det_factura_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_id_art_det_factura_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_id_art_det_factura__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_id_art_det_factura_<?php echo $sc_seq_vert ?>" type=text name="id_art_det_factura_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($id_art_det_factura_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['id_art_det_factura_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['id_art_det_factura_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['id_art_det_factura_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_id_art_det_factura_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_id_art_det_factura_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['basepor_']) && $this->nmgp_cmp_hidden['basepor_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="basepor_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($basepor_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_basepor__line" id="hidden_field_data_basepor_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_basepor_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_basepor__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_basepor_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["basepor_"]) &&  $this->nmgp_cmp_readonly["basepor_"] == "on") { 

 ?>
<input type="hidden" name="basepor_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($basepor_) . "\">" . $basepor_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_basepor_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-basepor_<?php echo $sc_seq_vert ?> css_basepor__line" style="<?php echo $sStyleReadLab_basepor_; ?>"><?php echo $this->form_format_readonly("basepor_", $this->form_encode_input($this->basepor_)); ?></span><span id="id_read_off_basepor_<?php echo $sc_seq_vert ?>" class="css_read_off_basepor_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_basepor_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_basepor__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_basepor_<?php echo $sc_seq_vert ?>" type=text name="basepor_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($basepor_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['basepor_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['basepor_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['basepor_']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['basepor_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_basepor_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_basepor_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['utiva_']) && $this->nmgp_cmp_hidden['utiva_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="utiva_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($utiva_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_utiva__line" id="hidden_field_data_utiva_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_utiva_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_utiva__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_utiva_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["utiva_"]) &&  $this->nmgp_cmp_readonly["utiva_"] == "on") { 

 ?>
<input type="hidden" name="utiva_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($utiva_) . "\">" . $utiva_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_utiva_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-utiva_<?php echo $sc_seq_vert ?> css_utiva__line" style="<?php echo $sStyleReadLab_utiva_; ?>"><?php echo $this->form_format_readonly("utiva_", $this->form_encode_input($this->utiva_)); ?></span><span id="id_read_off_utiva_<?php echo $sc_seq_vert ?>" class="css_read_off_utiva_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_utiva_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_utiva__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_utiva_<?php echo $sc_seq_vert ?>" type=text name="utiva_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($utiva_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['utiva_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['utiva_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['utiva_']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['utiva_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_utiva_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_utiva_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['gratis_']) && $this->nmgp_cmp_hidden['gratis_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="gratis_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($gratis_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_gratis__line" id="hidden_field_data_gratis_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_gratis_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_gratis__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_gratis_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["gratis_"]) &&  $this->nmgp_cmp_readonly["gratis_"] == "on") { 

 ?>
<input type="hidden" name="gratis_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($gratis_) . "\">" . $gratis_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_gratis_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-gratis_<?php echo $sc_seq_vert ?> css_gratis__line" style="<?php echo $sStyleReadLab_gratis_; ?>"><?php echo $this->form_format_readonly("gratis_", $this->form_encode_input($this->gratis_)); ?></span><span id="id_read_off_gratis_<?php echo $sc_seq_vert ?>" class="css_read_off_gratis_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_gratis_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_gratis__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_gratis_<?php echo $sc_seq_vert ?>" type=text name="gratis_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($gratis_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=3"; } ?> alt="{datatype: 'integer', maxLength: 3, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['gratis_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['gratis_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['gratis_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_gratis_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_gratis_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['ivaobs_']) && $this->nmgp_cmp_hidden['ivaobs_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ivaobs_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($ivaobs_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_ivaobs__line" id="hidden_field_data_ivaobs_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_ivaobs_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_ivaobs__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_ivaobs_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ivaobs_"]) &&  $this->nmgp_cmp_readonly["ivaobs_"] == "on") { 

 ?>
<input type="hidden" name="ivaobs_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($ivaobs_) . "\">" . $ivaobs_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_ivaobs_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-ivaobs_<?php echo $sc_seq_vert ?> css_ivaobs__line" style="<?php echo $sStyleReadLab_ivaobs_; ?>"><?php echo $this->form_format_readonly("ivaobs_", $this->form_encode_input($this->ivaobs_)); ?></span><span id="id_read_off_ivaobs_<?php echo $sc_seq_vert ?>" class="css_read_off_ivaobs_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_ivaobs_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_ivaobs__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_ivaobs_<?php echo $sc_seq_vert ?>" type=text name="ivaobs_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($ivaobs_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 20, precision: 6, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['ivaobs_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['ivaobs_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['ivaobs_']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['ivaobs_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ivaobs_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ivaobs_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['incobs_']) && $this->nmgp_cmp_hidden['incobs_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="incobs_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($incobs_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_incobs__line" id="hidden_field_data_incobs_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_incobs_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_incobs__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_incobs_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["incobs_"]) &&  $this->nmgp_cmp_readonly["incobs_"] == "on") { 

 ?>
<input type="hidden" name="incobs_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($incobs_) . "\">" . $incobs_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_incobs_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-incobs_<?php echo $sc_seq_vert ?> css_incobs__line" style="<?php echo $sStyleReadLab_incobs_; ?>"><?php echo $this->form_format_readonly("incobs_", $this->form_encode_input($this->incobs_)); ?></span><span id="id_read_off_incobs_<?php echo $sc_seq_vert ?>" class="css_read_off_incobs_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_incobs_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_incobs__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_incobs_<?php echo $sc_seq_vert ?>" type=text name="incobs_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($incobs_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 20, precision: 6, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['incobs_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['incobs_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['incobs_']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['incobs_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_incobs_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_incobs_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['otrobs_']) && $this->nmgp_cmp_hidden['otrobs_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="otrobs_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($otrobs_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_otrobs__line" id="hidden_field_data_otrobs_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_otrobs_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_otrobs__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_otrobs_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["otrobs_"]) &&  $this->nmgp_cmp_readonly["otrobs_"] == "on") { 

 ?>
<input type="hidden" name="otrobs_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($otrobs_) . "\">" . $otrobs_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_otrobs_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-otrobs_<?php echo $sc_seq_vert ?> css_otrobs__line" style="<?php echo $sStyleReadLab_otrobs_; ?>"><?php echo $this->form_format_readonly("otrobs_", $this->form_encode_input($this->otrobs_)); ?></span><span id="id_read_off_otrobs_<?php echo $sc_seq_vert ?>" class="css_read_off_otrobs_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_otrobs_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_otrobs__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_otrobs_<?php echo $sc_seq_vert ?>" type=text name="otrobs_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($otrobs_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 20, precision: 6, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['otrobs_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['otrobs_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['otrobs_']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['otrobs_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_otrobs_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_otrobs_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['pre_real_']) && $this->nmgp_cmp_hidden['pre_real_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="pre_real_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($pre_real_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_pre_real__line" id="hidden_field_data_pre_real_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_pre_real_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_pre_real__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_pre_real_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["pre_real_"]) &&  $this->nmgp_cmp_readonly["pre_real_"] == "on") { 

 ?>
<input type="hidden" name="pre_real_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($pre_real_) . "\">" . $pre_real_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_pre_real_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-pre_real_<?php echo $sc_seq_vert ?> css_pre_real__line" style="<?php echo $sStyleReadLab_pre_real_; ?>"><?php echo $this->form_format_readonly("pre_real_", $this->form_encode_input($this->pre_real_)); ?></span><span id="id_read_off_pre_real_<?php echo $sc_seq_vert ?>" class="css_read_off_pre_real_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_pre_real_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_pre_real__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_pre_real_<?php echo $sc_seq_vert ?>" type=text name="pre_real_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($pre_real_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['pre_real_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['pre_real_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['pre_real_']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['pre_real_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_pre_real_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_pre_real_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





   </tr>
<?php   
        if (isset($sCheckRead_refe_))
       {
           $this->nmgp_cmp_readonly['refe_'] = $sCheckRead_refe_;
       }
       if ('display: none;' == $sStyleHidden_refe_)
       {
           $this->nmgp_cmp_hidden['refe_'] = 'off';
       }
       if (isset($sCheckRead_nombre_))
       {
           $this->nmgp_cmp_readonly['nombre_'] = $sCheckRead_nombre_;
       }
       if ('display: none;' == $sStyleHidden_nombre_)
       {
           $this->nmgp_cmp_hidden['nombre_'] = 'off';
       }
       if (isset($sCheckRead_precio_venta_))
       {
           $this->nmgp_cmp_readonly['precio_venta_'] = $sCheckRead_precio_venta_;
       }
       if ('display: none;' == $sStyleHidden_precio_venta_)
       {
           $this->nmgp_cmp_hidden['precio_venta_'] = 'off';
       }
       if (isset($sCheckRead_cant_))
       {
           $this->nmgp_cmp_readonly['cant_'] = $sCheckRead_cant_;
       }
       if ('display: none;' == $sStyleHidden_cant_)
       {
           $this->nmgp_cmp_hidden['cant_'] = 'off';
       }
       if (isset($sCheckRead_dscto_apli_))
       {
           $this->nmgp_cmp_readonly['dscto_apli_'] = $sCheckRead_dscto_apli_;
       }
       if ('display: none;' == $sStyleHidden_dscto_apli_)
       {
           $this->nmgp_cmp_hidden['dscto_apli_'] = 'off';
       }
       if (isset($sCheckRead_iva_valor_))
       {
           $this->nmgp_cmp_readonly['iva_valor_'] = $sCheckRead_iva_valor_;
       }
       if ('display: none;' == $sStyleHidden_iva_valor_)
       {
           $this->nmgp_cmp_hidden['iva_valor_'] = 'off';
       }
       if (isset($sCheckRead_preciofinal_))
       {
           $this->nmgp_cmp_readonly['preciofinal_'] = $sCheckRead_preciofinal_;
       }
       if ('display: none;' == $sStyleHidden_preciofinal_)
       {
           $this->nmgp_cmp_hidden['preciofinal_'] = 'off';
       }
       if (isset($sCheckRead_articulo_))
       {
           $this->nmgp_cmp_readonly['articulo_'] = $sCheckRead_articulo_;
       }
       if ('display: none;' == $sStyleHidden_articulo_)
       {
           $this->nmgp_cmp_hidden['articulo_'] = 'off';
       }
       if (isset($sCheckRead_id_devolucion_))
       {
           $this->nmgp_cmp_readonly['id_devolucion_'] = $sCheckRead_id_devolucion_;
       }
       if ('display: none;' == $sStyleHidden_id_devolucion_)
       {
           $this->nmgp_cmp_hidden['id_devolucion_'] = 'off';
       }
       if (isset($sCheckRead_cant_vendida_))
       {
           $this->nmgp_cmp_readonly['cant_vendida_'] = $sCheckRead_cant_vendida_;
       }
       if ('display: none;' == $sStyleHidden_cant_vendida_)
       {
           $this->nmgp_cmp_hidden['cant_vendida_'] = 'off';
       }
       if (isset($sCheckRead_codigo_barra_))
       {
           $this->nmgp_cmp_readonly['codigo_barra_'] = $sCheckRead_codigo_barra_;
       }
       if ('display: none;' == $sStyleHidden_codigo_barra_)
       {
           $this->nmgp_cmp_hidden['codigo_barra_'] = 'off';
       }
       if (isset($sCheckRead_ser_))
       {
           $this->nmgp_cmp_readonly['ser_'] = $sCheckRead_ser_;
       }
       if ('display: none;' == $sStyleHidden_ser_)
       {
           $this->nmgp_cmp_hidden['ser_'] = 'off';
       }
       if (isset($sCheckRead_dsctosiniva_))
       {
           $this->nmgp_cmp_readonly['dsctosiniva_'] = $sCheckRead_dsctosiniva_;
       }
       if ('display: none;' == $sStyleHidden_dsctosiniva_)
       {
           $this->nmgp_cmp_hidden['dsctosiniva_'] = 'off';
       }
       if (isset($sCheckRead_dscto_por_unidad_))
       {
           $this->nmgp_cmp_readonly['dscto_por_unidad_'] = $sCheckRead_dscto_por_unidad_;
       }
       if ('display: none;' == $sStyleHidden_dscto_por_unidad_)
       {
           $this->nmgp_cmp_hidden['dscto_por_unidad_'] = 'off';
       }
       if (isset($sCheckRead_grupo_art_))
       {
           $this->nmgp_cmp_readonly['grupo_art_'] = $sCheckRead_grupo_art_;
       }
       if ('display: none;' == $sStyleHidden_grupo_art_)
       {
           $this->nmgp_cmp_hidden['grupo_art_'] = 'off';
       }
       if (isset($sCheckRead_impo_valor_))
       {
           $this->nmgp_cmp_readonly['impo_valor_'] = $sCheckRead_impo_valor_;
       }
       if ('display: none;' == $sStyleHidden_impo_valor_)
       {
           $this->nmgp_cmp_hidden['impo_valor_'] = 'off';
       }
       if (isset($sCheckRead_impo_valor2_))
       {
           $this->nmgp_cmp_readonly['impo_valor2_'] = $sCheckRead_impo_valor2_;
       }
       if ('display: none;' == $sStyleHidden_impo_valor2_)
       {
           $this->nmgp_cmp_hidden['impo_valor2_'] = 'off';
       }
       if (isset($sCheckRead_id_art_det_factura_))
       {
           $this->nmgp_cmp_readonly['id_art_det_factura_'] = $sCheckRead_id_art_det_factura_;
       }
       if ('display: none;' == $sStyleHidden_id_art_det_factura_)
       {
           $this->nmgp_cmp_hidden['id_art_det_factura_'] = 'off';
       }
       if (isset($sCheckRead_basepor_))
       {
           $this->nmgp_cmp_readonly['basepor_'] = $sCheckRead_basepor_;
       }
       if ('display: none;' == $sStyleHidden_basepor_)
       {
           $this->nmgp_cmp_hidden['basepor_'] = 'off';
       }
       if (isset($sCheckRead_utiva_))
       {
           $this->nmgp_cmp_readonly['utiva_'] = $sCheckRead_utiva_;
       }
       if ('display: none;' == $sStyleHidden_utiva_)
       {
           $this->nmgp_cmp_hidden['utiva_'] = 'off';
       }
       if (isset($sCheckRead_gratis_))
       {
           $this->nmgp_cmp_readonly['gratis_'] = $sCheckRead_gratis_;
       }
       if ('display: none;' == $sStyleHidden_gratis_)
       {
           $this->nmgp_cmp_hidden['gratis_'] = 'off';
       }
       if (isset($sCheckRead_ivaobs_))
       {
           $this->nmgp_cmp_readonly['ivaobs_'] = $sCheckRead_ivaobs_;
       }
       if ('display: none;' == $sStyleHidden_ivaobs_)
       {
           $this->nmgp_cmp_hidden['ivaobs_'] = 'off';
       }
       if (isset($sCheckRead_incobs_))
       {
           $this->nmgp_cmp_readonly['incobs_'] = $sCheckRead_incobs_;
       }
       if ('display: none;' == $sStyleHidden_incobs_)
       {
           $this->nmgp_cmp_hidden['incobs_'] = 'off';
       }
       if (isset($sCheckRead_otrobs_))
       {
           $this->nmgp_cmp_readonly['otrobs_'] = $sCheckRead_otrobs_;
       }
       if ('display: none;' == $sStyleHidden_otrobs_)
       {
           $this->nmgp_cmp_hidden['otrobs_'] = 'off';
       }
       if (isset($sCheckRead_pre_real_))
       {
           $this->nmgp_cmp_readonly['pre_real_'] = $sCheckRead_pre_real_;
       }
       if ('display: none;' == $sStyleHidden_pre_real_)
       {
           $this->nmgp_cmp_hidden['pre_real_'] = 'off';
       }

   }
   if ($Line_Add) 
   { 
       $this->New_Line = ob_get_contents();
       ob_end_clean();
       $this->nmgp_opcao = $guarda_nmgp_opcao;
       $this->form_vert_form_devolucion_venta_detalle = $guarda_form_vert_form_devolucion_venta_detalle;
   } 
   if ($Table_refresh) 
   { 
       $this->Table_refresh = ob_get_contents();
       ob_end_clean();
   } 
}

function Form_Fim() 
{
   global $sc_seq_vert, $opcao_botoes, $nm_url_saida; 
?>   
</TABLE></div><!-- bloco_f -->
 </div>
 <div id="sc-id-fixedheaders-placeholder" style="display: none; position: fixed; top: 0; z-index: 500"></div>
<?php
$iContrVert = $this->Embutida_form ? $sc_seq_vert + 1 : $sc_seq_vert + 1;
if ($sc_seq_vert < $this->sc_max_reg)
{
    echo " <script type=\"text/javascript\">";
    echo "    bRefreshTable = true;";
    echo "</script>";
}
?>
<input type="hidden" name="sc_contr_vert" value="<?php echo $this->form_encode_input($iContrVert); ?>">
<?php
    $sEmptyStyle = 0 == $sc_seq_vert ? '' : 'display: none;';
?>
</td></tr>
<tr id="sc-ui-empty-form" style="<?php echo $sEmptyStyle; ?>"><td class="scFormPageText" style="padding: 10px; text-align: center; font-weight: bold">
<?php echo $this->Ini->Nm_lang['lang_errm_empt'];
?>
</td></tr> 
<tr><td>
<?php
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['run_iframe'] != "R")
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
      if ($opcao_botoes != "novo" && $this->nmgp_botoes['qtline'] == "on")
      {
?> 
          <span class="<?php echo $this->css_css_toolbar_obj ?>" style="border: 0px;"><?php echo $this->Ini->Nm_lang['lang_btns_rows'] ?></span>
          <select class="scFormToolbarInput" name="nmgp_quant_linhas_b" onchange="document.F7.nmgp_max_line.value = this.value; document.F7.submit();"> 
<?php 
              $obj_sel = ($this->sc_max_reg == '10') ? " selected" : "";
?> 
           <option value="10" <?php echo $obj_sel ?>>10</option>
<?php 
              $obj_sel = ($this->sc_max_reg == '20') ? " selected" : "";
?> 
           <option value="20" <?php echo $obj_sel ?>>20</option>
<?php 
              $obj_sel = ($this->sc_max_reg == '50') ? " selected" : "";
?> 
           <option value="50" <?php echo $obj_sel ?>>50</option>
          </select>
<?php 
      }
?> 
     </td> 
     <td nowrap align="center" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
    if (($opcao_botoes != "novo") && ('total' != $this->form_paginacao)) {
        $sCondStyle = ($this->nmgp_botoes['first'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "binicio", "scBtnFn_sys_format_ini()", "scBtnFn_sys_format_ini()", "sc_b_ini_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Shift + &#8592;)", "sc-unique-btn-11", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && ('total' != $this->form_paginacao)) {
        $sCondStyle = ($this->nmgp_botoes['back'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bretorna", "scBtnFn_sys_format_ret()", "scBtnFn_sys_format_ret()", "sc_b_ret_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + &#8592;)", "sc-unique-btn-12", "", "");?>
 
<?php
        $NM_btn = true;
    }
if ($opcao_botoes != "novo" && $this->nmgp_botoes['navpage'] == "on")
{
?> 
     <span nowrap id="sc_b_navpage_b" class="scFormToolbarPadding"></span> 
<?php 
}
    if (($opcao_botoes != "novo") && ('total' != $this->form_paginacao)) {
        $sCondStyle = ($this->nmgp_botoes['forward'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bavanca", "scBtnFn_sys_format_ava()", "scBtnFn_sys_format_ava()", "sc_b_avc_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + &#8594;)", "sc-unique-btn-13", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && ('total' != $this->form_paginacao)) {
        $sCondStyle = ($this->nmgp_botoes['last'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bfinal", "scBtnFn_sys_format_fim()", "scBtnFn_sys_format_fim()", "sc_b_fim_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Shift + &#8594;)", "sc-unique-btn-14", "", "");?>
 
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['run_iframe'] != "R")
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
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['run_iframe'] != "F") { if ('parcial' == $this->form_paginacao) {?><script>summary_atualiza(<?php echo ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['reg_start'] + 1). ", " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['reg_qtd'] . ", " . ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['total'] + 1)?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['run_iframe'] != "F") { if ('total' == $this->form_paginacao) {?><script>summary_atualiza(1, <?php echo $this->sc_max_reg . ", " . $this->sc_max_reg?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['run_iframe'] != "F") { ?><script>navpage_atualiza('<?php echo $this->SC_nav_page ?>');</script><?php } ?>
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
<script>
 var iAjaxNewLine = <?php echo $sc_seq_vert; ?>;
<?php
if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['run_modal']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['run_modal'])
{
?>
 for (var iLine = 1; iLine <= iAjaxNewLine; iLine++) {
  scJQElementsAdd(iLine);
 }
<?php
}
else
{
?>
 $(function() {
  setTimeout(function() { for (var iLine = 1; iLine <= iAjaxNewLine; iLine++) { scJQElementsAdd(iLine); } }, 250);
 });
<?php
}
?>
</script>
<div id="new_line_dummy" style="display: none">
</div>

</form> 
<script> 
<?php
  $nm_sc_blocos_da_pag = array(0);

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
   </td></tr></table>
<script>
<?php
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("form_devolucion_venta_detalle");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("form_devolucion_venta_detalle");
 parent.scAjaxDetailHeight("form_devolucion_venta_detalle", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("form_devolucion_venta_detalle", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("form_devolucion_venta_detalle", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['sc_modal'])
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
	function scBtnFn_sys_format_cnl() {
		if ($("#sc_b_sai_t.sc-unique-btn-1").length && $("#sc_b_sai_t.sc-unique-btn-1").is(":visible")) {
			<?php echo $this->NM_cancel_insert_new ?> document.F5.submit();
			 return;
		}
	}
	function scBtnFn_sys_format_alt() {
		if ($("#sc_b_upd_t.sc-unique-btn-2").length && $("#sc_b_upd_t.sc-unique-btn-2").is(":visible")) {
			nm_atualiza ('alterar');
			 return;
		}
	}
	function scBtnFn_sys_format_inc() {
		if ($("#sc_b_new_t.sc-unique-btn-3").length && $("#sc_b_new_t.sc-unique-btn-3").is(":visible")) {
			do_ajax_form_devolucion_venta_detalle_add_new_line(); return false;
			 return;
		}
		if ($("#sc_b_new_t.sc-unique-btn-4").length && $("#sc_b_new_t.sc-unique-btn-4").is(":visible")) {
			nm_move ('novo');
			 return;
		}
		if ($("#sc_b_ins_t.sc-unique-btn-5").length && $("#sc_b_ins_t.sc-unique-btn-5").is(":visible")) {
			nm_atualiza ('incluir');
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
	}
	function scBtnFn_sys_format_ret() {
		if ($("#sc_b_ret_b.sc-unique-btn-12").length && $("#sc_b_ret_b.sc-unique-btn-12").is(":visible")) {
			nm_move ('retorna');
			 return;
		}
	}
	function scBtnFn_sys_format_ava() {
		if ($("#sc_b_avc_b.sc-unique-btn-13").length && $("#sc_b_avc_b.sc-unique-btn-13").is(":visible")) {
			nm_move ('avanca');
			 return;
		}
	}
	function scBtnFn_sys_format_fim() {
		if ($("#sc_b_fim_b.sc-unique-btn-14").length && $("#sc_b_fim_b.sc-unique-btn-14").is(":visible")) {
			nm_move ('final');
			 return;
		}
	}
</script>
<?php
$_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['buttonStatus'] = $this->nmgp_botoes;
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
<?php 
 } 
} 
?> 
