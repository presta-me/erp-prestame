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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("Activo Fijo"); } else { echo strip_tags("Activo Fijo"); } ?></TITLE>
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['embutida_pdf']))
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
<?php
   include_once("../_lib/css/" . $this->Ini->str_schema_all . "_tab.php");
 }
?>
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>form_activo_fijo/form_activo_fijo_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("form_activo_fijo_mob_sajax_js.php");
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

include_once('form_activo_fijo_mob_jquery.php');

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

  $("#hidden_bloco_2,#hidden_bloco_3").each(function() {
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
    if ("hidden_bloco_4" == block_id) {
      scAjaxDetailHeight("form_activo_fijo_niif", "400");
    }
    if ("hidden_bloco_5" == block_id) {
      scAjaxDetailHeight("form_activo_fijo_tributario", "400");
    }
    if ("hidden_bloco_6" == block_id) {
      scAjaxDetailHeight("form_activo_fijo_responsable", "400");
    }
    if ("hidden_bloco_7" == block_id) {
      scAjaxDetailHeight("form_activo_fijo_hijo", "400");
    }
    if ("hidden_bloco_8" == block_id) {
      scAjaxDetailHeight("form_activo_histo_depre", "400");
      scAjaxDetailHeight("form_activo_histo_depre_tri", "400");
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


  $(".sc-ui-autocomp-producto", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "producto" != sId ? sId.substr(8) : "";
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
     url: "form_activo_fijo_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_parms: "NM_ajax_opcao?#?autocomp_producto",
      script_case_init: document.F2.script_case_init.value
     },
     success: function (data) {
      response(data);
     }
    });
   },
   focus: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'producto' != sId ? sId.substr(8) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'producto' != sId ? sId.substr(8) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   }
  });

  $(".sc-ui-autocomp-proveedor", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "proveedor" != sId ? sId.substr(9) : "";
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
     url: "form_activo_fijo_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_parms: "NM_ajax_opcao?#?autocomp_proveedor",
      script_case_init: document.F2.script_case_init.value
     },
     success: function (data) {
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
   }
  });
}
</script>
</HEAD>
<?php
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['recarga'];
}
?>
<body class="scFormPage" style="<?php echo $str_iframe_body; ?>">
<?php

if (isset($_SESSION['scriptcase']['form_activo_fijo']['error_buffer']) && '' != $_SESSION['scriptcase']['form_activo_fijo']['error_buffer'])
{
    echo $_SESSION['scriptcase']['form_activo_fijo']['error_buffer'];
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
 include_once("form_activo_fijo_mob_js0.php");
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
<form  name="F1" method="post" 
               action="form_activo_fijo_mob.php" 
               target="_self">
<input type="hidden" name="nmgp_url_saida" value="">
<?php
if ('novo' == $this->nmgp_opcao || 'incluir' == $this->nmgp_opcao)
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['insert_validation'] = md5(time() . rand(1, 99999));
?>
<input type="hidden" name="nmgp_ins_valid" value="<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['insert_validation']; ?>">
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
<input type="hidden" name="_sc_force_mobile" id="sc-id-mobile-control" value="" />
<?php
$_SESSION['scriptcase']['error_span_title']['form_activo_fijo_mob'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['form_activo_fijo_mob'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
<table id="main_table_form"  align="center" cellpadding=0 cellspacing=0  width="100%">
 <tr>
  <td>
  <div class="scFormBorder">
   <table width='100%' cellspacing=0 cellpadding=0>
<?php
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dashboard_info']['maximized']))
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
        	<td id="lin1_col1" class="scFormHeaderFont"><span><?php if ($this->nmgp_opcao == "novo") { echo "Activo Fijo"; } else { echo "Activo Fijo"; } ?></span></td>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['run_iframe'] != "R")
{
    $NM_btn = false;
      if ($this->nmgp_botoes['qsearch'] == "on" && $opcao_botoes != "novo")
      {
          $OPC_cmp = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['fast_search'][0] : "";
          $OPC_arg = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['fast_search'][1] : "";
          $OPC_dat = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['fast_search'][2] : "";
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
    if (($opcao_botoes == "novo") && (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && ($nm_apl_dependente != 1 || $this->nm_Start_new) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['run_iframe'] != "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = (($this->nm_flag_saida_novo == "S" || ($this->nm_Start_new && !$this->aba_iframe)) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "document.F5.action='" . $nm_url_saida. "'; document.F5.submit();", "document.F5.action='" . $nm_url_saida. "'; document.F5.submit();", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-26", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['run_iframe'] == "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = ($this->nm_flag_saida_novo == "S" && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "document.F5.action='" . $nm_url_saida. "'; document.F5.submit();", "document.F5.action='" . $nm_url_saida. "'; document.F5.submit();", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-27", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-28", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-29", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['empty_filter'] = true;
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
   if (!isset($this->nmgp_cmp_hidden['estado']))
   {
       $this->nmgp_cmp_hidden['estado'] = 'off';
   }
?>
<TABLE align="center" id="hidden_bloco_0" class="scFormTable" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['tipo_de_activo']))
   {
       $this->nm_new_label['tipo_de_activo'] = "Tipo De Activo";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tipo_de_activo = $this->tipo_de_activo;
   $sStyleHidden_tipo_de_activo = '';
   if (isset($this->nmgp_cmp_hidden['tipo_de_activo']) && $this->nmgp_cmp_hidden['tipo_de_activo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tipo_de_activo']);
       $sStyleHidden_tipo_de_activo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tipo_de_activo = 'display: none;';
   $sStyleReadInp_tipo_de_activo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tipo_de_activo']) && $this->nmgp_cmp_readonly['tipo_de_activo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tipo_de_activo']);
       $sStyleReadLab_tipo_de_activo = '';
       $sStyleReadInp_tipo_de_activo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tipo_de_activo']) && $this->nmgp_cmp_hidden['tipo_de_activo'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="tipo_de_activo" value="<?php echo $this->form_encode_input($this->tipo_de_activo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tipo_de_activo_line" id="hidden_field_data_tipo_de_activo" style="<?php echo $sStyleHidden_tipo_de_activo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tipo_de_activo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tipo_de_activo_label"><span id="id_label_tipo_de_activo"><?php echo $this->nm_new_label['tipo_de_activo']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['php_cmp_required']['tipo_de_activo']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['php_cmp_required']['tipo_de_activo'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_de_activo"]) &&  $this->nmgp_cmp_readonly["tipo_de_activo"] == "on") { 

$tipo_de_activo_look = "";
 if ($this->tipo_de_activo == "1") { $tipo_de_activo_look .= "Bienes Inmuebles" ;} 
 if ($this->tipo_de_activo == "2") { $tipo_de_activo_look .= "Equipos de computo" ;} 
 if ($this->tipo_de_activo == "3") { $tipo_de_activo_look .= "Flota Y Equipo Transporte" ;} 
 if ($this->tipo_de_activo == "4") { $tipo_de_activo_look .= "Maquinaria y Equipos" ;} 
 if ($this->tipo_de_activo == "5") { $tipo_de_activo_look .= "Electrodomesticos" ;} 
 if ($this->tipo_de_activo == "6") { $tipo_de_activo_look .= "Muebles Y Enseres" ;} 
 if (empty($tipo_de_activo_look)) { $tipo_de_activo_look = $this->tipo_de_activo; }
?>
<input type="hidden" name="tipo_de_activo" value="<?php echo $this->form_encode_input($tipo_de_activo) . "\">" . $tipo_de_activo_look . ""; ?>
<?php } else { ?>
<?php

$tipo_de_activo_look = "";
 if ($this->tipo_de_activo == "1") { $tipo_de_activo_look .= "Bienes Inmuebles" ;} 
 if ($this->tipo_de_activo == "2") { $tipo_de_activo_look .= "Equipos de computo" ;} 
 if ($this->tipo_de_activo == "3") { $tipo_de_activo_look .= "Flota Y Equipo Transporte" ;} 
 if ($this->tipo_de_activo == "4") { $tipo_de_activo_look .= "Maquinaria y Equipos" ;} 
 if ($this->tipo_de_activo == "5") { $tipo_de_activo_look .= "Electrodomesticos" ;} 
 if ($this->tipo_de_activo == "6") { $tipo_de_activo_look .= "Muebles Y Enseres" ;} 
 if (empty($tipo_de_activo_look)) { $tipo_de_activo_look = $this->tipo_de_activo; }
?>
<span id="id_read_on_tipo_de_activo" class="css_tipo_de_activo_line"  style="<?php echo $sStyleReadLab_tipo_de_activo; ?>"><?php echo $this->form_encode_input($tipo_de_activo_look); ?></span><span id="id_read_off_tipo_de_activo" style="<?php echo $sStyleReadInp_tipo_de_activo; ?>">
 <span id="idAjaxSelect_tipo_de_activo"><select class="sc-js-input scFormObjectOdd css_tipo_de_activo_obj" style="" id="id_sc_field_tipo_de_activo" name="tipo_de_activo" size="1" alt="{type: 'select', enterTab: false}">
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_tipo_de_activo'][] = '0'; ?>
 <option value="0"></option>
 <option  value="1" <?php  if ($this->tipo_de_activo == "1") { echo " selected" ;} ?>>Bienes Inmuebles</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_tipo_de_activo'][] = '1'; ?>
 <option  value="2" <?php  if ($this->tipo_de_activo == "2") { echo " selected" ;} ?>>Equipos de computo</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_tipo_de_activo'][] = '2'; ?>
 <option  value="3" <?php  if ($this->tipo_de_activo == "3") { echo " selected" ;} ?>>Flota Y Equipo Transporte</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_tipo_de_activo'][] = '3'; ?>
 <option  value="4" <?php  if ($this->tipo_de_activo == "4") { echo " selected" ;} ?>>Maquinaria y Equipos</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_tipo_de_activo'][] = '4'; ?>
 <option  value="5" <?php  if ($this->tipo_de_activo == "5") { echo " selected" ;} ?>>Electrodomesticos</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_tipo_de_activo'][] = '5'; ?>
 <option  value="6" <?php  if ($this->tipo_de_activo == "6") { echo " selected" ;} ?>>Muebles Y Enseres</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_tipo_de_activo'][] = '6'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipo_de_activo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_de_activo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['producto']))
    {
        $this->nm_new_label['producto'] = "Producto";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $producto = $this->producto;
   $sStyleHidden_producto = '';
   if (isset($this->nmgp_cmp_hidden['producto']) && $this->nmgp_cmp_hidden['producto'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['producto']);
       $sStyleHidden_producto = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_producto = 'display: none;';
   $sStyleReadInp_producto = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['producto']) && $this->nmgp_cmp_readonly['producto'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['producto']);
       $sStyleReadLab_producto = '';
       $sStyleReadInp_producto = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['producto']) && $this->nmgp_cmp_hidden['producto'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="producto" value="<?php echo $this->form_encode_input($producto) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_producto_line" id="hidden_field_data_producto" style="<?php echo $sStyleHidden_producto; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_producto_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_producto_label"><span id="id_label_producto"><?php echo $this->nm_new_label['producto']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['php_cmp_required']['producto']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['php_cmp_required']['producto'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["producto"]) &&  $this->nmgp_cmp_readonly["producto"] == "on") { 

 ?>
<input type="hidden" name="producto" value="<?php echo $this->form_encode_input($producto) . "\">" . $producto . ""; ?>
<?php } else { ?>

<?php
$aRecData['producto'] = $this->producto;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_producto']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_producto'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_producto']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_producto'] = array(); 
    }

   $old_value_producto = $this->producto;
   $old_value_valor_compra = $this->valor_compra;
   $old_value_f_compra = $this->f_compra;
   $old_value_proveedor = $this->proveedor;
   $old_value_tiempo_garantia = $this->tiempo_garantia;
   $old_value_numero_p = $this->numero_p;
   $old_value_empresa_p = $this->empresa_p;
   $old_value_tiempo_poliza = $this->tiempo_poliza;
   $old_value_valor_poliza = $this->valor_poliza;
   $old_value_depre_acu = $this->depre_acu;
   $old_value_valori_acu = $this->valori_acu;
   $old_value_deteri_acu = $this->deteri_acu;
   $old_value_valor_neto = $this->valor_neto;
   $old_value_depre_acu_tri = $this->depre_acu_tri;
   $old_value_valori_acu_tri = $this->valori_acu_tri;
   $old_value_deteri_acu_tri = $this->deteri_acu_tri;
   $old_value_valor_neto_tri = $this->valor_neto_tri;
   $old_value_estado = $this->estado;
   $old_value_id = $this->id;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("producto");

   $unformatted_value_producto = $this->producto;
   $unformatted_value_valor_compra = $this->valor_compra;
   $unformatted_value_f_compra = $this->f_compra;
   $unformatted_value_proveedor = $this->proveedor;
   $unformatted_value_tiempo_garantia = $this->tiempo_garantia;
   $unformatted_value_numero_p = $this->numero_p;
   $unformatted_value_empresa_p = $this->empresa_p;
   $unformatted_value_tiempo_poliza = $this->tiempo_poliza;
   $unformatted_value_valor_poliza = $this->valor_poliza;
   $unformatted_value_depre_acu = $this->depre_acu;
   $unformatted_value_valori_acu = $this->valori_acu;
   $unformatted_value_deteri_acu = $this->deteri_acu;
   $unformatted_value_valor_neto = $this->valor_neto;
   $unformatted_value_depre_acu_tri = $this->depre_acu_tri;
   $unformatted_value_valori_acu_tri = $this->valori_acu_tri;
   $unformatted_value_deteri_acu_tri = $this->deteri_acu_tri;
   $unformatted_value_valor_neto_tri = $this->valor_neto_tri;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_id = $this->id;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter + \" - \" + nombre FROM articulo WHERE (centrocost = " . $_SESSION['usr_empresa'] . ") AND idarticulo = " . substr($this->Db->qstr($this->producto), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT idarticulo, concat(referencia_anter, \" - \",nombre) FROM articulo WHERE (centrocost = " . $_SESSION['usr_empresa'] . ") AND idarticulo = " . substr($this->Db->qstr($this->producto), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter&\" - \"&nombre FROM articulo WHERE (centrocost = " . $_SESSION['usr_empresa'] . ") AND idarticulo = " . substr($this->Db->qstr($this->producto), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||\" - \"||nombre FROM articulo WHERE (centrocost = " . $_SESSION['usr_empresa'] . ") AND idarticulo = " . substr($this->Db->qstr($this->producto), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT idarticulo, convert(char,referencia_anter) + \" - \" + nombre FROM articulo WHERE (centrocost = " . $_SESSION['usr_empresa'] . ") AND idarticulo = " . substr($this->Db->qstr($this->producto), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT idarticulo, char(referencia_anter)||\" - \"||nombre FROM articulo WHERE (centrocost = " . $_SESSION['usr_empresa'] . ") AND idarticulo = " . substr($this->Db->qstr($this->producto), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   else
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||\" - \"||nombre FROM articulo WHERE (centrocost = " . $_SESSION['usr_empresa'] . ") AND idarticulo = " . substr($this->Db->qstr($this->producto), 1, -1) . " ORDER BY referencia_anter, nombre";
   }

   $this->producto = $old_value_producto;
   $this->valor_compra = $old_value_valor_compra;
   $this->f_compra = $old_value_f_compra;
   $this->proveedor = $old_value_proveedor;
   $this->tiempo_garantia = $old_value_tiempo_garantia;
   $this->numero_p = $old_value_numero_p;
   $this->empresa_p = $old_value_empresa_p;
   $this->tiempo_poliza = $old_value_tiempo_poliza;
   $this->valor_poliza = $old_value_valor_poliza;
   $this->depre_acu = $old_value_depre_acu;
   $this->valori_acu = $old_value_valori_acu;
   $this->deteri_acu = $old_value_deteri_acu;
   $this->valor_neto = $old_value_valor_neto;
   $this->depre_acu_tri = $old_value_depre_acu_tri;
   $this->valori_acu_tri = $old_value_valori_acu_tri;
   $this->deteri_acu_tri = $old_value_deteri_acu_tri;
   $this->valor_neto_tri = $old_value_valor_neto_tri;
   $this->estado = $old_value_estado;
   $this->id = $old_value_id;

   if ('' != $this->producto && '' != $this->producto && '' != $this->producto && '' != $this->producto && '' != $this->producto && '' != $this->producto && '' != $this->producto)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_producto'][] = $rs->fields[0];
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
$producto_look = (isset($aLookup[0][$unformatted_value_producto])) ? $aLookup[0][$unformatted_value_producto] : $this->producto;
?>
<span id="id_read_on_producto" class="sc-ui-readonly-producto css_producto_line" style="<?php echo $sStyleReadLab_producto; ?>"><?php echo str_replace("<", "&lt;", $producto_look); ?></span><span id="id_read_off_producto" style="white-space: nowrap;<?php echo $sStyleReadInp_producto; ?>">
 <input class="sc-js-input scFormObjectOdd css_producto_obj" style="display: none;" id="id_sc_field_producto" type=text name="producto" value="<?php echo $this->form_encode_input($producto) ?>"
 size=11 style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['producto']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['producto']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['producto'] = $this->producto;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_producto']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_producto'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_producto']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_producto'] = array(); 
    }

   $old_value_producto = $this->producto;
   $old_value_valor_compra = $this->valor_compra;
   $old_value_f_compra = $this->f_compra;
   $old_value_proveedor = $this->proveedor;
   $old_value_tiempo_garantia = $this->tiempo_garantia;
   $old_value_numero_p = $this->numero_p;
   $old_value_empresa_p = $this->empresa_p;
   $old_value_tiempo_poliza = $this->tiempo_poliza;
   $old_value_valor_poliza = $this->valor_poliza;
   $old_value_depre_acu = $this->depre_acu;
   $old_value_valori_acu = $this->valori_acu;
   $old_value_deteri_acu = $this->deteri_acu;
   $old_value_valor_neto = $this->valor_neto;
   $old_value_depre_acu_tri = $this->depre_acu_tri;
   $old_value_valori_acu_tri = $this->valori_acu_tri;
   $old_value_deteri_acu_tri = $this->deteri_acu_tri;
   $old_value_valor_neto_tri = $this->valor_neto_tri;
   $old_value_estado = $this->estado;
   $old_value_id = $this->id;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("producto");

   $unformatted_value_producto = $this->producto;
   $unformatted_value_valor_compra = $this->valor_compra;
   $unformatted_value_f_compra = $this->f_compra;
   $unformatted_value_proveedor = $this->proveedor;
   $unformatted_value_tiempo_garantia = $this->tiempo_garantia;
   $unformatted_value_numero_p = $this->numero_p;
   $unformatted_value_empresa_p = $this->empresa_p;
   $unformatted_value_tiempo_poliza = $this->tiempo_poliza;
   $unformatted_value_valor_poliza = $this->valor_poliza;
   $unformatted_value_depre_acu = $this->depre_acu;
   $unformatted_value_valori_acu = $this->valori_acu;
   $unformatted_value_deteri_acu = $this->deteri_acu;
   $unformatted_value_valor_neto = $this->valor_neto;
   $unformatted_value_depre_acu_tri = $this->depre_acu_tri;
   $unformatted_value_valori_acu_tri = $this->valori_acu_tri;
   $unformatted_value_deteri_acu_tri = $this->deteri_acu_tri;
   $unformatted_value_valor_neto_tri = $this->valor_neto_tri;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_id = $this->id;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter + \" - \" + nombre FROM articulo WHERE (centrocost = " . $_SESSION['usr_empresa'] . ") AND idarticulo = " . substr($this->Db->qstr($this->producto), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT idarticulo, concat(referencia_anter, \" - \",nombre) FROM articulo WHERE (centrocost = " . $_SESSION['usr_empresa'] . ") AND idarticulo = " . substr($this->Db->qstr($this->producto), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter&\" - \"&nombre FROM articulo WHERE (centrocost = " . $_SESSION['usr_empresa'] . ") AND idarticulo = " . substr($this->Db->qstr($this->producto), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||\" - \"||nombre FROM articulo WHERE (centrocost = " . $_SESSION['usr_empresa'] . ") AND idarticulo = " . substr($this->Db->qstr($this->producto), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT idarticulo, convert(char,referencia_anter) + \" - \" + nombre FROM articulo WHERE (centrocost = " . $_SESSION['usr_empresa'] . ") AND idarticulo = " . substr($this->Db->qstr($this->producto), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT idarticulo, char(referencia_anter)||\" - \"||nombre FROM articulo WHERE (centrocost = " . $_SESSION['usr_empresa'] . ") AND idarticulo = " . substr($this->Db->qstr($this->producto), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   else
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||\" - \"||nombre FROM articulo WHERE (centrocost = " . $_SESSION['usr_empresa'] . ") AND idarticulo = " . substr($this->Db->qstr($this->producto), 1, -1) . " ORDER BY referencia_anter, nombre";
   }

   $this->producto = $old_value_producto;
   $this->valor_compra = $old_value_valor_compra;
   $this->f_compra = $old_value_f_compra;
   $this->proveedor = $old_value_proveedor;
   $this->tiempo_garantia = $old_value_tiempo_garantia;
   $this->numero_p = $old_value_numero_p;
   $this->empresa_p = $old_value_empresa_p;
   $this->tiempo_poliza = $old_value_tiempo_poliza;
   $this->valor_poliza = $old_value_valor_poliza;
   $this->depre_acu = $old_value_depre_acu;
   $this->valori_acu = $old_value_valori_acu;
   $this->deteri_acu = $old_value_deteri_acu;
   $this->valor_neto = $old_value_valor_neto;
   $this->depre_acu_tri = $old_value_depre_acu_tri;
   $this->valori_acu_tri = $old_value_valori_acu_tri;
   $this->deteri_acu_tri = $old_value_deteri_acu_tri;
   $this->valor_neto_tri = $old_value_valor_neto_tri;
   $this->estado = $old_value_estado;
   $this->id = $old_value_id;

   if ('' != $this->producto && '' != $this->producto && '' != $this->producto && '' != $this->producto && '' != $this->producto && '' != $this->producto && '' != $this->producto)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_producto'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_producto])) ? $aLookup[0][$unformatted_value_producto] : '';
?>
<input type="text" id="id_ac_producto" name="producto_autocomp" class="scFormObjectOdd sc-ui-autocomp-producto css_producto_obj" size="30" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['producto']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['producto']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_producto_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_producto_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['id_producto']))
    {
        $this->nm_new_label['id_producto'] = "ID activo (Placa, Serial, Registro Mercantil, etc)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $id_producto = $this->id_producto;
   $sStyleHidden_id_producto = '';
   if (isset($this->nmgp_cmp_hidden['id_producto']) && $this->nmgp_cmp_hidden['id_producto'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['id_producto']);
       $sStyleHidden_id_producto = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_id_producto = 'display: none;';
   $sStyleReadInp_id_producto = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['id_producto']) && $this->nmgp_cmp_readonly['id_producto'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['id_producto']);
       $sStyleReadLab_id_producto = '';
       $sStyleReadInp_id_producto = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['id_producto']) && $this->nmgp_cmp_hidden['id_producto'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="id_producto" value="<?php echo $this->form_encode_input($id_producto) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_id_producto_line" id="hidden_field_data_id_producto" style="<?php echo $sStyleHidden_id_producto; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_id_producto_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_id_producto_label"><span id="id_label_id_producto"><?php echo $this->nm_new_label['id_producto']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["id_producto"]) &&  $this->nmgp_cmp_readonly["id_producto"] == "on") { 

 ?>
<input type="hidden" name="id_producto" value="<?php echo $this->form_encode_input($id_producto) . "\">" . $id_producto . ""; ?>
<?php } else { ?>
<span id="id_read_on_id_producto" class="sc-ui-readonly-id_producto css_id_producto_line" style="<?php echo $sStyleReadLab_id_producto; ?>"><?php echo $this->form_encode_input($this->id_producto); ?></span><span id="id_read_off_id_producto" style="white-space: nowrap;<?php echo $sStyleReadInp_id_producto; ?>">
 <input class="sc-js-input scFormObjectOdd css_id_producto_obj" style="" id="id_sc_field_id_producto" type=text name="id_producto" value="<?php echo $this->form_encode_input($id_producto) ?>"
 size=35 maxlength=11 alt="{datatype: 'text', maxLength: 11, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_id_producto_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_id_producto_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['id_pro_act']))
    {
        $this->nm_new_label['id_pro_act'] = "Codigo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $id_pro_act = $this->id_pro_act;
   $sStyleHidden_id_pro_act = '';
   if (isset($this->nmgp_cmp_hidden['id_pro_act']) && $this->nmgp_cmp_hidden['id_pro_act'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['id_pro_act']);
       $sStyleHidden_id_pro_act = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_id_pro_act = 'display: none;';
   $sStyleReadInp_id_pro_act = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['id_pro_act']) && $this->nmgp_cmp_readonly['id_pro_act'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['id_pro_act']);
       $sStyleReadLab_id_pro_act = '';
       $sStyleReadInp_id_pro_act = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['id_pro_act']) && $this->nmgp_cmp_hidden['id_pro_act'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="id_pro_act" value="<?php echo $this->form_encode_input($id_pro_act) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_id_pro_act_line" id="hidden_field_data_id_pro_act" style="<?php echo $sStyleHidden_id_pro_act; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_id_pro_act_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_id_pro_act_label"><span id="id_label_id_pro_act"><?php echo $this->nm_new_label['id_pro_act']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['php_cmp_required']['id_pro_act']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['php_cmp_required']['id_pro_act'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["id_pro_act"]) &&  $this->nmgp_cmp_readonly["id_pro_act"] == "on") { 

 ?>
<input type="hidden" name="id_pro_act" value="<?php echo $this->form_encode_input($id_pro_act) . "\">" . $id_pro_act . ""; ?>
<?php } else { ?>
<span id="id_read_on_id_pro_act" class="sc-ui-readonly-id_pro_act css_id_pro_act_line" style="<?php echo $sStyleReadLab_id_pro_act; ?>"><?php echo $this->form_encode_input($this->id_pro_act); ?></span><span id="id_read_off_id_pro_act" style="white-space: nowrap;<?php echo $sStyleReadInp_id_pro_act; ?>">
 <input class="sc-js-input scFormObjectOdd css_id_pro_act_obj" style="" id="id_sc_field_id_pro_act" type=text name="id_pro_act" value="<?php echo $this->form_encode_input($id_pro_act) ?>"
 size=20 maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: 'upper', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_id_pro_act_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_id_pro_act_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['valor_compra']))
    {
        $this->nm_new_label['valor_compra'] = "Valor Compra";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $valor_compra = $this->valor_compra;
   $sStyleHidden_valor_compra = '';
   if (isset($this->nmgp_cmp_hidden['valor_compra']) && $this->nmgp_cmp_hidden['valor_compra'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['valor_compra']);
       $sStyleHidden_valor_compra = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_valor_compra = 'display: none;';
   $sStyleReadInp_valor_compra = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['valor_compra']) && $this->nmgp_cmp_readonly['valor_compra'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['valor_compra']);
       $sStyleReadLab_valor_compra = '';
       $sStyleReadInp_valor_compra = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['valor_compra']) && $this->nmgp_cmp_hidden['valor_compra'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="valor_compra" value="<?php echo $this->form_encode_input($valor_compra) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_valor_compra_line" id="hidden_field_data_valor_compra" style="<?php echo $sStyleHidden_valor_compra; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_valor_compra_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_valor_compra_label"><span id="id_label_valor_compra"><?php echo $this->nm_new_label['valor_compra']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['php_cmp_required']['valor_compra']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['php_cmp_required']['valor_compra'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["valor_compra"]) &&  $this->nmgp_cmp_readonly["valor_compra"] == "on") { 

 ?>
<input type="hidden" name="valor_compra" value="<?php echo $this->form_encode_input($valor_compra) . "\">" . $valor_compra . ""; ?>
<?php } else { ?>
<span id="id_read_on_valor_compra" class="sc-ui-readonly-valor_compra css_valor_compra_line" style="<?php echo $sStyleReadLab_valor_compra; ?>"><?php echo $this->form_encode_input($this->valor_compra); ?></span><span id="id_read_off_valor_compra" style="white-space: nowrap;<?php echo $sStyleReadInp_valor_compra; ?>">
 <input class="sc-js-input scFormObjectOdd css_valor_compra_obj" style="" id="id_sc_field_valor_compra" type=text name="valor_compra" value="<?php echo $this->form_encode_input($valor_compra) ?>"
 size=11 alt="{datatype: 'currency', currencySymbol: '<?php echo $this->field_config['valor_compra']['symbol_mon']; ?>', currencyPosition: '<?php echo ((1 == $this->field_config['valor_compra']['format_pos'] || 3 == $this->field_config['valor_compra']['format_pos']) ? 'left' : 'right'); ?>', maxLength: 11, precision: 0, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['valor_compra']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['valor_compra']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['valor_compra']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_valor_compra_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_valor_compra_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['f_compra']))
    {
        $this->nm_new_label['f_compra'] = "Fecha Compra";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $f_compra = $this->f_compra;
   $sStyleHidden_f_compra = '';
   if (isset($this->nmgp_cmp_hidden['f_compra']) && $this->nmgp_cmp_hidden['f_compra'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['f_compra']);
       $sStyleHidden_f_compra = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_f_compra = 'display: none;';
   $sStyleReadInp_f_compra = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['f_compra']) && $this->nmgp_cmp_readonly['f_compra'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['f_compra']);
       $sStyleReadLab_f_compra = '';
       $sStyleReadInp_f_compra = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['f_compra']) && $this->nmgp_cmp_hidden['f_compra'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="f_compra" value="<?php echo $this->form_encode_input($f_compra) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_f_compra_line" id="hidden_field_data_f_compra" style="<?php echo $sStyleHidden_f_compra; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_f_compra_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_f_compra_label"><span id="id_label_f_compra"><?php echo $this->nm_new_label['f_compra']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['php_cmp_required']['f_compra']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['php_cmp_required']['f_compra'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["f_compra"]) &&  $this->nmgp_cmp_readonly["f_compra"] == "on") { 

 ?>
<input type="hidden" name="f_compra" value="<?php echo $this->form_encode_input($f_compra) . "\">" . $f_compra . ""; ?>
<?php } else { ?>
<span id="id_read_on_f_compra" class="sc-ui-readonly-f_compra css_f_compra_line" style="<?php echo $sStyleReadLab_f_compra; ?>"><?php echo $this->form_encode_input($f_compra); ?></span><span id="id_read_off_f_compra" style="white-space: nowrap;<?php echo $sStyleReadInp_f_compra; ?>">
 <input class="sc-js-input scFormObjectOdd css_f_compra_obj" style="" id="id_sc_field_f_compra" type=text name="f_compra" value="<?php echo $this->form_encode_input($f_compra) ?>"
 size=10 alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['f_compra']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['f_compra']['date_format']; ?>', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ><?php
$tmp_form_data = $this->field_config['f_compra']['date_format'];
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_f_compra_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_f_compra_text"></span></td></tr></table></td></tr></table> </TD>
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
        $this->nm_new_label['proveedor'] = "Proveedor";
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

    <TD class="scFormDataOdd css_proveedor_line" id="hidden_field_data_proveedor" style="<?php echo $sStyleHidden_proveedor; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_proveedor_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_proveedor_label"><span id="id_label_proveedor"><?php echo $this->nm_new_label['proveedor']; ?></span></span><br>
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
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_proveedor']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_proveedor'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_proveedor']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_proveedor'] = array(); 
    }

   $old_value_producto = $this->producto;
   $old_value_valor_compra = $this->valor_compra;
   $old_value_f_compra = $this->f_compra;
   $old_value_proveedor = $this->proveedor;
   $old_value_tiempo_garantia = $this->tiempo_garantia;
   $old_value_numero_p = $this->numero_p;
   $old_value_empresa_p = $this->empresa_p;
   $old_value_tiempo_poliza = $this->tiempo_poliza;
   $old_value_valor_poliza = $this->valor_poliza;
   $old_value_depre_acu = $this->depre_acu;
   $old_value_valori_acu = $this->valori_acu;
   $old_value_deteri_acu = $this->deteri_acu;
   $old_value_valor_neto = $this->valor_neto;
   $old_value_depre_acu_tri = $this->depre_acu_tri;
   $old_value_valori_acu_tri = $this->valori_acu_tri;
   $old_value_deteri_acu_tri = $this->deteri_acu_tri;
   $old_value_valor_neto_tri = $this->valor_neto_tri;
   $old_value_estado = $this->estado;
   $old_value_id = $this->id;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("proveedor");

   $unformatted_value_producto = $this->producto;
   $unformatted_value_valor_compra = $this->valor_compra;
   $unformatted_value_f_compra = $this->f_compra;
   $unformatted_value_proveedor = $this->proveedor;
   $unformatted_value_tiempo_garantia = $this->tiempo_garantia;
   $unformatted_value_numero_p = $this->numero_p;
   $unformatted_value_empresa_p = $this->empresa_p;
   $unformatted_value_tiempo_poliza = $this->tiempo_poliza;
   $unformatted_value_valor_poliza = $this->valor_poliza;
   $unformatted_value_depre_acu = $this->depre_acu;
   $unformatted_value_valori_acu = $this->valori_acu;
   $unformatted_value_deteri_acu = $this->deteri_acu;
   $unformatted_value_valor_neto = $this->valor_neto;
   $unformatted_value_depre_acu_tri = $this->depre_acu_tri;
   $unformatted_value_valori_acu_tri = $this->valori_acu_tri;
   $unformatted_value_deteri_acu_tri = $this->deteri_acu_tri;
   $unformatted_value_valor_neto_tri = $this->valor_neto_tri;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_id = $this->id;

   $nm_comando = "SELECT idproveedores, razon_social FROM proveedores WHERE idproveedores = " . substr($this->Db->qstr($this->proveedor), 1, -1) . " ORDER BY razon_social";

   $this->producto = $old_value_producto;
   $this->valor_compra = $old_value_valor_compra;
   $this->f_compra = $old_value_f_compra;
   $this->proveedor = $old_value_proveedor;
   $this->tiempo_garantia = $old_value_tiempo_garantia;
   $this->numero_p = $old_value_numero_p;
   $this->empresa_p = $old_value_empresa_p;
   $this->tiempo_poliza = $old_value_tiempo_poliza;
   $this->valor_poliza = $old_value_valor_poliza;
   $this->depre_acu = $old_value_depre_acu;
   $this->valori_acu = $old_value_valori_acu;
   $this->deteri_acu = $old_value_deteri_acu;
   $this->valor_neto = $old_value_valor_neto;
   $this->depre_acu_tri = $old_value_depre_acu_tri;
   $this->valori_acu_tri = $old_value_valori_acu_tri;
   $this->deteri_acu_tri = $old_value_deteri_acu_tri;
   $this->valor_neto_tri = $old_value_valor_neto_tri;
   $this->estado = $old_value_estado;
   $this->id = $old_value_id;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_proveedor'][] = $rs->fields[0];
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
$proveedor_look = (isset($aLookup[0][$unformatted_value_proveedor])) ? $aLookup[0][$unformatted_value_proveedor] : $this->proveedor;
?>
<span id="id_read_on_proveedor" class="sc-ui-readonly-proveedor css_proveedor_line" style="<?php echo $sStyleReadLab_proveedor; ?>"><?php echo str_replace("<", "&lt;", $proveedor_look); ?></span><span id="id_read_off_proveedor" style="white-space: nowrap;<?php echo $sStyleReadInp_proveedor; ?>">
 <input class="sc-js-input scFormObjectOdd css_proveedor_obj" style="display: none;" id="id_sc_field_proveedor" type=text name="proveedor" value="<?php echo $this->form_encode_input($proveedor) ?>"
 size=11 style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['proveedor']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['proveedor']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['proveedor'] = $this->proveedor;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_proveedor']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_proveedor'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_proveedor']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_proveedor'] = array(); 
    }

   $old_value_producto = $this->producto;
   $old_value_valor_compra = $this->valor_compra;
   $old_value_f_compra = $this->f_compra;
   $old_value_proveedor = $this->proveedor;
   $old_value_tiempo_garantia = $this->tiempo_garantia;
   $old_value_numero_p = $this->numero_p;
   $old_value_empresa_p = $this->empresa_p;
   $old_value_tiempo_poliza = $this->tiempo_poliza;
   $old_value_valor_poliza = $this->valor_poliza;
   $old_value_depre_acu = $this->depre_acu;
   $old_value_valori_acu = $this->valori_acu;
   $old_value_deteri_acu = $this->deteri_acu;
   $old_value_valor_neto = $this->valor_neto;
   $old_value_depre_acu_tri = $this->depre_acu_tri;
   $old_value_valori_acu_tri = $this->valori_acu_tri;
   $old_value_deteri_acu_tri = $this->deteri_acu_tri;
   $old_value_valor_neto_tri = $this->valor_neto_tri;
   $old_value_estado = $this->estado;
   $old_value_id = $this->id;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("proveedor");

   $unformatted_value_producto = $this->producto;
   $unformatted_value_valor_compra = $this->valor_compra;
   $unformatted_value_f_compra = $this->f_compra;
   $unformatted_value_proveedor = $this->proveedor;
   $unformatted_value_tiempo_garantia = $this->tiempo_garantia;
   $unformatted_value_numero_p = $this->numero_p;
   $unformatted_value_empresa_p = $this->empresa_p;
   $unformatted_value_tiempo_poliza = $this->tiempo_poliza;
   $unformatted_value_valor_poliza = $this->valor_poliza;
   $unformatted_value_depre_acu = $this->depre_acu;
   $unformatted_value_valori_acu = $this->valori_acu;
   $unformatted_value_deteri_acu = $this->deteri_acu;
   $unformatted_value_valor_neto = $this->valor_neto;
   $unformatted_value_depre_acu_tri = $this->depre_acu_tri;
   $unformatted_value_valori_acu_tri = $this->valori_acu_tri;
   $unformatted_value_deteri_acu_tri = $this->deteri_acu_tri;
   $unformatted_value_valor_neto_tri = $this->valor_neto_tri;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_id = $this->id;

   $nm_comando = "SELECT idproveedores, razon_social FROM proveedores WHERE idproveedores = " . substr($this->Db->qstr($this->proveedor), 1, -1) . " ORDER BY razon_social";

   $this->producto = $old_value_producto;
   $this->valor_compra = $old_value_valor_compra;
   $this->f_compra = $old_value_f_compra;
   $this->proveedor = $old_value_proveedor;
   $this->tiempo_garantia = $old_value_tiempo_garantia;
   $this->numero_p = $old_value_numero_p;
   $this->empresa_p = $old_value_empresa_p;
   $this->tiempo_poliza = $old_value_tiempo_poliza;
   $this->valor_poliza = $old_value_valor_poliza;
   $this->depre_acu = $old_value_depre_acu;
   $this->valori_acu = $old_value_valori_acu;
   $this->deteri_acu = $old_value_deteri_acu;
   $this->valor_neto = $old_value_valor_neto;
   $this->depre_acu_tri = $old_value_depre_acu_tri;
   $this->valori_acu_tri = $old_value_valori_acu_tri;
   $this->deteri_acu_tri = $old_value_deteri_acu_tri;
   $this->valor_neto_tri = $old_value_valor_neto_tri;
   $this->estado = $old_value_estado;
   $this->id = $old_value_id;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_proveedor'][] = $rs->fields[0];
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
?>
<input type="text" id="id_ac_proveedor" name="proveedor_autocomp" class="scFormObjectOdd sc-ui-autocomp-proveedor css_proveedor_obj" size="30" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['proveedor']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['proveedor']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_proveedor_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_proveedor_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['centrocosto']))
   {
       $this->nm_new_label['centrocosto'] = "Subcentro";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $centrocosto = $this->centrocosto;
   $sStyleHidden_centrocosto = '';
   if (isset($this->nmgp_cmp_hidden['centrocosto']) && $this->nmgp_cmp_hidden['centrocosto'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['centrocosto']);
       $sStyleHidden_centrocosto = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_centrocosto = 'display: none;';
   $sStyleReadInp_centrocosto = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['centrocosto']) && $this->nmgp_cmp_readonly['centrocosto'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['centrocosto']);
       $sStyleReadLab_centrocosto = '';
       $sStyleReadInp_centrocosto = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['centrocosto']) && $this->nmgp_cmp_hidden['centrocosto'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="centrocosto" value="<?php echo $this->form_encode_input($this->centrocosto) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_centrocosto_line" id="hidden_field_data_centrocosto" style="<?php echo $sStyleHidden_centrocosto; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_centrocosto_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_centrocosto_label"><span id="id_label_centrocosto"><?php echo $this->nm_new_label['centrocosto']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['php_cmp_required']['centrocosto']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['php_cmp_required']['centrocosto'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["centrocosto"]) &&  $this->nmgp_cmp_readonly["centrocosto"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_centrocosto']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_centrocosto'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_centrocosto']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_centrocosto'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_centrocosto']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_centrocosto'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_centrocosto']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_centrocosto'] = array(); 
    }

   $old_value_producto = $this->producto;
   $old_value_valor_compra = $this->valor_compra;
   $old_value_f_compra = $this->f_compra;
   $old_value_proveedor = $this->proveedor;
   $old_value_tiempo_garantia = $this->tiempo_garantia;
   $old_value_numero_p = $this->numero_p;
   $old_value_empresa_p = $this->empresa_p;
   $old_value_tiempo_poliza = $this->tiempo_poliza;
   $old_value_valor_poliza = $this->valor_poliza;
   $old_value_depre_acu = $this->depre_acu;
   $old_value_valori_acu = $this->valori_acu;
   $old_value_deteri_acu = $this->deteri_acu;
   $old_value_valor_neto = $this->valor_neto;
   $old_value_depre_acu_tri = $this->depre_acu_tri;
   $old_value_valori_acu_tri = $this->valori_acu_tri;
   $old_value_deteri_acu_tri = $this->deteri_acu_tri;
   $old_value_valor_neto_tri = $this->valor_neto_tri;
   $old_value_estado = $this->estado;
   $old_value_id = $this->id;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_producto = $this->producto;
   $unformatted_value_valor_compra = $this->valor_compra;
   $unformatted_value_f_compra = $this->f_compra;
   $unformatted_value_proveedor = $this->proveedor;
   $unformatted_value_tiempo_garantia = $this->tiempo_garantia;
   $unformatted_value_numero_p = $this->numero_p;
   $unformatted_value_empresa_p = $this->empresa_p;
   $unformatted_value_tiempo_poliza = $this->tiempo_poliza;
   $unformatted_value_valor_poliza = $this->valor_poliza;
   $unformatted_value_depre_acu = $this->depre_acu;
   $unformatted_value_valori_acu = $this->valori_acu;
   $unformatted_value_deteri_acu = $this->deteri_acu;
   $unformatted_value_valor_neto = $this->valor_neto;
   $unformatted_value_depre_acu_tri = $this->depre_acu_tri;
   $unformatted_value_valori_acu_tri = $this->valori_acu_tri;
   $unformatted_value_deteri_acu_tri = $this->deteri_acu_tri;
   $unformatted_value_valor_neto_tri = $this->valor_neto_tri;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_id = $this->id;

   $nm_comando = "select SC.id, concat(SC.nombre,' - ',COALESCE((SELECT CC.razonsocial FROM centrocostos as CC WHERE CC.codigoempresa=SC.id_sede),'CC')) FROM empresa_subcentrocosto as SC";

   $this->producto = $old_value_producto;
   $this->valor_compra = $old_value_valor_compra;
   $this->f_compra = $old_value_f_compra;
   $this->proveedor = $old_value_proveedor;
   $this->tiempo_garantia = $old_value_tiempo_garantia;
   $this->numero_p = $old_value_numero_p;
   $this->empresa_p = $old_value_empresa_p;
   $this->tiempo_poliza = $old_value_tiempo_poliza;
   $this->valor_poliza = $old_value_valor_poliza;
   $this->depre_acu = $old_value_depre_acu;
   $this->valori_acu = $old_value_valori_acu;
   $this->deteri_acu = $old_value_deteri_acu;
   $this->valor_neto = $old_value_valor_neto;
   $this->depre_acu_tri = $old_value_depre_acu_tri;
   $this->valori_acu_tri = $old_value_valori_acu_tri;
   $this->deteri_acu_tri = $old_value_deteri_acu_tri;
   $this->valor_neto_tri = $old_value_valor_neto_tri;
   $this->estado = $old_value_estado;
   $this->id = $old_value_id;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_centrocosto'][] = $rs->fields[0];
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
   $centrocosto_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->centrocosto_1))
          {
              foreach ($this->centrocosto_1 as $tmp_centrocosto)
              {
                  if (trim($tmp_centrocosto) === trim($cadaselect[1])) { $centrocosto_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->centrocosto) === trim($cadaselect[1])) { $centrocosto_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="centrocosto" value="<?php echo $this->form_encode_input($centrocosto) . "\">" . $centrocosto_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_centrocosto();
   $x = 0 ; 
   $centrocosto_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->centrocosto_1))
          {
              foreach ($this->centrocosto_1 as $tmp_centrocosto)
              {
                  if (trim($tmp_centrocosto) === trim($cadaselect[1])) { $centrocosto_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->centrocosto) === trim($cadaselect[1])) { $centrocosto_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($centrocosto_look))
          {
              $centrocosto_look = $this->centrocosto;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_centrocosto\" class=\"css_centrocosto_line\" style=\"" .  $sStyleReadLab_centrocosto . "\">" . $this->form_encode_input($centrocosto_look) . "</span><span id=\"id_read_off_centrocosto\" style=\"" . $sStyleReadInp_centrocosto . "\">";
   echo " <span id=\"idAjaxSelect_centrocosto\"><select class=\"sc-js-input scFormObjectOdd css_centrocosto_obj\" style=\"\" id=\"id_sc_field_centrocosto\" name=\"centrocosto\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_centrocosto'][] = ''; 
   echo "  <option value=\"\"></option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->centrocosto) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->centrocosto)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_centrocosto_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_centrocosto_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['estado_act']))
   {
       $this->nm_new_label['estado_act'] = "Clasificacion";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $estado_act = $this->estado_act;
   $sStyleHidden_estado_act = '';
   if (isset($this->nmgp_cmp_hidden['estado_act']) && $this->nmgp_cmp_hidden['estado_act'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['estado_act']);
       $sStyleHidden_estado_act = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_estado_act = 'display: none;';
   $sStyleReadInp_estado_act = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['estado_act']) && $this->nmgp_cmp_readonly['estado_act'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['estado_act']);
       $sStyleReadLab_estado_act = '';
       $sStyleReadInp_estado_act = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['estado_act']) && $this->nmgp_cmp_hidden['estado_act'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="estado_act" value="<?php echo $this->form_encode_input($this->estado_act) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_estado_act_line" id="hidden_field_data_estado_act" style="<?php echo $sStyleHidden_estado_act; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_estado_act_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_estado_act_label"><span id="id_label_estado_act"><?php echo $this->nm_new_label['estado_act']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['php_cmp_required']['estado_act']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['php_cmp_required']['estado_act'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["estado_act"]) &&  $this->nmgp_cmp_readonly["estado_act"] == "on") { 

$estado_act_look = "";
 if ($this->estado_act == "1") { $estado_act_look .= "USO" ;} 
 if ($this->estado_act == "2") { $estado_act_look .= "MANTENIDO PARA VENTA" ;} 
 if ($this->estado_act == "3") { $estado_act_look .= "PROPIEDADES DE INVERSION" ;} 
 if ($this->estado_act == "4") { $estado_act_look .= "INACTIVO" ;} 
 if (empty($estado_act_look)) { $estado_act_look = $this->estado_act; }
?>
<input type="hidden" name="estado_act" value="<?php echo $this->form_encode_input($estado_act) . "\">" . $estado_act_look . ""; ?>
<?php } else { ?>
<?php

$estado_act_look = "";
 if ($this->estado_act == "1") { $estado_act_look .= "USO" ;} 
 if ($this->estado_act == "2") { $estado_act_look .= "MANTENIDO PARA VENTA" ;} 
 if ($this->estado_act == "3") { $estado_act_look .= "PROPIEDADES DE INVERSION" ;} 
 if ($this->estado_act == "4") { $estado_act_look .= "INACTIVO" ;} 
 if (empty($estado_act_look)) { $estado_act_look = $this->estado_act; }
?>
<span id="id_read_on_estado_act" class="css_estado_act_line"  style="<?php echo $sStyleReadLab_estado_act; ?>"><?php echo $this->form_encode_input($estado_act_look); ?></span><span id="id_read_off_estado_act" style="<?php echo $sStyleReadInp_estado_act; ?>">
 <span id="idAjaxSelect_estado_act"><select class="sc-js-input scFormObjectOdd css_estado_act_obj" style="" id="id_sc_field_estado_act" name="estado_act" size="1" alt="{type: 'select', enterTab: false}">
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_estado_act'][] = '0'; ?>
 <option value="0"></option>
 <option  value="1" <?php  if ($this->estado_act == "1") { echo " selected" ;} ?>>USO</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_estado_act'][] = '1'; ?>
 <option  value="2" <?php  if ($this->estado_act == "2") { echo " selected" ;} ?>>MANTENIDO PARA VENTA</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_estado_act'][] = '2'; ?>
 <option  value="3" <?php  if ($this->estado_act == "3") { echo " selected" ;} ?>>PROPIEDADES DE INVERSION</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_estado_act'][] = '3'; ?>
 <option  value="4" <?php  if ($this->estado_act == "4") { echo " selected" ;} ?>>INACTIVO</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_estado_act'][] = '4'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_estado_act_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_estado_act_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['metodo']))
   {
       $this->nm_new_label['metodo'] = "Metodo";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $metodo = $this->metodo;
   $sStyleHidden_metodo = '';
   if (isset($this->nmgp_cmp_hidden['metodo']) && $this->nmgp_cmp_hidden['metodo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['metodo']);
       $sStyleHidden_metodo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_metodo = 'display: none;';
   $sStyleReadInp_metodo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['metodo']) && $this->nmgp_cmp_readonly['metodo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['metodo']);
       $sStyleReadLab_metodo = '';
       $sStyleReadInp_metodo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['metodo']) && $this->nmgp_cmp_hidden['metodo'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="metodo" value="<?php echo $this->form_encode_input($this->metodo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_metodo_line" id="hidden_field_data_metodo" style="<?php echo $sStyleHidden_metodo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_metodo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_metodo_label"><span id="id_label_metodo"><?php echo $this->nm_new_label['metodo']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['php_cmp_required']['metodo']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['php_cmp_required']['metodo'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["metodo"]) &&  $this->nmgp_cmp_readonly["metodo"] == "on") { 

$metodo_look = "";
 if ($this->metodo == "1") { $metodo_look .= "COSTO" ;} 
 if ($this->metodo == "2") { $metodo_look .= "REVALUACION" ;} 
 if (empty($metodo_look)) { $metodo_look = $this->metodo; }
?>
<input type="hidden" name="metodo" value="<?php echo $this->form_encode_input($metodo) . "\">" . $metodo_look . ""; ?>
<?php } else { ?>
<?php

$metodo_look = "";
 if ($this->metodo == "1") { $metodo_look .= "COSTO" ;} 
 if ($this->metodo == "2") { $metodo_look .= "REVALUACION" ;} 
 if (empty($metodo_look)) { $metodo_look = $this->metodo; }
?>
<span id="id_read_on_metodo" class="css_metodo_line"  style="<?php echo $sStyleReadLab_metodo; ?>"><?php echo $this->form_encode_input($metodo_look); ?></span><span id="id_read_off_metodo" style="<?php echo $sStyleReadInp_metodo; ?>">
 <span id="idAjaxSelect_metodo"><select class="sc-js-input scFormObjectOdd css_metodo_obj" style="" id="id_sc_field_metodo" name="metodo" size="1" alt="{type: 'select', enterTab: false}">
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_metodo'][] = ''; ?>
 <option value=""></option>
 <option  value="1" <?php  if ($this->metodo == "1") { echo " selected" ;} ?>>COSTO</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_metodo'][] = '1'; ?>
 <option  value="2" <?php  if ($this->metodo == "2") { echo " selected" ;} ?>>REVALUACION</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_metodo'][] = '2'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_metodo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_metodo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['garantia']))
    {
        $this->nm_new_label['garantia'] = "Garantia";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $garantia = $this->garantia;
   $sStyleHidden_garantia = '';
   if (isset($this->nmgp_cmp_hidden['garantia']) && $this->nmgp_cmp_hidden['garantia'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['garantia']);
       $sStyleHidden_garantia = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_garantia = 'display: none;';
   $sStyleReadInp_garantia = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['garantia']) && $this->nmgp_cmp_readonly['garantia'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['garantia']);
       $sStyleReadLab_garantia = '';
       $sStyleReadInp_garantia = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['garantia']) && $this->nmgp_cmp_hidden['garantia'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="garantia" value="<?php echo $this->form_encode_input($garantia) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_garantia_line" id="hidden_field_data_garantia" style="<?php echo $sStyleHidden_garantia; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_garantia_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_garantia_label"><span id="id_label_garantia"><?php echo $this->nm_new_label['garantia']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['php_cmp_required']['garantia']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['php_cmp_required']['garantia'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["garantia"]) &&  $this->nmgp_cmp_readonly["garantia"] == "on") { 

 if ("0" == $this->garantia) { $garantia_look = "NO";} 
 if ("1" == $this->garantia) { $garantia_look = "SI";} 
?>
<input type="hidden" name="garantia" value="<?php echo $this->form_encode_input($garantia) . "\">" . $garantia_look . ""; ?>
<?php } else { ?>

<?php

 if ("0" == $this->garantia) { $garantia_look = "NO";} 
 if ("1" == $this->garantia) { $garantia_look = "SI";} 
?>
<span id="id_read_on_garantia"  class="css_garantia_line" style="<?php echo $sStyleReadLab_garantia; ?>"><?php echo $this->form_encode_input($garantia_look); ?></span><span id="id_read_off_garantia" class="css_garantia_line" style="<?php echo $sStyleReadInp_garantia; ?>"><div id="idAjaxRadio_garantia" style="display: inline-block"  class="css_garantia_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_garantia_line"><?php $tempOptionId = "id-opt-garantia" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-garantia sc-ui-radio-garantia" type=radio name="garantia" value="0"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_garantia'][] = '0'; ?>
<?php  if ("0" == $this->garantia)  { echo " checked" ;} ?>  onClick="do_ajax_form_activo_fijo_mob_event_garantia_onclick();" ><label for="<?php echo $tempOptionId ?>">NO</label></TD>
  <TD class="scFormDataFontOdd css_garantia_line"><?php $tempOptionId = "id-opt-garantia" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-garantia sc-ui-radio-garantia" type=radio name="garantia" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_garantia'][] = '1'; ?>
<?php  if ("1" == $this->garantia)  { echo " checked" ;} ?>  onClick="do_ajax_form_activo_fijo_mob_event_garantia_onclick();" ><label for="<?php echo $tempOptionId ?>">SI</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_garantia_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_garantia_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['tiempo_garantia']))
    {
        $this->nm_new_label['tiempo_garantia'] = "Tiempo (Dias)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tiempo_garantia = $this->tiempo_garantia;
   $sStyleHidden_tiempo_garantia = '';
   if (isset($this->nmgp_cmp_hidden['tiempo_garantia']) && $this->nmgp_cmp_hidden['tiempo_garantia'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tiempo_garantia']);
       $sStyleHidden_tiempo_garantia = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tiempo_garantia = 'display: none;';
   $sStyleReadInp_tiempo_garantia = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tiempo_garantia']) && $this->nmgp_cmp_readonly['tiempo_garantia'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tiempo_garantia']);
       $sStyleReadLab_tiempo_garantia = '';
       $sStyleReadInp_tiempo_garantia = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tiempo_garantia']) && $this->nmgp_cmp_hidden['tiempo_garantia'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="tiempo_garantia" value="<?php echo $this->form_encode_input($tiempo_garantia) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tiempo_garantia_line" id="hidden_field_data_tiempo_garantia" style="<?php echo $sStyleHidden_tiempo_garantia; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tiempo_garantia_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tiempo_garantia_label"><span id="id_label_tiempo_garantia"><?php echo $this->nm_new_label['tiempo_garantia']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tiempo_garantia"]) &&  $this->nmgp_cmp_readonly["tiempo_garantia"] == "on") { 

 ?>
<input type="hidden" name="tiempo_garantia" value="<?php echo $this->form_encode_input($tiempo_garantia) . "\">" . $tiempo_garantia . ""; ?>
<?php } else { ?>
<span id="id_read_on_tiempo_garantia" class="sc-ui-readonly-tiempo_garantia css_tiempo_garantia_line" style="<?php echo $sStyleReadLab_tiempo_garantia; ?>"><?php echo $this->form_encode_input($this->tiempo_garantia); ?></span><span id="id_read_off_tiempo_garantia" style="white-space: nowrap;<?php echo $sStyleReadInp_tiempo_garantia; ?>">
 <input class="sc-js-input scFormObjectOdd css_tiempo_garantia_obj" style="" id="id_sc_field_tiempo_garantia" type=text name="tiempo_garantia" value="<?php echo $this->form_encode_input($tiempo_garantia) ?>"
 size=11 alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['tiempo_garantia']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['tiempo_garantia']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tiempo_garantia_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tiempo_garantia_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['state']))
   {
       $this->nm_new_label['state'] = "Estado";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $state = $this->state;
   $sStyleHidden_state = '';
   if (isset($this->nmgp_cmp_hidden['state']) && $this->nmgp_cmp_hidden['state'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['state']);
       $sStyleHidden_state = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_state = 'display: none;';
   $sStyleReadInp_state = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['state']) && $this->nmgp_cmp_readonly['state'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['state']);
       $sStyleReadLab_state = '';
       $sStyleReadInp_state = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['state']) && $this->nmgp_cmp_hidden['state'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="state" value="<?php echo $this->form_encode_input($this->state) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_state_line" id="hidden_field_data_state" style="<?php echo $sStyleHidden_state; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_state_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_state_label"><span id="id_label_state"><?php echo $this->nm_new_label['state']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['php_cmp_required']['state']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['php_cmp_required']['state'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["state"]) &&  $this->nmgp_cmp_readonly["state"] == "on") { 

$state_look = "";
 if ($this->state == "1") { $state_look .= "ACTIVO" ;} 
 if ($this->state == "0") { $state_look .= "INACTIVO" ;} 
 if (empty($state_look)) { $state_look = $this->state; }
?>
<input type="hidden" name="state" value="<?php echo $this->form_encode_input($state) . "\">" . $state_look . ""; ?>
<?php } else { ?>
<?php

$state_look = "";
 if ($this->state == "1") { $state_look .= "ACTIVO" ;} 
 if ($this->state == "0") { $state_look .= "INACTIVO" ;} 
 if (empty($state_look)) { $state_look = $this->state; }
?>
<span id="id_read_on_state" class="css_state_line"  style="<?php echo $sStyleReadLab_state; ?>"><?php echo $this->form_encode_input($state_look); ?></span><span id="id_read_off_state" style="<?php echo $sStyleReadInp_state; ?>">
 <span id="idAjaxSelect_state"><select class="sc-js-input scFormObjectOdd css_state_obj" style="" id="id_sc_field_state" name="state" size="1" alt="{type: 'select', enterTab: false}">
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_state'][] = ''; ?>
 <option value=""></option>
 <option  value="1" <?php  if ($this->state == "1") { echo " selected" ;} ?>>ACTIVO</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_state'][] = '1'; ?>
 <option  value="0" <?php  if ($this->state == "0") { echo " selected" ;} ?>>INACTIVO</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_state'][] = '0'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_state_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_state_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_state_dumb = ('' == $sStyleHidden_state) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_state_dumb" style="<?php echo $sStyleHidden_state_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_1"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_1"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_1" class="scFormTable" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['poliza']))
    {
        $this->nm_new_label['poliza'] = "Poliza";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $poliza = $this->poliza;
   $sStyleHidden_poliza = '';
   if (isset($this->nmgp_cmp_hidden['poliza']) && $this->nmgp_cmp_hidden['poliza'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['poliza']);
       $sStyleHidden_poliza = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_poliza = 'display: none;';
   $sStyleReadInp_poliza = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['poliza']) && $this->nmgp_cmp_readonly['poliza'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['poliza']);
       $sStyleReadLab_poliza = '';
       $sStyleReadInp_poliza = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['poliza']) && $this->nmgp_cmp_hidden['poliza'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="poliza" value="<?php echo $this->form_encode_input($poliza) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_poliza_line" id="hidden_field_data_poliza" style="<?php echo $sStyleHidden_poliza; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_poliza_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_poliza_label"><span id="id_label_poliza"><?php echo $this->nm_new_label['poliza']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['php_cmp_required']['poliza']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['php_cmp_required']['poliza'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["poliza"]) &&  $this->nmgp_cmp_readonly["poliza"] == "on") { 

 if ("0" == $this->poliza) { $poliza_look = "NO";} 
 if ("1" == $this->poliza) { $poliza_look = "SI";} 
?>
<input type="hidden" name="poliza" value="<?php echo $this->form_encode_input($poliza) . "\">" . $poliza_look . ""; ?>
<?php } else { ?>

<?php

 if ("0" == $this->poliza) { $poliza_look = "NO";} 
 if ("1" == $this->poliza) { $poliza_look = "SI";} 
?>
<span id="id_read_on_poliza"  class="css_poliza_line" style="<?php echo $sStyleReadLab_poliza; ?>"><?php echo $this->form_encode_input($poliza_look); ?></span><span id="id_read_off_poliza" class="css_poliza_line" style="<?php echo $sStyleReadInp_poliza; ?>"><div id="idAjaxRadio_poliza" style="display: inline-block"  class="css_poliza_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_poliza_line"><?php $tempOptionId = "id-opt-poliza" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-poliza sc-ui-radio-poliza" type=radio name="poliza" value="0"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_poliza'][] = '0'; ?>
<?php  if ("0" == $this->poliza)  { echo " checked" ;} ?>  onClick="do_ajax_form_activo_fijo_mob_event_poliza_onclick();" ><label for="<?php echo $tempOptionId ?>">NO</label></TD>
  <TD class="scFormDataFontOdd css_poliza_line"><?php $tempOptionId = "id-opt-poliza" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-poliza sc-ui-radio-poliza" type=radio name="poliza" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_poliza'][] = '1'; ?>
<?php  if ("1" == $this->poliza)  { echo " checked" ;} ?>  onClick="do_ajax_form_activo_fijo_mob_event_poliza_onclick();" ><label for="<?php echo $tempOptionId ?>">SI</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_poliza_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_poliza_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['numero_p']))
    {
        $this->nm_new_label['numero_p'] = "Nª poliza";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $numero_p = $this->numero_p;
   $sStyleHidden_numero_p = '';
   if (isset($this->nmgp_cmp_hidden['numero_p']) && $this->nmgp_cmp_hidden['numero_p'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['numero_p']);
       $sStyleHidden_numero_p = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_numero_p = 'display: none;';
   $sStyleReadInp_numero_p = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['numero_p']) && $this->nmgp_cmp_readonly['numero_p'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['numero_p']);
       $sStyleReadLab_numero_p = '';
       $sStyleReadInp_numero_p = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['numero_p']) && $this->nmgp_cmp_hidden['numero_p'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="numero_p" value="<?php echo $this->form_encode_input($numero_p) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_numero_p_line" id="hidden_field_data_numero_p" style="<?php echo $sStyleHidden_numero_p; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_numero_p_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_numero_p_label"><span id="id_label_numero_p"><?php echo $this->nm_new_label['numero_p']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["numero_p"]) &&  $this->nmgp_cmp_readonly["numero_p"] == "on") { 

 ?>
<input type="hidden" name="numero_p" value="<?php echo $this->form_encode_input($numero_p) . "\">" . $numero_p . ""; ?>
<?php } else { ?>
<span id="id_read_on_numero_p" class="sc-ui-readonly-numero_p css_numero_p_line" style="<?php echo $sStyleReadLab_numero_p; ?>"><?php echo $this->form_encode_input($this->numero_p); ?></span><span id="id_read_off_numero_p" style="white-space: nowrap;<?php echo $sStyleReadInp_numero_p; ?>">
 <input class="sc-js-input scFormObjectOdd css_numero_p_obj" style="" id="id_sc_field_numero_p" type=text name="numero_p" value="<?php echo $this->form_encode_input($numero_p) ?>"
 size=11 alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['numero_p']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['numero_p']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_numero_p_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_numero_p_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['empresa_p']))
    {
        $this->nm_new_label['empresa_p'] = "Empresa ";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $empresa_p = $this->empresa_p;
   $sStyleHidden_empresa_p = '';
   if (isset($this->nmgp_cmp_hidden['empresa_p']) && $this->nmgp_cmp_hidden['empresa_p'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['empresa_p']);
       $sStyleHidden_empresa_p = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_empresa_p = 'display: none;';
   $sStyleReadInp_empresa_p = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['empresa_p']) && $this->nmgp_cmp_readonly['empresa_p'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['empresa_p']);
       $sStyleReadLab_empresa_p = '';
       $sStyleReadInp_empresa_p = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['empresa_p']) && $this->nmgp_cmp_hidden['empresa_p'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="empresa_p" value="<?php echo $this->form_encode_input($empresa_p) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_empresa_p_line" id="hidden_field_data_empresa_p" style="<?php echo $sStyleHidden_empresa_p; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_empresa_p_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_empresa_p_label"><span id="id_label_empresa_p"><?php echo $this->nm_new_label['empresa_p']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["empresa_p"]) &&  $this->nmgp_cmp_readonly["empresa_p"] == "on") { 

 ?>
<input type="hidden" name="empresa_p" value="<?php echo $this->form_encode_input($empresa_p) . "\">" . $empresa_p . ""; ?>
<?php } else { ?>
<span id="id_read_on_empresa_p" class="sc-ui-readonly-empresa_p css_empresa_p_line" style="<?php echo $sStyleReadLab_empresa_p; ?>"><?php echo $this->form_encode_input($this->empresa_p); ?></span><span id="id_read_off_empresa_p" style="white-space: nowrap;<?php echo $sStyleReadInp_empresa_p; ?>">
 <input class="sc-js-input scFormObjectOdd css_empresa_p_obj" style="" id="id_sc_field_empresa_p" type=text name="empresa_p" value="<?php echo $this->form_encode_input($empresa_p) ?>"
 size=11 alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['empresa_p']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['empresa_p']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_empresa_p_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_empresa_p_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['tiempo_poliza']))
    {
        $this->nm_new_label['tiempo_poliza'] = "Tiempo (Dias)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tiempo_poliza = $this->tiempo_poliza;
   $sStyleHidden_tiempo_poliza = '';
   if (isset($this->nmgp_cmp_hidden['tiempo_poliza']) && $this->nmgp_cmp_hidden['tiempo_poliza'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tiempo_poliza']);
       $sStyleHidden_tiempo_poliza = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tiempo_poliza = 'display: none;';
   $sStyleReadInp_tiempo_poliza = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tiempo_poliza']) && $this->nmgp_cmp_readonly['tiempo_poliza'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tiempo_poliza']);
       $sStyleReadLab_tiempo_poliza = '';
       $sStyleReadInp_tiempo_poliza = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tiempo_poliza']) && $this->nmgp_cmp_hidden['tiempo_poliza'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="tiempo_poliza" value="<?php echo $this->form_encode_input($tiempo_poliza) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tiempo_poliza_line" id="hidden_field_data_tiempo_poliza" style="<?php echo $sStyleHidden_tiempo_poliza; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tiempo_poliza_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tiempo_poliza_label"><span id="id_label_tiempo_poliza"><?php echo $this->nm_new_label['tiempo_poliza']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tiempo_poliza"]) &&  $this->nmgp_cmp_readonly["tiempo_poliza"] == "on") { 

 ?>
<input type="hidden" name="tiempo_poliza" value="<?php echo $this->form_encode_input($tiempo_poliza) . "\">" . $tiempo_poliza . ""; ?>
<?php } else { ?>
<span id="id_read_on_tiempo_poliza" class="sc-ui-readonly-tiempo_poliza css_tiempo_poliza_line" style="<?php echo $sStyleReadLab_tiempo_poliza; ?>"><?php echo $this->form_encode_input($this->tiempo_poliza); ?></span><span id="id_read_off_tiempo_poliza" style="white-space: nowrap;<?php echo $sStyleReadInp_tiempo_poliza; ?>">
 <input class="sc-js-input scFormObjectOdd css_tiempo_poliza_obj" style="" id="id_sc_field_tiempo_poliza" type=text name="tiempo_poliza" value="<?php echo $this->form_encode_input($tiempo_poliza) ?>"
 size=11 alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['tiempo_poliza']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['tiempo_poliza']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tiempo_poliza_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tiempo_poliza_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['valor_poliza']))
    {
        $this->nm_new_label['valor_poliza'] = "Valor Poliza";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $valor_poliza = $this->valor_poliza;
   $sStyleHidden_valor_poliza = '';
   if (isset($this->nmgp_cmp_hidden['valor_poliza']) && $this->nmgp_cmp_hidden['valor_poliza'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['valor_poliza']);
       $sStyleHidden_valor_poliza = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_valor_poliza = 'display: none;';
   $sStyleReadInp_valor_poliza = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['valor_poliza']) && $this->nmgp_cmp_readonly['valor_poliza'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['valor_poliza']);
       $sStyleReadLab_valor_poliza = '';
       $sStyleReadInp_valor_poliza = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['valor_poliza']) && $this->nmgp_cmp_hidden['valor_poliza'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="valor_poliza" value="<?php echo $this->form_encode_input($valor_poliza) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_valor_poliza_line" id="hidden_field_data_valor_poliza" style="<?php echo $sStyleHidden_valor_poliza; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_valor_poliza_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_valor_poliza_label"><span id="id_label_valor_poliza"><?php echo $this->nm_new_label['valor_poliza']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["valor_poliza"]) &&  $this->nmgp_cmp_readonly["valor_poliza"] == "on") { 

 ?>
<input type="hidden" name="valor_poliza" value="<?php echo $this->form_encode_input($valor_poliza) . "\">" . $valor_poliza . ""; ?>
<?php } else { ?>
<span id="id_read_on_valor_poliza" class="sc-ui-readonly-valor_poliza css_valor_poliza_line" style="<?php echo $sStyleReadLab_valor_poliza; ?>"><?php echo $this->form_encode_input($this->valor_poliza); ?></span><span id="id_read_off_valor_poliza" style="white-space: nowrap;<?php echo $sStyleReadInp_valor_poliza; ?>">
 <input class="sc-js-input scFormObjectOdd css_valor_poliza_obj" style="" id="id_sc_field_valor_poliza" type=text name="valor_poliza" value="<?php echo $this->form_encode_input($valor_poliza) ?>"
 size=11 alt="{datatype: 'currency', currencySymbol: '<?php echo $this->field_config['valor_poliza']['symbol_mon']; ?>', currencyPosition: '<?php echo ((1 == $this->field_config['valor_poliza']['format_pos'] || 3 == $this->field_config['valor_poliza']['format_pos']) ? 'left' : 'right'); ?>', maxLength: 11, precision: 0, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['valor_poliza']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['valor_poliza']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['valor_poliza']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_valor_poliza_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_valor_poliza_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_valor_poliza_dumb = ('' == $sStyleHidden_valor_poliza) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_valor_poliza_dumb" style="<?php echo $sStyleHidden_valor_poliza_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf2\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Valores NIIF<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['depre_acu']))
    {
        $this->nm_new_label['depre_acu'] = "Dep. Acumulada";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $depre_acu = $this->depre_acu;
   $sStyleHidden_depre_acu = '';
   if (isset($this->nmgp_cmp_hidden['depre_acu']) && $this->nmgp_cmp_hidden['depre_acu'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['depre_acu']);
       $sStyleHidden_depre_acu = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_depre_acu = 'display: none;';
   $sStyleReadInp_depre_acu = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['depre_acu']) && $this->nmgp_cmp_readonly['depre_acu'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['depre_acu']);
       $sStyleReadLab_depre_acu = '';
       $sStyleReadInp_depre_acu = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['depre_acu']) && $this->nmgp_cmp_hidden['depre_acu'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="depre_acu" value="<?php echo $this->form_encode_input($depre_acu) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_depre_acu_line" id="hidden_field_data_depre_acu" style="<?php echo $sStyleHidden_depre_acu; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_depre_acu_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_depre_acu_label"><span id="id_label_depre_acu"><?php echo $this->nm_new_label['depre_acu']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["depre_acu"]) &&  $this->nmgp_cmp_readonly["depre_acu"] == "on") { 

 ?>
<input type="hidden" name="depre_acu" value="<?php echo $this->form_encode_input($depre_acu) . "\">" . $depre_acu . ""; ?>
<?php } else { ?>
<span id="id_read_on_depre_acu" class="sc-ui-readonly-depre_acu css_depre_acu_line" style="<?php echo $sStyleReadLab_depre_acu; ?>"><?php echo $this->form_encode_input($this->depre_acu); ?></span><span id="id_read_off_depre_acu" style="white-space: nowrap;<?php echo $sStyleReadInp_depre_acu; ?>">
 <input class="sc-js-input scFormObjectOdd css_depre_acu_obj" style="" id="id_sc_field_depre_acu" type=text name="depre_acu" value="<?php echo $this->form_encode_input($depre_acu) ?>"
 size=11 alt="{datatype: 'currency', currencySymbol: '<?php echo $this->field_config['depre_acu']['symbol_mon']; ?>', currencyPosition: '<?php echo ((1 == $this->field_config['depre_acu']['format_pos'] || 3 == $this->field_config['depre_acu']['format_pos']) ? 'left' : 'right'); ?>', maxLength: 11, precision: 0, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['depre_acu']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['depre_acu']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['depre_acu']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_depre_acu_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_depre_acu_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['valori_acu']))
    {
        $this->nm_new_label['valori_acu'] = "Val. Acumulada";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $valori_acu = $this->valori_acu;
   $sStyleHidden_valori_acu = '';
   if (isset($this->nmgp_cmp_hidden['valori_acu']) && $this->nmgp_cmp_hidden['valori_acu'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['valori_acu']);
       $sStyleHidden_valori_acu = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_valori_acu = 'display: none;';
   $sStyleReadInp_valori_acu = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['valori_acu']) && $this->nmgp_cmp_readonly['valori_acu'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['valori_acu']);
       $sStyleReadLab_valori_acu = '';
       $sStyleReadInp_valori_acu = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['valori_acu']) && $this->nmgp_cmp_hidden['valori_acu'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="valori_acu" value="<?php echo $this->form_encode_input($valori_acu) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_valori_acu_line" id="hidden_field_data_valori_acu" style="<?php echo $sStyleHidden_valori_acu; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_valori_acu_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_valori_acu_label"><span id="id_label_valori_acu"><?php echo $this->nm_new_label['valori_acu']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["valori_acu"]) &&  $this->nmgp_cmp_readonly["valori_acu"] == "on") { 

 ?>
<input type="hidden" name="valori_acu" value="<?php echo $this->form_encode_input($valori_acu) . "\">" . $valori_acu . ""; ?>
<?php } else { ?>
<span id="id_read_on_valori_acu" class="sc-ui-readonly-valori_acu css_valori_acu_line" style="<?php echo $sStyleReadLab_valori_acu; ?>"><?php echo $this->form_encode_input($this->valori_acu); ?></span><span id="id_read_off_valori_acu" style="white-space: nowrap;<?php echo $sStyleReadInp_valori_acu; ?>">
 <input class="sc-js-input scFormObjectOdd css_valori_acu_obj" style="" id="id_sc_field_valori_acu" type=text name="valori_acu" value="<?php echo $this->form_encode_input($valori_acu) ?>"
 size=11 alt="{datatype: 'currency', currencySymbol: '<?php echo $this->field_config['valori_acu']['symbol_mon']; ?>', currencyPosition: '<?php echo ((1 == $this->field_config['valori_acu']['format_pos'] || 3 == $this->field_config['valori_acu']['format_pos']) ? 'left' : 'right'); ?>', maxLength: 11, precision: 0, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['valori_acu']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['valori_acu']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['valori_acu']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_valori_acu_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_valori_acu_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['deteri_acu']))
    {
        $this->nm_new_label['deteri_acu'] = "Det. Acumulado";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $deteri_acu = $this->deteri_acu;
   $sStyleHidden_deteri_acu = '';
   if (isset($this->nmgp_cmp_hidden['deteri_acu']) && $this->nmgp_cmp_hidden['deteri_acu'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['deteri_acu']);
       $sStyleHidden_deteri_acu = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_deteri_acu = 'display: none;';
   $sStyleReadInp_deteri_acu = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['deteri_acu']) && $this->nmgp_cmp_readonly['deteri_acu'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['deteri_acu']);
       $sStyleReadLab_deteri_acu = '';
       $sStyleReadInp_deteri_acu = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['deteri_acu']) && $this->nmgp_cmp_hidden['deteri_acu'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="deteri_acu" value="<?php echo $this->form_encode_input($deteri_acu) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_deteri_acu_line" id="hidden_field_data_deteri_acu" style="<?php echo $sStyleHidden_deteri_acu; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_deteri_acu_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_deteri_acu_label"><span id="id_label_deteri_acu"><?php echo $this->nm_new_label['deteri_acu']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["deteri_acu"]) &&  $this->nmgp_cmp_readonly["deteri_acu"] == "on") { 

 ?>
<input type="hidden" name="deteri_acu" value="<?php echo $this->form_encode_input($deteri_acu) . "\">" . $deteri_acu . ""; ?>
<?php } else { ?>
<span id="id_read_on_deteri_acu" class="sc-ui-readonly-deteri_acu css_deteri_acu_line" style="<?php echo $sStyleReadLab_deteri_acu; ?>"><?php echo $this->form_encode_input($this->deteri_acu); ?></span><span id="id_read_off_deteri_acu" style="white-space: nowrap;<?php echo $sStyleReadInp_deteri_acu; ?>">
 <input class="sc-js-input scFormObjectOdd css_deteri_acu_obj" style="" id="id_sc_field_deteri_acu" type=text name="deteri_acu" value="<?php echo $this->form_encode_input($deteri_acu) ?>"
 size=11 alt="{datatype: 'currency', currencySymbol: '<?php echo $this->field_config['deteri_acu']['symbol_mon']; ?>', currencyPosition: '<?php echo ((1 == $this->field_config['deteri_acu']['format_pos'] || 3 == $this->field_config['deteri_acu']['format_pos']) ? 'left' : 'right'); ?>', maxLength: 11, precision: 0, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['deteri_acu']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['deteri_acu']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['deteri_acu']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_deteri_acu_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_deteri_acu_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['valor_neto']))
    {
        $this->nm_new_label['valor_neto'] = "Valor Neto";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $valor_neto = $this->valor_neto;
   $sStyleHidden_valor_neto = '';
   if (isset($this->nmgp_cmp_hidden['valor_neto']) && $this->nmgp_cmp_hidden['valor_neto'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['valor_neto']);
       $sStyleHidden_valor_neto = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_valor_neto = 'display: none;';
   $sStyleReadInp_valor_neto = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['valor_neto']) && $this->nmgp_cmp_readonly['valor_neto'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['valor_neto']);
       $sStyleReadLab_valor_neto = '';
       $sStyleReadInp_valor_neto = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['valor_neto']) && $this->nmgp_cmp_hidden['valor_neto'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="valor_neto" value="<?php echo $this->form_encode_input($valor_neto) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_valor_neto_line" id="hidden_field_data_valor_neto" style="<?php echo $sStyleHidden_valor_neto; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_valor_neto_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_valor_neto_label"><span id="id_label_valor_neto"><?php echo $this->nm_new_label['valor_neto']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["valor_neto"]) &&  $this->nmgp_cmp_readonly["valor_neto"] == "on") { 

 ?>
<input type="hidden" name="valor_neto" value="<?php echo $this->form_encode_input($valor_neto) . "\">" . $valor_neto . ""; ?>
<?php } else { ?>
<span id="id_read_on_valor_neto" class="sc-ui-readonly-valor_neto css_valor_neto_line" style="<?php echo $sStyleReadLab_valor_neto; ?>"><?php echo $this->form_encode_input($this->valor_neto); ?></span><span id="id_read_off_valor_neto" style="white-space: nowrap;<?php echo $sStyleReadInp_valor_neto; ?>">
 <input class="sc-js-input scFormObjectOdd css_valor_neto_obj" style="" id="id_sc_field_valor_neto" type=text name="valor_neto" value="<?php echo $this->form_encode_input($valor_neto) ?>"
 size=11 alt="{datatype: 'currency', currencySymbol: '<?php echo $this->field_config['valor_neto']['symbol_mon']; ?>', currencyPosition: '<?php echo ((1 == $this->field_config['valor_neto']['format_pos'] || 3 == $this->field_config['valor_neto']['format_pos']) ? 'left' : 'right'); ?>', maxLength: 11, precision: 0, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['valor_neto']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['valor_neto']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['valor_neto']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_valor_neto_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_valor_neto_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_valor_neto_dumb = ('' == $sStyleHidden_valor_neto) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_valor_neto_dumb" style="<?php echo $sStyleHidden_valor_neto_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf3\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Valores Tributario<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['depre_acu_tri']))
    {
        $this->nm_new_label['depre_acu_tri'] = "Dep. Acumulada";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $depre_acu_tri = $this->depre_acu_tri;
   $sStyleHidden_depre_acu_tri = '';
   if (isset($this->nmgp_cmp_hidden['depre_acu_tri']) && $this->nmgp_cmp_hidden['depre_acu_tri'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['depre_acu_tri']);
       $sStyleHidden_depre_acu_tri = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_depre_acu_tri = 'display: none;';
   $sStyleReadInp_depre_acu_tri = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['depre_acu_tri']) && $this->nmgp_cmp_readonly['depre_acu_tri'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['depre_acu_tri']);
       $sStyleReadLab_depre_acu_tri = '';
       $sStyleReadInp_depre_acu_tri = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['depre_acu_tri']) && $this->nmgp_cmp_hidden['depre_acu_tri'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="depre_acu_tri" value="<?php echo $this->form_encode_input($depre_acu_tri) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_depre_acu_tri_line" id="hidden_field_data_depre_acu_tri" style="<?php echo $sStyleHidden_depre_acu_tri; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_depre_acu_tri_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_depre_acu_tri_label"><span id="id_label_depre_acu_tri"><?php echo $this->nm_new_label['depre_acu_tri']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["depre_acu_tri"]) &&  $this->nmgp_cmp_readonly["depre_acu_tri"] == "on") { 

 ?>
<input type="hidden" name="depre_acu_tri" value="<?php echo $this->form_encode_input($depre_acu_tri) . "\">" . $depre_acu_tri . ""; ?>
<?php } else { ?>
<span id="id_read_on_depre_acu_tri" class="sc-ui-readonly-depre_acu_tri css_depre_acu_tri_line" style="<?php echo $sStyleReadLab_depre_acu_tri; ?>"><?php echo $this->form_encode_input($this->depre_acu_tri); ?></span><span id="id_read_off_depre_acu_tri" style="white-space: nowrap;<?php echo $sStyleReadInp_depre_acu_tri; ?>">
 <input class="sc-js-input scFormObjectOdd css_depre_acu_tri_obj" style="" id="id_sc_field_depre_acu_tri" type=text name="depre_acu_tri" value="<?php echo $this->form_encode_input($depre_acu_tri) ?>"
 size=11 alt="{datatype: 'currency', currencySymbol: '<?php echo $this->field_config['depre_acu_tri']['symbol_mon']; ?>', currencyPosition: '<?php echo ((1 == $this->field_config['depre_acu_tri']['format_pos'] || 3 == $this->field_config['depre_acu_tri']['format_pos']) ? 'left' : 'right'); ?>', maxLength: 11, precision: 0, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['depre_acu_tri']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['depre_acu_tri']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['depre_acu_tri']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_depre_acu_tri_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_depre_acu_tri_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['valori_acu_tri']))
    {
        $this->nm_new_label['valori_acu_tri'] = "Val. Acumulada";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $valori_acu_tri = $this->valori_acu_tri;
   $sStyleHidden_valori_acu_tri = '';
   if (isset($this->nmgp_cmp_hidden['valori_acu_tri']) && $this->nmgp_cmp_hidden['valori_acu_tri'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['valori_acu_tri']);
       $sStyleHidden_valori_acu_tri = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_valori_acu_tri = 'display: none;';
   $sStyleReadInp_valori_acu_tri = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['valori_acu_tri']) && $this->nmgp_cmp_readonly['valori_acu_tri'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['valori_acu_tri']);
       $sStyleReadLab_valori_acu_tri = '';
       $sStyleReadInp_valori_acu_tri = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['valori_acu_tri']) && $this->nmgp_cmp_hidden['valori_acu_tri'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="valori_acu_tri" value="<?php echo $this->form_encode_input($valori_acu_tri) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_valori_acu_tri_line" id="hidden_field_data_valori_acu_tri" style="<?php echo $sStyleHidden_valori_acu_tri; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_valori_acu_tri_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_valori_acu_tri_label"><span id="id_label_valori_acu_tri"><?php echo $this->nm_new_label['valori_acu_tri']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["valori_acu_tri"]) &&  $this->nmgp_cmp_readonly["valori_acu_tri"] == "on") { 

 ?>
<input type="hidden" name="valori_acu_tri" value="<?php echo $this->form_encode_input($valori_acu_tri) . "\">" . $valori_acu_tri . ""; ?>
<?php } else { ?>
<span id="id_read_on_valori_acu_tri" class="sc-ui-readonly-valori_acu_tri css_valori_acu_tri_line" style="<?php echo $sStyleReadLab_valori_acu_tri; ?>"><?php echo $this->form_encode_input($this->valori_acu_tri); ?></span><span id="id_read_off_valori_acu_tri" style="white-space: nowrap;<?php echo $sStyleReadInp_valori_acu_tri; ?>">
 <input class="sc-js-input scFormObjectOdd css_valori_acu_tri_obj" style="" id="id_sc_field_valori_acu_tri" type=text name="valori_acu_tri" value="<?php echo $this->form_encode_input($valori_acu_tri) ?>"
 size=11 alt="{datatype: 'currency', currencySymbol: '<?php echo $this->field_config['valori_acu_tri']['symbol_mon']; ?>', currencyPosition: '<?php echo ((1 == $this->field_config['valori_acu_tri']['format_pos'] || 3 == $this->field_config['valori_acu_tri']['format_pos']) ? 'left' : 'right'); ?>', maxLength: 11, precision: 0, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['valori_acu_tri']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['valori_acu_tri']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['valori_acu_tri']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_valori_acu_tri_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_valori_acu_tri_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['deteri_acu_tri']))
    {
        $this->nm_new_label['deteri_acu_tri'] = "Det. Acumulado";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $deteri_acu_tri = $this->deteri_acu_tri;
   $sStyleHidden_deteri_acu_tri = '';
   if (isset($this->nmgp_cmp_hidden['deteri_acu_tri']) && $this->nmgp_cmp_hidden['deteri_acu_tri'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['deteri_acu_tri']);
       $sStyleHidden_deteri_acu_tri = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_deteri_acu_tri = 'display: none;';
   $sStyleReadInp_deteri_acu_tri = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['deteri_acu_tri']) && $this->nmgp_cmp_readonly['deteri_acu_tri'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['deteri_acu_tri']);
       $sStyleReadLab_deteri_acu_tri = '';
       $sStyleReadInp_deteri_acu_tri = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['deteri_acu_tri']) && $this->nmgp_cmp_hidden['deteri_acu_tri'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="deteri_acu_tri" value="<?php echo $this->form_encode_input($deteri_acu_tri) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_deteri_acu_tri_line" id="hidden_field_data_deteri_acu_tri" style="<?php echo $sStyleHidden_deteri_acu_tri; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_deteri_acu_tri_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_deteri_acu_tri_label"><span id="id_label_deteri_acu_tri"><?php echo $this->nm_new_label['deteri_acu_tri']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["deteri_acu_tri"]) &&  $this->nmgp_cmp_readonly["deteri_acu_tri"] == "on") { 

 ?>
<input type="hidden" name="deteri_acu_tri" value="<?php echo $this->form_encode_input($deteri_acu_tri) . "\">" . $deteri_acu_tri . ""; ?>
<?php } else { ?>
<span id="id_read_on_deteri_acu_tri" class="sc-ui-readonly-deteri_acu_tri css_deteri_acu_tri_line" style="<?php echo $sStyleReadLab_deteri_acu_tri; ?>"><?php echo $this->form_encode_input($this->deteri_acu_tri); ?></span><span id="id_read_off_deteri_acu_tri" style="white-space: nowrap;<?php echo $sStyleReadInp_deteri_acu_tri; ?>">
 <input class="sc-js-input scFormObjectOdd css_deteri_acu_tri_obj" style="" id="id_sc_field_deteri_acu_tri" type=text name="deteri_acu_tri" value="<?php echo $this->form_encode_input($deteri_acu_tri) ?>"
 size=11 alt="{datatype: 'currency', currencySymbol: '<?php echo $this->field_config['deteri_acu_tri']['symbol_mon']; ?>', currencyPosition: '<?php echo ((1 == $this->field_config['deteri_acu_tri']['format_pos'] || 3 == $this->field_config['deteri_acu_tri']['format_pos']) ? 'left' : 'right'); ?>', maxLength: 11, precision: 0, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['deteri_acu_tri']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['deteri_acu_tri']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['deteri_acu_tri']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_deteri_acu_tri_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_deteri_acu_tri_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['valor_neto_tri']))
    {
        $this->nm_new_label['valor_neto_tri'] = "Valor Neto";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $valor_neto_tri = $this->valor_neto_tri;
   $sStyleHidden_valor_neto_tri = '';
   if (isset($this->nmgp_cmp_hidden['valor_neto_tri']) && $this->nmgp_cmp_hidden['valor_neto_tri'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['valor_neto_tri']);
       $sStyleHidden_valor_neto_tri = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_valor_neto_tri = 'display: none;';
   $sStyleReadInp_valor_neto_tri = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['valor_neto_tri']) && $this->nmgp_cmp_readonly['valor_neto_tri'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['valor_neto_tri']);
       $sStyleReadLab_valor_neto_tri = '';
       $sStyleReadInp_valor_neto_tri = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['valor_neto_tri']) && $this->nmgp_cmp_hidden['valor_neto_tri'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="valor_neto_tri" value="<?php echo $this->form_encode_input($valor_neto_tri) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_valor_neto_tri_line" id="hidden_field_data_valor_neto_tri" style="<?php echo $sStyleHidden_valor_neto_tri; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_valor_neto_tri_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_valor_neto_tri_label"><span id="id_label_valor_neto_tri"><?php echo $this->nm_new_label['valor_neto_tri']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["valor_neto_tri"]) &&  $this->nmgp_cmp_readonly["valor_neto_tri"] == "on") { 

 ?>
<input type="hidden" name="valor_neto_tri" value="<?php echo $this->form_encode_input($valor_neto_tri) . "\">" . $valor_neto_tri . ""; ?>
<?php } else { ?>
<span id="id_read_on_valor_neto_tri" class="sc-ui-readonly-valor_neto_tri css_valor_neto_tri_line" style="<?php echo $sStyleReadLab_valor_neto_tri; ?>"><?php echo $this->form_encode_input($this->valor_neto_tri); ?></span><span id="id_read_off_valor_neto_tri" style="white-space: nowrap;<?php echo $sStyleReadInp_valor_neto_tri; ?>">
 <input class="sc-js-input scFormObjectOdd css_valor_neto_tri_obj" style="" id="id_sc_field_valor_neto_tri" type=text name="valor_neto_tri" value="<?php echo $this->form_encode_input($valor_neto_tri) ?>"
 size=11 alt="{datatype: 'currency', currencySymbol: '<?php echo $this->field_config['valor_neto_tri']['symbol_mon']; ?>', currencyPosition: '<?php echo ((1 == $this->field_config['valor_neto_tri']['format_pos'] || 3 == $this->field_config['valor_neto_tri']['format_pos']) ? 'left' : 'right'); ?>', maxLength: 11, precision: 0, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['valor_neto_tri']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['valor_neto_tri']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['valor_neto_tri']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_valor_neto_tri_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_valor_neto_tri_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_valor_neto_tri_dumb = ('' == $sStyleHidden_valor_neto_tri) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_valor_neto_tri_dumb" style="<?php echo $sStyleHidden_valor_neto_tri_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont">NIIF</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['forence']))
    {
        $this->nm_new_label['forence'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $forence = $this->forence;
   $sStyleHidden_forence = '';
   if (isset($this->nmgp_cmp_hidden['forence']) && $this->nmgp_cmp_hidden['forence'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['forence']);
       $sStyleHidden_forence = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_forence = 'display: none;';
   $sStyleReadInp_forence = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['forence']) && $this->nmgp_cmp_readonly['forence'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['forence']);
       $sStyleReadLab_forence = '';
       $sStyleReadInp_forence = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['forence']) && $this->nmgp_cmp_hidden['forence'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="forence" value="<?php echo $this->form_encode_input($forence) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_forence_line" id="hidden_field_data_forence" style="<?php echo $sStyleHidden_forence; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_forence_line" style="vertical-align: top;padding: 0px">
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_forence'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_forence'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_niif_mob_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_forence'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_niif_mob_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_niif_mob_script_case_init'] ]['form_activo_fijo_niif_mob']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_niif_mob_script_case_init'] ]['form_activo_fijo_niif_mob']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_niif_mob_script_case_init'] ]['form_activo_fijo_niif_mob']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_niif_mob_script_case_init'] ]['form_activo_fijo_niif_mob']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_niif_mob_script_case_init'] ]['form_activo_fijo_niif_mob']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_niif_mob_script_case_init'] ]['form_activo_fijo_niif_mob']['embutida_liga_form_update'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_niif_mob_script_case_init'] ]['form_activo_fijo_niif_mob']['embutida_liga_form_delete'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_niif_mob_script_case_init'] ]['form_activo_fijo_niif_mob']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_niif_mob_script_case_init'] ]['form_activo_fijo_niif_mob']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_niif_mob_script_case_init'] ]['form_activo_fijo_niif_mob']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_niif_mob_script_case_init'] ]['form_activo_fijo_niif_mob']['embutida_liga_qtd_reg'] = '10';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_niif_mob_script_case_init'] ]['form_activo_fijo_niif_mob']['embutida_liga_tp_pag'] = 'parcial';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_niif_mob_script_case_init'] ]['form_activo_fijo_niif_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinN*scoutNM_btn_delete*scinN*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_niif_mob_script_case_init'] ]['form_activo_fijo_niif_mob']['foreign_key']['id_activo'] = $this->nmgp_dados_form['id'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_niif_mob_script_case_init'] ]['form_activo_fijo_niif_mob']['where_filter'] = "id_activo = " . $this->nmgp_dados_form['id'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_niif_mob_script_case_init'] ]['form_activo_fijo_niif_mob']['where_detal']  = "id_activo = " . $this->nmgp_dados_form['id'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_niif_mob_script_case_init'] ]['form_activo_fijo_mob']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_niif_mob_script_case_init'] ]['form_activo_fijo_niif_mob']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'form_activo_fijo_mob_empty.htm' : $this->Ini->link_form_activo_fijo_niif_mob_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_session=' . session_id() . '&script_case_detail=Y&sc_ifr_height=400';
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_niif_mob_script_case_init'] ]['form_activo_fijo_niif_mob'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_niif_mob_script_case_init'] ]['form_activo_fijo_niif'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_forence']) && 'nmsc_iframe_liga_form_activo_fijo_niif_mob' != $this->Ini->sc_lig_target['C_@scinf_forence'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_forence'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_niif_mob_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_forence'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_form_activo_fijo_niif_mob"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="400" width="100%" name="nmsc_iframe_liga_form_activo_fijo_niif_mob"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_forence_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_forence_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_forence_dumb = ('' == $sStyleHidden_forence) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_forence_dumb" style="<?php echo $sStyleHidden_forence_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont">Tributario</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['tributario']))
    {
        $this->nm_new_label['tributario'] = "tributario";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tributario = $this->tributario;
   $sStyleHidden_tributario = '';
   if (isset($this->nmgp_cmp_hidden['tributario']) && $this->nmgp_cmp_hidden['tributario'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tributario']);
       $sStyleHidden_tributario = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tributario = 'display: none;';
   $sStyleReadInp_tributario = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tributario']) && $this->nmgp_cmp_readonly['tributario'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tributario']);
       $sStyleReadLab_tributario = '';
       $sStyleReadInp_tributario = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tributario']) && $this->nmgp_cmp_hidden['tributario'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="tributario" value="<?php echo $this->form_encode_input($tributario) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tributario_line" id="hidden_field_data_tributario" style="<?php echo $sStyleHidden_tributario; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_tributario_line" style="vertical-align: top;padding: 0px">
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_tributario'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_tributario'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_tributario_mob_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_tributario'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_tributario_mob_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_tributario_mob_script_case_init'] ]['form_activo_fijo_tributario_mob']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_tributario_mob_script_case_init'] ]['form_activo_fijo_tributario_mob']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_tributario_mob_script_case_init'] ]['form_activo_fijo_tributario_mob']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_tributario_mob_script_case_init'] ]['form_activo_fijo_tributario_mob']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_tributario_mob_script_case_init'] ]['form_activo_fijo_tributario_mob']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_tributario_mob_script_case_init'] ]['form_activo_fijo_tributario_mob']['embutida_liga_form_update'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_tributario_mob_script_case_init'] ]['form_activo_fijo_tributario_mob']['embutida_liga_form_delete'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_tributario_mob_script_case_init'] ]['form_activo_fijo_tributario_mob']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_tributario_mob_script_case_init'] ]['form_activo_fijo_tributario_mob']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_tributario_mob_script_case_init'] ]['form_activo_fijo_tributario_mob']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_tributario_mob_script_case_init'] ]['form_activo_fijo_tributario_mob']['embutida_liga_qtd_reg'] = '10';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_tributario_mob_script_case_init'] ]['form_activo_fijo_tributario_mob']['embutida_liga_tp_pag'] = 'parcial';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_tributario_mob_script_case_init'] ]['form_activo_fijo_tributario_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinN*scoutNM_btn_delete*scinN*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_tributario_mob_script_case_init'] ]['form_activo_fijo_tributario_mob']['foreign_key']['id_activo'] = $this->nmgp_dados_form['id'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_tributario_mob_script_case_init'] ]['form_activo_fijo_tributario_mob']['where_filter'] = "id_activo = " . $this->nmgp_dados_form['id'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_tributario_mob_script_case_init'] ]['form_activo_fijo_tributario_mob']['where_detal']  = "id_activo = " . $this->nmgp_dados_form['id'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_tributario_mob_script_case_init'] ]['form_activo_fijo_mob']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_tributario_mob_script_case_init'] ]['form_activo_fijo_tributario_mob']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'form_activo_fijo_mob_empty.htm' : $this->Ini->link_form_activo_fijo_tributario_mob_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_session=' . session_id() . '&script_case_detail=Y&sc_ifr_height=400';
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_tributario_mob_script_case_init'] ]['form_activo_fijo_tributario_mob'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_tributario_mob_script_case_init'] ]['form_activo_fijo_tributario'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_tributario']) && 'nmsc_iframe_liga_form_activo_fijo_tributario_mob' != $this->Ini->sc_lig_target['C_@scinf_tributario'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_tributario'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_tributario_mob_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_tributario'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_form_activo_fijo_tributario_mob"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="400" width="100%" name="nmsc_iframe_liga_form_activo_fijo_tributario_mob"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tributario_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tributario_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_tributario_dumb = ('' == $sStyleHidden_tributario) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_tributario_dumb" style="<?php echo $sStyleHidden_tributario_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_6"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_6"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_6" class="scFormTable" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">Responsables</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['resp']))
    {
        $this->nm_new_label['resp'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $resp = $this->resp;
   $sStyleHidden_resp = '';
   if (isset($this->nmgp_cmp_hidden['resp']) && $this->nmgp_cmp_hidden['resp'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['resp']);
       $sStyleHidden_resp = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_resp = 'display: none;';
   $sStyleReadInp_resp = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['resp']) && $this->nmgp_cmp_readonly['resp'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['resp']);
       $sStyleReadLab_resp = '';
       $sStyleReadInp_resp = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['resp']) && $this->nmgp_cmp_hidden['resp'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="resp" value="<?php echo $this->form_encode_input($resp) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_resp_line" id="hidden_field_data_resp" style="<?php echo $sStyleHidden_resp; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_resp_line" style="vertical-align: top;padding: 0px">
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_resp'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_resp'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_responsable_mob_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_resp'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_responsable_mob_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_responsable_mob_script_case_init'] ]['form_activo_fijo_responsable_mob']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_responsable_mob_script_case_init'] ]['form_activo_fijo_responsable_mob']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_responsable_mob_script_case_init'] ]['form_activo_fijo_responsable_mob']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_responsable_mob_script_case_init'] ]['form_activo_fijo_responsable_mob']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_responsable_mob_script_case_init'] ]['form_activo_fijo_responsable_mob']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_responsable_mob_script_case_init'] ]['form_activo_fijo_responsable_mob']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_responsable_mob_script_case_init'] ]['form_activo_fijo_responsable_mob']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_responsable_mob_script_case_init'] ]['form_activo_fijo_responsable_mob']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_responsable_mob_script_case_init'] ]['form_activo_fijo_responsable_mob']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_responsable_mob_script_case_init'] ]['form_activo_fijo_responsable_mob']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_responsable_mob_script_case_init'] ]['form_activo_fijo_responsable_mob']['embutida_liga_qtd_reg'] = '10';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_responsable_mob_script_case_init'] ]['form_activo_fijo_responsable_mob']['embutida_liga_tp_pag'] = 'parcial';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_responsable_mob_script_case_init'] ]['form_activo_fijo_responsable_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_responsable_mob_script_case_init'] ]['form_activo_fijo_responsable_mob']['foreign_key']['id_act'] = $this->nmgp_dados_form['id'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_responsable_mob_script_case_init'] ]['form_activo_fijo_responsable_mob']['where_filter'] = "id_act = " . $this->nmgp_dados_form['id'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_responsable_mob_script_case_init'] ]['form_activo_fijo_responsable_mob']['where_detal']  = "id_act = " . $this->nmgp_dados_form['id'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_responsable_mob_script_case_init'] ]['form_activo_fijo_mob']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_responsable_mob_script_case_init'] ]['form_activo_fijo_responsable_mob']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'form_activo_fijo_mob_empty.htm' : $this->Ini->link_form_activo_fijo_responsable_mob_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_session=' . session_id() . '&script_case_detail=Y&sc_ifr_height=400';
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_responsable_mob_script_case_init'] ]['form_activo_fijo_responsable_mob'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_responsable_mob_script_case_init'] ]['form_activo_fijo_responsable'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_resp']) && 'nmsc_iframe_liga_form_activo_fijo_responsable_mob' != $this->Ini->sc_lig_target['C_@scinf_resp'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_resp'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_responsable_mob_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_resp'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_form_activo_fijo_responsable_mob"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="400" width="100%" name="nmsc_iframe_liga_form_activo_fijo_responsable_mob"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_resp_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_resp_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_resp_dumb = ('' == $sStyleHidden_resp) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_resp_dumb" style="<?php echo $sStyleHidden_resp_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_7"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_7"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_7" class="scFormTable" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">Activos Hijos</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['hijos']))
    {
        $this->nm_new_label['hijos'] = "hijos";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $hijos = $this->hijos;
   $sStyleHidden_hijos = '';
   if (isset($this->nmgp_cmp_hidden['hijos']) && $this->nmgp_cmp_hidden['hijos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['hijos']);
       $sStyleHidden_hijos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_hijos = 'display: none;';
   $sStyleReadInp_hijos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['hijos']) && $this->nmgp_cmp_readonly['hijos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['hijos']);
       $sStyleReadLab_hijos = '';
       $sStyleReadInp_hijos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['hijos']) && $this->nmgp_cmp_hidden['hijos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="hijos" value="<?php echo $this->form_encode_input($hijos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_hijos_line" id="hidden_field_data_hijos" style="<?php echo $sStyleHidden_hijos; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_hijos_line" style="vertical-align: top;padding: 0px">
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_hijos'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_hijos'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_hijo_mob_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_hijos'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_hijo_mob_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_hijo_mob_script_case_init'] ]['form_activo_fijo_hijo_mob']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_hijo_mob_script_case_init'] ]['form_activo_fijo_hijo_mob']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_hijo_mob_script_case_init'] ]['form_activo_fijo_hijo_mob']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_hijo_mob_script_case_init'] ]['form_activo_fijo_hijo_mob']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_hijo_mob_script_case_init'] ]['form_activo_fijo_hijo_mob']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_hijo_mob_script_case_init'] ]['form_activo_fijo_hijo_mob']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_hijo_mob_script_case_init'] ]['form_activo_fijo_hijo_mob']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_hijo_mob_script_case_init'] ]['form_activo_fijo_hijo_mob']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_hijo_mob_script_case_init'] ]['form_activo_fijo_hijo_mob']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_hijo_mob_script_case_init'] ]['form_activo_fijo_hijo_mob']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_hijo_mob_script_case_init'] ]['form_activo_fijo_hijo_mob']['embutida_liga_qtd_reg'] = '';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_hijo_mob_script_case_init'] ]['form_activo_fijo_hijo_mob']['embutida_liga_tp_pag'] = 'total';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_hijo_mob_script_case_init'] ]['form_activo_fijo_hijo_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_hijo_mob_script_case_init'] ]['form_activo_fijo_hijo_mob']['foreign_key']['id_activo'] = $this->nmgp_dados_form['id'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_hijo_mob_script_case_init'] ]['form_activo_fijo_hijo_mob']['where_filter'] = "id_activo = " . $this->nmgp_dados_form['id'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_hijo_mob_script_case_init'] ]['form_activo_fijo_hijo_mob']['where_detal']  = "id_activo = " . $this->nmgp_dados_form['id'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_hijo_mob_script_case_init'] ]['form_activo_fijo_mob']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_hijo_mob_script_case_init'] ]['form_activo_fijo_hijo_mob']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'form_activo_fijo_mob_empty.htm' : $this->Ini->link_form_activo_fijo_hijo_mob_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_session=' . session_id() . '&script_case_detail=Y&sc_ifr_height=400';
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_hijo_mob_script_case_init'] ]['form_activo_fijo_hijo_mob'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_hijo_mob_script_case_init'] ]['form_activo_fijo_hijo'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_hijos']) && 'nmsc_iframe_liga_form_activo_fijo_hijo_mob' != $this->Ini->sc_lig_target['C_@scinf_hijos'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_hijos'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_hijo_mob_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_hijos'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_form_activo_fijo_hijo_mob"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="400" width="100%" name="nmsc_iframe_liga_form_activo_fijo_hijo_mob"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_hijos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_hijos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>
<?php
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['id']))
           {
               $this->nmgp_cmp_readonly['id'] = 'on';
           }
?>


   <?php
    if (!isset($this->nm_new_label['estado']))
    {
        $this->nm_new_label['estado'] = "Estado";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $estado = $this->estado;
   if (!isset($this->nmgp_cmp_hidden['estado']))
   {
       $this->nmgp_cmp_hidden['estado'] = 'off';
   }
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
<?php if (isset($this->nmgp_cmp_hidden['estado']) && $this->nmgp_cmp_hidden['estado'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="estado" value="<?php echo $this->form_encode_input($estado) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_estado_line" id="hidden_field_data_estado" style="<?php echo $sStyleHidden_estado; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_estado_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["estado"]) &&  $this->nmgp_cmp_readonly["estado"] == "on") { 

 ?>
<input type="hidden" name="estado" value="<?php echo $this->form_encode_input($estado) . "\">" . $estado . ""; ?>
<?php } else { ?>
<span id="id_read_on_estado" class="sc-ui-readonly-estado css_estado_line" style="<?php echo $sStyleReadLab_estado; ?>"><?php echo $this->form_encode_input($this->estado); ?></span><span id="id_read_off_estado" style="white-space: nowrap;<?php echo $sStyleReadInp_estado; ?>">
 <input class="sc-js-input scFormObjectOdd css_estado_obj" style="" id="id_sc_field_estado" type=text name="estado" value="<?php echo $this->form_encode_input($estado) ?>"
 size=3 alt="{datatype: 'integer', maxLength: 3, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['estado']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['estado']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_estado_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_estado_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['id']))
    {
        $this->nm_new_label['id'] = "Id";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $id = $this->id;
   $sStyleHidden_id = '';
   if (isset($this->nmgp_cmp_hidden['id']) && $this->nmgp_cmp_hidden['id'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['id']);
       $sStyleHidden_id = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_id = 'display: none;';
   $sStyleReadInp_id = '';
   if (/*($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir") || */(isset($this->nmgp_cmp_readonly["id"]) &&  $this->nmgp_cmp_readonly["id"] == "on"))
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['id']);
       $sStyleReadLab_id = '';
       $sStyleReadInp_id = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['id']) && $this->nmgp_cmp_hidden['id'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="id" value="<?php echo $this->form_encode_input($id) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php if ((isset($this->Embutida_form) && $this->Embutida_form) || ($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir")) { ?>

    <TD class="scFormDataOdd css_id_line" id="hidden_field_data_id" style="<?php echo $sStyleHidden_id; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_id_line" style="vertical-align: top;padding: 0px"><span id="id_read_on_id" class="css_id_line" style="<?php echo $sStyleReadLab_id; ?>"><?php echo $this->form_encode_input($this->id); ?></span><span id="id_read_off_id" style="<?php echo $sStyleReadInp_id; ?>"><input type="hidden" name="id" value="<?php echo $this->form_encode_input($id) . "\">"?><span id="id_ajax_label_id"><?php echo nl2br($id); ?></span>
</span></span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_id_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_id_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }
      else
      {
         $sc_hidden_no--;
      }
?>
<?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_id_dumb = ('' == $sStyleHidden_id) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_id_dumb" style="<?php echo $sStyleHidden_id_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_8"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_8"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_8" class="scFormTable" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">Depreciaciones</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['histo']))
    {
        $this->nm_new_label['histo'] = "NIIF";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $histo = $this->histo;
   $sStyleHidden_histo = '';
   if (isset($this->nmgp_cmp_hidden['histo']) && $this->nmgp_cmp_hidden['histo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['histo']);
       $sStyleHidden_histo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_histo = 'display: none;';
   $sStyleReadInp_histo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['histo']) && $this->nmgp_cmp_readonly['histo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['histo']);
       $sStyleReadLab_histo = '';
       $sStyleReadInp_histo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['histo']) && $this->nmgp_cmp_hidden['histo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="histo" value="<?php echo $this->form_encode_input($histo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_histo_line" id="hidden_field_data_histo" style="<?php echo $sStyleHidden_histo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_histo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_histo_label"><span id="id_label_histo"><?php echo $this->nm_new_label['histo']; ?></span></span><br>
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_histo'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_histo'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_mob_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_histo'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_mob_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_mob_script_case_init'] ]['form_activo_histo_depre_mob']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_mob_script_case_init'] ]['form_activo_histo_depre_mob']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_mob_script_case_init'] ]['form_activo_histo_depre_mob']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_mob_script_case_init'] ]['form_activo_histo_depre_mob']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_mob_script_case_init'] ]['form_activo_histo_depre_mob']['embutida_liga_form_insert'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_mob_script_case_init'] ]['form_activo_histo_depre_mob']['embutida_liga_form_update'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_mob_script_case_init'] ]['form_activo_histo_depre_mob']['embutida_liga_form_delete'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_mob_script_case_init'] ]['form_activo_histo_depre_mob']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_mob_script_case_init'] ]['form_activo_histo_depre_mob']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_mob_script_case_init'] ]['form_activo_histo_depre_mob']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_mob_script_case_init'] ]['form_activo_histo_depre_mob']['embutida_liga_qtd_reg'] = '10';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_mob_script_case_init'] ]['form_activo_histo_depre_mob']['embutida_liga_tp_pag'] = 'parcial';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_mob_script_case_init'] ]['form_activo_histo_depre_mob']['embutida_parms'] = "NM_btn_insert*scinN*scoutNM_btn_update*scinN*scoutNM_btn_delete*scinN*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_mob_script_case_init'] ]['form_activo_histo_depre_mob']['foreign_key']['id_act'] = $this->nmgp_dados_form['id'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_mob_script_case_init'] ]['form_activo_histo_depre_mob']['where_filter'] = "id_act = " . $this->nmgp_dados_form['id'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_mob_script_case_init'] ]['form_activo_histo_depre_mob']['where_detal']  = "id_act = " . $this->nmgp_dados_form['id'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_mob_script_case_init'] ]['form_activo_fijo_mob']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_mob_script_case_init'] ]['form_activo_histo_depre_mob']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'form_activo_fijo_mob_empty.htm' : $this->Ini->link_form_activo_histo_depre_mob_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_session=' . session_id() . '&script_case_detail=Y&sc_ifr_height=400';
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_mob_script_case_init'] ]['form_activo_histo_depre_mob'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_mob_script_case_init'] ]['form_activo_histo_depre'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_histo']) && 'nmsc_iframe_liga_form_activo_histo_depre_mob' != $this->Ini->sc_lig_target['C_@scinf_histo'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_histo'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_mob_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_histo'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_form_activo_histo_depre_mob"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="400" width="100%" name="nmsc_iframe_liga_form_activo_histo_depre_mob"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_histo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_histo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['histo2']))
    {
        $this->nm_new_label['histo2'] = "Tributario";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $histo2 = $this->histo2;
   $sStyleHidden_histo2 = '';
   if (isset($this->nmgp_cmp_hidden['histo2']) && $this->nmgp_cmp_hidden['histo2'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['histo2']);
       $sStyleHidden_histo2 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_histo2 = 'display: none;';
   $sStyleReadInp_histo2 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['histo2']) && $this->nmgp_cmp_readonly['histo2'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['histo2']);
       $sStyleReadLab_histo2 = '';
       $sStyleReadInp_histo2 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['histo2']) && $this->nmgp_cmp_hidden['histo2'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="histo2" value="<?php echo $this->form_encode_input($histo2) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_histo2_line" id="hidden_field_data_histo2" style="<?php echo $sStyleHidden_histo2; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_histo2_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_histo2_label"><span id="id_label_histo2"><?php echo $this->nm_new_label['histo2']; ?></span></span><br>
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_histo2'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_histo2'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_tri_mob_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_histo2'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_tri_mob_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_tri_mob_script_case_init'] ]['form_activo_histo_depre_tri_mob']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_tri_mob_script_case_init'] ]['form_activo_histo_depre_tri_mob']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_tri_mob_script_case_init'] ]['form_activo_histo_depre_tri_mob']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_tri_mob_script_case_init'] ]['form_activo_histo_depre_tri_mob']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_tri_mob_script_case_init'] ]['form_activo_histo_depre_tri_mob']['embutida_liga_form_insert'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_tri_mob_script_case_init'] ]['form_activo_histo_depre_tri_mob']['embutida_liga_form_update'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_tri_mob_script_case_init'] ]['form_activo_histo_depre_tri_mob']['embutida_liga_form_delete'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_tri_mob_script_case_init'] ]['form_activo_histo_depre_tri_mob']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_tri_mob_script_case_init'] ]['form_activo_histo_depre_tri_mob']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_tri_mob_script_case_init'] ]['form_activo_histo_depre_tri_mob']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_tri_mob_script_case_init'] ]['form_activo_histo_depre_tri_mob']['embutida_liga_qtd_reg'] = '10';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_tri_mob_script_case_init'] ]['form_activo_histo_depre_tri_mob']['embutida_liga_tp_pag'] = 'parcial';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_tri_mob_script_case_init'] ]['form_activo_histo_depre_tri_mob']['embutida_parms'] = "NM_btn_insert*scinN*scoutNM_btn_update*scinN*scoutNM_btn_delete*scinN*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_tri_mob_script_case_init'] ]['form_activo_histo_depre_tri_mob']['foreign_key']['id_act'] = $this->nmgp_dados_form['id'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_tri_mob_script_case_init'] ]['form_activo_histo_depre_tri_mob']['where_filter'] = "id_act = " . $this->nmgp_dados_form['id'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_tri_mob_script_case_init'] ]['form_activo_histo_depre_tri_mob']['where_detal']  = "id_act = " . $this->nmgp_dados_form['id'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_tri_mob_script_case_init'] ]['form_activo_fijo_mob']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_tri_mob_script_case_init'] ]['form_activo_histo_depre_tri_mob']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'form_activo_fijo_mob_empty.htm' : $this->Ini->link_form_activo_histo_depre_tri_mob_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_session=' . session_id() . '&script_case_detail=Y&sc_ifr_height=400';
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_tri_mob_script_case_init'] ]['form_activo_histo_depre_tri_mob'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_tri_mob_script_case_init'] ]['form_activo_histo_depre_tri'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_histo2']) && 'nmsc_iframe_liga_form_activo_histo_depre_tri_mob' != $this->Ini->sc_lig_target['C_@scinf_histo2'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_histo2'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_tri_mob_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_histo2'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_form_activo_histo_depre_tri_mob"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="400" width="100%" name="nmsc_iframe_liga_form_activo_histo_depre_tri_mob"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_histo2_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_histo2_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } ?>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['run_iframe'] != "R")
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['run_iframe'] != "R")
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
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['run_iframe'] != "F") { if ('parcial' == $this->form_paginacao) {?><script>summary_atualiza(<?php echo ($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['reg_start'] + 1). ", " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['reg_qtd'] . ", " . ($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['total'] + 1)?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['run_iframe'] != "F") { if ('total' == $this->form_paginacao) {?><script>summary_atualiza(1, <?php echo $this->sc_max_reg . ", " . $this->sc_max_reg?>);</script><?php }} ?>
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
  $nm_sc_blocos_da_pag = array(0,1,2,3,4,5,6,7,8);

  foreach ($this->Ini->nm_hidden_blocos as $bloco => $hidden)
  {
      if ($hidden == "off" && in_array($bloco, $nm_sc_blocos_da_pag))
      {
          echo "document.getElementById('hidden_bloco_" . $bloco . "').style.visibility = 'hidden';";
          if (isset($nm_sc_blocos_aba[$bloco]))
          {
               echo "document.getElementById('id_tabs_" . $nm_sc_blocos_aba[$bloco] . "_" . $bloco . "').style.display = 'none';";
          }
      }
  }
?>
$(window).bind("load", function() {
<?php
  $nm_sc_blocos_da_pag = array(0,1,2,3,4,5,6,7,8);

  foreach ($this->Ini->nm_hidden_blocos as $bloco => $hidden)
  {
      if ($hidden == "off" && in_array($bloco, $nm_sc_blocos_da_pag))
      {
          echo "document.getElementById('hidden_bloco_" . $bloco . "').style.display = 'none';";
          echo "document.getElementById('hidden_bloco_" . $bloco . "').style.visibility = '';";
      }
  }
?>
});
</script> 
<script>
<?php
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("form_activo_fijo_mob");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("form_activo_fijo_mob");
 parent.scAjaxDetailHeight("form_activo_fijo_mob", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("form_activo_fijo_mob", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("form_activo_fijo_mob", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['sc_modal'])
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
