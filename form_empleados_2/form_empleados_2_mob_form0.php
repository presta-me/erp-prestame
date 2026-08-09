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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("Agregar empleado"); } else { echo strip_tags("Actualizar empleado"); } ?></TITLE>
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>form_empleados_2/form_empleados_2_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("form_empleados_2_mob_sajax_js.php");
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
     if (F_name == "presentacion")
     {
        $('input[name="presentacion"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="presentacion"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="presentacion"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "id_empleado")
     {
        $('input[name="id_empleado"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="id_empleado"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="id_empleado"]').removeClass("scFormInputDisabled");
        }
     }
  }
 } // nm_field_disabled
<?php

include_once('form_empleados_2_mob_jquery.php');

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

  $("#hidden_bloco_1,#hidden_bloco_3,#hidden_bloco_4,#hidden_bloco_6").each(function() {
   $(this.rows[0]).bind("click", {block: this}, toggleBlock)
                  .mouseover(function() { $(this).css("cursor", "pointer"); })
                  .mouseout(function() { $(this).css("cursor", ""); });
  });

  sc_form_onload();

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
    "hidden_bloco_1": true,
    "hidden_bloco_3": true,
    "hidden_bloco_4": true,
    "hidden_bloco_6": true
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
    if ("hidden_bloco_7" == block_id) {
      scAjaxDetailHeight("form_empleados_capacitacion", $($("#nmsc_iframe_liga_form_empleados_capacitacion")[0].contentWindow.document).innerHeight());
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


  $(".sc-ui-autocomp-lugarnac", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "lugarnac" != sId ? sId.substr(8) : "";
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
     url: "form_empleados_2_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_parms: "NM_ajax_opcao?#?autocomp_lugarnac",
      script_case_init: document.F2.script_case_init.value
     },
     success: function (data) {
      response(data);
     }
    });
   },
   focus: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'lugarnac' != sId ? sId.substr(8) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'lugarnac' != sId ? sId.substr(8) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   }
  });

  $(".sc-ui-autocomp-immediate_boss", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "immediate_boss" != sId ? sId.substr(14) : "";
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
     url: "form_empleados_2_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_parms: "NM_ajax_opcao?#?autocomp_immediate_boss",
      script_case_init: document.F2.script_case_init.value
     },
     success: function (data) {
      response(data);
     }
    });
   },
   focus: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'immediate_boss' != sId ? sId.substr(14) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'immediate_boss' != sId ? sId.substr(14) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   }
  });
}
</script>
</HEAD>
<?php
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['recarga'];
}
?>
<body class="scFormPage" style="<?php echo $str_iframe_body; ?>">
<?php

if (isset($_SESSION['scriptcase']['form_empleados_2']['error_buffer']) && '' != $_SESSION['scriptcase']['form_empleados_2']['error_buffer'])
{
    echo $_SESSION['scriptcase']['form_empleados_2']['error_buffer'];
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
 include_once("form_empleados_2_mob_js0.php");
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
               action="form_empleados_2_mob.php" 
               target="_self">
<input type="hidden" name="nmgp_url_saida" value="">
<?php
if ('novo' == $this->nmgp_opcao || 'incluir' == $this->nmgp_opcao)
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['insert_validation'] = md5(time() . rand(1, 99999));
?>
<input type="hidden" name="nmgp_ins_valid" value="<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['insert_validation']; ?>">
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
<input type="hidden" name="id_t" value="<?php  echo $this->form_encode_input($this->id_t) ?>">
<input type="hidden" name="foto_salva" value="<?php  echo $this->form_encode_input($this->foto) ?>">
<input type="hidden" name="firma_digital_salva" value="<?php  echo $this->form_encode_input($this->firma_digital) ?>">
<input type="hidden" name="_sc_force_mobile" id="sc-id-mobile-control" value="" />
<?php
$_SESSION['scriptcase']['error_span_title']['form_empleados_2_mob'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['form_empleados_2_mob'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['dashboard_info']['maximized']))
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
        	<td id="lin1_col1" class="scFormHeaderFont"><span><?php if ($this->nmgp_opcao == "novo") { echo "Agregar empleado"; } else { echo "Actualizar empleado"; } ?></span></td>
            <td id="lin1_col2" class="scFormHeaderFont"><span><span id="head_mark_presentacion_0"><?php echo $this->presentacion ?></span></span></td>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['run_iframe'] != "R")
{
    $NM_btn = false;
      if ($this->nmgp_botoes['qsearch'] == "on" && $opcao_botoes != "novo")
      {
          $OPC_cmp = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['fast_search'][0] : "";
          $OPC_arg = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['fast_search'][1] : "";
          $OPC_dat = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['fast_search'][2] : "";
?> 
           <script type="text/javascript">var change_fast_t = "";</script>
          <select class="scFormToolbarInput" style="vertical-align: middle;" name="nmgp_fast_search_t" onChange="change_fast_t = 'CH';">
<?php 
          $SC_Label_atu['id_empleado'] = (isset($this->nm_new_label['id_empleado'])) ? $this->nm_new_label['id_empleado'] : 'Número'; 
          foreach ($SC_Label_atu as $CMP => $LABEL)
          {
              $OPC_sel = ($CMP == $OPC_cmp) ? " selected" : "";
              echo "           <option value='" . $CMP . "'" . $OPC_sel . ">" . $LABEL . "</option>";
          }
?> 
          </select>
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
<?php echo nmButtonOutput($this->arr_buttons, "bnovo", "nm_move ('novo');", "nm_move ('novo');", "sc_b_new_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-27", "", "group_2_t");?>
  </div>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!$this->Embutida_call || $this->sc_evento == "novo" || $this->sc_evento == "insert" || $this->sc_evento == "incluir")) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on") ? '' : 'display: none;';
?>
         <div class="scBtnGrpText scBtnGrpClick"  style="<?php echo $sCondStyle; ?>" id="gbl_sc_b_ins_t">
<?php echo nmButtonOutput($this->arr_buttons, "bincluir", "nm_atualiza ('incluir');", "nm_atualiza ('incluir');", "sc_b_ins_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-28", "", "group_2_t");?>
  </div>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!$this->Embutida_call || $this->sc_evento == "novo" || $this->sc_evento == "insert" || $this->sc_evento == "incluir")) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on" && $this->nmgp_botoes['cancel'] == "on") && ($this->nm_flag_saida_novo != "S" || $this->nmgp_botoes['exit'] != "on") ? '' : 'display: none;';
?>
         <div class="scBtnGrpText scBtnGrpClick"  style="<?php echo $sCondStyle; ?>" id="gbl_sc_b_sai_t">
<?php echo nmButtonOutput($this->arr_buttons, "bcancelar", "" . $this->NM_cancel_insert_new . " document.F5.submit();", "" . $this->NM_cancel_insert_new . " document.F5.submit();", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-29", "", "group_2_t");?>
  </div>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['update'] == "on") ? '' : 'display: none;';
?>
         <div class="scBtnGrpText scBtnGrpClick"  style="<?php echo $sCondStyle; ?>" id="gbl_sc_b_upd_t">
<?php echo nmButtonOutput($this->arr_buttons, "balterar", "nm_atualiza ('alterar');", "nm_atualiza ('alterar');", "sc_b_upd_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-30", "", "group_2_t");?>
  </div>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['delete'] == "on") ? '' : 'display: none;';
?>
         <div class="scBtnGrpText scBtnGrpClick"  style="<?php echo $sCondStyle; ?>" id="gbl_sc_b_del_t">
<?php echo nmButtonOutput($this->arr_buttons, "bexcluir", "nm_atualiza ('excluir');", "nm_atualiza ('excluir');", "sc_b_del_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-31", "", "group_2_t");?>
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
<?php echo nmButtonOutput($this->arr_buttons, "bcopy", "nm_move ('clone');", "nm_move ('clone');", "sc_b_clone_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-33", "", "group_2_t");?>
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
    if (($opcao_botoes == "novo") && (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && ($nm_apl_dependente != 1 || $this->nm_Start_new) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['run_iframe'] != "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = (($this->nm_flag_saida_novo == "S" || ($this->nm_Start_new && !$this->aba_iframe)) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "document.F5.action='" . $nm_url_saida. "'; document.F5.submit();", "document.F5.action='" . $nm_url_saida. "'; document.F5.submit();", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-34", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['run_iframe'] == "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = ($this->nm_flag_saida_novo == "S" && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "document.F5.action='" . $nm_url_saida. "'; document.F5.submit();", "document.F5.action='" . $nm_url_saida. "'; document.F5.submit();", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-35", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-36", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-37", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-38", "", "");?>
 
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['empty_filter'] = true;
       }
  }
  else
  {
?>
<script type="text/javascript">
var pag_ativa = "form_empleados_2_mob_form0";
</script>
<ul class="scTabLine">
<?php
    $this->tabCssClass = array(
        'form_empleados_2_mob_form0' => array(
            'title' => "Info. General",
            'class' => $nmgp_num_form == "form_empleados_2_mob_form0" ? "scTabActive" : "scTabInactive",
        ),
        'form_empleados_2_mob_form1' => array(
            'title' => "Info. Administrativa",
            'class' => $nmgp_num_form == "form_empleados_2_mob_form1" ? "scTabActive" : "scTabInactive",
        ),
        'form_empleados_2_mob_form2' => array(
            'title' => "Adicionales",
            'class' => $nmgp_num_form == "form_empleados_2_mob_form2" ? "scTabActive" : "scTabInactive",
        ),
        'form_empleados_2_mob_form3' => array(
            'title' => "Capacitación",
            'class' => $nmgp_num_form == "form_empleados_2_mob_form3" ? "scTabActive" : "scTabInactive",
        ),
    );
        if (!empty($this->Ini->nm_hidden_pages)) {
                foreach ($this->Ini->nm_hidden_pages as $pageName => $pageStatus) {
                        if ('Info. General' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_empleados_2_mob_form0']['class'] = 'scTabInactive';
                        }
                        if ('Info. Administrativa' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_empleados_2_mob_form1']['class'] = 'scTabInactive';
                        }
                        if ('Adicionales' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_empleados_2_mob_form2']['class'] = 'scTabInactive';
                        }
                        if ('Capacitación' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_empleados_2_mob_form3']['class'] = 'scTabInactive';
                        }
                }
                $displayingPage = false;
                foreach ($this->tabCssClass as $pageInfo) {
                        if ('scTabActive' == $pageInfo['class']) {
                                $displayingPage = true;
                                break;
                        }
                }
                if (!$displayingPage) {
                        foreach ($this->tabCssClass as $pageForm => $pageInfo) {
                                if (!isset($this->Ini->nm_hidden_pages[ $pageInfo['title'] ]) || 'off' != $this->Ini->nm_hidden_pages[ $pageInfo['title'] ]) {
                                        $this->tabCssClass[$pageForm]['class'] = 'scTabActive';
                                        break;
                                }
                        }
                }
        }
?>
<?php
    $css_celula = $this->tabCssClass["form_empleados_2_mob_form0"]['class'];
?>
   <li id="id_form_empleados_2_mob_form0" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_empleados_2_mob_form0')">
     Info. General
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_empleados_2_mob_form1"]['class'];
?>
   <li id="id_form_empleados_2_mob_form1" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_empleados_2_mob_form1')">
     Info. Administrativa
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_empleados_2_mob_form2"]['class'];
?>
   <li id="id_form_empleados_2_mob_form2" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_empleados_2_mob_form2')">
     Adicionales
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_empleados_2_mob_form3"]['class'];
?>
   <li id="id_form_empleados_2_mob_form3" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_empleados_2_mob_form3')">
     Capacitación
    </a>
   </li>
</ul>
<div style='clear:both'></div>
</td></tr> 
<tr><td style="padding: 0px">
<div id="form_empleados_2_mob_form0" style='display: none; width: 1px; height: 0px; overflow: scroll'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_0"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_0" class="scFormTable" width="100%" style="height: 100%;"><input type="hidden" name="foto_ul_name" id="id_sc_field_foto_ul_name" value="<?php echo $this->form_encode_input($this->foto_ul_name);?>">
<input type="hidden" name="foto_ul_type" id="id_sc_field_foto_ul_type" value="<?php echo $this->form_encode_input($this->foto_ul_type);?>">
<input type="hidden" name="firma_digital_ul_name" id="id_sc_field_firma_digital_ul_name" value="<?php echo $this->form_encode_input($this->firma_digital_ul_name);?>">
<input type="hidden" name="firma_digital_ul_type" id="id_sc_field_firma_digital_ul_type" value="<?php echo $this->form_encode_input($this->firma_digital_ul_type);?>">
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['foto']))
    {
        $this->nm_new_label['foto'] = "Subir fotografia";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $foto = $this->foto;
   $sStyleHidden_foto = '';
   if (isset($this->nmgp_cmp_hidden['foto']) && $this->nmgp_cmp_hidden['foto'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['foto']);
       $sStyleHidden_foto = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_foto = 'display: none;';
   $sStyleReadInp_foto = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['foto']) && $this->nmgp_cmp_readonly['foto'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['foto']);
       $sStyleReadLab_foto = '';
       $sStyleReadInp_foto = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['foto']) && $this->nmgp_cmp_hidden['foto'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="foto" value="<?php echo $this->form_encode_input($foto) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_foto_line" id="hidden_field_data_foto" style="<?php echo $sStyleHidden_foto; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_foto_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_foto_label"><span id="id_label_foto"><?php echo $this->nm_new_label['foto']; ?></span></span><br>
 <?php $this->NM_ajax_info['varList'][] = array("var_ajax_img_foto" => $out_foto); ?><script>var var_ajax_img_foto = '<?php echo $out_foto; ?>';</script><?php if (!empty($out_foto)){ echo "<img id=\"id_ajax_img_foto\" border=\"0\" src=\"$out_foto\"> &nbsp;" . "<span id=\"txt_ajax_img_foto\" style=\"display: none\">" . $foto . "</span>"; if (!empty($foto)){ echo "<br>";} } else { echo "<img id=\"id_ajax_img_foto\" border=\"0\" style=\"display: none\"> &nbsp;<span id=\"txt_ajax_img_foto\"></span><br />"; } ?>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["foto"]) &&  $this->nmgp_cmp_readonly["foto"] == "on") { 

 ?>
<img id=\"foto_img_uploading\" style=\"display: none\" border=\"0\" src=\"" . $this->Ini->path_icones . "/scriptcase__NM__ajax_load.gif\" align=\"absmiddle\" /><input type="hidden" name="foto" value="<?php echo $this->form_encode_input($foto) . "\">" . $foto . ""; ?>
<?php } else { ?>
<span id="id_read_off_foto" style="white-space: nowrap;<?php echo $sStyleReadInp_foto; ?>"><span style="display:inline-block"><span id="sc-id-upload-select-foto" class="fileinput-button fileinput-button-padding scButton_default">
 <span><?php echo $this->Ini->Nm_lang['lang_select_file'] ?></span>

 <input class="sc-js-input scFormObjectOdd css_foto_obj" style="" title="<?php echo $this->Ini->Nm_lang['lang_select_file'] ?>" type="file" name="foto[]" id="id_sc_field_foto" onchange="<?php if ($this->nmgp_opcao == "novo") {echo "if (document.F1.elements['sc_check_vert[" . $sc_seq_vert . "]']) { document.F1.elements['sc_check_vert[" . $sc_seq_vert . "]'].checked = true }"; }?>"></span></span>
<span id="chk_ajax_img_foto"<?php if ($this->nmgp_opcao == "novo" || empty($foto)) { echo " style=\"display: none\""; } ?>> <input type=checkbox name="foto_limpa" value="<?php echo $foto_limpa . '" '; if ($foto_limpa == "S"){echo "checked ";} ?> onclick="this.value = ''; if (this.checked){ this.value = 'S'};"><?php echo $this->Ini->Nm_lang['lang_btns_dele_hint']; ?> &nbsp;</span><img id="foto_img_uploading" style="display: none" border="0" src="<?php echo $this->Ini->path_icones; ?>/scriptcase__NM__ajax_load.gif" align="absmiddle" /><div id="id_img_loader_foto" class="progress progress-success progress-striped active scProgressBarStart" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" style="display: none"><div class="bar scProgressBarLoading">&nbsp;</div></div><img id="id_ajax_loader_foto" src="<?php echo $this->Ini->path_icones ?>/scriptcase__NM__ajax_load.gif" style="display: none" /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_foto_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_foto_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['presentacion']))
    {
        $this->nm_new_label['presentacion'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $presentacion = $this->presentacion;
   $sStyleHidden_presentacion = '';
   if (isset($this->nmgp_cmp_hidden['presentacion']) && $this->nmgp_cmp_hidden['presentacion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['presentacion']);
       $sStyleHidden_presentacion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_presentacion = 'display: none;';
   $sStyleReadInp_presentacion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['presentacion']) && $this->nmgp_cmp_readonly['presentacion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['presentacion']);
       $sStyleReadLab_presentacion = '';
       $sStyleReadInp_presentacion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['presentacion']) && $this->nmgp_cmp_hidden['presentacion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="presentacion" value="<?php echo $this->form_encode_input($presentacion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_presentacion_line" id="hidden_field_data_presentacion" style="<?php echo $sStyleHidden_presentacion; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_presentacion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_presentacion_label"><span id="id_label_presentacion"><?php echo $this->nm_new_label['presentacion']; ?></span></span><br><input type="hidden" name="presentacion" value="<?php echo $this->form_encode_input($presentacion); ?>"><span id="id_ajax_label_presentacion"><?php echo nl2br($presentacion); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_presentacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_presentacion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_presentacion_dumb = ('' == $sStyleHidden_presentacion) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_presentacion_dumb" style="<?php echo $sStyleHidden_presentacion_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf1\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Información Basica<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['identificatipo']))
   {
       $this->nm_new_label['identificatipo'] = "Tipo de Identificación";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $identificatipo = $this->identificatipo;
   $sStyleHidden_identificatipo = '';
   if (isset($this->nmgp_cmp_hidden['identificatipo']) && $this->nmgp_cmp_hidden['identificatipo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['identificatipo']);
       $sStyleHidden_identificatipo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_identificatipo = 'display: none;';
   $sStyleReadInp_identificatipo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['identificatipo']) && $this->nmgp_cmp_readonly['identificatipo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['identificatipo']);
       $sStyleReadLab_identificatipo = '';
       $sStyleReadInp_identificatipo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['identificatipo']) && $this->nmgp_cmp_hidden['identificatipo'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="identificatipo" value="<?php echo $this->form_encode_input($this->identificatipo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_identificatipo_line" id="hidden_field_data_identificatipo" style="<?php echo $sStyleHidden_identificatipo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_identificatipo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_identificatipo_label"><span id="id_label_identificatipo"><?php echo $this->nm_new_label['identificatipo']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['php_cmp_required']['identificatipo']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['php_cmp_required']['identificatipo'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["identificatipo"]) &&  $this->nmgp_cmp_readonly["identificatipo"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_identificatipo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_identificatipo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_identificatipo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_identificatipo'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_identificatipo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_identificatipo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_identificatipo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_identificatipo'] = array(); 
    }

   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $nm_comando = "SELECT idtipo_identifica, nombre  FROM tipo_identifica  ORDER BY nombre";

   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_identificatipo'][] = $rs->fields[0];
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
   $identificatipo_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->identificatipo_1))
          {
              foreach ($this->identificatipo_1 as $tmp_identificatipo)
              {
                  if (trim($tmp_identificatipo) === trim($cadaselect[1])) { $identificatipo_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->identificatipo) === trim($cadaselect[1])) { $identificatipo_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="identificatipo" value="<?php echo $this->form_encode_input($identificatipo) . "\">" . $identificatipo_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_identificatipo();
   $x = 0 ; 
   $identificatipo_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->identificatipo_1))
          {
              foreach ($this->identificatipo_1 as $tmp_identificatipo)
              {
                  if (trim($tmp_identificatipo) === trim($cadaselect[1])) { $identificatipo_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->identificatipo) === trim($cadaselect[1])) { $identificatipo_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($identificatipo_look))
          {
              $identificatipo_look = $this->identificatipo;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_identificatipo\" class=\"css_identificatipo_line\" style=\"" .  $sStyleReadLab_identificatipo . "\">" . $this->form_encode_input($identificatipo_look) . "</span><span id=\"id_read_off_identificatipo\" style=\"" . $sStyleReadInp_identificatipo . "\">";
   echo " <span id=\"idAjaxSelect_identificatipo\"><select class=\"sc-js-input scFormObjectOdd css_identificatipo_obj\" style=\"\" id=\"id_sc_field_identificatipo\" name=\"identificatipo\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_identificatipo'][] = ''; 
   echo "  <option value=\"\"></option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->identificatipo) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->identificatipo)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_identificatipo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_identificatipo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['id_empleado']))
    {
        $this->nm_new_label['id_empleado'] = "Número";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $id_empleado = $this->id_empleado;
   $sStyleHidden_id_empleado = '';
   if (isset($this->nmgp_cmp_hidden['id_empleado']) && $this->nmgp_cmp_hidden['id_empleado'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['id_empleado']);
       $sStyleHidden_id_empleado = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_id_empleado = 'display: none;';
   $sStyleReadInp_id_empleado = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['id_empleado']) && $this->nmgp_cmp_readonly['id_empleado'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['id_empleado']);
       $sStyleReadLab_id_empleado = '';
       $sStyleReadInp_id_empleado = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['id_empleado']) && $this->nmgp_cmp_hidden['id_empleado'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="id_empleado" value="<?php echo $this->form_encode_input($id_empleado) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_id_empleado_line" id="hidden_field_data_id_empleado" style="<?php echo $sStyleHidden_id_empleado; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_id_empleado_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_id_empleado_label"><span id="id_label_id_empleado"><?php echo $this->nm_new_label['id_empleado']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['php_cmp_required']['id_empleado']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['php_cmp_required']['id_empleado'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["id_empleado"]) &&  $this->nmgp_cmp_readonly["id_empleado"] == "on") { 

 ?>
<input type="hidden" name="id_empleado" value="<?php echo $this->form_encode_input($id_empleado) . "\">" . $id_empleado . ""; ?>
<?php } else { ?>
<span id="id_read_on_id_empleado" class="sc-ui-readonly-id_empleado css_id_empleado_line" style="<?php echo $sStyleReadLab_id_empleado; ?>"><?php echo $this->form_encode_input($this->id_empleado); ?></span><span id="id_read_off_id_empleado" style="white-space: nowrap;<?php echo $sStyleReadInp_id_empleado; ?>">
 <input class="sc-js-input scFormObjectOdd css_id_empleado_obj" style="" id="id_sc_field_id_empleado" type=text name="id_empleado" value="<?php echo $this->form_encode_input($id_empleado) ?>"
 size=30 maxlength=30 alt="{datatype: 'text', maxLength: 30, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_id_empleado_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_id_empleado_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['primer_nombre']))
    {
        $this->nm_new_label['primer_nombre'] = "Primer Nombre";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $primer_nombre = $this->primer_nombre;
   $sStyleHidden_primer_nombre = '';
   if (isset($this->nmgp_cmp_hidden['primer_nombre']) && $this->nmgp_cmp_hidden['primer_nombre'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['primer_nombre']);
       $sStyleHidden_primer_nombre = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_primer_nombre = 'display: none;';
   $sStyleReadInp_primer_nombre = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['primer_nombre']) && $this->nmgp_cmp_readonly['primer_nombre'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['primer_nombre']);
       $sStyleReadLab_primer_nombre = '';
       $sStyleReadInp_primer_nombre = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['primer_nombre']) && $this->nmgp_cmp_hidden['primer_nombre'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="primer_nombre" value="<?php echo $this->form_encode_input($primer_nombre) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_primer_nombre_line" id="hidden_field_data_primer_nombre" style="<?php echo $sStyleHidden_primer_nombre; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_primer_nombre_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_primer_nombre_label"><span id="id_label_primer_nombre"><?php echo $this->nm_new_label['primer_nombre']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["primer_nombre"]) &&  $this->nmgp_cmp_readonly["primer_nombre"] == "on") { 

 ?>
<input type="hidden" name="primer_nombre" value="<?php echo $this->form_encode_input($primer_nombre) . "\">" . $primer_nombre . ""; ?>
<?php } else { ?>
<span id="id_read_on_primer_nombre" class="sc-ui-readonly-primer_nombre css_primer_nombre_line" style="<?php echo $sStyleReadLab_primer_nombre; ?>"><?php echo $this->form_encode_input($this->primer_nombre); ?></span><span id="id_read_off_primer_nombre" style="white-space: nowrap;<?php echo $sStyleReadInp_primer_nombre; ?>">
 <input class="sc-js-input scFormObjectOdd css_primer_nombre_obj" style="" id="id_sc_field_primer_nombre" type=text name="primer_nombre" value="<?php echo $this->form_encode_input($primer_nombre) ?>"
 size=45 maxlength=45 alt="{datatype: 'text', maxLength: 45, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: 'upper', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_primer_nombre_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_primer_nombre_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['segundo_nombre']))
    {
        $this->nm_new_label['segundo_nombre'] = "Segundo Nombre";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $segundo_nombre = $this->segundo_nombre;
   $sStyleHidden_segundo_nombre = '';
   if (isset($this->nmgp_cmp_hidden['segundo_nombre']) && $this->nmgp_cmp_hidden['segundo_nombre'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['segundo_nombre']);
       $sStyleHidden_segundo_nombre = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_segundo_nombre = 'display: none;';
   $sStyleReadInp_segundo_nombre = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['segundo_nombre']) && $this->nmgp_cmp_readonly['segundo_nombre'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['segundo_nombre']);
       $sStyleReadLab_segundo_nombre = '';
       $sStyleReadInp_segundo_nombre = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['segundo_nombre']) && $this->nmgp_cmp_hidden['segundo_nombre'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="segundo_nombre" value="<?php echo $this->form_encode_input($segundo_nombre) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_segundo_nombre_line" id="hidden_field_data_segundo_nombre" style="<?php echo $sStyleHidden_segundo_nombre; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_segundo_nombre_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_segundo_nombre_label"><span id="id_label_segundo_nombre"><?php echo $this->nm_new_label['segundo_nombre']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["segundo_nombre"]) &&  $this->nmgp_cmp_readonly["segundo_nombre"] == "on") { 

 ?>
<input type="hidden" name="segundo_nombre" value="<?php echo $this->form_encode_input($segundo_nombre) . "\">" . $segundo_nombre . ""; ?>
<?php } else { ?>
<span id="id_read_on_segundo_nombre" class="sc-ui-readonly-segundo_nombre css_segundo_nombre_line" style="<?php echo $sStyleReadLab_segundo_nombre; ?>"><?php echo $this->form_encode_input($this->segundo_nombre); ?></span><span id="id_read_off_segundo_nombre" style="white-space: nowrap;<?php echo $sStyleReadInp_segundo_nombre; ?>">
 <input class="sc-js-input scFormObjectOdd css_segundo_nombre_obj" style="" id="id_sc_field_segundo_nombre" type=text name="segundo_nombre" value="<?php echo $this->form_encode_input($segundo_nombre) ?>"
 size=45 maxlength=45 alt="{datatype: 'text', maxLength: 45, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: 'upper', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_segundo_nombre_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_segundo_nombre_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['primer_apellido']))
    {
        $this->nm_new_label['primer_apellido'] = "Primer Apellido";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $primer_apellido = $this->primer_apellido;
   $sStyleHidden_primer_apellido = '';
   if (isset($this->nmgp_cmp_hidden['primer_apellido']) && $this->nmgp_cmp_hidden['primer_apellido'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['primer_apellido']);
       $sStyleHidden_primer_apellido = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_primer_apellido = 'display: none;';
   $sStyleReadInp_primer_apellido = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['primer_apellido']) && $this->nmgp_cmp_readonly['primer_apellido'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['primer_apellido']);
       $sStyleReadLab_primer_apellido = '';
       $sStyleReadInp_primer_apellido = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['primer_apellido']) && $this->nmgp_cmp_hidden['primer_apellido'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="primer_apellido" value="<?php echo $this->form_encode_input($primer_apellido) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_primer_apellido_line" id="hidden_field_data_primer_apellido" style="<?php echo $sStyleHidden_primer_apellido; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_primer_apellido_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_primer_apellido_label"><span id="id_label_primer_apellido"><?php echo $this->nm_new_label['primer_apellido']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["primer_apellido"]) &&  $this->nmgp_cmp_readonly["primer_apellido"] == "on") { 

 ?>
<input type="hidden" name="primer_apellido" value="<?php echo $this->form_encode_input($primer_apellido) . "\">" . $primer_apellido . ""; ?>
<?php } else { ?>
<span id="id_read_on_primer_apellido" class="sc-ui-readonly-primer_apellido css_primer_apellido_line" style="<?php echo $sStyleReadLab_primer_apellido; ?>"><?php echo $this->form_encode_input($this->primer_apellido); ?></span><span id="id_read_off_primer_apellido" style="white-space: nowrap;<?php echo $sStyleReadInp_primer_apellido; ?>">
 <input class="sc-js-input scFormObjectOdd css_primer_apellido_obj" style="" id="id_sc_field_primer_apellido" type=text name="primer_apellido" value="<?php echo $this->form_encode_input($primer_apellido) ?>"
 size=45 maxlength=45 alt="{datatype: 'text', maxLength: 45, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: 'upper', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_primer_apellido_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_primer_apellido_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['segundo_apellido']))
    {
        $this->nm_new_label['segundo_apellido'] = "Segundo Apellido";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $segundo_apellido = $this->segundo_apellido;
   $sStyleHidden_segundo_apellido = '';
   if (isset($this->nmgp_cmp_hidden['segundo_apellido']) && $this->nmgp_cmp_hidden['segundo_apellido'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['segundo_apellido']);
       $sStyleHidden_segundo_apellido = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_segundo_apellido = 'display: none;';
   $sStyleReadInp_segundo_apellido = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['segundo_apellido']) && $this->nmgp_cmp_readonly['segundo_apellido'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['segundo_apellido']);
       $sStyleReadLab_segundo_apellido = '';
       $sStyleReadInp_segundo_apellido = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['segundo_apellido']) && $this->nmgp_cmp_hidden['segundo_apellido'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="segundo_apellido" value="<?php echo $this->form_encode_input($segundo_apellido) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_segundo_apellido_line" id="hidden_field_data_segundo_apellido" style="<?php echo $sStyleHidden_segundo_apellido; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_segundo_apellido_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_segundo_apellido_label"><span id="id_label_segundo_apellido"><?php echo $this->nm_new_label['segundo_apellido']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["segundo_apellido"]) &&  $this->nmgp_cmp_readonly["segundo_apellido"] == "on") { 

 ?>
<input type="hidden" name="segundo_apellido" value="<?php echo $this->form_encode_input($segundo_apellido) . "\">" . $segundo_apellido . ""; ?>
<?php } else { ?>
<span id="id_read_on_segundo_apellido" class="sc-ui-readonly-segundo_apellido css_segundo_apellido_line" style="<?php echo $sStyleReadLab_segundo_apellido; ?>"><?php echo $this->form_encode_input($this->segundo_apellido); ?></span><span id="id_read_off_segundo_apellido" style="white-space: nowrap;<?php echo $sStyleReadInp_segundo_apellido; ?>">
 <input class="sc-js-input scFormObjectOdd css_segundo_apellido_obj" style="" id="id_sc_field_segundo_apellido" type=text name="segundo_apellido" value="<?php echo $this->form_encode_input($segundo_apellido) ?>"
 size=45 maxlength=45 alt="{datatype: 'text', maxLength: 45, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: 'upper', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_segundo_apellido_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_segundo_apellido_text"></span></td></tr></table></td></tr></table> </TD>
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

    <TD class="scFormDataOdd css_sexo_line" id="hidden_field_data_sexo" style="<?php echo $sStyleHidden_sexo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_sexo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_sexo_label"><span id="id_label_sexo"><?php echo $this->nm_new_label['sexo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["sexo"]) &&  $this->nmgp_cmp_readonly["sexo"] == "on") { 

$sexo_look = "";
 if ($this->sexo == "F") { $sexo_look .= "Femenino" ;} 
 if ($this->sexo == "M") { $sexo_look .= "Masculino" ;} 
 if (empty($sexo_look)) { $sexo_look = $this->sexo; }
?>
<input type="hidden" name="sexo" value="<?php echo $this->form_encode_input($sexo) . "\">" . $sexo_look . ""; ?>
<?php } else { ?>
<?php

$sexo_look = "";
 if ($this->sexo == "F") { $sexo_look .= "Femenino" ;} 
 if ($this->sexo == "M") { $sexo_look .= "Masculino" ;} 
 if (empty($sexo_look)) { $sexo_look = $this->sexo; }
?>
<span id="id_read_on_sexo" class="css_sexo_line"  style="<?php echo $sStyleReadLab_sexo; ?>"><?php echo $this->form_encode_input($sexo_look); ?></span><span id="id_read_off_sexo" style="<?php echo $sStyleReadInp_sexo; ?>">
 <span id="idAjaxSelect_sexo"><select class="sc-js-input scFormObjectOdd css_sexo_obj" style="" id="id_sc_field_sexo" name="sexo" size="1" alt="{type: 'select', enterTab: false}">
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_sexo'][] = ''; ?>
 <option value=""></option>
 <option  value="F" <?php  if ($this->sexo == "F") { echo " selected" ;} ?>>Femenino</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_sexo'][] = 'F'; ?>
 <option  value="M" <?php  if ($this->sexo == "M") { echo " selected" ;} ?>>Masculino</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_sexo'][] = 'M'; ?>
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
   if (!isset($this->nm_new_label['estadociv']))
   {
       $this->nm_new_label['estadociv'] = "Estado Civil";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $estadociv = $this->estadociv;
   $sStyleHidden_estadociv = '';
   if (isset($this->nmgp_cmp_hidden['estadociv']) && $this->nmgp_cmp_hidden['estadociv'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['estadociv']);
       $sStyleHidden_estadociv = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_estadociv = 'display: none;';
   $sStyleReadInp_estadociv = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['estadociv']) && $this->nmgp_cmp_readonly['estadociv'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['estadociv']);
       $sStyleReadLab_estadociv = '';
       $sStyleReadInp_estadociv = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['estadociv']) && $this->nmgp_cmp_hidden['estadociv'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="estadociv" value="<?php echo $this->form_encode_input($this->estadociv) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_estadociv_line" id="hidden_field_data_estadociv" style="<?php echo $sStyleHidden_estadociv; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_estadociv_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_estadociv_label"><span id="id_label_estadociv"><?php echo $this->nm_new_label['estadociv']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["estadociv"]) &&  $this->nmgp_cmp_readonly["estadociv"] == "on") { 

$estadociv_look = "";
 if ($this->estadociv == "1") { $estadociv_look .= "Soltero(a)" ;} 
 if ($this->estadociv == "2") { $estadociv_look .= "Casado(a)" ;} 
 if ($this->estadociv == "3") { $estadociv_look .= "Unión Libre" ;} 
 if ($this->estadociv == "4") { $estadociv_look .= "Separado(a)" ;} 
 if ($this->estadociv == "5") { $estadociv_look .= "Viudo(a)" ;} 
 if (empty($estadociv_look)) { $estadociv_look = $this->estadociv; }
?>
<input type="hidden" name="estadociv" value="<?php echo $this->form_encode_input($estadociv) . "\">" . $estadociv_look . ""; ?>
<?php } else { ?>
<?php

$estadociv_look = "";
 if ($this->estadociv == "1") { $estadociv_look .= "Soltero(a)" ;} 
 if ($this->estadociv == "2") { $estadociv_look .= "Casado(a)" ;} 
 if ($this->estadociv == "3") { $estadociv_look .= "Unión Libre" ;} 
 if ($this->estadociv == "4") { $estadociv_look .= "Separado(a)" ;} 
 if ($this->estadociv == "5") { $estadociv_look .= "Viudo(a)" ;} 
 if (empty($estadociv_look)) { $estadociv_look = $this->estadociv; }
?>
<span id="id_read_on_estadociv" class="css_estadociv_line"  style="<?php echo $sStyleReadLab_estadociv; ?>"><?php echo $this->form_encode_input($estadociv_look); ?></span><span id="id_read_off_estadociv" style="<?php echo $sStyleReadInp_estadociv; ?>">
 <span id="idAjaxSelect_estadociv"><select class="sc-js-input scFormObjectOdd css_estadociv_obj" style="" id="id_sc_field_estadociv" name="estadociv" size="1" alt="{type: 'select', enterTab: false}">
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_estadociv'][] = ''; ?>
 <option value=""></option>
 <option  value="1" <?php  if ($this->estadociv == "1") { echo " selected" ;} ?>>Soltero(a)</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_estadociv'][] = '1'; ?>
 <option  value="2" <?php  if ($this->estadociv == "2") { echo " selected" ;} ?>>Casado(a)</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_estadociv'][] = '2'; ?>
 <option  value="3" <?php  if ($this->estadociv == "3") { echo " selected" ;} ?>>Unión Libre</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_estadociv'][] = '3'; ?>
 <option  value="4" <?php  if ($this->estadociv == "4") { echo " selected" ;} ?>>Separado(a)</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_estadociv'][] = '4'; ?>
 <option  value="5" <?php  if ($this->estadociv == "5") { echo " selected" ;} ?>>Viudo(a)</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_estadociv'][] = '5'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_estadociv_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_estadociv_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['direccion']))
    {
        $this->nm_new_label['direccion'] = "Dirección";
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

    <TD class="scFormDataOdd css_direccion_line" id="hidden_field_data_direccion" style="<?php echo $sStyleHidden_direccion; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_direccion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_direccion_label"><span id="id_label_direccion"><?php echo $this->nm_new_label['direccion']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['php_cmp_required']['direccion']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['php_cmp_required']['direccion'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["direccion"]) &&  $this->nmgp_cmp_readonly["direccion"] == "on") { 

 ?>
<input type="hidden" name="direccion" value="<?php echo $this->form_encode_input($direccion) . "\">" . $direccion . ""; ?>
<?php } else { ?>
<span id="id_read_on_direccion" class="sc-ui-readonly-direccion css_direccion_line" style="<?php echo $sStyleReadLab_direccion; ?>"><?php echo $this->form_encode_input($this->direccion); ?></span><span id="id_read_off_direccion" style="white-space: nowrap;<?php echo $sStyleReadInp_direccion; ?>">
 <input class="sc-js-input scFormObjectOdd css_direccion_obj" style="" id="id_sc_field_direccion" type=text name="direccion" value="<?php echo $this->form_encode_input($direccion) ?>"
 size=50 maxlength=150 alt="{datatype: 'text', maxLength: 150, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_direccion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_direccion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['mail']))
    {
        $this->nm_new_label['mail'] = "Correo Electronico";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $mail = $this->mail;
   $sStyleHidden_mail = '';
   if (isset($this->nmgp_cmp_hidden['mail']) && $this->nmgp_cmp_hidden['mail'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['mail']);
       $sStyleHidden_mail = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_mail = 'display: none;';
   $sStyleReadInp_mail = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['mail']) && $this->nmgp_cmp_readonly['mail'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['mail']);
       $sStyleReadLab_mail = '';
       $sStyleReadInp_mail = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['mail']) && $this->nmgp_cmp_hidden['mail'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="mail" value="<?php echo $this->form_encode_input($mail) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_mail_line" id="hidden_field_data_mail" style="<?php echo $sStyleHidden_mail; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_mail_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_mail_label"><span id="id_label_mail"><?php echo $this->nm_new_label['mail']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["mail"]) &&  $this->nmgp_cmp_readonly["mail"] == "on") { 

 ?>
<input type="hidden" name="mail" value="<?php echo $this->form_encode_input($mail) . "\">" . $mail . ""; ?>
<?php } else { ?>
<span id="id_read_on_mail" class="sc-ui-readonly-mail css_mail_line" style="<?php echo $sStyleReadLab_mail; ?>"><?php echo $this->form_encode_input($this->mail); ?></span><span id="id_read_off_mail" style="white-space: nowrap;<?php echo $sStyleReadInp_mail; ?>">
 <input class="sc-js-input scFormObjectOdd css_mail_obj" style="" id="id_sc_field_mail" type=text name="mail" value="<?php echo $this->form_encode_input($mail) ?>"
 size=50 maxlength=50 alt="{datatype: 'text', maxLength: 50, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_mail_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_mail_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['telefono']))
    {
        $this->nm_new_label['telefono'] = "Telefono";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $telefono = $this->telefono;
   $sStyleHidden_telefono = '';
   if (isset($this->nmgp_cmp_hidden['telefono']) && $this->nmgp_cmp_hidden['telefono'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['telefono']);
       $sStyleHidden_telefono = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_telefono = 'display: none;';
   $sStyleReadInp_telefono = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['telefono']) && $this->nmgp_cmp_readonly['telefono'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['telefono']);
       $sStyleReadLab_telefono = '';
       $sStyleReadInp_telefono = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['telefono']) && $this->nmgp_cmp_hidden['telefono'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="telefono" value="<?php echo $this->form_encode_input($telefono) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_telefono_line" id="hidden_field_data_telefono" style="<?php echo $sStyleHidden_telefono; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_telefono_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_telefono_label"><span id="id_label_telefono"><?php echo $this->nm_new_label['telefono']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["telefono"]) &&  $this->nmgp_cmp_readonly["telefono"] == "on") { 

 ?>
<input type="hidden" name="telefono" value="<?php echo $this->form_encode_input($telefono) . "\">" . $telefono . ""; ?>
<?php } else { ?>
<span id="id_read_on_telefono" class="sc-ui-readonly-telefono css_telefono_line" style="<?php echo $sStyleReadLab_telefono; ?>"><?php echo $this->form_encode_input($this->telefono); ?></span><span id="id_read_off_telefono" style="white-space: nowrap;<?php echo $sStyleReadInp_telefono; ?>">
 <input class="sc-js-input scFormObjectOdd css_telefono_obj" style="" id="id_sc_field_telefono" type=text name="telefono" value="<?php echo $this->form_encode_input($telefono) ?>"
 size=50 maxlength=100 alt="{datatype: 'text', maxLength: 100, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_telefono_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_telefono_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['celular']))
    {
        $this->nm_new_label['celular'] = "Celular";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $celular = $this->celular;
   $sStyleHidden_celular = '';
   if (isset($this->nmgp_cmp_hidden['celular']) && $this->nmgp_cmp_hidden['celular'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['celular']);
       $sStyleHidden_celular = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_celular = 'display: none;';
   $sStyleReadInp_celular = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['celular']) && $this->nmgp_cmp_readonly['celular'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['celular']);
       $sStyleReadLab_celular = '';
       $sStyleReadInp_celular = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['celular']) && $this->nmgp_cmp_hidden['celular'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="celular" value="<?php echo $this->form_encode_input($celular) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_celular_line" id="hidden_field_data_celular" style="<?php echo $sStyleHidden_celular; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_celular_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_celular_label"><span id="id_label_celular"><?php echo $this->nm_new_label['celular']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["celular"]) &&  $this->nmgp_cmp_readonly["celular"] == "on") { 

 ?>
<input type="hidden" name="celular" value="<?php echo $this->form_encode_input($celular) . "\">" . $celular . ""; ?>
<?php } else { ?>
<span id="id_read_on_celular" class="sc-ui-readonly-celular css_celular_line" style="<?php echo $sStyleReadLab_celular; ?>"><?php echo $this->form_encode_input($this->celular); ?></span><span id="id_read_off_celular" style="white-space: nowrap;<?php echo $sStyleReadInp_celular; ?>">
 <input class="sc-js-input scFormObjectOdd css_celular_obj" style="" id="id_sc_field_celular" type=text name="celular" value="<?php echo $this->form_encode_input($celular) ?>"
 size=20 maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_celular_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_celular_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['fnacimiento']))
    {
        $this->nm_new_label['fnacimiento'] = "Fecha de Nacimiento";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fnacimiento = $this->fnacimiento;
   $sStyleHidden_fnacimiento = '';
   if (isset($this->nmgp_cmp_hidden['fnacimiento']) && $this->nmgp_cmp_hidden['fnacimiento'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fnacimiento']);
       $sStyleHidden_fnacimiento = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fnacimiento = 'display: none;';
   $sStyleReadInp_fnacimiento = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fnacimiento']) && $this->nmgp_cmp_readonly['fnacimiento'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fnacimiento']);
       $sStyleReadLab_fnacimiento = '';
       $sStyleReadInp_fnacimiento = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fnacimiento']) && $this->nmgp_cmp_hidden['fnacimiento'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fnacimiento" value="<?php echo $this->form_encode_input($fnacimiento) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fnacimiento_line" id="hidden_field_data_fnacimiento" style="<?php echo $sStyleHidden_fnacimiento; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fnacimiento_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fnacimiento_label"><span id="id_label_fnacimiento"><?php echo $this->nm_new_label['fnacimiento']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['php_cmp_required']['fnacimiento']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['php_cmp_required']['fnacimiento'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fnacimiento"]) &&  $this->nmgp_cmp_readonly["fnacimiento"] == "on") { 

 ?>
<input type="hidden" name="fnacimiento" value="<?php echo $this->form_encode_input($fnacimiento) . "\">" . $fnacimiento . ""; ?>
<?php } else { ?>
<span id="id_read_on_fnacimiento" class="sc-ui-readonly-fnacimiento css_fnacimiento_line" style="<?php echo $sStyleReadLab_fnacimiento; ?>"><?php echo $this->form_encode_input($fnacimiento); ?></span><span id="id_read_off_fnacimiento" style="white-space: nowrap;<?php echo $sStyleReadInp_fnacimiento; ?>">
 <input class="sc-js-input scFormObjectOdd css_fnacimiento_obj" style="" id="id_sc_field_fnacimiento" type=text name="fnacimiento" value="<?php echo $this->form_encode_input($fnacimiento) ?>"
 size=10 alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fnacimiento']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fnacimiento']['date_format']; ?>', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ><?php
$tmp_form_data = $this->field_config['fnacimiento']['date_format'];
$tmp_form_data = str_replace('aaaa', 'yyyy', $tmp_form_data);
$tmp_form_data = str_replace('dd'  , $this->Ini->Nm_lang['lang_othr_date_days'], $tmp_form_data);
$tmp_form_data = str_replace('mm'  , $this->Ini->Nm_lang['lang_othr_date_mnth'], $tmp_form_data);
$tmp_form_data = str_replace('yyyy', $this->Ini->Nm_lang['lang_othr_date_year'], $tmp_form_data);
$tmp_form_data = str_replace('hh'  , $this->Ini->Nm_lang['lang_othr_date_hour'], $tmp_form_data);
$tmp_form_data = str_replace('ii'  , $this->Ini->Nm_lang['lang_othr_date_mint'], $tmp_form_data);
$tmp_form_data = str_replace('ss'  , $this->Ini->Nm_lang['lang_othr_date_scnd'], $tmp_form_data);
$tmp_form_data = str_replace(';'   , ' '                                       , $tmp_form_data);
?>
&nbsp;<?php echo $tmp_form_data; ?></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fnacimiento_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fnacimiento_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['lugarnac']))
    {
        $this->nm_new_label['lugarnac'] = "Lugar de Nacimieno";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $lugarnac = $this->lugarnac;
   $sStyleHidden_lugarnac = '';
   if (isset($this->nmgp_cmp_hidden['lugarnac']) && $this->nmgp_cmp_hidden['lugarnac'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['lugarnac']);
       $sStyleHidden_lugarnac = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_lugarnac = 'display: none;';
   $sStyleReadInp_lugarnac = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['lugarnac']) && $this->nmgp_cmp_readonly['lugarnac'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['lugarnac']);
       $sStyleReadLab_lugarnac = '';
       $sStyleReadInp_lugarnac = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['lugarnac']) && $this->nmgp_cmp_hidden['lugarnac'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="lugarnac" value="<?php echo $this->form_encode_input($lugarnac) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_lugarnac_line" id="hidden_field_data_lugarnac" style="<?php echo $sStyleHidden_lugarnac; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_lugarnac_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_lugarnac_label"><span id="id_label_lugarnac"><?php echo $this->nm_new_label['lugarnac']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["lugarnac"]) &&  $this->nmgp_cmp_readonly["lugarnac"] == "on") { 

 ?>
<input type="hidden" name="lugarnac" value="<?php echo $this->form_encode_input($lugarnac) . "\">" . $lugarnac . ""; ?>
<?php } else { ?>

<?php
$aRecData['lugarnac'] = $this->lugarnac;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_lugarnac']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_lugarnac'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_lugarnac']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_lugarnac'] = array(); 
    }

   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("lugarnac");

   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $nm_comando = "SELECT idmunicipios, nombremunicipio FROM municipio WHERE idmunicipios = " . substr($this->Db->qstr($this->lugarnac), 1, -1) . " ORDER BY nombremunicipio";

   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

   if ('' != $this->lugarnac)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_lugarnac'][] = $rs->fields[0];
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
$lugarnac_look = (isset($aLookup[0][$unformatted_value_lugarnac])) ? $aLookup[0][$unformatted_value_lugarnac] : $this->lugarnac;
?>
<span id="id_read_on_lugarnac" class="sc-ui-readonly-lugarnac css_lugarnac_line" style="<?php echo $sStyleReadLab_lugarnac; ?>"><?php echo str_replace("<", "&lt;", $lugarnac_look); ?></span><span id="id_read_off_lugarnac" style="white-space: nowrap;<?php echo $sStyleReadInp_lugarnac; ?>">
 <input class="sc-js-input scFormObjectOdd css_lugarnac_obj" style="display: none;" id="id_sc_field_lugarnac" type=text name="lugarnac" value="<?php echo $this->form_encode_input($lugarnac) ?>"
 size=11 style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['lugarnac']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['lugarnac']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['lugarnac'] = $this->lugarnac;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_lugarnac']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_lugarnac'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_lugarnac']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_lugarnac'] = array(); 
    }

   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("lugarnac");

   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $nm_comando = "SELECT idmunicipios, nombremunicipio FROM municipio WHERE idmunicipios = " . substr($this->Db->qstr($this->lugarnac), 1, -1) . " ORDER BY nombremunicipio";

   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

   if ('' != $this->lugarnac)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_lugarnac'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_lugarnac])) ? $aLookup[0][$unformatted_value_lugarnac] : '';
?>
<input type="text" id="id_ac_lugarnac" name="lugarnac_autocomp" class="scFormObjectOdd sc-ui-autocomp-lugarnac css_lugarnac_obj" size="30" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['lugarnac']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['lugarnac']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_lugarnac_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_lugarnac_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['estrato']))
   {
       $this->nm_new_label['estrato'] = "Estrato";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $estrato = $this->estrato;
   $sStyleHidden_estrato = '';
   if (isset($this->nmgp_cmp_hidden['estrato']) && $this->nmgp_cmp_hidden['estrato'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['estrato']);
       $sStyleHidden_estrato = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_estrato = 'display: none;';
   $sStyleReadInp_estrato = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['estrato']) && $this->nmgp_cmp_readonly['estrato'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['estrato']);
       $sStyleReadLab_estrato = '';
       $sStyleReadInp_estrato = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['estrato']) && $this->nmgp_cmp_hidden['estrato'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="estrato" value="<?php echo $this->form_encode_input($this->estrato) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_estrato_line" id="hidden_field_data_estrato" style="<?php echo $sStyleHidden_estrato; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_estrato_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_estrato_label"><span id="id_label_estrato"><?php echo $this->nm_new_label['estrato']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["estrato"]) &&  $this->nmgp_cmp_readonly["estrato"] == "on") { 

$estrato_look = "";
 if ($this->estrato == "1") { $estrato_look .= "1" ;} 
 if ($this->estrato == "2") { $estrato_look .= "2" ;} 
 if ($this->estrato == "3") { $estrato_look .= "3" ;} 
 if ($this->estrato == "4") { $estrato_look .= "4" ;} 
 if ($this->estrato == "5") { $estrato_look .= "5" ;} 
 if (empty($estrato_look)) { $estrato_look = $this->estrato; }
?>
<input type="hidden" name="estrato" value="<?php echo $this->form_encode_input($estrato) . "\">" . $estrato_look . ""; ?>
<?php } else { ?>
<?php

$estrato_look = "";
 if ($this->estrato == "1") { $estrato_look .= "1" ;} 
 if ($this->estrato == "2") { $estrato_look .= "2" ;} 
 if ($this->estrato == "3") { $estrato_look .= "3" ;} 
 if ($this->estrato == "4") { $estrato_look .= "4" ;} 
 if ($this->estrato == "5") { $estrato_look .= "5" ;} 
 if (empty($estrato_look)) { $estrato_look = $this->estrato; }
?>
<span id="id_read_on_estrato" class="css_estrato_line"  style="<?php echo $sStyleReadLab_estrato; ?>"><?php echo $this->form_encode_input($estrato_look); ?></span><span id="id_read_off_estrato" style="<?php echo $sStyleReadInp_estrato; ?>">
 <span id="idAjaxSelect_estrato"><select class="sc-js-input scFormObjectOdd css_estrato_obj" style="" id="id_sc_field_estrato" name="estrato" size="1" alt="{type: 'select', enterTab: false}">
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_estrato'][] = ''; ?>
 <option value=""></option>
 <option  value="1" <?php  if ($this->estrato == "1") { echo " selected" ;} ?>>1</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_estrato'][] = '1'; ?>
 <option  value="2" <?php  if ($this->estrato == "2") { echo " selected" ;} ?>>2</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_estrato'][] = '2'; ?>
 <option  value="3" <?php  if ($this->estrato == "3") { echo " selected" ;} ?>>3</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_estrato'][] = '3'; ?>
 <option  value="4" <?php  if ($this->estrato == "4") { echo " selected" ;} ?>>4</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_estrato'][] = '4'; ?>
 <option  value="5" <?php  if ($this->estrato == "5") { echo " selected" ;} ?>>5</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_estrato'][] = '5'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_estrato_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_estrato_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['tipo_sangre']))
   {
       $this->nm_new_label['tipo_sangre'] = "Tipo Sangre";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tipo_sangre = $this->tipo_sangre;
   $sStyleHidden_tipo_sangre = '';
   if (isset($this->nmgp_cmp_hidden['tipo_sangre']) && $this->nmgp_cmp_hidden['tipo_sangre'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tipo_sangre']);
       $sStyleHidden_tipo_sangre = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tipo_sangre = 'display: none;';
   $sStyleReadInp_tipo_sangre = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tipo_sangre']) && $this->nmgp_cmp_readonly['tipo_sangre'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tipo_sangre']);
       $sStyleReadLab_tipo_sangre = '';
       $sStyleReadInp_tipo_sangre = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tipo_sangre']) && $this->nmgp_cmp_hidden['tipo_sangre'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="tipo_sangre" value="<?php echo $this->form_encode_input($this->tipo_sangre) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tipo_sangre_line" id="hidden_field_data_tipo_sangre" style="<?php echo $sStyleHidden_tipo_sangre; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tipo_sangre_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tipo_sangre_label"><span id="id_label_tipo_sangre"><?php echo $this->nm_new_label['tipo_sangre']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_sangre"]) &&  $this->nmgp_cmp_readonly["tipo_sangre"] == "on") { 

$tipo_sangre_look = "";
 if ($this->tipo_sangre == "1") { $tipo_sangre_look .= "A" ;} 
 if ($this->tipo_sangre == "2") { $tipo_sangre_look .= "B" ;} 
 if ($this->tipo_sangre == "3") { $tipo_sangre_look .= "O" ;} 
 if ($this->tipo_sangre == "4") { $tipo_sangre_look .= "AB" ;} 
 if (empty($tipo_sangre_look)) { $tipo_sangre_look = $this->tipo_sangre; }
?>
<input type="hidden" name="tipo_sangre" value="<?php echo $this->form_encode_input($tipo_sangre) . "\">" . $tipo_sangre_look . ""; ?>
<?php } else { ?>
<?php

$tipo_sangre_look = "";
 if ($this->tipo_sangre == "1") { $tipo_sangre_look .= "A" ;} 
 if ($this->tipo_sangre == "2") { $tipo_sangre_look .= "B" ;} 
 if ($this->tipo_sangre == "3") { $tipo_sangre_look .= "O" ;} 
 if ($this->tipo_sangre == "4") { $tipo_sangre_look .= "AB" ;} 
 if (empty($tipo_sangre_look)) { $tipo_sangre_look = $this->tipo_sangre; }
?>
<span id="id_read_on_tipo_sangre" class="css_tipo_sangre_line"  style="<?php echo $sStyleReadLab_tipo_sangre; ?>"><?php echo $this->form_encode_input($tipo_sangre_look); ?></span><span id="id_read_off_tipo_sangre" style="<?php echo $sStyleReadInp_tipo_sangre; ?>">
 <span id="idAjaxSelect_tipo_sangre"><select class="sc-js-input scFormObjectOdd css_tipo_sangre_obj" style="" id="id_sc_field_tipo_sangre" name="tipo_sangre" size="1" alt="{type: 'select', enterTab: false}">
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_tipo_sangre'][] = ''; ?>
 <option value=""></option>
 <option  value="1" <?php  if ($this->tipo_sangre == "1") { echo " selected" ;} ?>>A</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_tipo_sangre'][] = '1'; ?>
 <option  value="2" <?php  if ($this->tipo_sangre == "2") { echo " selected" ;} ?>>B</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_tipo_sangre'][] = '2'; ?>
 <option  value="3" <?php  if ($this->tipo_sangre == "3") { echo " selected" ;} ?>>O</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_tipo_sangre'][] = '3'; ?>
 <option  value="4" <?php  if ($this->tipo_sangre == "4") { echo " selected" ;} ?>>AB</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_tipo_sangre'][] = '4'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipo_sangre_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_sangre_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['rh']))
   {
       $this->nm_new_label['rh'] = "RH";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $rh = $this->rh;
   $sStyleHidden_rh = '';
   if (isset($this->nmgp_cmp_hidden['rh']) && $this->nmgp_cmp_hidden['rh'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['rh']);
       $sStyleHidden_rh = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_rh = 'display: none;';
   $sStyleReadInp_rh = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['rh']) && $this->nmgp_cmp_readonly['rh'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['rh']);
       $sStyleReadLab_rh = '';
       $sStyleReadInp_rh = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['rh']) && $this->nmgp_cmp_hidden['rh'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="rh" value="<?php echo $this->form_encode_input($this->rh) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_rh_line" id="hidden_field_data_rh" style="<?php echo $sStyleHidden_rh; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_rh_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_rh_label"><span id="id_label_rh"><?php echo $this->nm_new_label['rh']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["rh"]) &&  $this->nmgp_cmp_readonly["rh"] == "on") { 

$rh_look = "";
 if ($this->rh == "1") { $rh_look .= "+" ;} 
 if ($this->rh == "2") { $rh_look .= "-" ;} 
 if (empty($rh_look)) { $rh_look = $this->rh; }
?>
<input type="hidden" name="rh" value="<?php echo $this->form_encode_input($rh) . "\">" . $rh_look . ""; ?>
<?php } else { ?>
<?php

$rh_look = "";
 if ($this->rh == "1") { $rh_look .= "+" ;} 
 if ($this->rh == "2") { $rh_look .= "-" ;} 
 if (empty($rh_look)) { $rh_look = $this->rh; }
?>
<span id="id_read_on_rh" class="css_rh_line"  style="<?php echo $sStyleReadLab_rh; ?>"><?php echo $this->form_encode_input($rh_look); ?></span><span id="id_read_off_rh" style="<?php echo $sStyleReadInp_rh; ?>">
 <span id="idAjaxSelect_rh"><select class="sc-js-input scFormObjectOdd css_rh_obj" style="" id="id_sc_field_rh" name="rh" size="1" alt="{type: 'select', enterTab: false}">
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_rh'][] = ''; ?>
 <option value=""></option>
 <option  value="1" <?php  if ($this->rh == "1") { echo " selected" ;} ?>>+</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_rh'][] = '1'; ?>
 <option  value="2" <?php  if ($this->rh == "2") { echo " selected" ;} ?>>-</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_rh'][] = '2'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_rh_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_rh_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['escolaridad']))
    {
        $this->nm_new_label['escolaridad'] = "Escolaridad";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $escolaridad = $this->escolaridad;
   $sStyleHidden_escolaridad = '';
   if (isset($this->nmgp_cmp_hidden['escolaridad']) && $this->nmgp_cmp_hidden['escolaridad'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['escolaridad']);
       $sStyleHidden_escolaridad = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_escolaridad = 'display: none;';
   $sStyleReadInp_escolaridad = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['escolaridad']) && $this->nmgp_cmp_readonly['escolaridad'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['escolaridad']);
       $sStyleReadLab_escolaridad = '';
       $sStyleReadInp_escolaridad = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['escolaridad']) && $this->nmgp_cmp_hidden['escolaridad'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="escolaridad" value="<?php echo $this->form_encode_input($escolaridad) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_escolaridad_line" id="hidden_field_data_escolaridad" style="<?php echo $sStyleHidden_escolaridad; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_escolaridad_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_escolaridad_label"><span id="id_label_escolaridad"><?php echo $this->nm_new_label['escolaridad']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["escolaridad"]) &&  $this->nmgp_cmp_readonly["escolaridad"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_escolaridad']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_escolaridad'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_escolaridad']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_escolaridad'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_escolaridad']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_escolaridad'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_escolaridad']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_escolaridad'] = array(); 
    }

   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $nm_comando = "SELECT id_escolaridad, descripcion  FROM escolaridad  ORDER BY id_escolaridad";

   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_escolaridad'][] = $rs->fields[0];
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
   $escolaridad_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->escolaridad_1))
          {
              foreach ($this->escolaridad_1 as $tmp_escolaridad)
              {
                  if (trim($tmp_escolaridad) === trim($cadaselect[1])) { $escolaridad_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->escolaridad) === trim($cadaselect[1])) { $escolaridad_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="escolaridad" value="<?php echo $this->form_encode_input($escolaridad) . "\">" . $escolaridad_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_escolaridad();
   $x = 0 ; 
   $escolaridad_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->escolaridad_1))
          {
              foreach ($this->escolaridad_1 as $tmp_escolaridad)
              {
                  if (trim($tmp_escolaridad) === trim($cadaselect[1])) { $escolaridad_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->escolaridad) === trim($cadaselect[1])) { $escolaridad_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_escolaridad\" class=\"css_escolaridad_line\" style=\"" .  $sStyleReadLab_escolaridad . "\">" . $this->form_encode_input($escolaridad_look) . "</span><span id=\"id_read_off_escolaridad\" class=\"css_escolaridad_line\" style=\"" . $sStyleReadInp_escolaridad . "\">";
   echo "<div id=\"idAjaxRadio_escolaridad\" class=\"css_escolaridad_line\" style=\"display: inline-block\">\r\n";
   $y = 0 ; 
   echo "<table cellspacing=0 cellpadding=0 border=0>\r\n";
   echo " <tr>\r\n";
   while (!empty($todo[$x])) 
   {
          $cadaradio = explode("?#?", $todo[$x]) ; 
          if ($cadaradio[1] == "@ ") {$cadaradio[1]= trim($cadaradio[1]); } ; 
          if ($y == 4)
          {
              echo " </tr>\r\n";
              echo " <tr>\r\n";
              $y = 0;
          }
          echo "  <td class=\"scFormDataFontOdd css_escolaridad_line\">\r\n";
          $tempOptionId = "id-opt-escolaridad-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"escolaridad\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-escolaridad sc-ui-radio-escolaridad\"";
          if (trim($this->escolaridad) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->escolaridad)) 
              { 
                  echo " checked" ; 
              } 
          } 
          echo "  onClick=\"" . $sCheckInsert . "\" >" ; 
          echo "<label for=\"" . $tempOptionId . "\">" . $cadaradio[0] . "</label>";
          $x++ ; 
          $y++ ; 
          echo "  </font></td>\r\n";
   } 
   echo " </tr>\r\n";
   echo "</table>";
   echo "</div>\r\n";
   echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_escolaridad_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_escolaridad_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['casa_propia']))
    {
        $this->nm_new_label['casa_propia'] = "Casa Propia";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $casa_propia = $this->casa_propia;
   $sStyleHidden_casa_propia = '';
   if (isset($this->nmgp_cmp_hidden['casa_propia']) && $this->nmgp_cmp_hidden['casa_propia'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['casa_propia']);
       $sStyleHidden_casa_propia = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_casa_propia = 'display: none;';
   $sStyleReadInp_casa_propia = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['casa_propia']) && $this->nmgp_cmp_readonly['casa_propia'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['casa_propia']);
       $sStyleReadLab_casa_propia = '';
       $sStyleReadInp_casa_propia = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['casa_propia']) && $this->nmgp_cmp_hidden['casa_propia'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="casa_propia" value="<?php echo $this->form_encode_input($casa_propia) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_casa_propia_line" id="hidden_field_data_casa_propia" style="<?php echo $sStyleHidden_casa_propia; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_casa_propia_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_casa_propia_label"><span id="id_label_casa_propia"><?php echo $this->nm_new_label['casa_propia']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["casa_propia"]) &&  $this->nmgp_cmp_readonly["casa_propia"] == "on") { 

 if ("1" == $this->casa_propia) { $casa_propia_look = "SI";} 
 if ("2" == $this->casa_propia) { $casa_propia_look = "NO";} 
?>
<input type="hidden" name="casa_propia" value="<?php echo $this->form_encode_input($casa_propia) . "\">" . $casa_propia_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->casa_propia) { $casa_propia_look = "SI";} 
 if ("2" == $this->casa_propia) { $casa_propia_look = "NO";} 
?>
<span id="id_read_on_casa_propia"  class="css_casa_propia_line" style="<?php echo $sStyleReadLab_casa_propia; ?>"><?php echo $this->form_encode_input($casa_propia_look); ?></span><span id="id_read_off_casa_propia" class="css_casa_propia_line" style="<?php echo $sStyleReadInp_casa_propia; ?>"><div id="idAjaxRadio_casa_propia" style="display: inline-block"  class="css_casa_propia_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_casa_propia_line"><?php $tempOptionId = "id-opt-casa_propia" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-casa_propia sc-ui-radio-casa_propia" type=radio name="casa_propia" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_casa_propia'][] = '1'; ?>
<?php  if ("1" == $this->casa_propia)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">SI</label></TD>
  <TD class="scFormDataFontOdd css_casa_propia_line"><?php $tempOptionId = "id-opt-casa_propia" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-casa_propia sc-ui-radio-casa_propia" type=radio name="casa_propia" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_2_mob']['Lookup_casa_propia'][] = '2'; ?>
<?php  if ("2" == $this->casa_propia)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">NO</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_casa_propia_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_casa_propia_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['profesion']))
    {
        $this->nm_new_label['profesion'] = "Profesion";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $profesion = $this->profesion;
   $sStyleHidden_profesion = '';
   if (isset($this->nmgp_cmp_hidden['profesion']) && $this->nmgp_cmp_hidden['profesion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['profesion']);
       $sStyleHidden_profesion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_profesion = 'display: none;';
   $sStyleReadInp_profesion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['profesion']) && $this->nmgp_cmp_readonly['profesion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['profesion']);
       $sStyleReadLab_profesion = '';
       $sStyleReadInp_profesion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['profesion']) && $this->nmgp_cmp_hidden['profesion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="profesion" value="<?php echo $this->form_encode_input($profesion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_profesion_line" id="hidden_field_data_profesion" style="<?php echo $sStyleHidden_profesion; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_profesion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_profesion_label"><span id="id_label_profesion"><?php echo $this->nm_new_label['profesion']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["profesion"]) &&  $this->nmgp_cmp_readonly["profesion"] == "on") { 

 ?>
<input type="hidden" name="profesion" value="<?php echo $this->form_encode_input($profesion) . "\">" . $profesion . ""; ?>
<?php } else { ?>
<span id="id_read_on_profesion" class="sc-ui-readonly-profesion css_profesion_line" style="<?php echo $sStyleReadLab_profesion; ?>"><?php echo $this->form_encode_input($this->profesion); ?></span><span id="id_read_off_profesion" style="white-space: nowrap;<?php echo $sStyleReadInp_profesion; ?>">
 <input class="sc-js-input scFormObjectOdd css_profesion_obj" style="" id="id_sc_field_profesion" type=text name="profesion" value="<?php echo $this->form_encode_input($profesion) ?>"
 size=50 maxlength=200 alt="{datatype: 'text', maxLength: 200, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_profesion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_profesion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php } ?>
   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
