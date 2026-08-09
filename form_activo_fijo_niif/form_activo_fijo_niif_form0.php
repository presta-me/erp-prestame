<?php
class form_activo_fijo_niif_form extends form_activo_fijo_niif_apl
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

?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

<html<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmi_titl'] . " - activo_fijo_valores"); } else { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmu_titl'] . " - activo_fijo_valores"); } ?></TITLE>
 <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
 <META http-equiv="Expires" content="Fri, Jan 01 1900 00:00:00 GMT"/>
 <META http-equiv="Last-Modified" content="<?php echo gmdate("D, d M Y H:i:s"); ?> GMT"/>
 <META http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate"/>
 <META http-equiv="Cache-Control" content="post-check=0, pre-check=0"/>
 <META http-equiv="Pragma" content="no-cache"/>
 <link rel="shortcut icon" href="../_lib/img/scriptcase__NM__ico__NM__favicon.ico">
<?php
header("X-XSS-Protection: 0");
?>
 <link rel="stylesheet" href="<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/thickbox/thickbox.css" type="text/css" media="screen" />
 <SCRIPT type="text/javascript">
  var sc_pathToTB = '<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/thickbox/';
  var sc_tbLangClose = "<?php echo html_entity_decode($this->Ini->Nm_lang["lang_tb_close"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>";
  var sc_tbLangEsc = "<?php echo html_entity_decode($this->Ini->Nm_lang["lang_tb_esc"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>";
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
<?php
if ($this->Embutida_form && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['sc_modal'] && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['sc_redir_atualiz']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['sc_redir_atualiz'] == 'ok')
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
        <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/jquery/js/jquery.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/jquery/js/jquery-ui.js"></SCRIPT>
 <link rel="stylesheet" href="<?php echo $this->Ini->path_prod ?>/third/jquery/css/smoothness/jquery-ui.css" type="text/css" media="screen" />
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
  #quicksearchph_t {
   position: relative;
  }
  #quicksearchph_t img {
   position: absolute;
   top: 0;
   right: 0;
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
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>scInput.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.scInput.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.scInput2.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.fieldSelection.js"></SCRIPT>
 <?php
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['embutida_pdf']))
 {
 ?>
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_form.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_form<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_tab.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_tab<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/buttons/<?php echo $this->Ini->Str_btn_form . '/' . $this->Ini->Str_btn_form ?>.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_calendar.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_calendar<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" />
<?php
   include_once("../_lib/css/" . $this->Ini->str_schema_all . "_tab.php");
 }
?>
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>form_activo_fijo_niif/form_activo_fijo_niif_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("form_activo_fijo_niif_sajax_js.php");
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
var Nav_binicio_off = "<?php echo $this->arr_buttons['binicio_off']['type']; ?>";
var Nav_bavanca     = "<?php echo $this->arr_buttons['bavanca']['type']; ?>";
var Nav_bavanca_off = "<?php echo $this->arr_buttons['bavanca_off']['type']; ?>";
var Nav_bretorna    = "<?php echo $this->arr_buttons['bretorna']['type']; ?>";
var Nav_bretorna_off = "<?php echo $this->arr_buttons['bretorna_off']['type']; ?>";
var Nav_bfinal      = "<?php echo $this->arr_buttons['bfinal']['type']; ?>";
var Nav_bfinal_off  = "<?php echo $this->arr_buttons['bfinal_off']['type']; ?>";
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
       $("#sc_b_ini_" + str_pos).show();
       $("#sc_b_ini_off_" + str_pos).hide().prop("disabled", false);
       $("#gbl_sc_b_ini_" + str_pos).show();
       $("#gbl_sc_b_ini_off_" + str_pos).hide();
<?php
    }
    if ($this->nmgp_botoes['back'] == "on")
    {
?>
       $("#sc_b_ret_" + str_pos).show();
       $("#sc_b_ret_off_" + str_pos).hide().prop("disabled", false);
       $("#gbl_sc_b_ret_" + str_pos).show();
       $("#gbl_sc_b_ret_off_" + str_pos).hide();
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
       $("#sc_b_ini_" + str_pos).hide();
       $("#sc_b_ini_off_" + str_pos).prop("disabled", true).show();
       $("#gbl_sc_b_ini_" + str_pos).hide();
       $("#gbl_sc_b_ini_off_" + str_pos).show();
<?php
    }
    if ($this->nmgp_botoes['back'] == "on")
    {
?>
       $("#sc_b_ret_" + str_pos).hide();
       $("#sc_b_ret_off_" + str_pos).prop("disabled", true).show();
       $("#gbl_sc_b_ret_" + str_pos).hide();
       $("#gbl_sc_b_ret_off_" + str_pos).show();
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
       $("#sc_b_fim_" + str_pos).show();
       $("#sc_b_fim_off_" + str_pos).hide().prop("disabled", false);
       $("#gbl_sc_b_fim_" + str_pos).show();
       $("#gbl_sc_b_fim_off_" + str_pos).hide();
<?php
    }
    if ($this->nmgp_botoes['forward'] == "on")
    {
?>
       $("#sc_b_avc_" + str_pos).show();
       $("#sc_b_avc_off_" + str_pos).hide().prop("disabled", false);
       $("#gbl_sc_b_avc_" + str_pos).show();
       $("#gbl_sc_b_avc_off_" + str_pos).hide();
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
       $("#sc_b_fim_" + str_pos).hide();
       $("#sc_b_fim_off_" + str_pos).prop("disabled", true).show();
       $("#gbl_sc_b_fim_" + str_pos).hide();
       $("#gbl_sc_b_fim_off_" + str_pos).show();
<?php
    }
    if ($this->nmgp_botoes['forward'] == "on")
    {
?>
       $("#sc_b_avc_" + str_pos).hide();
       $("#sc_b_avc_off_" + str_pos).prop("disabled", true).show();
       $("#gbl_sc_b_avc_" + str_pos).hide();
       $("#gbl_sc_b_avc_off_" + str_pos).show();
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

include_once('form_activo_fijo_niif_jquery.php');

?>

 var scQSInit = true;
 var scQSPos  = {};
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
     scQuickSearchInit(false, '');
     if (document.getElementById('SC_fast_search_t')) {
         scQuickSearchKeyUp('t', null);
     }
     scQSInit = false;
   });
   function scQuickSearchSubmit_t() {
     nm_move('fast_search', 't');
   }

   function scQuickSearchInit(bPosOnly, sPos) {
     if (!bPosOnly) {
       if (document.getElementById('SC_fast_search_t')) {
           if ('' == sPos || 't' == sPos) {
               scQuickSearchSize('SC_fast_search_t', 'SC_fast_search_close_t', 'SC_fast_search_submit_t', 'quicksearchph_t');
           }
       }
     }
   }
   function scQuickSearchSize(sIdInput, sIdClose, sIdSubmit, sPlaceHolder) {
     var oInput = $('#' + sIdInput),
         oClose = $('#' + sIdClose),
         oSubmit = $('#' + sIdSubmit),
         oPlace = $('#' + sPlaceHolder),
         iInputP = parseInt(oInput.css('padding-right')) || 0,
         iInputB = parseInt(oInput.css('border-right-width')) || 0,
         iInputW = oInput.outerWidth(),
         iPlaceW = oPlace.outerWidth(),
         oInputO = oInput.offset(),
         oPlaceO = oPlace.offset(),
         iNewRight;
     iNewRight = (iPlaceW - iInputW) - (oInputO.left - oPlaceO.left) + iInputB + 1;
     oInput.css({
       'height': Math.max(oInput.height(), 16) + 'px',
       'padding-right': iInputP + 16 + <?php echo $this->Ini->Str_qs_image_padding ?> + 'px'
     });
     oClose.css({
       'right': iNewRight + <?php echo $this->Ini->Str_qs_image_padding ?> + 'px',
       'cursor': 'pointer'
     });
     oSubmit.css({
       'right': iNewRight + <?php echo $this->Ini->Str_qs_image_padding ?> + 'px',
       'cursor': 'pointer'
     });
   }
   function scQuickSearchKeyUp(sPos, e) {
     if ('' != scQSInitVal && $('#SC_fast_search_' + sPos).val() == scQSInitVal && scQSInit) {
       $('#SC_fast_search_close_' + sPos).show();
       $('#SC_fast_search_submit_' + sPos).hide();
     }
     else {
       $('#SC_fast_search_close_' + sPos).hide();
       $('#SC_fast_search_submit_' + sPos).show();
     }
     if (null != e) {
       var keyPressed = e.charCode || e.keyCode || e.which;
       if (13 == keyPressed) {
         if ('t' == sPos) scQuickSearchSubmit_t();
       }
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

</script>
</HEAD>
<?php
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['recarga'];
}
if ('novo' == $opcao_botoes && $this->Embutida_form)
{
    $opcao_botoes = 'inicio';
}
?>
<body class="scFormPage" style="<?php echo $str_iframe_body; ?>">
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
 include_once("form_activo_fijo_niif_js0.php");
?>
<script type="text/javascript"> 
  sc_quant_excl = <?php echo count($sc_check_excl); ?>; 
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
<input type="hidden" name="script_case_session" value="<?php  echo $this->form_encode_input(session_id()); ?>">
<input type="hidden" name="NM_cancel_return_new" value="<?php echo $this->NM_cancel_return_new ?>">
<input type="hidden" name="csrf_token" value="<?php echo $this->scCsrfGetToken() ?>" />
<?php
$_SESSION['scriptcase']['error_span_title']['form_activo_fijo_niif'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['form_activo_fijo_niif'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
?>
<div style="display: none; position: absolute; z-index: 1000" id="id_error_display_table_frame">
<table class="scFormErrorTable">
<tr><?php if ($this->Ini->Error_icon_span && '' != $this->Ini->Err_ico_title) { ?><td style="padding: 0px" rowspan="2"><img src="<?php echo $this->Ini->path_icones; ?>/<?php echo $this->Ini->Err_ico_title; ?>" style="border-width: 0px" align="top"></td><?php } ?><td class="scFormErrorTitle"><table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormErrorTitleFont" style="padding: 0px; vertical-align: top; width: 100%"><?php if (!$this->Ini->Error_icon_span && '' != $this->Ini->Err_ico_title) { ?><img src="<?php echo $this->Ini->path_icones; ?>/<?php echo $this->Ini->Err_ico_title; ?>" style="border-width: 0px" align="top">&nbsp;<?php } ?><?php echo $this->Ini->Nm_lang['lang_errm_errt'] ?></td><td style="padding: 0px; vertical-align: top"><?php echo nmButtonOutput($this->arr_buttons, "berrm_clse", "scAjaxHideErrorDisplay('table')", "scAjaxHideErrorDisplay('table')", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</td></tr></table></td></tr>
<tr><td class="scFormErrorMessage"><span id="id_error_display_table_text"></span></td></tr>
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
<script type="text/javascript">
var scMsgDefTitle = "<?php echo $this->Ini->Nm_lang['lang_usr_lang_othr_msgs_titl']; ?>";
var scMsgDefButton = "Ok";
var scMsgDefClick = "close";
var scMsgDefScInit = "<?php echo $this->Ini->page; ?>";
</script>
<table id="main_table_form"  align="center" cellpadding=0 cellspacing=0 >
 <tr>
  <td>
  <div class="scFormBorder">
   <table width='100%' cellspacing=0 cellpadding=0>
<?php
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['dashboard_info']['maximized']))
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
        	<td id="lin1_col1" class="scFormHeaderFont"><span><?php if ($this->nmgp_opcao == "novo") { echo "" . $this->Ini->Nm_lang['lang_othr_frmi_titl'] . " - activo_fijo_valores"; } else { echo "" . $this->Ini->Nm_lang['lang_othr_frmu_titl'] . " - activo_fijo_valores"; } ?></span></td>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['run_iframe'] != "R")
{
    $NM_btn = false;
      if ($this->nmgp_botoes['qsearch'] == "on" && $opcao_botoes != "novo")
      {
          $OPC_cmp = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['fast_search'][0] : "";
          $OPC_arg = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['fast_search'][1] : "";
          $OPC_dat = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['fast_search'][2] : "";
?> 
           <script type="text/javascript">var change_fast_t = "";</script>
          <input type="hidden" name="nmgp_fast_search_t" value="SC_all_Cmp">
          <input type="hidden" name="nmgp_cond_fast_search_t" value="qp">
          <script type="text/javascript">var scQSInitVal = "<?php echo $OPC_dat ?>";</script>
          <span id="quicksearchph_t">
           <input type="text" id="SC_fast_search_t" class="scFormToolbarInput" style="vertical-align: middle" name="nmgp_arg_fast_search_t" value="<?php echo $this->form_encode_input($OPC_dat) ?>" size="10" onChange="change_fast_t = 'CH';" alt="{maxLength: 255}" placeholder="<?php echo $this->Ini->Nm_lang['lang_othr_qk_watermark'] ?>">
           <img style="position: absolute; display: none; height: 16px; width: 16px" id="SC_fast_search_close_t" src="<?php echo $this->Ini->path_botoes ?>/<?php echo $this->Ini->Img_qs_clean; ?>" onclick="document.getElementById('SC_fast_search_t').value = '__Clear_Fast__'; nm_move('fast_search', 't');">
           <img style="position: absolute; display: none; height: 16px; width: 16px" id="SC_fast_search_submit_t" src="<?php echo $this->Ini->path_botoes ?>/<?php echo $this->Ini->Img_qs_search; ?>" onclick="scQuickSearchSubmit_t();">
          </span>
<?php 
      }
?> 
     </td> 
     <td nowrap align="center" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
    if ($this->Embutida_form) {
        $sCondStyle = ($this->nmgp_botoes['new'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bnovo", "do_ajax_form_activo_fijo_niif_add_new_line(); return false;", "do_ajax_form_activo_fijo_niif_add_new_line(); return false;", "sc_b_new_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-1", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!isset($this->Grid_editavel) || !$this->Grid_editavel) && (!$this->Embutida_form) && (!$this->Embutida_call || $this->Embutida_multi)) {
        $sCondStyle = ($this->nmgp_botoes['new'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bnovo", "nm_move ('novo');", "nm_move ('novo');", "sc_b_new_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-2", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!isset($this->Grid_editavel) || !$this->Grid_editavel) && (!$this->Embutida_form) && (!$this->Embutida_call || $this->Embutida_multi)) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bincluir", "nm_atualiza ('incluir');", "nm_atualiza ('incluir');", "sc_b_ins_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-3", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!$this->Embutida_call || $this->sc_evento == "novo" || $this->sc_evento == "insert" || $this->sc_evento == "incluir")) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on" && $this->nmgp_botoes['cancel'] == "on") && ($this->nm_flag_saida_novo != "S" || $this->nmgp_botoes['exit'] != "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bcancelar", "" . $this->NM_cancel_insert_new . " document.F5.submit();", "" . $this->NM_cancel_insert_new . " document.F5.submit();", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-4", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!isset($this->Grid_editavel) || !$this->Grid_editavel) && (!$this->Embutida_form) && (!$this->Embutida_call || $this->Embutida_multi)) {
        $sCondStyle = ($this->nmgp_botoes['update'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "balterar", "nm_atualiza ('alterar');", "nm_atualiza ('alterar');", "sc_b_upd_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-5", "", "");?>
 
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
       <?php echo nmButtonOutput($this->arr_buttons, "bhelp", "window.open('" . $this->url_webhelp. "', '', 'resizable, scrollbars'); ", "window.open('" . $this->url_webhelp. "', '', 'resizable, scrollbars'); ", "", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && ($nm_apl_dependente != 1 || $this->nm_Start_new) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['run_iframe'] != "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = (($this->nm_flag_saida_novo == "S" || ($this->nm_Start_new && !$this->aba_iframe)) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "document.F5.action='" . $nm_url_saida. "'; document.F5.submit();", "document.F5.action='" . $nm_url_saida. "'; document.F5.submit();", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-6", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['run_iframe'] == "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = ($this->nm_flag_saida_novo == "S" && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "document.F5.action='" . $nm_url_saida. "'; document.F5.submit();", "document.F5.action='" . $nm_url_saida. "'; document.F5.submit();", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-7", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-8", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-9", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-10", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['empty_filter'] = true;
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
   if (!isset($this->nmgp_cmp_hidden['id_']))
   {
       $this->nmgp_cmp_hidden['id_'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['id_activo_']))
   {
       $this->nmgp_cmp_hidden['id_activo_'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['res_mes_']))
   {
       $this->nmgp_cmp_hidden['res_mes_'] = 'off';
   }
?>
<TABLE align="center" id="hidden_bloco_0" class="scFormTable" width="100%" style="height: 100%;">   <tr>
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

    <TD class="scFormLabelOddMult" style="display: none;" <?php echo $Col_span ?>> &nbsp; </TD>
   
   <?php if ($this->Embutida_form && $this->nmgp_botoes['insert'] == "on") {?>
    <TD class="scFormLabelOddMult"  width="10">  </TD>
   <?php }?>
   <?php if ($this->Embutida_form && $this->nmgp_botoes['insert'] != "on") {?>
    <TD class="scFormLabelOddMult"  width="10"> &nbsp; </TD>
   <?php }?>
   <?php if (isset($this->nmgp_cmp_hidden['fecha_']) && $this->nmgp_cmp_hidden['fecha_'] == 'off') { $sStyleHidden_fecha_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['fecha_']) || $this->nmgp_cmp_hidden['fecha_'] == 'on') {
      if (!isset($this->nm_new_label['fecha_'])) {
          $this->nm_new_label['fecha_'] = "Fecha"; } ?>

    <TD class="scFormLabelOddMult css_fecha__label" id="hidden_field_label_fecha_" style="<?php echo $sStyleHidden_fecha_; ?>" > <?php echo $this->nm_new_label['fecha_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['valor_comer_']) && $this->nmgp_cmp_hidden['valor_comer_'] == 'off') { $sStyleHidden_valor_comer_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['valor_comer_']) || $this->nmgp_cmp_hidden['valor_comer_'] == 'on') {
      if (!isset($this->nm_new_label['valor_comer_'])) {
          $this->nm_new_label['valor_comer_'] = "Valor Comercial"; } ?>

    <TD class="scFormLabelOddMult css_valor_comer__label" id="hidden_field_label_valor_comer_" style="<?php echo $sStyleHidden_valor_comer_; ?>" > <?php echo $this->nm_new_label['valor_comer_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['valorizacion_']) && $this->nmgp_cmp_hidden['valorizacion_'] == 'off') { $sStyleHidden_valorizacion_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['valorizacion_']) || $this->nmgp_cmp_hidden['valorizacion_'] == 'on') {
      if (!isset($this->nm_new_label['valorizacion_'])) {
          $this->nm_new_label['valorizacion_'] = "Valorizacion"; } ?>

    <TD class="scFormLabelOddMult css_valorizacion__label" id="hidden_field_label_valorizacion_" style="<?php echo $sStyleHidden_valorizacion_; ?>" > <?php echo $this->nm_new_label['valorizacion_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['valor_deterioro_']) && $this->nmgp_cmp_hidden['valor_deterioro_'] == 'off') { $sStyleHidden_valor_deterioro_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['valor_deterioro_']) || $this->nmgp_cmp_hidden['valor_deterioro_'] == 'on') {
      if (!isset($this->nm_new_label['valor_deterioro_'])) {
          $this->nm_new_label['valor_deterioro_'] = "Valor Deterioro"; } ?>

    <TD class="scFormLabelOddMult css_valor_deterioro__label" id="hidden_field_label_valor_deterioro_" style="<?php echo $sStyleHidden_valor_deterioro_; ?>" > <?php echo $this->nm_new_label['valor_deterioro_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['m_depreciacion_']) && $this->nmgp_cmp_hidden['m_depreciacion_'] == 'off') { $sStyleHidden_m_depreciacion_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['m_depreciacion_']) || $this->nmgp_cmp_hidden['m_depreciacion_'] == 'on') {
      if (!isset($this->nm_new_label['m_depreciacion_'])) {
          $this->nm_new_label['m_depreciacion_'] = "Metodo Depreciacion"; } ?>

    <TD class="scFormLabelOddMult css_m_depreciacion__label" id="hidden_field_label_m_depreciacion_" style="<?php echo $sStyleHidden_m_depreciacion_; ?>" > <?php echo $this->nm_new_label['m_depreciacion_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['tipo_depre_']) && $this->nmgp_cmp_hidden['tipo_depre_'] == 'off') { $sStyleHidden_tipo_depre_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['tipo_depre_']) || $this->nmgp_cmp_hidden['tipo_depre_'] == 'on') {
      if (!isset($this->nm_new_label['tipo_depre_'])) {
          $this->nm_new_label['tipo_depre_'] = "Tipo Depreciacion"; } ?>

    <TD class="scFormLabelOddMult css_tipo_depre__label" id="hidden_field_label_tipo_depre_" style="<?php echo $sStyleHidden_tipo_depre_; ?>" > <?php echo $this->nm_new_label['tipo_depre_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['tiempo_depre_']) && $this->nmgp_cmp_hidden['tiempo_depre_'] == 'off') { $sStyleHidden_tiempo_depre_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['tiempo_depre_']) || $this->nmgp_cmp_hidden['tiempo_depre_'] == 'on') {
      if (!isset($this->nm_new_label['tiempo_depre_'])) {
          $this->nm_new_label['tiempo_depre_'] = "Vida Util (Meses)"; } ?>

    <TD class="scFormLabelOddMult css_tiempo_depre__label" id="hidden_field_label_tiempo_depre_" style="<?php echo $sStyleHidden_tiempo_depre_; ?>" > <?php echo $this->nm_new_label['tiempo_depre_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['valor_depre_']) && $this->nmgp_cmp_hidden['valor_depre_'] == 'off') { $sStyleHidden_valor_depre_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['valor_depre_']) || $this->nmgp_cmp_hidden['valor_depre_'] == 'on') {
      if (!isset($this->nm_new_label['valor_depre_'])) {
          $this->nm_new_label['valor_depre_'] = "% Depreciacion"; } ?>

    <TD class="scFormLabelOddMult css_valor_depre__label" id="hidden_field_label_valor_depre_" style="<?php echo $sStyleHidden_valor_depre_; ?>" > <?php echo $this->nm_new_label['valor_depre_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['valor_salva_']) && $this->nmgp_cmp_hidden['valor_salva_'] == 'off') { $sStyleHidden_valor_salva_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['valor_salva_']) || $this->nmgp_cmp_hidden['valor_salva_'] == 'on') {
      if (!isset($this->nm_new_label['valor_salva_'])) {
          $this->nm_new_label['valor_salva_'] = "Valor Salvamento"; } ?>

    <TD class="scFormLabelOddMult css_valor_salva__label" id="hidden_field_label_valor_salva_" style="<?php echo $sStyleHidden_valor_salva_; ?>" > <?php echo $this->nm_new_label['valor_salva_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['uni_pro_']) && $this->nmgp_cmp_hidden['uni_pro_'] == 'off') { $sStyleHidden_uni_pro_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['uni_pro_']) || $this->nmgp_cmp_hidden['uni_pro_'] == 'on') {
      if (!isset($this->nm_new_label['uni_pro_'])) {
          $this->nm_new_label['uni_pro_'] = "Unidades Producidas"; } ?>

    <TD class="scFormLabelOddMult css_uni_pro__label" id="hidden_field_label_uni_pro_" style="<?php echo $sStyleHidden_uni_pro_; ?>" > <?php echo $this->nm_new_label['uni_pro_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['observacion_']) && $this->nmgp_cmp_hidden['observacion_'] == 'off') { $sStyleHidden_observacion_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['observacion_']) || $this->nmgp_cmp_hidden['observacion_'] == 'on') {
      if (!isset($this->nm_new_label['observacion_'])) {
          $this->nm_new_label['observacion_'] = "Observacion"; } ?>

    <TD class="scFormLabelOddMult css_observacion__label" id="hidden_field_label_observacion_" style="<?php echo $sStyleHidden_observacion_; ?>" > <?php echo $this->nm_new_label['observacion_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['id_activo_']) && $this->nmgp_cmp_hidden['id_activo_'] == 'off') { $sStyleHidden_id_activo_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['id_activo_']) || $this->nmgp_cmp_hidden['id_activo_'] == 'on') {
      if (!isset($this->nm_new_label['id_activo_'])) {
          $this->nm_new_label['id_activo_'] = "Id Activo"; } ?>

    <TD class="scFormLabelOddMult css_id_activo__label" id="hidden_field_label_id_activo_" style="<?php echo $sStyleHidden_id_activo_; ?>" > <?php echo $this->nm_new_label['id_activo_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['res_mes_']) && $this->nmgp_cmp_hidden['res_mes_'] == 'off') { $sStyleHidden_res_mes_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['res_mes_']) || $this->nmgp_cmp_hidden['res_mes_'] == 'on') {
      if (!isset($this->nm_new_label['res_mes_'])) {
          $this->nm_new_label['res_mes_'] = "Res Mes"; } ?>

    <TD class="scFormLabelOddMult css_res_mes__label" id="hidden_field_label_res_mes_" style="<?php echo $sStyleHidden_res_mes_; ?>" > <?php echo $this->nm_new_label['res_mes_'] ?> </TD>
   <?php } ?>

   <?php if ((!isset($this->nmgp_cmp_hidden['id_']) || $this->nmgp_cmp_hidden['id_'] == 'on') && ((isset($this->Embutida_form) && $this->Embutida_form) || ($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir"))) { 
      if (!isset($this->nm_new_label['id_'])) {
          $this->nm_new_label['id_'] = "Id"; } ?>

    <TD class="scFormLabelOddMult css_id__label" id="hidden_field_label_id_" style="<?php echo $sStyleHidden_id_; ?>" > <?php echo $this->nm_new_label['id_'] ?> </TD>
   <?php }?>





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
   if ($Line_Add) 
   { 
       ob_start();
       $iStart = sizeof($this->form_vert_form_activo_fijo_niif);
       $guarda_nmgp_opcao = $this->nmgp_opcao;
       $guarda_form_vert_form_activo_fijo_niif = $this->form_vert_form_activo_fijo_niif;
       $this->nmgp_opcao = 'novo';
   } 
   if ($this->Embutida_form && empty($this->form_vert_form_activo_fijo_niif))
   {
       $sc_seq_vert = 0;
   }
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['id_']))
           {
               $this->nmgp_cmp_readonly['id_'] = 'on';
           }
   foreach ($this->form_vert_form_activo_fijo_niif as $sc_seq_vert => $sc_lixo)
   {
       $this->loadRecordState($sc_seq_vert);
       $this->valor_tribu_ = $this->form_vert_form_activo_fijo_niif[$sc_seq_vert]['valor_tribu_'];
       $this->t_puc_ = $this->form_vert_form_activo_fijo_niif[$sc_seq_vert]['t_puc_'];
       if (isset($this->Embutida_ronly) && $this->Embutida_ronly && !$Line_Add)
       {
           $this->nmgp_cmp_readonly['fecha_'] = true;
           $this->nmgp_cmp_readonly['valor_comer_'] = true;
           $this->nmgp_cmp_readonly['valorizacion_'] = true;
           $this->nmgp_cmp_readonly['valor_deterioro_'] = true;
           $this->nmgp_cmp_readonly['m_depreciacion_'] = true;
           $this->nmgp_cmp_readonly['tipo_depre_'] = true;
           $this->nmgp_cmp_readonly['tiempo_depre_'] = true;
           $this->nmgp_cmp_readonly['valor_depre_'] = true;
           $this->nmgp_cmp_readonly['valor_salva_'] = true;
           $this->nmgp_cmp_readonly['uni_pro_'] = true;
           $this->nmgp_cmp_readonly['observacion_'] = true;
           $this->nmgp_cmp_readonly['id_activo_'] = true;
           $this->nmgp_cmp_readonly['res_mes_'] = true;
           $this->nmgp_cmp_readonly['id_'] = true;
       }
       elseif ($Line_Add)
       {
           if (!isset($this->nmgp_cmp_readonly['fecha_']) || $this->nmgp_cmp_readonly['fecha_'] != "on") {$this->nmgp_cmp_readonly['fecha_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['valor_comer_']) || $this->nmgp_cmp_readonly['valor_comer_'] != "on") {$this->nmgp_cmp_readonly['valor_comer_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['valorizacion_']) || $this->nmgp_cmp_readonly['valorizacion_'] != "on") {$this->nmgp_cmp_readonly['valorizacion_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['valor_deterioro_']) || $this->nmgp_cmp_readonly['valor_deterioro_'] != "on") {$this->nmgp_cmp_readonly['valor_deterioro_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['m_depreciacion_']) || $this->nmgp_cmp_readonly['m_depreciacion_'] != "on") {$this->nmgp_cmp_readonly['m_depreciacion_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['tipo_depre_']) || $this->nmgp_cmp_readonly['tipo_depre_'] != "on") {$this->nmgp_cmp_readonly['tipo_depre_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['tiempo_depre_']) || $this->nmgp_cmp_readonly['tiempo_depre_'] != "on") {$this->nmgp_cmp_readonly['tiempo_depre_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['valor_depre_']) || $this->nmgp_cmp_readonly['valor_depre_'] != "on") {$this->nmgp_cmp_readonly['valor_depre_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['valor_salva_']) || $this->nmgp_cmp_readonly['valor_salva_'] != "on") {$this->nmgp_cmp_readonly['valor_salva_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['uni_pro_']) || $this->nmgp_cmp_readonly['uni_pro_'] != "on") {$this->nmgp_cmp_readonly['uni_pro_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['observacion_']) || $this->nmgp_cmp_readonly['observacion_'] != "on") {$this->nmgp_cmp_readonly['observacion_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['id_activo_']) || $this->nmgp_cmp_readonly['id_activo_'] != "on") {$this->nmgp_cmp_readonly['id_activo_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['res_mes_']) || $this->nmgp_cmp_readonly['res_mes_'] != "on") {$this->nmgp_cmp_readonly['res_mes_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['id_']) || $this->nmgp_cmp_readonly['id_'] != "on") {$this->nmgp_cmp_readonly['id_'] = false;}
       }
              foreach ($this->form_vert_form_preenchimento[$sc_seq_vert] as $sCmpNome => $mCmpVal)
              {
                  eval("\$this->" . $sCmpNome . " = \$mCmpVal;");
              }
        $this->fecha_ = $this->form_vert_form_activo_fijo_niif[$sc_seq_vert]['fecha_']; 
       $fecha_ = $this->fecha_; 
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
       $this->valor_comer_ = $this->form_vert_form_activo_fijo_niif[$sc_seq_vert]['valor_comer_']; 
       $valor_comer_ = $this->valor_comer_; 
       $sStyleHidden_valor_comer_ = '';
       if (isset($sCheckRead_valor_comer_))
       {
           unset($sCheckRead_valor_comer_);
       }
       if (isset($this->nmgp_cmp_readonly['valor_comer_']))
       {
           $sCheckRead_valor_comer_ = $this->nmgp_cmp_readonly['valor_comer_'];
       }
       if (isset($this->nmgp_cmp_hidden['valor_comer_']) && $this->nmgp_cmp_hidden['valor_comer_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['valor_comer_']);
           $sStyleHidden_valor_comer_ = 'display: none;';
       }
       $bTestReadOnly_valor_comer_ = true;
       $sStyleReadLab_valor_comer_ = 'display: none;';
       $sStyleReadInp_valor_comer_ = '';
       if (isset($this->nmgp_cmp_readonly['valor_comer_']) && $this->nmgp_cmp_readonly['valor_comer_'] == 'on')
       {
           $bTestReadOnly_valor_comer_ = false;
           unset($this->nmgp_cmp_readonly['valor_comer_']);
           $sStyleReadLab_valor_comer_ = '';
           $sStyleReadInp_valor_comer_ = 'display: none;';
       }
       $this->valorizacion_ = $this->form_vert_form_activo_fijo_niif[$sc_seq_vert]['valorizacion_']; 
       $valorizacion_ = $this->valorizacion_; 
       $sStyleHidden_valorizacion_ = '';
       if (isset($sCheckRead_valorizacion_))
       {
           unset($sCheckRead_valorizacion_);
       }
       if (isset($this->nmgp_cmp_readonly['valorizacion_']))
       {
           $sCheckRead_valorizacion_ = $this->nmgp_cmp_readonly['valorizacion_'];
       }
       if (isset($this->nmgp_cmp_hidden['valorizacion_']) && $this->nmgp_cmp_hidden['valorizacion_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['valorizacion_']);
           $sStyleHidden_valorizacion_ = 'display: none;';
       }
       $bTestReadOnly_valorizacion_ = true;
       $sStyleReadLab_valorizacion_ = 'display: none;';
       $sStyleReadInp_valorizacion_ = '';
       if (isset($this->nmgp_cmp_readonly['valorizacion_']) && $this->nmgp_cmp_readonly['valorizacion_'] == 'on')
       {
           $bTestReadOnly_valorizacion_ = false;
           unset($this->nmgp_cmp_readonly['valorizacion_']);
           $sStyleReadLab_valorizacion_ = '';
           $sStyleReadInp_valorizacion_ = 'display: none;';
       }
       $this->valor_deterioro_ = $this->form_vert_form_activo_fijo_niif[$sc_seq_vert]['valor_deterioro_']; 
       $valor_deterioro_ = $this->valor_deterioro_; 
       $sStyleHidden_valor_deterioro_ = '';
       if (isset($sCheckRead_valor_deterioro_))
       {
           unset($sCheckRead_valor_deterioro_);
       }
       if (isset($this->nmgp_cmp_readonly['valor_deterioro_']))
       {
           $sCheckRead_valor_deterioro_ = $this->nmgp_cmp_readonly['valor_deterioro_'];
       }
       if (isset($this->nmgp_cmp_hidden['valor_deterioro_']) && $this->nmgp_cmp_hidden['valor_deterioro_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['valor_deterioro_']);
           $sStyleHidden_valor_deterioro_ = 'display: none;';
       }
       $bTestReadOnly_valor_deterioro_ = true;
       $sStyleReadLab_valor_deterioro_ = 'display: none;';
       $sStyleReadInp_valor_deterioro_ = '';
       if (isset($this->nmgp_cmp_readonly['valor_deterioro_']) && $this->nmgp_cmp_readonly['valor_deterioro_'] == 'on')
       {
           $bTestReadOnly_valor_deterioro_ = false;
           unset($this->nmgp_cmp_readonly['valor_deterioro_']);
           $sStyleReadLab_valor_deterioro_ = '';
           $sStyleReadInp_valor_deterioro_ = 'display: none;';
       }
       $this->m_depreciacion_ = $this->form_vert_form_activo_fijo_niif[$sc_seq_vert]['m_depreciacion_']; 
       $m_depreciacion_ = $this->m_depreciacion_; 
       $sStyleHidden_m_depreciacion_ = '';
       if (isset($sCheckRead_m_depreciacion_))
       {
           unset($sCheckRead_m_depreciacion_);
       }
       if (isset($this->nmgp_cmp_readonly['m_depreciacion_']))
       {
           $sCheckRead_m_depreciacion_ = $this->nmgp_cmp_readonly['m_depreciacion_'];
       }
       if (isset($this->nmgp_cmp_hidden['m_depreciacion_']) && $this->nmgp_cmp_hidden['m_depreciacion_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['m_depreciacion_']);
           $sStyleHidden_m_depreciacion_ = 'display: none;';
       }
       $bTestReadOnly_m_depreciacion_ = true;
       $sStyleReadLab_m_depreciacion_ = 'display: none;';
       $sStyleReadInp_m_depreciacion_ = '';
       if (isset($this->nmgp_cmp_readonly['m_depreciacion_']) && $this->nmgp_cmp_readonly['m_depreciacion_'] == 'on')
       {
           $bTestReadOnly_m_depreciacion_ = false;
           unset($this->nmgp_cmp_readonly['m_depreciacion_']);
           $sStyleReadLab_m_depreciacion_ = '';
           $sStyleReadInp_m_depreciacion_ = 'display: none;';
       }
       $this->tipo_depre_ = $this->form_vert_form_activo_fijo_niif[$sc_seq_vert]['tipo_depre_']; 
       $tipo_depre_ = $this->tipo_depre_; 
       $sStyleHidden_tipo_depre_ = '';
       if (isset($sCheckRead_tipo_depre_))
       {
           unset($sCheckRead_tipo_depre_);
       }
       if (isset($this->nmgp_cmp_readonly['tipo_depre_']))
       {
           $sCheckRead_tipo_depre_ = $this->nmgp_cmp_readonly['tipo_depre_'];
       }
       if (isset($this->nmgp_cmp_hidden['tipo_depre_']) && $this->nmgp_cmp_hidden['tipo_depre_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['tipo_depre_']);
           $sStyleHidden_tipo_depre_ = 'display: none;';
       }
       $bTestReadOnly_tipo_depre_ = true;
       $sStyleReadLab_tipo_depre_ = 'display: none;';
       $sStyleReadInp_tipo_depre_ = '';
       if (isset($this->nmgp_cmp_readonly['tipo_depre_']) && $this->nmgp_cmp_readonly['tipo_depre_'] == 'on')
       {
           $bTestReadOnly_tipo_depre_ = false;
           unset($this->nmgp_cmp_readonly['tipo_depre_']);
           $sStyleReadLab_tipo_depre_ = '';
           $sStyleReadInp_tipo_depre_ = 'display: none;';
       }
       $this->tiempo_depre_ = $this->form_vert_form_activo_fijo_niif[$sc_seq_vert]['tiempo_depre_']; 
       $tiempo_depre_ = $this->tiempo_depre_; 
       $sStyleHidden_tiempo_depre_ = '';
       if (isset($sCheckRead_tiempo_depre_))
       {
           unset($sCheckRead_tiempo_depre_);
       }
       if (isset($this->nmgp_cmp_readonly['tiempo_depre_']))
       {
           $sCheckRead_tiempo_depre_ = $this->nmgp_cmp_readonly['tiempo_depre_'];
       }
       if (isset($this->nmgp_cmp_hidden['tiempo_depre_']) && $this->nmgp_cmp_hidden['tiempo_depre_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['tiempo_depre_']);
           $sStyleHidden_tiempo_depre_ = 'display: none;';
       }
       $bTestReadOnly_tiempo_depre_ = true;
       $sStyleReadLab_tiempo_depre_ = 'display: none;';
       $sStyleReadInp_tiempo_depre_ = '';
       if (isset($this->nmgp_cmp_readonly['tiempo_depre_']) && $this->nmgp_cmp_readonly['tiempo_depre_'] == 'on')
       {
           $bTestReadOnly_tiempo_depre_ = false;
           unset($this->nmgp_cmp_readonly['tiempo_depre_']);
           $sStyleReadLab_tiempo_depre_ = '';
           $sStyleReadInp_tiempo_depre_ = 'display: none;';
       }
       $this->valor_depre_ = $this->form_vert_form_activo_fijo_niif[$sc_seq_vert]['valor_depre_']; 
       $valor_depre_ = $this->valor_depre_; 
       $sStyleHidden_valor_depre_ = '';
       if (isset($sCheckRead_valor_depre_))
       {
           unset($sCheckRead_valor_depre_);
       }
       if (isset($this->nmgp_cmp_readonly['valor_depre_']))
       {
           $sCheckRead_valor_depre_ = $this->nmgp_cmp_readonly['valor_depre_'];
       }
       if (isset($this->nmgp_cmp_hidden['valor_depre_']) && $this->nmgp_cmp_hidden['valor_depre_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['valor_depre_']);
           $sStyleHidden_valor_depre_ = 'display: none;';
       }
       $bTestReadOnly_valor_depre_ = true;
       $sStyleReadLab_valor_depre_ = 'display: none;';
       $sStyleReadInp_valor_depre_ = '';
       if (isset($this->nmgp_cmp_readonly['valor_depre_']) && $this->nmgp_cmp_readonly['valor_depre_'] == 'on')
       {
           $bTestReadOnly_valor_depre_ = false;
           unset($this->nmgp_cmp_readonly['valor_depre_']);
           $sStyleReadLab_valor_depre_ = '';
           $sStyleReadInp_valor_depre_ = 'display: none;';
       }
       $this->valor_salva_ = $this->form_vert_form_activo_fijo_niif[$sc_seq_vert]['valor_salva_']; 
       $valor_salva_ = $this->valor_salva_; 
       $sStyleHidden_valor_salva_ = '';
       if (isset($sCheckRead_valor_salva_))
       {
           unset($sCheckRead_valor_salva_);
       }
       if (isset($this->nmgp_cmp_readonly['valor_salva_']))
       {
           $sCheckRead_valor_salva_ = $this->nmgp_cmp_readonly['valor_salva_'];
       }
       if (isset($this->nmgp_cmp_hidden['valor_salva_']) && $this->nmgp_cmp_hidden['valor_salva_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['valor_salva_']);
           $sStyleHidden_valor_salva_ = 'display: none;';
       }
       $bTestReadOnly_valor_salva_ = true;
       $sStyleReadLab_valor_salva_ = 'display: none;';
       $sStyleReadInp_valor_salva_ = '';
       if (isset($this->nmgp_cmp_readonly['valor_salva_']) && $this->nmgp_cmp_readonly['valor_salva_'] == 'on')
       {
           $bTestReadOnly_valor_salva_ = false;
           unset($this->nmgp_cmp_readonly['valor_salva_']);
           $sStyleReadLab_valor_salva_ = '';
           $sStyleReadInp_valor_salva_ = 'display: none;';
       }
       $this->uni_pro_ = $this->form_vert_form_activo_fijo_niif[$sc_seq_vert]['uni_pro_']; 
       $uni_pro_ = $this->uni_pro_; 
       $sStyleHidden_uni_pro_ = '';
       if (isset($sCheckRead_uni_pro_))
       {
           unset($sCheckRead_uni_pro_);
       }
       if (isset($this->nmgp_cmp_readonly['uni_pro_']))
       {
           $sCheckRead_uni_pro_ = $this->nmgp_cmp_readonly['uni_pro_'];
       }
       if (isset($this->nmgp_cmp_hidden['uni_pro_']) && $this->nmgp_cmp_hidden['uni_pro_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['uni_pro_']);
           $sStyleHidden_uni_pro_ = 'display: none;';
       }
       $bTestReadOnly_uni_pro_ = true;
       $sStyleReadLab_uni_pro_ = 'display: none;';
       $sStyleReadInp_uni_pro_ = '';
       if (isset($this->nmgp_cmp_readonly['uni_pro_']) && $this->nmgp_cmp_readonly['uni_pro_'] == 'on')
       {
           $bTestReadOnly_uni_pro_ = false;
           unset($this->nmgp_cmp_readonly['uni_pro_']);
           $sStyleReadLab_uni_pro_ = '';
           $sStyleReadInp_uni_pro_ = 'display: none;';
       }
       $this->observacion_ = $this->form_vert_form_activo_fijo_niif[$sc_seq_vert]['observacion_']; 
       $observacion_ = $this->observacion_; 
       $observacion__tmp = str_replace(array('\r\n', '\n\r', '\n', '\r'), array("\r\n", "\n\r", "\n", "\r"), $observacion_);
       $observacion__val = nl2br($observacion__tmp);
       $sStyleHidden_observacion_ = '';
       if (isset($sCheckRead_observacion_))
       {
           unset($sCheckRead_observacion_);
       }
       if (isset($this->nmgp_cmp_readonly['observacion_']))
       {
           $sCheckRead_observacion_ = $this->nmgp_cmp_readonly['observacion_'];
       }
       if (isset($this->nmgp_cmp_hidden['observacion_']) && $this->nmgp_cmp_hidden['observacion_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['observacion_']);
           $sStyleHidden_observacion_ = 'display: none;';
       }
       $bTestReadOnly_observacion_ = true;
       $sStyleReadLab_observacion_ = 'display: none;';
       $sStyleReadInp_observacion_ = '';
       if (isset($this->nmgp_cmp_readonly['observacion_']) && $this->nmgp_cmp_readonly['observacion_'] == 'on')
       {
           $bTestReadOnly_observacion_ = false;
           unset($this->nmgp_cmp_readonly['observacion_']);
           $sStyleReadLab_observacion_ = '';
           $sStyleReadInp_observacion_ = 'display: none;';
       }
       $this->id_activo_ = $this->form_vert_form_activo_fijo_niif[$sc_seq_vert]['id_activo_']; 
       $id_activo_ = $this->id_activo_; 
       if (!isset($this->nmgp_cmp_hidden['id_activo_']))
       {
           $this->nmgp_cmp_hidden['id_activo_'] = 'off';
       }
       $sStyleHidden_id_activo_ = '';
       if (isset($sCheckRead_id_activo_))
       {
           unset($sCheckRead_id_activo_);
       }
       if (isset($this->nmgp_cmp_readonly['id_activo_']))
       {
           $sCheckRead_id_activo_ = $this->nmgp_cmp_readonly['id_activo_'];
       }
       if (isset($this->nmgp_cmp_hidden['id_activo_']) && $this->nmgp_cmp_hidden['id_activo_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['id_activo_']);
           $sStyleHidden_id_activo_ = 'display: none;';
       }
       $bTestReadOnly_id_activo_ = true;
       $sStyleReadLab_id_activo_ = 'display: none;';
       $sStyleReadInp_id_activo_ = '';
       if (isset($this->nmgp_cmp_readonly['id_activo_']) && $this->nmgp_cmp_readonly['id_activo_'] == 'on')
       {
           $bTestReadOnly_id_activo_ = false;
           unset($this->nmgp_cmp_readonly['id_activo_']);
           $sStyleReadLab_id_activo_ = '';
           $sStyleReadInp_id_activo_ = 'display: none;';
       }
       $this->res_mes_ = $this->form_vert_form_activo_fijo_niif[$sc_seq_vert]['res_mes_']; 
       $res_mes_ = $this->res_mes_; 
       if (!isset($this->nmgp_cmp_hidden['res_mes_']))
       {
           $this->nmgp_cmp_hidden['res_mes_'] = 'off';
       }
       $sStyleHidden_res_mes_ = '';
       if (isset($sCheckRead_res_mes_))
       {
           unset($sCheckRead_res_mes_);
       }
       if (isset($this->nmgp_cmp_readonly['res_mes_']))
       {
           $sCheckRead_res_mes_ = $this->nmgp_cmp_readonly['res_mes_'];
       }
       if (isset($this->nmgp_cmp_hidden['res_mes_']) && $this->nmgp_cmp_hidden['res_mes_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['res_mes_']);
           $sStyleHidden_res_mes_ = 'display: none;';
       }
       $bTestReadOnly_res_mes_ = true;
       $sStyleReadLab_res_mes_ = 'display: none;';
       $sStyleReadInp_res_mes_ = '';
       if (isset($this->nmgp_cmp_readonly['res_mes_']) && $this->nmgp_cmp_readonly['res_mes_'] == 'on')
       {
           $bTestReadOnly_res_mes_ = false;
           unset($this->nmgp_cmp_readonly['res_mes_']);
           $sStyleReadLab_res_mes_ = '';
           $sStyleReadInp_res_mes_ = 'display: none;';
       }
       $this->id_ = $this->form_vert_form_activo_fijo_niif[$sc_seq_vert]['id_']; 
       $id_ = $this->id_; 
       if (!isset($this->nmgp_cmp_hidden['id_']))
       {
           $this->nmgp_cmp_hidden['id_'] = 'off';
       }
       $sStyleHidden_id_ = '';
       if (isset($sCheckRead_id_))
       {
           unset($sCheckRead_id_);
       }
       if (isset($this->nmgp_cmp_readonly['id_']))
       {
           $sCheckRead_id_ = $this->nmgp_cmp_readonly['id_'];
       }
       if (isset($this->nmgp_cmp_hidden['id_']) && $this->nmgp_cmp_hidden['id_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['id_']);
           $sStyleHidden_id_ = 'display: none;';
       }
       $bTestReadOnly_id_ = true;
       $sStyleReadLab_id_ = 'display: none;';
       $sStyleReadInp_id_ = '';
       if (/*($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir") || */(isset($this->nmgp_cmp_readonly["id_"]) &&  $this->nmgp_cmp_readonly["id_"] == "on"))
       {
           $bTestReadOnly_id_ = false;
           unset($this->nmgp_cmp_readonly['id_']);
           $sStyleReadLab_id_ = '';
           $sStyleReadInp_id_ = 'display: none;';
       }

       $nm_cor_fun_vert = ($nm_cor_fun_vert == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
       $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);

       $sHideNewLine = '';
?>   
   <tr id="idVertRow<?php echo $sc_seq_vert; ?>"<?php echo $sHideNewLine; ?>>


   
    <TD class="scFormDataOddMult"  id="hidden_field_data_sc_seq<?php echo $sc_seq_vert; ?>"  style="display: none;"> <?php echo $sc_seq_vert; ?> </TD>
   
   <?php if (!$this->Embutida_form && $this->nmgp_opcao != "novo" && $this->nmgp_botoes['delete'] == "on") {?>
    <TD class="scFormDataOddMult" > 
<input type="checkbox" name="sc_check_vert[<?php echo $sc_seq_vert ?>]" value="<?php echo $sc_seq_vert . "\""; if (in_array($sc_seq_vert, $sc_check_excl)) { echo " checked";} ?> onclick="if (this.checked) {sc_quant_excl++; } else {sc_quant_excl--; }" class="sc-js-input" alt="{type: 'checkbox', enterTab: false}"> </TD>
   <?php }?>
   <?php if (!$this->Embutida_form && $this->nmgp_opcao == "novo") {?>
    <TD class="scFormDataOddMult" > 
<input type="checkbox" name="sc_check_vert[<?php echo $sc_seq_vert ?>]" value="<?php echo $sc_seq_vert . "\"" ; if (in_array($sc_seq_vert, $sc_check_incl) || !empty($this->nm_todas_criticas)) { echo " checked ";} ?> class="sc-js-input" alt="{type: 'checkbox', enterTab: false}"> </TD>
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
<?php echo nmButtonOutput($this->arr_buttons, "bmd_novo", "do_ajax_form_activo_fijo_niif_add_new_line(" . $sc_seq_vert . ")", "do_ajax_form_activo_fijo_niif_add_new_line(" . $sc_seq_vert . ")", "sc_new_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php }?>
<?php
  $Style_add_line = (!$Line_Add) ? "display: none" : "";
?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_cancelar", "do_ajax_form_activo_fijo_niif_cancel_insert(" . $sc_seq_vert . ")", "do_ajax_form_activo_fijo_niif_cancel_insert(" . $sc_seq_vert . ")", "sc_canceli_line_" . $sc_seq_vert . "", "", "", "" . $Style_add_line . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_cancelar", "do_ajax_form_activo_fijo_niif_cancel_update(" . $sc_seq_vert . ")", "do_ajax_form_activo_fijo_niif_cancel_update(" . $sc_seq_vert . ")", "sc_cancelu_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 </TD>
   <?php }?>
   <?php if (isset($this->nmgp_cmp_hidden['fecha_']) && $this->nmgp_cmp_hidden['fecha_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fecha_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($fecha_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_fecha__line" id="hidden_field_data_fecha_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_fecha_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_fecha__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_fecha_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fecha_"]) &&  $this->nmgp_cmp_readonly["fecha_"] == "on") { 

 ?>
<input type="hidden" name="fecha_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($fecha_) . "\">" . $fecha_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_fecha_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-fecha_<?php echo $sc_seq_vert ?> css_fecha__line" style="<?php echo $sStyleReadLab_fecha_; ?>"><?php echo $this->form_encode_input($fecha_); ?></span><span id="id_read_off_fecha_<?php echo $sc_seq_vert ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fecha_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_fecha__obj" style="" id="id_sc_field_fecha_<?php echo $sc_seq_vert ?>" type=text name="fecha_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($fecha_) ?>"
 size=10 alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fecha_']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fecha_']['date_format']; ?>', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ><?php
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
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fecha_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['valor_comer_']) && $this->nmgp_cmp_hidden['valor_comer_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="valor_comer_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($valor_comer_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_valor_comer__line" id="hidden_field_data_valor_comer_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_valor_comer_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_valor_comer__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_valor_comer_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["valor_comer_"]) &&  $this->nmgp_cmp_readonly["valor_comer_"] == "on") { 

 ?>
<input type="hidden" name="valor_comer_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($valor_comer_) . "\">" . $valor_comer_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_valor_comer_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-valor_comer_<?php echo $sc_seq_vert ?> css_valor_comer__line" style="<?php echo $sStyleReadLab_valor_comer_; ?>"><?php echo $this->form_encode_input($this->valor_comer_); ?></span><span id="id_read_off_valor_comer_<?php echo $sc_seq_vert ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_valor_comer_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_valor_comer__obj" style="" id="id_sc_field_valor_comer_<?php echo $sc_seq_vert ?>" type=text name="valor_comer_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($valor_comer_) ?>"
 size=11 alt="{datatype: 'currency', currencySymbol: '<?php echo $this->field_config['valor_comer_']['symbol_mon']; ?>', currencyPosition: '<?php echo ((1 == $this->field_config['valor_comer_']['format_pos'] || 3 == $this->field_config['valor_comer_']['format_pos']) ? 'left' : 'right'); ?>', maxLength: 11, precision: 0, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['valor_comer_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['valor_comer_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['valor_comer_']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_valor_comer_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_valor_comer_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['valorizacion_']) && $this->nmgp_cmp_hidden['valorizacion_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="valorizacion_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($valorizacion_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_valorizacion__line" id="hidden_field_data_valorizacion_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_valorizacion_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_valorizacion__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_valorizacion_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["valorizacion_"]) &&  $this->nmgp_cmp_readonly["valorizacion_"] == "on") { 

 ?>
<input type="hidden" name="valorizacion_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($valorizacion_) . "\">" . $valorizacion_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_valorizacion_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-valorizacion_<?php echo $sc_seq_vert ?> css_valorizacion__line" style="<?php echo $sStyleReadLab_valorizacion_; ?>"><?php echo $this->form_encode_input($this->valorizacion_); ?></span><span id="id_read_off_valorizacion_<?php echo $sc_seq_vert ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_valorizacion_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_valorizacion__obj" style="" id="id_sc_field_valorizacion_<?php echo $sc_seq_vert ?>" type=text name="valorizacion_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($valorizacion_) ?>"
 size=11 alt="{datatype: 'currency', currencySymbol: '<?php echo $this->field_config['valorizacion_']['symbol_mon']; ?>', currencyPosition: '<?php echo ((1 == $this->field_config['valorizacion_']['format_pos'] || 3 == $this->field_config['valorizacion_']['format_pos']) ? 'left' : 'right'); ?>', maxLength: 11, precision: 0, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['valorizacion_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['valorizacion_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['valorizacion_']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_valorizacion_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_valorizacion_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['valor_deterioro_']) && $this->nmgp_cmp_hidden['valor_deterioro_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="valor_deterioro_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($valor_deterioro_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_valor_deterioro__line" id="hidden_field_data_valor_deterioro_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_valor_deterioro_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_valor_deterioro__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_valor_deterioro_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["valor_deterioro_"]) &&  $this->nmgp_cmp_readonly["valor_deterioro_"] == "on") { 

 ?>
<input type="hidden" name="valor_deterioro_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($valor_deterioro_) . "\">" . $valor_deterioro_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_valor_deterioro_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-valor_deterioro_<?php echo $sc_seq_vert ?> css_valor_deterioro__line" style="<?php echo $sStyleReadLab_valor_deterioro_; ?>"><?php echo $this->form_encode_input($this->valor_deterioro_); ?></span><span id="id_read_off_valor_deterioro_<?php echo $sc_seq_vert ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_valor_deterioro_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_valor_deterioro__obj" style="" id="id_sc_field_valor_deterioro_<?php echo $sc_seq_vert ?>" type=text name="valor_deterioro_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($valor_deterioro_) ?>"
 size=11 alt="{datatype: 'currency', currencySymbol: '<?php echo $this->field_config['valor_deterioro_']['symbol_mon']; ?>', currencyPosition: '<?php echo ((1 == $this->field_config['valor_deterioro_']['format_pos'] || 3 == $this->field_config['valor_deterioro_']['format_pos']) ? 'left' : 'right'); ?>', maxLength: 11, precision: 0, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['valor_deterioro_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['valor_deterioro_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['valor_deterioro_']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_valor_deterioro_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_valor_deterioro_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['m_depreciacion_']) && $this->nmgp_cmp_hidden['m_depreciacion_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="m_depreciacion_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($this->m_depreciacion_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_m_depreciacion__line" id="hidden_field_data_m_depreciacion_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_m_depreciacion_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_m_depreciacion__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_m_depreciacion_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["m_depreciacion_"]) &&  $this->nmgp_cmp_readonly["m_depreciacion_"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['Lookup_m_depreciacion_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['Lookup_m_depreciacion_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['Lookup_m_depreciacion_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['Lookup_m_depreciacion_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['Lookup_m_depreciacion_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['Lookup_m_depreciacion_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['Lookup_m_depreciacion_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['Lookup_m_depreciacion_'] = array(); 
    }

   $old_value_fecha_ = $this->fecha_;
   $old_value_valor_comer_ = $this->valor_comer_;
   $old_value_valorizacion_ = $this->valorizacion_;
   $old_value_valor_deterioro_ = $this->valor_deterioro_;
   $old_value_tiempo_depre_ = $this->tiempo_depre_;
   $old_value_valor_depre_ = $this->valor_depre_;
   $old_value_valor_salva_ = $this->valor_salva_;
   $old_value_uni_pro_ = $this->uni_pro_;
   $old_value_id_activo_ = $this->id_activo_;
   $old_value_res_mes_ = $this->res_mes_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_ = $this->fecha_;
   $unformatted_value_valor_comer_ = $this->valor_comer_;
   $unformatted_value_valorizacion_ = $this->valorizacion_;
   $unformatted_value_valor_deterioro_ = $this->valor_deterioro_;
   $unformatted_value_tiempo_depre_ = $this->tiempo_depre_;
   $unformatted_value_valor_depre_ = $this->valor_depre_;
   $unformatted_value_valor_salva_ = $this->valor_salva_;
   $unformatted_value_uni_pro_ = $this->uni_pro_;
   $unformatted_value_id_activo_ = $this->id_activo_;
   $unformatted_value_res_mes_ = $this->res_mes_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT id, descripcion  FROM activo_fijo_metodos  ORDER BY descripcion";

   $this->fecha_ = $old_value_fecha_;
   $this->valor_comer_ = $old_value_valor_comer_;
   $this->valorizacion_ = $old_value_valorizacion_;
   $this->valor_deterioro_ = $old_value_valor_deterioro_;
   $this->tiempo_depre_ = $old_value_tiempo_depre_;
   $this->valor_depre_ = $old_value_valor_depre_;
   $this->valor_salva_ = $old_value_valor_salva_;
   $this->uni_pro_ = $old_value_uni_pro_;
   $this->id_activo_ = $old_value_id_activo_;
   $this->res_mes_ = $old_value_res_mes_;
   $this->id_ = $old_value_id_;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['Lookup_m_depreciacion_'][] = $rs->fields[0];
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
   $m_depreciacion__look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->m_depreciacion__1))
          {
              foreach ($this->m_depreciacion__1 as $tmp_m_depreciacion_)
              {
                  if (trim($tmp_m_depreciacion_) === trim($cadaselect[1])) { $m_depreciacion__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->m_depreciacion_) === trim($cadaselect[1])) { $m_depreciacion__look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="m_depreciacion_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($m_depreciacion_) . "\">" . $m_depreciacion__look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_m_depreciacion_();
   $x = 0 ; 
   $m_depreciacion__look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->m_depreciacion__1))
          {
              foreach ($this->m_depreciacion__1 as $tmp_m_depreciacion_)
              {
                  if (trim($tmp_m_depreciacion_) === trim($cadaselect[1])) { $m_depreciacion__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->m_depreciacion_) === trim($cadaselect[1])) { $m_depreciacion__look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($m_depreciacion__look))
          {
              $m_depreciacion__look = $this->m_depreciacion_;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_m_depreciacion_" . $sc_seq_vert . "\" class=\"css_m_depreciacion__line\" style=\"" .  $sStyleReadLab_m_depreciacion_ . "\">" . $this->form_encode_input($m_depreciacion__look) . "</span><span id=\"id_read_off_m_depreciacion_" . $sc_seq_vert . "\" style=\"" . $sStyleReadInp_m_depreciacion_ . "\">";
   echo " <span id=\"idAjaxSelect_m_depreciacion_" .  $sc_seq_vert . "\"><select class=\"sc-js-input scFormObjectOddMult css_m_depreciacion__obj\" style=\"\" id=\"id_sc_field_m_depreciacion_" . $sc_seq_vert . "\" name=\"m_depreciacion_" . $sc_seq_vert . "\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['Lookup_m_depreciacion_'][] = '0'; 
   echo "  <option value=\"0\"></option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->m_depreciacion_) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->m_depreciacion_)) 
              {
                  echo " selected" ;
              } 
           } 
          echo ">$cadaselect[0] </option>" ; 
          echo "\r" ; 
          $x++ ; 
   }  ; 
   echo " </select></span>" ; 
   echo "\r" ; 
   echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_m_depreciacion_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_m_depreciacion_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['tipo_depre_']) && $this->nmgp_cmp_hidden['tipo_depre_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="tipo_depre_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($this->tipo_depre_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_tipo_depre__line" id="hidden_field_data_tipo_depre_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_tipo_depre_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_tipo_depre__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_tipo_depre_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_depre_"]) &&  $this->nmgp_cmp_readonly["tipo_depre_"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['Lookup_tipo_depre_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['Lookup_tipo_depre_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['Lookup_tipo_depre_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['Lookup_tipo_depre_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['Lookup_tipo_depre_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['Lookup_tipo_depre_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['Lookup_tipo_depre_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['Lookup_tipo_depre_'] = array(); 
    }

   $old_value_fecha_ = $this->fecha_;
   $old_value_valor_comer_ = $this->valor_comer_;
   $old_value_valorizacion_ = $this->valorizacion_;
   $old_value_valor_deterioro_ = $this->valor_deterioro_;
   $old_value_tiempo_depre_ = $this->tiempo_depre_;
   $old_value_valor_depre_ = $this->valor_depre_;
   $old_value_valor_salva_ = $this->valor_salva_;
   $old_value_uni_pro_ = $this->uni_pro_;
   $old_value_id_activo_ = $this->id_activo_;
   $old_value_res_mes_ = $this->res_mes_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_ = $this->fecha_;
   $unformatted_value_valor_comer_ = $this->valor_comer_;
   $unformatted_value_valorizacion_ = $this->valorizacion_;
   $unformatted_value_valor_deterioro_ = $this->valor_deterioro_;
   $unformatted_value_tiempo_depre_ = $this->tiempo_depre_;
   $unformatted_value_valor_depre_ = $this->valor_depre_;
   $unformatted_value_valor_salva_ = $this->valor_salva_;
   $unformatted_value_uni_pro_ = $this->uni_pro_;
   $unformatted_value_id_activo_ = $this->id_activo_;
   $unformatted_value_res_mes_ = $this->res_mes_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT id, descripcion  FROM activo_tipo_depre  ORDER BY descripcion";

   $this->fecha_ = $old_value_fecha_;
   $this->valor_comer_ = $old_value_valor_comer_;
   $this->valorizacion_ = $old_value_valorizacion_;
   $this->valor_deterioro_ = $old_value_valor_deterioro_;
   $this->tiempo_depre_ = $old_value_tiempo_depre_;
   $this->valor_depre_ = $old_value_valor_depre_;
   $this->valor_salva_ = $old_value_valor_salva_;
   $this->uni_pro_ = $old_value_uni_pro_;
   $this->id_activo_ = $old_value_id_activo_;
   $this->res_mes_ = $old_value_res_mes_;
   $this->id_ = $old_value_id_;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['Lookup_tipo_depre_'][] = $rs->fields[0];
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
   $tipo_depre__look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tipo_depre__1))
          {
              foreach ($this->tipo_depre__1 as $tmp_tipo_depre_)
              {
                  if (trim($tmp_tipo_depre_) === trim($cadaselect[1])) { $tipo_depre__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tipo_depre_) === trim($cadaselect[1])) { $tipo_depre__look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="tipo_depre_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($tipo_depre_) . "\">" . $tipo_depre__look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_tipo_depre_();
   $x = 0 ; 
   $tipo_depre__look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tipo_depre__1))
          {
              foreach ($this->tipo_depre__1 as $tmp_tipo_depre_)
              {
                  if (trim($tmp_tipo_depre_) === trim($cadaselect[1])) { $tipo_depre__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tipo_depre_) === trim($cadaselect[1])) { $tipo_depre__look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($tipo_depre__look))
          {
              $tipo_depre__look = $this->tipo_depre_;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_tipo_depre_" . $sc_seq_vert . "\" class=\"css_tipo_depre__line\" style=\"" .  $sStyleReadLab_tipo_depre_ . "\">" . $this->form_encode_input($tipo_depre__look) . "</span><span id=\"id_read_off_tipo_depre_" . $sc_seq_vert . "\" style=\"" . $sStyleReadInp_tipo_depre_ . "\">";
   echo " <span id=\"idAjaxSelect_tipo_depre_" .  $sc_seq_vert . "\"><select class=\"sc-js-input scFormObjectOddMult css_tipo_depre__obj\" style=\"\" id=\"id_sc_field_tipo_depre_" . $sc_seq_vert . "\" name=\"tipo_depre_" . $sc_seq_vert . "\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['Lookup_tipo_depre_'][] = '0'; 
   echo "  <option value=\"0\"></option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->tipo_depre_) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->tipo_depre_)) 
              {
                  echo " selected" ;
              } 
           } 
          echo ">$cadaselect[0] </option>" ; 
          echo "\r" ; 
          $x++ ; 
   }  ; 
   echo " </select></span>" ; 
   echo "\r" ; 
   echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipo_depre_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_depre_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['tiempo_depre_']) && $this->nmgp_cmp_hidden['tiempo_depre_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="tiempo_depre_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($tiempo_depre_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_tiempo_depre__line" id="hidden_field_data_tiempo_depre_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_tiempo_depre_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_tiempo_depre__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_tiempo_depre_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tiempo_depre_"]) &&  $this->nmgp_cmp_readonly["tiempo_depre_"] == "on") { 

 ?>
<input type="hidden" name="tiempo_depre_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($tiempo_depre_) . "\">" . $tiempo_depre_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_tiempo_depre_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-tiempo_depre_<?php echo $sc_seq_vert ?> css_tiempo_depre__line" style="<?php echo $sStyleReadLab_tiempo_depre_; ?>"><?php echo $this->form_encode_input($this->tiempo_depre_); ?></span><span id="id_read_off_tiempo_depre_<?php echo $sc_seq_vert ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_tiempo_depre_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_tiempo_depre__obj" style="" id="id_sc_field_tiempo_depre_<?php echo $sc_seq_vert ?>" type=text name="tiempo_depre_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($tiempo_depre_) ?>"
 size=11 alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['tiempo_depre_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['tiempo_depre_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tiempo_depre_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tiempo_depre_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['valor_depre_']) && $this->nmgp_cmp_hidden['valor_depre_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="valor_depre_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($valor_depre_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_valor_depre__line" id="hidden_field_data_valor_depre_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_valor_depre_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_valor_depre__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_valor_depre_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["valor_depre_"]) &&  $this->nmgp_cmp_readonly["valor_depre_"] == "on") { 

 ?>
<input type="hidden" name="valor_depre_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($valor_depre_) . "\">" . $valor_depre_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_valor_depre_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-valor_depre_<?php echo $sc_seq_vert ?> css_valor_depre__line" style="<?php echo $sStyleReadLab_valor_depre_; ?>"><?php echo $this->form_encode_input($this->valor_depre_); ?></span><span id="id_read_off_valor_depre_<?php echo $sc_seq_vert ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_valor_depre_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_valor_depre__obj" style="" id="id_sc_field_valor_depre_<?php echo $sc_seq_vert ?>" type=text name="valor_depre_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($valor_depre_) ?>"
 size=11 alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['valor_depre_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['valor_depre_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['valor_depre_']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_valor_depre_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_valor_depre_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['valor_salva_']) && $this->nmgp_cmp_hidden['valor_salva_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="valor_salva_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($valor_salva_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_valor_salva__line" id="hidden_field_data_valor_salva_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_valor_salva_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_valor_salva__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_valor_salva_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["valor_salva_"]) &&  $this->nmgp_cmp_readonly["valor_salva_"] == "on") { 

 ?>
<input type="hidden" name="valor_salva_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($valor_salva_) . "\">" . $valor_salva_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_valor_salva_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-valor_salva_<?php echo $sc_seq_vert ?> css_valor_salva__line" style="<?php echo $sStyleReadLab_valor_salva_; ?>"><?php echo $this->form_encode_input($this->valor_salva_); ?></span><span id="id_read_off_valor_salva_<?php echo $sc_seq_vert ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_valor_salva_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_valor_salva__obj" style="" id="id_sc_field_valor_salva_<?php echo $sc_seq_vert ?>" type=text name="valor_salva_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($valor_salva_) ?>"
 size=11 alt="{datatype: 'currency', currencySymbol: '<?php echo $this->field_config['valor_salva_']['symbol_mon']; ?>', currencyPosition: '<?php echo ((1 == $this->field_config['valor_salva_']['format_pos'] || 3 == $this->field_config['valor_salva_']['format_pos']) ? 'left' : 'right'); ?>', maxLength: 11, precision: 0, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['valor_salva_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['valor_salva_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['valor_salva_']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_valor_salva_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_valor_salva_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['uni_pro_']) && $this->nmgp_cmp_hidden['uni_pro_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="uni_pro_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($uni_pro_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_uni_pro__line" id="hidden_field_data_uni_pro_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_uni_pro_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_uni_pro__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_uni_pro_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["uni_pro_"]) &&  $this->nmgp_cmp_readonly["uni_pro_"] == "on") { 

 ?>
<input type="hidden" name="uni_pro_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($uni_pro_) . "\">" . $uni_pro_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_uni_pro_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-uni_pro_<?php echo $sc_seq_vert ?> css_uni_pro__line" style="<?php echo $sStyleReadLab_uni_pro_; ?>"><?php echo $this->form_encode_input($this->uni_pro_); ?></span><span id="id_read_off_uni_pro_<?php echo $sc_seq_vert ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_uni_pro_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_uni_pro__obj" style="" id="id_sc_field_uni_pro_<?php echo $sc_seq_vert ?>" type=text name="uni_pro_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($uni_pro_) ?>"
 size=11 alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['uni_pro_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['uni_pro_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_uni_pro_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_uni_pro_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['observacion_']) && $this->nmgp_cmp_hidden['observacion_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="observacion_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($observacion_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_observacion__line" id="hidden_field_data_observacion_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_observacion_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_observacion__line" style="vertical-align: top;padding: 0px">
<?php
$observacion__val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($observacion_));

?>

<?php if ($bTestReadOnly_observacion_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["observacion_"]) &&  $this->nmgp_cmp_readonly["observacion_"] == "on") { 

 ?>
<input type="hidden" name="observacion_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($observacion_) . "\">" . $observacion__val . ""; ?>
<?php } else { ?>
<span id="id_read_on_observacion_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-observacion_<?php echo $sc_seq_vert ?> css_observacion__line" style="<?php echo $sStyleReadLab_observacion_; ?>"><?php echo $this->form_encode_input($observacion__val); ?></span><span id="id_read_off_observacion_<?php echo $sc_seq_vert ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_observacion_; ?>">
 <textarea  class="sc-js-input scFormObjectOddMult css_observacion__obj" style="white-space: pre-wrap;" name="observacion_<?php echo $sc_seq_vert ?>" id="id_sc_field_observacion_<?php echo $sc_seq_vert ?>" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $observacion_; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_observacion_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_observacion_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['id_activo_']) && $this->nmgp_cmp_hidden['id_activo_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="id_activo_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($id_activo_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_id_activo__line" id="hidden_field_data_id_activo_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_id_activo_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_id_activo__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_id_activo_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["id_activo_"]) &&  $this->nmgp_cmp_readonly["id_activo_"] == "on") { 

 ?>
<input type="hidden" name="id_activo_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($id_activo_) . "\">" . $id_activo_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_id_activo_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-id_activo_<?php echo $sc_seq_vert ?> css_id_activo__line" style="<?php echo $sStyleReadLab_id_activo_; ?>"><?php echo $this->form_encode_input($this->id_activo_); ?></span><span id="id_read_off_id_activo_<?php echo $sc_seq_vert ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_id_activo_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_id_activo__obj" style="" id="id_sc_field_id_activo_<?php echo $sc_seq_vert ?>" type=text name="id_activo_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($id_activo_) ?>"
 size=11 alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['id_activo_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['id_activo_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_id_activo_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_id_activo_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['res_mes_']) && $this->nmgp_cmp_hidden['res_mes_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="res_mes_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($res_mes_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_res_mes__line" id="hidden_field_data_res_mes_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_res_mes_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_res_mes__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_res_mes_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["res_mes_"]) &&  $this->nmgp_cmp_readonly["res_mes_"] == "on") { 

 ?>
<input type="hidden" name="res_mes_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($res_mes_) . "\">" . $res_mes_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_res_mes_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-res_mes_<?php echo $sc_seq_vert ?> css_res_mes__line" style="<?php echo $sStyleReadLab_res_mes_; ?>"><?php echo $this->form_encode_input($this->res_mes_); ?></span><span id="id_read_off_res_mes_<?php echo $sc_seq_vert ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_res_mes_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_res_mes__obj" style="" id="id_sc_field_res_mes_<?php echo $sc_seq_vert ?>" type=text name="res_mes_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($res_mes_) ?>"
 size=11 alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['res_mes_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['res_mes_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_res_mes_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_res_mes_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['id_']) && $this->nmgp_cmp_hidden['id_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="id_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($id_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php if ((isset($this->Embutida_form) && $this->Embutida_form) || ($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir")) { ?>

    <TD class="scFormDataOddMult css_id__line" id="hidden_field_data_id_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_id_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_id__line" style="vertical-align: top;padding: 0px"><span id="id_read_on_id_<?php echo $sc_seq_vert ?>" class="css_id__line" style="<?php echo $sStyleReadLab_id_; ?>"><?php echo $this->form_encode_input($this->id_); ?></span><span id="id_read_off_id_<?php echo $sc_seq_vert ?>" style="<?php echo $sStyleReadInp_id_; ?>"><input type="hidden" id="id_sc_field_id_<?php echo $sc_seq_vert ?>" name="id_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($id_) . "\">"?>
<span id="id_ajax_label_id_<?php echo $sc_seq_vert; ?>"><?php echo nl2br($id_); ?></span>
</span></span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_id_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_id_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>
<?php }?>





   </tr>
<?php   
        if (isset($sCheckRead_fecha_))
       {
           $this->nmgp_cmp_readonly['fecha_'] = $sCheckRead_fecha_;
       }
       if ('display: none;' == $sStyleHidden_fecha_)
       {
           $this->nmgp_cmp_hidden['fecha_'] = 'off';
       }
       if (isset($sCheckRead_valor_comer_))
       {
           $this->nmgp_cmp_readonly['valor_comer_'] = $sCheckRead_valor_comer_;
       }
       if ('display: none;' == $sStyleHidden_valor_comer_)
       {
           $this->nmgp_cmp_hidden['valor_comer_'] = 'off';
       }
       if (isset($sCheckRead_valorizacion_))
       {
           $this->nmgp_cmp_readonly['valorizacion_'] = $sCheckRead_valorizacion_;
       }
       if ('display: none;' == $sStyleHidden_valorizacion_)
       {
           $this->nmgp_cmp_hidden['valorizacion_'] = 'off';
       }
       if (isset($sCheckRead_valor_deterioro_))
       {
           $this->nmgp_cmp_readonly['valor_deterioro_'] = $sCheckRead_valor_deterioro_;
       }
       if ('display: none;' == $sStyleHidden_valor_deterioro_)
       {
           $this->nmgp_cmp_hidden['valor_deterioro_'] = 'off';
       }
       if (isset($sCheckRead_m_depreciacion_))
       {
           $this->nmgp_cmp_readonly['m_depreciacion_'] = $sCheckRead_m_depreciacion_;
       }
       if ('display: none;' == $sStyleHidden_m_depreciacion_)
       {
           $this->nmgp_cmp_hidden['m_depreciacion_'] = 'off';
       }
       if (isset($sCheckRead_tipo_depre_))
       {
           $this->nmgp_cmp_readonly['tipo_depre_'] = $sCheckRead_tipo_depre_;
       }
       if ('display: none;' == $sStyleHidden_tipo_depre_)
       {
           $this->nmgp_cmp_hidden['tipo_depre_'] = 'off';
       }
       if (isset($sCheckRead_tiempo_depre_))
       {
           $this->nmgp_cmp_readonly['tiempo_depre_'] = $sCheckRead_tiempo_depre_;
       }
       if ('display: none;' == $sStyleHidden_tiempo_depre_)
       {
           $this->nmgp_cmp_hidden['tiempo_depre_'] = 'off';
       }
       if (isset($sCheckRead_valor_depre_))
       {
           $this->nmgp_cmp_readonly['valor_depre_'] = $sCheckRead_valor_depre_;
       }
       if ('display: none;' == $sStyleHidden_valor_depre_)
       {
           $this->nmgp_cmp_hidden['valor_depre_'] = 'off';
       }
       if (isset($sCheckRead_valor_salva_))
       {
           $this->nmgp_cmp_readonly['valor_salva_'] = $sCheckRead_valor_salva_;
       }
       if ('display: none;' == $sStyleHidden_valor_salva_)
       {
           $this->nmgp_cmp_hidden['valor_salva_'] = 'off';
       }
       if (isset($sCheckRead_uni_pro_))
       {
           $this->nmgp_cmp_readonly['uni_pro_'] = $sCheckRead_uni_pro_;
       }
       if ('display: none;' == $sStyleHidden_uni_pro_)
       {
           $this->nmgp_cmp_hidden['uni_pro_'] = 'off';
       }
       if (isset($sCheckRead_observacion_))
       {
           $this->nmgp_cmp_readonly['observacion_'] = $sCheckRead_observacion_;
       }
       if ('display: none;' == $sStyleHidden_observacion_)
       {
           $this->nmgp_cmp_hidden['observacion_'] = 'off';
       }
       if (isset($sCheckRead_id_activo_))
       {
           $this->nmgp_cmp_readonly['id_activo_'] = $sCheckRead_id_activo_;
       }
       if ('display: none;' == $sStyleHidden_id_activo_)
       {
           $this->nmgp_cmp_hidden['id_activo_'] = 'off';
       }
       if (isset($sCheckRead_res_mes_))
       {
           $this->nmgp_cmp_readonly['res_mes_'] = $sCheckRead_res_mes_;
       }
       if ('display: none;' == $sStyleHidden_res_mes_)
       {
           $this->nmgp_cmp_hidden['res_mes_'] = 'off';
       }
       if (isset($sCheckRead_id_))
       {
           $this->nmgp_cmp_readonly['id_'] = $sCheckRead_id_;
       }
       if ('display: none;' == $sStyleHidden_id_)
       {
           $this->nmgp_cmp_hidden['id_'] = 'off';
       }

   }
   if ($Line_Add) 
   { 
       $this->New_Line = ob_get_contents();
       ob_end_clean();
       $this->nmgp_opcao = $guarda_nmgp_opcao;
       $this->form_vert_form_activo_fijo_niif = $guarda_form_vert_form_activo_fijo_niif;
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
<tr><td class="scFormPageText">
<span class="scFormRequiredOddColorMult">* <?php echo $this->Ini->Nm_lang['lang_othr_reqr']; ?></span>
</td></tr> 
<tr><td>
<?php
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['run_iframe'] != "R")
{
    $NM_btn = false;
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
       <?php echo nmButtonOutput($this->arr_buttons, "binicio", "nm_move ('inicio');", "nm_move ('inicio');", "sc_b_ini_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-11", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && ('total' != $this->form_paginacao)) {
        $sCondStyle = ($this->nmgp_botoes['first'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "binicio_off", "nm_move ('inicio');", "nm_move ('inicio');", "sc_b_ini_off_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-12", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && ('total' != $this->form_paginacao)) {
        $sCondStyle = ($this->nmgp_botoes['back'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bretorna", "nm_move ('retorna');", "nm_move ('retorna');", "sc_b_ret_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-13", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && ('total' != $this->form_paginacao)) {
        $sCondStyle = ($this->nmgp_botoes['back'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bretorna_off", "nm_move ('retorna');", "nm_move ('retorna');", "sc_b_ret_off_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-14", "", "");?>
 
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
       <?php echo nmButtonOutput($this->arr_buttons, "bavanca", "nm_move ('avanca');", "nm_move ('avanca');", "sc_b_avc_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-15", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && ('total' != $this->form_paginacao)) {
        $sCondStyle = ($this->nmgp_botoes['forward'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bavanca_off", "nm_move ('avanca');", "nm_move ('avanca');", "sc_b_avc_off_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-16", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && ('total' != $this->form_paginacao)) {
        $sCondStyle = ($this->nmgp_botoes['last'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bfinal", "nm_move ('final');", "nm_move ('final');", "sc_b_fim_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-17", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && ('total' != $this->form_paginacao)) {
        $sCondStyle = ($this->nmgp_botoes['last'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bfinal_off", "nm_move ('final');", "nm_move ('final');", "sc_b_fim_off_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-18", "", "");?>
 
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['run_iframe'] != "R")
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
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['run_iframe'] != "F") { if ('parcial' == $this->form_paginacao) {?><script>summary_atualiza(<?php echo ($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['reg_start'] + 1). ", " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['reg_qtd'] . ", " . ($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['total'] + 1)?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['run_iframe'] != "F") { if ('total' == $this->form_paginacao) {?><script>summary_atualiza(1, <?php echo $this->sc_max_reg . ", " . $this->sc_max_reg?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['run_iframe'] != "F") { ?><script>navpage_atualiza('<?php echo $this->SC_nav_page ?>');</script><?php } ?>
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
if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['run_modal']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['run_modal'])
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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("form_activo_fijo_niif");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("form_activo_fijo_niif");
 parent.scAjaxDetailHeight("form_activo_fijo_niif", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("form_activo_fijo_niif", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("form_activo_fijo_niif", <?php echo $sTamanhoIframe; ?>);
 }
</script>
<?php
    }
}
?>
<?php
if (isset($this->NM_ajax_info['displayMsg']) && $this->NM_ajax_info['displayMsg'])
{
?>
<script type="text/javascript">
_scAjaxShowMessage(scMsgDefTitle, "<?php echo $this->NM_ajax_info['displayMsgTxt']; ?>", false, sc_ajaxMsgTime, false, "Ok", 0, 0, 0, 0, "", "", "", false, true);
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
<script>
bLigEditLookupCall = <?php if ($this->lig_edit_lookup_call) { ?>true<?php } else { ?>false<?php } ?>;
function scLigEditLookupCall()
{
<?php
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif']['sc_modal'])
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
</body> 
</html> 
<?php 
 } 
} 
?> 
