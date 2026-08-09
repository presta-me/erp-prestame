<?php
class gs_form_auditoria_consultas_form extends gs_form_auditoria_consultas_apl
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

header("X-XSS-Protection: 1; mode=block");
header("X-Frame-Options: SAMEORIGIN");

?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

<html<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("Auditoria de consultas"); } else { echo strip_tags("Auditoria de consultas"); } ?></TITLE>
 <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
 <META http-equiv="Expires" content="Fri, Jan 01 1900 00:00:00 GMT" />
 <META http-equiv="Last-Modified" content="<?php echo gmdate('D, d M Y H:i:s') ?> GMT" />
 <META http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate" />
 <META http-equiv="Cache-Control" content="post-check=0, pre-check=0" />
 <META http-equiv="Pragma" content="no-cache" />
 <link rel="shortcut icon" href="../_lib/img/scriptcase__NM__ico__NM__favicon.ico">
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
<?php
if ($this->Embutida_form && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['sc_modal'] && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['sc_redir_atualiz']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['sc_redir_atualiz'] == 'ok')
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
   .scFormLabelOddMult a img[src$='<?php echo $this->Ini->Label_sort_desc ?>'], 
   .scFormLabelOddMult a img[src$='<?php echo $this->Ini->Label_sort_asc ?>']{opacity:1!important;} 
   .scFormLabelOddMult a img{opacity:0;transition:all .2s;} 
   .scFormLabelOddMult:HOVER a img{opacity:1;transition:all .2s;} 
 </style>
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
.css_read_off_fecha_ button {
	background-color: transparent;
	border: 0;
	padding: 0
}
.css_read_off_fecha_incap_ button {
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>gs_form_auditoria_consultas/gs_form_auditoria_consultas_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("gs_form_auditoria_consultas_sajax_js.php");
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

include_once('gs_form_auditoria_consultas_jquery.php');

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

  var iSeq_id_portafolio_ = $(".sc-ui-autocomp-id_portafolio_", elem).attr("id").substr(20);

  $(".sc-ui-autocomp-id_portafolio_", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "id_portafolio_" != sId ? sId.substr(14) : "";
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
    url: "gs_form_auditoria_consultas.php",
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
      nmgp_parms: "NM_ajax_opcao?#?autocomp_id_portafolio_",
      script_case_init: document.F2.script_case_init.value
     }
     return query;
    }
   }
  }).on("change", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("change");
  }).on("select2:open", function(e) {
   var sId = $(this).attr("id").substr(6), sRow = "id_portafolio_" != sId ? sId.substr(14) : "";
   sc_gs_form_auditoria_consultas_id_portafolio__onfocus("id_sc_field_" + sId, sRow);
  }).on("select2:close", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("blur");
  }).on("select2:select", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).val(e.params.data.id);
  });
  var iSeq_convenio_ = $(".sc-ui-autocomp-convenio_", elem).attr("id").substr(15);

  $(".sc-ui-autocomp-convenio_", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "convenio_" != sId ? sId.substr(9) : "";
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
   minimumInputLength: 4,
   language: {
    inputTooShort: function() {
     return "<?php echo sprintf($this->Ini->Nm_lang['lang_autocomp_tooshort'], 4) ?>";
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
    url: "gs_form_auditoria_consultas.php",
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
      nmgp_parms: "NM_ajax_opcao?#?autocomp_convenio_",
      script_case_init: document.F2.script_case_init.value
     }
     return query;
    }
   }
  }).on("change", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("change");
  }).on("select2:open", function(e) {
   var sId = $(this).attr("id").substr(6), sRow = "convenio_" != sId ? sId.substr(9) : "";
   sc_gs_form_auditoria_consultas_convenio__onfocus("id_sc_field_" + sId, sRow);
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
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['recarga'];
}
if ('novo' == $opcao_botoes && $this->Embutida_form)
{
    $opcao_botoes = 'inicio';
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
    $remove_border = '';
    $vertical_center = '';
?>
<body class="scFormPage" style="<?php echo $remove_margin . $str_iframe_body . $vertical_center; ?>">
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
 include_once("gs_form_auditoria_consultas_js0.php");
?>
<script type="text/javascript"> 
  sc_quant_excl = <?php if (!isset($sc_check_excl)) {$sc_check_excl = array();} echo count($sc_check_excl); ?>; 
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
<input type="hidden" name="NM_cancel_return_new" value="<?php echo $this->NM_cancel_return_new ?>">
<input type="hidden" name="csrf_token" value="<?php echo $this->scCsrfGetToken() ?>" />
<?php
$_SESSION['scriptcase']['error_span_title']['gs_form_auditoria_consultas'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['gs_form_auditoria_consultas'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
<table id="main_table_form"  align="center" cellpadding=0 cellspacing=0 >
 <tr>
  <td>
  <div class="scFormBorder" style="<?php echo (isset($remove_border) ? $remove_border : ''); ?>">
   <table width='100%' cellspacing=0 cellpadding=0>
<?php
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dashboard_info']['maximized']))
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
        	<td id="lin1_col1" class="scFormHeaderFont"><span><?php if ($this->nmgp_opcao == "novo") { echo "Auditoria de consultas"; } else { echo "Auditoria de consultas"; } ?></span></td>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['run_iframe'] != "R")
{
    $NM_btn = false;
      if ($this->nmgp_botoes['qsearch'] == "on" && $opcao_botoes != "novo")
      {
          $OPC_cmp = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['fast_search'][0] : "";
          $OPC_arg = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['fast_search'][1] : "";
          $OPC_dat = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['fast_search'][2] : "";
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
?> 
     </td> 
     <td nowrap align="center" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
    if (($opcao_botoes != "novo") && (!isset($this->Grid_editavel) || !$this->Grid_editavel) && (!$this->Embutida_form) && (!$this->Embutida_call || $this->Embutida_multi)) {
        $sCondStyle = ($this->nmgp_botoes['update'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "balterar", "scBtnFn_sys_format_alt()", "scBtnFn_sys_format_alt()", "sc_b_upd_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-1", "", "");?>
 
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
       <?php echo nmButtonOutput($this->arr_buttons, "bhelp", "scBtnFn_sys_format_hlp()", "scBtnFn_sys_format_hlp()", "sc_b_hlp_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ((!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-2", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ((!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-3", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ((!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-4", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['empty_filter'] = true;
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
?>
<TABLE align="center" id="hidden_bloco_0" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php
$labelRowCount = 0;
?>
   <tr class="sc-ui-header-row" id="sc-id-fixed-headers-row-<?php echo $labelRowCount++ ?>">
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


    ?>

    <TD class="scFormLabelOddMult" <?php echo $Col_span ?>> &nbsp; </TD>
   
   <?php if ($this->Embutida_form && $this->nmgp_botoes['insert'] == "on") {?>
    <TD class="scFormLabelOddMult"  width="10">  </TD>
   <?php }?>
   <?php if ($this->Embutida_form && $this->nmgp_botoes['insert'] != "on") {?>
    <TD class="scFormLabelOddMult"  width="10"> &nbsp; </TD>
   <?php }?>
   <?php if (isset($this->nmgp_cmp_hidden['medico_']) && $this->nmgp_cmp_hidden['medico_'] == 'off') { $sStyleHidden_medico_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['medico_']) || $this->nmgp_cmp_hidden['medico_'] == 'on') {
      if (!isset($this->nm_new_label['medico_'])) {
          $this->nm_new_label['medico_'] = "Médico"; } ?>

    <TD class="scFormLabelOddMult css_medico__label" id="hidden_field_label_medico_" style="<?php echo $sStyleHidden_medico_; ?>" > <?php echo $this->nm_new_label['medico_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['paciente_']) && $this->nmgp_cmp_hidden['paciente_'] == 'off') { $sStyleHidden_paciente_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['paciente_']) || $this->nmgp_cmp_hidden['paciente_'] == 'on') {
      if (!isset($this->nm_new_label['paciente_'])) {
          $this->nm_new_label['paciente_'] = "Paciente"; } ?>

    <TD class="scFormLabelOddMult css_paciente__label" id="hidden_field_label_paciente_" style="<?php echo $sStyleHidden_paciente_; ?>" > <?php echo $this->nm_new_label['paciente_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['convenio_']) && $this->nmgp_cmp_hidden['convenio_'] == 'off') { $sStyleHidden_convenio_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['convenio_']) || $this->nmgp_cmp_hidden['convenio_'] == 'on') {
      if (!isset($this->nm_new_label['convenio_'])) {
          $this->nm_new_label['convenio_'] = "Convenio"; } ?>

    <TD class="scFormLabelOddMult css_convenio__label" id="hidden_field_label_convenio_" style="<?php echo $sStyleHidden_convenio_; ?>" > <?php echo $this->nm_new_label['convenio_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['fecha_']) && $this->nmgp_cmp_hidden['fecha_'] == 'off') { $sStyleHidden_fecha_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['fecha_']) || $this->nmgp_cmp_hidden['fecha_'] == 'on') {
      if (!isset($this->nm_new_label['fecha_'])) {
          $this->nm_new_label['fecha_'] = "Fecha"; } ?>

    <TD class="scFormLabelOddMult css_fecha__label" id="hidden_field_label_fecha_" style="<?php echo $sStyleHidden_fecha_; ?>" > <?php echo $this->nm_new_label['fecha_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['numero_autorizacion_']) && $this->nmgp_cmp_hidden['numero_autorizacion_'] == 'off') { $sStyleHidden_numero_autorizacion_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['numero_autorizacion_']) || $this->nmgp_cmp_hidden['numero_autorizacion_'] == 'on') {
      if (!isset($this->nm_new_label['numero_autorizacion_'])) {
          $this->nm_new_label['numero_autorizacion_'] = "Numero Autorizacion"; } ?>

    <TD class="scFormLabelOddMult css_numero_autorizacion__label" id="hidden_field_label_numero_autorizacion_" style="<?php echo $sStyleHidden_numero_autorizacion_; ?>" > <?php echo $this->nm_new_label['numero_autorizacion_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['id_portafolio_']) && $this->nmgp_cmp_hidden['id_portafolio_'] == 'off') { $sStyleHidden_id_portafolio_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['id_portafolio_']) || $this->nmgp_cmp_hidden['id_portafolio_'] == 'on') {
      if (!isset($this->nm_new_label['id_portafolio_'])) {
          $this->nm_new_label['id_portafolio_'] = "Servicio"; } ?>

    <TD class="scFormLabelOddMult css_id_portafolio__label" id="hidden_field_label_id_portafolio_" style="<?php echo $sStyleHidden_id_portafolio_; ?>" > <?php echo $this->nm_new_label['id_portafolio_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['modalidad_servicios_']) && $this->nmgp_cmp_hidden['modalidad_servicios_'] == 'off') { $sStyleHidden_modalidad_servicios_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['modalidad_servicios_']) || $this->nmgp_cmp_hidden['modalidad_servicios_'] == 'on') {
      if (!isset($this->nm_new_label['modalidad_servicios_'])) {
          $this->nm_new_label['modalidad_servicios_'] = "Modalidad Servicios"; } ?>

    <TD class="scFormLabelOddMult css_modalidad_servicios__label" id="hidden_field_label_modalidad_servicios_" style="<?php echo $sStyleHidden_modalidad_servicios_; ?>" > <?php echo $this->nm_new_label['modalidad_servicios_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['grupo_servicios_']) && $this->nmgp_cmp_hidden['grupo_servicios_'] == 'off') { $sStyleHidden_grupo_servicios_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['grupo_servicios_']) || $this->nmgp_cmp_hidden['grupo_servicios_'] == 'on') {
      if (!isset($this->nm_new_label['grupo_servicios_'])) {
          $this->nm_new_label['grupo_servicios_'] = "Grupo Servicios"; } ?>

    <TD class="scFormLabelOddMult css_grupo_servicios__label" id="hidden_field_label_grupo_servicios_" style="<?php echo $sStyleHidden_grupo_servicios_; ?>" > <?php echo $this->nm_new_label['grupo_servicios_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['codigo_servicios_']) && $this->nmgp_cmp_hidden['codigo_servicios_'] == 'off') { $sStyleHidden_codigo_servicios_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['codigo_servicios_']) || $this->nmgp_cmp_hidden['codigo_servicios_'] == 'on') {
      if (!isset($this->nm_new_label['codigo_servicios_'])) {
          $this->nm_new_label['codigo_servicios_'] = "Codigo Servicios"; } ?>

    <TD class="scFormLabelOddMult css_codigo_servicios__label" id="hidden_field_label_codigo_servicios_" style="<?php echo $sStyleHidden_codigo_servicios_; ?>" > <?php echo $this->nm_new_label['codigo_servicios_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['finalidad_consulta_']) && $this->nmgp_cmp_hidden['finalidad_consulta_'] == 'off') { $sStyleHidden_finalidad_consulta_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['finalidad_consulta_']) || $this->nmgp_cmp_hidden['finalidad_consulta_'] == 'on') {
      if (!isset($this->nm_new_label['finalidad_consulta_'])) {
          $this->nm_new_label['finalidad_consulta_'] = "Finalidad Consulta"; } ?>

    <TD class="scFormLabelOddMult css_finalidad_consulta__label" id="hidden_field_label_finalidad_consulta_" style="<?php echo $sStyleHidden_finalidad_consulta_; ?>" > <?php echo $this->nm_new_label['finalidad_consulta_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['causa_externa_']) && $this->nmgp_cmp_hidden['causa_externa_'] == 'off') { $sStyleHidden_causa_externa_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['causa_externa_']) || $this->nmgp_cmp_hidden['causa_externa_'] == 'on') {
      if (!isset($this->nm_new_label['causa_externa_'])) {
          $this->nm_new_label['causa_externa_'] = "Causa Externa"; } ?>

    <TD class="scFormLabelOddMult css_causa_externa__label" id="hidden_field_label_causa_externa_" style="<?php echo $sStyleHidden_causa_externa_; ?>" > <?php echo $this->nm_new_label['causa_externa_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['tipo_usuario_']) && $this->nmgp_cmp_hidden['tipo_usuario_'] == 'off') { $sStyleHidden_tipo_usuario_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['tipo_usuario_']) || $this->nmgp_cmp_hidden['tipo_usuario_'] == 'on') {
      if (!isset($this->nm_new_label['tipo_usuario_'])) {
          $this->nm_new_label['tipo_usuario_'] = "Tipo Usuario"; } ?>

    <TD class="scFormLabelOddMult css_tipo_usuario__label" id="hidden_field_label_tipo_usuario_" style="<?php echo $sStyleHidden_tipo_usuario_; ?>" > <?php echo $this->nm_new_label['tipo_usuario_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['cobertura_plan_beneficios_']) && $this->nmgp_cmp_hidden['cobertura_plan_beneficios_'] == 'off') { $sStyleHidden_cobertura_plan_beneficios_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['cobertura_plan_beneficios_']) || $this->nmgp_cmp_hidden['cobertura_plan_beneficios_'] == 'on') {
      if (!isset($this->nm_new_label['cobertura_plan_beneficios_'])) {
          $this->nm_new_label['cobertura_plan_beneficios_'] = "Cobertura Plan Beneficios"; } ?>

    <TD class="scFormLabelOddMult css_cobertura_plan_beneficios__label" id="hidden_field_label_cobertura_plan_beneficios_" style="<?php echo $sStyleHidden_cobertura_plan_beneficios_; ?>" > <?php echo $this->nm_new_label['cobertura_plan_beneficios_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['numero_contrato_']) && $this->nmgp_cmp_hidden['numero_contrato_'] == 'off') { $sStyleHidden_numero_contrato_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['numero_contrato_']) || $this->nmgp_cmp_hidden['numero_contrato_'] == 'on') {
      if (!isset($this->nm_new_label['numero_contrato_'])) {
          $this->nm_new_label['numero_contrato_'] = "Numero Contrato"; } ?>

    <TD class="scFormLabelOddMult css_numero_contrato__label" id="hidden_field_label_numero_contrato_" style="<?php echo $sStyleHidden_numero_contrato_; ?>" > <?php echo $this->nm_new_label['numero_contrato_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['numero_poliza_']) && $this->nmgp_cmp_hidden['numero_poliza_'] == 'off') { $sStyleHidden_numero_poliza_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['numero_poliza_']) || $this->nmgp_cmp_hidden['numero_poliza_'] == 'on') {
      if (!isset($this->nm_new_label['numero_poliza_'])) {
          $this->nm_new_label['numero_poliza_'] = "Numero Poliza"; } ?>

    <TD class="scFormLabelOddMult css_numero_poliza__label" id="hidden_field_label_numero_poliza_" style="<?php echo $sStyleHidden_numero_poliza_; ?>" > <?php echo $this->nm_new_label['numero_poliza_'] ?> </TD>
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
   $sc_hidden_no = 1; $sc_hidden_yes = 0;
   if ($Line_Add) 
   { 
       ob_start();
       $iStart = sizeof($this->form_vert_gs_form_auditoria_consultas);
       $guarda_nmgp_opcao = $this->nmgp_opcao;
       $guarda_form_vert_gs_form_auditoria_consultas = $this->form_vert_gs_form_auditoria_consultas;
       $this->nmgp_opcao = 'novo';
   } 
   if ($this->Embutida_form && empty($this->form_vert_gs_form_auditoria_consultas))
   {
       $sc_seq_vert = 0;
   }
   foreach ($this->form_vert_gs_form_auditoria_consultas as $sc_seq_vert => $sc_lixo)
   {
       $this->loadRecordState($sc_seq_vert);
       $this->id_consulta_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['id_consulta_'];
       $this->cita_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['cita_'];
       $this->consulta_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['consulta_'];
       $this->control_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['control_'];
       $this->departamento_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['departamento_'];
       $this->ciudad_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['ciudad_'];
       $this->nombre_ac_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['nombre_ac_'];
       $this->parentesco_ac_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['parentesco_ac_'];
       $this->responsable_ac_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['responsable_ac_'];
       $this->telefono_ac_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['telefono_ac_'];
       $this->codigo_consulta_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['codigo_consulta_'];
       $this->edad_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['edad_'];
       $this->motivo_consulta_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['motivo_consulta_'];
       $this->enf_actual_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['enf_actual_'];
       $this->origen_enfermedad_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['origen_enfermedad_'];
       $this->lab_tipo_consulta_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['lab_tipo_consulta_'];
       $this->lab_aptitud_especifica_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['lab_aptitud_especifica_'];
       $this->lab_empresa_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['lab_empresa_'];
       $this->lab_cargo_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['lab_cargo_'];
       $this->lab_paraclinicos_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['lab_paraclinicos_'];
       $this->temperatura_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['temperatura_'];
       $this->presion_sistolica_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['presion_sistolica_'];
       $this->presion_diastolica_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['presion_diastolica_'];
       $this->saturometria_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['saturometria_'];
       $this->frec_respiratoria_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['frec_respiratoria_'];
       $this->frec_cardiaca_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['frec_cardiaca_'];
       $this->talla_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['talla_'];
       $this->peso_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['peso_'];
       $this->imc_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['imc_'];
       $this->hallazgos_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['hallazgos_'];
       $this->sist_osteo_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['sist_osteo_'];
       $this->sist_neuro_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['sist_neuro_'];
       $this->sist_respiratorio_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['sist_respiratorio_'];
       $this->sist_gastro_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['sist_gastro_'];
       $this->sist_cardio_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['sist_cardio_'];
       $this->sist_endo_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['sist_endo_'];
       $this->sist_hema_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['sist_hema_'];
       $this->sist_renal_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['sist_renal_'];
       $this->sist_otros_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['sist_otros_'];
       $this->analisis_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['analisis_'];
       $this->recomendaciones_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['recomendaciones_'];
       $this->dias_incapacidad_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['dias_incapacidad_'];
       $this->fecha_incap_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['fecha_incap_'];
       $this->telemedicina_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['telemedicina_'];
       $this->estado_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['estado_'];
       $this->remision_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['remision_'];
       $this->np_inicio_curso_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['np_inicio_curso_'];
       $this->np_episodios_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['np_episodios_'];
       $this->np_factores_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['np_factores_'];
       $this->np_personalidad_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['np_personalidad_'];
       $this->np_filosofia_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['np_filosofia_'];
       $this->nombre_responsable_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['nombre_responsable_'];
       $this->tel_responsable_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['tel_responsable_'];
       $this->parentesco_resp_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['parentesco_resp_'];
       if (isset($this->Embutida_ronly) && $this->Embutida_ronly && !$Line_Add)
       {
           $this->nmgp_cmp_readonly['medico_'] = true;
           $this->nmgp_cmp_readonly['paciente_'] = true;
           $this->nmgp_cmp_readonly['convenio_'] = true;
           $this->nmgp_cmp_readonly['fecha_'] = true;
           $this->nmgp_cmp_readonly['numero_autorizacion_'] = true;
           $this->nmgp_cmp_readonly['id_portafolio_'] = true;
           $this->nmgp_cmp_readonly['modalidad_servicios_'] = true;
           $this->nmgp_cmp_readonly['grupo_servicios_'] = true;
           $this->nmgp_cmp_readonly['codigo_servicios_'] = true;
           $this->nmgp_cmp_readonly['finalidad_consulta_'] = true;
           $this->nmgp_cmp_readonly['causa_externa_'] = true;
           $this->nmgp_cmp_readonly['tipo_usuario_'] = true;
           $this->nmgp_cmp_readonly['cobertura_plan_beneficios_'] = true;
           $this->nmgp_cmp_readonly['numero_contrato_'] = true;
           $this->nmgp_cmp_readonly['numero_poliza_'] = true;
       }
       elseif ($Line_Add)
       {
           if (!isset($this->nmgp_cmp_readonly['medico_']) || $this->nmgp_cmp_readonly['medico_'] != "on") {$this->nmgp_cmp_readonly['medico_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['paciente_']) || $this->nmgp_cmp_readonly['paciente_'] != "on") {$this->nmgp_cmp_readonly['paciente_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['convenio_']) || $this->nmgp_cmp_readonly['convenio_'] != "on") {$this->nmgp_cmp_readonly['convenio_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['fecha_']) || $this->nmgp_cmp_readonly['fecha_'] != "on") {$this->nmgp_cmp_readonly['fecha_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['numero_autorizacion_']) || $this->nmgp_cmp_readonly['numero_autorizacion_'] != "on") {$this->nmgp_cmp_readonly['numero_autorizacion_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['id_portafolio_']) || $this->nmgp_cmp_readonly['id_portafolio_'] != "on") {$this->nmgp_cmp_readonly['id_portafolio_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['modalidad_servicios_']) || $this->nmgp_cmp_readonly['modalidad_servicios_'] != "on") {$this->nmgp_cmp_readonly['modalidad_servicios_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['grupo_servicios_']) || $this->nmgp_cmp_readonly['grupo_servicios_'] != "on") {$this->nmgp_cmp_readonly['grupo_servicios_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['codigo_servicios_']) || $this->nmgp_cmp_readonly['codigo_servicios_'] != "on") {$this->nmgp_cmp_readonly['codigo_servicios_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['finalidad_consulta_']) || $this->nmgp_cmp_readonly['finalidad_consulta_'] != "on") {$this->nmgp_cmp_readonly['finalidad_consulta_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['causa_externa_']) || $this->nmgp_cmp_readonly['causa_externa_'] != "on") {$this->nmgp_cmp_readonly['causa_externa_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['tipo_usuario_']) || $this->nmgp_cmp_readonly['tipo_usuario_'] != "on") {$this->nmgp_cmp_readonly['tipo_usuario_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['cobertura_plan_beneficios_']) || $this->nmgp_cmp_readonly['cobertura_plan_beneficios_'] != "on") {$this->nmgp_cmp_readonly['cobertura_plan_beneficios_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['numero_contrato_']) || $this->nmgp_cmp_readonly['numero_contrato_'] != "on") {$this->nmgp_cmp_readonly['numero_contrato_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['numero_poliza_']) || $this->nmgp_cmp_readonly['numero_poliza_'] != "on") {$this->nmgp_cmp_readonly['numero_poliza_'] = false;}
       }
            if (isset($this->form_vert_form_preenchimento[$sc_seq_vert])) {
              foreach ($this->form_vert_form_preenchimento[$sc_seq_vert] as $sCmpNome => $mCmpVal)
              {
                  eval("\$this->" . $sCmpNome . " = \$mCmpVal;");
              }
            }
        $this->medico_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['medico_']; 
       if (empty($this->medico_))
       {
           $this->medico_ = "";
       }
       $medico_ = $this->medico_; 
       $sStyleHidden_medico_ = '';
       if (isset($sCheckRead_medico_))
       {
           unset($sCheckRead_medico_);
       }
       if (isset($this->nmgp_cmp_readonly['medico_']))
       {
           $sCheckRead_medico_ = $this->nmgp_cmp_readonly['medico_'];
       }
       if (isset($this->nmgp_cmp_hidden['medico_']) && $this->nmgp_cmp_hidden['medico_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['medico_']);
           $sStyleHidden_medico_ = 'display: none;';
       }
       $bTestReadOnly_medico_ = true;
       $sStyleReadLab_medico_ = 'display: none;';
       $sStyleReadInp_medico_ = '';
       if (isset($this->nmgp_cmp_readonly['medico_']) && $this->nmgp_cmp_readonly['medico_'] == 'on')
       {
           $bTestReadOnly_medico_ = false;
           unset($this->nmgp_cmp_readonly['medico_']);
           $sStyleReadLab_medico_ = '';
           $sStyleReadInp_medico_ = 'display: none;';
       }
       $this->paciente_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['paciente_']; 
       if (empty($this->paciente_))
       {
           $this->paciente_ = "";
       }
       $paciente_ = $this->paciente_; 
       $sStyleHidden_paciente_ = '';
       if (isset($sCheckRead_paciente_))
       {
           unset($sCheckRead_paciente_);
       }
       if (isset($this->nmgp_cmp_readonly['paciente_']))
       {
           $sCheckRead_paciente_ = $this->nmgp_cmp_readonly['paciente_'];
       }
       if (isset($this->nmgp_cmp_hidden['paciente_']) && $this->nmgp_cmp_hidden['paciente_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['paciente_']);
           $sStyleHidden_paciente_ = 'display: none;';
       }
       $bTestReadOnly_paciente_ = true;
       $sStyleReadLab_paciente_ = 'display: none;';
       $sStyleReadInp_paciente_ = '';
       if (isset($this->nmgp_cmp_readonly['paciente_']) && $this->nmgp_cmp_readonly['paciente_'] == 'on')
       {
           $bTestReadOnly_paciente_ = false;
           unset($this->nmgp_cmp_readonly['paciente_']);
           $sStyleReadLab_paciente_ = '';
           $sStyleReadInp_paciente_ = 'display: none;';
       }
       $this->convenio_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['convenio_']; 
       $convenio_ = $this->convenio_; 
       $sStyleHidden_convenio_ = '';
       if (isset($sCheckRead_convenio_))
       {
           unset($sCheckRead_convenio_);
       }
       if (isset($this->nmgp_cmp_readonly['convenio_']))
       {
           $sCheckRead_convenio_ = $this->nmgp_cmp_readonly['convenio_'];
       }
       if (isset($this->nmgp_cmp_hidden['convenio_']) && $this->nmgp_cmp_hidden['convenio_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['convenio_']);
           $sStyleHidden_convenio_ = 'display: none;';
       }
       $bTestReadOnly_convenio_ = true;
       $sStyleReadLab_convenio_ = 'display: none;';
       $sStyleReadInp_convenio_ = '';
       if (isset($this->nmgp_cmp_readonly['convenio_']) && $this->nmgp_cmp_readonly['convenio_'] == 'on')
       {
           $bTestReadOnly_convenio_ = false;
           unset($this->nmgp_cmp_readonly['convenio_']);
           $sStyleReadLab_convenio_ = '';
           $sStyleReadInp_convenio_ = 'display: none;';
       }
       $this->fecha_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['fecha_'] . ' ' . $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['fecha__hora']; 
       $fecha_ = $this->fecha_; 
       $this->fecha__hora = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['fecha__hora']; 
       $fecha__hora = $this->fecha__hora; 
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
       $this->numero_autorizacion_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['numero_autorizacion_']; 
       $numero_autorizacion_ = $this->numero_autorizacion_; 
       $sStyleHidden_numero_autorizacion_ = '';
       if (isset($sCheckRead_numero_autorizacion_))
       {
           unset($sCheckRead_numero_autorizacion_);
       }
       if (isset($this->nmgp_cmp_readonly['numero_autorizacion_']))
       {
           $sCheckRead_numero_autorizacion_ = $this->nmgp_cmp_readonly['numero_autorizacion_'];
       }
       if (isset($this->nmgp_cmp_hidden['numero_autorizacion_']) && $this->nmgp_cmp_hidden['numero_autorizacion_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['numero_autorizacion_']);
           $sStyleHidden_numero_autorizacion_ = 'display: none;';
       }
       $bTestReadOnly_numero_autorizacion_ = true;
       $sStyleReadLab_numero_autorizacion_ = 'display: none;';
       $sStyleReadInp_numero_autorizacion_ = '';
       if (isset($this->nmgp_cmp_readonly['numero_autorizacion_']) && $this->nmgp_cmp_readonly['numero_autorizacion_'] == 'on')
       {
           $bTestReadOnly_numero_autorizacion_ = false;
           unset($this->nmgp_cmp_readonly['numero_autorizacion_']);
           $sStyleReadLab_numero_autorizacion_ = '';
           $sStyleReadInp_numero_autorizacion_ = 'display: none;';
       }
       $this->id_portafolio_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['id_portafolio_']; 
       $id_portafolio_ = $this->id_portafolio_; 
       $sStyleHidden_id_portafolio_ = '';
       if (isset($sCheckRead_id_portafolio_))
       {
           unset($sCheckRead_id_portafolio_);
       }
       if (isset($this->nmgp_cmp_readonly['id_portafolio_']))
       {
           $sCheckRead_id_portafolio_ = $this->nmgp_cmp_readonly['id_portafolio_'];
       }
       if (isset($this->nmgp_cmp_hidden['id_portafolio_']) && $this->nmgp_cmp_hidden['id_portafolio_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['id_portafolio_']);
           $sStyleHidden_id_portafolio_ = 'display: none;';
       }
       $bTestReadOnly_id_portafolio_ = true;
       $sStyleReadLab_id_portafolio_ = 'display: none;';
       $sStyleReadInp_id_portafolio_ = '';
       if (isset($this->nmgp_cmp_readonly['id_portafolio_']) && $this->nmgp_cmp_readonly['id_portafolio_'] == 'on')
       {
           $bTestReadOnly_id_portafolio_ = false;
           unset($this->nmgp_cmp_readonly['id_portafolio_']);
           $sStyleReadLab_id_portafolio_ = '';
           $sStyleReadInp_id_portafolio_ = 'display: none;';
       }
       $this->modalidad_servicios_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['modalidad_servicios_']; 
       $modalidad_servicios_ = $this->modalidad_servicios_; 
       $sStyleHidden_modalidad_servicios_ = '';
       if (isset($sCheckRead_modalidad_servicios_))
       {
           unset($sCheckRead_modalidad_servicios_);
       }
       if (isset($this->nmgp_cmp_readonly['modalidad_servicios_']))
       {
           $sCheckRead_modalidad_servicios_ = $this->nmgp_cmp_readonly['modalidad_servicios_'];
       }
       if (isset($this->nmgp_cmp_hidden['modalidad_servicios_']) && $this->nmgp_cmp_hidden['modalidad_servicios_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['modalidad_servicios_']);
           $sStyleHidden_modalidad_servicios_ = 'display: none;';
       }
       $bTestReadOnly_modalidad_servicios_ = true;
       $sStyleReadLab_modalidad_servicios_ = 'display: none;';
       $sStyleReadInp_modalidad_servicios_ = '';
       if (isset($this->nmgp_cmp_readonly['modalidad_servicios_']) && $this->nmgp_cmp_readonly['modalidad_servicios_'] == 'on')
       {
           $bTestReadOnly_modalidad_servicios_ = false;
           unset($this->nmgp_cmp_readonly['modalidad_servicios_']);
           $sStyleReadLab_modalidad_servicios_ = '';
           $sStyleReadInp_modalidad_servicios_ = 'display: none;';
       }
       $this->grupo_servicios_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['grupo_servicios_']; 
       $grupo_servicios_ = $this->grupo_servicios_; 
       $sStyleHidden_grupo_servicios_ = '';
       if (isset($sCheckRead_grupo_servicios_))
       {
           unset($sCheckRead_grupo_servicios_);
       }
       if (isset($this->nmgp_cmp_readonly['grupo_servicios_']))
       {
           $sCheckRead_grupo_servicios_ = $this->nmgp_cmp_readonly['grupo_servicios_'];
       }
       if (isset($this->nmgp_cmp_hidden['grupo_servicios_']) && $this->nmgp_cmp_hidden['grupo_servicios_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['grupo_servicios_']);
           $sStyleHidden_grupo_servicios_ = 'display: none;';
       }
       $bTestReadOnly_grupo_servicios_ = true;
       $sStyleReadLab_grupo_servicios_ = 'display: none;';
       $sStyleReadInp_grupo_servicios_ = '';
       if (isset($this->nmgp_cmp_readonly['grupo_servicios_']) && $this->nmgp_cmp_readonly['grupo_servicios_'] == 'on')
       {
           $bTestReadOnly_grupo_servicios_ = false;
           unset($this->nmgp_cmp_readonly['grupo_servicios_']);
           $sStyleReadLab_grupo_servicios_ = '';
           $sStyleReadInp_grupo_servicios_ = 'display: none;';
       }
       $this->codigo_servicios_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['codigo_servicios_']; 
       $codigo_servicios_ = $this->codigo_servicios_; 
       $sStyleHidden_codigo_servicios_ = '';
       if (isset($sCheckRead_codigo_servicios_))
       {
           unset($sCheckRead_codigo_servicios_);
       }
       if (isset($this->nmgp_cmp_readonly['codigo_servicios_']))
       {
           $sCheckRead_codigo_servicios_ = $this->nmgp_cmp_readonly['codigo_servicios_'];
       }
       if (isset($this->nmgp_cmp_hidden['codigo_servicios_']) && $this->nmgp_cmp_hidden['codigo_servicios_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['codigo_servicios_']);
           $sStyleHidden_codigo_servicios_ = 'display: none;';
       }
       $bTestReadOnly_codigo_servicios_ = true;
       $sStyleReadLab_codigo_servicios_ = 'display: none;';
       $sStyleReadInp_codigo_servicios_ = '';
       if (isset($this->nmgp_cmp_readonly['codigo_servicios_']) && $this->nmgp_cmp_readonly['codigo_servicios_'] == 'on')
       {
           $bTestReadOnly_codigo_servicios_ = false;
           unset($this->nmgp_cmp_readonly['codigo_servicios_']);
           $sStyleReadLab_codigo_servicios_ = '';
           $sStyleReadInp_codigo_servicios_ = 'display: none;';
       }
       $this->finalidad_consulta_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['finalidad_consulta_']; 
       $finalidad_consulta_ = $this->finalidad_consulta_; 
       $sStyleHidden_finalidad_consulta_ = '';
       if (isset($sCheckRead_finalidad_consulta_))
       {
           unset($sCheckRead_finalidad_consulta_);
       }
       if (isset($this->nmgp_cmp_readonly['finalidad_consulta_']))
       {
           $sCheckRead_finalidad_consulta_ = $this->nmgp_cmp_readonly['finalidad_consulta_'];
       }
       if (isset($this->nmgp_cmp_hidden['finalidad_consulta_']) && $this->nmgp_cmp_hidden['finalidad_consulta_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['finalidad_consulta_']);
           $sStyleHidden_finalidad_consulta_ = 'display: none;';
       }
       $bTestReadOnly_finalidad_consulta_ = true;
       $sStyleReadLab_finalidad_consulta_ = 'display: none;';
       $sStyleReadInp_finalidad_consulta_ = '';
       if (isset($this->nmgp_cmp_readonly['finalidad_consulta_']) && $this->nmgp_cmp_readonly['finalidad_consulta_'] == 'on')
       {
           $bTestReadOnly_finalidad_consulta_ = false;
           unset($this->nmgp_cmp_readonly['finalidad_consulta_']);
           $sStyleReadLab_finalidad_consulta_ = '';
           $sStyleReadInp_finalidad_consulta_ = 'display: none;';
       }
       $this->causa_externa_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['causa_externa_']; 
       $causa_externa_ = $this->causa_externa_; 
       $sStyleHidden_causa_externa_ = '';
       if (isset($sCheckRead_causa_externa_))
       {
           unset($sCheckRead_causa_externa_);
       }
       if (isset($this->nmgp_cmp_readonly['causa_externa_']))
       {
           $sCheckRead_causa_externa_ = $this->nmgp_cmp_readonly['causa_externa_'];
       }
       if (isset($this->nmgp_cmp_hidden['causa_externa_']) && $this->nmgp_cmp_hidden['causa_externa_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['causa_externa_']);
           $sStyleHidden_causa_externa_ = 'display: none;';
       }
       $bTestReadOnly_causa_externa_ = true;
       $sStyleReadLab_causa_externa_ = 'display: none;';
       $sStyleReadInp_causa_externa_ = '';
       if (isset($this->nmgp_cmp_readonly['causa_externa_']) && $this->nmgp_cmp_readonly['causa_externa_'] == 'on')
       {
           $bTestReadOnly_causa_externa_ = false;
           unset($this->nmgp_cmp_readonly['causa_externa_']);
           $sStyleReadLab_causa_externa_ = '';
           $sStyleReadInp_causa_externa_ = 'display: none;';
       }
       $this->tipo_usuario_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['tipo_usuario_']; 
       $tipo_usuario_ = $this->tipo_usuario_; 
       $sStyleHidden_tipo_usuario_ = '';
       if (isset($sCheckRead_tipo_usuario_))
       {
           unset($sCheckRead_tipo_usuario_);
       }
       if (isset($this->nmgp_cmp_readonly['tipo_usuario_']))
       {
           $sCheckRead_tipo_usuario_ = $this->nmgp_cmp_readonly['tipo_usuario_'];
       }
       if (isset($this->nmgp_cmp_hidden['tipo_usuario_']) && $this->nmgp_cmp_hidden['tipo_usuario_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['tipo_usuario_']);
           $sStyleHidden_tipo_usuario_ = 'display: none;';
       }
       $bTestReadOnly_tipo_usuario_ = true;
       $sStyleReadLab_tipo_usuario_ = 'display: none;';
       $sStyleReadInp_tipo_usuario_ = '';
       if (isset($this->nmgp_cmp_readonly['tipo_usuario_']) && $this->nmgp_cmp_readonly['tipo_usuario_'] == 'on')
       {
           $bTestReadOnly_tipo_usuario_ = false;
           unset($this->nmgp_cmp_readonly['tipo_usuario_']);
           $sStyleReadLab_tipo_usuario_ = '';
           $sStyleReadInp_tipo_usuario_ = 'display: none;';
       }
       $this->cobertura_plan_beneficios_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['cobertura_plan_beneficios_']; 
       $cobertura_plan_beneficios_ = $this->cobertura_plan_beneficios_; 
       $sStyleHidden_cobertura_plan_beneficios_ = '';
       if (isset($sCheckRead_cobertura_plan_beneficios_))
       {
           unset($sCheckRead_cobertura_plan_beneficios_);
       }
       if (isset($this->nmgp_cmp_readonly['cobertura_plan_beneficios_']))
       {
           $sCheckRead_cobertura_plan_beneficios_ = $this->nmgp_cmp_readonly['cobertura_plan_beneficios_'];
       }
       if (isset($this->nmgp_cmp_hidden['cobertura_plan_beneficios_']) && $this->nmgp_cmp_hidden['cobertura_plan_beneficios_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['cobertura_plan_beneficios_']);
           $sStyleHidden_cobertura_plan_beneficios_ = 'display: none;';
       }
       $bTestReadOnly_cobertura_plan_beneficios_ = true;
       $sStyleReadLab_cobertura_plan_beneficios_ = 'display: none;';
       $sStyleReadInp_cobertura_plan_beneficios_ = '';
       if (isset($this->nmgp_cmp_readonly['cobertura_plan_beneficios_']) && $this->nmgp_cmp_readonly['cobertura_plan_beneficios_'] == 'on')
       {
           $bTestReadOnly_cobertura_plan_beneficios_ = false;
           unset($this->nmgp_cmp_readonly['cobertura_plan_beneficios_']);
           $sStyleReadLab_cobertura_plan_beneficios_ = '';
           $sStyleReadInp_cobertura_plan_beneficios_ = 'display: none;';
       }
       $this->numero_contrato_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['numero_contrato_']; 
       $numero_contrato_ = $this->numero_contrato_; 
       $sStyleHidden_numero_contrato_ = '';
       if (isset($sCheckRead_numero_contrato_))
       {
           unset($sCheckRead_numero_contrato_);
       }
       if (isset($this->nmgp_cmp_readonly['numero_contrato_']))
       {
           $sCheckRead_numero_contrato_ = $this->nmgp_cmp_readonly['numero_contrato_'];
       }
       if (isset($this->nmgp_cmp_hidden['numero_contrato_']) && $this->nmgp_cmp_hidden['numero_contrato_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['numero_contrato_']);
           $sStyleHidden_numero_contrato_ = 'display: none;';
       }
       $bTestReadOnly_numero_contrato_ = true;
       $sStyleReadLab_numero_contrato_ = 'display: none;';
       $sStyleReadInp_numero_contrato_ = '';
       if (isset($this->nmgp_cmp_readonly['numero_contrato_']) && $this->nmgp_cmp_readonly['numero_contrato_'] == 'on')
       {
           $bTestReadOnly_numero_contrato_ = false;
           unset($this->nmgp_cmp_readonly['numero_contrato_']);
           $sStyleReadLab_numero_contrato_ = '';
           $sStyleReadInp_numero_contrato_ = 'display: none;';
       }
       $this->numero_poliza_ = $this->form_vert_gs_form_auditoria_consultas[$sc_seq_vert]['numero_poliza_']; 
       $numero_poliza_ = $this->numero_poliza_; 
       $sStyleHidden_numero_poliza_ = '';
       if (isset($sCheckRead_numero_poliza_))
       {
           unset($sCheckRead_numero_poliza_);
       }
       if (isset($this->nmgp_cmp_readonly['numero_poliza_']))
       {
           $sCheckRead_numero_poliza_ = $this->nmgp_cmp_readonly['numero_poliza_'];
       }
       if (isset($this->nmgp_cmp_hidden['numero_poliza_']) && $this->nmgp_cmp_hidden['numero_poliza_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['numero_poliza_']);
           $sStyleHidden_numero_poliza_ = 'display: none;';
       }
       $bTestReadOnly_numero_poliza_ = true;
       $sStyleReadLab_numero_poliza_ = 'display: none;';
       $sStyleReadInp_numero_poliza_ = '';
       if (isset($this->nmgp_cmp_readonly['numero_poliza_']) && $this->nmgp_cmp_readonly['numero_poliza_'] == 'on')
       {
           $bTestReadOnly_numero_poliza_ = false;
           unset($this->nmgp_cmp_readonly['numero_poliza_']);
           $sStyleReadLab_numero_poliza_ = '';
           $sStyleReadInp_numero_poliza_ = 'display: none;';
       }

       $nm_cor_fun_vert = (isset($nm_cor_fun_vert) && $nm_cor_fun_vert == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
       $nm_img_fun_cel  = (isset($nm_img_fun_cel)  && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);

       $sHideNewLine = '';
?>   
   <tr id="idVertRow<?php echo $sc_seq_vert; ?>"<?php echo $sHideNewLine; ?>>


   
    <TD class="scFormDataOddMult"  id="hidden_field_data_sc_seq<?php echo $sc_seq_vert; ?>" > <?php echo $sc_seq_vert; ?> </TD>
   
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
<?php echo nmButtonOutput($this->arr_buttons, "bmd_novo", "do_ajax_gs_form_auditoria_consultas_add_new_line(" . $sc_seq_vert . ")", "do_ajax_gs_form_auditoria_consultas_add_new_line(" . $sc_seq_vert . ")", "sc_new_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php }?>
<?php
  $Style_add_line = (!$Line_Add) ? "display: none" : "";
?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_cancelar", "do_ajax_gs_form_auditoria_consultas_cancel_insert(" . $sc_seq_vert . ")", "do_ajax_gs_form_auditoria_consultas_cancel_insert(" . $sc_seq_vert . ")", "sc_canceli_line_" . $sc_seq_vert . "", "", "", "" . $Style_add_line . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_cancelar", "do_ajax_gs_form_auditoria_consultas_cancel_update(" . $sc_seq_vert . ")", "do_ajax_gs_form_auditoria_consultas_cancel_update(" . $sc_seq_vert . ")", "sc_cancelu_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 </TD>
   <?php }?>
   <?php if (isset($this->nmgp_cmp_hidden['medico_']) && $this->nmgp_cmp_hidden['medico_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="medico_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($medico_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_medico__line" id="hidden_field_data_medico_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_medico_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_medico__line" style="vertical-align: top;padding: 0px"><span id="id_ajax_label_medico_<?php echo $sc_seq_vert; ?>"><?php echo $medico_?></span>
<input type="hidden" name="medico_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($medico_); ?>">
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_medico_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_medico_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['paciente_']) && $this->nmgp_cmp_hidden['paciente_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="paciente_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($paciente_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_paciente__line" id="hidden_field_data_paciente_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_paciente_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_paciente__line" style="vertical-align: top;padding: 0px"><span id="id_ajax_label_paciente_<?php echo $sc_seq_vert; ?>"><?php echo $paciente_?></span>
<input type="hidden" name="paciente_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($paciente_); ?>">
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_paciente_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_paciente_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['convenio_']) && $this->nmgp_cmp_hidden['convenio_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="convenio_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($convenio_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_convenio__line" id="hidden_field_data_convenio_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_convenio_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_convenio__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_convenio_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["convenio_"]) &&  $this->nmgp_cmp_readonly["convenio_"] == "on") { 

 ?>
<input type="hidden" name="convenio_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($convenio_) . "\">" . $convenio_ . ""; ?>
<?php } else { ?>

<?php
$aRecData['convenio_'] = $this->convenio_;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_convenio_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_convenio_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_convenio_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_convenio_'] = array(); 
    }

   $old_value_convenio_ = $this->convenio_;
   $old_value_fecha_ = $this->fecha_;
   $old_value_fecha__hora = $this->fecha__hora;
   $old_value_id_portafolio_ = $this->id_portafolio_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->convenio_ = $aRecData['convenio_'];
   $this->nm_clear_val("convenio_");
   $aRecData['convenio_'] = $this->convenio_;

   $unformatted_value_convenio_ = $this->convenio_;
   $unformatted_value_fecha_ = $this->fecha_;
   $unformatted_value_fecha__hora = $this->fecha__hora;
   $unformatted_value_id_portafolio_ = $this->id_portafolio_;

   $nm_comando = "SELECT id_cliente, razon_social FROM clientes WHERE (grupo_sanguineo_gs = 0) AND id_cliente = " . $aRecData['convenio_'] . " ORDER BY razon_social";

   $this->convenio_ = $old_value_convenio_;
   $this->fecha_ = $old_value_fecha_;
   $this->fecha__hora = $old_value_fecha__hora;
   $this->id_portafolio_ = $old_value_id_portafolio_;

   if ('' != $aRecData['convenio_'])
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_convenio_'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_convenio_])) ? $aLookup[0][$unformatted_value_convenio_] : $this->convenio_;
$convenio__look = (isset($aLookup[0][$unformatted_value_convenio_])) ? $aLookup[0][$unformatted_value_convenio_] : $this->convenio_;
?>
<span id="id_read_on_convenio_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-convenio_<?php echo $sc_seq_vert ?> css_convenio__line" style="<?php echo $sStyleReadLab_convenio_; ?>"><?php echo $this->form_format_readonly("convenio_", str_replace("<", "&lt;", $convenio__look)); ?></span><span id="id_read_off_convenio_<?php echo $sc_seq_vert ?>" class="css_read_off_convenio_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_convenio_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_convenio__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_convenio_<?php echo $sc_seq_vert ?>" type=text name="convenio_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($convenio_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['convenio_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['convenio_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['convenio_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['convenio_'] = $this->convenio_;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_convenio_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_convenio_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_convenio_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_convenio_'] = array(); 
    }

   $old_value_convenio_ = $this->convenio_;
   $old_value_fecha_ = $this->fecha_;
   $old_value_fecha__hora = $this->fecha__hora;
   $old_value_id_portafolio_ = $this->id_portafolio_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->convenio_ = $aRecData['convenio_'];
   $this->nm_clear_val("convenio_");
   $aRecData['convenio_'] = $this->convenio_;

   $unformatted_value_convenio_ = $this->convenio_;
   $unformatted_value_fecha_ = $this->fecha_;
   $unformatted_value_fecha__hora = $this->fecha__hora;
   $unformatted_value_id_portafolio_ = $this->id_portafolio_;

   $nm_comando = "SELECT id_cliente, razon_social FROM clientes WHERE (grupo_sanguineo_gs = 0) AND id_cliente = " . $aRecData['convenio_'] . " ORDER BY razon_social";

   $this->convenio_ = $old_value_convenio_;
   $this->fecha_ = $old_value_fecha_;
   $this->fecha__hora = $old_value_fecha__hora;
   $this->id_portafolio_ = $old_value_id_portafolio_;

   if ('' != $aRecData['convenio_'])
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_convenio_'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_convenio_])) ? $aLookup[0][$unformatted_value_convenio_] : '';
$convenio__look = (isset($aLookup[0][$unformatted_value_convenio_])) ? $aLookup[0][$unformatted_value_convenio_] : '';
?>
<select id="id_ac_convenio_<?php echo $sc_seq_vert; ?>" class="scFormObjectOddMult sc-ui-autocomp-convenio_ css_convenio__obj"><?php if ('' != $unformatted_value_convenio_) { ?><option value="<?php echo $unformatted_value_convenio_ ?>" selected><?php echo $sAutocompValue ?></option><?php } ?></select></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_convenio_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_convenio_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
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

   <?php if (isset($this->nmgp_cmp_hidden['numero_autorizacion_']) && $this->nmgp_cmp_hidden['numero_autorizacion_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="numero_autorizacion_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($numero_autorizacion_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_numero_autorizacion__line" id="hidden_field_data_numero_autorizacion_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_numero_autorizacion_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_numero_autorizacion__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_numero_autorizacion_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["numero_autorizacion_"]) &&  $this->nmgp_cmp_readonly["numero_autorizacion_"] == "on") { 

 ?>
<input type="hidden" name="numero_autorizacion_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($numero_autorizacion_) . "\">" . $numero_autorizacion_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_numero_autorizacion_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-numero_autorizacion_<?php echo $sc_seq_vert ?> css_numero_autorizacion__line" style="<?php echo $sStyleReadLab_numero_autorizacion_; ?>"><?php echo $this->form_format_readonly("numero_autorizacion_", $this->form_encode_input($this->numero_autorizacion_)); ?></span><span id="id_read_off_numero_autorizacion_<?php echo $sc_seq_vert ?>" class="css_read_off_numero_autorizacion_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_numero_autorizacion_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_numero_autorizacion__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_numero_autorizacion_<?php echo $sc_seq_vert ?>" type=text name="numero_autorizacion_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($numero_autorizacion_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_numero_autorizacion_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_numero_autorizacion_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['id_portafolio_']) && $this->nmgp_cmp_hidden['id_portafolio_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="id_portafolio_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($id_portafolio_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_id_portafolio__line" id="hidden_field_data_id_portafolio_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_id_portafolio_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_id_portafolio__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_id_portafolio_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["id_portafolio_"]) &&  $this->nmgp_cmp_readonly["id_portafolio_"] == "on") { 

 ?>
<input type="hidden" name="id_portafolio_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($id_portafolio_) . "\">" . $id_portafolio_ . ""; ?>
<?php } else { ?>

<?php
$aRecData['id_portafolio_'] = $this->id_portafolio_;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_id_portafolio_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_id_portafolio_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_id_portafolio_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_id_portafolio_'] = array(); 
    }

   $old_value_convenio_ = $this->convenio_;
   $old_value_fecha_ = $this->fecha_;
   $old_value_fecha__hora = $this->fecha__hora;
   $old_value_id_portafolio_ = $this->id_portafolio_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->id_portafolio_ = $aRecData['id_portafolio_'];
   $this->nm_clear_val("id_portafolio_");
   $aRecData['id_portafolio_'] = $this->id_portafolio_;

   $unformatted_value_convenio_ = $this->convenio_;
   $unformatted_value_fecha_ = $this->fecha_;
   $unformatted_value_fecha__hora = $this->fecha__hora;
   $unformatted_value_id_portafolio_ = $this->id_portafolio_;

   $nm_comando = "SELECT idarticulo, nombre FROM articulo WHERE idarticulo = " . $aRecData['id_portafolio_'] . " ORDER BY nombre";

   $this->convenio_ = $old_value_convenio_;
   $this->fecha_ = $old_value_fecha_;
   $this->fecha__hora = $old_value_fecha__hora;
   $this->id_portafolio_ = $old_value_id_portafolio_;

   if ('' != $aRecData['id_portafolio_'])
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_id_portafolio_'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_id_portafolio_])) ? $aLookup[0][$unformatted_value_id_portafolio_] : $this->id_portafolio_;
$id_portafolio__look = (isset($aLookup[0][$unformatted_value_id_portafolio_])) ? $aLookup[0][$unformatted_value_id_portafolio_] : $this->id_portafolio_;
?>
<span id="id_read_on_id_portafolio_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-id_portafolio_<?php echo $sc_seq_vert ?> css_id_portafolio__line" style="<?php echo $sStyleReadLab_id_portafolio_; ?>"><?php echo $this->form_format_readonly("id_portafolio_", str_replace("<", "&lt;", $id_portafolio__look)); ?></span><span id="id_read_off_id_portafolio_<?php echo $sc_seq_vert ?>" class="css_read_off_id_portafolio_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_id_portafolio_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_id_portafolio__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_id_portafolio_<?php echo $sc_seq_vert ?>" type=text name="id_portafolio_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($id_portafolio_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['id_portafolio_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['id_portafolio_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['id_portafolio_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['id_portafolio_'] = $this->id_portafolio_;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_id_portafolio_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_id_portafolio_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_id_portafolio_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_id_portafolio_'] = array(); 
    }

   $old_value_convenio_ = $this->convenio_;
   $old_value_fecha_ = $this->fecha_;
   $old_value_fecha__hora = $this->fecha__hora;
   $old_value_id_portafolio_ = $this->id_portafolio_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->id_portafolio_ = $aRecData['id_portafolio_'];
   $this->nm_clear_val("id_portafolio_");
   $aRecData['id_portafolio_'] = $this->id_portafolio_;

   $unformatted_value_convenio_ = $this->convenio_;
   $unformatted_value_fecha_ = $this->fecha_;
   $unformatted_value_fecha__hora = $this->fecha__hora;
   $unformatted_value_id_portafolio_ = $this->id_portafolio_;

   $nm_comando = "SELECT idarticulo, nombre FROM articulo WHERE idarticulo = " . $aRecData['id_portafolio_'] . " ORDER BY nombre";

   $this->convenio_ = $old_value_convenio_;
   $this->fecha_ = $old_value_fecha_;
   $this->fecha__hora = $old_value_fecha__hora;
   $this->id_portafolio_ = $old_value_id_portafolio_;

   if ('' != $aRecData['id_portafolio_'])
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_id_portafolio_'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_id_portafolio_])) ? $aLookup[0][$unformatted_value_id_portafolio_] : '';
$id_portafolio__look = (isset($aLookup[0][$unformatted_value_id_portafolio_])) ? $aLookup[0][$unformatted_value_id_portafolio_] : '';
?>
<select id="id_ac_id_portafolio_<?php echo $sc_seq_vert; ?>" class="scFormObjectOddMult sc-ui-autocomp-id_portafolio_ css_id_portafolio__obj"><?php if ('' != $unformatted_value_id_portafolio_) { ?><option value="<?php echo $unformatted_value_id_portafolio_ ?>" selected><?php echo $sAutocompValue ?></option><?php } ?></select></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_id_portafolio_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_id_portafolio_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['modalidad_servicios_']) && $this->nmgp_cmp_hidden['modalidad_servicios_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="modalidad_servicios_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($this->modalidad_servicios_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_modalidad_servicios__line" id="hidden_field_data_modalidad_servicios_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_modalidad_servicios_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_modalidad_servicios__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_modalidad_servicios_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["modalidad_servicios_"]) &&  $this->nmgp_cmp_readonly["modalidad_servicios_"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_modalidad_servicios_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_modalidad_servicios_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_modalidad_servicios_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_modalidad_servicios_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_modalidad_servicios_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_modalidad_servicios_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_modalidad_servicios_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_modalidad_servicios_'] = array(); 
    }

   $old_value_convenio_ = $this->convenio_;
   $old_value_fecha_ = $this->fecha_;
   $old_value_fecha__hora = $this->fecha__hora;
   $old_value_id_portafolio_ = $this->id_portafolio_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_convenio_ = $this->convenio_;
   $unformatted_value_fecha_ = $this->fecha_;
   $unformatted_value_fecha__hora = $this->fecha__hora;
   $unformatted_value_id_portafolio_ = $this->id_portafolio_;

   $nm_comando = "SELECT id_modalidad, modalidad  FROM gs_list_modalidad_servicio  ORDER BY modalidad";

   $this->convenio_ = $old_value_convenio_;
   $this->fecha_ = $old_value_fecha_;
   $this->fecha__hora = $old_value_fecha__hora;
   $this->id_portafolio_ = $old_value_id_portafolio_;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_modalidad_servicios_'][] = $rs->fields[0];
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
   $modalidad_servicios__look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->modalidad_servicios__1))
          {
              foreach ($this->modalidad_servicios__1 as $tmp_modalidad_servicios_)
              {
                  if (trim($tmp_modalidad_servicios_) === trim($cadaselect[1])) { $modalidad_servicios__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->modalidad_servicios_) === trim($cadaselect[1])) { $modalidad_servicios__look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="modalidad_servicios_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($modalidad_servicios_) . "\">" . $modalidad_servicios__look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_modalidad_servicios_();
   $x = 0 ; 
   $modalidad_servicios__look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->modalidad_servicios__1))
          {
              foreach ($this->modalidad_servicios__1 as $tmp_modalidad_servicios_)
              {
                  if (trim($tmp_modalidad_servicios_) === trim($cadaselect[1])) { $modalidad_servicios__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->modalidad_servicios_) === trim($cadaselect[1])) { $modalidad_servicios__look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($modalidad_servicios__look))
          {
              $modalidad_servicios__look = $this->modalidad_servicios_;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_modalidad_servicios_" . $sc_seq_vert . "\" class=\"css_modalidad_servicios__line\" style=\"" .  $sStyleReadLab_modalidad_servicios_ . "\">" . $this->form_format_readonly("modalidad_servicios_", $this->form_encode_input($modalidad_servicios__look)) . "</span><span id=\"id_read_off_modalidad_servicios_" . $sc_seq_vert . "\" class=\"css_read_off_modalidad_servicios_" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_modalidad_servicios_ . "\">";
   echo " <span id=\"idAjaxSelect_modalidad_servicios_" .  $sc_seq_vert . "\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOddMult css_modalidad_servicios__obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_modalidad_servicios_" . $sc_seq_vert . "\" name=\"modalidad_servicios_" . $sc_seq_vert . "\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_modalidad_servicios_'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->modalidad_servicios_) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->modalidad_servicios_)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_modalidad_servicios_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_modalidad_servicios_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['grupo_servicios_']) && $this->nmgp_cmp_hidden['grupo_servicios_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="grupo_servicios_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($this->grupo_servicios_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_grupo_servicios__line" id="hidden_field_data_grupo_servicios_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_grupo_servicios_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_grupo_servicios__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_grupo_servicios_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["grupo_servicios_"]) &&  $this->nmgp_cmp_readonly["grupo_servicios_"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_grupo_servicios_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_grupo_servicios_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_grupo_servicios_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_grupo_servicios_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_grupo_servicios_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_grupo_servicios_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_grupo_servicios_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_grupo_servicios_'] = array(); 
    }

   $old_value_convenio_ = $this->convenio_;
   $old_value_fecha_ = $this->fecha_;
   $old_value_fecha__hora = $this->fecha__hora;
   $old_value_id_portafolio_ = $this->id_portafolio_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_convenio_ = $this->convenio_;
   $unformatted_value_fecha_ = $this->fecha_;
   $unformatted_value_fecha__hora = $this->fecha__hora;
   $unformatted_value_id_portafolio_ = $this->id_portafolio_;

   $nm_comando = "SELECT id_grupo, grupo  FROM gs_list_grupo_servicios  ORDER BY grupo";

   $this->convenio_ = $old_value_convenio_;
   $this->fecha_ = $old_value_fecha_;
   $this->fecha__hora = $old_value_fecha__hora;
   $this->id_portafolio_ = $old_value_id_portafolio_;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_grupo_servicios_'][] = $rs->fields[0];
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
   $grupo_servicios__look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->grupo_servicios__1))
          {
              foreach ($this->grupo_servicios__1 as $tmp_grupo_servicios_)
              {
                  if (trim($tmp_grupo_servicios_) === trim($cadaselect[1])) { $grupo_servicios__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->grupo_servicios_) === trim($cadaselect[1])) { $grupo_servicios__look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="grupo_servicios_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($grupo_servicios_) . "\">" . $grupo_servicios__look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_grupo_servicios_();
   $x = 0 ; 
   $grupo_servicios__look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->grupo_servicios__1))
          {
              foreach ($this->grupo_servicios__1 as $tmp_grupo_servicios_)
              {
                  if (trim($tmp_grupo_servicios_) === trim($cadaselect[1])) { $grupo_servicios__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->grupo_servicios_) === trim($cadaselect[1])) { $grupo_servicios__look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($grupo_servicios__look))
          {
              $grupo_servicios__look = $this->grupo_servicios_;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_grupo_servicios_" . $sc_seq_vert . "\" class=\"css_grupo_servicios__line\" style=\"" .  $sStyleReadLab_grupo_servicios_ . "\">" . $this->form_format_readonly("grupo_servicios_", $this->form_encode_input($grupo_servicios__look)) . "</span><span id=\"id_read_off_grupo_servicios_" . $sc_seq_vert . "\" class=\"css_read_off_grupo_servicios_" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_grupo_servicios_ . "\">";
   echo " <span id=\"idAjaxSelect_grupo_servicios_" .  $sc_seq_vert . "\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOddMult css_grupo_servicios__obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_grupo_servicios_" . $sc_seq_vert . "\" name=\"grupo_servicios_" . $sc_seq_vert . "\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_grupo_servicios_'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->grupo_servicios_) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->grupo_servicios_)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_grupo_servicios_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_grupo_servicios_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['codigo_servicios_']) && $this->nmgp_cmp_hidden['codigo_servicios_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="codigo_servicios_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($this->codigo_servicios_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_codigo_servicios__line" id="hidden_field_data_codigo_servicios_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_codigo_servicios_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_codigo_servicios__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_codigo_servicios_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["codigo_servicios_"]) &&  $this->nmgp_cmp_readonly["codigo_servicios_"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_codigo_servicios_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_codigo_servicios_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_codigo_servicios_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_codigo_servicios_'] = array(); 
}
if ($this->grupo_servicios_ != "")
{ 
   $this->nm_clear_val("grupo_servicios_");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_codigo_servicios_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_codigo_servicios_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_codigo_servicios_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_codigo_servicios_'] = array(); 
    }

   $old_value_convenio_ = $this->convenio_;
   $old_value_fecha_ = $this->fecha_;
   $old_value_fecha__hora = $this->fecha__hora;
   $old_value_id_portafolio_ = $this->id_portafolio_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_convenio_ = $this->convenio_;
   $unformatted_value_fecha_ = $this->fecha_;
   $unformatted_value_fecha__hora = $this->fecha__hora;
   $unformatted_value_id_portafolio_ = $this->id_portafolio_;

   $nm_comando = "SELECT id_servicios, servicio FROM gs_list_servicios  WHERE grupo_servicios = '$this->grupo_servicios_' ORDER BY id_servicios";

   $this->convenio_ = $old_value_convenio_;
   $this->fecha_ = $old_value_fecha_;
   $this->fecha__hora = $old_value_fecha__hora;
   $this->id_portafolio_ = $old_value_id_portafolio_;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_codigo_servicios_'][] = $rs->fields[0];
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
   $codigo_servicios__look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->codigo_servicios__1))
          {
              foreach ($this->codigo_servicios__1 as $tmp_codigo_servicios_)
              {
                  if (trim($tmp_codigo_servicios_) === trim($cadaselect[1])) { $codigo_servicios__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->codigo_servicios_) === trim($cadaselect[1])) { $codigo_servicios__look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="codigo_servicios_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($codigo_servicios_) . "\">" . $codigo_servicios__look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_codigo_servicios_();
   $x = 0 ; 
   $codigo_servicios__look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->codigo_servicios__1))
          {
              foreach ($this->codigo_servicios__1 as $tmp_codigo_servicios_)
              {
                  if (trim($tmp_codigo_servicios_) === trim($cadaselect[1])) { $codigo_servicios__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->codigo_servicios_) === trim($cadaselect[1])) { $codigo_servicios__look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($codigo_servicios__look))
          {
              $codigo_servicios__look = $this->codigo_servicios_;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_codigo_servicios_" . $sc_seq_vert . "\" class=\"css_codigo_servicios__line\" style=\"" .  $sStyleReadLab_codigo_servicios_ . "\">" . $this->form_format_readonly("codigo_servicios_", $this->form_encode_input($codigo_servicios__look)) . "</span><span id=\"id_read_off_codigo_servicios_" . $sc_seq_vert . "\" class=\"css_read_off_codigo_servicios_" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_codigo_servicios_ . "\">";
   echo " <span id=\"idAjaxSelect_codigo_servicios_" .  $sc_seq_vert . "\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOddMult css_codigo_servicios__obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_codigo_servicios_" . $sc_seq_vert . "\" name=\"codigo_servicios_" . $sc_seq_vert . "\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_codigo_servicios_'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->codigo_servicios_) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->codigo_servicios_)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_codigo_servicios_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_codigo_servicios_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['finalidad_consulta_']) && $this->nmgp_cmp_hidden['finalidad_consulta_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="finalidad_consulta_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($this->finalidad_consulta_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_finalidad_consulta__line" id="hidden_field_data_finalidad_consulta_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_finalidad_consulta_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_finalidad_consulta__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_finalidad_consulta_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["finalidad_consulta_"]) &&  $this->nmgp_cmp_readonly["finalidad_consulta_"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_finalidad_consulta_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_finalidad_consulta_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_finalidad_consulta_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_finalidad_consulta_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_finalidad_consulta_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_finalidad_consulta_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_finalidad_consulta_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_finalidad_consulta_'] = array(); 
    }

   $old_value_convenio_ = $this->convenio_;
   $old_value_fecha_ = $this->fecha_;
   $old_value_fecha__hora = $this->fecha__hora;
   $old_value_id_portafolio_ = $this->id_portafolio_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_convenio_ = $this->convenio_;
   $unformatted_value_fecha_ = $this->fecha_;
   $unformatted_value_fecha__hora = $this->fecha__hora;
   $unformatted_value_id_portafolio_ = $this->id_portafolio_;

   $nm_comando = "SELECT id_finalidadconsulta, finalidad  FROM gs_list_finalidadconsulta  ORDER BY id_finalidadconsulta";

   $this->convenio_ = $old_value_convenio_;
   $this->fecha_ = $old_value_fecha_;
   $this->fecha__hora = $old_value_fecha__hora;
   $this->id_portafolio_ = $old_value_id_portafolio_;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_finalidad_consulta_'][] = $rs->fields[0];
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
   $finalidad_consulta__look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->finalidad_consulta__1))
          {
              foreach ($this->finalidad_consulta__1 as $tmp_finalidad_consulta_)
              {
                  if (trim($tmp_finalidad_consulta_) === trim($cadaselect[1])) { $finalidad_consulta__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->finalidad_consulta_) === trim($cadaselect[1])) { $finalidad_consulta__look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="finalidad_consulta_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($finalidad_consulta_) . "\">" . $finalidad_consulta__look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_finalidad_consulta_();
   $x = 0 ; 
   $finalidad_consulta__look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->finalidad_consulta__1))
          {
              foreach ($this->finalidad_consulta__1 as $tmp_finalidad_consulta_)
              {
                  if (trim($tmp_finalidad_consulta_) === trim($cadaselect[1])) { $finalidad_consulta__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->finalidad_consulta_) === trim($cadaselect[1])) { $finalidad_consulta__look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($finalidad_consulta__look))
          {
              $finalidad_consulta__look = $this->finalidad_consulta_;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_finalidad_consulta_" . $sc_seq_vert . "\" class=\"css_finalidad_consulta__line\" style=\"" .  $sStyleReadLab_finalidad_consulta_ . "\">" . $this->form_format_readonly("finalidad_consulta_", $this->form_encode_input($finalidad_consulta__look)) . "</span><span id=\"id_read_off_finalidad_consulta_" . $sc_seq_vert . "\" class=\"css_read_off_finalidad_consulta_" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_finalidad_consulta_ . "\">";
   echo " <span id=\"idAjaxSelect_finalidad_consulta_" .  $sc_seq_vert . "\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOddMult css_finalidad_consulta__obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_finalidad_consulta_" . $sc_seq_vert . "\" name=\"finalidad_consulta_" . $sc_seq_vert . "\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_finalidad_consulta_'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->finalidad_consulta_) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->finalidad_consulta_)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_finalidad_consulta_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_finalidad_consulta_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['causa_externa_']) && $this->nmgp_cmp_hidden['causa_externa_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="causa_externa_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($this->causa_externa_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_causa_externa__line" id="hidden_field_data_causa_externa_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_causa_externa_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_causa_externa__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_causa_externa_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["causa_externa_"]) &&  $this->nmgp_cmp_readonly["causa_externa_"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_causa_externa_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_causa_externa_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_causa_externa_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_causa_externa_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_causa_externa_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_causa_externa_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_causa_externa_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_causa_externa_'] = array(); 
    }

   $old_value_convenio_ = $this->convenio_;
   $old_value_fecha_ = $this->fecha_;
   $old_value_fecha__hora = $this->fecha__hora;
   $old_value_id_portafolio_ = $this->id_portafolio_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_convenio_ = $this->convenio_;
   $unformatted_value_fecha_ = $this->fecha_;
   $unformatted_value_fecha__hora = $this->fecha__hora;
   $unformatted_value_id_portafolio_ = $this->id_portafolio_;

   $nm_comando = "SELECT id_causaexternas, causa_externa  FROM gs_list_causaexterna  WHERE ver_2 = 1 ORDER BY causa_externa";

   $this->convenio_ = $old_value_convenio_;
   $this->fecha_ = $old_value_fecha_;
   $this->fecha__hora = $old_value_fecha__hora;
   $this->id_portafolio_ = $old_value_id_portafolio_;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_causa_externa_'][] = $rs->fields[0];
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
   $causa_externa__look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->causa_externa__1))
          {
              foreach ($this->causa_externa__1 as $tmp_causa_externa_)
              {
                  if (trim($tmp_causa_externa_) === trim($cadaselect[1])) { $causa_externa__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->causa_externa_) === trim($cadaselect[1])) { $causa_externa__look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="causa_externa_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($causa_externa_) . "\">" . $causa_externa__look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_causa_externa_();
   $x = 0 ; 
   $causa_externa__look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->causa_externa__1))
          {
              foreach ($this->causa_externa__1 as $tmp_causa_externa_)
              {
                  if (trim($tmp_causa_externa_) === trim($cadaselect[1])) { $causa_externa__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->causa_externa_) === trim($cadaselect[1])) { $causa_externa__look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($causa_externa__look))
          {
              $causa_externa__look = $this->causa_externa_;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_causa_externa_" . $sc_seq_vert . "\" class=\"css_causa_externa__line\" style=\"" .  $sStyleReadLab_causa_externa_ . "\">" . $this->form_format_readonly("causa_externa_", $this->form_encode_input($causa_externa__look)) . "</span><span id=\"id_read_off_causa_externa_" . $sc_seq_vert . "\" class=\"css_read_off_causa_externa_" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_causa_externa_ . "\">";
   echo " <span id=\"idAjaxSelect_causa_externa_" .  $sc_seq_vert . "\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOddMult css_causa_externa__obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_causa_externa_" . $sc_seq_vert . "\" name=\"causa_externa_" . $sc_seq_vert . "\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_causa_externa_'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->causa_externa_) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->causa_externa_)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_causa_externa_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_causa_externa_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['tipo_usuario_']) && $this->nmgp_cmp_hidden['tipo_usuario_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="tipo_usuario_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($this->tipo_usuario_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_tipo_usuario__line" id="hidden_field_data_tipo_usuario_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_tipo_usuario_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_tipo_usuario__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_tipo_usuario_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_usuario_"]) &&  $this->nmgp_cmp_readonly["tipo_usuario_"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_tipo_usuario_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_tipo_usuario_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_tipo_usuario_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_tipo_usuario_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_tipo_usuario_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_tipo_usuario_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_tipo_usuario_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_tipo_usuario_'] = array(); 
    }

   $old_value_convenio_ = $this->convenio_;
   $old_value_fecha_ = $this->fecha_;
   $old_value_fecha__hora = $this->fecha__hora;
   $old_value_id_portafolio_ = $this->id_portafolio_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_convenio_ = $this->convenio_;
   $unformatted_value_fecha_ = $this->fecha_;
   $unformatted_value_fecha__hora = $this->fecha__hora;
   $unformatted_value_id_portafolio_ = $this->id_portafolio_;

   $nm_comando = "SELECT id_ripstipous, tipo_usuario  FROM gs_list_tipo_usuario  ORDER BY codigo_fev";

   $this->convenio_ = $old_value_convenio_;
   $this->fecha_ = $old_value_fecha_;
   $this->fecha__hora = $old_value_fecha__hora;
   $this->id_portafolio_ = $old_value_id_portafolio_;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_tipo_usuario_'][] = $rs->fields[0];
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
   $tipo_usuario__look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tipo_usuario__1))
          {
              foreach ($this->tipo_usuario__1 as $tmp_tipo_usuario_)
              {
                  if (trim($tmp_tipo_usuario_) === trim($cadaselect[1])) { $tipo_usuario__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tipo_usuario_) === trim($cadaselect[1])) { $tipo_usuario__look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="tipo_usuario_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($tipo_usuario_) . "\">" . $tipo_usuario__look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_tipo_usuario_();
   $x = 0 ; 
   $tipo_usuario__look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tipo_usuario__1))
          {
              foreach ($this->tipo_usuario__1 as $tmp_tipo_usuario_)
              {
                  if (trim($tmp_tipo_usuario_) === trim($cadaselect[1])) { $tipo_usuario__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tipo_usuario_) === trim($cadaselect[1])) { $tipo_usuario__look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($tipo_usuario__look))
          {
              $tipo_usuario__look = $this->tipo_usuario_;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_tipo_usuario_" . $sc_seq_vert . "\" class=\"css_tipo_usuario__line\" style=\"" .  $sStyleReadLab_tipo_usuario_ . "\">" . $this->form_format_readonly("tipo_usuario_", $this->form_encode_input($tipo_usuario__look)) . "</span><span id=\"id_read_off_tipo_usuario_" . $sc_seq_vert . "\" class=\"css_read_off_tipo_usuario_" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_tipo_usuario_ . "\">";
   echo " <span id=\"idAjaxSelect_tipo_usuario_" .  $sc_seq_vert . "\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOddMult css_tipo_usuario__obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_tipo_usuario_" . $sc_seq_vert . "\" name=\"tipo_usuario_" . $sc_seq_vert . "\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_tipo_usuario_'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->tipo_usuario_) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->tipo_usuario_)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipo_usuario_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_usuario_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['cobertura_plan_beneficios_']) && $this->nmgp_cmp_hidden['cobertura_plan_beneficios_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="cobertura_plan_beneficios_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($this->cobertura_plan_beneficios_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_cobertura_plan_beneficios__line" id="hidden_field_data_cobertura_plan_beneficios_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_cobertura_plan_beneficios_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_cobertura_plan_beneficios__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_cobertura_plan_beneficios_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cobertura_plan_beneficios_"]) &&  $this->nmgp_cmp_readonly["cobertura_plan_beneficios_"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_cobertura_plan_beneficios_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_cobertura_plan_beneficios_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_cobertura_plan_beneficios_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_cobertura_plan_beneficios_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_cobertura_plan_beneficios_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_cobertura_plan_beneficios_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_cobertura_plan_beneficios_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_cobertura_plan_beneficios_'] = array(); 
    }

   $old_value_convenio_ = $this->convenio_;
   $old_value_fecha_ = $this->fecha_;
   $old_value_fecha__hora = $this->fecha__hora;
   $old_value_id_portafolio_ = $this->id_portafolio_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_convenio_ = $this->convenio_;
   $unformatted_value_fecha_ = $this->fecha_;
   $unformatted_value_fecha__hora = $this->fecha__hora;
   $unformatted_value_id_portafolio_ = $this->id_portafolio_;

   $nm_comando = "SELECT id_cobertura, cobertura  FROM gs_list_cobertura  ORDER BY id_cobertura";

   $this->convenio_ = $old_value_convenio_;
   $this->fecha_ = $old_value_fecha_;
   $this->fecha__hora = $old_value_fecha__hora;
   $this->id_portafolio_ = $old_value_id_portafolio_;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_cobertura_plan_beneficios_'][] = $rs->fields[0];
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
   $cobertura_plan_beneficios__look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->cobertura_plan_beneficios__1))
          {
              foreach ($this->cobertura_plan_beneficios__1 as $tmp_cobertura_plan_beneficios_)
              {
                  if (trim($tmp_cobertura_plan_beneficios_) === trim($cadaselect[1])) { $cobertura_plan_beneficios__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->cobertura_plan_beneficios_) === trim($cadaselect[1])) { $cobertura_plan_beneficios__look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="cobertura_plan_beneficios_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cobertura_plan_beneficios_) . "\">" . $cobertura_plan_beneficios__look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_cobertura_plan_beneficios_();
   $x = 0 ; 
   $cobertura_plan_beneficios__look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->cobertura_plan_beneficios__1))
          {
              foreach ($this->cobertura_plan_beneficios__1 as $tmp_cobertura_plan_beneficios_)
              {
                  if (trim($tmp_cobertura_plan_beneficios_) === trim($cadaselect[1])) { $cobertura_plan_beneficios__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->cobertura_plan_beneficios_) === trim($cadaselect[1])) { $cobertura_plan_beneficios__look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($cobertura_plan_beneficios__look))
          {
              $cobertura_plan_beneficios__look = $this->cobertura_plan_beneficios_;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_cobertura_plan_beneficios_" . $sc_seq_vert . "\" class=\"css_cobertura_plan_beneficios__line\" style=\"" .  $sStyleReadLab_cobertura_plan_beneficios_ . "\">" . $this->form_format_readonly("cobertura_plan_beneficios_", $this->form_encode_input($cobertura_plan_beneficios__look)) . "</span><span id=\"id_read_off_cobertura_plan_beneficios_" . $sc_seq_vert . "\" class=\"css_read_off_cobertura_plan_beneficios_" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_cobertura_plan_beneficios_ . "\">";
   echo " <span id=\"idAjaxSelect_cobertura_plan_beneficios_" .  $sc_seq_vert . "\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOddMult css_cobertura_plan_beneficios__obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_cobertura_plan_beneficios_" . $sc_seq_vert . "\" name=\"cobertura_plan_beneficios_" . $sc_seq_vert . "\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['Lookup_cobertura_plan_beneficios_'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->cobertura_plan_beneficios_) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->cobertura_plan_beneficios_)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cobertura_plan_beneficios_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cobertura_plan_beneficios_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['numero_contrato_']) && $this->nmgp_cmp_hidden['numero_contrato_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="numero_contrato_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($numero_contrato_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_numero_contrato__line" id="hidden_field_data_numero_contrato_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_numero_contrato_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_numero_contrato__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_numero_contrato_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["numero_contrato_"]) &&  $this->nmgp_cmp_readonly["numero_contrato_"] == "on") { 

 ?>
<input type="hidden" name="numero_contrato_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($numero_contrato_) . "\">" . $numero_contrato_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_numero_contrato_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-numero_contrato_<?php echo $sc_seq_vert ?> css_numero_contrato__line" style="<?php echo $sStyleReadLab_numero_contrato_; ?>"><?php echo $this->form_format_readonly("numero_contrato_", $this->form_encode_input($this->numero_contrato_)); ?></span><span id="id_read_off_numero_contrato_<?php echo $sc_seq_vert ?>" class="css_read_off_numero_contrato_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_numero_contrato_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_numero_contrato__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_numero_contrato_<?php echo $sc_seq_vert ?>" type=text name="numero_contrato_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($numero_contrato_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> maxlength=50 alt="{datatype: 'text', maxLength: 50, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_numero_contrato_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_numero_contrato_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['numero_poliza_']) && $this->nmgp_cmp_hidden['numero_poliza_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="numero_poliza_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($numero_poliza_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_numero_poliza__line" id="hidden_field_data_numero_poliza_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_numero_poliza_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_numero_poliza__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_numero_poliza_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["numero_poliza_"]) &&  $this->nmgp_cmp_readonly["numero_poliza_"] == "on") { 

 ?>
<input type="hidden" name="numero_poliza_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($numero_poliza_) . "\">" . $numero_poliza_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_numero_poliza_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-numero_poliza_<?php echo $sc_seq_vert ?> css_numero_poliza__line" style="<?php echo $sStyleReadLab_numero_poliza_; ?>"><?php echo $this->form_format_readonly("numero_poliza_", $this->form_encode_input($this->numero_poliza_)); ?></span><span id="id_read_off_numero_poliza_<?php echo $sc_seq_vert ?>" class="css_read_off_numero_poliza_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_numero_poliza_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_numero_poliza__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_numero_poliza_<?php echo $sc_seq_vert ?>" type=text name="numero_poliza_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($numero_poliza_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> maxlength=50 alt="{datatype: 'text', maxLength: 50, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_numero_poliza_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_numero_poliza_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





   </tr>
<?php   
        if (isset($sCheckRead_medico_))
       {
           $this->nmgp_cmp_readonly['medico_'] = $sCheckRead_medico_;
       }
       if ('display: none;' == $sStyleHidden_medico_)
       {
           $this->nmgp_cmp_hidden['medico_'] = 'off';
       }
       if (isset($sCheckRead_paciente_))
       {
           $this->nmgp_cmp_readonly['paciente_'] = $sCheckRead_paciente_;
       }
       if ('display: none;' == $sStyleHidden_paciente_)
       {
           $this->nmgp_cmp_hidden['paciente_'] = 'off';
       }
       if (isset($sCheckRead_convenio_))
       {
           $this->nmgp_cmp_readonly['convenio_'] = $sCheckRead_convenio_;
       }
       if ('display: none;' == $sStyleHidden_convenio_)
       {
           $this->nmgp_cmp_hidden['convenio_'] = 'off';
       }
       if (isset($sCheckRead_fecha_))
       {
           $this->nmgp_cmp_readonly['fecha_'] = $sCheckRead_fecha_;
       }
       if ('display: none;' == $sStyleHidden_fecha_)
       {
           $this->nmgp_cmp_hidden['fecha_'] = 'off';
       }
       if (isset($sCheckRead_numero_autorizacion_))
       {
           $this->nmgp_cmp_readonly['numero_autorizacion_'] = $sCheckRead_numero_autorizacion_;
       }
       if ('display: none;' == $sStyleHidden_numero_autorizacion_)
       {
           $this->nmgp_cmp_hidden['numero_autorizacion_'] = 'off';
       }
       if (isset($sCheckRead_id_portafolio_))
       {
           $this->nmgp_cmp_readonly['id_portafolio_'] = $sCheckRead_id_portafolio_;
       }
       if ('display: none;' == $sStyleHidden_id_portafolio_)
       {
           $this->nmgp_cmp_hidden['id_portafolio_'] = 'off';
       }
       if (isset($sCheckRead_modalidad_servicios_))
       {
           $this->nmgp_cmp_readonly['modalidad_servicios_'] = $sCheckRead_modalidad_servicios_;
       }
       if ('display: none;' == $sStyleHidden_modalidad_servicios_)
       {
           $this->nmgp_cmp_hidden['modalidad_servicios_'] = 'off';
       }
       if (isset($sCheckRead_grupo_servicios_))
       {
           $this->nmgp_cmp_readonly['grupo_servicios_'] = $sCheckRead_grupo_servicios_;
       }
       if ('display: none;' == $sStyleHidden_grupo_servicios_)
       {
           $this->nmgp_cmp_hidden['grupo_servicios_'] = 'off';
       }
       if (isset($sCheckRead_codigo_servicios_))
       {
           $this->nmgp_cmp_readonly['codigo_servicios_'] = $sCheckRead_codigo_servicios_;
       }
       if ('display: none;' == $sStyleHidden_codigo_servicios_)
       {
           $this->nmgp_cmp_hidden['codigo_servicios_'] = 'off';
       }
       if (isset($sCheckRead_finalidad_consulta_))
       {
           $this->nmgp_cmp_readonly['finalidad_consulta_'] = $sCheckRead_finalidad_consulta_;
       }
       if ('display: none;' == $sStyleHidden_finalidad_consulta_)
       {
           $this->nmgp_cmp_hidden['finalidad_consulta_'] = 'off';
       }
       if (isset($sCheckRead_causa_externa_))
       {
           $this->nmgp_cmp_readonly['causa_externa_'] = $sCheckRead_causa_externa_;
       }
       if ('display: none;' == $sStyleHidden_causa_externa_)
       {
           $this->nmgp_cmp_hidden['causa_externa_'] = 'off';
       }
       if (isset($sCheckRead_tipo_usuario_))
       {
           $this->nmgp_cmp_readonly['tipo_usuario_'] = $sCheckRead_tipo_usuario_;
       }
       if ('display: none;' == $sStyleHidden_tipo_usuario_)
       {
           $this->nmgp_cmp_hidden['tipo_usuario_'] = 'off';
       }
       if (isset($sCheckRead_cobertura_plan_beneficios_))
       {
           $this->nmgp_cmp_readonly['cobertura_plan_beneficios_'] = $sCheckRead_cobertura_plan_beneficios_;
       }
       if ('display: none;' == $sStyleHidden_cobertura_plan_beneficios_)
       {
           $this->nmgp_cmp_hidden['cobertura_plan_beneficios_'] = 'off';
       }
       if (isset($sCheckRead_numero_contrato_))
       {
           $this->nmgp_cmp_readonly['numero_contrato_'] = $sCheckRead_numero_contrato_;
       }
       if ('display: none;' == $sStyleHidden_numero_contrato_)
       {
           $this->nmgp_cmp_hidden['numero_contrato_'] = 'off';
       }
       if (isset($sCheckRead_numero_poliza_))
       {
           $this->nmgp_cmp_readonly['numero_poliza_'] = $sCheckRead_numero_poliza_;
       }
       if ('display: none;' == $sStyleHidden_numero_poliza_)
       {
           $this->nmgp_cmp_hidden['numero_poliza_'] = 'off';
       }

   }
   if ($Line_Add) 
   { 
       $this->New_Line = ob_get_contents();
       ob_end_clean();
       $this->nmgp_opcao = $guarda_nmgp_opcao;
       $this->form_vert_gs_form_auditoria_consultas = $guarda_form_vert_gs_form_auditoria_consultas;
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
 <div id="sc-id-fixedheaders-placeholder" style="display: none; position: fixed; top: 0; z-index: 500"></div>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['run_iframe'] != "R")
{
    $NM_btn = false;
      if ($opcao_botoes != "novo" && $this->nmgp_botoes['goto'] == "on")
      {
        $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "birpara", "scBtnFn_sys_GridPermiteSeq()", "scBtnFn_sys_GridPermiteSeq()", "brec_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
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
              $obj_sel = ($this->sc_max_reg == '25') ? " selected" : "";
?> 
           <option value="25" <?php echo $obj_sel ?>>25</option>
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
       <?php echo nmButtonOutput($this->arr_buttons, "binicio", "scBtnFn_sys_format_ini()", "scBtnFn_sys_format_ini()", "sc_b_ini_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-5", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && ('total' != $this->form_paginacao)) {
        $sCondStyle = ($this->nmgp_botoes['back'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bretorna", "scBtnFn_sys_format_ret()", "scBtnFn_sys_format_ret()", "sc_b_ret_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-6", "", "");?>
 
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
       <?php echo nmButtonOutput($this->arr_buttons, "bavanca", "scBtnFn_sys_format_ava()", "scBtnFn_sys_format_ava()", "sc_b_avc_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-7", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && ('total' != $this->form_paginacao)) {
        $sCondStyle = ($this->nmgp_botoes['last'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bfinal", "scBtnFn_sys_format_fim()", "scBtnFn_sys_format_fim()", "sc_b_fim_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-8", "", "");?>
 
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['run_iframe'] != "R")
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
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['run_iframe'] != "F") { if ('parcial' == $this->form_paginacao) {?><script>summary_atualiza(<?php echo ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['reg_start'] + 1). ", " . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['reg_qtd'] . ", " . ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['total'] + 1)?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['run_iframe'] != "F") { if ('total' == $this->form_paginacao) {?><script>summary_atualiza(1, <?php echo $this->sc_max_reg . ", " . $this->sc_max_reg?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['run_iframe'] != "F") { ?><script>navpage_atualiza('<?php echo $this->SC_nav_page ?>');</script><?php } ?>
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
if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['run_modal']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['run_modal'])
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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("gs_form_auditoria_consultas");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("gs_form_auditoria_consultas");
 parent.scAjaxDetailHeight("gs_form_auditoria_consultas", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("gs_form_auditoria_consultas", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("gs_form_auditoria_consultas", <?php echo $sTamanhoIframe; ?>);
 }
</script>
<?php
    }
}
?>
<?php
if (isset($this->NM_ajax_info['displayMsg']) && $this->NM_ajax_info['displayMsg'])
{
    $isToast   = isset($this->NM_ajax_info['displayMsgToast']) && $this->NM_ajax_info['displayMsgToast'] ? 'true' : 'false';
    $toastType = $isToast && isset($this->NM_ajax_info['displayMsgToastType']) ? $this->NM_ajax_info['displayMsgToastType'] : '';
?>
<script type="text/javascript">
_scAjaxShowMessage({title: scMsgDefTitle, message: "<?php echo $this->NM_ajax_info['displayMsgTxt']; ?>", isModal: false, timeout: sc_ajaxMsgTime, showButton: false, buttonLabel: "Ok", topPos: 0, leftPos: 0, width: 0, height: 0, redirUrl: "", redirTarget: "", redirParam: "", showClose: false, showBodyIcon: true, isToast: <?php echo $isToast ?>, toastPos: "", type: "<?php echo $toastType ?>"});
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
<script type='text/javascript'>
bLigEditLookupCall = <?php if ($this->lig_edit_lookup_call) { ?>true<?php } else { ?>false<?php } ?>;
function scLigEditLookupCall()
{
<?php
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['sc_modal'])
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
<?php
if ($this->nmgp_form_empty) {
?>
<script type="text/javascript">
scAjax_displayEmptyForm();
</script>
<?php
}
?>
<script type="text/javascript">
	function scBtnFn_sys_format_alt() {
		if ($("#sc_b_upd_t.sc-unique-btn-1").length && $("#sc_b_upd_t.sc-unique-btn-1").is(":visible")) {
			nm_atualiza ('alterar');
			 return;
		}
	}
	function scBtnFn_sys_format_hlp() {
		if ($("#sc_b_hlp_t").length && $("#sc_b_hlp_t").is(":visible")) {
			window.open('<?php echo $this->url_webhelp; ?>', '', 'resizable, scrollbars'); 
			 return;
		}
	}
	function scBtnFn_sys_format_sai() {
		if ($("#sc_b_sai_t.sc-unique-btn-2").length && $("#sc_b_sai_t.sc-unique-btn-2").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-3").length && $("#sc_b_sai_t.sc-unique-btn-3").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-4").length && $("#sc_b_sai_t.sc-unique-btn-4").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
	}
	function scBtnFn_sys_GridPermiteSeq() {
		if ($("#brec_b").length && $("#brec_b").is(":visible")) {
			nm_navpage(document.F1.nmgp_rec_b.value, 'P'); document.F1.nmgp_rec_b.value = '';
			 return;
		}
	}
	function scBtnFn_sys_format_ini() {
		if ($("#sc_b_ini_b.sc-unique-btn-5").length && $("#sc_b_ini_b.sc-unique-btn-5").is(":visible")) {
			nm_move ('inicio');
			 return;
		}
	}
	function scBtnFn_sys_format_ret() {
		if ($("#sc_b_ret_b.sc-unique-btn-6").length && $("#sc_b_ret_b.sc-unique-btn-6").is(":visible")) {
			nm_move ('retorna');
			 return;
		}
	}
	function scBtnFn_sys_format_ava() {
		if ($("#sc_b_avc_b.sc-unique-btn-7").length && $("#sc_b_avc_b.sc-unique-btn-7").is(":visible")) {
			nm_move ('avanca');
			 return;
		}
	}
	function scBtnFn_sys_format_fim() {
		if ($("#sc_b_fim_b.sc-unique-btn-8").length && $("#sc_b_fim_b.sc-unique-btn-8").is(":visible")) {
			nm_move ('final');
			 return;
		}
	}
</script>
<?php
$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_auditoria_consultas']['buttonStatus'] = $this->nmgp_botoes;
?>
<script type="text/javascript">
   function sc_session_redir(url_redir)
   {
       if (window.parent && window.parent.document != window.document && typeof window.parent.sc_session_redir === 'function')
       {
           window.parent.sc_session_redir(url_redir);
       }
       else
       {
           if (window.opener && typeof window.opener.sc_session_redir === 'function')
           {
               window.close();
               window.opener.sc_session_redir(url_redir);
           }
           else
           {
               window.location = url_redir;
           }
       }
   }
</script>
</body> 
</html> 
<?php 
 } 
} 
?> 
