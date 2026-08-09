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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmi_titl'] . " - aspirantes_convocatoria"); } else { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmu_titl'] . " - aspirantes_convocatoria"); } ?></TITLE>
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['embutida_pdf']))
 {
 ?>
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_form.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_form<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_tab.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_tab<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/buttons/<?php echo $this->Ini->Str_btn_form . '/' . $this->Ini->Str_btn_form ?>.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_calendar.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_calendar<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_btngrp.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_btngrp<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" media="screen" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_progressbar.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_progressbar<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" />
<?php
   include_once("../_lib/css/" . $this->Ini->str_schema_all . "_tab.php");
 }
?>
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>form_aspirantes_convocatoria/form_aspirantes_convocatoria_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("form_aspirantes_convocatoria_mob_sajax_js.php");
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
<?php

include_once('form_aspirantes_convocatoria_mob_jquery.php');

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

  addAutocomplete(this);

  $("#hidden_bloco_0,#hidden_bloco_1,#hidden_bloco_2,#hidden_bloco_3").each(function() {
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
    "hidden_bloco_3": true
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


  $(".sc-ui-autocomp-nacionalidad", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "nacionalidad" != sId ? sId.substr(12) : "";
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
     url: "form_aspirantes_convocatoria_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_parms: "NM_ajax_opcao?#?autocomp_nacionalidad",
      script_case_init: document.F2.script_case_init.value
     },
     success: function (data) {
      response(data);
     }
    });
   },
   focus: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'nacionalidad' != sId ? sId.substr(12) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'nacionalidad' != sId ? sId.substr(12) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   }
  });

  $(".sc-ui-autocomp-pais_nac", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "pais_nac" != sId ? sId.substr(8) : "";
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
     url: "form_aspirantes_convocatoria_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_parms: "NM_ajax_opcao?#?autocomp_pais_nac",
      script_case_init: document.F2.script_case_init.value
     },
     success: function (data) {
      response(data);
     }
    });
   },
   focus: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'pais_nac' != sId ? sId.substr(8) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'pais_nac' != sId ? sId.substr(8) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   }
  });

  $(".sc-ui-autocomp-dpt_o_provincia_nac", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "dpt_o_provincia_nac" != sId ? sId.substr(19) : "";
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
     url: "form_aspirantes_convocatoria_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_parms: "NM_ajax_opcao?#?autocomp_dpt_o_provincia_nac",
      script_case_init: document.F2.script_case_init.value
     },
     success: function (data) {
      response(data);
     }
    });
   },
   focus: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'dpt_o_provincia_nac' != sId ? sId.substr(19) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'dpt_o_provincia_nac' != sId ? sId.substr(19) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   }
  });

  $(".sc-ui-autocomp-municipio_nac", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "municipio_nac" != sId ? sId.substr(13) : "";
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
     url: "form_aspirantes_convocatoria_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_parms: "NM_ajax_opcao?#?autocomp_municipio_nac",
      script_case_init: document.F2.script_case_init.value
     },
     success: function (data) {
      response(data);
     }
    });
   },
   focus: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'municipio_nac' != sId ? sId.substr(13) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'municipio_nac' != sId ? sId.substr(13) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   }
  });

  $(".sc-ui-autocomp-pais_rec", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "pais_rec" != sId ? sId.substr(8) : "";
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
     url: "form_aspirantes_convocatoria_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_parms: "NM_ajax_opcao?#?autocomp_pais_rec",
      script_case_init: document.F2.script_case_init.value
     },
     success: function (data) {
      response(data);
     }
    });
   },
   focus: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'pais_rec' != sId ? sId.substr(8) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'pais_rec' != sId ? sId.substr(8) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   }
  });

  $(".sc-ui-autocomp-dpt_rec", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "dpt_rec" != sId ? sId.substr(7) : "";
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
     url: "form_aspirantes_convocatoria_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_parms: "NM_ajax_opcao?#?autocomp_dpt_rec",
      script_case_init: document.F2.script_case_init.value
     },
     success: function (data) {
      response(data);
     }
    });
   },
   focus: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'dpt_rec' != sId ? sId.substr(7) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'dpt_rec' != sId ? sId.substr(7) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   }
  });

  $(".sc-ui-autocomp-municipio_rec", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "municipio_rec" != sId ? sId.substr(13) : "";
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
     url: "form_aspirantes_convocatoria_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_parms: "NM_ajax_opcao?#?autocomp_municipio_rec",
      script_case_init: document.F2.script_case_init.value
     },
     success: function (data) {
      response(data);
     }
    });
   },
   focus: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'municipio_rec' != sId ? sId.substr(13) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'municipio_rec' != sId ? sId.substr(13) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   }
  });
}
</script>
</HEAD>
<?php
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['recarga'];
}
?>
<body class="scFormPage" style="<?php echo $str_iframe_body; ?>">
<?php

if (isset($_SESSION['scriptcase']['form_aspirantes_convocatoria']['error_buffer']) && '' != $_SESSION['scriptcase']['form_aspirantes_convocatoria']['error_buffer'])
{
    echo $_SESSION['scriptcase']['form_aspirantes_convocatoria']['error_buffer'];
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
 include_once("form_aspirantes_convocatoria_mob_js0.php");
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
 </script>
<form  name="F1" method="post" enctype="multipart/form-data" 
               action="form_aspirantes_convocatoria_mob.php" 
               target="_self">
<input type="hidden" name="nmgp_url_saida" value="">
<?php
if ('novo' == $this->nmgp_opcao || 'incluir' == $this->nmgp_opcao)
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['insert_validation'] = md5(time() . rand(1, 99999));
?>
<input type="hidden" name="nmgp_ins_valid" value="<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['insert_validation']; ?>">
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
<input type="hidden" name="upload_file_flag" value="">
<input type="hidden" name="upload_file_check" value="">
<input type="hidden" name="upload_file_name" value="">
<input type="hidden" name="upload_file_temp" value="">
<input type="hidden" name="upload_file_libs" value="">
<input type="hidden" name="upload_file_height" value="">
<input type="hidden" name="upload_file_width" value="">
<input type="hidden" name="upload_file_aspect" value="">
<input type="hidden" name="upload_file_type" value="">
<input type="hidden" name="id" value="<?php  echo $this->form_encode_input($this->id) ?>">
<input type="hidden" name="hoja_de_vida_salva" value="<?php  echo $this->form_encode_input($this->hoja_de_vida) ?>">
<input type="hidden" name="_sc_force_mobile" id="sc-id-mobile-control" value="" />
<?php
$_SESSION['scriptcase']['error_span_title']['form_aspirantes_convocatoria_mob'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['form_aspirantes_convocatoria_mob'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['dashboard_info']['maximized']))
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
        	<td id="lin1_col1" class="scFormHeaderFont"><span><?php if ($this->nmgp_opcao == "novo") { echo "" . $this->Ini->Nm_lang['lang_othr_frmi_titl'] . " - aspirantes_convocatoria"; } else { echo "" . $this->Ini->Nm_lang['lang_othr_frmu_titl'] . " - aspirantes_convocatoria"; } ?></span></td>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['run_iframe'] != "R")
{
    $NM_btn = false;
      if ($this->nmgp_botoes['qsearch'] == "on" && $opcao_botoes != "novo")
      {
          $OPC_cmp = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['fast_search'][0] : "";
          $OPC_arg = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['fast_search'][1] : "";
          $OPC_dat = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['fast_search'][2] : "";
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
    if (($opcao_botoes == "novo") && (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && ($nm_apl_dependente != 1 || $this->nm_Start_new) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['run_iframe'] != "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = (($this->nm_flag_saida_novo == "S" || ($this->nm_Start_new && !$this->aba_iframe)) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "document.F5.action='" . $nm_url_saida. "'; document.F5.submit();", "document.F5.action='" . $nm_url_saida. "'; document.F5.submit();", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-26", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['run_iframe'] == "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = ($this->nm_flag_saida_novo == "S" && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "document.F5.action='" . $nm_url_saida. "'; document.F5.submit();", "document.F5.action='" . $nm_url_saida. "'; document.F5.submit();", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-27", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-28", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-29", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['empty_filter'] = true;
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
<TABLE align="center" id="hidden_bloco_0" class="scFormTable" width="100%" style="height: 100%;"><input type="hidden" name="hoja_de_vida_ul_name" id="id_sc_field_hoja_de_vida_ul_name" value="<?php echo $this->form_encode_input($this->hoja_de_vida_ul_name);?>">
<input type="hidden" name="hoja_de_vida_ul_type" id="id_sc_field_hoja_de_vida_ul_type" value="<?php echo $this->form_encode_input($this->hoja_de_vida_ul_type);?>">
   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf0\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Datos Basicos<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['nombes']))
    {
        $this->nm_new_label['nombes'] = "Nombres";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $nombes = $this->nombes;
   $sStyleHidden_nombes = '';
   if (isset($this->nmgp_cmp_hidden['nombes']) && $this->nmgp_cmp_hidden['nombes'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['nombes']);
       $sStyleHidden_nombes = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_nombes = 'display: none;';
   $sStyleReadInp_nombes = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['nombes']) && $this->nmgp_cmp_readonly['nombes'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['nombes']);
       $sStyleReadLab_nombes = '';
       $sStyleReadInp_nombes = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['nombes']) && $this->nmgp_cmp_hidden['nombes'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="nombes" value="<?php echo $this->form_encode_input($nombes) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_nombes_line" id="hidden_field_data_nombes" style="<?php echo $sStyleHidden_nombes; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_nombes_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_nombes_label"><span id="id_label_nombes"><?php echo $this->nm_new_label['nombes']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["nombes"]) &&  $this->nmgp_cmp_readonly["nombes"] == "on") { 

 ?>
<input type="hidden" name="nombes" value="<?php echo $this->form_encode_input($nombes) . "\">" . $nombes . ""; ?>
<?php } else { ?>
<span id="id_read_on_nombes" class="sc-ui-readonly-nombes css_nombes_line" style="<?php echo $sStyleReadLab_nombes; ?>"><?php echo $this->form_encode_input($this->nombes); ?></span><span id="id_read_off_nombes" style="white-space: nowrap;<?php echo $sStyleReadInp_nombes; ?>">
 <input class="sc-js-input scFormObjectOdd css_nombes_obj" style="" id="id_sc_field_nombes" type=text name="nombes" value="<?php echo $this->form_encode_input($nombes) ?>"
 size=50 maxlength=100 alt="{datatype: 'text', maxLength: 100, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_nombes_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_nombes_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['apellidos']))
    {
        $this->nm_new_label['apellidos'] = "Apellidos";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $apellidos = $this->apellidos;
   $sStyleHidden_apellidos = '';
   if (isset($this->nmgp_cmp_hidden['apellidos']) && $this->nmgp_cmp_hidden['apellidos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['apellidos']);
       $sStyleHidden_apellidos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_apellidos = 'display: none;';
   $sStyleReadInp_apellidos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['apellidos']) && $this->nmgp_cmp_readonly['apellidos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['apellidos']);
       $sStyleReadLab_apellidos = '';
       $sStyleReadInp_apellidos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['apellidos']) && $this->nmgp_cmp_hidden['apellidos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="apellidos" value="<?php echo $this->form_encode_input($apellidos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_apellidos_line" id="hidden_field_data_apellidos" style="<?php echo $sStyleHidden_apellidos; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_apellidos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_apellidos_label"><span id="id_label_apellidos"><?php echo $this->nm_new_label['apellidos']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["apellidos"]) &&  $this->nmgp_cmp_readonly["apellidos"] == "on") { 

 ?>
<input type="hidden" name="apellidos" value="<?php echo $this->form_encode_input($apellidos) . "\">" . $apellidos . ""; ?>
<?php } else { ?>
<span id="id_read_on_apellidos" class="sc-ui-readonly-apellidos css_apellidos_line" style="<?php echo $sStyleReadLab_apellidos; ?>"><?php echo $this->form_encode_input($this->apellidos); ?></span><span id="id_read_off_apellidos" style="white-space: nowrap;<?php echo $sStyleReadInp_apellidos; ?>">
 <input class="sc-js-input scFormObjectOdd css_apellidos_obj" style="" id="id_sc_field_apellidos" type=text name="apellidos" value="<?php echo $this->form_encode_input($apellidos) ?>"
 size=50 maxlength=100 alt="{datatype: 'text', maxLength: 100, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_apellidos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_apellidos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['tipo_documentos']))
   {
       $this->nm_new_label['tipo_documentos'] = "Tipo Identificacion";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tipo_documentos = $this->tipo_documentos;
   $sStyleHidden_tipo_documentos = '';
   if (isset($this->nmgp_cmp_hidden['tipo_documentos']) && $this->nmgp_cmp_hidden['tipo_documentos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tipo_documentos']);
       $sStyleHidden_tipo_documentos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tipo_documentos = 'display: none;';
   $sStyleReadInp_tipo_documentos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tipo_documentos']) && $this->nmgp_cmp_readonly['tipo_documentos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tipo_documentos']);
       $sStyleReadLab_tipo_documentos = '';
       $sStyleReadInp_tipo_documentos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tipo_documentos']) && $this->nmgp_cmp_hidden['tipo_documentos'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="tipo_documentos" value="<?php echo $this->form_encode_input($this->tipo_documentos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tipo_documentos_line" id="hidden_field_data_tipo_documentos" style="<?php echo $sStyleHidden_tipo_documentos; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tipo_documentos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tipo_documentos_label"><span id="id_label_tipo_documentos"><?php echo $this->nm_new_label['tipo_documentos']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_documentos"]) &&  $this->nmgp_cmp_readonly["tipo_documentos"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_tipo_documentos']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_tipo_documentos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_tipo_documentos']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_tipo_documentos'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_tipo_documentos']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_tipo_documentos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_tipo_documentos']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_tipo_documentos'] = array(); 
    }

   $old_value_identificacion = $this->identificacion;
   $old_value_nacionalidad = $this->nacionalidad;
   $old_value_fecha_nacimiento = $this->fecha_nacimiento;
   $old_value_pais_nac = $this->pais_nac;
   $old_value_telefono_celular = $this->telefono_celular;
   $old_value_pais_rec = $this->pais_rec;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_identificacion = $this->identificacion;
   $unformatted_value_nacionalidad = $this->nacionalidad;
   $unformatted_value_fecha_nacimiento = $this->fecha_nacimiento;
   $unformatted_value_pais_nac = $this->pais_nac;
   $unformatted_value_telefono_celular = $this->telefono_celular;
   $unformatted_value_pais_rec = $this->pais_rec;

   $nm_comando = "SELECT idtipo_identifica, nombre  FROM tipo_identifica  ORDER BY nombre";

   $this->identificacion = $old_value_identificacion;
   $this->nacionalidad = $old_value_nacionalidad;
   $this->fecha_nacimiento = $old_value_fecha_nacimiento;
   $this->pais_nac = $old_value_pais_nac;
   $this->telefono_celular = $old_value_telefono_celular;
   $this->pais_rec = $old_value_pais_rec;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_tipo_documentos'][] = $rs->fields[0];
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
   $tipo_documentos_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tipo_documentos_1))
          {
              foreach ($this->tipo_documentos_1 as $tmp_tipo_documentos)
              {
                  if (trim($tmp_tipo_documentos) === trim($cadaselect[1])) { $tipo_documentos_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tipo_documentos) === trim($cadaselect[1])) { $tipo_documentos_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="tipo_documentos" value="<?php echo $this->form_encode_input($tipo_documentos) . "\">" . $tipo_documentos_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_tipo_documentos();
   $x = 0 ; 
   $tipo_documentos_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tipo_documentos_1))
          {
              foreach ($this->tipo_documentos_1 as $tmp_tipo_documentos)
              {
                  if (trim($tmp_tipo_documentos) === trim($cadaselect[1])) { $tipo_documentos_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tipo_documentos) === trim($cadaselect[1])) { $tipo_documentos_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($tipo_documentos_look))
          {
              $tipo_documentos_look = $this->tipo_documentos;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_tipo_documentos\" class=\"css_tipo_documentos_line\" style=\"" .  $sStyleReadLab_tipo_documentos . "\">" . $this->form_encode_input($tipo_documentos_look) . "</span><span id=\"id_read_off_tipo_documentos\" style=\"" . $sStyleReadInp_tipo_documentos . "\">";
   echo " <span id=\"idAjaxSelect_tipo_documentos\"><select class=\"sc-js-input scFormObjectOdd css_tipo_documentos_obj\" style=\"\" id=\"id_sc_field_tipo_documentos\" name=\"tipo_documentos\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->tipo_documentos) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->tipo_documentos)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipo_documentos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_documentos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['identificacion']))
    {
        $this->nm_new_label['identificacion'] = "Identificacion";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $identificacion = $this->identificacion;
   $sStyleHidden_identificacion = '';
   if (isset($this->nmgp_cmp_hidden['identificacion']) && $this->nmgp_cmp_hidden['identificacion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['identificacion']);
       $sStyleHidden_identificacion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_identificacion = 'display: none;';
   $sStyleReadInp_identificacion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['identificacion']) && $this->nmgp_cmp_readonly['identificacion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['identificacion']);
       $sStyleReadLab_identificacion = '';
       $sStyleReadInp_identificacion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['identificacion']) && $this->nmgp_cmp_hidden['identificacion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="identificacion" value="<?php echo $this->form_encode_input($identificacion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_identificacion_line" id="hidden_field_data_identificacion" style="<?php echo $sStyleHidden_identificacion; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_identificacion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_identificacion_label"><span id="id_label_identificacion"><?php echo $this->nm_new_label['identificacion']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["identificacion"]) &&  $this->nmgp_cmp_readonly["identificacion"] == "on") { 

 ?>
<input type="hidden" name="identificacion" value="<?php echo $this->form_encode_input($identificacion) . "\">" . $identificacion . ""; ?>
<?php } else { ?>
<span id="id_read_on_identificacion" class="sc-ui-readonly-identificacion css_identificacion_line" style="<?php echo $sStyleReadLab_identificacion; ?>"><?php echo $this->form_encode_input($this->identificacion); ?></span><span id="id_read_off_identificacion" style="white-space: nowrap;<?php echo $sStyleReadInp_identificacion; ?>">
 <input class="sc-js-input scFormObjectOdd css_identificacion_obj" style="" id="id_sc_field_identificacion" type=text name="identificacion" value="<?php echo $this->form_encode_input($identificacion) ?>"
 size=11 alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['identificacion']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['identificacion']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_identificacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_identificacion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['sexo']))
   {
       $this->nm_new_label['sexo'] = "Sexo";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $sexo = $this->sexo;
   $sStyleHidden_sexo = '';
   if (isset($this->nmgp_cmp_hidden['sexo']) && $this->nmgp_cmp_hidden['sexo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['sexo']);
       $sStyleHidden_sexo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_sexo = 'display: none;';
   $sStyleReadInp_sexo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['sexo']) && $this->nmgp_cmp_readonly['sexo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['sexo']);
       $sStyleReadLab_sexo = '';
       $sStyleReadInp_sexo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['sexo']) && $this->nmgp_cmp_hidden['sexo'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="sexo" value="<?php echo $this->form_encode_input($this->sexo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_sexo_line" id="hidden_field_data_sexo" style="<?php echo $sStyleHidden_sexo; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_sexo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_sexo_label"><span id="id_label_sexo"><?php echo $this->nm_new_label['sexo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["sexo"]) &&  $this->nmgp_cmp_readonly["sexo"] == "on") { 

$sexo_look = "";
 if ($this->sexo == "1") { $sexo_look .= "Masculino" ;} 
 if ($this->sexo == "2") { $sexo_look .= "Femenino" ;} 
 if (empty($sexo_look)) { $sexo_look = $this->sexo; }
?>
<input type="hidden" name="sexo" value="<?php echo $this->form_encode_input($sexo) . "\">" . $sexo_look . ""; ?>
<?php } else { ?>
<?php

$sexo_look = "";
 if ($this->sexo == "1") { $sexo_look .= "Masculino" ;} 
 if ($this->sexo == "2") { $sexo_look .= "Femenino" ;} 
 if (empty($sexo_look)) { $sexo_look = $this->sexo; }
?>
<span id="id_read_on_sexo" class="css_sexo_line"  style="<?php echo $sStyleReadLab_sexo; ?>"><?php echo $this->form_encode_input($sexo_look); ?></span><span id="id_read_off_sexo" style="<?php echo $sStyleReadInp_sexo; ?>">
 <span id="idAjaxSelect_sexo"><select class="sc-js-input scFormObjectOdd css_sexo_obj" style="" id="id_sc_field_sexo" name="sexo" size="1" alt="{type: 'select', enterTab: false}">
 <option  value="1" <?php  if ($this->sexo == "1") { echo " selected" ;} ?>>Masculino</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_sexo'][] = '1'; ?>
 <option  value="2" <?php  if ($this->sexo == "2") { echo " selected" ;} ?>>Femenino</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_sexo'][] = '2'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_sexo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_sexo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['nacionalidad']))
    {
        $this->nm_new_label['nacionalidad'] = "Nacionalidad";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $nacionalidad = $this->nacionalidad;
   $sStyleHidden_nacionalidad = '';
   if (isset($this->nmgp_cmp_hidden['nacionalidad']) && $this->nmgp_cmp_hidden['nacionalidad'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['nacionalidad']);
       $sStyleHidden_nacionalidad = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_nacionalidad = 'display: none;';
   $sStyleReadInp_nacionalidad = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['nacionalidad']) && $this->nmgp_cmp_readonly['nacionalidad'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['nacionalidad']);
       $sStyleReadLab_nacionalidad = '';
       $sStyleReadInp_nacionalidad = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['nacionalidad']) && $this->nmgp_cmp_hidden['nacionalidad'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="nacionalidad" value="<?php echo $this->form_encode_input($nacionalidad) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_nacionalidad_line" id="hidden_field_data_nacionalidad" style="<?php echo $sStyleHidden_nacionalidad; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_nacionalidad_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_nacionalidad_label"><span id="id_label_nacionalidad"><?php echo $this->nm_new_label['nacionalidad']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["nacionalidad"]) &&  $this->nmgp_cmp_readonly["nacionalidad"] == "on") { 

 ?>
<input type="hidden" name="nacionalidad" value="<?php echo $this->form_encode_input($nacionalidad) . "\">" . $nacionalidad . ""; ?>
<?php } else { ?>

<?php
$aRecData['nacionalidad'] = $this->nacionalidad;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_nacionalidad']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_nacionalidad'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_nacionalidad']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_nacionalidad'] = array(); 
    }

   $old_value_identificacion = $this->identificacion;
   $old_value_nacionalidad = $this->nacionalidad;
   $old_value_fecha_nacimiento = $this->fecha_nacimiento;
   $old_value_pais_nac = $this->pais_nac;
   $old_value_telefono_celular = $this->telefono_celular;
   $old_value_pais_rec = $this->pais_rec;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("nacionalidad");

   $unformatted_value_identificacion = $this->identificacion;
   $unformatted_value_nacionalidad = $this->nacionalidad;
   $unformatted_value_fecha_nacimiento = $this->fecha_nacimiento;
   $unformatted_value_pais_nac = $this->pais_nac;
   $unformatted_value_telefono_celular = $this->telefono_celular;
   $unformatted_value_pais_rec = $this->pais_rec;

   $nm_comando = "SELECT id, name FROM country WHERE id = " . substr($this->Db->qstr($this->nacionalidad), 1, -1) . " ORDER BY name";

   $this->identificacion = $old_value_identificacion;
   $this->nacionalidad = $old_value_nacionalidad;
   $this->fecha_nacimiento = $old_value_fecha_nacimiento;
   $this->pais_nac = $old_value_pais_nac;
   $this->telefono_celular = $old_value_telefono_celular;
   $this->pais_rec = $old_value_pais_rec;

   if ('' != $this->nacionalidad)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_nacionalidad'][] = $rs->fields[0];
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
$nacionalidad_look = (isset($aLookup[0][$unformatted_value_nacionalidad])) ? $aLookup[0][$unformatted_value_nacionalidad] : $this->nacionalidad;
?>
<span id="id_read_on_nacionalidad" class="sc-ui-readonly-nacionalidad css_nacionalidad_line" style="<?php echo $sStyleReadLab_nacionalidad; ?>"><?php echo str_replace("<", "&lt;", $nacionalidad_look); ?></span><span id="id_read_off_nacionalidad" style="white-space: nowrap;<?php echo $sStyleReadInp_nacionalidad; ?>">
 <input class="sc-js-input scFormObjectOdd css_nacionalidad_obj" style="display: none;" id="id_sc_field_nacionalidad" type=text name="nacionalidad" value="<?php echo $this->form_encode_input($nacionalidad) ?>"
 size=11 style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['nacionalidad']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['nacionalidad']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['nacionalidad'] = $this->nacionalidad;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_nacionalidad']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_nacionalidad'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_nacionalidad']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_nacionalidad'] = array(); 
    }

   $old_value_identificacion = $this->identificacion;
   $old_value_nacionalidad = $this->nacionalidad;
   $old_value_fecha_nacimiento = $this->fecha_nacimiento;
   $old_value_pais_nac = $this->pais_nac;
   $old_value_telefono_celular = $this->telefono_celular;
   $old_value_pais_rec = $this->pais_rec;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("nacionalidad");

   $unformatted_value_identificacion = $this->identificacion;
   $unformatted_value_nacionalidad = $this->nacionalidad;
   $unformatted_value_fecha_nacimiento = $this->fecha_nacimiento;
   $unformatted_value_pais_nac = $this->pais_nac;
   $unformatted_value_telefono_celular = $this->telefono_celular;
   $unformatted_value_pais_rec = $this->pais_rec;

   $nm_comando = "SELECT id, name FROM country WHERE id = " . substr($this->Db->qstr($this->nacionalidad), 1, -1) . " ORDER BY name";

   $this->identificacion = $old_value_identificacion;
   $this->nacionalidad = $old_value_nacionalidad;
   $this->fecha_nacimiento = $old_value_fecha_nacimiento;
   $this->pais_nac = $old_value_pais_nac;
   $this->telefono_celular = $old_value_telefono_celular;
   $this->pais_rec = $old_value_pais_rec;

   if ('' != $this->nacionalidad)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_nacionalidad'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_nacionalidad])) ? $aLookup[0][$unformatted_value_nacionalidad] : '';
?>
<input type="text" id="id_ac_nacionalidad" name="nacionalidad_autocomp" class="scFormObjectOdd sc-ui-autocomp-nacionalidad css_nacionalidad_obj" size="30" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['nacionalidad']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['nacionalidad']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_nacionalidad_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_nacionalidad_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_nacionalidad_dumb = ('' == $sStyleHidden_nacionalidad) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_nacionalidad_dumb" style="<?php echo $sStyleHidden_nacionalidad_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf1\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Fecha y Lugar de nacimiento<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['fecha_nacimiento']))
    {
        $this->nm_new_label['fecha_nacimiento'] = "Fecha Nacimiento";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fecha_nacimiento = $this->fecha_nacimiento;
   $sStyleHidden_fecha_nacimiento = '';
   if (isset($this->nmgp_cmp_hidden['fecha_nacimiento']) && $this->nmgp_cmp_hidden['fecha_nacimiento'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fecha_nacimiento']);
       $sStyleHidden_fecha_nacimiento = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fecha_nacimiento = 'display: none;';
   $sStyleReadInp_fecha_nacimiento = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fecha_nacimiento']) && $this->nmgp_cmp_readonly['fecha_nacimiento'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fecha_nacimiento']);
       $sStyleReadLab_fecha_nacimiento = '';
       $sStyleReadInp_fecha_nacimiento = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fecha_nacimiento']) && $this->nmgp_cmp_hidden['fecha_nacimiento'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fecha_nacimiento" value="<?php echo $this->form_encode_input($fecha_nacimiento) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fecha_nacimiento_line" id="hidden_field_data_fecha_nacimiento" style="<?php echo $sStyleHidden_fecha_nacimiento; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fecha_nacimiento_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fecha_nacimiento_label"><span id="id_label_fecha_nacimiento"><?php echo $this->nm_new_label['fecha_nacimiento']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fecha_nacimiento"]) &&  $this->nmgp_cmp_readonly["fecha_nacimiento"] == "on") { 

 ?>
<input type="hidden" name="fecha_nacimiento" value="<?php echo $this->form_encode_input($fecha_nacimiento) . "\">" . $fecha_nacimiento . ""; ?>
<?php } else { ?>
<?php
    $old_fecha_nacimiento = $this->fecha_nacimiento;
    nmgp_Form_Datas($this->fecha_nacimiento, $this->field_config['fecha_nacimiento']['date_format'], $this->field_config['fecha_nacimiento']['date_sep']);
?>
<span id="id_read_on_fecha_nacimiento" class="css_fecha_nacimiento_line" style="<?php echo $sStyleReadLab_fecha_nacimiento; ?>"><?php echo $this->form_encode_input($this->fecha_nacimiento); ?></span><span id="id_read_off_fecha_nacimiento" style="<?php echo $sStyleReadInp_fecha_nacimiento; ?>"><?php
    $this->fecha_nacimiento = $old_fecha_nacimiento;
?>
<?php
    $s_date_info_pos  = strtolower(str_replace('aaaa', 'yyyy', $this->field_config['fecha_nacimiento']['date_format']));
    $i_date_pos_day   = strpos($s_date_info_pos, 'dd');
    $i_date_pos_month = strpos($s_date_info_pos, 'mm');
    $i_date_pos_year  = strpos($s_date_info_pos, 'yyyy');
    $i_arr_date_pos   = array($i_date_pos_day => 'd', $i_date_pos_month => 'm', $i_date_pos_year => 'y');
    ksort($i_arr_date_pos);
    $old_fecha_nacimiento = $this->fecha_nacimiento;
    nmgp_Form_Datas($this->fecha_nacimiento, $this->field_config['fecha_nacimiento']['date_format'], $this->field_config['fecha_nacimiento']['date_sep']);
?>
<?php
    foreach ($i_arr_date_pos as $IX => $Part_date)
    {
        if ($Part_date == "d")
        {
?>
<select class="sc-js-input scFormObjectOdd css_fecha_nacimiento_obj" style="" name="fecha_nacimiento_dia" id="id_sc_field_fecha_nacimiento_dia">
  <option value=""></option>
  <option value="01"<?php  if (substr($this->fecha_nacimiento, $i_date_pos_day, 2) == "01") { echo " selected" ;} ?>>01</option>
  <option value="02"<?php  if (substr($this->fecha_nacimiento, $i_date_pos_day, 2) == "02") { echo " selected" ;} ?>>02</option>
  <option value="03"<?php  if (substr($this->fecha_nacimiento, $i_date_pos_day, 2) == "03") { echo " selected" ;} ?>>03</option>
  <option value="04"<?php  if (substr($this->fecha_nacimiento, $i_date_pos_day, 2) == "04") { echo " selected" ;} ?>>04</option>
  <option value="05"<?php  if (substr($this->fecha_nacimiento, $i_date_pos_day, 2) == "05") { echo " selected" ;} ?>>05</option>
  <option value="06"<?php  if (substr($this->fecha_nacimiento, $i_date_pos_day, 2) == "06") { echo " selected" ;} ?>>06</option>
  <option value="07"<?php  if (substr($this->fecha_nacimiento, $i_date_pos_day, 2) == "07") { echo " selected" ;} ?>>07</option>
  <option value="08"<?php  if (substr($this->fecha_nacimiento, $i_date_pos_day, 2) == "08") { echo " selected" ;} ?>>08</option>
  <option value="09"<?php  if (substr($this->fecha_nacimiento, $i_date_pos_day, 2) == "09") { echo " selected" ;} ?>>09</option>
  <option value="10"<?php  if (substr($this->fecha_nacimiento, $i_date_pos_day, 2) == "10") { echo " selected" ;} ?>>10</option>
  <option value="11"<?php  if (substr($this->fecha_nacimiento, $i_date_pos_day, 2) == "11") { echo " selected" ;} ?>>11</option>
  <option value="12"<?php  if (substr($this->fecha_nacimiento, $i_date_pos_day, 2) == "12") { echo " selected" ;} ?>>12</option>
  <option value="13"<?php  if (substr($this->fecha_nacimiento, $i_date_pos_day, 2) == "13") { echo " selected" ;} ?>>13</option>
  <option value="14"<?php  if (substr($this->fecha_nacimiento, $i_date_pos_day, 2) == "14") { echo " selected" ;} ?>>14</option>
  <option value="15"<?php  if (substr($this->fecha_nacimiento, $i_date_pos_day, 2) == "15") { echo " selected" ;} ?>>15</option>
  <option value="16"<?php  if (substr($this->fecha_nacimiento, $i_date_pos_day, 2) == "16") { echo " selected" ;} ?>>16</option>
  <option value="17"<?php  if (substr($this->fecha_nacimiento, $i_date_pos_day, 2) == "17") { echo " selected" ;} ?>>17</option>
  <option value="18"<?php  if (substr($this->fecha_nacimiento, $i_date_pos_day, 2) == "18") { echo " selected" ;} ?>>18</option>
  <option value="19"<?php  if (substr($this->fecha_nacimiento, $i_date_pos_day, 2) == "19") { echo " selected" ;} ?>>19</option>
  <option value="20"<?php  if (substr($this->fecha_nacimiento, $i_date_pos_day, 2) == "20") { echo " selected" ;} ?>>20</option>
  <option value="21"<?php  if (substr($this->fecha_nacimiento, $i_date_pos_day, 2) == "21") { echo " selected" ;} ?>>21</option>
  <option value="22"<?php  if (substr($this->fecha_nacimiento, $i_date_pos_day, 2) == "22") { echo " selected" ;} ?>>22</option>
  <option value="23"<?php  if (substr($this->fecha_nacimiento, $i_date_pos_day, 2) == "23") { echo " selected" ;} ?>>23</option>
  <option value="24"<?php  if (substr($this->fecha_nacimiento, $i_date_pos_day, 2) == "24") { echo " selected" ;} ?>>24</option>
  <option value="25"<?php  if (substr($this->fecha_nacimiento, $i_date_pos_day, 2) == "25") { echo " selected" ;} ?>>25</option>
  <option value="26"<?php  if (substr($this->fecha_nacimiento, $i_date_pos_day, 2) == "26") { echo " selected" ;} ?>>26</option>
  <option value="27"<?php  if (substr($this->fecha_nacimiento, $i_date_pos_day, 2) == "27") { echo " selected" ;} ?>>27</option>
  <option value="28"<?php  if (substr($this->fecha_nacimiento, $i_date_pos_day, 2) == "28") { echo " selected" ;} ?>>28</option>
  <option value="29"<?php  if (substr($this->fecha_nacimiento, $i_date_pos_day, 2) == "29") { echo " selected" ;} ?>>29</option>
  <option value="30"<?php  if (substr($this->fecha_nacimiento, $i_date_pos_day, 2) == "30") { echo " selected" ;} ?>>30</option>
  <option value="31"<?php  if (substr($this->fecha_nacimiento, $i_date_pos_day, 2) == "31") { echo " selected" ;} ?>>31</option>
</select>
<?php
        }
        if ($Part_date == "m")
        {
?>
<select class="sc-js-input scFormObjectOdd css_fecha_nacimiento_obj" style="" name="fecha_nacimiento_mes" id="id_sc_field_fecha_nacimiento_mes">
  <option value=""></option>
  <option value="01"<?php  if (substr($this->fecha_nacimiento, $i_date_pos_month, 2) == "01") { echo " selected" ;} ?>>01</option>
  <option value="02"<?php  if (substr($this->fecha_nacimiento, $i_date_pos_month, 2) == "02") { echo " selected" ;} ?>>02</option>
  <option value="03"<?php  if (substr($this->fecha_nacimiento, $i_date_pos_month, 2) == "03") { echo " selected" ;} ?>>03</option>
  <option value="04"<?php  if (substr($this->fecha_nacimiento, $i_date_pos_month, 2) == "04") { echo " selected" ;} ?>>04</option>
  <option value="05"<?php  if (substr($this->fecha_nacimiento, $i_date_pos_month, 2) == "05") { echo " selected" ;} ?>>05</option>
  <option value="06"<?php  if (substr($this->fecha_nacimiento, $i_date_pos_month, 2) == "06") { echo " selected" ;} ?>>06</option>
  <option value="07"<?php  if (substr($this->fecha_nacimiento, $i_date_pos_month, 2) == "07") { echo " selected" ;} ?>>07</option>
  <option value="08"<?php  if (substr($this->fecha_nacimiento, $i_date_pos_month, 2) == "08") { echo " selected" ;} ?>>08</option>
  <option value="09"<?php  if (substr($this->fecha_nacimiento, $i_date_pos_month, 2) == "09") { echo " selected" ;} ?>>09</option>
  <option value="10"<?php  if (substr($this->fecha_nacimiento, $i_date_pos_month, 2) == "10") { echo " selected" ;} ?>>10</option>
  <option value="11"<?php  if (substr($this->fecha_nacimiento, $i_date_pos_month, 2) == "11") { echo " selected" ;} ?>>11</option>
  <option value="12"<?php  if (substr($this->fecha_nacimiento, $i_date_pos_month, 2) == "12") { echo " selected" ;} ?>>12</option>
</select>
<?php
        }
        if ($Part_date == "y")
        {
?>
<input class="sc-js-input scFormObjectOdd css_fecha_nacimiento_obj" style="" type="text" name="fecha_nacimiento_ano" id="id_sc_field_fecha_nacimiento_ano" value="<?php echo $this->form_encode_input(substr($this->fecha_nacimiento, $i_date_pos_year, 4)); ?>" size=4 maxlength=4 class="sc-js-input scFormObjectOdd" alt="{datatype: 'integer', thousandsSep: '', maxLength: 4}" >
<?php
        }
    }
?>
<input type="hidden" id="id_sc_dummy_fecha_nacimiento" /><?php
     $this->fecha_nacimiento = $old_fecha_nacimiento;
?>
<?php  } ?>
</span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fecha_nacimiento_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_nacimiento_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['pais_nac']))
    {
        $this->nm_new_label['pais_nac'] = "Pais Nac";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $pais_nac = $this->pais_nac;
   $sStyleHidden_pais_nac = '';
   if (isset($this->nmgp_cmp_hidden['pais_nac']) && $this->nmgp_cmp_hidden['pais_nac'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['pais_nac']);
       $sStyleHidden_pais_nac = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_pais_nac = 'display: none;';
   $sStyleReadInp_pais_nac = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['pais_nac']) && $this->nmgp_cmp_readonly['pais_nac'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['pais_nac']);
       $sStyleReadLab_pais_nac = '';
       $sStyleReadInp_pais_nac = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['pais_nac']) && $this->nmgp_cmp_hidden['pais_nac'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="pais_nac" value="<?php echo $this->form_encode_input($pais_nac) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_pais_nac_line" id="hidden_field_data_pais_nac" style="<?php echo $sStyleHidden_pais_nac; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_pais_nac_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_pais_nac_label"><span id="id_label_pais_nac"><?php echo $this->nm_new_label['pais_nac']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["pais_nac"]) &&  $this->nmgp_cmp_readonly["pais_nac"] == "on") { 

 ?>
<input type="hidden" name="pais_nac" value="<?php echo $this->form_encode_input($pais_nac) . "\">" . $pais_nac . ""; ?>
<?php } else { ?>

<?php
$aRecData['pais_nac'] = $this->pais_nac;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_pais_nac']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_pais_nac'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_pais_nac']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_pais_nac'] = array(); 
    }

   $old_value_identificacion = $this->identificacion;
   $old_value_nacionalidad = $this->nacionalidad;
   $old_value_fecha_nacimiento = $this->fecha_nacimiento;
   $old_value_pais_nac = $this->pais_nac;
   $old_value_telefono_celular = $this->telefono_celular;
   $old_value_pais_rec = $this->pais_rec;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("pais_nac");

   $unformatted_value_identificacion = $this->identificacion;
   $unformatted_value_nacionalidad = $this->nacionalidad;
   $unformatted_value_fecha_nacimiento = $this->fecha_nacimiento;
   $unformatted_value_pais_nac = $this->pais_nac;
   $unformatted_value_telefono_celular = $this->telefono_celular;
   $unformatted_value_pais_rec = $this->pais_rec;

   $nm_comando = "SELECT id, name FROM country WHERE id = " . substr($this->Db->qstr($this->pais_nac), 1, -1) . " ORDER BY name";

   $this->identificacion = $old_value_identificacion;
   $this->nacionalidad = $old_value_nacionalidad;
   $this->fecha_nacimiento = $old_value_fecha_nacimiento;
   $this->pais_nac = $old_value_pais_nac;
   $this->telefono_celular = $old_value_telefono_celular;
   $this->pais_rec = $old_value_pais_rec;

   if ('' != $this->pais_nac)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_pais_nac'][] = $rs->fields[0];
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
$pais_nac_look = (isset($aLookup[0][$unformatted_value_pais_nac])) ? $aLookup[0][$unformatted_value_pais_nac] : $this->pais_nac;
?>
<span id="id_read_on_pais_nac" class="sc-ui-readonly-pais_nac css_pais_nac_line" style="<?php echo $sStyleReadLab_pais_nac; ?>"><?php echo str_replace("<", "&lt;", $pais_nac_look); ?></span><span id="id_read_off_pais_nac" style="white-space: nowrap;<?php echo $sStyleReadInp_pais_nac; ?>">
 <input class="sc-js-input scFormObjectOdd css_pais_nac_obj" style="display: none;" id="id_sc_field_pais_nac" type=text name="pais_nac" value="<?php echo $this->form_encode_input($pais_nac) ?>"
 size=11 style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['pais_nac']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['pais_nac']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['pais_nac'] = $this->pais_nac;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_pais_nac']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_pais_nac'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_pais_nac']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_pais_nac'] = array(); 
    }

   $old_value_identificacion = $this->identificacion;
   $old_value_nacionalidad = $this->nacionalidad;
   $old_value_fecha_nacimiento = $this->fecha_nacimiento;
   $old_value_pais_nac = $this->pais_nac;
   $old_value_telefono_celular = $this->telefono_celular;
   $old_value_pais_rec = $this->pais_rec;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("pais_nac");

   $unformatted_value_identificacion = $this->identificacion;
   $unformatted_value_nacionalidad = $this->nacionalidad;
   $unformatted_value_fecha_nacimiento = $this->fecha_nacimiento;
   $unformatted_value_pais_nac = $this->pais_nac;
   $unformatted_value_telefono_celular = $this->telefono_celular;
   $unformatted_value_pais_rec = $this->pais_rec;

   $nm_comando = "SELECT id, name FROM country WHERE id = " . substr($this->Db->qstr($this->pais_nac), 1, -1) . " ORDER BY name";

   $this->identificacion = $old_value_identificacion;
   $this->nacionalidad = $old_value_nacionalidad;
   $this->fecha_nacimiento = $old_value_fecha_nacimiento;
   $this->pais_nac = $old_value_pais_nac;
   $this->telefono_celular = $old_value_telefono_celular;
   $this->pais_rec = $old_value_pais_rec;

   if ('' != $this->pais_nac)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_pais_nac'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_pais_nac])) ? $aLookup[0][$unformatted_value_pais_nac] : '';
?>
<input type="text" id="id_ac_pais_nac" name="pais_nac_autocomp" class="scFormObjectOdd sc-ui-autocomp-pais_nac css_pais_nac_obj" size="30" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['pais_nac']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['pais_nac']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_pais_nac_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_pais_nac_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['dpt_o_provincia_nac']))
    {
        $this->nm_new_label['dpt_o_provincia_nac'] = "Dpt O Provincia Nac";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $dpt_o_provincia_nac = $this->dpt_o_provincia_nac;
   $sStyleHidden_dpt_o_provincia_nac = '';
   if (isset($this->nmgp_cmp_hidden['dpt_o_provincia_nac']) && $this->nmgp_cmp_hidden['dpt_o_provincia_nac'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['dpt_o_provincia_nac']);
       $sStyleHidden_dpt_o_provincia_nac = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_dpt_o_provincia_nac = 'display: none;';
   $sStyleReadInp_dpt_o_provincia_nac = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['dpt_o_provincia_nac']) && $this->nmgp_cmp_readonly['dpt_o_provincia_nac'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['dpt_o_provincia_nac']);
       $sStyleReadLab_dpt_o_provincia_nac = '';
       $sStyleReadInp_dpt_o_provincia_nac = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['dpt_o_provincia_nac']) && $this->nmgp_cmp_hidden['dpt_o_provincia_nac'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="dpt_o_provincia_nac" value="<?php echo $this->form_encode_input($dpt_o_provincia_nac) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_dpt_o_provincia_nac_line" id="hidden_field_data_dpt_o_provincia_nac" style="<?php echo $sStyleHidden_dpt_o_provincia_nac; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_dpt_o_provincia_nac_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_dpt_o_provincia_nac_label"><span id="id_label_dpt_o_provincia_nac"><?php echo $this->nm_new_label['dpt_o_provincia_nac']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["dpt_o_provincia_nac"]) &&  $this->nmgp_cmp_readonly["dpt_o_provincia_nac"] == "on") { 

 ?>
<input type="hidden" name="dpt_o_provincia_nac" value="<?php echo $this->form_encode_input($dpt_o_provincia_nac) . "\">" . $dpt_o_provincia_nac . ""; ?>
<?php } else { ?>

<?php
$aRecData['dpt_o_provincia_nac'] = $this->dpt_o_provincia_nac;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_dpt_o_provincia_nac']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_dpt_o_provincia_nac'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_dpt_o_provincia_nac']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_dpt_o_provincia_nac'] = array(); 
    }

   $old_value_identificacion = $this->identificacion;
   $old_value_nacionalidad = $this->nacionalidad;
   $old_value_fecha_nacimiento = $this->fecha_nacimiento;
   $old_value_pais_nac = $this->pais_nac;
   $old_value_telefono_celular = $this->telefono_celular;
   $old_value_pais_rec = $this->pais_rec;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_identificacion = $this->identificacion;
   $unformatted_value_nacionalidad = $this->nacionalidad;
   $unformatted_value_fecha_nacimiento = $this->fecha_nacimiento;
   $unformatted_value_pais_nac = $this->pais_nac;
   $unformatted_value_telefono_celular = $this->telefono_celular;
   $unformatted_value_pais_rec = $this->pais_rec;

   $nm_comando = "SELECT iddepartamento, nombre FROM departamento WHERE iddepartamento = " . substr($this->Db->qstr($this->dpt_o_provincia_nac), 1, -1) . " ORDER BY nombre";

   $this->identificacion = $old_value_identificacion;
   $this->nacionalidad = $old_value_nacionalidad;
   $this->fecha_nacimiento = $old_value_fecha_nacimiento;
   $this->pais_nac = $old_value_pais_nac;
   $this->telefono_celular = $old_value_telefono_celular;
   $this->pais_rec = $old_value_pais_rec;

   if ('' != $this->dpt_o_provincia_nac)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_dpt_o_provincia_nac'][] = $rs->fields[0];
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
$dpt_o_provincia_nac_look = (isset($aLookup[0][$this->dpt_o_provincia_nac])) ? $aLookup[0][$this->dpt_o_provincia_nac] : $this->dpt_o_provincia_nac;
?>
<span id="id_read_on_dpt_o_provincia_nac" class="sc-ui-readonly-dpt_o_provincia_nac css_dpt_o_provincia_nac_line" style="<?php echo $sStyleReadLab_dpt_o_provincia_nac; ?>"><?php echo str_replace("<", "&lt;", $dpt_o_provincia_nac_look); ?></span><span id="id_read_off_dpt_o_provincia_nac" style="white-space: nowrap;<?php echo $sStyleReadInp_dpt_o_provincia_nac; ?>">
 <input class="sc-js-input scFormObjectOdd css_dpt_o_provincia_nac_obj" style="display: none;" id="id_sc_field_dpt_o_provincia_nac" type=text name="dpt_o_provincia_nac" value="<?php echo $this->form_encode_input($dpt_o_provincia_nac) ?>"
 size=11 maxlength=11 style="display: none" alt="{datatype: 'text', maxLength: 11, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['dpt_o_provincia_nac'] = $this->dpt_o_provincia_nac;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_dpt_o_provincia_nac']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_dpt_o_provincia_nac'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_dpt_o_provincia_nac']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_dpt_o_provincia_nac'] = array(); 
    }

   $old_value_identificacion = $this->identificacion;
   $old_value_nacionalidad = $this->nacionalidad;
   $old_value_fecha_nacimiento = $this->fecha_nacimiento;
   $old_value_pais_nac = $this->pais_nac;
   $old_value_telefono_celular = $this->telefono_celular;
   $old_value_pais_rec = $this->pais_rec;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_identificacion = $this->identificacion;
   $unformatted_value_nacionalidad = $this->nacionalidad;
   $unformatted_value_fecha_nacimiento = $this->fecha_nacimiento;
   $unformatted_value_pais_nac = $this->pais_nac;
   $unformatted_value_telefono_celular = $this->telefono_celular;
   $unformatted_value_pais_rec = $this->pais_rec;

   $nm_comando = "SELECT iddepartamento, nombre FROM departamento WHERE iddepartamento = " . substr($this->Db->qstr($this->dpt_o_provincia_nac), 1, -1) . " ORDER BY nombre";

   $this->identificacion = $old_value_identificacion;
   $this->nacionalidad = $old_value_nacionalidad;
   $this->fecha_nacimiento = $old_value_fecha_nacimiento;
   $this->pais_nac = $old_value_pais_nac;
   $this->telefono_celular = $old_value_telefono_celular;
   $this->pais_rec = $old_value_pais_rec;

   if ('' != $this->dpt_o_provincia_nac)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_dpt_o_provincia_nac'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$this->dpt_o_provincia_nac])) ? $aLookup[0][$this->dpt_o_provincia_nac] : '';
?>
<input type="text" id="id_ac_dpt_o_provincia_nac" name="dpt_o_provincia_nac_autocomp" class="scFormObjectOdd sc-ui-autocomp-dpt_o_provincia_nac css_dpt_o_provincia_nac_obj" size="30" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'text', maxLength: 11, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_dpt_o_provincia_nac_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_dpt_o_provincia_nac_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['municipio_nac']))
    {
        $this->nm_new_label['municipio_nac'] = "Municipio Nac";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $municipio_nac = $this->municipio_nac;
   $sStyleHidden_municipio_nac = '';
   if (isset($this->nmgp_cmp_hidden['municipio_nac']) && $this->nmgp_cmp_hidden['municipio_nac'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['municipio_nac']);
       $sStyleHidden_municipio_nac = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_municipio_nac = 'display: none;';
   $sStyleReadInp_municipio_nac = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['municipio_nac']) && $this->nmgp_cmp_readonly['municipio_nac'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['municipio_nac']);
       $sStyleReadLab_municipio_nac = '';
       $sStyleReadInp_municipio_nac = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['municipio_nac']) && $this->nmgp_cmp_hidden['municipio_nac'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="municipio_nac" value="<?php echo $this->form_encode_input($municipio_nac) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_municipio_nac_line" id="hidden_field_data_municipio_nac" style="<?php echo $sStyleHidden_municipio_nac; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_municipio_nac_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_municipio_nac_label"><span id="id_label_municipio_nac"><?php echo $this->nm_new_label['municipio_nac']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["municipio_nac"]) &&  $this->nmgp_cmp_readonly["municipio_nac"] == "on") { 

 ?>
<input type="hidden" name="municipio_nac" value="<?php echo $this->form_encode_input($municipio_nac) . "\">" . $municipio_nac . ""; ?>
<?php } else { ?>

<?php
$aRecData['municipio_nac'] = $this->municipio_nac;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_municipio_nac']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_municipio_nac'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_municipio_nac']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_municipio_nac'] = array(); 
    }

   $old_value_identificacion = $this->identificacion;
   $old_value_nacionalidad = $this->nacionalidad;
   $old_value_fecha_nacimiento = $this->fecha_nacimiento;
   $old_value_pais_nac = $this->pais_nac;
   $old_value_telefono_celular = $this->telefono_celular;
   $old_value_pais_rec = $this->pais_rec;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_identificacion = $this->identificacion;
   $unformatted_value_nacionalidad = $this->nacionalidad;
   $unformatted_value_fecha_nacimiento = $this->fecha_nacimiento;
   $unformatted_value_pais_nac = $this->pais_nac;
   $unformatted_value_telefono_celular = $this->telefono_celular;
   $unformatted_value_pais_rec = $this->pais_rec;

   $nm_comando = "SELECT idmunicipios, nombremunicipio FROM municipio WHERE idmunicipios = " . substr($this->Db->qstr($this->municipio_nac), 1, -1) . " ORDER BY nombremunicipio";

   $this->identificacion = $old_value_identificacion;
   $this->nacionalidad = $old_value_nacionalidad;
   $this->fecha_nacimiento = $old_value_fecha_nacimiento;
   $this->pais_nac = $old_value_pais_nac;
   $this->telefono_celular = $old_value_telefono_celular;
   $this->pais_rec = $old_value_pais_rec;

   if ('' != $this->municipio_nac)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_municipio_nac'][] = $rs->fields[0];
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
$municipio_nac_look = (isset($aLookup[0][$this->municipio_nac])) ? $aLookup[0][$this->municipio_nac] : $this->municipio_nac;
?>
<span id="id_read_on_municipio_nac" class="sc-ui-readonly-municipio_nac css_municipio_nac_line" style="<?php echo $sStyleReadLab_municipio_nac; ?>"><?php echo str_replace("<", "&lt;", $municipio_nac_look); ?></span><span id="id_read_off_municipio_nac" style="white-space: nowrap;<?php echo $sStyleReadInp_municipio_nac; ?>">
 <input class="sc-js-input scFormObjectOdd css_municipio_nac_obj" style="display: none;" id="id_sc_field_municipio_nac" type=text name="municipio_nac" value="<?php echo $this->form_encode_input($municipio_nac) ?>"
 size=11 maxlength=11 style="display: none" alt="{datatype: 'text', maxLength: 11, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['municipio_nac'] = $this->municipio_nac;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_municipio_nac']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_municipio_nac'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_municipio_nac']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_municipio_nac'] = array(); 
    }

   $old_value_identificacion = $this->identificacion;
   $old_value_nacionalidad = $this->nacionalidad;
   $old_value_fecha_nacimiento = $this->fecha_nacimiento;
   $old_value_pais_nac = $this->pais_nac;
   $old_value_telefono_celular = $this->telefono_celular;
   $old_value_pais_rec = $this->pais_rec;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_identificacion = $this->identificacion;
   $unformatted_value_nacionalidad = $this->nacionalidad;
   $unformatted_value_fecha_nacimiento = $this->fecha_nacimiento;
   $unformatted_value_pais_nac = $this->pais_nac;
   $unformatted_value_telefono_celular = $this->telefono_celular;
   $unformatted_value_pais_rec = $this->pais_rec;

   $nm_comando = "SELECT idmunicipios, nombremunicipio FROM municipio WHERE idmunicipios = " . substr($this->Db->qstr($this->municipio_nac), 1, -1) . " ORDER BY nombremunicipio";

   $this->identificacion = $old_value_identificacion;
   $this->nacionalidad = $old_value_nacionalidad;
   $this->fecha_nacimiento = $old_value_fecha_nacimiento;
   $this->pais_nac = $old_value_pais_nac;
   $this->telefono_celular = $old_value_telefono_celular;
   $this->pais_rec = $old_value_pais_rec;

   if ('' != $this->municipio_nac)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_municipio_nac'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$this->municipio_nac])) ? $aLookup[0][$this->municipio_nac] : '';
?>
<input type="text" id="id_ac_municipio_nac" name="municipio_nac_autocomp" class="scFormObjectOdd sc-ui-autocomp-municipio_nac css_municipio_nac_obj" size="30" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'text', maxLength: 11, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_municipio_nac_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_municipio_nac_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_municipio_nac_dumb = ('' == $sStyleHidden_municipio_nac) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_municipio_nac_dumb" style="<?php echo $sStyleHidden_municipio_nac_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf2\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Contacto y lugar de residencia <?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['direccion']))
    {
        $this->nm_new_label['direccion'] = "Dirección ";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $direccion = $this->direccion;
   $sStyleHidden_direccion = '';
   if (isset($this->nmgp_cmp_hidden['direccion']) && $this->nmgp_cmp_hidden['direccion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['direccion']);
       $sStyleHidden_direccion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_direccion = 'display: none;';
   $sStyleReadInp_direccion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['direccion']) && $this->nmgp_cmp_readonly['direccion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['direccion']);
       $sStyleReadLab_direccion = '';
       $sStyleReadInp_direccion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['direccion']) && $this->nmgp_cmp_hidden['direccion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="direccion" value="<?php echo $this->form_encode_input($direccion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_direccion_line" id="hidden_field_data_direccion" style="<?php echo $sStyleHidden_direccion; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_direccion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_direccion_label"><span id="id_label_direccion"><?php echo $this->nm_new_label['direccion']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["direccion"]) &&  $this->nmgp_cmp_readonly["direccion"] == "on") { 

 ?>
<input type="hidden" name="direccion" value="<?php echo $this->form_encode_input($direccion) . "\">" . $direccion . ""; ?>
<?php } else { ?>
<span id="id_read_on_direccion" class="sc-ui-readonly-direccion css_direccion_line" style="<?php echo $sStyleReadLab_direccion; ?>"><?php echo $this->form_encode_input($this->direccion); ?></span><span id="id_read_off_direccion" style="white-space: nowrap;<?php echo $sStyleReadInp_direccion; ?>">
 <input class="sc-js-input scFormObjectOdd css_direccion_obj" style="" id="id_sc_field_direccion" type=text name="direccion" value="<?php echo $this->form_encode_input($direccion) ?>"
 size=50 maxlength=100 alt="{datatype: 'text', maxLength: 100, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_direccion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_direccion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['telefono_celular']))
    {
        $this->nm_new_label['telefono_celular'] = "Teléfono Celular";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $telefono_celular = $this->telefono_celular;
   $sStyleHidden_telefono_celular = '';
   if (isset($this->nmgp_cmp_hidden['telefono_celular']) && $this->nmgp_cmp_hidden['telefono_celular'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['telefono_celular']);
       $sStyleHidden_telefono_celular = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_telefono_celular = 'display: none;';
   $sStyleReadInp_telefono_celular = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['telefono_celular']) && $this->nmgp_cmp_readonly['telefono_celular'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['telefono_celular']);
       $sStyleReadLab_telefono_celular = '';
       $sStyleReadInp_telefono_celular = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['telefono_celular']) && $this->nmgp_cmp_hidden['telefono_celular'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="telefono_celular" value="<?php echo $this->form_encode_input($telefono_celular) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_telefono_celular_line" id="hidden_field_data_telefono_celular" style="<?php echo $sStyleHidden_telefono_celular; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_telefono_celular_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_telefono_celular_label"><span id="id_label_telefono_celular"><?php echo $this->nm_new_label['telefono_celular']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["telefono_celular"]) &&  $this->nmgp_cmp_readonly["telefono_celular"] == "on") { 

 ?>
<input type="hidden" name="telefono_celular" value="<?php echo $this->form_encode_input($telefono_celular) . "\">" . $telefono_celular . ""; ?>
<?php } else { ?>
<span id="id_read_on_telefono_celular" class="sc-ui-readonly-telefono_celular css_telefono_celular_line" style="<?php echo $sStyleReadLab_telefono_celular; ?>"><?php echo $this->form_encode_input($this->telefono_celular); ?></span><span id="id_read_off_telefono_celular" style="white-space: nowrap;<?php echo $sStyleReadInp_telefono_celular; ?>">
 <input class="sc-js-input scFormObjectOdd css_telefono_celular_obj" style="" id="id_sc_field_telefono_celular" type=text name="telefono_celular" value="<?php echo $this->form_encode_input($telefono_celular) ?>"
 size=15 alt="{datatype: 'integer', maxLength: 15, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['telefono_celular']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['telefono_celular']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_telefono_celular_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_telefono_celular_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['pais_rec']))
    {
        $this->nm_new_label['pais_rec'] = "Pais Rec";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $pais_rec = $this->pais_rec;
   $sStyleHidden_pais_rec = '';
   if (isset($this->nmgp_cmp_hidden['pais_rec']) && $this->nmgp_cmp_hidden['pais_rec'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['pais_rec']);
       $sStyleHidden_pais_rec = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_pais_rec = 'display: none;';
   $sStyleReadInp_pais_rec = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['pais_rec']) && $this->nmgp_cmp_readonly['pais_rec'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['pais_rec']);
       $sStyleReadLab_pais_rec = '';
       $sStyleReadInp_pais_rec = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['pais_rec']) && $this->nmgp_cmp_hidden['pais_rec'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="pais_rec" value="<?php echo $this->form_encode_input($pais_rec) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_pais_rec_line" id="hidden_field_data_pais_rec" style="<?php echo $sStyleHidden_pais_rec; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_pais_rec_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_pais_rec_label"><span id="id_label_pais_rec"><?php echo $this->nm_new_label['pais_rec']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["pais_rec"]) &&  $this->nmgp_cmp_readonly["pais_rec"] == "on") { 

 ?>
<input type="hidden" name="pais_rec" value="<?php echo $this->form_encode_input($pais_rec) . "\">" . $pais_rec . ""; ?>
<?php } else { ?>

<?php
$aRecData['pais_rec'] = $this->pais_rec;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_pais_rec']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_pais_rec'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_pais_rec']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_pais_rec'] = array(); 
    }

   $old_value_identificacion = $this->identificacion;
   $old_value_nacionalidad = $this->nacionalidad;
   $old_value_fecha_nacimiento = $this->fecha_nacimiento;
   $old_value_pais_nac = $this->pais_nac;
   $old_value_telefono_celular = $this->telefono_celular;
   $old_value_pais_rec = $this->pais_rec;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("pais_rec");

   $unformatted_value_identificacion = $this->identificacion;
   $unformatted_value_nacionalidad = $this->nacionalidad;
   $unformatted_value_fecha_nacimiento = $this->fecha_nacimiento;
   $unformatted_value_pais_nac = $this->pais_nac;
   $unformatted_value_telefono_celular = $this->telefono_celular;
   $unformatted_value_pais_rec = $this->pais_rec;

   $nm_comando = "SELECT id, name FROM country WHERE id = " . substr($this->Db->qstr($this->pais_rec), 1, -1) . " ORDER BY name";

   $this->identificacion = $old_value_identificacion;
   $this->nacionalidad = $old_value_nacionalidad;
   $this->fecha_nacimiento = $old_value_fecha_nacimiento;
   $this->pais_nac = $old_value_pais_nac;
   $this->telefono_celular = $old_value_telefono_celular;
   $this->pais_rec = $old_value_pais_rec;

   if ('' != $this->pais_rec)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_pais_rec'][] = $rs->fields[0];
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
$pais_rec_look = (isset($aLookup[0][$unformatted_value_pais_rec])) ? $aLookup[0][$unformatted_value_pais_rec] : $this->pais_rec;
?>
<span id="id_read_on_pais_rec" class="sc-ui-readonly-pais_rec css_pais_rec_line" style="<?php echo $sStyleReadLab_pais_rec; ?>"><?php echo str_replace("<", "&lt;", $pais_rec_look); ?></span><span id="id_read_off_pais_rec" style="white-space: nowrap;<?php echo $sStyleReadInp_pais_rec; ?>">
 <input class="sc-js-input scFormObjectOdd css_pais_rec_obj" style="display: none;" id="id_sc_field_pais_rec" type=text name="pais_rec" value="<?php echo $this->form_encode_input($pais_rec) ?>"
 size=11 style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['pais_rec']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['pais_rec']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['pais_rec'] = $this->pais_rec;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_pais_rec']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_pais_rec'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_pais_rec']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_pais_rec'] = array(); 
    }

   $old_value_identificacion = $this->identificacion;
   $old_value_nacionalidad = $this->nacionalidad;
   $old_value_fecha_nacimiento = $this->fecha_nacimiento;
   $old_value_pais_nac = $this->pais_nac;
   $old_value_telefono_celular = $this->telefono_celular;
   $old_value_pais_rec = $this->pais_rec;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("pais_rec");

   $unformatted_value_identificacion = $this->identificacion;
   $unformatted_value_nacionalidad = $this->nacionalidad;
   $unformatted_value_fecha_nacimiento = $this->fecha_nacimiento;
   $unformatted_value_pais_nac = $this->pais_nac;
   $unformatted_value_telefono_celular = $this->telefono_celular;
   $unformatted_value_pais_rec = $this->pais_rec;

   $nm_comando = "SELECT id, name FROM country WHERE id = " . substr($this->Db->qstr($this->pais_rec), 1, -1) . " ORDER BY name";

   $this->identificacion = $old_value_identificacion;
   $this->nacionalidad = $old_value_nacionalidad;
   $this->fecha_nacimiento = $old_value_fecha_nacimiento;
   $this->pais_nac = $old_value_pais_nac;
   $this->telefono_celular = $old_value_telefono_celular;
   $this->pais_rec = $old_value_pais_rec;

   if ('' != $this->pais_rec)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_pais_rec'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_pais_rec])) ? $aLookup[0][$unformatted_value_pais_rec] : '';
?>
<input type="text" id="id_ac_pais_rec" name="pais_rec_autocomp" class="scFormObjectOdd sc-ui-autocomp-pais_rec css_pais_rec_obj" size="30" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['pais_rec']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['pais_rec']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_pais_rec_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_pais_rec_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['dpt_rec']))
    {
        $this->nm_new_label['dpt_rec'] = "Dpt Rec";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $dpt_rec = $this->dpt_rec;
   $sStyleHidden_dpt_rec = '';
   if (isset($this->nmgp_cmp_hidden['dpt_rec']) && $this->nmgp_cmp_hidden['dpt_rec'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['dpt_rec']);
       $sStyleHidden_dpt_rec = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_dpt_rec = 'display: none;';
   $sStyleReadInp_dpt_rec = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['dpt_rec']) && $this->nmgp_cmp_readonly['dpt_rec'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['dpt_rec']);
       $sStyleReadLab_dpt_rec = '';
       $sStyleReadInp_dpt_rec = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['dpt_rec']) && $this->nmgp_cmp_hidden['dpt_rec'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="dpt_rec" value="<?php echo $this->form_encode_input($dpt_rec) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_dpt_rec_line" id="hidden_field_data_dpt_rec" style="<?php echo $sStyleHidden_dpt_rec; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_dpt_rec_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_dpt_rec_label"><span id="id_label_dpt_rec"><?php echo $this->nm_new_label['dpt_rec']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["dpt_rec"]) &&  $this->nmgp_cmp_readonly["dpt_rec"] == "on") { 

 ?>
<input type="hidden" name="dpt_rec" value="<?php echo $this->form_encode_input($dpt_rec) . "\">" . $dpt_rec . ""; ?>
<?php } else { ?>

<?php
$aRecData['dpt_rec'] = $this->dpt_rec;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_dpt_rec']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_dpt_rec'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_dpt_rec']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_dpt_rec'] = array(); 
    }

   $old_value_identificacion = $this->identificacion;
   $old_value_nacionalidad = $this->nacionalidad;
   $old_value_fecha_nacimiento = $this->fecha_nacimiento;
   $old_value_pais_nac = $this->pais_nac;
   $old_value_telefono_celular = $this->telefono_celular;
   $old_value_pais_rec = $this->pais_rec;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_identificacion = $this->identificacion;
   $unformatted_value_nacionalidad = $this->nacionalidad;
   $unformatted_value_fecha_nacimiento = $this->fecha_nacimiento;
   $unformatted_value_pais_nac = $this->pais_nac;
   $unformatted_value_telefono_celular = $this->telefono_celular;
   $unformatted_value_pais_rec = $this->pais_rec;

   $nm_comando = "SELECT iddepartamento, nombre FROM departamento WHERE iddepartamento = " . substr($this->Db->qstr($this->dpt_rec), 1, -1) . " ORDER BY nombre";

   $this->identificacion = $old_value_identificacion;
   $this->nacionalidad = $old_value_nacionalidad;
   $this->fecha_nacimiento = $old_value_fecha_nacimiento;
   $this->pais_nac = $old_value_pais_nac;
   $this->telefono_celular = $old_value_telefono_celular;
   $this->pais_rec = $old_value_pais_rec;

   if ('' != $this->dpt_rec)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_dpt_rec'][] = $rs->fields[0];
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
$dpt_rec_look = (isset($aLookup[0][$this->dpt_rec])) ? $aLookup[0][$this->dpt_rec] : $this->dpt_rec;
?>
<span id="id_read_on_dpt_rec" class="sc-ui-readonly-dpt_rec css_dpt_rec_line" style="<?php echo $sStyleReadLab_dpt_rec; ?>"><?php echo str_replace("<", "&lt;", $dpt_rec_look); ?></span><span id="id_read_off_dpt_rec" style="white-space: nowrap;<?php echo $sStyleReadInp_dpt_rec; ?>">
 <input class="sc-js-input scFormObjectOdd css_dpt_rec_obj" style="display: none;" id="id_sc_field_dpt_rec" type=text name="dpt_rec" value="<?php echo $this->form_encode_input($dpt_rec) ?>"
 size=11 maxlength=11 style="display: none" alt="{datatype: 'text', maxLength: 11, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['dpt_rec'] = $this->dpt_rec;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_dpt_rec']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_dpt_rec'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_dpt_rec']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_dpt_rec'] = array(); 
    }

   $old_value_identificacion = $this->identificacion;
   $old_value_nacionalidad = $this->nacionalidad;
   $old_value_fecha_nacimiento = $this->fecha_nacimiento;
   $old_value_pais_nac = $this->pais_nac;
   $old_value_telefono_celular = $this->telefono_celular;
   $old_value_pais_rec = $this->pais_rec;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_identificacion = $this->identificacion;
   $unformatted_value_nacionalidad = $this->nacionalidad;
   $unformatted_value_fecha_nacimiento = $this->fecha_nacimiento;
   $unformatted_value_pais_nac = $this->pais_nac;
   $unformatted_value_telefono_celular = $this->telefono_celular;
   $unformatted_value_pais_rec = $this->pais_rec;

   $nm_comando = "SELECT iddepartamento, nombre FROM departamento WHERE iddepartamento = " . substr($this->Db->qstr($this->dpt_rec), 1, -1) . " ORDER BY nombre";

   $this->identificacion = $old_value_identificacion;
   $this->nacionalidad = $old_value_nacionalidad;
   $this->fecha_nacimiento = $old_value_fecha_nacimiento;
   $this->pais_nac = $old_value_pais_nac;
   $this->telefono_celular = $old_value_telefono_celular;
   $this->pais_rec = $old_value_pais_rec;

   if ('' != $this->dpt_rec)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_dpt_rec'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$this->dpt_rec])) ? $aLookup[0][$this->dpt_rec] : '';
?>
<input type="text" id="id_ac_dpt_rec" name="dpt_rec_autocomp" class="scFormObjectOdd sc-ui-autocomp-dpt_rec css_dpt_rec_obj" size="30" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'text', maxLength: 11, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_dpt_rec_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_dpt_rec_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['municipio_rec']))
    {
        $this->nm_new_label['municipio_rec'] = "Municipio Recidencia";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $municipio_rec = $this->municipio_rec;
   $sStyleHidden_municipio_rec = '';
   if (isset($this->nmgp_cmp_hidden['municipio_rec']) && $this->nmgp_cmp_hidden['municipio_rec'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['municipio_rec']);
       $sStyleHidden_municipio_rec = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_municipio_rec = 'display: none;';
   $sStyleReadInp_municipio_rec = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['municipio_rec']) && $this->nmgp_cmp_readonly['municipio_rec'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['municipio_rec']);
       $sStyleReadLab_municipio_rec = '';
       $sStyleReadInp_municipio_rec = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['municipio_rec']) && $this->nmgp_cmp_hidden['municipio_rec'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="municipio_rec" value="<?php echo $this->form_encode_input($municipio_rec) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_municipio_rec_line" id="hidden_field_data_municipio_rec" style="<?php echo $sStyleHidden_municipio_rec; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_municipio_rec_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_municipio_rec_label"><span id="id_label_municipio_rec"><?php echo $this->nm_new_label['municipio_rec']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["municipio_rec"]) &&  $this->nmgp_cmp_readonly["municipio_rec"] == "on") { 

 ?>
<input type="hidden" name="municipio_rec" value="<?php echo $this->form_encode_input($municipio_rec) . "\">" . $municipio_rec . ""; ?>
<?php } else { ?>

<?php
$aRecData['municipio_rec'] = $this->municipio_rec;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_municipio_rec']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_municipio_rec'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_municipio_rec']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_municipio_rec'] = array(); 
    }

   $old_value_identificacion = $this->identificacion;
   $old_value_nacionalidad = $this->nacionalidad;
   $old_value_fecha_nacimiento = $this->fecha_nacimiento;
   $old_value_pais_nac = $this->pais_nac;
   $old_value_telefono_celular = $this->telefono_celular;
   $old_value_pais_rec = $this->pais_rec;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_identificacion = $this->identificacion;
   $unformatted_value_nacionalidad = $this->nacionalidad;
   $unformatted_value_fecha_nacimiento = $this->fecha_nacimiento;
   $unformatted_value_pais_nac = $this->pais_nac;
   $unformatted_value_telefono_celular = $this->telefono_celular;
   $unformatted_value_pais_rec = $this->pais_rec;

   $nm_comando = "SELECT idmunicipios, iddepartamento FROM municipio WHERE idmunicipios = " . substr($this->Db->qstr($this->municipio_rec), 1, -1) . " ORDER BY iddepartamento";

   $this->identificacion = $old_value_identificacion;
   $this->nacionalidad = $old_value_nacionalidad;
   $this->fecha_nacimiento = $old_value_fecha_nacimiento;
   $this->pais_nac = $old_value_pais_nac;
   $this->telefono_celular = $old_value_telefono_celular;
   $this->pais_rec = $old_value_pais_rec;

   if ('' != $this->municipio_rec)
   {
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[1] = str_replace(',', '.', $rs->fields[1]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $rs->fields[1] = (strpos(strtolower($rs->fields[1]), "e")) ? (float)$rs->fields[1] : $rs->fields[1];
              $rs->fields[1] = (string)$rs->fields[1];
              $aLookup[] = array($rs->fields[0] => $rs->fields[1]);
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_municipio_rec'][] = $rs->fields[0];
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
$municipio_rec_look = (isset($aLookup[0][$this->municipio_rec])) ? $aLookup[0][$this->municipio_rec] : $this->municipio_rec;
?>
<span id="id_read_on_municipio_rec" class="sc-ui-readonly-municipio_rec css_municipio_rec_line" style="<?php echo $sStyleReadLab_municipio_rec; ?>"><?php echo str_replace("<", "&lt;", $municipio_rec_look); ?></span><span id="id_read_off_municipio_rec" style="white-space: nowrap;<?php echo $sStyleReadInp_municipio_rec; ?>">
 <input class="sc-js-input scFormObjectOdd css_municipio_rec_obj" style="display: none;" id="id_sc_field_municipio_rec" type=text name="municipio_rec" value="<?php echo $this->form_encode_input($municipio_rec) ?>"
 size=11 maxlength=11 style="display: none" alt="{datatype: 'text', maxLength: 11, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['municipio_rec'] = $this->municipio_rec;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_municipio_rec']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_municipio_rec'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_municipio_rec']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_municipio_rec'] = array(); 
    }

   $old_value_identificacion = $this->identificacion;
   $old_value_nacionalidad = $this->nacionalidad;
   $old_value_fecha_nacimiento = $this->fecha_nacimiento;
   $old_value_pais_nac = $this->pais_nac;
   $old_value_telefono_celular = $this->telefono_celular;
   $old_value_pais_rec = $this->pais_rec;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_identificacion = $this->identificacion;
   $unformatted_value_nacionalidad = $this->nacionalidad;
   $unformatted_value_fecha_nacimiento = $this->fecha_nacimiento;
   $unformatted_value_pais_nac = $this->pais_nac;
   $unformatted_value_telefono_celular = $this->telefono_celular;
   $unformatted_value_pais_rec = $this->pais_rec;

   $nm_comando = "SELECT idmunicipios, iddepartamento FROM municipio WHERE idmunicipios = " . substr($this->Db->qstr($this->municipio_rec), 1, -1) . " ORDER BY iddepartamento";

   $this->identificacion = $old_value_identificacion;
   $this->nacionalidad = $old_value_nacionalidad;
   $this->fecha_nacimiento = $old_value_fecha_nacimiento;
   $this->pais_nac = $old_value_pais_nac;
   $this->telefono_celular = $old_value_telefono_celular;
   $this->pais_rec = $old_value_pais_rec;

   if ('' != $this->municipio_rec)
   {
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[1] = str_replace(',', '.', $rs->fields[1]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $rs->fields[1] = (strpos(strtolower($rs->fields[1]), "e")) ? (float)$rs->fields[1] : $rs->fields[1];
              $rs->fields[1] = (string)$rs->fields[1];
              $aLookup[] = array($rs->fields[0] => $rs->fields[1]);
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['Lookup_municipio_rec'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$this->municipio_rec])) ? $aLookup[0][$this->municipio_rec] : '';
?>
<input type="text" id="id_ac_municipio_rec" name="municipio_rec_autocomp" class="scFormObjectOdd sc-ui-autocomp-municipio_rec css_municipio_rec_obj" size="30" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'text', maxLength: 11, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_municipio_rec_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_municipio_rec_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['email']))
    {
        $this->nm_new_label['email'] = "Email";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $email = $this->email;
   $sStyleHidden_email = '';
   if (isset($this->nmgp_cmp_hidden['email']) && $this->nmgp_cmp_hidden['email'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['email']);
       $sStyleHidden_email = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_email = 'display: none;';
   $sStyleReadInp_email = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['email']) && $this->nmgp_cmp_readonly['email'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['email']);
       $sStyleReadLab_email = '';
       $sStyleReadInp_email = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['email']) && $this->nmgp_cmp_hidden['email'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="email" value="<?php echo $this->form_encode_input($email) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_email_line" id="hidden_field_data_email" style="<?php echo $sStyleHidden_email; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_email_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_email_label"><span id="id_label_email"><?php echo $this->nm_new_label['email']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["email"]) &&  $this->nmgp_cmp_readonly["email"] == "on") { 

 ?>
<input type="hidden" name="email" value="<?php echo $this->form_encode_input($email) . "\">" . $email . ""; ?>
<?php } else { ?>
<span id="id_read_on_email" class="sc-ui-readonly-email css_email_line" style="<?php echo $sStyleReadLab_email; ?>"><?php echo $this->form_encode_input($this->email); ?></span><span id="id_read_off_email" style="white-space: nowrap;<?php echo $sStyleReadInp_email; ?>">
 <input class="sc-js-input scFormObjectOdd css_email_obj" style="" id="id_sc_field_email" type=text name="email" value="<?php echo $this->form_encode_input($email) ?>"
 size=30 maxlength=30 alt="{datatype: 'text', maxLength: 30, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_email_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_email_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_email_dumb = ('' == $sStyleHidden_email) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_email_dumb" style="<?php echo $sStyleHidden_email_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf3\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Documentos<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['hoja_de_vida']))
    {
        $this->nm_new_label['hoja_de_vida'] = "Hoja De Vida";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $hoja_de_vida = $this->hoja_de_vida;
   $sStyleHidden_hoja_de_vida = '';
   if (isset($this->nmgp_cmp_hidden['hoja_de_vida']) && $this->nmgp_cmp_hidden['hoja_de_vida'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['hoja_de_vida']);
       $sStyleHidden_hoja_de_vida = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_hoja_de_vida = 'display: none;';
   $sStyleReadInp_hoja_de_vida = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['hoja_de_vida']) && $this->nmgp_cmp_readonly['hoja_de_vida'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['hoja_de_vida']);
       $sStyleReadLab_hoja_de_vida = '';
       $sStyleReadInp_hoja_de_vida = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['hoja_de_vida']) && $this->nmgp_cmp_hidden['hoja_de_vida'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="hoja_de_vida" value="<?php echo $this->form_encode_input($hoja_de_vida) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_hoja_de_vida_line" id="hidden_field_data_hoja_de_vida" style="<?php echo $sStyleHidden_hoja_de_vida; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_hoja_de_vida_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_hoja_de_vida_label"><span id="id_label_hoja_de_vida"><?php echo $this->nm_new_label['hoja_de_vida']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["hoja_de_vida"]) &&  $this->nmgp_cmp_readonly["hoja_de_vida"] == "on") { 

 ?>
<input type="hidden" name="hoja_de_vida" value="<?php echo $this->form_encode_input($hoja_de_vida) . "\"><img id=\"hoja_de_vida_img_uploading\" style=\"display: none\" border=\"0\" src=\"" . $this->Ini->path_icones . "/scriptcase__NM__ajax_load.gif\" align=\"absmiddle\" /><span id=\"id_ajax_doc_hoja_de_vida\"><a href=\"javascript:nm_mostra_doc('0', '" . str_replace(array("'", '%'), array("\'", '**Perc**'), substr($sTmpFile_hoja_de_vida, 3)) . "', 'form_aspirantes_convocatoria')\">" . $hoja_de_vida . "</a></span>"; ?>
<?php } else { ?>
<span id="id_read_on_hoja_de_vida" class="scFormLinkOdd sc-ui-readonly-hoja_de_vida css_hoja_de_vida_line" style="<?php echo $sStyleReadLab_hoja_de_vida; ?>"><?php echo $this->form_encode_input($this->hoja_de_vida); ?></span><span id="id_read_off_hoja_de_vida" style="white-space: nowrap;<?php echo $sStyleReadInp_hoja_de_vida; ?>"><span style="display:inline-block"><span id="sc-id-upload-select-hoja_de_vida" class="fileinput-button fileinput-button-padding scButton_default">
 <span><?php echo $this->Ini->Nm_lang['lang_select_file'] ?></span>

 <input class="sc-js-input scFormObjectOdd css_hoja_de_vida_obj" style="" title="<?php echo $this->Ini->Nm_lang['lang_select_file'] ?>" type="file" name="hoja_de_vida[]" id="id_sc_field_hoja_de_vida" ></span></span>
<span id="chk_ajax_img_hoja_de_vida"<?php if ($this->nmgp_opcao == "novo" || empty($hoja_de_vida)) { echo " style=\"display: none\""; } ?>> <input type=checkbox name="hoja_de_vida_limpa" value="<?php echo $hoja_de_vida_limpa . '" '; if ($hoja_de_vida_limpa == "S"){echo "checked ";} ?> onclick="this.value = ''; if (this.checked){ this.value = 'S'};"><?php echo $this->Ini->Nm_lang['lang_btns_dele_hint']; ?> &nbsp;</span><img id="hoja_de_vida_img_uploading" style="display: none" border="0" src="<?php echo $this->Ini->path_icones; ?>/scriptcase__NM__ajax_load.gif" align="absmiddle" /><span id="id_ajax_doc_hoja_de_vida"><a href="javascript:nm_mostra_doc('0', '<?php echo str_replace(array("'", '%'), array("\'", '**Perc**'), substr($sTmpFile_hoja_de_vida, 3)); ?>', 'form_aspirantes_convocatoria')"><?php echo $hoja_de_vida ?></a></span><div id="id_sc_dragdrop_hoja_de_vida" class="scFormDataDragNDrop"><?php echo $this->Ini->Nm_lang['lang_errm_mu_dragfile'] ?></div>
<div id="id_img_loader_hoja_de_vida" class="progress progress-success progress-striped active scProgressBarStart" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" style="display: none"><div class="bar scProgressBarLoading">&nbsp;</div></div><img id="id_ajax_loader_hoja_de_vida" src="<?php echo $this->Ini->path_icones ?>/scriptcase__NM__ajax_load.gif" style="display: none" /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_hoja_de_vida_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_hoja_de_vida_text"></span></td></tr></table></td></tr></table> </TD>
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
<tr><td>
<?php
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['run_iframe'] != "R")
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['run_iframe'] != "R")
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
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['run_iframe'] != "F") { if ('parcial' == $this->form_paginacao) {?><script>summary_atualiza(<?php echo ($_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['reg_start'] + 1). ", " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['reg_qtd'] . ", " . ($_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['total'] + 1)?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['run_iframe'] != "F") { if ('total' == $this->form_paginacao) {?><script>summary_atualiza(1, <?php echo $this->sc_max_reg . ", " . $this->sc_max_reg?>);</script><?php }} ?>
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
<?php
      $Tzone = ini_get('date.timezone');
      if (empty($Tzone))
      {
?>
<script> 
  _scAjaxShowMessage('', "<?php echo $this->Ini->Nm_lang['lang_errm_tz']; ?>", false, 0, false, "Ok", 0, 0, 0, 0, "", "", "", true, false);
</script> 
<?php
      }
?>
<script> 
<?php
  $nm_sc_blocos_da_pag = array(0,1,2,3);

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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("form_aspirantes_convocatoria_mob");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("form_aspirantes_convocatoria_mob");
 parent.scAjaxDetailHeight("form_aspirantes_convocatoria_mob", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("form_aspirantes_convocatoria_mob", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("form_aspirantes_convocatoria_mob", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_aspirantes_convocatoria_mob']['sc_modal'])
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
<iframe id="sc-id-download-iframe" name="sc_name_download_iframe" style="display: none"></iframe>
</body> 
</html> 
