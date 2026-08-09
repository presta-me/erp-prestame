<?php
class form_NC_RP_form extends form_NC_RP_apl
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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmi_titl'] . " - Bodega de Devoluciones"); } else { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmu_titl'] . " - Bodega de Devoluciones"); } ?></TITLE>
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
if ($this->Embutida_form && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['sc_modal'] && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['sc_redir_atualiz']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['sc_redir_atualiz'] == 'ok')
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>form_NC_RP/form_NC_RP_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("form_NC_RP_sajax_js.php");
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
     if (F_name == "centro_costo_")
     {
        for (ii=ini; ii < xx; ii++)
        {
            cmp_name = "centro_costo_" + ii;
            $('select[name=' + cmp_name + ']').prop("disabled", F_opc);
            if (F_opc == "disabled" || F_opc == true) {
                $('select[name=' + cmp_name + ']').addClass("scFormInputDisabledMult");
            }
            else {
                $('select[name=' + cmp_name + ']').removeClass("scFormInputDisabledMult");
            }
        }
     }
     if (F_name == "articulos_")
     {
        for (ii=ini; ii < xx; ii++)
        {
            cmp_name = "articulos_" + ii + "_autocomp";
            $('input[name=' + cmp_name + ']').prop("disabled", F_opc);
            if (F_opc == "disabled" || F_opc == true) {
                $('input[name=' + cmp_name + ']').addClass("scFormInputDisabledMult");
            }
            else {
                $('input[name=' + cmp_name + ']').removeClass("scFormInputDisabledMult");
            }
            cmp_name = "articulos_" + ii + "_autocomp_cap";
            $('input[id=' + cmp_name + ']').prop("disabled", F_opc);
            if (F_opc == "disabled" || F_opc == true) {
                $('#' + cmp_name).hide();
            }
            else {
                $('#' + cmp_name).show();
            }
        }
     }
     if (F_name == "factura_")
     {
        for (ii=ini; ii < xx; ii++)
        {
            cmp_name = "factura_" + ii;
            $('select[name=' + cmp_name + ']').prop("disabled", F_opc);
            if (F_opc == "disabled" || F_opc == true) {
                $('select[name=' + cmp_name + ']').addClass("scFormInputDisabledMult");
            }
            else {
                $('select[name=' + cmp_name + ']').removeClass("scFormInputDisabledMult");
            }
        }
     }
     if (F_name == "cantidad_")
     {
        for (ii=ini; ii < xx; ii++)
        {
            cmp_name = "cantidad_" + ii;
            $('input[name=' + cmp_name + ']').prop("disabled", F_opc);
            if (F_opc == "disabled" || F_opc == true) {
                $('input[name=' + cmp_name + ']').addClass("scFormInputDisabledMult");
            }
            else {
                $('input[name=' + cmp_name + ']').removeClass("scFormInputDisabledMult");
            }
        }
     }
     if (F_name == "vr_unit_")
     {
        for (ii=ini; ii < xx; ii++)
        {
            cmp_name = "vr_unit_" + ii;
            $('input[name=' + cmp_name + ']').prop("disabled", F_opc);
            if (F_opc == "disabled" || F_opc == true) {
                $('input[name=' + cmp_name + ']').addClass("scFormInputDisabledMult");
            }
            else {
                $('input[name=' + cmp_name + ']').removeClass("scFormInputDisabledMult");
            }
        }
     }
     if (F_name == "vt_total_")
     {
        for (ii=ini; ii < xx; ii++)
        {
            cmp_name = "vt_total_" + ii;
            $('input[name=' + cmp_name + ']').prop("disabled", F_opc);
            if (F_opc == "disabled" || F_opc == true) {
                $('input[name=' + cmp_name + ']').addClass("scFormInputDisabledMult");
            }
            else {
                $('input[name=' + cmp_name + ']').removeClass("scFormInputDisabledMult");
            }
        }
     }
     if (F_name == "obs_")
     {
        for (ii=ini; ii < xx; ii++)
        {
            cmp_name = "obs_" + ii;
            $('textarea[name=' + cmp_name + ']').prop("disabled", F_opc);
            if (F_opc == "disabled" || F_opc == true) {
                $('textarea[name=' + cmp_name + ']').addClass("scFormInputDisabledMult");
            }
            else {
                $('textarea[name=' + cmp_name + ']').removeClass("scFormInputDisabledMult");
            }
        }
     }
     if (F_name == "vlr_total_reconocido_")
     {
        for (ii=ini; ii < xx; ii++)
        {
            cmp_name = "vlr_total_reconocido_" + ii;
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
    nm_field_disabled("centro_costo_=enabled", "", i);
    nm_field_disabled("articulos_=enabled", "", i);
    nm_field_disabled("factura_=enabled", "", i);
    nm_field_disabled("cantidad_=enabled", "", i);
    nm_field_disabled("vr_unit_=enabled", "", i);
    nm_field_disabled("vt_total_=enabled", "", i);
    nm_field_disabled("obs_=enabled", "", i);
    nm_field_disabled("vlr_total_reconocido_=enabled", "", i);
  }
 } // nm_field_disabled_reset
<?php

include_once('form_NC_RP_jquery.php');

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

  var iSeq_articulos_ = $(".sc-ui-autocomp-articulos_", elem).attr("id").substr(16);

  $(".sc-ui-autocomp-articulos_", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "articulos_" != sId ? sId.substr(10) : "";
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
     url: "form_NC_RP.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_parms: "NM_ajax_opcao?#?autocomp_articulos_",
      script_case_init: document.F2.script_case_init.value
     },
     success: function (data) {
      response(data);
     }
    });
   },
   change: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'articulos_' != sId ? sId.substr(10) : '';
    if ("" == $(this).val()) {
     do_ajax_form_NC_RP_event_articulos__onchange(sRow);
    }
   },
   focus: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'articulos_' != sId ? sId.substr(10) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'articulos_' != sId ? sId.substr(10) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    do_ajax_form_NC_RP_event_articulos__onchange(sRow);
    do_ajax_form_NC_RP_refresh_articulos_(sRow);
    nm_check_insert(sRow);
    event.preventDefault();
   }
  });
}
</script>
</HEAD>
<?php
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['recarga'];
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
 include_once("form_NC_RP_js0.php");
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
$_SESSION['scriptcase']['error_span_title']['form_NC_RP'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['form_NC_RP'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['dashboard_info']['maximized']))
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
        	<td id="lin1_col1" class="scFormHeaderFont"><span><?php if ($this->nmgp_opcao == "novo") { echo "" . $this->Ini->Nm_lang['lang_othr_frmi_titl'] . " - Bodega de Devoluciones"; } else { echo "" . $this->Ini->Nm_lang['lang_othr_frmu_titl'] . " - Bodega de Devoluciones"; } ?></span></td>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['run_iframe'] != "R")
{
    $NM_btn = false;
      if ($this->nmgp_botoes['qsearch'] == "on" && $opcao_botoes != "novo")
      {
          $OPC_cmp = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['fast_search'][0] : "";
          $OPC_arg = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['fast_search'][1] : "";
          $OPC_dat = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['fast_search'][2] : "";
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
       <?php echo nmButtonOutput($this->arr_buttons, "bnovo", "do_ajax_form_NC_RP_add_new_line(); return false;", "do_ajax_form_NC_RP_add_new_line(); return false;", "sc_b_new_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-1", "", "");?>
 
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
        $sCondStyle = ($this->nmgp_botoes['Finalizar'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "finalizar", "sc_btn_Finalizar()", "sc_btn_Finalizar()", "sc_Finalizar_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && ($opcao_botoes != "novo")) {
        $sCondStyle = ($this->nmgp_botoes['Finalizar'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "finalizar", "sc_btn_Finalizar()", "sc_btn_Finalizar()", "sc_Finalizar_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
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
    if (($opcao_botoes == "novo") && (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && ($nm_apl_dependente != 1 || $this->nm_Start_new) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['run_iframe'] != "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = (($this->nm_flag_saida_novo == "S" || ($this->nm_Start_new && !$this->aba_iframe)) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "document.F5.action='" . $nm_url_saida. "'; document.F5.submit();", "document.F5.action='" . $nm_url_saida. "'; document.F5.submit();", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-6", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['run_iframe'] == "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = ($this->nm_flag_saida_novo == "S" && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "document.F5.action='" . $nm_url_saida. "'; document.F5.submit();", "document.F5.action='" . $nm_url_saida. "'; document.F5.submit();", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-7", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-8", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-9", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-10", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['empty_filter'] = true;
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
   if (!isset($this->nmgp_cmp_hidden['tipo_mov_']))
   {
       $this->nmgp_cmp_hidden['tipo_mov_'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['vr_unit_']))
   {
       $this->nmgp_cmp_hidden['vr_unit_'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['vt_total_']))
   {
       $this->nmgp_cmp_hidden['vt_total_'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['usuario_']))
   {
       $this->nmgp_cmp_hidden['usuario_'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['idmov_']))
   {
       $this->nmgp_cmp_hidden['idmov_'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['mala_calidad_']))
   {
       $this->nmgp_cmp_hidden['mala_calidad_'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['tipo_contabilidad_']))
   {
       $this->nmgp_cmp_hidden['tipo_contabilidad_'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['obs_']))
   {
       $this->nmgp_cmp_hidden['obs_'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['ubicacion_centro_costo_']))
   {
       $this->nmgp_cmp_hidden['ubicacion_centro_costo_'] = 'off';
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

    <TD class="scFormLabelOddMult css_fecha__label" id="hidden_field_label_fecha_" style="<?php echo $sStyleHidden_fecha_; ?>" > <?php echo $this->nm_new_label['fecha_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['centro_costo_']) && $this->nmgp_cmp_hidden['centro_costo_'] == 'off') { $sStyleHidden_centro_costo_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['centro_costo_']) || $this->nmgp_cmp_hidden['centro_costo_'] == 'on') {
      if (!isset($this->nm_new_label['centro_costo_'])) {
          $this->nm_new_label['centro_costo_'] = "Centro Costo"; } ?>

    <TD class="scFormLabelOddMult css_centro_costo__label" id="hidden_field_label_centro_costo_" style="<?php echo $sStyleHidden_centro_costo_; ?>" > <?php echo $this->nm_new_label['centro_costo_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['articulos_']) && $this->nmgp_cmp_hidden['articulos_'] == 'off') { $sStyleHidden_articulos_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['articulos_']) || $this->nmgp_cmp_hidden['articulos_'] == 'on') {
      if (!isset($this->nm_new_label['articulos_'])) {
          $this->nm_new_label['articulos_'] = "Articulo"; } ?>

    <TD class="scFormLabelOddMult css_articulos__label" id="hidden_field_label_articulos_" style="<?php echo $sStyleHidden_articulos_; ?>" > <?php echo $this->nm_new_label['articulos_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['factura_']) && $this->nmgp_cmp_hidden['factura_'] == 'off') { $sStyleHidden_factura_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['factura_']) || $this->nmgp_cmp_hidden['factura_'] == 'on') {
      if (!isset($this->nm_new_label['factura_'])) {
          $this->nm_new_label['factura_'] = "Factura"; } ?>

    <TD class="scFormLabelOddMult css_factura__label" id="hidden_field_label_factura_" style="<?php echo $sStyleHidden_factura_; ?>" > <?php echo $this->nm_new_label['factura_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['cantidad_']) && $this->nmgp_cmp_hidden['cantidad_'] == 'off') { $sStyleHidden_cantidad_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['cantidad_']) || $this->nmgp_cmp_hidden['cantidad_'] == 'on') {
      if (!isset($this->nm_new_label['cantidad_'])) {
          $this->nm_new_label['cantidad_'] = "Cantidad"; } ?>

    <TD class="scFormLabelOddMult css_cantidad__label" id="hidden_field_label_cantidad_" style="<?php echo $sStyleHidden_cantidad_; ?>" > <?php echo $this->nm_new_label['cantidad_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['vr_unit_']) && $this->nmgp_cmp_hidden['vr_unit_'] == 'off') { $sStyleHidden_vr_unit_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['vr_unit_']) || $this->nmgp_cmp_hidden['vr_unit_'] == 'on') {
      if (!isset($this->nm_new_label['vr_unit_'])) {
          $this->nm_new_label['vr_unit_'] = "Vr Unitario"; } ?>

    <TD class="scFormLabelOddMult css_vr_unit__label" id="hidden_field_label_vr_unit_" style="<?php echo $sStyleHidden_vr_unit_; ?>" > <?php echo $this->nm_new_label['vr_unit_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['vt_total_']) && $this->nmgp_cmp_hidden['vt_total_'] == 'off') { $sStyleHidden_vt_total_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['vt_total_']) || $this->nmgp_cmp_hidden['vt_total_'] == 'on') {
      if (!isset($this->nm_new_label['vt_total_'])) {
          $this->nm_new_label['vt_total_'] = "Vt Total"; } ?>

    <TD class="scFormLabelOddMult css_vt_total__label" id="hidden_field_label_vt_total_" style="<?php echo $sStyleHidden_vt_total_; ?>" > <?php echo $this->nm_new_label['vt_total_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['usuario_']) && $this->nmgp_cmp_hidden['usuario_'] == 'off') { $sStyleHidden_usuario_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['usuario_']) || $this->nmgp_cmp_hidden['usuario_'] == 'on') {
      if (!isset($this->nm_new_label['usuario_'])) {
          $this->nm_new_label['usuario_'] = "Usuario"; } ?>

    <TD class="scFormLabelOddMult css_usuario__label" id="hidden_field_label_usuario_" style="<?php echo $sStyleHidden_usuario_; ?>" > <?php echo $this->nm_new_label['usuario_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['idmov_']) && $this->nmgp_cmp_hidden['idmov_'] == 'off') { $sStyleHidden_idmov_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['idmov_']) || $this->nmgp_cmp_hidden['idmov_'] == 'on') {
      if (!isset($this->nm_new_label['idmov_'])) {
          $this->nm_new_label['idmov_'] = "Idmov"; } ?>

    <TD class="scFormLabelOddMult css_idmov__label" id="hidden_field_label_idmov_" style="<?php echo $sStyleHidden_idmov_; ?>" > <?php echo $this->nm_new_label['idmov_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['tipo_mov_']) && $this->nmgp_cmp_hidden['tipo_mov_'] == 'off') { $sStyleHidden_tipo_mov_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['tipo_mov_']) || $this->nmgp_cmp_hidden['tipo_mov_'] == 'on') {
      if (!isset($this->nm_new_label['tipo_mov_'])) {
          $this->nm_new_label['tipo_mov_'] = "Tipo Mov"; } ?>

    <TD class="scFormLabelOddMult css_tipo_mov__label" id="hidden_field_label_tipo_mov_" style="<?php echo $sStyleHidden_tipo_mov_; ?>" > <?php echo $this->nm_new_label['tipo_mov_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['mala_calidad_']) && $this->nmgp_cmp_hidden['mala_calidad_'] == 'off') { $sStyleHidden_mala_calidad_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['mala_calidad_']) || $this->nmgp_cmp_hidden['mala_calidad_'] == 'on') {
      if (!isset($this->nm_new_label['mala_calidad_'])) {
          $this->nm_new_label['mala_calidad_'] = "Mala Calidad"; } ?>

    <TD class="scFormLabelOddMult css_mala_calidad__label" id="hidden_field_label_mala_calidad_" style="<?php echo $sStyleHidden_mala_calidad_; ?>" > <?php echo $this->nm_new_label['mala_calidad_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['tipo_contabilidad_']) && $this->nmgp_cmp_hidden['tipo_contabilidad_'] == 'off') { $sStyleHidden_tipo_contabilidad_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['tipo_contabilidad_']) || $this->nmgp_cmp_hidden['tipo_contabilidad_'] == 'on') {
      if (!isset($this->nm_new_label['tipo_contabilidad_'])) {
          $this->nm_new_label['tipo_contabilidad_'] = "Tipo Contabilidad"; } ?>

    <TD class="scFormLabelOddMult css_tipo_contabilidad__label" id="hidden_field_label_tipo_contabilidad_" style="<?php echo $sStyleHidden_tipo_contabilidad_; ?>" > <?php echo $this->nm_new_label['tipo_contabilidad_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['obs_']) && $this->nmgp_cmp_hidden['obs_'] == 'off') { $sStyleHidden_obs_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['obs_']) || $this->nmgp_cmp_hidden['obs_'] == 'on') {
      if (!isset($this->nm_new_label['obs_'])) {
          $this->nm_new_label['obs_'] = "Observación "; } ?>

    <TD class="scFormLabelOddMult css_obs__label" id="hidden_field_label_obs_" style="<?php echo $sStyleHidden_obs_; ?>" > <?php echo $this->nm_new_label['obs_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['ubicacion_centro_costo_']) && $this->nmgp_cmp_hidden['ubicacion_centro_costo_'] == 'off') { $sStyleHidden_ubicacion_centro_costo_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['ubicacion_centro_costo_']) || $this->nmgp_cmp_hidden['ubicacion_centro_costo_'] == 'on') {
      if (!isset($this->nm_new_label['ubicacion_centro_costo_'])) {
          $this->nm_new_label['ubicacion_centro_costo_'] = "Ubicacion"; } ?>

    <TD class="scFormLabelOddMult css_ubicacion_centro_costo__label" id="hidden_field_label_ubicacion_centro_costo_" style="<?php echo $sStyleHidden_ubicacion_centro_costo_; ?>" > <?php echo $this->nm_new_label['ubicacion_centro_costo_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['cantidad_reconocida_']) && $this->nmgp_cmp_hidden['cantidad_reconocida_'] == 'off') { $sStyleHidden_cantidad_reconocida_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['cantidad_reconocida_']) || $this->nmgp_cmp_hidden['cantidad_reconocida_'] == 'on') {
      if (!isset($this->nm_new_label['cantidad_reconocida_'])) {
          $this->nm_new_label['cantidad_reconocida_'] = "Cantidad Reconocida"; } ?>

    <TD class="scFormLabelOddMult css_cantidad_reconocida__label" id="hidden_field_label_cantidad_reconocida_" style="<?php echo $sStyleHidden_cantidad_reconocida_; ?>" > <?php echo $this->nm_new_label['cantidad_reconocida_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['vlr_reconocido_unitario_']) && $this->nmgp_cmp_hidden['vlr_reconocido_unitario_'] == 'off') { $sStyleHidden_vlr_reconocido_unitario_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['vlr_reconocido_unitario_']) || $this->nmgp_cmp_hidden['vlr_reconocido_unitario_'] == 'on') {
      if (!isset($this->nm_new_label['vlr_reconocido_unitario_'])) {
          $this->nm_new_label['vlr_reconocido_unitario_'] = "Vlr Reconocido Unitario"; } ?>

    <TD class="scFormLabelOddMult css_vlr_reconocido_unitario__label" id="hidden_field_label_vlr_reconocido_unitario_" style="<?php echo $sStyleHidden_vlr_reconocido_unitario_; ?>" > <?php echo $this->nm_new_label['vlr_reconocido_unitario_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['vlr_total_reconocido_']) && $this->nmgp_cmp_hidden['vlr_total_reconocido_'] == 'off') { $sStyleHidden_vlr_total_reconocido_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['vlr_total_reconocido_']) || $this->nmgp_cmp_hidden['vlr_total_reconocido_'] == 'on') {
      if (!isset($this->nm_new_label['vlr_total_reconocido_'])) {
          $this->nm_new_label['vlr_total_reconocido_'] = "Vlr Total Reconocido"; } ?>

    <TD class="scFormLabelOddMult css_vlr_total_reconocido__label" id="hidden_field_label_vlr_total_reconocido_" style="<?php echo $sStyleHidden_vlr_total_reconocido_; ?>" > <?php echo $this->nm_new_label['vlr_total_reconocido_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['cantidad_rechazada_']) && $this->nmgp_cmp_hidden['cantidad_rechazada_'] == 'off') { $sStyleHidden_cantidad_rechazada_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['cantidad_rechazada_']) || $this->nmgp_cmp_hidden['cantidad_rechazada_'] == 'on') {
      if (!isset($this->nm_new_label['cantidad_rechazada_'])) {
          $this->nm_new_label['cantidad_rechazada_'] = "Cantidad Rechazada"; } ?>

    <TD class="scFormLabelOddMult css_cantidad_rechazada__label" id="hidden_field_label_cantidad_rechazada_" style="<?php echo $sStyleHidden_cantidad_rechazada_; ?>" > <?php echo $this->nm_new_label['cantidad_rechazada_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['cantidad_perdida_']) && $this->nmgp_cmp_hidden['cantidad_perdida_'] == 'off') { $sStyleHidden_cantidad_perdida_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['cantidad_perdida_']) || $this->nmgp_cmp_hidden['cantidad_perdida_'] == 'on') {
      if (!isset($this->nm_new_label['cantidad_perdida_'])) {
          $this->nm_new_label['cantidad_perdida_'] = "Cantidad Perdida"; } ?>

    <TD class="scFormLabelOddMult css_cantidad_perdida__label" id="hidden_field_label_cantidad_perdida_" style="<?php echo $sStyleHidden_cantidad_perdida_; ?>" > <?php echo $this->nm_new_label['cantidad_perdida_'] ?> </TD>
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
       $iStart = sizeof($this->form_vert_form_NC_RP);
       $guarda_nmgp_opcao = $this->nmgp_opcao;
       $guarda_form_vert_form_NC_RP = $this->form_vert_form_NC_RP;
       $this->nmgp_opcao = 'novo';
   } 
   if ($this->Embutida_form && empty($this->form_vert_form_NC_RP))
   {
       $sc_seq_vert = 0;
   }
   foreach ($this->form_vert_form_NC_RP as $sc_seq_vert => $sc_lixo)
   {
       $this->loadRecordState($sc_seq_vert);
       $this->id_ = $this->form_vert_form_NC_RP[$sc_seq_vert]['id_'];
       $this->proveedor_ = $this->form_vert_form_NC_RP[$sc_seq_vert]['proveedor_'];
       $this->estado_ = $this->form_vert_form_NC_RP[$sc_seq_vert]['estado_'];
       $this->estado_dev_ = $this->form_vert_form_NC_RP[$sc_seq_vert]['estado_dev_'];
       $this->detalle_envio_ = $this->form_vert_form_NC_RP[$sc_seq_vert]['detalle_envio_'];
       $this->id_envio_central_ = $this->form_vert_form_NC_RP[$sc_seq_vert]['id_envio_central_'];
       if (isset($this->Embutida_ronly) && $this->Embutida_ronly && !$Line_Add)
       {
           $this->nmgp_cmp_readonly['fecha_'] = true;
           $this->nmgp_cmp_readonly['centro_costo_'] = true;
           $this->nmgp_cmp_readonly['articulos_'] = true;
           $this->nmgp_cmp_readonly['factura_'] = true;
           $this->nmgp_cmp_readonly['cantidad_'] = true;
           $this->nmgp_cmp_readonly['vr_unit_'] = true;
           $this->nmgp_cmp_readonly['vt_total_'] = true;
           $this->nmgp_cmp_readonly['usuario_'] = true;
           $this->nmgp_cmp_readonly['idmov_'] = true;
           $this->nmgp_cmp_readonly['tipo_mov_'] = true;
           $this->nmgp_cmp_readonly['mala_calidad_'] = true;
           $this->nmgp_cmp_readonly['tipo_contabilidad_'] = true;
           $this->nmgp_cmp_readonly['obs_'] = true;
           $this->nmgp_cmp_readonly['ubicacion_centro_costo_'] = true;
           $this->nmgp_cmp_readonly['cantidad_reconocida_'] = true;
           $this->nmgp_cmp_readonly['vlr_reconocido_unitario_'] = true;
           $this->nmgp_cmp_readonly['vlr_total_reconocido_'] = true;
           $this->nmgp_cmp_readonly['cantidad_rechazada_'] = true;
           $this->nmgp_cmp_readonly['cantidad_perdida_'] = true;
       }
       elseif ($Line_Add)
       {
           if (!isset($this->nmgp_cmp_readonly['fecha_']) || $this->nmgp_cmp_readonly['fecha_'] != "on") {$this->nmgp_cmp_readonly['fecha_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['centro_costo_']) || $this->nmgp_cmp_readonly['centro_costo_'] != "on") {$this->nmgp_cmp_readonly['centro_costo_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['articulos_']) || $this->nmgp_cmp_readonly['articulos_'] != "on") {$this->nmgp_cmp_readonly['articulos_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['factura_']) || $this->nmgp_cmp_readonly['factura_'] != "on") {$this->nmgp_cmp_readonly['factura_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['cantidad_']) || $this->nmgp_cmp_readonly['cantidad_'] != "on") {$this->nmgp_cmp_readonly['cantidad_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['vr_unit_']) || $this->nmgp_cmp_readonly['vr_unit_'] != "on") {$this->nmgp_cmp_readonly['vr_unit_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['vt_total_']) || $this->nmgp_cmp_readonly['vt_total_'] != "on") {$this->nmgp_cmp_readonly['vt_total_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['usuario_']) || $this->nmgp_cmp_readonly['usuario_'] != "on") {$this->nmgp_cmp_readonly['usuario_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['idmov_']) || $this->nmgp_cmp_readonly['idmov_'] != "on") {$this->nmgp_cmp_readonly['idmov_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['tipo_mov_']) || $this->nmgp_cmp_readonly['tipo_mov_'] != "on") {$this->nmgp_cmp_readonly['tipo_mov_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['mala_calidad_']) || $this->nmgp_cmp_readonly['mala_calidad_'] != "on") {$this->nmgp_cmp_readonly['mala_calidad_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['tipo_contabilidad_']) || $this->nmgp_cmp_readonly['tipo_contabilidad_'] != "on") {$this->nmgp_cmp_readonly['tipo_contabilidad_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['obs_']) || $this->nmgp_cmp_readonly['obs_'] != "on") {$this->nmgp_cmp_readonly['obs_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['ubicacion_centro_costo_']) || $this->nmgp_cmp_readonly['ubicacion_centro_costo_'] != "on") {$this->nmgp_cmp_readonly['ubicacion_centro_costo_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['cantidad_reconocida_']) || $this->nmgp_cmp_readonly['cantidad_reconocida_'] != "on") {$this->nmgp_cmp_readonly['cantidad_reconocida_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['vlr_reconocido_unitario_']) || $this->nmgp_cmp_readonly['vlr_reconocido_unitario_'] != "on") {$this->nmgp_cmp_readonly['vlr_reconocido_unitario_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['vlr_total_reconocido_']) || $this->nmgp_cmp_readonly['vlr_total_reconocido_'] != "on") {$this->nmgp_cmp_readonly['vlr_total_reconocido_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['cantidad_rechazada_']) || $this->nmgp_cmp_readonly['cantidad_rechazada_'] != "on") {$this->nmgp_cmp_readonly['cantidad_rechazada_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['cantidad_perdida_']) || $this->nmgp_cmp_readonly['cantidad_perdida_'] != "on") {$this->nmgp_cmp_readonly['cantidad_perdida_'] = false;}
       }
              foreach ($this->form_vert_form_preenchimento[$sc_seq_vert] as $sCmpNome => $mCmpVal)
              {
                  eval("\$this->" . $sCmpNome . " = \$mCmpVal;");
              }
        $this->fecha_ = $this->form_vert_form_NC_RP[$sc_seq_vert]['fecha_'] . ' ' . $this->form_vert_form_NC_RP[$sc_seq_vert]['fecha__hora']; 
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
       $this->centro_costo_ = $this->form_vert_form_NC_RP[$sc_seq_vert]['centro_costo_']; 
       $centro_costo_ = $this->centro_costo_; 
       $sStyleHidden_centro_costo_ = '';
       if (isset($sCheckRead_centro_costo_))
       {
           unset($sCheckRead_centro_costo_);
       }
       if (isset($this->nmgp_cmp_readonly['centro_costo_']))
       {
           $sCheckRead_centro_costo_ = $this->nmgp_cmp_readonly['centro_costo_'];
       }
       if (isset($this->nmgp_cmp_hidden['centro_costo_']) && $this->nmgp_cmp_hidden['centro_costo_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['centro_costo_']);
           $sStyleHidden_centro_costo_ = 'display: none;';
       }
       $bTestReadOnly_centro_costo_ = true;
       $sStyleReadLab_centro_costo_ = 'display: none;';
       $sStyleReadInp_centro_costo_ = '';
       if (isset($this->nmgp_cmp_readonly['centro_costo_']) && $this->nmgp_cmp_readonly['centro_costo_'] == 'on')
       {
           $bTestReadOnly_centro_costo_ = false;
           unset($this->nmgp_cmp_readonly['centro_costo_']);
           $sStyleReadLab_centro_costo_ = '';
           $sStyleReadInp_centro_costo_ = 'display: none;';
       }
       $this->articulos_ = $this->form_vert_form_NC_RP[$sc_seq_vert]['articulos_']; 
       $articulos_ = $this->articulos_; 
       $sStyleHidden_articulos_ = '';
       if (isset($sCheckRead_articulos_))
       {
           unset($sCheckRead_articulos_);
       }
       if (isset($this->nmgp_cmp_readonly['articulos_']))
       {
           $sCheckRead_articulos_ = $this->nmgp_cmp_readonly['articulos_'];
       }
       if (isset($this->nmgp_cmp_hidden['articulos_']) && $this->nmgp_cmp_hidden['articulos_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['articulos_']);
           $sStyleHidden_articulos_ = 'display: none;';
       }
       $bTestReadOnly_articulos_ = true;
       $sStyleReadLab_articulos_ = 'display: none;';
       $sStyleReadInp_articulos_ = '';
       if (isset($this->nmgp_cmp_readonly['articulos_']) && $this->nmgp_cmp_readonly['articulos_'] == 'on')
       {
           $bTestReadOnly_articulos_ = false;
           unset($this->nmgp_cmp_readonly['articulos_']);
           $sStyleReadLab_articulos_ = '';
           $sStyleReadInp_articulos_ = 'display: none;';
       }
       $this->factura_ = $this->form_vert_form_NC_RP[$sc_seq_vert]['factura_']; 
       $factura_ = $this->factura_; 
       $sStyleHidden_factura_ = '';
       if (isset($sCheckRead_factura_))
       {
           unset($sCheckRead_factura_);
       }
       if (isset($this->nmgp_cmp_readonly['factura_']))
       {
           $sCheckRead_factura_ = $this->nmgp_cmp_readonly['factura_'];
       }
       if (isset($this->nmgp_cmp_hidden['factura_']) && $this->nmgp_cmp_hidden['factura_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['factura_']);
           $sStyleHidden_factura_ = 'display: none;';
       }
       $bTestReadOnly_factura_ = true;
       $sStyleReadLab_factura_ = 'display: none;';
       $sStyleReadInp_factura_ = '';
       if (isset($this->nmgp_cmp_readonly['factura_']) && $this->nmgp_cmp_readonly['factura_'] == 'on')
       {
           $bTestReadOnly_factura_ = false;
           unset($this->nmgp_cmp_readonly['factura_']);
           $sStyleReadLab_factura_ = '';
           $sStyleReadInp_factura_ = 'display: none;';
       }
       $this->cantidad_ = $this->form_vert_form_NC_RP[$sc_seq_vert]['cantidad_']; 
       $cantidad_ = $this->cantidad_; 
       $sStyleHidden_cantidad_ = '';
       if (isset($sCheckRead_cantidad_))
       {
           unset($sCheckRead_cantidad_);
       }
       if (isset($this->nmgp_cmp_readonly['cantidad_']))
       {
           $sCheckRead_cantidad_ = $this->nmgp_cmp_readonly['cantidad_'];
       }
       if (isset($this->nmgp_cmp_hidden['cantidad_']) && $this->nmgp_cmp_hidden['cantidad_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['cantidad_']);
           $sStyleHidden_cantidad_ = 'display: none;';
       }
       $bTestReadOnly_cantidad_ = true;
       $sStyleReadLab_cantidad_ = 'display: none;';
       $sStyleReadInp_cantidad_ = '';
       if (isset($this->nmgp_cmp_readonly['cantidad_']) && $this->nmgp_cmp_readonly['cantidad_'] == 'on')
       {
           $bTestReadOnly_cantidad_ = false;
           unset($this->nmgp_cmp_readonly['cantidad_']);
           $sStyleReadLab_cantidad_ = '';
           $sStyleReadInp_cantidad_ = 'display: none;';
       }
       $this->vr_unit_ = $this->form_vert_form_NC_RP[$sc_seq_vert]['vr_unit_']; 
       $vr_unit_ = $this->vr_unit_; 
       if (!isset($this->nmgp_cmp_hidden['vr_unit_']))
       {
           $this->nmgp_cmp_hidden['vr_unit_'] = 'off';
       }
       $sStyleHidden_vr_unit_ = '';
       if (isset($sCheckRead_vr_unit_))
       {
           unset($sCheckRead_vr_unit_);
       }
       if (isset($this->nmgp_cmp_readonly['vr_unit_']))
       {
           $sCheckRead_vr_unit_ = $this->nmgp_cmp_readonly['vr_unit_'];
       }
       if (isset($this->nmgp_cmp_hidden['vr_unit_']) && $this->nmgp_cmp_hidden['vr_unit_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['vr_unit_']);
           $sStyleHidden_vr_unit_ = 'display: none;';
       }
       $bTestReadOnly_vr_unit_ = true;
       $sStyleReadLab_vr_unit_ = 'display: none;';
       $sStyleReadInp_vr_unit_ = '';
       if (isset($this->nmgp_cmp_readonly['vr_unit_']) && $this->nmgp_cmp_readonly['vr_unit_'] == 'on')
       {
           $bTestReadOnly_vr_unit_ = false;
           unset($this->nmgp_cmp_readonly['vr_unit_']);
           $sStyleReadLab_vr_unit_ = '';
           $sStyleReadInp_vr_unit_ = 'display: none;';
       }
       $this->vt_total_ = $this->form_vert_form_NC_RP[$sc_seq_vert]['vt_total_']; 
       $vt_total_ = $this->vt_total_; 
       if (!isset($this->nmgp_cmp_hidden['vt_total_']))
       {
           $this->nmgp_cmp_hidden['vt_total_'] = 'off';
       }
       $sStyleHidden_vt_total_ = '';
       if (isset($sCheckRead_vt_total_))
       {
           unset($sCheckRead_vt_total_);
       }
       if (isset($this->nmgp_cmp_readonly['vt_total_']))
       {
           $sCheckRead_vt_total_ = $this->nmgp_cmp_readonly['vt_total_'];
       }
       if (isset($this->nmgp_cmp_hidden['vt_total_']) && $this->nmgp_cmp_hidden['vt_total_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['vt_total_']);
           $sStyleHidden_vt_total_ = 'display: none;';
       }
       $bTestReadOnly_vt_total_ = true;
       $sStyleReadLab_vt_total_ = 'display: none;';
       $sStyleReadInp_vt_total_ = '';
       if (isset($this->nmgp_cmp_readonly['vt_total_']) && $this->nmgp_cmp_readonly['vt_total_'] == 'on')
       {
           $bTestReadOnly_vt_total_ = false;
           unset($this->nmgp_cmp_readonly['vt_total_']);
           $sStyleReadLab_vt_total_ = '';
           $sStyleReadInp_vt_total_ = 'display: none;';
       }
       $this->usuario_ = $this->form_vert_form_NC_RP[$sc_seq_vert]['usuario_']; 
       $usuario_ = $this->usuario_; 
       if (!isset($this->nmgp_cmp_hidden['usuario_']))
       {
           $this->nmgp_cmp_hidden['usuario_'] = 'off';
       }
       $sStyleHidden_usuario_ = '';
       if (isset($sCheckRead_usuario_))
       {
           unset($sCheckRead_usuario_);
       }
       if (isset($this->nmgp_cmp_readonly['usuario_']))
       {
           $sCheckRead_usuario_ = $this->nmgp_cmp_readonly['usuario_'];
       }
       if (isset($this->nmgp_cmp_hidden['usuario_']) && $this->nmgp_cmp_hidden['usuario_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['usuario_']);
           $sStyleHidden_usuario_ = 'display: none;';
       }
       $bTestReadOnly_usuario_ = true;
       $sStyleReadLab_usuario_ = 'display: none;';
       $sStyleReadInp_usuario_ = '';
       if (isset($this->nmgp_cmp_readonly['usuario_']) && $this->nmgp_cmp_readonly['usuario_'] == 'on')
       {
           $bTestReadOnly_usuario_ = false;
           unset($this->nmgp_cmp_readonly['usuario_']);
           $sStyleReadLab_usuario_ = '';
           $sStyleReadInp_usuario_ = 'display: none;';
       }
       $this->idmov_ = $this->form_vert_form_NC_RP[$sc_seq_vert]['idmov_']; 
       $idmov_ = $this->idmov_; 
       if (!isset($this->nmgp_cmp_hidden['idmov_']))
       {
           $this->nmgp_cmp_hidden['idmov_'] = 'off';
       }
       $sStyleHidden_idmov_ = '';
       if (isset($sCheckRead_idmov_))
       {
           unset($sCheckRead_idmov_);
       }
       if (isset($this->nmgp_cmp_readonly['idmov_']))
       {
           $sCheckRead_idmov_ = $this->nmgp_cmp_readonly['idmov_'];
       }
       if (isset($this->nmgp_cmp_hidden['idmov_']) && $this->nmgp_cmp_hidden['idmov_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['idmov_']);
           $sStyleHidden_idmov_ = 'display: none;';
       }
       $bTestReadOnly_idmov_ = true;
       $sStyleReadLab_idmov_ = 'display: none;';
       $sStyleReadInp_idmov_ = '';
       if (isset($this->nmgp_cmp_readonly['idmov_']) && $this->nmgp_cmp_readonly['idmov_'] == 'on')
       {
           $bTestReadOnly_idmov_ = false;
           unset($this->nmgp_cmp_readonly['idmov_']);
           $sStyleReadLab_idmov_ = '';
           $sStyleReadInp_idmov_ = 'display: none;';
       }
       $this->tipo_mov_ = $this->form_vert_form_NC_RP[$sc_seq_vert]['tipo_mov_']; 
       $tipo_mov_ = $this->tipo_mov_; 
       if (!isset($this->nmgp_cmp_hidden['tipo_mov_']))
       {
           $this->nmgp_cmp_hidden['tipo_mov_'] = 'off';
       }
       $sStyleHidden_tipo_mov_ = '';
       if (isset($sCheckRead_tipo_mov_))
       {
           unset($sCheckRead_tipo_mov_);
       }
       if (isset($this->nmgp_cmp_readonly['tipo_mov_']))
       {
           $sCheckRead_tipo_mov_ = $this->nmgp_cmp_readonly['tipo_mov_'];
       }
       if (isset($this->nmgp_cmp_hidden['tipo_mov_']) && $this->nmgp_cmp_hidden['tipo_mov_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['tipo_mov_']);
           $sStyleHidden_tipo_mov_ = 'display: none;';
       }
       $bTestReadOnly_tipo_mov_ = true;
       $sStyleReadLab_tipo_mov_ = 'display: none;';
       $sStyleReadInp_tipo_mov_ = '';
       if (isset($this->nmgp_cmp_readonly['tipo_mov_']) && $this->nmgp_cmp_readonly['tipo_mov_'] == 'on')
       {
           $bTestReadOnly_tipo_mov_ = false;
           unset($this->nmgp_cmp_readonly['tipo_mov_']);
           $sStyleReadLab_tipo_mov_ = '';
           $sStyleReadInp_tipo_mov_ = 'display: none;';
       }
       $this->mala_calidad_ = $this->form_vert_form_NC_RP[$sc_seq_vert]['mala_calidad_']; 
       $mala_calidad_ = $this->mala_calidad_; 
       if (!isset($this->nmgp_cmp_hidden['mala_calidad_']))
       {
           $this->nmgp_cmp_hidden['mala_calidad_'] = 'off';
       }
       $sStyleHidden_mala_calidad_ = '';
       if (isset($sCheckRead_mala_calidad_))
       {
           unset($sCheckRead_mala_calidad_);
       }
       if (isset($this->nmgp_cmp_readonly['mala_calidad_']))
       {
           $sCheckRead_mala_calidad_ = $this->nmgp_cmp_readonly['mala_calidad_'];
       }
       if (isset($this->nmgp_cmp_hidden['mala_calidad_']) && $this->nmgp_cmp_hidden['mala_calidad_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['mala_calidad_']);
           $sStyleHidden_mala_calidad_ = 'display: none;';
       }
       $bTestReadOnly_mala_calidad_ = true;
       $sStyleReadLab_mala_calidad_ = 'display: none;';
       $sStyleReadInp_mala_calidad_ = '';
       if (isset($this->nmgp_cmp_readonly['mala_calidad_']) && $this->nmgp_cmp_readonly['mala_calidad_'] == 'on')
       {
           $bTestReadOnly_mala_calidad_ = false;
           unset($this->nmgp_cmp_readonly['mala_calidad_']);
           $sStyleReadLab_mala_calidad_ = '';
           $sStyleReadInp_mala_calidad_ = 'display: none;';
       }
       $this->tipo_contabilidad_ = $this->form_vert_form_NC_RP[$sc_seq_vert]['tipo_contabilidad_']; 
       $tipo_contabilidad_ = $this->tipo_contabilidad_; 
       if (!isset($this->nmgp_cmp_hidden['tipo_contabilidad_']))
       {
           $this->nmgp_cmp_hidden['tipo_contabilidad_'] = 'off';
       }
       $sStyleHidden_tipo_contabilidad_ = '';
       if (isset($sCheckRead_tipo_contabilidad_))
       {
           unset($sCheckRead_tipo_contabilidad_);
       }
       if (isset($this->nmgp_cmp_readonly['tipo_contabilidad_']))
       {
           $sCheckRead_tipo_contabilidad_ = $this->nmgp_cmp_readonly['tipo_contabilidad_'];
       }
       if (isset($this->nmgp_cmp_hidden['tipo_contabilidad_']) && $this->nmgp_cmp_hidden['tipo_contabilidad_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['tipo_contabilidad_']);
           $sStyleHidden_tipo_contabilidad_ = 'display: none;';
       }
       $bTestReadOnly_tipo_contabilidad_ = true;
       $sStyleReadLab_tipo_contabilidad_ = 'display: none;';
       $sStyleReadInp_tipo_contabilidad_ = '';
       if (isset($this->nmgp_cmp_readonly['tipo_contabilidad_']) && $this->nmgp_cmp_readonly['tipo_contabilidad_'] == 'on')
       {
           $bTestReadOnly_tipo_contabilidad_ = false;
           unset($this->nmgp_cmp_readonly['tipo_contabilidad_']);
           $sStyleReadLab_tipo_contabilidad_ = '';
           $sStyleReadInp_tipo_contabilidad_ = 'display: none;';
       }
       $this->obs_ = $this->form_vert_form_NC_RP[$sc_seq_vert]['obs_']; 
       $obs_ = $this->obs_; 
       $obs__tmp = str_replace(array('\r\n', '\n\r', '\n', '\r'), array("\r\n", "\n\r", "\n", "\r"), $obs_);
       $obs__val = nl2br($obs__tmp);
       if (!isset($this->nmgp_cmp_hidden['obs_']))
       {
           $this->nmgp_cmp_hidden['obs_'] = 'off';
       }
       $sStyleHidden_obs_ = '';
       if (isset($sCheckRead_obs_))
       {
           unset($sCheckRead_obs_);
       }
       if (isset($this->nmgp_cmp_readonly['obs_']))
       {
           $sCheckRead_obs_ = $this->nmgp_cmp_readonly['obs_'];
       }
       if (isset($this->nmgp_cmp_hidden['obs_']) && $this->nmgp_cmp_hidden['obs_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['obs_']);
           $sStyleHidden_obs_ = 'display: none;';
       }
       $bTestReadOnly_obs_ = true;
       $sStyleReadLab_obs_ = 'display: none;';
       $sStyleReadInp_obs_ = '';
       if (isset($this->nmgp_cmp_readonly['obs_']) && $this->nmgp_cmp_readonly['obs_'] == 'on')
       {
           $bTestReadOnly_obs_ = false;
           unset($this->nmgp_cmp_readonly['obs_']);
           $sStyleReadLab_obs_ = '';
           $sStyleReadInp_obs_ = 'display: none;';
       }
       $this->ubicacion_centro_costo_ = $this->form_vert_form_NC_RP[$sc_seq_vert]['ubicacion_centro_costo_']; 
       $ubicacion_centro_costo_ = $this->ubicacion_centro_costo_; 
       if (!isset($this->nmgp_cmp_hidden['ubicacion_centro_costo_']))
       {
           $this->nmgp_cmp_hidden['ubicacion_centro_costo_'] = 'off';
       }
       $sStyleHidden_ubicacion_centro_costo_ = '';
       if (isset($sCheckRead_ubicacion_centro_costo_))
       {
           unset($sCheckRead_ubicacion_centro_costo_);
       }
       if (isset($this->nmgp_cmp_readonly['ubicacion_centro_costo_']))
       {
           $sCheckRead_ubicacion_centro_costo_ = $this->nmgp_cmp_readonly['ubicacion_centro_costo_'];
       }
       if (isset($this->nmgp_cmp_hidden['ubicacion_centro_costo_']) && $this->nmgp_cmp_hidden['ubicacion_centro_costo_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['ubicacion_centro_costo_']);
           $sStyleHidden_ubicacion_centro_costo_ = 'display: none;';
       }
       $bTestReadOnly_ubicacion_centro_costo_ = true;
       $sStyleReadLab_ubicacion_centro_costo_ = 'display: none;';
       $sStyleReadInp_ubicacion_centro_costo_ = '';
       if (isset($this->nmgp_cmp_readonly['ubicacion_centro_costo_']) && $this->nmgp_cmp_readonly['ubicacion_centro_costo_'] == 'on')
       {
           $bTestReadOnly_ubicacion_centro_costo_ = false;
           unset($this->nmgp_cmp_readonly['ubicacion_centro_costo_']);
           $sStyleReadLab_ubicacion_centro_costo_ = '';
           $sStyleReadInp_ubicacion_centro_costo_ = 'display: none;';
       }
       $this->cantidad_reconocida_ = $this->form_vert_form_NC_RP[$sc_seq_vert]['cantidad_reconocida_']; 
       $cantidad_reconocida_ = $this->cantidad_reconocida_; 
       $sStyleHidden_cantidad_reconocida_ = '';
       if (isset($sCheckRead_cantidad_reconocida_))
       {
           unset($sCheckRead_cantidad_reconocida_);
       }
       if (isset($this->nmgp_cmp_readonly['cantidad_reconocida_']))
       {
           $sCheckRead_cantidad_reconocida_ = $this->nmgp_cmp_readonly['cantidad_reconocida_'];
       }
       if (isset($this->nmgp_cmp_hidden['cantidad_reconocida_']) && $this->nmgp_cmp_hidden['cantidad_reconocida_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['cantidad_reconocida_']);
           $sStyleHidden_cantidad_reconocida_ = 'display: none;';
       }
       $bTestReadOnly_cantidad_reconocida_ = true;
       $sStyleReadLab_cantidad_reconocida_ = 'display: none;';
       $sStyleReadInp_cantidad_reconocida_ = '';
       if (isset($this->nmgp_cmp_readonly['cantidad_reconocida_']) && $this->nmgp_cmp_readonly['cantidad_reconocida_'] == 'on')
       {
           $bTestReadOnly_cantidad_reconocida_ = false;
           unset($this->nmgp_cmp_readonly['cantidad_reconocida_']);
           $sStyleReadLab_cantidad_reconocida_ = '';
           $sStyleReadInp_cantidad_reconocida_ = 'display: none;';
       }
       $this->vlr_reconocido_unitario_ = $this->form_vert_form_NC_RP[$sc_seq_vert]['vlr_reconocido_unitario_']; 
       $vlr_reconocido_unitario_ = $this->vlr_reconocido_unitario_; 
       $sStyleHidden_vlr_reconocido_unitario_ = '';
       if (isset($sCheckRead_vlr_reconocido_unitario_))
       {
           unset($sCheckRead_vlr_reconocido_unitario_);
       }
       if (isset($this->nmgp_cmp_readonly['vlr_reconocido_unitario_']))
       {
           $sCheckRead_vlr_reconocido_unitario_ = $this->nmgp_cmp_readonly['vlr_reconocido_unitario_'];
       }
       if (isset($this->nmgp_cmp_hidden['vlr_reconocido_unitario_']) && $this->nmgp_cmp_hidden['vlr_reconocido_unitario_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['vlr_reconocido_unitario_']);
           $sStyleHidden_vlr_reconocido_unitario_ = 'display: none;';
       }
       $bTestReadOnly_vlr_reconocido_unitario_ = true;
       $sStyleReadLab_vlr_reconocido_unitario_ = 'display: none;';
       $sStyleReadInp_vlr_reconocido_unitario_ = '';
       if (isset($this->nmgp_cmp_readonly['vlr_reconocido_unitario_']) && $this->nmgp_cmp_readonly['vlr_reconocido_unitario_'] == 'on')
       {
           $bTestReadOnly_vlr_reconocido_unitario_ = false;
           unset($this->nmgp_cmp_readonly['vlr_reconocido_unitario_']);
           $sStyleReadLab_vlr_reconocido_unitario_ = '';
           $sStyleReadInp_vlr_reconocido_unitario_ = 'display: none;';
       }
       $this->vlr_total_reconocido_ = $this->form_vert_form_NC_RP[$sc_seq_vert]['vlr_total_reconocido_']; 
       $vlr_total_reconocido_ = $this->vlr_total_reconocido_; 
       $sStyleHidden_vlr_total_reconocido_ = '';
       if (isset($sCheckRead_vlr_total_reconocido_))
       {
           unset($sCheckRead_vlr_total_reconocido_);
       }
       if (isset($this->nmgp_cmp_readonly['vlr_total_reconocido_']))
       {
           $sCheckRead_vlr_total_reconocido_ = $this->nmgp_cmp_readonly['vlr_total_reconocido_'];
       }
       if (isset($this->nmgp_cmp_hidden['vlr_total_reconocido_']) && $this->nmgp_cmp_hidden['vlr_total_reconocido_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['vlr_total_reconocido_']);
           $sStyleHidden_vlr_total_reconocido_ = 'display: none;';
       }
       $bTestReadOnly_vlr_total_reconocido_ = true;
       $sStyleReadLab_vlr_total_reconocido_ = 'display: none;';
       $sStyleReadInp_vlr_total_reconocido_ = '';
       if (isset($this->nmgp_cmp_readonly['vlr_total_reconocido_']) && $this->nmgp_cmp_readonly['vlr_total_reconocido_'] == 'on')
       {
           $bTestReadOnly_vlr_total_reconocido_ = false;
           unset($this->nmgp_cmp_readonly['vlr_total_reconocido_']);
           $sStyleReadLab_vlr_total_reconocido_ = '';
           $sStyleReadInp_vlr_total_reconocido_ = 'display: none;';
       }
       $this->cantidad_rechazada_ = $this->form_vert_form_NC_RP[$sc_seq_vert]['cantidad_rechazada_']; 
       $cantidad_rechazada_ = $this->cantidad_rechazada_; 
       $sStyleHidden_cantidad_rechazada_ = '';
       if (isset($sCheckRead_cantidad_rechazada_))
       {
           unset($sCheckRead_cantidad_rechazada_);
       }
       if (isset($this->nmgp_cmp_readonly['cantidad_rechazada_']))
       {
           $sCheckRead_cantidad_rechazada_ = $this->nmgp_cmp_readonly['cantidad_rechazada_'];
       }
       if (isset($this->nmgp_cmp_hidden['cantidad_rechazada_']) && $this->nmgp_cmp_hidden['cantidad_rechazada_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['cantidad_rechazada_']);
           $sStyleHidden_cantidad_rechazada_ = 'display: none;';
       }
       $bTestReadOnly_cantidad_rechazada_ = true;
       $sStyleReadLab_cantidad_rechazada_ = 'display: none;';
       $sStyleReadInp_cantidad_rechazada_ = '';
       if (isset($this->nmgp_cmp_readonly['cantidad_rechazada_']) && $this->nmgp_cmp_readonly['cantidad_rechazada_'] == 'on')
       {
           $bTestReadOnly_cantidad_rechazada_ = false;
           unset($this->nmgp_cmp_readonly['cantidad_rechazada_']);
           $sStyleReadLab_cantidad_rechazada_ = '';
           $sStyleReadInp_cantidad_rechazada_ = 'display: none;';
       }
       $this->cantidad_perdida_ = $this->form_vert_form_NC_RP[$sc_seq_vert]['cantidad_perdida_']; 
       $cantidad_perdida_ = $this->cantidad_perdida_; 
       $sStyleHidden_cantidad_perdida_ = '';
       if (isset($sCheckRead_cantidad_perdida_))
       {
           unset($sCheckRead_cantidad_perdida_);
       }
       if (isset($this->nmgp_cmp_readonly['cantidad_perdida_']))
       {
           $sCheckRead_cantidad_perdida_ = $this->nmgp_cmp_readonly['cantidad_perdida_'];
       }
       if (isset($this->nmgp_cmp_hidden['cantidad_perdida_']) && $this->nmgp_cmp_hidden['cantidad_perdida_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['cantidad_perdida_']);
           $sStyleHidden_cantidad_perdida_ = 'display: none;';
       }
       $bTestReadOnly_cantidad_perdida_ = true;
       $sStyleReadLab_cantidad_perdida_ = 'display: none;';
       $sStyleReadInp_cantidad_perdida_ = '';
       if (isset($this->nmgp_cmp_readonly['cantidad_perdida_']) && $this->nmgp_cmp_readonly['cantidad_perdida_'] == 'on')
       {
           $bTestReadOnly_cantidad_perdida_ = false;
           unset($this->nmgp_cmp_readonly['cantidad_perdida_']);
           $sStyleReadLab_cantidad_perdida_ = '';
           $sStyleReadInp_cantidad_perdida_ = 'display: none;';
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
<?php echo nmButtonOutput($this->arr_buttons, "bmd_novo", "do_ajax_form_NC_RP_add_new_line(" . $sc_seq_vert . ")", "do_ajax_form_NC_RP_add_new_line(" . $sc_seq_vert . ")", "sc_new_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php }?>
<?php
  $Style_add_line = (!$Line_Add) ? "display: none" : "";
?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_cancelar", "do_ajax_form_NC_RP_cancel_insert(" . $sc_seq_vert . ")", "do_ajax_form_NC_RP_cancel_insert(" . $sc_seq_vert . ")", "sc_canceli_line_" . $sc_seq_vert . "", "", "", "" . $Style_add_line . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_cancelar", "do_ajax_form_NC_RP_cancel_update(" . $sc_seq_vert . ")", "do_ajax_form_NC_RP_cancel_update(" . $sc_seq_vert . ")", "sc_cancelu_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 </TD>
   <?php }?>
   <?php if (isset($this->nmgp_cmp_hidden['fecha_']) && $this->nmgp_cmp_hidden['fecha_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fecha_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($fecha_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_fecha__line" id="hidden_field_data_fecha_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_fecha_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_fecha__line" style="vertical-align: top;padding: 0px"><input type="hidden" name="fecha_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($fecha_); ?>"><span id="id_ajax_label_fecha_<?php echo $sc_seq_vert; ?>"><?php echo nl2br($fecha_); ?></span>
<?php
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fecha_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>
<?php
   $this->fecha_ = $old_dt_fecha_;
?>

   <?php if (isset($this->nmgp_cmp_hidden['centro_costo_']) && $this->nmgp_cmp_hidden['centro_costo_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="centro_costo_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($this->centro_costo_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_centro_costo__line" id="hidden_field_data_centro_costo_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_centro_costo_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_centro_costo__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_centro_costo_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["centro_costo_"]) &&  $this->nmgp_cmp_readonly["centro_costo_"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['Lookup_centro_costo_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['Lookup_centro_costo_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['Lookup_centro_costo_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['Lookup_centro_costo_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['Lookup_centro_costo_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['Lookup_centro_costo_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['Lookup_centro_costo_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['Lookup_centro_costo_'] = array(); 
    }

   $old_value_fecha_ = $this->fecha_;
   $old_value_fecha__hora = $this->fecha__hora;
   $old_value_articulos_ = $this->articulos_;
   $old_value_cantidad_ = $this->cantidad_;
   $old_value_vr_unit_ = $this->vr_unit_;
   $old_value_vt_total_ = $this->vt_total_;
   $old_value_idmov_ = $this->idmov_;
   $old_value_tipo_mov_ = $this->tipo_mov_;
   $old_value_mala_calidad_ = $this->mala_calidad_;
   $old_value_tipo_contabilidad_ = $this->tipo_contabilidad_;
   $old_value_cantidad_reconocida_ = $this->cantidad_reconocida_;
   $old_value_vlr_reconocido_unitario_ = $this->vlr_reconocido_unitario_;
   $old_value_vlr_total_reconocido_ = $this->vlr_total_reconocido_;
   $old_value_cantidad_rechazada_ = $this->cantidad_rechazada_;
   $old_value_cantidad_perdida_ = $this->cantidad_perdida_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_ = $this->fecha_;
   $unformatted_value_fecha__hora = $this->fecha__hora;
   $unformatted_value_articulos_ = $this->articulos_;
   $unformatted_value_cantidad_ = $this->cantidad_;
   $unformatted_value_vr_unit_ = $this->vr_unit_;
   $unformatted_value_vt_total_ = $this->vt_total_;
   $unformatted_value_idmov_ = $this->idmov_;
   $unformatted_value_tipo_mov_ = $this->tipo_mov_;
   $unformatted_value_mala_calidad_ = $this->mala_calidad_;
   $unformatted_value_tipo_contabilidad_ = $this->tipo_contabilidad_;
   $unformatted_value_cantidad_reconocida_ = $this->cantidad_reconocida_;
   $unformatted_value_vlr_reconocido_unitario_ = $this->vlr_reconocido_unitario_;
   $unformatted_value_vlr_total_reconocido_ = $this->vlr_total_reconocido_;
   $unformatted_value_cantidad_rechazada_ = $this->cantidad_rechazada_;
   $unformatted_value_cantidad_perdida_ = $this->cantidad_perdida_;

   $nm_comando = "SELECT codigoempresa, razonsocial  FROM centrocostos  ORDER BY razonsocial";

   $this->fecha_ = $old_value_fecha_;
   $this->fecha__hora = $old_value_fecha__hora;
   $this->articulos_ = $old_value_articulos_;
   $this->cantidad_ = $old_value_cantidad_;
   $this->vr_unit_ = $old_value_vr_unit_;
   $this->vt_total_ = $old_value_vt_total_;
   $this->idmov_ = $old_value_idmov_;
   $this->tipo_mov_ = $old_value_tipo_mov_;
   $this->mala_calidad_ = $old_value_mala_calidad_;
   $this->tipo_contabilidad_ = $old_value_tipo_contabilidad_;
   $this->cantidad_reconocida_ = $old_value_cantidad_reconocida_;
   $this->vlr_reconocido_unitario_ = $old_value_vlr_reconocido_unitario_;
   $this->vlr_total_reconocido_ = $old_value_vlr_total_reconocido_;
   $this->cantidad_rechazada_ = $old_value_cantidad_rechazada_;
   $this->cantidad_perdida_ = $old_value_cantidad_perdida_;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['Lookup_centro_costo_'][] = $rs->fields[0];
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
   $centro_costo__look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->centro_costo__1))
          {
              foreach ($this->centro_costo__1 as $tmp_centro_costo_)
              {
                  if (trim($tmp_centro_costo_) === trim($cadaselect[1])) { $centro_costo__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->centro_costo_) === trim($cadaselect[1])) { $centro_costo__look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="centro_costo_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($centro_costo_) . "\">" . $centro_costo__look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_centro_costo_();
   $x = 0 ; 
   $centro_costo__look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->centro_costo__1))
          {
              foreach ($this->centro_costo__1 as $tmp_centro_costo_)
              {
                  if (trim($tmp_centro_costo_) === trim($cadaselect[1])) { $centro_costo__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->centro_costo_) === trim($cadaselect[1])) { $centro_costo__look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($centro_costo__look))
          {
              $centro_costo__look = $this->centro_costo_;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_centro_costo_" . $sc_seq_vert . "\" class=\"css_centro_costo__line\" style=\"" .  $sStyleReadLab_centro_costo_ . "\">" . $this->form_encode_input($centro_costo__look) . "</span><span id=\"id_read_off_centro_costo_" . $sc_seq_vert . "\" style=\"" . $sStyleReadInp_centro_costo_ . "\">";
   echo " <span id=\"idAjaxSelect_centro_costo_" .  $sc_seq_vert . "\"><select class=\"sc-js-input scFormObjectOddMult css_centro_costo__obj\" style=\"\" id=\"id_sc_field_centro_costo_" . $sc_seq_vert . "\" name=\"centro_costo_" . $sc_seq_vert . "\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->centro_costo_) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->centro_costo_)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_centro_costo_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_centro_costo_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['articulos_']) && $this->nmgp_cmp_hidden['articulos_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="articulos_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($articulos_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_articulos__line" id="hidden_field_data_articulos_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_articulos_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_articulos__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_articulos_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["articulos_"]) &&  $this->nmgp_cmp_readonly["articulos_"] == "on") { 

 ?>
<input type="hidden" name="articulos_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($articulos_) . "\">" . $articulos_ . ""; ?>
<?php } else { ?>

<?php
$aRecData['articulos_'] = $this->articulos_;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['Lookup_articulos_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['Lookup_articulos_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['Lookup_articulos_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['Lookup_articulos_'] = array(); 
    }

   $old_value_fecha_ = $this->fecha_;
   $old_value_fecha__hora = $this->fecha__hora;
   $old_value_articulos_ = $this->articulos_;
   $old_value_cantidad_ = $this->cantidad_;
   $old_value_vr_unit_ = $this->vr_unit_;
   $old_value_vt_total_ = $this->vt_total_;
   $old_value_idmov_ = $this->idmov_;
   $old_value_tipo_mov_ = $this->tipo_mov_;
   $old_value_mala_calidad_ = $this->mala_calidad_;
   $old_value_tipo_contabilidad_ = $this->tipo_contabilidad_;
   $old_value_cantidad_reconocida_ = $this->cantidad_reconocida_;
   $old_value_vlr_reconocido_unitario_ = $this->vlr_reconocido_unitario_;
   $old_value_vlr_total_reconocido_ = $this->vlr_total_reconocido_;
   $old_value_cantidad_rechazada_ = $this->cantidad_rechazada_;
   $old_value_cantidad_perdida_ = $this->cantidad_perdida_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->articulos_ = $aRecData['articulos_'];
   $this->nm_clear_val("articulos_");
   $aRecData['articulos_'] = $this->articulos_;

   $unformatted_value_fecha_ = $this->fecha_;
   $unformatted_value_fecha__hora = $this->fecha__hora;
   $unformatted_value_articulos_ = $this->articulos_;
   $unformatted_value_cantidad_ = $this->cantidad_;
   $unformatted_value_vr_unit_ = $this->vr_unit_;
   $unformatted_value_vt_total_ = $this->vt_total_;
   $unformatted_value_idmov_ = $this->idmov_;
   $unformatted_value_tipo_mov_ = $this->tipo_mov_;
   $unformatted_value_mala_calidad_ = $this->mala_calidad_;
   $unformatted_value_tipo_contabilidad_ = $this->tipo_contabilidad_;
   $unformatted_value_cantidad_reconocida_ = $this->cantidad_reconocida_;
   $unformatted_value_vlr_reconocido_unitario_ = $this->vlr_reconocido_unitario_;
   $unformatted_value_vlr_total_reconocido_ = $this->vlr_total_reconocido_;
   $unformatted_value_cantidad_rechazada_ = $this->cantidad_rechazada_;
   $unformatted_value_cantidad_perdida_ = $this->cantidad_perdida_;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter + ' ' + nombre FROM articulo WHERE (centrocost='" . $_SESSION['usr_empresa'] . "') AND idarticulo = " . $aRecData['articulos_'] . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT idarticulo, concat(referencia_anter,' ', nombre) FROM articulo WHERE (centrocost='" . $_SESSION['usr_empresa'] . "') AND idarticulo = " . $aRecData['articulos_'] . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter&' '&nombre FROM articulo WHERE (centrocost='" . $_SESSION['usr_empresa'] . "') AND idarticulo = " . $aRecData['articulos_'] . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' '||nombre FROM articulo WHERE (centrocost='" . $_SESSION['usr_empresa'] . "') AND idarticulo = " . $aRecData['articulos_'] . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT idarticulo, convert(char,referencia_anter) + ' ' + nombre FROM articulo WHERE (centrocost='" . $_SESSION['usr_empresa'] . "') AND idarticulo = " . $aRecData['articulos_'] . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT idarticulo, char(referencia_anter)||' '||nombre FROM articulo WHERE (centrocost='" . $_SESSION['usr_empresa'] . "') AND idarticulo = " . $aRecData['articulos_'] . " ORDER BY referencia_anter, nombre";
   }
   else
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' '||nombre FROM articulo WHERE (centrocost='" . $_SESSION['usr_empresa'] . "') AND idarticulo = " . $aRecData['articulos_'] . " ORDER BY referencia_anter, nombre";
   }

   $this->fecha_ = $old_value_fecha_;
   $this->fecha__hora = $old_value_fecha__hora;
   $this->articulos_ = $old_value_articulos_;
   $this->cantidad_ = $old_value_cantidad_;
   $this->vr_unit_ = $old_value_vr_unit_;
   $this->vt_total_ = $old_value_vt_total_;
   $this->idmov_ = $old_value_idmov_;
   $this->tipo_mov_ = $old_value_tipo_mov_;
   $this->mala_calidad_ = $old_value_mala_calidad_;
   $this->tipo_contabilidad_ = $old_value_tipo_contabilidad_;
   $this->cantidad_reconocida_ = $old_value_cantidad_reconocida_;
   $this->vlr_reconocido_unitario_ = $old_value_vlr_reconocido_unitario_;
   $this->vlr_total_reconocido_ = $old_value_vlr_total_reconocido_;
   $this->cantidad_rechazada_ = $old_value_cantidad_rechazada_;
   $this->cantidad_perdida_ = $old_value_cantidad_perdida_;

   if ('' != $aRecData['articulos_'] && '' != $aRecData['articulos_'] && '' != $aRecData['articulos_'] && '' != $aRecData['articulos_'] && '' != $aRecData['articulos_'] && '' != $aRecData['articulos_'] && '' != $aRecData['articulos_'])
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['Lookup_articulos_'][] = $rs->fields[0];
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
$articulos__look = (isset($aLookup[0][$unformatted_value_articulos_])) ? $aLookup[0][$unformatted_value_articulos_] : $this->articulos_;
?>
<span id="id_read_on_articulos_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-articulos_<?php echo $sc_seq_vert ?> css_articulos__line" style="<?php echo $sStyleReadLab_articulos_; ?>"><?php echo str_replace("<", "&lt;", $articulos__look); ?></span><span id="id_read_off_articulos_<?php echo $sc_seq_vert ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_articulos_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_articulos__obj" style="display: none;" id="id_sc_field_articulos_<?php echo $sc_seq_vert ?>" type=text name="articulos_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($articulos_) ?>"
 size=11 style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['articulos_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['articulos_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['articulos_'] = $this->articulos_;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['Lookup_articulos_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['Lookup_articulos_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['Lookup_articulos_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['Lookup_articulos_'] = array(); 
    }

   $old_value_fecha_ = $this->fecha_;
   $old_value_fecha__hora = $this->fecha__hora;
   $old_value_articulos_ = $this->articulos_;
   $old_value_cantidad_ = $this->cantidad_;
   $old_value_vr_unit_ = $this->vr_unit_;
   $old_value_vt_total_ = $this->vt_total_;
   $old_value_idmov_ = $this->idmov_;
   $old_value_tipo_mov_ = $this->tipo_mov_;
   $old_value_mala_calidad_ = $this->mala_calidad_;
   $old_value_tipo_contabilidad_ = $this->tipo_contabilidad_;
   $old_value_cantidad_reconocida_ = $this->cantidad_reconocida_;
   $old_value_vlr_reconocido_unitario_ = $this->vlr_reconocido_unitario_;
   $old_value_vlr_total_reconocido_ = $this->vlr_total_reconocido_;
   $old_value_cantidad_rechazada_ = $this->cantidad_rechazada_;
   $old_value_cantidad_perdida_ = $this->cantidad_perdida_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->articulos_ = $aRecData['articulos_'];
   $this->nm_clear_val("articulos_");
   $aRecData['articulos_'] = $this->articulos_;

   $unformatted_value_fecha_ = $this->fecha_;
   $unformatted_value_fecha__hora = $this->fecha__hora;
   $unformatted_value_articulos_ = $this->articulos_;
   $unformatted_value_cantidad_ = $this->cantidad_;
   $unformatted_value_vr_unit_ = $this->vr_unit_;
   $unformatted_value_vt_total_ = $this->vt_total_;
   $unformatted_value_idmov_ = $this->idmov_;
   $unformatted_value_tipo_mov_ = $this->tipo_mov_;
   $unformatted_value_mala_calidad_ = $this->mala_calidad_;
   $unformatted_value_tipo_contabilidad_ = $this->tipo_contabilidad_;
   $unformatted_value_cantidad_reconocida_ = $this->cantidad_reconocida_;
   $unformatted_value_vlr_reconocido_unitario_ = $this->vlr_reconocido_unitario_;
   $unformatted_value_vlr_total_reconocido_ = $this->vlr_total_reconocido_;
   $unformatted_value_cantidad_rechazada_ = $this->cantidad_rechazada_;
   $unformatted_value_cantidad_perdida_ = $this->cantidad_perdida_;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter + ' ' + nombre FROM articulo WHERE (centrocost='" . $_SESSION['usr_empresa'] . "') AND idarticulo = " . $aRecData['articulos_'] . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT idarticulo, concat(referencia_anter,' ', nombre) FROM articulo WHERE (centrocost='" . $_SESSION['usr_empresa'] . "') AND idarticulo = " . $aRecData['articulos_'] . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter&' '&nombre FROM articulo WHERE (centrocost='" . $_SESSION['usr_empresa'] . "') AND idarticulo = " . $aRecData['articulos_'] . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' '||nombre FROM articulo WHERE (centrocost='" . $_SESSION['usr_empresa'] . "') AND idarticulo = " . $aRecData['articulos_'] . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT idarticulo, convert(char,referencia_anter) + ' ' + nombre FROM articulo WHERE (centrocost='" . $_SESSION['usr_empresa'] . "') AND idarticulo = " . $aRecData['articulos_'] . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT idarticulo, char(referencia_anter)||' '||nombre FROM articulo WHERE (centrocost='" . $_SESSION['usr_empresa'] . "') AND idarticulo = " . $aRecData['articulos_'] . " ORDER BY referencia_anter, nombre";
   }
   else
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' '||nombre FROM articulo WHERE (centrocost='" . $_SESSION['usr_empresa'] . "') AND idarticulo = " . $aRecData['articulos_'] . " ORDER BY referencia_anter, nombre";
   }

   $this->fecha_ = $old_value_fecha_;
   $this->fecha__hora = $old_value_fecha__hora;
   $this->articulos_ = $old_value_articulos_;
   $this->cantidad_ = $old_value_cantidad_;
   $this->vr_unit_ = $old_value_vr_unit_;
   $this->vt_total_ = $old_value_vt_total_;
   $this->idmov_ = $old_value_idmov_;
   $this->tipo_mov_ = $old_value_tipo_mov_;
   $this->mala_calidad_ = $old_value_mala_calidad_;
   $this->tipo_contabilidad_ = $old_value_tipo_contabilidad_;
   $this->cantidad_reconocida_ = $old_value_cantidad_reconocida_;
   $this->vlr_reconocido_unitario_ = $old_value_vlr_reconocido_unitario_;
   $this->vlr_total_reconocido_ = $old_value_vlr_total_reconocido_;
   $this->cantidad_rechazada_ = $old_value_cantidad_rechazada_;
   $this->cantidad_perdida_ = $old_value_cantidad_perdida_;

   if ('' != $aRecData['articulos_'] && '' != $aRecData['articulos_'] && '' != $aRecData['articulos_'] && '' != $aRecData['articulos_'] && '' != $aRecData['articulos_'] && '' != $aRecData['articulos_'] && '' != $aRecData['articulos_'])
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['Lookup_articulos_'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_articulos_])) ? $aLookup[0][$unformatted_value_articulos_] : '';
?>
<input type="text" id="id_ac_articulos_<?php echo $sc_seq_vert; ?>" name="articulos_<?php echo $sc_seq_vert; ?>_autocomp" class="scFormObjectOddMult sc-ui-autocomp-articulos_ css_articulos__obj" size="60" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['articulos_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['articulos_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_articulos_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_articulos_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['factura_']) && $this->nmgp_cmp_hidden['factura_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="factura_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($this->factura_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_factura__line" id="hidden_field_data_factura_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_factura_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_factura__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_factura_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["factura_"]) &&  $this->nmgp_cmp_readonly["factura_"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['Lookup_factura_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['Lookup_factura_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['Lookup_factura_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['Lookup_factura_'] = array(); 
}
if ($this->proveedor_ != "" && $this->centro_costo_ != "" && $this->articulos_ != "")
{ 
   $this->nm_clear_val("proveedor_");
   $this->nm_clear_val("centro_costo_");
   $this->nm_clear_val("articulos_");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['Lookup_factura_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['Lookup_factura_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['Lookup_factura_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['Lookup_factura_'] = array(); 
    }

   $old_value_fecha_ = $this->fecha_;
   $old_value_fecha__hora = $this->fecha__hora;
   $old_value_articulos_ = $this->articulos_;
   $old_value_cantidad_ = $this->cantidad_;
   $old_value_vr_unit_ = $this->vr_unit_;
   $old_value_vt_total_ = $this->vt_total_;
   $old_value_idmov_ = $this->idmov_;
   $old_value_tipo_mov_ = $this->tipo_mov_;
   $old_value_mala_calidad_ = $this->mala_calidad_;
   $old_value_tipo_contabilidad_ = $this->tipo_contabilidad_;
   $old_value_cantidad_reconocida_ = $this->cantidad_reconocida_;
   $old_value_vlr_reconocido_unitario_ = $this->vlr_reconocido_unitario_;
   $old_value_vlr_total_reconocido_ = $this->vlr_total_reconocido_;
   $old_value_cantidad_rechazada_ = $this->cantidad_rechazada_;
   $old_value_cantidad_perdida_ = $this->cantidad_perdida_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_ = $this->fecha_;
   $unformatted_value_fecha__hora = $this->fecha__hora;
   $unformatted_value_articulos_ = $this->articulos_;
   $unformatted_value_cantidad_ = $this->cantidad_;
   $unformatted_value_vr_unit_ = $this->vr_unit_;
   $unformatted_value_vt_total_ = $this->vt_total_;
   $unformatted_value_idmov_ = $this->idmov_;
   $unformatted_value_tipo_mov_ = $this->tipo_mov_;
   $unformatted_value_mala_calidad_ = $this->mala_calidad_;
   $unformatted_value_tipo_contabilidad_ = $this->tipo_contabilidad_;
   $unformatted_value_cantidad_reconocida_ = $this->cantidad_reconocida_;
   $unformatted_value_vlr_reconocido_unitario_ = $this->vlr_reconocido_unitario_;
   $unformatted_value_vlr_total_reconocido_ = $this->vlr_total_reconocido_;
   $unformatted_value_cantidad_rechazada_ = $this->cantidad_rechazada_;
   $unformatted_value_cantidad_perdida_ = $this->cantidad_perdida_;

   $nm_comando = "SELECT factura_proveedor,factura_proveedor  FROM _tmp_orden_compra  where proveedorid='$this->proveedor_' and ofsolicita = '$this->centro_costo_' and id IN (select idcausacion  from _tmp_detalle_orden_compra  where articulo ='$this->articulos_') ORDER BY factura_proveedor";

   $this->fecha_ = $old_value_fecha_;
   $this->fecha__hora = $old_value_fecha__hora;
   $this->articulos_ = $old_value_articulos_;
   $this->cantidad_ = $old_value_cantidad_;
   $this->vr_unit_ = $old_value_vr_unit_;
   $this->vt_total_ = $old_value_vt_total_;
   $this->idmov_ = $old_value_idmov_;
   $this->tipo_mov_ = $old_value_tipo_mov_;
   $this->mala_calidad_ = $old_value_mala_calidad_;
   $this->tipo_contabilidad_ = $old_value_tipo_contabilidad_;
   $this->cantidad_reconocida_ = $old_value_cantidad_reconocida_;
   $this->vlr_reconocido_unitario_ = $old_value_vlr_reconocido_unitario_;
   $this->vlr_total_reconocido_ = $old_value_vlr_total_reconocido_;
   $this->cantidad_rechazada_ = $old_value_cantidad_rechazada_;
   $this->cantidad_perdida_ = $old_value_cantidad_perdida_;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['Lookup_factura_'][] = $rs->fields[0];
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
} 
   $x = 0; 
   $factura__look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->factura__1))
          {
              foreach ($this->factura__1 as $tmp_factura_)
              {
                  if (trim($tmp_factura_) === trim($cadaselect[1])) { $factura__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->factura_) === trim($cadaselect[1])) { $factura__look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="factura_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($factura_) . "\">" . $factura__look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_factura_();
   $x = 0 ; 
   $factura__look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->factura__1))
          {
              foreach ($this->factura__1 as $tmp_factura_)
              {
                  if (trim($tmp_factura_) === trim($cadaselect[1])) { $factura__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->factura_) === trim($cadaselect[1])) { $factura__look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($factura__look))
          {
              $factura__look = $this->factura_;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_factura_" . $sc_seq_vert . "\" class=\"css_factura__line\" style=\"" .  $sStyleReadLab_factura_ . "\">" . $this->form_encode_input($factura__look) . "</span><span id=\"id_read_off_factura_" . $sc_seq_vert . "\" style=\"" . $sStyleReadInp_factura_ . "\">";
   echo " <span id=\"idAjaxSelect_factura_" .  $sc_seq_vert . "\"><select class=\"sc-js-input scFormObjectOddMult css_factura__obj\" style=\"\" id=\"id_sc_field_factura_" . $sc_seq_vert . "\" name=\"factura_" . $sc_seq_vert . "\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['Lookup_factura_'][] = ''; 
   echo "  <option value=\"\"></option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->factura_) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->factura_)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_factura_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_factura_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['cantidad_']) && $this->nmgp_cmp_hidden['cantidad_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cantidad_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cantidad_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_cantidad__line" id="hidden_field_data_cantidad_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_cantidad_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_cantidad__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_cantidad_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cantidad_"]) &&  $this->nmgp_cmp_readonly["cantidad_"] == "on") { 

 ?>
<input type="hidden" name="cantidad_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cantidad_) . "\">" . $cantidad_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_cantidad_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-cantidad_<?php echo $sc_seq_vert ?> css_cantidad__line" style="<?php echo $sStyleReadLab_cantidad_; ?>"><?php echo $this->form_encode_input($this->cantidad_); ?></span><span id="id_read_off_cantidad_<?php echo $sc_seq_vert ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cantidad_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_cantidad__obj" style="" id="id_sc_field_cantidad_<?php echo $sc_seq_vert ?>" type=text name="cantidad_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cantidad_) ?>"
 size=11 alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['cantidad_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cantidad_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cantidad_']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cantidad_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cantidad_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['vr_unit_']) && $this->nmgp_cmp_hidden['vr_unit_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="vr_unit_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($vr_unit_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_vr_unit__line" id="hidden_field_data_vr_unit_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_vr_unit_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_vr_unit__line" style="vertical-align: top;padding: 0px"><input type="hidden" name="vr_unit_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($vr_unit_); ?>"><span id="id_ajax_label_vr_unit_<?php echo $sc_seq_vert; ?>"><?php echo nl2br($vr_unit_); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_vr_unit_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_vr_unit_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['vt_total_']) && $this->nmgp_cmp_hidden['vt_total_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="vt_total_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($vt_total_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_vt_total__line" id="hidden_field_data_vt_total_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_vt_total_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_vt_total__line" style="vertical-align: top;padding: 0px"><input type="hidden" name="vt_total_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($vt_total_); ?>"><span id="id_ajax_label_vt_total_<?php echo $sc_seq_vert; ?>"><?php echo nl2br($vt_total_); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_vt_total_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_vt_total_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['usuario_']) && $this->nmgp_cmp_hidden['usuario_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="usuario_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($usuario_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_usuario__line" id="hidden_field_data_usuario_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_usuario_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_usuario__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_usuario_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["usuario_"]) &&  $this->nmgp_cmp_readonly["usuario_"] == "on") { 

 ?>
<input type="hidden" name="usuario_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($usuario_) . "\">" . $usuario_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_usuario_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-usuario_<?php echo $sc_seq_vert ?> css_usuario__line" style="<?php echo $sStyleReadLab_usuario_; ?>"><?php echo $this->form_encode_input($this->usuario_); ?></span><span id="id_read_off_usuario_<?php echo $sc_seq_vert ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_usuario_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_usuario__obj" style="" id="id_sc_field_usuario_<?php echo $sc_seq_vert ?>" type=text name="usuario_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($usuario_) ?>"
 size=32 maxlength=32 alt="{datatype: 'text', maxLength: 32, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_usuario_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_usuario_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['idmov_']) && $this->nmgp_cmp_hidden['idmov_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="idmov_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($idmov_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_idmov__line" id="hidden_field_data_idmov_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_idmov_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_idmov__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_idmov_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["idmov_"]) &&  $this->nmgp_cmp_readonly["idmov_"] == "on") { 

 ?>
<input type="hidden" name="idmov_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($idmov_) . "\">" . $idmov_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_idmov_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-idmov_<?php echo $sc_seq_vert ?> css_idmov__line" style="<?php echo $sStyleReadLab_idmov_; ?>"><?php echo $this->form_encode_input($this->idmov_); ?></span><span id="id_read_off_idmov_<?php echo $sc_seq_vert ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_idmov_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_idmov__obj" style="" id="id_sc_field_idmov_<?php echo $sc_seq_vert ?>" type=text name="idmov_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($idmov_) ?>"
 size=11 alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['idmov_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['idmov_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_idmov_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_idmov_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['tipo_mov_']) && $this->nmgp_cmp_hidden['tipo_mov_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="tipo_mov_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($tipo_mov_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_tipo_mov__line" id="hidden_field_data_tipo_mov_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_tipo_mov_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_tipo_mov__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_tipo_mov_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_mov_"]) &&  $this->nmgp_cmp_readonly["tipo_mov_"] == "on") { 

 ?>
<input type="hidden" name="tipo_mov_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($tipo_mov_) . "\">" . $tipo_mov_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_tipo_mov_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-tipo_mov_<?php echo $sc_seq_vert ?> css_tipo_mov__line" style="<?php echo $sStyleReadLab_tipo_mov_; ?>"><?php echo $this->form_encode_input($this->tipo_mov_); ?></span><span id="id_read_off_tipo_mov_<?php echo $sc_seq_vert ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_tipo_mov_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_tipo_mov__obj" style="" id="id_sc_field_tipo_mov_<?php echo $sc_seq_vert ?>" type=text name="tipo_mov_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($tipo_mov_) ?>"
 size=11 alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['tipo_mov_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['tipo_mov_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipo_mov_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_mov_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['mala_calidad_']) && $this->nmgp_cmp_hidden['mala_calidad_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="mala_calidad_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($mala_calidad_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_mala_calidad__line" id="hidden_field_data_mala_calidad_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_mala_calidad_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_mala_calidad__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_mala_calidad_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["mala_calidad_"]) &&  $this->nmgp_cmp_readonly["mala_calidad_"] == "on") { 

 ?>
<input type="hidden" name="mala_calidad_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($mala_calidad_) . "\">" . $mala_calidad_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_mala_calidad_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-mala_calidad_<?php echo $sc_seq_vert ?> css_mala_calidad__line" style="<?php echo $sStyleReadLab_mala_calidad_; ?>"><?php echo $this->form_encode_input($this->mala_calidad_); ?></span><span id="id_read_off_mala_calidad_<?php echo $sc_seq_vert ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_mala_calidad_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_mala_calidad__obj" style="" id="id_sc_field_mala_calidad_<?php echo $sc_seq_vert ?>" type=text name="mala_calidad_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($mala_calidad_) ?>"
 size=3 alt="{datatype: 'integer', maxLength: 3, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['mala_calidad_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['mala_calidad_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_mala_calidad_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_mala_calidad_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['tipo_contabilidad_']) && $this->nmgp_cmp_hidden['tipo_contabilidad_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="tipo_contabilidad_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($tipo_contabilidad_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_tipo_contabilidad__line" id="hidden_field_data_tipo_contabilidad_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_tipo_contabilidad_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_tipo_contabilidad__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_tipo_contabilidad_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_contabilidad_"]) &&  $this->nmgp_cmp_readonly["tipo_contabilidad_"] == "on") { 

 ?>
<input type="hidden" name="tipo_contabilidad_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($tipo_contabilidad_) . "\">" . $tipo_contabilidad_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_tipo_contabilidad_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-tipo_contabilidad_<?php echo $sc_seq_vert ?> css_tipo_contabilidad__line" style="<?php echo $sStyleReadLab_tipo_contabilidad_; ?>"><?php echo $this->form_encode_input($this->tipo_contabilidad_); ?></span><span id="id_read_off_tipo_contabilidad_<?php echo $sc_seq_vert ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_tipo_contabilidad_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_tipo_contabilidad__obj" style="" id="id_sc_field_tipo_contabilidad_<?php echo $sc_seq_vert ?>" type=text name="tipo_contabilidad_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($tipo_contabilidad_) ?>"
 size=1 alt="{datatype: 'integer', maxLength: 1, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['tipo_contabilidad_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['tipo_contabilidad_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipo_contabilidad_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_contabilidad_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['obs_']) && $this->nmgp_cmp_hidden['obs_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="obs_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($obs_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_obs__line" id="hidden_field_data_obs_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_obs_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_obs__line" style="vertical-align: top;padding: 0px">
<?php
$obs__val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($obs_));

?>

<?php if ($bTestReadOnly_obs_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["obs_"]) &&  $this->nmgp_cmp_readonly["obs_"] == "on") { 

 ?>
<input type="hidden" name="obs_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($obs_) . "\">" . $obs__val . ""; ?>
<?php } else { ?>
<span id="id_read_on_obs_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-obs_<?php echo $sc_seq_vert ?> css_obs__line" style="<?php echo $sStyleReadLab_obs_; ?>"><?php echo $this->form_encode_input($obs__val); ?></span><span id="id_read_off_obs_<?php echo $sc_seq_vert ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_obs_; ?>">
 <textarea  class="sc-js-input scFormObjectOddMult css_obs__obj" style="white-space: pre-wrap;" name="obs_<?php echo $sc_seq_vert ?>" id="id_sc_field_obs_<?php echo $sc_seq_vert ?>" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $obs_; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_obs_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_obs_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['ubicacion_centro_costo_']) && $this->nmgp_cmp_hidden['ubicacion_centro_costo_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="ubicacion_centro_costo_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($this->ubicacion_centro_costo_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_ubicacion_centro_costo__line" id="hidden_field_data_ubicacion_centro_costo_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_ubicacion_centro_costo_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_ubicacion_centro_costo__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_ubicacion_centro_costo_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ubicacion_centro_costo_"]) &&  $this->nmgp_cmp_readonly["ubicacion_centro_costo_"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['Lookup_ubicacion_centro_costo_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['Lookup_ubicacion_centro_costo_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['Lookup_ubicacion_centro_costo_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['Lookup_ubicacion_centro_costo_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['Lookup_ubicacion_centro_costo_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['Lookup_ubicacion_centro_costo_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['Lookup_ubicacion_centro_costo_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['Lookup_ubicacion_centro_costo_'] = array(); 
    }

   $old_value_fecha_ = $this->fecha_;
   $old_value_fecha__hora = $this->fecha__hora;
   $old_value_articulos_ = $this->articulos_;
   $old_value_cantidad_ = $this->cantidad_;
   $old_value_vr_unit_ = $this->vr_unit_;
   $old_value_vt_total_ = $this->vt_total_;
   $old_value_idmov_ = $this->idmov_;
   $old_value_tipo_mov_ = $this->tipo_mov_;
   $old_value_mala_calidad_ = $this->mala_calidad_;
   $old_value_tipo_contabilidad_ = $this->tipo_contabilidad_;
   $old_value_cantidad_reconocida_ = $this->cantidad_reconocida_;
   $old_value_vlr_reconocido_unitario_ = $this->vlr_reconocido_unitario_;
   $old_value_vlr_total_reconocido_ = $this->vlr_total_reconocido_;
   $old_value_cantidad_rechazada_ = $this->cantidad_rechazada_;
   $old_value_cantidad_perdida_ = $this->cantidad_perdida_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_ = $this->fecha_;
   $unformatted_value_fecha__hora = $this->fecha__hora;
   $unformatted_value_articulos_ = $this->articulos_;
   $unformatted_value_cantidad_ = $this->cantidad_;
   $unformatted_value_vr_unit_ = $this->vr_unit_;
   $unformatted_value_vt_total_ = $this->vt_total_;
   $unformatted_value_idmov_ = $this->idmov_;
   $unformatted_value_tipo_mov_ = $this->tipo_mov_;
   $unformatted_value_mala_calidad_ = $this->mala_calidad_;
   $unformatted_value_tipo_contabilidad_ = $this->tipo_contabilidad_;
   $unformatted_value_cantidad_reconocida_ = $this->cantidad_reconocida_;
   $unformatted_value_vlr_reconocido_unitario_ = $this->vlr_reconocido_unitario_;
   $unformatted_value_vlr_total_reconocido_ = $this->vlr_total_reconocido_;
   $unformatted_value_cantidad_rechazada_ = $this->cantidad_rechazada_;
   $unformatted_value_cantidad_perdida_ = $this->cantidad_perdida_;

   $nm_comando = "SELECT codigoempresa, razonsocial  FROM centrocostos  ORDER BY razonsocial";

   $this->fecha_ = $old_value_fecha_;
   $this->fecha__hora = $old_value_fecha__hora;
   $this->articulos_ = $old_value_articulos_;
   $this->cantidad_ = $old_value_cantidad_;
   $this->vr_unit_ = $old_value_vr_unit_;
   $this->vt_total_ = $old_value_vt_total_;
   $this->idmov_ = $old_value_idmov_;
   $this->tipo_mov_ = $old_value_tipo_mov_;
   $this->mala_calidad_ = $old_value_mala_calidad_;
   $this->tipo_contabilidad_ = $old_value_tipo_contabilidad_;
   $this->cantidad_reconocida_ = $old_value_cantidad_reconocida_;
   $this->vlr_reconocido_unitario_ = $old_value_vlr_reconocido_unitario_;
   $this->vlr_total_reconocido_ = $old_value_vlr_total_reconocido_;
   $this->cantidad_rechazada_ = $old_value_cantidad_rechazada_;
   $this->cantidad_perdida_ = $old_value_cantidad_perdida_;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['Lookup_ubicacion_centro_costo_'][] = $rs->fields[0];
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
   $ubicacion_centro_costo__look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->ubicacion_centro_costo__1))
          {
              foreach ($this->ubicacion_centro_costo__1 as $tmp_ubicacion_centro_costo_)
              {
                  if (trim($tmp_ubicacion_centro_costo_) === trim($cadaselect[1])) { $ubicacion_centro_costo__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->ubicacion_centro_costo_) === trim($cadaselect[1])) { $ubicacion_centro_costo__look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="ubicacion_centro_costo_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($ubicacion_centro_costo_) . "\">" . $ubicacion_centro_costo__look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_ubicacion_centro_costo_();
   $x = 0 ; 
   $ubicacion_centro_costo__look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->ubicacion_centro_costo__1))
          {
              foreach ($this->ubicacion_centro_costo__1 as $tmp_ubicacion_centro_costo_)
              {
                  if (trim($tmp_ubicacion_centro_costo_) === trim($cadaselect[1])) { $ubicacion_centro_costo__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->ubicacion_centro_costo_) === trim($cadaselect[1])) { $ubicacion_centro_costo__look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($ubicacion_centro_costo__look))
          {
              $ubicacion_centro_costo__look = $this->ubicacion_centro_costo_;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_ubicacion_centro_costo_" . $sc_seq_vert . "\" class=\"css_ubicacion_centro_costo__line\" style=\"" .  $sStyleReadLab_ubicacion_centro_costo_ . "\">" . $this->form_encode_input($ubicacion_centro_costo__look) . "</span><span id=\"id_read_off_ubicacion_centro_costo_" . $sc_seq_vert . "\" style=\"" . $sStyleReadInp_ubicacion_centro_costo_ . "\">";
   echo " <span id=\"idAjaxSelect_ubicacion_centro_costo_" .  $sc_seq_vert . "\"><select class=\"sc-js-input scFormObjectOddMult css_ubicacion_centro_costo__obj\" style=\"\" id=\"id_sc_field_ubicacion_centro_costo_" . $sc_seq_vert . "\" name=\"ubicacion_centro_costo_" . $sc_seq_vert . "\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->ubicacion_centro_costo_) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->ubicacion_centro_costo_)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ubicacion_centro_costo_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ubicacion_centro_costo_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['cantidad_reconocida_']) && $this->nmgp_cmp_hidden['cantidad_reconocida_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cantidad_reconocida_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cantidad_reconocida_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_cantidad_reconocida__line" id="hidden_field_data_cantidad_reconocida_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_cantidad_reconocida_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_cantidad_reconocida__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_cantidad_reconocida_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cantidad_reconocida_"]) &&  $this->nmgp_cmp_readonly["cantidad_reconocida_"] == "on") { 

 ?>
<input type="hidden" name="cantidad_reconocida_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cantidad_reconocida_) . "\">" . $cantidad_reconocida_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_cantidad_reconocida_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-cantidad_reconocida_<?php echo $sc_seq_vert ?> css_cantidad_reconocida__line" style="<?php echo $sStyleReadLab_cantidad_reconocida_; ?>"><?php echo $this->form_encode_input($this->cantidad_reconocida_); ?></span><span id="id_read_off_cantidad_reconocida_<?php echo $sc_seq_vert ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cantidad_reconocida_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_cantidad_reconocida__obj" style="" id="id_sc_field_cantidad_reconocida_<?php echo $sc_seq_vert ?>" type=text name="cantidad_reconocida_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cantidad_reconocida_) ?>"
 size=11 alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['cantidad_reconocida_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cantidad_reconocida_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cantidad_reconocida_']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cantidad_reconocida_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cantidad_reconocida_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['vlr_reconocido_unitario_']) && $this->nmgp_cmp_hidden['vlr_reconocido_unitario_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="vlr_reconocido_unitario_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($vlr_reconocido_unitario_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_vlr_reconocido_unitario__line" id="hidden_field_data_vlr_reconocido_unitario_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_vlr_reconocido_unitario_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_vlr_reconocido_unitario__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_vlr_reconocido_unitario_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["vlr_reconocido_unitario_"]) &&  $this->nmgp_cmp_readonly["vlr_reconocido_unitario_"] == "on") { 

 ?>
<input type="hidden" name="vlr_reconocido_unitario_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($vlr_reconocido_unitario_) . "\">" . $vlr_reconocido_unitario_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_vlr_reconocido_unitario_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-vlr_reconocido_unitario_<?php echo $sc_seq_vert ?> css_vlr_reconocido_unitario__line" style="<?php echo $sStyleReadLab_vlr_reconocido_unitario_; ?>"><?php echo $this->form_encode_input($this->vlr_reconocido_unitario_); ?></span><span id="id_read_off_vlr_reconocido_unitario_<?php echo $sc_seq_vert ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_vlr_reconocido_unitario_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_vlr_reconocido_unitario__obj" style="" id="id_sc_field_vlr_reconocido_unitario_<?php echo $sc_seq_vert ?>" type=text name="vlr_reconocido_unitario_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($vlr_reconocido_unitario_) ?>"
 size=11 alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['vlr_reconocido_unitario_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['vlr_reconocido_unitario_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['vlr_reconocido_unitario_']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_vlr_reconocido_unitario_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_vlr_reconocido_unitario_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['vlr_total_reconocido_']) && $this->nmgp_cmp_hidden['vlr_total_reconocido_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="vlr_total_reconocido_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($vlr_total_reconocido_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_vlr_total_reconocido__line" id="hidden_field_data_vlr_total_reconocido_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_vlr_total_reconocido_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_vlr_total_reconocido__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_vlr_total_reconocido_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["vlr_total_reconocido_"]) &&  $this->nmgp_cmp_readonly["vlr_total_reconocido_"] == "on") { 

 ?>
<input type="hidden" name="vlr_total_reconocido_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($vlr_total_reconocido_) . "\">" . $vlr_total_reconocido_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_vlr_total_reconocido_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-vlr_total_reconocido_<?php echo $sc_seq_vert ?> css_vlr_total_reconocido__line" style="<?php echo $sStyleReadLab_vlr_total_reconocido_; ?>"><?php echo $this->form_encode_input($this->vlr_total_reconocido_); ?></span><span id="id_read_off_vlr_total_reconocido_<?php echo $sc_seq_vert ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_vlr_total_reconocido_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_vlr_total_reconocido__obj" style="" id="id_sc_field_vlr_total_reconocido_<?php echo $sc_seq_vert ?>" type=text name="vlr_total_reconocido_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($vlr_total_reconocido_) ?>"
 size=11 alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['vlr_total_reconocido_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['vlr_total_reconocido_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['vlr_total_reconocido_']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_vlr_total_reconocido_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_vlr_total_reconocido_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['cantidad_rechazada_']) && $this->nmgp_cmp_hidden['cantidad_rechazada_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cantidad_rechazada_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cantidad_rechazada_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_cantidad_rechazada__line" id="hidden_field_data_cantidad_rechazada_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_cantidad_rechazada_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_cantidad_rechazada__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_cantidad_rechazada_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cantidad_rechazada_"]) &&  $this->nmgp_cmp_readonly["cantidad_rechazada_"] == "on") { 

 ?>
<input type="hidden" name="cantidad_rechazada_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cantidad_rechazada_) . "\">" . $cantidad_rechazada_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_cantidad_rechazada_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-cantidad_rechazada_<?php echo $sc_seq_vert ?> css_cantidad_rechazada__line" style="<?php echo $sStyleReadLab_cantidad_rechazada_; ?>"><?php echo $this->form_encode_input($this->cantidad_rechazada_); ?></span><span id="id_read_off_cantidad_rechazada_<?php echo $sc_seq_vert ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cantidad_rechazada_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_cantidad_rechazada__obj" style="" id="id_sc_field_cantidad_rechazada_<?php echo $sc_seq_vert ?>" type=text name="cantidad_rechazada_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cantidad_rechazada_) ?>"
 size=11 alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['cantidad_rechazada_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cantidad_rechazada_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cantidad_rechazada_']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cantidad_rechazada_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cantidad_rechazada_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['cantidad_perdida_']) && $this->nmgp_cmp_hidden['cantidad_perdida_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cantidad_perdida_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cantidad_perdida_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_cantidad_perdida__line" id="hidden_field_data_cantidad_perdida_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_cantidad_perdida_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_cantidad_perdida__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_cantidad_perdida_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cantidad_perdida_"]) &&  $this->nmgp_cmp_readonly["cantidad_perdida_"] == "on") { 

 ?>
<input type="hidden" name="cantidad_perdida_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cantidad_perdida_) . "\">" . $cantidad_perdida_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_cantidad_perdida_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-cantidad_perdida_<?php echo $sc_seq_vert ?> css_cantidad_perdida__line" style="<?php echo $sStyleReadLab_cantidad_perdida_; ?>"><?php echo $this->form_encode_input($this->cantidad_perdida_); ?></span><span id="id_read_off_cantidad_perdida_<?php echo $sc_seq_vert ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cantidad_perdida_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_cantidad_perdida__obj" style="" id="id_sc_field_cantidad_perdida_<?php echo $sc_seq_vert ?>" type=text name="cantidad_perdida_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cantidad_perdida_) ?>"
 size=11 alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['cantidad_perdida_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cantidad_perdida_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cantidad_perdida_']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cantidad_perdida_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cantidad_perdida_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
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
       if (isset($sCheckRead_centro_costo_))
       {
           $this->nmgp_cmp_readonly['centro_costo_'] = $sCheckRead_centro_costo_;
       }
       if ('display: none;' == $sStyleHidden_centro_costo_)
       {
           $this->nmgp_cmp_hidden['centro_costo_'] = 'off';
       }
       if (isset($sCheckRead_articulos_))
       {
           $this->nmgp_cmp_readonly['articulos_'] = $sCheckRead_articulos_;
       }
       if ('display: none;' == $sStyleHidden_articulos_)
       {
           $this->nmgp_cmp_hidden['articulos_'] = 'off';
       }
       if (isset($sCheckRead_factura_))
       {
           $this->nmgp_cmp_readonly['factura_'] = $sCheckRead_factura_;
       }
       if ('display: none;' == $sStyleHidden_factura_)
       {
           $this->nmgp_cmp_hidden['factura_'] = 'off';
       }
       if (isset($sCheckRead_cantidad_))
       {
           $this->nmgp_cmp_readonly['cantidad_'] = $sCheckRead_cantidad_;
       }
       if ('display: none;' == $sStyleHidden_cantidad_)
       {
           $this->nmgp_cmp_hidden['cantidad_'] = 'off';
       }
       if (isset($sCheckRead_vr_unit_))
       {
           $this->nmgp_cmp_readonly['vr_unit_'] = $sCheckRead_vr_unit_;
       }
       if ('display: none;' == $sStyleHidden_vr_unit_)
       {
           $this->nmgp_cmp_hidden['vr_unit_'] = 'off';
       }
       if (isset($sCheckRead_vt_total_))
       {
           $this->nmgp_cmp_readonly['vt_total_'] = $sCheckRead_vt_total_;
       }
       if ('display: none;' == $sStyleHidden_vt_total_)
       {
           $this->nmgp_cmp_hidden['vt_total_'] = 'off';
       }
       if (isset($sCheckRead_usuario_))
       {
           $this->nmgp_cmp_readonly['usuario_'] = $sCheckRead_usuario_;
       }
       if ('display: none;' == $sStyleHidden_usuario_)
       {
           $this->nmgp_cmp_hidden['usuario_'] = 'off';
       }
       if (isset($sCheckRead_idmov_))
       {
           $this->nmgp_cmp_readonly['idmov_'] = $sCheckRead_idmov_;
       }
       if ('display: none;' == $sStyleHidden_idmov_)
       {
           $this->nmgp_cmp_hidden['idmov_'] = 'off';
       }
       if (isset($sCheckRead_tipo_mov_))
       {
           $this->nmgp_cmp_readonly['tipo_mov_'] = $sCheckRead_tipo_mov_;
       }
       if ('display: none;' == $sStyleHidden_tipo_mov_)
       {
           $this->nmgp_cmp_hidden['tipo_mov_'] = 'off';
       }
       if (isset($sCheckRead_mala_calidad_))
       {
           $this->nmgp_cmp_readonly['mala_calidad_'] = $sCheckRead_mala_calidad_;
       }
       if ('display: none;' == $sStyleHidden_mala_calidad_)
       {
           $this->nmgp_cmp_hidden['mala_calidad_'] = 'off';
       }
       if (isset($sCheckRead_tipo_contabilidad_))
       {
           $this->nmgp_cmp_readonly['tipo_contabilidad_'] = $sCheckRead_tipo_contabilidad_;
       }
       if ('display: none;' == $sStyleHidden_tipo_contabilidad_)
       {
           $this->nmgp_cmp_hidden['tipo_contabilidad_'] = 'off';
       }
       if (isset($sCheckRead_obs_))
       {
           $this->nmgp_cmp_readonly['obs_'] = $sCheckRead_obs_;
       }
       if ('display: none;' == $sStyleHidden_obs_)
       {
           $this->nmgp_cmp_hidden['obs_'] = 'off';
       }
       if (isset($sCheckRead_ubicacion_centro_costo_))
       {
           $this->nmgp_cmp_readonly['ubicacion_centro_costo_'] = $sCheckRead_ubicacion_centro_costo_;
       }
       if ('display: none;' == $sStyleHidden_ubicacion_centro_costo_)
       {
           $this->nmgp_cmp_hidden['ubicacion_centro_costo_'] = 'off';
       }
       if (isset($sCheckRead_cantidad_reconocida_))
       {
           $this->nmgp_cmp_readonly['cantidad_reconocida_'] = $sCheckRead_cantidad_reconocida_;
       }
       if ('display: none;' == $sStyleHidden_cantidad_reconocida_)
       {
           $this->nmgp_cmp_hidden['cantidad_reconocida_'] = 'off';
       }
       if (isset($sCheckRead_vlr_reconocido_unitario_))
       {
           $this->nmgp_cmp_readonly['vlr_reconocido_unitario_'] = $sCheckRead_vlr_reconocido_unitario_;
       }
       if ('display: none;' == $sStyleHidden_vlr_reconocido_unitario_)
       {
           $this->nmgp_cmp_hidden['vlr_reconocido_unitario_'] = 'off';
       }
       if (isset($sCheckRead_vlr_total_reconocido_))
       {
           $this->nmgp_cmp_readonly['vlr_total_reconocido_'] = $sCheckRead_vlr_total_reconocido_;
       }
       if ('display: none;' == $sStyleHidden_vlr_total_reconocido_)
       {
           $this->nmgp_cmp_hidden['vlr_total_reconocido_'] = 'off';
       }
       if (isset($sCheckRead_cantidad_rechazada_))
       {
           $this->nmgp_cmp_readonly['cantidad_rechazada_'] = $sCheckRead_cantidad_rechazada_;
       }
       if ('display: none;' == $sStyleHidden_cantidad_rechazada_)
       {
           $this->nmgp_cmp_hidden['cantidad_rechazada_'] = 'off';
       }
       if (isset($sCheckRead_cantidad_perdida_))
       {
           $this->nmgp_cmp_readonly['cantidad_perdida_'] = $sCheckRead_cantidad_perdida_;
       }
       if ('display: none;' == $sStyleHidden_cantidad_perdida_)
       {
           $this->nmgp_cmp_hidden['cantidad_perdida_'] = 'off';
       }

   }
   if ($Line_Add) 
   { 
       $this->New_Line = ob_get_contents();
       ob_end_clean();
       $this->nmgp_opcao = $guarda_nmgp_opcao;
       $this->form_vert_form_NC_RP = $guarda_form_vert_form_NC_RP;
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['run_iframe'] != "R")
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['run_iframe'] != "R")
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
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['run_iframe'] != "F") { if ('parcial' == $this->form_paginacao) {?><script>summary_atualiza(<?php echo ($_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['reg_start'] + 1). ", " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['reg_qtd'] . ", " . ($_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['total'] + 1)?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['run_iframe'] != "F") { if ('total' == $this->form_paginacao) {?><script>summary_atualiza(1, <?php echo $this->sc_max_reg . ", " . $this->sc_max_reg?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['run_iframe'] != "F") { ?><script>navpage_atualiza('<?php echo $this->SC_nav_page ?>');</script><?php } ?>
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
if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['run_modal']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['run_modal'])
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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("form_NC_RP");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("form_NC_RP");
 parent.scAjaxDetailHeight("form_NC_RP", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("form_NC_RP", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("form_NC_RP", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_NC_RP']['sc_modal'])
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
