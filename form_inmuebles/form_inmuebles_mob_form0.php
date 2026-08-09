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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("REGISTRO DE INMUEBLE"); } else { echo strip_tags("ACTUALIZACIÒN DE INMUEBLE"); } ?></TITLE>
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
  var sc_img_mupload_pending = '<?php echo $this->Ini->path_icones; ?>/<?php echo $this->Ini->Img_mupload_pending; ?>';
  var sc_img_mupload_finished = '<?php echo $this->Ini->path_icones; ?>/<?php echo $this->Ini->Img_mupload_finished; ?>';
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['embutida_pdf']))
 {
 ?>
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_form.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_form<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_tab.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_tab<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/buttons/<?php echo $this->Ini->Str_btn_form . '/' . $this->Ini->Str_btn_form ?>.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_btngrp.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_btngrp<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" media="screen" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_progressbar.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_progressbar<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" />
<?php
   include_once("../_lib/css/" . $this->Ini->str_schema_all . "_tab.php");
 }
?>
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>form_inmuebles/form_inmuebles_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("form_inmuebles_mob_sajax_js.php");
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
     if (F_name == "operacion")
     {
        $('select[name="operacion"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('select[name="operacion"]').addClass("scFormInputDisabled");
        }
        else {
            $('select[name="operacion"]').removeClass("scFormInputDisabled");
        }
     }
  }
 } // nm_field_disabled
<?php

include_once('form_inmuebles_mob_jquery.php');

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

  $("#hidden_bloco_0,#hidden_bloco_2,#hidden_bloco_3,#hidden_bloco_4,#hidden_bloco_5,#hidden_bloco_6").each(function() {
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
    "hidden_bloco_0": true,
    "hidden_bloco_2": true,
    "hidden_bloco_3": true,
    "hidden_bloco_4": true,
    "hidden_bloco_5": true,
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
  }
 }

 function changeImgName(imgOld, imgNew) {
   var aOld = imgOld.split("/");
   aOld.pop();
   aOld.push(imgNew);
   return aOld.join("/");
 }

 function addAutocomplete(elem) {


  $(".sc-ui-autocomp-empleados_id_empleado", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "empleados_id_empleado" != sId ? sId.substr(21) : "";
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
     url: "form_inmuebles_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_parms: "NM_ajax_opcao?#?autocomp_empleados_id_empleado",
      script_case_init: document.F2.script_case_init.value
     },
     success: function (data) {
      response(data);
     }
    });
   },
   focus: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'empleados_id_empleado' != sId ? sId.substr(21) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'empleados_id_empleado' != sId ? sId.substr(21) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   }
  });

  $(".sc-ui-autocomp-propietario_id_propietario", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "propietario_id_propietario" != sId ? sId.substr(26) : "";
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
     url: "form_inmuebles_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_parms: "NM_ajax_opcao?#?autocomp_propietario_id_propietario",
      script_case_init: document.F2.script_case_init.value
     },
     success: function (data) {
      response(data);
     }
    });
   },
   focus: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'propietario_id_propietario' != sId ? sId.substr(26) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'propietario_id_propietario' != sId ? sId.substr(26) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   }
  });

  $(".sc-ui-autocomp-ubicacion_id_ubicacion", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "ubicacion_id_ubicacion" != sId ? sId.substr(22) : "";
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
     url: "form_inmuebles_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_parms: "NM_ajax_opcao?#?autocomp_ubicacion_id_ubicacion",
      script_case_init: document.F2.script_case_init.value
     },
     success: function (data) {
      response(data);
     }
    });
   },
   focus: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'ubicacion_id_ubicacion' != sId ? sId.substr(22) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'ubicacion_id_ubicacion' != sId ? sId.substr(22) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   }
  });
}
</script>
</HEAD>
<?php
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['recarga'];
}
?>
<body class="scFormPage" style="<?php echo $str_iframe_body; ?>">
<?php

if (isset($_SESSION['scriptcase']['form_inmuebles']['error_buffer']) && '' != $_SESSION['scriptcase']['form_inmuebles']['error_buffer'])
{
    echo $_SESSION['scriptcase']['form_inmuebles']['error_buffer'];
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
 include_once("form_inmuebles_mob_js0.php");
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
               action="form_inmuebles_mob.php" 
               target="_self">
<input type="hidden" name="nmgp_url_saida" value="">
<?php
if ('novo' == $this->nmgp_opcao || 'incluir' == $this->nmgp_opcao)
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['insert_validation'] = md5(time() . rand(1, 99999));
?>
<input type="hidden" name="nmgp_ins_valid" value="<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['insert_validation']; ?>">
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
$_SESSION['scriptcase']['error_span_title']['form_inmuebles_mob'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['form_inmuebles_mob'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['dashboard_info']['maximized']))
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
        	<td id="lin1_col1" class="scFormHeaderFont"><span><?php if ($this->nmgp_opcao == "novo") { echo "REGISTRO DE INMUEBLE"; } else { echo "ACTUALIZACIÒN DE INMUEBLE"; } ?></span></td>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['run_iframe'] != "R")
{
    $NM_btn = false;
      if ($this->nmgp_botoes['qsearch'] == "on" && $opcao_botoes != "novo")
      {
          $OPC_cmp = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['fast_search'][0] : "";
          $OPC_arg = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['fast_search'][1] : "";
          $OPC_dat = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['fast_search'][2] : "";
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
    if (($opcao_botoes == "novo") && (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && ($nm_apl_dependente != 1 || $this->nm_Start_new) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['run_iframe'] != "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = (($this->nm_flag_saida_novo == "S" || ($this->nm_Start_new && !$this->aba_iframe)) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "document.F5.action='" . $nm_url_saida. "'; document.F5.submit();", "document.F5.action='" . $nm_url_saida. "'; document.F5.submit();", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-34", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['run_iframe'] == "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = ($this->nm_flag_saida_novo == "S" && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "document.F5.action='" . $nm_url_saida. "'; document.F5.submit();", "document.F5.action='" . $nm_url_saida. "'; document.F5.submit();", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-35", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-36", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-37", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['empty_filter'] = true;
       }
  }
  else
  {
?>
<script type="text/javascript">
var pag_ativa = "form_inmuebles_mob_form0";
</script>
<ul class="scTabLine">
<?php
    $this->tabCssClass = array(
        'form_inmuebles_mob_form0' => array(
            'title' => "INFORMACION BASICA",
            'class' => $nmgp_num_form == "form_inmuebles_mob_form0" ? "scTabActive" : "scTabInactive",
        ),
        'form_inmuebles_mob_form1' => array(
            'title' => "REGISTRO FOTOGRAFICO",
            'class' => $nmgp_num_form == "form_inmuebles_mob_form1" ? "scTabActive" : "scTabInactive",
        ),
        'form_inmuebles_mob_form2' => array(
            'title' => "DOCUMENTOS ",
            'class' => $nmgp_num_form == "form_inmuebles_mob_form2" ? "scTabActive" : "scTabInactive",
        ),
    );
        if (!empty($this->Ini->nm_hidden_pages)) {
                foreach ($this->Ini->nm_hidden_pages as $pageName => $pageStatus) {
                        if ('INFORMACION BASICA' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_inmuebles_mob_form0']['class'] = 'scTabInactive';
                        }
                        if ('REGISTRO FOTOGRAFICO' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_inmuebles_mob_form1']['class'] = 'scTabInactive';
                        }
                        if ('DOCUMENTOS ' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_inmuebles_mob_form2']['class'] = 'scTabInactive';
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
    $css_celula = $this->tabCssClass["form_inmuebles_mob_form0"]['class'];
?>
   <li id="id_form_inmuebles_mob_form0" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_inmuebles_mob_form0')">
     INFORMACION BASICA
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_inmuebles_mob_form1"]['class'];
?>
   <li id="id_form_inmuebles_mob_form1" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_inmuebles_mob_form1')">
     REGISTRO FOTOGRAFICO
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_inmuebles_mob_form2"]['class'];
?>
   <li id="id_form_inmuebles_mob_form2" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_inmuebles_mob_form2')">
     DOCUMENTOS 
    </a>
   </li>
</ul>
<div style='clear:both'></div>
</td></tr> 
<tr><td style="padding: 0px">
<div id="form_inmuebles_mob_form0" style='display: none; width: 1px; height: 0px; overflow: scroll'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_0"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_0" class="scFormTable" width="100%" style="height: 100%;"><?php
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['id_inmuebles']))
           {
               $this->nmgp_cmp_readonly['id_inmuebles'] = 'on';
           }
?>
   <tr>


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
    if (!isset($this->nm_new_label['id_inmuebles']))
    {
        $this->nm_new_label['id_inmuebles'] = "COD.INMUEBLE";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $id_inmuebles = $this->id_inmuebles;
   $sStyleHidden_id_inmuebles = '';
   if (isset($this->nmgp_cmp_hidden['id_inmuebles']) && $this->nmgp_cmp_hidden['id_inmuebles'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['id_inmuebles']);
       $sStyleHidden_id_inmuebles = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_id_inmuebles = 'display: none;';
   $sStyleReadInp_id_inmuebles = '';
   if (/*($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir") || */(isset($this->nmgp_cmp_readonly["id_inmuebles"]) &&  $this->nmgp_cmp_readonly["id_inmuebles"] == "on"))
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['id_inmuebles']);
       $sStyleReadLab_id_inmuebles = '';
       $sStyleReadInp_id_inmuebles = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['id_inmuebles']) && $this->nmgp_cmp_hidden['id_inmuebles'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="id_inmuebles" value="<?php echo $this->form_encode_input($id_inmuebles) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php if ((isset($this->Embutida_form) && $this->Embutida_form) || ($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir")) { ?>

    <TD class="scFormDataOdd css_id_inmuebles_line" id="hidden_field_data_id_inmuebles" style="<?php echo $sStyleHidden_id_inmuebles; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_id_inmuebles_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_id_inmuebles_label"><span id="id_label_id_inmuebles"><?php echo $this->nm_new_label['id_inmuebles']; ?></span></span><br><span id="id_read_on_id_inmuebles" class="css_id_inmuebles_line" style="<?php echo $sStyleReadLab_id_inmuebles; ?>"><?php echo $this->form_encode_input($this->id_inmuebles); ?></span><span id="id_read_off_id_inmuebles" style="<?php echo $sStyleReadInp_id_inmuebles; ?>"><input type="hidden" name="id_inmuebles" value="<?php echo $this->form_encode_input($id_inmuebles) . "\">"?><span id="id_ajax_label_id_inmuebles"><?php echo nl2br($id_inmuebles); ?></span>
</span></span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_id_inmuebles_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_id_inmuebles_text"></span></td></tr></table></td></tr></table> </TD>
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
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['fechaingreso']))
    {
        $this->nm_new_label['fechaingreso'] = "FECHA DE INGRESO";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fechaingreso = $this->fechaingreso;
   $sStyleHidden_fechaingreso = '';
   if (isset($this->nmgp_cmp_hidden['fechaingreso']) && $this->nmgp_cmp_hidden['fechaingreso'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fechaingreso']);
       $sStyleHidden_fechaingreso = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fechaingreso = 'display: none;';
   $sStyleReadInp_fechaingreso = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fechaingreso']) && $this->nmgp_cmp_readonly['fechaingreso'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fechaingreso']);
       $sStyleReadLab_fechaingreso = '';
       $sStyleReadInp_fechaingreso = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fechaingreso']) && $this->nmgp_cmp_hidden['fechaingreso'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fechaingreso" value="<?php echo $this->form_encode_input($fechaingreso) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fechaingreso_line" id="hidden_field_data_fechaingreso" style="<?php echo $sStyleHidden_fechaingreso; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fechaingreso_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fechaingreso_label"><span id="id_label_fechaingreso"><?php echo $this->nm_new_label['fechaingreso']; ?></span></span><br><input type="hidden" name="fechaingreso" value="<?php echo $this->form_encode_input($fechaingreso); ?>"><span id="id_ajax_label_fechaingreso"><?php echo nl2br($fechaingreso); ?></span>
<?php
$tmp_form_data = $this->field_config['fechaingreso']['date_format'];
$tmp_form_data = str_replace('aaaa', 'yyyy', $tmp_form_data);
$tmp_form_data = str_replace('dd'  , $this->Ini->Nm_lang['lang_othr_date_days'], $tmp_form_data);
$tmp_form_data = str_replace('mm'  , $this->Ini->Nm_lang['lang_othr_date_mnth'], $tmp_form_data);
$tmp_form_data = str_replace('yyyy', $this->Ini->Nm_lang['lang_othr_date_year'], $tmp_form_data);
$tmp_form_data = str_replace('hh'  , $this->Ini->Nm_lang['lang_othr_date_hour'], $tmp_form_data);
$tmp_form_data = str_replace('ii'  , $this->Ini->Nm_lang['lang_othr_date_mint'], $tmp_form_data);
$tmp_form_data = str_replace('ss'  , $this->Ini->Nm_lang['lang_othr_date_scnd'], $tmp_form_data);
$tmp_form_data = str_replace(';'   , ' '                                       , $tmp_form_data);
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fechaingreso_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fechaingreso_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['usuario']))
    {
        $this->nm_new_label['usuario'] = "USUARIO";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $usuario = $this->usuario;
   $sStyleHidden_usuario = '';
   if (isset($this->nmgp_cmp_hidden['usuario']) && $this->nmgp_cmp_hidden['usuario'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['usuario']);
       $sStyleHidden_usuario = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_usuario = 'display: none;';
   $sStyleReadInp_usuario = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['usuario']) && $this->nmgp_cmp_readonly['usuario'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['usuario']);
       $sStyleReadLab_usuario = '';
       $sStyleReadInp_usuario = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['usuario']) && $this->nmgp_cmp_hidden['usuario'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="usuario" value="<?php echo $this->form_encode_input($usuario) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_usuario_line" id="hidden_field_data_usuario" style="<?php echo $sStyleHidden_usuario; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_usuario_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_usuario_label"><span id="id_label_usuario"><?php echo $this->nm_new_label['usuario']; ?></span></span><br><input type="hidden" name="usuario" value="<?php echo $this->form_encode_input($usuario); ?>"><span id="id_ajax_label_usuario"><?php echo nl2br($usuario); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_usuario_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_usuario_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['operacion']))
   {
       $this->nm_new_label['operacion'] = "OPERACION";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $operacion = $this->operacion;
   $sStyleHidden_operacion = '';
   if (isset($this->nmgp_cmp_hidden['operacion']) && $this->nmgp_cmp_hidden['operacion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['operacion']);
       $sStyleHidden_operacion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_operacion = 'display: none;';
   $sStyleReadInp_operacion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['operacion']) && $this->nmgp_cmp_readonly['operacion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['operacion']);
       $sStyleReadLab_operacion = '';
       $sStyleReadInp_operacion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['operacion']) && $this->nmgp_cmp_hidden['operacion'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="operacion" value="<?php echo $this->form_encode_input($this->operacion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_operacion_line" id="hidden_field_data_operacion" style="<?php echo $sStyleHidden_operacion; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_operacion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_operacion_label"><span id="id_label_operacion"><?php echo $this->nm_new_label['operacion']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['php_cmp_required']['operacion']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['php_cmp_required']['operacion'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["operacion"]) &&  $this->nmgp_cmp_readonly["operacion"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_operacion']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_operacion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_operacion']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_operacion'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_operacion']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_operacion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_operacion']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_operacion'] = array(); 
    }

   $old_value_id_inmuebles = $this->id_inmuebles;
   $old_value_fechaingreso = $this->fechaingreso;
   $old_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $old_value_valor = $this->valor;
   $old_value_admoninmueble = $this->admoninmueble;
   $old_value_comision = $this->comision;
   $old_value_iva = $this->iva;
   $old_value_porcentaje_seguro = $this->porcentaje_seguro;
   $old_value_empleados_id_empleado = $this->empleados_id_empleado;
   $old_value_propietario_id_propietario = $this->propietario_id_propietario;
   $old_value_metros = $this->metros;
   $old_value_comedor = $this->comedor;
   $old_value_piscina = $this->piscina;
   $old_value_dormitorios = $this->dormitorios;
   $old_value_cocina = $this->cocina;
   $old_value_terraza = $this->terraza;
   $old_value_garaje = $this->garaje;
   $old_value_banos = $this->banos;
   $old_value_estrato = $this->estrato;
   $old_value_jardines = $this->jardines;
   $old_value_llaves = $this->llaves;
   $old_value_patio = $this->patio;
   $old_value_ascensor = $this->ascensor;
   $old_value_closet = $this->closet;
   $old_value_sala = $this->sala;
   $old_value_zlabores = $this->zlabores;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_id_inmuebles = $this->id_inmuebles;
   $unformatted_value_fechaingreso = $this->fechaingreso;
   $unformatted_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $unformatted_value_valor = $this->valor;
   $unformatted_value_admoninmueble = $this->admoninmueble;
   $unformatted_value_comision = $this->comision;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_porcentaje_seguro = $this->porcentaje_seguro;
   $unformatted_value_empleados_id_empleado = $this->empleados_id_empleado;
   $unformatted_value_propietario_id_propietario = $this->propietario_id_propietario;
   $unformatted_value_metros = $this->metros;
   $unformatted_value_comedor = $this->comedor;
   $unformatted_value_piscina = $this->piscina;
   $unformatted_value_dormitorios = $this->dormitorios;
   $unformatted_value_cocina = $this->cocina;
   $unformatted_value_terraza = $this->terraza;
   $unformatted_value_garaje = $this->garaje;
   $unformatted_value_banos = $this->banos;
   $unformatted_value_estrato = $this->estrato;
   $unformatted_value_jardines = $this->jardines;
   $unformatted_value_llaves = $this->llaves;
   $unformatted_value_patio = $this->patio;
   $unformatted_value_ascensor = $this->ascensor;
   $unformatted_value_closet = $this->closet;
   $unformatted_value_sala = $this->sala;
   $unformatted_value_zlabores = $this->zlabores;

   $destino_val_str = "''";
   if (!empty($this->destino))
   {
       if (is_array($this->destino))
       {
           $Tmp_array = $this->destino;
       }
       else
       {
           $Tmp_array = explode(";", $this->destino);
       }
       $destino_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $destino_val_str)
          {
             $destino_val_str .= ", ";
          }
          $destino_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $servicio_publico_val_str = "''";
   if (!empty($this->servicio_publico))
   {
       if (is_array($this->servicio_publico))
       {
           $Tmp_array = $this->servicio_publico;
       }
       else
       {
           $Tmp_array = explode(";", $this->servicio_publico);
       }
       $servicio_publico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $servicio_publico_val_str)
          {
             $servicio_publico_val_str .= ", ";
          }
          $servicio_publico_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_operacion, nombre  FROM operacion  ORDER BY nombre";

   $this->id_inmuebles = $old_value_id_inmuebles;
   $this->fechaingreso = $old_value_fechaingreso;
   $this->ubicacion_id_ubicacion = $old_value_ubicacion_id_ubicacion;
   $this->valor = $old_value_valor;
   $this->admoninmueble = $old_value_admoninmueble;
   $this->comision = $old_value_comision;
   $this->iva = $old_value_iva;
   $this->porcentaje_seguro = $old_value_porcentaje_seguro;
   $this->empleados_id_empleado = $old_value_empleados_id_empleado;
   $this->propietario_id_propietario = $old_value_propietario_id_propietario;
   $this->metros = $old_value_metros;
   $this->comedor = $old_value_comedor;
   $this->piscina = $old_value_piscina;
   $this->dormitorios = $old_value_dormitorios;
   $this->cocina = $old_value_cocina;
   $this->terraza = $old_value_terraza;
   $this->garaje = $old_value_garaje;
   $this->banos = $old_value_banos;
   $this->estrato = $old_value_estrato;
   $this->jardines = $old_value_jardines;
   $this->llaves = $old_value_llaves;
   $this->patio = $old_value_patio;
   $this->ascensor = $old_value_ascensor;
   $this->closet = $old_value_closet;
   $this->sala = $old_value_sala;
   $this->zlabores = $old_value_zlabores;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_operacion'][] = $rs->fields[0];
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
   $operacion_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->operacion_1))
          {
              foreach ($this->operacion_1 as $tmp_operacion)
              {
                  if (trim($tmp_operacion) === trim($cadaselect[1])) { $operacion_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->operacion) === trim($cadaselect[1])) { $operacion_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="operacion" value="<?php echo $this->form_encode_input($operacion) . "\">" . $operacion_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_operacion();
   $x = 0 ; 
   $operacion_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->operacion_1))
          {
              foreach ($this->operacion_1 as $tmp_operacion)
              {
                  if (trim($tmp_operacion) === trim($cadaselect[1])) { $operacion_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->operacion) === trim($cadaselect[1])) { $operacion_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($operacion_look))
          {
              $operacion_look = $this->operacion;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_operacion\" class=\"css_operacion_line\" style=\"" .  $sStyleReadLab_operacion . "\">" . $this->form_encode_input($operacion_look) . "</span><span id=\"id_read_off_operacion\" style=\"" . $sStyleReadInp_operacion . "\">";
   echo " <span id=\"idAjaxSelect_operacion\"><select class=\"sc-js-input scFormObjectOdd css_operacion_obj\" style=\"\" id=\"id_sc_field_operacion\" name=\"operacion\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_operacion'][] = ''; 
   echo "  <option value=\"\"></option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->operacion) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->operacion)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_operacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_operacion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ubicacion_id_ubicacion']))
    {
        $this->nm_new_label['ubicacion_id_ubicacion'] = "LOCALIDAD";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $sStyleHidden_ubicacion_id_ubicacion = '';
   if (isset($this->nmgp_cmp_hidden['ubicacion_id_ubicacion']) && $this->nmgp_cmp_hidden['ubicacion_id_ubicacion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ubicacion_id_ubicacion']);
       $sStyleHidden_ubicacion_id_ubicacion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ubicacion_id_ubicacion = 'display: none;';
   $sStyleReadInp_ubicacion_id_ubicacion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ubicacion_id_ubicacion']) && $this->nmgp_cmp_readonly['ubicacion_id_ubicacion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ubicacion_id_ubicacion']);
       $sStyleReadLab_ubicacion_id_ubicacion = '';
       $sStyleReadInp_ubicacion_id_ubicacion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ubicacion_id_ubicacion']) && $this->nmgp_cmp_hidden['ubicacion_id_ubicacion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ubicacion_id_ubicacion" value="<?php echo $this->form_encode_input($ubicacion_id_ubicacion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ubicacion_id_ubicacion_line" id="hidden_field_data_ubicacion_id_ubicacion" style="<?php echo $sStyleHidden_ubicacion_id_ubicacion; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ubicacion_id_ubicacion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ubicacion_id_ubicacion_label"><span id="id_label_ubicacion_id_ubicacion"><?php echo $this->nm_new_label['ubicacion_id_ubicacion']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['php_cmp_required']['ubicacion_id_ubicacion']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['php_cmp_required']['ubicacion_id_ubicacion'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ubicacion_id_ubicacion"]) &&  $this->nmgp_cmp_readonly["ubicacion_id_ubicacion"] == "on") { 

 ?>
<input type="hidden" name="ubicacion_id_ubicacion" value="<?php echo $this->form_encode_input($ubicacion_id_ubicacion) . "\">" . $ubicacion_id_ubicacion . ""; ?>
<?php } else { ?>

<?php
$aRecData['ubicacion_id_ubicacion'] = $this->ubicacion_id_ubicacion;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_ubicacion_id_ubicacion']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_ubicacion_id_ubicacion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_ubicacion_id_ubicacion']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_ubicacion_id_ubicacion'] = array(); 
    }

   $old_value_id_inmuebles = $this->id_inmuebles;
   $old_value_fechaingreso = $this->fechaingreso;
   $old_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $old_value_valor = $this->valor;
   $old_value_admoninmueble = $this->admoninmueble;
   $old_value_comision = $this->comision;
   $old_value_iva = $this->iva;
   $old_value_porcentaje_seguro = $this->porcentaje_seguro;
   $old_value_empleados_id_empleado = $this->empleados_id_empleado;
   $old_value_propietario_id_propietario = $this->propietario_id_propietario;
   $old_value_metros = $this->metros;
   $old_value_comedor = $this->comedor;
   $old_value_piscina = $this->piscina;
   $old_value_dormitorios = $this->dormitorios;
   $old_value_cocina = $this->cocina;
   $old_value_terraza = $this->terraza;
   $old_value_garaje = $this->garaje;
   $old_value_banos = $this->banos;
   $old_value_estrato = $this->estrato;
   $old_value_jardines = $this->jardines;
   $old_value_llaves = $this->llaves;
   $old_value_patio = $this->patio;
   $old_value_ascensor = $this->ascensor;
   $old_value_closet = $this->closet;
   $old_value_sala = $this->sala;
   $old_value_zlabores = $this->zlabores;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("ubicacion_id_ubicacion");

   $unformatted_value_id_inmuebles = $this->id_inmuebles;
   $unformatted_value_fechaingreso = $this->fechaingreso;
   $unformatted_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $unformatted_value_valor = $this->valor;
   $unformatted_value_admoninmueble = $this->admoninmueble;
   $unformatted_value_comision = $this->comision;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_porcentaje_seguro = $this->porcentaje_seguro;
   $unformatted_value_empleados_id_empleado = $this->empleados_id_empleado;
   $unformatted_value_propietario_id_propietario = $this->propietario_id_propietario;
   $unformatted_value_metros = $this->metros;
   $unformatted_value_comedor = $this->comedor;
   $unformatted_value_piscina = $this->piscina;
   $unformatted_value_dormitorios = $this->dormitorios;
   $unformatted_value_cocina = $this->cocina;
   $unformatted_value_terraza = $this->terraza;
   $unformatted_value_garaje = $this->garaje;
   $unformatted_value_banos = $this->banos;
   $unformatted_value_estrato = $this->estrato;
   $unformatted_value_jardines = $this->jardines;
   $unformatted_value_llaves = $this->llaves;
   $unformatted_value_patio = $this->patio;
   $unformatted_value_ascensor = $this->ascensor;
   $unformatted_value_closet = $this->closet;
   $unformatted_value_sala = $this->sala;
   $unformatted_value_zlabores = $this->zlabores;

   $destino_val_str = "''";
   if (!empty($this->destino))
   {
       if (is_array($this->destino))
       {
           $Tmp_array = $this->destino;
       }
       else
       {
           $Tmp_array = explode(";", $this->destino);
       }
       $destino_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $destino_val_str)
          {
             $destino_val_str .= ", ";
          }
          $destino_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $servicio_publico_val_str = "''";
   if (!empty($this->servicio_publico))
   {
       if (is_array($this->servicio_publico))
       {
           $Tmp_array = $this->servicio_publico;
       }
       else
       {
           $Tmp_array = explode(";", $this->servicio_publico);
       }
       $servicio_publico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $servicio_publico_val_str)
          {
             $servicio_publico_val_str .= ", ";
          }
          $servicio_publico_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT idmunicipios, nombremunicipio FROM municipio WHERE idmunicipios = " . substr($this->Db->qstr($this->ubicacion_id_ubicacion), 1, -1) . " ORDER BY nombremunicipio";

   $this->id_inmuebles = $old_value_id_inmuebles;
   $this->fechaingreso = $old_value_fechaingreso;
   $this->ubicacion_id_ubicacion = $old_value_ubicacion_id_ubicacion;
   $this->valor = $old_value_valor;
   $this->admoninmueble = $old_value_admoninmueble;
   $this->comision = $old_value_comision;
   $this->iva = $old_value_iva;
   $this->porcentaje_seguro = $old_value_porcentaje_seguro;
   $this->empleados_id_empleado = $old_value_empleados_id_empleado;
   $this->propietario_id_propietario = $old_value_propietario_id_propietario;
   $this->metros = $old_value_metros;
   $this->comedor = $old_value_comedor;
   $this->piscina = $old_value_piscina;
   $this->dormitorios = $old_value_dormitorios;
   $this->cocina = $old_value_cocina;
   $this->terraza = $old_value_terraza;
   $this->garaje = $old_value_garaje;
   $this->banos = $old_value_banos;
   $this->estrato = $old_value_estrato;
   $this->jardines = $old_value_jardines;
   $this->llaves = $old_value_llaves;
   $this->patio = $old_value_patio;
   $this->ascensor = $old_value_ascensor;
   $this->closet = $old_value_closet;
   $this->sala = $old_value_sala;
   $this->zlabores = $old_value_zlabores;

   if ('' != $this->ubicacion_id_ubicacion)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_ubicacion_id_ubicacion'][] = $rs->fields[0];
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
$ubicacion_id_ubicacion_look = (isset($aLookup[0][$unformatted_value_ubicacion_id_ubicacion])) ? $aLookup[0][$unformatted_value_ubicacion_id_ubicacion] : $this->ubicacion_id_ubicacion;
?>
<span id="id_read_on_ubicacion_id_ubicacion" class="sc-ui-readonly-ubicacion_id_ubicacion css_ubicacion_id_ubicacion_line" style="<?php echo $sStyleReadLab_ubicacion_id_ubicacion; ?>"><?php echo str_replace("<", "&lt;", $ubicacion_id_ubicacion_look); ?></span><span id="id_read_off_ubicacion_id_ubicacion" style="white-space: nowrap;<?php echo $sStyleReadInp_ubicacion_id_ubicacion; ?>">
 <input class="sc-js-input scFormObjectOdd css_ubicacion_id_ubicacion_obj" style="display: none;" id="id_sc_field_ubicacion_id_ubicacion" type=text name="ubicacion_id_ubicacion" value="<?php echo $this->form_encode_input($ubicacion_id_ubicacion) ?>"
 size=20 style="display: none" alt="{datatype: 'integer', maxLength: 20, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['ubicacion_id_ubicacion']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['ubicacion_id_ubicacion']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['ubicacion_id_ubicacion'] = $this->ubicacion_id_ubicacion;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_ubicacion_id_ubicacion']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_ubicacion_id_ubicacion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_ubicacion_id_ubicacion']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_ubicacion_id_ubicacion'] = array(); 
    }

   $old_value_id_inmuebles = $this->id_inmuebles;
   $old_value_fechaingreso = $this->fechaingreso;
   $old_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $old_value_valor = $this->valor;
   $old_value_admoninmueble = $this->admoninmueble;
   $old_value_comision = $this->comision;
   $old_value_iva = $this->iva;
   $old_value_porcentaje_seguro = $this->porcentaje_seguro;
   $old_value_empleados_id_empleado = $this->empleados_id_empleado;
   $old_value_propietario_id_propietario = $this->propietario_id_propietario;
   $old_value_metros = $this->metros;
   $old_value_comedor = $this->comedor;
   $old_value_piscina = $this->piscina;
   $old_value_dormitorios = $this->dormitorios;
   $old_value_cocina = $this->cocina;
   $old_value_terraza = $this->terraza;
   $old_value_garaje = $this->garaje;
   $old_value_banos = $this->banos;
   $old_value_estrato = $this->estrato;
   $old_value_jardines = $this->jardines;
   $old_value_llaves = $this->llaves;
   $old_value_patio = $this->patio;
   $old_value_ascensor = $this->ascensor;
   $old_value_closet = $this->closet;
   $old_value_sala = $this->sala;
   $old_value_zlabores = $this->zlabores;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("ubicacion_id_ubicacion");

   $unformatted_value_id_inmuebles = $this->id_inmuebles;
   $unformatted_value_fechaingreso = $this->fechaingreso;
   $unformatted_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $unformatted_value_valor = $this->valor;
   $unformatted_value_admoninmueble = $this->admoninmueble;
   $unformatted_value_comision = $this->comision;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_porcentaje_seguro = $this->porcentaje_seguro;
   $unformatted_value_empleados_id_empleado = $this->empleados_id_empleado;
   $unformatted_value_propietario_id_propietario = $this->propietario_id_propietario;
   $unformatted_value_metros = $this->metros;
   $unformatted_value_comedor = $this->comedor;
   $unformatted_value_piscina = $this->piscina;
   $unformatted_value_dormitorios = $this->dormitorios;
   $unformatted_value_cocina = $this->cocina;
   $unformatted_value_terraza = $this->terraza;
   $unformatted_value_garaje = $this->garaje;
   $unformatted_value_banos = $this->banos;
   $unformatted_value_estrato = $this->estrato;
   $unformatted_value_jardines = $this->jardines;
   $unformatted_value_llaves = $this->llaves;
   $unformatted_value_patio = $this->patio;
   $unformatted_value_ascensor = $this->ascensor;
   $unformatted_value_closet = $this->closet;
   $unformatted_value_sala = $this->sala;
   $unformatted_value_zlabores = $this->zlabores;

   $destino_val_str = "''";
   if (!empty($this->destino))
   {
       if (is_array($this->destino))
       {
           $Tmp_array = $this->destino;
       }
       else
       {
           $Tmp_array = explode(";", $this->destino);
       }
       $destino_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $destino_val_str)
          {
             $destino_val_str .= ", ";
          }
          $destino_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $servicio_publico_val_str = "''";
   if (!empty($this->servicio_publico))
   {
       if (is_array($this->servicio_publico))
       {
           $Tmp_array = $this->servicio_publico;
       }
       else
       {
           $Tmp_array = explode(";", $this->servicio_publico);
       }
       $servicio_publico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $servicio_publico_val_str)
          {
             $servicio_publico_val_str .= ", ";
          }
          $servicio_publico_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT idmunicipios, nombremunicipio FROM municipio WHERE idmunicipios = " . substr($this->Db->qstr($this->ubicacion_id_ubicacion), 1, -1) . " ORDER BY nombremunicipio";

   $this->id_inmuebles = $old_value_id_inmuebles;
   $this->fechaingreso = $old_value_fechaingreso;
   $this->ubicacion_id_ubicacion = $old_value_ubicacion_id_ubicacion;
   $this->valor = $old_value_valor;
   $this->admoninmueble = $old_value_admoninmueble;
   $this->comision = $old_value_comision;
   $this->iva = $old_value_iva;
   $this->porcentaje_seguro = $old_value_porcentaje_seguro;
   $this->empleados_id_empleado = $old_value_empleados_id_empleado;
   $this->propietario_id_propietario = $old_value_propietario_id_propietario;
   $this->metros = $old_value_metros;
   $this->comedor = $old_value_comedor;
   $this->piscina = $old_value_piscina;
   $this->dormitorios = $old_value_dormitorios;
   $this->cocina = $old_value_cocina;
   $this->terraza = $old_value_terraza;
   $this->garaje = $old_value_garaje;
   $this->banos = $old_value_banos;
   $this->estrato = $old_value_estrato;
   $this->jardines = $old_value_jardines;
   $this->llaves = $old_value_llaves;
   $this->patio = $old_value_patio;
   $this->ascensor = $old_value_ascensor;
   $this->closet = $old_value_closet;
   $this->sala = $old_value_sala;
   $this->zlabores = $old_value_zlabores;

   if ('' != $this->ubicacion_id_ubicacion)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_ubicacion_id_ubicacion'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_ubicacion_id_ubicacion])) ? $aLookup[0][$unformatted_value_ubicacion_id_ubicacion] : '';
?>
<input type="text" id="id_ac_ubicacion_id_ubicacion" name="ubicacion_id_ubicacion_autocomp" class="scFormObjectOdd sc-ui-autocomp-ubicacion_id_ubicacion css_ubicacion_id_ubicacion_obj" size="30" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 20, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['ubicacion_id_ubicacion']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['ubicacion_id_ubicacion']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ubicacion_id_ubicacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ubicacion_id_ubicacion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['area_id_zona']))
   {
       $this->nm_new_label['area_id_zona'] = "ZONA";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $area_id_zona = $this->area_id_zona;
   $sStyleHidden_area_id_zona = '';
   if (isset($this->nmgp_cmp_hidden['area_id_zona']) && $this->nmgp_cmp_hidden['area_id_zona'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['area_id_zona']);
       $sStyleHidden_area_id_zona = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_area_id_zona = 'display: none;';
   $sStyleReadInp_area_id_zona = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['area_id_zona']) && $this->nmgp_cmp_readonly['area_id_zona'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['area_id_zona']);
       $sStyleReadLab_area_id_zona = '';
       $sStyleReadInp_area_id_zona = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['area_id_zona']) && $this->nmgp_cmp_hidden['area_id_zona'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="area_id_zona" value="<?php echo $this->form_encode_input($this->area_id_zona) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_area_id_zona_line" id="hidden_field_data_area_id_zona" style="<?php echo $sStyleHidden_area_id_zona; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_area_id_zona_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_area_id_zona_label"><span id="id_label_area_id_zona"><?php echo $this->nm_new_label['area_id_zona']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['php_cmp_required']['area_id_zona']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['php_cmp_required']['area_id_zona'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["area_id_zona"]) &&  $this->nmgp_cmp_readonly["area_id_zona"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_area_id_zona']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_area_id_zona'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_area_id_zona']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_area_id_zona'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_area_id_zona']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_area_id_zona'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_area_id_zona']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_area_id_zona'] = array(); 
    }

   $old_value_id_inmuebles = $this->id_inmuebles;
   $old_value_fechaingreso = $this->fechaingreso;
   $old_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $old_value_valor = $this->valor;
   $old_value_admoninmueble = $this->admoninmueble;
   $old_value_comision = $this->comision;
   $old_value_iva = $this->iva;
   $old_value_porcentaje_seguro = $this->porcentaje_seguro;
   $old_value_empleados_id_empleado = $this->empleados_id_empleado;
   $old_value_propietario_id_propietario = $this->propietario_id_propietario;
   $old_value_metros = $this->metros;
   $old_value_comedor = $this->comedor;
   $old_value_piscina = $this->piscina;
   $old_value_dormitorios = $this->dormitorios;
   $old_value_cocina = $this->cocina;
   $old_value_terraza = $this->terraza;
   $old_value_garaje = $this->garaje;
   $old_value_banos = $this->banos;
   $old_value_estrato = $this->estrato;
   $old_value_jardines = $this->jardines;
   $old_value_llaves = $this->llaves;
   $old_value_patio = $this->patio;
   $old_value_ascensor = $this->ascensor;
   $old_value_closet = $this->closet;
   $old_value_sala = $this->sala;
   $old_value_zlabores = $this->zlabores;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_id_inmuebles = $this->id_inmuebles;
   $unformatted_value_fechaingreso = $this->fechaingreso;
   $unformatted_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $unformatted_value_valor = $this->valor;
   $unformatted_value_admoninmueble = $this->admoninmueble;
   $unformatted_value_comision = $this->comision;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_porcentaje_seguro = $this->porcentaje_seguro;
   $unformatted_value_empleados_id_empleado = $this->empleados_id_empleado;
   $unformatted_value_propietario_id_propietario = $this->propietario_id_propietario;
   $unformatted_value_metros = $this->metros;
   $unformatted_value_comedor = $this->comedor;
   $unformatted_value_piscina = $this->piscina;
   $unformatted_value_dormitorios = $this->dormitorios;
   $unformatted_value_cocina = $this->cocina;
   $unformatted_value_terraza = $this->terraza;
   $unformatted_value_garaje = $this->garaje;
   $unformatted_value_banos = $this->banos;
   $unformatted_value_estrato = $this->estrato;
   $unformatted_value_jardines = $this->jardines;
   $unformatted_value_llaves = $this->llaves;
   $unformatted_value_patio = $this->patio;
   $unformatted_value_ascensor = $this->ascensor;
   $unformatted_value_closet = $this->closet;
   $unformatted_value_sala = $this->sala;
   $unformatted_value_zlabores = $this->zlabores;

   $destino_val_str = "''";
   if (!empty($this->destino))
   {
       if (is_array($this->destino))
       {
           $Tmp_array = $this->destino;
       }
       else
       {
           $Tmp_array = explode(";", $this->destino);
       }
       $destino_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $destino_val_str)
          {
             $destino_val_str .= ", ";
          }
          $destino_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $servicio_publico_val_str = "''";
   if (!empty($this->servicio_publico))
   {
       if (is_array($this->servicio_publico))
       {
           $Tmp_array = $this->servicio_publico;
       }
       else
       {
           $Tmp_array = explode(";", $this->servicio_publico);
       }
       $servicio_publico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $servicio_publico_val_str)
          {
             $servicio_publico_val_str .= ", ";
          }
          $servicio_publico_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT ID_Zona, Zona  FROM area  ORDER BY Zona";

   $this->id_inmuebles = $old_value_id_inmuebles;
   $this->fechaingreso = $old_value_fechaingreso;
   $this->ubicacion_id_ubicacion = $old_value_ubicacion_id_ubicacion;
   $this->valor = $old_value_valor;
   $this->admoninmueble = $old_value_admoninmueble;
   $this->comision = $old_value_comision;
   $this->iva = $old_value_iva;
   $this->porcentaje_seguro = $old_value_porcentaje_seguro;
   $this->empleados_id_empleado = $old_value_empleados_id_empleado;
   $this->propietario_id_propietario = $old_value_propietario_id_propietario;
   $this->metros = $old_value_metros;
   $this->comedor = $old_value_comedor;
   $this->piscina = $old_value_piscina;
   $this->dormitorios = $old_value_dormitorios;
   $this->cocina = $old_value_cocina;
   $this->terraza = $old_value_terraza;
   $this->garaje = $old_value_garaje;
   $this->banos = $old_value_banos;
   $this->estrato = $old_value_estrato;
   $this->jardines = $old_value_jardines;
   $this->llaves = $old_value_llaves;
   $this->patio = $old_value_patio;
   $this->ascensor = $old_value_ascensor;
   $this->closet = $old_value_closet;
   $this->sala = $old_value_sala;
   $this->zlabores = $old_value_zlabores;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_area_id_zona'][] = $rs->fields[0];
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
   $area_id_zona_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->area_id_zona_1))
          {
              foreach ($this->area_id_zona_1 as $tmp_area_id_zona)
              {
                  if (trim($tmp_area_id_zona) === trim($cadaselect[1])) { $area_id_zona_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->area_id_zona) === trim($cadaselect[1])) { $area_id_zona_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="area_id_zona" value="<?php echo $this->form_encode_input($area_id_zona) . "\">" . $area_id_zona_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_area_id_zona();
   $x = 0 ; 
   $area_id_zona_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->area_id_zona_1))
          {
              foreach ($this->area_id_zona_1 as $tmp_area_id_zona)
              {
                  if (trim($tmp_area_id_zona) === trim($cadaselect[1])) { $area_id_zona_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->area_id_zona) === trim($cadaselect[1])) { $area_id_zona_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($area_id_zona_look))
          {
              $area_id_zona_look = $this->area_id_zona;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_area_id_zona\" class=\"css_area_id_zona_line\" style=\"" .  $sStyleReadLab_area_id_zona . "\">" . $this->form_encode_input($area_id_zona_look) . "</span><span id=\"id_read_off_area_id_zona\" style=\"" . $sStyleReadInp_area_id_zona . "\">";
   echo " <span id=\"idAjaxSelect_area_id_zona\"><select class=\"sc-js-input scFormObjectOdd css_area_id_zona_obj\" style=\"\" id=\"id_sc_field_area_id_zona\" name=\"area_id_zona\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_area_id_zona'][] = ''; 
   echo "  <option value=\"\"></option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->area_id_zona) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->area_id_zona)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_area_id_zona_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_area_id_zona_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['propiedad_id_propiedad']))
   {
       $this->nm_new_label['propiedad_id_propiedad'] = "TIPO DE INMUEBLE";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $propiedad_id_propiedad = $this->propiedad_id_propiedad;
   $sStyleHidden_propiedad_id_propiedad = '';
   if (isset($this->nmgp_cmp_hidden['propiedad_id_propiedad']) && $this->nmgp_cmp_hidden['propiedad_id_propiedad'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['propiedad_id_propiedad']);
       $sStyleHidden_propiedad_id_propiedad = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_propiedad_id_propiedad = 'display: none;';
   $sStyleReadInp_propiedad_id_propiedad = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['propiedad_id_propiedad']) && $this->nmgp_cmp_readonly['propiedad_id_propiedad'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['propiedad_id_propiedad']);
       $sStyleReadLab_propiedad_id_propiedad = '';
       $sStyleReadInp_propiedad_id_propiedad = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['propiedad_id_propiedad']) && $this->nmgp_cmp_hidden['propiedad_id_propiedad'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="propiedad_id_propiedad" value="<?php echo $this->form_encode_input($this->propiedad_id_propiedad) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_propiedad_id_propiedad_line" id="hidden_field_data_propiedad_id_propiedad" style="<?php echo $sStyleHidden_propiedad_id_propiedad; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_propiedad_id_propiedad_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_propiedad_id_propiedad_label"><span id="id_label_propiedad_id_propiedad"><?php echo $this->nm_new_label['propiedad_id_propiedad']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['php_cmp_required']['propiedad_id_propiedad']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['php_cmp_required']['propiedad_id_propiedad'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["propiedad_id_propiedad"]) &&  $this->nmgp_cmp_readonly["propiedad_id_propiedad"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_propiedad_id_propiedad']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_propiedad_id_propiedad'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_propiedad_id_propiedad']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_propiedad_id_propiedad'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_propiedad_id_propiedad']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_propiedad_id_propiedad'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_propiedad_id_propiedad']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_propiedad_id_propiedad'] = array(); 
    }

   $old_value_id_inmuebles = $this->id_inmuebles;
   $old_value_fechaingreso = $this->fechaingreso;
   $old_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $old_value_valor = $this->valor;
   $old_value_admoninmueble = $this->admoninmueble;
   $old_value_comision = $this->comision;
   $old_value_iva = $this->iva;
   $old_value_porcentaje_seguro = $this->porcentaje_seguro;
   $old_value_empleados_id_empleado = $this->empleados_id_empleado;
   $old_value_propietario_id_propietario = $this->propietario_id_propietario;
   $old_value_metros = $this->metros;
   $old_value_comedor = $this->comedor;
   $old_value_piscina = $this->piscina;
   $old_value_dormitorios = $this->dormitorios;
   $old_value_cocina = $this->cocina;
   $old_value_terraza = $this->terraza;
   $old_value_garaje = $this->garaje;
   $old_value_banos = $this->banos;
   $old_value_estrato = $this->estrato;
   $old_value_jardines = $this->jardines;
   $old_value_llaves = $this->llaves;
   $old_value_patio = $this->patio;
   $old_value_ascensor = $this->ascensor;
   $old_value_closet = $this->closet;
   $old_value_sala = $this->sala;
   $old_value_zlabores = $this->zlabores;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_id_inmuebles = $this->id_inmuebles;
   $unformatted_value_fechaingreso = $this->fechaingreso;
   $unformatted_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $unformatted_value_valor = $this->valor;
   $unformatted_value_admoninmueble = $this->admoninmueble;
   $unformatted_value_comision = $this->comision;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_porcentaje_seguro = $this->porcentaje_seguro;
   $unformatted_value_empleados_id_empleado = $this->empleados_id_empleado;
   $unformatted_value_propietario_id_propietario = $this->propietario_id_propietario;
   $unformatted_value_metros = $this->metros;
   $unformatted_value_comedor = $this->comedor;
   $unformatted_value_piscina = $this->piscina;
   $unformatted_value_dormitorios = $this->dormitorios;
   $unformatted_value_cocina = $this->cocina;
   $unformatted_value_terraza = $this->terraza;
   $unformatted_value_garaje = $this->garaje;
   $unformatted_value_banos = $this->banos;
   $unformatted_value_estrato = $this->estrato;
   $unformatted_value_jardines = $this->jardines;
   $unformatted_value_llaves = $this->llaves;
   $unformatted_value_patio = $this->patio;
   $unformatted_value_ascensor = $this->ascensor;
   $unformatted_value_closet = $this->closet;
   $unformatted_value_sala = $this->sala;
   $unformatted_value_zlabores = $this->zlabores;

   $destino_val_str = "''";
   if (!empty($this->destino))
   {
       if (is_array($this->destino))
       {
           $Tmp_array = $this->destino;
       }
       else
       {
           $Tmp_array = explode(";", $this->destino);
       }
       $destino_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $destino_val_str)
          {
             $destino_val_str .= ", ";
          }
          $destino_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $servicio_publico_val_str = "''";
   if (!empty($this->servicio_publico))
   {
       if (is_array($this->servicio_publico))
       {
           $Tmp_array = $this->servicio_publico;
       }
       else
       {
           $Tmp_array = explode(";", $this->servicio_publico);
       }
       $servicio_publico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $servicio_publico_val_str)
          {
             $servicio_publico_val_str .= ", ";
          }
          $servicio_publico_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT ID_PROPIEDAD, TIPO  FROM propiedad  ORDER BY TIPO";

   $this->id_inmuebles = $old_value_id_inmuebles;
   $this->fechaingreso = $old_value_fechaingreso;
   $this->ubicacion_id_ubicacion = $old_value_ubicacion_id_ubicacion;
   $this->valor = $old_value_valor;
   $this->admoninmueble = $old_value_admoninmueble;
   $this->comision = $old_value_comision;
   $this->iva = $old_value_iva;
   $this->porcentaje_seguro = $old_value_porcentaje_seguro;
   $this->empleados_id_empleado = $old_value_empleados_id_empleado;
   $this->propietario_id_propietario = $old_value_propietario_id_propietario;
   $this->metros = $old_value_metros;
   $this->comedor = $old_value_comedor;
   $this->piscina = $old_value_piscina;
   $this->dormitorios = $old_value_dormitorios;
   $this->cocina = $old_value_cocina;
   $this->terraza = $old_value_terraza;
   $this->garaje = $old_value_garaje;
   $this->banos = $old_value_banos;
   $this->estrato = $old_value_estrato;
   $this->jardines = $old_value_jardines;
   $this->llaves = $old_value_llaves;
   $this->patio = $old_value_patio;
   $this->ascensor = $old_value_ascensor;
   $this->closet = $old_value_closet;
   $this->sala = $old_value_sala;
   $this->zlabores = $old_value_zlabores;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_propiedad_id_propiedad'][] = $rs->fields[0];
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
   $propiedad_id_propiedad_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->propiedad_id_propiedad_1))
          {
              foreach ($this->propiedad_id_propiedad_1 as $tmp_propiedad_id_propiedad)
              {
                  if (trim($tmp_propiedad_id_propiedad) === trim($cadaselect[1])) { $propiedad_id_propiedad_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->propiedad_id_propiedad) === trim($cadaselect[1])) { $propiedad_id_propiedad_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="propiedad_id_propiedad" value="<?php echo $this->form_encode_input($propiedad_id_propiedad) . "\">" . $propiedad_id_propiedad_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_propiedad_id_propiedad();
   $x = 0 ; 
   $propiedad_id_propiedad_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->propiedad_id_propiedad_1))
          {
              foreach ($this->propiedad_id_propiedad_1 as $tmp_propiedad_id_propiedad)
              {
                  if (trim($tmp_propiedad_id_propiedad) === trim($cadaselect[1])) { $propiedad_id_propiedad_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->propiedad_id_propiedad) === trim($cadaselect[1])) { $propiedad_id_propiedad_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($propiedad_id_propiedad_look))
          {
              $propiedad_id_propiedad_look = $this->propiedad_id_propiedad;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_propiedad_id_propiedad\" class=\"css_propiedad_id_propiedad_line\" style=\"" .  $sStyleReadLab_propiedad_id_propiedad . "\">" . $this->form_encode_input($propiedad_id_propiedad_look) . "</span><span id=\"id_read_off_propiedad_id_propiedad\" style=\"" . $sStyleReadInp_propiedad_id_propiedad . "\">";
   echo " <span id=\"idAjaxSelect_propiedad_id_propiedad\"><select class=\"sc-js-input scFormObjectOdd css_propiedad_id_propiedad_obj\" style=\"\" id=\"id_sc_field_propiedad_id_propiedad\" name=\"propiedad_id_propiedad\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_propiedad_id_propiedad'][] = ''; 
   echo "  <option value=\"\"></option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->propiedad_id_propiedad) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->propiedad_id_propiedad)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_propiedad_id_propiedad_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_propiedad_id_propiedad_text"></span></td></tr></table></td></tr></table> </TD>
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
        $this->nm_new_label['direccion'] = "DIRECCION";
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
 size=50 maxlength=255 alt="{datatype: 'text', maxLength: 255, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_direccion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_direccion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['destino']))
   {
       $this->nm_new_label['destino'] = "DESTINO";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $destino = $this->destino;
   $sStyleHidden_destino = '';
   if (isset($this->nmgp_cmp_hidden['destino']) && $this->nmgp_cmp_hidden['destino'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['destino']);
       $sStyleHidden_destino = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_destino = 'display: none;';
   $sStyleReadInp_destino = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['destino']) && $this->nmgp_cmp_readonly['destino'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['destino']);
       $sStyleReadLab_destino = '';
       $sStyleReadInp_destino = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['destino']) && $this->nmgp_cmp_hidden['destino'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="destino" value="<?php echo $this->form_encode_input($this->destino) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->destino_1 = explode(";", trim($this->destino));
  } 
  else
  {
      if (empty($this->destino))
      {
          $this->destino_1 = array(); 
      } 
      else
      {
          $this->destino_1 = $this->destino; 
          $this->destino= ""; 
          foreach ($this->destino_1 as $cada_destino)
          {
             if (!empty($this->destino))
             {
                 $this->destino.= ";"; 
             } 
             $this->destino.= $cada_destino; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_destino_line" id="hidden_field_data_destino" style="<?php echo $sStyleHidden_destino; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_destino_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_destino_label"><span id="id_label_destino"><?php echo $this->nm_new_label['destino']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["destino"]) &&  $this->nmgp_cmp_readonly["destino"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_destino']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_destino'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_destino']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_destino'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_destino']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_destino'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_destino']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_destino'] = array(); 
    }

   $old_value_id_inmuebles = $this->id_inmuebles;
   $old_value_fechaingreso = $this->fechaingreso;
   $old_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $old_value_valor = $this->valor;
   $old_value_admoninmueble = $this->admoninmueble;
   $old_value_comision = $this->comision;
   $old_value_iva = $this->iva;
   $old_value_porcentaje_seguro = $this->porcentaje_seguro;
   $old_value_empleados_id_empleado = $this->empleados_id_empleado;
   $old_value_propietario_id_propietario = $this->propietario_id_propietario;
   $old_value_metros = $this->metros;
   $old_value_comedor = $this->comedor;
   $old_value_piscina = $this->piscina;
   $old_value_dormitorios = $this->dormitorios;
   $old_value_cocina = $this->cocina;
   $old_value_terraza = $this->terraza;
   $old_value_garaje = $this->garaje;
   $old_value_banos = $this->banos;
   $old_value_estrato = $this->estrato;
   $old_value_jardines = $this->jardines;
   $old_value_llaves = $this->llaves;
   $old_value_patio = $this->patio;
   $old_value_ascensor = $this->ascensor;
   $old_value_closet = $this->closet;
   $old_value_sala = $this->sala;
   $old_value_zlabores = $this->zlabores;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_id_inmuebles = $this->id_inmuebles;
   $unformatted_value_fechaingreso = $this->fechaingreso;
   $unformatted_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $unformatted_value_valor = $this->valor;
   $unformatted_value_admoninmueble = $this->admoninmueble;
   $unformatted_value_comision = $this->comision;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_porcentaje_seguro = $this->porcentaje_seguro;
   $unformatted_value_empleados_id_empleado = $this->empleados_id_empleado;
   $unformatted_value_propietario_id_propietario = $this->propietario_id_propietario;
   $unformatted_value_metros = $this->metros;
   $unformatted_value_comedor = $this->comedor;
   $unformatted_value_piscina = $this->piscina;
   $unformatted_value_dormitorios = $this->dormitorios;
   $unformatted_value_cocina = $this->cocina;
   $unformatted_value_terraza = $this->terraza;
   $unformatted_value_garaje = $this->garaje;
   $unformatted_value_banos = $this->banos;
   $unformatted_value_estrato = $this->estrato;
   $unformatted_value_jardines = $this->jardines;
   $unformatted_value_llaves = $this->llaves;
   $unformatted_value_patio = $this->patio;
   $unformatted_value_ascensor = $this->ascensor;
   $unformatted_value_closet = $this->closet;
   $unformatted_value_sala = $this->sala;
   $unformatted_value_zlabores = $this->zlabores;

   $destino_val_str = "''";
   if (!empty($this->destino))
   {
       if (is_array($this->destino))
       {
           $Tmp_array = $this->destino;
       }
       else
       {
           $Tmp_array = explode(";", $this->destino);
       }
       $destino_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $destino_val_str)
          {
             $destino_val_str .= ", ";
          }
          $destino_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $servicio_publico_val_str = "''";
   if (!empty($this->servicio_publico))
   {
       if (is_array($this->servicio_publico))
       {
           $Tmp_array = $this->servicio_publico;
       }
       else
       {
           $Tmp_array = explode(";", $this->servicio_publico);
       }
       $servicio_publico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $servicio_publico_val_str)
          {
             $servicio_publico_val_str .= ", ";
          }
          $servicio_publico_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_destino, descripcion  FROM destino_inmueble  ORDER BY descripcion";

   $this->id_inmuebles = $old_value_id_inmuebles;
   $this->fechaingreso = $old_value_fechaingreso;
   $this->ubicacion_id_ubicacion = $old_value_ubicacion_id_ubicacion;
   $this->valor = $old_value_valor;
   $this->admoninmueble = $old_value_admoninmueble;
   $this->comision = $old_value_comision;
   $this->iva = $old_value_iva;
   $this->porcentaje_seguro = $old_value_porcentaje_seguro;
   $this->empleados_id_empleado = $old_value_empleados_id_empleado;
   $this->propietario_id_propietario = $old_value_propietario_id_propietario;
   $this->metros = $old_value_metros;
   $this->comedor = $old_value_comedor;
   $this->piscina = $old_value_piscina;
   $this->dormitorios = $old_value_dormitorios;
   $this->cocina = $old_value_cocina;
   $this->terraza = $old_value_terraza;
   $this->garaje = $old_value_garaje;
   $this->banos = $old_value_banos;
   $this->estrato = $old_value_estrato;
   $this->jardines = $old_value_jardines;
   $this->llaves = $old_value_llaves;
   $this->patio = $old_value_patio;
   $this->ascensor = $old_value_ascensor;
   $this->closet = $old_value_closet;
   $this->sala = $old_value_sala;
   $this->zlabores = $old_value_zlabores;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_destino'][] = $rs->fields[0];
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
   $destino_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->destino_1))
          {
              foreach ($this->destino_1 as $tmp_destino)
              {
                  if (trim($tmp_destino) === trim($cadaselect[1])) { $destino_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->destino) === trim($cadaselect[1])) { $destino_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="destino" value="<?php echo $this->form_encode_input($destino) . "\">" . $destino_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_destino();
   $x = 0 ; 
   $destino_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->destino_1))
          {
              foreach ($this->destino_1 as $tmp_destino)
              {
                  if (trim($tmp_destino) === trim($cadaselect[1])) { $destino_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->destino) === trim($cadaselect[1])) { $destino_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_destino\" class=\"css_destino_line\" style=\"" .  $sStyleReadLab_destino . "\">" . $this->form_encode_input($destino_look) . "</span><span id=\"id_read_off_destino\" class=\"css_destino_line\" style=\"" . $sStyleReadInp_destino . "\">";
   echo "<div id=\"idAjaxCheckbox_destino\" class=\"css_destino_line\" style=\"display: inline-block\">\r\n";
   $y = 0 ; 
   echo "<table cellspacing=0 cellpadding=0 border=0>\r\n";
   echo " <tr>\r\n";
   unset($cadacheck); 
   while (!empty($todo[$x])) 
   {
          $cadacheck = explode("?#?", $todo[$x]) ; 
          if ($y == 3)
          {
              echo " </tr>\r\n";
              echo " <tr>\r\n";
              $y = 0;
          }
          echo "  <td class=\"scFormDataFontOdd  css_destino_line\">\r\n";
          $tempOptionId = "id-opt-destino-" . $x;
          echo "      <input type=checkbox id=\"" . $tempOptionId . "\" class=\"sc-ui-checkbox-destino sc-ui-checkbox-destino\" name=\"destino[]\" value=\"$cadacheck[1]\"" ; 
          foreach ($this->destino_1 as $Dados)
          {
              if ($Dados === $cadacheck[1])
              {
                  echo " checked" ; 
                  break;
              }
          }
          if (strtoupper($cadacheck[2]) == "S") 
          {
              if (empty($this->destino)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_destino_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_destino_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['mat_inmo']))
    {
        $this->nm_new_label['mat_inmo'] = "MATRICULA IMOBILIARIA";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $mat_inmo = $this->mat_inmo;
   $sStyleHidden_mat_inmo = '';
   if (isset($this->nmgp_cmp_hidden['mat_inmo']) && $this->nmgp_cmp_hidden['mat_inmo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['mat_inmo']);
       $sStyleHidden_mat_inmo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_mat_inmo = 'display: none;';
   $sStyleReadInp_mat_inmo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['mat_inmo']) && $this->nmgp_cmp_readonly['mat_inmo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['mat_inmo']);
       $sStyleReadLab_mat_inmo = '';
       $sStyleReadInp_mat_inmo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['mat_inmo']) && $this->nmgp_cmp_hidden['mat_inmo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="mat_inmo" value="<?php echo $this->form_encode_input($mat_inmo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_mat_inmo_line" id="hidden_field_data_mat_inmo" style="<?php echo $sStyleHidden_mat_inmo; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_mat_inmo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_mat_inmo_label"><span id="id_label_mat_inmo"><?php echo $this->nm_new_label['mat_inmo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["mat_inmo"]) &&  $this->nmgp_cmp_readonly["mat_inmo"] == "on") { 

 ?>
<input type="hidden" name="mat_inmo" value="<?php echo $this->form_encode_input($mat_inmo) . "\">" . $mat_inmo . ""; ?>
<?php } else { ?>
<span id="id_read_on_mat_inmo" class="sc-ui-readonly-mat_inmo css_mat_inmo_line" style="<?php echo $sStyleReadLab_mat_inmo; ?>"><?php echo $this->form_encode_input($this->mat_inmo); ?></span><span id="id_read_off_mat_inmo" style="white-space: nowrap;<?php echo $sStyleReadInp_mat_inmo; ?>">
 <input class="sc-js-input scFormObjectOdd css_mat_inmo_obj" style="" id="id_sc_field_mat_inmo" type=text name="mat_inmo" value="<?php echo $this->form_encode_input($mat_inmo) ?>"
 size=30 maxlength=30 alt="{datatype: 'text', maxLength: 30, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_mat_inmo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_mat_inmo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cedula_cat']))
    {
        $this->nm_new_label['cedula_cat'] = "CEDULA CATASTRAL";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cedula_cat = $this->cedula_cat;
   $sStyleHidden_cedula_cat = '';
   if (isset($this->nmgp_cmp_hidden['cedula_cat']) && $this->nmgp_cmp_hidden['cedula_cat'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cedula_cat']);
       $sStyleHidden_cedula_cat = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cedula_cat = 'display: none;';
   $sStyleReadInp_cedula_cat = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cedula_cat']) && $this->nmgp_cmp_readonly['cedula_cat'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cedula_cat']);
       $sStyleReadLab_cedula_cat = '';
       $sStyleReadInp_cedula_cat = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cedula_cat']) && $this->nmgp_cmp_hidden['cedula_cat'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cedula_cat" value="<?php echo $this->form_encode_input($cedula_cat) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cedula_cat_line" id="hidden_field_data_cedula_cat" style="<?php echo $sStyleHidden_cedula_cat; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cedula_cat_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cedula_cat_label"><span id="id_label_cedula_cat"><?php echo $this->nm_new_label['cedula_cat']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cedula_cat"]) &&  $this->nmgp_cmp_readonly["cedula_cat"] == "on") { 

 ?>
<input type="hidden" name="cedula_cat" value="<?php echo $this->form_encode_input($cedula_cat) . "\">" . $cedula_cat . ""; ?>
<?php } else { ?>
<span id="id_read_on_cedula_cat" class="sc-ui-readonly-cedula_cat css_cedula_cat_line" style="<?php echo $sStyleReadLab_cedula_cat; ?>"><?php echo $this->form_encode_input($this->cedula_cat); ?></span><span id="id_read_off_cedula_cat" style="white-space: nowrap;<?php echo $sStyleReadInp_cedula_cat; ?>">
 <input class="sc-js-input scFormObjectOdd css_cedula_cat_obj" style="" id="id_sc_field_cedula_cat" type=text name="cedula_cat" value="<?php echo $this->form_encode_input($cedula_cat) ?>"
 size=50 maxlength=100 alt="{datatype: 'text', maxLength: 100, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cedula_cat_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cedula_cat_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_cedula_cat_dumb = ('' == $sStyleHidden_cedula_cat) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_cedula_cat_dumb" style="<?php echo $sStyleHidden_cedula_cat_dumb; ?>"></TD>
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
    if (!isset($this->nm_new_label['valor']))
    {
        $this->nm_new_label['valor'] = "VR. CANON";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $valor = $this->valor;
   $sStyleHidden_valor = '';
   if (isset($this->nmgp_cmp_hidden['valor']) && $this->nmgp_cmp_hidden['valor'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['valor']);
       $sStyleHidden_valor = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_valor = 'display: none;';
   $sStyleReadInp_valor = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['valor']) && $this->nmgp_cmp_readonly['valor'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['valor']);
       $sStyleReadLab_valor = '';
       $sStyleReadInp_valor = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['valor']) && $this->nmgp_cmp_hidden['valor'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="valor" value="<?php echo $this->form_encode_input($valor) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_valor_line" id="hidden_field_data_valor" style="<?php echo $sStyleHidden_valor; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_valor_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_valor_label"><span id="id_label_valor"><?php echo $this->nm_new_label['valor']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["valor"]) &&  $this->nmgp_cmp_readonly["valor"] == "on") { 

 ?>
<input type="hidden" name="valor" value="<?php echo $this->form_encode_input($valor) . "\">" . $valor . ""; ?>
<?php } else { ?>
<span id="id_read_on_valor" class="sc-ui-readonly-valor css_valor_line" style="<?php echo $sStyleReadLab_valor; ?>"><?php echo $this->form_encode_input($this->valor); ?></span><span id="id_read_off_valor" style="white-space: nowrap;<?php echo $sStyleReadInp_valor; ?>">
 <input class="sc-js-input scFormObjectOdd css_valor_obj" style="" id="id_sc_field_valor" type=text name="valor" value="<?php echo $this->form_encode_input($valor) ?>"
 size=10 alt="{datatype: 'currency', currencySymbol: '<?php echo $this->field_config['valor']['symbol_mon']; ?>', currencyPosition: '<?php echo ((1 == $this->field_config['valor']['format_pos'] || 3 == $this->field_config['valor']['format_pos']) ? 'left' : 'right'); ?>', maxLength: 10, precision: 0, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['valor']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['valor']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['valor']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_valor_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_valor_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['admoninmueble']))
    {
        $this->nm_new_label['admoninmueble'] = "VR. ADMON";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $admoninmueble = $this->admoninmueble;
   $sStyleHidden_admoninmueble = '';
   if (isset($this->nmgp_cmp_hidden['admoninmueble']) && $this->nmgp_cmp_hidden['admoninmueble'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['admoninmueble']);
       $sStyleHidden_admoninmueble = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_admoninmueble = 'display: none;';
   $sStyleReadInp_admoninmueble = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['admoninmueble']) && $this->nmgp_cmp_readonly['admoninmueble'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['admoninmueble']);
       $sStyleReadLab_admoninmueble = '';
       $sStyleReadInp_admoninmueble = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['admoninmueble']) && $this->nmgp_cmp_hidden['admoninmueble'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="admoninmueble" value="<?php echo $this->form_encode_input($admoninmueble) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_admoninmueble_line" id="hidden_field_data_admoninmueble" style="<?php echo $sStyleHidden_admoninmueble; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_admoninmueble_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_admoninmueble_label"><span id="id_label_admoninmueble"><?php echo $this->nm_new_label['admoninmueble']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["admoninmueble"]) &&  $this->nmgp_cmp_readonly["admoninmueble"] == "on") { 

 ?>
<input type="hidden" name="admoninmueble" value="<?php echo $this->form_encode_input($admoninmueble) . "\">" . $admoninmueble . ""; ?>
<?php } else { ?>
<span id="id_read_on_admoninmueble" class="sc-ui-readonly-admoninmueble css_admoninmueble_line" style="<?php echo $sStyleReadLab_admoninmueble; ?>"><?php echo $this->form_encode_input($this->admoninmueble); ?></span><span id="id_read_off_admoninmueble" style="white-space: nowrap;<?php echo $sStyleReadInp_admoninmueble; ?>">
 <input class="sc-js-input scFormObjectOdd css_admoninmueble_obj" style="" id="id_sc_field_admoninmueble" type=text name="admoninmueble" value="<?php echo $this->form_encode_input($admoninmueble) ?>"
 size=10 alt="{datatype: 'currency', currencySymbol: '<?php echo $this->field_config['admoninmueble']['symbol_mon']; ?>', currencyPosition: '<?php echo ((1 == $this->field_config['admoninmueble']['format_pos'] || 3 == $this->field_config['admoninmueble']['format_pos']) ? 'left' : 'right'); ?>', maxLength: 10, precision: 0, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['admoninmueble']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['admoninmueble']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['admoninmueble']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_admoninmueble_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_admoninmueble_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['servicio_publico']))
   {
       $this->nm_new_label['servicio_publico'] = "SERVICIO INCLUIDO";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $servicio_publico = $this->servicio_publico;
   $sStyleHidden_servicio_publico = '';
   if (isset($this->nmgp_cmp_hidden['servicio_publico']) && $this->nmgp_cmp_hidden['servicio_publico'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['servicio_publico']);
       $sStyleHidden_servicio_publico = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_servicio_publico = 'display: none;';
   $sStyleReadInp_servicio_publico = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['servicio_publico']) && $this->nmgp_cmp_readonly['servicio_publico'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['servicio_publico']);
       $sStyleReadLab_servicio_publico = '';
       $sStyleReadInp_servicio_publico = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['servicio_publico']) && $this->nmgp_cmp_hidden['servicio_publico'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="servicio_publico" value="<?php echo $this->form_encode_input($this->servicio_publico) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->servicio_publico_1 = explode(";", trim($this->servicio_publico));
  } 
  else
  {
      if (empty($this->servicio_publico))
      {
          $this->servicio_publico_1= array(); 
          $this->servicio_publico= "";
      } 
      else
      {
          $this->servicio_publico_1= $this->servicio_publico; 
          $this->servicio_publico= ""; 
          foreach ($this->servicio_publico_1 as $cada_servicio_publico)
          {
             if (!empty($servicio_publico))
             {
                 $this->servicio_publico.= ";"; 
             } 
             $this->servicio_publico.= $cada_servicio_publico; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_servicio_publico_line" id="hidden_field_data_servicio_publico" style="<?php echo $sStyleHidden_servicio_publico; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_servicio_publico_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_servicio_publico_label"><span id="id_label_servicio_publico"><?php echo $this->nm_new_label['servicio_publico']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["servicio_publico"]) &&  $this->nmgp_cmp_readonly["servicio_publico"] == "on") { 

$servicio_publico_look = "";
 if ($this->servicio_publico == "1") { $servicio_publico_look .= "ENERGIA" ;} 
 if ($this->servicio_publico == "2") { $servicio_publico_look .= "AGUA" ;} 
 if ($this->servicio_publico == "3") { $servicio_publico_look .= "GAS" ;} 
 if ($this->servicio_publico == "4") { $servicio_publico_look .= "TELEFONIA" ;} 
 if ($this->servicio_publico == "5") { $servicio_publico_look .= "TELEVISION" ;} 
 if ($this->servicio_publico == "6") { $servicio_publico_look .= "OTRO" ;} 
 if (empty($servicio_publico_look)) { $servicio_publico_look = $this->servicio_publico; }
?>
<input type="hidden" name="servicio_publico" value="<?php echo $this->form_encode_input($servicio_publico) . "\">" . $servicio_publico_look . ""; ?>
<?php } else { ?>

<?php

$servicio_publico_look = "";
 if ($this->servicio_publico == "1") { $servicio_publico_look .= "ENERGIA" ;} 
 if ($this->servicio_publico == "2") { $servicio_publico_look .= "AGUA" ;} 
 if ($this->servicio_publico == "3") { $servicio_publico_look .= "GAS" ;} 
 if ($this->servicio_publico == "4") { $servicio_publico_look .= "TELEFONIA" ;} 
 if ($this->servicio_publico == "5") { $servicio_publico_look .= "TELEVISION" ;} 
 if ($this->servicio_publico == "6") { $servicio_publico_look .= "OTRO" ;} 
 if (empty($servicio_publico_look)) { $servicio_publico_look = $this->servicio_publico; }
?>
<span id="id_read_on_servicio_publico" class="css_servicio_publico_line" style="<?php echo $sStyleReadLab_servicio_publico; ?>"><?php echo $this->form_encode_input($servicio_publico_look); ?></span><span id="id_read_off_servicio_publico" class="css_servicio_publico_line" style="<?php echo $sStyleReadInp_servicio_publico; ?>"><?php echo "<div id=\"idAjaxCheckbox_servicio_publico\" style=\"display: inline-block\" class=\"css_servicio_publico_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_servicio_publico_line"><?php $tempOptionId = "id-opt-servicio_publico" . $sc_seq_vert . "-1"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-servicio_publico sc-ui-checkbox-servicio_publico" name="servicio_publico[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_servicio_publico'][] = '1'; ?>
<?php  if (in_array("1", $this->servicio_publico_1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>">ENERGIA</label></TD>
  <TD class="scFormDataFontOdd css_servicio_publico_line"><?php $tempOptionId = "id-opt-servicio_publico" . $sc_seq_vert . "-2"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-servicio_publico sc-ui-checkbox-servicio_publico" name="servicio_publico[]" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_servicio_publico'][] = '2'; ?>
<?php  if (in_array("2", $this->servicio_publico_1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>">AGUA</label></TD>
  <TD class="scFormDataFontOdd css_servicio_publico_line"><?php $tempOptionId = "id-opt-servicio_publico" . $sc_seq_vert . "-3"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-servicio_publico sc-ui-checkbox-servicio_publico" name="servicio_publico[]" value="3"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_servicio_publico'][] = '3'; ?>
<?php  if (in_array("3", $this->servicio_publico_1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>">GAS</label></TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_servicio_publico_line"><?php $tempOptionId = "id-opt-servicio_publico" . $sc_seq_vert . "-4"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-servicio_publico sc-ui-checkbox-servicio_publico" name="servicio_publico[]" value="4"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_servicio_publico'][] = '4'; ?>
<?php  if (in_array("4", $this->servicio_publico_1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>">TELEFONIA</label></TD>
  <TD class="scFormDataFontOdd css_servicio_publico_line"><?php $tempOptionId = "id-opt-servicio_publico" . $sc_seq_vert . "-5"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-servicio_publico sc-ui-checkbox-servicio_publico" name="servicio_publico[]" value="5"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_servicio_publico'][] = '5'; ?>
<?php  if (in_array("5", $this->servicio_publico_1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>">TELEVISION</label></TD>
  <TD class="scFormDataFontOdd css_servicio_publico_line"><?php $tempOptionId = "id-opt-servicio_publico" . $sc_seq_vert . "-6"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-servicio_publico sc-ui-checkbox-servicio_publico" name="servicio_publico[]" value="6"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_servicio_publico'][] = '6'; ?>
<?php  if (in_array("6", $this->servicio_publico_1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>">OTRO</label></TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_servicio_publico_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_servicio_publico_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['comision']))
    {
        $this->nm_new_label['comision'] = "COMISION DEL ARRENDAMIENTO(%)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $comision = $this->comision;
   $sStyleHidden_comision = '';
   if (isset($this->nmgp_cmp_hidden['comision']) && $this->nmgp_cmp_hidden['comision'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['comision']);
       $sStyleHidden_comision = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_comision = 'display: none;';
   $sStyleReadInp_comision = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['comision']) && $this->nmgp_cmp_readonly['comision'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['comision']);
       $sStyleReadLab_comision = '';
       $sStyleReadInp_comision = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['comision']) && $this->nmgp_cmp_hidden['comision'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="comision" value="<?php echo $this->form_encode_input($comision) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_comision_line" id="hidden_field_data_comision" style="<?php echo $sStyleHidden_comision; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_comision_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_comision_label"><span id="id_label_comision"><?php echo $this->nm_new_label['comision']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["comision"]) &&  $this->nmgp_cmp_readonly["comision"] == "on") { 

 ?>
<input type="hidden" name="comision" value="<?php echo $this->form_encode_input($comision) . "\">" . $comision . ""; ?>
<?php } else { ?>
<span id="id_read_on_comision" class="sc-ui-readonly-comision css_comision_line" style="<?php echo $sStyleReadLab_comision; ?>"><?php echo $this->form_encode_input($this->comision); ?></span><span id="id_read_off_comision" style="white-space: nowrap;<?php echo $sStyleReadInp_comision; ?>">
 <input class="sc-js-input scFormObjectOdd css_comision_obj" style="" id="id_sc_field_comision" type=text name="comision" value="<?php echo $this->form_encode_input($comision) ?>"
 size=11 alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['comision']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['comision']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['comision']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_comision_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_comision_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['iva']))
    {
        $this->nm_new_label['iva'] = "IVA SOBRE LA COMISION (%)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $iva = $this->iva;
   $sStyleHidden_iva = '';
   if (isset($this->nmgp_cmp_hidden['iva']) && $this->nmgp_cmp_hidden['iva'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['iva']);
       $sStyleHidden_iva = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_iva = 'display: none;';
   $sStyleReadInp_iva = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['iva']) && $this->nmgp_cmp_readonly['iva'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['iva']);
       $sStyleReadLab_iva = '';
       $sStyleReadInp_iva = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['iva']) && $this->nmgp_cmp_hidden['iva'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="iva" value="<?php echo $this->form_encode_input($iva) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_iva_line" id="hidden_field_data_iva" style="<?php echo $sStyleHidden_iva; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_iva_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_iva_label"><span id="id_label_iva"><?php echo $this->nm_new_label['iva']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["iva"]) &&  $this->nmgp_cmp_readonly["iva"] == "on") { 

 ?>
<input type="hidden" name="iva" value="<?php echo $this->form_encode_input($iva) . "\">" . $iva . ""; ?>
<?php } else { ?>
<span id="id_read_on_iva" class="sc-ui-readonly-iva css_iva_line" style="<?php echo $sStyleReadLab_iva; ?>"><?php echo $this->form_encode_input($this->iva); ?></span><span id="id_read_off_iva" style="white-space: nowrap;<?php echo $sStyleReadInp_iva; ?>">
 <input class="sc-js-input scFormObjectOdd css_iva_obj" style="" id="id_sc_field_iva" type=text name="iva" value="<?php echo $this->form_encode_input($iva) ?>"
 size=11 alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['iva']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['iva']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['iva']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_iva_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_iva_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['seguro_inmobiliario']))
    {
        $this->nm_new_label['seguro_inmobiliario'] = "TIENE GARANTIA INMOBILIARIA?";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $seguro_inmobiliario = $this->seguro_inmobiliario;
   $sStyleHidden_seguro_inmobiliario = '';
   if (isset($this->nmgp_cmp_hidden['seguro_inmobiliario']) && $this->nmgp_cmp_hidden['seguro_inmobiliario'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['seguro_inmobiliario']);
       $sStyleHidden_seguro_inmobiliario = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_seguro_inmobiliario = 'display: none;';
   $sStyleReadInp_seguro_inmobiliario = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['seguro_inmobiliario']) && $this->nmgp_cmp_readonly['seguro_inmobiliario'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['seguro_inmobiliario']);
       $sStyleReadLab_seguro_inmobiliario = '';
       $sStyleReadInp_seguro_inmobiliario = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['seguro_inmobiliario']) && $this->nmgp_cmp_hidden['seguro_inmobiliario'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="seguro_inmobiliario" value="<?php echo $this->form_encode_input($seguro_inmobiliario) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_seguro_inmobiliario_line" id="hidden_field_data_seguro_inmobiliario" style="<?php echo $sStyleHidden_seguro_inmobiliario; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_seguro_inmobiliario_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_seguro_inmobiliario_label"><span id="id_label_seguro_inmobiliario"><?php echo $this->nm_new_label['seguro_inmobiliario']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["seguro_inmobiliario"]) &&  $this->nmgp_cmp_readonly["seguro_inmobiliario"] == "on") { 

 if ("1" == $this->seguro_inmobiliario) { $seguro_inmobiliario_look = "SI";} 
 if ("2" == $this->seguro_inmobiliario) { $seguro_inmobiliario_look = "NO";} 
?>
<input type="hidden" name="seguro_inmobiliario" value="<?php echo $this->form_encode_input($seguro_inmobiliario) . "\">" . $seguro_inmobiliario_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->seguro_inmobiliario) { $seguro_inmobiliario_look = "SI";} 
 if ("2" == $this->seguro_inmobiliario) { $seguro_inmobiliario_look = "NO";} 
?>
<span id="id_read_on_seguro_inmobiliario"  class="css_seguro_inmobiliario_line" style="<?php echo $sStyleReadLab_seguro_inmobiliario; ?>"><?php echo $this->form_encode_input($seguro_inmobiliario_look); ?></span><span id="id_read_off_seguro_inmobiliario" class="css_seguro_inmobiliario_line" style="<?php echo $sStyleReadInp_seguro_inmobiliario; ?>"><div id="idAjaxRadio_seguro_inmobiliario" style="display: inline-block"  class="css_seguro_inmobiliario_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_seguro_inmobiliario_line"><?php $tempOptionId = "id-opt-seguro_inmobiliario" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-seguro_inmobiliario sc-ui-radio-seguro_inmobiliario" type=radio name="seguro_inmobiliario" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_seguro_inmobiliario'][] = '1'; ?>
<?php  if ("1" == $this->seguro_inmobiliario)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">SI</label></TD>
  <TD class="scFormDataFontOdd css_seguro_inmobiliario_line"><?php $tempOptionId = "id-opt-seguro_inmobiliario" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-seguro_inmobiliario sc-ui-radio-seguro_inmobiliario" type=radio name="seguro_inmobiliario" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_seguro_inmobiliario'][] = '2'; ?>
<?php  if ("2" == $this->seguro_inmobiliario)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">NO</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_seguro_inmobiliario_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_seguro_inmobiliario_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['nombre_seguro']))
   {
       $this->nm_new_label['nombre_seguro'] = "NOMBRE SEGURO";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $nombre_seguro = $this->nombre_seguro;
   $sStyleHidden_nombre_seguro = '';
   if (isset($this->nmgp_cmp_hidden['nombre_seguro']) && $this->nmgp_cmp_hidden['nombre_seguro'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['nombre_seguro']);
       $sStyleHidden_nombre_seguro = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_nombre_seguro = 'display: none;';
   $sStyleReadInp_nombre_seguro = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['nombre_seguro']) && $this->nmgp_cmp_readonly['nombre_seguro'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['nombre_seguro']);
       $sStyleReadLab_nombre_seguro = '';
       $sStyleReadInp_nombre_seguro = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['nombre_seguro']) && $this->nmgp_cmp_hidden['nombre_seguro'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="nombre_seguro" value="<?php echo $this->form_encode_input($this->nombre_seguro) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_nombre_seguro_line" id="hidden_field_data_nombre_seguro" style="<?php echo $sStyleHidden_nombre_seguro; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_nombre_seguro_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_nombre_seguro_label"><span id="id_label_nombre_seguro"><?php echo $this->nm_new_label['nombre_seguro']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["nombre_seguro"]) &&  $this->nmgp_cmp_readonly["nombre_seguro"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_nombre_seguro']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_nombre_seguro'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_nombre_seguro']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_nombre_seguro'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_nombre_seguro']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_nombre_seguro'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_nombre_seguro']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_nombre_seguro'] = array(); 
    }

   $old_value_id_inmuebles = $this->id_inmuebles;
   $old_value_fechaingreso = $this->fechaingreso;
   $old_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $old_value_valor = $this->valor;
   $old_value_admoninmueble = $this->admoninmueble;
   $old_value_comision = $this->comision;
   $old_value_iva = $this->iva;
   $old_value_porcentaje_seguro = $this->porcentaje_seguro;
   $old_value_empleados_id_empleado = $this->empleados_id_empleado;
   $old_value_propietario_id_propietario = $this->propietario_id_propietario;
   $old_value_metros = $this->metros;
   $old_value_comedor = $this->comedor;
   $old_value_piscina = $this->piscina;
   $old_value_dormitorios = $this->dormitorios;
   $old_value_cocina = $this->cocina;
   $old_value_terraza = $this->terraza;
   $old_value_garaje = $this->garaje;
   $old_value_banos = $this->banos;
   $old_value_estrato = $this->estrato;
   $old_value_jardines = $this->jardines;
   $old_value_llaves = $this->llaves;
   $old_value_patio = $this->patio;
   $old_value_ascensor = $this->ascensor;
   $old_value_closet = $this->closet;
   $old_value_sala = $this->sala;
   $old_value_zlabores = $this->zlabores;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_id_inmuebles = $this->id_inmuebles;
   $unformatted_value_fechaingreso = $this->fechaingreso;
   $unformatted_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $unformatted_value_valor = $this->valor;
   $unformatted_value_admoninmueble = $this->admoninmueble;
   $unformatted_value_comision = $this->comision;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_porcentaje_seguro = $this->porcentaje_seguro;
   $unformatted_value_empleados_id_empleado = $this->empleados_id_empleado;
   $unformatted_value_propietario_id_propietario = $this->propietario_id_propietario;
   $unformatted_value_metros = $this->metros;
   $unformatted_value_comedor = $this->comedor;
   $unformatted_value_piscina = $this->piscina;
   $unformatted_value_dormitorios = $this->dormitorios;
   $unformatted_value_cocina = $this->cocina;
   $unformatted_value_terraza = $this->terraza;
   $unformatted_value_garaje = $this->garaje;
   $unformatted_value_banos = $this->banos;
   $unformatted_value_estrato = $this->estrato;
   $unformatted_value_jardines = $this->jardines;
   $unformatted_value_llaves = $this->llaves;
   $unformatted_value_patio = $this->patio;
   $unformatted_value_ascensor = $this->ascensor;
   $unformatted_value_closet = $this->closet;
   $unformatted_value_sala = $this->sala;
   $unformatted_value_zlabores = $this->zlabores;

   $destino_val_str = "''";
   if (!empty($this->destino))
   {
       if (is_array($this->destino))
       {
           $Tmp_array = $this->destino;
       }
       else
       {
           $Tmp_array = explode(";", $this->destino);
       }
       $destino_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $destino_val_str)
          {
             $destino_val_str .= ", ";
          }
          $destino_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $servicio_publico_val_str = "''";
   if (!empty($this->servicio_publico))
   {
       if (is_array($this->servicio_publico))
       {
           $Tmp_array = $this->servicio_publico;
       }
       else
       {
           $Tmp_array = explode(";", $this->servicio_publico);
       }
       $servicio_publico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $servicio_publico_val_str)
          {
             $servicio_publico_val_str .= ", ";
          }
          $servicio_publico_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id, nombre  FROM aseguradoras  ORDER BY nombre";

   $this->id_inmuebles = $old_value_id_inmuebles;
   $this->fechaingreso = $old_value_fechaingreso;
   $this->ubicacion_id_ubicacion = $old_value_ubicacion_id_ubicacion;
   $this->valor = $old_value_valor;
   $this->admoninmueble = $old_value_admoninmueble;
   $this->comision = $old_value_comision;
   $this->iva = $old_value_iva;
   $this->porcentaje_seguro = $old_value_porcentaje_seguro;
   $this->empleados_id_empleado = $old_value_empleados_id_empleado;
   $this->propietario_id_propietario = $old_value_propietario_id_propietario;
   $this->metros = $old_value_metros;
   $this->comedor = $old_value_comedor;
   $this->piscina = $old_value_piscina;
   $this->dormitorios = $old_value_dormitorios;
   $this->cocina = $old_value_cocina;
   $this->terraza = $old_value_terraza;
   $this->garaje = $old_value_garaje;
   $this->banos = $old_value_banos;
   $this->estrato = $old_value_estrato;
   $this->jardines = $old_value_jardines;
   $this->llaves = $old_value_llaves;
   $this->patio = $old_value_patio;
   $this->ascensor = $old_value_ascensor;
   $this->closet = $old_value_closet;
   $this->sala = $old_value_sala;
   $this->zlabores = $old_value_zlabores;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_nombre_seguro'][] = $rs->fields[0];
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
   $nombre_seguro_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->nombre_seguro_1))
          {
              foreach ($this->nombre_seguro_1 as $tmp_nombre_seguro)
              {
                  if (trim($tmp_nombre_seguro) === trim($cadaselect[1])) { $nombre_seguro_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->nombre_seguro) === trim($cadaselect[1])) { $nombre_seguro_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="nombre_seguro" value="<?php echo $this->form_encode_input($nombre_seguro) . "\">" . $nombre_seguro_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_nombre_seguro();
   $x = 0 ; 
   $nombre_seguro_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->nombre_seguro_1))
          {
              foreach ($this->nombre_seguro_1 as $tmp_nombre_seguro)
              {
                  if (trim($tmp_nombre_seguro) === trim($cadaselect[1])) { $nombre_seguro_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->nombre_seguro) === trim($cadaselect[1])) { $nombre_seguro_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($nombre_seguro_look))
          {
              $nombre_seguro_look = $this->nombre_seguro;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_nombre_seguro\" class=\"css_nombre_seguro_line\" style=\"" .  $sStyleReadLab_nombre_seguro . "\">" . $this->form_encode_input($nombre_seguro_look) . "</span><span id=\"id_read_off_nombre_seguro\" style=\"" . $sStyleReadInp_nombre_seguro . "\">";
   echo " <span id=\"idAjaxSelect_nombre_seguro\"><select class=\"sc-js-input scFormObjectOdd css_nombre_seguro_obj\" style=\"\" id=\"id_sc_field_nombre_seguro\" name=\"nombre_seguro\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_nombre_seguro'][] = ''; 
   echo "  <option value=\"\"></option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->nombre_seguro) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->nombre_seguro)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_nombre_seguro_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_nombre_seguro_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['porcentaje_seguro']))
    {
        $this->nm_new_label['porcentaje_seguro'] = "DSCTO. GARANTIA INMOBILIARIA (%)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $porcentaje_seguro = $this->porcentaje_seguro;
   $sStyleHidden_porcentaje_seguro = '';
   if (isset($this->nmgp_cmp_hidden['porcentaje_seguro']) && $this->nmgp_cmp_hidden['porcentaje_seguro'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['porcentaje_seguro']);
       $sStyleHidden_porcentaje_seguro = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_porcentaje_seguro = 'display: none;';
   $sStyleReadInp_porcentaje_seguro = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['porcentaje_seguro']) && $this->nmgp_cmp_readonly['porcentaje_seguro'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['porcentaje_seguro']);
       $sStyleReadLab_porcentaje_seguro = '';
       $sStyleReadInp_porcentaje_seguro = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['porcentaje_seguro']) && $this->nmgp_cmp_hidden['porcentaje_seguro'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="porcentaje_seguro" value="<?php echo $this->form_encode_input($porcentaje_seguro) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_porcentaje_seguro_line" id="hidden_field_data_porcentaje_seguro" style="<?php echo $sStyleHidden_porcentaje_seguro; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_porcentaje_seguro_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_porcentaje_seguro_label"><span id="id_label_porcentaje_seguro"><?php echo $this->nm_new_label['porcentaje_seguro']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["porcentaje_seguro"]) &&  $this->nmgp_cmp_readonly["porcentaje_seguro"] == "on") { 

 ?>
<input type="hidden" name="porcentaje_seguro" value="<?php echo $this->form_encode_input($porcentaje_seguro) . "\">" . $porcentaje_seguro . ""; ?>
<?php } else { ?>
<span id="id_read_on_porcentaje_seguro" class="sc-ui-readonly-porcentaje_seguro css_porcentaje_seguro_line" style="<?php echo $sStyleReadLab_porcentaje_seguro; ?>"><?php echo $this->form_encode_input($this->porcentaje_seguro); ?></span><span id="id_read_off_porcentaje_seguro" style="white-space: nowrap;<?php echo $sStyleReadInp_porcentaje_seguro; ?>">
 <input class="sc-js-input scFormObjectOdd css_porcentaje_seguro_obj" style="" id="id_sc_field_porcentaje_seguro" type=text name="porcentaje_seguro" value="<?php echo $this->form_encode_input($porcentaje_seguro) ?>"
 size=11 alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['porcentaje_seguro']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['porcentaje_seguro']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['porcentaje_seguro']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_porcentaje_seguro_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_porcentaje_seguro_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_porcentaje_seguro_dumb = ('' == $sStyleHidden_porcentaje_seguro) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_porcentaje_seguro_dumb" style="<?php echo $sStyleHidden_porcentaje_seguro_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf2\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>CAPTADOR / ESTADO / PROPIETARIO<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['empleados_id_empleado']))
    {
        $this->nm_new_label['empleados_id_empleado'] = "EMPLEADO RESPONSABLE";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $empleados_id_empleado = $this->empleados_id_empleado;
   $sStyleHidden_empleados_id_empleado = '';
   if (isset($this->nmgp_cmp_hidden['empleados_id_empleado']) && $this->nmgp_cmp_hidden['empleados_id_empleado'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['empleados_id_empleado']);
       $sStyleHidden_empleados_id_empleado = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_empleados_id_empleado = 'display: none;';
   $sStyleReadInp_empleados_id_empleado = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['empleados_id_empleado']) && $this->nmgp_cmp_readonly['empleados_id_empleado'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['empleados_id_empleado']);
       $sStyleReadLab_empleados_id_empleado = '';
       $sStyleReadInp_empleados_id_empleado = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['empleados_id_empleado']) && $this->nmgp_cmp_hidden['empleados_id_empleado'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="empleados_id_empleado" value="<?php echo $this->form_encode_input($empleados_id_empleado) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_empleados_id_empleado_line" id="hidden_field_data_empleados_id_empleado" style="<?php echo $sStyleHidden_empleados_id_empleado; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_empleados_id_empleado_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_empleados_id_empleado_label"><span id="id_label_empleados_id_empleado"><?php echo $this->nm_new_label['empleados_id_empleado']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['php_cmp_required']['empleados_id_empleado']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['php_cmp_required']['empleados_id_empleado'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["empleados_id_empleado"]) &&  $this->nmgp_cmp_readonly["empleados_id_empleado"] == "on") { 

 ?>
<input type="hidden" name="empleados_id_empleado" value="<?php echo $this->form_encode_input($empleados_id_empleado) . "\">" . $empleados_id_empleado . ""; ?>
<?php } else { ?>

<?php
$aRecData['empleados_id_empleado'] = $this->empleados_id_empleado;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_empleados_id_empleado']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_empleados_id_empleado'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_empleados_id_empleado']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_empleados_id_empleado'] = array(); 
    }

   $old_value_id_inmuebles = $this->id_inmuebles;
   $old_value_fechaingreso = $this->fechaingreso;
   $old_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $old_value_valor = $this->valor;
   $old_value_admoninmueble = $this->admoninmueble;
   $old_value_comision = $this->comision;
   $old_value_iva = $this->iva;
   $old_value_porcentaje_seguro = $this->porcentaje_seguro;
   $old_value_empleados_id_empleado = $this->empleados_id_empleado;
   $old_value_propietario_id_propietario = $this->propietario_id_propietario;
   $old_value_metros = $this->metros;
   $old_value_comedor = $this->comedor;
   $old_value_piscina = $this->piscina;
   $old_value_dormitorios = $this->dormitorios;
   $old_value_cocina = $this->cocina;
   $old_value_terraza = $this->terraza;
   $old_value_garaje = $this->garaje;
   $old_value_banos = $this->banos;
   $old_value_estrato = $this->estrato;
   $old_value_jardines = $this->jardines;
   $old_value_llaves = $this->llaves;
   $old_value_patio = $this->patio;
   $old_value_ascensor = $this->ascensor;
   $old_value_closet = $this->closet;
   $old_value_sala = $this->sala;
   $old_value_zlabores = $this->zlabores;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("empleados_id_empleado");

   $unformatted_value_id_inmuebles = $this->id_inmuebles;
   $unformatted_value_fechaingreso = $this->fechaingreso;
   $unformatted_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $unformatted_value_valor = $this->valor;
   $unformatted_value_admoninmueble = $this->admoninmueble;
   $unformatted_value_comision = $this->comision;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_porcentaje_seguro = $this->porcentaje_seguro;
   $unformatted_value_empleados_id_empleado = $this->empleados_id_empleado;
   $unformatted_value_propietario_id_propietario = $this->propietario_id_propietario;
   $unformatted_value_metros = $this->metros;
   $unformatted_value_comedor = $this->comedor;
   $unformatted_value_piscina = $this->piscina;
   $unformatted_value_dormitorios = $this->dormitorios;
   $unformatted_value_cocina = $this->cocina;
   $unformatted_value_terraza = $this->terraza;
   $unformatted_value_garaje = $this->garaje;
   $unformatted_value_banos = $this->banos;
   $unformatted_value_estrato = $this->estrato;
   $unformatted_value_jardines = $this->jardines;
   $unformatted_value_llaves = $this->llaves;
   $unformatted_value_patio = $this->patio;
   $unformatted_value_ascensor = $this->ascensor;
   $unformatted_value_closet = $this->closet;
   $unformatted_value_sala = $this->sala;
   $unformatted_value_zlabores = $this->zlabores;

   $destino_val_str = "''";
   if (!empty($this->destino))
   {
       if (is_array($this->destino))
       {
           $Tmp_array = $this->destino;
       }
       else
       {
           $Tmp_array = explode(";", $this->destino);
       }
       $destino_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $destino_val_str)
          {
             $destino_val_str .= ", ";
          }
          $destino_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $servicio_publico_val_str = "''";
   if (!empty($this->servicio_publico))
   {
       if (is_array($this->servicio_publico))
       {
           $Tmp_array = $this->servicio_publico;
       }
       else
       {
           $Tmp_array = explode(";", $this->servicio_publico);
       }
       $servicio_publico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $servicio_publico_val_str)
          {
             $servicio_publico_val_str .= ", ";
          }
          $servicio_publico_val_str .= "'$Tmp_val_cmp'";
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_t, primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->empleados_id_empleado), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_t, concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ', segundo_apellido) FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->empleados_id_empleado), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_t, primer_nombre&' '&segundo_nombre&' '&primer_apellido&' '&segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->empleados_id_empleado), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->empleados_id_empleado), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_t, primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->empleados_id_empleado), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->empleados_id_empleado), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   else
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->empleados_id_empleado), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }

   $this->id_inmuebles = $old_value_id_inmuebles;
   $this->fechaingreso = $old_value_fechaingreso;
   $this->ubicacion_id_ubicacion = $old_value_ubicacion_id_ubicacion;
   $this->valor = $old_value_valor;
   $this->admoninmueble = $old_value_admoninmueble;
   $this->comision = $old_value_comision;
   $this->iva = $old_value_iva;
   $this->porcentaje_seguro = $old_value_porcentaje_seguro;
   $this->empleados_id_empleado = $old_value_empleados_id_empleado;
   $this->propietario_id_propietario = $old_value_propietario_id_propietario;
   $this->metros = $old_value_metros;
   $this->comedor = $old_value_comedor;
   $this->piscina = $old_value_piscina;
   $this->dormitorios = $old_value_dormitorios;
   $this->cocina = $old_value_cocina;
   $this->terraza = $old_value_terraza;
   $this->garaje = $old_value_garaje;
   $this->banos = $old_value_banos;
   $this->estrato = $old_value_estrato;
   $this->jardines = $old_value_jardines;
   $this->llaves = $old_value_llaves;
   $this->patio = $old_value_patio;
   $this->ascensor = $old_value_ascensor;
   $this->closet = $old_value_closet;
   $this->sala = $old_value_sala;
   $this->zlabores = $old_value_zlabores;

   if ('' != $this->empleados_id_empleado && '' != $this->empleados_id_empleado && '' != $this->empleados_id_empleado && '' != $this->empleados_id_empleado && '' != $this->empleados_id_empleado && '' != $this->empleados_id_empleado && '' != $this->empleados_id_empleado)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_empleados_id_empleado'][] = $rs->fields[0];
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
$empleados_id_empleado_look = (isset($aLookup[0][$unformatted_value_empleados_id_empleado])) ? $aLookup[0][$unformatted_value_empleados_id_empleado] : $this->empleados_id_empleado;
?>
<span id="id_read_on_empleados_id_empleado" class="sc-ui-readonly-empleados_id_empleado css_empleados_id_empleado_line" style="<?php echo $sStyleReadLab_empleados_id_empleado; ?>"><?php echo str_replace("<", "&lt;", $empleados_id_empleado_look); ?></span><span id="id_read_off_empleados_id_empleado" style="white-space: nowrap;<?php echo $sStyleReadInp_empleados_id_empleado; ?>">
 <input class="sc-js-input scFormObjectOdd css_empleados_id_empleado_obj" style="display: none;" id="id_sc_field_empleados_id_empleado" type=text name="empleados_id_empleado" value="<?php echo $this->form_encode_input($empleados_id_empleado) ?>"
 size=20 style="display: none" alt="{datatype: 'integer', maxLength: 20, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['empleados_id_empleado']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['empleados_id_empleado']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['empleados_id_empleado'] = $this->empleados_id_empleado;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_empleados_id_empleado']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_empleados_id_empleado'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_empleados_id_empleado']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_empleados_id_empleado'] = array(); 
    }

   $old_value_id_inmuebles = $this->id_inmuebles;
   $old_value_fechaingreso = $this->fechaingreso;
   $old_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $old_value_valor = $this->valor;
   $old_value_admoninmueble = $this->admoninmueble;
   $old_value_comision = $this->comision;
   $old_value_iva = $this->iva;
   $old_value_porcentaje_seguro = $this->porcentaje_seguro;
   $old_value_empleados_id_empleado = $this->empleados_id_empleado;
   $old_value_propietario_id_propietario = $this->propietario_id_propietario;
   $old_value_metros = $this->metros;
   $old_value_comedor = $this->comedor;
   $old_value_piscina = $this->piscina;
   $old_value_dormitorios = $this->dormitorios;
   $old_value_cocina = $this->cocina;
   $old_value_terraza = $this->terraza;
   $old_value_garaje = $this->garaje;
   $old_value_banos = $this->banos;
   $old_value_estrato = $this->estrato;
   $old_value_jardines = $this->jardines;
   $old_value_llaves = $this->llaves;
   $old_value_patio = $this->patio;
   $old_value_ascensor = $this->ascensor;
   $old_value_closet = $this->closet;
   $old_value_sala = $this->sala;
   $old_value_zlabores = $this->zlabores;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("empleados_id_empleado");

   $unformatted_value_id_inmuebles = $this->id_inmuebles;
   $unformatted_value_fechaingreso = $this->fechaingreso;
   $unformatted_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $unformatted_value_valor = $this->valor;
   $unformatted_value_admoninmueble = $this->admoninmueble;
   $unformatted_value_comision = $this->comision;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_porcentaje_seguro = $this->porcentaje_seguro;
   $unformatted_value_empleados_id_empleado = $this->empleados_id_empleado;
   $unformatted_value_propietario_id_propietario = $this->propietario_id_propietario;
   $unformatted_value_metros = $this->metros;
   $unformatted_value_comedor = $this->comedor;
   $unformatted_value_piscina = $this->piscina;
   $unformatted_value_dormitorios = $this->dormitorios;
   $unformatted_value_cocina = $this->cocina;
   $unformatted_value_terraza = $this->terraza;
   $unformatted_value_garaje = $this->garaje;
   $unformatted_value_banos = $this->banos;
   $unformatted_value_estrato = $this->estrato;
   $unformatted_value_jardines = $this->jardines;
   $unformatted_value_llaves = $this->llaves;
   $unformatted_value_patio = $this->patio;
   $unformatted_value_ascensor = $this->ascensor;
   $unformatted_value_closet = $this->closet;
   $unformatted_value_sala = $this->sala;
   $unformatted_value_zlabores = $this->zlabores;

   $destino_val_str = "''";
   if (!empty($this->destino))
   {
       if (is_array($this->destino))
       {
           $Tmp_array = $this->destino;
       }
       else
       {
           $Tmp_array = explode(";", $this->destino);
       }
       $destino_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $destino_val_str)
          {
             $destino_val_str .= ", ";
          }
          $destino_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $servicio_publico_val_str = "''";
   if (!empty($this->servicio_publico))
   {
       if (is_array($this->servicio_publico))
       {
           $Tmp_array = $this->servicio_publico;
       }
       else
       {
           $Tmp_array = explode(";", $this->servicio_publico);
       }
       $servicio_publico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $servicio_publico_val_str)
          {
             $servicio_publico_val_str .= ", ";
          }
          $servicio_publico_val_str .= "'$Tmp_val_cmp'";
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_t, primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->empleados_id_empleado), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_t, concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ', segundo_apellido) FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->empleados_id_empleado), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_t, primer_nombre&' '&segundo_nombre&' '&primer_apellido&' '&segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->empleados_id_empleado), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->empleados_id_empleado), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_t, primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->empleados_id_empleado), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->empleados_id_empleado), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   else
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->empleados_id_empleado), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }

   $this->id_inmuebles = $old_value_id_inmuebles;
   $this->fechaingreso = $old_value_fechaingreso;
   $this->ubicacion_id_ubicacion = $old_value_ubicacion_id_ubicacion;
   $this->valor = $old_value_valor;
   $this->admoninmueble = $old_value_admoninmueble;
   $this->comision = $old_value_comision;
   $this->iva = $old_value_iva;
   $this->porcentaje_seguro = $old_value_porcentaje_seguro;
   $this->empleados_id_empleado = $old_value_empleados_id_empleado;
   $this->propietario_id_propietario = $old_value_propietario_id_propietario;
   $this->metros = $old_value_metros;
   $this->comedor = $old_value_comedor;
   $this->piscina = $old_value_piscina;
   $this->dormitorios = $old_value_dormitorios;
   $this->cocina = $old_value_cocina;
   $this->terraza = $old_value_terraza;
   $this->garaje = $old_value_garaje;
   $this->banos = $old_value_banos;
   $this->estrato = $old_value_estrato;
   $this->jardines = $old_value_jardines;
   $this->llaves = $old_value_llaves;
   $this->patio = $old_value_patio;
   $this->ascensor = $old_value_ascensor;
   $this->closet = $old_value_closet;
   $this->sala = $old_value_sala;
   $this->zlabores = $old_value_zlabores;

   if ('' != $this->empleados_id_empleado && '' != $this->empleados_id_empleado && '' != $this->empleados_id_empleado && '' != $this->empleados_id_empleado && '' != $this->empleados_id_empleado && '' != $this->empleados_id_empleado && '' != $this->empleados_id_empleado)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_empleados_id_empleado'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_empleados_id_empleado])) ? $aLookup[0][$unformatted_value_empleados_id_empleado] : '';
?>
<input type="text" id="id_ac_empleados_id_empleado" name="empleados_id_empleado_autocomp" class="scFormObjectOdd sc-ui-autocomp-empleados_id_empleado css_empleados_id_empleado_obj" size="30" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 20, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['empleados_id_empleado']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['empleados_id_empleado']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_empleados_id_empleado_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_empleados_id_empleado_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['estadoinmueble']))
   {
       $this->nm_new_label['estadoinmueble'] = "ESTADO DEL INMUEBLE";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $estadoinmueble = $this->estadoinmueble;
   $sStyleHidden_estadoinmueble = '';
   if (isset($this->nmgp_cmp_hidden['estadoinmueble']) && $this->nmgp_cmp_hidden['estadoinmueble'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['estadoinmueble']);
       $sStyleHidden_estadoinmueble = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_estadoinmueble = 'display: none;';
   $sStyleReadInp_estadoinmueble = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['estadoinmueble']) && $this->nmgp_cmp_readonly['estadoinmueble'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['estadoinmueble']);
       $sStyleReadLab_estadoinmueble = '';
       $sStyleReadInp_estadoinmueble = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['estadoinmueble']) && $this->nmgp_cmp_hidden['estadoinmueble'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="estadoinmueble" value="<?php echo $this->form_encode_input($this->estadoinmueble) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_estadoinmueble_line" id="hidden_field_data_estadoinmueble" style="<?php echo $sStyleHidden_estadoinmueble; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_estadoinmueble_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_estadoinmueble_label"><span id="id_label_estadoinmueble"><?php echo $this->nm_new_label['estadoinmueble']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["estadoinmueble"]) &&  $this->nmgp_cmp_readonly["estadoinmueble"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_estadoinmueble']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_estadoinmueble'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_estadoinmueble']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_estadoinmueble'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_estadoinmueble']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_estadoinmueble'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_estadoinmueble']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_estadoinmueble'] = array(); 
    }

   $old_value_id_inmuebles = $this->id_inmuebles;
   $old_value_fechaingreso = $this->fechaingreso;
   $old_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $old_value_valor = $this->valor;
   $old_value_admoninmueble = $this->admoninmueble;
   $old_value_comision = $this->comision;
   $old_value_iva = $this->iva;
   $old_value_porcentaje_seguro = $this->porcentaje_seguro;
   $old_value_empleados_id_empleado = $this->empleados_id_empleado;
   $old_value_propietario_id_propietario = $this->propietario_id_propietario;
   $old_value_metros = $this->metros;
   $old_value_comedor = $this->comedor;
   $old_value_piscina = $this->piscina;
   $old_value_dormitorios = $this->dormitorios;
   $old_value_cocina = $this->cocina;
   $old_value_terraza = $this->terraza;
   $old_value_garaje = $this->garaje;
   $old_value_banos = $this->banos;
   $old_value_estrato = $this->estrato;
   $old_value_jardines = $this->jardines;
   $old_value_llaves = $this->llaves;
   $old_value_patio = $this->patio;
   $old_value_ascensor = $this->ascensor;
   $old_value_closet = $this->closet;
   $old_value_sala = $this->sala;
   $old_value_zlabores = $this->zlabores;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_id_inmuebles = $this->id_inmuebles;
   $unformatted_value_fechaingreso = $this->fechaingreso;
   $unformatted_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $unformatted_value_valor = $this->valor;
   $unformatted_value_admoninmueble = $this->admoninmueble;
   $unformatted_value_comision = $this->comision;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_porcentaje_seguro = $this->porcentaje_seguro;
   $unformatted_value_empleados_id_empleado = $this->empleados_id_empleado;
   $unformatted_value_propietario_id_propietario = $this->propietario_id_propietario;
   $unformatted_value_metros = $this->metros;
   $unformatted_value_comedor = $this->comedor;
   $unformatted_value_piscina = $this->piscina;
   $unformatted_value_dormitorios = $this->dormitorios;
   $unformatted_value_cocina = $this->cocina;
   $unformatted_value_terraza = $this->terraza;
   $unformatted_value_garaje = $this->garaje;
   $unformatted_value_banos = $this->banos;
   $unformatted_value_estrato = $this->estrato;
   $unformatted_value_jardines = $this->jardines;
   $unformatted_value_llaves = $this->llaves;
   $unformatted_value_patio = $this->patio;
   $unformatted_value_ascensor = $this->ascensor;
   $unformatted_value_closet = $this->closet;
   $unformatted_value_sala = $this->sala;
   $unformatted_value_zlabores = $this->zlabores;

   $destino_val_str = "''";
   if (!empty($this->destino))
   {
       if (is_array($this->destino))
       {
           $Tmp_array = $this->destino;
       }
       else
       {
           $Tmp_array = explode(";", $this->destino);
       }
       $destino_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $destino_val_str)
          {
             $destino_val_str .= ", ";
          }
          $destino_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $servicio_publico_val_str = "''";
   if (!empty($this->servicio_publico))
   {
       if (is_array($this->servicio_publico))
       {
           $Tmp_array = $this->servicio_publico;
       }
       else
       {
           $Tmp_array = explode(";", $this->servicio_publico);
       }
       $servicio_publico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $servicio_publico_val_str)
          {
             $servicio_publico_val_str .= ", ";
          }
          $servicio_publico_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id, descripcion  FROM estado_inmueble  ORDER BY descripcion";

   $this->id_inmuebles = $old_value_id_inmuebles;
   $this->fechaingreso = $old_value_fechaingreso;
   $this->ubicacion_id_ubicacion = $old_value_ubicacion_id_ubicacion;
   $this->valor = $old_value_valor;
   $this->admoninmueble = $old_value_admoninmueble;
   $this->comision = $old_value_comision;
   $this->iva = $old_value_iva;
   $this->porcentaje_seguro = $old_value_porcentaje_seguro;
   $this->empleados_id_empleado = $old_value_empleados_id_empleado;
   $this->propietario_id_propietario = $old_value_propietario_id_propietario;
   $this->metros = $old_value_metros;
   $this->comedor = $old_value_comedor;
   $this->piscina = $old_value_piscina;
   $this->dormitorios = $old_value_dormitorios;
   $this->cocina = $old_value_cocina;
   $this->terraza = $old_value_terraza;
   $this->garaje = $old_value_garaje;
   $this->banos = $old_value_banos;
   $this->estrato = $old_value_estrato;
   $this->jardines = $old_value_jardines;
   $this->llaves = $old_value_llaves;
   $this->patio = $old_value_patio;
   $this->ascensor = $old_value_ascensor;
   $this->closet = $old_value_closet;
   $this->sala = $old_value_sala;
   $this->zlabores = $old_value_zlabores;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_estadoinmueble'][] = $rs->fields[0];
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
   $estadoinmueble_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->estadoinmueble_1))
          {
              foreach ($this->estadoinmueble_1 as $tmp_estadoinmueble)
              {
                  if (trim($tmp_estadoinmueble) === trim($cadaselect[1])) { $estadoinmueble_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->estadoinmueble) === trim($cadaselect[1])) { $estadoinmueble_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="estadoinmueble" value="<?php echo $this->form_encode_input($estadoinmueble) . "\">" . $estadoinmueble_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_estadoinmueble();
   $x = 0 ; 
   $estadoinmueble_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->estadoinmueble_1))
          {
              foreach ($this->estadoinmueble_1 as $tmp_estadoinmueble)
              {
                  if (trim($tmp_estadoinmueble) === trim($cadaselect[1])) { $estadoinmueble_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->estadoinmueble) === trim($cadaselect[1])) { $estadoinmueble_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($estadoinmueble_look))
          {
              $estadoinmueble_look = $this->estadoinmueble;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_estadoinmueble\" class=\"css_estadoinmueble_line\" style=\"" .  $sStyleReadLab_estadoinmueble . "\">" . $this->form_encode_input($estadoinmueble_look) . "</span><span id=\"id_read_off_estadoinmueble\" style=\"" . $sStyleReadInp_estadoinmueble . "\">";
   echo " <span id=\"idAjaxSelect_estadoinmueble\"><select class=\"sc-js-input scFormObjectOdd css_estadoinmueble_obj\" style=\"\" id=\"id_sc_field_estadoinmueble\" name=\"estadoinmueble\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_estadoinmueble'][] = ''; 
   echo "  <option value=\"\"></option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->estadoinmueble) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->estadoinmueble)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_estadoinmueble_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_estadoinmueble_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['propietario_id_propietario']))
    {
        $this->nm_new_label['propietario_id_propietario'] = "PROPIETARIO";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $propietario_id_propietario = $this->propietario_id_propietario;
   $sStyleHidden_propietario_id_propietario = '';
   if (isset($this->nmgp_cmp_hidden['propietario_id_propietario']) && $this->nmgp_cmp_hidden['propietario_id_propietario'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['propietario_id_propietario']);
       $sStyleHidden_propietario_id_propietario = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_propietario_id_propietario = 'display: none;';
   $sStyleReadInp_propietario_id_propietario = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['propietario_id_propietario']) && $this->nmgp_cmp_readonly['propietario_id_propietario'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['propietario_id_propietario']);
       $sStyleReadLab_propietario_id_propietario = '';
       $sStyleReadInp_propietario_id_propietario = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['propietario_id_propietario']) && $this->nmgp_cmp_hidden['propietario_id_propietario'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="propietario_id_propietario" value="<?php echo $this->form_encode_input($propietario_id_propietario) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_propietario_id_propietario_line" id="hidden_field_data_propietario_id_propietario" style="<?php echo $sStyleHidden_propietario_id_propietario; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_propietario_id_propietario_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_propietario_id_propietario_label"><span id="id_label_propietario_id_propietario"><?php echo $this->nm_new_label['propietario_id_propietario']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['php_cmp_required']['propietario_id_propietario']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['php_cmp_required']['propietario_id_propietario'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["propietario_id_propietario"]) &&  $this->nmgp_cmp_readonly["propietario_id_propietario"] == "on") { 

 ?>
<input type="hidden" name="propietario_id_propietario" value="<?php echo $this->form_encode_input($propietario_id_propietario) . "\">" . $propietario_id_propietario . ""; ?>
<?php } else { ?>

<?php
$aRecData['propietario_id_propietario'] = $this->propietario_id_propietario;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_propietario_id_propietario']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_propietario_id_propietario'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_propietario_id_propietario']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_propietario_id_propietario'] = array(); 
    }

   $old_value_id_inmuebles = $this->id_inmuebles;
   $old_value_fechaingreso = $this->fechaingreso;
   $old_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $old_value_valor = $this->valor;
   $old_value_admoninmueble = $this->admoninmueble;
   $old_value_comision = $this->comision;
   $old_value_iva = $this->iva;
   $old_value_porcentaje_seguro = $this->porcentaje_seguro;
   $old_value_empleados_id_empleado = $this->empleados_id_empleado;
   $old_value_propietario_id_propietario = $this->propietario_id_propietario;
   $old_value_metros = $this->metros;
   $old_value_comedor = $this->comedor;
   $old_value_piscina = $this->piscina;
   $old_value_dormitorios = $this->dormitorios;
   $old_value_cocina = $this->cocina;
   $old_value_terraza = $this->terraza;
   $old_value_garaje = $this->garaje;
   $old_value_banos = $this->banos;
   $old_value_estrato = $this->estrato;
   $old_value_jardines = $this->jardines;
   $old_value_llaves = $this->llaves;
   $old_value_patio = $this->patio;
   $old_value_ascensor = $this->ascensor;
   $old_value_closet = $this->closet;
   $old_value_sala = $this->sala;
   $old_value_zlabores = $this->zlabores;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("propietario_id_propietario");

   $unformatted_value_id_inmuebles = $this->id_inmuebles;
   $unformatted_value_fechaingreso = $this->fechaingreso;
   $unformatted_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $unformatted_value_valor = $this->valor;
   $unformatted_value_admoninmueble = $this->admoninmueble;
   $unformatted_value_comision = $this->comision;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_porcentaje_seguro = $this->porcentaje_seguro;
   $unformatted_value_empleados_id_empleado = $this->empleados_id_empleado;
   $unformatted_value_propietario_id_propietario = $this->propietario_id_propietario;
   $unformatted_value_metros = $this->metros;
   $unformatted_value_comedor = $this->comedor;
   $unformatted_value_piscina = $this->piscina;
   $unformatted_value_dormitorios = $this->dormitorios;
   $unformatted_value_cocina = $this->cocina;
   $unformatted_value_terraza = $this->terraza;
   $unformatted_value_garaje = $this->garaje;
   $unformatted_value_banos = $this->banos;
   $unformatted_value_estrato = $this->estrato;
   $unformatted_value_jardines = $this->jardines;
   $unformatted_value_llaves = $this->llaves;
   $unformatted_value_patio = $this->patio;
   $unformatted_value_ascensor = $this->ascensor;
   $unformatted_value_closet = $this->closet;
   $unformatted_value_sala = $this->sala;
   $unformatted_value_zlabores = $this->zlabores;

   $destino_val_str = "''";
   if (!empty($this->destino))
   {
       if (is_array($this->destino))
       {
           $Tmp_array = $this->destino;
       }
       else
       {
           $Tmp_array = explode(";", $this->destino);
       }
       $destino_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $destino_val_str)
          {
             $destino_val_str .= ", ";
          }
          $destino_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $servicio_publico_val_str = "''";
   if (!empty($this->servicio_publico))
   {
       if (is_array($this->servicio_publico))
       {
           $Tmp_array = $this->servicio_publico;
       }
       else
       {
           $Tmp_array = explode(";", $this->servicio_publico);
       }
       $servicio_publico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $servicio_publico_val_str)
          {
             $servicio_publico_val_str .= ", ";
          }
          $servicio_publico_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT idproveedores, razon_social FROM proveedores WHERE idproveedores = " . substr($this->Db->qstr($this->propietario_id_propietario), 1, -1) . " ORDER BY razon_social";

   $this->id_inmuebles = $old_value_id_inmuebles;
   $this->fechaingreso = $old_value_fechaingreso;
   $this->ubicacion_id_ubicacion = $old_value_ubicacion_id_ubicacion;
   $this->valor = $old_value_valor;
   $this->admoninmueble = $old_value_admoninmueble;
   $this->comision = $old_value_comision;
   $this->iva = $old_value_iva;
   $this->porcentaje_seguro = $old_value_porcentaje_seguro;
   $this->empleados_id_empleado = $old_value_empleados_id_empleado;
   $this->propietario_id_propietario = $old_value_propietario_id_propietario;
   $this->metros = $old_value_metros;
   $this->comedor = $old_value_comedor;
   $this->piscina = $old_value_piscina;
   $this->dormitorios = $old_value_dormitorios;
   $this->cocina = $old_value_cocina;
   $this->terraza = $old_value_terraza;
   $this->garaje = $old_value_garaje;
   $this->banos = $old_value_banos;
   $this->estrato = $old_value_estrato;
   $this->jardines = $old_value_jardines;
   $this->llaves = $old_value_llaves;
   $this->patio = $old_value_patio;
   $this->ascensor = $old_value_ascensor;
   $this->closet = $old_value_closet;
   $this->sala = $old_value_sala;
   $this->zlabores = $old_value_zlabores;

   if ('' != $this->propietario_id_propietario)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_propietario_id_propietario'][] = $rs->fields[0];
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
$propietario_id_propietario_look = (isset($aLookup[0][$unformatted_value_propietario_id_propietario])) ? $aLookup[0][$unformatted_value_propietario_id_propietario] : $this->propietario_id_propietario;
?>
<span id="id_read_on_propietario_id_propietario" class="sc-ui-readonly-propietario_id_propietario css_propietario_id_propietario_line" style="<?php echo $sStyleReadLab_propietario_id_propietario; ?>"><?php echo str_replace("<", "&lt;", $propietario_id_propietario_look); ?></span><span id="id_read_off_propietario_id_propietario" style="white-space: nowrap;<?php echo $sStyleReadInp_propietario_id_propietario; ?>">
 <input class="sc-js-input scFormObjectOdd css_propietario_id_propietario_obj" style="display: none;" id="id_sc_field_propietario_id_propietario" type=text name="propietario_id_propietario" value="<?php echo $this->form_encode_input($propietario_id_propietario) ?>"
 size=20 style="display: none" alt="{datatype: 'integer', maxLength: 20, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['propietario_id_propietario']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['propietario_id_propietario']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['propietario_id_propietario'] = $this->propietario_id_propietario;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_propietario_id_propietario']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_propietario_id_propietario'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_propietario_id_propietario']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_propietario_id_propietario'] = array(); 
    }

   $old_value_id_inmuebles = $this->id_inmuebles;
   $old_value_fechaingreso = $this->fechaingreso;
   $old_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $old_value_valor = $this->valor;
   $old_value_admoninmueble = $this->admoninmueble;
   $old_value_comision = $this->comision;
   $old_value_iva = $this->iva;
   $old_value_porcentaje_seguro = $this->porcentaje_seguro;
   $old_value_empleados_id_empleado = $this->empleados_id_empleado;
   $old_value_propietario_id_propietario = $this->propietario_id_propietario;
   $old_value_metros = $this->metros;
   $old_value_comedor = $this->comedor;
   $old_value_piscina = $this->piscina;
   $old_value_dormitorios = $this->dormitorios;
   $old_value_cocina = $this->cocina;
   $old_value_terraza = $this->terraza;
   $old_value_garaje = $this->garaje;
   $old_value_banos = $this->banos;
   $old_value_estrato = $this->estrato;
   $old_value_jardines = $this->jardines;
   $old_value_llaves = $this->llaves;
   $old_value_patio = $this->patio;
   $old_value_ascensor = $this->ascensor;
   $old_value_closet = $this->closet;
   $old_value_sala = $this->sala;
   $old_value_zlabores = $this->zlabores;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("propietario_id_propietario");

   $unformatted_value_id_inmuebles = $this->id_inmuebles;
   $unformatted_value_fechaingreso = $this->fechaingreso;
   $unformatted_value_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion;
   $unformatted_value_valor = $this->valor;
   $unformatted_value_admoninmueble = $this->admoninmueble;
   $unformatted_value_comision = $this->comision;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_porcentaje_seguro = $this->porcentaje_seguro;
   $unformatted_value_empleados_id_empleado = $this->empleados_id_empleado;
   $unformatted_value_propietario_id_propietario = $this->propietario_id_propietario;
   $unformatted_value_metros = $this->metros;
   $unformatted_value_comedor = $this->comedor;
   $unformatted_value_piscina = $this->piscina;
   $unformatted_value_dormitorios = $this->dormitorios;
   $unformatted_value_cocina = $this->cocina;
   $unformatted_value_terraza = $this->terraza;
   $unformatted_value_garaje = $this->garaje;
   $unformatted_value_banos = $this->banos;
   $unformatted_value_estrato = $this->estrato;
   $unformatted_value_jardines = $this->jardines;
   $unformatted_value_llaves = $this->llaves;
   $unformatted_value_patio = $this->patio;
   $unformatted_value_ascensor = $this->ascensor;
   $unformatted_value_closet = $this->closet;
   $unformatted_value_sala = $this->sala;
   $unformatted_value_zlabores = $this->zlabores;

   $destino_val_str = "''";
   if (!empty($this->destino))
   {
       if (is_array($this->destino))
       {
           $Tmp_array = $this->destino;
       }
       else
       {
           $Tmp_array = explode(";", $this->destino);
       }
       $destino_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $destino_val_str)
          {
             $destino_val_str .= ", ";
          }
          $destino_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $servicio_publico_val_str = "''";
   if (!empty($this->servicio_publico))
   {
       if (is_array($this->servicio_publico))
       {
           $Tmp_array = $this->servicio_publico;
       }
       else
       {
           $Tmp_array = explode(";", $this->servicio_publico);
       }
       $servicio_publico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $servicio_publico_val_str)
          {
             $servicio_publico_val_str .= ", ";
          }
          $servicio_publico_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT idproveedores, razon_social FROM proveedores WHERE idproveedores = " . substr($this->Db->qstr($this->propietario_id_propietario), 1, -1) . " ORDER BY razon_social";

   $this->id_inmuebles = $old_value_id_inmuebles;
   $this->fechaingreso = $old_value_fechaingreso;
   $this->ubicacion_id_ubicacion = $old_value_ubicacion_id_ubicacion;
   $this->valor = $old_value_valor;
   $this->admoninmueble = $old_value_admoninmueble;
   $this->comision = $old_value_comision;
   $this->iva = $old_value_iva;
   $this->porcentaje_seguro = $old_value_porcentaje_seguro;
   $this->empleados_id_empleado = $old_value_empleados_id_empleado;
   $this->propietario_id_propietario = $old_value_propietario_id_propietario;
   $this->metros = $old_value_metros;
   $this->comedor = $old_value_comedor;
   $this->piscina = $old_value_piscina;
   $this->dormitorios = $old_value_dormitorios;
   $this->cocina = $old_value_cocina;
   $this->terraza = $old_value_terraza;
   $this->garaje = $old_value_garaje;
   $this->banos = $old_value_banos;
   $this->estrato = $old_value_estrato;
   $this->jardines = $old_value_jardines;
   $this->llaves = $old_value_llaves;
   $this->patio = $old_value_patio;
   $this->ascensor = $old_value_ascensor;
   $this->closet = $old_value_closet;
   $this->sala = $old_value_sala;
   $this->zlabores = $old_value_zlabores;

   if ('' != $this->propietario_id_propietario)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lookup_propietario_id_propietario'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_propietario_id_propietario])) ? $aLookup[0][$unformatted_value_propietario_id_propietario] : '';
?>
<input type="text" id="id_ac_propietario_id_propietario" name="propietario_id_propietario_autocomp" class="scFormObjectOdd sc-ui-autocomp-propietario_id_propietario css_propietario_id_propietario_obj" size="30" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 20, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['propietario_id_propietario']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['propietario_id_propietario']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  />
<?php
   if (isset($this->Ini->sc_lig_md5["form_suppliers"]) && $this->Ini->sc_lig_md5["form_suppliers"] == "S") {
       $Parms_Lig  = "nm_evt_ret_edit*scindo_ajax_form_inmuebles_mob_lkpedt_refresh_propietario_id_propietario*scoutnmgp_url_saida*scin*scoutsc_redir_atualiz*scinok*scout";
       $Md5_Lig    = "@SC_par@" . $this->form_encode_input($this->Ini->sc_page) . "@SC_par@form_inmuebles_mob@SC_par@" . md5($Parms_Lig);
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_inmuebles_mob']['Lig_Md5'][md5($Parms_Lig)] = $Parms_Lig;
   } else {
       $Md5_Lig  = "nm_evt_ret_edit*scindo_ajax_form_inmuebles_mob_lkpedt_refresh_propietario_id_propietario*scoutnmgp_url_saida*scin*scoutsc_redir_atualiz*scinok*scout";
   }
?>
<?php echo nmButtonOutput($this->arr_buttons, "bform_lookuplink", "nm_submit_cap('" . $this->Ini->link_form_suppliers_edit. "', '" . $Md5_Lig . "')", "nm_submit_cap('" . $this->Ini->link_form_suppliers_edit. "', '" . $Md5_Lig . "')", "fldedt_propietario_id_propietario", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_propietario_id_propietario_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_propietario_id_propietario_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_propietario_id_propietario_dumb = ('' == $sStyleHidden_propietario_id_propietario) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_propietario_id_propietario_dumb" style="<?php echo $sStyleHidden_propietario_id_propietario_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf3\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>CARACTERISTICAS DEL INMUEBLE<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['metros']))
    {
        $this->nm_new_label['metros'] = "Área (m2)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $metros = $this->metros;
   $sStyleHidden_metros = '';
   if (isset($this->nmgp_cmp_hidden['metros']) && $this->nmgp_cmp_hidden['metros'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['metros']);
       $sStyleHidden_metros = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_metros = 'display: none;';
   $sStyleReadInp_metros = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['metros']) && $this->nmgp_cmp_readonly['metros'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['metros']);
       $sStyleReadLab_metros = '';
       $sStyleReadInp_metros = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['metros']) && $this->nmgp_cmp_hidden['metros'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="metros" value="<?php echo $this->form_encode_input($metros) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_metros_line" id="hidden_field_data_metros" style="<?php echo $sStyleHidden_metros; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_metros_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_metros_label"><span id="id_label_metros"><?php echo $this->nm_new_label['metros']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["metros"]) &&  $this->nmgp_cmp_readonly["metros"] == "on") { 

 ?>
<input type="hidden" name="metros" value="<?php echo $this->form_encode_input($metros) . "\">" . $metros . ""; ?>
<?php } else { ?>
<span id="id_read_on_metros" class="sc-ui-readonly-metros css_metros_line" style="<?php echo $sStyleReadLab_metros; ?>"><?php echo $this->form_encode_input($this->metros); ?></span><span id="id_read_off_metros" style="white-space: nowrap;<?php echo $sStyleReadInp_metros; ?>">
 <input class="sc-js-input scFormObjectOdd css_metros_obj" style="" id="id_sc_field_metros" type=text name="metros" value="<?php echo $this->form_encode_input($metros) ?>"
 size=10 alt="{datatype: 'integer', maxLength: 10, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['metros']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['metros']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_metros_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_metros_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['comedor']))
    {
        $this->nm_new_label['comedor'] = "Comedor";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $comedor = $this->comedor;
   $sStyleHidden_comedor = '';
   if (isset($this->nmgp_cmp_hidden['comedor']) && $this->nmgp_cmp_hidden['comedor'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['comedor']);
       $sStyleHidden_comedor = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_comedor = 'display: none;';
   $sStyleReadInp_comedor = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['comedor']) && $this->nmgp_cmp_readonly['comedor'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['comedor']);
       $sStyleReadLab_comedor = '';
       $sStyleReadInp_comedor = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['comedor']) && $this->nmgp_cmp_hidden['comedor'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="comedor" value="<?php echo $this->form_encode_input($comedor) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_comedor_line" id="hidden_field_data_comedor" style="<?php echo $sStyleHidden_comedor; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_comedor_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_comedor_label"><span id="id_label_comedor"><?php echo $this->nm_new_label['comedor']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["comedor"]) &&  $this->nmgp_cmp_readonly["comedor"] == "on") { 

 ?>
<input type="hidden" name="comedor" value="<?php echo $this->form_encode_input($comedor) . "\">" . $comedor . ""; ?>
<?php } else { ?>
<span id="id_read_on_comedor" class="sc-ui-readonly-comedor css_comedor_line" style="<?php echo $sStyleReadLab_comedor; ?>"><?php echo $this->form_encode_input($this->comedor); ?></span><span id="id_read_off_comedor" style="white-space: nowrap;<?php echo $sStyleReadInp_comedor; ?>">
 <input class="sc-js-input scFormObjectOdd css_comedor_obj" style="" id="id_sc_field_comedor" type=text name="comedor" value="<?php echo $this->form_encode_input($comedor) ?>"
 size=10 alt="{datatype: 'integer', maxLength: 10, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['comedor']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['comedor']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_comedor_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_comedor_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['estudio']))
    {
        $this->nm_new_label['estudio'] = "Estudio";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $estudio = $this->estudio;
   $sStyleHidden_estudio = '';
   if (isset($this->nmgp_cmp_hidden['estudio']) && $this->nmgp_cmp_hidden['estudio'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['estudio']);
       $sStyleHidden_estudio = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_estudio = 'display: none;';
   $sStyleReadInp_estudio = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['estudio']) && $this->nmgp_cmp_readonly['estudio'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['estudio']);
       $sStyleReadLab_estudio = '';
       $sStyleReadInp_estudio = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['estudio']) && $this->nmgp_cmp_hidden['estudio'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="estudio" value="<?php echo $this->form_encode_input($estudio) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_estudio_line" id="hidden_field_data_estudio" style="<?php echo $sStyleHidden_estudio; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_estudio_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_estudio_label"><span id="id_label_estudio"><?php echo $this->nm_new_label['estudio']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["estudio"]) &&  $this->nmgp_cmp_readonly["estudio"] == "on") { 

 ?>
<input type="hidden" name="estudio" value="<?php echo $this->form_encode_input($estudio) . "\">" . $estudio . ""; ?>
<?php } else { ?>
<span id="id_read_on_estudio" class="sc-ui-readonly-estudio css_estudio_line" style="<?php echo $sStyleReadLab_estudio; ?>"><?php echo $this->form_encode_input($this->estudio); ?></span><span id="id_read_off_estudio" style="white-space: nowrap;<?php echo $sStyleReadInp_estudio; ?>">
 <input class="sc-js-input scFormObjectOdd css_estudio_obj" style="" id="id_sc_field_estudio" type=text name="estudio" value="<?php echo $this->form_encode_input($estudio) ?>"
 size=10 maxlength=255 alt="{datatype: 'text', maxLength: 255, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_estudio_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_estudio_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['piscina']))
    {
        $this->nm_new_label['piscina'] = "Piscina";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $piscina = $this->piscina;
   $sStyleHidden_piscina = '';
   if (isset($this->nmgp_cmp_hidden['piscina']) && $this->nmgp_cmp_hidden['piscina'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['piscina']);
       $sStyleHidden_piscina = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_piscina = 'display: none;';
   $sStyleReadInp_piscina = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['piscina']) && $this->nmgp_cmp_readonly['piscina'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['piscina']);
       $sStyleReadLab_piscina = '';
       $sStyleReadInp_piscina = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['piscina']) && $this->nmgp_cmp_hidden['piscina'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="piscina" value="<?php echo $this->form_encode_input($piscina) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_piscina_line" id="hidden_field_data_piscina" style="<?php echo $sStyleHidden_piscina; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_piscina_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_piscina_label"><span id="id_label_piscina"><?php echo $this->nm_new_label['piscina']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["piscina"]) &&  $this->nmgp_cmp_readonly["piscina"] == "on") { 

 ?>
<input type="hidden" name="piscina" value="<?php echo $this->form_encode_input($piscina) . "\">" . $piscina . ""; ?>
<?php } else { ?>
<span id="id_read_on_piscina" class="sc-ui-readonly-piscina css_piscina_line" style="<?php echo $sStyleReadLab_piscina; ?>"><?php echo $this->form_encode_input($this->piscina); ?></span><span id="id_read_off_piscina" style="white-space: nowrap;<?php echo $sStyleReadInp_piscina; ?>">
 <input class="sc-js-input scFormObjectOdd css_piscina_obj" style="" id="id_sc_field_piscina" type=text name="piscina" value="<?php echo $this->form_encode_input($piscina) ?>"
 size=10 alt="{datatype: 'integer', maxLength: 10, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['piscina']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['piscina']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_piscina_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_piscina_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['dormitorios']))
    {
        $this->nm_new_label['dormitorios'] = "Dormitorios";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $dormitorios = $this->dormitorios;
   $sStyleHidden_dormitorios = '';
   if (isset($this->nmgp_cmp_hidden['dormitorios']) && $this->nmgp_cmp_hidden['dormitorios'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['dormitorios']);
       $sStyleHidden_dormitorios = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_dormitorios = 'display: none;';
   $sStyleReadInp_dormitorios = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['dormitorios']) && $this->nmgp_cmp_readonly['dormitorios'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['dormitorios']);
       $sStyleReadLab_dormitorios = '';
       $sStyleReadInp_dormitorios = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['dormitorios']) && $this->nmgp_cmp_hidden['dormitorios'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="dormitorios" value="<?php echo $this->form_encode_input($dormitorios) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_dormitorios_line" id="hidden_field_data_dormitorios" style="<?php echo $sStyleHidden_dormitorios; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_dormitorios_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_dormitorios_label"><span id="id_label_dormitorios"><?php echo $this->nm_new_label['dormitorios']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["dormitorios"]) &&  $this->nmgp_cmp_readonly["dormitorios"] == "on") { 

 ?>
<input type="hidden" name="dormitorios" value="<?php echo $this->form_encode_input($dormitorios) . "\">" . $dormitorios . ""; ?>
<?php } else { ?>
<span id="id_read_on_dormitorios" class="sc-ui-readonly-dormitorios css_dormitorios_line" style="<?php echo $sStyleReadLab_dormitorios; ?>"><?php echo $this->form_encode_input($this->dormitorios); ?></span><span id="id_read_off_dormitorios" style="white-space: nowrap;<?php echo $sStyleReadInp_dormitorios; ?>">
 <input class="sc-js-input scFormObjectOdd css_dormitorios_obj" style="" id="id_sc_field_dormitorios" type=text name="dormitorios" value="<?php echo $this->form_encode_input($dormitorios) ?>"
 size=10 alt="{datatype: 'integer', maxLength: 10, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['dormitorios']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['dormitorios']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_dormitorios_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_dormitorios_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cocina']))
    {
        $this->nm_new_label['cocina'] = "Cocina";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cocina = $this->cocina;
   $sStyleHidden_cocina = '';
   if (isset($this->nmgp_cmp_hidden['cocina']) && $this->nmgp_cmp_hidden['cocina'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cocina']);
       $sStyleHidden_cocina = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cocina = 'display: none;';
   $sStyleReadInp_cocina = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cocina']) && $this->nmgp_cmp_readonly['cocina'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cocina']);
       $sStyleReadLab_cocina = '';
       $sStyleReadInp_cocina = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cocina']) && $this->nmgp_cmp_hidden['cocina'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cocina" value="<?php echo $this->form_encode_input($cocina) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cocina_line" id="hidden_field_data_cocina" style="<?php echo $sStyleHidden_cocina; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cocina_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cocina_label"><span id="id_label_cocina"><?php echo $this->nm_new_label['cocina']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cocina"]) &&  $this->nmgp_cmp_readonly["cocina"] == "on") { 

 ?>
<input type="hidden" name="cocina" value="<?php echo $this->form_encode_input($cocina) . "\">" . $cocina . ""; ?>
<?php } else { ?>
<span id="id_read_on_cocina" class="sc-ui-readonly-cocina css_cocina_line" style="<?php echo $sStyleReadLab_cocina; ?>"><?php echo $this->form_encode_input($this->cocina); ?></span><span id="id_read_off_cocina" style="white-space: nowrap;<?php echo $sStyleReadInp_cocina; ?>">
 <input class="sc-js-input scFormObjectOdd css_cocina_obj" style="" id="id_sc_field_cocina" type=text name="cocina" value="<?php echo $this->form_encode_input($cocina) ?>"
 size=10 alt="{datatype: 'integer', maxLength: 10, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cocina']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cocina']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cocina_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cocina_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['terraza']))
    {
        $this->nm_new_label['terraza'] = "Terraza";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $terraza = $this->terraza;
   $sStyleHidden_terraza = '';
   if (isset($this->nmgp_cmp_hidden['terraza']) && $this->nmgp_cmp_hidden['terraza'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['terraza']);
       $sStyleHidden_terraza = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_terraza = 'display: none;';
   $sStyleReadInp_terraza = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['terraza']) && $this->nmgp_cmp_readonly['terraza'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['terraza']);
       $sStyleReadLab_terraza = '';
       $sStyleReadInp_terraza = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['terraza']) && $this->nmgp_cmp_hidden['terraza'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="terraza" value="<?php echo $this->form_encode_input($terraza) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_terraza_line" id="hidden_field_data_terraza" style="<?php echo $sStyleHidden_terraza; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_terraza_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_terraza_label"><span id="id_label_terraza"><?php echo $this->nm_new_label['terraza']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["terraza"]) &&  $this->nmgp_cmp_readonly["terraza"] == "on") { 

 ?>
<input type="hidden" name="terraza" value="<?php echo $this->form_encode_input($terraza) . "\">" . $terraza . ""; ?>
<?php } else { ?>
<span id="id_read_on_terraza" class="sc-ui-readonly-terraza css_terraza_line" style="<?php echo $sStyleReadLab_terraza; ?>"><?php echo $this->form_encode_input($this->terraza); ?></span><span id="id_read_off_terraza" style="white-space: nowrap;<?php echo $sStyleReadInp_terraza; ?>">
 <input class="sc-js-input scFormObjectOdd css_terraza_obj" style="" id="id_sc_field_terraza" type=text name="terraza" value="<?php echo $this->form_encode_input($terraza) ?>"
 size=10 alt="{datatype: 'integer', maxLength: 10, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['terraza']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['terraza']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_terraza_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_terraza_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['garaje']))
    {
        $this->nm_new_label['garaje'] = "Garajes";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $garaje = $this->garaje;
   $sStyleHidden_garaje = '';
   if (isset($this->nmgp_cmp_hidden['garaje']) && $this->nmgp_cmp_hidden['garaje'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['garaje']);
       $sStyleHidden_garaje = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_garaje = 'display: none;';
   $sStyleReadInp_garaje = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['garaje']) && $this->nmgp_cmp_readonly['garaje'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['garaje']);
       $sStyleReadLab_garaje = '';
       $sStyleReadInp_garaje = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['garaje']) && $this->nmgp_cmp_hidden['garaje'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="garaje" value="<?php echo $this->form_encode_input($garaje) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_garaje_line" id="hidden_field_data_garaje" style="<?php echo $sStyleHidden_garaje; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_garaje_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_garaje_label"><span id="id_label_garaje"><?php echo $this->nm_new_label['garaje']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["garaje"]) &&  $this->nmgp_cmp_readonly["garaje"] == "on") { 

 ?>
<input type="hidden" name="garaje" value="<?php echo $this->form_encode_input($garaje) . "\">" . $garaje . ""; ?>
<?php } else { ?>
<span id="id_read_on_garaje" class="sc-ui-readonly-garaje css_garaje_line" style="<?php echo $sStyleReadLab_garaje; ?>"><?php echo $this->form_encode_input($this->garaje); ?></span><span id="id_read_off_garaje" style="white-space: nowrap;<?php echo $sStyleReadInp_garaje; ?>">
 <input class="sc-js-input scFormObjectOdd css_garaje_obj" style="" id="id_sc_field_garaje" type=text name="garaje" value="<?php echo $this->form_encode_input($garaje) ?>"
 size=10 alt="{datatype: 'integer', maxLength: 10, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['garaje']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['garaje']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_garaje_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_garaje_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['banos']))
    {
        $this->nm_new_label['banos'] = "Baños";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $banos = $this->banos;
   $sStyleHidden_banos = '';
   if (isset($this->nmgp_cmp_hidden['banos']) && $this->nmgp_cmp_hidden['banos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['banos']);
       $sStyleHidden_banos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_banos = 'display: none;';
   $sStyleReadInp_banos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['banos']) && $this->nmgp_cmp_readonly['banos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['banos']);
       $sStyleReadLab_banos = '';
       $sStyleReadInp_banos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['banos']) && $this->nmgp_cmp_hidden['banos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="banos" value="<?php echo $this->form_encode_input($banos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_banos_line" id="hidden_field_data_banos" style="<?php echo $sStyleHidden_banos; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_banos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_banos_label"><span id="id_label_banos"><?php echo $this->nm_new_label['banos']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["banos"]) &&  $this->nmgp_cmp_readonly["banos"] == "on") { 

 ?>
<input type="hidden" name="banos" value="<?php echo $this->form_encode_input($banos) . "\">" . $banos . ""; ?>
<?php } else { ?>
<span id="id_read_on_banos" class="sc-ui-readonly-banos css_banos_line" style="<?php echo $sStyleReadLab_banos; ?>"><?php echo $this->form_encode_input($this->banos); ?></span><span id="id_read_off_banos" style="white-space: nowrap;<?php echo $sStyleReadInp_banos; ?>">
 <input class="sc-js-input scFormObjectOdd css_banos_obj" style="" id="id_sc_field_banos" type=text name="banos" value="<?php echo $this->form_encode_input($banos) ?>"
 size=10 alt="{datatype: 'integer', maxLength: 10, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['banos']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['banos']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_banos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_banos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['hservicio']))
    {
        $this->nm_new_label['hservicio'] = "Hab. de Servicio";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $hservicio = $this->hservicio;
   $sStyleHidden_hservicio = '';
   if (isset($this->nmgp_cmp_hidden['hservicio']) && $this->nmgp_cmp_hidden['hservicio'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['hservicio']);
       $sStyleHidden_hservicio = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_hservicio = 'display: none;';
   $sStyleReadInp_hservicio = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['hservicio']) && $this->nmgp_cmp_readonly['hservicio'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['hservicio']);
       $sStyleReadLab_hservicio = '';
       $sStyleReadInp_hservicio = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['hservicio']) && $this->nmgp_cmp_hidden['hservicio'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="hservicio" value="<?php echo $this->form_encode_input($hservicio) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_hservicio_line" id="hidden_field_data_hservicio" style="<?php echo $sStyleHidden_hservicio; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_hservicio_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_hservicio_label"><span id="id_label_hservicio"><?php echo $this->nm_new_label['hservicio']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["hservicio"]) &&  $this->nmgp_cmp_readonly["hservicio"] == "on") { 

 ?>
<input type="hidden" name="hservicio" value="<?php echo $this->form_encode_input($hservicio) . "\">" . $hservicio . ""; ?>
<?php } else { ?>
<span id="id_read_on_hservicio" class="sc-ui-readonly-hservicio css_hservicio_line" style="<?php echo $sStyleReadLab_hservicio; ?>"><?php echo $this->form_encode_input($this->hservicio); ?></span><span id="id_read_off_hservicio" style="white-space: nowrap;<?php echo $sStyleReadInp_hservicio; ?>">
 <input class="sc-js-input scFormObjectOdd css_hservicio_obj" style="" id="id_sc_field_hservicio" type=text name="hservicio" value="<?php echo $this->form_encode_input($hservicio) ?>"
 size=10 maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_hservicio_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_hservicio_text"></span></td></tr></table></td></tr></table> </TD>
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
?>
<?php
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
<?php if (isset($this->nmgp_cmp_hidden['estrato']) && $this->nmgp_cmp_hidden['estrato'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="estrato" value="<?php echo $this->form_encode_input($estrato) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_estrato_line" id="hidden_field_data_estrato" style="<?php echo $sStyleHidden_estrato; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_estrato_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_estrato_label"><span id="id_label_estrato"><?php echo $this->nm_new_label['estrato']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["estrato"]) &&  $this->nmgp_cmp_readonly["estrato"] == "on") { 

 ?>
<input type="hidden" name="estrato" value="<?php echo $this->form_encode_input($estrato) . "\">" . $estrato . ""; ?>
<?php } else { ?>
<span id="id_read_on_estrato" class="sc-ui-readonly-estrato css_estrato_line" style="<?php echo $sStyleReadLab_estrato; ?>"><?php echo $this->form_encode_input($this->estrato); ?></span><span id="id_read_off_estrato" style="white-space: nowrap;<?php echo $sStyleReadInp_estrato; ?>">
 <input class="sc-js-input scFormObjectOdd css_estrato_obj" style="" id="id_sc_field_estrato" type=text name="estrato" value="<?php echo $this->form_encode_input($estrato) ?>"
 size=10 alt="{datatype: 'integer', maxLength: 6, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['estrato']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['estrato']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_estrato_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_estrato_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['jardines']))
    {
        $this->nm_new_label['jardines'] = "Jardines";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $jardines = $this->jardines;
   $sStyleHidden_jardines = '';
   if (isset($this->nmgp_cmp_hidden['jardines']) && $this->nmgp_cmp_hidden['jardines'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['jardines']);
       $sStyleHidden_jardines = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_jardines = 'display: none;';
   $sStyleReadInp_jardines = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['jardines']) && $this->nmgp_cmp_readonly['jardines'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['jardines']);
       $sStyleReadLab_jardines = '';
       $sStyleReadInp_jardines = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['jardines']) && $this->nmgp_cmp_hidden['jardines'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="jardines" value="<?php echo $this->form_encode_input($jardines) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_jardines_line" id="hidden_field_data_jardines" style="<?php echo $sStyleHidden_jardines; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_jardines_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_jardines_label"><span id="id_label_jardines"><?php echo $this->nm_new_label['jardines']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["jardines"]) &&  $this->nmgp_cmp_readonly["jardines"] == "on") { 

 ?>
<input type="hidden" name="jardines" value="<?php echo $this->form_encode_input($jardines) . "\">" . $jardines . ""; ?>
<?php } else { ?>
<span id="id_read_on_jardines" class="sc-ui-readonly-jardines css_jardines_line" style="<?php echo $sStyleReadLab_jardines; ?>"><?php echo $this->form_encode_input($this->jardines); ?></span><span id="id_read_off_jardines" style="white-space: nowrap;<?php echo $sStyleReadInp_jardines; ?>">
 <input class="sc-js-input scFormObjectOdd css_jardines_obj" style="" id="id_sc_field_jardines" type=text name="jardines" value="<?php echo $this->form_encode_input($jardines) ?>"
 size=10 alt="{datatype: 'integer', maxLength: 10, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['jardines']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['jardines']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_jardines_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_jardines_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['llaves']))
    {
        $this->nm_new_label['llaves'] = "LLaves";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $llaves = $this->llaves;
   $sStyleHidden_llaves = '';
   if (isset($this->nmgp_cmp_hidden['llaves']) && $this->nmgp_cmp_hidden['llaves'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['llaves']);
       $sStyleHidden_llaves = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_llaves = 'display: none;';
   $sStyleReadInp_llaves = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['llaves']) && $this->nmgp_cmp_readonly['llaves'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['llaves']);
       $sStyleReadLab_llaves = '';
       $sStyleReadInp_llaves = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['llaves']) && $this->nmgp_cmp_hidden['llaves'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="llaves" value="<?php echo $this->form_encode_input($llaves) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_llaves_line" id="hidden_field_data_llaves" style="<?php echo $sStyleHidden_llaves; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_llaves_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_llaves_label"><span id="id_label_llaves"><?php echo $this->nm_new_label['llaves']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["llaves"]) &&  $this->nmgp_cmp_readonly["llaves"] == "on") { 

 ?>
<input type="hidden" name="llaves" value="<?php echo $this->form_encode_input($llaves) . "\">" . $llaves . ""; ?>
<?php } else { ?>
<span id="id_read_on_llaves" class="sc-ui-readonly-llaves css_llaves_line" style="<?php echo $sStyleReadLab_llaves; ?>"><?php echo $this->form_encode_input($this->llaves); ?></span><span id="id_read_off_llaves" style="white-space: nowrap;<?php echo $sStyleReadInp_llaves; ?>">
 <input class="sc-js-input scFormObjectOdd css_llaves_obj" style="" id="id_sc_field_llaves" type=text name="llaves" value="<?php echo $this->form_encode_input($llaves) ?>"
 size=10 alt="{datatype: 'integer', maxLength: 10, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['llaves']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['llaves']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_llaves_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_llaves_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['patio']))
    {
        $this->nm_new_label['patio'] = "Patio";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $patio = $this->patio;
   $sStyleHidden_patio = '';
   if (isset($this->nmgp_cmp_hidden['patio']) && $this->nmgp_cmp_hidden['patio'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['patio']);
       $sStyleHidden_patio = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_patio = 'display: none;';
   $sStyleReadInp_patio = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['patio']) && $this->nmgp_cmp_readonly['patio'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['patio']);
       $sStyleReadLab_patio = '';
       $sStyleReadInp_patio = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['patio']) && $this->nmgp_cmp_hidden['patio'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="patio" value="<?php echo $this->form_encode_input($patio) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_patio_line" id="hidden_field_data_patio" style="<?php echo $sStyleHidden_patio; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_patio_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_patio_label"><span id="id_label_patio"><?php echo $this->nm_new_label['patio']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["patio"]) &&  $this->nmgp_cmp_readonly["patio"] == "on") { 

 ?>
<input type="hidden" name="patio" value="<?php echo $this->form_encode_input($patio) . "\">" . $patio . ""; ?>
<?php } else { ?>
<span id="id_read_on_patio" class="sc-ui-readonly-patio css_patio_line" style="<?php echo $sStyleReadLab_patio; ?>"><?php echo $this->form_encode_input($this->patio); ?></span><span id="id_read_off_patio" style="white-space: nowrap;<?php echo $sStyleReadInp_patio; ?>">
 <input class="sc-js-input scFormObjectOdd css_patio_obj" style="" id="id_sc_field_patio" type=text name="patio" value="<?php echo $this->form_encode_input($patio) ?>"
 size=10 alt="{datatype: 'integer', maxLength: 10, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['patio']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['patio']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_patio_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_patio_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ascensor']))
    {
        $this->nm_new_label['ascensor'] = "Ascensor";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ascensor = $this->ascensor;
   $sStyleHidden_ascensor = '';
   if (isset($this->nmgp_cmp_hidden['ascensor']) && $this->nmgp_cmp_hidden['ascensor'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ascensor']);
       $sStyleHidden_ascensor = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ascensor = 'display: none;';
   $sStyleReadInp_ascensor = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ascensor']) && $this->nmgp_cmp_readonly['ascensor'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ascensor']);
       $sStyleReadLab_ascensor = '';
       $sStyleReadInp_ascensor = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ascensor']) && $this->nmgp_cmp_hidden['ascensor'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ascensor" value="<?php echo $this->form_encode_input($ascensor) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ascensor_line" id="hidden_field_data_ascensor" style="<?php echo $sStyleHidden_ascensor; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ascensor_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ascensor_label"><span id="id_label_ascensor"><?php echo $this->nm_new_label['ascensor']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ascensor"]) &&  $this->nmgp_cmp_readonly["ascensor"] == "on") { 

 ?>
<input type="hidden" name="ascensor" value="<?php echo $this->form_encode_input($ascensor) . "\">" . $ascensor . ""; ?>
<?php } else { ?>
<span id="id_read_on_ascensor" class="sc-ui-readonly-ascensor css_ascensor_line" style="<?php echo $sStyleReadLab_ascensor; ?>"><?php echo $this->form_encode_input($this->ascensor); ?></span><span id="id_read_off_ascensor" style="white-space: nowrap;<?php echo $sStyleReadInp_ascensor; ?>">
 <input class="sc-js-input scFormObjectOdd css_ascensor_obj" style="" id="id_sc_field_ascensor" type=text name="ascensor" value="<?php echo $this->form_encode_input($ascensor) ?>"
 size=10 alt="{datatype: 'integer', maxLength: 10, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['ascensor']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['ascensor']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ascensor_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ascensor_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['closet']))
    {
        $this->nm_new_label['closet'] = "Closet";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $closet = $this->closet;
   $sStyleHidden_closet = '';
   if (isset($this->nmgp_cmp_hidden['closet']) && $this->nmgp_cmp_hidden['closet'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['closet']);
       $sStyleHidden_closet = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_closet = 'display: none;';
   $sStyleReadInp_closet = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['closet']) && $this->nmgp_cmp_readonly['closet'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['closet']);
       $sStyleReadLab_closet = '';
       $sStyleReadInp_closet = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['closet']) && $this->nmgp_cmp_hidden['closet'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="closet" value="<?php echo $this->form_encode_input($closet) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_closet_line" id="hidden_field_data_closet" style="<?php echo $sStyleHidden_closet; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_closet_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_closet_label"><span id="id_label_closet"><?php echo $this->nm_new_label['closet']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["closet"]) &&  $this->nmgp_cmp_readonly["closet"] == "on") { 

 ?>
<input type="hidden" name="closet" value="<?php echo $this->form_encode_input($closet) . "\">" . $closet . ""; ?>
<?php } else { ?>
<span id="id_read_on_closet" class="sc-ui-readonly-closet css_closet_line" style="<?php echo $sStyleReadLab_closet; ?>"><?php echo $this->form_encode_input($this->closet); ?></span><span id="id_read_off_closet" style="white-space: nowrap;<?php echo $sStyleReadInp_closet; ?>">
 <input class="sc-js-input scFormObjectOdd css_closet_obj" style="" id="id_sc_field_closet" type=text name="closet" value="<?php echo $this->form_encode_input($closet) ?>"
 size=10 alt="{datatype: 'integer', maxLength: 10, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['closet']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['closet']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_closet_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_closet_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['sala']))
    {
        $this->nm_new_label['sala'] = "Sala";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $sala = $this->sala;
   $sStyleHidden_sala = '';
   if (isset($this->nmgp_cmp_hidden['sala']) && $this->nmgp_cmp_hidden['sala'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['sala']);
       $sStyleHidden_sala = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_sala = 'display: none;';
   $sStyleReadInp_sala = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['sala']) && $this->nmgp_cmp_readonly['sala'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['sala']);
       $sStyleReadLab_sala = '';
       $sStyleReadInp_sala = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['sala']) && $this->nmgp_cmp_hidden['sala'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="sala" value="<?php echo $this->form_encode_input($sala) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_sala_line" id="hidden_field_data_sala" style="<?php echo $sStyleHidden_sala; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_sala_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_sala_label"><span id="id_label_sala"><?php echo $this->nm_new_label['sala']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["sala"]) &&  $this->nmgp_cmp_readonly["sala"] == "on") { 

 ?>
<input type="hidden" name="sala" value="<?php echo $this->form_encode_input($sala) . "\">" . $sala . ""; ?>
<?php } else { ?>
<span id="id_read_on_sala" class="sc-ui-readonly-sala css_sala_line" style="<?php echo $sStyleReadLab_sala; ?>"><?php echo $this->form_encode_input($this->sala); ?></span><span id="id_read_off_sala" style="white-space: nowrap;<?php echo $sStyleReadInp_sala; ?>">
 <input class="sc-js-input scFormObjectOdd css_sala_obj" style="" id="id_sc_field_sala" type=text name="sala" value="<?php echo $this->form_encode_input($sala) ?>"
 size=10 alt="{datatype: 'integer', maxLength: 10, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['sala']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['sala']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_sala_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_sala_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['zlabores']))
    {
        $this->nm_new_label['zlabores'] = "Zona de Labores";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $zlabores = $this->zlabores;
   $sStyleHidden_zlabores = '';
   if (isset($this->nmgp_cmp_hidden['zlabores']) && $this->nmgp_cmp_hidden['zlabores'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['zlabores']);
       $sStyleHidden_zlabores = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_zlabores = 'display: none;';
   $sStyleReadInp_zlabores = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['zlabores']) && $this->nmgp_cmp_readonly['zlabores'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['zlabores']);
       $sStyleReadLab_zlabores = '';
       $sStyleReadInp_zlabores = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['zlabores']) && $this->nmgp_cmp_hidden['zlabores'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="zlabores" value="<?php echo $this->form_encode_input($zlabores) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_zlabores_line" id="hidden_field_data_zlabores" style="<?php echo $sStyleHidden_zlabores; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_zlabores_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_zlabores_label"><span id="id_label_zlabores"><?php echo $this->nm_new_label['zlabores']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["zlabores"]) &&  $this->nmgp_cmp_readonly["zlabores"] == "on") { 

 ?>
<input type="hidden" name="zlabores" value="<?php echo $this->form_encode_input($zlabores) . "\">" . $zlabores . ""; ?>
<?php } else { ?>
<span id="id_read_on_zlabores" class="sc-ui-readonly-zlabores css_zlabores_line" style="<?php echo $sStyleReadLab_zlabores; ?>"><?php echo $this->form_encode_input($this->zlabores); ?></span><span id="id_read_off_zlabores" style="white-space: nowrap;<?php echo $sStyleReadInp_zlabores; ?>">
 <input class="sc-js-input scFormObjectOdd css_zlabores_obj" style="" id="id_sc_field_zlabores" type=text name="zlabores" value="<?php echo $this->form_encode_input($zlabores) ?>"
 size=10 alt="{datatype: 'integer', maxLength: 10, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['zlabores']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['zlabores']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_zlabores_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_zlabores_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_zlabores_dumb = ('' == $sStyleHidden_zlabores) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_zlabores_dumb" style="<?php echo $sStyleHidden_zlabores_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf4\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>OTRAS OBSERVACIONES<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['observaciones']))
    {
        $this->nm_new_label['observaciones'] = "Observaciones";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $observaciones = $this->observaciones;
   $sStyleHidden_observaciones = '';
   if (isset($this->nmgp_cmp_hidden['observaciones']) && $this->nmgp_cmp_hidden['observaciones'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['observaciones']);
       $sStyleHidden_observaciones = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_observaciones = 'display: none;';
   $sStyleReadInp_observaciones = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['observaciones']) && $this->nmgp_cmp_readonly['observaciones'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['observaciones']);
       $sStyleReadLab_observaciones = '';
       $sStyleReadInp_observaciones = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['observaciones']) && $this->nmgp_cmp_hidden['observaciones'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="observaciones" value="<?php echo $this->form_encode_input($observaciones) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_observaciones_line" id="hidden_field_data_observaciones" style="<?php echo $sStyleHidden_observaciones; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_observaciones_line" style="vertical-align: top;padding: 0px">
<?php
$observaciones_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($observaciones));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["observaciones"]) &&  $this->nmgp_cmp_readonly["observaciones"] == "on") { 

 ?>
<input type="hidden" name="observaciones" value="<?php echo $this->form_encode_input($observaciones) . "\">" . $observaciones_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_observaciones" class="sc-ui-readonly-observaciones css_observaciones_line" style="<?php echo $sStyleReadLab_observaciones; ?>"><?php echo $this->form_encode_input($observaciones_val); ?></span><span id="id_read_off_observaciones" style="white-space: nowrap;<?php echo $sStyleReadInp_observaciones; ?>">
 <textarea  class="sc-js-input scFormObjectOdd css_observaciones_obj" style="white-space: pre-wrap;" name="observaciones" id="id_sc_field_observaciones" rows="7" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $observaciones; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_observaciones_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_observaciones_text"></span></td></tr></table></td></tr></table> </TD>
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
