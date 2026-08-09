<?php
class gs_form_planes_form extends gs_form_planes_apl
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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmi_title'] . " gs_planes"); } else { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmu_title'] . " gs_planes"); } ?></TITLE>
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
if ($this->Embutida_form && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_planes']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_planes']['sc_modal'] && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_planes']['sc_redir_atualiz']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_planes']['sc_redir_atualiz'] == 'ok')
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
<style type="text/css">
	.sc.switch {
		position: relative;
		display: inline-flex;
	}

	.sc.switch span {
		display: inline-block;
		margin-right: 5px;
	}

	.sc.switch span {
		background: #DFDFDF;
		width: 22px;
		height: 14px;
		display: block;
		position: relative;
		top: 0px;
		left: 0;
		border-radius: 15px;
		padding: 0 3px;
		transition: all .2s linear;
		box-shadow: 0px 0px 2px rgba(164, 164, 164, 0.8) inset;
	}

	.sc.switch span:before {
		content: '\2713';
		display: inline-block;
		color: white;
		font-size: 10px;
		z-index: 0;
		position: absolute;
		top: 0;
		left: 4px;
	}

	.sc.switch span:after {
		content: '';
		background: white;
		width: 12px;
		height: 12px;
		display: block;
		position: absolute;
		top: 1px;
		left: 1px;
		border-radius: 15px;
		transition: all .2s linear;
		z-index: 1;
	}

	.sc.switch input {
		margin-right: 10px;
		cursor: pointer;
		z-index: 2;
		position: absolute;
		left: 0;
		top: 0;
		width: 100%;
		height: 100%;
		opacity: 0;
		margin: 0;
		padding: 0;
	}

	.sc.switch input:disabled + span {
		opacity: 0.35;
	}

	.sc.switch input:checked + span {
		background: #66AFE9;
	}

	.sc.switch input:checked + span:after {
		left: calc(100% - 1px);
		transform: translateX(-100%);
	}

	.sc.radio {
		position: relative;
		display: inline-flex;
	}

	.sc.radio span {
		display: inline-block;
		margin-right: 5px;
	}

	.sc.radio span {
		background: #ffffff;
		border: 1px solid #66AFE9;
		width: 12px;
		height: 12px;
		display: block;
		position: relative;
		top: 0px;
		left: 0;
		border-radius: 15px;
		transition: all .2s;
		box-shadow: 0px 0px 2px rgba(164, 164, 164, 0.8) inset;
	}

	.sc.radio span:after {
		content: '';
		background: #66AFE9;
		width: 12px;
		height: 12px;
		display: block;
		position: absolute;
		top: 0;
		left: 0;
		border-radius: 15px;
		transition: all .2s;
		z-index: 1;
		transform: scale(0);
	}

	.sc.radio input {
		cursor: pointer;
		z-index: 2;
		position: absolute;
		left: 0;
		top: 0;
		width: 100%;
		height: 100%;
		opacity: 0;
		margin: 0;
		padding: 0;
	}

	.sc.radio input:disabled + span {
		opacity: 0.35;
	}

	.sc.radio input:checked + span {
		background: #66AFE9;
	}

	.sc.radio input:checked + span:after {
		transform: translateX(-100%);
		transform: scale(1);
	}
</style>
<link rel="stylesheet" href="<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/select2/css/select2.min.css" type="text/css" />
<script type="text/javascript" src="<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/select2/js/select2.full.min.js"></script>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>scInput.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.scInput.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.scInput2.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.fieldSelection.js"></SCRIPT>
 <?php
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_planes']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>gs_form_planes/gs_form_planes_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("gs_form_planes_sajax_js.php");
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
function navpage_atualiza(str_navpage)
{
    if (document.getElementById("sc_b_navpage_b")) document.getElementById("sc_b_navpage_b").innerHTML = str_navpage;
}
<?php

include_once('gs_form_planes_jquery.php');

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
  }
 }

 function changeImgName(imgOld, imgNew) {
   var aOld = imgOld.split("/");
   aOld.pop();
   aOld.push(imgNew);
   return aOld.join("/");
 }

 function addAutocomplete(elem) {

  var iSeq_producto_ = $(".sc-ui-autocomp-producto_", elem).attr("id").substr(15);

  $(".sc-ui-autocomp-producto_", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "producto_" != sId ? sId.substr(9) : "";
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
    url: "gs_form_planes.php",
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
      nmgp_parms: "NM_ajax_opcao?#?autocomp_producto_",
      script_case_init: document.F2.script_case_init.value
     }
     return query;
    }
   }
  }).on("change", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("change");
  }).on("select2:open", function(e) {
   var sId = $(this).attr("id").substr(6), sRow = "producto_" != sId ? sId.substr(9) : "";
   sc_gs_form_planes_producto__onfocus("id_sc_field_" + sId, sRow);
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
$str_iframe_body = 'margin-left: 0px; margin-right: 0px; margin-top: 0px; margin-bottom: 0px;';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_planes']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_planes']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_planes']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_planes']['recarga'];
}
if ('novo' == $opcao_botoes && $this->Embutida_form)
{
    $opcao_botoes = 'inicio';
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_planes']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_planes']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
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
 include_once("gs_form_planes_js0.php");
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
$_SESSION['scriptcase']['error_span_title']['gs_form_planes'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['gs_form_planes'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
  if ($this->nmgp_form_empty)
  {
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_planes']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_planes']['empty_filter'] = true;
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

    <TD class="scFormLabelOddMult" style="display: none;" <?php echo $Col_span ?>> &nbsp; </TD>
   
   <?php if ($this->Embutida_form && $this->nmgp_botoes['insert'] == "on") {?>
    <TD class="scFormLabelOddMult"  width="10">  </TD>
   <?php }?>
   <?php if ($this->Embutida_form && $this->nmgp_botoes['insert'] != "on") {?>
    <TD class="scFormLabelOddMult"  width="10"> &nbsp; </TD>
   <?php }?>
   <?php if (isset($this->nmgp_cmp_hidden['producto_']) && $this->nmgp_cmp_hidden['producto_'] == 'off') { $sStyleHidden_producto_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['producto_']) || $this->nmgp_cmp_hidden['producto_'] == 'on') {
      if (!isset($this->nm_new_label['producto_'])) {
          $this->nm_new_label['producto_'] = "Plan"; } ?>

    <TD class="scFormLabelOddMult css_producto__label" id="hidden_field_label_producto_" style="<?php echo $sStyleHidden_producto_; ?>" > <?php echo $this->nm_new_label['producto_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['num_afiliados_']) && $this->nmgp_cmp_hidden['num_afiliados_'] == 'off') { $sStyleHidden_num_afiliados_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['num_afiliados_']) || $this->nmgp_cmp_hidden['num_afiliados_'] == 'on') {
      if (!isset($this->nm_new_label['num_afiliados_'])) {
          $this->nm_new_label['num_afiliados_'] = "Número Beneficiarios"; } ?>

    <TD class="scFormLabelOddMult css_num_afiliados__label" id="hidden_field_label_num_afiliados_" style="<?php echo $sStyleHidden_num_afiliados_; ?>" > <?php echo $this->nm_new_label['num_afiliados_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['valor_anual_']) && $this->nmgp_cmp_hidden['valor_anual_'] == 'off') { $sStyleHidden_valor_anual_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['valor_anual_']) || $this->nmgp_cmp_hidden['valor_anual_'] == 'on') {
      if (!isset($this->nm_new_label['valor_anual_'])) {
          $this->nm_new_label['valor_anual_'] = "Valor Anual"; } ?>

    <TD class="scFormLabelOddMult css_valor_anual__label" id="hidden_field_label_valor_anual_" style="<?php echo $sStyleHidden_valor_anual_; ?>" > <?php echo $this->nm_new_label['valor_anual_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['valor_mensual_']) && $this->nmgp_cmp_hidden['valor_mensual_'] == 'off') { $sStyleHidden_valor_mensual_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['valor_mensual_']) || $this->nmgp_cmp_hidden['valor_mensual_'] == 'on') {
      if (!isset($this->nm_new_label['valor_mensual_'])) {
          $this->nm_new_label['valor_mensual_'] = "Valor Mensual"; } ?>

    <TD class="scFormLabelOddMult css_valor_mensual__label" id="hidden_field_label_valor_mensual_" style="<?php echo $sStyleHidden_valor_mensual_; ?>" > <?php echo $this->nm_new_label['valor_mensual_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['descripcion_']) && $this->nmgp_cmp_hidden['descripcion_'] == 'off') { $sStyleHidden_descripcion_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['descripcion_']) || $this->nmgp_cmp_hidden['descripcion_'] == 'on') {
      if (!isset($this->nm_new_label['descripcion_'])) {
          $this->nm_new_label['descripcion_'] = "Descripcion"; } ?>

    <TD class="scFormLabelOddMult css_descripcion__label" id="hidden_field_label_descripcion_" style="<?php echo $sStyleHidden_descripcion_; ?>" > <?php echo $this->nm_new_label['descripcion_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['periodicidad_']) && $this->nmgp_cmp_hidden['periodicidad_'] == 'off') { $sStyleHidden_periodicidad_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['periodicidad_']) || $this->nmgp_cmp_hidden['periodicidad_'] == 'on') {
      if (!isset($this->nm_new_label['periodicidad_'])) {
          $this->nm_new_label['periodicidad_'] = "Periodicidad"; } ?>

    <TD class="scFormLabelOddMult css_periodicidad__label" id="hidden_field_label_periodicidad_" style="<?php echo $sStyleHidden_periodicidad_; ?>" > <?php echo $this->nm_new_label['periodicidad_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['in_treli_']) && $this->nmgp_cmp_hidden['in_treli_'] == 'off') { $sStyleHidden_in_treli_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['in_treli_']) || $this->nmgp_cmp_hidden['in_treli_'] == 'on') {
      if (!isset($this->nm_new_label['in_treli_'])) {
          $this->nm_new_label['in_treli_'] = ""; } ?>

    <TD class="scFormLabelOddMult css_in_treli__label" id="hidden_field_label_in_treli_" style="<?php echo $sStyleHidden_in_treli_; ?>" > <?php echo $this->nm_new_label['in_treli_'] ?> </TD>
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
       $iStart = sizeof($this->form_vert_gs_form_planes);
       $guarda_nmgp_opcao = $this->nmgp_opcao;
       $guarda_form_vert_gs_form_planes = $this->form_vert_gs_form_planes;
       $this->nmgp_opcao = 'novo';
   } 
   if ($this->Embutida_form && empty($this->form_vert_gs_form_planes))
   {
       $sc_seq_vert = 0;
   }
   foreach ($this->form_vert_gs_form_planes as $sc_seq_vert => $sc_lixo)
   {
       $this->loadRecordState($sc_seq_vert);
       $this->id_plan_ = $this->form_vert_gs_form_planes[$sc_seq_vert]['id_plan_'];
       $this->afiliacion_id_ = $this->form_vert_gs_form_planes[$sc_seq_vert]['afiliacion_id_'];
       $this->plan_id_ = $this->form_vert_gs_form_planes[$sc_seq_vert]['plan_id_'];
       if (isset($this->Embutida_ronly) && $this->Embutida_ronly && !$Line_Add)
       {
           $this->nmgp_cmp_readonly['producto_'] = true;
           $this->nmgp_cmp_readonly['num_afiliados_'] = true;
           $this->nmgp_cmp_readonly['valor_anual_'] = true;
           $this->nmgp_cmp_readonly['valor_mensual_'] = true;
           $this->nmgp_cmp_readonly['descripcion_'] = true;
           $this->nmgp_cmp_readonly['periodicidad_'] = true;
           $this->nmgp_cmp_readonly['in_treli_'] = true;
       }
       elseif ($Line_Add)
       {
           if (!isset($this->nmgp_cmp_readonly['producto_']) || $this->nmgp_cmp_readonly['producto_'] != "on") {$this->nmgp_cmp_readonly['producto_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['num_afiliados_']) || $this->nmgp_cmp_readonly['num_afiliados_'] != "on") {$this->nmgp_cmp_readonly['num_afiliados_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['valor_anual_']) || $this->nmgp_cmp_readonly['valor_anual_'] != "on") {$this->nmgp_cmp_readonly['valor_anual_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['valor_mensual_']) || $this->nmgp_cmp_readonly['valor_mensual_'] != "on") {$this->nmgp_cmp_readonly['valor_mensual_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['descripcion_']) || $this->nmgp_cmp_readonly['descripcion_'] != "on") {$this->nmgp_cmp_readonly['descripcion_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['periodicidad_']) || $this->nmgp_cmp_readonly['periodicidad_'] != "on") {$this->nmgp_cmp_readonly['periodicidad_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['in_treli_']) || $this->nmgp_cmp_readonly['in_treli_'] != "on") {$this->nmgp_cmp_readonly['in_treli_'] = false;}
       }
            if (isset($this->form_vert_form_preenchimento[$sc_seq_vert])) {
              foreach ($this->form_vert_form_preenchimento[$sc_seq_vert] as $sCmpNome => $mCmpVal)
              {
                  eval("\$this->" . $sCmpNome . " = \$mCmpVal;");
              }
            }
        $this->producto_ = $this->form_vert_gs_form_planes[$sc_seq_vert]['producto_']; 
       $producto_ = $this->producto_; 
       $sStyleHidden_producto_ = '';
       if (isset($sCheckRead_producto_))
       {
           unset($sCheckRead_producto_);
       }
       if (isset($this->nmgp_cmp_readonly['producto_']))
       {
           $sCheckRead_producto_ = $this->nmgp_cmp_readonly['producto_'];
       }
       if (isset($this->nmgp_cmp_hidden['producto_']) && $this->nmgp_cmp_hidden['producto_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['producto_']);
           $sStyleHidden_producto_ = 'display: none;';
       }
       $bTestReadOnly_producto_ = true;
       $sStyleReadLab_producto_ = 'display: none;';
       $sStyleReadInp_producto_ = '';
       if (isset($this->nmgp_cmp_readonly['producto_']) && $this->nmgp_cmp_readonly['producto_'] == 'on')
       {
           $bTestReadOnly_producto_ = false;
           unset($this->nmgp_cmp_readonly['producto_']);
           $sStyleReadLab_producto_ = '';
           $sStyleReadInp_producto_ = 'display: none;';
       }
       $this->num_afiliados_ = $this->form_vert_gs_form_planes[$sc_seq_vert]['num_afiliados_']; 
       $num_afiliados_ = $this->num_afiliados_; 
       $sStyleHidden_num_afiliados_ = '';
       if (isset($sCheckRead_num_afiliados_))
       {
           unset($sCheckRead_num_afiliados_);
       }
       if (isset($this->nmgp_cmp_readonly['num_afiliados_']))
       {
           $sCheckRead_num_afiliados_ = $this->nmgp_cmp_readonly['num_afiliados_'];
       }
       if (isset($this->nmgp_cmp_hidden['num_afiliados_']) && $this->nmgp_cmp_hidden['num_afiliados_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['num_afiliados_']);
           $sStyleHidden_num_afiliados_ = 'display: none;';
       }
       $bTestReadOnly_num_afiliados_ = true;
       $sStyleReadLab_num_afiliados_ = 'display: none;';
       $sStyleReadInp_num_afiliados_ = '';
       if (isset($this->nmgp_cmp_readonly['num_afiliados_']) && $this->nmgp_cmp_readonly['num_afiliados_'] == 'on')
       {
           $bTestReadOnly_num_afiliados_ = false;
           unset($this->nmgp_cmp_readonly['num_afiliados_']);
           $sStyleReadLab_num_afiliados_ = '';
           $sStyleReadInp_num_afiliados_ = 'display: none;';
       }
       $this->valor_anual_ = $this->form_vert_gs_form_planes[$sc_seq_vert]['valor_anual_']; 
       $valor_anual_ = $this->valor_anual_; 
       $sStyleHidden_valor_anual_ = '';
       if (isset($sCheckRead_valor_anual_))
       {
           unset($sCheckRead_valor_anual_);
       }
       if (isset($this->nmgp_cmp_readonly['valor_anual_']))
       {
           $sCheckRead_valor_anual_ = $this->nmgp_cmp_readonly['valor_anual_'];
       }
       if (isset($this->nmgp_cmp_hidden['valor_anual_']) && $this->nmgp_cmp_hidden['valor_anual_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['valor_anual_']);
           $sStyleHidden_valor_anual_ = 'display: none;';
       }
       $bTestReadOnly_valor_anual_ = true;
       $sStyleReadLab_valor_anual_ = 'display: none;';
       $sStyleReadInp_valor_anual_ = '';
       if (isset($this->nmgp_cmp_readonly['valor_anual_']) && $this->nmgp_cmp_readonly['valor_anual_'] == 'on')
       {
           $bTestReadOnly_valor_anual_ = false;
           unset($this->nmgp_cmp_readonly['valor_anual_']);
           $sStyleReadLab_valor_anual_ = '';
           $sStyleReadInp_valor_anual_ = 'display: none;';
       }
       $this->valor_mensual_ = $this->form_vert_gs_form_planes[$sc_seq_vert]['valor_mensual_']; 
       $valor_mensual_ = $this->valor_mensual_; 
       $sStyleHidden_valor_mensual_ = '';
       if (isset($sCheckRead_valor_mensual_))
       {
           unset($sCheckRead_valor_mensual_);
       }
       if (isset($this->nmgp_cmp_readonly['valor_mensual_']))
       {
           $sCheckRead_valor_mensual_ = $this->nmgp_cmp_readonly['valor_mensual_'];
       }
       if (isset($this->nmgp_cmp_hidden['valor_mensual_']) && $this->nmgp_cmp_hidden['valor_mensual_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['valor_mensual_']);
           $sStyleHidden_valor_mensual_ = 'display: none;';
       }
       $bTestReadOnly_valor_mensual_ = true;
       $sStyleReadLab_valor_mensual_ = 'display: none;';
       $sStyleReadInp_valor_mensual_ = '';
       if (isset($this->nmgp_cmp_readonly['valor_mensual_']) && $this->nmgp_cmp_readonly['valor_mensual_'] == 'on')
       {
           $bTestReadOnly_valor_mensual_ = false;
           unset($this->nmgp_cmp_readonly['valor_mensual_']);
           $sStyleReadLab_valor_mensual_ = '';
           $sStyleReadInp_valor_mensual_ = 'display: none;';
       }
       $this->descripcion_ = $this->form_vert_gs_form_planes[$sc_seq_vert]['descripcion_']; 
       $descripcion_ = $this->descripcion_; 
       $descripcion__tmp = str_replace(array('\r\n', '\n\r', '\n', '\r'), array("\r\n", "\n\r", "\n", "\r"), $descripcion_);
       $descripcion__val = $descripcion__tmp;
       $sStyleHidden_descripcion_ = '';
       if (isset($sCheckRead_descripcion_))
       {
           unset($sCheckRead_descripcion_);
       }
       if (isset($this->nmgp_cmp_readonly['descripcion_']))
       {
           $sCheckRead_descripcion_ = $this->nmgp_cmp_readonly['descripcion_'];
       }
       if (isset($this->nmgp_cmp_hidden['descripcion_']) && $this->nmgp_cmp_hidden['descripcion_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['descripcion_']);
           $sStyleHidden_descripcion_ = 'display: none;';
       }
       $bTestReadOnly_descripcion_ = true;
       $sStyleReadLab_descripcion_ = 'display: none;';
       $sStyleReadInp_descripcion_ = '';
       if (isset($this->nmgp_cmp_readonly['descripcion_']) && $this->nmgp_cmp_readonly['descripcion_'] == 'on')
       {
           $bTestReadOnly_descripcion_ = false;
           unset($this->nmgp_cmp_readonly['descripcion_']);
           $sStyleReadLab_descripcion_ = '';
           $sStyleReadInp_descripcion_ = 'display: none;';
       }
       $this->periodicidad_ = $this->form_vert_gs_form_planes[$sc_seq_vert]['periodicidad_']; 
       $periodicidad_ = $this->periodicidad_; 
       $sStyleHidden_periodicidad_ = '';
       if (isset($sCheckRead_periodicidad_))
       {
           unset($sCheckRead_periodicidad_);
       }
       if (isset($this->nmgp_cmp_readonly['periodicidad_']))
       {
           $sCheckRead_periodicidad_ = $this->nmgp_cmp_readonly['periodicidad_'];
       }
       if (isset($this->nmgp_cmp_hidden['periodicidad_']) && $this->nmgp_cmp_hidden['periodicidad_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['periodicidad_']);
           $sStyleHidden_periodicidad_ = 'display: none;';
       }
       $bTestReadOnly_periodicidad_ = true;
       $sStyleReadLab_periodicidad_ = 'display: none;';
       $sStyleReadInp_periodicidad_ = '';
       if (isset($this->nmgp_cmp_readonly['periodicidad_']) && $this->nmgp_cmp_readonly['periodicidad_'] == 'on')
       {
           $bTestReadOnly_periodicidad_ = false;
           unset($this->nmgp_cmp_readonly['periodicidad_']);
           $sStyleReadLab_periodicidad_ = '';
           $sStyleReadInp_periodicidad_ = 'display: none;';
       }
       $this->in_treli_ = $this->form_vert_gs_form_planes[$sc_seq_vert]['in_treli_']; 
       if (empty($this->in_treli_))
       {
           $this->in_treli_ = "";
       }
       $in_treli_ = $this->in_treli_; 
       $sStyleHidden_in_treli_ = '';
       if (isset($sCheckRead_in_treli_))
       {
           unset($sCheckRead_in_treli_);
       }
       if (isset($this->nmgp_cmp_readonly['in_treli_']))
       {
           $sCheckRead_in_treli_ = $this->nmgp_cmp_readonly['in_treli_'];
       }
       if (isset($this->nmgp_cmp_hidden['in_treli_']) && $this->nmgp_cmp_hidden['in_treli_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['in_treli_']);
           $sStyleHidden_in_treli_ = 'display: none;';
       }
       $bTestReadOnly_in_treli_ = true;
       $sStyleReadLab_in_treli_ = 'display: none;';
       $sStyleReadInp_in_treli_ = '';
       if (isset($this->nmgp_cmp_readonly['in_treli_']) && $this->nmgp_cmp_readonly['in_treli_'] == 'on')
       {
           $bTestReadOnly_in_treli_ = false;
           unset($this->nmgp_cmp_readonly['in_treli_']);
           $sStyleReadLab_in_treli_ = '';
           $sStyleReadInp_in_treli_ = 'display: none;';
       }

       $nm_cor_fun_vert = (isset($nm_cor_fun_vert) && $nm_cor_fun_vert == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
       $nm_img_fun_cel  = (isset($nm_img_fun_cel)  && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);

       $sHideNewLine = '';
?>   
   <tr id="idVertRow<?php echo $sc_seq_vert; ?>"<?php echo $sHideNewLine; ?>>


   
    <TD class="scFormDataOddMult"  id="hidden_field_data_sc_seq<?php echo $sc_seq_vert; ?>"  style="display: none;"> <?php echo $sc_seq_vert; ?> </TD>
   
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
<?php echo nmButtonOutput($this->arr_buttons, "bmd_novo", "do_ajax_gs_form_planes_add_new_line(" . $sc_seq_vert . ")", "do_ajax_gs_form_planes_add_new_line(" . $sc_seq_vert . ")", "sc_new_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php }?>
<?php
  $Style_add_line = (!$Line_Add) ? "display: none" : "";
?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_cancelar", "do_ajax_gs_form_planes_cancel_insert(" . $sc_seq_vert . ")", "do_ajax_gs_form_planes_cancel_insert(" . $sc_seq_vert . ")", "sc_canceli_line_" . $sc_seq_vert . "", "", "", "" . $Style_add_line . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_cancelar", "do_ajax_gs_form_planes_cancel_update(" . $sc_seq_vert . ")", "do_ajax_gs_form_planes_cancel_update(" . $sc_seq_vert . ")", "sc_cancelu_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 </TD>
   <?php }?>
   <?php if (isset($this->nmgp_cmp_hidden['producto_']) && $this->nmgp_cmp_hidden['producto_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="producto_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($producto_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_producto__line" id="hidden_field_data_producto_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_producto_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_producto__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_producto_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["producto_"]) &&  $this->nmgp_cmp_readonly["producto_"] == "on") { 

 ?>
<input type="hidden" name="producto_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($producto_) . "\">" . $producto_ . ""; ?>
<?php } else { ?>

<?php
$aRecData['producto_'] = $this->producto_;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_planes']['Lookup_producto_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_planes']['Lookup_producto_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_planes']['Lookup_producto_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_planes']['Lookup_producto_'] = array(); 
    }

   $old_value_producto_ = $this->producto_;
   $old_value_num_afiliados_ = $this->num_afiliados_;
   $old_value_valor_anual_ = $this->valor_anual_;
   $old_value_valor_mensual_ = $this->valor_mensual_;
   $this->nm_tira_formatacao();

   $this->producto_ = $aRecData['producto_'];
   $this->nm_clear_val("producto_");
   $aRecData['producto_'] = $this->producto_;

   $unformatted_value_producto_ = $this->producto_;
   $unformatted_value_num_afiliados_ = $this->num_afiliados_;
   $unformatted_value_valor_anual_ = $this->valor_anual_;
   $unformatted_value_valor_mensual_ = $this->valor_mensual_;

   $nm_comando = "SELECT idarticulo, nombre FROM articulo WHERE idarticulo = " . $aRecData['producto_'] . " ORDER BY nombre";

   $this->producto_ = $old_value_producto_;
   $this->num_afiliados_ = $old_value_num_afiliados_;
   $this->valor_anual_ = $old_value_valor_anual_;
   $this->valor_mensual_ = $old_value_valor_mensual_;

   if ('' != $aRecData['producto_'])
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_planes']['Lookup_producto_'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_producto_])) ? $aLookup[0][$unformatted_value_producto_] : $this->producto_;
$producto__look = (isset($aLookup[0][$unformatted_value_producto_])) ? $aLookup[0][$unformatted_value_producto_] : $this->producto_;
?>
<span id="id_read_on_producto_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-producto_<?php echo $sc_seq_vert ?> css_producto__line" style="<?php echo $sStyleReadLab_producto_; ?>"><?php echo $this->form_format_readonly("producto_", str_replace("<", "&lt;", $producto__look)); ?></span><span id="id_read_off_producto_<?php echo $sc_seq_vert ?>" class="css_read_off_producto_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_producto_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_producto__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_producto_<?php echo $sc_seq_vert ?>" type=text name="producto_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($producto_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['producto_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['producto_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['producto_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['producto_'] = $this->producto_;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_planes']['Lookup_producto_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_planes']['Lookup_producto_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_planes']['Lookup_producto_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_planes']['Lookup_producto_'] = array(); 
    }

   $old_value_producto_ = $this->producto_;
   $old_value_num_afiliados_ = $this->num_afiliados_;
   $old_value_valor_anual_ = $this->valor_anual_;
   $old_value_valor_mensual_ = $this->valor_mensual_;
   $this->nm_tira_formatacao();

   $this->producto_ = $aRecData['producto_'];
   $this->nm_clear_val("producto_");
   $aRecData['producto_'] = $this->producto_;

   $unformatted_value_producto_ = $this->producto_;
   $unformatted_value_num_afiliados_ = $this->num_afiliados_;
   $unformatted_value_valor_anual_ = $this->valor_anual_;
   $unformatted_value_valor_mensual_ = $this->valor_mensual_;

   $nm_comando = "SELECT idarticulo, nombre FROM articulo WHERE idarticulo = " . $aRecData['producto_'] . " ORDER BY nombre";

   $this->producto_ = $old_value_producto_;
   $this->num_afiliados_ = $old_value_num_afiliados_;
   $this->valor_anual_ = $old_value_valor_anual_;
   $this->valor_mensual_ = $old_value_valor_mensual_;

   if ('' != $aRecData['producto_'])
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_planes']['Lookup_producto_'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_producto_])) ? $aLookup[0][$unformatted_value_producto_] : '';
$producto__look = (isset($aLookup[0][$unformatted_value_producto_])) ? $aLookup[0][$unformatted_value_producto_] : '';
?>
<select id="id_ac_producto_<?php echo $sc_seq_vert; ?>" class="scFormObjectOddMult sc-ui-autocomp-producto_ css_producto__obj"><?php if ('' != $unformatted_value_producto_) { ?><option value="<?php echo $unformatted_value_producto_ ?>" selected><?php echo $sAutocompValue ?></option><?php } ?></select></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_producto_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_producto_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['num_afiliados_']) && $this->nmgp_cmp_hidden['num_afiliados_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="num_afiliados_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($num_afiliados_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_num_afiliados__line" id="hidden_field_data_num_afiliados_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_num_afiliados_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_num_afiliados__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_num_afiliados_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["num_afiliados_"]) &&  $this->nmgp_cmp_readonly["num_afiliados_"] == "on") { 

 ?>
<input type="hidden" name="num_afiliados_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($num_afiliados_) . "\">" . $num_afiliados_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_num_afiliados_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-num_afiliados_<?php echo $sc_seq_vert ?> css_num_afiliados__line" style="<?php echo $sStyleReadLab_num_afiliados_; ?>"><?php echo $this->form_format_readonly("num_afiliados_", $this->form_encode_input($this->num_afiliados_)); ?></span><span id="id_read_off_num_afiliados_<?php echo $sc_seq_vert ?>" class="css_read_off_num_afiliados_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_num_afiliados_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_num_afiliados__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_num_afiliados_<?php echo $sc_seq_vert ?>" type=text name="num_afiliados_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($num_afiliados_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['num_afiliados_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['num_afiliados_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['num_afiliados_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_num_afiliados_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_num_afiliados_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['valor_anual_']) && $this->nmgp_cmp_hidden['valor_anual_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="valor_anual_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($valor_anual_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_valor_anual__line" id="hidden_field_data_valor_anual_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_valor_anual_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_valor_anual__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_valor_anual_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["valor_anual_"]) &&  $this->nmgp_cmp_readonly["valor_anual_"] == "on") { 

 ?>
<input type="hidden" name="valor_anual_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($valor_anual_) . "\">" . $valor_anual_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_valor_anual_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-valor_anual_<?php echo $sc_seq_vert ?> css_valor_anual__line" style="<?php echo $sStyleReadLab_valor_anual_; ?>"><?php echo $this->form_format_readonly("valor_anual_", $this->form_encode_input($this->valor_anual_)); ?></span><span id="id_read_off_valor_anual_<?php echo $sc_seq_vert ?>" class="css_read_off_valor_anual_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_valor_anual_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_valor_anual__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_valor_anual_<?php echo $sc_seq_vert ?>" type=text name="valor_anual_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($valor_anual_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['valor_anual_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['valor_anual_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['valor_anual_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_valor_anual_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_valor_anual_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['valor_mensual_']) && $this->nmgp_cmp_hidden['valor_mensual_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="valor_mensual_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($valor_mensual_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_valor_mensual__line" id="hidden_field_data_valor_mensual_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_valor_mensual_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_valor_mensual__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_valor_mensual_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["valor_mensual_"]) &&  $this->nmgp_cmp_readonly["valor_mensual_"] == "on") { 

 ?>
<input type="hidden" name="valor_mensual_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($valor_mensual_) . "\">" . $valor_mensual_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_valor_mensual_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-valor_mensual_<?php echo $sc_seq_vert ?> css_valor_mensual__line" style="<?php echo $sStyleReadLab_valor_mensual_; ?>"><?php echo $this->form_format_readonly("valor_mensual_", $this->form_encode_input($this->valor_mensual_)); ?></span><span id="id_read_off_valor_mensual_<?php echo $sc_seq_vert ?>" class="css_read_off_valor_mensual_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_valor_mensual_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_valor_mensual__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_valor_mensual_<?php echo $sc_seq_vert ?>" type=text name="valor_mensual_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($valor_mensual_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['valor_mensual_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['valor_mensual_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['valor_mensual_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_valor_mensual_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_valor_mensual_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['descripcion_']) && $this->nmgp_cmp_hidden['descripcion_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="descripcion_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($descripcion_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_descripcion__line" id="hidden_field_data_descripcion_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_descripcion_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_descripcion__line" style="vertical-align: top;padding: 0px">
<?php
$descripcion__val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($descripcion_));

?>

<?php if ($bTestReadOnly_descripcion_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["descripcion_"]) &&  $this->nmgp_cmp_readonly["descripcion_"] == "on") { 

 ?>
<input type="hidden" name="descripcion_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($descripcion_) . "\">" . $descripcion__val . ""; ?>
<?php } else { ?>
<span id="id_read_on_descripcion_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-descripcion_<?php echo $sc_seq_vert ?> css_descripcion__line" style="<?php echo $sStyleReadLab_descripcion_; ?>"><?php echo $this->form_format_readonly("descripcion_", $this->form_encode_input($descripcion__val)); ?></span><span id="id_read_off_descripcion_<?php echo $sc_seq_vert ?>" class="css_read_off_descripcion_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_descripcion_; ?>">
 <textarea class="sc-js-input scFormObjectOddMult css_descripcion__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="descripcion_<?php echo $sc_seq_vert ?>" id="id_sc_field_descripcion_<?php echo $sc_seq_vert ?>" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $descripcion_; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_descripcion_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_descripcion_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['periodicidad_']) && $this->nmgp_cmp_hidden['periodicidad_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="periodicidad_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($periodicidad_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_periodicidad__line" id="hidden_field_data_periodicidad_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_periodicidad_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_periodicidad__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_periodicidad_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["periodicidad_"]) &&  $this->nmgp_cmp_readonly["periodicidad_"] == "on") { 

 if ("1" == $this->periodicidad_) { $periodicidad__look = "Anual";} 
 if ("2" == $this->periodicidad_) { $periodicidad__look = "Mensual";} 
?>
<input type="hidden" name="periodicidad_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($periodicidad_) . "\">" . $periodicidad__look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->periodicidad_) { $periodicidad__look = "Anual";} 
 if ("2" == $this->periodicidad_) { $periodicidad__look = "Mensual";} 
?>
<span id="id_read_on_periodicidad_<?php echo $sc_seq_vert ; ?>"  class="css_periodicidad__line" style="<?php echo $sStyleReadLab_periodicidad_; ?>"><?php echo $this->form_format_readonly("periodicidad_", $this->form_encode_input($periodicidad__look)); ?></span><span id="id_read_off_periodicidad_<?php echo $sc_seq_vert ; ?>" class="css_read_off_periodicidad_ css_periodicidad__line" style="<?php echo $sStyleReadInp_periodicidad_; ?>"><div id="idAjaxRadio_periodicidad_<?php echo $sc_seq_vert ; ?>" style="display: inline-block"  class="css_periodicidad__line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOddMult css_periodicidad__line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-periodicidad_" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-periodicidad_ sc-ui-radio-periodicidad_<?php echo $sc_seq_vert ?>" type=radio name="periodicidad_<?php echo $sc_seq_vert ?>" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_planes']['Lookup_periodicidad_'][] = '1'; ?>
<?php  if ("1" == $this->periodicidad_)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Anual</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOddMult css_periodicidad__line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-periodicidad_" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-periodicidad_ sc-ui-radio-periodicidad_<?php echo $sc_seq_vert ?>" type=radio name="periodicidad_<?php echo $sc_seq_vert ?>" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_planes']['Lookup_periodicidad_'][] = '2'; ?>
<?php  if ("2" == $this->periodicidad_)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Mensual</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_periodicidad_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_periodicidad_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['in_treli_']) && $this->nmgp_cmp_hidden['in_treli_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="in_treli_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($in_treli_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_in_treli__line" id="hidden_field_data_in_treli_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_in_treli_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_in_treli__line" style="vertical-align: top;padding: 0px"><span id="id_ajax_label_in_treli_<?php echo $sc_seq_vert; ?>"><?php echo $in_treli_?></span>
<input type="hidden" name="in_treli_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($in_treli_); ?>">
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_in_treli_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_in_treli_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





   </tr>
<?php   
        if (isset($sCheckRead_producto_))
       {
           $this->nmgp_cmp_readonly['producto_'] = $sCheckRead_producto_;
       }
       if ('display: none;' == $sStyleHidden_producto_)
       {
           $this->nmgp_cmp_hidden['producto_'] = 'off';
       }
       if (isset($sCheckRead_num_afiliados_))
       {
           $this->nmgp_cmp_readonly['num_afiliados_'] = $sCheckRead_num_afiliados_;
       }
       if ('display: none;' == $sStyleHidden_num_afiliados_)
       {
           $this->nmgp_cmp_hidden['num_afiliados_'] = 'off';
       }
       if (isset($sCheckRead_valor_anual_))
       {
           $this->nmgp_cmp_readonly['valor_anual_'] = $sCheckRead_valor_anual_;
       }
       if ('display: none;' == $sStyleHidden_valor_anual_)
       {
           $this->nmgp_cmp_hidden['valor_anual_'] = 'off';
       }
       if (isset($sCheckRead_valor_mensual_))
       {
           $this->nmgp_cmp_readonly['valor_mensual_'] = $sCheckRead_valor_mensual_;
       }
       if ('display: none;' == $sStyleHidden_valor_mensual_)
       {
           $this->nmgp_cmp_hidden['valor_mensual_'] = 'off';
       }
       if (isset($sCheckRead_descripcion_))
       {
           $this->nmgp_cmp_readonly['descripcion_'] = $sCheckRead_descripcion_;
       }
       if ('display: none;' == $sStyleHidden_descripcion_)
       {
           $this->nmgp_cmp_hidden['descripcion_'] = 'off';
       }
       if (isset($sCheckRead_periodicidad_))
       {
           $this->nmgp_cmp_readonly['periodicidad_'] = $sCheckRead_periodicidad_;
       }
       if ('display: none;' == $sStyleHidden_periodicidad_)
       {
           $this->nmgp_cmp_hidden['periodicidad_'] = 'off';
       }
       if (isset($sCheckRead_in_treli_))
       {
           $this->nmgp_cmp_readonly['in_treli_'] = $sCheckRead_in_treli_;
       }
       if ('display: none;' == $sStyleHidden_in_treli_)
       {
           $this->nmgp_cmp_hidden['in_treli_'] = 'off';
       }

   }
   if ($Line_Add) 
   { 
       $this->New_Line = ob_get_contents();
       ob_end_clean();
       $this->nmgp_opcao = $guarda_nmgp_opcao;
       $this->form_vert_gs_form_planes = $guarda_form_vert_gs_form_planes;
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_planes']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_planes']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_planes']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_planes']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_planes']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_planes']['run_iframe'] != "R")
{
    $NM_btn = false;
?> 
     </td> 
     <td nowrap align="center" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
if ($opcao_botoes != "novo" && $this->nmgp_botoes['navpage'] == "on")
{
?> 
     <span nowrap id="sc_b_navpage_b" class="scFormToolbarPadding"></span> 
<?php 
}
?> 
     </td> 
     <td nowrap align="right" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
    if (isset($this->NMSC_modal) && $this->NMSC_modal == "ok") {
        $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai_modal()", "scBtnFn_sys_format_sai_modal()", "sc_b_sai_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-1", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_planes']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_planes']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_planes']['run_iframe'] != "R")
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
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_planes']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_planes']['run_iframe'] != "F") { ?><script>navpage_atualiza('<?php echo $this->SC_nav_page ?>');</script><?php } ?>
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
if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_planes']['run_modal']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_planes']['run_modal'])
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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_planes']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_planes']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_planes']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_planes']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_planes']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_planes']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_planes']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_planes']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_planes']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_planes']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_planes']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("gs_form_planes");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("gs_form_planes");
 parent.scAjaxDetailHeight("gs_form_planes", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_planes']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_planes']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("gs_form_planes", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("gs_form_planes", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_planes']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_planes']['sc_modal'])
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
	function scBtnFn_sys_format_sai_modal() {
		if ($("#sc_b_sai_b.sc-unique-btn-1").length && $("#sc_b_sai_b.sc-unique-btn-1").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
	}
</script>
<?php
$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_planes']['buttonStatus'] = $this->nmgp_botoes;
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
