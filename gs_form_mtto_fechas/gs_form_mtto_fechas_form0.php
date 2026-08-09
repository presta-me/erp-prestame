<?php
class gs_form_mtto_fechas_form extends gs_form_mtto_fechas_apl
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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmi_title'] . " gs_consulta"); } else { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmu_title'] . " gs_consulta"); } ?></TITLE>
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
if ($this->Embutida_form && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['sc_modal'] && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['sc_redir_atualiz']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['sc_redir_atualiz'] == 'ok')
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
$miniCalendarFA = $this->jqueryFAFile('calendar');
if ('' != $miniCalendarFA) {
?>
<style type="text/css">
.css_read_off_fecha_ button {
	background-color: transparent;
	border: 0;
	padding: 0
}
.css_read_off_fecha_incap_ button {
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>gs_form_mtto_fechas/gs_form_mtto_fechas_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("gs_form_mtto_fechas_sajax_js.php");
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

include_once('gs_form_mtto_fechas_jquery.php');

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


  scJQGeneralAdd();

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
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['recarga'];
}
if ('novo' == $opcao_botoes && $this->Embutida_form)
{
    $opcao_botoes = 'inicio';
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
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
 include_once("gs_form_mtto_fechas_js0.php");
?>
<script type="text/javascript"> 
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
$_SESSION['scriptcase']['error_span_title']['gs_form_mtto_fechas'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['gs_form_mtto_fechas'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['dashboard_info']['maximized']))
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
        	<td id="lin1_col1" class="scFormHeaderFont"><span><?php if ($this->nmgp_opcao == "novo") { echo "" . $this->Ini->Nm_lang['lang_othr_frmi_title'] . " gs_consulta"; } else { echo "" . $this->Ini->Nm_lang['lang_othr_frmu_title'] . " gs_consulta"; } ?></span></td>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['run_iframe'] != "R")
{
    $NM_btn = false;
      if ($this->nmgp_botoes['qsearch'] == "on" && $opcao_botoes != "novo")
      {
          $OPC_cmp = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['fast_search'][0] : "";
          $OPC_arg = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['fast_search'][1] : "";
          $OPC_dat = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['fast_search'][2] : "";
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
    if (($opcao_botoes != "novo") && (!isset($this->Grid_editavel) || !$this->Grid_editavel) && (!$this->Embutida_form) && (!$this->Embutida_call || $this->Embutida_multi)) {
        $sCondStyle = ($this->nmgp_botoes['update'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "balterarsel", "scBtnFn_sys_format_alt()", "scBtnFn_sys_format_alt()", "sc_b_upd_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-1", "", "");?>
 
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
       <?php echo nmButtonOutput($this->arr_buttons, "bhelp", "scBtnFn_sys_format_hlp()", "scBtnFn_sys_format_hlp()", "sc_b_hlp_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ((!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-2", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ((!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-3", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ((!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-4", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['empty_filter'] = true;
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


       if (!$this->Embutida_form && $this->nmgp_opcao != "novo" && ($this->nmgp_botoes['delete'] == "on" || $this->nmgp_botoes['update'] == "on")) { $Col_span = " colspan=2"; }
 ?>

    <TD class="scFormLabelOddMult" <?php echo $Col_span ?>> &nbsp; </TD>
   
   <?php if ($this->Embutida_form && $this->nmgp_botoes['insert'] == "on") {?>
    <TD class="scFormLabelOddMult"  width="10">  </TD>
   <?php }?>
   <?php if ($this->Embutida_form && $this->nmgp_botoes['insert'] != "on") {?>
    <TD class="scFormLabelOddMult"  width="10"> &nbsp; </TD>
   <?php }?>
   <?php if (isset($this->nmgp_cmp_hidden['cita_']) && $this->nmgp_cmp_hidden['cita_'] == 'off') { $sStyleHidden_cita_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['cita_']) || $this->nmgp_cmp_hidden['cita_'] == 'on') {
      if (!isset($this->nm_new_label['cita_'])) {
          $this->nm_new_label['cita_'] = "Cita"; } ?>

    <TD class="scFormLabelOddMult css_cita__label" id="hidden_field_label_cita_" style="<?php echo $sStyleHidden_cita_; ?>" > <?php echo $this->nm_new_label['cita_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['fecha_agenda_']) && $this->nmgp_cmp_hidden['fecha_agenda_'] == 'off') { $sStyleHidden_fecha_agenda_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['fecha_agenda_']) || $this->nmgp_cmp_hidden['fecha_agenda_'] == 'on') {
      if (!isset($this->nm_new_label['fecha_agenda_'])) {
          $this->nm_new_label['fecha_agenda_'] = "Agenda"; } ?>
<?php
          $date_format_show = strtolower(str_replace(';', ' ', $this->field_config['fecha_agenda_']['date_format']));
          $date_format_show = str_replace("dd", $this->Ini->Nm_lang['lang_othr_date_days'], $date_format_show);
          $date_format_show = str_replace("mm", $this->Ini->Nm_lang['lang_othr_date_mnth'], $date_format_show);
          $date_format_show = str_replace("yyyy", $this->Ini->Nm_lang['lang_othr_date_year'], $date_format_show);
          $date_format_show = str_replace("aaaa", $this->Ini->Nm_lang['lang_othr_date_year'], $date_format_show);
          $date_format_show = str_replace("hh", $this->Ini->Nm_lang['lang_othr_date_hour'], $date_format_show);
          $date_format_show = str_replace("ii", $this->Ini->Nm_lang['lang_othr_date_mint'], $date_format_show);
          $date_format_show = str_replace("ss", $this->Ini->Nm_lang['lang_othr_date_scnd'], $date_format_show);
?>

    <TD class="scFormLabelOddMult css_fecha_agenda__label" id="hidden_field_label_fecha_agenda_" style="<?php echo $sStyleHidden_fecha_agenda_; ?>" > <?php echo $this->nm_new_label['fecha_agenda_'] ?><br><span class="scFormDataHelpOddMult"><?php echo $date_format_show ?></span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['fecha_']) && $this->nmgp_cmp_hidden['fecha_'] == 'off') { $sStyleHidden_fecha_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['fecha_']) || $this->nmgp_cmp_hidden['fecha_'] == 'on') {
      if (!isset($this->nm_new_label['fecha_'])) {
          $this->nm_new_label['fecha_'] = "Consulta"; } ?>
<?php
          $date_format_show = strtolower(str_replace(';', ' ', $this->field_config['fecha_']['date_format']));
          $date_format_show = str_replace("dd", $this->Ini->Nm_lang['lang_othr_date_days'], $date_format_show);
          $date_format_show = str_replace("mm", $this->Ini->Nm_lang['lang_othr_date_mnth'], $date_format_show);
          $date_format_show = str_replace("yyyy", $this->Ini->Nm_lang['lang_othr_date_year'], $date_format_show);
          $date_format_show = str_replace("aaaa", $this->Ini->Nm_lang['lang_othr_date_year'], $date_format_show);
          $date_format_show = str_replace("hh", $this->Ini->Nm_lang['lang_othr_date_hour'], $date_format_show);
          $date_format_show = str_replace("ii", $this->Ini->Nm_lang['lang_othr_date_mint'], $date_format_show);
          $date_format_show = str_replace("ss", $this->Ini->Nm_lang['lang_othr_date_scnd'], $date_format_show);
?>

    <TD class="scFormLabelOddMult css_fecha__label" id="hidden_field_label_fecha_" style="<?php echo $sStyleHidden_fecha_; ?>" > <?php echo $this->nm_new_label['fecha_'] ?><br><span class="scFormDataHelpOddMult"><?php echo $date_format_show ?></span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['fecha_evolucion_']) && $this->nmgp_cmp_hidden['fecha_evolucion_'] == 'off') { $sStyleHidden_fecha_evolucion_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['fecha_evolucion_']) || $this->nmgp_cmp_hidden['fecha_evolucion_'] == 'on') {
      if (!isset($this->nm_new_label['fecha_evolucion_'])) {
          $this->nm_new_label['fecha_evolucion_'] = "Evolucion"; } ?>
<?php
          $date_format_show = strtolower(str_replace(';', ' ', $this->field_config['fecha_evolucion_']['date_format']));
          $date_format_show = str_replace("dd", $this->Ini->Nm_lang['lang_othr_date_days'], $date_format_show);
          $date_format_show = str_replace("mm", $this->Ini->Nm_lang['lang_othr_date_mnth'], $date_format_show);
          $date_format_show = str_replace("yyyy", $this->Ini->Nm_lang['lang_othr_date_year'], $date_format_show);
          $date_format_show = str_replace("aaaa", $this->Ini->Nm_lang['lang_othr_date_year'], $date_format_show);
          $date_format_show = str_replace("hh", $this->Ini->Nm_lang['lang_othr_date_hour'], $date_format_show);
          $date_format_show = str_replace("ii", $this->Ini->Nm_lang['lang_othr_date_mint'], $date_format_show);
          $date_format_show = str_replace("ss", $this->Ini->Nm_lang['lang_othr_date_scnd'], $date_format_show);
?>

    <TD class="scFormLabelOddMult css_fecha_evolucion__label" id="hidden_field_label_fecha_evolucion_" style="<?php echo $sStyleHidden_fecha_evolucion_; ?>" > <?php echo $this->nm_new_label['fecha_evolucion_'] ?><br><span class="scFormDataHelpOddMult"><?php echo $date_format_show ?></span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['fecha_orden_imagenes_']) && $this->nmgp_cmp_hidden['fecha_orden_imagenes_'] == 'off') { $sStyleHidden_fecha_orden_imagenes_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['fecha_orden_imagenes_']) || $this->nmgp_cmp_hidden['fecha_orden_imagenes_'] == 'on') {
      if (!isset($this->nm_new_label['fecha_orden_imagenes_'])) {
          $this->nm_new_label['fecha_orden_imagenes_'] = "Imagenes"; } ?>
<?php
          $date_format_show = strtolower(str_replace(';', ' ', $this->field_config['fecha_orden_imagenes_']['date_format']));
          $date_format_show = str_replace("dd", $this->Ini->Nm_lang['lang_othr_date_days'], $date_format_show);
          $date_format_show = str_replace("mm", $this->Ini->Nm_lang['lang_othr_date_mnth'], $date_format_show);
          $date_format_show = str_replace("yyyy", $this->Ini->Nm_lang['lang_othr_date_year'], $date_format_show);
          $date_format_show = str_replace("aaaa", $this->Ini->Nm_lang['lang_othr_date_year'], $date_format_show);
          $date_format_show = str_replace("hh", $this->Ini->Nm_lang['lang_othr_date_hour'], $date_format_show);
          $date_format_show = str_replace("ii", $this->Ini->Nm_lang['lang_othr_date_mint'], $date_format_show);
          $date_format_show = str_replace("ss", $this->Ini->Nm_lang['lang_othr_date_scnd'], $date_format_show);
?>

    <TD class="scFormLabelOddMult css_fecha_orden_imagenes__label" id="hidden_field_label_fecha_orden_imagenes_" style="<?php echo $sStyleHidden_fecha_orden_imagenes_; ?>" > <?php echo $this->nm_new_label['fecha_orden_imagenes_'] ?><br><span class="scFormDataHelpOddMult"><?php echo $date_format_show ?></span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['fecha_orden_interconsulta_']) && $this->nmgp_cmp_hidden['fecha_orden_interconsulta_'] == 'off') { $sStyleHidden_fecha_orden_interconsulta_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['fecha_orden_interconsulta_']) || $this->nmgp_cmp_hidden['fecha_orden_interconsulta_'] == 'on') {
      if (!isset($this->nm_new_label['fecha_orden_interconsulta_'])) {
          $this->nm_new_label['fecha_orden_interconsulta_'] = "Interconsulta"; } ?>
<?php
          $date_format_show = strtolower(str_replace(';', ' ', $this->field_config['fecha_orden_interconsulta_']['date_format']));
          $date_format_show = str_replace("dd", $this->Ini->Nm_lang['lang_othr_date_days'], $date_format_show);
          $date_format_show = str_replace("mm", $this->Ini->Nm_lang['lang_othr_date_mnth'], $date_format_show);
          $date_format_show = str_replace("yyyy", $this->Ini->Nm_lang['lang_othr_date_year'], $date_format_show);
          $date_format_show = str_replace("aaaa", $this->Ini->Nm_lang['lang_othr_date_year'], $date_format_show);
          $date_format_show = str_replace("hh", $this->Ini->Nm_lang['lang_othr_date_hour'], $date_format_show);
          $date_format_show = str_replace("ii", $this->Ini->Nm_lang['lang_othr_date_mint'], $date_format_show);
          $date_format_show = str_replace("ss", $this->Ini->Nm_lang['lang_othr_date_scnd'], $date_format_show);
?>

    <TD class="scFormLabelOddMult css_fecha_orden_interconsulta__label" id="hidden_field_label_fecha_orden_interconsulta_" style="<?php echo $sStyleHidden_fecha_orden_interconsulta_; ?>" > <?php echo $this->nm_new_label['fecha_orden_interconsulta_'] ?><br><span class="scFormDataHelpOddMult"><?php echo $date_format_show ?></span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['fecha_orden_paraclinicos_']) && $this->nmgp_cmp_hidden['fecha_orden_paraclinicos_'] == 'off') { $sStyleHidden_fecha_orden_paraclinicos_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['fecha_orden_paraclinicos_']) || $this->nmgp_cmp_hidden['fecha_orden_paraclinicos_'] == 'on') {
      if (!isset($this->nm_new_label['fecha_orden_paraclinicos_'])) {
          $this->nm_new_label['fecha_orden_paraclinicos_'] = "Paraclinicos"; } ?>
<?php
          $date_format_show = strtolower(str_replace(';', ' ', $this->field_config['fecha_orden_paraclinicos_']['date_format']));
          $date_format_show = str_replace("dd", $this->Ini->Nm_lang['lang_othr_date_days'], $date_format_show);
          $date_format_show = str_replace("mm", $this->Ini->Nm_lang['lang_othr_date_mnth'], $date_format_show);
          $date_format_show = str_replace("yyyy", $this->Ini->Nm_lang['lang_othr_date_year'], $date_format_show);
          $date_format_show = str_replace("aaaa", $this->Ini->Nm_lang['lang_othr_date_year'], $date_format_show);
          $date_format_show = str_replace("hh", $this->Ini->Nm_lang['lang_othr_date_hour'], $date_format_show);
          $date_format_show = str_replace("ii", $this->Ini->Nm_lang['lang_othr_date_mint'], $date_format_show);
          $date_format_show = str_replace("ss", $this->Ini->Nm_lang['lang_othr_date_scnd'], $date_format_show);
?>

    <TD class="scFormLabelOddMult css_fecha_orden_paraclinicos__label" id="hidden_field_label_fecha_orden_paraclinicos_" style="<?php echo $sStyleHidden_fecha_orden_paraclinicos_; ?>" > <?php echo $this->nm_new_label['fecha_orden_paraclinicos_'] ?><br><span class="scFormDataHelpOddMult"><?php echo $date_format_show ?></span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['fecha_prescripcion_']) && $this->nmgp_cmp_hidden['fecha_prescripcion_'] == 'off') { $sStyleHidden_fecha_prescripcion_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['fecha_prescripcion_']) || $this->nmgp_cmp_hidden['fecha_prescripcion_'] == 'on') {
      if (!isset($this->nm_new_label['fecha_prescripcion_'])) {
          $this->nm_new_label['fecha_prescripcion_'] = "Prescripcion"; } ?>
<?php
          $date_format_show = strtolower(str_replace(';', ' ', $this->field_config['fecha_prescripcion_']['date_format']));
          $date_format_show = str_replace("dd", $this->Ini->Nm_lang['lang_othr_date_days'], $date_format_show);
          $date_format_show = str_replace("mm", $this->Ini->Nm_lang['lang_othr_date_mnth'], $date_format_show);
          $date_format_show = str_replace("yyyy", $this->Ini->Nm_lang['lang_othr_date_year'], $date_format_show);
          $date_format_show = str_replace("aaaa", $this->Ini->Nm_lang['lang_othr_date_year'], $date_format_show);
          $date_format_show = str_replace("hh", $this->Ini->Nm_lang['lang_othr_date_hour'], $date_format_show);
          $date_format_show = str_replace("ii", $this->Ini->Nm_lang['lang_othr_date_mint'], $date_format_show);
          $date_format_show = str_replace("ss", $this->Ini->Nm_lang['lang_othr_date_scnd'], $date_format_show);
?>

    <TD class="scFormLabelOddMult css_fecha_prescripcion__label" id="hidden_field_label_fecha_prescripcion_" style="<?php echo $sStyleHidden_fecha_prescripcion_; ?>" > <?php echo $this->nm_new_label['fecha_prescripcion_'] ?><br><span class="scFormDataHelpOddMult"><?php echo $date_format_show ?></span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['fecha_procedimientos_']) && $this->nmgp_cmp_hidden['fecha_procedimientos_'] == 'off') { $sStyleHidden_fecha_procedimientos_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['fecha_procedimientos_']) || $this->nmgp_cmp_hidden['fecha_procedimientos_'] == 'on') {
      if (!isset($this->nm_new_label['fecha_procedimientos_'])) {
          $this->nm_new_label['fecha_procedimientos_'] = "Procedimientos"; } ?>
<?php
          $date_format_show = strtolower(str_replace(';', ' ', $this->field_config['fecha_procedimientos_']['date_format']));
          $date_format_show = str_replace("dd", $this->Ini->Nm_lang['lang_othr_date_days'], $date_format_show);
          $date_format_show = str_replace("mm", $this->Ini->Nm_lang['lang_othr_date_mnth'], $date_format_show);
          $date_format_show = str_replace("yyyy", $this->Ini->Nm_lang['lang_othr_date_year'], $date_format_show);
          $date_format_show = str_replace("aaaa", $this->Ini->Nm_lang['lang_othr_date_year'], $date_format_show);
          $date_format_show = str_replace("hh", $this->Ini->Nm_lang['lang_othr_date_hour'], $date_format_show);
          $date_format_show = str_replace("ii", $this->Ini->Nm_lang['lang_othr_date_mint'], $date_format_show);
          $date_format_show = str_replace("ss", $this->Ini->Nm_lang['lang_othr_date_scnd'], $date_format_show);
?>

    <TD class="scFormLabelOddMult css_fecha_procedimientos__label" id="hidden_field_label_fecha_procedimientos_" style="<?php echo $sStyleHidden_fecha_procedimientos_; ?>" > <?php echo $this->nm_new_label['fecha_procedimientos_'] ?><br><span class="scFormDataHelpOddMult"><?php echo $date_format_show ?></span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['fecha_recomendacion_']) && $this->nmgp_cmp_hidden['fecha_recomendacion_'] == 'off') { $sStyleHidden_fecha_recomendacion_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['fecha_recomendacion_']) || $this->nmgp_cmp_hidden['fecha_recomendacion_'] == 'on') {
      if (!isset($this->nm_new_label['fecha_recomendacion_'])) {
          $this->nm_new_label['fecha_recomendacion_'] = "Recomendaciones"; } ?>
<?php
          $date_format_show = strtolower(str_replace(';', ' ', $this->field_config['fecha_recomendacion_']['date_format']));
          $date_format_show = str_replace("dd", $this->Ini->Nm_lang['lang_othr_date_days'], $date_format_show);
          $date_format_show = str_replace("mm", $this->Ini->Nm_lang['lang_othr_date_mnth'], $date_format_show);
          $date_format_show = str_replace("yyyy", $this->Ini->Nm_lang['lang_othr_date_year'], $date_format_show);
          $date_format_show = str_replace("aaaa", $this->Ini->Nm_lang['lang_othr_date_year'], $date_format_show);
          $date_format_show = str_replace("hh", $this->Ini->Nm_lang['lang_othr_date_hour'], $date_format_show);
          $date_format_show = str_replace("ii", $this->Ini->Nm_lang['lang_othr_date_mint'], $date_format_show);
          $date_format_show = str_replace("ss", $this->Ini->Nm_lang['lang_othr_date_scnd'], $date_format_show);
?>

    <TD class="scFormLabelOddMult css_fecha_recomendacion__label" id="hidden_field_label_fecha_recomendacion_" style="<?php echo $sStyleHidden_fecha_recomendacion_; ?>" > <?php echo $this->nm_new_label['fecha_recomendacion_'] ?><br><span class="scFormDataHelpOddMult"><?php echo $date_format_show ?></span> </TD>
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
       $iStart = sizeof($this->form_vert_gs_form_mtto_fechas);
       $guarda_nmgp_opcao = $this->nmgp_opcao;
       $guarda_form_vert_gs_form_mtto_fechas = $this->form_vert_gs_form_mtto_fechas;
       $this->nmgp_opcao = 'novo';
   } 
   if ($this->Embutida_form && empty($this->form_vert_gs_form_mtto_fechas))
   {
       $sc_seq_vert = 0;
   }
   foreach ($this->form_vert_gs_form_mtto_fechas as $sc_seq_vert => $sc_lixo)
   {
       $this->loadRecordState($sc_seq_vert);
       $this->id_consulta_ = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['id_consulta_'];
       $this->consulta_ = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['consulta_'];
       $this->control_ = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['control_'];
       $this->departamento_ = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['departamento_'];
       $this->ciudad_ = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['ciudad_'];
       $this->nombre_ac_ = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['nombre_ac_'];
       $this->parentesco_ac_ = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['parentesco_ac_'];
       $this->responsable_ac_ = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['responsable_ac_'];
       $this->telefono_ac_ = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['telefono_ac_'];
       $this->codigo_consulta_ = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['codigo_consulta_'];
       $this->finalidad_consulta_ = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['finalidad_consulta_'];
       $this->causa_externa_ = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['causa_externa_'];
       $this->edad_ = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['edad_'];
       $this->motivo_consulta_ = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['motivo_consulta_'];
       $this->enf_actual_ = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['enf_actual_'];
       $this->origen_enfermedad_ = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['origen_enfermedad_'];
       $this->lab_tipo_consulta_ = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['lab_tipo_consulta_'];
       $this->lab_aptitud_especifica_ = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['lab_aptitud_especifica_'];
       $this->lab_empresa_ = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['lab_empresa_'];
       $this->lab_cargo_ = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['lab_cargo_'];
       $this->temperatura_ = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['temperatura_'];
       $this->presion_sistolica_ = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['presion_sistolica_'];
       $this->presion_diastolica_ = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['presion_diastolica_'];
       $this->saturometria_ = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['saturometria_'];
       $this->frec_respiratoria_ = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['frec_respiratoria_'];
       $this->frec_cardiaca_ = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['frec_cardiaca_'];
       $this->talla_ = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['talla_'];
       $this->peso_ = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['peso_'];
       $this->imc_ = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['imc_'];
       $this->hallazgos_ = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['hallazgos_'];
       $this->sist_osteo_ = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['sist_osteo_'];
       $this->sist_neuro_ = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['sist_neuro_'];
       $this->sist_respiratorio_ = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['sist_respiratorio_'];
       $this->sist_gastro_ = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['sist_gastro_'];
       $this->sist_cardio_ = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['sist_cardio_'];
       $this->sist_endo_ = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['sist_endo_'];
       $this->sist_hema_ = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['sist_hema_'];
       $this->sist_renal_ = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['sist_renal_'];
       $this->sist_otros_ = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['sist_otros_'];
       $this->analisis_ = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['analisis_'];
       $this->recomendaciones_ = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['recomendaciones_'];
       $this->dias_incapacidad_ = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['dias_incapacidad_'];
       $this->fecha_incap_ = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['fecha_incap_'];
       $this->telemedicina_ = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['telemedicina_'];
       $this->estado_ = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['estado_'];
       $this->id_portafolio_ = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['id_portafolio_'];
       $this->convenio_ = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['convenio_'];
       $this->remision_ = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['remision_'];
       if (isset($this->Embutida_ronly) && $this->Embutida_ronly && !$Line_Add)
       {
           $this->nmgp_cmp_readonly['cita_'] = true;
           $this->nmgp_cmp_readonly['fecha_agenda_'] = true;
           $this->nmgp_cmp_readonly['fecha_'] = true;
           $this->nmgp_cmp_readonly['fecha_evolucion_'] = true;
           $this->nmgp_cmp_readonly['fecha_orden_imagenes_'] = true;
           $this->nmgp_cmp_readonly['fecha_orden_interconsulta_'] = true;
           $this->nmgp_cmp_readonly['fecha_orden_paraclinicos_'] = true;
           $this->nmgp_cmp_readonly['fecha_prescripcion_'] = true;
           $this->nmgp_cmp_readonly['fecha_procedimientos_'] = true;
           $this->nmgp_cmp_readonly['fecha_recomendacion_'] = true;
       }
       elseif ($Line_Add)
       {
           if (!isset($this->nmgp_cmp_readonly['cita_']) || $this->nmgp_cmp_readonly['cita_'] != "on") {$this->nmgp_cmp_readonly['cita_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['fecha_agenda_']) || $this->nmgp_cmp_readonly['fecha_agenda_'] != "on") {$this->nmgp_cmp_readonly['fecha_agenda_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['fecha_']) || $this->nmgp_cmp_readonly['fecha_'] != "on") {$this->nmgp_cmp_readonly['fecha_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['fecha_evolucion_']) || $this->nmgp_cmp_readonly['fecha_evolucion_'] != "on") {$this->nmgp_cmp_readonly['fecha_evolucion_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['fecha_orden_imagenes_']) || $this->nmgp_cmp_readonly['fecha_orden_imagenes_'] != "on") {$this->nmgp_cmp_readonly['fecha_orden_imagenes_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['fecha_orden_interconsulta_']) || $this->nmgp_cmp_readonly['fecha_orden_interconsulta_'] != "on") {$this->nmgp_cmp_readonly['fecha_orden_interconsulta_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['fecha_orden_paraclinicos_']) || $this->nmgp_cmp_readonly['fecha_orden_paraclinicos_'] != "on") {$this->nmgp_cmp_readonly['fecha_orden_paraclinicos_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['fecha_prescripcion_']) || $this->nmgp_cmp_readonly['fecha_prescripcion_'] != "on") {$this->nmgp_cmp_readonly['fecha_prescripcion_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['fecha_procedimientos_']) || $this->nmgp_cmp_readonly['fecha_procedimientos_'] != "on") {$this->nmgp_cmp_readonly['fecha_procedimientos_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['fecha_recomendacion_']) || $this->nmgp_cmp_readonly['fecha_recomendacion_'] != "on") {$this->nmgp_cmp_readonly['fecha_recomendacion_'] = false;}
       }
            if (isset($this->form_vert_form_preenchimento[$sc_seq_vert])) {
              foreach ($this->form_vert_form_preenchimento[$sc_seq_vert] as $sCmpNome => $mCmpVal)
              {
                  eval("\$this->" . $sCmpNome . " = \$mCmpVal;");
              }
            }
        $this->cita_ = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['cita_']; 
       $cita_ = $this->cita_; 
       $sStyleHidden_cita_ = '';
       if (isset($sCheckRead_cita_))
       {
           unset($sCheckRead_cita_);
       }
       if (isset($this->nmgp_cmp_readonly['cita_']))
       {
           $sCheckRead_cita_ = $this->nmgp_cmp_readonly['cita_'];
       }
       if (isset($this->nmgp_cmp_hidden['cita_']) && $this->nmgp_cmp_hidden['cita_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['cita_']);
           $sStyleHidden_cita_ = 'display: none;';
       }
       $bTestReadOnly_cita_ = true;
       $sStyleReadLab_cita_ = 'display: none;';
       $sStyleReadInp_cita_ = '';
       if (isset($this->nmgp_cmp_readonly['cita_']) && $this->nmgp_cmp_readonly['cita_'] == 'on')
       {
           $bTestReadOnly_cita_ = false;
           unset($this->nmgp_cmp_readonly['cita_']);
           $sStyleReadLab_cita_ = '';
           $sStyleReadInp_cita_ = 'display: none;';
       }
       $this->fecha_agenda_ = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['fecha_agenda_']; 
       $fecha_agenda_ = $this->fecha_agenda_; 
       $sStyleHidden_fecha_agenda_ = '';
       if (isset($sCheckRead_fecha_agenda_))
       {
           unset($sCheckRead_fecha_agenda_);
       }
       if (isset($this->nmgp_cmp_readonly['fecha_agenda_']))
       {
           $sCheckRead_fecha_agenda_ = $this->nmgp_cmp_readonly['fecha_agenda_'];
       }
       if (isset($this->nmgp_cmp_hidden['fecha_agenda_']) && $this->nmgp_cmp_hidden['fecha_agenda_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['fecha_agenda_']);
           $sStyleHidden_fecha_agenda_ = 'display: none;';
       }
       $bTestReadOnly_fecha_agenda_ = true;
       $sStyleReadLab_fecha_agenda_ = 'display: none;';
       $sStyleReadInp_fecha_agenda_ = '';
       if (isset($this->nmgp_cmp_readonly['fecha_agenda_']) && $this->nmgp_cmp_readonly['fecha_agenda_'] == 'on')
       {
           $bTestReadOnly_fecha_agenda_ = false;
           unset($this->nmgp_cmp_readonly['fecha_agenda_']);
           $sStyleReadLab_fecha_agenda_ = '';
           $sStyleReadInp_fecha_agenda_ = 'display: none;';
       }
       $this->fecha_ = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['fecha_'] . ' ' . $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['fecha__hora']; 
       $fecha_ = $this->fecha_; 
       $this->fecha__hora = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['fecha__hora']; 
       $fecha__hora = $this->fecha__hora; 
       $sStyleHidden_fecha_ = '';
       if (isset($sCheckRead_fecha_))
       {
           unset($sCheckRead_fecha_);
       }
       if (isset($this->nmgp_cmp_readonly['fecha_']))
       {
           $sCheckRead_fecha_ = $this->nmgp_cmp_readonly['fecha_'];
       }
       if (isset($this->nmgp_cmp_hidden['fecha_']) && $this->nmgp_cmp_hidden['fecha_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['fecha_']);
           $sStyleHidden_fecha_ = 'display: none;';
       }
       $bTestReadOnly_fecha_ = true;
       $sStyleReadLab_fecha_ = 'display: none;';
       $sStyleReadInp_fecha_ = '';
       if (isset($this->nmgp_cmp_readonly['fecha_']) && $this->nmgp_cmp_readonly['fecha_'] == 'on')
       {
           $bTestReadOnly_fecha_ = false;
           unset($this->nmgp_cmp_readonly['fecha_']);
           $sStyleReadLab_fecha_ = '';
           $sStyleReadInp_fecha_ = 'display: none;';
       }
       $this->fecha_evolucion_ = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['fecha_evolucion_']; 
       $fecha_evolucion_ = $this->fecha_evolucion_; 
       $sStyleHidden_fecha_evolucion_ = '';
       if (isset($sCheckRead_fecha_evolucion_))
       {
           unset($sCheckRead_fecha_evolucion_);
       }
       if (isset($this->nmgp_cmp_readonly['fecha_evolucion_']))
       {
           $sCheckRead_fecha_evolucion_ = $this->nmgp_cmp_readonly['fecha_evolucion_'];
       }
       if (isset($this->nmgp_cmp_hidden['fecha_evolucion_']) && $this->nmgp_cmp_hidden['fecha_evolucion_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['fecha_evolucion_']);
           $sStyleHidden_fecha_evolucion_ = 'display: none;';
       }
       $bTestReadOnly_fecha_evolucion_ = true;
       $sStyleReadLab_fecha_evolucion_ = 'display: none;';
       $sStyleReadInp_fecha_evolucion_ = '';
       if (isset($this->nmgp_cmp_readonly['fecha_evolucion_']) && $this->nmgp_cmp_readonly['fecha_evolucion_'] == 'on')
       {
           $bTestReadOnly_fecha_evolucion_ = false;
           unset($this->nmgp_cmp_readonly['fecha_evolucion_']);
           $sStyleReadLab_fecha_evolucion_ = '';
           $sStyleReadInp_fecha_evolucion_ = 'display: none;';
       }
       $this->fecha_orden_imagenes_ = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['fecha_orden_imagenes_']; 
       $fecha_orden_imagenes_ = $this->fecha_orden_imagenes_; 
       $sStyleHidden_fecha_orden_imagenes_ = '';
       if (isset($sCheckRead_fecha_orden_imagenes_))
       {
           unset($sCheckRead_fecha_orden_imagenes_);
       }
       if (isset($this->nmgp_cmp_readonly['fecha_orden_imagenes_']))
       {
           $sCheckRead_fecha_orden_imagenes_ = $this->nmgp_cmp_readonly['fecha_orden_imagenes_'];
       }
       if (isset($this->nmgp_cmp_hidden['fecha_orden_imagenes_']) && $this->nmgp_cmp_hidden['fecha_orden_imagenes_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['fecha_orden_imagenes_']);
           $sStyleHidden_fecha_orden_imagenes_ = 'display: none;';
       }
       $bTestReadOnly_fecha_orden_imagenes_ = true;
       $sStyleReadLab_fecha_orden_imagenes_ = 'display: none;';
       $sStyleReadInp_fecha_orden_imagenes_ = '';
       if (isset($this->nmgp_cmp_readonly['fecha_orden_imagenes_']) && $this->nmgp_cmp_readonly['fecha_orden_imagenes_'] == 'on')
       {
           $bTestReadOnly_fecha_orden_imagenes_ = false;
           unset($this->nmgp_cmp_readonly['fecha_orden_imagenes_']);
           $sStyleReadLab_fecha_orden_imagenes_ = '';
           $sStyleReadInp_fecha_orden_imagenes_ = 'display: none;';
       }
       $this->fecha_orden_interconsulta_ = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['fecha_orden_interconsulta_']; 
       $fecha_orden_interconsulta_ = $this->fecha_orden_interconsulta_; 
       $sStyleHidden_fecha_orden_interconsulta_ = '';
       if (isset($sCheckRead_fecha_orden_interconsulta_))
       {
           unset($sCheckRead_fecha_orden_interconsulta_);
       }
       if (isset($this->nmgp_cmp_readonly['fecha_orden_interconsulta_']))
       {
           $sCheckRead_fecha_orden_interconsulta_ = $this->nmgp_cmp_readonly['fecha_orden_interconsulta_'];
       }
       if (isset($this->nmgp_cmp_hidden['fecha_orden_interconsulta_']) && $this->nmgp_cmp_hidden['fecha_orden_interconsulta_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['fecha_orden_interconsulta_']);
           $sStyleHidden_fecha_orden_interconsulta_ = 'display: none;';
       }
       $bTestReadOnly_fecha_orden_interconsulta_ = true;
       $sStyleReadLab_fecha_orden_interconsulta_ = 'display: none;';
       $sStyleReadInp_fecha_orden_interconsulta_ = '';
       if (isset($this->nmgp_cmp_readonly['fecha_orden_interconsulta_']) && $this->nmgp_cmp_readonly['fecha_orden_interconsulta_'] == 'on')
       {
           $bTestReadOnly_fecha_orden_interconsulta_ = false;
           unset($this->nmgp_cmp_readonly['fecha_orden_interconsulta_']);
           $sStyleReadLab_fecha_orden_interconsulta_ = '';
           $sStyleReadInp_fecha_orden_interconsulta_ = 'display: none;';
       }
       $this->fecha_orden_paraclinicos_ = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['fecha_orden_paraclinicos_']; 
       $fecha_orden_paraclinicos_ = $this->fecha_orden_paraclinicos_; 
       $sStyleHidden_fecha_orden_paraclinicos_ = '';
       if (isset($sCheckRead_fecha_orden_paraclinicos_))
       {
           unset($sCheckRead_fecha_orden_paraclinicos_);
       }
       if (isset($this->nmgp_cmp_readonly['fecha_orden_paraclinicos_']))
       {
           $sCheckRead_fecha_orden_paraclinicos_ = $this->nmgp_cmp_readonly['fecha_orden_paraclinicos_'];
       }
       if (isset($this->nmgp_cmp_hidden['fecha_orden_paraclinicos_']) && $this->nmgp_cmp_hidden['fecha_orden_paraclinicos_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['fecha_orden_paraclinicos_']);
           $sStyleHidden_fecha_orden_paraclinicos_ = 'display: none;';
       }
       $bTestReadOnly_fecha_orden_paraclinicos_ = true;
       $sStyleReadLab_fecha_orden_paraclinicos_ = 'display: none;';
       $sStyleReadInp_fecha_orden_paraclinicos_ = '';
       if (isset($this->nmgp_cmp_readonly['fecha_orden_paraclinicos_']) && $this->nmgp_cmp_readonly['fecha_orden_paraclinicos_'] == 'on')
       {
           $bTestReadOnly_fecha_orden_paraclinicos_ = false;
           unset($this->nmgp_cmp_readonly['fecha_orden_paraclinicos_']);
           $sStyleReadLab_fecha_orden_paraclinicos_ = '';
           $sStyleReadInp_fecha_orden_paraclinicos_ = 'display: none;';
       }
       $this->fecha_prescripcion_ = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['fecha_prescripcion_']; 
       $fecha_prescripcion_ = $this->fecha_prescripcion_; 
       $sStyleHidden_fecha_prescripcion_ = '';
       if (isset($sCheckRead_fecha_prescripcion_))
       {
           unset($sCheckRead_fecha_prescripcion_);
       }
       if (isset($this->nmgp_cmp_readonly['fecha_prescripcion_']))
       {
           $sCheckRead_fecha_prescripcion_ = $this->nmgp_cmp_readonly['fecha_prescripcion_'];
       }
       if (isset($this->nmgp_cmp_hidden['fecha_prescripcion_']) && $this->nmgp_cmp_hidden['fecha_prescripcion_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['fecha_prescripcion_']);
           $sStyleHidden_fecha_prescripcion_ = 'display: none;';
       }
       $bTestReadOnly_fecha_prescripcion_ = true;
       $sStyleReadLab_fecha_prescripcion_ = 'display: none;';
       $sStyleReadInp_fecha_prescripcion_ = '';
       if (isset($this->nmgp_cmp_readonly['fecha_prescripcion_']) && $this->nmgp_cmp_readonly['fecha_prescripcion_'] == 'on')
       {
           $bTestReadOnly_fecha_prescripcion_ = false;
           unset($this->nmgp_cmp_readonly['fecha_prescripcion_']);
           $sStyleReadLab_fecha_prescripcion_ = '';
           $sStyleReadInp_fecha_prescripcion_ = 'display: none;';
       }
       $this->fecha_procedimientos_ = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['fecha_procedimientos_']; 
       $fecha_procedimientos_ = $this->fecha_procedimientos_; 
       $sStyleHidden_fecha_procedimientos_ = '';
       if (isset($sCheckRead_fecha_procedimientos_))
       {
           unset($sCheckRead_fecha_procedimientos_);
       }
       if (isset($this->nmgp_cmp_readonly['fecha_procedimientos_']))
       {
           $sCheckRead_fecha_procedimientos_ = $this->nmgp_cmp_readonly['fecha_procedimientos_'];
       }
       if (isset($this->nmgp_cmp_hidden['fecha_procedimientos_']) && $this->nmgp_cmp_hidden['fecha_procedimientos_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['fecha_procedimientos_']);
           $sStyleHidden_fecha_procedimientos_ = 'display: none;';
       }
       $bTestReadOnly_fecha_procedimientos_ = true;
       $sStyleReadLab_fecha_procedimientos_ = 'display: none;';
       $sStyleReadInp_fecha_procedimientos_ = '';
       if (isset($this->nmgp_cmp_readonly['fecha_procedimientos_']) && $this->nmgp_cmp_readonly['fecha_procedimientos_'] == 'on')
       {
           $bTestReadOnly_fecha_procedimientos_ = false;
           unset($this->nmgp_cmp_readonly['fecha_procedimientos_']);
           $sStyleReadLab_fecha_procedimientos_ = '';
           $sStyleReadInp_fecha_procedimientos_ = 'display: none;';
       }
       $this->fecha_recomendacion_ = $this->form_vert_gs_form_mtto_fechas[$sc_seq_vert]['fecha_recomendacion_']; 
       $fecha_recomendacion_ = $this->fecha_recomendacion_; 
       $sStyleHidden_fecha_recomendacion_ = '';
       if (isset($sCheckRead_fecha_recomendacion_))
       {
           unset($sCheckRead_fecha_recomendacion_);
       }
       if (isset($this->nmgp_cmp_readonly['fecha_recomendacion_']))
       {
           $sCheckRead_fecha_recomendacion_ = $this->nmgp_cmp_readonly['fecha_recomendacion_'];
       }
       if (isset($this->nmgp_cmp_hidden['fecha_recomendacion_']) && $this->nmgp_cmp_hidden['fecha_recomendacion_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['fecha_recomendacion_']);
           $sStyleHidden_fecha_recomendacion_ = 'display: none;';
       }
       $bTestReadOnly_fecha_recomendacion_ = true;
       $sStyleReadLab_fecha_recomendacion_ = 'display: none;';
       $sStyleReadInp_fecha_recomendacion_ = '';
       if (isset($this->nmgp_cmp_readonly['fecha_recomendacion_']) && $this->nmgp_cmp_readonly['fecha_recomendacion_'] == 'on')
       {
           $bTestReadOnly_fecha_recomendacion_ = false;
           unset($this->nmgp_cmp_readonly['fecha_recomendacion_']);
           $sStyleReadLab_fecha_recomendacion_ = '';
           $sStyleReadInp_fecha_recomendacion_ = 'display: none;';
       }

       $nm_cor_fun_vert = (isset($nm_cor_fun_vert) && $nm_cor_fun_vert == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
       $nm_img_fun_cel  = (isset($nm_img_fun_cel)  && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);

       $sHideNewLine = '';
?>   
   <tr id="idVertRow<?php echo $sc_seq_vert; ?>"<?php echo $sHideNewLine; ?>>


   
    <TD class="scFormDataOddMult"  id="hidden_field_data_sc_seq<?php echo $sc_seq_vert; ?>" > <?php echo $sc_seq_vert; ?> </TD>
   
   <?php if (!$this->Embutida_form && $this->nmgp_opcao != "novo" && ($this->nmgp_botoes['delete'] == "on" || $this->nmgp_botoes['update'] == "on")) {?>
    <TD class="scFormDataOddMult" > 
<input type="checkbox" name="sc_check_vert[<?php echo $sc_seq_vert ?>]" value="<?php echo $sc_seq_vert . "\""; if (in_array($sc_seq_vert, $sc_check_excl)) { echo " checked";} ?> onclick="if (this.checked) {sc_quant_excl++; } else {sc_quant_excl--; }" class="sc-js-input" alt="{type: 'checkbox', enterTab: false}"> </TD>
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
<?php echo nmButtonOutput($this->arr_buttons, "bmd_novo", "do_ajax_gs_form_mtto_fechas_add_new_line(" . $sc_seq_vert . ")", "do_ajax_gs_form_mtto_fechas_add_new_line(" . $sc_seq_vert . ")", "sc_new_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php }?>
<?php
  $Style_add_line = (!$Line_Add) ? "display: none" : "";
?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_cancelar", "do_ajax_gs_form_mtto_fechas_cancel_insert(" . $sc_seq_vert . ")", "do_ajax_gs_form_mtto_fechas_cancel_insert(" . $sc_seq_vert . ")", "sc_canceli_line_" . $sc_seq_vert . "", "", "", "" . $Style_add_line . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_cancelar", "do_ajax_gs_form_mtto_fechas_cancel_update(" . $sc_seq_vert . ")", "do_ajax_gs_form_mtto_fechas_cancel_update(" . $sc_seq_vert . ")", "sc_cancelu_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 </TD>
   <?php }?>
   <?php if (isset($this->nmgp_cmp_hidden['cita_']) && $this->nmgp_cmp_hidden['cita_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cita_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cita_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_cita__line" id="hidden_field_data_cita_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_cita_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_cita__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_cita_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cita_"]) &&  $this->nmgp_cmp_readonly["cita_"] == "on") { 

 ?>
<input type="hidden" name="cita_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cita_) . "\">" . $cita_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_cita_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-cita_<?php echo $sc_seq_vert ?> css_cita__line" style="<?php echo $sStyleReadLab_cita_; ?>"><?php echo $this->form_format_readonly("cita_", $this->form_encode_input($this->cita_)); ?></span><span id="id_read_off_cita_<?php echo $sc_seq_vert ?>" class="css_read_off_cita_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cita_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_cita__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_cita_<?php echo $sc_seq_vert ?>" type=text name="cita_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cita_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cita_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cita_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cita_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cita_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cita_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['fecha_agenda_']) && $this->nmgp_cmp_hidden['fecha_agenda_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fecha_agenda_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($fecha_agenda_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_fecha_agenda__line" id="hidden_field_data_fecha_agenda_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_fecha_agenda_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_fecha_agenda__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_fecha_agenda_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fecha_agenda_"]) &&  $this->nmgp_cmp_readonly["fecha_agenda_"] == "on") { 

 ?>
<input type="hidden" name="fecha_agenda_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($fecha_agenda_) . "\">" . $fecha_agenda_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_fecha_agenda_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-fecha_agenda_<?php echo $sc_seq_vert ?> css_fecha_agenda__line" style="<?php echo $sStyleReadLab_fecha_agenda_; ?>"><?php echo $this->form_format_readonly("fecha_agenda_", $this->form_encode_input($fecha_agenda_)); ?></span><span id="id_read_off_fecha_agenda_<?php echo $sc_seq_vert ?>" class="css_read_off_fecha_agenda_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fecha_agenda_; ?>"><?php
$tmp_form_data = $this->field_config['fecha_agenda_']['date_format'];
$tmp_form_data = str_replace('aaaa', 'yyyy', $tmp_form_data);
$tmp_form_data = str_replace('dd'  , $this->Ini->Nm_lang['lang_othr_date_days'], $tmp_form_data);
$tmp_form_data = str_replace('mm'  , $this->Ini->Nm_lang['lang_othr_date_mnth'], $tmp_form_data);
$tmp_form_data = str_replace('yyyy', $this->Ini->Nm_lang['lang_othr_date_year'], $tmp_form_data);
$tmp_form_data = str_replace('hh'  , $this->Ini->Nm_lang['lang_othr_date_hour'], $tmp_form_data);
$tmp_form_data = str_replace('ii'  , $this->Ini->Nm_lang['lang_othr_date_mint'], $tmp_form_data);
$tmp_form_data = str_replace('ss'  , $this->Ini->Nm_lang['lang_othr_date_scnd'], $tmp_form_data);
$tmp_form_data = str_replace(';'   , ' '                                       , $tmp_form_data);
?>

 <input class="sc-js-input scFormObjectOddMult css_fecha_agenda__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_fecha_agenda_<?php echo $sc_seq_vert ?>" type=text name="fecha_agenda_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($fecha_agenda_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fecha_agenda_']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fecha_agenda_']['date_format']; ?>', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fecha_agenda_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_agenda_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['fecha_']) && $this->nmgp_cmp_hidden['fecha_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fecha_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($fecha_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_fecha__line" id="hidden_field_data_fecha_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_fecha_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_fecha__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_fecha_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fecha_"]) &&  $this->nmgp_cmp_readonly["fecha_"] == "on") { 

 ?>
<input type="hidden" name="fecha_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($fecha_) . "\">" . $fecha_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_fecha_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-fecha_<?php echo $sc_seq_vert ?> css_fecha__line" style="<?php echo $sStyleReadLab_fecha_; ?>"><?php echo $this->form_format_readonly("fecha_", $this->form_encode_input($fecha_)); ?></span><span id="id_read_off_fecha_<?php echo $sc_seq_vert ?>" class="css_read_off_fecha_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fecha_; ?>"><?php
$tmp_form_data = $this->field_config['fecha_']['date_format'];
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

 <input class="sc-js-input scFormObjectOddMult css_fecha__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_fecha_<?php echo $sc_seq_vert ?>" type=text name="fecha_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($fecha_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=18"; } ?> alt="{datatype: 'datetime', dateSep: '<?php echo $this->field_config['fecha_']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fecha_']['date_format']; ?>', timeSep: '<?php echo $this->field_config['fecha_']['time_sep']; ?>', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fecha_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>
<?php
   $this->fecha_ = $old_dt_fecha_;
?>

   <?php if (isset($this->nmgp_cmp_hidden['fecha_evolucion_']) && $this->nmgp_cmp_hidden['fecha_evolucion_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fecha_evolucion_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($fecha_evolucion_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_fecha_evolucion__line" id="hidden_field_data_fecha_evolucion_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_fecha_evolucion_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_fecha_evolucion__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_fecha_evolucion_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fecha_evolucion_"]) &&  $this->nmgp_cmp_readonly["fecha_evolucion_"] == "on") { 

 ?>
<input type="hidden" name="fecha_evolucion_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($fecha_evolucion_) . "\">" . $fecha_evolucion_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_fecha_evolucion_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-fecha_evolucion_<?php echo $sc_seq_vert ?> css_fecha_evolucion__line" style="<?php echo $sStyleReadLab_fecha_evolucion_; ?>"><?php echo $this->form_format_readonly("fecha_evolucion_", $this->form_encode_input($fecha_evolucion_)); ?></span><span id="id_read_off_fecha_evolucion_<?php echo $sc_seq_vert ?>" class="css_read_off_fecha_evolucion_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fecha_evolucion_; ?>"><?php
$tmp_form_data = $this->field_config['fecha_evolucion_']['date_format'];
$tmp_form_data = str_replace('aaaa', 'yyyy', $tmp_form_data);
$tmp_form_data = str_replace('dd'  , $this->Ini->Nm_lang['lang_othr_date_days'], $tmp_form_data);
$tmp_form_data = str_replace('mm'  , $this->Ini->Nm_lang['lang_othr_date_mnth'], $tmp_form_data);
$tmp_form_data = str_replace('yyyy', $this->Ini->Nm_lang['lang_othr_date_year'], $tmp_form_data);
$tmp_form_data = str_replace('hh'  , $this->Ini->Nm_lang['lang_othr_date_hour'], $tmp_form_data);
$tmp_form_data = str_replace('ii'  , $this->Ini->Nm_lang['lang_othr_date_mint'], $tmp_form_data);
$tmp_form_data = str_replace('ss'  , $this->Ini->Nm_lang['lang_othr_date_scnd'], $tmp_form_data);
$tmp_form_data = str_replace(';'   , ' '                                       , $tmp_form_data);
?>

 <input class="sc-js-input scFormObjectOddMult css_fecha_evolucion__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_fecha_evolucion_<?php echo $sc_seq_vert ?>" type=text name="fecha_evolucion_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($fecha_evolucion_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fecha_evolucion_']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fecha_evolucion_']['date_format']; ?>', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fecha_evolucion_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_evolucion_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['fecha_orden_imagenes_']) && $this->nmgp_cmp_hidden['fecha_orden_imagenes_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fecha_orden_imagenes_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($fecha_orden_imagenes_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_fecha_orden_imagenes__line" id="hidden_field_data_fecha_orden_imagenes_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_fecha_orden_imagenes_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_fecha_orden_imagenes__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_fecha_orden_imagenes_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fecha_orden_imagenes_"]) &&  $this->nmgp_cmp_readonly["fecha_orden_imagenes_"] == "on") { 

 ?>
<input type="hidden" name="fecha_orden_imagenes_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($fecha_orden_imagenes_) . "\">" . $fecha_orden_imagenes_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_fecha_orden_imagenes_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-fecha_orden_imagenes_<?php echo $sc_seq_vert ?> css_fecha_orden_imagenes__line" style="<?php echo $sStyleReadLab_fecha_orden_imagenes_; ?>"><?php echo $this->form_format_readonly("fecha_orden_imagenes_", $this->form_encode_input($fecha_orden_imagenes_)); ?></span><span id="id_read_off_fecha_orden_imagenes_<?php echo $sc_seq_vert ?>" class="css_read_off_fecha_orden_imagenes_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fecha_orden_imagenes_; ?>"><?php
$tmp_form_data = $this->field_config['fecha_orden_imagenes_']['date_format'];
$tmp_form_data = str_replace('aaaa', 'yyyy', $tmp_form_data);
$tmp_form_data = str_replace('dd'  , $this->Ini->Nm_lang['lang_othr_date_days'], $tmp_form_data);
$tmp_form_data = str_replace('mm'  , $this->Ini->Nm_lang['lang_othr_date_mnth'], $tmp_form_data);
$tmp_form_data = str_replace('yyyy', $this->Ini->Nm_lang['lang_othr_date_year'], $tmp_form_data);
$tmp_form_data = str_replace('hh'  , $this->Ini->Nm_lang['lang_othr_date_hour'], $tmp_form_data);
$tmp_form_data = str_replace('ii'  , $this->Ini->Nm_lang['lang_othr_date_mint'], $tmp_form_data);
$tmp_form_data = str_replace('ss'  , $this->Ini->Nm_lang['lang_othr_date_scnd'], $tmp_form_data);
$tmp_form_data = str_replace(';'   , ' '                                       , $tmp_form_data);
?>

 <input class="sc-js-input scFormObjectOddMult css_fecha_orden_imagenes__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_fecha_orden_imagenes_<?php echo $sc_seq_vert ?>" type=text name="fecha_orden_imagenes_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($fecha_orden_imagenes_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fecha_orden_imagenes_']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fecha_orden_imagenes_']['date_format']; ?>', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fecha_orden_imagenes_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_orden_imagenes_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['fecha_orden_interconsulta_']) && $this->nmgp_cmp_hidden['fecha_orden_interconsulta_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fecha_orden_interconsulta_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($fecha_orden_interconsulta_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_fecha_orden_interconsulta__line" id="hidden_field_data_fecha_orden_interconsulta_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_fecha_orden_interconsulta_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_fecha_orden_interconsulta__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_fecha_orden_interconsulta_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fecha_orden_interconsulta_"]) &&  $this->nmgp_cmp_readonly["fecha_orden_interconsulta_"] == "on") { 

 ?>
<input type="hidden" name="fecha_orden_interconsulta_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($fecha_orden_interconsulta_) . "\">" . $fecha_orden_interconsulta_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_fecha_orden_interconsulta_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-fecha_orden_interconsulta_<?php echo $sc_seq_vert ?> css_fecha_orden_interconsulta__line" style="<?php echo $sStyleReadLab_fecha_orden_interconsulta_; ?>"><?php echo $this->form_format_readonly("fecha_orden_interconsulta_", $this->form_encode_input($fecha_orden_interconsulta_)); ?></span><span id="id_read_off_fecha_orden_interconsulta_<?php echo $sc_seq_vert ?>" class="css_read_off_fecha_orden_interconsulta_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fecha_orden_interconsulta_; ?>"><?php
$tmp_form_data = $this->field_config['fecha_orden_interconsulta_']['date_format'];
$tmp_form_data = str_replace('aaaa', 'yyyy', $tmp_form_data);
$tmp_form_data = str_replace('dd'  , $this->Ini->Nm_lang['lang_othr_date_days'], $tmp_form_data);
$tmp_form_data = str_replace('mm'  , $this->Ini->Nm_lang['lang_othr_date_mnth'], $tmp_form_data);
$tmp_form_data = str_replace('yyyy', $this->Ini->Nm_lang['lang_othr_date_year'], $tmp_form_data);
$tmp_form_data = str_replace('hh'  , $this->Ini->Nm_lang['lang_othr_date_hour'], $tmp_form_data);
$tmp_form_data = str_replace('ii'  , $this->Ini->Nm_lang['lang_othr_date_mint'], $tmp_form_data);
$tmp_form_data = str_replace('ss'  , $this->Ini->Nm_lang['lang_othr_date_scnd'], $tmp_form_data);
$tmp_form_data = str_replace(';'   , ' '                                       , $tmp_form_data);
?>

 <input class="sc-js-input scFormObjectOddMult css_fecha_orden_interconsulta__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_fecha_orden_interconsulta_<?php echo $sc_seq_vert ?>" type=text name="fecha_orden_interconsulta_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($fecha_orden_interconsulta_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fecha_orden_interconsulta_']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fecha_orden_interconsulta_']['date_format']; ?>', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fecha_orden_interconsulta_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_orden_interconsulta_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['fecha_orden_paraclinicos_']) && $this->nmgp_cmp_hidden['fecha_orden_paraclinicos_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fecha_orden_paraclinicos_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($fecha_orden_paraclinicos_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_fecha_orden_paraclinicos__line" id="hidden_field_data_fecha_orden_paraclinicos_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_fecha_orden_paraclinicos_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_fecha_orden_paraclinicos__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_fecha_orden_paraclinicos_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fecha_orden_paraclinicos_"]) &&  $this->nmgp_cmp_readonly["fecha_orden_paraclinicos_"] == "on") { 

 ?>
<input type="hidden" name="fecha_orden_paraclinicos_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($fecha_orden_paraclinicos_) . "\">" . $fecha_orden_paraclinicos_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_fecha_orden_paraclinicos_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-fecha_orden_paraclinicos_<?php echo $sc_seq_vert ?> css_fecha_orden_paraclinicos__line" style="<?php echo $sStyleReadLab_fecha_orden_paraclinicos_; ?>"><?php echo $this->form_format_readonly("fecha_orden_paraclinicos_", $this->form_encode_input($fecha_orden_paraclinicos_)); ?></span><span id="id_read_off_fecha_orden_paraclinicos_<?php echo $sc_seq_vert ?>" class="css_read_off_fecha_orden_paraclinicos_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fecha_orden_paraclinicos_; ?>"><?php
$tmp_form_data = $this->field_config['fecha_orden_paraclinicos_']['date_format'];
$tmp_form_data = str_replace('aaaa', 'yyyy', $tmp_form_data);
$tmp_form_data = str_replace('dd'  , $this->Ini->Nm_lang['lang_othr_date_days'], $tmp_form_data);
$tmp_form_data = str_replace('mm'  , $this->Ini->Nm_lang['lang_othr_date_mnth'], $tmp_form_data);
$tmp_form_data = str_replace('yyyy', $this->Ini->Nm_lang['lang_othr_date_year'], $tmp_form_data);
$tmp_form_data = str_replace('hh'  , $this->Ini->Nm_lang['lang_othr_date_hour'], $tmp_form_data);
$tmp_form_data = str_replace('ii'  , $this->Ini->Nm_lang['lang_othr_date_mint'], $tmp_form_data);
$tmp_form_data = str_replace('ss'  , $this->Ini->Nm_lang['lang_othr_date_scnd'], $tmp_form_data);
$tmp_form_data = str_replace(';'   , ' '                                       , $tmp_form_data);
?>

 <input class="sc-js-input scFormObjectOddMult css_fecha_orden_paraclinicos__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_fecha_orden_paraclinicos_<?php echo $sc_seq_vert ?>" type=text name="fecha_orden_paraclinicos_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($fecha_orden_paraclinicos_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fecha_orden_paraclinicos_']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fecha_orden_paraclinicos_']['date_format']; ?>', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fecha_orden_paraclinicos_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_orden_paraclinicos_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['fecha_prescripcion_']) && $this->nmgp_cmp_hidden['fecha_prescripcion_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fecha_prescripcion_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($fecha_prescripcion_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_fecha_prescripcion__line" id="hidden_field_data_fecha_prescripcion_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_fecha_prescripcion_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_fecha_prescripcion__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_fecha_prescripcion_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fecha_prescripcion_"]) &&  $this->nmgp_cmp_readonly["fecha_prescripcion_"] == "on") { 

 ?>
<input type="hidden" name="fecha_prescripcion_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($fecha_prescripcion_) . "\">" . $fecha_prescripcion_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_fecha_prescripcion_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-fecha_prescripcion_<?php echo $sc_seq_vert ?> css_fecha_prescripcion__line" style="<?php echo $sStyleReadLab_fecha_prescripcion_; ?>"><?php echo $this->form_format_readonly("fecha_prescripcion_", $this->form_encode_input($fecha_prescripcion_)); ?></span><span id="id_read_off_fecha_prescripcion_<?php echo $sc_seq_vert ?>" class="css_read_off_fecha_prescripcion_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fecha_prescripcion_; ?>"><?php
$tmp_form_data = $this->field_config['fecha_prescripcion_']['date_format'];
$tmp_form_data = str_replace('aaaa', 'yyyy', $tmp_form_data);
$tmp_form_data = str_replace('dd'  , $this->Ini->Nm_lang['lang_othr_date_days'], $tmp_form_data);
$tmp_form_data = str_replace('mm'  , $this->Ini->Nm_lang['lang_othr_date_mnth'], $tmp_form_data);
$tmp_form_data = str_replace('yyyy', $this->Ini->Nm_lang['lang_othr_date_year'], $tmp_form_data);
$tmp_form_data = str_replace('hh'  , $this->Ini->Nm_lang['lang_othr_date_hour'], $tmp_form_data);
$tmp_form_data = str_replace('ii'  , $this->Ini->Nm_lang['lang_othr_date_mint'], $tmp_form_data);
$tmp_form_data = str_replace('ss'  , $this->Ini->Nm_lang['lang_othr_date_scnd'], $tmp_form_data);
$tmp_form_data = str_replace(';'   , ' '                                       , $tmp_form_data);
?>

 <input class="sc-js-input scFormObjectOddMult css_fecha_prescripcion__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_fecha_prescripcion_<?php echo $sc_seq_vert ?>" type=text name="fecha_prescripcion_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($fecha_prescripcion_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fecha_prescripcion_']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fecha_prescripcion_']['date_format']; ?>', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fecha_prescripcion_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_prescripcion_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['fecha_procedimientos_']) && $this->nmgp_cmp_hidden['fecha_procedimientos_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fecha_procedimientos_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($fecha_procedimientos_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_fecha_procedimientos__line" id="hidden_field_data_fecha_procedimientos_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_fecha_procedimientos_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_fecha_procedimientos__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_fecha_procedimientos_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fecha_procedimientos_"]) &&  $this->nmgp_cmp_readonly["fecha_procedimientos_"] == "on") { 

 ?>
<input type="hidden" name="fecha_procedimientos_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($fecha_procedimientos_) . "\">" . $fecha_procedimientos_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_fecha_procedimientos_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-fecha_procedimientos_<?php echo $sc_seq_vert ?> css_fecha_procedimientos__line" style="<?php echo $sStyleReadLab_fecha_procedimientos_; ?>"><?php echo $this->form_format_readonly("fecha_procedimientos_", $this->form_encode_input($fecha_procedimientos_)); ?></span><span id="id_read_off_fecha_procedimientos_<?php echo $sc_seq_vert ?>" class="css_read_off_fecha_procedimientos_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fecha_procedimientos_; ?>"><?php
$tmp_form_data = $this->field_config['fecha_procedimientos_']['date_format'];
$tmp_form_data = str_replace('aaaa', 'yyyy', $tmp_form_data);
$tmp_form_data = str_replace('dd'  , $this->Ini->Nm_lang['lang_othr_date_days'], $tmp_form_data);
$tmp_form_data = str_replace('mm'  , $this->Ini->Nm_lang['lang_othr_date_mnth'], $tmp_form_data);
$tmp_form_data = str_replace('yyyy', $this->Ini->Nm_lang['lang_othr_date_year'], $tmp_form_data);
$tmp_form_data = str_replace('hh'  , $this->Ini->Nm_lang['lang_othr_date_hour'], $tmp_form_data);
$tmp_form_data = str_replace('ii'  , $this->Ini->Nm_lang['lang_othr_date_mint'], $tmp_form_data);
$tmp_form_data = str_replace('ss'  , $this->Ini->Nm_lang['lang_othr_date_scnd'], $tmp_form_data);
$tmp_form_data = str_replace(';'   , ' '                                       , $tmp_form_data);
?>

 <input class="sc-js-input scFormObjectOddMult css_fecha_procedimientos__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_fecha_procedimientos_<?php echo $sc_seq_vert ?>" type=text name="fecha_procedimientos_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($fecha_procedimientos_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fecha_procedimientos_']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fecha_procedimientos_']['date_format']; ?>', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fecha_procedimientos_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_procedimientos_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['fecha_recomendacion_']) && $this->nmgp_cmp_hidden['fecha_recomendacion_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fecha_recomendacion_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($fecha_recomendacion_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_fecha_recomendacion__line" id="hidden_field_data_fecha_recomendacion_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_fecha_recomendacion_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_fecha_recomendacion__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_fecha_recomendacion_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fecha_recomendacion_"]) &&  $this->nmgp_cmp_readonly["fecha_recomendacion_"] == "on") { 

 ?>
<input type="hidden" name="fecha_recomendacion_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($fecha_recomendacion_) . "\">" . $fecha_recomendacion_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_fecha_recomendacion_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-fecha_recomendacion_<?php echo $sc_seq_vert ?> css_fecha_recomendacion__line" style="<?php echo $sStyleReadLab_fecha_recomendacion_; ?>"><?php echo $this->form_format_readonly("fecha_recomendacion_", $this->form_encode_input($fecha_recomendacion_)); ?></span><span id="id_read_off_fecha_recomendacion_<?php echo $sc_seq_vert ?>" class="css_read_off_fecha_recomendacion_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fecha_recomendacion_; ?>"><?php
$tmp_form_data = $this->field_config['fecha_recomendacion_']['date_format'];
$tmp_form_data = str_replace('aaaa', 'yyyy', $tmp_form_data);
$tmp_form_data = str_replace('dd'  , $this->Ini->Nm_lang['lang_othr_date_days'], $tmp_form_data);
$tmp_form_data = str_replace('mm'  , $this->Ini->Nm_lang['lang_othr_date_mnth'], $tmp_form_data);
$tmp_form_data = str_replace('yyyy', $this->Ini->Nm_lang['lang_othr_date_year'], $tmp_form_data);
$tmp_form_data = str_replace('hh'  , $this->Ini->Nm_lang['lang_othr_date_hour'], $tmp_form_data);
$tmp_form_data = str_replace('ii'  , $this->Ini->Nm_lang['lang_othr_date_mint'], $tmp_form_data);
$tmp_form_data = str_replace('ss'  , $this->Ini->Nm_lang['lang_othr_date_scnd'], $tmp_form_data);
$tmp_form_data = str_replace(';'   , ' '                                       , $tmp_form_data);
?>

 <input class="sc-js-input scFormObjectOddMult css_fecha_recomendacion__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_fecha_recomendacion_<?php echo $sc_seq_vert ?>" type=text name="fecha_recomendacion_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($fecha_recomendacion_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fecha_recomendacion_']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fecha_recomendacion_']['date_format']; ?>', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fecha_recomendacion_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_recomendacion_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





   </tr>
<?php   
        if (isset($sCheckRead_cita_))
       {
           $this->nmgp_cmp_readonly['cita_'] = $sCheckRead_cita_;
       }
       if ('display: none;' == $sStyleHidden_cita_)
       {
           $this->nmgp_cmp_hidden['cita_'] = 'off';
       }
       if (isset($sCheckRead_fecha_agenda_))
       {
           $this->nmgp_cmp_readonly['fecha_agenda_'] = $sCheckRead_fecha_agenda_;
       }
       if ('display: none;' == $sStyleHidden_fecha_agenda_)
       {
           $this->nmgp_cmp_hidden['fecha_agenda_'] = 'off';
       }
       if (isset($sCheckRead_fecha_))
       {
           $this->nmgp_cmp_readonly['fecha_'] = $sCheckRead_fecha_;
       }
       if ('display: none;' == $sStyleHidden_fecha_)
       {
           $this->nmgp_cmp_hidden['fecha_'] = 'off';
       }
       if (isset($sCheckRead_fecha_evolucion_))
       {
           $this->nmgp_cmp_readonly['fecha_evolucion_'] = $sCheckRead_fecha_evolucion_;
       }
       if ('display: none;' == $sStyleHidden_fecha_evolucion_)
       {
           $this->nmgp_cmp_hidden['fecha_evolucion_'] = 'off';
       }
       if (isset($sCheckRead_fecha_orden_imagenes_))
       {
           $this->nmgp_cmp_readonly['fecha_orden_imagenes_'] = $sCheckRead_fecha_orden_imagenes_;
       }
       if ('display: none;' == $sStyleHidden_fecha_orden_imagenes_)
       {
           $this->nmgp_cmp_hidden['fecha_orden_imagenes_'] = 'off';
       }
       if (isset($sCheckRead_fecha_orden_interconsulta_))
       {
           $this->nmgp_cmp_readonly['fecha_orden_interconsulta_'] = $sCheckRead_fecha_orden_interconsulta_;
       }
       if ('display: none;' == $sStyleHidden_fecha_orden_interconsulta_)
       {
           $this->nmgp_cmp_hidden['fecha_orden_interconsulta_'] = 'off';
       }
       if (isset($sCheckRead_fecha_orden_paraclinicos_))
       {
           $this->nmgp_cmp_readonly['fecha_orden_paraclinicos_'] = $sCheckRead_fecha_orden_paraclinicos_;
       }
       if ('display: none;' == $sStyleHidden_fecha_orden_paraclinicos_)
       {
           $this->nmgp_cmp_hidden['fecha_orden_paraclinicos_'] = 'off';
       }
       if (isset($sCheckRead_fecha_prescripcion_))
       {
           $this->nmgp_cmp_readonly['fecha_prescripcion_'] = $sCheckRead_fecha_prescripcion_;
       }
       if ('display: none;' == $sStyleHidden_fecha_prescripcion_)
       {
           $this->nmgp_cmp_hidden['fecha_prescripcion_'] = 'off';
       }
       if (isset($sCheckRead_fecha_procedimientos_))
       {
           $this->nmgp_cmp_readonly['fecha_procedimientos_'] = $sCheckRead_fecha_procedimientos_;
       }
       if ('display: none;' == $sStyleHidden_fecha_procedimientos_)
       {
           $this->nmgp_cmp_hidden['fecha_procedimientos_'] = 'off';
       }
       if (isset($sCheckRead_fecha_recomendacion_))
       {
           $this->nmgp_cmp_readonly['fecha_recomendacion_'] = $sCheckRead_fecha_recomendacion_;
       }
       if ('display: none;' == $sStyleHidden_fecha_recomendacion_)
       {
           $this->nmgp_cmp_hidden['fecha_recomendacion_'] = 'off';
       }

   }
   if ($Line_Add) 
   { 
       $this->New_Line = ob_get_contents();
       ob_end_clean();
       $this->nmgp_opcao = $guarda_nmgp_opcao;
       $this->form_vert_gs_form_mtto_fechas = $guarda_form_vert_gs_form_mtto_fechas;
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
<tr id="sc-id-required-row"><td class="scFormPageText">
<span class="scFormRequiredOddColorMult">* <?php echo $this->Ini->Nm_lang['lang_othr_reqr']; ?></span>
</td></tr> 
<tr><td>
<?php
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['run_iframe'] != "R")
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
              $obj_sel = ($this->sc_max_reg == '25') ? " selected" : "";
?> 
           <option value="25" <?php echo $obj_sel ?>>25</option>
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
       <?php echo nmButtonOutput($this->arr_buttons, "binicio", "scBtnFn_sys_format_ini()", "scBtnFn_sys_format_ini()", "sc_b_ini_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-5", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && ('total' != $this->form_paginacao)) {
        $sCondStyle = ($this->nmgp_botoes['back'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bretorna", "scBtnFn_sys_format_ret()", "scBtnFn_sys_format_ret()", "sc_b_ret_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-6", "", "");?>
 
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
       <?php echo nmButtonOutput($this->arr_buttons, "bavanca", "scBtnFn_sys_format_ava()", "scBtnFn_sys_format_ava()", "sc_b_avc_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-7", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && ('total' != $this->form_paginacao)) {
        $sCondStyle = ($this->nmgp_botoes['last'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bfinal", "scBtnFn_sys_format_fim()", "scBtnFn_sys_format_fim()", "sc_b_fim_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-8", "", "");?>
 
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['run_iframe'] != "R")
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
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['run_iframe'] != "F") { if ('parcial' == $this->form_paginacao) {?><script>summary_atualiza(<?php echo ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['reg_start'] + 1). ", " . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['reg_qtd'] . ", " . ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['total'] + 1)?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['run_iframe'] != "F") { if ('total' == $this->form_paginacao) {?><script>summary_atualiza(1, <?php echo $this->sc_max_reg . ", " . $this->sc_max_reg?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['run_iframe'] != "F") { ?><script>navpage_atualiza('<?php echo $this->SC_nav_page ?>');</script><?php } ?>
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
if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['run_modal']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['run_modal'])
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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("gs_form_mtto_fechas");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("gs_form_mtto_fechas");
 parent.scAjaxDetailHeight("gs_form_mtto_fechas", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("gs_form_mtto_fechas", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("gs_form_mtto_fechas", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['sc_modal'])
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
	function scBtnFn_sys_format_alt() {
		if ($("#sc_b_upd_t.sc-unique-btn-1").length && $("#sc_b_upd_t.sc-unique-btn-1").is(":visible")) {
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
		if ($("#sc_b_sai_t.sc-unique-btn-2").length && $("#sc_b_sai_t.sc-unique-btn-2").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-3").length && $("#sc_b_sai_t.sc-unique-btn-3").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-4").length && $("#sc_b_sai_t.sc-unique-btn-4").is(":visible")) {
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
		if ($("#sc_b_ini_b.sc-unique-btn-5").length && $("#sc_b_ini_b.sc-unique-btn-5").is(":visible")) {
			nm_move ('inicio');
			 return;
		}
	}
	function scBtnFn_sys_format_ret() {
		if ($("#sc_b_ret_b.sc-unique-btn-6").length && $("#sc_b_ret_b.sc-unique-btn-6").is(":visible")) {
			nm_move ('retorna');
			 return;
		}
	}
	function scBtnFn_sys_format_ava() {
		if ($("#sc_b_avc_b.sc-unique-btn-7").length && $("#sc_b_avc_b.sc-unique-btn-7").is(":visible")) {
			nm_move ('avanca');
			 return;
		}
	}
	function scBtnFn_sys_format_fim() {
		if ($("#sc_b_fim_b.sc-unique-btn-8").length && $("#sc_b_fim_b.sc-unique-btn-8").is(":visible")) {
			nm_move ('final');
			 return;
		}
	}
</script>
<?php
$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_mtto_fechas']['buttonStatus'] = $this->nmgp_botoes;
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
