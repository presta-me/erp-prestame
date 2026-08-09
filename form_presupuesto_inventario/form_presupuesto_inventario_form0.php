<?php
class form_presupuesto_inventario_form extends form_presupuesto_inventario_apl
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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmi_titl'] . " - presupuesto_inventario"); } else { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmu_titl'] . " - presupuesto_inventario"); } ?></TITLE>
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
if ($this->Embutida_form && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['sc_modal'] && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['sc_redir_atualiz']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['sc_redir_atualiz'] == 'ok')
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['embutida_pdf']))
 {
 ?>
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_form.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_form<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_tab.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_tab<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/buttons/<?php echo $this->Ini->Str_btn_form . '/' . $this->Ini->Str_btn_form ?>.css" />
<?php
   include_once("../_lib/css/" . $this->Ini->str_schema_all . "_tab.php");
 }
?>
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>form_presupuesto_inventario/form_presupuesto_inventario_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("form_presupuesto_inventario_sajax_js.php");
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

include_once('form_presupuesto_inventario_jquery.php');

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
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['recarga'];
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
 include_once("form_presupuesto_inventario_js0.php");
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
$_SESSION['scriptcase']['error_span_title']['form_presupuesto_inventario'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['form_presupuesto_inventario'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dashboard_info']['maximized']))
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
        	<td id="lin1_col1" class="scFormHeaderFont"><span><?php if ($this->nmgp_opcao == "novo") { echo "" . $this->Ini->Nm_lang['lang_othr_frmi_titl'] . " - presupuesto_inventario"; } else { echo "" . $this->Ini->Nm_lang['lang_othr_frmu_titl'] . " - presupuesto_inventario"; } ?></span></td>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['run_iframe'] != "R")
{
    $NM_btn = false;
      if ($this->nmgp_botoes['qsearch'] == "on" && $opcao_botoes != "novo")
      {
          $OPC_cmp = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['fast_search'][0] : "";
          $OPC_arg = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['fast_search'][1] : "";
          $OPC_dat = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['fast_search'][2] : "";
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
       <?php echo nmButtonOutput($this->arr_buttons, "bnovo", "do_ajax_form_presupuesto_inventario_add_new_line(); return false;", "do_ajax_form_presupuesto_inventario_add_new_line(); return false;", "sc_b_new_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-1", "", "");?>
 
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
    if (($opcao_botoes == "novo") && (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && ($nm_apl_dependente != 1 || $this->nm_Start_new) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['run_iframe'] != "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = (($this->nm_flag_saida_novo == "S" || ($this->nm_Start_new && !$this->aba_iframe)) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "document.F5.action='" . $nm_url_saida. "'; document.F5.submit();", "document.F5.action='" . $nm_url_saida. "'; document.F5.submit();", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-6", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['run_iframe'] == "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = ($this->nm_flag_saida_novo == "S" && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "document.F5.action='" . $nm_url_saida. "'; document.F5.submit();", "document.F5.action='" . $nm_url_saida. "'; document.F5.submit();", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-7", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-8", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-9", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-10", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['empty_filter'] = true;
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
   if (!isset($this->nmgp_cmp_hidden['id_pre_']))
   {
       $this->nmgp_cmp_hidden['id_pre_'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['idcentro_']))
   {
       $this->nmgp_cmp_hidden['idcentro_'] = 'off';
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
   <?php if (isset($this->nmgp_cmp_hidden['idcentro_']) && $this->nmgp_cmp_hidden['idcentro_'] == 'off') { $sStyleHidden_idcentro_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['idcentro_']) || $this->nmgp_cmp_hidden['idcentro_'] == 'on') {
      if (!isset($this->nm_new_label['idcentro_'])) {
          $this->nm_new_label['idcentro_'] = "Idcentro"; } ?>

    <TD class="scFormLabelOddMult css_idcentro__label" id="hidden_field_label_idcentro_" style="<?php echo $sStyleHidden_idcentro_; ?>" > <?php echo $this->nm_new_label['idcentro_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['periodo_']) && $this->nmgp_cmp_hidden['periodo_'] == 'off') { $sStyleHidden_periodo_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['periodo_']) || $this->nmgp_cmp_hidden['periodo_'] == 'on') {
      if (!isset($this->nm_new_label['periodo_'])) {
          $this->nm_new_label['periodo_'] = "Año"; } ?>

    <TD class="scFormLabelOddMult css_periodo__label" id="hidden_field_label_periodo_" style="<?php echo $sStyleHidden_periodo_; ?>" > <?php echo $this->nm_new_label['periodo_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['ene_']) && $this->nmgp_cmp_hidden['ene_'] == 'off') { $sStyleHidden_ene_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['ene_']) || $this->nmgp_cmp_hidden['ene_'] == 'on') {
      if (!isset($this->nm_new_label['ene_'])) {
          $this->nm_new_label['ene_'] = "Ene"; } ?>

    <TD class="scFormLabelOddMult css_ene__label" id="hidden_field_label_ene_" style="<?php echo $sStyleHidden_ene_; ?>" > <?php echo $this->nm_new_label['ene_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['feb_']) && $this->nmgp_cmp_hidden['feb_'] == 'off') { $sStyleHidden_feb_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['feb_']) || $this->nmgp_cmp_hidden['feb_'] == 'on') {
      if (!isset($this->nm_new_label['feb_'])) {
          $this->nm_new_label['feb_'] = "Feb"; } ?>

    <TD class="scFormLabelOddMult css_feb__label" id="hidden_field_label_feb_" style="<?php echo $sStyleHidden_feb_; ?>" > <?php echo $this->nm_new_label['feb_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['mar_']) && $this->nmgp_cmp_hidden['mar_'] == 'off') { $sStyleHidden_mar_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['mar_']) || $this->nmgp_cmp_hidden['mar_'] == 'on') {
      if (!isset($this->nm_new_label['mar_'])) {
          $this->nm_new_label['mar_'] = "Mar"; } ?>

    <TD class="scFormLabelOddMult css_mar__label" id="hidden_field_label_mar_" style="<?php echo $sStyleHidden_mar_; ?>" > <?php echo $this->nm_new_label['mar_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['abr_']) && $this->nmgp_cmp_hidden['abr_'] == 'off') { $sStyleHidden_abr_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['abr_']) || $this->nmgp_cmp_hidden['abr_'] == 'on') {
      if (!isset($this->nm_new_label['abr_'])) {
          $this->nm_new_label['abr_'] = "Abr"; } ?>

    <TD class="scFormLabelOddMult css_abr__label" id="hidden_field_label_abr_" style="<?php echo $sStyleHidden_abr_; ?>" > <?php echo $this->nm_new_label['abr_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['may_']) && $this->nmgp_cmp_hidden['may_'] == 'off') { $sStyleHidden_may_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['may_']) || $this->nmgp_cmp_hidden['may_'] == 'on') {
      if (!isset($this->nm_new_label['may_'])) {
          $this->nm_new_label['may_'] = "May"; } ?>

    <TD class="scFormLabelOddMult css_may__label" id="hidden_field_label_may_" style="<?php echo $sStyleHidden_may_; ?>" > <?php echo $this->nm_new_label['may_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['jun_']) && $this->nmgp_cmp_hidden['jun_'] == 'off') { $sStyleHidden_jun_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['jun_']) || $this->nmgp_cmp_hidden['jun_'] == 'on') {
      if (!isset($this->nm_new_label['jun_'])) {
          $this->nm_new_label['jun_'] = "Jun"; } ?>

    <TD class="scFormLabelOddMult css_jun__label" id="hidden_field_label_jun_" style="<?php echo $sStyleHidden_jun_; ?>" > <?php echo $this->nm_new_label['jun_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['jul_']) && $this->nmgp_cmp_hidden['jul_'] == 'off') { $sStyleHidden_jul_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['jul_']) || $this->nmgp_cmp_hidden['jul_'] == 'on') {
      if (!isset($this->nm_new_label['jul_'])) {
          $this->nm_new_label['jul_'] = "Jul"; } ?>

    <TD class="scFormLabelOddMult css_jul__label" id="hidden_field_label_jul_" style="<?php echo $sStyleHidden_jul_; ?>" > <?php echo $this->nm_new_label['jul_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['ago_']) && $this->nmgp_cmp_hidden['ago_'] == 'off') { $sStyleHidden_ago_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['ago_']) || $this->nmgp_cmp_hidden['ago_'] == 'on') {
      if (!isset($this->nm_new_label['ago_'])) {
          $this->nm_new_label['ago_'] = "Ago"; } ?>

    <TD class="scFormLabelOddMult css_ago__label" id="hidden_field_label_ago_" style="<?php echo $sStyleHidden_ago_; ?>" > <?php echo $this->nm_new_label['ago_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['sep_']) && $this->nmgp_cmp_hidden['sep_'] == 'off') { $sStyleHidden_sep_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['sep_']) || $this->nmgp_cmp_hidden['sep_'] == 'on') {
      if (!isset($this->nm_new_label['sep_'])) {
          $this->nm_new_label['sep_'] = "Sep"; } ?>

    <TD class="scFormLabelOddMult css_sep__label" id="hidden_field_label_sep_" style="<?php echo $sStyleHidden_sep_; ?>" > <?php echo $this->nm_new_label['sep_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['oct_']) && $this->nmgp_cmp_hidden['oct_'] == 'off') { $sStyleHidden_oct_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['oct_']) || $this->nmgp_cmp_hidden['oct_'] == 'on') {
      if (!isset($this->nm_new_label['oct_'])) {
          $this->nm_new_label['oct_'] = "Oct"; } ?>

    <TD class="scFormLabelOddMult css_oct__label" id="hidden_field_label_oct_" style="<?php echo $sStyleHidden_oct_; ?>" > <?php echo $this->nm_new_label['oct_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['nov_']) && $this->nmgp_cmp_hidden['nov_'] == 'off') { $sStyleHidden_nov_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['nov_']) || $this->nmgp_cmp_hidden['nov_'] == 'on') {
      if (!isset($this->nm_new_label['nov_'])) {
          $this->nm_new_label['nov_'] = "Nov"; } ?>

    <TD class="scFormLabelOddMult css_nov__label" id="hidden_field_label_nov_" style="<?php echo $sStyleHidden_nov_; ?>" > <?php echo $this->nm_new_label['nov_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['dic_']) && $this->nmgp_cmp_hidden['dic_'] == 'off') { $sStyleHidden_dic_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['dic_']) || $this->nmgp_cmp_hidden['dic_'] == 'on') {
      if (!isset($this->nm_new_label['dic_'])) {
          $this->nm_new_label['dic_'] = "Dic"; } ?>

    <TD class="scFormLabelOddMult css_dic__label" id="hidden_field_label_dic_" style="<?php echo $sStyleHidden_dic_; ?>" > <?php echo $this->nm_new_label['dic_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if ((!isset($this->nmgp_cmp_hidden['id_pre_']) || $this->nmgp_cmp_hidden['id_pre_'] == 'on') && ((isset($this->Embutida_form) && $this->Embutida_form) || ($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir"))) { 
      if (!isset($this->nm_new_label['id_pre_'])) {
          $this->nm_new_label['id_pre_'] = "Id Pre"; } ?>

    <TD class="scFormLabelOddMult css_id_pre__label" id="hidden_field_label_id_pre_" style="<?php echo $sStyleHidden_id_pre_; ?>" > <?php echo $this->nm_new_label['id_pre_'] ?> </TD>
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
       $iStart = sizeof($this->form_vert_form_presupuesto_inventario);
       $guarda_nmgp_opcao = $this->nmgp_opcao;
       $guarda_form_vert_form_presupuesto_inventario = $this->form_vert_form_presupuesto_inventario;
       $this->nmgp_opcao = 'novo';
   } 
   if ($this->Embutida_form && empty($this->form_vert_form_presupuesto_inventario))
   {
       $sc_seq_vert = 0;
   }
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['id_pre_']))
           {
               $this->nmgp_cmp_readonly['id_pre_'] = 'on';
           }
   foreach ($this->form_vert_form_presupuesto_inventario as $sc_seq_vert => $sc_lixo)
   {
       $this->loadRecordState($sc_seq_vert);
       if (isset($this->Embutida_ronly) && $this->Embutida_ronly && !$Line_Add)
       {
           $this->nmgp_cmp_readonly['idcentro_'] = true;
           $this->nmgp_cmp_readonly['periodo_'] = true;
           $this->nmgp_cmp_readonly['ene_'] = true;
           $this->nmgp_cmp_readonly['feb_'] = true;
           $this->nmgp_cmp_readonly['mar_'] = true;
           $this->nmgp_cmp_readonly['abr_'] = true;
           $this->nmgp_cmp_readonly['may_'] = true;
           $this->nmgp_cmp_readonly['jun_'] = true;
           $this->nmgp_cmp_readonly['jul_'] = true;
           $this->nmgp_cmp_readonly['ago_'] = true;
           $this->nmgp_cmp_readonly['sep_'] = true;
           $this->nmgp_cmp_readonly['oct_'] = true;
           $this->nmgp_cmp_readonly['nov_'] = true;
           $this->nmgp_cmp_readonly['dic_'] = true;
           $this->nmgp_cmp_readonly['id_pre_'] = true;
       }
       elseif ($Line_Add)
       {
           if (!isset($this->nmgp_cmp_readonly['idcentro_']) || $this->nmgp_cmp_readonly['idcentro_'] != "on") {$this->nmgp_cmp_readonly['idcentro_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['periodo_']) || $this->nmgp_cmp_readonly['periodo_'] != "on") {$this->nmgp_cmp_readonly['periodo_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['ene_']) || $this->nmgp_cmp_readonly['ene_'] != "on") {$this->nmgp_cmp_readonly['ene_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['feb_']) || $this->nmgp_cmp_readonly['feb_'] != "on") {$this->nmgp_cmp_readonly['feb_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['mar_']) || $this->nmgp_cmp_readonly['mar_'] != "on") {$this->nmgp_cmp_readonly['mar_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['abr_']) || $this->nmgp_cmp_readonly['abr_'] != "on") {$this->nmgp_cmp_readonly['abr_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['may_']) || $this->nmgp_cmp_readonly['may_'] != "on") {$this->nmgp_cmp_readonly['may_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['jun_']) || $this->nmgp_cmp_readonly['jun_'] != "on") {$this->nmgp_cmp_readonly['jun_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['jul_']) || $this->nmgp_cmp_readonly['jul_'] != "on") {$this->nmgp_cmp_readonly['jul_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['ago_']) || $this->nmgp_cmp_readonly['ago_'] != "on") {$this->nmgp_cmp_readonly['ago_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['sep_']) || $this->nmgp_cmp_readonly['sep_'] != "on") {$this->nmgp_cmp_readonly['sep_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['oct_']) || $this->nmgp_cmp_readonly['oct_'] != "on") {$this->nmgp_cmp_readonly['oct_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['nov_']) || $this->nmgp_cmp_readonly['nov_'] != "on") {$this->nmgp_cmp_readonly['nov_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['dic_']) || $this->nmgp_cmp_readonly['dic_'] != "on") {$this->nmgp_cmp_readonly['dic_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['id_pre_']) || $this->nmgp_cmp_readonly['id_pre_'] != "on") {$this->nmgp_cmp_readonly['id_pre_'] = false;}
       }
              foreach ($this->form_vert_form_preenchimento[$sc_seq_vert] as $sCmpNome => $mCmpVal)
              {
                  eval("\$this->" . $sCmpNome . " = \$mCmpVal;");
              }
        $this->idcentro_ = $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['idcentro_']; 
       $idcentro_ = $this->idcentro_; 
       if (!isset($this->nmgp_cmp_hidden['idcentro_']))
       {
           $this->nmgp_cmp_hidden['idcentro_'] = 'off';
       }
       $sStyleHidden_idcentro_ = '';
       if (isset($sCheckRead_idcentro_))
       {
           unset($sCheckRead_idcentro_);
       }
       if (isset($this->nmgp_cmp_readonly['idcentro_']))
       {
           $sCheckRead_idcentro_ = $this->nmgp_cmp_readonly['idcentro_'];
       }
       if (isset($this->nmgp_cmp_hidden['idcentro_']) && $this->nmgp_cmp_hidden['idcentro_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['idcentro_']);
           $sStyleHidden_idcentro_ = 'display: none;';
       }
       $bTestReadOnly_idcentro_ = true;
       $sStyleReadLab_idcentro_ = 'display: none;';
       $sStyleReadInp_idcentro_ = '';
       if (isset($this->nmgp_cmp_readonly['idcentro_']) && $this->nmgp_cmp_readonly['idcentro_'] == 'on')
       {
           $bTestReadOnly_idcentro_ = false;
           unset($this->nmgp_cmp_readonly['idcentro_']);
           $sStyleReadLab_idcentro_ = '';
           $sStyleReadInp_idcentro_ = 'display: none;';
       }
       $this->periodo_ = $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['periodo_']; 
       $periodo_ = $this->periodo_; 
       $sStyleHidden_periodo_ = '';
       if (isset($sCheckRead_periodo_))
       {
           unset($sCheckRead_periodo_);
       }
       if (isset($this->nmgp_cmp_readonly['periodo_']))
       {
           $sCheckRead_periodo_ = $this->nmgp_cmp_readonly['periodo_'];
       }
       if (isset($this->nmgp_cmp_hidden['periodo_']) && $this->nmgp_cmp_hidden['periodo_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['periodo_']);
           $sStyleHidden_periodo_ = 'display: none;';
       }
       $bTestReadOnly_periodo_ = true;
       $sStyleReadLab_periodo_ = 'display: none;';
       $sStyleReadInp_periodo_ = '';
       if (isset($this->nmgp_cmp_readonly['periodo_']) && $this->nmgp_cmp_readonly['periodo_'] == 'on')
       {
           $bTestReadOnly_periodo_ = false;
           unset($this->nmgp_cmp_readonly['periodo_']);
           $sStyleReadLab_periodo_ = '';
           $sStyleReadInp_periodo_ = 'display: none;';
       }
       $this->ene_ = $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['ene_']; 
       $ene_ = $this->ene_; 
       $sStyleHidden_ene_ = '';
       if (isset($sCheckRead_ene_))
       {
           unset($sCheckRead_ene_);
       }
       if (isset($this->nmgp_cmp_readonly['ene_']))
       {
           $sCheckRead_ene_ = $this->nmgp_cmp_readonly['ene_'];
       }
       if (isset($this->nmgp_cmp_hidden['ene_']) && $this->nmgp_cmp_hidden['ene_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['ene_']);
           $sStyleHidden_ene_ = 'display: none;';
       }
       $bTestReadOnly_ene_ = true;
       $sStyleReadLab_ene_ = 'display: none;';
       $sStyleReadInp_ene_ = '';
       if (isset($this->nmgp_cmp_readonly['ene_']) && $this->nmgp_cmp_readonly['ene_'] == 'on')
       {
           $bTestReadOnly_ene_ = false;
           unset($this->nmgp_cmp_readonly['ene_']);
           $sStyleReadLab_ene_ = '';
           $sStyleReadInp_ene_ = 'display: none;';
       }
       $this->feb_ = $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['feb_']; 
       $feb_ = $this->feb_; 
       $sStyleHidden_feb_ = '';
       if (isset($sCheckRead_feb_))
       {
           unset($sCheckRead_feb_);
       }
       if (isset($this->nmgp_cmp_readonly['feb_']))
       {
           $sCheckRead_feb_ = $this->nmgp_cmp_readonly['feb_'];
       }
       if (isset($this->nmgp_cmp_hidden['feb_']) && $this->nmgp_cmp_hidden['feb_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['feb_']);
           $sStyleHidden_feb_ = 'display: none;';
       }
       $bTestReadOnly_feb_ = true;
       $sStyleReadLab_feb_ = 'display: none;';
       $sStyleReadInp_feb_ = '';
       if (isset($this->nmgp_cmp_readonly['feb_']) && $this->nmgp_cmp_readonly['feb_'] == 'on')
       {
           $bTestReadOnly_feb_ = false;
           unset($this->nmgp_cmp_readonly['feb_']);
           $sStyleReadLab_feb_ = '';
           $sStyleReadInp_feb_ = 'display: none;';
       }
       $this->mar_ = $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['mar_']; 
       $mar_ = $this->mar_; 
       $sStyleHidden_mar_ = '';
       if (isset($sCheckRead_mar_))
       {
           unset($sCheckRead_mar_);
       }
       if (isset($this->nmgp_cmp_readonly['mar_']))
       {
           $sCheckRead_mar_ = $this->nmgp_cmp_readonly['mar_'];
       }
       if (isset($this->nmgp_cmp_hidden['mar_']) && $this->nmgp_cmp_hidden['mar_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['mar_']);
           $sStyleHidden_mar_ = 'display: none;';
       }
       $bTestReadOnly_mar_ = true;
       $sStyleReadLab_mar_ = 'display: none;';
       $sStyleReadInp_mar_ = '';
       if (isset($this->nmgp_cmp_readonly['mar_']) && $this->nmgp_cmp_readonly['mar_'] == 'on')
       {
           $bTestReadOnly_mar_ = false;
           unset($this->nmgp_cmp_readonly['mar_']);
           $sStyleReadLab_mar_ = '';
           $sStyleReadInp_mar_ = 'display: none;';
       }
       $this->abr_ = $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['abr_']; 
       $abr_ = $this->abr_; 
       $sStyleHidden_abr_ = '';
       if (isset($sCheckRead_abr_))
       {
           unset($sCheckRead_abr_);
       }
       if (isset($this->nmgp_cmp_readonly['abr_']))
       {
           $sCheckRead_abr_ = $this->nmgp_cmp_readonly['abr_'];
       }
       if (isset($this->nmgp_cmp_hidden['abr_']) && $this->nmgp_cmp_hidden['abr_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['abr_']);
           $sStyleHidden_abr_ = 'display: none;';
       }
       $bTestReadOnly_abr_ = true;
       $sStyleReadLab_abr_ = 'display: none;';
       $sStyleReadInp_abr_ = '';
       if (isset($this->nmgp_cmp_readonly['abr_']) && $this->nmgp_cmp_readonly['abr_'] == 'on')
       {
           $bTestReadOnly_abr_ = false;
           unset($this->nmgp_cmp_readonly['abr_']);
           $sStyleReadLab_abr_ = '';
           $sStyleReadInp_abr_ = 'display: none;';
       }
       $this->may_ = $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['may_']; 
       $may_ = $this->may_; 
       $sStyleHidden_may_ = '';
       if (isset($sCheckRead_may_))
       {
           unset($sCheckRead_may_);
       }
       if (isset($this->nmgp_cmp_readonly['may_']))
       {
           $sCheckRead_may_ = $this->nmgp_cmp_readonly['may_'];
       }
       if (isset($this->nmgp_cmp_hidden['may_']) && $this->nmgp_cmp_hidden['may_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['may_']);
           $sStyleHidden_may_ = 'display: none;';
       }
       $bTestReadOnly_may_ = true;
       $sStyleReadLab_may_ = 'display: none;';
       $sStyleReadInp_may_ = '';
       if (isset($this->nmgp_cmp_readonly['may_']) && $this->nmgp_cmp_readonly['may_'] == 'on')
       {
           $bTestReadOnly_may_ = false;
           unset($this->nmgp_cmp_readonly['may_']);
           $sStyleReadLab_may_ = '';
           $sStyleReadInp_may_ = 'display: none;';
       }
       $this->jun_ = $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['jun_']; 
       $jun_ = $this->jun_; 
       $sStyleHidden_jun_ = '';
       if (isset($sCheckRead_jun_))
       {
           unset($sCheckRead_jun_);
       }
       if (isset($this->nmgp_cmp_readonly['jun_']))
       {
           $sCheckRead_jun_ = $this->nmgp_cmp_readonly['jun_'];
       }
       if (isset($this->nmgp_cmp_hidden['jun_']) && $this->nmgp_cmp_hidden['jun_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['jun_']);
           $sStyleHidden_jun_ = 'display: none;';
       }
       $bTestReadOnly_jun_ = true;
       $sStyleReadLab_jun_ = 'display: none;';
       $sStyleReadInp_jun_ = '';
       if (isset($this->nmgp_cmp_readonly['jun_']) && $this->nmgp_cmp_readonly['jun_'] == 'on')
       {
           $bTestReadOnly_jun_ = false;
           unset($this->nmgp_cmp_readonly['jun_']);
           $sStyleReadLab_jun_ = '';
           $sStyleReadInp_jun_ = 'display: none;';
       }
       $this->jul_ = $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['jul_']; 
       $jul_ = $this->jul_; 
       $sStyleHidden_jul_ = '';
       if (isset($sCheckRead_jul_))
       {
           unset($sCheckRead_jul_);
       }
       if (isset($this->nmgp_cmp_readonly['jul_']))
       {
           $sCheckRead_jul_ = $this->nmgp_cmp_readonly['jul_'];
       }
       if (isset($this->nmgp_cmp_hidden['jul_']) && $this->nmgp_cmp_hidden['jul_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['jul_']);
           $sStyleHidden_jul_ = 'display: none;';
       }
       $bTestReadOnly_jul_ = true;
       $sStyleReadLab_jul_ = 'display: none;';
       $sStyleReadInp_jul_ = '';
       if (isset($this->nmgp_cmp_readonly['jul_']) && $this->nmgp_cmp_readonly['jul_'] == 'on')
       {
           $bTestReadOnly_jul_ = false;
           unset($this->nmgp_cmp_readonly['jul_']);
           $sStyleReadLab_jul_ = '';
           $sStyleReadInp_jul_ = 'display: none;';
       }
       $this->ago_ = $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['ago_']; 
       $ago_ = $this->ago_; 
       $sStyleHidden_ago_ = '';
       if (isset($sCheckRead_ago_))
       {
           unset($sCheckRead_ago_);
       }
       if (isset($this->nmgp_cmp_readonly['ago_']))
       {
           $sCheckRead_ago_ = $this->nmgp_cmp_readonly['ago_'];
       }
       if (isset($this->nmgp_cmp_hidden['ago_']) && $this->nmgp_cmp_hidden['ago_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['ago_']);
           $sStyleHidden_ago_ = 'display: none;';
       }
       $bTestReadOnly_ago_ = true;
       $sStyleReadLab_ago_ = 'display: none;';
       $sStyleReadInp_ago_ = '';
       if (isset($this->nmgp_cmp_readonly['ago_']) && $this->nmgp_cmp_readonly['ago_'] == 'on')
       {
           $bTestReadOnly_ago_ = false;
           unset($this->nmgp_cmp_readonly['ago_']);
           $sStyleReadLab_ago_ = '';
           $sStyleReadInp_ago_ = 'display: none;';
       }
       $this->sep_ = $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['sep_']; 
       $sep_ = $this->sep_; 
       $sStyleHidden_sep_ = '';
       if (isset($sCheckRead_sep_))
       {
           unset($sCheckRead_sep_);
       }
       if (isset($this->nmgp_cmp_readonly['sep_']))
       {
           $sCheckRead_sep_ = $this->nmgp_cmp_readonly['sep_'];
       }
       if (isset($this->nmgp_cmp_hidden['sep_']) && $this->nmgp_cmp_hidden['sep_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['sep_']);
           $sStyleHidden_sep_ = 'display: none;';
       }
       $bTestReadOnly_sep_ = true;
       $sStyleReadLab_sep_ = 'display: none;';
       $sStyleReadInp_sep_ = '';
       if (isset($this->nmgp_cmp_readonly['sep_']) && $this->nmgp_cmp_readonly['sep_'] == 'on')
       {
           $bTestReadOnly_sep_ = false;
           unset($this->nmgp_cmp_readonly['sep_']);
           $sStyleReadLab_sep_ = '';
           $sStyleReadInp_sep_ = 'display: none;';
       }
       $this->oct_ = $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['oct_']; 
       $oct_ = $this->oct_; 
       $sStyleHidden_oct_ = '';
       if (isset($sCheckRead_oct_))
       {
           unset($sCheckRead_oct_);
       }
       if (isset($this->nmgp_cmp_readonly['oct_']))
       {
           $sCheckRead_oct_ = $this->nmgp_cmp_readonly['oct_'];
       }
       if (isset($this->nmgp_cmp_hidden['oct_']) && $this->nmgp_cmp_hidden['oct_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['oct_']);
           $sStyleHidden_oct_ = 'display: none;';
       }
       $bTestReadOnly_oct_ = true;
       $sStyleReadLab_oct_ = 'display: none;';
       $sStyleReadInp_oct_ = '';
       if (isset($this->nmgp_cmp_readonly['oct_']) && $this->nmgp_cmp_readonly['oct_'] == 'on')
       {
           $bTestReadOnly_oct_ = false;
           unset($this->nmgp_cmp_readonly['oct_']);
           $sStyleReadLab_oct_ = '';
           $sStyleReadInp_oct_ = 'display: none;';
       }
       $this->nov_ = $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['nov_']; 
       $nov_ = $this->nov_; 
       $sStyleHidden_nov_ = '';
       if (isset($sCheckRead_nov_))
       {
           unset($sCheckRead_nov_);
       }
       if (isset($this->nmgp_cmp_readonly['nov_']))
       {
           $sCheckRead_nov_ = $this->nmgp_cmp_readonly['nov_'];
       }
       if (isset($this->nmgp_cmp_hidden['nov_']) && $this->nmgp_cmp_hidden['nov_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['nov_']);
           $sStyleHidden_nov_ = 'display: none;';
       }
       $bTestReadOnly_nov_ = true;
       $sStyleReadLab_nov_ = 'display: none;';
       $sStyleReadInp_nov_ = '';
       if (isset($this->nmgp_cmp_readonly['nov_']) && $this->nmgp_cmp_readonly['nov_'] == 'on')
       {
           $bTestReadOnly_nov_ = false;
           unset($this->nmgp_cmp_readonly['nov_']);
           $sStyleReadLab_nov_ = '';
           $sStyleReadInp_nov_ = 'display: none;';
       }
       $this->dic_ = $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['dic_']; 
       $dic_ = $this->dic_; 
       $sStyleHidden_dic_ = '';
       if (isset($sCheckRead_dic_))
       {
           unset($sCheckRead_dic_);
       }
       if (isset($this->nmgp_cmp_readonly['dic_']))
       {
           $sCheckRead_dic_ = $this->nmgp_cmp_readonly['dic_'];
       }
       if (isset($this->nmgp_cmp_hidden['dic_']) && $this->nmgp_cmp_hidden['dic_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['dic_']);
           $sStyleHidden_dic_ = 'display: none;';
       }
       $bTestReadOnly_dic_ = true;
       $sStyleReadLab_dic_ = 'display: none;';
       $sStyleReadInp_dic_ = '';
       if (isset($this->nmgp_cmp_readonly['dic_']) && $this->nmgp_cmp_readonly['dic_'] == 'on')
       {
           $bTestReadOnly_dic_ = false;
           unset($this->nmgp_cmp_readonly['dic_']);
           $sStyleReadLab_dic_ = '';
           $sStyleReadInp_dic_ = 'display: none;';
       }
       $this->id_pre_ = $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['id_pre_']; 
       $id_pre_ = $this->id_pre_; 
       if (!isset($this->nmgp_cmp_hidden['id_pre_']))
       {
           $this->nmgp_cmp_hidden['id_pre_'] = 'off';
       }
       $sStyleHidden_id_pre_ = '';
       if (isset($sCheckRead_id_pre_))
       {
           unset($sCheckRead_id_pre_);
       }
       if (isset($this->nmgp_cmp_readonly['id_pre_']))
       {
           $sCheckRead_id_pre_ = $this->nmgp_cmp_readonly['id_pre_'];
       }
       if (isset($this->nmgp_cmp_hidden['id_pre_']) && $this->nmgp_cmp_hidden['id_pre_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['id_pre_']);
           $sStyleHidden_id_pre_ = 'display: none;';
       }
       $bTestReadOnly_id_pre_ = true;
       $sStyleReadLab_id_pre_ = 'display: none;';
       $sStyleReadInp_id_pre_ = '';
       if (/*($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir") || */(isset($this->nmgp_cmp_readonly["id_pre_"]) &&  $this->nmgp_cmp_readonly["id_pre_"] == "on"))
       {
           $bTestReadOnly_id_pre_ = false;
           unset($this->nmgp_cmp_readonly['id_pre_']);
           $sStyleReadLab_id_pre_ = '';
           $sStyleReadInp_id_pre_ = 'display: none;';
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
<?php echo nmButtonOutput($this->arr_buttons, "bmd_novo", "do_ajax_form_presupuesto_inventario_add_new_line(" . $sc_seq_vert . ")", "do_ajax_form_presupuesto_inventario_add_new_line(" . $sc_seq_vert . ")", "sc_new_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php }?>
<?php
  $Style_add_line = (!$Line_Add) ? "display: none" : "";
?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_cancelar", "do_ajax_form_presupuesto_inventario_cancel_insert(" . $sc_seq_vert . ")", "do_ajax_form_presupuesto_inventario_cancel_insert(" . $sc_seq_vert . ")", "sc_canceli_line_" . $sc_seq_vert . "", "", "", "" . $Style_add_line . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_cancelar", "do_ajax_form_presupuesto_inventario_cancel_update(" . $sc_seq_vert . ")", "do_ajax_form_presupuesto_inventario_cancel_update(" . $sc_seq_vert . ")", "sc_cancelu_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 </TD>
   <?php }?>
   <?php if (isset($this->nmgp_cmp_hidden['idcentro_']) && $this->nmgp_cmp_hidden['idcentro_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="idcentro_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($idcentro_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_idcentro__line" id="hidden_field_data_idcentro_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_idcentro_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_idcentro__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_idcentro_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["idcentro_"]) &&  $this->nmgp_cmp_readonly["idcentro_"] == "on") { 

 ?>
<input type="hidden" name="idcentro_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($idcentro_) . "\">" . $idcentro_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_idcentro_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-idcentro_<?php echo $sc_seq_vert ?> css_idcentro__line" style="<?php echo $sStyleReadLab_idcentro_; ?>"><?php echo $this->form_encode_input($this->idcentro_); ?></span><span id="id_read_off_idcentro_<?php echo $sc_seq_vert ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_idcentro_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_idcentro__obj" style="" id="id_sc_field_idcentro_<?php echo $sc_seq_vert ?>" type=text name="idcentro_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($idcentro_) ?>"
 size=11 alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['idcentro_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['idcentro_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_idcentro_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_idcentro_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['periodo_']) && $this->nmgp_cmp_hidden['periodo_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="periodo_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($periodo_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_periodo__line" id="hidden_field_data_periodo_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_periodo_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_periodo__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_periodo_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["periodo_"]) &&  $this->nmgp_cmp_readonly["periodo_"] == "on") { 

 ?>
<input type="hidden" name="periodo_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($periodo_) . "\">" . $periodo_ . ""; ?>
<?php } else { ?>
<?php
    $old_periodo_ = $this->periodo_;
    nmgp_Form_Datas($this->periodo_, $this->field_config['periodo_']['date_format'], $this->field_config['periodo_']['date_sep']);
?>
<span id="id_read_on_periodo_<?php echo $sc_seq_vert ; ?>" class="css_periodo__line" style="<?php echo $sStyleReadLab_periodo_; ?>"><?php echo $this->form_encode_input($this->periodo_); ?></span><span id="id_read_off_periodo_<?php echo $sc_seq_vert ; ?>" style="<?php echo $sStyleReadInp_periodo_; ?>"><?php
    $this->periodo_ = $old_periodo_;
?>
<?php
    $s_date_info_pos  = strtolower(str_replace('aaaa', 'yyyy', $this->field_config['periodo_']['date_format']));
    $i_date_pos_day   = strpos($s_date_info_pos, 'dd');
    $i_date_pos_month = strpos($s_date_info_pos, 'mm');
    $i_date_pos_year  = strpos($s_date_info_pos, 'yyyy');
    $i_arr_date_pos   = array($i_date_pos_day => 'd', $i_date_pos_month => 'm', $i_date_pos_year => 'y');
    ksort($i_arr_date_pos);
    $old_periodo_ = $this->periodo_;
    nmgp_Form_Datas($this->periodo_, $this->field_config['periodo_']['date_format'], $this->field_config['periodo_']['date_sep']);
?>
<?php
    foreach ($i_arr_date_pos as $IX => $Part_date)
    {
        if ($Part_date == "d")
        {
?>
<select class="sc-js-input scFormObjectOddMult css_periodo__obj" style="" name="periodo_<?php echo $sc_seq_vert ?>_dia" id="id_sc_field_periodo_<?php echo $sc_seq_vert ?>_dia">
  <option value="01"<?php  if (substr($this->periodo_, $i_date_pos_day, 2) == "01") { echo " selected" ;} ?>>01</option>
  <option value="02"<?php  if (substr($this->periodo_, $i_date_pos_day, 2) == "02") { echo " selected" ;} ?>>02</option>
  <option value="03"<?php  if (substr($this->periodo_, $i_date_pos_day, 2) == "03") { echo " selected" ;} ?>>03</option>
  <option value="04"<?php  if (substr($this->periodo_, $i_date_pos_day, 2) == "04") { echo " selected" ;} ?>>04</option>
  <option value="05"<?php  if (substr($this->periodo_, $i_date_pos_day, 2) == "05") { echo " selected" ;} ?>>05</option>
  <option value="06"<?php  if (substr($this->periodo_, $i_date_pos_day, 2) == "06") { echo " selected" ;} ?>>06</option>
  <option value="07"<?php  if (substr($this->periodo_, $i_date_pos_day, 2) == "07") { echo " selected" ;} ?>>07</option>
  <option value="08"<?php  if (substr($this->periodo_, $i_date_pos_day, 2) == "08") { echo " selected" ;} ?>>08</option>
  <option value="09"<?php  if (substr($this->periodo_, $i_date_pos_day, 2) == "09") { echo " selected" ;} ?>>09</option>
  <option value="10"<?php  if (substr($this->periodo_, $i_date_pos_day, 2) == "10") { echo " selected" ;} ?>>10</option>
  <option value="11"<?php  if (substr($this->periodo_, $i_date_pos_day, 2) == "11") { echo " selected" ;} ?>>11</option>
  <option value="12"<?php  if (substr($this->periodo_, $i_date_pos_day, 2) == "12") { echo " selected" ;} ?>>12</option>
  <option value="13"<?php  if (substr($this->periodo_, $i_date_pos_day, 2) == "13") { echo " selected" ;} ?>>13</option>
  <option value="14"<?php  if (substr($this->periodo_, $i_date_pos_day, 2) == "14") { echo " selected" ;} ?>>14</option>
  <option value="15"<?php  if (substr($this->periodo_, $i_date_pos_day, 2) == "15") { echo " selected" ;} ?>>15</option>
  <option value="16"<?php  if (substr($this->periodo_, $i_date_pos_day, 2) == "16") { echo " selected" ;} ?>>16</option>
  <option value="17"<?php  if (substr($this->periodo_, $i_date_pos_day, 2) == "17") { echo " selected" ;} ?>>17</option>
  <option value="18"<?php  if (substr($this->periodo_, $i_date_pos_day, 2) == "18") { echo " selected" ;} ?>>18</option>
  <option value="19"<?php  if (substr($this->periodo_, $i_date_pos_day, 2) == "19") { echo " selected" ;} ?>>19</option>
  <option value="20"<?php  if (substr($this->periodo_, $i_date_pos_day, 2) == "20") { echo " selected" ;} ?>>20</option>
  <option value="21"<?php  if (substr($this->periodo_, $i_date_pos_day, 2) == "21") { echo " selected" ;} ?>>21</option>
  <option value="22"<?php  if (substr($this->periodo_, $i_date_pos_day, 2) == "22") { echo " selected" ;} ?>>22</option>
  <option value="23"<?php  if (substr($this->periodo_, $i_date_pos_day, 2) == "23") { echo " selected" ;} ?>>23</option>
  <option value="24"<?php  if (substr($this->periodo_, $i_date_pos_day, 2) == "24") { echo " selected" ;} ?>>24</option>
  <option value="25"<?php  if (substr($this->periodo_, $i_date_pos_day, 2) == "25") { echo " selected" ;} ?>>25</option>
  <option value="26"<?php  if (substr($this->periodo_, $i_date_pos_day, 2) == "26") { echo " selected" ;} ?>>26</option>
  <option value="27"<?php  if (substr($this->periodo_, $i_date_pos_day, 2) == "27") { echo " selected" ;} ?>>27</option>
  <option value="28"<?php  if (substr($this->periodo_, $i_date_pos_day, 2) == "28") { echo " selected" ;} ?>>28</option>
  <option value="29"<?php  if (substr($this->periodo_, $i_date_pos_day, 2) == "29") { echo " selected" ;} ?>>29</option>
  <option value="30"<?php  if (substr($this->periodo_, $i_date_pos_day, 2) == "30") { echo " selected" ;} ?>>30</option>
  <option value="31"<?php  if (substr($this->periodo_, $i_date_pos_day, 2) == "31") { echo " selected" ;} ?>>31</option>
</select>
<?php
        }
        if ($Part_date == "m")
        {
?>
<select class="sc-js-input scFormObjectOddMult css_periodo__obj" style="" name="periodo_<?php echo $sc_seq_vert ?>_mes" id="id_sc_field_periodo_<?php echo $sc_seq_vert ?>_mes">
  <option value="01"<?php  if (substr($this->periodo_, $i_date_pos_month, 2) == "01") { echo " selected" ;} ?>>01</option>
  <option value="02"<?php  if (substr($this->periodo_, $i_date_pos_month, 2) == "02") { echo " selected" ;} ?>>02</option>
  <option value="03"<?php  if (substr($this->periodo_, $i_date_pos_month, 2) == "03") { echo " selected" ;} ?>>03</option>
  <option value="04"<?php  if (substr($this->periodo_, $i_date_pos_month, 2) == "04") { echo " selected" ;} ?>>04</option>
  <option value="05"<?php  if (substr($this->periodo_, $i_date_pos_month, 2) == "05") { echo " selected" ;} ?>>05</option>
  <option value="06"<?php  if (substr($this->periodo_, $i_date_pos_month, 2) == "06") { echo " selected" ;} ?>>06</option>
  <option value="07"<?php  if (substr($this->periodo_, $i_date_pos_month, 2) == "07") { echo " selected" ;} ?>>07</option>
  <option value="08"<?php  if (substr($this->periodo_, $i_date_pos_month, 2) == "08") { echo " selected" ;} ?>>08</option>
  <option value="09"<?php  if (substr($this->periodo_, $i_date_pos_month, 2) == "09") { echo " selected" ;} ?>>09</option>
  <option value="10"<?php  if (substr($this->periodo_, $i_date_pos_month, 2) == "10") { echo " selected" ;} ?>>10</option>
  <option value="11"<?php  if (substr($this->periodo_, $i_date_pos_month, 2) == "11") { echo " selected" ;} ?>>11</option>
  <option value="12"<?php  if (substr($this->periodo_, $i_date_pos_month, 2) == "12") { echo " selected" ;} ?>>12</option>
</select>
<?php
        }
        if ($Part_date == "y")
        {
?>
<select class="sc-js-input scFormObjectOddMult css_periodo__obj" style="" name="periodo_<?php echo $sc_seq_vert ?>_ano" id="id_sc_field_periodo_<?php echo $sc_seq_vert ?>_ano">
<?php
  $Combo_ano_ini = 2017;
  $Combo_ano_end = date('Y') + 10;
  for ($I_ano = $Combo_ano_ini; $I_ano <= $Combo_ano_end; $I_ano++)
  {
?>
  <option value="<?php echo $I_ano; ?>"<?php  if (substr($this->periodo_, $i_date_pos_year, 4) == $I_ano) { echo " selected" ;} ?>><?php echo $I_ano; ?></option>
<?php
  }
?>
</select>
<?php
        }
    }
?>
<?php
     $this->periodo_ = $old_periodo_;
?>
<?php  } ?>
</span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_periodo_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_periodo_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['ene_']) && $this->nmgp_cmp_hidden['ene_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ene_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($ene_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_ene__line" id="hidden_field_data_ene_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_ene_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_ene__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_ene_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ene_"]) &&  $this->nmgp_cmp_readonly["ene_"] == "on") { 

 ?>
<input type="hidden" name="ene_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($ene_) . "\">" . $ene_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_ene_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-ene_<?php echo $sc_seq_vert ?> css_ene__line" style="<?php echo $sStyleReadLab_ene_; ?>"><?php echo $this->form_encode_input($this->ene_); ?></span><span id="id_read_off_ene_<?php echo $sc_seq_vert ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_ene_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_ene__obj" style="" id="id_sc_field_ene_<?php echo $sc_seq_vert ?>" type=text name="ene_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($ene_) ?>"
 size=20 alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['ene_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['ene_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['ene_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ene_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ene_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['feb_']) && $this->nmgp_cmp_hidden['feb_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="feb_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($feb_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_feb__line" id="hidden_field_data_feb_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_feb_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_feb__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_feb_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["feb_"]) &&  $this->nmgp_cmp_readonly["feb_"] == "on") { 

 ?>
<input type="hidden" name="feb_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($feb_) . "\">" . $feb_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_feb_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-feb_<?php echo $sc_seq_vert ?> css_feb__line" style="<?php echo $sStyleReadLab_feb_; ?>"><?php echo $this->form_encode_input($this->feb_); ?></span><span id="id_read_off_feb_<?php echo $sc_seq_vert ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_feb_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_feb__obj" style="" id="id_sc_field_feb_<?php echo $sc_seq_vert ?>" type=text name="feb_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($feb_) ?>"
 size=11 alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['feb_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['feb_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['feb_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_feb_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_feb_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['mar_']) && $this->nmgp_cmp_hidden['mar_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="mar_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($mar_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_mar__line" id="hidden_field_data_mar_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_mar_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_mar__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_mar_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["mar_"]) &&  $this->nmgp_cmp_readonly["mar_"] == "on") { 

 ?>
<input type="hidden" name="mar_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($mar_) . "\">" . $mar_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_mar_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-mar_<?php echo $sc_seq_vert ?> css_mar__line" style="<?php echo $sStyleReadLab_mar_; ?>"><?php echo $this->form_encode_input($this->mar_); ?></span><span id="id_read_off_mar_<?php echo $sc_seq_vert ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_mar_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_mar__obj" style="" id="id_sc_field_mar_<?php echo $sc_seq_vert ?>" type=text name="mar_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($mar_) ?>"
 size=11 alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['mar_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['mar_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['mar_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_mar_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_mar_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['abr_']) && $this->nmgp_cmp_hidden['abr_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="abr_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($abr_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_abr__line" id="hidden_field_data_abr_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_abr_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_abr__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_abr_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["abr_"]) &&  $this->nmgp_cmp_readonly["abr_"] == "on") { 

 ?>
<input type="hidden" name="abr_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($abr_) . "\">" . $abr_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_abr_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-abr_<?php echo $sc_seq_vert ?> css_abr__line" style="<?php echo $sStyleReadLab_abr_; ?>"><?php echo $this->form_encode_input($this->abr_); ?></span><span id="id_read_off_abr_<?php echo $sc_seq_vert ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_abr_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_abr__obj" style="" id="id_sc_field_abr_<?php echo $sc_seq_vert ?>" type=text name="abr_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($abr_) ?>"
 size=11 alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['abr_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['abr_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['abr_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_abr_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_abr_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['may_']) && $this->nmgp_cmp_hidden['may_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="may_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($may_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_may__line" id="hidden_field_data_may_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_may_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_may__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_may_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["may_"]) &&  $this->nmgp_cmp_readonly["may_"] == "on") { 

 ?>
<input type="hidden" name="may_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($may_) . "\">" . $may_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_may_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-may_<?php echo $sc_seq_vert ?> css_may__line" style="<?php echo $sStyleReadLab_may_; ?>"><?php echo $this->form_encode_input($this->may_); ?></span><span id="id_read_off_may_<?php echo $sc_seq_vert ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_may_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_may__obj" style="" id="id_sc_field_may_<?php echo $sc_seq_vert ?>" type=text name="may_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($may_) ?>"
 size=20 alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['may_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['may_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['may_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_may_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_may_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['jun_']) && $this->nmgp_cmp_hidden['jun_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="jun_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($jun_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_jun__line" id="hidden_field_data_jun_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_jun_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_jun__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_jun_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["jun_"]) &&  $this->nmgp_cmp_readonly["jun_"] == "on") { 

 ?>
<input type="hidden" name="jun_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($jun_) . "\">" . $jun_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_jun_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-jun_<?php echo $sc_seq_vert ?> css_jun__line" style="<?php echo $sStyleReadLab_jun_; ?>"><?php echo $this->form_encode_input($this->jun_); ?></span><span id="id_read_off_jun_<?php echo $sc_seq_vert ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_jun_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_jun__obj" style="" id="id_sc_field_jun_<?php echo $sc_seq_vert ?>" type=text name="jun_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($jun_) ?>"
 size=11 alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['jun_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['jun_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['jun_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_jun_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_jun_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['jul_']) && $this->nmgp_cmp_hidden['jul_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="jul_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($jul_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_jul__line" id="hidden_field_data_jul_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_jul_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_jul__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_jul_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["jul_"]) &&  $this->nmgp_cmp_readonly["jul_"] == "on") { 

 ?>
<input type="hidden" name="jul_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($jul_) . "\">" . $jul_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_jul_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-jul_<?php echo $sc_seq_vert ?> css_jul__line" style="<?php echo $sStyleReadLab_jul_; ?>"><?php echo $this->form_encode_input($this->jul_); ?></span><span id="id_read_off_jul_<?php echo $sc_seq_vert ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_jul_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_jul__obj" style="" id="id_sc_field_jul_<?php echo $sc_seq_vert ?>" type=text name="jul_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($jul_) ?>"
 size=11 alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['jul_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['jul_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['jul_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_jul_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_jul_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['ago_']) && $this->nmgp_cmp_hidden['ago_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ago_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($ago_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_ago__line" id="hidden_field_data_ago_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_ago_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_ago__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_ago_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ago_"]) &&  $this->nmgp_cmp_readonly["ago_"] == "on") { 

 ?>
<input type="hidden" name="ago_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($ago_) . "\">" . $ago_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_ago_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-ago_<?php echo $sc_seq_vert ?> css_ago__line" style="<?php echo $sStyleReadLab_ago_; ?>"><?php echo $this->form_encode_input($this->ago_); ?></span><span id="id_read_off_ago_<?php echo $sc_seq_vert ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_ago_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_ago__obj" style="" id="id_sc_field_ago_<?php echo $sc_seq_vert ?>" type=text name="ago_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($ago_) ?>"
 size=11 alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['ago_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['ago_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['ago_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ago_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ago_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['sep_']) && $this->nmgp_cmp_hidden['sep_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="sep_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($sep_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_sep__line" id="hidden_field_data_sep_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_sep_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_sep__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_sep_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["sep_"]) &&  $this->nmgp_cmp_readonly["sep_"] == "on") { 

 ?>
<input type="hidden" name="sep_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($sep_) . "\">" . $sep_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_sep_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-sep_<?php echo $sc_seq_vert ?> css_sep__line" style="<?php echo $sStyleReadLab_sep_; ?>"><?php echo $this->form_encode_input($this->sep_); ?></span><span id="id_read_off_sep_<?php echo $sc_seq_vert ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_sep_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_sep__obj" style="" id="id_sc_field_sep_<?php echo $sc_seq_vert ?>" type=text name="sep_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($sep_) ?>"
 size=11 alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['sep_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['sep_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['sep_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_sep_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_sep_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['oct_']) && $this->nmgp_cmp_hidden['oct_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="oct_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($oct_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_oct__line" id="hidden_field_data_oct_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_oct_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_oct__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_oct_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["oct_"]) &&  $this->nmgp_cmp_readonly["oct_"] == "on") { 

 ?>
<input type="hidden" name="oct_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($oct_) . "\">" . $oct_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_oct_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-oct_<?php echo $sc_seq_vert ?> css_oct__line" style="<?php echo $sStyleReadLab_oct_; ?>"><?php echo $this->form_encode_input($this->oct_); ?></span><span id="id_read_off_oct_<?php echo $sc_seq_vert ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_oct_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_oct__obj" style="" id="id_sc_field_oct_<?php echo $sc_seq_vert ?>" type=text name="oct_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($oct_) ?>"
 size=11 alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['oct_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['oct_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['oct_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_oct_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_oct_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['nov_']) && $this->nmgp_cmp_hidden['nov_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="nov_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($nov_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_nov__line" id="hidden_field_data_nov_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_nov_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_nov__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_nov_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["nov_"]) &&  $this->nmgp_cmp_readonly["nov_"] == "on") { 

 ?>
<input type="hidden" name="nov_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($nov_) . "\">" . $nov_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_nov_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-nov_<?php echo $sc_seq_vert ?> css_nov__line" style="<?php echo $sStyleReadLab_nov_; ?>"><?php echo $this->form_encode_input($this->nov_); ?></span><span id="id_read_off_nov_<?php echo $sc_seq_vert ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_nov_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_nov__obj" style="" id="id_sc_field_nov_<?php echo $sc_seq_vert ?>" type=text name="nov_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($nov_) ?>"
 size=11 alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['nov_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['nov_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['nov_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_nov_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_nov_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['dic_']) && $this->nmgp_cmp_hidden['dic_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="dic_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($dic_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_dic__line" id="hidden_field_data_dic_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_dic_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_dic__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_dic_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["dic_"]) &&  $this->nmgp_cmp_readonly["dic_"] == "on") { 

 ?>
<input type="hidden" name="dic_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($dic_) . "\">" . $dic_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_dic_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-dic_<?php echo $sc_seq_vert ?> css_dic__line" style="<?php echo $sStyleReadLab_dic_; ?>"><?php echo $this->form_encode_input($this->dic_); ?></span><span id="id_read_off_dic_<?php echo $sc_seq_vert ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_dic_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_dic__obj" style="" id="id_sc_field_dic_<?php echo $sc_seq_vert ?>" type=text name="dic_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($dic_) ?>"
 size=11 alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['dic_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['dic_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['dic_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_dic_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_dic_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['id_pre_']) && $this->nmgp_cmp_hidden['id_pre_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="id_pre_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($id_pre_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php if ((isset($this->Embutida_form) && $this->Embutida_form) || ($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir")) { ?>

    <TD class="scFormDataOddMult css_id_pre__line" id="hidden_field_data_id_pre_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_id_pre_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_id_pre__line" style="vertical-align: top;padding: 0px"><span id="id_read_on_id_pre_<?php echo $sc_seq_vert ?>" class="css_id_pre__line" style="<?php echo $sStyleReadLab_id_pre_; ?>"><?php echo $this->form_encode_input($this->id_pre_); ?></span><span id="id_read_off_id_pre_<?php echo $sc_seq_vert ?>" style="<?php echo $sStyleReadInp_id_pre_; ?>"><input type="hidden" id="id_sc_field_id_pre_<?php echo $sc_seq_vert ?>" name="id_pre_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($id_pre_) . "\">"?>
<span id="id_ajax_label_id_pre_<?php echo $sc_seq_vert; ?>"><?php echo nl2br($id_pre_); ?></span>
</span></span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_id_pre_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_id_pre_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>
<?php }?>





   </tr>
<?php   
        if (isset($sCheckRead_idcentro_))
       {
           $this->nmgp_cmp_readonly['idcentro_'] = $sCheckRead_idcentro_;
       }
       if ('display: none;' == $sStyleHidden_idcentro_)
       {
           $this->nmgp_cmp_hidden['idcentro_'] = 'off';
       }
       if (isset($sCheckRead_periodo_))
       {
           $this->nmgp_cmp_readonly['periodo_'] = $sCheckRead_periodo_;
       }
       if ('display: none;' == $sStyleHidden_periodo_)
       {
           $this->nmgp_cmp_hidden['periodo_'] = 'off';
       }
       if (isset($sCheckRead_ene_))
       {
           $this->nmgp_cmp_readonly['ene_'] = $sCheckRead_ene_;
       }
       if ('display: none;' == $sStyleHidden_ene_)
       {
           $this->nmgp_cmp_hidden['ene_'] = 'off';
       }
       if (isset($sCheckRead_feb_))
       {
           $this->nmgp_cmp_readonly['feb_'] = $sCheckRead_feb_;
       }
       if ('display: none;' == $sStyleHidden_feb_)
       {
           $this->nmgp_cmp_hidden['feb_'] = 'off';
       }
       if (isset($sCheckRead_mar_))
       {
           $this->nmgp_cmp_readonly['mar_'] = $sCheckRead_mar_;
       }
       if ('display: none;' == $sStyleHidden_mar_)
       {
           $this->nmgp_cmp_hidden['mar_'] = 'off';
       }
       if (isset($sCheckRead_abr_))
       {
           $this->nmgp_cmp_readonly['abr_'] = $sCheckRead_abr_;
       }
       if ('display: none;' == $sStyleHidden_abr_)
       {
           $this->nmgp_cmp_hidden['abr_'] = 'off';
       }
       if (isset($sCheckRead_may_))
       {
           $this->nmgp_cmp_readonly['may_'] = $sCheckRead_may_;
       }
       if ('display: none;' == $sStyleHidden_may_)
       {
           $this->nmgp_cmp_hidden['may_'] = 'off';
       }
       if (isset($sCheckRead_jun_))
       {
           $this->nmgp_cmp_readonly['jun_'] = $sCheckRead_jun_;
       }
       if ('display: none;' == $sStyleHidden_jun_)
       {
           $this->nmgp_cmp_hidden['jun_'] = 'off';
       }
       if (isset($sCheckRead_jul_))
       {
           $this->nmgp_cmp_readonly['jul_'] = $sCheckRead_jul_;
       }
       if ('display: none;' == $sStyleHidden_jul_)
       {
           $this->nmgp_cmp_hidden['jul_'] = 'off';
       }
       if (isset($sCheckRead_ago_))
       {
           $this->nmgp_cmp_readonly['ago_'] = $sCheckRead_ago_;
       }
       if ('display: none;' == $sStyleHidden_ago_)
       {
           $this->nmgp_cmp_hidden['ago_'] = 'off';
       }
       if (isset($sCheckRead_sep_))
       {
           $this->nmgp_cmp_readonly['sep_'] = $sCheckRead_sep_;
       }
       if ('display: none;' == $sStyleHidden_sep_)
       {
           $this->nmgp_cmp_hidden['sep_'] = 'off';
       }
       if (isset($sCheckRead_oct_))
       {
           $this->nmgp_cmp_readonly['oct_'] = $sCheckRead_oct_;
       }
       if ('display: none;' == $sStyleHidden_oct_)
       {
           $this->nmgp_cmp_hidden['oct_'] = 'off';
       }
       if (isset($sCheckRead_nov_))
       {
           $this->nmgp_cmp_readonly['nov_'] = $sCheckRead_nov_;
       }
       if ('display: none;' == $sStyleHidden_nov_)
       {
           $this->nmgp_cmp_hidden['nov_'] = 'off';
       }
       if (isset($sCheckRead_dic_))
       {
           $this->nmgp_cmp_readonly['dic_'] = $sCheckRead_dic_;
       }
       if ('display: none;' == $sStyleHidden_dic_)
       {
           $this->nmgp_cmp_hidden['dic_'] = 'off';
       }
       if (isset($sCheckRead_id_pre_))
       {
           $this->nmgp_cmp_readonly['id_pre_'] = $sCheckRead_id_pre_;
       }
       if ('display: none;' == $sStyleHidden_id_pre_)
       {
           $this->nmgp_cmp_hidden['id_pre_'] = 'off';
       }

   }
   if ($Line_Add) 
   { 
       $this->New_Line = ob_get_contents();
       ob_end_clean();
       $this->nmgp_opcao = $guarda_nmgp_opcao;
       $this->form_vert_form_presupuesto_inventario = $guarda_form_vert_form_presupuesto_inventario;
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['run_iframe'] != "R")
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['run_iframe'] != "R")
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
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['run_iframe'] != "F") { if ('parcial' == $this->form_paginacao) {?><script>summary_atualiza(<?php echo ($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['reg_start'] + 1). ", " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['reg_qtd'] . ", " . ($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['total'] + 1)?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['run_iframe'] != "F") { if ('total' == $this->form_paginacao) {?><script>summary_atualiza(1, <?php echo $this->sc_max_reg . ", " . $this->sc_max_reg?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['run_iframe'] != "F") { ?><script>navpage_atualiza('<?php echo $this->SC_nav_page ?>');</script><?php } ?>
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
if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['run_modal']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['run_modal'])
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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("form_presupuesto_inventario");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("form_presupuesto_inventario");
 parent.scAjaxDetailHeight("form_presupuesto_inventario", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("form_presupuesto_inventario", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("form_presupuesto_inventario", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['sc_modal'])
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
