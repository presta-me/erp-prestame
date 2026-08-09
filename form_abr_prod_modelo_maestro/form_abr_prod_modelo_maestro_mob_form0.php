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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmi_title'] . " componentes para modelos de puertas"); } else { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmu_title'] . "  componentes para modelos de puertas"); } ?></TITLE>
 <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
 <META http-equiv="Expires" content="Fri, Jan 01 1900 00:00:00 GMT"/>
 <META http-equiv="Last-Modified" content="<?php echo gmdate("D, d M Y H:i:s"); ?> GMT"/>
 <META http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate"/>
 <META http-equiv="Cache-Control" content="post-check=0, pre-check=0"/>
 <META http-equiv="Pragma" content="no-cache"/>
 <link rel="shortcut icon" href="../_lib/img/scriptcase__NM__ico__NM__favicon.ico">
<?php
header("X-XSS-Protection: 1; mode=block");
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
<input type="hidden" id="sc-mobile-lock" value='true' />
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/jquery/js/jquery-ui.js"></SCRIPT>
 <link rel="stylesheet" href="<?php echo $this->Ini->path_prod ?>/third/jquery/css/smoothness/jquery-ui.css" type="text/css" media="screen" />
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.iframe-transport.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.fileupload.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/jquery_plugin/malsup-blockui/jquery.blockUI.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/jquery_plugin/thickbox/thickbox-compressed.js"></SCRIPT>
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
<link rel="stylesheet" href="<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/select2/css/select2.min.css" type="text/css" />
<script type="text/javascript" src="<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/select2/js/select2.full.min.js"></script>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>scInput.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.scInput.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.scInput2.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.fieldSelection.js"></SCRIPT>
 <?php
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>form_abr_prod_modelo_maestro/form_abr_prod_modelo_maestro_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("form_abr_prod_modelo_maestro_mob_sajax_js.php");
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
     if (F_name == "articulo_id")
     {
        $('input[name="articulo_id_autocomp"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="articulo_id_autocomp"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="articulo_id_autocomp"]').removeClass("scFormInputDisabled");
        }
        $('input[id="articulo_id_autocomp_cap"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('#articulo_id_autocomp_cap').hide();
        }
        else {
            $('#articulo_id_autocomp_cap').show();
        }
     }
  }
 } // nm_field_disabled
<?php

include_once('form_abr_prod_modelo_maestro_mob_jquery.php');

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
<script type="text/javascript" src="../_lib/lib/js/hotkeys.inc.js"></script>
<script type="text/javascript" src="../_lib/lib/js/hotkeys_setup.js"></script>
<script type="text/javascript">
function process_hotkeys(hotkey)
{
    return false;
}

 var scQSInit = true;
 var scQSPos  = {};
 var Dyn_Ini  = true;
 $(function() {

  scJQElementsAdd('');

  scJQGeneralAdd();

  addAutocomplete(this);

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
   });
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
    if ("hidden_bloco_3" == block_id) {
      scAjaxDetailHeight("form_abr_prod_listado_cortina", "430");
      if (typeof $("#nmsc_iframe_liga_form_abr_prod_listado_cortina")[0].contentWindow.scQuickSearchInit === "function") {
        $("#nmsc_iframe_liga_form_abr_prod_listado_cortina")[0].contentWindow.scQuickSearchInit(false, '');
      }
    }
    if ("hidden_bloco_4" == block_id) {
      scAjaxDetailHeight("form_abr_prod_listado_bottom_bar", "430");
      if (typeof $("#nmsc_iframe_liga_form_abr_prod_listado_bottom_bar")[0].contentWindow.scQuickSearchInit === "function") {
        $("#nmsc_iframe_liga_form_abr_prod_listado_bottom_bar")[0].contentWindow.scQuickSearchInit(false, '');
      }
    }
    if ("hidden_bloco_5" == block_id) {
      scAjaxDetailHeight("form_abr_prod_listado_montajes", "430");
      if (typeof $("#nmsc_iframe_liga_form_abr_prod_listado_montajes")[0].contentWindow.scQuickSearchInit === "function") {
        $("#nmsc_iframe_liga_form_abr_prod_listado_montajes")[0].contentWindow.scQuickSearchInit(false, '');
      }
    }
    if ("hidden_bloco_6" == block_id) {
      scAjaxDetailHeight("form_abr_prod_listado_contrabalanceo", "430");
      if (typeof $("#nmsc_iframe_liga_form_abr_prod_listado_contrabalanceo")[0].contentWindow.scQuickSearchInit === "function") {
        $("#nmsc_iframe_liga_form_abr_prod_listado_contrabalanceo")[0].contentWindow.scQuickSearchInit(false, '');
      }
    }
    if ("hidden_bloco_7" == block_id) {
      scAjaxDetailHeight("form_abr_prod_listado_cilindro", "430");
      if (typeof $("#nmsc_iframe_liga_form_abr_prod_listado_cilindro")[0].contentWindow.scQuickSearchInit === "function") {
        $("#nmsc_iframe_liga_form_abr_prod_listado_cilindro")[0].contentWindow.scQuickSearchInit(false, '');
      }
    }
    if ("hidden_bloco_8" == block_id) {
      scAjaxDetailHeight("form_abr_prod_listado_platos_superiores", "430");
      if (typeof $("#nmsc_iframe_liga_form_abr_prod_listado_platos_superiores")[0].contentWindow.scQuickSearchInit === "function") {
        $("#nmsc_iframe_liga_form_abr_prod_listado_platos_superiores")[0].contentWindow.scQuickSearchInit(false, '');
      }
    }
    if ("hidden_bloco_9" == block_id) {
      scAjaxDetailHeight("form_abr_prod_listado_herrajes", "430");
      if (typeof $("#nmsc_iframe_liga_form_abr_prod_listado_herrajes")[0].contentWindow.scQuickSearchInit === "function") {
        $("#nmsc_iframe_liga_form_abr_prod_listado_herrajes")[0].contentWindow.scQuickSearchInit(false, '');
      }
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


  $(".sc-ui-autocomp-articulo_id", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "articulo_id" != sId ? sId.substr(11) : "";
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
   width: "854px",
   ajax: {
    url: "form_abr_prod_modelo_maestro_mob.php",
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
      nmgp_parms: "NM_ajax_opcao?#?autocomp_articulo_id",
      script_case_init: document.F2.script_case_init.value
     }
     return query;
    }
   }
  }).on("change", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("change");
  }).on("select2:open", function(e) {
   var sId = $(this).attr("id").substr(6), sRow = "articulo_id" != sId ? sId.substr(11) : "";
   sc_form_abr_prod_modelo_maestro_mob_articulo_id_onfocus("id_sc_field_" + sId, sRow);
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
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['recarga'];
}
?>
<body class="scFormPage" style="<?php echo $str_iframe_body; ?>">
<?php

if (isset($_SESSION['scriptcase']['form_abr_prod_modelo_maestro']['error_buffer']) && '' != $_SESSION['scriptcase']['form_abr_prod_modelo_maestro']['error_buffer'])
{
    echo $_SESSION['scriptcase']['form_abr_prod_modelo_maestro']['error_buffer'];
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
 include_once("form_abr_prod_modelo_maestro_mob_js0.php");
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
               action="form_abr_prod_modelo_maestro_mob.php" 
               target="_self">
<input type="hidden" name="nmgp_url_saida" value="">
<?php
if ('novo' == $this->nmgp_opcao || 'incluir' == $this->nmgp_opcao)
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['insert_validation'] = md5(time() . rand(1, 99999));
?>
<input type="hidden" name="nmgp_ins_valid" value="<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['insert_validation']; ?>">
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
<input type="hidden" name="id" value="<?php  echo $this->form_encode_input($this->id) ?>">
<input type="hidden" name="_sc_force_mobile" id="sc-id-mobile-control" value="" />
<?php
$_SESSION['scriptcase']['error_span_title']['form_abr_prod_modelo_maestro_mob'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['form_abr_prod_modelo_maestro_mob'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
<table id="main_table_form"  align="center" cellpadding=0 cellspacing=0  width="70%">
 <tr>
  <td>
  <div class="scFormBorder">
   <table width='100%' cellspacing=0 cellpadding=0>
<?php
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['dashboard_info']['maximized']))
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
        	<td id="lin1_col1" class="scFormHeaderFont"><span><?php if ($this->nmgp_opcao == "novo") { echo "" . $this->Ini->Nm_lang['lang_othr_frmi_title'] . " componentes para modelos de puertas"; } else { echo "" . $this->Ini->Nm_lang['lang_othr_frmu_title'] . "  componentes para modelos de puertas"; } ?></span></td>
            <td id="lin1_col2" class="scFormHeaderFont"><span><?php echo "" . $_SESSION['var_msj'] . "" ?></span></td>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['run_iframe'] != "R")
{
    $NM_btn = false;
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['duplicar'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "duplicar", "scBtnFn_duplicar()", "scBtnFn_duplicar()", "sc_duplicar_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
?> 
     </td> 
     <td nowrap align="center" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['new'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bnovo", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_new_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-8", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!$this->Embutida_call || $this->sc_evento == "novo" || $this->sc_evento == "insert" || $this->sc_evento == "incluir")) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bincluir", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_ins_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-9", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['update'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "balterar", "scBtnFn_sys_format_alt()", "scBtnFn_sys_format_alt()", "sc_b_upd_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-10", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['delete'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bexcluir", "scBtnFn_sys_format_exc()", "scBtnFn_sys_format_exc()", "sc_b_del_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-11", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['copy'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bcopy", "scBtnFn_sys_format_copy()", "scBtnFn_sys_format_copy()", "sc_b_clone_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-12", "", "");?>
 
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
    if ((!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-13", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ((!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-14", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ((!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-15", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['empty_filter'] = true;
       }
  }
?>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_0"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_0" class="scFormTable" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['articulo_id']))
    {
        $this->nm_new_label['articulo_id'] = "Modelo de artículo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $articulo_id = $this->articulo_id;
   $sStyleHidden_articulo_id = '';
   if (isset($this->nmgp_cmp_hidden['articulo_id']) && $this->nmgp_cmp_hidden['articulo_id'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['articulo_id']);
       $sStyleHidden_articulo_id = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_articulo_id = 'display: none;';
   $sStyleReadInp_articulo_id = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['articulo_id']) && $this->nmgp_cmp_readonly['articulo_id'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['articulo_id']);
       $sStyleReadLab_articulo_id = '';
       $sStyleReadInp_articulo_id = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['articulo_id']) && $this->nmgp_cmp_hidden['articulo_id'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="articulo_id" value="<?php echo $this->form_encode_input($articulo_id) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_articulo_id_line" id="hidden_field_data_articulo_id" style="<?php echo $sStyleHidden_articulo_id; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_articulo_id_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_articulo_id_label"><span id="id_label_articulo_id"><?php echo $this->nm_new_label['articulo_id']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['php_cmp_required']['articulo_id']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['php_cmp_required']['articulo_id'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["articulo_id"]) &&  $this->nmgp_cmp_readonly["articulo_id"] == "on") { 

 ?>
<input type="hidden" name="articulo_id" value="<?php echo $this->form_encode_input($articulo_id) . "\">" . $articulo_id . ""; ?>
<?php } else { ?>

<?php
$aRecData['articulo_id'] = $this->articulo_id;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['Lookup_articulo_id']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['Lookup_articulo_id'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['Lookup_articulo_id']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['Lookup_articulo_id'] = array(); 
    }

   $old_value_ancho_desde = $this->ancho_desde;
   $old_value_ancho_hasta = $this->ancho_hasta;
   $old_value_alto_desde = $this->alto_desde;
   $old_value_alto_hasta = $this->alto_hasta;
   $this->nm_tira_formatacao();


   $unformatted_value_ancho_desde = $this->ancho_desde;
   $unformatted_value_ancho_hasta = $this->ancho_hasta;
   $unformatted_value_alto_desde = $this->alto_desde;
   $unformatted_value_alto_hasta = $this->alto_hasta;

   $nm_comando = "select idarticulo, nomb from (SELECT idarticulo, CONCAT(COALESCE((SELECT nombre FROM modelos where id_modelos = modelo), 'SIN MODELO'), ' - ', nombre) AS nomb FROM articulo ORDER BY referencia_anter, ' - ', nombre) nm_sel_esp  WHERE idarticulo = " . substr($this->Db->qstr($this->articulo_id), 1, -1) . "";

   $this->ancho_desde = $old_value_ancho_desde;
   $this->ancho_hasta = $old_value_ancho_hasta;
   $this->alto_desde = $old_value_alto_desde;
   $this->alto_hasta = $old_value_alto_hasta;

   if ('' != $this->articulo_id)
   {
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array($rs->fields[0] => $rs->fields[1]);
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['Lookup_articulo_id'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$this->articulo_id])) ? $aLookup[0][$this->articulo_id] : $this->articulo_id;
$articulo_id_look = (isset($aLookup[0][$this->articulo_id])) ? $aLookup[0][$this->articulo_id] : $this->articulo_id;
?>
<span id="id_read_on_articulo_id" class="sc-ui-readonly-articulo_id css_articulo_id_line" style="<?php echo $sStyleReadLab_articulo_id; ?>"><?php echo str_replace("<", "&lt;", $articulo_id_look); ?></span><span id="id_read_off_articulo_id" style="white-space: nowrap;<?php echo $sStyleReadInp_articulo_id; ?>">
 <input class="sc-js-input scFormObjectOdd css_articulo_id_obj" style="display: none;" id="id_sc_field_articulo_id" type=text name="articulo_id" value="<?php echo $this->form_encode_input($articulo_id) ?>"
 size=11 maxlength=11 style="display: none" alt="{datatype: 'text', maxLength: 11, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['articulo_id'] = $this->articulo_id;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['Lookup_articulo_id']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['Lookup_articulo_id'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['Lookup_articulo_id']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['Lookup_articulo_id'] = array(); 
    }

   $old_value_ancho_desde = $this->ancho_desde;
   $old_value_ancho_hasta = $this->ancho_hasta;
   $old_value_alto_desde = $this->alto_desde;
   $old_value_alto_hasta = $this->alto_hasta;
   $this->nm_tira_formatacao();


   $unformatted_value_ancho_desde = $this->ancho_desde;
   $unformatted_value_ancho_hasta = $this->ancho_hasta;
   $unformatted_value_alto_desde = $this->alto_desde;
   $unformatted_value_alto_hasta = $this->alto_hasta;

   $nm_comando = "select idarticulo, nomb from (SELECT idarticulo, CONCAT(COALESCE((SELECT nombre FROM modelos where id_modelos = modelo), 'SIN MODELO'), ' - ', nombre) AS nomb FROM articulo ORDER BY referencia_anter, ' - ', nombre) nm_sel_esp  WHERE idarticulo = " . substr($this->Db->qstr($this->articulo_id), 1, -1) . "";

   $this->ancho_desde = $old_value_ancho_desde;
   $this->ancho_hasta = $old_value_ancho_hasta;
   $this->alto_desde = $old_value_alto_desde;
   $this->alto_hasta = $old_value_alto_hasta;

   if ('' != $this->articulo_id)
   {
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array($rs->fields[0] => $rs->fields[1]);
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['Lookup_articulo_id'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$this->articulo_id])) ? $aLookup[0][$this->articulo_id] : '';
$articulo_id_look = (isset($aLookup[0][$this->articulo_id])) ? $aLookup[0][$this->articulo_id] : '';
?>
<select id="id_ac_articulo_id" class="scFormObjectOdd sc-ui-autocomp-articulo_id css_articulo_id_obj"><?php if ('' != $this->articulo_id) { ?><option value="<?php echo $this->articulo_id ?>" selected><?php echo $sAutocompValue ?></option><?php } ?></select></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_articulo_id_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_articulo_id_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_articulo_id_dumb = ('' == $sStyleHidden_articulo_id) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_articulo_id_dumb" style="<?php echo $sStyleHidden_articulo_id_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_1"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_1"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_1" class="scFormTable" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock" style="text-align: center">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="center" valign="" class="scFormBlockFont" style="color: #FFFFFF">ANCHO (mm)</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ancho_desde']))
    {
        $this->nm_new_label['ancho_desde'] = "Desde";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ancho_desde = $this->ancho_desde;
   $sStyleHidden_ancho_desde = '';
   if (isset($this->nmgp_cmp_hidden['ancho_desde']) && $this->nmgp_cmp_hidden['ancho_desde'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ancho_desde']);
       $sStyleHidden_ancho_desde = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ancho_desde = 'display: none;';
   $sStyleReadInp_ancho_desde = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ancho_desde']) && $this->nmgp_cmp_readonly['ancho_desde'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ancho_desde']);
       $sStyleReadLab_ancho_desde = '';
       $sStyleReadInp_ancho_desde = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ancho_desde']) && $this->nmgp_cmp_hidden['ancho_desde'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ancho_desde" value="<?php echo $this->form_encode_input($ancho_desde) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ancho_desde_line" id="hidden_field_data_ancho_desde" style="<?php echo $sStyleHidden_ancho_desde; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ancho_desde_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ancho_desde_label"><span id="id_label_ancho_desde"><?php echo $this->nm_new_label['ancho_desde']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['php_cmp_required']['ancho_desde']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['php_cmp_required']['ancho_desde'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ancho_desde"]) &&  $this->nmgp_cmp_readonly["ancho_desde"] == "on") { 

 ?>
<input type="hidden" name="ancho_desde" value="<?php echo $this->form_encode_input($ancho_desde) . "\">" . $ancho_desde . ""; ?>
<?php } else { ?>
<span id="id_read_on_ancho_desde" class="sc-ui-readonly-ancho_desde css_ancho_desde_line" style="<?php echo $sStyleReadLab_ancho_desde; ?>"><?php echo $this->form_encode_input($this->ancho_desde); ?></span><span id="id_read_off_ancho_desde" style="white-space: nowrap;<?php echo $sStyleReadInp_ancho_desde; ?>">
 <input class="sc-js-input scFormObjectOdd css_ancho_desde_obj" style="" id="id_sc_field_ancho_desde" type=text name="ancho_desde" value="<?php echo $this->form_encode_input($ancho_desde) ?>"
 size=11 alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['ancho_desde']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['ancho_desde']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['ancho_desde']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ancho_desde_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ancho_desde_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ancho_hasta']))
    {
        $this->nm_new_label['ancho_hasta'] = "Hasta";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ancho_hasta = $this->ancho_hasta;
   $sStyleHidden_ancho_hasta = '';
   if (isset($this->nmgp_cmp_hidden['ancho_hasta']) && $this->nmgp_cmp_hidden['ancho_hasta'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ancho_hasta']);
       $sStyleHidden_ancho_hasta = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ancho_hasta = 'display: none;';
   $sStyleReadInp_ancho_hasta = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ancho_hasta']) && $this->nmgp_cmp_readonly['ancho_hasta'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ancho_hasta']);
       $sStyleReadLab_ancho_hasta = '';
       $sStyleReadInp_ancho_hasta = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ancho_hasta']) && $this->nmgp_cmp_hidden['ancho_hasta'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ancho_hasta" value="<?php echo $this->form_encode_input($ancho_hasta) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ancho_hasta_line" id="hidden_field_data_ancho_hasta" style="<?php echo $sStyleHidden_ancho_hasta; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ancho_hasta_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ancho_hasta_label"><span id="id_label_ancho_hasta"><?php echo $this->nm_new_label['ancho_hasta']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['php_cmp_required']['ancho_hasta']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['php_cmp_required']['ancho_hasta'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ancho_hasta"]) &&  $this->nmgp_cmp_readonly["ancho_hasta"] == "on") { 

 ?>
<input type="hidden" name="ancho_hasta" value="<?php echo $this->form_encode_input($ancho_hasta) . "\">" . $ancho_hasta . ""; ?>
<?php } else { ?>
<span id="id_read_on_ancho_hasta" class="sc-ui-readonly-ancho_hasta css_ancho_hasta_line" style="<?php echo $sStyleReadLab_ancho_hasta; ?>"><?php echo $this->form_encode_input($this->ancho_hasta); ?></span><span id="id_read_off_ancho_hasta" style="white-space: nowrap;<?php echo $sStyleReadInp_ancho_hasta; ?>">
 <input class="sc-js-input scFormObjectOdd css_ancho_hasta_obj" style="" id="id_sc_field_ancho_hasta" type=text name="ancho_hasta" value="<?php echo $this->form_encode_input($ancho_hasta) ?>"
 size=11 alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['ancho_hasta']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['ancho_hasta']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['ancho_hasta']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ancho_hasta_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ancho_hasta_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_ancho_hasta_dumb = ('' == $sStyleHidden_ancho_hasta) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_ancho_hasta_dumb" style="<?php echo $sStyleHidden_ancho_hasta_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_2"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_2"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_2" class="scFormTable" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock" style="text-align: center">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="center" valign="" class="scFormBlockFont" style="color: #FFFFFF">ALTO (mm)</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['alto_desde']))
    {
        $this->nm_new_label['alto_desde'] = "Desde";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $alto_desde = $this->alto_desde;
   $sStyleHidden_alto_desde = '';
   if (isset($this->nmgp_cmp_hidden['alto_desde']) && $this->nmgp_cmp_hidden['alto_desde'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['alto_desde']);
       $sStyleHidden_alto_desde = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_alto_desde = 'display: none;';
   $sStyleReadInp_alto_desde = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['alto_desde']) && $this->nmgp_cmp_readonly['alto_desde'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['alto_desde']);
       $sStyleReadLab_alto_desde = '';
       $sStyleReadInp_alto_desde = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['alto_desde']) && $this->nmgp_cmp_hidden['alto_desde'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="alto_desde" value="<?php echo $this->form_encode_input($alto_desde) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_alto_desde_line" id="hidden_field_data_alto_desde" style="<?php echo $sStyleHidden_alto_desde; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_alto_desde_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_alto_desde_label"><span id="id_label_alto_desde"><?php echo $this->nm_new_label['alto_desde']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['php_cmp_required']['alto_desde']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['php_cmp_required']['alto_desde'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["alto_desde"]) &&  $this->nmgp_cmp_readonly["alto_desde"] == "on") { 

 ?>
<input type="hidden" name="alto_desde" value="<?php echo $this->form_encode_input($alto_desde) . "\">" . $alto_desde . ""; ?>
<?php } else { ?>
<span id="id_read_on_alto_desde" class="sc-ui-readonly-alto_desde css_alto_desde_line" style="<?php echo $sStyleReadLab_alto_desde; ?>"><?php echo $this->form_encode_input($this->alto_desde); ?></span><span id="id_read_off_alto_desde" style="white-space: nowrap;<?php echo $sStyleReadInp_alto_desde; ?>">
 <input class="sc-js-input scFormObjectOdd css_alto_desde_obj" style="" id="id_sc_field_alto_desde" type=text name="alto_desde" value="<?php echo $this->form_encode_input($alto_desde) ?>"
 size=11 alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['alto_desde']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['alto_desde']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['alto_desde']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_alto_desde_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_alto_desde_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['alto_hasta']))
    {
        $this->nm_new_label['alto_hasta'] = "Hasta";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $alto_hasta = $this->alto_hasta;
   $sStyleHidden_alto_hasta = '';
   if (isset($this->nmgp_cmp_hidden['alto_hasta']) && $this->nmgp_cmp_hidden['alto_hasta'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['alto_hasta']);
       $sStyleHidden_alto_hasta = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_alto_hasta = 'display: none;';
   $sStyleReadInp_alto_hasta = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['alto_hasta']) && $this->nmgp_cmp_readonly['alto_hasta'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['alto_hasta']);
       $sStyleReadLab_alto_hasta = '';
       $sStyleReadInp_alto_hasta = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['alto_hasta']) && $this->nmgp_cmp_hidden['alto_hasta'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="alto_hasta" value="<?php echo $this->form_encode_input($alto_hasta) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_alto_hasta_line" id="hidden_field_data_alto_hasta" style="<?php echo $sStyleHidden_alto_hasta; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_alto_hasta_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_alto_hasta_label"><span id="id_label_alto_hasta"><?php echo $this->nm_new_label['alto_hasta']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['php_cmp_required']['alto_hasta']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['php_cmp_required']['alto_hasta'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["alto_hasta"]) &&  $this->nmgp_cmp_readonly["alto_hasta"] == "on") { 

 ?>
<input type="hidden" name="alto_hasta" value="<?php echo $this->form_encode_input($alto_hasta) . "\">" . $alto_hasta . ""; ?>
<?php } else { ?>
<span id="id_read_on_alto_hasta" class="sc-ui-readonly-alto_hasta css_alto_hasta_line" style="<?php echo $sStyleReadLab_alto_hasta; ?>"><?php echo $this->form_encode_input($this->alto_hasta); ?></span><span id="id_read_off_alto_hasta" style="white-space: nowrap;<?php echo $sStyleReadInp_alto_hasta; ?>">
 <input class="sc-js-input scFormObjectOdd css_alto_hasta_obj" style="" id="id_sc_field_alto_hasta" type=text name="alto_hasta" value="<?php echo $this->form_encode_input($alto_hasta) ?>"
 size=11 alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['alto_hasta']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['alto_hasta']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['alto_hasta']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_alto_hasta_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_alto_hasta_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_alto_hasta_dumb = ('' == $sStyleHidden_alto_hasta) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_alto_hasta_dumb" style="<?php echo $sStyleHidden_alto_hasta_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont">CORTINA</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cortina']))
    {
        $this->nm_new_label['cortina'] = "CORTINA";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cortina = $this->cortina;
   $sStyleHidden_cortina = '';
   if (isset($this->nmgp_cmp_hidden['cortina']) && $this->nmgp_cmp_hidden['cortina'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cortina']);
       $sStyleHidden_cortina = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cortina = 'display: none;';
   $sStyleReadInp_cortina = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cortina']) && $this->nmgp_cmp_readonly['cortina'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cortina']);
       $sStyleReadLab_cortina = '';
       $sStyleReadInp_cortina = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cortina']) && $this->nmgp_cmp_hidden['cortina'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cortina" value="<?php echo $this->form_encode_input($cortina) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cortina_line" id="hidden_field_data_cortina" style="<?php echo $sStyleHidden_cortina; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_cortina_line" style="vertical-align: top;padding: 0px">
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_cortina'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_cortina'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_cortina_mob_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_cortina'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_cortina_mob_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_cortina_mob_script_case_init'] ]['form_abr_prod_listado_cortina_mob']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_cortina_mob_script_case_init'] ]['form_abr_prod_listado_cortina_mob']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_cortina_mob_script_case_init'] ]['form_abr_prod_listado_cortina_mob']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_cortina_mob_script_case_init'] ]['form_abr_prod_listado_cortina_mob']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_cortina_mob_script_case_init'] ]['form_abr_prod_listado_cortina_mob']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_cortina_mob_script_case_init'] ]['form_abr_prod_listado_cortina_mob']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_cortina_mob_script_case_init'] ]['form_abr_prod_listado_cortina_mob']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_cortina_mob_script_case_init'] ]['form_abr_prod_listado_cortina_mob']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_cortina_mob_script_case_init'] ]['form_abr_prod_listado_cortina_mob']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_cortina_mob_script_case_init'] ]['form_abr_prod_listado_cortina_mob']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_cortina_mob_script_case_init'] ]['form_abr_prod_listado_cortina_mob']['embutida_liga_qtd_reg'] = '10';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_cortina_mob_script_case_init'] ]['form_abr_prod_listado_cortina_mob']['embutida_liga_tp_pag'] = 'parcial';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_cortina_mob_script_case_init'] ]['form_abr_prod_listado_cortina_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_cortina_mob_script_case_init'] ]['form_abr_prod_listado_cortina_mob']['foreign_key']['maestro_id'] = $this->nmgp_dados_form['id'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_cortina_mob_script_case_init'] ]['form_abr_prod_listado_cortina_mob']['where_filter'] = "maestro_id = " . $this->nmgp_dados_form['id'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_cortina_mob_script_case_init'] ]['form_abr_prod_listado_cortina_mob']['where_detal']  = "maestro_id = " . $this->nmgp_dados_form['id'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_cortina_mob_script_case_init'] ]['form_abr_prod_modelo_maestro_mob']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_cortina_mob_script_case_init'] ]['form_abr_prod_listado_cortina_mob']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'form_abr_prod_modelo_maestro_mob_empty.htm' : $this->Ini->link_form_abr_prod_listado_cortina_mob_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_session=' . session_id() . '&script_case_detail=Y&sc_ifr_height=430';
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_cortina_mob_script_case_init'] ]['form_abr_prod_listado_cortina_mob'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_cortina_mob_script_case_init'] ]['form_abr_prod_listado_cortina'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_cortina']) && 'nmsc_iframe_liga_form_abr_prod_listado_cortina_mob' != $this->Ini->sc_lig_target['C_@scinf_cortina'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_cortina'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_cortina_mob_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_cortina'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_form_abr_prod_listado_cortina_mob"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="430" width="100%" name="nmsc_iframe_liga_form_abr_prod_listado_cortina_mob"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cortina_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cortina_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_cortina_dumb = ('' == $sStyleHidden_cortina) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_cortina_dumb" style="<?php echo $sStyleHidden_cortina_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont">BOTTOM BAR</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['bottom_bar']))
    {
        $this->nm_new_label['bottom_bar'] = "BOTTOM BAR";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $bottom_bar = $this->bottom_bar;
   $sStyleHidden_bottom_bar = '';
   if (isset($this->nmgp_cmp_hidden['bottom_bar']) && $this->nmgp_cmp_hidden['bottom_bar'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['bottom_bar']);
       $sStyleHidden_bottom_bar = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_bottom_bar = 'display: none;';
   $sStyleReadInp_bottom_bar = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['bottom_bar']) && $this->nmgp_cmp_readonly['bottom_bar'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['bottom_bar']);
       $sStyleReadLab_bottom_bar = '';
       $sStyleReadInp_bottom_bar = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['bottom_bar']) && $this->nmgp_cmp_hidden['bottom_bar'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="bottom_bar" value="<?php echo $this->form_encode_input($bottom_bar) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_bottom_bar_line" id="hidden_field_data_bottom_bar" style="<?php echo $sStyleHidden_bottom_bar; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_bottom_bar_line" style="vertical-align: top;padding: 0px">
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_bottom_bar'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_bottom_bar'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_bottom_bar_mob_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_bottom_bar'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_bottom_bar_mob_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_bottom_bar_mob_script_case_init'] ]['form_abr_prod_listado_bottom_bar_mob']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_bottom_bar_mob_script_case_init'] ]['form_abr_prod_listado_bottom_bar_mob']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_bottom_bar_mob_script_case_init'] ]['form_abr_prod_listado_bottom_bar_mob']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_bottom_bar_mob_script_case_init'] ]['form_abr_prod_listado_bottom_bar_mob']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_bottom_bar_mob_script_case_init'] ]['form_abr_prod_listado_bottom_bar_mob']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_bottom_bar_mob_script_case_init'] ]['form_abr_prod_listado_bottom_bar_mob']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_bottom_bar_mob_script_case_init'] ]['form_abr_prod_listado_bottom_bar_mob']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_bottom_bar_mob_script_case_init'] ]['form_abr_prod_listado_bottom_bar_mob']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_bottom_bar_mob_script_case_init'] ]['form_abr_prod_listado_bottom_bar_mob']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_bottom_bar_mob_script_case_init'] ]['form_abr_prod_listado_bottom_bar_mob']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_bottom_bar_mob_script_case_init'] ]['form_abr_prod_listado_bottom_bar_mob']['embutida_liga_qtd_reg'] = '10';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_bottom_bar_mob_script_case_init'] ]['form_abr_prod_listado_bottom_bar_mob']['embutida_liga_tp_pag'] = 'parcial';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_bottom_bar_mob_script_case_init'] ]['form_abr_prod_listado_bottom_bar_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_bottom_bar_mob_script_case_init'] ]['form_abr_prod_listado_bottom_bar_mob']['foreign_key']['maestro_id'] = $this->nmgp_dados_form['id'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_bottom_bar_mob_script_case_init'] ]['form_abr_prod_listado_bottom_bar_mob']['where_filter'] = "maestro_id = " . $this->nmgp_dados_form['id'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_bottom_bar_mob_script_case_init'] ]['form_abr_prod_listado_bottom_bar_mob']['where_detal']  = "maestro_id = " . $this->nmgp_dados_form['id'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_bottom_bar_mob_script_case_init'] ]['form_abr_prod_modelo_maestro_mob']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_bottom_bar_mob_script_case_init'] ]['form_abr_prod_listado_bottom_bar_mob']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'form_abr_prod_modelo_maestro_mob_empty.htm' : $this->Ini->link_form_abr_prod_listado_bottom_bar_mob_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_session=' . session_id() . '&script_case_detail=Y&sc_ifr_height=430';
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_bottom_bar_mob_script_case_init'] ]['form_abr_prod_listado_bottom_bar_mob'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_bottom_bar_mob_script_case_init'] ]['form_abr_prod_listado_bottom_bar'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_bottom_bar']) && 'nmsc_iframe_liga_form_abr_prod_listado_bottom_bar_mob' != $this->Ini->sc_lig_target['C_@scinf_bottom_bar'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_bottom_bar'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_bottom_bar_mob_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_bottom_bar'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_form_abr_prod_listado_bottom_bar_mob"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="430" width="100%" name="nmsc_iframe_liga_form_abr_prod_listado_bottom_bar_mob"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_bottom_bar_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_bottom_bar_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_bottom_bar_dumb = ('' == $sStyleHidden_bottom_bar) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_bottom_bar_dumb" style="<?php echo $sStyleHidden_bottom_bar_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont">MONTAJES</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['montaje']))
    {
        $this->nm_new_label['montaje'] = "MONTAJES";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $montaje = $this->montaje;
   $sStyleHidden_montaje = '';
   if (isset($this->nmgp_cmp_hidden['montaje']) && $this->nmgp_cmp_hidden['montaje'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['montaje']);
       $sStyleHidden_montaje = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_montaje = 'display: none;';
   $sStyleReadInp_montaje = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['montaje']) && $this->nmgp_cmp_readonly['montaje'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['montaje']);
       $sStyleReadLab_montaje = '';
       $sStyleReadInp_montaje = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['montaje']) && $this->nmgp_cmp_hidden['montaje'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="montaje" value="<?php echo $this->form_encode_input($montaje) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_montaje_line" id="hidden_field_data_montaje" style="<?php echo $sStyleHidden_montaje; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_montaje_line" style="vertical-align: top;padding: 0px">
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_montaje'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_montaje'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_montajes_mob_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_montaje'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_montajes_mob_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_montajes_mob_script_case_init'] ]['form_abr_prod_listado_montajes_mob']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_montajes_mob_script_case_init'] ]['form_abr_prod_listado_montajes_mob']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_montajes_mob_script_case_init'] ]['form_abr_prod_listado_montajes_mob']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_montajes_mob_script_case_init'] ]['form_abr_prod_listado_montajes_mob']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_montajes_mob_script_case_init'] ]['form_abr_prod_listado_montajes_mob']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_montajes_mob_script_case_init'] ]['form_abr_prod_listado_montajes_mob']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_montajes_mob_script_case_init'] ]['form_abr_prod_listado_montajes_mob']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_montajes_mob_script_case_init'] ]['form_abr_prod_listado_montajes_mob']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_montajes_mob_script_case_init'] ]['form_abr_prod_listado_montajes_mob']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_montajes_mob_script_case_init'] ]['form_abr_prod_listado_montajes_mob']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_montajes_mob_script_case_init'] ]['form_abr_prod_listado_montajes_mob']['embutida_liga_qtd_reg'] = '10';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_montajes_mob_script_case_init'] ]['form_abr_prod_listado_montajes_mob']['embutida_liga_tp_pag'] = 'parcial';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_montajes_mob_script_case_init'] ]['form_abr_prod_listado_montajes_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_montajes_mob_script_case_init'] ]['form_abr_prod_listado_montajes_mob']['foreign_key']['maestro_id'] = $this->nmgp_dados_form['id'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_montajes_mob_script_case_init'] ]['form_abr_prod_listado_montajes_mob']['where_filter'] = "maestro_id = " . $this->nmgp_dados_form['id'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_montajes_mob_script_case_init'] ]['form_abr_prod_listado_montajes_mob']['where_detal']  = "maestro_id = " . $this->nmgp_dados_form['id'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_montajes_mob_script_case_init'] ]['form_abr_prod_modelo_maestro_mob']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_montajes_mob_script_case_init'] ]['form_abr_prod_listado_montajes_mob']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'form_abr_prod_modelo_maestro_mob_empty.htm' : $this->Ini->link_form_abr_prod_listado_montajes_mob_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_session=' . session_id() . '&script_case_detail=Y&sc_ifr_height=430';
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_montajes_mob_script_case_init'] ]['form_abr_prod_listado_montajes_mob'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_montajes_mob_script_case_init'] ]['form_abr_prod_listado_montajes'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_montaje']) && 'nmsc_iframe_liga_form_abr_prod_listado_montajes_mob' != $this->Ini->sc_lig_target['C_@scinf_montaje'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_montaje'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_montajes_mob_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_montaje'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_form_abr_prod_listado_montajes_mob"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="430" width="100%" name="nmsc_iframe_liga_form_abr_prod_listado_montajes_mob"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_montaje_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_montaje_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_montaje_dumb = ('' == $sStyleHidden_montaje) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_montaje_dumb" style="<?php echo $sStyleHidden_montaje_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont">CONTRABALANCEO</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['contrabalanceo']))
    {
        $this->nm_new_label['contrabalanceo'] = "CONTRABALANCEO";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $contrabalanceo = $this->contrabalanceo;
   $sStyleHidden_contrabalanceo = '';
   if (isset($this->nmgp_cmp_hidden['contrabalanceo']) && $this->nmgp_cmp_hidden['contrabalanceo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['contrabalanceo']);
       $sStyleHidden_contrabalanceo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_contrabalanceo = 'display: none;';
   $sStyleReadInp_contrabalanceo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['contrabalanceo']) && $this->nmgp_cmp_readonly['contrabalanceo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['contrabalanceo']);
       $sStyleReadLab_contrabalanceo = '';
       $sStyleReadInp_contrabalanceo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['contrabalanceo']) && $this->nmgp_cmp_hidden['contrabalanceo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="contrabalanceo" value="<?php echo $this->form_encode_input($contrabalanceo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_contrabalanceo_line" id="hidden_field_data_contrabalanceo" style="<?php echo $sStyleHidden_contrabalanceo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_contrabalanceo_line" style="vertical-align: top;padding: 0px">
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_contrabalanceo'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_contrabalanceo'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_contrabalanceo_mob_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_contrabalanceo'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_contrabalanceo_mob_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_contrabalanceo_mob_script_case_init'] ]['form_abr_prod_listado_contrabalanceo_mob']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_contrabalanceo_mob_script_case_init'] ]['form_abr_prod_listado_contrabalanceo_mob']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_contrabalanceo_mob_script_case_init'] ]['form_abr_prod_listado_contrabalanceo_mob']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_contrabalanceo_mob_script_case_init'] ]['form_abr_prod_listado_contrabalanceo_mob']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_contrabalanceo_mob_script_case_init'] ]['form_abr_prod_listado_contrabalanceo_mob']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_contrabalanceo_mob_script_case_init'] ]['form_abr_prod_listado_contrabalanceo_mob']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_contrabalanceo_mob_script_case_init'] ]['form_abr_prod_listado_contrabalanceo_mob']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_contrabalanceo_mob_script_case_init'] ]['form_abr_prod_listado_contrabalanceo_mob']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_contrabalanceo_mob_script_case_init'] ]['form_abr_prod_listado_contrabalanceo_mob']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_contrabalanceo_mob_script_case_init'] ]['form_abr_prod_listado_contrabalanceo_mob']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_contrabalanceo_mob_script_case_init'] ]['form_abr_prod_listado_contrabalanceo_mob']['embutida_liga_qtd_reg'] = '10';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_contrabalanceo_mob_script_case_init'] ]['form_abr_prod_listado_contrabalanceo_mob']['embutida_liga_tp_pag'] = 'parcial';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_contrabalanceo_mob_script_case_init'] ]['form_abr_prod_listado_contrabalanceo_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_contrabalanceo_mob_script_case_init'] ]['form_abr_prod_listado_contrabalanceo_mob']['foreign_key']['maestro_id'] = $this->nmgp_dados_form['id'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_contrabalanceo_mob_script_case_init'] ]['form_abr_prod_listado_contrabalanceo_mob']['where_filter'] = "maestro_id = " . $this->nmgp_dados_form['id'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_contrabalanceo_mob_script_case_init'] ]['form_abr_prod_listado_contrabalanceo_mob']['where_detal']  = "maestro_id = " . $this->nmgp_dados_form['id'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_contrabalanceo_mob_script_case_init'] ]['form_abr_prod_modelo_maestro_mob']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_contrabalanceo_mob_script_case_init'] ]['form_abr_prod_listado_contrabalanceo_mob']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'form_abr_prod_modelo_maestro_mob_empty.htm' : $this->Ini->link_form_abr_prod_listado_contrabalanceo_mob_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_session=' . session_id() . '&script_case_detail=Y&sc_ifr_height=430';
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_contrabalanceo_mob_script_case_init'] ]['form_abr_prod_listado_contrabalanceo_mob'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_contrabalanceo_mob_script_case_init'] ]['form_abr_prod_listado_contrabalanceo'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_contrabalanceo']) && 'nmsc_iframe_liga_form_abr_prod_listado_contrabalanceo_mob' != $this->Ini->sc_lig_target['C_@scinf_contrabalanceo'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_contrabalanceo'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_contrabalanceo_mob_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_contrabalanceo'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_form_abr_prod_listado_contrabalanceo_mob"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="430" width="100%" name="nmsc_iframe_liga_form_abr_prod_listado_contrabalanceo_mob"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_contrabalanceo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_contrabalanceo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_contrabalanceo_dumb = ('' == $sStyleHidden_contrabalanceo) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_contrabalanceo_dumb" style="<?php echo $sStyleHidden_contrabalanceo_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont">CILINDRO</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cilindro']))
    {
        $this->nm_new_label['cilindro'] = "CILINDRO";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cilindro = $this->cilindro;
   $sStyleHidden_cilindro = '';
   if (isset($this->nmgp_cmp_hidden['cilindro']) && $this->nmgp_cmp_hidden['cilindro'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cilindro']);
       $sStyleHidden_cilindro = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cilindro = 'display: none;';
   $sStyleReadInp_cilindro = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cilindro']) && $this->nmgp_cmp_readonly['cilindro'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cilindro']);
       $sStyleReadLab_cilindro = '';
       $sStyleReadInp_cilindro = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cilindro']) && $this->nmgp_cmp_hidden['cilindro'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cilindro" value="<?php echo $this->form_encode_input($cilindro) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cilindro_line" id="hidden_field_data_cilindro" style="<?php echo $sStyleHidden_cilindro; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_cilindro_line" style="vertical-align: top;padding: 0px">
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_cilindro'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_cilindro'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_cilindro_mob_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_cilindro'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_cilindro_mob_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_cilindro_mob_script_case_init'] ]['form_abr_prod_listado_cilindro_mob']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_cilindro_mob_script_case_init'] ]['form_abr_prod_listado_cilindro_mob']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_cilindro_mob_script_case_init'] ]['form_abr_prod_listado_cilindro_mob']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_cilindro_mob_script_case_init'] ]['form_abr_prod_listado_cilindro_mob']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_cilindro_mob_script_case_init'] ]['form_abr_prod_listado_cilindro_mob']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_cilindro_mob_script_case_init'] ]['form_abr_prod_listado_cilindro_mob']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_cilindro_mob_script_case_init'] ]['form_abr_prod_listado_cilindro_mob']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_cilindro_mob_script_case_init'] ]['form_abr_prod_listado_cilindro_mob']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_cilindro_mob_script_case_init'] ]['form_abr_prod_listado_cilindro_mob']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_cilindro_mob_script_case_init'] ]['form_abr_prod_listado_cilindro_mob']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_cilindro_mob_script_case_init'] ]['form_abr_prod_listado_cilindro_mob']['embutida_liga_qtd_reg'] = '10';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_cilindro_mob_script_case_init'] ]['form_abr_prod_listado_cilindro_mob']['embutida_liga_tp_pag'] = 'parcial';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_cilindro_mob_script_case_init'] ]['form_abr_prod_listado_cilindro_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_cilindro_mob_script_case_init'] ]['form_abr_prod_listado_cilindro_mob']['foreign_key']['maestro_id'] = $this->nmgp_dados_form['id'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_cilindro_mob_script_case_init'] ]['form_abr_prod_listado_cilindro_mob']['where_filter'] = "maestro_id = " . $this->nmgp_dados_form['id'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_cilindro_mob_script_case_init'] ]['form_abr_prod_listado_cilindro_mob']['where_detal']  = "maestro_id = " . $this->nmgp_dados_form['id'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_cilindro_mob_script_case_init'] ]['form_abr_prod_modelo_maestro_mob']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_cilindro_mob_script_case_init'] ]['form_abr_prod_listado_cilindro_mob']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'form_abr_prod_modelo_maestro_mob_empty.htm' : $this->Ini->link_form_abr_prod_listado_cilindro_mob_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_session=' . session_id() . '&script_case_detail=Y&sc_ifr_height=430';
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_cilindro_mob_script_case_init'] ]['form_abr_prod_listado_cilindro_mob'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_cilindro_mob_script_case_init'] ]['form_abr_prod_listado_cilindro'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_cilindro']) && 'nmsc_iframe_liga_form_abr_prod_listado_cilindro_mob' != $this->Ini->sc_lig_target['C_@scinf_cilindro'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_cilindro'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_cilindro_mob_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_cilindro'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_form_abr_prod_listado_cilindro_mob"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="430" width="100%" name="nmsc_iframe_liga_form_abr_prod_listado_cilindro_mob"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cilindro_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cilindro_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_cilindro_dumb = ('' == $sStyleHidden_cilindro) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_cilindro_dumb" style="<?php echo $sStyleHidden_cilindro_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont">PLATOS SUPERIORES</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['platos_superiores']))
    {
        $this->nm_new_label['platos_superiores'] = "PLATOS SUPERIORES";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $platos_superiores = $this->platos_superiores;
   $sStyleHidden_platos_superiores = '';
   if (isset($this->nmgp_cmp_hidden['platos_superiores']) && $this->nmgp_cmp_hidden['platos_superiores'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['platos_superiores']);
       $sStyleHidden_platos_superiores = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_platos_superiores = 'display: none;';
   $sStyleReadInp_platos_superiores = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['platos_superiores']) && $this->nmgp_cmp_readonly['platos_superiores'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['platos_superiores']);
       $sStyleReadLab_platos_superiores = '';
       $sStyleReadInp_platos_superiores = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['platos_superiores']) && $this->nmgp_cmp_hidden['platos_superiores'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="platos_superiores" value="<?php echo $this->form_encode_input($platos_superiores) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_platos_superiores_line" id="hidden_field_data_platos_superiores" style="<?php echo $sStyleHidden_platos_superiores; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_platos_superiores_line" style="vertical-align: top;padding: 0px">
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_platos_superiores'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_platos_superiores'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_platos_superiores_mob_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_platos_superiores'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_platos_superiores_mob_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_platos_superiores_mob_script_case_init'] ]['form_abr_prod_listado_platos_superiores_mob']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_platos_superiores_mob_script_case_init'] ]['form_abr_prod_listado_platos_superiores_mob']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_platos_superiores_mob_script_case_init'] ]['form_abr_prod_listado_platos_superiores_mob']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_platos_superiores_mob_script_case_init'] ]['form_abr_prod_listado_platos_superiores_mob']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_platos_superiores_mob_script_case_init'] ]['form_abr_prod_listado_platos_superiores_mob']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_platos_superiores_mob_script_case_init'] ]['form_abr_prod_listado_platos_superiores_mob']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_platos_superiores_mob_script_case_init'] ]['form_abr_prod_listado_platos_superiores_mob']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_platos_superiores_mob_script_case_init'] ]['form_abr_prod_listado_platos_superiores_mob']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_platos_superiores_mob_script_case_init'] ]['form_abr_prod_listado_platos_superiores_mob']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_platos_superiores_mob_script_case_init'] ]['form_abr_prod_listado_platos_superiores_mob']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_platos_superiores_mob_script_case_init'] ]['form_abr_prod_listado_platos_superiores_mob']['embutida_liga_qtd_reg'] = '10';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_platos_superiores_mob_script_case_init'] ]['form_abr_prod_listado_platos_superiores_mob']['embutida_liga_tp_pag'] = 'parcial';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_platos_superiores_mob_script_case_init'] ]['form_abr_prod_listado_platos_superiores_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_platos_superiores_mob_script_case_init'] ]['form_abr_prod_listado_platos_superiores_mob']['foreign_key']['maestro_id'] = $this->nmgp_dados_form['id'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_platos_superiores_mob_script_case_init'] ]['form_abr_prod_listado_platos_superiores_mob']['where_filter'] = "maestro_id = " . $this->nmgp_dados_form['id'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_platos_superiores_mob_script_case_init'] ]['form_abr_prod_listado_platos_superiores_mob']['where_detal']  = "maestro_id = " . $this->nmgp_dados_form['id'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_platos_superiores_mob_script_case_init'] ]['form_abr_prod_modelo_maestro_mob']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_platos_superiores_mob_script_case_init'] ]['form_abr_prod_listado_platos_superiores_mob']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'form_abr_prod_modelo_maestro_mob_empty.htm' : $this->Ini->link_form_abr_prod_listado_platos_superiores_mob_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_session=' . session_id() . '&script_case_detail=Y&sc_ifr_height=430';
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_platos_superiores_mob_script_case_init'] ]['form_abr_prod_listado_platos_superiores_mob'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_platos_superiores_mob_script_case_init'] ]['form_abr_prod_listado_platos_superiores'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_platos_superiores']) && 'nmsc_iframe_liga_form_abr_prod_listado_platos_superiores_mob' != $this->Ini->sc_lig_target['C_@scinf_platos_superiores'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_platos_superiores'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_platos_superiores_mob_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_platos_superiores'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_form_abr_prod_listado_platos_superiores_mob"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="430" width="100%" name="nmsc_iframe_liga_form_abr_prod_listado_platos_superiores_mob"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_platos_superiores_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_platos_superiores_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_platos_superiores_dumb = ('' == $sStyleHidden_platos_superiores) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_platos_superiores_dumb" style="<?php echo $sStyleHidden_platos_superiores_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_9"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_9"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_9" class="scFormTable" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">KIT DE HERRAJES</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['herrajes']))
    {
        $this->nm_new_label['herrajes'] = "KIT DE HERRAJES";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $herrajes = $this->herrajes;
   $sStyleHidden_herrajes = '';
   if (isset($this->nmgp_cmp_hidden['herrajes']) && $this->nmgp_cmp_hidden['herrajes'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['herrajes']);
       $sStyleHidden_herrajes = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_herrajes = 'display: none;';
   $sStyleReadInp_herrajes = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['herrajes']) && $this->nmgp_cmp_readonly['herrajes'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['herrajes']);
       $sStyleReadLab_herrajes = '';
       $sStyleReadInp_herrajes = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['herrajes']) && $this->nmgp_cmp_hidden['herrajes'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="herrajes" value="<?php echo $this->form_encode_input($herrajes) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_herrajes_line" id="hidden_field_data_herrajes" style="<?php echo $sStyleHidden_herrajes; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_herrajes_line" style="vertical-align: top;padding: 0px">
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_herrajes'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_herrajes'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_herrajes_mob_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_herrajes'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_herrajes_mob_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_herrajes_mob_script_case_init'] ]['form_abr_prod_listado_herrajes_mob']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_herrajes_mob_script_case_init'] ]['form_abr_prod_listado_herrajes_mob']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_herrajes_mob_script_case_init'] ]['form_abr_prod_listado_herrajes_mob']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_herrajes_mob_script_case_init'] ]['form_abr_prod_listado_herrajes_mob']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_herrajes_mob_script_case_init'] ]['form_abr_prod_listado_herrajes_mob']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_herrajes_mob_script_case_init'] ]['form_abr_prod_listado_herrajes_mob']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_herrajes_mob_script_case_init'] ]['form_abr_prod_listado_herrajes_mob']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_herrajes_mob_script_case_init'] ]['form_abr_prod_listado_herrajes_mob']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_herrajes_mob_script_case_init'] ]['form_abr_prod_listado_herrajes_mob']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_herrajes_mob_script_case_init'] ]['form_abr_prod_listado_herrajes_mob']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_herrajes_mob_script_case_init'] ]['form_abr_prod_listado_herrajes_mob']['embutida_liga_qtd_reg'] = '10';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_herrajes_mob_script_case_init'] ]['form_abr_prod_listado_herrajes_mob']['embutida_liga_tp_pag'] = 'parcial';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_herrajes_mob_script_case_init'] ]['form_abr_prod_listado_herrajes_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_herrajes_mob_script_case_init'] ]['form_abr_prod_listado_herrajes_mob']['foreign_key']['maestro_id'] = $this->nmgp_dados_form['id'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_herrajes_mob_script_case_init'] ]['form_abr_prod_listado_herrajes_mob']['where_filter'] = "maestro_id = " . $this->nmgp_dados_form['id'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_herrajes_mob_script_case_init'] ]['form_abr_prod_listado_herrajes_mob']['where_detal']  = "maestro_id = " . $this->nmgp_dados_form['id'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_herrajes_mob_script_case_init'] ]['form_abr_prod_modelo_maestro_mob']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_herrajes_mob_script_case_init'] ]['form_abr_prod_listado_herrajes_mob']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'form_abr_prod_modelo_maestro_mob_empty.htm' : $this->Ini->link_form_abr_prod_listado_herrajes_mob_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_session=' . session_id() . '&script_case_detail=Y&sc_ifr_height=430';
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_herrajes_mob_script_case_init'] ]['form_abr_prod_listado_herrajes_mob'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_herrajes_mob_script_case_init'] ]['form_abr_prod_listado_herrajes'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_herrajes']) && 'nmsc_iframe_liga_form_abr_prod_listado_herrajes_mob' != $this->Ini->sc_lig_target['C_@scinf_herrajes'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_herrajes'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['form_abr_prod_listado_herrajes_mob_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_herrajes'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_form_abr_prod_listado_herrajes_mob"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="430" width="100%" name="nmsc_iframe_liga_form_abr_prod_listado_herrajes_mob"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_herrajes_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_herrajes_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </td></tr></table>
   </tr>
</TABLE></div><!-- bloco_f -->
</td></tr>
<tr id="sc-id-required-row"><td class="scFormPageText">
<span class="scFormRequiredOddColor">* <?php echo $this->Ini->Nm_lang['lang_othr_reqr']; ?></span>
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
  $nm_sc_blocos_da_pag = array(0,1,2,3,4,5,6,7,8,9);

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
  $nm_sc_blocos_da_pag = array(0,1,2,3,4,5,6,7,8,9);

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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("form_abr_prod_modelo_maestro_mob");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("form_abr_prod_modelo_maestro_mob");
 parent.scAjaxDetailHeight("form_abr_prod_modelo_maestro_mob", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("form_abr_prod_modelo_maestro_mob", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("form_abr_prod_modelo_maestro_mob", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_abr_prod_modelo_maestro_mob']['sc_modal'])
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
	function scBtnFn_duplicar() {
		if ($("#sc_duplicar_top").length && $("#sc_duplicar_top").is(":visible")) {
			sc_btn_duplicar()
			 return;
		}
	}
	function scBtnFn_sys_format_inc() {
		if ($("#sc_b_new_t.sc-unique-btn-1").length && $("#sc_b_new_t.sc-unique-btn-1").is(":visible")) {
			nm_move ('novo');
			 return;
		}
		if ($("#sc_b_ins_t.sc-unique-btn-2").length && $("#sc_b_ins_t.sc-unique-btn-2").is(":visible")) {
			nm_atualiza ('incluir');
			 return;
		}
		if ($("#sc_b_new_t.sc-unique-btn-8").length && $("#sc_b_new_t.sc-unique-btn-8").is(":visible")) {
			nm_move ('novo');
			 return;
		}
		if ($("#sc_b_ins_t.sc-unique-btn-9").length && $("#sc_b_ins_t.sc-unique-btn-9").is(":visible")) {
			nm_atualiza ('incluir');
			 return;
		}
	}
	function scBtnFn_sys_format_alt() {
		if ($("#sc_b_upd_t.sc-unique-btn-3").length && $("#sc_b_upd_t.sc-unique-btn-3").is(":visible")) {
			nm_atualiza ('alterar');
			 return;
		}
		if ($("#sc_b_upd_t.sc-unique-btn-10").length && $("#sc_b_upd_t.sc-unique-btn-10").is(":visible")) {
			nm_atualiza ('alterar');
			 return;
		}
	}
	function scBtnFn_sys_format_exc() {
		if ($("#sc_b_del_t.sc-unique-btn-4").length && $("#sc_b_del_t.sc-unique-btn-4").is(":visible")) {
			nm_atualiza ('excluir');
			 return;
		}
		if ($("#sc_b_del_t.sc-unique-btn-11").length && $("#sc_b_del_t.sc-unique-btn-11").is(":visible")) {
			nm_atualiza ('excluir');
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
		if ($("#sc_b_sai_t.sc-unique-btn-5").length && $("#sc_b_sai_t.sc-unique-btn-5").is(":visible")) {
			document.F6.action='<?php echo $nm_url_saida; ?>'; document.F6.submit(); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-6").length && $("#sc_b_sai_t.sc-unique-btn-6").is(":visible")) {
			document.F6.action='<?php echo $nm_url_saida; ?>'; document.F6.submit(); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-7").length && $("#sc_b_sai_t.sc-unique-btn-7").is(":visible")) {
			document.F6.action='<?php echo $nm_url_saida; ?>'; document.F6.submit(); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-13").length && $("#sc_b_sai_t.sc-unique-btn-13").is(":visible")) {
			document.F6.action='<?php echo $nm_url_saida; ?>'; document.F6.submit(); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-14").length && $("#sc_b_sai_t.sc-unique-btn-14").is(":visible")) {
			document.F6.action='<?php echo $nm_url_saida; ?>'; document.F6.submit(); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-15").length && $("#sc_b_sai_t.sc-unique-btn-15").is(":visible")) {
			document.F6.action='<?php echo $nm_url_saida; ?>'; document.F6.submit(); return false;
			 return;
		}
	}
	function scBtnFn_sys_format_copy() {
		if ($("#sc_b_clone_t.sc-unique-btn-12").length && $("#sc_b_clone_t.sc-unique-btn-12").is(":visible")) {
			nm_move ('clone');
			 return;
		}
	}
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
