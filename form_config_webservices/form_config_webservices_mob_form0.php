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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("Configuracion de webservice"); } else { echo strip_tags("Configuracion de webservice"); } ?></TITLE>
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
<link rel="stylesheet" href="<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/select2/css/select2.min.css" type="text/css" />
<script type="text/javascript" src="<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/select2/js/select2.full.min.js"></script>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>scInput.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.scInput.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.scInput2.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.fieldSelection.js"></SCRIPT>
 <?php
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['embutida_pdf']))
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
<?php
   include_once("../_lib/css/" . $this->Ini->str_schema_all . "_tab.php");
 }
?>
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>form_config_webservices/form_config_webservices_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("form_config_webservices_mob_sajax_js.php");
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

include_once('form_config_webservices_mob_jquery.php');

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

  addAutocomplete(this);

  $("#hidden_bloco_1,#hidden_bloco_5").each(function() {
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
   });
 if($(".sc-ui-block-control").length) {
  preloadBlock = new Image();
  preloadBlock.src = "<?php echo $this->Ini->path_icones; ?>/" + sc_blockExp;
 }

 var show_block = {
    "hidden_bloco_1": true,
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

 function addAutocomplete(elem) {


  $(".sc-ui-autocomp-default_cliente", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "default_cliente" != sId ? sId.substr(15) : "";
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
    url: "form_config_webservices_mob.php",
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
      nmgp_parms: "NM_ajax_opcao?#?autocomp_default_cliente",
      script_case_init: document.F2.script_case_init.value
     }
     return query;
    }
   }
  }).on("change", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("change");
  }).on("select2:open", function(e) {
   var sId = $(this).attr("id").substr(6), sRow = "default_cliente" != sId ? sId.substr(15) : "";
   sc_form_config_webservices_mob_default_cliente_onfocus("id_sc_field_" + sId, sRow);
  }).on("select2:close", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("blur");
  }).on("select2:select", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).val(e.params.data.id);
  });

  $(".sc-ui-autocomp-servicio_domicilio", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "servicio_domicilio" != sId ? sId.substr(18) : "";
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
    url: "form_config_webservices_mob.php",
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
      nmgp_parms: "NM_ajax_opcao?#?autocomp_servicio_domicilio",
      script_case_init: document.F2.script_case_init.value
     }
     return query;
    }
   }
  }).on("change", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("change");
  }).on("select2:open", function(e) {
   var sId = $(this).attr("id").substr(6), sRow = "servicio_domicilio" != sId ? sId.substr(18) : "";
   sc_form_config_webservices_mob_servicio_domicilio_onfocus("id_sc_field_" + sId, sRow);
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
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['recarga'];
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
    $remove_border = '';
    $vertical_center = '';
?>
<body class="scFormPage" style="<?php echo $remove_margin . $str_iframe_body . $vertical_center; ?>">
<?php

if (isset($_SESSION['scriptcase']['form_config_webservices']['error_buffer']) && '' != $_SESSION['scriptcase']['form_config_webservices']['error_buffer'])
{
    echo $_SESSION['scriptcase']['form_config_webservices']['error_buffer'];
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
 include_once("form_config_webservices_mob_js0.php");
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
               action="form_config_webservices_mob.php" 
               target="_self">
<input type="hidden" name="nmgp_url_saida" value="">
<?php
if ('novo' == $this->nmgp_opcao || 'incluir' == $this->nmgp_opcao)
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['insert_validation'] = md5(time() . rand(1, 99999));
?>
<input type="hidden" name="nmgp_ins_valid" value="<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['insert_validation']; ?>">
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
$_SESSION['scriptcase']['error_span_title']['form_config_webservices_mob'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['form_config_webservices_mob'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['dashboard_info']['maximized']))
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
        	<td id="lin1_col1" class="scFormHeaderFont"><span><?php if ($this->nmgp_opcao == "novo") { echo "Configuracion de webservice"; } else { echo "Configuracion de webservice"; } ?></span></td>
            <td id="lin1_col2" class="scFormHeaderFont"><span></span></td>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['run_iframe'] != "R")
{
    $NM_btn = false;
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
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['update'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "balterar", "scBtnFn_sys_format_alt()", "scBtnFn_sys_format_alt()", "sc_b_upd_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-16", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['new'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bnovo", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_new_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-17", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!$this->Embutida_call || $this->sc_evento == "novo" || $this->sc_evento == "insert" || $this->sc_evento == "incluir")) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bincluir", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_ins_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-18", "", "");?>
 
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
    if (($opcao_botoes == "novo") && (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && ($nm_apl_dependente != 1 || $this->nm_Start_new) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['run_iframe'] != "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = (($this->nm_flag_saida_novo == "S" || ($this->nm_Start_new && !$this->aba_iframe)) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-20", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['run_iframe'] == "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = ($this->nm_flag_saida_novo == "S" && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-21", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-22", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-23", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-24", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['empty_filter'] = true;
       }
  }
?>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_0"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_0" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['ws_type']))
   {
       $this->nm_new_label['ws_type'] = "Servicio";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ws_type = $this->ws_type;
   $sStyleHidden_ws_type = '';
   if (isset($this->nmgp_cmp_hidden['ws_type']) && $this->nmgp_cmp_hidden['ws_type'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ws_type']);
       $sStyleHidden_ws_type = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ws_type = 'display: none;';
   $sStyleReadInp_ws_type = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ws_type']) && $this->nmgp_cmp_readonly['ws_type'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ws_type']);
       $sStyleReadLab_ws_type = '';
       $sStyleReadInp_ws_type = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ws_type']) && $this->nmgp_cmp_hidden['ws_type'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="ws_type" value="<?php echo $this->form_encode_input($this->ws_type) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ws_type_line" id="hidden_field_data_ws_type" style="<?php echo $sStyleHidden_ws_type; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ws_type_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ws_type_label" style=""><span id="id_label_ws_type"><?php echo $this->nm_new_label['ws_type']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['php_cmp_required']['ws_type']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['php_cmp_required']['ws_type'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ws_type"]) &&  $this->nmgp_cmp_readonly["ws_type"] == "on") { 

$ws_type_look = "";
 if ($this->ws_type == "PRESTASHOP") { $ws_type_look .= "PRESTASHOP" ;} 
 if ($this->ws_type == "LOCAL") { $ws_type_look .= "LOCAL" ;} 
 if ($this->ws_type == "BASCULAS") { $ws_type_look .= "BASCULAS" ;} 
 if ($this->ws_type == "WABA") { $ws_type_look .= "WHATSAPP" ;} 
 if ($this->ws_type == "RESWABOT") { $ws_type_look .= "RESWABOT" ;} 
 if (empty($ws_type_look)) { $ws_type_look = $this->ws_type; }
?>
<input type="hidden" name="ws_type" value="<?php echo $this->form_encode_input($ws_type) . "\">" . $ws_type_look . ""; ?>
<?php } else { ?>
<?php

$ws_type_look = "";
 if ($this->ws_type == "PRESTASHOP") { $ws_type_look .= "PRESTASHOP" ;} 
 if ($this->ws_type == "LOCAL") { $ws_type_look .= "LOCAL" ;} 
 if ($this->ws_type == "BASCULAS") { $ws_type_look .= "BASCULAS" ;} 
 if ($this->ws_type == "WABA") { $ws_type_look .= "WHATSAPP" ;} 
 if ($this->ws_type == "RESWABOT") { $ws_type_look .= "RESWABOT" ;} 
 if (empty($ws_type_look)) { $ws_type_look = $this->ws_type; }
?>
<span id="id_read_on_ws_type" class="css_ws_type_line"  style="<?php echo $sStyleReadLab_ws_type; ?>"><?php echo $this->form_format_readonly("ws_type", $this->form_encode_input($ws_type_look)); ?></span><span id="id_read_off_ws_type" class="css_read_off_ws_type<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_ws_type; ?>">
 <span id="idAjaxSelect_ws_type" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOdd css_ws_type_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_ws_type" name="ws_type" size="1" alt="{type: 'select', enterTab: false}">
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_ws_type'][] = ''; ?>
 <option value="">Elija una opción</option>
 <option  value="PRESTASHOP" <?php  if ($this->ws_type == "PRESTASHOP") { echo " selected" ;} ?>>PRESTASHOP</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_ws_type'][] = 'PRESTASHOP'; ?>
 <option  value="LOCAL" <?php  if ($this->ws_type == "LOCAL") { echo " selected" ;} ?>>LOCAL</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_ws_type'][] = 'LOCAL'; ?>
 <option  value="BASCULAS" <?php  if ($this->ws_type == "BASCULAS") { echo " selected" ;} ?>>BASCULAS</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_ws_type'][] = 'BASCULAS'; ?>
 <option  value="WABA" <?php  if ($this->ws_type == "WABA") { echo " selected" ;} ?>>WHATSAPP</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_ws_type'][] = 'WABA'; ?>
 <option  value="RESWABOT" <?php  if ($this->ws_type == "RESWABOT") { echo " selected" ;} ?>>RESWABOT</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_ws_type'][] = 'RESWABOT'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ws_type_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ws_type_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ws_url']))
    {
        $this->nm_new_label['ws_url'] = "URL";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ws_url = $this->ws_url;
   $sStyleHidden_ws_url = '';
   if (isset($this->nmgp_cmp_hidden['ws_url']) && $this->nmgp_cmp_hidden['ws_url'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ws_url']);
       $sStyleHidden_ws_url = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ws_url = 'display: none;';
   $sStyleReadInp_ws_url = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ws_url']) && $this->nmgp_cmp_readonly['ws_url'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ws_url']);
       $sStyleReadLab_ws_url = '';
       $sStyleReadInp_ws_url = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ws_url']) && $this->nmgp_cmp_hidden['ws_url'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ws_url" value="<?php echo $this->form_encode_input($ws_url) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ws_url_line" id="hidden_field_data_ws_url" style="<?php echo $sStyleHidden_ws_url; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ws_url_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ws_url_label" style=""><span id="id_label_ws_url"><?php echo $this->nm_new_label['ws_url']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ws_url"]) &&  $this->nmgp_cmp_readonly["ws_url"] == "on") { 

 ?>
<input type="hidden" name="ws_url" value="<?php echo $this->form_encode_input($ws_url) . "\">" . $ws_url . ""; ?>
<?php } else { ?>
<span id="id_read_on_ws_url" class="sc-ui-readonly-ws_url css_ws_url_line" style="<?php echo $sStyleReadLab_ws_url; ?>"><?php echo $this->form_format_readonly("ws_url", $this->form_encode_input($this->ws_url)); ?></span><span id="id_read_off_ws_url" class="css_read_off_ws_url<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_ws_url; ?>">
 <input class="sc-js-input scFormObjectOdd css_ws_url_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_ws_url" type=text name="ws_url" value="<?php echo $this->form_encode_input($ws_url) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=32767 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ws_url_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ws_url_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ws_key']))
    {
        $this->nm_new_label['ws_key'] = "TOKEN";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ws_key = $this->ws_key;
   $sStyleHidden_ws_key = '';
   if (isset($this->nmgp_cmp_hidden['ws_key']) && $this->nmgp_cmp_hidden['ws_key'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ws_key']);
       $sStyleHidden_ws_key = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ws_key = 'display: none;';
   $sStyleReadInp_ws_key = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ws_key']) && $this->nmgp_cmp_readonly['ws_key'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ws_key']);
       $sStyleReadLab_ws_key = '';
       $sStyleReadInp_ws_key = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ws_key']) && $this->nmgp_cmp_hidden['ws_key'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ws_key" value="<?php echo $this->form_encode_input($ws_key) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ws_key_line" id="hidden_field_data_ws_key" style="<?php echo $sStyleHidden_ws_key; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ws_key_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ws_key_label" style=""><span id="id_label_ws_key"><?php echo $this->nm_new_label['ws_key']; ?></span></span><br>
<?php
$ws_key_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($ws_key));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ws_key"]) &&  $this->nmgp_cmp_readonly["ws_key"] == "on") { 

 ?>
<input type="hidden" name="ws_key" value="<?php echo $this->form_encode_input($ws_key) . "\">" . $ws_key_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_ws_key" class="sc-ui-readonly-ws_key css_ws_key_line" style="<?php echo $sStyleReadLab_ws_key; ?>"><?php echo $this->form_format_readonly("ws_key", $this->form_encode_input($ws_key_val)); ?></span><span id="id_read_off_ws_key" class="css_read_off_ws_key<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_ws_key; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_ws_key_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="ws_key" id="id_sc_field_ws_key" rows="5" cols="50"
 alt="{datatype: 'text', maxLength: 255, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $ws_key; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ws_key_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ws_key_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_ws_key_dumb = ('' == $sStyleHidden_ws_key) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_ws_key_dumb" style="<?php echo $sStyleHidden_ws_key_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf1\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>GENERALES<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['centro_costo']))
   {
       $this->nm_new_label['centro_costo'] = "Centro de costo";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $centro_costo = $this->centro_costo;
   $sStyleHidden_centro_costo = '';
   if (isset($this->nmgp_cmp_hidden['centro_costo']) && $this->nmgp_cmp_hidden['centro_costo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['centro_costo']);
       $sStyleHidden_centro_costo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_centro_costo = 'display: none;';
   $sStyleReadInp_centro_costo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['centro_costo']) && $this->nmgp_cmp_readonly['centro_costo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['centro_costo']);
       $sStyleReadLab_centro_costo = '';
       $sStyleReadInp_centro_costo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['centro_costo']) && $this->nmgp_cmp_hidden['centro_costo'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="centro_costo" value="<?php echo $this->form_encode_input($this->centro_costo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_centro_costo_line" id="hidden_field_data_centro_costo" style="<?php echo $sStyleHidden_centro_costo; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_centro_costo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_centro_costo_label" style=""><span id="id_label_centro_costo"><?php echo $this->nm_new_label['centro_costo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["centro_costo"]) &&  $this->nmgp_cmp_readonly["centro_costo"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_centro_costo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_centro_costo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_centro_costo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_centro_costo'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_centro_costo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_centro_costo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_centro_costo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_centro_costo'] = array(); 
    }

   $old_value_default_cliente = $this->default_cliente;
   $old_value_servicio_domicilio = $this->servicio_domicilio;
   $old_value_tiempo_retraso = $this->tiempo_retraso;
   $this->nm_tira_formatacao();


   $unformatted_value_default_cliente = $this->default_cliente;
   $unformatted_value_servicio_domicilio = $this->servicio_domicilio;
   $unformatted_value_tiempo_retraso = $this->tiempo_retraso;

   $nm_comando = "SELECT codigoempresa, razonsocial  FROM centrocostos  ORDER BY razonsocial";

   $this->default_cliente = $old_value_default_cliente;
   $this->servicio_domicilio = $old_value_servicio_domicilio;
   $this->tiempo_retraso = $old_value_tiempo_retraso;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_centro_costo'][] = $rs->fields[0];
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
   $centro_costo_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->centro_costo_1))
          {
              foreach ($this->centro_costo_1 as $tmp_centro_costo)
              {
                  if (trim($tmp_centro_costo) === trim($cadaselect[1])) { $centro_costo_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->centro_costo) === trim($cadaselect[1])) { $centro_costo_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="centro_costo" value="<?php echo $this->form_encode_input($centro_costo) . "\">" . $centro_costo_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_centro_costo();
   $x = 0 ; 
   $centro_costo_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->centro_costo_1))
          {
              foreach ($this->centro_costo_1 as $tmp_centro_costo)
              {
                  if (trim($tmp_centro_costo) === trim($cadaselect[1])) { $centro_costo_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->centro_costo) === trim($cadaselect[1])) { $centro_costo_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($centro_costo_look))
          {
              $centro_costo_look = $this->centro_costo;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_centro_costo\" class=\"css_centro_costo_line\" style=\"" .  $sStyleReadLab_centro_costo . "\">" . $this->form_format_readonly("centro_costo", $this->form_encode_input($centro_costo_look)) . "</span><span id=\"id_read_off_centro_costo\" class=\"css_read_off_centro_costo" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_centro_costo . "\">";
   echo " <span id=\"idAjaxSelect_centro_costo\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_centro_costo_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_centro_costo\" name=\"centro_costo\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_centro_costo'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;","Elija una opción") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->centro_costo) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->centro_costo)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_centro_costo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_centro_costo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['lista_precio_venta_id']))
   {
       $this->nm_new_label['lista_precio_venta_id'] = "Lista de precios";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $lista_precio_venta_id = $this->lista_precio_venta_id;
   $sStyleHidden_lista_precio_venta_id = '';
   if (isset($this->nmgp_cmp_hidden['lista_precio_venta_id']) && $this->nmgp_cmp_hidden['lista_precio_venta_id'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['lista_precio_venta_id']);
       $sStyleHidden_lista_precio_venta_id = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_lista_precio_venta_id = 'display: none;';
   $sStyleReadInp_lista_precio_venta_id = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['lista_precio_venta_id']) && $this->nmgp_cmp_readonly['lista_precio_venta_id'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['lista_precio_venta_id']);
       $sStyleReadLab_lista_precio_venta_id = '';
       $sStyleReadInp_lista_precio_venta_id = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['lista_precio_venta_id']) && $this->nmgp_cmp_hidden['lista_precio_venta_id'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="lista_precio_venta_id" value="<?php echo $this->form_encode_input($this->lista_precio_venta_id) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_lista_precio_venta_id_line" id="hidden_field_data_lista_precio_venta_id" style="<?php echo $sStyleHidden_lista_precio_venta_id; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_lista_precio_venta_id_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_lista_precio_venta_id_label" style=""><span id="id_label_lista_precio_venta_id"><?php echo $this->nm_new_label['lista_precio_venta_id']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["lista_precio_venta_id"]) &&  $this->nmgp_cmp_readonly["lista_precio_venta_id"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_lista_precio_venta_id']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_lista_precio_venta_id'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_lista_precio_venta_id']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_lista_precio_venta_id'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_lista_precio_venta_id']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_lista_precio_venta_id'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_lista_precio_venta_id']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_lista_precio_venta_id'] = array(); 
    }

   $old_value_default_cliente = $this->default_cliente;
   $old_value_servicio_domicilio = $this->servicio_domicilio;
   $old_value_tiempo_retraso = $this->tiempo_retraso;
   $this->nm_tira_formatacao();


   $unformatted_value_default_cliente = $this->default_cliente;
   $unformatted_value_servicio_domicilio = $this->servicio_domicilio;
   $unformatted_value_tiempo_retraso = $this->tiempo_retraso;

   $nm_comando = "SELECT id, descripcion  FROM lista_precio_cli  ORDER BY descripcion";

   $this->default_cliente = $old_value_default_cliente;
   $this->servicio_domicilio = $old_value_servicio_domicilio;
   $this->tiempo_retraso = $old_value_tiempo_retraso;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_lista_precio_venta_id'][] = $rs->fields[0];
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
   $lista_precio_venta_id_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->lista_precio_venta_id_1))
          {
              foreach ($this->lista_precio_venta_id_1 as $tmp_lista_precio_venta_id)
              {
                  if (trim($tmp_lista_precio_venta_id) === trim($cadaselect[1])) { $lista_precio_venta_id_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->lista_precio_venta_id) === trim($cadaselect[1])) { $lista_precio_venta_id_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="lista_precio_venta_id" value="<?php echo $this->form_encode_input($lista_precio_venta_id) . "\">" . $lista_precio_venta_id_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_lista_precio_venta_id();
   $x = 0 ; 
   $lista_precio_venta_id_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->lista_precio_venta_id_1))
          {
              foreach ($this->lista_precio_venta_id_1 as $tmp_lista_precio_venta_id)
              {
                  if (trim($tmp_lista_precio_venta_id) === trim($cadaselect[1])) { $lista_precio_venta_id_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->lista_precio_venta_id) === trim($cadaselect[1])) { $lista_precio_venta_id_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($lista_precio_venta_id_look))
          {
              $lista_precio_venta_id_look = $this->lista_precio_venta_id;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_lista_precio_venta_id\" class=\"css_lista_precio_venta_id_line\" style=\"" .  $sStyleReadLab_lista_precio_venta_id . "\">" . $this->form_format_readonly("lista_precio_venta_id", $this->form_encode_input($lista_precio_venta_id_look)) . "</span><span id=\"id_read_off_lista_precio_venta_id\" class=\"css_read_off_lista_precio_venta_id" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_lista_precio_venta_id . "\">";
   echo " <span id=\"idAjaxSelect_lista_precio_venta_id\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_lista_precio_venta_id_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_lista_precio_venta_id\" name=\"lista_precio_venta_id\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_lista_precio_venta_id'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;","Elija una opción") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->lista_precio_venta_id) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->lista_precio_venta_id)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_lista_precio_venta_id_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_lista_precio_venta_id_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['default_cliente']))
    {
        $this->nm_new_label['default_cliente'] = "Cliente por defecto";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $default_cliente = $this->default_cliente;
   $sStyleHidden_default_cliente = '';
   if (isset($this->nmgp_cmp_hidden['default_cliente']) && $this->nmgp_cmp_hidden['default_cliente'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['default_cliente']);
       $sStyleHidden_default_cliente = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_default_cliente = 'display: none;';
   $sStyleReadInp_default_cliente = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['default_cliente']) && $this->nmgp_cmp_readonly['default_cliente'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['default_cliente']);
       $sStyleReadLab_default_cliente = '';
       $sStyleReadInp_default_cliente = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['default_cliente']) && $this->nmgp_cmp_hidden['default_cliente'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="default_cliente" value="<?php echo $this->form_encode_input($default_cliente) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_default_cliente_line" id="hidden_field_data_default_cliente" style="<?php echo $sStyleHidden_default_cliente; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_default_cliente_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_default_cliente_label" style=""><span id="id_label_default_cliente"><?php echo $this->nm_new_label['default_cliente']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["default_cliente"]) &&  $this->nmgp_cmp_readonly["default_cliente"] == "on") { 

 ?>
<input type="hidden" name="default_cliente" value="<?php echo $this->form_encode_input($default_cliente) . "\">" . $default_cliente . ""; ?>
<?php } else { ?>

<?php
$aRecData['default_cliente'] = $this->default_cliente;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_default_cliente']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_default_cliente'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_default_cliente']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_default_cliente'] = array(); 
    }

   $old_value_default_cliente = $this->default_cliente;
   $old_value_servicio_domicilio = $this->servicio_domicilio;
   $old_value_tiempo_retraso = $this->tiempo_retraso;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("default_cliente");

   $unformatted_value_default_cliente = $this->default_cliente;
   $unformatted_value_servicio_domicilio = $this->servicio_domicilio;
   $unformatted_value_tiempo_retraso = $this->tiempo_retraso;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_cliente, identificacion + ' - ' + razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->default_cliente), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_cliente, concat(identificacion, ' - ', razon_social) FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->default_cliente), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_cliente, identificacion&' - '&razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->default_cliente), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_cliente, identificacion||' - '||razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->default_cliente), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_cliente, identificacion + ' - ' + razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->default_cliente), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_cliente, identificacion||' - '||razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->default_cliente), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   else
   {
       $nm_comando = "SELECT id_cliente, identificacion||' - '||razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->default_cliente), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }

   $this->default_cliente = $old_value_default_cliente;
   $this->servicio_domicilio = $old_value_servicio_domicilio;
   $this->tiempo_retraso = $old_value_tiempo_retraso;

   if ('' != $this->default_cliente && '' != $this->default_cliente && '' != $this->default_cliente && '' != $this->default_cliente && '' != $this->default_cliente && '' != $this->default_cliente && '' != $this->default_cliente)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_default_cliente'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_default_cliente])) ? $aLookup[0][$unformatted_value_default_cliente] : $this->default_cliente;
$default_cliente_look = (isset($aLookup[0][$unformatted_value_default_cliente])) ? $aLookup[0][$unformatted_value_default_cliente] : $this->default_cliente;
?>
<span id="id_read_on_default_cliente" class="sc-ui-readonly-default_cliente css_default_cliente_line" style="<?php echo $sStyleReadLab_default_cliente; ?>"><?php echo $this->form_format_readonly("default_cliente", str_replace("<", "&lt;", $default_cliente_look)); ?></span><span id="id_read_off_default_cliente" class="css_read_off_default_cliente<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_default_cliente; ?>">
 <input class="sc-js-input scFormObjectOdd css_default_cliente_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_default_cliente" type=text name="default_cliente" value="<?php echo $this->form_encode_input($default_cliente) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['default_cliente']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['default_cliente']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['default_cliente']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['default_cliente'] = $this->default_cliente;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_default_cliente']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_default_cliente'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_default_cliente']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_default_cliente'] = array(); 
    }

   $old_value_default_cliente = $this->default_cliente;
   $old_value_servicio_domicilio = $this->servicio_domicilio;
   $old_value_tiempo_retraso = $this->tiempo_retraso;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("default_cliente");

   $unformatted_value_default_cliente = $this->default_cliente;
   $unformatted_value_servicio_domicilio = $this->servicio_domicilio;
   $unformatted_value_tiempo_retraso = $this->tiempo_retraso;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_cliente, identificacion + ' - ' + razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->default_cliente), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_cliente, concat(identificacion, ' - ', razon_social) FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->default_cliente), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_cliente, identificacion&' - '&razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->default_cliente), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_cliente, identificacion||' - '||razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->default_cliente), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_cliente, identificacion + ' - ' + razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->default_cliente), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_cliente, identificacion||' - '||razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->default_cliente), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   else
   {
       $nm_comando = "SELECT id_cliente, identificacion||' - '||razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->default_cliente), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }

   $this->default_cliente = $old_value_default_cliente;
   $this->servicio_domicilio = $old_value_servicio_domicilio;
   $this->tiempo_retraso = $old_value_tiempo_retraso;

   if ('' != $this->default_cliente && '' != $this->default_cliente && '' != $this->default_cliente && '' != $this->default_cliente && '' != $this->default_cliente && '' != $this->default_cliente && '' != $this->default_cliente)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_default_cliente'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_default_cliente])) ? $aLookup[0][$unformatted_value_default_cliente] : '';
$default_cliente_look = (isset($aLookup[0][$unformatted_value_default_cliente])) ? $aLookup[0][$unformatted_value_default_cliente] : '';
?>
<select id="id_ac_default_cliente" class="scFormObjectOdd sc-ui-autocomp-default_cliente css_default_cliente_obj"><?php if ('' != $unformatted_value_default_cliente) { ?><option value="<?php echo $unformatted_value_default_cliente ?>" selected><?php echo $sAutocompValue ?></option><?php } ?></select></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_default_cliente_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_default_cliente_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['servicio_domicilio']))
    {
        $this->nm_new_label['servicio_domicilio'] = "Servicio Domicilio";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $servicio_domicilio = $this->servicio_domicilio;
   $sStyleHidden_servicio_domicilio = '';
   if (isset($this->nmgp_cmp_hidden['servicio_domicilio']) && $this->nmgp_cmp_hidden['servicio_domicilio'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['servicio_domicilio']);
       $sStyleHidden_servicio_domicilio = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_servicio_domicilio = 'display: none;';
   $sStyleReadInp_servicio_domicilio = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['servicio_domicilio']) && $this->nmgp_cmp_readonly['servicio_domicilio'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['servicio_domicilio']);
       $sStyleReadLab_servicio_domicilio = '';
       $sStyleReadInp_servicio_domicilio = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['servicio_domicilio']) && $this->nmgp_cmp_hidden['servicio_domicilio'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="servicio_domicilio" value="<?php echo $this->form_encode_input($servicio_domicilio) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_servicio_domicilio_line" id="hidden_field_data_servicio_domicilio" style="<?php echo $sStyleHidden_servicio_domicilio; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_servicio_domicilio_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_servicio_domicilio_label" style=""><span id="id_label_servicio_domicilio"><?php echo $this->nm_new_label['servicio_domicilio']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["servicio_domicilio"]) &&  $this->nmgp_cmp_readonly["servicio_domicilio"] == "on") { 

 ?>
<input type="hidden" name="servicio_domicilio" value="<?php echo $this->form_encode_input($servicio_domicilio) . "\">" . $servicio_domicilio . ""; ?>
<?php } else { ?>

<?php
$aRecData['servicio_domicilio'] = $this->servicio_domicilio;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_servicio_domicilio']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_servicio_domicilio'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_servicio_domicilio']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_servicio_domicilio'] = array(); 
    }

   $old_value_default_cliente = $this->default_cliente;
   $old_value_servicio_domicilio = $this->servicio_domicilio;
   $old_value_tiempo_retraso = $this->tiempo_retraso;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("servicio_domicilio");

   $unformatted_value_default_cliente = $this->default_cliente;
   $unformatted_value_servicio_domicilio = $this->servicio_domicilio;
   $unformatted_value_tiempo_retraso = $this->tiempo_retraso;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter + ' - ' + nombre FROM articulo WHERE (tipo_articulo = 3) AND idarticulo = " . substr($this->Db->qstr($this->servicio_domicilio), 1, -1) . " ORDER BY referencia_anter, ' - ', nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT idarticulo, concat(referencia_anter, ' - ', nombre) FROM articulo WHERE (tipo_articulo = 3) AND idarticulo = " . substr($this->Db->qstr($this->servicio_domicilio), 1, -1) . " ORDER BY referencia_anter, ' - ', nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter&' - '&nombre FROM articulo WHERE (tipo_articulo = 3) AND idarticulo = " . substr($this->Db->qstr($this->servicio_domicilio), 1, -1) . " ORDER BY referencia_anter, ' - ', nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' - '||nombre FROM articulo WHERE (tipo_articulo = 3) AND idarticulo = " . substr($this->Db->qstr($this->servicio_domicilio), 1, -1) . " ORDER BY referencia_anter, ' - ', nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter + ' - ' + nombre FROM articulo WHERE (tipo_articulo = 3) AND idarticulo = " . substr($this->Db->qstr($this->servicio_domicilio), 1, -1) . " ORDER BY referencia_anter, ' - ', nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' - '||nombre FROM articulo WHERE (tipo_articulo = 3) AND idarticulo = " . substr($this->Db->qstr($this->servicio_domicilio), 1, -1) . " ORDER BY referencia_anter, ' - ', nombre";
   }
   else
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' - '||nombre FROM articulo WHERE (tipo_articulo = 3) AND idarticulo = " . substr($this->Db->qstr($this->servicio_domicilio), 1, -1) . " ORDER BY referencia_anter, ' - ', nombre";
   }

   $this->default_cliente = $old_value_default_cliente;
   $this->servicio_domicilio = $old_value_servicio_domicilio;
   $this->tiempo_retraso = $old_value_tiempo_retraso;

   if ('' != $this->servicio_domicilio && '' != $this->servicio_domicilio && '' != $this->servicio_domicilio && '' != $this->servicio_domicilio && '' != $this->servicio_domicilio && '' != $this->servicio_domicilio && '' != $this->servicio_domicilio)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_servicio_domicilio'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_servicio_domicilio])) ? $aLookup[0][$unformatted_value_servicio_domicilio] : $this->servicio_domicilio;
$servicio_domicilio_look = (isset($aLookup[0][$unformatted_value_servicio_domicilio])) ? $aLookup[0][$unformatted_value_servicio_domicilio] : $this->servicio_domicilio;
?>
<span id="id_read_on_servicio_domicilio" class="sc-ui-readonly-servicio_domicilio css_servicio_domicilio_line" style="<?php echo $sStyleReadLab_servicio_domicilio; ?>"><?php echo $this->form_format_readonly("servicio_domicilio", str_replace("<", "&lt;", $servicio_domicilio_look)); ?></span><span id="id_read_off_servicio_domicilio" class="css_read_off_servicio_domicilio<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_servicio_domicilio; ?>">
 <input class="sc-js-input scFormObjectOdd css_servicio_domicilio_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_servicio_domicilio" type=text name="servicio_domicilio" value="<?php echo $this->form_encode_input($servicio_domicilio) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['servicio_domicilio']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['servicio_domicilio']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['servicio_domicilio']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['servicio_domicilio'] = $this->servicio_domicilio;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_servicio_domicilio']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_servicio_domicilio'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_servicio_domicilio']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_servicio_domicilio'] = array(); 
    }

   $old_value_default_cliente = $this->default_cliente;
   $old_value_servicio_domicilio = $this->servicio_domicilio;
   $old_value_tiempo_retraso = $this->tiempo_retraso;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("servicio_domicilio");

   $unformatted_value_default_cliente = $this->default_cliente;
   $unformatted_value_servicio_domicilio = $this->servicio_domicilio;
   $unformatted_value_tiempo_retraso = $this->tiempo_retraso;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter + ' - ' + nombre FROM articulo WHERE (tipo_articulo = 3) AND idarticulo = " . substr($this->Db->qstr($this->servicio_domicilio), 1, -1) . " ORDER BY referencia_anter, ' - ', nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT idarticulo, concat(referencia_anter, ' - ', nombre) FROM articulo WHERE (tipo_articulo = 3) AND idarticulo = " . substr($this->Db->qstr($this->servicio_domicilio), 1, -1) . " ORDER BY referencia_anter, ' - ', nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter&' - '&nombre FROM articulo WHERE (tipo_articulo = 3) AND idarticulo = " . substr($this->Db->qstr($this->servicio_domicilio), 1, -1) . " ORDER BY referencia_anter, ' - ', nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' - '||nombre FROM articulo WHERE (tipo_articulo = 3) AND idarticulo = " . substr($this->Db->qstr($this->servicio_domicilio), 1, -1) . " ORDER BY referencia_anter, ' - ', nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter + ' - ' + nombre FROM articulo WHERE (tipo_articulo = 3) AND idarticulo = " . substr($this->Db->qstr($this->servicio_domicilio), 1, -1) . " ORDER BY referencia_anter, ' - ', nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' - '||nombre FROM articulo WHERE (tipo_articulo = 3) AND idarticulo = " . substr($this->Db->qstr($this->servicio_domicilio), 1, -1) . " ORDER BY referencia_anter, ' - ', nombre";
   }
   else
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' - '||nombre FROM articulo WHERE (tipo_articulo = 3) AND idarticulo = " . substr($this->Db->qstr($this->servicio_domicilio), 1, -1) . " ORDER BY referencia_anter, ' - ', nombre";
   }

   $this->default_cliente = $old_value_default_cliente;
   $this->servicio_domicilio = $old_value_servicio_domicilio;
   $this->tiempo_retraso = $old_value_tiempo_retraso;

   if ('' != $this->servicio_domicilio && '' != $this->servicio_domicilio && '' != $this->servicio_domicilio && '' != $this->servicio_domicilio && '' != $this->servicio_domicilio && '' != $this->servicio_domicilio && '' != $this->servicio_domicilio)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_servicio_domicilio'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_servicio_domicilio])) ? $aLookup[0][$unformatted_value_servicio_domicilio] : '';
$servicio_domicilio_look = (isset($aLookup[0][$unformatted_value_servicio_domicilio])) ? $aLookup[0][$unformatted_value_servicio_domicilio] : '';
?>
<select id="id_ac_servicio_domicilio" class="scFormObjectOdd sc-ui-autocomp-servicio_domicilio css_servicio_domicilio_obj"><?php if ('' != $unformatted_value_servicio_domicilio) { ?><option value="<?php echo $unformatted_value_servicio_domicilio ?>" selected><?php echo $sAutocompValue ?></option><?php } ?></select></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_servicio_domicilio_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_servicio_domicilio_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['tiempo_retraso']))
    {
        $this->nm_new_label['tiempo_retraso'] = "Tiempo para retrasar pedido (MINUTOS)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tiempo_retraso = $this->tiempo_retraso;
   $sStyleHidden_tiempo_retraso = '';
   if (isset($this->nmgp_cmp_hidden['tiempo_retraso']) && $this->nmgp_cmp_hidden['tiempo_retraso'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tiempo_retraso']);
       $sStyleHidden_tiempo_retraso = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tiempo_retraso = 'display: none;';
   $sStyleReadInp_tiempo_retraso = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tiempo_retraso']) && $this->nmgp_cmp_readonly['tiempo_retraso'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tiempo_retraso']);
       $sStyleReadLab_tiempo_retraso = '';
       $sStyleReadInp_tiempo_retraso = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tiempo_retraso']) && $this->nmgp_cmp_hidden['tiempo_retraso'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="tiempo_retraso" value="<?php echo $this->form_encode_input($tiempo_retraso) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tiempo_retraso_line" id="hidden_field_data_tiempo_retraso" style="<?php echo $sStyleHidden_tiempo_retraso; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tiempo_retraso_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tiempo_retraso_label" style=""><span id="id_label_tiempo_retraso"><?php echo $this->nm_new_label['tiempo_retraso']; ?></span><span class="scFormPopupBubble" style="display: inline-block"><span class="scFormPopupTrigger"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "return false;", "return false;", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span><table class="scFormPopup"><tbody><?php
if (isset($_SESSION['scriptcase']['reg_conf']['html_dir']) && $_SESSION['scriptcase']['reg_conf']['html_dir'] == " DIR='RTL'") {
?>
<tr><td class="scFormPopupTopRight scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopLeft scFormPopupCorner"></td></tr><tr><td class="scFormPopupRight"></td><td class="scFormPopupContent">Establezca el tiempo que tiene que transcurrir <br />
para habilitar los pedidos que tenga hora de <br />
entrega. Durante ese tiempo el pedido no <br />
puede ser enviado a preparación</td><td class="scFormPopupLeft"></td></tr><tr><td class="scFormPopupBottomRight scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomLeft scFormPopupCorner"></td></tr><?php
} else {
?>
<tr><td class="scFormPopupTopLeft scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopRight scFormPopupCorner"></td></tr><tr><td class="scFormPopupLeft"></td><td class="scFormPopupContent">Establezca el tiempo que tiene que transcurrir <br />
para habilitar los pedidos que tenga hora de <br />
entrega. Durante ese tiempo el pedido no <br />
puede ser enviado a preparación</td><td class="scFormPopupRight"></td></tr><tr><td class="scFormPopupBottomLeft scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomRight scFormPopupCorner"></td></tr><?php
}
?>
</tbody></table></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tiempo_retraso"]) &&  $this->nmgp_cmp_readonly["tiempo_retraso"] == "on") { 

 ?>
<input type="hidden" name="tiempo_retraso" value="<?php echo $this->form_encode_input($tiempo_retraso) . "\">" . $tiempo_retraso . ""; ?>
<?php } else { ?>
<span id="id_read_on_tiempo_retraso" class="sc-ui-readonly-tiempo_retraso css_tiempo_retraso_line" style="<?php echo $sStyleReadLab_tiempo_retraso; ?>"><?php echo $this->form_format_readonly("tiempo_retraso", $this->form_encode_input($this->tiempo_retraso)); ?></span><span id="id_read_off_tiempo_retraso" class="css_read_off_tiempo_retraso<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_tiempo_retraso; ?>">
 <input class="sc-js-input scFormObjectOdd css_tiempo_retraso_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_tiempo_retraso" type=text name="tiempo_retraso" value="<?php echo $this->form_encode_input($tiempo_retraso) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['tiempo_retraso']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['tiempo_retraso']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['tiempo_retraso']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tiempo_retraso_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tiempo_retraso_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_tiempo_retraso_dumb = ('' == $sStyleHidden_tiempo_retraso) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_tiempo_retraso_dumb" style="<?php echo $sStyleHidden_tiempo_retraso_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_2"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_2"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_2" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['wa_server']))
   {
       $this->nm_new_label['wa_server'] = "¿Servidor?";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $wa_server = $this->wa_server;
   $sStyleHidden_wa_server = '';
   if (isset($this->nmgp_cmp_hidden['wa_server']) && $this->nmgp_cmp_hidden['wa_server'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['wa_server']);
       $sStyleHidden_wa_server = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_wa_server = 'display: none;';
   $sStyleReadInp_wa_server = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['wa_server']) && $this->nmgp_cmp_readonly['wa_server'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['wa_server']);
       $sStyleReadLab_wa_server = '';
       $sStyleReadInp_wa_server = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['wa_server']) && $this->nmgp_cmp_hidden['wa_server'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="wa_server" value="<?php echo $this->form_encode_input($this->wa_server) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_wa_server_line" id="hidden_field_data_wa_server" style="<?php echo $sStyleHidden_wa_server; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_wa_server_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_wa_server_label" style=""><span id="id_label_wa_server"><?php echo $this->nm_new_label['wa_server']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["wa_server"]) &&  $this->nmgp_cmp_readonly["wa_server"] == "on") { 

$wa_server_look = "";
 if ($this->wa_server == "WABA") { $wa_server_look .= "WABA" ;} 
 if ($this->wa_server == "MYZAP") { $wa_server_look .= "MYZAP" ;} 
 if (empty($wa_server_look)) { $wa_server_look = $this->wa_server; }
?>
<input type="hidden" name="wa_server" value="<?php echo $this->form_encode_input($wa_server) . "\">" . $wa_server_look . ""; ?>
<?php } else { ?>
<?php

$wa_server_look = "";
 if ($this->wa_server == "WABA") { $wa_server_look .= "WABA" ;} 
 if ($this->wa_server == "MYZAP") { $wa_server_look .= "MYZAP" ;} 
 if (empty($wa_server_look)) { $wa_server_look = $this->wa_server; }
?>
<span id="id_read_on_wa_server" class="css_wa_server_line"  style="<?php echo $sStyleReadLab_wa_server; ?>"><?php echo $this->form_format_readonly("wa_server", $this->form_encode_input($wa_server_look)); ?></span><span id="id_read_off_wa_server" class="css_read_off_wa_server<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_wa_server; ?>">
 <span id="idAjaxSelect_wa_server" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOdd css_wa_server_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_wa_server" name="wa_server" size="2" alt="{type: 'select', enterTab: false}">
 <option  value="WABA" <?php  if ($this->wa_server == "WABA") { echo " selected" ;} ?><?php  if (empty($this->wa_server)) { echo " selected" ;} ?>>WABA</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_wa_server'][] = 'WABA'; ?>
 <option  value="MYZAP" <?php  if ($this->wa_server == "MYZAP") { echo " selected" ;} ?>>MYZAP</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_wa_server'][] = 'MYZAP'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_wa_server_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_wa_server_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_wa_server_dumb = ('' == $sStyleHidden_wa_server) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_wa_server_dumb" style="<?php echo $sStyleHidden_wa_server_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_3"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_3"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_3" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['api_version']))
   {
       $this->nm_new_label['api_version'] = "API Version";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $api_version = $this->api_version;
   $sStyleHidden_api_version = '';
   if (isset($this->nmgp_cmp_hidden['api_version']) && $this->nmgp_cmp_hidden['api_version'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['api_version']);
       $sStyleHidden_api_version = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_api_version = 'display: none;';
   $sStyleReadInp_api_version = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['api_version']) && $this->nmgp_cmp_readonly['api_version'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['api_version']);
       $sStyleReadLab_api_version = '';
       $sStyleReadInp_api_version = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['api_version']) && $this->nmgp_cmp_hidden['api_version'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="api_version" value="<?php echo $this->form_encode_input($this->api_version) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_api_version_line" id="hidden_field_data_api_version" style="<?php echo $sStyleHidden_api_version; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_api_version_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_api_version_label" style=""><span id="id_label_api_version"><?php echo $this->nm_new_label['api_version']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["api_version"]) &&  $this->nmgp_cmp_readonly["api_version"] == "on") { 

$api_version_look = "";
 if ($this->api_version == "v15.0") { $api_version_look .= "v15.0" ;} 
 if (empty($api_version_look)) { $api_version_look = $this->api_version; }
?>
<input type="hidden" name="api_version" value="<?php echo $this->form_encode_input($api_version) . "\">" . $api_version_look . ""; ?>
<?php } else { ?>
<?php

$api_version_look = "";
 if ($this->api_version == "v15.0") { $api_version_look .= "v15.0" ;} 
 if (empty($api_version_look)) { $api_version_look = $this->api_version; }
?>
<span id="id_read_on_api_version" class="css_api_version_line"  style="<?php echo $sStyleReadLab_api_version; ?>"><?php echo $this->form_format_readonly("api_version", $this->form_encode_input($api_version_look)); ?></span><span id="id_read_off_api_version" class="css_read_off_api_version<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_api_version; ?>">
 <span id="idAjaxSelect_api_version" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOdd css_api_version_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_api_version" name="api_version" size="1" alt="{type: 'select', enterTab: false}">
 <option  value="v15.0" <?php  if ($this->api_version == "v15.0") { echo " selected" ;} ?><?php  if (empty($this->api_version)) { echo " selected" ;} ?>>v15.0</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_api_version'][] = 'v15.0'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_api_version_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_api_version_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['phone_number_id']))
    {
        $this->nm_new_label['phone_number_id'] = "ID numero celular";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $phone_number_id = $this->phone_number_id;
   $sStyleHidden_phone_number_id = '';
   if (isset($this->nmgp_cmp_hidden['phone_number_id']) && $this->nmgp_cmp_hidden['phone_number_id'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['phone_number_id']);
       $sStyleHidden_phone_number_id = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_phone_number_id = 'display: none;';
   $sStyleReadInp_phone_number_id = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['phone_number_id']) && $this->nmgp_cmp_readonly['phone_number_id'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['phone_number_id']);
       $sStyleReadLab_phone_number_id = '';
       $sStyleReadInp_phone_number_id = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['phone_number_id']) && $this->nmgp_cmp_hidden['phone_number_id'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="phone_number_id" value="<?php echo $this->form_encode_input($phone_number_id) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_phone_number_id_line" id="hidden_field_data_phone_number_id" style="<?php echo $sStyleHidden_phone_number_id; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_phone_number_id_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_phone_number_id_label" style=""><span id="id_label_phone_number_id"><?php echo $this->nm_new_label['phone_number_id']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["phone_number_id"]) &&  $this->nmgp_cmp_readonly["phone_number_id"] == "on") { 

 ?>
<input type="hidden" name="phone_number_id" value="<?php echo $this->form_encode_input($phone_number_id) . "\">" . $phone_number_id . ""; ?>
<?php } else { ?>
<span id="id_read_on_phone_number_id" class="sc-ui-readonly-phone_number_id css_phone_number_id_line" style="<?php echo $sStyleReadLab_phone_number_id; ?>"><?php echo $this->form_format_readonly("phone_number_id", $this->form_encode_input($this->phone_number_id)); ?></span><span id="id_read_off_phone_number_id" class="css_read_off_phone_number_id<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_phone_number_id; ?>">
 <input class="sc-js-input scFormObjectOdd css_phone_number_id_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_phone_number_id" type=text name="phone_number_id" value="<?php echo $this->form_encode_input($phone_number_id) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> maxlength=255 alt="{datatype: 'text', maxLength: 255, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_phone_number_id_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_phone_number_id_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['business_account_id']))
    {
        $this->nm_new_label['business_account_id'] = "ID cuenta business";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $business_account_id = $this->business_account_id;
   $sStyleHidden_business_account_id = '';
   if (isset($this->nmgp_cmp_hidden['business_account_id']) && $this->nmgp_cmp_hidden['business_account_id'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['business_account_id']);
       $sStyleHidden_business_account_id = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_business_account_id = 'display: none;';
   $sStyleReadInp_business_account_id = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['business_account_id']) && $this->nmgp_cmp_readonly['business_account_id'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['business_account_id']);
       $sStyleReadLab_business_account_id = '';
       $sStyleReadInp_business_account_id = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['business_account_id']) && $this->nmgp_cmp_hidden['business_account_id'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="business_account_id" value="<?php echo $this->form_encode_input($business_account_id) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_business_account_id_line" id="hidden_field_data_business_account_id" style="<?php echo $sStyleHidden_business_account_id; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_business_account_id_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_business_account_id_label" style=""><span id="id_label_business_account_id"><?php echo $this->nm_new_label['business_account_id']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["business_account_id"]) &&  $this->nmgp_cmp_readonly["business_account_id"] == "on") { 

 ?>
<input type="hidden" name="business_account_id" value="<?php echo $this->form_encode_input($business_account_id) . "\">" . $business_account_id . ""; ?>
<?php } else { ?>
<span id="id_read_on_business_account_id" class="sc-ui-readonly-business_account_id css_business_account_id_line" style="<?php echo $sStyleReadLab_business_account_id; ?>"><?php echo $this->form_format_readonly("business_account_id", $this->form_encode_input($this->business_account_id)); ?></span><span id="id_read_off_business_account_id" class="css_read_off_business_account_id<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_business_account_id; ?>">
 <input class="sc-js-input scFormObjectOdd css_business_account_id_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_business_account_id" type=text name="business_account_id" value="<?php echo $this->form_encode_input($business_account_id) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> maxlength=255 alt="{datatype: 'text', maxLength: 255, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_business_account_id_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_business_account_id_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_business_account_id_dumb = ('' == $sStyleHidden_business_account_id) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_business_account_id_dumb" style="<?php echo $sStyleHidden_business_account_id_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_4"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_4"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_4" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['sessionkey']))
    {
        $this->nm_new_label['sessionkey'] = "Session Key";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $sessionkey = $this->sessionkey;
   $sStyleHidden_sessionkey = '';
   if (isset($this->nmgp_cmp_hidden['sessionkey']) && $this->nmgp_cmp_hidden['sessionkey'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['sessionkey']);
       $sStyleHidden_sessionkey = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_sessionkey = 'display: none;';
   $sStyleReadInp_sessionkey = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['sessionkey']) && $this->nmgp_cmp_readonly['sessionkey'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['sessionkey']);
       $sStyleReadLab_sessionkey = '';
       $sStyleReadInp_sessionkey = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['sessionkey']) && $this->nmgp_cmp_hidden['sessionkey'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="sessionkey" value="<?php echo $this->form_encode_input($sessionkey) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_sessionkey_line" id="hidden_field_data_sessionkey" style="<?php echo $sStyleHidden_sessionkey; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_sessionkey_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_sessionkey_label" style=""><span id="id_label_sessionkey"><?php echo $this->nm_new_label['sessionkey']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["sessionkey"]) &&  $this->nmgp_cmp_readonly["sessionkey"] == "on") { 

 ?>
<input type="hidden" name="sessionkey" value="<?php echo $this->form_encode_input($sessionkey) . "\">" . $sessionkey . ""; ?>
<?php } else { ?>
<span id="id_read_on_sessionkey" class="sc-ui-readonly-sessionkey css_sessionkey_line" style="<?php echo $sStyleReadLab_sessionkey; ?>"><?php echo $this->form_format_readonly("sessionkey", $this->form_encode_input($this->sessionkey)); ?></span><span id="id_read_off_sessionkey" class="css_read_off_sessionkey<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_sessionkey; ?>">
 <input class="sc-js-input scFormObjectOdd css_sessionkey_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_sessionkey" type=text name="sessionkey" value="<?php echo $this->form_encode_input($sessionkey) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_sessionkey_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_sessionkey_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_sessionkey_dumb = ('' == $sStyleHidden_sessionkey) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_sessionkey_dumb" style="<?php echo $sStyleHidden_sessionkey_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_5"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_5"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_5" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf5\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>MEDIOS DE PAGO<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['medio_efectivo']))
   {
       $this->nm_new_label['medio_efectivo'] = "EFECTIVO";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $medio_efectivo = $this->medio_efectivo;
   $sStyleHidden_medio_efectivo = '';
   if (isset($this->nmgp_cmp_hidden['medio_efectivo']) && $this->nmgp_cmp_hidden['medio_efectivo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['medio_efectivo']);
       $sStyleHidden_medio_efectivo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_medio_efectivo = 'display: none;';
   $sStyleReadInp_medio_efectivo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['medio_efectivo']) && $this->nmgp_cmp_readonly['medio_efectivo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['medio_efectivo']);
       $sStyleReadLab_medio_efectivo = '';
       $sStyleReadInp_medio_efectivo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['medio_efectivo']) && $this->nmgp_cmp_hidden['medio_efectivo'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="medio_efectivo" value="<?php echo $this->form_encode_input($this->medio_efectivo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_medio_efectivo_line" id="hidden_field_data_medio_efectivo" style="<?php echo $sStyleHidden_medio_efectivo; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_medio_efectivo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_medio_efectivo_label" style=""><span id="id_label_medio_efectivo"><?php echo $this->nm_new_label['medio_efectivo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["medio_efectivo"]) &&  $this->nmgp_cmp_readonly["medio_efectivo"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_medio_efectivo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_medio_efectivo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_medio_efectivo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_medio_efectivo'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_medio_efectivo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_medio_efectivo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_medio_efectivo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_medio_efectivo'] = array(); 
    }

   $old_value_default_cliente = $this->default_cliente;
   $old_value_servicio_domicilio = $this->servicio_domicilio;
   $old_value_tiempo_retraso = $this->tiempo_retraso;
   $this->nm_tira_formatacao();


   $unformatted_value_default_cliente = $this->default_cliente;
   $unformatted_value_servicio_domicilio = $this->servicio_domicilio;
   $unformatted_value_tiempo_retraso = $this->tiempo_retraso;

   $nm_comando = "SELECT id_medio, nombre  FROM medios_pago";

   $this->default_cliente = $old_value_default_cliente;
   $this->servicio_domicilio = $old_value_servicio_domicilio;
   $this->tiempo_retraso = $old_value_tiempo_retraso;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_medio_efectivo'][] = $rs->fields[0];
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
   $medio_efectivo_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->medio_efectivo_1))
          {
              foreach ($this->medio_efectivo_1 as $tmp_medio_efectivo)
              {
                  if (trim($tmp_medio_efectivo) === trim($cadaselect[1])) { $medio_efectivo_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->medio_efectivo) === trim($cadaselect[1])) { $medio_efectivo_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="medio_efectivo" value="<?php echo $this->form_encode_input($medio_efectivo) . "\">" . $medio_efectivo_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_medio_efectivo();
   $x = 0 ; 
   $medio_efectivo_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->medio_efectivo_1))
          {
              foreach ($this->medio_efectivo_1 as $tmp_medio_efectivo)
              {
                  if (trim($tmp_medio_efectivo) === trim($cadaselect[1])) { $medio_efectivo_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->medio_efectivo) === trim($cadaselect[1])) { $medio_efectivo_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($medio_efectivo_look))
          {
              $medio_efectivo_look = $this->medio_efectivo;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_medio_efectivo\" class=\"css_medio_efectivo_line\" style=\"" .  $sStyleReadLab_medio_efectivo . "\">" . $this->form_format_readonly("medio_efectivo", $this->form_encode_input($medio_efectivo_look)) . "</span><span id=\"id_read_off_medio_efectivo\" class=\"css_read_off_medio_efectivo" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_medio_efectivo . "\">";
   echo " <span id=\"idAjaxSelect_medio_efectivo\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_medio_efectivo_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_medio_efectivo\" name=\"medio_efectivo\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_medio_efectivo'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;","Elija un medio") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->medio_efectivo) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->medio_efectivo)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_medio_efectivo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_medio_efectivo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['medio_datafono']))
   {
       $this->nm_new_label['medio_datafono'] = "DATÁFONO";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $medio_datafono = $this->medio_datafono;
   $sStyleHidden_medio_datafono = '';
   if (isset($this->nmgp_cmp_hidden['medio_datafono']) && $this->nmgp_cmp_hidden['medio_datafono'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['medio_datafono']);
       $sStyleHidden_medio_datafono = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_medio_datafono = 'display: none;';
   $sStyleReadInp_medio_datafono = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['medio_datafono']) && $this->nmgp_cmp_readonly['medio_datafono'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['medio_datafono']);
       $sStyleReadLab_medio_datafono = '';
       $sStyleReadInp_medio_datafono = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['medio_datafono']) && $this->nmgp_cmp_hidden['medio_datafono'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="medio_datafono" value="<?php echo $this->form_encode_input($this->medio_datafono) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_medio_datafono_line" id="hidden_field_data_medio_datafono" style="<?php echo $sStyleHidden_medio_datafono; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_medio_datafono_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_medio_datafono_label" style=""><span id="id_label_medio_datafono"><?php echo $this->nm_new_label['medio_datafono']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["medio_datafono"]) &&  $this->nmgp_cmp_readonly["medio_datafono"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_medio_datafono']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_medio_datafono'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_medio_datafono']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_medio_datafono'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_medio_datafono']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_medio_datafono'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_medio_datafono']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_medio_datafono'] = array(); 
    }

   $old_value_default_cliente = $this->default_cliente;
   $old_value_servicio_domicilio = $this->servicio_domicilio;
   $old_value_tiempo_retraso = $this->tiempo_retraso;
   $this->nm_tira_formatacao();


   $unformatted_value_default_cliente = $this->default_cliente;
   $unformatted_value_servicio_domicilio = $this->servicio_domicilio;
   $unformatted_value_tiempo_retraso = $this->tiempo_retraso;

   $nm_comando = "SELECT id_medio, nombre  FROM medios_pago";

   $this->default_cliente = $old_value_default_cliente;
   $this->servicio_domicilio = $old_value_servicio_domicilio;
   $this->tiempo_retraso = $old_value_tiempo_retraso;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_medio_datafono'][] = $rs->fields[0];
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
   $medio_datafono_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->medio_datafono_1))
          {
              foreach ($this->medio_datafono_1 as $tmp_medio_datafono)
              {
                  if (trim($tmp_medio_datafono) === trim($cadaselect[1])) { $medio_datafono_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->medio_datafono) === trim($cadaselect[1])) { $medio_datafono_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="medio_datafono" value="<?php echo $this->form_encode_input($medio_datafono) . "\">" . $medio_datafono_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_medio_datafono();
   $x = 0 ; 
   $medio_datafono_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->medio_datafono_1))
          {
              foreach ($this->medio_datafono_1 as $tmp_medio_datafono)
              {
                  if (trim($tmp_medio_datafono) === trim($cadaselect[1])) { $medio_datafono_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->medio_datafono) === trim($cadaselect[1])) { $medio_datafono_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($medio_datafono_look))
          {
              $medio_datafono_look = $this->medio_datafono;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_medio_datafono\" class=\"css_medio_datafono_line\" style=\"" .  $sStyleReadLab_medio_datafono . "\">" . $this->form_format_readonly("medio_datafono", $this->form_encode_input($medio_datafono_look)) . "</span><span id=\"id_read_off_medio_datafono\" class=\"css_read_off_medio_datafono" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_medio_datafono . "\">";
   echo " <span id=\"idAjaxSelect_medio_datafono\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_medio_datafono_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_medio_datafono\" name=\"medio_datafono\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_medio_datafono'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;","Elija un medio") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->medio_datafono) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->medio_datafono)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_medio_datafono_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_medio_datafono_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_medio_datafono_dumb = ('' == $sStyleHidden_medio_datafono) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_medio_datafono_dumb" style="<?php echo $sStyleHidden_medio_datafono_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_6"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_6"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_6" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['medio_transferencia']))
   {
       $this->nm_new_label['medio_transferencia'] = "TRANSFERENCIA";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $medio_transferencia = $this->medio_transferencia;
   $sStyleHidden_medio_transferencia = '';
   if (isset($this->nmgp_cmp_hidden['medio_transferencia']) && $this->nmgp_cmp_hidden['medio_transferencia'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['medio_transferencia']);
       $sStyleHidden_medio_transferencia = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_medio_transferencia = 'display: none;';
   $sStyleReadInp_medio_transferencia = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['medio_transferencia']) && $this->nmgp_cmp_readonly['medio_transferencia'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['medio_transferencia']);
       $sStyleReadLab_medio_transferencia = '';
       $sStyleReadInp_medio_transferencia = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['medio_transferencia']) && $this->nmgp_cmp_hidden['medio_transferencia'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="medio_transferencia" value="<?php echo $this->form_encode_input($this->medio_transferencia) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_medio_transferencia_line" id="hidden_field_data_medio_transferencia" style="<?php echo $sStyleHidden_medio_transferencia; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_medio_transferencia_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_medio_transferencia_label" style=""><span id="id_label_medio_transferencia"><?php echo $this->nm_new_label['medio_transferencia']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["medio_transferencia"]) &&  $this->nmgp_cmp_readonly["medio_transferencia"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_medio_transferencia']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_medio_transferencia'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_medio_transferencia']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_medio_transferencia'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_medio_transferencia']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_medio_transferencia'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_medio_transferencia']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_medio_transferencia'] = array(); 
    }

   $old_value_default_cliente = $this->default_cliente;
   $old_value_servicio_domicilio = $this->servicio_domicilio;
   $old_value_tiempo_retraso = $this->tiempo_retraso;
   $this->nm_tira_formatacao();


   $unformatted_value_default_cliente = $this->default_cliente;
   $unformatted_value_servicio_domicilio = $this->servicio_domicilio;
   $unformatted_value_tiempo_retraso = $this->tiempo_retraso;

   $nm_comando = "SELECT id_medio, nombre  FROM medios_pago";

   $this->default_cliente = $old_value_default_cliente;
   $this->servicio_domicilio = $old_value_servicio_domicilio;
   $this->tiempo_retraso = $old_value_tiempo_retraso;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_medio_transferencia'][] = $rs->fields[0];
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
   $medio_transferencia_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->medio_transferencia_1))
          {
              foreach ($this->medio_transferencia_1 as $tmp_medio_transferencia)
              {
                  if (trim($tmp_medio_transferencia) === trim($cadaselect[1])) { $medio_transferencia_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->medio_transferencia) === trim($cadaselect[1])) { $medio_transferencia_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="medio_transferencia" value="<?php echo $this->form_encode_input($medio_transferencia) . "\">" . $medio_transferencia_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_medio_transferencia();
   $x = 0 ; 
   $medio_transferencia_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->medio_transferencia_1))
          {
              foreach ($this->medio_transferencia_1 as $tmp_medio_transferencia)
              {
                  if (trim($tmp_medio_transferencia) === trim($cadaselect[1])) { $medio_transferencia_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->medio_transferencia) === trim($cadaselect[1])) { $medio_transferencia_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($medio_transferencia_look))
          {
              $medio_transferencia_look = $this->medio_transferencia;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_medio_transferencia\" class=\"css_medio_transferencia_line\" style=\"" .  $sStyleReadLab_medio_transferencia . "\">" . $this->form_format_readonly("medio_transferencia", $this->form_encode_input($medio_transferencia_look)) . "</span><span id=\"id_read_off_medio_transferencia\" class=\"css_read_off_medio_transferencia" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_medio_transferencia . "\">";
   echo " <span id=\"idAjaxSelect_medio_transferencia\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_medio_transferencia_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_medio_transferencia\" name=\"medio_transferencia\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_medio_transferencia'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;","Elija un medio") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->medio_transferencia) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->medio_transferencia)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_medio_transferencia_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_medio_transferencia_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['cuenta_transferencia']))
   {
       $this->nm_new_label['cuenta_transferencia'] = "CUENTA";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cuenta_transferencia = $this->cuenta_transferencia;
   $sStyleHidden_cuenta_transferencia = '';
   if (isset($this->nmgp_cmp_hidden['cuenta_transferencia']) && $this->nmgp_cmp_hidden['cuenta_transferencia'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cuenta_transferencia']);
       $sStyleHidden_cuenta_transferencia = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cuenta_transferencia = 'display: none;';
   $sStyleReadInp_cuenta_transferencia = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cuenta_transferencia']) && $this->nmgp_cmp_readonly['cuenta_transferencia'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cuenta_transferencia']);
       $sStyleReadLab_cuenta_transferencia = '';
       $sStyleReadInp_cuenta_transferencia = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cuenta_transferencia']) && $this->nmgp_cmp_hidden['cuenta_transferencia'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="cuenta_transferencia" value="<?php echo $this->form_encode_input($this->cuenta_transferencia) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cuenta_transferencia_line" id="hidden_field_data_cuenta_transferencia" style="<?php echo $sStyleHidden_cuenta_transferencia; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cuenta_transferencia_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cuenta_transferencia_label" style=""><span id="id_label_cuenta_transferencia"><?php echo $this->nm_new_label['cuenta_transferencia']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cuenta_transferencia"]) &&  $this->nmgp_cmp_readonly["cuenta_transferencia"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_cuenta_transferencia']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_cuenta_transferencia'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_cuenta_transferencia']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_cuenta_transferencia'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_cuenta_transferencia']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_cuenta_transferencia'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_cuenta_transferencia']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_cuenta_transferencia'] = array(); 
    }

   $old_value_default_cliente = $this->default_cliente;
   $old_value_servicio_domicilio = $this->servicio_domicilio;
   $old_value_tiempo_retraso = $this->tiempo_retraso;
   $this->nm_tira_formatacao();


   $unformatted_value_default_cliente = $this->default_cliente;
   $unformatted_value_servicio_domicilio = $this->servicio_domicilio;
   $unformatted_value_tiempo_retraso = $this->tiempo_retraso;

   $nm_comando = "SELECT id_cuenta, concat(numero_cuenta, ' - ', nombre)  FROM cuentas_bancarias  WHERE activa = 1 AND transfer = 1";

   $this->default_cliente = $old_value_default_cliente;
   $this->servicio_domicilio = $old_value_servicio_domicilio;
   $this->tiempo_retraso = $old_value_tiempo_retraso;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_cuenta_transferencia'][] = $rs->fields[0];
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
   $cuenta_transferencia_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->cuenta_transferencia_1))
          {
              foreach ($this->cuenta_transferencia_1 as $tmp_cuenta_transferencia)
              {
                  if (trim($tmp_cuenta_transferencia) === trim($cadaselect[1])) { $cuenta_transferencia_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->cuenta_transferencia) === trim($cadaselect[1])) { $cuenta_transferencia_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="cuenta_transferencia" value="<?php echo $this->form_encode_input($cuenta_transferencia) . "\">" . $cuenta_transferencia_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_cuenta_transferencia();
   $x = 0 ; 
   $cuenta_transferencia_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->cuenta_transferencia_1))
          {
              foreach ($this->cuenta_transferencia_1 as $tmp_cuenta_transferencia)
              {
                  if (trim($tmp_cuenta_transferencia) === trim($cadaselect[1])) { $cuenta_transferencia_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->cuenta_transferencia) === trim($cadaselect[1])) { $cuenta_transferencia_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($cuenta_transferencia_look))
          {
              $cuenta_transferencia_look = $this->cuenta_transferencia;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_cuenta_transferencia\" class=\"css_cuenta_transferencia_line\" style=\"" .  $sStyleReadLab_cuenta_transferencia . "\">" . $this->form_format_readonly("cuenta_transferencia", $this->form_encode_input($cuenta_transferencia_look)) . "</span><span id=\"id_read_off_cuenta_transferencia\" class=\"css_read_off_cuenta_transferencia" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_cuenta_transferencia . "\">";
   echo " <span id=\"idAjaxSelect_cuenta_transferencia\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_cuenta_transferencia_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_cuenta_transferencia\" name=\"cuenta_transferencia\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['Lookup_cuenta_transferencia'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;","Elija una cuenta") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->cuenta_transferencia) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->cuenta_transferencia)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cuenta_transferencia_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cuenta_transferencia_text"></span></td></tr></table></td></tr></table> </TD>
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
<tr><td>
<?php
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['run_iframe'] != "R")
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
?> 
     </td> 
     <td nowrap align="center" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['first'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "binicio", "scBtnFn_sys_format_ini()", "scBtnFn_sys_format_ini()", "sc_b_ini_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-25", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['back'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bretorna", "scBtnFn_sys_format_ret()", "scBtnFn_sys_format_ret()", "sc_b_ret_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-26", "", "");?>
 
<?php
        $NM_btn = true;
    }
if ($opcao_botoes != "novo" && $this->nmgp_botoes['navpage'] == "on")
{
?> 
     <span nowrap id="sc_b_navpage_b" class="scFormToolbarPadding"></span> 
<?php 
}
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['forward'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bavanca", "scBtnFn_sys_format_ava()", "scBtnFn_sys_format_ava()", "sc_b_avc_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-27", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['last'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bfinal", "scBtnFn_sys_format_fim()", "scBtnFn_sys_format_fim()", "sc_b_fim_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-28", "", "");?>
 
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['run_iframe'] != "R")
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
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['run_iframe'] != "F") { if ('parcial' == $this->form_paginacao) {?><script>summary_atualiza(<?php echo ($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['reg_start'] + 1). ", " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['reg_qtd'] . ", " . ($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['total'] + 1)?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['run_iframe'] != "F") { if ('total' == $this->form_paginacao) {?><script>summary_atualiza(1, <?php echo $this->sc_max_reg . ", " . $this->sc_max_reg?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['run_iframe'] != "F") { ?><script>navpage_atualiza('<?php echo $this->SC_nav_page ?>');</script><?php } ?>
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
  $nm_sc_blocos_da_pag = array(0,1,2,3,4,5,6);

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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("form_config_webservices_mob");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("form_config_webservices_mob");
 parent.scAjaxDetailHeight("form_config_webservices_mob", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("form_config_webservices_mob", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("form_config_webservices_mob", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['sc_modal'])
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
	function scBtnFn_sys_format_exc() {
		if ($("#sc_b_del_t.sc-unique-btn-1").length && $("#sc_b_del_t.sc-unique-btn-1").is(":visible")) {
			nm_atualiza ('excluir');
			 return;
		}
		if ($("#sc_b_del_t.sc-unique-btn-15").length && $("#sc_b_del_t.sc-unique-btn-15").is(":visible")) {
			nm_atualiza ('excluir');
			 return;
		}
	}
	function scBtnFn_sys_format_alt() {
		if ($("#sc_b_upd_t.sc-unique-btn-2").length && $("#sc_b_upd_t.sc-unique-btn-2").is(":visible")) {
			nm_atualiza ('alterar');
			 return;
		}
		if ($("#sc_b_upd_t.sc-unique-btn-16").length && $("#sc_b_upd_t.sc-unique-btn-16").is(":visible")) {
			nm_atualiza ('alterar');
			 return;
		}
	}
	function scBtnFn_sys_format_inc() {
		if ($("#sc_b_new_t.sc-unique-btn-3").length && $("#sc_b_new_t.sc-unique-btn-3").is(":visible")) {
			nm_move ('novo');
			 return;
		}
		if ($("#sc_b_ins_t.sc-unique-btn-4").length && $("#sc_b_ins_t.sc-unique-btn-4").is(":visible")) {
			nm_atualiza ('incluir');
			 return;
		}
		if ($("#sc_b_new_t.sc-unique-btn-17").length && $("#sc_b_new_t.sc-unique-btn-17").is(":visible")) {
			nm_move ('novo');
			 return;
		}
		if ($("#sc_b_ins_t.sc-unique-btn-18").length && $("#sc_b_ins_t.sc-unique-btn-18").is(":visible")) {
			nm_atualiza ('incluir');
			 return;
		}
	}
	function scBtnFn_sys_format_cnl() {
		if ($("#sc_b_sai_t.sc-unique-btn-5").length && $("#sc_b_sai_t.sc-unique-btn-5").is(":visible")) {
			<?php echo $this->NM_cancel_insert_new ?> document.F5.submit();
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-19").length && $("#sc_b_sai_t.sc-unique-btn-19").is(":visible")) {
			<?php echo $this->NM_cancel_insert_new ?> document.F5.submit();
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
		if ($("#sc_b_sai_t.sc-unique-btn-6").length && $("#sc_b_sai_t.sc-unique-btn-6").is(":visible")) {
			scFormClose_F5('<?php echo $nm_url_saida; ?>');
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-7").length && $("#sc_b_sai_t.sc-unique-btn-7").is(":visible")) {
			scFormClose_F5('<?php echo $nm_url_saida; ?>');
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-8").length && $("#sc_b_sai_t.sc-unique-btn-8").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-9").length && $("#sc_b_sai_t.sc-unique-btn-9").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-10").length && $("#sc_b_sai_t.sc-unique-btn-10").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-20").length && $("#sc_b_sai_t.sc-unique-btn-20").is(":visible")) {
			scFormClose_F5('<?php echo $nm_url_saida; ?>');
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-21").length && $("#sc_b_sai_t.sc-unique-btn-21").is(":visible")) {
			scFormClose_F5('<?php echo $nm_url_saida; ?>');
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-22").length && $("#sc_b_sai_t.sc-unique-btn-22").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-23").length && $("#sc_b_sai_t.sc-unique-btn-23").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-24").length && $("#sc_b_sai_t.sc-unique-btn-24").is(":visible")) {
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
		if ($("#sc_b_ini_b.sc-unique-btn-11").length && $("#sc_b_ini_b.sc-unique-btn-11").is(":visible")) {
			nm_move ('inicio');
			 return;
		}
		if ($("#sc_b_ini_b.sc-unique-btn-25").length && $("#sc_b_ini_b.sc-unique-btn-25").is(":visible")) {
			nm_move ('inicio');
			 return;
		}
	}
	function scBtnFn_sys_format_ret() {
		if ($("#sc_b_ret_b.sc-unique-btn-12").length && $("#sc_b_ret_b.sc-unique-btn-12").is(":visible")) {
			nm_move ('retorna');
			 return;
		}
		if ($("#sc_b_ret_b.sc-unique-btn-26").length && $("#sc_b_ret_b.sc-unique-btn-26").is(":visible")) {
			nm_move ('retorna');
			 return;
		}
	}
	function scBtnFn_sys_format_ava() {
		if ($("#sc_b_avc_b.sc-unique-btn-13").length && $("#sc_b_avc_b.sc-unique-btn-13").is(":visible")) {
			nm_move ('avanca');
			 return;
		}
		if ($("#sc_b_avc_b.sc-unique-btn-27").length && $("#sc_b_avc_b.sc-unique-btn-27").is(":visible")) {
			nm_move ('avanca');
			 return;
		}
	}
	function scBtnFn_sys_format_fim() {
		if ($("#sc_b_fim_b.sc-unique-btn-14").length && $("#sc_b_fim_b.sc-unique-btn-14").is(":visible")) {
			nm_move ('final');
			 return;
		}
		if ($("#sc_b_fim_b.sc-unique-btn-28").length && $("#sc_b_fim_b.sc-unique-btn-28").is(":visible")) {
			nm_move ('final');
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
<?php
$_SESSION['sc_session'][$this->Ini->sc_page]['form_config_webservices_mob']['buttonStatus'] = $this->nmgp_botoes;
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
