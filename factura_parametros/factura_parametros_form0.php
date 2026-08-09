<?php
class factura_parametros_form extends factura_parametros_apl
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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("Agregar parámetro de factura"); } else { echo strip_tags("Actualizar parámetro de factura"); } ?></TITLE>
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
if ($this->Embutida_form && isset($_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['sc_modal'] && isset($_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['sc_redir_atualiz']) && $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['sc_redir_atualiz'] == 'ok')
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>factura_parametros/factura_parametros_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("factura_parametros_sajax_js.php");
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

 function nm_field_disabled(Fields, Opt, Seq, Opcao) {
  if (Opcao != null) {
      opcao = Opcao;
  }
  else {
      opcao = "<?php if ($GLOBALS["erro_incl"] == 1) {echo "novo";} else {echo $this->nmgp_opcao;} ?>";
  }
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
     ini = 1;
     xx = document.F1.sc_contr_vert.value;
     if (Seq != null) 
     {
         ini = parseInt(Seq);
         xx  = ini + 1;
     }
     if (F_name == "movimiento_")
     {
        for (ii=ini; ii < xx; ii++)
        {
            cmp_name = "movimiento_" + ii + "[]";
            $('input[name="' + cmp_name + '"]').prop("disabled", F_opc);
            if (F_opc == "disabled" || F_opc == true) {
                $('input[name="' + cmp_name + '"]').addClass("scFormInputDisabledMult");
            }
            else {
                $('input[name="' + cmp_name + '"]').removeClass("scFormInputDisabledMult");
            }
        }
     }
     if (F_name == "consecutivo_")
     {
        for (ii=ini; ii < xx; ii++)
        {
            cmp_name = "consecutivo_" + ii;
            $('input[name=' + cmp_name + ']').prop("disabled", F_opc);
            if (F_opc == "disabled" || F_opc == true) {
                $('input[name=' + cmp_name + ']').addClass("scFormInputDisabledMult");
            }
            else {
                $('input[name=' + cmp_name + ']').removeClass("scFormInputDisabledMult");
            }
        }
     }
  }
 } // nm_field_disabled
 function nm_field_disabled_reset() {
  for (var i = 0; i < iAjaxNewLine; i++) {
    nm_field_disabled("movimiento_=enabled", "", i);
    nm_field_disabled("consecutivo_=enabled", "", i);
  }
 } // nm_field_disabled_reset
<?php

include_once('factura_parametros_jquery.php');

?>

 var scQSInit = true;
 var scQSPos  = {};
 var Dyn_Ini  = true;
 $(function() {


  scJQGeneralAdd();

  $('#SC_fast_search_t').keyup(function(e) {
   scQuickSearchKeyUp('t', e);
  });

  $("#hidden_bloco_0,#hidden_bloco_1,#hidden_bloco_2").each(function() {
   $(this.rows[0]).bind("click", {block: this}, toggleBlock)
                  .mouseover(function() { $(this).css("cursor", "pointer"); })
                  .mouseout(function() { $(this).css("cursor", ""); });
  });

  sc_form_onload();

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
    "hidden_bloco_0": true,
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

</script>
</HEAD>
<?php
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['recarga'];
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
 include_once("factura_parametros_js0.php");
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
$_SESSION['scriptcase']['error_span_title']['factura_parametros'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['factura_parametros'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
<tr><td>
<?php
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['run_iframe'] != "R")
{
    $NM_btn = false;
      if ($this->nmgp_botoes['qsearch'] == "on" && $opcao_botoes != "novo")
      {
          $OPC_cmp = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['fast_search'][0] : "";
          $OPC_arg = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['fast_search'][1] : "";
          $OPC_dat = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['fast_search'][2] : "";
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
       <?php echo nmButtonOutput($this->arr_buttons, "bnovo", "do_ajax_factura_parametros_add_new_line(); return false;", "do_ajax_factura_parametros_add_new_line(); return false;", "sc_b_new_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-1", "", "");?>
 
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
       <?php echo nmButtonOutput($this->arr_buttons, "bhelp", "window.open('" . $this->url_webhelp. "', '', 'resizable, scrollbars'); ", "window.open('" . $this->url_webhelp. "', '', 'resizable, scrollbars'); ", "sc_b_hlp_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && ($nm_apl_dependente != 1 || $this->nm_Start_new) && $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['run_iframe'] != "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = (($this->nm_flag_saida_novo == "S" || ($this->nm_Start_new && !$this->aba_iframe)) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "document.F5.action='" . $nm_url_saida. "'; document.F5.submit();", "document.F5.action='" . $nm_url_saida. "'; document.F5.submit();", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-6", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['run_iframe'] == "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = ($this->nm_flag_saida_novo == "S" && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "document.F5.action='" . $nm_url_saida. "'; document.F5.submit();", "document.F5.action='" . $nm_url_saida. "'; document.F5.submit();", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-7", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-8", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-9", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-10", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['empty_filter'] = true;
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
   if (!isset($this->nmgp_cmp_hidden['id_factp_']))
   {
       $this->nmgp_cmp_hidden['id_factp_'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['idcentrocosto_']))
   {
       $this->nmgp_cmp_hidden['idcentrocosto_'] = 'off';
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
   <?php if (isset($this->nmgp_cmp_hidden['prefijo_']) && $this->nmgp_cmp_hidden['prefijo_'] == 'off') { $sStyleHidden_prefijo_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['prefijo_']) || $this->nmgp_cmp_hidden['prefijo_'] == 'on') {
      if (!isset($this->nm_new_label['prefijo_'])) {
          $this->nm_new_label['prefijo_'] = "Prefijo"; } ?>

    <TD class="scFormLabelOddMult css_prefijo__label" id="hidden_field_label_prefijo_" style="white-space:nowrap;<?php echo $sStyleHidden_prefijo_; ?>" > <?php echo $this->nm_new_label['prefijo_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['resolucion_']) && $this->nmgp_cmp_hidden['resolucion_'] == 'off') { $sStyleHidden_resolucion_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['resolucion_']) || $this->nmgp_cmp_hidden['resolucion_'] == 'on') {
      if (!isset($this->nm_new_label['resolucion_'])) {
          $this->nm_new_label['resolucion_'] = "Resolucion"; } ?>

    <TD class="scFormLabelOddMult css_resolucion__label" id="hidden_field_label_resolucion_" style="white-space:nowrap;<?php echo $sStyleHidden_resolucion_; ?>" > <?php echo $this->nm_new_label['resolucion_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['fecha_vence_']) && $this->nmgp_cmp_hidden['fecha_vence_'] == 'off') { $sStyleHidden_fecha_vence_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['fecha_vence_']) || $this->nmgp_cmp_hidden['fecha_vence_'] == 'on') {
      if (!isset($this->nm_new_label['fecha_vence_'])) {
          $this->nm_new_label['fecha_vence_'] = "Fecha Vence"; } ?>

    <TD class="scFormLabelOddMult css_fecha_vence__label" id="hidden_field_label_fecha_vence_" style="white-space:nowrap;<?php echo $sStyleHidden_fecha_vence_; ?>" > <?php echo $this->nm_new_label['fecha_vence_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['movimiento_']) && $this->nmgp_cmp_hidden['movimiento_'] == 'off') { $sStyleHidden_movimiento_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['movimiento_']) || $this->nmgp_cmp_hidden['movimiento_'] == 'on') {
      if (!isset($this->nm_new_label['movimiento_'])) {
          $this->nm_new_label['movimiento_'] = "Movimientos"; } ?>

    <TD class="scFormLabelOddMult css_movimiento__label" id="hidden_field_label_movimiento_" style="white-space:nowrap;<?php echo $sStyleHidden_movimiento_; ?>" > <?php echo $this->nm_new_label['movimiento_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['idcentrocosto_']) && $this->nmgp_cmp_hidden['idcentrocosto_'] == 'off') { $sStyleHidden_idcentrocosto_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['idcentrocosto_']) || $this->nmgp_cmp_hidden['idcentrocosto_'] == 'on') {
      if (!isset($this->nm_new_label['idcentrocosto_'])) {
          $this->nm_new_label['idcentrocosto_'] = "Idcentrocosto"; } ?>

    <TD class="scFormLabelOddMult css_idcentrocosto__label" id="hidden_field_label_idcentrocosto_" style="white-space:nowrap;<?php echo $sStyleHidden_idcentrocosto_; ?>" > <?php echo $this->nm_new_label['idcentrocosto_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['consecutivo_']) && $this->nmgp_cmp_hidden['consecutivo_'] == 'off') { $sStyleHidden_consecutivo_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['consecutivo_']) || $this->nmgp_cmp_hidden['consecutivo_'] == 'on') {
      if (!isset($this->nm_new_label['consecutivo_'])) {
          $this->nm_new_label['consecutivo_'] = "Consecutivo"; } ?>

    <TD class="scFormLabelOddMult css_consecutivo__label" id="hidden_field_label_consecutivo_" style="white-space:nowrap;<?php echo $sStyleHidden_consecutivo_; ?>" > <?php echo $this->nm_new_label['consecutivo_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['valor_inicial_']) && $this->nmgp_cmp_hidden['valor_inicial_'] == 'off') { $sStyleHidden_valor_inicial_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['valor_inicial_']) || $this->nmgp_cmp_hidden['valor_inicial_'] == 'on') {
      if (!isset($this->nm_new_label['valor_inicial_'])) {
          $this->nm_new_label['valor_inicial_'] = "Valor Inicial"; } ?>

    <TD class="scFormLabelOddMult css_valor_inicial__label" id="hidden_field_label_valor_inicial_" style="white-space:nowrap;<?php echo $sStyleHidden_valor_inicial_; ?>" > <?php echo $this->nm_new_label['valor_inicial_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['valor_final_']) && $this->nmgp_cmp_hidden['valor_final_'] == 'off') { $sStyleHidden_valor_final_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['valor_final_']) || $this->nmgp_cmp_hidden['valor_final_'] == 'on') {
      if (!isset($this->nm_new_label['valor_final_'])) {
          $this->nm_new_label['valor_final_'] = "Valor Final"; } ?>

    <TD class="scFormLabelOddMult css_valor_final__label" id="hidden_field_label_valor_final_" style="white-space:nowrap;<?php echo $sStyleHidden_valor_final_; ?>" > <?php echo $this->nm_new_label['valor_final_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['observacion_']) && $this->nmgp_cmp_hidden['observacion_'] == 'off') { $sStyleHidden_observacion_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['observacion_']) || $this->nmgp_cmp_hidden['observacion_'] == 'on') {
      if (!isset($this->nm_new_label['observacion_'])) {
          $this->nm_new_label['observacion_'] = "Observacion"; } ?>

    <TD class="scFormLabelOddMult css_observacion__label" id="hidden_field_label_observacion_" style="white-space:nowrap;<?php echo $sStyleHidden_observacion_; ?>" > <?php echo $this->nm_new_label['observacion_'] ?> </TD>
   <?php } ?>

   <?php if ((!isset($this->nmgp_cmp_hidden['id_factp_']) || $this->nmgp_cmp_hidden['id_factp_'] == 'on') && ((isset($this->Embutida_form) && $this->Embutida_form) || ($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir"))) { 
      if (!isset($this->nm_new_label['id_factp_'])) {
          $this->nm_new_label['id_factp_'] = "Id Factp"; } ?>

    <TD class="scFormLabelOddMult css_id_factp__label" id="hidden_field_label_id_factp_" style="white-space:nowrap;<?php echo $sStyleHidden_id_factp_; ?>" > <?php echo $this->nm_new_label['id_factp_'] ?> </TD>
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
       $iStart = sizeof($this->form_vert_factura_parametros);
       $guarda_nmgp_opcao = $this->nmgp_opcao;
       $guarda_form_vert_factura_parametros = $this->form_vert_factura_parametros;
       $this->nmgp_opcao = 'novo';
   } 
   if ($this->Embutida_form && empty($this->form_vert_factura_parametros))
   {
       $sc_seq_vert = 0;
   }
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['id_factp_']))
           {
               $this->nmgp_cmp_readonly['id_factp_'] = 'on';
           }
   foreach ($this->form_vert_factura_parametros as $sc_seq_vert => $sc_lixo)
   {
       $this->loadRecordState($sc_seq_vert);
       if (isset($this->Embutida_ronly) && $this->Embutida_ronly && !$Line_Add)
       {
           $this->nmgp_cmp_readonly['prefijo_'] = true;
           $this->nmgp_cmp_readonly['resolucion_'] = true;
           $this->nmgp_cmp_readonly['fecha_vence_'] = true;
           $this->nmgp_cmp_readonly['movimiento_'] = true;
           $this->nmgp_cmp_readonly['idcentrocosto_'] = true;
           $this->nmgp_cmp_readonly['consecutivo_'] = true;
           $this->nmgp_cmp_readonly['valor_inicial_'] = true;
           $this->nmgp_cmp_readonly['valor_final_'] = true;
           $this->nmgp_cmp_readonly['observacion_'] = true;
           $this->nmgp_cmp_readonly['id_factp_'] = true;
       }
       elseif ($Line_Add)
       {
           if (!isset($this->nmgp_cmp_readonly['prefijo_']) || $this->nmgp_cmp_readonly['prefijo_'] != "on") {$this->nmgp_cmp_readonly['prefijo_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['resolucion_']) || $this->nmgp_cmp_readonly['resolucion_'] != "on") {$this->nmgp_cmp_readonly['resolucion_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['fecha_vence_']) || $this->nmgp_cmp_readonly['fecha_vence_'] != "on") {$this->nmgp_cmp_readonly['fecha_vence_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['movimiento_']) || $this->nmgp_cmp_readonly['movimiento_'] != "on") {$this->nmgp_cmp_readonly['movimiento_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['idcentrocosto_']) || $this->nmgp_cmp_readonly['idcentrocosto_'] != "on") {$this->nmgp_cmp_readonly['idcentrocosto_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['consecutivo_']) || $this->nmgp_cmp_readonly['consecutivo_'] != "on") {$this->nmgp_cmp_readonly['consecutivo_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['valor_inicial_']) || $this->nmgp_cmp_readonly['valor_inicial_'] != "on") {$this->nmgp_cmp_readonly['valor_inicial_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['valor_final_']) || $this->nmgp_cmp_readonly['valor_final_'] != "on") {$this->nmgp_cmp_readonly['valor_final_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['observacion_']) || $this->nmgp_cmp_readonly['observacion_'] != "on") {$this->nmgp_cmp_readonly['observacion_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['id_factp_']) || $this->nmgp_cmp_readonly['id_factp_'] != "on") {$this->nmgp_cmp_readonly['id_factp_'] = false;}
       }
              foreach ($this->form_vert_form_preenchimento[$sc_seq_vert] as $sCmpNome => $mCmpVal)
              {
                  eval("\$this->" . $sCmpNome . " = \$mCmpVal;");
              }
        $this->prefijo_ = $this->form_vert_factura_parametros[$sc_seq_vert]['prefijo_']; 
       $prefijo_ = $this->prefijo_; 
       $sStyleHidden_prefijo_ = '';
       if (isset($sCheckRead_prefijo_))
       {
           unset($sCheckRead_prefijo_);
       }
       if (isset($this->nmgp_cmp_readonly['prefijo_']))
       {
           $sCheckRead_prefijo_ = $this->nmgp_cmp_readonly['prefijo_'];
       }
       if (isset($this->nmgp_cmp_hidden['prefijo_']) && $this->nmgp_cmp_hidden['prefijo_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['prefijo_']);
           $sStyleHidden_prefijo_ = 'display: none;';
       }
       $bTestReadOnly_prefijo_ = true;
       $sStyleReadLab_prefijo_ = 'display: none;';
       $sStyleReadInp_prefijo_ = '';
       if (isset($this->nmgp_cmp_readonly['prefijo_']) && $this->nmgp_cmp_readonly['prefijo_'] == 'on')
       {
           $bTestReadOnly_prefijo_ = false;
           unset($this->nmgp_cmp_readonly['prefijo_']);
           $sStyleReadLab_prefijo_ = '';
           $sStyleReadInp_prefijo_ = 'display: none;';
       }
       $this->resolucion_ = $this->form_vert_factura_parametros[$sc_seq_vert]['resolucion_']; 
       $resolucion_ = $this->resolucion_; 
       $resolucion__tmp = str_replace(array('\r\n', '\n\r', '\n', '\r'), array("\r\n", "\n\r", "\n", "\r"), $resolucion_);
       $resolucion__val = $resolucion__tmp;
       $sStyleHidden_resolucion_ = '';
       if (isset($sCheckRead_resolucion_))
       {
           unset($sCheckRead_resolucion_);
       }
       if (isset($this->nmgp_cmp_readonly['resolucion_']))
       {
           $sCheckRead_resolucion_ = $this->nmgp_cmp_readonly['resolucion_'];
       }
       if (isset($this->nmgp_cmp_hidden['resolucion_']) && $this->nmgp_cmp_hidden['resolucion_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['resolucion_']);
           $sStyleHidden_resolucion_ = 'display: none;';
       }
       $bTestReadOnly_resolucion_ = true;
       $sStyleReadLab_resolucion_ = 'display: none;';
       $sStyleReadInp_resolucion_ = '';
       if (isset($this->nmgp_cmp_readonly['resolucion_']) && $this->nmgp_cmp_readonly['resolucion_'] == 'on')
       {
           $bTestReadOnly_resolucion_ = false;
           unset($this->nmgp_cmp_readonly['resolucion_']);
           $sStyleReadLab_resolucion_ = '';
           $sStyleReadInp_resolucion_ = 'display: none;';
       }
       $this->fecha_vence_ = $this->form_vert_factura_parametros[$sc_seq_vert]['fecha_vence_']; 
       $fecha_vence_ = $this->fecha_vence_; 
       $sStyleHidden_fecha_vence_ = '';
       if (isset($sCheckRead_fecha_vence_))
       {
           unset($sCheckRead_fecha_vence_);
       }
       if (isset($this->nmgp_cmp_readonly['fecha_vence_']))
       {
           $sCheckRead_fecha_vence_ = $this->nmgp_cmp_readonly['fecha_vence_'];
       }
       if (isset($this->nmgp_cmp_hidden['fecha_vence_']) && $this->nmgp_cmp_hidden['fecha_vence_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['fecha_vence_']);
           $sStyleHidden_fecha_vence_ = 'display: none;';
       }
       $bTestReadOnly_fecha_vence_ = true;
       $sStyleReadLab_fecha_vence_ = 'display: none;';
       $sStyleReadInp_fecha_vence_ = '';
       if (isset($this->nmgp_cmp_readonly['fecha_vence_']) && $this->nmgp_cmp_readonly['fecha_vence_'] == 'on')
       {
           $bTestReadOnly_fecha_vence_ = false;
           unset($this->nmgp_cmp_readonly['fecha_vence_']);
           $sStyleReadLab_fecha_vence_ = '';
           $sStyleReadInp_fecha_vence_ = 'display: none;';
       }
       $this->movimiento_ = $this->form_vert_factura_parametros[$sc_seq_vert]['movimiento_']; 
       $movimiento_ = $this->movimiento_; 
       $sStyleHidden_movimiento_ = '';
       if (isset($sCheckRead_movimiento_))
       {
           unset($sCheckRead_movimiento_);
       }
       if (isset($this->nmgp_cmp_readonly['movimiento_']))
       {
           $sCheckRead_movimiento_ = $this->nmgp_cmp_readonly['movimiento_'];
       }
       if (isset($this->nmgp_cmp_hidden['movimiento_']) && $this->nmgp_cmp_hidden['movimiento_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['movimiento_']);
           $sStyleHidden_movimiento_ = 'display: none;';
       }
       $bTestReadOnly_movimiento_ = true;
       $sStyleReadLab_movimiento_ = 'display: none;';
       $sStyleReadInp_movimiento_ = '';
       if (isset($this->nmgp_cmp_readonly['movimiento_']) && $this->nmgp_cmp_readonly['movimiento_'] == 'on')
       {
           $bTestReadOnly_movimiento_ = false;
           unset($this->nmgp_cmp_readonly['movimiento_']);
           $sStyleReadLab_movimiento_ = '';
           $sStyleReadInp_movimiento_ = 'display: none;';
       }
       $this->idcentrocosto_ = $this->form_vert_factura_parametros[$sc_seq_vert]['idcentrocosto_']; 
       $idcentrocosto_ = $this->idcentrocosto_; 
       if (!isset($this->nmgp_cmp_hidden['idcentrocosto_']))
       {
           $this->nmgp_cmp_hidden['idcentrocosto_'] = 'off';
       }
       $sStyleHidden_idcentrocosto_ = '';
       if (isset($sCheckRead_idcentrocosto_))
       {
           unset($sCheckRead_idcentrocosto_);
       }
       if (isset($this->nmgp_cmp_readonly['idcentrocosto_']))
       {
           $sCheckRead_idcentrocosto_ = $this->nmgp_cmp_readonly['idcentrocosto_'];
       }
       if (isset($this->nmgp_cmp_hidden['idcentrocosto_']) && $this->nmgp_cmp_hidden['idcentrocosto_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['idcentrocosto_']);
           $sStyleHidden_idcentrocosto_ = 'display: none;';
       }
       $bTestReadOnly_idcentrocosto_ = true;
       $sStyleReadLab_idcentrocosto_ = 'display: none;';
       $sStyleReadInp_idcentrocosto_ = '';
       if (isset($this->nmgp_cmp_readonly['idcentrocosto_']) && $this->nmgp_cmp_readonly['idcentrocosto_'] == 'on')
       {
           $bTestReadOnly_idcentrocosto_ = false;
           unset($this->nmgp_cmp_readonly['idcentrocosto_']);
           $sStyleReadLab_idcentrocosto_ = '';
           $sStyleReadInp_idcentrocosto_ = 'display: none;';
       }
       $this->consecutivo_ = $this->form_vert_factura_parametros[$sc_seq_vert]['consecutivo_']; 
       $consecutivo_ = $this->consecutivo_; 
       $sStyleHidden_consecutivo_ = '';
       if (isset($sCheckRead_consecutivo_))
       {
           unset($sCheckRead_consecutivo_);
       }
       if (isset($this->nmgp_cmp_readonly['consecutivo_']))
       {
           $sCheckRead_consecutivo_ = $this->nmgp_cmp_readonly['consecutivo_'];
       }
       if (isset($this->nmgp_cmp_hidden['consecutivo_']) && $this->nmgp_cmp_hidden['consecutivo_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['consecutivo_']);
           $sStyleHidden_consecutivo_ = 'display: none;';
       }
       $bTestReadOnly_consecutivo_ = true;
       $sStyleReadLab_consecutivo_ = 'display: none;';
       $sStyleReadInp_consecutivo_ = '';
       if (isset($this->nmgp_cmp_readonly['consecutivo_']) && $this->nmgp_cmp_readonly['consecutivo_'] == 'on')
       {
           $bTestReadOnly_consecutivo_ = false;
           unset($this->nmgp_cmp_readonly['consecutivo_']);
           $sStyleReadLab_consecutivo_ = '';
           $sStyleReadInp_consecutivo_ = 'display: none;';
       }
       $this->valor_inicial_ = $this->form_vert_factura_parametros[$sc_seq_vert]['valor_inicial_']; 
       $valor_inicial_ = $this->valor_inicial_; 
       $sStyleHidden_valor_inicial_ = '';
       if (isset($sCheckRead_valor_inicial_))
       {
           unset($sCheckRead_valor_inicial_);
       }
       if (isset($this->nmgp_cmp_readonly['valor_inicial_']))
       {
           $sCheckRead_valor_inicial_ = $this->nmgp_cmp_readonly['valor_inicial_'];
       }
       if (isset($this->nmgp_cmp_hidden['valor_inicial_']) && $this->nmgp_cmp_hidden['valor_inicial_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['valor_inicial_']);
           $sStyleHidden_valor_inicial_ = 'display: none;';
       }
       $bTestReadOnly_valor_inicial_ = true;
       $sStyleReadLab_valor_inicial_ = 'display: none;';
       $sStyleReadInp_valor_inicial_ = '';
       if (isset($this->nmgp_cmp_readonly['valor_inicial_']) && $this->nmgp_cmp_readonly['valor_inicial_'] == 'on')
       {
           $bTestReadOnly_valor_inicial_ = false;
           unset($this->nmgp_cmp_readonly['valor_inicial_']);
           $sStyleReadLab_valor_inicial_ = '';
           $sStyleReadInp_valor_inicial_ = 'display: none;';
       }
       $this->valor_final_ = $this->form_vert_factura_parametros[$sc_seq_vert]['valor_final_']; 
       $valor_final_ = $this->valor_final_; 
       $sStyleHidden_valor_final_ = '';
       if (isset($sCheckRead_valor_final_))
       {
           unset($sCheckRead_valor_final_);
       }
       if (isset($this->nmgp_cmp_readonly['valor_final_']))
       {
           $sCheckRead_valor_final_ = $this->nmgp_cmp_readonly['valor_final_'];
       }
       if (isset($this->nmgp_cmp_hidden['valor_final_']) && $this->nmgp_cmp_hidden['valor_final_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['valor_final_']);
           $sStyleHidden_valor_final_ = 'display: none;';
       }
       $bTestReadOnly_valor_final_ = true;
       $sStyleReadLab_valor_final_ = 'display: none;';
       $sStyleReadInp_valor_final_ = '';
       if (isset($this->nmgp_cmp_readonly['valor_final_']) && $this->nmgp_cmp_readonly['valor_final_'] == 'on')
       {
           $bTestReadOnly_valor_final_ = false;
           unset($this->nmgp_cmp_readonly['valor_final_']);
           $sStyleReadLab_valor_final_ = '';
           $sStyleReadInp_valor_final_ = 'display: none;';
       }
       $this->observacion_ = $this->form_vert_factura_parametros[$sc_seq_vert]['observacion_']; 
       $observacion_ = $this->observacion_; 
       $observacion__tmp = str_replace(array('\r\n', '\n\r', '\n', '\r'), array("\r\n", "\n\r", "\n", "\r"), $observacion_);
       $observacion__val = $observacion__tmp;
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
       $this->id_factp_ = $this->form_vert_factura_parametros[$sc_seq_vert]['id_factp_']; 
       $id_factp_ = $this->id_factp_; 
       if (!isset($this->nmgp_cmp_hidden['id_factp_']))
       {
           $this->nmgp_cmp_hidden['id_factp_'] = 'off';
       }
       $sStyleHidden_id_factp_ = '';
       if (isset($sCheckRead_id_factp_))
       {
           unset($sCheckRead_id_factp_);
       }
       if (isset($this->nmgp_cmp_readonly['id_factp_']))
       {
           $sCheckRead_id_factp_ = $this->nmgp_cmp_readonly['id_factp_'];
       }
       if (isset($this->nmgp_cmp_hidden['id_factp_']) && $this->nmgp_cmp_hidden['id_factp_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['id_factp_']);
           $sStyleHidden_id_factp_ = 'display: none;';
       }
       $bTestReadOnly_id_factp_ = true;
       $sStyleReadLab_id_factp_ = 'display: none;';
       $sStyleReadInp_id_factp_ = '';
       if (/*($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir") || */(isset($this->nmgp_cmp_readonly["id_factp_"]) &&  $this->nmgp_cmp_readonly["id_factp_"] == "on"))
       {
           $bTestReadOnly_id_factp_ = false;
           unset($this->nmgp_cmp_readonly['id_factp_']);
           $sStyleReadLab_id_factp_ = '';
           $sStyleReadInp_id_factp_ = 'display: none;';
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
<?php echo nmButtonOutput($this->arr_buttons, "bmd_novo", "do_ajax_factura_parametros_add_new_line(" . $sc_seq_vert . ")", "do_ajax_factura_parametros_add_new_line(" . $sc_seq_vert . ")", "sc_new_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php }?>
<?php
  $Style_add_line = (!$Line_Add) ? "display: none" : "";
?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_cancelar", "do_ajax_factura_parametros_cancel_insert(" . $sc_seq_vert . ")", "do_ajax_factura_parametros_cancel_insert(" . $sc_seq_vert . ")", "sc_canceli_line_" . $sc_seq_vert . "", "", "", "" . $Style_add_line . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_cancelar", "do_ajax_factura_parametros_cancel_update(" . $sc_seq_vert . ")", "do_ajax_factura_parametros_cancel_update(" . $sc_seq_vert . ")", "sc_cancelu_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 </TD>
   <?php }?>
   <?php if (isset($this->nmgp_cmp_hidden['prefijo_']) && $this->nmgp_cmp_hidden['prefijo_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="prefijo_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($prefijo_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_prefijo__line" id="hidden_field_data_prefijo_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_prefijo_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_prefijo__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_prefijo_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["prefijo_"]) &&  $this->nmgp_cmp_readonly["prefijo_"] == "on") { 

 ?>
<input type="hidden" name="prefijo_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($prefijo_) . "\">" . $prefijo_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_prefijo_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-prefijo_<?php echo $sc_seq_vert ?> css_prefijo__line" style="<?php echo $sStyleReadLab_prefijo_; ?>"><?php echo $this->form_encode_input($this->prefijo_); ?></span><span id="id_read_off_prefijo_<?php echo $sc_seq_vert ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_prefijo_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_prefijo__obj" style="" id="id_sc_field_prefijo_<?php echo $sc_seq_vert ?>" type=text name="prefijo_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($prefijo_) ?>"
 size=5 maxlength=30 alt="{datatype: 'text', maxLength: 30, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_prefijo_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_prefijo_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['resolucion_']) && $this->nmgp_cmp_hidden['resolucion_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="resolucion_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($resolucion_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_resolucion__line" id="hidden_field_data_resolucion_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_resolucion_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_resolucion__line" style="vertical-align: top;padding: 0px">
<?php
$resolucion__val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($resolucion_));

?>

<?php if ($bTestReadOnly_resolucion_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["resolucion_"]) &&  $this->nmgp_cmp_readonly["resolucion_"] == "on") { 

 ?>
<input type="hidden" name="resolucion_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($resolucion_) . "\">" . $resolucion__val . ""; ?>
<?php } else { ?>
<span id="id_read_on_resolucion_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-resolucion_<?php echo $sc_seq_vert ?> css_resolucion__line" style="<?php echo $sStyleReadLab_resolucion_; ?>"><?php echo $this->form_encode_input($resolucion__val); ?></span><span id="id_read_off_resolucion_<?php echo $sc_seq_vert ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_resolucion_; ?>">
 <textarea  class="sc-js-input scFormObjectOddMult css_resolucion__obj" style="white-space: pre-wrap;" name="resolucion_<?php echo $sc_seq_vert ?>" id="id_sc_field_resolucion_<?php echo $sc_seq_vert ?>" rows="3" cols="30"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $resolucion_; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_resolucion_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_resolucion_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['fecha_vence_']) && $this->nmgp_cmp_hidden['fecha_vence_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fecha_vence_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($fecha_vence_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_fecha_vence__line" id="hidden_field_data_fecha_vence_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_fecha_vence_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_fecha_vence__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_fecha_vence_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fecha_vence_"]) &&  $this->nmgp_cmp_readonly["fecha_vence_"] == "on") { 

 ?>
<input type="hidden" name="fecha_vence_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($fecha_vence_) . "\">" . $fecha_vence_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_fecha_vence_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-fecha_vence_<?php echo $sc_seq_vert ?> css_fecha_vence__line" style="<?php echo $sStyleReadLab_fecha_vence_; ?>"><?php echo $this->form_encode_input($fecha_vence_); ?></span><span id="id_read_off_fecha_vence_<?php echo $sc_seq_vert ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fecha_vence_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_fecha_vence__obj" style="" id="id_sc_field_fecha_vence_<?php echo $sc_seq_vert ?>" type=text name="fecha_vence_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($fecha_vence_) ?>"
 size=10 alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fecha_vence_']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fecha_vence_']['date_format']; ?>', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ><?php
$tmp_form_data = $this->field_config['fecha_vence_']['date_format'];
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fecha_vence_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_vence_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['movimiento_']) && $this->nmgp_cmp_hidden['movimiento_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="movimiento_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($this->movimiento_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->movimiento__1 = explode(";", trim($this->movimiento_));
  } 
  else
  {
      if (empty($this->movimiento_))
      {
          $this->movimiento__1 = array(); 
      } 
      else
      {
          $this->movimiento__1 = $this->movimiento_; 
          $this->movimiento_= ""; 
          foreach ($this->movimiento__1 as $cada_movimiento_)
          {
             if (!empty($this->movimiento_))
             {
                 $this->movimiento_.= ";"; 
             } 
             $this->movimiento_.= $cada_movimiento_; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOddMult css_movimiento__line" id="hidden_field_data_movimiento_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_movimiento_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%;float:right"><tr><td  class="scFormDataFontOddMult css_movimiento__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_movimiento_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["movimiento_"]) &&  $this->nmgp_cmp_readonly["movimiento_"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['Lookup_movimiento_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['Lookup_movimiento_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['Lookup_movimiento_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['Lookup_movimiento_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['Lookup_movimiento_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['Lookup_movimiento_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['Lookup_movimiento_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['Lookup_movimiento_'] = array(); 
    }

   $old_value_fecha_vence_ = $this->fecha_vence_;
   $old_value_idcentrocosto_ = $this->idcentrocosto_;
   $old_value_consecutivo_ = $this->consecutivo_;
   $old_value_id_factp_ = $this->id_factp_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_vence_ = $this->fecha_vence_;
   $unformatted_value_idcentrocosto_ = $this->idcentrocosto_;
   $unformatted_value_consecutivo_ = $this->consecutivo_;
   $unformatted_value_id_factp_ = $this->id_factp_;

   $movimiento__val_str = "''";
   if (!empty($this->movimiento_))
   {
       if (is_array($this->movimiento_))
       {
           $Tmp_array = $this->movimiento_;
       }
       else
       {
           $Tmp_array = explode(";", $this->movimiento_);
       }
       $movimiento__val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $movimiento__val_str)
          {
             $movimiento__val_str .= ", ";
          }
          $movimiento__val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_mov, nombre  FROM movimientos_inventario  WHERE id_mov IN(5,6) ORDER BY nombre";

   $this->fecha_vence_ = $old_value_fecha_vence_;
   $this->idcentrocosto_ = $old_value_idcentrocosto_;
   $this->consecutivo_ = $old_value_consecutivo_;
   $this->id_factp_ = $old_value_id_factp_;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['Lookup_movimiento_'][] = $rs->fields[0];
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
   $movimiento__look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->movimiento__1))
          {
              foreach ($this->movimiento__1 as $tmp_movimiento_)
              {
                  if (trim($tmp_movimiento_) === trim($cadaselect[1])) { $movimiento__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->movimiento_) === trim($cadaselect[1])) { $movimiento__look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="movimiento_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($movimiento_) . "\">" . $movimiento__look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_movimiento_();
   $x = 0 ; 
   $movimiento__look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->movimiento__1))
          {
              foreach ($this->movimiento__1 as $tmp_movimiento_)
              {
                  if (trim($tmp_movimiento_) === trim($cadaselect[1])) { $movimiento__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->movimiento_) === trim($cadaselect[1])) { $movimiento__look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_movimiento_" . $sc_seq_vert . "\" class=\"css_movimiento__line\" style=\"" .  $sStyleReadLab_movimiento_ . "\">" . $this->form_encode_input($movimiento__look) . "</span><span id=\"id_read_off_movimiento_" . $sc_seq_vert . "\" class=\"css_movimiento__line\" style=\"" . $sStyleReadInp_movimiento_ . "\">";
   echo "<div id=\"idAjaxCheckbox_movimiento_" . $sc_seq_vert . "\" class=\"css_movimiento__line\" style=\"display: inline-block\">\r\n";
   $y = 0 ; 
   echo "<table cellspacing=0 cellpadding=0 border=0>\r\n";
   echo " <tr>\r\n";
   unset($cadacheck); 
   while (!empty($todo[$x])) 
   {
          $cadacheck = explode("?#?", $todo[$x]) ; 
          if ($y == 2)
          {
              echo " </tr>\r\n";
              echo " <tr>\r\n";
              $y = 0;
          }
          echo "  <td class=\"scFormDataFontOddMult  css_movimiento__line\">\r\n";
          $tempOptionId = "id-opt-movimiento_" . $sc_seq_vert . "-" . $x;
          echo "      <input type=checkbox id=\"" . $tempOptionId . "\" class=\"sc-ui-checkbox-movimiento_ sc-ui-checkbox-movimiento_" . $sc_seq_vert . "\" name=\"movimiento_" . $sc_seq_vert . "[]\" value=\"$cadacheck[1]\"" ; 
          foreach ($this->movimiento__1 as $Dados)
          {
              if ($Dados === $cadacheck[1])
              {
                  echo " checked" ; 
                  break;
              }
          }
          if (strtoupper($cadacheck[2]) == "S") 
          {
              if (empty($this->movimiento_)) 
              {
                  echo " checked" ; 
              } 
          } 
          echo "  onClick=\"nm_check_insert(" . $sc_seq_vert . ");\" >" ; 
          echo "<label for=\"" . $tempOptionId . "\">" . $cadacheck[0] . "</label>";
          $x++ ; 
          $y++ ; 
          echo "  </td>\r\n";
   } 
   echo " </tr>\r\n";
   echo "</table>";
   echo "</div>\r\n";
   echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_movimiento_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_movimiento_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['idcentrocosto_']) && $this->nmgp_cmp_hidden['idcentrocosto_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="idcentrocosto_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($idcentrocosto_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_idcentrocosto__line" id="hidden_field_data_idcentrocosto_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_idcentrocosto_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_idcentrocosto__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_idcentrocosto_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["idcentrocosto_"]) &&  $this->nmgp_cmp_readonly["idcentrocosto_"] == "on") { 

 ?>
<input type="hidden" name="idcentrocosto_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($idcentrocosto_) . "\">" . $idcentrocosto_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_idcentrocosto_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-idcentrocosto_<?php echo $sc_seq_vert ?> css_idcentrocosto__line" style="<?php echo $sStyleReadLab_idcentrocosto_; ?>"><?php echo $this->form_encode_input($this->idcentrocosto_); ?></span><span id="id_read_off_idcentrocosto_<?php echo $sc_seq_vert ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_idcentrocosto_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_idcentrocosto__obj" style="" id="id_sc_field_idcentrocosto_<?php echo $sc_seq_vert ?>" type=text name="idcentrocosto_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($idcentrocosto_) ?>"
 size=11 alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['idcentrocosto_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['idcentrocosto_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['idcentrocosto_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_idcentrocosto_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_idcentrocosto_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['consecutivo_']) && $this->nmgp_cmp_hidden['consecutivo_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="consecutivo_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($consecutivo_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_consecutivo__line" id="hidden_field_data_consecutivo_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_consecutivo_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_consecutivo__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_consecutivo_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["consecutivo_"]) &&  $this->nmgp_cmp_readonly["consecutivo_"] == "on") { 

 ?>
<input type="hidden" name="consecutivo_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($consecutivo_) . "\">" . $consecutivo_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_consecutivo_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-consecutivo_<?php echo $sc_seq_vert ?> css_consecutivo__line" style="<?php echo $sStyleReadLab_consecutivo_; ?>"><?php echo $this->form_encode_input($this->consecutivo_); ?></span><span id="id_read_off_consecutivo_<?php echo $sc_seq_vert ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_consecutivo_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_consecutivo__obj" style="" id="id_sc_field_consecutivo_<?php echo $sc_seq_vert ?>" type=text name="consecutivo_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($consecutivo_) ?>"
 size=5 alt="{datatype: 'integer', maxLength: 45, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['consecutivo_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['consecutivo_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['consecutivo_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_consecutivo_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_consecutivo_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['valor_inicial_']) && $this->nmgp_cmp_hidden['valor_inicial_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="valor_inicial_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($valor_inicial_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_valor_inicial__line" id="hidden_field_data_valor_inicial_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_valor_inicial_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_valor_inicial__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_valor_inicial_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["valor_inicial_"]) &&  $this->nmgp_cmp_readonly["valor_inicial_"] == "on") { 

 ?>
<input type="hidden" name="valor_inicial_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($valor_inicial_) . "\">" . $valor_inicial_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_valor_inicial_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-valor_inicial_<?php echo $sc_seq_vert ?> css_valor_inicial__line" style="<?php echo $sStyleReadLab_valor_inicial_; ?>"><?php echo $this->form_encode_input($this->valor_inicial_); ?></span><span id="id_read_off_valor_inicial_<?php echo $sc_seq_vert ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_valor_inicial_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_valor_inicial__obj" style="" id="id_sc_field_valor_inicial_<?php echo $sc_seq_vert ?>" type=text name="valor_inicial_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($valor_inicial_) ?>"
 size=7 maxlength=45 alt="{datatype: 'text', maxLength: 45, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_valor_inicial_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_valor_inicial_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['valor_final_']) && $this->nmgp_cmp_hidden['valor_final_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="valor_final_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($valor_final_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_valor_final__line" id="hidden_field_data_valor_final_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_valor_final_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_valor_final__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_valor_final_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["valor_final_"]) &&  $this->nmgp_cmp_readonly["valor_final_"] == "on") { 

 ?>
<input type="hidden" name="valor_final_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($valor_final_) . "\">" . $valor_final_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_valor_final_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-valor_final_<?php echo $sc_seq_vert ?> css_valor_final__line" style="<?php echo $sStyleReadLab_valor_final_; ?>"><?php echo $this->form_encode_input($this->valor_final_); ?></span><span id="id_read_off_valor_final_<?php echo $sc_seq_vert ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_valor_final_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_valor_final__obj" style="" id="id_sc_field_valor_final_<?php echo $sc_seq_vert ?>" type=text name="valor_final_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($valor_final_) ?>"
 size=7 maxlength=45 alt="{datatype: 'text', maxLength: 45, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_valor_final_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_valor_final_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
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
 <textarea  class="sc-js-input scFormObjectOddMult css_observacion__obj" style="white-space: pre-wrap;" name="observacion_<?php echo $sc_seq_vert ?>" id="id_sc_field_observacion_<?php echo $sc_seq_vert ?>" rows="3" cols="30"
 alt="{datatype: 'text', maxLength: 255, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $observacion_; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_observacion_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_observacion_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['id_factp_']) && $this->nmgp_cmp_hidden['id_factp_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="id_factp_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($id_factp_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php if ((isset($this->Embutida_form) && $this->Embutida_form) || ($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir")) { ?>

    <TD class="scFormDataOddMult css_id_factp__line" id="hidden_field_data_id_factp_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_id_factp_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_id_factp__line" style="vertical-align: top;padding: 0px"><span id="id_read_on_id_factp_<?php echo $sc_seq_vert ?>" class="css_id_factp__line" style="<?php echo $sStyleReadLab_id_factp_; ?>"><?php echo $this->form_encode_input($this->id_factp_); ?></span><span id="id_read_off_id_factp_<?php echo $sc_seq_vert ?>" style="<?php echo $sStyleReadInp_id_factp_; ?>"><input type="hidden" id="id_sc_field_id_factp_<?php echo $sc_seq_vert ?>" name="id_factp_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($id_factp_) . "\">"?>
<span id="id_ajax_label_id_factp_<?php echo $sc_seq_vert; ?>"><?php echo nl2br($id_factp_); ?></span>
</span></span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_id_factp_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_id_factp_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>
<?php }?>





   </tr>
<?php   
        if (isset($sCheckRead_prefijo_))
       {
           $this->nmgp_cmp_readonly['prefijo_'] = $sCheckRead_prefijo_;
       }
       if ('display: none;' == $sStyleHidden_prefijo_)
       {
           $this->nmgp_cmp_hidden['prefijo_'] = 'off';
       }
       if (isset($sCheckRead_resolucion_))
       {
           $this->nmgp_cmp_readonly['resolucion_'] = $sCheckRead_resolucion_;
       }
       if ('display: none;' == $sStyleHidden_resolucion_)
       {
           $this->nmgp_cmp_hidden['resolucion_'] = 'off';
       }
       if (isset($sCheckRead_fecha_vence_))
       {
           $this->nmgp_cmp_readonly['fecha_vence_'] = $sCheckRead_fecha_vence_;
       }
       if ('display: none;' == $sStyleHidden_fecha_vence_)
       {
           $this->nmgp_cmp_hidden['fecha_vence_'] = 'off';
       }
       if (isset($sCheckRead_movimiento_))
       {
           $this->nmgp_cmp_readonly['movimiento_'] = $sCheckRead_movimiento_;
       }
       if ('display: none;' == $sStyleHidden_movimiento_)
       {
           $this->nmgp_cmp_hidden['movimiento_'] = 'off';
       }
       if (isset($sCheckRead_idcentrocosto_))
       {
           $this->nmgp_cmp_readonly['idcentrocosto_'] = $sCheckRead_idcentrocosto_;
       }
       if ('display: none;' == $sStyleHidden_idcentrocosto_)
       {
           $this->nmgp_cmp_hidden['idcentrocosto_'] = 'off';
       }
       if (isset($sCheckRead_consecutivo_))
       {
           $this->nmgp_cmp_readonly['consecutivo_'] = $sCheckRead_consecutivo_;
       }
       if ('display: none;' == $sStyleHidden_consecutivo_)
       {
           $this->nmgp_cmp_hidden['consecutivo_'] = 'off';
       }
       if (isset($sCheckRead_valor_inicial_))
       {
           $this->nmgp_cmp_readonly['valor_inicial_'] = $sCheckRead_valor_inicial_;
       }
       if ('display: none;' == $sStyleHidden_valor_inicial_)
       {
           $this->nmgp_cmp_hidden['valor_inicial_'] = 'off';
       }
       if (isset($sCheckRead_valor_final_))
       {
           $this->nmgp_cmp_readonly['valor_final_'] = $sCheckRead_valor_final_;
       }
       if ('display: none;' == $sStyleHidden_valor_final_)
       {
           $this->nmgp_cmp_hidden['valor_final_'] = 'off';
       }
       if (isset($sCheckRead_observacion_))
       {
           $this->nmgp_cmp_readonly['observacion_'] = $sCheckRead_observacion_;
       }
       if ('display: none;' == $sStyleHidden_observacion_)
       {
           $this->nmgp_cmp_hidden['observacion_'] = 'off';
       }
       if (isset($sCheckRead_id_factp_))
       {
           $this->nmgp_cmp_readonly['id_factp_'] = $sCheckRead_id_factp_;
       }
       if ('display: none;' == $sStyleHidden_id_factp_)
       {
           $this->nmgp_cmp_hidden['id_factp_'] = 'off';
       }

   }
   if ($Line_Add) 
   { 
       $this->New_Line = ob_get_contents();
       ob_end_clean();
       $this->nmgp_opcao = $guarda_nmgp_opcao;
       $this->form_vert_factura_parametros = $guarda_form_vert_factura_parametros;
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
<tr id="sc-id-required-row"><td class="scFormPageText">
<span class="scFormRequiredOddColorMult">* <?php echo $this->Ini->Nm_lang['lang_othr_reqr']; ?></span>
</td></tr> 
<tr><td>
<?php
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['run_iframe'] != "R")
{
    $NM_btn = false;
      if ($opcao_botoes != "novo" && $this->nmgp_botoes['goto'] == "on")
      {
        $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "birpara", " nm_navpage(document.F1.nmgp_rec_b.value, 'P');document.F1.nmgp_rec_b.value = ''", " nm_navpage(document.F1.nmgp_rec_b.value, 'P');document.F1.nmgp_rec_b.value = ''", "brec_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['run_iframe'] != "R")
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
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['run_iframe'] != "F") { if ('parcial' == $this->form_paginacao) {?><script>summary_atualiza(<?php echo ($_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['reg_start'] + 1). ", " . $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['reg_qtd'] . ", " . ($_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['total'] + 1)?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['run_iframe'] != "F") { if ('total' == $this->form_paginacao) {?><script>summary_atualiza(1, <?php echo $this->sc_max_reg . ", " . $this->sc_max_reg?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['run_iframe'] != "F") { ?><script>navpage_atualiza('<?php echo $this->SC_nav_page ?>');</script><?php } ?>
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
if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['run_modal']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['run_modal'])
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
   </td></tr></table>
<script>
<?php
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("factura_parametros");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("factura_parametros");
 parent.scAjaxDetailHeight("factura_parametros", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("factura_parametros", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("factura_parametros", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['factura_parametros']['sc_modal'])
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
