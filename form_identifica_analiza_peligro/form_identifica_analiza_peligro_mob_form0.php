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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("Identificación del Riesgo"); } else { echo strip_tags("Identificación del Riesgo"); } ?></TITLE>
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['embutida_pdf']))
 {
 ?>
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_form.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_form<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_tab.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_tab<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/buttons/<?php echo $this->Ini->Str_btn_form . '/' . $this->Ini->Str_btn_form ?>.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_btngrp.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_btngrp<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" media="screen" />
<?php
   include_once("../_lib/css/" . $this->Ini->str_schema_all . "_tab.php");
 }
?>
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>form_identifica_analiza_peligro/form_identifica_analiza_peligro_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("form_identifica_analiza_peligro_mob_sajax_js.php");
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
    nm_sumario = "[<?php echo substr($this->Ini->Nm_lang['lang_othr_smry_info'], strpos($this->Ini->Nm_lang['lang_othr_smry_info'], "?final?")) ?>]";
    nm_sumario = nm_sumario.replace("?final?", reg_qtd);
    nm_sumario = nm_sumario.replace("?total?", reg_tot);
    if (reg_qtd < 1) {
        nm_sumario = "";
    }
    if (document.getElementById("sc_b_summary_b")) document.getElementById("sc_b_summary_b").innerHTML = nm_sumario;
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
     if (F_name == "efectos")
     {
        $('textarea[name="efectos"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('textarea[name="efectos"]').addClass("scFormInputDisabled");
        }
        else {
            $('textarea[name="efectos"]').removeClass("scFormInputDisabled");
        }
     }
  }
 } // nm_field_disabled
<?php

include_once('form_identifica_analiza_peligro_mob_jquery.php');

?>

 var scQSInit = true;
 var scQSPos  = {};
 var Dyn_Ini  = true;
 $(function() {

  $(".scBtnGrpText").mouseover(function() { $(this).addClass("scBtnGrpTextOver"); }).mouseout(function() { $(this).removeClass("scBtnGrpTextOver"); });
     $(".scBtnGrpClick").mouseup(function(){
          event.preventDefault();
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

  $('#SC_fast_search_t').keyup(function(e) {
   scQuickSearchKeyUp('t', e);
  });

  $("#hidden_bloco_0,#hidden_bloco_1,#hidden_bloco_2,#hidden_bloco_3,#hidden_bloco_4,#hidden_bloco_5").each(function() {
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
     scQuickSearchInit(false, '');
     if (document.getElementById('SC_fast_search_t')) {
         scQuickSearchKeyUp('t', null);
     }
     scQSInit = false;
   });
   function SC_btn_grp_text() {
      $(".scBtnGrpText").mouseover(function() { $(this).addClass("scBtnGrpTextOver"); }).mouseout(function() { $(this).removeClass("scBtnGrpTextOver"); });
   };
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
    "hidden_bloco_2": true,
    "hidden_bloco_3": true,
    "hidden_bloco_4": true,
    "hidden_bloco_5": true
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
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['recarga'];
}
?>
<body class="scFormPage" style="<?php echo $str_iframe_body; ?>">
<?php

if (isset($_SESSION['scriptcase']['form_identifica_analiza_peligro']['error_buffer']) && '' != $_SESSION['scriptcase']['form_identifica_analiza_peligro']['error_buffer'])
{
    echo $_SESSION['scriptcase']['form_identifica_analiza_peligro']['error_buffer'];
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
 include_once("form_identifica_analiza_peligro_mob_js0.php");
?>
<script type="text/javascript"> 
 // Adiciona um elemento
 //----------------------
 function nm_add_sel(sOrig, sDest, fCBack, sRow)
 {
  // Recupera objetos
  oOrig = document.F1.elements[sOrig];
  oDest = document.F1.elements[sDest];
  // Varre itens da origem
  for (i = 0; i < oOrig.length; i++)
  {
   // Item na origem selecionado e valido
   if (oOrig.options[i].selected && !oOrig.options[i].disabled)
   {
    // Recupera valores da origem
    sText  = oOrig.options[i].text;
    sValue = oOrig.options[i].value;
    // Cria item no destino
    oDest.options[oDest.length] = new Option(sText, sValue);
    // Desabilita item na origem
    oOrig.options[i].style.color = "#A0A0A0";
    oOrig.options[i].disabled    = true;
    oOrig.options[i].selected    = false;
   }
  }
  // Reset combos
  oOrig.selectedIndex = -1;
  oDest.selectedIndex = -1;
  if (fCBack)
  {
   fCBack(sRow);
  }
 }
 // Adiciona todos os elementos
 //-----------------------------
 function nm_add_all(sOrig, sDest, fCBack, sRow)
 {
  // Recupera objetos
  oOrig = document.F1.elements[sOrig];
  oDest = document.F1.elements[sDest];
  // Varre itens da origem
  for (i = 0; i < oOrig.length; i++)
  {
   // Item na origem valido
   if (!oOrig.options[i].disabled)
   {
    // Recupera valores da origem
    sText  = oOrig.options[i].text;
    sValue = oOrig.options[i].value;
    // Cria item no destino
    oDest.options[oDest.length] = new Option(sText, sValue);
    // Desabilita item na origem
    oOrig.options[i].style.color = "#A0A0A0";
    oOrig.options[i].disabled    = true;
    oOrig.options[i].selected    = false;
   }
  }
  // Reset combos
  oOrig.selectedIndex = -1;
  oDest.selectedIndex = -1;
  if (fCBack)
  {
   fCBack(sRow);
  }
 }
 // Remove um elemento
 //--------------------
 function nm_del_sel(sOrig, sDest, fCBack, sRow)
 {
  // Recupera objetos
  oOrig = document.F1.elements[sOrig];
  oDest = document.F1.elements[sDest];
  aSel  = new Array();
  atxt  = new Array();
  solt  = new Array();
  j     = 0;
  z     = 0;
  // Remove itens selecionados na origem
  for (i = oOrig.length - 1; i >= 0; i--)
  {
   // Item na origem selecionado
   if (oOrig.options[i].selected)
   {
    aSel[j] = oOrig.options[i].value;
    atxt[j] = oOrig.options[i].text;
    j++;
    oOrig.options[i] = null;
   }
  }
  // Habilita itens no destino
  for (i = 0; i < oDest.length; i++)
  {
   if (oDest.options[i].disabled && in_array(aSel, oDest.options[i].value))
   {
    oDest.options[i].disabled    = false;
    oDest.options[i].style.color = "";
    solt[z] = oDest.options[i].value;
    z++;
   }
  }
  for (i = 0; i < aSel.length; i++)
  {
   if (!in_array(solt, aSel[i]))
   {
    oDest.options[oDest.length] = new Option(atxt[i], aSel[i]);
   }
  }
  // Reset combos
  oOrig.selectedIndex = -1;
  oDest.selectedIndex = -1;
  if (fCBack)
  {
   fCBack(sRow);
  }
 }
 // Remove todos os elementos
 //---------------------------
 function nm_del_all(sOrig, sDest, fCBack, sRow)
 {
  // Recupera objetos
  oOrig = document.F1.elements[sOrig];
  oDest = document.F1.elements[sDest];
  aSel  = new Array();
  atxt  = new Array();
  solt  = new Array();
  j     = 0;
  z     = 0;
  // Remove todos os itens na origem
  while (0 < oOrig.length)
  {
   i       = oOrig.length - 1;
   aSel[j] = oOrig.options[i].value;
   atxt[j] = oOrig.options[i].text;
   j++;
   oOrig.options[i] = null;
  }
  // Habilita itens no destino
  for (i = 0; i < oDest.length; i++)
  {
   if (oDest.options[i].disabled && in_array(aSel, oDest.options[i].value))
   {
    oDest.options[i].disabled    = false;
    oDest.options[i].style.color = "";
    solt[z] = oDest.options[i].value;
    z++;
   }
  }
  for (i = 0; i < aSel.length; i++)
  {
   if (!in_array(solt, aSel[i]))
   {
    oDest.options[oDest.length] = new Option(atxt[i], aSel[i]);
   }
  }
  // Reset combos
  oOrig.selectedIndex = -1;
  oDest.selectedIndex = -1;
  if (fCBack)
  {
   fCBack(sRow);
  }
 }
 function nm_sincroniza(sOrig, sDest)
 {
  // Recupera objetos
  oOrig = document.F1.elements[sOrig];
  oDest = document.F1.elements[sDest];
  // Varre itens do destino
  for (i = 0; i < oDest.length; i++)
  {
     dValue = oDest.options[i].value;
     bFound = false;
     for (x = 0; x < oOrig.length && !bFound; x++)
     {
         oValue = oOrig.options[x].value;
         if (dValue == oValue)
         {
             // Desabilita item na origem
             oOrig.options[x].style.color = "#A0A0A0";
             oOrig.options[x].disabled    = true;
             oOrig.options[x].selected    = false;
             bFound = true;
         }
     }
  }
 }
 var nm_quant_pack;
 function nm_pack(sOrig, sDest)
 {
    if (!document.F1.elements[sOrig] || !document.F1.elements[sDest]) return;
    obj_sel = document.F1.elements[sOrig];
    str_val = "";
    nm_quant_pack = 0;
    for (i = 0; i < obj_sel.length; i++)
    {
         if ("" != str_val)
         {
             str_val += "@?@";
             nm_quant_pack++;
         }
         str_val += obj_sel.options[i].value;
    }
    document.F1.elements[sDest].value = str_val;
 }
 function nm_pack_sel(sOrig, sDest)
 {
    if (!document.F1.elements[sOrig] || !document.F1.elements[sDest]) return;
    obj_sel = document.F1.elements[sOrig];
    str_val = "";
    nm_quant_pack = 0;
    for (i = 0; i < obj_sel.length; i++)
    {
         if (obj_sel.options[i].selected)
         {
             if ("" != str_val)
             {
                 str_val += "@?@";
                 nm_quant_pack++;
             }
             str_val += obj_sel.options[i].value;
         }
    }
    document.F1.elements[sDest].value = str_val;
 }
 function nm_del_combo(sOcombo)
 {
  // Recupera objetos
  oOrig = document.F1.elements[sOcombo];
  aSel  = new Array();
  j     = 0;
  // Remove todos os itens na origem
  while (0 < oOrig.length)
  {
   i       = oOrig.length - 1;
   aSel[j] = oOrig.options[i].value;
   j++;
   oOrig.options[i] = null;
  }
 }
 function nm_add_item(sDest, sText, sValue, sSelected)
 {
  oDest = document.F1.elements[sDest];
  oDest.options[oDest.length] = new Option(sText, sValue);
  if (sSelected == 'selected')
  {
      oDest.options[oDest.length -1].selected = true;
  }
 }
 function in_array(aArray, sElem)
 {
  for (iCount = 0; iCount < aArray.length; iCount++)
  {
   if (sElem == aArray[iCount])
   {
    return true;
   }
  }
  return false;
 }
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
               action="form_identifica_analiza_peligro_mob.php" 
               target="_self">
<input type="hidden" name="nmgp_url_saida" value="">
<?php
if ('novo' == $this->nmgp_opcao || 'incluir' == $this->nmgp_opcao)
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['insert_validation'] = md5(time() . rand(1, 99999));
?>
<input type="hidden" name="nmgp_ins_valid" value="<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['insert_validation']; ?>">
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
<input type="hidden" name="script_case_session" value="<?php  echo $this->form_encode_input(session_id()); ?>">
<input type="hidden" name="NM_cancel_return_new" value="<?php echo $this->NM_cancel_return_new ?>">
<input type="hidden" name="csrf_token" value="<?php echo $this->scCsrfGetToken() ?>" />
<input type="hidden" name="idanalisis" value="<?php  echo $this->form_encode_input($this->idanalisis) ?>">
<input type="hidden" name="_sc_force_mobile" id="sc-id-mobile-control" value="" />
<?php
$_SESSION['scriptcase']['error_span_title']['form_identifica_analiza_peligro_mob'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['form_identifica_analiza_peligro_mob'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['dashboard_info']['maximized']))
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
        	<td id="lin1_col1" class="scFormHeaderFont"><span><?php if ($this->nmgp_opcao == "novo") { echo "Identificación del Riesgo"; } else { echo "Identificación del Riesgo"; } ?></span></td>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['run_iframe'] != "R")
{
    $NM_btn = false;
      if ($this->nmgp_botoes['qsearch'] == "on" && $opcao_botoes != "novo")
      {
          $OPC_cmp = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['fast_search'][0] : "";
          $OPC_arg = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['fast_search'][1] : "";
          $OPC_dat = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['fast_search'][2] : "";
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
        $sCondStyle = ($this->nmgp_botoes['new'] != 'off' || $this->nmgp_botoes['insert'] != 'off' || $this->nmgp_botoes['exit'] != 'off' || $this->nmgp_botoes['update'] != 'off' || $this->nmgp_botoes['delete'] != 'off' || $this->nmgp_botoes['copy'] != 'off') ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "group_group_2", "scBtnGrpShow('group_2_t')", "scBtnGrpShow('group_2_t')", "sc_btgp_btn_group_2_t", "", "" . $this->Ini->Nm_lang['lang_btns_options'] . "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "" . $this->Ini->Nm_lang['lang_btns_options'] . "", "", "", "__sc_grp__");?>
 
<?php
        $NM_btn = true;
?>
<table style="border-collapse: collapse; border-width: 0; display: none; position: absolute; z-index: 1000" id="sc_btgp_div_group_2_t">
 <tr><td class="scBtnGrpBackground">
<?php
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['new'] == "on") ? '' : 'display: none;';
?>
         <div class="scBtnGrpText scBtnGrpClick"  style="<?php echo $sCondStyle; ?>" id="gbl_sc_b_new_t">
<?php echo nmButtonOutput($this->arr_buttons, "bnovo", "nm_move ('novo');", "nm_move ('novo');", "sc_b_new_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-19", "", "group_2_t");?>
  </div>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!$this->Embutida_call || $this->sc_evento == "novo" || $this->sc_evento == "insert" || $this->sc_evento == "incluir")) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on") ? '' : 'display: none;';
?>
         <div class="scBtnGrpText scBtnGrpClick"  style="<?php echo $sCondStyle; ?>" id="gbl_sc_b_ins_t">
<?php echo nmButtonOutput($this->arr_buttons, "bincluir", "nm_atualiza ('incluir');", "nm_atualiza ('incluir');", "sc_b_ins_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-20", "", "group_2_t");?>
  </div>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!$this->Embutida_call || $this->sc_evento == "novo" || $this->sc_evento == "insert" || $this->sc_evento == "incluir")) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on" && $this->nmgp_botoes['cancel'] == "on") && ($this->nm_flag_saida_novo != "S" || $this->nmgp_botoes['exit'] != "on") ? '' : 'display: none;';
?>
         <div class="scBtnGrpText scBtnGrpClick"  style="<?php echo $sCondStyle; ?>" id="gbl_sc_b_sai_t">
<?php echo nmButtonOutput($this->arr_buttons, "bcancelar", "" . $this->NM_cancel_insert_new . " document.F5.submit();", "" . $this->NM_cancel_insert_new . " document.F5.submit();", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-21", "", "group_2_t");?>
  </div>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['update'] == "on") ? '' : 'display: none;';
?>
         <div class="scBtnGrpText scBtnGrpClick"  style="<?php echo $sCondStyle; ?>" id="gbl_sc_b_upd_t">
<?php echo nmButtonOutput($this->arr_buttons, "balterar", "nm_atualiza ('alterar');", "nm_atualiza ('alterar');", "sc_b_upd_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-22", "", "group_2_t");?>
  </div>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['delete'] == "on") ? '' : 'display: none;';
?>
         <div class="scBtnGrpText scBtnGrpClick"  style="<?php echo $sCondStyle; ?>" id="gbl_sc_b_del_t">
<?php echo nmButtonOutput($this->arr_buttons, "bexcluir", "nm_atualiza ('excluir');", "nm_atualiza ('excluir');", "sc_b_del_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-23", "", "group_2_t");?>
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
<?php echo nmButtonOutput($this->arr_buttons, "bcopy", "nm_move ('clone');", "nm_move ('clone');", "sc_b_clone_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-25", "", "group_2_t");?>
  </div>
 
<?php
        $NM_btn = true;
    }
?>
 </td></tr>
</table>
<?php
    if ('' != $this->url_webhelp) {
        $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bhelp", "window.open('" . $this->url_webhelp. "', '', 'resizable, scrollbars'); ", "window.open('" . $this->url_webhelp. "', '', 'resizable, scrollbars'); ", "", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && ($nm_apl_dependente != 1 || $this->nm_Start_new) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['run_iframe'] != "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = (($this->nm_flag_saida_novo == "S" || ($this->nm_Start_new && !$this->aba_iframe)) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "document.F5.action='" . $nm_url_saida. "'; document.F5.submit();", "document.F5.action='" . $nm_url_saida. "'; document.F5.submit();", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-26", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['run_iframe'] == "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = ($this->nm_flag_saida_novo == "S" && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "document.F5.action='" . $nm_url_saida. "'; document.F5.submit();", "document.F5.action='" . $nm_url_saida. "'; document.F5.submit();", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-27", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-28", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-29", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-30", "", "");?>
 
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['empty_filter'] = true;
       }
  }
  else
  {
?>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_0"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_0" class="scFormTable" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf0\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>DATOS BASICOS<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['proceso']))
   {
       $this->nm_new_label['proceso'] = "PROCESO";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $proceso = $this->proceso;
   $sStyleHidden_proceso = '';
   if (isset($this->nmgp_cmp_hidden['proceso']) && $this->nmgp_cmp_hidden['proceso'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['proceso']);
       $sStyleHidden_proceso = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_proceso = 'display: none;';
   $sStyleReadInp_proceso = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['proceso']) && $this->nmgp_cmp_readonly['proceso'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['proceso']);
       $sStyleReadLab_proceso = '';
       $sStyleReadInp_proceso = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['proceso']) && $this->nmgp_cmp_hidden['proceso'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="proceso" value="<?php echo $this->form_encode_input($this->proceso) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_proceso_line" id="hidden_field_data_proceso" style="<?php echo $sStyleHidden_proceso; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_proceso_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_proceso_label"><span id="id_label_proceso"><?php echo $this->nm_new_label['proceso']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['proceso']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['proceso'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["proceso"]) &&  $this->nmgp_cmp_readonly["proceso"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_proceso']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_proceso'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_proceso']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_proceso'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_proceso']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_proceso'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_proceso']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_proceso'] = array(); 
    }

   $old_value_nivel_probabilidad = $this->nivel_probabilidad;
   $old_value_nivel_riesgo = $this->nivel_riesgo;
   $old_value_num_expuestos = $this->num_expuestos;
   $this->nm_tira_formatacao();


   $unformatted_value_nivel_probabilidad = $this->nivel_probabilidad;
   $unformatted_value_nivel_riesgo = $this->nivel_riesgo;
   $unformatted_value_num_expuestos = $this->num_expuestos;

   $controles_val_str = "''";
   if (!empty($this->controles))
   {
       if (is_array($this->controles))
       {
           $Tmp_array = $this->controles;
       }
       else
       {
           $Tmp_array = explode(";", $this->controles);
       }
       $controles_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $controles_val_str)
          {
             $controles_val_str .= ", ";
          }
          $controles_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $detalle_control_val_str = "''";
   if (!empty($this->detalle_control))
   {
       if (is_array($this->detalle_control))
       {
           $Tmp_array = $this->detalle_control;
       }
       else
       {
           $Tmp_array = explode(";", $this->detalle_control);
       }
       $detalle_control_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $detalle_control_val_str)
          {
             $detalle_control_val_str .= ", ";
          }
          $detalle_control_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id, nombre  FROM procesos  ORDER BY nombre";

   $this->nivel_probabilidad = $old_value_nivel_probabilidad;
   $this->nivel_riesgo = $old_value_nivel_riesgo;
   $this->num_expuestos = $old_value_num_expuestos;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_proceso'][] = $rs->fields[0];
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
   $proceso_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->proceso_1))
          {
              foreach ($this->proceso_1 as $tmp_proceso)
              {
                  if (trim($tmp_proceso) === trim($cadaselect[1])) { $proceso_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->proceso) === trim($cadaselect[1])) { $proceso_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="proceso" value="<?php echo $this->form_encode_input($proceso) . "\">" . $proceso_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_proceso();
   $x = 0 ; 
   $proceso_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->proceso_1))
          {
              foreach ($this->proceso_1 as $tmp_proceso)
              {
                  if (trim($tmp_proceso) === trim($cadaselect[1])) { $proceso_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->proceso) === trim($cadaselect[1])) { $proceso_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($proceso_look))
          {
              $proceso_look = $this->proceso;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_proceso\" class=\"css_proceso_line\" style=\"" .  $sStyleReadLab_proceso . "\">" . $this->form_encode_input($proceso_look) . "</span><span id=\"id_read_off_proceso\" style=\"" . $sStyleReadInp_proceso . "\">";
   echo " <span id=\"idAjaxSelect_proceso\"><select class=\"sc-js-input scFormObjectOdd css_proceso_obj\" style=\"\" id=\"id_sc_field_proceso\" name=\"proceso\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_proceso'][] = ''; 
   echo "  <option value=\"\"></option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->proceso) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->proceso)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_proceso_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_proceso_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['area']))
   {
       $this->nm_new_label['area'] = "AREA";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $area = $this->area;
   $sStyleHidden_area = '';
   if (isset($this->nmgp_cmp_hidden['area']) && $this->nmgp_cmp_hidden['area'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['area']);
       $sStyleHidden_area = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_area = 'display: none;';
   $sStyleReadInp_area = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['area']) && $this->nmgp_cmp_readonly['area'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['area']);
       $sStyleReadLab_area = '';
       $sStyleReadInp_area = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['area']) && $this->nmgp_cmp_hidden['area'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="area" value="<?php echo $this->form_encode_input($this->area) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_area_line" id="hidden_field_data_area" style="<?php echo $sStyleHidden_area; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_area_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_area_label"><span id="id_label_area"><?php echo $this->nm_new_label['area']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['area']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['area'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["area"]) &&  $this->nmgp_cmp_readonly["area"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_area']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_area'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_area']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_area'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_area']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_area'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_area']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_area'] = array(); 
    }

   $old_value_nivel_probabilidad = $this->nivel_probabilidad;
   $old_value_nivel_riesgo = $this->nivel_riesgo;
   $old_value_num_expuestos = $this->num_expuestos;
   $this->nm_tira_formatacao();


   $unformatted_value_nivel_probabilidad = $this->nivel_probabilidad;
   $unformatted_value_nivel_riesgo = $this->nivel_riesgo;
   $unformatted_value_num_expuestos = $this->num_expuestos;

   $controles_val_str = "''";
   if (!empty($this->controles))
   {
       if (is_array($this->controles))
       {
           $Tmp_array = $this->controles;
       }
       else
       {
           $Tmp_array = explode(";", $this->controles);
       }
       $controles_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $controles_val_str)
          {
             $controles_val_str .= ", ";
          }
          $controles_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $detalle_control_val_str = "''";
   if (!empty($this->detalle_control))
   {
       if (is_array($this->detalle_control))
       {
           $Tmp_array = $this->detalle_control;
       }
       else
       {
           $Tmp_array = explode(";", $this->detalle_control);
       }
       $detalle_control_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $detalle_control_val_str)
          {
             $detalle_control_val_str .= ", ";
          }
          $detalle_control_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id, descripcion  FROM area_lugar_empresa  ORDER BY descripcion";

   $this->nivel_probabilidad = $old_value_nivel_probabilidad;
   $this->nivel_riesgo = $old_value_nivel_riesgo;
   $this->num_expuestos = $old_value_num_expuestos;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_area'][] = $rs->fields[0];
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
   $area_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->area_1))
          {
              foreach ($this->area_1 as $tmp_area)
              {
                  if (trim($tmp_area) === trim($cadaselect[1])) { $area_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->area) === trim($cadaselect[1])) { $area_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="area" value="<?php echo $this->form_encode_input($area) . "\">" . $area_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_area();
   $x = 0 ; 
   $area_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->area_1))
          {
              foreach ($this->area_1 as $tmp_area)
              {
                  if (trim($tmp_area) === trim($cadaselect[1])) { $area_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->area) === trim($cadaselect[1])) { $area_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($area_look))
          {
              $area_look = $this->area;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_area\" class=\"css_area_line\" style=\"" .  $sStyleReadLab_area . "\">" . $this->form_encode_input($area_look) . "</span><span id=\"id_read_off_area\" style=\"" . $sStyleReadInp_area . "\">";
   echo " <span id=\"idAjaxSelect_area\"><select class=\"sc-js-input scFormObjectOdd css_area_obj\" style=\"\" id=\"id_sc_field_area\" name=\"area\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_area'][] = ''; 
   echo "  <option value=\"\"></option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->area) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->area)) 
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
   if (isset($this->Ini->sc_lig_md5["form_area_lugar_empresa"]) && $this->Ini->sc_lig_md5["form_area_lugar_empresa"] == "S") {
       $Parms_Lig  = "nm_evt_ret_edit*scindo_ajax_form_identifica_analiza_peligro_mob_lkpedt_refresh_area*scoutnmgp_url_saida*scin*scoutsc_redir_atualiz*scinok*scout";
       $Md5_Lig    = "@SC_par@" . $this->form_encode_input($this->Ini->sc_page) . "@SC_par@form_identifica_analiza_peligro_mob@SC_par@" . md5($Parms_Lig);
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lig_Md5'][md5($Parms_Lig)] = $Parms_Lig;
   } else {
       $Md5_Lig  = "nm_evt_ret_edit*scindo_ajax_form_identifica_analiza_peligro_mob_lkpedt_refresh_area*scoutnmgp_url_saida*scin*scoutsc_redir_atualiz*scinok*scout";
   }
 ?><?php echo nmButtonOutput($this->arr_buttons, "bform_lookuplink", "nm_submit_cap('" . $this->Ini->link_form_area_lugar_empresa_edit. "', '" . $Md5_Lig . "')", "nm_submit_cap('" . $this->Ini->link_form_area_lugar_empresa_edit. "', '" . $Md5_Lig . "')", "fldedt_area", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php    echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_area_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_area_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['idcargo']))
   {
       $this->nm_new_label['idcargo'] = "CARGO";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $idcargo = $this->idcargo;
   $sStyleHidden_idcargo = '';
   if (isset($this->nmgp_cmp_hidden['idcargo']) && $this->nmgp_cmp_hidden['idcargo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['idcargo']);
       $sStyleHidden_idcargo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_idcargo = 'display: none;';
   $sStyleReadInp_idcargo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['idcargo']) && $this->nmgp_cmp_readonly['idcargo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['idcargo']);
       $sStyleReadLab_idcargo = '';
       $sStyleReadInp_idcargo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['idcargo']) && $this->nmgp_cmp_hidden['idcargo'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="idcargo" value="<?php echo $this->form_encode_input($this->idcargo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_idcargo_line" id="hidden_field_data_idcargo" style="<?php echo $sStyleHidden_idcargo; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_idcargo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_idcargo_label"><span id="id_label_idcargo"><?php echo $this->nm_new_label['idcargo']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['idcargo']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['idcargo'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["idcargo"]) &&  $this->nmgp_cmp_readonly["idcargo"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_idcargo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_idcargo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_idcargo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_idcargo'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_idcargo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_idcargo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_idcargo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_idcargo'] = array(); 
    }

   $old_value_nivel_probabilidad = $this->nivel_probabilidad;
   $old_value_nivel_riesgo = $this->nivel_riesgo;
   $old_value_num_expuestos = $this->num_expuestos;
   $this->nm_tira_formatacao();


   $unformatted_value_nivel_probabilidad = $this->nivel_probabilidad;
   $unformatted_value_nivel_riesgo = $this->nivel_riesgo;
   $unformatted_value_num_expuestos = $this->num_expuestos;

   $controles_val_str = "''";
   if (!empty($this->controles))
   {
       if (is_array($this->controles))
       {
           $Tmp_array = $this->controles;
       }
       else
       {
           $Tmp_array = explode(";", $this->controles);
       }
       $controles_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $controles_val_str)
          {
             $controles_val_str .= ", ";
          }
          $controles_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $detalle_control_val_str = "''";
   if (!empty($this->detalle_control))
   {
       if (is_array($this->detalle_control))
       {
           $Tmp_array = $this->detalle_control;
       }
       else
       {
           $Tmp_array = explode(";", $this->detalle_control);
       }
       $detalle_control_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $detalle_control_val_str)
          {
             $detalle_control_val_str .= ", ";
          }
          $detalle_control_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_cargo, Nombre  FROM cargos  ORDER BY Nombre";

   $this->nivel_probabilidad = $old_value_nivel_probabilidad;
   $this->nivel_riesgo = $old_value_nivel_riesgo;
   $this->num_expuestos = $old_value_num_expuestos;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_idcargo'][] = $rs->fields[0];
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
   $idcargo_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->idcargo_1))
          {
              foreach ($this->idcargo_1 as $tmp_idcargo)
              {
                  if (trim($tmp_idcargo) === trim($cadaselect[1])) { $idcargo_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->idcargo) === trim($cadaselect[1])) { $idcargo_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="idcargo" value="<?php echo $this->form_encode_input($idcargo) . "\">" . $idcargo_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_idcargo();
   $x = 0 ; 
   $idcargo_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->idcargo_1))
          {
              foreach ($this->idcargo_1 as $tmp_idcargo)
              {
                  if (trim($tmp_idcargo) === trim($cadaselect[1])) { $idcargo_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->idcargo) === trim($cadaselect[1])) { $idcargo_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($idcargo_look))
          {
              $idcargo_look = $this->idcargo;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_idcargo\" class=\"css_idcargo_line\" style=\"" .  $sStyleReadLab_idcargo . "\">" . $this->form_encode_input($idcargo_look) . "</span><span id=\"id_read_off_idcargo\" style=\"" . $sStyleReadInp_idcargo . "\">";
   echo " <span id=\"idAjaxSelect_idcargo\"><select class=\"sc-js-input scFormObjectOdd css_idcargo_obj\" style=\"\" id=\"id_sc_field_idcargo\" name=\"idcargo\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_idcargo'][] = ''; 
   echo "  <option value=\"\"></option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->idcargo) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->idcargo)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_idcargo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_idcargo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['idfuncion']))
   {
       $this->nm_new_label['idfuncion'] = "TAREA";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $idfuncion = $this->idfuncion;
   $sStyleHidden_idfuncion = '';
   if (isset($this->nmgp_cmp_hidden['idfuncion']) && $this->nmgp_cmp_hidden['idfuncion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['idfuncion']);
       $sStyleHidden_idfuncion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_idfuncion = 'display: none;';
   $sStyleReadInp_idfuncion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['idfuncion']) && $this->nmgp_cmp_readonly['idfuncion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['idfuncion']);
       $sStyleReadLab_idfuncion = '';
       $sStyleReadInp_idfuncion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['idfuncion']) && $this->nmgp_cmp_hidden['idfuncion'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="idfuncion" value="<?php echo $this->form_encode_input($this->idfuncion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_idfuncion_line" id="hidden_field_data_idfuncion" style="<?php echo $sStyleHidden_idfuncion; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_idfuncion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_idfuncion_label"><span id="id_label_idfuncion"><?php echo $this->nm_new_label['idfuncion']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['idfuncion']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['idfuncion'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["idfuncion"]) &&  $this->nmgp_cmp_readonly["idfuncion"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_idfuncion']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_idfuncion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_idfuncion']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_idfuncion'] = array(); 
}
if ($this->idcargo != "")
{ 
   $this->nm_clear_val("idcargo");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_idfuncion']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_idfuncion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_idfuncion']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_idfuncion'] = array(); 
    }

   $old_value_nivel_probabilidad = $this->nivel_probabilidad;
   $old_value_nivel_riesgo = $this->nivel_riesgo;
   $old_value_num_expuestos = $this->num_expuestos;
   $this->nm_tira_formatacao();


   $unformatted_value_nivel_probabilidad = $this->nivel_probabilidad;
   $unformatted_value_nivel_riesgo = $this->nivel_riesgo;
   $unformatted_value_num_expuestos = $this->num_expuestos;

   $nm_comando = "SELECT iddetalle, (SELECT descripcion FROM funciones where id_funciones = id_funcion) FROM detalle_cargo_func  where id_cargo=$this->idcargo ORDER BY texto_funcion";

   $this->nivel_probabilidad = $old_value_nivel_probabilidad;
   $this->nivel_riesgo = $old_value_nivel_riesgo;
   $this->num_expuestos = $old_value_num_expuestos;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_idfuncion'][] = $rs->fields[0];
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
   $idfuncion_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->idfuncion_1))
          {
              foreach ($this->idfuncion_1 as $tmp_idfuncion)
              {
                  if (trim($tmp_idfuncion) === trim($cadaselect[1])) { $idfuncion_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->idfuncion) === trim($cadaselect[1])) { $idfuncion_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="idfuncion" value="<?php echo $this->form_encode_input($idfuncion) . "\">" . $idfuncion_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_idfuncion();
   $x = 0 ; 
   $idfuncion_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->idfuncion_1))
          {
              foreach ($this->idfuncion_1 as $tmp_idfuncion)
              {
                  if (trim($tmp_idfuncion) === trim($cadaselect[1])) { $idfuncion_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->idfuncion) === trim($cadaselect[1])) { $idfuncion_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($idfuncion_look))
          {
              $idfuncion_look = $this->idfuncion;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_idfuncion\" class=\"css_idfuncion_line\" style=\"" .  $sStyleReadLab_idfuncion . "\">" . $this->form_encode_input($idfuncion_look) . "</span><span id=\"id_read_off_idfuncion\" style=\"" . $sStyleReadInp_idfuncion . "\">";
   echo " <span id=\"idAjaxSelect_idfuncion\"><select class=\"sc-js-input scFormObjectOdd css_idfuncion_obj\" style=\"\" id=\"id_sc_field_idfuncion\" name=\"idfuncion\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_idfuncion'][] = ''; 
   echo "  <option value=\"\"></option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->idfuncion) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->idfuncion)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_idfuncion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_idfuncion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['rutina']))
    {
        $this->nm_new_label['rutina'] = "RUTINA";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $rutina = $this->rutina;
   $sStyleHidden_rutina = '';
   if (isset($this->nmgp_cmp_hidden['rutina']) && $this->nmgp_cmp_hidden['rutina'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['rutina']);
       $sStyleHidden_rutina = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_rutina = 'display: none;';
   $sStyleReadInp_rutina = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['rutina']) && $this->nmgp_cmp_readonly['rutina'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['rutina']);
       $sStyleReadLab_rutina = '';
       $sStyleReadInp_rutina = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['rutina']) && $this->nmgp_cmp_hidden['rutina'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="rutina" value="<?php echo $this->form_encode_input($rutina) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_rutina_line" id="hidden_field_data_rutina" style="<?php echo $sStyleHidden_rutina; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_rutina_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_rutina_label"><span id="id_label_rutina"><?php echo $this->nm_new_label['rutina']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['rutina']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['rutina'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["rutina"]) &&  $this->nmgp_cmp_readonly["rutina"] == "on") { 

 if ("1" == $this->rutina) { $rutina_look = "RUTINARIA";} 
 if ("2" == $this->rutina) { $rutina_look = "NO RUTINARIA";} 
?>
<input type="hidden" name="rutina" value="<?php echo $this->form_encode_input($rutina) . "\">" . $rutina_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->rutina) { $rutina_look = "RUTINARIA";} 
 if ("2" == $this->rutina) { $rutina_look = "NO RUTINARIA";} 
?>
<span id="id_read_on_rutina"  class="css_rutina_line" style="<?php echo $sStyleReadLab_rutina; ?>"><?php echo $this->form_encode_input($rutina_look); ?></span><span id="id_read_off_rutina" class="css_rutina_line" style="<?php echo $sStyleReadInp_rutina; ?>"><div id="idAjaxRadio_rutina" style="display: inline-block"  class="css_rutina_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_rutina_line"><?php $tempOptionId = "id-opt-rutina" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-rutina sc-ui-radio-rutina" type=radio name="rutina" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_rutina'][] = '1'; ?>
<?php  if ("1" == $this->rutina)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">RUTINARIA</label></TD>
  <TD class="scFormDataFontOdd css_rutina_line"><?php $tempOptionId = "id-opt-rutina" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-rutina sc-ui-radio-rutina" type=radio name="rutina" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_rutina'][] = '2'; ?>
<?php  if ("2" == $this->rutina)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">NO RUTINARIA</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_rutina_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_rutina_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_rutina_dumb = ('' == $sStyleHidden_rutina) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_rutina_dumb" style="<?php echo $sStyleHidden_rutina_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_1"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_1"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_1" class="scFormTable" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf1\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>PELIGRO<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['descripcion']))
   {
       $this->nm_new_label['descripcion'] = "DESCRIPCION";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $descripcion = $this->descripcion;
   $sStyleHidden_descripcion = '';
   if (isset($this->nmgp_cmp_hidden['descripcion']) && $this->nmgp_cmp_hidden['descripcion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['descripcion']);
       $sStyleHidden_descripcion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_descripcion = 'display: none;';
   $sStyleReadInp_descripcion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['descripcion']) && $this->nmgp_cmp_readonly['descripcion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['descripcion']);
       $sStyleReadLab_descripcion = '';
       $sStyleReadInp_descripcion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['descripcion']) && $this->nmgp_cmp_hidden['descripcion'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="descripcion" value="<?php echo $this->form_encode_input($this->descripcion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_descripcion_line" id="hidden_field_data_descripcion" style="<?php echo $sStyleHidden_descripcion; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_descripcion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_descripcion_label"><span id="id_label_descripcion"><?php echo $this->nm_new_label['descripcion']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['descripcion']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['descripcion'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["descripcion"]) &&  $this->nmgp_cmp_readonly["descripcion"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_descripcion']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_descripcion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_descripcion']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_descripcion'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_descripcion']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_descripcion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_descripcion']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_descripcion'] = array(); 
    }

   $old_value_nivel_probabilidad = $this->nivel_probabilidad;
   $old_value_nivel_riesgo = $this->nivel_riesgo;
   $old_value_num_expuestos = $this->num_expuestos;
   $this->nm_tira_formatacao();


   $unformatted_value_nivel_probabilidad = $this->nivel_probabilidad;
   $unformatted_value_nivel_riesgo = $this->nivel_riesgo;
   $unformatted_value_num_expuestos = $this->num_expuestos;

   $controles_val_str = "''";
   if (!empty($this->controles))
   {
       if (is_array($this->controles))
       {
           $Tmp_array = $this->controles;
       }
       else
       {
           $Tmp_array = explode(";", $this->controles);
       }
       $controles_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $controles_val_str)
          {
             $controles_val_str .= ", ";
          }
          $controles_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $detalle_control_val_str = "''";
   if (!empty($this->detalle_control))
   {
       if (is_array($this->detalle_control))
       {
           $Tmp_array = $this->detalle_control;
       }
       else
       {
           $Tmp_array = explode(";", $this->detalle_control);
       }
       $detalle_control_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $detalle_control_val_str)
          {
             $detalle_control_val_str .= ", ";
          }
          $detalle_control_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id, nombre_riesgo  FROM peligro_riesgos  ORDER BY nombre_riesgo";

   $this->nivel_probabilidad = $old_value_nivel_probabilidad;
   $this->nivel_riesgo = $old_value_nivel_riesgo;
   $this->num_expuestos = $old_value_num_expuestos;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_descripcion'][] = $rs->fields[0];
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
   $descripcion_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->descripcion_1))
          {
              foreach ($this->descripcion_1 as $tmp_descripcion)
              {
                  if (trim($tmp_descripcion) === trim($cadaselect[1])) { $descripcion_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->descripcion) === trim($cadaselect[1])) { $descripcion_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="descripcion" value="<?php echo $this->form_encode_input($descripcion) . "\">" . $descripcion_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_descripcion();
   $x = 0 ; 
   $descripcion_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->descripcion_1))
          {
              foreach ($this->descripcion_1 as $tmp_descripcion)
              {
                  if (trim($tmp_descripcion) === trim($cadaselect[1])) { $descripcion_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->descripcion) === trim($cadaselect[1])) { $descripcion_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($descripcion_look))
          {
              $descripcion_look = $this->descripcion;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_descripcion\" class=\"css_descripcion_line\" style=\"" .  $sStyleReadLab_descripcion . "\">" . $this->form_encode_input($descripcion_look) . "</span><span id=\"id_read_off_descripcion\" style=\"" . $sStyleReadInp_descripcion . "\">";
   echo " <span id=\"idAjaxSelect_descripcion\"><select class=\"sc-js-input scFormObjectOdd css_descripcion_obj\" style=\"\" id=\"id_sc_field_descripcion\" name=\"descripcion\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_descripcion'][] = ''; 
   echo "  <option value=\"\"></option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->descripcion) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->descripcion)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_descripcion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_descripcion_text"></span></td></tr></table></td></tr></table> </TD>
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
       $this->nm_new_label['tipo'] = "CLASE DE PELIGRO";
   }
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
<?php if (isset($this->nmgp_cmp_hidden['tipo']) && $this->nmgp_cmp_hidden['tipo'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="tipo" value="<?php echo $this->form_encode_input($this->tipo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tipo_line" id="hidden_field_data_tipo" style="<?php echo $sStyleHidden_tipo; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tipo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tipo_label"><span id="id_label_tipo"><?php echo $this->nm_new_label['tipo']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['tipo']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['tipo'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo"]) &&  $this->nmgp_cmp_readonly["tipo"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_tipo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_tipo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_tipo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_tipo'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_tipo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_tipo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_tipo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_tipo'] = array(); 
    }

   $old_value_nivel_probabilidad = $this->nivel_probabilidad;
   $old_value_nivel_riesgo = $this->nivel_riesgo;
   $old_value_num_expuestos = $this->num_expuestos;
   $this->nm_tira_formatacao();


   $unformatted_value_nivel_probabilidad = $this->nivel_probabilidad;
   $unformatted_value_nivel_riesgo = $this->nivel_riesgo;
   $unformatted_value_num_expuestos = $this->num_expuestos;

   $controles_val_str = "''";
   if (!empty($this->controles))
   {
       if (is_array($this->controles))
       {
           $Tmp_array = $this->controles;
       }
       else
       {
           $Tmp_array = explode(";", $this->controles);
       }
       $controles_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $controles_val_str)
          {
             $controles_val_str .= ", ";
          }
          $controles_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $detalle_control_val_str = "''";
   if (!empty($this->detalle_control))
   {
       if (is_array($this->detalle_control))
       {
           $Tmp_array = $this->detalle_control;
       }
       else
       {
           $Tmp_array = explode(";", $this->detalle_control);
       }
       $detalle_control_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $detalle_control_val_str)
          {
             $detalle_control_val_str .= ", ";
          }
          $detalle_control_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_tipopeli, tipopeligro  FROM peligros_tipo  ORDER BY tipopeligro";

   $this->nivel_probabilidad = $old_value_nivel_probabilidad;
   $this->nivel_riesgo = $old_value_nivel_riesgo;
   $this->num_expuestos = $old_value_num_expuestos;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_tipo'][] = $rs->fields[0];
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
   $tipo_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tipo_1))
          {
              foreach ($this->tipo_1 as $tmp_tipo)
              {
                  if (trim($tmp_tipo) === trim($cadaselect[1])) { $tipo_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tipo) === trim($cadaselect[1])) { $tipo_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="tipo" value="<?php echo $this->form_encode_input($tipo) . "\">" . $tipo_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_tipo();
   $x = 0 ; 
   $tipo_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tipo_1))
          {
              foreach ($this->tipo_1 as $tmp_tipo)
              {
                  if (trim($tmp_tipo) === trim($cadaselect[1])) { $tipo_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tipo) === trim($cadaselect[1])) { $tipo_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($tipo_look))
          {
              $tipo_look = $this->tipo;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_tipo\" class=\"css_tipo_line\" style=\"" .  $sStyleReadLab_tipo . "\">" . $this->form_encode_input($tipo_look) . "</span><span id=\"id_read_off_tipo\" style=\"" . $sStyleReadInp_tipo . "\">";
   echo " <span id=\"idAjaxSelect_tipo\"><select class=\"sc-js-input scFormObjectOdd css_tipo_obj\" style=\"\" id=\"id_sc_field_tipo\" name=\"tipo\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_tipo'][] = ''; 
   echo "  <option value=\"\"></option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->tipo) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->tipo)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['clase']))
   {
       $this->nm_new_label['clase'] = "PELIGRO";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $clase = $this->clase;
   $sStyleHidden_clase = '';
   if (isset($this->nmgp_cmp_hidden['clase']) && $this->nmgp_cmp_hidden['clase'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['clase']);
       $sStyleHidden_clase = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_clase = 'display: none;';
   $sStyleReadInp_clase = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['clase']) && $this->nmgp_cmp_readonly['clase'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['clase']);
       $sStyleReadLab_clase = '';
       $sStyleReadInp_clase = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['clase']) && $this->nmgp_cmp_hidden['clase'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="clase" value="<?php echo $this->form_encode_input($this->clase) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_clase_line" id="hidden_field_data_clase" style="<?php echo $sStyleHidden_clase; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_clase_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_clase_label"><span id="id_label_clase"><?php echo $this->nm_new_label['clase']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['clase']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['clase'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["clase"]) &&  $this->nmgp_cmp_readonly["clase"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_clase']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_clase'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_clase']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_clase'] = array(); 
}
if ($this->tipo != "")
{ 
   $this->nm_clear_val("tipo");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_clase']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_clase'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_clase']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_clase'] = array(); 
    }

   $old_value_nivel_probabilidad = $this->nivel_probabilidad;
   $old_value_nivel_riesgo = $this->nivel_riesgo;
   $old_value_num_expuestos = $this->num_expuestos;
   $this->nm_tira_formatacao();


   $unformatted_value_nivel_probabilidad = $this->nivel_probabilidad;
   $unformatted_value_nivel_riesgo = $this->nivel_riesgo;
   $unformatted_value_num_expuestos = $this->num_expuestos;

   $nm_comando = "SELECT id_peligro, descripcion  FROM peligros_clase  where id_tipopeligro=$this->tipo ORDER BY descripcion";

   $this->nivel_probabilidad = $old_value_nivel_probabilidad;
   $this->nivel_riesgo = $old_value_nivel_riesgo;
   $this->num_expuestos = $old_value_num_expuestos;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_clase'][] = $rs->fields[0];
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
   $clase_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->clase_1))
          {
              foreach ($this->clase_1 as $tmp_clase)
              {
                  if (trim($tmp_clase) === trim($cadaselect[1])) { $clase_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->clase) === trim($cadaselect[1])) { $clase_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="clase" value="<?php echo $this->form_encode_input($clase) . "\">" . $clase_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_clase();
   $x = 0 ; 
   $clase_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->clase_1))
          {
              foreach ($this->clase_1 as $tmp_clase)
              {
                  if (trim($tmp_clase) === trim($cadaselect[1])) { $clase_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->clase) === trim($cadaselect[1])) { $clase_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($clase_look))
          {
              $clase_look = $this->clase;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_clase\" class=\"css_clase_line\" style=\"" .  $sStyleReadLab_clase . "\">" . $this->form_encode_input($clase_look) . "</span><span id=\"id_read_off_clase\" style=\"" . $sStyleReadInp_clase . "\">";
   echo " <span id=\"idAjaxSelect_clase\"><select class=\"sc-js-input scFormObjectOdd css_clase_obj\" style=\"\" id=\"id_sc_field_clase\" name=\"clase\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_clase'][] = ''; 
   echo "  <option value=\"\"></option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->clase) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->clase)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_clase_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_clase_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['efectos']))
    {
        $this->nm_new_label['efectos'] = "EFECTOS POSIBLES";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $efectos = $this->efectos;
   $sStyleHidden_efectos = '';
   if (isset($this->nmgp_cmp_hidden['efectos']) && $this->nmgp_cmp_hidden['efectos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['efectos']);
       $sStyleHidden_efectos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_efectos = 'display: none;';
   $sStyleReadInp_efectos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['efectos']) && $this->nmgp_cmp_readonly['efectos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['efectos']);
       $sStyleReadLab_efectos = '';
       $sStyleReadInp_efectos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['efectos']) && $this->nmgp_cmp_hidden['efectos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="efectos" value="<?php echo $this->form_encode_input($efectos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_efectos_line" id="hidden_field_data_efectos" style="<?php echo $sStyleHidden_efectos; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_efectos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_efectos_label"><span id="id_label_efectos"><?php echo $this->nm_new_label['efectos']; ?></span></span><br><input type="hidden" name="efectos" value="<?php echo $this->form_encode_input($efectos); ?>"><span id="id_ajax_label_efectos"><?php echo nl2br($efectos); ?></span>

<?php
$efectos_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($efectos));

?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_efectos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_efectos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_efectos_dumb = ('' == $sStyleHidden_efectos) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_efectos_dumb" style="<?php echo $sStyleHidden_efectos_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_2"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_2"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_2" class="scFormTable" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf2\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>CONTROLES EXISTENTES<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['control_fuente']))
    {
        $this->nm_new_label['control_fuente'] = "CONTROL FUENTES";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $control_fuente = $this->control_fuente;
   $sStyleHidden_control_fuente = '';
   if (isset($this->nmgp_cmp_hidden['control_fuente']) && $this->nmgp_cmp_hidden['control_fuente'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['control_fuente']);
       $sStyleHidden_control_fuente = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_control_fuente = 'display: none;';
   $sStyleReadInp_control_fuente = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['control_fuente']) && $this->nmgp_cmp_readonly['control_fuente'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['control_fuente']);
       $sStyleReadLab_control_fuente = '';
       $sStyleReadInp_control_fuente = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['control_fuente']) && $this->nmgp_cmp_hidden['control_fuente'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="control_fuente" value="<?php echo $this->form_encode_input($control_fuente) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_control_fuente_line" id="hidden_field_data_control_fuente" style="<?php echo $sStyleHidden_control_fuente; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_control_fuente_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_control_fuente_label"><span id="id_label_control_fuente"><?php echo $this->nm_new_label['control_fuente']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['control_fuente']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['control_fuente'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php
$control_fuente_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($control_fuente));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["control_fuente"]) &&  $this->nmgp_cmp_readonly["control_fuente"] == "on") { 

 ?>
<input type="hidden" name="control_fuente" value="<?php echo $this->form_encode_input($control_fuente) . "\">" . $control_fuente_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_control_fuente" class="sc-ui-readonly-control_fuente css_control_fuente_line" style="<?php echo $sStyleReadLab_control_fuente; ?>"><?php echo $this->form_encode_input($control_fuente_val); ?></span><span id="id_read_off_control_fuente" style="white-space: nowrap;<?php echo $sStyleReadInp_control_fuente; ?>">
 <textarea  class="sc-js-input scFormObjectOdd css_control_fuente_obj" style="white-space: pre-wrap;" name="control_fuente" id="id_sc_field_control_fuente" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $control_fuente; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_control_fuente_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_control_fuente_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['control_medio']))
    {
        $this->nm_new_label['control_medio'] = "CONTROL MEDIO";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $control_medio = $this->control_medio;
   $sStyleHidden_control_medio = '';
   if (isset($this->nmgp_cmp_hidden['control_medio']) && $this->nmgp_cmp_hidden['control_medio'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['control_medio']);
       $sStyleHidden_control_medio = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_control_medio = 'display: none;';
   $sStyleReadInp_control_medio = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['control_medio']) && $this->nmgp_cmp_readonly['control_medio'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['control_medio']);
       $sStyleReadLab_control_medio = '';
       $sStyleReadInp_control_medio = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['control_medio']) && $this->nmgp_cmp_hidden['control_medio'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="control_medio" value="<?php echo $this->form_encode_input($control_medio) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_control_medio_line" id="hidden_field_data_control_medio" style="<?php echo $sStyleHidden_control_medio; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_control_medio_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_control_medio_label"><span id="id_label_control_medio"><?php echo $this->nm_new_label['control_medio']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['control_medio']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['control_medio'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php
$control_medio_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($control_medio));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["control_medio"]) &&  $this->nmgp_cmp_readonly["control_medio"] == "on") { 

 ?>
<input type="hidden" name="control_medio" value="<?php echo $this->form_encode_input($control_medio) . "\">" . $control_medio_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_control_medio" class="sc-ui-readonly-control_medio css_control_medio_line" style="<?php echo $sStyleReadLab_control_medio; ?>"><?php echo $this->form_encode_input($control_medio_val); ?></span><span id="id_read_off_control_medio" style="white-space: nowrap;<?php echo $sStyleReadInp_control_medio; ?>">
 <textarea  class="sc-js-input scFormObjectOdd css_control_medio_obj" style="white-space: pre-wrap;" name="control_medio" id="id_sc_field_control_medio" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $control_medio; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_control_medio_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_control_medio_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['control_persona']))
    {
        $this->nm_new_label['control_persona'] = "CONTROL PERSONA";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $control_persona = $this->control_persona;
   $sStyleHidden_control_persona = '';
   if (isset($this->nmgp_cmp_hidden['control_persona']) && $this->nmgp_cmp_hidden['control_persona'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['control_persona']);
       $sStyleHidden_control_persona = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_control_persona = 'display: none;';
   $sStyleReadInp_control_persona = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['control_persona']) && $this->nmgp_cmp_readonly['control_persona'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['control_persona']);
       $sStyleReadLab_control_persona = '';
       $sStyleReadInp_control_persona = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['control_persona']) && $this->nmgp_cmp_hidden['control_persona'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="control_persona" value="<?php echo $this->form_encode_input($control_persona) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_control_persona_line" id="hidden_field_data_control_persona" style="<?php echo $sStyleHidden_control_persona; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_control_persona_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_control_persona_label"><span id="id_label_control_persona"><?php echo $this->nm_new_label['control_persona']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['control_persona']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['control_persona'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php
$control_persona_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($control_persona));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["control_persona"]) &&  $this->nmgp_cmp_readonly["control_persona"] == "on") { 

 ?>
<input type="hidden" name="control_persona" value="<?php echo $this->form_encode_input($control_persona) . "\">" . $control_persona_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_control_persona" class="sc-ui-readonly-control_persona css_control_persona_line" style="<?php echo $sStyleReadLab_control_persona; ?>"><?php echo $this->form_encode_input($control_persona_val); ?></span><span id="id_read_off_control_persona" style="white-space: nowrap;<?php echo $sStyleReadInp_control_persona; ?>">
 <textarea  class="sc-js-input scFormObjectOdd css_control_persona_obj" style="white-space: pre-wrap;" name="control_persona" id="id_sc_field_control_persona" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $control_persona; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_control_persona_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_control_persona_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_control_persona_dumb = ('' == $sStyleHidden_control_persona) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_control_persona_dumb" style="<?php echo $sStyleHidden_control_persona_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_3"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_3"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_3" class="scFormTable" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf3\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>EVALUACION DEL RIESGO<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['nivel_deficiencia']))
   {
       $this->nm_new_label['nivel_deficiencia'] = "NIVEL DE DEFICENCIA";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $nivel_deficiencia = $this->nivel_deficiencia;
   $sStyleHidden_nivel_deficiencia = '';
   if (isset($this->nmgp_cmp_hidden['nivel_deficiencia']) && $this->nmgp_cmp_hidden['nivel_deficiencia'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['nivel_deficiencia']);
       $sStyleHidden_nivel_deficiencia = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_nivel_deficiencia = 'display: none;';
   $sStyleReadInp_nivel_deficiencia = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['nivel_deficiencia']) && $this->nmgp_cmp_readonly['nivel_deficiencia'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['nivel_deficiencia']);
       $sStyleReadLab_nivel_deficiencia = '';
       $sStyleReadInp_nivel_deficiencia = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['nivel_deficiencia']) && $this->nmgp_cmp_hidden['nivel_deficiencia'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="nivel_deficiencia" value="<?php echo $this->form_encode_input($this->nivel_deficiencia) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_nivel_deficiencia_line" id="hidden_field_data_nivel_deficiencia" style="<?php echo $sStyleHidden_nivel_deficiencia; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_nivel_deficiencia_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_nivel_deficiencia_label"><span id="id_label_nivel_deficiencia"><?php echo $this->nm_new_label['nivel_deficiencia']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['nivel_deficiencia']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['nivel_deficiencia'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["nivel_deficiencia"]) &&  $this->nmgp_cmp_readonly["nivel_deficiencia"] == "on") { 

$nivel_deficiencia_look = "";
 if ($this->nivel_deficiencia == "2") { $nivel_deficiencia_look .= "2" ;} 
 if ($this->nivel_deficiencia == "6") { $nivel_deficiencia_look .= "6" ;} 
 if ($this->nivel_deficiencia == "10") { $nivel_deficiencia_look .= "10" ;} 
 if ($this->nivel_deficiencia == "0") { $nivel_deficiencia_look .= "No se asigna valor" ;} 
 if (empty($nivel_deficiencia_look)) { $nivel_deficiencia_look = $this->nivel_deficiencia; }
?>
<input type="hidden" name="nivel_deficiencia" value="<?php echo $this->form_encode_input($nivel_deficiencia) . "\">" . $nivel_deficiencia_look . ""; ?>
<?php } else { ?>
<?php

$nivel_deficiencia_look = "";
 if ($this->nivel_deficiencia == "2") { $nivel_deficiencia_look .= "2" ;} 
 if ($this->nivel_deficiencia == "6") { $nivel_deficiencia_look .= "6" ;} 
 if ($this->nivel_deficiencia == "10") { $nivel_deficiencia_look .= "10" ;} 
 if ($this->nivel_deficiencia == "0") { $nivel_deficiencia_look .= "No se asigna valor" ;} 
 if (empty($nivel_deficiencia_look)) { $nivel_deficiencia_look = $this->nivel_deficiencia; }
?>
<span id="id_read_on_nivel_deficiencia" class="css_nivel_deficiencia_line"  style="<?php echo $sStyleReadLab_nivel_deficiencia; ?>"><?php echo $this->form_encode_input($nivel_deficiencia_look); ?></span><span id="id_read_off_nivel_deficiencia" style="<?php echo $sStyleReadInp_nivel_deficiencia; ?>">
 <span id="idAjaxSelect_nivel_deficiencia"><select class="sc-js-input scFormObjectOdd css_nivel_deficiencia_obj" style="" id="id_sc_field_nivel_deficiencia" name="nivel_deficiencia" size="1" alt="{type: 'select', enterTab: false}">
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_nivel_deficiencia'][] = ''; ?>
 <option value=""></option>
 <option  value="2" <?php  if ($this->nivel_deficiencia == "2") { echo " selected" ;} ?>>2</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_nivel_deficiencia'][] = '2'; ?>
 <option  value="6" <?php  if ($this->nivel_deficiencia == "6") { echo " selected" ;} ?>>6</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_nivel_deficiencia'][] = '6'; ?>
 <option  value="10" <?php  if ($this->nivel_deficiencia == "10") { echo " selected" ;} ?>>10</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_nivel_deficiencia'][] = '10'; ?>
 <option  value="0" <?php  if ($this->nivel_deficiencia == "0") { echo " selected" ;} ?>>No se asigna valor</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_nivel_deficiencia'][] = '0'; ?>
 </select></span>
</span><?php  }?>
<span style="vertical-align: top; display: inline-block"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "nm_mostra_mens('nivel_deficiencia')", "nm_mostra_mens('nivel_deficiencia')", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_nivel_deficiencia_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_nivel_deficiencia_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['nivel_exposicion']))
   {
       $this->nm_new_label['nivel_exposicion'] = "NIVEL DE EXPOSICION";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $nivel_exposicion = $this->nivel_exposicion;
   $sStyleHidden_nivel_exposicion = '';
   if (isset($this->nmgp_cmp_hidden['nivel_exposicion']) && $this->nmgp_cmp_hidden['nivel_exposicion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['nivel_exposicion']);
       $sStyleHidden_nivel_exposicion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_nivel_exposicion = 'display: none;';
   $sStyleReadInp_nivel_exposicion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['nivel_exposicion']) && $this->nmgp_cmp_readonly['nivel_exposicion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['nivel_exposicion']);
       $sStyleReadLab_nivel_exposicion = '';
       $sStyleReadInp_nivel_exposicion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['nivel_exposicion']) && $this->nmgp_cmp_hidden['nivel_exposicion'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="nivel_exposicion" value="<?php echo $this->form_encode_input($this->nivel_exposicion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_nivel_exposicion_line" id="hidden_field_data_nivel_exposicion" style="<?php echo $sStyleHidden_nivel_exposicion; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_nivel_exposicion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_nivel_exposicion_label"><span id="id_label_nivel_exposicion"><?php echo $this->nm_new_label['nivel_exposicion']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['nivel_exposicion']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['nivel_exposicion'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["nivel_exposicion"]) &&  $this->nmgp_cmp_readonly["nivel_exposicion"] == "on") { 

$nivel_exposicion_look = "";
 if ($this->nivel_exposicion == "1") { $nivel_exposicion_look .= "1" ;} 
 if ($this->nivel_exposicion == "2") { $nivel_exposicion_look .= "2" ;} 
 if ($this->nivel_exposicion == "3") { $nivel_exposicion_look .= "3" ;} 
 if ($this->nivel_exposicion == "4") { $nivel_exposicion_look .= "4" ;} 
 if (empty($nivel_exposicion_look)) { $nivel_exposicion_look = $this->nivel_exposicion; }
?>
<input type="hidden" name="nivel_exposicion" value="<?php echo $this->form_encode_input($nivel_exposicion) . "\">" . $nivel_exposicion_look . ""; ?>
<?php } else { ?>
<?php

$nivel_exposicion_look = "";
 if ($this->nivel_exposicion == "1") { $nivel_exposicion_look .= "1" ;} 
 if ($this->nivel_exposicion == "2") { $nivel_exposicion_look .= "2" ;} 
 if ($this->nivel_exposicion == "3") { $nivel_exposicion_look .= "3" ;} 
 if ($this->nivel_exposicion == "4") { $nivel_exposicion_look .= "4" ;} 
 if (empty($nivel_exposicion_look)) { $nivel_exposicion_look = $this->nivel_exposicion; }
?>
<span id="id_read_on_nivel_exposicion" class="css_nivel_exposicion_line"  style="<?php echo $sStyleReadLab_nivel_exposicion; ?>"><?php echo $this->form_encode_input($nivel_exposicion_look); ?></span><span id="id_read_off_nivel_exposicion" style="<?php echo $sStyleReadInp_nivel_exposicion; ?>">
 <span id="idAjaxSelect_nivel_exposicion"><select class="sc-js-input scFormObjectOdd css_nivel_exposicion_obj" style="" id="id_sc_field_nivel_exposicion" name="nivel_exposicion" size="1" alt="{type: 'select', enterTab: false}">
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_nivel_exposicion'][] = ''; ?>
 <option value=""></option>
 <option  value="1" <?php  if ($this->nivel_exposicion == "1") { echo " selected" ;} ?>>1</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_nivel_exposicion'][] = '1'; ?>
 <option  value="2" <?php  if ($this->nivel_exposicion == "2") { echo " selected" ;} ?>>2</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_nivel_exposicion'][] = '2'; ?>
 <option  value="3" <?php  if ($this->nivel_exposicion == "3") { echo " selected" ;} ?>>3</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_nivel_exposicion'][] = '3'; ?>
 <option  value="4" <?php  if ($this->nivel_exposicion == "4") { echo " selected" ;} ?>>4</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_nivel_exposicion'][] = '4'; ?>
 </select></span>
</span><?php  }?>
<span style="vertical-align: top; display: inline-block"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "nm_mostra_mens('nivel_exposicion')", "nm_mostra_mens('nivel_exposicion')", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_nivel_exposicion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_nivel_exposicion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['nivel_probabilidad']))
    {
        $this->nm_new_label['nivel_probabilidad'] = "NIVEL DE PROBABILIDAD";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $nivel_probabilidad = $this->nivel_probabilidad;
   $sStyleHidden_nivel_probabilidad = '';
   if (isset($this->nmgp_cmp_hidden['nivel_probabilidad']) && $this->nmgp_cmp_hidden['nivel_probabilidad'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['nivel_probabilidad']);
       $sStyleHidden_nivel_probabilidad = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_nivel_probabilidad = 'display: none;';
   $sStyleReadInp_nivel_probabilidad = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['nivel_probabilidad']) && $this->nmgp_cmp_readonly['nivel_probabilidad'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['nivel_probabilidad']);
       $sStyleReadLab_nivel_probabilidad = '';
       $sStyleReadInp_nivel_probabilidad = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['nivel_probabilidad']) && $this->nmgp_cmp_hidden['nivel_probabilidad'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="nivel_probabilidad" value="<?php echo $this->form_encode_input($nivel_probabilidad) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_nivel_probabilidad_line" id="hidden_field_data_nivel_probabilidad" style="<?php echo $sStyleHidden_nivel_probabilidad; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_nivel_probabilidad_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_nivel_probabilidad_label"><span id="id_label_nivel_probabilidad"><?php echo $this->nm_new_label['nivel_probabilidad']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['nivel_probabilidad']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['nivel_probabilidad'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br><input type="hidden" name="nivel_probabilidad" value="<?php echo $this->form_encode_input($nivel_probabilidad); ?>"><span id="id_ajax_label_nivel_probabilidad"><?php echo nl2br($nivel_probabilidad); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_nivel_probabilidad_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_nivel_probabilidad_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['probabilidad']))
    {
        $this->nm_new_label['probabilidad'] = "INTERPRETACION DEL NIVEL DE PROBABILIDAD";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $probabilidad = $this->probabilidad;
   $sStyleHidden_probabilidad = '';
   if (isset($this->nmgp_cmp_hidden['probabilidad']) && $this->nmgp_cmp_hidden['probabilidad'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['probabilidad']);
       $sStyleHidden_probabilidad = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_probabilidad = 'display: none;';
   $sStyleReadInp_probabilidad = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['probabilidad']) && $this->nmgp_cmp_readonly['probabilidad'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['probabilidad']);
       $sStyleReadLab_probabilidad = '';
       $sStyleReadInp_probabilidad = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['probabilidad']) && $this->nmgp_cmp_hidden['probabilidad'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="probabilidad" value="<?php echo $this->form_encode_input($probabilidad) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_probabilidad_line" id="hidden_field_data_probabilidad" style="<?php echo $sStyleHidden_probabilidad; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_probabilidad_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_probabilidad_label"><span id="id_label_probabilidad"><?php echo $this->nm_new_label['probabilidad']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['probabilidad']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['probabilidad'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br><input type="hidden" name="probabilidad" value="<?php echo $this->form_encode_input($probabilidad); ?>"><span id="id_ajax_label_probabilidad"><?php echo nl2br($probabilidad); ?></span>
<span style="vertical-align: top; display: inline-block"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "nm_mostra_mens('probabilidad')", "nm_mostra_mens('probabilidad')", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_probabilidad_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_probabilidad_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['nivel_consecuencia']))
   {
       $this->nm_new_label['nivel_consecuencia'] = "NIVEL DE CONSECUENCIA";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $nivel_consecuencia = $this->nivel_consecuencia;
   $sStyleHidden_nivel_consecuencia = '';
   if (isset($this->nmgp_cmp_hidden['nivel_consecuencia']) && $this->nmgp_cmp_hidden['nivel_consecuencia'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['nivel_consecuencia']);
       $sStyleHidden_nivel_consecuencia = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_nivel_consecuencia = 'display: none;';
   $sStyleReadInp_nivel_consecuencia = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['nivel_consecuencia']) && $this->nmgp_cmp_readonly['nivel_consecuencia'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['nivel_consecuencia']);
       $sStyleReadLab_nivel_consecuencia = '';
       $sStyleReadInp_nivel_consecuencia = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['nivel_consecuencia']) && $this->nmgp_cmp_hidden['nivel_consecuencia'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="nivel_consecuencia" value="<?php echo $this->form_encode_input($this->nivel_consecuencia) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_nivel_consecuencia_line" id="hidden_field_data_nivel_consecuencia" style="<?php echo $sStyleHidden_nivel_consecuencia; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_nivel_consecuencia_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_nivel_consecuencia_label"><span id="id_label_nivel_consecuencia"><?php echo $this->nm_new_label['nivel_consecuencia']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['nivel_consecuencia']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['nivel_consecuencia'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["nivel_consecuencia"]) &&  $this->nmgp_cmp_readonly["nivel_consecuencia"] == "on") { 

$nivel_consecuencia_look = "";
 if ($this->nivel_consecuencia == "10") { $nivel_consecuencia_look .= "10" ;} 
 if ($this->nivel_consecuencia == "25") { $nivel_consecuencia_look .= "25" ;} 
 if ($this->nivel_consecuencia == "60") { $nivel_consecuencia_look .= "60" ;} 
 if ($this->nivel_consecuencia == "100") { $nivel_consecuencia_look .= "100" ;} 
 if (empty($nivel_consecuencia_look)) { $nivel_consecuencia_look = $this->nivel_consecuencia; }
?>
<input type="hidden" name="nivel_consecuencia" value="<?php echo $this->form_encode_input($nivel_consecuencia) . "\">" . $nivel_consecuencia_look . ""; ?>
<?php } else { ?>
<?php

$nivel_consecuencia_look = "";
 if ($this->nivel_consecuencia == "10") { $nivel_consecuencia_look .= "10" ;} 
 if ($this->nivel_consecuencia == "25") { $nivel_consecuencia_look .= "25" ;} 
 if ($this->nivel_consecuencia == "60") { $nivel_consecuencia_look .= "60" ;} 
 if ($this->nivel_consecuencia == "100") { $nivel_consecuencia_look .= "100" ;} 
 if (empty($nivel_consecuencia_look)) { $nivel_consecuencia_look = $this->nivel_consecuencia; }
?>
<span id="id_read_on_nivel_consecuencia" class="css_nivel_consecuencia_line"  style="<?php echo $sStyleReadLab_nivel_consecuencia; ?>"><?php echo $this->form_encode_input($nivel_consecuencia_look); ?></span><span id="id_read_off_nivel_consecuencia" style="<?php echo $sStyleReadInp_nivel_consecuencia; ?>">
 <span id="idAjaxSelect_nivel_consecuencia"><select class="sc-js-input scFormObjectOdd css_nivel_consecuencia_obj" style="" id="id_sc_field_nivel_consecuencia" name="nivel_consecuencia" size="1" alt="{type: 'select', enterTab: false}">
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_nivel_consecuencia'][] = ''; ?>
 <option value=""></option>
 <option  value="10" <?php  if ($this->nivel_consecuencia == "10") { echo " selected" ;} ?>>10</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_nivel_consecuencia'][] = '10'; ?>
 <option  value="25" <?php  if ($this->nivel_consecuencia == "25") { echo " selected" ;} ?>>25</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_nivel_consecuencia'][] = '25'; ?>
 <option  value="60" <?php  if ($this->nivel_consecuencia == "60") { echo " selected" ;} ?>>60</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_nivel_consecuencia'][] = '60'; ?>
 <option  value="100" <?php  if ($this->nivel_consecuencia == "100") { echo " selected" ;} ?>>100</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_nivel_consecuencia'][] = '100'; ?>
 </select></span>
</span><?php  }?>
<span style="vertical-align: top; display: inline-block"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "nm_mostra_mens('nivel_consecuencia')", "nm_mostra_mens('nivel_consecuencia')", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_nivel_consecuencia_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_nivel_consecuencia_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['nivel_riesgo']))
    {
        $this->nm_new_label['nivel_riesgo'] = "NIVEL DEL RIESGO E INTERVENCION";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $nivel_riesgo = $this->nivel_riesgo;
   $sStyleHidden_nivel_riesgo = '';
   if (isset($this->nmgp_cmp_hidden['nivel_riesgo']) && $this->nmgp_cmp_hidden['nivel_riesgo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['nivel_riesgo']);
       $sStyleHidden_nivel_riesgo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_nivel_riesgo = 'display: none;';
   $sStyleReadInp_nivel_riesgo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['nivel_riesgo']) && $this->nmgp_cmp_readonly['nivel_riesgo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['nivel_riesgo']);
       $sStyleReadLab_nivel_riesgo = '';
       $sStyleReadInp_nivel_riesgo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['nivel_riesgo']) && $this->nmgp_cmp_hidden['nivel_riesgo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="nivel_riesgo" value="<?php echo $this->form_encode_input($nivel_riesgo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_nivel_riesgo_line" id="hidden_field_data_nivel_riesgo" style="<?php echo $sStyleHidden_nivel_riesgo; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_nivel_riesgo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_nivel_riesgo_label"><span id="id_label_nivel_riesgo"><?php echo $this->nm_new_label['nivel_riesgo']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['nivel_riesgo']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['nivel_riesgo'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br><input type="hidden" name="nivel_riesgo" value="<?php echo $this->form_encode_input($nivel_riesgo); ?>"><span id="id_ajax_label_nivel_riesgo"><?php echo nl2br($nivel_riesgo); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_nivel_riesgo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_nivel_riesgo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['valoracion_riesgo']))
    {
        $this->nm_new_label['valoracion_riesgo'] = "INTERPRETACION DEL NIVEL DEL RIESGO";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $valoracion_riesgo = $this->valoracion_riesgo;
   $sStyleHidden_valoracion_riesgo = '';
   if (isset($this->nmgp_cmp_hidden['valoracion_riesgo']) && $this->nmgp_cmp_hidden['valoracion_riesgo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['valoracion_riesgo']);
       $sStyleHidden_valoracion_riesgo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_valoracion_riesgo = 'display: none;';
   $sStyleReadInp_valoracion_riesgo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['valoracion_riesgo']) && $this->nmgp_cmp_readonly['valoracion_riesgo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['valoracion_riesgo']);
       $sStyleReadLab_valoracion_riesgo = '';
       $sStyleReadInp_valoracion_riesgo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['valoracion_riesgo']) && $this->nmgp_cmp_hidden['valoracion_riesgo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="valoracion_riesgo" value="<?php echo $this->form_encode_input($valoracion_riesgo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_valoracion_riesgo_line" id="hidden_field_data_valoracion_riesgo" style="<?php echo $sStyleHidden_valoracion_riesgo; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_valoracion_riesgo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_valoracion_riesgo_label"><span id="id_label_valoracion_riesgo"><?php echo $this->nm_new_label['valoracion_riesgo']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['valoracion_riesgo']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['valoracion_riesgo'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br><input type="hidden" name="valoracion_riesgo" value="<?php echo $this->form_encode_input($valoracion_riesgo); ?>"><span id="id_ajax_label_valoracion_riesgo"><?php echo nl2br($valoracion_riesgo); ?></span>
<span style="vertical-align: top; display: inline-block"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "nm_mostra_mens('valoracion_riesgo')", "nm_mostra_mens('valoracion_riesgo')", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_valoracion_riesgo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_valoracion_riesgo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['clasificacion_tarea']))
    {
        $this->nm_new_label['clasificacion_tarea'] = "ACEPTABILIDAD DEL RIESGO";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $clasificacion_tarea = $this->clasificacion_tarea;
   $sStyleHidden_clasificacion_tarea = '';
   if (isset($this->nmgp_cmp_hidden['clasificacion_tarea']) && $this->nmgp_cmp_hidden['clasificacion_tarea'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['clasificacion_tarea']);
       $sStyleHidden_clasificacion_tarea = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_clasificacion_tarea = 'display: none;';
   $sStyleReadInp_clasificacion_tarea = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['clasificacion_tarea']) && $this->nmgp_cmp_readonly['clasificacion_tarea'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['clasificacion_tarea']);
       $sStyleReadLab_clasificacion_tarea = '';
       $sStyleReadInp_clasificacion_tarea = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['clasificacion_tarea']) && $this->nmgp_cmp_hidden['clasificacion_tarea'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="clasificacion_tarea" value="<?php echo $this->form_encode_input($clasificacion_tarea) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_clasificacion_tarea_line" id="hidden_field_data_clasificacion_tarea" style="<?php echo $sStyleHidden_clasificacion_tarea; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_clasificacion_tarea_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_clasificacion_tarea_label"><span id="id_label_clasificacion_tarea"><?php echo $this->nm_new_label['clasificacion_tarea']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['clasificacion_tarea']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['clasificacion_tarea'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br><input type="hidden" name="clasificacion_tarea" value="<?php echo $this->form_encode_input($clasificacion_tarea); ?>"><span id="id_ajax_label_clasificacion_tarea"><?php echo nl2br($clasificacion_tarea); ?></span>
<span style="vertical-align: top; display: inline-block"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "nm_mostra_mens('clasificacion_tarea')", "nm_mostra_mens('clasificacion_tarea')", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_clasificacion_tarea_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_clasificacion_tarea_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_clasificacion_tarea_dumb = ('' == $sStyleHidden_clasificacion_tarea) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_clasificacion_tarea_dumb" style="<?php echo $sStyleHidden_clasificacion_tarea_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_4"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_4"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_4" class="scFormTable" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf4\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>CRITERIOS PARA ESTABLECER CONTROLES<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['num_expuestos']))
    {
        $this->nm_new_label['num_expuestos'] = "NUMERO DE EXPUESTOS";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $num_expuestos = $this->num_expuestos;
   $sStyleHidden_num_expuestos = '';
   if (isset($this->nmgp_cmp_hidden['num_expuestos']) && $this->nmgp_cmp_hidden['num_expuestos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['num_expuestos']);
       $sStyleHidden_num_expuestos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_num_expuestos = 'display: none;';
   $sStyleReadInp_num_expuestos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['num_expuestos']) && $this->nmgp_cmp_readonly['num_expuestos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['num_expuestos']);
       $sStyleReadLab_num_expuestos = '';
       $sStyleReadInp_num_expuestos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['num_expuestos']) && $this->nmgp_cmp_hidden['num_expuestos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="num_expuestos" value="<?php echo $this->form_encode_input($num_expuestos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_num_expuestos_line" id="hidden_field_data_num_expuestos" style="<?php echo $sStyleHidden_num_expuestos; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_num_expuestos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_num_expuestos_label"><span id="id_label_num_expuestos"><?php echo $this->nm_new_label['num_expuestos']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['num_expuestos']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['num_expuestos'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["num_expuestos"]) &&  $this->nmgp_cmp_readonly["num_expuestos"] == "on") { 

 ?>
<input type="hidden" name="num_expuestos" value="<?php echo $this->form_encode_input($num_expuestos) . "\">" . $num_expuestos . ""; ?>
<?php } else { ?>
<span id="id_read_on_num_expuestos" class="sc-ui-readonly-num_expuestos css_num_expuestos_line" style="<?php echo $sStyleReadLab_num_expuestos; ?>"><?php echo $this->form_encode_input($this->num_expuestos); ?></span><span id="id_read_off_num_expuestos" style="white-space: nowrap;<?php echo $sStyleReadInp_num_expuestos; ?>">
 <input class="sc-js-input scFormObjectOdd css_num_expuestos_obj" style="" id="id_sc_field_num_expuestos" type=text name="num_expuestos" value="<?php echo $this->form_encode_input($num_expuestos) ?>"
 size=11 alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['num_expuestos']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['num_expuestos']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_num_expuestos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_num_expuestos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['peor_consec']))
    {
        $this->nm_new_label['peor_consec'] = "PEOR CONSECUENCIA";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $peor_consec = $this->peor_consec;
   $sStyleHidden_peor_consec = '';
   if (isset($this->nmgp_cmp_hidden['peor_consec']) && $this->nmgp_cmp_hidden['peor_consec'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['peor_consec']);
       $sStyleHidden_peor_consec = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_peor_consec = 'display: none;';
   $sStyleReadInp_peor_consec = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['peor_consec']) && $this->nmgp_cmp_readonly['peor_consec'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['peor_consec']);
       $sStyleReadLab_peor_consec = '';
       $sStyleReadInp_peor_consec = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['peor_consec']) && $this->nmgp_cmp_hidden['peor_consec'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="peor_consec" value="<?php echo $this->form_encode_input($peor_consec) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_peor_consec_line" id="hidden_field_data_peor_consec" style="<?php echo $sStyleHidden_peor_consec; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_peor_consec_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_peor_consec_label"><span id="id_label_peor_consec"><?php echo $this->nm_new_label['peor_consec']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['peor_consec']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['peor_consec'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php
$peor_consec_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($peor_consec));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["peor_consec"]) &&  $this->nmgp_cmp_readonly["peor_consec"] == "on") { 

 ?>
<input type="hidden" name="peor_consec" value="<?php echo $this->form_encode_input($peor_consec) . "\">" . $peor_consec_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_peor_consec" class="sc-ui-readonly-peor_consec css_peor_consec_line" style="<?php echo $sStyleReadLab_peor_consec; ?>"><?php echo $this->form_encode_input($peor_consec_val); ?></span><span id="id_read_off_peor_consec" style="white-space: nowrap;<?php echo $sStyleReadInp_peor_consec; ?>">
 <textarea  class="sc-js-input scFormObjectOdd css_peor_consec_obj" style="white-space: pre-wrap;" name="peor_consec" id="id_sc_field_peor_consec" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $peor_consec; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_peor_consec_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_peor_consec_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['existencia_legal']))
   {
       $this->nm_new_label['existencia_legal'] = "EXISTENCIA DE REQUISITO LEGAL ESPECIFICO (SI O NO)";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $existencia_legal = $this->existencia_legal;
   $sStyleHidden_existencia_legal = '';
   if (isset($this->nmgp_cmp_hidden['existencia_legal']) && $this->nmgp_cmp_hidden['existencia_legal'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['existencia_legal']);
       $sStyleHidden_existencia_legal = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_existencia_legal = 'display: none;';
   $sStyleReadInp_existencia_legal = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['existencia_legal']) && $this->nmgp_cmp_readonly['existencia_legal'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['existencia_legal']);
       $sStyleReadLab_existencia_legal = '';
       $sStyleReadInp_existencia_legal = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['existencia_legal']) && $this->nmgp_cmp_hidden['existencia_legal'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="existencia_legal" value="<?php echo $this->form_encode_input($this->existencia_legal) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_existencia_legal_line" id="hidden_field_data_existencia_legal" style="<?php echo $sStyleHidden_existencia_legal; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_existencia_legal_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_existencia_legal_label"><span id="id_label_existencia_legal"><?php echo $this->nm_new_label['existencia_legal']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['existencia_legal']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['existencia_legal'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["existencia_legal"]) &&  $this->nmgp_cmp_readonly["existencia_legal"] == "on") { 

$existencia_legal_look = "";
 if ($this->existencia_legal == "1") { $existencia_legal_look .= "SI" ;} 
 if ($this->existencia_legal == "2") { $existencia_legal_look .= "NO" ;} 
 if (empty($existencia_legal_look)) { $existencia_legal_look = $this->existencia_legal; }
?>
<input type="hidden" name="existencia_legal" value="<?php echo $this->form_encode_input($existencia_legal) . "\">" . $existencia_legal_look . ""; ?>
<?php } else { ?>
<?php

$existencia_legal_look = "";
 if ($this->existencia_legal == "1") { $existencia_legal_look .= "SI" ;} 
 if ($this->existencia_legal == "2") { $existencia_legal_look .= "NO" ;} 
 if (empty($existencia_legal_look)) { $existencia_legal_look = $this->existencia_legal; }
?>
<span id="id_read_on_existencia_legal" class="css_existencia_legal_line"  style="<?php echo $sStyleReadLab_existencia_legal; ?>"><?php echo $this->form_encode_input($existencia_legal_look); ?></span><span id="id_read_off_existencia_legal" style="<?php echo $sStyleReadInp_existencia_legal; ?>">
 <span id="idAjaxSelect_existencia_legal"><select class="sc-js-input scFormObjectOdd css_existencia_legal_obj" style="" id="id_sc_field_existencia_legal" name="existencia_legal" size="1" alt="{type: 'select', enterTab: false}">
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_existencia_legal'][] = ''; ?>
 <option value=""></option>
 <option  value="1" <?php  if ($this->existencia_legal == "1") { echo " selected" ;} ?>>SI</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_existencia_legal'][] = '1'; ?>
 <option  value="2" <?php  if ($this->existencia_legal == "2") { echo " selected" ;} ?>>NO</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_existencia_legal'][] = '2'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_existencia_legal_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_existencia_legal_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_existencia_legal_dumb = ('' == $sStyleHidden_existencia_legal) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_existencia_legal_dumb" style="<?php echo $sStyleHidden_existencia_legal_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_5"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_5"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_5" class="scFormTable" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf5\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>MEDIDAS DE INTERVENCION<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['controles']))
   {
       $this->nm_new_label['controles'] = "CONTROLES";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $controles = $this->controles;
   $sStyleHidden_controles = '';
   if (isset($this->nmgp_cmp_hidden['controles']) && $this->nmgp_cmp_hidden['controles'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['controles']);
       $sStyleHidden_controles = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_controles = 'display: none;';
   $sStyleReadInp_controles = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['controles']) && $this->nmgp_cmp_readonly['controles'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['controles']);
       $sStyleReadLab_controles = '';
       $sStyleReadInp_controles = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['controles']) && $this->nmgp_cmp_hidden['controles'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="controles" value="<?php echo $this->form_encode_input($this->controles) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_controles_line" id="hidden_field_data_controles" style="<?php echo $sStyleHidden_controles; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_controles_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_controles_label"><span id="id_label_controles"><?php echo $this->nm_new_label['controles']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['controles']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['controles'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["controles"]) &&  $this->nmgp_cmp_readonly["controles"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_controles']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_controles'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_controles']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_controles'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_controles']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_controles'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_controles']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_controles'] = array(); 
    }

   $old_value_nivel_probabilidad = $this->nivel_probabilidad;
   $old_value_nivel_riesgo = $this->nivel_riesgo;
   $old_value_num_expuestos = $this->num_expuestos;
   $this->nm_tira_formatacao();


   $unformatted_value_nivel_probabilidad = $this->nivel_probabilidad;
   $unformatted_value_nivel_riesgo = $this->nivel_riesgo;
   $unformatted_value_num_expuestos = $this->num_expuestos;

   $controles_val_str = "''";
   if (!empty($this->controles))
   {
       if (is_array($this->controles))
       {
           $Tmp_array = $this->controles;
       }
       else
       {
           $Tmp_array = explode(";", $this->controles);
       }
       $controles_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $controles_val_str)
          {
             $controles_val_str .= ", ";
          }
          $controles_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $detalle_control_val_str = "''";
   if (!empty($this->detalle_control))
   {
       if (is_array($this->detalle_control))
       {
           $Tmp_array = $this->detalle_control;
       }
       else
       {
           $Tmp_array = explode(";", $this->detalle_control);
       }
       $detalle_control_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $detalle_control_val_str)
          {
             $detalle_control_val_str .= ", ";
          }
          $detalle_control_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_medidas, descripcion  FROM medidas_control  ORDER BY descripcion";

   $this->nivel_probabilidad = $old_value_nivel_probabilidad;
   $this->nivel_riesgo = $old_value_nivel_riesgo;
   $this->num_expuestos = $old_value_num_expuestos;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_controles'][] = $rs->fields[0];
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
   $controles_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->controles_1))
          {
              foreach ($this->controles_1 as $tmp_controles)
              {
                  if (trim($tmp_controles) === trim($cadaselect[1])) { $controles_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->controles) === trim($cadaselect[1])) { $controles_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="controles" value="<?php echo $this->form_encode_input($controles) . "\">" . $controles_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_controles();
   $x = 0 ; 
   $controles_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->controles_1))
          {
              foreach ($this->controles_1 as $tmp_controles)
              {
                  if (trim($tmp_controles) === trim($cadaselect[1])) { $controles_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->controles) === trim($cadaselect[1])) { $controles_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($controles_look))
          {
              $controles_look = $this->controles;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_controles\" class=\"css_controles_line\" style=\"" .  $sStyleReadLab_controles . "\">" . $this->form_encode_input($controles_look) . "</span><span id=\"id_read_off_controles\" style=\"" . $sStyleReadInp_controles . "\">";
   echo " <span id=\"idAjaxSelect_controles\"><select class=\"sc-js-input scFormObjectOdd css_controles_obj\" style=\"\" id=\"id_sc_field_controles\" name=\"controles\" size=\"7\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_controles'][] = ''; 
   echo "  <option value=\"\"></option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->controles) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->controles)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_controles_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_controles_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['detalle_control']))
   {
       $this->nm_new_label['detalle_control'] = "DETALLE DEL CONTROL";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $detalle_control = $this->detalle_control;
   $sStyleHidden_detalle_control = '';
   if (isset($this->nmgp_cmp_hidden['detalle_control']) && $this->nmgp_cmp_hidden['detalle_control'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['detalle_control']);
       $sStyleHidden_detalle_control = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_detalle_control = 'display: none;';
   $sStyleReadInp_detalle_control = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['detalle_control']) && $this->nmgp_cmp_readonly['detalle_control'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['detalle_control']);
       $sStyleReadLab_detalle_control = '';
       $sStyleReadInp_detalle_control = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['detalle_control']) && $this->nmgp_cmp_hidden['detalle_control'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="detalle_control" value="<?php echo $this->form_encode_input($this->detalle_control) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->detalle_control_1 = explode(";", trim($this->detalle_control));
  } 
  else
  {
      if (empty($this->detalle_control))
      {
          $this->detalle_control_1 = array(); 
      } 
      else
      {
          $this->detalle_control_1 = $this->detalle_control; 
          $this->detalle_control= ""; 
          foreach ($this->detalle_control_1 as $cada_detalle_control)
          {
             if (!empty($this->detalle_control))
             {
                 $this->detalle_control.= ";"; 
             } 
             $this->detalle_control.= $cada_detalle_control; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_detalle_control_line" id="hidden_field_data_detalle_control" style="<?php echo $sStyleHidden_detalle_control; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_detalle_control_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_detalle_control_label"><span id="id_label_detalle_control"><?php echo $this->nm_new_label['detalle_control']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['detalle_control']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['detalle_control'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["detalle_control"]) &&  $this->nmgp_cmp_readonly["detalle_control"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_detalle_control']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_detalle_control'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_detalle_control']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_detalle_control'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_detalle_control']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_detalle_control'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_detalle_control']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_detalle_control'] = array(); 
    }

   $old_value_nivel_probabilidad = $this->nivel_probabilidad;
   $old_value_nivel_riesgo = $this->nivel_riesgo;
   $old_value_num_expuestos = $this->num_expuestos;
   $this->nm_tira_formatacao();


   $unformatted_value_nivel_probabilidad = $this->nivel_probabilidad;
   $unformatted_value_nivel_riesgo = $this->nivel_riesgo;
   $unformatted_value_num_expuestos = $this->num_expuestos;

   $detalle_control_val_str = "''";
   if (!empty($this->detalle_control))
   {
       if (is_array($this->detalle_control))
       {
           $Tmp_array = $this->detalle_control;
       }
       else
       {
           $Tmp_array = explode(";", $this->detalle_control);
       }
       $detalle_control_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $detalle_control_val_str)
          {
             $detalle_control_val_str .= ", ";
          }
          $detalle_control_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_detalle, descripcion  FROM medidas_de_control_detalle WHERE id_medida_control  IN ($controles_val_str) ORDER BY descripcion";

   $this->nivel_probabilidad = $old_value_nivel_probabilidad;
   $this->nivel_riesgo = $old_value_nivel_riesgo;
   $this->num_expuestos = $old_value_num_expuestos;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_detalle_control'][] = $rs->fields[0];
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
   $detalle_control_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->detalle_control_1))
          {
              foreach ($this->detalle_control_1 as $tmp_detalle_control)
              {
                  if (trim($tmp_detalle_control) === trim($cadaselect[1])) { $detalle_control_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->detalle_control) === trim($cadaselect[1])) { $detalle_control_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="detalle_control" value="<?php echo $this->form_encode_input($detalle_control) . "\">" . $detalle_control_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_detalle_control();
   $x = 0 ; 
   $detalle_control_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->detalle_control_1))
          {
              foreach ($this->detalle_control_1 as $tmp_detalle_control)
              {
                  if (trim($tmp_detalle_control) === trim($cadaselect[1])) { $detalle_control_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->detalle_control) === trim($cadaselect[1])) { $detalle_control_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_detalle_control\" class=\"css_detalle_control_line\" style=\"" .  $sStyleReadLab_detalle_control . "\">" . $this->form_encode_input($detalle_control_look) . "</span><span id=\"id_read_off_detalle_control\" class=\"css_detalle_control_line\" style=\"" . $sStyleReadInp_detalle_control . "\">";
   echo "<div id=\"idAjaxCheckbox_detalle_control\" class=\"css_detalle_control_line\" style=\"display: inline-block\">\r\n";
   $y = 0 ; 
   echo "<table cellspacing=0 cellpadding=0 border=0>\r\n";
   echo " <tr>\r\n";
   unset($cadacheck); 
   while (!empty($todo[$x])) 
   {
          $cadacheck = explode("?#?", $todo[$x]) ; 
          if ($y == 1)
          {
              echo " </tr>\r\n";
              echo " <tr>\r\n";
              $y = 0;
          }
          echo "  <td class=\"scFormDataFontOdd  css_detalle_control_line\">\r\n";
          $tempOptionId = "id-opt-detalle_control-" . $x;
          echo "      <input type=checkbox id=\"" . $tempOptionId . "\" class=\"sc-ui-checkbox-detalle_control sc-ui-checkbox-detalle_control\" name=\"detalle_control[]\" value=\"$cadacheck[1]\"" ; 
          foreach ($this->detalle_control_1 as $Dados)
          {
              if ($Dados === $cadacheck[1])
              {
                  echo " checked" ; 
                  break;
              }
          }
          if (strtoupper($cadacheck[2]) == "S") 
          {
              if (empty($this->detalle_control)) 
              {
                  echo " checked" ; 
              } 
          } 
          echo "  onClick=\"\" >" ; 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_detalle_control_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_detalle_control_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </td></tr></table>
   </tr>
</TABLE></div><!-- bloco_f -->
<?php
  }
?>
</td></tr>
<tr><td class="scFormPageText">
<span class="scFormRequiredOddColor">* <?php echo $this->Ini->Nm_lang['lang_othr_reqr']; ?></span>
</td></tr> 
<tr><td>
<?php
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['run_iframe'] != "R")
{
    $NM_btn = false;
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['first'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "binicio", "nm_move ('inicio');", "nm_move ('inicio');", "sc_b_ini_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-31", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['first'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "binicio_off", "nm_move ('inicio');", "nm_move ('inicio');", "sc_b_ini_off_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-32", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['back'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bretorna", "nm_move ('retorna');", "nm_move ('retorna');", "sc_b_ret_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-33", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['back'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bretorna_off", "nm_move ('retorna');", "nm_move ('retorna');", "sc_b_ret_off_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-34", "", "");?>
 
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
       <?php echo nmButtonOutput($this->arr_buttons, "bavanca", "nm_move ('avanca');", "nm_move ('avanca');", "sc_b_avc_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-35", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['forward'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bavanca_off", "nm_move ('avanca');", "nm_move ('avanca');", "sc_b_avc_off_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-36", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['last'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bfinal", "nm_move ('final');", "nm_move ('final');", "sc_b_fim_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-37", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['last'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bfinal_off", "nm_move ('final');", "nm_move ('final');", "sc_b_fim_off_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-38", "", "");?>
 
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['run_iframe'] != "R")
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
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['run_iframe'] != "F") { if ('parcial' == $this->form_paginacao) {?><script>summary_atualiza(<?php echo ($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['reg_start'] + 1). ", " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['reg_qtd'] . ", " . ($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['total'] + 1)?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['run_iframe'] != "F") { if ('total' == $this->form_paginacao) {?><script>summary_atualiza(1, <?php echo $this->sc_max_reg . ", " . $this->sc_max_reg?>);</script><?php }} ?>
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
  $nm_sc_blocos_da_pag = array(0,1,2,3,4,5);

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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("form_identifica_analiza_peligro_mob");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("form_identifica_analiza_peligro_mob");
 parent.scAjaxDetailHeight("form_identifica_analiza_peligro_mob", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("form_identifica_analiza_peligro_mob", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("form_identifica_analiza_peligro_mob", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['sc_modal'])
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
</body> 
</html> 
