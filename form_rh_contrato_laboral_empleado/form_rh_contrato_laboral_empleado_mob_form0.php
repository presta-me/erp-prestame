<?php

if (!isset($this->NM_ajax_info['param']['buffer_output']) || !$this->NM_ajax_info['param']['buffer_output'])
{
    $sOBContents = ob_get_contents();
    ob_end_clean();
}

header("X-XSS-Protection: 1; mode=block");
header("X-Frame-Options: SAMEORIGIN");

?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

<html<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmi_title'] . " Contrato laboral"); } else { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmu_title'] . " Contrato laboral"); } ?></TITLE>
 <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
 <META http-equiv="Expires" content="Fri, Jan 01 1900 00:00:00 GMT" />
 <META http-equiv="Last-Modified" content="<?php echo gmdate('D, d M Y H:i:s') ?> GMT" />
 <META http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate" />
 <META http-equiv="Cache-Control" content="post-check=0, pre-check=0" />
 <META http-equiv="Pragma" content="no-cache" />
 <link rel="shortcut icon" href="../_lib/img/scriptcase__NM__ico__NM__favicon.ico">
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
  var sc_userSweetAlertDisplayed = false;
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
  var sc_css_status_pwd_box = '<?php echo $this->Ini->Css_status_pwd_box; ?>';
  var sc_css_status_pwd_text = '<?php echo $this->Ini->Css_status_pwd_text; ?>';
 </SCRIPT>
        <SCRIPT type="text/javascript" src="../_lib/lib/js/jquery-3.6.0.min.js"></SCRIPT>
<input type="hidden" id="sc-mobile-lock" value='true' />
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/jquery/js/jquery-ui.js"></SCRIPT>
 <link rel="stylesheet" href="<?php echo $this->Ini->path_prod ?>/third/jquery/css/smoothness/jquery-ui.css" type="text/css" media="screen" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_sweetalert.css" />
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/sweetalert/sweetalert2.all.min.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/sweetalert/polyfill.min.js"></SCRIPT>
 <script type="text/javascript" src="<?php echo $this->Ini->url_lib_js ?>frameControl.js"></script>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.iframe-transport.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.fileupload.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/jquery_plugin/malsup-blockui/jquery.blockUI.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/jquery_plugin/thickbox/thickbox-compressed.js"></SCRIPT>
<style type="text/css">
.sc-button-image.disabled {
	opacity: 0.25
}
.sc-button-image.disabled img {
	cursor: default !important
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
<?php
$miniCalendarFA = $this->jqueryFAFile('calendar');
if ('' != $miniCalendarFA) {
?>
<style type="text/css">
.css_read_off_fecha_inicio button {
	background-color: transparent;
	border: 0;
	padding: 0
}
.css_read_off_fecha_fin button {
	background-color: transparent;
	border: 0;
	padding: 0
}
.css_read_off_created_at button {
	background-color: transparent;
	border: 0;
	padding: 0
}
</style>
<?php
}
?>
<link rel="stylesheet" href="<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/select2/css/select2.min.css" type="text/css" />
<script type="text/javascript" src="<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/select2/js/select2.full.min.js"></script>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>scInput.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.scInput.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.scInput2.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.fieldSelection.js"></SCRIPT>
 <?php
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['embutida_pdf']))
 {
 ?>
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_form.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_form<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" />
  <?php 
  if(isset($this->Ini->str_google_fonts) && !empty($this->Ini->str_google_fonts)) 
  { 
  ?> 
  <link href="<?php echo $this->Ini->str_google_fonts ?>" rel="stylesheet" /> 
  <?php 
  } 
  ?> 
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_appdiv.css" /> 
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_appdiv<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" /> 
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_tab.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_tab<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/buttons/<?php echo $this->Ini->Str_btn_form . '/' . $this->Ini->Str_btn_form ?>.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_prod; ?>/third/font-awesome/css/all.min.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_calendar.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_calendar<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" />
<?php
   include_once("../_lib/css/" . $this->Ini->str_schema_all . "_tab.php");
 }
?>
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>form_rh_contrato_laboral_empleado/form_rh_contrato_laboral_empleado_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_tiny_mce; ?>"></SCRIPT>
 <STYLE>
  .mce-toolbar-grp .mce-container-body {text-align: left !important}
 </STYLE>

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("form_rh_contrato_laboral_empleado_mob_sajax_js.php");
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
var Nav_bavanca     = "<?php echo $this->arr_buttons['bavanca']['type']; ?>";
var Nav_bretorna    = "<?php echo $this->arr_buttons['bretorna']['type']; ?>";
var Nav_bfinal      = "<?php echo $this->arr_buttons['bfinal']['type']; ?>";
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
       $("#sc_b_ini_" + str_pos).prop("disabled", false).removeClass("disabled");
<?php
    }
    if ($this->nmgp_botoes['back'] == "on")
    {
?>
       $("#sc_b_ret_" + str_pos).prop("disabled", false).removeClass("disabled");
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
       $("#sc_b_ini_" + str_pos).prop("disabled", true).addClass("disabled");
<?php
    }
    if ($this->nmgp_botoes['back'] == "on")
    {
?>
       $("#sc_b_ret_" + str_pos).prop("disabled", true).addClass("disabled");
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
       $("#sc_b_fim_" + str_pos).prop("disabled", false).removeClass("disabled");
<?php
    }
    if ($this->nmgp_botoes['forward'] == "on")
    {
?>
       $("#sc_b_avc_" + str_pos).prop("disabled", false).removeClass("disabled");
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
       $("#sc_b_fim_" + str_pos).prop("disabled", true).addClass("disabled");
<?php
    }
    if ($this->nmgp_botoes['forward'] == "on")
    {
?>
       $("#sc_b_avc_" + str_pos).prop("disabled", true).addClass("disabled");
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
function navpage_atualiza(str_navpage)
{
    if (document.getElementById("sc_b_navpage_b")) document.getElementById("sc_b_navpage_b").innerHTML = str_navpage;
}
<?php

include_once('form_rh_contrato_laboral_empleado_mob_jquery.php');

?>
var applicationKeys = "";

var hotkeyList = "";

function execHotKey(e, h) {
    var hotkey_fired = false;
  switch (true) {
    default:
      return true;
  }
  if (hotkey_fired) {
        e.preventDefault();
        return false;
    } else {
        return true;
    }
}
</script>

<script type="text/javascript" src="<?php echo $this->Ini->url_lib_js ?>hotkeys.inc.js"></script>
<script type="text/javascript" src="<?php echo $this->Ini->url_lib_js ?>hotkeys_setup.js"></script>
<script type="text/javascript" src="<?php echo $this->Ini->url_lib_js ?>frameControl.js"></script>
<script type="text/javascript">

function process_hotkeys(hotkey)
{
    return false;
}

 var Dyn_Ini  = true;
 $(function() {

  scJQElementsAdd('');

  scJQGeneralAdd();

  $('#SC_fast_search_t').keyup(function(e) {
   scQuickSearchKeyUp('t', e);
  });

  addAutocomplete(this);

  $("#hidden_bloco_0,#hidden_bloco_1").each(function() {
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
     if ($('#t').length>0) {
         scQuickSearchKeyUp('t', null);
     }
   });
   function scQuickSearchSubmit_t() {
     nm_move('fast_search', 't');
   }

   function scQuickSearchKeyUp(sPos, e) {
     if (null != e) {
       var keyPressed = e.charCode || e.keyCode || e.which;
       if (13 == keyPressed) {
         if ('t' == sPos) scQuickSearchSubmit_t();
       }
       else
       {
           $('#SC_fast_search_submit_'+sPos).show();
       }
     }
   }
   function nm_gp_submit_qsearch(pos)
   {
        nm_move('fast_search', pos);
   }
   function nm_gp_open_qsearch_div(pos)
   {
        if($('#SC_fast_search_dropdown_' + pos).hasClass('fa-caret-down'))
        {
            if(($('#quicksearchph_' + pos).offset().top+$('#id_qs_div_' + pos).height()+10) >= $(document).height())
            {
                $('#id_qs_div_' + pos).offset({top:($('#quicksearchph_' + pos).offset().top-($('#quicksearchph_' + pos).height()/2)-$('#id_qs_div_' + pos).height()-4)});
            }

            nm_gp_open_qsearch_div_store_temp(pos);
            $('#SC_fast_search_dropdown_' + pos).removeClass('fa-caret-down').addClass('fa-caret-up');
        }
        else
        {
            $('#SC_fast_search_dropdown_' + pos).removeClass('fa-caret-up').addClass('fa-caret-down');
        }
        $('#id_qs_div_' + pos).toggle();
   }

   var tmp_qs_arr_fields = [], tmp_qs_arr_cond = "";
   function nm_gp_open_qsearch_div_store_temp(pos)
   {
        tmp_qs_arr_fields = [], tmp_qs_str_cond = "";

        if($('#fast_search_f0_' + pos).prop('type') == 'select-multiple')
        {
            tmp_qs_arr_fields = $('#fast_search_f0_' + pos).val();
        }
        else
        {
            tmp_qs_arr_fields.push($('#fast_search_f0_' + pos).val());
        }

        tmp_qs_str_cond = $('#cond_fast_search_f0_' + pos).val();
   }

   function nm_gp_cancel_qsearch_div_store_temp(pos)
   {
        $('#fast_search_f0_' + pos).val('');
        $("#fast_search_f0_" + pos + " option").prop('selected', false);
        for(it=0; it<tmp_qs_arr_fields.length; it++)
        {
            $("#fast_search_f0_" + pos + " option[value='"+ tmp_qs_arr_fields[it] +"']").prop('selected', true);
        }
        $("#fast_search_f0_" + pos).change();
        tmp_qs_arr_fields = [];

        $('#cond_fast_search_f0_' + pos).val(tmp_qs_str_cond);
        $('#cond_fast_search_f0_' + pos).change();
        tmp_qs_str_cond = "";

        nm_gp_open_qsearch_div(pos);
   } if($(".sc-ui-block-control").length) {
  preloadBlock = new Image();
  preloadBlock.src = "<?php echo $this->Ini->path_icones; ?>/" + sc_blockExp;
 }

 var show_block = {
    "hidden_bloco_0": true,
    "hidden_bloco_1": true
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
    if ("hidden_bloco_2" == block_id) {
      scAjaxDetailHeight("grid_rh_contrato_laboral_terminacion", "750");
    }
    if ("hidden_bloco_3" == block_id) {
      scAjaxDetailHeight("grid_rh_contrato_laboral_prorrogas", "750");
    }
    if ("hidden_bloco_4" == block_id) {
      scAjaxDetailHeight("grid_rh_contrato_laboral_empleado_otro_si", "750");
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


  $(".sc-ui-autocomp-empleado_id", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "empleado_id" != sId ? sId.substr(11) : "";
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
  }).select2({
   minimumInputLength: 1,
   language: {
    inputTooShort: function() {
     return "<?php echo sprintf($this->Ini->Nm_lang['lang_autocomp_tooshort'], 1) ?>";
    },
    noResults: function() {
     return "<?php echo $this->Ini->Nm_lang['lang_autocomp_notfound'] ?>";
    },
    searching: function() {
     return "<?php echo $this->Ini->Nm_lang['lang_autocomp_searching'] ?>";
    }
   },
   width: "300px",
   ajax: {
    url: "form_rh_contrato_laboral_empleado_mob.php",
    dataType: "json",
    processResults: function (data) {
      if (data == "ss_time_out") {
          nm_move('novo');
      }
      return data;
    },
    data: function (params) {
     var query = {
      term: params.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_empleado_id",
      script_case_init: document.F2.script_case_init.value
     }
     return query;
    }
   }
  }).on("change", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("change");
  }).on("select2:open", function(e) {
   var sId = $(this).attr("id").substr(6), sRow = "empleado_id" != sId ? sId.substr(11) : "";
   sc_form_rh_contrato_laboral_empleado_mob_empleado_id_onfocus("id_sc_field_" + sId, sRow);
  }).on("select2:close", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("blur");
  }).on("select2:select", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).val(e.params.data.id);
  });

  $(".sc-ui-autocomp-empleador_id", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "empleador_id" != sId ? sId.substr(12) : "";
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
  }).select2({
   minimumInputLength: 1,
   language: {
    inputTooShort: function() {
     return "<?php echo sprintf($this->Ini->Nm_lang['lang_autocomp_tooshort'], 1) ?>";
    },
    noResults: function() {
     return "<?php echo $this->Ini->Nm_lang['lang_autocomp_notfound'] ?>";
    },
    searching: function() {
     return "<?php echo $this->Ini->Nm_lang['lang_autocomp_searching'] ?>";
    }
   },
   width: "300px",
   ajax: {
    url: "form_rh_contrato_laboral_empleado_mob.php",
    dataType: "json",
    processResults: function (data) {
      if (data == "ss_time_out") {
          nm_move('novo');
      }
      return data;
    },
    data: function (params) {
     var query = {
      term: params.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_empleador_id",
      script_case_init: document.F2.script_case_init.value
     }
     return query;
    }
   }
  }).on("change", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("change");
  }).on("select2:open", function(e) {
   var sId = $(this).attr("id").substr(6), sRow = "empleador_id" != sId ? sId.substr(12) : "";
   sc_form_rh_contrato_laboral_empleado_mob_empleador_id_onfocus("id_sc_field_" + sId, sRow);
  }).on("select2:close", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("blur");
  }).on("select2:select", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).val(e.params.data.id);
  });

  $(".sc-ui-autocomp-cliente_id", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "cliente_id" != sId ? sId.substr(10) : "";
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
  }).select2({
   minimumInputLength: 1,
   language: {
    inputTooShort: function() {
     return "<?php echo sprintf($this->Ini->Nm_lang['lang_autocomp_tooshort'], 1) ?>";
    },
    noResults: function() {
     return "<?php echo $this->Ini->Nm_lang['lang_autocomp_notfound'] ?>";
    },
    searching: function() {
     return "<?php echo $this->Ini->Nm_lang['lang_autocomp_searching'] ?>";
    }
   },
   width: "300px",
   ajax: {
    url: "form_rh_contrato_laboral_empleado_mob.php",
    dataType: "json",
    processResults: function (data) {
      if (data == "ss_time_out") {
          nm_move('novo');
      }
      return data;
    },
    data: function (params) {
     var query = {
      term: params.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_cliente_id",
      script_case_init: document.F2.script_case_init.value
     }
     return query;
    }
   }
  }).on("change", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("change");
  }).on("select2:open", function(e) {
   var sId = $(this).attr("id").substr(6), sRow = "cliente_id" != sId ? sId.substr(10) : "";
   sc_form_rh_contrato_laboral_empleado_mob_cliente_id_onfocus("id_sc_field_" + sId, sRow);
  }).on("select2:close", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("blur");
  }).on("select2:select", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).val(e.params.data.id);
  });
}
</script>
</HEAD>
<?php
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['recarga'];
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
    $remove_border = '';
    $vertical_center = '';
?>
<body class="scFormPage" style="<?php echo $remove_margin . $str_iframe_body . $vertical_center; ?>">
<?php

if (isset($_SESSION['scriptcase']['form_rh_contrato_laboral_empleado']['error_buffer']) && '' != $_SESSION['scriptcase']['form_rh_contrato_laboral_empleado']['error_buffer'])
{
    echo $_SESSION['scriptcase']['form_rh_contrato_laboral_empleado']['error_buffer'];
}
elseif (!isset($this->NM_ajax_info['param']['buffer_output']) || !$this->NM_ajax_info['param']['buffer_output'])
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
 include_once("form_rh_contrato_laboral_empleado_mob_js0.php");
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
var scInsertFieldWithErrors = new Array();
<?php
foreach ($this->NM_ajax_info['fieldsWithErrors'] as $insertFieldName) {
?>
scInsertFieldWithErrors.push("<?php echo $insertFieldName; ?>");
<?php
}
?>
$(function() {
	scAjaxError_markFieldList(scInsertFieldWithErrors);
});
 </script>
<form  name="F1" method="post" 
               action="form_rh_contrato_laboral_empleado_mob.php" 
               target="_self">
<input type="hidden" name="nmgp_url_saida" value="">
<?php
if ('novo' == $this->nmgp_opcao || 'incluir' == $this->nmgp_opcao)
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['insert_validation'] = md5(time() . rand(1, 99999));
?>
<input type="hidden" name="nmgp_ins_valid" value="<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['insert_validation']; ?>">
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
<input type="hidden" name="NM_cancel_return_new" value="<?php echo $this->NM_cancel_return_new ?>">
<input type="hidden" name="csrf_token" value="<?php echo $this->scCsrfGetToken() ?>" />
<input type="hidden" name="id" value="<?php  echo $this->form_encode_input($this->id) ?>">
<input type="hidden" name="_sc_force_mobile" id="sc-id-mobile-control" value="" />
<?php
$_SESSION['scriptcase']['error_span_title']['form_rh_contrato_laboral_empleado_mob'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['form_rh_contrato_laboral_empleado_mob'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
?>
<div style="display: none; position: absolute; z-index: 1000" id="id_error_display_table_frame">
<table class="scFormErrorTable scFormToastTable">
<tr><?php if ($this->Ini->Error_icon_span && '' != $this->Ini->Err_ico_title) { ?><td style="padding: 0px" rowspan="2"><img src="<?php echo $this->Ini->path_icones; ?>/<?php echo $this->Ini->Err_ico_title; ?>" style="border-width: 0px" align="top"></td><?php } ?><td class="scFormErrorTitle scFormToastTitle"><table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormErrorTitleFont" style="padding: 0px; vertical-align: top; width: 100%"><?php if (!$this->Ini->Error_icon_span && '' != $this->Ini->Err_ico_title) { ?><img src="<?php echo $this->Ini->path_icones; ?>/<?php echo $this->Ini->Err_ico_title; ?>" style="border-width: 0px" align="top">&nbsp;<?php } ?><?php echo $this->Ini->Nm_lang['lang_errm_errt'] ?></td><td style="padding: 0px; vertical-align: top"><?php echo nmButtonOutput($this->arr_buttons, "berrm_clse", "scAjaxHideErrorDisplay('table')", "scAjaxHideErrorDisplay('table')", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</td></tr></table></td></tr>
<tr><td class="scFormErrorMessage scFormToastMessage"><span id="id_error_display_table_text"></span></td></tr>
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
<?php
$msgDefClose = isset($this->arr_buttons['bmessageclose']) ? $this->arr_buttons['bmessageclose']['value'] : 'Ok';
?>
<script type="text/javascript">
var scMsgDefTitle = "<?php if (isset($this->Ini->Nm_lang['lang_usr_lang_othr_msgs_titl'])) {echo $this->Ini->Nm_lang['lang_usr_lang_othr_msgs_titl'];} ?>";
var scMsgDefButton = "Ok";
var scMsgDefClose = "<?php echo $msgDefClose; ?>";
var scMsgDefClick = "close";
var scMsgDefScInit = "<?php echo $this->Ini->page; ?>";
</script>
<?php
if ($this->record_insert_ok)
{
?>
<script type="text/javascript">
if (typeof sc_userSweetAlertDisplayed === "undefined" || !sc_userSweetAlertDisplayed) {
    _scAjaxShowMessage({message: "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_othr_ajax_frmi']) ?>", title: "", isModal: false, timeout: sc_ajaxMsgTime, showButton: false, buttonLabel: "Ok", topPos: 0, leftPos: 0, width: 0, height: 0, redirUrl: "", redirTarget: "", redirParam: "", showClose: false, showBodyIcon: true, isToast: true, type: "success"});
}
sc_userSweetAlertDisplayed = false;
</script>
<?php
}
if ($this->record_delete_ok)
{
?>
<script type="text/javascript">
if (typeof sc_userSweetAlertDisplayed === "undefined" || !sc_userSweetAlertDisplayed) {
    _scAjaxShowMessage({message: "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_othr_ajax_frmd']) ?>", title: "", isModal: false, timeout: sc_ajaxMsgTime, showButton: false, buttonLabel: "Ok", topPos: 0, leftPos: 0, width: 0, height: 0, redirUrl: "", redirTarget: "", redirParam: "", showClose: false, showBodyIcon: true, isToast: true, type: "success"});
}
sc_userSweetAlertDisplayed = false;
</script>
<?php
}
?>
<table id="main_table_form"  align="center" cellpadding=0 cellspacing=0  width="100%">
 <tr>
  <td>
  <div class="scFormBorder" style="<?php echo (isset($remove_border) ? $remove_border : ''); ?>">
   <table width='100%' cellspacing=0 cellpadding=0>
<tr><td>
<?php
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['run_iframe'] != "R")
{
    $NM_btn = false;
      if ($this->nmgp_botoes['qsearch'] == "on" && $opcao_botoes != "novo")
      {
          $OPC_cmp = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['fast_search'][0] : "";
          $OPC_arg = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['fast_search'][1] : "";
          $OPC_dat = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['fast_search'][2] : "";
          $stateSearchIconClose  = 'none';
          $stateSearchIconSearch = '';
          if(!empty($OPC_dat))
          {
              $stateSearchIconClose  = '';
              $stateSearchIconSearch = 'none';
          }
?> 
           <script type="text/javascript">var change_fast_t = "";</script>
          <input id='fast_search_f0_t' type="hidden" name="nmgp_fast_search_t" value="SC_all_Cmp">
          <select id='cond_fast_search_f0_t' class="scFormToolbarInput" style="vertical-align: middle;display:none;" name="nmgp_cond_fast_search_t" onChange="change_fast_t = 'CH';">
<?php 
          $OPC_sel = ("qp" == $OPC_arg) ? " selected" : "";
           echo "           <option value='qp'" . $OPC_sel . ">" . $this->Ini->Nm_lang['lang_srch_like'] . "</option>";
?> 
          </select>
          <span id="quicksearchph_t" class="scFormToolbarInput" style='display: inline-block; vertical-align: inherit'>
              <span>
                  <input type="text" id="SC_fast_search_t" class="scFormToolbarInputText" style="border-width: 0px;;" name="nmgp_arg_fast_search_t" value="<?php echo $this->form_encode_input($OPC_dat) ?>" size="10" onChange="change_fast_t = 'CH';" alt="{maxLength: 255}" placeholder="<?php echo $this->Ini->Nm_lang['lang_othr_qk_watermark'] ?>">&nbsp;
                  <img style="display: <?php echo $stateSearchIconSearch ?>; "  id="SC_fast_search_submit_t" class='css_toolbar_obj_qs_search_img' src="<?php echo $this->Ini->path_botoes ?>/<?php echo $this->Ini->Img_qs_search; ?>" onclick="scQuickSearchSubmit_t();">
                  <img style="display: <?php echo $stateSearchIconClose ?>; " id="SC_fast_search_close_t" class='css_toolbar_obj_qs_search_img' src="<?php echo $this->Ini->path_botoes ?>/<?php echo $this->Ini->Img_qs_clean; ?>" onclick="document.getElementById('SC_fast_search_t').value = '__Clear_Fast__'; nm_move('fast_search', 't');">
              </span>
          </span>  </div>
  <?php
      }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['delete'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bexcluir", "scBtnFn_sys_format_exc()", "scBtnFn_sys_format_exc()", "sc_b_del_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-15", "", "");?>
 
<?php
        $NM_btn = true;
    }
?> 
     </td> 
     <td nowrap align="center" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
    if (($opcao_botoes != "novo") && ($opcao_botoes != "novo")) {
        $sCondStyle = ($this->nmgp_botoes['activar_contrato'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "activar_contrato", "scBtnFn_activar_contrato()", "scBtnFn_activar_contrato()", "sc_activar_contrato_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && ($opcao_botoes != "novo")) {
        $sCondStyle = ($this->nmgp_botoes['activar_contrato'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "activar_contrato", "scBtnFn_activar_contrato()", "scBtnFn_activar_contrato()", "sc_activar_contrato_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['new'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bnovo", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_new_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-16", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!$this->Embutida_call || $this->sc_evento == "novo" || $this->sc_evento == "insert" || $this->sc_evento == "incluir")) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bincluir", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_ins_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-17", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['update'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "balterar", "scBtnFn_sys_format_alt()", "scBtnFn_sys_format_alt()", "sc_b_upd_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-18", "", "");?>
 
<?php
        $NM_btn = true;
    }
?> 
     </td> 
     <td nowrap align="right" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
    if (($opcao_botoes == "novo") && (!$this->Embutida_call || $this->sc_evento == "novo" || $this->sc_evento == "insert" || $this->sc_evento == "incluir")) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on" && $this->nmgp_botoes['cancel'] == "on") && ($this->nm_flag_saida_novo != "S" || $this->nmgp_botoes['exit'] != "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bcancelar", "scBtnFn_sys_format_cnl()", "scBtnFn_sys_format_cnl()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-19", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ('' != $this->url_webhelp) {
        $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bhelp", "scBtnFn_sys_format_hlp()", "scBtnFn_sys_format_hlp()", "sc_b_hlp_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && ($nm_apl_dependente != 1 || $this->nm_Start_new) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['run_iframe'] != "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = (($this->nm_flag_saida_novo == "S" || ($this->nm_Start_new && !$this->aba_iframe)) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-20", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['run_iframe'] == "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = ($this->nm_flag_saida_novo == "S" && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-21", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-22", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-23", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-24", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['empty_filter'] = true;
       }
  }
?>
<script type="text/javascript">
var pag_ativa = "form_rh_contrato_laboral_empleado_mob_form0";
</script>
<ul class="scTabLine sc-ui-page-tab-line">
<?php
    $this->tabCssClass = array(
        'form_rh_contrato_laboral_empleado_mob_form0' => array(
            'title' => "CONTRATO",
            'class' => $nmgp_num_form == "form_rh_contrato_laboral_empleado_mob_form0" ? "scTabActive" : "scTabInactive",
        ),
        'form_rh_contrato_laboral_empleado_mob_form1' => array(
            'title' => "TERMINACIÓN",
            'class' => $nmgp_num_form == "form_rh_contrato_laboral_empleado_mob_form1" ? "scTabActive" : "scTabInactive",
        ),
        'form_rh_contrato_laboral_empleado_mob_form2' => array(
            'title' => "PRORROGAS",
            'class' => $nmgp_num_form == "form_rh_contrato_laboral_empleado_mob_form2" ? "scTabActive" : "scTabInactive",
        ),
        'form_rh_contrato_laboral_empleado_mob_form3' => array(
            'title' => "OTRO SI",
            'class' => $nmgp_num_form == "form_rh_contrato_laboral_empleado_mob_form3" ? "scTabActive" : "scTabInactive",
        ),
    );
        if (!empty($this->Ini->nm_hidden_pages)) {
                foreach ($this->Ini->nm_hidden_pages as $pageName => $pageStatus) {
                        if ('CONTRATO' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_rh_contrato_laboral_empleado_mob_form0']['class'] = 'scTabInactive';
                        }
                        if ('TERMINACIÓN' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_rh_contrato_laboral_empleado_mob_form1']['class'] = 'scTabInactive';
                        }
                        if ('PRORROGAS' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_rh_contrato_laboral_empleado_mob_form2']['class'] = 'scTabInactive';
                        }
                        if ('OTRO SI' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_rh_contrato_laboral_empleado_mob_form3']['class'] = 'scTabInactive';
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
    $css_celula = $this->tabCssClass["form_rh_contrato_laboral_empleado_mob_form0"]['class'];
?>
   <li id="id_form_rh_contrato_laboral_empleado_mob_form0" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_rh_contrato_laboral_empleado_mob_form0')">
     CONTRATO
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_rh_contrato_laboral_empleado_mob_form1"]['class'];
?>
   <li id="id_form_rh_contrato_laboral_empleado_mob_form1" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_rh_contrato_laboral_empleado_mob_form1')">
     TERMINACIÓN
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_rh_contrato_laboral_empleado_mob_form2"]['class'];
?>
   <li id="id_form_rh_contrato_laboral_empleado_mob_form2" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_rh_contrato_laboral_empleado_mob_form2')">
     PRORROGAS
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_rh_contrato_laboral_empleado_mob_form3"]['class'];
?>
   <li id="id_form_rh_contrato_laboral_empleado_mob_form3" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_rh_contrato_laboral_empleado_mob_form3')">
     OTRO SI
    </a>
   </li>
</ul>
<div style='clear:both'></div>
</td></tr> 
<tr><td style="padding: 0px">
<div id="form_rh_contrato_laboral_empleado_mob_form0" style='display: none; width: 1px; height: 0px; overflow: scroll'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_0"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_0" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf0\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>GENERAL<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['empleado_id']))
    {
        $this->nm_new_label['empleado_id'] = "Empleado";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $empleado_id = $this->empleado_id;
   $sStyleHidden_empleado_id = '';
   if (isset($this->nmgp_cmp_hidden['empleado_id']) && $this->nmgp_cmp_hidden['empleado_id'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['empleado_id']);
       $sStyleHidden_empleado_id = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_empleado_id = 'display: none;';
   $sStyleReadInp_empleado_id = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['empleado_id']) && $this->nmgp_cmp_readonly['empleado_id'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['empleado_id']);
       $sStyleReadLab_empleado_id = '';
       $sStyleReadInp_empleado_id = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['empleado_id']) && $this->nmgp_cmp_hidden['empleado_id'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="empleado_id" value="<?php echo $this->form_encode_input($empleado_id) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_empleado_id_line" id="hidden_field_data_empleado_id" style="<?php echo $sStyleHidden_empleado_id; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_empleado_id_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_empleado_id_label" style=""><span id="id_label_empleado_id"><?php echo $this->nm_new_label['empleado_id']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['php_cmp_required']['empleado_id']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['php_cmp_required']['empleado_id'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["empleado_id"]) &&  $this->nmgp_cmp_readonly["empleado_id"] == "on") { 

 ?>
<input type="hidden" name="empleado_id" value="<?php echo $this->form_encode_input($empleado_id) . "\">" . $empleado_id . ""; ?>
<?php } else { ?>

<?php
$aRecData['empleado_id'] = $this->empleado_id;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_empleado_id']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_empleado_id'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_empleado_id']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_empleado_id'] = array(); 
    }

   $old_value_empleado_id = $this->empleado_id;
   $old_value_fecha_inicio = $this->fecha_inicio;
   $old_value_fecha_fin = $this->fecha_fin;
   $old_value_empleador_id = $this->empleador_id;
   $old_value_cliente_id = $this->cliente_id;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("empleado_id");

   $unformatted_value_empleado_id = $this->empleado_id;
   $unformatted_value_fecha_inicio = $this->fecha_inicio;
   $unformatted_value_fecha_fin = $this->fecha_fin;
   $unformatted_value_empleador_id = $this->empleador_id;
   $unformatted_value_cliente_id = $this->cliente_id;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_t, id_empleado + ' - ' + primer_nombre + '  ' + primer_apellido + ' ' + segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->empleado_id), 1, -1) . " ORDER BY id_empleado, ' - ', primer_nombre, ' - ', primer_apellido, ' - ', segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_t, concat(id_empleado, ' - ', primer_nombre, '  ', primer_apellido, ' ', segundo_apellido) FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->empleado_id), 1, -1) . " ORDER BY id_empleado, ' - ', primer_nombre, ' - ', primer_apellido, ' - ', segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_t, id_empleado&' - '&primer_nombre&'  '&primer_apellido&' '&segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->empleado_id), 1, -1) . " ORDER BY id_empleado, ' - ', primer_nombre, ' - ', primer_apellido, ' - ', segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_t, id_empleado||' - '||primer_nombre||'  '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->empleado_id), 1, -1) . " ORDER BY id_empleado, ' - ', primer_nombre, ' - ', primer_apellido, ' - ', segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_t, id_empleado + ' - ' + primer_nombre + '  ' + primer_apellido + ' ' + segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->empleado_id), 1, -1) . " ORDER BY id_empleado, ' - ', primer_nombre, ' - ', primer_apellido, ' - ', segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_t, id_empleado||' - '||primer_nombre||'  '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->empleado_id), 1, -1) . " ORDER BY id_empleado, ' - ', primer_nombre, ' - ', primer_apellido, ' - ', segundo_apellido";
   }
   else
   {
       $nm_comando = "SELECT id_t, id_empleado||' - '||primer_nombre||'  '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->empleado_id), 1, -1) . " ORDER BY id_empleado, ' - ', primer_nombre, ' - ', primer_apellido, ' - ', segundo_apellido";
   }

   $this->empleado_id = $old_value_empleado_id;
   $this->fecha_inicio = $old_value_fecha_inicio;
   $this->fecha_fin = $old_value_fecha_fin;
   $this->empleador_id = $old_value_empleador_id;
   $this->cliente_id = $old_value_cliente_id;

   if ('' != $this->empleado_id && '' != $this->empleado_id && '' != $this->empleado_id && '' != $this->empleado_id && '' != $this->empleado_id && '' != $this->empleado_id && '' != $this->empleado_id)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_empleado_id'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_empleado_id])) ? $aLookup[0][$unformatted_value_empleado_id] : $this->empleado_id;
$empleado_id_look = (isset($aLookup[0][$unformatted_value_empleado_id])) ? $aLookup[0][$unformatted_value_empleado_id] : $this->empleado_id;
?>
<span id="id_read_on_empleado_id" class="sc-ui-readonly-empleado_id css_empleado_id_line" style="<?php echo $sStyleReadLab_empleado_id; ?>"><?php echo $this->form_format_readonly("empleado_id", str_replace("<", "&lt;", $empleado_id_look)); ?></span><span id="id_read_off_empleado_id" class="css_read_off_empleado_id<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_empleado_id; ?>">
 <input class="sc-js-input scFormObjectOdd css_empleado_id_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_empleado_id" type=text name="empleado_id" value="<?php echo $this->form_encode_input($empleado_id) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['empleado_id']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['empleado_id']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['empleado_id']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['empleado_id'] = $this->empleado_id;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_empleado_id']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_empleado_id'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_empleado_id']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_empleado_id'] = array(); 
    }

   $old_value_empleado_id = $this->empleado_id;
   $old_value_fecha_inicio = $this->fecha_inicio;
   $old_value_fecha_fin = $this->fecha_fin;
   $old_value_empleador_id = $this->empleador_id;
   $old_value_cliente_id = $this->cliente_id;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("empleado_id");

   $unformatted_value_empleado_id = $this->empleado_id;
   $unformatted_value_fecha_inicio = $this->fecha_inicio;
   $unformatted_value_fecha_fin = $this->fecha_fin;
   $unformatted_value_empleador_id = $this->empleador_id;
   $unformatted_value_cliente_id = $this->cliente_id;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_t, id_empleado + ' - ' + primer_nombre + '  ' + primer_apellido + ' ' + segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->empleado_id), 1, -1) . " ORDER BY id_empleado, ' - ', primer_nombre, ' - ', primer_apellido, ' - ', segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_t, concat(id_empleado, ' - ', primer_nombre, '  ', primer_apellido, ' ', segundo_apellido) FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->empleado_id), 1, -1) . " ORDER BY id_empleado, ' - ', primer_nombre, ' - ', primer_apellido, ' - ', segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_t, id_empleado&' - '&primer_nombre&'  '&primer_apellido&' '&segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->empleado_id), 1, -1) . " ORDER BY id_empleado, ' - ', primer_nombre, ' - ', primer_apellido, ' - ', segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_t, id_empleado||' - '||primer_nombre||'  '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->empleado_id), 1, -1) . " ORDER BY id_empleado, ' - ', primer_nombre, ' - ', primer_apellido, ' - ', segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_t, id_empleado + ' - ' + primer_nombre + '  ' + primer_apellido + ' ' + segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->empleado_id), 1, -1) . " ORDER BY id_empleado, ' - ', primer_nombre, ' - ', primer_apellido, ' - ', segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_t, id_empleado||' - '||primer_nombre||'  '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->empleado_id), 1, -1) . " ORDER BY id_empleado, ' - ', primer_nombre, ' - ', primer_apellido, ' - ', segundo_apellido";
   }
   else
   {
       $nm_comando = "SELECT id_t, id_empleado||' - '||primer_nombre||'  '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->empleado_id), 1, -1) . " ORDER BY id_empleado, ' - ', primer_nombre, ' - ', primer_apellido, ' - ', segundo_apellido";
   }

   $this->empleado_id = $old_value_empleado_id;
   $this->fecha_inicio = $old_value_fecha_inicio;
   $this->fecha_fin = $old_value_fecha_fin;
   $this->empleador_id = $old_value_empleador_id;
   $this->cliente_id = $old_value_cliente_id;

   if ('' != $this->empleado_id && '' != $this->empleado_id && '' != $this->empleado_id && '' != $this->empleado_id && '' != $this->empleado_id && '' != $this->empleado_id && '' != $this->empleado_id)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_empleado_id'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_empleado_id])) ? $aLookup[0][$unformatted_value_empleado_id] : '';
$empleado_id_look = (isset($aLookup[0][$unformatted_value_empleado_id])) ? $aLookup[0][$unformatted_value_empleado_id] : '';
?>
<select id="id_ac_empleado_id" class="scFormObjectOdd sc-ui-autocomp-empleado_id css_empleado_id_obj"><?php if ('' != $unformatted_value_empleado_id) { ?><option value="<?php echo $unformatted_value_empleado_id ?>" selected><?php echo $sAutocompValue ?></option><?php } ?></select></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_empleado_id_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_empleado_id_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['fecha_inicio']))
    {
        $this->nm_new_label['fecha_inicio'] = "Fecha de inicio";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fecha_inicio = $this->fecha_inicio;
   $sStyleHidden_fecha_inicio = '';
   if (isset($this->nmgp_cmp_hidden['fecha_inicio']) && $this->nmgp_cmp_hidden['fecha_inicio'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fecha_inicio']);
       $sStyleHidden_fecha_inicio = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fecha_inicio = 'display: none;';
   $sStyleReadInp_fecha_inicio = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fecha_inicio']) && $this->nmgp_cmp_readonly['fecha_inicio'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fecha_inicio']);
       $sStyleReadLab_fecha_inicio = '';
       $sStyleReadInp_fecha_inicio = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fecha_inicio']) && $this->nmgp_cmp_hidden['fecha_inicio'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fecha_inicio" value="<?php echo $this->form_encode_input($fecha_inicio) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fecha_inicio_line" id="hidden_field_data_fecha_inicio" style="<?php echo $sStyleHidden_fecha_inicio; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fecha_inicio_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fecha_inicio_label" style=""><span id="id_label_fecha_inicio"><?php echo $this->nm_new_label['fecha_inicio']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['php_cmp_required']['fecha_inicio']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['php_cmp_required']['fecha_inicio'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fecha_inicio"]) &&  $this->nmgp_cmp_readonly["fecha_inicio"] == "on") { 

 ?>
<input type="hidden" name="fecha_inicio" value="<?php echo $this->form_encode_input($fecha_inicio) . "\">" . $fecha_inicio . ""; ?>
<?php } else { ?>
<span id="id_read_on_fecha_inicio" class="sc-ui-readonly-fecha_inicio css_fecha_inicio_line" style="<?php echo $sStyleReadLab_fecha_inicio; ?>"><?php echo $this->form_format_readonly("fecha_inicio", $this->form_encode_input($fecha_inicio)); ?></span><span id="id_read_off_fecha_inicio" class="css_read_off_fecha_inicio<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fecha_inicio; ?>"><?php
$tmp_form_data = $this->field_config['fecha_inicio']['date_format'];
$tmp_form_data = str_replace('aaaa', 'yyyy', $tmp_form_data);
$tmp_form_data = str_replace('dd'  , $this->Ini->Nm_lang['lang_othr_date_days'], $tmp_form_data);
$tmp_form_data = str_replace('mm'  , $this->Ini->Nm_lang['lang_othr_date_mnth'], $tmp_form_data);
$tmp_form_data = str_replace('yyyy', $this->Ini->Nm_lang['lang_othr_date_year'], $tmp_form_data);
$tmp_form_data = str_replace('hh'  , $this->Ini->Nm_lang['lang_othr_date_hour'], $tmp_form_data);
$tmp_form_data = str_replace('ii'  , $this->Ini->Nm_lang['lang_othr_date_mint'], $tmp_form_data);
$tmp_form_data = str_replace('ss'  , $this->Ini->Nm_lang['lang_othr_date_scnd'], $tmp_form_data);
$tmp_form_data = str_replace(';'   , ' '                                       , $tmp_form_data);
?>
<?php
$miniCalendarButton = $this->jqueryButtonText('calendar');
if ('scButton_' == substr($miniCalendarButton[1], 0, 9)) {
    $miniCalendarButton[1] = substr($miniCalendarButton[1], 9);
}
?>
<span class='trigger-picker-<?php echo $miniCalendarButton[1]; ?>' style='display: inherit; width: 100%'>

 <input class="sc-js-input scFormObjectOdd css_fecha_inicio_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_fecha_inicio" type=text name="fecha_inicio" value="<?php echo $this->form_encode_input($fecha_inicio) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fecha_inicio']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fecha_inicio']['date_format']; ?>', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span>
&nbsp;<span class="scFormDataHelpOdd"><?php echo $tmp_form_data; ?></span></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fecha_inicio_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_inicio_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['fecha_fin']))
    {
        $this->nm_new_label['fecha_fin'] = "Fecha de finalización";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fecha_fin = $this->fecha_fin;
   $sStyleHidden_fecha_fin = '';
   if (isset($this->nmgp_cmp_hidden['fecha_fin']) && $this->nmgp_cmp_hidden['fecha_fin'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fecha_fin']);
       $sStyleHidden_fecha_fin = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fecha_fin = 'display: none;';
   $sStyleReadInp_fecha_fin = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fecha_fin']) && $this->nmgp_cmp_readonly['fecha_fin'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fecha_fin']);
       $sStyleReadLab_fecha_fin = '';
       $sStyleReadInp_fecha_fin = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fecha_fin']) && $this->nmgp_cmp_hidden['fecha_fin'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fecha_fin" value="<?php echo $this->form_encode_input($fecha_fin) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fecha_fin_line" id="hidden_field_data_fecha_fin" style="<?php echo $sStyleHidden_fecha_fin; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fecha_fin_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fecha_fin_label" style=""><span id="id_label_fecha_fin"><?php echo $this->nm_new_label['fecha_fin']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fecha_fin"]) &&  $this->nmgp_cmp_readonly["fecha_fin"] == "on") { 

 ?>
<input type="hidden" name="fecha_fin" value="<?php echo $this->form_encode_input($fecha_fin) . "\">" . $fecha_fin . ""; ?>
<?php } else { ?>
<span id="id_read_on_fecha_fin" class="sc-ui-readonly-fecha_fin css_fecha_fin_line" style="<?php echo $sStyleReadLab_fecha_fin; ?>"><?php echo $this->form_format_readonly("fecha_fin", $this->form_encode_input($fecha_fin)); ?></span><span id="id_read_off_fecha_fin" class="css_read_off_fecha_fin<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fecha_fin; ?>"><?php
$tmp_form_data = $this->field_config['fecha_fin']['date_format'];
$tmp_form_data = str_replace('aaaa', 'yyyy', $tmp_form_data);
$tmp_form_data = str_replace('dd'  , $this->Ini->Nm_lang['lang_othr_date_days'], $tmp_form_data);
$tmp_form_data = str_replace('mm'  , $this->Ini->Nm_lang['lang_othr_date_mnth'], $tmp_form_data);
$tmp_form_data = str_replace('yyyy', $this->Ini->Nm_lang['lang_othr_date_year'], $tmp_form_data);
$tmp_form_data = str_replace('hh'  , $this->Ini->Nm_lang['lang_othr_date_hour'], $tmp_form_data);
$tmp_form_data = str_replace('ii'  , $this->Ini->Nm_lang['lang_othr_date_mint'], $tmp_form_data);
$tmp_form_data = str_replace('ss'  , $this->Ini->Nm_lang['lang_othr_date_scnd'], $tmp_form_data);
$tmp_form_data = str_replace(';'   , ' '                                       , $tmp_form_data);
?>
<?php
$miniCalendarButton = $this->jqueryButtonText('calendar');
if ('scButton_' == substr($miniCalendarButton[1], 0, 9)) {
    $miniCalendarButton[1] = substr($miniCalendarButton[1], 9);
}
?>
<span class='trigger-picker-<?php echo $miniCalendarButton[1]; ?>' style='display: inherit; width: 100%'>

 <input class="sc-js-input scFormObjectOdd css_fecha_fin_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_fecha_fin" type=text name="fecha_fin" value="<?php echo $this->form_encode_input($fecha_fin) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fecha_fin']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fecha_fin']['date_format']; ?>', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span>
&nbsp;<span class="scFormDataHelpOdd"><?php echo $tmp_form_data; ?></span></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fecha_fin_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_fin_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['empleador_id']))
    {
        $this->nm_new_label['empleador_id'] = "Empleador";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $empleador_id = $this->empleador_id;
   $sStyleHidden_empleador_id = '';
   if (isset($this->nmgp_cmp_hidden['empleador_id']) && $this->nmgp_cmp_hidden['empleador_id'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['empleador_id']);
       $sStyleHidden_empleador_id = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_empleador_id = 'display: none;';
   $sStyleReadInp_empleador_id = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['empleador_id']) && $this->nmgp_cmp_readonly['empleador_id'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['empleador_id']);
       $sStyleReadLab_empleador_id = '';
       $sStyleReadInp_empleador_id = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['empleador_id']) && $this->nmgp_cmp_hidden['empleador_id'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="empleador_id" value="<?php echo $this->form_encode_input($empleador_id) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_empleador_id_line" id="hidden_field_data_empleador_id" style="<?php echo $sStyleHidden_empleador_id; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_empleador_id_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_empleador_id_label" style=""><span id="id_label_empleador_id"><?php echo $this->nm_new_label['empleador_id']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["empleador_id"]) &&  $this->nmgp_cmp_readonly["empleador_id"] == "on") { 

 ?>
<input type="hidden" name="empleador_id" value="<?php echo $this->form_encode_input($empleador_id) . "\">" . $empleador_id . ""; ?>
<?php } else { ?>

<?php
$aRecData['empleador_id'] = $this->empleador_id;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_empleador_id']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_empleador_id'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_empleador_id']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_empleador_id'] = array(); 
    }

   $old_value_empleado_id = $this->empleado_id;
   $old_value_fecha_inicio = $this->fecha_inicio;
   $old_value_fecha_fin = $this->fecha_fin;
   $old_value_empleador_id = $this->empleador_id;
   $old_value_cliente_id = $this->cliente_id;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("empleador_id");

   $unformatted_value_empleado_id = $this->empleado_id;
   $unformatted_value_fecha_inicio = $this->fecha_inicio;
   $unformatted_value_fecha_fin = $this->fecha_fin;
   $unformatted_value_empleador_id = $this->empleador_id;
   $unformatted_value_cliente_id = $this->cliente_id;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_t, id_empleado + ' - ' + primer_nombre + ' ' + primer_apellido + ' ' + segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->empleador_id), 1, -1) . " ORDER BY id_empleado, ' - ', primer_nombre, ' ', primer_apellido, ' ', segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_t, concat(id_empleado, ' - ', primer_nombre, ' ', primer_apellido, ' ', segundo_apellido) FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->empleador_id), 1, -1) . " ORDER BY id_empleado, ' - ', primer_nombre, ' ', primer_apellido, ' ', segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_t, id_empleado&' - '&primer_nombre&' '&primer_apellido&' '&segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->empleador_id), 1, -1) . " ORDER BY id_empleado, ' - ', primer_nombre, ' ', primer_apellido, ' ', segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_t, id_empleado||' - '||primer_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->empleador_id), 1, -1) . " ORDER BY id_empleado, ' - ', primer_nombre, ' ', primer_apellido, ' ', segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_t, id_empleado + ' - ' + primer_nombre + ' ' + primer_apellido + ' ' + segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->empleador_id), 1, -1) . " ORDER BY id_empleado, ' - ', primer_nombre, ' ', primer_apellido, ' ', segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_t, id_empleado||' - '||primer_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->empleador_id), 1, -1) . " ORDER BY id_empleado, ' - ', primer_nombre, ' ', primer_apellido, ' ', segundo_apellido";
   }
   else
   {
       $nm_comando = "SELECT id_t, id_empleado||' - '||primer_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->empleador_id), 1, -1) . " ORDER BY id_empleado, ' - ', primer_nombre, ' ', primer_apellido, ' ', segundo_apellido";
   }

   $this->empleado_id = $old_value_empleado_id;
   $this->fecha_inicio = $old_value_fecha_inicio;
   $this->fecha_fin = $old_value_fecha_fin;
   $this->empleador_id = $old_value_empleador_id;
   $this->cliente_id = $old_value_cliente_id;

   if ('' != $this->empleador_id && '' != $this->empleador_id && '' != $this->empleador_id && '' != $this->empleador_id && '' != $this->empleador_id && '' != $this->empleador_id && '' != $this->empleador_id)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_empleador_id'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_empleador_id])) ? $aLookup[0][$unformatted_value_empleador_id] : $this->empleador_id;
$empleador_id_look = (isset($aLookup[0][$unformatted_value_empleador_id])) ? $aLookup[0][$unformatted_value_empleador_id] : $this->empleador_id;
?>
<span id="id_read_on_empleador_id" class="sc-ui-readonly-empleador_id css_empleador_id_line" style="<?php echo $sStyleReadLab_empleador_id; ?>"><?php echo $this->form_format_readonly("empleador_id", str_replace("<", "&lt;", $empleador_id_look)); ?></span><span id="id_read_off_empleador_id" class="css_read_off_empleador_id<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_empleador_id; ?>">
 <input class="sc-js-input scFormObjectOdd css_empleador_id_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_empleador_id" type=text name="empleador_id" value="<?php echo $this->form_encode_input($empleador_id) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['empleador_id']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['empleador_id']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['empleador_id']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['empleador_id'] = $this->empleador_id;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_empleador_id']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_empleador_id'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_empleador_id']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_empleador_id'] = array(); 
    }

   $old_value_empleado_id = $this->empleado_id;
   $old_value_fecha_inicio = $this->fecha_inicio;
   $old_value_fecha_fin = $this->fecha_fin;
   $old_value_empleador_id = $this->empleador_id;
   $old_value_cliente_id = $this->cliente_id;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("empleador_id");

   $unformatted_value_empleado_id = $this->empleado_id;
   $unformatted_value_fecha_inicio = $this->fecha_inicio;
   $unformatted_value_fecha_fin = $this->fecha_fin;
   $unformatted_value_empleador_id = $this->empleador_id;
   $unformatted_value_cliente_id = $this->cliente_id;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_t, id_empleado + ' - ' + primer_nombre + ' ' + primer_apellido + ' ' + segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->empleador_id), 1, -1) . " ORDER BY id_empleado, ' - ', primer_nombre, ' ', primer_apellido, ' ', segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_t, concat(id_empleado, ' - ', primer_nombre, ' ', primer_apellido, ' ', segundo_apellido) FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->empleador_id), 1, -1) . " ORDER BY id_empleado, ' - ', primer_nombre, ' ', primer_apellido, ' ', segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_t, id_empleado&' - '&primer_nombre&' '&primer_apellido&' '&segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->empleador_id), 1, -1) . " ORDER BY id_empleado, ' - ', primer_nombre, ' ', primer_apellido, ' ', segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_t, id_empleado||' - '||primer_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->empleador_id), 1, -1) . " ORDER BY id_empleado, ' - ', primer_nombre, ' ', primer_apellido, ' ', segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_t, id_empleado + ' - ' + primer_nombre + ' ' + primer_apellido + ' ' + segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->empleador_id), 1, -1) . " ORDER BY id_empleado, ' - ', primer_nombre, ' ', primer_apellido, ' ', segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_t, id_empleado||' - '||primer_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->empleador_id), 1, -1) . " ORDER BY id_empleado, ' - ', primer_nombre, ' ', primer_apellido, ' ', segundo_apellido";
   }
   else
   {
       $nm_comando = "SELECT id_t, id_empleado||' - '||primer_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->empleador_id), 1, -1) . " ORDER BY id_empleado, ' - ', primer_nombre, ' ', primer_apellido, ' ', segundo_apellido";
   }

   $this->empleado_id = $old_value_empleado_id;
   $this->fecha_inicio = $old_value_fecha_inicio;
   $this->fecha_fin = $old_value_fecha_fin;
   $this->empleador_id = $old_value_empleador_id;
   $this->cliente_id = $old_value_cliente_id;

   if ('' != $this->empleador_id && '' != $this->empleador_id && '' != $this->empleador_id && '' != $this->empleador_id && '' != $this->empleador_id && '' != $this->empleador_id && '' != $this->empleador_id)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_empleador_id'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_empleador_id])) ? $aLookup[0][$unformatted_value_empleador_id] : '';
$empleador_id_look = (isset($aLookup[0][$unformatted_value_empleador_id])) ? $aLookup[0][$unformatted_value_empleador_id] : '';
?>
<select id="id_ac_empleador_id" class="scFormObjectOdd sc-ui-autocomp-empleador_id css_empleador_id_obj"><?php if ('' != $unformatted_value_empleador_id) { ?><option value="<?php echo $unformatted_value_empleador_id ?>" selected><?php echo $sAutocompValue ?></option><?php } ?></select></span><?php } ?>
<span class="scFormPopupBubble" style="display: inline-block"><span class="scFormPopupTrigger"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "return false;", "return false;", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span><table class="scFormPopup"><tbody><?php
if (isset($_SESSION['scriptcase']['reg_conf']['html_dir']) && $_SESSION['scriptcase']['reg_conf']['html_dir'] == " DIR='RTL'") {
?>
<tr><td class="scFormPopupTopRight scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopLeft scFormPopupCorner"></td></tr><tr><td class="scFormPopupRight"></td><td class="scFormPopupContent">Empleador encargado de firmar el contrato</td><td class="scFormPopupLeft"></td></tr><tr><td class="scFormPopupBottomRight scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomLeft scFormPopupCorner"></td></tr><?php
} else {
?>
<tr><td class="scFormPopupTopLeft scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopRight scFormPopupCorner"></td></tr><tr><td class="scFormPopupLeft"></td><td class="scFormPopupContent">Empleador encargado de firmar el contrato</td><td class="scFormPopupRight"></td></tr><tr><td class="scFormPopupBottomLeft scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomRight scFormPopupCorner"></td></tr><?php
}
?>
</tbody></table></span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_empleador_id_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_empleador_id_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['departamento_id']))
   {
       $this->nm_new_label['departamento_id'] = "Departamento";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $departamento_id = $this->departamento_id;
   $sStyleHidden_departamento_id = '';
   if (isset($this->nmgp_cmp_hidden['departamento_id']) && $this->nmgp_cmp_hidden['departamento_id'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['departamento_id']);
       $sStyleHidden_departamento_id = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_departamento_id = 'display: none;';
   $sStyleReadInp_departamento_id = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['departamento_id']) && $this->nmgp_cmp_readonly['departamento_id'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['departamento_id']);
       $sStyleReadLab_departamento_id = '';
       $sStyleReadInp_departamento_id = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['departamento_id']) && $this->nmgp_cmp_hidden['departamento_id'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="departamento_id" value="<?php echo $this->form_encode_input($this->departamento_id) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_departamento_id_line" id="hidden_field_data_departamento_id" style="<?php echo $sStyleHidden_departamento_id; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_departamento_id_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_departamento_id_label" style=""><span id="id_label_departamento_id"><?php echo $this->nm_new_label['departamento_id']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["departamento_id"]) &&  $this->nmgp_cmp_readonly["departamento_id"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_departamento_id']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_departamento_id'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_departamento_id']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_departamento_id'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_departamento_id']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_departamento_id'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_departamento_id']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_departamento_id'] = array(); 
    }

   $old_value_empleado_id = $this->empleado_id;
   $old_value_fecha_inicio = $this->fecha_inicio;
   $old_value_fecha_fin = $this->fecha_fin;
   $old_value_empleador_id = $this->empleador_id;
   $old_value_cliente_id = $this->cliente_id;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_empleado_id = $this->empleado_id;
   $unformatted_value_fecha_inicio = $this->fecha_inicio;
   $unformatted_value_fecha_fin = $this->fecha_fin;
   $unformatted_value_empleador_id = $this->empleador_id;
   $unformatted_value_cliente_id = $this->cliente_id;

   $nm_comando = "SELECT iddepartamento, nombre  FROM departamento  ORDER BY nombre";

   $this->empleado_id = $old_value_empleado_id;
   $this->fecha_inicio = $old_value_fecha_inicio;
   $this->fecha_fin = $old_value_fecha_fin;
   $this->empleador_id = $old_value_empleador_id;
   $this->cliente_id = $old_value_cliente_id;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_departamento_id'][] = $rs->fields[0];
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
   $departamento_id_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->departamento_id_1))
          {
              foreach ($this->departamento_id_1 as $tmp_departamento_id)
              {
                  if (trim($tmp_departamento_id) === trim($cadaselect[1])) { $departamento_id_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->departamento_id) === trim($cadaselect[1])) { $departamento_id_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="departamento_id" value="<?php echo $this->form_encode_input($departamento_id) . "\">" . $departamento_id_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_departamento_id();
   $x = 0 ; 
   $departamento_id_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->departamento_id_1))
          {
              foreach ($this->departamento_id_1 as $tmp_departamento_id)
              {
                  if (trim($tmp_departamento_id) === trim($cadaselect[1])) { $departamento_id_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->departamento_id) === trim($cadaselect[1])) { $departamento_id_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($departamento_id_look))
          {
              $departamento_id_look = $this->departamento_id;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_departamento_id\" class=\"css_departamento_id_line\" style=\"" .  $sStyleReadLab_departamento_id . "\">" . $this->form_format_readonly("departamento_id", $this->form_encode_input($departamento_id_look)) . "</span><span id=\"id_read_off_departamento_id\" class=\"css_read_off_departamento_id" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_departamento_id . "\">";
   echo " <span id=\"idAjaxSelect_departamento_id\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_departamento_id_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_departamento_id\" name=\"departamento_id\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_departamento_id'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;","Elija una departamento") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->departamento_id) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->departamento_id)) 
              {
                  echo " selected" ;
              } 
           } 
          echo ">" . str_replace('<', '&lt;',$cadaselect[0]) . "</option>" ; 
          echo "\r" ; 
          $x++ ; 
   }  ; 
   echo " </select></span>" ; 
   echo "\r" ; 
   echo "</span>";
?> 
<?php  }?>
<span class="scFormPopupBubble" style="display: inline-block"><span class="scFormPopupTrigger"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "return false;", "return false;", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span><table class="scFormPopup"><tbody><?php
if (isset($_SESSION['scriptcase']['reg_conf']['html_dir']) && $_SESSION['scriptcase']['reg_conf']['html_dir'] == " DIR='RTL'") {
?>
<tr><td class="scFormPopupTopRight scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopLeft scFormPopupCorner"></td></tr><tr><td class="scFormPopupRight"></td><td class="scFormPopupContent">Departamento donde se realiza la labor del contrato</td><td class="scFormPopupLeft"></td></tr><tr><td class="scFormPopupBottomRight scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomLeft scFormPopupCorner"></td></tr><?php
} else {
?>
<tr><td class="scFormPopupTopLeft scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopRight scFormPopupCorner"></td></tr><tr><td class="scFormPopupLeft"></td><td class="scFormPopupContent">Departamento donde se realiza la labor del contrato</td><td class="scFormPopupRight"></td></tr><tr><td class="scFormPopupBottomLeft scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomRight scFormPopupCorner"></td></tr><?php
}
?>
</tbody></table></span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_departamento_id_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_departamento_id_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['ciudad_id']))
   {
       $this->nm_new_label['ciudad_id'] = "Ciudad";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ciudad_id = $this->ciudad_id;
   $sStyleHidden_ciudad_id = '';
   if (isset($this->nmgp_cmp_hidden['ciudad_id']) && $this->nmgp_cmp_hidden['ciudad_id'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ciudad_id']);
       $sStyleHidden_ciudad_id = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ciudad_id = 'display: none;';
   $sStyleReadInp_ciudad_id = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ciudad_id']) && $this->nmgp_cmp_readonly['ciudad_id'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ciudad_id']);
       $sStyleReadLab_ciudad_id = '';
       $sStyleReadInp_ciudad_id = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ciudad_id']) && $this->nmgp_cmp_hidden['ciudad_id'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="ciudad_id" value="<?php echo $this->form_encode_input($this->ciudad_id) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ciudad_id_line" id="hidden_field_data_ciudad_id" style="<?php echo $sStyleHidden_ciudad_id; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ciudad_id_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ciudad_id_label" style=""><span id="id_label_ciudad_id"><?php echo $this->nm_new_label['ciudad_id']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ciudad_id"]) &&  $this->nmgp_cmp_readonly["ciudad_id"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_ciudad_id']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_ciudad_id'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_ciudad_id']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_ciudad_id'] = array(); 
}
if ($this->departamento_id != "")
{ 
   $this->nm_clear_val("departamento_id");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_ciudad_id']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_ciudad_id'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_ciudad_id']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_ciudad_id'] = array(); 
    }

   $old_value_empleado_id = $this->empleado_id;
   $old_value_fecha_inicio = $this->fecha_inicio;
   $old_value_fecha_fin = $this->fecha_fin;
   $old_value_empleador_id = $this->empleador_id;
   $old_value_cliente_id = $this->cliente_id;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_empleado_id = $this->empleado_id;
   $unformatted_value_fecha_inicio = $this->fecha_inicio;
   $unformatted_value_fecha_fin = $this->fecha_fin;
   $unformatted_value_empleador_id = $this->empleador_id;
   $unformatted_value_cliente_id = $this->cliente_id;

   $nm_comando = "SELECT idmunicipios, nombremunicipio  FROM municipio WHERE iddepartamento = $this->departamento_id  ORDER BY nombremunicipio";

   $this->empleado_id = $old_value_empleado_id;
   $this->fecha_inicio = $old_value_fecha_inicio;
   $this->fecha_fin = $old_value_fecha_fin;
   $this->empleador_id = $old_value_empleador_id;
   $this->cliente_id = $old_value_cliente_id;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_ciudad_id'][] = $rs->fields[0];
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
   $ciudad_id_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->ciudad_id_1))
          {
              foreach ($this->ciudad_id_1 as $tmp_ciudad_id)
              {
                  if (trim($tmp_ciudad_id) === trim($cadaselect[1])) { $ciudad_id_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->ciudad_id) === trim($cadaselect[1])) { $ciudad_id_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="ciudad_id" value="<?php echo $this->form_encode_input($ciudad_id) . "\">" . $ciudad_id_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_ciudad_id();
   $x = 0 ; 
   $ciudad_id_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->ciudad_id_1))
          {
              foreach ($this->ciudad_id_1 as $tmp_ciudad_id)
              {
                  if (trim($tmp_ciudad_id) === trim($cadaselect[1])) { $ciudad_id_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->ciudad_id) === trim($cadaselect[1])) { $ciudad_id_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($ciudad_id_look))
          {
              $ciudad_id_look = $this->ciudad_id;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_ciudad_id\" class=\"css_ciudad_id_line\" style=\"" .  $sStyleReadLab_ciudad_id . "\">" . $this->form_format_readonly("ciudad_id", $this->form_encode_input($ciudad_id_look)) . "</span><span id=\"id_read_off_ciudad_id\" class=\"css_read_off_ciudad_id" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_ciudad_id . "\">";
   echo " <span id=\"idAjaxSelect_ciudad_id\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_ciudad_id_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_ciudad_id\" name=\"ciudad_id\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_ciudad_id'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;","Elija una ciudad") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->ciudad_id) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->ciudad_id)) 
              {
                  echo " selected" ;
              } 
           } 
          echo ">" . str_replace('<', '&lt;',$cadaselect[0]) . "</option>" ; 
          echo "\r" ; 
          $x++ ; 
   }  ; 
   echo " </select></span>" ; 
   echo "\r" ; 
   echo "</span>";
?> 
<?php  }?>
<span class="scFormPopupBubble" style="display: inline-block"><span class="scFormPopupTrigger"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "return false;", "return false;", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span><table class="scFormPopup"><tbody><?php
if (isset($_SESSION['scriptcase']['reg_conf']['html_dir']) && $_SESSION['scriptcase']['reg_conf']['html_dir'] == " DIR='RTL'") {
?>
<tr><td class="scFormPopupTopRight scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopLeft scFormPopupCorner"></td></tr><tr><td class="scFormPopupRight"></td><td class="scFormPopupContent">Ciudad donde se realiza la labor del contrato</td><td class="scFormPopupLeft"></td></tr><tr><td class="scFormPopupBottomRight scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomLeft scFormPopupCorner"></td></tr><?php
} else {
?>
<tr><td class="scFormPopupTopLeft scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopRight scFormPopupCorner"></td></tr><tr><td class="scFormPopupLeft"></td><td class="scFormPopupContent">Ciudad donde se realiza la labor del contrato</td><td class="scFormPopupRight"></td></tr><tr><td class="scFormPopupBottomLeft scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomRight scFormPopupCorner"></td></tr><?php
}
?>
</tbody></table></span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ciudad_id_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ciudad_id_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cliente_id']))
    {
        $this->nm_new_label['cliente_id'] = "Cliente";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cliente_id = $this->cliente_id;
   $sStyleHidden_cliente_id = '';
   if (isset($this->nmgp_cmp_hidden['cliente_id']) && $this->nmgp_cmp_hidden['cliente_id'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cliente_id']);
       $sStyleHidden_cliente_id = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cliente_id = 'display: none;';
   $sStyleReadInp_cliente_id = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cliente_id']) && $this->nmgp_cmp_readonly['cliente_id'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cliente_id']);
       $sStyleReadLab_cliente_id = '';
       $sStyleReadInp_cliente_id = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cliente_id']) && $this->nmgp_cmp_hidden['cliente_id'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cliente_id" value="<?php echo $this->form_encode_input($cliente_id) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cliente_id_line" id="hidden_field_data_cliente_id" style="<?php echo $sStyleHidden_cliente_id; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cliente_id_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cliente_id_label" style=""><span id="id_label_cliente_id"><?php echo $this->nm_new_label['cliente_id']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cliente_id"]) &&  $this->nmgp_cmp_readonly["cliente_id"] == "on") { 

 ?>
<input type="hidden" name="cliente_id" value="<?php echo $this->form_encode_input($cliente_id) . "\">" . $cliente_id . ""; ?>
<?php } else { ?>

<?php
$aRecData['cliente_id'] = $this->cliente_id;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_cliente_id']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_cliente_id'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_cliente_id']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_cliente_id'] = array(); 
    }

   $old_value_empleado_id = $this->empleado_id;
   $old_value_fecha_inicio = $this->fecha_inicio;
   $old_value_fecha_fin = $this->fecha_fin;
   $old_value_empleador_id = $this->empleador_id;
   $old_value_cliente_id = $this->cliente_id;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("cliente_id");

   $unformatted_value_empleado_id = $this->empleado_id;
   $unformatted_value_fecha_inicio = $this->fecha_inicio;
   $unformatted_value_fecha_fin = $this->fecha_fin;
   $unformatted_value_empleador_id = $this->empleador_id;
   $unformatted_value_cliente_id = $this->cliente_id;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_cliente, identificacion + ' - ' + razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->cliente_id), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_cliente, concat(identificacion, ' - ', razon_social) FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->cliente_id), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_cliente, identificacion&' - '&razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->cliente_id), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_cliente, identificacion||' - '||razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->cliente_id), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_cliente, identificacion + ' - ' + razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->cliente_id), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_cliente, identificacion||' - '||razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->cliente_id), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   else
   {
       $nm_comando = "SELECT id_cliente, identificacion||' - '||razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->cliente_id), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }

   $this->empleado_id = $old_value_empleado_id;
   $this->fecha_inicio = $old_value_fecha_inicio;
   $this->fecha_fin = $old_value_fecha_fin;
   $this->empleador_id = $old_value_empleador_id;
   $this->cliente_id = $old_value_cliente_id;

   if ('' != $this->cliente_id && '' != $this->cliente_id && '' != $this->cliente_id && '' != $this->cliente_id && '' != $this->cliente_id && '' != $this->cliente_id && '' != $this->cliente_id)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_cliente_id'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_cliente_id])) ? $aLookup[0][$unformatted_value_cliente_id] : $this->cliente_id;
$cliente_id_look = (isset($aLookup[0][$unformatted_value_cliente_id])) ? $aLookup[0][$unformatted_value_cliente_id] : $this->cliente_id;
?>
<span id="id_read_on_cliente_id" class="sc-ui-readonly-cliente_id css_cliente_id_line" style="<?php echo $sStyleReadLab_cliente_id; ?>"><?php echo $this->form_format_readonly("cliente_id", str_replace("<", "&lt;", $cliente_id_look)); ?></span><span id="id_read_off_cliente_id" class="css_read_off_cliente_id<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cliente_id; ?>">
 <input class="sc-js-input scFormObjectOdd css_cliente_id_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_cliente_id" type=text name="cliente_id" value="<?php echo $this->form_encode_input($cliente_id) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cliente_id']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cliente_id']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cliente_id']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['cliente_id'] = $this->cliente_id;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_cliente_id']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_cliente_id'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_cliente_id']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_cliente_id'] = array(); 
    }

   $old_value_empleado_id = $this->empleado_id;
   $old_value_fecha_inicio = $this->fecha_inicio;
   $old_value_fecha_fin = $this->fecha_fin;
   $old_value_empleador_id = $this->empleador_id;
   $old_value_cliente_id = $this->cliente_id;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("cliente_id");

   $unformatted_value_empleado_id = $this->empleado_id;
   $unformatted_value_fecha_inicio = $this->fecha_inicio;
   $unformatted_value_fecha_fin = $this->fecha_fin;
   $unformatted_value_empleador_id = $this->empleador_id;
   $unformatted_value_cliente_id = $this->cliente_id;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_cliente, identificacion + ' - ' + razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->cliente_id), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_cliente, concat(identificacion, ' - ', razon_social) FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->cliente_id), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_cliente, identificacion&' - '&razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->cliente_id), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_cliente, identificacion||' - '||razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->cliente_id), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_cliente, identificacion + ' - ' + razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->cliente_id), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_cliente, identificacion||' - '||razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->cliente_id), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   else
   {
       $nm_comando = "SELECT id_cliente, identificacion||' - '||razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->cliente_id), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }

   $this->empleado_id = $old_value_empleado_id;
   $this->fecha_inicio = $old_value_fecha_inicio;
   $this->fecha_fin = $old_value_fecha_fin;
   $this->empleador_id = $old_value_empleador_id;
   $this->cliente_id = $old_value_cliente_id;

   if ('' != $this->cliente_id && '' != $this->cliente_id && '' != $this->cliente_id && '' != $this->cliente_id && '' != $this->cliente_id && '' != $this->cliente_id && '' != $this->cliente_id)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_cliente_id'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_cliente_id])) ? $aLookup[0][$unformatted_value_cliente_id] : '';
$cliente_id_look = (isset($aLookup[0][$unformatted_value_cliente_id])) ? $aLookup[0][$unformatted_value_cliente_id] : '';
?>
<select id="id_ac_cliente_id" class="scFormObjectOdd sc-ui-autocomp-cliente_id css_cliente_id_obj"><?php if ('' != $unformatted_value_cliente_id) { ?><option value="<?php echo $unformatted_value_cliente_id ?>" selected><?php echo $sAutocompValue ?></option><?php } ?></select></span><?php } ?>
<span class="scFormPopupBubble" style="display: inline-block"><span class="scFormPopupTrigger"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "return false;", "return false;", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span><table class="scFormPopup"><tbody><?php
if (isset($_SESSION['scriptcase']['reg_conf']['html_dir']) && $_SESSION['scriptcase']['reg_conf']['html_dir'] == " DIR='RTL'") {
?>
<tr><td class="scFormPopupTopRight scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopLeft scFormPopupCorner"></td></tr><tr><td class="scFormPopupRight"></td><td class="scFormPopupContent">Cliente al cual se le realizan las labores del contrato</td><td class="scFormPopupLeft"></td></tr><tr><td class="scFormPopupBottomRight scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomLeft scFormPopupCorner"></td></tr><?php
} else {
?>
<tr><td class="scFormPopupTopLeft scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopRight scFormPopupCorner"></td></tr><tr><td class="scFormPopupLeft"></td><td class="scFormPopupContent">Cliente al cual se le realizan las labores del contrato</td><td class="scFormPopupRight"></td></tr><tr><td class="scFormPopupBottomLeft scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomRight scFormPopupCorner"></td></tr><?php
}
?>
</tbody></table></span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cliente_id_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cliente_id_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_cliente_id_dumb = ('' == $sStyleHidden_cliente_id) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_cliente_id_dumb" style="<?php echo $sStyleHidden_cliente_id_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_1"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_1"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_1" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf1\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>CONTRATO<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['tipo_contrato_id']))
   {
       $this->nm_new_label['tipo_contrato_id'] = "Plantilla tipo de contrato";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tipo_contrato_id = $this->tipo_contrato_id;
   $sStyleHidden_tipo_contrato_id = '';
   if (isset($this->nmgp_cmp_hidden['tipo_contrato_id']) && $this->nmgp_cmp_hidden['tipo_contrato_id'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tipo_contrato_id']);
       $sStyleHidden_tipo_contrato_id = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tipo_contrato_id = 'display: none;';
   $sStyleReadInp_tipo_contrato_id = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tipo_contrato_id']) && $this->nmgp_cmp_readonly['tipo_contrato_id'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tipo_contrato_id']);
       $sStyleReadLab_tipo_contrato_id = '';
       $sStyleReadInp_tipo_contrato_id = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tipo_contrato_id']) && $this->nmgp_cmp_hidden['tipo_contrato_id'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="tipo_contrato_id" value="<?php echo $this->form_encode_input($this->tipo_contrato_id) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tipo_contrato_id_line" id="hidden_field_data_tipo_contrato_id" style="<?php echo $sStyleHidden_tipo_contrato_id; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tipo_contrato_id_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tipo_contrato_id_label" style=""><span id="id_label_tipo_contrato_id"><?php echo $this->nm_new_label['tipo_contrato_id']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_contrato_id"]) &&  $this->nmgp_cmp_readonly["tipo_contrato_id"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_tipo_contrato_id']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_tipo_contrato_id'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_tipo_contrato_id']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_tipo_contrato_id'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_tipo_contrato_id']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_tipo_contrato_id'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_tipo_contrato_id']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_tipo_contrato_id'] = array(); 
    }

   $old_value_empleado_id = $this->empleado_id;
   $old_value_fecha_inicio = $this->fecha_inicio;
   $old_value_fecha_fin = $this->fecha_fin;
   $old_value_empleador_id = $this->empleador_id;
   $old_value_cliente_id = $this->cliente_id;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_empleado_id = $this->empleado_id;
   $unformatted_value_fecha_inicio = $this->fecha_inicio;
   $unformatted_value_fecha_fin = $this->fecha_fin;
   $unformatted_value_empleador_id = $this->empleador_id;
   $unformatted_value_cliente_id = $this->cliente_id;

   $nm_comando = "SELECT id, titulo  FROM rh_plantillas_tipo_contrato_laboral WHERE tipo = 1 ORDER BY titulo";

   $this->empleado_id = $old_value_empleado_id;
   $this->fecha_inicio = $old_value_fecha_inicio;
   $this->fecha_fin = $old_value_fecha_fin;
   $this->empleador_id = $old_value_empleador_id;
   $this->cliente_id = $old_value_cliente_id;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_tipo_contrato_id'][] = $rs->fields[0];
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
   $tipo_contrato_id_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tipo_contrato_id_1))
          {
              foreach ($this->tipo_contrato_id_1 as $tmp_tipo_contrato_id)
              {
                  if (trim($tmp_tipo_contrato_id) === trim($cadaselect[1])) { $tipo_contrato_id_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tipo_contrato_id) === trim($cadaselect[1])) { $tipo_contrato_id_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="tipo_contrato_id" value="<?php echo $this->form_encode_input($tipo_contrato_id) . "\">" . $tipo_contrato_id_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_tipo_contrato_id();
   $x = 0 ; 
   $tipo_contrato_id_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tipo_contrato_id_1))
          {
              foreach ($this->tipo_contrato_id_1 as $tmp_tipo_contrato_id)
              {
                  if (trim($tmp_tipo_contrato_id) === trim($cadaselect[1])) { $tipo_contrato_id_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tipo_contrato_id) === trim($cadaselect[1])) { $tipo_contrato_id_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($tipo_contrato_id_look))
          {
              $tipo_contrato_id_look = $this->tipo_contrato_id;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_tipo_contrato_id\" class=\"css_tipo_contrato_id_line\" style=\"" .  $sStyleReadLab_tipo_contrato_id . "\">" . $this->form_format_readonly("tipo_contrato_id", $this->form_encode_input($tipo_contrato_id_look)) . "</span><span id=\"id_read_off_tipo_contrato_id\" class=\"css_read_off_tipo_contrato_id" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_tipo_contrato_id . "\">";
   echo " <span id=\"idAjaxSelect_tipo_contrato_id\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_tipo_contrato_id_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_tipo_contrato_id\" name=\"tipo_contrato_id\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lookup_tipo_contrato_id'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;","Elija plantilla de contrato") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->tipo_contrato_id) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->tipo_contrato_id)) 
              {
                  echo " selected" ;
              } 
           } 
          echo ">" . str_replace('<', '&lt;',$cadaselect[0]) . "</option>" ; 
          echo "\r" ; 
          $x++ ; 
   }  ; 
   echo " </select></span>" ; 
   echo "\r" ; 
   echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipo_contrato_id_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_contrato_id_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['titulo']))
    {
        $this->nm_new_label['titulo'] = "Titulo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $titulo = $this->titulo;
   $sStyleHidden_titulo = '';
   if (isset($this->nmgp_cmp_hidden['titulo']) && $this->nmgp_cmp_hidden['titulo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['titulo']);
       $sStyleHidden_titulo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_titulo = 'display: none;';
   $sStyleReadInp_titulo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['titulo']) && $this->nmgp_cmp_readonly['titulo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['titulo']);
       $sStyleReadLab_titulo = '';
       $sStyleReadInp_titulo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['titulo']) && $this->nmgp_cmp_hidden['titulo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="titulo" value="<?php echo $this->form_encode_input($titulo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_titulo_line" id="hidden_field_data_titulo" style="<?php echo $sStyleHidden_titulo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_titulo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_titulo_label" style=""><span id="id_label_titulo"><?php echo $this->nm_new_label['titulo']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['php_cmp_required']['titulo']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['php_cmp_required']['titulo'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["titulo"]) &&  $this->nmgp_cmp_readonly["titulo"] == "on") { 

 ?>
<input type="hidden" name="titulo" value="<?php echo $this->form_encode_input($titulo) . "\">" . $titulo . ""; ?>
<?php } else { ?>
<span id="id_read_on_titulo" class="sc-ui-readonly-titulo css_titulo_line" style="<?php echo $sStyleReadLab_titulo; ?>"><?php echo $this->form_format_readonly("titulo", $this->form_encode_input($this->titulo)); ?></span><span id="id_read_off_titulo" class="css_read_off_titulo<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_titulo; ?>">
 <input class="sc-js-input scFormObjectOdd css_titulo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_titulo" type=text name="titulo" value="<?php echo $this->form_encode_input($titulo) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=255"; } ?> maxlength=255 alt="{datatype: 'text', maxLength: 255, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_titulo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_titulo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['contenido']))
    {
        $this->nm_new_label['contenido'] = "Contenido";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $contenido = $this->contenido;
   $sStyleHidden_contenido = '';
   if (isset($this->nmgp_cmp_hidden['contenido']) && $this->nmgp_cmp_hidden['contenido'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['contenido']);
       $sStyleHidden_contenido = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_contenido = 'display: none;';
   $sStyleReadInp_contenido = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['contenido']) && $this->nmgp_cmp_readonly['contenido'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['contenido']);
       $sStyleReadLab_contenido = '';
       $sStyleReadInp_contenido = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['contenido']) && $this->nmgp_cmp_hidden['contenido'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="contenido" value="<?php echo $this->form_encode_input($contenido) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_contenido_line" id="hidden_field_data_contenido" style="<?php echo $sStyleHidden_contenido; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_contenido_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_contenido_label" style=""><span id="id_label_contenido"><?php echo $this->nm_new_label['contenido']; ?></span></span><br><span id="id_read_on_contenido" style="<?php echo $sStyleReadLab_contenido; ?>"><?php echo $this->form_format_readonly("contenido", sc_strip_script($this->contenido)); ?></span><span id="id_read_off_contenido" class="css_read_off_contenido" style="<?php echo $sStyleReadInp_contenido; ?>"><textarea id="contenido" name="contenido" cols="50" rows="10" class="mceEditor_contenido" style="width: 100%; height:450px;"><?php echo $this->form_encode_input($this->contenido); ?></textarea>
</span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_contenido_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_contenido_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
