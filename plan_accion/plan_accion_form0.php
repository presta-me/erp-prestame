<?php
class plan_accion_form extends plan_accion_apl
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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("PLAN DE ACCION"); } else { echo strip_tags("PLAN DE ACCION"); } ?></TITLE>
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
if ($this->Embutida_form && isset($_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['sc_modal'] && isset($_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['sc_redir_atualiz']) && $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['sc_redir_atualiz'] == 'ok')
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>plan_accion/plan_accion_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("plan_accion_sajax_js.php");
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

include_once('plan_accion_jquery.php');

?>

 var scQSInit = true;
 var scQSPos  = {};
 var Dyn_Ini  = true;
 $(function() {


  scJQGeneralAdd();

  $('#SC_fast_search_t').keyup(function(e) {
   scQuickSearchKeyUp('t', e);
  });

  addAutocomplete(this);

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

 function addAutocomplete(elem) {

  var iSeq_responsable_ = $(".sc-ui-autocomp-responsable_", elem).attr("id").substr(18);

  $(".sc-ui-autocomp-responsable_", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "responsable_" != sId ? sId.substr(12) : "";
   if ("" == $(this).val()) {
    $("#id_sc_field_" + sId).val("");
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
     url: "plan_accion.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_parms: "NM_ajax_opcao?#?autocomp_responsable_",
      script_case_init: document.F2.script_case_init.value
     },
     success: function (data) {
      response(data);
     }
    });
   },
   focus: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'responsable_' != sId ? sId.substr(12) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'responsable_' != sId ? sId.substr(12) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    nm_check_insert(sRow);
    event.preventDefault();
   }
  });
}
</script>
</HEAD>
<?php
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['recarga'];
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
 include_once("plan_accion_js0.php");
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
$_SESSION['scriptcase']['error_span_title']['plan_accion'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['plan_accion'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
<table id="main_table_form"  align="center" cellpadding=0 cellspacing=0  width="800">
 <tr>
  <td>
  <div class="scFormBorder">
   <table width='100%' cellspacing=0 cellpadding=0>
<?php
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['dashboard_info']['maximized']))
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
        	<td id="lin1_col1" class="scFormHeaderFont"><span><?php if ($this->nmgp_opcao == "novo") { echo "PLAN DE ACCION"; } else { echo "PLAN DE ACCION"; } ?></span></td>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['run_iframe'] != "R")
{
    $NM_btn = false;
      if ($this->nmgp_botoes['qsearch'] == "on" && $opcao_botoes != "novo")
      {
          $OPC_cmp = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['fast_search'][0] : "";
          $OPC_arg = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['fast_search'][1] : "";
          $OPC_dat = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['fast_search'][2] : "";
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
       <?php echo nmButtonOutput($this->arr_buttons, "bnovo", "do_ajax_plan_accion_add_new_line(); return false;", "do_ajax_plan_accion_add_new_line(); return false;", "sc_b_new_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-1", "", "");?>
 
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
    if (($opcao_botoes != "novo") && ($opcao_botoes != "novo")) {
        $sCondStyle = ($this->nmgp_botoes['cerrarplan'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "cerrarplan", "sc_btn_cerrarplan()", "sc_btn_cerrarplan()", "sc_cerrarplan_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && ($opcao_botoes != "novo")) {
        $sCondStyle = ($this->nmgp_botoes['cerrarplan'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "cerrarplan", "sc_btn_cerrarplan()", "sc_btn_cerrarplan()", "sc_cerrarplan_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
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
    if (($opcao_botoes == "novo") && (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && ($nm_apl_dependente != 1 || $this->nm_Start_new) && $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['run_iframe'] != "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = (($this->nm_flag_saida_novo == "S" || ($this->nm_Start_new && !$this->aba_iframe)) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "document.F5.action='" . $nm_url_saida. "'; document.F5.submit();", "document.F5.action='" . $nm_url_saida. "'; document.F5.submit();", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-6", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['run_iframe'] == "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = ($this->nm_flag_saida_novo == "S" && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "document.F5.action='" . $nm_url_saida. "'; document.F5.submit();", "document.F5.action='" . $nm_url_saida. "'; document.F5.submit();", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-7", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-8", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-9", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-10", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['empty_filter'] = true;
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
   if (!isset($this->nmgp_cmp_hidden['id_plan_']))
   {
       $this->nmgp_cmp_hidden['id_plan_'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['accidente_']))
   {
       $this->nmgp_cmp_hidden['accidente_'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['estadoplan_']))
   {
       $this->nmgp_cmp_hidden['estadoplan_'] = 'off';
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
   <?php if ((!isset($this->nmgp_cmp_hidden['id_plan_']) || $this->nmgp_cmp_hidden['id_plan_'] == 'on') && ((isset($this->Embutida_form) && $this->Embutida_form) || ($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir"))) { 
      if (!isset($this->nm_new_label['id_plan_'])) {
          $this->nm_new_label['id_plan_'] = "Id Plan"; } ?>

    <TD class="scFormLabelOddMult css_id_plan__label" id="hidden_field_label_id_plan_" style="<?php echo $sStyleHidden_id_plan_; ?>" > <?php echo $this->nm_new_label['id_plan_'] ?> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['accidente_']) && $this->nmgp_cmp_hidden['accidente_'] == 'off') { $sStyleHidden_accidente_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['accidente_']) || $this->nmgp_cmp_hidden['accidente_'] == 'on') {
      if (!isset($this->nm_new_label['accidente_'])) {
          $this->nm_new_label['accidente_'] = "Accidente"; } ?>

    <TD class="scFormLabelOddMult css_accidente__label" id="hidden_field_label_accidente_" style="<?php echo $sStyleHidden_accidente_; ?>" > <?php echo $this->nm_new_label['accidente_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['propuesta_']) && $this->nmgp_cmp_hidden['propuesta_'] == 'off') { $sStyleHidden_propuesta_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['propuesta_']) || $this->nmgp_cmp_hidden['propuesta_'] == 'on') {
      if (!isset($this->nm_new_label['propuesta_'])) {
          $this->nm_new_label['propuesta_'] = "Propuesta"; } ?>

    <TD class="scFormLabelOddMult css_propuesta__label" id="hidden_field_label_propuesta_" style="<?php echo $sStyleHidden_propuesta_; ?>" > <?php echo $this->nm_new_label['propuesta_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['responsable_']) && $this->nmgp_cmp_hidden['responsable_'] == 'off') { $sStyleHidden_responsable_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['responsable_']) || $this->nmgp_cmp_hidden['responsable_'] == 'on') {
      if (!isset($this->nm_new_label['responsable_'])) {
          $this->nm_new_label['responsable_'] = "Responsable"; } ?>

    <TD class="scFormLabelOddMult css_responsable__label" id="hidden_field_label_responsable_" style="<?php echo $sStyleHidden_responsable_; ?>" > <?php echo $this->nm_new_label['responsable_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['fecha_ini_']) && $this->nmgp_cmp_hidden['fecha_ini_'] == 'off') { $sStyleHidden_fecha_ini_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['fecha_ini_']) || $this->nmgp_cmp_hidden['fecha_ini_'] == 'on') {
      if (!isset($this->nm_new_label['fecha_ini_'])) {
          $this->nm_new_label['fecha_ini_'] = "Fecha Inicio"; } ?>

    <TD class="scFormLabelOddMult css_fecha_ini__label" id="hidden_field_label_fecha_ini_" style="<?php echo $sStyleHidden_fecha_ini_; ?>" > <?php echo $this->nm_new_label['fecha_ini_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['fecha_limi_']) && $this->nmgp_cmp_hidden['fecha_limi_'] == 'off') { $sStyleHidden_fecha_limi_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['fecha_limi_']) || $this->nmgp_cmp_hidden['fecha_limi_'] == 'on') {
      if (!isset($this->nm_new_label['fecha_limi_'])) {
          $this->nm_new_label['fecha_limi_'] = "Fecha Limite"; } ?>

    <TD class="scFormLabelOddMult css_fecha_limi__label" id="hidden_field_label_fecha_limi_" style="<?php echo $sStyleHidden_fecha_limi_; ?>" > <?php echo $this->nm_new_label['fecha_limi_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['fecha_cierre_']) && $this->nmgp_cmp_hidden['fecha_cierre_'] == 'off') { $sStyleHidden_fecha_cierre_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['fecha_cierre_']) || $this->nmgp_cmp_hidden['fecha_cierre_'] == 'on') {
      if (!isset($this->nm_new_label['fecha_cierre_'])) {
          $this->nm_new_label['fecha_cierre_'] = "Fecha Cierre"; } ?>

    <TD class="scFormLabelOddMult css_fecha_cierre__label" id="hidden_field_label_fecha_cierre_" style="<?php echo $sStyleHidden_fecha_cierre_; ?>" > <?php echo $this->nm_new_label['fecha_cierre_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['eficacia_']) && $this->nmgp_cmp_hidden['eficacia_'] == 'off') { $sStyleHidden_eficacia_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['eficacia_']) || $this->nmgp_cmp_hidden['eficacia_'] == 'on') {
      if (!isset($this->nm_new_label['eficacia_'])) {
          $this->nm_new_label['eficacia_'] = "Eficacia"; } ?>

    <TD class="scFormLabelOddMult css_eficacia__label" id="hidden_field_label_eficacia_" style="<?php echo $sStyleHidden_eficacia_; ?>" > <?php echo $this->nm_new_label['eficacia_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['estadoplan_']) && $this->nmgp_cmp_hidden['estadoplan_'] == 'off') { $sStyleHidden_estadoplan_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['estadoplan_']) || $this->nmgp_cmp_hidden['estadoplan_'] == 'on') {
      if (!isset($this->nm_new_label['estadoplan_'])) {
          $this->nm_new_label['estadoplan_'] = "Estadoplan"; } ?>

    <TD class="scFormLabelOddMult css_estadoplan__label" id="hidden_field_label_estadoplan_" style="<?php echo $sStyleHidden_estadoplan_; ?>" > <?php echo $this->nm_new_label['estadoplan_'] ?> </TD>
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
   if ($Line_Add) 
   { 
       ob_start();
       $iStart = sizeof($this->form_vert_plan_accion);
       $guarda_nmgp_opcao = $this->nmgp_opcao;
       $guarda_form_vert_plan_accion = $this->form_vert_plan_accion;
       $this->nmgp_opcao = 'novo';
   } 
   if ($this->Embutida_form && empty($this->form_vert_plan_accion))
   {
       $sc_seq_vert = 0;
   }
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['id_plan_']))
           {
               $this->nmgp_cmp_readonly['id_plan_'] = 'on';
           }
   foreach ($this->form_vert_plan_accion as $sc_seq_vert => $sc_lixo)
   {
       $this->loadRecordState($sc_seq_vert);
       if (isset($this->Embutida_ronly) && $this->Embutida_ronly && !$Line_Add)
       {
           $this->nmgp_cmp_readonly['id_plan_'] = true;
           $this->nmgp_cmp_readonly['accidente_'] = true;
           $this->nmgp_cmp_readonly['propuesta_'] = true;
           $this->nmgp_cmp_readonly['responsable_'] = true;
           $this->nmgp_cmp_readonly['fecha_ini_'] = true;
           $this->nmgp_cmp_readonly['fecha_limi_'] = true;
           $this->nmgp_cmp_readonly['fecha_cierre_'] = true;
           $this->nmgp_cmp_readonly['eficacia_'] = true;
           $this->nmgp_cmp_readonly['estadoplan_'] = true;
       }
       elseif ($Line_Add)
       {
           if (!isset($this->nmgp_cmp_readonly['id_plan_']) || $this->nmgp_cmp_readonly['id_plan_'] != "on") {$this->nmgp_cmp_readonly['id_plan_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['accidente_']) || $this->nmgp_cmp_readonly['accidente_'] != "on") {$this->nmgp_cmp_readonly['accidente_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['propuesta_']) || $this->nmgp_cmp_readonly['propuesta_'] != "on") {$this->nmgp_cmp_readonly['propuesta_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['responsable_']) || $this->nmgp_cmp_readonly['responsable_'] != "on") {$this->nmgp_cmp_readonly['responsable_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['fecha_ini_']) || $this->nmgp_cmp_readonly['fecha_ini_'] != "on") {$this->nmgp_cmp_readonly['fecha_ini_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['fecha_limi_']) || $this->nmgp_cmp_readonly['fecha_limi_'] != "on") {$this->nmgp_cmp_readonly['fecha_limi_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['fecha_cierre_']) || $this->nmgp_cmp_readonly['fecha_cierre_'] != "on") {$this->nmgp_cmp_readonly['fecha_cierre_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['eficacia_']) || $this->nmgp_cmp_readonly['eficacia_'] != "on") {$this->nmgp_cmp_readonly['eficacia_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['estadoplan_']) || $this->nmgp_cmp_readonly['estadoplan_'] != "on") {$this->nmgp_cmp_readonly['estadoplan_'] = false;}
       }
              foreach ($this->form_vert_form_preenchimento[$sc_seq_vert] as $sCmpNome => $mCmpVal)
              {
                  eval("\$this->" . $sCmpNome . " = \$mCmpVal;");
              }
        $this->id_plan_ = $this->form_vert_plan_accion[$sc_seq_vert]['id_plan_']; 
       $id_plan_ = $this->id_plan_; 
       if (!isset($this->nmgp_cmp_hidden['id_plan_']))
       {
           $this->nmgp_cmp_hidden['id_plan_'] = 'off';
       }
       $sStyleHidden_id_plan_ = '';
       if (isset($sCheckRead_id_plan_))
       {
           unset($sCheckRead_id_plan_);
       }
       if (isset($this->nmgp_cmp_readonly['id_plan_']))
       {
           $sCheckRead_id_plan_ = $this->nmgp_cmp_readonly['id_plan_'];
       }
       if (isset($this->nmgp_cmp_hidden['id_plan_']) && $this->nmgp_cmp_hidden['id_plan_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['id_plan_']);
           $sStyleHidden_id_plan_ = 'display: none;';
       }
       $bTestReadOnly_id_plan_ = true;
       $sStyleReadLab_id_plan_ = 'display: none;';
       $sStyleReadInp_id_plan_ = '';
       if (/*($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir") || */(isset($this->nmgp_cmp_readonly["id_plan_"]) &&  $this->nmgp_cmp_readonly["id_plan_"] == "on"))
       {
           $bTestReadOnly_id_plan_ = false;
           unset($this->nmgp_cmp_readonly['id_plan_']);
           $sStyleReadLab_id_plan_ = '';
           $sStyleReadInp_id_plan_ = 'display: none;';
       }
       $this->accidente_ = $this->form_vert_plan_accion[$sc_seq_vert]['accidente_']; 
       $accidente_ = $this->accidente_; 
       if (!isset($this->nmgp_cmp_hidden['accidente_']))
       {
           $this->nmgp_cmp_hidden['accidente_'] = 'off';
       }
       $sStyleHidden_accidente_ = '';
       if (isset($sCheckRead_accidente_))
       {
           unset($sCheckRead_accidente_);
       }
       if (isset($this->nmgp_cmp_readonly['accidente_']))
       {
           $sCheckRead_accidente_ = $this->nmgp_cmp_readonly['accidente_'];
       }
       if (isset($this->nmgp_cmp_hidden['accidente_']) && $this->nmgp_cmp_hidden['accidente_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['accidente_']);
           $sStyleHidden_accidente_ = 'display: none;';
       }
       $bTestReadOnly_accidente_ = true;
       $sStyleReadLab_accidente_ = 'display: none;';
       $sStyleReadInp_accidente_ = '';
       if (isset($this->nmgp_cmp_readonly['accidente_']) && $this->nmgp_cmp_readonly['accidente_'] == 'on')
       {
           $bTestReadOnly_accidente_ = false;
           unset($this->nmgp_cmp_readonly['accidente_']);
           $sStyleReadLab_accidente_ = '';
           $sStyleReadInp_accidente_ = 'display: none;';
       }
       $this->propuesta_ = $this->form_vert_plan_accion[$sc_seq_vert]['propuesta_']; 
       $propuesta_ = $this->propuesta_; 
       $propuesta__tmp = str_replace(array('\r\n', '\n\r', '\n', '\r'), array("\r\n", "\n\r", "\n", "\r"), $propuesta_);
       $propuesta__val = nl2br($propuesta__tmp);
       $sStyleHidden_propuesta_ = '';
       if (isset($sCheckRead_propuesta_))
       {
           unset($sCheckRead_propuesta_);
       }
       if (isset($this->nmgp_cmp_readonly['propuesta_']))
       {
           $sCheckRead_propuesta_ = $this->nmgp_cmp_readonly['propuesta_'];
       }
       if (isset($this->nmgp_cmp_hidden['propuesta_']) && $this->nmgp_cmp_hidden['propuesta_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['propuesta_']);
           $sStyleHidden_propuesta_ = 'display: none;';
       }
       $bTestReadOnly_propuesta_ = true;
       $sStyleReadLab_propuesta_ = 'display: none;';
       $sStyleReadInp_propuesta_ = '';
       if (isset($this->nmgp_cmp_readonly['propuesta_']) && $this->nmgp_cmp_readonly['propuesta_'] == 'on')
       {
           $bTestReadOnly_propuesta_ = false;
           unset($this->nmgp_cmp_readonly['propuesta_']);
           $sStyleReadLab_propuesta_ = '';
           $sStyleReadInp_propuesta_ = 'display: none;';
       }
       $this->responsable_ = $this->form_vert_plan_accion[$sc_seq_vert]['responsable_']; 
       $responsable_ = $this->responsable_; 
       $sStyleHidden_responsable_ = '';
       if (isset($sCheckRead_responsable_))
       {
           unset($sCheckRead_responsable_);
       }
       if (isset($this->nmgp_cmp_readonly['responsable_']))
       {
           $sCheckRead_responsable_ = $this->nmgp_cmp_readonly['responsable_'];
       }
       if (isset($this->nmgp_cmp_hidden['responsable_']) && $this->nmgp_cmp_hidden['responsable_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['responsable_']);
           $sStyleHidden_responsable_ = 'display: none;';
       }
       $bTestReadOnly_responsable_ = true;
       $sStyleReadLab_responsable_ = 'display: none;';
       $sStyleReadInp_responsable_ = '';
       if (isset($this->nmgp_cmp_readonly['responsable_']) && $this->nmgp_cmp_readonly['responsable_'] == 'on')
       {
           $bTestReadOnly_responsable_ = false;
           unset($this->nmgp_cmp_readonly['responsable_']);
           $sStyleReadLab_responsable_ = '';
           $sStyleReadInp_responsable_ = 'display: none;';
       }
       $this->fecha_ini_ = $this->form_vert_plan_accion[$sc_seq_vert]['fecha_ini_']; 
       $fecha_ini_ = $this->fecha_ini_; 
       $sStyleHidden_fecha_ini_ = '';
       if (isset($sCheckRead_fecha_ini_))
       {
           unset($sCheckRead_fecha_ini_);
       }
       if (isset($this->nmgp_cmp_readonly['fecha_ini_']))
       {
           $sCheckRead_fecha_ini_ = $this->nmgp_cmp_readonly['fecha_ini_'];
       }
       if (isset($this->nmgp_cmp_hidden['fecha_ini_']) && $this->nmgp_cmp_hidden['fecha_ini_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['fecha_ini_']);
           $sStyleHidden_fecha_ini_ = 'display: none;';
       }
       $bTestReadOnly_fecha_ini_ = true;
       $sStyleReadLab_fecha_ini_ = 'display: none;';
       $sStyleReadInp_fecha_ini_ = '';
       if (isset($this->nmgp_cmp_readonly['fecha_ini_']) && $this->nmgp_cmp_readonly['fecha_ini_'] == 'on')
       {
           $bTestReadOnly_fecha_ini_ = false;
           unset($this->nmgp_cmp_readonly['fecha_ini_']);
           $sStyleReadLab_fecha_ini_ = '';
           $sStyleReadInp_fecha_ini_ = 'display: none;';
       }
       $this->fecha_limi_ = $this->form_vert_plan_accion[$sc_seq_vert]['fecha_limi_']; 
       $fecha_limi_ = $this->fecha_limi_; 
       $sStyleHidden_fecha_limi_ = '';
       if (isset($sCheckRead_fecha_limi_))
       {
           unset($sCheckRead_fecha_limi_);
       }
       if (isset($this->nmgp_cmp_readonly['fecha_limi_']))
       {
           $sCheckRead_fecha_limi_ = $this->nmgp_cmp_readonly['fecha_limi_'];
       }
       if (isset($this->nmgp_cmp_hidden['fecha_limi_']) && $this->nmgp_cmp_hidden['fecha_limi_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['fecha_limi_']);
           $sStyleHidden_fecha_limi_ = 'display: none;';
       }
       $bTestReadOnly_fecha_limi_ = true;
       $sStyleReadLab_fecha_limi_ = 'display: none;';
       $sStyleReadInp_fecha_limi_ = '';
       if (isset($this->nmgp_cmp_readonly['fecha_limi_']) && $this->nmgp_cmp_readonly['fecha_limi_'] == 'on')
       {
           $bTestReadOnly_fecha_limi_ = false;
           unset($this->nmgp_cmp_readonly['fecha_limi_']);
           $sStyleReadLab_fecha_limi_ = '';
           $sStyleReadInp_fecha_limi_ = 'display: none;';
       }
       $this->fecha_cierre_ = $this->form_vert_plan_accion[$sc_seq_vert]['fecha_cierre_']; 
       $fecha_cierre_ = $this->fecha_cierre_; 
       $sStyleHidden_fecha_cierre_ = '';
       if (isset($sCheckRead_fecha_cierre_))
       {
           unset($sCheckRead_fecha_cierre_);
       }
       if (isset($this->nmgp_cmp_readonly['fecha_cierre_']))
       {
           $sCheckRead_fecha_cierre_ = $this->nmgp_cmp_readonly['fecha_cierre_'];
       }
       if (isset($this->nmgp_cmp_hidden['fecha_cierre_']) && $this->nmgp_cmp_hidden['fecha_cierre_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['fecha_cierre_']);
           $sStyleHidden_fecha_cierre_ = 'display: none;';
       }
       $bTestReadOnly_fecha_cierre_ = true;
       $sStyleReadLab_fecha_cierre_ = 'display: none;';
       $sStyleReadInp_fecha_cierre_ = '';
       if (isset($this->nmgp_cmp_readonly['fecha_cierre_']) && $this->nmgp_cmp_readonly['fecha_cierre_'] == 'on')
       {
           $bTestReadOnly_fecha_cierre_ = false;
           unset($this->nmgp_cmp_readonly['fecha_cierre_']);
           $sStyleReadLab_fecha_cierre_ = '';
           $sStyleReadInp_fecha_cierre_ = 'display: none;';
       }
       $this->eficacia_ = $this->form_vert_plan_accion[$sc_seq_vert]['eficacia_']; 
       $eficacia_ = $this->eficacia_; 
       $sStyleHidden_eficacia_ = '';
       if (isset($sCheckRead_eficacia_))
       {
           unset($sCheckRead_eficacia_);
       }
       if (isset($this->nmgp_cmp_readonly['eficacia_']))
       {
           $sCheckRead_eficacia_ = $this->nmgp_cmp_readonly['eficacia_'];
       }
       if (isset($this->nmgp_cmp_hidden['eficacia_']) && $this->nmgp_cmp_hidden['eficacia_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['eficacia_']);
           $sStyleHidden_eficacia_ = 'display: none;';
       }
       $bTestReadOnly_eficacia_ = true;
       $sStyleReadLab_eficacia_ = 'display: none;';
       $sStyleReadInp_eficacia_ = '';
       if (isset($this->nmgp_cmp_readonly['eficacia_']) && $this->nmgp_cmp_readonly['eficacia_'] == 'on')
       {
           $bTestReadOnly_eficacia_ = false;
           unset($this->nmgp_cmp_readonly['eficacia_']);
           $sStyleReadLab_eficacia_ = '';
           $sStyleReadInp_eficacia_ = 'display: none;';
       }
       $this->estadoplan_ = $this->form_vert_plan_accion[$sc_seq_vert]['estadoplan_']; 
       $estadoplan_ = $this->estadoplan_; 
       if (!isset($this->nmgp_cmp_hidden['estadoplan_']))
       {
           $this->nmgp_cmp_hidden['estadoplan_'] = 'off';
       }
       $sStyleHidden_estadoplan_ = '';
       if (isset($sCheckRead_estadoplan_))
       {
           unset($sCheckRead_estadoplan_);
       }
       if (isset($this->nmgp_cmp_readonly['estadoplan_']))
       {
           $sCheckRead_estadoplan_ = $this->nmgp_cmp_readonly['estadoplan_'];
       }
       if (isset($this->nmgp_cmp_hidden['estadoplan_']) && $this->nmgp_cmp_hidden['estadoplan_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['estadoplan_']);
           $sStyleHidden_estadoplan_ = 'display: none;';
       }
       $bTestReadOnly_estadoplan_ = true;
       $sStyleReadLab_estadoplan_ = 'display: none;';
       $sStyleReadInp_estadoplan_ = '';
       if (isset($this->nmgp_cmp_readonly['estadoplan_']) && $this->nmgp_cmp_readonly['estadoplan_'] == 'on')
       {
           $bTestReadOnly_estadoplan_ = false;
           unset($this->nmgp_cmp_readonly['estadoplan_']);
           $sStyleReadLab_estadoplan_ = '';
           $sStyleReadInp_estadoplan_ = 'display: none;';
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
<?php echo nmButtonOutput($this->arr_buttons, "bmd_novo", "do_ajax_plan_accion_add_new_line(" . $sc_seq_vert . ")", "do_ajax_plan_accion_add_new_line(" . $sc_seq_vert . ")", "sc_new_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php }?>
<?php
  $Style_add_line = (!$Line_Add) ? "display: none" : "";
?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_cancelar", "do_ajax_plan_accion_cancel_insert(" . $sc_seq_vert . ")", "do_ajax_plan_accion_cancel_insert(" . $sc_seq_vert . ")", "sc_canceli_line_" . $sc_seq_vert . "", "", "", "" . $Style_add_line . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_cancelar", "do_ajax_plan_accion_cancel_update(" . $sc_seq_vert . ")", "do_ajax_plan_accion_cancel_update(" . $sc_seq_vert . ")", "sc_cancelu_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 </TD>
   <?php }?>
   <?php if (isset($this->nmgp_cmp_hidden['id_plan_']) && $this->nmgp_cmp_hidden['id_plan_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="id_plan_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($id_plan_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php if ((isset($this->Embutida_form) && $this->Embutida_form) || ($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir")) { ?>

    <TD class="scFormDataOddMult css_id_plan__line" id="hidden_field_data_id_plan_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_id_plan_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_id_plan__line" style="vertical-align: top;padding: 0px"><span id="id_read_on_id_plan_<?php echo $sc_seq_vert ?>" class="css_id_plan__line" style="<?php echo $sStyleReadLab_id_plan_; ?>"><?php echo $this->form_encode_input($this->id_plan_); ?></span><span id="id_read_off_id_plan_<?php echo $sc_seq_vert ?>" style="<?php echo $sStyleReadInp_id_plan_; ?>"><input type="hidden" id="id_sc_field_id_plan_<?php echo $sc_seq_vert ?>" name="id_plan_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($id_plan_) . "\">"?>
<span id="id_ajax_label_id_plan_<?php echo $sc_seq_vert; ?>"><?php echo nl2br($id_plan_); ?></span>
</span></span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_id_plan_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_id_plan_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>
<?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['accidente_']) && $this->nmgp_cmp_hidden['accidente_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="accidente_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($accidente_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_accidente__line" id="hidden_field_data_accidente_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_accidente_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_accidente__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_accidente_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["accidente_"]) &&  $this->nmgp_cmp_readonly["accidente_"] == "on") { 

 ?>
<input type="hidden" name="accidente_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($accidente_) . "\">" . $accidente_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_accidente_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-accidente_<?php echo $sc_seq_vert ?> css_accidente__line" style="<?php echo $sStyleReadLab_accidente_; ?>"><?php echo $this->form_encode_input($this->accidente_); ?></span><span id="id_read_off_accidente_<?php echo $sc_seq_vert ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_accidente_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_accidente__obj" style="" id="id_sc_field_accidente_<?php echo $sc_seq_vert ?>" type=text name="accidente_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($accidente_) ?>"
 size=11 alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['accidente_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['accidente_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_accidente_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_accidente_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['propuesta_']) && $this->nmgp_cmp_hidden['propuesta_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="propuesta_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($propuesta_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_propuesta__line" id="hidden_field_data_propuesta_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_propuesta_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_propuesta__line" style="vertical-align: top;padding: 0px">
<?php
$propuesta__val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($propuesta_));

?>

<?php if ($bTestReadOnly_propuesta_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["propuesta_"]) &&  $this->nmgp_cmp_readonly["propuesta_"] == "on") { 

 ?>
<input type="hidden" name="propuesta_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($propuesta_) . "\">" . $propuesta__val . ""; ?>
<?php } else { ?>
<span id="id_read_on_propuesta_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-propuesta_<?php echo $sc_seq_vert ?> css_propuesta__line" style="<?php echo $sStyleReadLab_propuesta_; ?>"><?php echo $this->form_encode_input($propuesta__val); ?></span><span id="id_read_off_propuesta_<?php echo $sc_seq_vert ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_propuesta_; ?>">
 <textarea  class="sc-js-input scFormObjectOddMult css_propuesta__obj" style="white-space: pre-wrap;" name="propuesta_<?php echo $sc_seq_vert ?>" id="id_sc_field_propuesta_<?php echo $sc_seq_vert ?>" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 400, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $propuesta_; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_propuesta_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_propuesta_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['responsable_']) && $this->nmgp_cmp_hidden['responsable_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="responsable_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($responsable_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_responsable__line" id="hidden_field_data_responsable_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_responsable_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_responsable__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_responsable_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["responsable_"]) &&  $this->nmgp_cmp_readonly["responsable_"] == "on") { 

 ?>
<input type="hidden" name="responsable_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($responsable_) . "\">" . $responsable_ . ""; ?>
<?php } else { ?>

<?php
$aRecData['responsable_'] = $this->responsable_;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['Lookup_responsable_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['Lookup_responsable_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['Lookup_responsable_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['Lookup_responsable_'] = array(); 
    }

   $old_value_id_plan_ = $this->id_plan_;
   $old_value_accidente_ = $this->accidente_;
   $old_value_responsable_ = $this->responsable_;
   $old_value_fecha_ini_ = $this->fecha_ini_;
   $old_value_fecha_limi_ = $this->fecha_limi_;
   $old_value_fecha_cierre_ = $this->fecha_cierre_;
   $old_value_estadoplan_ = $this->estadoplan_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->responsable_ = $aRecData['responsable_'];
   $this->nm_clear_val("responsable_");
   $aRecData['responsable_'] = $this->responsable_;

   $unformatted_value_id_plan_ = $this->id_plan_;
   $unformatted_value_accidente_ = $this->accidente_;
   $unformatted_value_responsable_ = $this->responsable_;
   $unformatted_value_fecha_ini_ = $this->fecha_ini_;
   $unformatted_value_fecha_limi_ = $this->fecha_limi_;
   $unformatted_value_fecha_cierre_ = $this->fecha_cierre_;
   $unformatted_value_estadoplan_ = $this->estadoplan_;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_t, primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido FROM empleados WHERE id_t = " . $aRecData['responsable_'] . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_t, concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ', segundo_apellido) FROM empleados WHERE id_t = " . $aRecData['responsable_'] . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_t, primer_nombre&' '&segundo_nombre&' '&primer_apellido&' '&segundo_apellido FROM empleados WHERE id_t = " . $aRecData['responsable_'] . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . $aRecData['responsable_'] . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_t, primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido FROM empleados WHERE id_t = " . $aRecData['responsable_'] . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . $aRecData['responsable_'] . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   else
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . $aRecData['responsable_'] . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }

   $this->id_plan_ = $old_value_id_plan_;
   $this->accidente_ = $old_value_accidente_;
   $this->responsable_ = $old_value_responsable_;
   $this->fecha_ini_ = $old_value_fecha_ini_;
   $this->fecha_limi_ = $old_value_fecha_limi_;
   $this->fecha_cierre_ = $old_value_fecha_cierre_;
   $this->estadoplan_ = $old_value_estadoplan_;

   if ('' != $aRecData['responsable_'] && '' != $aRecData['responsable_'] && '' != $aRecData['responsable_'] && '' != $aRecData['responsable_'] && '' != $aRecData['responsable_'] && '' != $aRecData['responsable_'] && '' != $aRecData['responsable_'])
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['Lookup_responsable_'][] = $rs->fields[0];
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
$responsable__look = (isset($aLookup[0][$unformatted_value_responsable_])) ? $aLookup[0][$unformatted_value_responsable_] : $this->responsable_;
?>
<span id="id_read_on_responsable_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-responsable_<?php echo $sc_seq_vert ?> css_responsable__line" style="<?php echo $sStyleReadLab_responsable_; ?>"><?php echo str_replace("<", "&lt;", $responsable__look); ?></span><span id="id_read_off_responsable_<?php echo $sc_seq_vert ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_responsable_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_responsable__obj" style="display: none;" id="id_sc_field_responsable_<?php echo $sc_seq_vert ?>" type=text name="responsable_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($responsable_) ?>"
 size=11 style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['responsable_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['responsable_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['responsable_'] = $this->responsable_;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['Lookup_responsable_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['Lookup_responsable_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['Lookup_responsable_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['Lookup_responsable_'] = array(); 
    }

   $old_value_id_plan_ = $this->id_plan_;
   $old_value_accidente_ = $this->accidente_;
   $old_value_responsable_ = $this->responsable_;
   $old_value_fecha_ini_ = $this->fecha_ini_;
   $old_value_fecha_limi_ = $this->fecha_limi_;
   $old_value_fecha_cierre_ = $this->fecha_cierre_;
   $old_value_estadoplan_ = $this->estadoplan_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->responsable_ = $aRecData['responsable_'];
   $this->nm_clear_val("responsable_");
   $aRecData['responsable_'] = $this->responsable_;

   $unformatted_value_id_plan_ = $this->id_plan_;
   $unformatted_value_accidente_ = $this->accidente_;
   $unformatted_value_responsable_ = $this->responsable_;
   $unformatted_value_fecha_ini_ = $this->fecha_ini_;
   $unformatted_value_fecha_limi_ = $this->fecha_limi_;
   $unformatted_value_fecha_cierre_ = $this->fecha_cierre_;
   $unformatted_value_estadoplan_ = $this->estadoplan_;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_t, primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido FROM empleados WHERE id_t = " . $aRecData['responsable_'] . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_t, concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ', segundo_apellido) FROM empleados WHERE id_t = " . $aRecData['responsable_'] . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_t, primer_nombre&' '&segundo_nombre&' '&primer_apellido&' '&segundo_apellido FROM empleados WHERE id_t = " . $aRecData['responsable_'] . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . $aRecData['responsable_'] . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_t, primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido FROM empleados WHERE id_t = " . $aRecData['responsable_'] . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . $aRecData['responsable_'] . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   else
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . $aRecData['responsable_'] . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }

   $this->id_plan_ = $old_value_id_plan_;
   $this->accidente_ = $old_value_accidente_;
   $this->responsable_ = $old_value_responsable_;
   $this->fecha_ini_ = $old_value_fecha_ini_;
   $this->fecha_limi_ = $old_value_fecha_limi_;
   $this->fecha_cierre_ = $old_value_fecha_cierre_;
   $this->estadoplan_ = $old_value_estadoplan_;

   if ('' != $aRecData['responsable_'] && '' != $aRecData['responsable_'] && '' != $aRecData['responsable_'] && '' != $aRecData['responsable_'] && '' != $aRecData['responsable_'] && '' != $aRecData['responsable_'] && '' != $aRecData['responsable_'])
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['Lookup_responsable_'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_responsable_])) ? $aLookup[0][$unformatted_value_responsable_] : '';
?>
<input type="text" id="id_ac_responsable_<?php echo $sc_seq_vert; ?>" name="responsable_<?php echo $sc_seq_vert; ?>_autocomp" class="scFormObjectOddMult sc-ui-autocomp-responsable_ css_responsable__obj" size="30" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['responsable_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['responsable_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_responsable_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_responsable_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['fecha_ini_']) && $this->nmgp_cmp_hidden['fecha_ini_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fecha_ini_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($fecha_ini_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_fecha_ini__line" id="hidden_field_data_fecha_ini_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_fecha_ini_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_fecha_ini__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_fecha_ini_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fecha_ini_"]) &&  $this->nmgp_cmp_readonly["fecha_ini_"] == "on") { 

 ?>
<input type="hidden" name="fecha_ini_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($fecha_ini_) . "\">" . $fecha_ini_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_fecha_ini_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-fecha_ini_<?php echo $sc_seq_vert ?> css_fecha_ini__line" style="<?php echo $sStyleReadLab_fecha_ini_; ?>"><?php echo $this->form_encode_input($fecha_ini_); ?></span><span id="id_read_off_fecha_ini_<?php echo $sc_seq_vert ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fecha_ini_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_fecha_ini__obj" style="" id="id_sc_field_fecha_ini_<?php echo $sc_seq_vert ?>" type=text name="fecha_ini_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($fecha_ini_) ?>"
 size=10 alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fecha_ini_']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fecha_ini_']['date_format']; ?>', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ><?php
$tmp_form_data = $this->field_config['fecha_ini_']['date_format'];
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fecha_ini_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_ini_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['fecha_limi_']) && $this->nmgp_cmp_hidden['fecha_limi_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fecha_limi_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($fecha_limi_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_fecha_limi__line" id="hidden_field_data_fecha_limi_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_fecha_limi_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_fecha_limi__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_fecha_limi_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fecha_limi_"]) &&  $this->nmgp_cmp_readonly["fecha_limi_"] == "on") { 

 ?>
<input type="hidden" name="fecha_limi_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($fecha_limi_) . "\">" . $fecha_limi_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_fecha_limi_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-fecha_limi_<?php echo $sc_seq_vert ?> css_fecha_limi__line" style="<?php echo $sStyleReadLab_fecha_limi_; ?>"><?php echo $this->form_encode_input($fecha_limi_); ?></span><span id="id_read_off_fecha_limi_<?php echo $sc_seq_vert ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fecha_limi_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_fecha_limi__obj" style="" id="id_sc_field_fecha_limi_<?php echo $sc_seq_vert ?>" type=text name="fecha_limi_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($fecha_limi_) ?>"
 size=10 alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fecha_limi_']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fecha_limi_']['date_format']; ?>', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ><?php
$tmp_form_data = $this->field_config['fecha_limi_']['date_format'];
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fecha_limi_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_limi_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['fecha_cierre_']) && $this->nmgp_cmp_hidden['fecha_cierre_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fecha_cierre_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($fecha_cierre_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_fecha_cierre__line" id="hidden_field_data_fecha_cierre_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_fecha_cierre_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_fecha_cierre__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_fecha_cierre_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fecha_cierre_"]) &&  $this->nmgp_cmp_readonly["fecha_cierre_"] == "on") { 

 ?>
<input type="hidden" name="fecha_cierre_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($fecha_cierre_) . "\">" . $fecha_cierre_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_fecha_cierre_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-fecha_cierre_<?php echo $sc_seq_vert ?> css_fecha_cierre__line" style="<?php echo $sStyleReadLab_fecha_cierre_; ?>"><?php echo $this->form_encode_input($fecha_cierre_); ?></span><span id="id_read_off_fecha_cierre_<?php echo $sc_seq_vert ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fecha_cierre_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_fecha_cierre__obj" style="" id="id_sc_field_fecha_cierre_<?php echo $sc_seq_vert ?>" type=text name="fecha_cierre_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($fecha_cierre_) ?>"
 size=10 alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fecha_cierre_']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fecha_cierre_']['date_format']; ?>', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ><?php
$tmp_form_data = $this->field_config['fecha_cierre_']['date_format'];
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fecha_cierre_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_cierre_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['eficacia_']) && $this->nmgp_cmp_hidden['eficacia_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="eficacia_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($this->eficacia_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_eficacia__line" id="hidden_field_data_eficacia_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_eficacia_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_eficacia__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_eficacia_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["eficacia_"]) &&  $this->nmgp_cmp_readonly["eficacia_"] == "on") { 

$eficacia__look = "";
 if ($this->eficacia_ == "0") { $eficacia__look .= "No realizada" ;} 
 if ($this->eficacia_ == "1") { $eficacia__look .= "No Eficaz" ;} 
 if ($this->eficacia_ == "2") { $eficacia__look .= "Eficaz" ;} 
 if (empty($eficacia__look)) { $eficacia__look = $this->eficacia_; }
?>
<input type="hidden" name="eficacia_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($eficacia_) . "\">" . $eficacia__look . ""; ?>
<?php } else { ?>
<?php

$eficacia__look = "";
 if ($this->eficacia_ == "0") { $eficacia__look .= "No realizada" ;} 
 if ($this->eficacia_ == "1") { $eficacia__look .= "No Eficaz" ;} 
 if ($this->eficacia_ == "2") { $eficacia__look .= "Eficaz" ;} 
 if (empty($eficacia__look)) { $eficacia__look = $this->eficacia_; }
?>
<span id="id_read_on_eficacia_<?php echo $sc_seq_vert ; ?>" class="css_eficacia__line"  style="<?php echo $sStyleReadLab_eficacia_; ?>"><?php echo $this->form_encode_input($eficacia__look); ?></span><span id="id_read_off_eficacia_<?php echo $sc_seq_vert ; ?>" style="<?php echo $sStyleReadInp_eficacia_; ?>">
 <span id="idAjaxSelect_eficacia_<?php echo $sc_seq_vert ?>"><select class="sc-js-input scFormObjectOddMult css_eficacia__obj" style="" id="id_sc_field_eficacia_<?php echo $sc_seq_vert ?>" name="eficacia_<?php echo $sc_seq_vert ?>" size="1" alt="{type: 'select', enterTab: false}">
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['Lookup_eficacia_'][] = ''; ?>
 <option value=""></option>
 <option  value="0" <?php  if ($this->eficacia_ == "0") { echo " selected" ;} ?>>No realizada</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['Lookup_eficacia_'][] = '0'; ?>
 <option  value="1" <?php  if ($this->eficacia_ == "1") { echo " selected" ;} ?>>No Eficaz</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['Lookup_eficacia_'][] = '1'; ?>
 <option  value="2" <?php  if ($this->eficacia_ == "2") { echo " selected" ;} ?>>Eficaz</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['Lookup_eficacia_'][] = '2'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_eficacia_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_eficacia_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['estadoplan_']) && $this->nmgp_cmp_hidden['estadoplan_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="estadoplan_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($estadoplan_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_estadoplan__line" id="hidden_field_data_estadoplan_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_estadoplan_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_estadoplan__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_estadoplan_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["estadoplan_"]) &&  $this->nmgp_cmp_readonly["estadoplan_"] == "on") { 

 ?>
<input type="hidden" name="estadoplan_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($estadoplan_) . "\">" . $estadoplan_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_estadoplan_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-estadoplan_<?php echo $sc_seq_vert ?> css_estadoplan__line" style="<?php echo $sStyleReadLab_estadoplan_; ?>"><?php echo $this->form_encode_input($this->estadoplan_); ?></span><span id="id_read_off_estadoplan_<?php echo $sc_seq_vert ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_estadoplan_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_estadoplan__obj" style="" id="id_sc_field_estadoplan_<?php echo $sc_seq_vert ?>" type=text name="estadoplan_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($estadoplan_) ?>"
 size=11 alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['estadoplan_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['estadoplan_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_estadoplan_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_estadoplan_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





   </tr>
<?php   
        if (isset($sCheckRead_id_plan_))
       {
           $this->nmgp_cmp_readonly['id_plan_'] = $sCheckRead_id_plan_;
       }
       if ('display: none;' == $sStyleHidden_id_plan_)
       {
           $this->nmgp_cmp_hidden['id_plan_'] = 'off';
       }
       if (isset($sCheckRead_accidente_))
       {
           $this->nmgp_cmp_readonly['accidente_'] = $sCheckRead_accidente_;
       }
       if ('display: none;' == $sStyleHidden_accidente_)
       {
           $this->nmgp_cmp_hidden['accidente_'] = 'off';
       }
       if (isset($sCheckRead_propuesta_))
       {
           $this->nmgp_cmp_readonly['propuesta_'] = $sCheckRead_propuesta_;
       }
       if ('display: none;' == $sStyleHidden_propuesta_)
       {
           $this->nmgp_cmp_hidden['propuesta_'] = 'off';
       }
       if (isset($sCheckRead_responsable_))
       {
           $this->nmgp_cmp_readonly['responsable_'] = $sCheckRead_responsable_;
       }
       if ('display: none;' == $sStyleHidden_responsable_)
       {
           $this->nmgp_cmp_hidden['responsable_'] = 'off';
       }
       if (isset($sCheckRead_fecha_ini_))
       {
           $this->nmgp_cmp_readonly['fecha_ini_'] = $sCheckRead_fecha_ini_;
       }
       if ('display: none;' == $sStyleHidden_fecha_ini_)
       {
           $this->nmgp_cmp_hidden['fecha_ini_'] = 'off';
       }
       if (isset($sCheckRead_fecha_limi_))
       {
           $this->nmgp_cmp_readonly['fecha_limi_'] = $sCheckRead_fecha_limi_;
       }
       if ('display: none;' == $sStyleHidden_fecha_limi_)
       {
           $this->nmgp_cmp_hidden['fecha_limi_'] = 'off';
       }
       if (isset($sCheckRead_fecha_cierre_))
       {
           $this->nmgp_cmp_readonly['fecha_cierre_'] = $sCheckRead_fecha_cierre_;
       }
       if ('display: none;' == $sStyleHidden_fecha_cierre_)
       {
           $this->nmgp_cmp_hidden['fecha_cierre_'] = 'off';
       }
       if (isset($sCheckRead_eficacia_))
       {
           $this->nmgp_cmp_readonly['eficacia_'] = $sCheckRead_eficacia_;
       }
       if ('display: none;' == $sStyleHidden_eficacia_)
       {
           $this->nmgp_cmp_hidden['eficacia_'] = 'off';
       }
       if (isset($sCheckRead_estadoplan_))
       {
           $this->nmgp_cmp_readonly['estadoplan_'] = $sCheckRead_estadoplan_;
       }
       if ('display: none;' == $sStyleHidden_estadoplan_)
       {
           $this->nmgp_cmp_hidden['estadoplan_'] = 'off';
       }

   }
   if ($Line_Add) 
   { 
       $this->New_Line = ob_get_contents();
       ob_end_clean();
       $this->nmgp_opcao = $guarda_nmgp_opcao;
       $this->form_vert_plan_accion = $guarda_form_vert_plan_accion;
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['run_iframe'] != "R")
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['run_iframe'] != "R")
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
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['run_iframe'] != "F") { if ('parcial' == $this->form_paginacao) {?><script>summary_atualiza(<?php echo ($_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['reg_start'] + 1). ", " . $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['reg_qtd'] . ", " . ($_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['total'] + 1)?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['run_iframe'] != "F") { if ('total' == $this->form_paginacao) {?><script>summary_atualiza(1, <?php echo $this->sc_max_reg . ", " . $this->sc_max_reg?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['run_iframe'] != "F") { ?><script>navpage_atualiza('<?php echo $this->SC_nav_page ?>');</script><?php } ?>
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
if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['run_modal']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['run_modal'])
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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("plan_accion");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("plan_accion");
 parent.scAjaxDetailHeight("plan_accion", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("plan_accion", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("plan_accion", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['plan_accion']['sc_modal'])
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
